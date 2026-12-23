<?php

// Alh missing text declarations wilh falh back to English.

$ec_lang['u_depthFrac']='fração';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% incl./compr.';
$ec_lang['u_grade']='incl./compr.';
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
$ec_lang['u_s']='segundos (seg)';
$ec_lang['u_hr']='horas (h)';
$ec_lang['u_day']='dias (d)';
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
$ec_lang['menu_brand']='Calculadoras HawsEDC';
$ec_lang['menu_main_hydraulics']='Hidráulica';
$ec_lang['menu_help']='Ajuda';
$ec_lang['menu_libre']='Software Livre';
$ec_lang['template_welcome']='Deixe seus medos na porta. O amor é falado aqui. Você não está arruinando tudo. Aproveite também <a target="_blank" href="https://hawsedc.com/download.php">as ferramentas livres HawsEDC para AutoCAD</a>.';
$ec_lang['template_feedback']='Você consegue sugerir uma redação melhor para esta página, ou qualquer outra coisa? Quer ajudar ou aprender a criar ferramentas como estas? Por favor, entre em contato comigo.';
$ec_lang['template_printable_title']='Título imprimível';
$ec_lang['template_printable_subtitle']='Subtítulo imprimível';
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
$ec_lang['consent_body']='Podemos salvar um código aleatório neste navegador, para não contarmos você de novo? O código é gerado na hora, não diz nada sobre você nem sobre o seu dispositivo e não registra nada que você digite.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Calcula esta rede em cada horário hidráulico, do início ao fim do período.';
$ec_lang['consent_accept']='Aceitar desta vez';
$ec_lang['consent_accept_all']='Aceitar sempre';
$ec_lang['consent_decline']='Recusar sempre';
$ec_lang['consent_current_granted']='Você permitiu isso. Este navegador guarda um código aleatório para que possamos contá-lo.';
$ec_lang['consent_current_denied']='Você recusou isso. Não armazenamos nada para limitar o registro de visitas para este perfil de navegador.';
$ec_lang['consent_region_label']='Sua escolha sobre o código de contagem.';
$ec_lang['consent_settings_link']='Configurações de cookies';
$ec_lang['privacy_link']='Aviso de privacidade';
$ec_lang['terms_link']='Termos de uso';
$ec_lang['index_main_title']='Calculadoras de Engenharia Gratuitas Online';
$ec_lang['index_meta_desc_plain']='Calculadoras gratuitas de engenharia hidráulica para tubulações, canais, vertedouros e irrigação. Funcionam no navegador, offline, e estão disponíveis em 27 idiomas.';
$ec_lang['calc_set_units']='Definir unidades:';
$ec_lang['calc_set_units_tip']='Define a unidade de todos os campos de uma só vez. Não destrutivo: os números que você digitou continuam exatamente como estão, e cada um passa a ser lido na nova unidade. Um 6 continua sendo 6, mas agora significa 6 polegadas em vez de 6 milímetros.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Restaurar padrões';
$ec_lang['calc_defaults_confirm']='Restaurar calculadora aos valores padrão originais?';
$ec_lang['points_data_note']='(ou Copiar/Colar usando a área de dados)';
$ec_lang['points_data_heading']='Dados da calculadora<br />(use Copiar para ver o formato)';
$ec_lang['points_data_points_heading']='Dados dos pontos<br />(use Copiar para ver o formato)';
$ec_lang['points_data_copy']='Copiar';
$ec_lang['points_data_paste']='Colar';
$ec_lang['points_data_msg_line']='Nada foi colado. A linha {n} não pôde ser lida como uma estação e uma elevação.';
$ec_lang['points_data_msg_none']='Nada foi colado. Nenhum par de estação e elevação foi encontrado.';
$ec_lang['calc_inputs']='Entradas';
$ec_lang['calc_results']='Resultados';
$ec_lang['view_hide_line']='Ocultar esta linha';
$ec_lang['view_printable']='Versão Imprimível (recarregar/renovar para restaurar)';
$ec_lang['ec_name_label']='Salvar este cálculo:';
$ec_lang['ec_name_placeholder']='Nome';
$ec_lang['ec_name_tip']='Salva esses valores na URL para favoritos, recuperação do histórico e compartilhamento';
$ec_lang['calc_copy_link']='Copiar link';
$ec_lang['ec_related_calcs']='Calculadoras relacionadas:';
$ec_lang['calc_copy_link_done']='Copiado!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Perda de carga em tubulação por Darcy-Weisbach';
$ec_lang['dw_main_title']='Calculadora gratuita online de perda de carga em tubulação por Darcy-Weisbach';
$ec_lang['dw_main_desc']='Perda de carga em tubulação para diâmetro, rugosidade e vazão informados, por Darcy-Weisbach';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Altura de rugosidade absoluta, e, da parede da tubulação. Valores típicos: aço (novo) 0,046 mm, aço (usado) 0,15 mm, HDPE 0,003 mm, PVC/uPVC 0,0015 mm, concreto 0,3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s para água limpa a 20°C">Viscosidade cinemática, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Viscosidade cinemática, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s para água limpa a 20°C';
$ec_lang['dw_reynolds_number']='Número de Reynolds, Re';
$ec_lang['dw_flow_regime']='Regime de escoamento';
$ec_lang['dw_regime_laminar']='laminar';
$ec_lang['dw_regime_transitional']='de transição';
$ec_lang['dw_regime_turbulent']='turbulento';
$ec_lang['dw_friction_factor_method']='Método do fator de atrito';
$ec_lang['dw_friction_factor']='Fator de atrito, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Perda de carga em tubulação por Hazen-Williams';
$ec_lang['hw_main_title']='Calculadora gratuita online de perda de carga em tubulação por Hazen-Williams';
$ec_lang['hw_main_desc']='Perda de carga em tubulação para diâmetro, coeficiente C e vazão informados, por Hazen-Williams';
$ec_lang['hw_hgl_1']='LP a jusante';
$ec_lang['hw_hgl_2']='LP a montante';
$ec_lang['hw_elev_up']='Elevação a montante';
$ec_lang['hw_pressure_up']='Pressão a montante';
$ec_lang['hw_elev_down']='Elevação a jusante';
$ec_lang['hw_pressure_down']='Pressão a jusante';
$ec_lang['hw_pressure_check']='Verificação de pressão';
$ec_lang['hw_pressure_ok_short']='Pressão positiva';
$ec_lang['hw_pressure_neg_short']='Pressão negativa';
$ec_lang['hw_pressure_neg']='A pressão a jusante está abaixo de zero. A linha piezométrica fica abaixo da tubulação, portanto a tubulação não escoaria plena e este resultado pode não ser válido.';
$ec_lang['hw_roughness']='Coeficiente de Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>Esta calculadora não modela o perfil da tubulação entre as duas extremidades.</dt><dd>Ela utiliza apenas as elevações a montante e a jusante que você informa. Se o terreno subir mais alto que qualquer uma das extremidades em algum ponto intermediário, a pressão nesse ponto alto será menor que qualquer pressão apresentada aqui. Execute a calculadora novamente para o trecho entre a extremidade a montante e o ponto alto para verificar essa condição.</dd><dd>Onde a linha piezométrica fica abaixo da tubulação, a água está sob pressão negativa. O ar sai de solução, uma tubulação de parede fina pode colapsar, e água subterrânea contaminada pode ser succionada pelas juntas. Mantenha a linha sob pressão positiva em todos os pontos e considere uma válvula de ar em cada ponto alto.</dd><dt>A pressão a montante é uma condição de contorno que você fornece.</dt><dd>Leia-a em um manômetro, no nível de água de um reservatório (a altura da água acima da tubulação), ou em uma curva da bomba. Uma bomba fornece menos pressão à medida que a vazão aumenta, portanto use o ponto da curva que corresponde à vazão informada acima.</dd><dt>Some você mesmo os coeficientes de perda de carga localizada.</dt><dd>Some os valores de K de todas as válvulas, curvas, tês, medidores e entradas na linha, e informe esse total. Siga o link desse campo para valores típicos. Em uma adutora de transmissão longa, essas perdas são pequenas em comparação ao atrito, mas em tubulações curtas de estação elevatória elas podem representar a maior parte da perda.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Canal de seção irregular de acordo com Manning';
$ec_lang['mi_main_title']='Calculadora gratuita online de canal de seção irregular de acordo com Manning';
$ec_lang['mi_main_desc']='Calculadora de escoamento uniforme de Manning para canal de seção irregular';
$ec_lang['mi_waterSurfaceElevation']='Elevação da superfície d\'água';
$ec_lang['mi_q_617']='<span class="ec-help" title="A vazão composta, Q, usando um n composto para cada região de acordo com Chow 6-17, velocidades iguais">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Pontos da seção transversal';
$ec_lang['mi_groupPoint']='Ponto';
$ec_lang['mi_groupSegment']='Segmento';
$ec_lang['mi_groupRegion']='Região';
$ec_lang['mi_station']='Est.';
$ec_lang['mi_elevation']='Elev.';
$ec_lang['mi_n']='n<br />do seg-<br />mento';
$ec_lang['mi_is_bank']='Div. de<br />regiões<br />R<sub>h</sub>, Q<br />(Margem)';
$ec_lang['mi_tau']='Cisalh. de<br />fundo, τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />comp.';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n composto';
$ec_lang['mi_notes_1_def']='Esta calculadora segue o Manual de Referência do HEC-RAS ao calcular o n composto da região usando Chow (1959), página 136, equação 6-17 (não 6-18).';
$ec_lang['mi_notes_3_term']='Errata';
$ec_lang['mi_notes_3_def']='Encontrado e corrigido em 23 de agosto de 2026. Um segmento desenhado exatamente na vertical — dois pontos na mesma estaca, um acima do outro, que é como se desenha um canal retangular, uma galeria celular ou um muro de arrimo — não somava perímetro molhado. Resultados anteriores a essa data ficam altos demais para qualquer seção com uma parede vertical: um canal com 10 de largura e 5 de profundidade recebia um perímetro molhado de 10 em vez de 20, e a vazão saía cerca de 1,6 vez maior que a correta. Uma margem inclinada, por mais íngreme que fosse, nunca foi afetada, e uma parede acima do nível da água também não. Se você usou esta página em uma seção com uma parede vertical, execute-a novamente.';
$ec_lang['mi_notes_2_term']='Revestimento de rocha';
$ec_lang['mi_notes_2_def']='Use a Calculadora de Canal Trapecial de Manning para dimensionar o revestimento de rocha. Esta calculadora é mais adequada a seções naturais.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Vazão em tubulação por Manning';
$ec_lang['mpf_main_title']='Calculadora gratuita online da fórmula de Manning para vazão em tubulação';
$ec_lang['mpf_main_desc']='Escoamento uniforme pela Fórmula de Manning para declividade e profundidade informadas';
$ec_lang['mpf_pipe_diameter']='Diâmetro da tubulação, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Coeficiente de rugosidade de Manning, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Declividade de atrito, S<sub>f</sub></a><span class="ec-help" title="Às vezes igual à declividade da tubulação. Siga o link para a explicação (somente em inglês)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Profundidade relativa do escoamento, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Vazão, Q';
$ec_lang['mpf_flow_tip']='Vazão e profundidade calculadas para uma tubulação infinitamente longa. Para que essa vazão realmente entre na tubulação, pode ser necessária uma profundidade de montante maior. Veja as Notas abaixo para detalhes e um vídeo tutorial.';
$ec_lang['mpf_velocity']='Velocidade, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Energia cinética como uma altura de coluna de água, v²/2g">Carga de velocidade, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Área do escoamento, A';
$ec_lang['mpf_pipe_area']='Área da tubulação, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Área relativa, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Perímetro molhado, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Raio hidráulico, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Largura superior, T';
$ec_lang['mpf_froude_number']='Número de Froude, Fr';
$ec_lang['mpf_shear_stress']='Tensão de cisalhamento média, τ';
$ec_lang['mpf_full_flow']='Vazão a seção plena, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Razão em relação à seção plena, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Este é o escoamento e a profundidade no interior de uma tubulação <em>infinitamente longa</em>.</dt><dd>Fazer o escoamento entrar na tubulação pode exigir uma profundidade de água significativamente maior. Acrescente pelo menos 1,5 vezes a carga de velocidade para estimar a profundidade de água a montante, ou <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">veja meu tutorial de 2 minutos</a> sobre cálculos padrão de nível de água em bueiros usando o <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, o programa gratuito de bueiros da Administração Federal de Rodovias dos EUA (U.S. Federal Highway Administration).</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Projetando um esgoto sanitário?</dt><dd>Veja as <a target="_blank" href="/sewslope.php">tabelas de declividade mínima de esgoto</a> para tubulações de 4 a 96 polegadas (100 a 2400 mm), dadas em m/m, mm/m e porcentagem, e o estudo de <a target="_blank" href="/peakfact.php">fatores de pico para vazões muito baixas</a>. Ambos são documentos de referência somente em inglês.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Informe um Q alvo positivo.';
$ec_lang['mpf_solver_no_solution']='Sem solução: Q excede a capacidade da tubulação em y/d0 = 93.8% (Qmax = {qmax} nas unidades escolhidas).';
$ec_lang['mpf_solve_btn']='Calcular';
$ec_lang['mpf_solve_for_flow']='para vazão, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Perda de carga em tubulação por Manning';
$ec_lang['mphl_main_title']='Calculadora gratuita online de perda de carga em tubulação por Manning';
$ec_lang['mphl_main_desc']='Perda de carga pela Fórmula de Manning para vazão a seção plena informada';
$ec_lang['mphl_pipe_length']='Comprimento, L';
$ec_lang['mphl_area']='Área, A';
$ec_lang['mphl_total_junction_k']='Coeficiente de perda localizada, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Coeficiente de perda, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Coeficiente de perda de carga localizada (menor), km. Essas perdas ocorrem em junções de tubulação, entradas, saídas, curvas e válvulas — o termo "menor" é convencional, mas enganoso; em uma linha curta, elas podem igualar ou superar as perdas por atrito. Valores típicos de k: entrada de aresta viva 0,5, cada curva de 45° 0,2–0,3, válvula gaveta (totalmente aberta) 0,1, válvula borboleta 0,2, saída (para reservatório ou atmosfera) 1,0. Some todas as conexões para obter o km total. O valor padrão 2,0 pressupõe uma entrada, uma saída e duas curvas de 45°.';
$ec_lang['mphl_friction_slope']='Declividade de atrito';
$ec_lang['mphl_friction_loss']='Perda de carga por atrito, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Perda de carga localizada, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Perda total, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='LE a jusante';
$ec_lang['mphl_egl_2']='LE a montante';
$ec_lang['mphl_hgl_egl_tip']='Este resultado pode não ser válido onde a tubulação sobe acima da linha piezométrica.';
$ec_lang['mphl_note_1']='<dl><dt>Esta calculadora não modela o perfil da tubulação entre as duas extremidades.</dt><dd>Se a LP ficar abaixo do topo da tubulação em algum ponto, este cálculo pode não ser válido.</dd><dt>Para uma condição de entrada aberta (bueiro), é necessário verificar as condições de controle de entrada.</dt><dd>1. A LP a montante deve estar acima da elevação do escoamento à profundidade normal a montante (e acima da tubulação!).</dd><dd>2. O nível de água a montante de um bueiro é melhor representado pela LE a montante do que pela LP a montante.</dd><dd>3. Veja <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">meu tutorial de 2 minutos</a> para cálculos simples de nível de água em bueiros usando o <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, o programa gratuito de bueiros da Administração Federal de Rodovias dos EUA (U.S. Federal Highway Administration).</dd><dd>4. Esta página resolve apenas o caso de controle de saída: uma tubulação escoando plena, em que as condições a jusante determinam a carga. O projeto de bueiros é a tarefa de decidir se o controle é de entrada ou de saída, portanto use o HY-8 sempre que qualquer um dos dois puder governar.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Canal trapezoidal de acordo com Manning';
$ec_lang['mtc_main_title']='Calculadora gratuita online da fórmula de Manning para canal trapezoidal';
$ec_lang['mtc_main_desc']='Escoamento uniforme de Manning em canal trapezoidal à declividade e profundidade dadas';
$ec_lang['mtc_bottom_width']='Largura da base, b';
$ec_lang['mtc_side_slope_1']='Declividade do lado 1, z<sub>1</sub> (horiz./vert.)';
$ec_lang['mtc_side_slope_2']='Declividade do lado 2, z<sub>2</sub> (horiz./vert.)';
$ec_lang['mtc_channel_slope']='Declividade do canal, S';
$ec_lang['mtc_flow_depth']='Profundidade do escoamento, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Ângulo da curva, β</a><span class="ec-help" title="Para o tamanho de rocha. Siga o link para o diagrama."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Densidade relativa à água. Tipicamente ≈ 2,65 para rocha britada">Densidade relativa da rocha, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Tamanho de rocha de projeto, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n para o tamanho de rocha de projeto (método de Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n para o tamanho de rocha de projeto (método de Blodgett)';
$ec_lang['mtc_n_bathurst']='n para o tamanho de rocha de projeto (método de Bathurst)';
$ec_lang['mtc_n_pi']='n para o tamanho de rocha de projeto (P&I, método de Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett x Bathurst';
$ec_lang['mtc_pi_range_check']='Verificação da faixa P&I';
$ec_lang['mtc_pi_ok']='d50 dentro da faixa P&I';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='N/A';
$ec_lang['mtc_pi_out_of_range']='Fora da faixa';
$ec_lang['mtc_pi_tip']='Extrapolação além da faixa de dados de 0,28–0,36 ft usada para desenvolver esta equação — considere como uma verificação aproximada, não uma base de projeto';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Segundo Isbash (1936) e o Condado de Maricopa, Arizona, EUA.">Tamanho de rocha angular requerido no fundo, D<sub>50</sub> (Isbash e MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Segundo Isbash (1936) e o Condado de Maricopa, Arizona, EUA.">Tamanho de rocha angular requerido no lado 1, D<sub>50</sub> (Isbash e MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Segundo Isbash (1936) e o Condado de Maricopa, Arizona, EUA.">Tamanho de rocha angular requerido no lado 2, D<sub>50</sub> (Isbash e MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Segundo Maynord, Ruff e Abt (1989). Em uma curva, a rocha é dimensionada para uma velocidade de curva de 4/3 da média, segundo o Departamento de Rodovias da Califórnia (1970); o valor de 1,5 do próprio Maynord aplica-se a canais naturais.">Tamanho de rocha angular requerido, D<sub>50</sub> (Maynord, Ruff e Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Tamanho de rocha angular requerido, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Velocidade razoável para as hipóteses de escoamento uniforme.';
$ec_lang['mtc_vel_low']='Velocidade baixa; risco de sedimentação.';
$ec_lang['mtc_vel_high']='A velocidade é elevada e pode não ser realista; verifique a erosão do revestimento do canal, a profundidade adicional nas curvas e a perda de energia em expansões ou obstruções.';
$ec_lang['mtc_iteration_tip']='Escolha uma opção de rugosidade (recomenda-se B/B, de Blodgett–Bathurst) e uma opção de tamanho de rocha (recomenda-se Isbash) para iterar automaticamente até um tamanho de rocha uniforme para a vazão desejada. Veja as Notas abaixo para o método completo. Para pular a iteração, digite seu próprio valor de rugosidade (siga o link para orientação) e ignore o tamanho de rocha.';
$ec_lang['mtc_note_1']='<dl><dt>Iteração automática do tamanho de rocha e da rugosidade de projeto</dt><dd>Escolha uma opção de rugosidade (recomenda-se B/B, de Blodgett–Bathurst) e uma opção de tamanho de rocha de projeto (recomenda-se Isbash). Ajuste a profundidade e o fator de segurança do tamanho de rocha para alcançar a vazão desejada com um tamanho de rocha uniforme. A cada alteração de uma entrada, a calculadora repete estas etapas: 1. A rugosidade é calculada a partir do tamanho de rocha de projeto. 2. O valor de rugosidade do método escolhido é copiado para a entrada de rugosidade. 3. A vazão do canal e o tamanho de rocha exigido são calculados. 4. O tamanho de rocha de projeto é ajustado. 5. As etapas são repetidas até que o erro no tamanho de rocha de projeto seja muito pequeno.</dd><dt>Calculadora básica (sem iteração)</dt><dd>Digite o valor de rugosidade desejado. Ignore a área de entrada do tamanho de rocha de projeto.</dd></dl>';
$ec_lang['mtc_note_2_term']='Verificação de velocidade';
$ec_lang['mtc_note_2_def']='Velocidade alta implica que houve uma grande queda de elevação, que gerou essa energia específica elevada. Essa energia pode se dissipar rapidamente em expansões, curvas ou obstruções. Verifique se isso é razoável para o local.';
$ec_lang['mtc_solver_no_solution']='Nenhuma solução encontrada para a vazão Q dada com estas entradas do canal.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Vertedor Simples';
$ec_lang['ws_main_title']='Calculadora Gratuita Online de Vazão em Vertedor Simples de Soleira Larga';
$ec_lang['ws_main_desc']='Calculadora de Vazão em Vertedor Simples de Soleira Larga';
$ec_lang['ws_weirLength']='Comprimento do vertedor, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Energia por unidade de peso de água — uma altura da coluna de água, não uma pressão">Carga, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Coeficiente do vertedor, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Notas';
$ec_lang['ws_notes_we_term']='Equação do Vertedor';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Vertedor Irregular';
$ec_lang['wi_main_title']='Calculadora Gratuita Online de Vazão em Vertedor Irregular Segmentado de Profundidade Variável';
$ec_lang['wi_main_desc']='Calculadora de Vazão em Vertedor Irregular';
$ec_lang['wi_weirPoints']='Pontos do vertedor';
$ec_lang['wi_pondingHeight']='Altura de represamento';
$ec_lang['wi_incrementalFlow']='Vazão incremental';
$ec_lang['wi_cumulativeFlow']='Vazão acumulada';
$ec_lang['wi_notes_we_def']='q = se (comprimento = 0) então 0 senão se (declividade=0) então cw*comprimento*d<sub>0</sub><sup>1.5</sup> senão cw/(2.5*declividade) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) onde d<sub>1</sub> e d<sub>0</sub> são sempre positivos ou zero';
// Orifice Flow
$ec_lang['or_main_menu']='Vazão por Orifício';
$ec_lang['or_main_title']='Calculadora Gratuita Online de Vazão por Orifício';
$ec_lang['or_main_desc']='Vazão por Orifício — Livre ou Submersa';
$ec_lang['or_shape_circular']='Circular';
$ec_lang['or_shape_rectangular']='Retangular';
$ec_lang['or_diameter']='<span class="ec-help" title="Diâmetro para circular; altura para retangular">Diâmetro ou altura, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Apenas para aberturas retangulares">Largura, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Fundo da abertura">Elevação da soleira <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Nível d\'água a montante';
$ec_lang['or_twe']='Nível d\'água a jusante';
$ec_lang['or_cd']='Coeficiente de descarga, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Elevação do centroide';
$ec_lang['or_head']='<span class="ec-help" title="Energia por unidade de peso de água — uma altura da coluna de água, não uma pressão">Carga efetiva, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Área da abertura, A';
$ec_lang['or_regime']='Verificação do regime de orifício';
$ec_lang['or_regime_valid']='Saída livre';
$ec_lang['or_regime_submerged']='Orifício submerso';
$ec_lang['or_regime_submerged_tip']='TWE acima do centroide — regime de orifício ainda válido';
$ec_lang['or_regime_warn']='Fora do regime de orifício';
$ec_lang['or_regime_warn_tip']='Nível a montante abaixo do topo da abertura';
$ec_lang['or_regime_twe_above_hwe']='Verifique as entradas';
$ec_lang['or_regime_twe_above_hwe_tip']='Nível de jusante (TWE) acima do nível de montante (HWE)';
$ec_lang['or_notes_1_term']='Equação do Orifício';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Para saída livre: h = HWE − centroide. Para escoamento submerso (TWE acima da soleira): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Regime de Orifício';
$ec_lang['or_notes_2_def']='As equações de vazão por orifício aplicam-se quando o nível a montante está acima do topo da abertura. Quando o nível a montante está abaixo do topo, utilize uma equação de vertedor.';
$ec_lang['or_notes_3_term']='Coeficiente de Descarga';
$ec_lang['or_notes_3_def']='C<sub>d</sub> varia entre 0,60 e 0,65 para orifícios de borda viva. Entradas arredondadas ou reentrantes utilizam valores diferentes. Consulte o <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> ou o Manual de Referência Hidráulica do HEC-RAS para orientação.';
$ec_lang['or_notes_4_term']='Submersão';
$ec_lang['or_notes_4_def']='Quando o TWE está acima da soleira da abertura, esta calculadora aplica automaticamente a equação de orifício submerso, usando h = HWE − TWE. Quando o TWE é igual ou inferior à soleira, assume-se saída livre e h = HWE − centroide.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Micro-Hidroelétrica';
$ec_lang['mhp_main_title']='Calculadora Gratuita de Potência Micro-Hidroelétrica';
$ec_lang['mhp_main_desc']='Calculadora de Potência de Micro-Hidroelétrica a Fio d\'Água';
$ec_lang['mhp_gross_head']='Carga bruta, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Diâmetro da conduta forçada (tubulação de adução)">Diâmetro da conduta forçada, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Rendimento da instalação, η (0–1)';
$ec_lang['mhp_vel_check']='Verificação da velocidade';
$ec_lang['mhp_hl_check']='Verificação da perda de carga';
$ec_lang['mhp_hnet']='Carga líquida, H<sub>net</sub>';
$ec_lang['mhp_power']='Potência produzida, P';
$ec_lang['mhp_annual_kwh']='P como energia anual';
$ec_lang['mhp_vel_low']='Velocidade baixa — risco de sedimentação e arrastamento de ar.';
$ec_lang['mhp_vel_high']='Velocidade elevada — verificar perdas de transição, energia disponível e golpe de aríete.';
$ec_lang['mhp_vel_ok_short']='OK';
$ec_lang['mhp_vel_high_short']='Alto';
$ec_lang['mhp_vel_low_short']='Baixo';
$ec_lang['mhp_vel_ok_tip']='A velocidade está na faixa eficiente para o projeto da conduta forçada.';
$ec_lang['mhp_hl_ok_tip']='A perda de carga é menor que 10% da carga bruta. Este diâmetro de tubulação é econômico.';
$ec_lang['mhp_hl_warn_tip']='A perda de carga é maior que 10% da carga bruta. Considere uma tubulação maior.';
$ec_lang['mhp_hl_bad_tip']='A perda de carga é maior que 20% da carga bruta. Redimensione a tubulação.';
$ec_lang['mhp_notes_1_term']='Perda de carga';
$ec_lang['mhp_notes_1_def']='Perda total na conduta forçada h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, onde h<sub>f</sub> = f(L/D)(v²/2g) é a perda por atrito de Darcy-Weisbach e h<sub>m</sub> = k<sub>m</sub>·v²/2g cobre entradas, curvas e válvulas. Carga líquida H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Velocidade';
$ec_lang['mhp_notes_2_def']='Verifique se a velocidade é razoável para o desnível disponível e o custo da tubulação. Velocidade muito baixa pode indicar tubulação sobredimensionada; velocidade muito alta pode aumentar as perdas por atrito e o risco de golpe de aríete.';
$ec_lang['mhp_notes_3_term']='Objetivo de perda de carga';
$ec_lang['mhp_notes_3_def']='Perdas na conduta forçada (tubulação de adução) inferiores a 10% da carga bruta são geralmente econômicas. O equilíbrio ótimo entre o custo da tubulação e a potência perdida situa-se frequentemente entre 4–6% para locais com eletricidade de preço alto.';
$ec_lang['mhp_notes_6_term']='Rendimento';
$ec_lang['mhp_notes_6_def']='Rendimento típico da instalação η varia de 0,70 a 0,85 para turbinas Pelton e de fluxo cruzado comuns em micro-hidroelétricas. Use 0,75 como uma estimativa conservadora inicial.';
$ec_lang['mhp_notes_7_term']='Energia Anual';
$ec_lang['mhp_notes_7_def']='A energia anual pressupõe operação contínua a pleno escoamento (8760 horas/ano). A produção real será menor devido a variação sazonal de escoamento, tempo de paragem para manutenção e fator de carga.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Tempo de Esvaziamento de Lagoa e Tanque';
$ec_lang['odt_main_title']='Calculadora Gratuita Online de Tempo de Esvaziamento de Lagoa, Bacia ou Tanque (Orifício)';
$ec_lang['odt_main_desc']='Tempo de Esvaziamento de Lagoa, Bacia ou Tanque — Saída por Orifício, Método do Volume Cônico';
$ec_lang['odt_h1_elev']='Elevação inicial da superfície d\'água';
$ec_lang['odt_a1']='Área inicial, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Elevação final da superfície d\'água';
$ec_lang['odt_a0']='Área no nível do orifício, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Interpolada a partir do modelo cônico na elevação final">Área final, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Verificação da elevação final';
$ec_lang['odt_h2_ok']='Elevação final acima do topo do orifício';
$ec_lang['odt_h2_warn']='Elevação final igual ou abaixo do topo do orifício';
$ec_lang['odt_h2_warn_tip']='Topo do orifício = centroide + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Diâmetro (circular) ou altura (retangular)">Orifício D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Apenas retangular">Largura do orifício, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Tempo de esvaziamento (s)';
$ec_lang['odt_t_min']='Tempo de esvaziamento (min)';
$ec_lang['odt_t_hr']='Tempo de esvaziamento (h)';
$ec_lang['odt_t_day']='Tempo de esvaziamento (dias)';
$ec_lang['odt_notes_1_term']='Fórmula';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) fornece o tempo de esvaziamento da carga H até o orifício. Tempo de esvaziamento = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), onde H<sub>1</sub> = elevação inicial − elevação do orifício, H<sub>2</sub> = elevação final − elevação do orifício.';
$ec_lang['odt_notes_2_term']='Método';
$ec_lang['odt_notes_2_def']='O método do volume cônico modela a lagoa ou bacia como uma seção cônica entre a área inicial A<sub>1</sub> na superfície inicial da água e a área A<sub>0</sub> na elevação do centroide do orifício. A<sub>2</sub>, a área da lagoa na elevação final, é interpolada a partir de A<sub>1</sub> e A<sub>0</sub> usando o modelo de seção cônica. O tempo de esvaziamento da elevação inicial até a elevação final é igual ao tempo total de esvaziamento de H<sub>1</sub> até o orifício menos o tempo restante de H<sub>2</sub> até o orifício.';
$ec_lang['odt_h1']='<span class="ec-help" title="Elevação inicial da superfície d\'água menos a elevação do centroide do orifício">Carga inicial, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Vazão máxima, Q<sub>max</sub>';
$ec_lang['odt_vol']='Volume esvaziado';
$ec_lang['odt_sketch_start']='Início';
$ec_lang['odt_sketch_end']='Fim';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Espaçamento de emissores, S<sub>e</sub>';
$ec_lang['ip_sl']='Espaçamento de laterais, S<sub>l</sub>';
$ec_lang['ip_n_e']='Emissores por lateral, n<sub>e</sub>';
$ec_lang['ip_n_l']='Laterais por setor, n<sub>l</sub>';
$ec_lang['ip_d']='Lâmina de aplicação desejada, d';
$ec_lang['ip_a_e']='Área por emissor, A<sub>e</sub>';
$ec_lang['ip_pr']='Taxa de aplicação, PR';
$ec_lang['ip_q_lat']='Vazão por lateral, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Vazão do setor, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Tempo de funcionamento (horas)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Infiltração em Canal';
$ec_lang['cs_main_title']='Calculadora Gratuita Online de Perda por Infiltração e Eficiência de Condução em Canal';
$ec_lang['cs_main_desc']='Perda por Infiltração em Canal & Eficiência de Condução — Método de Entrada-Saída';
$ec_lang['cs_Q_in']='Vazão entrada, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Vazão saída, Q<sub>out</sub>';
$ec_lang['cs_L']='Comprimento do trecho, L';
$ec_lang['cs_Q_loss']='Taxa de perda por infiltração, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Verificação de medição';
$ec_lang['cs_pct_loss']='Fração perdida';
$ec_lang['cs_Ec']='Eficiência de condução, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Classificação de eficiência';
$ec_lang['cs_Vol_day']='Volume diário perdido';
$ec_lang['cs_Vol_year']='Volume anual perdido';
$ec_lang['cs_Q_loss_per_L']='Perda por unidade de comprimento, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Valor da água';
$ec_lang['cs_lining_cost']='Custo de revestimento';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Objetivo de eficiência de condução após revestimento; fração 0–1">Objetivo de revestimento, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Área de revestimento, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Valor anual perdido';
$ec_lang['cs_annual_value_recovered']='Valor anual recuperado';
$ec_lang['cs_lining_total_cost']='Custo total de revestimento';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Retorno simples = custo total de revestimento ÷ valor anual recuperado">Período de retorno <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — infiltração detectada';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — sem perda mensurável';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — verificar medições';
$ec_lang['cs_Ec_good']='Boa — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Regular — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Ruim — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='O método de entrada-saída estima a infiltração medindo a vazão na entrada e na saída de um trecho de canal: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Eficiência de condução E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. O volume anual pressupõe operação contínua a plena vazão; a perda real é menor em canais sazonais ou com vazão parcial.';
$ec_lang['cs_notes_2_term']='Classificações de Eficiência';
$ec_lang['cs_notes_2_def']='Canais de terra sem revestimento típicos: E<sub>c</sub> = 60–80%. Canais de terra bem mantidos: 75–85%. Canais revestidos em concreto: 90–98%. Perdas por infiltração acima de 30% da vazão de entrada frequentemente justificam o investimento em revestimento. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Retorno de Investimento em Revestimento';
$ec_lang['cs_notes_3_def']='Insira o valor da água e o custo de revestimento em qualquer moeda coerente. Área de revestimento = comprimento do trecho × perímetro molhado — o perímetro molhado da seção do canal na profundidade de escoamento medida (largura de fundo mais ambos os taludes molhados). Valor anual recuperado pressupõe que o canal revestido atinge continuamente o E<sub>c</sub> alvo. O retorno real será mais longo para canais sazonais ou se o revestimento não atingir a eficiência alvo.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3.ª ed. (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='Sobre';
$ec_lang['install_main_menu']='Instalar';
$ec_lang['install_main_title']='Instalar EngCalcs';
$ec_lang['install_main_desc']='Adicionar ao dispositivo para uso offline';
$ec_lang['install_intro']='O EngCalcs é um Aplicativo Web Progressivo (PWA). Depois de instalado, todas as calculadoras funcionam totalmente offline — sem necessidade de conexão com a internet.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Abra qualquer página de calculadora no Chrome.</li><li>Toque no botão <strong>⬇ Instalar</strong> na barra de navegação superior, ou toque no menu do navegador (⋮) e escolha <strong>Adicionar à tela inicial</strong>.</li><li>Toque em <strong>Instalar</strong> na janela que aparecer.</li><li>O EngCalcs aparece na sua tela inicial e funciona offline.</li>';
$ec_lang['install_now_btn']='⬇ Instalar Agora';
$ec_lang['install_prompt_unavailable']='Solicitação de instalação indisponível — use o menu do seu navegador.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Abra qualquer página de calculadora no Safari.</li><li>Toque no botão <strong>Compartilhar</strong> (ícone de caixa com seta para cima).</li><li>Role para baixo e toque em <strong>Adicionar à Tela de Início</strong>.</li><li>Toque em <strong>Adicionar</strong>. O EngCalcs aparece na sua tela inicial.</li>';
$ec_lang['install_ios_note']='No iOS, a instalação sempre usa o menu Compartilhar — não há solicitação automática de instalação.';
$ec_lang['install_desktop_heading']='Computador (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Abra qualquer página de calculadora.</li><li>Clique no <strong>ícone de instalação</strong> (⊕ ou ícone de computador) na barra de endereço do navegador, ou abra o menu do navegador e escolha <strong>Instalar EngCalcs…</strong></li><li>Clique em <strong>Instalar</strong>. O EngCalcs abre como uma janela de aplicativo independente.</li>';
$ec_lang['install_firefox_heading']='Firefox / Outros Navegadores';
$ec_lang['install_firefox_body']='Se o seu navegador não oferecer uma opção de instalação, nada se perde: use as calculadoras normalmente no navegador, e depois da sua primeira visita as páginas são armazenadas em cache automaticamente para uso offline. O Firefox no computador é o caso mais comum.';
$ec_lang['install_cached_heading']='O Que Fica Armazenado em Cache';
$ec_lang['install_cached_body']='Na primeira vez que você instala o EngCalcs, todas as páginas de calculadoras e seus arquivos de suporte (scripts, estilos) são salvos automaticamente no seu dispositivo. Depois disso, tudo funciona sem conexão com a internet. Sua escolha de idioma é lembrada desde sua última visita online.';
$ec_lang['contact_main_menu']='Contato';
$ec_lang['about_main_title']='Sobre as calculadoras de engenharia HawsEDC';
$ec_lang['about_main_desc']='Missão, software livre e contribuições';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Missão</h3><p>As Calculadoras de Engenharia HawsEDC são oferecidas gratuitamente na internet desde 2010. Elas existem para servir engenheiros e trabalhadores de campo em todo o mundo — especialmente aqueles que trabalham em regiões com escassez de água, recursos limitados ou pouco atendidas. Essas ferramentas fazem parte de uma missão humanitária mais ampla: dizer a cada ser humano, da maneira mais prática e eficaz possível, <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">que é amado e prezado para sempre, que não tem nada a temer e que não vai arruinar tudo</a>.</p><p>As calculadoras são o veículo. O destino é um mundo livre de sofrimento.</p><h3>Licença de Software Livre e de Código Aberto</h3><p>Todo o código é lançado sob a <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">Licença Pública Geral GNU v3.0 ou posterior</a> — livre como em liberdade. Você pode usar, estudar, modificar e redistribuir o código sob os mesmos termos.</p><p>O site que o hospeda é oferecido gratuitamente hoje e desde 2010; se um dia isso não for mais possível, o software continua sendo seu para executar.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Código Fonte</h3><p>O código fonte completo está disponível publicamente no GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Você pode navegar pelo código, registrar problemas ou fazer um fork do repositório lá.</p><h3>Como Contribuir</h3><p>Toda ajuda é bem-vinda. <a href="contact.php">Entre em contato com Tom Haws</a>.</p><ul><li><strong>Traduções:</strong> Sugira uma redação melhor. Melhore ou adicione um idioma.</li><li><strong>Relatórios de erros:</strong> Use o formulário de feedback em qualquer página de calculadora, ou registre um problema no GitHub.</li><li><strong>Novas calculadoras:</strong> Ideias para ferramentas de engenharia hidráulica que sirvam a trabalhadores de campo e profissionais de irrigação são especialmente bem-vindas.</li><li><strong>Hospedagem:</strong> Se você puder espelhar essas calculadoras para uma região com conectividade limitada, entre em contato comigo.</li></ul><h3>Uso Offline</h3><p>Abra qualquer calculadora uma vez enquanto estiver conectado e todas elas continuam funcionando quando você não estiver: seu navegador armazena a suíte inteira à medida que você a usa. O mecanismo é um <strong>Aplicativo Web Progressivo (PWA)</strong>. Depois disso, todas as calculadoras funcionam offline — sem necessidade de internet.</p><p>No Android ou iOS, use a opção "Adicionar à tela inicial" do seu navegador para instalar o EngCalcs como um aplicativo no seu dispositivo. No desktop, procure o ícone de instalação na barra de endereços do seu navegador.</p><p>Você também pode salvar qualquer calculadora individualmente usando o menu "Salvar como…" do seu navegador para uso offline pontual.</p><h3>Contato</h3><p>Tom Haws, engenheiro hidráulico e fundador dessas calculadoras.<br />Use o formulário de feedback em qualquer página de calculadora, ou acesse o código fonte no <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='Envie uma mensagem para Tom Haws';
$ec_lang['contactYourName']='Seu nome:';
$ec_lang['contactYourEmail']='Seu endereço de e-mail:';
$ec_lang['contactSubject']='Assunto:';
$ec_lang['contact_message']='Mensagem:';
$ec_lang['contactSpamPrefix']='Five (cinco) plus (e) one (um) equals (são) ';
$ec_lang['contactSpamPostfix']='(Por favor, escreva em inglês com letras. 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Enviar Mensagem';
$ec_lang['contact_success']='Obrigado por dedicar seu tempo para escrever.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Projeto de Rampa em Enrocamento (Robinson)';
$ec_lang['rc_main_title']='Calculadora Gratuita de Projeto de Rampa em Enrocamento — Robinson (1998)';
$ec_lang['rc_main_desc']='Dimensionamento de Rampa em Enrocamento — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Declividade do fundo da calha, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Vazão por unidade de largura na entrada da calha. Para um canal de largura de base B com vazão total Q, usar q_t = Q / B.">Vazão específica total, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Porosidade do enrocamento, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Densidade relativa à água. Granito britado ou basalto típico ≈ 2,65. Faixa válida de Robinson: 2,54 a 2,82.">Densidade relativa da rocha, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Desvio padrão granulométrico. Rocha uniforme ≈ 1,25. Faixa válida Robinson: 1,15 a 1,47.">Graduação SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="O remanso (Hp > yn) é desejável porque reduz a erosão a montante. (USDA)">Profundidade normal no canal de entrada, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Eq. 1 (S0 < 0,10) ou Eq. 2 (0,10–0,40). Válido: D50 15–278 mm, S0 0,02–0,40. Fora da faixa: extrapolado.">Tamanho mediano necessário da rocha, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Equação aplicada';
$ec_lang['rc_sg_check']='Verificação de densidade relativa';
$ec_lang['rc_SD_check']='Verificação de graduação SD';
$ec_lang['rc_sg_ok']   ='sg na faixa válida';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg abaixo da faixa Robinson';
$ec_lang['rc_sg_high'] ='sg acima da faixa Robinson';
$ec_lang['rc_sg_high_tip']='Faixa válida: 2,54–2,82';
$ec_lang['rc_SD_ok']   ='SD na faixa válida';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD abaixo da faixa Robinson';
$ec_lang['rc_SD_high'] ='SD acima da faixa Robinson';
$ec_lang['rc_SD_high_tip']='Faixa válida: 1,15–1,47';
$ec_lang['rc_layer']='Espessura da camada de rocha (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Raio de curva na crista superior (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Comprimento de arco na crista superior';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Necessário para suporte estrutural da rocha da calha. “A profundidade mínima a jusante resultante do trecho de saída e da resistência do canal a jusante é suficiente para garantir a estabilidade do enrocamento no trecho de saída.” (Robinson)">Comprimento da laje de saída (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Rugosidade de Manning na calha, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Fração de qt que flui pelos poros da rocha. O restante qs flui pela superfície. np padrão = 0,45 para rocha britada angular.">Velocidade através do manto de pedra, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Vazão específica no manto, q<sub>m</sub>';
$ec_lang['rc_qs']='Vazão específica superficial, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Lâmina d\'água acima da superfície do enrocamento, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="O remanso (Hp > yn) é desejável porque reduz a erosão a montante. (USDA)">Carga no vertedor de entrada, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Verificação de remanso na entrada';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — remanso a montante';
$ec_lang['rc_pond_ok_tip']='O remanso a montante da entrada da calha íngreme é desejável; reduz a erosão a montante. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — sem remanso — potencial de erosão na entrada';
$ec_lang['rc_pond_warn_tip']='Sem remanso a montante da entrada da calha; pode ocorrer erosão a montante. (USDA)';
$ec_lang['rc_eq1']='Eq. 1 (S<sub>0</sub> < 0,10) — declividade suave';
$ec_lang['rc_eq2']='Eq. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — declividade acentuada';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — abaixo da faixa de validação Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — acima da faixa de validação Robinson';
$ec_lang['rc_notes_1_term']='Equações de dimensionamento de rocha';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) desenvolveram duas equações empíricas para o tamanho mediano do revestimento de rocha D<sub>50</sub> a partir da declividade do canal e da vazão unitária. A Equação 1 se aplica a declividades suaves (S<sub>0</sub> < 0,10); a Equação 2 se aplica a declividades íngremes (0,10 ≤ S<sub>0</sub> ≤ 0,40). Ambas as equações exigem q<sub>t</sub> em m²/s e retornam D<sub>50</sub> em mm. A faixa validada é 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Vazão específica';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> é a vazão específica total na crista da calha (vazão total por unidade de largura). Para um canal de largura de base B com vazão total Q, q<sub>t</sub> ≈ Q / B, ou calculada a partir da condição de profundidade crítica na entrada da calha.';
$ec_lang['rc_notes_3_term']='Fluxo através do manto de pedra';
$ec_lang['rc_notes_3_def']='Uma fração da vazão total flui pelos poros do enrocamento (vazão de manto q<sub>m</sub>); o restante flui pela superfície da rocha (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). A lâmina d\'água d é calculada pela equação de Manning aplicada à vazão superficial q<sub>s</sub> usando a rugosidade n da calha. A porosidade padrão n<sub>p</sub> = 0,45 é típica para rocha britada angular.';
$ec_lang['rc_notes_5_term']='Faixa válida de tamanho de rocha';
$ec_lang['rc_notes_5_def']='As equações foram desenvolvidas usando uma faixa de D<sub>50</sub> de 15 mm a 278 mm. Resultados fora desta faixa são extrapolados e devem ser usados com julgamento de engenharia adicional.';
$ec_lang['rc_notes_6_term']='Elevação da superfície da laje de saída';
$ec_lang['rc_notes_6_def']='A elevação do topo do enrocamento no trecho de saída deve estar na mesma elevação ou abaixo da elevação do fundo do canal a jusante. Se estiver mais alta, a rocha de saída será instável.';
$ec_lang['rc_notes_7_term']='Remanso na Entrada';
$ec_lang['rc_notes_7_def']='Quando a profundidade normal no canal de entrada é menor que a carga no vertedor (H<sub>p</sub>) necessária para escoar q<sub>t</sub>, ocorre fluxo restringido ou remanso a montante da entrada do canal. Isso é geralmente aceitável — o remanso reduz a velocidade e previne erosão a montante. Para verificar: usar uma calculadora de vertedor para encontrar H<sub>p</sub> para o q<sub>t</sub> e largura de crista dados, e comparar com a profundidade normal do canal de entrada. Se H<sub>p</sub> exceder a profundidade normal, ocorrerá remanso.';
$ec_lang['rc_notes_4_term']='Referência';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., e Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. O USDA ARS também publica uma <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">planilha Excel</a> baseada no mesmo método.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Filtro';
$ec_lang['rc_sketch_top_crest_curve'] = 'Curva de crista superior';
$ec_lang['rc_sketch_outlet_apron']    = 'Laje de saída';
$ec_lang['rc_sketch_radius']          = 'raio';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Pressão em Irrigação';
$ec_lang['ip_main_title']='Calculadora Gratuita Online de Pressão em Irrigação e Uniformidade de Distribuição';
$ec_lang['ip_main_desc']='Pressão no Ramo de Teste e Uniformidade Estimada';
$ec_lang['ip_h_supply']='Pressão de abastecimento';
$ec_lang['ip_elev_supply']='Elevação de abastecimento, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Vazão de projeto do emissor, q<sub>design</sub>';
$ec_lang['ip_h_design']='Pressão de projeto do emissor';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 para emissores não compensadores padrão; próximo a 0 para emissores com compensação de pressão">Expoente de descarga do emissor, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Caminho de teste';
$ec_lang['ip_group_reach']='Trecho';
$ec_lang['ip_group_upstream']='A montante';
$ec_lang['ip_group_downstream']='A jusante';
$ec_lang['ip_group_loss']='Perda';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Marcado: este trecho é um segmento da lateral de teste, extraído por emissores individuais. Desmarcado: este trecho é uma principal, apenas passando fluxo para laterais não no caminho de teste.">Lat. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Linhas laterais: emissores neste trecho apenas. Linhas principais: emissores totais em laterais OUTRAS que ramificam deste trecho. Para o trecho exatamente na própria tomada da lateral de teste, isto também inclui quaisquer laterais ainda mais abaixo na principal, ou compartilhando a mesma junção (por ex., uma lateral no lado oposto) — seu fluxo ramifica deste mesmo trecho também.">Emissores <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Elevação da extremidade a jusante deste trecho. Opcional em linhas interiores (padroniza para plano / mesma do nó acima se deixado em branco). Obrigatório na última linha: esse valor é a elevação do último emissor, que define diretamente a pressão de abastecimento necessária.">Elev. JUS <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='Elevação do último emissor (última linha) foi deixada em branco e padronizou para plano — entre com ela para um resultado preciso';
$ec_lang['ip_press']='Press.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Perda total do trecho, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Pressão baixa/negativa — verificar condições subatmosféricas';
$ec_lang['ip_pressure_warn_short']='Baixa';
$ec_lang['ip_pressure_high']='Locais com pressão alta precisam de redução de pressão';
$ec_lang['ip_pressure_high_short']='Alta';
$ec_lang['ip_max_head']='Pressão máx. adm. tubo';
$ec_lang['ip_max_head_tip']='Trechos cuja pressão exceder este valor são sinalizados. Deixe em branco para pular a verificação de alta pressão.';
$ec_lang['ip_h_far']='Pressão do último emissor';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Fluxo entrando apenas no caminho de teste modelado, não a zona/sistema inteiro — ver Q_zone no Projeto de Aplicação abaixo para o total do sistema.">Vazão de abastecimento do caminho de teste, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Vazão do último emissor, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Vazão média do emissor (lateral de teste), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Quanto maior (ou menor) você acredita que uma lateral típica/média funciona comparada a esta lateral de teste. A lateral de teste é deliberadamente o pior caso presumido, portanto sua própria média é uma substituição enviesada para uma média de campo — deixado em 0, a verificação de uniformidade e os números de projeto-aplicação abaixo usam a própria média da lateral de teste (provavelmente otimista) como está.">Est. ΔPressão, média vs. lateral de teste <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral reavaliado em cada pressão de linha lateral mais a diferença de pressão inserida acima — uma tentativa de corrigir pela lateral de teste ser o pior caso presumido, não um representativo. Alimenta tanto a verificação de uniformidade quanto a seção de projeto-aplicação abaixo.">Est. vazão média do emissor em campo, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Vazão calculada do último emissor dividida pela vazão média estimada do emissor no campo — esta é uma aproximação da Uniformidade de Distribuição do quarto inferior padrão (média do grupo inferior ÷ média da população); é obtida de uma pequena amostra modelada e de uma correção estimada pelo usuário, em vez de uma amostra estatística completa de campo. Valores iguais ou superiores a 1 são possíveis e válidos: significam apenas que a pressão do último emissor está igual ou acima da média estimada de campo, de modo que algum outro emissor é o ponto de menor pressão. Isso pode ocorrer porque o último emissor está em terreno baixo ou porque a estimativa de Δpressão é pequena demais.">Verificação de uniformidade, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='Pressão no emissor de teste ≥ pressão de abastecimento. Este provavelmente não é o emissor de pior caso, ou as tubulações poderiam ser menores.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Isso é diferente de nossa aproximação da medida de uniformidade padrão.">Vazão do último emissor ÷ vazão de projeto, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Sem solução: pressão de abastecimento necessária excede a pressão de abastecimento inserida. Aumentar pressão de abastecimento, reduzir demanda, ou usar uma tubulação maior.';
$ec_lang['ip_notes_1_def']='Adivinha a pressão no último (mais remoto) emissor, depois marcha a Linha de Grau de Energia de volta para o abastecimento, trecho por trecho, adicionando fricção e perdas menores ao longo do caminho. Elevação e carga de velocidade são retiradas de cada nó para relatar a pressão real lá. A pressão de extremidade distante adivinhada é ajustada (bisseção) até que a pressão de abastecimento necessária computada corresponda à pressão de abastecimento inserida — o mesmo problema de circuito fechado endereçado pelo solucionador de fluxo em tubulação na calculadora de Vazão Manning em Tubulações, estendido a uma rede ramificada.';
$ec_lang['ip_notes_2_term']='Trechos Principais vs. Laterais';
$ec_lang['ip_notes_2_def']='Cada linha é um trecho ao longo do caminho hidraulicamente único pior presumido (o caminho de teste) do abastecimento ao último emissor. Um trecho Principal apenas passa fluxo para laterais não no caminho de teste, portanto sua extração é uma multiplicação plana (vazão de projeto × contagem de emissores total do trecho) — sem sensibilidade de pressão local. A principal é uma tubulação de tronco compartilhada, portanto o trecho exatamente na própria tomada da lateral de teste deve incluir não apenas laterais entre seus próprios extremos mas também quaisquer laterais ainda mais abaixo na principal além dessa tomada, ou compartilhando a mesma junção (por ex., uma lateral no lado oposto) — seu fluxo viaja através desse mesmo trecho antes de se ramificar, independentemente de aparecerem em qualquer outro lugar nesta tabela. Um trecho Lateral é um segmento da própria lateral de teste: descarga do emissor é computada a partir da pressão local real via q = k·H<sup>x</sup>, e perda de fricção é reduzida pelo fator F(n) de Christiansen para contabilizar fluxo diminuindo conforme cada emissor no trecho extrai.';
$ec_lang['ip_notes_3_term']='Limitações';
$ec_lang['ip_notes_3_def']='Modela uma pressão de abastecimento fixa (sem curva de bomba), apenas um caminho de teste (não o campo completo), e uma curva de emissor de 2 parâmetros (defina o expoente próximo de 0 para aproximar um emissor com compensação de pressão). Duas razões de uniformidade diferentes são apresentadas, mantidas deliberadamente separadas: q<sub>last</sub>/q<sub>avg,field</sub> é uma aproximação da Uniformidade de Distribuição do quarto inferior padrão (média do grupo inferior ÷ média da população); porém, é obtida de uma pequena amostra modelada e de uma correção estimada pelo usuário, em vez da amostra estatística completa de campo padrão. Além disso, a lateral de teste é deliberadamente o pior caso presumido, de modo que sua média bruta, sem correção, subestimaria a verdadeira média de campo e faria a uniformidade parecer melhor do que realmente é; a entrada Δpressão existe especificamente para compensar esse viés. Valores iguais ou superiores a 1 ainda são possíveis: significam apenas que a pressão do último emissor está igual ou acima da média estimada de campo, de modo que algum outro emissor é o ponto de menor pressão. Isso pode ocorrer porque o último emissor está em terreno baixo ou porque a estimativa de Δpressão é pequena demais. q<sub>last</sub>/q<sub>design</sub> é uma verificação diferente, sem relação com uniformidade, em comparação com a vazão nominal do fabricante — útil para detectar um sistema com pressão geral acima ou abaixo do previsto, mas é uma verificação separada, a ser lida junto com o número de uniformidade, já que a vazão de projeto/nominal é independente da pressão média real de operação do sistema.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. Padrões ASAE/ASABE para projeto de microirrigação usam a mesma abordagem de perda de fricção de saída múltipla.';
$ec_lang['ip_notes_5_term']='Projeto de Aplicação';
$ec_lang['ip_notes_5_def']='Taxa de aplicação e fluxo de sistema/zona usam a vazão média estimada do emissor em campo (q<sub>avg,field</sub> — a média da própria lateral de teste, corrigida pela estimativa ΔPressão inserida), não uma taxa adivinhada: PR = q<sub>avg,field</sub> / A<sub>e</sub>, alimentada pelo valor modelado corrigido. Espaçamento e contagens de lateral/emissor do sistema amplo são entradas separadas aqui porque o caminho de teste modela apenas uma ramificação de pior caso, não cada lateral no campo.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Rede de Tubulações Ramificada';
$ec_lang['bpn_main_title']='Calculadora Gratuita Online de Pressão em Rede de Tubulações Ramificada (Sem Malhas)';
$ec_lang['bpn_main_desc']='Vazão e Pressão em Rede de Tubulações Ramificada (Árvore)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Carga estática de abastecimento: a carga da fonte com vazão zero. O nível d\'água de um reservatório ou tanque acima da elevação de abastecimento, ou a carga de shutoff de uma bomba (a vazão zero). Adicione os pontos de abastecimento 2 e 3 para definir uma curva de bomba ou de abastecimento variável; a ferramenta lê a carga na vazão de projeto.';
$ec_lang['bpn_elev_source']='Elevação de abastecimento';
$ec_lang['bpn_q_total']='Vazão total';
$ec_lang['bpn_q_total_tip']='Vazão total que sai da fonte (a soma de todas as demandas da rede).';
$ec_lang['bpn_p_min']='Menor pressão';
$ec_lang['bpn_p_min_tip']='A menor pressão a jusante em qualquer ponto da rede; o ponto crítico de entrega.';
$ec_lang['bpn_method']='Método de atrito';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Trechos de tubulação';
$ec_lang['bpn_id_tip']='Nome deste trecho de tubulação. Outros trechos fazem referência a ele na coluna ID montante.';
$ec_lang['bpn_upstream']='ID montante';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID do trecho que alimenta este. Deixe em branco para seguir o trecho diretamente acima (uma tubulação simples em série). Informe um ID aqui para ramificar a partir de outro trecho.';
$ec_lang['bpn_roughness_tip']='Rugosidade da tubulação para o método de atrito escolhido: n de Manning, C de Hazen-Williams ou altura de rugosidade e de Darcy-Weisbach (um comprimento). Tubulação plástica lisa típica: n cerca de 0,009, C cerca de 150, e cerca de 0,0015 mm.';
$ec_lang['bpn_demand']='Demanda';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Vazão fixa entregue na extremidade a jusante deste trecho.';
$ec_lang['bpn_demand_mult']='Multiplicador de demanda';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Multiplica todas as demandas dos trechos de uma vez, para uma simulação de horário de pico ou crescimento futuro. Use 1 para as demandas como informadas.';
$ec_lang['bpn_elev_down']='Elev. JUS';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Vazão do trecho';
$ec_lang['bpn_q_line_tip']='Vazão total conduzida por este trecho: sua própria demanda mais todas as demandas a jusante que ele alimenta.';
$ec_lang['bpn_p_down']='Press. JUS';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Carga de pressão manométrica no nó a jusante deste trecho. Um valor negativo (sinalizado) indica pressão subatmosférica; verifique o projeto.';
$ec_lang['bpn_sketch_heading']='Diagrama da rede';
$ec_lang['bpn_source_label']='Fonte';
$ec_lang['bpn_line_problem']='Este trecho não está conectado à fonte: aponta para um ID montante desconhecido, aponta para si mesmo, repete um ID que outro trecho já usa, ou forma uma malha (loop). Trechos que não estão conectados ficam sem solução.';
$ec_lang['bpn_bad_id_short']='ID inválido';
$ec_lang['bpn_not_connected_short']='Não conectado';
$ec_lang['bpn_dup_id_short']='ID duplicado';
$ec_lang['bpn_pressure_warn']='Pressão baixa/negativa; verifique condições subatmosféricas';
$ec_lang['bpn_pressure_warn_short']='Baixa';
$ec_lang['bpn_notes_1_term']='Série por padrão, ramificação por exceção';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Se o ID a montante ficar em branco, o trecho segue o trecho acima dele como uma tubulação em série. Informe o ID de um trecho a montante para ramificar a partir dele. O padrão é uma tubulação em série; uma árvore só se forma onde uma ramificação é informada.';
$ec_lang['bpn_notes_2_term']='Somente redes ramificadas, sem malhas';
$ec_lang['bpn_notes_2_def']='Cada trecho tem exatamente um trecho a montante (uma árvore). Esta ferramenta não resolve redes malhadas, que exigem métodos iterativos (EPANET ou similar). Como a rede não tem malhas, a solução é direta e exata.';
$ec_lang['bpn_notes_3_term']='Sem controles ativos de pressão';
$ec_lang['bpn_notes_3_def']='Você pode adicionar uma válvula de perda localizada fixa (um valor k), mas não válvulas redutoras ou sustentadoras de pressão (PRV/PSV). O estado aberto/fechado dessas válvulas depende da vazão e da pressão, o que exigiria iteração.';
$ec_lang['bpn_supply2_q']='Vazão de abastecimento 2';
$ec_lang['bpn_supply2_h']='Carga de abastecimento 2';
$ec_lang['bpn_supply3_q']='Vazão de abastecimento 3';
$ec_lang['bpn_supply3_h']='Carga de abastecimento 3';
$ec_lang['bpn_supply_pt_tip']='Pontos opcionais 2 e 3 da curva de abastecimento. Informe uma vazão e uma carga para cada um, para modelar uma bomba ou qualquer fonte cuja carga diminui à medida que fornece mais vazão; a ferramenta lê a carga na vazão de projeto. O ponto 1 acima é a carga estática a vazão zero. Deixe 2 e 3 em branco para uma carga de reservatório constante.';
$ec_lang['bpn_h_supply']='Carga de abastecimento';
$ec_lang['bpn_h_supply_tip']='Carga da fonte na vazão de projeto, lida a partir da curva de abastecimento. É igual à carga da fonte informada quando a curva é constante (um reservatório).';
$ec_lang['bpn_supply1_h']='Carga estática de abastecimento';
$ec_lang['lpn_main_menu']='Rede de Abastecimento de Água';
$ec_lang['lpn_main_title']='Modelagem Gratuita Online de Rede de Distribuição de Água com o Solucionador EPANET';
$ec_lang['lpn_main_desc']='Análise de Rede de Abastecimento de Água: Desenhe uma Rede de Tubulações Malhada ou Importe Arquivos EPANET';
$ec_lang['lpn_title_units']='Unidades {units}';
$ec_lang['lpn_tool_select']='Selecionar';
$ec_lang['lpn_tool_add_junction']='Junção';
$ec_lang['lpn_tool_add_reservoir']='Reservatório';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Tanque';
$ec_lang['lpn_tool_add_pipe']='Tubo';
$ec_lang['lpn_tool_add_pump']='Bomba';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Válvula';
$ec_lang['lpn_tool_add_text']='Texto';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Cadeia de junção e tubo';
$ec_lang['lpn_tool_vertices']='Vértices';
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
$ec_lang['lpn_tool_add_meter_tip']='Indique o ponto do cliente e depois sua conexão: um trecho ou nó. A demanda que você atribui ao cliente é somada ao nó na extremidade mais próxima desse trecho.';
$ec_lang['lpn_mode_add_meter']='Cliente: indique onde o cliente está, depois selecione o tubo ou o nó que o atende. Ou use Esc para cancelar.';
$ec_lang['lpn_pane_tab_customers']='Clientes';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Figuras';
$ec_lang['lpn_pane_shape_closed']='Fechado';
$ec_lang['lpn_pane_shape_points']='Pontos';
$ec_lang['lpn_customer_heading']='Cliente {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Demanda por serviço';
$ec_lang['lpn_field_meter_count']='Número de serviços';
$ec_lang['lpn_field_meter_total']='Demanda total';
$ec_lang['lpn_field_meter_total_tip']='Total somado à junção indicada abaixo.';
$ec_lang['lpn_field_meter_pipe']='Elemento conectado';
$ec_lang['lpn_field_meter_pipe_suggest']='O elemento mais próximo é {id}. Digite seu ID aqui para conectar este cliente a ele.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Conectado a';
$ec_lang['lpn_field_meter_node_tip']='A junção à qual este cliente está conectado. Arraste o ponto de conexão até um tubo para atendê-lo a partir de uma posição ao longo desse tubo.';
$ec_lang['lpn_meter_pipe_unknown']='Nada neste projeto se chama {id}, então o cliente foi deixado onde estava.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Nenhum padrão neste projeto se chama {id}, então o cliente foi deixado como estava.';
$ec_lang['lpn_meter_placed']='Cliente {id} adicionado. Informe sua descrição e demanda na tabela Clientes, ou selecione-o no modo Selecionar para abrir sua caixa de propriedades.';
$ec_lang['lpn_field_meter_pipe_tip']='O elemento ao qual o ramal deste cliente se conecta. Digite aqui, ou na tabela Clientes, o ID de um elemento diferente para alterá-lo, ou arraste o ponto de conexão até um elemento diferente.';
$ec_lang['lpn_field_meter_station']='Posição ao longo do tubo (%)';
$ec_lang['lpn_field_meter_station_tip']='Distância ao longo do tubo até a conexão de serviço, como porcentagem do tubo do primeiro nó ao segundo. 0 é em uma extremidade e 100 na outra. O círculo sobre o tubo faz o mesmo com o ponteiro.';
$ec_lang['lpn_field_meter_offset']='Deslocamento do tubo';
$ec_lang['lpn_field_meter_offset_tip']='Positivo é à direita do tubo olhando do primeiro nó em direção ao segundo. Digitar um valor aqui pode mover o cliente para o outro lado da rede principal, e sempre esquadra a linha de serviço em relação a ela.';
$ec_lang['lpn_field_meter_lumped']='Somado ao nó';
$ec_lang['lpn_field_meter_lumped_tip']='Nó mais próximo; as demandas deste cliente são somadas ali.';
$ec_lang['lpn_node_customers']='Demandas de clientes';
$ec_lang['lpn_node_customers_tip']='Lista de clientes adicionados aqui porque este era o nó mais próximo deles. As demandas dos clientes se somam às outras demandas listadas aqui. Um cliente é editado onde está no mapa ou na tabela Clientes.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} de Clientes ({n})';
$ec_lang['lpn_customer_detached']='⚠ Este cliente não está conectado a um tubo, então sua demanda não está nas respostas. Exclua-o, ou desenhe um tubo e mova o cliente para ele.';
$ec_lang['lpn_customer_fixed_head']='⚠ A extremidade mais próxima desse tubo tem uma superfície de água fixa, então esta demanda não afeta a simulação.';
$ec_lang['lpn_customer_node_inactive']='Este cliente está atribuído a uma junção que está inativa neste cenário, então sua demanda não faz parte do cálculo.';
$ec_lang['lpn_customer_detached_count']='Clientes não conectados a um tubo ({n}). Sua demanda não é contabilizada.';
$ec_lang['lpn_meter_pick_pipe']='Agora selecione o tubo ou o nó que atende a este cliente. O cliente permanece onde você o colocou. Pressione Esc para cancelar.';
$ec_lang['lpn_inp_export_flat_customers']='Um arquivo EPANET não tem clientes. A demanda dos clientes deste projeto ({n}) é gravada como uma linha de demanda na junção a que cada cliente está associado, nomeada com a etiqueta do cliente. O arquivo não registra o cliente em si: sua localização, o tubo que o atende, o ponto ao longo desse tubo onde o serviço se conecta ou quantos serviços ele representa. Essas informações permanecem no projeto; salve o arquivo de projeto para guardá-las.';

$ec_lang['lpn_area_hint_window_start']='Indique um canto da janela.';
$ec_lang['lpn_area_hint_window_go']='Indique o canto oposto para concluir.';
$ec_lang['lpn_area_hint_lasso_start']='Indique um ponto para iniciar o contorno.';
$ec_lang['lpn_area_hint_lasso_go']='Mova para desenhar o contorno. Indique o último ponto para concluir.';
$ec_lang['lpn_area_hint_polygon_start']='Indique o primeiro canto da área do polígono. Clique duas vezes para concluir.';
$ec_lang['lpn_area_hint_polygon_go']='Indique cada canto. Clique duas vezes no último para concluir.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Mantenha Shift pressionado ao selecionar para continuar com a seleção existente, adicionando ou removendo (alternando) o que você seleciona.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Pressione o mapa e arraste ao redor do que deseja, depois solte.';
$ec_lang['lpn_area_hint_touch_go']='Arraste ao redor do que deseja, depois solte para concluir.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Mostrar isto';
$ec_lang['lpn_multi_title']='{n} selecionados';
$ec_lang['lpn_multi_varies']='Vários';
$ec_lang['lpn_multi_applied']='Definido {prop} em {n}.';
$ec_lang['lpn_multi_no_fields']='Estes não têm nada que possa ser definido em conjunto aqui.';
$ec_lang['lpn_pane_pasted']='Células coladas ({n}). Células não alteradas ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Selecione esta área e cole linhas de uma planilha para adicioná-las.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='IDs que esta colagem altera ({n}). Clique em Colar para renomear essas linhas. Clique em Cancelar para não alterar nada.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Nada foi colado. {reasons}';
$ec_lang['lpn_pane_paste_more']='Linhas com problemas não mostradas aqui: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Linha {row}: uma nova linha precisa de um ID.';
$ec_lang['lpn_pane_paste_bad_id']='Linha {row}: o ID {id} tem um espaço ou uma aspa.';
$ec_lang['lpn_pane_paste_id_taken']='Linha {row}: o ID {id} já está em uso.';
$ec_lang['lpn_pane_paste_id_twice']='Linha {row}: o ID {id} é usado duas vezes nesta colagem.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Linha {row}: um novo nó precisa de {first} e {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Linha {row}: um novo trecho precisa de um nó De e um nó Para.';
$ec_lang['lpn_pane_paste_no_node']='Linha {row}: o nó {id} ainda não existe. Cole seus nós primeiro, depois seus trechos.';
$ec_lang['lpn_pane_paste_same_ends']='Linha {row}: De e Para são o mesmo nó.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Linha {row}: {text} não é um {col} válido.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Linha {row}: um novo Texto precisa de {first} e {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Linha {row}: {id} ainda não é um nó nem um trecho nesta rede. Cole-o primeiro e depois este Texto.';
$ec_lang['lpn_pane_paste_customer_no_position']='Linha {row}: um novo Cliente precisa de {first} e {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Linha {row}: uma nova Figura precisa de seus Pontos.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Linha {row}: {text} não é uma lista de pontos. Escreva cada ponto como {pair}, com ponto (.) como separador decimal, e separe os pontos com |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Linha {row}: uma Figura fechada precisa de pelo menos três pontos.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Linha {row}: um novo Cliente precisa de um trecho ou nó conectado.';
$ec_lang['lpn_pane_paste_no_pipe']='Linha {row}: o trecho {id} ainda não existe. Cole seus trechos primeiro e depois seus clientes.';
$ec_lang['lpn_pane_paste_no_customer_node']='Linha {row}: o nó {id} ainda não existe. Cole suas junções primeiro e depois seus clientes.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Linha {row}: o nó {id} não tem nenhum trecho para um Cliente se conectar.';
$ec_lang['lpn_pane_filled']='Células preenchidas para baixo ({n}). Células não alteradas ({skipped}).';
$ec_lang['lpn_pane_filldown']='Preencher para baixo';
$ec_lang['lpn_pane_delete_element']='Excluir elemento';
$ec_lang['lpn_pane_delete_elements']='Excluir elementos';
$ec_lang['lpn_pane_fill_none']='Nada nesta seleção pode ser preenchido para baixo.';
$ec_lang['lpn_pane_ctrlenter_filled']='Células preenchidas ({n}). Células não alteradas ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Ocultar esta coluna';
$ec_lang['lpn_pane_hide_cols']='Ocultar estas colunas';
$ec_lang['lpn_pane_show_all_cols']='Mostrar todas as colunas';
$ec_lang['lpn_pane_sort_asc']='Ordenar crescente';
$ec_lang['lpn_pane_sort_desc']='Ordenar decrescente';
$ec_lang['lpn_pane_manage_cols']='Gerenciar colunas…';
$ec_lang['lpn_pane_manage_cols_title']='Gerenciar colunas';
$ec_lang['lpn_pane_manage_cols_show']='Mostrar';
$ec_lang['lpn_pane_manage_cols_up']='Mover para cima';
$ec_lang['lpn_pane_manage_cols_down']='Mover para baixo';
$ec_lang['lpn_pane_manage_cols_top']='Mover para o início';
$ec_lang['lpn_pane_manage_cols_bottom']='Mover para o fim';
$ec_lang['lpn_pane_manage_cols_width']='Largura (em)';
$ec_lang['lpn_pane_width_tip']='As larguras das colunas são salvas neste navegador, não no projeto. Clique duas vezes no divisor de uma coluna para restaurar a largura padrão.';
$ec_lang['lpn_pane_colmenu_tip']='Ocultar ou gerenciar colunas';
$ec_lang['lpn_tool_area_window']='Selecionar uma janela';
$ec_lang['lpn_tool_area_lasso']='Selecionar um laço';
$ec_lang['lpn_tool_area_polygon']='Selecionar um polígono';
$ec_lang['lpn_tool_delete']='Excluir';
$ec_lang['lpn_tool_zoom_extent']='Ver tudo';
$ec_lang['lpn_tool_zoom_selection']='Ver seleção';
$ec_lang['lpn_tool_zoom_window']='Janela de zoom';
$ec_lang['lpn_zoom_in']='Aumentar zoom';
$ec_lang['lpn_zoom_out']='Diminuir zoom';
$ec_lang['lpn_field_text_bold']='Texto em negrito';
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
$ec_lang['lpn_field_text_anchor']='Conectado a';
$ec_lang['lpn_field_text_align']='Alinhamento horizontal';
$ec_lang['lpn_field_text_align_left']='Esquerda';
$ec_lang['lpn_field_text_align_center']='Centro';
$ec_lang['lpn_field_text_align_right']='Direita';
$ec_lang['lpn_field_text_valign']='Alinhamento vertical';
$ec_lang['lpn_field_text_valign_top']='Superior';
$ec_lang['lpn_field_text_valign_middle']='Meio';
$ec_lang['lpn_field_text_valign_bottom']='Inferior';
$ec_lang['lpn_field_text_rotation']='Ângulo (graus)';
$ec_lang['lpn_field_text_match_pipe']='Girar para o ângulo do trecho mais próximo';
$ec_lang['lpn_field_text_flip']='Girar 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Anexado a';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Este texto foi colocado perto o suficiente de um elemento para segui-lo, então ele se move junto com esse elemento e tem uma linha de chamada. Um texto em uma linha de chamada usa o alinhamento horizontal e vertical do lado em que está, por isso essas duas linhas não são oferecidas enquanto ele está anexado.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Coeficiente de emissor';
$ec_lang['lpn_field_emitter_tip']='Uma vazão extra que depende da pressão, para um aspersor, uma saída aberta ou um vazamento modelado. A vazão liberada é este coeficiente multiplicado pela pressão elevada ao expoente do emissor, definido uma única vez para toda a rede em Configurações, Cálculo, Hidráulica. Deixe em branco em uma junção comum.';
$ec_lang['lpn_field_elev']='Elevação';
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
$ec_lang['lpn_field_head']='Carga';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Nível da superfície da água no reservatório, medido como uma altura, não como uma pressão. Deixe em branco para colocar a superfície da água na elevação do reservatório.';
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
$ec_lang['lpn_field_tank_base_elev']='Elevação do fundo';
$ec_lang['lpn_field_tank_base_elev_tip']='Elevação do fundo do tanque, a partir da qual a profundidade e o volume da água são medidos. Se deixada em branco, o fundo fica na elevação do terreno.';
$ec_lang['lpn_tank_ground_elev_tip']='Elevação do terreno no tanque. A pressão no tanque é medida a partir daqui, como em uma junção.';
$ec_lang['lpn_field_tank_level']='Profundidade inicial da água';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Profundidade da água parada no tanque, medida a partir do fundo do tanque, para cima. A superfície da água é a elevação do fundo do tanque mais esta profundidade.';
$ec_lang['lpn_field_tank_minlevel']='Profundidade mínima da água';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Profundidade da água na qual o tanque é considerado vazio, medida a partir do fundo do tanque, para cima.';
$ec_lang['lpn_field_tank_maxlevel']='Profundidade máxima da água';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Profundidade da água na qual o tanque está cheio, medida a partir do fundo do tanque, para cima.';
$ec_lang['lpn_field_tank_diameter']='Diâmetro do tanque';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Largura do tanque de lado a lado. Está nas mesmas unidades da elevação, não nas unidades de diâmetro de tubo. Ela define quanta água uma dada profundidade contém.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Elevação da superfície da água no tanque: a elevação do fundo mais a profundidade da água.';
$ec_lang['lpn_close']='Fechar';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Acoplar à esquerda do mapa';
$ec_lang['lpn_dock_right']='Acoplar à direita do mapa';
$ec_lang['lpn_dock_float']='Flutuar';
$ec_lang['lpn_dock_autohide']='Ocultar automaticamente';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Propriedades';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Nada está selecionado. Selecione um elemento no mapa para ver suas propriedades.';
$ec_lang['lpn_empty_hint']='Use Arquivo, Novo projeto para abrir um exemplo. Ou comece adicionando um reservatório, uma junção e um tubo pela barra de ferramentas.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Sua rede está intacta.';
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
$ec_lang['lpn_examples_welcome']='Bem-vindo à modelagem de redes de abastecimento de água';
$ec_lang['lpn_examples_heading']='Abra uma cópia de um exemplo';
$ec_lang['lpn_examples_sub']='Cada exemplo abre como uma cópia. Altere-o e salve-o, ou abra uma cópia nova para recomeçar.';
$ec_lang['lpn_examples_open']='Abrir';
$ec_lang['lpn_examples_menu']='Abrir exemplo…';
$ec_lang['lpn_examples_blank']='Ou comece aqui';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Nós: {nodes}, trechos: {links}';
$ec_lang['lpn_examples_failed']='Não foi possível carregar os exemplos. Use Arquivo, Novo projeto para começar um desenho.';
$ec_lang['lpn_examples_loading']='Carregando exemplos…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Corrigir algo';
$ec_lang['lpn_help_notes']='Notas sobre esta página';
$ec_lang['lpn_guide_about_heading']='Sobre esta calculadora';
$ec_lang['lpn_guide_group_from']='Do menu {menu}';
$ec_lang['lpn_guide_menu_named']='Menu {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Tabelas e atalhos de teclado';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Manual do usuário';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Conteúdo';
$ec_lang['lpn_guide_rail_hide']='Ocultar o conteúdo';
$ec_lang['lpn_guide_rail_show']='Mostrar o conteúdo';
$ec_lang['lpn_guide_search']='Pesquisar no manual do usuário';
$ec_lang['lpn_guide_boxes_heading']='Caixas';
$ec_lang['lpn_guide_boxes_intro']='Cada caixa pode ser movida, redimensionada, acoplada à esquerda ou à direita do mapa, ou fechada. O ? na barra de título de uma caixa abre a sua ajuda.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Quando o ponteiro sai, uma caixa sem foco é ocultada após um breve intervalo. Uma caixa com foco é ocultada quando você clica fora dela, pressiona Esc ou sai dela com Tab estando o ponteiro em outro lugar.';
$ec_lang['lpn_guide_box_help']='Ajuda desta caixa';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Caixa {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Um nome esmaecido é um botão que está oculto na barra de ferramentas no momento.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Mostra as propriedades do elemento selecionado, ou de vários elementos selecionados. A caixa abre ao lado da seleção ou onde foi movida por último. Um valor editado altera a rede imediatamente, e o rótulo do elemento no mapa e o painel Tabelas são atualizados junto com ele. Os resultados calculados aparecem como linhas somente leitura e não podem ser editados.';
$ec_lang['lpn_guide_text_find_popup']='Localiza os elementos que atendem a uma condição, como todo tubo menor que 8 pol. ou toda junção abaixo de 40 psi, e pode alterar uma propriedade em todos eles em uma única operação. Use-a para verificar um modelo antes de resolvê-lo (uma elevação ausente, um diâmetro digitado na unidade errada), para listar locais com problema depois de resolvido (pressão baixa, velocidade alta) e para fazer uma correção em muitos elementos.\n\nAs listas O que pesquisar, Propriedade, Condição e Valor montam uma condição e a escrevem como uma linha de texto na caixa Consulta. A linha também pode ser editada diretamente, e as listas a acompanham. Uma consulta que as listas não conseguem expressar, como duas condições unidas por OU, oculta as listas até que o botão Usar os controles seja clicado. Para pesquisar, pressione Enter na caixa Consulta ou clique no botão Localizar.';
$ec_lang['lpn_guide_text_settings_box']='Contém as configurações do projeto aberto e deste navegador, organizadas em seções. Escolha Água, Configurações para abri-la. Dois botões, Restaurar padrões e Apagar tudo nesta página, as redefinem. A caixa permite pesquisa: digite uma ou mais palavras em Pesquisar configurações para listar apenas as configurações que mencionam todas elas. A posição e o tamanho desta caixa são mantidos apenas neste navegador.';
$ec_lang['lpn_guide_text_library_box']='Contém os padrões, as curvas, os tipos de tubulação, as listas de conexões, os controles e as regras do projeto, cada um em sua seção. Escolha Água, Bibliotecas para abri-la. Um elemento se refere a um padrão, uma curva, um tipo de tubulação ou uma lista de conexões pelo ID desse item, e o item é criado, editado e excluído aqui. Tudo é salvo com o projeto, e Desfazer reverte uma edição feita aqui. A posição e o tamanho da caixa são mantidos apenas neste navegador.';
$ec_lang['lpn_guide_text_energy_box']='Informa o consumo de energia, a potência de pico e o custo de cada bomba na última simulação de período estendido, usando a eficiência de cada bomba e o preço da energia definido em Configurações, Energia. Exige uma Duração total da simulação em Configurações e uma rede resolvida. Não altera a rede.';
$ec_lang['lpn_guide_text_contour_box']='Controla o mapa de isolinhas desenhado sobre o mapa a partir da propriedade de nó escolhida em Colorir nós por, no esquema de cores escolhido em Configurações, Visualização, Cores dos nós: o preenchimento e sua opacidade, até onde a cor se estende a partir de cada tubo, e o intervalo e os rótulos das isolinhas. Com Sem cor escolhido, não há propriedade a traçar e nada é desenhado. Mostrar gráfico desenha ou oculta o mapa e não altera nenhuma outra configuração; as cores dos nós permanecem como estão. Altera apenas a exibição, não a rede.';
$ec_lang['lpn_guide_text_scncmp_box']='Resolve cada cenário marcado na caixa Cenários: gerenciador, todos eles a menos que as marcas tenham sido desmarcadas, a partir de uma cópia do desenho, e tabula para cada um o número de valores individuais, o multiplicador de demanda, a duração total da simulação, o passo de tempo hidráulico, a menor pressão e a maior velocidade. Escolha Água, Relatórios, Cenários: comparação para abri-la. A comparação começa quando a caixa abre e recomeça após cada edição enquanto ela permanece aberta.\n\nEla não altera o projeto, e o cenário que está aberto permanece como estava.';
$ec_lang['lpn_guide_text_rptbox']='Mostra o relatório de texto gerado pelo motor EPANET para a última simulação de período estendido, incluindo seus avisos e o resumo da rede. Cada simulação de período estendido o substitui; uma resolução em um único instante não o substitui, e uma edição mantém o relatório anterior.';
$ec_lang['lpn_guide_text_status_box']='Lista, em ordem cronológica, cada mudança durante a última simulação de período estendido: a abertura ou o fechamento de uma bomba, válvula ou tubo, um tanque que começa a encher ou a esvaziar ou que fica cheio ou vazio, e qualquer passo de tempo que não convergiu totalmente. Somente as mudanças são listadas, não todos os passos de tempo.';
$ec_lang['lpn_guide_text_full_box']='Lista todos os nós e todos os trechos em cada passo de tempo do relatório, nas unidades mostradas no painel Tabelas. Sem simulação de período estendido, mostra a solução atual em um único instante. Baixar, copiar ou imprimir inclui todos os passos de tempo, e a tabela mostra um de cada vez.';
$ec_lang['lpn_guide_text_calib_box']='Compara um arquivo de medições de campo com os resultados calculados nos mesmos locais e horários, um arquivo para cada parâmetro. O arquivo é mantido apenas durante a sessão atual e não é salvo com o projeto.';
$ec_lang['lpn_guide_text_hotkeys_popup']='O manual do usuário. Suas seções são Como usar o manual do usuário, Barra de ferramentas, Menus, Mapa, Captura de tela, Tabelas, Caixas, Sobre esta calculadora e Notas sobre esta página. Barra de ferramentas e Menus listam cada botão da barra de ferramentas e cada linha de menu com seu atalho de teclado, Caixas tem uma entrada para cada caixa, e as outras seções descrevem o que a página faz. Escolher uma linha mostra onde está esse controle; nunca o executa. Pressione Ctrl+K para pesquisar, ou pressione / enquanto o manual do usuário tem o foco. Ctrl+K não pesquisa enquanto uma pergunta está aberta.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='A linguagem de consulta';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Escopo.Propriedade condição valor</code></td><td>Uma condição. O escopo é Tudo, Junção, Reservatório, Tanque, Tubo, Bomba, Válvula, Texto, Cliente ou Fonte. A propriedade é qualquer entrada da lista <strong>Propriedade</strong> para esse escopo.</td></tr><tr><td>Condições</td><td>igual a, maior que, menor que, contém, n maiores, n menores e vazio. Contém se aplica somente a texto. Em n maiores e n menores, n é uma contagem, como em 5 maiores. Com a própria letra n, como em <code>Pipe.Velocity n highest</code>, ou com a caixa <strong>Valor</strong> vazia, são listados 10 elementos. Vazio encontra os elementos que não têm valor para a propriedade. Conectividade tem quatro condições e não recebe valor.</td></tr><tr><td>Valores</td><td>Um número é digitado sem a unidade, na unidade mostrada em <strong>Propriedades</strong> e no painel <strong>Tabelas</strong>: 40, não 40 psi. O texto, inclusive um ID, é colocado entre aspas simples ou duplas: <code>\'60\'</code>.</td></tr><tr><td>E, OU e parênteses</td><td>E é avaliado antes de OU, e os parênteses agrupam condições. NÃO não está disponível.</td></tr><tr><td>Grafia</td><td>As palavras não diferenciam maiúsculas de minúsculas. As palavras em inglês são aceitas em todos os idiomas, de modo que uma consulta copiada deste manual do usuário funciona em uma página em qualquer idioma.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Exemplos na Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Abra o exemplo Net3 para acompanhar. A pressão está em psi e a velocidade em ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>A junção 60 e o tubo 60. Uma junção e um tubo podem ter o mesmo ID, de modo que uma pesquisa de ID em Tudo pode retornar mais de um elemento.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Junções 10, 40, 50, 20 e 153, da menor pressão para a maior. A junção 10 está a -0,6 psi, uma pressão negativa que exige revisão.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Tubos 60, 125, 329, 123 e 149, da maior velocidade para a menor. O tubo 60 conduz 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Junções 10, 20, 40 e 50, e tubos 60, 125 e 329: pressões baixas e velocidades altas em uma só lista.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Junções 10, 20, 40 e 50, as pressões baixas em terreno alto. As duas condições devem se aplicar ao mesmo tipo de elemento: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> não corresponde a nada, porque nenhum elemento é ao mesmo tempo uma junção e um tubo.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>O tubo 330, o único tubo fechado no arquivo Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Nenhum, como o arquivo é distribuído. Com o tubo 247 fechado (ver Substituir e Desfazer), as junções 215, 217, 219 e 225: as junções que uma ruptura no tubo 247 deixaria sem abastecimento. Repetir isto para cada tubo é uma análise de criticidade.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Resultados, a seleção e as Tabelas';
$ec_lang['lpn_guide_find_results_def']='<p>Os elementos correspondentes são listados abaixo do botão <strong>Localizar</strong>. Maior que e n maiores listam o maior valor primeiro, menor que e n menores listam o menor valor primeiro, e as outras condições listam pelo valor encontrado e depois pelo ID. Uma consulta com E ou OU lista os nós e depois os trechos, cada grupo por ID. Uma única correspondência é mostrada no mapa imediatamente. Selecione uma linha para centralizar o mapa nesse elemento. Se nada estiver selecionado, o elemento também é selecionado; se algo estiver, o elemento é destacado e a seleção não é alterada. Shift+clique ou Ctrl+clique em uma linha para adicioná-la à seleção ou removê-la. <strong>Localizar</strong> não seleciona todas as correspondências por si só.</p><p>O botão <strong>Filtrar na tabela atual</strong> aplica a mesma consulta ao painel <strong>Tabelas</strong>. Cada tabela a que a consulta se aplica mostra somente as linhas correspondentes, com a consulta e a contagem de linhas acima delas. Para selecionar todas as correspondências no mapa, selecione essas linhas e escolha <strong>Selecionar no mapa</strong> no menu de clique com o botão direito. Um filtro de tabela não é salvo com o projeto e termina quando a página é recarregada. Uma linha editada de modo que deixe de corresponder permanece na tabela, esmaecida e marcada com um sinal de aviso, até que o botão <strong>Filtrar na tabela atual</strong> seja pressionado novamente.</p>';
$ec_lang['lpn_guide_find_replace_term']='Substituir e Desfazer';
$ec_lang['lpn_guide_find_replace_def']='<p>A parte <strong>Alterar o que foi encontrado</strong> da caixa grava uma propriedade em todos os elementos que a consulta encontrou. Escolha a propriedade na lista <strong>Propriedade a alterar</strong>, digite o novo valor na caixa <strong>Novo valor</strong> na unidade exibida e clique no botão <strong>Substituir</strong>. A caixa então informa quantos elementos seriam alterados, sem contar os que já têm o novo valor. Clique no botão <strong>Alterar</strong> para aplicar a alteração, ou <strong>Cancelar</strong>. Um <strong>Desfazer</strong> reverte a substituição inteira.</p><p>Exemplo na Net1: <code>Pipe.Diameter below 10</code> encontra os tubos 31, 122, 113 e 121. Escolha <strong>Diâmetro</strong>, digite 10 e clique em <strong>Substituir</strong>; a caixa mostra "Alterar 4 elementos?". Clique em <strong>Alterar</strong> para definir os quatro tubos como 10 pol. Um <strong>Desfazer</strong> os devolve a 6 e 8 pol.</p><p>Exemplo na Net3: <code>Pipe.ID equal to \'247\'</code> encontra o tubo 247. Escolha <strong>Fechado</strong> na lista <strong>Propriedade a alterar</strong>, escolha <strong>Fechado</strong> novamente na lista <strong>Novo valor</strong> e clique em <strong>Substituir</strong> e depois em <strong>Alterar</strong>, para fechar o tubo para o exemplo de conectividade acima. <strong>Desfazer</strong> o abre novamente.</p><p><strong>Substituir</strong> exige um único tipo de elemento; portanto, em Tudo, escolha primeiro um tipo de elemento na lista <strong>O que pesquisar</strong>. Em um cenário diferente de Base, a substituição é armazenada nesse cenário, como seria a mesma edição em <strong>Propriedades</strong>. Onde há elevações do Mapbox disponíveis, a <strong>Elevação</strong> pode ser substituída pelo DEM do Mapbox em vez de um valor digitado.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Os valores são comparados com precisão total e listados com quatro casas decimais. Igual a raramente corresponde a um resultado calculado; use maior que e menor que.</li><li>Pressão, carga, vazão, velocidade e os demais resultados são os do último cálculo. Com a configuração <strong>Recalcular automaticamente</strong> desmarcada, eles descrevem a rede como estava no último <strong>Executar</strong>.</li><li>Maior que e menor que aplicados a texto usam a ordem de dicionário, com os números em ordem numérica: na Net1, <code>Junction.ID above \'20\'</code> encontra as junções 21, 22, 23, 31 e 32.</li><li>Em <strong>Tudo</strong>, só são oferecidos ID, <strong>Descrição</strong>, <strong>Etiqueta</strong> e <strong>Conectividade</strong>. Escolha um tipo de elemento na lista <strong>O que pesquisar</strong> para ver a lista completa de propriedades.</li><li>Um item de Texto não tem ID. <strong>Busque</strong>-o pelas suas palavras, como em <code>Text.Text contains \'pump\'</code>.</li><li>As quatro condições de <strong>Conectividade</strong> para um nó são sem trechos no nó, sem trechos abertos no nó, sem caminho de trechos até uma fonte e sem caminho aberto até uma fonte. Uma fonte é um reservatório ou um tanque.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='Para que serve um cenário';
$ec_lang['lpn_guide_scn_use_def']='<p>Os cenários guardam muitos projetos, vistas ou situações no mesmo projeto, como dia médio, dia de maior consumo, hora de pico, uma figura para apresentação em relatório, uma adutora fora de serviço ou uma substituição proposta. A rede é desenhada uma só vez, no cenário Base. Todo outro cenário guarda apenas seus valores individuais, os valores que diferem do cenário de que herda, e lê todo o resto desse cenário. Uma edição em Base, portanto, chega a todo cenário que não tenha um valor individual para aquele valor.</p><p>Um novo projeto começa com seis cenários prontos: 1. Teste de vazão: Estático, 2. Teste de vazão: Intermediário, 3. Teste de vazão: Máximo, 4. Dia médio, 5. Dia máximo e 6. Hora de pico. São cenários comuns, que podem ser renomeados, editados e excluídos. Cada um começa com um valor individual, seu multiplicador de demanda: 1 para os testes de vazão e o Dia médio, 2 para o Dia máximo e 3 para a Hora de pico. Os multiplicadores são valores provisórios, a substituir por valores do sistema que está sendo modelado. Um projeto aberto a partir de um arquivo, inclusive cada exemplo, ou importado de um arquivo EPANET tem apenas Base.</p><p>A vazão de incêndio é verificada com a <strong>Vazão de incêndio: análise</strong>, que testa todas as junções ou as junções selecionadas. O Dia máximo é o cenário normalmente aberto quando ela é executada.</p>';
$ec_lang['lpn_guide_scn_open_term']='O cenário aberto';
$ec_lang['lpn_guide_scn_open_def']='<p>O botão <strong>Cenário</strong> na faixa de status abaixo do mapa dá o nome do cenário aberto e conta seus valores individuais, como em Cenário: Base | <strong>Nº de valores individuais</strong>: 0. Clique nele, ou escolha <strong>Água</strong>, <strong>Cenários</strong>, para trocar de cenário ou para adicionar, copiar, renomear ou excluir um. Cada cenário da lista mostra entre parênteses o seu número de valores individuais, e uma marca de verificação fica no que está aberto. A linha <strong>Cenários: gerenciador</strong> abre a árvore de cenários e alternativas, ou somente a lista de cenários enquanto o <strong>Modo básico</strong> está marcado.</p><p>O desenho, os rótulos, as <strong>Propriedades</strong>, as <strong>Tabelas</strong> e os resultados pertencem todos ao cenário aberto, e a página resolve somente o cenário aberto. <strong>Cenários: comparação</strong>, descrita em sua própria entrada, resolve os outros a partir de cópias. O cenário aberto é salvo com o projeto.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Onde aparecem os valores individuais';
$ec_lang['lpn_guide_scn_marks_def']='<p>No mapa, um elemento que tem um valor individual no cenário aberto é circundado por um anel âmbar, e um elemento que herda um valor individual de um cenário ou alternativa pai é circundado por uma linha cinza tracejada. Para demanda, diâmetro, rugosidade, coeficiente de perda de carga localizada e comprimento, o anel aparece apenas enquanto <strong>Configurações</strong>, <strong>Visualização</strong>, <strong>Rótulos de nó</strong> ou <strong>Rótulos de trecho</strong> mostra esse valor no mapa; um valor individual de qualquer outra propriedade sempre tem o seu anel. Em <strong>Tabelas</strong>, uma célula que contém um valor definido pelo cenário aberto tem à esquerda o ponto cheio e a seta descritos abaixo, e eles funcionam como em <strong>Propriedades</strong>. Sua dica mostra a alternativa que o guarda, como em Físico alt.: Adutora maior. <strong>Mostrar cenários</strong>, no menu de célula de uma tabela, lista cada elemento uma vez para cada cenário.</p><p>Cada linha de <strong>Propriedades</strong> que um cenário pode sobrescrever tem uma marca à esquerda. Um ponto cheio significa que o cenário aberto tem um valor individual para esse valor; clique nele para limpar o valor individual. Uma seta sobre o ponto cheio empurra o valor individual para cima: clique nela e, após uma confirmação que informa para onde o valor vai, ele é limpo aqui e inserido no cenário pai. Um ponto vazio significa que o valor é herdado; clique nele para tornar o valor mostrado um valor individual. Um triângulo significa que cenários abaixo deste têm valores individuais para esse valor; clique nele para limpá-los, após uma confirmação. Sob uma linha com valor individual fica o que Limpar restaura, como em Limpar restaura 18 pol., o valor em Base. A caixa <strong>Configurações</strong> tem apenas o ponto cheio e o triângulo, porque digitar um valor ali é o que cria um valor individual.</p><p>Para ocultar os anéis, desmarque <strong>Mostrar marcadores de valor individual no mapa</strong> em <strong>Configurações</strong>, <strong>Página</strong>, ou escolha <strong>Mapa</strong>, <strong>Mapa limpo</strong>. Ambos são mantidos neste navegador, não no projeto. <strong>Tabelas</strong> marca os valores individuais de qualquer modo.</p>';
$ec_lang['lpn_guide_scn_make_term']='Criar e limpar valores individuais';
$ec_lang['lpn_guide_scn_make_def']='<p>Com um cenário diferente de Base aberto, uma edição de um valor que os cenários podem sobrescrever é guardada como valor individual no cenário aberto, seja qual for o modo de fazê-la: digitando em <strong>Propriedades</strong>, editando uma célula em <strong>Tabelas</strong>, <strong>Substituir</strong> em <strong>Localizar e substituir</strong>, arrastando um nó ou inserindo suas coordenadas, <strong>Mudar o tipo</strong> (o novo tipo é o valor individual) ou <strong>Colar propriedades na seleção</strong>. Uma configuração digitada na caixa <strong>Configurações</strong> é guardada como valor individual quando os cenários podem sobrescrever essa configuração. Base não é alterado. Em Base, as mesmas edições alteram a própria rede e chegam a todo cenário que não tenha um valor individual para o valor.</p><p><strong>Excluir</strong> age de outro modo. Em um cenário, <strong>Excluir</strong> não remove um elemento que existe em Base. Ele torna o elemento inativo no cenário aberto, e, quando o elemento é um nó, também torna inativos seus tubos, e uma mensagem informa isso. O elemento continua no desenho e nos outros cenários. Um elemento desenhado enquanto um cenário está aberto fica inativo em Base e ativo nesse cenário, e <strong>Excluir</strong> nesse cenário o remove. Excluir um elemento em Base também exclui seus valores individuais em todos os cenários, após uma pergunta que os conta. Uma Figura segue a mesma regra de um elemento. Clientes não pertencem a nenhum cenário e são excluídos de vez.</p><p>A linha <strong>Gerenciador de valores individuais</strong> da lista <strong>Cenários</strong> abre uma lista de todos os valores individuais do cenário aberto, por categoria, cada um ao lado do valor herdado que ele substitui. Um gráfico de série temporal no mapa que o cenário abriu, moveu ou alterou é uma linha à parte. Marque linhas e clique em <strong>Limpar valores individuais selecionados</strong>, clique em <strong>Limpar valor individual</strong> em uma linha, ou clique em <strong>Limpar todos os valores individuais</strong>. Cada valor volta então ao valor herdado, e <strong>Desfazer</strong> reverte isso. Selecione um ID na lista para ir ao elemento no mapa. O ponto em <strong>Propriedades</strong> e a linha <strong>Limpar valor individual</strong> no menu de célula de <strong>Tabelas</strong> limpam um valor individual de cada vez.</p>';
$ec_lang['lpn_guide_scn_scope_term']='O que um cenário pode e não pode sobrescrever';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Propriedades</strong></td><td>Toda propriedade de um nó ou trecho, exceto as listadas abaixo, inclusive sua posição, se está ativo e seu tipo (<strong>Mudar o tipo</strong>). Um Texto pode sobrescrever suas palavras, posição, tamanho, alinhamento, negrito, ângulo e se é mostrado. Uma Figura pode sobrescrever se é mostrada. Uma propriedade personalizada sempre pode ser sobrescrita. As propriedades ficam nas categorias <strong>Físico</strong>, <strong>Demanda</strong>, <strong>Topologia ativa</strong>, <strong>Configurações iniciais</strong>, <strong>Constituinte</strong>, <strong>Vazão de incêndio</strong>, <strong>Custo de energia</strong>, <strong>Propriedades personalizadas</strong>, Texto, <strong>Apresentação</strong> e <strong>Cálculo</strong>.</td></tr><tr><td><strong>Configurações</strong></td><td>As configurações salvas com o projeto, exceto as listadas abaixo: as opções de cálculo (por exemplo, o multiplicador de demanda, a duração total da simulação, o passo de tempo hidráulico e o método de atrito), o padrão de demanda predefinido, os valores dados a novos elementos e as configurações de apresentação (tamanhos, cores, rótulos, isolinhas, a vista do mapa e os gráficos de série temporal no mapa).</td></tr><tr><td><strong>Igual em todos os cenários</strong></td><td>O ID, a <strong>Descrição</strong> e a <strong>Etiqueta</strong> de um elemento; os nós das extremidades e as curvas de um trecho; Clientes e os pontos de uma Figura; as unidades e o sistema de coordenadas; e o conteúdo das <strong>Bibliotecas</strong> (padrões, curvas, tipos de tubulação, listas de conexões, controles e regras). Uma edição de qualquer um desses itens altera todos os cenários. Um cenário pode apontar um elemento para outra curva, tipo de tubulação, lista de conexões ou padrão, mas não pode alterar o que há dentro deles.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Exemplo na Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Abra o exemplo Net1. A comparação abaixo também lista os cenários próprios do exemplo, Dia máximo, Hora de pico e seus filhos de ruptura de adutora, que não são usados aqui. Escolha <strong>Água</strong>, <strong>Cenários</strong>, <strong>Novo cenário…</strong>, digite Adutora maior e clique em <strong>OK</strong>. Selecione o Tubo 10 no mapa e digite 24 em <strong>Diâmetro</strong>, em <strong>Propriedades</strong>; Base tem 18 pol., mostrado abaixo do campo como Cenário base: 18. Escolha Base na lista <strong>Cenários</strong>, escolha <strong>Novo cenário…</strong> de novo, digite Dia máximo 1,8 e digite 1,8 em <strong>Multiplicador de demanda</strong>, em <strong>Configurações</strong>, <strong>Cálculo</strong>, <strong>Hidráulica</strong>. Depois escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Cenários: comparação</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Menor pressão</strong></td><td colspan="3"><strong>Maior velocidade</strong></td></tr><tr><td><strong>Cenário</strong></td><td><strong>Nº de valores individuais</strong></td><td><strong>Multiplicador de demanda</strong></td><td><strong>Junção</strong></td><td><strong>Pressão (psi)</strong></td><td><strong>Tempo (hr)</strong></td><td><strong>Trecho</strong></td><td><strong>Velocidade (ft/sec)</strong></td><td><strong>Tempo (hr)</strong></td></tr><tr><td>Base</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2,76</td><td>16:00</td></tr><tr><td>Adutora maior</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2,87</td><td>16:00</td></tr><tr><td>Dia máximo 1,8</td><td>1</td><td>1,8</td><td>N32</td><td>15,78</td><td>9:00</td><td>L10</td><td>3,49</td><td>9:00</td></tr></tbody></table><p>A duração total da simulação é 24:00 em todos eles, de modo que cada menor pressão e maior velocidade é o extremo ao longo do dia, no horário mostrado. A adutora maior eleva a menor pressão em cerca de 1 psi. Um multiplicador de 1,8 a reduz para 15,78 psi às 9:00, e a maior velocidade passa para o Tubo 10. Cada cenário criado aqui tem um valor individual, e Base mantém seus valores.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Pontos a observar';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Um valor individual igual ao valor herdado ainda é um valor individual. Ele é contado, e o <strong>Gerenciador de valores individuais</strong> o marca (igual).</li><li>O <strong>Modo básico</strong> é uma configuração deste navegador, não do projeto. Fica desativado para um projeto cujos cenários e alternativas ele não consegue mostrar. As alternativas e o <strong>Cenários: gerenciador</strong> são descritos em Como funcionam os cenários e as alternativas e Como gerenciar cenários, no início desta entrada.</li><li><strong>Desfazer</strong> guarda 20 passos. Cada passo restaura os cenários e o cenário aberto junto com o desenho, de modo que adicionar, renomear e excluir um cenário pode ser desfeito.</li><li>Exportar um arquivo EPANET grava somente o cenário aberto, com os valores e as posições de nós que esse cenário lê. Os cenários em si são gravados somente no arquivo do projeto.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='O que a tabela contém';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Cenário</td><td>O nome do cenário. O cenário aberto é marcado (aberto no momento).</td></tr><tr><td><strong>Nº de valores individuais</strong></td><td>Os valores individuais do próprio cenário, contados como na lista <strong>Cenários</strong>. Uma opção de cálculo como o multiplicador de demanda conta como um, e um valor individual igual ao valor herdado também conta.</td></tr><tr><td><strong>Multiplicador de demanda</strong>, <strong>Duração total da simulação</strong>, <strong>Passo de tempo hidráulico</strong></td><td>Os valores sob os quais o cenário foi resolvido, os seus próprios ou os do projeto. Um cenário em regime permanente mostra um traço no passo de tempo.</td></tr><tr><td><strong>Menor pressão</strong>: <strong>Junção</strong>, <strong>Pressão</strong>, <strong>Tempo (hr)</strong></td><td>A menor pressão em uma junção, em três colunas: o ID da junção, a pressão e o momento em que ocorre. Reservatórios e tanques ficam de fora porque cada um tem carga fixa.</td></tr><tr><td><strong>Maior velocidade</strong>: Trecho, <strong>Velocidade</strong>, <strong>Tempo (hr)</strong></td><td>A maior velocidade em um tubo ou válvula, em três colunas: o ID do trecho, a velocidade e o momento em que ocorre. As bombas ficam de fora.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Cenários em regime permanente e de período estendido';
$ec_lang['lpn_guide_cmp_run_def']='<p>Um cenário com <strong>Duração total da simulação</strong> maior que 0 é executado ao longo de todo o período pelo motor EPANET. Sua menor pressão e sua maior velocidade são os extremos de todos os passos de tempo, cada um mostrado com seu horário. Um cenário com <strong>Duração total da simulação</strong> igual a 0 é resolvido em um único instante. A duração total da simulação é uma das opções que um cenário pode sobrescrever, de modo que uma só tabela pode conter os dois tipos.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Um cenário que não pode ser resolvido mostra o motivo no lugar de seus dois resultados, por exemplo que uma junção não tem caminho até uma fonte depois que um tubo é tornado inativo. Os outros cenários continuam sendo resolvidos. Um cenário que não convergiu mostra seus últimos resultados e uma mensagem.</li><li>O bloco acima da tabela, <strong>Igual em todos os cenários</strong>, informa o método de atrito, as unidades, a precisão e o máximo de tentativas. Uma configuração que difere entre cenários fica fora do bloco.</li><li>Não há limite de aprovação ou reprovação. Leia os números à luz dos critérios de projeto do sistema que está sendo modelado.</li><li>O exemplo dado na entrada <strong>Cenários: gerenciador</strong> compara cenários na Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='O que cada seção contém';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Padrões</strong></td><td>Uma lista de multiplicadores que se repete enquanto uma execução durar, um multiplicador para cada passo de tempo do padrão. Um novo padrão são 24 multiplicadores de 1. Colar uma coluna de planilha preenche a caixa <strong>Multiplicadores</strong>. O padrão de demanda predefinido é marcado (predefinido) e é escolhido em <strong>Configurações</strong>, <strong>Cálculo</strong>, <strong>Hidráulica</strong>.</td></tr><tr><td><strong>Curvas</strong></td><td>Quatro tipos, escolhidos em <strong>Tipo de curva</strong>: <strong>Carga da bomba</strong>, <strong>Eficiência da bomba</strong>, <strong>Volume do tanque</strong> e <strong>Perda de carga da válvula</strong>. Os pontos são digitados em uma grade que aceita uma coluna de planilha colada ou linhas copiadas de um arquivo EPANET. Uma curva de carga da bomba com um ponto, ou com três pontos que começam em vazão nula, é ajustada, e a linha <strong>Equação</strong> mostra o ajuste; um ponto é lido como o ponto de projeto, com carga de vazão nula de 1,33334 vez a sua carga e vazão máxima de 2 vezes a sua vazão, como o EPANET o lê. Qualquer outra curva de carga da bomba, e cada um dos outros tipos, liga seus pontos com retas. Uma bomba ou válvula indica sua curva em <strong>Propriedades</strong>, onde a última opção da lista de curvas, <strong>Editar curvas…</strong>, abre esta seção.</td></tr><tr><td><strong>Tipos de tubulação</strong></td><td>Uma definição de diâmetro, rugosidade e coeficientes de reação a que vários tubos se referem. Uma propriedade pode ser deixada em branco na definição e então digitada para cada tubo. Em <strong>Propriedades</strong>, os valores que um tipo de tubulação define ficam desativados, e <strong>Desanexar do tipo de tubulação</strong> os copia para o tubo e faz o tubo deixar de usar o tipo.</td></tr><tr><td><strong>Conexões</strong></td><td>Listas de conexões com uma quantidade para cada, somadas em um único coeficiente de perda de carga localizada, k, para um tubo ou tipo de tubulação. As conexões oferecidas são as treze da Tabela 3.3 do manual do usuário do EPANET 2.2 e <strong>Outra conexão</strong>. Escolher uma copia seu coeficiente para a linha, onde ele pode ser alterado.</td></tr><tr><td><strong>Controles</strong></td><td>Uma instrução cada, na sintaxe do EPANET, como em <code>LINK id OPEN IF NODE id BELOW value</code>. Sob cada uma, a caixa informa se ela foi entendida.</td></tr><tr><td><strong>Regras</strong></td><td>Várias linhas cada, na sintaxe do EPANET: RULE, IF, AND, OR, THEN, ELSE e PRIORITY. Sob cada uma, a caixa informa se ela foi lida.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Renomear, excluir e o que se refere a um item';
$ec_lang['lpn_guide_lib_refs_def']='<p>Um ID é alterado em sua seção. Um ID em branco, ou um ID já usado na mesma seção, não é aceito. Renomear um item move todas as referências a ele, em Base e em todos os cenários. Para um padrão, as referências são o padrão de demanda de uma junção e o padrão de cada uma de suas categorias de demanda, o padrão de demanda de um Cliente, o padrão de carga de um reservatório, o padrão de velocidade de uma bomba e o padrão de demanda predefinido.</p><p>Um padrão que está em uso pode ser excluído, e cada referência a ele é limpa. Se era o padrão de demanda predefinido, um aviso informa o que as junções sem padrão passam a usar. Uma curva, um tipo de tubulação ou uma lista de conexões que está em uso não é excluído. A mensagem nomeia os elementos que o usam, e cada um deve primeiro receber outra curva, ou ser desanexado do tipo ou da lista.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Bibliotecas e cenários';
$ec_lang['lpn_guide_lib_scn_def']='<p>As <strong>Bibliotecas</strong> são as mesmas em todos os cenários. Um cenário pode apontar um elemento para outra curva, tipo de tubulação, lista de conexões ou padrão, o que é um valor individual desse elemento, mas o conteúdo de um item não é sobrescrito. Uma edição de um padrão, curva, tipo de tubulação ou lista de conexões o altera para todos os cenários, qualquer que seja o cenário aberto. O mesmo vale para um conjunto de controles: um cenário escolhe qual conjunto de controles usa, mas uma edição dos controles e regras dentro de um conjunto altera esse conjunto para todos os cenários que o executam. O padrão de demanda predefinido é uma configuração, e não um item, e um cenário pode ter o seu próprio.</p><p>Um controle ou regra que se refere a um elemento inativo no cenário aberto é ignorado na execução desse cenário, e a caixa <strong>Bibliotecas</strong> o lista. Um que se refere a um elemento que o projeto não tem também é ignorado, com um aviso.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Controles e regras em uma execução';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Um controle é uma única instrução, por exemplo LINK 10 OPEN AT TIME 1. Uma regra é um bloco de linhas que começa com RULE. Qualquer que seja o idioma da página, digite as palavras-chave em inglês e os números nas unidades do projeto. <strong>Adicionar um controle</strong> insere uma instrução montada a partir desta rede, pronta para ser editada.</p><p>Controles e regras alteram um resultado apenas em uma simulação de período estendido, isto é, quando a <strong>Duração total da simulação</strong> é maior que 0. Uma solução em regime permanente não é alterada por nenhum dos dois. Ambos são salvos com o projeto e gravados em um arquivo EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='Importar bibliotecas de outro projeto';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Arquivo</strong>, <strong>Importar…</strong>, <strong>Bibliotecas…</strong> abre outro arquivo de projeto e copia dele bibliotecas inteiras para este projeto. Um item cujo nome já é usado aqui é ignorado e listado, de modo que nada que já esteja aqui é alterado. Um aviso é exibido quando o arquivo e o projeto expressam uma grandeza em unidades diferentes, e os itens são importados como estão escritos. Os <strong>tipos de tubulação</strong> que se referem a uma lista de conexões que este projeto não tem são listados; importe a biblioteca de conexões do mesmo arquivo para resolvê-los.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Abra o exemplo Net1 e escolha <strong>Água</strong>, <strong>Bibliotecas</strong>. <strong>Padrões</strong> contém o padrão 1, Demand Pattern, com 12 multiplicadores espaçados de 2:00, cobrindo 24:00, marcado (predefinido). <strong>Curvas</strong> contém a curva 1, Pump Curve for Pump 9, uma curva de <strong>Carga da bomba</strong> com um ponto, 1500 gpm a 250 ft. <strong>Controles</strong> contém duas instruções: a primeira abre o Trecho 9 quando o Nó 2 cai abaixo de 110, e a segunda o fecha quando o Nó 2 sobe acima de 140. <strong>Regras</strong> contém duas regras que testam a hora do relógio e o nível do Tanque 2.</p><p>Escolha <strong>Água</strong>, <strong>Executar</strong> e depois <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Mudanças de estado</strong>. A Bomba L9 agora está fechada às 10:00, agora aberta às 15:00 e agora fechada às 21:00, e o Tanque N2 agora está esvaziando às 22:00. Em <strong>Controles</strong>, mude 140 para 135 no segundo controle e escolha <strong>Água</strong>, <strong>Executar</strong> de novo. O último fechamento passa para as 20:00, e o Tanque N2 agora está esvaziando às 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Um padrão se repete enquanto uma execução durar, de modo que não precisa cobrir a execução inteira.</li><li>Um arquivo EPANET não tem lugar para um tipo de tubulação nem para uma lista de conexões. O arquivo leva os números que cada tubo lê, e a exportação informa quais tubos foram nivelados.</li><li>A posição e o tamanho da caixa <strong>Bibliotecas</strong> são mantidos neste navegador. Os itens são salvos com o projeto.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Abrir Propriedades';
$ec_lang['lpn_guide_prop_open_def']='<p>No modo <strong>Selecionar</strong>, clique em um nó, trecho, Texto ou Cliente para abrir <strong>Propriedades</strong> ao lado dele, ou onde a caixa foi movida por último. Shift+clique em outro elemento para acrescentá-lo à seleção. Com mais de um elemento selecionado, a caixa lista o que pode ser definido em todos de uma vez (veja Vários elementos selecionados, abaixo). Uma Figura não tem caixa de <strong>Propriedades</strong>, porque seus pontos são editados no mapa.</p><p>O menu de clique com o botão direito de um nó ou trecho tem <strong>Copiar propriedades</strong>, <strong>Colar propriedades na seleção</strong> e <strong>Gráfico de série temporal</strong>. Em uma tela sensível ao toque, pressione e segure o elemento para obter o mesmo menu. O <strong>Gráfico de série temporal</strong> precisa dos resultados de uma simulação de período estendido.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Editar um valor';
$ec_lang['lpn_guide_prop_edit_def']='<p>Um valor entra em vigor quando o campo é confirmado, ao sair dele ou ao pressionar Enter. Ele é lido na unidade indicada no seu rótulo, sem conversão, e o rótulo do mapa, as <strong>Tabelas</strong> e os resultados o acompanham. Os valores calculados são linhas somente leitura, sem caixa para digitar. Em um trecho, eles seguem suas entradas, e em um nó ficam entre elas. São os resultados do último cálculo, no horário mostrado, e com <strong>Recalcular automaticamente</strong> desmarcado são os do último <strong>Executar</strong>.</p><p>Um tubo que usa um tipo de tubulação mostra desativados os valores que o tipo define. Clique em <strong>Desanexar do tipo de tubulação</strong> para copiar esses valores para o tubo e editá-los ali.</p>';
$ec_lang['lpn_guide_prop_id_term']='O ID';
$ec_lang['lpn_guide_prop_id_def']='<p>O ID é editado na barra de título. Ele não pode conter espaço nem aspas, e o ID de um nó não pode ser o de outro nó, nem o de um trecho o de outro trecho. Um nó e um trecho podem ter o mesmo ID. Um ID recusado deixa o antigo no lugar e mostra uma mensagem. Renomear um elemento leva consigo os seus valores individuais de cenário.</p>';
$ec_lang['lpn_guide_prop_scn_term']='Em um cenário';
$ec_lang['lpn_guide_prop_scn_def']='<p>Em um cenário diferente de Base, uma edição de um valor que os cenários podem sobrescrever é guardada como valor individual do cenário aberto, e a linha é marcada à esquerda. A entrada <strong>Cenários: gerenciador</strong> descreve as marcas e lista o que é igual em todos os cenários: o ID, a <strong>Descrição</strong> e a <strong>Etiqueta</strong> são. Um Cliente não tem valores de cenário. Trocar de cenário deixa <strong>Propriedades</strong> aberta no mesmo elemento, mostrando os valores do cenário que agora está aberto.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Vários elementos selecionados';
$ec_lang['lpn_guide_prop_multi_def']='<p>O título diz, por exemplo, 2 selecionados. A caixa tem uma seção para cada tipo de elemento da seleção, encabeçada pelo nome do tipo e pelo número de elementos dele, como em Tubos (2), e cada seção pode ser recolhida. Uma seção lista as propriedades que as <strong>Tabelas</strong> têm como colunas e que podem ser definidas em todos os elementos dela. Os resultados e os valores que um tipo de tubulação define não são listados. Uma linha mostra o valor que os elementos têm em comum, ou Vários onde eles diferem.</p><p>Digitar um valor em uma linha o define em todos os elementos desse tipo na seleção. Uma linha em que nada foi tocado não grava nada. Um aviso informa a contagem, como em Definido Diâmetro (pol.) em 2., e um único <strong>Desfazer</strong> reverte a linha inteira. Em um cenário diferente de Base, os valores são guardados como valores individuais.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Abra o exemplo Net1 e clique no Tubo 10. <strong>Propriedades</strong> lista as entradas e depois os resultados no horário mostrado: <strong>Vazão</strong> 1866,2 gpm, <strong>Velocidade</strong> 2,4 ft/sec e <strong>Perda de carga</strong> 19,12 ft H2O.</p><p>Clique no Tubo 113 e Shift+clique no Tubo 31. O título diz 2 selecionados, a única seção é Tubos (2), e <strong>Diâmetro</strong> mostra Vários, porque o Tubo 31 tem 6 pol. e o Tubo 113 tem 8 pol. Digite 10 em <strong>Diâmetro</strong>. O aviso diz Definido <strong>Diâmetro</strong> (pol.) em 2., os dois tubos têm 10 pol., e um único <strong>Desfazer</strong> os devolve a 6 e 8 pol.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Seções e onde as configurações são salvas';
$ec_lang['lpn_guide_set_where_def']='<p>A lista à esquerda da caixa leva a uma seção ou a um subtítulo. As seções são <strong>Visualização</strong> (<strong>Rótulos de nó</strong>, <strong>Cores dos nós</strong>, <strong>Rótulos de trecho</strong>, <strong>Cores dos trechos</strong>, <strong>Cliente</strong> e <strong>Tudo</strong>), <strong>Mapa</strong>, <strong>Página</strong>, <strong>Elementos</strong> (<strong>Prefixos de ID</strong>, <strong>Valores de criação</strong> e <strong>Propriedades personalizadas</strong>), <strong>Cálculo</strong> (<strong>Solucionador</strong>, <strong>Unidades</strong>, <strong>Tempo</strong>, <strong>Hidráulica</strong>, <strong>Energia</strong> e <strong>Qualidade da água</strong>) e <strong>Créditos</strong>. Cada subtítulo informa, em <strong>Salvo com o projeto</strong> ou <strong>Salvo neste navegador</strong>, onde suas configurações são salvas. Tudo é salvo com o projeto, exceto as configurações em <strong>Página</strong> e uma linha em <strong>Solucionador</strong>, <strong>Mostrar a caixa de progresso da execução</strong>, que é marcada <strong>Salvo neste navegador</strong> na própria linha.</p><p>A aba <strong>Configurações</strong> em <strong>Tabelas</strong> lista as mesmas configurações como linhas, com sua <strong>Categoria</strong> e seu <strong>Valor</strong>, de modo que uma configuração também pode ser encontrada e auditada ali.</p>';
$ec_lang['lpn_guide_set_search_term']='Pesquisar';
$ec_lang['lpn_guide_set_search_def']='<p>Digite uma ou mais palavras em <strong>Pesquisar configurações</strong> para listar apenas as configurações que mencionam todas elas, no nome ou na dica. Uma palavra que corresponde a um título mostra todas as configurações sob esse título. Por exemplo, opacidade lista <strong>Opacidade do símbolo (0 a 1)</strong> e <strong>Opacidade da imagem de fundo (0 a 1)</strong>; opacidade símbolo lista apenas a primeira; e aspersores lista <strong>Expoente do emissor</strong>, cuja dica menciona aspersores e cujo nome não. A pesquisa não altera nenhuma configuração.</p>';
$ec_lang['lpn_guide_set_scn_term']='Configurações em um cenário';
$ec_lang['lpn_guide_set_scn_def']='<p>Em um cenário diferente de Base, um valor digitado para uma configuração que os cenários podem sobrescrever é guardado como valor individual, e a linha é marcada com um ponto cheio. Um triângulo marca uma configuração que cenários abaixo do aberto sobrescrevem. A entrada <strong>Cenários: gerenciador</strong> lista quais configurações podem ser sobrescritas. As unidades são as mesmas em todos os cenários. Restaurar padrões fica esmaecido fora de Base, e Aplicar estes novos valores de elemento a todos os elementos existentes é recusado ali, porque altera o próprio desenho.</p>';
$ec_lang['lpn_guide_set_units_term']='Mudar uma unidade';
$ec_lang['lpn_guide_set_units_def']='<p>Cada grandeza tem sua própria unidade em <strong>Unidades</strong>. Quando os valores do projeto foram digitados nessa unidade, mudá-la faz primeiro uma pergunta. <strong>Converter</strong> reescreve os números por conversão, arredondados para as <strong>Decimais</strong> informadas (em branco significa sem arredondamento), de modo que a rede continua fisicamente a mesma; um único <strong>Desfazer</strong> restaura os números e a unidade. <strong>Manter</strong> deixa cada número como digitado e o lê na nova unidade. <strong>Cancelar</strong> deixa tudo como estava.</p><p>Exemplo na Net1: escolha mm para <strong>Diâmetro</strong> em <strong>Unidades</strong>. Com o campo em branco, <strong>Converter</strong> reescreve 13 valores, e o Tubo 10 passa a ler 457,2 mm. <strong>Manter</strong> deixa os 13 valores como estão, e o Tubo 10 passa a ler 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Novos elementos e aplicação de valores aos existentes';
$ec_lang['lpn_guide_set_assets_def']='<p>Os <strong>Prefixos de ID</strong> e os <strong>Valores de criação</strong> valem para os elementos desenhados daqui em diante. Eles não alteram elementos já desenhados. <strong>Aplicar a todos</strong>, ao lado de um <strong>prefixo de ID</strong>, dá a cada elemento existente desse tipo um ID que começa com o prefixo; cada um mantém seu número, e um ID que não termina em número não é alterado. Aplicar estes novos valores de elemento a todos os elementos existentes substitui essas propriedades em todos os elementos existentes, após uma pergunta, mas apenas para as propriedades cujos rótulos estão aparecendo no mapa. <strong>Desfazer</strong> reverte isso.</p>';
$ec_lang['lpn_guide_set_reset_term']='Restaurar padrões e Apagar tudo nesta página';
$ec_lang['lpn_guide_set_reset_def']='<p>Restaurar padrões pergunta primeiro e depois devolve aos valores originais os <strong>prefixos de ID</strong>, os valores de novos elementos, as configurações do solucionador, a aparência do mapa, a posição da legenda e os rótulos visíveis do projeto aberto. A rede não é alterada, os outros projetos não são afetados, e um único <strong>Desfazer</strong> devolve as configurações.</p><p><strong>Apagar tudo nesta página</strong> pergunta primeiro e depois exclui todos os projetos, todas as imagens de fundo, todas as configurações e as escolhas de unidades salvos neste navegador, e recarrega a página como um novo visitante a veria. Não pode ser desfeito.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Ler uma linha';
$ec_lang['lpn_guide_tb_row_def']='<p>Cada linha é um botão da barra de ferramentas, na ordem da faixa, com uma linha divisória entre os grupos. Uma linha mostra o ícone, o nome e a dica do botão, e depois suas teclas. Quando uma linha de menu faz a mesma coisa, a linha também mostra o caminho do menu depois das palavras Também em. Clicar em uma linha aponta para o botão na barra de ferramentas. Nunca executa o botão. Quando o botão não está na tela, a linha abre a linha de menu que faz a mesma coisa.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Nomes esmaecidos';
$ec_lang['lpn_guide_tb_dim_def']='<p>Um nome esmaecido pertence a um botão que agora não está na tela. Um botão que está na tela não fica esmaecido, quer possa agir naquele momento ou não. <strong>Executar</strong> fica esmaecido enquanto <strong>Recalcular automaticamente</strong> está marcado, porque o botão só aparece quando essa configuração está desmarcada.</p><p>Em um telefone em modo vertical, apenas os cinco controles de execução permanecem na barra de ferramentas. Todos os outros nomes ficam esmaecidos, e clicar em um abre a linha de menu que faz a mesma coisa. O botão <strong>Painel inferior</strong> não tem linha de menu, de modo que sua linha só pode dizer que o controle não está na tela.</p>';
$ec_lang['lpn_guide_tb_two_term']='Botões com um triângulo no canto';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Ver tudo</strong> e <strong>Selecionar uma janela</strong> têm um pequeno triângulo no canto inferior direito. Pressionar o botão uma segunda vez, sem nada pressionado entre as duas, muda-o: <strong>Ver tudo</strong> passa a ser <strong>Janela de zoom</strong>, e <strong>Selecionar uma janela</strong> alterna entre os formatos de janela, laço e polígono. Clicar no canto de <strong>Ver tudo</strong> entra de imediato em <strong>Janela de zoom</strong>, sem ajustar a vista.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Ler a lista de menus';
$ec_lang['lpn_guide_mn_list_def']='<p>A lista é montada a partir dos próprios menus: <strong>Arquivo</strong>, <strong>Editar</strong>, <strong>Mapa</strong>, <strong>Água</strong> e <strong>Ajuda</strong>, cada um sob seu próprio título, com as linhas de um submenu recuadas sob a linha que o abre e uma linha divisória entre os grupos. Ela deixa de fora as linhas que estão ocultas agora, os títulos dentro de um menu e as linhas nomeadas a partir do projeto ou do navegador, como os nomes de cenários. Vai até um submenu de profundidade, e não tem entrada para o menu Idioma. Uma linha desativada agora ainda é listada, sem marca que mostre que está desativada. Clicar em uma linha abre o menu e o submenu com essa linha apontada. Nunca executa a linha.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Menus pelo teclado';
$ec_lang['lpn_guide_mn_kbd_def']='<p>As letras depois de Alt+Shift são teclas em posições fixas, F para <strong>Arquivo</strong>, E para <strong>Editar</strong>, M para <strong>Mapa</strong>, W para <strong>Água</strong>, H para <strong>Ajuda</strong> e L para Idioma, em qualquer layout de teclado e em qualquer idioma. Depois de F10, a letra de um menu sozinha o abre, e Esc na barra de menus devolve o foco ao lugar onde estava.</p><p>As linhas que só um ponteiro pode usar não têm letra, e as teclas de seta as saltam. Entre elas estão <strong>Vértices</strong>, as três seleções de área, as ferramentas de <strong>Inserir</strong>, <strong>Janela de zoom</strong> e <strong>Captura de tela</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Desfazer e Refazer';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z desfaz a última alteração, e Ctrl+Y ou Ctrl+Shift+Z a refaz. Em uma célula de <strong>Tabelas</strong>, as teclas pertencem ao projeto enquanto a célula está apenas selecionada, e ao texto da célula quando a digitação começou. A página guarda os últimos 20 passos, apenas na memória, e trocar de projeto os apaga. Um passo restaura os cenários, o cenário aberto e as unidades junto com o desenho.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete ou Backspace exclui a seleção, exceto durante a digitação em um campo, quando a tecla edita o texto do campo. Sem nada selecionado, Delete mostra uma mensagem de que nada está selecionado, e Backspace não faz nada. Um único <strong>Desfazer</strong> reverte a exclusão de vários elementos. Em um cenário diferente de Base, Delete não remove um elemento que existe em Base; a entrada <strong>Cenários: gerenciador</strong> descreve o que ele faz.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Um Esc que fecha um menu, uma lista suspensa ou uma caixa não faz mais nada. As caixas <strong>Propriedades</strong>, <strong>Configurações</strong> e <strong>Bibliotecas</strong> só se fecham quando o foco está na caixa e o ponteiro está sobre ela. Sem nenhuma delas aberta, Esc devolve a ferramenta ativa para <strong>Selecionar</strong>, e em <strong>Selecionar</strong> limpa a seleção. Um tubo desenhado pela metade precisa de um Esc para ser abandonado e de um segundo para voltar a <strong>Selecionar</strong>. Em um campo, Esc pertence ao campo.</p>';
$ec_lang['lpn_guide_map_letters_term']='Letras, algarismos e teclas de zoom';
$ec_lang['lpn_guide_map_letters_def']='<p>W inicia a <strong>Janela de zoom</strong>, A inicia a seleção de uma área (pressionar A de novo alterna entre janela, laço e polígono) e F desenha uma Figura. A tecla de mais ou de igual aumenta o zoom, e a tecla de menos o diminui, em um passo da roda. Essas teclas e os algarismos de 0 a 9 não fazem nada no mapa quando outra tecla as torna um atalho, como Ctrl+C, não fazem nada durante a digitação em um campo e deixam as letras de um menu aberto para as suas linhas. Um algarismo digitado em uma célula de <strong>Tabelas</strong> selecionada sobrescreve a célula em vez de escolher uma ferramenta.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='As abas';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Para abrir o painel, clique no botão <strong>Painel inferior</strong> ou escolha <strong>Água</strong>, <strong>Tabelas</strong>. Suas abas, da esquerda para a direita, são <strong>Junções</strong>, <strong>Reservatórios</strong>, <strong>Tanques</strong>, <strong>Tubos</strong>, <strong>Bombas</strong>, <strong>Válvulas</strong>, Texto, <strong>Clientes</strong>, <strong>Figuras</strong>, <strong>Configurações</strong>, <strong>Cenários</strong>, <strong>Séries temporais</strong>, <strong>Perfil</strong>, <strong>Frequência</strong> e <strong>Balanço de vazões</strong>. A aba <strong>Cenários</strong> aparece quando o <strong>Modo básico</strong> está desmarcado. A largura, a ordem e a visibilidade das colunas são mantidas neste navegador, não no projeto.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Selecionar, digitar e editar uma célula';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Uma célula está em um de três estados. Enquanto está apenas selecionada, as teclas de seta passam de célula em célula, e Ctrl+Z é o <strong>Desfazer</strong> do projeto. Digitar um caractere sobre uma célula selecionada inicia uma entrada: o texto digitado substitui o valor, e uma tecla de seta o confirma e passa para a célula seguinte. F2 ou um clique duplo abre a célula para edição: o cursor fica no valor, e as teclas de seta movem o cursor. Em uma entrada e em uma edição, Ctrl+Z desfaz a digitação. Esc cancela a entrada ou a edição e deixa a célula selecionada.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Preencher, filtros e cenários';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D preenche para baixo um intervalo selecionado a partir da sua linha superior, e Ctrl+Enter o preenche com o valor da célula ativa. Ambos deixam em paz a coluna de <strong>ID</strong> e as células somente leitura, e um aviso informa quantas células foram preenchidas e quantas não foram alteradas. Ctrl+Shift+L mostra apenas os elementos selecionados no mapa. Com um filtro ligado, Ctrl+A e Ctrl+D agem apenas nas linhas mostradas, e uma linha editada de modo que deixe de corresponder permanece até que o filtro seja aplicado de novo.</p><p>Em um cenário diferente de Base, uma edição de célula, Ctrl+D, Ctrl+Enter e uma colagem são guardados como valores individuais do cenário aberto.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Acoplar e abas';
$ec_lang['lpn_guide_bx_dock_def']='<p>O canto da barra de título de uma caixa tem <strong>Acoplar à esquerda do mapa</strong>, <strong>Acoplar à direita do mapa</strong> e <strong>Flutuar</strong>, e, depois que a caixa está acoplada, <strong>Ocultar automaticamente</strong>. Uma caixa acoplada é uma coluna ao lado do mapa. Com <strong>Ocultar automaticamente</strong>, ela é uma aba em uma faixa estreita na borda do mapa. A aba abre a caixa ao passar o ponteiro, após 150 ms com mouse ou caneta, ou com um clique ou toque. A caixa se recolhe de volta para a aba quando o ponteiro a deixou e o foco não está dentro dela, quando você pressiona em qualquer lugar fora dela ou quando você pressiona Esc. Uma caixa recolhida continua aberta. Uma linha de menu ou botão da barra de ferramentas que a abre a traz para fora da aba.</p><p>Arrastar uma caixa acoplada pela barra de título a faz flutuar e desliga o ocultar automaticamente. As caixas acopladas de um lado compartilham uma só largura, e o mapa mantém pelo menos 320 px. As abas são reordenadas arrastando-as ou pressionando Alt+Seta para cima ou Alt+Seta para baixo em uma aba com foco.</p>';
$ec_lang['lpn_guide_bx_keep_term']='O que uma caixa lembra';
$ec_lang['lpn_guide_bx_keep_def']='<p>Cada caixa guarda neste navegador onde ela flutua, seu tamanho, se está aberta, seu lado de acoplamento, se oculta automaticamente, sua largura acoplada e o lugar da sua aba. <strong>Propriedades</strong>, <strong>Criticidade: análise</strong>, <strong>Escala de demanda</strong> e <strong>Calibração: relatório</strong> guardam apenas o lado de acoplamento, o ocultar automaticamente, o lugar da aba e se estão abertas; o lugar onde flutuam dura um carregamento da página. Um navegador sem layout salvo começa com algumas caixas acopladas como abas, e nada é guardado até que uma caixa seja alterada.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Em um telefone';
$ec_lang['lpn_guide_bx_phone_def']='<p>Com 640 px ou menos, uma caixa acoplada é sempre uma aba de ocultar automaticamente e se abre como um painel sobre o mapa. Nada fica fixado. Uma caixa que não está acoplada ocupa a janela inteira.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='O que se pergunta a cada junção';
$ec_lang['lpn_guide_ff_asks_def']='<p>Cada junção testada recebe dois testes, em uma cópia da rede no passo de tempo na tela e no cenário aberto. O primeiro pergunta quanta vazão a junção consegue fornecer enquanto mantém a pressão residual. Uma vazão é retirada na junção, e cálculos repetidos a vão delimitando, até um teto igual a 10000 gpm. Uma junção que ainda mantém a pressão residual no teto é registrada como fornecendo mais que o teto. O segundo teste, a verificação de projeto, retira a vazão exigida na junção e pergunta se alguma outra junção do seu escopo cai abaixo da <strong>Menor pressão permitida no sistema</strong>, ou se algum tubo do seu escopo passa da <strong>Maior velocidade permitida</strong>. A verificação de projeto não é feita quando seu escopo é <strong>Nenhum</strong>.</p><p>Uma junção com sua própria propriedade <strong>Vazão de incêndio exigida</strong> é testada contra esse valor, e toda outra junção contra o valor da caixa.</p>';
$ec_lang['lpn_guide_ff_result_term']='Ler os resultados';
$ec_lang['lpn_guide_ff_result_def']='<p>O resumo conta as junções que passaram em todas as verificações, as junções que falharam na vazão de incêndio e as junções que afetaram o resto do sistema. A tabela lista, para cada junção testada, a <strong>Pressão estática</strong> antes de qualquer vazão de incêndio ser retirada, a <strong>Vazão exigida</strong>, a <strong>Pressão na vazão exigida</strong>, a <strong>Vazão disponível</strong>, o <strong>Residual mantido</strong>, o <strong>Pior efeito</strong> e o <strong>Limite de projeto</strong> da verificação de projeto, o número de <strong>Cálculos</strong>, que é o número de resoluções da rede inteira, e os <strong>Modos de falha</strong>. Uma célula sem número mostra um traço, nunca um zero. Uma junção que não pôde ser resolvida mostra o motivo no lugar dos números. A tabela imprime no máximo 200 junções e informa quantas não imprimiu.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Anéis, Parar e uma análise de cada vez';
$ec_lang['lpn_guide_ff_marks_def']='<p>Após uma execução, o círculo de cada junção testada é contornado no mapa de acordo com o seu resultado, e os contornos diferem no padrão de traço além da cor. Escolha <strong>Junções selecionadas</strong> para testar apenas as junções selecionadas no mapa; qualquer outra coisa selecionada é contada e não testada. <strong>Parar</strong> encerra uma execução e mantém as junções já concluídas. Apenas uma das análises de vazão de incêndio, criticidade e escala de demanda é executada de cada vez.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Abra o exemplo Net1, escolha <strong>Água</strong>, <strong>Analisar</strong>, <strong>Análise de vazão de incêndio…</strong> e clique em <strong>Executar</strong> com a caixa como ela abre. O passo de tempo é 0:00, e a execução resolve a rede inteira 135 vezes. Oito das nove junções passam em todas as verificações. A Junção N32 falha na vazão de incêndio: sua pressão estática é 111 psi, restam apenas 1,19 psi na vazão exigida de 1000 gpm, e sua vazão disponível é 892 gpm. A Junção N31 consegue fornecer 1339 gpm, e a Junção N12 mais de 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='O que faz cada caso';
$ec_lang['lpn_guide_cr_case_def']='<p>Para cada trecho do escopo, o trecho é tornado inativo em uma cópia da rede, e a cópia é resolvida no passo de tempo na tela, no cenário aberto. Uma execução é uma resolução para cada trecho e mais uma sem nada interrompido. Uma junção que fica sem caminho aberto até um reservatório ou tanque fica isolada: é removida antes da resolução, e sua demanda é contada como <strong>Demanda não atendida</strong>. Um tanque não é uma fonte. Um trecho cuja perda deixa uma junção com demanda sem caminho aberto até um reservatório ou uma junção de suprimento (uma junção com demanda negativa) é classificado como reprovado, quaisquer que sejam as pressões, e essas junções são listadas na coluna de junções isoladas depois das palavras ficou sem abastecimento; uma junção de suprimento que ela própria fica isolada também é listada ali. Ao longo de toda a simulação, um tanque abastece até se esvaziar, o que a coluna de tanque se esvazia informa; por isso uma junção alimentada apenas por um tanque não é listada como sem abastecimento. Das junções que continuam conectadas, <strong>Junções abaixo do mínimo</strong> lista aquelas cuja pressão cai abaixo da <strong>Menor pressão permitida</strong>. Uma junção que já está abaixo dela com nada interrompido não é contada contra nenhum trecho, e o resumo informa quantas são. A <strong>Menor pressão permitida</strong> é a mesma configuração da caixa <strong>Menor pressão permitida no sistema</strong> da <strong>análise de vazão de incêndio</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Pontas secas e a lista';
$ec_lang['lpn_guide_cr_dead_def']='<p>Um trecho de ponta seca é aquele cuja remoção isola junções que só podem ser alcançadas por ele. Tudo o que está além dele é a sua perda, de modo que, com <strong>Ignorar pontas secas</strong> marcado, o trecho não é resolvido, e o resumo informa quantos foram ignorados. A lista mostra, para cada trecho, a <strong>Demanda não atendida</strong>, as <strong>Junções isoladas</strong> e as <strong>Junções abaixo do mínimo</strong>, cada uma com o número e os cinco primeiros IDs, e um clique em um ID leva a ele no mapa. Os trechos que custam algo ao sistema são listados primeiro até que se clique em um título de coluna para ordenar, e o resumo os conta em relação ao número de trechos testados. Escolha <strong>Trechos selecionados</strong> para interromper apenas os trechos selecionados no mapa.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Abra o exemplo Net1, escolha <strong>Água</strong>, <strong>Analisar</strong>, <strong>Análise de criticidade…</strong>, digite 116 em <strong>Menor pressão permitida</strong> e clique em <strong>Executar</strong>. O passo de tempo é 0:00, e a execução resolve a rede inteira 14 vezes. L9 (a bomba) e L10 deixam apenas o tanque para abastecer a rede; por isso cada um é classificado como reprovado e lista as junções como ficou sem abastecimento. Quatro dos 13 trechos levam uma junção abaixo de 116 psi quando estão fora de serviço: L9 (N10, N11 e N21), L10 (N11 e N21), L111 (N21 e N22) e L112 (N21 e N22). Duas junções já estão abaixo de 116 psi com nada interrompido e não são contadas. Como a Net1 é malhada, perder um trecho nunca isola uma junção.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Executar</strong> multiplica as demandas nas junções escolhidas pela <strong>Escala de demanda</strong>, em uma cópia da rede no passo de tempo na tela e no cenário aberto. Faz duas resoluções, uma com as demandas como estão e outra escalada. O resultado lista as <strong>Menores pressões</strong> e as <strong>Maiores velocidades</strong>, cada uma com o valor <strong>Escalado</strong> ao lado do valor <strong>Sem escala</strong>, que é o valor que o mapa mostra. Cada lista tem dez linhas, e a caixa informa quantos trechos não mostra. A <strong>Escala de demanda</strong> é aplicada além do multiplicador de demanda do cenário aberto, e nunca é salva no projeto.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Localizar</strong> procura escalas de demanda de 0 a 20, com aproximação de 0,01, a maior em que toda junção escolhida mantém pelo menos a <strong>Menor pressão permitida</strong>. Informa a escala e a menor pressão nela, e o mesmo para o passo seguinte acima, onde a pressão cai pela primeira vez abaixo do limite. Se as demandas como digitadas já deixam uma junção abaixo do limite, a resposta é marcada com um sinal de aviso. Se toda junção mantém o limite em 20, a resposta diz isso. <strong>Parar</strong> encerra uma busca sem resposta. A <strong>Menor pressão permitida</strong> é a mesma configuração da caixa <strong>Menor pressão permitida no sistema</strong> da <strong>análise de vazão de incêndio</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Junções e o passo de tempo';
$ec_lang['lpn_guide_ds_scope_def']='<p>Com <strong>Junções selecionadas</strong>, apenas as junções selecionadas no mapa são escaladas e verificadas. As outras junções ficam como estão, e as que caem abaixo do limite são listadas sem limitar a resposta. Apenas o passo de tempo na tela é escalado, e os níveis e estados são tirados dele. Para testar o pico, mova o relógio para a demanda de pico antes de executar.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Abra o exemplo Net1 e escolha <strong>Água</strong>, <strong>Analisar</strong>, <strong>Escala de demanda…</strong>. No passo de tempo 0:00, clique em <strong>Localizar</strong> com a caixa como ela abre. Toda junção mantém pelo menos 20 psi até uma escala de demanda de 5,76, onde a menor pressão é 20,11 psi na junção N32. Em 5,77 ela é 19,8 psi, e a busca fez 13 resoluções. Digite 3 em <strong>Escala de demanda</strong> e clique em <strong>Executar</strong>: a Junção N32 cai de 111 psi, sem escala, para 85,99 psi, e o Trecho L112 sobe de 0,535 ft/sec para 3,13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Ler o relatório';
$ec_lang['lpn_guide_en_read_def']='<p>Escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Energia das bombas</strong>. O relatório integra a potência de cada bomba ao longo da última simulação de período estendido, de modo que precisa de uma <strong>Duração total da simulação</strong> maior que 0 e de um cálculo. Para cada bomba, lista a <strong>% da execução</strong>, a Efic., o <strong>kW médio</strong>, o <strong>kW de pico</strong>, os kWh e o <strong>Custo</strong>. O <strong>kW médio</strong> é a média enquanto a bomba estava funcionando, não ao longo dos períodos parada. Abaixo da tabela estão a <strong>Energia usada</strong>, o <strong>Custo da energia</strong>, o <strong>Uso de potência de pico</strong>, o <strong>Custo da demanda de pico</strong> e o <strong>Custo total</strong>. Uma rede sem bombas não tem nada a relatar.</p>';
$ec_lang['lpn_guide_en_set_term']='O que determina os números';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Configurações</strong>, Cálculo, <strong>Energia</strong> contém a <strong>Eficiência da bomba (porcentagem)</strong>, usada para toda bomba sem curva de eficiência, o <strong>Preço da energia</strong> por quilowatt-hora, um <strong>Padrão de preço</strong> que multiplica o preço em cada passo do padrão, a <strong>Tarifa de demanda de pico</strong> por kW e um texto de <strong>Moeda</strong> que é impresso ao lado dos custos e não converte os custos. Uma bomba pode ter em <strong>Propriedades</strong> seu próprio preço, padrão de preço e curva de eficiência. Os preços, o padrão, a tarifa de demanda de pico, a <strong>Eficiência da bomba (porcentagem)</strong> e os valores próprios de uma bomba estão na categoria <strong>Custo de energia</strong>, de modo que um cenário pode sobrescrevê-los. Quando nenhum preço é informado, ou o preço é zero, todo custo é zero e o relatório diz isso. O aplicativo não sugere preço algum.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Abra o exemplo Net1, que tem uma duração total da simulação de 24:00, e execute. Escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Energia das bombas</strong>. A Bomba L9 funciona por 65,71% da execução com uma eficiência de 75%, e usa 96,22 kW em média, 96,71 kW no pico e 1518 kWh. Nenhum preço é informado, de modo que o custo é 0 e o relatório diz isso. Digite 0,12 em <strong>Preço da energia</strong>, em <strong>Configurações</strong>, <strong>Energia</strong>, e execute de novo: o custo de L9 é 182, o <strong>Custo total</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='O que é o gráfico';
$ec_lang['lpn_guide_ct_what_def']='<p>Escolha <strong>Água</strong>, <strong>Gráficos</strong>, <strong>Isolinhas</strong>. A linha marca <strong>Mostrar gráfico</strong> no cenário aberto e abre a caixa; o gráfico é desenhado com o <strong>Preenchimento</strong> e as isolinhas como a caixa os tem definidos, o que para um projeto novo é um preenchimento suave com linhas rotuladas. O gráfico espalha as cores dos nós ao longo dos tubos e até um múltiplo definido do comprimento mediano dos tubos ao lado deles, esmaecendo na parte externa. Sua propriedade é a escolhida em <strong>Colorir nós por</strong>, em <strong>Configurações</strong>, <strong>Visualização</strong>, <strong>Cores dos nós</strong>; com <strong>Sem cor</strong> não há nada a traçar, e a caixa diz isso. Não colore através de bombas, válvulas ou trechos fechados. A linha sob a chave de cores informa quantos nós e tubos o gráfico usa, o alcance ao lado dos tubos e o intervalo das linhas. Com nós de menos, ele diz isso.</p>';
$ec_lang['lpn_guide_ct_box_term']='A caixa';
$ec_lang['lpn_guide_ct_box_def']='<p>A primeira linha da caixa informa Usa as configurações "<strong>Cores dos nós</strong>" do projeto, e <strong>Cores dos nós</strong> é um link que abre <strong>Configurações</strong> em <strong>Visualização</strong>, <strong>Cores dos nós</strong>. O gráfico espalha a propriedade de nó escolhida em <strong>Colorir nós por</strong>, no <strong>Esquema de cores</strong>, ambos ali; a caixa não tem propriedade nem esquema próprios, e uma mudança em <strong>Configurações</strong> aparece no gráfico de imediato. Com <strong>Sem cor</strong> escolhido, uma segunda linha informa que não há nada a traçar, nada é desenhado, e o gráfico volta quando uma propriedade é escolhida de novo. <strong>Mostrar gráfico</strong> desenha ou oculta o gráfico e não altera mais nada: quando está desmarcado, o <strong>Preenchimento</strong>, as <strong>Isolinhas</strong>, os <strong>Rótulos</strong> e as demais configurações mantêm seus valores e não têm efeito, e quando está marcado agem conforme definidos; as cores dos nós permanecem de qualquer modo. A caixa contém o <strong>Preenchimento</strong> (<strong>Nenhum</strong>, <strong>Suave</strong> ou <strong>Faixas</strong>, que pinta cada classe de uma cor chapada), a <strong>Opacidade do preenchimento</strong>, o <strong>Alcance (× comprimento mediano dos tubos)</strong> e as <strong>Isolinhas</strong>, com seu <strong>Intervalo</strong> e seus <strong>Rótulos</strong>. Em um projeto situado na Terra, a caixa também pode tirar o terreno entre os nós do DEM do Mapbox, depois que o visitante concorda em enviar os números dos blocos da área da rede. Essas configurações são salvas com o projeto e podem ser sobrescritas por um cenário. O gráfico altera apenas a exibição, não a rede.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Abra o exemplo Net1, escolha <strong>Configurações</strong>, <strong>Visualização</strong>, <strong>Cores dos nós</strong> e, em <strong>Colorir nós por</strong>, escolha <strong>Pressão</strong>. Depois escolha <strong>Água</strong>, <strong>Gráficos</strong>, <strong>Isolinhas</strong>. O gráfico de isolinhas mostra a pressão, e a linha sob a chave de cores informa 9 nós, 11 tubos, um alcance de 2,5 vezes o comprimento mediano dos tubos ao lado deles e linhas a cada 5 psi. A bomba, o Trecho 9, não é um dos 11 tubos. Os nós mantêm suas cores depois que <strong>Mostrar gráfico</strong> é desmarcado, e o <strong>Preenchimento</strong> e as isolinhas mantêm suas configurações para quando for marcado de novo.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='O que o relatório contém';
$ec_lang['lpn_guide_rr_what_def']='<p>Escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Execução</strong>. O <strong>Execução: relatório</strong> é o relatório impresso de uma execução, no layout e com a redação do relatório do EPANET. A linha fica cinza até que a rede tenha sido executada. Qualquer um dos solucionadores o grava, para um instante único ou para uma simulação de período estendido, e seu cabeçalho informa o solucionador usado. Começa com esse cabeçalho e o nome da rede, depois conta as junções, reservatórios, tanques, tubos, bombas e válvulas, depois informa as opções de análise e depois lista o estado hidráulico da execução com seus avisos. O botão Copiar copia o texto.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Abra o exemplo Net1, que já foi calculado, e escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Execução</strong>. O resumo conta 9 junções, 1 reservatório, 1 tanque, 12 tubos, 1 bomba e 0 válvulas. A fórmula de perda de carga é Hazen-Williams, o passo de tempo hidráulico é 1,00 h e a duração total é 24,00 h.</p>';
$ec_lang['lpn_guide_st_what_term']='O que é listado';
$ec_lang['lpn_guide_st_what_def']='<p>Escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Mudanças de estado</strong>. Cada linha dá o horário de uma mudança e a mudança: uma bomba, válvula ou tubo agora aberto ou agora fechado, ou um tanque agora enchendo, esvaziando, cheio ou vazio. Um passo de tempo que não convergiu totalmente também é listado. A lista está em ordem de tempo e contém apenas mudanças, não todos os passos. Ela é lida da mesma execução de período estendido que o painel <strong>Tabelas</strong> e a caixa <strong>Relatório completo</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Abra o exemplo Net1 e escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Mudanças de estado</strong>. O Tanque N2 agora está enchendo à 1:00, esvaziando às 11:00, enchendo às 16:00 e esvaziando às 22:00. A Bomba L9 agora está fechada às 10:00, agora aberta às 15:00 e agora fechada às 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Completo</strong>. A tabela tem uma linha para cada nó e trecho em cada passo de tempo do relatório, nas unidades do painel <strong>Tabelas</strong>. Suas colunas são <strong>Tipo</strong>, <strong>ID</strong>, <strong>Demanda</strong>, <strong>Carga</strong>, <strong>Pressão</strong>, <strong>Concentração de cloro</strong>, <strong>Vazão</strong>, <strong>Velocidade</strong>, <strong>Perda de carga</strong>, <strong>Carga da bomba</strong> e <strong>Status</strong>, e uma célula fica em branco onde o elemento não tem tal grandeza. A lista <strong>Horário</strong> escolhe o passo mostrado, e <strong>Baixar CSV</strong>, <strong>Copiar HTML</strong> e <strong>Imprimir relatório</strong> levam todos os passos. Sem uma simulação de período estendido, a tabela mostra a solução atual em um único instante.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Abra o exemplo Net1 e escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Completo</strong>. Os 24 elementos são listados em 25 passos de relatório, de 0:00 a 24:00, o que dá 600 linhas. Às 0:00, a Junção 11 tem uma demanda de 150 gpm, uma carga de 985,23 ft H2O e uma pressão de 119,26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='O que o relatório compara';
$ec_lang['lpn_guide_cal_what_def']='<p>Escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Calibração</strong>. A lista <strong>Parâmetro</strong> escolhe o que o arquivo mede: <strong>Demanda</strong>, <strong>Carga</strong>, <strong>Pressão</strong>, <strong>Concentração de cloro</strong>, <strong>Vazão</strong> ou <strong>Velocidade</strong>. Um arquivo é mantido para cada parâmetro, e o botão <strong>Carregar arquivo de calibração…</strong> abre um seletor de arquivos. O relatório tem três páginas. <strong>Estatísticas</strong> dá, para cada local, o número de observações, a média observada, a média calculada, o erro médio e o <strong>erro RMS</strong>, depois uma linha <strong>Rede</strong> para todos os locais juntos e a correlação entre as médias. <strong>Gráfico de correlação</strong> põe cada medição com seu valor observado na horizontal e seu valor calculado na vertical, com uma linha diagonal onde os dois coincidem. <strong>Comparação de médias</strong> desenha as médias observada e calculada como um par de barras para cada local.</p><p>O valor calculado é lido da execução de período estendido, e uma medição entre dois passos de relatório é comparada com o valor interpolado entre eles. Uma medição fora dos horários que a execução relatou é ignorada e contada. Com uma solução de instante único, toda medição é comparada com esse único resultado, qualquer que seja o horário que o arquivo dê. O relatório é preenchido depois que a rede é calculada.</p>';
$ec_lang['lpn_guide_cal_file_term']='O arquivo de calibração';
$ec_lang['lpn_guide_cal_file_def']='<p>Um arquivo de texto com um ID de local, um horário e um valor medido em cada linha. O horário é medido a partir do início da simulação, em horas decimais ou horas:minutos. Um ponto e vírgula inicia um comentário. Uma linha com apenas um horário e um valor pertence ao local da linha acima. Os valores são lidos nas unidades do projeto, e o relatório diz qual é a unidade. Um local que não está na rede é listado e suas medições são contadas como ignoradas, uma linha que não pode ser lida é listada pelo número da linha, e o resto do arquivo é usado. Um arquivo é mantido na memória para o projeto aberto e apenas para este carregamento da página. Não é salvo com o projeto nem neste dispositivo. Quando o gráfico de <strong>Séries temporais</strong> mostra a mesma grandeza, os valores medidos são desenhados nele como anéis.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Abra o exemplo Net1, calcule-o e escolha <strong>Água</strong>, <strong>Relatórios</strong>, <strong>Calibração</strong>. Com <strong>Pressão</strong> escolhida, carregue um arquivo que dê a Junção 11 como 118,5 psi às 0:00 e 121,0 psi às 12:00, a Junção 31 como 110,2 psi às 6:00 e 108,7 psi às 18:00, e a Junção 99 como 50 psi às 0:00, seguido de uma linha que não é dado. O relatório diz que o arquivo tem 5 medições em 3 locais, nomeia a Junção 99 como ausente da rede com 1 medição ignorada e lista a linha ilegível. <strong>Estatísticas</strong> mostra a Junção 11 com 2 observações, uma média observada de 119,75 psi, uma média calculada de 116,53 psi, um erro médio de 3,98 e um <strong>erro RMS</strong> de 5,12. A Junção 31 tem 109,45, 118,71, 9,26 e 9,79. A linha <strong>Rede</strong> tem 4 observações, um erro médio de 6,62 e um <strong>erro RMS</strong> de 7,81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Como usar o manual do usuário';
$ec_lang['lpn_guide_keys_term']='Atalhos de teclado do manual do usuário';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Abrir o manual do usuário no botão da barra de ferramentas ou na linha de menu que está sob o ponteiro ou que tem o foco. Em outro lugar, abri-lo com o campo de pesquisa selecionado. A tecla não o abre enquanto se digita em um campo ou enquanto uma pergunta está aberta.</td></tr><tr><td>F1</td><td>Abrir o manual do usuário na entrada da caixa que tem o foco.</td></tr><tr><td>Ctrl+K</td><td>Abrir o manual do usuário com o campo de pesquisa selecionado e com qualquer texto selecionado, até 80 caracteres, dentro dele. Substitui o Ctrl+K do próprio navegador, exceto enquanto uma pergunta está aberta, quando o manual do usuário não é aberto.</td></tr><tr><td>/</td><td>Selecionar o campo de pesquisa enquanto o manual do usuário tem o foco.</td></tr><tr><td>Esc</td><td>Enquanto o manual do usuário tem o foco, fechá-lo e devolver o foco ao lugar onde estava.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Pesquisar, links e o que é lembrado';
$ec_lang['lpn_guide_use_def']='<p>A pesquisa ignora maiúsculas e acentos e lista as linhas e entradas que contêm o texto digitado. Escolher uma linha mostra onde está esse controle. Nunca executa o controle. Em um telefone, onde a barra de ferramentas fica recolhida, uma linha da barra de ferramentas abre a linha de menu que faz a mesma coisa.</p><p>O endereço da página acompanha a entrada que está sendo lida, como em <code>Looped-Network.php#guide</code>, de modo que pode ser copiado como um link para essa entrada. Fechar o manual do usuário o limpa. O manual do usuário lembra neste navegador se estava aberto, sua posição e tamanho e se a lista de conteúdo está oculta. Em um telefone, a lista de conteúdo começa oculta.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Também em {menu}';
$ec_lang['lpn_guide_how_popup']='Propriedades abre quando você seleciona um elemento ou um item de Texto.';
$ec_lang['lpn_guide_not_shown']='Este controle não está na tela no momento.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Tabelas';
$ec_lang['lpn_hotkeys_map_heading']='Mapa';
$ec_lang['lpn_hotkeys_map_term']='Atalhos de teclado do mapa';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 ou Esc</td><td>Selecionar.</td></tr><tr><td>2</td><td>Adicionar uma junção.</td></tr><tr><td>3</td><td>Adicionar um reservatório.</td></tr><tr><td>4</td><td>Adicionar um tanque.</td></tr><tr><td>5</td><td>Adicionar um tubo.</td></tr><tr><td>6</td><td>Adicionar uma bomba.</td></tr><tr><td>7</td><td>Adicionar uma válvula.</td></tr><tr><td>8</td><td>Adicionar um cliente.</td></tr><tr><td>9</td><td>Adicionar texto.</td></tr><tr><td>Delete</td><td>Excluir a seleção.</td></tr><tr><td>Ctrl+Z</td><td>Desfazer a última alteração.</td></tr><tr><td>+ ou =</td><td>Aumentar o zoom.</td></tr><tr><td>-</td><td>Diminuir o zoom.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Janela de zoom</strong>: arraste um retângulo no mapa para ampliar essa área.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Menus';
$ec_lang['lpn_hotkeys_menu_term']='Atalhos de teclado dos menus';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+letra</td><td>Abre o menu com essa letra; depois pressione a letra de uma linha para escolhê-la. As letras aparecem enquanto você usa o teclado. No Mac, use Ctrl+Option.</td></tr><tr><td>F10</td><td>Ir para a barra de menus.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Captura de tela';
$ec_lang['lpn_hotkeys_snip_term']='Atalhos de teclado da captura de tela';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Recortar, enquanto a <strong>Captura de tela</strong> está aberta.</td></tr><tr><td>E</td><td>Borracha, na visualização de marcação.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Desfazer</strong> e refazer, na visualização de marcação.</td></tr><tr><td>Esc</td><td><strong>Cancelar</strong> um recorte, ou sair da borracha. Na visualização de marcação, fechá-la quando nada está desenhado.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Algo errado aqui?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Oculta';
$ec_lang['lpn_msglog_unhide']='Mostrar';
$ec_lang['lpn_status_hidden_tip']='Mostra novamente no mapa a mensagem oculta.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Relatar um erro nesta página. Abre uma caixa para escolher o problema, adicionar um comentário e informar um endereço de e-mail se uma resposta for desejada. Todos os campos são opcionais, e nada é enviado até você pressionar Enviar.';
$ec_lang['lpn_wrong_thanks']='Obrigado. Seu relatório foi recebido.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Mensagens prontas (opcional). Nada é enviado até você pressionar Enviar.';
$ec_lang['lpn_fb_pick_numbers']='Os números parecem errados';
$ec_lang['lpn_fb_pick_broken']='Algo não funcionou';
$ec_lang['lpn_fb_pick_wording']='O texto ou a tradução está errado';
$ec_lang['lpn_fb_pick_confusing']='Isto está confuso';
$ec_lang['lpn_fb_comment']='Comentários (opcional)';
$ec_lang['lpn_fb_email']='E-mail (opcional, só se quiser uma resposta)';
$ec_lang['lpn_fb_sends']='O que isto envia: o nome desta página, seu idioma, a versão do site, o código da mensagem no mapa, se houver, e o que você escolheu ou digitou. Nunca o seu desenho nem a sua rede. Seu endereço de e-mail é usado apenas para responder a você.';
$ec_lang['lpn_fb_send']='Enviar';
$ec_lang['lpn_fb_sending']='Enviando…';
$ec_lang['lpn_fb_failed']='Isso não chegou até nós. O que você escreveu continua aqui, então você pode tentar de novo.';
$ec_lang['lpn_fb_bad_email']='Esse endereço de e-mail não parece correto. Corrija-o ou deixe-o em branco.';
$ec_lang['lpn_fb_busy']='Chegaram mensagens demais nos últimos minutos. O que você escreveu continua aqui, então você pode tentar mais tarde.';
$ec_lang['lpn_status_example_opened']='{name} aberto como uma cópia. Salve-a com Arquivo, Salvar como.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Esta página não conseguiu determinar o tamanho da área de desenho, então o mapa mostra a última visualização que conseguiu calcular. Redimensionar a janela repete a medição. Se isso persistir, a causa habitual é uma extensão do navegador que bloqueia medições de página.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, cenários e controles, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Quatro cenários sob Base, o dia médio: Dia máximo (multiplicador de demanda 1,5) e Hora de pico (2,25), cada um com um filho de ruptura de adutora. Um exemplo fictício do EPANET com cloro, 1 reservatório, 1 tanque, 1 bomba e dois controles baseados em regras. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, cenários e controles, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Quatro cenários sob Base, o dia médio: Dia máximo (multiplicador de demanda 1,5) e Hora de pico (2,25), cada um com um filho de ruptura de adutora. Um exemplo fictício do EPANET com cloro, 1 reservatório, 1 tanque, 1 bomba e dois controles baseados em regras. Litros por segundo, com metros e milímetros.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='Um exemplo do EPANET em Branford, Connecticut, convertido de galões por minuto, pés e polegadas: 35 junções e 1 tanque, sem reservatório, sem bomba e sem válvulas, com cerca de 2 km por 4 km. O fluoreto, uma substância não reativa, entra em uma fonte. Litros por segundo, com metros e milímetros.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (EUA)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='Um exemplo do EPANET em Branford, Connecticut: 35 junções e 1 tanque, sem reservatório, sem bomba e sem válvulas, com cerca de 1 milha por 2 milhas. O fluoreto, uma substância não reativa, entra em uma fonte. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='Um exemplo do EPANET em Novato, Califórnia, convertido de galões por minuto, pés e polegadas, com o mapa do mundo por trás: 92 junções, 3 tanques e 2 reservatórios, sem válvulas, com cerca de 8 km de lado. Uma simulação de período estendido de 24 horas, com um rastreamento de fonte a partir do Lago. Litros por segundo, com metros e milímetros.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (EUA)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='Um exemplo do EPANET em Novato, Califórnia, com o mapa do mundo por trás: 92 junções, 3 tanques e 2 reservatórios, sem válvulas, com cerca de 5 milhas de lado. Uma simulação de período estendido de 24 horas, com um rastreamento de fonte a partir do Lago. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (EUA)';
$ec_lang['lpn_ex_elm_street_desc']='Imagem de fundo, sem georreferenciamento. 17 junções, 1 reservatório e 1 bomba. Um local comercial resolvido para vazão de incêndio além da demanda máxima diária, em um único instante, desenhado sobre uma planta do local. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_tool_undo']='Desfazer';
$ec_lang['lpn_confirm_example']='Isso adiciona o exemplo à rede que você já tem. Continuar?';
$ec_lang['lpn_field_diameter']='Diâmetro';
$ec_lang['lpn_demand_tip']='Vazões retiradas da rede neste nó. Digite um número negativo para vazão colocada na rede aqui.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Valores ({n}) agora significam {unit}. Nada foi reescrito.';
$ec_lang['lpn_status_converted']='Valores ({n}) foram reescritos em {unit}.';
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
$ec_lang['lpn_units_length']='Comprimento';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Coordenadas do mapa';
$ec_lang['lpn_units_mapcoords_deg']='graus';
$ec_lang['lpn_units_usft']='ft de levantamento dos EUA';
$ec_lang['lpn_units_elevhead']='Elevação e carga';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Gradiente de perda de carga';
$ec_lang['lpn_result_gradient_tip']='Perda de carga dividida pelo comprimento do tubo. Use-a para comparar tubos de comprimentos diferentes com um único limite de projeto.';
$ec_lang['lpn_result_water_age']='Idade da água';
$ec_lang['lpn_result_water_age_tip']='Tempo que a água que chega a este ponto passou no sistema. Onde vazões se encontram, o número é a média das idades que chegam, ponderada pela vazão. Em um tanque é a idade média da água contida, então um tanque que se renova lentamente costuma conter a água mais antiga de uma rede. Não há limite regulatório com que compará-la, então avalie-a em relação às condições do sistema que está sendo modelado.';
$ec_lang['lpn_result_source_share']='Parcela de fonte';
$ec_lang['lpn_result_source_share_tip']='Parcela da água que chega a este ponto que veio do nó de rastreamento. É o que a análise Rastreamento de fonte informa.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Idade média da água';
$ec_lang['lpn_result_avg_source_share']='Parcela média de fonte';
$ec_lang['lpn_result_avg_concentration']='Concentração média';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Fator de atrito';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Taxa de reação';
$ec_lang['lpn_result_status']='Status';
$ec_lang['lpn_result_status_open']='Aberto';
$ec_lang['lpn_result_status_closed']='Fechado';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Energia potencial da água neste nó, escrita como altura de coluna de água. É uma altura absoluta, enquanto a pressão é uma medida manométrica.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Profundidade';
$ec_lang['lpn_result_depth_tip']='Profundidade da água no tanque no instante mostrado, medida a partir do fundo do tanque: a carga menos a elevação do tanque.';
$ec_lang['lpn_result_tank_volume']='Volume disponível';
$ec_lang['lpn_result_tank_volume_tip']='Volume de água acima da menor profundidade de água, de modo que é zero nessa profundidade. O volume do tanque no EPANET também inclui a água abaixo da menor profundidade de água, que ainda conta para a mistura e a idade da água; por isso a elevação do tanque permanece no fundo do tanque.';
$ec_lang['lpn_result_pressure']='Pressão';
$ec_lang['lpn_result_flow']='Vazão';
$ec_lang['lpn_result_velocity']='Velocidade';
$ec_lang['lpn_result_headloss']='Perda de carga';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Redefine apenas as configurações deste projeto. O desenho e os outros projetos não são alterados. Para reutilizar um conjunto de configurações, salve um arquivo de projeto que contenha apenas configurações.';
$ec_lang['lpn_reset_all_tip']='Exclui todos os projetos, todas as imagens de fundo, todas as configurações e suas escolhas de unidades, e então recarrega a página exatamente como um visitante de primeira vez a vê. Esta é a única redefinição que limpa tudo.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Esta calculadora armazena as unidades e os valores de entrada do projeto exatamente como digitados, mas antes ela convertia os números para o SI antes de armazená-los. Este projeto foi salvo antes dessa mudança, então seus números estão armazenados em SI. Converter esses valores uma última vez para as unidades atuais? Para que você possa avaliar, aqui estão alguns diâmetros que seriam convertidos, com seus valores antes e depois:';
$ec_lang['lpn_v2_restore_yes']='Converter';
$ec_lang['lpn_v2_restore_never']='Não. Nunca perguntar novamente.';
$ec_lang['lpn_v2_restore_no']='Fechar para que eu possa verificar as unidades atuais primeiro';
$ec_lang['lpn_storage_too_new']='Este projeto foi salvo por uma versão mais recente da página, portanto não pode ser aberto aqui.';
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
$ec_lang['lpn_tool_file']='Arquivo';
$ec_lang['lpn_menu_edit']='Editar';
$ec_lang['lpn_menu_insert']='Inserir';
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
$ec_lang['lpn_menu_map']='Mapa';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Mostrar mapa de ruas';
$ec_lang['lpn_basemap_satellite_show']='Mostrar imagens de satélite';
$ec_lang['lpn_basemap_topo_show']='Mostrar mapa topográfico';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='georreferenciado';
$ec_lang['lpn_xymap']='local';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Converter como…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Cópia de {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Converter como';
$ec_lang['lpn_convas_coordsys_tip']='O sistema de coordenadas para o qual a cópia é convertida. Quando é diferente do deste projeto, duas etapas de posicionamento acontecem em seguida. Um projeto que já sabe onde está começa com as duas etapas já respondidas, então você pode aceitá-las como estão ou fazer alterações.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Atual: {crs}';
$ec_lang['lpn_convas_epsg']='Sistema de coordenadas EPSG';
$ec_lang['lpn_convas_epsg_tip']='Escolha um sistema de coordenadas no registro EPSG. WGS 84 (EPSG:4326), latitude e longitude, é a escolha sugerida. WGS 84 / Pseudo-Mercator (EPSG:3857), comumente chamado de Web Mercator, dá x e y em metros, e suas distâncias no mapa excedem as distâncias no terreno longe do equador. Os comprimentos dos tubos são calculados como distâncias no terreno em qualquer um dos sistemas.';
$ec_lang['lpn_convas_unnamed']='Georreferência (local) sem nome';
$ec_lang['lpn_convas_unnamed_tip']='Coordenadas locais na unidade de comprimento, com o mapa do mundo anexado.';
$ec_lang['lpn_convas_none_tip']='Coordenadas locais na unidade de comprimento, sem mapa do mundo por enquanto.';
$ec_lang['lpn_convas_units_tip']='As unidades para as quais a cópia é convertida.';
$ec_lang['lpn_convas_round']='Arredondar valores convertidos';
$ec_lang['lpn_convas_round_tip']='Arredonda apenas os números que esta conversão reescreve, para o incremento mais próximo que você escolher. Valores cuja unidade não muda são deixados como estão.';
$ec_lang['lpn_convas_round_none']='Sem arredondamento';
$ec_lang['lpn_convas_round_flow']='Demanda e vazão';
$ec_lang['lpn_convas_label_col']='Sufixo';
$ec_lang['lpn_convas_label_tip']='Texto adicionado depois deste valor nos rótulos do mapa da cópia, como \' mm\' ou \' gpm\'. Preenchido a partir da unidade escolhida acima; apague-o para nenhum sufixo.';
$ec_lang['lpn_convas_oneway']='Converter de volta é uma segunda conversão, não um desfazer. Um número convertido e convertido de volta pode não retornar exatamente como foi digitado.';
$ec_lang['lpn_convas_ok']='Converter';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} é um dos poucos sistemas de coordenadas listados sem informação de projeção utilizável, então não é possível converter para ele nem a partir dele. Nada foi convertido.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='A cópia convertida é {name}. O projeto original não foi alterado.';
$ec_lang['lpn_convas_cancelled']='Nada foi convertido. A cópia foi fechada, e o projeto original não foi alterado.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Copia este projeto para uma nova aba e converte a cópia para o sistema de coordenadas e as unidades que você escolher. Quando o sistema de coordenadas muda, um assistente o guia primeiro ampliando aproximadamente o mapa por trás da sua rede, depois escalando e girando sua rede sobre o mapa com mais precisão. Este projeto é deixado exatamente como está. Para georreferenciar sem converter nada, use Mapa, Mapa do mundo, Anexar.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Este projeto já está georreferenciado, então a rede já está no mapa e nada foi movido. Verifique se está no lugar certo, depois pressione o botão Colocar o modelo aqui e o botão Manter este posicionamento.';
$ec_lang['lpn_georef_intro']='Posicionar o modelo tem duas etapas. A Etapa 1 é aproximada: o modelo fica fixo na tela enquanto você desloca e dá zoom no mapa por trás dele, até que o local esteja sob o modelo, aproximadamente na escala certa. Esta etapa não tem rotação. A Etapa 2 é precisa: arraste, redimensione e gire o próprio modelo. O projeto começa sobre um mapa do mundo inteiro, então encontre o local primeiro e depois pressione o botão Colocar o modelo aqui.';
$ec_lang['lpn_georef_adjust']='O modelo agora está preso ao mapa, então se move com o mapa. Arraste o modelo para movê-lo, arraste um canto para redimensioná-lo ou arraste a alça redonda acima do modelo para girá-lo. Ou informe abaixo a distância no terreno e o ângulo de rotação.';
$ec_lang['lpn_georef_step1']='Etapa 1 de 2 — rápida';
$ec_lang['lpn_georef_step2']='Etapa 2 de 2 — precisa';
$ec_lang['lpn_georef_step1_hint']='O projeto fica fixo na tela. Desloque e dê zoom no mapa por baixo dele até que o mapa mostre aproximadamente o local certo na escala aproximadamente certa, depois pressione o botão Colocar o modelo aqui.';
$ec_lang['lpn_georef_detach']='Pegá-lo de novo';
$ec_lang['lpn_georef_size_prompt']='Qual é, aproximadamente, a largura do projeto, de leste a oeste?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Encadear junções e tubos: indique um ponto no mapa para adicionar uma junção e depois indique cada ponto seguinte para adicionar um tubo e uma junção. Indique um nó existente para continuar a partir dele. Pressione Esc para encerrar a cadeia.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Figura';
$ec_lang['lpn_tool_add_shape_tip']='Desenhar um ponto, uma polilinha ou um polígono no mapa. Uma Figura é uma anotação e não faz parte da rede. Indique cada ponto, depois indique o último ponto de novo, pressione Enter ou clique com o botão direito para concluir. Indique o primeiro ponto de novo para fechar a Figura em um polígono.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Selecionar uma área por janela, laço ou polígono.';
$ec_lang['lpn_area_selected']='{n} selecionados.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Nada encontrado nessa área.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Adicione e remova vértices de tubo. Indique um ponto em um tubo para adicionar um vértice, selecione um vértice para removê-lo e arraste um vértice para movê-lo. Um vértice altera o comprimento automático, mas não adiciona nem altera perdas localizadas (menores).';
$ec_lang['lpn_tool_undo_tip']='Tamanho do histórico de desfazer = 20 ações';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Ajustar a rede inteira à janela do mapa. Para, em vez disso, ampliar um retângulo que você arrastar, pressione W ou selecione o pequeno triângulo no canto do botão Ver tudo da barra de ferramentas. Veja também os controles de zoom do mapa, no canto superior direito.';
$ec_lang['lpn_tool_zoom_selection_tip']='Ajusta o zoom do mapa para que os elementos selecionados preencham a janela do mapa. Selecione um ou mais elementos primeiro.';
$ec_lang['lpn_tool_zoom_window_tip']='Indique dois cantos ou arraste um retângulo. Pressione novamente para Ver tudo.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Localizar e substituir, simples ou complexo';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Legenda da barra de ferramentas';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Visibilidade';
$ec_lang['lpn_color_legend_open_tip']='Pressione para abrir as configurações de coloração e alterar estas cores.';
$ec_lang['lpn_color_node_field']='Colorir nós por';
$ec_lang['lpn_color_link_field']='Colorir trechos por';
$ec_lang['lpn_color_ramp_sequential']='Sequencial';
$ec_lang['lpn_color_ramp_diverging']='Divergente';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Número de faixas';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Alocação de faixas';
$ec_lang['lpn_color_ranges_note']='Os limites abaixo ficam fixos depois de definidos; eles não acompanham os resultados à medida que mudam. Escolher um método de classificação de dados acima define os limites a partir do estado atual do sistema. Se você alterar qualquer valor manualmente, o método acima passa a ser Manual.';
$ec_lang['lpn_color_criterion_note']='Este método toma seus limites de um padrão de projeto; por isso o número de cores é fixo enquanto este método estiver escolhido.';
$ec_lang['lpn_color_break_number']='Um limite precisa ser um número. O mapa não foi alterado.';
$ec_lang['lpn_color_break_order']='Cada limite precisa ser maior que o anterior. O mapa não foi alterado.';
$ec_lang['lpn_color_break_count']='Deve haver um limite a menos que o número de cores. O mapa não foi alterado.';
$ec_lang['lpn_color_ramp_qualitative']='Qualitativa';
$ec_lang['lpn_color_ramp_rainbow']='Arco-íris';
$ec_lang['lpn_color_ramp_rainbow_eg']='igual ao EPANET';
$ec_lang['lpn_color_example_material']='Material';
$ec_lang['lpn_color_ramp_ylgnbu']='Amarelo a azul';
$ec_lang['lpn_color_ramp_rdylbu']='Vermelho a azul, passando por amarelo';
$ec_lang['lpn_georef_drop']='Colocar o modelo aqui';
$ec_lang['lpn_georef_finish']='Manter este posicionamento';
$ec_lang['lpn_georef_scale']='Distância no terreno por unidade de desenho';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Calculada automaticamente. Edite para alterar. Informe 1 para usar as coordenadas do arquivo sem alteração como distância no terreno, por exemplo para um arquivo sem sistema de coordenadas.';
$ec_lang['lpn_georef_rotation']='Girar no sentido anti-horário (graus)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Rotação anti-horária do modelo inteiro, para alinhá-lo ao novo sistema de coordenadas.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Posicionar o modelo neste local do mapa? Os elementos ainda poderão ser arrastados um a um depois. Prosseguir converte todas as coordenadas de uma vez. Para recuperar as coordenadas antigas, feche este projeto sem salvar e abra o projeto original.';
$ec_lang['lpn_georef_done']='Este projeto agora está no novo sistema de coordenadas. Você pode continuar arrastando os elementos que precisarem de ajuste adicional.';
$ec_lang['lpn_georef_backdrop_unrotated']='A imagem de fundo foi movida e redimensionada junto com o modelo, mas não pôde ser girada. Use Mapa, Imagem de fundo, Mover para alinhá-la.';
$ec_lang['lpn_georef_empty']='Esse arquivo não tem uma rede, então não há nada para posicionar.';
$ec_lang['lpn_georef_unavailable']='A ferramenta de posicionamento não carregou. Recarregue a página e tente novamente.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Conclua a conversão com o botão "Manter este posicionamento", ou pressione Cancelar, antes de trocar de projeto. O posicionamento vale apenas para este projeto.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Conclua o posicionamento com o botão "Manter este posicionamento", ou pressione Cancelar, antes de salvar. O projeto ainda está sendo posicionado, então o que está na tela ainda não é o que seria gravado no arquivo.';
$ec_lang['lpn_goto_menu']='Ir para uma latitude e longitude…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Latitude e longitude, nessa ordem';
$ec_lang['lpn_goto_bad']='Isso não é uma latitude e uma longitude. Tente 38 -122, com um espaço entre elas.';
$ec_lang['lpn_georef_goto']='Ir para…';
$ec_lang['lpn_georef_twopt']='Usar dois pontos conhecidos';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Posicione o modelo com exatidão quando a latitude e a longitude verdadeiras de dois pontos do desenho são conhecidas. Indique um deles, informe sua latitude e longitude e faça o mesmo para um segundo ponto. A posição, a escala e a rotação são calculadas a partir desses dois pontos. Pressione novamente para cancelar, ou pressione Esc.';
$ec_lang['lpn_georef_twopt_pick1']='Indique um ponto do seu desenho cuja latitude e longitude você conhece.';
$ec_lang['lpn_georef_twopt_pick2']='Agora indique um segundo ponto conhecido, o mais distante possível do primeiro.';
$ec_lang['lpn_georef_twopt_same']='Este é o ponto que você escolheu primeiro. Escolha um diferente.';
$ec_lang['lpn_georef_twopt_done']='O modelo agora está posicionado nos dois pontos informados. Verifique e depois pressione o botão Manter este posicionamento.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Painel inferior';
$ec_lang['lpn_pane_toggle_tip']='Mostra ou oculta o painel abaixo do mapa. Ele contém uma tabela para cada tipo de elemento e gráficos.';
$ec_lang['lpn_pane_resize']='Arraste para tornar o painel mais alto ou mais baixo';
$ec_lang['lpn_pane_tab_junctions']='Junções';
$ec_lang['lpn_pane_tab_reservoirs']='Reservatórios';
$ec_lang['lpn_pane_tab_tanks']='Tanques';
$ec_lang['lpn_pane_tab_pipes']='Tubos';
$ec_lang['lpn_pane_tab_pumps']='Bombas';
$ec_lang['lpn_pane_tab_valves']='Válvulas';
$ec_lang['lpn_pane_tab_tip']='Edite os elementos como uma tabela semelhante a uma planilha. As colunas de resultados não podem ser editadas. Veja Ajuda, Notas para os atalhos de teclado.';
$ec_lang['lpn_pane_popout']='Abrir em uma caixa';
$ec_lang['lpn_pane_none']='Esta rede ainda não tem nenhum destes.';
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
$ec_lang['lpn_pane_text_attached']='Anexado';
$ec_lang['lpn_pane_not_used']='Não usado';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Filtrado por {q}. Mostrando {n} de {all}.';
$ec_lang['lpn_pane_filter_clear']='Mostrar tudo';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Linhas que não correspondem mais: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Nada nesta tabela corresponde ao filtro.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Somente a seleção. Mostrando {n} de {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Filtrado por {q} e somente a seleção. Mostrando {n} de {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Nenhum dos elementos selecionados está nesta tabela.';
$ec_lang['lpn_pane_sel_only']='Somente a seleção';
$ec_lang['lpn_pane_sel_only_none']='Nenhum elemento está selecionado. Selecione elementos no mapa primeiro.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Mostrar cenários';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Somente valores individuais';
$ec_lang['lpn_pane_scn_cur_only']='Somente o cenário atual';
$ec_lang['lpn_pane_inactive_show']='Incluir elementos inativos';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Mostrando {n} de {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Limpar os valores individuais dos cenários filhos (total: {n})?';
$ec_lang['lpn_ovm_child_tip']='Cenários filhos têm valores individuais para este valor (total: {n}). Clique para limpá-los.';
$ec_lang['lpn_ovm_dot_clear']='Clique para limpá-lo.';
$ec_lang['lpn_ovm_dot_set']='Herdado. Clique para torná-lo um valor individual neste cenário, mantendo o valor mostrado.';
$ec_lang['lpn_pane_clear_override']='Limpar valor individual';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} alt.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Ampliar e selecionar';
$ec_lang['lpn_goto_on_map']='Mostrar no mapa';
$ec_lang['lpn_pane_select_on_map']='Selecionar no mapa';
$ec_lang['lpn_pane_unselect_on_map']='Remover seleção no mapa';
$ec_lang['lpn_pane_print']='Imprimir tabela';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Copiar com os títulos das colunas';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Exportar para {format}';
$ec_lang['lpn_export_table_current']='Atual';
$ec_lang['lpn_export_table_all']='Todas';
$ec_lang['lpn_export_table_go']='Exportar';
$ec_lang['lpn_export_table_scn_note']='Os resultados são exportados somente para o cenário calculado por último.';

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
$ec_lang['lpn_menu_project']='Água';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Tudo o que é específico da modelagem de redes de água (exceto os controles de reprodução da animação)';
$ec_lang['lpn_tables_menu']='Tabelas';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Mudar o tipo';
$ec_lang['lpn_morph_tip']='Muda os nós selecionados para junções, reservatórios ou tanques, ou os trechos selecionados para tubos, bombas ou válvulas. Cada um mantém seu ID, seu lugar, suas conexões e todo valor que o novo tipo também tem. Em Base, o próprio elemento é alterado, e você é avisado antes se algum valor for perdido. Em qualquer outro cenário, o novo tipo é um valor individual somente nesse cenário, e os valores que só o novo tipo tem partem de Configurações > Elementos > Valores de criação.';
$ec_lang['lpn_morph_ok']='Mudar';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Um nó só pode mudar para outro tipo de nó, e um trecho só para outro tipo de trecho. Não alterados: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='O tipo deste elemento neste cenário, definido por Mudar o tipo. Limpe o valor individual para usar o tipo do cenário pai.';
$ec_lang['lpn_change_type_lost']='Estes valores serão perdidos:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Cada linha: ID: a propriedade e o valor que seriam perdidos';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, no cenário {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, na alternativa {alternative}';
$ec_lang['lpn_change_type_more']='E mais {n}.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Estes mantêm a superfície da água onde estava. A carga de um reservatório é a elevação do tanque mais a sua profundidade de água, e a profundidade de água de um tanque é a carga do reservatório menos a sua elevação:';
$ec_lang['lpn_change_type_meaning']='Estes controles e regras testam um nó que está sendo mudado e vão lê-lo de outra forma: uma junção é testada pela sua pressão, e um tanque ou reservatório pelo seu nível de água.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Estes valores são novos, definidos como em um elemento recém-desenhado:';
$ec_lang['lpn_change_type_no_curve']='{id}: Sem curva de carga da bomba; por isso a bomba não acrescenta carga até que uma seja escolhida, e uma exportação .inp a grava como um tubo';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, no cenário {scenario}, passa a ser {new}';
$ec_lang['lpn_change_type_customers']='Somente um tubo atende clientes, então estes clientes são conectados ao nó mostrado entre parênteses, onde a demanda deles já está aplicada. Eles ficam onde foram desenhados, e a demanda deles não muda:';
$ec_lang['lpn_change_type_setting']='Estes controles e regras dão ou testam a configuração de um trecho que está sendo mudado. Uma configuração é uma grandeza diferente em um tubo, em uma bomba e em uma válvula, então eles vão lê-la de outra forma:';
$ec_lang['lpn_change_type_rules']='Estas linhas de regra nomeiam um trecho pelo seu tipo e passarão a nomear o novo tipo:';
$ec_lang['lpn_tables_menu_tip']='Veja e edite elementos em tabelas no painel inferior.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Executa a simulação. Desnecessário quando "Recalcular automaticamente" está marcado em Configurações, Cálculo, Solucionador. Quando está desmarcado, aparece um botão Executar na barra de ferramentas.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Recalcular automaticamente';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Desative se o recálculo estiver lento demais. Enquanto esta opção está ativada, o botão Calcular fica oculto.';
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
$ec_lang['lpn_time_run_slow']='Esta rede levou {secs} s para calcular, e "Recalcular automaticamente" está marcado, de modo que ela é recalculada depois de cada mudança. Para interromper isso e mostrar o botão Calcular, desmarque "Recalcular automaticamente" em Configurações, Cálculo, Solucionador.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Ajuda';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Galeria de capturas de tela';
$ec_lang['lpn_help_walkthroughs']='Tutoriais';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Excluir rede';
$ec_lang['lpn_confirm_delete_network']='Excluir todos os nós, tubos e textos deste projeto? A imagem de fundo, o nome do projeto e suas configurações são mantidos.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Localizar e substituir';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Copiar propriedades';
$ec_lang['lpn_copy_props_done']='Propriedades de {id} copiadas.';
$ec_lang['lpn_copy_props_no_overrides']='Nenhum valor individual para copiar.';
$ec_lang['lpn_copy_props_done_ov']='Valores individuais de {id} neste cenário copiados.';
$ec_lang['lpn_paste_alt_created']='Criada a alternativa {name} da categoria {category} para este cenário.';
$ec_lang['lpn_paste_props_menu']='Colar propriedades na seleção';
$ec_lang['lpn_paste_props_off_none']='Nada foi copiado. Clique com o botão direito, ou pressione e segure, um elemento e escolha Copiar propriedades.';
$ec_lang['lpn_paste_props_off_select']='Selecione os elementos de destino e depois escolha Colar propriedades na seleção.';
$ec_lang['lpn_paste_props_off_kind']='Nenhum elemento selecionado pode receber as propriedades copiadas.';
$ec_lang['lpn_tsb_menu']='Gráfico de série temporal';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Editar texto';
$ec_lang['lpn_ctx_reset_position']='Redefinir posição';
$ec_lang['lpn_ctx_reset_position_off_tip']='Só é possível redefinir um rótulo ou um Texto anexado que tenha sido arrastado para longe da sua própria posição.';
$ec_lang['lpn_tsb_off_tip']='Precisa de resultados de período estendido. Defina uma Duração total da simulação em Configurações, Cálculo, Tempo e execute.';
$ec_lang['lpn_tsb_close']='Fechar gráfico';
$ec_lang['lpn_tsb_resize']='Arraste para redimensionar';
$ec_lang['lpn_tsb_quantity']='Grandeza a traçar';
$ec_lang['lpn_tsb_max']='Feche um gráfico antes de abrir outro. Até {n} ficam abertos.';
$ec_lang['lpn_paste_done_one']='Propriedades de {id} coladas em {to}. Valores alterados: {n}.';
$ec_lang['lpn_paste_done_many']='Propriedades de {id} coladas em {m} elementos. Valores alterados: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Não coladas: {n} (a demanda é uma lista de categorias).';
$ec_lang['lpn_paste_skip_valve']='Não coladas: {n} (os tipos de válvula são diferentes).';
$ec_lang['lpn_find_title']='Localizar e substituir';
$ec_lang['lpn_find_scope']='O que pesquisar';
$ec_lang['lpn_find_scope_all']='Tudo';
$ec_lang['lpn_find_scope_source']='Fonte';
$ec_lang['lpn_find_source_no_chemical']='Nenhum produto químico está sendo rastreado, então nenhum nó tem uma fonte.';
$ec_lang['lpn_find_property']='Propriedade';
$ec_lang['lpn_find_condition']='Condição';
$ec_lang['lpn_find_value']='Valor';
$ec_lang['lpn_find_btn']='Localizar';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Filtrar na tabela atual';
$ec_lang['lpn_find_filter_tip']='Mostra apenas as linhas que correspondem a "O que pesquisar" acima, em cada tabela pesquisada.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} de {all}';
$ec_lang['lpn_find_filter_summary']='Filtrado por {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Esta consulta não se aplica a nenhuma tabela.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='contém';
$ec_lang['lpn_find_op_equals']='igual a';
$ec_lang['lpn_find_op_gt']='maior que';
$ec_lang['lpn_find_op_lt']='menor que';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='vazio';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} encontrados. Selecione um para ir até ele.';
$ec_lang['lpn_find_shift_hint']='Shift+clique para alternar: adiciona se não estiver no conjunto de seleção, ou remove se já estiver no conjunto de seleção.';
$ec_lang['lpn_find_none']='Nada correspondeu.';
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
$ec_lang['lpn_find_op_top']='{n} maiores';
$ec_lang['lpn_find_op_bottom']='{n} menores';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Digite o que procurar.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Conectividade';
$ec_lang['lpn_find_prop_demand_desc']='Descrição da categoria de demanda';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='sem trechos no nó';
$ec_lang['lpn_find_op_conn_noopen']='sem trechos abertos no nó';
$ec_lang['lpn_find_op_conn_nolinksource']='sem caminho de trechos até uma fonte';
$ec_lang['lpn_find_op_conn_noopensource']='sem caminho aberto até uma fonte';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Todos os nós estão conectados.';
$ec_lang['lpn_find_conn_no_fixed']='Esta rede não tem reservatório nem tanque, então não há fonte a alcançar. Só é possível buscar por sem trechos no nó e sem trechos abertos no nó.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='A busca indicada, escrita como consulta de texto. Alterar a consulta atualiza os controles acima.';
$ec_lang['lpn_find_query_label']='Consulta';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Combine condições com E, OU e ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='E';
$ec_lang['lpn_find_q_or']='OU';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Os controles não conseguem expressar a consulta abaixo, então estão ocultos.';
$ec_lang['lpn_find_q_restore']='Usar os controles';
$ec_lang['lpn_replace_q_bad']='Esta consulta não pôde ser entendida, então nada será alterado. Corrija-a acima primeiro.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(no caractere {n})';
$ec_lang['lpn_find_q_err_empty']='A consulta está vazia, então nada será buscado.';
$ec_lang['lpn_find_q_err_scope']='Não há nada chamado {w} para buscar. Tente um destes: {list}';
$ec_lang['lpn_find_q_err_dot']='Coloque um ponto entre o que buscar e sua propriedade, como Junção.ID';
$ec_lang['lpn_find_q_err_prop']='Não é uma propriedade de {scope}: {w}. Tente uma destas: {list}';
$ec_lang['lpn_find_q_err_op']='Não é uma condição para {prop}: {w}. Tente uma destas: {list}';
$ec_lang['lpn_find_q_err_value']='Esta condição precisa de um valor depois dela: {op}';
$ec_lang['lpn_find_q_err_quote']='Coloque aspas em torno de um valor de texto: {w} não é um número.';
$ec_lang['lpn_find_q_err_quote_end']='Este texto entre aspas não tem aspas de fechamento.';
$ec_lang['lpn_find_q_err_close']='Este parêntese ( foi aberto e nunca fechado.';
$ec_lang['lpn_find_q_err_open']='Este parêntese ) não fecha nada.';
$ec_lang['lpn_find_q_err_end']='Nada era esperado depois disto. Junte duas buscas com {and} ou {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Alterar o que foi encontrado';
$ec_lang['lpn_replace_prop']='Propriedade a alterar';
$ec_lang['lpn_replace_value']='Novo valor';
$ec_lang['lpn_replace_source']='Nova fonte do valor';
$ec_lang['lpn_replace_asked']='Elevações solicitadas para nós ({n}). Os resultados aparecem quando forem recebidos.';
$ec_lang['lpn_replace_btn']='Substituir';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Alterar elementos ({n})?';
$ec_lang['lpn_replace_apply']='Alterar';
$ec_lang['lpn_replace_done']='Elementos alterados: {n}. Isto pode ser desfeito em uma etapa.';
$ec_lang['lpn_replace_none']='Nada mudaria.';
$ec_lang['lpn_replace_no_value']='Informe o novo valor.';
$ec_lang['lpn_replace_scope']='Escolha acima um tipo de elemento. Substituir altera valores somente nesse tipo.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Perfil';
$ec_lang['lpn_graphs_menu']='Gráficos';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Perfil ao longo de um caminho';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Selecione o nó onde o caminho começa.';
$ec_lang['lpn_profile_draw_more']='Mova o cursor sobre o mapa para ver o caminho. Selecione um nó para adicioná-lo. Clique duas vezes para terminar. Esc cancela.';
$ec_lang['lpn_profile_draw_blocked']='Não há rota de {a} até {b}. Selecione outro nó inicial ou final.';
$ec_lang['lpn_profile_tap_start']='Selecione o nó onde o caminho começa.';
$ec_lang['lpn_profile_tap_more']='Selecione um nó para ver o caminho. Pressione e segure para adicioná-lo. Toque duas vezes para terminar. Pressione Perfil novamente para cancelar.';
$ec_lang['lpn_profile_say_idle']='Pressione Perfil novamente para selecionar um novo caminho no mapa.';
$ec_lang['lpn_profile_none']='Ainda não há caminho. Pressione Perfil novamente para selecionar um no mapa.';
$ec_lang['lpn_profile_choose']='Selecione um nó inicial e um nó final.';
$ec_lang['lpn_profile_no_path']='Esses dois nós não estão conectados por nenhuma rota.';
$ec_lang['lpn_profile_no_solve']='Ainda não há resultados, então apenas a linha do terreno é desenhada.';
$ec_lang['lpn_profile_summary']='Nós: {n}, comprimento: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Distância ao longo da rota ({u})';
$ec_lang['lpn_profile_axis_elev']='Elevação e carga ({u})';
$ec_lang['lpn_profile_ground']='Superfície do terreno';
$ec_lang['lpn_profile_hgl']='Linha piezométrica';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Editar';
$ec_lang['lpn_profile_edit_tip']='Altere uma extremidade do caminho, ou remova um nó dele, sem desenhar todo o caminho de novo.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Arraste qualquer ponto do caminho para movê-lo. Selecione um ponto que você adicionou para retirá-lo.';
$ec_lang['lpn_profile_edit_tap']='Arraste qualquer ponto do caminho para movê-lo. Selecione um ponto que você adicionou para retirá-lo.';
$ec_lang['lpn_profile_edit_nowhere']='Um ponto do caminho precisa ser um nó. O caminho não foi alterado.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Caminhos salvos';
$ec_lang['lpn_profile_new']='Novo caminho salvo…';
$ec_lang['lpn_profile_new_name']='Caminho {n}';
$ec_lang['lpn_profile_rename']='Renomear caminho…';
$ec_lang['lpn_profile_delete']='Excluir caminho';
$ec_lang['lpn_profile_open']='Abrir arquivo de perfil do EPANET…';
$ec_lang['lpn_profile_file_done']='Perfil lido do arquivo: {used} de {total} nós encontrados nesta rede.';
$ec_lang['lpn_profile_file_missing']='Nomeados no arquivo, mas ausentes desta rede: {ids}.';
$ec_lang['lpn_profile_file_short']='O arquivo nomeia menos de dois nós desta rede, então não há perfil para desenhar.';
$ec_lang['lpn_profile_prompt_name']='Nome para este caminho';
$ec_lang['lpn_profile_delete_confirm']='Excluir o caminho salvo {name}? O desenho em si não é alterado.';
$ec_lang['lpn_profile_none_saved']='Nenhum caminho salvo ainda';
$ec_lang['lpn_profile_missing']='O caminho salvo {name} usa nós que não estão neste projeto: {ids}';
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
$ec_lang['lpn_ts_menu']='Séries temporais';
$ec_lang['lpn_ts_tip']='Mostra em gráfico os resultados de um ou mais elementos ao longo de uma simulação de período estendido.';
$ec_lang['lpn_ts_title']='Valores ao longo do tempo';
$ec_lang['lpn_ts_group_nodes']='Nós';
$ec_lang['lpn_ts_group_links']='Trechos';
$ec_lang['lpn_pgraph_none']='Este elemento não tem resultados na execução atual.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Parcela de fonte de {node}';
$ec_lang['lpn_result_pump_head_tip']='A carga que a bomba acrescenta da sucção à descarga, mostrada como um número positivo. O solucionador e os arquivos do EPANET a registram como uma perda de carga negativa.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Carga da bomba';
$ec_lang['lpn_ts_add']='Adicionar selecionados';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Nada encontrado para adicionar.';
$ec_lang['lpn_ts_clear']='Remover todos';
$ec_lang['lpn_ts_chip_tip']='Tirar {id} do gráfico';
$ec_lang['lpn_ts_none']='Nada para mostrar em gráfico ainda. Selecione elementos no mapa e clique em Adicionar selecionados.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Ainda não há resultados de período estendido. Pressione Calcular para executar a simulação.';
$ec_lang['lpn_ts_summary']='Elementos: {n}, horários de relatório: {steps}';
$ec_lang['lpn_ts_axis_time']='Tempo decorrido';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Frequência';
$ec_lang['lpn_freq_tip']='Distribuição de frequência de uma propriedade';
$ec_lang['lpn_freq_title']='Distribuição de valores';
$ec_lang['lpn_freq_none']='Ainda não há resultados para este valor, portanto não há nada para traçar.';
$ec_lang['lpn_freq_summary']='Traçados: {n} de {total}';
$ec_lang['lpn_freq_summary_time']='Traçados: {n} de {total}, em {time}';
$ec_lang['lpn_freq_axis_percent']='Porcentagem menor que';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Isolinhas';
$ec_lang['lpn_contour_tip']='Mostra um mapa de isolinhas: as cores dos nós se espalham ao longo e ao lado dos tubos, com isolinhas rotuladas. Abre uma caixa para ajustá-lo ou desativá-lo.';
$ec_lang['lpn_contour_plot']='Isolinhas: mapa';
$ec_lang['lpn_contour_show']='Mostrar gráfico';
$ec_lang['lpn_contour_fill']='Preenchimento';
$ec_lang['lpn_contour_fill_tip']='Suave mistura as cores de uma classe para a seguinte. Faixas pinta cada classe da legenda de cores com uma cor uniforme.';
$ec_lang['lpn_contour_fill_smooth']='Suave';
$ec_lang['lpn_contour_fill_bands']='Faixas';
$ec_lang['lpn_contour_opacity']='Opacidade do preenchimento';
$ec_lang['lpn_contour_lines']='Isolinhas';
$ec_lang['lpn_contour_interval']='Intervalo';
$ec_lang['lpn_contour_buffer']='Alcance (× comprimento mediano dos tubos)';
$ec_lang['lpn_contour_buffer_unit']='× comprimento mediano dos tubos';
$ec_lang['lpn_contour_buffer_tip']='Até onde a cor alcança a partir de cada tubo, como múltiplo do comprimento mediano dos tubos. Ela se esmaece na parte externa.';
$ec_lang['lpn_contour_few']='Nós insuficientes para traçar isolinhas.';
$ec_lang['lpn_contour_support']='Mapa de isolinhas: {n} nós, interpolados ao longo de {p} tubos e até {k} vezes o comprimento mediano dos tubos ao lado deles. Sem cor através de bombas, válvulas ou trechos fechados.';
$ec_lang['lpn_contour_support_lines']='Isolinhas a cada {i} {u}.';
$ec_lang['lpn_contour_too_many']='Isolinhas demais neste intervalo; aumente-o para desenhá-las.';
$ec_lang['lpn_contour_dem']='Terreno entre os nós a partir do DEM do Mapbox';
$ec_lang['lpn_contour_dem_tip']='Entre os nós, a pressão passa a ser a carga interpolada menos a elevação do terreno do DEM do Mapbox, e por isso pode cair abaixo da menor pressão dos nós em um morro onde a rede não tem nenhum nó. Trate o terreno como um mapa de curvas de nível, não como um levantamento topográfico.';
$ec_lang['lpn_contour_support_dem']='Entre os nós, a pressão é a carga interpolada menos a elevação do terreno do DEM do Mapbox, amostrada aproximadamente a cada {m} m.';
$ec_lang['lpn_contour_dem_failed']='Não foi possível ler o terreno do DEM do Mapbox, então a pressão é interpolada somente entre os nós.';
$ec_lang['lpn_contour_consent_1']='Desenhar a pressão sobre o terreno envia a área coberta pela sua rede, como números de blocos de mapa do Mapbox, para api.mapbox.com, para ler a elevação do terreno ali.';
$ec_lang['lpn_contour_consent_2']='Esta é uma questão diferente das imagens do mapa atrás do seu projeto. As imagens dizem apenas para onde você está olhando. Estes blocos dizem onde está a sua rede. O Mapbox receberá esses números de blocos e o seu endereço IP. Não enviamos mais nada: nenhum nome, nenhum tubo, nenhum projeto. Não guardamos nenhum registro disso, e nada é armazenado neste dispositivo além da sua resposta a esta pergunta.';
$ec_lang['lpn_contour_consent_3']='Podemos enviar ao Mapbox os números de blocos da área da sua rede?';
$ec_lang['lpn_contour_consent_4']='Se você disser não, tudo o mais nesta página continua funcionando exatamente como agora, e o mapa de isolinhas é desenhado somente entre os nós. Lembramos de um sim para não precisar perguntar de novo. Um não não é armazenado de forma alguma.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Balanço de vazões';
$ec_lang['lpn_sysflow_tip']='Traça a vazão total produzida e a vazão total consumida ao longo do tempo, na simulação de período estendido. Os tanques não entram em nenhum dos totais; onde as duas linhas se separam, os tanques estão enchendo ou esvaziando.';
$ec_lang['lpn_sysflow_title']='Balanço de vazões';
$ec_lang['lpn_sysflow_produced']='Produzida';
$ec_lang['lpn_sysflow_produced_tip']='Vazão total que entra na rede vinda de reservatórios e de demandas negativas.';
$ec_lang['lpn_sysflow_consumed']='Consumida';
$ec_lang['lpn_sysflow_consumed_tip']='Soma de toda demanda positiva: a água retirada da rede nas junções e qualquer vazão que entre em um reservatório.';
$ec_lang['lpn_view_units']='Unidades';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Salvar tudo';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Projeto{n}';
$ec_lang['lpn_project_copy_suffix']='(cópia)';
$ec_lang['lpn_project_rename']='Renomear';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Novo projeto…';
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
$ec_lang['lpn_new_coordsys']='Sistema de coordenadas';
$ec_lang['lpn_new_coordsys_tip']='Escolha o sistema de coordenadas da sua rede. A única forma de mudar esta escolha é com "Arquivo, Converter como…" para um novo projeto, e essa conversão é aproximada.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Local, esquemático ou personalizado';
$ec_lang['lpn_new_coordsys_local_tip']='Não georreferenciado. Anexe sua própria imagem de fundo ou nenhuma.';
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
$ec_lang['lpn_crs_view']='Filtrar pela visualização do mapa';
$ec_lang['lpn_crs_view_tip']='Oferece apenas os sistemas de coordenadas que cobrem o lugar para onde o mapa está olhando. Desmarque para ler a lista inteira.';
$ec_lang['lpn_crs_place']='Busca por nome de lugar';
$ec_lang['lpn_crs_place_tip']='As buscas são enviadas ao serviço de nomes de lugares do OpenStreetMap, e a permissão é solicitada na primeira vez. Um novo projeto geográfico também começa no lugar encontrado aqui.';
$ec_lang['lpn_crs_search']='Buscar';
$ec_lang['lpn_crs_name']='Filtro de nome do sistema de coordenadas';
$ec_lang['lpn_crs_name_tip']='Texto que filtra a lista: só são mostrados os sistemas de coordenadas cujo nome ou código EPSG o contém.';
$ec_lang['lpn_crs_list_tip']='Os sistemas de coordenadas que passam pelos filtros acima. Escolha um e pressione OK.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Nenhum lugar foi buscado ainda, então a lista inteira é oferecida. Busque um lugar acima ou aplique zoom no mapa para restringir.';
$ec_lang['lpn_crs_count']='{n} de {total} sistemas de coordenadas listados.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} de {total} sistemas de coordenadas cobrem esta rede.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(sem mapa)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(sugerido)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} é um dos poucos sistemas de coordenadas listados sem informação de projeção utilizável. Isso significa que o mapa do mundo, a busca por nome de lugar e as elevações do DEM não funcionam. Suas coordenadas não são afetadas.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='sem nome';
$ec_lang['lpn_crs_none']='Não georreferenciado';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='As unidades e outras configurações são armazenadas com cada projeto, então esta escolha vale apenas para este projeto e não é salva como configuração do navegador. Para reutilizar preferências, salve um projeto vazio como modelo e inicie cada novo projeto a partir dele.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Petaluma, Califórnia';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Criar';
$ec_lang['lpn_file_open']='Abrir…';
$ec_lang['lpn_file_save']='Salvar';
$ec_lang['lpn_file_saveas']='Salvar como…';
$ec_lang['lpn_file_revert']='Reverter';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Arquivos recentes';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='A permissão para abrir esse arquivo não foi concedida, então ele não foi aberto.';
$ec_lang['lpn_recent_gone']='Não foi possível abrir {file}. Ele pode ter sido movido, renomeado ou excluído, então foi removido da lista de recentes.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Novo projeto';
$ec_lang['lpn_tab_all']='Todos os projetos';
$ec_lang['lpn_tab_menu']='Menu do projeto';
$ec_lang['lpn_tab_duplicate']='Duplicar';
$ec_lang['lpn_tab_move_left']='Mover para a esquerda';
$ec_lang['lpn_tab_move_right']='Mover para a direita';
$ec_lang['lpn_tab_unsaved']='Não salvo em um arquivo';
$ec_lang['lpn_import_bad_file']='Esse arquivo não pôde ser lido como um projeto salvo a partir desta página.';
$ec_lang['lpn_import_no_room']='Não há espaço suficiente no armazenamento do navegador para adicionar este projeto. Exclua um projeto de que não precisa mais e tente novamente.';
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
$ec_lang['lpn_file_import_menu']='Importar…';
$ec_lang['lpn_file_import_inp']='Arquivo EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Cria um novo projeto a partir de um arquivo EPANET ou, quando há um projeto aberto, o atualiza a partir do arquivo. O arquivo pode ser o formato de exportação .inp (preferível) ou o formato nativo .net (último recurso). Para abrir também um modelo EPANET-MSX, escolha seu arquivo .msx ao mesmo tempo.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Exportar…';
$ec_lang['lpn_file_export_item_inp']='Arquivo EPANET…';
$ec_lang['lpn_file_export_item_geojson']='Arquivo GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='Arquivo ODS…';
$ec_lang['lpn_file_export_item_xlsx']='Arquivo XLSX…';
$ec_lang['lpn_file_export_item_csv']='Arquivo CSV…';
$ec_lang['lpn_file_export_tables_tip']='Baixa as tabelas como o painel Tabelas as mostra, em uma única pasta de trabalho com uma planilha para cada tabela (e para cada cenário escolhido), além de uma planilha para cada biblioteca que tenha itens: padrões, curvas, tipos de tubulação, conexões, controles e regras. Os resultados são incluídos somente para o cenário calculado por último.';
$ec_lang['lpn_file_export_csv_tip']='Baixa uma tabela como o painel Tabelas a mostra. Uma tabela vem como um único arquivo CSV, sem bibliotecas. Várias tabelas ou cenários vêm como um arquivo zip de arquivos CSV, com um arquivo para cada biblioteca que tenha itens. Os resultados são incluídos somente para o cenário calculado por último.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Baixa esta rede como um arquivo EPANET .inp (em um arquivo zip com sua imagem, se houver). Tudo o que o formato .inp não consegue armazenar é listado em seguida.';
$ec_lang['lpn_status_inp_exported']='{file} exportado.';
$ec_lang['lpn_status_inp_exported_picture']='Exportado {zip}, contendo o arquivo EPANET {file}, sua imagem de fundo {picture} e o world file {world}. Extraia os três para uma mesma pasta e abra o .inp ali no EPANET; a imagem vem junto.';
$ec_lang['lpn_status_inp_exported_no_picture']='Exportado {file}. A imagem de fundo não pôde ser salva, então o .inp não indica nenhuma; no EPANET, adicione-a com Exibir > Imagem de fundo > Carregar.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} destes clientes estão atribuídos a uma junção que está inativa neste cenário, então sua demanda não está no arquivo.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Estes controles e regras se referem a um elemento que está inativo neste cenário, então não estão no arquivo: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} itens que o formato .inp não consegue armazenar.';
$ec_lang['lpn_inp_export_difference_one']='Uma coisa que o formato .inp não consegue armazenar.';
$ec_lang['lpn_inp_export_refused']='Este projeto não pode ser gravado como um arquivo EPANET: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='Arquivo DXF…';
$ec_lang['lpn_file_export_dxf_tip']='Baixa esta rede para o AutoCAD e outros programas CAD. Os nós são gravados como blocos de símbolos; tubos, bombas e válvulas são gravados como polilinhas; e cada elemento leva seu ID e os valores de suas propriedades, nas unidades do projeto, como atributos de bloco.';
$ec_lang['lpn_dxf_export_no_utm']='O arquivo DXF não foi gravado: esta rede está fora das latitudes cobertas pelo UTM (80° S a 84° N), e um desenho precisa de uma grade plana para ser traçado.';
$ec_lang['lpn_dxf_export_refused']='O arquivo DXF não foi gravado: a conversão de coordenadas necessária não foi carregada. Verifique a conexão e tente novamente.';
$ec_lang['lpn_dxf_export_failed']='O arquivo DXF não foi gravado: um erro nesta página o interrompeu ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Coordenadas: X e Y deste projeto, em {unit}. Nenhum sistema de coordenadas é indicado.';
$ec_lang['lpn_dxf_note_crs']='Coordenadas: {crs}, exatamente como este projeto as indica.';
$ec_lang['lpn_dxf_note_geo']='Coordenadas: {crs}, em metros, não latitude e longitude. As latitudes e longitudes do projeto foram convertidas para essa grade.';
$ec_lang['lpn_dxf_exported_geo']='{file} exportado. Suas coordenadas são {crs}, em metros, não latitude e longitude.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='As camadas são nomeadas com {prefix}, o código do elemento, um hífen e a alternativa, como em {example}. Cada elemento é um bloco inserido na escala 1 com atributos de 1 unidade de altura; ajuste a escala dos blocos para definir a altura do texto. Todos os atributos são visíveis; os atributos de um elemento são empilhados em uma coluna ao lado de seu símbolo.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Valores maiores do que um arquivo DXF permite ({max} caracteres): {n}. Cada um foi encurtado e termina em três pontos.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Junções com mais de uma categoria de demanda: {n}. O atributo {tag} delas contém a soma das demandas básicas de todas as categorias.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Baixa esta rede como um arquivo GeoJSON para o QGIS, o ArcGIS Pro e outros programas de SIG. Junções, tanques e reservatórios são pontos, e tubos, bombas e válvulas são linhas que seguem seus vértices. As posições são latitude e longitude. Os resultados só são incluídos quando a rede foi resolvida.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Espaço de trabalho…';
$ec_lang['lpn_file_export_workspace_tip']='Baixa um pequeno arquivo com o layout desta página: onde ficam os painéis, as colunas das tabelas e as caixas, seus tamanhos e quais estão abertas, acopladas ou ocultas, além das opções de exibição desta página, como quais balões de ajuda e o cartão de passagem do ponteiro são mostrados. Seus projetos, as configurações dos projetos e os cookies (idioma, consentimento, unidades) não estão incluídos. Carregue-o em outra tela ou outro navegador com Arquivo, Importar, Espaço de trabalho.';
$ec_lang['lpn_file_import_workspace']='Espaço de trabalho…';
$ec_lang['lpn_file_import_workspace_tip']='Aplica um arquivo de espaço de trabalho salvo com Arquivo, Exportar, Espaço de trabalho: o layout dos painéis, das colunas das tabelas e das caixas, e as opções de exibição desta página, como quais balões de ajuda e o cartão de passagem do ponteiro são mostrados. Seus projetos e cookies não são alterados.';
$ec_lang['lpn_workspace_exported']='Espaço de trabalho salvo em {file}: {n} configurações.';
$ec_lang['lpn_workspace_imported']='Espaço de trabalho aplicado a partir de {file}. Configurações aplicadas: {n}. Restauradas aos padrões: {r}.';
$ec_lang['lpn_workspace_ignored']='Entradas ignoradas por não serem reconhecidas: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Este arquivo não pôde ser lido como um espaço de trabalho; por isso nada foi alterado.';
$ec_lang['lpn_workspace_refused_format']='Este não é um arquivo de espaço de trabalho salvo por esta página; por isso nada foi alterado.';
$ec_lang['lpn_workspace_refused_newer']='Este arquivo de espaço de trabalho foi salvo por uma versão mais nova desta página (formato {version}); por isso nada foi alterado.';
$ec_lang['lpn_workspace_confirm']='Substituir o layout do espaço de trabalho deste navegador pelo do arquivo?';
$ec_lang['lpn_workspace_refused_storage']='O armazenamento do navegador está cheio ou indisponível; por isso o espaço de trabalho não foi aplicado.';
$ec_lang['lpn_geojson_refused_local']='Um arquivo GeoJSON contém apenas latitude e longitude, e este projeto está desenhado em uma grade local, sem lugar na Terra. Georreferencie-o primeiro em Mapa, Mapa do mundo, Anexar, depois exporte de novo.';
$ec_lang['lpn_geojson_refused_range']='Estas posições não são latitudes e longitudes válidas: {detail}';
$ec_lang['lpn_geojson_refused_crs']='O sistema de coordenadas deste projeto ({detail}) não é conhecido por esta página, então suas posições não podem ser convertidas em latitude e longitude. Use Converter como… para copiar o projeto para um sistema que esta página conheça, depois exporte de novo.';
$ec_lang['lpn_geojson_refused_empty']='Ainda não há nada para exportar. Desenhe ou abra uma rede primeiro.';
$ec_lang['lpn_geojson_results_in']='Os resultados na tela estão incluídos.';
$ec_lang['lpn_geojson_results_out']='Nenhum resultado está incluído, porque a rede não está resolvida.';
$ec_lang['lpn_inp_bad_file']='Esse arquivo não pôde ser lido como um arquivo de rede EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Isso parece ser um arquivo .net do EPANET, mas esta página não conseguiu lê-lo. Abra-o no EPANET e use o comando Arquivo, Exportar, Rede para salvá-lo como um arquivo .inp e, então, importe esse arquivo.';
$ec_lang['lpn_inp_report_heading']='{file} importado';
$ec_lang['lpn_inp_report_counts']='{nodes} junções, reservatórios e tanques, {links} tubulações, bombas e válvulas, em {units}.';
$ec_lang['lpn_inp_report_clean']='Todos os dados do arquivo foram importados. Nada foi omitido.';
$ec_lang['lpn_inp_report_label_anchor']='Os textos são posicionados como o EPANET os posiciona, a partir do canto superior esquerdo.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='Arquivos EPANET não contêm sistema de coordenadas, então este arquivo não estará georreferenciado inicialmente. Para colocá-lo em um mapa do mundo, use Mapa, Mapa do mundo… Para converter suas coordenadas, use Arquivo, Converter como…';
$ec_lang['lpn_inp_backdrop_attach']='Anexar {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Uma página da web não consegue abrir automaticamente um arquivo associado. Escolha o arquivo do plano de fundo para que ele seja colocado como especificado.';
$ec_lang['lpn_inp_backdrop_attached']='Anexado {file}, colocado onde o arquivo diz que ele pertence.';
$ec_lang['lpn_inp_backdrop_attached_other']='Anexado {picked}, colocado onde o arquivo diz que ele pertence. O arquivo nomeia {file}, que é um nome diferente.';
$ec_lang['lpn_inp_report_lead']='Esta página não usa todos os recursos do EPANET, mas nenhum dado do arquivo é descartado. A lista abaixo mostra dados do arquivo que são mantidos mas não usados, e as alterações feitas durante a importação:';
$ec_lang['lpn_inp_drop_headloss']='Este arquivo não usa a fórmula de Hazen-Williams. Esta página calcula com Hazen-Williams, então os números de rugosidade dos tubos foram mantidos exatamente como escritos, mas os resultados aqui não corresponderão aos resultados no EPANET.';
$ec_lang['lpn_inp_drop_tank_curve']='Estes tanques não têm lados retos: o arquivo dá sua forma como uma curva de volume. A curva é mantida na caixa Bibliotecas, o tanque continua se referindo a ela, e uma simulação de período estendido a usa para calcular o nível à medida que o tanque enche e esvazia. Uma análise de período único não é afetada, porque a superfície da água está no nível indicado no arquivo. O diâmetro do arquivo é mantido ao lado da curva e é usado para desenhar e resolver um tanque sem curva.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Estas válvulas de estrangulamento foram importadas como válvulas de estrangulamento, com a perda indicada no arquivo.';
$ec_lang['lpn_inp_drop_valve_active']='Estas válvulas controlam pressão ou vazão, e seu estado muda com as condições hidráulicas. Elas foram importadas sem perda de dados, e esta página as resolve.';
$ec_lang['lpn_inp_drop_valve']='Estas válvulas são descritas por uma curva ou por uma queda de pressão fixa, que esta página não conseguiu manter quando elas foram importadas. Elas foram importadas como tubos abertos, então a rede continua conectada, mas a pressão e a vazão não são controladas nesses locais.';
$ec_lang['lpn_inp_drop_cv']='No EPANET, estes tubos permitem o fluxo em uma só direção (válvulas de retenção). Eles foram importados como tubos comuns, então o fluxo agora pode passar em qualquer direção.';
$ec_lang['lpn_inp_drop_demands']='Estas junções tinham mais de uma demanda. As demandas foram somadas em uma única demanda que esta página mantém.';
$ec_lang['lpn_inp_drop_patterns']='Esta página não leu os padrões de demanda, porque o módulo de simulação de período estendido não foi carregado. Cada demanda é o valor indicado no arquivo.';
$ec_lang['lpn_inp_drop_demand_pattern']='Estas junções têm demandas que variam ao longo da execução. Seus padrões foram importados por inteiro, e a demanda mostrada é o valor no horário do relógio.';
$ec_lang['lpn_inp_drop_emitters']='Estas junções têm um coeficiente de emissor (aspersor ou vazamento). Ele foi mantido e está sendo resolvido, mas ainda não há como vê-lo ou alterá-lo nesta página.';
$ec_lang['lpn_inp_drop_curve_long']='Esta curva de bomba tinha mais de três pontos. Seus pontos mais baixo, médio e mais alto foram mantidos, porque esta página ajusta uma curva a no máximo três pontos.';
$ec_lang['lpn_inp_drop_curve_missing']='Esta bomba indica uma curva que não está no arquivo. A bomba entrou sem curva, então não adiciona carga.';
$ec_lang['lpn_inp_drop_head_pattern']='Estes reservatórios têm uma carga que varia ao longo da execução. Seus padrões foram importados por inteiro, e o nível de água mostrado é o valor no horário do relógio.';
$ec_lang['lpn_inp_drop_pump_speed']='Estas bombas funcionam em uma velocidade diferente daquela em que sua curva foi medida, ou mudam de velocidade ao longo da execução. A velocidade e seu padrão foram importados por inteiro, e a carga mostrada é o valor no horário do relógio.';
$ec_lang['lpn_inp_drop_setting']='Estes tubos, bombas e válvulas têm uma configuração que esta página não consegue manter. Eles foram importados como abertos.';
$ec_lang['lpn_inp_drop_rules']='Este arquivo tem controles baseados em regras. Esta página os lê e os aplica. Quando o modelo é executado, as regras são aplicadas, com cada nível, pressão e vazão nelas convertidos para as unidades que este projeto exibe. Abra Regras em Bibliotecas para ver ou editar uma regra. As regras são mantidas exatamente como indicadas no arquivo e são gravadas de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inp_drop_eps']='Este arquivo descreve uma simulação de período estendido. O módulo de simulação de período estendido desta página não foi carregado, então apenas as condições iniciais foram importadas.';
$ec_lang['lpn_inp_drop_quality']='Este arquivo descreve a qualidade da água: concentrações iniciais e taxas de reação em tubos e tanques. Esta página lê e usa esses valores. Escolha um produto químico em Configurações, Cálculo, Qualidade da água, depois execute o modelo para calcular as concentrações em toda a rede ao longo da execução. As linhas são mantidas e são gravadas de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='Este arquivo indica onde um produto químico é injetado na rede e como a água se mistura em cada tanque. Cada fonte é mostrada no nó onde é aplicada, e cada tanque mostra seu modelo de mistura. Ambos são usados quando a rede é executada ao longo de uma duração total.';
$ec_lang['lpn_inp_drop_energy']='Este arquivo EPANET inclui dados de modelagem de custo de bombeamento. Esta página os lê e os usa. Execute o modelo com o motor EPANET, depois abra Água, Relatórios, Energia das bombas para ver quanto tempo cada bomba funcionou, a potência que consumiu, a energia que usou e quanto isso custou. As linhas são mantidas, e são gravadas de volta se você salvar um arquivo EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Este arquivo atribui etiquetas a algumas junções, tubos ou outros elementos. Cada etiqueta foi importada e aparece nas propriedades do seu elemento, onde pode ser vista ou editada.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Este arquivo contém configurações de formato de relatório do EPANET. O relatório da execução está disponível em Relatórios, Execução, mas usa o formato padrão do EPANET, e não o formato que estas configurações especificam. As linhas são mantidas e são gravadas de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inp_drop_sections']='Este arquivo tem uma seção que esta página não lê. Nada aqui a usa. Ela é mantida inteira, e é gravada de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inp_drop_comments']='Estas linhas de comentário nos padrões deste arquivo não foram importadas, porque esta página não tem onde guardá-las (por exemplo, entre as linhas de um padrão). Todos os padrões foram importados por inteiro.';
$ec_lang['lpn_inp_drop_file_options']='Este arquivo referencia um arquivo auxiliar: Map, que contém coordenadas, ou Hydraulics, que contém a hidráulica já calculada. Esta página não pode abrir nenhum dos dois, então as linhas são mantidas como estão e gravadas de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inp_drop_other_options']='Este arquivo define opções que esta página não lê. Nada aqui as usa. Elas são mantidas e são gravadas de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inp_drop_net_options']='Este arquivo .net do EPANET define configurações para as quais esta página não tem controle, então seus valores são listados aqui em vez de transportados. Todo o resto foi importado. Se precisar delas, abra o arquivo no EPANET e use Arquivo, Exportar, Rede para salvá-lo como um arquivo .inp, depois importe esse.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Este era um arquivo .net do EPANET, o formato nativo de projeto do EPANET. O formato não tem especificação publicada; esta página o lê usando um formato deduzido de arquivos de exemplo, então use-o apenas quando nenhum arquivo .inp estiver disponível. O arquivo .inp é o formato documentado que outros programas leem: no EPANET use Arquivo, Exportar, Rede para gravar um, e importe esse arquivo em vez deste sempre que possível.';
$ec_lang['lpn_inp_drop_backdrop']='Este arquivo indica uma imagem de fundo, mas não contém a própria imagem. Adicione-a você mesmo com Arquivo, Imagem de fundo, Adicionar imagem.';
$ec_lang['lpn_inp_drop_dangling']='Estas tubulações indicam uma junção que não está no arquivo, então foram deixadas de fora.';
$ec_lang['lpn_inp_drop_units']='A unidade de vazão informada neste arquivo não é uma unidade que esta página conhece, então todos os números foram lidos como galões por minuto. Verifique cada número antes de usar os resultados.';
$ec_lang['lpn_inp_drop_anchor_missing']='Este texto estava anexado a uma junção, reservatório ou tanque que não está no arquivo. Ele foi importado como texto livre no local indicado no arquivo e não está anexado a nenhum elemento.';
$ec_lang['lpn_import_notes_heading']='Este projeto foi lido de um arquivo EPANET. Parte do que esse arquivo contém é mantida, mas não é usada nesta página.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name} foi aberto a partir de um arquivo e adicionado a este navegador como um novo projeto.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Arquivo de projeto';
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
$ec_lang['lpn_file_upload_explain']='Este navegador não consegue se conectar a um arquivo, então abrir um arquivo aqui é um upload: o projeto é copiado para este navegador, e a única forma de salvar alterações de volta no arquivo é sobrescrevê-lo com Arquivo, Salvar como.';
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
$ec_lang['lpn_file_saveas_tip_download']='Salva usando as configurações de Download do seu navegador. Este navegador não consegue se conectar a um arquivo; por isso Salvar está desativado e apenas Salvar como está disponível. Se a configuração do navegador "Perguntar onde salvar cada arquivo" estiver ativada, o arquivo original pode ser escolhido e sobrescrito.';
$ec_lang['lpn_status_uploaded']='Arquivo de projeto enviado (upload). Nenhuma conexão com ele pode ser mantida, então a única forma de salvar de volta nele é usando Arquivo, Salvar como.';
$ec_lang['lpn_status_downloaded']='{file} baixado. Este navegador não consegue se conectar a um arquivo, então este projeto permanece marcado como não salvo em um arquivo.';
$ec_lang['lpn_status_file_opened']='{file} aberto.';
$ec_lang['lpn_status_already_open']='Esse arquivo já está aberto aqui como {name}, então isso mudou para ele em vez de abrir uma segunda cópia.';
$ec_lang['lpn_status_already_open_dirty']='Esse arquivo já está aberto aqui como {name}, com alterações que você ainda não salvou nele. Isso mudou para ele em vez de abrir uma segunda cópia. Use Arquivo, Reverter se preferir a versão no disco.';
$ec_lang['lpn_status_saved']='{file} salvo.';
$ec_lang['lpn_status_reverted']='{file} carregado novamente do disco.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Salvar suas alterações em {name} antes de fechá-lo?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} é mantido apenas neste navegador. Se você fechá-lo sem salvá-lo em um arquivo, ele será perdido definitivamente.';
$ec_lang['lpn_close_discard']='Fechar sem salvar';
$ec_lang['lpn_cancel']='Cancelar';
$ec_lang['lpn_revert_confirm']='Descartar as alterações que você fez e recarregar {file} do disco?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Este projeto veio de {file}, mas a conexão com esse arquivo foi perdida. Escolha o arquivo novamente para se conectar a ele.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Não foi possível gravar no arquivo. Ele pode ter sido movido ou renomeado, ou a permissão pode ter sido retirada. Seu trabalho ainda está salvo neste navegador.';
$ec_lang['lpn_file_changed_elsewhere']='Outro usuário salvou neste arquivo desde que você o abriu, então salvar agora sobrescreveria o trabalho dele. Use Arquivo, Salvar como para salvar suas alterações em um arquivo separado, ou Arquivo, Reverter para descartar suas alterações e carregar a versão salva.';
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
$ec_lang['lpn_lock_somebody']='Outra pessoa';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} tem este arquivo aberto.';
$ec_lang['lpn_lock_open_readonly']='Abrir somente leitura';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Quebrar o bloqueio dessa pessoa';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Este arquivo parece estar em uso.';
$ec_lang['lpn_lock_open_care']='Para evitar perda de dados, escolha com cuidado entre as opções abaixo.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='Está em uso há {x}.';
$ec_lang['lpn_lock_age_edited']='Foi editado pela última vez há {x}.';
$ec_lang['lpn_lock_age_saved']='Foi salvo pela última vez há {x}.';
$ec_lang['lpn_lock_age_never_saved']='Nada foi salvo neste arquivo ainda.';
$ec_lang['lpn_lock_age_unknown']='Não há registro de há quanto tempo está em uso, nem de quando foi salvo ou editado pela última vez.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"Perguntar" avisa quem tem este arquivo aberto que você gostaria dele, e não muda mais nada. "Abrir somente leitura" permite que você o veja e altere o que quiser, sem poder salvar aqui. "Quebrar bloqueio" permite que você salve sobre o arquivo; o trabalho não salvo dessa pessoa não é perdido, mas ela não poderá mais salvá-lo aqui, e alguém pode precisar mesclar os dois manualmente.';
$ec_lang['lpn_lock_ask']='Perguntar';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Quem devemos dizer que está perguntando? Informe suas iniciais, por exemplo. Elas são mantidas com o bloqueio deste arquivo em nosso servidor, para quem o tiver aberto, e são excluídas em até 30 dias.';
$ec_lang['lpn_lock_ask_sent']='Perguntamos a quem tem este arquivo aberto se pode fechá-lo. Essa pessoa verá isso em até um minuto, se sua página ainda estiver aberta. Nada mais mudou, e o arquivo ainda é dela até que o feche.';
$ec_lang['lpn_lock_ask_failed']='Sua mensagem não pôde ser entregue. Ou ninguém tem este arquivo aberto agora, ou o servidor não pôde ser contatado.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Esse arquivo não foi aberto, e nada aqui mudou. Outra pessoa ainda o tem aberto.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Marcar o arquivo como nova cópia?';
$ec_lang['lpn_copy_body']='Este arquivo diz que foi criado em {date}, e este navegador não o reconhece. Este é o arquivo Original (manter o mesmo bloqueio) ou uma Cópia (criar novo bloqueio)?';
$ec_lang['lpn_copy_body_nodate']='Este navegador não reconhece este arquivo. Este é o arquivo Original (manter o mesmo bloqueio) ou uma Cópia (criar novo bloqueio)?';
$ec_lang['lpn_copy_original']='Original; manter o mesmo bloqueio';
$ec_lang['lpn_copy_copy']='Uma cópia; criar novo bloqueio';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} foi aberto como o original, movido para outro local. Agora Salvar grava neste arquivo.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} foi aberto como uma cópia e salvo, com um novo bloqueio.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='Abriu {file} como uma cópia, com um novo bloqueio que será salvo no próximo salvamento do arquivo.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} gostaria de editar este arquivo. Quando estiver pronto, salve seu trabalho e use Arquivo, Fechar projeto para repassá-lo.';
$ec_lang['lpn_ago_seconds']='{n} segundos';
$ec_lang['lpn_ago_minutes']='{n} minutos';
$ec_lang['lpn_ago_hours']='{n} horas';
$ec_lang['lpn_ago_days']='{n} dias';
$ec_lang['lpn_ago_unknown']='um tempo desconhecido';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Mensagens';
$ec_lang['lpn_msglog_heading']='Mensagens recentes';
$ec_lang['lpn_msglog_empty']='Nenhuma mensagem ainda.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='há {x}';
$ec_lang['lpn_msglog_note']='Mais recentes primeiro. Esta página mantém as últimas {n} mensagens enquanto está aberta e não as armazena no seu computador.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Somente leitura: {name} tem este arquivo aberto. Tudo aqui pode ser alterado, mas não salvo. Use Arquivo, Salvar como para salvar em um arquivo diferente.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Atenção: não foi possível contatar o servidor para verificar ou criar um bloqueio neste projeto, então outro usuário pode editar o mesmo arquivo ao mesmo tempo. Uma mensagem aparece se o bloqueio for retomado.';
$ec_lang['lpn_lock_storage_error']='Atenção: este site não consegue salvar registros de bloqueio, então outro usuário pode editar o mesmo arquivo ao mesmo tempo. Esta é uma falha de configuração do servidor que não pode ser corrigida a partir desta página: a pasta de bloqueios não pode ser gravada pelo servidor web.';
$ec_lang['lpn_lock_full_error']='Atenção: este site não tem mais espaço de armazenamento para registros de bloqueio, então outro usuário pode editar o mesmo arquivo ao mesmo tempo. Esta é uma falha de configuração do servidor que não pode ser corrigida a partir desta página.';
$ec_lang['lpn_lock_not_asked']='O bloqueio não está ativo para este projeto, então outro usuário pode editar o mesmo arquivo ao mesmo tempo. Este projeto ainda não tem um identificador; salvá-lo em um arquivo atribui um.';
$ec_lang['lpn_lock_restored']='O bloqueio foi restabelecido, e este arquivo agora pode ser salvo.';
$ec_lang['lpn_lock_dismiss']='Ocultar esta mensagem';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='O projeto será salvo em um arquivo neste computador. Ele é salvo somente quando você o salva, e em nenhum outro momento.';
$ec_lang['lpn_file_training_2']='Para que duas pessoas nunca editem um mesmo arquivo ao mesmo tempo, este site controla quem o tem aberto. Se alguém já o tem aberto, ele ainda pode ser aberto para consulta ou copiado para guardar.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='Na primeira vez que você salvar, o navegador pergunta se este site pode editar o arquivo. O pedido vem do navegador, não deste site, e a permissão é necessária para que Salvar grave no arquivo. Geralmente é solicitada apenas uma vez por arquivo.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Escolher o arquivo novamente';
$ec_lang['lpn_file_reconnect']='Reconectar a este arquivo';
$ec_lang['lpn_file_reconnect_alert']='Este projeto veio de {file}. Seu navegador precisa da sua permissão novamente antes de poder gravar nele. Reconecte abaixo.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='Esse é o mesmo arquivo que outra pessoa tem aberto, então não é possível salvar por cima dele. Escolha um arquivo ou nome diferente.';
$ec_lang['lpn_saveas_overwrites_project']='Esse arquivo já contém um projeto diferente, {name}. Salvar aqui o substituirá completamente. Continuar?';
$ec_lang['lpn_saveas_overwrites_newer']='Esse arquivo mudou desde a última vez que você o viu, então quase certamente outra pessoa salvou nele. Salvar aqui substituirá a versão dela pela sua. Continuar?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Nome para este projeto';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} fechado. Agora exibindo {opened}.';
$ec_lang['lpn_status_closed_empty']='{closed} fechado. Um novo projeto vazio foi iniciado.';
$ec_lang['lpn_storage_full']='Não salvo. O armazenamento do navegador está cheio ou indisponível, então suas alterações recentes serão perdidas ao fechar esta aba.';
$ec_lang['lpn_storage_unreadable']='Não salvo. Este projeto não pôde ser lido do armazenamento do navegador. A cópia armazenada é mantida exatamente como está e não será sobrescrita, então nada nesta aba está sendo salvo. Abra um arquivo ou crie um novo projeto para continuar trabalhando.';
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
$ec_lang['lpn_about_credits']='Créditos';
$ec_lang['lpn_about_source']='Código-fonte';
$ec_lang['lpn_help_welcome']='Página de boas-vindas';
$ec_lang['lpn_about_license']='Licenciado sob a GNU General Public License v3.0 ou posterior.';
$ec_lang['lpn_about_dedication']='Você é amado e querido para sempre, não tem nada a temer e não está arruinando tudo.';
$ec_lang['lpn_notes_1_term']='Como é calculado';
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
$ec_lang['lpn_notes_1_def']='Por padrão, a rede é resolvida pelo solucionador do EPANET. Quando uma duração total da simulação é definida, cada passo de tempo do relatório é calculado em sequência: os tanques enchem e esvaziam, as demandas seguem seus padrões, e a barra de ferramentas reproduz a execução. Com <strong>Usar o solucionador integrado sempre que possível</strong> marcado, uma solução de instante único pode ser resolvida pelo solucionador integrado, mas uma simulação de período estendido é sempre resolvida pelo solucionador do EPANET.';
$ec_lang['lpn_notes_2_term']='Não modelado';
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
$ec_lang['lpn_notes_2_def']='Transientes e golpe de aríete não são modelados: todos os resultados são para escoamento permanente ou de variação lenta, não para a onda de pressão transitória causada pelo fechamento rápido de uma válvula. <strong>Idade da água</strong>, rastreamento de fonte, uma substância química reagente e a qualidade da água com várias espécies de um arquivo EPANET-MSX anexado são modeladas.';
$ec_lang['lpn_notes_3_term']='Salvando projetos';
$ec_lang['lpn_notes_3_def']='Cada projeto é uma aba, e cada aba é salva neste navegador à medida que o trabalho avança. Limpar os dados do navegador exclui todas elas, de modo que o trabalho deve ficar em um arquivo: <strong>Arquivo</strong>, <strong>Salvar como</strong>. Um asterisco em uma aba significa que ela contém alterações que não estão em um arquivo, e fechar essa aba pergunta antes. Nada é gravado em um arquivo a menos que <strong>Salvar</strong> ou <strong>Salvar como</strong> seja escolhido. Em alguns navegadores, um projeto se conecta ao arquivo em que é salvo, e <strong>Arquivo</strong>, <strong>Salvar</strong> grava de volta nesse mesmo arquivo a partir de então; em outros, nenhuma conexão é possível, de modo que <strong>Salvar</strong> fica desativado e apenas <strong>Salvar como</strong> está disponível. Este site registra quem está com um arquivo de projeto aberto, para que duas pessoas não sobrescrevam o trabalho uma da outra. Abrir um arquivo que um colega já tem aberto oferece <strong>Perguntar</strong>, <strong>Abrir somente leitura</strong> e <strong>Quebrar o bloqueio dessa pessoa</strong>. Se o servidor não puder ser alcançado, um aviso informa que outro usuário pode editar o mesmo arquivo ao mesmo tempo.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Curva da bomba';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Uma curva da bomba é digitada em <strong>Água</strong>, <strong>Bibliotecas</strong>, como uma curva de <strong>Carga da bomba</strong>, e a bomba indica essa curva em <strong>Propriedades</strong>. Os dois solucionadores a leem como o EPANET a lê. Um ponto usa a regra do EPANET: a carga na vazão zero é 1,33334 vez a carga digitada, e a vazão mais alta é 2 vezes a vazão digitada. Uma curva de um ponto e uma curva de três pontos que começa em vazão zero são ajustadas como H = H₀ − aQ^b, em que H é a carga que a bomba adiciona e Q é a vazão que passa por ela, e a linha <strong>Equação</strong> mostra o ajuste. Qualquer outra curva (dois pontos, três pontos que não começam em vazão zero, ou quatro ou mais pontos) é usada como retas entre os seus pontos, e a primeira e a última reta são prolongadas além das extremidades da curva. Uma bomba sem curva nem potência indicada não adiciona nenhuma carga. A curva não é interrompida no ponto em que a carga chega a zero, de modo que uma vazão maior do que a curva pode fornecer produz uma carga negativa. A solução é uma bomba maior ou uma demanda menor, não uma curva diferente.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Ajuda das colunas da tabela';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Clique no cabeçalho</td><td>Selecionar coluna</td></tr><tr><td>Ctrl+clique ou Shift+clique em outro cabeçalho</td><td>Adicionar ou estender a seleção de colunas</td></tr><tr><td>Arraste ou use <strong>Gerenciar colunas…</strong> no menu de clique direito ou ⋮</td><td>Mover (reordenar) coluna(s) selecionada(s)</td></tr><tr><td>Passe o mouse no canto superior de um cabeçalho, ou selecione ou use Tab até um cabeçalho</td><td>Menu ⋮ e seta de ordenação.</td></tr><tr><td>Clique direito no cabeçalho ou menu ⋮ no canto superior direito do cabeçalho</td><td>Ocultar, <strong>Mostrar tudo</strong>, ou Gerenciar visibilidade e ordem</td></tr><tr><td>Ícone de seta no canto superior direito do cabeçalho</td><td>Ordenar por coluna</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Atalhos de teclado da tabela';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Teclas de seta</td><td>Navegar.</td></tr><tr><td>Tab, Enter</td><td>Concluir a entrada e mover uma célula para o lado (Tab) ou para baixo (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Mover uma célula para trás (Shift+Tab) ou para cima (Shift+Enter).</td></tr><tr><td>Shift+teclas de seta</td><td>Estender a seleção.</td></tr><tr><td>Ctrl+C</td><td>Copiar a seleção.</td></tr><tr><td>Ctrl+D</td><td>Preencher a seleção para baixo a partir da sua linha superior.</td></tr><tr><td>Ctrl+Enter</td><td>Preencher a seleção com o valor da célula ativa.</td></tr><tr><td>Ctrl+A</td><td>Selecionar a tabela inteira.</td></tr><tr><td>Ctrl+Shift+V</td><td>Colar como texto simples, por posição, a partir da célula. A única colagem que pode alterar um ID.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Alternar para a aba seguinte ou a anterior, seja uma tabela ou um gráfico.</td></tr><tr><td><strong>Delete</strong></td><td>Limpar a célula ativa. Para limpar um intervalo selecionado, clique com o botão direito e escolha <strong>Excluir</strong>.</td></tr><tr><td>F2</td><td>Abrir uma célula para editá-la.</td></tr><tr><td>Esc</td><td><strong>Cancelar</strong> uma edição.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Os limites das faixas de cor permanecem os mesmos';
$ec_lang['lpn_notes_color_def']='Os <strong>limites das faixas de cor</strong> são definidos quando um método de classificação de dados é escolhido. Eles não são redefinidos a cada passo de tempo, porque isso faria as cores significarem algo novo a cada passo, o que não ajuda a visualizar um sistema. Um cenário mostra os limites de Base. O EPANET funciona da mesma forma. Para obter novos limites, escolha um método novamente ou digite limites.';
$ec_lang['lpn_notes_engine_term']='Qual EPANET esta página executa';
$ec_lang['lpn_notes_engine_def']='O solucionador EPANET desta página é o OWA-EPANET 2.3.5, lançado em 20 de fevereiro de 2025. O EPANET é desenvolvido pela Open Water Analytics, uma comunidade que trabalha com a Agência de Proteção Ambiental dos Estados Unidos, que lançou a versão 2.2.0 em dezembro de 2019. O relatório de execução o chama de 2.3.05 porque o mecanismo escreve o último número em dois dígitos. Ele chega a esta página através do epanet-js 0.9.0, de Luke Butler, sob a licença MIT, e é executado dentro do seu navegador: sua rede nunca é enviada a lugar nenhum para ser resolvida.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Exemplo na Net1: uma bomba além da sua curva';
$ec_lang['lpn_guide_nt_example_def']='Abra o exemplo Net1 e escolha <strong>Água</strong>, <strong>Bibliotecas</strong>. A curva 1, Pump Curve for Pump 9, tem um ponto, 1500 gpm a 250 ft. A carga na vazão zero é 333,3 ft e a vazão mais alta é 3000 gpm. A 3500 gpm, que está além do fim da curva, a curva dá uma carga de −120,4 ft. O solucionador do EPANET informa essa mesma carga, uma perda de 120,4 ft através da bomba, e avisa que as bombas não conseguem fornecer vazão ou carga suficiente.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Abra o exemplo Net1, pressione Ctrl+K e digite critical. Menus mostra a linha <strong>Análise de criticidade…</strong> em <strong>Água</strong>, <strong>Analisar</strong>. Caixas mostra as entradas que a mencionam, entre elas <strong>Localizar e substituir</strong>, <strong>Vazão de incêndio: análise</strong> e <strong>Criticidade: análise</strong>, e esta entrada. Escolher a linha mostra onde está <strong>Análise de criticidade…</strong> no menu <strong>Analisar</strong>, e não a executa.</p>';
$ec_lang['lpn_id_invalid']='Digite um ID sem espaços e sem aspas.';
$ec_lang['lpn_id_taken']='Esse ID já está em uso.';
$ec_lang['lpn_diag_no_fixed_head']='Adicione um reservatório ou um tanque. A rede precisa de pelo menos um nível de água conhecido antes de poder ser resolvida.';
$ec_lang['lpn_diag_dangling_link']='Um tubo ou bomba se conecta a um nó que não existe mais:';
$ec_lang['lpn_diag_unreachable']='Estes nós não têm caminho até um reservatório ou tanque:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Omitidos desta execução porque nenhum caminho leva deles a um reservatório ou tanque: {ids}';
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
$ec_lang['lpn_engine_fetching']='Obtendo o solucionador do EPANET. Ele é baixado uma vez e depois mantido neste dispositivo, então funciona offline depois disso.';
$ec_lang['lpn_engine_ready']='O solucionador do EPANET já está neste dispositivo, e funciona offline.';
$ec_lang['lpn_engine_unavailable']='Não foi possível baixar o solucionador do EPANET, necessário para resolver esta rede. Depois de uma conexão com a internet, o solucionador fica armazenado neste dispositivo.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Esta rede não pode ser resolvida sem o solucionador do EPANET. {reason}';
$ec_lang['lpn_engine_needed_loading']='Carregando o solucionador EPANET enquanto você constrói. Os resultados estarão disponíveis quando o carregamento for concluído.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Progresso do carregamento do solucionador';
$ec_lang['lpn_engine_wait']='Carregando solucionador. Resultados atrasados momentaneamente. Continue trabalhando.';
$ec_lang['lpn_engine_wait_pct']='Solucionador {percent}% carregado.';
$ec_lang['lpn_engine_wait_bytes']='Solucionador com {kb} KB carregados até agora. O total não está disponível, então a porcentagem de conclusão é desconhecida.';
$ec_lang['lpn_engine_needed_failed']='O solucionador EPANET ainda não foi carregado, não pode ser carregado, e esta rede só pode ser resolvida por ele. Ele será carregado quando você estiver conectado à internet.';
$ec_lang['lpn_engine_needed_failed_why']='Esta rede só pode ser resolvida pelo solucionador do EPANET. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Estas válvulas estão ligadas diretamente a um reservatório ou a um tanque, que fixa a linha piezométrica nesse nó, então a válvula não tem nada a controlar. Insira um tubo curto entre a válvula e o reservatório ou tanque:';
$ec_lang['lpn_diag_not_converged']='Nenhuma solução foi encontrada. Verifique valores fisicamente impossíveis, como um diâmetro igual a zero.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='A solução não convergiu. Estes números são da última tentativa, não uma resposta. Não os utilize.';
$ec_lang['lpn_diag_not_converged_trials']='Parou depois de {iterations} tentativas.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Parou depois de {iterations} tentativas com um erro relativo de {error}, que não atingiu a configuração de Precisão de {accuracy}.';
$ec_lang['lpn_field_roughness']='Rugosidade';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='C de Hazen-Williams. Um número maior significa um tubo mais liso: cerca de 150 para plástico novo, 130 para aço ou ferro novo, e 100 para tubo antigo.';
$ec_lang['lpn_field_length']='Comprimento';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Comprimento do tubo. Quando Automático está marcado, o comprimento é medido ao longo da declividade: o comprimento desenhado combinado com a diferença de elevação entre os dois nós das extremidades.';
$ec_lang['lpn_field_from']='De';
$ec_lang['lpn_field_to']='Para';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Nenhum nó tem o ID {id}.';
$ec_lang['lpn_link_end_same']='De e Para devem ser nós diferentes.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Dividir o tubo {id} neste nó?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, vértice {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} colocado na posição de {target}. Os dois nós não estão conectados.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} movido para a posição de {target}. Os dois nós não estão conectados.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, ponto {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Tipo de válvula';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Tipo de válvula. Uma válvula de estrangulamento (TCV) aplica uma perda fixa. PRV, PSV e FCV mantêm uma pressão ou uma vazão, e abrem totalmente, fecham ou fecham parcialmente conforme as condições hidráulicas mudam. Uma PBV remove uma pressão fixa, e uma GPV segue uma curva de perda de carga. Os tipos controlam propriedades hidráulicas diferentes, então configurações podem ser perdidas quando o tipo é mudado.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Estrangulamento (TCV)';
$ec_lang['lpn_valve_type_prv']='Redutora de pressão (PRV)';
$ec_lang['lpn_valve_type_psv']='Sustentadora de pressão (PSV)';
$ec_lang['lpn_valve_type_fcv']='Controle de vazão (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Quebra-pressão (PBV)';
$ec_lang['lpn_valve_type_gpv']='Uso geral (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Queda de pressão';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='A pressão que a válvula remove. Uma válvula quebra-pressão sempre remove exatamente esse tanto de pressão, qualquer que seja o sentido da água. É uma queda através da válvula, não uma pressão a manter.';
$ec_lang['lpn_inp_drop_gpv_curve']='Esta válvula se refere a uma curva de perda de carga que não está no arquivo. A válvula foi importada sem curva; por isso permanece totalmente aberta até que uma curva seja escolhida.';
$ec_lang['lpn_gpv_curve_source']='Curva de perda de carga da válvula';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='A curva na caixa Bibliotecas que dá a perda de carga através desta válvula em cada vazão. Várias válvulas podem usar a mesma curva, e editá-la ali muda todas elas.';
$ec_lang['lpn_field_valve_setting_pressure']='Ajuste de pressão';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Uma válvula redutora de pressão mantém a pressão do seu lado a jusante neste valor ou abaixo dele. Uma válvula sustentadora de pressão mantém a pressão do seu lado a montante neste valor ou acima dele.';
$ec_lang['lpn_field_valve_setting_flow']='Ajuste de vazão';
$ec_lang['lpn_field_valve_setting_flow_tip']='Vazão máxima através da válvula. Quando a vazão é menor que este valor, a válvula fica totalmente aberta e não acrescenta perda.';
$ec_lang['lpn_field_valve_setting']='Ajuste';
$ec_lang['lpn_field_valve_setting_loss']='Coeficiente de perda';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Carga removida pela válvula de estrangulamento, como múltiplo da carga de velocidade. Use 0 para uma válvula totalmente aberta. Este único valor é toda a perda de uma válvula de estrangulamento.';
$ec_lang['lpn_field_valve_diameter_tip']='Diâmetro da abertura da válvula. A velocidade através da válvula é calculada a partir deste diâmetro, e a perda a partir dessa velocidade.';
$ec_lang['lpn_field_valve_km_tip']='Perda através do corpo da válvula quando ela está totalmente aberta, além de qualquer perda do ajuste da válvula. É expressa como múltiplo da carga de velocidade. Use 0 para ignorá-la.';
$ec_lang['lpn_field_km']='Coeficiente de perda localizada, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Perda localizada, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Curva de carga da bomba';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='A curva na caixa Bibliotecas que dá a carga que esta bomba acrescenta em cada vazão. Várias bombas podem usar a mesma curva, e editá-la ali muda todas elas.';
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
$ec_lang['lpn_field_desc']='Descrição';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Etiqueta';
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
$ec_lang['lpn_field_tag_tip']='Uma etiqueta pode ter qualquer significado que você precisar, como uma zona de pressão ou uma ordem de serviço. Nenhum cálculo aqui ou no EPANET a lê. Uma etiqueta é uma única palavra: o EPANET para de ler no primeiro espaço, então um espaço é recusado enquanto você digita. Ela é transportada de e para o arquivo EPANET.';
$ec_lang['lpn_pump_effic_curve']='Curva de eficiência da bomba';
$ec_lang['lpn_pump_effic_curve_tip']='A curva na caixa Bibliotecas que indica a eficiência desta bomba em cada vazão. Várias bombas podem usar a mesma curva, e editá-la ali muda todas elas. Esta bomba guarda apenas a referência; os pontos em si são lidos e editados em Bibliotecas, Curvas.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Nenhuma curva escolhida';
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
$ec_lang['lpn_curve_kind_head']='Carga da bomba';
$ec_lang['lpn_curve_kind_effic']='Eficiência da bomba';
$ec_lang['lpn_curve_kind_volume']='Volume do tanque';
$ec_lang['lpn_curve_kind_headloss']='Perda de carga da válvula';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Tipo não indicado';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Vol.';
$ec_lang['lpn_pump_effic_col']='Eficiência';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Esta bomba não tem curva de eficiência escolhida; por isso funciona na eficiência definida para toda a rede, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Esta bomba indica uma curva de eficiência chamada {name}, que nada neste projeto define, então funciona na eficiência definida para toda a rede, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Modo: Selecionar. Selecione um elemento, um rótulo ou um Texto para vê-lo ou alterá-lo. Arraste para mover um nó, um rótulo ou um Texto. Use a ferramenta Vértices para adicionar ou remover as dobras de um tubo.';
$ec_lang['lpn_mode_delete']='Modo: Excluir. Clique em um elemento no mapa para excluí-lo.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Modo: Vértices. Os vértices de cada tubo são mostrados como pequenas alças quadradas. Indique um ponto em um tubo para adicionar um vértice, selecione uma alça para removê-la ou arraste uma alça para movê-la. Nada mais no mapa pode ser alterado neste modo.';
$ec_lang['lpn_mode_zoom_window']='Modo: Janela de zoom. Indique dois cantos opostos de uma caixa, ou arraste uma, no mapa para ampliá-la.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Nada está selecionado. Selecione um elemento no mapa primeiro, depois pressione Delete.';
$ec_lang['lpn_mode_add_junction']='Modo: Adicionar Junção. Indique um local no mapa para posicionar uma junção. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_reservoir']='Modo: Adicionar Reservatório. Indique um local no mapa para posicionar um reservatório. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_tank']='Modo: Adicionar Tanque. Indique um local no mapa para posicionar um tanque. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_pipe']='Modo: Adicionar Tubo. Selecione um nó inicial e depois um nó final para conectá-los. Indique pontos em espaço vazio entre eles para dobrar a linha, ou pressione Esc para recomeçar. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_pump']='Modo: Adicionar Bomba. Selecione um nó inicial e depois um nó final para conectá-los. Indique pontos em espaço vazio entre eles para dobrar a linha, ou pressione Esc para recomeçar. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_valve']='Modo: Adicionar Válvula. Selecione um nó inicial e depois um nó final para conectá-los. Indique pontos em espaço vazio entre eles para dobrar a linha, ou pressione Esc para recomeçar. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Modo: Adicionar Texto. Indique um local no mapa para posicionar um Texto. Indique um local perto de um nó para anexar o Texto a esse nó. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_chain']='Modo: Cadeia de junção e tubo. Indique um ponto no mapa para adicionar uma junção e depois indique cada ponto seguinte para adicionar um tubo e uma junção. Indique um nó existente para continuar a partir dele. Pressione Esc para encerrar a cadeia. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_mode_add_shape']='Modo: Adicionar Figura. Indique cada ponto. Indique o último ponto de novo ou pressione Enter para concluir; indique o primeiro ponto para fechar um polígono.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Use este modo para selecionar, mover e arrastar elementos e itens de Texto no mapa, ou para deslocar o mapa. Este é o modo padrão. Pressione Esc uma vez para cancelar a ação em andamento; pressione Esc novamente para limpar a seleção.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Mudar o método de atrito não altera os números de rugosidade já digitados nos seus tubos, e uma rugosidade de um método não tem sentido para outro. Verifique cada tubo depois disso. Mudar mesmo assim?';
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
$ec_lang['lpn_field_closed']='Fechado';
$ec_lang['lpn_field_closed_tip']='Feche este tubo para que nenhuma água possa passar por ele. O tubo permanece no mapa e mantém todos os seus números, e você pode abri-lo novamente a qualquer momento.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Longitude';
$ec_lang['lpn_field_lat']='Latitude';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Norte';
$ec_lang['lpn_field_easting']='Este';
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
$ec_lang['lpn_field_coord_tip']='Informe uma coordenada para posicionar este nó exatamente. Em um cenário, essa posição se aplica somente nesse cenário, assim como arrastar; na Base, ela posiciona o nó em todos os cenários.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='Isso está fora do mapa. A latitude Pseudo-Mercator vai de -85,05 a 85,05 e a longitude vai de -180 a 180.';
$ec_lang['lpn_field_text_size']='Fator de tamanho';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Mostrar em todos os níveis de zoom';
$ec_lang['lpn_field_text_all_zoom_tip']='Mantém este texto no desenho não importa o quanto você afaste o zoom. Desmarque para ocultar o texto junto com os outros rótulos assim que a vista ficar mais ampla que o limite de rotulagem definido em Mapa.';
$ec_lang['lpn_tool_labels']='Rótulos';
$ec_lang['lpn_labels_heading_node']='Rótulos de nó';
$ec_lang['lpn_labels_heading_link']='Rótulos de trecho';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Aplicar a todos';
$ec_lang['lpn_settings_apply_to_all_tip']='Em cada elemento deste tipo já desenhado, o prefixo do ID é substituído por este texto. Cada um mantém o número no final de seu ID. Um ID que não termina em número não é alterado.';
$ec_lang['lpn_confirm_apply_prefix']='Renomear {n} elementos para que seus IDs comecem com {prefix}? Cada um mantém o número no final de seu ID.';
$ec_lang['lpn_prefix_applied']='Elementos renomeados: {n}. Elementos não alterados: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Texto adicionado depois do gradiente de perda de carga nos rótulos do mapa. Não digite um sinal de porcentagem aqui. Ele é adicionado automaticamente quando as unidades são porcentagem.';
$ec_lang['lpn_labels_separator']='Texto entre valores';
$ec_lang['lpn_labels_separator_tip']='Texto entre uma propriedade e a próxima em um rótulo. Um espaço, por padrão.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Ordem de omissão';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='A ordem em que os valores são descartados quando um rótulo não cabe. O valor numerado 1 é descartado primeiro. Quando resta apenas um valor e dois rótulos ainda se sobrepõem, um deles é ocultado: o de menor demanda, o de pressão mais próxima do meio da faixa, ou o de elevação ou carga mais parecida, em valor numérico, com a dos nós vizinhos.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Antes';
$ec_lang['lpn_labels_col_after']='Depois';
$ec_lang['lpn_labels_col_decimals']='Decimais';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='A ordem em que os valores aparecem em um rótulo. O valor numerado 1 vem primeiro: no topo de um rótulo empilhado, e no início de um rótulo em uma linha.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Usar unidades';
$ec_lang['lpn_labels_use_units_tip']='Marque para mostrar a unidade na caixa Depois e no rótulo, e para atualizá-la quando as unidades mudam. Desmarque para digitar um texto próprio em Depois.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Estado inicial';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Cores dos nós';
$ec_lang['lpn_settings_sym_link_colors']='Cores dos trechos';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Imagem de fundo...';
$ec_lang['lpn_backdrop_add']='Adicionar';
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
$ec_lang['lpn_backdrop_scale']='Escalar clicando';
$ec_lang['lpn_backdrop_scale_entry']='Escala por world file ou por tamanho de pixel no mapa';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Escalar a partir do tamanho atual, em torno de um ponto que você escolhe';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Indique o ponto da imagem de fundo que deve permanecer onde está.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Escalar a partir do tamanho atual. 1 mantém do mesmo tamanho, 1,1 aumenta 10%, 0,9 diminui 10%.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Digite o tamanho de um pixel no mapa, ou cole o conteúdo completo do world file da imagem';
$ec_lang['lpn_backdrop_scale_entry_bad']='Digite um número para o tamanho de um pixel no mapa, ou cole as seis linhas de um world file.';
$ec_lang['lpn_backdrop_wld_bad']='Este world file gira, espelha ou distorce a imagem de forma desigual. O mapa só pode mover uma imagem e redimensioná-la igualmente nas duas direções, então o arquivo não foi usado.';
$ec_lang['lpn_backdrop_unreadable']='O seu navegador não consegue mostrar esta imagem. Guarde-a como imagem PNG ou JPEG e adicione-a novamente.';
$ec_lang['lpn_backdrop_position']='Mover';
$ec_lang['lpn_backdrop_remove']='Remover';
$ec_lang['lpn_backdrop_remove_confirm']='Remover a imagem de fundo?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Mapa do mundo…';
$ec_lang['lpn_map_attach_tip']='Anexa o mapa do mundo a este projeto sem alterá-lo de nenhuma outra forma.';
$ec_lang['lpn_map_attach_add']='Anexar';
$ec_lang['lpn_map_attach_readjust']='Reajustar';
$ec_lang['lpn_map_attach_readjust_tip']='Volta para a Etapa 2 do processo de anexação do mapa.';
$ec_lang['lpn_map_attach_scale_from']='Escalar a partir do tamanho atual…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Escala o mapa a partir do seu tamanho atual, em torno do meio do seu desenho. 1 mantém o mesmo, 1,1 aumenta em 10%, 0,9 diminui em 10%.';
$ec_lang['lpn_map_attach_scale_from_bad']='Digite um único número maior que zero.';
$ec_lang['lpn_map_attach_scale_from_done']='O mapa foi redimensionado, e seu desenho e cada coordenada nele estão exatamente como estavam.';
$ec_lang['lpn_map_attach_none']='Ainda não há mapa do mundo anexado a este projeto. Use Mapa, Mapa do mundo, Anexar primeiro.';
$ec_lang['lpn_map_attach_remove']='Desanexar';
$ec_lang['lpn_map_attach_remove_tip']='Desanexa o mapa do mundo. Não afeta a rede.';
$ec_lang['lpn_map_attach_done']='O mapa do mundo agora é exibido atrás do desenho, e o projeto não foi alterado. Use Mapa, Mapa do mundo, Desanexar para removê-lo.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='O mapa do mundo foi desanexado, e a rede não foi afetada.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='O desenho está em um mapa do mundo inteiro, no oceano, em latitude zero e longitude zero. Encontre primeiro o local do projeto: desloque e dê zoom no mapa por trás do desenho, busque um nome de lugar ou informe uma latitude e uma longitude. O desenho em si não se move.';
$ec_lang['lpn_mapgeo_step1']='Etapa 1 de 2: encontre o local do projeto';
$ec_lang['lpn_mapgeo_step2']='Etapa 2 de 2: ajuste o mapa atrás do seu desenho';
$ec_lang['lpn_mapgeo_hint1']='Desloque e dê zoom no mapa por trás do desenho, ou busque um lugar, ou informe uma latitude e uma longitude. Depois pressione Posicionar aproximadamente.';
$ec_lang['lpn_mapgeo_readjust_intro']='O desenho está onde você o posicionou por último. Para movê-lo para outro lugar, desloque e dê zoom no mapa por trás do desenho, busque um nome de lugar ou informe uma latitude e uma longitude. O desenho em si não se move.';
$ec_lang['lpn_mapgeo_hint2']='Arraste em qualquer lugar para deslizar o mapa sob seu desenho. Seu desenho e cada coordenada nele permanecem exatamente onde estão. Pressione Georreferenciar aqui quando o mapa estiver certo.';
$ec_lang['lpn_mapgeo_gestures']='O zoom move o desenho e o mapa juntos, para mostrar o quanto eles se alinham. Arrastar move apenas o mapa.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Girar o mapa';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} graus';
$ec_lang['lpn_mapgeo_dial_size']='Tamanho do mapa';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} vezes';
$ec_lang['lpn_mapgeo_dial_help']='Deslize as duas barras, ou informe números nas caixas acima delas, para aumentar ou diminuir o mapa e para girá-lo. O meio de cada barra mantém o ajuste da Etapa 1, então um tamanho de 1 e uma rotação de 0 significam nenhuma alteração. As teclas de seta funcionam nas duas.';
$ec_lang['lpn_mapgeo_place']='Posicionar aproximadamente';
$ec_lang['lpn_mapgeo_finish']='Georreferenciar aqui';
$ec_lang['lpn_mapgeo_cancelled']='O mapa do mundo foi restaurado à posição anterior, e o desenho não foi movido.';
$ec_lang['lpn_mapgeo_locked']='Termine com o botão Georreferenciar aqui, ou pressione Cancelar, antes de trocar de projeto ou salvar. O mapa do mundo ainda está sendo posicionado.';
$ec_lang['lpn_backdrop_scale_prompt1']='Indique dois pontos na imagem de fundo, como as duas extremidades de uma escala gráfica. Depois informe a distância real entre eles.';
$ec_lang['lpn_backdrop_scale_prompt2']='Distância real entre os dois pontos';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Indique o ponto base (na imagem) para o deslocamento.';
$ec_lang['lpn_backdrop_position_prompt2']='Escolha o método para o ponto de destino e depois pressione Continuar.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Ajustando a imagem de fundo.';
$ec_lang['lpn_backdrop_target_label']='Mover para:';
$ec_lang['lpn_backdrop_target_node']='Um nó';
$ec_lang['lpn_backdrop_target_free']='Qualquer ponto do mapa';
$ec_lang['lpn_backdrop_target_coords']='Coordenadas digitadas';
$ec_lang['lpn_backdrop_coords_prompt']='Digite o X,Y para onde esse ponto deve ir';
$ec_lang['lpn_backdrop_continue']='Continuar';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Configurações';
$ec_lang['lpn_settings_show_titles']='Mostrar títulos das páginas';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Ocultar estes títulos';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Mostrar a ajuda de seleção';
$ec_lang['lpn_settings_area_hint_tip']='Mostra sobre o mapa a indicação do próximo passo enquanto você seleciona uma área.';
$ec_lang['lpn_settings_hover_card']='Mostrar todas as propriedades ao passar o ponteiro';
$ec_lang['lpn_settings_hover_card_tip']='Mantenha o ponteiro sobre um nó, trecho ou cliente para ver todas as suas propriedades formatadas conforme especificado em Configurações, em qualquer escala, caiba ou não o rótulo no mapa. Esta é uma configuração deste navegador, não do projeto.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Mostrar marcadores de valor individual no mapa';
$ec_lang['lpn_settings_override_marks_tip']='Mostra o anel âmbar em um elemento que tem um valor individual no cenário aberto, e o anel cinza tracejado em um elemento que herda um. O painel Tabelas marca os valores individuais de qualquer modo. Mapa, Mapa limpo oculta os anéis enquanto está marcado. Esta é uma configuração deste navegador, não do projeto.';
$ec_lang['lpn_clean_map']='Mapa limpo';
$ec_lang['lpn_clean_map_tip']='Marcado: os botões de zoom, o botão de mapa de ruas e satélite, a linha de Modo, as mensagens e o botão Mensagens, o botão de comentários e os anéis de valores individuais ficam ocultos. Desmarcado: são mostrados. Somente uma mensagem que diz que uma execução não deu resposta continua no mapa. As mensagens ocultas continuam guardadas, e Mensagens as mostra de novo quando isto é desmarcado. Esta é uma configuração deste navegador, não do projeto.';
$ec_lang['lpn_settings_theme']='Tema';
$ec_lang['lpn_settings_theme_tip']='Escolha o aspecto da página: suas cores e, em alguns temas, suas formas e tipo de letra. Cada cartão mostra o tema nesta página antes de ele ser escolhido. Sistema segue a configuração do dispositivo. Na tela, o mapa também segue o tema; páginas impressas, capturas de tela e arquivos exportados são sempre desenhados em Claro. Esta é uma configuração deste navegador, não do projeto.';
$ec_lang['lpn_theme_system']='Sistema';
$ec_lang['lpn_theme_light']='Claro';
$ec_lang['lpn_theme_dark']='Escuro';
$ec_lang['lpn_settings_id_prefixes']='Prefixos de ID';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Valores de criação';
$ec_lang['lpn_settings_defaults_note']='Usado para elementos que você criar a partir de agora. Elementos existentes não são alterados.';
$ec_lang['lpn_settings_push_note']='Somente as propriedades cujos rótulos estão sendo exibidos agora são aplicadas.';
$ec_lang['lpn_settings_push_btn']='Aplicar estes valores de novos elementos a todos os elementos existentes';
$ec_lang['lpn_push_confirm']='Substituir estas propriedades em todo elemento existente pelos valores agora definidos para novos elementos? Os valores que você informou serão sobrescritos. Isto pode ser desfeito.';
$ec_lang['lpn_push_properties']='Propriedades:';
$ec_lang['lpn_push_assets']='Nós e tubos:';
$ec_lang['lpn_push_none_displayed']='Nenhum valor inicial está sendo exibido como rótulo agora, então não há nada para aplicar. Ative os rótulos das propriedades que você deseja no painel Rótulos e tente novamente.';
$ec_lang['lpn_push_nothing']='Nenhum elemento existente tem qualquer das propriedades sendo aplicadas.';
$ec_lang['lpn_push_no_change']='Todos os elementos já têm esses valores, então nada mudaria.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Propriedades personalizadas';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Propriedades definidas pelo usuário. Armazenadas com o projeto e os cenários como todas as outras propriedades.';
$ec_lang['lpn_cp_design']='Definição';
$ec_lang['lpn_cp_design_tip']='Uma linha por propriedade personalizada, e cada uma se abre para mostrar: Chave, Rótulo, Aplica-se a, Validar como, Permitir ou restringir, o campo de caracteres nomeado por essa escolha, Limite inferior de comprimento, Limite superior de comprimento, Limite baixo, Limite alto.';
$ec_lang['lpn_cp_add']='Adicionar propriedade personalizada';
$ec_lang['lpn_cp_add_tip']='Adiciona uma linha à tabela de design e a abre para edição.';
$ec_lang['lpn_cp_remove_tip']='Remove esta propriedade personalizada da lista de propriedades personalizadas. Os valores já informados nos elementos permanecem no projeto e voltam se uma propriedade com a mesma chave for definida novamente.';
$ec_lang['lpn_cp_none']='Nenhuma propriedade personalizada foi projetada ainda.';
$ec_lang['lpn_cp_unnamed']='Ainda não nomeada';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Chave';
$ec_lang['lpn_cp_key_tip']='Chave: Uma propriedade é armazenada sob este nome. Espaços não são permitidos, e um prefixo é adicionado para você, para que sua chave nunca possa colidir com um campo embutido.';
$ec_lang['lpn_cp_label']='Rótulo';
$ec_lang['lpn_cp_label_tip']='Rótulo: Aparece na caixa de propriedades, em Localizar e no topo de uma coluna de tabela.';
$ec_lang['lpn_cp_applies']='Aplica-se a';
$ec_lang['lpn_cp_applies_tip']='Aplica-se a: Lista separada por vírgulas de prefixos de ID dos elementos que usam esta propriedade, como J,L,R.';
$ec_lang['lpn_cp_validate']='Validar como';
$ec_lang['lpn_cp_validate_tip']='Validar como: O formato que um valor válido deve ter. As regras de maiúsculas e minúsculas valem apenas para o alfabeto inglês. Escolha Não validar para aceitar qualquer valor.';
$ec_lang['lpn_cp_restrict']='Restringir estes caracteres';
$ec_lang['lpn_cp_restrict_tip']='Proibir estes caracteres:';
$ec_lang['lpn_cp_allow_tip']='Permitir somente estes caracteres:';
$ec_lang['lpn_cp_characters_tip']='"@" significa qualquer letra; "#" significa qualquer dígito numérico, e você deve listar separadamente "-", "." e "," se forem permitidos; e quaisquer espaços em branco devem ficar entre outros caracteres.';
$ec_lang['lpn_cp_restrict_mode']='Permitir ou restringir';
$ec_lang['lpn_cp_restrict_mode_tip']='Permitir ou restringir: Os caracteres informados são os únicos que um valor pode usar, ou os que ele não pode usar.';
$ec_lang['lpn_cp_restrict_allow']='Permitir apenas estes caracteres';
$ec_lang['lpn_cp_minlength']='Limite inferior de comprimento';
$ec_lang['lpn_cp_minlength_tip']='Limite inferior de comprimento: Qualquer entrada mais curta é sinalizada, o que é uma forma de encontrar as entradas vazias e as digitadas pela metade.';
$ec_lang['lpn_cp_length']='Limite superior de comprimento';
$ec_lang['lpn_cp_length_tip']='Limite superior de comprimento: Qualquer entrada mais longa é sinalizada.';
$ec_lang['lpn_cp_low']='Limite baixo';
$ec_lang['lpn_cp_low_tip']='Limite baixo: Este é o menor valor que você espera. Números são comparados como números e texto em ordem alfabética.';
$ec_lang['lpn_cp_high']='Limite alto';
$ec_lang['lpn_cp_high_tip']='Limite alto: Este é o maior valor que você espera. Números são comparados como números e texto em ordem alfabética.';
$ec_lang['lpn_cp_val_none']='Não validar';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Número .';
$ec_lang['lpn_cp_val_number_comma']='Número ,';
$ec_lang['lpn_cp_val_integer']='Número inteiro';
$ec_lang['lpn_cp_val_upper']='TUDO MAIÚSCULO';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} O valor é mantido exatamente como você o digitou.';
$ec_lang['lpn_valwarn_diameter']='O diâmetro de um tubo ou de uma válvula normalmente fica entre {min} e {max} {unit}. Verifique o número e a unidade do diâmetro.';
$ec_lang['lpn_valwarn_hw']='O C de Hazen-Williams normalmente fica entre {min} e {max}. Um número fora dessa faixa costuma ser uma rugosidade destinada a outro método de atrito.';
$ec_lang['lpn_valwarn_manning']='O n de Manning normalmente fica entre {min} e {max}. Um número fora dessa faixa costuma ser uma rugosidade destinada a outro método de atrito.';
$ec_lang['lpn_valwarn_dw']='A rugosidade de Darcy-Weisbach normalmente é maior que 0 e no máximo {max} {unit}. Um número maior costuma ser um C de Hazen-Williams ou um n de Manning.';
$ec_lang['lpn_valwarn_positive']='O EPANET não aceita zero nem um número negativo aqui.';
$ec_lang['lpn_valwarn_negative']='O EPANET não aceita um número negativo aqui.';
$ec_lang['lpn_valwarn_tank_levels']='O EPANET não aceita este tanque. A menor profundidade de água não pode exceder a profundidade de água, e a profundidade de água não pode exceder a maior profundidade de água.';
$ec_lang['lpn_cp_bad_number']='Este valor não é um número como exigido para esta propriedade.';
$ec_lang['lpn_cp_bad_integer']='Este valor não é um número inteiro como exigido para esta propriedade.';
$ec_lang['lpn_cp_bad_case']='Este valor não está TUDO MAIÚSCULO como exigido para esta propriedade.';
$ec_lang['lpn_cp_bad_chars']='Este valor usa um caractere que esta propriedade não permite.';
$ec_lang['lpn_cp_bad_space']='Espaço em branco é permitido apenas entre outros caracteres.';
$ec_lang['lpn_cp_bad_minlength']='Este valor é mais curto do que esta propriedade permite.';
$ec_lang['lpn_cp_bad_length']='Este valor é mais longo do que esta propriedade permite.';
$ec_lang['lpn_cp_bad_low']='Este valor está abaixo do limite baixo desta propriedade.';
$ec_lang['lpn_cp_bad_high']='Este valor está acima do limite alto desta propriedade.';
$ec_lang['lpn_cp_key_needed']='Dê a esta propriedade personalizada uma chave sem espaços.';
$ec_lang['lpn_cp_key_taken']='Outra propriedade personalizada já usa essa chave.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Cenário';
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
$ec_lang['lpn_scenario_overrides']='Nº de valores individuais';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='O anel âmbar significa que este elemento tem um valor individual no cenário {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='O anel cinza tracejado significa que o cenário {name} herda de seu cenário ou alternativa pai um valor individual deste elemento.';
$ec_lang['lpn_scenario_overrides_tip']='Cada valor individual é marcado no mapa com um anel âmbar. Mude para {base} ou outro cenário pai para ver o desenho sem eles.';
$ec_lang['lpn_scenario_menu']='Cenários';
$ec_lang['lpn_scenario_tip']='O conjunto de valores que o desenho está mostrando e que a página está resolvendo agora. Clique para trocar de cenário, ou para adicionar, renomear ou excluir um.';
$ec_lang['lpn_scenario_new']='Novo cenário…';
$ec_lang['lpn_scenario_new_name']='Cenário {n}';
$ec_lang['lpn_scenario_prompt_name']='Nome para este cenário';
$ec_lang['lpn_scenario_rename']='Renomear cenário…';
$ec_lang['lpn_scenario_delete']='Excluir cenário';
$ec_lang['lpn_scenario_delete_ask']='Excluir o cenário {name}? O desenho em si não é alterado.';
$ec_lang['lpn_scenario_delete_goes']='Seus valores individuais ({n}) são excluídos com ele.';
$ec_lang['lpn_scenario_delete_stays']='Estas alternativas que ele usa permanecem no projeto: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='O cenário {name} não pode ser excluído porque tem filhos: {list}. Exclua-os primeiro ou mova-os para outro pai.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} está excluído da rede em {scenario}. Permanece no desenho e nos outros cenários.';
$ec_lang['lpn_scenario_delete_in_base']='Para removê-lo do desenho, exclua-o no cenário {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} foi excluído. Fazia parte somente de {scenario}.';
$ec_lang['lpn_scenario_delete_blocked']='{id} não foi excluído, porque o trecho {link} termina nele, e esse trecho também existe fora de {scenario}. Para excluir ambos, exclua-os no cenário {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Modo básico';
$ec_lang['lpn_scenario_basic_tip']='Marcado: as alternativas ficam ocultas e automáticas, cada cenário mostra seus valores individuais como seus, e todos os novos cenários são filhos do cenário Base; a caixa Cenários: gerenciador mostra uma lista de cenários, e a tabela Cenários não é mostrada. Desmarcado: a caixa Cenários: gerenciador mostra sua árvore e a tabela Cenários é mostrada, e as alternativas podem ser compartilhadas entre cenários. O Modo básico fica desativado quando um projeto tem relações entre cenários e alternativas que o Modo básico não consegue mostrar.';
$ec_lang['lpn_scenario_basic_misfit']='Este projeto tem relações entre cenários e alternativas que não são compatíveis com o Modo básico de cenários, então o Modo básico está desativado.';
$ec_lang['lpn_scenario_basic_misfit_base']='O cenário Base usa uma alternativa diferente de Base.';
$ec_lang['lpn_scenario_copy']='Copiar cenário';
$ec_lang['lpn_scenario_copy_tip']='Copia o cenário aberto e seus valores individuais, e abre a cópia.';
$ec_lang['lpn_scenario_copy_off']='Copiar cenário funciona no Modo básico. Com o Modo básico desmarcado, adicione um cenário e escolha suas alternativas na tabela Cenários.';
$ec_lang['lpn_sm_title']='Cenários: gerenciador';
$ec_lang['lpn_sm_menu']='Gerenciador de cenários…';
$ec_lang['lpn_pane_tab_scenarios']='Cenários';
$ec_lang['lpn_sm_col_parent']='Pai';
$ec_lang['lpn_sm_add_child']='Adicionar filho';
$ec_lang['lpn_sm_add_base']='Adicionar base';
$ec_lang['lpn_sm_add_base_tip']='Adiciona outro cenário Base. Ele começa como uma cópia de Base, com suas próprias alternativas, e edições posteriores em Base não o alteram.';
$ec_lang['lpn_sm_add_base_alt_tip']='Adiciona outra alternativa Base. Ela começa como uma cópia dos valores de Base nesta categoria, e edições posteriores em Base não a alteram.';
$ec_lang['lpn_sm_delete']='Exclui o item selecionado. Um item em uso não é excluído.';
$ec_lang['lpn_sm_base_kept']='A Base de uma árvore não é excluída. Outra Base adicionada com Adicionar base é excluída quando nada a usa.';
$ec_lang['lpn_sm_rename']='Renomear';
$ec_lang['lpn_sm_rename_alts_ask']='Renomear as alternativas de mesmo nome?';
$ec_lang['lpn_sm_make_current']='Tornar atual';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Este cenário já é o cenário atual.';
$ec_lang['lpn_sm_none_selected']='Selecione primeiro um item na árvore.';
$ec_lang['lpn_sm_base_named']='A Base de uma árvore não é renomeada.';
$ec_lang['lpn_sm_merge_up']='Mesclar para cima';
$ec_lang['lpn_sm_merge_up_tip']='Move os valores individuais da alternativa selecionada para uma alternativa acima dela na árvore. A alternativa selecionada passa então a herdar esses valores.';
$ec_lang['lpn_sm_merge_up_root']='Uma alternativa Base não tem nada acima dela em que mesclar.';
$ec_lang['lpn_sm_merge_none']='A alternativa {name} não tem valores individuais para mesclar.';
$ec_lang['lpn_sm_merge_pick']='Mesclar os valores individuais de {name} em qual alternativa? O pai dela é listado primeiro.';
$ec_lang['lpn_sm_merge_ask']='Mover os valores individuais ({n}) de {name} para cima, para {target}? Depois disso, ela os herda em vez de sobrescrevê-los. Você pode desfazer.';
$ec_lang['lpn_sm_merge_skipped']='{between} também sobrescreve estes valores. Ela é ignorada e não é alterada, de modo que {name} os lerá de {between}, e não de {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Copiar para cima';
$ec_lang['lpn_sm_copy_up_tip']='Copia os valores individuais da alternativa selecionada para uma alternativa acima dela na árvore. A alternativa selecionada mantém seus valores individuais.';
$ec_lang['lpn_sm_copy_up_root']='Uma alternativa Base não tem nada acima dela para onde copiar.';
$ec_lang['lpn_sm_copy_none']='A alternativa {name} não tem valores individuais para copiar.';
$ec_lang['lpn_sm_copy_pick']='Copiar os valores individuais de {name} para qual alternativa? O pai dela é listado primeiro.';
$ec_lang['lpn_sm_copy_ask']='Copiar os valores individuais ({n}) de {name} para cima, para {target}? {name} os mantém como seus próprios valores individuais. Você pode desfazer.';
$ec_lang['lpn_sm_copy_skipped']='{between} também sobrescreve estes valores. Ela é ignorada e não é alterada, de modo que mantém seus próprios valores para eles:';
$ec_lang['lpn_sm_list_overrides']='Gerenciador de valores individuais…';
$ec_lang['lpn_sm_list_overrides_tip']='Lista os valores individuais do cenário por categoria, cada um com o valor herdado que ele substitui, e permite limpar qualquer um deles.';
$ec_lang['lpn_sm_list_overrides_none']='Este cenário não tem valores individuais.';
$ec_lang['lpn_ovl_title']='Gerenciador de valores individuais: {name}';
$ec_lang['lpn_ovl_note']='Estes são os valores que este cenário define por si mesmo nas alternativas que usa, cada um com o valor que substitui. Os valores que ele herda não são listados nem contados. Limpe um valor individual para restaurar o valor herdado; Desfazer reverte isso. Selecione um ID para ir ao elemento no mapa.';
$ec_lang['lpn_ovl_clear_selected']='Limpar valores individuais selecionados';
$ec_lang['lpn_ovl_clear_all']='Limpar todos os valores individuais';
$ec_lang['lpn_ovl_clear_all_ask']='Limpar todos os valores individuais ({n}) de {name}? Cada valor volta ao valor herdado. Desfazer reverte isso.';
$ec_lang['lpn_ovl_pick_tip']='Seleciona este valor individual para o botão Limpar valores individuais selecionados.';
$ec_lang['lpn_ovl_bubble_off']='Fora do mapa';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, movido ou redimensionado';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Valor individual';
$ec_lang['lpn_ovl_col_inherited']='Valor herdado';
$ec_lang['lpn_ovl_col_inherited_tip']='O valor que este cenário lê sem o valor individual: o valor do pai da alternativa, ou o valor de Base.';
$ec_lang['lpn_ovl_same']='(igual)';
$ec_lang['lpn_ovl_same_tip']='Igual ao valor herdado. Continua sendo um valor individual e é contado.';
$ec_lang['lpn_sm_help']='Como funcionam os cenários e as alternativas:\n\nNo Modo básico, as alternativas ficam ocultas e automáticas, e todos os novos cenários são filhos do cenário Base.\n\nCom o Modo básico desligado, fica disponível uma árvore de herança complexa, e as alternativas podem ser compartilhadas entre cenários. Mas o comportamento padrão das edições quando é preciso uma nova associação de alternativa (na ausência de gerenciamento proativo do usuário) é criar uma alternativa com o nome do cenário atual, o que dá a cada cenário o seu conjunto único de alternativas.\n\nAs propriedades e configurações pertencem a categorias de alternativas que aparecem como colunas da tabela de cenários e alternativas e como opções de gerenciamento na caixa Cenários: gerenciador.\n\nOs valores individuais são criados nos cenários, mas na verdade pertencem às respectivas alternativas associadas ao cenário; assim, um cenário é como uma janela para suas alternativas. As associações de alternativas a cenários são gerenciadas no segundo painel da caixa Cenários: gerenciador ou na tabela Cenários do painel inferior. Criar um novo cenário não cria alternativas; o novo cenário usa as alternativas do seu pai até que sejam criados valores individuais que precisem de novas alternativas. Quando valores individuais são criados em um cenário, eles são guardados na respectiva alternativa do cenário; se o cenário não tem essa alternativa, uma nova alternativa é criada com o nome do cenário.\n\nExemplo: você cria um cenário "Figura: IDs de nós e trechos" e edita um Texto para dizer "IDs de nós e trechos". Quando você cria o cenário, nenhuma alternativa é criada. Mas no momento em que você salva o Texto, uma alternativa de Texto chamada "Figura: IDs de nós e trechos" é criada com o valor individual do valor do Texto. No Modo básico, você vê isso simplesmente como um valor individual no próprio cenário.\n\nCopiar propriedades copia apenas valores individuais. Em qualquer cenário diferente de Base, copia apenas os valores individuais que o elemento tem nesse cenário.\n\nComo gerenciar cenários:\n\n- Escolha Cenários ou uma categoria de alternativas na lista no alto para mostrar sua árvore.\n\n- Crie um filho do item selecionado com Adicionar filho. Adicionar base adiciona outra Base, que começa como uma cópia de Base como ela está agora; edições posteriores em Base não a alteram. Um novo filho recebe o nome do seu pai; digite um nome para renomeá-lo. Copiar copia a alternativa selecionada. Mesclar para cima move os valores individuais da alternativa selecionada para uma alternativa acima dela, escolhida pelo nome, e a alternativa selecionada passa então a herdá-los; antes, ele nomeia qualquer valor que uma alternativa ignorada também sobrescreva, o qual não é alterado. Para copiar um cenário, use Copiar cenário no menu Cenários, no Modo básico; ele copia os valores individuais do cenário, com as alternativas que os guardam. Adicionar base e Copiar cenário criam cada um alternativas: Adicionar base cria uma alternativa Base para a nova Base em cada categoria que contém valores, e Copiar cenário cria uma nova alternativa, com o nome da cópia, para cada alternativa que contém os valores individuais do cenário.\n\n- Arraste um item sobre outro para torná-lo filho desse item. Um cenário movido para um novo pai herda dele tudo o que não sobrescreveu; o que ele sobrescreveu não muda. Arraste um item entre dois itens para reordená-los.\n\n- Clique em um item para selecioná-lo. Pressione F2 ou escolha Renomear para renomear o item selecionado. Renomear um cenário pergunta se as alternativas que levam o seu nome devem ser renomeadas; no Modo básico elas são renomeadas junto, sem perguntar. Clique duas vezes em um cenário ou pressione Enter para torná-lo atual. Clique na seta ao lado de um item ou pressione Seta para a esquerda ou Seta para a direita para recolhê-lo ou expandi-lo. Clique com o botão direito em um item para obter os mesmos comandos dos botões.\n\n- Pressione Delete ou clique no botão de menos para excluir o item selecionado. Um item em uso não é excluído, e a mensagem nomeia o que o usa. Excluir um cenário com o Modo básico desligado mantém as alternativas que ele usa. Excluir um cenário com o Modo básico ligado também exclui cada uma de suas alternativas que nenhum outro cenário usa.\n\n- Para fazer um cenário usar outra alternativa, inclusive Base, escolha-a na linha do cenário no segundo painel da caixa Cenários: gerenciador ou na tabela Cenários. Um valor individual feito em uma alternativa compartilhada altera todos os cenários que a usam.';
$ec_lang['lpn_sm_delete_alt_ask']='Excluir a alternativa {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nnão pode ser excluído enquanto é usado por\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='A alternativa {name} não pode ser excluída porque tem filhos: {list}. Exclua-os primeiro ou mova-os para outro pai.';
$ec_lang['lpn_sm_item_scenario']='Cenário {name}';
$ec_lang['lpn_sm_item_alternative']='Alternativa {name}';
$ec_lang['lpn_sm_name_taken']='O nome {name} já é usado nesta árvore.';
$ec_lang['lpn_sm_cycle']='{name} não pode ser movido para baixo de um de seus próprios filhos.';
$ec_lang['lpn_sm_used_by']='Usado por cenários: {n}';
$ec_lang['lpn_sm_used_by_tip']='Usado por: {list}';
$ec_lang['lpn_sm_used_by_none']='Não usado por nenhum cenário';
$ec_lang['lpn_sm_tree_all']='Todos';
$ec_lang['lpn_sm_tree_unused']='Todos os não usados';
$ec_lang['lpn_sm_unused_none']='Nenhum';
$ec_lang['lpn_sm_all_row_tip']='Clique duas vezes para abri-lo na sua árvore de categoria.';
$ec_lang['lpn_sm_compare_tip']='Incluir em Cenários: comparação';
$ec_lang['lpn_sm_inherited']='herdado';
$ec_lang['lpn_sm_shared_note']='Compartilhado com: {list}';
$ec_lang['lpn_scncmp_none_checked']='Nenhum cenário está marcado para comparação. Marque cenários na caixa Cenários: gerenciador.';
$ec_lang['lpn_time_scn_overrides']='Valores individuais do cenário:';
$ec_lang['lpn_settings_table_major']='Título principal';
$ec_lang['lpn_settings_table_minor']='Subtítulo';
$ec_lang['lpn_settings_table_category']='Categoria';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Pertence a';
$ec_lang['lpn_settings_table_setting']='Configuração';
$ec_lang['lpn_settings_table_yes']='Sim';
$ec_lang['lpn_settings_table_no']='Não';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Rótulos de cliente';
$ec_lang['lpn_settings_row_label_before']='Texto antes';
$ec_lang['lpn_settings_row_label_after']='Texto depois';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Está ativo';
$ec_lang['lpn_settings_row_label_show']='Ordem de exibição';
$ec_lang['lpn_settings_row_label_drop']='Ordem de omissão';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Prefixo de ID';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Maior símbolo, como múltiplo de um comprimento típico de tubo';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Comprimento típico de tubo, como percentil de todos os comprimentos de tubo';
$ec_lang['lpn_settings_row_contour_labels']='Rótulos das isolinhas';
$ec_lang['lpn_settings_row_check_freq']='Frequência de verificação de estado';
$ec_lang['lpn_settings_row_max_check']='Máximo de verificações de estado';
$ec_lang['lpn_settings_row_status_report']='Relatório de estado';
$ec_lang['lpn_settings_row_pda_src']='Opções de demanda dirigida pela pressão indicadas no arquivo';
$ec_lang['lpn_settings_row_quality_option']='Opção de qualidade conforme o arquivo a indica';
$ec_lang['lpn_settings_row_tolerance']='Precisão (projetos mais antigos)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Expoente do emissor (projetos mais antigos)';
$ec_lang['lpn_settings_row_elev_source_old']='Origem da elevação (projetos mais antigos)';
$ec_lang['lpn_settings_row_basemap']='Mapa de fundo';
$ec_lang['lpn_settings_row_basemap_last']='Mapa de fundo para voltar';
$ec_lang['lpn_settings_row_customer_max_width']='Mostrar rótulos de cliente com zoom até esta largura do mapa ou menos';
$ec_lang['lpn_settings_row_quality_step']='Passo de tempo da qualidade';
$ec_lang['lpn_settings_row_view']='Vista do mapa (centro e escala)';
$ec_lang['lpn_settings_row_bubbles']='Gráficos de série temporal no mapa';
$ec_lang['lpn_settings_row_contour_fill']='Preenchimento das isolinhas';
$ec_lang['lpn_settings_row_contour_opacity']='Opacidade do preenchimento das isolinhas';
$ec_lang['lpn_settings_row_contour_interval']='Intervalo das isolinhas';
$ec_lang['lpn_settings_row_contour_buffer']='Alcance das isolinhas';
$ec_lang['lpn_settings_row_contour_terrain']='Terreno entre os nós nas isolinhas a partir do DEM do Mapbox';
$ec_lang['lpn_settings_row_new_asset']='Novos elementos: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (predefinido)';
$ec_lang['lpn_settings_row_view_value']='Centro {x}, {y}; escala {s}';
$ec_lang['lpn_settings_held_in']='Valor individual em {scenario}.';
$ec_lang['lpn_settings_view_center']='Centro do mapa';
$ec_lang['lpn_settings_view_scale']='Escala do mapa';
$ec_lang['lpn_settings_view_scale_tip']='A escala no centro do mapa, no formato 1:N. Digite 1:2000, ou apenas 2000, para dar zoom nessa escala.';
$ec_lang['lpn_settings_view_top_left']='Canto superior esquerdo';
$ec_lang['lpn_settings_view_bottom_right']='Canto inferior direito';
$ec_lang['lpn_settings_view_save']='Salvar esta vista neste cenário';
$ec_lang['lpn_settings_view_save_tip']='Guarda o centro e a escala atuais do mapa no cenário aberto, de modo que abrir esse cenário move o mapa para cá. Mover o mapa depois não altera nada até que você pressione isto de novo. Limpe o valor individual para voltar a seguir a vista de {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='Mapa de ruas';
$ec_lang['lpn_settings_row_basemap_satellite']='Imagens de satélite';
$ec_lang['lpn_settings_row_basemap_topo']='Mapa topográfico';
$ec_lang['lpn_settings_units_one_project']='As unidades são as mesmas em todos os cenários.';
$ec_lang['lpn_settings_restore_base_only']='Mude para Base para restaurar os padrões.';
$ec_lang['lpn_alt_cat_physical']='Físico';
$ec_lang['lpn_alt_cat_demand']='Demanda';
$ec_lang['lpn_alt_cat_topology']='Topologia ativa';
$ec_lang['lpn_alt_cat_topology_tip']='Ativação de elementos';
$ec_lang['lpn_alt_cat_initial']='Configurações iniciais';
$ec_lang['lpn_alt_cat_constituent']='Constituinte';
$ec_lang['lpn_alt_cat_fireflow']='Vazão de incêndio';
$ec_lang['lpn_alt_cat_energy']='Custo de energia';
$ec_lang['lpn_alt_cat_text']='Texto';
$ec_lang['lpn_alt_cat_presentation']='Apresentação';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Teste de vazão: Estático';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Calibração do teste de vazão para uma rede de projeto com vazão 0. Neste cenário, defina a demanda em todas as junções como 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Teste de vazão: Intermediário';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Calibração do teste de vazão para uma rede de projeto na primeira vazão reportada. Neste cenário, defina a demanda na junção com vazão como a primeira vazão medida, e a demanda em todas as outras junções como 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Teste de vazão: Máximo';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Calibração do teste de vazão para uma rede de projeto na vazão máxima reportada. Neste cenário, defina a demanda na junção com vazão como a vazão máxima medida, e a demanda em todas as outras junções como 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Dia médio';
$ec_lang['lpn_scenario_preset_average_day_tip']='Multiplicador de demanda 1: toda demanda como inserida, que é tomada como a demanda do dia médio.';
$ec_lang['lpn_scenario_preset_max_day']='5. Dia máximo';
$ec_lang['lpn_scenario_preset_mult_tip']='Multiplicador de demanda {mult} vezes o dia médio, um valor provisório. A maioria dos sistemas fica entre {lo} e {hi} (National Research Council, 2006). Defina o valor do sistema que está sendo modelado em Configurações, Cálculo, Hidráulica, Multiplicador de demanda.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Hora de pico';
$ec_lang['lpn_delete_drops_overrides']='Excluir este elemento também exclui seus valores individuais de cenário ({n}). Continuar?';
$ec_lang['lpn_push_base_only']='Esta ação altera o desenho em si, então só pode ser feita em {base}. Mude para {base} e tente novamente.';
$ec_lang['lpn_field_active']='Ativo?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Desmarque esta caixa para deixar o elemento no desenho, mas fora da rede: ele é desenhado em cinza e o solucionador o ignora. Em um cenário, é assim que um tubo é ativado ou desativado.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Expoente do emissor';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='O expoente na equação de emissor do EPANET para aspersores e vazamentos: vazão = coeficiente x pressão elevada a este expoente. Afeta os resultados apenas em nós com coeficiente de emissor.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Ler o DEM';
$ec_lang['lpn_elev_dem_sample_tip']='Lê a elevação do DEM neste nó e a mostra abaixo. Nada na caixa Elevação é alterado. A resolução horizontal do DEM é de cerca de 30 m para a maior parte da Terra, e mais fina onde existem dados melhores.';
$ec_lang['lpn_elev_dem_use']='Usar o DEM';
$ec_lang['lpn_elev_dem_use_tip']='Coloca a elevação do DEM neste nó na caixa Elevação acima, substituindo o que está lá. Ele lê o DEM primeiro, se ainda não tiver sido lido. Um Desfazer a restaura.';
$ec_lang['lpn_elev_dem_none']='O DEM não tem elevação para este nó.';
$ec_lang['lpn_elev_dem_said']='Elevação do DEM do Mapbox: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Origem da elevação';
$ec_lang['lpn_settings_elev_source_tip']='Precisão do DEM do Mapbox em 2026, horizontal e depois vertical: 1–10 m e menos de 1 m nos EUA, 2–10 m e 1–3 m na Europa e no Japão, 30 m e 10–16 m globalmente, e 90 m e mais de 16 m nos polos.';
$ec_lang['lpn_settings_elev_source_typed']='Valor digitado';
$ec_lang['lpn_settings_elev_source_dem']='DEM do Mapbox';
$ec_lang['lpn_settings_accuracy']='Precisão';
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
$ec_lang['lpn_settings_default_is']='O padrão é {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Limite de convergência que o solucionador deve atingir antes de parar, medido como a variação total da vazão de uma tentativa para a próxima, dividida pela vazão total nos trechos. Um número menor é mais exato e demora mais.';
$ec_lang['lpn_settings_specific_gravity']='Densidade relativa';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Máximo de tentativas';
$ec_lang['lpn_settings_trials_tip']='Número máximo de tentativas antes que o solucionador pare em uma rede que não converge.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Se não convergir';
$ec_lang['lpn_settings_unbalanced_tip']='Ação para uma rede que esgotou suas tentativas e ainda não convergiu. Permitir tentativas extras costuma alcançar a convergência. Parar informa a última tentativa como está, o que não é uma solução.';
$ec_lang['lpn_settings_unbalanced_continue']='Permitir tentativas extras';
$ec_lang['lpn_settings_unbalanced_stop']='Parar e informar a última tentativa';
$ec_lang['lpn_settings_unbalanced_trials']='Tentativas extras antes de informar';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Número de tentativas adicionais permitidas depois que o máximo acima é esgotado, antes que a última tentativa seja informada.';
$ec_lang['lpn_settings_head_error']='Limite de erro de carga';
$ec_lang['lpn_settings_head_error_tip']='Um teste adicional que o solucionador precisa passar antes de parar: o maior erro de carga restante em qualquer trecho. Zero significa não aplicar este teste.';
$ec_lang['lpn_settings_flow_change']='Limite de variação de vazão';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Um teste adicional que o solucionador precisa passar antes de parar: a maior variação na vazão de qualquer trecho de uma tentativa para a próxima. Zero significa não aplicar este teste.';
$ec_lang['lpn_settings_damp_limit']='Amortecimento começa em';
$ec_lang['lpn_settings_damp_limit_tip']='A precisão na qual o solucionador começa a dar passos menores, o que pode ajudar uma rede oscilante a convergir. Zero significa que o solucionador nunca amortece.';
$ec_lang['lpn_settings_option_unset']='Não informado';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Um único fator aplicado a todas as demandas da rede de uma vez. Cada cenário pode ter o seu próprio, então dia médio, dia máximo ou hora de pico podem ser criados alterando apenas esta configuração.';
$ec_lang['lpn_settings_engine_native']='Usar o solucionador integrado sempre que possível';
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
$ec_lang['lpn_settings_engine_native_tip']='Marque para usar o solucionador integrado. Caso contrário, é usado o solucionador do EPANET da EPA dos EUA. O solucionador integrado resolve toda rede que a página monta, inclusive uma simulação de período estendido e uma análise EPANET-MSX, e a barra de status informa qual solucionador foi usado. Um dado de entrada que o EPANET não aceita também não é aceito pelo solucionador integrado, e a barra de status o informa. Na primeira vez que o solucionador do EPANET é usado, cerca de 650 KB são baixados e depois mantidos neste dispositivo.';
$ec_lang['lpn_engine_loading']='Carregando o solucionador do EPANET…';
$ec_lang['lpn_engine_failed']='Não foi possível carregar o solucionador do EPANET. Mostrando o solucionador integrado em vez disso.';
$ec_lang['lpn_engine_failed_why']='{reason} Mostrando o solucionador integrado no lugar.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Este desenho indica uma unidade que esta página não oferece: {unit}. Todos os valores são mantidos e exibidos exatamente como importados, e nada foi alterado. Nada pode ser calculado até que a unidade seja oferecida, porque seu fator de conversão é desconhecido.';
$ec_lang['lpn_engine_manning_note']='Nota: com rugosidade de Manning, o EPANET arredonda a constante da equação de Manning, então a perda de carga fica cerca de 0,6% menor que a da forma exata.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='O solucionador EPANET não aceitou esta rede, então ela não foi executada.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Mensagem do solucionador do EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='Os números na tela vieram do solucionador integrado em vez disso.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='A execução do EPANET falhou em {time}, por isso não tem resultados. O relatório de Execução explica o motivo.';
$ec_lang['lpn_time_stat_stopped']='{statistic} não mostrada: a execução parou antes do fim do período.';
$ec_lang['lpn_time_stopped_no_quality']='Nenhum resultado de qualidade da água foi calculado, porque a análise de qualidade começa depois que a execução hidráulica termina.';
$ec_lang['lpn_energy_stopped']='A execução do EPANET parou antes do fim do período, por isso nenhum resultado de energia das bombas foi calculado.';
$ec_lang['lpn_time_run_stopped_kept']='A execução do EPANET parou em {time}. Os resultados são mostrados até {solved}, o último período que ela resolveu, e nenhum é mostrado depois dele. O relatório de Execução explica o motivo.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='O EPANET havia fechado {link} e depois não conseguiu resolver para {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='O tanque {tank} estava cheio, então o EPANET havia fechado {link} para impedir a entrada de água nele, e depois não conseguiu resolver para {nodes}. Isso pode ocorrer quando um tanque cheio não tem água saindo dele, como quando toda demanda é zero. Uma demanda ligeiramente acima de zero, ou um nível de tanque ligeiramente abaixo do máximo, evita isso.';
$ec_lang['lpn_time_run_cut_off_empty']='O tanque {tank} estava vazio, então o EPANET havia fechado {link} para impedir que ele se esvaziasse mais, e depois não conseguiu resolver para {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='Os números na tela vieram do solucionador integrado. Ele resolve um momento de cada vez, então esta é a rede apenas em {time}, com cada tanque no seu nível inicial.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Estes controles citam um elemento que não está mais neste projeto, então foram deixados de fora: {ids}';
$ec_lang['lpn_control_unreadable_note']='Estes controles não puderam ser lidos, então foram deixados de fora: {ids}';
$ec_lang['lpn_control_inactive_note']='Estes controles se referem a um elemento que está inativo neste cenário, então são ignorados na execução dele: {ids}';
$ec_lang['lpn_rule_inactive_note']='Estas regras se referem a um elemento que está inativo neste cenário, então são ignoradas na execução dele: {ids}';
$ec_lang['lpn_rule_dangling_note']='Estas regras indicam um elemento que não está mais neste projeto, então foram ignoradas nesta execução: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Estas regras não puderam ser lidas, então foram ignoradas nesta execução: {ids}';
$ec_lang['lpn_settings_text_size']='Tamanho do texto (pixels)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Tamanho do símbolo (pixels)';
$ec_lang['lpn_settings_link_width']='Espessura da linha do trecho (pixels)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Setas de direção de vazão';
$ec_lang['lpn_settings_show_arrows_tip']='Desenha uma seta em cada tubo mostrando para onde a água está correndo. As setas aparecem depois de uma execução, e desativá-las deixa os resultados inalterados.';
$ec_lang['lpn_settings_align_labels']='Alinhar rótulos dos trechos com os trechos';
$ec_lang['lpn_settings_readability_bias']='Virar um rótulo de cabeça para baixo quando ele inclinar mais que este número de graus à esquerda da vertical';
$ec_lang['lpn_settings_readability_bias_tip']='Vira um rótulo para mantê-lo na posição correta quando ele inclinar mais que este número de graus à esquerda da vertical.';
$ec_lang['lpn_settings_mask_labels']='Fundo sólido atrás dos rótulos';
$ec_lang['lpn_settings_text_halo']='Largura do contorno do texto (porcentagem do tamanho do texto)';
$ec_lang['lpn_settings_text_halo_tip']='Largura do contorno sólido atrás do texto do mapa, como porcentagem do tamanho do texto. Vale quando Fundo sólido atrás dos rótulos está ativado.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Alinhar linhas de chamada a ângulos fixos';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Mostrar rótulos com zoom até esta largura do mapa ou menos';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Os rótulos são desenhados somente enquanto a visualização do mapa tiver esta largura ou menos. Deixe a caixa vazia para desenhá-los em qualquer zoom. Digite 0 para nunca desenhar um rótulo, em nenhum zoom.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Sempre mostrar';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Impedir que os nós escalem maiores que {n} vezes o comprimento do {p} percentil do tubo';
$ec_lang['lpn_settings_symbol_cap_tip']='As junções deixam de manter seu tamanho na tela quando seu diâmetro no mapa chegaria a este número de vezes o comprimento do tubo neste percentil de todos os comprimentos de tubo da rede. Além desse ponto no mapa, junções, tubos e outros símbolos encolhem na tela conforme você reduz o zoom. Reservatórios e tanques são a exceção e mantêm seu tamanho na tela em qualquer zoom.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Opacidade do símbolo (0 a 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Opacidade da imagem de fundo (0 a 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Estilo do mapa base';
$ec_lang['lpn_basemap_style_normal']='Normal';
$ec_lang['lpn_basemap_style_muted']='Suavizado';
$ec_lang['lpn_basemap_style_faded']='Esmaecido';
$ec_lang['lpn_basemap_style_grayscale']='Tons de cinza';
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
$ec_lang['lpn_settings_legend_position']='Posição da legenda de rótulos';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Nenhuma';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Desligado';
$ec_lang['lpn_settings_legend_top_left']='Superior esquerda';
$ec_lang['lpn_settings_legend_top_right']='Superior direita';
$ec_lang['lpn_settings_legend_middle_left']='Meio esquerda';
$ec_lang['lpn_settings_legend_middle_right']='Meio direita';
$ec_lang['lpn_settings_legend_bottom_left']='Inferior esquerda';
$ec_lang['lpn_settings_legend_bottom_right']='Inferior direita';
$ec_lang['lpn_settings_color_node_field']='Cor do nó';
$ec_lang['lpn_settings_color_link_field']='Cor do tubo';
$ec_lang['lpn_settings_color_ramp']='Esquema de cores';
$ec_lang['lpn_settings_color_credits']='Créditos';
$ec_lang['lpn_color_ramp_epanet']='Azul a vermelho (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Roxo a amarelo (mais fácil de distinguir uma cor da outra)';
$ec_lang['lpn_color_ramp_gray']='Cinza claro a escuro';
$ec_lang['lpn_settings_color_reverse']='Inverter a ordem das cores';
$ec_lang['lpn_color_none']='Sem cor';
$ec_lang['lpn_settings_color_key_position']='Posição da legenda de cores';
$ec_lang['lpn_settings_color_breaks']='Limites das faixas de cor';
$ec_lang['lpn_settings_color_equal_intervals']='Intervalos iguais';
$ec_lang['lpn_settings_color_equal_counts']='Contagens iguais';
$ec_lang['lpn_settings_color_no_values']='Ainda não há valores para usar. Resolva a rede primeiro.';
$ec_lang['lpn_confirm_restore_defaults']='Redefinir todas as configurações (prefixos de ID, valores iniciais, configurações do solucionador, aparência do mapa, posição da legenda e rótulos visíveis) para os valores originais? Sua rede não é alterada. As configurações pertencem ao projeto aberto, então seus outros projetos mantêm as próprias.';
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
$ec_lang['lpn_settings_wipe_btn']='Apagar tudo nesta página';
$ec_lang['lpn_confirm_wipe']='Excluir TUDO que foi salvo para esta página — todos os projetos, todas as imagens de fundo, todas as configurações e suas escolhas de unidades — e recarregar a página como um visitante totalmente novo veria? Isso não pode ser desfeito.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Copie este link:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Tempo';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Duração total da simulação';
$ec_lang['lpn_time_hyd_step']='Passo de tempo hidráulico';
$ec_lang['lpn_time_pattern_step']='Passo de tempo do padrão';
$ec_lang['lpn_time_pattern_start']='Horário de início do padrão';
$ec_lang['lpn_time_report_step']='Passo de tempo do relatório';
$ec_lang['lpn_time_report_start']='Horário de início do relatório';
$ec_lang['lpn_time_clock_start']='Horário do relógio no início';
$ec_lang['lpn_time_statistic']='Estatística';
$ec_lang['lpn_time_stat_none']='Nenhuma';
$ec_lang['lpn_time_stat_averaged']='Média';
$ec_lang['lpn_time_stat_minimum']='Mín.';
$ec_lang['lpn_time_stat_maximum']='Máx.';
$ec_lang['lpn_time_stat_range']='Amplitude';
$ec_lang['lpn_time_clock_day']='Dia {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Escreva um horário como horas e minutos, como 2:30. Um número simples significa horas, então 8 é oito horas. Meia hora é 0:30.';
$ec_lang['lpn_time_running']='Executando a simulação de período estendido.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='O download do solucionador do EPANET falhou. Recarregue a página para tentar de novo; um firewall, um proxy ou uma extensão do navegador pode estar bloqueando-o.';
$ec_lang['lpn_time_engine_start_failed']='O navegador se recusou a iniciar o solucionador do EPANET. O WebAssembly pode estar desativado por uma configuração de segurança ou por uma extensão.';
$ec_lang['lpn_time_engine_run_failed']='A execução do EPANET falhou. Isso é um defeito desta página; use o link {wrong} para relatá-lo.';
$ec_lang['lpn_time_slider']='Tempo';
$ec_lang['lpn_time_no_period']='Este projeto não tem simulação de período estendido definida, então há apenas um momento para mostrar. Defina uma Duração total da simulação em Configurações, Cálculo, Tempo para executar uma simulação de período estendido.';
$ec_lang['lpn_time_first']='Ir para o início';
$ec_lang['lpn_time_prev']='Voltar um passo';
$ec_lang['lpn_time_play']='Reproduzir';
$ec_lang['lpn_time_play_tip']='Reproduzir animação';
$ec_lang['lpn_time_pause_tip']='Pausar animação';
$ec_lang['lpn_time_pause']='Pausar';
$ec_lang['lpn_time_next']='Avançar um passo';
$ec_lang['lpn_time_last']='Ir para o fim';
$ec_lang['lpn_time_tank']='Tanque';
$ec_lang['lpn_time_level']='Nível de água';
$ec_lang['lpn_time_run']='Executar';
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
$ec_lang['lpn_time_run_done']='A execução terminou. Horários de relatório: {frames}. Tempo gasto: {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Não mostrar esta caixa novamente';
$ec_lang['lpn_settings_runbox']='Mostrar a caixa de progresso da execução';
$ec_lang['lpn_settings_runbox_tip']='Uma caixa que informa o andamento e o resultado de uma execução. Com ela desligada, uma execução concluída diz a mesma coisa na linha de status por alguns segundos. Esta é uma configuração deste navegador, não do projeto.';
$ec_lang['lpn_time_run_failed']='A execução não terminou, então não há resultados para os horários posteriores.';
$ec_lang['lpn_time_run_report']='Execução: relatório';
$ec_lang['lpn_time_run_report_copied']='Copiado';
$ec_lang['lpn_time_run_report_tip']='O relatório que o EPANET escreveu para a última execução, literalmente: se convergiu e quaisquer avisos. O texto é produzido pelo solucionador do EPANET, não por esta página.';

$ec_lang['lpn_time_speed']='Velocidade de reprodução';
$ec_lang['lpn_time_speed_tip']='A velocidade com que a simulação é reproduzida.';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Pesquisar configurações';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Digite uma ou várias palavras para ver as configurações que mencionam todas elas.';
$ec_lang['lpn_settings_no_match']='Nenhuma configuração menciona essa palavra.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Largura da lista da seção Configurações';
$ec_lang['lpn_rpane_empty']='Nada está fixado aqui ainda. Tudo o que pertence ao projeto inteiro está em Configurações.';
$ec_lang['lpn_time_settings_open']='Configurações de tempo';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Visualização';
$ec_lang['lpn_settings_sec_assets']='Elementos';
$ec_lang['lpn_settings_sec_calculation']='Cálculo';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Cliente';
$ec_lang['lpn_labels_customer_note']='Um rótulo de cliente mostra os valores escolhidos aqui. É desenhado no mesmo tamanho de texto que todos os outros rótulos do mapa.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Os rótulos de cliente são desenhados somente enquanto a visualização do mapa tiver esta largura ou menos. Deixe a caixa em branco para desenhá-los em qualquer zoom. Informe 0 para nunca desenhar um rótulo de cliente, em nenhum zoom. Isso não tem efeito se for maior que a configuração semelhante para todos os rótulos.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Usar a visualização atual';
$ec_lang['lpn_settings_page']='Página';
$ec_lang['lpn_saved_project']='Salvo com o projeto';
$ec_lang['lpn_saved_browser']='Salvo neste navegador';
$ec_lang['lpn_saved_session']='Não salvo';
$ec_lang['lpn_settings_hydraulics']='Hidráulica';
$ec_lang['lpn_settings_quality']='Qualidade da água';
$ec_lang['lpn_settings_quality_track']='Parâmetro de qualidade';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Escolha o que a execução deve acompanhar ao longo dos trechos: há quanto tempo a água está no sistema, de onde ela veio, ou um produto químico que reage enquanto viaja. Só o produto químico precisa de coeficientes.';
$ec_lang['lpn_settings_quality_source']='Nó de rastreamento';
$ec_lang['lpn_settings_quality_source_tip']='O nó cuja água é rastreada. Todo outro nó então mostra a parcela de sua água que veio desse nó.';
$ec_lang['lpn_quality_none']='Nenhum';
$ec_lang['lpn_quality_trace']='Rastreamento de fonte';
$ec_lang['lpn_quality_chemical']='Um produto químico que reage';
$ec_lang['lpn_quality_needs_run']='A qualidade da água é transportada pelos trechos conforme a água viaja, então precisa de uma simulação de período estendido: o motor EPANET e uma duração total da simulação. Defina uma Duração total da simulação em Tempo, depois pressione o botão Executar.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Produto químico';
$ec_lang['lpn_quality_chemical_name_tip']='O produto químico rastreado, por exemplo Cloro. Deixe em branco para usar o rótulo padrão do EPANET, Chemical. Aparece nos relatórios, mas não é usado nos cálculos.';
$ec_lang['lpn_quality_mass_units']='Unidades de massa';
$ec_lang['lpn_quality_mass_units_tip']='A parte de unidades da entrada de qualidade, entre as duas opções do EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Tolerância de qualidade';
$ec_lang['lpn_quality_tolerance_tip']='Diferença de concentração abaixo da qual o EPANET trata duas parcelas de água vizinhas como uma só. Em branco usa o padrão do EPANET, 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Concentração de {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Concentração média de {chemical}';
$ec_lang['lpn_quality_initial']='Qualidade inicial';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Quantidade do produto químico neste nó quando a execução começa. Um reservatório mantém este valor durante toda a execução, que é como o residual que sai de uma estação de tratamento costuma ser indicado. Em branco significa 0.';
$ec_lang['lpn_result_concentration']='Concentração';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Quantidade do produto químico restante neste ponto após o transporte e a reação. As unidades são as informadas com o nome do produto químico em Configurações, Cálculo, Qualidade da água.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Tipo de fonte';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Que tipo de dosagem de fonte de produto químico é aplicada aqui com base no valor de Qualidade da fonte? Fonte de concentração usa o valor como uma concentração aplicada à vazão externa de entrada (reservatório ou demanda negativa). Reforço de massa adiciona uma vazão mássica fixa por minuto à água que entra no nó vinda de outros pontos da rede. Reforço de ponto de ajuste garante que a concentração que sai do nó não seja menor que o valor. Fonte de reforço proporcional à vazão adiciona uma concentração fixa à resultante da mistura de toda a vazão de entrada no nó vinda de outros pontos da rede';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Nenhum';
$ec_lang['lpn_source_type_concen']='Concentração';
$ec_lang['lpn_source_type_mass']='Reforço de massa';
$ec_lang['lpn_source_type_setpoint']='Reforço de ponto de ajuste';
$ec_lang['lpn_source_type_flowpaced']='Reforço proporcional à vazão';
$ec_lang['lpn_source_quality']='Qualidade da fonte';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Intensidade da dose. Para todos os tipos, exceto o reforço de massa, é uma concentração, nas unidades indicadas junto ao produto químico em Configurações, Cálculo, Qualidade da água; para um reforço de massa é uma vazão mássica por minuto. Em branco significa nenhuma fonte de produto químico, funcionalmente equivalente a 0.';
$ec_lang['lpn_source_pattern']='Padrão da fonte';
$ec_lang['lpn_source_pattern_tip']='Um padrão de tempo que ajusta a dose ao longo da execução, para uma dose que não é constante. Nenhum padrão significa que a dose é a mesma em cada instante.';
$ec_lang['lpn_mixing_model']='Modelo de mistura';
$ec_lang['lpn_mixing_model_tip']='Modelo de como a água que já está neste tanque se mistura com a vazão que entra. A mistura completa mistura toda a vazão que entra, instantaneamente, com o volume inteiro do tanque. A mistura em dois compartimentos preenche primeiro uma zona de entrada e passa o excedente à zona principal. O fluxo em pistão FIFO descarrega a água na ordem em que chegou. O fluxo em pistão LIFO a empilha, então a última água que entra é a primeira a sair. A escolha afeta a idade da água e o residual, não a pressão nem a vazão.';
$ec_lang['lpn_mixing_mixed']='Mistura completa';
$ec_lang['lpn_mixing_2comp']='Mistura em dois compartimentos';
$ec_lang['lpn_mixing_fifo']='Fluxo em pistão FIFO';
$ec_lang['lpn_mixing_lifo']='Fluxo em pistão LIFO';
$ec_lang['lpn_mixing_fraction']='Fração de mistura';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='A parte do volume do tanque que a zona de entrada ocupa, entre 0 e 1. Só a mistura em dois compartimentos a usa. Em branco significa que o tanque inteiro é a zona de entrada.';
$ec_lang['lpn_reaction_bulk']='Coeficiente de reação no corpo da água';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Reação no corpo da água (veja a Ajuda do EPANET), usada em cada trecho e tanque que não tem a sua própria. Um número negativo decai o produto químico e um positivo o aumenta. Em branco significa nenhuma reação no corpo da água.';
$ec_lang['lpn_reaction_wall']='Coeficiente de reação na parede';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Reação na parede do trecho (veja a Ajuda do EPANET), usada em cada trecho sem valor informado. Um número negativo decai o produto químico. Em branco significa nenhuma reação na parede.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Reação no corpo da água (veja a Ajuda do EPANET). Um número negativo decai o produto químico e um positivo o aumenta. Em branco significa usar o coeficiente definido para toda a rede em Configurações, Cálculo, Qualidade da água.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Reação na água contida neste tanque, como uma taxa em 1/dia. Um número negativo decai o produto químico e um positivo o aumenta. A água permanece em um tanque muito mais tempo do que em qualquer trecho, então é aqui que um residual costuma se perder. Em branco significa usar o coeficiente de reação no corpo da água definido para toda a rede em Configurações, Cálculo, Qualidade da água.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Reação no corpo';
$ec_lang['lpn_reaction_wall_short']='Reação na parede';
$ec_lang['lpn_reaction_tank_short']='Reação';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/dia';
$ec_lang['lpn_reaction_day']='dia';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Ordem de reação na massa líquida';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='O expoente ao qual a concentração é elevada para a reação no corpo d\'água. Qualquer número real é permitido. 1 é o valor padrão e é usado na maioria das modelagens de decaimento de cloro. 0 torna a taxa independente da quantidade de produto químico presente.';
$ec_lang['lpn_reaction_order_tank']='Ordem de reação no tanque';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='O expoente ao qual a concentração é elevada para a reação na água contida em um tanque, separado da ordem de reação no corpo da água para que um tanque possa reagir em uma ordem diferente da dos tubos. Qualquer número real é permitido, e 1 é o padrão. O EPANET o indica como ORDER TANK em um arquivo e não tem entrada para ele na interface do EPANET.';
$ec_lang['lpn_reaction_order_wall']='Ordem de reação na parede';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 significa que a reação na parede ocorre de acordo com o(s) coeficiente(s) informado(s). 0 significa que não ocorre. Isto é uma chave de ligar e desligar. O valor padrão é 1.';
$ec_lang['lpn_reaction_order_zero']='0, ordem zero';
$ec_lang['lpn_reaction_order_first']='1, primeira ordem';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Potencial limitante';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Uma concentração para a qual o produto químico se move, em vez de decair até zero ou crescer sem fim. A reação desacelera à medida que a água se aproxima dela e para ali. Use unidades consistentes. Sem limite se deixado em branco.';
$ec_lang['lpn_reaction_rough_corr']='Correlação com a rugosidade';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Correlaciona a reação na parede com a própria rugosidade de cada trecho, de modo que um trecho mais rugoso reaja mais rápido. Quando definida, um coeficiente de parede é calculado para cada trecho a partir da rugosidade desse trecho, e o coeficiente de parede único acima deixa de ser usado. Não é usada se deixada em branco.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Este aplicativo não oferece sugestões de coeficiente de reação. Não há um teste padrão para isso, e os valores de campo publicados para o mesmo tipo de água diferem por um fator de dez. Digite um valor que você tenha medido ou possa citar, ou deixe as caixas em branco para um produto químico que não reage.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Energia';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Relatórios';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Execução';
$ec_lang['lpn_energy_title']='Bombas: relatório de energia';
$ec_lang['lpn_energy_menu']='Energia das bombas';
$ec_lang['lpn_energy_efficiency']='Eficiência da bomba (porcentagem)';
$ec_lang['lpn_energy_efficiency_tip']='A eficiência do fio à água usada em cada bomba que não tem uma curva de eficiência própria. O EPANET usa 75 por cento quando nada é indicado.';
$ec_lang['lpn_energy_price']='Preço da energia';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Quanto custa um quilowatt-hora. Aplica-se a cada bomba que não tem um preço próprio. Em branco significa 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Quanto custa um quilowatt-hora nesta bomba. Em branco significa usar o preço definido para toda a rede em Configurações, Energia.';
$ec_lang['lpn_energy_price_pattern']='Padrão de preço';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Um padrão que multiplica o preço em cada instante do padrão, que é como uma tarifa fora de ponta é especificada. Deixe em branco para preço constante durante toda a execução.';
$ec_lang['lpn_energy_demand_charge']='Tarifa de demanda de pico';
$ec_lang['lpn_energy_demand_charge_tip']='Por kW, para a carga de pico exigida pelas bombas';
$ec_lang['lpn_energy_currency']='Moeda';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Texto impresso ao lado de cada valor de custo. É apenas um rótulo; use uma única moeda em todo o projeto.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Este aplicativo não oferece sugestões de preço. Quanto a energia custa depende da concessionária, do país, da hora e do ano.';
$ec_lang['lpn_energy_needs_run']='Energia das bombas é potência integrada ao longo da execução, então precisa de uma simulação de período estendido: o motor EPANET e uma duração total da simulação. Defina uma Duração total da simulação em Configurações, Cálculo, Tempo, pressione o botão Executar, depois abra Água, Relatórios, Energia das bombas.';
$ec_lang['lpn_energy_no_pumps']='Esta rede não tem bombas, então não há nada consumindo energia.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Cenários: comparação';
$ec_lang['lpn_scncmp_menu_tip']='Uma tabela de cenários com o número de valores individuais, a menor pressão e a maior velocidade de cada um, e uma tabela de resultados por elemento que pode ser copiada para uma planilha';
$ec_lang['lpn_scncmp_running']='Resolvendo todos os cenários…';
$ec_lang['lpn_scncmp_empty']='Nada foi desenhado ainda, então não há nada para resolver.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Maior velocidade';
$ec_lang['lpn_scncmp_same']='Igual em todos os cenários';
$ec_lang['lpn_scncmp_period_note']='Onde um cenário tem duração total, sua menor pressão e sua maior velocidade são os extremos da rede inteira, no horário mostrado.';
$ec_lang['lpn_scncmp_current']='(aberto no momento)';
$ec_lang['lpn_scncmp_note']='Cada cenário é resolvido a partir de uma cópia do desenho. Nada aqui altera o projeto, e o cenário em que você está trabalhando permanece como estava.';
$ec_lang['lpn_energy_over']='Para simulação de período estendido de {time}';
$ec_lang['lpn_energy_col_pump']='Bomba';
$ec_lang['lpn_energy_col_running']='% da execução';
$ec_lang['lpn_energy_col_effic']='Efic.';
$ec_lang['lpn_energy_col_avg_kw']='kW médio';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='A potência média usada quando esta bomba estava em funcionamento. Não é uma média sobre os períodos ociosos, para que uma bomba que ficou ociosa durante boa parte da simulação de período estendido ainda reporte a potência que usou enquanto funcionou.';
$ec_lang['lpn_energy_col_peak_kw']='kW de pico';
$ec_lang['lpn_energy_col_cost']='Custo';
$ec_lang['lpn_energy_total_kwh']='Energia usada';
$ec_lang['lpn_energy_total_energy_cost']='Custo da energia';
$ec_lang['lpn_energy_peak_kw']='Uso de potência de pico';
$ec_lang['lpn_energy_total_demand_charge']='Custo da demanda de pico';
$ec_lang['lpn_energy_total_cost']='Custo total';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Mudanças de estado';
$ec_lang['lpn_reports_status_tip']='Tabela cronológica das mudanças de estado lidas dos passos de tempo do EPANET da última simulação de período estendido: bombas e válvulas abrindo ou fechando, tanques enchendo, esvaziando, ficando cheios ou secando, e passos que não convergiram totalmente.';
$ec_lang['lpn_status_title']='Status: mudanças';
$ec_lang['lpn_status_needs_run']='O relatório de mudanças de estado lista o que mudou durante uma simulação de período estendido. Defina uma Duração total da simulação em Configurações, Cálculo, Tempo, pressione Calcular e depois abra Água, Relatórios, Mudanças de estado.';
$ec_lang['lpn_status_empty']='Nada mudou de estado durante esta execução.';
$ec_lang['lpn_status_col_event']='Evento';
$ec_lang['lpn_status_opened']='{type} {id} agora aberto';
$ec_lang['lpn_status_closed']='{type} {id} agora fechado';
$ec_lang['lpn_status_filling']='{type} {id} agora enchendo';
$ec_lang['lpn_status_emptying']='{type} {id} agora esvaziando';
$ec_lang['lpn_status_full']='{type} {id} agora cheio';
$ec_lang['lpn_status_dry']='{type} {id} agora vazio';
$ec_lang['lpn_status_no_converge']='A solução hidráulica nesta etapa não convergiu totalmente; os números mostrados são da sua última iteração.';
$ec_lang['lpn_status_note']='Lido da mesma execução de período estendido que o painel Tabelas e o Relatório completo. Somente uma mudança é listada, não cada etapa.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Completo';
$ec_lang['lpn_reports_full_tip']='Tabela de todos os nós e trechos em cada passo de tempo do relatório da última execução';
$ec_lang['lpn_full_title']='Relatório completo';
$ec_lang['lpn_full_needs_run']='O relatório completo lista cada nó e cada trecho em cada passo de tempo do relatório. Clique em Calcular e depois abra Água, Relatórios, Completo.';
$ec_lang['lpn_full_note']='Uma linha por nó ou trecho por passo de tempo do relatório, nas unidades mostradas no painel Tabelas. Uma célula fica em branco onde o nó ou trecho não tem tal grandeza. Baixar, copiar ou imprimir leva todos os passos de tempo; a tabela abaixo mostra um de cada vez.';
$ec_lang['lpn_full_step_label']='Horário';
$ec_lang['lpn_full_download_csv']='Baixar CSV';
$ec_lang['lpn_full_print']='Imprimir relatório';
$ec_lang['lpn_full_col_time']='Tempo (hr)';
$ec_lang['lpn_full_col_type']='Tipo';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Concentração';
$ec_lang['lpn_quality_named_concentration_short']='Concentração de {chemical}';
$ec_lang['lpn_full_row_count']='Linhas ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Calibração';
$ec_lang['lpn_reports_calib_tip']='Compara dados medidos em campo, de um arquivo de calibração, com a última execução: estatísticas, um gráfico de correlação e comparações de médias.';
$ec_lang['lpn_calib_title']='Calibração: relatório';
$ec_lang['lpn_calib_param']='Parâmetro';
$ec_lang['lpn_calib_param_tip']='A grandeza que o arquivo de calibração mede. Um arquivo é mantido para cada parâmetro.';
$ec_lang['lpn_calib_load']='Carregar arquivo de calibração…';
$ec_lang['lpn_calib_load_tip']='Um arquivo de texto com um ID de local, um horário e um valor medido em cada linha. O horário é contado a partir do início da simulação, em horas decimais ou horas:minutos. Um ponto e vírgula inicia um comentário. Uma linha com apenas um horário e um valor pertence ao local acima dela.';
$ec_lang['lpn_calib_none']='Nenhum arquivo de calibração está carregado para este parâmetro.';
$ec_lang['lpn_calib_session']='Um arquivo de calibração é mantido somente nesta sessão. Ele não é salvo com o projeto nem neste dispositivo.';
$ec_lang['lpn_calib_file']='{file}: medições ({n}) em locais ({m}).';
$ec_lang['lpn_calib_units']='Os valores do arquivo são lidos nas unidades deste projeto: {unit}.';
$ec_lang['lpn_calib_missing']='Citados no arquivo, mas ausentes desta rede: {ids}.';
$ec_lang['lpn_calib_missing_count']='Medições ignoradas porque o local não está nesta rede: {n}.';
$ec_lang['lpn_calib_bad_lines']='Linhas que não puderam ser lidas, ignoradas: {lines}';
$ec_lang['lpn_calib_outside']='Medições fora dos horários reportados por esta execução, ignoradas: {n}.';
$ec_lang['lpn_calib_no_value']='Medições sem valor calculado no seu horário, ignoradas: {n}.';
$ec_lang['lpn_calib_single']='Esta é uma execução de período único, então cada medição é comparada com o seu único resultado, qualquer que seja o horário indicado no arquivo.';
$ec_lang['lpn_calib_needs_run']='Ainda não há resultados para comparar. O relatório é preenchido depois que a rede for calculada.';
$ec_lang['lpn_calib_no_pairs']='Nenhuma medição pôde ser comparada, então não há nada para traçar.';
$ec_lang['lpn_calib_tab_stats']='Estatísticas';
$ec_lang['lpn_calib_tab_corr']='Gráfico de correlação';
$ec_lang['lpn_calib_tab_means']='Comparação de médias';
$ec_lang['lpn_calib_col_location']='Local';
$ec_lang['lpn_calib_col_n']='Nº obs.';
$ec_lang['lpn_calib_col_obs_mean']='Média observada';
$ec_lang['lpn_calib_col_sim_mean']='Média calculada';
$ec_lang['lpn_calib_col_mean_err']='Erro médio';
$ec_lang['lpn_calib_col_mean_err_tip']='A média das diferenças absolutas entre cada valor observado e o valor calculado no mesmo horário.';
$ec_lang['lpn_calib_col_rms_err']='Erro RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='Raiz do erro quadrático médio: a raiz quadrada da média dos quadrados das diferenças entre os valores observados e calculados.';
$ec_lang['lpn_calib_network']='Rede';
$ec_lang['lpn_calib_corr_means']='Correlação entre as médias: {r}';
$ec_lang['lpn_calib_corr_none']='Correlação entre as médias: exige pelo menos dois locais cujas médias sejam diferentes.';
$ec_lang['lpn_calib_axis_obs']='Observado: {q}';
$ec_lang['lpn_calib_axis_sim']='Calculado: {q}';
$ec_lang['lpn_calib_observed']='Observado';
$ec_lang['lpn_calib_computed']='Calculado';
$ec_lang['lpn_calib_point']='{id}, {time}: observado {o}, calculado {s}';
$ec_lang['lpn_calib_corr_note']='Cada ponto é uma medição. Quanto mais perto da linha diagonal estiverem os pontos, mais os valores calculados coincidem com os observados.';
$ec_lang['lpn_calib_ts_point']='Medido em {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Os anéis são valores medidos do arquivo de calibração.';
$ec_lang['lpn_energy_no_price']='Nenhum preço de energia está indicado, então todo custo aqui é zero. Defina um em Configurações, Energia.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Esta rede indica um preço de zero, então todo custo aqui é zero. Altere-o em Configurações, Energia.';
$ec_lang['lpn_energy_curve_note']='Estas bombas indicam uma curva de eficiência sem pontos: {ids}. Elas funcionaram na eficiência definida para toda a rede.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Descarte';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Nó e trecho';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Intervalos iguais';
$ec_lang['lpn_color_mode_quantile']='Quantil (contagem igual)';
$ec_lang['lpn_color_mode_jenks']='Quebras naturais (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Desvio padrão';
$ec_lang['lpn_color_mode_pretty']='Bonito (arredondado)';
$ec_lang['lpn_color_mode_log']='Logarítmico';
$ec_lang['lpn_color_mode_manual']='Manual';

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
$ec_lang['lpn_library_menu']='Bibliotecas';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Padrões';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Um padrão é uma lista de multiplicadores que se repete. Cada um vale para um intervalo do padrão, então 24 números em um intervalo de uma hora formam um dia que se repete. Uma demanda de 10 com um multiplicador de 1,5 é 15 naquele momento.';
$ec_lang['lpn_library_curves']='Curvas';
$ec_lang['lpn_library_curves_tip']='Carga ou eficiência da bomba em função da vazão, perda da válvula em função da vazão, ou volume do tanque em função da profundidade';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Uma curva pertence a um projeto, e uma bomba ou uma válvula indica qual usa nas suas próprias propriedades. Vários elementos podem usar a mesma curva, e editá-la aqui muda todos eles. Para uma curva de carga de bomba, a execução usa uma curva ajustada pelos pontos, como mostrado; para todo outro tipo, ela conecta os pontos com linhas retas, como mostrado.';
$ec_lang['lpn_library_curve_add']='Adicionar uma curva';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Tipo de curva';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Equação';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='A curva ajustada pelos pontos, e a linha desenhada no gráfico abaixo. Ela é calculada novamente cada vez que é mostrada e nunca é armazenada, e seus números estão nas unidades que a tabela acima mostra. O solucionador interno funciona com esta equação; o motor EPANET lê os próprios pontos.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Selecione uma ou duas colunas em uma planilha, copie-as e cole na primeira célula de destino. As linhas são adicionadas conforme necessário. Também é possível colar linhas copiadas diretamente de um arquivo EPANET, incluindo o nome da curva.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Remover este ponto';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Copiar pontos';
$ec_lang['lpn_library_curve_copy_tip']='Copia cada ponto como duas colunas, prontas para colar em uma planilha.';
$ec_lang['lpn_library_curve_copy_manual']='Copiar estes pontos';
$ec_lang['lpn_library_curve_used_by']='Elementos que usam esta curva';
$ec_lang['lpn_library_curve_unused']='Nada usa esta curva.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Esta curva é usada por elementos ({count}): {ids}. Atribua outra curva a eles primeiro, depois exclua esta.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Tipos de tubulação';
$ec_lang['lpn_library_pipetypes_tip']='Um tipo de tubulação é uma definição que vários trechos podem referenciar para seu diâmetro, rugosidade e coeficientes de reação. Editar a definição edita todo trecho que a usa.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Cada projeto tem uma biblioteca de tipos de tubo própria. Propriedades podem ficar em branco na definição de um tipo de tubo; por exemplo, um tipo de tubo pode especificar uma rugosidade e nenhum diâmetro. Os tipos de tubo são atribuídos aos tubos nas propriedades do tubo. Editar uma definição aqui altera todo tubo que a referencia.';
$ec_lang['lpn_library_pipetype_add']='Adicionar um tipo de tubulação';
$ec_lang['lpn_library_pipetype_blank_tip']='Propriedades em branco em uma definição de tipo de tubulação ficam para ser inseridas individualmente em cada trecho.';
$ec_lang['lpn_library_pipetype_used_by']='Trechos que usam este tipo';
$ec_lang['lpn_library_pipetype_unused']='Nada usa este tipo de tubulação.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Este tipo de tubulação é usado por trechos ({count}): {ids}. Desanexe-o deles antes de excluí-lo.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Tipo de tubulação';
$ec_lang['lpn_field_pipetype_tip']='O tipo de tubulação, na biblioteca do projeto, que este trecho usa. As propriedades incluídas no tipo de tubulação ficam desabilitadas para edição aqui. Desanexe o tipo de tubulação para habilitar a edição aqui.';
$ec_lang['lpn_pipetype_none']='Nenhum tipo de tubulação escolhido';
$ec_lang['lpn_pipetype_detach']='Desanexar do tipo de tubulação';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Copia para o próprio tubo os valores que este tubo lê do seu tipo e deixa de usar o tipo. Os valores do tubo não mudam agora, e a partir de agora esses valores são editados aqui.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Conexões';
$ec_lang['lpn_library_fittings_tip']='Conexões com coeficientes de perda localizada agrupadas em listas';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Cada projeto tem uma biblioteca de conexões própria. Uma lista de conexões tem conexões com uma quantidade para cada uma, e soma um único coeficiente de perda localizada. Tanto tubos quanto tipos de tubo podem se referir a uma lista.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='As conexões oferecidas aqui são as treze da Tabela 3.3 do manual do usuário do EPANET 2.2. Escolher uma copia seu coeficiente para a linha, onde ele pode ser alterado. Um coeficiente depende do tamanho e do fabricante da conexão, então trate a tabela como um ponto de partida, não como valores finais.';
$ec_lang['lpn_library_fittings_add']='Adicionar uma lista de conexões';
$ec_lang['lpn_library_fittings_used_by']='Trechos que usam esta lista de conexões';
$ec_lang['lpn_library_fittings_unused']='Nada usa esta lista de conexões.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Esta lista de conexões é usada por trechos ({count}): {ids}. Desanexe-a deles antes de excluí-la.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Bibliotecas…';
$ec_lang['lpn_library_import_tip']='Escolha outro arquivo de projeto e copie bibliotecas inteiras dele para este projeto. Qualquer nome já usado aqui é ignorado e listado, então nada que você já tem é alterado.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Escolha o que copiar de {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Cada biblioteca marcada é copiada por inteiro. Exclua depois o que não quiser, da mesma forma que exclui qualquer outro item.';
$ec_lang['lpn_library_import_go']='Importar';
$ec_lang['lpn_library_import_no_libraries']='Esse arquivo de projeto não tem bibliotecas para copiar.';
$ec_lang['lpn_library_import_heading']='Importado de {file}';
$ec_lang['lpn_library_import_added']='Copiado: {names}';
$ec_lang['lpn_library_import_conflict']='Ignorado, porque este projeto já tem um item com o mesmo nome: {names}. Nada aqui foi alterado. Renomeie um dos dois e importe novamente se quiser os dois.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Esse arquivo de projeto não tem nenhum destes para copiar.';
$ec_lang['lpn_library_import_curve_shape']='Estas curvas foram importadas exatamente como escritas no arquivo, e uma execução não pode usar uma delas até que sua primeira coluna cresça de cada ponto para o seguinte: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Estes tipos de tubo se referem a uma lista de conexões que este projeto não tem: {names}. Importe a biblioteca de conexões do mesmo arquivo para resolver essas referências.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Aviso: unidades incompatíveis. Serão importadas como estão. Não recomendado.';
$ec_lang['lpn_library_import_units_line']='{name}: este projeto mostra {mine}, o arquivo mostra {theirs}.';
$ec_lang['lpn_fitting_qty']='Quantidade';
$ec_lang['lpn_fitting_name']='Conexão';
$ec_lang['lpn_fitting_k']='Coeficiente';
$ec_lang['lpn_fitting_add']='Adicionar uma conexão';
$ec_lang['lpn_fitting_remove']='Remover';
$ec_lang['lpn_fitting_total']='Coeficiente total de perda de carga localizada, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Lista de conexões';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Uma lista de conexões da biblioteca do projeto. Suas quantidades e coeficientes são somados no coeficiente de perda de carga localizada deste trecho, e a caixa de coeficiente passa a ser somente leitura. Não escolha nenhuma lista para digitar o coeficiente diretamente.';
$ec_lang['lpn_fittings_none']='Nenhuma lista de conexões escolhida';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Válvula globo, totalmente aberta';
$ec_lang['lpn_fitting_angle']='Válvula de ângulo, totalmente aberta';
$ec_lang['lpn_fitting_swingcheck']='Válvula de retenção de portinhola, totalmente aberta';
$ec_lang['lpn_fitting_gate']='Válvula gaveta, totalmente aberta';
$ec_lang['lpn_fitting_elbow_short']='Cotovelo de raio curto';
$ec_lang['lpn_fitting_elbow_medium']='Cotovelo de raio médio';
$ec_lang['lpn_fitting_elbow_long']='Cotovelo de raio longo';
$ec_lang['lpn_fitting_elbow_45']='Cotovelo de 45 graus';
$ec_lang['lpn_fitting_return_bend']='Curva de retorno fechada';
$ec_lang['lpn_fitting_tee_run']='Tê padrão, fluxo pela linha reta';
$ec_lang['lpn_fitting_tee_branch']='Tê padrão, fluxo pelo ramal';
$ec_lang['lpn_fitting_entrance']='Entrada em aresta viva';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Saída';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Outra conexão';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='O arquivo EPANET exportado é numericamente equivalente a este projeto. Mas ele não tem lugar para o seguinte:';
$ec_lang['lpn_inp_export_flat_types']='Tubos aqui ({n}) se referem a tipos de tubo ({t}). No arquivo, cada um desses tubos carrega sua própria cópia dos números, então as respostas são as mesmas. O que o arquivo não consegue guardar é o próprio tipo de tubo, então a ligação entre uma definição e todos os tubos que a usam é registrada apenas no arquivo de projeto.';
$ec_lang['lpn_inp_export_flat_coords']='Um arquivo EPANET guarda uma posição para cada nó. Este cenário posiciona {n} deles em outro lugar, e essas são as posições no arquivo. Todo outro cenário mantém suas próprias posições somente no seu arquivo de projeto.';
$ec_lang['lpn_inp_export_flat_fittings']='Um arquivo EPANET não pode conter a lista de cotovelos, válvulas e tês do seu arquivo de projeto. O coeficiente de perda de carga localizada dos tubos aqui ({n}) é somado a partir de uma lista de conexões. O total vai para o arquivo exatamente como está, então nada muda nas respostas.';
$ec_lang['lpn_library_controls']='Controles';
$ec_lang['lpn_library_controls_tip']='Um controle é uma instrução que abre ou fecha um trecho, ou muda sua configuração, com base no nível de água de um tanque, na pressão de um nó ou no horário.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Adicionar um padrão';
$ec_lang['lpn_library_pattern_values']='Multiplicadores';
$ec_lang['lpn_library_pattern_values_tip']='Os multiplicadores, separados por espaços ou vírgulas. Cole uma coluna de uma planilha, se você tiver uma. A lista se repete durante toda a execução, então não precisa cobrir a execução inteira.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Multiplicadores: {n}, com intervalo de {step}, cobrindo {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Passo';
$ec_lang['lpn_library_pattern_none']='Nenhum padrão';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Padrão';
$ec_lang['lpn_settings_default_pattern']='Padrão de demanda predefinido';
$ec_lang['lpn_settings_default_pattern_tip']='Toda junção sem padrão usa este aqui.';
$ec_lang['lpn_junction_pattern_unknown']='Nenhum padrão deste projeto tem o ID {id}; por isso a junção foi mantida como estava.';
$ec_lang['lpn_settings_default_pattern_none']='Nenhum (constante)';
$ec_lang['lpn_demand_pattern_default']='(predefinido: {id})';
$ec_lang['lpn_demand_pattern_constant']='(constante)';
$ec_lang['lpn_library_pattern_default_mark']='(predefinido)';
$ec_lang['lpn_library_pattern_default_tip']='O padrão de demanda predefinido. Altere-o em Configurações, Padrão de demanda predefinido.';
$ec_lang['lpn_library_pattern_default_deleted_to']='O padrão {id} era o padrão de demanda predefinido. As junções sem padrão agora usam o padrão {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='O padrão {id} era o padrão de demanda predefinido. As junções sem padrão agora usam uma demanda constante.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Cenários que também o usavam como padrão: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='O padrão {id} era o padrão de demanda predefinido nestes cenários: {list}.';
$ec_lang['lpn_library_control_add']='Adicionar um controle';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Uma frase, nas palavras que o EPANET usa. Quatro formas: LINK 9 OPEN IF NODE 2 BELOW 110, LINK 9 CLOSED IF NODE 2 ABOVE 140, LINK 10 OPEN AT TIME 1, e LINK 12 CLOSED AT CLOCKTIME 3 AM. Em vez de OPEN ou CLOSED você pode escrever um número, que é um ajuste de válvula ou uma velocidade de bomba. Deixe as palavras-chave em inglês; é o que a página lê.';
$ec_lang['lpn_library_control_ok']='✓ Entendido';
$ec_lang['lpn_library_control_bad']='⚠ Não entendido';
$ec_lang['lpn_library_control_missing']='⚠ Esta rede não tem nada chamado {id}';
$ec_lang['lpn_library_rules']='Regras';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Uma regra abre ou fecha um trecho, ou muda sua configuração, quando um nível de água, uma pressão, uma vazão ou o horário atinge um valor definido. Uma regra pode testar mais de uma condição e pode indicar a ação a tomar quando a condição é falsa.';
$ec_lang['lpn_library_rule_add']='Adicionar uma regra';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Uma cláusula por linha. Seguem descrições com exemplos em "MAIÚSCULAS". Linha 1: Nome da regra, "RULE 1". Linha 2: Uma condição, "IF TANK 2 LEVEL BELOW 17.1". Linha 3: Uma ação, "THEN PUMP 9 STATUS IS OPEN". Linha 4: Uma prioridade, "PRIORITY 1". Adicione linhas "AND" ou "OR" para testar mais de uma condição, e linhas "ELSE" para indicar a ação quando a condição é falsa. Uma condição pode ler LEVEL, HEAD, GRADE, PRESSURE ou DEMAND em um nó, FLOW, STATUS ou SETTING em um trecho, ou TIME e CLOCKTIME em SYSTEM. Use unidades consistentes do projeto. As palavras-chave devem estar em inglês.';
$ec_lang['lpn_library_rule_ok']='✓ Esta regra foi lida';
$ec_lang['lpn_library_rule_bad']='⚠ Esta regra não pôde ser lida';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Demanda base';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='A vazão que este nó consome no passo de tempo mostrado: cada demanda base multiplicada por seu próprio padrão, somadas. É um resultado, não uma entrada.';
$ec_lang['lpn_field_demand_pattern']='Padrão de demanda';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Adicionar categoria de demanda';
$ec_lang['lpn_demand_remove']='Remover esta demanda';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Padrão de carga';
$ec_lang['lpn_field_head_pattern_tip']='Padrão do nível de água deste reservatório ao longo da execução. A carga acima é multiplicada pelo padrão.';
$ec_lang['lpn_field_pump_speed']='Velocidade relativa';
$ec_lang['lpn_field_pump_speed_tip']='Relativa à velocidade de rotação usada para gerar sua curva de desempenho publicada. Ignorada (não escalada) se houver um padrão de velocidade.';
$ec_lang['lpn_field_speed_pattern']='Padrão de velocidade';
$ec_lang['lpn_field_speed_pattern_tip']='Cada entrada do padrão dá a velocidade relativa para aquela parte da execução, em vez de escalar um valor base.';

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
$ec_lang['lpn_search_menu']='Buscar um lugar pelo nome…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='A permissão é solicitada no primeiro uso, porque as buscas são enviadas ao serviço de nomes de lugares do OpenStreetMap.';
$ec_lang['lpn_search_bar']='Buscar pelo nome…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='A busca por nome de lugar envia as palavras que você digita para nominatim.openstreetmap.org, o serviço gratuito de nomes de lugares da OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='Este é um serviço diferente das imagens do mapa de ruas atrás do seu projeto. As imagens dizem apenas para onde você está olhando. Uma busca diz o que você digitou. O serviço de nomes de lugares receberá as palavras da sua busca e o seu endereço IP. Não enviamos mais nada, e não guardamos nenhum registro das suas buscas.';
$ec_lang['lpn_search_consent_3']='Podemos enviar as suas buscas para o serviço de nomes de lugares?';
$ec_lang['lpn_search_consent_4']='Se você disser não, tudo o mais nesta página continua funcionando exatamente como agora, incluindo Ir para uma latitude e longitude. Lembramos de um sim para não precisar perguntar de novo. Um não não é armazenado de forma alguma.';
$ec_lang['lpn_search_refused']='A busca por nome de lugar está desligada, e nada foi enviado. O comando Ir para uma latitude e longitude continua funcionando.';
$ec_lang['lpn_search_prompt']='Busque um lugar pelo nome. Uma cidade, uma rua, um ponto de referência — por exemplo: Petaluma, Califórnia';
$ec_lang['lpn_search_empty']='Digite um nome de lugar para buscar.';
$ec_lang['lpn_search_working']='Buscando…';
$ec_lang['lpn_search_busy']='Uma busca já está em andamento. Aguarde até que termine.';
$ec_lang['lpn_search_choose']='Mais de um lugar corresponde. Qual deles?';
$ec_lang['lpn_search_nochoice']='Nada foi escolhido, então o mapa não se moveu.';
$ec_lang['lpn_search_badchoice']='Esse não é um dos números da lista.';
$ec_lang['lpn_search_none']='Nada encontrado para esse nome.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='O serviço de nomes de lugares limitou a taxa de requisições. Aguarde um minuto e tente novamente.';
$ec_lang['lpn_search_http']='O serviço de nomes de lugares respondeu com um erro.';
$ec_lang['lpn_search_timeout']='O serviço de nomes de lugares não respondeu a tempo. Tudo o mais nesta página funciona sem ele.';
$ec_lang['lpn_search_unreadable']='O serviço de nomes de lugares respondeu com algo que esta página não conseguiu ler.';
$ec_lang['lpn_search_offline']='Não conseguimos alcançar o serviço de nomes de lugares. Você pode estar off-line. Tudo o mais nesta página funciona sem ele, incluindo Ir para uma latitude e longitude.';
$ec_lang['lpn_search_toofast']='O serviço de nomes de lugares permite uma busca por segundo. Tente novamente em instantes.';
$ec_lang['lpn_search_nofetch']='Este navegador não consegue alcançar o serviço de nomes de lugares.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='O Mapbox compila isto a partir de muitos conjuntos de dados públicos de elevação, então sua precisão depende do local. Onde existe um levantamento lidar nacional, como o USGS 3DEP em grande parte dos Estados Unidos e seus equivalentes em outros lugares, pode ser melhor que 1 m na horizontal e alguns decímetros na vertical. Onde só existem dados globais, é cerca de 30 m na horizontal e vários metros na vertical. O Mapbox não informa qual fonte se aplica. Trate-o como um mapa de curvas de nível, não como um levantamento topográfico, e verifique qualquer valor do qual o projeto dependa.';
$ec_lang['lpn_terrain_consent_1']='Preencher elevações envia a posição de cada nó que precisa de uma — sua latitude e longitude — para api.mapbox.com, para consultar a elevação do terreno ali.';
$ec_lang['lpn_terrain_consent_2']='Esta é uma questão diferente das imagens do mapa atrás do seu projeto. As imagens dizem apenas para onde você está olhando. Estas posições são a sua rede em si. O Mapbox receberá essas coordenadas e o seu endereço IP. Não enviamos mais nada: nenhum nome, nenhum tubo, nenhum projeto. Não guardamos nenhum registro disso, e nada é armazenado neste dispositivo, exceto a sua resposta a esta pergunta.';
$ec_lang['lpn_terrain_consent_3']='Podemos enviar as posições dos seus nós para o Mapbox?';
$ec_lang['lpn_terrain_consent_4']='Se você disser não, tudo o mais nesta página continua funcionando exatamente como agora, e você pode digitar as elevações você mesmo, como antes. Lembramos de um sim para não precisar perguntar de novo. Um não não é armazenado de forma alguma.';
$ec_lang['lpn_terrain_refused']='As elevações não foram preenchidas, e nada foi enviado. Elas podem ser informadas manualmente como antes.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Preencher a elevação de {n} nó(s) a partir do DEM do Mapbox?';
$ec_lang['lpn_terrain_confirm_default_1']='Todo nó já tem uma elevação, e {n} deles ainda estão em {v}, que é a elevação com que um nó novo começa, e não uma que você digitou.';
$ec_lang['lpn_terrain_confirm_default_2']='Substituir a elevação desses nós ({n}) por valores do DEM do Mapbox?';
$ec_lang['lpn_terrain_keep']='{k} nó(s) já têm uma elevação e não serão alterados.';
$ec_lang['lpn_terrain_undo']='Um único Desfazer (Ctrl-Z) traz todos eles de volta.';
$ec_lang['lpn_terrain_requests']='{n} requisição(ões) para api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='As elevações já estão sendo preenchidas. Aguarde até que isso termine.';
$ec_lang['lpn_terrain_offmap']='Estas posições de nós não estão no mapa de terreno, então nada foi enviado.';
$ec_lang['lpn_terrain_too_wide']='Estes nós abrangem uma parte grande demais da Terra para serem lidos em uma só operação ({n} requisições de blocos). Nada foi enviado.';
$ec_lang['lpn_terrain_cancelled']='Nada foi alterado e nada foi enviado.';
$ec_lang['lpn_terrain_nofetch']='Este navegador não consegue alcançar o serviço de terreno.';
$ec_lang['lpn_terrain_working']='Lendo a superfície do terreno…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='O serviço de terreno recusou a solicitação ({status}), então nenhuma elevação foi alterada. O token do Mapbox usado neste site pode não permitir o endereço da web em que você está.';
$ec_lang['lpn_terrain_failed']='Não conseguimos alcançar o serviço de terreno, então nenhuma elevação foi alterada. Você pode estar off-line. Tudo o mais nesta página funciona sem ele.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='O serviço de terreno limitou a taxa de requisições (429), então nenhuma elevação foi alterada. Tente novamente em um minuto.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='O serviço de terreno respondeu com um erro ({status}), então nenhuma elevação foi alterada. Não há nada de errado com sua rede.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Nenhum desses nós tem uma posição na Terra, então nada foi enviado e nenhuma elevação foi alterada. Ler a superfície do terreno exige um projeto em latitude e longitude, ou em uma projeção que esta página consiga posicionar.';
$ec_lang['lpn_terrain_done']='{n} elevação(ões) preenchida(s).';
$ec_lang['lpn_terrain_missed']='{m} não puderam ser lidas e continuam em branco.';
$ec_lang['lpn_terrain_partial']='{f} bloco(s) de terreno não responderam.';
$ec_lang['lpn_terrain_will_ids']='Estes nós vão receber uma elevação: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Esses nós são: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Estes nós receberam uma elevação: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Estes nós ainda não têm elevação: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, e mais {n}';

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
$ec_lang['lpn_analyze_menu']='Analisar';
$ec_lang['lpn_analyze_menu_tip']='Análises que executam a rede em uma cópia: vazão de incêndio em cada junção, a perda de cada tubo, bomba e válvula, e as demandas aumentadas ou reduzidas.';
$ec_lang['lpn_ff_menu']='Análise de vazão de incêndio…';
$ec_lang['lpn_ff_menu_tip']='Testa a vazão de incêndio de cada junção selecionada e verifica o efeito sobre o resto do sistema';
$ec_lang['lpn_ff_title']='Vazão de incêndio: análise';
$ec_lang['lpn_ff_intro']='Cada junção, por sua vez, recebe uma vazão de incêndio somada à demanda que já tem. A execução usa uma cópia da rede no passo de tempo mostrado na tela, de modo que nada no projeto é alterado.\n\nQuando o projeto tem uma simulação de período estendido, Passo do relatório testado seleciona a condição: o passo de tempo na tela, um passo do relatório escolhido, o passo do relatório de menor pressão entre as junções testadas ou todos os passos do relatório. A última opção executa a varredura em cada passo do relatório, com os níveis dos tanques, os padrões de demanda e os status dos trechos desse passo, e mostra cada junção no seu pior passo, o passo com a menor vazão disponível, na coluna Passo de menor vazão.\n\nA vazão de incêndio normalmente é testada na demanda do dia máximo; por isso, coloque a rede nessa condição primeiro.\n\nCada junção testada exige cerca de 16 resoluções da rede inteira, de modo que um sistema grande leva minutos: escolha as junções antes de executar e pare a qualquer momento para manter os resultados parciais.';
$ec_lang['lpn_ff_scope']='Junções a testar';
$ec_lang['lpn_ff_all']='Todas as junções';
$ec_lang['lpn_ff_selected']='Junções selecionadas';
$ec_lang['lpn_ff_no_junctions']='Este projeto ainda não tem junções, então não há nada para testar.';
$ec_lang['lpn_ff_no_selection']='Nenhuma junção está selecionada. Selecione junções ou escolha Todas as junções.';
$ec_lang['lpn_ff_skipped']='{n} elementos selecionados não são junções, então não foram testados.';
$ec_lang['lpn_ff_required']='Vazão de incêndio exigida';
$ec_lang['lpn_ff_required_tip']='A vazão exigida em um hidrante pelo código de incêndio aplicável ou pela autoridade de incêndio. Cada junção é testada contra este valor, a menos que uma vazão de incêndio exigida seja informada para ela.';
$ec_lang['lpn_ff_required_own']='Junções com uma vazão de incêndio exigida individual são testadas contra esse valor. Quantidade delas: {n}.';
$ec_lang['lpn_ff_required_node_tip']='A vazão de incêndio exigida nesta junção para o uso do solo que ela atende, conforme o código de incêndio aplicável ou a autoridade de incêndio. Deixe em branco para testar a junção contra o valor da caixa Vazão de incêndio: análise.';
$ec_lang['lpn_ff_residual']='Pressão residual a manter';
$ec_lang['lpn_ff_residual_tip']='A pressão que a junção precisa manter enquanto fornece a vazão de incêndio. A AWWA M31 e a NFPA 291 usam 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Verificação de projeto (efeito no sistema)';
$ec_lang['lpn_ff_design_tip']='Uma pergunta separada de saber se a junção consegue fornecer a vazão: com essa vazão sendo fornecida ali, alguma outra junção cai abaixo de sua pressão mínima ou algum tubo excede seu limite de velocidade? Esta verificação não exige cálculo adicional.';
$ec_lang['lpn_ff_design_off']='Nenhuma';
$ec_lang['lpn_ff_design_all']='Todos';
$ec_lang['lpn_ff_design_selected']='Selecionados';
$ec_lang['lpn_ff_design_no_selection']='O escopo da verificação de projeto está definido como Junções selecionadas, mas nenhum elemento está selecionado. Selecione elementos no mapa ou escolha Todas as junções.';
$ec_lang['lpn_ff_minpressure']='Menor pressão permitida no sistema';
$ec_lang['lpn_ff_minpressure_tip']='Uma junção que cai abaixo deste valor enquanto outra fornece sua vazão de incêndio é reportada como um problema de projeto.';
$ec_lang['lpn_ff_maxvelocity']='Maior velocidade permitida';
$ec_lang['lpn_ff_maxvelocity_tip']='Um trecho funcionando acima deste valor enquanto uma vazão de incêndio é fornecida é reportado como um problema de projeto.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='A pressão é modelada na própria junção, o método usual. O hidrante, seu ramal e seu bocal não são modelados, e a pressão no bocal é menor que a do nó.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Isto é calculado com o solucionador interno.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Isto é calculado com o motor EPANET.';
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
$ec_lang['lpn_ff_run_title']='Cálculo de vazão de incêndio';
$ec_lang['lpn_ff_calculate']='Executar';
$ec_lang['lpn_ff_stop']='Parar';
$ec_lang['lpn_ff_working']='Calculando: {done} de {total} junções.';
$ec_lang['lpn_ff_stopped']='Interrompido depois de {done} de {total} junções. Os resultados abaixo são os já concluídos.';
$ec_lang['lpn_ff_cost']='Este cálculo resolveu a rede inteira {solves} vezes.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='O desenho mudou, então os resultados de vazão de incêndio foram apagados. Calcule novamente.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Limpar anéis';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} junções passaram em todas as verificações. {fire} junções falharam na vazão de incêndio. {design} junções afetaram o resto do sistema.';
$ec_lang['lpn_ff_summary_error']='Junções que não puderam ser resolvidas ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Todas as junções testadas';
$ec_lang['lpn_ff_col_junction']='Junção';
$ec_lang['lpn_ff_col_static']='Pressão estática';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='A pressão nesta junção antes de qualquer vazão de incêndio ser retirada, com as demandas normais do sistema ainda em funcionamento. Nada é fechado para medi-la, então esta não é uma pressão de vazão zero para o sistema; é a mesma pressão que o mapa mostra nesta junção. Tanto a AWWA M31 quanto a NFPA 291 chamam esta leitura de pressão estática, e é onde um teste de vazão de incêndio começa.';
$ec_lang['lpn_ff_col_available']='Vazão disponível';
$ec_lang['lpn_ff_col_required']='Vazão exigida';
$ec_lang['lpn_ff_col_residual']='Residual mantido';
$ec_lang['lpn_ff_col_atrequired']='Pressão na vazão exigida';
$ec_lang['lpn_ff_col_affected']='Pior efeito';
$ec_lang['lpn_ff_col_limit']='Limite de projeto';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Não verificado';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Estática falhou, não verificado';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Modos de falha';
$ec_lang['lpn_ff_mode_fire']='Incêndio';
$ec_lang['lpn_ff_mode_design']='Projeto';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Nenhum';
$ec_lang['lpn_ff_col_solves']='Cálculos';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Pressão e velocidade';
$ec_lang['lpn_ff_atleast']='mais que {flow}';
$ec_lang['lpn_ff_more']='e mais {n} afetados';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='{n} junções a mais não são mostradas.';
$ec_lang['lpn_ff_rows_more_links']='Trechos não mostrados: {n}.';
$ec_lang['lpn_ff_design_none']='Com a vazão de incêndio de cada junção testada fornecida, uma de cada vez, nada no escopo da verificação de projeto ficou fora de seus limites.';
$ec_lang['lpn_ff_design_off_note']='O efeito no resto do sistema não foi verificado neste cálculo.';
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
$ec_lang['lpn_ff_iso']='O Insurance Services Office (ISO) credita a um único hidrante no máximo {flow}. Esse limite não é aplicado aqui, porque uma junção pode representar mais de um hidrante.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Já abaixo do residual antes de qualquer vazão de incêndio ser fornecida';
$ec_lang['lpn_ff_err_converge']='A rede não convergiu.';
$ec_lang['lpn_ff_err_solve']='O solucionador reportou um erro e não deu resposta.';
$ec_lang['lpn_ff_err_not_junction']='Não é uma junção';
$ec_lang['lpn_ff_err_unknown']='Sem resultado. Código de erro: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Análise de criticidade…';
$ec_lang['lpn_crit_menu_tip']='Retira da rede, um de cada vez, cada tubo, bomba e válvula, e mostra o efeito sobre o sistema.';
$ec_lang['lpn_crit_title']='Criticidade: análise';
$ec_lang['lpn_crit_intro']='Cada elemento é retirado da rede, um de cada vez, e a rede é resolvida no passo de tempo mostrado na tela, no cenário ativo. Nada no projeto é alterado; toda a execução é feita em uma cópia.\n\nQuando o projeto tem uma simulação de período estendido, Passo do relatório testado pode ser definido como A simulação inteira. Cada interrupção é então simulada ao longo de toda a simulação, e a tabela informa a menor pressão e o passo do relatório em que ela ocorre, as horas que qualquer junção passa abaixo da menor pressão permitida, o passo do relatório em que um tanque se esvazia pela primeira vez e a maior demanda não atendida ao longo da simulação. As menores pressões são lidas somente antes de um tanque se esvaziar.';
$ec_lang['lpn_crit_scope']='Trechos a interromper';
$ec_lang['lpn_crit_scope_tip']='Todos os tubos, bombas e válvulas, ou somente os selecionados no mapa. Escolha o conjunto antes de executar.';
$ec_lang['lpn_crit_scope_all']='Todos os trechos';
$ec_lang['lpn_crit_scope_selected']='Trechos selecionados';
$ec_lang['lpn_crit_minpressure']='Menor pressão permitida';
$ec_lang['lpn_crit_minpressure_tip']='É o mesmo número da caixa Menor pressão permitida no sistema da análise de vazão de incêndio. Mudá-lo aqui o muda lá.';
$ec_lang['lpn_crit_col_asset']='Elemento';
$ec_lang['lpn_crit_col_unserved']='Demanda não atendida';
$ec_lang['lpn_crit_col_cutoff']='Junções isoladas';
$ec_lang['lpn_crit_col_below']='Junções abaixo do mínimo';
$ec_lang['lpn_crit_summary']='Elementos que deixam demanda sem atendimento, uma junção sem abastecimento ou uma junção abaixo de {pressure} ({n} de {total}).';
$ec_lang['lpn_crit_baseline_below']='Junções que já estão abaixo dele sem nada interrompido: {n}. Elas não são contadas.';
$ec_lang['lpn_crit_working']='Calculando: {done} de {total} elementos.';
$ec_lang['lpn_crit_stopped']='Interrompido depois de {done} de {total} elementos. Os resultados abaixo são os já concluídos.';
$ec_lang['lpn_crit_no_selection']='Nenhum trecho está selecionado. Selecione trechos ou escolha Todos os trechos.';
$ec_lang['lpn_crit_no_links']='Este projeto ainda não tem trechos, então não há nada para interromper.';
$ec_lang['lpn_crit_busy']='Outra análise está em execução. Pare-a ou espere que termine.';
$ec_lang['lpn_crit_skipped']='{n} elementos selecionados não são trechos, então não foram interrompidos.';
$ec_lang['lpn_crit_stale']='O desenho mudou, então os resultados da criticidade foram apagados. Execute novamente.';
$ec_lang['lpn_crit_skipdead']='Ignorar pontas secas';
$ec_lang['lpn_crit_skipdead_tip']='Um trecho de ponta seca é aquele cuja remoção isola junções que só podem ser alcançadas por ele, sem reservatório nem tanque além dele. Sua perda é tudo o que está além, então ele não é resolvido. O resumo informa quantos foram ignorados.';
$ec_lang['lpn_crit_skipped_dead']='Trechos de ponta seca ignorados: {n}. Cada um isola tudo o que está além dele.';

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
$ec_lang['lpn_ds_menu']='Escala de demanda…';
$ec_lang['lpn_ds_menu_tip']='Multiplica as demandas em uma cópia da rede e mostra as pressões e velocidades, ou encontra a maior escala de demanda que o sistema suporta.';
$ec_lang['lpn_ds_title']='Escala de demanda';
$ec_lang['lpn_ds_intro']='Pressione o botão Executar para multiplicar as demandas nas junções escolhidas pela escala de demanda e ver as pressões e velocidades.\n\nPressione o botão Localizar para achar a maior escala de demanda, com aproximação de {step}, na qual todas essas junções mantêm pelo menos a menor pressão permitida; a busca vai de 0 a {max}.\n\nAmbos trabalham sobre uma cópia da rede, resolvida no passo de tempo mostrado na tela, no cenário ativo, de modo que nada no projeto é alterado. Por padrão, apenas o passo de tempo na tela é escalado, e os níveis e estados são tomados dele. Quando o projeto tem uma simulação de período estendido, defina Passo do relatório testado como A simulação inteira para escalar as demandas ao longo de toda a simulação: cada passo do relatório é avaliado, um tanque que se esvazia reprova a escala, e a resposta nomeia o passo do relatório limitante.';
$ec_lang['lpn_ds_scope']='Junções a escalar';
$ec_lang['lpn_ds_head_scale']='Escalar as demandas';
$ec_lang['lpn_ds_multiplier']='Escala de demanda';
$ec_lang['lpn_ds_multiplier_tip']='O fator pelo qual cada demanda é multiplicada; 1,5 é um aumento de 50%. Aplica-se além do multiplicador de demanda do cenário ativo, que já está nas demandas, e nunca é salvo no projeto.';
$ec_lang['lpn_ds_head_search']='Que escala de demanda o sistema suporta?';
$ec_lang['lpn_ds_head_search_selected']='Que escala de demanda estas junções suportam?';
$ec_lang['lpn_ds_outside_below']='Em uma escala de demanda de {m}, junções não selecionadas abaixo de {pressure}: {n} ({ids}). Elas não limitam esta resposta.';
$ec_lang['lpn_ds_holds_max']='✓ Todas as junções mantêm {pressure} até uma escala de demanda de {max}, o topo da busca.';
$ec_lang['lpn_ds_below_zero']='⚠ Pelo menos uma junção está abaixo de {pressure} mesmo com as demandas escaladas em zero.';
$ec_lang['lpn_ds_found']='✓ Todas as junções verificadas mantêm pelo menos {pressure} até uma escala de demanda de {m}.';
$ec_lang['lpn_ds_found_below']='⚠ As demandas como digitadas (uma escala de demanda de 1) deixam pelo menos uma junção abaixo de {pressure}. A maior escala de demanda que mantém todas as junções em {pressure} ou mais é {m}.';
$ec_lang['lpn_ds_search_stopped']='A busca foi interrompida antes de encontrar uma resposta.';
$ec_lang['lpn_ds_lowest_at']='Em uma escala de demanda de {m}, a menor pressão é {pressure}, na junção {id}.';
$ec_lang['lpn_ds_nosolve_at']='Em uma escala de demanda de {m}, a rede não deu resposta. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ Em uma escala de demanda de {m}, todas as junções mantêm {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ Em uma escala de demanda de {m}, junções abaixo de {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Junções escaladas e verificadas: {n}.';
$ec_lang['lpn_ds_head_lowest']='Menores pressões';
$ec_lang['lpn_ds_head_velocity']='Maiores velocidades';
$ec_lang['lpn_ds_col_link']='Trecho';
$ec_lang['lpn_ds_col_scaled']='Escalado';
$ec_lang['lpn_ds_col_scaled_tip']='Com as demandas multiplicadas pela escala de demanda.';
$ec_lang['lpn_ds_col_unscaled']='Sem escala';
$ec_lang['lpn_ds_col_unscaled_tip']='Com as demandas como estão no cenário ativo neste passo de tempo, o mesmo valor que o mapa mostra.';
$ec_lang['lpn_ds_no_junctions']='Este projeto ainda não tem junções, então não há demandas para escalar.';
$ec_lang['lpn_ds_skipped']='Elementos selecionados que não são junções, deixados como estão: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Informe uma escala de demanda de zero ou mais, como 1,5.';
$ec_lang['lpn_ds_stale']='O desenho mudou, então os resultados da escala de demanda foram apagados. Execute de novo.';
$ec_lang['lpn_analyze_at_time']='Passo de tempo: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Isto foi calculado em {time}, e o relógio agora está em {now}. Execute de novo para o passo de tempo mostrado na tela.';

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
$ec_lang['lpn_file_import_survey']='Pontos levantados…';
$ec_lang['lpn_file_import_survey_tip']='Lê uma lista de pontos levantados de um arquivo de texto e cria uma junção em cada ponto, usando as configurações de novo elemento para tudo que o arquivo não informa. Nenhum tubo é desenhado, a menos que você marque Ler a descrição como códigos de campo, e cada linha ignorada é informada. As coordenadas são lidas no sistema de coordenadas que este projeto já usa, georreferenciado ou não.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='Arquivo GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='Lê os pontos, as linhas e os polígonos de um arquivo GeoJSON para este projeto como Figuras. Os elementos de rede do arquivo não são importados; importe a rede com Arquivo, Importar, Rede, Arquivo EPANET ou Arquivo, Importar, Rede, Arquivo GeoJSON. O projeto deve estar georreferenciado ou indicar um sistema de coordenadas.';
$ec_lang['lpn_file_import_gjnet']='Arquivo GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='Abre um arquivo GeoJSON como um novo projeto. Os pontos são importados como junções, reservatórios ou tanques, e as linhas como tubos. Um arquivo exportado por esta página é lido como foi escrito; para qualquer outro arquivo, uma etapa associa seus campos a propriedades e unidades.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} indica o sistema de coordenadas {crs}. As posições do GeoJSON são latitude e longitude WGS 84 (RFC 7946), e esta página não converte um arquivo GeoJSON de outro sistema. Exporte a camada do SIG em EPSG:4326 (WGS 84) e depois importe esse arquivo.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} não contém pontos nem linhas.';
$ec_lang['lpn_gjnet_target_node_type']='Tipo de nó';
$ec_lang['lpn_gjnet_target_custom']='Propriedade personalizada';
$ec_lang['lpn_gjnet_target_skip']='Não importar';
$ec_lang['lpn_gjnet_points_heading']='Campos de ponto (junções, reservatórios e tanques)';
$ec_lang['lpn_gjnet_lines_heading']='Campos de linha (tubos)';
$ec_lang['lpn_gjnet_no_fields']='Estas feições não têm campos de atributo.';
$ec_lang['lpn_gjnet_col_field']='Campo';
$ec_lang['lpn_gjnet_col_example']='Exemplo';
$ec_lang['lpn_gjnet_col_fills']='Preenche';
$ec_lang['lpn_gjnet_col_unit']='Unidade';
$ec_lang['lpn_gjnet_beta']='Beta: comentários solicitados';
$ec_lang['lpn_gjnet_beta_tip']='Esta importação foi testada com poucos arquivos de programas de SIG. Para relatar um problema ou sugerir uma mudança, pressione {button} na página e descreva o arquivo.';
$ec_lang['lpn_gjnet_intro']='Foram encontrados {points} pontos e {lines} linhas. Os pontos são importados como junções, reservatórios ou tanques, e as linhas como tubos. Escolha a propriedade que cada campo preenche e a unidade de cada número.';
$ec_lang['lpn_gjnet_other']='{n} feições não são pontos nem linhas e não serão importadas; o relatório as lista.';
$ec_lang['lpn_gjnet_tolerance']='Tolerância de junção (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Uma extremidade de linha a essa distância de um ponto, ou de outra extremidade de linha, é unida a ele. Uma extremidade de linha mais distante que isso de todos os pontos recebe uma nova junção.';
$ec_lang['lpn_gjnet_working']='Importando {file}…';
$ec_lang['lpn_gjnet_title']='Importar rede GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='Cada alteração feita durante a importação, e cada feição não importada, é listada abaixo com o motivo:';
$ec_lang['lpn_gjnet_and_more']='e mais {n}';
$ec_lang['lpn_gjnet_note_crs']='O arquivo indica o sistema de coordenadas {crs}, que é latitude e longitude WGS 84, o sistema que a RFC 7946 exige. As posições foram lidas como indicadas.';
$ec_lang['lpn_gjnet_note_crs_nad83']='O arquivo indica NAD83 (EPSG:4269). Suas posições foram lidas como WGS 84, o que as coloca a cerca de 1 a 2 m de onde o NAD83 as coloca.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Não importada: a feição não é um ponto nem uma linha.';
$ec_lang['lpn_gjnet_note_skip_kind']='Não importada: a feição não indica node_type nem link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Não importada: uma posição não é uma latitude e longitude válida.';
$ec_lang['lpn_gjnet_note_skip_id']='Não importada: o nome não é um ID válido, ou outro elemento do mesmo tipo o tem.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Não importada: o nó inicial ou final nomeado não está no arquivo.';
$ec_lang['lpn_gjnet_note_skip_loop']='Não importada: as duas extremidades da linha se unem ao mesmo nó.';
$ec_lang['lpn_gjnet_note_id_new']='Estas feições não indicam um ID válido e receberam o ID mostrado entre parênteses.';
$ec_lang['lpn_gjnet_note_id_dup']='Estes IDs são indicados por mais de uma feição do mesmo tipo. Cada feição posterior recebeu o ID mostrado entre parênteses.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Nenhum campo foi escolhido para o ID do ponto, então todo nó importado de um ponto recebeu um ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Nenhum campo foi escolhido para o ID da linha, então todo tubo recebeu um ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Não importada: uma linha precisa de pelo menos duas posições.';
$ec_lang['lpn_gjnet_note_elev_taken']='Estes nós não indicam elevação. Cada um recebeu a elevação do nó mostrado entre parênteses: para uma junção acrescentada na extremidade de uma linha, o nó na outra extremidade do seu tubo, e, caso contrário, o nó mais próximo que indica uma.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Estas junções foram acrescentadas nas extremidades de linhas e têm a elevação padrão, {value}, porque nenhum nó do arquivo indica elevação.';
$ec_lang['lpn_gjnet_note_demand_kept']='Um reservatório ou tanque não tem demanda, então a demanda indicada nestes nós foi mantida como a propriedade personalizada {key}.';
$ec_lang['lpn_gjnet_note_parts']='Estas linhas de várias partes têm partes que não estão conectadas e foram importadas como um tubo para cada parte.';
$ec_lang['lpn_gjnet_note_parts_points']='Estas feições de vários pontos foram importadas como um nó para cada ponto.';
$ec_lang['lpn_gjnet_note_junction_added']='Estas junções foram acrescentadas onde uma extremidade de linha não está a menos de {tol} de um ponto. Cada uma tem a demanda base padrão.';
$ec_lang['lpn_gjnet_note_end_moved']='Estes tubos têm uma extremidade a menos de {tol} de um ponto ou de outra extremidade de linha, mas não sobre ele. A extremidade foi unida a ele; a maior distância é {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Estas extremidades de linha estão sobre o tubo mostrado entre parênteses, mas não na extremidade dele, e não estão conectadas a ele.';
$ec_lang['lpn_gjnet_note_z']='Estes pontos indicam uma terceira coordenada, que não foi importada.';
$ec_lang['lpn_gjnet_note_default_elev']='Estes nós não indicam elevação e têm a elevação padrão, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Nenhum campo foi escolhido para a elevação, então todo nó tem a elevação padrão, {value}, e os comprimentos automáticos não incluem diferença de elevação.';
$ec_lang['lpn_gjnet_note_default_demand']='Estas junções não indicam demanda base e têm a demanda base padrão, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Nenhum campo foi escolhido para a demanda base, então toda junção tem a demanda base padrão, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Estes tubos não indicam diâmetro e têm o diâmetro padrão, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Nenhum campo foi escolhido para o diâmetro, então todo tubo tem o diâmetro padrão, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Estes tubos não indicam rugosidade e têm a rugosidade padrão, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Nenhum campo foi escolhido para a rugosidade, então todo tubo tem a rugosidade padrão, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Estes tubos não indicam coeficiente de perda de carga localizada, então cada um tem 0, como em um arquivo EPANET que não indica nenhum.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Nenhum campo foi escolhido para o coeficiente de perda de carga localizada, então todo tubo tem 0, como em um arquivo EPANET que não indica nenhum.';
$ec_lang['lpn_gjnet_note_default_tank']='Estes tanques têm as profundidades de água e o diâmetro de tanque padrão.';
$ec_lang['lpn_gjnet_note_length_auto']='Estes tubos não indicam comprimento. Cada comprimento é calculado a partir da linha (Automático).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Nenhum campo foi escolhido para o comprimento, então todo comprimento de tubo é calculado a partir da linha (Automático).';
$ec_lang['lpn_gjnet_note_value_unread']='Estes valores não são números ou não foram reconhecidos, e não foram usados.';
$ec_lang['lpn_gjnet_note_field_skipped']='Estes campos não foram importados, conforme escolhido.';
$ec_lang['lpn_gjnet_note_field_custom']='Estes campos foram importados como propriedades personalizadas.';
$ec_lang['lpn_gjnet_note_results']='Os resultados do arquivo não foram importados. Executar os calcula de novo.';
$ec_lang['lpn_gjnet_note_demand_rows']='Estas junções tinham mais de uma linha de demanda. Um arquivo GeoJSON guarda apenas a primeira, que foi importada.';
$ec_lang['lpn_gjnet_note_pipe_type']='Estes tubos indicam o tipo de tubulação mostrado entre parênteses, cuja definição um arquivo GeoJSON não guarda. O tipo de tubulação não foi importado; o diâmetro e a rugosidade indicados no arquivo foram.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Estes padrões são indicados com multiplicadores diferentes em feições diferentes. O primeiro foi usado.';
$ec_lang['lpn_gjnet_note_end_off_node']='A linha de cada um destes trechos não começa nem termina no seu nó. A posição do nó foi usada.';
$ec_lang['lpn_gjnet_note_not_held']='Um arquivo GeoJSON não guarda controles, regras, configurações de tempo, itens de Texto, opções do EPANET nem as bibliotecas de tipos de tubulação, conexões e curvas de eficiência, de modo que nenhum desses itens foi importado.';
$ec_lang['lpn_geojson_import_done']='{n} Figuras importadas de {file}.';
$ec_lang['lpn_geojson_import_done_one']='Uma Figura importada de {file}.';
$ec_lang['lpn_geojson_import_renamed']='{n} nomes de feição não podem ser usados como IDs de Figura. Cada Figura recebeu outro ID e mantém o nome da feição: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Um nome de feição não pode ser usado como ID de Figura. A Figura recebeu outro ID e mantém o nome da feição: {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} feições não importadas: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Uma feição não importada: {list}.';
$ec_lang['lpn_geojson_import_why_network']='elemento de rede';
$ec_lang['lpn_geojson_import_why_geometry']='não é um ponto, linha ou polígono';
$ec_lang['lpn_geojson_import_why_position']='posição que não é uma latitude e longitude válidas';
$ec_lang['lpn_geojson_import_holes']='{n} furos de polígono não importados. Uma Figura tem um único contorno.';
$ec_lang['lpn_geojson_import_holes_one']='Um furo de polígono não importado. Uma Figura tem um único contorno.';
$ec_lang['lpn_geojson_import_parts']='{n} feições de várias partes importadas como uma Figura para cada parte.';
$ec_lang['lpn_geojson_import_parts_one']='Uma feição de várias partes importada como uma Figura para cada parte.';
$ec_lang['lpn_geojson_import_local']='As posições GeoJSON são latitude e longitude, e este projeto não tem lugar na Terra para o qual possam ser convertidas. Georreferencie-o primeiro em Mapa, Mapa do mundo, Anexar, depois importe de novo.';
$ec_lang['lpn_geojson_import_unreadable']='{file} não é um arquivo GeoJSON: {detail}';
$ec_lang['lpn_file_import_dxf']='Arquivo DXF…';
$ec_lang['lpn_file_import_dxf_tip']='Ler os pontos, as linhas e as polilinhas de um arquivo DXF ASCII para este projeto como Figuras, mantendo o nome de cada camada como propriedade. As demais entidades são contadas e listadas, não importadas. As coordenadas são lidas como o X e o Y deste projeto, sem conversão.';
$ec_lang['lpn_file_import_shp']='Arquivo shapefile…';
$ec_lang['lpn_file_import_shp_tip']='Ler os pontos, as linhas e os polígonos de um shapefile ESRI para este projeto como Figuras, mantendo as colunas de atributos como propriedades. Selecione o .zip ou o .shp junto com seus .shx, .dbf e .prj (mantenha Ctrl ou Shift pressionado para selecionar vários). As coordenadas em um sistema de coordenadas diferente do projeto são convertidas, e o aviso informa isso.';
$ec_lang['lpn_dxf_import_skipped']='{n} entidades não importadas: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Uma entidade não importada: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='em definições de bloco';
$ec_lang['lpn_dxf_import_bulge']='{n} polilinhas têm segmentos em arco, que foram importados como segmentos retos entre seus vértices.';
$ec_lang['lpn_dxf_import_bulge_one']='Uma polilinha tem segmentos em arco, que foram importados como segmentos retos entre seus vértices.';
$ec_lang['lpn_dxf_import_units']='O desenho indica suas unidades como {theirs} e este projeto usa {ours}. Os números não foram alterados.';
$ec_lang['lpn_dxf_import_refuse_geo']='Um desenho DXF é plano, e este projeto está em latitude e longitude, então as coordenadas de {file} não têm lugar nele. Use Converter como… para copiar o projeto para um sistema de coordenadas, depois importe de novo.';
$ec_lang['lpn_dxf_import_unreadable']='{file} não é um arquivo DXF ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} é um DXF binário. Salve-o a partir do seu programa CAD como um DXF ASCII, depois importe de novo.';
$ec_lang['lpn_shapes_import_frame']='As coordenadas foram lidas como {frame}, sem conversão.';
$ec_lang['lpn_shapes_frame_xy']='o X e o Y deste projeto';
$ec_lang['lpn_shapes_frame_latlon']='latitude e longitude';
$ec_lang['lpn_shp_import_skipped']='{n} registros não importados, porque o tipo de forma deles não é lido: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Um registro não importado, porque o tipo de forma dele não é lido: {list}.';
$ec_lang['lpn_shp_import_attrs']='Colunas de atributos mantidas como propriedades de cada Figura: {list}.';
$ec_lang['lpn_shp_import_noprj']='Não há arquivo .prj, então as coordenadas foram lidas como {frame}, sem conversão.';
$ec_lang['lpn_shp_import_prj_same']='O .prj indica {crs}, o sistema de coordenadas deste projeto, então as coordenadas não foram alteradas.';
$ec_lang['lpn_shp_import_converted']='As coordenadas são latitude e longitude. Foram convertidas para {crs} pela transformação que o mapa usa.';
$ec_lang['lpn_shp_import_prj_other']='O .prj indica {theirs}. Este projeto não indica sistema de coordenadas, então as coordenadas foram lidas como {frame}, sem conversão.';
$ec_lang['lpn_shp_import_refuse_local']='{file} está em latitude e longitude, e este projeto não tem lugar na Terra para o qual possam ser convertidas. Georreferencie-o primeiro em Mapa, Mapa do mundo, Anexar, depois importe de novo.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} indica {theirs}, e este projeto está em {ours}. Nada foi importado e nada foi convertido.';
$ec_lang['lpn_shp_import_refuse_range']='{file} não tem arquivo .prj, e suas coordenadas não são latitudes e longitudes, então não podem ser posicionadas neste projeto.';
$ec_lang['lpn_shp_import_noshp']='{file} não contém arquivo .shp. Selecione o .zip de um shapefile ou o .shp junto com seus .shx, .dbf e .prj (mantenha Ctrl ou Shift pressionado para selecionar vários).';
$ec_lang['lpn_shp_import_manyshp']='{file} contém mais de um shapefile. Importe um de cada vez.';
$ec_lang['lpn_shp_import_unreadable']='{file} não é um shapefile que esta página consiga ler: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Um shapefile é composto de vários arquivos. Selecione o .shp junto com seus .shx, .dbf e .prj (mantenha Ctrl ou Shift pressionado para selecionar vários), ou selecione o .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} não tem arquivo .prj, e seus números não são latitudes e longitudes, mas se ajustam a metros Web Mercator (EPSG:3857), o sistema que o QGIS e os mapas da web usam. Importá-los como EPSG:3857 e convertê-los para este projeto?';
$ec_lang['lpn_shp_import_webmerc_ok']='Importar como EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} indica {theirs}, e lidas nesse sistema suas coordenadas ficam a {km} km deste projeto. Lidas como metros Web Mercator (EPSG:3857), o sistema que o QGIS e os mapas da web usam, ficam onde este projeto está. Importá-los como EPSG:3857 e convertê-los para este projeto?';
$ec_lang['lpn_shp_import_reprojected']='As coordenadas foram convertidas de {theirs} para {ours}.';
$ec_lang['lpn_shp_import_unplaced']='{n} registros têm coordenadas que este projeto não consegue posicionar, como uma latitude além do limite do mapa. Números dos registros: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Um registro tem coordenadas que este projeto não consegue posicionar, como uma latitude além do limite do mapa. Número do registro: {list}.';
$ec_lang['lpn_shapes_import_none']='Nada foi importado de {file}.';
$ec_lang['lpn_shp_import_convert_hint']='Use Converter como… para copiar o projeto para {theirs}, depois importe de novo.';
$ec_lang['lpn_shp_import_damaged']='{file} está danificado ou foi cortado, então nada foi importado.';
$ec_lang['lpn_shp_import_deleted']='{n} registros marcados como excluídos no .dbf não foram importados.';
$ec_lang['lpn_shp_import_deleted_one']='Um registro marcado como excluído no .dbf não foi importado.';
$ec_lang['lpn_dxf_import_paperspace']='no espaço do papel';
$ec_lang['lpn_shapes_import_more']='e mais {n}';
$ec_lang['lpn_survey_read_error']='Esse arquivo não pôde ser lido do seu disco.';
$ec_lang['lpn_survey_cancelled']='Nada foi criado e nada foi alterado.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Esse arquivo não tem nada nele.';
$ec_lang['lpn_survey_err_unreadable']='Esse arquivo não pôde ser lido como uma lista de pontos levantados.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Mais de uma coluna nesse arquivo poderia ser o {axis} ({detail}), e esta página não vai escolher entre elas. Deixe apenas uma delas nomeada como {axis} e tente novamente.';
$ec_lang['lpn_survey_err_no_points']='Nenhuma linha desse arquivo pôde ser lida como um ponto levantado. Linhas lidas: {detail}';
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
$ec_lang['lpn_survey_format_label']='Formato do arquivo:';
$ec_lang['lpn_survey_format_internal']='especificado internamente';
$ec_lang['lpn_survey_create']='Criar nós';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='A primeira linha foi ignorada: ela não nomeia nenhuma coluna que esta página conheça.';
$ec_lang['lpn_survey_type_label']='Tipo de nó:';
$ec_lang['lpn_survey_confirm_junction']='{n} junção(ões) encontrada(s). Continuar?';
$ec_lang['lpn_survey_confirm_reservoir']='{n} reservatório(s) encontrado(s). Continuar?';
$ec_lang['lpn_survey_confirm_tank']='{n} tanque(s) encontrado(s). Continuar?';
$ec_lang['lpn_survey_report_junction']='{n} junção(ões) importada(s), {m} com elevação.';
$ec_lang['lpn_survey_report_reservoir']='{n} reservatório(s) importado(s), {m} com elevação.';
$ec_lang['lpn_survey_report_tank']='{n} tanque(s) importado(s), {m} com elevação.';
$ec_lang['lpn_survey_report_clean']='Todos os pontos do arquivo foram importados sem alteração.';
$ec_lang['lpn_survey_report_notes']='Erros e notas da importação:';
$ec_lang['lpn_survey_sev_error']='erro';
$ec_lang['lpn_survey_sev_warning']='aviso';
$ec_lang['lpn_survey_note_line']='Linha {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Poucas colunas para o formato de arquivo acima.';
$ec_lang['lpn_survey_note_coord_missing']='A célula de {axis} está vazia.';
$ec_lang['lpn_survey_note_bad_coord']='O {axis} não é lido como um número.';
$ec_lang['lpn_survey_note_coord_range']='O {axis} está fora do intervalo que este projeto permite.';
$ec_lang['lpn_survey_note_bad_elev']='Elevação não numérica. Importado sem elevação.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Mais de uma coluna poderia ser a elevação, então nenhuma delas foi lida.';
$ec_lang['lpn_survey_note_blank_rows']='Linhas em branco ignoradas: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Nome já usado antes neste arquivo, novo nome atribuído.';
$ec_lang['lpn_survey_note_id_taken']='Nome já existe no projeto, novo nome atribuído.';
$ec_lang['lpn_survey_note_id_invalid']='Nome não pode ser usado aqui, novo nome atribuído.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Ler a descrição como códigos de campo';
$ec_lang['lpn_survey_codes_tip']='Lê a primeira palavra de cada descrição como um código da tabela. Pontos com o mesmo código de linha formam um único tubo na ordem do arquivo, e WL1 e WL2 são linhas separadas. +0 inicia uma linha, -0 termina uma, e CLO fecha uma. JPN seguido do nome de um ponto liga a esse ponto (Carlson), e o Civil 3D o escreve como CPN.';
$ec_lang['lpn_survey_codes_col_code']='Código';
$ec_lang['lpn_survey_codes_col_type']='Tipo de elemento';
$ec_lang['lpn_survey_codes_add']='Adicionar código';
$ec_lang['lpn_survey_codes_remove']='Remover código';
$ec_lang['lpn_survey_confirm_coded']='{j} junção(ões), {r} reservatório(s), {t} tanque(s) e {p} tubo(s) encontrado(s). Continuar?';
$ec_lang['lpn_survey_report_coded']='{j} junção(ões), {r} reservatório(s), {t} tanque(s) e {p} tubo(s) importado(s), {m} dos nós com elevação.';
$ec_lang['lpn_survey_note_code_unknown']='Código ausente da tabela de códigos, importado como o tipo de nó escolhido acima.';
$ec_lang['lpn_survey_note_code_two_nodes']='Mais de um código de nó, o primeiro foi usado.';
$ec_lang['lpn_survey_note_code_unread']='Nem toda palavra é um código que esta página lê, mantida na descrição.';
$ec_lang['lpn_survey_note_vertex_text']='Nem toda palavra é um código que esta página lê, e um vértice não guarda descrição.';
$ec_lang['lpn_survey_note_join_missing']='JPN ou CPN nomeia um ponto que não está neste arquivo nem no projeto, nenhum tubo foi desenhado para ele.';
$ec_lang['lpn_survey_note_join_no_line']='JPN ou CPN em um ponto sem código de linha, nenhum tubo foi desenhado para ele.';
$ec_lang['lpn_survey_note_pipe_one_node']='Esta linha volta ao mesmo nó sem nenhum outro nó no meio, nenhum tubo foi desenhado para ela.';
$ec_lang['lpn_survey_note_line_one_point']='Único ponto da sua linha, nenhum tubo foi desenhado a partir dele.';
$ec_lang['lpn_survey_note_vertices']='Pontos que viraram vértices de tubo: {detail}. Um vértice não guarda nome, elevação nem descrição.';
$ec_lang['lpn_survey_note_no_desc']='Os códigos de campo estão ligados, mas este arquivo não tem coluna de descrição, então nenhum código foi lido.';
$ec_lang['lpn_survey_note_ring_junction']='Este ponto virou uma junção para que o anel pudesse se fechar.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Este ponto está no mesmo lugar que o nó anterior, então o tubo entre eles tem comprimento zero.';
$ec_lang['lpn_survey_note_node_on_pipe']='Este ponto está exatamente sobre um tubo ao qual não está ligado. Se eles se conectam, adicione JPN para dizê-lo.';
$ec_lang['lpn_settings_demand_model']='Modelo de demanda';
$ec_lang['lpn_settings_demand_model_tip']='Escolha como as junções recebem vazão. Dirigido pela demanda (DDA) entrega toda demanda por inteiro, seja qual for a pressão. Dirigido pela pressão (PDA) entrega menos que a demanda onde a pressão está abaixo da pressão necessária, e somente o solucionador do EPANET o calcula.';
$ec_lang['lpn_settings_demand_model_dda']='Dirigido pela demanda';
$ec_lang['lpn_settings_demand_model_pda']='Dirigido pela pressão';
$ec_lang['lpn_settings_min_pressure']='Pressão mínima';
$ec_lang['lpn_settings_min_pressure_tip']='Informe a pressão igual ou abaixo da qual uma junção não recebe vazão. Use a unidade de pressão deste projeto.';
$ec_lang['lpn_settings_req_pressure']='Pressão necessária';
$ec_lang['lpn_settings_req_pressure_tip']='Informe a pressão igual ou acima da qual uma junção recebe sua demanda total. Ela deve ser maior que a pressão mínima. Use a unidade de pressão deste projeto. Deixe em branco para usar o padrão do EPANET, que é em psi para unidades de vazão dos EUA e em metros nos demais casos.';
$ec_lang['lpn_settings_pressure_exponent']='Expoente de pressão';
$ec_lang['lpn_settings_pressure_exponent_tip']='Informe o expoente da curva que sobe de nenhuma vazão na pressão mínima até a demanda total na pressão necessária.';
$ec_lang['lpn_result_delivered_demand']='Demanda entregue';
$ec_lang['lpn_result_delivered_demand_tip']='A vazão que esta junção realmente recebe no modelo de demanda dirigido pela pressão. É menor que a demanda quando a pressão está abaixo da pressão necessária.';
$ec_lang['lpn_result_demand_deficit']='Déficit de demanda';
$ec_lang['lpn_result_demand_deficit_tip']='A parte da demanda desta junção que não é entregue, porque a pressão está abaixo da pressão necessária.';
$ec_lang['lpn_pda_deficit_note']='Junções que recebem menos que sua demanda: {n}.';
$ec_lang['lpn_diag_pda_pressures']='A pressão necessária deve ser maior que a pressão mínima. Altere uma delas em Configurações.';
$ec_lang['lpn_inp_drop_pressure_unit']='Este arquivo indica uma unidade de pressão diferente da que esta página lê para a sua unidade de vazão, que é psi para unidades dos EUA e metros nos demais casos. Toda pressão do arquivo é lida assim, então verifique as configurações de válvulas, os emissores e os limites dirigidos pela pressão que ele contém. A linha é mantida e é gravada de volta.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Captura de tela';
$ec_lang['lpn_screenshot_tip']='Capturar uma imagem da área do mapa que você arrastar, em resolução maior que a da tela. Faça anotações nela e depois copie-a para um relatório com o botão Copiar. Clique sem arrastar para capturar o mapa inteiro.';
$ec_lang['lpn_screenshot_hint']='Arraste um retângulo sobre o mapa, ou clique para o mapa inteiro. Esc cancela.';
$ec_lang['lpn_screenshot_copied']='Captura de tela copiada.';
$ec_lang['lpn_screenshot_saved']='A área de transferência não está disponível aqui, então a captura de tela foi baixada como um arquivo PNG.';
$ec_lang['lpn_screenshot_no_basemap']='O mapa de ruas ou a imagem de satélite não puderam ser incluídos.';
$ec_lang['lpn_screenshot_failed']='A captura de tela não pôde ser feita.';
$ec_lang['lpn_snip_hint_free']='Arraste ao redor da área a recortar, ou clique para o mapa inteiro. Esc cancela.';
$ec_lang['lpn_snip_tip_rect']='Recortar um retângulo (S)';
$ec_lang['lpn_snip_tip_free']='Recortar uma forma livre (S)';
$ec_lang['lpn_snip_tip_mode']='Forma do recorte';
$ec_lang['lpn_snip_tip_map']='Captura de tela do mapa inteiro';
$ec_lang['lpn_snip_tip_pen']='Caneta';
$ec_lang['lpn_snip_tip_eraser']='Borracha: clique em um traço para removê-lo (E)';
$ec_lang['lpn_snip_tip_undo']='Desfazer (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Refazer (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Copiar (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='O tamanho da imagem como múltiplo da área na tela. Um múltiplo maior é mais nítido e gera um arquivo maior.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Abrir o aplicativo';
$ec_lang['lpn_guide_page_desc']='Manual do usuário do {name}: uma página para cada capítulo, do mapa e das Propriedades aos cenários, à análise de vazão de incêndio e à análise de criticidade.';
$ec_lang['lpn_guide_page_what']='O {name} é um aplicativo web gratuito para modelar redes de distribuição de água, uma extensão do EPANET.';
$ec_lang['lpn_guide_page_missing']='Este capítulo não existe. Os capítulos estão listados abaixo.';
$ec_lang['lpn_guide_text_demands_box']='Lista as categorias de demanda da junção selecionada, uma linha para cada, com a demanda base e o padrão de demanda de cada categoria. O botão de mais adiciona uma categoria. Com mais de uma categoria, a Demanda base em Propriedades é o total delas e é somente leitura. Os clientes agrupados na junção são listados com sua demanda. Em um cenário, uma edição é um valor individual e a Base não é alterada.';
$ec_lang['lpn_guide_scn_move_term']='Mover ou mesclar entre cenários';
$ec_lang['lpn_guide_scn_move_def']='<p>Para mover ou mesclar elementos de um cenário para outro, abra a Tabela deles, use o menu de contexto do botão direito para <strong>Mostrar cenários</strong> e depois defina, em cada cenário, a chave <strong>Está ativo</strong> e <strong>Limpar valor individual</strong> como desejar.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Abaixo da tabela, <strong>Resultados por elemento</strong> lista uma linha por elemento do tipo escolhido em <strong>Tipo de elemento</strong>, com uma coluna para cada resultado marcado em cada cenário, por exemplo a pressão em cada junção em Base, Dia máximo e Hora de pico. Um cenário com duração total de simulação é tomado no passo de tempo na tela, ou no seu último passo se a execução terminar antes, e cada título mostra o horário lido. Um cenário que não pode ser resolvido mantém colunas em branco e uma nota que diz o motivo, e um cenário que não convergiu é marcado (não convergiu) em seus títulos. Copiar coloca a tabela na área de transferência como texto separado por tabulações, pronto para colar em uma planilha. <strong>Baixar CSV</strong> salva a mesma tabela como arquivo. Ambos levam as unidades nos títulos e os números completos, sem o arredondamento mostrado na caixa. O sinal de uma vazão mostra apenas o sentido que o solucionador adotou para o tubo; fora do solucionador, só serve para mostrar, nesta tabela, se uma vazão mudou de sentido entre cenários.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Quando o projeto tem uma simulação de período estendido, escolha <strong>Um incêndio com duração definida</strong> em <strong>Passo do relatório testado</strong>. A <strong>Vazão de incêndio exigida</strong> é então retirada na única junção selecionada no mapa, começando no horário de <strong>Início do incêndio</strong> e durando a <strong>Duração do incêndio</strong>, ambos múltiplos inteiros do passo de tempo do padrão. A simulação inteira é executada em uma cópia da rede e comparada com a mesma simulação sem o incêndio. O resumo informa se a junção mantém a <strong>Pressão residual a manter</strong> durante o incêndio, a menor pressão em qualquer ponto, se algum tanque se esvazia e se o sistema se recupera depois do incêndio. Uma tabela dá o menor nível de cada tanque, e outra dá a pressão na junção do incêndio em cada passo do relatório.</p>';
$ec_lang['lpn_ex_valves_title']='Tipos de válvula, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Um reservatório no alto de um morro alimenta um ponto de distribuição por meio de uma PBV, com uma PRV, uma PSV, uma FCV, uma TCV e uma GPV derivadas dele, cada uma regulando na rede resolvida. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_ex_extension_si_title']='Extensão de Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Um modelo de extensão de adutora com cenários de teste de calibração. O sistema existente é modelado como um reservatório e uma bomba com base em um teste de vazão em hidrante, em Johnson City, Texas. Um novo anel de adutora de 300 mm e 200 mm é ligado a ele. Uma junção de hidrante fornece 95 L/s com 14 m de pressão residual. Litros por segundo, com metros e milímetros.';
$ec_lang['lpn_ex_extension_title']='Extensão de Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Um modelo de extensão de adutora com cenários de teste de calibração. O sistema existente é modelado como um reservatório e uma bomba com base em um teste de vazão em hidrante, em Johnson City, Texas. Um novo anel de adutora de 12 pol. e 8 pol. é ligado a ele. Uma junção de hidrante fornece 1.500 gpm com 20 psi de pressão residual. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_ex_well_si_title']='Poço e tanque de Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Um poço, bomba, válvula de retenção, anel e tanque elevado, com uma simulação de período estendido de 24 horas e cenários para Dia máximo e Hora de pico, em Munday, Texas. Uma junção de hidrante fornece 32 L/s com 14 m de pressão residual. Litros por segundo, com metros e milímetros.';
$ec_lang['lpn_ex_well_title']='Poço e tanque de Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Um poço, bomba, válvula de retenção, anel e tanque elevado, com uma simulação de período estendido de 24 horas e cenários para Dia máximo e Hora de pico, em Munday, Texas. Uma junção de hidrante fornece 500 gpm com 20 psi de pressão residual. Galões por minuto, com pés e polegadas.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='Clique para limpar este valor individual.';
$ec_lang['lpn_ovm_dot_alt']='Este valor individual está guardado na alternativa "{alternative}".';
$ec_lang['lpn_ovm_dot_alt_shared']='Este valor individual está guardado na alternativa "{alternative}", também usada por {list}; por isso, limpá-lo ou editá-lo altera esses também.';
$ec_lang['lpn_ovm_dot_set_from']='Herdado de {name}. Clique para torná-lo um valor individual neste cenário, mantendo o valor mostrado.';
$ec_lang['lpn_morph_vertex']='Vértice';
$ec_lang['lpn_morph_vertex_base']='Uma junção só pode ser transformada em vértice em Base, porque as curvas de um tubo são as mesmas em todos os cenários.';
$ec_lang['lpn_morph_vertex_base_ask']='Uma junção só pode ser transformada em vértice em Base, porque as curvas de um tubo são as mesmas em todos os cenários. Mudar para Base e transformar?';
$ec_lang['lpn_morph_vertex_switch']='Mudar para Base e transformar';
$ec_lang['lpn_morph_vertex_type']='{id} não foi transformado em vértice: somente uma junção pode virar vértice.';
$ec_lang['lpn_morph_vertex_links']='{id} não foi transformado em vértice: ele liga {n} tubos, e um vértice pertence a exatamente um tubo, de modo que uma junção deve ligar exatamente dois.';
$ec_lang['lpn_morph_vertex_kind']='{id} não foi transformado em vértice: uma bomba ou uma válvula está ligada a ele, e um vértice pertence somente a um tubo.';
$ec_lang['lpn_morph_vertex_loop']='{id} não foi transformado em vértice: seus dois tubos ligam a mesma outra junção, e um tubo não pode começar e terminar na mesma junção.';
$ec_lang['lpn_morph_vertex_demand']='{id} não foi transformado em vértice: ele tem demanda ou coeficiente de emissor, e um vértice não tem nenhum dos dois. Defina-os como 0 primeiro.';
$ec_lang['lpn_morph_vertex_customers']='{id} não foi transformado em vértice: há Clientes ligados a ele, e um vértice não tem nenhum.';
$ec_lang['lpn_morph_vertex_text']='{id} não foi transformado em vértice: há um Texto preso a ele.';
$ec_lang['lpn_morph_vertex_pipes']='{id} não foi transformado em vértice: seus dois tubos diferem em diâmetro ou rugosidade, e um tubo não pode ter os dois.';
$ec_lang['lpn_morph_vertex_own']='{id} não foi transformado em vértice: ele tem elevação, etiqueta, descrição ou outros dados próprios, e um vértice não tem nenhum. Limpe esses dados primeiro.';
$ec_lang['lpn_morph_vertex_clear_both']='Limpar a elevação {elev} e as demandas {demands} de {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='Limpar a elevação {elev} de {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='Limpar as demandas {demands} de {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='Limpar a qualidade inicial {quality} de {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='A qualidade inicial {quality} também é limpa.';
$ec_lang['lpn_morph_vertex_done']='{n} transformado(s) em vértices. Em cada um, os dois tubos agora são um só, que mantém o ID e os valores do primeiro deles.';
$ec_lang['lpn_calc_hint']='Quando "Recalcular automaticamente" está ligado, este comando não é necessário.';
$ec_lang['lpn_calc_hint_mute']='Não mostrar isto de novo';
$ec_lang['lpn_replace_selected_only']='Somente os elementos selecionados';
$ec_lang['lpn_dxf_note_headloss']='Fórmula de perda de carga: {formula} ({code}). ROUGHNESS é o coeficiente de rugosidade dessa fórmula.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Multiplicador de demanda: {n}.';
$ec_lang['lpn_dxf_sections_header']='Seções EPANET desta rede: padrões, controles, regras, tempos, opções e outras configurações que os blocos não podem conter. O EPANET++ lê este texto de volta quando o DXF é importado. Você pode mover este texto ou congelar sua camada; mantenha-o na camada {layer}.';
$ec_lang['lpn_dxf_curve_points']='Pontos da curva de carga da bomba (vazão, carga)';
$ec_lang['lpn_file_import_msx']='Arquivo EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='Anexa um arquivo EPANET-MSX (.msx) a este projeto ou mostra o que já está anexado. Ele é mantido com o projeto, gravado de volta sem alteração e executado pelo mecanismo EPANET-MSX em uma simulação de período estendido.';
$ec_lang['lpn_file_export_item_msx']='Arquivo EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='Baixa o arquivo EPANET-MSX anexado exatamente como foi importado.';
$ec_lang['lpn_msx_report_heading']='Anexado: {file}';
$ec_lang['lpn_msx_report_kept']='Este arquivo EPANET-MSX é mantido com o projeto e gravado de volta sem alteração quando o arquivo EPANET-MSX é exportado. A qualidade da água está definida como Multiespécies (EPANET-MSX) em Configurações, Cálculo, Qualidade, de modo que uma simulação de período estendido executa todas as espécies do arquivo.';
$ec_lang['lpn_msx_report_species']='Espécies no arquivo: {list}.';
$ec_lang['lpn_msx_report_no_species']='Nenhuma espécie está listada no arquivo.';
$ec_lang['lpn_msx_too_big']='{file} é grande demais para ser mantido no armazenamento do navegador e, por isso, não foi anexado.';
$ec_lang['lpn_msx_report_missing']='IDs do arquivo que esta rede não tem: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} não parece ser um arquivo EPANET-MSX: ele não tem a seção [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Arquivo EPANET-MSX anexado: {file}';
$ec_lang['lpn_msx_removed']='{file} foi removido deste projeto.';
$ec_lang['lpn_quality_msx']='Multiespécies (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Espécie';
$ec_lang['lpn_quality_msx_species_tip']='A espécie EPANET-MSX que as cores do mapa, o painel Tabelas e o painel Gráfico mostram. Todas as espécies do arquivo são calculadas na mesma execução, de modo que alterar isto não exige nova execução. Os valores estão nas unidades que o arquivo EPANET-MSX declara: massa por litro para uma espécie no seio do líquido, massa por unidade de área para uma espécie na parede.';
$ec_lang['lpn_quality_msx_none']='Nenhum arquivo EPANET-MSX está anexado a este projeto. Anexe um em Arquivo, Importar, Rede, Arquivo EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='O valor desta espécie EPANET-MSX, calculado pelo mecanismo EPANET-MSX, nas unidades que o arquivo EPANET-MSX declara. Para um trecho, é a média ao longo do trecho.';
$ec_lang['lpn_inpup_ask_title']='Importar {file}';
$ec_lang['lpn_inpup_lead']='Escolha onde importar este arquivo EPANET: em um novo projeto ou neste projeto.\n\nNa importação, os elementos são casados pelo ID. Os valores são alterados nos elementos correspondentes, os elementos encontrados só no arquivo são adicionados e os elementos encontrados só neste projeto ficam sem alteração.';
$ec_lang['lpn_inpup_how']='Neste projeto, os elementos são casados pelo ID. Os valores são alterados nos elementos correspondentes, os elementos encontrados só no arquivo são adicionados e os elementos encontrados só neste projeto ficam sem alteração.';
$ec_lang['lpn_inpup_base_note']='Escolher Base não limpa nenhum valor individual de cenário.';
$ec_lang['lpn_inpup_btn_new']='Um novo projeto';
$ec_lang['lpn_inpup_btn_project']='Este projeto, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, aberto agora';
$ec_lang['lpn_inpup_btn_newscn']='Um novo cenário, filho de {parent}';
$ec_lang['lpn_inpup_newscn_name']='Nome, se você escolher um novo cenário';
$ec_lang['lpn_inpup_new_scn']='Criou o cenário {scenario}, filho de {parent}, e o abriu.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Um novo cenário';
$ec_lang['lpn_inpup_new_scn_basic']='Criou o cenário {scenario} e o abriu.';
$ec_lang['lpn_inpup_new_none']='Nenhum cenário foi criado.';
$ec_lang['lpn_survey_where_title']='Importar pontos levantados';
$ec_lang['lpn_survey_where_lead']='Cada ponto vira um nó. Escolha para onde os nós vão.';
$ec_lang['lpn_survey_where_note']='Em um cenário, os nós ficam inativos em Base e ativos somente nele. Escolher Base os adiciona a Base, de modo que todo cenário os herda.';
$ec_lang['lpn_inpup_title']='Atualizar a partir de arquivo EPANET';
$ec_lang['lpn_gjup_lead']='Escolha onde importar este arquivo GeoJSON: em um novo projeto ou neste projeto.\n\nNa importação, os elementos são casados pelo ID. Os valores são alterados nos elementos correspondentes, os elementos encontrados só no arquivo são adicionados e os elementos encontrados só neste projeto ficam sem alteração.';
$ec_lang['lpn_gjup_title']='Atualizar a partir de arquivo GeoJSON';
$ec_lang['lpn_gjup_h_notes']='Notas da importação';
$ec_lang['lpn_inpup_heading']='{file} importado em {scenario} de {project}';
$ec_lang['lpn_inpup_counts']='Valores alterados ({n}), em elementos ({m}). Elementos adicionados ({a}). Elementos mantidos que o arquivo não contém ({k}).';
$ec_lang['lpn_inpup_undo']='Desfazer reverte tudo isso em um único passo.';
$ec_lang['lpn_inpup_nothing']='Todo valor do arquivo que corresponde a um elemento daqui já é igual em {scenario}.';
$ec_lang['lpn_inpup_status']='{file} importado em {scenario} de {project}. Valores alterados ({n}). Elementos adicionados ({a}).';
$ec_lang['lpn_inpup_h_changed']='Valores alterados';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} para {new}';
$ec_lang['lpn_inpup_more']='mais {n}';
$ec_lang['lpn_inpup_blank']='em branco';
$ec_lang['lpn_inpup_h_added']='Elementos adicionados';
$ec_lang['lpn_inpup_h_kept']='Mantidos, fora do arquivo';
$ec_lang['lpn_inpup_h_na']='Não aplicado';
$ec_lang['lpn_inpup_na_general']='O arquivo também contém {items}. Eles não foram aplicados.';
$ec_lang['lpn_inpup_na_type']='O arquivo indica um tipo diferente para estes elementos, de modo que nenhum de seus valores foi alterado: {ids}';
$ec_lang['lpn_inpup_na_owned']='O tipo de tubulação define alguns valores destes tubos, de modo que esses valores não foram alterados: {ids}';
$ec_lang['lpn_inpup_na_roughness']='A rugosidade não foi aplicada, porque este projeto usa a fórmula de Darcy-Weisbach e, nesse caso, a rugosidade não é comparada.';
$ec_lang['lpn_inpup_na_geo']='Os elementos que existem somente no arquivo ({n}) não foram adicionados, porque o arquivo e este projeto usam sistemas de coordenadas diferentes.';
$ec_lang['lpn_inpup_na_refs']='Estes elementos adicionados se referem a um padrão ou curva que este projeto não tem, de modo que a referência foi omitida: {ids}';
$ec_lang['lpn_inpup_na_msx']='O arquivo .msx escolhido junto com este arquivo não foi lido. Para anexá-lo a este projeto, escolha-o sozinho.';
$ec_lang['lpn_inpup_refused_heading']='Nada foi alterado em {project}.';
$ec_lang['lpn_inpup_refused_lead']='As unidades do arquivo diferem das unidades deste projeto, e esta página não converte números de um arquivo. Importe o arquivo como um novo projeto ou abra um projeto que use as mesmas unidades.';
$ec_lang['lpn_inpup_unit_row']='{family}: o arquivo usa {file} e este projeto usa {project}.';
$ec_lang['lpn_inpup_method_row']='Fórmula de perda de carga: o arquivo usa {file} e este projeto usa {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='A fórmula de perda de carga do arquivo difere da fórmula deste projeto, e esta página não converte valores de rugosidade. Importe o arquivo como um novo projeto ou abra um projeto que use a mesma fórmula.';
$ec_lang['lpn_inpup_refused_lead_both']='As unidades e a fórmula de perda de carga do arquivo diferem das deste projeto, e esta página não converte números de um arquivo. Importe o arquivo como um novo projeto ou abra um projeto que use as mesmas unidades e a mesma fórmula.';
$ec_lang['lpn_inpup_failed']='A atualização parou antes de terminar, de modo que nada em {project} foi alterado. Importe o arquivo como um novo projeto para abri-lo. Motivo: {reason}';
$ec_lang['lpn_inpup_i_positions']='posições de elementos existentes';
$ec_lang['lpn_inpup_i_connections']='conexões';
$ec_lang['lpn_inpup_i_descriptions']='descrições';
$ec_lang['lpn_inpup_i_patterns']='padrões';
$ec_lang['lpn_inpup_i_curves']='curvas';
$ec_lang['lpn_inpup_i_controls']='controles';
$ec_lang['lpn_inpup_i_rules']='regras';
$ec_lang['lpn_inpup_i_options']='opções';
$ec_lang['lpn_roughness_method_note']='⚠ Tubos com rugosidade fora da faixa normal para {method}: {n}. Os valores não foram alterados e podem ter sido digitados para outro método de atrito.';
$ec_lang['lpn_field_cv_tip']='Este tubo deixa passar água somente do seu nó inicial para o seu nó final, como faz uma válvula de retenção. Se a vazão fosse se inverter, o tubo se fecha até poder escoar para a frente de novo. O EPANET chama este status de CV.';
$ec_lang['lpn_theme_hc']='Alto contraste';
$ec_lang['lpn_theme_amber']='Âmbar';
$ec_lang['lpn_theme_green']='Verde';
$ec_lang['lpn_theme_platinum']='Platina';
$ec_lang['lpn_theme_rounded']='Arredondado';
$ec_lang['lpn_theme_desktop']='Área de trabalho';
$ec_lang['lpn_theme_newspaper']='Jornal';
$ec_lang['lpn_theme_arcade']='Fliperama';
$ec_lang['lpn_theme_space']='Espaço';
$ec_lang['lpn_theme_prairie']='Pradaria';
$ec_lang['lpn_ovl_clear_same']='Limpar valores individuais iguais ao herdado';
$ec_lang['lpn_ovl_clear_same_ask']='Limpar os valores individuais de {name} que são iguais ao valor herdado ({n} no total)? Cada valor continua como está e volta a ser herdado. Desfazer reverte isto.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Limpar restaura {value}, {source}.';
$ec_lang['lpn_settings_held_from']='o valor em {parent}';
$ec_lang['lpn_settings_held_default']='o padrão';
$ec_lang['lpn_settings_held_none']='nenhum texto';
$ec_lang['lpn_dem_scenario']='As elevações escritas aqui são valores individuais no cenário {scenario}.';
$ec_lang['lpn_dem_base']='As elevações escritas aqui vão para Base, de modo que todo cenário que não tenha um valor individual de elevação as herda.';
$ec_lang['lpn_settings_grp_size']='Tamanho';
$ec_lang['lpn_settings_grp_angle']='Ângulo';
$ec_lang['lpn_settings_grp_zoom']='Zoom';
$ec_lang['lpn_settings_grp_positions']='Posições';
$ec_lang['lpn_settings_grp_thematic']='Temático';
$ec_lang['lpn_time_run_unbalanced']='Passos de tempo não balanceados ({n}).';
$ec_lang['lpn_time_run_warnings']='Avisos ({n}).';
$ec_lang['lpn_time_run_see_report']='Veja o {report}.';
$ec_lang['lpn_scncmp_progress']='Resolvendo o cenário {done} de {total}…';
$ec_lang['lpn_scncmp_stopped']='Parado após {done} de {total} cenários. Os resultados abaixo são os que já terminaram.';
$ec_lang['lpn_scnres_title']='Resultados por elemento';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Marque pelo menos um resultado para mostrar.';
$ec_lang['lpn_scnres_empty']='Este projeto não tem nenhum destes elementos.';
$ec_lang['lpn_scnres_time_note']='Um cenário com duração total de simulação é lido no passo de tempo na tela, {time}, ou no seu último passo se a execução terminar antes. Cada título mostra o horário lido.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(regime permanente)';
$ec_lang['lpn_scnres_not_converged']='(não convergiu)';
$ec_lang['lpn_scnres_not_converged_note']='Uma coluna marcada com {mark} mostra os últimos resultados que o solucionador alcançou antes de parar sem convergir.';
$ec_lang['lpn_scnres_failed']='{scenario} não pôde ser resolvido, de modo que suas colunas estão em branco. {why}';
$ec_lang['lpn_scnres_flow_tip']='O sinal de uma vazão é o sinal de direção interno do solucionador. Ele não tem uso fora do solucionador, exceto para mostrar aqui se uma vazão mudou de direção entre cenários.';
$ec_lang['lpn_scnres_stale']='Recalcular está desligado, de modo que os resultados no mapa e no painel Tabelas são de uma resolução anterior. As colunas de {scenario} aqui são resolvidas a partir das entradas atuais e podem diferir deles.';
$ec_lang['lpn_report_copy_html']='Copiar HTML';
$ec_lang['lpn_demand_cats']='Demanda: categorias';
$ec_lang['lpn_demand_total_tip']='O total das demandas base de todas as categorias de demanda desta junção. Para alterar uma categoria, abra a caixa Demanda: categorias.';
$ec_lang['lpn_when']='Passo do relatório testado';
$ec_lang['lpn_when_now']='O passo do relatório na tela';
$ec_lang['lpn_when_hour']='Um passo do relatório escolhido';
$ec_lang['lpn_when_minp']='O passo do relatório de menor pressão';
$ec_lang['lpn_when_all']='Todos os passos do relatório, pior caso';
$ec_lang['lpn_when_step']='Passo do relatório';
$ec_lang['lpn_when_run']='A simulação inteira';
$ec_lang['lpn_dur_option']='Um incêndio com duração definida';
$ec_lang['lpn_dur_start']='Início do incêndio';
$ec_lang['lpn_dur_junction']='Junção do incêndio';
$ec_lang['lpn_dur_junction_none']='Nenhuma selecionada. Selecione uma junção no mapa.';
$ec_lang['lpn_dur_junction_many']='Várias estão selecionadas. Selecione uma única junção no mapa.';
$ec_lang['lpn_dur_length']='Duração do incêndio';
$ec_lang['lpn_dur_length_tip']='Horas e minutos, como 2:00. A vazão de incêndio é a Vazão de incêndio exigida, retirada na única junção selecionada no mapa desde o horário de início, por esse tempo. A simulação de período estendido inteira é executada em uma cópia da rede e comparada com a mesma execução sem o incêndio. O início e a duração devem ser múltiplos inteiros do passo de tempo do padrão. O sistema conta como recuperado quando, no último passo do relatório, nenhuma junção está a mais de cerca de 0,14 psi (1 kPa) e nenhum tanque a mais de cerca de 0,3 ft (0,1 m) da execução sem o incêndio.';
$ec_lang['lpn_dur_no_junction']='Selecione uma junção para o incêndio.';
$ec_lang['lpn_dur_bad_time']='O início e a duração devem ser múltiplos inteiros do passo de tempo do padrão, {step}, e o incêndio deve começar dentro da simulação.';
$ec_lang['lpn_dur_head']='Vazão de incêndio de {flow} na junção {id}, de {start} a {end}.';
$ec_lang['lpn_dur_holds']='✓ A junção {id} mantém pelo menos {pressure} durante o incêndio, acima da pressão residual de {residual}, às {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Apenas {delivered} da vazão de incêndio de {flow} é fornecida na junção {id}, às {time}, de modo que a pressão residual não é um teste desse incêndio.';
$ec_lang['lpn_dur_fails']='⚠ A junção {id} cai para {pressure} durante o incêndio, abaixo da pressão residual de {residual}, às {time}.';
$ec_lang['lpn_dur_lowest']='A menor pressão em qualquer ponto é {pressure}, na junção {id}, às {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Nenhum tanque se esvazia.';
$ec_lang['lpn_dur_empties']='⚠ O tanque {id} se esvazia às {time}. As pressões a partir desse passo não são lidas.';
$ec_lang['lpn_dur_recovers']='✓ O sistema se recupera depois do incêndio: às {time}, o último passo do relatório, nenhuma junção difere da execução sem o incêndio em mais de {pressure} e nenhum tanque em mais de {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ Às {time}, o último passo do relatório, o tanque {id} não voltou ao seu nível sem o incêndio. A diferença é {level}, para uma tolerância de {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ Às {time}, o último passo do relatório, a junção {id} não voltou à sua pressão sem o incêndio. A diferença é {pressure}, para uma tolerância de {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='O incêndio dura até o fim da simulação, de modo que a recuperação depois dele não é avaliada.';
$ec_lang['lpn_dur_recovery_cut']='A simulação parou antes do fim, de modo que a recuperação depois do incêndio não é avaliada.';
$ec_lang['lpn_dur_col_pressure']='Pressão na junção do incêndio';
$ec_lang['lpn_dur_col_nofire']='Pressão sem o incêndio';
$ec_lang['lpn_dur_col_low']='Menor nível atingido';
$ec_lang['lpn_col_level']='Nível';
$ec_lang['lpn_dur_col_margin']='Acima da menor profundidade da água';
$ec_lang['lpn_dur_col_drop']='Queda desde o início';
$ec_lang['lpn_dur_col_end']='Nível no fim';
$ec_lang['lpn_dur_col_end_nofire']='Nível no fim sem o incêndio';
$ec_lang['lpn_crit_col_hours']='Horas abaixo do mínimo';
$ec_lang['lpn_crit_col_stopped']='Execução parada em';
$ec_lang['lpn_crit_col_empty']='Tanque se esvazia';
$ec_lang['lpn_ds_run_note']='Avaliado ao longo de toda a simulação, em cada passo do relatório.';
$ec_lang['lpn_ds_limit_at']='Passo do relatório limitante: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ Com uma escala de demanda de {m}, um tanque se esvazia às {time}.';
$ec_lang['lpn_ds_lowest_at_time']='Com uma escala de demanda de {m}, a menor pressão é {pressure}, na junção {id}, às {time}.';
$ec_lang['lpn_crit_run_note']='Cada interrupção foi simulada ao longo de toda a simulação ({n} passos do relatório).';
$ec_lang['lpn_ff_working_steps']='Trabalhando: passo do relatório {step} de {steps}, junção {done} de {total}.';
$ec_lang['lpn_ff_col_hour']='Passo de menor vazão';
$ec_lang['lpn_ds_col_hour']='Passo de menor pressão';
$ec_lang['lpn_ff_no_steps']='Um tanque se esvazia às {time}, antes que o primeiro passo do relatório pudesse ser testado, de modo que nenhum passo foi testado.';
$ec_lang['lpn_ff_tank_empties']='Um tanque se esvazia às {time}; os passos a partir daí não foram testados.';
$ec_lang['lpn_crit_col_lowest_tip']='Lida somente antes de um tanque se esvaziar. Depois desse passo, as junções que ficam sem fonte registram pressões sem sentido; a coluna Tanque se esvazia informa o passo.';
$ec_lang['lpn_crit_empty_note']='As menores pressões são lidas antes de um tanque se esvaziar. As junções abaixo do mínimo incluem as que ficam sem fonte a partir desse passo.';
$ec_lang['lpn_ff_at_step']='Testado no passo do relatório {time}.';
$ec_lang['lpn_ff_at_minp']='Testado às {time}, o passo do relatório com a menor pressão entre as junções testadas.';
$ec_lang['lpn_ff_at_all']='Pior de {n} passos do relatório. Cada linha mostra o passo com a menor vazão disponível para aquela junção.';
$ec_lang['lpn_ff_col_more']='Quantos outros';
$ec_lang['lpn_crit_col_unserved_peak']='Maior demanda não atendida';
$ec_lang['lpn_file_import_dxfnet']='Arquivo DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='Cria um novo projeto a partir de um arquivo DXF que esta página exportou. Os blocos e polilinhas nas camadas que começam com C-WATR-MODL- são lidos com seus atributos. Qualquer outra coisa no desenho é listada e não é lida.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Estas camadas não começam com {prefix}, de modo que nada nelas foi lido.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Estas camadas começam com {prefix}, mas não continuam com um código de elemento que esta página grava (NODE, LINK, RESV, TANK, PUMP, VALV ou CUST) e depois uma alternativa, de modo que nada nelas foi lido.';
$ec_lang['lpn_dxfnet_note_alternative']='Estas camadas pertencem a uma alternativa diferente de {alt}, a que foi lida, de modo que nada nelas foi lido.';
$ec_lang['lpn_dxfnet_note_alt_read']='O desenho não tem alternativa BASE. A alternativa {alt} foi lida.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Estas bombas indicam um ID de curva que outra bomba usa com pontos diferentes. A primeira curva foi mantida.';
$ec_lang['lpn_dxfnet_note_shapes']='Estas camadas contêm Figuras, que esta importação não lê. Use Importar, Figuras, Arquivo DXF para elas.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Estas entidades não são de um tipo que esta importação lê na sua camada, e não foram importadas.';
$ec_lang['lpn_dxfnet_note_paper_space']='Entidades no espaço do papel que não foram lidas: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Estas tags de atributo não são as que esta página grava para o seu bloco, e seus valores não foram importados.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Estes blocos não são o bloco que esta página grava para a sua camada, e não foram importados.';
$ec_lang['lpn_dxfnet_note_bad_id']='Estes elementos têm um ID em branco, com mais de 31 caracteres, ou que contém um espaço, um ponto e vírgula ou aspas, e não foram importados.';
$ec_lang['lpn_dxfnet_note_dup_id']='Estes IDs são indicados por mais de um elemento do mesmo tipo. Somente o primeiro foi importado.';
$ec_lang['lpn_dxfnet_note_no_position']='Estes blocos não têm posição utilizável e não foram importados.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Estas polilinhas não têm bloco no meio para indicar o ID e as propriedades do trecho, e não foram importadas.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Estes blocos de trecho não têm polilinha passando pelo meio e não foram importados.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Estes ramais terminam onde não há bloco de cliente e não foram importados.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Estes trechos têm uma extremidade onde dois nós ficam no mesmo ponto, de modo que não é possível determinar em qual nó o trecho termina, e eles não foram importados.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Estes trechos têm uma extremidade onde não há nó e não foram importados.';
$ec_lang['lpn_dxfnet_note_end_loop']='Estes trechos começam e terminam no mesmo nó e não foram importados.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Estas bombas não indicam curva de carga, de modo que Calcular não dará os resultados originais até que cada uma receba uma curva.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='O arquivo leia-me indica um sistema de coordenadas que esta página não conhece, de modo que o desenho foi aberto como uma grade, sem lugar em um mapa.';
$ec_lang['lpn_dxfnet_note_method']='A fórmula de perda de carga não está no arquivo, de modo que se supôs Hazen-Williams. Os valores de rugosidade foram lidos como o C de Hazen-Williams.';
$ec_lang['lpn_dxfnet_note_geo_export']='Este desenho foi exportado de um projeto em latitude e longitude. Ele abre em {crs}, em metros, no mesmo lugar do mapa.';
$ec_lang['lpn_dxfnet_note_sections_read']='As seções EPANET incorporadas ao desenho foram lidas: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='As seções EPANET incorporadas ao desenho não puderam ser lidas como um arquivo EPANET, de modo que nenhuma foi importada.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} junções, reservatórios e tanques.';
$ec_lang['lpn_dxfnet_count_links']='{n} tubos, bombas e válvulas.';
$ec_lang['lpn_dxfnet_count_customers']='{n} clientes.';
$ec_lang['lpn_dxfnet_held_custom']='propriedades personalizadas';
$ec_lang['lpn_dxfnet_held_text']='itens de Texto do mapa e posições de rótulos colocados à mão';
$ec_lang['lpn_dxfnet_note_unit_unknown']='O desenho indica estas unidades, que esta página não conhece. As unidades em uso foram mantidas para elas.';
$ec_lang['lpn_dxfnet_note_coord_unit']='O desenho indica suas coordenadas em {coord} e seus comprimentos em {length}. As coordenadas foram lidas como {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Os ramais destes clientes não começam em um tubo nem em um nó. Os clientes foram colocados sem conexão.';
$ec_lang['lpn_dxfnet_note_not_held']='Um arquivo DXF não guarda estes itens, de modo que nenhum foi importado:';
$ec_lang['lpn_dxfnet_none']='Nada foi importado de {file}. Ele não tem blocos em camadas que começam com {prefix} que esta página possa ler.';
$ec_lang['lpn_dxfnet_report_lead']='O que não foi lido, e cada alteração feita durante a importação, está listado abaixo com a camada, o bloco ou o ID em questão:';
$ec_lang['lpn_shapes_every_scenario']='As Figuras aparecem em todos os cenários.';
$ec_lang['lpn_shapes_this_scenario']='As Figuras aparecem somente em {scenario}.';
$ec_lang['lpn_library_import_every_scenario']='Todos os cenários podem usá-los.';
$ec_lang['lpn_menu_back']='Voltar';
$ec_lang['lpn_diag_valve_conflict']='Estas válvulas de controle estão ligadas entre si de um modo que o EPANET não permite, como duas válvulas redutoras de pressão em série. Insira um tubo curto entre elas:';
$ec_lang['lpn_diag_gpv_curve_order']='As curvas de perda de carga destas válvulas de uso geral não podem ser lidas: cada vazão deve ser maior que a anterior, e uma curva com um ponto precisa de uma vazão acima de zero:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Estas válvulas de uso geral têm uma curva de perda de carga com apenas um ponto, de modo que sua perda de carga foi tomada como proporcional à vazão, passando por esse ponto: {ids}';
$ec_lang['lpn_gis_title']='Camadas de fundo de um servidor SIG';
$ec_lang['lpn_gis_unlocatable']='As camadas de fundo exigem um projeto situado na Terra.';
$ec_lang['lpn_gis_kind']='Tipo de servidor';
$ec_lang['lpn_gis_kind_xyz']='URL de blocos';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Endereço do servidor';
$ec_lang['lpn_gis_wms_layers']='Nomes das camadas WMS (separados por vírgula)';
$ec_lang['lpn_gis_add']='Adicionar camada';
$ec_lang['lpn_gis_menu']='Adicionar camada…';
$ec_lang['lpn_gis_draw']='Mostrar';
$ec_lang['lpn_gis_opacity']='Opacidade';
$ec_lang['lpn_gis_note']='Adicionar uma camada envia a área na tela, e o seu endereço IP, ao servidor que você indica. Abrir um projeto que contém uma camada os envia de novo.';
$ec_lang['lpn_gis_err_address']='O endereço do servidor deve começar com https://.';
$ec_lang['lpn_gis_err_template']='Uma URL de blocos deve conter {z}, {x} e {y}.';
$ec_lang['lpn_gis_err_layers']='Digite pelo menos um nome de camada WMS.';
$ec_lang['lpn_gis_err_mapserver']='Um endereço ArcGIS deve terminar com /MapServer.';
$ec_lang['lpn_gis_unreachable']='inacessível';
$ec_lang['lpn_gis_failed']='{host} não devolveu uma imagem de mapa. Sua camada não é desenhada.';
$ec_lang['lpn_screenshot_no_gis']='Uma camada de fundo de um servidor SIG não pôde ser incluída.';
$ec_lang['lpn_export_holds_scenario']='Ele contém somente o cenário {scenario}.';
$ec_lang['lpn_export_holds_base']='Ele contém somente o cenário Base.';
$ec_lang['lpn_geojson_results_other']='Nenhum resultado é incluído, porque os resultados na tela pertencem ao cenário {scenario}.';
$ec_lang['lpn_survey_added_scenario']='Os nós foram adicionados a {scenario}. Em Base, eles estão inativos.';
$ec_lang['lpn_pane_pasted_scenario']='Estes valores são valores individuais no cenário {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Novos valores individuais ({n}).';
$ec_lang['lpn_run_of_scenario']='Resultados do cenário {scenario}.';
$ec_lang['lpn_calib_scenario']='Comparado com os resultados do cenário {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='As alternativas guardadas neste projeto não estão no arquivo.';
$ec_lang['lpn_export_confirm_title']='Exportar {format}';
$ec_lang['lpn_noscn_lead']='Este projeto tem {n} cenários, mas {format} não tem cenários nem alternativas.';
$ec_lang['lpn_noscn_fmt_inp']='um arquivo EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='um arquivo GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='um arquivo DXF';
$ec_lang['lpn_export_goes_scenario']='Exportando o cenário "{scenario}" para um nome de arquivo exclusivo.';
$ec_lang['lpn_export_goes_base']='Exportando o cenário Base.';
$ec_lang['lpn_export_receipt_heading']='{file} exportado de {scenario} de {project}.';
$ec_lang['lpn_export_receipt_note']='Isto é uma exportação, não um salvamento: este projeto não está ligado ao arquivo.';
$ec_lang['lpn_dxf_exported_geo_tail']='Suas coordenadas são {crs}, em metros, e não latitude e longitude.';
$ec_lang['lpn_field_auto_length']='Comprimento automático';
$ec_lang['lpn_field_auto_length_tip']='Comprimento automático: quando marcado, o comprimento é medido ao longo do declive: ao longo da linha desenhada, com a subida ou a descida entre as duas elevações das extremidades, e acompanha o desenho quando um nó é movido ou a elevação de uma extremidade muda. Desmarque a caixa para digitar um comprimento próprio.';
$ec_lang['lpn_edit_pipetypes']='Editar tipos…';
$ec_lang['lpn_edit_fittings']='Editar conexões…';
$ec_lang['lpn_edit_curves']='Editar curvas…';
$ec_lang['lpn_field_tank_level_short']='Profundidade inicial';
$ec_lang['lpn_field_tank_level_short_tip']='Profundidade inicial: a profundidade da água no tanque no início da execução, medida a partir do fundo do tanque.';
$ec_lang['lpn_field_tank_minlevel_short']='Profundidade mínima';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Profundidade mínima: a menor profundidade admissível da água no tanque, medida a partir do fundo do tanque.';
$ec_lang['lpn_field_tank_maxlevel_short']='Profundidade máxima';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Profundidade máxima: a maior profundidade admissível da água no tanque, medida a partir do fundo do tanque.';
$ec_lang['lpn_field_active_short']='Ativo';
$ec_lang['lpn_field_cv_short']='Válvula de retenção';
$ec_lang['lpn_field_km_short_tip']='Coeficiente de perda de carga localizada, k: a carga perdida nas conexões e curvas ao longo do tubo, como múltiplo da carga de velocidade.';
$ec_lang['lpn_field_km_fittings_tip']='Coeficiente de perda de carga localizada, k: a soma dos coeficientes da lista de conexões escolhida acima. Escolha "Nenhuma lista de conexões escolhida" para digitar um valor.';
$ec_lang['lpn_field_valve_km_short_tip']='Coeficiente de perda de carga localizada, k: a perda através do corpo da válvula quando ela está totalmente aberta, como múltiplo da carga de velocidade, além de qualquer perda devida à regulagem da válvula. Use 0 para ignorá-lo.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Coeficiente de reação no seio do líquido: a taxa de reação no corpo da água deste tubo (veja a Ajuda do EPANET). Um número negativo faz a substância decair e um positivo a aumenta. Em branco significa usar o coeficiente definido para a rede inteira em Configurações, Cálculo, Qualidade.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Coeficiente de reação na parede: a taxa de reação na parede deste tubo (veja a Ajuda do EPANET). Um número negativo faz a substância decair. Em branco significa usar o coeficiente definido para a rede inteira em Configurações, Cálculo, Qualidade.';
$ec_lang['lpn_reaction_tank_short_tip']='Coeficiente de reação: a taxa de reação na água contida neste tanque, em 1/dia. Um número negativo faz a substância decair e um positivo a aumenta. Em branco significa usar o coeficiente de reação no seio do líquido definido para a rede inteira em Configurações, Cálculo, Qualidade.';
$ec_lang['u_millifeet']='milipés';
$ec_lang['lpn_pane_paste_text_no_words']='Linha {row}: um novo Texto precisa das suas palavras.';
$ec_lang['lpn_field_tank_minvol']='Volume mínimo';
$ec_lang['lpn_field_tank_minvol_tip']='O volume de água no tanque na profundidade mínima, na unidade de volume, para um tanque com fundo inclinado ou curvo; 0 usa o diâmetro do tanque e a profundidade mínima, e uma curva de volume o substitui.';
$ec_lang['lpn_field_tank_overflow']='Pode transbordar';
$ec_lang['lpn_field_tank_overflow_tip']='Escolha Sim para que um tanque cheio despeje o que não comporta, de modo que o tubo que chega a ele continue aberto. Escolha Não para fechar o tubo que chega a um tanque cheio. Só uma simulação de período estendido usa esta configuração.';
$ec_lang['lpn_popup_boxtitle_of']='Propriedades: {asset}';
$ec_lang['lpn_ovm_push_ask']='Mover este valor individual para cima, para {target}?';
$ec_lang['lpn_ovm_push_others']=' Os {n} cenários que o herdam serão alterados.';
$ec_lang['lpn_ovm_push_ask_cur']='Mover este valor individual para cima? Valor atual em {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Mover este valor individual para cima';
$ec_lang['lpn_export_table_scn_keeps']='Com Todas escolhido, o arquivo tem uma planilha para cada cenário. Cenários pai, alternativas e herança não estão no arquivo.';
$ec_lang['lpn_contour_follows']='Usa as configurações "{link}" do projeto.';
$ec_lang['lpn_contour_none_note']='Nada a traçar: "Colorir nós por" está definido como "Sem cor".';
$ec_lang['lpn_file_export_item_wtg']='Arquivo .wtg…';
$ec_lang['lpn_file_export_wtg_tip']='Baixa esta rede como um projeto .wtg: um arquivo .wtg e seu banco de dados .wtg.sqlite, juntos em um único arquivo .zip.';
$ec_lang['lpn_wtg_export_lost_lead']='Esta exportação ainda não grava o seguinte:';
$ec_lang['lpn_wtg_export_lost_quality']='Qualidade da água: a análise, as reações, as fontes e a mistura nos tanques.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Um padrão de preço de energia que o projeto não define.';
$ec_lang['lpn_wtg_export_lost_rules']='Controles baseados em regras que não são gravados (regras {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Controles sobre a pressão de uma junção ou outra condição (trechos {ids}). Cada um é gravado como os horários fixos do relógio em que a execução do EPANET abriu ou fechou o trecho.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Modelo de mistura do tanque (tanques {ids}). Os tanques são gravados como totalmente misturados.';
$ec_lang['lpn_wtg_export_lost_positions']='As posições verdadeiras no mapa. Os elementos são colocados em pés, em uma única escala, de modo que o desenho mantém sua forma, mas não sua localização.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Multiplicador de demanda {value}, como configuração. Toda demanda é gravada já multiplicada por ele.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Modelo de demanda {value} (análise dirigida pela pressão). Ele não é gravado, então uma execução usa as demandas como indicadas.';
$ec_lang['lpn_wtg_export_lost_texts']='Texto no mapa.';
$ec_lang['lpn_wtg_export_lost_backdrop']='A imagem de fundo.';
$ec_lang['lpn_wtg_export_t_layout']='O modelo de exportação não corresponde à estrutura dos arquivos que esta exportação grava.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='A válvula {id} não tem curva de perda de carga neste projeto.';
$ec_lang['lpn_wtg_export_t_vol_range']='A curva de volume do tanque {id} não cobre a faixa de profundidade da água do tanque.';
$ec_lang['lpn_wtg_export_t_head_pattern']='O reservatório {id} indica um padrão de carga que este projeto não define.';
$ec_lang['lpn_wtg_export_t_vol_missing']='O tanque {id} indica uma curva de volume que este projeto não define.';
$ec_lang['lpn_wtg_export_t_asset_kind']='O elemento {id} é de um tipo que esta exportação não grava.';
$ec_lang['lpn_wtg_export_t_offline']='Na primeira vez, a exportação precisa de uma conexão com este site para carregar seu modelo, o mecanismo de banco de dados e o motor EPANET. Verifique a conexão e tente novamente.';
$ec_lang['lpn_wtg_export_t_integrity']='Os arquivos falharam em uma verificação de integridade depois de gravados, por isso não foram oferecidos para download.';
$ec_lang['lpn_wtg_export_no_empty']='Este projeto não tem nós, então não há nada a exportar.';
$ec_lang['lpn_wtg_export_no_units']='Esta rede não pode ser gravada: sua unidade de vazão é {unit}, e só gpm é gravada.';
$ec_lang['lpn_wtg_export_no_headloss']='Esta rede não pode ser gravada: só a fórmula de perda de carga de Hazen-Williams é gravada, e este projeto usa {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Esta rede não pode ser gravada: as bombas {ids} não têm uma curva de carga de três pontos ou de um ponto. Uma bomba de potência constante, ou uma curva de carga com qualquer outro número de pontos, não é gravada.';
$ec_lang['lpn_wtg_export_refused']='Este projeto não pode ser gravado como projeto .wtg: {detail}';
$ec_lang['lpn_wtg_export_working']='Gravando o projeto .wtg…';
$ec_lang['lpn_wtg_export_failed']='O projeto .wtg não foi gravado: {detail}';
$ec_lang['lpn_wtg_export_exported']='Exportado {zip}, contendo {wtg} e {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Descompacte o arquivo .zip em uma única pasta e depois abra o arquivo .wtg.';
$ec_lang['lpn_wtg_export_left_out']='Não gravado: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Estes IDs de padrão são definidos em mais de um lugar deste arquivo. O EPANET acrescenta os multiplicadores posteriores aos do primeiro, de modo que cada um é um único padrão, e esta página o lê da mesma forma. Cada item indica as linhas onde começam seus multiplicadores.';
$ec_lang['lpn_inp_drop_dup_curve']='Estes IDs de curva são definidos em mais de um lugar deste arquivo. O EPANET acrescenta os pontos posteriores aos do primeiro, de modo que cada um é uma única curva, e esta página a lê da mesma forma. Cada item indica as linhas onde começam seus pontos.';
$ec_lang['lpn_inp_dup_pattern_entry']='Padrão {id} (linhas {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Curva {id} (linhas {lines})';
$ec_lang['lpn_inp_dup_and']=' e ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Estes comentários no fim de linhas de controle não foram importados, porque esses controles não foram importados. Todos os controles que podiam ser importados foram.';
$ec_lang['lpn_inp_drop_quality_options']='Este arquivo indica opções de qualidade da água do EPANET: a opção Quality, que indica o tipo de análise de qualidade da água, e duas configurações que acompanham um produto químico, Diffusivity e Quality tolerance. As três são mantidas e usadas. Idade da água, rastreamento de fonte e análise de um produto químico são calculados aqui, e as duas configurações do produto químico são usadas quando uma análise de produto químico é calculada. Todas elas são gravadas de volta se você salvar um arquivo EPANET.';
$ec_lang['lpn_inpalt_lead']='Este arquivo altera valores nas categorias abaixo. Para cada categoria, escolha a alternativa que recebe seus valores.';
$ec_lang['lpn_inpalt_base_note']='Todo cenário herda a alternativa Base, então escolhê-la altera os valores em todos os cenários.';
$ec_lang['lpn_inpalt_heading']='Alternativa para {category}';
$ec_lang['lpn_inpalt_own']='Alternativa própria de {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, também usada por {scenarios}';
$ec_lang['lpn_inpalt_more']='e outros ({n})';
$ec_lang['lpn_inpalt_new']='Uma nova alternativa, filha de {parent}';
$ec_lang['lpn_inpalt_name']='Nome da nova alternativa';
$ec_lang['lpn_inpalt_base']='A alternativa Base';
$ec_lang['lpn_inpalt_receipt']='Alternativas que receberam os valores: {list}';
$ec_lang['lpn_inpalt_cancelled']='Nada foi alterado.';
$ec_lang['lpn_settings_row_contour_show']='Mostrar gráfico de isolinhas';
$ec_lang['lpn_settings_viscosity']='Viscosidade';
$ec_lang['lpn_settings_viscosity_tip']='O EPANET lê um valor acima de 0,001 como a razão em relação à viscosidade da água a 20 graus Celsius, e um valor de 0,001 ou menos como a própria viscosidade cinemática, em ft²/s para unidades de vazão dos EUA e em m²/s para unidades de vazão do SI. Só altera a resposta pelo método de Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='Define as cores dos nós a partir desta propriedade. O mapa de isolinhas usa a mesma propriedade.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Define as cores dos nós, do mapa de isolinhas e de sua legenda.';
$ec_lang['lpn_time_epanet_fallback']='Não foi possível carregar o solucionador do EPANET, então o solucionador integrado resolveu esta rede.';
$ec_lang['lpn_time_epanet_fallback_why']='O solucionador integrado resolveu esta rede, porque o solucionador do EPANET não pôde ser usado. {reason}';
$ec_lang['lpn_settings_solver']='Solucionador';
$ec_lang['lpn_quality_diffusivity']='Difusividade';
$ec_lang['lpn_quality_diffusivity_tip']='O EPANET lê um valor acima de 0,0001 como a razão em relação à difusividade do cloro na água, e um valor de 0,0001 ou menos como a própria difusividade, em ft²/s para unidades de vazão dos EUA e em m²/s para unidades de vazão do SI. Em branco usa o padrão do EPANET, 1,0.';
$ec_lang['lpn_library_import_comments']='Linhas de comentário copiadas com os itens importados: {n}';
$ec_lang['lpn_library_import_comments_left']='Linhas de comentário deixadas de fora porque o item abaixo de cada uma foi ignorado, ou nada vem depois delas: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Textos ({n}) neste projeto contêm um ponto e vírgula, e o EPANET corta um Texto no primeiro ponto e vírgula. Cada um é gravado por inteiro no arquivo, e o EPANET lerá apenas a parte antes do ponto e vírgula.';
$ec_lang['lpn_library_comment_add']='Adicionar um comentário';
$ec_lang['lpn_library_comment']='Comentário';
$ec_lang['lpn_library_move_top']='Mover para o topo';
$ec_lang['lpn_library_move_bottom']='Mover para o fim';
$ec_lang['lpn_library_move_group']='Mover o item selecionado';
$ec_lang['lpn_library_move_tip']='Move o item selecionado. Clique em um item para selecioná-lo. A ordem é salva com o projeto.';
$ec_lang['lpn_library_move_tip_controls']='Quando dois controles alteram o mesmo trecho ao mesmo tempo, vale o controle que está mais perto do fim da lista.';
$ec_lang['lpn_library_move_tip_rules']='Quando duas regras pedem ações conflitantes no mesmo trecho, vale a regra com o maior número PRIORITY, e, com PRIORITY igual, vale a regra mais perto do topo da lista.';
$ec_lang['lpn_library_move_tip_none']='A ordem não altera uma execução.';
$ec_lang['lpn_guide_lib_order_none']='A ordem das listas de padrões, curvas, tipos de tubo e conexões nunca altera uma execução.';
$ec_lang['lpn_engine_native_used']='Resolvido com o solucionador integrado.';
$ec_lang['lpn_engine_epanet_used']='Resolvido com o solucionador do EPANET.';
$ec_lang['lpn_diag_rules_refused']='O EPANET não aceita estas regras. Uma cláusula em cada uma não é válida para o elemento a que se refere, ou traz um valor que não pode ser lido. Corrija-as ou exclua-as:';
$ec_lang['lpn_diag_control_refused']='O EPANET não aceita os controles sobre estes trechos, porque um controle não pode atuar sobre uma válvula de retenção, uma configuração numérica não pode controlar uma válvula de uso geral, e a configuração de um tubo ou de uma bomba não pode ser negativa. Corrija ou exclua os controles sobre:';
$ec_lang['lpn_diag_rule_step_refused']='As regras exigem um passo de tempo hidráulico de pelo menos 10 segundos. O EPANET avalia as regras a um décimo do passo de tempo hidráulico, em segundos inteiros, e um resultado 0 não pode ser executado. Aumente o passo de tempo hidráulico ou exclua as regras.';
$ec_lang['lpn_diag_speed_pattern_refused']='Estas bombas usam um padrão de velocidade que não existe ou que contém um valor negativo. Um padrão de velocidade precisa existir e conter valores de 0 ou mais:';
$ec_lang['lpn_diag_tank_curve_refused']='As curvas de volume destes tanques não podem ser usadas. Uma curva precisa de pelo menos dois pontos, cada nível maior que o anterior, e uma faixa que vá do nível mínimo ao nível máximo do tanque:';
$ec_lang['lpn_diag_tank_levels_refused']='O nível inicial destes tanques não está entre o nível mínimo e o nível máximo:';
$ec_lang['lpn_diag_quality_refused']='O EPANET não aceita estes dados de qualidade da água: um tipo de fonte, padrão de fonte ou modelo de mistura que não existe, um passo de tempo de qualidade de 0 segundo (um passo de tempo hidráulico abaixo de 10 segundos sem passo de tempo de qualidade indicado), ou um arquivo EPANET-MSX que não pode ser lido. Corrija estes:';
$ec_lang['lpn_diag_energy_refused']='O EPANET não aceita estes dados de energia: um preço ou tarifa de demanda negativo, um rendimento de 0 ou menos, um padrão de preço que não existe, ou uma curva de rendimento cujas vazões não crescem. Corrija estes:';
$ec_lang['lpn_diag_builtin_stopped']='O solucionador integrado parou, então a execução não tem resultados. Para executar esta rede com o solucionador do EPANET, mude a configuração em Configurações, Cálculo, Solucionador.';
$ec_lang['lpn_diag_builtin_stopped_at']='O solucionador integrado parou em {time}, então a execução não tem resultados. Para executar esta rede com o solucionador do EPANET, mude a configuração em Configurações, Cálculo, Solucionador.';
$ec_lang['lpn_diag_builtin_error']='Ocorreu um erro no solucionador integrado: {message}';
$ec_lang['lpn_velocity_warn']='⚠ A velocidade no tubo {id} é {velocity} em {time}, acima do limite.';
$ec_lang['lpn_velocity_warn_steady']='⚠ A velocidade no tubo {id} é {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Outros tubos acima de {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Limite de alerta de velocidade';
$ec_lang['lpn_settings_velocity_limit_tip']='A velocidade acima da qual uma execução informa o tubo de maior velocidade e quantos outros tubos também a excedem. Em branco usa o padrão. Zero desativa o alerta.';
$ec_lang['lpn_diag_pda_pressure_gap']='O EPANET não aceita estes limites de demanda dirigida pela pressão: a Pressão necessária deve exceder a Pressão mínima em pelo menos {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['bpn_p_static']='Press. estática';
$ec_lang['bpn_p_static_tip']='Carga de pressão estática: a pressão com todas as derivações fechadas, de modo que a linha piezométrica fica nivelada na superfície da água da fonte. Medida na extremidade a jusante deste trecho, na unidade escolhida para Press. JUS, e comparada com a pressão máxima admissível da tubulação.';
$ec_lang['bpn_pressure_static_high']='A pressão estática excede a pressão máxima admissível da tubulação. A pressão em uma tubulação é máxima quando todas as derivações estão fechadas.';
$ec_lang['bpn_pressure_static_high_short']='Alta, estática';
$ec_lang['lpn_tool_add_virtual']='Tubo virtual';
$ec_lang['lpn_tool_add_pumpplus']='Bomba+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Adiciona uma bomba, seu nó a montante e seu nó a jusante em um ponto. Indique um ponto no mapa, ou indique um tubo para dividi-lo e colocar a bomba na divisão.';
$ec_lang['lpn_mode_add_pumpplus']='Modo: Adicionar Bomba+. Indique um ponto no mapa para adicionar uma bomba com seus nós a montante e a jusante, ou indique um tubo para dividi-lo e colocar a bomba na divisão. Pressione Esc ou mude para o modo Selecionar para parar.';
$ec_lang['lpn_tool_add_valveplus']='Válvula+';
$ec_lang['lpn_tool_add_valveplus_tip']='Adiciona uma válvula, seu nó a montante e seu nó a jusante em um ponto. Indique um ponto no mapa, ou indique um tubo para dividi-lo e colocar a válvula na divisão.';
$ec_lang['lpn_mode_add_valveplus']='Modo: Adicionar Válvula+. Indique um ponto no mapa para adicionar uma válvula com seus nós a montante e a jusante, ou indique um tubo para dividi-lo e colocar a válvula na divisão. Pressione Esc ou mude para o modo Selecionar para parar.';
$ec_lang['lpn_tool_add_well']='Poço';
$ec_lang['lpn_tool_add_well_tip']='Adiciona um poço: seu reservatório de água subterrânea, a válvula de rebaixamento, o nó da bomba, a bomba e o nó de descarga em um ponto. Indique um ponto no mapa, ou indique um tubo para dividi-lo e colocar o poço na divisão. A Descrição e a Etiqueta de um Poço são as de seu nó de descarga, a junção que compartilha o ID do Poço.';
$ec_lang['lpn_mode_add_well']='Modo: Adicionar Poço. Indique um ponto no mapa para adicionar um poço com seu reservatório de água subterrânea, válvula de rebaixamento, nó da bomba, bomba e nó de descarga, ou indique um tubo para dividi-lo e colocar o poço na divisão. Pressione Esc ou mude para o modo Selecionar para parar.';
$ec_lang['lpn_tool_add_welltank']='Poço com tanque';
$ec_lang['lpn_tool_add_welltank_tip']='Adiciona um poço com tanque: um poço, um tê e um tanque, cada um em um ponto indicado, ligados por tubos. A bomba do poço pode ser controlada pelo nível do tanque. Indique primeiro o poço, no mapa ou em um tubo a dividir, depois o tê e depois o tanque. A Descrição e a Etiqueta de um Poço são as de seu nó de descarga, a junção que compartilha o ID do Poço.';
$ec_lang['lpn_mode_add_welltank']='Modo: Adicionar Poço com tanque. Indique um ponto no mapa para o poço, ou indique um tubo para dividi-lo e colocar o poço na divisão. Em seguida, indique o tê e o tanque. Pressione Esc ou mude para o modo Selecionar para parar.';
$ec_lang['lpn_tool_add_welltankp']='Poço com tanque de pressão';
$ec_lang['lpn_tool_add_welltankp_tip']='Adiciona um poço com tanque de pressão: um poço, um tê e um tanque de bexiga, cada um em um ponto indicado, ligados por tubos. O tanque fica no terreno, na elevação do poço. Informe as pressões de liga e de desliga da bomba, a pressão vazia e o volume do tanque. O poço gera a curva de volume do tanque pela lei de Boyle e os controles da bomba a partir das pressões.';
$ec_lang['lpn_mode_add_welltankp']='Modo: Adicionar Poço com tanque de pressão. Indique um ponto no mapa para o poço, ou indique um tubo para dividi-lo e colocar o poço na divisão. Em seguida, indique o tê e o tanque. Pressione Esc ou mude para o modo Selecionar para parar.';
$ec_lang['lpn_welltankp_tank_prompt']='Agora indique o tanque de pressão: um ponto no mapa. Pressione Esc para parar com o poço e seu tê.';
$ec_lang['lpn_welltankp_tank_refused']='Um tanque de pressão é criado novo. Indique um ponto no mapa, não um tanque existente.';
$ec_lang['lpn_welltank_tee_prompt']='Agora indique o tê: uma junção, um ponto em um tubo ou o próprio ponto do poço. Pressione Esc para parar apenas com o poço.';
$ec_lang['lpn_welltank_tank_prompt']='Agora indique o tanque: um tanque ou um ponto no mapa. Pressione Esc para parar com o poço e seu tê.';
$ec_lang['lpn_welltank_tee_refused']='O tê deve ser uma junção que não faça parte de outro conjunto. Indique o tê novamente.';
$ec_lang['lpn_welltank_tank_refused']='O tanque deve ser um tanque que não faça parte de outro conjunto. Indique o tanque novamente.';
$ec_lang['lpn_field_well_static']='Elevação do nível estático da água';
$ec_lang['lpn_field_well_static_tip']='Elevação do nível estático da água, a superfície da água subterrânea com a bomba desligada. O reservatório de água subterrânea e o nó da bomba ficam nesta elevação.';
$ec_lang['lpn_well_identity_tip']='A Descrição e a Etiqueta de um Poço são as de seu nó de descarga, a junção que compartilha o ID do Poço.';
$ec_lang['lpn_well_drawdown_valve']='Válvula de rebaixamento';
$ec_lang['lpn_well_drawdown_curve']='Curva de rebaixamento';
$ec_lang['lpn_well_drawdown_curve_tip']='A curva na caixa Bibliotecas que dá o rebaixamento abaixo da elevação do nível estático da água em cada vazão de bombeamento. É uma curva de perda de carga e inclui o ponto 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='A curva na caixa Bibliotecas que dá a carga que a bomba acrescenta em cada vazão, elevada a partir do nível de bombeamento (a elevação do nível estático da água menos o rebaixamento). Várias bombas podem usar a mesma curva, e editá-la ali muda todas elas.';
$ec_lang['lpn_assembly_explode_well_tip']='Separa este conjunto em seu reservatório, válvula de rebaixamento, nó de válvula/bomba, bomba e nó de descarga, que permanecem na rede como elementos comuns.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Separa este conjunto em seu reservatório, válvula de rebaixamento, nó de válvula/bomba, bomba, nó de tê/conexão, tubo virtual e tanque, que permanecem na rede como elementos comuns.';
$ec_lang['lpn_tool_cycle_to']='Pressione novamente para alternar para {forms}.';
$ec_lang['lpn_assembly_up_head']='Carga a montante';
$ec_lang['lpn_assembly_down_head']='Carga a jusante';
$ec_lang['lpn_assembly_explode']='Decompor';
$ec_lang['lpn_assembly_explode_tip']='Separa este conjunto em seus dois nós e sua bomba, que permanecem na rede como elementos comuns.';
$ec_lang['lpn_assembly_explode_valve_tip']='Separa este conjunto em seus dois nós e sua válvula, que permanecem na rede como elementos comuns.';
$ec_lang['lpn_tool_add_virtual_tip']='Conecta dois nós com um tubo virtual, que não tem comprimento, volume, velocidade nem perda de carga. Selecione um nó inicial e depois um nó final.';
$ec_lang['lpn_mode_add_virtual']='Modo: Adicionar Tubo Virtual. Selecione um nó inicial e depois um nó final para conectá-los com um tubo sem comprimento, volume, velocidade nem perda de carga. Indique pontos em espaço vazio entre eles para dobrar a linha, ou pressione Esc para recomeçar. Mude para o modo Selecionar para alterar ou mover elementos, rótulos e Textos.';
$ec_lang['lpn_field_virtual_tip']='Um tubo virtual tem comprimento, volume, tempo de percurso, velocidade e perda de carga iguais a zero. O diâmetro, a rugosidade, a perda localizada e o comprimento abaixo não são usados. Limpo, volta a ser um tubo comum.';
$ec_lang['lpn_field_virtual_length0']='Tubo virtual (comprimento = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Linhas atualizadas ({updated}). Linhas adicionadas à rede ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Linhas atualizadas ({updated}). Linhas adicionadas à rede ({created}). Células não alteradas ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Linhas nesta colagem ({n}). Linhas cujo ID já está na tabela ({old}): Colar substituirá os valores dessas linhas. Linhas com um ID novo ({new}): Colar as adicionará no final da tabela. Clique em Colar para fazer as duas coisas. Clique em Cancelar para não alterar nada.';
$ec_lang['lpn_pane_paste_cols_past']='Colunas além do fim da tabela ({n}) não foram coladas.';
$ec_lang['lpn_pane_paste_rows_past']='Linhas além do fim da tabela ({n}) não foram coladas.';
$ec_lang['lpn_field_dem_follow']='Seguir DEM';
$ec_lang['lpn_field_dem_follow_tip']='Quando marcada, a Elevação do terreno é atualizada a partir do DEM do Mapbox quando o nó é posicionado ou movido e cada vez que o projeto é aberto. Digitar uma Elevação desmarca Seguir DEM.';
$ec_lang['lpn_field_tank_initvol']='Volume inicial';
$ec_lang['lpn_popup_pressure_tank']='Tanque de pressão {id}';
$ec_lang['lpn_guide_lib_cset_term']='Conjuntos de controles';
$ec_lang['lpn_guide_lib_cset_def']='<p>Os controles e as regras de um projeto ficam guardados em conjuntos de controles. Cada projeto começa com um conjunto, o primeiro conjunto. No alto de <strong>Controles</strong> e de <strong>Regras</strong>, a linha <strong>Conjunto de controles</strong> escolhe o conjunto mostrado e editado. Clique em <strong>Novo conjunto</strong> para um conjunto vazio, ou em <strong>Copiar conjunto</strong> para uma cópia do conjunto mostrado, que é como se faz um regime de operação diferente. <strong>Renomear conjunto</strong> e <strong>Excluir conjunto</strong> agem sobre o conjunto mostrado. O primeiro conjunto pode ser renomeado, mas não excluído.</p><p>Um controle de liga e desliga de bomba que um <strong>Poço</strong> grava pertence à rede, de modo que vale em todos os conjuntos e aparece, somente leitura, em cada um. Qual conjunto uma execução usa é a configuração <strong>Conjunto de controles</strong> em <strong>Configurações</strong>, <strong>Hidráulica</strong>. Um cenário pode ter o seu próprio, como acontece com qualquer configuração, e o <strong>Gerenciador de valores individuais</strong> o lista. Um cenário que não indica nenhum usa o conjunto do cenário de que herda, e Base usa o primeiro conjunto, a menos que indique outro. Excluir um conjunto o remove de todo cenário que o indicava. Um arquivo .inp contém um único conjunto de controles; por isso a exportação grava o conjunto que o cenário aberto usa, e a importação de um arquivo .inp coloca seus controles no primeiro conjunto.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Tubos virtuais';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Um tubo virtual tem comprimento, volume, tempo de percurso, velocidade e perda de carga iguais a zero. Um tubo é virtual quando sua caixa <strong>Tubo virtual</strong> está marcada ou quando seu <strong>Comprimento</strong> é 0. <strong>Propriedades</strong> então mostra <strong>Tubo virtual (comprimento = 0)</strong>. O solucionador interno o trata como uma conexão direta e informa sua velocidade como 0. O EPANET recusa um tubo de comprimento 0; por isso o EPANET e um arquivo .inp exportado recebem um substituto de 0,01 m de comprimento, com o dobro da largura do maior tubo comum do projeto (1000 mm quando não há nenhum), com uma nota ;VIRTUAL: que o reabre aqui como tubo virtual. O EPANET puro lê o substituto como um tubo curto e largo.</p>';
$ec_lang['lpn_units_convert_q']='Converter as entradas de {old} para {new}?';
$ec_lang['lpn_units_keep']='Manter';
$ec_lang['lpn_units_convert_note']='Converter reescreve cada número na nova unidade, arredondado para as Decimais informadas; em branco significa sem arredondamento. Manter deixa cada número como digitado e o lê na nova unidade. Desfazer restaura uma conversão.';
$ec_lang['lpn_units_convert_drawn']='Os comprimentos de tubos, os diâmetros de tanques e o coeficiente de parede permanecem como digitados, porque o desenho está na unidade de Comprimento. O botão Manter reinterpreta esses números na nova unidade. Para convertê-los junto com o desenho, escolha Arquivo, Converter como.';
$ec_lang['lpn_units_length_stayed']='A unidade de Comprimento permaneceu {unit}.';
$ec_lang['lpn_field_pump_power']='Potência da bomba';
$ec_lang['lpn_units_scn_settings']='Configurações com valor individual em cenários';
$ec_lang['lpn_units_zero_warn']='⚠ Há valores ({n}) que seriam convertidos para 0.';
$ec_lang['lpn_morph_exploded']='Mudar o tipo separou {ids} em elementos comuns, como Decompor faz. Desfazer restaura.';
$ec_lang['lpn_assembly_exploded']='{id} foi separado em elementos comuns. Desfazer restaura.';
$ec_lang['lpn_assembly_deleted']='{id} foi excluído com {parts}. Desfazer restaura.';
$ec_lang['lpn_edit_reverse']='Inverter sentido';
$ec_lang['lpn_reverse_off_tip']='Selecione primeiro um tubo, bomba ou válvula.';
$ec_lang['lpn_reverse_none']='Selecione primeiro pelo menos um tubo, bomba ou válvula.';
$ec_lang['lpn_reverse_done']='Trechos invertidos: {n}.';
$ec_lang['lpn_reverse_cv']='Válvulas de retenção que agora passam a vazão no outro sentido: {n}.';
$ec_lang['lpn_reverse_skipped']='Não invertidos: {n} (parte de uma Bomba+, Válvula+ ou Poço).';
$ec_lang['lpn_pick_chooser_label']='Selecione aqui um dos elementos';
$ec_lang['lpn_paste_skip_pattern']='Não coladas: {n} (o padrão não está neste projeto).';
$ec_lang['lpn_pgraph_which']='Mostrar em gráfico qual subelemento?';
$ec_lang['lpn_wtg_export_lost_scenario']='O cenário {ids} não é gravado: {value}';
$ec_lang['lpn_wtg_export_scn_root']='é uma Base própria, e somente os filhos de Base são gravados.';
$ec_lang['lpn_wtg_export_scn_nested']='somente os filhos de Base são gravados.';
$ec_lang['lpn_wtg_export_scn_switching']='suas bombas e controles comutam em horários diferentes dos de Base, e o arquivo indica apenas a programação de comutação de Base.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Elementos adicionados ou removidos';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='O número de demandas, ou um padrão de demanda';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Elevação em uma bomba ou válvula';
$ec_lang['lpn_wtg_export_scn_what_file']='Configurações do projeto';
$ec_lang['lpn_wtg_export_scn_what_other']='Outras propriedades';
$ec_lang['lpn_wtg_export_scn_unreadable']='sua rede não pôde ser lida.';
$ec_lang['lpn_wtg_export_scn_name']='seu nome já é usado por um cenário ou uma alternativa no arquivo.';
$ec_lang['lpn_wtg_export_scn_layout']='o arquivo modelo não tem linhas para ele copiar, então não há onde gravá-lo.';
$ec_lang['lpn_wtg_export_scn_unsupported']='ele difere de Base em propriedades que esta exportação não grava: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Um cenário é gravado somente quando difere de Base no diâmetro do tubo, na rugosidade do tubo, na elevação da junção ou na demanda da junção.';
$ec_lang['lpn_wtg_export_scn_autolength']='ele altera a elevação da junção, e os comprimentos dos tubos que seguem o desenho ({value}) mudam com ela. Digite esses comprimentos para gravar este cenário.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Comprimento dos tubos que seguem o desenho';
$ec_lang['lpn_wtg_export_holds_children']='Contém o cenário Base e, como filhos de Base, os cenários ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='O arquivo agrupa estas bombas com nós inexistentes, então o grupo não foi restaurado. Os outros nós e bombas foram importados como elementos simples.';
$ec_lang['lpn_inp_drop_assembly_id']='Estes grupos têm o mesmo ID que outro grupo, então não foram restaurados. Seus nós e trechos foram importados como elementos simples.';
$ec_lang['lpn_inp_drop_assembly_kind']='Estes grupos se referem a um elemento que não é do tipo de que o grupo precisa, como uma bomba que não é uma bomba ou um tanque que não é um tanque, então não foram restaurados. Seus nós e trechos são mantidos como elementos simples.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Estas linhas ;ASSEMBLY não estão em uma forma que esta página grava, então nenhum grupo foi restaurado a partir delas.';
$ec_lang['lpn_inp_drop_well_tank']='São poços de um ponto com tanque, uma forma que esta página não desenha mais. Seu reservatório, válvula de rebaixamento, bomba, tê, tubo virtual e tanque são mantidos como elementos comuns, e os controles de suas bombas como controles comuns.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='A opção Pattern deste arquivo se refere a um padrão que o arquivo não define. O EPANET não aplica nenhum padrão a uma demanda que não indica um, de modo que essas demandas são constantes, e esta página faz o mesmo.';
$ec_lang['lpn_settings_elev_source_follow']='DEM do Mapbox, com Seguir DEM';
$ec_lang['lpn_follow_kept']='O DEM do Mapbox não foi lido para estes nós, que mantêm sua elevação: {ids}.';
$ec_lang['lpn_follow_unavailable']='Seguir DEM exige um projeto geográfico e o DEM do Mapbox, que não está disponível aqui.';
$ec_lang['lpn_follow_opened']='Elevações atualizadas a partir do DEM do Mapbox por Seguir DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Títulos com unidades diferentes: {cols}. Os números foram tomados como digitados, nas unidades deste projeto.';
$ec_lang['lpn_pane_paste_refs_unknown']='Padrões que não estão neste projeto: {ids}. Essas células foram deixadas sem alteração.';
$ec_lang['lpn_settings_control_set']='Conjunto de controles';
$ec_lang['lpn_settings_control_set_tip']='Os controles e as regras que este cenário executa. Os conjuntos de controles são criados em Bibliotecas, em Controles.';
$ec_lang['lpn_ctlset_new']='Novo conjunto';
$ec_lang['lpn_ctlset_new_tip']='Cria um conjunto de controles vazio.';
$ec_lang['lpn_ctlset_new_prompt']='Nome do novo conjunto de controles.';
$ec_lang['lpn_ctlset_copy']='Copiar conjunto';
$ec_lang['lpn_ctlset_copy_tip']='Cria uma cópia do conjunto de controles mostrado, para variá-lo.';
$ec_lang['lpn_ctlset_copy_prompt']='Nome da cópia do conjunto de controles {name}.';
$ec_lang['lpn_ctlset_rename']='Renomear conjunto';
$ec_lang['lpn_ctlset_rename_tip']='Altera o nome do conjunto de controles mostrado. Os cenários que o usam passam a usar o novo nome.';
$ec_lang['lpn_ctlset_rename_prompt']='Novo nome para o conjunto de controles {name}.';
$ec_lang['lpn_ctlset_delete']='Excluir conjunto';
$ec_lang['lpn_ctlset_delete_tip']='Exclui o conjunto de controles mostrado, com seus controles e regras.';
$ec_lang['lpn_ctlset_delete_first_tip']='O primeiro conjunto de controles não pode ser excluído. Seu nome pode ser alterado.';
$ec_lang['lpn_ctlset_delete_confirm']='Excluir o conjunto de controles {name} e as linhas de controles e regras que ele contém ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Estes cenários o indicam e passarão a usar o conjunto de que herdam: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Um conjunto de controles precisa de um nome.';
$ec_lang['lpn_ctlset_name_taken']='Já existe um conjunto de controles chamado {name}.';
$ec_lang['lpn_ctlset_import']='Outros conjuntos de controles';
$ec_lang['lpn_ctlset_import_renamed']='Renomeados, porque este projeto já tem um conjunto com o mesmo nome: {names}.';
$ec_lang['lpn_ctlset_runs_note']='O cenário aberto usa {name}, e não o conjunto mostrado.';
$ec_lang['lpn_ctlset_load_renamed']='Estes conjuntos de controles tinham o mesmo nome de outro conjunto, então foram renomeados: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Nenhum conjunto de controles se chama {name}. O conjunto executado é {used}.';
$ec_lang['lpn_ctlset_import_made']='O primeiro conjunto de controles do arquivo se chama {name}. Este projeto não tem conjunto com esse nome, então ele foi importado como um novo conjunto.';
$ec_lang['lpn_field_pump_power_kw']='Potência (kW)';
$ec_lang['lpn_field_pump_power_hp']='Potência (hp)';
$ec_lang['lpn_field_pump_power_tip']='A potência constante que a bomba fornece à água em qualquer vazão (a configuração POWER do EPANET para uma bomba). Cavalo-vapor nas unidades de vazão dos EUA, quilowatts nas demais. Uma bomba indica uma potência ou uma curva de carga; informar uma apaga a outra.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Estas bombas indicam uma potência que não é um número acima de zero. O EPANET recusa um arquivo assim. O texto foi mantido como estava escrito, e as bombas são recusadas quando a rede é resolvida até que você indique uma potência ou uma curva de carga.';
$ec_lang['lpn_diag_pump_power_invalid']='A potência destas bombas não é um número acima de zero. Indique uma potência acima de zero ou escolha uma curva de carga:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Estas bombas indicam uma potência e uma curva de carga. Como no EPANET, a que foi indicada por último foi mantida e a outra foi omitida.';
$ec_lang['lpn_crit_nosupply']='Ficou sem abastecimento';
$ec_lang['lpn_diag_well_no_curve']='Estes poços precisam de uma curva de rebaixamento e de uma curva de carga da bomba. Escolha as duas na caixa Propriedades de cada poço:';
$ec_lang['lpn_diag_well_levels']='Estes poços precisam de um nível de liga da bomba abaixo do nível de desliga, ambos entre a profundidade mínima e a máxima do tanque. Corrija-os na caixa Propriedades de cada poço:';
$ec_lang['lpn_field_well_pump_on']='Bomba liga abaixo de';
$ec_lang['lpn_field_well_pump_on_tip']='Profundidade do tanque abaixo da qual a bomba parte. Deixe os dois em branco para não ter controle automático. O poço grava este nível e o de desliga da bomba como dois controles na bomba, mostrados na caixa Bibliotecas, em Controles.';
$ec_lang['lpn_field_well_pump_off']='Bomba desliga acima de';
$ec_lang['lpn_field_well_pump_off_tip']='Profundidade do tanque acima da qual a bomba para. Deve ser maior que o nível de liga da bomba, e ambos devem ficar entre a profundidade mínima e a máxima do tanque.';
$ec_lang['lpn_field_well_pt_on_tip']='Pressão manométrica abaixo da qual a bomba parte. Ela é guardada como uma carga de pressão (o nível do tanque) em um controle de bomba na caixa Bibliotecas, em Controles.';
$ec_lang['lpn_field_well_pt_off_tip']='Pressão manométrica acima da qual a bomba para. Deve ser maior que a pressão de liga da bomba.';
$ec_lang['lpn_field_well_pt_empty']='Pressão vazia';
$ec_lang['lpn_field_well_pt_empty_tip']='Pressão manométrica da carga de ar quando o tanque não contém água, a pré-carga. Deixe em branco para 2 psi abaixo da pressão de liga da bomba.';
$ec_lang['lpn_field_well_pt_volume']='Volume total do tanque';
$ec_lang['lpn_field_well_pt_volume_tip']='Volume total do tanque, água e ar juntos. O tamanho inicial do tanque é de 20 galões (2,7 pés cúbicos) ou 76 litros (0,076 metro cúbico), um tamanho comum para uma única residência. O poço grava a curva de volume do tanque a partir deste volume, das pressões e da lei de Boyle, com a pressão atmosférica tomada como 14,7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='Carga de pressão de liga da bomba';
$ec_lang['lpn_field_well_pt_off_head']='Carga de pressão de desliga da bomba';
$ec_lang['lpn_field_well_pt_head_tip']='A pressão de liga ou de desliga da bomba como uma carga de água. É o nível do tanque, que aciona os controles da bomba.';
$ec_lang['lpn_tank_associated']='Associado ao Poço {id}. Altere ali as propriedades de volume e de controle.';
$ec_lang['lpn_diag_demand_pattern_refused']='Estas junções se referem a um padrão de demanda que não existe. Escolha um padrão que esteja nas Bibliotecas, ou limpe o padrão, na caixa Propriedades de cada uma:';
