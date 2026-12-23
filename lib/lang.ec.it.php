<?php

// àáèéìíòóùú — All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='frazione';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/s';
$ec_lang['u_gpm']='gal/min';
$ec_lang['u_gradePercent']='% pendenza';
$ec_lang['u_grade']='pendenza';
$ec_lang['u_in2']='poll^2';
$ec_lang['u_inh2o']='poll H2O';
$ec_lang['u_in']='poll';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='L/s';
$ec_lang['u_m2']='m^2';
$ec_lang['u_m3ps']='m^3/s';
$ec_lang['u_mgd']='MGD';
$ec_lang['u_imgd']='Mgal imp/g';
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
$ec_lang['u_psf']='lb/ft^2';
$ec_lang['u_psi']='psi';
$ec_lang['u_bar']='bar';
$ec_lang['u_kgfcm2']='kgf/cm^2';
$ec_lang['u_s']='s';
$ec_lang['u_hr']='h';
$ec_lang['u_day']='giorno';
$ec_lang['u_lph']='L/hr';
$ec_lang['u_gph']='gal/hr';
$ec_lang['u_mmph']='mm/hr';
$ec_lang['u_inph']='poll/hr';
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
$ec_lang['menu_brand']='Calcolatori HawsEDC';
$ec_lang['menu_main_hydraulics']='Idraulica';
$ec_lang['menu_help']='Guida';
$ec_lang['menu_libre']='Software libero';
$ec_lang['template_welcome']='Lasciate le paure alla porta; qui l\'amore è la nostra lingua. Non state rovinando tutto. Godetevi anche gli <a target="_blank" href="https://hawsedc.com/download.php">strumenti gratuiti HawsEDC per AutoCAD.</a>';
$ec_lang['template_feedback']='Sa suggerire una formulazione migliore per questa pagina, o qualcos\'altro? Vuole aiutare, o imparare a creare strumenti come questi? La prego di contattarmi.';
$ec_lang['template_printable_title']='Titolo stampabile';
$ec_lang['template_printable_subtitle']='Sottotitolo stampabile';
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
$ec_lang['consent_body']='Possiamo salvare in questo browser un codice casuale, per non contarti di nuovo? Il codice viene generato al momento, non dice nulla di te né del tuo dispositivo e non registra nulla di ciò che inserisci.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Calcola questa rete a ogni passo temporale idraulico.';
$ec_lang['consent_accept']='Accetta';
$ec_lang['consent_accept_all']='Accetta sempre';
$ec_lang['consent_decline']='Rifiuta sempre';
$ec_lang['consent_current_granted']='Hai acconsentito. Questo browser conserva un codice casuale in modo che possiamo contarlo.';
$ec_lang['consent_current_denied']='Hai rifiutato. Non conserviamo nulla per limitare la registrazione per questo profilo del browser.';
$ec_lang['consent_region_label']='La tua scelta sul codice di conteggio.';
$ec_lang['consent_settings_link']='Impostazioni cookie';
$ec_lang['privacy_link']='Informativa sulla privacy';
$ec_lang['terms_link']='Termini di utilizzo';
$ec_lang['index_main_title']='Calcolatori ingegneristici gratuiti online';
$ec_lang['index_meta_desc_plain']='Calcolatori gratuiti di ingegneria idraulica per tubazioni, canali, stramazzi e irrigazione. Funzionano nel browser, anche offline, e sono disponibili in 27 lingue.';
$ec_lang['calc_set_units']='Imposta unità:';
$ec_lang['calc_set_units_tip']='Imposta l\'unità di tutti i campi in una volta. Non distruttivo: i numeri che hai digitato restano esattamente come sono, e ognuno viene ora letto nella nuova unità. Un 6 resta un 6, ma ora significa 6 pollici invece di 6 millimetri.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Ripristina predefiniti';
$ec_lang['calc_defaults_confirm']='Ripristinare il calcolatore ai valori predefiniti originali?';
$ec_lang['points_data_note']='(o Copia/Incolla usando l\'area dati)';
$ec_lang['points_data_heading']='Dati del calcolatore<br />(usa Copia per vedere il formato)';
$ec_lang['points_data_points_heading']='Dati dei punti<br />(usa Copia per vedere il formato)';
$ec_lang['points_data_copy']='Copia';
$ec_lang['points_data_paste']='Incolla';
$ec_lang['points_data_msg_line']='Nessun dato incollato. La riga {n} non è stata riconosciuta come una progressiva e una quota.';
$ec_lang['points_data_msg_none']='Nessun dato incollato. Non è stata trovata alcuna coppia progressiva-quota.';
$ec_lang['calc_inputs']='Dati di input';
$ec_lang['calc_results']='Risultati';
$ec_lang['view_hide_line']='[Nascondi questa riga]';
$ec_lang['view_printable']='Versione stampabile (ricaricare per ripristinare)';
$ec_lang['ec_name_label']='Salva questo calcolo:';
$ec_lang['ec_name_placeholder']='Nome';
$ec_lang['ec_name_tip']='Salva questi dati inseriti nell\'URL per segnalibri, recupero della cronologia e condivisione';
$ec_lang['calc_copy_link']='Copia collegamento';
$ec_lang['ec_related_calcs']='Calcolatori correlati:';
$ec_lang['calc_copy_link_done']='Copiato!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Perdita di carico Darcy-Weisbach';
$ec_lang['dw_main_title']='Calcolatore gratuito online perdita di carico Darcy-Weisbach';
$ec_lang['dw_main_desc']='Perdita di carico in tubazione con Darcy-Weisbach a diametro, scabrezza e portata dati';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Altezza di scabrezza assoluta, e, della parete della tubazione. Valori tipici: acciaio (nuovo) 0,046 mm, acciaio (usato) 0,15 mm, HDPE 0,003 mm, PVC/uPVC 0,0015 mm, calcestruzzo 0,3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s per acqua pulita a 20°C">Viscosità cinematica, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Viscosità cinematica, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s per acqua pulita a 20°C';
$ec_lang['dw_reynolds_number']='Numero di Reynolds, Re';
$ec_lang['dw_flow_regime']='Regime di flusso';
$ec_lang['dw_regime_laminar']='laminare';
$ec_lang['dw_regime_transitional']='di transizione';
$ec_lang['dw_regime_turbulent']='turbolento';
$ec_lang['dw_friction_factor_method']='Metodo del fattore di attrito';
$ec_lang['dw_friction_factor']='Fattore di attrito, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Perdita di carico Hazen-Williams';
$ec_lang['hw_main_title']='Calcolatore gratuito online perdita di carico Hazen-Williams';
$ec_lang['hw_main_desc']='Perdita di carico in tubazione con Hazen-Williams a diametro, scabrezza e portata dati';
$ec_lang['hw_hgl_1']='HGL a valle';
$ec_lang['hw_hgl_2']='HGL a monte';
$ec_lang['hw_elev_up']='Quota a monte';
$ec_lang['hw_pressure_up']='Pressione a monte';
$ec_lang['hw_elev_down']='Quota a valle';
$ec_lang['hw_pressure_down']='Pressione a valle';
$ec_lang['hw_pressure_check']='Verifica della pressione';
$ec_lang['hw_pressure_ok_short']='Pressione positiva';
$ec_lang['hw_pressure_neg_short']='Pressione negativa';
$ec_lang['hw_pressure_neg']='La pressione a valle è inferiore a zero. La linea piezometrica scende sotto la tubazione, quindi la tubazione non scorrerebbe a sezione piena e questo risultato potrebbe non essere valido.';
$ec_lang['hw_roughness']='Coefficiente Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>Questo calcolatore non tiene conto del profilo della tubazione tra le due estremità.</dt><dd>Utilizza solo le quote a monte e a valle inserite dall\'utente. Se il terreno si innalza al di sopra di una delle due estremità in un punto intermedio, la pressione in quel punto alto è inferiore a qualsiasi pressione qui riportata. Eseguire nuovamente il calcolo per la lunghezza dall\'estremità a monte al punto alto per verificarla.</dd><dd>Dove la linea piezometrica scende sotto la tubazione, l\'acqua è in pressione negativa. L\'aria fuoriesce dalla soluzione, una tubazione a parete sottile può collassare e l\'acqua di falda contaminata può essere richiamata attraverso i giunti. Mantenere la linea in pressione positiva ovunque e prevedere una valvola d\'aria in ogni punto alto.</dd><dt>La pressione a monte è una condizione al contorno fornita dall\'utente.</dt><dd>Leggerla da un manometro, dal livello dell\'acqua in un serbatoio (l\'altezza dell\'acqua sopra la tubazione) o dalla curva caratteristica di una pompa. Una pompa fornisce meno pressione all\'aumentare della portata, quindi utilizzare il punto della curva corrispondente alla portata inserita sopra.</dd><dt>Sommare autonomamente i coefficienti di perdita di carico concentrata.</dt><dd>Sommare i valori di K per ogni valvola, curva, raccordo a T, contatore e imbocco presenti sulla linea, e inserire quel totale. Seguire il collegamento su quel campo per i valori tipici. Su una condotta di adduzione lunga queste perdite sono piccole rispetto all\'attrito, ma nelle tubazioni corte di una stazione di pompaggio possono costituire la maggior parte della perdita.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Canale irregolare Manning';
$ec_lang['mi_main_title']='Calcolatore gratuito online di Manning per canale a sezione irregolare';
$ec_lang['mi_main_desc']='Calcolatore flusso uniforme di Manning per canale a sezione irregolare';
$ec_lang['mi_waterSurfaceElevation']='Quota pelo libero';
$ec_lang['mi_q_617']='<span class="ec-help" title="La portata composita, Q, usando un n composto per ciascuna regione secondo Chow 6-17, velocità uguali">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Punti sezione trasversale';
$ec_lang['mi_groupPoint']='Punto';
$ec_lang['mi_groupSegment']='Segmento';
$ec_lang['mi_groupRegion']='Regione';
$ec_lang['mi_station']='Prog.';
$ec_lang['mi_elevation']='Quota';
$ec_lang['mi_n']='n<br />del seg-<br />mento';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />confine<br />regione<br />(Sponda)';
$ec_lang['mi_tau']='Tensione<br />tang.<br />di fondo<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n com-<br />posto';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n composto';
$ec_lang['mi_notes_1_def']='Questo calcolatore segue il manuale di riferimento HEC-RAS nel calcolo del n composto della regione usando Chow 1959, pagina 136, equazione 6-17 (non 6-18).';


$ec_lang['mi_notes_2_term']='Rivestimento in roccia';
$ec_lang['mi_notes_2_def']='Usare il Calcolatore Canale Trapezoidale Manning per progettare il rivestimento in roccia. Questo calcolatore è più adatto per sezioni naturali.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Portata in tubazione Manning';
$ec_lang['mpf_main_title']='Calcolatore gratuito online portata in tubazione Manning';
$ec_lang['mpf_main_desc']='Formula di Manning per flusso uniforme in tubazione a pendenza e profondità date';
$ec_lang['mpf_pipe_diameter']='Diametro tubazione, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Scabrezza di Manning, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Pendenza di attrito, S<sub>f</sub></a><span class="ec-help" title="Talvolta uguale alla pendenza della tubazione. Segui il link per la spiegazione (solo in inglese)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Rapporto di riempimento, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Portata, Q';
$ec_lang['mpf_flow_tip']='Portata e profondità calcolate per una tubazione infinitamente lunga. Per immettere questa portata nella tubazione può essere necessaria un\'altezza idraulica a monte maggiore. Vedere le Note sotto per i dettagli e un video tutorial.';
$ec_lang['mpf_velocity']='Velocità, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Energia cinetica come altezza della colonna d\'acqua, v²/2g">Altezza cinetica, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Area bagnata, A';
$ec_lang['mpf_pipe_area']='Area tubazione, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Area relativa, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Perimetro bagnato, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Raggio idraulico, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Larghezza pelo libero, T';
$ec_lang['mpf_froude_number']='Numero di Froude, Fr';
$ec_lang['mpf_shear_stress']='Tensione tangenziale media, τ';
$ec_lang['mpf_full_flow']='Portata a sezione piena, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Rapporto alla portata piena, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Questa è la portata e la profondità all\'interno di una tubazione <em>infinitamente lunga</em>.</dt><dd>L\'immissione della portata nella tubazione può richiedere un\'altezza idraulica significativamente maggiore. Aggiungere almeno 1,5 volte l\'altezza cinetica per l\'altezza idraulica o <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">vedere il tutorial di 2 minuti</a> per i calcoli standard del livello idraulico nei tombini con <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, il programma gratuito per tombini della U.S. Federal Highway Administration (l\'amministrazione federale delle autostrade degli Stati Uniti).</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Stai progettando una fognatura nera?</dt><dd>Consulta le <a target="_blank" href="/sewslope.php">tabelle delle pendenze minime delle fognature</a> per tubazioni da 4 a 96 pollici (100 a 2400 mm), espresse in m/m, mm/m e percentuale, e lo studio sui <a target="_blank" href="/peakfact.php">fattori di punta per portate molto basse</a>. Entrambi sono documenti di riferimento solo in inglese.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Inserire un valore positivo per Q.';
$ec_lang['mpf_solver_no_solution']='Nessuna soluzione: Q supera la capacità della tubazione a y/d0 = 93.8% (Qmax = {qmax} nelle unità scelte).';
$ec_lang['mpf_solve_btn']='Calcola';
$ec_lang['mpf_solve_for_flow']='per portata, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Perdita di carico in tubazione Manning';
$ec_lang['mphl_main_title']='Calcolatore gratuito online perdita di carico in tubazione Manning';
$ec_lang['mphl_main_desc']='Formula di Manning perdita di carico a portata piena data';
$ec_lang['mphl_pipe_length']='Lunghezza, L';
$ec_lang['mphl_area']='Area, A';
$ec_lang['mphl_total_junction_k']='Coefficiente di perdita di carico concentrata, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Coefficiente di perdita, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Perdita di carico (localizzata) concentrata, km. Queste perdite si verificano in corrispondenza di giunti di tubazione, imbocchi, sbocchi, curve e valvole — il termine "concentrata" indica che la perdita è localizzata in un punto, non che sia piccola; in un tratto corto possono eguagliare o superare le perdite per attrito. Valori tipici di k: imbocco a spigolo vivo 0,5, ogni curva a 45° 0,2–0,3, valvola a saracinesca (tutta aperta) 0,1, valvola a farfalla 0,2, sbocco (verso serbatoio o atmosfera) 1,0. Sommare tutti i raccordi per ottenere il km totale. Il valore predefinito 2,0 presuppone un imbocco, uno sbocco e due curve a 45°.';
$ec_lang['mphl_friction_slope']='Pendenza di attrito';
$ec_lang['mphl_friction_loss']='Perdita di carico distribuita, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Perdita di carico concentrata, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Perdita di carico totale, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='EGL a valle';
$ec_lang['mphl_egl_2']='EGL a monte';
$ec_lang['mphl_hgl_egl_tip']='Questo risultato potrebbe non essere valido dove la tubazione sale sopra la linea dei carichi piezometrici.';
$ec_lang['mphl_note_1']='<dl><dt>Questo calcolatore non tiene conto del profilo della tubazione tra le due estremità.</dt><dd>Se l\'HGL scende sotto la sommità della tubazione in un qualsiasi punto, questo calcolo potrebbe non essere valido.</dd><dt>Per una condizione di imbocco aperto (tombino), è necessario verificare le condizioni di controllo all\'imbocco.</dt><dd>1. L\'HGL a monte non può essere inferiore alla quota di deflusso a profondità normale a monte (o inferiore alla tubazione!).</dd><dd>2. Il livello idraulico di un tombino è meglio rappresentato dall\'EGL a monte che dall\'HGL a monte.</dd><dd>3. <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">Vedere il tutorial di 2 minuti</a> per semplici calcoli standard del livello idraulico nei tombini con <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, il programma gratuito per tombini della U.S. Federal Highway Administration (l\'amministrazione federale delle autostrade degli Stati Uniti).</dd><dd>4. Questa pagina risolve solo il caso di controllo allo sbocco: una tubazione che scorre a sezione piena, in cui le condizioni a valle determinano il carico idraulico. La progettazione di un tombino consiste nello stabilire se prevale il controllo all\'imbocco o allo sbocco, quindi usare HY-8 ogni volta che entrambi i casi sono possibili.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Canale trapezoidale Manning';
$ec_lang['mtc_main_title']='Calcolatore gratuito online formula di Manning canale trapezoidale';
$ec_lang['mtc_main_desc']='Flusso uniforme Manning in canale trapezoidale a pendenza e profondità date';
$ec_lang['mtc_bottom_width']='Larghezza di fondo, b';
$ec_lang['mtc_side_slope_1']='Scarpata lato 1, z<sub>1</sub> (orizz./vert.)';
$ec_lang['mtc_side_slope_2']='Scarpata lato 2, z<sub>2</sub> (orizz./vert.)';
$ec_lang['mtc_channel_slope']='Pendenza canale, S';
$ec_lang['mtc_flow_depth']='Profondità di flusso, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Angolo di curva, β</a><span class="ec-help" title="Per dimensionamento massi. Segui il link per lo schema."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Densità relativa rispetto all\'acqua. Tipicamente ≈ 2,65 per roccia frantumata.">Peso specifico relativo della roccia, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Dimensione roccia di progetto, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n dalla dimensione della roccia di progetto (metodo Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n dalla dimensione della roccia di progetto (metodo Blodgett)';
$ec_lang['mtc_n_bathurst']='n dalla dimensione della roccia di progetto (metodo Bathurst)';
$ec_lang['mtc_n_pi']='n dalla dimensione della roccia di progetto (P&I, metodo Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett contro Bathurst';
$ec_lang['mtc_pi_range_check']='Verifica intervallo P&I';
$ec_lang['mtc_pi_ok']='d50 nell\'intervallo P&I';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='N/D';
$ec_lang['mtc_pi_out_of_range']='Fuori intervallo';
$ec_lang['mtc_pi_tip']='Estrapolazione oltre l\'intervallo di dati 0,28–0,36 ft su cui questa equazione è stata sviluppata: da considerare come verifica indicativa, non come base di progetto';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Secondo Isbash (1936) e Maricopa County, Arizona, US.">Dimensione roccia angolare richiesta sul fondo, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Secondo Isbash (1936) e Maricopa County, Arizona, US.">Dimensione roccia angolare richiesta scarpata 1, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Secondo Isbash (1936) e Maricopa County, Arizona, US.">Dimensione roccia angolare richiesta scarpata 2, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Secondo Maynord, Ruff e Abt (1989). In una curva la roccia è dimensionata per una velocità di curva pari a 4/3 della media, secondo California Division of Highways (1970); il valore originale di Maynord di 1,5 si applica ai canali naturali.">Dimensione roccia angolare richiesta, D<sub>50</sub> (Maynord, Ruff, e Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Dimensione roccia angolare richiesta, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Velocità ragionevole per le ipotesi di flusso uniforme.';
$ec_lang['mtc_vel_low']='Velocità bassa — rischio di sedimentazione.';
$ec_lang['mtc_vel_high']='La velocità è elevata e potrebbe non essere realistica; verificare l\'erosione del rivestimento del canale, il tirante aggiuntivo nelle curve e la perdita di energia in corrispondenza di espansioni o ostruzioni.';
$ec_lang['mtc_iteration_tip']='Scegliere un\'opzione di scabrezza (si raccomanda B/B per Blodgett–Bathurst) e un\'opzione di dimensione della roccia (si raccomanda Isbash) per iterare automaticamente verso una dimensione uniforme della roccia per la portata desiderata. Vedere le Note sotto per il metodo completo. Per saltare l\'iterazione, inserire un proprio valore di scabrezza (seguire il link per indicazioni) e ignorare la dimensione della roccia.';
$ec_lang['mtc_note_1']='<dl><dt>Iterazione automatica di dimensione della roccia e scabrezza di progetto</dt><dd>Scegliere un\'opzione di scabrezza (si raccomanda B/B per Blodgett–Bathurst) e un\'opzione di dimensione della roccia di progetto (si raccomanda Isbash). Regolare la profondità e il fattore di sicurezza della dimensione della roccia per raggiungere la portata desiderata con una dimensione uniforme della roccia. Ogni volta che si cambia un valore in ingresso, il calcolatore ripete questi passaggi: 1. La scabrezza viene calcolata dalla dimensione della roccia di progetto. 2. Il valore di scabrezza del metodo scelto viene copiato nel campo della scabrezza. 3. Vengono calcolati la portata nel canale e la dimensione richiesta della roccia. 4. La dimensione della roccia di progetto viene aggiornata. 5. I passaggi si ripetono finché l\'errore sulla dimensione della roccia di progetto non è molto piccolo.</dd><dt>Calcolatore di base (senza iterazione)</dt><dd>Inserire il valore di scabrezza desiderato. Ignorare l\'area di input della dimensione della roccia di progetto.</dd></dl>';
$ec_lang['mtc_note_2_term']='Controllo della velocità';
$ec_lang['mtc_note_2_def']='Velocità elevata implica elevata energia specifica derivante da una caduta disponibile. Tale energia può dissiparsi rapidamente in corrispondenza di espansioni, curve o ostruzioni. Verificare che ciò sia ragionevole per il sito.';
$ec_lang['mtc_solver_no_solution']='Nessuna soluzione trovata per il Q indicato con questi dati del canale.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Stramazzo semplice';
$ec_lang['ws_main_title']='Calcolatore gratuito online del deflusso su stramazzo semplice a soglia larga';
$ec_lang['ws_main_desc']='Calcolatore del deflusso su stramazzo semplice a soglia larga';
$ec_lang['ws_weirLength']='Lunghezza dello stramazzo, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Energia per unità di peso dell\'acqua — un\'altezza della colonna d\'acqua, non una pressione">Carico, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Coefficiente dello stramazzo, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Note';
$ec_lang['ws_notes_we_term']='Equazione dello stramazzo';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Stramazzo irregolare';
$ec_lang['wi_main_title']='Calcolatore gratuito online del deflusso su stramazzo irregolare, segmentato, a profondità variabile';
$ec_lang['wi_main_desc']='Calcolatore del deflusso su stramazzo irregolare';
$ec_lang['wi_weirPoints']='Punti dello stramazzo';
$ec_lang['wi_pondingHeight']='Altezza di invaso';
$ec_lang['wi_incrementalFlow']='Portata incrementale';
$ec_lang['wi_cumulativeFlow']='Portata cumulativa';
$ec_lang['wi_notes_we_def']='q = se (length = 0) allora 0 altrimenti se (slope=0) allora cw*length*d<sub>0</sub><sup>1.5</sup> altrimenti cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) dove d<sub>1</sub> e d<sub>0</sub> sono sempre positivi o zero';
// Orifice Flow
$ec_lang['or_main_menu']='Deflusso a orifizio';
$ec_lang['or_main_title']='Calcolatore gratuito online del deflusso a orifizio';
$ec_lang['or_main_desc']='Deflusso a orifizio — libero o sommerso';
$ec_lang['or_shape_circular']='Circolare';
$ec_lang['or_shape_rectangular']='Rettangolare';
$ec_lang['or_diameter']='<span class="ec-help" title="Diametro per forma circolare; altezza per forma rettangolare">Diametro o altezza, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Solo per aperture rettangolari">Larghezza, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Parte inferiore dell\'apertura">Quota di fondo <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Quota pelo libero a monte';
$ec_lang['or_twe']='Quota pelo libero a valle';
$ec_lang['or_cd']='Coefficiente di efflusso, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Quota del centroide';
$ec_lang['or_head']='<span class="ec-help" title="Energia per unità di peso dell\'acqua — un\'altezza della colonna d\'acqua, non una pressione">Carico efficace, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Area dell\'apertura, A';
$ec_lang['or_regime']='Verifica del regime di orifizio';
$ec_lang['or_regime_valid']='Scarico libero';
$ec_lang['or_regime_submerged']='Orifizio sommerso';
$ec_lang['or_regime_submerged_tip']='TWE sopra il centroide — il regime di orifizio resta valido';
$ec_lang['or_regime_warn']='Fuori dal regime di orifizio';
$ec_lang['or_regime_warn_tip']='Pelo libero a monte sotto la sommità dell\'apertura';
$ec_lang['or_regime_twe_above_hwe']='Verificare i dati';
$ec_lang['or_regime_twe_above_hwe_tip']='Pelo libero a valle (TWE) sopra il pelo libero a monte (HWE)';
$ec_lang['or_notes_1_term']='Equazione dell\'orifizio';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Per scarico libero: h = HWE − centroide. Per deflusso sommerso (TWE sopra la quota di fondo): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Regime di orifizio';
$ec_lang['or_notes_2_def']='Le equazioni del deflusso a orifizio si applicano quando il pelo libero a monte è sopra la sommità (il punto più alto) dell\'apertura. Quando il pelo libero a monte è sotto la sommità, utilizzare invece un\'equazione di stramazzo.';
$ec_lang['or_notes_3_term']='Coefficiente di efflusso';
$ec_lang['or_notes_3_def']='C<sub>d</sub> varia da circa 0,60 a 0,65 per orifizi a spigolo vivo. Imbocchi arrotondati o rientranti richiedono valori diversi. Vedere <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> o il Manuale di Riferimento Idraulico HEC-RAS per maggiori indicazioni.';
$ec_lang['or_notes_4_term']='Sommersione';
$ec_lang['or_notes_4_def']='Quando TWE è sopra la quota di fondo dell\'apertura, questo calcolatore applica automaticamente l\'equazione dell\'orifizio sommerso usando h = HWE − TWE. Quando TWE è pari o inferiore alla quota di fondo, si assume lo scarico libero e h = HWE − centroide.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Micro-Idroelettrico';
$ec_lang['mhp_main_title']='Calcolatore Gratuito di Potenza Micro-Idroelettrica';
$ec_lang['mhp_main_desc']='Calcolatore di Potenza Micro-Idroelettrica ad Acqua Fluente';
$ec_lang['mhp_gross_head']='Altezza lorda, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Diametro della condotta forzata (tubo di alimentazione)">Diametro della condotta forzata, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Rendimento dell\'impianto, η (0–1)';
$ec_lang['mhp_vel_check']='Verifica della velocità';
$ec_lang['mhp_hl_check']='Verifica della perdita di carico';
$ec_lang['mhp_hnet']='Altezza netta, H<sub>net</sub>';
$ec_lang['mhp_power']='Potenza prodotta, P';
$ec_lang['mhp_annual_kwh']='P come energia annua';
$ec_lang['mhp_vel_low']='Velocità bassa — rischio di sedimentazione e trascinamento d\'aria.';
$ec_lang['mhp_vel_high']='Velocità elevata — verificare le perdite di transizione, l\'energia disponibile e il colpo d\'ariete.';
$ec_lang['mhp_vel_ok_short']='OK';
$ec_lang['mhp_vel_high_short']='Alto';
$ec_lang['mhp_vel_low_short']='Basso';
$ec_lang['mhp_vel_ok_tip']='La velocità è nell\'intervallo efficiente per il dimensionamento della condotta forzata.';
$ec_lang['mhp_hl_ok_tip']='La perdita di carico è inferiore al 10% del carico lordo. Questa dimensione di tubazione è economica.';
$ec_lang['mhp_hl_warn_tip']='La perdita di carico supera il 10% del carico lordo. Considerare una tubazione più grande.';
$ec_lang['mhp_hl_bad_tip']='La perdita di carico supera il 20% del carico lordo. Ridimensionare la tubazione.';
$ec_lang['mhp_notes_1_term']='Perdita di carico';
$ec_lang['mhp_notes_1_def']='Perdita totale nella condotta forzata h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, dove h<sub>f</sub> = f(L/D)(v²/2g) è la perdita per attrito di Darcy-Weisbach e h<sub>m</sub> = k<sub>m</sub>·v²/2g comprende imbocchi, curve e valvole. Altezza netta H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Velocità';
$ec_lang['mhp_notes_2_def']='Verificare che la velocità sia ragionevole per il dislivello disponibile e il costo della tubazione. Una velocità molto bassa può indicare un sovradimensionamento; una velocità molto alta può aumentare le perdite per attrito e il rischio di colpo d\'ariete.';
$ec_lang['mhp_notes_3_term']='Obiettivo di perdita di carico';
$ec_lang['mhp_notes_3_def']='Perdite nella condotta forzata (tubazione di alimentazione) inferiori al 10% del carico lordo sono generalmente economiche. Il compromesso ottimale tra costo della tubazione e potenza persa si attesta spesso intorno al 4–6% dove il prezzo dell\'elettricità è elevato.';
$ec_lang['mhp_notes_6_term']='Rendimento';
$ec_lang['mhp_notes_6_def']='Il rendimento tipico dell\'impianto η varia da 0,70 a 0,85 per le turbine Pelton e cross-flow comuni negli impianti micro-idroelettrici. Usare 0,75 come stima conservativa iniziale.';
$ec_lang['mhp_notes_7_term']='Energia annua';
$ec_lang['mhp_notes_7_def']='L\'energia annua presuppone un funzionamento continuativo a portata piena (8760 ore/anno). La produzione reale sarà inferiore a causa della variazione stagionale di portata, dei tempi di fermo per manutenzione e del fattore di carico.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Laghetto e serbatoio: tempo di svuotamento';
$ec_lang['odt_main_title']='Calcolatore online gratuito del tempo di svuotamento di laghetto, vasca e serbatoio (orifizio)';
$ec_lang['odt_main_desc']='Tempo di svuotamento di laghetto, vasca o serbatoio — Scarico a orifizio, metodo del volume conico';
$ec_lang['odt_h1_elev']='Quota iniziale del pelo libero';
$ec_lang['odt_a1']='Area iniziale, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Quota finale del pelo libero';
$ec_lang['odt_a0']='Area alla quota dell\'orifizio, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Interpolata dal modello conico alla quota finale">Area finale, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Verifica della quota finale';
$ec_lang['odt_h2_ok']='Quota finale sopra la sommità dell\'orifizio';
$ec_lang['odt_h2_warn']='Quota finale pari o inferiore alla sommità dell\'orifizio';
$ec_lang['odt_h2_warn_tip']='Sommità dell\'orifizio = centroide + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Diametro (circolare) o altezza (rettangolare)">D dell\'orifizio <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Solo rettangolare">Larghezza dell\'orifizio, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Tempo di svuotamento (s)';
$ec_lang['odt_t_min']='Tempo di svuotamento (min)';
$ec_lang['odt_t_hr']='Tempo di svuotamento (h)';
$ec_lang['odt_t_day']='Tempo di svuotamento (giorni)';
$ec_lang['odt_notes_1_term']='Formula';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) fornisce il tempo di svuotamento dal carico H all\'orifizio. Tempo di svuotamento = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), dove H<sub>1</sub> = quota iniziale − quota orifizio, H<sub>2</sub> = quota finale − quota orifizio.';
$ec_lang['odt_notes_2_term']='Metodo';
$ec_lang['odt_notes_2_def']='Il metodo del volume conico modella il laghetto o la vasca come una sezione conica tra l\'area iniziale A<sub>1</sub> al pelo libero iniziale e l\'area A<sub>0</sub> alla quota del centroide dell\'orifizio. A<sub>2</sub>, l\'area del laghetto alla quota finale, è interpolata da A<sub>1</sub> e A<sub>0</sub> usando il modello della sezione conica. Il tempo di svuotamento dalla quota iniziale alla finale equivale al tempo totale di svuotamento da H<sub>1</sub> all\'orifizio meno il tempo di svuotamento rimanente da H<sub>2</sub> all\'orifizio.';
$ec_lang['odt_h1']='<span class="ec-help" title="Quota iniziale del pelo libero meno quota del centroide dell\'orifizio">Carico iniziale, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Portata massima, Q<sub>max</sub>';
$ec_lang['odt_vol']='Volume svuotato';
$ec_lang['odt_sketch_start']='Inizio';
$ec_lang['odt_sketch_end']='Fine';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Spaziatura tra gli emettitori, S<sub>e</sub>';
$ec_lang['ip_sl']='Spaziatura delle ali laterali, S<sub>l</sub>';
$ec_lang['ip_n_e']='Emettitori per ala laterale, n<sub>e</sub>';
$ec_lang['ip_n_l']='Ali laterali per zona, n<sub>l</sub>';
$ec_lang['ip_d']='Profondità di applicazione obiettivo, d';
$ec_lang['ip_a_e']='Area per emettitore, A<sub>e</sub>';
$ec_lang['ip_pr']='Tasso di applicazione, PR';
$ec_lang['ip_q_lat']='Portata per ala laterale, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Portata di zona, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Durata di funzionamento (ore)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Infiltrazione del canale';
$ec_lang['cs_main_title']='Calcolatrice online gratuita per la perdita per infiltrazione del canale e l\'efficienza di trasporto';
$ec_lang['cs_main_desc']='Perdita per infiltrazione del canale & efficienza di trasporto — metodo ingresso-uscita';
$ec_lang['cs_Q_in']='Portata in ingresso, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Portata in uscita, Q<sub>out</sub>';
$ec_lang['cs_L']='Lunghezza del tratto, L';
$ec_lang['cs_Q_loss']='Tasso di perdita per infiltrazione, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Verifica della misurazione';
$ec_lang['cs_pct_loss']='Frazione persa';
$ec_lang['cs_Ec']='Efficienza di trasporto, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Valutazione dell\'efficienza';
$ec_lang['cs_Vol_day']='Volume perso giornaliero';
$ec_lang['cs_Vol_year']='Volume perso annuo';
$ec_lang['cs_Q_loss_per_L']='Perdita per unità di lunghezza, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Valore dell\'acqua';
$ec_lang['cs_lining_cost']='Costo del rivestimento';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Obiettivo di efficienza di trasporto dopo il rivestimento; frazione 0–1">Obiettivo di rivestimento, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Area di rivestimento, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Valore annuo perso';
$ec_lang['cs_annual_value_recovered']='Valore annuo recuperato';
$ec_lang['cs_lining_total_cost']='Costo totale del rivestimento';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Ammortamento semplice = costo totale del rivestimento ÷ valore annuo recuperato">Periodo di ammortamento <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — infiltrazione rilevata';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — nessuna perdita misurabile';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — verificare le misurazioni';
$ec_lang['cs_Ec_good']='Buona — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Discreta — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Scarsa — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='Il metodo ingresso-uscita stima l\'infiltrazione misurando la portata a monte e a valle di un tratto di canale: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. L\'efficienza di trasporto E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Il volume annuo presuppone un funzionamento continuo a piena portata; la perdita effettiva è inferiore per i canali stagionali o a portata parziale.';
$ec_lang['cs_notes_2_term']='Valutazioni dell\'efficienza';
$ec_lang['cs_notes_2_def']='Canali in terra tipici non rivestiti: E<sub>c</sub> = 60–80%. Canali in terra ben mantenuti: 75–85%. Canali rivestiti in calcestruzzo: 90–98%. Perdite per infiltrazione superiori al 30% della portata in ingresso spesso giustificano un investimento nel rivestimento. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Ammortamento del rivestimento';
$ec_lang['cs_notes_3_def']='Inserire il valore dell\'acqua e il costo del rivestimento in qualsiasi valuta coerente. L\'area di rivestimento = lunghezza del tratto × perimetro bagnato — il perimetro bagnato della sezione trasversale del canale alla profondità di flusso misurata (larghezza di fondo più entrambe le sponde bagnate). Il valore annuo recuperato presuppone che il canale rivestito raggiunga l\'efficienza obiettivo E<sub>c</sub> in modo continuo. L\'ammortamento effettivo sarà più lungo per i canali stagionali o se il rivestimento non raggiunge l\'efficienza obiettivo.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3ª ed. (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='Informazioni';
$ec_lang['install_main_menu']='Installa';
$ec_lang['install_main_title']='Installa EngCalcs';
$ec_lang['install_main_desc']='Aggiungi al tuo dispositivo per l\'uso offline';
$ec_lang['install_intro']='EngCalcs è una Progressive Web App (PWA). Una volta installata, tutti i calcolatori funzionano completamente offline: non serve alcuna connessione a Internet.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Apri una qualsiasi pagina di calcolo in Chrome.</li><li>Tocca il pulsante <strong>⬇ Installa</strong> nella barra di navigazione superiore, oppure tocca il menu del browser (⋮) e scegli <strong>Aggiungi a schermata Home</strong>.</li><li>Tocca <strong>Installa</strong> nella richiesta che compare.</li><li>EngCalcs comparirà nella schermata Home e funzionerà offline.</li>';
$ec_lang['install_now_btn']='⬇ Installa ora';
$ec_lang['install_prompt_unavailable']='Richiesta di installazione non disponibile: usa invece il menu del browser.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Apri una qualsiasi pagina di calcolo in Safari.</li><li>Tocca il pulsante <strong>Condividi</strong> (il riquadro con la freccia verso l\'alto).</li><li>Scorri verso il basso e tocca <strong>Aggiungi a Home</strong>.</li><li>Tocca <strong>Aggiungi</strong>. EngCalcs comparirà nella schermata Home.</li>';
$ec_lang['install_ios_note']='Su iOS l\'installazione avviene sempre tramite il menu Condividi: non compare alcuna richiesta di installazione automatica.';
$ec_lang['install_desktop_heading']='Desktop (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Apri una qualsiasi pagina di calcolo.</li><li>Fai clic sull\'<strong>icona di installazione</strong> (⊕ o icona a forma di computer) nella barra degli indirizzi del browser, oppure apri il menu del browser e scegli <strong>Installa EngCalcs…</strong></li><li>Fai clic su <strong>Installa</strong>. EngCalcs si aprirà come app autonoma in una propria finestra.</li>';
$ec_lang['install_firefox_heading']='Firefox / Altri browser';
$ec_lang['install_firefox_body']='Se il browser non offre alcuna opzione di installazione, usa i calcolatori nel browser come di consueto. Dopo la prima visita, le pagine vengono memorizzate automaticamente nella cache per l\'uso offline. Firefox su desktop è il caso comune.';
$ec_lang['install_cached_heading']='Cosa viene memorizzato nella cache';
$ec_lang['install_cached_body']='La prima volta che installi EngCalcs, tutte le pagine dei calcolatori e i relativi file di supporto (script, stili) vengono salvati automaticamente sul tuo dispositivo. Da quel momento, tutto funziona senza connessione a Internet. La lingua scelta viene ricordata dall\'ultima visita online.';
$ec_lang['contact_main_menu']='Contatto';
$ec_lang['about_main_title']='Informazioni sui calcolatori HawsEDC';
$ec_lang['about_main_desc']='Missione, software libero e contributi';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Missione</h3><p>Le Calcolatrici di Ingegneria HawsEDC sono offerte liberamente online dal 2010. Esistono per servire ingegneri e operatori sul campo in tutto il mondo — in particolare coloro che lavorano in regioni con scarsità d\'acqua, risorse limitate o poco servite. Questi strumenti fanno parte di una missione umanitaria più ampia: dire a ogni essere umano nel modo più pratico ed efficace possibile <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">che è amato e prezioso per sempre, che non ha nulla da temere e che non rovinerà tutto</a>.</p><p>Le calcolatrici sono il mezzo. La destinazione è un mondo libero dalla sofferenza.</p><h3>Licenza di software libero e open source</h3><p>Tutto il codice è rilasciato sotto la <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">Licenza Pubblica Generale GNU v3.0 o successiva</a> — libero come nella libertà. Puoi usare, studiare, modificare e ridistribuire il codice secondo gli stessi termini.</p><p>Il sito web che lo serve è offerto liberamente oggi e dal 2010; se un giorno non potrà più esserlo, il software resta comunque tuo da eseguire.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Codice Sorgente</h3><p>Il codice sorgente completo è disponibile pubblicamente su GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Puoi sfogliare il codice, segnalare problemi o fare un fork del repository lì.</p><h3>Contribuire</h3><p>Ogni aiuto è benvenuto. <a href="contact.php">Contatta Tom Haws</a>.</p><ul><li><strong>Traduzioni:</strong> Suggerisci una formulazione migliore. Migliora o aggiungi una lingua.</li><li><strong>Segnalazioni di bug:</strong> Usa il modulo di feedback su qualsiasi pagina della calcolatrice, o segnala un problema su GitHub.</li><li><strong>Nuove calcolatrici:</strong> Le idee per strumenti di ingegneria idraulica al servizio di operatori sul campo e professionisti dell\'irrigazione sono particolarmente benvenute.</li><li><strong>Hosting:</strong> Se puoi ospitare una copia di queste calcolatrici per una regione con connettività limitata, contattami.</li></ul><h3>Uso offline</h3><p>Apri una volta un calcolatore qualsiasi mentre sei online e tutti continuano a funzionare quando non lo sei: il tuo browser memorizza l\'intera suite man mano. Il meccanismo è una <strong>App Web Progressiva (PWA)</strong>. Dopodiché, tutti i calcolatori funzionano offline — senza necessità di internet.</p><p>Su Android o iOS, usa l\'opzione "Aggiungi alla schermata iniziale" del tuo browser per installare EngCalcs come app sul tuo dispositivo. Su desktop, cerca l\'icona di installazione nella barra degli indirizzi del browser.</p><p>Puoi anche salvare qualsiasi calcolatore individuale usando il menu "Salva con nome…" del tuo browser per un utilizzo offline occasionale.</p><h3>Contatto</h3><p>Tom Haws, ingegnere idraulico e fondatore di queste calcolatrici.<br />Usa il modulo di feedback su qualsiasi pagina della calcolatrice, o accedi al codice sorgente su <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='Invia un messaggio a Tom Haws';
$ec_lang['contactYourName']='Nome:';
$ec_lang['contactYourEmail']='Indirizzo e-mail:';
$ec_lang['contactSubject']='Oggetto:';
$ec_lang['contact_message']='Messaggio:';
$ec_lang['contactSpamPrefix']='Cinque più uno è';
$ec_lang['contactSpamPostfix']='(Scrivere in inglese. 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Invia messaggio';
$ec_lang['contact_success']='Grazie per aver dedicato il tempo a scrivere.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Progetto di Scivolo in Pietrame (Robinson)';
$ec_lang['rc_main_title']='Calcolatore Gratuito per Progetto di Scivolo in Pietrame — Robinson (1998)';
$ec_lang['rc_main_desc']='Dimensionamento del Pietrame per Scivolo — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Pendenza del fondo dello scivolo, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Portata per unità di larghezza all\'ingresso dello scivolo. Per un canale di larghezza di fondo B con portata totale Q, usare q_t = Q / B.">Portata specifica totale, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Porosità del pietrame, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Densità relativa rispetto all\'acqua. Tipicamente granito o basalto frantumato ≈ 2,65. Intervallo valido Robinson: 2,54 a 2,82.">Densità relativa della roccia, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Deviazione standard granulometrica. Roccia uniforme ≈ 1,25. Intervallo valido Robinson: 1,15 a 1,47.">Gradazione SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="Il rigurgito (Hp > yn) è desiderabile perché riduce l\'erosione a monte. (USDA)">Tirante normale nel canale di ingresso, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Eq. 1 (S0 < 0,10) o Eq. 2 (0,10–0,40). Valido: D50 15–278 mm, S0 0,02–0,40. Fuori intervallo: estrapolato.">Dimensione mediana richiesta della roccia, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Equazione applicata';
$ec_lang['rc_sg_check']='Verifica della densità relativa';
$ec_lang['rc_SD_check']='Verifica della gradazione SD';
$ec_lang['rc_sg_ok']   ='sg nell\'intervallo valido';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg al di sotto dell\'intervallo Robinson';
$ec_lang['rc_sg_high'] ='sg al di sopra dell\'intervallo Robinson';
$ec_lang['rc_sg_high_tip']='Intervallo valido: 2,54–2,82';
$ec_lang['rc_SD_ok']   ='SD nell\'intervallo valido';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD al di sotto dell\'intervallo Robinson';
$ec_lang['rc_SD_high'] ='SD al di sopra dell\'intervallo Robinson';
$ec_lang['rc_SD_high_tip']='Intervallo valido: 1,15–1,47';
$ec_lang['rc_layer']='Spessore dello strato di pietrame (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Raggio di curvatura in sommità (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Lunghezza d\'arco in sommità';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Necessario per il supporto strutturale della roccia dello scivolo. “Il tirante minimo di valle risultante dal tratto di uscita e dalla resistenza del canale a valle è sufficiente a garantire la stabilità del pietrame nel tratto di uscita.” (Robinson)">Lunghezza della platea di uscita (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Scabrezza di Manning nello scivolo, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Frazione di qt che scorre attraverso i pori della roccia. Il resto qs scorre in superficie. np predefinito = 0,45 per roccia frantumata angolare.">Velocità attraverso il mantello di roccia, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Portata specifica nel mantello, q<sub>m</sub>';
$ec_lang['rc_qs']='Portata specifica superficiale, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Altezza idrica sopra la superficie del pietrame, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="Il rigurgito (Hp > yn) è desiderabile perché riduce l\'erosione a monte. (USDA)">Carico sulla soglia di ingresso, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Verifica del rigurgito all\'imbocco';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — rigurgito a monte';
$ec_lang['rc_pond_ok_tip']='Il rigurgito a monte dell\'imbocco dello scivolo è desiderabile; riduce l\'erosione a monte. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — nessun rigurgito — rischio di erosione all\'imbocco';
$ec_lang['rc_pond_warn_tip']='Nessun rigurgito a monte dell\'imbocco dello scivolo; potrebbe verificarsi erosione a monte. (USDA)';
$ec_lang['rc_eq1']='Eq. 1 (S<sub>0</sub> < 0,10) — pendenza dolce';
$ec_lang['rc_eq2']='Eq. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — pendenza ripida';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — al di sotto dell\'intervallo di validazione Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — al di sopra dell\'intervallo di validazione Robinson';
$ec_lang['rc_notes_1_term']='Equazioni di dimensionamento della roccia';
$ec_lang['rc_notes_1_def']='Robinson, Rice e Kadavy (1998) hanno sviluppato due equazioni empiriche per la dimensione mediana del pietrame D<sub>50</sub> a partire dalla pendenza del canale e dalla portata unitaria. L\'equazione 1 si applica a pendenze dolci (S<sub>0</sub> < 0,10); l\'equazione 2 si applica a pendenze ripide (0,10 ≤ S<sub>0</sub> ≤ 0,40). Entrambe le equazioni richiedono q<sub>t</sub> in m²/s e restituiscono D<sub>50</sub> in mm. L\'intervallo validato è 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Portata specifica';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> è la portata specifica totale alla sommità dello scivolo (portata totale per unità di larghezza). Per un canale di larghezza di fondo B con portata totale Q, q<sub>t</sub> ≈ Q / B, oppure si calcola dalla condizione di tirante critico all\'ingresso dello scivolo.';
$ec_lang['rc_notes_3_term']='Deflusso attraverso il mantello di roccia';
$ec_lang['rc_notes_3_def']='Una frazione della portata totale scorre attraverso i pori del pietrame (portata di mantello q<sub>m</sub>); il resto scorre sulla superficie della roccia (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). L\'altezza idrica d è calcolata con l\'equazione di Manning applicata alla portata superficiale q<sub>s</sub> usando la scabrezza n dello scivolo. La porosità predefinita n<sub>p</sub> = 0,45 è tipica per roccia frantumata angolare.';
$ec_lang['rc_notes_5_term']='Intervallo valido di dimensione della roccia';
$ec_lang['rc_notes_5_def']='Le equazioni sono state sviluppate per un intervallo D<sub>50</sub> da 15 mm a 278 mm. I risultati al di fuori di questo intervallo sono estrapolati e devono essere utilizzati con ulteriore giudizio ingegneristico.';
$ec_lang['rc_notes_6_term']='Quota della superficie della platea di uscita';
$ec_lang['rc_notes_6_def']='La quota della sommità del pietrame nel tratto di uscita deve essere pari o inferiore alla quota del fondo del canale a valle. Se è più alta, la roccia di uscita sarà instabile.';

$ec_lang['rc_notes_7_def']='Quando il tirante normale nel canale di ingresso è inferiore al carico sullo stramazzo (H<sub>p</sub>) necessario per transitare q<sub>t</sub>, si verifica un deflusso limitato o un rigurgito a monte dell\'imbocco dello scivolo. Ciò è generalmente accettabile — il rigurgito riduce la velocità e previene l\'erosione a monte. Per verificare: utilizzare un calcolatore di stramazzo per trovare H<sub>p</sub> per il q<sub>t</sub> e la larghezza di cresta dati, e confrontarlo con il tirante normale del canale di ingresso. Se H<sub>p</sub> supera il tirante normale, si verificherà rigurgito.';
$ec_lang['rc_notes_4_term']='Riferimento';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., e Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. L\'USDA ARS pubblica anche un <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">foglio di calcolo Excel</a> basato sullo stesso metodo.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Filtro';
$ec_lang['rc_sketch_top_crest_curve'] = 'Curva di cresta';
$ec_lang['rc_sketch_outlet_apron']    = 'Platea di uscita';
$ec_lang['rc_sketch_radius']          = 'raggio';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Pressione di irrigazione';
$ec_lang['ip_main_title']='Calcolatrice online gratuita per la pressione di irrigazione e l\'uniformità di distribuzione';
$ec_lang['ip_main_desc']='Verifica della pressione nel ramo di prova e stima dell\'uniformità';
$ec_lang['ip_h_supply']='Pressione di alimentazione';
$ec_lang['ip_elev_supply']='Quota di alimentazione, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Portata di progetto dell\'emettitore, q<sub>design</sub>';
$ec_lang['ip_h_design']='Pressione di progetto dell\'emettitore';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 per emettitori standard non compensati; vicino a 0 per emettitori autocompensanti">Esponente di scarico dell\'emettitore, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Percorso di prova';
$ec_lang['ip_group_reach']='Tratto';
$ec_lang['ip_group_upstream']='A monte';
$ec_lang['ip_group_downstream']='A valle';
$ec_lang['ip_group_loss']='Perdita';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Selezionato: questo tratto è un segmento dell\'ala laterale di prova, dalla quale i singoli emettitori prelevano acqua. Non selezionato: questo tratto è una condotta principale, che si limita a trasmettere la portata alle ali laterali non presenti nel percorso di prova.">Lat. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Righe ala laterale: emettitori solo in questo tratto. Righe condotta principale: numero totale di emettitori sulle ali laterali DIVERSE da questa che si diramano da questo tratto. Per il tratto della condotta principale che termina all\'ala laterale di prova, questo include anche tutte le ali laterali oltre quel punto lungo la condotta principale, o che condividono lo stesso nodo (ad esempio un\'ala laterale sul lato opposto) — anche la loro portata si dirama da questo stesso tratto.">Emettitori <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Quota all\'estremità di valle di questo tratto. Facoltativa nelle righe interne (predefinita: piatta, cioè uguale al nodo superiore, se lasciata vuota). Obbligatoria nell\'ultima riga: quel valore è la quota dell\'ultimo emettitore, che determina direttamente la pressione di alimentazione richiesta.">Elev. V. <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='La quota dell\'ultimo emettitore (ultima riga) è stata lasciata vuota ed è stata impostata come piatta per impostazione predefinita — inserirla per un risultato accurato';
$ec_lang['ip_press']='Press.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Perdita totale del tratto, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Pressione bassa/negativa — verificare eventuali condizioni subatmosferiche';
$ec_lang['ip_pressure_warn_short']='Bassa';
$ec_lang['ip_pressure_high']='Pressione alta — necessaria la riduzione della pressione';
$ec_lang['ip_pressure_high_short']='Alta';
$ec_lang['ip_max_head']='Press. max. amm. tubo';
$ec_lang['ip_max_head_tip']='Le linee la cui pressione supera questo valore vengono segnalate. Lasciare vuoto per saltare il controllo dell\'alta pressione.';
$ec_lang['ip_h_far']='Pressione all\'ultimo emettitore';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Portata in ingresso al solo percorso di prova modellato — per l\'intera zona/sistema, vedere Q_zone in Progettazione dell\'applicazione qui sotto.">Portata di alimentazione del percorso di prova, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Portata dell\'ultimo emettitore, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Portata media dell\'emettitore (ala laterale di prova), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Quanto più alta (o più bassa) si stima che un\'ala laterale tipica operi rispetto a questa ala laterale di prova. L\'ala laterale di prova è deliberatamente il caso peggiore presunto, quindi la sua stessa media è una sottostima della media di campo — se lasciato a 0, la verifica di uniformità e i valori di progettazione dell\'applicazione qui sotto usano la media dell\'ala laterale di prova stessa (probabilmente ottimistica) così com\'è.">Stima Δpressione, media rispetto all\'ala laterale di prova <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral rivalutata alla pressione di ciascuna riga dell\'ala laterale più la differenza di pressione inserita sopra — un tentativo di correggere il fatto che l\'ala laterale di prova sia il caso peggiore presunto, non uno rappresentativo. Alimenta sia la verifica di uniformità sia la sezione di progettazione dell\'applicazione qui sotto.">Stima della portata media di campo dell\'emettitore, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Portata calcolata dell\'ultimo emettitore divisa per la portata media di campo stimata dell\'emettitore — questa è un\'approssimazione della uniformità di distribuzione del quarto inferiore standard (media del gruppo inferiore ÷ media della popolazione); questa deriva da un piccolo campione modellato e da una correzione stimata dall\'utente anziché da un campione statistico completo sul campo. Valori pari o superiori a 1 sono possibili e validi: significano solo che la pressione dell\'ultimo emettitore è pari o superiore alla media di campo stimata, quindi qualche altro emettitore è il punto di pressione più bassa. Ciò potrebbe essere dovuto al fatto che l\'ultimo emettitore si trova su un terreno più basso oppure che la stima di Δpressione è troppo piccola.">Verifica di uniformità, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='La pressione all\'emettitore di prova è ≥ alla pressione di alimentazione. Probabilmente questo non è l\'emettitore nel caso peggiore, oppure le tubazioni potrebbero essere ridotte.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Questo è diverso dalla nostra approssimazione della misura di uniformità standard.">Portata dell\'ultimo emettitore ÷ portata di progetto, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Nessuna soluzione: la pressione di alimentazione richiesta supera la pressione di alimentazione inserita. Aumentare la pressione di alimentazione, ridurre la domanda, oppure utilizzare una tubazione più grande.';
$ec_lang['ip_notes_1_def']='Ipotizza la pressione all\'ultimo emettitore (il più remoto), poi retrocede la linea dei carichi totali verso l\'alimentazione, tratto per tratto, aggiungendo le perdite per attrito e le perdite concentrate lungo il percorso. La quota e l\'altezza cinetica vengono sottratte a ogni nodo per calcolare la pressione effettiva in quel punto. La pressione ipotizzata all\'estremità remota viene regolata (bisezione) finché la pressione di alimentazione richiesta calcolata non corrisponde alla pressione di alimentazione inserita — lo stesso problema a circuito chiuso affrontato dal risolutore di flusso in tubazione della calcolatrice Manning Pipe Flow, esteso a una rete ramificata.';
$ec_lang['ip_notes_2_term']='Tratti di condotta principale e ala laterale';
$ec_lang['ip_notes_2_def']='Ogni riga è un tratto lungo l\'unico percorso idraulicamente peggiore (il percorso di prova) dall\'alimentazione all\'ultimo emettitore. Un tratto di condotta principale trasmette solamente la portata alle ali laterali non presenti nel percorso di prova, quindi il suo prelievo è una semplice moltiplicazione (portata di progetto × il numero totale di emettitori del tratto) — nessuna sensibilità di pressione locale. La condotta principale è una tubazione tronco condivisa, quindi il tratto della condotta principale che termina all\'ala laterale di prova deve includere non solo le ali laterali comprese tra i propri estremi, ma anche qualsiasi ala laterale ulteriore lungo la condotta principale oltre quel punto, o che condivide lo stesso nodo (ad esempio un\'ala laterale sul lato opposto) — la loro portata attraversa quello stesso tratto prima di diramarsi, che appaiano o meno altrove in questa tabella. Un tratto di ala laterale è un segmento dell\'ala laterale di prova stessa: la portata dell\'emettitore viene calcolata dalla pressione locale effettiva tramite q = k·H<sup>x</sup>, e la perdita per attrito viene ridotta dal fattore F(n) di Christiansen per tenere conto della diminuzione della portata man mano che ciascun emettitore nel tratto preleva acqua.';
$ec_lang['ip_notes_3_term']='Limitazioni';
$ec_lang['ip_notes_3_def']='Modella una pressione di alimentazione fissa (nessuna curva di pompa), un solo percorso di prova (non l\'intero campo), e una curva dell\'emettitore a 2 parametri (impostare l\'esponente vicino a 0 per approssimare un emettitore autocompensante). Vengono riportati due diversi rapporti di uniformità, tenuti deliberatamente separati: q<sub>last</sub>/q<sub>avg,field</sub> è un\'approssimazione della uniformità di distribuzione del quarto inferiore standard (media del gruppo inferiore ÷ media della popolazione); ma questa deriva da un piccolo campione modellato e da una correzione stimata dall\'utente anziché dal campione statistico completo standard sul campo. Inoltre, l\'ala laterale di prova è deliberatamente il caso peggiore presunto, quindi la sua media grezza, non corretta, sottostimerebbe la vera media di campo e farebbe apparire l\'uniformità migliore di quanto sia in realtà; l\'input di Δpressione esiste specificamente per contrastare questo effetto. Valori di uniformità pari o superiori a 1 restano possibili: significano solo che la pressione dell\'ultimo emettitore è pari o superiore alla media di campo stimata, quindi qualche altro emettitore è il punto di pressione più bassa. Ciò potrebbe essere dovuto al fatto che l\'ultimo emettitore si trova su un terreno più basso oppure che la stima di Δpressione è troppo piccola. q<sub>last</sub>/q<sub>design</sub> è una verifica diversa, non di uniformità, rispetto alla portata nominale del produttore — utile per rilevare un sistema complessivamente sovra- o sottopressurizzato, ma è una verifica separata da leggere insieme al valore di uniformità, poiché la portata di progetto/nominale è indipendente dalla pressione media di esercizio effettiva del sistema.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. Gli standard ASAE/ASABE per la progettazione della microirrigazione utilizzano lo stesso approccio alla perdita per attrito multi-uscita.';
$ec_lang['ip_notes_5_term']='Progettazione dell\'applicazione';
$ec_lang['ip_notes_5_def']='Il tasso di applicazione e la portata di sistema/zona utilizzano la portata media di campo stimata dell\'emettitore (q<sub>avg,field</sub> — la media dell\'ala laterale di prova stessa, corretta dalla stima di Δpressione inserita), non un tasso ipotizzato: PR = q<sub>avg,field</sub> / A<sub>e</sub>, alimentato dal valore modellato corretto. La spaziatura e il numero di ali laterali/emettitori dell\'intero sistema sono input separati qui, poiché il percorso di prova modella solo un ramo nel caso peggiore, non ogni ala laterale del campo.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Rete di tubazioni ramificata';
$ec_lang['bpn_main_title']='Calcolatore online gratuito di pressione per reti di tubazioni ramificate (senza anelli)';
$ec_lang['bpn_main_desc']='Portata e pressione in rete di tubazioni ramificata (ad albero)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Carico statico di alimentazione: il carico della sorgente a portata zero. Il livello dell\'acqua di un serbatoio o cisterna sopra la quota di alimentazione, oppure il carico a valvola chiusa di una pompa. Aggiungere i punti di alimentazione 2 e 3 per definire una pompa o una curva di alimentazione variabile; lo strumento legge il carico alla portata di progetto.';
$ec_lang['bpn_elev_source']='Quota di alimentazione';
$ec_lang['bpn_q_total']='Portata totale';
$ec_lang['bpn_q_total_tip']='Portata totale in uscita dalla sorgente (la somma di tutte le richieste della rete).';
$ec_lang['bpn_p_min']='Pressione minima';
$ec_lang['bpn_p_min_tip']='La pressione più bassa a valle in qualsiasi punto della rete; il punto critico di erogazione.';
$ec_lang['bpn_method']='Metodo di attrito';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Tratti di tubazione';
$ec_lang['bpn_id_tip']='Nome di questo tratto di tubazione. Altri tratti lo richiamano nella colonna Monte.';
$ec_lang['bpn_upstream']='ID a monte';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID del tratto che alimenta questo. Lasciare vuoto per seguire il tratto direttamente sopra (una tubazione in serie semplice). Inserire un ID qui per ramificarsi da un tratto diverso.';
$ec_lang['bpn_roughness_tip']='Scabrezza della tubazione per il metodo di attrito scelto: n di Manning, C di Hazen-Williams, oppure altezza di scabrezza e di Darcy-Weisbach (una lunghezza). Tubazione in plastica liscia tipica: n circa 0,009, C circa 150, e circa 0,0015 mm.';
$ec_lang['bpn_demand']='Richiesta';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Portata fissa erogata all\'estremità a valle di questo tratto.';
$ec_lang['bpn_demand_mult']='Moltiplicatore della domanda';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Applica un fattore di scala a tutte le domande dei tratti contemporaneamente, per un\'analisi dell\'ora di punta o della crescita futura. Usare 1 per le domande così come inserite.';
$ec_lang['bpn_elev_down']='Quota valle';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Portata del tratto';
$ec_lang['bpn_q_line_tip']='Portata totale trasportata da questo tratto: la propria richiesta più ogni richiesta a valle che alimenta.';
$ec_lang['bpn_p_down']='Press. valle';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Carico di pressione relativa al nodo di valle di questo tratto. Un valore negativo (segnalato) indica pressione subatmosferica; verificare il progetto.';
$ec_lang['bpn_sketch_heading']='Schema della rete';
$ec_lang['bpn_source_label']='Sorgente';
$ec_lang['bpn_line_problem']='Questo tratto non è collegato alla sorgente: punta a un ID a monte sconosciuto, punta a se stesso, ripete un ID già usato da un altro tratto, oppure forma un anello. I tratti non collegati restano irrisolti.';
$ec_lang['bpn_bad_id_short']='ID non valido';


$ec_lang['bpn_pressure_warn']='Pressione bassa/negativa; verificare eventuali condizioni subatmosferiche';
$ec_lang['bpn_pressure_warn_short']='Bassa';
$ec_lang['bpn_notes_1_term']='In serie per impostazione predefinita, ramificata per eccezione';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Se l\'ID a monte è lasciato vuoto, il tratto segue quello sopra come tubazione in serie. Inserisci l\'ID di un tratto a monte per ramificarti da esso. L\'impostazione predefinita è una tubazione in serie; un albero si forma solo dove viene inserita una ramificazione.';
$ec_lang['bpn_notes_2_term']='Solo reti ramificate, senza anelli';
$ec_lang['bpn_notes_2_def']='Ogni tratto ha esattamente un tratto a monte (un albero). Questo strumento non risolve reti ad anello, che richiedono metodi iterativi (EPANET o simili). Poiché la rete non ha anelli, la soluzione è diretta ed esatta.';
$ec_lang['bpn_notes_3_term']='Nessun controllo di pressione attivo';
$ec_lang['bpn_notes_3_def']='È possibile aggiungere una valvola a perdita di carico concentrata fissa (un valore k), ma non valvole riduttrici o sostenitrici di pressione (PRV/PSV). Il loro stato aperto/chiuso dipende da portata e pressione, il che richiederebbe l\'iterazione.';
$ec_lang['bpn_supply2_q']='Portata di alimentazione 2';
$ec_lang['bpn_supply2_h']='Carico di alimentazione 2';
$ec_lang['bpn_supply3_q']='Portata di alimentazione 3';
$ec_lang['bpn_supply3_h']='Carico di alimentazione 3';
$ec_lang['bpn_supply_pt_tip']='Punti opzionali 2 e 3 della curva di alimentazione. Inserire una portata e un carico per ciascuno per modellare una pompa, o qualsiasi sorgente il cui carico diminuisce erogando più portata; lo strumento legge il carico alla portata di progetto. Il punto 1 sopra è il carico statico a portata zero. Lasciare 2 e 3 vuoti per un carico di serbatoio costante.';
$ec_lang['bpn_h_supply']='Carico di alimentazione';
$ec_lang['bpn_h_supply_tip']='Carico della sorgente alla portata di progetto, letto dalla curva di alimentazione. Coincide con il carico di sorgente inserito quando la curva è piatta (un serbatoio).';
$ec_lang['bpn_supply1_h']='Carico statico di alimentazione';
$ec_lang['lpn_main_menu']='Rete di distribuzione idrica';
$ec_lang['lpn_main_title']='Modellazione online gratuita di reti di distribuzione idrica con il risolutore EPANET';
$ec_lang['lpn_main_desc']='Analisi di reti di distribuzione idrica: disegna una rete di tubazioni magliata o importa file EPANET';
$ec_lang['lpn_title_units']='Unità {units}';
$ec_lang['lpn_tool_select']='Seleziona';
$ec_lang['lpn_tool_add_junction']='Nodo';
$ec_lang['lpn_tool_add_reservoir']='Serbatoio';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Vasca';
$ec_lang['lpn_tool_add_pipe']='Tubazione';
$ec_lang['lpn_tool_add_pump']='Pompa';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Valvola';
$ec_lang['lpn_tool_add_text']='Testo';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Catena nodo-tubazione';
$ec_lang['lpn_tool_vertices']='Vertici';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Cliente';
$ec_lang['lpn_tool_add_meter_tip']='Indica il punto del cliente, poi il suo collegamento: un collegamento o un nodo. La richiesta assegnata al cliente viene aggiunta al nodo all\'estremità più vicina di quel collegamento.';
$ec_lang['lpn_mode_add_meter']='Cliente: indica dove si trova il cliente, poi seleziona la tubazione o il nodo che lo serve. Oppure premi Esc per annullare.';
$ec_lang['lpn_pane_tab_customers']='Clienti';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Figure';
$ec_lang['lpn_pane_shape_closed']='Chiusa';
$ec_lang['lpn_pane_shape_points']='Punti';
$ec_lang['lpn_customer_heading']='Cliente {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Richiesta per servizio';
$ec_lang['lpn_field_meter_count']='Numero di servizi';
$ec_lang['lpn_field_meter_total']='Richiesta totale';
$ec_lang['lpn_field_meter_total_tip']='Totale aggiunto al nodo indicato qui sotto.';
$ec_lang['lpn_field_meter_pipe']='Elemento collegato';
$ec_lang['lpn_field_meter_pipe_suggest']='L\'elemento più vicino è {id}. Digita qui il suo ID per collegare a esso questo cliente.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Collegato a';
$ec_lang['lpn_field_meter_node_tip']='Il nodo a cui è collegato questo cliente. Trascina il punto di collegamento su una tubazione per servirlo invece da una progressiva lungo quella tubazione.';
$ec_lang['lpn_meter_pipe_unknown']='Nessun elemento di questo progetto si chiama {id}, quindi il cliente è stato lasciato dov\'era.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Nessun modello di questo progetto si chiama {id}, quindi il cliente è stato lasciato com\'era.';
$ec_lang['lpn_meter_placed']='Cliente {id} aggiunto. Inserisci la sua descrizione e la sua richiesta nella tabella Clienti, oppure selezionalo in modalità Seleziona per aprire il riquadro delle proprietà.';
$ec_lang['lpn_field_meter_pipe_tip']='L\'elemento a cui si collega il servizio di questo cliente. Digita qui o nella tabella Clienti l\'ID di un altro elemento per cambiarlo, oppure trascina il punto di collegamento su un elemento diverso.';
$ec_lang['lpn_field_meter_station']='Progressiva lungo la tubazione (%)';
$ec_lang['lpn_field_meter_station_tip']='Distanza lungo la tubazione fino al collegamento del servizio, come percentuale della tubazione dal suo primo nodo al secondo. 0 è a un\'estremità e 100 all\'altra. Il cerchio sulla tubazione fa la stessa cosa con il puntatore.';
$ec_lang['lpn_field_meter_offset']='Scostamento dalla tubazione';
$ec_lang['lpn_field_meter_offset_tip']='Positivo è a destra della tubazione guardando dal suo primo nodo verso il secondo. Digitare un valore qui può spostare il cliente sull\'altro lato della condotta, e mette sempre la linea di servizio ad angolo retto con la condotta.';
$ec_lang['lpn_field_meter_lumped']='Aggiunto al nodo';
$ec_lang['lpn_field_meter_lumped_tip']='Nodo più vicino; qui vengono aggiunte le richieste di questo cliente.';
$ec_lang['lpn_node_customers']='Richieste dei clienti';
$ec_lang['lpn_node_customers_tip']='Elenco dei clienti aggiunti qui perché questo era il loro nodo più vicino. Le richieste dei clienti si sommano alle altre richieste elencate qui. Un cliente si modifica dove si trova sulla mappa o nella tabella Clienti.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} da Clienti ({n})';
$ec_lang['lpn_customer_detached']='⚠ Questo cliente non è collegato a una tubazione, quindi la sua richiesta non è nei risultati. Eliminalo, oppure disegna una tubazione e sposta il cliente su di essa.';
$ec_lang['lpn_customer_fixed_head']='⚠ L\'estremità più vicina di quella tubazione ha una superficie dell\'acqua fissa, quindi questa richiesta non influisce sulla simulazione.';
$ec_lang['lpn_customer_node_inactive']='Questo cliente è assegnato a un nodo che non è attivo in questo scenario, quindi la sua richiesta non fa parte della soluzione.';
$ec_lang['lpn_customer_detached_count']='Clienti non collegati a una tubazione ({n}). La loro richiesta non è considerata.';
$ec_lang['lpn_meter_pick_pipe']='Ora seleziona la tubazione o il nodo che serve questo cliente. Il cliente resta dove lo hai messo. Premi Esc per annullare.';
$ec_lang['lpn_inp_export_flat_customers']='Un file EPANET non ha clienti. La richiesta dei clienti di questo progetto ({n}) è scritta come riga di richiesta sul nodo a cui ciascun cliente è assegnato, e ogni riga prende il nome dal tag del cliente. Il file non registra il cliente stesso: la sua posizione, la tubazione che lo serve, il punto lungo quella tubazione in cui il servizio si collega, o quanti servizi rappresenta. Queste informazioni restano nel progetto; salva il file di progetto per conservarle.';

$ec_lang['lpn_area_hint_window_start']='Indica un angolo della finestra.';
$ec_lang['lpn_area_hint_window_go']='Indica l\'angolo opposto per terminare.';
$ec_lang['lpn_area_hint_lasso_start']='Indica un punto per iniziare il contorno.';
$ec_lang['lpn_area_hint_lasso_go']='Muovi il puntatore per disegnare il contorno. Indica l\'ultimo punto per terminare.';
$ec_lang['lpn_area_hint_polygon_start']='Indica il primo angolo dell\'area poligonale. Fai doppio clic per terminare.';
$ec_lang['lpn_area_hint_polygon_go']='Indica ogni angolo. Fai doppio clic sull\'ultimo per terminare.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Tieni premuto Maiusc mentre selezioni per continuare con la selezione esistente, aggiungendo o rimuovendo (a scelta) ciò che selezioni.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Premi sulla mappa e trascina intorno a ciò che vuoi, poi solleva il dito.';
$ec_lang['lpn_area_hint_touch_go']='Trascina intorno a ciò che vuoi, poi solleva il dito per terminare.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Mostra questo';
$ec_lang['lpn_multi_title']='{n} selezionati';
$ec_lang['lpn_multi_varies']='Vari';
$ec_lang['lpn_multi_applied']='Impostato {prop} su {n}.';
$ec_lang['lpn_multi_no_fields']='Questi elementi non hanno nulla che possa essere impostato insieme qui.';
$ec_lang['lpn_pane_pasted']='Celle incollate ({n}). Celle non modificate ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Seleziona quest\'area e incolla righe da un foglio di calcolo per aggiungerle.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ID che questo incollaggio cambia ({n}). Fai clic su Incolla per rinominare quelle righe. Fai clic su Annulla per non cambiare nulla.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Non è stato incollato nulla. {reasons}';
$ec_lang['lpn_pane_paste_more']='Righe con problemi non mostrate qui: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Riga {row}: una nuova riga richiede un ID.';
$ec_lang['lpn_pane_paste_bad_id']='Riga {row}: l\'ID {id} contiene uno spazio o una virgoletta.';
$ec_lang['lpn_pane_paste_id_taken']='Riga {row}: l\'ID {id} è già in uso.';
$ec_lang['lpn_pane_paste_id_twice']='Riga {row}: l\'ID {id} è usato due volte in questo incollaggio.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Riga {row}: un nuovo nodo richiede sia {first} sia {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Riga {row}: un nuovo collegamento richiede un nodo Da e un nodo A.';
$ec_lang['lpn_pane_paste_no_node']='Riga {row}: il nodo {id} non esiste ancora. Incolla prima i nodi, poi i collegamenti.';
$ec_lang['lpn_pane_paste_same_ends']='Riga {row}: Da e A sono lo stesso nodo.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Riga {row}: {text} non è un valore valido per {col}.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Riga {row}: un nuovo Testo richiede sia {first} sia {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Riga {row}: {id} non è ancora un nodo o una tubazione in questa rete. Incollalo prima, poi questo Testo.';
$ec_lang['lpn_pane_paste_customer_no_position']='Riga {row}: un nuovo Cliente richiede sia {first} sia {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Riga {row}: una nuova Figura richiede i suoi Punti.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Riga {row}: {text} non è un elenco di punti. Scrivi ogni punto come {pair}, con il punto (.) come separatore decimale, e separa i punti con |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Riga {row}: una Figura chiusa richiede almeno tre punti.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Riga {row}: un nuovo Cliente richiede una tubazione o un nodo collegato.';
$ec_lang['lpn_pane_paste_no_pipe']='Riga {row}: la tubazione {id} non esiste ancora. Incolla prima le tue tubazioni, poi i tuoi clienti.';
$ec_lang['lpn_pane_paste_no_customer_node']='Riga {row}: il nodo {id} non esiste ancora. Incolla prima i tuoi nodi, poi i tuoi clienti.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Riga {row}: il nodo {id} non ha una tubazione a cui un Cliente possa collegarsi.';
$ec_lang['lpn_pane_filled']='Celle riempite verso il basso ({n}). Celle non modificate ({skipped}).';
$ec_lang['lpn_pane_filldown']='Riempi verso il basso';
$ec_lang['lpn_pane_delete_element']='Elimina elemento';
$ec_lang['lpn_pane_delete_elements']='Elimina elementi';
$ec_lang['lpn_pane_fill_none']='Niente in questa selezione può essere riempito verso il basso.';
$ec_lang['lpn_pane_ctrlenter_filled']='Celle riempite ({n}). Celle non modificate ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Nascondi questa colonna';
$ec_lang['lpn_pane_hide_cols']='Nascondi queste colonne';
$ec_lang['lpn_pane_show_all_cols']='Mostra tutte le colonne';
$ec_lang['lpn_pane_sort_asc']='Ordina in modo crescente';
$ec_lang['lpn_pane_sort_desc']='Ordina in modo decrescente';
$ec_lang['lpn_pane_manage_cols']='Gestisci colonne…';
$ec_lang['lpn_pane_manage_cols_title']='Gestisci colonne';
$ec_lang['lpn_pane_manage_cols_show']='Mostra';
$ec_lang['lpn_pane_manage_cols_up']='Sposta in alto';
$ec_lang['lpn_pane_manage_cols_down']='Sposta in basso';
$ec_lang['lpn_pane_manage_cols_top']='Sposta all\'inizio';
$ec_lang['lpn_pane_manage_cols_bottom']='Sposta alla fine';
$ec_lang['lpn_pane_manage_cols_width']='Larghezza (em)';
$ec_lang['lpn_pane_width_tip']='Le larghezze delle colonne sono salvate in questo browser, non nel progetto. Fai doppio clic sul divisore di una colonna per ripristinare la larghezza predefinita.';
$ec_lang['lpn_pane_colmenu_tip']='Nascondi o gestisci le colonne';
$ec_lang['lpn_tool_area_window']='Seleziona una finestra';
$ec_lang['lpn_tool_area_lasso']='Seleziona un lazo';
$ec_lang['lpn_tool_area_polygon']='Seleziona un poligono';
$ec_lang['lpn_tool_delete']='Elimina';
$ec_lang['lpn_tool_zoom_extent']='Adatta tutto alla vista';
$ec_lang['lpn_tool_zoom_selection']='Zoom sulla selezione';
$ec_lang['lpn_tool_zoom_window']='Zoom finestra';
$ec_lang['lpn_zoom_in']='Aumenta zoom';
$ec_lang['lpn_zoom_out']='Riduci zoom';
$ec_lang['lpn_field_text_bold']='Testo in grassetto';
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
$ec_lang['lpn_field_text_anchor']='Collegato a';
$ec_lang['lpn_field_text_align']='Allineamento orizzontale';
$ec_lang['lpn_field_text_align_left']='Sinistra';
$ec_lang['lpn_field_text_align_center']='Centro';
$ec_lang['lpn_field_text_align_right']='Destra';
$ec_lang['lpn_field_text_valign']='Allineamento verticale';
$ec_lang['lpn_field_text_valign_top']='Alto';
$ec_lang['lpn_field_text_valign_middle']='Centro';
$ec_lang['lpn_field_text_valign_bottom']='Basso';
$ec_lang['lpn_field_text_rotation']='Angolo (gradi)';
$ec_lang['lpn_field_text_match_pipe']='Ruota alla stessa angolazione del collegamento più vicino';
$ec_lang['lpn_field_text_flip']='Ruota di 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Agganciato a';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Questo testo è stato posizionato abbastanza vicino a un elemento da seguirlo, quindi si sposta insieme a quell\'elemento e ha una linea di richiamo. Un testo su una linea di richiamo prende il proprio allineamento orizzontale e verticale dal lato su cui si trova, motivo per cui queste due righe non sono proposte finché è agganciato.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Coefficiente dell\'emettitore';
$ec_lang['lpn_field_emitter_tip']='Una portata aggiuntiva in uscita che dipende dalla pressione, per un irrigatore, uno scarico aperto o una perdita simulata. La portata rilasciata è questo coefficiente moltiplicato per la pressione elevata all\'esponente dell\'emettitore, impostato una sola volta per l\'intera rete in Impostazioni, Calcolo, Idraulica. Lasciare vuoto su un normale nodo.';
$ec_lang['lpn_field_elev']='Quota';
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
$ec_lang['lpn_field_head']='Carico';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Livello della superficie dell\'acqua nel serbatoio, misurato come altezza, non come pressione. Lascialo vuoto per porre la superficie dell\'acqua alla quota del serbatoio.';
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
$ec_lang['lpn_field_tank_base_elev']='Quota del fondo';
$ec_lang['lpn_field_tank_base_elev_tip']='Quota del fondo della vasca, da cui sono misurati la profondità dell\'acqua e il volume. Se lasciato vuoto, il fondo è alla quota del terreno.';
$ec_lang['lpn_tank_ground_elev_tip']='Quota del terreno in corrispondenza della vasca. La pressione nella vasca è misurata a partire da qui, come in un nodo.';
$ec_lang['lpn_field_tank_level']='Profondità iniziale';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Profondità dell\'acqua presente nella vasca, misurata a partire dal fondo della vasca. La superficie dell\'acqua è la quota del fondo della vasca più questa profondità.';
$ec_lang['lpn_field_tank_minlevel']='Profondità minima dell\'acqua';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Profondità dell\'acqua alla quale la vasca è considerata vuota, misurata a partire dal fondo della vasca.';
$ec_lang['lpn_field_tank_maxlevel']='Profondità massima dell\'acqua';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Profondità dell\'acqua alla quale la vasca è piena, misurata a partire dal fondo della vasca.';
$ec_lang['lpn_field_tank_diameter']='Diametro della vasca';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Larghezza della vasca da un lato all\'altro. È espressa nelle stesse unità della quota, non in quelle del diametro delle tubazioni. Determina quanta acqua contiene una data profondità.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Quota della superficie dell\'acqua nella vasca: la quota del fondo più la profondità dell\'acqua.';
$ec_lang['lpn_close']='Chiudi';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Ancora a sinistra della mappa';
$ec_lang['lpn_dock_right']='Ancora a destra della mappa';
$ec_lang['lpn_dock_float']='Mobile';
$ec_lang['lpn_dock_autohide']='Nascondi automaticamente';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Proprietà';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Nessun elemento è selezionato. Seleziona un elemento sulla mappa per vederne le proprietà.';
$ec_lang['lpn_empty_hint']='Usa File, Nuovo progetto per aprire un esempio. Oppure inizia aggiungendo un serbatoio, un nodo e una tubazione dalla barra degli strumenti.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='La tua rete è intatta.';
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
$ec_lang['lpn_examples_welcome']='Benvenuto nella modellazione delle reti di distribuzione idrica, con il risolutore EPANET';
$ec_lang['lpn_examples_heading']='Apri una copia di un esempio';
$ec_lang['lpn_examples_sub']='Ogni esempio si apre come copia. Modificalo e salvalo, oppure apri una nuova copia per ricominciare.';
$ec_lang['lpn_examples_open']='Apri';
$ec_lang['lpn_examples_menu']='Apri esempio…';
$ec_lang['lpn_examples_blank']='Oppure inizia qui';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Nodi: {nodes}, collegamenti: {links}';
$ec_lang['lpn_examples_failed']='Non è stato possibile caricare gli esempi. Usa File, Nuovo progetto per iniziare un disegno.';
$ec_lang['lpn_examples_loading']='Caricamento degli esempi…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Correggi qualcosa';
$ec_lang['lpn_help_notes']='Note su questa pagina';
$ec_lang['lpn_guide_about_heading']='Informazioni su questo calcolatore';
$ec_lang['lpn_guide_group_from']='Da {menu}';
$ec_lang['lpn_guide_menu_named']='Menu {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Tabelle e tasti di scelta rapida';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Guida';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Indice';
$ec_lang['lpn_guide_rail_hide']='Nascondi l\'indice';
$ec_lang['lpn_guide_rail_show']='Mostra l\'indice';
$ec_lang['lpn_guide_search']='Cerca nella guida';
$ec_lang['lpn_guide_boxes_heading']='Riquadri';
$ec_lang['lpn_guide_boxes_intro']='Ogni riquadro può essere spostato, ridimensionato, ancorato a sinistra o a destra della mappa, oppure chiuso. Il ? nella barra del titolo di un riquadro ne apre la guida.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Quando il puntatore esce, un riquadro senza focus si nasconde dopo un breve ritardo. Un riquadro con il focus si nasconde quando si fa clic all\'esterno, si preme Esc, o si esce con Tab mentre il puntatore è altrove.';
$ec_lang['lpn_guide_box_help']='Guida di questo riquadro';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Riquadro {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Un nome attenuato indica un pulsante attualmente nascosto nella barra degli strumenti.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Mostra le proprietà dell\'elemento selezionato, o di più elementi selezionati. Il riquadro si apre accanto alla selezione o dove è stato spostato l\'ultima volta. Un valore modificato cambia subito la rete, e l\'etichetta dell\'elemento sulla mappa e il pannello Tabelle si aggiornano. I risultati calcolati sono mostrati come righe di sola lettura e non possono essere modificati.';
$ec_lang['lpn_guide_text_find_popup']='Trova gli elementi che soddisfano una condizione, come tutte le tubazioni minori di 8 in o tutti i nodi sotto 40 psi, e può modificare una proprietà in tutti con una sola operazione. Serve a controllare un modello prima che sia risolto (una quota mancante, un diametro inserito nell\'unità sbagliata), a elencare i punti critici dopo la soluzione (bassa pressione, alta velocità) e a eseguire una stessa correzione su molti elementi.\n\nGli elenchi Cosa cercare, Proprietà, Condizione e Valore costruiscono una condizione e la scrivono come riga di testo nel campo Ricerca. La riga può anche essere modificata direttamente, e gli elenchi la seguono. Una ricerca che gli elenchi non sanno esprimere, come due condizioni unite da OR (O), nasconde gli elenchi finché non si fa clic sul pulsante Usa i controlli invece. Per cercare, premi Invio nel campo Ricerca o fai clic sul pulsante Trova.';
$ec_lang['lpn_guide_text_settings_box']='Contiene le impostazioni del progetto aperto e di questo browser, disposte in sezioni. Scegli Acqua, Impostazioni per aprirlo. Due pulsanti, Ripristina predefiniti e Ricomincia da zero, le reimpostano. Il riquadro è ricercabile: digita una o più parole in Cerca nelle impostazioni per elencare solo le impostazioni che le menzionano tutte. La posizione e le dimensioni di questo riquadro sono conservate solo in questo browser.';
$ec_lang['lpn_guide_text_library_box']='Contiene i modelli, le curve, i tipi di tubazione, gli elenchi di raccordi, i controlli e le regole del progetto, una sezione ciascuno. Scegli Acqua, Librerie per aprirlo. Un elemento fa riferimento a un modello, una curva, un tipo di tubazione o un elenco di raccordi tramite l\'ID di quella voce, e la voce si crea, si modifica e si elimina qui. Tutto è salvato con il progetto, e Annulla ripristina una modifica fatta qui. La posizione e le dimensioni del riquadro sono conservate solo in questo browser.';
$ec_lang['lpn_guide_text_energy_box']='Riporta il consumo di energia, la potenza di punta e il costo di ciascuna pompa nell\'ultima simulazione a periodo esteso, usando l\'efficienza di ogni pompa e il prezzo dell\'energia impostato in Impostazioni, Energia. Richiede una Durata totale della simulazione in Impostazioni e una rete risolta. Non modifica la rete.';
$ec_lang['lpn_guide_text_contour_box']='Controlla il tracciato a curve di livello disegnato sulla mappa a partire dalla proprietà dei nodi scelta in Colora i nodi in base a, con la combinazione di colori scelta in Impostazioni, Visualizzazione, Colore dei nodi: il riempimento e la sua opacità, fino a che distanza il colore si estende da ciascuna tubazione, e l\'intervallo e le etichette delle curve di livello. Con Nessun colore scelto non c\'è alcuna proprietà da tracciare e non viene disegnato nulla. Mostra tracciato disegna o nasconde il tracciato e non cambia alcuna altra impostazione; i colori dei nodi restano come sono. Cambia solo la visualizzazione, non la rete.';
$ec_lang['lpn_guide_text_scncmp_box']='Risolve, a partire da una copia del disegno, ogni scenario selezionato nel riquadro Scenari: gestione (tutti, a meno che le selezioni siano state deselezionate), e tabula per ciascuno il numero di valori personalizzati, il moltiplicatore della richiesta, la durata totale della simulazione, il passo temporale idraulico, la pressione minima e la velocità massima. Scegli Acqua, Rapporti, Scenari: confronto per aprirlo. Il confronto parte all\'apertura e riparte dopo ogni modifica finché il riquadro resta aperto.\n\nNon modifica il progetto, e lo scenario aperto resta com\'era.';
$ec_lang['lpn_guide_text_rptbox']='Mostra il rapporto di testo scritto dal motore EPANET per l\'ultima simulazione a periodo esteso, compresi gli avvisi e il riepilogo della rete. Ogni simulazione a periodo esteso lo sostituisce; una soluzione in un singolo istante non lo sostituisce, e una modifica lascia il rapporto precedente al suo posto.';
$ec_lang['lpn_guide_text_status_box']='Elenca, in ordine temporale, ogni variazione durante l\'ultima simulazione a periodo esteso: l\'apertura o la chiusura di una pompa, una valvola o una tubazione, una vasca che inizia a riempirsi o a svuotarsi o che diventa piena o vuota, e ogni passo temporale che non è giunto completamente a convergenza. Sono elencate solo le variazioni, non ogni passo temporale.';
$ec_lang['lpn_guide_text_full_box']='Elenca ogni nodo e ogni collegamento a ogni passo temporale di rapporto, nelle unità mostrate nel pannello Tabelle. Senza una simulazione a periodo esteso, mostra la soluzione corrente in un singolo istante. Scarica, copia o stampa include tutti i passi temporali, mentre la tabella ne mostra uno alla volta.';
$ec_lang['lpn_guide_text_calib_box']='Confronta un file di misure di campo con i risultati calcolati negli stessi punti e agli stessi istanti, un file per ciascun parametro. Il file è conservato solo per la sessione corrente e non è salvato con il progetto.';
$ec_lang['lpn_guide_text_hotkeys_popup']='La guida. Le sue sezioni sono Uso della guida, Barra degli strumenti, Menu, Mappa, Schermata, Tabelle, Riquadri, Informazioni su questo calcolatore e Note su questa pagina. Barra degli strumenti e Menu elencano ogni pulsante della barra degli strumenti e ogni voce di menu con la sua scorciatoia da tastiera, Riquadri ha una voce per ciascun riquadro, e le altre sezioni descrivono ciò che fa la pagina. Scegliere una voce mostra dove si trova quel comando; non lo esegue mai. Premi Ctrl+K per cercare, oppure / mentre la guida ha il focus. Ctrl+K non cerca mentre è aperta una domanda.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Il linguaggio di ricerca';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>Una condizione. L\'ambito (Scope), cioè Cosa cercare, è Tutto, Nodo, Serbatoio, Vasca, Tubazione, Pompa, Valvola, Testo, Cliente o Sorgente. La proprietà (Property) è una qualsiasi voce dell\'elenco <strong>Proprietà</strong> per quell\'ambito.</td></tr><tr><td>Condizioni</td><td>uguale a, maggiore di, minore di, contiene, n più alti, n più bassi e vuoto. Contiene si applica solo al testo. In n più alti e n più bassi, n è un conteggio, come in 5 più alti. Con la lettera n stessa, come in <code>Pipe.Velocity n highest</code>, o con il campo <strong>Valore</strong> vuoto, vengono elencati 10 elementi. Vuoto trova gli elementi che non hanno alcun valore per la proprietà. La connettività ha quattro condizioni e non richiede un valore.</td></tr><tr><td>Valori</td><td>Un numero si inserisce senza la sua unità, nell\'unità mostrata in <strong>Proprietà</strong> e nel pannello <strong>Tabelle</strong>: 40, non 40 psi. Il testo, compreso un ID, si racchiude tra virgolette singole o doppie: <code>\'60\'</code>.</td></tr><tr><td>AND (E), OR (O) e parentesi</td><td>AND (E) è valutato prima di OR (O), e le parentesi raggruppano le condizioni. NOT non è disponibile.</td></tr><tr><td>Ortografia</td><td>Le parole non distinguono tra maiuscole e minuscole. Le parole inglesi sono accettate in ogni lingua, quindi una ricerca copiata da questa guida funziona su una pagina in qualsiasi lingua.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Esempi su Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Apri l\'esempio Net3 per seguirli. La pressione è in psi e la velocità in ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>Il nodo 60 e la tubazione 60. Un nodo e una tubazione possono avere lo stesso ID, quindi una ricerca per ID sotto Tutto può restituire più di un elemento.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>I nodi 10, 40, 50, 20 e 153, a partire dalla pressione più bassa. Il nodo 10 è a -0,6 psi, una pressione negativa che richiede una verifica.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Le tubazioni 60, 125, 329, 123 e 149, a partire dalla velocità più alta. La tubazione 60 convoglia 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>I nodi 10, 20, 40 e 50, e le tubazioni 60, 125 e 329: pressioni basse e velocità elevate in un solo elenco.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>I nodi 10, 20, 40 e 50, le pressioni basse in quota. Entrambe le condizioni devono applicarsi allo stesso tipo di elemento: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> non trova nulla, perché nessun elemento è allo stesso tempo un nodo e una tubazione.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>La tubazione 330, l\'unica tubazione chiusa nel file Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Nulla, con il file così com\'è distribuito. Con la tubazione 247 chiusa (vedi Sostituisci e Annulla), i nodi 215, 217, 219 e 225: i nodi che una rottura della tubazione 247 lascerebbe senza alimentazione. Ripetere questa ricerca per ogni tubazione è un\'analisi di criticità.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Risultati, selezione e Tabelle';
$ec_lang['lpn_guide_find_results_def']='<p>Gli elementi corrispondenti sono elencati sotto il pulsante <strong>Trova</strong>. Maggiore di e n più alti elencano per primo il valore più alto, minore di e n più bassi per primo il valore più basso, e le altre condizioni elencano per valore trovato, poi per ID. Una ricerca con AND (E) o OR (O) elenca prima i nodi, poi i collegamenti, ciascuno per ID. Una singola corrispondenza viene mostrata subito sulla mappa. Seleziona una riga per centrare la mappa su quell\'elemento. Se non è selezionato nulla, l\'elemento viene anche selezionato; se qualcosa è selezionato, l\'elemento viene evidenziato e la selezione non cambia. Maiusc+clic o Ctrl+clic su una riga per aggiungerla alla selezione o rimuoverla. <strong>Trova</strong> non seleziona da solo tutte le corrispondenze.</p><p>Il pulsante <strong>Filtra nella tabella attuale</strong> applica la stessa ricerca al pannello <strong>Tabelle</strong>. Ogni tabella a cui la ricerca si applica mostra solo le righe corrispondenti, con la ricerca e il conteggio delle righe sopra di esse. Per selezionare sulla mappa tutte le corrispondenze, seleziona quelle righe e scegli <strong>Seleziona sulla mappa</strong> dal menu del tasto destro. Un filtro di tabella non è salvato con il progetto e termina quando la pagina viene ricaricata. Una riga modificata in modo da non corrispondere più resta nella tabella, attenuata e contrassegnata da un segnale di avvertimento, finché non si preme di nuovo il pulsante <strong>Filtra nella tabella attuale</strong>.</p>';
$ec_lang['lpn_guide_find_replace_term']='Sostituisci e Annulla';
$ec_lang['lpn_guide_find_replace_def']='<p>La parte <strong>Modifica ciò che è stato trovato</strong> del riquadro scrive una proprietà su ogni elemento trovato dalla ricerca. Scegli la proprietà nell\'elenco <strong>Proprietà da modificare</strong>, inserisci il nuovo valore nel campo <strong>Nuovo valore</strong> nell\'unità visualizzata e fai clic sul pulsante <strong>Sostituisci</strong>. Il riquadro indica poi quanti elementi cambierebbero, esclusi quelli che hanno già il nuovo valore. Fai clic sul pulsante <strong>Modificali</strong> per applicare la modifica, oppure su <strong>Annulla</strong>. Un solo <strong>Annulla</strong> ripristina l\'intera sostituzione.</p><p>Esempio su Net1: <code>Pipe.Diameter below 10</code> trova le tubazioni 31, 122, 113 e 121. Scegli <strong>Diametro</strong>, inserisci 10 e fai clic su <strong>Sostituisci</strong>; il riquadro mostra "Modificare 4 elementi?". Fai clic su <strong>Modificali</strong> per portare tutte e quattro le tubazioni a 10 in. Un solo <strong>Annulla</strong> le riporta a 6 e 8 in.</p><p>Esempio su Net3: <code>Pipe.ID equal to \'247\'</code> trova la tubazione 247. Scegli <strong>Chiusa</strong> nell\'elenco <strong>Proprietà da modificare</strong>, scegli di nuovo <strong>Chiusa</strong> nell\'elenco <strong>Nuovo valore</strong>, e fai clic su <strong>Sostituisci</strong>, poi su <strong>Modificali</strong>, per chiudere la tubazione per l\'esempio di connettività qui sopra. <strong>Annulla</strong> la riapre.</p><p><strong>Sostituisci</strong> richiede un solo tipo di elemento, quindi sotto Tutto scegli prima un tipo di elemento nell\'elenco <strong>Cosa cercare</strong>. In uno scenario diverso da Base, una sostituzione è memorizzata in quello scenario, come lo sarebbe la stessa modifica in <strong>Proprietà</strong>. Dove sono disponibili le quote Mapbox, la <strong>Quota</strong> può essere sostituita dal DEM Mapbox invece che da un valore digitato.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>I valori sono confrontati a piena precisione ed elencati con quattro cifre decimali. Uguale a raramente corrisponde a un risultato calcolato; usa maggiore di e minore di.</li><li>Pressione, carico, portata, velocità e gli altri risultati sono quelli dell\'ultimo calcolo. Con l\'impostazione <strong>Ricalcola automaticamente</strong> deselezionata, descrivono la rete com\'era all\'ultimo <strong>Calcola</strong>.</li><li>Maggiore di e minore di sul testo usano l\'ordine alfabetico, con i numeri in ordine numerico: su Net1, <code>Junction.ID above \'20\'</code> trova i nodi 21, 22, 23, 31 e 32.</li><li>Sotto <strong>Tutto</strong> sono offerti solo ID, <strong>Descrizione</strong>, <strong>Tag</strong> e <strong>Connettività</strong>. Scegli un tipo di elemento nell\'elenco <strong>Cosa cercare</strong> per vedere l\'elenco completo delle sue proprietà.</li><li>Un elemento Testo non ha un ID. <strong>Cerca</strong> per le sue parole, come in <code>Text.Text contains \'pump\'</code>.</li><li>Le quattro condizioni di <strong>Connettività</strong> per un nodo sono nessun collegamento al nodo, nessun collegamento aperto al nodo, nessun percorso verso una sorgente e nessun percorso aperto verso una sorgente. Una sorgente è un serbatoio o una vasca.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='A cosa serve uno scenario';
$ec_lang['lpn_guide_scn_use_def']='<p>Gli scenari permettono di salvare molti progetti, viste o situazioni nello stesso progetto, come il giorno medio, il giorno di massimo consumo, l\'ora di punta, una figura per un rapporto, una condotta principale fuori servizio o una sostituzione proposta. La rete viene disegnata una sola volta, nello scenario Base. Ogni altro scenario contiene solo i propri valori personalizzati, cioè i valori che differiscono dallo scenario da cui eredita, e legge tutto il resto da quello scenario. Una modifica a Base raggiunge quindi ogni scenario che non ha personalizzato quel valore.</p><p>Un nuovo progetto parte con sei scenari già pronti: 1. Prova di portata: statica, 2. Prova di portata: intermedia, 3. Prova di portata: massima, 4. Giorno medio, 5. Giorno di massimo consumo e 6. Ora di punta. Sono scenari ordinari che si possono rinominare, modificare ed eliminare. Ognuno parte con un solo valore personalizzato, il suo moltiplicatore della richiesta: 1 per le prove di portata e il giorno medio, 2 per il giorno di massimo consumo e 3 per l\'ora di punta. I moltiplicatori sono segnaposto da sostituire con i valori del sistema modellato. Un progetto aperto da un file, compreso ogni esempio, o importato da un file EPANET ha solo Base.</p><p>La portata antincendio si verifica con <strong>Portata antincendio: analisi</strong>, che verifica tutti i nodi o i nodi selezionati. Il giorno di massimo consumo è lo scenario normalmente aperto quando la si esegue.</p>';
$ec_lang['lpn_guide_scn_open_term']='Lo scenario aperto';
$ec_lang['lpn_guide_scn_open_def']='<p>Il pulsante <strong>Scenario</strong> nella barra di stato sotto la mappa indica lo scenario aperto e ne conta i valori personalizzati, come in Scenario: Base | <strong>N. di valori personalizzati</strong>: 0. Fai clic su di esso, oppure scegli <strong>Acqua</strong>, <strong>Scenari</strong>, per cambiare scenario o per aggiungerne, copiarne, rinominarne o eliminarne uno. Ogni scenario dell\'elenco mostra tra parentesi il proprio numero di valori personalizzati, e un segno di spunta indica quello aperto. La voce <strong>Scenari: gestione</strong> apre l\'albero degli scenari e delle alternative, oppure solo l\'elenco degli scenari finché <strong>Modalità base</strong> è selezionata.</p><p>Il disegno, le etichette, <strong>Proprietà</strong>, <strong>Tabelle</strong> e i risultati appartengono tutti allo scenario aperto, e la pagina risolve solo lo scenario aperto. <strong>Scenari: confronto</strong>, descritto nella sua voce, risolve gli altri da copie. Lo scenario aperto viene salvato con il progetto.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Dove compaiono i valori personalizzati';
$ec_lang['lpn_guide_scn_marks_def']='<p>Sulla mappa, un elemento che ha un valore personalizzato nello scenario aperto è cerchiato in ambra, e un elemento che eredita un valore personalizzato da uno scenario o da un\'alternativa genitore è cerchiato con una linea grigia tratteggiata. Per richiesta, diametro, scabrezza, coefficiente di perdita minore (localizzata) e lunghezza, l\'anello compare solo mentre <strong>Impostazioni</strong>, <strong>Visualizzazione</strong>, <strong>Etichette dei nodi</strong> o <strong>Etichette dei collegamenti</strong> mostra quel valore sulla mappa; un valore personalizzato di qualsiasi altra proprietà ha sempre il suo anello. In <strong>Tabelle</strong>, una cella che contiene un valore impostato dallo scenario aperto ha alla sua sinistra il punto pieno e la freccia descritti più avanti, e funzionano come in <strong>Proprietà</strong>. Il suo suggerimento indica l\'alternativa che lo contiene, come in Fisica alt.: Condotta più grande. <strong>Mostra scenari</strong>, nel menu delle celle di una tabella, elenca ogni elemento una volta per ogni scenario.</p><p>Ogni riga di <strong>Proprietà</strong> che uno scenario può personalizzare ha un segno alla sua sinistra. Un punto pieno significa che lo scenario aperto personalizza il valore; fai clic su di esso per cancellare il valore personalizzato. Una freccia sopra il punto pieno sposta il valore personalizzato verso l\'alto: fai clic su di essa e, dopo una conferma che indica dove va il valore, viene cancellato qui e inserito nello scenario genitore. Un punto vuoto significa che il valore è ereditato; fai clic su di esso per rendere personalizzato il valore mostrato. Un triangolo significa che gli scenari sotto questo personalizzano il valore; fai clic su di esso per cancellare i loro valori personalizzati, dopo una conferma. Sotto una riga personalizzata c\'è ciò che Cancella ripristina, come in Cancella ripristina 18 in, il valore in Base. Il riquadro <strong>Impostazioni</strong> ha solo il punto pieno e il triangolo, perché digitare un valore lì è ciò che crea un valore personalizzato.</p><p>Per nascondere gli anelli, deseleziona <strong>Mostra i contrassegni dei valori personalizzati sulla mappa</strong> in <strong>Impostazioni</strong>, <strong>Pagina</strong>, oppure scegli <strong>Mappa</strong>, <strong>Mappa pulita</strong>. Entrambi sono conservati in questo browser, non nel progetto. <strong>Tabelle</strong> contrassegna comunque i valori personalizzati.</p>';
$ec_lang['lpn_guide_scn_make_term']='Creare e cancellare valori personalizzati';
$ec_lang['lpn_guide_scn_make_def']='<p>Con aperto uno scenario diverso da Base, una modifica a un valore che gli scenari possono personalizzare viene memorizzata come valore personalizzato nello scenario aperto, comunque venga fatta: digitando in <strong>Proprietà</strong>, modificando una cella in <strong>Tabelle</strong>, <strong>Sostituisci</strong> in <strong>Trova e sostituisci</strong>, trascinando un nodo o inserendone le coordinate, <strong>Cambia tipo</strong> (il nuovo tipo è il valore personalizzato) o <strong>Incolla proprietà nella selezione</strong>. Un\'impostazione digitata nel riquadro <strong>Impostazioni</strong> viene memorizzata come valore personalizzato quando gli scenari possono personalizzare quell\'impostazione. Base non cambia. In Base, le stesse modifiche cambiano la rete stessa e raggiungono ogni scenario che non ha personalizzato il valore.</p><p><strong>Elimina</strong> agisce in modo diverso. In uno scenario, <strong>Elimina</strong> non rimuove un elemento che esiste in Base. Lo rende inattivo nello scenario aperto e, quando l\'elemento è un nodo, rende inattive anche le sue tubazioni, e un messaggio lo dice. L\'elemento resta nel disegno e negli altri scenari. Un elemento disegnato mentre è aperto uno scenario è inattivo in Base e attivo in quello scenario, ed <strong>Elimina</strong> in quello scenario lo rimuove. Eliminare un elemento in Base elimina anche i suoi valori personalizzati in ogni scenario, dopo una domanda che li conta. Una Figura segue la stessa regola di un elemento. I Clienti non appartengono ad alcuno scenario e vengono eliminati del tutto.</p><p>La voce <strong>Gestione dei valori personalizzati</strong> dell\'elenco <strong>Scenari</strong> apre un elenco di tutti i valori personalizzati dello scenario aperto per categoria, ciascuno accanto al valore ereditato che sostituisce. Un grafico di serie temporali sulla mappa che lo scenario ha aperto, spostato o modificato è una riga a sé. Seleziona le righe e fai clic su <strong>Cancella i valori personalizzati selezionati</strong>, fai clic su <strong>Cancella valore personalizzato</strong> in una riga, oppure fai clic su <strong>Cancella tutti i valori personalizzati</strong>. Ogni valore torna allora al valore ereditato, e <strong>Annulla</strong> lo ripristina. Seleziona un ID nell\'elenco per andare all\'elemento sulla mappa. Il punto in <strong>Proprietà</strong> e la riga <strong>Cancella valore personalizzato</strong> nel menu delle celle di <strong>Tabelle</strong> cancellano un valore personalizzato alla volta.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Cosa può e cosa non può personalizzare uno scenario';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Proprietà</strong></td><td>Ogni proprietà di un nodo o di un collegamento, tranne quelle elencate sotto, compresi la posizione, se è attivo e il tipo (<strong>Cambia tipo</strong>). Un Testo può personalizzare le sue parole, la posizione, la dimensione, l\'allineamento, il grassetto, l\'angolo e se è mostrato. Una Figura può personalizzare se è mostrata. Una proprietà personalizzata può sempre essere personalizzata da uno scenario. Le proprietà sono raggruppate nelle categorie <strong>Fisica</strong>, <strong>Richiesta</strong>, <strong>Topologia attiva</strong>, <strong>Impostazioni iniziali</strong>, <strong>Sostanza</strong>, <strong>Portata antincendio</strong>, <strong>Costo dell\'energia</strong>, <strong>Proprietà personalizzate</strong>, Testo, <strong>Presentazione</strong> e <strong>Calcolo</strong>.</td></tr><tr><td><strong>Impostazioni</strong></td><td>Le impostazioni salvate con il progetto, tranne quelle elencate sotto: le opzioni di calcolo (per esempio il moltiplicatore della richiesta, la durata totale della simulazione, il passo temporale idraulico e il metodo di attrito), il modello di richiesta predefinito, i valori assegnati ai nuovi elementi e le impostazioni di presentazione (dimensioni, colori, etichette, curve di livello, la vista della mappa e i grafici di serie temporali sulla mappa).</td></tr><tr><td><strong>Uguale in ogni scenario</strong></td><td>L\'ID, la <strong>Descrizione</strong> e il <strong>Tag</strong> di un elemento; i nodi terminali e le curvature di un collegamento; Clienti e i punti di una Figura; le unità e il sistema di coordinate; e il contenuto delle <strong>Librerie</strong> (modelli, curve, tipi di tubazione, elenchi di raccordi, e i controlli e le regole di ogni insieme di controlli). Una modifica a uno di questi cambia ogni scenario. Uno scenario può indirizzare un elemento a una curva, un tipo di tubazione, un elenco di raccordi o un modello diverso, e può scegliere un insieme di controlli diverso, ma non può cambiare ciò che contengono.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Esempio su Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Apri l\'esempio Net1. Il confronto qui sotto elenca anche gli scenari propri dell\'esempio, Giorno di massimo consumo, Ora di punta, e i loro scenari figli di rottura della condotta principale, che qui non sono usati. Scegli <strong>Acqua</strong>, <strong>Scenari</strong>, <strong>Nuovo scenario…</strong>, digita Condotta più grande e fai clic su <strong>OK</strong>. Seleziona la tubazione 10 sulla mappa e inserisci 24 per <strong>Diametro</strong> in <strong>Proprietà</strong>; Base ha 18 in., mostrato sotto il campo come Scenario base: 18. Scegli Base nell\'elenco <strong>Scenari</strong>, scegli di nuovo <strong>Nuovo scenario…</strong>, digita Giorno di massimo consumo e inserisci 1,8 per <strong>Moltiplicatore della richiesta</strong> in <strong>Impostazioni</strong>, <strong>Calcolo</strong>, <strong>Idraulica</strong>. Poi scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Scenari: confronto</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Pressione minima</strong></td><td colspan="3"><strong>Velocità più alta</strong></td></tr><tr><td><strong>Scenario</strong></td><td><strong>N. di valori personalizzati</strong></td><td><strong>Moltiplicatore della richiesta</strong></td><td><strong>Nodo</strong></td><td><strong>Pressione (psi)</strong></td><td><strong>Tempo (hr)</strong></td><td><strong>Collegamento</strong></td><td><strong>Velocità (ft/sec)</strong></td><td><strong>Tempo (hr)</strong></td></tr><tr><td>Base</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2,76</td><td>16:00</td></tr><tr><td>Condotta più grande</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2,87</td><td>16:00</td></tr><tr><td>Giorno di massimo consumo</td><td>1</td><td>1,8</td><td>N32</td><td>15,78</td><td>9:00</td><td>L10</td><td>3,49</td><td>9:00</td></tr></tbody></table><p>La durata totale della simulazione è 24:00 in tutti, quindi ogni pressione minima e ogni velocità massima è il valore estremo sull\'arco della giornata, all\'istante indicato. La condotta più grande alza la pressione minima di circa 1 psi. Un moltiplicatore di 1,8 la abbassa a 15,78 psi alle 9:00, e la velocità massima passa alla tubazione 10. Ogni scenario contiene un valore personalizzato, e Base mantiene i suoi valori.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Punti da notare';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Un valore personalizzato uguale al valore ereditato è comunque un valore personalizzato. Viene contato, e la <strong>Gestione dei valori personalizzati</strong> lo contrassegna (uguale).</li><li>La <strong>Modalità base</strong> è un\'impostazione di questo browser, non del progetto. È disattivata per un progetto i cui scenari e alternative non può mostrare. Le alternative e <strong>Scenari: gestione</strong> sono descritte sotto Come funzionano scenari e alternative e Come gestire gli scenari, all\'inizio di questa voce.</li><li><strong>Annulla</strong> conserva 20 passi. Ogni passo ripristina gli scenari e lo scenario aperto insieme al disegno, quindi si può annullare l\'aggiunta, la ridenominazione e l\'eliminazione di uno scenario.</li><li>L\'esportazione di un file EPANET scrive solo lo scenario aperto, con i valori e le posizioni dei nodi che quello scenario legge. Gli scenari stessi sono registrati solo nel file di progetto.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Cosa contiene la tabella';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Scenario</td><td>Il nome dello scenario. Lo scenario aperto è contrassegnato (attualmente aperto).</td></tr><tr><td><strong>N. di valori personalizzati</strong></td><td>I valori personalizzati dello scenario stesso, contati come nell\'elenco <strong>Scenari</strong>. Un\'opzione di calcolo come il moltiplicatore della richiesta conta come uno, e conta anche un valore personalizzato uguale al valore ereditato.</td></tr><tr><td><strong>Moltiplicatore della richiesta</strong>, <strong>Durata totale della simulazione</strong>, <strong>Passo temporale idraulico</strong></td><td>I valori con cui lo scenario è stato risolto, propri o del progetto. Uno scenario in regime stazionario mostra un trattino per il passo temporale.</td></tr><tr><td><strong>Pressione minima</strong>: <strong>Nodo</strong>, <strong>Pressione</strong>, <strong>Tempo (hr)</strong></td><td>La pressione minima in un nodo, in tre colonne: l\'ID del nodo, la pressione e l\'istante in cui si verifica. Serbatoi e vasche sono esclusi perché ciascuno ha un carico fisso.</td></tr><tr><td><strong>Velocità più alta</strong>: Collegamento, <strong>Velocità</strong>, <strong>Tempo (hr)</strong></td><td>La velocità massima in una tubazione o valvola, in tre colonne: l\'ID del collegamento, la velocità e l\'istante in cui si verifica. Le pompe sono escluse.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Scenari in regime stazionario e a periodo esteso';
$ec_lang['lpn_guide_cmp_run_def']='<p>Uno scenario con una <strong>Durata totale della simulazione</strong> maggiore di 0 viene eseguito sull\'intero periodo con il motore EPANET. La sua pressione minima e la sua velocità massima sono i valori estremi su ogni passo temporale, ciascuno mostrato con il suo istante. Uno scenario con una <strong>Durata totale della simulazione</strong> di 0 viene risolto in un singolo istante. La durata totale della simulazione è una delle opzioni che uno scenario può personalizzare, quindi una tabella può contenere entrambi i tipi.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Uno scenario che non può essere risolto mostra il motivo al posto dei suoi due risultati, per esempio che un nodo non ha un percorso verso una sorgente dopo che una tubazione è stata resa inattiva. Gli altri scenari vengono comunque risolti. Uno scenario che non è giunto a convergenza mostra gli ultimi risultati e un messaggio.</li><li>Il blocco sopra la tabella, <strong>Uguale in ogni scenario</strong>, indica il metodo di attrito, le unità, la precisione e il numero massimo di tentativi. Un\'impostazione che differisce tra gli scenari è esclusa dal blocco.</li><li>Non esiste una soglia di superamento o di insuccesso. Leggi i numeri rispetto ai criteri di progetto del sistema modellato.</li><li>L\'esempio riportato nella voce <strong>Scenari: gestione</strong> confronta gli scenari su Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Cosa contiene ogni sezione';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Modelli</strong></td><td>Un elenco di moltiplicatori che si ripete per tutta la durata di una simulazione, un moltiplicatore per ogni passo temporale del modello. Un nuovo modello è composto da 24 moltiplicatori di 1. Incollare una colonna di un foglio di calcolo riempie il riquadro <strong>Moltiplicatori</strong>. Il modello di richiesta predefinito è contrassegnato (predefinito) e si sceglie in <strong>Impostazioni</strong>, <strong>Calcolo</strong>, <strong>Idraulica</strong>.</td></tr><tr><td><strong>Curve</strong></td><td>Quattro tipi, scelti come <strong>Tipo di curva</strong>: <strong>Carico della pompa</strong>, <strong>Efficienza della pompa</strong>, <strong>Volume della vasca</strong> e <strong>Perdita di carico della valvola</strong>. I punti si inseriscono in una griglia che accetta una colonna incollata da un foglio di calcolo o righe copiate da un file EPANET. Una curva del carico della pompa con un punto o con tre punti che partono da portata zero viene interpolata, e la riga <strong>Equazione</strong> mostra l\'interpolazione; un punto viene letto come punto di progetto, con un carico a portata zero pari a 1,33334 volte il suo carico e una portata massima pari a 2 volte la sua portata, come lo legge EPANET. Qualsiasi altra curva del carico della pompa, e ciascuno degli altri tipi, unisce i suoi punti con segmenti retti. Una pompa o una valvola indica la propria curva in <strong>Proprietà</strong>, dove l\'ultima voce dell\'elenco delle curve, <strong>Modifica curve…</strong>, apre questa sezione.</td></tr><tr><td><strong>Tipi di tubazione</strong></td><td>Una definizione di diametro, scabrezza e coefficienti di reazione a cui fanno riferimento più tubazioni. Una proprietà può essere lasciata vuota nella definizione e poi inserita per ogni tubazione. In <strong>Proprietà</strong>, i valori indicati da un tipo di tubazione sono disattivati, e <strong>Scollega dal tipo di tubazione</strong> li copia nella tubazione e smette di far usare il tipo alla tubazione.</td></tr><tr><td><strong>Raccordi</strong></td><td>Elenchi di raccordi con una quantità per ciascuno, sommati in un unico coefficiente di perdita minore (localizzata), k, per una tubazione o un tipo di tubazione. I raccordi offerti sono i tredici della Tabella 3.3 del manuale utente di EPANET 2.2 più <strong>Altro raccordo</strong>. Sceglierne uno copia il suo coefficiente nella riga, dove può essere modificato.</td></tr><tr><td><strong>Controlli</strong></td><td>Un\'istruzione ciascuno, con la sintassi di EPANET, come in <code>LINK id OPEN IF NODE id BELOW value</code>. Sotto ciascuno, il riquadro indica se è stato compreso.</td></tr><tr><td><strong>Regole</strong></td><td>Più righe ciascuna, con la sintassi di EPANET: RULE, IF, AND, OR, THEN, ELSE e PRIORITY. Sotto ciascuna, il riquadro indica se è stata letta.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Rinominare, eliminare e cosa fa riferimento a una voce';
$ec_lang['lpn_guide_lib_refs_def']='<p>Un ID si cambia nella sua sezione. Un ID vuoto, o un ID già usato nella stessa sezione, non viene accettato. Rinominare una voce sposta ogni riferimento ad essa, in Base e in ogni scenario. Per un modello, i riferimenti sono il modello di richiesta di un nodo e il modello di ciascuna delle sue categorie di richiesta, il modello di richiesta di un Cliente, il modello del carico di un serbatoio, il modello di velocità di una pompa e il modello di richiesta predefinito.</p><p>Un modello in uso può essere eliminato, e ogni riferimento ad esso viene cancellato. Se era il modello di richiesta predefinito, un avviso indica cosa usano ora i nodi senza modello. Una curva, un tipo di tubazione o un elenco di raccordi in uso non viene eliminato. Il messaggio nomina gli elementi che lo usano, e a ciascuno va prima assegnata un\'altra curva, oppure va scollegato dal tipo o dall\'elenco.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Librerie e scenari';
$ec_lang['lpn_guide_lib_scn_def']='<p>Le <strong>Librerie</strong> sono uguali in ogni scenario. Uno scenario può indirizzare un elemento a una curva, un tipo di tubazione, un elenco di raccordi o un modello diverso, il che è un valore personalizzato di quell\'elemento, ma il contenuto di una voce non si personalizza. Una modifica a un modello, una curva, un tipo di tubazione o un elenco di raccordi lo cambia per ogni scenario, qualunque scenario sia aperto. Lo stesso vale per un insieme di controlli: uno scenario sceglie quale insieme di controlli usa, ma una modifica ai controlli e alle regole all\'interno di un insieme cambia quell\'insieme per ogni scenario che lo esegue. Il modello di richiesta predefinito è un\'impostazione e non una voce, e uno scenario può averne uno proprio.</p><p>Un controllo o una regola che fa riferimento a un elemento inattivo nello scenario aperto viene ignorato nella simulazione di quello scenario, e il riquadro <strong>Librerie</strong> lo elenca. Anche uno che fa riferimento a un elemento che il progetto non ha viene ignorato, con un avviso.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Controlli e regole in una simulazione';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Un controllo è una singola istruzione, per esempio LINK 10 OPEN AT TIME 1. Una regola è un blocco di righe che inizia con RULE. Qualunque sia la lingua della pagina, digita le parole chiave in inglese e i numeri nelle unità del progetto. <strong>Aggiungi un controllo</strong> inserisce un\'istruzione costruita a partire da questa rete, pronta da modificare.</p><p>Controlli e regole cambiano un risultato solo in una simulazione estesa nel tempo, cioè quando la <strong>Durata totale della simulazione</strong> è maggiore di 0. Una soluzione in regime stazionario non è modificata né dagli uni né dalle altre. Entrambi sono salvati con il progetto e scritti in un file EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='Importare librerie da un altro progetto';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>File</strong>, <strong>Importa…</strong>, <strong>Librerie…</strong> apre un altro file di progetto e copia da esso intere librerie in questo progetto. Una voce il cui nome è già usato qui viene saltata ed elencata, quindi nulla di ciò che c\'è già cambia. Compare un avviso quando il file e il progetto esprimono una grandezza in unità diverse, e le voci vengono importate così come sono scritte. I <strong>tipi di tubazione</strong> che fanno riferimento a un elenco di raccordi che questo progetto non ha vengono elencati; importa la libreria dei raccordi dallo stesso file per risolverli.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Apri l\'esempio Net1 e scegli <strong>Acqua</strong>, <strong>Librerie</strong>. <strong>Modelli</strong> contiene il modello 1, Demand Pattern, con 12 moltiplicatori distanziati di 2:00, che coprono 24:00, contrassegnato (predefinito). <strong>Curve</strong> contiene la curva 1, Pump Curve for Pump 9, una curva del <strong>Carico della pompa</strong> con un punto, 1500 gpm a 250 ft. <strong>Controlli</strong> contiene due istruzioni: la prima apre il collegamento 9 quando il nodo 2 scende sotto 110, e la seconda lo chiude quando il nodo 2 sale sopra 140. <strong>Regole</strong> contiene due regole che verificano l\'ora dell\'orologio e il livello della vasca 2.</p><p>Scegli <strong>Acqua</strong>, <strong>Calcola</strong>, e poi <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Variazioni di stato</strong>. La pompa L9 ora è chiusa alle 10:00, ora è aperta alle 15:00 e ora è chiusa alle 21:00, e la vasca N2 ora si sta svuotando alle 22:00. In <strong>Controlli</strong>, cambia 140 in 135 nel secondo controllo e scegli di nuovo <strong>Acqua</strong>, <strong>Calcola</strong>. L\'ultima chiusura passa alle 20:00, e la vasca N2 ora si sta svuotando alle 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Un modello si ripete per tutta la durata di una simulazione, quindi non deve coprirla per intero.</li><li>Un file EPANET non ha posto per un tipo di tubazione o un elenco di raccordi. Il file porta i numeri che ogni tubazione legge, e l\'esportazione indica quali tubazioni sono state appiattite.</li><li>La posizione e le dimensioni del riquadro <strong>Librerie</strong> sono conservate in questo browser. Le voci sono salvate con il progetto.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Aprire Proprietà';
$ec_lang['lpn_guide_prop_open_def']='<p>In modalità <strong>Seleziona</strong>, fai clic su un nodo, un collegamento, un Testo o un Cliente per aprire <strong>Proprietà</strong> accanto ad esso, o dove il riquadro è stato spostato l\'ultima volta. Maiusc+clic su un altro elemento lo aggiunge alla selezione. Con più di un elemento selezionato, il riquadro elenca ciò che si può impostare su tutti insieme (vedi Più elementi selezionati, sotto). Una Figura non ha un riquadro <strong>Proprietà</strong>, perché i suoi punti si modificano sulla mappa.</p><p>Il menu del clic destro di un nodo o di un collegamento ha <strong>Copia proprietà</strong>, <strong>Incolla proprietà nella selezione</strong> e <strong>Grafico di serie temporali</strong>. Su un touch screen, tieni premuto sull\'elemento per lo stesso menu. Il <strong>Grafico di serie temporali</strong> richiede i risultati di una simulazione estesa nel tempo.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Modificare un valore';
$ec_lang['lpn_guide_prop_edit_def']='<p>Un valore ha effetto quando il campo viene confermato, uscendone o premendo Invio. Viene letto nell\'unità indicata nella sua etichetta, senza conversione, e l\'etichetta sulla mappa, <strong>Tabelle</strong> e i risultati lo seguono. I valori calcolati sono righe di sola lettura senza campo in cui digitare. Per un collegamento seguono i suoi input, e per un nodo si trovano tra di essi. Sono i risultati dell\'ultimo calcolo, all\'istante mostrato, e con <strong>Ricalcola automaticamente</strong> deselezionato sono quelli dell\'ultimo <strong>Calcola</strong>.</p><p>Una tubazione che usa un tipo di tubazione mostra come disattivati i valori indicati dal tipo. Fai clic su <strong>Scollega dal tipo di tubazione</strong> per copiare quei valori nella tubazione e modificarli lì.</p>';
$ec_lang['lpn_guide_prop_id_term']='L\'ID';
$ec_lang['lpn_guide_prop_id_def']='<p>L\'ID si modifica nella barra del titolo. Non può contenere uno spazio o virgolette, e l\'ID di un nodo non può essere quello di un altro nodo, né quello di un collegamento quello di un altro collegamento. Un nodo e un collegamento possono avere lo stesso ID. Un ID rifiutato lascia al suo posto il vecchio e mostra un messaggio. Rinominare un elemento ne porta con sé i valori personalizzati degli scenari.</p>';
$ec_lang['lpn_guide_prop_scn_term']='In uno scenario';
$ec_lang['lpn_guide_prop_scn_def']='<p>In uno scenario diverso da Base, una modifica a un valore che gli scenari possono personalizzare viene memorizzata come valore personalizzato dello scenario aperto, e la riga è contrassegnata alla sua sinistra. La voce <strong>Scenari: gestione</strong> descrive i contrassegni ed elenca ciò che è uguale in ogni scenario: lo sono l\'ID, la <strong>Descrizione</strong> e il <strong>Tag</strong>. Un Cliente non ha valori per scenario. Cambiare scenario lascia <strong>Proprietà</strong> aperto sullo stesso elemento, mostrando i valori dello scenario che ora è aperto.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Più elementi selezionati';
$ec_lang['lpn_guide_prop_multi_def']='<p>Il titolo indica, per esempio, 2 selezionati. Il riquadro ha una sezione per ogni tipo di elemento nella selezione, intitolata con il nome del tipo e il numero di elementi di quel tipo, come in Tubazioni (2), e ogni sezione può essere compressa. Una sezione elenca le proprietà che <strong>Tabelle</strong> ha come colonne e che si possono impostare su ogni elemento di essa. I risultati e i valori indicati da un tipo di tubazione non sono elencati. Una riga mostra il valore comune agli elementi, o Vari dove differiscono.</p><p>Digitare un valore in una riga lo imposta su ogni elemento di quel tipo nella selezione. Una riga non toccata non scrive nulla. Un avviso indica il conteggio, come in Impostato Diametro (in) su 2., e un solo <strong>Annulla</strong> annulla l\'intera riga. In uno scenario diverso da Base i valori sono memorizzati come valori personalizzati.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Apri l\'esempio Net1 e fai clic sulla tubazione 10. <strong>Proprietà</strong> elenca gli input e poi i risultati all\'istante mostrato: <strong>Portata</strong> 1866,2 gpm, <strong>Velocità</strong> 2,4 ft/sec e <strong>Perdita di carico</strong> 19,12 ft H2O.</p><p>Fai clic sulla tubazione 113 e Maiusc+clic sulla tubazione 31. Il titolo indica 2 selezionati, l\'unica sezione è Tubazioni (2), e <strong>Diametro</strong> mostra Vari, perché la tubazione 31 è da 6 in. e la tubazione 113 da 8 in. Inserisci 10 per <strong>Diametro</strong>. L\'avviso indica Impostato <strong>Diametro</strong> (in) su 2., entrambe le tubazioni sono da 10 in., e un solo <strong>Annulla</strong> le riporta a 6 e 8 in.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Sezioni, e dove sono salvate le impostazioni';
$ec_lang['lpn_guide_set_where_def']='<p>L\'elenco a sinistra del riquadro porta a una sezione o a un sottotitolo. Le sezioni sono <strong>Visualizzazione</strong> (<strong>Etichette dei nodi</strong>, <strong>Colori dei nodi</strong>, <strong>Etichette dei collegamenti</strong>, <strong>Colori dei collegamenti</strong>, <strong>Cliente</strong> e <strong>Tutto</strong>), <strong>Mappa</strong>, <strong>Pagina</strong>, <strong>Elementi</strong> (<strong>Prefissi degli ID</strong>, <strong>Valori</strong> e <strong>Proprietà personalizzate</strong>), <strong>Calcolo</strong> (<strong>Risolutore</strong>, <strong>Unità</strong>, <strong>Tempo</strong>, <strong>Idraulica</strong>, <strong>Energia</strong> e <strong>Qualità dell\'acqua</strong>) e <strong>Crediti</strong>. Ogni sottotitolo indica se le sue impostazioni sono "<strong>Salvato con il progetto</strong>" o "<strong>Salvato in questo browser</strong>". Tutto è salvato con il progetto, tranne le impostazioni sotto <strong>Pagina</strong> e una riga in <strong>Risolutore</strong>, <strong>Mostra il riquadro di avanzamento dell\'esecuzione</strong>, che sulla riga stessa è contrassegnata "<strong>Salvato in questo browser</strong>".</p><p>La scheda <strong>Impostazioni</strong> in <strong>Tabelle</strong> elenca le stesse impostazioni come righe, con la loro <strong>Categoria</strong> e il loro <strong>Valore</strong>, così un\'impostazione si può anche trovare e verificare lì.</p>';
$ec_lang['lpn_guide_set_search_term']='Ricerca';
$ec_lang['lpn_guide_set_search_def']='<p>Digita una o più parole in <strong>Cerca nelle impostazioni</strong> per elencare solo le impostazioni che le menzionano tutte, nel nome o nel suggerimento. Una parola che corrisponde a un titolo mostra ogni impostazione sotto quel titolo. Per esempio, opacità elenca <strong>Opacità dei simboli (da 0 a 1)</strong> e <strong>Opacità dell\'immagine di sfondo (da 0 a 1)</strong>; opacità simbolo elenca solo la prima; e irrigatori elenca <strong>Esponente dell\'erogatore</strong>, il cui suggerimento menziona gli irrigatori e il cui nome no. La ricerca non cambia alcuna impostazione.</p>';
$ec_lang['lpn_guide_set_scn_term']='Impostazioni in uno scenario';
$ec_lang['lpn_guide_set_scn_def']='<p>In uno scenario diverso da Base, un valore digitato per un\'impostazione che gli scenari possono personalizzare viene memorizzato come valore personalizzato, e la riga è contrassegnata con un punto pieno. Un triangolo contrassegna un\'impostazione che gli scenari sotto quello aperto personalizzano. La voce <strong>Scenari: gestione</strong> elenca quali impostazioni si possono personalizzare. Le unità sono uguali in ogni scenario. Ripristina predefiniti è attenuato fuori da Base, e Applica questi valori dei nuovi elementi a ogni elemento esistente viene rifiutato lì, perché cambia il disegno stesso.</p>';
$ec_lang['lpn_guide_set_units_term']='Cambiare un\'unità';
$ec_lang['lpn_guide_set_units_def']='<p>Ogni grandezza ha la propria unità in <strong>Unità</strong>. Quando i valori nel progetto sono inseriti in quell\'unità, cambiarla pone prima una domanda. <strong>Converti</strong> riscrive i numeri per conversione, arrotondati ai <strong>Decimali</strong> indicati (vuoto significa nessun arrotondamento), così la rete resta fisicamente la stessa; un solo <strong>Annulla</strong> ripristina i numeri e l\'unità. <strong>Mantieni</strong> lascia ogni numero come digitato e lo legge nella nuova unità. <strong>Annulla</strong> lascia tutto com\'era.</p><p>Esempio su Net1: scegli mm per <strong>Diametro</strong> in <strong>Unità</strong>. Con il campo vuoto, <strong>Converti</strong> riscrive 13 valori, e la tubazione 10 mostra 457,2 mm. <strong>Mantieni</strong> lascia intatti i 13 valori, e la tubazione 10 mostra 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Nuovi elementi, e applicare valori a quelli esistenti';
$ec_lang['lpn_guide_set_assets_def']='<p>I <strong>prefissi degli ID</strong> e i <strong>Valori</strong> valgono per gli elementi disegnati da ora in poi. Non cambiano gli elementi già disegnati. <strong>Applica a tutti</strong>, accanto a un <strong>prefisso dell\'ID</strong>, dà a ogni elemento esistente di quel tipo un ID che inizia con il prefisso; ciascuno mantiene il proprio numero, e un ID che non termina con un numero non viene cambiato. Applica questi valori dei nuovi elementi a ogni elemento esistente sostituisce quelle proprietà su ogni elemento esistente, dopo una domanda, ma solo per le proprietà le cui etichette sono mostrate sulla mappa. <strong>Annulla</strong> lo ripristina.</p>';
$ec_lang['lpn_guide_set_reset_term']='Ripristina predefiniti e Ricomincia da zero';
$ec_lang['lpn_guide_set_reset_def']='<p>Ripristina predefiniti chiede prima conferma, e poi riporta ai valori originali i <strong>prefissi degli ID</strong>, i valori dei nuovi elementi, le impostazioni del risolutore, l\'aspetto della mappa, la posizione della legenda e le etichette visibili del progetto aperto. La rete non cambia, gli altri progetti non sono interessati, e un solo <strong>Annulla</strong> rimette a posto le impostazioni.</p><p><strong>Ricomincia da zero</strong> chiede prima conferma, e poi elimina ogni progetto, ogni immagine di sfondo, tutte le impostazioni e le scelte di unità salvate in questo browser, e ricarica la pagina come la vedrebbe un nuovo visitatore. Non si può annullare.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Leggere una riga';
$ec_lang['lpn_guide_tb_row_def']='<p>Ogni riga è un pulsante della barra degli strumenti, nell\'ordine della barra, con una linea tra i gruppi. Una riga mostra l\'icona, il nome e il suggerimento del pulsante, poi i suoi tasti. Dove una voce di menu fa la stessa cosa, la riga mostra anche il percorso del menu dopo le parole Anche in. Fare clic su una riga indica il pulsante sulla barra degli strumenti. Non esegue mai il pulsante. Quando il pulsante non è sullo schermo, la riga apre la voce di menu che fa la stessa cosa.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Nomi attenuati';
$ec_lang['lpn_guide_tb_dim_def']='<p>Un nome attenuato appartiene a un pulsante che ora non è sullo schermo. Un pulsante che è sullo schermo non è attenuato, che possa o no agire in quel momento. <strong>Calcola</strong> è attenuato mentre <strong>Ricalcola automaticamente</strong> è selezionato, perché il pulsante compare solo quando quell\'impostazione è deselezionata.</p><p>Su un telefono in modalità verticale, sulla barra degli strumenti restano solo i cinque controlli di esecuzione. Ogni altro nome è attenuato, e fare clic su uno apre la voce di menu che fa la stessa cosa. Il pulsante <strong>Pannello inferiore</strong> non ha una voce di menu, quindi la sua riga può solo dire che il controllo non è sullo schermo.</p>';
$ec_lang['lpn_guide_tb_two_term']='Pulsanti con un triangolo in un angolo';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Adatta tutto alla vista</strong> e <strong>Seleziona una finestra</strong> hanno un piccolo triangolo nell\'angolo in basso a destra. Premere il pulsante una seconda volta, senza premere altro nel frattempo, lo cambia: <strong>Adatta tutto alla vista</strong> diventa <strong>Zoom finestra</strong>, e <strong>Seleziona una finestra</strong> passa ciclicamente tra le forme finestra, lazo e poligono. Fare clic sull\'angolo di <strong>Adatta tutto alla vista</strong> entra subito in <strong>Zoom finestra</strong>, senza adattare la vista.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Leggere l\'elenco dei menu';
$ec_lang['lpn_guide_mn_list_def']='<p>L\'elenco è tratto dai menu stessi: <strong>File</strong>, <strong>Modifica</strong>, <strong>Mappa</strong>, <strong>Acqua</strong> e <strong>Guida</strong>, ciascuno sotto il proprio titolo, con le voci di un sottomenu rientrate sotto la voce che lo apre e una linea tra i gruppi. Esclude le voci nascoste in questo momento, i titoli all\'interno di un menu e le voci con nomi tratti dal progetto o dal browser, come i nomi degli scenari. Scende di un solo sottomenu, e non ha una voce per il menu Lingua. Una voce attualmente disattivata è comunque elencata, senza alcun segno che indichi che è disattivata. Fare clic su una voce apre il menu e il sottomenu con quella voce indicata. Non la esegue mai.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Menu da tastiera';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Le lettere dopo Alt+Maiusc sono tasti in posizioni fisse, F per <strong>File</strong>, E per <strong>Modifica</strong>, M per <strong>Mappa</strong>, W per <strong>Acqua</strong>, H per <strong>Guida</strong> e L per Lingua, su ogni layout di tastiera e in ogni lingua. Dopo F10, la sola lettera di un menu lo apre, ed Esc sulla barra dei menu riporta il focus dove era.</p><p>Le voci che solo un puntatore può usare non hanno una lettera, e i tasti freccia le saltano. Comprendono <strong>Vertici</strong>, le tre selezioni di area, gli strumenti <strong>Inserisci</strong>, <strong>Zoom finestra</strong> e <strong>Schermata</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Annulla e Ripeti';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z annulla l\'ultima modifica, e Ctrl+Y o Ctrl+Maiusc+Z la ripete. In una cella di <strong>Tabelle</strong>, i tasti appartengono al progetto finché la cella è solo selezionata, e al testo della cella una volta iniziata la digitazione. La pagina conserva gli ultimi 20 passi, solo in memoria, e cambiare progetto li cancella. Un passo ripristina gli scenari, lo scenario aperto e le unità insieme al disegno.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Canc o Backspace elimina la selezione, tranne mentre si digita in un campo, dove il tasto modifica il testo del campo. Senza nulla di selezionato, Canc mostra un messaggio che nulla è selezionato, e Backspace non fa nulla. Un solo <strong>Annulla</strong> annulla l\'eliminazione di più elementi. In uno scenario diverso da Base, Elimina non rimuove un elemento che esiste in Base; la voce <strong>Scenari: gestione</strong> descrive cosa fa.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Un Esc che chiude un menu, un elenco a discesa o un riquadro non fa altro. I riquadri <strong>Proprietà</strong>, <strong>Impostazioni</strong> e <strong>Librerie</strong> si chiudono solo quando il focus è nel riquadro e il puntatore è sopra di esso. Se nessuno di questi è aperto, Esc riporta lo strumento attivo a <strong>Seleziona</strong>, e in <strong>Seleziona</strong> cancella la selezione. Una tubazione disegnata a metà richiede un Esc per abbandonarla e un secondo per tornare a <strong>Seleziona</strong>. In un campo, Esc appartiene al campo.</p>';
$ec_lang['lpn_guide_map_letters_term']='Lettere, cifre e tasti dello zoom';
$ec_lang['lpn_guide_map_letters_def']='<p>W avvia <strong>Zoom finestra</strong>, A avvia la selezione di un\'area (premendo di nuovo A si passa ciclicamente tra finestra, lazo e poligono), e F disegna una Figura. Il tasto più o uguale ingrandisce, e il tasto meno rimpicciolisce, di un passo della rotellina. Questi tasti e le cifre da 0 a 9 non fanno nulla sulla mappa quando un altro tasto ne fa una scorciatoia, come Ctrl+C, non fanno nulla mentre si digita in un campo, e lasciano le lettere di un menu aperto alle sue voci. Una cifra digitata su una cella selezionata di <strong>Tabelle</strong> sovrascrive la cella invece di scegliere uno strumento.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Le schede';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Per aprire il pannello, fai clic sul pulsante <strong>Pannello inferiore</strong> o scegli <strong>Acqua</strong>, <strong>Tabelle</strong>. Le sue schede, da sinistra a destra, sono <strong>Nodi</strong>, <strong>Serbatoi</strong>, <strong>Vasche</strong>, <strong>Tubazioni</strong>, <strong>Pompe</strong>, <strong>Valvole</strong>, Testo, <strong>Clienti</strong>, <strong>Figure</strong>, <strong>Impostazioni</strong>, <strong>Scenari</strong>, <strong>Serie temporale</strong>, <strong>Profilo</strong>, <strong>Frequenza</strong> e <strong>Bilancio delle portate</strong>. La scheda <strong>Scenari</strong> compare quando <strong>Modalità base</strong> è deselezionata. Larghezza, ordine e visibilità delle colonne sono conservati in questo browser, non nel progetto.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Selezionare, inserire e modificare una cella';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Una cella si trova in uno di tre stati. Finché è solo selezionata, i tasti freccia si spostano da una cella all\'altra, e Ctrl+Z è l\'<strong>Annulla</strong> del progetto. Digitare un carattere su una cella selezionata avvia un inserimento: il testo digitato sostituisce il valore, e un tasto freccia lo conferma e passa alla cella successiva. F2 o un doppio clic apre la cella per modificarla: il cursore è nel valore, e i tasti freccia spostano il cursore. In un inserimento e in una modifica, Ctrl+Z annulla la digitazione. Esc annulla l\'inserimento o la modifica e lascia la cella selezionata.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Riempimento, filtri e scenari';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D riempie verso il basso un intervallo selezionato a partire dalla sua riga superiore, e Ctrl+Invio lo riempie con il valore della cella attiva. Entrambi lasciano intatti la colonna <strong>ID</strong> e le celle di sola lettura, e un avviso indica quante celle sono state riempite e quante non sono state cambiate. Ctrl+Maiusc+L mostra solo gli elementi selezionati sulla mappa. Con un filtro attivo, Ctrl+A e Ctrl+D agiscono solo sulle righe mostrate, e una riga modificata in modo da non corrispondere più resta finché il filtro non viene applicato di nuovo.</p><p>In uno scenario diverso da Base, la modifica di una cella, Ctrl+D, Ctrl+Invio e un incolla vengono memorizzati come valori personalizzati dello scenario aperto.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Ancoraggio e schede';
$ec_lang['lpn_guide_bx_dock_def']='<p>L\'angolo della barra del titolo di un riquadro ha <strong>Ancora a sinistra della mappa</strong>, <strong>Ancora a destra della mappa</strong> e <strong>Mobile</strong>, e, una volta ancorato il riquadro, <strong>Nascondi automaticamente</strong>. Un riquadro ancorato è una colonna accanto alla mappa. Con <strong>Nascondi automaticamente</strong>, è una scheda su una sottile striscia al bordo della mappa. La scheda apre il riquadro al passaggio del puntatore, dopo 150 ms con un mouse o una penna, oppure con un clic o un tocco. Il riquadro si ritira nella sua scheda quando il puntatore l\'ha lasciato e il focus non è al suo interno, quando premi in un punto qualsiasi al di fuori di esso o quando premi Esc. Un riquadro ritirato è comunque aperto. Una voce di menu o un pulsante della barra degli strumenti che lo apre lo fa uscire dalla sua scheda.</p><p>Trascinare un riquadro ancorato dalla sua barra del titolo lo rende mobile e disattiva il nascondimento automatico. I riquadri ancorati da un lato condividono un\'unica larghezza, e la mappa ne conserva almeno 320 px. Le schede si riordinano trascinandole o premendo Alt+Su o Alt+Giù su una scheda con il focus.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Cosa ricorda un riquadro';
$ec_lang['lpn_guide_bx_keep_def']='<p>Ogni riquadro conserva in questo browser dove è mobile, le sue dimensioni, se è aperto, il lato di ancoraggio, se si nasconde automaticamente, la larghezza da ancorato e la posizione della sua scheda. <strong>Proprietà</strong>, <strong>Criticità: analisi</strong>, <strong>Scala della richiesta</strong> e <strong>Taratura</strong> conservano solo il lato di ancoraggio, il nascondimento automatico, la posizione della scheda e se sono aperti; dove sono mobili vale per un solo caricamento della pagina. Un browser senza un layout salvato parte con alcuni riquadri ancorati come schede, e nulla viene memorizzato finché un riquadro non viene cambiato.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Su un telefono';
$ec_lang['lpn_guide_bx_phone_def']='<p>A 640 px o meno di larghezza, un riquadro ancorato è sempre una scheda a nascondimento automatico e si apre come pannello sopra la mappa. Nulla è fissato. Un riquadro non ancorato riempie la finestra.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Cosa si chiede a ogni nodo';
$ec_lang['lpn_guide_ff_asks_def']='<p>Ogni nodo verificato è sottoposto a due verifiche, su una copia della rete al passo temporale sullo schermo e nello scenario aperto. La prima chiede quanta portata il nodo può erogare mantenendo la pressione residua. Una portata viene prelevata dal nodo, e calcoli ripetuti la restringono, fino a un tetto pari a 10000 gpm. Un nodo che mantiene ancora la pressione residua al tetto viene riportato come erogante più del tetto. La seconda verifica, il controllo di progetto, preleva la portata richiesta dal nodo e chiede se un altro nodo nel suo ambito scende sotto la <strong>Pressione minima di sistema consentita</strong>, o se una tubazione nel suo ambito supera la <strong>Velocità massima consentita</strong>. Il controllo di progetto non viene eseguito quando il suo ambito è <strong>Nessuna</strong>.</p><p>Un nodo con una propria proprietà <strong>Portata antincendio richiesta</strong> è verificato rispetto a quel valore, e ogni altro nodo rispetto al valore nel riquadro.</p>';
$ec_lang['lpn_guide_ff_result_term']='Leggere i risultati';
$ec_lang['lpn_guide_ff_result_def']='<p>Il riepilogo conta i nodi che hanno superato tutte le verifiche, i nodi che non hanno superato la portata antincendio e i nodi che hanno influito sul resto del sistema. La tabella elenca, per ogni nodo verificato, la <strong>Pressione statica</strong> prima che venga prelevata una portata antincendio, la <strong>Portata richiesta</strong>, la <strong>Pressione alla portata richiesta</strong>, la <strong>Portata disponibile</strong>, la <strong>Residua mantenuta</strong>, l\'<strong>Effetto peggiore</strong> e il <strong>Limite di progetto</strong> del controllo di progetto, il numero di <strong>Calcoli</strong>, cioè il numero di soluzioni dell\'intera rete, e i <strong>Modi di insuccesso</strong>. Una cella senza numero mostra un trattino, mai uno zero. Un nodo che non è stato possibile risolvere mostra il motivo al posto dei numeri. La tabella stampa al massimo 200 nodi e indica quanti non ne ha stampati.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Anelli, Ferma e un\'analisi alla volta';
$ec_lang['lpn_guide_ff_marks_def']='<p>Dopo un calcolo, il cerchio di ogni nodo verificato è delineato sulla mappa in base al suo risultato, e i contorni differiscono per tratteggio oltre che per colore. Scegli <strong>Nodi selezionati</strong> per verificare solo i nodi selezionati sulla mappa; qualsiasi altra cosa selezionata viene contata e non verificata. <strong>Ferma</strong> termina un calcolo e conserva i nodi già completati. Solo una delle analisi della portata antincendio, della criticità e della scala della richiesta viene eseguita alla volta.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Apri l\'esempio Net1, scegli <strong>Acqua</strong>, <strong>Analizza</strong>, <strong>Analisi della portata antincendio…</strong> e fai clic su <strong>Calcola</strong> con il riquadro così com\'è all\'apertura. Il passo temporale è 0:00, e il calcolo risolve l\'intera rete 135 volte. Otto dei nove nodi superano tutte le verifiche. Il nodo N32 non supera la portata antincendio: la sua pressione statica è 111 psi, restano solo 1,19 psi alla portata richiesta di 1000 gpm, e la sua portata disponibile è 892 gpm. Il nodo N31 può erogare 1339 gpm, e il nodo N12 più di 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Cosa fa ogni caso';
$ec_lang['lpn_guide_cr_case_def']='<p>Per ogni collegamento nell\'ambito, il collegamento viene reso inattivo su una copia della rete, e la copia viene risolta al passo temporale sullo schermo nello scenario aperto. Un calcolo è una soluzione per ogni collegamento più una senza nulla di rotto. Un nodo rimasto senza un percorso aperto verso un serbatoio o una vasca è isolato: viene rimosso prima della soluzione, e la sua richiesta è contata come <strong>Richiesta non servita</strong>. Una vasca non è una sorgente. Un collegamento la cui perdita lascia un nodo con richiesta senza un percorso aperto verso un serbatoio o un nodo di alimentazione (un nodo con richiesta negativa) è classificato come non superato, qualunque siano le pressioni, e quei nodi sono elencati nella colonna dei nodi isolati dopo le parole rimasti senza alimentazione; anche un nodo di alimentazione che è esso stesso isolato vi è elencato. Nell\'intera simulazione una vasca alimenta finché non si svuota, cosa che la colonna di svuotamento della vasca riporta, quindi un nodo alimentato solo da una vasca non è elencato come rimasto senza alimentazione. Tra i nodi ancora collegati, <strong>Nodi sotto il minimo</strong> elenca quelli la cui pressione scende sotto la <strong>Pressione minima consentita</strong>. Un nodo che è già sotto di essa senza nulla di rotto non viene contato a carico di alcun collegamento, e il riepilogo indica quanti sono. La <strong>Pressione minima consentita</strong> è la stessa impostazione del riquadro <strong>Pressione minima di sistema consentita</strong> della <strong>Portata antincendio: analisi</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Rami terminali, e l\'elenco';
$ec_lang['lpn_guide_cr_dead_def']='<p>Un collegamento terminale è uno la cui rimozione isola dei nodi raggiungibili solo attraverso di esso. Tutto ciò che sta oltre è la sua perdita, quindi con <strong>Salta i rami terminali</strong> selezionato il collegamento non viene risolto, e il riepilogo indica quanti sono stati saltati. L\'elenco mostra, per ogni collegamento, la <strong>Richiesta non servita</strong>, i <strong>Nodi isolati</strong> e i <strong>Nodi sotto il minimo</strong>, ciascuno con il numero e i primi cinque ID, e un clic su un ID porta ad esso sulla mappa. I collegamenti che costano qualcosa al sistema sono elencati per primi finché non si fa clic su un\'intestazione di colonna per ordinare, e il riepilogo li conta rispetto al numero di collegamenti verificati. Scegli <strong>Collegamenti selezionati</strong> per rompere solo i collegamenti selezionati sulla mappa.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Apri l\'esempio Net1, scegli <strong>Acqua</strong>, <strong>Analizza</strong>, <strong>Analisi di criticità…</strong>, inserisci 116 per <strong>Pressione minima consentita</strong> e fai clic su <strong>Calcola</strong>. Il passo temporale è 0:00, e il calcolo risolve l\'intera rete 14 volte. L9 (la pompa) e L10 lasciano alla sola vasca l\'alimentazione della rete, quindi ciascuno è classificato come non superato ed elenca i nodi come rimasti senza alimentazione. Quattro dei 13 collegamenti portano un nodo sotto 116 psi quando sono fuori servizio: L9 (N10, N11 e N21), L10 (N11 e N21), L111 (N21 e N22) e L112 (N21 e N22). Due nodi sono già sotto 116 psi senza nulla di rotto e non vengono contati. Poiché Net1 è a maglie, perdere un collegamento non isola mai un nodo.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Calcola</strong> moltiplica le richieste dei nodi scelti per la <strong>Scala della richiesta</strong>, su una copia della rete al passo temporale sullo schermo e nello scenario aperto. Esegue due soluzioni, una con le richieste così come sono e una scalata. Il risultato elenca le <strong>Pressioni minime</strong> e le <strong>Velocità massime</strong>, ciascuna con il valore <strong>Scalato</strong> accanto a quello <strong>Non scalato</strong>, che è il valore mostrato dalla mappa. Ogni elenco contiene dieci righe, e il riquadro indica quanti collegamenti non mostra. La <strong>Scala della richiesta</strong> si applica in aggiunta al moltiplicatore della richiesta dello scenario aperto, e non viene mai salvata nel progetto.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Trova</strong> cerca scale della richiesta da 0 a 20, con approssimazione a 0,01, per la più grande con cui ogni nodo scelto mantiene almeno la <strong>Pressione minima consentita</strong>. Riporta la scala e la pressione minima lì, e lo stesso per il passo successivo, dove la pressione scende per la prima volta sotto il limite. Se le richieste come inserite lasciano già un nodo sotto il limite, la risposta è contrassegnata con un segnale di avvertimento. Se ogni nodo mantiene il limite a 20, la risposta lo dice. <strong>Ferma</strong> termina una ricerca senza una risposta. La <strong>Pressione minima consentita</strong> è la stessa impostazione del riquadro <strong>Pressione minima di sistema consentita</strong> della <strong>Portata antincendio: analisi</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Nodi, e il passo temporale';
$ec_lang['lpn_guide_ds_scope_def']='<p>Con <strong>Nodi selezionati</strong>, solo i nodi selezionati sulla mappa vengono scalati e verificati. Gli altri nodi restano come sono, e quelli che scendono sotto il limite sono elencati senza limitare la risposta. Viene scalato solo il passo temporale sullo schermo, e livelli e stati sono presi da esso. Per verificare il picco, sposta l\'orologio sulla richiesta di punta prima di eseguire il calcolo.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Apri l\'esempio Net1 e scegli <strong>Acqua</strong>, <strong>Analizza</strong>, <strong>Scala della richiesta…</strong>. Al passo temporale 0:00, fai clic su <strong>Trova</strong> con il riquadro così com\'è all\'apertura. Ogni nodo mantiene almeno 20 psi fino a una scala della richiesta di 5,76, dove la pressione minima è 20,11 psi al nodo N32. A 5,77 è 19,8 psi, e la ricerca ha richiesto 13 soluzioni. Inserisci 3 per <strong>Scala della richiesta</strong> e fai clic su <strong>Calcola</strong>: il nodo N32 scende da 111 psi, non scalato, a 85,99 psi, e il collegamento L112 sale da 0,535 ft/s a 3,13 ft/s.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Leggere il rapporto';
$ec_lang['lpn_guide_en_read_def']='<p>Scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Energia delle pompe</strong>. Il rapporto integra la potenza di ogni pompa sull\'ultima simulazione estesa nel tempo, quindi richiede una <strong>Durata totale della simulazione</strong> maggiore di 0 e un calcolo. Per ogni pompa elenca <strong>% del calcolo</strong>, Effic., <strong>kW medi</strong>, <strong>kW di picco</strong>, kWh e <strong>Costo</strong>. I <strong>kW medi</strong> sono la media mentre la pompa era in funzione, non sui periodi di inattività. Sotto la tabella ci sono l\'<strong>Energia usata</strong>, il <strong>Costo dell\'energia</strong>, l\'<strong>Utilizzo di potenza di picco</strong>, il <strong>Costo del picco della domanda</strong> e il <strong>Costo totale</strong>. Una rete senza pompe non ha nulla da riportare.</p>';
$ec_lang['lpn_guide_en_set_term']='Cosa determina i numeri';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Impostazioni</strong>, <strong>Energia</strong> contiene l\'<strong>Efficienza della pompa (percento)</strong>, usata per ogni pompa che non ha una curva di efficienza, il <strong>Prezzo dell\'energia</strong> per un chilowattora, un <strong>Modello di prezzo</strong> che moltiplica il prezzo a ogni passo del modello, il <strong>Costo di picco della domanda</strong> per kW e un testo <strong>Valuta</strong> che viene stampato accanto ai costi e non li converte. Una pompa può avere il proprio prezzo, modello di prezzo e curva di efficienza in <strong>Proprietà</strong>. I prezzi, il modello, il costo di picco della domanda, l\'<strong>Efficienza della pompa (percento)</strong> e i valori propri di una pompa si trovano nella categoria <strong>Costo dell\'energia</strong>, quindi uno scenario può personalizzarli. Quando non è indicato alcun prezzo, o il prezzo è zero, ogni costo è zero e il rapporto lo dice. L\'applicazione non suggerisce alcun prezzo.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Apri l\'esempio Net1, che ha una durata totale della simulazione di 24:00, e calcola. Scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Energia delle pompe</strong>. La pompa L9 funziona per il 65,71% della simulazione con un rendimento del 75%, e usa in media 96,22 kW, 96,71 kW al picco e 1518 kWh. Non è indicato alcun prezzo, quindi il costo è 0 e il rapporto lo dice. Inserisci 0,12 per <strong>Prezzo dell\'energia</strong> in <strong>Impostazioni</strong>, <strong>Energia</strong>, e calcola di nuovo: il costo di L9 è 182, il <strong>Costo totale</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Cos\'è il tracciato';
$ec_lang['lpn_guide_ct_what_def']='<p>Scegli <strong>Acqua</strong>, <strong>Grafici</strong>, <strong>Curve di livello</strong>. La voce seleziona <strong>Mostra tracciato</strong> nello scenario aperto e apre il riquadro; il tracciato è disegnato con il <strong>Riempimento</strong> e le curve di livello come il riquadro li ha impostati, che per un nuovo progetto sono un riempimento sfumato con curve etichettate. Il tracciato estende i colori dei nodi lungo le tubazioni e fino a un multiplo stabilito della lunghezza mediana delle tubazioni accanto ad esse, sfumando nella parte esterna. La sua proprietà è quella scelta in <strong>Colora i nodi in base a</strong>, in <strong>Impostazioni</strong>, <strong>Visualizzazione</strong>, <strong>Colori dei nodi</strong>; con <strong>Nessun colore</strong> non c\'è nulla da tracciare, e il riquadro lo dice. Non colora attraverso pompe, valvole o collegamenti chiusi. La riga sotto la legenda dei colori indica quanti nodi e tubazioni usa il tracciato, la fascia accanto alle tubazioni e l\'intervallo delle curve. Con troppo pochi nodi, lo dice.</p>';
$ec_lang['lpn_guide_ct_box_term']='Il riquadro';
$ec_lang['lpn_guide_ct_box_def']='<p>La prima riga del riquadro indica Usa le impostazioni del progetto "<strong>Colori dei nodi</strong>", e <strong>Colori dei nodi</strong> è un collegamento che apre <strong>Impostazioni</strong> in <strong>Visualizzazione</strong>, <strong>Colori dei nodi</strong>. Il tracciato estende la proprietà dei nodi scelta in <strong>Colora i nodi in base a</strong>, con lo <strong>Schema di colori</strong>, entrambi impostati lì; il riquadro non ha una proprietà o uno schema propri, e una modifica in <strong>Impostazioni</strong> compare subito nel tracciato. Con <strong>Nessun colore</strong> scelto, una seconda riga dice che non c\'è nulla da tracciare, non viene disegnato nulla, e il tracciato ritorna quando si sceglie di nuovo una proprietà. <strong>Mostra tracciato</strong> disegna o nasconde il tracciato e non cambia altro: quando è deselezionata, il <strong>Riempimento</strong>, le <strong>Curve di livello</strong>, le <strong>Etichette</strong> e le altre impostazioni conservano i loro valori e non hanno effetto, e quando è selezionata agiscono come impostato; i colori dei nodi restano in ogni caso. Il riquadro contiene il <strong>Riempimento</strong> (<strong>Nessuno</strong>, <strong>Sfumato</strong> o <strong>Bande</strong>, che dipinge ogni classe in tinta unita), l\'<strong>Opacità del riempimento</strong>, la <strong>Fascia (× lunghezza mediana delle tubazioni)</strong> e le <strong>Curve di livello</strong>, con il loro <strong>Intervallo</strong> e le loro <strong>Etichette</strong>. In un progetto collocato sulla Terra, il riquadro può anche prendere il terreno tra i nodi da Mapbox DEM, dopo che il visitatore ha accettato di inviare i numeri di tessera dell\'area della rete. Queste impostazioni sono salvate con il progetto e possono essere personalizzate da uno scenario. Il tracciato cambia solo la visualizzazione, non la rete.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Apri l\'esempio Net1, scegli <strong>Impostazioni</strong>, <strong>Visualizzazione</strong>, <strong>Colori dei nodi</strong>, e sotto <strong>Colora i nodi in base a</strong> scegli <strong>Pressione</strong>. Poi scegli <strong>Acqua</strong>, <strong>Grafici</strong>, <strong>Curve di livello</strong>. Il tracciato a curve di livello mostra la pressione, e la riga sotto la legenda dei colori indica 9 nodi, 11 tubazioni, una fascia di 2,5 volte la lunghezza mediana delle tubazioni accanto ad esse, e curve ogni 5 psi. La pompa, il collegamento 9, non è una delle 11 tubazioni. I nodi mantengono i loro colori dopo che <strong>Mostra tracciato</strong> è stata deselezionata, e il <strong>Riempimento</strong> e le curve di livello conservano le loro impostazioni per quando viene selezionata di nuovo.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Cosa contiene il rapporto';
$ec_lang['lpn_guide_rr_what_def']='<p>Scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Calcolo</strong>. Il rapporto <strong>Simulazione: rapporto</strong> è il rapporto stampato di una simulazione, con il formato e le parole del rapporto di EPANET. La riga è grigia finché la rete non è stata calcolata. Lo scrive ciascuno dei due risolutori, per un singolo istante o per una simulazione estesa nel tempo, e la sua intestazione indica il risolutore usato. Inizia con quell\'intestazione e il nome della rete, poi conta nodi, serbatoi, vasche, tubazioni, pompe e valvole, poi indica le opzioni di analisi, e poi elenca lo stato idraulico della simulazione con i suoi avvisi. Il pulsante Copia copia il testo.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Apri l\'esempio Net1, che è già stato calcolato, e scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Calcolo</strong>. Il riepilogo conta 9 nodi, 1 serbatoio, 1 vasca, 12 tubazioni, 1 pompa e 0 valvole. La formula della perdita di carico è Hazen-Williams, il passo temporale idraulico è 1,00 hrs e la durata totale è 24,00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='Cosa viene elencato';
$ec_lang['lpn_guide_st_what_def']='<p>Scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Variazioni di stato</strong>. Ogni riga indica l\'istante di una variazione e la variazione: una pompa, una valvola o una tubazione ora aperta o ora chiusa, oppure una vasca ora in riempimento, in svuotamento, piena o vuota. Viene elencato anche un passo temporale che non è convergente del tutto. L\'elenco è in ordine temporale e contiene solo variazioni, non ogni passo. È letto dalla stessa simulazione estesa nel tempo del pannello <strong>Tabelle</strong> e del <strong>Rapporto completo</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Apri l\'esempio Net1 e scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Variazioni di stato</strong>. La vasca N2 ora si sta riempiendo alle 1:00, svuotando alle 11:00, riempiendo alle 16:00 e svuotando alle 22:00. La pompa L9 ora è chiusa alle 10:00, ora è aperta alle 15:00 e ora è chiusa alle 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Completo</strong>. La tabella ha una riga per ogni nodo e collegamento a ogni passo temporale di rapporto, nelle unità del pannello <strong>Tabelle</strong>. Le sue colonne sono <strong>Tipo</strong>, <strong>ID</strong>, <strong>Richiesta</strong>, <strong>Carico</strong>, <strong>Pressione</strong>, <strong>Concentrazione di cloro</strong>, <strong>Portata</strong>, <strong>Velocità</strong>, <strong>Perdita di carico</strong>, <strong>Carico della pompa</strong> e <strong>Stato</strong>, e una cella è vuota dove l\'elemento non ha quella grandezza. L\'elenco <strong>Passo temporale</strong> sceglie il passo mostrato, e <strong>Scarica CSV</strong>, <strong>Copia HTML</strong> e <strong>Stampa rapporto</strong> includono tutti i passi. Senza una simulazione a periodo esteso, la tabella mostra la soluzione corrente in un singolo istante.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Apri l\'esempio Net1 e scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Completo</strong>. I 24 elementi sono elencati a 25 passi di rapporto, da 0:00 a 24:00, il che fa 600 righe. A 0:00, il nodo 11 ha una richiesta di 150 gpm, un carico di 985,23 ft H2O e una pressione di 119,26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Cosa confronta il rapporto';
$ec_lang['lpn_guide_cal_what_def']='<p>Scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Taratura</strong>. L\'elenco <strong>Parametro</strong> sceglie cosa misura il file: <strong>Richiesta</strong>, <strong>Carico</strong>, <strong>Pressione</strong>, <strong>Concentrazione di cloro</strong>, <strong>Portata</strong> o <strong>Velocità</strong>. Si conserva un file per ogni parametro, e il pulsante <strong>Carica file di taratura…</strong> apre un selettore di file. Il rapporto ha tre pagine. <strong>Statistiche</strong> fornisce, per ogni punto, il numero di osservazioni, la media osservata, la media calcolata, l\'errore medio e l\'<strong>errore RMS</strong>, poi una riga <strong>Rete</strong> per tutti i punti insieme e la correlazione tra le medie. <strong>Grafico di correlazione</strong> pone ogni misura al suo valore osservato in orizzontale e al suo valore calcolato in verticale, con una linea diagonale dove i due coincidono. <strong>Confronti tra medie</strong> disegna le medie osservata e calcolata come una coppia di barre per ogni punto.</p><p>Il valore calcolato è letto dalla simulazione estesa nel tempo, e una misura tra due passi di rapporto viene confrontata con il valore interpolato tra di essi. Una misura fuori dagli istanti riportati dalla simulazione viene saltata e contata. Con una soluzione in un singolo istante, ogni misura viene confrontata con quell\'unico risultato, qualunque istante indichi il file. Il rapporto si compila dopo che la rete è stata calcolata.</p>';
$ec_lang['lpn_guide_cal_file_term']='Il file di taratura';
$ec_lang['lpn_guide_cal_file_def']='<p>Un file di testo con un ID del punto, un istante e un valore misurato su ogni riga. L\'istante è misurato dall\'inizio della simulazione, in ore decimali o ore:minuti. Un punto e virgola avvia un commento. Una riga con solo un istante e un valore appartiene al punto sopra di essa. I valori sono letti nelle unità del progetto, e il rapporto indica quale unità. Un punto che non è nella rete viene elencato e le sue misure sono contate come saltate, una riga che non si può leggere viene elencata per numero di riga, e il resto del file viene usato. Un file è conservato in memoria solo per il progetto aperto e per questo caricamento della pagina. Non è salvato con il progetto né su questo dispositivo. Quando il grafico <strong>Serie temporale</strong> mostra la stessa grandezza, i valori misurati vi sono disegnati come anelli.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Apri l\'esempio Net1, calcolalo e scegli <strong>Acqua</strong>, <strong>Rapporti</strong>, <strong>Taratura</strong>. Con <strong>Pressione</strong> scelto, carica un file che indica il nodo 11 come 118,5 psi a 0:00 e 121,0 psi a 12:00, il nodo 31 come 110,2 psi a 6:00 e 108,7 psi a 18:00, e il nodo 99 come 50 psi a 0:00, seguiti da una riga che non è un dato. Il rapporto indica che il file ha 5 misure in 3 punti, nomina il nodo 99 come non presente nella rete con 1 misura saltata, ed elenca la riga illeggibile. <strong>Statistiche</strong> mostra il nodo 11 con 2 osservazioni, una media osservata di 119,75 psi, una media calcolata di 116,53 psi, un errore medio di 3,98 e un <strong>errore RMS</strong> di 5,12. Il nodo 31 ha 109,45, 118,71, 9,26 e 9,79. La riga <strong>Rete</strong> ha 4 osservazioni, un errore medio di 6,62 e un <strong>errore RMS</strong> di 7,81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Uso della guida';
$ec_lang['lpn_guide_keys_term']='Scorciatoie da tastiera della guida';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Apre la guida sul pulsante della barra degli strumenti o sulla voce di menu sotto il puntatore o che ha il focus. Altrove, la apre con il campo di ricerca selezionato. Il tasto non la apre mentre si digita in un campo o mentre è aperta una domanda.</td></tr><tr><td>F1</td><td>Apre la guida sulla voce del riquadro che ha il focus.</td></tr><tr><td>Ctrl+K</td><td>Apre la guida con il campo di ricerca selezionato e con dentro l\'eventuale testo selezionato, fino a 80 caratteri. Sostituisce il Ctrl+K del browser, tranne mentre è aperta una domanda, quando la guida non si apre.</td></tr><tr><td>/</td><td>Seleziona il campo di ricerca mentre la guida ha il focus.</td></tr><tr><td>Esc</td><td>Mentre la guida ha il focus, la chiude e riporta il focus dove era.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Ricerca, link e cosa viene ricordato';
$ec_lang['lpn_guide_use_def']='<p>La ricerca ignora maiuscole e accenti ed elenca le righe e le voci che contengono il testo digitato. Scegliere una riga mostra dove si trova quel controllo. Non lo esegue mai. Su un telefono, dove la barra degli strumenti è ripiegata, una riga della barra degli strumenti apre la voce di menu che fa la stessa cosa.</p><p>L\'indirizzo della pagina segue la voce che si sta leggendo, come in <code>Looped-Network.php#guide</code>, quindi può essere copiato come link a quella voce. Chiudere la guida lo cancella. La guida ricorda in questo browser se era aperta, la sua posizione e dimensione, e se il suo elenco dei contenuti è nascosto. Su un telefono l\'elenco dei contenuti parte nascosto.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Anche in {menu}';
$ec_lang['lpn_guide_how_popup']='Proprietà si apre quando selezioni un elemento o un Testo.';
$ec_lang['lpn_guide_not_shown']='Questo controllo al momento non è sullo schermo.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Tabelle';
$ec_lang['lpn_hotkeys_map_heading']='Mappa';
$ec_lang['lpn_hotkeys_map_term']='Scorciatoie da tastiera della mappa';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 o Esc</td><td>Seleziona.</td></tr><tr><td>2</td><td>Aggiungi un nodo.</td></tr><tr><td>3</td><td>Aggiungi un serbatoio.</td></tr><tr><td>4</td><td>Aggiungi una vasca.</td></tr><tr><td>5</td><td>Aggiungi una tubazione.</td></tr><tr><td>6</td><td>Aggiungi una pompa.</td></tr><tr><td>7</td><td>Aggiungi una valvola.</td></tr><tr><td>8</td><td>Aggiungi un cliente.</td></tr><tr><td>9</td><td>Aggiungi un testo.</td></tr><tr><td>Delete</td><td>Elimina la selezione.</td></tr><tr><td>Ctrl+Z</td><td>Annulla l\'ultima modifica.</td></tr><tr><td>+ o =</td><td>Ingrandisci.</td></tr><tr><td>-</td><td>Riduci.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Zoom finestra</strong>: trascina un rettangolo sulla mappa per ingrandire quell\'area.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Menu';
$ec_lang['lpn_hotkeys_menu_term']='Scorciatoie da tastiera dei menu';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Maiusc+lettera</td><td>Apri il menu con quella lettera, poi premi la lettera di una voce per sceglierla. Le lettere compaiono mentre usi la tastiera. Su Mac, usa Ctrl+Opzione.</td></tr><tr><td>F10</td><td>Vai alla barra dei menu.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Schermata';
$ec_lang['lpn_hotkeys_snip_term']='Scorciatoie da tastiera della schermata';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Ritaglia, mentre <strong>Schermata</strong> è aperta.</td></tr><tr><td>E</td><td>Gomma, nella vista di annotazione.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Annulla</strong> e ripristina, nella vista di annotazione.</td></tr><tr><td>Esc</td><td><strong>Annulla</strong> un ritaglio, oppure esce dalla gomma. Nella vista di annotazione, la chiude quando non è stato disegnato nulla.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Qualcosa non va qui?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Nascosto';
$ec_lang['lpn_msglog_unhide']='Mostra';
$ec_lang['lpn_status_hidden_tip']='Mostra di nuovo sulla mappa il messaggio nascosto.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Segnala un errore in questa pagina. Si apre un riquadro in cui scegliere il problema, aggiungere un commento e inserire un indirizzo email se si desidera una risposta. Tutti i campi sono facoltativi, e non viene inviato nulla finché non premi Invia.';
$ec_lang['lpn_wrong_thanks']='Grazie. La segnalazione è stata ricevuta.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Messaggi predefiniti (facoltativo). Non viene inviato nulla finché non premi Invia.';
$ec_lang['lpn_fb_pick_numbers']='I numeri sembrano errati';
$ec_lang['lpn_fb_pick_broken']='Qualcosa non ha funzionato';
$ec_lang['lpn_fb_pick_wording']='La formulazione o la traduzione è errata';
$ec_lang['lpn_fb_pick_confusing']='Non è chiaro';
$ec_lang['lpn_fb_comment']='Commenti (facoltativo)';
$ec_lang['lpn_fb_email']='Email (facoltativa, solo se desideri una risposta)';
$ec_lang['lpn_fb_sends']='Cosa viene inviato: il nome di questa pagina, la tua lingua, la versione del sito, il codice del messaggio sulla mappa se presente, e ciò che hai scelto o digitato. Mai il tuo disegno né la tua rete. Il tuo indirizzo email serve solo per risponderti.';
$ec_lang['lpn_fb_send']='Invia';
$ec_lang['lpn_fb_sending']='Invio in corso…';
$ec_lang['lpn_fb_failed']='Il messaggio non ci è arrivato. Ciò che hai scritto è ancora qui, quindi puoi riprovare.';
$ec_lang['lpn_fb_bad_email']='Questo indirizzo email non sembra corretto. Correggilo, oppure lascialo vuoto.';
$ec_lang['lpn_fb_busy']='Negli ultimi minuti sono arrivati troppi messaggi. Ciò che hai scritto è ancora qui, quindi puoi riprovare più tardi.';
$ec_lang['lpn_status_example_opened']='Aperto {name} come copia. Salvalo con File, Salva con nome.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Questa pagina non è riuscita a determinare le dimensioni dell\'area di disegno, quindi la mappa mostra l\'ultima vista che è riuscita a calcolare. Ridimensionare la finestra la fa riprovare. Se il problema persiste, la causa più comune è un\'estensione del browser che blocca le misurazioni della pagina.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, scenari e controlli, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Quattro scenari sotto Base, il giorno medio: Giorno di massimo consumo (moltiplicatore della richiesta 1,5) e Ora di punta (2,25), ciascuno con uno scenario figlio di rottura della condotta principale. Un esempio fittizio di EPANET con cloro, 1 serbatoio, 1 vasca, 1 pompa e due controlli basati su regole. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, scenari e controlli, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Quattro scenari sotto Base, il giorno medio: Giorno di massimo consumo (moltiplicatore della richiesta 1,5) e Ora di punta (2,25), ciascuno con uno scenario figlio di rottura della condotta principale. Un esempio fittizio di EPANET con cloro, 1 serbatoio, 1 vasca, 1 pompa e due controlli basati su regole. Litri al secondo, con metri e millimetri.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='Un esempio di EPANET a Branford, Connecticut, convertito da galloni al minuto, piedi e pollici: 35 nodi e 1 vasca, senza serbatoio, senza pompa e senza valvole, di circa 2 km per 4 km. Il fluoruro, una sostanza non reattiva, entra da un\'unica sorgente. Litri al secondo, con metri e millimetri.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='Un esempio di EPANET a Branford, Connecticut: 35 nodi e 1 vasca, senza serbatoio, senza pompa e senza valvole, di circa 1 miglio per 2 miglia. Il fluoruro, una sostanza non reattiva, entra da un\'unica sorgente. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='Un esempio di EPANET a Novato, California, convertito da galloni al minuto, piedi e pollici, con la mappa del mondo sullo sfondo: 92 nodi, 3 vasche e 2 serbatoi, senza valvole, di circa 8 km di lato. Una simulazione a periodo esteso di 24 ore, con una traccia della sorgente dal Lake. Litri al secondo, con metri e millimetri.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='Un esempio di EPANET a Novato, California, con la mappa del mondo sullo sfondo: 92 nodi, 3 vasche e 2 serbatoi, senza valvole, di circa 5 miglia di lato. Una simulazione a periodo esteso di 24 ore, con una traccia della sorgente dal Lake. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Immagine di sfondo, non georeferenziata. 17 nodi, 1 serbatoio e 1 pompa. Un sito commerciale risolto per la portata antincendio sommata alla richiesta del giorno di massimo consumo, in un solo istante, disegnato su una planimetria del sito. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_tool_undo']='Annulla';
$ec_lang['lpn_confirm_example']='Questo aggiunge l\'esempio alla rete che hai già. Continuare?';
$ec_lang['lpn_field_diameter']='Diametro';
$ec_lang['lpn_demand_tip']='Portate prelevate dalla rete in questo nodo. Inserisci un numero negativo per la portata immessa nella rete qui.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Valori ({n}) che ora significano {unit}. Nulla è stato riscritto.';
$ec_lang['lpn_status_converted']='Valori ({n}) riscritti in {unit}.';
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
$ec_lang['lpn_units_length']='Lunghezza';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Coordinate della mappa';
$ec_lang['lpn_units_mapcoords_deg']='gradi';
$ec_lang['lpn_units_usft']='ft di rilievo USA';
$ec_lang['lpn_units_elevhead']='Quota e carico';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Gradiente di perdita di carico';
$ec_lang['lpn_result_gradient_tip']='Perdita di carico divisa per la lunghezza della tubazione. Usalo per confrontare tubazioni di lunghezza diversa rispetto a un unico limite di progetto.';
$ec_lang['lpn_result_water_age']='Età dell\'acqua';
$ec_lang['lpn_result_water_age_tip']='Tempo trascorso nel sistema dall\'acqua che raggiunge questo punto. Dove le portate si incontrano, il numero è la media delle età in arrivo, ponderata sulla portata. In una vasca è l\'età media dell\'acqua contenuta, quindi una vasca che si ricambia lentamente di solito contiene l\'acqua più vecchia di una rete. Non esiste un limite normativo con cui confrontarla, quindi valutala rispetto alle condizioni del sistema da modellare.';
$ec_lang['lpn_result_source_share']='Quota della sorgente';
$ec_lang['lpn_result_source_share_tip']='Quanta parte dell\'acqua che arriva in questo punto proviene dal nodo di traccia. È ciò che riporta l\'analisi Traccia sorgente.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Età media dell\'acqua';
$ec_lang['lpn_result_avg_source_share']='Quota media della sorgente';
$ec_lang['lpn_result_avg_concentration']='Concentrazione media';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Fattore di attrito';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Tasso di reazione';
$ec_lang['lpn_result_status']='Stato';
$ec_lang['lpn_result_status_open']='Aperto';
$ec_lang['lpn_result_status_closed']='Chiuso';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Energia potenziale dell\'acqua in questo nodo, espressa come altezza di colonna d\'acqua. È un\'altezza assoluta, mentre la pressione è una misura relativa (manometrica).';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Profondità';
$ec_lang['lpn_result_depth_tip']='Profondità dell\'acqua nella vasca all\'istante mostrato, misurata dal fondo della vasca: il carico meno la quota della vasca.';
$ec_lang['lpn_result_tank_volume']='Volume disponibile';
$ec_lang['lpn_result_tank_volume_tip']='Volume d\'acqua al di sopra della profondità minima dell\'acqua, quindi nullo a quella profondità. Il volume della vasca in EPANET comprende anche l\'acqua al di sotto della profondità minima, che conta comunque per la miscelazione e per l\'età dell\'acqua, quindi la quota della vasca resta al fondo della vasca.';
$ec_lang['lpn_result_pressure']='Pressione';
$ec_lang['lpn_result_flow']='Portata';
$ec_lang['lpn_result_velocity']='Velocità';
$ec_lang['lpn_result_headloss']='Perdita di carico';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Ripristina solo le impostazioni di questo progetto. Il disegno e gli altri progetti non vengono modificati. Per riutilizzare un insieme di impostazioni, salva un file di progetto che contenga solo le impostazioni.';
$ec_lang['lpn_reset_all_tip']='Elimina ogni progetto, ogni immagine di sfondo, ogni impostazione e le tue scelte di unità di misura, poi ricarica la pagina esattamente come la vede un visitatore alla prima visita. Questo è l\'unico ripristino che cancella tutto.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Questo calcolatore conserva le unità e i dati del progetto così come sono stati inseriti, ma in precedenza convertiva i numeri in unità SI per la memorizzazione. Questo progetto è stato salvato prima di quel cambiamento, quindi i suoi numeri sono memorizzati in SI. Convertirli un\'ultima volta nelle unità attuali? Per aiutarti a decidere, ecco alcuni diametri che verrebbero convertiti, con i valori prima e dopo:';
$ec_lang['lpn_v2_restore_yes']='Converti';
$ec_lang['lpn_v2_restore_never']='No. Non chiedere più.';
$ec_lang['lpn_v2_restore_no']='Chiudi, così posso controllare prima le unità attuali';
$ec_lang['lpn_storage_too_new']='Questo progetto è stato salvato da una versione più recente della pagina, quindi non può essere aperto qui.';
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
$ec_lang['lpn_tool_file']='File';
$ec_lang['lpn_menu_edit']='Modifica';
$ec_lang['lpn_menu_insert']='Inserisci';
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
$ec_lang['lpn_menu_map']='Mappa';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Mostra mappa stradale';
$ec_lang['lpn_basemap_satellite_show']='Mostra immagini satellitari';
$ec_lang['lpn_basemap_topo_show']='Mostra mappa topografica';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='georeferenziato';
$ec_lang['lpn_xymap']='locale';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Converti come…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Copia di {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Converti come';
$ec_lang['lpn_convas_coordsys_tip']='Il sistema di coordinate a cui viene convertita la copia. Quando differisce da quello di questo progetto, seguono due passaggi di posizionamento. Per un progetto già georeferenziato, entrambi i passaggi si aprono già completati, pronti per essere accettati o modificati.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Attuale: {crs}';
$ec_lang['lpn_convas_epsg']='Sistema di coordinate EPSG';
$ec_lang['lpn_convas_epsg_tip']='Scegli un sistema di coordinate dal registro EPSG. WGS 84 (EPSG:4326), latitudine e longitudine, è la scelta suggerita. WGS 84 / Pseudo-Mercator (EPSG:3857), comunemente detto Web Mercator, fornisce x e y in metri, e le sue distanze sulla mappa superano le distanze sul terreno allontanandosi dall\'equatore. Le lunghezze delle tubazioni sono calcolate come distanze sul terreno in entrambi i sistemi.';
$ec_lang['lpn_convas_unnamed']='Georeferenziazione locale (senza nome)';
$ec_lang['lpn_convas_unnamed_tip']='Coordinate locali nell\'unità di lunghezza, con la mappa del mondo collegata.';
$ec_lang['lpn_convas_none_tip']='Coordinate locali nell\'unità di lunghezza, senza mappa del mondo per ora.';
$ec_lang['lpn_convas_units_tip']='Le unità a cui viene convertita la copia.';
$ec_lang['lpn_convas_round']='Arrotonda i valori convertiti';
$ec_lang['lpn_convas_round_tip']='Il passo di arrotondamento, applicato solo ai numeri che questa conversione riscrive. I valori la cui unità non cambia sono lasciati come sono.';
$ec_lang['lpn_convas_round_none']='Nessun arrotondamento';
$ec_lang['lpn_convas_round_flow']='Richiesta e portata';
$ec_lang['lpn_convas_label_col']='Suffisso';
$ec_lang['lpn_convas_label_tip']='Testo aggiunto dopo questo valore nelle etichette della mappa della copia, come \' mm\' o \' gpm\'. Precompilato in base all\'unità scelta sopra; cancellalo per nessun suffisso.';
$ec_lang['lpn_convas_oneway']='Convertire all\'indietro è una seconda conversione, non un annullamento. Un numero convertito e riconvertito potrebbe non tornare esattamente come è stato digitato.';
$ec_lang['lpn_convas_ok']='Converti';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} è uno dei pochi sistemi di coordinate elencati privi di informazioni di proiezione utilizzabili, quindi non può essere usato come origine o destinazione della conversione. Non è stato convertito nulla.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='La copia convertita è {name}. Il progetto originale non è cambiato.';
$ec_lang['lpn_convas_cancelled']='Non è stato convertito nulla. La copia è chiusa, e il progetto originale non è cambiato.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Copia questo progetto in una nuova scheda e converte la copia nel sistema di coordinate e nelle unità che scegli. Quando il sistema di coordinate cambia, una procedura guidata ti accompagna prima nello zoom approssimativo della mappa dietro la tua rete, poi nel ridimensionamento e nella rotazione più precisi della rete sulla mappa. Questo progetto resta esattamente com\'è. Per georeferenziare senza convertire nulla, usa invece Mappa, Mappa del mondo, Collega.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Questo progetto è già georeferenziato, quindi la rete è già sulla mappa e non è stato spostato nulla. Verifica che sia nel punto giusto, poi premi il pulsante Colloca il modello qui e il pulsante Mantieni questo posizionamento.';
$ec_lang['lpn_georef_intro']='Collocare il modello richiede due passaggi. Il passaggio 1 è approssimativo: il modello resta fisso sullo schermo mentre sposti e ingrandisci la mappa dietro di esso, finché il sito non si trova sotto il modello a una scala all\'incirca corretta. Questo passaggio non prevede rotazione. Il passaggio 2 è preciso: trascina, ridimensiona e ruota il modello stesso. Il progetto parte da una mappa del mondo intero, quindi trova prima la posizione, poi premi il pulsante Colloca il modello qui.';
$ec_lang['lpn_georef_adjust']='Il modello è ora collegato alla mappa, quindi si sposta con la mappa. Trascina il modello per spostarlo, trascina un angolo per ridimensionarlo, oppure trascina la maniglia rotonda sopra il modello per ruotarlo. Oppure digita la distanza sul terreno e l\'angolo di rotazione qui sotto.';
$ec_lang['lpn_georef_step1']='Passaggio 1 di 2 — rapido';
$ec_lang['lpn_georef_step2']='Passaggio 2 di 2 — preciso';
$ec_lang['lpn_georef_step1_hint']='Il progetto resta fisso sullo schermo. Sposta e ingrandisci la mappa sottostante finché la mappa mostra all\'incirca la posizione corretta a una scala all\'incirca corretta, poi premi il pulsante Colloca il modello qui.';
$ec_lang['lpn_georef_detach']='Riprendilo';
$ec_lang['lpn_georef_size_prompt']='Larghezza approssimativa del progetto da est a ovest?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Concatena nodi e tubazioni: indica un punto sulla mappa per aggiungere un nodo, poi indica ogni punto successivo per aggiungere una tubazione e un nodo. Indica un nodo esistente per continuare da esso. Premi Esc per terminare la catena.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Figura';
$ec_lang['lpn_tool_add_shape_tip']='Disegna un punto, una polilinea o un poligono sulla mappa. Una Figura è un\'annotazione e non fa parte della rete. Indica ogni punto, poi indica di nuovo l\'ultimo punto, premi Invio o fai clic con il pulsante destro per terminare. Indica di nuovo il primo punto per chiudere la Figura in un poligono.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Seleziona un\'area: finestra, lazo o poligono.';
$ec_lang['lpn_area_selected']='{n} selezionati.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Nulla trovato in quell\'area.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Aggiungi e rimuovi i vertici delle tubazioni. Indica un punto su una tubazione per aggiungere un vertice, seleziona un vertice per rimuoverlo e trascina un vertice per spostarlo. Un vertice cambia la lunghezza automatica, ma non aggiunge né modifica le perdite minori (localizzate).';
$ec_lang['lpn_tool_undo_tip']='Lunghezza della cronologia di annullamento = 20 azioni';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Adatta l\'intera rete alla finestra della mappa. Per ingrandire invece a un rettangolo che trascini, premi W oppure fai clic sul piccolo triangolo nell\'angolo del pulsante della barra degli strumenti Adatta tutto alla vista. Vedi anche i comandi di zoom in alto a destra nella mappa.';
$ec_lang['lpn_tool_zoom_selection_tip']='Ingrandisci la mappa in modo che gli elementi selezionati riempiano la finestra della mappa. Seleziona prima uno o più elementi.';
$ec_lang['lpn_tool_zoom_window_tip']='Indica gli angoli oppure trascina un rettangolo. Premi di nuovo per Adatta tutto alla vista.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Trova e sostituisci semplice o complesso';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Barra degli strumenti';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Visibilità';
$ec_lang['lpn_color_legend_open_tip']='Premi per aprire le impostazioni di colorazione e cambiare questi colori.';
$ec_lang['lpn_color_node_field']='Colora i nodi in base a';
$ec_lang['lpn_color_link_field']='Colora i collegamenti in base a';
$ec_lang['lpn_color_ramp_sequential']='Sequenziale';
$ec_lang['lpn_color_ramp_diverging']='Divergente';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Numero di fasce';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Assegnazione delle fasce';
$ec_lang['lpn_color_ranges_note']='I limiti qui sotto restano fissi una volta impostati; non seguono i risultati man mano che cambiano. Scegliere un metodo di classificazione dei dati qui sopra imposta i limiti in base allo stato attuale del sistema. Se cambi un valore a mano, il metodo qui sopra diventa Manuale.';
$ec_lang['lpn_color_criterion_note']='Questo metodo trae i suoi limiti da uno standard di progetto, quindi il numero di colori resta fisso finché è scelto questo metodo.';
$ec_lang['lpn_color_break_number']='Un limite deve essere un numero. La mappa non è cambiata.';
$ec_lang['lpn_color_break_order']='Ogni limite deve essere maggiore di quello precedente. La mappa non è cambiata.';
$ec_lang['lpn_color_break_count']='Ci deve essere un limite in meno rispetto al numero di colori. La mappa non è cambiata.';
$ec_lang['lpn_color_ramp_qualitative']='Qualitativo';
$ec_lang['lpn_color_ramp_rainbow']='Arcobaleno';
$ec_lang['lpn_color_ramp_rainbow_eg']='come in EPANET';
$ec_lang['lpn_color_example_material']='Materiale';
$ec_lang['lpn_color_ramp_ylgnbu']='Da giallo a blu';
$ec_lang['lpn_color_ramp_rdylbu']='Da rosso a blu, passando per il giallo';
$ec_lang['lpn_georef_drop']='Colloca il modello qui';
$ec_lang['lpn_georef_finish']='Mantieni questo posizionamento';
$ec_lang['lpn_georef_scale']='Distanza sul terreno per unità di disegno';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Calcolata automaticamente. Modifica per cambiare. Inserisci 1 per usare le coordinate del file senza modifiche come distanza sul terreno, ad esempio per un file senza sistema di coordinate.';
$ec_lang['lpn_georef_rotation']='Rotazione antioraria (gradi)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Rotazione antioraria dell\'intero modello, per allinearlo al nuovo sistema di coordinate.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Collocare il modello in questa posizione sulla mappa? Potrai ancora trascinare i singoli elementi in seguito. Procedere converte tutte le coordinate in una sola volta. Per riavere le vecchie coordinate, chiudi questo progetto senza salvare e apri il progetto originale.';
$ec_lang['lpn_georef_done']='Questo progetto usa ora il nuovo sistema di coordinate. Puoi continuare a trascinare gli elementi che richiedono ulteriori aggiustamenti.';
$ec_lang['lpn_georef_backdrop_unrotated']='L\'immagine di sfondo è stata spostata e ridimensionata insieme al modello, ma non è stato possibile ruotarla. Usa Mappa, Immagine di sfondo, Sposta per allinearla.';
$ec_lang['lpn_georef_empty']='Quel file non contiene una rete, quindi non c\'è nulla da collocare.';
$ec_lang['lpn_georef_unavailable']='Lo strumento di posizionamento non si è caricato. Ricarica la pagina e riprova.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Termina la conversione con il pulsante "Mantieni questo posizionamento", oppure premi Annulla, prima di passare a un altro progetto. Il posizionamento si applica solo a questo progetto.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Concludere il posizionamento con il pulsante “Mantieni questo posizionamento”, oppure premere Annulla, prima di salvare. Il progetto è ancora in fase di posizionamento, quindi ciò che è a schermo non è ancora ciò che verrebbe scritto nel file.';
$ec_lang['lpn_goto_menu']='Vai a una latitudine e longitudine…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Latitudine e longitudine, in quest\'ordine';
$ec_lang['lpn_goto_bad']='Questa non è una latitudine e una longitudine. Prova 38 -122, con uno spazio tra loro.';
$ec_lang['lpn_georef_goto']='Vai a…';
$ec_lang['lpn_georef_twopt']='Usa due punti noti';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Colloca il modello con esattezza quando sono note la latitudine e la longitudine reali di due punti del disegno. Indica uno di essi, inserisci la sua latitudine e longitudine, poi fai lo stesso per un secondo punto. La posizione, la scala e la rotazione sono calcolate da quei due punti. Premi di nuovo per annullare, oppure premi Esc.';
$ec_lang['lpn_georef_twopt_pick1']='Indica un punto del disegno di cui conosci latitudine e longitudine.';
$ec_lang['lpn_georef_twopt_pick2']='Ora indica un secondo punto noto, il più lontano possibile dal primo.';
$ec_lang['lpn_georef_twopt_same']='Quello è il punto che hai scelto per primo. Scegline uno diverso.';
$ec_lang['lpn_georef_twopt_done']='Il modello è ora collocato sui due punti inseriti. Controllalo, poi premi il pulsante Mantieni questo posizionamento.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Pannello inferiore';
$ec_lang['lpn_pane_toggle_tip']='Mostra o nascondi il pannello sotto la mappa. Contiene una tabella per ogni tipo di elemento e i grafici.';
$ec_lang['lpn_pane_resize']='Trascina per rendere il pannello più alto o più basso';
$ec_lang['lpn_pane_tab_junctions']='Nodi';
$ec_lang['lpn_pane_tab_reservoirs']='Serbatoi';
$ec_lang['lpn_pane_tab_tanks']='Vasche';
$ec_lang['lpn_pane_tab_pipes']='Tubazioni';
$ec_lang['lpn_pane_tab_pumps']='Pompe';
$ec_lang['lpn_pane_tab_valves']='Valvole';
$ec_lang['lpn_pane_tab_tip']='Modifica gli elementi come una tabella simile a un foglio di calcolo. Le colonne dei risultati non possono essere modificate. Vedi Guida, Note su questa pagina per le scorciatoie da tastiera.';
$ec_lang['lpn_pane_popout']='Apri in un riquadro';
$ec_lang['lpn_pane_none']='Questa rete non ha ancora nessuno di questi elementi.';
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
$ec_lang['lpn_pane_text_attached']='Collegato';
$ec_lang['lpn_pane_not_used']='Non usato';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Filtrato per {q}. Mostrati {n} di {all}.';
$ec_lang['lpn_pane_filter_clear']='Mostra tutto';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Righe che non corrispondono più: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Nulla in questa tabella corrisponde al filtro.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Solo selezione. Mostrati {n} di {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Filtrato per {q} e solo selezione. Mostrati {n} di {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Nessuno degli elementi selezionati è in questa tabella.';
$ec_lang['lpn_pane_sel_only']='Solo selezione';
$ec_lang['lpn_pane_sel_only_none']='Nessun elemento è selezionato. Seleziona prima gli elementi sulla mappa.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Mostra scenari';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Solo valori personalizzati';
$ec_lang['lpn_pane_scn_cur_only']='Solo lo scenario corrente';
$ec_lang['lpn_pane_inactive_show']='Includi la topologia inattiva';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Mostrati {n} di {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Cancellare i valori personalizzati degli scenari figli (in totale {n})?';
$ec_lang['lpn_ovm_child_tip']='Gli scenari figli personalizzano questo valore (in totale {n}). Fare clic per cancellare i loro valori personalizzati.';
$ec_lang['lpn_ovm_dot_clear']='Fare clic per cancellarlo.';
$ec_lang['lpn_ovm_dot_set']='Ereditato. Fare clic per renderlo un valore personalizzato in questo scenario, con il valore mostrato.';
$ec_lang['lpn_pane_clear_override']='Cancella valore personalizzato';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} alt.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Zoom e seleziona';
$ec_lang['lpn_goto_on_map']='Mostra sulla mappa';
$ec_lang['lpn_pane_select_on_map']='Seleziona sulla mappa';
$ec_lang['lpn_pane_unselect_on_map']='Deseleziona sulla mappa';
$ec_lang['lpn_pane_print']='Stampa tabella';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Copia con intestazioni di colonna';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Esporta in {format}';
$ec_lang['lpn_export_table_current']='Corrente';
$ec_lang['lpn_export_table_all']='Tutte';
$ec_lang['lpn_export_table_go']='Esporta';
$ec_lang['lpn_export_table_scn_note']='I risultati sono esportati solo per l\'ultimo scenario calcolato.';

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
$ec_lang['lpn_menu_project']='Acqua';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Tutto ciò che è specifico della modellazione di reti idriche (tranne i comandi di riproduzione dell\'animazione)';
$ec_lang['lpn_tables_menu']='Tabelle';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Cambia tipo';
$ec_lang['lpn_morph_tip']='Cambia i nodi selezionati in nodi di giunzione, serbatoi o vasche, oppure i collegamenti selezionati in tubazioni, pompe o valvole. Ciascuno mantiene il proprio ID, la propria posizione, i propri collegamenti e ogni valore che anche il nuovo tipo possiede. In Base viene modificato l\'elemento stesso, e se qualche valore andrebbe perso viene richiesta prima una conferma. In qualsiasi altro scenario il nuovo tipo è un valore personalizzato solo in quello scenario, e i valori che ha solo il nuovo tipo partono da Impostazioni > Elementi > Valori.';
$ec_lang['lpn_morph_ok']='Cambia';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Un nodo può essere cambiato solo in un altro tipo di nodo, e un collegamento solo in un altro tipo di collegamento. Non cambiati: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Il tipo di questo elemento in questo scenario, impostato da Cambia tipo. Cancella il valore personalizzato per usare il tipo dello scenario di livello superiore.';
$ec_lang['lpn_change_type_lost']='Questi valori andranno persi:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Ogni riga: ID: la proprietà e il valore che andrebbero persi';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, nello scenario {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, nell\'alternativa {alternative}';
$ec_lang['lpn_change_type_more']='E altri {n}.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Questi mantengono la superficie dell\'acqua dov\'era. Il carico di un serbatoio è la quota della vasca più la sua profondità dell\'acqua, e la profondità dell\'acqua di una vasca è il carico del serbatoio meno la sua quota:';
$ec_lang['lpn_change_type_meaning']='Questi controlli e queste regole verificano un nodo che viene cambiato e lo leggeranno in modo diverso: un nodo di giunzione è verificato dalla sua pressione, una vasca o un serbatoio dal suo livello dell\'acqua.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Questi valori sono nuovi, impostati come su un elemento appena disegnato:';
$ec_lang['lpn_change_type_no_curve']='{id}: nessuna curva di carico della pompa, quindi la pompa non aggiunge carico finché non ne viene scelta una, e un\'esportazione .inp la scrive come tubazione';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, nello scenario {scenario}, diventa {new}';
$ec_lang['lpn_change_type_customers']='Solo una tubazione serve clienti, quindi questi clienti sono invece collegati al nodo indicato tra parentesi, dove la loro richiesta è già applicata. Restano dove sono disegnati e la loro richiesta non cambia:';
$ec_lang['lpn_change_type_setting']='Questi controlli e queste regole assegnano o verificano l\'impostazione di un collegamento che viene cambiato. Un\'impostazione è una grandezza diversa su una tubazione, una pompa e una valvola, quindi la leggeranno in modo diverso:';
$ec_lang['lpn_change_type_rules']='Queste righe di regola indicano un collegamento in base al suo tipo e indicheranno invece il suo nuovo tipo:';
$ec_lang['lpn_tables_menu_tip']='Visualizza e modifica gli elementi in tabelle nel pannello inferiore.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Esegue la simulazione. Non necessario quando "Ricalcola automaticamente" è selezionato in Impostazioni, Calcolo, Risolutore. Quando è deselezionato, compare un pulsante Calcola nella barra degli strumenti.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Ricalcola automaticamente';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Disattiva se il ricalcolo è troppo lento. Finché è attivo, il pulsante Calcola è nascosto.';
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
$ec_lang['lpn_time_run_slow']='Questa rete ha impiegato {secs} s per il calcolo, e "Ricalcola automaticamente" è selezionato, quindi viene calcolata dopo ogni modifica. Per fermare questo comportamento e mostrare il pulsante Calcola, deseleziona "Ricalcola automaticamente" in Impostazioni, Calcolo, Risolutore.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Guida';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Galleria di schermate';
$ec_lang['lpn_help_walkthroughs']='Esercitazioni';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Elimina rete';
$ec_lang['lpn_confirm_delete_network']='Eliminare ogni nodo, tubazione ed etichetta di testo di questo progetto? L\'immagine di sfondo, il nome del progetto e le impostazioni vengono conservati.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Trova e sostituisci';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Copia proprietà';
$ec_lang['lpn_copy_props_done']='Copiate le proprietà di {id}.';
$ec_lang['lpn_copy_props_no_overrides']='Nessun valore personalizzato da copiare.';
$ec_lang['lpn_copy_props_done_ov']='Copiati i valori personalizzati di {id} in questo scenario.';
$ec_lang['lpn_paste_alt_created']='Creata l\'alternativa {name} della categoria {category} per questo scenario.';
$ec_lang['lpn_paste_props_menu']='Incolla proprietà nella selezione';
$ec_lang['lpn_paste_props_off_none']='Non è stato copiato nulla. Fai clic con il tasto destro o tieni premuto su un elemento e scegli Copia proprietà.';
$ec_lang['lpn_paste_props_off_select']='Seleziona gli elementi in cui incollare, poi scegli Incolla proprietà nella selezione.';
$ec_lang['lpn_paste_props_off_kind']='Nessun elemento selezionato può accettare le proprietà copiate.';
$ec_lang['lpn_tsb_menu']='Grafico di serie temporali';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Modifica testo';
$ec_lang['lpn_ctx_reset_position']='Ripristina posizione';
$ec_lang['lpn_ctx_reset_position_off_tip']='Si può ripristinare solo un\'etichetta o un Testo collegato che sia stato trascinato fuori dalla propria posizione.';
$ec_lang['lpn_tsb_off_tip']='Richiede i risultati di una simulazione estesa nel tempo. Imposta una Durata totale della simulazione in Impostazioni, Calcolo, Tempo, e calcola.';
$ec_lang['lpn_tsb_close']='Chiudi grafico';
$ec_lang['lpn_tsb_resize']='Trascina per ridimensionare';
$ec_lang['lpn_tsb_quantity']='Grandezza da rappresentare';
$ec_lang['lpn_tsb_max']='Chiudi un grafico prima di aprirne un altro. Ne restano aperti al massimo {n}.';
$ec_lang['lpn_paste_done_one']='Incollate le proprietà di {id} in {to}. Valori cambiati: {n}.';
$ec_lang['lpn_paste_done_many']='Incollate le proprietà di {id} in {m} elementi. Valori cambiati: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Non incollato: {n} (la richiesta è un elenco di categorie).';
$ec_lang['lpn_paste_skip_valve']='Non incollato: {n} (i tipi di valvola sono diversi).';
$ec_lang['lpn_find_title']='Trova e sostituisci';
$ec_lang['lpn_find_scope']='Cosa cercare';
$ec_lang['lpn_find_scope_all']='Tutto';
$ec_lang['lpn_find_scope_source']='Sorgente';
$ec_lang['lpn_find_source_no_chemical']='Nessuna sostanza chimica è monitorata, quindi nessun nodo ha una sorgente.';
$ec_lang['lpn_find_property']='Proprietà';
$ec_lang['lpn_find_condition']='Condizione';
$ec_lang['lpn_find_value']='Valore';
$ec_lang['lpn_find_btn']='Trova';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Filtra nella tabella attuale';
$ec_lang['lpn_find_filter_tip']='Mostra solo le righe che corrispondono a "Cosa cercare" qui sopra, in ogni tabella cercata.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} di {all}';
$ec_lang['lpn_find_filter_summary']='Filtrato per {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Questa ricerca non si applica a nessuna tabella.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='contiene';
$ec_lang['lpn_find_op_equals']='uguale a';
$ec_lang['lpn_find_op_gt']='maggiore di';
$ec_lang['lpn_find_op_lt']='minore di';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='vuoto';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} trovati. Seleziona uno per andarci.';
$ec_lang['lpn_find_shift_hint']='Maiusc+clic per attivare/disattivare: aggiunge se non è nella selezione, rimuove se lo è già.';
$ec_lang['lpn_find_none']='Nessuna corrispondenza.';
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
$ec_lang['lpn_find_op_top']='{n} più alti';
$ec_lang['lpn_find_op_bottom']='{n} più bassi';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Digita cosa cercare.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Connettività';
$ec_lang['lpn_find_prop_demand_desc']='Descrizione della categoria di richiesta';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='nessun collegamento al nodo';
$ec_lang['lpn_find_op_conn_noopen']='nessun collegamento aperto al nodo';
$ec_lang['lpn_find_op_conn_nolinksource']='nessun percorso verso una sorgente';
$ec_lang['lpn_find_op_conn_noopensource']='nessun percorso aperto verso una sorgente';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Ogni nodo è collegato.';
$ec_lang['lpn_find_conn_no_fixed']='Questa rete non ha un serbatoio o una vasca, quindi non c\'è una sorgente da raggiungere. Si possono cercare solo nessun collegamento al nodo e nessun collegamento aperto al nodo.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='La ricerca data come query di testo. Modificare la query aggiorna i controlli qui sopra.';
$ec_lang['lpn_find_query_label']='Ricerca';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Combina le condizioni con AND, OR e ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='E';
$ec_lang['lpn_find_q_or']='O';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='I controlli non possono esprimere la ricerca qui sotto, quindi sono nascosti.';
$ec_lang['lpn_find_q_restore']='Usa i controlli invece';
$ec_lang['lpn_replace_q_bad']='Questa ricerca non può essere interpretata, quindi non verrà cambiato nulla. Correggila prima qui sopra.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(al carattere {n})';
$ec_lang['lpn_find_q_err_empty']='La ricerca è vuota, quindi non verrà cercato nulla.';
$ec_lang['lpn_find_q_err_scope']='Non esiste nulla chiamato {w} da cercare. Prova uno tra: {list}';
$ec_lang['lpn_find_q_err_dot']='Metti un punto tra che cosa cercare e la sua proprietà, come Junction.ID';
$ec_lang['lpn_find_q_err_prop']='Non è una proprietà di {scope}: {w}. Prova una tra: {list}';
$ec_lang['lpn_find_q_err_op']='Non è una condizione per {prop}: {w}. Prova una tra: {list}';
$ec_lang['lpn_find_q_err_value']='Questa condizione richiede un valore dopo di essa: {op}';
$ec_lang['lpn_find_q_err_quote']='Metti tra virgolette un valore di testo: {w} non è un numero.';
$ec_lang['lpn_find_q_err_quote_end']='Questo testo tra virgolette non ha la virgoletta di chiusura.';
$ec_lang['lpn_find_q_err_close']='Questa parentesi ( è stata aperta e mai chiusa.';
$ec_lang['lpn_find_q_err_open']='Questa parentesi ) non chiude nulla.';
$ec_lang['lpn_find_q_err_end']='Qui non ci si aspettava nulla. Unisci due ricerche con {and} o {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Modifica ciò che è stato trovato';
$ec_lang['lpn_replace_prop']='Proprietà da modificare';
$ec_lang['lpn_replace_value']='Nuovo valore';
$ec_lang['lpn_replace_source']='Origine del nuovo valore';
$ec_lang['lpn_replace_asked']='Quote richieste per nodi ({n}). I risultati compaiono quando vengono ricevuti.';
$ec_lang['lpn_replace_btn']='Sostituisci';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Modificare gli elementi ({n})?';
$ec_lang['lpn_replace_apply']='Modificali';
$ec_lang['lpn_replace_done']='Elementi modificati: {n}. L\'operazione può essere annullata in un solo passaggio.';
$ec_lang['lpn_replace_none']='Non cambierebbe nulla.';
$ec_lang['lpn_replace_no_value']='Digita il nuovo valore.';
$ec_lang['lpn_replace_scope']='Scegli sopra un tipo di elemento. Sostituisci modifica i valori solo su quel tipo.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Profilo';
$ec_lang['lpn_graphs_menu']='Grafici';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Profilo lungo un percorso';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Seleziona il nodo da cui parte il percorso.';
$ec_lang['lpn_profile_draw_more']='Muovi il puntatore sulla mappa per vedere il percorso. Seleziona un nodo per aggiungerlo. Fai doppio clic per terminare. Esc annulla.';
$ec_lang['lpn_profile_draw_blocked']='Nessun percorso da {a} a {b}. Seleziona un altro nodo.';
$ec_lang['lpn_profile_tap_start']='Tocca il nodo da cui parte il percorso.';
$ec_lang['lpn_profile_tap_more']='Tocca un nodo per vedere il percorso. Tieni premuto per aggiungerlo. Tocca due volte per terminare. Premi di nuovo Profilo per annullare.';
$ec_lang['lpn_profile_say_idle']='Premi di nuovo Profilo per selezionare un nuovo percorso sulla mappa.';
$ec_lang['lpn_profile_none']='Nessun percorso ancora. Premi di nuovo Profilo per selezionarne uno sulla mappa.';
$ec_lang['lpn_profile_choose']='Seleziona un nodo di partenza e un nodo di arrivo.';
$ec_lang['lpn_profile_no_path']='Questi due nodi non sono collegati da alcun percorso.';
$ec_lang['lpn_profile_no_solve']='Non ci sono ancora risultati, quindi viene disegnata solo la linea del terreno.';
$ec_lang['lpn_profile_summary']='Nodi: {n}, lunghezza: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Distanza lungo il percorso ({u})';
$ec_lang['lpn_profile_axis_elev']='Quota e carico ({u})';
$ec_lang['lpn_profile_ground']='Superficie del terreno';
$ec_lang['lpn_profile_hgl']='Linea dei carichi piezometrici';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Modifica';
$ec_lang['lpn_profile_edit_tip']='Cambia un\'estremità del percorso, o toglie un nodo da esso, senza disegnare di nuovo tutto il percorso.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Trascina un punto qualsiasi del percorso per spostarlo. Seleziona un punto che hai aggiunto per toglierlo.';
$ec_lang['lpn_profile_edit_tap']='Trascina un punto qualsiasi del percorso per spostarlo. Tocca un punto che hai aggiunto per toglierlo.';
$ec_lang['lpn_profile_edit_nowhere']='Un punto del percorso deve essere un nodo. Il percorso non è cambiato.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Percorsi salvati';
$ec_lang['lpn_profile_new']='Nuovo percorso salvato…';
$ec_lang['lpn_profile_new_name']='Percorso {n}';
$ec_lang['lpn_profile_rename']='Rinomina percorso…';
$ec_lang['lpn_profile_delete']='Elimina percorso';
$ec_lang['lpn_profile_open']='Apri file profilo EPANET…';
$ec_lang['lpn_profile_file_done']='Profilo letto dal file: trovati {used} nodi su {total} in questa rete.';
$ec_lang['lpn_profile_file_missing']='Indicati nel file ma non in questa rete: {ids}.';
$ec_lang['lpn_profile_file_short']='Il file indica meno di due nodi di questa rete, quindi non c\'è alcun profilo da disegnare.';
$ec_lang['lpn_profile_prompt_name']='Nome per questo percorso';
$ec_lang['lpn_profile_delete_confirm']='Eliminare il percorso salvato {name}? Il disegno stesso non viene modificato.';
$ec_lang['lpn_profile_none_saved']='Nessun percorso salvato ancora';
$ec_lang['lpn_profile_missing']='Il percorso salvato {name} usa nodi che non sono in questo progetto: {ids}';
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
$ec_lang['lpn_ts_menu']='Serie temporale';
$ec_lang['lpn_ts_tip']='Traccia il grafico dei risultati di uno o più elementi nel corso di una simulazione estesa nel tempo.';
$ec_lang['lpn_ts_title']='Valori rispetto al tempo';
$ec_lang['lpn_ts_group_nodes']='Nodi';
$ec_lang['lpn_ts_group_links']='Collegamenti';
$ec_lang['lpn_pgraph_none']='Questo elemento non ha risultati nella simulazione corrente.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Quota della sorgente da {node}';
$ec_lang['lpn_result_pump_head_tip']='Il carico che la pompa aggiunge dall\'aspirazione alla mandata, mostrato come numero positivo. Il risolutore e i file EPANET lo riportano come perdita di carico negativa.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Carico della pompa';
$ec_lang['lpn_ts_add']='Aggiungi selezionati';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Non è stato trovato nulla da aggiungere.';
$ec_lang['lpn_ts_clear']='Rimuovi tutto';
$ec_lang['lpn_ts_chip_tip']='Togli {id} dal grafico';
$ec_lang['lpn_ts_none']='Ancora nulla da tracciare. Seleziona degli elementi sulla mappa e fai clic su Aggiungi selezionati.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Ancora nessun risultato del calcolo esteso nel tempo. Premi Calcola per eseguire il calcolo.';
$ec_lang['lpn_ts_summary']='Elementi: {n}, intervalli di reporting: {steps}';
$ec_lang['lpn_ts_axis_time']='Tempo trascorso';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Frequenza';
$ec_lang['lpn_freq_tip']='Distribuzione di frequenza di una proprietà';
$ec_lang['lpn_freq_title']='Distribuzione dei valori';
$ec_lang['lpn_freq_none']='Ancora nessun risultato per questo valore, quindi non c\'è nulla da tracciare.';
$ec_lang['lpn_freq_summary']='Tracciati: {n} di {total}';
$ec_lang['lpn_freq_summary_time']='Tracciati: {n} di {total}, a {time}';
$ec_lang['lpn_freq_axis_percent']='Percentuale inferiore a';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Curve di livello';
$ec_lang['lpn_contour_tip']='Mostra sulla mappa un tracciato a curve di livello: i colori dei nodi si estendono lungo e accanto alle tubazioni, con curve di livello etichettate. Apre un riquadro per regolarlo o disattivarlo.';
$ec_lang['lpn_contour_plot']='Curve di livello: tracciato';
$ec_lang['lpn_contour_show']='Mostra tracciato';
$ec_lang['lpn_contour_fill']='Riempimento';
$ec_lang['lpn_contour_fill_tip']='Sfumato fonde i colori da una classe alla successiva. Bande dipinge ogni classe della legenda dei colori con un colore uniforme.';
$ec_lang['lpn_contour_fill_smooth']='Sfumato';
$ec_lang['lpn_contour_fill_bands']='Bande';
$ec_lang['lpn_contour_opacity']='Opacità del riempimento';
$ec_lang['lpn_contour_lines']='Curve di livello';
$ec_lang['lpn_contour_interval']='Intervallo';
$ec_lang['lpn_contour_buffer']='Fascia (× lunghezza mediana delle tubazioni)';
$ec_lang['lpn_contour_buffer_unit']='× lunghezza mediana delle tubazioni';
$ec_lang['lpn_contour_buffer_tip']='Quanto lontano il colore si estende da ogni tubazione, come multiplo della lunghezza mediana delle tubazioni. Sfuma nella parte esterna.';
$ec_lang['lpn_contour_few']='Nodi troppo pochi per tracciare le curve di livello.';
$ec_lang['lpn_contour_support']='Tracciato a curve di livello: {n} nodi, interpolati lungo {p} tubazioni e fino a {k} volte la lunghezza mediana delle tubazioni accanto a esse. Nessun colore attraverso pompe, valvole o collegamenti chiusi.';
$ec_lang['lpn_contour_support_lines']='Curve di livello ogni {i} {u}.';
$ec_lang['lpn_contour_too_many']='Troppe curve di livello con questo intervallo; ampliarlo per tracciarle.';
$ec_lang['lpn_contour_dem']='Terreno tra i nodi da Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='Tra i nodi, la pressione diventa il carico interpolato meno la quota del terreno da Mapbox DEM, così può scendere sotto la pressione del nodo più basso su una collina dove la rete non ha nodi. Considera il terreno una carta a curve di livello, non un rilievo.';
$ec_lang['lpn_contour_support_dem']='Tra i nodi, la pressione è il carico interpolato meno la quota del terreno da Mapbox DEM, campionata circa ogni {m} m.';
$ec_lang['lpn_contour_dem_failed']='Non è stato possibile leggere il terreno da Mapbox DEM, quindi la pressione è interpolata solo tra i nodi.';
$ec_lang['lpn_contour_consent_1']='Tracciare la pressione sul terreno invia l\'area coperta dalla tua rete, come numeri di tessere della mappa Mapbox, a api.mapbox.com, per leggere la quota del terreno in quel punto.';
$ec_lang['lpn_contour_consent_2']='Questa è una questione diversa dalle immagini della mappa dietro il tuo progetto. Le immagini dicono solo dove stai guardando. Queste tessere dicono dove si trova la tua rete. Mapbox riceverà quei numeri di tessera e il tuo indirizzo IP. Non inviamo nient\'altro: nessun nome, nessuna tubazione, nessun progetto. Non ne conserviamo alcuna registrazione, e su questo dispositivo non viene memorizzato nulla tranne la tua risposta a questa domanda.';
$ec_lang['lpn_contour_consent_3']='Possiamo inviare a Mapbox i numeri di tessera dell\'area della tua rete?';
$ec_lang['lpn_contour_consent_4']='Se rispondi no, tutto il resto di questa pagina continua a funzionare esattamente come ora, e il tracciato a curve di livello viene disegnato solo tra i nodi. Ricordiamo un sì per non doverlo chiedere di nuovo. Un no non viene memorizzato affatto.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Bilancio delle portate';
$ec_lang['lpn_sysflow_tip']='Traccia nel tempo la portata totale prodotta e la portata totale consumata, lungo il calcolo esteso nel tempo. Le vasche non rientrano in nessuno dei due totali, quindi dove le due linee si separano le vasche si stanno riempiendo o svuotando.';
$ec_lang['lpn_sysflow_title']='Bilancio delle portate';
$ec_lang['lpn_sysflow_produced']='Prodotta';
$ec_lang['lpn_sysflow_produced_tip']='Portata totale che entra nella rete dai serbatoi e dalle richieste negative.';
$ec_lang['lpn_sysflow_consumed']='Consumata';
$ec_lang['lpn_sysflow_consumed_tip']='Totale di ogni richiesta positiva: l\'acqua prelevata dalla rete nei nodi, e qualsiasi portata che entra in un serbatoio.';
$ec_lang['lpn_view_units']='Unità';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Salva tutto';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Progetto{n}';
$ec_lang['lpn_project_copy_suffix']='(copia)';
$ec_lang['lpn_project_rename']='Rinomina';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Nuovo progetto…';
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
$ec_lang['lpn_new_coordsys']='Sistema di coordinate';
$ec_lang['lpn_new_coordsys_tip']='Scegli il sistema di coordinate della rete. L\'unico modo per cambiare questa scelta è “File, Converti come…” in un nuovo progetto, e quella conversione è approssimativa.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Locale, schematico o personalizzato';
$ec_lang['lpn_new_coordsys_local_tip']='Non georeferenziato. Collegare un\'immagine di sfondo personalizzata oppure nessuna.';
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
$ec_lang['lpn_crs_view']='Filtra per vista mappa';
$ec_lang['lpn_crs_view_tip']='Propone solo i sistemi di coordinate che coprono il luogo inquadrato dalla mappa. Deseleziona per leggere l\'elenco completo.';
$ec_lang['lpn_crs_place']='Ricerca per nome del luogo';
$ec_lang['lpn_crs_place_tip']='Le ricerche vengono inviate al servizio di nomi di luogo di OpenStreetMap, e il permesso viene richiesto la prima volta. Anche un nuovo progetto geografico parte dal luogo trovato qui.';
$ec_lang['lpn_crs_search']='Cerca';
$ec_lang['lpn_crs_name']='Filtro nome sistema di coordinate';
$ec_lang['lpn_crs_name_tip']='Testo che filtra l\'elenco: sono mostrati solo i sistemi di coordinate il cui nome o codice EPSG lo contiene.';
$ec_lang['lpn_crs_list_tip']='I sistemi di coordinate che superano i filtri precedenti. Scegline uno, poi premi OK.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Non è stato ancora cercato alcun luogo, quindi viene proposto l\'elenco completo. Cercare un luogo qui sopra oppure ingrandire la mappa per restringerlo.';
$ec_lang['lpn_crs_count']='{n} di {total} sistemi di coordinate elencati.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} di {total} sistemi di coordinate coprono questa rete.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(nessuna mappa)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(suggerito)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} è uno dei pochi sistemi di coordinate elencati privi di informazioni di proiezione utilizzabili. Questo significa che la mappa del mondo, la ricerca per nome di luogo e le quote da DEM non funzionano. Le tue coordinate non sono influenzate.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='senza nome';
$ec_lang['lpn_crs_none']='Non georeferenziato';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Le unità e le altre impostazioni sono salvate con ciascun progetto, quindi questa scelta si applica solo a questo progetto e non è salvata come impostazione del browser. Per riutilizzare le preferenze, salva un progetto vuoto come modello e avvia ogni nuovo progetto da esso.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Roma, Italia';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Crea';
$ec_lang['lpn_file_open']='Apri…';
$ec_lang['lpn_file_save']='Salva';
$ec_lang['lpn_file_saveas']='Salva con nome…';
$ec_lang['lpn_file_revert']='Ripristina';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='File recenti';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='Il permesso di aprire quel file non è stato concesso, quindi non è stato aperto.';
$ec_lang['lpn_recent_gone']='Impossibile aprire {file}. Potrebbe essere stato spostato, rinominato o eliminato, quindi è stato tolto dall\'elenco dei file recenti.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Nuovo progetto';
$ec_lang['lpn_tab_all']='Tutti i progetti';
$ec_lang['lpn_tab_menu']='Menu del progetto';
$ec_lang['lpn_tab_duplicate']='Duplica';
$ec_lang['lpn_tab_move_left']='Sposta a sinistra';
$ec_lang['lpn_tab_move_right']='Sposta a destra';
$ec_lang['lpn_tab_unsaved']='Non salvato su file';
$ec_lang['lpn_import_bad_file']='Quel file non può essere letto come un progetto salvato da questa pagina.';
$ec_lang['lpn_import_no_room']='Non c\'è abbastanza spazio di archiviazione del browser per aggiungere questo progetto. Elimina un progetto che non ti serve più e riprova.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='OK';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='Importa…';
$ec_lang['lpn_file_import_inp']='File EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Crea un nuovo progetto da un file EPANET oppure, quando un progetto è aperto, lo aggiorna dal file. Il file è nel formato di esportazione .inp (preferito) o nel formato nativo .net (ultima risorsa). Per aprire anche un modello EPANET-MSX, scegli contemporaneamente il suo file .msx.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Esporta…';
$ec_lang['lpn_file_export_item_inp']='File EPANET…';
$ec_lang['lpn_file_export_item_geojson']='File GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='File ODS…';
$ec_lang['lpn_file_export_item_xlsx']='File XLSX…';
$ec_lang['lpn_file_export_item_csv']='File CSV…';
$ec_lang['lpn_file_export_tables_tip']='Scarica le tabelle come le mostra il pannello Tabelle, in un\'unica cartella di lavoro con un foglio per ciascuna tabella (e per ciascuno scenario scelto), più un foglio per ciascuna libreria che ha voci: modelli, curve, tipi di tubazione, raccordi, controlli e regole. I risultati sono inclusi solo per l\'ultimo scenario calcolato.';
$ec_lang['lpn_file_export_csv_tip']='Scarica una tabella come la mostra il pannello Tabelle. Una sola tabella viene scaricata come un unico file CSV, senza librerie. Più tabelle o scenari vengono scaricati come un unico file zip di file CSV, con un file per ciascuna libreria che ha voci. I risultati sono inclusi solo per l\'ultimo scenario calcolato.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Scarica questa rete come file EPANET .inp (in un file zip con la sua immagine, se presente). Tutto ciò che il formato .inp non può contenere viene elencato in seguito.';
$ec_lang['lpn_status_inp_exported']='Esportato {file}.';
$ec_lang['lpn_status_inp_exported_picture']='Esportato {zip}, che contiene il file EPANET {file}, la sua immagine di sfondo {picture} e il world file {world}. Estrai tutti e tre in un\'unica cartella, poi apri lì il file .inp in EPANET; l\'immagine viene caricata con esso.';
$ec_lang['lpn_status_inp_exported_no_picture']='Esportato {file}. Non è stato possibile salvare l\'immagine di sfondo, quindi il file .inp non ne indica alcuna; in EPANET, aggiungila con View > Backdrop > Load.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} di questi clienti sono assegnati a un nodo che non è attivo in questo scenario, quindi la loro richiesta non è nel file.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Questi controlli e queste regole fanno riferimento a un elemento che non è attivo in questo scenario, quindi non sono nel file: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} cose che il formato .inp non può contenere.';
$ec_lang['lpn_inp_export_difference_one']='Una cosa che il formato .inp non può contenere.';
$ec_lang['lpn_inp_export_refused']='Questo progetto non può essere scritto come file EPANET: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='File DXF…';
$ec_lang['lpn_file_export_dxf_tip']='Scarica questa rete per AutoCAD e altri programmi CAD. I nodi sono scritti come blocchi simbolo; le tubazioni, le pompe e le valvole sono scritte come polilinee; e ogni elemento riporta il proprio ID e i valori delle proprietà, nelle unità del progetto, come attributi del blocco.';
$ec_lang['lpn_dxf_export_no_utm']='Il file DXF non è stato scritto: questa rete si trova fuori dalle latitudini coperte dalla UTM (da 80° S a 84° N), e un disegno richiede una griglia piana su cui essere tracciato.';
$ec_lang['lpn_dxf_export_refused']='Il file DXF non è stato scritto: la conversione delle coordinate necessaria non è stata caricata. Controlla la connessione e riprova.';
$ec_lang['lpn_dxf_export_failed']='Il file DXF non è stato scritto: un errore in questa pagina lo ha interrotto ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Coordinate: la X e la Y di questo progetto, in {unit}. Non è indicato alcun sistema di coordinate.';
$ec_lang['lpn_dxf_note_crs']='Coordinate: {crs}, esattamente come le indica questo progetto.';
$ec_lang['lpn_dxf_note_geo']='Coordinate: {crs}, in metri, non latitudine e longitudine. Le latitudini e le longitudini del progetto sono state convertite in quella griglia.';
$ec_lang['lpn_dxf_exported_geo']='Esportato {file}. Le sue coordinate sono {crs}, in metri, non latitudine e longitudine.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='I layer sono denominati {prefix}, il codice dell\'elemento, un trattino e l\'alternativa, come in {example}. Ogni elemento è un blocco inserito in scala 1 con attributi alti 1 unità; ridimensiona i blocchi per impostare l\'altezza del testo. Ogni attributo è visibile; gli attributi di un elemento sono incolonnati accanto al suo simbolo.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Valori più lunghi di quanto consenta un file DXF ({max} caratteri): {n}. Ciascuno è stato abbreviato e termina con tre punti.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Nodi con più di una categoria di richiesta: {n}. Il loro attributo {tag} contiene la somma delle richieste base di tutte le categorie.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Scarica questa rete come file GeoJSON per QGIS, ArcGIS Pro e altri programmi GIS. Nodi, vasche e serbatoi sono punti, mentre tubazioni, pompe e valvole sono linee che seguono i loro vertici. Le posizioni sono in latitudine e longitudine. I risultati sono inclusi solo quando la rete è stata risolta.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Area di lavoro…';
$ec_lang['lpn_file_export_workspace_tip']='Scarica un piccolo file con la disposizione di questa pagina: dove si trovano i pannelli, le colonne delle tabelle e i riquadri, le loro dimensioni, e quali sono aperti, ancorati o nascosti, più le opzioni di visualizzazione di questa pagina, come quali nuvolette di aiuto e la scheda al passaggio del puntatore sono mostrate. I tuoi progetti, le impostazioni dei progetti e i cookie (lingua, consenso, unità) non vi sono inclusi. Caricalo su un altro schermo o browser con File, Importa, Area di lavoro.';
$ec_lang['lpn_file_import_workspace']='Area di lavoro…';
$ec_lang['lpn_file_import_workspace_tip']='Applica un file di area di lavoro salvato con File, Esporta, Area di lavoro: la disposizione dei pannelli, delle colonne delle tabelle e dei riquadri, e le opzioni di visualizzazione di questa pagina, come quali nuvolette di aiuto e la scheda al passaggio del puntatore sono mostrate. I tuoi progetti e i cookie non vengono toccati.';
$ec_lang['lpn_workspace_exported']='Area di lavoro salvata in {file}: {n} impostazioni.';
$ec_lang['lpn_workspace_imported']='Area di lavoro applicata da {file}. Impostazioni applicate: {n}. Riportate ai valori predefiniti: {r}.';
$ec_lang['lpn_workspace_ignored']='Voci ignorate perché non riconosciute: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Questo file non ha potuto essere letto come area di lavoro, quindi non è stato modificato nulla.';
$ec_lang['lpn_workspace_refused_format']='Questo non è un file di area di lavoro salvato da questa pagina, quindi non è stato modificato nulla.';
$ec_lang['lpn_workspace_refused_newer']='Questo file di area di lavoro è stato salvato da una versione più recente di questa pagina (formato {version}), quindi non è stato modificato nulla.';
$ec_lang['lpn_workspace_confirm']='Sostituire la disposizione dell\'area di lavoro di questo browser con quella del file?';
$ec_lang['lpn_workspace_refused_storage']='La memoria del browser è piena o non disponibile, quindi l\'area di lavoro non è stata applicata.';
$ec_lang['lpn_geojson_refused_local']='Un file GeoJSON contiene solo latitudine e longitudine, e questo progetto è disegnato su una griglia locale senza una posizione sulla Terra. Georeferenzialo prima con Mappa, Mappa del mondo, Collega, poi esporta di nuovo.';
$ec_lang['lpn_geojson_refused_range']='Queste posizioni non sono latitudini e longitudini valide: {detail}';
$ec_lang['lpn_geojson_refused_crs']='Il sistema di coordinate di questo progetto ({detail}) non è noto a questa pagina, quindi le sue posizioni non possono essere convertite in latitudine e longitudine. Usa Converti come… per copiare il progetto in un sistema che questa pagina conosce, poi esporta di nuovo.';
$ec_lang['lpn_geojson_refused_empty']='Non c\'è ancora nulla da esportare. Disegna o apri prima una rete.';
$ec_lang['lpn_geojson_results_in']='I risultati sullo schermo sono inclusi.';
$ec_lang['lpn_geojson_results_out']='Nessun risultato è incluso, perché la rete non è stata risolta.';
$ec_lang['lpn_inp_bad_file']='Quel file non può essere letto come un file di rete EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Questo sembra un file .net di EPANET, ma questa pagina non è riuscita a leggerlo. Aprilo in EPANET e usa il comando File, Esporta, Rete per salvarlo come file .inp, poi importa quello.';
$ec_lang['lpn_inp_report_heading']='Importato {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} nodi, serbatoi e vasche, {links} tubazioni, pompe e valvole, in {units}.';
$ec_lang['lpn_inp_report_clean']='Tutto il contenuto del file è stato importato. Nulla è stato tralasciato.';
$ec_lang['lpn_inp_report_label_anchor']='Le etichette di testo vengono posizionate come le colloca EPANET, a partire dal loro angolo in alto a sinistra.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='I file EPANET non contengono un sistema di coordinate, quindi questo file inizialmente non sarà georeferenziato. Per collocarlo su una mappa del mondo, usa Mappa, Mappa del mondo… Per convertirne le coordinate, usa File, Converti come…';
$ec_lang['lpn_inp_backdrop_attach']='Collega {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Una pagina web non può aprire automaticamente un file associato. Scegli il file di sfondo per farlo posizionare come specificato.';
$ec_lang['lpn_inp_backdrop_attached']='Collegato {file}, posizionato dove il file indica che deve stare.';
$ec_lang['lpn_inp_backdrop_attached_other']='Collegato {picked}, posizionato dove il file indica che deve stare. Il file indica {file}, che è un nome diverso.';
$ec_lang['lpn_inp_report_lead']='Questa pagina non usa tutte le funzioni di EPANET, ma nessun dato del file viene scartato. L\'elenco seguente mostra i dati del file che sono conservati ma non usati, e le modifiche apportate durante l\'importazione:';
$ec_lang['lpn_inp_drop_headloss']='Questo file non usa la formula di Hazen-Williams. Questa pagina calcola con Hazen-Williams, quindi i valori di scabrezza delle tubazioni sono stati mantenuti esattamente come scritti, ma i risultati qui non corrisponderanno a quelli di EPANET.';
$ec_lang['lpn_inp_drop_tank_curve']='Queste vasche non hanno pareti verticali: il file ne indica la forma come curva del volume. La curva è conservata nella finestra Librerie, la vasca continua a farvi riferimento, e una simulazione estesa nel tempo la usa per calcolare il livello mentre la vasca si riempie e si svuota. Un\'analisi a periodo singolo non ne risente, perché la superficie dell\'acqua è al livello indicato nel file. Il diametro nel file è conservato accanto alla curva ed è usato per disegnare e risolvere una vasca senza curva.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Queste valvole di laminazione sono state importate come valvole di laminazione, con la perdita indicata nel file.';
$ec_lang['lpn_inp_drop_valve_active']='Queste valvole controllano la pressione o la portata, e il loro stato cambia al variare delle condizioni idrauliche. Sono state importate senza perdita di dati, e questa pagina le risolve.';
$ec_lang['lpn_inp_drop_valve']='Queste valvole sono descritte da una curva o da una caduta di pressione fissa, che questa pagina non poteva contenere al momento dell\'importazione. Sono state importate come tubazioni aperte, quindi la rete resta collegata, ma la pressione e la portata non sono controllate in quei punti.';
$ec_lang['lpn_inp_drop_cv']='In EPANET queste tubazioni lasciano passare l\'acqua in una sola direzione (valvole di ritegno). Sono state importate come tubazioni ordinarie, quindi ora l\'acqua può scorrere in entrambe le direzioni.';
$ec_lang['lpn_inp_drop_demands']='Questi nodi avevano più di una richiesta. Le richieste sono state sommate in un\'unica richiesta, come previsto da questa pagina.';
$ec_lang['lpn_inp_drop_patterns']='Questa pagina non ha letto i modelli di richiesta, perché il modulo di simulazione estesa nel tempo non si è caricato. Ogni richiesta è il valore indicato nel file.';
$ec_lang['lpn_inp_drop_demand_pattern']='Questi nodi hanno richieste che variano nel corso della simulazione. I loro modelli sono stati importati per intero, e la richiesta mostrata è il valore all\'ora indicata dall\'orologio.';
$ec_lang['lpn_inp_drop_emitters']='Questi nodi hanno un coefficiente di erogatore (irrigatore) o di perdita. È stato conservato e viene risolto, ma al momento non c\'è dove vederlo o modificarlo su questa pagina.';
$ec_lang['lpn_inp_drop_curve_long']='Questa curva di pompa aveva più di tre punti. Sono stati conservati il punto più basso, quello centrale e quello più alto, perché questa pagina adatta una curva ad al massimo tre punti.';
$ec_lang['lpn_inp_drop_curve_missing']='Questa pompa fa riferimento a una curva che non è nel file. La pompa è stata importata senza curva, quindi non aggiunge carico.';
$ec_lang['lpn_inp_drop_head_pattern']='Questi serbatoi hanno un carico che varia nel corso della simulazione. I loro modelli sono stati importati per intero, e il livello dell\'acqua mostrato è il valore all\'ora indicata dall\'orologio.';
$ec_lang['lpn_inp_drop_pump_speed']='Queste pompe funzionano a una velocità diversa da quella a cui è stata misurata la loro curva, oppure cambiano velocità nel corso della simulazione. La velocità e il suo modello sono stati importati per intero, e il carico mostrato è il valore all\'ora indicata dall\'orologio.';
$ec_lang['lpn_inp_drop_setting']='Queste tubazioni, pompe e valvole hanno un\'impostazione che questa pagina non può gestire. Sono state importate aperte.';
$ec_lang['lpn_inp_drop_rules']='Questo file contiene controlli basati su regole. Questa pagina li legge e li applica. Quando il modello viene eseguito, le regole vengono applicate, con ogni livello, pressione e portata in esse contenuti convertiti nelle unità mostrate da questo progetto. Apri Regole in Librerie per visualizzare o modificare una regola. Le regole sono conservate esattamente come indicate nel file e sono riscritte se salvi un file EPANET.';
$ec_lang['lpn_inp_drop_eps']='Questo file descrive una simulazione estesa nel tempo. Il modulo di simulazione estesa nel tempo di questa pagina non si è caricato, quindi sono state importate solo le condizioni iniziali.';
$ec_lang['lpn_inp_drop_quality']='Questo file descrive la qualità dell\'acqua: concentrazioni iniziali e velocità di reazione nelle tubazioni e nelle vasche. Questa pagina legge e usa questi valori. Scegli una sostanza chimica in Impostazioni, Calcolo, Qualità dell\'acqua, poi esegui il modello per calcolare le concentrazioni in tutta la rete nel corso della simulazione. Le righe sono conservate e sono riscritte se salvi un file EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='Questo file indica dove una sostanza chimica viene iniettata nella rete e come si mescola l\'acqua in ogni vasca. Ogni sorgente è mostrata sul nodo in cui è applicata, e ogni vasca mostra il proprio modello di miscelazione. Entrambi sono usati quando la rete viene simulata su una durata totale della simulazione.';
$ec_lang['lpn_inp_drop_energy']='Questo file EPANET include dati di modellazione del costo di pompaggio. Questa pagina li legge e li usa. Calcola il modello con il motore EPANET, poi apri Acqua, Rapporti, Energia delle pompe per vedere per quanto tempo ogni pompa ha funzionato, la potenza assorbita, l\'energia usata e quanto è costata. Le righe sono conservate, e sono riscritte se salvi un file EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Questo file assegna tag ad alcuni nodi, tubazioni o altri elementi. Ogni tag è stato importato e compare nelle proprietà del proprio elemento, dove può essere visualizzato o modificato.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Questo file contiene impostazioni di formato del rapporto di EPANET. Il rapporto della simulazione è disponibile in Rapporti, Calcolo, ma usa il formato standard di EPANET invece di quello specificato da queste impostazioni. Le righe sono conservate e sono riscritte se salvi un file EPANET.';
$ec_lang['lpn_inp_drop_sections']='Questo file contiene una sezione che questa pagina non legge affatto. Nulla qui la usa. È conservata per intero, ed è riscritta se salvi un file EPANET.';
$ec_lang['lpn_inp_drop_comments']='Queste righe di commento nei modelli di questo file non sono state importate, perché questa pagina non ha un posto dove conservarle (per esempio tra le righe di un modello). Ogni modello è stato importato per intero.';
$ec_lang['lpn_inp_drop_file_options']='Questo file fa riferimento a un file ausiliario: Map, che contiene le coordinate, oppure Hydraulics, che contiene un calcolo idraulico già eseguito. Questa pagina non può aprire nessuno dei due, quindi le righe sono conservate così come sono e riscritte se salvi un file EPANET.';
$ec_lang['lpn_inp_drop_other_options']='Questo file indica opzioni che questa pagina non legge. Nulla qui le usa. Sono conservate e sono riscritte se salvi un file EPANET.';
$ec_lang['lpn_inp_drop_net_options']='Questo file .net di EPANET indica impostazioni per cui questa pagina non ha un controllo, quindi i loro valori sono elencati qui invece di essere trasferiti. Tutto il resto è stato importato. Se ti servono, apri il file in EPANET e usa File, Esporta, Rete per salvarlo come file .inp, poi importa quello.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Questo era un file .net di EPANET, il formato di progetto nativo di EPANET. Il formato non ha una specifica pubblicata; questa pagina lo legge usando un formato dedotto da file di esempio, quindi usalo solo quando non è disponibile alcun file .inp. Il file .inp è il formato documentato che gli altri programmi leggono: in EPANET usa File, Esporta, Rete per scriverne uno, e importa invece quel file, quando possibile.';
$ec_lang['lpn_inp_drop_backdrop']='Questo file indica un\'immagine di sfondo ma non ne contiene i dati. Aggiungila tu stesso con File, Immagine di sfondo, Aggiungi immagine.';
$ec_lang['lpn_inp_drop_dangling']='Queste tubazioni fanno riferimento a un nodo che non è nel file, quindi sono state tralasciate.';
$ec_lang['lpn_inp_drop_units']='L\'unità di portata indicata in questo file non è tra quelle che questa pagina riconosce, quindi ogni numero è stato letto come galloni al minuto. Controlla ogni numero prima di usare i risultati.';
$ec_lang['lpn_inp_drop_anchor_missing']='Questo testo era collegato a un nodo, un serbatoio o una vasca che non è presente nel file. È stato importato come testo libero nella posizione indicata nel file e non è collegato ad alcun elemento.';
$ec_lang['lpn_import_notes_heading']='Questo progetto è stato letto da un file EPANET. Parte di ciò che quel file contiene viene conservata ma non usata su questa pagina.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='Aperto {name} da un file, e aggiunto a questo browser come nuovo progetto.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='File di progetto';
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
$ec_lang['lpn_file_upload_explain']='Questo browser non può collegarsi a un file, quindi aprire un file qui è un caricamento: il progetto viene copiato in questo browser, e l\'unico modo per salvare le modifiche nel file è sovrascriverlo con File, Salva con nome.';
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
$ec_lang['lpn_file_saveas_tip_download']='Salva usando le impostazioni di download del tuo browser. Questo browser non può collegarsi a un file, quindi Salva è disattivato ed è disponibile solo Salva con nome. Se l\'impostazione del browser "Chiedi dove salvare ogni file" è attiva, si può scegliere il file originale e sovrascriverlo.';
$ec_lang['lpn_status_uploaded']='File di progetto caricato. Non è possibile mantenere una connessione ad esso, quindi l\'unico modo per salvarci sopra è usare File, Salva con nome.';
$ec_lang['lpn_status_downloaded']='Scaricato {file}. Questo browser non può collegarsi a un file, quindi questo progetto resta contrassegnato come non salvato su file.';
$ec_lang['lpn_status_file_opened']='Aperto {file}.';
$ec_lang['lpn_status_already_open']='Quel file è già aperto qui come {name}, quindi si è passati a quello invece di aprire una seconda copia.';
$ec_lang['lpn_status_already_open_dirty']='Quel file è già aperto qui come {name}, con modifiche non ancora salvate. Si è passati a quello invece di aprire una seconda copia. Usa File, Ripristina se preferisci la versione sul disco.';
$ec_lang['lpn_status_saved']='Salvato {file}.';
$ec_lang['lpn_status_reverted']='Ricaricato {file} dal disco.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Salvare le modifiche a {name} prima di chiuderlo?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} è conservato solo in questo browser. Se lo chiudi senza salvarlo su file, andrà perso per sempre.';
$ec_lang['lpn_close_discard']='Chiudi senza salvare';
$ec_lang['lpn_cancel']='Annulla';
$ec_lang['lpn_revert_confirm']='Scartare le modifiche apportate e ricaricare {file} dal disco?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Questo progetto proviene da {file}, ma la connessione a quel file è andata persa. Scegli di nuovo il file per ricollegarti.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Impossibile scrivere sul file. Potrebbe essere stato spostato o rinominato, oppure il permesso potrebbe essere stato revocato. Il tuo lavoro è comunque salvato in questo browser.';
$ec_lang['lpn_file_changed_elsewhere']='Un altro utente ha salvato su questo file da quando lo hai aperto, quindi salvare ora sovrascriverebbe quel lavoro. Usa File, Salva con nome per salvare le tue modifiche in un file separato, oppure File, Ripristina per scartare le tue modifiche e caricare la versione salvata.';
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
$ec_lang['lpn_lock_somebody']='Qualcun altro';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} ha questo file aperto.';
$ec_lang['lpn_lock_open_readonly']='Apri in sola lettura';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Forza il blocco';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Questo file sembra essere in uso.';
$ec_lang['lpn_lock_open_care']='Per evitare la perdita di dati, scegli con attenzione tra le opzioni qui sotto.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='È in uso da {x}.';
$ec_lang['lpn_lock_age_edited']='È stato modificato l\'ultima volta {x} fa.';
$ec_lang['lpn_lock_age_saved']='È stato salvato l\'ultima volta {x} fa.';
$ec_lang['lpn_lock_age_never_saved']='Non è stato ancora salvato nulla in questo file.';
$ec_lang['lpn_lock_age_unknown']='Non c\'è traccia di quanto tempo sia stato in uso, o di quando sia stato salvato o modificato l\'ultima volta.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"Chiedi" dice a chi ha questo file aperto che lo vorresti, e non cambia nient\'altro. "Apri in sola lettura" ti permette di guardarlo e modificare quello che vuoi, senza poter salvare qui. "Forza il blocco" ti permette di salvare sopra il file; il loro lavoro non salvato non va perso, ma non potranno più salvarlo qui, e qualcuno potrebbe dover unire i due a mano.';
$ec_lang['lpn_lock_ask']='Chiedi';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Chi dobbiamo indicare come richiedente? Inserisci le tue iniziali, per esempio. Vengono conservate con il blocco di questo file sul nostro server, per chiunque lo abbia aperto, ed eliminate entro 30 giorni.';
$ec_lang['lpn_lock_ask_sent']='Abbiamo chiesto a chi ha questo file aperto di chiuderlo. Lo vedrà entro un minuto, se la sua pagina è ancora aperta. Nient\'altro è cambiato, e il file resta suo finché non lo chiude.';
$ec_lang['lpn_lock_ask_failed']='Il tuo messaggio non è stato consegnato. O nessuno ha questo file aperto ora, oppure non è stato possibile raggiungere il server.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Quel file non è stato aperto, e qui non è cambiato nulla. Qualcun altro lo ha ancora aperto.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Contrassegnare il file come nuova copia?';
$ec_lang['lpn_copy_body']='Questo file dice di essere stato creato il {date}, e questo browser non lo riconosce. È il file Originale (mantieni lo stesso blocco) o una Copia (crea un nuovo blocco)?';
$ec_lang['lpn_copy_body_nodate']='Questo browser non riconosce questo file. È il file Originale (mantieni lo stesso blocco) o una Copia (crea un nuovo blocco)?';
$ec_lang['lpn_copy_original']='Originale; mantieni lo stesso blocco';
$ec_lang['lpn_copy_copy']='Una copia; crea un nuovo blocco';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='Aperto {name} come originale, spostato in un nuovo percorso. Salva ora scrive su questo file.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='Aperto {file} come copia e salvato, con un nuovo blocco.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='Aperto {file} come copia, con un nuovo blocco che verrà salvato con il prossimo salvataggio del file.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} vorrebbe modificare questo file. Quando sei pronto, salva il tuo lavoro e usa File, Chiudi per cederlo.';
$ec_lang['lpn_ago_seconds']='{n} secondi';
$ec_lang['lpn_ago_minutes']='{n} minuti';
$ec_lang['lpn_ago_hours']='{n} ore';
$ec_lang['lpn_ago_days']='{n} giorni';
$ec_lang['lpn_ago_unknown']='un tempo sconosciuto';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Messaggi';
$ec_lang['lpn_msglog_heading']='Messaggi recenti';
$ec_lang['lpn_msglog_empty']='Ancora nessun messaggio.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} fa';
$ec_lang['lpn_msglog_note']='Dal più recente. Questa pagina conserva gli ultimi {n} messaggi finché resta aperta, e non li memorizza sul tuo computer.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Sola lettura: {name} ha aperto questo file. Qualsiasi cosa qui può essere modificata, ma non salvata. Usa File, Salva con nome per salvare su un file diverso.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Attenzione: non è stato possibile raggiungere il server per verificare o creare un blocco su questo progetto, quindi un altro utente può modificare lo stesso file contemporaneamente. Se il blocco riprende a funzionare compare un messaggio.';
$ec_lang['lpn_lock_storage_error']='Attenzione: questo sito non può salvare i record di blocco, quindi un altro utente può modificare lo stesso file contemporaneamente. Si tratta di un errore di configurazione del server che non può essere corretto da questa pagina: la cartella dei blocchi non è scrivibile dal server web.';
$ec_lang['lpn_lock_full_error']='Attenzione: questo sito non ha più spazio di archiviazione per i record di blocco, quindi un altro utente può modificare lo stesso file contemporaneamente. Si tratta di un errore di configurazione del server che non può essere corretto da questa pagina.';
$ec_lang['lpn_lock_not_asked']='Il blocco non è attivo per questo progetto, quindi un altro utente può modificare lo stesso file contemporaneamente. Questo progetto non ha ancora un identificativo; salvarlo su file ne assegna uno.';
$ec_lang['lpn_lock_restored']='Il blocco è stato ripristinato, e ora questo file può essere salvato.';
$ec_lang['lpn_lock_dismiss']='Nascondi questo messaggio';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Il progetto verrà salvato in un file su questo computer. Viene salvato solo quando lo salvi, e in nessun altro momento.';
$ec_lang['lpn_file_training_2']='Affinché due persone non modifichino mai lo stesso file contemporaneamente, questo sito tiene traccia di chi lo ha aperto. Se qualcuno lo ha già aperto, può comunque essere aperto per guardarlo, oppure copiato per conservarlo.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='La prima volta che salvi, il browser chiede se questo sito può modificare il file. La richiesta proviene dal browser, non da questo sito, e il permesso è necessario perché Salva scriva sul file. Di solito viene richiesto una sola volta per file.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Scegli di nuovo il file';
$ec_lang['lpn_file_reconnect']='Ricollegati a questo file';
$ec_lang['lpn_file_reconnect_alert']='Questo progetto proviene da {file}. Il tuo browser ha bisogno di nuovo del tuo permesso prima di poterci scrivere. Ricollegati qui sotto.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='Questo è lo stesso file che qualcun altro ha aperto, quindi non può essere sovrascritto. Scegli un file o un nome diverso.';
$ec_lang['lpn_saveas_overwrites_project']='Quel file contiene già un progetto diverso, {name}. Salvare qui lo sostituisce completamente. Continuare?';
$ec_lang['lpn_saveas_overwrites_newer']='Quel file è cambiato da quando lo hai visto l\'ultima volta, quindi quasi certamente qualcun altro ci ha salvato sopra. Salvare qui sostituisce la sua versione con la tua. Continuare?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Nome per questo progetto';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='Chiuso {closed}. Ora visualizzato {opened}.';
$ec_lang['lpn_status_closed_empty']='Chiuso {closed}. Avviato un nuovo progetto vuoto.';
$ec_lang['lpn_storage_full']='Non salvato. Lo spazio di archiviazione del browser è pieno o non disponibile, quindi le modifiche recenti andranno perse alla chiusura di questa scheda.';
$ec_lang['lpn_storage_unreadable']='Non salvato. Non è stato possibile leggere questo progetto dalla memoria del browser. La sua copia memorizzata resta esattamente com\'è e non verrà sovrascritta, quindi in questa scheda non viene salvato nulla. Aprire un file o creare un nuovo progetto per continuare a lavorare.';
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
$ec_lang['lpn_about_credits']='Crediti';
$ec_lang['lpn_about_source']='Codice sorgente';
$ec_lang['lpn_help_welcome']='Pagina di benvenuto';
$ec_lang['lpn_about_license']='Concesso in licenza secondo la GNU General Public License v3.0 o successiva.';
$ec_lang['lpn_about_dedication']='Sei amato e prezioso per sempre, non hai nulla da temere e non stai rovinando tutto.';
$ec_lang['lpn_notes_1_term']='Come viene risolto';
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
$ec_lang['lpn_notes_1_def']='Per impostazione predefinita la rete è risolta dal risolutore EPANET. Quando è impostata una durata totale della simulazione, ogni passo temporale di rapporto viene calcolato in sequenza: le vasche si riempiono e si svuotano, le richieste seguono i propri modelli, e la barra degli strumenti riproduce la simulazione. Con <strong>Usa il risolutore integrato quando possibile</strong> selezionato, una soluzione in un singolo istante può essere risolta invece dal risolutore integrato, ma una simulazione a periodo esteso è sempre risolta dal risolutore EPANET.';
$ec_lang['lpn_notes_2_term']='Cosa non fa';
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
$ec_lang['lpn_notes_2_def']='Le sovrappressioni transitorie e il colpo d\'ariete non sono modellati: tutti i risultati riguardano un flusso stazionario o a variazione lenta, non l\'onda di pressione transitoria causata da una rapida chiusura di valvola. Sono modellati l\'<strong>età dell\'acqua</strong>, la traccia della sorgente, una sostanza reattiva e la qualità dell\'acqua multispecie da un file EPANET-MSX allegato.';
$ec_lang['lpn_notes_3_term']='Salvataggio dei progetti';
$ec_lang['lpn_notes_3_def']='Ogni progetto è una scheda, e ogni scheda viene salvata in questo browser mentre lavori. Cancellare i dati del browser le elimina tutte, quindi conserva il tuo lavoro in un file: <strong>File</strong>, <strong>Salva con nome</strong>. Un asterisco su una scheda indica che contiene modifiche non presenti in un file, e chiudere quella scheda chiede prima conferma. Nulla viene mai scritto su un file a meno che sia scelto <strong>Salva</strong> o <strong>Salva con nome</strong>. In alcuni browser un progetto si collega al file in cui viene salvato, e da quel momento <strong>File</strong>, <strong>Salva</strong> scrive su quello stesso file; in altri nessuna connessione è possibile, quindi <strong>Salva</strong> è disattivato ed è disponibile solo <strong>Salva con nome</strong>. Questo sito tiene traccia di chi ha aperto un file di progetto, in modo che due persone non scrivano l\'una sopra il lavoro dell\'altra. Aprire un file che un collega ha già aperto offre <strong>Chiedi</strong>, <strong>Apri in sola lettura</strong> e <strong>Forza il blocco</strong>. Se il server non è raggiungibile, un avviso indica che un altro utente può modificare lo stesso file nello stesso momento.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Curva della pompa';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Una curva della pompa si inserisce in <strong>Acqua</strong>, <strong>Librerie</strong>, come curva del <strong>Carico della pompa</strong>, e la pompa indica quella curva in <strong>Proprietà</strong>. Entrambi i risolutori la leggono come la legge EPANET. Un punto usa la regola di EPANET: il carico a portata zero è 1,33334 volte il carico inserito, e la portata massima è 2 volte la portata inserita. Una curva di un punto e una curva di tre punti che inizia a portata zero vengono interpolate come H = H₀ − aQ^b, dove H è il carico aggiunto dalla pompa e Q è la portata che l\'attraversa, e la riga <strong>Equazione</strong> mostra l\'interpolazione. Qualsiasi altra curva (due punti, tre punti che non iniziano a portata zero, oppure quattro o più punti) viene usata come segmenti retti tra i suoi punti, e il primo e l\'ultimo segmento sono prolungati oltre gli estremi della curva. Una pompa senza né una curva né una potenza indicata non aggiunge alcun carico. La curva non viene troncata dove il carico raggiunge zero, quindi una portata maggiore di quella che la curva può fornire dà un carico negativo. La soluzione è una pompa più grande o una richiesta minore, non una curva diversa.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Guida alle colonne della tabella';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Fai clic sull\'intestazione</td><td>Seleziona colonna</td></tr><tr><td>Ctrl+clic o Shift+clic su un\'altra intestazione</td><td>Aggiungi o estendi la selezione delle colonne</td></tr><tr><td>Trascina oppure usa <strong>Gestisci colonne…</strong> nel menu del clic destro o ⋮</td><td>Sposta (riordina) le colonne selezionate</td></tr><tr><td>Passa il puntatore sull\'angolo superiore di un\'intestazione, oppure selezionala o raggiungila con Tab</td><td>Menu ⋮ e freccia di ordinamento.</td></tr><tr><td>Clic destro sull\'intestazione o menu ⋮ nell\'angolo superiore destro dell\'intestazione</td><td>Nascondi, <strong>Mostra tutto</strong>, o Gestisci visibilità e ordine</td></tr><tr><td>Icona a freccia nell\'angolo superiore destro dell\'intestazione</td><td>Ordina per colonna</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Scorciatoie da tastiera della tabella';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Tasti freccia</td><td>Naviga.</td></tr><tr><td>Tab, Enter</td><td>Completa l\'inserimento e sposta di una cella a destra (Tab) o in basso (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Sposta di una cella indietro (Shift+Tab) o in alto (Shift+Enter).</td></tr><tr><td>Shift+tasti freccia</td><td>Estende la selezione.</td></tr><tr><td>Ctrl+C</td><td>Copia la selezione.</td></tr><tr><td>Ctrl+D</td><td>Riempie la selezione verso il basso a partire dalla riga superiore.</td></tr><tr><td>Ctrl+Enter</td><td>Riempie la selezione con il valore della cella attiva.</td></tr><tr><td>Ctrl+A</td><td>Seleziona l\'intera tabella.</td></tr><tr><td>Ctrl+Shift+V</td><td>Incolla come testo semplice, per posizione, a partire dalla cella. È l\'unico incolla che può cambiare un ID.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Passa alla scheda successiva o precedente, che sia una tabella o un grafico.</td></tr><tr><td><strong>Delete</strong></td><td>Cancella la cella attiva. Per cancellare un intervallo selezionato, fai clic con il tasto destro e scegli <strong>Elimina</strong>.</td></tr><tr><td>F2</td><td>Apre una cella per modificarla.</td></tr><tr><td>Esc</td><td><strong>Annulla</strong> una modifica.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='I limiti delle fasce di colore restano gli stessi';
$ec_lang['lpn_notes_color_def']='I <strong>limiti delle fasce di colore</strong> vengono impostati quando si sceglie un metodo di classificazione dei dati. Non vengono impostati di nuovo a ogni passo temporale, perché ciò farebbe sì che i colori assumano un significato nuovo a ogni passo, il che non aiuta a visualizzare un sistema. Uno scenario mostra i limiti di Base. EPANET funziona allo stesso modo. Per ottenere nuovi limiti, scegli di nuovo un metodo oppure inserisci i limiti.';
$ec_lang['lpn_notes_engine_term']='Quale EPANET esegue questa pagina';
$ec_lang['lpn_notes_engine_def']='Il risolutore EPANET di questa pagina è OWA-EPANET 2.3.5, rilasciato il 20 febbraio 2025. EPANET è sviluppato da Open Water Analytics, una comunità che collabora con l\'Agenzia per la protezione dell\'ambiente degli Stati Uniti (EPA), che ha rilasciato la versione 2.2.0 nel dicembre 2019. Il rapporto di calcolo lo chiama 2.3.05 perché il motore scrive l\'ultimo numero con due cifre. Raggiunge questa pagina tramite epanet-js 0.9.0 di Luke Butler, sotto licenza MIT, e viene eseguito all\'interno del tuo browser: la tua rete non viene mai inviata altrove per essere risolta.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Esempio su Net1: una pompa oltre la sua curva';
$ec_lang['lpn_guide_nt_example_def']='Apri l\'esempio Net1 e scegli <strong>Acqua</strong>, <strong>Librerie</strong>. La curva 1, Pump Curve for Pump 9, ha un punto, 1500 gpm a 250 ft. Il carico a portata zero è 333,3 ft e la portata massima è 3000 gpm. A 3500 gpm, che è oltre la fine della curva, la curva dà un carico di −120,4 ft. Il risolutore EPANET riporta lo stesso carico, una perdita di 120,4 ft attraverso la pompa, e avvisa che le pompe non possono fornire portata o carico sufficienti.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Apri l\'esempio Net1, premi Ctrl+K e digita critical. Menu mostra la voce <strong>Analisi di criticità…</strong> sotto <strong>Acqua</strong>, <strong>Analizza</strong>. Riquadri mostra le voci che la menzionano, tra cui <strong>Trova e sostituisci</strong>, <strong>Portata antincendio: analisi</strong> e <strong>Criticità: analisi</strong>, e questa voce. Scegliere la voce mostra dove si trova <strong>Analisi di criticità…</strong> nel menu <strong>Analizza</strong>, e non la esegue.</p>';
$ec_lang['lpn_id_invalid']='Inserisci un ID senza spazi e senza virgolette.';
$ec_lang['lpn_id_taken']='Quell\'ID è già in uso.';
$ec_lang['lpn_diag_no_fixed_head']='Aggiungi un serbatoio o una vasca. La rete ha bisogno di almeno un livello dell\'acqua noto prima di poter essere risolta.';
$ec_lang['lpn_diag_dangling_link']='Una tubazione o una pompa si collega a un nodo che non esiste più:';
$ec_lang['lpn_diag_unreachable']='Questi nodi non hanno un percorso verso un serbatoio o una vasca:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Esclusi da questa esecuzione perché nessun percorso li collega a un serbatoio o a una vasca: {ids}';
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
$ec_lang['lpn_engine_fetching']='Download del risolutore EPANET. Viene scaricato una sola volta e poi conservato su questo dispositivo, così in seguito funziona anche offline.';
$ec_lang['lpn_engine_ready']='Il risolutore EPANET è ora conservato su questo dispositivo e funziona offline.';
$ec_lang['lpn_engine_unavailable']='Non è stato possibile scaricare il risolutore EPANET, necessario per risolvere questa rete. Dopo una connessione a internet, il risolutore è conservato su questo dispositivo.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Questa rete non può essere risolta senza il risolutore EPANET. {reason}';
$ec_lang['lpn_engine_needed_loading']='Caricamento del risolutore EPANET in corso mentre costruisci. I risultati saranno disponibili quando il caricamento sarà completo.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Avanzamento caricamento del risolutore';
$ec_lang['lpn_engine_wait']='Caricamento del risolutore in corso. I risultati sono momentaneamente ritardati. Continua a lavorare.';
$ec_lang['lpn_engine_wait_pct']='Risolutore caricato al {percent}%.';
$ec_lang['lpn_engine_wait_bytes']='Risolutore: {kb} KB caricati finora. Il totale non è disponibile, quindi la percentuale di completamento è sconosciuta.';
$ec_lang['lpn_engine_needed_failed']='Il risolutore EPANET non è stato ancora caricato, non può essere caricato, e questa rete può essere risolta solo da esso. Verrà caricato quando sei connesso a internet.';
$ec_lang['lpn_engine_needed_failed_why']='Questa rete può essere risolta solo dal risolutore EPANET. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Queste valvole sono collegate direttamente a un serbatoio o a una vasca, che fissa in quel nodo la linea piezometrica, quindi la valvola non ha nulla da controllare. Inserisci un breve tratto di tubazione tra la valvola e il serbatoio o la vasca:';
$ec_lang['lpn_diag_not_converged']='Non è stata trovata alcuna soluzione. Controlla se ci sono valori impossibili nella realtà, come un diametro pari a zero.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Il calcolo non è convergito. Questi numeri sono dell\'ultimo tentativo, non una soluzione. Non usarli.';
$ec_lang['lpn_diag_not_converged_trials']='Si è fermato dopo {iterations} tentativi.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Si è fermato dopo {iterations} tentativi a un errore relativo di {error}, che non ha raggiunto l\'impostazione di Precisione di {accuracy}.';
$ec_lang['lpn_field_roughness']='Scabrezza';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='C di Hazen-Williams. Un numero più alto indica una tubazione più liscia: circa 150 per plastica nuova, 130 per acciaio o ghisa nuovi, e 100 per tubazioni vecchie.';
$ec_lang['lpn_field_length']='Lunghezza';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Lunghezza della tubazione. Quando Auto è selezionato, la lunghezza è misurata lungo la pendenza: la lunghezza disegnata combinata con la differenza di quota tra i due nodi estremi.';
$ec_lang['lpn_field_from']='Da';
$ec_lang['lpn_field_to']='A';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Nessun nodo ha l\'ID {id}.';
$ec_lang['lpn_link_end_same']='Da e A devono essere nodi diversi.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Dividere la tubazione {id} in questo nodo?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, vertice {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} posizionato nel punto di {target}. I due nodi non sono collegati.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} spostato nel punto di {target}. I due nodi non sono collegati.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, punto {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Tipo di valvola';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Tipo di valvola. Una valvola di laminazione (TCV) applica una perdita fissa. PRV, PSV e FCV mantengono una pressione o una portata, e si aprono completamente, si chiudono o si chiudono parzialmente al variare delle condizioni idrauliche. Una PBV sottrae una pressione fissa, e una GPV segue una curva di perdita di carico. I tipi controllano proprietà idrauliche diverse, quindi le impostazioni possono andare perse quando si cambia il tipo.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Di laminazione (TCV)';
$ec_lang['lpn_valve_type_prv']='Riduttrice di pressione (PRV)';
$ec_lang['lpn_valve_type_psv']='Sostenitrice di pressione (PSV)';
$ec_lang['lpn_valve_type_fcv']='Regolatrice di portata (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Rompitratta di pressione (PBV)';
$ec_lang['lpn_valve_type_gpv']='Generica (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Caduta di pressione';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='La pressione che la valvola toglie. Una valvola rompitratta toglie sempre esattamente questa quantità di pressione, qualunque sia il verso in cui scorre l\'acqua. È una caduta attraverso la valvola, non una pressione da mantenere.';
$ec_lang['lpn_inp_drop_gpv_curve']='Questa valvola fa riferimento a una curva di perdita di carico che non è nel file. La valvola è stata importata senza curva, quindi resta completamente aperta finché non viene scelta una curva.';
$ec_lang['lpn_gpv_curve_source']='Curva di perdita di carico della valvola';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='La curva nella finestra Librerie che indica la perdita di carico attraverso questa valvola a ogni portata. Più valvole possono usare la stessa curva, e modificarla lì cambia tutte le valvole.';
$ec_lang['lpn_field_valve_setting_pressure']='Impostazione di pressione';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Una valvola riduttrice di pressione mantiene la pressione a valle a un valore pari o inferiore a questo. Una valvola sostenitrice di pressione mantiene la pressione a monte a un valore pari o superiore a questo.';
$ec_lang['lpn_field_valve_setting_flow']='Impostazione di portata';
$ec_lang['lpn_field_valve_setting_flow_tip']='Portata massima attraverso la valvola. Quando la portata è inferiore a questo valore, la valvola è completamente aperta e non introduce alcuna perdita.';
$ec_lang['lpn_field_valve_setting']='Impostazione';
$ec_lang['lpn_field_valve_setting_loss']='Coefficiente di perdita';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Carico sottratto dalla valvola di laminazione, come multiplo del carico cinetico. Usa 0 per una valvola completamente aperta. Questo unico valore è l\'intera perdita di una valvola di laminazione.';
$ec_lang['lpn_field_valve_diameter_tip']='Diametro dell\'apertura della valvola. La velocità attraverso la valvola è calcolata da questo diametro, e la perdita da quella velocità.';
$ec_lang['lpn_field_valve_km_tip']='Perdita attraverso il corpo della valvola quando è completamente aperta, in aggiunta a qualsiasi perdita dovuta all\'impostazione della valvola. È espressa come multiplo del carico cinetico. Usa 0 per ignorarla.';
$ec_lang['lpn_field_km']='Coefficiente di perdita concentrata (locale), k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Perdita concentrata, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Curva del carico della pompa';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='La curva nella finestra Librerie che indica il carico aggiunto da questa pompa a ogni portata. Più pompe possono usare la stessa curva, e modificarla lì cambia tutte le pompe.';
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
$ec_lang['lpn_field_desc']='Descrizione';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Tag';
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
$ec_lang['lpn_field_tag_tip']='Un tag può avere qualunque significato ti serva, per esempio una zona di pressione o un ordine di lavoro. Nessun calcolo qui o in EPANET lo legge. Un tag è una sola parola: EPANET smette di leggere al primo spazio, quindi uno spazio viene rifiutato mentre lo digiti. Viene importato ed esportato nel file EPANET.';
$ec_lang['lpn_pump_effic_curve']='Curva di efficienza della pompa';
$ec_lang['lpn_pump_effic_curve_tip']='La curva nella finestra Librerie che indica l\'efficienza di questa pompa a ogni portata. Più pompe possono usare la stessa curva, e modificarla lì cambia tutte le pompe. Questa pompa contiene solo il riferimento; i punti stessi si leggono e si modificano in Librerie, Curve.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Nessuna curva scelta';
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
$ec_lang['lpn_curve_kind_head']='Carico della pompa';
$ec_lang['lpn_curve_kind_effic']='Efficienza della pompa';
$ec_lang['lpn_curve_kind_volume']='Volume della vasca';
$ec_lang['lpn_curve_kind_headloss']='Perdita di carico della valvola';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Tipo non indicato';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Vol.';
$ec_lang['lpn_pump_effic_col']='Efficienza';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Questa pompa non ha una curva di efficienza scelta, quindi funziona all\'efficienza impostata per l\'intera rete, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Questa pompa fa riferimento a una curva di efficienza chiamata {name}, che nulla in questo progetto definisce, quindi funziona all\'efficienza impostata per l\'intera rete, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Modalità: Seleziona. Seleziona un elemento, un\'etichetta o un Testo per vederlo o modificarlo. Trascina per spostare un nodo, un\'etichetta o un Testo. Usa lo strumento Vertici per aggiungere o rimuovere le pieghe di una tubazione.';
$ec_lang['lpn_mode_delete']='Modalità: Elimina. Fai clic su un elemento sulla mappa per eliminarlo.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Modalità: Vertici. I vertici di ogni tubazione sono mostrati come piccole maniglie quadrate. Indica un punto su una tubazione per aggiungere un vertice, seleziona una maniglia per rimuoverlo, oppure trascina una maniglia per spostarlo. In questa modalità nient\'altro sulla mappa può essere modificato.';
$ec_lang['lpn_mode_zoom_window']='Modalità: Zoom finestra. Indica due angoli opposti di un rettangolo, oppure trascinane uno, sulla mappa per ingrandirlo.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Non è selezionato nulla. Seleziona prima un elemento sulla mappa, poi premi Elimina.';
$ec_lang['lpn_mode_add_junction']='Modalità: Aggiungi nodo. Indica una posizione sulla mappa per collocare un nodo. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_reservoir']='Modalità: Aggiungi serbatoio. Indica una posizione sulla mappa per collocare un serbatoio. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_tank']='Modalità: Aggiungi vasca. Indica una posizione sulla mappa per collocare una vasca. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_pipe']='Modalità: Aggiungi tubazione. Seleziona un nodo iniziale e poi un nodo finale per collegarli. Indica punti nello spazio vuoto tra i due per piegare la linea, oppure premi Esc per ricominciare. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_pump']='Modalità: Aggiungi pompa. Seleziona un nodo iniziale e poi un nodo finale per collegarli. Indica punti nello spazio vuoto tra i due per piegare la linea, oppure premi Esc per ricominciare. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_valve']='Modalità: Aggiungi valvola. Seleziona un nodo iniziale e poi un nodo finale per collegarli. Indica punti nello spazio vuoto tra i due per piegare la linea, oppure premi Esc per ricominciare. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Modalità: Aggiungi testo. Indica una posizione sulla mappa per collocare un Testo. Indica una posizione vicino a un nodo per collegare il Testo a quel nodo. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_chain']='Modalità: catena nodo-tubazione. Indica un punto sulla mappa per aggiungere un nodo, poi indica ogni punto successivo per aggiungere una tubazione e un nodo. Indica un nodo esistente per continuare da esso. Premi Esc per terminare la catena. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_mode_add_shape']='Modalità: Aggiungi Figura. Indica ogni punto. Indica di nuovo l\'ultimo punto o premi Invio per terminare; indica il primo punto per chiudere un poligono.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Usa questa modalità per selezionare, spostare e trascinare elementi e Testi sulla mappa, o per spostare la mappa. È la modalità predefinita. Premi Esc una volta per annullare l\'azione in corso; premi Esc di nuovo per cancellare la selezione.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Cambiare il metodo di attrito non modifica i valori di scabrezza già inseriti nelle tubazioni, e un valore di scabrezza per un metodo non ha senso per un altro. Controllare ogni tubazione dopo questa modifica. Cambiare comunque?';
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
$ec_lang['lpn_field_closed']='Chiusa';
$ec_lang['lpn_field_closed_tip']='Chiude questa tubazione in modo che l\'acqua non possa più passarvi. La tubazione resta sulla mappa e mantiene tutti i suoi valori, e può essere riaperta in qualsiasi momento.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Longitudine';
$ec_lang['lpn_field_lat']='Latitudine';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Coordinata Nord';
$ec_lang['lpn_field_easting']='Coordinata Est';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='Lat';
$ec_lang['lpn_field_lon_abbr']='Long';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='Digita una posizione in coordinate per collocare questo nodo esattamente. In uno scenario questa posizione si applica solo a quello scenario, proprio come trascinarlo; in Base colloca il nodo in ogni scenario.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='Questo è fuori dalla mappa. Nella proiezione Pseudo Mercator la latitudine varia da -85,05 a 85,05 e la longitudine da -180 a 180.';
$ec_lang['lpn_field_text_size']='Moltiplicatore di dimensione';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Mostra a tutti i livelli di zoom';
$ec_lang['lpn_field_text_all_zoom_tip']='Mantieni questo testo sul disegno indipendentemente da quanto rimpicciolisci lo zoom. Deselezionalo e il testo si nasconde insieme alle altre etichette quando la vista è più ampia della soglia di etichettatura impostata in Mappa.';
$ec_lang['lpn_tool_labels']='Etichette';
$ec_lang['lpn_labels_heading_node']='Etichette dei nodi';
$ec_lang['lpn_labels_heading_link']='Etichette dei collegamenti';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Applica a tutti';
$ec_lang['lpn_settings_apply_to_all_tip']='In ogni elemento di questo tipo già disegnato, il prefisso dell\'ID viene sostituito da questo testo. Ciascuno mantiene il numero alla fine del proprio ID. Un ID che non termina con un numero non viene cambiato.';
$ec_lang['lpn_confirm_apply_prefix']='Rinominare {n} elementi in modo che i loro ID inizino con {prefix}? Ciascuno mantiene il numero alla fine del proprio ID.';
$ec_lang['lpn_prefix_applied']='Elementi rinominati: {n}. Elementi non modificati: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Testo aggiunto dopo il gradiente di perdita di carico nelle etichette della mappa. Non digitare qui un simbolo di percentuale. Viene aggiunto automaticamente quando le unità sono in percentuale.';
$ec_lang['lpn_labels_separator']='Testo tra i valori';
$ec_lang['lpn_labels_separator_tip']='Testo tra una proprietà e la successiva su un\'etichetta. Uno spazio per impostazione predefinita.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Ordine di omissione';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='L\'ordine in cui i valori vengono eliminati quando un\'etichetta non entra. Il valore numerato 1 viene eliminato per primo. Quando resta un solo valore e due etichette si sovrappongono ancora, una di esse viene nascosta: quella con la richiesta più bassa, con la pressione più vicina al centro dell\'intervallo, oppure con la quota o il carico numericamente più vicini a quelli dei nodi adiacenti.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Pre.';
$ec_lang['lpn_labels_col_after']='Dop.';
$ec_lang['lpn_labels_col_decimals']='Decimali';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='L\'ordine in cui i valori compaiono su un\'etichetta. Il valore numerato 1 viene per primo: in cima a un\'etichetta impilata, e all\'inizio di un\'etichetta su una riga sola.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Usa unità';
$ec_lang['lpn_labels_use_units_tip']='Seleziona per mostrare l\'unità nel riquadro Dopo e sull\'etichetta, e per mantenerla aggiornata quando le unità cambiano. Deseleziona per digitare un tuo testo personalizzato in Dopo.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Stato iniziale';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Colori dei nodi';
$ec_lang['lpn_settings_sym_link_colors']='Colori dei collegamenti';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Immagine di sfondo…';
$ec_lang['lpn_backdrop_add']='Aggiungi';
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
$ec_lang['lpn_backdrop_scale']='Ridimensiona su due punti';
$ec_lang['lpn_backdrop_scale_entry']='Ridimensiona con un file world o con la dimensione di un pixel sulla mappa';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Ridimensiona dalla dimensione attuale, attorno a un punto scelto';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Indica il punto dell\'immagine di sfondo che deve restare dove si trova.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Ridimensiona a partire dalla dimensione attuale. 1 la lascia invariata, 1,1 la rende il 10% più grande, 0,9 la rende il 10% più piccola.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Inserisci la dimensione di un pixel sulla mappa, oppure incolla il contenuto completo del file world dell\'immagine';
$ec_lang['lpn_backdrop_scale_entry_bad']='Digita un numero per la dimensione di un pixel sulla mappa, oppure incolla tutte e sei le righe di un file world.';
$ec_lang['lpn_backdrop_wld_bad']='Questo file world ruota, specchia o deforma in modo non uniforme l\'immagine. La mappa può solo spostare un\'immagine e ridimensionarla della stessa quantità in entrambe le direzioni, quindi il file non è stato usato.';
$ec_lang['lpn_backdrop_unreadable']='Il browser non può mostrare questa immagine. Salvala come PNG o JPEG e aggiungila di nuovo.';
$ec_lang['lpn_backdrop_position']='Sposta';
$ec_lang['lpn_backdrop_remove']='Rimuovi';
$ec_lang['lpn_backdrop_remove_confirm']='Rimuovere l\'immagine di sfondo?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Mappa del mondo…';
$ec_lang['lpn_map_attach_tip']='Collega la mappa del mondo a questo progetto senza cambiarlo in nessun altro modo.';
$ec_lang['lpn_map_attach_add']='Collega';
$ec_lang['lpn_map_attach_readjust']='Riadatta';
$ec_lang['lpn_map_attach_readjust_tip']='Torna al Passaggio 2 del processo di collegamento della mappa.';
$ec_lang['lpn_map_attach_scale_from']='Scala rispetto alla dimensione attuale…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Scala la mappa rispetto alla sua dimensione attuale, intorno al centro del tuo disegno. 1 la lascia invariata, 1,1 la rende il 10% più grande, 0,9 la rende il 10% più piccola.';
$ec_lang['lpn_map_attach_scale_from_bad']='Digita un solo numero maggiore di zero.';
$ec_lang['lpn_map_attach_scale_from_done']='La mappa è stata ridimensionata, e il tuo disegno e ogni coordinata al suo interno sono esattamente come erano.';
$ec_lang['lpn_map_attach_none']='Non c\'è ancora una mappa del mondo collegata a questo progetto. Usa prima Mappa, Mappa del mondo, Collega.';
$ec_lang['lpn_map_attach_remove']='Scollega';
$ec_lang['lpn_map_attach_remove_tip']='Scollega la mappa del mondo. Non influisce sulla rete.';
$ec_lang['lpn_map_attach_done']='La mappa del mondo è ora visualizzata dietro il disegno, e il progetto è invariato. Usa Mappa, Mappa del mondo, Scollega per rimuoverla.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='La mappa del mondo è scollegata, e la rete non è interessata.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Il disegno si trova su una mappa del mondo intero, nell\'oceano a latitudine zero e longitudine zero. Trova prima la posizione del progetto: sposta e ingrandisci la mappa dietro il disegno, cerca un nome di luogo, oppure digita una latitudine e una longitudine. Il disegno stesso non si sposta.';
$ec_lang['lpn_mapgeo_step1']='Passaggio 1 di 2: trova la posizione del progetto';
$ec_lang['lpn_mapgeo_step2']='Passaggio 2 di 2: adatta la mappa dietro al tuo disegno';
$ec_lang['lpn_mapgeo_hint1']='Sposta e ingrandisci la mappa dietro al tuo disegno, oppure cerca un luogo, oppure digita una latitudine e una longitudine. Poi premi Colloca approssimativamente.';
$ec_lang['lpn_mapgeo_readjust_intro']='Il tuo disegno si trova dove lo hai collocato l\'ultima volta. Per spostarlo altrove, sposta e ingrandisci la mappa dietro al disegno, cerca un nome di luogo, oppure digita una latitudine e una longitudine. Il disegno stesso non si sposta.';
$ec_lang['lpn_mapgeo_hint2']='Trascina in un punto qualsiasi per far scorrere la mappa sotto il tuo disegno. Il tuo disegno e ogni coordinata al suo interno restano esattamente dove sono. Premi Georeferenzia qui quando la mappa è nella posizione giusta.';
$ec_lang['lpn_mapgeo_gestures']='Lo zoom sposta insieme il disegno e la mappa, per mostrare quanto sono allineati. Il trascinamento sposta solo la mappa.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Ruota la mappa';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} gradi';
$ec_lang['lpn_mapgeo_dial_size']='Dimensione della mappa';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} volte';
$ec_lang['lpn_mapgeo_dial_help']='Fai scorrere le due barre, oppure digita numeri nei riquadri sopra di esse, per ingrandire o ridurre la mappa e per ruotarla. Il centro di ciascuna barra mantiene l\'adattamento del passaggio 1, quindi una dimensione di 1 e una rotazione di 0 indicano nessuna modifica. I tasti freccia funzionano su entrambe.';
$ec_lang['lpn_mapgeo_place']='Colloca approssimativamente';
$ec_lang['lpn_mapgeo_finish']='Georeferenzia qui';
$ec_lang['lpn_mapgeo_cancelled']='La mappa del mondo è stata riportata alla posizione precedente, e il disegno non è stato spostato.';
$ec_lang['lpn_mapgeo_locked']='Concludi con il pulsante Georeferenzia qui, oppure premi Annulla, prima di cambiare progetto o salvare. La mappa del mondo è ancora in fase di collocazione.';
$ec_lang['lpn_backdrop_scale_prompt1']='Indica due punti sull\'immagine di sfondo, ad esempio i due estremi di una scala grafica. Poi digita la distanza reale tra loro.';
$ec_lang['lpn_backdrop_scale_prompt2']='Distanza reale tra i due punti';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Indica il punto base (sull\'immagine) per lo spostamento.';
$ec_lang['lpn_backdrop_position_prompt2']='Scegli il metodo per il punto di destinazione, poi premi Continua.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Regolazione dell\'immagine di sfondo in corso.';
$ec_lang['lpn_backdrop_target_label']='Sposta quel punto a:';
$ec_lang['lpn_backdrop_target_node']='Un nodo';
$ec_lang['lpn_backdrop_target_free']='Qualsiasi punto della mappa';
$ec_lang['lpn_backdrop_target_coords']='Coordinate che digiti';
$ec_lang['lpn_backdrop_coords_prompt']='Digita la X,Y a cui quel punto deve spostarsi';
$ec_lang['lpn_backdrop_continue']='Continua';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Impostazioni';
$ec_lang['lpn_settings_show_titles']='Mostra i titoli della pagina';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Nascondi questi titoli';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Mostra l\'aiuto per la selezione';
$ec_lang['lpn_settings_area_hint_tip']='Mostra sopra la mappa il suggerimento che indica il passo successivo mentre selezioni un\'area.';
$ec_lang['lpn_settings_hover_card']='Mostra tutte le proprietà al passaggio del puntatore';
$ec_lang['lpn_settings_hover_card_tip']='Posiziona il puntatore su un nodo, un collegamento o un cliente per vederne tutte le proprietà formattate come specificato in Impostazioni, a qualsiasi scala, che l\'etichetta stia o no sulla mappa. È un\'impostazione di questo browser, non del progetto.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Mostra i contrassegni dei valori personalizzati sulla mappa';
$ec_lang['lpn_settings_override_marks_tip']='Mostra l\'anello ambra su un elemento con un valore personalizzato nello scenario aperto, e l\'anello grigio tratteggiato su un elemento che ne eredita uno. Il pannello Tabelle contrassegna comunque i valori personalizzati. Mappa, Mappa pulita nasconde gli anelli finché è selezionata. È un\'impostazione di questo browser, non del progetto.';
$ec_lang['lpn_clean_map']='Mappa pulita';
$ec_lang['lpn_clean_map_tip']='Selezionata: i pulsanti dello zoom, il pulsante della mappa stradale e delle immagini satellitari, la riga della modalità, i messaggi e il pulsante Messaggi, il pulsante dei commenti e gli anelli dei valori personalizzati sono nascosti. Deselezionata: sono mostrati. Resta sulla mappa solo un messaggio che dice che una simulazione non ha dato risposta. I messaggi nascosti restano comunque conservati, e Messaggi li mostra di nuovo quando questa opzione è deselezionata. È un\'impostazione di questo browser, non del progetto.';
$ec_lang['lpn_settings_theme']='Tema';
$ec_lang['lpn_settings_theme_tip']='Scegli l\'aspetto della pagina: i suoi colori e, in alcuni temi, le sue forme e i suoi caratteri. Ogni scheda mostra il tema su questa pagina prima che venga scelto. Sistema segue le impostazioni del dispositivo. Sullo schermo anche la mappa segue il tema; le pagine stampate, le schermate e i file esportati sono sempre disegnati in Chiaro. È un\'impostazione di questo browser, non del progetto.';
$ec_lang['lpn_theme_system']='Sistema';
$ec_lang['lpn_theme_light']='Chiaro';
$ec_lang['lpn_theme_dark']='Scuro';
$ec_lang['lpn_settings_id_prefixes']='Prefissi degli ID';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Valori iniziali';
$ec_lang['lpn_settings_defaults_note']='Usati per gli elementi che crei da questo momento in poi. Gli elementi esistenti non vengono modificati.';
$ec_lang['lpn_settings_push_note']='Vengono applicate solo le proprietà le cui etichette sono visibili in questo momento.';
$ec_lang['lpn_settings_push_btn']='Applica questi valori dei nuovi elementi a ogni elemento esistente';
$ec_lang['lpn_push_confirm']='Sostituire queste proprietà su ogni elemento esistente con i valori ora impostati per i nuovi elementi? I valori inseriti verranno sovrascritti. L\'operazione può essere annullata.';
$ec_lang['lpn_push_properties']='Proprietà:';
$ec_lang['lpn_push_assets']='Nodi e tubazioni:';
$ec_lang['lpn_push_none_displayed']='Nessun valore iniziale è mostrato come etichetta in questo momento, quindi non c\'è nulla da applicare. Attiva le etichette per le proprietà desiderate nel pannello Etichette, poi riprova.';
$ec_lang['lpn_push_nothing']='Nessun elemento esistente ha una delle proprietà che si stanno applicando.';
$ec_lang['lpn_push_no_change']='Ogni elemento ha già questi valori, quindi nulla cambierebbe.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Proprietà personalizzate';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Proprietà definite dall\'utente. Memorizzate con il progetto e gli scenari come tutte le altre proprietà.';
$ec_lang['lpn_cp_design']='Progettazione';
$ec_lang['lpn_cp_design_tip']='Una riga per ogni proprietà personalizzata; ciascuna si apre per mostrare: Chiave, Etichetta, Si applica a, Convalida come, Consenti o limita, il campo dei caratteri indicato da quella scelta, Limite inferiore di lunghezza, Limite superiore di lunghezza, Limite basso, Limite alto.';
$ec_lang['lpn_cp_add']='Aggiungi proprietà personalizzata';
$ec_lang['lpn_cp_add_tip']='Aggiungi una riga alla tabella di progettazione e aprila per la modifica.';
$ec_lang['lpn_cp_remove_tip']='Rimuovi questa proprietà personalizzata dall\'elenco delle proprietà personalizzate. I valori già inseriti sugli elementi restano nel progetto e ritornano se si definisce di nuovo una proprietà con la stessa chiave.';
$ec_lang['lpn_cp_none']='Nessuna proprietà personalizzata è ancora stata progettata.';
$ec_lang['lpn_cp_unnamed']='Non ancora denominata';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Chiave';
$ec_lang['lpn_cp_key_tip']='Chiave: una proprietà è memorizzata con questo nome. Gli spazi non sono ammessi, e viene aggiunto automaticamente un prefisso in modo che la chiave non possa mai entrare in collisione con un campo predefinito.';
$ec_lang['lpn_cp_label']='Etichetta';
$ec_lang['lpn_cp_label_tip']='Etichetta: appare nel riquadro delle proprietà, in Trova e in cima a una colonna della tabella.';
$ec_lang['lpn_cp_applies']='Si applica a';
$ec_lang['lpn_cp_applies_tip']='Si applica a: elenco separato da virgole dei prefissi ID degli elementi che usano questa proprietà, ad esempio J,L,R.';
$ec_lang['lpn_cp_validate']='Convalida come';
$ec_lang['lpn_cp_validate_tip']='Convalida come: il formato che un valore valido deve avere. Le regole sulle maiuscole e minuscole si applicano solo all\'alfabeto inglese. Scegli Non convalidare per accettare qualsiasi valore.';
$ec_lang['lpn_cp_restrict']='Limita questi caratteri';
$ec_lang['lpn_cp_restrict_tip']='Limita questi caratteri:';
$ec_lang['lpn_cp_allow_tip']='Consenti solo questi caratteri:';
$ec_lang['lpn_cp_characters_tip']='"@" indica qualsiasi lettera; "#" indica qualsiasi cifra numerica, e devi elencare separatamente "-", "." e "," se sono consentiti; e gli spazi devono trovarsi tra altri caratteri.';
$ec_lang['lpn_cp_restrict_mode']='Consenti o limita';
$ec_lang['lpn_cp_restrict_mode_tip']='Consenti o limita: i caratteri indicati sono o gli unici che un valore può usare, oppure quelli che non può usare.';
$ec_lang['lpn_cp_restrict_allow']='Consenti solo questi caratteri';
$ec_lang['lpn_cp_minlength']='Limite inferiore di lunghezza';
$ec_lang['lpn_cp_minlength_tip']='Limite inferiore di lunghezza: ogni voce più corta viene segnalata. Usalo per trovare le voci vuote e incomplete.';
$ec_lang['lpn_cp_length']='Limite superiore di lunghezza';
$ec_lang['lpn_cp_length_tip']='Limite superiore di lunghezza: ogni voce più lunga viene segnalata.';
$ec_lang['lpn_cp_low']='Limite basso';
$ec_lang['lpn_cp_low_tip']='Limite basso: è il valore più piccolo previsto. I numeri sono confrontati come numeri e il testo in ordine alfabetico.';
$ec_lang['lpn_cp_high']='Limite alto';
$ec_lang['lpn_cp_high_tip']='Limite alto: è il valore più grande previsto. I numeri sono confrontati come numeri e il testo in ordine alfabetico.';
$ec_lang['lpn_cp_val_none']='Non convalidare';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Numero .';
$ec_lang['lpn_cp_val_number_comma']='Numero ,';
$ec_lang['lpn_cp_val_integer']='Intero';
$ec_lang['lpn_cp_val_upper']='TUTTO MAIUSCOLO';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} Il valore viene mantenuto esattamente come digitato.';
$ec_lang['lpn_valwarn_diameter']='Il diametro di una tubazione o di una valvola è normalmente compreso tra {min} e {max} {unit}. Controlla il numero e l\'unità del diametro.';
$ec_lang['lpn_valwarn_hw']='Il coefficiente C di Hazen-Williams è normalmente compreso tra {min} e {max}. Un numero fuori da questo intervallo è spesso una scabrezza prevista per un altro metodo di attrito.';
$ec_lang['lpn_valwarn_manning']='Il coefficiente n di Manning è normalmente compreso tra {min} e {max}. Un numero fuori da questo intervallo è spesso una scabrezza prevista per un altro metodo di attrito.';
$ec_lang['lpn_valwarn_dw']='La scabrezza di Darcy-Weisbach è normalmente maggiore di 0 e al massimo {max} {unit}. Un numero più grande è spesso un C di Hazen-Williams o un n di Manning.';
$ec_lang['lpn_valwarn_positive']='EPANET non accetta qui zero o un numero negativo.';
$ec_lang['lpn_valwarn_negative']='EPANET non accetta qui un numero negativo.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET non accetta questa vasca. La profondità minima dell\'acqua non deve superare la profondità dell\'acqua, e la profondità dell\'acqua non deve superare la profondità massima dell\'acqua.';
$ec_lang['lpn_cp_bad_number']='Questo valore non è un numero come richiesto da questa proprietà.';
$ec_lang['lpn_cp_bad_integer']='Questo valore non è un numero intero come richiesto da questa proprietà.';
$ec_lang['lpn_cp_bad_case']='Questo valore non è TUTTO MAIUSCOLO come richiesto da questa proprietà.';
$ec_lang['lpn_cp_bad_chars']='Questo valore usa un carattere non consentito da questa proprietà.';
$ec_lang['lpn_cp_bad_space']='Gli spazi bianchi sono ammessi solo tra altri caratteri.';
$ec_lang['lpn_cp_bad_minlength']='Questo valore è più corto di quanto consentito da questa proprietà.';
$ec_lang['lpn_cp_bad_length']='Questo valore è più lungo di quanto consentito da questa proprietà.';
$ec_lang['lpn_cp_bad_low']='Questo valore è inferiore al limite basso di questa proprietà.';
$ec_lang['lpn_cp_bad_high']='Questo valore è superiore al limite alto di questa proprietà.';
$ec_lang['lpn_cp_key_needed']='Assegnare a questa proprietà personalizzata una chiave senza spazi.';
$ec_lang['lpn_cp_key_taken']='Un\'altra proprietà personalizzata usa già questa chiave.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Scenario';
$ec_lang['lpn_scenario_base']='Base';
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
$ec_lang['lpn_scenario_overrides']='N. di valori personalizzati';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='L\'anello ambra indica che questo elemento ha un valore personalizzato nello scenario {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='L\'anello grigio tratteggiato indica che lo scenario {name} eredita per questo elemento un valore personalizzato dal suo scenario o dalla sua alternativa di livello superiore.';
$ec_lang['lpn_scenario_overrides_tip']='Ogni valore personalizzato è segnato sulla mappa con un anello ambra. Passa a {base} o a un altro scenario di livello superiore per vedere il disegno senza di essi.';
$ec_lang['lpn_scenario_menu']='Scenari';
$ec_lang['lpn_scenario_tip']='L\'insieme di valori che il disegno sta mostrando e che la pagina sta risolvendo in questo momento. Fai clic per cambiare scenario, oppure per aggiungerne, rinominarne o eliminarne uno.';
$ec_lang['lpn_scenario_new']='Nuovo scenario…';
$ec_lang['lpn_scenario_new_name']='Scenario {n}';
$ec_lang['lpn_scenario_prompt_name']='Nome per questo scenario';
$ec_lang['lpn_scenario_rename']='Rinomina scenario…';
$ec_lang['lpn_scenario_delete']='Elimina scenario';
$ec_lang['lpn_scenario_delete_ask']='Eliminare lo scenario {name}? Il disegno stesso non cambia.';
$ec_lang['lpn_scenario_delete_goes']='I suoi valori personalizzati ({n}) vengono eliminati con esso.';
$ec_lang['lpn_scenario_delete_stays']='Queste alternative che usa restano nel progetto: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Lo scenario {name} non può essere eliminato perché ha dei figli: {list}. Eliminali prima, oppure spostali su un altro scenario di livello superiore.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} è escluso dalla rete in {scenario}. Rimane comunque nel disegno e negli altri scenari.';
$ec_lang['lpn_scenario_delete_in_base']='Per rimuoverlo dal disegno, eliminalo nello scenario {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} è eliminato. Faceva parte solo di {scenario}.';
$ec_lang['lpn_scenario_delete_blocked']='{id} non è eliminato, perché il collegamento {link} termina in esso, e quel collegamento esiste anche al di fuori di {scenario}. Per eliminare entrambi, eliminali nello scenario {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Modalità base';
$ec_lang['lpn_scenario_basic_tip']='Selezionata: le alternative sono nascoste e automatiche, ogni scenario mostra i propri valori personalizzati come suoi, e tutti i nuovi scenari sono figli dello scenario Base; il riquadro Scenari: gestione mostra un elenco di scenari, e la tabella Scenari non è mostrata. Deselezionata: il riquadro Scenari: gestione mostra il suo albero e la tabella Scenari è mostrata, e le alternative possono essere condivise tra scenari. Modalità base è disattivata quando un progetto ha relazioni tra scenari e alternative che Modalità base non può mostrare.';
$ec_lang['lpn_scenario_basic_misfit']='Questo progetto ha relazioni tra scenari e alternative che non sono compatibili con la Modalità base degli scenari, quindi la Modalità base è disattivata.';
$ec_lang['lpn_scenario_basic_misfit_base']='Lo scenario Base usa un\'alternativa diversa da Base.';
$ec_lang['lpn_scenario_copy']='Copia scenario';
$ec_lang['lpn_scenario_copy_tip']='Copia lo scenario aperto e i suoi valori personalizzati, e apre la copia.';
$ec_lang['lpn_scenario_copy_off']='Copia scenario funziona in Modalità base. Con Modalità base deselezionata, aggiungi uno scenario e scegli le sue alternative nella tabella Scenari.';
$ec_lang['lpn_sm_title']='Scenari: gestione';
$ec_lang['lpn_sm_menu']='Gestione scenari…';
$ec_lang['lpn_pane_tab_scenarios']='Scenari';
$ec_lang['lpn_sm_col_parent']='Livello superiore';
$ec_lang['lpn_sm_add_child']='Aggiungi figlio';
$ec_lang['lpn_sm_add_base']='Aggiungi base';
$ec_lang['lpn_sm_add_base_tip']='Aggiunge un altro scenario Base. Parte come copia di Base, con le proprie alternative, e le modifiche successive a Base non lo cambiano.';
$ec_lang['lpn_sm_add_base_alt_tip']='Aggiunge un\'altra alternativa Base. Parte come copia dei valori di Base in questa categoria, e le modifiche successive a Base non la cambiano.';
$ec_lang['lpn_sm_delete']='Eliminare la voce selezionata. Una voce in uso non viene eliminata.';
$ec_lang['lpn_sm_base_kept']='La Base di un albero non viene eliminata. Un\'altra Base aggiunta con Aggiungi base viene eliminata quando nulla la usa.';
$ec_lang['lpn_sm_rename']='Rinomina';
$ec_lang['lpn_sm_rename_alts_ask']='Rinominare le alternative con lo stesso nome?';
$ec_lang['lpn_sm_make_current']='Rendi corrente';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Questo scenario è già lo scenario corrente.';
$ec_lang['lpn_sm_none_selected']='Seleziona prima una voce nell\'albero.';
$ec_lang['lpn_sm_base_named']='La Base di un albero non viene rinominata.';
$ec_lang['lpn_sm_merge_up']='Unisci verso l\'alto';
$ec_lang['lpn_sm_merge_up_tip']='Sposta i valori personalizzati dell\'alternativa selezionata in un\'alternativa sopra di essa nell\'albero. L\'alternativa selezionata allora eredita quei valori.';
$ec_lang['lpn_sm_merge_up_root']='Un\'alternativa Base non ha nulla sopra di sé in cui unire.';
$ec_lang['lpn_sm_merge_none']='L\'alternativa {name} non ha valori personalizzati da unire.';
$ec_lang['lpn_sm_merge_pick']='Unire i valori personalizzati di {name} in quale alternativa? Il suo livello superiore è elencato per primo.';
$ec_lang['lpn_sm_merge_ask']='Spostare i valori personalizzati ({n}) di {name} su {target}? Dopo, li eredita invece di personalizzarli. Puoi annullare.';
$ec_lang['lpn_sm_merge_skipped']='Anche {between} personalizza questi valori. Viene saltata e non modificata, quindi {name} li leggerà da {between}, non da {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Copia verso l\'alto';
$ec_lang['lpn_sm_copy_up_tip']='Copia i valori personalizzati dell\'alternativa selezionata in un\'alternativa sopra di essa nell\'albero. L\'alternativa selezionata conserva i suoi valori personalizzati.';
$ec_lang['lpn_sm_copy_up_root']='Un\'alternativa Base non ha nulla sopra di sé in cui copiare.';
$ec_lang['lpn_sm_copy_none']='L\'alternativa {name} non ha valori personalizzati da copiare.';
$ec_lang['lpn_sm_copy_pick']='Copiare i valori personalizzati di {name} in quale alternativa? Il suo livello superiore è elencato per primo.';
$ec_lang['lpn_sm_copy_ask']='Copiare verso l\'alto i valori personalizzati ({n}) di {name} su {target}? {name} li conserva come propri valori personalizzati. Puoi annullare.';
$ec_lang['lpn_sm_copy_skipped']='Anche {between} personalizza questi valori. Viene saltata e non modificata, quindi conserva i propri valori per essi:';
$ec_lang['lpn_sm_list_overrides']='Gestione dei valori personalizzati…';
$ec_lang['lpn_sm_list_overrides_tip']='Elenca per categoria i valori personalizzati dello scenario, ciascuno con il valore ereditato che sostituisce, e permette di cancellarne qualsiasi.';
$ec_lang['lpn_sm_list_overrides_none']='Questo scenario non ha valori personalizzati.';
$ec_lang['lpn_ovl_title']='Gestione dei valori personalizzati: {name}';
$ec_lang['lpn_ovl_note']='Questi sono i valori che questo scenario imposta da sé nelle alternative che usa, ciascuno con il valore che sostituisce. I valori che eredita non sono né elencati né contati. Cancella un valore personalizzato per ripristinare il valore ereditato; Annulla lo ripristina. Seleziona un ID per andare all\'elemento sulla mappa.';
$ec_lang['lpn_ovl_clear_selected']='Cancella i valori personalizzati selezionati';
$ec_lang['lpn_ovl_clear_all']='Cancella tutti i valori personalizzati';
$ec_lang['lpn_ovl_clear_all_ask']='Cancellare tutti i valori personalizzati ({n}) di {name}? Ogni valore torna al valore ereditato. Annulla lo ripristina.';
$ec_lang['lpn_ovl_pick_tip']='Seleziona questo valore personalizzato per il pulsante Cancella i valori personalizzati selezionati.';
$ec_lang['lpn_ovl_bubble_off']='Non sulla mappa';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, spostato o ridimensionato';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Valore personalizzato';
$ec_lang['lpn_ovl_col_inherited']='Valore ereditato';
$ec_lang['lpn_ovl_col_inherited_tip']='Il valore che questo scenario legge senza il valore personalizzato: il valore dell\'alternativa di livello superiore, oppure il valore di Base.';
$ec_lang['lpn_ovl_same']='(uguale)';
$ec_lang['lpn_ovl_same_tip']='Uguale al valore ereditato. È comunque un valore personalizzato, e viene contato.';
$ec_lang['lpn_sm_help']='Come funzionano scenari e alternative:\n\nIn Modalità base, le alternative sono nascoste e automatiche, e tutti i nuovi scenari sono figli dello scenario Base.\n\nCon Modalità base deselezionata è disponibile un albero di ereditarietà complesso, e le alternative possono essere condivise tra scenari. Ma il comportamento predefinito delle modifiche quando serve una nuova associazione di alternativa (in assenza di una gestione proattiva da parte dell\'utente) è creare un\'alternativa con lo stesso nome dello scenario corrente, il che dà a ogni scenario il suo insieme esclusivo di alternative.\n\nProprietà e impostazioni appartengono a categorie di alternative che compaiono come colonne della tabella di scenari e alternative e come opzioni di gestione in Scenari: gestione.\n\nI valori personalizzati si creano negli scenari, ma appartengono in realtà alle rispettive alternative associate allo scenario; quindi uno scenario è come una finestra sulle sue alternative. Le associazioni delle alternative agli scenari si gestiscono nel secondo pannello di Scenari: gestione o nella tabella Scenari nel pannello inferiore. Creare un nuovo scenario non crea alternative; il nuovo scenario usa le alternative del suo genitore finché non vengono creati valori personalizzati che richiedono nuove alternative. Quando si creano valori personalizzati in uno scenario, vengono memorizzati nella rispettiva alternativa per lo scenario; se lo scenario non ha una tale alternativa, ne viene creata una nuova con il nome dello scenario.\n\nEsempio: crei uno scenario "Figura: ID di nodi e collegamenti" e modifichi un Testo perché dica "ID di nodi e collegamenti". Quando crei lo scenario, non vengono create alternative. Ma nel momento in cui salvi il Testo, viene creata un\'alternativa Testo chiamata "Figura: ID di nodi e collegamenti" con il valore personalizzato per il valore del Testo. In Modalità base lo vedi semplicemente come un valore personalizzato nello scenario stesso.\n\nCopia proprietà copia solo i valori personalizzati. In qualsiasi scenario diverso da Base, copia solo i valori personalizzati che l\'elemento ha in quello scenario.\n\nCome gestire gli scenari:\n\n- Scegli Scenari o una categoria di alternative nell\'elenco in alto per mostrarne l\'albero.\n\n- Crea un figlio della voce selezionata con Aggiungi figlio. Aggiungi base aggiunge un\'altra Base, che parte come copia di Base così com\'è ora; le modifiche successive a Base non la cambiano. Un nuovo figlio prende il nome del suo genitore; digita un nome per rinominarlo. Copia copia l\'alternativa selezionata. Unisci verso l\'alto sposta i valori personalizzati dell\'alternativa selezionata in un\'alternativa sopra di essa, scelta per nome, e l\'alternativa selezionata allora li eredita; prima nomina ogni valore che anche un\'alternativa saltata personalizza, e che non viene cambiato. Per copiare uno scenario, usa Copia scenario nel menu Scenari, in Modalità base; copia i valori personalizzati dello scenario, con le alternative che li contengono. Aggiungi base e Copia scenario creano ciascuno delle alternative: Aggiungi base crea un\'alternativa Base per la nuova Base in ogni categoria che contiene valori, e Copia scenario crea una nuova alternativa, con il nome della copia, per ogni alternativa che contiene i valori personalizzati dello scenario.\n\n- Trascina una voce su un\'altra per renderla figlia di quella voce. Uno scenario spostato sotto un nuovo genitore eredita da esso tutto ciò che non ha personalizzato; ciò che ha personalizzato non cambia. Trascina una voce tra due voci per riordinarle.\n\n- Fai clic su una voce per selezionarla. Premi F2 o scegli Rinomina per rinominare la voce selezionata. Rinominare uno scenario chiede se rinominare le alternative che portano il suo nome; in Modalità base vengono rinominate con esso, senza chiedere. Fai doppio clic su uno scenario o premi Invio per renderlo corrente. Fai clic sulla freccia accanto a una voce o premi Sinistra o Destra per comprimerla o espanderla. Fai clic con il tasto destro su una voce per gli stessi comandi dei pulsanti.\n\n- Premi Canc o fai clic sul pulsante meno per eliminare la voce selezionata. Una voce in uso non viene eliminata, e il messaggio nomina ciò che la usa. Eliminare uno scenario con Modalità base deselezionata conserva le alternative che usa. Eliminare uno scenario con Modalità base selezionata elimina anche ciascuna delle sue alternative che nessun altro scenario usa.\n\n- Per far usare a uno scenario un\'altra alternativa, compresa Base, sceglila nella riga dello scenario nel secondo pannello di Scenari: gestione o nella tabella Scenari. Un valore personalizzato fatto in un\'alternativa condivisa cambia ogni scenario che la usa.';
$ec_lang['lpn_sm_delete_alt_ask']='Eliminare l\'alternativa {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nnon si può eliminare: in uso da\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='L\'alternativa {name} non può essere eliminata perché ha dei figli: {list}. Eliminali prima, oppure spostali su un altro livello superiore.';
$ec_lang['lpn_sm_item_scenario']='Scenario {name}';
$ec_lang['lpn_sm_item_alternative']='Alternativa {name}';
$ec_lang['lpn_sm_name_taken']='Il nome {name} è già usato in questo albero.';
$ec_lang['lpn_sm_cycle']='{name} non può essere spostato sotto uno dei propri figli.';
$ec_lang['lpn_sm_used_by']='Usata da scenari: {n}';
$ec_lang['lpn_sm_used_by_tip']='Usata da: {list}';
$ec_lang['lpn_sm_used_by_none']='Non usata da alcuno scenario';
$ec_lang['lpn_sm_tree_all']='Tutte';
$ec_lang['lpn_sm_tree_unused']='Tutte quelle inutilizzate';
$ec_lang['lpn_sm_unused_none']='Nessuna';
$ec_lang['lpn_sm_all_row_tip']='Fare doppio clic per aprirla nel suo albero di categoria.';
$ec_lang['lpn_sm_compare_tip']='Includere in Scenari: confronto';
$ec_lang['lpn_sm_inherited']='ereditato';
$ec_lang['lpn_sm_shared_note']='Condivisa con: {list}';
$ec_lang['lpn_scncmp_none_checked']='Nessuno scenario è selezionato per il confronto. Seleziona gli scenari nel riquadro Scenari: gestione.';
$ec_lang['lpn_time_scn_overrides']='Valori personalizzati dello scenario:';
$ec_lang['lpn_settings_table_major']='Titolo principale';
$ec_lang['lpn_settings_table_minor']='Sottotitolo';
$ec_lang['lpn_settings_table_category']='Categoria';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Appartiene a';
$ec_lang['lpn_settings_table_setting']='Impostazione';
$ec_lang['lpn_settings_table_yes']='Sì';
$ec_lang['lpn_settings_table_no']='No';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Etichette dei clienti';
$ec_lang['lpn_settings_row_label_before']='Testo prima';
$ec_lang['lpn_settings_row_label_after']='Testo dopo';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='È attivo';
$ec_lang['lpn_settings_row_label_show']='Ordine di visualizzazione';
$ec_lang['lpn_settings_row_label_drop']='Ordine di esclusione';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Prefisso dell\'ID';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Simbolo più grande, come multiplo di una lunghezza tipica delle tubazioni';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Lunghezza tipica delle tubazioni, come percentile di tutte le lunghezze delle tubazioni';
$ec_lang['lpn_settings_row_contour_labels']='Etichette delle curve di livello';
$ec_lang['lpn_settings_row_check_freq']='Frequenza di controllo dello stato';
$ec_lang['lpn_settings_row_max_check']='Controlli di stato massimi';
$ec_lang['lpn_settings_row_status_report']='Rapporto di stato';
$ec_lang['lpn_settings_row_pda_src']='Opzioni a pressione variabile indicate nel file';
$ec_lang['lpn_settings_row_quality_option']='Opzione di qualità come indicata nel file';
$ec_lang['lpn_settings_row_tolerance']='Precisione (progetti più vecchi)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Esponente dell\'emettitore (progetti più vecchi)';
$ec_lang['lpn_settings_row_elev_source_old']='Origine della quota (progetti più vecchi)';
$ec_lang['lpn_settings_row_basemap']='Mappa di base';
$ec_lang['lpn_settings_row_basemap_last']='Mappa di base a cui tornare';
$ec_lang['lpn_settings_row_customer_max_width']='Mostra le etichette dei clienti quando lo zoom raggiunge questa larghezza di mappa o meno';
$ec_lang['lpn_settings_row_quality_step']='Passo temporale della qualità';
$ec_lang['lpn_settings_row_view']='Vista della mappa (centro e scala)';
$ec_lang['lpn_settings_row_bubbles']='Grafici di serie temporali sulla mappa';
$ec_lang['lpn_settings_row_contour_fill']='Riempimento delle curve di livello';
$ec_lang['lpn_settings_row_contour_opacity']='Opacità del riempimento delle curve di livello';
$ec_lang['lpn_settings_row_contour_interval']='Intervallo delle curve di livello';
$ec_lang['lpn_settings_row_contour_buffer']='Fascia delle curve di livello';
$ec_lang['lpn_settings_row_contour_terrain']='Terreno tra i nodi per le curve di livello da Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='Nuovi elementi: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (predefinito)';
$ec_lang['lpn_settings_row_view_value']='Centro {x}, {y}; scala {s}';
$ec_lang['lpn_settings_held_in']='Valore personalizzato in {scenario}.';
$ec_lang['lpn_settings_view_center']='Centro della mappa';
$ec_lang['lpn_settings_view_scale']='Scala della mappa';
$ec_lang['lpn_settings_view_scale_tip']='La scala al centro della mappa, come 1:N. Digita 1:2000, o solo 2000, per ingrandire a quella scala.';
$ec_lang['lpn_settings_view_top_left']='Angolo in alto a sinistra';
$ec_lang['lpn_settings_view_bottom_right']='Angolo in basso a destra';
$ec_lang['lpn_settings_view_save']='Salva questa vista in questo scenario';
$ec_lang['lpn_settings_view_save_tip']='Memorizza questo centro e questa scala della mappa nello scenario aperto, così aprire quello scenario sposta la mappa qui. Spostare la mappa dopo non cambia nulla finché non premi di nuovo questo pulsante. Cancella il valore personalizzato per seguire di nuovo la vista di {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='Mappa stradale';
$ec_lang['lpn_settings_row_basemap_satellite']='Immagini satellitari';
$ec_lang['lpn_settings_row_basemap_topo']='Mappa topografica';
$ec_lang['lpn_settings_units_one_project']='Le unità sono uguali in ogni scenario.';
$ec_lang['lpn_settings_restore_base_only']='Passa a Base per ripristinare i predefiniti.';
$ec_lang['lpn_alt_cat_physical']='Fisica';
$ec_lang['lpn_alt_cat_demand']='Richiesta';
$ec_lang['lpn_alt_cat_topology']='Topologia attiva';
$ec_lang['lpn_alt_cat_topology_tip']='Attivazione degli elementi';
$ec_lang['lpn_alt_cat_initial']='Impostazioni iniziali';
$ec_lang['lpn_alt_cat_constituent']='Sostanza';
$ec_lang['lpn_alt_cat_fireflow']='Portata antincendio';
$ec_lang['lpn_alt_cat_energy']='Costo dell\'energia';
$ec_lang['lpn_alt_cat_text']='Testo';
$ec_lang['lpn_alt_cat_presentation']='Presentazione';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Prova di portata: statica';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Taratura della prova di portata per una rete di progetto a portata 0. In questo scenario, imposta la richiesta di tutti i nodi a 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Prova di portata: intermedia';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Taratura della prova di portata per una rete di progetto alla prima portata rilevata. In questo scenario, imposta la richiesta del nodo da cui scorre l\'acqua alla prima portata misurata, e la richiesta di tutti gli altri nodi a 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Prova di portata: massima';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Taratura della prova di portata per una rete di progetto alla portata massima rilevata. In questo scenario, imposta la richiesta del nodo da cui scorre l\'acqua alla portata massima misurata, e la richiesta di tutti gli altri nodi a 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Giorno medio';
$ec_lang['lpn_scenario_preset_average_day_tip']='Moltiplicatore della richiesta 1: ogni richiesta come inserita, considerata la richiesta del giorno medio.';
$ec_lang['lpn_scenario_preset_max_day']='5. Giorno di massimo consumo';
$ec_lang['lpn_scenario_preset_mult_tip']='Moltiplicatore della richiesta {mult} volte il giorno medio, un valore segnaposto. La maggior parte dei sistemi rientra tra {lo} e {hi} (National Research Council, 2006). Imposta il valore per il sistema da modellare in Impostazioni, Calcolo, Idraulica, Moltiplicatore della richiesta.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Ora di punta';
$ec_lang['lpn_delete_drops_overrides']='L\'eliminazione di questo elemento elimina anche i suoi valori personalizzati dello scenario ({n}). Continuare?';
$ec_lang['lpn_push_base_only']='Questa azione modifica il disegno stesso, quindi può essere eseguita solo in {base}. Passa a {base} e riprova.';
$ec_lang['lpn_field_active']='Attivo?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Deseleziona questa casella per lasciare l\'elemento nel disegno ma fuori dalla rete: viene disegnato in grigio e il risolutore lo ignora. In uno scenario è così che una tubazione viene attivata e disattivata.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Esponente dell\'erogatore';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='L\'esponente nell\'equazione dell\'emettitore di EPANET per irrigatori e perdite: portata = coefficiente × pressione elevata a questo esponente. Influisce sui risultati solo nei nodi con un coefficiente di emettitore.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Leggi il DEM';
$ec_lang['lpn_elev_dem_sample_tip']='Legge la quota del DEM in questo nodo e la mostra qui sotto. Nulla nel campo Quota viene cambiato. La risoluzione orizzontale del DEM è di circa 30 m per la maggior parte della Terra, e migliore dove esistono dati più precisi.';
$ec_lang['lpn_elev_dem_use']='Usa il DEM';
$ec_lang['lpn_elev_dem_use_tip']='Inserisce la quota del DEM in questo nodo nel campo Quota qui sopra, sostituendo ciò che c\'era. Legge prima il DEM se non è ancora stato letto. Un solo Annulla la riporta indietro.';
$ec_lang['lpn_elev_dem_none']='Il DEM non ha una quota per questo nodo.';
$ec_lang['lpn_elev_dem_said']='Quota del DEM Mapbox: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Origine della quota';
$ec_lang['lpn_settings_elev_source_tip']='Accuratezza del DEM Mapbox nel 2026, prima orizzontale poi verticale: 1–10 m e meno di 1 m negli Stati Uniti, 2–10 m e 1–3 m in Europa e Giappone, 30 m e 10–16 m a livello globale, e 90 m e oltre 16 m ai poli.';
$ec_lang['lpn_settings_elev_source_typed']='Valore digitato';
$ec_lang['lpn_settings_elev_source_dem']='DEM Mapbox';
$ec_lang['lpn_settings_accuracy']='Precisione';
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
$ec_lang['lpn_settings_default_is']='Il valore predefinito è {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Limite di convergenza che il risolutore deve raggiungere prima di fermarsi, misurato come variazione totale della portata da un tentativo al successivo, divisa per la portata totale nei collegamenti. Un numero più piccolo è più preciso e richiede più tempo.';
$ec_lang['lpn_settings_specific_gravity']='Densità relativa';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Tentativi massimi';
$ec_lang['lpn_settings_trials_tip']='Numero massimo di tentativi prima che il risolutore si fermi su una rete che non converge.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Se non converge';
$ec_lang['lpn_settings_unbalanced_tip']='Azione per una rete che ha esaurito i propri tentativi e non è ancora convergente. Consentire tentativi supplementari spesso porta alla convergenza. Fermarsi riporta l\'ultimo tentativo così com\'è, che non è una soluzione.';
$ec_lang['lpn_settings_unbalanced_continue']='Consenti tentativi supplementari';
$ec_lang['lpn_settings_unbalanced_stop']='Fermati e riporta l\'ultimo tentativo';
$ec_lang['lpn_settings_unbalanced_trials']='Tentativi supplementari prima di riportare';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Numero di ulteriori tentativi consentiti dopo che il massimo qui sopra è stato esaurito, prima che venga riportato l\'ultimo tentativo.';
$ec_lang['lpn_settings_head_error']='Limite dell\'errore di carico';
$ec_lang['lpn_settings_head_error_tip']='Un\'ulteriore verifica che il risolutore deve superare prima di fermarsi: il più grande errore di carico rimasto in una qualsiasi tubazione. Zero significa non applicare questa verifica. Solo il risolutore EPANET legge questo campo.';
$ec_lang['lpn_settings_flow_change']='Limite di variazione della portata';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Un\'ulteriore verifica che il risolutore deve superare prima di fermarsi: la massima variazione della portata di una qualsiasi tubazione da un tentativo al successivo. Zero significa non applicare questa verifica. Solo il risolutore EPANET legge questo campo.';
$ec_lang['lpn_settings_damp_limit']='Lo smorzamento inizia a';
$ec_lang['lpn_settings_damp_limit_tip']='La precisione alla quale il risolutore comincia a fare passi più piccoli, il che può aiutare una rete oscillante a convergere. Zero significa che il risolutore non smorza mai. Solo il risolutore EPANET legge questo campo.';
$ec_lang['lpn_settings_option_unset']='Non indicato';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Un unico fattore applicato contemporaneamente a tutte le richieste della rete. Ogni scenario può avere un valore separato, quindi giorno medio, giorno di massimo consumo e ora di punta si possono creare cambiando solo questa impostazione.';
$ec_lang['lpn_settings_engine_native']='Usa il risolutore integrato quando possibile';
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
$ec_lang['lpn_settings_engine_native_tip']='Seleziona questa opzione per usare il risolutore integrato. Altrimenti viene usato il risolutore EPANET dell\'agenzia statunitense EPA. Il risolutore integrato calcola ogni rete che la pagina costruisce, compresa una simulazione estesa nel tempo e un\'analisi EPANET-MSX, e la barra di stato indica quale risolutore è stato usato. I dati che EPANET non accetta non sono accettati nemmeno dal risolutore integrato, e la barra di stato li segnala. La prima volta che viene usato il risolutore EPANET, vengono scaricati circa 650 KB, che restano poi conservati su questo dispositivo.';
$ec_lang['lpn_engine_loading']='Caricamento del risolutore EPANET…';
$ec_lang['lpn_engine_failed']='Impossibile caricare il risolutore EPANET. Viene mostrato il risolutore integrato.';
$ec_lang['lpn_engine_failed_why']='{reason} Viene mostrato il risolutore integrato.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Questo disegno indica un\'unità che questa pagina non supporta: {unit}. Tutti i valori sono conservati e mostrati esattamente come importati, e nulla è stato modificato. Non è possibile calcolare nulla finché l\'unità non è supportata, perché il suo fattore di conversione è sconosciuto.';
$ec_lang['lpn_engine_manning_note']='Nota: con la scabrezza di Manning, EPANET arrotonda la costante nell\'equazione di Manning, quindi la perdita di carico risulta di circa lo 0,6% più bassa rispetto alla forma esatta.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='Il risolutore EPANET ha rifiutato questa rete, quindi la simulazione non è stata avviata.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Messaggio del risolutore EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='I numeri sullo schermo provengono invece dal risolutore integrato.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='La simulazione EPANET non è riuscita a {time}, quindi non ha risultati. Il rapporto "Simulazione: rapporto" ne indica il motivo.';
$ec_lang['lpn_time_stat_stopped']='{statistic} non mostrata: la simulazione si è fermata prima della fine del periodo.';
$ec_lang['lpn_time_stopped_no_quality']='Non è stato calcolato alcun risultato di qualità dell\'acqua, perché l\'analisi della qualità inizia dopo la fine della simulazione idraulica.';
$ec_lang['lpn_energy_stopped']='La simulazione EPANET si è fermata prima della fine del periodo, quindi non è stato calcolato alcun risultato di energia delle pompe.';
$ec_lang['lpn_time_run_stopped_kept']='La simulazione EPANET si è fermata a {time}. I risultati sono mostrati fino a {solved}, l\'ultimo periodo risolto, e dopo di esso non ne è mostrato alcuno. Il rapporto "Simulazione: rapporto" ne indica il motivo.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET aveva chiuso {link} e poi non è riuscito a risolvere per {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='La vasca {tank} era piena, quindi EPANET aveva chiuso {link} per impedire all\'acqua di entrarvi, e poi non è riuscito a risolvere per {nodes}. Può succedere quando una vasca piena non ha acqua in uscita, come quando ogni richiesta è zero. Una richiesta leggermente superiore a zero, o un livello della vasca leggermente inferiore al massimo, lo evita.';
$ec_lang['lpn_time_run_cut_off_empty']='La vasca {tank} era vuota, quindi EPANET aveva chiuso {link} per impedirle di svuotarsi ulteriormente, e poi non è riuscito a risolvere per {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='I numeri sullo schermo provengono invece dal risolutore integrato. Esso risolve un istante alla volta, quindi questa è la rete solo all\'istante {time}, con ogni vasca al proprio livello iniziale.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Questi controlli nominano un elemento che non è più in questo progetto, quindi sono stati esclusi: {ids}';
$ec_lang['lpn_control_unreadable_note']='Non è stato possibile leggere questi controlli, quindi sono stati esclusi: {ids}';
$ec_lang['lpn_control_inactive_note']='Questi controlli fanno riferimento a un elemento che non è attivo in questo scenario, quindi sono ignorati nella sua simulazione: {ids}';
$ec_lang['lpn_rule_inactive_note']='Queste regole fanno riferimento a un elemento che non è attivo in questo scenario, quindi sono ignorate nella sua simulazione: {ids}';
$ec_lang['lpn_rule_dangling_note']='Queste regole fanno riferimento a un elemento non più presente in questo progetto, quindi sono state ignorate in questo calcolo: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Non è stato possibile leggere queste regole, quindi sono state ignorate in questo calcolo: {ids}';
$ec_lang['lpn_settings_text_size']='Dimensione del testo (pixel)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Dimensione dei simboli (pixel)';
$ec_lang['lpn_settings_link_width']='Spessore della linea dei collegamenti (pixel)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Frecce di direzione del flusso';
$ec_lang['lpn_settings_show_arrows_tip']='Disegna su ogni tubazione una freccia che mostra in che direzione scorre l\'acqua. Le frecce compaiono dopo una simulazione, e disattivarle lascia i risultati invariati.';
$ec_lang['lpn_settings_align_labels']='Allinea le etichette dei collegamenti ai collegamenti';
$ec_lang['lpn_settings_readability_bias']='Gradi a sinistra della verticale prima che un\'etichetta venga capovolta';
$ec_lang['lpn_settings_readability_bias_tip']='Capovolge un\'etichetta per mantenerla dritta quando è inclinata più di questi gradi a sinistra della verticale.';
$ec_lang['lpn_settings_mask_labels']='Sfondo pieno dietro le etichette';
$ec_lang['lpn_settings_text_halo']='Larghezza dell\'alone del testo (percentuale della dimensione del testo)';
$ec_lang['lpn_settings_text_halo_tip']='Larghezza del contorno pieno dietro il testo della mappa, in percentuale della dimensione del testo. Si applica quando Sfondo pieno dietro le etichette è attivo.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Aggancia le linee guida ad angoli fissi';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Mostra le etichette quando lo zoom raggiunge questa larghezza di mappa o meno';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Le etichette vengono disegnate solo mentre la vista della mappa è larga così o meno. Lascia il riquadro vuoto per disegnarle a ogni zoom. Digita 0 per non disegnare mai un\'etichetta, a nessuno zoom.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Mostra sempre';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Impedisci ai nodi di ingrandirsi oltre {n} volte la lunghezza della tubazione al {p} percentile';
$ec_lang['lpn_settings_symbol_cap_tip']='I nodi smettono di mantenere la propria dimensione sullo schermo quando il loro diametro sulla mappa raggiungerebbe questo numero di volte la lunghezza della tubazione a questo percentile di tutte le lunghezze delle tubazioni nella rete. Oltre quel punto sulla mappa, nodi, tubazioni e altri simboli si rimpiccioliscono sullo schermo riducendo lo zoom. Serbatoi e vasche sono l\'eccezione e mantengono la propria dimensione sullo schermo a ogni zoom.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Opacità dei simboli (da 0 a 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Opacità dell\'immagine di sfondo (da 0 a 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Stile della mappa di base';
$ec_lang['lpn_basemap_style_normal']='Normale';
$ec_lang['lpn_basemap_style_muted']='Attenuato';
$ec_lang['lpn_basemap_style_faded']='Sbiadito';
$ec_lang['lpn_basemap_style_grayscale']='Scala di grigi';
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
$ec_lang['lpn_settings_legend_position']='Posizione della legenda delle etichette';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Nessuna';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Disattivato';
$ec_lang['lpn_settings_legend_top_left']='In alto a sinistra';
$ec_lang['lpn_settings_legend_top_right']='In alto a destra';
$ec_lang['lpn_settings_legend_middle_left']='Al centro a sinistra';
$ec_lang['lpn_settings_legend_middle_right']='Al centro a destra';
$ec_lang['lpn_settings_legend_bottom_left']='In basso a sinistra';
$ec_lang['lpn_settings_legend_bottom_right']='In basso a destra';
$ec_lang['lpn_settings_color_node_field']='Colore dei nodi';
$ec_lang['lpn_settings_color_link_field']='Colore delle tubazioni';
$ec_lang['lpn_settings_color_ramp']='Schema di colori';
$ec_lang['lpn_settings_color_credits']='Crediti';
$ec_lang['lpn_color_ramp_epanet']='Da blu a rosso (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Da viola a giallo (più facile distinguere un colore dall\'altro)';
$ec_lang['lpn_color_ramp_gray']='Da grigio chiaro a grigio scuro';
$ec_lang['lpn_settings_color_reverse']='Inverti l\'ordine dei colori';
$ec_lang['lpn_color_none']='Nessun colore';
$ec_lang['lpn_settings_color_key_position']='Posizione della legenda dei colori';
$ec_lang['lpn_settings_color_breaks']='Limiti delle fasce di colore';
$ec_lang['lpn_settings_color_equal_intervals']='Intervalli uguali';
$ec_lang['lpn_settings_color_equal_counts']='Conteggi uguali';
$ec_lang['lpn_settings_color_no_values']='Non ci sono ancora valori da cui partire. Risolvi prima la rete.';
$ec_lang['lpn_confirm_restore_defaults']='Ripristinare tutte le impostazioni (prefissi degli ID, valori iniziali, impostazioni del risolutore, aspetto della mappa, posizione della legenda ed etichette visibili) ai valori originali? La tua rete non viene modificata. Le impostazioni appartengono al progetto aperto, quindi gli altri progetti conservano le proprie.';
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
$ec_lang['lpn_settings_wipe_btn']='Ricomincia da zero';
$ec_lang['lpn_confirm_wipe']='Vuoi ripartire da zero ed eliminare TUTTO ciò che è salvato per questa pagina: ogni progetto, ogni immagine di sfondo, tutte le impostazioni e le tue scelte di unità di misura? La pagina si ricarica esattamente come la vedrebbe un visitatore del tutto nuovo. Questa azione non può essere annullata.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Copia questo link:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Tempo';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Durata totale della simulazione';
$ec_lang['lpn_time_hyd_step']='Passo temporale idraulico';
$ec_lang['lpn_time_pattern_step']='Passo temporale del modello';
$ec_lang['lpn_time_pattern_start']='Ora di inizio del modello';
$ec_lang['lpn_time_report_step']='Passo temporale dei risultati';
$ec_lang['lpn_time_report_start']='Ora di inizio dei risultati';
$ec_lang['lpn_time_clock_start']='Orario di inizio';
$ec_lang['lpn_time_statistic']='Statistica';
$ec_lang['lpn_time_stat_none']='Nessuna';
$ec_lang['lpn_time_stat_averaged']='Media';
$ec_lang['lpn_time_stat_minimum']='Min';
$ec_lang['lpn_time_stat_maximum']='Max';
$ec_lang['lpn_time_stat_range']='Intervallo';
$ec_lang['lpn_time_clock_day']='Giorno {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Scrivi un orario come ore e minuti, ad esempio 2:30. Un numero semplice indica le ore, quindi 8 significa otto ore. Mezz\'ora è 0:30.';
$ec_lang['lpn_time_running']='Esecuzione della simulazione estesa nel tempo.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Il download del risolutore EPANET non è riuscito. Ricarica la pagina per riprovare; un firewall, un proxy o un\'estensione del browser potrebbe bloccarlo.';
$ec_lang['lpn_time_engine_start_failed']='Il browser ha rifiutato di avviare il risolutore EPANET. WebAssembly potrebbe essere disattivato da un\'impostazione di sicurezza o da un\'estensione.';
$ec_lang['lpn_time_engine_run_failed']='La simulazione EPANET non è riuscita. Si tratta di un difetto di questa pagina; usa il link {wrong} per segnalarlo.';
$ec_lang['lpn_time_slider']='Tempo trascorso della simulazione';
$ec_lang['lpn_time_no_period']='Questo progetto non ha impostato un calcolo esteso nel tempo, quindi c\'è un solo istante da mostrare. Imposta una Durata totale del calcolo in Impostazioni, Calcolo, Tempo per eseguire un calcolo esteso nel tempo.';
$ec_lang['lpn_time_first']='Vai all\'inizio';
$ec_lang['lpn_time_prev']='Passo indietro';
$ec_lang['lpn_time_play']='Riproduci';
$ec_lang['lpn_time_play_tip']='Avvia animazione';
$ec_lang['lpn_time_pause_tip']='Metti in pausa animazione';
$ec_lang['lpn_time_pause']='Pausa';
$ec_lang['lpn_time_next']='Passo avanti';
$ec_lang['lpn_time_last']='Vai alla fine';
$ec_lang['lpn_time_tank']='Vasca';
$ec_lang['lpn_time_level']='Livello dell\'acqua';
$ec_lang['lpn_time_run']='Calcola';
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
$ec_lang['lpn_time_run_done']='Il calcolo è terminato. Orari di riferimento: {frames}. Tempo impiegato: {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Non mostrare più questo riquadro';
$ec_lang['lpn_settings_runbox']='Mostra il riquadro di avanzamento dell\'esecuzione';
$ec_lang['lpn_settings_runbox_tip']='Un riquadro che riporta l\'avanzamento e l\'esito di una simulazione. Se disattivato, una simulazione conclusa mostra la stessa informazione nella riga di stato per alcuni secondi. Questa è un\'impostazione di questo browser, non del progetto.';
$ec_lang['lpn_time_run_failed']='Il calcolo non è terminato, quindi non ci sono risultati per gli orari successivi.';
$ec_lang['lpn_time_run_report']='Simulazione: rapporto';
$ec_lang['lpn_time_run_report_copied']='Copiato';
$ec_lang['lpn_time_run_report_tip']='Il rapporto che EPANET ha scritto per l\'ultima simulazione, testuale: se è convergente, e gli eventuali avvisi. Il testo è prodotto dal risolutore EPANET, non da questa pagina.';

$ec_lang['lpn_time_speed']='Velocità';
$ec_lang['lpn_time_speed_tip']='Velocità di riproduzione';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Cerca nelle impostazioni';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Digita una parola o più parole per vedere le impostazioni che le menzionano tutte.';
$ec_lang['lpn_settings_no_match']='Nessuna impostazione menziona quella parola.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Larghezza dell\'elenco della sezione Impostazioni';
$ec_lang['lpn_rpane_empty']='Non c\'è ancora nulla ancorato qui. Tutto ciò che appartiene all\'intero progetto si trova in Impostazioni.';
$ec_lang['lpn_time_settings_open']='Impostazioni del tempo';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Visualizzazione';
$ec_lang['lpn_settings_sec_assets']='Elementi';
$ec_lang['lpn_settings_sec_calculation']='Calcolo';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Cliente';
$ec_lang['lpn_labels_customer_note']='Un\'etichetta cliente mostra i valori scelti qui. Viene disegnata alla stessa dimensione di testo di ogni altra etichetta sulla mappa.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Le etichette cliente vengono disegnate solo mentre la vista della mappa è larga così o meno. Lascia il riquadro vuoto per disegnarle a ogni zoom. Digita 0 per non disegnare mai un\'etichetta cliente, a nessuno zoom. Non ha effetto se è maggiore dell\'impostazione simile per tutte le etichette.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Usa la vista attuale';
$ec_lang['lpn_settings_page']='Pagina';
$ec_lang['lpn_saved_project']='Salvato con il progetto';
$ec_lang['lpn_saved_browser']='Salvato in questo browser';
$ec_lang['lpn_saved_session']='Non salvato';
$ec_lang['lpn_settings_hydraulics']='Idraulica';
$ec_lang['lpn_settings_quality']='Qualità dell\'acqua';
$ec_lang['lpn_settings_quality_track']='Parametro di qualità';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Scegli che cosa deve seguire il calcolo lungo le tubazioni: da quanto tempo l\'acqua è nel sistema, da dove proviene, oppure una sostanza chimica che reagisce mentre viaggia. Solo la sostanza chimica richiede coefficienti.';
$ec_lang['lpn_settings_quality_source']='Nodo di traccia';
$ec_lang['lpn_settings_quality_source_tip']='Il nodo la cui acqua viene tracciata. Ogni altro nodo mostra quindi la quota della sua acqua che proviene da quel nodo.';
$ec_lang['lpn_quality_none']='Nessuna';
$ec_lang['lpn_quality_trace']='Traccia sorgente';
$ec_lang['lpn_quality_chemical']='Una sostanza chimica che reagisce';
$ec_lang['lpn_quality_needs_run']='La qualità dell\'acqua viene seguita lungo le tubazioni via via che l\'acqua viaggia, quindi richiede un calcolo esteso nel tempo: il motore EPANET e una durata totale del calcolo. Imposta una Durata totale del calcolo in Tempo, poi premi il pulsante Calcola.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Sostanza chimica e unità';
$ec_lang['lpn_quality_chemical_name_tip']='La sostanza chimica monitorata, per esempio Cloro. Lascia vuoto per usare l\'etichetta predefinita di EPANET, Chemical. Mostrata nei rapporti, ma non usata nei calcoli.';
$ec_lang['lpn_quality_mass_units']='Unità di massa';
$ec_lang['lpn_quality_mass_units_tip']='La parte relativa alle unità della voce di qualità, tra le due scelte di EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Tolleranza di qualità';
$ec_lang['lpn_quality_tolerance_tip']='Differenza di concentrazione al di sotto della quale EPANET tratta due porzioni d\'acqua adiacenti come una sola. Vuoto usa il valore predefinito di EPANET, 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Concentrazione di {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Concentrazione media di {chemical}';
$ec_lang['lpn_quality_initial']='Qualità iniziale';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Quantità di sostanza chimica in questo nodo quando la simulazione inizia. Un serbatoio mantiene questo valore per l\'intera simulazione, ed è così che di solito si indica il residuo in uscita da un impianto di trattamento. Vuoto significa 0.';
$ec_lang['lpn_result_concentration']='Concentrazione';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Quantità di sostanza chimica che resta in questo punto dopo il trasporto e la reazione. Le unità sono quelle inserite con il nome della sostanza chimica in Impostazioni, Calcolo, Qualità dell\'acqua.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Tipo di sorgente';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Che tipo di dose questo nodo applica all\'acqua che vi passa. Concentrazione tratta l\'acqua che entra nella rete qui come se arrivasse al valore Qualità della sorgente. Sorgente di massa aggiunge una massa di sostanza chimica ogni minuto, qualunque sia la portata. Sorgente a punto fisso porta la concentrazione in uscita da questo nodo al valore Qualità della sorgente e non oltre. Sorgente proporzionale alla portata aggiunge il valore Qualità della sorgente a qualunque cosa sia già presente nell\'acqua.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Nessuno';
$ec_lang['lpn_source_type_concen']='Concentrazione';
$ec_lang['lpn_source_type_mass']='Sorgente di massa';
$ec_lang['lpn_source_type_setpoint']='Sorgente a punto fisso';
$ec_lang['lpn_source_type_flowpaced']='Sorgente proporzionale alla portata';
$ec_lang['lpn_source_quality']='Qualità della sorgente';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Intensità della dose. Per ogni tipo tranne la sorgente di massa questa è una concentrazione, nelle unità indicate accanto alla sostanza chimica in Impostazioni, Calcolo, Qualità dell\'acqua; per una sorgente di massa è una portata di massa al minuto. Vuoto significa nessuna sorgente di sostanza chimica, funzionalmente equivalente a 0.';
$ec_lang['lpn_source_pattern']='Modello della sorgente';
$ec_lang['lpn_source_pattern_tip']='Un modello temporale che scala la dose nel corso del calcolo, per una sorgente che non è costante. Nessun modello significa che la dose è la stessa a ogni istante.';
$ec_lang['lpn_mixing_model']='Modello di miscelazione';
$ec_lang['lpn_mixing_model_tip']='Modello di come l\'acqua già presente in questa vasca si mescola con l\'acqua in ingresso. La miscelazione completa mescola istantaneamente tutta l\'acqua in ingresso con l\'intero volume della vasca. La miscelazione a due scomparti riempie prima una zona di ingresso e passa il troppopieno alla zona principale. Il flusso a pistone FIFO scarica l\'acqua nell\'ordine in cui è arrivata. Il flusso a pistone LIFO la impila, quindi l\'ultima acqua entrata è la prima a uscire. La scelta influisce sull\'età dell\'acqua e sul residuo, non sulla pressione né sulla portata.';
$ec_lang['lpn_mixing_mixed']='Miscelazione completa';
$ec_lang['lpn_mixing_2comp']='Miscelazione a due scomparti';
$ec_lang['lpn_mixing_fifo']='Flusso a pistone FIFO';
$ec_lang['lpn_mixing_lifo']='Flusso a pistone LIFO';
$ec_lang['lpn_mixing_fraction']='Frazione di miscelazione';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='La quota del volume della vasca occupata dalla zona di ingresso, tra 0 e 1. Solo la miscelazione a due scomparti la usa. Lasciala vuota e l\'intera vasca è la zona di ingresso, che è ciò che EPANET presume.';
$ec_lang['lpn_reaction_bulk']='Coefficiente di reazione nella massa';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Reazione nel corpo dell\'acqua (vedi la guida di EPANET), usata per ogni tubazione e ogni vasca priva di coefficiente individuale. Un numero negativo fa decadere la sostanza chimica e uno positivo la fa aumentare. Vuoto significa nessuna reazione nella massa.';
$ec_lang['lpn_reaction_wall']='Coefficiente di reazione alla parete';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Reazione alla parete della tubazione, usata per ogni tubazione che non ne porta uno proprio. Un numero negativo fa decadere la sostanza chimica. La reazione è del primo ordine a meno che un file EPANET importato non indichi un altro ordine, quindi il coefficiente è una lunghezza al giorno, scritta nell\'unità di lunghezza del progetto. Una casella vuota significa nessuna reazione alla parete.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Questa tubazione da sola. Lasciala vuota e la tubazione usa il coefficiente impostato per l\'intera rete in Impostazioni, Qualità dell\'acqua.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Reazione nell\'acqua contenuta in questa vasca, come velocità in 1/giorno. Un numero negativo fa decadere la sostanza chimica e uno positivo la fa aumentare. L\'acqua sosta in una vasca molto più a lungo che in qualsiasi tubazione, quindi è spesso qui che si perde un residuo. Vuoto significa usare il coefficiente di reazione nella massa impostato per l\'intera rete in Impostazioni, Calcolo, Qualità dell\'acqua.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Reazione nella massa';
$ec_lang['lpn_reaction_wall_short']='Reazione alla parete';
$ec_lang['lpn_reaction_tank_short']='Reazione';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/giorno';
$ec_lang['lpn_reaction_day']='giorno';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Ordine di reazione nella massa';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='L\'esponente a cui è elevata la concentrazione per la reazione nella massa dell\'acqua. È ammesso qualsiasi numero reale. 1 è il valore predefinito ed è usato per la maggior parte dei modelli di decadimento del cloro. 0 rende la velocità indipendente dalla quantità di sostanza chimica presente.';
$ec_lang['lpn_reaction_order_tank']='Ordine di reazione nel serbatoio';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='L\'esponente a cui è elevata la concentrazione per la reazione nell\'acqua contenuta in un serbatoio, separato dall\'ordine di reazione nella massa in modo che un serbatoio possa reagire con un ordine diverso da quello delle tubazioni. È ammesso qualsiasi numero reale, e 1 è il valore predefinito. EPANET lo indica come ORDER TANK in un file e non offre alcuna casella per esso nella propria interfaccia.';
$ec_lang['lpn_reaction_order_wall']='Ordine di reazione alla parete';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 significa che la reazione alla parete avviene secondo il coefficiente o i coefficienti indicati. 0 significa che non avviene. È un interruttore acceso/spento. Il valore predefinito è 1.';
$ec_lang['lpn_reaction_order_zero']='0, ordine zero';
$ec_lang['lpn_reaction_order_first']='1, primo ordine';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Potenziale limitante';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Una concentrazione verso cui tende la sostanza chimica invece di decadere fino ad annullarsi o crescere senza fine. La reazione rallenta man mano che l\'acqua si avvicina a questo valore e si ferma lì. Usa unità coerenti. Nessun limite se lasciato vuoto.';
$ec_lang['lpn_reaction_rough_corr']='Correlazione con la scabrezza';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Fattore che correla il coefficiente di reazione alla parete con la scabrezza di ciascuna tubazione, così una tubazione più scabra reagisce più rapidamente. Quando è impostato, un coefficiente di parete viene calcolato per ogni tubazione dalla sua scabrezza, e il coefficiente di parete unico sopra non viene usato. Non usato se vuoto.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Questa pagina non offre un coefficiente di reazione proprio. Non esiste una prova standard per ricavarne uno, e i valori pubblicati sul campo per lo stesso tipo di acqua differiscono di un fattore dieci, quindi un numero fornito qui verrebbe letto come una raccomandazione. Inserisci un valore che hai misurato o uno che puoi citare, oppure lascia le caselle vuote per una sostanza chimica che non reagisce.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Energia';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Rapporti';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Calcolo';
$ec_lang['lpn_energy_title']='Pompe: rapporto sull\'energia';
$ec_lang['lpn_energy_menu']='Energia delle pompe';
$ec_lang['lpn_energy_efficiency']='Efficienza della pompa (percento)';
$ec_lang['lpn_energy_efficiency_tip']='L\'efficienza dalla rete elettrica all\'acqua usata per ogni pompa priva di curva di efficienza. EPANET usa il 75 percento quando non è indicato alcun valore.';
$ec_lang['lpn_energy_price']='Prezzo dell\'energia';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Costo di un chilowattora. Si applica a ogni pompa priva di un prezzo individuale. Vuoto significa 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Costo di un chilowattora a questa pompa. Vuoto significa usare il prezzo impostato per l\'intera rete in Impostazioni, Energia.';
$ec_lang['lpn_energy_price_pattern']='Modello di prezzo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Un modello che moltiplica il prezzo a ogni passo del modello, che è come si indica una tariffa fuori picco. Lascialo vuoto per un prezzo costante per tutto il calcolo.';
$ec_lang['lpn_energy_demand_charge']='Costo di picco della domanda';
$ec_lang['lpn_energy_demand_charge_tip']='Per kW, per il picco di carico richiesto dalle pompe';
$ec_lang['lpn_energy_currency']='Valuta';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Testo stampato accanto a ogni valore di costo. È solo un\'etichetta; usa un\'unica valuta per tutto.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Questa pagina non offre un prezzo proprio. Quanto costa l\'energia dipende dall\'ente gestore, dal paese, dall\'ora e dall\'anno, quindi un numero fornito qui verrebbe letto come una raccomandazione. Inserisci il prezzo della tua tariffa.';
$ec_lang['lpn_energy_needs_run']='L\'energia delle pompe è potenza integrata nel tempo, quindi richiede un calcolo esteso nel tempo: il motore EPANET e una durata totale del calcolo. Imposta una Durata totale del calcolo in Impostazioni, Calcolo, Tempo, premi il pulsante Calcola, poi apri Acqua, Rapporti, Energia delle pompe.';
$ec_lang['lpn_energy_no_pumps']='Questa rete non ha pompe, quindi non c\'è nulla che assorba potenza.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Scenari: confronto';
$ec_lang['lpn_scncmp_menu_tip']='Tabella degli scenari con il numero di valori personalizzati, la pressione più bassa e la velocità più alta di ciascuno, e una tabella dei risultati per elemento che si può copiare in un foglio di calcolo';
$ec_lang['lpn_scncmp_running']='Calcolo di ogni scenario in corso…';
$ec_lang['lpn_scncmp_empty']='Non è stato ancora disegnato nulla, quindi non c\'è nulla da calcolare.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Velocità più alta';
$ec_lang['lpn_scncmp_same']='Uguale in ogni scenario';
$ec_lang['lpn_scncmp_period_note']='Dove uno scenario ha una durata totale della simulazione, la sua pressione minima e la sua velocità massima sono gli estremi dell\'intera rete, all\'istante mostrato.';
$ec_lang['lpn_scncmp_current']='(attualmente aperto)';
$ec_lang['lpn_scncmp_note']='Ogni scenario viene calcolato da una copia del disegno. Nulla qui cambia il progetto, e lo scenario in cui stai lavorando resta come era.';
$ec_lang['lpn_energy_over']='Per un periodo esteso nel tempo di {time}';
$ec_lang['lpn_energy_col_pump']='Pompa';
$ec_lang['lpn_energy_col_running']='% del calcolo';
$ec_lang['lpn_energy_col_effic']='Rend.';
$ec_lang['lpn_energy_col_avg_kw']='kW medi';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='La potenza media usata quando questa pompa era in funzione. Non è mediata sui periodi di inattività, quindi una pompa rimasta ferma per gran parte del periodo esteso nel tempo indica comunque la potenza che ha usato mentre funzionava.';
$ec_lang['lpn_energy_col_peak_kw']='kW di picco';
$ec_lang['lpn_energy_col_cost']='Costo';
$ec_lang['lpn_energy_total_kwh']='Energia usata';
$ec_lang['lpn_energy_total_energy_cost']='Costo dell\'energia';
$ec_lang['lpn_energy_peak_kw']='Utilizzo di potenza di picco';
$ec_lang['lpn_energy_total_demand_charge']='Costo del picco della domanda';
$ec_lang['lpn_energy_total_cost']='Costo totale';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Variazioni di stato';
$ec_lang['lpn_reports_status_tip']='Tabella cronologica delle variazioni di stato lette dai passi temporali EPANET dell\'ultima simulazione estesa nel tempo: pompe e valvole che si aprono o si chiudono, vasche che si riempiono, si svuotano, raggiungono il massimo livello o restano a secco, e passi che non sono convergiti completamente.';
$ec_lang['lpn_status_title']='Stato: variazioni';
$ec_lang['lpn_status_needs_run']='Il rapporto di stato elenca ciò che è cambiato durante una simulazione estesa nel tempo. Imposta una Durata totale della simulazione in Impostazioni, Calcolo, Tempo, premi Calcola, poi apri Acqua, Rapporti, Variazioni di stato.';
$ec_lang['lpn_status_empty']='Nulla ha cambiato stato durante questo calcolo.';
$ec_lang['lpn_status_col_event']='Evento';
$ec_lang['lpn_status_opened']='{type} {id} ora aperta';
$ec_lang['lpn_status_closed']='{type} {id} ora chiusa';
$ec_lang['lpn_status_filling']='{type} {id} ora si sta riempiendo';
$ec_lang['lpn_status_emptying']='{type} {id} ora si sta svuotando';
$ec_lang['lpn_status_full']='{type} {id} ora è piena';
$ec_lang['lpn_status_dry']='{type} {id} ora è vuota';
$ec_lang['lpn_status_no_converge']='La soluzione idraulica a questo passo non è convergita completamente; i numeri mostrati sono la sua ultima iterazione.';
$ec_lang['lpn_status_note']='Letto dallo stesso calcolo esteso nel tempo del riquadro Tabelle e del Rapporto completo. Viene elencato solo un cambiamento, non ogni passo.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Completo';
$ec_lang['lpn_reports_full_tip']='Tabella di tutti i nodi e collegamenti a ogni passo temporale di rapporto dell\'ultima simulazione';
$ec_lang['lpn_full_title']='Rapporto completo';
$ec_lang['lpn_full_needs_run']='Il rapporto completo elenca ogni nodo e ogni collegamento a ogni passo temporale di rapporto. Premi Calcola, poi apri Acqua, Rapporti, Completo.';
$ec_lang['lpn_full_note']='Una riga per nodo o collegamento per ogni passo temporale di rapporto, nelle unità mostrate nel pannello Tabelle. Una cella è vuota dove il nodo o il collegamento non ha quella grandezza. Scarica, copia o stampa include ogni passo temporale; la tabella qui sotto ne mostra uno alla volta.';
$ec_lang['lpn_full_step_label']='Passo temporale';
$ec_lang['lpn_full_download_csv']='Scarica CSV';
$ec_lang['lpn_full_print']='Stampa rapporto';
$ec_lang['lpn_full_col_time']='Tempo (hr)';
$ec_lang['lpn_full_col_type']='Tipo';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Concentrazione';
$ec_lang['lpn_quality_named_concentration_short']='Concentrazione di {chemical}';
$ec_lang['lpn_full_row_count']='Righe ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Taratura';
$ec_lang['lpn_reports_calib_tip']='Confronta i dati misurati sul campo da un file di taratura con l\'ultimo calcolo: statistiche, un grafico di correlazione e confronti tra medie.';
$ec_lang['lpn_calib_title']='Taratura: rapporto';
$ec_lang['lpn_calib_param']='Parametro';
$ec_lang['lpn_calib_param_tip']='La grandezza misurata dal file di taratura. Per ogni parametro viene tenuto un file.';
$ec_lang['lpn_calib_load']='Carica file di taratura…';
$ec_lang['lpn_calib_load_tip']='Un file di testo con un ID di ubicazione, un orario e un valore misurato su ogni riga. L\'orario è misurato dall\'inizio della simulazione, in ore decimali o ore:minuti. Un punto e virgola inizia un commento. Una riga con solo un orario e un valore appartiene all\'ubicazione che la precede.';
$ec_lang['lpn_calib_none']='Per questo parametro non è caricato alcun file di taratura.';
$ec_lang['lpn_calib_session']='Un file di taratura viene tenuto solo per questa sessione. Non viene salvato con il progetto né su questo dispositivo.';
$ec_lang['lpn_calib_file']='{file}: misure ({n}) in ubicazioni ({m}).';
$ec_lang['lpn_calib_units']='I valori del file sono letti nelle unità di questo progetto: {unit}.';
$ec_lang['lpn_calib_missing']='Indicati nel file ma non presenti in questa rete: {ids}.';
$ec_lang['lpn_calib_missing_count']='Misure saltate perché la loro ubicazione non è in questa rete: {n}.';
$ec_lang['lpn_calib_bad_lines']='Righe non leggibili, saltate: {lines}';
$ec_lang['lpn_calib_outside']='Misure fuori dagli orari riportati da questo calcolo, saltate: {n}.';
$ec_lang['lpn_calib_no_value']='Misure senza un valore calcolato al loro orario, saltate: {n}.';
$ec_lang['lpn_calib_single']='Questo è un calcolo a periodo singolo, quindi ogni misura è confrontata con il suo unico risultato, qualunque orario indichi il file.';
$ec_lang['lpn_calib_needs_run']='Non ci sono ancora risultati con cui confrontare. Il rapporto si compila una volta calcolata la rete.';
$ec_lang['lpn_calib_no_pairs']='Nessuna misura ha potuto essere confrontata, quindi non c\'è nulla da tracciare.';
$ec_lang['lpn_calib_tab_stats']='Statistiche';
$ec_lang['lpn_calib_tab_corr']='Grafico di correlazione';
$ec_lang['lpn_calib_tab_means']='Confronti tra medie';
$ec_lang['lpn_calib_col_location']='Ubicazione';
$ec_lang['lpn_calib_col_n']='N. oss.';
$ec_lang['lpn_calib_col_obs_mean']='Media osservata';
$ec_lang['lpn_calib_col_sim_mean']='Media calcolata';
$ec_lang['lpn_calib_col_mean_err']='Errore medio';
$ec_lang['lpn_calib_col_mean_err_tip']='La media delle differenze assolute tra ogni valore osservato e il valore calcolato allo stesso orario.';
$ec_lang['lpn_calib_col_rms_err']='Errore RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='Errore quadratico medio: la radice quadrata della media dei quadrati delle differenze tra valori osservati e calcolati.';
$ec_lang['lpn_calib_network']='Rete';
$ec_lang['lpn_calib_corr_means']='Correlazione tra le medie: {r}';
$ec_lang['lpn_calib_corr_none']='Correlazione tra le medie: servono almeno due ubicazioni le cui medie differiscano.';
$ec_lang['lpn_calib_axis_obs']='Osservato: {q}';
$ec_lang['lpn_calib_axis_sim']='Calcolato: {q}';
$ec_lang['lpn_calib_observed']='Osservato';
$ec_lang['lpn_calib_computed']='Calcolato';
$ec_lang['lpn_calib_point']='{id}, {time}: osservato {o}, calcolato {s}';
$ec_lang['lpn_calib_corr_note']='Ogni punto è una misura. Più i punti sono vicini alla linea diagonale, più i valori calcolati corrispondono a quelli osservati.';
$ec_lang['lpn_calib_ts_point']='Misurato in {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Gli anelli sono i valori misurati dal file di taratura.';
$ec_lang['lpn_energy_no_price']='Non è indicato alcun prezzo dell\'energia, quindi ogni costo qui è zero. Impostane uno in Impostazioni, Energia.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Questa rete indica un prezzo di zero, quindi ogni costo qui è zero. Cambialo in Impostazioni, Energia.';
$ec_lang['lpn_energy_curve_note']='Queste pompe fanno riferimento a una curva di efficienza senza punti: {ids}. Hanno funzionato all\'efficienza impostata per l\'intera rete.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Scarto';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Nodo e collegamento';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Intervallo uguale';
$ec_lang['lpn_color_mode_quantile']='Quantile (conteggio uguale)';
$ec_lang['lpn_color_mode_jenks']='Interruzioni naturali (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Deviazione standard';
$ec_lang['lpn_color_mode_pretty']='Arrotondato';
$ec_lang['lpn_color_mode_log']='Logaritmico';
$ec_lang['lpn_color_mode_manual']='Manuale';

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
$ec_lang['lpn_library_menu']='Librerie';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Modelli';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Un modello è un elenco di moltiplicatori che si ripete. Ognuno vale per un passo temporale del modello, quindi 24 numeri con un passo di un\'ora formano una giornata che si ripete. Una richiesta di 10 con un moltiplicatore di 1,5 è 15 in quel momento.';
$ec_lang['lpn_library_curves']='Curve';
$ec_lang['lpn_library_curves_tip']='Carico o efficienza della pompa in funzione della portata, perdita della valvola in funzione della portata, oppure volume della vasca in funzione della profondità';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Le curve sono associate a pompe e valvole. Per una curva del carico della pompa il calcolo usa una curva interpolata sui punti come mostrato; per ogni altro tipo collega i punti con segmenti diritti come mostrato.';
$ec_lang['lpn_library_curve_add']='Aggiungi una curva';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Tipo di curva';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Equazione';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='La curva interpolata sui punti, e la linea disegnata nel grafico sottostante. Viene ricalcolata dai punti ogni volta che è mostrata e non viene mai memorizzata, e i suoi numeri sono nelle unità che mostra la tabella qui sopra. Il risolutore integrato calcola con questa equazione; il motore EPANET legge i punti stessi.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Seleziona una o due colonne in un foglio di calcolo, copiale e incollale nella prima cella di destinazione. Le righe vengono aggiunte secondo necessità. Si possono incollare anche righe copiate direttamente da un file EPANET, incluso il nome della curva.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Rimuovi questo punto';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Copia i punti';
$ec_lang['lpn_library_curve_copy_tip']='Copia ogni punto come due colonne, pronte da incollare in un foglio di calcolo.';
$ec_lang['lpn_library_curve_copy_manual']='Copia questi punti';
$ec_lang['lpn_library_curve_used_by']='Elementi che usano questa curva';
$ec_lang['lpn_library_curve_unused']='Nessun elemento usa questa curva.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Questa curva è usata da elementi ({count}): {ids}. Assegna prima un\'altra curva a questi elementi, poi elimina questa.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Tipi di tubazione';
$ec_lang['lpn_library_pipetypes_tip']='Un tipo di tubazione è una definizione a cui più tubazioni possono fare riferimento per il proprio diametro, la scabrezza e i coefficienti di reazione. Modificare la definizione modifica ogni tubazione che la usa.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Ogni progetto ha una libreria di tipi di tubazione separata. Le proprietà possono essere lasciate vuote nella definizione di un tipo di tubazione; per esempio, un tipo di tubazione può specificare una scabrezza e nessun diametro. I tipi di tubazione sono assegnati alle tubazioni nelle proprietà della tubazione. Modificare qui una definizione cambia ogni tubazione che vi fa riferimento.';
$ec_lang['lpn_library_pipetype_add']='Aggiungi un tipo di tubazione';
$ec_lang['lpn_library_pipetype_blank_tip']='Le proprietà lasciate vuote nella definizione di un tipo di tubazione restano da inserire singolarmente per ogni tubazione.';
$ec_lang['lpn_library_pipetype_used_by']='Tubazioni che usano questo tipo';
$ec_lang['lpn_library_pipetype_unused']='Nessuna tubazione usa questo tipo di tubazione.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Questo tipo di tubazione è usato da tubazioni ({count}): {ids}. Scollegalo da esse prima di eliminarlo.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Tipo di tubazione';
$ec_lang['lpn_field_pipetype_tip']='Il tipo di tubazione nella libreria del progetto che questa tubazione usa. Le proprietà incluse nel tipo di tubazione non sono modificabili qui. Scollega il tipo di tubazione per abilitarne qui la modifica.';
$ec_lang['lpn_pipetype_none']='Nessun tipo di tubazione scelto';
$ec_lang['lpn_pipetype_detach']='Scollega dal tipo di tubazione';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Copia nella tubazione stessa i valori che la tubazione legge dal proprio tipo e smette di usare il tipo. I valori della tubazione non cambiano ora, e da questo momento questi valori si modificano qui.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Raccordi';
$ec_lang['lpn_library_fittings_tip']='Raccordi con coefficienti di perdita minore (localizzata) raggruppati in elenchi';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Ogni progetto ha una libreria di raccordi separata. Un elenco di raccordi contiene raccordi con una quantità per ciascuno, e si somma in un unico coefficiente di perdita minore (localizzata). Sia le tubazioni sia i tipi di tubazione possono fare riferimento a un elenco.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='I raccordi offerti qui sono i tredici della Tabella 3.3 del manuale utente di EPANET 2.2. Sceglierne uno copia il suo coefficiente nella riga, dove può essere modificato. Un coefficiente dipende dalla dimensione e dal modello del raccordo, quindi considera la tabella un punto di partenza e non valori definitivi.';
$ec_lang['lpn_library_fittings_add']='Aggiungi un elenco di raccordi';
$ec_lang['lpn_library_fittings_used_by']='Tubazioni che usano questo elenco di raccordi';
$ec_lang['lpn_library_fittings_unused']='Nessuna tubazione usa questo elenco di raccordi.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Questo elenco di raccordi è usato da tubazioni ({count}): {ids}. Scollegalo da esse prima di eliminarlo.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Librerie…';
$ec_lang['lpn_library_import_tip']='Scegli un altro file di progetto e copia intere librerie da esso in questo progetto. Tutto ciò il cui nome è già usato qui viene saltato ed elencato, così nulla di ciò che hai già viene modificato.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Scegli che cosa copiare da {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Ogni libreria che selezioni viene copiata per intero. Elimina in seguito ciò che non vuoi, allo stesso modo in cui elimini qualsiasi altra voce.';
$ec_lang['lpn_library_import_go']='Importa';
$ec_lang['lpn_library_import_no_libraries']='Quel file di progetto non ha librerie da copiare.';
$ec_lang['lpn_library_import_heading']='Importato da {file}';
$ec_lang['lpn_library_import_added']='Copiati: {names}';
$ec_lang['lpn_library_import_conflict']='Saltati, perché questo progetto ne ha già uno con lo stesso nome: {names}. Qui non è cambiato nulla. Rinominane uno dei due e importa di nuovo se vuoi entrambi.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Quel file di progetto non ne ha nessuno di questi da copiare.';
$ec_lang['lpn_library_import_curve_shape']='Queste curve sono state importate esattamente come scritte nel file, e una simulazione non può usarne una finché la sua prima colonna non cresce da ogni punto al successivo: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Questi tipi di tubazione fanno riferimento a un elenco di raccordi che questo progetto non ha: {names}. Importa la libreria dei raccordi dallo stesso file per risolvere questi riferimenti.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Attenzione: le unità non corrispondono. Verrà importato così com\'è. Non consigliato.';
$ec_lang['lpn_library_import_units_line']='{name}: questo progetto mostra {mine}, il file mostra {theirs}.';
$ec_lang['lpn_fitting_qty']='Quantità';
$ec_lang['lpn_fitting_name']='Raccordo';
$ec_lang['lpn_fitting_k']='Coefficiente';
$ec_lang['lpn_fitting_add']='Aggiungi un raccordo';
$ec_lang['lpn_fitting_remove']='Rimuovi';
$ec_lang['lpn_fitting_total']='Coefficiente totale di perdita minore (localizzata), k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Elenco di raccordi';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Un elenco di raccordi dalla libreria del progetto. Le sue quantità e i suoi coefficienti si sommano nel coefficiente di perdita minore di questa tubazione, e la casella del coefficiente diventa quindi di sola lettura. Non scegliere nessun elenco per inserire tu stesso il coefficiente.';
$ec_lang['lpn_fittings_none']='Nessun elenco di raccordi scelto';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Valvola a globo, completamente aperta';
$ec_lang['lpn_fitting_angle']='Valvola ad angolo, completamente aperta';
$ec_lang['lpn_fitting_swingcheck']='Valvola di ritegno a battente, completamente aperta';
$ec_lang['lpn_fitting_gate']='Valvola a saracinesca, completamente aperta';
$ec_lang['lpn_fitting_elbow_short']='Gomito a raggio corto';
$ec_lang['lpn_fitting_elbow_medium']='Gomito a raggio medio';
$ec_lang['lpn_fitting_elbow_long']='Gomito a raggio lungo';
$ec_lang['lpn_fitting_elbow_45']='Gomito a 45 gradi';
$ec_lang['lpn_fitting_return_bend']='Curva di ritorno chiusa';
$ec_lang['lpn_fitting_tee_run']='Raccordo a T standard, flusso in linea';
$ec_lang['lpn_fitting_tee_branch']='Raccordo a T standard, flusso in derivazione';
$ec_lang['lpn_fitting_entrance']='Imbocco a spigolo vivo';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Uscita';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Altro raccordo';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Il file EPANET esportato è numericamente equivalente a questo progetto. Ma non ha spazio per le seguenti cose:';
$ec_lang['lpn_inp_export_flat_types']='Tubazioni qui ({n}) fanno riferimento a tipi di tubazione ({t}). Nel file ciascuna di quelle tubazioni porta la propria copia dei numeri, quindi i risultati sono gli stessi. Ciò che il file non può contenere è il tipo di tubazione in sé, quindi il legame tra una definizione e ogni tubazione che la usa è registrato solo nel file di progetto.';
$ec_lang['lpn_inp_export_flat_coords']='Un file EPANET conserva una sola posizione per ogni nodo. Questo scenario ne colloca {n} altrove, e quelle sono le posizioni nel file. Ogni altro scenario conserva le proprie posizioni solo nel file di progetto.';
$ec_lang['lpn_inp_export_flat_fittings']='Un file EPANET non può contenere l\'elenco di gomiti, valvole e raccordi a T del tuo file di progetto. Il coefficiente di perdita minore delle tubazioni qui ({n}) è ottenuto sommando un elenco di raccordi. Il totale entra nel file esattamente com\'è, quindi nulla cambia nelle risposte.';
$ec_lang['lpn_library_controls']='Controlli';
$ec_lang['lpn_library_controls_tip']='Un controllo è una singola istruzione che apre o chiude un collegamento, o ne cambia l\'impostazione, in base al livello dell\'acqua di una vasca, alla pressione di un nodo o all\'ora.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Aggiungi un modello';
$ec_lang['lpn_library_pattern_values']='Moltiplicatori';
$ec_lang['lpn_library_pattern_values_tip']='I moltiplicatori, separati da spazi o virgole. Incolla una colonna da un foglio di calcolo, se ne hai una. L\'elenco si ripete per tutta la durata del calcolo, quindi non deve coprirla per intero.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Moltiplicatori: {n}, distanziati di {step}, che coprono {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Passo';
$ec_lang['lpn_library_pattern_none']='Nessun modello';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Predefinito';
$ec_lang['lpn_settings_default_pattern']='Modello di richiesta predefinito';
$ec_lang['lpn_settings_default_pattern_tip']='Ogni nodo senza un modello usa questo.';
$ec_lang['lpn_junction_pattern_unknown']='Nessun modello in questo progetto ha l\'ID {id}, quindi il nodo è rimasto com\'era.';
$ec_lang['lpn_settings_default_pattern_none']='Nessuno (costante)';
$ec_lang['lpn_demand_pattern_default']='(predefinito: {id})';
$ec_lang['lpn_demand_pattern_constant']='(costante)';
$ec_lang['lpn_library_pattern_default_mark']='(predefinito)';
$ec_lang['lpn_library_pattern_default_tip']='Il modello di richiesta predefinito. Si modifica in Impostazioni, Modello di richiesta predefinito.';
$ec_lang['lpn_library_pattern_default_deleted_to']='Il modello {id} era il modello di richiesta predefinito. I nodi senza modello ora usano il modello {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='Il modello {id} era il modello di richiesta predefinito. I nodi senza modello ora usano una richiesta costante.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Scenari che lo usavano anche come predefinito: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='Il modello {id} era il modello di richiesta predefinito in questi scenari: {list}.';
$ec_lang['lpn_library_control_add']='Aggiungi un controllo';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Una regola su una riga, con la sintassi di EPANET. Usa le unità di misura coerenti con il progetto. Le parole chiave devono essere in inglese. Esempi: LINK 12 CLOSED IF NODE 23 ABOVE 20 (Il link 12 verrà chiuso quando il livello nella vasca 23 supera 20 ft); LINK 12 OPEN IF NODE 130 BELOW 30 (Il link 12 verrà aperto se la pressione al nodo 130 scende sotto 30 psi); LINK PUMP02 1.5 AT TIME 16 (La velocità relativa della pompa PUMP02 viene impostata a 1,5 dopo 16 ore dall\'inizio della simulazione); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (Due regole: il link 12 viene chiuso ripetutamente alle 10 del mattino e aperto alle 20 per tutta la durata della simulazione)';
$ec_lang['lpn_library_control_ok']='✓ Compreso';
$ec_lang['lpn_library_control_bad']='⚠ Non compreso';
$ec_lang['lpn_library_control_missing']='⚠ Questa rete non ha nulla chiamato {id}';
$ec_lang['lpn_library_rules']='Regole';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Una regola apre o chiude un collegamento, o ne cambia l\'impostazione, quando un livello dell\'acqua, una pressione, una portata o l\'ora raggiunge un valore impostato. Una regola può verificare più di una condizione e può indicare l\'azione da eseguire quando la condizione è falsa.';
$ec_lang['lpn_library_rule_add']='Aggiungi una regola';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Una clausola per riga. Seguono le descrizioni con esempi in MAIUSCOLO. Riga 1: nome della regola, "RULE 1". Riga 2: una condizione, "IF TANK 2 LEVEL BELOW 17.1". Riga 3: un\'azione, "THEN PUMP 9 STATUS IS OPEN". Riga 4: una priorità, "PRIORITY 1". Aggiungi righe "AND" o "OR" per verificare più di una condizione, e righe "ELSE" per indicare l\'azione da eseguire quando la condizione è falsa. Una condizione può leggere LEVEL, HEAD, GRADE, PRESSURE o DEMAND su un nodo, FLOW, STATUS o SETTING su un collegamento, oppure TIME e CLOCKTIME su SYSTEM. Usa unità del progetto coerenti. Le parole chiave devono essere in inglese.';
$ec_lang['lpn_library_rule_ok']='✓ Questa regola è stata letta';
$ec_lang['lpn_library_rule_bad']='⚠ Non è stato possibile leggere questa regola';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Richiesta base';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='La portata prelevata da questo nodo al passo temporale mostrato: ogni richiesta base moltiplicata per il proprio modello, sommate insieme. È un risultato, non un dato di input.';
$ec_lang['lpn_field_demand_pattern']='Modello di richiesta';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Aggiungi categoria di richiesta';
$ec_lang['lpn_demand_remove']='Rimuovi questa richiesta';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Modello di carico';
$ec_lang['lpn_field_head_pattern_tip']='Modello del livello dell\'acqua di questo serbatoio nel corso della simulazione. Il carico sopra indicato viene moltiplicato per il modello.';
$ec_lang['lpn_field_pump_speed']='Velocità relativa';
$ec_lang['lpn_field_pump_speed_tip']='Relativa alla velocità di rotazione usata per generare la sua curva delle prestazioni pubblicata. Ignorata (non scalata) se è presente un modello di velocità.';
$ec_lang['lpn_field_speed_pattern']='Modello di velocità';
$ec_lang['lpn_field_speed_pattern_tip']='Ogni voce del modello indica la velocità relativa per quella parte della simulazione, invece di scalare un valore di base.';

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
$ec_lang['lpn_search_menu']='Cerca un luogo per nome…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='Il permesso viene richiesto al primo utilizzo, perché le ricerche sono inviate al servizio di nomi di luogo di OpenStreetMap.';
$ec_lang['lpn_search_bar']='Cerca per nome…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='La ricerca per nome di luogo invia le parole che digiti a nominatim.openstreetmap.org, il servizio gratuito di ricerca dei nomi di luogo della OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='Questo è un servizio diverso dalle immagini della mappa stradale dietro il tuo progetto. Le immagini dicono solo dove stai guardando. Una ricerca dice che cosa hai digitato. Il servizio di ricerca dei nomi di luogo riceverà le parole della tua ricerca e il tuo indirizzo IP. Non inviamo nient\'altro, e non conserviamo alcuna traccia delle tue ricerche.';
$ec_lang['lpn_search_consent_3']='Possiamo inviare le tue ricerche al servizio di ricerca dei nomi di luogo?';
$ec_lang['lpn_search_consent_4']='Se rispondi no, tutto il resto di questa pagina continua a funzionare esattamente come ora, compreso Vai a una latitudine e longitudine. Ricordiamo un sì in modo da non doverlo chiedere di nuovo. Un no non viene memorizzato affatto.';
$ec_lang['lpn_search_refused']='La ricerca per nome di luogo è disattivata, e non è stato inviato nulla. Il comando Vai a una latitudine e longitudine funziona ancora.';
$ec_lang['lpn_search_prompt']='Cerca un luogo per nome. Una città, una via, un punto di riferimento: per esempio Petaluma, California';
$ec_lang['lpn_search_empty']='Digita un nome di luogo da cercare.';
$ec_lang['lpn_search_working']='Ricerca in corso…';
$ec_lang['lpn_search_busy']='Una ricerca è già in corso. Attendi che termini.';
$ec_lang['lpn_search_choose']='Più di un luogo corrisponde. Quale?';
$ec_lang['lpn_search_nochoice']='Nessuna scelta effettuata, quindi la mappa non si è spostata.';
$ec_lang['lpn_search_badchoice']='Quello non è uno dei numeri nell\'elenco.';
$ec_lang['lpn_search_none']='Nessun risultato trovato per quel nome.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Il servizio di ricerca dei nomi di luogo ha limitato la frequenza delle richieste. Attendi un minuto e riprova.';
$ec_lang['lpn_search_http']='Il servizio di ricerca dei nomi di luogo ha risposto con un errore.';
$ec_lang['lpn_search_timeout']='Il servizio di ricerca dei nomi di luogo non ha risposto in tempo. Tutto il resto di questa pagina funziona senza di esso.';
$ec_lang['lpn_search_unreadable']='Il servizio di ricerca dei nomi di luogo ha restituito una risposta che questa pagina non è riuscita a leggere.';
$ec_lang['lpn_search_offline']='Non siamo riusciti a raggiungere il servizio di ricerca dei nomi di luogo. Potresti essere offline. Tutto il resto di questa pagina funziona senza di esso, compreso Vai a una latitudine e longitudine.';
$ec_lang['lpn_search_toofast']='Il servizio di ricerca dei nomi di luogo consente una ricerca al secondo. Riprova tra un momento.';
$ec_lang['lpn_search_nofetch']='Questo browser non può raggiungere il servizio di ricerca dei nomi di luogo.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox assembla questi dati da molti insiemi di dati altimetrici pubblici, quindi la loro accuratezza dipende dalla località. Dove esiste un rilievo lidar nazionale, come USGS 3DEP in gran parte degli Stati Uniti e i suoi equivalenti altrove, può essere migliore di 1 m in orizzontale e di alcuni decimi di metro in verticale. Dove esistono solo dati globali, è di circa 30 m in orizzontale e di diversi metri in verticale. Mapbox non indica quale fonte si applichi. Trattali come una mappa a curve di livello, non come un rilievo, e verifica ogni valore da cui dipende il progetto.';
$ec_lang['lpn_terrain_consent_1']='Compilare le quote invia la posizione di ogni nodo che ne ha bisogno – la sua latitudine e longitudine – a api.mapbox.com, per cercare l\'altezza del terreno in quel punto.';
$ec_lang['lpn_terrain_consent_2']='Questa è una questione diversa dalle immagini della mappa dietro il tuo progetto. Le immagini dicono solo dove stai guardando. Queste posizioni sono la tua rete stessa. Mapbox riceverà quelle coordinate e il tuo indirizzo IP. Non inviamo nient\'altro: nessun nome, nessuna tubazione, nessun progetto. Non ne conserviamo alcuna traccia, e su questo dispositivo non viene memorizzato nulla tranne la tua risposta a questa domanda.';
$ec_lang['lpn_terrain_consent_3']='Possiamo inviare le posizioni dei tuoi nodi a Mapbox?';
$ec_lang['lpn_terrain_consent_4']='Se rispondi no, tutto il resto di questa pagina continua a funzionare esattamente come ora, e puoi digitare tu stesso le quote come prima. Ricordiamo un sì in modo da non doverlo chiedere di nuovo. Un no non viene memorizzato affatto.';
$ec_lang['lpn_terrain_refused']='Le quote non sono state compilate, e non è stato inviato nulla. Puoi digitarle tu come prima.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Compilare la quota di {n} nodo/i dal DEM Mapbox?';
$ec_lang['lpn_terrain_confirm_default_1']='Ogni nodo ha già una quota, e {n} di essi sono ancora a {v}, che è la quota con cui parte un nuovo nodo, e non una che hai digitato.';
$ec_lang['lpn_terrain_confirm_default_2']='Sostituire la quota di quei nodi ({n}) con i valori del DEM Mapbox?';
$ec_lang['lpn_terrain_keep']='{k} nodo/i hanno già una quota e non verranno toccati.';
$ec_lang['lpn_terrain_undo']='Un solo Annulla (Ctrl-Z) li riporta tutti indietro.';
$ec_lang['lpn_terrain_requests']='{n} richiesta/e a api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Le quote sono già in fase di compilazione. Attendi il completamento.';
$ec_lang['lpn_terrain_offmap']='Queste posizioni dei nodi non sono sulla mappa del terreno, quindi non è stato inviato nulla.';
$ec_lang['lpn_terrain_too_wide']='Questi nodi coprono una porzione troppo ampia della Terra per essere letti in un\'unica operazione ({n} richieste di tessere). Non è stato inviato nulla.';
$ec_lang['lpn_terrain_cancelled']='Non è stato cambiato nulla e non è stato inviato nulla.';
$ec_lang['lpn_terrain_nofetch']='Questo browser non può raggiungere il servizio del terreno.';
$ec_lang['lpn_terrain_working']='Lettura della superficie del terreno…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Il servizio del terreno ha rifiutato la richiesta ({status}), quindi nessuna quota è stata modificata. Il token Mapbox usato da questo sito potrebbe non consentire l\'indirizzo web su cui ti trovi.';
$ec_lang['lpn_terrain_failed']='Non siamo riusciti a raggiungere il servizio del terreno, quindi nessuna quota è stata cambiata. Potresti essere offline. Tutto il resto di questa pagina funziona senza di esso.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Il servizio del terreno ha limitato la frequenza delle richieste (429), quindi nessuna quota è stata modificata. Riprova tra un minuto.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Il servizio del terreno ha risposto con un errore ({status}), quindi nessuna quota è stata modificata. Non c\'è nulla che non va nella tua rete.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Nessuno di quei nodi ha una posizione sulla Terra, quindi non è stato inviato nulla e nessuna quota è stata modificata. Leggere la superficie del terreno richiede un progetto in latitudine e longitudine, oppure uno su una proiezione che questa pagina può collocare.';
$ec_lang['lpn_terrain_done']='{n} quota/e compilata/e.';
$ec_lang['lpn_terrain_missed']='{m} non sono state lette e restano vuote.';
$ec_lang['lpn_terrain_partial']='{f} tessera/e del terreno non ha/hanno risposto.';
$ec_lang['lpn_terrain_will_ids']='Questi nodi riceveranno una quota: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Quei nodi sono: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Questi nodi hanno ricevuto una quota: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Questi nodi sono ancora senza quota: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, e altri {n}';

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
$ec_lang['lpn_analyze_menu']='Analizza';
$ec_lang['lpn_analyze_menu_tip']='Analisi che eseguono la rete su una copia: portata antincendio a ogni nodo, la perdita di ogni tubazione, pompa e valvola, e le richieste scalate in più o in meno.';
$ec_lang['lpn_ff_menu']='Analisi della portata antincendio…';
$ec_lang['lpn_ff_menu_tip']='Verifica la portata antincendio di ciascun nodo selezionato e controlla l\'effetto sul resto del sistema';
$ec_lang['lpn_ff_title']='Portata antincendio: analisi';
$ec_lang['lpn_ff_intro']='Ogni nodo, a turno, preleva una portata antincendio in aggiunta alla propria richiesta. La simulazione usa una copia della rete al passo temporale mostrato sullo schermo, quindi nulla nel progetto viene modificato.\n\nQuando il progetto ha una simulazione a periodo esteso, Passo di rapporto verificato seleziona la condizione: il passo temporale sullo schermo, un passo di rapporto scelto, il passo di rapporto con la pressione minima tra i nodi verificati, oppure ogni passo di rapporto. L\'ultima opzione esegue la scansione a ogni passo di rapporto con i livelli delle vasche, i modelli di richiesta e gli stati dei collegamenti di quel passo, e mostra ogni nodo al proprio passo peggiore, il passo con la portata disponibile più bassa, nella colonna Passo di portata minima.\n\nLa portata antincendio viene normalmente verificata alla richiesta del giorno di massimo consumo, quindi imposta prima la rete su quella condizione.\n\nOgni nodo verificato richiede circa 16 soluzioni dell\'intera rete, quindi un sistema grande richiede minuti: scegli i nodi prima di eseguire, e interrompi in qualsiasi momento per conservare i risultati parziali.';
$ec_lang['lpn_ff_scope']='Nodi da verificare';
$ec_lang['lpn_ff_all']='Tutti i nodi';
$ec_lang['lpn_ff_selected']='Nodi selezionati';
$ec_lang['lpn_ff_no_junctions']='Questo progetto non ha ancora nodi, quindi non c\'è nulla da verificare.';
$ec_lang['lpn_ff_no_selection']='Nessun nodo è selezionato. Seleziona dei nodi oppure scegli Tutti.';
$ec_lang['lpn_ff_skipped']='{n} elementi selezionati non sono nodi, quindi non sono stati verificati.';
$ec_lang['lpn_ff_required']='Portata antincendio richiesta';
$ec_lang['lpn_ff_required_tip']='La portata richiesta a un idrante dal codice antincendio o dall\'autorità antincendio applicabile. Ogni nodo è verificato rispetto a questo valore, a meno che per quel nodo non sia inserita una portata antincendio richiesta.';
$ec_lang['lpn_ff_required_own']='I nodi con una portata antincendio richiesta individuale sono invece verificati rispetto a quel valore. Numero di nodi: {n}.';
$ec_lang['lpn_ff_required_node_tip']='La portata antincendio richiesta in questo nodo per l\'uso del suolo che serve, secondo il codice antincendio o l\'autorità antincendio applicabile. Lascia vuoto per verificare il nodo rispetto al valore nel riquadro Portata antincendio: analisi.';
$ec_lang['lpn_ff_residual']='Pressione residua da mantenere';
$ec_lang['lpn_ff_residual_tip']='La pressione che il nodo deve ancora mantenere mentre eroga la portata antincendio. AWWA M31 e NFPA 291 usano 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Verifica di progetto (effetto sul sistema)';
$ec_lang['lpn_ff_design_tip']='Una domanda distinta dal fatto che il nodo possa erogare la portata: con quella portata prelevata lì, un altro nodo scende sotto la propria pressione minima o una tubazione supera il proprio limite di velocità? Questa verifica non richiede alcun calcolo aggiuntivo.';
$ec_lang['lpn_ff_design_off']='Nessuna';
$ec_lang['lpn_ff_design_all']='Tutti';
$ec_lang['lpn_ff_design_selected']='Selezionati';
$ec_lang['lpn_ff_design_no_selection']='L\'ambito della verifica di progetto è impostato su Selezionati, ma nessun elemento è selezionato. Seleziona degli elementi sulla mappa oppure scegli Tutti.';
$ec_lang['lpn_ff_minpressure']='Pressione minima di sistema consentita';
$ec_lang['lpn_ff_minpressure_tip']='Un nodo che scende sotto questo valore mentre un altro sta prelevando la propria portata antincendio è segnalato come un problema di progetto.';
$ec_lang['lpn_ff_maxvelocity']='Velocità massima consentita';
$ec_lang['lpn_ff_maxvelocity_tip']='Una tubazione che supera questo valore mentre viene prelevata una portata antincendio è segnalata come un problema di progetto.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='La pressione è modellata nel nodo stesso, il metodo consueto. L\'idrante, la sua diramazione e il suo ugello non sono modellati, e la pressione all\'ugello è inferiore a quella al nodo.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Viene usato il risolutore integrato.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Viene usato il motore EPANET.';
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
$ec_lang['lpn_ff_run_title']='Calcolo della portata antincendio';
$ec_lang['lpn_ff_calculate']='Calcola';
$ec_lang['lpn_ff_stop']='Ferma';
$ec_lang['lpn_ff_working']='In corso: {done} di {total} nodi.';
$ec_lang['lpn_ff_stopped']='Fermato dopo {done} di {total} nodi. I risultati qui sotto sono quelli già completati.';
$ec_lang['lpn_ff_cost']='Questo calcolo ha risolto l\'intera rete {solves} volte.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Il disegno è cambiato, quindi i risultati della portata antincendio sono stati cancellati. Calcola di nuovo.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Cancella gli anelli';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} nodi hanno superato tutte le verifiche. {fire} nodi non hanno superato la portata antincendio. {design} nodi hanno influenzato il resto del sistema.';
$ec_lang['lpn_ff_summary_error']='Nodi che non hanno potuto essere risolti ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Ogni nodo verificato';
$ec_lang['lpn_ff_col_junction']='Nodo';
$ec_lang['lpn_ff_col_static']='Pressione statica';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='La pressione a questo nodo prima che venga prelevata qualunque portata antincendio, con le richieste ordinarie del sistema ancora attive. Non viene chiuso nulla per misurarla, quindi questa non è una pressione a portata zero per il sistema; è la stessa pressione che la mappa mostra a questo nodo. AWWA M31 e NFPA 291 chiamano entrambi questa lettura la pressione statica, ed è da lì che parte una prova di portata antincendio.';
$ec_lang['lpn_ff_col_available']='Portata disponibile';
$ec_lang['lpn_ff_col_required']='Portata richiesta';
$ec_lang['lpn_ff_col_residual']='Residua mantenuta';
$ec_lang['lpn_ff_col_atrequired']='Pressione alla portata richiesta';
$ec_lang['lpn_ff_col_affected']='Effetto peggiore';
$ec_lang['lpn_ff_col_limit']='Limite di progetto';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Non verificato';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Pressione statica insufficiente, quindi non verificato';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Modi di insuccesso';
$ec_lang['lpn_ff_mode_fire']='Antincendio';
$ec_lang['lpn_ff_mode_design']='Progetto';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Nessuno';
$ec_lang['lpn_ff_col_solves']='Calcoli';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Pressione e velocità';
$ec_lang['lpn_ff_atleast']='più di {flow}';
$ec_lang['lpn_ff_more']='e altri {n} interessati';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='Nodi non mostrati: {n}.';
$ec_lang['lpn_ff_rows_more_links']='Collegamenti non mostrati: {n}.';
$ec_lang['lpn_ff_design_none']='Con la portata antincendio di ciascun nodo verificato prelevata a turno, nulla nell\'ambito della verifica di progetto ha superato i propri limiti.';
$ec_lang['lpn_ff_design_off_note']='L\'effetto sul resto del sistema non è stato verificato in questo calcolo.';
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
$ec_lang['lpn_ff_iso']='L\'Insurance Services Office (ISO) riconosce a un singolo idrante al massimo {flow}. Questo limite non è applicato qui, perché un nodo può rappresentare più di un idrante.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Già sotto la pressione residua prima ancora di prelevare qualsiasi portata antincendio';
$ec_lang['lpn_ff_err_converge']='La rete non è convergente.';
$ec_lang['lpn_ff_err_solve']='Il risolutore ha segnalato un errore e non ha dato risposta.';
$ec_lang['lpn_ff_err_not_junction']='Non è un nodo';
$ec_lang['lpn_ff_err_unknown']='Nessun risultato. Codice di errore: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Analisi di criticità…';
$ec_lang['lpn_crit_menu_tip']='Rimuovi a turno ogni tubazione, pompa e valvola dalla rete e riporta l\'effetto sul sistema.';
$ec_lang['lpn_crit_title']='Criticità: analisi';
$ec_lang['lpn_crit_intro']='Ogni elemento viene tolto a turno dalla rete, e la rete viene risolta al passo temporale mostrato sullo schermo nello scenario attivo. Nulla nel progetto viene cambiato; l\'intero calcolo è eseguito su una copia.\n\nQuando il progetto ha una simulazione a periodo esteso, Passo di rapporto verificato può essere impostato su L\'intera simulazione. Ogni interruzione viene allora simulata sull\'intera durata, e la tabella riporta la pressione minima e il passo di rapporto in cui si verifica, le ore in cui un nodo resta sotto la pressione minima consentita, il passo di rapporto in cui una vasca si svuota per la prima volta e la massima richiesta non servita nel corso della simulazione. Le pressioni minime sono lette solo prima che una vasca si svuoti.';
$ec_lang['lpn_crit_scope']='Collegamenti da rompere';
$ec_lang['lpn_crit_scope_tip']='Tutte le tubazioni, pompe e valvole, oppure solo quelle selezionate sulla mappa. Scegli l\'insieme prima di calcolare.';
$ec_lang['lpn_crit_scope_all']='Tutti i collegamenti';
$ec_lang['lpn_crit_scope_selected']='Collegamenti selezionati';
$ec_lang['lpn_crit_minpressure']='Pressione minima consentita';
$ec_lang['lpn_crit_minpressure_tip']='È lo stesso numero della casella Pressione minima di sistema consentita della Portata antincendio: analisi. Cambiarlo qui lo cambia anche lì.';
$ec_lang['lpn_crit_col_asset']='Elemento';
$ec_lang['lpn_crit_col_unserved']='Richiesta non servita';
$ec_lang['lpn_crit_col_cutoff']='Nodi isolati';
$ec_lang['lpn_crit_col_below']='Nodi sotto il minimo';
$ec_lang['lpn_crit_summary']='Elementi che lasciano richiesta non servita, un nodo senza alimentazione o un nodo sotto {pressure} ({n} su {total}).';
$ec_lang['lpn_crit_baseline_below']='Nodi già sotto quel valore senza alcuna rottura: {n}. Non sono conteggiati.';
$ec_lang['lpn_crit_working']='In corso: {done} elementi su {total}.';
$ec_lang['lpn_crit_stopped']='Fermato dopo {done} elementi su {total}. I risultati qui sotto sono quelli già completati.';
$ec_lang['lpn_crit_no_selection']='Nessun collegamento è selezionato. Seleziona dei collegamenti oppure scegli Tutti i collegamenti.';
$ec_lang['lpn_crit_no_links']='Questo progetto non ha ancora collegamenti, quindi non c\'è nulla da rompere.';
$ec_lang['lpn_crit_busy']='Un\'altra analisi è in corso. Fermala, oppure attendi che finisca.';
$ec_lang['lpn_crit_skipped']='{n} elementi selezionati non sono collegamenti, quindi non sono stati rotti.';
$ec_lang['lpn_crit_stale']='Il disegno è cambiato, quindi i risultati dell\'analisi di criticità sono stati cancellati. Calcola di nuovo.';
$ec_lang['lpn_crit_skipdead']='Salta i rami terminali';
$ec_lang['lpn_crit_skipdead_tip']='Un collegamento terminale è uno la cui rimozione isola dei nodi raggiungibili solo attraverso di esso, senza serbatoio o vasca oltre. La sua perdita è tutto ciò che sta oltre, quindi non viene risolto. Il riepilogo dice quanti sono stati saltati.';
$ec_lang['lpn_crit_skipped_dead']='Collegamenti terminali saltati: {n}. Ognuno isola tutto ciò che sta oltre.';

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
$ec_lang['lpn_ds_menu']='Scala della richiesta…';
$ec_lang['lpn_ds_menu_tip']='Moltiplica le richieste su una copia della rete e mostra le pressioni e le velocità, oppure trova la massima scala della richiesta che il sistema può sostenere.';
$ec_lang['lpn_ds_title']='Scala della richiesta';
$ec_lang['lpn_ds_intro']='Premi il pulsante Calcola per moltiplicare le richieste nei nodi scelti per la scala della richiesta e vedere le pressioni e le velocità.\n\nPremi il pulsante Trova per trovare la massima scala della richiesta, con approssimazione a {step}, alla quale tutti questi nodi mantengono almeno la pressione minima consentita; la ricerca va da 0 a {max}.\n\nEntrambi lavorano su una copia della rete, risolta al passo temporale mostrato sullo schermo nello scenario attivo, quindi nulla nel progetto viene modificato. Per impostazione predefinita viene scalato solo il passo temporale mostrato sullo schermo, e livelli e stati sono presi da esso. Quando il progetto ha una simulazione a periodo esteso, imposta Passo di rapporto verificato su L\'intera simulazione per scalare le richieste sull\'intera durata: ogni passo di rapporto viene valutato, una vasca che si svuota fa fallire la scala, e la risposta indica il passo di rapporto limitante.';
$ec_lang['lpn_ds_scope']='Nodi da scalare';
$ec_lang['lpn_ds_head_scale']='Scala le richieste';
$ec_lang['lpn_ds_multiplier']='Scala della richiesta';
$ec_lang['lpn_ds_multiplier_tip']='Il fattore per cui ogni richiesta viene moltiplicata; 1,5 è un aumento del 50%. Si applica in aggiunta al moltiplicatore della richiesta dello scenario attivo, già incluso nelle richieste, e non viene mai salvato nel progetto.';
$ec_lang['lpn_ds_head_search']='Quale scala della richiesta può sostenere il sistema?';
$ec_lang['lpn_ds_head_search_selected']='Quale scala della richiesta possono sostenere questi nodi?';
$ec_lang['lpn_ds_outside_below']='A una scala della richiesta di {m}, nodi non selezionati sotto {pressure}: {n} ({ids}). Non limitano questo risultato.';
$ec_lang['lpn_ds_holds_max']='✓ Ogni nodo mantiene {pressure} fino a una scala della richiesta di {max}, il limite superiore della ricerca.';
$ec_lang['lpn_ds_below_zero']='⚠ Almeno un nodo è sotto {pressure} anche con le richieste scalate a zero.';
$ec_lang['lpn_ds_found']='✓ Ogni nodo verificato mantiene almeno {pressure} fino a una scala della richiesta di {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Le richieste come inserite (una scala della richiesta di 1) lasciano almeno un nodo sotto {pressure}. La massima scala della richiesta che mantiene ogni nodo a {pressure} o più è {m}.';
$ec_lang['lpn_ds_search_stopped']='La ricerca è stata interrotta prima di trovare un risultato.';
$ec_lang['lpn_ds_lowest_at']='A una scala della richiesta di {m}, la pressione minima è {pressure}, al nodo {id}.';
$ec_lang['lpn_ds_nosolve_at']='A una scala della richiesta di {m}, la rete non ha restituito alcun risultato. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ A una scala della richiesta di {m}, ogni nodo mantiene {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ A una scala della richiesta di {m}, nodi sotto {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Nodi scalati e verificati: {n}.';
$ec_lang['lpn_ds_head_lowest']='Pressioni minime';
$ec_lang['lpn_ds_head_velocity']='Velocità massime';
$ec_lang['lpn_ds_col_link']='Collegamento';
$ec_lang['lpn_ds_col_scaled']='Scalato';
$ec_lang['lpn_ds_col_scaled_tip']='Con le richieste moltiplicate per la scala della richiesta.';
$ec_lang['lpn_ds_col_unscaled']='Non scalato';
$ec_lang['lpn_ds_col_unscaled_tip']='Con le richieste com\'erano nello scenario attivo a questo passo temporale, lo stesso valore mostrato dalla mappa.';
$ec_lang['lpn_ds_no_junctions']='Questo progetto non ha ancora nodi, quindi non ci sono richieste da scalare.';
$ec_lang['lpn_ds_skipped']='Elementi selezionati che non sono nodi, lasciati invariati: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Inserisci una scala della richiesta pari a zero o maggiore, ad esempio 1,5.';
$ec_lang['lpn_ds_stale']='Il disegno è cambiato, quindi i risultati della scala della richiesta sono stati cancellati. Eseguila di nuovo.';
$ec_lang['lpn_analyze_at_time']='Passo temporale: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Questo è stato calcolato alle {time}, e l\'orologio è ora alle {now}. Eseguilo di nuovo per il passo temporale mostrato sullo schermo.';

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
$ec_lang['lpn_file_import_survey']='Punti rilevati…';
$ec_lang['lpn_file_import_survey_tip']='Legge un elenco di punti rilevati da un file di testo e crea un nodo in ciascun punto, usando le impostazioni dei nuovi elementi per tutto ciò che il file non indica. Non viene disegnata alcuna tubazione a meno che tu non selezioni Leggi la descrizione come codici di campagna, e ogni riga scartata viene segnalata. Le coordinate sono lette nel sistema di coordinate già usato da questo progetto, georeferenziato o no.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='File GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='Legge i punti, le linee e i poligoni di un file GeoJSON in questo progetto come Figure. Gli elementi della rete presenti nel file non vengono importati; importa la rete con File, Importa, Rete, File EPANET oppure File, Importa, Rete, File GeoJSON. Il progetto deve essere georeferenziato o indicare un sistema di coordinate.';
$ec_lang['lpn_file_import_gjnet']='File GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='Apre un file GeoJSON come nuovo progetto. I punti sono importati come nodi, serbatoi o vasche, e le linee come tubazioni. Un file esportato da questa pagina è letto così come è scritto; per qualsiasi altro file, un passaggio associa i suoi campi a proprietà e unità.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} indica il sistema di coordinate {crs}. Le posizioni GeoJSON sono latitudine e longitudine WGS 84 (RFC 7946), e questa pagina non converte un file GeoJSON da un altro sistema. Esporta il livello dal GIS in EPSG:4326 (WGS 84), poi importa quel file.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} non contiene punti né linee.';
$ec_lang['lpn_gjnet_target_node_type']='Tipo di nodo';
$ec_lang['lpn_gjnet_target_custom']='Proprietà personalizzata';
$ec_lang['lpn_gjnet_target_skip']='Non importare';
$ec_lang['lpn_gjnet_points_heading']='Campi dei punti (nodi, serbatoi e vasche)';
$ec_lang['lpn_gjnet_lines_heading']='Campi delle linee (tubazioni)';
$ec_lang['lpn_gjnet_no_fields']='Questi elementi non hanno campi di attributo.';
$ec_lang['lpn_gjnet_col_field']='Campo';
$ec_lang['lpn_gjnet_col_example']='Esempio';
$ec_lang['lpn_gjnet_col_fills']='Riempie';
$ec_lang['lpn_gjnet_col_unit']='Unità';
$ec_lang['lpn_gjnet_beta']='Beta: commenti richiesti';
$ec_lang['lpn_gjnet_beta_tip']='Questa importazione è stata provata su pochi file di programmi GIS. Per segnalare un problema o suggerire una modifica, premi {button} sulla pagina e descrivi il file.';
$ec_lang['lpn_gjnet_intro']='Trovati {points} punti e {lines} linee. I punti sono importati come nodi, serbatoi o vasche, e le linee come tubazioni. Scegli la proprietà che ogni campo riempie e l\'unità di ogni numero.';
$ec_lang['lpn_gjnet_other']='{n} elementi non sono né punti né linee e non verranno importati; il rapporto li elenca.';
$ec_lang['lpn_gjnet_tolerance']='Tolleranza di unione (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='L\'estremità di una linea entro questa distanza da un punto, o da un\'altra estremità di linea, viene unita ad esso. L\'estremità di una linea più lontana di questa da ogni punto riceve un nuovo nodo.';
$ec_lang['lpn_gjnet_working']='Importazione di {file} in corso…';
$ec_lang['lpn_gjnet_title']='Importa rete da GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='Ogni modifica fatta durante l\'importazione, e ogni elemento non importato, è elencata qui sotto con il motivo:';
$ec_lang['lpn_gjnet_and_more']='e altri {n}';
$ec_lang['lpn_gjnet_note_crs']='Il file indica il sistema di coordinate {crs}, cioè latitudine e longitudine WGS 84, il sistema richiesto da RFC 7946. Le posizioni sono state lette come indicate.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Il file indica NAD83 (EPSG:4269). Le sue posizioni sono state lette come WGS 84, il che le colloca entro circa 1-2 m da dove le colloca NAD83.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Non importato: l\'elemento non è un punto né una linea.';
$ec_lang['lpn_gjnet_note_skip_kind']='Non importato: l\'elemento non indica né node_type né link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Non importato: una posizione non è una latitudine e longitudine valida.';
$ec_lang['lpn_gjnet_note_skip_id']='Non importato: il nome non è un ID valido, oppure un altro elemento dello stesso tipo lo ha.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Non importato: il nodo iniziale o finale indicato non è nel file.';
$ec_lang['lpn_gjnet_note_skip_loop']='Non importato: entrambe le estremità della linea sono unite allo stesso nodo.';
$ec_lang['lpn_gjnet_note_id_new']='Questi elementi non indicano alcun ID valido e hanno ricevuto l\'ID mostrato tra parentesi.';
$ec_lang['lpn_gjnet_note_id_dup']='Questi ID sono indicati da più di un elemento dello stesso tipo. A ogni elemento successivo è stato assegnato l\'ID mostrato tra parentesi.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Non è stato scelto alcun campo per l\'ID del punto, quindi a ogni nodo importato da un punto è stato assegnato un ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Non è stato scelto alcun campo per l\'ID della linea, quindi a ogni tubazione è stato assegnato un ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Non importato: una linea richiede almeno due posizioni.';
$ec_lang['lpn_gjnet_note_elev_taken']='Questi nodi non indicano alcuna quota. A ciascuno è stata data la quota del nodo mostrato tra parentesi: per un nodo aggiunto all\'estremità di una linea, il nodo all\'altra estremità della sua tubazione, altrimenti il nodo più vicino che ne indica una.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Questi nodi sono stati aggiunti alle estremità delle linee e hanno la quota predefinita, {value}, perché nessun nodo nel file indica una quota.';
$ec_lang['lpn_gjnet_note_demand_kept']='Un serbatoio o una vasca non ha richiesta, quindi la richiesta indicata su questi nodi è stata conservata come proprietà personalizzata {key}.';
$ec_lang['lpn_gjnet_note_parts']='Queste linee a più parti hanno parti non collegate e sono state importate come una tubazione per ogni parte.';
$ec_lang['lpn_gjnet_note_parts_points']='Questi elementi a più punti sono stati importati come un nodo per ogni punto.';
$ec_lang['lpn_gjnet_note_junction_added']='Questi nodi sono stati aggiunti dove l\'estremità di una linea non è entro {tol} da un punto. Ciascuno ha la richiesta di base predefinita.';
$ec_lang['lpn_gjnet_note_end_moved']='Queste tubazioni hanno un\'estremità entro {tol} da un punto o da un\'altra estremità di linea, ma non su di esso. L\'estremità è stata unita ad esso; la distanza maggiore è {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Queste estremità di linea si trovano sulla tubazione mostrata tra parentesi, ma non alla sua estremità, e non sono collegate ad essa.';
$ec_lang['lpn_gjnet_note_z']='Questi punti indicano una terza coordinata, che non è stata importata.';
$ec_lang['lpn_gjnet_note_default_elev']='Questi nodi non indicano alcuna quota e hanno la quota predefinita, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Non è stato scelto alcun campo per la quota, quindi ogni nodo ha la quota predefinita, {value}, e le lunghezze automatiche non includono alcuna differenza di quota.';
$ec_lang['lpn_gjnet_note_default_demand']='Questi nodi non indicano alcuna richiesta di base e hanno la richiesta di base predefinita, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Non è stato scelto alcun campo per la richiesta di base, quindi ogni nodo ha la richiesta di base predefinita, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Queste tubazioni non indicano alcun diametro e hanno il diametro predefinito, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Non è stato scelto alcun campo per il diametro, quindi ogni tubazione ha il diametro predefinito, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Queste tubazioni non indicano alcuna scabrezza e hanno la scabrezza predefinita, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Non è stato scelto alcun campo per la scabrezza, quindi ogni tubazione ha la scabrezza predefinita, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Queste tubazioni non indicano alcun coefficiente di perdita minore, quindi ciascuna ha 0, come in un file EPANET che non ne indica.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Non è stato scelto alcun campo per il coefficiente di perdita minore, quindi ogni tubazione ha 0, come in un file EPANET che non ne indica.';
$ec_lang['lpn_gjnet_note_default_tank']='Queste vasche hanno le profondità d\'acqua e il diametro della vasca predefiniti.';
$ec_lang['lpn_gjnet_note_length_auto']='Queste tubazioni non indicano alcuna lunghezza. Ogni lunghezza è calcolata dalla linea (Auto).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Non è stato scelto alcun campo per la lunghezza, quindi ogni lunghezza di tubazione è calcolata dalla linea (Auto).';
$ec_lang['lpn_gjnet_note_value_unread']='Questi valori non sono numeri o non sono riconosciuti, e non sono stati usati.';
$ec_lang['lpn_gjnet_note_field_skipped']='Questi campi non sono stati importati, come scelto.';
$ec_lang['lpn_gjnet_note_field_custom']='Questi campi sono stati importati come proprietà personalizzate.';
$ec_lang['lpn_gjnet_note_results']='I risultati nel file non sono stati importati. Calcola li calcola di nuovo.';
$ec_lang['lpn_gjnet_note_demand_rows']='Questi nodi avevano più di una riga di richiesta. Un file GeoJSON ne contiene solo la prima, che è stata importata.';
$ec_lang['lpn_gjnet_note_pipe_type']='Queste tubazioni indicano il tipo di tubazione mostrato tra parentesi, la cui definizione un file GeoJSON non contiene. Il tipo di tubazione non è stato importato; il diametro e la scabrezza indicati nel file lo sono stati.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Questi modelli sono indicati con moltiplicatori diversi su elementi diversi. È stato usato il primo.';
$ec_lang['lpn_gjnet_note_end_off_node']='La linea di ciascuno di questi collegamenti non inizia o non termina nel suo nodo. È stata usata la posizione del nodo.';
$ec_lang['lpn_gjnet_note_not_held']='Un file GeoJSON non contiene controlli, regole, impostazioni del tempo, elementi Testo, opzioni EPANET né le librerie dei tipi di tubazione, dei raccordi e delle curve di efficienza, quindi nessuno di questi è stato importato.';
$ec_lang['lpn_geojson_import_done']='{n} Figure importate da {file}.';
$ec_lang['lpn_geojson_import_done_one']='Una Figura importata da {file}.';
$ec_lang['lpn_geojson_import_renamed']='{n} nomi di elementi non possono essere usati come ID di Figura. A ogni Figura è stato assegnato un altro ID e conserva il nome dell\'elemento: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Un nome di elemento non può essere usato come ID di Figura. Alla Figura è stato assegnato un altro ID e conserva il nome dell\'elemento: {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} elementi non importati: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Un elemento non importato: {list}.';
$ec_lang['lpn_geojson_import_why_network']='elemento della rete';
$ec_lang['lpn_geojson_import_why_geometry']='non è un punto, una linea o un poligono';
$ec_lang['lpn_geojson_import_why_position']='posizione non valida come latitudine e longitudine';
$ec_lang['lpn_geojson_import_holes']='{n} fori di poligono non importati. Una Figura ha un solo contorno.';
$ec_lang['lpn_geojson_import_holes_one']='Un foro di poligono non importato. Una Figura ha un solo contorno.';
$ec_lang['lpn_geojson_import_parts']='{n} elementi multiparte importati come una Figura per ogni parte.';
$ec_lang['lpn_geojson_import_parts_one']='Un elemento multiparte importato come una Figura per ogni parte.';
$ec_lang['lpn_geojson_import_local']='Le posizioni GeoJSON sono latitudine e longitudine, e questo progetto non ha una collocazione sulla Terra in cui possano essere convertite. Georeferenzialo prima con Mappa, Mappa del mondo, Collega, poi importa di nuovo.';
$ec_lang['lpn_geojson_import_unreadable']='{file} non è un file GeoJSON: {detail}';
$ec_lang['lpn_file_import_dxf']='File DXF…';
$ec_lang['lpn_file_import_dxf_tip']='Legge i punti, le linee e le polilinee di un file DXF ASCII in questo progetto come Figure, conservando il nome di ogni layer come proprietà. Le altre entità vengono contate ed elencate, non importate. Le coordinate sono lette come X e Y di questo progetto, senza conversione.';
$ec_lang['lpn_file_import_shp']='Shapefile…';
$ec_lang['lpn_file_import_shp_tip']='Legge i punti, le linee e i poligoni di uno shapefile ESRI in questo progetto come Figure, conservando le colonne degli attributi come proprietà. Seleziona il file .zip oppure il file .shp insieme ai suoi .shx, .dbf e .prj (tieni premuto Ctrl o Maiusc per selezionarne più di uno). Le coordinate in un sistema di coordinate diverso da quello del progetto vengono convertite, e l\'avviso lo indica.';
$ec_lang['lpn_dxf_import_skipped']='{n} entità non importate: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Un\'entità non importata: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='nelle definizioni di blocco';
$ec_lang['lpn_dxf_import_bulge']='{n} polilinee hanno segmenti ad arco, che sono stati importati come segmenti rettilinei tra i loro vertici.';
$ec_lang['lpn_dxf_import_bulge_one']='Una polilinea ha segmenti ad arco, che sono stati importati come segmenti rettilinei tra i suoi vertici.';
$ec_lang['lpn_dxf_import_units']='Il disegno indica le sue unità come {theirs} e questo progetto usa {ours}. I numeri non sono stati modificati.';
$ec_lang['lpn_dxf_import_refuse_geo']='Un disegno DXF è planare e questo progetto è in latitudine e longitudine, quindi le coordinate di {file} non hanno collocazione al suo interno. Usa Converti come… per copiare il progetto in un sistema di coordinate, poi importa di nuovo.';
$ec_lang['lpn_dxf_import_unreadable']='{file} non è un file DXF ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} è un DXF binario. Salvalo dal tuo programma CAD come DXF ASCII, poi importa di nuovo.';
$ec_lang['lpn_shapes_import_frame']='Le coordinate sono state lette come {frame}, senza conversione.';
$ec_lang['lpn_shapes_frame_xy']='X e Y di questo progetto';
$ec_lang['lpn_shapes_frame_latlon']='latitudine e longitudine';
$ec_lang['lpn_shp_import_skipped']='{n} record non importati, perché il loro tipo di forma non è letto: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Un record non importato, perché il suo tipo di forma non è letto: {list}.';
$ec_lang['lpn_shp_import_attrs']='Colonne degli attributi conservate come proprietà di ogni Figura: {list}.';
$ec_lang['lpn_shp_import_noprj']='Non c\'è alcun file .prj, quindi le coordinate sono state lette come {frame}, senza conversione.';
$ec_lang['lpn_shp_import_prj_same']='Il file .prj indica {crs}, il sistema di coordinate di questo progetto, quindi le coordinate non sono state modificate.';
$ec_lang['lpn_shp_import_converted']='Le coordinate sono latitudine e longitudine. Sono state convertite in {crs} con la trasformazione usata dalla mappa.';
$ec_lang['lpn_shp_import_prj_other']='Il file .prj indica {theirs}. Questo progetto non indica alcun sistema di coordinate, quindi le coordinate sono state lette come {frame}, senza conversione.';
$ec_lang['lpn_shp_import_refuse_local']='{file} è in latitudine e longitudine, e questo progetto non ha una collocazione sulla Terra in cui possano essere convertite. Georeferenzialo prima con Mappa, Mappa del mondo, Collega, poi importa di nuovo.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} indica {theirs}, e questo progetto è in {ours}. Non è stato importato nulla e non è stato convertito nulla.';
$ec_lang['lpn_shp_import_refuse_range']='{file} non ha alcun file .prj, e le sue coordinate non sono latitudini e longitudini, quindi non possono essere collocate in questo progetto.';
$ec_lang['lpn_shp_import_noshp']='{file} non contiene alcun file .shp. Seleziona il file .zip di uno shapefile oppure il file .shp insieme ai suoi .shx, .dbf e .prj (tieni premuto Ctrl o Maiusc per selezionarne più di uno).';
$ec_lang['lpn_shp_import_manyshp']='{file} contiene più di uno shapefile. Importane uno alla volta.';
$ec_lang['lpn_shp_import_unreadable']='{file} non è uno shapefile che questa pagina può leggere: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Uno shapefile è composto da più file. Seleziona il file .shp insieme ai suoi .shx, .dbf e .prj (tieni premuto Ctrl o Maiusc per selezionarne più di uno), oppure seleziona il file .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} non ha alcun file .prj, e i suoi numeri non sono latitudini e longitudini, ma corrispondono a metri Web Mercator (EPSG:3857), il sistema usato da QGIS e dalle mappe web. Importarli come EPSG:3857 e convertirli a questo progetto?';
$ec_lang['lpn_shp_import_webmerc_ok']='Importa come EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} indica {theirs}, e letto in quel sistema le sue coordinate cadono a {km} km da questo progetto. Letto come metri Web Mercator (EPSG:3857), il sistema usato da QGIS e dalle mappe web, cadono dove si trova questo progetto. Importarli come EPSG:3857 e convertirli a questo progetto?';
$ec_lang['lpn_shp_import_reprojected']='Le coordinate sono state convertite da {theirs} a {ours}.';
$ec_lang['lpn_shp_import_unplaced']='{n} record hanno coordinate che questo progetto non può collocare, come una latitudine oltre il limite della mappa. Numeri dei record: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Un record ha coordinate che questo progetto non può collocare, come una latitudine oltre il limite della mappa. Numero del record: {list}.';
$ec_lang['lpn_shapes_import_none']='Non è stato importato nulla da {file}.';
$ec_lang['lpn_shp_import_convert_hint']='Usa Converti come… per copiare il progetto in {theirs}, poi importa di nuovo.';
$ec_lang['lpn_shp_import_damaged']='{file} è danneggiato o troncato, quindi non è stato importato nulla.';
$ec_lang['lpn_shp_import_deleted']='{n} record contrassegnati come eliminati nel file .dbf non sono stati importati.';
$ec_lang['lpn_shp_import_deleted_one']='Un record contrassegnato come eliminato nel file .dbf non è stato importato.';
$ec_lang['lpn_dxf_import_paperspace']='nello spazio carta';
$ec_lang['lpn_shapes_import_more']='e altri {n}';
$ec_lang['lpn_survey_read_error']='Non è stato possibile leggere quel file dal tuo disco.';
$ec_lang['lpn_survey_cancelled']='Non è stato creato nulla e non è stato cambiato nulla.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Quel file non contiene nulla.';
$ec_lang['lpn_survey_err_unreadable']='Non è stato possibile leggere quel file come elenco di punti rilevati.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Più di una colonna di quel file potrebbe essere {axis} ({detail}), e questa pagina non sceglie tra di esse. Lascia solo una di esse indicata come {axis} e riprova.';
$ec_lang['lpn_survey_err_no_points']='Nemmeno una riga di quel file è stata letta come punto rilevato. Righe lette: {detail}';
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
$ec_lang['lpn_survey_format_label']='Formato del file:';
$ec_lang['lpn_survey_format_internal']='specificato internamente';
$ec_lang['lpn_survey_create']='Crea nodi';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='La prima riga è stata saltata: non nomina nessuna colonna che questa pagina conosca.';
$ec_lang['lpn_survey_type_label']='Tipo di nodo:';
$ec_lang['lpn_survey_confirm_junction']='Trovati {n} nodi. Procedere?';
$ec_lang['lpn_survey_confirm_reservoir']='Trovati {n} serbatoi. Procedere?';
$ec_lang['lpn_survey_confirm_tank']='Trovate {n} vasche. Procedere?';
$ec_lang['lpn_survey_report_junction']='{n} nodi importati, {m} con quota.';
$ec_lang['lpn_survey_report_reservoir']='{n} serbatoi importati, {m} con quota.';
$ec_lang['lpn_survey_report_tank']='{n} vasche importate, {m} con quota.';
$ec_lang['lpn_survey_report_clean']='Ogni punto del file è stato importato senza modifiche.';
$ec_lang['lpn_survey_report_notes']='Errori e note di importazione:';
$ec_lang['lpn_survey_sev_error']='errore';
$ec_lang['lpn_survey_sev_warning']='avviso';
$ec_lang['lpn_survey_note_line']='Riga {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Troppo poche colonne per il formato di file indicato sopra.';
$ec_lang['lpn_survey_note_coord_missing']='La cella {axis} è vuota.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} non viene letto come numero.';
$ec_lang['lpn_survey_note_coord_range']='{axis} è fuori dall\'intervallo consentito da questo progetto.';
$ec_lang['lpn_survey_note_bad_elev']='Quota non numerica. Importato senza quota.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Più di una colonna potrebbe essere la quota, quindi nessuna di esse è stata letta.';
$ec_lang['lpn_survey_note_blank_rows']='Righe vuote saltate: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Nome già usato in precedenza in questo file, assegnato un nuovo nome.';
$ec_lang['lpn_survey_note_id_taken']='Nome già presente nel progetto, assegnato un nuovo nome.';
$ec_lang['lpn_survey_note_id_invalid']='Nome non utilizzabile qui, assegnato un nuovo nome.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Leggi la descrizione come codici di campagna';
$ec_lang['lpn_survey_codes_tip']='Legge la prima parola di ogni descrizione come un codice della tabella. I punti con lo stesso codice di linea si uniscono in un\'unica tubazione nell\'ordine del file, e WL1 e WL2 sono linee separate. +0 inizia una linea, -0 la termina e CLO la chiude. JPN seguito dal nome di un punto si collega a quel punto (Carlson), e Civil 3D lo scrive CPN.';
$ec_lang['lpn_survey_codes_col_code']='Codice';
$ec_lang['lpn_survey_codes_col_type']='Tipo di elemento';
$ec_lang['lpn_survey_codes_add']='Aggiungi codice';
$ec_lang['lpn_survey_codes_remove']='Rimuovi codice';
$ec_lang['lpn_survey_confirm_coded']='Trovati {j} nodo/i, {r} serbatoio/i, {t} vasca/he e {p} tubazione/i. Procedere?';
$ec_lang['lpn_survey_report_coded']='Importati {j} nodo/i, {r} serbatoio/i, {t} vasca/he e {p} tubazione/i, {m} dei nodi con quota.';
$ec_lang['lpn_survey_note_code_unknown']='Codice non presente nella tabella dei codici, importato con il tipo di nodo scelto sopra.';
$ec_lang['lpn_survey_note_code_two_nodes']='Più di un codice di nodo, è stato usato il primo.';
$ec_lang['lpn_survey_note_code_unread']='Non ogni parola è un codice letto da questa pagina, conservata nella descrizione.';
$ec_lang['lpn_survey_note_vertex_text']='Non ogni parola è un codice letto da questa pagina, e un vertice non conserva alcuna descrizione.';
$ec_lang['lpn_survey_note_join_missing']='JPN o CPN indica un punto che non è in questo file o progetto, nessuna tubazione disegnata per esso.';
$ec_lang['lpn_survey_note_join_no_line']='JPN o CPN su un punto senza codice di linea, nessuna tubazione disegnata per esso.';
$ec_lang['lpn_survey_note_pipe_one_node']='Questa linea ritorna allo stesso nodo senza altri nodi in mezzo, nessuna tubazione disegnata per essa.';
$ec_lang['lpn_survey_note_line_one_point']='Unico punto della sua linea, nessuna tubazione disegnata da esso.';
$ec_lang['lpn_survey_note_vertices']='Punti diventati vertici di tubazione: {detail}. Un vertice non conserva nome, quota né descrizione.';
$ec_lang['lpn_survey_note_no_desc']='I codici di campagna sono attivi, ma questo file non ha una colonna di descrizione, quindi non è stato letto alcun codice.';
$ec_lang['lpn_survey_note_ring_junction']='Questo punto è diventato un nodo perché l\'anello potesse chiudersi.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Questo punto coincide con il nodo precedente, quindi la tubazione tra i due ha lunghezza nulla.';
$ec_lang['lpn_survey_note_node_on_pipe']='Questo punto si trova esattamente su una tubazione a cui non è collegato. Se sono collegati, aggiungi JPN per indicarlo.';
$ec_lang['lpn_settings_demand_model']='Modello di richiesta';
$ec_lang['lpn_settings_demand_model_tip']='Scegli come i nodi ricevono la portata. Il modello guidato dalla richiesta (DDA) eroga ogni richiesta per intero, qualunque sia la pressione. Il modello guidato dalla pressione (PDA) eroga meno della richiesta dove la pressione è inferiore alla pressione richiesta, e solo il risolutore EPANET lo calcola.';
$ec_lang['lpn_settings_demand_model_dda']='Guidato dalla richiesta';
$ec_lang['lpn_settings_demand_model_pda']='Guidato dalla pressione';
$ec_lang['lpn_settings_min_pressure']='Pressione minima';
$ec_lang['lpn_settings_min_pressure_tip']='Inserisci la pressione pari o inferiore alla quale un nodo non riceve alcuna portata. Usa l\'unità di pressione di questo progetto.';
$ec_lang['lpn_settings_req_pressure']='Pressione richiesta';
$ec_lang['lpn_settings_req_pressure_tip']='Inserisci la pressione pari o superiore alla quale un nodo riceve la sua richiesta per intero. Deve essere maggiore della pressione minima. Usa l\'unità di pressione di questo progetto. Lascia vuoto per usare il valore predefinito di EPANET, che è in psi per le unità di portata US e in metri negli altri casi.';
$ec_lang['lpn_settings_pressure_exponent']='Esponente della pressione';
$ec_lang['lpn_settings_pressure_exponent_tip']='Inserisci l\'esponente della curva che sale dalla portata nulla alla pressione minima fino alla richiesta piena alla pressione richiesta.';
$ec_lang['lpn_result_delivered_demand']='Richiesta erogata';
$ec_lang['lpn_result_delivered_demand_tip']='La portata che questo nodo riceve effettivamente con il modello di richiesta guidato dalla pressione. È inferiore alla richiesta quando la pressione è inferiore alla pressione richiesta.';
$ec_lang['lpn_result_demand_deficit']='Deficit di richiesta';
$ec_lang['lpn_result_demand_deficit_tip']='La parte della richiesta di questo nodo che non viene erogata, perché la pressione è inferiore alla pressione richiesta.';
$ec_lang['lpn_pda_deficit_note']='Nodi che ricevono meno della loro richiesta: {n}.';
$ec_lang['lpn_diag_pda_pressures']='La pressione richiesta deve essere maggiore della pressione minima. Cambia una delle due in Impostazioni.';
$ec_lang['lpn_inp_drop_pressure_unit']='Questo file indica un\'unità di pressione diversa da quella che questa pagina legge per la sua unità di portata, cioè psi per le unità US e metri negli altri casi. Ogni pressione nel file viene letta in quel modo, quindi controlla le impostazioni delle valvole, gli emettitori e i limiti guidati dalla pressione che contiene. La riga viene conservata e riscritta.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Schermata';
$ec_lang['lpn_screenshot_tip']='Acquisisce un\'immagine dell\'area della mappa che trascini, a una risoluzione più alta di quella dello schermo. Annotala, poi copiala in una relazione con il pulsante Copia. Fai clic senza trascinare per acquisire l\'intera mappa.';
$ec_lang['lpn_screenshot_hint']='Trascina un rettangolo sulla mappa, oppure fai clic per l\'intera mappa. Esc annulla.';
$ec_lang['lpn_screenshot_copied']='Schermata copiata.';
$ec_lang['lpn_screenshot_saved']='Gli appunti non sono disponibili qui, quindi la schermata è stata scaricata come file PNG.';
$ec_lang['lpn_screenshot_no_basemap']='Non è stato possibile includere la mappa stradale o l\'immagine satellitare.';
$ec_lang['lpn_screenshot_failed']='Non è stato possibile creare la schermata.';
$ec_lang['lpn_snip_hint_free']='Trascina attorno all\'area da ritagliare, oppure fai clic per l\'intera mappa. Esc annulla.';
$ec_lang['lpn_snip_tip_rect']='Ritaglia un rettangolo (S)';
$ec_lang['lpn_snip_tip_free']='Ritaglia una forma a mano libera (S)';
$ec_lang['lpn_snip_tip_mode']='Forma del ritaglio';
$ec_lang['lpn_snip_tip_map']='Schermata dell\'intera mappa';
$ec_lang['lpn_snip_tip_pen']='Penna';
$ec_lang['lpn_snip_tip_eraser']='Gomma: fai clic su un tratto per rimuoverlo (E)';
$ec_lang['lpn_snip_tip_undo']='Annulla (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Ripristina (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Copia (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='La dimensione dell\'immagine come multiplo dell\'area sullo schermo. Un multiplo maggiore dà un\'immagine più nitida e un file più grande.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Apri l\'applicazione';
$ec_lang['lpn_guide_page_desc']='Manuale utente di {name}: una pagina per ogni capitolo, dalla mappa e dalle Proprietà agli scenari, all\'analisi della portata antincendio e all\'analisi di criticità.';
$ec_lang['lpn_guide_page_what']='{name} è un\'applicazione web gratuita per la modellazione delle reti di distribuzione idrica, un\'estensione di EPANET.';
$ec_lang['lpn_guide_page_missing']='Questo capitolo non esiste. I capitoli sono elencati qui sotto.';
$ec_lang['lpn_guide_text_demands_box']='Elenca le categorie di richiesta del nodo selezionato, una per riga, con la richiesta base e il modello di richiesta di ogni categoria. Il pulsante più aggiunge una categoria. Con più di una categoria, la Richiesta base in Proprietà è il loro totale ed è di sola lettura. I clienti raggruppati nel nodo sono elencati con la loro richiesta. In uno scenario, una modifica è un valore personalizzato e Base non cambia.';
$ec_lang['lpn_guide_scn_move_term']='Spostare o unire tra scenari';
$ec_lang['lpn_guide_scn_move_def']='<p>Per spostare o unire elementi da uno scenario a un altro, apri la loro Tabella, usa il menu contestuale del clic destro per <strong>Mostra scenari</strong>, poi imposta l\'interruttore <strong>È attivo</strong> e <strong>Cancella valore personalizzato</strong> come desiderato in ogni scenario.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Sotto la tabella, <strong>Risultati per elemento</strong> elenca una riga per ogni elemento del tipo scelto in <strong>Tipo di elemento</strong>, con una colonna per ogni risultato selezionato in ogni scenario, per esempio la pressione in ogni nodo in Base, Giorno di massimo consumo e Ora di punta. Uno scenario con una durata totale della simulazione viene preso al passo temporale mostrato sullo schermo, oppure al suo ultimo passo temporale se la sua simulazione termina prima, e ogni intestazione indica l\'istante letto. Uno scenario che non può essere risolto mantiene colonne vuote e una nota che ne spiega il motivo, e uno scenario che non è giunto a convergenza è contrassegnato (non convergente) nelle sue intestazioni. Copia mette la tabella negli appunti come testo separato da tabulazioni, pronto da incollare in un foglio di calcolo. <strong>Scarica CSV</strong> salva la stessa tabella come file. Entrambi riportano le unità nelle intestazioni e i numeri per intero, senza l\'arrotondamento mostrato nel riquadro. Il segno di una portata mostra solo la direzione che il risolutore ha assunto per la tubazione; fuori dal risolutore serve soltanto a mostrare, in questa tabella, se una portata ha cambiato direzione tra gli scenari.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Quando il progetto ha una simulazione a periodo esteso, scegli <strong>Un incendio di durata stabilita</strong> sotto <strong>Passo di rapporto verificato</strong>. La <strong>Portata antincendio richiesta</strong> viene allora prelevata dall\'unico nodo selezionato sulla mappa, a partire dall\'ora indicata in <strong>Inizio dell\'incendio alle</strong> e per la <strong>Durata dell\'incendio</strong>, entrambe multipli interi del passo temporale del modello. L\'intera simulazione viene eseguita su una copia della rete e confrontata con la stessa simulazione senza l\'incendio. Il riepilogo indica se il nodo mantiene la <strong>Pressione residua da mantenere</strong> durante l\'incendio, la pressione minima in qualsiasi punto, se qualche vasca si svuota e se il sistema si ripristina dopo l\'incendio. Una tabella riporta il livello minimo di ogni vasca, e un\'altra riporta la pressione nel nodo dell\'incendio a ogni passo di rapporto.</p>';
$ec_lang['lpn_ex_valves_title']='Tipi di valvola, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Un serbatoio in cima a una collina alimenta un nodo centrale attraverso una PBV, da cui si diramano una PRV, una PSV, una FCV, una TCV e una GPV, ciascuna in regolazione nella rete risolta. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_ex_extension_si_title']='Estensione di Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Un modello di estensione di una condotta principale con scenari di calibrazione da prova. Il sistema esistente è modellato come un serbatoio e una pompa in base a una prova di portata dell\'idrante, a Johnson City, Texas. Vi è collegato un nuovo anello di condotta principale da 300 mm e 200 mm. Un nodo con idrante antincendio eroga 95 L/s con 14 m di pressione residua. Litri al secondo, con metri e millimetri.';
$ec_lang['lpn_ex_extension_title']='Estensione di Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Un modello di estensione di una condotta principale con scenari di calibrazione da prova. Il sistema esistente è modellato come un serbatoio e una pompa in base a una prova di portata dell\'idrante, a Johnson City, Texas. Vi è collegato un nuovo anello di condotta principale da 12 pollici e 8 pollici. Un nodo con idrante antincendio eroga 1.500 gpm con 20 psi di pressione residua. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_ex_well_si_title']='Pozzo e vasca di Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Un pozzo, una pompa, una valvola di ritegno, un anello e una vasca sopraelevata, con una simulazione a periodo esteso di 24 ore e scenari per Giorno di massimo consumo e Ora di punta, a Munday, Texas. Un nodo con idrante antincendio eroga 32 L/s con 14 m di pressione residua. Litri al secondo, con metri e millimetri.';
$ec_lang['lpn_ex_well_title']='Pozzo e vasca di Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Un pozzo, una pompa, una valvola di ritegno, un anello e una vasca sopraelevata, con una simulazione a periodo esteso di 24 ore e scenari per Giorno di massimo consumo e Ora di punta, a Munday, Texas. Un nodo con idrante antincendio eroga 500 gpm con 20 psi di pressione residua. Galloni al minuto, con piedi e pollici.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='Fai clic per cancellare questo valore personalizzato.';
$ec_lang['lpn_ovm_dot_alt']='Questo valore personalizzato è memorizzato nell\'alternativa "{alternative}".';
$ec_lang['lpn_ovm_dot_alt_shared']='Questo valore personalizzato è memorizzato nell\'alternativa "{alternative}", usata anche da {list}, quindi cancellarlo o modificarlo cambia anche quelli.';
$ec_lang['lpn_ovm_dot_set_from']='Ereditato da {name}. Fai clic per renderlo un valore personalizzato in questo scenario, con il valore mostrato.';
$ec_lang['lpn_morph_vertex']='Vertice';
$ec_lang['lpn_morph_vertex_base']='Un nodo può essere trasformato in vertice solo in Base, perché le curvature di una tubazione sono uguali in ogni scenario.';
$ec_lang['lpn_morph_vertex_base_ask']='Un nodo può essere trasformato in vertice solo in Base, perché le curvature di una tubazione sono uguali in ogni scenario. Passare a Base e trasformare?';
$ec_lang['lpn_morph_vertex_switch']='Passa a Base e trasforma';
$ec_lang['lpn_morph_vertex_type']='{id} non è stato trasformato in vertice: solo un nodo può diventarlo.';
$ec_lang['lpn_morph_vertex_links']='{id} non è stato trasformato in vertice: collega {n} tubazioni, e un vertice appartiene a una sola tubazione, quindi un nodo deve collegarne esattamente due.';
$ec_lang['lpn_morph_vertex_kind']='{id} non è stato trasformato in vertice: gli è collegata una pompa o una valvola, e un vertice appartiene solo a una tubazione.';
$ec_lang['lpn_morph_vertex_loop']='{id} non è stato trasformato in vertice: le sue due tubazioni collegano lo stesso altro nodo, e una tubazione non può iniziare e finire nello stesso nodo.';
$ec_lang['lpn_morph_vertex_demand']='{id} non è stato trasformato in vertice: ha una richiesta o un coefficiente dell\'emettitore, e un vertice non ne ha. Imposta prima entrambi a 0.';
$ec_lang['lpn_morph_vertex_customers']='{id} non è stato trasformato in vertice: gli sono collegati dei Clienti, e un vertice non ne ha.';
$ec_lang['lpn_morph_vertex_text']='{id} non è stato trasformato in vertice: gli è associato un Testo.';
$ec_lang['lpn_morph_vertex_pipes']='{id} non è stato trasformato in vertice: le sue due tubazioni differiscono per diametro o scabrezza, e una tubazione non può avere entrambi i valori.';
$ec_lang['lpn_morph_vertex_own']='{id} non è stato trasformato in vertice: ha una propria quota, tag, descrizione o altri dati, e un vertice non ne ha. Cancella prima quei dati.';
$ec_lang['lpn_morph_vertex_clear_both']='Cancellare la quota {elev} e le richieste {demands} di {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='Cancellare la quota {elev} di {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='Cancellare le richieste {demands} di {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='Cancellare la qualità iniziale {quality} di {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='Viene cancellata anche la qualità iniziale {quality}.';
$ec_lang['lpn_morph_vertex_done']='{n} trasformati in vertici. In ciascuno, le due tubazioni sono ora una sola tubazione, che mantiene l\'ID e i valori della prima delle due.';
$ec_lang['lpn_calc_hint']='Quando “Ricalcola automaticamente” è attivo, questo comando non serve.';
$ec_lang['lpn_calc_hint_mute']='Non mostrare più';
$ec_lang['lpn_replace_selected_only']='Solo gli elementi selezionati';
$ec_lang['lpn_dxf_note_headloss']='Formula di perdita di carico: {formula} ({code}). ROUGHNESS è il coefficiente di scabrezza di quella formula.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Moltiplicatore della richiesta: {n}.';
$ec_lang['lpn_dxf_sections_header']='Sezioni EPANET di questa rete: modelli, controlli, regole, tempi, opzioni e altre impostazioni che i blocchi non possono contenere. EPANET++ rilegge questo testo quando il DXF viene importato. Puoi spostare questo testo o bloccarne il layer; tienilo sul layer {layer}.';
$ec_lang['lpn_dxf_curve_points']='Punti della curva del carico della pompa (portata, carico)';
$ec_lang['lpn_file_import_msx']='File EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='Allega un file EPANET-MSX (.msx) a questo progetto, oppure mostra quello già allegato. Viene conservato con il progetto, riscritto senza modifiche ed eseguito dal motore EPANET-MSX in una simulazione a periodo esteso.';
$ec_lang['lpn_file_export_item_msx']='File EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='Scarica il file EPANET-MSX allegato esattamente com\'è stato importato.';
$ec_lang['lpn_msx_report_heading']='Allegato {file}';
$ec_lang['lpn_msx_report_kept']='Questo file EPANET-MSX viene conservato con il progetto e riscritto senza modifiche quando il file EPANET-MSX viene esportato. La qualità dell\'acqua è impostata su Multispecie (EPANET-MSX) in Impostazioni, Calcolo, Qualità, quindi una simulazione a periodo esteso esegue ogni specie presente nel file.';
$ec_lang['lpn_msx_report_species']='Specie nel file: {list}.';
$ec_lang['lpn_msx_report_no_species']='Nel file non è elencata alcuna specie.';
$ec_lang['lpn_msx_too_big']='{file} è troppo grande per essere conservato nella memoria del browser, quindi non è stato allegato.';
$ec_lang['lpn_msx_report_missing']='ID presenti nel file che questa rete non ha: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} non sembra un file EPANET-MSX: non ha una sezione [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='File EPANET-MSX allegato: {file}';
$ec_lang['lpn_msx_removed']='{file} è stato rimosso da questo progetto.';
$ec_lang['lpn_quality_msx']='Multispecie (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Specie';
$ec_lang['lpn_quality_msx_species_tip']='Le specie EPANET-MSX che i colori della mappa, il pannello Tabelle e il pannello Grafico mostrano. Ogni specie del file viene calcolata nella stessa simulazione, quindi cambiarla non richiede una nuova simulazione. I valori sono nelle unità dichiarate dal file EPANET-MSX: massa per litro per una specie in volume, massa per unità di area per una specie sulla parete.';
$ec_lang['lpn_quality_msx_none']='A questo progetto non è allegato alcun file EPANET-MSX. Allegane uno con File, Importa, Rete, File EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='Il valore di questa specie EPANET-MSX, calcolato dal motore EPANET-MSX, nelle unità dichiarate dal file EPANET-MSX. Per un collegamento è la media lungo il collegamento.';
$ec_lang['lpn_inpup_ask_title']='Importa {file}';
$ec_lang['lpn_inpup_lead']='Scegli dove importare questo file EPANET: in un nuovo progetto o in questo progetto.\n\nDurante l\'importazione, gli elementi vengono abbinati per ID. I valori vengono modificati sugli elementi corrispondenti, gli elementi presenti solo nel file vengono aggiunti e gli elementi presenti solo in questo progetto vengono lasciati invariati.';
$ec_lang['lpn_inpup_how']='In questo progetto, gli elementi vengono abbinati per ID. I valori vengono modificati sugli elementi corrispondenti, gli elementi presenti solo nel file vengono aggiunti e gli elementi presenti solo in questo progetto vengono lasciati invariati.';
$ec_lang['lpn_inpup_base_note']='Scegliere Base non cancella alcun valore personalizzato degli scenari.';
$ec_lang['lpn_inpup_btn_new']='Un nuovo progetto';
$ec_lang['lpn_inpup_btn_project']='Questo progetto, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, aperto ora';
$ec_lang['lpn_inpup_btn_newscn']='Un nuovo scenario, figlio di {parent}';
$ec_lang['lpn_inpup_newscn_name']='Nome, se scegli un nuovo scenario';
$ec_lang['lpn_inpup_new_scn']='Creato lo scenario {scenario}, figlio di {parent}, e aperto.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Un nuovo scenario';
$ec_lang['lpn_inpup_new_scn_basic']='Creato lo scenario {scenario} e aperto.';
$ec_lang['lpn_inpup_new_none']='Nessuno scenario è stato creato.';
$ec_lang['lpn_survey_where_title']='Importa punti rilevati';
$ec_lang['lpn_survey_where_lead']='Ogni punto diventa un nodo. Scegli dove vanno i nodi.';
$ec_lang['lpn_survey_where_note']='In uno scenario, i nodi sono inattivi in Base e attivi solo lì. Scegliere Base li aggiunge a Base, quindi ogni scenario li eredita.';
$ec_lang['lpn_inpup_title']='Aggiorna da file EPANET';
$ec_lang['lpn_gjup_lead']='Scegli dove importare questo file GeoJSON: in un nuovo progetto o in questo progetto.\n\nDurante l\'importazione, gli elementi vengono abbinati per ID. I valori vengono modificati sugli elementi corrispondenti, gli elementi presenti solo nel file vengono aggiunti e gli elementi presenti solo in questo progetto vengono lasciati invariati.';
$ec_lang['lpn_gjup_title']='Aggiorna da file GeoJSON';
$ec_lang['lpn_gjup_h_notes']='Note di importazione';
$ec_lang['lpn_inpup_heading']='Importato {file} in {scenario} di {project}';
$ec_lang['lpn_inpup_counts']='Valori modificati ({n}), su elementi ({m}). Elementi aggiunti ({a}). Elementi mantenuti che il file non contiene ({k}).';
$ec_lang['lpn_inpup_undo']='Annulla ripristina tutto in un solo passo.';
$ec_lang['lpn_inpup_nothing']='Ogni valore del file che corrisponde a un elemento qui è già uguale in {scenario}.';
$ec_lang['lpn_inpup_status']='Importato {file} in {scenario} di {project}. Valori modificati ({n}). Elementi aggiunti ({a}).';
$ec_lang['lpn_inpup_h_changed']='Valori modificati';
$ec_lang['lpn_inpup_row']='{id}, {property}: da {old} a {new}';
$ec_lang['lpn_inpup_more']='altri {n}';
$ec_lang['lpn_inpup_blank']='vuoto';
$ec_lang['lpn_inpup_h_added']='Elementi aggiunti';
$ec_lang['lpn_inpup_h_kept']='Mantenuti, non presenti nel file';
$ec_lang['lpn_inpup_h_na']='Non applicati';
$ec_lang['lpn_inpup_na_general']='Il file contiene anche {items}. Non sono stati applicati.';
$ec_lang['lpn_inpup_na_type']='Il file indica un tipo diverso per questi elementi, quindi nessuno dei loro valori è stato modificato: {ids}';
$ec_lang['lpn_inpup_na_owned']='Il tipo di tubazione indica alcuni valori di queste tubazioni, quindi quei valori non sono stati modificati: {ids}';
$ec_lang['lpn_inpup_na_roughness']='La scabrezza non è stata applicata, perché questo progetto usa la formula di Darcy-Weisbach e in tal caso la scabrezza non viene confrontata.';
$ec_lang['lpn_inpup_na_geo']='Gli elementi presenti solo nel file ({n}) non sono stati aggiunti, perché il file e questo progetto usano sistemi di coordinate diversi.';
$ec_lang['lpn_inpup_na_refs']='Questi elementi aggiunti fanno riferimento a un modello o a una curva che questo progetto non ha, quindi il riferimento è stato omesso: {ids}';
$ec_lang['lpn_inpup_na_msx']='Il file .msx scelto insieme a questo file non è stato letto. Per allegarlo a questo progetto, sceglilo da solo.';
$ec_lang['lpn_inpup_refused_heading']='Nulla è stato modificato in {project}.';
$ec_lang['lpn_inpup_refused_lead']='Le unità del file differiscono dalle unità di questo progetto, e questa pagina non converte i numeri di un file. Importa il file come nuovo progetto, oppure apri un progetto che usa le stesse unità.';
$ec_lang['lpn_inpup_unit_row']='{family}: il file usa {file} e questo progetto usa {project}.';
$ec_lang['lpn_inpup_method_row']='Formula di perdita di carico: il file usa {file} e questo progetto usa {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='La formula di perdita di carico del file differisce dalla formula di questo progetto, e questa pagina non converte i valori di scabrezza. Importa il file come nuovo progetto, oppure apri un progetto che usa la stessa formula.';
$ec_lang['lpn_inpup_refused_lead_both']='Le unità e la formula di perdita di carico del file differiscono da quelle di questo progetto, e questa pagina non converte i numeri di un file. Importa il file come nuovo progetto, oppure apri un progetto che usa le stesse unità e la stessa formula.';
$ec_lang['lpn_inpup_failed']='L\'aggiornamento si è interrotto prima di terminare, quindi nulla in {project} è stato modificato. Importa il file come nuovo progetto per aprirlo. Motivo: {reason}';
$ec_lang['lpn_inpup_i_positions']='posizioni degli elementi esistenti';
$ec_lang['lpn_inpup_i_connections']='connessioni';
$ec_lang['lpn_inpup_i_descriptions']='descrizioni';
$ec_lang['lpn_inpup_i_patterns']='modelli';
$ec_lang['lpn_inpup_i_curves']='curve';
$ec_lang['lpn_inpup_i_controls']='controlli';
$ec_lang['lpn_inpup_i_rules']='regole';
$ec_lang['lpn_inpup_i_options']='opzioni';
$ec_lang['lpn_roughness_method_note']='⚠ Tubazioni con una scabrezza fuori dal campo normale per {method}: {n}. I valori non sono stati modificati e potrebbero essere stati inseriti per un altro metodo di attrito.';
$ec_lang['lpn_field_cv_tip']='Questa tubazione fa passare l\'acqua solo dal nodo iniziale al nodo finale, come fa una valvola di ritegno. Se il flusso dovesse invertirsi, la tubazione si chiude finché non può di nuovo scorrere in avanti. EPANET chiama questo stato CV.';
$ec_lang['lpn_theme_hc']='Alto contrasto';
$ec_lang['lpn_theme_amber']='Ambra';
$ec_lang['lpn_theme_green']='Verde';
$ec_lang['lpn_theme_platinum']='Platino';
$ec_lang['lpn_theme_rounded']='Arrotondato';
$ec_lang['lpn_theme_desktop']='Desktop';
$ec_lang['lpn_theme_newspaper']='Giornale';
$ec_lang['lpn_theme_arcade']='Arcade';
$ec_lang['lpn_theme_space']='Spazio';
$ec_lang['lpn_theme_prairie']='Prateria';
$ec_lang['lpn_ovl_clear_same']='Cancella i valori personalizzati uguali a quelli ereditati';
$ec_lang['lpn_ovl_clear_same_ask']='Cancellare i valori personalizzati di {name} uguali al valore ereditato ({n} in totale)? Ogni valore resta com\'è e viene di nuovo ereditato. Annulla ripristina l\'operazione.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Cancella ripristina {value}, {source}.';
$ec_lang['lpn_settings_held_from']='il valore in {parent}';
$ec_lang['lpn_settings_held_default']='il valore predefinito';
$ec_lang['lpn_settings_held_none']='nessun testo';
$ec_lang['lpn_dem_scenario']='Le quote scritte qui sono valori personalizzati nello scenario {scenario}.';
$ec_lang['lpn_dem_base']='Le quote scritte qui vanno in Base, quindi ogni scenario che non ha personalizzato una quota le eredita.';
$ec_lang['lpn_settings_grp_size']='Dimensione';
$ec_lang['lpn_settings_grp_angle']='Angolo';
$ec_lang['lpn_settings_grp_zoom']='Zoom';
$ec_lang['lpn_settings_grp_positions']='Posizioni';
$ec_lang['lpn_settings_grp_thematic']='Tematico';
$ec_lang['lpn_time_run_unbalanced']='Passi temporali non bilanciati ({n}).';
$ec_lang['lpn_time_run_warnings']='Avvisi ({n}).';
$ec_lang['lpn_time_run_see_report']='Vedi il {report}.';
$ec_lang['lpn_scncmp_progress']='Risoluzione dello scenario {done} di {total}…';
$ec_lang['lpn_scncmp_stopped']='Interrotto dopo {done} di {total} scenari. I risultati qui sotto sono quelli già terminati.';
$ec_lang['lpn_scnres_title']='Risultati per elemento';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Seleziona almeno un risultato da mostrare.';
$ec_lang['lpn_scnres_empty']='Questo progetto non ha nessuno di questi elementi.';
$ec_lang['lpn_scnres_time_note']='Uno scenario con una durata totale della simulazione viene letto al passo temporale sullo schermo, {time}, oppure al suo ultimo passo temporale se la sua simulazione termina prima. Ogni intestazione indica l\'istante letto.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(regime stazionario)';
$ec_lang['lpn_scnres_not_converged']='(non convergente)';
$ec_lang['lpn_scnres_not_converged_note']='Una colonna contrassegnata {mark} mostra gli ultimi risultati raggiunti dal risolutore prima di fermarsi senza convergere.';
$ec_lang['lpn_scnres_failed']='{scenario} non ha potuto essere risolto, quindi le sue colonne sono vuote. {why}';
$ec_lang['lpn_scnres_flow_tip']='Il segno di una portata è il segno di direzione interno del risolutore. Non ha alcun uso al di fuori del risolutore, se non per mostrare qui se una portata ha cambiato direzione tra gli scenari.';
$ec_lang['lpn_scnres_stale']='Il ricalcolo automatico è disattivato, quindi i risultati sulla mappa e nel pannello Tabelle derivano da una soluzione precedente. Le colonne di {scenario} qui sono risolte dai dati correnti e possono differire da essi.';
$ec_lang['lpn_report_copy_html']='Copia HTML';
$ec_lang['lpn_demand_cats']='Categorie di richiesta';
$ec_lang['lpn_demand_total_tip']='Il totale delle richieste base di tutte le categorie di richiesta di questo nodo. Per modificare una categoria, apri il riquadro Categorie di richiesta.';
$ec_lang['lpn_when']='Passo di rapporto verificato';
$ec_lang['lpn_when_now']='Il passo di rapporto sullo schermo';
$ec_lang['lpn_when_hour']='Un passo di rapporto scelto';
$ec_lang['lpn_when_minp']='Il passo di rapporto con la pressione minima';
$ec_lang['lpn_when_all']='Ogni passo di rapporto, caso peggiore';
$ec_lang['lpn_when_step']='Passo di rapporto';
$ec_lang['lpn_when_run']='L\'intera simulazione';
$ec_lang['lpn_dur_option']='Un incendio di durata stabilita';
$ec_lang['lpn_dur_start']='Inizio dell\'incendio alle';
$ec_lang['lpn_dur_junction']='Nodo dell\'incendio';
$ec_lang['lpn_dur_junction_none']='Nessuno selezionato. Seleziona un nodo sulla mappa.';
$ec_lang['lpn_dur_junction_many']='Ne sono selezionati diversi. Seleziona un solo nodo sulla mappa.';
$ec_lang['lpn_dur_length']='Durata dell\'incendio';
$ec_lang['lpn_dur_length_tip']='Ore e minuti, ad esempio 2:00. La portata antincendio è la Portata antincendio richiesta, prelevata dall\'unico nodo selezionato sulla mappa dall\'ora di inizio per questa durata. L\'intera simulazione a periodo esteso viene eseguita su una copia della rete e confrontata con la stessa simulazione senza l\'incendio. L\'inizio e la durata devono essere multipli interi del passo temporale del modello. Il sistema si considera ripristinato quando, all\'ultimo passo di rapporto, nessun nodo si discosta di più di circa 0,14 psi (1 kPa) e nessuna vasca di più di circa 0,3 ft (0,1 m) dalla simulazione senza l\'incendio.';
$ec_lang['lpn_dur_no_junction']='Seleziona un nodo per l\'incendio.';
$ec_lang['lpn_dur_bad_time']='L\'inizio e la durata devono essere multipli interi del passo temporale del modello, {step}, e l\'incendio deve iniziare entro la simulazione.';
$ec_lang['lpn_dur_head']='Portata antincendio di {flow} al nodo {id}, da {start} a {end}.';
$ec_lang['lpn_dur_holds']='✓ Il nodo {id} mantiene almeno {pressure} durante l\'incendio, sopra la pressione residua di {residual}, alle {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Solo {delivered} della portata antincendio di {flow} viene erogata al nodo {id}, alle {time}, quindi la pressione residua non è una verifica di quell\'incendio.';
$ec_lang['lpn_dur_fails']='⚠ Il nodo {id} scende a {pressure} durante l\'incendio, sotto la pressione residua di {residual}, alle {time}.';
$ec_lang['lpn_dur_lowest']='La pressione minima in qualsiasi punto è {pressure}, al nodo {id}, alle {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Nessuna vasca si svuota.';
$ec_lang['lpn_dur_empties']='⚠ La vasca {id} si svuota alle {time}. Le pressioni da quel passo in poi non vengono lette.';
$ec_lang['lpn_dur_recovers']='✓ Il sistema si ripristina dopo l\'incendio: alle {time}, l\'ultimo passo di rapporto, nessun nodo differisce dalla simulazione senza l\'incendio di più di {pressure} e nessuna vasca di più di {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ Alle {time}, l\'ultimo passo di rapporto, la vasca {id} non è tornata al livello che avrebbe senza l\'incendio. La differenza è {level}, contro una tolleranza di {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ Alle {time}, l\'ultimo passo di rapporto, il nodo {id} non è tornato alla pressione che avrebbe senza l\'incendio. La differenza è {pressure}, contro una tolleranza di {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='L\'incendio dura fino alla fine della simulazione, quindi il ripristino dopo di esso non viene valutato.';
$ec_lang['lpn_dur_recovery_cut']='La simulazione si è fermata prima della sua fine, quindi il ripristino dopo l\'incendio non viene valutato.';
$ec_lang['lpn_dur_col_pressure']='Pressione al nodo dell\'incendio';
$ec_lang['lpn_dur_col_nofire']='Pressione senza l\'incendio';
$ec_lang['lpn_dur_col_low']='Livello minimo raggiunto';
$ec_lang['lpn_col_level']='Livello';
$ec_lang['lpn_dur_col_margin']='Sopra la profondità minima dell\'acqua';
$ec_lang['lpn_dur_col_drop']='Calo dall\'inizio';
$ec_lang['lpn_dur_col_end']='Livello alla fine';
$ec_lang['lpn_dur_col_end_nofire']='Livello alla fine senza l\'incendio';
$ec_lang['lpn_crit_col_hours']='Ore sotto il minimo';
$ec_lang['lpn_crit_col_stopped']='Simulazione fermata a';
$ec_lang['lpn_crit_col_empty']='Svuotamento della vasca';
$ec_lang['lpn_ds_run_note']='Valutato sull\'intera simulazione, a ogni passo di rapporto.';
$ec_lang['lpn_ds_limit_at']='Passo di rapporto limitante: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ Con una scala della richiesta di {m}, una vasca si svuota alle {time}.';
$ec_lang['lpn_ds_lowest_at_time']='Con una scala della richiesta di {m}, la pressione minima è {pressure}, al nodo {id}, alle {time}.';
$ec_lang['lpn_crit_run_note']='Ogni interruzione è stata simulata sull\'intera simulazione ({n} passi di rapporto).';
$ec_lang['lpn_ff_working_steps']='In corso: passo di rapporto {step} di {steps}, nodo {done} di {total}.';
$ec_lang['lpn_ff_col_hour']='Passo di portata minima';
$ec_lang['lpn_ds_col_hour']='Passo di pressione minima';
$ec_lang['lpn_ff_no_steps']='Una vasca si svuota alle {time}, prima che il primo passo di rapporto potesse essere verificato, quindi nessun passo è stato verificato.';
$ec_lang['lpn_ff_tank_empties']='Una vasca si svuota alle {time}; i passi da quel momento in poi non sono stati verificati.';
$ec_lang['lpn_crit_col_lowest_tip']='Letta solo prima che una vasca si svuoti. Dopo quel passo, i nodi rimasti senza una sorgente riportano pressioni prive di significato; la colonna Svuotamento della vasca indica il passo.';
$ec_lang['lpn_crit_empty_note']='Le pressioni minime sono lette prima che una vasca si svuoti. I Nodi sotto il minimo includono quelli rimasti senza una sorgente da quel passo in poi.';
$ec_lang['lpn_ff_at_step']='Verificato al passo di rapporto {time}.';
$ec_lang['lpn_ff_at_minp']='Verificato alle {time}, il passo di rapporto con la pressione minima tra i nodi verificati.';
$ec_lang['lpn_ff_at_all']='Il peggiore di {n} passi di rapporto. Ogni riga mostra il passo con la portata disponibile più bassa per quel nodo.';
$ec_lang['lpn_ff_col_more']='Quanti altri';
$ec_lang['lpn_crit_col_unserved_peak']='Massima richiesta non servita';
$ec_lang['lpn_file_import_dxfnet']='File DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='Crea un nuovo progetto da un file DXF esportato da questa pagina. I blocchi e le polilinee sui layer che iniziano con C-WATR-MODL- vengono letti con i loro attributi. Tutto il resto nel disegno viene elencato e non letto.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Questi layer non iniziano con {prefix}, quindi nulla su di essi è stato letto.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Questi nomi di layer iniziano con {prefix} ma non sono seguiti da un codice di elemento che questa pagina scrive (NODE, LINK, RESV, TANK, PUMP, VALV o CUST) e poi da un\'alternativa, quindi nulla su di essi è stato letto.';
$ec_lang['lpn_dxfnet_note_alternative']='Questi layer appartengono a un\'alternativa diversa da {alt}, quella che è stata letta, quindi nulla su di essi è stato letto.';
$ec_lang['lpn_dxfnet_note_alt_read']='Il disegno non ha un\'alternativa BASE. È stata letta l\'alternativa {alt}.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Queste pompe indicano un ID di curva che un\'altra pompa usa con punti diversi. È stata mantenuta la prima curva.';
$ec_lang['lpn_dxfnet_note_shapes']='Questi layer contengono Figure, che questa importazione non legge. Per esse usa Importa, Figure, File DXF.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Queste entità non sono di un tipo che questa importazione legge sul loro layer, e non sono state importate.';
$ec_lang['lpn_dxfnet_note_paper_space']='Entità nello spazio carta non lette: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Questi tag di attributo non sono tra quelli che questa pagina scrive per il loro blocco, e i loro valori non sono stati importati.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Questi blocchi non sono il blocco che questa pagina scrive per il loro layer, e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_bad_id']='Questi elementi hanno un ID vuoto, più lungo di 31 caratteri, oppure contenente uno spazio, un punto e virgola o virgolette, e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_dup_id']='Questi ID sono indicati da più di un elemento dello stesso tipo. È stato importato solo il primo.';
$ec_lang['lpn_dxfnet_note_no_position']='Questi blocchi non hanno una posizione utilizzabile e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Queste polilinee non hanno al centro un blocco che indichi l\'ID e le proprietà del collegamento, e non sono state importate.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Questi blocchi di collegamento non hanno una polilinea che passi per il loro centro, e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Queste linee di servizio terminano dove non c\'è un blocco cliente, e non sono state importate.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Questi collegamenti hanno un estremo in cui due nodi si trovano nello stesso punto, quindi non si può stabilire a quale nodo il collegamento termini, e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Questi collegamenti hanno un estremo in cui non c\'è alcun nodo, e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_end_loop']='Questi collegamenti iniziano e finiscono nello stesso nodo, e non sono stati importati.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Queste pompe non indicano alcuna curva del carico, quindi Calcola non darà i risultati originali finché a ciascuna non verrà assegnata una curva.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Il file read-me indica un sistema di coordinate che questa pagina non conosce, quindi il disegno è stato aperto come griglia, senza una posizione su una mappa.';
$ec_lang['lpn_dxfnet_note_method']='La formula di perdita di carico non è nel file, quindi è stata assunta Hazen-Williams. I valori di scabrezza sono stati letti come C di Hazen-Williams.';
$ec_lang['lpn_dxfnet_note_geo_export']='Questo disegno è stato esportato da un progetto in latitudine e longitudine. Si apre in {crs}, in metri, nello stesso punto della mappa.';
$ec_lang['lpn_dxfnet_note_sections_read']='Le sezioni EPANET incorporate nel disegno sono state lette: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='Le sezioni EPANET incorporate nel disegno non hanno potuto essere lette come file EPANET, quindi nessuna è stata importata.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} nodi, serbatoi e vasche.';
$ec_lang['lpn_dxfnet_count_links']='{n} tubazioni, pompe e valvole.';
$ec_lang['lpn_dxfnet_count_customers']='{n} clienti.';
$ec_lang['lpn_dxfnet_held_custom']='proprietà personalizzate';
$ec_lang['lpn_dxfnet_held_text']='elementi Testo della mappa e posizioni delle etichette collocate a mano';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Il disegno indica queste unità, che questa pagina non conosce. Per esse sono state mantenute le unità in uso.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Il disegno indica le sue coordinate in {coord} e le sue lunghezze in {length}. Le coordinate sono state lette come {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Le linee di servizio di questi clienti non iniziano su una tubazione né in un nodo. I clienti sono stati collocati senza connessione.';
$ec_lang['lpn_dxfnet_note_not_held']='Un file DXF non contiene questi elementi, quindi nessuno è stato importato:';
$ec_lang['lpn_dxfnet_none']='Nulla è stato importato da {file}. Non contiene blocchi sui layer che iniziano con {prefix} che questa pagina possa leggere.';
$ec_lang['lpn_dxfnet_report_lead']='Ciò che non è stato letto, e ogni modifica fatta durante l\'importazione, è elencato qui sotto con il layer, il blocco o l\'ID interessato:';
$ec_lang['lpn_shapes_every_scenario']='Le Figure compaiono in ogni scenario.';
$ec_lang['lpn_shapes_this_scenario']='Le Figure compaiono solo in {scenario}.';
$ec_lang['lpn_library_import_every_scenario']='Ogni scenario può usarle.';
$ec_lang['lpn_menu_back']='Indietro';
$ec_lang['lpn_diag_valve_conflict']='Queste valvole di regolazione sono collegate tra loro in un modo che EPANET non consente, come due valvole riduttrici di pressione in serie. Inserisci una breve tubazione tra di esse:';
$ec_lang['lpn_diag_gpv_curve_order']='Le curve di perdita di carico di queste valvole di uso generale non possono essere lette: ogni portata deve essere maggiore della precedente, e una curva con un solo punto richiede una portata superiore a zero:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Queste valvole di uso generale hanno una curva di perdita di carico con un solo punto, quindi la loro perdita di carico è stata assunta proporzionale alla portata, passante per quel punto: {ids}';
$ec_lang['lpn_gis_title']='Livelli di sfondo da un server GIS';
$ec_lang['lpn_gis_unlocatable']='I livelli di sfondo richiedono un progetto collocato sulla Terra.';
$ec_lang['lpn_gis_kind']='Tipo di server';
$ec_lang['lpn_gis_kind_xyz']='URL dei tile';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Indirizzo del server';
$ec_lang['lpn_gis_wms_layers']='Nomi dei livelli WMS (separati da virgole)';
$ec_lang['lpn_gis_add']='Aggiungi livello';
$ec_lang['lpn_gis_menu']='Aggiungi livello…';
$ec_lang['lpn_gis_draw']='Mostra';
$ec_lang['lpn_gis_opacity']='Opacità';
$ec_lang['lpn_gis_note']='Aggiungere un livello invia l\'area sullo schermo, e il tuo indirizzo IP, al server che indichi. Aprire un progetto che contiene un livello li invia di nuovo.';
$ec_lang['lpn_gis_err_address']='L\'indirizzo del server deve iniziare con https://.';
$ec_lang['lpn_gis_err_template']='Un URL dei tile deve contenere {z}, {x} e {y}.';
$ec_lang['lpn_gis_err_layers']='Inserisci almeno un nome di livello WMS.';
$ec_lang['lpn_gis_err_mapserver']='Un indirizzo ArcGIS deve terminare con /MapServer.';
$ec_lang['lpn_gis_unreachable']='non raggiungibile';
$ec_lang['lpn_gis_failed']='{host} non ha restituito un\'immagine della mappa. Il suo livello non viene disegnato.';
$ec_lang['lpn_screenshot_no_gis']='Non è stato possibile includere un livello di sfondo da un server GIS.';
$ec_lang['lpn_export_holds_scenario']='Contiene solo lo scenario {scenario}.';
$ec_lang['lpn_export_holds_base']='Contiene solo lo scenario Base.';
$ec_lang['lpn_geojson_results_other']='Non sono inclusi risultati, perché i risultati sullo schermo appartengono allo scenario {scenario}.';
$ec_lang['lpn_survey_added_scenario']='I nodi sono stati aggiunti a {scenario}. In Base sono inattivi.';
$ec_lang['lpn_pane_pasted_scenario']='Questi valori sono valori personalizzati nello scenario {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Nuovi valori personalizzati ({n}).';
$ec_lang['lpn_run_of_scenario']='Risultati dello scenario {scenario}.';
$ec_lang['lpn_calib_scenario']='Confrontato con i risultati dello scenario {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Le alternative memorizzate in questo progetto non sono nel file.';
$ec_lang['lpn_export_confirm_title']='Esporta {format}';
$ec_lang['lpn_noscn_lead']='Questo progetto ha {n} scenari, ma {format} non ha scenari né alternative.';
$ec_lang['lpn_noscn_fmt_inp']='un file EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='un file GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='un file DXF';
$ec_lang['lpn_export_goes_scenario']='Esportazione dello scenario "{scenario}" con un nome di file univoco.';
$ec_lang['lpn_export_goes_base']='Esportazione dello scenario Base.';
$ec_lang['lpn_export_receipt_heading']='Esportato {file} da {scenario} di {project}.';
$ec_lang['lpn_export_receipt_note']='Questa è un\'esportazione, non un salvataggio: questo progetto non è collegato al file.';
$ec_lang['lpn_dxf_exported_geo_tail']='Le sue coordinate sono {crs}, in metri, non latitudine e longitudine.';
$ec_lang['lpn_field_auto_length']='Lunghezza automatica';
$ec_lang['lpn_edit_pipetypes']='Modifica tipi…';
$ec_lang['lpn_edit_fittings']='Modifica raccordi…';
$ec_lang['lpn_edit_curves']='Modifica curve…';
$ec_lang['lpn_field_tank_level_short']='Profondità iniziale';
$ec_lang['lpn_field_tank_minlevel_short']='Profondità minima';
$ec_lang['lpn_field_tank_maxlevel_short']='Profondità massima';
$ec_lang['lpn_field_active_short']='Attivo';
$ec_lang['lpn_field_cv_short']='Valvola di ritegno';
$ec_lang['lpn_field_km_short_tip']='Coefficiente di perdita concentrata (locale), k: il carico perso nei raccordi e nelle curve lungo la tubazione, come multiplo dell\'altezza cinetica.';
$ec_lang['lpn_field_km_fittings_tip']='Coefficiente di perdita concentrata (locale), k: la somma dei coefficienti dell\'elenco di raccordi scelto sopra. Scegli "Nessun elenco di raccordi scelto" per digitare un valore.';
$ec_lang['lpn_field_valve_km_short_tip']='Coefficiente di perdita concentrata (locale), k: la perdita attraverso il corpo della valvola quando la valvola è completamente aperta, come multiplo dell\'altezza cinetica, in aggiunta a qualsiasi perdita dovuta alla regolazione della valvola. Usa 0 per ignorarla.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Coefficiente di reazione nella massa: la velocità di reazione nel corpo dell\'acqua in questa tubazione (vedi la Guida di EPANET). Un numero negativo fa decadere la sostanza e uno positivo la fa aumentare. Vuoto significa usare il coefficiente impostato per l\'intera rete in Impostazioni, Calcolo, Qualità.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Coefficiente di reazione alla parete: la velocità di reazione alla parete di questa tubazione (vedi la Guida di EPANET). Un numero negativo fa decadere la sostanza. Vuoto significa usare il coefficiente impostato per l\'intera rete in Impostazioni, Calcolo, Qualità.';
$ec_lang['lpn_reaction_tank_short_tip']='Coefficiente di reazione: la velocità di reazione nell\'acqua contenuta in questa vasca, in 1/giorno. Un numero negativo fa decadere la sostanza e uno positivo la fa aumentare. Vuoto significa usare il coefficiente di reazione nella massa impostato per l\'intera rete in Impostazioni, Calcolo, Qualità.';
$ec_lang['lpn_field_tank_level_short_tip']='Profondità iniziale: la profondità dell\'acqua nella vasca all\'inizio della simulazione, misurata a partire dal fondo della vasca.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Profondità minima: la profondità minima ammessa dell\'acqua nella vasca, misurata a partire dal fondo della vasca.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Profondità massima: la profondità massima ammessa dell\'acqua nella vasca, misurata a partire dal fondo della vasca.';
$ec_lang['lpn_field_auto_length_tip']='Lunghezza automatica: quando selezionata, la lunghezza è misurata lungo il pendio: lungo la linea disegnata, tenendo conto del dislivello tra le due quote delle estremità, e segue il disegno quando un nodo viene spostato o cambia la quota di un\'estremità. Deseleziona la casella per digitare una lunghezza tua.';
$ec_lang['u_millifeet']='millipiedi';
$ec_lang['lpn_pane_paste_text_no_words']='Riga {row}: un nuovo Testo richiede le sue parole.';
$ec_lang['lpn_field_tank_minvol']='Volume minimo';
$ec_lang['lpn_field_tank_minvol_tip']='Il volume d\'acqua nella vasca alla sua profondità minima, nell\'unità di volume, per una vasca con il fondo inclinato o curvo; 0 usa il diametro della vasca e la profondità minima, e una curva del volume lo sostituisce.';
$ec_lang['lpn_field_tank_overflow']='Può tracimare';
$ec_lang['lpn_field_tank_overflow_tip']='Scegli Sì per lasciare che una vasca piena scarichi ciò che non riesce a contenere, così la tubazione che vi entra resta aperta. Scegli No per chiudere la tubazione che entra in una vasca piena. Solo una simulazione estesa nel tempo usa questa impostazione.';
$ec_lang['lpn_popup_boxtitle_of']='Proprietà: {asset}';
$ec_lang['lpn_ovm_push_ask']='Spostare questo valore personalizzato fino a {target}?';
$ec_lang['lpn_ovm_push_others']=' I {n} scenari che lo ereditano cambieranno.';
$ec_lang['lpn_ovm_push_ask_cur']='Spostare questo valore personalizzato verso l\'alto? Valore attuale in {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Sposta questo valore personalizzato verso l\'alto';
$ec_lang['lpn_export_table_scn_keeps']='Con Tutti scelto, il file contiene un foglio per ciascuno scenario. Gli scenari padre, le alternative e l\'ereditarietà non sono nel file.';
$ec_lang['lpn_contour_follows']='Usa le impostazioni del progetto "{link}".';
$ec_lang['lpn_contour_none_note']='Nulla da tracciare: "Colora i nodi in base a" è impostato su "Nessun colore".';
$ec_lang['lpn_file_export_item_wtg']='File .wtg…';
$ec_lang['lpn_file_export_wtg_tip']='Scarica questa rete come progetto .wtg: un file .wtg e il suo database .wtg.sqlite, insieme in un unico file .zip.';
$ec_lang['lpn_wtg_export_lost_lead']='Questa esportazione non scrive ancora quanto segue:';
$ec_lang['lpn_wtg_export_lost_quality']='Qualità dell\'acqua: l\'analisi, le reazioni, le sorgenti e la miscelazione nelle vasche.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Un modello del prezzo dell\'energia che il progetto non definisce.';
$ec_lang['lpn_wtg_export_lost_rules']='Controlli basati su regole che non sono scritti (regole {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Controlli su una pressione di nodo o su un\'altra condizione (collegamenti {ids}). Ciascuno è scritto come gli orari fissi dell\'orologio ai quali la simulazione EPANET ha aperto o chiuso il collegamento.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Modello di miscelazione della vasca (vasche {ids}). Le vasche sono scritte come completamente miscelate.';
$ec_lang['lpn_wtg_export_lost_positions']='Le vere posizioni sulla mappa. Gli elementi sono collocati in piedi a un\'unica scala, quindi il disegno conserva la sua forma ma non la sua ubicazione.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Moltiplicatore della richiesta {value}, come impostazione. Ogni richiesta è scritta già moltiplicata per esso.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Modello di richiesta {value} (analisi a richiesta dipendente dalla pressione). Non è scritto, quindi una simulazione usa le richieste come indicate.';
$ec_lang['lpn_wtg_export_lost_texts']='I Testi sulla mappa.';
$ec_lang['lpn_wtg_export_lost_backdrop']='L\'immagine di sfondo.';
$ec_lang['lpn_wtg_export_t_layout']='Il modello di esportazione non corrisponde alla struttura dei file che questa esportazione scrive.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='La valvola {id} non ha una curva di perdita di carico in questo progetto.';
$ec_lang['lpn_wtg_export_t_vol_range']='La curva del volume della vasca {id} non copre l\'intervallo di profondità dell\'acqua della vasca.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Il serbatoio {id} indica un modello di carico che questo progetto non definisce.';
$ec_lang['lpn_wtg_export_t_vol_missing']='La vasca {id} indica una curva del volume che questo progetto non definisce.';
$ec_lang['lpn_wtg_export_t_asset_kind']='L\'elemento {id} è di un tipo che questa esportazione non scrive.';
$ec_lang['lpn_wtg_export_t_offline']='La prima volta, l\'esportazione richiede una connessione a questo sito, per caricare il modello, il motore del database e il motore EPANET. Controlla la connessione e riprova.';
$ec_lang['lpn_wtg_export_t_integrity']='I file non hanno superato un controllo di integrità dopo essere stati scritti, quindi non sono stati offerti per il download.';
$ec_lang['lpn_wtg_export_no_empty']='Questo progetto non ha nodi, quindi non c\'è nulla da esportare.';
$ec_lang['lpn_wtg_export_no_units']='Questa rete non può essere scritta: la sua unità di portata è {unit}, e solo gpm è scritta.';
$ec_lang['lpn_wtg_export_no_headloss']='Questa rete non può essere scritta: è scritta solo la formula di perdita di carico di Hazen-Williams, e questo progetto usa {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Questa rete non può essere scritta: le pompe {ids} non hanno una curva di carico a tre punti o a un punto. Una pompa a potenza costante, o una curva di carico con un altro numero di punti, non è scritta.';
$ec_lang['lpn_wtg_export_refused']='Questo progetto non può essere scritto come progetto .wtg: {detail}';
$ec_lang['lpn_wtg_export_working']='Scrittura del progetto .wtg…';
$ec_lang['lpn_wtg_export_failed']='Il progetto .wtg non è stato scritto: {detail}';
$ec_lang['lpn_wtg_export_exported']='Esportato {zip}, che contiene {wtg} e {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Decomprimi il file .zip in un\'unica cartella, poi apri il file .wtg.';
$ec_lang['lpn_wtg_export_left_out']='Non scritto: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Questi ID di modello sono definiti in più di un punto di questo file. EPANET accoda i moltiplicatori successivi al primo, quindi ciascuno è un unico modello, e questa pagina lo legge allo stesso modo. Ogni voce indica le righe in cui iniziano i suoi moltiplicatori.';
$ec_lang['lpn_inp_drop_dup_curve']='Questi ID di curva sono definiti in più di un punto di questo file. EPANET accoda i punti successivi al primo, quindi ciascuno è un\'unica curva, e questa pagina la legge allo stesso modo. Ogni voce indica le righe in cui iniziano i suoi punti.';
$ec_lang['lpn_inp_dup_pattern_entry']='Modello {id} (righe {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Curva {id} (righe {lines})';
$ec_lang['lpn_inp_dup_and']=' e ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Questi commenti alla fine delle righe di controllo non sono stati importati, perché quei controlli non sono stati importati. Ogni controllo che si poteva importare lo è stato.';
$ec_lang['lpn_inp_drop_quality_options']='Questo file indica le opzioni di qualità dell\'acqua di EPANET: l\'opzione Quality, che indica il tipo di analisi della qualità dell\'acqua, e due impostazioni che accompagnano una sostanza chimica, Diffusivity e Quality tolerance. Tutte e tre sono conservate e usate. L\'età dell\'acqua, la traccia sorgente e un\'analisi chimica sono tutte calcolate qui, e le due impostazioni chimiche sono usate quando si calcola un\'analisi chimica. Tutte sono riscritte se salvi un file EPANET.';
$ec_lang['lpn_inpalt_lead']='Questo file cambia dei valori nelle categorie seguenti. Per ogni categoria, scegli l\'alternativa che riceve i suoi valori.';
$ec_lang['lpn_inpalt_base_note']='Ogni scenario eredita l\'alternativa Base, quindi sceglierla cambia i valori in ogni scenario.';
$ec_lang['lpn_inpalt_heading']='Alternativa per {category}';
$ec_lang['lpn_inpalt_own']='Alternativa propria di {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, usata anche da {scenarios}';
$ec_lang['lpn_inpalt_more']='e altri ({n})';
$ec_lang['lpn_inpalt_new']='Una nuova alternativa, figlia di {parent}';
$ec_lang['lpn_inpalt_name']='Nome della nuova alternativa';
$ec_lang['lpn_inpalt_base']='L\'alternativa Base';
$ec_lang['lpn_inpalt_receipt']='Alternative che hanno ricevuto i valori: {list}';
$ec_lang['lpn_inpalt_cancelled']='Non è stato cambiato nulla.';
$ec_lang['lpn_settings_row_contour_show']='Mostra tracciato a curve di livello';
$ec_lang['lpn_settings_viscosity']='Viscosità';
$ec_lang['lpn_settings_viscosity_tip']='EPANET legge un valore superiore a 0,001 come rapporto rispetto alla viscosità dell\'acqua a 20 gradi Celsius, e un valore pari o inferiore a 0,001 come la viscosità cinematica stessa, in ft²/s per le unità di portata US e in m²/s per le unità di portata SI. Cambia il risultato solo con il metodo di Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='Imposta i colori dei nodi in base a questa proprietà. Il tracciato a curve di livello usa la stessa proprietà.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Imposta i colori dei nodi, del tracciato a curve di livello e della sua legenda.';
$ec_lang['lpn_time_epanet_fallback']='Il risolutore EPANET non ha potuto essere caricato, quindi questa rete è stata calcolata con il risolutore integrato.';
$ec_lang['lpn_time_epanet_fallback_why']='Il risolutore integrato ha calcolato questa rete, perché il risolutore EPANET non ha potuto essere usato. {reason}';
$ec_lang['lpn_settings_solver']='Risolutore';
$ec_lang['lpn_quality_diffusivity']='Diffusività';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET legge un valore superiore a 0,0001 come rapporto rispetto alla diffusività del cloro nell\'acqua, e un valore pari o inferiore a 0,0001 come la diffusività stessa, in ft²/s per le unità di portata US e in m²/s per le unità di portata SI. Vuoto usa il valore predefinito di EPANET, 1,0.';
$ec_lang['lpn_library_import_comments']='Righe di commento copiate con le voci importate: {n}';
$ec_lang['lpn_library_import_comments_left']='Righe di commento lasciate fuori perché la voce sotto ciascuna è stata saltata, o perché non le segue nulla: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='I Testi ({n}) di questo progetto contengono un punto e virgola, ed EPANET taglia un Testo al primo punto e virgola. Ciascuno è scritto per intero nel file, ed EPANET leggerà solo la parte prima del punto e virgola.';
$ec_lang['lpn_library_comment_add']='Aggiungi un commento';
$ec_lang['lpn_library_comment']='Commento';
$ec_lang['lpn_library_move_top']='Sposta in cima';
$ec_lang['lpn_library_move_bottom']='Sposta in fondo';
$ec_lang['lpn_library_move_group']='Sposta la voce selezionata';
$ec_lang['lpn_library_move_tip']='Sposta la voce selezionata. Fai clic su una voce per selezionarla. L\'ordine è salvato con il progetto.';
$ec_lang['lpn_library_move_tip_controls']='Quando due controlli cambiano lo stesso collegamento nello stesso momento, viene applicato il controllo più vicino al fondo dell\'elenco.';
$ec_lang['lpn_library_move_tip_rules']='Quando due regole richiedono azioni in conflitto sullo stesso collegamento, viene applicata la regola con il numero PRIORITY più alto, e a parità di PRIORITY viene applicata la regola più vicina alla cima dell\'elenco.';
$ec_lang['lpn_library_move_tip_none']='L\'ordine non cambia una simulazione.';
$ec_lang['lpn_guide_lib_order_none']='L\'ordine degli elenchi di modelli, curve, tipi di tubazione e raccordi non cambia mai una simulazione.';
$ec_lang['lpn_engine_native_used']='Risolto con il risolutore integrato.';
$ec_lang['lpn_engine_epanet_used']='Risolto con il risolutore EPANET.';
$ec_lang['lpn_diag_rules_refused']='EPANET non accetta queste regole. Una clausola di ciascuna non è valida per l\'elemento a cui si riferisce, oppure indica un valore che non può essere letto. Correggile o eliminale:';
$ec_lang['lpn_diag_control_refused']='EPANET non accetta i controlli su questi collegamenti, perché un controllo non può agire su una valvola di ritegno, un\'impostazione numerica non può controllare una valvola di uso generale, e l\'impostazione di una tubazione o di una pompa non può essere negativa. Correggi o elimina i controlli su:';
$ec_lang['lpn_diag_rule_step_refused']='Le regole richiedono un passo temporale idraulico di almeno 10 secondi. EPANET valuta le regole a un decimo del passo temporale idraulico, in secondi interi, e un risultato di 0 non può essere calcolato. Aumenta il passo temporale idraulico o elimina le regole.';
$ec_lang['lpn_diag_speed_pattern_refused']='Queste pompe usano un modello di velocità che non esiste o che contiene un valore negativo. Un modello di velocità deve esistere e contenere valori pari o superiori a 0:';
$ec_lang['lpn_diag_tank_curve_refused']='Le curve del volume di queste vasche non possono essere usate. Una curva richiede almeno due punti, con ogni livello maggiore del precedente, e un intervallo che va dal livello minimo al livello massimo della vasca:';
$ec_lang['lpn_diag_tank_levels_refused']='Il livello iniziale di queste vasche non è compreso tra il livello minimo e il livello massimo:';
$ec_lang['lpn_diag_quality_refused']='EPANET non accetta questi dati di qualità dell\'acqua: un tipo di sorgente, un modello della sorgente o un modello di miscelazione che non esiste, un passo temporale della qualità di 0 secondi (un passo temporale idraulico inferiore a 10 secondi senza un passo temporale della qualità indicato), oppure un file EPANET-MSX che non può essere letto. Correggi:';
$ec_lang['lpn_diag_energy_refused']='EPANET non accetta questi dati di energia: un prezzo o un costo per la potenza impegnata negativo, un rendimento pari o inferiore a 0, un modello del prezzo che non esiste, oppure una curva del rendimento le cui portate non aumentano. Correggi:';
$ec_lang['lpn_diag_builtin_stopped']='Il risolutore integrato si è fermato, quindi la simulazione non ha risultati. Per calcolare questa rete con il risolutore EPANET, cambia l\'impostazione in Impostazioni, Calcolo, Risolutore.';
$ec_lang['lpn_diag_builtin_stopped_at']='Il risolutore integrato si è fermato a {time}, quindi la simulazione non ha risultati. Per calcolare questa rete con il risolutore EPANET, cambia l\'impostazione in Impostazioni, sotto Calcolo, Risolutore.';
$ec_lang['lpn_diag_builtin_error']='Si è verificato un errore nel risolutore integrato: {message}';
$ec_lang['lpn_velocity_warn']='⚠ La velocità nella tubazione {id} è {velocity} a {time}, sopra il limite.';
$ec_lang['lpn_velocity_warn_steady']='⚠ La velocità nella tubazione {id} è {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Altre tubazioni sopra {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Limite di avviso della velocità';
$ec_lang['lpn_settings_velocity_limit_tip']='La velocità oltre la quale una simulazione segnala la tubazione con la velocità più alta e quante altre tubazioni la superano. Vuoto usa il valore predefinito. Zero disattiva l\'avviso.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET non accetta questi limiti della richiesta dipendente dalla pressione: la Pressione richiesta deve superare la Pressione minima di almeno {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='Tubazione virtuale';
$ec_lang['lpn_tool_add_virtual_tip']='Collega due nodi con una tubazione virtuale, che non ha lunghezza, volume, velocità né perdita di carico. Seleziona un nodo iniziale e poi un nodo finale.';
$ec_lang['lpn_tool_add_pumpplus']='Pompa+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Aggiunge in un punto una pompa, il suo nodo a monte e il suo nodo a valle. Indica un punto sulla mappa, oppure indica una tubazione per dividerla e collocare la pompa nel punto di taglio.';
$ec_lang['lpn_mode_add_pumpplus']='Modalità: Aggiungi Pompa+. Indica un punto sulla mappa per aggiungere una pompa con il suo nodo a monte e il suo nodo a valle, oppure indica una tubazione per dividerla e collocare la pompa nel punto di taglio. Premi Esc o passa alla modalità Seleziona per terminare.';
$ec_lang['lpn_tool_add_valveplus']='Valvola+';
$ec_lang['lpn_tool_add_valveplus_tip']='Aggiunge in un punto una valvola, il suo nodo a monte e il suo nodo a valle. Indica un punto sulla mappa, oppure indica una tubazione per dividerla e collocare la valvola nel punto di taglio.';
$ec_lang['lpn_mode_add_valveplus']='Modalità: Aggiungi Valvola+. Indica un punto sulla mappa per aggiungere una valvola con il suo nodo a monte e il suo nodo a valle, oppure indica una tubazione per dividerla e collocare la valvola nel punto di taglio. Premi Esc o passa alla modalità Seleziona per terminare.';
$ec_lang['lpn_tool_add_well']='Pozzo';
$ec_lang['lpn_tool_add_well_tip']='Aggiunge un pozzo in un punto: il suo serbatoio di falda, la valvola di abbassamento, il nodo della pompa, la pompa e il nodo di mandata. Indica un punto sulla mappa, oppure indica una tubazione per dividerla e collocare il pozzo nel punto di taglio. La Descrizione e il Tag di un Pozzo sono quelli del suo nodo di mandata, il nodo che condivide l\'ID del Pozzo.';
$ec_lang['lpn_mode_add_well']='Modalità: Aggiungi Pozzo. Indica un punto sulla mappa per aggiungere un pozzo con il suo serbatoio di falda, la valvola di abbassamento, il nodo della pompa, la pompa e il nodo di mandata, oppure indica una tubazione per dividerla e collocare il pozzo nel punto di taglio. Premi Esc o passa alla modalità Seleziona per terminare.';
$ec_lang['lpn_tool_add_welltank']='Pozzo con vasca';
$ec_lang['lpn_tool_add_welltank_tip']='Aggiunge un pozzo con una vasca: un pozzo, un raccordo a T e una vasca, ciascuno in un punto da te indicato e collegati da tubazioni. La pompa del pozzo può essere comandata dal livello della vasca. Indica prima il pozzo, sulla mappa o su una tubazione da dividere, poi il raccordo a T, poi la vasca. La Descrizione e il Tag di un Pozzo sono quelli del suo nodo di mandata, il nodo che condivide l\'ID del Pozzo.';
$ec_lang['lpn_mode_add_welltank']='Modalità: Aggiungi Pozzo con vasca. Indica un punto sulla mappa per il pozzo, oppure indica una tubazione per dividerla e collocare il pozzo nel punto di taglio. Poi indica il raccordo a T e la vasca. Premi Esc o passa alla modalità Seleziona per terminare.';
$ec_lang['lpn_tool_add_welltankp']='Pozzo con vasca in pressione';
$ec_lang['lpn_tool_add_welltankp_tip']='Aggiunge un pozzo con una vasca in pressione: un pozzo, un raccordo a T e una vasca a membrana, ciascuno in un punto da te indicato e collegati da tubazioni. La vasca poggia sul terreno alla quota del pozzo. Inserisci le pressioni di avvio e di arresto della pompa, la pressione a vasca vuota e il volume della vasca. Il pozzo ricava la curva del volume della vasca dalla legge di Boyle e i controlli della pompa dalle pressioni.';
$ec_lang['lpn_mode_add_welltankp']='Modalità: Aggiungi Pozzo con vasca in pressione. Indica un punto sulla mappa per il pozzo, oppure indica una tubazione per dividerla e collocare il pozzo nel punto di taglio. Poi indica il raccordo a T e la vasca. Premi Esc o passa alla modalità Seleziona per terminare.';
$ec_lang['lpn_welltankp_tank_prompt']='Ora indica la vasca in pressione: un punto sulla mappa. Premi Esc per terminare con il pozzo e il suo raccordo a T.';
$ec_lang['lpn_welltankp_tank_refused']='Una vasca in pressione viene creata ex novo. Indica un punto sulla mappa, non una vasca esistente.';
$ec_lang['lpn_welltank_tee_prompt']='Ora indica il raccordo a T: un nodo, un punto su una tubazione o il punto del pozzo stesso. Premi Esc per terminare con il solo pozzo.';
$ec_lang['lpn_welltank_tank_prompt']='Ora indica la vasca: una vasca o un punto sulla mappa. Premi Esc per terminare con il pozzo e il suo raccordo a T.';
$ec_lang['lpn_welltank_tee_refused']='Il raccordo a T deve essere un nodo che non fa parte di un altro insieme. Indica di nuovo il raccordo a T.';
$ec_lang['lpn_welltank_tank_refused']='La vasca deve essere una vasca che non fa parte di un altro insieme. Indica di nuovo la vasca.';
$ec_lang['lpn_field_well_static']='Quota del livello statico dell\'acqua';
$ec_lang['lpn_field_well_static_tip']='Quota del livello statico dell\'acqua, la superficie della falda con la pompa ferma. Il serbatoio di falda e il nodo della pompa si trovano a questa quota.';
$ec_lang['lpn_well_identity_tip']='La Descrizione e il Tag di un Pozzo sono quelli del suo nodo di mandata, il nodo che condivide l\'ID del Pozzo.';
$ec_lang['lpn_well_drawdown_valve']='Valvola di abbassamento';
$ec_lang['lpn_well_drawdown_curve']='Curva di abbassamento';
$ec_lang['lpn_well_drawdown_curve_tip']='La curva nel riquadro Librerie che fornisce l\'abbassamento sotto la quota del livello statico dell\'acqua a ciascuna portata di pompaggio. È una curva della perdita di carico e comprende il punto 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='La curva nel riquadro Librerie che fornisce il carico aggiunto dalla pompa a ciascuna portata, sollevando dal livello di pompaggio (la quota del livello statico dell\'acqua meno l\'abbassamento). Più pompe possono usare la stessa curva, e modificarla lì cambia tutte le pompe.';
$ec_lang['lpn_assembly_explode_well_tip']='Separa questo insieme nel suo serbatoio, nella valvola di abbassamento, nel nodo valvola/pompa, nella pompa e nel nodo di mandata, che restano nella rete come elementi ordinari.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Separa questo insieme nel suo serbatoio, nella valvola di abbassamento, nel nodo valvola/pompa, nella pompa, nel nodo del raccordo a T/di collegamento, nella tubazione virtuale e nella vasca, che restano nella rete come elementi ordinari.';
$ec_lang['lpn_tool_cycle_to']='Premi di nuovo per passare a {forms}.';
$ec_lang['lpn_assembly_up_head']='Carico a monte';
$ec_lang['lpn_assembly_down_head']='Carico a valle';
$ec_lang['lpn_assembly_explode']='Scomponi';
$ec_lang['lpn_assembly_explode_tip']='Separa questo insieme nei suoi due nodi e nella sua pompa, che restano nella rete come elementi ordinari.';
$ec_lang['lpn_assembly_explode_valve_tip']='Separa questo insieme nei suoi due nodi e nella sua valvola, che restano nella rete come elementi ordinari.';
$ec_lang['lpn_mode_add_virtual']='Modalità: Aggiungi Tubazione virtuale. Seleziona un nodo iniziale e poi un nodo finale per collegarli con una tubazione senza lunghezza, volume, velocità né perdita di carico. Indica punti nello spazio vuoto tra i due per piegare la linea, oppure premi Esc per ricominciare. Passa alla modalità Seleziona per modificare o spostare elementi, etichette e Testi.';
$ec_lang['lpn_field_virtual_tip']='Una tubazione virtuale ha lunghezza, volume, tempo di percorrenza, velocità e perdita di carico pari a zero. Il diametro, la scabrezza, la perdita di carico concentrata e la lunghezza qui sotto non sono usati. Se viene azzerata, torna a essere una tubazione ordinaria.';
$ec_lang['lpn_field_virtual_length0']='Tubazione virtuale (lunghezza = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Righe aggiornate ({updated}). Righe aggiunte alla rete ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Righe aggiornate ({updated}). Righe aggiunte alla rete ({created}). Celle non modificate ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Righe in questo incollaggio ({n}). Righe il cui ID è già nella tabella ({old}): Incolla sostituirà i valori in quelle righe. Righe con un nuovo ID ({new}): Incolla le aggiungerà in fondo alla tabella. Fai clic su Incolla per fare entrambe le cose. Fai clic su Annulla per non cambiare nulla.';
$ec_lang['lpn_pane_paste_cols_past']='Colonne oltre la fine della tabella ({n}): non sono state incollate.';
$ec_lang['lpn_pane_paste_rows_past']='Righe oltre la fine della tabella ({n}): non sono state incollate.';
$ec_lang['lpn_field_dem_follow']='Segui DEM';
$ec_lang['lpn_field_dem_follow_tip']='Se la casella è spuntata, la Quota del terreno viene aggiornata dal DEM Mapbox quando il nodo è collocato o spostato e a ogni apertura del progetto. Digitare una Quota toglie la spunta a Segui DEM.';
$ec_lang['lpn_field_tank_initvol']='Volume iniziale';
$ec_lang['lpn_popup_pressure_tank']='Vasca in pressione {id}';
$ec_lang['lpn_guide_lib_cset_term']='Insiemi di controlli';
$ec_lang['lpn_guide_lib_cset_def']='<p>I controlli e le regole di un progetto sono conservati in insiemi di controlli. Ogni progetto inizia con un insieme, il primo insieme. In cima a <strong>Controlli</strong> e a <strong>Regole</strong>, la riga <strong>Insieme di controlli</strong> sceglie l\'insieme mostrato e modificato. Fai clic su <strong>Nuovo insieme</strong> per un insieme vuoto, oppure su <strong>Copia insieme</strong> per una copia di quello mostrato, che è il modo di creare un diverso regime di esercizio. <strong>Rinomina insieme</strong> ed <strong>Elimina insieme</strong> agiscono sull\'insieme mostrato. Il primo insieme può essere rinominato ma non eliminato.</p><p>Un controllo di avvio e arresto della pompa che un <strong>Pozzo</strong> scrive appartiene alla rete, quindi si applica in ogni insieme ed è elencato, in sola lettura, in ciascuno. L\'insieme usato da una simulazione è l\'impostazione <strong>Insieme di controlli</strong> in <strong>Impostazioni</strong>, <strong>Idraulica</strong>. Uno scenario può indicare il proprio, come qualsiasi impostazione, e <strong>Gestione dei valori personalizzati</strong> lo elenca. Uno scenario che non ne indica nessuno usa l\'insieme dello scenario da cui eredita, e Base usa il primo insieme a meno che ne indichi un altro. Eliminare un insieme lo cancella da ogni scenario che lo indicava. Un file .inp contiene un solo insieme di controlli, quindi l\'esportazione scrive l\'insieme usato dallo scenario aperto, e l\'importazione di un file .inp mette i suoi controlli nel primo insieme.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Tubazioni virtuali';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Una tubazione virtuale ha lunghezza, volume, tempo di percorrenza, velocità e perdita di carico pari a zero. Una tubazione è virtuale quando la sua casella <strong>Tubazione virtuale</strong> è selezionata o quando la sua <strong>Lunghezza</strong> è 0. <strong>Proprietà</strong> mostra allora <strong>Tubazione virtuale (lunghezza = 0)</strong>. Il risolutore integrato la tratta come un collegamento diretto e riporta la sua velocità come 0. EPANET non accetta una tubazione di lunghezza 0, quindi a EPANET e a un file .inp esportato viene data una tubazione sostitutiva lunga 0,01 m, larga il doppio della più grande tubazione ordinaria del progetto (1000 mm se non ce n\'è), con una nota ;VIRTUAL: che la riapre qui come tubazione virtuale. EPANET semplice legge la sostituta come una tubazione corta e larga.</p>';
$ec_lang['lpn_units_convert_q']='Convertire i dati inseriti da {old} a {new}?';
$ec_lang['lpn_units_keep']='Mantieni';
$ec_lang['lpn_units_convert_note']='Converti riscrive ogni numero nella nuova unità, arrotondato ai Decimali indicati; vuoto significa nessun arrotondamento. Mantieni lascia ogni numero come digitato e lo legge nella nuova unità. Annulla ripristina una conversione.';
$ec_lang['lpn_units_convert_drawn']='Le lunghezze delle tubazioni, i diametri delle vasche e il coefficiente di parete restano come digitati, perché il disegno è nell\'unità di Lunghezza. Il pulsante Mantieni reinterpreta quei numeri nella nuova unità. Per convertirli insieme al disegno, scegli File, Converti come.';
$ec_lang['lpn_units_length_stayed']='L\'unità di Lunghezza è rimasta {unit}.';
$ec_lang['lpn_field_pump_power']='Potenza della pompa';
$ec_lang['lpn_units_scn_settings']='Impostazioni personalizzate negli scenari';
$ec_lang['lpn_units_zero_warn']='⚠ Valori che verrebbero convertiti in 0: {n}.';
$ec_lang['lpn_morph_exploded']='Cambia tipo ha separato {ids} in elementi ordinari, come fa Scomponi. Annulla lo ripristina.';
$ec_lang['lpn_assembly_exploded']='{id} è stato separato in elementi ordinari. Annulla lo ripristina.';
$ec_lang['lpn_assembly_deleted']='{id} è stato eliminato con {parts}. Annulla lo ripristina.';
$ec_lang['lpn_edit_reverse']='Inverti direzione';
$ec_lang['lpn_reverse_off_tip']='Seleziona prima una tubazione, una pompa o una valvola.';
$ec_lang['lpn_reverse_none']='Seleziona prima almeno una tubazione, una pompa o una valvola.';
$ec_lang['lpn_reverse_done']='Collegamenti invertiti: {n}.';
$ec_lang['lpn_reverse_cv']='Valvole di ritegno che ora lasciano passare la portata nell\'altro verso: {n}.';
$ec_lang['lpn_reverse_skipped']='Non invertiti: {n} (parte di una Pompa+, di una Valvola+ o di un Pozzo).';
$ec_lang['lpn_pick_chooser_label']='Seleziona uno degli elementi qui';
$ec_lang['lpn_paste_skip_pattern']='Non incollati: {n} (il modello non è in questo progetto).';
$ec_lang['lpn_pgraph_which']='Di quale sottoelemento tracciare il grafico?';
$ec_lang['lpn_wtg_export_lost_scenario']='Lo scenario {ids} non è scritto: {value}';
$ec_lang['lpn_wtg_export_scn_root']='è una Base a sé, e sono scritti solo i figli di Base.';
$ec_lang['lpn_wtg_export_scn_nested']='sono scritti solo i figli di Base.';
$ec_lang['lpn_wtg_export_scn_switching']='le sue pompe e i suoi controlli commutano in momenti diversi da Base, e il file indica solo il programma di commutazione di Base.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Elementi aggiunti o rimossi';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Il numero di richieste, o un modello di richiesta';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Quota di una pompa o di una valvola';
$ec_lang['lpn_wtg_export_scn_what_file']='Impostazioni del progetto';
$ec_lang['lpn_wtg_export_scn_what_other']='Altre proprietà';
$ec_lang['lpn_wtg_export_scn_unreadable']='la sua rete non ha potuto essere letta.';
$ec_lang['lpn_wtg_export_scn_name']='il suo nome è già usato da uno scenario o da un\'alternativa nel file.';
$ec_lang['lpn_wtg_export_scn_layout']='il file modello non ha righe da copiare per esso, quindi non c\'è dove scriverlo.';
$ec_lang['lpn_wtg_export_scn_unsupported']='differisce da Base in proprietà che questa esportazione non scrive: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Uno scenario è scritto solo dove differisce da Base nel diametro delle tubazioni, nella scabrezza delle tubazioni, nella quota dei nodi o nella richiesta dei nodi.';
$ec_lang['lpn_wtg_export_scn_autolength']='cambia la quota dei nodi, e cambiano con essa le lunghezze delle tubazioni che seguono il disegno ({value}). Digita quelle lunghezze per scrivere questo scenario.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Lunghezza delle tubazioni che seguono il disegno';
$ec_lang['lpn_wtg_export_holds_children']='Contiene lo scenario Base e, come figli di Base, gli scenari ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Il file raggruppa queste pompe con nodi inesistenti, quindi il gruppo non è stato ripristinato. Gli altri nodi e le altre pompe sono stati importati come elementi semplici.';
$ec_lang['lpn_inp_drop_assembly_id']='Questi gruppi hanno lo stesso ID di un altro gruppo, quindi non sono stati ripristinati. I loro nodi e collegamenti sono stati importati come elementi semplici.';
$ec_lang['lpn_inp_drop_assembly_kind']='Questi gruppi fanno riferimento a un elemento che non è del tipo richiesto dal gruppo, come una pompa che non è una pompa o una vasca che non è una vasca, quindi non sono stati ripristinati. I loro nodi e collegamenti sono mantenuti come elementi semplici.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Queste righe ;ASSEMBLY non hanno una forma che questa pagina scrive, quindi nessun gruppo è stato ripristinato da esse.';
$ec_lang['lpn_inp_drop_well_tank']='Questi sono pozzi a punto singolo con una vasca, una forma che questa pagina non disegna più. Il loro serbatoio, la valvola di abbassamento, la pompa, il raccordo a T, la tubazione virtuale e la vasca sono mantenuti come elementi ordinari, e i controlli della pompa come controlli ordinari.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='L\'opzione Pattern di questo file fa riferimento a un modello che il file non definisce. EPANET non applica alcun modello a una richiesta che non ne indica uno, quindi quelle richieste sono costanti, e questa pagina fa lo stesso.';
$ec_lang['lpn_settings_elev_source_follow']='DEM Mapbox, con Segui DEM';
$ec_lang['lpn_follow_kept']='Il DEM Mapbox non è stato letto per questi nodi, che mantengono la propria quota: {ids}.';
$ec_lang['lpn_follow_unavailable']='Segui DEM richiede un progetto geografico e il DEM Mapbox, che qui non è disponibile.';
$ec_lang['lpn_follow_opened']='Quote aggiornate dal DEM Mapbox da Segui DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Intestazioni con unità diverse: {cols}. I numeri sono stati presi come digitati, nelle unità di questo progetto.';
$ec_lang['lpn_pane_paste_refs_unknown']='Modelli non presenti in questo progetto: {ids}. Quelle celle sono state lasciate invariate.';
$ec_lang['lpn_settings_control_set']='Insieme di controlli';
$ec_lang['lpn_settings_control_set_tip']='I controlli e le regole che questo scenario esegue. Gli insiemi di controlli si creano in Librerie, sotto Controlli.';
$ec_lang['lpn_ctlset_new']='Nuovo insieme';
$ec_lang['lpn_ctlset_new_tip']='Crea un insieme di controlli vuoto.';
$ec_lang['lpn_ctlset_new_prompt']='Nome del nuovo insieme di controlli.';
$ec_lang['lpn_ctlset_copy']='Copia insieme';
$ec_lang['lpn_ctlset_copy_tip']='Crea una copia dell\'insieme di controlli mostrato, per variarlo.';
$ec_lang['lpn_ctlset_copy_prompt']='Nome della copia dell\'insieme di controlli {name}.';
$ec_lang['lpn_ctlset_rename']='Rinomina insieme';
$ec_lang['lpn_ctlset_rename_tip']='Cambia il nome dell\'insieme di controlli mostrato. Gli scenari che lo usano seguono il nuovo nome.';
$ec_lang['lpn_ctlset_rename_prompt']='Nuovo nome per l\'insieme di controlli {name}.';
$ec_lang['lpn_ctlset_delete']='Elimina insieme';
$ec_lang['lpn_ctlset_delete_tip']='Elimina l\'insieme di controlli mostrato, con i suoi controlli e le sue regole.';
$ec_lang['lpn_ctlset_delete_first_tip']='Il primo insieme di controlli non può essere eliminato. Il suo nome può essere cambiato.';
$ec_lang['lpn_ctlset_delete_confirm']='Eliminare l\'insieme di controlli {name} e le righe di controlli e regole che contiene ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Questi scenari lo indicano e useranno invece l\'insieme da cui ereditano: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Un insieme di controlli richiede un nome.';
$ec_lang['lpn_ctlset_name_taken']='Esiste già un insieme di controlli di nome {name}.';
$ec_lang['lpn_ctlset_import']='Altri insiemi di controlli';
$ec_lang['lpn_ctlset_import_renamed']='Rinominati, perché questo progetto ha già un insieme con lo stesso nome: {names}.';
$ec_lang['lpn_ctlset_runs_note']='Lo scenario aperto usa {name}, non l\'insieme mostrato.';
$ec_lang['lpn_ctlset_load_renamed']='Questi insiemi di controlli avevano lo stesso nome di un altro insieme, quindi sono stati rinominati: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Nessun insieme di controlli si chiama {name}. L\'insieme usato dalla simulazione è {used}.';
$ec_lang['lpn_ctlset_import_made']='Il primo insieme di controlli nel file si chiama {name}. Questo progetto non ha un insieme con quel nome, quindi è stato importato come nuovo insieme.';
$ec_lang['lpn_field_pump_power_kw']='Potenza (kW)';
$ec_lang['lpn_field_pump_power_hp']='Potenza (hp)';
$ec_lang['lpn_field_pump_power_tip']='La potenza costante che la pompa cede all\'acqua a qualsiasi portata (l\'impostazione POWER di EPANET per una pompa). Cavalli vapore con le unità di portata USA, kilowatt altrimenti. Una pompa indica una potenza o una curva del carico; inserirne una cancella l\'altra.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Queste pompe indicano una potenza che non è un numero maggiore di zero. EPANET non accetta un file simile. Il testo è stato mantenuto come scritto, e le pompe vengono rifiutate quando la rete viene risolta finché non indichi una potenza o una curva del carico.';
$ec_lang['lpn_diag_pump_power_invalid']='La potenza di queste pompe non è un numero maggiore di zero. Indica una potenza maggiore di zero o scegli una curva del carico:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Queste pompe indicano sia una potenza sia una curva del carico. Come in EPANET, è stata mantenuta quella indicata per ultima e l\'altra è stata omessa.';
$ec_lang['lpn_crit_nosupply']='Rimasti senza alimentazione';
$ec_lang['lpn_diag_well_no_curve']='Questi pozzi richiedono una curva di abbassamento e una curva del carico della pompa. Scegli entrambe nel riquadro Proprietà di ciascun pozzo:';
$ec_lang['lpn_diag_well_levels']='Questi pozzi richiedono un livello di avvio della pompa inferiore al livello di arresto, entrambi compresi tra la profondità minima e massima della vasca. Correggili nel riquadro Proprietà di ciascun pozzo:';
$ec_lang['lpn_field_well_pump_on']='Avvio pompa sotto';
$ec_lang['lpn_field_well_pump_on_tip']='Profondità della vasca sotto la quale la pompa si avvia. Lascia vuoti entrambi i campi per nessun controllo automatico. Il pozzo scrive questo livello e il livello di arresto come due controlli sulla pompa, mostrati nel riquadro Librerie sotto Controlli.';
$ec_lang['lpn_field_well_pump_off']='Arresto pompa sopra';
$ec_lang['lpn_field_well_pump_off_tip']='Profondità della vasca sopra la quale la pompa si arresta. Deve essere maggiore del livello di avvio della pompa, ed entrambi devono essere compresi tra la profondità minima e massima della vasca.';
$ec_lang['lpn_field_well_pt_on_tip']='Pressione relativa sotto la quale la pompa si avvia. È memorizzata come carico di pressione (il livello della vasca) in un controllo della pompa nel riquadro Librerie sotto Controlli.';
$ec_lang['lpn_field_well_pt_off_tip']='Pressione relativa sopra la quale la pompa si arresta. Deve essere maggiore della pressione di avvio della pompa.';
$ec_lang['lpn_field_well_pt_empty']='Pressione a vasca vuota';
$ec_lang['lpn_field_well_pt_empty_tip']='Pressione relativa della carica d\'aria quando la vasca non contiene acqua, la precarica. Lascia vuoto per 2 psi sotto la pressione di avvio della pompa.';
$ec_lang['lpn_field_well_pt_volume']='Volume totale della vasca';
$ec_lang['lpn_field_well_pt_volume_tip']='Volume totale della vasca, acqua e aria insieme. La dimensione iniziale della vasca è 20 galloni (2,7 piedi cubi) o 76 litri (0,076 metri cubi), una dimensione comune per una singola abitazione. Il pozzo ricava la curva del volume della vasca da questo volume, dalle pressioni e dalla legge di Boyle, con la pressione atmosferica assunta pari a 14,7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='Carico di pressione di avvio della pompa';
$ec_lang['lpn_field_well_pt_off_head']='Carico di pressione di arresto della pompa';
$ec_lang['lpn_field_well_pt_head_tip']='La pressione di avvio o di arresto della pompa espressa come carico d\'acqua. È il livello della vasca, che attiva i controlli della pompa.';
$ec_lang['lpn_tank_associated']='Associata al Pozzo {id}. Cambia lì il volume e le proprietà di controllo.';
$ec_lang['lpn_diag_demand_pattern_refused']='Questi nodi fanno riferimento a un modello di richiesta che non esiste. Scegli un modello presente nella Libreria, oppure cancella il modello, nel riquadro Proprietà di ciascuno:';
