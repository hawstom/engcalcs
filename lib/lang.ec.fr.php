<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='fraction';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='ft^3/s';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/s';
$ec_lang['u_gpm']='gal/min';
$ec_lang['u_gradePercent']='% pente';
$ec_lang['u_grade']='pente';
$ec_lang['u_in2']='po^2';
$ec_lang['u_inh2o']='po H2O';
$ec_lang['u_in']='po';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='L/s';
$ec_lang['u_m2']='m^2';
$ec_lang['u_m3ps']='m^3/s';
$ec_lang['u_mgd']='Mgal/j';
$ec_lang['u_imgd']='Mgal imp/j';
$ec_lang['u_afd']='ac-ft/j';
$ec_lang['u_lpm']='L/min';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='m^3/j';
$ec_lang['u_mh2o']='m H2O';
$ec_lang['u_mld']='ML/j';
$ec_lang['u_m']='m';
$ec_lang['u_mm2']='mm^2';
$ec_lang['u_mmh2o']='mm H2O';
$ec_lang['u_mm']='mm';
$ec_lang['u_mps']='m/s';
$ec_lang['u_npm2']='N/m^2';
$ec_lang['u_pa']='Pa';
$ec_lang['u_psf']='lbs/ft^2';
$ec_lang['u_psi']='lbs/po^2';
$ec_lang['u_bar']='bar';
$ec_lang['u_kgfcm2']='kgf/cm^2';
$ec_lang['u_s']='s';
$ec_lang['u_hr']='h';
$ec_lang['u_day']='j';
$ec_lang['u_lph']='L/h';
$ec_lang['u_gph']='gal/h';
$ec_lang['u_mmph']='mm/h';
$ec_lang['u_inph']='in/h';
$ec_lang['u_acft']='ac-ft';
$ec_lang['u_ft3']='ft^3';
$ec_lang['u_m3']='m^3';
$ec_lang['u_kw']='kW';
$ec_lang['u_mw']='MW';
$ec_lang['u_kwh_yr']='kWh/an';
$ec_lang['u_mwh_yr']='MWh/an';
$ec_lang['u_hp']='hp';
$ec_lang['u_m2ps']='m^2/s';
$ec_lang['u_ft2ps']='cfs/ft';

// Page text
// In page order for easiest maintenance.
// Menu and General
$ec_lang['menu_brand']='Calculateurs HawsEDC';
$ec_lang['menu_main_hydraulics']='Hydraulique';
$ec_lang['menu_help']='Aide';
$ec_lang['menu_libre']='Logiciel libre';
$ec_lang['template_welcome']='Laissez vos peurs à la porte; l\'amour est parlé ici. Vous ne ruinez pas tout. Profitez également des <a target="_blank" href="https://hawsedc.com/download.php">outils AutoCAD gratuits HawsEDC</a>.';
$ec_lang['template_feedback']='Pouvez-vous suggérer une meilleure formulation pour cette page, ou autre chose ? Voulez-vous m\'aider ou apprendre à créer des outils comme ceux-ci ? N\'hésitez pas à me contacter.';
$ec_lang['template_printable_title']='Titre imprimable';
$ec_lang['template_printable_subtitle']='Sous-titre imprimable';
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
$ec_lang['consent_body']='Pouvons-nous enregistrer un code aléatoire dans ce navigateur, afin de ne pas vous compter une seconde fois ? Le code est créé sur le moment, ne dit rien sur vous ni sur votre appareil, et n\'enregistre rien de ce que vous saisissez.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Résout ce réseau à chaque pas de temps hydraulique.';
$ec_lang['consent_accept']='Accepter cette fois';
$ec_lang['consent_accept_all']='Toujours accepter';
$ec_lang['consent_decline']='Toujours refuser';
$ec_lang['consent_current_granted']='Vous avez autorisé cela. Ce navigateur conserve un code aléatoire afin que nous puissions le compter.';
$ec_lang['consent_current_denied']='Vous avez refusé cela. Nous ne conservons rien pour limiter l\'enregistrement pour ce profil de navigateur.';
$ec_lang['consent_region_label']='Votre choix concernant le code de comptage.';
$ec_lang['consent_settings_link']='Paramètres des cookies';
$ec_lang['privacy_link']='Politique de confidentialité';
$ec_lang['terms_link']='Conditions d\'utilisation';
$ec_lang['index_main_title']='Calculateurs d\'ingénierie gratuits en ligne';
$ec_lang['index_meta_desc_plain']='Calculateurs gratuits d\'ingénierie hydraulique pour conduites, canaux, déversoirs et irrigation. Ils fonctionnent dans votre navigateur, hors ligne, et sont disponibles en 27 langues.';
$ec_lang['calc_set_units']='Définir les unités:';
$ec_lang['calc_set_units_tip']='Définit l\'unité de tous les champs à la fois. Non destructif : les nombres que vous avez saisis restent exactement les mêmes, et chacun est maintenant lu dans la nouvelle unité. Un 6 reste un 6, mais il signifie désormais 6 pouces au lieu de 6 millimètres.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Rétablir les valeurs par défaut';
$ec_lang['calc_defaults_confirm']='Réinitialiser le calculateur aux valeurs par défaut d\'origine ?';
$ec_lang['points_data_note']='(ou Copier/Coller via la zone de données)';
$ec_lang['points_data_heading']='Données du calculateur<br />(utilisez Copier pour voir le format)';
$ec_lang['points_data_points_heading']='Données des points<br />(utilisez Copier pour voir le format)';
$ec_lang['points_data_copy']='Copier';
$ec_lang['points_data_paste']='Coller';
$ec_lang['points_data_msg_line']='Rien n\'a été collé. La ligne {n} n\'a pas pu être lue comme une station et une cote.';
$ec_lang['points_data_msg_none']='Rien n\'a été collé. Aucune paire station et cote n\'a été trouvée.';
$ec_lang['calc_inputs']='Données';
$ec_lang['calc_results']='Résultats:';
$ec_lang['view_hide_line']='Masquer cette ligne';
$ec_lang['view_printable']='Version imprimable (recharger pour restaurer)';
$ec_lang['ec_name_label']='Enregistrer ce calcul :';
$ec_lang['ec_name_placeholder']='Nom';
$ec_lang['ec_name_tip']='Enregistre les données saisies dans l\'URL pour les signets, la récupération de l\'historique et le partage';
$ec_lang['calc_copy_link']='Copier le lien';
$ec_lang['ec_related_calcs']='Calculateurs associés :';
$ec_lang['calc_copy_link_done']='Copié !';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Perte de charge Darcy-Weisbach';
$ec_lang['dw_main_title']='Calculateur gratuit en ligne de perte de charge Darcy-Weisbach';
$ec_lang['dw_main_desc']='Perte de charge Darcy-Weisbach pour un diamètre, une rugosité et un débit donnés';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Hauteur de rugosité absolue, e, de la paroi de la conduite. Valeurs typiques : acier (neuf) 0,046 mm, acier (usagé) 0,15 mm, HDPE 0,003 mm, PVC/uPVC 0,0015 mm, béton 0,3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s pour l\'eau claire à 20°C">Viscosité cinématique, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Viscosité cinématique, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s pour l\'eau claire à 20°C';
$ec_lang['dw_reynolds_number']='Nombre de Reynolds, Re';
$ec_lang['dw_flow_regime']='Régime d’écoulement';
$ec_lang['dw_regime_laminar']='laminaire';
$ec_lang['dw_regime_transitional']='de transition';
$ec_lang['dw_regime_turbulent']='turbulent';
$ec_lang['dw_friction_factor_method']='Méthode du facteur de frottement';
$ec_lang['dw_friction_factor']='Facteur de frottement, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Perte de charge Hazen-Williams';
$ec_lang['hw_main_title']='Calculateur gratuit en ligne de perte de charge Hazen-Williams';
$ec_lang['hw_main_desc']='Perte de charge Hazen-Williams pour un diamètre, un coefficient de Hazen-Williams C et un débit donnés';
$ec_lang['hw_hgl_1']='LHP aval';
$ec_lang['hw_hgl_2']='LHP amont';
$ec_lang['hw_elev_up']='Cote amont';
$ec_lang['hw_pressure_up']='Pression amont';
$ec_lang['hw_elev_down']='Cote aval';
$ec_lang['hw_pressure_down']='Pression aval';
$ec_lang['hw_pressure_check']='Vérification de la pression';
$ec_lang['hw_pressure_ok_short']='Pression positive';
$ec_lang['hw_pressure_neg_short']='Pression négative';
$ec_lang['hw_pressure_neg']='La pression aval est inférieure à zéro. La LHP passe sous la conduite, si bien que celle-ci ne s\'écoulerait pas pleine et ce résultat peut ne pas être valide.';
$ec_lang['hw_roughness']='Coefficient Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>Cet outil de calcul ne modélise pas le profil de la conduite entre les deux extrémités.</dt><dd>Il n\'utilise que les cotes amont et aval que vous saisissez. Si le terrain s\'élève plus haut que l\'une ou l\'autre extrémité en un point intermédiaire, la pression en ce point haut est inférieure à toute pression indiquée ici. Relancez le calcul pour la longueur allant de l\'extrémité amont jusqu\'au point haut afin de le vérifier.</dd><dd>Là où la LHP passe sous la conduite, l\'eau est sous pression négative. L\'air sort de solution, une conduite à paroi mince peut s\'effondrer, et de l\'eau souterraine contaminée peut être aspirée par les joints. Maintenez une pression positive partout le long de la conduite et prévoyez une ventouse (purgeur d\'air) à chaque point haut.</dd><dt>La pression amont est une condition aux limites que vous fournissez.</dt><dd>Relevez-la sur un manomètre, à partir du niveau d\'eau d\'un réservoir (la hauteur d\'eau au-dessus de la conduite), ou à partir d\'une courbe de pompe. Une pompe fournit une pression moindre lorsque le débit augmente ; utilisez donc le point de la courbe correspondant au débit saisi ci-dessus.</dd><dt>Additionnez vous-même les coefficients de perte de charge singulière.</dt><dd>Totalisez les valeurs K de chaque vanne, coude, té, compteur et entrée de la conduite, et saisissez ce total. Suivez le lien de ce champ pour des valeurs typiques. Sur une conduite d\'adduction longue, ces pertes sont faibles par rapport au frottement, mais dans une tuyauterie de station courte, elles peuvent représenter l\'essentiel de la perte.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Canal à section irrégulière Manning';
$ec_lang['mi_main_title']='Calculateur Manning gratuit en ligne de canal à section irrégulière';
$ec_lang['mi_main_desc']='Calculateur d\'écoulement uniforme Manning en canal à section irrégulière';
$ec_lang['mi_waterSurfaceElevation']='Cote de la surface libre';
$ec_lang['mi_q_617']='<span class="ec-help" title="Le débit composé, Q, utilisant un n composé pour chaque région selon Chow 6-17, vitesses égales">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Points de la section en travers';
$ec_lang['mi_groupPoint']='Point';
$ec_lang['mi_groupSegment']='Segment';
$ec_lang['mi_groupRegion']='Région';
$ec_lang['mi_station']='Sta.';
$ec_lang['mi_elevation']='Cote';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />limite de<br />région<br />(Berge)';
$ec_lang['mi_tau']='Cisaill.<br />fond<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />composé';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n composé';
$ec_lang['mi_notes_1_def']='Ce calculateur suit le manuel de référence HEC-RAS pour calculer le n composé par région selon Chow 1959, page 136, équation 6-17 (et non 6-18).';
$ec_lang['mi_notes_3_term']='Erratum';
$ec_lang['mi_notes_3_def']='Trouvée et corrigée le 23 août 2026. Un segment tracé exactement à la verticale — deux points à la même station, l\'un au-dessus de l\'autre, comme on dessine un canal rectangulaire, un dalot ou un mur de soutènement — n\'ajoutait aucun périmètre mouillé. Les résultats obtenus avant cette date sont trop élevés pour toute section comportant un mur vertical : un canal de 10 de large et 5 de profond recevait un périmètre mouillé de 10 au lieu de 20, et un débit environ 1,6 fois trop élevé. Une berge en pente, même raide, n\'a jamais été affectée, pas plus qu\'un mur s\'élevant au-dessus de l\'eau. Si vous avez utilisé cette page sur une section comportant un mur vertical, relancez le calcul.';
$ec_lang['mi_notes_2_term']='Revêtement rocheux';
$ec_lang['mi_notes_2_def']='Utilisez le calculateur de canal trapézoïdal Manning pour dimensionner le revêtement rocheux. Ce calculateur est destiné aux sections naturelles.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Écoulement Manning en conduite';
$ec_lang['mpf_main_title']='Calculateur gratuit en ligne de la formule Manning pour l\'écoulement en conduite';
$ec_lang['mpf_main_desc']='Écoulement uniforme Manning en conduite à pente et taux de remplissage donnés';
$ec_lang['mpf_pipe_diameter']='Diamètre de la conduite, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Rugosité de Manning, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Pente de frottement, S<sub>f</sub></a><span class="ec-help" title="Parfois égale à la pente de la conduite. Suivez le lien pour l\'explication (en anglais seulement)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Taux de remplissage, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Débit, Q';
$ec_lang['mpf_flow_tip']='Débit et profondeur calculés pour une conduite de longueur infinie. Faire entrer ce débit dans la conduite peut nécessiter une charge amont plus élevée. Voir les notes ci-dessous pour plus de détails et une vidéo explicative.';
$ec_lang['mpf_velocity']='Vitesse, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Énergie cinétique exprimée en hauteur de colonne d\'eau, v²/2g">Charge cinétique, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Section mouillée, A';
$ec_lang['mpf_pipe_area']='Section de la conduite, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Rapport des sections, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Périmètre mouillé, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Rayon hydraulique, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Largeur au miroir, T';
$ec_lang['mpf_froude_number']='Nombre de Froude, Fr';
$ec_lang['mpf_shear_stress']='Contrainte de cisaillement moyenne, τ';
$ec_lang['mpf_full_flow']='Débit à section pleine, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Rapport au débit à section pleine, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Il s\'agit du débit (et de la profondeur) à l\'intérieur d\'une conduite de <em>longueur infinie</em>.</dt><dd>Faire entrer le débit dans la conduite peut nécessiter une charge amont nettement plus élevée. Ajoutez au moins 1,5 fois la charge cinétique pour obtenir la charge amont, ou <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">consultez mon tutoriel de 2 minutes</a> pour les calculs standard de charge amont de buse à l\'aide de <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, le logiciel gratuit de calcul de buses de la Federal Highway Administration (administration fédérale des routes) des États-Unis.</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Vous concevez un égout sanitaire ?</dt><dd>Consultez les <a target="_blank" href="/sewslope.php">tableaux de pente minimale d\'égout</a> pour les conduites de 4 à 96 pouces (100 à 2400 mm), donnés en m/m, mm/m et pourcentage, ainsi que l\'étude sur les <a target="_blank" href="/peakfact.php">facteurs de pointe pour les très faibles débits</a>. Ces deux documents de référence sont uniquement en anglais.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Entrez un Q cible positif.';
$ec_lang['mpf_solver_no_solution']='Aucune solution : Q dépasse la capacité de la conduite à y/d0 = 93.8% (Qmax = {qmax} dans les unités choisies).';
$ec_lang['mpf_solve_btn']='Calculer';
$ec_lang['mpf_solve_for_flow']='pour débit, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Perte de charge Manning en conduite';
$ec_lang['mphl_main_title']='Calculateur gratuit en ligne de perte de charge Manning en conduite';
$ec_lang['mphl_main_desc']='Formule de Manning — perte de charge pour un débit à section pleine donné';
$ec_lang['mphl_pipe_length']='Longueur, L';
$ec_lang['mphl_area']='Section, A';
$ec_lang['mphl_total_junction_k']='Coefficient de perte de charge singulière (locale), k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Coefficient de perte, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Coefficient de perte de charge singulière (locale), km. Ces pertes se produisent aux jonctions de conduites, aux entrées, aux sorties, aux coudes et aux vannes — le terme « singulière » est conventionnel mais trompeur ; dans une conduite courte, elles peuvent égaler ou dépasser les pertes par frottement. Valeurs typiques de k : entrée à arête vive 0.5, chaque coude à 45° 0.2–0.3, vanne-guillotine (entièrement ouverte) 0.1, vanne papillon 0.2, sortie (vers un réservoir ou l\'atmosphère) 1.0. Additionnez tous les raccords pour obtenir le km total. La valeur par défaut de 2.0 suppose une entrée, une sortie et deux coudes à 45°.';
$ec_lang['mphl_friction_slope']='Pente de frottement';
$ec_lang['mphl_friction_loss']='Perte de charge par frottement, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Perte de charge singulière (locale), h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Perte de charge totale, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='LHE aval';
$ec_lang['mphl_egl_2']='LHE amont';
$ec_lang['mphl_hgl_egl_tip']='Ce résultat peut ne pas être valide aux endroits où la conduite s\'élève au-dessus de la ligne piézométrique.';
$ec_lang['mphl_note_1']='<dl><dt>Cet outil de calcul ne modélise pas le profil de la conduite entre les deux extrémités.</dt><dd>Si la LHP descend sous le sommet de la conduite en un point quelconque, ce calcul peut ne pas être valide.</dd><dt>Pour une entrée libre (buse), il est nécessaire de vérifier les conditions de contrôle à l\'entrée.</dt><dd>1. La LHP amont doit être supérieure à la cote de profondeur normale amont (et plus haute que la conduite elle-même !).</dd><dd>2. La charge amont d\'une buse est mieux représentée par la LHE amont que par la LHP amont.</dd><dd>3. Voir <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">mon tutoriel de 2 minutes</a> pour les calculs simples et standard de charge amont de buse à l\'aide de <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, le logiciel gratuit de calcul de buses de la Federal Highway Administration (administration fédérale des routes) des États-Unis.</dd><dd>4. Cette page ne résout que le cas du contrôle à la sortie : une conduite en charge sur toute sa longueur, où les conditions aval déterminent la charge. La conception d\'une buse consiste justement à déterminer si c\'est le contrôle à l\'entrée ou à la sortie qui gouverne, donc utilisez HY-8 dès que l\'un des deux cas est possible.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Canal trapézoïdal Manning';
$ec_lang['mtc_main_title']='Calculateur gratuit en ligne de la formule Manning pour canal trapézoïdal';
$ec_lang['mtc_main_desc']='Écoulement uniforme Manning en canal trapézoïdal à pente et profondeur données';
$ec_lang['mtc_bottom_width']='Largeur du fond, b';
$ec_lang['mtc_side_slope_1']='Talus 1, z<sub>1</sub> (horiz./vert.)';
$ec_lang['mtc_side_slope_2']='Talus 2, z<sub>2</sub> (horiz./vert.)';
$ec_lang['mtc_channel_slope']='Pente du canal, S';
$ec_lang['mtc_flow_depth']='Profondeur d\'écoulement, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Angle de courbure, β</a><span class="ec-help" title="Pour le dimensionnement des enrochements. Suivez le lien pour le schéma."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Densité relative à l\'eau. Valeur typique ≈ 2,65 pour la roche concassée.">Densité relative de la roche, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Granulométrie de conception, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n selon la taille des enrochements de calcul (méthode Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n selon la taille des enrochements de calcul (méthode Blodgett)';
$ec_lang['mtc_n_bathurst']='n selon la taille des enrochements de calcul (méthode Bathurst)';
$ec_lang['mtc_n_pi']='n selon la taille des enrochements de calcul (P&I, méthode Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett c. Bathurst';
$ec_lang['mtc_pi_range_check']='Vérification de plage P&I';
$ec_lang['mtc_pi_ok']='d50 dans la plage P&I';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='s.o.';
$ec_lang['mtc_pi_out_of_range']='Hors plage';
$ec_lang['mtc_pi_tip']='Extrapolation hors de la plage de données (0,28–0,36 ft) à partir de laquelle cette équation a été établie — à considérer comme une vérification approximative, pas comme une base de conception';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Selon Isbash (1936) et le comté de Maricopa, Arizona, États-Unis.">Granulométrie d\'enrochement anguleux requise au fond, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Selon Isbash (1936) et le comté de Maricopa, Arizona, États-Unis.">Granulométrie d\'enrochement anguleux requise sur talus 1, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Selon Isbash (1936) et le comté de Maricopa, Arizona, États-Unis.">Granulométrie d\'enrochement anguleux requise sur talus 2, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Selon Maynord, Ruff et Abt (1989). Dans une courbe, la roche est dimensionnée pour une vitesse de courbure de 4/3 de la moyenne, selon California Division of Highways (1970) ; le facteur 1,5 propre à Maynord s\'applique aux chenaux naturels.">Granulométrie d\'enrochement anguleux requise, D<sub>50</sub> (Maynord, Ruff et Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Granulométrie d\'enrochement anguleux requise, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Vitesse raisonnable pour les hypothèses d\'écoulement uniforme.';
$ec_lang['mtc_vel_low']='Vitesse faible — risque de sédimentation.';
$ec_lang['mtc_vel_high']='La vitesse est élevée et peut ne pas être réaliste : vérifier l\'érosion du revêtement du canal, la profondeur d\'eau supplémentaire dans les coudes et la perte d\'énergie aux élargissements ou obstacles.';
$ec_lang['mtc_iteration_tip']='Choisissez une option de rugosité (B/B pour Blodgett–Bathurst est recommandée) et une option de taille d\'enrochement (Isbash recommandée) pour itérer automatiquement vers une taille d\'enrochement uniforme adaptée à votre débit cible. Voir les notes ci-dessous pour la méthode complète. Pour ne pas itérer, saisissez votre propre valeur de rugosité (suivez le lien pour des conseils) et ignorez la taille d\'enrochement.';
$ec_lang['mtc_note_1']='<dl><dt>Itération automatique de la taille des enrochements et de la rugosité</dt><dd>Choisissez une option de rugosité (B/B pour Blodgett–Bathurst est recommandée) et une option de taille d\'enrochement de calcul (Isbash recommandée). Ajustez la profondeur et le coefficient de sécurité sur la taille des enrochements pour atteindre votre débit cible avec une taille d\'enrochement uniforme. À chaque modification d\'une saisie, le calculateur répète ces étapes : 1. La rugosité est calculée à partir de la taille d\'enrochement de calcul. 2. La valeur de rugosité issue de la méthode choisie est copiée dans la saisie de rugosité. 3. Le débit du canal et la taille d\'enrochement requise sont calculés. 4. La taille d\'enrochement de calcul est ajustée. 5. Les étapes sont répétées jusqu\'à ce que l\'erreur sur la taille d\'enrochement de calcul soit très faible.</dd><dt>Calculateur simple (sans itération)</dt><dd>Saisissez la valeur de rugosité souhaitée. Ignorez la zone de saisie de la taille d\'enrochement de calcul.</dd></dl>';
$ec_lang['mtc_note_2_term']='Vérification de la vitesse';
$ec_lang['mtc_note_2_def']='Une vitesse élevée implique une chute de niveau importante ayant produit une énergie spécifique élevée. Cette énergie peut être dissipée rapidement aux élargissements, coudes ou obstacles. Vérifiez que cela est raisonnable pour le site.';
$ec_lang['mtc_solver_no_solution']='Aucune solution trouvée pour le Q donné avec ces paramètres de canal.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Déversoir simple';
$ec_lang['ws_main_title']='Calculateur gratuit en ligne de débit sur déversoir simple à seuil large';
$ec_lang['ws_main_desc']='Calculateur de débit sur déversoir simple à seuil large';
$ec_lang['ws_weirLength']='Longueur du déversoir, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Énergie par unité de poids d\'eau — une hauteur de colonne d\'eau, non une pression">Charge, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Coefficient de déversoir, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Remarques';
$ec_lang['ws_notes_we_term']='Équation du déversoir';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Déversoir irrégulier';
$ec_lang['wi_main_title']='Calculateur gratuit en ligne de débit sur déversoir irrégulier segmenté à profondeur variable';
$ec_lang['wi_main_desc']='Calculateur de débit sur déversoir irrégulier';
$ec_lang['wi_weirPoints']='Points du déversoir';
$ec_lang['wi_pondingHeight']='Hauteur de remous';
$ec_lang['wi_incrementalFlow']='Débit élémentaire';
$ec_lang['wi_cumulativeFlow']='Débit cumulé';
$ec_lang['wi_notes_we_def']='q = si (longueur = 0) alors 0 sinon si (pente=0) alors cw*longueur*d<sub>0</sub><sup>1.5</sup> sinon cw/(2.5*pente) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) où d<sub>1</sub> et d<sub>0</sub> sont toujours positifs ou nuls';
// Orifice Flow
$ec_lang['or_main_menu']='Débit par orifice';
$ec_lang['or_main_title']='Calculateur gratuit en ligne de débit par orifice';
$ec_lang['or_main_desc']='Débit par orifice — libre ou noyé';
$ec_lang['or_shape_circular']='Circulaire';
$ec_lang['or_shape_rectangular']='Rectangulaire';
$ec_lang['or_diameter']='<span class="ec-help" title="Diamètre pour une ouverture circulaire ; hauteur pour une ouverture rectangulaire">Diamètre ou hauteur, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Ouvertures rectangulaires uniquement">Largeur, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Bas de l\'ouverture">Cote du radier <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Niveau d\'eau amont';
$ec_lang['or_twe']='Niveau d\'eau aval';
$ec_lang['or_cd']='Coefficient de décharge, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Cote du centroïde';
$ec_lang['or_head']='<span class="ec-help" title="Énergie par unité de poids d\'eau — une hauteur de colonne d\'eau, non une pression">Charge effective, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Aire de l\'ouverture, A';
$ec_lang['or_regime']='Vérification du régime d\'orifice';
$ec_lang['or_regime_valid']='Déversement libre';
$ec_lang['or_regime_submerged']='Orifice noyé';
$ec_lang['or_regime_submerged_tip']='TWE au-dessus du centroïde — régime d\'orifice toujours valide';
$ec_lang['or_regime_warn']='Hors régime d\'orifice';
$ec_lang['or_regime_warn_tip']='Niveau d\'eau amont sous la couronne';
$ec_lang['or_regime_twe_above_hwe']='Vérifier les données';
$ec_lang['or_regime_twe_above_hwe_tip']='Niveau d\'eau aval (TWE) au-dessus du niveau d\'eau amont (HWE)';
$ec_lang['or_notes_1_term']='Équation d\'orifice';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Pour un déversement libre : h = HWE − centroïde. Pour un écoulement noyé (TWE au-dessus du radier) : h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Régime d\'orifice';
$ec_lang['or_notes_2_def']='Les équations de débit par orifice s\'appliquent lorsque la surface d\'eau amont est au-dessus de la couronne (le sommet) de l\'ouverture. Lorsqu\'elle est en dessous de la couronne, utilisez plutôt une équation de déversoir.';
$ec_lang['or_notes_3_term']='Coefficient de décharge';
$ec_lang['or_notes_3_def']='C<sub>d</sub> varie d\'environ 0,60 à 0,65 pour les orifices à arête vive. Les entrées arrondies ou en retrait ont des valeurs différentes. Voir l\'<a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> ou le Manuel de référence hydraulique HEC-RAS pour plus d\'indications.';
$ec_lang['or_notes_4_term']='Submersion';
$ec_lang['or_notes_4_def']='Lorsque le niveau d\'eau aval (TWE) est au-dessus du radier de l\'ouverture, ce calculateur applique automatiquement l\'équation d\'orifice noyé avec h = HWE − TWE. Lorsque TWE est au niveau du radier ou en dessous, un déversement libre est supposé et h = HWE − centroïde.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Micro-Hydroélectricité';
$ec_lang['mhp_main_title']='Calculateur Gratuit de Puissance Micro-Hydroélectrique';
$ec_lang['mhp_main_desc']='Calculateur de Puissance Micro-Hydroélectrique au Fil de l\'Eau';
$ec_lang['mhp_gross_head']='Hauteur brute, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Diamètre de la conduite forcée (conduite d\'alimentation)">Diamètre de la conduite forcée, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Rendement de l\'installation, η (0–1)';
$ec_lang['mhp_vel_check']='Vérification de la vitesse';
$ec_lang['mhp_hl_check']='Vérification de la perte de charge';
$ec_lang['mhp_hnet']='Hauteur nette, H<sub>net</sub>';
$ec_lang['mhp_power']='Puissance produite, P';
$ec_lang['mhp_annual_kwh']='P en énergie annuelle';
$ec_lang['mhp_vel_low']='Vitesse faible : risque de sédimentation et d\'entraînement d\'air.';
$ec_lang['mhp_vel_high']='Vitesse élevée : vérifier les pertes de transition, l\'énergie disponible et le coup de bélier.';
$ec_lang['mhp_vel_ok_short']='Bien';
$ec_lang['mhp_vel_high_short']='Élevée';
$ec_lang['mhp_vel_low_short']='Faible';
$ec_lang['mhp_vel_ok_tip']='La vitesse se situe dans la plage efficace pour la conception de la conduite forcée.';
$ec_lang['mhp_hl_ok_tip']='La perte de charge est inférieure à 10 % de la charge brute. Ce diamètre de conduite est économique.';
$ec_lang['mhp_hl_warn_tip']='La perte de charge dépasse 10 % de la charge brute. Envisagez une conduite plus grande.';
$ec_lang['mhp_hl_bad_tip']='La perte de charge dépasse 20 % de la charge brute. Redimensionnez la conduite.';
$ec_lang['mhp_notes_1_term']='Perte de charge';
$ec_lang['mhp_notes_1_def']='La perte totale dans la conduite forcée h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, où h<sub>f</sub> = f(L/D)(v²/2g) est la perte par frottement de Darcy-Weisbach et h<sub>m</sub> = k<sub>m</sub>·v²/2g couvre les entrées, coudes et vannes. Hauteur nette H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Vitesse';
$ec_lang['mhp_notes_2_def']='Vérifiez que la vitesse est raisonnable compte tenu de la chute disponible et du coût de la conduite. Une vitesse très faible peut indiquer un surdimensionnement ; une vitesse très élevée peut augmenter les pertes par frottement et le risque de coup de bélier.';
$ec_lang['mhp_notes_3_term']='Objectif de perte de charge';
$ec_lang['mhp_notes_3_def']='Des pertes dans la conduite forcée (conduite d\'amenée) inférieures à 10 % de la hauteur brute sont généralement économiques. Le compromis optimal entre le coût de la conduite et la puissance perdue se situe souvent autour de 4–6 %, là où le prix de l\'électricité est élevé.';
$ec_lang['mhp_notes_6_term']='Rendement';
$ec_lang['mhp_notes_6_def']='Le rendement typique de l\'installation η varie de 0,70 à 0,85 pour les turbines Pelton et à flux croisé courantes en micro-hydroélectricité. Utilisez 0,75 comme première estimation prudente.';
$ec_lang['mhp_notes_7_term']='Énergie annuelle';
$ec_lang['mhp_notes_7_def']='L\'énergie annuelle suppose un fonctionnement continu à débit plein (8760 heures/an). La production réelle sera plus faible en raison de la variation saisonnière du débit, des temps d\'arrêt pour maintenance et du facteur de charge.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Temps de vidange d\'étang et de réservoir';
$ec_lang['odt_main_title']='Calculateur gratuit en ligne du temps de vidange d\'étang, de bassin et de réservoir (orifice)';
$ec_lang['odt_main_desc']='Temps de vidange d\'un étang, bassin ou réservoir — Sortie par orifice, méthode du volume conique';
$ec_lang['odt_h1_elev']='Cote initiale de la surface libre';
$ec_lang['odt_a1']='Superficie initiale, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Cote finale de la surface libre';
$ec_lang['odt_a0']='Superficie à la cote du centroïde, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Interpolée à partir du modèle conique à la cote finale">Superficie finale, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Vérification de la cote finale';
$ec_lang['odt_h2_ok']='Cote finale au-dessus du sommet de l\'orifice';
$ec_lang['odt_h2_warn']='Cote finale au niveau ou en dessous du sommet de l\'orifice';
$ec_lang['odt_h2_warn_tip']='Sommet de l\'orifice = centroïde + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Diamètre (circulaire) ou hauteur (rectangulaire)">Orifice D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Rectangulaire uniquement">Largeur de l\'orifice, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Temps de vidange (s)';
$ec_lang['odt_t_min']='Temps de vidange (min)';
$ec_lang['odt_t_hr']='Temps de vidange (h)';
$ec_lang['odt_t_day']='Temps de vidange (j)';
$ec_lang['odt_notes_1_term']='Formule';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) donne le temps de vidange depuis la charge H jusqu\'à l\'orifice. Temps de vidange = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), où H<sub>1</sub> = cote de départ − cote de l\'orifice, H<sub>2</sub> = cote finale − cote de l\'orifice.';
$ec_lang['odt_notes_2_term']='Méthode';
$ec_lang['odt_notes_2_def']='La méthode du volume conique modélise le bassin ou l\'étang comme une section conique entre la superficie initiale A<sub>1</sub> à la surface libre de départ et la superficie A<sub>0</sub> à la cote du centroïde de l\'orifice. A<sub>2</sub>, la superficie du bassin à la cote finale, est interpolée à partir de A<sub>1</sub> et A<sub>0</sub> selon le modèle conique. Le temps de vidange de la cote de départ à la cote finale est égal au temps de vidange total de H<sub>1</sub> à l\'orifice moins le temps de vidange restant de H<sub>2</sub> à l\'orifice.';
$ec_lang['odt_h1']='<span class="ec-help" title="Cote initiale de la surface libre moins cote du centroïde de l\'orifice">Charge initiale, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Débit max, Q<sub>max</sub>';
$ec_lang['odt_vol']='Volume vidangé';
$ec_lang['odt_sketch_start']='Début';
$ec_lang['odt_sketch_end']='Fin';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Espacement des goutteurs, S<sub>e</sub>';
$ec_lang['ip_sl']='Espacement des rampes, S<sub>l</sub>';
$ec_lang['ip_n_e']='Goutteurs par rampe, n<sub>e</sub>';
$ec_lang['ip_n_l']='Rampes par zone, n<sub>l</sub>';
$ec_lang['ip_d']='Profondeur d\'application cible, d';
$ec_lang['ip_a_e']='Surface par goutteur, A<sub>e</sub>';
$ec_lang['ip_pr']='Taux d\'application, PR';
$ec_lang['ip_q_lat']='Débit par rampe, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Débit de la zone, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Durée (heures)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Infiltration en Canal';
$ec_lang['cs_main_title']='Calculateur gratuit en ligne des pertes par infiltration et du rendement de transport d\'eau en canal';
$ec_lang['cs_main_desc']='Pertes par Infiltration en Canal & Rendement de Transport d\'Eau — Méthode Entrée-Sortie';
$ec_lang['cs_Q_in']='Débit entrant, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Débit sortant, Q<sub>out</sub>';
$ec_lang['cs_L']='Longueur du bief, L';
$ec_lang['cs_Q_loss']='Taux de perte par infiltration, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Vérification de la mesure';
$ec_lang['cs_pct_loss']='Fraction perdue';
$ec_lang['cs_Ec']='Rendement de transport d\'eau, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Classe de rendement';
$ec_lang['cs_Vol_day']='Volume perdu quotidiennement';
$ec_lang['cs_Vol_year']='Volume perdu annuellement';
$ec_lang['cs_Q_loss_per_L']='Perte par unité de longueur, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Valeur de l\'eau';
$ec_lang['cs_lining_cost']='Coût du revêtement';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Objectif de rendement de transport d\'eau après revêtement ; fraction 0–1">Objectif de revêtement, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Surface de revêtement, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Valeur annuelle perdue';
$ec_lang['cs_annual_value_recovered']='Valeur annuelle récupérée';
$ec_lang['cs_lining_total_cost']='Coût total du revêtement';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Récupération simple = coût total du revêtement ÷ valeur annuelle récupérée">Période de récupération <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — infiltration détectée';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — aucune perte mesurable';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — vérifiez les mesures';
$ec_lang['cs_Ec_good']='Bonne — E<sub>c</sub> ≥ 80 %';
$ec_lang['cs_Ec_fair']='Moyenne — E<sub>c</sub> 60–80 %';
$ec_lang['cs_Ec_poor']='Mauvaise — E<sub>c</sub> < 60 %';
$ec_lang['cs_notes_1_def']='La méthode entrée-sortie estime l\'infiltration en mesurant le débit en tête et en queue d\'un bief de canal : Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Rendement de transport d\'eau E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Le volume annuel suppose un fonctionnement continu à plein débit ; la perte réelle est plus faible pour les canaux saisonniers ou à débit partiel.';
$ec_lang['cs_notes_2_term']='Classes de Rendement';
$ec_lang['cs_notes_2_def']='Canaux en terre non revêtus typiques : E<sub>c</sub> = 60–80 %. Canaux en terre bien entretenus : 75–85 %. Canaux en béton : 90–98 %. Des pertes par infiltration supérieures à 30 % du débit entrant justifient souvent un investissement de revêtement. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Délai de Récupération du Revêtement';
$ec_lang['cs_notes_3_def']='Saisissez la valeur de l\'eau et le coût du revêtement dans une devise cohérente quelconque. Surface de revêtement = longueur du bief × périmètre mouillé — le périmètre mouillé de la section transversale du canal à la profondeur d\'écoulement mesurée (largeur du fond plus les deux talus mouillés). La valeur annuelle récupérée suppose que le canal revêtu atteint l\'E<sub>c</sub> cible en continu. Le délai de récupération réel sera plus long pour les canaux saisonniers ou si le revêtement n\'atteint pas le rendement cible.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3e éd. (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='À propos';
$ec_lang['install_main_menu']='Installer';
$ec_lang['install_main_title']='Installer EngCalcs';
$ec_lang['install_main_desc']='Ajouter à votre appareil pour une utilisation hors ligne';
$ec_lang['install_intro']='EngCalcs est une application web progressive (PWA). Une fois installée, tous les calculateurs fonctionnent entièrement hors ligne — aucune connexion internet n\'est nécessaire.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Ouvrez une page de calculateur dans Chrome.</li><li>Appuyez sur le bouton <strong>⬇ Installer</strong> dans la barre de navigation en haut, ou appuyez sur le menu du navigateur (⋮) et choisissez <strong>Ajouter à l\'écran d\'accueil</strong>.</li><li>Appuyez sur <strong>Installer</strong> dans la fenêtre qui s\'affiche.</li><li>EngCalcs apparaît sur votre écran d\'accueil et fonctionne hors ligne.</li>';
$ec_lang['install_now_btn']='⬇ Installer maintenant';
$ec_lang['install_prompt_unavailable']='Fenêtre d\'installation indisponible — utilisez plutôt le menu de votre navigateur.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Ouvrez une page de calculateur dans Safari.</li><li>Appuyez sur le bouton <strong>Partager</strong> (carré avec une flèche vers le haut).</li><li>Faites défiler vers le bas et appuyez sur <strong>Sur l\'écran d\'accueil</strong>.</li><li>Appuyez sur <strong>Ajouter</strong>. EngCalcs apparaît sur votre écran d\'accueil.</li>';
$ec_lang['install_ios_note']='Sur iOS, l\'installation passe toujours par le menu Partager — il n\'y a pas de fenêtre d\'installation automatique.';
$ec_lang['install_desktop_heading']='Ordinateur (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Ouvrez une page de calculateur.</li><li>Cliquez sur l\'<strong>icône d\'installation</strong> (⊕ ou icône d\'ordinateur) dans la barre d\'adresse du navigateur, ou ouvrez le menu du navigateur et choisissez <strong>Installer EngCalcs…</strong></li><li>Cliquez sur <strong>Installer</strong>. EngCalcs s\'ouvre dans sa propre fenêtre d\'application.</li>';
$ec_lang['install_firefox_heading']='Firefox / Autres navigateurs';
$ec_lang['install_firefox_body']='Si le navigateur ne propose aucune option d\'installation, utilisez les calculateurs dans le navigateur comme d\'habitude. Après la première visite, les pages sont mises en cache automatiquement pour une utilisation hors ligne. Firefox sur ordinateur est le cas courant.';
$ec_lang['install_cached_heading']='Ce qui est mis en cache';
$ec_lang['install_cached_body']='La première fois que vous installez EngCalcs, toutes les pages de calculateurs et leurs fichiers associés (scripts, styles) sont enregistrés automatiquement sur votre appareil. Ensuite, tout fonctionne sans connexion internet. Votre choix de langue est mémorisé depuis votre dernière visite en ligne.';
$ec_lang['contact_main_menu']='Contact';
$ec_lang['about_main_title']='À propos des calculateurs HawsEDC';
$ec_lang['about_main_desc']='Mission, logiciel libre et contribution';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Mission</h3><p>Les Calculatrices d\'Ingénierie HawsEDC sont offertes gratuitement en ligne depuis 2010. Elles existent pour servir les ingénieurs et les travailleurs de terrain du monde entier — en particulier ceux qui travaillent dans des régions à faibles ressources en eau, à ressources limitées ou peu desservies. Ces outils font partie d\'une mission humanitaire plus large : dire à chaque être humain, de la manière la plus concrète et la plus efficace possible, <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">qu\'il est aimé et chéri pour toujours, qu\'il n\'a rien à craindre, et qu\'il ne va pas tout gâcher</a>.</p><p>Les calculatrices sont le véhicule. La destination est un monde libéré de la souffrance.</p><h3>Licence libre et open source</h3><p>Tout le code est publié sous la <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">Licence Publique Générale GNU v3.0 ou ultérieure</a> — libre comme dans liberté. Vous pouvez utiliser, étudier, modifier et redistribuer le code selon les mêmes termes.</p><p>Le site qui les héberge est offert gratuitement aujourd\'hui et depuis 2010 ; si un jour il ne peut plus l\'être, le logiciel reste à vous pour l\'exécuter.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Code Source</h3><p>Le code source complet est disponible publiquement sur GitHub :</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Vous pouvez parcourir le code, signaler des problèmes ou créer une bifurcation (fork) du dépôt là-bas.</p><h3>Contribuer</h3><p>Toute aide est la bienvenue. <a href="contact.php">Contactez Tom Haws</a>.</p><ul><li><strong>Traductions :</strong> Proposez une meilleure formulation. Améliorez ou ajoutez une langue.</li><li><strong>Rapports de bogues :</strong> Utilisez le formulaire de commentaires sur n\'importe quelle page de calculatrice, ou signalez un problème sur GitHub.</li><li><strong>Nouvelles calculatrices :</strong> Les idées d\'outils de génie hydraulique au service des travailleurs de terrain et des praticiens de l\'irrigation sont particulièrement bienvenues.</li><li><strong>Hébergement :</strong> Si vous pouvez héberger une copie miroir de ces calculatrices pour une région à connectivité limitée, veuillez me contacter.</li></ul><h3>Utilisation hors ligne</h3><p>Ouvrez n\'importe quelle calculatrice une fois en étant connecté, et toutes continuent de fonctionner quand vous ne l\'êtes pas : votre navigateur stocke toute la suite au fur et à mesure. Le mécanisme est une <strong>Application Web Progressive (PWA)</strong>, si vous voulez en savoir plus. Ensuite, toutes les calculatrices fonctionnent hors ligne — sans connexion internet requise.</p><p>Sur Android ou iOS, utilisez l\'option « Ajouter à l\'écran d\'accueil » de votre navigateur pour installer EngCalcs comme application sur votre appareil. Sur ordinateur, recherchez l\'icône d\'installation dans la barre d\'adresse de votre navigateur.</p><p>Vous pouvez également enregistrer n\'importe quelle calculatrice individuelle grâce au menu « Enregistrer sous… » de votre navigateur, pour une utilisation hors ligne ponctuelle.</p><h3>Contact</h3><p>Tom Haws, ingénieur hydraulique et fondateur de ces calculatrices.<br />Utilisez le formulaire de commentaires sur n\'importe quelle page de calculatrice, ou accédez au code source sur <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='Envoyer un message à Tom Haws';
$ec_lang['contactYourName']='Votre nom:';
$ec_lang['contactYourEmail']='Votre adresse e-mail:';
$ec_lang['contactSubject']='Sujet:';
$ec_lang['contact_message']='Message :';
$ec_lang['contactSpamPrefix']='Cinq plus un égale';
$ec_lang['contactSpamPostfix']='(Veuillez l\'écrire en lettres. 1=un 2=deux 3=trois 4=quatre 5=cinq 6=six 7=sept +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Envoyer le message';
$ec_lang['contact_success']='Merci d\'avoir pris le temps d\'écrire.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Conception de Coursier en Enrochement (Robinson)';
$ec_lang['rc_main_title']='Calculateur Gratuit de Conception de Coursier en Enrochement — Robinson (1998)';
$ec_lang['rc_main_desc']='Dimensionnement de l\'Enrochement du Coursier — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Pente du radier du coursier, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Débit par unité de largeur à l\'entrée du coursier. Pour un canal de largeur de fond B avec débit total Q, utiliser q_t = Q / B.">Débit unitaire total, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Porosité de l\'enrochement, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Densité relative à l\'eau. Granit concassé ou basalte typique ≈ 2,65. Plage valide de Robinson : 2,54 à 2,82.">Densité relative du matériau, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Écart-type granulométrique. Enrochement uniforme ≈ 1,25. Plage valide Robinson : 1,15 à 1,47.">Granulométrie SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="La mise en charge (Hp > yn) est favorable, car elle réduit l\'érosion en amont. (USDA)">Profondeur d\'eau normale dans le canal amont, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Éq. 1 (S0 < 0,10) ou Éq. 2 (0,10–0,40). Valide : D50 15–278 mm, S0 0,02–0,40. Hors plage : extrapolé.">Taille médiane requise des blocs, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Équation appliquée';
$ec_lang['rc_sg_check']='Vérification de la densité relative';
$ec_lang['rc_SD_check']='Vérification de la granulométrie SD';
$ec_lang['rc_sg_ok']   ='sg dans la plage valide';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg inférieur à la plage Robinson';
$ec_lang['rc_sg_high'] ='sg supérieur à la plage Robinson';
$ec_lang['rc_sg_high_tip']='Plage valide : 2,54–2,82';
$ec_lang['rc_SD_ok']   ='SD dans la plage valide';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD inférieur à la plage Robinson';
$ec_lang['rc_SD_high'] ='SD supérieur à la plage Robinson';
$ec_lang['rc_SD_high_tip']='Plage valide : 1,15–1,47';
$ec_lang['rc_layer']='Épaisseur de la couche de blocs (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Rayon de courbure en crête (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Longueur d\'arc en crête';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Requis pour le support structurel de l\'enrochement du coursier. « La hauteur d\'eau minimale à l\'aval résultant du tronçon de sortie et de la résistance du canal aval est suffisante pour assurer la stabilité de l\'enrochement dans le tronçon de sortie. » (Robinson)">Longueur du radier de sortie (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Rugosité de Manning dans le coursier, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Fraction de qt s\'écoulant à travers les pores des blocs. Le reste qs s\'écoule en surface. np par défaut = 0,45 pour roche concassée anguleuse.">Vitesse à travers le manteau rocheux, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Débit unitaire dans le manteau, q<sub>m</sub>';
$ec_lang['rc_qs']='Débit unitaire de surface, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Profondeur d\'écoulement au-dessus de la surface d\'enrochement, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="La mise en charge (Hp > yn) est favorable, car elle réduit l\'érosion en amont. (USDA)">Charge au déversoir d\'entrée, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Vérification de la mise en charge à l\'entrée';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — mise en charge en amont';
$ec_lang['rc_pond_ok_tip']='La mise en charge en amont de l\'entrée du coursier est favorable ; elle réduit l\'érosion en amont. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — pas de mise en charge — risque d\'érosion à l\'entrée';
$ec_lang['rc_pond_warn_tip']='Pas de mise en charge en amont de l\'entrée du coursier ; une érosion pourrait se produire en amont. (USDA)';
$ec_lang['rc_eq1']='Éq. 1 (S<sub>0</sub> < 0,10) — pente douce';
$ec_lang['rc_eq2']='Éq. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — pente forte';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — en dessous de la plage de validation Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — au-dessus de la plage de validation Robinson';
$ec_lang['rc_notes_1_term']='Équations de dimensionnement des blocs';
$ec_lang['rc_notes_1_def']='Robinson, Rice et Kadavy (1998) ont développé deux équations empiriques pour la taille médiane d\'enrochement D<sub>50</sub> à partir de la pente du canal et du débit unitaire. L\'équation 1 s\'applique aux pentes douces (S<sub>0</sub> < 0,10) ; l\'équation 2 s\'applique aux pentes fortes (0,10 ≤ S<sub>0</sub> ≤ 0,40). Les deux équations exigent q<sub>t</sub> en m²/s et renvoient D<sub>50</sub> en mm. La plage validée est 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Débit unitaire';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> est le débit unitaire total à la crête du coursier (débit total par unité de largeur). Pour un canal de largeur de fond B transportant un débit total Q, q<sub>t</sub> ≈ Q / B, ou calculé à partir de la condition de tirant critique à l\'entrée du coursier.';
$ec_lang['rc_notes_3_term']='Écoulement à travers le manteau rocheux';
$ec_lang['rc_notes_3_def']='Une fraction du débit total s\'écoule à travers les pores de l\'enrochement (débit de manteau q<sub>m</sub>) ; le reste s\'écoule en surface (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). La profondeur d\'écoulement d est calculée par l\'équation de Manning appliquée au débit de surface q<sub>s</sub> avec la rugosité n du coursier. La porosité par défaut n<sub>p</sub> = 0,45 est typique pour la roche concassée anguleuse.';
$ec_lang['rc_notes_5_term']='Plage valide de taille de blocs';
$ec_lang['rc_notes_5_def']='Les équations ont été développées pour une plage D<sub>50</sub> de 15 mm à 278 mm. Les résultats hors de cette plage sont extrapolés et doivent être utilisés avec un jugement d\'ingénierie complémentaire.';
$ec_lang['rc_notes_6_term']='Cote du radier de sortie';
$ec_lang['rc_notes_6_def']='La cote du dessus de l\'enrochement dans le tronçon de sortie doit être égale ou inférieure à la cote du fond du canal aval. Si elle est plus haute, l\'enrochement de sortie sera instable.';
$ec_lang['rc_notes_7_term']='Mise en charge à l\'entrée';
$ec_lang['rc_notes_7_def']='Lorsque la profondeur d\'eau normale dans le canal d\'entrée est inférieur à la charge de déversoir (H<sub>p</sub>) nécessaire pour transiter q<sub>t</sub>, un écoulement limité ou une mise en charge se produit en amont de l\'entrée du coursier. Ceci est généralement acceptable — la mise en charge réduit la vitesse et prévient l\'érosion en amont. Pour vérifier : utiliser un calculateur d\'écoulement de déversoir pour trouver H<sub>p</sub> pour le q<sub>t</sub> et la largeur de crête donnés, puis comparer à la profondeur d\'eau normale du canal d\'entrée. Si H<sub>p</sub> dépasse la profondeur d\'eau normale, une mise en charge se produira.';
$ec_lang['rc_notes_4_term']='Référence';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., et Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. L\'USDA ARS publie également un <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">tableur Excel</a> basé sur la même méthode.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Filtre';
$ec_lang['rc_sketch_top_crest_curve'] = 'Courbe de crête';
$ec_lang['rc_sketch_outlet_apron']    = 'Radier de sortie';
$ec_lang['rc_sketch_radius']          = 'rayon';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Pression d\'Irrigation';
$ec_lang['ip_main_title']='Calculateur gratuit en ligne de pression d\'irrigation et d\'uniformité de distribution';
$ec_lang['ip_main_desc']='Pression de la branche de test et estimation de l\'uniformité';
$ec_lang['ip_h_supply']='Pression d\'alimentation';
$ec_lang['ip_elev_supply']='Cote d\'alimentation, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Débit de conception du goutteur, q<sub>design</sub>';
$ec_lang['ip_h_design']='Pression de conception du goutteur';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 pour les goutteurs non compensés standards ; proche de 0 pour les goutteurs autorégulés (compensés en pression)">Exposant de débit du goutteur, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Cheminement de test';
$ec_lang['ip_group_reach']='Tronçon';
$ec_lang['ip_group_upstream']='Amont';
$ec_lang['ip_group_downstream']='Aval';
$ec_lang['ip_group_loss']='Perte';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Coché : ce tronçon est un segment de la rampe testée, dont les goutteurs individuels prélèvent l\'eau. Non coché : ce tronçon est une conduite principale, qui ne fait que transmettre le débit vers des rampes ne faisant pas partie du cheminement testé.">Lat. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Rangées de rampe : goutteurs présents dans ce tronçon uniquement. Rangées de conduite principale : nombre total de goutteurs sur les rampes AUTRES que celle testée qui se raccordent à ce tronçon. Pour le tronçon de la conduite principale qui aboutit à la rampe testée, ceci inclut aussi toute rampe située plus loin le long de la conduite principale au-delà de ce point, ou partageant le même embranchement (par exemple une rampe du côté opposé) — leur débit se sépare aussi à partir de ce même tronçon.">Goutteurs <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Cote de l\'extrémité aval de ce tronçon. Optionnelle sur les rangées intérieures (par défaut plane / identique au nœud ci-dessus si laissée vide). Obligatoire sur la dernière rangée : cette valeur est la cote du dernier goutteur, qui détermine directement la pression d\'alimentation requise.">Cote av. <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='La cote du dernier goutteur (dernière rangée) a été laissée vide et définie par défaut à plane — saisissez-la pour un résultat précis';
$ec_lang['ip_press']='Press.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Perte totale du tronçon, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Pression faible ou négative — vérifiez les conditions sous-atmosphériques';
$ec_lang['ip_pressure_warn_short']='Faible';
$ec_lang['ip_pressure_high']='Pression élevée — nécessite une réduction de pression';
$ec_lang['ip_pressure_high_short']='Élevée';
$ec_lang['ip_max_head']='Pression adm. max. conduite';
$ec_lang['ip_max_head_tip']='Les tronçons dont la pression dépasse cette valeur sont signalés. Laisser vide pour ignorer le contrôle de pression élevée.';
$ec_lang['ip_h_far']='Pression du dernier goutteur';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Débit entrant uniquement dans le cheminement de test modélisé — pour l\'ensemble de la zone/du système, voir Q_zone dans Conception d\'Application ci-dessous.">Débit d\'alimentation du cheminement de test, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Débit du dernier goutteur, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Débit moyen des goutteurs (rampe testée), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="De combien une rampe typique fonctionne-t-elle à une pression plus haute (ou plus basse) que cette rampe testée, selon votre estimation. La rampe testée est délibérément le cas le plus défavorable présumé, donc sa propre moyenne sous-estime la moyenne réelle du champ — laissé à 0, le contrôle d\'uniformité et les valeurs de conception d\'application ci-dessous utilisent telle quelle la moyenne (probablement optimiste) de la rampe testée elle-même.">Est. Δpression, moy. vs. rampe testée <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral réévalué à la pression de chaque rangée de rampe, plus la différence de pression saisie ci-dessus — une tentative de correction du fait que la rampe testée est le cas le plus défavorable présumé, et non un cas représentatif. Alimente à la fois le contrôle d\'uniformité et la section de conception d\'application ci-dessous.">Est. débit moyen des goutteurs sur le terrain, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Débit calculé du dernier goutteur divisé par le débit moyen estimé des goutteurs sur le terrain — ceci est une approximation de l\'uniformité de distribution du quart inférieur standard (moyenne du quart inférieur ÷ moyenne de la population) ; il s\'agit ici d\'un petit échantillon modélisé et d\'une correction estimée par l\'utilisateur, et non d\'un échantillon statistique complet sur le terrain. Des valeurs égales ou supérieures à 1 sont possibles et valides : elles signifient seulement que la pression du dernier goutteur est égale ou supérieure à la moyenne estimée du terrain, donc qu\'un autre goutteur est le point de pression la plus basse. Cela peut être dû au fait que le dernier goutteur se trouve en terrain bas, ou que l\'estimation de Δpression est trop faible.">Contrôle d\'uniformité, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='La pression au goutteur testé est supérieure ou égale à la pression d\'alimentation. Il ne s\'agit probablement pas du goutteur le plus défavorable, ou les conduites pourraient être réduites.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Ceci diffère de notre approximation de la mesure d\'uniformité standard.">Débit du dernier goutteur ÷ débit de conception, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Pas de solution : la pression d\'alimentation requise dépasse la pression d\'alimentation saisie. Augmentez la pression d\'alimentation, réduisez la demande, ou utilisez une conduite plus grande.';
$ec_lang['ip_notes_1_def']='Estime la pression au dernier (le plus éloigné) goutteur, puis remonte la ligne d\'énergie vers l\'alimentation, tronçon par tronçon, en ajoutant en chemin les pertes par frottement et les pertes de charge singulières. L\'élévation et la charge de vitesse sont soustraites à chaque nœud pour obtenir la pression réelle à cet endroit. La pression estimée à l\'extrémité éloignée est ajustée (par bissection) jusqu\'à ce que la pression d\'alimentation requise calculée corresponde à la pression d\'alimentation saisie — le même problème en boucle fermée que résout le solveur d\'écoulement en conduite du calculateur Manning Pipe Flow, étendu ici à un réseau ramifié.';
$ec_lang['ip_notes_2_term']='Tronçons de Conduite Principale et de Rampe';
$ec_lang['ip_notes_2_def']='Chaque rangée représente un tronçon le long de l\'unique cheminement hydrauliquement le plus défavorable (le cheminement de test), de l\'alimentation jusqu\'au dernier goutteur. Un tronçon de conduite principale ne fait que transmettre le débit vers des rampes ne faisant pas partie du cheminement testé, donc son prélèvement est une simple multiplication (débit de conception × nombre total de goutteurs du tronçon) — sans sensibilité à la pression locale. La conduite principale étant un tronc commun, le tronçon de la conduite principale qui aboutit à la rampe testée doit inclure non seulement les rampes situées entre ses propres extrémités, mais aussi toute rampe plus en aval sur la conduite principale au-delà de ce point, ou partageant le même embranchement (par exemple une rampe du côté opposé) — leur débit traverse ce même tronçon avant de s\'en séparer, qu\'elles apparaissent ou non ailleurs dans ce tableau. Un tronçon de rampe est un segment de la rampe testée elle-même : le débit du goutteur est calculé à partir de la pression locale réelle via q = k·H<sup>x</sup>, et la perte par frottement est réduite par le facteur F(n) de Christiansen pour tenir compte de la diminution du débit à mesure que chaque goutteur du tronçon prélève de l\'eau.';
$ec_lang['ip_notes_3_term']='Limites';
$ec_lang['ip_notes_3_def']='Modélise une seule pression d\'alimentation fixe (pas de courbe de pompe), un seul cheminement de test (pas le champ entier), et une courbe de goutteur à 2 paramètres (réglez l\'exposant près de 0 pour approximer un goutteur autorégulé). Deux ratios d\'uniformité distincts sont rapportés, délibérément séparés : q<sub>last</sub>/q<sub>avg,field</sub> est une approximation de l\'uniformité de distribution du quart inférieur standard (moyenne du quart inférieur ÷ moyenne de la population) ; mais elle provient d\'un petit échantillon modélisé et d\'une correction estimée par l\'utilisateur, et non de l\'échantillon statistique complet sur le terrain habituel. De plus, la rampe testée est délibérément le cas le plus défavorable présumé, de sorte que sa moyenne brute, non corrigée, sous-estimerait la véritable moyenne du terrain et ferait paraître l\'uniformité meilleure qu\'elle ne l\'est ; la saisie de Δpression existe précisément pour corriger ce biais. Des valeurs d\'uniformité égales ou supérieures à 1 restent possibles : elles signifient seulement que la pression du dernier goutteur est égale ou supérieure à la moyenne estimée du terrain, donc qu\'un autre goutteur est le point de pression la plus basse. Cela peut être dû au fait que le dernier goutteur se trouve en terrain bas, ou que l\'estimation de Δpression est trop faible. q<sub>last</sub>/q<sub>design</sub> est un contrôle différent, indépendant de l\'uniformité, comparé au débit nominal du fabricant — utile pour détecter un système globalement sur- ou sous-pressurisé, mais c\'est un contrôle distinct à lire à côté du chiffre d\'uniformité, puisque le débit de conception/nominal est indépendant de la pression moyenne de fonctionnement réelle du système.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. Les normes ASAE/ASABE pour la conception de la micro-irrigation utilisent la même approche de perte de charge par frottement à sorties multiples.';
$ec_lang['ip_notes_5_term']='Conception d\'Application';
$ec_lang['ip_notes_5_def']='Le taux d\'application et le débit du système/de la zone utilisent le débit moyen estimé des goutteurs sur le terrain (q<sub>avg,field</sub> — la moyenne propre de la rampe testée, corrigée par l\'estimation de Δpression saisie), et non un taux deviné : PR = q<sub>avg,field</sub> / A<sub>e</sub>, alimenté par la valeur modélisée corrigée. L\'espacement et le nombre de rampes/goutteurs à l\'échelle du système sont des entrées séparées ici, car le cheminement de test ne modélise qu\'une seule branche dans le cas le plus défavorable, et non chaque rampe du champ.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Réseau de conduites ramifié';
$ec_lang['bpn_main_title']='Calculateur en ligne gratuit de pression pour réseau de conduites ramifié (sans boucles)';
$ec_lang['bpn_main_desc']='Débit et pression d\'un réseau de conduites ramifié (arborescent)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Charge statique d\'alimentation : la charge à la source à débit nul. Le niveau d\'eau d\'un réservoir ou d\'une bâche au-dessus de la cote d\'alimentation, ou la hauteur d\'arrêt (à débit nul) d\'une pompe. Ajoutez les points d\'alimentation 2 et 3 pour définir une courbe de pompe ou d\'alimentation variable ; l\'outil lit la charge au débit de dimensionnement.';
$ec_lang['bpn_elev_source']='Cote d\'alimentation';
$ec_lang['bpn_q_total']='Débit total';
$ec_lang['bpn_q_total_tip']='Débit total sortant de la source (somme de toutes les demandes du réseau).';
$ec_lang['bpn_p_min']='Pression la plus basse';
$ec_lang['bpn_p_min_tip']='La pression aval la plus basse dans tout le réseau ; le point de livraison critique.';
$ec_lang['bpn_method']='Méthode de frottement';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Tronçons de conduite';
$ec_lang['bpn_id_tip']='Nom de ce tronçon de conduite. Les autres tronçons s\'y réfèrent dans la colonne Amont.';
$ec_lang['bpn_upstream']='ID amont';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID du tronçon qui alimente celui-ci. Laisser vide pour suivre le tronçon situé juste au-dessus (une simple conduite en série). Saisir un ID ici pour se brancher sur un autre tronçon.';
$ec_lang['bpn_roughness_tip']='Rugosité de la conduite pour la méthode de frottement choisie : n de Manning, C de Hazen-Williams, ou hauteur de rugosité e de Darcy-Weisbach (une longueur). Conduite plastique lisse typique : n environ 0,009, C environ 150, e environ 0,0015 mm.';
$ec_lang['bpn_demand']='Demande';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Débit fixe livré à l\'extrémité aval de ce tronçon.';
$ec_lang['bpn_demand_mult']='Multiplicateur de demande';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Multiplie simultanément toutes les demandes des tronçons, pour un calcul en heure de pointe ou de croissance future. Utiliser 1 pour les demandes telles que saisies.';
$ec_lang['bpn_elev_down']='Cote av.';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Débit du tronçon';
$ec_lang['bpn_q_line_tip']='Débit total transporté par ce tronçon : sa propre demande plus toutes les demandes aval qu\'il alimente.';
$ec_lang['bpn_p_down']='Press. av.';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Charge de pression relative au nœud aval de ce tronçon. Une valeur négative (signalée) indique une pression subatmosphérique ; vérifier la conception.';
$ec_lang['bpn_sketch_heading']='Schéma du réseau';
$ec_lang['bpn_source_label']='Source';
$ec_lang['bpn_line_problem']='Ce tronçon n\'est pas connecté à la source : il pointe vers un ID amont inconnu, se réfère à lui-même, reprend un ID déjà utilisé par un autre tronçon, ou forme une boucle. Les tronçons non connectés ne sont pas résolus.';
$ec_lang['bpn_bad_id_short']='ID incorrect';
$ec_lang['bpn_not_connected_short']='Non connecté';
$ec_lang['bpn_dup_id_short']='ID en double';
$ec_lang['bpn_pressure_warn']='Pression basse/négative ; vérifier les conditions subatmosphériques';
$ec_lang['bpn_pressure_warn_short']='Basse';
$ec_lang['bpn_notes_1_term']='Série par défaut, ramification par exception';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Si l\'ID amont est laissé vide, le tronçon suit celui qui se trouve au-dessus de lui, comme une conduite en série. Saisissez l\'ID d\'un tronçon amont pour s\'y brancher. Le défaut est une conduite en série ; une arborescence n\'est formée que là où un branchement est saisi.';
$ec_lang['bpn_notes_2_term']='Réseaux ramifiés uniquement, sans boucles';
$ec_lang['bpn_notes_2_def']='Chaque tronçon a exactement un tronçon amont (une arborescence). Cet outil ne résout pas les réseaux maillés (bouclés), qui exigent des méthodes itératives (EPANET ou similaire). Comme le réseau ne comporte aucune boucle, la solution est directe et exacte.';
$ec_lang['bpn_notes_3_term']='Pas de régulation active de pression';
$ec_lang['bpn_notes_3_def']='Vous pouvez ajouter une vanne à perte de charge singulière fixe (une valeur k), mais pas de vannes réductrices ou stabilisatrices de pression (PRV/PSV). Leur état ouvert/fermé dépend du débit et de la pression, ce qui imposerait des itérations.';
$ec_lang['bpn_supply2_q']='Débit d\'alimentation 2';
$ec_lang['bpn_supply2_h']='Charge d\'alimentation 2';
$ec_lang['bpn_supply3_q']='Débit d\'alimentation 3';
$ec_lang['bpn_supply3_h']='Charge d\'alimentation 3';
$ec_lang['bpn_supply_pt_tip']='Points optionnels 2 et 3 de la courbe d\'alimentation. Saisissez un débit et une charge pour chacun afin de modéliser une pompe, ou toute source dont la charge diminue à mesure qu\'elle délivre davantage ; l\'outil lit la charge au débit de dimensionnement. Le point 1 ci-dessus est la charge statique à débit nul. Laissez 2 et 3 vides pour une charge de réservoir constante.';
$ec_lang['bpn_h_supply']='Charge d\'alimentation';
$ec_lang['bpn_h_supply_tip']='Charge à la source au débit de dimensionnement, lue sur la courbe d\'alimentation. Égale la charge à la source saisie lorsque la courbe est plate (un réservoir).';
$ec_lang['bpn_supply1_h']='Charge statique d\'alimentation';
$ec_lang['lpn_main_menu']='Réseau d\'eau potable';
$ec_lang['lpn_main_title']='Modélisation gratuite en ligne de réseau de distribution d\'eau avec le solveur EPANET';
$ec_lang['lpn_main_desc']='Analyse de réseau de distribution d\'eau : dessinez un réseau maillé ou importez des fichiers EPANET';
$ec_lang['lpn_title_units']='Unités {units}';
$ec_lang['lpn_tool_select']='Sélectionner';
$ec_lang['lpn_tool_add_junction']='Jonction';
$ec_lang['lpn_tool_add_reservoir']='Réservoir';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Bâche';
$ec_lang['lpn_tool_add_pipe']='Conduite';
$ec_lang['lpn_tool_add_pump']='Pompe';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Vanne';
$ec_lang['lpn_tool_add_text']='Texte';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Chaîne jonction-conduite';
$ec_lang['lpn_tool_vertices']='Sommets';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Client';
$ec_lang['lpn_tool_add_meter_tip']='Indiquez le point du client, puis son raccordement : une liaison ou un nœud. La demande donnée au client est ajoutée au nœud situé à l\'extrémité la plus proche de cette liaison.';
$ec_lang['lpn_mode_add_meter']='Client : indiquez où se trouve le client, puis sélectionnez la conduite ou le nœud qui le dessert. Ou utilisez Échap pour annuler.';
$ec_lang['lpn_pane_tab_customers']='Clients';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Figures';
$ec_lang['lpn_pane_shape_closed']='Fermée';
$ec_lang['lpn_pane_shape_points']='Points';
$ec_lang['lpn_customer_heading']='Client {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Demande par branchement';
$ec_lang['lpn_field_meter_count']='Nombre de branchements';
$ec_lang['lpn_field_meter_total']='Demande totale';
$ec_lang['lpn_field_meter_total_tip']='Total ajouté à la jonction nommée ci-dessous.';
$ec_lang['lpn_field_meter_pipe']='Élément connecté';
$ec_lang['lpn_field_meter_pipe_suggest']='L\'élément le plus proche est {id}. Saisissez ici son ID pour y raccorder ce client.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Connecté à';
$ec_lang['lpn_field_meter_node_tip']='La jonction à laquelle ce client est connecté. Faites glisser le point de raccordement sur une conduite pour le desservir plutôt depuis une station le long de cette conduite.';
$ec_lang['lpn_meter_pipe_unknown']='Rien dans ce projet ne s\'appelle {id}, le client a donc été laissé où il était.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Aucune courbe de modulation de ce projet ne s\'appelle {id}, le client a donc été laissé tel qu\'il était.';
$ec_lang['lpn_meter_placed']='Client {id} ajouté. Sa description et sa demande se saisissent dans le tableau Clients, ou appuyez dessus en mode Sélectionner pour ouvrir sa boîte de propriétés.';
$ec_lang['lpn_field_meter_pipe_tip']='L\'élément auquel le branchement de ce client se raccorde. Saisissez ici, ou dans le tableau Clients, l\'ID d\'un autre élément pour le modifier, ou faites glisser le point de raccordement vers un autre élément.';
$ec_lang['lpn_field_meter_station']='Station le long de la conduite (%)';
$ec_lang['lpn_field_meter_station_tip']='À quelle distance le long de la conduite le branchement se raccorde, en pourcentage de la conduite entre son premier nœud et son second. 0 est à une extrémité et 100 à l\'autre. Le cercle sur la conduite fait la même chose avec le pointeur.';
$ec_lang['lpn_field_meter_offset']='Décalage par rapport à la conduite';
$ec_lang['lpn_field_meter_offset_tip']='Positif est à droite de la conduite en regardant depuis son premier nœud vers son second. Saisir une valeur ici peut déplacer le client de l\'autre côté de la conduite principale, et cela met toujours la ligne de branchement à angle droit avec la conduite principale.';
$ec_lang['lpn_field_meter_lumped']='Ajoutée au nœud';
$ec_lang['lpn_field_meter_lumped_tip']='Nœud le plus proche ; les demandes de ce client y sont ajoutées.';
$ec_lang['lpn_node_customers']='Demandes des clients';
$ec_lang['lpn_node_customers_tip']='Liste des clients ajoutés à ce nœud (parce que c\'était le plus proche). Les demandes des clients s\'ajoutent aux autres demandes indiquées ici. Un client se modifie à l\'endroit où il se trouve sur la carte ou dans le tableau Clients.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} provenant des clients ({n})';
$ec_lang['lpn_customer_detached']='⚠ Ce client n\'est connecté à aucune conduite, sa demande n\'est donc pas dans les résultats. Supprimez-le, ou dessinez une conduite et déplacez le client dessus.';
$ec_lang['lpn_customer_fixed_head']='⚠ L\'extrémité proche de cette conduite se trouve à une surface d\'eau fixe, cette demande n\'affecte donc pas la simulation.';
$ec_lang['lpn_customer_node_inactive']='Ce client est affecté à une jonction inactive dans ce scénario ; sa demande ne fait donc pas partie de la résolution.';
$ec_lang['lpn_customer_detached_count']='Clients non connectés à une conduite ({n}). Leur demande n\'est pas prise en compte.';
$ec_lang['lpn_meter_pick_pipe']='Sélectionnez maintenant la conduite ou le nœud qui dessert ce client. Le client reste là où vous l\'avez placé. Appuyez sur Échap pour annuler.';
$ec_lang['lpn_inp_export_flat_customers']='Un fichier EPANET ne contient pas de clients. La demande des clients de ce projet ({n}) est inscrite comme une ligne de demande sur la jonction à laquelle chaque client est affecté, nommée avec l\'étiquette du client. Le fichier n\'enregistre pas le client lui-même : son emplacement, la conduite qui le dessert, l\'endroit de cette conduite où le branchement se raccorde, ni le nombre de branchements qu\'il représente. Ces informations restent dans le projet ; enregistrez le fichier de projet pour les conserver.';

$ec_lang['lpn_area_hint_window_start']='Indiquez un coin de la fenêtre.';
$ec_lang['lpn_area_hint_window_go']='Indiquez le coin opposé pour terminer.';
$ec_lang['lpn_area_hint_lasso_start']='Indiquez un point pour commencer le contour.';
$ec_lang['lpn_area_hint_lasso_go']='Déplacez le pointeur pour dessiner le contour. Indiquez le dernier point pour terminer.';
$ec_lang['lpn_area_hint_polygon_start']='Indiquez le premier coin de la zone polygonale. Double-cliquez pour terminer.';
$ec_lang['lpn_area_hint_polygon_go']='Indiquez chaque coin. Double-cliquez sur le dernier pour terminer.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Maintenez Maj enfoncée pendant la sélection pour continuer avec la sélection existante, en ajoutant ou en retirant (bascule) ce que vous sélectionnez.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Appuyez sur la carte et faites glisser autour de ce que vous voulez, puis relâchez.';
$ec_lang['lpn_area_hint_touch_go']='Faites glisser autour de ce que vous voulez, puis relâchez pour terminer.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Afficher ceci';
$ec_lang['lpn_multi_title']='{n} sélectionnés';
$ec_lang['lpn_multi_varies']='Variable';
$ec_lang['lpn_multi_applied']='{prop} défini sur {n}.';
$ec_lang['lpn_multi_no_fields']='Ces éléments n\'ont rien qui puisse être défini ensemble ici.';
$ec_lang['lpn_pane_pasted']='Cellules collées ({n}). Cellules non modifiées ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Sélectionnez cette zone et collez des lignes d\'un tableur pour les ajouter.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ID que ce collage modifie ({n}). Cliquez sur Coller pour renommer ces lignes. Cliquez sur Annuler pour ne rien modifier.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Rien n\'a été collé. {reasons}';
$ec_lang['lpn_pane_paste_more']='Lignes posant problème non affichées ici : {n}.';
$ec_lang['lpn_pane_paste_no_id']='Ligne {row} : une nouvelle ligne a besoin d\'un identifiant.';
$ec_lang['lpn_pane_paste_bad_id']='Ligne {row} : l\'identifiant {id} contient une espace ou un guillemet.';
$ec_lang['lpn_pane_paste_id_taken']='Ligne {row} : l\'identifiant {id} est déjà utilisé.';
$ec_lang['lpn_pane_paste_id_twice']='Ligne {row} : l\'identifiant {id} est utilisé deux fois dans ce collage.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Ligne {row} : un nouveau nœud a besoin à la fois de {first} et de {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Ligne {row} : une nouvelle liaison a besoin d\'un nœud De et d\'un nœud À.';
$ec_lang['lpn_pane_paste_no_node']='Ligne {row} : le nœud {id} n\'existe pas encore. Collez d\'abord vos nœuds, puis vos liaisons.';
$ec_lang['lpn_pane_paste_same_ends']='Ligne {row} : De et À désignent le même nœud.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Ligne {row} : {text} n\'est pas une valeur valide pour {col}.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Ligne {row} : un nouveau texte a besoin à la fois de {first} et de {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Ligne {row} : {id} n\'est encore ni un nœud ni une conduite de ce réseau. Collez-le d\'abord, puis ce texte.';
$ec_lang['lpn_pane_paste_customer_no_position']='Ligne {row} : un nouveau client a besoin à la fois de {first} et de {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Ligne {row} : une nouvelle figure a besoin de ses points.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Ligne {row} : {text} n\'est pas une liste de points. Écrivez chaque point sous la forme {pair}, avec un point (.) comme séparateur décimal, et séparez les points par |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Ligne {row} : une figure fermée a besoin d\'au moins trois points.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Ligne {row} : un nouveau client a besoin d\'une conduite ou d\'un nœud connecté.';
$ec_lang['lpn_pane_paste_no_pipe']='Ligne {row} : la conduite {id} n\'existe pas encore. Collez d\'abord vos conduites, puis vos clients.';
$ec_lang['lpn_pane_paste_no_customer_node']='Ligne {row} : le nœud {id} n\'existe pas encore. Collez d\'abord vos jonctions, puis vos clients.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Ligne {row} : le nœud {id} n\'a aucune conduite à laquelle un client puisse se rattacher.';
$ec_lang['lpn_pane_filled']='Cellules remplies vers le bas ({n}). Cellules non modifiées ({skipped}).';
$ec_lang['lpn_pane_filldown']='Remplir vers le bas';
$ec_lang['lpn_pane_delete_element']='Supprimer l\'élément';
$ec_lang['lpn_pane_delete_elements']='Supprimer les éléments';
$ec_lang['lpn_pane_fill_none']='Rien dans cette sélection ne peut être rempli vers le bas.';
$ec_lang['lpn_pane_ctrlenter_filled']='Cellules remplies ({n}). Cellules non modifiées ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Masquer cette colonne';
$ec_lang['lpn_pane_hide_cols']='Masquer ces colonnes';
$ec_lang['lpn_pane_show_all_cols']='Afficher toutes les colonnes';
$ec_lang['lpn_pane_sort_asc']='Trier par ordre croissant';
$ec_lang['lpn_pane_sort_desc']='Trier par ordre décroissant';
$ec_lang['lpn_pane_manage_cols']='Gérer les colonnes…';
$ec_lang['lpn_pane_manage_cols_title']='Gérer les colonnes';
$ec_lang['lpn_pane_manage_cols_show']='Afficher';
$ec_lang['lpn_pane_manage_cols_up']='Déplacer vers le haut';
$ec_lang['lpn_pane_manage_cols_down']='Déplacer vers le bas';
$ec_lang['lpn_pane_manage_cols_top']='Déplacer au début';
$ec_lang['lpn_pane_manage_cols_bottom']='Déplacer à la fin';
$ec_lang['lpn_pane_manage_cols_width']='Largeur (em)';
$ec_lang['lpn_pane_width_tip']='Les largeurs de colonne sont enregistrées dans ce navigateur, et non dans le projet. Double-cliquez sur un séparateur de colonne pour rétablir la largeur par défaut.';
$ec_lang['lpn_pane_colmenu_tip']='Masquer ou gérer les colonnes';
$ec_lang['lpn_tool_area_window']='Sélectionner une fenêtre';
$ec_lang['lpn_tool_area_lasso']='Sélectionner un lasso';
$ec_lang['lpn_tool_area_polygon']='Sélectionner un polygone';
$ec_lang['lpn_tool_delete']='Supprimer';
$ec_lang['lpn_tool_zoom_extent']='Zoom sur l\'étendue';
$ec_lang['lpn_tool_zoom_selection']='Zoom sur la sélection';
$ec_lang['lpn_tool_zoom_window']='Fenêtre de zoom';
$ec_lang['lpn_zoom_in']='Zoom avant';
$ec_lang['lpn_zoom_out']='Zoom arrière';
$ec_lang['lpn_field_text_bold']='Texte en gras';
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
$ec_lang['lpn_field_text_anchor']='Associé à';
$ec_lang['lpn_field_text_align']='Alignement horizontal';
$ec_lang['lpn_field_text_align_left']='Gauche';
$ec_lang['lpn_field_text_align_center']='Centre';
$ec_lang['lpn_field_text_align_right']='Droite';
$ec_lang['lpn_field_text_valign']='Alignement vertical';
$ec_lang['lpn_field_text_valign_top']='Haut';
$ec_lang['lpn_field_text_valign_middle']='Milieu';
$ec_lang['lpn_field_text_valign_bottom']='Bas';
$ec_lang['lpn_field_text_rotation']='Angle (degrés)';
$ec_lang['lpn_field_text_match_pipe']='Aligner sur l\'angle de la liaison la plus proche';
$ec_lang['lpn_field_text_flip']='Tourner de 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Rattaché à';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Ce texte a été placé assez près d\'un élément pour le suivre : il se déplace donc avec cet élément et possède une ligne de repère. Un texte sur une ligne de repère tire son alignement horizontal et vertical du côté où il se trouve, c\'est pourquoi ces deux lignes ne sont pas proposées tant qu\'il est rattaché.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Coefficient d\'émetteur';
$ec_lang['lpn_field_emitter_tip']='Un débit sortant supplémentaire qui dépend de la pression, pour un arroseur, une sortie ouverte ou une fuite modélisée. Le débit qu\'il libère est ce coefficient multiplié par la pression élevée à l\'exposant d\'émetteur, défini une seule fois pour tout le réseau dans Réglages, Calcul, Hydraulique. Laissez ce champ vide sur une jonction ordinaire.';
$ec_lang['lpn_field_elev']='Cote';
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
$ec_lang['lpn_field_head']='Charge';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Niveau de la surface libre dans le réservoir, exprimé comme une hauteur, pas comme une pression. Laissez ce champ vide pour placer la surface libre à la cote du réservoir.';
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
$ec_lang['lpn_field_tank_base_elev']='Cote du fond';
$ec_lang['lpn_field_tank_base_elev_tip']='Cote du fond de la bâche, à partir de laquelle la profondeur d\'eau et le volume sont mesurés. Laissée vide, la cote du fond est la cote du terrain.';
$ec_lang['lpn_tank_ground_elev_tip']='Cote du terrain au droit de la bâche. La pression dans la bâche est mesurée à partir de ce niveau, comme à une jonction.';
$ec_lang['lpn_field_tank_level']='Profondeur initiale';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Profondeur d\'eau présente dans la bâche, mesurée à partir du fond de la bâche. La surface de l\'eau est la cote du fond de la bâche plus cette hauteur.';
$ec_lang['lpn_field_tank_minlevel']='Profondeur d\'eau minimale';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Profondeur d\'eau à laquelle la bâche est considérée comme vide, mesurée à partir du fond de la bâche.';
$ec_lang['lpn_field_tank_maxlevel']='Profondeur d\'eau maximale';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Profondeur d\'eau à laquelle la bâche est pleine, mesurée à partir du fond de la bâche.';
$ec_lang['lpn_field_tank_diameter']='Diamètre de la bâche';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Largeur de la bâche d\'un côté à l\'autre. Elle est exprimée dans les mêmes unités que la cote, pas dans les unités de diamètre des conduites. Elle détermine le volume d\'eau que contient une hauteur donnée.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Cote de la surface de l\'eau dans la bâche : la cote du fond plus la profondeur d\'eau.';
$ec_lang['lpn_close']='Fermer';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Ancrer à gauche de la carte';
$ec_lang['lpn_dock_right']='Ancrer à droite de la carte';
$ec_lang['lpn_dock_float']='Flottant';
$ec_lang['lpn_dock_autohide']='Masquage automatique';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Propriétés';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Rien n\'est sélectionné. Sélectionnez un élément sur la carte pour voir ses propriétés.';
$ec_lang['lpn_empty_hint']='Utilisez Fichier, Nouveau projet pour ouvrir un exemple. Ou commencez par ajouter un réservoir, une jonction et une conduite depuis la barre d\'outils.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Votre réseau est intact.';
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
$ec_lang['lpn_examples_welcome']='Bienvenue dans la modélisation de réseaux d\'eau potable';
$ec_lang['lpn_examples_heading']='Ouvrir une copie d\'un exemple';
$ec_lang['lpn_examples_sub']='Chaque exemple s\'ouvre comme une copie. Modifiez-la et enregistrez-la, ou ouvrez une nouvelle copie pour recommencer.';
$ec_lang['lpn_examples_open']='Ouvrir';
$ec_lang['lpn_examples_menu']='Ouvrir un exemple…';
$ec_lang['lpn_examples_blank']='Ou commencer ici';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Nœuds : {nodes}, liaisons : {links}';
$ec_lang['lpn_examples_failed']='Les exemples n\'ont pas pu être chargés. Utilisez Fichier, Nouveau projet pour commencer un dessin.';
$ec_lang['lpn_examples_loading']='Chargement des exemples…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Corriger un problème';
$ec_lang['lpn_help_notes']='Notes sur cette page';
$ec_lang['lpn_guide_about_heading']='À propos de ce calculateur';
$ec_lang['lpn_guide_group_from']='Depuis {menu}';
$ec_lang['lpn_guide_menu_named']='Menu {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Tableaux et raccourcis clavier';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Manuel d\'utilisation';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Sommaire';
$ec_lang['lpn_guide_rail_hide']='Masquer le sommaire';
$ec_lang['lpn_guide_rail_show']='Afficher le sommaire';
$ec_lang['lpn_guide_search']='Rechercher dans le manuel';
$ec_lang['lpn_guide_boxes_heading']='Boîtes';
$ec_lang['lpn_guide_boxes_intro']='Chaque boîte peut être déplacée, redimensionnée, ancrée à gauche ou à droite de la carte, ou fermée. Le ? dans la barre de titre d\'une boîte ouvre son aide.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Lorsque le pointeur la quitte, une boîte qui n\'a pas le focus se masque après un court délai. Une boîte qui a le focus se masque lorsque vous cliquez en dehors d\'elle, appuyez sur Échap, ou quittez la boîte avec Tab alors que le pointeur est ailleurs.';
$ec_lang['lpn_guide_box_help']='Aide sur cette boîte';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Boîte {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Un nom estompé est un bouton actuellement masqué dans la barre d\'outils.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Affiche les propriétés de l\'élément sélectionné, ou de plusieurs éléments sélectionnés. La boîte s\'ouvre à côté de la sélection, ou là où elle a été déplacée en dernier. Une valeur modifiée change aussitôt le réseau, et l\'étiquette de l\'élément sur la carte ainsi que le volet Tableaux sont mis à jour. Les résultats calculés sont affichés en lignes en lecture seule et ne peuvent pas être modifiés.';
$ec_lang['lpn_guide_text_find_popup']='Trouve les éléments qui répondent à une condition, par exemple toutes les conduites de moins de 8 po ou toutes les jonctions sous 40 psi, et peut modifier une propriété sur tous ces éléments en une seule opération. Servez-vous-en pour vérifier un modèle avant sa résolution (une cote manquante, un diamètre saisi dans la mauvaise unité), pour lister les points problématiques après la résolution (basse pression, vitesse élevée) et pour apporter une même correction à de nombreux éléments.\n\nLes listes Quoi rechercher, Propriété, Critère et Valeur construisent une condition et l\'écrivent comme une ligne de texte dans la case Requête. La ligne peut aussi être modifiée directement, et les listes la suivent. Une requête que les listes ne peuvent pas exprimer, comme deux conditions reliées par OR, masque les listes jusqu\'à ce que vous cliquiez sur le bouton Utiliser les commandes à la place. Pour lancer la recherche, appuyez sur Entrée dans la case Requête ou cliquez sur le bouton Rechercher.';
$ec_lang['lpn_guide_text_settings_box']='Contient les paramètres du projet ouvert et de ce navigateur, rangés par sections. Choisissez Eau, Paramètres pour l\'ouvrir. Deux boutons, Rétablir les valeurs par défaut et Repartir de zéro, les réinitialisent. La boîte est interrogeable : saisissez un ou plusieurs mots dans Rechercher des paramètres pour ne lister que les paramètres qui les mentionnent tous. La position et la taille de cette boîte sont conservées dans ce navigateur seulement.';
$ec_lang['lpn_guide_text_library_box']='Contient les courbes de modulation, les courbes, les types de conduite, les listes de raccords, les contrôles et les règles du projet, une section pour chacun. Choisissez Eau, Bibliothèques pour l\'ouvrir. Un élément renvoie à une courbe de modulation, à une courbe, à un type de conduite ou à une liste de raccords par l\'ID de cet objet, et cet objet se crée, se modifie et se supprime ici. Tout est enregistré avec le projet, et Annuler défait une modification faite ici. La position et la taille de la boîte sont conservées dans ce navigateur seulement.';
$ec_lang['lpn_guide_text_energy_box']='Indique la consommation d\'énergie, la puissance de pointe et le coût de chaque pompe pour la dernière simulation en période étendue, d\'après le rendement de chaque pompe et le prix de l\'énergie défini sous Paramètres, Énergie. Elle exige une Durée totale de simulation dans les Paramètres et un réseau résolu. Elle ne modifie pas le réseau.';
$ec_lang['lpn_guide_text_contour_box']='Règle le tracé des courbes de niveau dessiné sur la carte à partir de la propriété de nœud choisie dans Colorer les nœuds selon, avec le schéma de couleurs choisi sous Paramètres, Visualisation, Couleurs des nœuds : le remplissage et son opacité, la distance à laquelle la couleur s\'étend de part et d\'autre de chaque conduite, ainsi que l\'intervalle et les étiquettes des courbes de niveau. Avec Aucune couleur choisi, il n\'y a aucune propriété à tracer et rien n\'est dessiné. Afficher le tracé dessine ou masque le tracé et ne modifie aucun autre réglage ; les couleurs des nœuds restent telles quelles. Elle ne modifie que l\'affichage, pas le réseau.';
$ec_lang['lpn_guide_text_scncmp_box']='Résout chaque scénario coché dans le Gestionnaire de scénarios, tous sauf si des cases ont été décochées, à partir d\'une copie du dessin, et présente pour chacun le nombre de valeurs personnalisées, le multiplicateur de demande, la durée totale de simulation, le pas de temps hydraulique, la pression la plus basse et la vitesse la plus élevée. Choisissez Eau, Rapports, Comparaison des scénarios pour l\'ouvrir. La comparaison démarre à l\'ouverture et redémarre après chaque modification tant que la boîte reste ouverte.\n\nElle ne modifie pas le projet, et le scénario ouvert reste tel qu\'il était.';
$ec_lang['lpn_guide_text_rptbox']='Affiche le rapport texte écrit par le moteur EPANET pour la dernière simulation en période étendue, avec ses avertissements et le résumé du réseau. Chaque simulation en période étendue le remplace ; une résolution à un instant donné ne le remplace pas, et une modification laisse en place le rapport précédent.';
$ec_lang['lpn_guide_text_status_box']='Liste, dans l\'ordre chronologique, chaque changement survenu pendant la dernière simulation en période étendue : l\'ouverture ou la fermeture d\'une pompe, d\'une vanne ou d\'une conduite, une bâche qui commence à se remplir ou à se vider ou qui devient pleine ou vide, et tout pas de temps qui n\'a pas pleinement convergé. Seuls les changements sont listés, non chaque pas de temps.';
$ec_lang['lpn_guide_text_full_box']='Liste chaque nœud et chaque liaison à chaque pas de temps de rapport, dans les unités affichées dans le volet Tableaux. Sans simulation en période étendue, elle présente la solution actuelle à un seul instant. Le téléchargement, la copie ou l\'impression contient tous les pas de temps, et le tableau en affiche un à la fois.';
$ec_lang['lpn_guide_text_calib_box']='Compare un fichier de mesures de terrain aux résultats calculés aux mêmes endroits et aux mêmes instants, un fichier pour chaque paramètre. Le fichier n\'est conservé que pour la session en cours et n\'est pas enregistré avec le projet.';
$ec_lang['lpn_guide_text_hotkeys_popup']='Le manuel d\'utilisation. Ses sections sont Utiliser le manuel d\'utilisation, Barre d\'outils, Menus, Carte, Capture d\'écran, Tableaux, Boîtes, À propos de ce calculateur et Remarques sur cette page. Barre d\'outils et Menus listent chaque bouton de la barre d\'outils et chaque ligne de menu avec son raccourci clavier, Boîtes a une entrée pour chaque boîte, et les autres sections décrivent ce que fait la page. Choisir une ligne indique où se trouve cette commande ; cela ne l\'exécute jamais. Appuyez sur Ctrl+K pour rechercher, ou sur / lorsque le manuel a le focus. Ctrl+K ne lance pas de recherche tant qu\'une question est ouverte.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Le langage de requête';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>Une condition. Quoi rechercher est Tout, Jonction, Réservoir, Bâche, Conduite, Pompe, Vanne, Texte, Client ou Source. La propriété est toute entrée de la liste <strong>Propriété</strong> pour ce choix de Quoi rechercher.</td></tr><tr><td>Critère</td><td>Les entrées de la liste Critère sont égal à, supérieur à, inférieur à, contient, n plus élevés, n plus faibles et vide. Contient ne s\'applique qu\'au texte. Dans n plus élevés et n plus faibles, n est un nombre, comme dans 5 plus élevés. Si la case <strong>Valeur</strong> est vide ou si n est la lettre n elle-même, comme dans <code>Pipe.Velocity n highest</code>, 10 éléments sont listés. Vide trouve les éléments qui n\'ont aucune valeur pour la propriété. Connectivité a quatre critères et ne prend aucune valeur.</td></tr><tr><td>Valeurs</td><td>Un nombre est saisi sans son unité, dans l\'unité affichée dans les <strong>Propriétés</strong> et dans le volet <strong>Tableaux</strong> : 40, non 40 psi. Le texte, y compris un ID, est placé entre apostrophes ou entre guillemets : <code>\'60\'</code>.</td></tr><tr><td>ET, OU et parenthèses</td><td>ET est évalué avant OU, et les parenthèses regroupent les conditions. NON n\'est pas disponible.</td></tr><tr><td>Orthographe</td><td>Les mots ne sont pas sensibles à la casse. Les mots anglais sont acceptés dans toutes les langues, de sorte qu\'une requête copiée depuis ce manuel s\'exécute sur une page dans n\'importe quelle langue.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Exemples sur Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Ouvrez l\'exemple Net3 pour les suivre. La pression est en psi et la vitesse en ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>La jonction 60 et la conduite 60. Une jonction et une conduite peuvent avoir le même ID, de sorte qu\'une recherche d\'ID sous Tout peut renvoyer plus d\'un élément.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Les jonctions 10, 40, 50, 20 et 153, de la pression la plus basse à la plus haute. La jonction 10 est à -0,6 psi, une pression négative qui exige un examen.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Les conduites 60, 125, 329, 123 et 149, de la vitesse la plus élevée à la plus basse. La conduite 60 transporte 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Les jonctions 10, 20, 40 et 50, et les conduites 60, 125 et 329 : les basses pressions et les vitesses élevées dans une même liste.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Les jonctions 10, 20, 40 et 50, les basses pressions en terrain élevé. Les deux conditions doivent s\'appliquer au même type d\'élément : <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> ne correspond à rien, car aucun élément n\'est à la fois une jonction et une conduite.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>La conduite 330, la seule conduite fermée dans le fichier Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Aucune, telle que le fichier est distribué. Avec la conduite 247 fermée (voir Remplacer et Annuler), les jonctions 215, 217, 219 et 225 : les jonctions qu\'une rupture de la conduite 247 laisserait sans alimentation. Répéter cette opération pour chaque conduite constitue une analyse de criticité.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Résultats, sélection et tableaux';
$ec_lang['lpn_guide_find_results_def']='<p>Les éléments trouvés sont listés sous le bouton <strong>Rechercher</strong>. Supérieur à et n plus élevés listent la valeur la plus haute en premier, inférieur à et n plus faibles la valeur la plus basse en premier, et les autres conditions listent selon la valeur trouvée, puis selon l\'ID. Une requête avec ET ou OU liste les nœuds, puis les liaisons, chacun selon l\'ID. Une correspondance unique est affichée aussitôt sur la carte. Sélectionnez une ligne pour centrer la carte sur cet élément. Si rien n\'est sélectionné, l\'élément est aussi sélectionné ; si quelque chose l\'est, l\'élément est mis en évidence et la sélection n\'est pas modifiée. Maj+clic ou Ctrl+clic sur une ligne l\'ajoute à la sélection ou l\'en retire. <strong>Rechercher</strong> ne sélectionne pas toutes les correspondances de lui-même.</p><p>Le bouton <strong>Filtrer dans le tableau actuel</strong> applique la même requête au volet <strong>Tableaux</strong>. Chaque tableau auquel la requête s\'applique n\'affiche que les lignes correspondantes, avec la requête et le nombre de lignes au-dessus. Pour sélectionner toutes les correspondances sur la carte, sélectionnez ces lignes et choisissez <strong>Sélectionner sur la carte</strong> dans le menu du clic droit. Un filtre de tableau n\'est pas enregistré avec le projet et prend fin lorsque la page est rechargée. Une ligne modifiée de sorte qu\'elle ne corresponde plus reste dans le tableau, estompée et marquée d\'un signe d\'avertissement, jusqu\'à ce que vous cliquiez de nouveau sur le bouton <strong>Filtrer dans le tableau actuel</strong>.</p>';
$ec_lang['lpn_guide_find_replace_term']='Remplacer et Annuler';
$ec_lang['lpn_guide_find_replace_def']='<p>La partie <strong>Modifier ce qui a été trouvé</strong> de la boîte écrit une propriété sur chaque élément trouvé par la requête. Choisissez la propriété dans la liste <strong>Propriété à modifier</strong>, saisissez la nouvelle valeur dans la case <strong>Nouvelle valeur</strong> dans l\'unité affichée, et cliquez sur le bouton <strong>Remplacer</strong>. La boîte indique alors combien d\'éléments seraient modifiés, sans compter ceux qui ont déjà la nouvelle valeur. Cliquez sur le bouton <strong>Les modifier</strong> pour appliquer la modification, ou sur <strong>Annuler</strong>. Un seul <strong>Annuler</strong> inverse l\'ensemble du remplacement.</p><p>Exemple sur Net1 : <code>Pipe.Diameter below 10</code> trouve les conduites 31, 122, 113 et 121. Choisissez <strong>Diamètre</strong>, saisissez 10 et cliquez sur <strong>Remplacer</strong> ; la boîte affiche « Modifier 4 éléments ? ». Cliquez sur <strong>Les modifier</strong> pour porter les quatre conduites à 10 po. Un seul <strong>Annuler</strong> les ramène à 6 et 8 po.</p><p>Exemple sur Net3 : <code>Pipe.ID equal to \'247\'</code> trouve la conduite 247. Choisissez <strong>Fermée</strong> dans la liste <strong>Propriété à modifier</strong>, choisissez de nouveau <strong>Fermée</strong> dans la liste <strong>Nouvelle valeur</strong>, puis cliquez sur <strong>Remplacer</strong>, puis sur <strong>Les modifier</strong>, pour fermer la conduite dans l\'exemple de connectivité ci-dessus. <strong>Annuler</strong> la rouvre.</p><p><strong>Remplacer</strong> exige un seul type d\'élément ; sous Tout, choisissez d\'abord un type d\'élément dans la liste <strong>Quoi rechercher</strong>. Dans un scénario autre que Base, un remplacement est enregistré dans ce scénario, comme le serait la même modification dans les <strong>Propriétés</strong>. Lorsque les cotes Mapbox sont disponibles, la <strong>Cote</strong> peut être remplacée à partir du MNT Mapbox plutôt que par une valeur saisie.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Les valeurs sont comparées en pleine précision et listées à quatre décimales. Égal à correspond rarement à un résultat calculé ; utilisez supérieur à et inférieur à.</li><li>La pression, la charge, le débit, la vitesse et les autres résultats sont ceux du dernier calcul. Lorsque le paramètre <strong>Calculer automatiquement</strong> est décoché, ils décrivent le réseau tel qu\'il était au dernier <strong>Calculer</strong>.</li><li>Supérieur à et inférieur à sur du texte suivent l\'ordre alphabétique, les nombres suivant l\'ordre numérique : sur Net1, <code>Junction.ID above \'20\'</code> trouve les jonctions 21, 22, 23, 31 et 32.</li><li>Sous <strong>Tout</strong>, seuls ID, <strong>Description</strong>, <strong>Balise</strong> et <strong>Connectivité</strong> sont proposés. Choisissez un type d\'élément dans la liste <strong>Quoi rechercher</strong> pour voir sa liste complète de propriétés.</li><li>Un élément Texte n\'a pas d\'ID. <strong>Recherchez</strong>-le d\'après ses mots, comme dans <code>Text.Text contains \'pump\'</code>.</li><li>Les quatre critères de <strong>Connectivité</strong> pour un nœud sont aucune liaison au nœud, aucune liaison ouverte au nœud, aucun chemin de liaisons vers une source et aucun chemin ouvert vers une source. Une source est un réservoir ou une bâche.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='À quoi sert un scénario';
$ec_lang['lpn_guide_scn_use_def']='<p>Les scénarios permettent d\'enregistrer dans un même projet de nombreux plans, vues ou situations, comme le jour moyen, le jour de pointe, l\'heure de pointe, une figure de présentation pour un rapport, une conduite principale hors service ou un remplacement proposé. Le réseau est dessiné une seule fois, dans le scénario Base. Chaque autre scénario ne contient que ses valeurs personnalisées, c\'est-à-dire les valeurs qui diffèrent de celles du scénario dont il hérite, et lit tout le reste dans ce scénario. Une modification de Base se répercute donc sur tous les scénarios qui n\'ont pas personnalisé cette valeur.</p><p>Un nouveau projet commence avec six scénarios prêts à l\'emploi : 1. Test de débit : statique, 2. Test de débit : intermédiaire, 3. Test de débit : maximal, 4. Jour moyen, 5. Jour de pointe et 6. Heure de pointe. Ce sont des scénarios ordinaires, qui peuvent être renommés, modifiés et supprimés. Chacun commence avec une valeur personnalisée, son multiplicateur de demande : 1 pour les tests de débit et le jour moyen, 2 pour le jour de pointe et 3 pour l\'heure de pointe. Ces multiplicateurs sont des valeurs provisoires, à remplacer par celles du système modélisé. Un projet ouvert à partir d\'un fichier, y compris chaque exemple, ou importé d\'un fichier EPANET n\'a que Base.</p><p>Le débit d\'incendie se vérifie avec l\'analyse <strong>Débit d\'incendie</strong>, qui teste chaque jonction ou les jonctions sélectionnées. Jour de pointe est le scénario normalement ouvert lors de son exécution.</p>';
$ec_lang['lpn_guide_scn_open_term']='Le scénario ouvert';
$ec_lang['lpn_guide_scn_open_def']='<p>Le bouton <strong>Scénario</strong>, dans la barre d\'état sous la carte, nomme le scénario ouvert et compte ses valeurs personnalisées, comme dans Scénario : Base | <strong>Nb de valeurs personnalisées</strong> : 0. Cliquez dessus, ou choisissez <strong>Eau</strong>, <strong>Scénarios</strong>, pour changer de scénario ou pour en ajouter, copier, renommer ou supprimer un. Chaque scénario de la liste indique entre parenthèses son nombre de valeurs personnalisées, et une coche marque celui qui est ouvert. La ligne <strong>Gestionnaire de scénarios</strong> ouvre l\'arborescence des scénarios et des alternatives, ou seulement la liste des scénarios tant que le <strong>Mode de base</strong> est coché.</p><p>Le dessin, les étiquettes, les <strong>Propriétés</strong>, les <strong>Tableaux</strong> et les résultats appartiennent tous au scénario ouvert, et la page ne résout que le scénario ouvert. La <strong>Comparaison des scénarios</strong>, décrite dans son entrée, résout les autres à partir de copies. Le scénario ouvert est enregistré avec le projet.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Où s\'affichent les valeurs personnalisées';
$ec_lang['lpn_guide_scn_marks_def']='<p>Sur la carte, un élément qui a une valeur personnalisée dans le scénario ouvert est entouré d\'un anneau ambré, et un élément qui hérite d\'une valeur personnalisée d\'un scénario ou d\'une alternative parent est entouré d\'un anneau gris en tirets. Pour la demande, le diamètre, la rugosité, le coefficient de perte de charge singulière (locale) et la longueur, un anneau n\'apparaît que si <strong>Paramètres</strong>, <strong>Visualisation</strong>, <strong>Étiquettes des nœuds</strong> ou <strong>Étiquettes des liaisons</strong> affiche cette valeur sur la carte ; une valeur personnalisée de toute autre propriété a toujours son anneau. Dans <strong>Tableaux</strong>, une cellule qui contient une valeur définie par le scénario ouvert porte à sa gauche le point plein et la flèche décrits plus bas, qui fonctionnent comme dans les <strong>Propriétés</strong>. Son info-bulle indique l\'alternative qui la contient, comme dans Alt. physique : Conduite principale plus grande. <strong>Afficher les scénarios</strong>, dans le menu de cellule d\'un tableau, liste chaque élément une fois pour chaque scénario.</p><p>Chaque ligne des <strong>Propriétés</strong> qu\'un scénario peut personnaliser a une marque à sa gauche. Un point plein signifie que le scénario ouvert personnalise la valeur ; cliquez dessus pour effacer la valeur personnalisée. Une flèche au-dessus du point plein fait remonter la valeur personnalisée : cliquez dessus, et après une confirmation qui indique l\'endroit où va la valeur, elle est effacée ici et saisie dans le scénario parent. Un point creux signifie que la valeur est héritée ; cliquez dessus pour faire de la valeur affichée une valeur personnalisée. Un triangle signifie que des scénarios situés en dessous de celui-ci personnalisent la valeur ; cliquez dessus pour effacer leurs valeurs personnalisées, après confirmation. Sous une ligne personnalisée figure ce que Effacer rétablit, comme dans Effacer rétablit 18 po, la valeur dans Base. La boîte <strong>Paramètres</strong> n\'a que le point plein et le triangle, car saisir une valeur y suffit à créer une valeur personnalisée.</p><p>Pour masquer les anneaux, décochez <strong>Afficher les marques de valeurs personnalisées sur la carte</strong> dans <strong>Paramètres</strong>, <strong>Page</strong>, ou choisissez <strong>Carte</strong>, <strong>Carte épurée</strong>. Les deux sont conservés dans ce navigateur, non dans le projet. <strong>Tableaux</strong> marque les valeurs personnalisées dans les deux cas.</p>';
$ec_lang['lpn_guide_scn_make_term']='Créer et effacer des valeurs personnalisées';
$ec_lang['lpn_guide_scn_make_def']='<p>Lorsqu\'un scénario autre que Base est ouvert, une modification d\'une valeur que les scénarios peuvent personnaliser est enregistrée comme valeur personnalisée du scénario ouvert, quelle que soit la façon de la faire : saisie dans les <strong>Propriétés</strong>, modification d\'une cellule dans <strong>Tableaux</strong>, <strong>Remplacer</strong> dans <strong>Rechercher et remplacer</strong>, déplacement d\'un nœud ou saisie de ses coordonnées, <strong>Changer le type</strong> (le nouveau type est la valeur personnalisée), ou <strong>Coller les propriétés sur la sélection</strong>. Un paramètre saisi dans la boîte <strong>Paramètres</strong> est enregistré comme valeur personnalisée lorsque les scénarios peuvent personnaliser ce paramètre. Base n\'est pas modifié. Dans Base, les mêmes modifications changent le réseau lui-même et se répercutent sur tous les scénarios qui n\'ont pas personnalisé la valeur.</p><p><strong>Supprimer</strong> agit différemment. Dans un scénario, <strong>Supprimer</strong> ne retire pas un élément qui existe dans Base. Il rend l\'élément inactif dans le scénario ouvert, et, lorsque l\'élément est un nœud, rend aussi ses conduites inactives, et un message l\'indique. L\'élément reste dans le dessin et dans les autres scénarios. Un élément dessiné alors qu\'un scénario est ouvert est inactif dans Base et actif dans ce scénario, et <strong>Supprimer</strong> dans ce scénario le retire. Supprimer un élément dans Base supprime aussi ses valeurs personnalisées dans tous les scénarios, après une question qui les compte. Une Figure suit la même règle qu\'un élément. Les Clients n\'appartiennent à aucun scénario et sont supprimés définitivement.</p><p>La ligne <strong>Gestionnaire des valeurs personnalisées</strong> de la liste <strong>Scénarios</strong> ouvre la liste de toutes les valeurs personnalisées du scénario ouvert par catégorie, chacune à côté de la valeur héritée qu\'elle remplace. Un graphique de série temporelle sur la carte que le scénario a ouvert, déplacé ou modifié occupe une ligne à part. Cochez des lignes et cliquez sur <strong>Effacer les valeurs personnalisées sélectionnées</strong>, cliquez sur <strong>Effacer la valeur personnalisée</strong> dans une ligne, ou cliquez sur <strong>Effacer toutes les valeurs personnalisées</strong>. Chaque valeur revient alors à la valeur héritée, et <strong>Annuler</strong> la rétablit. Sélectionnez un ID dans la liste pour aller à l\'élément sur la carte. Le point dans les <strong>Propriétés</strong> et la ligne <strong>Effacer la valeur personnalisée</strong> du menu de cellule de <strong>Tableaux</strong> effacent une valeur personnalisée à la fois.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Ce qu\'un scénario peut et ne peut pas personnaliser';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Propriétés</strong></td><td>Toute propriété d\'un nœud ou d\'une liaison, sauf celles listées plus bas, y compris sa position, son état actif et son type (<strong>Changer le type</strong>). Un Texte peut personnaliser ses mots, sa position, sa taille, son alignement, son gras, son angle et son affichage. Une Figure peut personnaliser son affichage. Une propriété personnalisée peut toujours être personnalisée par un scénario. Les propriétés sont réparties dans les catégories <strong>Physique</strong>, <strong>Demande</strong>, <strong>Activation des éléments</strong>, <strong>Réglages initiaux</strong>, <strong>Constituant</strong>, <strong>Débit d\'incendie</strong>, <strong>Coût énergétique</strong>, <strong>Propriétés personnalisées</strong>, Texte, <strong>Présentation</strong> et <strong>Calcul</strong>.</td></tr><tr><td><strong>Paramètres</strong></td><td>Les paramètres enregistrés avec le projet, sauf ceux listés plus bas : les options de calcul (par exemple le multiplicateur de demande, la durée totale de simulation, le pas de temps hydraulique et la méthode de frottement), la courbe de modulation de demande par défaut, les valeurs données aux nouveaux éléments et les paramètres de présentation (tailles, couleurs, étiquettes, courbes de niveau, vue de la carte et graphiques de série temporelle sur la carte).</td></tr><tr><td><strong>Identique dans tous les scénarios</strong></td><td>L\'ID, la <strong>Description</strong> et la <strong>Balise</strong> d\'un élément ; les nœuds d\'extrémité et les coudes d\'une liaison ; les Clients et les points d\'une Figure ; les unités et le système de coordonnées ; et le contenu des <strong>Bibliothèques</strong> (courbes de modulation, courbes, types de conduite, listes de raccords, et contrôles et règles de chaque jeu de contrôles). Une modification de l\'un d\'eux change tous les scénarios. Un scénario peut faire pointer un élément vers une autre courbe, un autre type de conduite, une autre liste de raccords ou une autre courbe de modulation, et peut choisir un autre jeu de contrôles, mais ne peut pas changer ce qu\'ils contiennent.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Exemple sur Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Ouvrez l\'exemple Net1. Le tableau de comparaison ci-dessous liste aussi les scénarios propres à l\'exemple, Jour max, Heure de pointe, et leurs enfants Rupture de conduite principale, qui ne servent pas ici. Choisissez <strong>Eau</strong>, <strong>Scénarios</strong>, <strong>Nouveau scénario…</strong>, saisissez Conduite principale plus grande, puis cliquez sur <strong>OK</strong>. Sélectionnez la conduite 10 sur la carte et saisissez 24 pour <strong>Diamètre</strong> dans les <strong>Propriétés</strong> ; Base a 18 po, affiché sous le champ comme Scénario de base : 18. Choisissez Base dans la liste <strong>Scénarios</strong>, choisissez de nouveau <strong>Nouveau scénario…</strong>, saisissez Jour max 1.8, et saisissez 1.8 pour <strong>Multiplicateur de demande</strong> dans <strong>Paramètres</strong>, <strong>Calcul</strong>, <strong>Hydraulique</strong>. Choisissez ensuite <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Comparaison des scénarios</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Pression la plus basse</strong></td><td colspan="3"><strong>Vitesse la plus élevée</strong></td></tr><tr><td><strong>Scénario</strong></td><td><strong>Nb de valeurs personnalisées</strong></td><td><strong>Multiplicateur de demande</strong></td><td><strong>Jonction</strong></td><td><strong>Pression (psi)</strong></td><td><strong>Temps (hr)</strong></td><td><strong>Liaison</strong></td><td><strong>Vitesse (ft/sec)</strong></td><td><strong>Temps (hr)</strong></td></tr><tr><td>Base</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Conduite principale plus grande</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Jour max 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>La durée totale de simulation est de 24:00 dans tous, de sorte que chaque pression la plus basse et chaque vitesse la plus élevée est l\'extrême sur la journée, à l\'heure indiquée. La conduite principale plus grande relève la pression la plus basse d\'environ 1 psi. Un multiplicateur de 1,8 l\'abaisse à 15,78 psi à 9:00, et la vitesse la plus élevée passe à la conduite 10. Chaque scénario créé ici contient une valeur personnalisée, et Base conserve ses valeurs.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Points à noter';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Une valeur personnalisée égale à la valeur héritée reste une valeur personnalisée. Elle est comptée, et le <strong>Gestionnaire des valeurs personnalisées</strong> la marque (identique).</li><li>Le <strong>Mode de base</strong> est un paramètre de ce navigateur, non du projet. Il est désactivé pour un projet dont il ne peut pas afficher les scénarios et les alternatives. Les alternatives et le <strong>Gestionnaire de scénarios</strong> sont décrits sous Comment fonctionnent les scénarios et les alternatives et Comment gérer les scénarios, en haut de cette entrée.</li><li><strong>Annuler</strong> conserve 20 étapes. Chaque étape rétablit les scénarios et le scénario ouvert en même temps que le dessin ; ajouter, renommer et supprimer un scénario peuvent donc être annulés.</li><li>L\'exportation d\'un fichier EPANET n\'écrit que le scénario ouvert, avec les valeurs et les positions de nœuds que ce scénario lit. Les scénarios eux-mêmes ne sont enregistrés que dans le fichier de projet.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Ce que contient le tableau';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Scénario</td><td>Le nom du scénario. Le scénario ouvert est marqué (actuellement ouvert).</td></tr><tr><td><strong>Nb de valeurs personnalisées</strong></td><td>Les valeurs personnalisées du scénario lui-même, comptées comme dans la liste <strong>Scénarios</strong>. Une option de calcul comme le multiplicateur de demande compte pour une, et une valeur personnalisée égale à la valeur héritée compte aussi.</td></tr><tr><td><strong>Multiplicateur de demande</strong>, <strong>Durée totale de simulation</strong>, <strong>Pas de temps hydraulique</strong></td><td>Les valeurs avec lesquelles le scénario a été résolu, les siennes ou celles du projet. Un scénario en régime permanent affiche un tiret pour le pas de temps.</td></tr><tr><td><strong>Pression la plus basse</strong> : <strong>Jonction</strong>, <strong>Pression</strong>, <strong>Temps (hr)</strong></td><td>La pression la plus basse à une jonction, en trois colonnes : l\'ID de la jonction, la pression et l\'heure à laquelle elle survient. Les réservoirs et les bâches sont exclus, car chacun a une charge fixe.</td></tr><tr><td><strong>Vitesse la plus élevée</strong> : Liaison, <strong>Vitesse</strong>, <strong>Temps (hr)</strong></td><td>La vitesse la plus élevée dans une conduite ou une vanne, en trois colonnes : l\'ID de la liaison, la vitesse et l\'heure à laquelle elle survient. Les pompes sont exclues.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Scénarios en régime permanent et en période prolongée';
$ec_lang['lpn_guide_cmp_run_def']='<p>Un scénario dont la <strong>Durée totale de simulation</strong> est supérieure à 0 est exécuté sur toute la période par le moteur EPANET. Sa pression la plus basse et sa vitesse la plus élevée sont les extrêmes sur tous les pas de temps, chacune affichée avec son heure. Un scénario dont la <strong>Durée totale de simulation</strong> est 0 est résolu à un seul instant. La durée totale de simulation est l\'une des options qu\'un scénario peut personnaliser ; un même tableau peut donc contenir les deux types.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Un scénario qui ne peut pas être résolu affiche la raison à la place de ses deux résultats, par exemple qu\'une jonction n\'a aucun chemin vers une source après qu\'une conduite a été rendue inactive. Les autres scénarios sont quand même résolus. Un scénario qui n\'a pas convergé affiche ses derniers résultats et un message.</li><li>Le bloc au-dessus du tableau, <strong>Identique dans tous les scénarios</strong>, indique la méthode de frottement, les unités, la précision et le nombre maximal d\'essais. Un paramètre qui diffère d\'un scénario à l\'autre est exclu du bloc.</li><li>Il n\'y a aucun seuil de réussite ou d\'échec. Lisez les chiffres au regard des critères de conception du système modélisé.</li><li>L\'exemple donné dans l\'entrée du <strong>Gestionnaire de scénarios</strong> compare des scénarios sur Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Ce que contient chaque section';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Courbes de modulation</strong></td><td>Une liste de multiplicateurs qui se répète aussi longtemps que dure un calcul, un multiplicateur pour chaque pas de temps de la courbe. Une nouvelle courbe de modulation compte 24 multiplicateurs de 1. Coller une colonne de tableur remplit la zone <strong>Coefficients multiplicateurs</strong>. La courbe de modulation de demande par défaut est marquée (par défaut) et se choisit dans <strong>Paramètres</strong>, <strong>Calcul</strong>, <strong>Hydraulique</strong>.</td></tr><tr><td><strong>Courbes</strong></td><td>Quatre types, choisis comme <strong>Type de courbe</strong> : <strong>Charge de la pompe</strong>, <strong>Rendement de pompe</strong>, <strong>Volume de bâche</strong> et <strong>Perte de charge de vanne</strong>. Les points se saisissent dans une grille qui accepte une colonne de tableur collée ou des lignes copiées d\'un fichier EPANET. Une courbe de charge de pompe à un point, ou à trois points dont le premier est à débit nul, est ajustée, et la ligne <strong>Équation</strong> affiche l\'ajustement ; un seul point est lu comme point de conception, avec une charge à débit nul égale à 1,33334 fois sa charge et un débit maximal égal à 2 fois son débit, comme EPANET le lit. Toute autre courbe de charge de pompe, et chacun des autres types, relie ses points par des segments de droite. Une pompe ou une vanne indique sa courbe dans les <strong>Propriétés</strong>, où la dernière option de la liste des courbes, <strong>Modifier les courbes…</strong>, ouvre cette section.</td></tr><tr><td><strong>Types de conduite</strong></td><td>Une définition de diamètre, de rugosité et de coefficients de réaction à laquelle plusieurs conduites renvoient. Une propriété peut être laissée vide dans la définition, puis saisie pour chaque conduite. Dans les <strong>Propriétés</strong>, les valeurs qu\'un type de conduite indique sont désactivées, et <strong>Détacher du type de conduite</strong> les copie dans la conduite et fait cesser à la conduite d\'utiliser le type.</td></tr><tr><td><strong>Raccords</strong></td><td>Des listes de raccords avec une quantité pour chacun, additionnés en un seul coefficient de perte de charge singulière (locale), k, pour une conduite ou un type de conduite. Les raccords proposés sont les treize du tableau 3.3 du manuel d\'utilisation d\'EPANET 2.2 et <strong>Autre raccord</strong>. En choisir un copie son coefficient dans la ligne, où il peut être modifié.</td></tr><tr><td><strong>Contrôles</strong></td><td>Une instruction chacun, en syntaxe EPANET, comme dans <code>LINK id OPEN IF NODE id BELOW value</code>. Sous chacun, la boîte indique s\'il a été compris.</td></tr><tr><td><strong>Règles</strong></td><td>Plusieurs lignes chacune, en syntaxe EPANET : RULE, IF, AND, OR, THEN, ELSE et PRIORITY. Sous chacune, la boîte indique si elle a été lue.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Renommer, supprimer, et ce qui renvoie à un objet';
$ec_lang['lpn_guide_lib_refs_def']='<p>Un ID se change dans sa section. Un ID vide, ou un ID déjà utilisé dans la même section, n\'est pas accepté. Renommer un objet déplace toutes les références qui y renvoient, dans Base et dans chaque scénario. Pour une courbe de modulation, les références sont la courbe de modulation de demande d\'une jonction et celle de chacune de ses catégories de demande, la courbe de modulation de demande d\'un Client, la courbe de modulation de charge d\'un réservoir, la courbe de modulation de vitesse d\'une pompe et la courbe de modulation de demande par défaut.</p><p>Une courbe de modulation utilisée peut être supprimée, et chaque référence qui y renvoie est effacée. S\'il s\'agissait de la courbe de modulation de demande par défaut, un avis indique ce qu\'utilisent maintenant les jonctions sans courbe de modulation. Une courbe, un type de conduite ou une liste de raccords utilisé n\'est pas supprimé. Le message indique les éléments qui l\'utilisent, et chacun doit d\'abord recevoir une autre courbe, ou être détaché du type ou de la liste.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Bibliothèques et scénarios';
$ec_lang['lpn_guide_lib_scn_def']='<p>Les <strong>Bibliothèques</strong> sont identiques dans tous les scénarios. Un scénario peut faire pointer un élément vers une autre courbe, un autre type de conduite, une autre liste de raccords ou une autre courbe de modulation, ce qui est une valeur personnalisée de cet élément, mais le contenu d\'un objet n\'est pas personnalisé. Une modification d\'une courbe de modulation, d\'une courbe, d\'un type de conduite, ou d\'une liste de raccords la change pour tous les scénarios, quel que soit le scénario ouvert. Il en va de même d\'un jeu de contrôles : un scénario choisit le jeu de contrôles qu\'il utilise, mais une modification des contrôles et des règles à l\'intérieur d\'un jeu change ce jeu pour tous les scénarios qui l\'exécutent. La courbe de modulation de demande par défaut est un paramètre plutôt qu\'un objet, et un scénario peut avoir la sienne.</p><p>Un contrôle ou une règle qui renvoie à un élément inactif dans le scénario ouvert est ignoré lors du calcul de ce scénario, et la boîte <strong>Bibliothèques</strong> le liste. Un contrôle ou une règle qui renvoie à un élément que le projet n\'a pas est aussi ignoré, avec un avertissement.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Contrôles et règles lors d\'un calcul';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Un contrôle est une instruction unique, par exemple LINK 10 OPEN AT TIME 1. Une règle est un bloc de lignes qui commence par RULE. Quelle que soit la langue de la page, saisissez les mots-clés en anglais et les nombres dans les unités du projet. <strong>Ajouter un contrôle</strong> insère une instruction construite à partir de ce réseau, prête à être modifiée.</p><p>Les contrôles et les règles ne changent un résultat que dans une simulation en période étendue, c\'est-à-dire lorsque la <strong>Durée totale de simulation</strong> est supérieure à 0. Une solution en régime permanent n\'est modifiée ni par les uns ni par les autres. Les deux sont enregistrés avec le projet et écrits dans un fichier EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='Importer des bibliothèques d\'un autre projet';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Fichier</strong>, <strong>Importer…</strong>, <strong>Bibliothèques…</strong> ouvre un autre fichier de projet et copie dans ce projet des bibliothèques entières. Un objet dont le nom est déjà utilisé ici est ignoré et listé, de sorte que rien de ce qui est déjà ici n\'est modifié. Un avertissement s\'affiche lorsque le fichier et le projet expriment une grandeur dans des unités différentes, et les objets sont importés tels qu\'écrits. Les <strong>Types de conduite</strong> qui renvoient à une liste de raccords que ce projet n\'a pas sont listés ; importez la bibliothèque de raccords du même fichier pour les résoudre.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Ouvrez l\'exemple Net1 et choisissez <strong>Eau</strong>, <strong>Bibliothèques</strong>. <strong>Courbes de modulation</strong> contient la courbe de modulation 1, Demand Pattern, avec 12 multiplicateurs espacés de 2:00, couvrant 24:00, marquée (par défaut). <strong>Courbes</strong> contient la courbe 1, Pump Curve for Pump 9, une courbe <strong>Charge de la pompe</strong> à un point, 1500 gpm à 250 ft. <strong>Contrôles</strong> contient deux instructions : la première ouvre la liaison 9 lorsque le nœud 2 descend sous 110, et la seconde la ferme lorsque le nœud 2 monte au-dessus de 140. <strong>Règles</strong> contient deux règles qui testent l\'heure de l\'horloge et le niveau de la bâche 2.</p><p>Choisissez <strong>Eau</strong>, <strong>Calculer</strong>, puis <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Changements d\'état</strong>. La pompe L9 est maintenant fermée à 10:00, maintenant ouverte à 15:00 et maintenant fermée à 21:00, et la bâche N2 est maintenant en vidange à 22:00. Dans <strong>Contrôles</strong>, remplacez 140 par 135 dans le deuxième contrôle et choisissez de nouveau <strong>Eau</strong>, <strong>Calculer</strong>. La dernière fermeture passe à 20:00, et la bâche N2 est maintenant en vidange à 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Une courbe de modulation se répète aussi longtemps que dure un calcul ; elle n\'a donc pas besoin de couvrir tout le calcul.</li><li>Un fichier EPANET n\'a pas de place pour un type de conduite ni pour une liste de raccords. Le fichier porte les nombres que lit chaque conduite, et l\'exportation indique quelles conduites ont été aplaties.</li><li>La position et la taille de la boîte <strong>Bibliothèques</strong> sont conservées dans ce navigateur. Les objets sont enregistrés avec le projet.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Ouvrir les Propriétés';
$ec_lang['lpn_guide_prop_open_def']='<p>En mode <strong>Sélectionner</strong>, cliquez sur un nœud, une liaison, un Texte ou un Client pour ouvrir les <strong>Propriétés</strong> à côté, ou là où la boîte a été déplacée en dernier. Cliquez en maintenant Maj sur un autre élément pour l\'ajouter à la sélection. Lorsque plusieurs éléments sont sélectionnés, la boîte liste ce qui peut être défini sur tous à la fois (voir Plusieurs éléments sélectionnés, plus bas). Une Figure n\'a pas de boîte <strong>Propriétés</strong>, car ses points se modifient sur la carte.</p><p>Le menu contextuel d\'un nœud ou d\'une liaison contient <strong>Copier les propriétés</strong>, <strong>Coller les propriétés sur la sélection</strong> et <strong>Graphique de série temporelle</strong>. Sur un écran tactile, appuyez longuement sur l\'élément pour obtenir le même menu. Le <strong>Graphique de série temporelle</strong> exige les résultats d\'une simulation en période prolongée.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Modifier une valeur';
$ec_lang['lpn_guide_prop_edit_def']='<p>Une valeur prend effet lorsque le champ est validé, en le quittant ou en appuyant sur Entrée. Elle est lue dans l\'unité nommée dans son libellé, sans conversion, et l\'étiquette de la carte, <strong>Tableaux</strong> et les résultats suivent. Les valeurs calculées sont des lignes en lecture seule, sans zone de saisie. Pour une liaison, elles suivent ses données d\'entrée, et pour un nœud, elles s\'y mêlent. Ce sont les résultats du dernier calcul, à l\'heure affichée, et lorsque <strong>Calculer automatiquement</strong> est décoché, ceux du dernier <strong>Calculer</strong>.</p><p>Une conduite qui utilise un type de conduite affiche comme désactivées les valeurs que le type indique. Cliquez sur <strong>Détacher du type de conduite</strong> pour copier ces valeurs dans la conduite et les y modifier.</p>';
$ec_lang['lpn_guide_prop_id_term']='L\'ID';
$ec_lang['lpn_guide_prop_id_def']='<p>L\'ID se modifie dans la barre de titre. Il ne peut contenir ni espace ni guillemet, l\'ID d\'un nœud ne peut pas être celui d\'un autre nœud, ni celui d\'une liaison celui d\'une autre liaison. Un nœud et une liaison peuvent avoir le même ID. Un ID refusé laisse l\'ancien en place et affiche un message. Renommer un élément emporte avec lui ses valeurs personnalisées de scénario.</p>';
$ec_lang['lpn_guide_prop_scn_term']='Dans un scénario';
$ec_lang['lpn_guide_prop_scn_def']='<p>Dans un scénario autre que Base, une modification d\'une valeur que les scénarios peuvent personnaliser est enregistrée comme valeur personnalisée du scénario ouvert, et la ligne est marquée à sa gauche. L\'entrée du <strong>Gestionnaire de scénarios</strong> décrit les marques et liste ce qui est identique dans tous les scénarios : l\'ID, la <strong>Description</strong> et la <strong>Balise</strong> le sont. Un Client n\'a pas de valeurs de scénario. Changer de scénario laisse les <strong>Propriétés</strong> ouvertes sur le même élément, en affichant les valeurs du scénario désormais ouvert.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Plusieurs éléments sélectionnés';
$ec_lang['lpn_guide_prop_multi_def']='<p>Le titre indique, par exemple, 2 sélectionnés. La boîte a une section pour chaque type d\'élément de la sélection, intitulée du nom du type et du nombre d\'éléments de ce type, comme dans Conduites (2), et chaque section peut être réduite. Une section liste les propriétés qui sont des colonnes dans <strong>Tableaux</strong> et qui peuvent être définies sur chaque élément de la section. Les résultats et les valeurs qu\'un type de conduite indique ne sont pas listés. Une ligne affiche la valeur que les éléments partagent, ou Variable lorsqu\'elle diffère.</p><p>Saisir une valeur dans une ligne la définit sur chaque élément de ce type dans la sélection. Une ligne non touchée n\'écrit rien. Un avis indique le nombre, comme dans Diamètre (po) défini sur 2., et un seul <strong>Annuler</strong> défait toute la ligne. Dans un scénario autre que Base, les valeurs sont enregistrées comme valeurs personnalisées.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Ouvrez l\'exemple Net1 et cliquez sur la conduite 10. Les <strong>Propriétés</strong> listent les données d\'entrée, puis les résultats à l\'heure affichée : <strong>Débit</strong> 1866.2 gpm, <strong>Vitesse</strong> 2.4 ft/sec et <strong>Perte de charge</strong> 19.12 ft H2O.</p><p>Cliquez sur la conduite 113, puis sur la conduite 31 en maintenant Maj. Le titre indique 2 sélectionnés, l\'unique section est Conduites (2), et <strong>Diamètre</strong> affiche Variable, car la conduite 31 mesure 6 po et la conduite 113 en mesure 8. Saisissez 10 pour <strong>Diamètre</strong>. L\'avis indique <strong>Diamètre</strong> (po) défini sur 2., les deux conduites mesurent 10 po, et un seul <strong>Annuler</strong> les ramène à 6 et 8 po.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Sections, et où les paramètres sont enregistrés';
$ec_lang['lpn_guide_set_where_def']='<p>La liste à gauche de la boîte permet d\'accéder à une section ou à un sous-titre. Les sections sont <strong>Visualisation</strong> (<strong>Étiquettes des nœuds</strong>, <strong>Couleurs des nœuds</strong>, <strong>Étiquettes des liaisons</strong>, <strong>Couleurs des liaisons</strong>, <strong>Client</strong> et <strong>Nœud et liaison</strong>), <strong>Carte</strong>, <strong>Page</strong>, <strong>Éléments</strong> (<strong>Préfixes d\'identifiant</strong>, <strong>Valeurs de création</strong> et <strong>Propriétés personnalisées</strong>), <strong>Calcul</strong> (<strong>Solveur</strong>, <strong>Unités</strong>, <strong>Temps</strong>, <strong>Hydraulique</strong>, <strong>Énergie</strong> et <strong>Qualité de l\'eau</strong>) et <strong>Crédits</strong>. Chaque sous-titre indique si ses paramètres sont <strong>Enregistrés avec le projet</strong> ou <strong>Enregistrés dans ce navigateur</strong>. Tout est enregistré avec le projet, sauf les paramètres sous <strong>Page</strong> et une ligne de <strong>Solveur</strong>, <strong>Afficher la boîte de progression du calcul</strong>, qui est marquée <strong>Enregistré dans ce navigateur</strong> sur la ligne elle-même.</p><p>L\'onglet <strong>Paramètres</strong> de <strong>Tableaux</strong> liste les mêmes paramètres en lignes, avec leur <strong>Catégorie</strong> et leur <strong>Valeur</strong>, de sorte qu\'un paramètre peut aussi y être trouvé et vérifié.</p>';
$ec_lang['lpn_guide_set_search_term']='Rechercher';
$ec_lang['lpn_guide_set_search_def']='<p>Saisissez un ou plusieurs mots dans <strong>Rechercher des paramètres</strong> pour ne lister que les paramètres qui les mentionnent tous, dans le nom ou dans l\'info-bulle. Un mot qui correspond à un titre affiche tous les paramètres sous ce titre. Par exemple, opacité liste <strong>Opacité des symboles (0 à 1)</strong> et <strong>Opacité de l\'image de fond (0 à 1)</strong> ; opacité symboles liste seulement le premier ; et arrosage liste <strong>Exposant de l\'émetteur</strong>, dont l\'info-bulle mentionne l\'arrosage et dont le nom ne le mentionne pas. La recherche ne change aucun paramètre.</p>';
$ec_lang['lpn_guide_set_scn_term']='Paramètres dans un scénario';
$ec_lang['lpn_guide_set_scn_def']='<p>Dans un scénario autre que Base, une valeur saisie pour un paramètre que les scénarios peuvent personnaliser est enregistrée comme valeur personnalisée, et la ligne est marquée d\'un point plein. Un triangle marque un paramètre que des scénarios situés sous le scénario ouvert personnalisent. L\'entrée du <strong>Gestionnaire de scénarios</strong> liste les paramètres qui peuvent être personnalisés. Les unités sont identiques dans tous les scénarios. Rétablir les valeurs par défaut est grisé hors de Base, et Appliquer ces valeurs de création à tous les éléments existants y est refusé, car cela change le dessin lui-même.</p>';
$ec_lang['lpn_guide_set_units_term']='Changer une unité';
$ec_lang['lpn_guide_set_units_def']='<p>Chaque grandeur a sa propre unité dans <strong>Unités</strong>. Lorsque des valeurs du projet sont saisies dans cette unité, la changer pose d\'abord une question. <strong>Convertir</strong> réécrit les nombres par conversion, arrondis au nombre de <strong>Décimales</strong> indiqué (vide : aucun arrondi), de sorte que le réseau reste physiquement le même ; un seul <strong>Annuler</strong> rétablit les nombres et l\'unité. <strong>Conserver</strong> laisse chaque nombre tel que saisi et le lit dans la nouvelle unité. <strong>Annuler</strong> laisse tout comme avant.</p><p>Exemple sur Net1 : choisissez mm pour <strong>Diamètre</strong> dans <strong>Unités</strong>. Avec le champ vide, <strong>Convertir</strong> réécrit 13 valeurs, et la conduite 10 indique 457.2 mm. <strong>Conserver</strong> laisse les 13 valeurs telles quelles, et la conduite 10 indique 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Nouveaux éléments, et application de valeurs aux éléments existants';
$ec_lang['lpn_guide_set_assets_def']='<p>Les <strong>Préfixes d\'identifiant</strong> et les <strong>Valeurs de création</strong> valent pour les éléments dessinés à partir de maintenant. Ils ne changent pas les éléments déjà dessinés. <strong>Appliquer à tous</strong>, à côté d\'un <strong>Préfixe d\'identifiant</strong>, donne à chaque élément existant de ce type un ID qui commence par le préfixe ; chacun garde son numéro, et un ID qui ne se termine pas par un nombre n\'est pas modifié. Appliquer ces valeurs de création à tous les éléments existants remplace ces propriétés sur chaque élément existant, après une question, mais seulement pour les propriétés dont les étiquettes sont affichées sur la carte. <strong>Annuler</strong> le défait.</p>';
$ec_lang['lpn_guide_set_reset_term']='Rétablir les valeurs par défaut et Repartir de zéro';
$ec_lang['lpn_guide_set_reset_def']='<p>Rétablir les valeurs par défaut pose d\'abord une question, puis ramène à leurs valeurs d\'origine les <strong>Préfixes d\'identifiant</strong>, les valeurs de création, les paramètres du solveur, l\'apparence de la carte, la position de la légende et les étiquettes visibles du projet ouvert. Le réseau n\'est pas modifié, les autres projets ne sont pas touchés, et un seul <strong>Annuler</strong> rétablit les paramètres.</p><p><strong>Repartir de zéro</strong> pose d\'abord une question, puis supprime tous les projets, toutes les images de fond, tous les paramètres et les choix d\'unités enregistrés dans ce navigateur, et recharge la page comme la verrait un nouveau visiteur. Cela ne peut pas être annulé.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Lire une ligne';
$ec_lang['lpn_guide_tb_row_def']='<p>Chaque ligne est un bouton de la barre d\'outils, dans l\'ordre de la barre, avec un filet entre les groupes. Une ligne affiche l\'icône, le nom et l\'info-bulle du bouton, puis ses touches. Lorsqu\'une ligne de menu fait la même chose, la ligne affiche aussi le chemin du menu après les mots Aussi dans. Cliquer sur une ligne désigne le bouton dans la barre d\'outils. Cela n\'exécute jamais le bouton. Lorsque le bouton n\'est pas à l\'écran, la ligne ouvre la ligne de menu qui fait la même chose.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Noms grisés';
$ec_lang['lpn_guide_tb_dim_def']='<p>Un nom grisé appartient à un bouton qui n\'est pas à l\'écran en ce moment. Un bouton à l\'écran n\'est pas grisé, qu\'il puisse agir ou non à cet instant. <strong>Calculer</strong> est grisé tant que <strong>Calculer automatiquement</strong> est coché, car le bouton n\'apparaît que lorsque ce paramètre est décoché.</p><p>Sur un téléphone en mode vertical, seules les cinq commandes d\'exécution restent dans la barre d\'outils. Tous les autres noms sont grisés, et cliquer sur l\'un d\'eux ouvre la ligne de menu qui fait la même chose. Le bouton <strong>Panneau inférieur</strong> n\'a pas de ligne de menu ; sa ligne ne peut donc que dire que la commande n\'est pas à l\'écran.</p>';
$ec_lang['lpn_guide_tb_two_term']='Boutons avec un triangle dans un coin';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Zoom sur l\'étendue</strong> et <strong>Sélectionner une fenêtre</strong> ont un petit triangle dans le coin inférieur droit. Appuyer une seconde fois sur le bouton, sans rien presser entre-temps, le change : <strong>Zoom sur l\'étendue</strong> devient <strong>Fenêtre de zoom</strong>, et <strong>Sélectionner une fenêtre</strong> passe tour à tour par les formes fenêtre, lasso et polygone. Cliquer sur le coin de <strong>Zoom sur l\'étendue</strong> active aussitôt <strong>Fenêtre de zoom</strong>, sans ajuster la vue.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Lire la liste des menus';
$ec_lang['lpn_guide_mn_list_def']='<p>La liste est tirée des menus eux-mêmes : <strong>Fichier</strong>, <strong>Édition</strong>, <strong>Carte</strong>, <strong>Eau</strong> et <strong>Aide</strong>, chacun sous son propre titre, avec les lignes d\'un sous-menu en retrait sous la ligne qui l\'ouvre et un filet entre les groupes. Elle omet les lignes masquées en ce moment, les titres à l\'intérieur d\'un menu et les lignes nommées d\'après le projet ou le navigateur, comme les noms de scénarios. Elle descend d\'un sous-menu en profondeur, et n\'a aucune entrée pour le menu Langue. Une ligne désactivée en ce moment est quand même listée, sans marque indiquant qu\'elle est désactivée. Cliquer sur une ligne ouvre le menu et le sous-menu en désignant cette ligne. Cela n\'exécute jamais la ligne.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Les menus au clavier';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Les lettres après Alt+Maj sont des touches à des positions fixes, F pour <strong>Fichier</strong>, E pour <strong>Édition</strong>, M pour <strong>Carte</strong>, W pour <strong>Eau</strong>, H pour <strong>Aide</strong> et L pour Langue, sur toute disposition de clavier et dans toute langue. Après F10, la lettre d\'un menu seule l\'ouvre, et Échap sur la barre de menus rend le focus à l\'endroit où il était.</p><p>Les lignes que seul un pointeur peut utiliser n\'ont pas de lettre, et les touches fléchées les sautent. Elles comprennent <strong>Sommets</strong>, les trois sélections de zone, les outils <strong>Insertion</strong>, <strong>Fenêtre de zoom</strong> et <strong>Capture d\'écran</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Annuler et Rétablir';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z annule la dernière modification, et Ctrl+Y ou Ctrl+Maj+Z la rétablit. Dans une cellule de <strong>Tableaux</strong>, les touches appartiennent au projet tant que la cellule est seulement sélectionnée, et au texte de la cellule dès que la saisie a commencé. La page conserve les 20 dernières étapes, en mémoire seulement, et changer de projet les efface. Une étape rétablit les scénarios, le scénario ouvert et les unités en même temps que le dessin.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Suppr ou Retour arrière supprime la sélection, sauf pendant une saisie dans un champ, où la touche modifie le texte du champ. Sans sélection, Suppr affiche un message indiquant que rien n\'est sélectionné, et Retour arrière ne fait rien. Un seul <strong>Annuler</strong> défait la suppression de plusieurs éléments. Dans un scénario autre que Base, Supprimer ne retire pas un élément qui existe dans Base ; l\'entrée du <strong>Gestionnaire de scénarios</strong> décrit ce qu\'il fait.</p>';
$ec_lang['lpn_guide_map_esc_term']='Échap';
$ec_lang['lpn_guide_map_esc_def']='<p>Un Échap qui ferme un menu, une liste déroulante ou une boîte ne fait rien d\'autre. Les boîtes <strong>Propriétés</strong>, <strong>Paramètres</strong> et <strong>Bibliothèques</strong> ne se ferment que si le focus est dans la boîte et le pointeur dessus. Si aucune de ces boîtes n\'est ouverte, Échap ramène l\'outil actif à <strong>Sélectionner</strong>, et dans <strong>Sélectionner</strong> il efface la sélection. Une conduite à moitié dessinée demande un Échap pour être abandonnée et un second pour revenir à <strong>Sélectionner</strong>. Dans un champ, Échap appartient au champ.</p>';
$ec_lang['lpn_guide_map_letters_term']='Lettres, chiffres et touches de zoom';
$ec_lang['lpn_guide_map_letters_def']='<p>W lance <strong>Fenêtre de zoom</strong>, A lance la sélection d\'une zone (appuyer de nouveau sur A passe tour à tour par la fenêtre, le lasso et le polygone), et F dessine une Figure. La touche plus ou égal zoome en avant, et la touche moins zoome en arrière, d\'un cran de molette. Ces touches et les chiffres de 0 à 9 ne font rien sur la carte lorsqu\'une autre touche en fait un raccourci, comme Ctrl+C, ne font rien pendant une saisie dans un champ, et laissent les lettres d\'un menu ouvert à ses lignes. Un chiffre saisi sur une cellule sélectionnée de <strong>Tableaux</strong> écrase la cellule au lieu de choisir un outil.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Les onglets';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Pour ouvrir le volet, cliquez sur le bouton <strong>Panneau inférieur</strong> ou choisissez <strong>Eau</strong>, <strong>Tableaux</strong>. Ses onglets, de gauche à droite, sont <strong>Jonctions</strong>, <strong>Réservoirs</strong>, <strong>Bâches</strong>, <strong>Conduites</strong>, <strong>Pompes</strong>, <strong>Vannes</strong>, Texte, <strong>Clients</strong>, <strong>Figures</strong>, <strong>Paramètres</strong>, <strong>Scénarios</strong>, <strong>Série temporelle</strong>, <strong>Profil</strong>, <strong>Fréquence</strong> et <strong>Bilan des débits</strong>. L\'onglet <strong>Scénarios</strong> est affiché lorsque le <strong>Mode de base</strong> est décoché. La largeur, l\'ordre et la visibilité des colonnes sont conservés dans ce navigateur, non dans le projet.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Sélectionner, saisir et modifier une cellule';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Une cellule est dans l\'un de trois états. Tant qu\'elle est seulement sélectionnée, les touches fléchées passent d\'une cellule à l\'autre, et Ctrl+Z est l\'<strong>Annuler</strong> du projet. Taper un caractère sur une cellule sélectionnée commence une saisie : le texte tapé remplace la valeur, et une touche fléchée la valide et passe à la cellule suivante. F2 ou un double-clic ouvre la cellule pour la modifier : le curseur est dans la valeur, et les touches fléchées le déplacent. Dans une saisie et dans une modification, Ctrl+Z annule la frappe. Échap annule la saisie ou la modification et laisse la cellule sélectionnée.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Remplissage, filtres et scénarios';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D remplit une plage sélectionnée vers le bas à partir de sa ligne du haut, et Ctrl+Entrée la remplit avec la valeur de la cellule active. Les deux laissent de côté la colonne <strong>ID</strong> et les cellules en lecture seule, et un avis indique combien de cellules ont été remplies et combien n\'ont pas été modifiées. Ctrl+Maj+L n\'affiche que les éléments sélectionnés sur la carte. Quand un filtre est actif, Ctrl+A et Ctrl+D n\'agissent que sur les lignes affichées, et une ligne modifiée de sorte qu\'elle ne corresponde plus au filtre reste jusqu\'à ce que le filtre soit appliqué de nouveau.</p><p>Dans un scénario autre que Base, une modification de cellule, Ctrl+D, Ctrl+Entrée et un collage sont enregistrés comme valeurs personnalisées du scénario ouvert.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Ancrage et onglets';
$ec_lang['lpn_guide_bx_dock_def']='<p>Le coin de la barre de titre d\'une boîte propose <strong>Ancrer à gauche de la carte</strong>, <strong>Ancrer à droite de la carte</strong> et <strong>Flottant</strong>, et, une fois la boîte ancrée, <strong>Masquage automatique</strong>. Une boîte ancrée est une colonne à côté de la carte. Avec <strong>Masquage automatique</strong>, c\'est un onglet sur une bande étroite au bord de la carte. L\'onglet ouvre la boîte au survol, après 150 ms avec une souris ou un stylet, ou par un clic ou un toucher. La boîte se replie dans son onglet lorsque le pointeur l\'a quittée et que le focus n\'est pas à l\'intérieur, lorsque vous appuyez n\'importe où en dehors d\'elle, ou lorsque vous appuyez sur Échap. Une boîte repliée est toujours ouverte. Une ligne de menu ou un bouton de la barre d\'outils qui l\'ouvre la fait sortir de son onglet.</p><p>Faire glisser une boîte ancrée par sa barre de titre la rend flottante et désactive le masquage automatique. Les boîtes ancrées d\'un même côté partagent une largeur, et la carte garde au moins 320 px. Les onglets se réordonnent en les faisant glisser ou en appuyant sur Alt+Haut ou Alt+Bas sur un onglet qui a le focus.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Ce dont une boîte se souvient';
$ec_lang['lpn_guide_bx_keep_def']='<p>Chaque boîte conserve dans ce navigateur l\'endroit où elle flotte, sa taille, son état ouvert ou fermé, son côté d\'ancrage, son masquage automatique, sa largeur ancrée et la place de son onglet. <strong>Propriétés</strong>, <strong>Analyse de criticité</strong>, <strong>Mise à l\'échelle des demandes</strong> et <strong>Calage</strong> ne conservent que leur côté d\'ancrage, leur masquage automatique, la place de leur onglet et leur état ouvert ; l\'endroit où elles flottent ne dure que le temps d\'un chargement de page. Un navigateur sans disposition enregistrée commence avec certaines boîtes ancrées en onglets, et rien n\'est enregistré tant qu\'une boîte n\'est pas modifiée.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Sur un téléphone';
$ec_lang['lpn_guide_bx_phone_def']='<p>À 640 px ou moins de largeur, une boîte ancrée est toujours un onglet à masquage automatique, et elle s\'ouvre comme un panneau sur la carte. Rien n\'est épinglé. Une boîte qui n\'est pas ancrée remplit la fenêtre.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Ce qui est demandé à chaque jonction';
$ec_lang['lpn_guide_ff_asks_def']='<p>Chaque jonction testée subit deux tests, sur une copie du réseau au pas de temps affiché et dans le scénario ouvert. Le premier demande quel débit la jonction peut fournir tout en maintenant la pression résiduelle. Un débit est prélevé à la jonction, et des résolutions répétées le cernent, jusqu\'à un plafond égal à 10000 gpm. Une jonction qui maintient encore la pression résiduelle au plafond est signalée comme fournissant plus que le plafond. Le second test, la vérification de conception, prélève le débit requis à la jonction et demande si une autre jonction de son périmètre tombe sous la <strong>Pression minimale admise dans le réseau</strong>, ou si une conduite de son périmètre dépasse la <strong>Vitesse maximale admise</strong>. La vérification de conception n\'est pas faite lorsque son périmètre est <strong>Aucune vérification</strong>.</p><p>Une jonction qui a sa propre propriété <strong>Débit d\'incendie requis</strong> est testée avec cette valeur, et toute autre jonction avec la valeur de la boîte.</p>';
$ec_lang['lpn_guide_ff_result_term']='Lire les résultats';
$ec_lang['lpn_guide_ff_result_def']='<p>Le résumé compte les jonctions qui ont satisfait toutes les vérifications, les jonctions qui ont échoué au débit d\'incendie et les jonctions qui ont affecté le reste du système. Le tableau liste, pour chaque jonction testée, la <strong>Pression statique</strong> avant tout prélèvement de débit d\'incendie, le <strong>Débit requis</strong>, la <strong>Pression au débit requis</strong>, le <strong>Débit disponible</strong>, la <strong>Résiduelle maintenue</strong>, le <strong>Pire effet</strong> et la <strong>Limite de conception</strong> de la vérification de conception, le nombre de <strong>Calculs</strong>, c\'est-à-dire le nombre de résolutions du réseau entier, et les <strong>Modes de défaillance</strong>. Une cellule sans nombre affiche un tiret, jamais un zéro. Une jonction qui n\'a pas pu être résolue affiche sa raison à la place des nombres. Le tableau imprime au plus 200 jonctions et indique combien il n\'en a pas imprimé.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Anneaux, Arrêter, et une seule analyse à la fois';
$ec_lang['lpn_guide_ff_marks_def']='<p>Après un calcul, le cercle de chaque jonction testée est entouré sur la carte selon son résultat, et les contours diffèrent par le motif de tirets autant que par la couleur. Choisissez <strong>Jonctions sélectionnées</strong> pour ne tester que les jonctions sélectionnées sur la carte ; tout le reste de ce qui est sélectionné est compté et non testé. <strong>Arrêter</strong> met fin à un calcul et conserve les jonctions déjà terminées. Une seule des analyses de débit d\'incendie, de criticité et de mise à l\'échelle des demandes s\'exécute à la fois.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Ouvrez l\'exemple Net1, choisissez <strong>Eau</strong>, <strong>Analyser</strong>, <strong>Débit d\'incendie…</strong>, et cliquez sur <strong>Lancer</strong> avec la boîte telle qu\'elle s\'ouvre. Le pas de temps est 0:00, et le calcul résout le réseau entier 135 fois. Huit des neuf jonctions satisfont toutes les vérifications. La jonction N32 échoue au débit d\'incendie : sa pression statique est de 111 psi, il ne reste que 1.19 psi au débit requis de 1000 gpm, et son débit disponible est de 892 gpm. La jonction N31 peut fournir 1339 gpm, et la jonction N12 plus de 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Ce que fait chaque cas';
$ec_lang['lpn_guide_cr_case_def']='<p>Pour chaque liaison du périmètre, la liaison est rendue inactive sur une copie du réseau, et la copie est résolue au pas de temps affiché dans le scénario ouvert. Un calcul est une résolution pour chaque liaison et une de plus sans rien de coupé. Une jonction qui n\'a plus de chemin ouvert vers un réservoir ou une bâche est isolée : elle est retirée avant la résolution, et sa demande est comptée dans <strong>Demande non desservie</strong>. Une bâche n\'est pas une source. Une liaison dont la perte laisse une jonction ayant une demande sans chemin ouvert vers un réservoir ou une jonction d\'alimentation (une jonction à demande négative) est jugée en échec, quelles que soient les pressions, et ces jonctions sont listées dans la colonne des jonctions isolées après les mots « sans alimentation » ; une jonction d\'alimentation elle-même isolée y est aussi listée. Sur toute la simulation, une bâche alimente jusqu\'à ce qu\'elle se vide, ce que signale la colonne bâche vide, de sorte qu\'une jonction alimentée uniquement par une bâche n\'est pas listée comme laissée sans alimentation. Parmi les jonctions encore raccordées, <strong>Jonctions sous le minimum</strong> liste celles dont la pression tombe sous la <strong>Pression minimale admise</strong>. Une jonction qui est déjà sous ce seuil sans rien de coupé n\'est comptée contre aucune liaison, et le résumé indique combien il y en a. La <strong>Pression minimale admise</strong> est le même paramètre que la boîte <strong>Pression minimale admise dans le réseau</strong> de l\'analyse <strong>Débit d\'incendie</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Bouts de réseau, et la liste';
$ec_lang['lpn_guide_cr_dead_def']='<p>Une liaison de bout de réseau est une liaison dont le retrait isole des jonctions qui ne sont accessibles que par elle. Tout ce qui se trouve au-delà est sa perte ; si <strong>Ignorer les bouts de réseau</strong> est coché, la liaison n\'est donc pas résolue, et le résumé indique combien ont été ignorées. La liste montre, pour chaque liaison, la <strong>Demande non desservie</strong>, les <strong>Jonctions isolées</strong> et les <strong>Jonctions sous le minimum</strong>, chacune avec le nombre et les cinq premiers ID, et un clic sur un ID y mène sur la carte. Les liaisons qui coûtent quelque chose au système sont listées en premier jusqu\'à ce qu\'on clique sur un titre de colonne pour trier, et le résumé les compte par rapport au nombre de liaisons testées. Choisissez <strong>Liaisons sélectionnées</strong> pour ne rompre que les liaisons sélectionnées sur la carte.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Ouvrez l\'exemple Net1, choisissez <strong>Eau</strong>, <strong>Analyser</strong>, <strong>Analyse de criticité…</strong>, saisissez 116 pour <strong>Pression minimale admise</strong>, et cliquez sur <strong>Lancer</strong>. Le pas de temps est 0:00, et le calcul résout le réseau entier 14 fois. L9 (la pompe) et L10 ne laissent que la bâche pour alimenter le réseau, de sorte que chacune est jugée en échec et liste les jonctions comme laissées sans alimentation. Quatre des 13 liaisons font tomber une jonction sous 116 psi lorsqu\'elles sont hors service : L9 (N10, N11 et N21), L10 (N11 et N21), L111 (N21 et N22) et L112 (N21 et N22). Deux jonctions sont déjà sous 116 psi sans rien de coupé et ne sont pas comptées. Comme Net1 est maillé, la perte d\'une liaison n\'isole jamais une jonction.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Lancer</strong> multiplie les demandes aux jonctions choisies par le <strong>Facteur d\'échelle de la demande</strong>, sur une copie du réseau au pas de temps affiché et dans le scénario ouvert. Il fait deux résolutions, l\'une avec les demandes telles qu\'elles sont et l\'autre mise à l\'échelle. Le résultat liste les <strong>Pressions les plus basses</strong> et les <strong>Vitesses les plus élevées</strong>, chacune avec la valeur <strong>Mis à l\'échelle</strong> à côté de la valeur <strong>Sans échelle</strong>, qui est celle que la carte affiche. Chaque liste compte dix lignes, et la boîte indique combien de liaisons elle n\'affiche pas. Le <strong>Facteur d\'échelle de la demande</strong> s\'applique en plus du multiplicateur de demande du scénario ouvert, et n\'est jamais enregistré dans le projet.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Rechercher</strong> explore les facteurs d\'échelle de la demande de 0 à 20, au 0,01 le plus proche, pour trouver le plus grand pour lequel chaque jonction choisie garde au moins la <strong>Pression minimale admise</strong>. Il indique le facteur et la pression la plus basse à ce facteur, ainsi que la même chose pour le pas suivant, où la pression tombe pour la première fois sous la limite. Si les demandes telles que saisies laissent déjà une jonction sous la limite, la réponse est marquée d\'un signe d\'avertissement. Si chaque jonction respecte la limite à 20, la réponse le dit. <strong>Arrêter</strong> met fin à une recherche sans réponse. La <strong>Pression minimale admise</strong> est le même paramètre que la boîte <strong>Pression minimale admise dans le réseau</strong> de l\'analyse <strong>Débit d\'incendie</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Jonctions, et pas de temps';
$ec_lang['lpn_guide_ds_scope_def']='<p>Avec <strong>Jonctions sélectionnées</strong>, seules les jonctions sélectionnées sur la carte sont mises à l\'échelle et vérifiées. Les autres jonctions restent telles quelles, et celles qui tombent sous la limite sont listées sans limiter la réponse. Seul le pas de temps affiché est mis à l\'échelle, et les niveaux et les états en sont tirés. Pour tester la pointe, amenez l\'horloge à la demande de pointe avant de lancer.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Ouvrez l\'exemple Net1 et choisissez <strong>Eau</strong>, <strong>Analyser</strong>, <strong>Mise à l\'échelle des demandes…</strong>. Au pas de temps 0:00, cliquez sur <strong>Rechercher</strong> avec la boîte telle qu\'elle s\'ouvre. Chaque jonction garde au moins 20 psi jusqu\'à un facteur d\'échelle de la demande de 5.76, où la pression la plus basse est de 20.11 psi à la jonction N32. À 5.77, elle est de 19.8 psi, et la recherche a demandé 13 résolutions. Saisissez 3 pour <strong>Facteur d\'échelle de la demande</strong> et cliquez sur <strong>Lancer</strong> : la jonction N32 passe de 111 psi, sans échelle, à 85.99 psi, et la liaison L112 passe de 0.535 ft/sec à 3.13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Lire le rapport';
$ec_lang['lpn_guide_en_read_def']='<p>Choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Énergie des pompes</strong>. Le rapport intègre la puissance de chaque pompe sur la dernière simulation en période prolongée ; il exige donc une <strong>Durée totale de simulation</strong> supérieure à 0 et un calcul. Pour chaque pompe, il liste le <strong>% du calcul</strong>, le Rend., les <strong>kW moy.</strong>, les <strong>kW de pointe</strong>, les kWh et le <strong>Coût</strong>. Les <strong>kW moy.</strong> sont la moyenne pendant que la pompe fonctionnait, non sur les périodes d\'arrêt. Sous le tableau figurent l\'<strong>Énergie consommée</strong>, le <strong>Coût de l\'énergie</strong>, la <strong>Puissance de pointe</strong>, le <strong>Coût de la pointe</strong> et le <strong>Coût total</strong>. Un réseau sans pompe n\'a rien à rapporter.</p>';
$ec_lang['lpn_guide_en_set_term']='Ce qui détermine les nombres';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Paramètres</strong>, <strong>Énergie</strong> contient le <strong>Rendement de pompe (pourcentage)</strong>, utilisé pour toute pompe sans courbe de rendement, le <strong>Prix de l\'énergie</strong> pour un kilowattheure, une <strong>Courbe de modulation du prix</strong> qui multiplie le prix à chaque pas de la courbe de modulation, la <strong>Prime de pointe</strong> par kW, et un texte <strong>Devise</strong> qui s\'imprime à côté des coûts et ne convertit pas les coûts. Une pompe peut avoir dans les <strong>Propriétés</strong> son propre prix, sa propre courbe de modulation du prix et sa propre courbe de rendement. Les prix, la courbe de modulation, la prime de pointe, le <strong>Rendement de pompe (pourcentage)</strong> et les valeurs propres à une pompe sont dans la catégorie <strong>Coût énergétique</strong> ; un scénario peut donc les personnaliser. Lorsqu\'aucun prix n\'est indiqué, ou que le prix est zéro, chaque coût est zéro et le rapport le dit. L\'application ne suggère aucun prix.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Ouvrez l\'exemple Net1, dont la durée totale de simulation est de 24:00, et calculez. Choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Énergie des pompes</strong>. La pompe L9 fonctionne pendant 65.71 % du calcul à un rendement de 75 %, et consomme 96.22 kW en moyenne, 96.71 kW à la pointe et 1518 kWh. Aucun prix n\'est indiqué, donc le coût est 0 et le rapport le dit. Saisissez 0.12 pour <strong>Prix de l\'énergie</strong> dans <strong>Paramètres</strong>, <strong>Énergie</strong>, et calculez de nouveau : le coût de L9 est 182, le <strong>Coût total</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Ce qu\'est le tracé';
$ec_lang['lpn_guide_ct_what_def']='<p>Choisissez <strong>Eau</strong>, <strong>Graphiques</strong>, <strong>Courbes de niveau</strong>. La ligne coche <strong>Afficher le tracé</strong> dans le scénario ouvert et ouvre la boîte ; le tracé est dessiné avec le <strong>Remplissage</strong> et les courbes de niveau tels que la boîte les règle, soit, pour un nouveau projet, un remplissage en dégradé avec des lignes étiquetées. Le tracé étend les couleurs des nœuds le long des conduites et, de part et d\'autre, jusqu\'à un multiple fixé de la longueur médiane des conduites, en s\'estompant sur la partie extérieure. Sa propriété est celle choisie dans <strong>Colorer les nœuds selon</strong>, sous <strong>Paramètres</strong>, <strong>Visualisation</strong>, <strong>Couleurs des nœuds</strong> ; avec <strong>Aucune couleur</strong>, il n\'y a rien à tracer, et la boîte le dit. Il ne colore pas à travers les pompes, les vannes ou les liaisons fermées. La ligne sous la légende des couleurs indique combien de nœuds et de conduites le tracé utilise, la zone d\'influence de part et d\'autre des conduites et l\'intervalle des lignes. Avec trop peu de nœuds, elle le dit.</p>';
$ec_lang['lpn_guide_ct_box_term']='La boîte';
$ec_lang['lpn_guide_ct_box_def']='<p>La première ligne de la boîte indique Utilise les réglages « <strong>Couleurs des nœuds</strong> » du projet, et <strong>Couleurs des nœuds</strong> est un lien qui ouvre <strong>Paramètres</strong> à <strong>Visualisation</strong>, <strong>Couleurs des nœuds</strong>. Le tracé étend la propriété de nœud choisie dans <strong>Colorer les nœuds selon</strong>, avec la <strong>Palette de couleurs</strong>, tous deux situés à cet endroit ; la boîte n\'a ni propriété ni palette propres, et une modification dans <strong>Paramètres</strong> se voit aussitôt dans le tracé. Avec <strong>Aucune couleur</strong> choisi, une deuxième ligne indique qu\'il n\'y a rien à tracer, rien n\'est dessiné, et le tracé revient lorsqu\'une propriété est de nouveau choisie. <strong>Afficher le tracé</strong> dessine ou masque le tracé et ne modifie rien d\'autre : lorsqu\'il est décoché, le <strong>Remplissage</strong>, les <strong>Courbes de niveau</strong>, les <strong>Étiquettes</strong> et les autres réglages gardent leurs valeurs et sont sans effet, et lorsqu\'il est coché ils agissent tels que réglés ; les couleurs des nœuds restent dans les deux cas. La boîte contient le <strong>Remplissage</strong> (<strong>Aucun</strong>, <strong>Dégradé</strong> ou <strong>Bandes</strong>, qui peint chaque classe d\'une teinte uniforme), l\'<strong>Opacité du remplissage</strong>, la <strong>Zone d\'influence (× longueur médiane des conduites)</strong> et les <strong>Courbes de niveau</strong>, avec leur <strong>Intervalle</strong> et leurs <strong>Étiquettes</strong>. Dans un projet placé sur la Terre, la boîte peut aussi tirer le terrain entre les nœuds du MNT Mapbox, une fois que le visiteur accepte d\'envoyer les numéros de tuiles de la zone du réseau. Ces réglages sont enregistrés avec le projet et peuvent être remplacés par un scénario. Le tracé ne modifie que l\'affichage, non le réseau.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Ouvrez l\'exemple Net1, choisissez <strong>Paramètres</strong>, <strong>Visualisation</strong>, <strong>Couleurs des nœuds</strong>, et sous <strong>Colorer les nœuds selon</strong> choisissez <strong>Pression</strong>. Choisissez ensuite <strong>Eau</strong>, <strong>Graphiques</strong>, <strong>Courbes de niveau</strong>. Le tracé des courbes de niveau montre la pression, et la ligne sous la légende des couleurs indique 9 nœuds, 11 conduites, une zone d\'influence de 2.5 fois la longueur médiane des conduites de part et d\'autre, et des lignes tous les 5 psi. La pompe, la liaison 9, n\'est pas l\'une des 11 conduites. Les nœuds gardent leurs couleurs après que <strong>Afficher le tracé</strong> a été décoché, et le <strong>Remplissage</strong> et les courbes de niveau gardent leurs réglages pour le moment où il sera coché de nouveau.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Ce que contient le rapport';
$ec_lang['lpn_guide_rr_what_def']='<p>Choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Calcul</strong>. Le <strong>Calcul : rapport</strong> est le rapport imprimé d\'un calcul, dans la présentation et le vocabulaire du rapport EPANET. La ligne est grisée tant que le réseau n\'a pas été calculé. L\'un ou l\'autre solveur l\'écrit, pour un instant unique ou pour une simulation en période étendue, et son en-tête indique le solveur utilisé. Il commence par cet en-tête et le nom du réseau, puis compte les jonctions, les réservoirs, les bâches, les conduites, les pompes et les vannes, puis indique les options d\'analyse, puis liste l\'état hydraulique du calcul avec ses avertissements. Le bouton Copier copie le texte.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Ouvrez l\'exemple Net1, qui a déjà été calculé, et choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Calcul</strong>. Le résumé compte 9 jonctions, 1 réservoir, 1 bâche, 12 conduites, 1 pompe et 0 vanne. La formule de perte de charge est Hazen-Williams, le pas de temps hydraulique est de 1.00 h et la durée totale est de 24.00 h.</p>';
$ec_lang['lpn_guide_st_what_term']='Ce qui est listé';
$ec_lang['lpn_guide_st_what_def']='<p>Choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Changements d\'état</strong>. Chaque ligne donne l\'heure d\'un changement et le changement : une pompe, une vanne ou une conduite maintenant ouverte ou maintenant fermée, ou une bâche maintenant en remplissage, en vidange, pleine ou vide. Un pas de temps qui n\'a pas pleinement convergé est aussi listé. La liste suit l\'ordre du temps et ne contient que des changements, non chaque pas. Elle est tirée de la même simulation en période prolongée que le volet <strong>Tableaux</strong> et le <strong>Rapport complet</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Ouvrez l\'exemple Net1 et choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Changements d\'état</strong>. La bâche N2 est maintenant en remplissage à 1:00, en vidange à 11:00, en remplissage à 16:00 et en vidange à 22:00. La pompe L9 est maintenant fermée à 10:00, maintenant ouverte à 15:00 et maintenant fermée à 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Complet</strong>. Le tableau a une ligne pour chaque nœud et chaque liaison à chaque pas de temps du rapport, dans les unités du volet <strong>Tableaux</strong>. Ses colonnes sont <strong>Type</strong>, <strong>ID</strong>, <strong>Demande</strong>, <strong>Charge</strong>, <strong>Pression</strong>, <strong>Concentration de chlore</strong>, <strong>Débit</strong>, <strong>Vitesse</strong>, <strong>Perte de charge</strong>, <strong>Charge de la pompe</strong> et <strong>État</strong>, et une cellule est vide là où l\'élément n\'a pas cette grandeur. La liste <strong>Pas de temps</strong> choisit le pas affiché, et <strong>Télécharger le CSV</strong>, <strong>Copier le HTML</strong> et <strong>Imprimer le rapport</strong> portent chaque pas. Sans simulation en période étendue, le tableau affiche la solution actuelle à un seul instant.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Ouvrez l\'exemple Net1 et choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Complet</strong>. Les 24 éléments sont listés à 25 pas de rapport, de 0:00 à 24:00, soit 600 lignes. À 0:00, la jonction 11 a une demande de 150 gpm, une charge de 985.23 ft H2O et une pression de 119.26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Ce que le rapport compare';
$ec_lang['lpn_guide_cal_what_def']='<p>Choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Calage</strong>. La liste <strong>Paramètre</strong> choisit ce que le fichier mesure : <strong>Demande</strong>, <strong>Charge</strong>, <strong>Pression</strong>, <strong>Concentration de chlore</strong>, <strong>Débit</strong> ou <strong>Vitesse</strong>. Un fichier est conservé pour chaque paramètre, et le bouton <strong>Charger un fichier de calage…</strong> ouvre un sélecteur de fichier. Le rapport a trois pages. <strong>Statistiques</strong> donne, pour chaque emplacement, le nombre d\'observations, la moyenne observée, la moyenne calculée, l\'erreur moyenne et l\'<strong>Erreur RMS</strong>, puis une ligne <strong>Réseau</strong> pour tous les emplacements ensemble et la corrélation entre les moyennes. <strong>Graphique de corrélation</strong> place chaque mesure à sa valeur observée en abscisse et à sa valeur calculée en ordonnée, avec une diagonale là où les deux concordent. <strong>Comparaisons des moyennes</strong> trace les moyennes observée et calculée sous forme d\'une paire de barres pour chaque emplacement.</p><p>La valeur calculée est lue dans la simulation en période prolongée, et une mesure située entre deux pas de rapport est comparée à la valeur interpolée entre eux. Une mesure en dehors des heures rapportées par le calcul est ignorée et comptée. Avec une solution à un seul instant, chaque mesure est comparée à ce seul résultat, quelle que soit l\'heure donnée par le fichier. Le rapport se remplit une fois le réseau calculé.</p>';
$ec_lang['lpn_guide_cal_file_term']='Le fichier de calage';
$ec_lang['lpn_guide_cal_file_def']='<p>Un fichier texte avec, sur chaque ligne, un ID d\'emplacement, une heure et une valeur mesurée. L\'heure se compte à partir du début de la simulation, en heures décimales ou en heures:minutes. Un point-virgule commence un commentaire. Une ligne qui ne contient qu\'une heure et une valeur appartient à l\'emplacement situé au-dessus. Les valeurs sont lues dans les unités du projet, et le rapport indique l\'unité. Un emplacement qui n\'est pas dans le réseau est listé et ses mesures sont comptées comme ignorées, une ligne illisible est listée par son numéro de ligne, et le reste du fichier est utilisé. Un fichier est conservé en mémoire pour le projet ouvert et pour ce chargement de page seulement. Il n\'est enregistré ni avec le projet ni sur cet appareil. Lorsque le graphique <strong>Série temporelle</strong> affiche la même grandeur, les valeurs mesurées y sont tracées sous forme d\'anneaux.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Ouvrez l\'exemple Net1, calculez-le et choisissez <strong>Eau</strong>, <strong>Rapports</strong>, <strong>Calage</strong>. Avec <strong>Pression</strong> choisie, chargez un fichier qui donne la jonction 11 à 118.5 psi à 0:00 et à 121.0 psi à 12:00, la jonction 31 à 110.2 psi à 6:00 et à 108.7 psi à 18:00, et la jonction 99 à 50 psi à 0:00, suivies d\'une ligne qui n\'est pas une donnée. Le rapport indique que le fichier contient 5 mesures en 3 emplacements, nomme la jonction 99 comme absente du réseau avec 1 mesure ignorée, et liste la ligne illisible. <strong>Statistiques</strong> montre la jonction 11 avec 2 observations, une moyenne observée de 119.75 psi, une moyenne calculée de 116.53 psi, une erreur moyenne de 3.98 et une <strong>Erreur RMS</strong> de 5.12. La jonction 31 a 109.45, 118.71, 9.26 et 9.79. La ligne <strong>Réseau</strong> a 4 observations, une erreur moyenne de 6.62 et une <strong>Erreur RMS</strong> de 7.81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Utilisation du manuel';
$ec_lang['lpn_guide_keys_term']='Raccourcis clavier du manuel';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Ouvrir le manuel au bouton de la barre d\'outils ou à la ligne de menu qui est sous le pointeur ou qui a le focus. Ailleurs, l\'ouvrir avec le champ de recherche sélectionné. La touche ne l\'ouvre pas pendant une saisie dans un champ ni tant qu\'une question est ouverte.</td></tr><tr><td>F1</td><td>Ouvrir le manuel à l\'entrée de la boîte qui a le focus.</td></tr><tr><td>Ctrl+K</td><td>Ouvrir le manuel avec le champ de recherche sélectionné et tout texte sélectionné, jusqu\'à 80 caractères, dedans. Elle remplace le Ctrl+K du navigateur, sauf tant qu\'une question est ouverte, auquel cas le manuel n\'est pas ouvert.</td></tr><tr><td>/</td><td>Sélectionner le champ de recherche lorsque le manuel a le focus.</td></tr><tr><td>Échap</td><td>Lorsque le manuel a le focus, le fermer et rendre le focus à l\'endroit où il était.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Recherche, liens, et ce dont la page se souvient';
$ec_lang['lpn_guide_use_def']='<p>La recherche ignore les majuscules et les accents et liste les lignes et les entrées qui contiennent le texte saisi. Choisir une ligne indique où se trouve cette commande. Cela ne l\'exécute jamais. Sur un téléphone, où la barre d\'outils est repliée, une ligne de barre d\'outils ouvre la ligne de menu qui fait la même chose.</p><p>L\'adresse de la page suit l\'entrée lue, comme dans <code>Looped-Network.php#guide</code>, et peut donc être copiée comme lien vers cette entrée. Fermer le manuel l\'efface. Le manuel retient dans ce navigateur s\'il était ouvert, sa position et sa taille, et si sa liste de contenu est masquée. Sur un téléphone, la liste de contenu commence masquée.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Aussi dans {menu}';
$ec_lang['lpn_guide_how_popup']='Les Propriétés s\'ouvrent lorsque vous sélectionnez un élément ou un Texte.';
$ec_lang['lpn_guide_not_shown']='Cette commande n\'est pas affichée à l\'écran pour le moment.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Tableaux';
$ec_lang['lpn_hotkeys_map_heading']='Carte';
$ec_lang['lpn_hotkeys_map_term']='Raccourcis clavier de la carte';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 ou Esc</td><td>Sélectionner.</td></tr><tr><td>2</td><td>Ajouter une jonction.</td></tr><tr><td>3</td><td>Ajouter un réservoir.</td></tr><tr><td>4</td><td>Ajouter une bâche.</td></tr><tr><td>5</td><td>Ajouter une conduite.</td></tr><tr><td>6</td><td>Ajouter une pompe.</td></tr><tr><td>7</td><td>Ajouter une vanne.</td></tr><tr><td>8</td><td>Ajouter un client.</td></tr><tr><td>9</td><td>Ajouter du texte.</td></tr><tr><td>Delete</td><td>Supprimer la sélection.</td></tr><tr><td>Ctrl+Z</td><td>Annuler la dernière modification.</td></tr><tr><td>+ ou =</td><td>Zoom avant.</td></tr><tr><td>-</td><td>Zoom arrière.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Fenêtre de zoom</strong> : faites glisser un rectangle sur la carte pour zoomer sur cette zone.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Menus';
$ec_lang['lpn_hotkeys_menu_term']='Raccourcis clavier des menus';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Maj+lettre</td><td>Ouvrir le menu portant cette lettre, puis appuyer sur la lettre d\'une ligne pour la choisir. Les lettres s\'affichent pendant que vous utilisez le clavier. Sur Mac, utilisez Ctrl+Option.</td></tr><tr><td>F10</td><td>Aller à la barre de menus.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Capture d\'écran';
$ec_lang['lpn_hotkeys_snip_term']='Raccourcis clavier de la capture d\'écran';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Découper, tant que <strong>Capture d\'écran</strong> est ouverte.</td></tr><tr><td>E</td><td>Gomme, dans la vue d\'annotation.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Annuler</strong> et rétablir, dans la vue d\'annotation.</td></tr><tr><td>Échap</td><td><strong>Annuler</strong> une découpe, ou quitter la gomme. Dans la vue d\'annotation, la fermer quand rien n\'est dessiné.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Quelque chose ne va pas ici ?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Masqué';
$ec_lang['lpn_msglog_unhide']='Afficher';
$ec_lang['lpn_status_hidden_tip']='Afficher de nouveau sur la carte le message masqué.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Signaler une erreur sur cette page. Une boîte s\'ouvre pour choisir le problème, ajouter un commentaire et saisir une adresse courriel si une réponse est souhaitée. Tous les champs sont facultatifs, et rien n\'est envoyé tant que vous n\'appuyez pas sur Envoyer.';
$ec_lang['lpn_wrong_thanks']='Merci. Votre signalement a été reçu.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Messages prédéfinis (facultatif). Rien n\'est envoyé tant que vous n\'appuyez pas sur Envoyer.';
$ec_lang['lpn_fb_pick_numbers']='Les chiffres semblent erronés';
$ec_lang['lpn_fb_pick_broken']='Quelque chose n\'a pas fonctionné';
$ec_lang['lpn_fb_pick_wording']='La formulation ou la traduction est erronée';
$ec_lang['lpn_fb_pick_confusing']='Ce n\'est pas clair';
$ec_lang['lpn_fb_comment']='Commentaires (facultatif)';
$ec_lang['lpn_fb_email']='Courriel (facultatif, seulement si vous souhaitez une réponse)';
$ec_lang['lpn_fb_sends']='Ce qui est envoyé : le nom de cette page, votre langue, la version du site, le code du message affiché sur la carte, s\'il y en a un, et ce que vous avez choisi ou saisi. Jamais votre dessin ni votre réseau. Votre adresse courriel sert uniquement à vous répondre.';
$ec_lang['lpn_fb_send']='Envoyer';
$ec_lang['lpn_fb_sending']='Envoi en cours…';
$ec_lang['lpn_fb_failed']='Le message n\'est pas parvenu. Ce que vous avez écrit est toujours là ; vous pouvez réessayer.';
$ec_lang['lpn_fb_bad_email']='Cette adresse courriel semble incorrecte. Corrigez-la ou laissez le champ vide.';
$ec_lang['lpn_fb_busy']='Trop de messages sont arrivés ces dernières minutes. Ce que vous avez écrit est toujours là ; vous pouvez réessayer plus tard.';
$ec_lang['lpn_status_example_opened']='{name} ouvert comme copie. Enregistrez-la avec Fichier, Enregistrer sous.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Cette page n\'a pas pu déterminer la taille de la zone de dessin ; la carte affiche donc la dernière vue qu\'elle a pu calculer. Redimensionner la fenêtre la fait réessayer. Si cela persiste, une extension de navigateur qui bloque les mesures de page en est généralement la cause.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, scénarios et contrôles, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Quatre scénarios sous Base, la journée moyenne : Jour max (multiplicateur de demande 1,5) et Heure de pointe (2,25), chacun avec un enfant Rupture de conduite principale. Un exemple EPANET fictif avec du chlore, 1 réservoir, 1 bâche, 1 pompe et deux contrôles à règles. Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, scénarios et contrôles, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Quatre scénarios sous Base, la journée moyenne : Jour max (multiplicateur de demande 1,5) et Heure de pointe (2,25), chacun avec un enfant Rupture de conduite principale. Un exemple EPANET fictif avec du chlore, 1 réservoir, 1 bâche, 1 pompe et deux contrôles à règles. Litres par seconde, avec mètres et millimètres.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='Un exemple EPANET à Branford, dans le Connecticut, converti à partir de gallons par minute, de pieds et de pouces : 35 jonctions et 1 bâche, sans réservoir, sans pompe et sans vanne, sur environ 2 km par 4 km. Du fluorure, une substance non réactive, entre par une seule source. Litres par seconde, avec mètres et millimètres.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='Un exemple EPANET à Branford, dans le Connecticut : 35 jonctions et 1 bâche, sans réservoir, sans pompe et sans vanne, sur environ 1 mile par 2 miles. Du fluorure, une substance non réactive, entre par une seule source. Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='Un exemple EPANET à Novato, en Californie, converti à partir de gallons par minute, de pieds et de pouces, avec la carte du monde en arrière-plan : 92 jonctions, 3 bâches et 2 réservoirs, sans vanne, sur environ 8 km de côté. Une simulation en période étendue de 24 heures, avec un traçage de la source depuis le lac (Lake). Litres par seconde, avec mètres et millimètres.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='Un exemple EPANET à Novato, en Californie, avec la carte du monde en arrière-plan : 92 jonctions, 3 bâches et 2 réservoirs, sans vanne, sur environ 5 miles de côté. Une simulation en période étendue de 24 heures, avec un traçage de la source depuis le lac (Lake). Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Image de fond, non géoréférencée. 17 jonctions, 1 réservoir et 1 pompe. Un site commercial résolu pour le débit d\'incendie en plus de la demande du jour de pointe, à un instant donné, dessiné sur un plan de site. Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_tool_undo']='Annuler';
$ec_lang['lpn_confirm_example']='Ceci ajoute l\'exemple au réseau que vous avez déjà. Continuer ?';
$ec_lang['lpn_field_diameter']='Diamètre';
$ec_lang['lpn_demand_tip']='Débits prélevés du réseau à ce nœud. Saisissez un nombre négatif pour un débit injecté dans le réseau ici.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Valeurs ({n}) qui signifient désormais {unit}. Rien n\'a été réécrit.';
$ec_lang['lpn_status_converted']='Valeurs ({n}) réécrites en {unit}.';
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
$ec_lang['lpn_units_length']='Longueur';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Coordonnées cartographiques';
$ec_lang['lpn_units_mapcoords_deg']='degrés';
$ec_lang['lpn_units_usft']='pied américain d\'arpentage';
$ec_lang['lpn_units_elevhead']='Cote et charge';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Gradient de perte de charge';
$ec_lang['lpn_result_gradient_tip']='Perte de charge divisée par la longueur de la conduite. Sert à comparer des conduites de longueurs différentes à une même limite de conception.';
$ec_lang['lpn_result_water_age']='Âge de l\'eau';
$ec_lang['lpn_result_water_age_tip']='Temps que l\'eau parvenant en ce point a passé dans le système. Là où des débits se rejoignent, le nombre est la moyenne des âges arrivants, pondérée par le débit. Dans une bâche, c\'est l\'âge moyen de l\'eau contenue ; une bâche qui se renouvelle lentement contient donc généralement l\'eau la plus ancienne d\'un réseau. Il n\'existe pas de limite réglementaire à laquelle le comparer ; évaluez-le donc par rapport aux conditions du système modélisé.';
$ec_lang['lpn_result_source_share']='Part de la source';
$ec_lang['lpn_result_source_share_tip']='Part de l\'eau parvenant en ce point qui provient du nœud de traçage. C\'est ce que rapporte l\'analyse de traçage de la source.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Âge moyen de l\'eau';
$ec_lang['lpn_result_avg_source_share']='Part moyenne de la source';
$ec_lang['lpn_result_avg_concentration']='Concentration moyenne';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Facteur de frottement';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Taux de réaction';
$ec_lang['lpn_result_status']='État';
$ec_lang['lpn_result_status_open']='Ouvert';
$ec_lang['lpn_result_status_closed']='Fermé';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Énergie potentielle de l\'eau à ce nœud, exprimée comme une hauteur de colonne d\'eau. C\'est une hauteur absolue, alors que la pression est une mesure manométrique.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Profondeur d\'eau';
$ec_lang['lpn_result_depth_tip']='Profondeur d\'eau dans la bâche à l\'instant affiché, mesurée à partir du fond de la bâche : la charge moins la cote de la bâche.';
$ec_lang['lpn_result_tank_volume']='Volume disponible';
$ec_lang['lpn_result_tank_volume_tip']='Volume d\'eau au-dessus de la profondeur d\'eau minimale ; il est donc nul à cette hauteur. Le volume de bâche d\'EPANET comprend aussi l\'eau sous la profondeur d\'eau minimale, qui compte encore pour le mélange et l\'âge de l\'eau ; la cote de la bâche reste donc au fond de la bâche.';
$ec_lang['lpn_result_pressure']='Pression';
$ec_lang['lpn_result_flow']='Débit';
$ec_lang['lpn_result_velocity']='Vitesse';
$ec_lang['lpn_result_headloss']='Perte de charge';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Réinitialise uniquement les paramètres de ce projet. Votre dessin et vos autres projets ne sont pas modifiés. Pour réutiliser vos paramètres favoris, enregistrez un fichier de projet ne contenant que les paramètres.';
$ec_lang['lpn_reset_all_tip']='Supprime tous les projets, toutes les images de fond, tous les paramètres et vos choix d\'unités, puis recharge la page exactement comme la voit un nouveau visiteur. C\'est la seule réinitialisation qui efface tout.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Ce calculateur enregistre les unités du projet et les valeurs saisies telles quelles, mais il convertissait autrefois les nombres en unités SI pour les enregistrer. Ce projet a été enregistré avant ce changement : ses nombres ont donc été enregistrés en unités SI. Faut-il les convertir une dernière fois vers les unités actuelles ? Pour vous permettre de vérifier, voici quelques diamètres qui seront convertis. Les valeurs avant et après sont indiquées :';
$ec_lang['lpn_v2_restore_yes']='Convertir';
$ec_lang['lpn_v2_restore_never']='Non. Ne plus me le demander.';
$ec_lang['lpn_v2_restore_no']='Fermer pour que je vérifie d\'abord les unités actuelles';
$ec_lang['lpn_storage_too_new']='Ce projet a été enregistré par une version plus récente de la page, il ne peut donc pas être ouvert ici.';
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
$ec_lang['lpn_tool_file']='Fichier';
$ec_lang['lpn_menu_edit']='Édition';
$ec_lang['lpn_menu_insert']='Insertion';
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
$ec_lang['lpn_menu_map']='Carte';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Afficher le fond de carte';
$ec_lang['lpn_basemap_satellite_show']='Afficher les images satellite';
$ec_lang['lpn_basemap_topo_show']='Afficher la carte topographique';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='géoréférencé';
$ec_lang['lpn_xymap']='local';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Convertir sous…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Copie de {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Convertir sous';
$ec_lang['lpn_convas_coordsys_tip']='Le système de coordonnées dans lequel la copie est convertie. S\'il diffère de celui de ce projet, deux étapes de placement suivent. Pour un projet déjà géoréférencé, les deux étapes s\'ouvrent complétées, prêtes à être acceptées ou modifiées.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Actuel : {crs}';
$ec_lang['lpn_convas_epsg']='Système de coordonnées EPSG';
$ec_lang['lpn_convas_epsg_tip']='Choisissez un système de coordonnées dans le registre EPSG. WGS 84 (EPSG:4326), en latitude et longitude, est le choix suggéré. WGS 84 / Pseudo-Mercator (EPSG:3857), couramment appelé Web Mercator, donne x et y en mètres, et ses distances sur la carte dépassent les distances au sol en s\'éloignant de l\'équateur. Les longueurs de conduite sont calculées comme des distances au sol dans les deux systèmes.';
$ec_lang['lpn_convas_unnamed']='Géoréférence (locale) sans nom';
$ec_lang['lpn_convas_unnamed_tip']='Coordonnées locales dans l\'unité de longueur, avec la carte du monde attachée.';
$ec_lang['lpn_convas_none_tip']='Coordonnées locales dans l\'unité de longueur, sans carte du monde pour l\'instant.';
$ec_lang['lpn_convas_units_tip']='Les unités dans lesquelles la copie est convertie.';
$ec_lang['lpn_convas_round']='Arrondir les valeurs converties';
$ec_lang['lpn_convas_round_tip']='Arrondit uniquement les nombres que cette conversion réécrit, au pas le plus proche que vous choisissez. Les valeurs dont l\'unité ne change pas restent telles quelles.';
$ec_lang['lpn_convas_round_none']='Aucun arrondi';
$ec_lang['lpn_convas_round_flow']='Demande et débit';
$ec_lang['lpn_convas_label_col']='Suffixe';
$ec_lang['lpn_convas_label_tip']='Texte ajouté après cette valeur sur les étiquettes de la carte de la copie, comme « mm » ou « gpm ». Pré-rempli à partir de l\'unité choisie ci-dessus ; effacez-le pour n\'avoir aucun suffixe.';
$ec_lang['lpn_convas_oneway']='Reconvertir dans l\'autre sens est une seconde conversion, pas une annulation. Un nombre converti puis reconverti peut ne pas redevenir exactement ce qui avait été saisi.';
$ec_lang['lpn_convas_ok']='Convertir';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} fait partie des quelques systèmes de coordonnées listés sans information de projection utilisable, il ne peut donc pas servir de départ ni d\'arrivée à une conversion. Rien n\'a été converti.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='La copie convertie est {name}. Le projet d\'origine est inchangé.';
$ec_lang['lpn_convas_cancelled']='Rien n\'a été converti. La copie est fermée, et le projet d\'origine est inchangé.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Copie ce projet dans un nouvel onglet et convertit la copie vers le système de coordonnées et les unités que vous choisissez. Lorsque le système de coordonnées change, un assistant vous guide pour zoomer approximativement la carte derrière votre réseau, puis mettre à l\'échelle et faire pivoter votre réseau sur la carte plus précisément. Ce projet reste exactement tel qu\'il est. Pour géoréférencer sans rien convertir, utilisez plutôt Carte, Carte du monde, Attacher.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Ce projet est déjà géoréférencé, le réseau est donc déjà sur la carte et rien n\'a été déplacé. Vérifiez qu\'il est au bon endroit, puis appuyez sur le bouton Placer le modèle ici et sur le bouton Conserver ce placement.';
$ec_lang['lpn_georef_intro']='Placer le modèle se fait en deux étapes. L\'étape 1 est approximative : le modèle reste fixe à l\'écran pendant que vous déplacez et zoomez la carte derrière lui, jusqu\'à ce que le site se trouve sous le modèle à peu près à la bonne échelle. Cette étape n\'a pas de rotation. L\'étape 2 est précise : faites glisser, redimensionnez et faites pivoter le modèle lui-même. Le projet démarre sur une carte du monde entier ; trouvez donc d\'abord l\'emplacement, puis appuyez sur le bouton Placer le modèle ici.';
$ec_lang['lpn_georef_adjust']='Le modèle est maintenant posé sur le terrain, il se déplace donc avec la carte. Faites glisser le modèle pour le déplacer, faites glisser un coin pour le redimensionner, faites glisser la poignée ronde au-dessus du modèle pour le tourner. Ou saisissez la distance au sol et l\'angle de rotation ci-dessous.';
$ec_lang['lpn_georef_step1']='Étape 1 sur 2 — rapide';
$ec_lang['lpn_georef_step2']='Étape 2 sur 2 — précise';
$ec_lang['lpn_georef_step1_hint']='Le projet reste fixe à l\'écran. Déplacez et zoomez la carte en dessous jusqu\'à ce qu\'elle montre à peu près le bon emplacement à peu près à la bonne échelle, puis appuyez sur le bouton Placer le modèle ici.';
$ec_lang['lpn_georef_detach']='Le reprendre en main';
$ec_lang['lpn_georef_size_prompt']='Largeur approximative du projet, d\'est en ouest ?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Enchaîner jonctions et conduites : indiquez un point sur la carte pour ajouter une jonction, puis indiquez chaque point suivant pour ajouter une conduite et une jonction. Indiquez un nœud existant pour continuer à partir de lui. Appuyez sur Échap pour terminer la chaîne.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Figure';
$ec_lang['lpn_tool_add_shape_tip']='Dessiner un point, une polyligne ou un polygone sur la carte. Une figure est une annotation et ne fait pas partie du réseau. Indiquez chaque point, puis indiquez de nouveau le dernier point, appuyez sur Entrée ou faites un clic droit pour terminer. Indiquez de nouveau le premier point pour fermer la figure en polygone.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Sélection de zone : fenêtre, lasso ou polygone.';
$ec_lang['lpn_area_selected']='{n} sélectionnés.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Rien trouvé dans cette zone.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Ajouter et retirer des sommets de conduite. Indiquez un point sur une conduite pour ajouter un sommet, sélectionnez un sommet pour le retirer, et faites glisser un sommet pour le déplacer. Un sommet modifie la longueur automatique, mais n\'ajoute ni ne modifie les pertes de charge singulières (locales).';
$ec_lang['lpn_tool_undo_tip']='Longueur de l\'historique d\'annulation = 20 actions';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Ajuster tout le réseau à la fenêtre de la carte. Pour zoomer plutôt sur un rectangle que vous tracez, appuyez sur W ou sélectionnez le petit triangle dans le coin du bouton de barre d\'outils Zoom sur l\'étendue. Voir aussi les commandes de zoom en haut à droite de la carte.';
$ec_lang['lpn_tool_zoom_selection_tip']='Zoome la carte pour que les éléments sélectionnés remplissent la fenêtre de la carte. Sélectionnez d\'abord un ou plusieurs éléments.';
$ec_lang['lpn_tool_zoom_window_tip']='Indiquez deux coins ou faites glisser un rectangle. Appuyez de nouveau pour Zoom sur l\'étendue.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Rechercher et remplacer, simple ou avancé';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Légende de la barre d\'outils';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Visibilité';
$ec_lang['lpn_color_legend_open_tip']='Appuyez pour ouvrir les paramètres de coloration et modifier ces couleurs.';
$ec_lang['lpn_color_node_field']='Colorer les nœuds selon';
$ec_lang['lpn_color_link_field']='Colorer les liaisons selon';
$ec_lang['lpn_color_ramp_sequential']='Séquentielle';
$ec_lang['lpn_color_ramp_diverging']='Divergente';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Nombre de plages';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Répartition des plages';
$ec_lang['lpn_color_ranges_note']='Les limites ci-dessous sont fixes une fois définies ; elles ne suivent pas les résultats lorsqu\'ils changent. Choisir une méthode de classification des données ci-dessus définit les limites à partir de l\'état actuel du réseau. Si vous modifiez une valeur à la main, la méthode ci-dessus devient Manuel.';
$ec_lang['lpn_color_criterion_note']='Cette méthode tire ses limites d\'une norme de conception ; le nombre de couleurs est donc fixe tant que cette méthode est choisie.';
$ec_lang['lpn_color_break_number']='Une limite doit être un nombre. La carte reste inchangée.';
$ec_lang['lpn_color_break_order']='Chaque limite doit être supérieure à la précédente. La carte reste inchangée.';
$ec_lang['lpn_color_break_count']='Il doit y avoir une limite de moins que le nombre de couleurs. La carte reste inchangée.';
$ec_lang['lpn_color_ramp_qualitative']='Catégorielle';
$ec_lang['lpn_color_ramp_rainbow']='Arc-en-ciel';
$ec_lang['lpn_color_ramp_rainbow_eg']='identique à EPANET';
$ec_lang['lpn_color_example_material']='Matériau';
$ec_lang['lpn_color_ramp_ylgnbu']='Jaune à bleu';
$ec_lang['lpn_color_ramp_rdylbu']='Rouge à bleu, en passant par le jaune';
$ec_lang['lpn_georef_drop']='Placer le modèle ici';
$ec_lang['lpn_georef_finish']='Conserver ce placement';
$ec_lang['lpn_georef_scale']='Distance au sol par unité de dessin';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Calculée automatiquement. Modifiez-la pour la changer. Saisissez 1 pour utiliser tels quels les nombres propres au fichier comme distance au sol, par exemple pour un fichier sans système de coordonnées propre.';
$ec_lang['lpn_georef_rotation']='Rotation antihoraire (degrés)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Rotation antihoraire de l\'ensemble du modèle, pour l\'aligner sur le nouveau système de coordonnées.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Placer le modèle à cet endroit de la carte ? Vous pourrez encore déplacer des éléments un par un ensuite. Continuer convertit toutes les coordonnées en une seule fois. Pour retrouver les anciennes coordonnées, fermez ce projet sans l\'enregistrer et ouvrez le projet d\'origine.';
$ec_lang['lpn_georef_done']='Ce projet utilise désormais le nouveau système de coordonnées. Vous pouvez continuer à faire glisser tout élément nécessitant un ajustement supplémentaire.';
$ec_lang['lpn_georef_backdrop_unrotated']='L\'image de fond a été déplacée et redimensionnée avec le modèle, mais elle n\'a pas pu être pivotée. Utilisez Carte, Image de fond, Déplacer pour l\'aligner.';
$ec_lang['lpn_georef_empty']='Ce fichier ne contient aucun réseau ; il n\'y a donc rien à placer.';
$ec_lang['lpn_georef_unavailable']='L\'outil de placement ne s\'est pas chargé. Rechargez la page et réessayez.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Terminez la conversion avec le bouton « Conserver ce placement », ou appuyez sur Annuler, avant de changer de projet. Le placement ne s\'applique qu\'à ce projet.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Terminez le placement avec le bouton « Conserver ce placement », ou appuyez sur Annuler, avant d\'enregistrer. Le placement du projet n\'est pas terminé, donc ce qui est affiché à l\'écran n\'est pas encore ce qui serait écrit dans le fichier.';
$ec_lang['lpn_goto_menu']='Aller à une latitude et une longitude…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Latitude puis longitude, dans cet ordre, séparées par une virgule ou un espace';
$ec_lang['lpn_goto_bad']='Coordonnées illisibles. Réessayez. Exemples : 38,-122 ou 38.122 ou 38 -122';
$ec_lang['lpn_georef_goto']='Aller à…';
$ec_lang['lpn_georef_twopt']='Utiliser deux points connus';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Placez le modèle exactement lorsque la latitude et la longitude réelles de deux points du dessin sont connues. Indiquez l\'un d\'eux, saisissez sa latitude et sa longitude, puis faites de même pour un second point. La position, l\'échelle et la rotation sont calculées à partir de ces deux points. Appuyez de nouveau pour annuler, ou appuyez sur Échap.';
$ec_lang['lpn_georef_twopt_pick1']='Indiquez un point de votre dessin dont vous connaissez la latitude et la longitude.';
$ec_lang['lpn_georef_twopt_pick2']='Indiquez maintenant un second point connu, aussi loin du premier que possible.';
$ec_lang['lpn_georef_twopt_same']='C\'est le point que vous avez choisi en premier. Choisissez-en un autre.';
$ec_lang['lpn_georef_twopt_done']='Le modèle repose maintenant sur les deux points que vous avez indiqués. Vérifiez-le, puis appuyez sur le bouton Conserver ce placement.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Panneau inférieur';
$ec_lang['lpn_pane_toggle_tip']='Affiche ou masque le panneau sous la carte. Il contient un tableau pour chaque type d\'élément, et des graphiques.';
$ec_lang['lpn_pane_resize']='Faites glisser pour agrandir ou réduire le panneau';
$ec_lang['lpn_pane_tab_junctions']='Jonctions';
$ec_lang['lpn_pane_tab_reservoirs']='Réservoirs';
$ec_lang['lpn_pane_tab_tanks']='Bâches';
$ec_lang['lpn_pane_tab_pipes']='Conduites';
$ec_lang['lpn_pane_tab_pumps']='Pompes';
$ec_lang['lpn_pane_tab_valves']='Vannes';
$ec_lang['lpn_pane_tab_tip']='Modifier les éléments sous forme de tableau semblable à un tableur. Les colonnes de résultats ne peuvent pas être modifiées. Voir Aide, Notes pour les raccourcis clavier.';
$ec_lang['lpn_pane_popout']='Ouvrir dans une boîte';
$ec_lang['lpn_pane_none']='Ce réseau n\'en a encore aucun.';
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
$ec_lang['lpn_pane_text_attached']='Associé';
$ec_lang['lpn_pane_not_used']='Non utilisé';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Filtré par {q}. Affichage de {n} sur {all}.';
$ec_lang['lpn_pane_filter_clear']='Tout afficher';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Lignes qui ne correspondent plus : {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Rien dans ce tableau ne correspond au filtre.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Sélection seulement. Affichage de {n} sur {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Filtré par {q} et sélection seulement. Affichage de {n} sur {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Aucun des éléments sélectionnés ne figure dans ce tableau.';
$ec_lang['lpn_pane_sel_only']='Sélection seulement';
$ec_lang['lpn_pane_sel_only_none']='Aucun élément n\'est sélectionné. Sélectionnez d\'abord des éléments sur la carte.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Afficher les scénarios';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Valeurs personnalisées seulement';
$ec_lang['lpn_pane_scn_cur_only']='Scénario actuel seulement';
$ec_lang['lpn_pane_inactive_show']='Inclure les éléments inactifs';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Affichage de {n} sur {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Effacer les valeurs personnalisées des scénarios enfants ({n} au total) ?';
$ec_lang['lpn_ovm_child_tip']='Des scénarios enfants personnalisent cette valeur ({n} au total). Cliquez pour effacer leurs valeurs personnalisées.';
$ec_lang['lpn_ovm_dot_clear']='Cliquez pour l\'effacer.';
$ec_lang['lpn_ovm_dot_set']='Héritée. Cliquez pour en faire une valeur personnalisée dans ce scénario, avec la valeur affichée.';
$ec_lang['lpn_pane_clear_override']='Effacer la valeur personnalisée';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} alt. : {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Zoomer et sélectionner';
$ec_lang['lpn_goto_on_map']='Afficher sur la carte';
$ec_lang['lpn_pane_select_on_map']='Sélectionner sur la carte';
$ec_lang['lpn_pane_unselect_on_map']='Désélectionner sur la carte';
$ec_lang['lpn_pane_print']='Imprimer le tableau';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Copier avec les en-têtes de colonne';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Exporter vers {format}';
$ec_lang['lpn_export_table_current']='Actuel';
$ec_lang['lpn_export_table_all']='Tous';
$ec_lang['lpn_export_table_go']='Exporter';
$ec_lang['lpn_export_table_scn_note']='Les résultats ne sont exportés que pour le dernier scénario calculé.';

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
$ec_lang['lpn_menu_project']='Eau';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Tout ce qui est propre à la modélisation d\'un réseau d\'eau (sauf les commandes de lecture de l\'animation)';
$ec_lang['lpn_tables_menu']='Tableaux';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Changer le type';
$ec_lang['lpn_morph_tip']='Transforme les nœuds sélectionnés en jonctions, réservoirs ou bâches, ou les liaisons sélectionnées en conduites, pompes ou vannes. Chacun conserve son ID, son emplacement, ses connexions et chaque valeur que le nouveau type possède aussi. Dans Base, l\'élément lui-même est modifié, et une confirmation vous est d\'abord demandée si une valeur doit être perdue. Dans tout autre scénario, le nouveau type est une valeur personnalisée de ce scénario seulement, et les valeurs que seul le nouveau type possède partent de Paramètres > Éléments > Valeurs de création.';
$ec_lang['lpn_morph_ok']='Changer';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Un nœud ne peut être changé qu\'en un autre type de nœud, et une liaison qu\'en un autre type de liaison. Non changés : {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Le type de cet élément dans ce scénario, défini par Changer le type. Effacez la valeur personnalisée pour utiliser le type du scénario parent.';
$ec_lang['lpn_change_type_lost']='Ces valeurs seront perdues :';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Chaque ligne : ID : la propriété et la valeur qui seraient perdues';
$ec_lang['lpn_change_type_line']='{id} : {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id} : {property} {value}, dans le scénario {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id} : {property} {value}, dans l\'alternative {alternative}';
$ec_lang['lpn_change_type_more']='Et {n} autres.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Ceux-ci conservent la surface de l\'eau à son niveau actuel. La charge d\'un réservoir est la cote de la bâche plus sa profondeur d\'eau, et la profondeur d\'eau d\'une bâche est la charge du réservoir moins sa cote :';
$ec_lang['lpn_change_type_meaning']='Ces commandes et règles testent un nœud en cours de changement et le liront différemment : une jonction est testée par sa pression, et une bâche ou un réservoir par son niveau d\'eau.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Ces valeurs sont nouvelles, définies comme pour un élément qui vient d\'être dessiné :';
$ec_lang['lpn_change_type_no_curve']='{id} : pas de courbe de charge de la pompe ; la pompe n\'ajoute donc aucune charge tant qu\'une courbe n\'est pas choisie, et une exportation .inp l\'écrit comme une conduite';
$ec_lang['lpn_change_type_becomes']='{id} : {property} {value}, dans le scénario {scenario}, devient {new}';
$ec_lang['lpn_change_type_customers']='Seule une conduite alimente des clients ; ces clients sont donc raccordés au nœud indiqué entre parenthèses, où leur demande est déjà appliquée. Ils restent là où ils sont dessinés, et leur demande est inchangée :';
$ec_lang['lpn_change_type_setting']='Ces commandes et règles donnent ou testent le réglage d\'une liaison en cours de changement. Un réglage est une grandeur différente sur une conduite, une pompe et une vanne ; elles le liront donc différemment :';
$ec_lang['lpn_change_type_rules']='Ces lignes de règle désignent une liaison par son genre et désigneront son nouveau genre à la place :';
$ec_lang['lpn_tables_menu_tip']='Affiche et modifie les éléments dans des tableaux du panneau inférieur.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Lance la simulation. Inutile lorsque « Recalculer automatiquement » est activé dans Paramètres, Calcul, Solveur. Lorsque cette option est désactivée, un bouton Calculer apparaît dans la barre d\'outils.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Calculer automatiquement';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Désactivez cette option si le recalcul est trop lent. Tant qu\'elle est activée, le bouton Calculer est masqué.';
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
$ec_lang['lpn_time_run_slow']='Ce réseau a mis {secs} s à se calculer, et « Recalculer automatiquement » est activé ; il se recalcule donc après chaque modification. Pour arrêter cela et afficher le bouton Calculer, désactivez « Recalculer automatiquement » dans Paramètres, Calcul, Solveur.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Aide';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Galerie de captures d\'écran';
$ec_lang['lpn_help_walkthroughs']='Tutoriels';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Supprimer le réseau';
$ec_lang['lpn_confirm_delete_network']='Supprimer tous les nœuds, conduites et étiquettes de texte de ce projet ? L\'image de fond, le nom du projet et vos paramètres sont conservés.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Rechercher et remplacer';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Copier les propriétés';
$ec_lang['lpn_copy_props_done']='Propriétés de {id} copiées.';
$ec_lang['lpn_copy_props_no_overrides']='Aucune valeur personnalisée à copier.';
$ec_lang['lpn_copy_props_done_ov']='Valeurs personnalisées de {id} copiées dans ce scénario.';
$ec_lang['lpn_paste_alt_created']='Alternative {name} de la catégorie {category} créée pour ce scénario.';
$ec_lang['lpn_paste_props_menu']='Coller les propriétés sur la sélection';
$ec_lang['lpn_paste_props_off_none']='Rien n\'est copié. Faites un clic droit ou un appui long sur un élément et choisissez Copier les propriétés.';
$ec_lang['lpn_paste_props_off_select']='Sélectionnez les éléments sur lesquels coller, puis choisissez Coller les propriétés sur la sélection.';
$ec_lang['lpn_paste_props_off_kind']='Aucun élément sélectionné ne peut recevoir les propriétés copiées.';
$ec_lang['lpn_tsb_menu']='Graphique de série temporelle';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Modifier le texte';
$ec_lang['lpn_ctx_reset_position']='Réinitialiser la position';
$ec_lang['lpn_ctx_reset_position_off_tip']='Seule une étiquette ou un Texte associé qui a été écarté de sa propre position peut être réinitialisé.';
$ec_lang['lpn_tsb_off_tip']='Exige des résultats en période prolongée. Définissez une Durée totale de simulation dans Paramètres, Calcul, Temps, puis calculez.';
$ec_lang['lpn_tsb_close']='Fermer le graphique';
$ec_lang['lpn_tsb_resize']='Faire glisser pour redimensionner';
$ec_lang['lpn_tsb_quantity']='Grandeur à représenter';
$ec_lang['lpn_tsb_max']='Fermez un graphique avant d\'en ouvrir un autre. Jusqu\'à {n} restent ouverts.';
$ec_lang['lpn_paste_done_one']='Propriétés de {id} collées sur {to}. Valeurs modifiées : {n}.';
$ec_lang['lpn_paste_done_many']='Propriétés de {id} collées sur {m} éléments. Valeurs modifiées : {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Non collées : {n} (la demande est une liste de catégories).';
$ec_lang['lpn_paste_skip_valve']='Non collées : {n} (les types de vanne diffèrent).';
$ec_lang['lpn_find_title']='Rechercher et remplacer';
$ec_lang['lpn_find_scope']='Quoi rechercher';
$ec_lang['lpn_find_scope_all']='Tout';
$ec_lang['lpn_find_scope_source']='Source';
$ec_lang['lpn_find_source_no_chemical']='Aucune substance n\'est suivie ; aucun nœud n\'a donc de source.';
$ec_lang['lpn_find_property']='Propriété';
$ec_lang['lpn_find_condition']='Critère';
$ec_lang['lpn_find_value']='Valeur';
$ec_lang['lpn_find_btn']='Rechercher';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Filtrer dans le tableau actuel';
$ec_lang['lpn_find_filter_tip']='N\'affiche que les lignes qui correspondent à « Quoi rechercher » ci-dessus, dans chaque tableau recherché.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table} : {n} sur {all}';
$ec_lang['lpn_find_filter_summary']='Filtré par {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Cette recherche ne s\'applique à aucun tableau.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='contient';
$ec_lang['lpn_find_op_equals']='égal à';
$ec_lang['lpn_find_op_gt']='supérieur à';
$ec_lang['lpn_find_op_lt']='inférieur à';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='vide';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} trouvé(s). Sélectionnez-en un pour y aller.';
$ec_lang['lpn_find_shift_hint']='Maj+clic pour basculer : ajoute l\'élément s\'il n\'est pas dans la sélection, le retire s\'il y est déjà.';
$ec_lang['lpn_find_none']='Aucune correspondance.';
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
$ec_lang['lpn_find_op_top']='{n} plus élevés';
$ec_lang['lpn_find_op_bottom']='{n} plus faibles';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Saisissez ce que vous cherchez.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Connectivité';
$ec_lang['lpn_find_prop_demand_desc']='Description de la catégorie de demande';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='aucune liaison au nœud';
$ec_lang['lpn_find_op_conn_noopen']='aucune liaison ouverte au nœud';
$ec_lang['lpn_find_op_conn_nolinksource']='aucun chemin de liaisons vers une source';
$ec_lang['lpn_find_op_conn_noopensource']='aucun chemin ouvert vers une source';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Tous les nœuds sont connectés.';
$ec_lang['lpn_find_conn_no_fixed']='Ce réseau n\'a ni réservoir ni bâche, il n\'y a donc aucune source à atteindre. Seuls « aucune liaison au nœud » et « aucune liaison ouverte au nœud » peuvent être recherchés.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='La recherche donnée sous forme de requête textuelle. Modifier la requête met à jour les commandes ci-dessus.';
$ec_lang['lpn_find_query_label']='Requête';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Combinez les conditions avec ET, OU et ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='ET';
$ec_lang['lpn_find_q_or']='OU';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Les commandes ne peuvent pas exprimer la requête ci-dessous ; elles sont donc masquées.';
$ec_lang['lpn_find_q_restore']='Utiliser les commandes à la place';
$ec_lang['lpn_replace_q_bad']='Cette requête est incompréhensible ; rien ne peut donc être modifié. Corrigez-la d\'abord ci-dessus.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(au caractère {n})';
$ec_lang['lpn_find_q_err_empty']='La requête est vide ; rien ne sera donc recherché.';
$ec_lang['lpn_find_q_err_scope']='Il n\'y a rien nommé {w} à rechercher. Essayez l\'un de : {list}';
$ec_lang['lpn_find_q_err_dot']='Mettez un point entre ce qu\'il faut rechercher et sa propriété, comme Jonction.ID';
$ec_lang['lpn_find_q_err_prop']='N\'est pas une propriété de {scope} : {w}. Essayez l\'une de : {list}';
$ec_lang['lpn_find_q_err_op']='N\'est pas une condition pour {prop} : {w}. Essayez l\'une de : {list}';
$ec_lang['lpn_find_q_err_value']='Cette condition a besoin d\'une valeur après elle : {op}';
$ec_lang['lpn_find_q_err_quote']='Mettez des guillemets autour d\'une valeur textuelle : {w} n\'est pas un nombre.';
$ec_lang['lpn_find_q_err_quote_end']='Ce texte entre guillemets n\'a pas de guillemet fermant.';
$ec_lang['lpn_find_q_err_close']='Cette parenthèse ( a été ouverte et jamais fermée.';
$ec_lang['lpn_find_q_err_open']='Cette parenthèse ) ne ferme rien.';
$ec_lang['lpn_find_q_err_end']='Rien n\'était attendu après ceci. Reliez deux recherches avec {and} ou {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Modifier ce qui a été trouvé';
$ec_lang['lpn_replace_prop']='Propriété à modifier';
$ec_lang['lpn_replace_value']='Nouvelle valeur';
$ec_lang['lpn_replace_source']='Source de la nouvelle valeur';
$ec_lang['lpn_replace_asked']='Cotes demandées pour des nœuds ({n}). Les résultats s\'affichent à leur réception.';
$ec_lang['lpn_replace_btn']='Remplacer';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Modifier des éléments ({n}) ?';
$ec_lang['lpn_replace_apply']='Les modifier';
$ec_lang['lpn_replace_done']='Éléments modifiés : {n}. Vous pouvez annuler cette action en une seule étape.';
$ec_lang['lpn_replace_none']='Rien ne changerait.';
$ec_lang['lpn_replace_no_value']='Saisissez la nouvelle valeur.';
$ec_lang['lpn_replace_scope']='Choisissez ci-dessus un seul type d\'élément. Remplacer ne modifie les valeurs que de ce type.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Profil';
$ec_lang['lpn_graphs_menu']='Graphiques';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Profil le long d\'un trajet';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Sélectionnez le nœud où le tracé commence.';
$ec_lang['lpn_profile_draw_more']='Déplacez le pointeur sur la carte pour voir le tracé. Sélectionnez un nœud pour l\'ajouter. Double-cliquez pour terminer. Échap annule.';
$ec_lang['lpn_profile_draw_blocked']='Aucun chemin de {a} à {b}. Sélectionnez un autre nœud.';
$ec_lang['lpn_profile_tap_start']='Touchez le nœud où le tracé commence.';
$ec_lang['lpn_profile_tap_more']='Touchez un nœud pour voir le tracé. Appuyez de manière prolongée pour l\'ajouter. Touchez deux fois pour terminer. Appuyez de nouveau sur Profil pour annuler.';
$ec_lang['lpn_profile_say_idle']='Appuyez de nouveau sur Profil pour sélectionner un nouveau tracé sur la carte.';
$ec_lang['lpn_profile_none']='Pas encore de tracé. Appuyez de nouveau sur Profil pour en sélectionner un sur la carte.';
$ec_lang['lpn_profile_choose']='Sélectionnez un nœud de départ et un nœud d\'arrivée.';
$ec_lang['lpn_profile_no_path']='Ces deux nœuds ne sont reliés par aucun trajet.';
$ec_lang['lpn_profile_no_solve']='Pas encore de résultats, donc seul le terrain naturel est tracé.';
$ec_lang['lpn_profile_summary']='Nœuds : {n}, longueur : {len} {u}';
$ec_lang['lpn_profile_axis_station']='Distance le long du trajet ({u})';
$ec_lang['lpn_profile_axis_elev']='Cote et charge ({u})';
$ec_lang['lpn_profile_ground']='Terrain naturel';
$ec_lang['lpn_profile_hgl']='Ligne piézométrique';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Modifier';
$ec_lang['lpn_profile_edit_tip']='Changez une extrémité du trajet, ou retirez-en un nœud, sans redessiner tout le trajet.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Faites glisser n\'importe quel point du tracé pour le déplacer. Sélectionnez un point que vous avez ajouté pour le retirer.';
$ec_lang['lpn_profile_edit_tap']='Faites glisser n\'importe quel point du trajet pour le déplacer. Touchez un point que vous avez ajouté pour le retirer.';
$ec_lang['lpn_profile_edit_nowhere']='Un point du trajet doit être un nœud. Le trajet reste inchangé.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Trajets enregistrés';
$ec_lang['lpn_profile_new']='Nouveau trajet enregistré…';
$ec_lang['lpn_profile_new_name']='Trajet {n}';
$ec_lang['lpn_profile_rename']='Renommer le trajet…';
$ec_lang['lpn_profile_delete']='Supprimer le trajet';
$ec_lang['lpn_profile_open']='Ouvrir un fichier de profil EPANET…';
$ec_lang['lpn_profile_file_done']='Profil lu depuis le fichier : {used} nœuds sur {total} trouvés dans ce réseau.';
$ec_lang['lpn_profile_file_missing']='Nommés dans le fichier mais absents de ce réseau : {ids}.';
$ec_lang['lpn_profile_file_short']='Le fichier nomme moins de deux nœuds de ce réseau ; il n\'y a donc aucun profil à tracer.';
$ec_lang['lpn_profile_prompt_name']='Nom de ce trajet';
$ec_lang['lpn_profile_delete_confirm']='Supprimer le trajet enregistré {name} ? Le dessin lui-même n\'est pas modifié.';
$ec_lang['lpn_profile_none_saved']='Aucun trajet enregistré pour l\'instant';
$ec_lang['lpn_profile_missing']='Le trajet enregistré {name} utilise des nœuds absents de ce projet : {ids}';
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
$ec_lang['lpn_ts_menu']='Série temporelle';
$ec_lang['lpn_ts_tip']='Trace les résultats d\'un ou plusieurs éléments au cours d\'une simulation en période étendue.';
$ec_lang['lpn_ts_title']='Valeurs en fonction du temps';
$ec_lang['lpn_ts_group_nodes']='Nœuds';
$ec_lang['lpn_ts_group_links']='Liaisons';
$ec_lang['lpn_pgraph_none']='Cet élément n\'a aucun résultat dans le calcul en cours.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Part de la source à partir de {node}';
$ec_lang['lpn_result_pump_head_tip']='La charge que la pompe ajoute de l\'aspiration au refoulement, affichée comme un nombre positif. Le solveur et les fichiers EPANET la portent comme une perte de charge négative.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Charge de la pompe';
$ec_lang['lpn_ts_add']='Ajouter la sélection';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Rien à ajouter n\'a été trouvé.';
$ec_lang['lpn_ts_clear']='Tout retirer';
$ec_lang['lpn_ts_chip_tip']='Retirer {id} du graphique';
$ec_lang['lpn_ts_none']='Rien à tracer pour l\'instant. Sélectionnez des éléments sur la carte et cliquez sur Ajouter la sélection.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Pas encore de résultats en période prolongée. Appuyez sur Calculer pour lancer la simulation.';
$ec_lang['lpn_ts_summary']='Éléments : {n}, pas de temps de rapport : {steps}';
$ec_lang['lpn_ts_axis_time']='Temps écoulé';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Fréquence';
$ec_lang['lpn_freq_tip']='Distribution de fréquence d\'une propriété';
$ec_lang['lpn_freq_title']='Distribution des valeurs';
$ec_lang['lpn_freq_none']='Aucun résultat pour cette valeur pour l\'instant, donc rien à tracer.';
$ec_lang['lpn_freq_summary']='Tracé : {n} sur {total}';
$ec_lang['lpn_freq_summary_time']='Tracé : {n} sur {total}, à {time}';
$ec_lang['lpn_freq_axis_percent']='Pourcentage inférieur à';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Courbes de niveau';
$ec_lang['lpn_contour_tip']='Affiche un tracé de courbes de niveau sur la carte : les couleurs des nœuds se diffusent le long des conduites et de part et d\'autre, avec des courbes de niveau étiquetées. Ouvre une boîte pour le régler ou le désactiver.';
$ec_lang['lpn_contour_plot']='Courbes de niveau : tracé';
$ec_lang['lpn_contour_show']='Afficher le tracé';
$ec_lang['lpn_contour_fill']='Remplissage';
$ec_lang['lpn_contour_fill_tip']='Dégradé fond les couleurs d\'une classe à la suivante. Bandes peint chaque classe de la légende des couleurs d\'un aplat.';
$ec_lang['lpn_contour_fill_smooth']='Dégradé';
$ec_lang['lpn_contour_fill_bands']='Bandes';
$ec_lang['lpn_contour_opacity']='Opacité du remplissage';
$ec_lang['lpn_contour_lines']='Courbes de niveau';
$ec_lang['lpn_contour_interval']='Intervalle';
$ec_lang['lpn_contour_buffer']='Zone d\'influence (× longueur médiane des conduites)';
$ec_lang['lpn_contour_buffer_unit']='× longueur médiane des conduites';
$ec_lang['lpn_contour_buffer_tip']='Jusqu\'où la couleur s\'étend à partir de chaque conduite, en multiple de la longueur médiane des conduites. Elle s\'estompe sur la partie extérieure.';
$ec_lang['lpn_contour_few']='Trop peu de nœuds pour tracer des courbes de niveau.';
$ec_lang['lpn_contour_support']='Tracé de courbes de niveau : {n} nœuds, interpolés le long de {p} conduites et jusqu\'à {k} fois la longueur médiane des conduites de part et d\'autre. Aucune couleur au travers des pompes, des vannes ou des liaisons fermées.';
$ec_lang['lpn_contour_support_lines']='Courbes de niveau tous les {i} {u}.';
$ec_lang['lpn_contour_too_many']='Trop de courbes de niveau à cet intervalle ; élargissez-le pour les tracer.';
$ec_lang['lpn_contour_dem']='Terrain entre les nœuds d\'après le MNT de Mapbox';
$ec_lang['lpn_contour_dem_tip']='Entre les nœuds, la pression devient la charge interpolée moins la hauteur du terrain d\'après le MNT de Mapbox ; elle peut donc passer sous la pression du nœud le plus bas sur une colline où le réseau n\'a aucun nœud. Considérez le terrain comme une carte de courbes de niveau, non comme un levé.';
$ec_lang['lpn_contour_support_dem']='Entre les nœuds, la pression est la charge interpolée moins la cote du terrain d\'après le MNT de Mapbox, échantillonnée environ tous les {m} m.';
$ec_lang['lpn_contour_dem_failed']='Le terrain n\'a pas pu être lu depuis le MNT de Mapbox ; la pression est donc interpolée entre les nœuds seulement.';
$ec_lang['lpn_contour_consent_1']='Tracer la pression sur le terrain envoie la zone couverte par votre réseau, sous forme de numéros de tuiles cartographiques Mapbox, à api.mapbox.com, afin de lire la hauteur du terrain à cet endroit.';
$ec_lang['lpn_contour_consent_2']='C\'est une question différente de celle des images de carte en arrière-plan de votre projet. Ces images indiquent seulement où vous regardez. Ces tuiles indiquent où se trouve votre réseau. Mapbox recevra ces numéros de tuiles et votre adresse IP. Nous n\'envoyons rien d\'autre : ni nom, ni conduites, ni projet. Nous n\'en gardons aucune trace, et rien n\'est enregistré sur cet appareil, sauf votre réponse à cette question.';
$ec_lang['lpn_contour_consent_3']='Pouvons-nous envoyer à Mapbox les numéros de tuiles de la zone de votre réseau ?';
$ec_lang['lpn_contour_consent_4']='Si vous répondez non, tout le reste de cette page continue de fonctionner exactement comme maintenant, et le tracé de courbes de niveau est dessiné entre les nœuds seulement. Nous retenons un oui pour ne pas avoir à redemander. Un non n\'est pas enregistré du tout.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Bilan des débits';
$ec_lang['lpn_sysflow_tip']='Trace en fonction du temps le débit total produit et le débit total consommé, sur la simulation en période prolongée. Les bâches ne figurent dans aucun des deux totaux ; là où les deux courbes s\'écartent, les bâches se remplissent ou se vident.';
$ec_lang['lpn_sysflow_title']='Bilan des débits';
$ec_lang['lpn_sysflow_produced']='Produit';
$ec_lang['lpn_sysflow_produced_tip']='Débit total entrant dans le réseau depuis les réservoirs et depuis les demandes négatives.';
$ec_lang['lpn_sysflow_consumed']='Consommé';
$ec_lang['lpn_sysflow_consumed_tip']='Total de toutes les demandes positives : l\'eau prélevée sur le réseau aux jonctions, et tout débit entrant dans un réservoir.';
$ec_lang['lpn_view_units']='Unités';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Tout enregistrer';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Projet{n}';
$ec_lang['lpn_project_copy_suffix']='(copie)';
$ec_lang['lpn_project_rename']='Renommer';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Nouveau projet…';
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
$ec_lang['lpn_new_coordsys']='Système de coordonnées';
$ec_lang['lpn_new_coordsys_tip']='Choisissez le système de coordonnées de votre réseau. Le seul moyen de modifier ce choix est « Fichier, Convertir en… » vers un nouveau projet, et cette conversion est approximative.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Locale, schématique ou personnalisée';
$ec_lang['lpn_new_coordsys_local_tip']='Non géoréférencé. Associez votre propre image de fond, ou aucune.';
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
$ec_lang['lpn_crs_view']='Filtrer selon la vue de la carte';
$ec_lang['lpn_crs_view_tip']='Ne propose que les systèmes de coordonnées qui couvrent le lieu affiché par la carte. Désactivez cette option pour lire toute la liste.';
$ec_lang['lpn_crs_place']='Recherche par nom de lieu';
$ec_lang['lpn_crs_place_tip']='Les recherches sont envoyées au service de noms de lieux d\'OpenStreetMap, et l\'autorisation est demandée la première fois. Un nouveau projet géographique démarre aussi au lieu trouvé ici.';
$ec_lang['lpn_crs_search']='Rechercher';
$ec_lang['lpn_crs_name']='Filtre par nom de système de coordonnées';
$ec_lang['lpn_crs_name_tip']='Texte qui filtre la liste : seuls les systèmes de coordonnées dont le nom ou le code EPSG le contient sont affichés.';
$ec_lang['lpn_crs_list_tip']='Les systèmes de coordonnées qui passent les filtres ci-dessus. Choisissez-en un, puis appuyez sur OK.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Aucun lieu n\'a encore été recherché, donc la liste complète est proposée. Recherchez un lieu ci-dessus ou zoomez la carte pour la restreindre.';
$ec_lang['lpn_crs_count']='{n} systèmes de coordonnées sur {total} listés.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} systèmes de coordonnées sur {total} couvrent ce réseau.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(pas de carte)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(suggéré)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} fait partie des quelques systèmes de coordonnées listés sans information de projection utilisable. Cela signifie que la carte du monde, la recherche par nom de lieu et les cotes du MNT ne fonctionnent pas. Vos coordonnées ne sont pas affectées.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='sans nom';
$ec_lang['lpn_crs_none']='Non géoréférencé';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Les unités et les autres paramètres sont enregistrés avec chaque projet ; ce choix ne s\'applique donc qu\'à ce projet et n\'est pas enregistré comme paramètre du navigateur. Pour réutiliser des préférences, enregistrez un projet vide comme modèle et démarrez chaque nouveau projet à partir de lui.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Petaluma, Californie';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Créer';
$ec_lang['lpn_file_open']='Ouvrir…';
$ec_lang['lpn_file_save']='Enregistrer';
$ec_lang['lpn_file_saveas']='Enregistrer sous…';
$ec_lang['lpn_file_revert']='Rétablir';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Fichiers récents';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='L\'autorisation d\'ouvrir ce fichier n\'a pas été accordée ; il n\'a donc pas été ouvert.';
$ec_lang['lpn_recent_gone']='Impossible d\'ouvrir {file}. Ce fichier a peut-être été déplacé, renommé ou supprimé ; il a donc été retiré de la liste des fichiers récents.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Nouveau projet';
$ec_lang['lpn_tab_all']='Tous les projets';
$ec_lang['lpn_tab_menu']='Menu du projet';
$ec_lang['lpn_tab_duplicate']='Dupliquer';
$ec_lang['lpn_tab_move_left']='Déplacer à gauche';
$ec_lang['lpn_tab_move_right']='Déplacer à droite';
$ec_lang['lpn_tab_unsaved']='Non enregistré dans un fichier';
$ec_lang['lpn_import_bad_file']='Ce fichier n\'a pas pu être lu comme un projet enregistré depuis cette page.';
$ec_lang['lpn_import_no_room']='Il ne reste pas assez d\'espace de stockage dans le navigateur pour ajouter ce projet. Supprimez un projet dont vous n\'avez plus besoin et réessayez.';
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
$ec_lang['lpn_file_import_menu']='Importer…';
$ec_lang['lpn_file_import_inp']='Fichier EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Crée un nouveau projet à partir d\'un fichier EPANET ou, lorsqu\'un projet est ouvert, le met à jour à partir du fichier. Le fichier est au format d\'exportation .inp (à privilégier) ou au format natif .net (en dernier recours). Pour ouvrir aussi un modèle EPANET-MSX, choisissez en même temps son fichier .msx.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Exporter…';
$ec_lang['lpn_file_export_item_inp']='Fichier EPANET…';
$ec_lang['lpn_file_export_item_geojson']='Fichier GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='Fichier ODS…';
$ec_lang['lpn_file_export_item_xlsx']='Fichier XLSX…';
$ec_lang['lpn_file_export_item_csv']='Fichier CSV…';
$ec_lang['lpn_file_export_tables_tip']='Télécharge les tableaux tels que les présente le volet Tableaux, dans un seul classeur avec une feuille par tableau (et par scénario choisi), plus une feuille pour chaque bibliothèque qui contient des entrées : courbes de modulation, courbes, types de conduite, raccords, contrôles et règles. Les résultats ne sont inclus que pour le dernier scénario calculé.';
$ec_lang['lpn_file_export_csv_tip']='Télécharge un tableau tel que le présente le volet Tableaux. Un seul tableau donne un fichier CSV unique, sans bibliothèques. Plusieurs tableaux ou scénarios donnent un fichier zip de fichiers CSV, avec un fichier pour chaque bibliothèque qui contient des entrées. Les résultats ne sont inclus que pour le dernier scénario calculé.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Télécharger ce réseau sous forme de fichier EPANET .inp (dans un fichier zip avec son image, le cas échéant). Tout ce que le format .inp ne peut pas contenir est ensuite listé.';
$ec_lang['lpn_status_inp_exported']='{file} exporté.';
$ec_lang['lpn_status_inp_exported_picture']='{zip} exporté, contenant le fichier EPANET {file}, son image de fond {picture} et le fichier de géoréférencement {world}. Extrayez les trois dans un même dossier, puis ouvrez-y le fichier .inp dans EPANET ; l\'image suit.';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} exporté. L\'image de fond n\'a pas pu être enregistrée ; le fichier .inp n\'en cite donc aucune. Dans EPANET, ajoutez-la avec Affichage > Fond de plan > Charger.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} de ces clients sont affectés à une jonction inactive dans ce scénario ; leur demande n\'est donc pas dans le fichier.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Ces contrôles et règles renvoient à un élément inactif dans ce scénario ; ils ne sont donc pas dans le fichier : {ids}';
$ec_lang['lpn_inp_export_differences']='{n} éléments que le format .inp ne peut pas contenir.';
$ec_lang['lpn_inp_export_difference_one']='Une chose que le format .inp ne peut pas contenir.';
$ec_lang['lpn_inp_export_refused']='Ce projet ne peut pas être écrit comme fichier EPANET : {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='Fichier DXF…';
$ec_lang['lpn_file_export_dxf_tip']='Télécharge ce réseau pour AutoCAD et d\'autres logiciels de CAO. Les nœuds sont écrits sous forme de blocs de symboles ; les conduites, pompes et vannes sous forme de polylignes ; et chaque élément porte son ID et les valeurs de ses propriétés, dans les unités du projet, comme attributs de bloc.';
$ec_lang['lpn_dxf_export_no_utm']='Le fichier DXF n\'a pas été écrit : ce réseau se trouve en dehors des latitudes couvertes par l\'UTM (80° S à 84° N), et un dessin exige une grille plane sur laquelle être tracé.';
$ec_lang['lpn_dxf_export_refused']='Le fichier DXF n\'a pas été écrit : la conversion de coordonnées nécessaire ne s\'est pas chargée. Vérifiez la connexion et réessayez.';
$ec_lang['lpn_dxf_export_failed']='Le fichier DXF n\'a pas été écrit : une erreur dans cette page l\'a interrompu ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Coordonnées : les X et Y de ce projet, en {unit}. Aucun système de coordonnées n\'est indiqué.';
$ec_lang['lpn_dxf_note_crs']='Coordonnées : {crs}, exactement telles que ce projet les indique.';
$ec_lang['lpn_dxf_note_geo']='Coordonnées : {crs}, en mètres, et non en latitude et longitude. Les latitudes et longitudes du projet ont été converties vers cette grille.';
$ec_lang['lpn_dxf_exported_geo']='{file} exporté. Ses coordonnées sont en {crs}, en mètres, et non en latitude et longitude.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='Les calques sont nommés {prefix}, le code de l\'élément, un trait d\'union et l\'alternative, comme dans {example}. Chaque élément est un bloc inséré à l\'échelle 1 avec des attributs de 1 unité de hauteur ; mettez les blocs à l\'échelle pour régler la hauteur du texte. Chaque attribut est visible ; les attributs d\'un même élément sont empilés en colonne à côté de son symbole.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Valeurs plus longues que ce qu\'un fichier DXF permet ({max} caractères) : {n}. Chacune a été raccourcie et se termine par trois points.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Jonctions ayant plus d\'une catégorie de demande : {n}. Leur attribut {tag} contient la somme des demandes de base de toutes les catégories.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Télécharger ce réseau sous forme de fichier GeoJSON pour QGIS, ArcGIS Pro et d\'autres logiciels SIG. Les jonctions, bâches et réservoirs sont des points ; les conduites, pompes et vannes sont des lignes qui suivent leurs sommets. Les positions sont en latitude et longitude. Les résultats ne sont inclus que si le réseau a été calculé.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Espace de travail…';
$ec_lang['lpn_file_export_workspace_tip']='Télécharge un petit fichier contenant la disposition de cette page : l\'emplacement des volets, des colonnes de tableau et des boîtes, leurs dimensions, et celles qui sont ouvertes, ancrées ou masquées, ainsi que les options d\'affichage de cette page, par exemple quelles bulles d\'aide et quelle fiche de survol sont affichées. Vos projets, les paramètres de projet et les témoins (langue, consentement, unités) n\'y figurent pas. Chargez-le sur un autre écran ou navigateur avec Fichier, Importer, Espace de travail.';
$ec_lang['lpn_file_import_workspace']='Espace de travail…';
$ec_lang['lpn_file_import_workspace_tip']='Applique un fichier d\'espace de travail enregistré avec Fichier, Exporter, Espace de travail : la disposition des volets, des colonnes de tableau et des boîtes, et les options d\'affichage de cette page, par exemple quelles bulles d\'aide et quelle fiche de survol sont affichées. Vos projets et vos témoins ne sont pas touchés.';
$ec_lang['lpn_workspace_exported']='Espace de travail enregistré dans {file} : {n} paramètres.';
$ec_lang['lpn_workspace_imported']='Espace de travail appliqué depuis {file}. Paramètres appliqués : {n}. Rétablis à leurs valeurs par défaut : {r}.';
$ec_lang['lpn_workspace_ignored']='Entrées ignorées parce qu\'elles n\'ont pas été reconnues : {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Ce fichier n\'a pas pu être lu comme un espace de travail ; rien n\'a été modifié.';
$ec_lang['lpn_workspace_refused_format']='Ce n\'est pas un fichier d\'espace de travail enregistré par cette page ; rien n\'a été modifié.';
$ec_lang['lpn_workspace_refused_newer']='Ce fichier d\'espace de travail a été enregistré par une version plus récente de cette page (format {version}) ; rien n\'a été modifié.';
$ec_lang['lpn_workspace_confirm']='Remplacer la disposition de l\'espace de travail de ce navigateur par celle du fichier ?';
$ec_lang['lpn_workspace_refused_storage']='Le stockage du navigateur est plein ou indisponible ; l\'espace de travail n\'a donc pas été appliqué.';
$ec_lang['lpn_geojson_refused_local']='Un fichier GeoJSON ne contient que des latitudes et des longitudes, et ce projet est dessiné sur une grille locale sans emplacement sur la Terre. Géoréférencez-le d\'abord avec Carte, Carte du monde, Attacher, puis exportez de nouveau.';
$ec_lang['lpn_geojson_refused_range']='Ces positions ne sont pas des latitudes et longitudes valides : {detail}';
$ec_lang['lpn_geojson_refused_crs']='Le système de coordonnées de ce projet ({detail}) n\'est pas connu de cette page ; ses positions ne peuvent donc pas être converties en latitude et longitude. Utilisez Convertir en… pour copier le projet dans un système que cette page connaît, puis exportez de nouveau.';
$ec_lang['lpn_geojson_refused_empty']='Il n\'y a encore rien à exporter. Dessinez ou ouvrez d\'abord un réseau.';
$ec_lang['lpn_geojson_results_in']='Les résultats affichés à l\'écran sont inclus.';
$ec_lang['lpn_geojson_results_out']='Aucun résultat n\'est inclus, car le réseau n\'est pas calculé.';
$ec_lang['lpn_inp_bad_file']='Ce fichier n\'a pas pu être lu comme un fichier de réseau EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Ceci ressemble à un fichier .net d\'EPANET, mais cette page n\'a pas pu le lire. Ouvrez-le dans EPANET et utilisez-y la commande Fichier, Exporter, Réseau pour l\'enregistrer en fichier .inp, puis importez celui-ci.';
$ec_lang['lpn_inp_report_heading']='{file} importé';
$ec_lang['lpn_inp_report_counts']='{nodes} jonctions, réservoirs et bâches, {links} conduites, pompes et vannes, en {units}.';
$ec_lang['lpn_inp_report_clean']='Tout le contenu du fichier a été repris. Rien n\'a été laissé de côté.';
$ec_lang['lpn_inp_report_label_anchor']='Les étiquettes de texte sont placées comme EPANET les place, depuis leur coin supérieur gauche.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='Les fichiers EPANET ne contiennent pas de système de coordonnées, ce fichier ne sera donc pas géoréférencé au départ. Pour le placer sur une carte du monde, utilisez Carte, Carte du monde… Pour convertir ses coordonnées, utilisez Fichier, Convertir sous…';
$ec_lang['lpn_inp_backdrop_attach']='Attacher {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Une page web ne peut pas ouvrir automatiquement un fichier associé. Choisissez le fichier d\'arrière-plan pour qu\'il soit placé comme indiqué.';
$ec_lang['lpn_inp_backdrop_attached']='{file} attaché, placé là où le fichier indique qu\'il va.';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} attaché, placé là où le fichier indique qu\'il va. Le fichier cite {file}, qui est un nom différent.';
$ec_lang['lpn_inp_report_lead']='Cette page n\'utilise pas toutes les fonctions d\'EPANET, mais aucune donnée du fichier n\'est supprimée. La liste ci-dessous indique les données du fichier qui sont conservées sans être utilisées, ainsi que les modifications faites lors de l\'importation :';
$ec_lang['lpn_inp_drop_headloss']='Ce fichier n\'utilise pas la formule de Hazen-Williams. Cette page calcule avec Hazen-Williams, les valeurs de rugosité des conduites ont donc été conservées telles quelles, mais les résultats obtenus ici ne correspondront pas à ceux d\'EPANET.';
$ec_lang['lpn_inp_drop_tank_curve']='Ces bâches ne sont pas à parois verticales droites : le fichier donne leur forme sous forme de courbe de volume. La courbe est conservée dans la fenêtre Bibliothèques, la bâche continue de la désigner, et une simulation en période étendue l\'utilise pour calculer le niveau pendant que la bâche se remplit et se vide. Une analyse sur une seule période n\'est pas affectée, car la surface de l\'eau est au niveau indiqué dans le fichier. Le diamètre indiqué dans le fichier est conservé à côté de la courbe et sert à dessiner et à calculer une bâche sans courbe.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Ces vannes de régulation par étranglement (TCV) sont entrées comme des vannes de régulation par étranglement, portant la même perte de charge que le fichier leur donne.';
$ec_lang['lpn_inp_drop_valve_active']='Ces vannes régulent la pression ou le débit, et leur état change selon les conditions hydrauliques. Elles ont été importées sans perte de données, et cette page les résout.';
$ec_lang['lpn_inp_drop_valve']='Ces vannes sont décrites par une courbe ou par une perte de pression fixe, que cette page ne pouvait pas conserver au moment de leur importation. Elles ont été importées comme des conduites ouvertes, de sorte que le réseau reste raccordé, mais la pression et le débit ne sont pas régulés à ces endroits.';
$ec_lang['lpn_inp_drop_cv']='Dans EPANET, ces conduites ne laissent passer l\'eau que dans un seul sens (clapets antiretour). Elles ont été importées comme des conduites ordinaires ; l\'eau peut donc maintenant y circuler dans les deux sens.';
$ec_lang['lpn_inp_drop_demands']='Ces jonctions avaient plus d\'une demande. Les demandes ont été additionnées pour former la demande unique que cette page conserve.';
$ec_lang['lpn_inp_drop_patterns']='Cette page n\'a pas lu les courbes de modulation de la demande, car la partie qui simule un réseau dans le temps ne s\'est pas chargée. Chaque demande est le nombre écrit dans le fichier.';
$ec_lang['lpn_inp_drop_demand_pattern']='Ces jonctions font varier leur demande au cours du calcul. Leurs courbes de modulation ont été importées intégralement, et la demande affichée est celle de l\'instant indiqué par l\'horloge.';
$ec_lang['lpn_inp_drop_emitters']='Ces jonctions ont un coefficient d\'arroseur ou de fuite. Il a été conservé, il est pris en compte dans le calcul, et chacune de ces jonctions l\'affiche dans le champ Coefficient d\'émetteur de ses propriétés.';
$ec_lang['lpn_inp_drop_curve_long']='Cette courbe de pompe comptait plus de trois points. Son point le plus bas, son point médian et son point le plus haut ont été conservés, car cette page ajuste une courbe sur trois points au plus.';
$ec_lang['lpn_inp_drop_curve_missing']='Cette pompe désigne une courbe absente du fichier. Elle est entrée sans courbe, elle n\'ajoute donc aucune charge.';
$ec_lang['lpn_inp_drop_head_pattern']='Ces réservoirs montent et descendent au cours du calcul. Leurs courbes de modulation ont été importées intégralement, et le niveau d\'eau affiché est celui de l\'instant indiqué par l\'horloge.';
$ec_lang['lpn_inp_drop_pump_speed']='Ces pompes tournent à une vitesse différente de celle à laquelle leur courbe a été mesurée, ou changent de vitesse au cours du calcul. La vitesse et sa courbe de modulation ont été importées intégralement, et la charge affichée est celle de l\'instant indiqué par l\'horloge.';
$ec_lang['lpn_inp_drop_setting']='Ces conduites, pompes et vannes portent un réglage que cette page ne peut pas conserver. Elles sont entrées ouvertes.';
$ec_lang['lpn_inp_drop_rules']='Ce fichier contient des contrôles basés sur des règles. Cette page les lit et les applique. Lorsque le modèle est lancé, les règles sont appliquées, chaque niveau, pression et débit qu\'elles contiennent étant converti dans les unités affichées par ce projet. Ouvrez Règles sous Bibliothèques pour lire ou modifier une règle. Les règles sont conservées exactement telles que le fichier les énonce et sont réécrites si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inp_drop_eps']='Ce fichier décrit une simulation qui s\'étend sur une période. La partie de cette page qui simule un réseau dans le temps ne s\'est pas chargée, donc seules les conditions initiales ont été importées.';
$ec_lang['lpn_inp_drop_quality']='Ce fichier décrit la qualité de l\'eau : les concentrations initiales et les taux de réaction dans les conduites et les bâches. Cette page lit et utilise ces valeurs. Choisissez un produit chimique sous Paramètres, Calcul, Qualité, puis lancez le modèle pour calculer les concentrations dans tout le réseau au cours du calcul. Les lignes sont conservées et sont réécrites si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='Ce fichier indique où un produit chimique est injecté dans le réseau et comment l\'eau se mélange dans chaque bâche. Chaque source apparaît sur le nœud où elle est appliquée, et chaque bâche indique son modèle de mélange. Les deux sont utilisés lorsque le réseau est calculé sur une durée totale de simulation.';
$ec_lang['lpn_inp_drop_energy']='Ce fichier EPANET contient des données de modélisation du coût de pompage. Cette page les lit et les utilise. Calculez le modèle avec le moteur EPANET, puis ouvrez Eau, Rapports, Énergie des pompes pour voir la durée de fonctionnement de chaque pompe, la puissance qu\'elle a consommée, l\'énergie utilisée et ce qu\'elle a coûté. Ces lignes sont conservées, et elles sont réécrites si vous enregistrez un fichier EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Ce fichier attribue des balises à certaines jonctions, conduites ou autres éléments. Chaque balise a été importée et figure dans les propriétés de son élément, où elle peut être consultée ou modifiée.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Ce fichier contient des paramètres de format de rapport EPANET. Le rapport de calcul est disponible sous Rapports, Calcul, mais il utilise le format EPANET standard plutôt que le format que ces paramètres précisent. Les lignes sont conservées et sont réécrites si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inp_drop_sections']='Ce fichier contient une section que cette page ne lit pas du tout. Rien ici ne l\'utilise. Elle est conservée intégralement, et elle est réécrite si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inp_drop_comments']='Ces lignes de commentaire dans les courbes de modulation de ce fichier n\'ont pas été importées, car cette page n\'a pas d\'endroit où les conserver (par exemple, entre les lignes d\'une même courbe de modulation). Chaque courbe de modulation a été importée en entier.';
$ec_lang['lpn_inp_drop_file_options']='Ce fichier fait référence à un fichier auxiliaire : Map, qui contient des coordonnées, ou Hydraulics, qui contient une hydraulique déjà calculée. Cette page ne peut ouvrir ni l\'un ni l\'autre, donc ces lignes sont conservées telles quelles et réécrites si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inp_drop_other_options']='Ce fichier indique des options que cette page ne lit pas. Rien ici ne les utilise. Elles sont conservées et réécrites si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inp_drop_net_options']='Ce fichier EPANET .net indique des réglages pour lesquels cette page n\'a pas de contrôle, donc leurs valeurs sont listées ici plutôt que reportées. Tout le reste a été importé. Si vous en avez besoin, ouvrez le fichier dans EPANET et utilisez Fichier, Exporter, Réseau pour l\'enregistrer en fichier .inp, puis importez celui-ci.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Ceci était un fichier EPANET .net, le format de projet natif d\'EPANET. Le format n\'a pas de spécification publiée ; cette page le lit selon un format déduit de fichiers d\'exemple, utilisez-le donc uniquement lorsqu\'aucun fichier .inp n\'est disponible. Le fichier .inp est le format documenté que lisent les autres programmes : dans EPANET, utilisez Fichier, Exporter, Réseau pour en écrire un, et importez ce fichier à la place dès que possible.';
$ec_lang['lpn_inp_drop_backdrop']='Ce fichier nomme une image de fond mais ne contient pas l\'image elle-même. Ajoutez-la vous-même avec Fichier, Image de fond, Ajouter une image.';
$ec_lang['lpn_inp_drop_dangling']='Ces conduites désignent une jonction absente du fichier, elles ont donc été laissées de côté.';
$ec_lang['lpn_inp_drop_units']='L\'unité de débit indiquée dans ce fichier n\'est pas une unité que cette page connaît, donc chaque nombre a été lu en gallons par minute. Vérifiez chaque nombre avant d\'utiliser les résultats.';
$ec_lang['lpn_inp_drop_anchor_missing']='Ce texte était attaché à une jonction, un réservoir ou une bâche absent du fichier. Il a été importé comme texte libre, à l\'emplacement indiqué dans le fichier, et n\'est attaché à aucun élément.';
$ec_lang['lpn_import_notes_heading']='Ce projet a été importé depuis un fichier EPANET. Certains éléments contenus dans ce fichier sont conservés mais ne sont pas utilisés sur cette page.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name} a été ouvert depuis un fichier et ajouté à ce navigateur comme nouveau projet.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Fichier de projet';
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
$ec_lang['lpn_file_upload_explain']='Ce navigateur ne peut pas se connecter à un fichier, donc ouvrir un fichier ici revient à le téléverser : le projet est copié dans ce navigateur, et le seul moyen d\'enregistrer votre travail dans le fichier est d\'écraser celui-ci avec Fichier, Enregistrer sous.';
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
$ec_lang['lpn_file_saveas_tip_download']='Enregistre selon les paramètres de téléchargement de votre navigateur. Ce navigateur ne peut pas se connecter à un fichier, donc Enregistrer est désactivé et seul Enregistrer sous est disponible. Si le paramètre de votre navigateur « Demander où enregistrer chaque fichier » est activé, le fichier d\'origine peut être choisi et écrasé.';
$ec_lang['lpn_status_uploaded']='Fichier de projet téléversé. Aucune connexion ne peut être maintenue avec lui, donc le seul moyen d\'y enregistrer votre travail est d\'utiliser Fichier, Enregistrer sous.';
$ec_lang['lpn_status_downloaded']='{file} téléchargé. Ce navigateur ne peut pas se connecter à un fichier, donc ce projet reste marqué comme non enregistré dans un fichier.';
$ec_lang['lpn_status_file_opened']='{file} ouvert.';
$ec_lang['lpn_status_already_open']='Ce fichier est déjà ouvert ici sous le nom {name}, ce qui a donc basculé vers lui plutôt que d\'en ouvrir une seconde copie.';
$ec_lang['lpn_status_already_open_dirty']='Ce fichier est déjà ouvert ici sous le nom {name}, avec des modifications que vous n\'y avez pas enregistrées. Ceci a basculé vers lui plutôt que d\'en ouvrir une seconde copie. Utilisez Fichier, Rétablir si vous préférez la version sur le disque.';
$ec_lang['lpn_status_saved']='{file} enregistré.';
$ec_lang['lpn_status_reverted']='{file} chargé à nouveau depuis le disque.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Enregistrer vos modifications dans {name} avant de le fermer ?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} n\'est conservé que dans ce navigateur. Si vous le fermez sans l\'enregistrer dans un fichier, il sera perdu définitivement.';
$ec_lang['lpn_close_discard']='Fermer sans enregistrer';
$ec_lang['lpn_cancel']='Annuler';
$ec_lang['lpn_revert_confirm']='Abandonner les modifications que vous avez faites et recharger {file} depuis le disque ?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Ce projet provient de {file}, mais la connexion à ce fichier a été perdue. Choisissez à nouveau le fichier pour vous y reconnecter.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Impossible d\'écrire dans le fichier. Il a peut-être été déplacé ou renommé, ou l\'autorisation a peut-être été retirée. Votre travail est toujours enregistré dans ce navigateur. Utilisez Enregistrer dans le fichier pour choisir le fichier à nouveau.';
$ec_lang['lpn_file_changed_elsewhere']='Un autre utilisateur a enregistré dans ce fichier depuis que vous l\'avez ouvert ; enregistrer maintenant écraserait son travail. Utilisez Fichier, Enregistrer sous pour enregistrer vos modifications dans un autre fichier, ou Fichier, Rétablir pour abandonner vos modifications et charger la version enregistrée.';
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
$ec_lang['lpn_lock_somebody']='Quelqu\'un d\'autre';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} a ce fichier ouvert.';
$ec_lang['lpn_lock_open_readonly']='Ouvrir en lecture seule';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Forcer le verrou';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Ce fichier semble être en cours d\'utilisation.';
$ec_lang['lpn_lock_open_care']='Pour éviter une perte de données, choisissez soigneusement parmi les options ci-dessous.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='Il est utilisé depuis {x}.';
$ec_lang['lpn_lock_age_edited']='Il a été modifié pour la dernière fois il y a {x}.';
$ec_lang['lpn_lock_age_saved']='Il a été enregistré pour la dernière fois il y a {x}.';
$ec_lang['lpn_lock_age_never_saved']='Rien n\'a encore été enregistré dans ce fichier.';
$ec_lang['lpn_lock_age_unknown']='Il n\'existe aucune trace de la durée d\'utilisation, ni de la date du dernier enregistrement ou de la dernière modification.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='« Demander » indique à la personne qui a ce fichier ouvert que vous le souhaitez, et ne change rien d\'autre. « Ouvrir en lecture seule » vous permet de le consulter et d\'y modifier ce que vous voulez, sans pouvoir enregistrer ici. « Forcer le verrou » vous permet d\'enregistrer par-dessus le fichier ; leur travail non enregistré n\'est pas perdu, mais ils ne pourront plus l\'enregistrer ici, et quelqu\'un devra peut-être fusionner les deux à la main.';
$ec_lang['lpn_lock_ask']='Demander';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Qui devons-nous indiquer comme demandeur ? Saisissez vos initiales, par exemple. Elles sont conservées avec le verrou de ce fichier sur notre serveur, pour quiconque l\'a ouvert, et supprimées sous 30 jours.';
$ec_lang['lpn_lock_ask_sent']='Nous avons demandé à la personne qui a ce fichier ouvert de le fermer. Elle le verra dans la minute, si sa page est toujours ouverte. Rien d\'autre n\'a changé, et le fichier lui appartient toujours jusqu\'à ce qu\'elle le ferme.';
$ec_lang['lpn_lock_ask_failed']='Votre message n\'a pas pu être délivré. Soit personne n\'a ce fichier ouvert actuellement, soit le serveur n\'a pas pu être joint.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Ce fichier n\'a pas été ouvert, et rien n\'a changé ici. Quelqu\'un d\'autre l\'a toujours ouvert.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Marquer le fichier comme nouvelle copie ?';
$ec_lang['lpn_copy_body']='Ce fichier indique avoir été créé le {date}, et ce navigateur ne le reconnaît pas. S\'agit-il du fichier original (conserver le même verrou) ou d\'une copie (créer un nouveau verrou) ?';
$ec_lang['lpn_copy_body_nodate']='Ce navigateur ne reconnaît pas ce fichier. S\'agit-il du fichier original (conserver le même verrou) ou d\'une copie (créer un nouveau verrou) ?';
$ec_lang['lpn_copy_original']='Original ; conserver le même verrou';
$ec_lang['lpn_copy_copy']='Une copie ; créer un nouveau verrou';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} ouvert comme original, déplacé à un nouvel emplacement. Enregistrer écrit maintenant dans ce fichier.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} ouvert comme copie et enregistré, avec un nouveau verrou.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} ouvert comme copie, avec un nouveau verrou qui sera enregistré lors de la prochaine sauvegarde du fichier.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} aimerait modifier ce fichier. Quand vous serez prêt, enregistrez votre travail et utilisez Fichier, Fermer pour le lui céder.';
$ec_lang['lpn_ago_seconds']='{n} secondes';
$ec_lang['lpn_ago_minutes']='{n} minutes';
$ec_lang['lpn_ago_hours']='{n} heures';
$ec_lang['lpn_ago_days']='{n} jours';
$ec_lang['lpn_ago_unknown']='un temps inconnu';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Messages';
$ec_lang['lpn_msglog_heading']='Messages récents';
$ec_lang['lpn_msglog_empty']='Aucun message pour l\'instant.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='il y a {x}';
$ec_lang['lpn_msglog_note']='Les plus récents en premier. Cette page conserve les {n} derniers messages tant qu\'elle est ouverte et ne les stocke pas sur votre ordinateur.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Lecture seule : {name} a ouvert ce fichier. Tout peut être modifié ici, mais pas enregistré. Utilisez Fichier, Enregistrer sous pour enregistrer dans un autre fichier.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Attention : le serveur n\'a pas pu être joint pour vérifier ou créer un verrou sur ce projet ; un autre utilisateur peut donc modifier le même fichier en même temps. Un message s\'affiche si le verrouillage reprend.';
$ec_lang['lpn_lock_storage_error']='Attention : ce site ne peut pas enregistrer les enregistrements de verrou ; un autre utilisateur peut donc modifier le même fichier en même temps. Il s\'agit d\'un défaut de configuration du serveur, qui ne peut pas être corrigé depuis cette page : le dossier de verrouillage n\'est pas accessible en écriture par le serveur web.';
$ec_lang['lpn_lock_full_error']='Attention : ce site n\'a plus d\'espace de stockage pour les enregistrements de verrou ; un autre utilisateur peut donc modifier le même fichier en même temps. Il s\'agit d\'un défaut de configuration du serveur, qui ne peut pas être corrigé depuis cette page.';
$ec_lang['lpn_lock_not_asked']='Le verrouillage n\'est pas actif pour ce projet ; un autre utilisateur peut donc modifier le même fichier en même temps. Ce projet n\'a pas encore d\'identifiant ; l\'enregistrer dans un fichier lui en attribue un.';
$ec_lang['lpn_lock_restored']='Le verrouillage est rétabli, et ce fichier peut maintenant être enregistré.';
$ec_lang['lpn_lock_dismiss']='Masquer ce message';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Le projet sera enregistré dans un fichier sur cet ordinateur. Il n\'est enregistré que lorsque vous l\'enregistrez, et à aucun autre moment.';
$ec_lang['lpn_file_training_2']='Pour que deux personnes ne modifient jamais un même fichier en même temps, ce site garde la trace de qui l\'a ouvert. Si quelqu\'un l\'a déjà ouvert, vous pouvez quand même l\'ouvrir pour le consulter, ou en conserver votre propre copie.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='La première fois que vous enregistrez, le navigateur demande si ce site peut modifier le fichier. La demande vient du navigateur, pas de ce site, et l\'autorisation est requise pour que Enregistrer écrive dans le fichier. Elle n\'est généralement demandée qu\'une fois par fichier.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Choisir à nouveau le fichier';
$ec_lang['lpn_file_reconnect']='Se reconnecter à ce fichier';
$ec_lang['lpn_file_reconnect_alert']='Ce projet provient de {file}. Votre navigateur a de nouveau besoin de votre autorisation pour pouvoir y écrire. Reconnectez-vous ci-dessous.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='C\'est le même fichier qu\'un autre a déjà ouvert, il ne peut donc pas être écrasé. Choisissez un fichier ou un nom différent.';
$ec_lang['lpn_saveas_overwrites_project']='Ce fichier contient déjà un autre projet, {name}. Enregistrer ici le remplacera complètement. Continuer ?';
$ec_lang['lpn_saveas_overwrites_newer']='Ce fichier a changé depuis la dernière fois que vous l\'avez vu, donc quelqu\'un d\'autre y a presque certainement enregistré. Enregistrer ici remplacera sa version par la vôtre. Continuer ?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Nom de ce projet';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} fermé. {opened} affiché maintenant.';
$ec_lang['lpn_status_closed_empty']='{closed} fermé. Un nouveau projet vide a été créé.';
$ec_lang['lpn_storage_full']='Non enregistré. Le stockage du navigateur est plein ou indisponible, donc vos modifications récentes seront perdues à la fermeture de cet onglet.';
$ec_lang['lpn_storage_unreadable']='Non enregistré. Ce projet n\'a pas pu être lu depuis le stockage du navigateur. Sa copie enregistrée reste exactement telle quelle et ne sera pas écrasée ; rien n\'est donc enregistré depuis cet onglet. Ouvrez un fichier ou créez un nouveau projet pour continuer à travailler.';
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
$ec_lang['lpn_about_credits']='Crédits';
$ec_lang['lpn_about_source']='Code source';
$ec_lang['lpn_help_welcome']='Page d\'accueil';
$ec_lang['lpn_about_license']='Distribué sous licence GNU General Public License v3.0 ou ultérieure.';
$ec_lang['lpn_about_dedication']='Tu es aimé et chéri pour toujours, tu n\'as rien à craindre et tu n\'es pas en train de tout gâcher.';
$ec_lang['lpn_notes_1_term']='Comment il est résolu';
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
$ec_lang['lpn_notes_1_def']='Par défaut, le réseau est résolu par le solveur EPANET. Lorsqu\'une durée totale de simulation est définie, chaque pas de temps du rapport est calculé en séquence : les bâches se remplissent et se vident, les demandes suivent leurs courbes de modulation, et la barre d\'outils rejoue le calcul. Avec <strong>Utiliser le solveur intégré si possible</strong> coché, une solution à un seul instant peut être résolue par le solveur intégré à la place, mais une simulation en période étendue est toujours résolue par le solveur EPANET.';
$ec_lang['lpn_notes_2_term']='Ce qu\'il ne fait pas';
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
$ec_lang['lpn_notes_2_def']='Les coups de bélier et les autres surpressions transitoires ne sont pas modélisés : tous les résultats concernent un écoulement permanent ou lentement variable, et non l\'onde de pression transitoire provoquée par la fermeture rapide d\'une vanne. L\'<strong>Âge de l\'eau</strong>, le traçage de la source, un seul produit chimique réactif et la qualité de l\'eau multi-espèces issue d\'un fichier EPANET-MSX joint sont modélisés.';
$ec_lang['lpn_notes_3_term']='Enregistrement des projets';
$ec_lang['lpn_notes_3_def']='Chaque projet est un onglet, et chaque onglet est enregistré dans ce navigateur au fur et à mesure que vous travaillez. Effacer les données de votre navigateur les supprime tous, alors conservez votre travail dans un fichier : <strong>Fichier</strong>, <strong>Enregistrer</strong> sous. Un astérisque sur un onglet signifie qu\'il contient des modifications absentes d\'un fichier, et fermer cet onglet pose d\'abord une question. Rien n\'est jamais écrit dans un fichier sans que <strong>Enregistrer</strong> ou <strong>Enregistrer sous</strong> soit choisi. Dans certains navigateurs, un projet se connecte au fichier dans lequel il est enregistré, et <strong>Fichier</strong>, <strong>Enregistrer</strong> y écrit désormais à chaque fois ; dans d\'autres, aucune connexion n\'est possible, donc <strong>Enregistrer</strong> est désactivé et seul <strong>Enregistrer sous</strong> est disponible. Ce site garde la trace de qui a un fichier de projet ouvert, afin que deux personnes n\'écrivent pas l\'une par-dessus l\'autre. Ouvrir un fichier qu\'un collègue a déjà ouvert propose <strong>Demander</strong>, <strong>Ouvrir en lecture seule</strong> et <strong>Forcer le verrou</strong>. Si le serveur est injoignable, un avertissement indique qu\'un autre utilisateur peut modifier le même fichier en même temps.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Courbe de la pompe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Une courbe de pompe se saisit dans <strong>Eau</strong>, <strong>Bibliothèques</strong>, comme courbe <strong>Charge de la pompe</strong>, et la pompe indique cette courbe dans les <strong>Propriétés</strong>. Les deux solveurs la lisent comme EPANET la lit. Un seul point applique la règle d\'EPANET : la charge à débit nul vaut 1,33334 fois la charge saisie, et le débit le plus élevé vaut 2 fois le débit saisi. Une courbe d\'un point et une courbe de trois points dont le premier est à débit nul sont ajustées selon H = H₀ − aQ^b, où H est la charge ajoutée par la pompe et Q le débit qui la traverse, et la ligne <strong>Équation</strong> affiche l\'ajustement. Toute autre courbe (deux points, trois points dont le premier n\'est pas à débit nul, ou quatre points ou plus) est utilisée comme segments de droite entre ses points, et le premier et le dernier segment sont prolongés au-delà des extrémités de la courbe. Une pompe sans courbe ni puissance indiquée n\'ajoute aucune charge. La courbe n\'est pas tronquée là où la charge atteint zéro ; un débit supérieur à ce que la courbe peut fournir produit donc une charge négative. Le remède est une pompe plus grande ou une demande plus faible, et non une autre courbe.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Aide sur les colonnes du tableau';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Cliquez sur l\'en-tête</td><td>Sélectionner une colonne</td></tr><tr><td>Ctrl+clic ou Shift+clic sur un autre en-tête</td><td>Ajouter ou étendre la sélection de colonnes</td></tr><tr><td>Faites glisser, ou utilisez <strong>Gérer les colonnes…</strong> dans le clic droit ou le menu ⋮</td><td>Déplacer (réordonner) la ou les colonnes sélectionnées</td></tr><tr><td>Survolez le coin supérieur d\'un en-tête, ou sélectionnez-le ou tabulez jusqu\'à lui</td><td>Menu ⋮ et flèche de tri.</td></tr><tr><td>Clic droit sur l\'en-tête, ou menu ⋮ dans le coin supérieur droit de l\'en-tête</td><td>Masquer, <strong>Tout afficher</strong>, ou Gérer la visibilité et l\'ordre</td></tr><tr><td>Icône flèche dans le coin supérieur droit de l\'en-tête</td><td>Trier par colonne</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Raccourcis clavier du tableau';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Touches fléchées</td><td>Naviguer.</td></tr><tr><td>Tab, Enter</td><td>Terminer la saisie et se déplacer d\'une cellule vers la droite (Tab) ou vers le bas (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Se déplacer d\'une cellule en arrière (Shift+Tab) ou vers le haut (Shift+Enter).</td></tr><tr><td>Shift+touches fléchées</td><td>Étendre la sélection.</td></tr><tr><td>Ctrl+C</td><td>Copier la sélection.</td></tr><tr><td>Ctrl+D</td><td>Remplir la sélection vers le bas depuis sa première ligne.</td></tr><tr><td>Ctrl+Enter</td><td>Remplir la sélection avec la valeur de la cellule active.</td></tr><tr><td>Ctrl+A</td><td>Sélectionner tout le tableau.</td></tr><tr><td>Ctrl+Shift+V</td><td>Coller en texte brut, par position, à partir de la cellule. Le seul collage qui peut changer un ID.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Passer à l\'onglet suivant ou précédent, qu\'il s\'agisse d\'un tableau ou d\'un graphique.</td></tr><tr><td><strong>Delete</strong></td><td>Effacer la cellule active. Pour effacer une plage sélectionnée, cliquez avec le bouton droit et choisissez <strong>Supprimer</strong>.</td></tr><tr><td>F2</td><td>Ouvrir une cellule pour la modifier.</td></tr><tr><td>Esc</td><td><strong>Annuler</strong> une modification.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Les limites des plages de couleurs restent les mêmes';
$ec_lang['lpn_notes_color_def']='Les <strong>Limites des plages de couleurs</strong> sont définies lorsqu\'une méthode de classification des données est choisie. Elles ne sont pas redéfinies à chaque pas de temps, car cela ferait signifier autre chose aux couleurs à chaque pas, ce qui ne serait pas utile pour visualiser un système. Un scénario affiche les limites de Base. EPANET fonctionne de la même façon. Pour obtenir de nouvelles limites, choisissez de nouveau une méthode ou saisissez des limites.';
$ec_lang['lpn_notes_engine_term']='Quel EPANET fait fonctionner cette page';
$ec_lang['lpn_notes_engine_def']='Le solveur EPANET de cette page est OWA-EPANET 2.3.5, publié le 20 février 2025. EPANET est développé par Open Water Analytics, une communauté qui travaille avec l\'Agence de protection de l\'environnement des États-Unis, laquelle a publié la version 2.2.0 en décembre 2019. Le rapport de calcul l\'appelle 2.3.05, car le moteur écrit le dernier nombre sur deux chiffres. Il arrive sur cette page via epanet-js 0.9.0 de Luke Butler, sous licence MIT, et il s\'exécute dans votre navigateur : votre réseau n\'est jamais envoyé où que ce soit pour être calculé.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Exemple sur Net1 : une pompe au-delà de sa courbe';
$ec_lang['lpn_guide_nt_example_def']='Ouvrez l\'exemple Net1 et choisissez <strong>Eau</strong>, <strong>Bibliothèques</strong>. La courbe 1, Pump Curve for Pump 9, a un point, 1500 gpm à 250 ft. La charge à débit nul est de 333.3 ft et le débit le plus élevé est de 3000 gpm. À 3500 gpm, ce qui dépasse la fin de la courbe, la courbe donne une charge de −120.4 ft. Le solveur EPANET rapporte cette même charge, une perte de 120.4 ft à travers la pompe, et avertit que les pompes ne peuvent pas fournir assez de débit ou de charge.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Ouvrez l\'exemple Net1, appuyez sur Ctrl+K et tapez critical. Menus montre la ligne <strong>Analyse de criticité…</strong> sous <strong>Eau</strong>, <strong>Analyser</strong>. Boîtes montre les entrées qui la mentionnent, parmi lesquelles <strong>Rechercher et remplacer</strong>, <strong>Débit d\'incendie</strong> et <strong>Analyse de criticité</strong>, et cette entrée. Choisir la ligne indique où se trouve <strong>Analyse de criticité…</strong> dans le menu <strong>Analyser</strong>, et ne l\'exécute pas.</p>';
$ec_lang['lpn_id_invalid']='Entrez un identifiant sans espace ni guillemets.';
$ec_lang['lpn_id_taken']='Cet identifiant est déjà utilisé.';
$ec_lang['lpn_diag_no_fixed_head']='Ajoutez un réservoir ou une bâche. Le réseau a besoin d\'au moins un niveau d\'eau connu avant de pouvoir être résolu.';
$ec_lang['lpn_diag_dangling_link']='Une conduite ou une pompe se connecte à un nœud qui n\'existe plus :';
$ec_lang['lpn_diag_unreachable']='Ces nœuds n\'ont aucun chemin vers un réservoir ou une bâche :';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Exclus de ce calcul parce qu\'aucun chemin ne les relie à un réservoir ou à une bâche : {ids}';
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
$ec_lang['lpn_engine_fetching']='Téléchargement du solveur EPANET. Il est téléchargé une fois puis conservé sur cet appareil, et fonctionne donc hors ligne ensuite.';
$ec_lang['lpn_engine_ready']='Le solveur EPANET est maintenant sur cet appareil, et fonctionne hors ligne.';
$ec_lang['lpn_engine_unavailable']='Impossible de télécharger le solveur EPANET, requis pour résoudre ce réseau. Après une connexion à internet, le solveur est conservé sur cet appareil.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Ce réseau ne peut pas être résolu sans le solveur EPANET. {reason}';
$ec_lang['lpn_engine_needed_loading']='Chargement du solveur EPANET pendant que vous construisez. Les résultats seront disponibles une fois le chargement terminé.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Progression du chargement du solveur';
$ec_lang['lpn_engine_wait']='Chargement du solveur. Les résultats seront momentanément retardés. Continuez à travailler.';
$ec_lang['lpn_engine_wait_pct']='Solveur chargé à {percent} %.';
$ec_lang['lpn_engine_wait_bytes']='Solveur : {kb} Ko chargés jusqu\'à présent. Le total n\'est pas disponible, le pourcentage d\'avancement est donc inconnu.';
$ec_lang['lpn_engine_needed_failed']='Le solveur EPANET n\'a pas encore été chargé, ne peut pas être chargé, et ce réseau ne peut être résolu que par lui. Il sera chargé lorsque vous serez connecté à internet.';
$ec_lang['lpn_engine_needed_failed_why']='Ce réseau ne peut être résolu que par le solveur EPANET. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Ces vannes sont raccordées directement à un réservoir ou à une bâche, qui fixe la ligne piézométrique à ce nœud ; la vanne n\'a donc rien à réguler. Insérez une courte conduite entre la vanne et le réservoir ou la bâche :';
$ec_lang['lpn_diag_not_converged']='Aucune solution n\'a été trouvée. Vérifiez l\'absence de valeurs impossibles, comme un diamètre nul.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Le calcul n\'a pas convergé. Ces nombres sont ceux du dernier essai, pas un résultat. Ne les utilisez pas.';
$ec_lang['lpn_diag_not_converged_trials']='Il s\'est arrêté après {iterations} essais.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Il s\'est arrêté après {iterations} essais, à une erreur relative de {error}, qui n\'a pas atteint le réglage de précision de {accuracy}.';
$ec_lang['lpn_field_roughness']='Rugosité';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='C de Hazen-Williams. Un nombre plus élevé signifie une conduite plus lisse : environ 150 pour un plastique neuf, 130 pour un acier ou une fonte neufs, et 100 pour une conduite ancienne.';
$ec_lang['lpn_field_length']='Longueur';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Longueur de la conduite. Lorsque Auto est coché, la longueur est mesurée le long de la pente : la longueur dessinée combinée à la différence de cote entre les deux nœuds d\'extrémité.';
$ec_lang['lpn_field_from']='De';
$ec_lang['lpn_field_to']='À';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Aucun nœud n\'a l\'ID {id}.';
$ec_lang['lpn_link_end_same']='Les nœuds De et À doivent être différents.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Diviser la conduite {id} à ce nœud ?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, sommet {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} placé à l\'emplacement de {target}. Les deux nœuds ne sont pas connectés.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} déplacé à l\'emplacement de {target}. Les deux nœuds ne sont pas connectés.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, point {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Type de vanne';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Type de vanne. Une vanne de réglage (TCV) applique une perte fixe. Les PRV, PSV et FCV maintiennent une pression ou un débit, et s\'ouvrent complètement, se ferment ou se ferment partiellement selon l\'évolution des conditions hydrauliques. Une PBV retire une pression fixe, et une GPV suit une courbe de perte de charge. Les types régulent des propriétés hydrauliques différentes ; des réglages peuvent donc être perdus lorsque le type est changé.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Réglage (TCV)';
$ec_lang['lpn_valve_type_prv']='Réductrice de pression (PRV)';
$ec_lang['lpn_valve_type_psv']='Stabilisatrice de pression (PSV)';
$ec_lang['lpn_valve_type_fcv']='Régulation de débit (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Brise-pression (PBV)';
$ec_lang['lpn_valve_type_gpv']='Usage général (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Perte de pression';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='La pression que la vanne supprime. Une vanne brise-pression retire toujours exactement cette pression, quel que soit le sens de circulation de l\'eau. C\'est une chute de pression à travers la vanne, pas une pression à maintenir.';
$ec_lang['lpn_inp_drop_gpv_curve']='Cette vanne désigne une courbe de perte de charge absente du fichier. La vanne a été importée sans courbe ; elle reste donc entièrement ouverte jusqu\'à ce qu\'une courbe soit choisie.';
$ec_lang['lpn_gpv_curve_source']='Courbe de perte de charge de la vanne';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='La courbe de la fenêtre Bibliothèques qui donne la perte de charge à travers cette vanne pour chaque débit. Plusieurs vannes peuvent utiliser la même courbe, et la modifier là change toutes ces vannes.';
$ec_lang['lpn_field_valve_setting_pressure']='Consigne de pression';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Une vanne réductrice de pression maintient la pression de son côté aval à cette valeur ou en dessous. Une vanne stabilisatrice de pression maintient la pression de son côté amont à cette valeur ou au-dessus.';
$ec_lang['lpn_field_valve_setting_flow']='Consigne de débit';
$ec_lang['lpn_field_valve_setting_flow_tip']='Le débit maximal que la vanne laisse passer. Lorsqu\'un débit inférieur à cette valeur cherche à passer, la vanne reste complètement ouverte et n\'ajoute aucune perte.';
$ec_lang['lpn_field_valve_setting']='Consigne';
$ec_lang['lpn_field_valve_setting_loss']='Coefficient de perte';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='La charge que la vanne de réglage élimine, comptée comme un multiple de la hauteur de vitesse. Utilisez 0 pour une vanne complètement ouverte. Ce nombre unique constitue toute la perte d\'une vanne de réglage.';
$ec_lang['lpn_field_valve_diameter_tip']='Diamètre de l\'ouverture de la vanne. La vitesse dans la vanne est calculée à partir de ce diamètre, et la perte à partir de cette vitesse.';
$ec_lang['lpn_field_valve_km_tip']='Perte à travers le corps de la vanne lorsqu\'elle est complètement ouverte, en plus de toute perte due au réglage de la vanne. Elle est exprimée en multiple de la hauteur de vitesse. Utilisez 0 pour l\'ignorer.';
$ec_lang['lpn_field_km']='Coefficient de perte de charge singulière, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Perte singulière, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Courbe de charge de la pompe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='La courbe de la fenêtre Bibliothèques qui donne la charge qu\'ajoute cette pompe pour chaque débit. Plusieurs pompes peuvent utiliser la même courbe, et la modifier là change toutes ces pompes.';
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
$ec_lang['lpn_field_desc']='Description';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Balise';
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
$ec_lang['lpn_field_tag_tip']='Une balise peut porter le sens que vous voulez, comme une zone de pression ou un ordre de travail. Aucun calcul, ici ou dans EPANET, ne la lit. Une balise est un seul mot : EPANET arrête la lecture au premier espace, donc un espace est refusé pendant la saisie. Elle est importée et exportée avec le fichier EPANET.';
$ec_lang['lpn_pump_effic_curve']='Courbe de rendement de la pompe';
$ec_lang['lpn_pump_effic_curve_tip']='La courbe, dans la fenêtre Bibliothèques, qui indique le rendement de cette pompe pour chaque débit. Plusieurs pompes peuvent utiliser la même courbe, et la modifier là-bas change toutes ces pompes. Cette pompe ne conserve que la référence ; les points eux-mêmes se lisent et se modifient sous Bibliothèques, Courbes.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Aucune courbe choisie';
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
$ec_lang['lpn_curve_kind_head']='Charge de pompe';
$ec_lang['lpn_curve_kind_effic']='Rendement de pompe';
$ec_lang['lpn_curve_kind_volume']='Volume de bâche';
$ec_lang['lpn_curve_kind_headloss']='Perte de charge de vanne';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Type non indiqué';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Vol.';
$ec_lang['lpn_pump_effic_col']='Rendement';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Aucune courbe de rendement n\'est choisie pour cette pompe ; elle fonctionne donc au rendement fixé pour tout le réseau, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Cette pompe indique une courbe de rendement appelée {name}, que rien dans ce projet ne définit, elle fonctionne donc au rendement fixé pour tout le réseau, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Mode : Sélectionner. Sélectionnez un élément, une étiquette ou un Texte pour le voir ou le modifier. Faites glisser pour déplacer un nœud, une étiquette ou un Texte. Utilisez l\'outil Sommets pour ajouter ou retirer les coudes d\'une conduite.';
$ec_lang['lpn_mode_delete']='Mode : Supprimer. Cliquez sur un élément de la carte pour le supprimer.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Mode : Sommets. Les sommets de chaque conduite sont affichés sous forme de petites poignées carrées. Indiquez un point sur une conduite pour ajouter un sommet, sélectionnez une poignée pour le retirer, ou faites glisser une poignée pour le déplacer. Rien d\'autre sur la carte ne peut être modifié dans ce mode.';
$ec_lang['lpn_mode_zoom_window']='Mode : Fenêtre de zoom. Indiquez deux coins opposés d\'un rectangle, ou faites-en glisser un, sur la carte pour zoomer dessus.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Rien n\'est sélectionné. Sélectionnez d\'abord un élément sur la carte, puis appuyez sur Suppr.';
$ec_lang['lpn_mode_add_junction']='Mode : Ajouter une jonction. Indiquez un emplacement sur la carte pour placer une jonction. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_reservoir']='Mode : Ajouter un réservoir. Indiquez un emplacement sur la carte pour placer un réservoir. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_tank']='Mode : Ajouter une bâche. Indiquez un emplacement sur la carte pour placer une bâche. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_pipe']='Mode : Ajouter une conduite. Sélectionnez un nœud de départ puis un nœud d\'arrivée pour les relier. Indiquez des points dans l\'espace libre entre les deux pour courber la ligne, ou appuyez sur Échap pour recommencer. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_pump']='Mode : Ajouter une pompe. Sélectionnez un nœud de départ puis un nœud d\'arrivée pour les relier. Indiquez des points dans l\'espace libre entre les deux pour courber la ligne, ou appuyez sur Échap pour recommencer. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_valve']='Mode : Ajouter une vanne. Sélectionnez un nœud de départ puis un nœud d\'arrivée pour les relier. Indiquez des points dans l\'espace libre entre les deux pour courber la ligne, ou appuyez sur Échap pour recommencer. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Mode : Ajouter du texte. Indiquez un emplacement sur la carte pour placer un Texte. Indiquez un emplacement près d\'un nœud pour attacher le Texte à ce nœud. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_chain']='Mode : Chaîne jonction-conduite. Indiquez un point sur la carte pour ajouter une jonction, puis indiquez chaque point suivant pour ajouter une conduite et une jonction. Indiquez un nœud existant pour continuer à partir de lui. Appuyez sur Échap pour terminer la chaîne. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_mode_add_shape']='Mode : Ajouter une figure. Indiquez chaque point. Indiquez de nouveau le dernier point ou appuyez sur Entrée pour terminer ; indiquez le premier point pour fermer un polygone.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Utilisez ce mode pour sélectionner, déplacer et faire glisser des éléments et des Textes sur la carte, ou pour déplacer la carte. C\'est le mode par défaut. Appuyez une fois sur Échap pour annuler l\'action en cours ; appuyez de nouveau sur Échap pour annuler la sélection.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Changer la méthode de frottement ne modifie pas les valeurs de rugosité déjà saisies sur vos conduites, et une rugosité pour une méthode n\'a aucun sens pour une autre. Vérifiez chaque conduite après ce changement. Continuer quand même ?';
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
$ec_lang['lpn_field_closed']='Fermée';
$ec_lang['lpn_field_closed_tip']='Ferme cette conduite pour qu\'aucune eau ne puisse y passer. La conduite reste sur le dessin et conserve toutes ses valeurs, et vous pouvez la rouvrir à tout moment.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Longitude';
$ec_lang['lpn_field_lat']='Latitude';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Nord';
$ec_lang['lpn_field_easting']='Est';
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
$ec_lang['lpn_field_coord_tip']='Saisissez une position en coordonnées pour placer ce nœud exactement. Dans un scénario, cette position ne s\'applique qu\'à ce scénario, tout comme le fait de le faire glisser ; dans Base, elle place le nœud partout.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='Ceci est hors de la carte. En pseudo-Mercator, la latitude va de -85,05 à 85,05 et la longitude de -180 à 180.';
$ec_lang['lpn_field_text_size']='Facteur de taille';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Afficher à tous les niveaux de zoom';
$ec_lang['lpn_field_text_all_zoom_tip']='Garde ce texte sur le dessin quel que soit le niveau de zoom arrière. Décochez-le pour que le texte se masque avec les autres étiquettes dès que la vue est plus large que le seuil d\'affichage des étiquettes défini sous Carte.';
$ec_lang['lpn_tool_labels']='Étiquettes';
$ec_lang['lpn_labels_heading_node']='Étiquettes des nœuds';
$ec_lang['lpn_labels_heading_link']='Étiquettes des liaisons';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Appliquer à tous';
$ec_lang['lpn_settings_apply_to_all_tip']='Dans chaque élément de ce type déjà dessiné, le préfixe de l\'ID est remplacé par ce texte. Chacun conserve le numéro qui termine son ID. Un ID qui ne se termine pas par un nombre n\'est pas modifié.';
$ec_lang['lpn_confirm_apply_prefix']='Renommer les éléments ({n}) pour que leurs ID commencent par {prefix} ? Chacun conserve le numéro qui termine son ID.';
$ec_lang['lpn_prefix_applied']='Éléments renommés : {n}. Éléments laissés tels quels : {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Texte ajouté après le gradient de perte de charge sur les étiquettes de la carte. Ne saisissez pas de signe pourcentage ici. Il est ajouté automatiquement lorsque l\'unité est le pourcentage.';
$ec_lang['lpn_labels_separator']='Texte entre les valeurs';
$ec_lang['lpn_labels_separator_tip']='Texte entre une propriété et la suivante sur une étiquette. Un espace par défaut.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Ordre de masquage';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='L\'ordre dans lequel les valeurs sont abandonnées lorsqu\'une étiquette ne tient pas. La valeur numérotée 1 est abandonnée en premier. Lorsqu\'il ne reste plus qu\'une seule valeur et que deux étiquettes se chevauchent encore, l\'une d\'elles est masquée : celle dont la demande est la plus faible, dont la pression est la plus proche du milieu de la plage, ou dont la cote ou la charge ressemble le plus à celle des nœuds voisins.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Avant';
$ec_lang['lpn_labels_col_after']='Après';
$ec_lang['lpn_labels_col_decimals']='Décimales';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='L\'ordre dans lequel les valeurs apparaissent sur une étiquette. La valeur numérotée 1 vient en premier : en haut d\'une étiquette empilée, et au début d\'une étiquette sur une seule ligne.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Utiliser les unités';
$ec_lang['lpn_labels_use_units_tip']='Cochez pour afficher l\'unité dans la case Après et sur l\'étiquette, et pour la maintenir à jour lorsque les unités changent. Décochez pour saisir votre propre texte dans Après.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='État initial';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Couleurs des nœuds';
$ec_lang['lpn_settings_sym_link_colors']='Couleurs des liaisons';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Image de fond...';
$ec_lang['lpn_backdrop_add']='Ajouter';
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
$ec_lang['lpn_backdrop_scale']='Échelle par pointage';
$ec_lang['lpn_backdrop_scale_entry']='Échelle par fichier de géoréférencement ou taille de pixel';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Mettre à l\'échelle depuis la taille actuelle, autour d\'un point choisi';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Indiquez le point de l\'image de fond qui doit rester à sa place.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Mettre à l\'échelle depuis sa taille actuelle. 1 la garde identique, 1,1 l\'agrandit de 10 %, 0,9 la réduit de 10 %.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Indiquez la taille d\'un pixel sur la carte, ou collez le contenu complet du fichier de géoréférencement de l\'image';
$ec_lang['lpn_backdrop_scale_entry_bad']='Saisissez un nombre pour la taille d\'un pixel sur la carte, ou collez les six lignes d\'un fichier de géoréférencement.';
$ec_lang['lpn_backdrop_wld_bad']='Ce fichier de géoréférencement fait pivoter, inverse ou déforme l\'image de façon inégale. La carte ne peut que déplacer une image et la redimensionner de façon identique dans les deux directions ; le fichier n\'a donc pas été utilisé.';
$ec_lang['lpn_backdrop_unreadable']='Votre navigateur web ne peut pas afficher cette image. Enregistrez-la au format PNG ou JPEG, puis ajoutez-la de nouveau.';
$ec_lang['lpn_backdrop_position']='Déplacer';
$ec_lang['lpn_backdrop_remove']='Retirer';
$ec_lang['lpn_backdrop_remove_confirm']='Retirer l\'image de fond ?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Carte du monde…';
$ec_lang['lpn_map_attach_tip']='Attache la carte du monde à ce projet sans le modifier autrement.';
$ec_lang['lpn_map_attach_add']='Attacher';
$ec_lang['lpn_map_attach_readjust']='Réajuster';
$ec_lang['lpn_map_attach_readjust_tip']='Retourne à l\'étape 2 du processus d\'attachement de la carte.';
$ec_lang['lpn_map_attach_scale_from']='Mettre à l\'échelle depuis la taille actuelle…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Met la carte à l\'échelle depuis sa taille actuelle, autour du milieu de votre dessin. 1 la laisse inchangée, 1,1 l\'agrandit de 10 %, 0,9 la réduit de 10 %.';
$ec_lang['lpn_map_attach_scale_from_bad']='Saisissez un seul nombre supérieur à zéro.';
$ec_lang['lpn_map_attach_scale_from_done']='La carte est redimensionnée, et votre dessin ainsi que chacune de ses coordonnées restent exactement ce qu\'ils étaient.';
$ec_lang['lpn_map_attach_none']='Aucune carte du monde n\'est encore attachée à ce projet. Utilisez d\'abord Carte, Carte du monde, Attacher.';
$ec_lang['lpn_map_attach_remove']='Détacher';
$ec_lang['lpn_map_attach_remove_tip']='Détache la carte du monde. N\'affecte pas le réseau.';
$ec_lang['lpn_map_attach_done']='La carte du monde est maintenant affichée derrière le dessin, et le projet est inchangé. Utilisez Carte, Carte du monde, Détacher pour la retirer.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='La carte du monde est détachée, et le réseau n\'est pas affecté.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Le dessin est sur une carte du monde entier, dans l\'océan, à la latitude zéro et à la longitude zéro. Trouvez d\'abord l\'emplacement du projet : déplacez et zoomez la carte derrière le dessin, recherchez un nom de lieu, ou saisissez une latitude et une longitude. Le dessin lui-même ne bouge pas.';
$ec_lang['lpn_mapgeo_step1']='Étape 1 sur 2 : trouver l\'emplacement du projet';
$ec_lang['lpn_mapgeo_step2']='Étape 2 sur 2 : ajuster la carte derrière votre dessin';
$ec_lang['lpn_mapgeo_hint1']='Déplacez et zoomez la carte derrière votre dessin, ou recherchez un lieu, ou saisissez une latitude et une longitude. Puis appuyez sur Placer approximativement.';
$ec_lang['lpn_mapgeo_readjust_intro']='Le dessin est là où il a été placé la dernière fois. Pour le déplacer ailleurs, déplacez et zoomez la carte derrière le dessin, recherchez un nom de lieu, ou saisissez une latitude et une longitude. Le dessin lui-même ne bouge pas.';
$ec_lang['lpn_mapgeo_hint2']='Faites glisser n\'importe où pour faire coulisser la carte sous votre dessin. Votre dessin et chacune de ses coordonnées restent exactement où ils sont. Appuyez sur Géoréférencer ici quand la carte convient.';
$ec_lang['lpn_mapgeo_gestures']='Le zoom déplace votre dessin et la carte ensemble, afin que vous puissiez voir à quel point ils s\'alignent. Faire glisser ne déplace que la carte.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Faire pivoter la carte';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} degrés';
$ec_lang['lpn_mapgeo_dial_size']='Taille de la carte';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} fois';
$ec_lang['lpn_mapgeo_dial_help']='Faites glisser les deux curseurs, ou saisissez une valeur dans les cases au-dessus, pour agrandir ou réduire la carte et la faire pivoter. Le milieu de chaque curseur correspond à l\'ajustement obtenu à l\'étape 1, sans modification : 1 et 0 signifient donc « ne rien changer ». Les touches fléchées fonctionnent sur les deux.';
$ec_lang['lpn_mapgeo_place']='Placer approximativement';
$ec_lang['lpn_mapgeo_finish']='Géoréférencer ici';
$ec_lang['lpn_mapgeo_cancelled']='La carte du monde est rétablie à sa position précédente, et le dessin n\'a pas été déplacé.';
$ec_lang['lpn_mapgeo_locked']='Terminez avec le bouton Géoréférencer ici, ou appuyez sur Annuler, avant de changer de projet ou d\'enregistrer. Le placement de la carte du monde n\'est pas terminé.';
$ec_lang['lpn_backdrop_scale_prompt1']='Indiquez deux points de l\'image de fond, par exemple les deux extrémités d\'une échelle graphique. Saisissez ensuite la distance réelle qui les sépare.';
$ec_lang['lpn_backdrop_scale_prompt2']='Distance réelle entre les deux points';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Indiquez le point de base (sur l\'image) pour le déplacement.';
$ec_lang['lpn_backdrop_position_prompt2']='Choisissez la méthode pour le point de destination, puis appuyez sur Continuer.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Ajustement de l\'image de fond.';
$ec_lang['lpn_backdrop_target_label']='Le déplacer vers :';
$ec_lang['lpn_backdrop_target_node']='Un nœud';
$ec_lang['lpn_backdrop_target_free']='N\'importe quel point de la carte';
$ec_lang['lpn_backdrop_target_coords']='Coordonnées saisies';
$ec_lang['lpn_backdrop_coords_prompt']='Saisissez les X,Y vers lesquels ce point doit se déplacer';
$ec_lang['lpn_backdrop_continue']='Continuer';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Paramètres';
$ec_lang['lpn_settings_show_titles']='Afficher les titres de page';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Masquer ces titres';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Afficher l\'aide de sélection';
$ec_lang['lpn_settings_area_hint_tip']='Affiche l\'invite au-dessus de la carte qui indique l\'étape suivante pendant la sélection d\'une zone.';
$ec_lang['lpn_settings_hover_card']='Afficher toutes les propriétés au survol';
$ec_lang['lpn_settings_hover_card_tip']='Laissez le pointeur sur un nœud, une liaison ou un client pour voir toutes ses propriétés, mises en forme comme indiqué dans les Paramètres, à toute échelle, que l\'étiquette tienne ou non sur la carte. Ce paramètre s\'applique à ce navigateur, non au projet.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Afficher les marques de valeurs personnalisées sur la carte';
$ec_lang['lpn_settings_override_marks_tip']='Affiche l\'anneau ambré sur un élément ayant une valeur personnalisée dans le scénario ouvert, et l\'anneau gris en tirets sur un élément qui en hérite une. Le volet Tableaux marque les valeurs personnalisées dans les deux cas. Carte, Carte épurée masque les anneaux tant qu\'elle est cochée. Ce paramètre s\'applique à ce navigateur, non au projet.';
$ec_lang['lpn_clean_map']='Carte épurée';
$ec_lang['lpn_clean_map_tip']='Cochée : les boutons de zoom, le bouton carte des rues et satellite, la ligne Mode, les messages et le bouton Messages, le bouton de commentaires et les anneaux de valeurs personnalisées sont masqués. Décochée : ils sont affichés. Seul un message indiquant qu\'un calcul n\'a donné aucune réponse reste sur la carte. Les messages masqués sont toujours conservés, et Messages les affiche de nouveau lorsque la case est décochée. Ce paramètre s\'applique à ce navigateur, non au projet.';
$ec_lang['lpn_settings_theme']='Thème';
$ec_lang['lpn_settings_theme_tip']='Choisissez l\'aspect de la page : ses couleurs et, dans certains thèmes, ses formes et sa typographie. Chaque carte montre le thème sur cette page avant qu\'il soit choisi. Système suit le réglage de l\'appareil. À l\'écran, la carte suit aussi le thème ; les pages imprimées, les captures d\'écran et les fichiers exportés sont toujours dessinés en Clair. Ce paramètre s\'applique à ce navigateur, non au projet.';
$ec_lang['lpn_theme_system']='Système';
$ec_lang['lpn_theme_light']='Clair';
$ec_lang['lpn_theme_dark']='Sombre';
$ec_lang['lpn_settings_id_prefixes']='Préfixes d\'identifiant';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Valeurs de création';
$ec_lang['lpn_settings_defaults_note']='Utilisé pour les éléments que vous créez à partir de maintenant. Les éléments existants ne sont pas modifiés.';
$ec_lang['lpn_settings_push_note']='Seules les propriétés dont les étiquettes sont actuellement affichées sont appliquées.';
$ec_lang['lpn_settings_push_btn']='Appliquer ces valeurs de création à tous les éléments existants';
$ec_lang['lpn_push_confirm']='Remplacer ces propriétés sur tous les éléments existants par les valeurs actuellement définies pour les nouveaux éléments ? Les valeurs que vous avez saisies seront écrasées. Vous pouvez annuler cette action.';
$ec_lang['lpn_push_properties']='Propriétés :';
$ec_lang['lpn_push_assets']='Nœuds et conduites :';
$ec_lang['lpn_push_none_displayed']='Aucune valeur initiale n\'est actuellement affichée comme étiquette, donc il n\'y a rien à appliquer. Activez les étiquettes des propriétés voulues dans le panneau Étiquettes, puis réessayez.';
$ec_lang['lpn_push_nothing']='Aucun élément existant ne possède l\'une des propriétés appliquées.';
$ec_lang['lpn_push_no_change']='Tous les éléments ont déjà ces valeurs ; rien ne changerait donc.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Propriétés personnalisées';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Propriétés définies par l\'utilisateur. Enregistrées avec le projet et les scénarios comme toutes les autres propriétés.';
$ec_lang['lpn_cp_design']='Conception';
$ec_lang['lpn_cp_design_tip']='Une ligne par propriété personnalisée ; chacune s\'ouvre pour afficher : Clé, Étiquette, S\'applique à, Valider comme, Autoriser ou restreindre, le champ de caractères nommé par ce choix, Limite inférieure de longueur, Limite supérieure de longueur, Limite basse, Limite haute.';
$ec_lang['lpn_cp_add']='Ajouter une propriété personnalisée';
$ec_lang['lpn_cp_add_tip']='Ajoute une ligne au tableau de conception et l\'ouvre pour modification.';
$ec_lang['lpn_cp_remove_tip']='Retire cette propriété personnalisée de la liste des propriétés personnalisées. Les valeurs déjà saisies sur les éléments restent dans le projet et reviennent si une propriété de même clé est de nouveau définie.';
$ec_lang['lpn_cp_none']='Aucune propriété personnalisée n\'est encore conçue.';
$ec_lang['lpn_cp_unnamed']='Pas encore nommée';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Clé';
$ec_lang['lpn_cp_key_tip']='Clé : une propriété est enregistrée sous ce nom. Les espaces ne sont pas autorisés, et un préfixe est ajouté automatiquement pour que votre clé ne puisse jamais entrer en collision avec un champ intégré.';
$ec_lang['lpn_cp_label']='Étiquette';
$ec_lang['lpn_cp_label_tip']='Étiquette : apparaît dans la boîte des propriétés, dans Rechercher et en tête d\'une colonne de tableau.';
$ec_lang['lpn_cp_applies']='S\'applique à';
$ec_lang['lpn_cp_applies_tip']='S\'applique à : liste de préfixes d\'ID séparés par des virgules pour les éléments qui utilisent cette propriété, par exemple J,L,R.';
$ec_lang['lpn_cp_validate']='Valider comme';
$ec_lang['lpn_cp_validate_tip']='Valider comme : le format que doit avoir une valeur valide. Les règles de casse ne s\'appliquent qu\'à l\'alphabet anglais. Choisissez Ne pas valider pour accepter toute valeur.';
$ec_lang['lpn_cp_restrict']='Restreindre ces caractères';
$ec_lang['lpn_cp_restrict_tip']='Restreindre ces caractères :';
$ec_lang['lpn_cp_allow_tip']='N\'autoriser que ces caractères :';
$ec_lang['lpn_cp_characters_tip']='« @ » désigne n\'importe quelle lettre ; « # » désigne n\'importe quel chiffre, et vous devez lister séparément « - », « . » et « , » s\'ils sont autorisés ; et les espaces doivent se trouver entre d\'autres caractères.';
$ec_lang['lpn_cp_restrict_mode']='Autoriser ou restreindre';
$ec_lang['lpn_cp_restrict_mode_tip']='Autoriser ou restreindre : les caractères indiqués sont soit les seuls qu\'une valeur puisse utiliser, soit ceux qu\'elle ne peut pas utiliser.';
$ec_lang['lpn_cp_restrict_allow']='Autoriser uniquement ces caractères';
$ec_lang['lpn_cp_minlength']='Limite inférieure de longueur';
$ec_lang['lpn_cp_minlength_tip']='Limite inférieure de longueur : toute saisie plus courte est signalée, ce qui permet de repérer les entrées vides ou incomplètes.';
$ec_lang['lpn_cp_length']='Limite supérieure de longueur';
$ec_lang['lpn_cp_length_tip']='Limite supérieure de longueur : toute saisie plus longue est signalée.';
$ec_lang['lpn_cp_low']='Limite basse';
$ec_lang['lpn_cp_low_tip']='Limite basse : c\'est la plus petite valeur attendue. Les nombres sont comparés en tant que nombres et le texte dans l\'ordre alphabétique.';
$ec_lang['lpn_cp_high']='Limite haute';
$ec_lang['lpn_cp_high_tip']='Limite haute : c\'est la plus grande valeur attendue. Les nombres sont comparés en tant que nombres et le texte dans l\'ordre alphabétique.';
$ec_lang['lpn_cp_val_none']='Ne pas valider';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Nombre .';
$ec_lang['lpn_cp_val_number_comma']='Nombre ,';
$ec_lang['lpn_cp_val_integer']='Entier';
$ec_lang['lpn_cp_val_upper']='MAJUSCULES';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label} : {reason} La valeur est conservée exactement telle que vous l\'avez saisie.';
$ec_lang['lpn_valwarn_diameter']='Le diamètre d\'une conduite ou d\'une vanne est normalement compris entre {min} et {max} {unit}. Vérifiez le nombre et l\'unité de diamètre.';
$ec_lang['lpn_valwarn_hw']='Un C de Hazen-Williams est normalement compris entre {min} et {max}. Un nombre hors de cette plage est souvent une rugosité destinée à une autre méthode de frottement.';
$ec_lang['lpn_valwarn_manning']='Un n de Manning est normalement compris entre {min} et {max}. Un nombre hors de cette plage est souvent une rugosité destinée à une autre méthode de frottement.';
$ec_lang['lpn_valwarn_dw']='Une rugosité de Darcy-Weisbach est normalement supérieure à 0 et au plus égale à {max} {unit}. Un nombre plus grand est souvent un C de Hazen-Williams ou un n de Manning.';
$ec_lang['lpn_valwarn_positive']='EPANET n\'accepte ici ni zéro ni un nombre négatif.';
$ec_lang['lpn_valwarn_negative']='EPANET n\'accepte pas ici de nombre négatif.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET n\'accepte pas cette bâche. La profondeur d\'eau minimale ne doit pas dépasser la profondeur d\'eau, et la profondeur d\'eau ne doit pas dépasser la profondeur d\'eau maximale.';
$ec_lang['lpn_cp_bad_number']='Cette valeur n\'est pas un nombre, comme l\'exige cette propriété.';
$ec_lang['lpn_cp_bad_integer']='Cette valeur n\'est pas un nombre entier, comme l\'exige cette propriété.';
$ec_lang['lpn_cp_bad_case']='Cette valeur n\'est pas en MAJUSCULES, comme l\'exige cette propriété.';
$ec_lang['lpn_cp_bad_chars']='Cette valeur utilise un caractère que cette propriété n\'autorise pas.';
$ec_lang['lpn_cp_bad_space']='Les espaces ne sont autorisés qu\'entre d\'autres caractères.';
$ec_lang['lpn_cp_bad_minlength']='Cette valeur est plus courte que ce que cette propriété autorise.';
$ec_lang['lpn_cp_bad_length']='Cette valeur est plus longue que ce que cette propriété autorise.';
$ec_lang['lpn_cp_bad_low']='Cette valeur est inférieure à la limite basse de cette propriété.';
$ec_lang['lpn_cp_bad_high']='Cette valeur est supérieure à la limite haute de cette propriété.';
$ec_lang['lpn_cp_key_needed']='Donnez à cette propriété personnalisée une clé sans espaces.';
$ec_lang['lpn_cp_key_taken']='Une autre propriété personnalisée utilise déjà cette clé.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Scénario';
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
$ec_lang['lpn_scenario_overrides']='Nb de valeurs personnalisées';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='L\'anneau ambré signifie que cet élément a une valeur personnalisée dans le scénario {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='L\'anneau gris en tirets signifie que le scénario {name} hérite pour cet élément d\'une valeur personnalisée de son scénario ou de son alternative parent.';
$ec_lang['lpn_scenario_overrides_tip']='Chaque valeur personnalisée est marquée sur la carte par un anneau ambré. Passez à {base} ou à un autre scénario parent pour voir le dessin sans elles.';
$ec_lang['lpn_scenario_menu']='Scénarios';
$ec_lang['lpn_scenario_tip']='L\'ensemble de valeurs que le dessin affiche et que la page résout en ce moment. Cliquez pour changer de scénario, ou pour en ajouter, renommer ou supprimer un.';
$ec_lang['lpn_scenario_new']='Nouveau scénario…';
$ec_lang['lpn_scenario_new_name']='Scénario {n}';
$ec_lang['lpn_scenario_prompt_name']='Nom de ce scénario';
$ec_lang['lpn_scenario_rename']='Renommer le scénario…';
$ec_lang['lpn_scenario_delete']='Supprimer le scénario';
$ec_lang['lpn_scenario_delete_ask']='Supprimer le scénario {name} ? Le dessin lui-même n\'est pas modifié.';
$ec_lang['lpn_scenario_delete_goes']='Ses valeurs personnalisées ({n}) sont supprimées avec lui.';
$ec_lang['lpn_scenario_delete_stays']='Ces alternatives qu\'il utilise restent dans le projet : {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Le scénario {name} ne peut pas être supprimé, car il a des enfants : {list}. Supprimez-les d\'abord, ou déplacez-les sous un autre parent.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} est exclu du réseau dans {scenario}. Il reste dans le dessin et dans les autres scénarios.';
$ec_lang['lpn_scenario_delete_in_base']='Pour le retirer du dessin, supprimez-le dans le scénario {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} est supprimé. Il faisait partie de {scenario} seulement.';
$ec_lang['lpn_scenario_delete_blocked']='{id} n\'est pas supprimé, car la liaison {link} se termine à ce nœud, et cette liaison existe aussi en dehors de {scenario}. Pour supprimer les deux, supprimez-les dans le scénario {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Mode de base';
$ec_lang['lpn_scenario_basic_tip']='Cochée : les alternatives sont masquées et automatiques, chaque scénario affiche ses valeurs personnalisées comme les siennes, et tous les nouveaux scénarios sont des enfants du scénario Base ; le Gestionnaire de scénarios affiche une liste de scénarios, et le tableau Scénarios n\'est pas affiché. Décochée : le Gestionnaire de scénarios affiche son arborescence et le tableau Scénarios est affiché, et les alternatives peuvent être partagées entre scénarios. Le Mode de base est désactivé lorsqu\'un projet a des relations entre scénarios et alternatives que le Mode de base ne peut pas afficher.';
$ec_lang['lpn_scenario_basic_misfit']='Ce projet a des relations entre scénarios et alternatives qui ne sont pas compatibles avec le Mode de base des scénarios ; le Mode de base est donc désactivé.';
$ec_lang['lpn_scenario_basic_misfit_base']='Le scénario Base utilise une alternative autre que Base.';
$ec_lang['lpn_scenario_copy']='Copier le scénario';
$ec_lang['lpn_scenario_copy_tip']='Copie le scénario ouvert et ses valeurs personnalisées, et ouvre la copie.';
$ec_lang['lpn_scenario_copy_off']='Copier le scénario fonctionne en Mode de base. Avec le Mode de base désactivé, ajoutez un scénario et choisissez ses alternatives dans le tableau Scénarios.';
$ec_lang['lpn_sm_title']='Gestionnaire de scénarios';
$ec_lang['lpn_sm_menu']='Gestionnaire de scénarios…';
$ec_lang['lpn_pane_tab_scenarios']='Scénarios';
$ec_lang['lpn_sm_col_parent']='Parent';
$ec_lang['lpn_sm_add_child']='Ajouter un enfant';
$ec_lang['lpn_sm_add_base']='Ajouter une base';
$ec_lang['lpn_sm_add_base_tip']='Ajoute un autre scénario Base. Il commence comme une copie de Base, avec ses propres alternatives, et les modifications ultérieures de Base ne le changent pas.';
$ec_lang['lpn_sm_add_base_alt_tip']='Ajoute une autre alternative Base. Elle commence comme une copie des valeurs de Base dans cette catégorie, et les modifications ultérieures de Base ne la changent pas.';
$ec_lang['lpn_sm_delete']='Supprimer l\'élément sélectionné. Un élément utilisé n\'est pas supprimé.';
$ec_lang['lpn_sm_base_kept']='La Base d\'une arborescence n\'est pas supprimée. Une autre Base ajoutée avec Ajouter une base est supprimée lorsque rien ne l\'utilise.';
$ec_lang['lpn_sm_rename']='Renommer';
$ec_lang['lpn_sm_rename_alts_ask']='Renommer les alternatives de même nom ?';
$ec_lang['lpn_sm_make_current']='Rendre actuel';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Ce scénario est déjà le scénario actuel.';
$ec_lang['lpn_sm_none_selected']='Sélectionnez d\'abord un élément dans l\'arborescence.';
$ec_lang['lpn_sm_base_named']='La Base d\'une arborescence n\'est pas renommée.';
$ec_lang['lpn_sm_merge_up']='Fusionner vers le haut';
$ec_lang['lpn_sm_merge_up_tip']='Déplace les valeurs personnalisées de l\'alternative sélectionnée dans une alternative située au-dessus dans l\'arborescence. L\'alternative sélectionnée hérite alors de ces valeurs.';
$ec_lang['lpn_sm_merge_up_root']='Une alternative Base n\'a rien au-dessus dans quoi fusionner.';
$ec_lang['lpn_sm_merge_none']='L\'alternative {name} n\'a aucune valeur personnalisée à fusionner.';
$ec_lang['lpn_sm_merge_pick']='Fusionner les valeurs personnalisées de {name} dans quelle alternative ? Son parent est listé en premier.';
$ec_lang['lpn_sm_merge_ask']='Déplacer les valeurs personnalisées ({n}) de {name} vers le haut dans {target} ? Ensuite, elle en hérite au lieu de les personnaliser. Vous pouvez annuler.';
$ec_lang['lpn_sm_merge_skipped']='{between} personnalise aussi ces valeurs. Elle est ignorée et non modifiée, de sorte que {name} les lira dans {between}, non dans {target} :';
$ec_lang['lpn_sm_merge_line']='{asset} : {property}';
$ec_lang['lpn_sm_copy_up']='Copier vers le haut';
$ec_lang['lpn_sm_copy_up_tip']='Copie les valeurs personnalisées de l\'alternative sélectionnée dans une alternative située au-dessus dans l\'arborescence. L\'alternative sélectionnée conserve ses valeurs personnalisées.';
$ec_lang['lpn_sm_copy_up_root']='Une alternative Base n\'a rien au-dessus dans quoi copier.';
$ec_lang['lpn_sm_copy_none']='L\'alternative {name} n\'a aucune valeur personnalisée à copier.';
$ec_lang['lpn_sm_copy_pick']='Copier les valeurs personnalisées de {name} dans quelle alternative ? Son parent est listé en premier.';
$ec_lang['lpn_sm_copy_ask']='Copier vers le haut les valeurs personnalisées ({n}) de {name} dans {target} ? {name} les conserve comme ses propres valeurs personnalisées. Vous pouvez annuler.';
$ec_lang['lpn_sm_copy_skipped']='{between} personnalise aussi ces valeurs. Elle est ignorée et non modifiée, de sorte qu\'elle conserve ses propres valeurs :';
$ec_lang['lpn_sm_list_overrides']='Gestionnaire des valeurs personnalisées…';
$ec_lang['lpn_sm_list_overrides_tip']='Liste les valeurs personnalisées du scénario par catégorie, chacune avec la valeur héritée qu\'elle remplace, et permet d\'en effacer.';
$ec_lang['lpn_sm_list_overrides_none']='Ce scénario n\'a aucune valeur personnalisée.';
$ec_lang['lpn_ovl_title']='Gestionnaire des valeurs personnalisées : {name}';
$ec_lang['lpn_ovl_note']='Ce sont les valeurs que ce scénario définit lui-même dans les alternatives qu\'il utilise, chacune avec la valeur qu\'elle remplace. Les valeurs dont il hérite ne sont ni listées ni comptées. Effacez une valeur personnalisée pour rétablir la valeur héritée ; Annuler la défait. Sélectionnez un ID pour aller à l\'élément sur la carte.';
$ec_lang['lpn_ovl_clear_selected']='Effacer les valeurs personnalisées sélectionnées';
$ec_lang['lpn_ovl_clear_all']='Effacer toutes les valeurs personnalisées';
$ec_lang['lpn_ovl_clear_all_ask']='Effacer toutes les valeurs personnalisées ({n}) de {name} ? Chaque valeur revient à la valeur héritée. Annuler défait cette opération.';
$ec_lang['lpn_ovl_pick_tip']='Sélectionne cette valeur personnalisée pour le bouton Effacer les valeurs personnalisées sélectionnées.';
$ec_lang['lpn_ovl_bubble_off']='Pas sur la carte';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, déplacé ou redimensionné';
$ec_lang['lpn_ovl_group']='{category} : {alternative}';
$ec_lang['lpn_ovl_col_override']='Valeur personnalisée';
$ec_lang['lpn_ovl_col_inherited']='Valeur héritée';
$ec_lang['lpn_ovl_col_inherited_tip']='La valeur que ce scénario lit sans la valeur personnalisée : la valeur du parent de l\'alternative, ou la valeur de Base.';
$ec_lang['lpn_ovl_same']='(identique)';
$ec_lang['lpn_ovl_same_tip']='Égale à la valeur héritée. C\'est quand même une valeur personnalisée, et elle est comptée.';
$ec_lang['lpn_sm_help']='Comment fonctionnent les scénarios et les alternatives :\n\nEn Mode de base, les alternatives sont masquées et automatiques, et tous les nouveaux scénarios sont des enfants du scénario Base.\n\nAvec le Mode de base désactivé, une arborescence d\'héritage complexe est disponible, et les alternatives peuvent être partagées entre scénarios. Mais le comportement par défaut des modifications lorsqu\'une nouvelle association d\'alternative est nécessaire (en l\'absence de gestion proactive par l\'utilisateur) est de créer une alternative nommée comme le scénario actuel, ce qui donne à chaque scénario son propre ensemble d\'alternatives.\n\nLes propriétés et les paramètres appartiennent à des catégories d\'alternatives qui apparaissent comme colonnes du tableau des scénarios et des alternatives et comme options de gestion dans le Gestionnaire de scénarios.\n\nLes valeurs personnalisées sont créées dans les scénarios, mais elles appartiennent en réalité aux alternatives associées au scénario ; un scénario est donc comme une fenêtre sur ses alternatives. Les associations d\'alternatives à des scénarios se gèrent dans le deuxième volet du Gestionnaire de scénarios ou dans le tableau Scénarios du volet inférieur. Créer un nouveau scénario ne crée aucune alternative ; le nouveau scénario utilise les alternatives de son parent jusqu\'à ce que des valeurs personnalisées soient créées qui exigent de nouvelles alternatives. Lorsque des valeurs personnalisées sont créées dans un scénario, elles sont enregistrées dans leur alternative respective pour le scénario ; si le scénario n\'a pas une telle alternative, une nouvelle alternative est créée avec le nom du scénario.\n\nExemple : vous créez un scénario « Figure : ID des nœuds et des liaisons » et vous modifiez un Texte pour qu\'il dise « ID des nœuds et des liaisons ». Quand vous créez le scénario, aucune alternative n\'est créée. Mais au moment où vous enregistrez le Texte, une alternative de Texte appelée « Figure : ID des nœuds et des liaisons » est créée avec la valeur personnalisée du Texte. En Mode de base, vous voyez cela simplement comme une valeur personnalisée dans le scénario lui-même.\n\nCopier les propriétés ne copie que les valeurs personnalisées. Dans tout scénario autre que Base, elle ne copie que les valeurs personnalisées que l\'élément a dans ce scénario.\n\nComment gérer les scénarios :\n\n- Choisissez Scénarios ou une catégorie d\'alternatives dans la liste du haut pour afficher son arborescence.\n\n- Créez un enfant de l\'élément sélectionné avec Ajouter un enfant. Ajouter une base ajoute une autre Base, qui commence comme une copie de Base telle qu\'elle est maintenant ; les modifications ultérieures de Base ne la changent pas. Un nouvel enfant porte le nom de son parent ; tapez un nom pour le renommer. Copier copie l\'alternative sélectionnée. Fusionner vers le haut déplace les valeurs personnalisées de l\'alternative sélectionnée dans une alternative située au-dessus, choisie par son nom, et l\'alternative sélectionnée en hérite alors ; il nomme d\'abord toute valeur qu\'une alternative qu\'il saute personnalise aussi, et qui n\'est pas modifiée. Pour copier un scénario, utilisez Copier le scénario dans le menu Scénarios, en Mode de base ; il copie les valeurs personnalisées du scénario, avec les alternatives qui les contiennent. Ajouter une base et Copier le scénario créent chacun des alternatives : Ajouter une base crée une alternative Base pour la nouvelle Base dans chaque catégorie qui contient des valeurs, et Copier le scénario crée une nouvelle alternative, nommée comme la copie, pour chaque alternative qui contient les valeurs personnalisées du scénario.\n\n- Faites glisser un élément sur un autre pour en faire un enfant de cet élément. Un scénario déplacé sous un nouveau parent hérite de lui tout ce qu\'il n\'a pas personnalisé ; ce qu\'il a personnalisé ne change pas. Faites glisser un élément entre deux éléments pour les réordonner.\n\n- Cliquez sur un élément pour le sélectionner. Appuyez sur F2 ou choisissez Renommer pour renommer l\'élément sélectionné. Renommer un scénario demande s\'il faut renommer les alternatives qui portent son nom ; en Mode de base, elles sont renommées avec lui, sans demander. Double-cliquez sur un scénario ou appuyez sur Entrée pour le rendre actuel. Cliquez sur la flèche à côté d\'un élément ou appuyez sur Gauche ou Droite pour le réduire ou le développer. Faites un clic droit sur un élément pour les mêmes commandes que les boutons.\n\n- Appuyez sur Suppr ou cliquez sur le bouton moins pour supprimer l\'élément sélectionné. Un élément utilisé n\'est pas supprimé, et le message nomme ce qui l\'utilise. Supprimer un scénario avec le Mode de base désactivé conserve les alternatives qu\'il utilise. Supprimer un scénario avec le Mode de base activé supprime aussi chacune de ses alternatives qu\'aucun autre scénario n\'utilise.\n\n- Pour qu\'un scénario utilise une autre alternative, y compris Base, choisissez-la dans la ligne du scénario dans le deuxième volet du Gestionnaire de scénarios ou dans le tableau Scénarios. Une valeur personnalisée faite dans une alternative partagée change tous les scénarios qui l\'utilisent.';
$ec_lang['lpn_sm_delete_alt_ask']='Supprimer l\'alternative {name} ?';
$ec_lang['lpn_sm_in_use']='{item}\nne peut pas être supprimé tant qu\'il est utilisé par\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='L\'alternative {name} ne peut pas être supprimée, car elle a des enfants : {list}. Supprimez-les d\'abord, ou déplacez-les sous un autre parent.';
$ec_lang['lpn_sm_item_scenario']='Scénario {name}';
$ec_lang['lpn_sm_item_alternative']='Alternative {name}';
$ec_lang['lpn_sm_name_taken']='Le nom {name} est déjà utilisé dans cette arborescence.';
$ec_lang['lpn_sm_cycle']='{name} ne peut pas être déplacé sous l\'un de ses propres enfants.';
$ec_lang['lpn_sm_used_by']='Utilisé par des scénarios : {n}';
$ec_lang['lpn_sm_used_by_tip']='Utilisé par : {list}';
$ec_lang['lpn_sm_used_by_none']='Utilisé par aucun scénario';
$ec_lang['lpn_sm_tree_all']='Tous';
$ec_lang['lpn_sm_tree_unused']='Tous les inutilisés';
$ec_lang['lpn_sm_unused_none']='Aucun';
$ec_lang['lpn_sm_all_row_tip']='Double-cliquez pour l\'ouvrir dans son arborescence de catégorie.';
$ec_lang['lpn_sm_compare_tip']='Inclure dans la Comparaison des scénarios';
$ec_lang['lpn_sm_inherited']='hérité';
$ec_lang['lpn_sm_shared_note']='Partagé avec : {list}';
$ec_lang['lpn_scncmp_none_checked']='Aucun scénario n\'est coché pour la comparaison. Cochez des scénarios dans le Gestionnaire de scénarios.';
$ec_lang['lpn_time_scn_overrides']='Valeurs propres au scénario :';
$ec_lang['lpn_settings_table_major']='Titre principal';
$ec_lang['lpn_settings_table_minor']='Sous-titre';
$ec_lang['lpn_settings_table_category']='Catégorie';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Propriétaire';
$ec_lang['lpn_settings_table_setting']='Paramètre';
$ec_lang['lpn_settings_table_yes']='Oui';
$ec_lang['lpn_settings_table_no']='Non';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels} : {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels} : {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Étiquettes des clients';
$ec_lang['lpn_settings_row_label_before']='Texte avant';
$ec_lang['lpn_settings_row_label_after']='Texte après';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Est actif';
$ec_lang['lpn_settings_row_label_show']='Ordre d\'affichage';
$ec_lang['lpn_settings_row_label_drop']='Ordre d\'abandon';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Préfixe d\'identifiant';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Plus grand symbole, en multiple d\'une longueur de conduite type';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Longueur de conduite type, en centile de toutes les longueurs de conduites';
$ec_lang['lpn_settings_row_contour_labels']='Étiquettes des courbes de niveau';
$ec_lang['lpn_settings_row_check_freq']='Fréquence de vérification de l\'état';
$ec_lang['lpn_settings_row_max_check']='Nombre maximal de vérifications de l\'état';
$ec_lang['lpn_settings_row_status_report']='Rapport d\'état';
$ec_lang['lpn_settings_row_pda_src']='Options de demande dépendant de la pression indiquées dans le fichier';
$ec_lang['lpn_settings_row_quality_option']='Option de qualité telle que le fichier l\'indique';
$ec_lang['lpn_settings_row_tolerance']='Précision (projets plus anciens)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Exposant de l\'émetteur (projets plus anciens)';
$ec_lang['lpn_settings_row_elev_source_old']='Source de la cote (projets plus anciens)';
$ec_lang['lpn_settings_row_basemap']='Fond de carte';
$ec_lang['lpn_settings_row_basemap_last']='Fond de carte à rétablir';
$ec_lang['lpn_settings_row_customer_max_width']='Afficher les étiquettes des clients lorsque la carte est zoomée à cette largeur ou moins';
$ec_lang['lpn_settings_row_quality_step']='Pas de temps de la qualité';
$ec_lang['lpn_settings_row_view']='Vue de la carte (centre et échelle)';
$ec_lang['lpn_settings_row_bubbles']='Graphiques de série temporelle sur la carte';
$ec_lang['lpn_settings_row_contour_fill']='Remplissage des courbes de niveau';
$ec_lang['lpn_settings_row_contour_opacity']='Opacité du remplissage des courbes de niveau';
$ec_lang['lpn_settings_row_contour_interval']='Intervalle des courbes de niveau';
$ec_lang['lpn_settings_row_contour_buffer']='Zone d\'influence des courbes de niveau';
$ec_lang['lpn_settings_row_contour_terrain']='Terrain des courbes de niveau entre les nœuds tiré du MNT Mapbox';
$ec_lang['lpn_settings_row_new_asset']='Nouveaux éléments : {setting}';
$ec_lang['lpn_settings_row_default']='{value} (par défaut)';
$ec_lang['lpn_settings_row_view_value']='Centre {x}, {y} ; échelle {s}';
$ec_lang['lpn_settings_held_in']='Valeur personnalisée dans {scenario}.';
$ec_lang['lpn_settings_view_center']='Centre de la carte';
$ec_lang['lpn_settings_view_scale']='Échelle de la carte';
$ec_lang['lpn_settings_view_scale_tip']='L\'échelle au centre de la carte, sous la forme 1:N. Saisissez 1:2000, ou simplement 2000, pour zoomer à cette échelle.';
$ec_lang['lpn_settings_view_top_left']='Coin supérieur gauche';
$ec_lang['lpn_settings_view_bottom_right']='Coin inférieur droit';
$ec_lang['lpn_settings_view_save']='Enregistrer cette vue dans ce scénario';
$ec_lang['lpn_settings_view_save_tip']='Enregistre ce centre et cette échelle de carte dans le scénario ouvert, de sorte que l\'ouverture de ce scénario déplace la carte ici. Déplacer la carte ensuite ne change rien tant que vous n\'appuyez pas de nouveau sur ce bouton. Effacez la valeur personnalisée pour suivre de nouveau la vue de {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='Carte des rues';
$ec_lang['lpn_settings_row_basemap_satellite']='Images satellite';
$ec_lang['lpn_settings_row_basemap_topo']='Carte topographique';
$ec_lang['lpn_settings_units_one_project']='Les unités sont identiques dans tous les scénarios.';
$ec_lang['lpn_settings_restore_base_only']='Passez à Base pour rétablir les valeurs par défaut.';
$ec_lang['lpn_alt_cat_physical']='Physique';
$ec_lang['lpn_alt_cat_demand']='Demande';
$ec_lang['lpn_alt_cat_topology']='Activation des éléments';
$ec_lang['lpn_alt_cat_topology_tip']='Activation des éléments';
$ec_lang['lpn_alt_cat_initial']='Réglages initiaux';
$ec_lang['lpn_alt_cat_constituent']='Constituant';
$ec_lang['lpn_alt_cat_fireflow']='Débit d\'incendie';
$ec_lang['lpn_alt_cat_energy']='Coût énergétique';
$ec_lang['lpn_alt_cat_text']='Texte';
$ec_lang['lpn_alt_cat_presentation']='Présentation';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Test de débit : statique';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Étalonnage du test de débit pour un réseau de conception à débit nul. Dans ce scénario, réglez la demande de toutes les jonctions à 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Test de débit : intermédiaire';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Étalonnage du test de débit pour un réseau de conception au premier débit relevé. Dans ce scénario, réglez la demande de la jonction qui débite au premier débit mesuré, et la demande de toutes les autres jonctions à 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Test de débit : maximal';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Étalonnage du test de débit pour un réseau de conception au débit maximal relevé. Dans ce scénario, réglez la demande de la jonction qui débite au débit maximal mesuré, et la demande de toutes les autres jonctions à 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Jour moyen';
$ec_lang['lpn_scenario_preset_average_day_tip']='Multiplicateur de demande 1 : chaque demande telle que saisie, considérée comme la demande du jour moyen.';
$ec_lang['lpn_scenario_preset_max_day']='5. Jour de pointe';
$ec_lang['lpn_scenario_preset_mult_tip']='Multiplicateur de demande {mult} fois le jour moyen, valeur provisoire. La plupart des systèmes se situent entre {lo} et {hi} (National Research Council, 2006). Définissez la valeur du système modélisé dans Paramètres, Calcul, Hydraulique, Multiplicateur de demande.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Heure de pointe';
$ec_lang['lpn_delete_drops_overrides']='La suppression de cet élément supprime aussi ses valeurs personnalisées dans les scénarios ({n}). Continuer ?';
$ec_lang['lpn_push_base_only']='Cette action modifie le dessin lui-même, elle ne peut donc être effectuée que dans {base}. Passez à {base} et réessayez.';
$ec_lang['lpn_field_active']='Actif ?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Décochez cette case pour laisser l\'élément sur le dessin mais hors du réseau : il est dessiné en gris et le solveur l\'ignore. Dans un scénario, c\'est ainsi qu\'une conduite est activée ou désactivée.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Exposant de l\'émetteur';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='L\'exposant de l\'équation d\'émetteur d\'EPANET pour les asperseurs et les fuites : débit = coefficient x pression élevée à cet exposant. Il n\'affecte les résultats qu\'aux nœuds ayant un coefficient d\'émetteur.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Lire le MNT';
$ec_lang['lpn_elev_dem_sample_tip']='Lit la cote du MNT à ce nœud et l\'affiche ci-dessous. Rien n\'est modifié dans la case Cote. La résolution horizontale du MNT est d\'environ 30 m sur la majeure partie de la Terre, et plus fine là où de meilleures données existent.';
$ec_lang['lpn_elev_dem_use']='Utiliser le MNT';
$ec_lang['lpn_elev_dem_use_tip']='Place la cote du MNT à ce nœud dans la case Cote ci-dessus, en remplaçant ce qui s\'y trouve. Il lit d\'abord le MNT s\'il ne l\'a pas encore été. Un seul Annuler la rétablit.';
$ec_lang['lpn_elev_dem_none']='Le MNT n\'a pas de cote pour ce nœud.';
$ec_lang['lpn_elev_dem_said']='Cote du MNT Mapbox : {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Source de la cote';
$ec_lang['lpn_settings_elev_source_tip']='En 2026, la précision du MNT Mapbox, horizontale puis verticale : de 1 à 10 m et moins de 1 m aux États-Unis, de 2 à 10 m et de 1 à 3 m en Europe et au Japon, de 30 m et de 10 à 16 m à l\'échelle mondiale, et de 90 m et plus de 16 m aux pôles.';
$ec_lang['lpn_settings_elev_source_typed']='Valeur saisie';
$ec_lang['lpn_settings_elev_source_dem']='MNT Mapbox';
$ec_lang['lpn_settings_accuracy']='Précision';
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
$ec_lang['lpn_settings_default_is']='La valeur par défaut est {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Limite de convergence que le solveur doit atteindre avant de s\'arrêter, mesurée comme la variation totale des débits d\'un essai au suivant, divisée par le débit total dans les liaisons. Un nombre plus petit est plus exact et prend plus de temps.';
$ec_lang['lpn_settings_specific_gravity']='Densité';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Essais maximum';
$ec_lang['lpn_settings_trials_tip']='Nombre maximal d\'essais avant que le solveur s\'arrête sur un réseau qui ne converge pas.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='En cas de non-convergence';
$ec_lang['lpn_settings_unbalanced_tip']='Action pour un réseau qui a épuisé ses essais sans avoir convergé. Autoriser des essais supplémentaires atteint souvent la convergence. S\'arrêter rapporte le dernier essai tel quel, ce qui n\'est pas une solution.';
$ec_lang['lpn_settings_unbalanced_continue']='Autoriser des essais supplémentaires';
$ec_lang['lpn_settings_unbalanced_stop']='S\'arrêter et rapporter le dernier essai';
$ec_lang['lpn_settings_unbalanced_trials']='Essais supplémentaires avant de rapporter';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Nombre d\'essais supplémentaires autorisés une fois le maximum ci-dessus épuisé, avant que le dernier essai soit rapporté.';
$ec_lang['lpn_settings_head_error']='Limite d\'erreur de charge';
$ec_lang['lpn_settings_head_error_tip']='Un test supplémentaire que le solveur doit passer avant de s\'arrêter : la plus grande erreur de charge restant dans une conduite quelconque. Zéro signifie ne pas appliquer ce test. Seul le solveur EPANET lit cette case.';
$ec_lang['lpn_settings_flow_change']='Limite de variation de débit';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Un test supplémentaire que le solveur doit passer avant de s\'arrêter : la variation maximale du débit d\'une conduite quelconque d\'un essai à l\'autre. Zéro signifie ne pas appliquer ce test. Seul le solveur EPANET lit cette case.';
$ec_lang['lpn_settings_damp_limit']='L\'amortissement commence à';
$ec_lang['lpn_settings_damp_limit_tip']='La précision à partir de laquelle le solveur commence à prendre des pas plus petits, ce qui peut aider un réseau oscillant à converger. Zéro signifie que le solveur n\'amortit jamais. Seul le solveur EPANET lit cette case.';
$ec_lang['lpn_settings_option_unset']='Non indiqué';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Un facteur unique appliqué à toutes les demandes du réseau à la fois. Chaque scénario peut avoir une valeur distincte ; le jour moyen, le jour de pointe ou l\'heure de pointe peuvent donc être créés en ne modifiant que ce paramètre.';
$ec_lang['lpn_settings_engine_native']='Utiliser le solveur intégré si possible';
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
$ec_lang['lpn_settings_engine_native_tip']='Activez cette option pour utiliser le solveur intégré. Sinon, le solveur EPANET de l\'agence américaine de protection de l\'environnement (EPA) est utilisé. Le solveur intégré calcule tous les réseaux que construit la page, y compris une simulation en période étendue et une analyse EPANET-MSX, et la barre d\'état indique quel solveur a été utilisé. Une donnée qu\'EPANET n\'accepte pas n\'est pas non plus acceptée par le solveur intégré, et la barre d\'état le signale. La première fois que le solveur EPANET est utilisé, environ 650 Ko sont téléchargés puis conservés sur cet appareil.';
$ec_lang['lpn_engine_loading']='Chargement du solveur EPANET…';
$ec_lang['lpn_engine_failed']='Le solveur EPANET n\'a pas pu être chargé. Le solveur intégré est utilisé à la place.';
$ec_lang['lpn_engine_failed_why']='{reason} Le solveur intégré est utilisé à la place.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Ce dessin indique une unité que cette page ne prend pas en charge : {unit}. Toutes les valeurs sont conservées et affichées exactement telles qu\'importées, et rien n\'a été modifié. Rien ne peut être calculé tant que l\'unité n\'est pas prise en charge, car son facteur de conversion est inconnu.';
$ec_lang['lpn_engine_manning_note']='Remarque : avec la rugosité de Manning, EPANET arrondit la constante de l\'équation de Manning, ce qui donne une perte de charge environ 0,6 % plus faible que la forme exacte.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='Le solveur EPANET a refusé ce réseau, il n\'a donc pas été calculé.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Message du solveur EPANET : {message}';
$ec_lang['lpn_engine_refused_fallback']='Les nombres affichés proviennent du solveur intégré à la place.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='Le calcul EPANET a échoué à {time} ; il n\'a donc aucun résultat. Le rapport Calcul indique pourquoi.';
$ec_lang['lpn_time_stat_stopped']='{statistic} non affichée : le calcul s\'est arrêté avant la fin de la période.';
$ec_lang['lpn_time_stopped_no_quality']='Aucun résultat de qualité de l\'eau n\'a été calculé, car l\'analyse de la qualité commence après la fin du calcul hydraulique.';
$ec_lang['lpn_energy_stopped']='Le calcul EPANET s\'est arrêté avant la fin de la période, donc aucun résultat d\'énergie des pompes n\'a été calculé.';
$ec_lang['lpn_time_run_stopped_kept']='Le calcul EPANET s\'est arrêté à {time}. Les résultats vont jusqu\'à {solved}, la dernière période résolue, et aucun n\'est affiché au-delà. Le rapport Calcul indique pourquoi.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET avait fermé {link}, puis n\'a pas pu résoudre pour {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='La bâche {tank} était pleine ; EPANET avait donc fermé {link} pour empêcher l\'eau d\'y entrer, puis n\'a pas pu résoudre pour {nodes}. Cela peut arriver lorsqu\'une bâche pleine n\'a aucune sortie d\'eau, comme lorsque toutes les demandes sont nulles. Une demande légèrement supérieure à zéro, ou un niveau de bâche légèrement sous son maximum, l\'évite.';
$ec_lang['lpn_time_run_cut_off_empty']='La bâche {tank} était vide ; EPANET avait donc fermé {link} pour l\'empêcher de se vider davantage, puis n\'a pas pu résoudre pour {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='Les nombres affichés proviennent du solveur intégré à la place. Celui-ci calcule un instant à la fois ; il ne s\'agit donc du réseau qu\'à {time}, chaque bâche étant encore à son niveau de départ.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Ces contrôles désignent un élément qui n\'est plus dans ce projet, ils ont donc été laissés de côté : {ids}';
$ec_lang['lpn_control_unreadable_note']='Ces contrôles n\'ont pas pu être lus, ils ont donc été laissés de côté : {ids}';
$ec_lang['lpn_control_inactive_note']='Ces contrôles renvoient à un élément inactif dans ce scénario ; ils sont donc ignorés lors de son calcul : {ids}';
$ec_lang['lpn_rule_inactive_note']='Ces règles renvoient à un élément inactif dans ce scénario ; elles sont donc ignorées lors de son calcul : {ids}';
$ec_lang['lpn_rule_dangling_note']='Ces règles se réfèrent à un élément qui ne fait plus partie de ce projet, elles ont donc été ignorées pour ce calcul : {ids}';
$ec_lang['lpn_rule_unreadable_note']='Ces règles n\'ont pas pu être lues, elles ont donc été ignorées pour ce calcul : {ids}';
$ec_lang['lpn_settings_text_size']='Taille du texte (pixels)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Taille des symboles (pixels)';
$ec_lang['lpn_settings_link_width']='Épaisseur des liaisons (pixels)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Flèches de sens d\'écoulement';
$ec_lang['lpn_settings_show_arrows_tip']='Dessine une flèche sur chaque conduite indiquant le sens d\'écoulement de l\'eau. Les flèches apparaissent après un calcul, et les désactiver ne modifie pas les résultats.';
$ec_lang['lpn_settings_align_labels']='Aligner les étiquettes de liaisons sur les liaisons';
$ec_lang['lpn_settings_readability_bias']='Retourner une étiquette à l\'envers lorsqu\'elle penche de plus de ce nombre de degrés à gauche de la verticale';
$ec_lang['lpn_settings_readability_bias_tip']='Retourne une étiquette pour la garder à l\'endroit lorsqu\'elle penche de plus de ce nombre de degrés à gauche de la verticale.';
$ec_lang['lpn_settings_mask_labels']='Fond opaque derrière les étiquettes';
$ec_lang['lpn_settings_text_halo']='Largeur du halo du texte (pourcentage de la taille du texte)';
$ec_lang['lpn_settings_text_halo_tip']='Largeur du contour plein derrière le texte de la carte, en pourcentage de la taille du texte. S\'applique lorsque Fond opaque derrière les étiquettes est activé.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Aligner les lignes de rappel sur des angles fixes';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Afficher les étiquettes lorsque la carte est zoomée à cette largeur ou moins';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Les étiquettes ne sont dessinées que tant que la vue de la carte est de cette largeur ou plus étroite. Laissez la case vide pour les dessiner à tous les niveaux de zoom. Saisissez 0 pour ne jamais dessiner d\'étiquette, à aucun zoom.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Toujours afficher';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Empêcher les nœuds de s\'agrandir à plus de {n} fois la longueur de la conduite au {p} e centile';
$ec_lang['lpn_settings_symbol_cap_tip']='Les jonctions cessent de conserver leur taille à l\'écran dès que leur diamètre sur la carte atteindrait ce nombre de fois la longueur de la conduite à ce centile de toutes les longueurs de conduite du réseau. Au-delà de ce point sur la carte, les jonctions, les conduites et les autres symboles rétrécissent à l\'écran quand vous dézoomez. Les réservoirs et les bâches font exception et conservent leur taille à l\'écran à tout niveau de zoom.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Opacité des symboles (0 à 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Opacité de l\'image de fond (0 à 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Style du fond de carte';
$ec_lang['lpn_basemap_style_normal']='Normal';
$ec_lang['lpn_basemap_style_muted']='Atténué';
$ec_lang['lpn_basemap_style_faded']='Pâli';
$ec_lang['lpn_basemap_style_grayscale']='Niveaux de gris';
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
$ec_lang['lpn_settings_legend_position']='Position de la légende des étiquettes';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Aucune';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Désactivé';
$ec_lang['lpn_settings_legend_top_left']='En haut à gauche';
$ec_lang['lpn_settings_legend_top_right']='En haut à droite';
$ec_lang['lpn_settings_legend_middle_left']='Au milieu à gauche';
$ec_lang['lpn_settings_legend_middle_right']='Au milieu à droite';
$ec_lang['lpn_settings_legend_bottom_left']='En bas à gauche';
$ec_lang['lpn_settings_legend_bottom_right']='En bas à droite';
$ec_lang['lpn_settings_color_node_field']='Couleur des nœuds';
$ec_lang['lpn_settings_color_link_field']='Couleur des conduites';
$ec_lang['lpn_settings_color_ramp']='Palette de couleurs';
$ec_lang['lpn_settings_color_credits']='Crédits';
$ec_lang['lpn_color_ramp_epanet']='Bleu à rouge (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Violet à jaune (plus facile de distinguer une couleur de la suivante)';
$ec_lang['lpn_color_ramp_gray']='Gris clair à gris foncé';
$ec_lang['lpn_settings_color_reverse']='Inverser l\'ordre des couleurs';
$ec_lang['lpn_color_none']='Aucune couleur';
$ec_lang['lpn_settings_color_key_position']='Position de la légende des couleurs';
$ec_lang['lpn_settings_color_breaks']='Limites des plages de couleurs';
$ec_lang['lpn_settings_color_equal_intervals']='Intervalles égaux';
$ec_lang['lpn_settings_color_equal_counts']='Effectifs égaux';
$ec_lang['lpn_settings_color_no_values']='Il n\'y a pas encore de valeurs disponibles. Résolvez d\'abord le réseau.';
$ec_lang['lpn_confirm_restore_defaults']='Réinitialiser tous les paramètres (préfixes d\'identifiant, valeurs initiales, paramètres du solveur, aspect de la carte, position de la légende et étiquettes visibles) à leurs valeurs d\'origine ? Votre réseau n\'est pas modifié. Les paramètres appartiennent au projet ouvert, donc vos autres projets conservent les leurs.';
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
$ec_lang['lpn_settings_wipe_btn']='Repartir de zéro';
$ec_lang['lpn_confirm_wipe']='Repartir de zéro, en supprimant TOUT ce qui est enregistré pour cette page : chaque projet, chaque image de fond, tous les paramètres et vos choix d\'unités ? La page se recharge exactement comme la verrait un tout nouveau visiteur. Cette action est irréversible.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Copiez ce lien :';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Temps';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Durée totale de simulation';
$ec_lang['lpn_time_hyd_step']='Pas de temps hydraulique';
$ec_lang['lpn_time_pattern_step']='Pas de temps de la courbe de modulation';
$ec_lang['lpn_time_pattern_start']='Heure de départ de la courbe de modulation';
$ec_lang['lpn_time_report_step']='Pas de temps de rapport';
$ec_lang['lpn_time_report_start']='Heure de départ du rapport';
$ec_lang['lpn_time_clock_start']='Heure de l\'horloge au départ';
$ec_lang['lpn_time_statistic']='Statistique';
$ec_lang['lpn_time_stat_none']='Aucune';
$ec_lang['lpn_time_stat_averaged']='Moy.';
$ec_lang['lpn_time_stat_minimum']='Min.';
$ec_lang['lpn_time_stat_maximum']='Max.';
$ec_lang['lpn_time_stat_range']='Étendue';
$ec_lang['lpn_time_clock_day']='Jour {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Écrivez une heure sous forme d\'heures et de minutes, par exemple 2:30. Un nombre seul est en heures : 8 signifie huit heures. Une demi-heure s\'écrit 0:30.';
$ec_lang['lpn_time_running']='Exécution de la simulation en période étendue.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Le téléchargement du solveur EPANET a échoué. Rechargez la page pour réessayer ; un pare-feu, un proxy ou une extension du navigateur peut le bloquer.';
$ec_lang['lpn_time_engine_start_failed']='Le navigateur a refusé de démarrer le solveur EPANET. WebAssembly est peut-être désactivé par un paramètre de sécurité ou une extension.';
$ec_lang['lpn_time_engine_run_failed']='Le calcul EPANET a échoué. Il s\'agit d\'un défaut de cette page ; utilisez le lien {wrong} pour le signaler.';
$ec_lang['lpn_time_slider']='Temps de simulation écoulé';
$ec_lang['lpn_time_no_period']='Ce projet n\'a pas de simulation sur toute une période, il n\'y a donc qu\'un seul instant à afficher. Réglez une Durée totale de simulation dans Paramètres, Calcul, Temps pour calculer le réseau dans le temps.';
$ec_lang['lpn_time_first']='Aller au début';
$ec_lang['lpn_time_prev']='Reculer d\'un pas';
$ec_lang['lpn_time_play']='Lecture';
$ec_lang['lpn_time_play_tip']='Lire l\'animation';
$ec_lang['lpn_time_pause_tip']='Mettre l\'animation en pause';
$ec_lang['lpn_time_pause']='Pause';
$ec_lang['lpn_time_next']='Avancer d\'un pas';
$ec_lang['lpn_time_last']='Aller à la fin';
$ec_lang['lpn_time_tank']='Bâche';
$ec_lang['lpn_time_level']='Niveau d\'eau';
$ec_lang['lpn_time_run']='Calculer';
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
$ec_lang['lpn_time_run_done']='Le calcul est terminé. Instants de rapport : {frames}. Durée : {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Ne plus afficher cette boîte';
$ec_lang['lpn_settings_runbox']='Afficher la boîte de progression du calcul';
$ec_lang['lpn_settings_runbox_tip']='Une boîte qui indique où en est un calcul et ce qu\'il a trouvé. Si elle est désactivée, un calcul terminé affiche la même information dans la ligne d\'état pendant quelques secondes à la place. C\'est un réglage propre à ce navigateur, et non au projet.';
$ec_lang['lpn_time_run_failed']='Le calcul ne s\'est pas terminé, il n\'y a donc pas de résultats pour les instants suivants.';
$ec_lang['lpn_time_run_report']='Calcul : rapport';
$ec_lang['lpn_time_run_report_copied']='Copié';
$ec_lang['lpn_time_run_report_tip']='Le rapport écrit par EPANET pour le dernier calcul, tel quel : s\'il a convergé, et les avertissements éventuels. Le texte est produit par le solveur EPANET, et non par cette page.';

$ec_lang['lpn_time_speed']='Vitesse';
$ec_lang['lpn_time_speed_tip']='Vitesse de lecture';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Rechercher des paramètres';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Saisissez un ou plusieurs mots pour afficher les paramètres qui les mentionnent tous.';
$ec_lang['lpn_settings_no_match']='Aucun paramètre ne mentionne ce mot.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Largeur de la liste de la section Paramètres';
$ec_lang['lpn_rpane_empty']='Rien n\'est encore ancré ici. Tout ce qui concerne l\'ensemble du projet se trouve dans Paramètres.';
$ec_lang['lpn_time_settings_open']='Paramètres de temps';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Visualisation';
$ec_lang['lpn_settings_sec_assets']='Éléments';
$ec_lang['lpn_settings_sec_calculation']='Calcul';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Client';
$ec_lang['lpn_labels_customer_note']='Une étiquette de client affiche les valeurs choisies ici. Elle est dessinée à la même taille de texte que toutes les autres étiquettes de la carte.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Les étiquettes de client ne sont dessinées que tant que la vue de la carte est de cette largeur ou plus étroite. Laissez la case vide pour les dessiner à tous les niveaux de zoom. Saisissez 0 pour ne jamais dessiner d\'étiquette de client, à aucun zoom. Ceci n\'a aucun effet si la valeur est plus grande que le réglage équivalent pour toutes les étiquettes.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Utiliser la vue actuelle';
$ec_lang['lpn_settings_page']='Page';
$ec_lang['lpn_saved_project']='Enregistré avec le projet';
$ec_lang['lpn_saved_browser']='Enregistré dans ce navigateur';
$ec_lang['lpn_saved_session']='Non enregistré';
$ec_lang['lpn_settings_hydraulics']='Hydraulique';
$ec_lang['lpn_settings_quality']='Qualité de l\'eau';
$ec_lang['lpn_settings_quality_track']='Paramètre de qualité';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Choisissez ce que le calcul doit suivre à travers les conduites : depuis combien de temps l\'eau est dans le réseau, d\'où elle provient, ou un produit chimique qui réagit en chemin. Seul le produit chimique nécessite des coefficients.';
$ec_lang['lpn_settings_quality_source']='Nœud de traçage';
$ec_lang['lpn_settings_quality_source_tip']='Le nœud dont l\'eau est tracée. Chaque autre nœud affiche alors la part de son eau provenant de ce nœud.';
$ec_lang['lpn_quality_none']='Aucun';
$ec_lang['lpn_quality_trace']='Traçage de la source';
$ec_lang['lpn_quality_chemical']='Un produit chimique qui réagit';
$ec_lang['lpn_quality_needs_run']='La qualité de l\'eau se propage le long des conduites au fil du calcul ; elle nécessite donc le moteur EPANET et une durée totale de simulation. Réglez une Durée totale de simulation sous Temps, puis appuyez sur le bouton Calculer.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Produit chimique et unités';
$ec_lang['lpn_quality_chemical_name_tip']='Le produit chimique suivi, par exemple Chlore. Laissez vide pour utiliser l\'étiquette par défaut d\'EPANET, Chemical. Affiché dans les rapports, mais non utilisé dans les calculs.';
$ec_lang['lpn_quality_mass_units']='Unités de masse';
$ec_lang['lpn_quality_mass_units_tip']='La partie unités de la saisie de qualité, parmi les deux choix d\'EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Tolérance de qualité';
$ec_lang['lpn_quality_tolerance_tip']='Différence de concentration en dessous de laquelle EPANET traite deux parcelles d\'eau adjacentes comme une seule. Vide utilise la valeur par défaut d\'EPANET, 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Concentration de {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Concentration moyenne de {chemical}';
$ec_lang['lpn_quality_initial']='Qualité initiale';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Quantité de produit chimique à ce nœud au début du calcul. Un réservoir conserve cette valeur pendant tout le calcul, ce qui est la façon habituelle d\'indiquer le résiduel en sortie d\'une usine de traitement. Vide signifie 0.';
$ec_lang['lpn_result_concentration']='Teneur';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Quantité de produit chimique restant en ce point après le transport et la réaction. Les unités sont celles saisies avec le nom du produit chimique sous Paramètres, Calcul, Qualité.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Type de source';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Le type d\'injection que ce nœud applique à l\'eau qui le traverse. Concentration traite l\'eau entrant dans le réseau ici comme arrivant à la valeur Qualité de la source. Injection massique ajoute une masse de produit chimique chaque minute, quel que soit le débit. Injection à consigne porte la concentration sortant de ce nœud jusqu\'à la valeur Qualité de la source, sans la dépasser. Injection proportionnelle au débit ajoute la valeur Qualité de la source à ce qui se trouve déjà dans l\'eau.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Aucun';
$ec_lang['lpn_source_type_concen']='Concentration imposée';
$ec_lang['lpn_source_type_mass']='Injection massique';
$ec_lang['lpn_source_type_setpoint']='Injection à consigne';
$ec_lang['lpn_source_type_flowpaced']='Injection proportionnelle au débit';
$ec_lang['lpn_source_quality']='Qualité de la source';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Intensité de la dose. Pour tous les types sauf l\'injection massique, c\'est une concentration, dans les unités indiquées à côté du produit chimique sous Paramètres, Calcul, Qualité ; pour une injection massique, c\'est un débit massique par minute. Vide signifie aucune source de produit chimique, ce qui équivaut fonctionnellement à 0.';
$ec_lang['lpn_source_pattern']='Courbe de modulation de la source';
$ec_lang['lpn_source_pattern_tip']='Une courbe de modulation qui module l\'injection au fil du calcul, pour une injection qui n\'est pas constante. Aucune courbe signifie que l\'injection est la même à chaque instant.';
$ec_lang['lpn_mixing_model']='Modèle de mélange';
$ec_lang['lpn_mixing_model_tip']='Modèle de mélange de l\'eau déjà présente dans cette bâche avec l\'eau entrante. Le mélange complet mélange instantanément toute l\'eau entrante avec la totalité du volume de la bâche. Le mélange à deux compartiments remplit d\'abord une zone d\'entrée et fait passer le trop-plein vers la zone principale. L\'écoulement piston FIFO évacue l\'eau dans l\'ordre où elle est arrivée. L\'écoulement piston LIFO l\'empile, de sorte que la dernière eau entrée est la première sortie. Ce choix affecte l\'âge de l\'eau et le résiduel, et non la pression ni le débit.';
$ec_lang['lpn_mixing_mixed']='Mélange complet';
$ec_lang['lpn_mixing_2comp']='Mélange à deux compartiments';
$ec_lang['lpn_mixing_fifo']='Écoulement piston FIFO';
$ec_lang['lpn_mixing_lifo']='Écoulement piston LIFO';
$ec_lang['lpn_mixing_fraction']='Fraction de mélange';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='La part du volume de la bâche qu\'occupe la zone d\'entrée, entre 0 et 1. Seul le mélange à deux compartiments l\'utilise. Laissez la case vide et toute la bâche est la zone d\'entrée, ce qu\'EPANET suppose par défaut.';
$ec_lang['lpn_reaction_bulk']='Coefficient de réaction en masse';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Réaction dans la masse de l\'eau (voir l\'aide d\'EPANET), utilisée pour toute conduite et toute bâche sans coefficient individuel. Un nombre négatif fait décroître le produit chimique et un nombre positif l\'augmente. Vide signifie aucune réaction dans la masse.';
$ec_lang['lpn_reaction_wall']='Coefficient de réaction en paroi';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Réaction à la paroi de la conduite, utilisée pour toute conduite qui n\'a pas de coefficient propre. Un nombre négatif décompose le produit chimique. La réaction est d\'ordre un sauf si un fichier EPANET importé indique un autre ordre, donc le coefficient est une longueur par jour, écrite dans l\'unité de longueur du projet. Une case vide signifie aucune réaction en paroi.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Cette conduite seule. Laissez la case vide et la conduite utilise le coefficient fixé pour tout le réseau sous Paramètres, Qualité de l\'eau.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Réaction dans l\'eau contenue dans cette bâche, sous forme de taux en 1/jour. Un nombre négatif fait décroître le produit chimique et un nombre positif l\'augmente. L\'eau séjourne bien plus longtemps dans une bâche que dans n\'importe quelle conduite ; c\'est donc souvent là qu\'un résiduel se perd. Vide signifie utiliser le coefficient de réaction dans la masse défini pour tout le réseau sous Paramètres, Calcul, Qualité.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Réaction en masse';
$ec_lang['lpn_reaction_wall_short']='Réaction en paroi';
$ec_lang['lpn_reaction_tank_short']='Réaction';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/jour';
$ec_lang['lpn_reaction_day']='jour';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Ordre de réaction en masse';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='L\'exposant auquel la concentration est élevée pour la réaction dans le corps de l\'eau. Tout nombre réel est autorisé. 1 est la valeur par défaut et est utilisé pour la plupart des modélisations de décroissance du chlore. 0 rend le taux indépendant de la quantité de produit chimique présente.';
$ec_lang['lpn_reaction_order_tank']='Ordre de réaction en bâche';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='L\'exposant auquel la concentration est élevée pour la réaction dans l\'eau contenue dans une bâche, distinct de l\'ordre de réaction dans la masse afin qu\'une bâche puisse réagir selon un ordre différent de celui des conduites. Tout nombre réel est autorisé, et 1 est la valeur par défaut. EPANET l\'indique comme ORDER TANK dans un fichier et n\'a aucun champ de saisie pour cela dans son interface.';
$ec_lang['lpn_reaction_order_wall']='Ordre de réaction en paroi';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 signifie que la réaction en paroi se produit selon le ou les coefficients donnés. 0 signifie qu\'elle ne se produit pas. C\'est un interrupteur marche/arrêt. La valeur par défaut est 1.';
$ec_lang['lpn_reaction_order_zero']='0, ordre zéro';
$ec_lang['lpn_reaction_order_first']='1, premier ordre';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Potentiel limitant';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Une concentration vers laquelle le produit chimique tend au lieu de décroître jusqu\'à rien ou de croître sans fin. La réaction ralentit à mesure que l\'eau s\'en approche et s\'arrête à ce point. Utilisez des unités cohérentes. Pas de limite si la case est vide.';
$ec_lang['lpn_reaction_rough_corr']='Corrélation avec la rugosité';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Facteur qui met en corrélation le coefficient de réaction à la paroi avec la rugosité de chaque conduite, de sorte qu\'une conduite plus rugueuse réagit plus vite. Lorsqu\'il est défini, un coefficient de paroi est calculé pour chaque conduite à partir de sa rugosité, et le coefficient de paroi unique ci-dessus n\'est pas utilisé. Non utilisé si vide.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Cette page ne propose pas de coefficient de réaction qui lui soit propre. Il n\'existe pas d\'essai normalisé pour cela, et les valeurs publiées sur le terrain pour un même type d\'eau varient d\'un facteur dix, donc un nombre fourni ici serait lu comme une recommandation. Saisissez une valeur que vous avez mesurée ou que vous pouvez citer, ou laissez les cases vides pour un produit chimique qui ne réagit pas.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Énergie';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Rapports';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Calcul';
$ec_lang['lpn_energy_title']='Pompes : rapport d\'énergie';
$ec_lang['lpn_energy_menu']='Énergie des pompes';
$ec_lang['lpn_energy_efficiency']='Rendement de pompe (pourcentage)';
$ec_lang['lpn_energy_efficiency_tip']='Le rendement global, du réseau électrique à l\'eau, utilisé pour toute pompe qui n\'a pas de courbe de rendement propre. EPANET utilise 75 pour cent lorsque rien n\'est indiqué.';
$ec_lang['lpn_energy_price']='Prix de l\'énergie';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Coût d\'un kilowattheure. Il s\'applique à toute pompe sans prix individuel. Vide signifie 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Coût d\'un kilowattheure pour cette pompe. Vide signifie utiliser le prix défini pour l\'ensemble du réseau sous Paramètres, Énergie.';
$ec_lang['lpn_energy_price_pattern']='Courbe de modulation du prix';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Une courbe de modulation qui multiplie le prix à chaque pas de la courbe, ce qui permet d\'indiquer un tarif heures creuses. Laissez la case vide pour un prix unique tout au long du calcul.';
$ec_lang['lpn_energy_demand_charge']='Prime de pointe';
$ec_lang['lpn_energy_demand_charge_tip']='Par kW, pour la charge de pointe appelée par les pompes';
$ec_lang['lpn_energy_currency']='Devise';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Texte imprimé à côté de chaque valeur de coût. C\'est une simple étiquette ; utilisez une seule devise partout.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Cette page ne propose pas de prix qui lui soit propre. Le coût de l\'énergie dépend du service public, du pays, de l\'heure et de l\'année, donc un nombre fourni ici serait lu comme une recommandation. Saisissez le prix de votre propre tarif.';
$ec_lang['lpn_energy_needs_run']='L\'énergie des pompes est une puissance intégrée sur tout le calcul, elle nécessite donc une simulation sur toute la période : le moteur EPANET et une durée totale de simulation. Réglez une Durée totale de simulation sous Paramètres, Calcul, Temps, appuyez sur le bouton Calculer, puis ouvrez Eau, Rapports, Énergie des pompes.';
$ec_lang['lpn_energy_no_pumps']='Ce réseau n\'a pas de pompe, il n\'y a donc aucune consommation d\'énergie.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Comparaison des scénarios';
$ec_lang['lpn_scncmp_menu_tip']='Un tableau des scénarios avec le nombre de valeurs personnalisées, la pression la plus basse et la vitesse la plus élevée de chacun, et un tableau des résultats par élément qui peut être copié dans un tableur';
$ec_lang['lpn_scncmp_running']='Calcul de tous les scénarios…';
$ec_lang['lpn_scncmp_empty']='Rien n\'a encore été dessiné, il n\'y a donc rien à calculer.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Vitesse la plus élevée';
$ec_lang['lpn_scncmp_same']='Identique dans tous les scénarios';
$ec_lang['lpn_scncmp_period_note']='Lorsqu\'un scénario a une durée totale de simulation, sa pression minimale et sa vitesse maximale sont les extrêmes de l\'ensemble du réseau, à l\'instant indiqué.';
$ec_lang['lpn_scncmp_current']='(actuellement ouvert)';
$ec_lang['lpn_scncmp_note']='Chaque scénario est calculé à partir d\'une copie du dessin. Rien ici ne modifie le projet, et le scénario dans lequel vous travaillez reste tel quel.';
$ec_lang['lpn_energy_over']='Pour une simulation sur toute la période de {time}';
$ec_lang['lpn_energy_col_pump']='Pompe';
$ec_lang['lpn_energy_col_running']='% du calcul';
$ec_lang['lpn_energy_col_effic']='Rend.';
$ec_lang['lpn_energy_col_avg_kw']='kW moy.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='La puissance moyenne consommée pendant que cette pompe fonctionnait. Elle n\'est pas moyennée sur les périodes d\'arrêt, donc une pompe restée à l\'arrêt pendant une grande partie de la simulation sur toute la période continue d\'indiquer la puissance qu\'elle a consommée pendant qu\'elle fonctionnait.';
$ec_lang['lpn_energy_col_peak_kw']='kW de pointe';
$ec_lang['lpn_energy_col_cost']='Coût';
$ec_lang['lpn_energy_total_kwh']='Énergie consommée';
$ec_lang['lpn_energy_total_energy_cost']='Coût de l\'énergie';
$ec_lang['lpn_energy_peak_kw']='Puissance de pointe';
$ec_lang['lpn_energy_total_demand_charge']='Coût de la pointe';
$ec_lang['lpn_energy_total_cost']='Coût total';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Changements d\'état';
$ec_lang['lpn_reports_status_tip']='Tableau chronologique des changements d\'état lus dans les pas de temps EPANET de la dernière simulation en période étendue : pompes et vannes qui s\'ouvrent ou se ferment, bâches qui se remplissent, se vident, se remplissent complètement ou s\'assèchent, et pas de temps qui n\'ont pas complètement convergé.';
$ec_lang['lpn_status_title']='Changements d\'état';
$ec_lang['lpn_status_needs_run']='Le rapport d\'état liste ce qui a changé pendant une simulation en période étendue. Définissez une Durée totale de simulation sous Paramètres, Calcul, Temps, appuyez sur Calculer, puis ouvrez Eau, Rapports, Changements d\'état.';
$ec_lang['lpn_status_empty']='Rien n\'a changé d\'état pendant ce calcul.';
$ec_lang['lpn_status_col_event']='Événement';
$ec_lang['lpn_status_opened']='{type} {id} est maintenant ouvert';
$ec_lang['lpn_status_closed']='{type} {id} est maintenant fermé';
$ec_lang['lpn_status_filling']='{type} {id} est maintenant en cours de remplissage';
$ec_lang['lpn_status_emptying']='{type} {id} est maintenant en cours de vidange';
$ec_lang['lpn_status_full']='{type} {id} est maintenant plein';
$ec_lang['lpn_status_dry']='{type} {id} est maintenant vide';
$ec_lang['lpn_status_no_converge']='La solution hydraulique à ce pas de temps n\'a pas complètement convergé ; les nombres affichés sont ceux de sa dernière itération.';
$ec_lang['lpn_status_note']='Lu depuis le même calcul en période prolongée que le panneau Tableaux et le Rapport complet. Seul un changement est listé, pas chaque pas de temps.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Complet';
$ec_lang['lpn_reports_full_tip']='Tableau de tous les nœuds et de toutes les liaisons à chaque pas de temps du rapport du dernier calcul';
$ec_lang['lpn_full_title']='Rapport complet';
$ec_lang['lpn_full_needs_run']='Le rapport complet liste chaque nœud et chaque liaison à chaque pas de temps de rapport. Cliquez sur Calculer, puis ouvrez Eau, Rapports, Complet.';
$ec_lang['lpn_full_note']='Une ligne par nœud ou liaison et par pas de temps de rapport, dans les unités affichées dans le volet Tableaux. Une cellule est vide là où le nœud ou la liaison n\'a pas cette grandeur. Le téléchargement, la copie ou l\'impression contient tous les pas de temps ; le tableau ci-dessous n\'en affiche qu\'un à la fois.';
$ec_lang['lpn_full_step_label']='Pas de temps';
$ec_lang['lpn_full_download_csv']='Télécharger le CSV';
$ec_lang['lpn_full_print']='Imprimer le rapport';
$ec_lang['lpn_full_col_time']='Temps (hr)';
$ec_lang['lpn_full_col_type']='Type';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Teneur';
$ec_lang['lpn_quality_named_concentration_short']='Concentration de {chemical}';
$ec_lang['lpn_full_row_count']='Lignes ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Calage';
$ec_lang['lpn_reports_calib_tip']='Compare les données de terrain mesurées d\'un fichier de calage avec le dernier calcul : statistiques, graphique de corrélation et comparaisons des moyennes.';
$ec_lang['lpn_calib_title']='Calage : rapport';
$ec_lang['lpn_calib_param']='Paramètre';
$ec_lang['lpn_calib_param_tip']='La grandeur que mesure le fichier de calage. Un fichier est conservé pour chaque paramètre.';
$ec_lang['lpn_calib_load']='Charger un fichier de calage…';
$ec_lang['lpn_calib_load_tip']='Un fichier texte avec, sur chaque ligne, un identifiant d\'emplacement, un temps et une valeur mesurée. Le temps est mesuré depuis le début de la simulation, en heures décimales ou en heures:minutes. Un point-virgule commence un commentaire. Une ligne contenant seulement un temps et une valeur appartient à l\'emplacement situé au-dessus.';
$ec_lang['lpn_calib_none']='Aucun fichier de calage n\'est chargé pour ce paramètre.';
$ec_lang['lpn_calib_session']='Un fichier de calage est conservé pour cette session seulement. Il n\'est enregistré ni avec le projet ni sur cet appareil.';
$ec_lang['lpn_calib_file']='{file} : mesures ({n}) à des emplacements ({m}).';
$ec_lang['lpn_calib_units']='Les valeurs du fichier sont lues dans les unités de ce projet : {unit}.';
$ec_lang['lpn_calib_missing']='Nommés dans le fichier mais absents de ce réseau : {ids}.';
$ec_lang['lpn_calib_missing_count']='Mesures ignorées parce que leur emplacement n\'est pas dans ce réseau : {n}.';
$ec_lang['lpn_calib_bad_lines']='Lignes illisibles, ignorées : {lines}';
$ec_lang['lpn_calib_outside']='Mesures hors des temps rapportés par ce calcul, ignorées : {n}.';
$ec_lang['lpn_calib_no_value']='Mesures sans valeur calculée à leur temps, ignorées : {n}.';
$ec_lang['lpn_calib_single']='Ce calcul porte sur une seule période : chaque mesure est donc comparée à son unique résultat, quel que soit le temps indiqué dans le fichier.';
$ec_lang['lpn_calib_needs_run']='Il n\'y a pas encore de résultats à comparer. Le rapport se remplit une fois le réseau calculé.';
$ec_lang['lpn_calib_no_pairs']='Aucune mesure n\'a pu être comparée, il n\'y a donc rien à tracer.';
$ec_lang['lpn_calib_tab_stats']='Statistiques';
$ec_lang['lpn_calib_tab_corr']='Graphique de corrélation';
$ec_lang['lpn_calib_tab_means']='Comparaisons des moyennes';
$ec_lang['lpn_calib_col_location']='Emplacement';
$ec_lang['lpn_calib_col_n']='Nb obs.';
$ec_lang['lpn_calib_col_obs_mean']='Moyenne observée';
$ec_lang['lpn_calib_col_sim_mean']='Moyenne calculée';
$ec_lang['lpn_calib_col_mean_err']='Erreur moyenne';
$ec_lang['lpn_calib_col_mean_err_tip']='La moyenne des différences absolues entre chaque valeur observée et la valeur calculée au même temps.';
$ec_lang['lpn_calib_col_rms_err']='Erreur RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='Erreur quadratique moyenne : la racine carrée de la moyenne des carrés des différences entre les valeurs observées et calculées.';
$ec_lang['lpn_calib_network']='Réseau';
$ec_lang['lpn_calib_corr_means']='Corrélation entre les moyennes : {r}';
$ec_lang['lpn_calib_corr_none']='Corrélation entre les moyennes : il faut au moins deux emplacements dont les moyennes diffèrent.';
$ec_lang['lpn_calib_axis_obs']='Observé : {q}';
$ec_lang['lpn_calib_axis_sim']='Calculé : {q}';
$ec_lang['lpn_calib_observed']='Observé';
$ec_lang['lpn_calib_computed']='Calculé';
$ec_lang['lpn_calib_point']='{id}, {time} : observé {o}, calculé {s}';
$ec_lang['lpn_calib_corr_note']='Chaque point est une mesure. Plus les points sont proches de la droite diagonale, plus les valeurs calculées se rapprochent des valeurs observées.';
$ec_lang['lpn_calib_ts_point']='Mesuré à {id}, {time} : {v}';
$ec_lang['lpn_calib_ts_note']='Les cercles sont les valeurs mesurées du fichier de calage.';
$ec_lang['lpn_energy_no_price']='Aucun prix de l\'énergie n\'est indiqué, donc tous les coûts ici sont nuls. Réglez-en un sous Paramètres, Énergie.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Ce réseau indique un prix de zéro, donc tous les coûts ici sont nuls. Modifiez-le sous Paramètres, Énergie.';
$ec_lang['lpn_energy_curve_note']='Ces pompes désignent une courbe de rendement sans points : {ids}. Elles ont fonctionné au rendement fixé pour tout le réseau.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Abandon';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Nœud et liaison';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Intervalle égal';
$ec_lang['lpn_color_mode_quantile']='Quantile (effectifs égaux)';
$ec_lang['lpn_color_mode_jenks']='Ruptures naturelles (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Écart type';
$ec_lang['lpn_color_mode_pretty']='Valeurs arrondies';
$ec_lang['lpn_color_mode_log']='Logarithmique';
$ec_lang['lpn_color_mode_manual']='Manuel';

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
$ec_lang['lpn_library_menu']='Bibliothèques';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Courbes de modulation';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Une courbe de modulation est une liste de coefficients multiplicateurs qui se répète. Chacun s\'applique pendant un pas de temps de la courbe, donc 24 nombres avec un pas d\'une heure forment une journée qui se répète. Une demande de 10 avec un coefficient de 1,5 vaut 15 à cet instant.';
$ec_lang['lpn_library_curves']='Courbes';
$ec_lang['lpn_library_curves_tip']='Charge ou rendement d\'une pompe en fonction du débit, perte d\'une vanne en fonction du débit, ou volume d\'une bâche en fonction de la profondeur d\'eau';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Les courbes sont associées aux pompes et aux vannes. Pour une courbe de charge de pompe, le calcul utilise une courbe ajustée sur les points, comme affiché ; pour tout autre type, il relie les points par des segments droits, comme affiché.';
$ec_lang['lpn_library_curve_add']='Ajouter une courbe';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Type de courbe';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Équation';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='La courbe ajustée sur les points, et la ligne tracée sur le graphique ci-dessous. Elle est recalculée à partir des points à chaque affichage et n\'est jamais enregistrée, et ses valeurs sont dans les unités indiquées par le tableau ci-dessus. Le solveur intégré calcule sur cette équation ; le moteur EPANET lit les points eux-mêmes.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Sélectionnez une ou deux colonnes dans un tableur, copiez-les, puis collez-les dans la première cellule où vous voulez qu\'elles arrivent. Les lignes sont ajoutées au fur et à mesure des besoins. Vous pouvez aussi coller des lignes copiées directement depuis un fichier EPANET, y compris le nom de la courbe.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Supprimer ce point';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Copier les points';
$ec_lang['lpn_library_curve_copy_tip']='Copie chaque point sous forme de deux colonnes, prêtes à coller dans un tableur.';
$ec_lang['lpn_library_curve_copy_manual']='Copier ces points';
$ec_lang['lpn_library_curve_used_by']='Éléments utilisant cette courbe';
$ec_lang['lpn_library_curve_unused']='Rien n\'utilise cette courbe.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Cette courbe est utilisée par des éléments ({count}) : {ids}. Faites-les d\'abord pointer vers une autre courbe, puis supprimez celle-ci.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Types de conduite';
$ec_lang['lpn_library_pipetypes_tip']='Un type de conduite est une définition à laquelle plusieurs conduites peuvent se référer pour leur diamètre, leur rugosité et leurs coefficients de réaction. Modifier la définition modifie toutes les conduites qui l\'utilisent.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Chaque projet a une bibliothèque de types de conduite distincte. Des propriétés peuvent être laissées vides dans la définition d\'un type de conduite ; par exemple, un type de conduite peut préciser une rugosité et aucun diamètre. Les types de conduite sont affectés aux conduites dans les propriétés de la conduite. Modifier une définition ici change toutes les conduites qui s\'y réfèrent.';
$ec_lang['lpn_library_pipetype_add']='Ajouter un type de conduite';
$ec_lang['lpn_library_pipetype_blank_tip']='Les propriétés vides dans une définition de type de conduite sont laissées à saisir individuellement pour chaque conduite.';
$ec_lang['lpn_library_pipetype_used_by']='Conduites utilisant ce type';
$ec_lang['lpn_library_pipetype_unused']='Rien n\'utilise ce type de conduite.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Ce type de conduite est utilisé par des conduites ({count}) : {ids}. Détachez-les d\'abord, puis supprimez-le.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Type de conduite';
$ec_lang['lpn_field_pipetype_tip']='Le type de conduite, dans la bibliothèque du projet, que cette conduite utilise. Les propriétés incluses dans le type de conduite ne sont pas modifiables ici. Détachez le type de conduite pour les rendre modifiables ici.';
$ec_lang['lpn_pipetype_none']='Aucun type de conduite choisi';
$ec_lang['lpn_pipetype_detach']='Détacher du type de conduite';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Copie dans la conduite elle-même les valeurs qu\'elle lit de son type, et cesse d\'utiliser ce type. Les valeurs de la conduite ne changent pas maintenant, et ces valeurs sont désormais modifiées ici.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Raccords';
$ec_lang['lpn_library_fittings_tip']='Raccords avec coefficients de perte de charge singulière regroupés en listes';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Chaque projet a une bibliothèque de raccords distincte. Une liste de raccords comporte des raccords avec une quantité pour chacun, et se totalise en un seul coefficient de perte de charge singulière (locale). Les conduites et les types de conduite peuvent tous deux se référer à une liste.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='Les raccords proposés ici sont les treize du tableau 3.3 du manuel de l\'utilisateur d\'EPANET 2.2. En choisir un copie son coefficient dans la ligne, où il peut être modifié. Un coefficient dépend de la taille et de la marque du raccord ; considérez donc le tableau comme un point de départ, et non comme des valeurs définitives.';
$ec_lang['lpn_library_fittings_add']='Ajouter une liste de raccords';
$ec_lang['lpn_library_fittings_used_by']='Conduites utilisant cette liste de raccords';
$ec_lang['lpn_library_fittings_unused']='Rien n\'utilise cette liste de raccords.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Cette liste de raccords est utilisée par des conduites ({count}) : {ids}. Détachez-la d\'elles avant de la supprimer.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Bibliothèques…';
$ec_lang['lpn_library_import_tip']='Choisissez un autre fichier de projet et copiez des bibliothèques entières depuis celui-ci vers ce projet. Tout ce dont le nom est déjà utilisé ici est ignoré et listé, afin que rien de ce que vous avez déjà ne soit modifié.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Choisissez ce qu\'il faut copier depuis {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Chaque bibliothèque que vous cochez est copiée entièrement. Supprimez ensuite ce que vous ne voulez pas, comme vous supprimeriez n\'importe quelle autre entrée.';
$ec_lang['lpn_library_import_go']='Importer';
$ec_lang['lpn_library_import_no_libraries']='Ce fichier de projet n\'a aucune bibliothèque à copier.';
$ec_lang['lpn_library_import_heading']='Importé depuis {file}';
$ec_lang['lpn_library_import_added']='Copié : {names}';
$ec_lang['lpn_library_import_conflict']='Ignoré, car ce projet en possède déjà un du même nom : {names}. Rien n\'a été modifié ici. Renommez l\'un des deux et importez à nouveau si vous voulez conserver les deux.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Ce fichier de projet n\'en a aucun de ce type à copier.';
$ec_lang['lpn_library_import_curve_shape']='Ces courbes ont été importées exactement telles qu\'écrites dans le fichier, et un calcul ne peut en utiliser une que si sa première colonne augmente d\'un point au suivant : {names}';
$ec_lang['lpn_library_import_needs_fittings']='Ces types de conduite se réfèrent à une liste de raccords que ce projet n\'a pas : {names}. Importez la bibliothèque de raccords depuis le même fichier pour résoudre ces références.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Avertissement : incompatibilité d\'unités. Sera importé tel quel. Non recommandé.';
$ec_lang['lpn_library_import_units_line']='{name} : ce projet affiche {mine}, le fichier affiche {theirs}.';
$ec_lang['lpn_fitting_qty']='Quantité';
$ec_lang['lpn_fitting_name']='Raccord';
$ec_lang['lpn_fitting_k']='Coefficient';
$ec_lang['lpn_fitting_add']='Ajouter un raccord';
$ec_lang['lpn_fitting_remove']='Supprimer';
$ec_lang['lpn_fitting_total']='Coefficient de perte de charge singulière (locale) total, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Liste de raccords';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Une liste de raccords provenant de la bibliothèque du projet. Ses quantités et coefficients sont additionnés dans le coefficient de perte de charge singulière de cette conduite, et la case du coefficient devient alors en lecture seule. Ne choisissez aucune liste pour saisir le coefficient vous-même.';
$ec_lang['lpn_fittings_none']='Aucune liste de raccords choisie';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Vanne à soupape (vanne globe), entièrement ouverte';
$ec_lang['lpn_fitting_angle']='Vanne d\'angle, entièrement ouverte';
$ec_lang['lpn_fitting_swingcheck']='Clapet anti-retour à battant, entièrement ouvert';
$ec_lang['lpn_fitting_gate']='Vanne-guillotine (robinet-vanne), entièrement ouverte';
$ec_lang['lpn_fitting_elbow_short']='Coude à rayon court';
$ec_lang['lpn_fitting_elbow_medium']='Coude à rayon moyen';
$ec_lang['lpn_fitting_elbow_long']='Coude à grand rayon';
$ec_lang['lpn_fitting_elbow_45']='Coude à 45 degrés';
$ec_lang['lpn_fitting_return_bend']='Coude de retour fermé (180°)';
$ec_lang['lpn_fitting_tee_run']='Té standard, écoulement dans l\'axe';
$ec_lang['lpn_fitting_tee_branch']='Té standard, écoulement dans la dérivation';
$ec_lang['lpn_fitting_entrance']='Entrée à arête vive';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Sortie';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Autre raccord';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Le fichier EPANET exporté est numériquement équivalent à ce projet. Mais il n\'a pas de place pour les éléments suivants :';
$ec_lang['lpn_inp_export_flat_types']='Conduites concernées ici ({n}) : elles se réfèrent à des types de conduite ({t}). Dans le fichier, chacune de ces conduites porte sa propre copie des valeurs ; les réponses sont donc les mêmes. Ce que le fichier ne peut pas conserver, c\'est le type de conduite lui-même ; le lien entre une définition et chaque conduite qui l\'utilise n\'est donc enregistré que dans le fichier de projet.';
$ec_lang['lpn_inp_export_flat_coords']='Un fichier EPANET conserve une seule position pour chaque nœud. Ce scénario en place {n} ailleurs, et ce sont ces positions qui vont dans le fichier. Chaque autre scénario garde ses propres positions uniquement dans votre fichier de projet.';
$ec_lang['lpn_inp_export_flat_fittings']='Un fichier EPANET ne peut pas contenir la liste des coudes, vannes et tés de votre fichier de projet. Le coefficient de perte de charge singulière des conduites concernées ici ({n}) est calculé à partir d\'une liste de raccords. Le total est inscrit dans le fichier tel quel, donc rien ne change dans les réponses.';
$ec_lang['lpn_library_controls']='Contrôles';
$ec_lang['lpn_library_controls_tip']='Un contrôle est une instruction unique qui ouvre ou ferme une liaison, ou modifie son réglage, selon le niveau d\'eau d\'une bâche, la pression à un nœud ou l\'heure.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Ajouter une courbe de modulation';
$ec_lang['lpn_library_pattern_values']='Coefficients multiplicateurs';
$ec_lang['lpn_library_pattern_values_tip']='Les coefficients multiplicateurs, séparés par des espaces ou des virgules. Collez une colonne de tableur si vous en avez une. La liste se répète pendant toute la durée du calcul, elle n\'a donc pas besoin de la couvrir entièrement.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Coefficients : {n}, espacés de {step}, couvrant {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Pas';
$ec_lang['lpn_library_pattern_none']='Aucune courbe de modulation';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Défaut';
$ec_lang['lpn_settings_default_pattern']='Courbe de modulation de la demande par défaut';
$ec_lang['lpn_settings_default_pattern_tip']='Toute jonction sans courbe de modulation utilise celle-ci.';
$ec_lang['lpn_junction_pattern_unknown']='Aucune courbe de modulation de ce projet n\'a l\'ID {id} ; la jonction a donc été laissée telle quelle.';
$ec_lang['lpn_settings_default_pattern_none']='Aucune (constante)';
$ec_lang['lpn_demand_pattern_default']='(par défaut : {id})';
$ec_lang['lpn_demand_pattern_constant']='(constante)';
$ec_lang['lpn_library_pattern_default_mark']='(par défaut)';
$ec_lang['lpn_library_pattern_default_tip']='La courbe de modulation de la demande par défaut. Modifiez-la dans Paramètres, Courbe de modulation de la demande par défaut.';
$ec_lang['lpn_library_pattern_default_deleted_to']='La courbe de modulation {id} était la courbe de modulation de la demande par défaut. Les jonctions sans courbe de modulation utilisent maintenant la courbe de modulation {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='La courbe de modulation {id} était la courbe de modulation de la demande par défaut. Les jonctions sans courbe de modulation utilisent maintenant une demande constante.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Scénarios qui l\'utilisaient aussi comme courbe de modulation par défaut : {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='La courbe de modulation {id} était la courbe de modulation de demande par défaut dans ces scénarios : {list}.';
$ec_lang['lpn_library_control_add']='Ajouter un contrôle';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Une phrase unique, avec les mots employés par EPANET. Quatre formes : LINK 9 OPEN IF NODE 2 BELOW 110, LINK 9 CLOSED IF NODE 2 ABOVE 140, LINK 10 OPEN AT TIME 1, et LINK 12 CLOSED AT CLOCKTIME 3 AM. Au lieu de OPEN ou CLOSED, vous pouvez écrire un nombre, qui est une consigne de vanne ou une vitesse de pompe. Laissez les mots-clés en anglais ; ce sont eux que la page lit.';
$ec_lang['lpn_library_control_ok']='✓ Compris';
$ec_lang['lpn_library_control_bad']='⚠ Non compris';
$ec_lang['lpn_library_control_missing']='⚠ Ce réseau ne contient rien appelé {id}';
$ec_lang['lpn_library_rules']='Règles';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Une règle ouvre ou ferme une liaison, ou modifie son réglage, lorsqu\'un niveau d\'eau, une pression, un débit ou l\'heure atteint une valeur fixée. Une règle peut tester plus d\'une condition et peut préciser l\'action à effectuer lorsque la condition est fausse.';
$ec_lang['lpn_library_rule_add']='Ajouter une règle';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Une clause par ligne. Des descriptions avec des exemples en « MAJUSCULES » suivent. Ligne 1 : nom de la règle, « RULE 1 ». Ligne 2 : une condition, « IF TANK 2 LEVEL BELOW 17.1 ». Ligne 3 : une action, « THEN PUMP 9 STATUS IS OPEN ». Ligne 4 : une priorité, « PRIORITY 1 ». Ajoutez des lignes « AND » ou « OR » pour tester plusieurs conditions, et des lignes « ELSE » pour indiquer l\'action à effectuer lorsque la condition est fausse. Une condition peut lire LEVEL, HEAD, GRADE, PRESSURE ou DEMAND sur un nœud, FLOW, STATUS ou SETTING sur une liaison, ou TIME et CLOCKTIME sur SYSTEM. Utilisez des unités de projet cohérentes. Les mots-clés doivent être en anglais.';
$ec_lang['lpn_library_rule_ok']='✓ Cette règle a été lue';
$ec_lang['lpn_library_rule_bad']='⚠ Cette règle n\'a pas pu être lue';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Demande de base';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='Le débit que ce nœud prélève au pas de temps affiché : chaque demande de base multipliée par sa propre courbe de modulation, le tout additionné. C\'est un résultat, non une donnée saisie.';
$ec_lang['lpn_field_demand_pattern']='Courbe de modulation de la demande';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Ajouter une catégorie de demande';
$ec_lang['lpn_demand_remove']='Retirer cette demande';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Courbe de modulation de la charge';
$ec_lang['lpn_field_head_pattern_tip']='Courbe de modulation du niveau d\'eau de ce réservoir pendant le calcul. La charge ci-dessus est multipliée par la courbe de modulation.';
$ec_lang['lpn_field_pump_speed']='Vitesse relative';
$ec_lang['lpn_field_pump_speed_tip']='Relative à la vitesse de rotation utilisée pour établir sa courbe de performance publiée. Ignorée (non mise à l\'échelle) s\'il existe une courbe de modulation de vitesse.';
$ec_lang['lpn_field_speed_pattern']='Courbe de modulation de vitesse';
$ec_lang['lpn_field_speed_pattern_tip']='Chaque valeur de la courbe de modulation donne la vitesse relative pour cette partie du calcul, au lieu de mettre à l\'échelle une valeur de base.';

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
$ec_lang['lpn_search_menu']='Rechercher un lieu par son nom…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='L\'autorisation est demandée à la première utilisation, car les recherches sont envoyées au service de noms de lieux d\'OpenStreetMap.';
$ec_lang['lpn_search_bar']='Rechercher par nom…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='La recherche par nom de lieu envoie les mots que vous saisissez à nominatim.openstreetmap.org, le service gratuit de noms de lieux de l\'OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='Ce service est distinct des images de fond de carte situées derrière le projet. Les images indiquent seulement où vous regardez. Une recherche indique ce que vous avez saisi. Le service de noms de lieux recevra les mots de votre recherche et votre adresse IP. Nous n\'envoyons rien d\'autre et ne conservons aucune trace de vos recherches.';
$ec_lang['lpn_search_consent_3']='Pouvons-nous envoyer vos recherches au service de noms de lieux ?';
$ec_lang['lpn_search_consent_4']='Si vous répondez non, tout le reste de cette page continue de fonctionner exactement comme maintenant, y compris Aller à une latitude et une longitude. Nous nous souvenons d\'un oui pour ne pas avoir à redemander. Un non n\'est pas du tout enregistré.';
$ec_lang['lpn_search_refused']='La recherche de noms de lieux est désactivée et rien n\'a été envoyé. La commande Aller à une latitude et une longitude fonctionne toujours.';
$ec_lang['lpn_search_prompt']='Recherchez un lieu par son nom. Une ville, une rue, un lieu-dit — par exemple : Petaluma, Californie';
$ec_lang['lpn_search_empty']='Saisissez un nom de lieu à rechercher.';
$ec_lang['lpn_search_working']='Recherche…';
$ec_lang['lpn_search_busy']='Une recherche est déjà en cours. Attendez qu\'elle se termine.';
$ec_lang['lpn_search_choose']='Plusieurs lieux correspondent. Lequel ?';
$ec_lang['lpn_search_nochoice']='Rien n\'a été choisi, la carte n\'a donc pas bougé.';
$ec_lang['lpn_search_badchoice']='Ce n\'est pas l\'un des numéros de la liste.';
$ec_lang['lpn_search_none']='Rien n\'a été trouvé pour ce nom.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Le service de noms de lieux a limité la fréquence des requêtes. Attendez une minute et réessayez.';
$ec_lang['lpn_search_http']='Le service de noms de lieux a renvoyé une erreur.';
$ec_lang['lpn_search_timeout']='Le service de noms de lieux n\'a pas répondu à temps. Tout le reste de cette page fonctionne sans lui.';
$ec_lang['lpn_search_unreadable']='Le service de noms de lieux a renvoyé une réponse que cette page n\'a pas pu lire.';
$ec_lang['lpn_search_offline']='Nous n\'avons pas pu joindre le service de noms de lieux. Vous êtes peut-être hors ligne. Tout le reste de cette page fonctionne sans lui, y compris Aller à une latitude et une longitude.';
$ec_lang['lpn_search_toofast']='Le service de noms de lieux autorise une recherche par seconde. Réessayez dans un instant.';
$ec_lang['lpn_search_nofetch']='Ce navigateur ne peut pas joindre le service de noms de lieux.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox assemble ces données à partir de nombreux jeux de données d\'élévation publics ; leur précision dépend donc de l\'emplacement. Là où existe un relevé lidar national, comme USGS 3DEP dans une grande partie des États-Unis et ses équivalents ailleurs, elle peut être meilleure que 1 m à l\'horizontale et de quelques dixièmes de mètre à la verticale. Là où seules des données mondiales existent, elle est d\'environ 30 m à l\'horizontale et de plusieurs mètres à la verticale. Mapbox n\'indique pas laquelle s\'applique. Traitez-la comme une carte de courbes de niveau, non comme un levé topographique, et vérifiez toute valeur dont dépend la conception.';
$ec_lang['lpn_terrain_consent_1']='Renseigner les cotes envoie la position de chaque nœud qui en a besoin — sa latitude et sa longitude — à api.mapbox.com, afin d\'y consulter la hauteur du sol.';
$ec_lang['lpn_terrain_consent_2']='C\'est une question différente des images de fond de carte derrière votre projet. Les images indiquent seulement où vous regardez. Ces positions sont votre réseau lui-même. Mapbox recevra ces coordonnées et votre adresse IP. Nous n\'envoyons rien d\'autre : ni nom, ni conduites, ni projet. Nous n\'en conservons aucune trace, et rien n\'est enregistré sur cet appareil hormis votre réponse à cette question.';
$ec_lang['lpn_terrain_consent_3']='Pouvons-nous envoyer les positions de vos nœuds à Mapbox ?';
$ec_lang['lpn_terrain_consent_4']='Si vous répondez non, tout le reste de cette page continue de fonctionner exactement comme maintenant, et vous pouvez saisir vous-même les cotes comme auparavant. Nous nous souvenons d\'un oui pour ne pas avoir à redemander. Un non n\'est pas du tout enregistré.';
$ec_lang['lpn_terrain_refused']='Les cotes n\'ont pas été renseignées, et rien n\'a été envoyé. Vous pouvez les saisir comme auparavant.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Renseigner la cote de {n} nœud(s) depuis le MNT Mapbox ?';
$ec_lang['lpn_terrain_confirm_default_1']='Chaque nœud a déjà une cote, et {n} d\'entre eux sont encore à {v}, la cote de départ d\'un nouveau nœud, et non une valeur que vous avez saisie.';
$ec_lang['lpn_terrain_confirm_default_2']='Remplacer la cote de ces nœuds ({n}) par des valeurs du MNT Mapbox ?';
$ec_lang['lpn_terrain_keep']='{k} nœud(s) ont déjà une cote et ne seront pas modifiés.';
$ec_lang['lpn_terrain_undo']='Un seul Annuler (Ctrl-Z) les rétablit tous.';
$ec_lang['lpn_terrain_requests']='{n} requête(s) vers api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Les cotes sont déjà en cours de renseignement. Attendez la fin.';
$ec_lang['lpn_terrain_offmap']='Ces positions de nœuds ne sont pas sur la carte de terrain, rien n\'a donc été envoyé.';
$ec_lang['lpn_terrain_too_wide']='Ces nœuds sont répartis sur une trop grande partie de la Terre pour être lus en une seule fois ({n} requêtes de tuiles). Rien n\'a été envoyé.';
$ec_lang['lpn_terrain_cancelled']='Rien n\'a été modifié et rien n\'a été envoyé.';
$ec_lang['lpn_terrain_nofetch']='Ce navigateur ne peut pas joindre le service de terrain.';
$ec_lang['lpn_terrain_working']='Lecture de la surface du terrain…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Le service de terrain a refusé la requête ({status}), aucune cote n\'a donc été modifiée. Le jeton Mapbox utilisé par ce site n\'autorise peut-être pas l\'adresse web sur laquelle vous vous trouvez.';
$ec_lang['lpn_terrain_failed']='Nous n\'avons pas pu joindre le service de terrain, aucune cote n\'a donc été modifiée. Vous êtes peut-être hors ligne. Tout le reste de cette page fonctionne sans lui.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Le service de terrain a limité la fréquence des requêtes (429) ; aucune cote n\'a donc été modifiée. Réessayez dans une minute.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Le service de terrain a répondu avec une erreur ({status}), aucune cote n\'a donc été modifiée. Rien ne va mal dans votre réseau.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Aucun de ces nœuds n\'a de position sur la Terre, rien n\'a donc été envoyé et aucune cote n\'a été modifiée. Lire la surface du terrain nécessite un projet en latitude et longitude, ou sur une projection que cette page peut placer.';
$ec_lang['lpn_terrain_done']='{n} cote(s) renseignée(s).';
$ec_lang['lpn_terrain_missed']='{m} n\'ont pas pu être lues et restent vides.';
$ec_lang['lpn_terrain_partial']='{f} tuile(s) de terrain n\'ont pas répondu.';
$ec_lang['lpn_terrain_will_ids']='Ces nœuds recevront une cote : {ids}';
$ec_lang['lpn_terrain_keep_ids']='Ces nœuds sont : {ids}';
$ec_lang['lpn_terrain_filled_ids']='Ces nœuds ont reçu une cote : {ids}';
$ec_lang['lpn_terrain_blank_ids']='Ces nœuds n\'ont toujours pas de cote : {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, et {n} de plus';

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
$ec_lang['lpn_analyze_menu']='Analyser';
$ec_lang['lpn_analyze_menu_tip']='Analyses qui exécutent le réseau sur une copie : débit d\'incendie à chaque jonction, perte de charge de chaque conduite, pompe et vanne, et demandes majorées ou minorées.';
$ec_lang['lpn_ff_menu']='Débit d\'incendie…';
$ec_lang['lpn_ff_menu_tip']='Tester le débit d\'incendie de chaque jonction sélectionnée et vérifier l\'effet sur le reste du système';
$ec_lang['lpn_ff_title']='Débit d\'incendie';
$ec_lang['lpn_ff_intro']='Chaque jonction prélève tour à tour un débit d\'incendie en plus de sa demande existante. Le calcul utilise une copie du réseau au pas de temps affiché à l\'écran ; rien n\'est donc modifié dans le projet.\n\nLorsque le projet comporte une simulation en période étendue, Pas de rapport testé choisit la condition : le pas de temps affiché à l\'écran, un pas de rapport choisi, le pas de rapport de pression la plus basse parmi les jonctions testées, ou chaque pas de rapport. La dernière option exécute le balayage à chaque pas de rapport avec les niveaux des bâches, les courbes de modulation de la demande et les états des liaisons de ce pas, et montre chaque jonction à son propre pire pas, celui du plus faible débit disponible, dans la colonne Pas du débit le plus faible.\n\nLe débit d\'incendie est normalement testé à la demande du jour de pointe ; réglez donc d\'abord le réseau sur cette condition.\n\nChaque jonction testée demande environ 16 résolutions de l\'ensemble du réseau, si bien qu\'un grand système prend des minutes : choisissez les jonctions avant de lancer le calcul, et arrêtez-le à tout moment pour conserver les résultats partiels.';
$ec_lang['lpn_ff_scope']='Jonctions à tester';
$ec_lang['lpn_ff_all']='Toutes les jonctions';
$ec_lang['lpn_ff_selected']='Jonctions sélectionnées';
$ec_lang['lpn_ff_no_junctions']='Ce projet n\'a pas encore de jonctions ; il n\'y a donc rien à tester.';
$ec_lang['lpn_ff_no_selection']='Aucune jonction n\'est sélectionnée. Sélectionnez des jonctions ou choisissez Toutes les jonctions.';
$ec_lang['lpn_ff_skipped']='{n} éléments sélectionnés ne sont pas des jonctions, ils n\'ont donc pas été testés.';
$ec_lang['lpn_ff_required']='Débit d\'incendie requis';
$ec_lang['lpn_ff_required_tip']='Le débit requis à une bouche d\'incendie par le code d\'incendie ou l\'autorité compétente. Chaque jonction est testée par rapport à cette valeur, sauf si un débit d\'incendie requis est saisi pour cette jonction.';
$ec_lang['lpn_ff_required_own']='Les jonctions portant leur propre débit d\'incendie requis sont testées par rapport à celui-ci à la place. Nombre d\'entre elles : {n}.';
$ec_lang['lpn_ff_required_node_tip']='Le débit d\'incendie requis à cette jonction pour l\'usage du sol qu\'elle dessert, selon le code d\'incendie ou l\'autorité compétente. Laissez vide pour tester la jonction par rapport à la valeur de la case Analyse du débit d\'incendie.';
$ec_lang['lpn_ff_residual']='Pression résiduelle à maintenir';
$ec_lang['lpn_ff_residual_tip']='La pression que la jonction doit encore maintenir tout en fournissant le débit d\'incendie. AWWA M31 et NFPA 291 utilisent 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Vérification de conception (effet sur le réseau)';
$ec_lang['lpn_ff_design_tip']='Une question distincte de celle de savoir si la jonction peut fournir le débit : avec ce débit prélevé à cet endroit, une autre jonction tombe-t-elle sous sa pression minimale, ou une conduite dépasse-t-elle sa limite de vitesse ? Cette vérification n\'exige aucun calcul supplémentaire.';
$ec_lang['lpn_ff_design_off']='Aucune vérification';
$ec_lang['lpn_ff_design_all']='Toutes les autres jonctions et toutes les conduites';
$ec_lang['lpn_ff_design_selected']='Les jonctions sélectionnées et leurs conduites';
$ec_lang['lpn_ff_design_no_selection']='La portée de la vérification de conception est réglée sur Sélectionnées, mais aucun élément n\'est sélectionné. Sélectionnez des éléments sur la carte ou choisissez Toutes.';
$ec_lang['lpn_ff_minpressure']='Pression minimale admise dans le réseau';
$ec_lang['lpn_ff_minpressure_tip']='Une jonction qui descend sous cette valeur pendant qu\'une autre prélève son débit d\'incendie est signalée comme un problème de conception.';
$ec_lang['lpn_ff_maxvelocity']='Vitesse maximale admise';
$ec_lang['lpn_ff_maxvelocity_tip']='Une conduite dépassant cette valeur pendant qu\'un débit d\'incendie est prélevé est signalée comme un problème de conception.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='La pression est modélisée à la jonction elle-même, selon la méthode habituelle. La bouche d\'incendie, sa conduite latérale et sa lance ne sont pas modélisées, et la pression à la lance est inférieure à celle du nœud.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Le solveur intégré est utilisé.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Le moteur EPANET est utilisé.';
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
$ec_lang['lpn_ff_run_title']='Calcul du débit d\'incendie';
$ec_lang['lpn_ff_calculate']='Lancer';
$ec_lang['lpn_ff_stop']='Arrêter';
$ec_lang['lpn_ff_working']='En cours : {done} sur {total} jonctions.';
$ec_lang['lpn_ff_stopped']='Arrêté après {done} sur {total} jonctions. Les résultats ci-dessous sont ceux déjà terminés.';
$ec_lang['lpn_ff_cost']='Ce calcul a résolu tout le réseau {solves} fois.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Le dessin a changé, les résultats du débit d\'incendie ont donc été effacés. Relancez le calcul.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Effacer les anneaux';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} jonctions ont passé toutes les vérifications. {fire} jonctions ont échoué au débit d\'incendie. {design} jonctions ont affecté le reste du système.';
$ec_lang['lpn_ff_summary_error']='Jonctions qui n\'ont pas pu être résolues ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Toutes les jonctions testées';
$ec_lang['lpn_ff_col_junction']='Jonction';
$ec_lang['lpn_ff_col_static']='Pression statique';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='La pression à cette jonction avant tout prélèvement de débit d\'incendie, avec les demandes ordinaires du réseau toujours en cours. Rien n\'est coupé pour la mesurer, donc ce n\'est pas une pression à débit nul pour le réseau ; c\'est la même pression que celle affichée sur la carte à cette jonction. AWWA M31 et NFPA 291 appellent tous deux cette valeur la pression statique, et c\'est là que commence un essai de débit d\'incendie.';
$ec_lang['lpn_ff_col_available']='Débit disponible';
$ec_lang['lpn_ff_col_required']='Débit requis';
$ec_lang['lpn_ff_col_residual']='Résiduelle maintenue';
$ec_lang['lpn_ff_col_atrequired']='Pression au débit requis';
$ec_lang['lpn_ff_col_affected']='Pire effet';
$ec_lang['lpn_ff_col_limit']='Limite de conception';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Non vérifié';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Échec en statique, donc non vérifié';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Modes de défaillance';
$ec_lang['lpn_ff_mode_fire']='Incendie';
$ec_lang['lpn_ff_mode_design']='Conception';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Aucun';
$ec_lang['lpn_ff_col_solves']='Calculs';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Pression et vitesse';
$ec_lang['lpn_ff_atleast']='plus de {flow}';
$ec_lang['lpn_ff_more']='et {n} de plus affectés';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='{n} jonctions supplémentaires ne sont pas affichées.';
$ec_lang['lpn_ff_rows_more_links']='Liaisons non affichées : {n}.';
$ec_lang['lpn_ff_design_none']='Le débit d\'incendie de chaque jonction testée étant prélevé tour à tour, rien dans la portée de la vérification de conception n\'a dépassé ses limites.';
$ec_lang['lpn_ff_design_off_note']='L\'effet sur le reste du réseau n\'a pas été vérifié dans ce calcul.';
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
$ec_lang['lpn_ff_iso']='L\'Insurance Services Office (ISO) reconnaît au plus {flow} à une seule bouche d\'incendie. Cette limite n\'est pas appliquée ici, car une jonction peut représenter plus d\'une bouche d\'incendie.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Déjà sous la résiduelle avant tout prélèvement de débit d\'incendie';
$ec_lang['lpn_ff_err_converge']='Le réseau n\'a pas convergé.';
$ec_lang['lpn_ff_err_solve']='Le solveur a signalé une erreur et n\'a fourni aucun résultat.';
$ec_lang['lpn_ff_err_not_junction']='Pas une jonction';
$ec_lang['lpn_ff_err_unknown']='Aucun résultat. Code d\'erreur : {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Analyse de criticité…';
$ec_lang['lpn_crit_menu_tip']='Retirer tour à tour chaque conduite, pompe et vanne du réseau et indiquer l\'effet sur le système.';
$ec_lang['lpn_crit_title']='Criticité : analyse';
$ec_lang['lpn_crit_intro']='Chaque élément est retiré à tour de rôle du réseau, et le réseau est résolu au pas de temps affiché à l\'écran dans le scénario actif. Rien n\'est modifié dans le projet ; tout le calcul se fait sur une copie.\n\nLorsque le projet comporte une simulation en période étendue, Pas de rapport testé peut être réglé sur Toute la simulation. Chaque panne est alors simulée sur toute la durée, et le tableau indique la pression la plus basse et le pas de rapport où elle survient, les heures pendant lesquelles une jonction reste sous la pression minimale admise, le pas de rapport où une bâche se vide pour la première fois et la plus grande demande non desservie au cours de la simulation. Les pressions les plus basses ne sont lues qu\'avant qu\'une bâche se vide.';
$ec_lang['lpn_crit_scope']='Liaisons à rompre';
$ec_lang['lpn_crit_scope_tip']='Toutes les conduites, pompes et vannes, ou seulement celles sélectionnées sur la carte. Choisissez l\'ensemble avant de lancer le calcul.';
$ec_lang['lpn_crit_scope_all']='Toutes les liaisons';
$ec_lang['lpn_crit_scope_selected']='Liaisons sélectionnées';
$ec_lang['lpn_crit_minpressure']='Pression minimale admise';
$ec_lang['lpn_crit_minpressure_tip']='C\'est le même nombre que celui de la boîte Pression minimale admise dans le réseau de l\'analyse du débit d\'incendie. Le modifier ici le modifie là.';
$ec_lang['lpn_crit_col_asset']='Élément';
$ec_lang['lpn_crit_col_unserved']='Demande non desservie';
$ec_lang['lpn_crit_col_cutoff']='Jonctions isolées';
$ec_lang['lpn_crit_col_below']='Jonctions sous le minimum';
$ec_lang['lpn_crit_summary']='Éléments qui laissent une demande non desservie, une jonction sans alimentation, ou une jonction sous {pressure} ({n} sur {total}).';
$ec_lang['lpn_crit_baseline_below']='Jonctions déjà sous ce seuil sans rien de rompu : {n}. Elles ne sont pas comptées.';
$ec_lang['lpn_crit_working']='En cours : {done} éléments sur {total}.';
$ec_lang['lpn_crit_stopped']='Arrêté après {done} éléments sur {total}. Les résultats ci-dessous sont ceux déjà terminés.';
$ec_lang['lpn_crit_no_selection']='Aucune liaison n\'est sélectionnée. Sélectionnez des liaisons ou choisissez Toutes les liaisons.';
$ec_lang['lpn_crit_no_links']='Ce projet n\'a pas encore de liaison, il n\'y a donc rien à rompre.';
$ec_lang['lpn_crit_busy']='Une autre analyse est en cours. Arrêtez-la, ou attendez qu\'elle se termine.';
$ec_lang['lpn_crit_skipped']='{n} éléments sélectionnés ne sont pas des liaisons ; ils n\'ont donc pas été rompus.';
$ec_lang['lpn_crit_stale']='Le dessin a changé ; les résultats de criticité ont donc été effacés. Relancez l\'analyse.';
$ec_lang['lpn_crit_skipdead']='Ignorer les bouts de réseau';
$ec_lang['lpn_crit_skipdead_tip']='Une liaison de bout de réseau est une liaison dont le retrait isole des jonctions qu\'on ne peut atteindre que par elle, sans réservoir ni bâche au-delà. Sa perte est tout ce qui se trouve au-delà, elle n\'est donc pas résolue. Le résumé indique combien ont été ignorées.';
$ec_lang['lpn_crit_skipped_dead']='Liaisons de bout de réseau ignorées : {n}. Chacune isole tout ce qui se trouve au-delà.';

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
$ec_lang['lpn_ds_menu']='Mise à l\'échelle des demandes…';
$ec_lang['lpn_ds_menu_tip']='Multiplier les demandes sur une copie du réseau et voir les pressions et les vitesses, ou trouver le plus grand facteur d\'échelle de la demande que le système peut supporter.';
$ec_lang['lpn_ds_title']='Demandes : mise à l\'échelle';
$ec_lang['lpn_ds_intro']='Cliquez sur le bouton Lancer pour multiplier les demandes des jonctions choisies par le facteur d\'échelle de la demande et voir les pressions et les vitesses.\n\nCliquez sur le bouton Rechercher pour trouver le plus grand facteur d\'échelle de la demande, à {step} près, pour lequel toutes ces jonctions conservent au moins la pression minimale admise ; la recherche va de 0 à {max}.\n\nLes deux agissent sur une copie du réseau, résolue au pas de temps affiché à l\'écran dans le scénario actif ; rien dans votre projet n\'est donc modifié. Par défaut, seul le pas de temps affiché à l\'écran est mis à l\'échelle, et les niveaux et les états en sont tirés. Lorsque le projet comporte une simulation en période étendue, réglez Pas de rapport testé sur Toute la simulation pour mettre les demandes à l\'échelle sur toute la durée : chaque pas de rapport est jugé, une bâche qui se vide fait échouer le facteur d\'échelle, et la réponse nomme le pas de rapport limitant.';
$ec_lang['lpn_ds_scope']='Jonctions à mettre à l\'échelle';
$ec_lang['lpn_ds_head_scale']='Mettre les demandes à l\'échelle';
$ec_lang['lpn_ds_multiplier']='Facteur d\'échelle de la demande';
$ec_lang['lpn_ds_multiplier_tip']='Le facteur par lequel chaque demande est multipliée ; 1,5 correspond à une augmentation de 50 %. Il s\'applique en plus du multiplicateur de demande du scénario actif, déjà inclus dans les demandes, et n\'est jamais enregistré dans le projet.';
$ec_lang['lpn_ds_head_search']='Quel facteur d\'échelle de la demande le système peut-il supporter ?';
$ec_lang['lpn_ds_head_search_selected']='Quel facteur d\'échelle de la demande ces jonctions peuvent-elles supporter ?';
$ec_lang['lpn_ds_outside_below']='À un facteur d\'échelle de {m}, jonctions non sélectionnées sous {pressure} : {n} ({ids}). Elles ne limitent pas cette réponse.';
$ec_lang['lpn_ds_holds_max']='✓ Chaque jonction conserve {pressure} jusqu\'à un facteur d\'échelle de {max}, le plafond de la recherche.';
$ec_lang['lpn_ds_below_zero']='⚠ Au moins une jonction est sous {pressure} même avec les demandes mises à l\'échelle à zéro.';
$ec_lang['lpn_ds_found']='✓ Chaque jonction vérifiée conserve au moins {pressure} jusqu\'à un facteur d\'échelle de {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Les demandes telles que saisies (un facteur d\'échelle de la demande de 1) laissent au moins une jonction sous {pressure}. Le plus grand facteur d\'échelle de la demande qui maintient chaque jonction à {pressure} ou plus est {m}.';
$ec_lang['lpn_ds_search_stopped']='La recherche a été arrêtée avant d\'avoir trouvé une réponse.';
$ec_lang['lpn_ds_lowest_at']='À un facteur d\'échelle de {m}, la pression minimale est {pressure}, à la jonction {id}.';
$ec_lang['lpn_ds_nosolve_at']='À un facteur d\'échelle de {m}, le réseau n\'a donné aucune réponse. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ À un facteur d\'échelle de {m}, chaque jonction conserve {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ À un facteur d\'échelle de {m}, jonctions sous {pressure} : {n}.';
$ec_lang['lpn_ds_scaled_selected']='Jonctions mises à l\'échelle et vérifiées : {n}.';
$ec_lang['lpn_ds_head_lowest']='Pressions les plus basses';
$ec_lang['lpn_ds_head_velocity']='Vitesses les plus élevées';
$ec_lang['lpn_ds_col_link']='Liaison';
$ec_lang['lpn_ds_col_scaled']='Mis à l\'échelle';
$ec_lang['lpn_ds_col_scaled_tip']='Avec les demandes multipliées par le facteur d\'échelle de la demande.';
$ec_lang['lpn_ds_col_unscaled']='Sans échelle';
$ec_lang['lpn_ds_col_unscaled_tip']='Avec les demandes telles qu\'elles sont dans le scénario actif à ce pas de temps, la même valeur que celle affichée sur la carte.';
$ec_lang['lpn_ds_no_junctions']='Ce projet n\'a pas encore de jonctions ; il n\'y a donc aucune demande à mettre à l\'échelle.';
$ec_lang['lpn_ds_skipped']='Éléments sélectionnés qui ne sont pas des jonctions, laissés tels quels : {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Saisissez un facteur d\'échelle de la demande supérieur ou égal à zéro, par exemple 1,5.';
$ec_lang['lpn_ds_stale']='Le dessin a changé ; les résultats de la mise à l\'échelle des demandes ont donc été effacés. Relancez-la.';
$ec_lang['lpn_analyze_at_time']='Pas de temps : {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Ce résultat a été calculé à {time}, et l\'horloge est maintenant à {now}. Relancez-le pour le pas de temps affiché à l\'écran.';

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
$ec_lang['lpn_file_import_survey']='Points relevés…';
$ec_lang['lpn_file_import_survey_tip']='Lit une liste de points relevés dans un fichier texte et crée une jonction à chaque point, en prenant les paramètres des nouveaux éléments pour tout ce que le fichier ne précise pas. Aucune conduite n\'est dessinée, sauf si vous cochez Lire la description comme des codes de terrain, et chaque ligne ignorée est signalée. Les coordonnées sont lues dans le système de coordonnées que ce projet utilise déjà, qu\'il soit géoréférencé ou non.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='Fichier GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='Lit les points, lignes et polygones d\'un fichier GeoJSON dans ce projet, sous forme de Figures. Les éléments du réseau contenus dans le fichier ne sont pas importés ; importez le réseau avec Fichier, Importer, Réseau, Fichier EPANET ou Fichier, Importer, Réseau, Fichier GeoJSON. Le projet doit être géoréférencé ou indiquer un système de coordonnées.';
$ec_lang['lpn_file_import_gjnet']='Fichier GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='Ouvrir un fichier GeoJSON comme nouveau projet. Les points sont importés comme jonctions, réservoirs ou bâches, et les lignes comme conduites. Un fichier exporté depuis cette page est lu tel qu\'écrit ; pour tout autre fichier, une étape associe ses champs aux propriétés et aux unités.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} indique le système de coordonnées {crs}. Les positions GeoJSON sont des latitudes et longitudes WGS 84 (RFC 7946), et cette page ne convertit pas un fichier GeoJSON d\'un autre système. Exportez la couche du SIG en EPSG:4326 (WGS 84), puis importez ce fichier.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} ne contient ni point ni ligne.';
$ec_lang['lpn_gjnet_target_node_type']='Type de nœud';
$ec_lang['lpn_gjnet_target_custom']='Propriété personnalisée';
$ec_lang['lpn_gjnet_target_skip']='Ne pas importer';
$ec_lang['lpn_gjnet_points_heading']='Champs des points (jonctions, réservoirs et bâches)';
$ec_lang['lpn_gjnet_lines_heading']='Champs des lignes (conduites)';
$ec_lang['lpn_gjnet_no_fields']='Ces entités n\'ont aucun champ d\'attribut.';
$ec_lang['lpn_gjnet_col_field']='Champ';
$ec_lang['lpn_gjnet_col_example']='Exemple';
$ec_lang['lpn_gjnet_col_fills']='Renseigne';
$ec_lang['lpn_gjnet_col_unit']='Unité';
$ec_lang['lpn_gjnet_beta']='Bêta : commentaires sollicités';
$ec_lang['lpn_gjnet_beta_tip']='Cet import a été essayé sur peu de fichiers issus de logiciels SIG. Pour signaler un problème ou suggérer un changement, appuyez sur {button} dans la page et décrivez le fichier.';
$ec_lang['lpn_gjnet_intro']='{points} points et {lines} lignes ont été trouvés. Les points sont importés comme jonctions, réservoirs ou bâches, et les lignes comme conduites. Choisissez la propriété que renseigne chaque champ et l\'unité de chaque nombre.';
$ec_lang['lpn_gjnet_other']='{n} entités ne sont ni des points ni des lignes et ne seront pas importées ; le rapport les liste.';
$ec_lang['lpn_gjnet_tolerance']='Tolérance de jonction (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Une extrémité de ligne située à cette distance d\'un point, ou d\'une autre extrémité de ligne, lui est reliée. Une extrémité de ligne plus éloignée que cela de chaque point reçoit une nouvelle jonction.';
$ec_lang['lpn_gjnet_working']='Importation de {file}…';
$ec_lang['lpn_gjnet_title']='Importer un réseau GeoJSON : {file}';
$ec_lang['lpn_gjnet_report_lead']='Chaque changement fait pendant l\'importation, et chaque entité non importée, est listé ci-dessous avec sa raison :';
$ec_lang['lpn_gjnet_and_more']='et {n} de plus';
$ec_lang['lpn_gjnet_note_crs']='Le fichier indique le système de coordonnées {crs}, qui est la latitude et la longitude WGS 84, le système exigé par la RFC 7946. Les positions ont été lues telles qu\'indiquées.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Le fichier indique NAD83 (EPSG:4269). Ses positions ont été lues comme WGS 84, ce qui les place à environ 1 à 2 m de l\'endroit où NAD83 les place.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Non importée : l\'entité n\'est ni un point ni une ligne.';
$ec_lang['lpn_gjnet_note_skip_kind']='Non importée : l\'entité n\'indique ni node_type ni link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Non importée : une position n\'est pas une latitude et une longitude valides.';
$ec_lang['lpn_gjnet_note_skip_id']='Non importée : le nom n\'est pas un ID valide, ou un autre élément du même genre le porte.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Non importée : le nœud de départ ou d\'arrivée nommé n\'est pas dans le fichier.';
$ec_lang['lpn_gjnet_note_skip_loop']='Non importée : les deux extrémités de la ligne rejoignent le même nœud.';
$ec_lang['lpn_gjnet_note_id_new']='Ces entités n\'indiquent aucun ID valide et ont reçu l\'ID montré entre parenthèses.';
$ec_lang['lpn_gjnet_note_id_dup']='Ces ID sont indiqués par plus d\'une entité du même genre. Chaque entité suivante a reçu l\'ID montré entre parenthèses.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Aucun champ n\'a été choisi pour l\'ID des points ; chaque nœud importé à partir d\'un point a donc reçu un ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Aucun champ n\'a été choisi pour l\'ID des lignes ; chaque conduite a donc reçu un ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Non importée : une ligne exige au moins deux positions.';
$ec_lang['lpn_gjnet_note_elev_taken']='Ces nœuds n\'indiquent aucune cote. Chacun a reçu la cote du nœud montré entre parenthèses : pour une jonction ajoutée à l\'extrémité d\'une ligne, le nœud à l\'autre bout de sa conduite, sinon le nœud le plus proche qui en indique une.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Ces jonctions ont été ajoutées aux extrémités de lignes et ont la cote par défaut, {value}, car aucun nœud du fichier n\'indique de cote.';
$ec_lang['lpn_gjnet_note_demand_kept']='Un réservoir ou une bâche n\'a pas de demande ; la demande indiquée sur ces nœuds a donc été conservée comme propriété personnalisée {key}.';
$ec_lang['lpn_gjnet_note_parts']='Ces lignes à plusieurs parties ont des parties qui ne sont pas connectées et ont été importées comme une conduite pour chaque partie.';
$ec_lang['lpn_gjnet_note_parts_points']='Ces entités à plusieurs points ont été importées comme un nœud pour chaque point.';
$ec_lang['lpn_gjnet_note_junction_added']='Ces jonctions ont été ajoutées là où une extrémité de ligne n\'est pas à moins de {tol} d\'un point. Chacune a la demande de base par défaut.';
$ec_lang['lpn_gjnet_note_end_moved']='Ces conduites ont une extrémité à moins de {tol} d\'un point ou d\'une autre extrémité de ligne, mais pas dessus. L\'extrémité y a été reliée ; la plus grande distance est {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Ces extrémités de ligne se trouvent sur la conduite montrée entre parenthèses, mais pas à son extrémité, et ne lui sont pas connectées.';
$ec_lang['lpn_gjnet_note_z']='Ces points indiquent une troisième coordonnée, qui n\'a pas été importée.';
$ec_lang['lpn_gjnet_note_default_elev']='Ces nœuds n\'indiquent aucune cote et ont la cote par défaut, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Aucun champ n\'a été choisi pour la cote ; chaque nœud a donc la cote par défaut, {value}, et les longueurs automatiques n\'incluent aucune différence de cote.';
$ec_lang['lpn_gjnet_note_default_demand']='Ces jonctions n\'indiquent aucune demande de base et ont la demande de base par défaut, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Aucun champ n\'a été choisi pour la demande de base ; chaque jonction a donc la demande de base par défaut, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Ces conduites n\'indiquent aucun diamètre et ont le diamètre par défaut, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Aucun champ n\'a été choisi pour le diamètre ; chaque conduite a donc le diamètre par défaut, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Ces conduites n\'indiquent aucune rugosité et ont la rugosité par défaut, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Aucun champ n\'a été choisi pour la rugosité ; chaque conduite a donc la rugosité par défaut, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Ces conduites n\'indiquent aucun coefficient de perte de charge singulière ; chacune a donc 0, comme dans un fichier EPANET qui n\'en indique pas.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Aucun champ n\'a été choisi pour le coefficient de perte de charge singulière ; chaque conduite a donc 0, comme dans un fichier EPANET qui n\'en indique pas.';
$ec_lang['lpn_gjnet_note_default_tank']='Ces bâches ont les hauteurs d\'eau et le diamètre de bâche par défaut.';
$ec_lang['lpn_gjnet_note_length_auto']='Ces conduites n\'indiquent aucune longueur. Chaque longueur est calculée à partir de la ligne (Auto).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Aucun champ n\'a été choisi pour la longueur ; chaque longueur de conduite est donc calculée à partir de la ligne (Auto).';
$ec_lang['lpn_gjnet_note_value_unread']='Ces valeurs ne sont pas des nombres ou ne sont pas reconnues, et n\'ont pas été utilisées.';
$ec_lang['lpn_gjnet_note_field_skipped']='Ces champs n\'ont pas été importés, comme choisi.';
$ec_lang['lpn_gjnet_note_field_custom']='Ces champs ont été importés comme propriétés personnalisées.';
$ec_lang['lpn_gjnet_note_results']='Les résultats du fichier n\'ont pas été importés. Calculer les calcule de nouveau.';
$ec_lang['lpn_gjnet_note_demand_rows']='Ces jonctions avaient plus d\'une ligne de demande. Un fichier GeoJSON ne conserve que la première, qui a été importée.';
$ec_lang['lpn_gjnet_note_pipe_type']='Ces conduites indiquent le type de conduite montré entre parenthèses, dont un fichier GeoJSON ne conserve pas la définition. Le type de conduite n\'a pas été importé ; le diamètre et la rugosité indiqués dans le fichier l\'ont été.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Ces courbes de modulation sont indiquées avec des multiplicateurs différents sur différentes entités. La première a été utilisée.';
$ec_lang['lpn_gjnet_note_end_off_node']='La ligne de chacune de ces liaisons ne commence ni ne finit à son nœud. La position du nœud a été utilisée.';
$ec_lang['lpn_gjnet_note_not_held']='Un fichier GeoJSON ne conserve ni contrôles, ni règles, ni paramètres de temps, ni Textes, ni options EPANET, ni bibliothèques de types de conduite, de raccords et de courbes de rendement ; aucun de ces éléments n\'a donc été importé.';
$ec_lang['lpn_geojson_import_done']='{n} figures importées depuis {file}.';
$ec_lang['lpn_geojson_import_done_one']='Une figure importée depuis {file}.';
$ec_lang['lpn_geojson_import_renamed']='{n} noms d\'entités ne peuvent pas servir d\'ID de figure. Chaque figure a reçu un autre ID et conserve le nom de son entité : {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Un nom d\'entité ne peut pas servir d\'ID de figure. La figure a reçu un autre ID et conserve le nom de son entité : {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} entités non importées : {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Une entité non importée : {list}.';
$ec_lang['lpn_geojson_import_why_network']='élément du réseau';
$ec_lang['lpn_geojson_import_why_geometry']='ni un point, ni une ligne, ni un polygone';
$ec_lang['lpn_geojson_import_why_position']='position qui n\'est pas une latitude et une longitude valides';
$ec_lang['lpn_geojson_import_holes']='{n} trous de polygone non importés. Une figure n\'a qu\'un seul contour.';
$ec_lang['lpn_geojson_import_holes_one']='Un trou de polygone non importé. Une figure n\'a qu\'un seul contour.';
$ec_lang['lpn_geojson_import_parts']='{n} entités multiparties importées sous forme d\'une figure par partie.';
$ec_lang['lpn_geojson_import_parts_one']='Une entité multipartie importée sous forme d\'une figure par partie.';
$ec_lang['lpn_geojson_import_local']='Les positions GeoJSON sont des latitudes et des longitudes, et ce projet n\'a aucun emplacement sur la Terre vers lequel les convertir. Géoréférencez-le d\'abord avec Carte, Carte du monde, Attacher, puis importez de nouveau.';
$ec_lang['lpn_geojson_import_unreadable']='{file} n\'est pas un fichier GeoJSON : {detail}';
$ec_lang['lpn_file_import_dxf']='Fichier DXF…';
$ec_lang['lpn_file_import_dxf_tip']='Lire les points, lignes et polylignes d\'un fichier DXF ASCII dans ce projet, sous forme de figures, en conservant le nom de chaque calque comme propriété. Les autres entités sont comptées et listées, mais non importées. Les coordonnées sont lues comme les X et Y de ce projet, sans conversion.';
$ec_lang['lpn_file_import_shp']='Fichier shapefile…';
$ec_lang['lpn_file_import_shp_tip']='Lire les points, lignes et polygones d\'un shapefile ESRI dans ce projet, sous forme de figures, en conservant les colonnes d\'attributs comme propriétés. Sélectionnez soit le .zip, soit le .shp avec ses .shx, .dbf et .prj (maintenez Ctrl ou Maj pour en sélectionner plusieurs). Les coordonnées d\'un système de coordonnées différent de celui du projet sont converties, et l\'avis l\'indique.';
$ec_lang['lpn_dxf_import_skipped']='{n} entités non importées : {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Une entité non importée : {list}.';
$ec_lang['lpn_dxf_import_inblocks']='dans des définitions de blocs';
$ec_lang['lpn_dxf_import_bulge']='{n} polylignes comportent des segments en arc, qui ont été importés comme des segments droits entre leurs sommets.';
$ec_lang['lpn_dxf_import_bulge_one']='Une polyligne comporte des segments en arc, qui ont été importés comme des segments droits entre ses sommets.';
$ec_lang['lpn_dxf_import_units']='Le dessin indique ses unités comme {theirs}, et ce projet utilise {ours}. Les nombres n\'ont pas été modifiés.';
$ec_lang['lpn_dxf_import_refuse_geo']='Un dessin DXF est plan, et ce projet est en latitude et longitude ; les coordonnées de {file} n\'y ont donc aucun emplacement. Utilisez Convertir sous… pour copier le projet dans un système de coordonnées, puis importez de nouveau.';
$ec_lang['lpn_dxf_import_unreadable']='{file} n\'est pas un fichier DXF ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} est un DXF binaire. Enregistrez-le depuis votre logiciel de CAO en DXF ASCII, puis importez de nouveau.';
$ec_lang['lpn_shapes_import_frame']='Les coordonnées ont été lues comme étant {frame}, sans conversion.';
$ec_lang['lpn_shapes_frame_xy']='les X et Y de ce projet';
$ec_lang['lpn_shapes_frame_latlon']='des latitudes et des longitudes';
$ec_lang['lpn_shp_import_skipped']='{n} enregistrements non importés, car leur type de forme n\'est pas lu : {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Un enregistrement non importé, car son type de forme n\'est pas lu : {list}.';
$ec_lang['lpn_shp_import_attrs']='Colonnes d\'attributs conservées comme propriétés de chaque figure : {list}.';
$ec_lang['lpn_shp_import_noprj']='Il n\'y a pas de fichier .prj ; les coordonnées ont donc été lues comme étant {frame}, sans conversion.';
$ec_lang['lpn_shp_import_prj_same']='Le .prj indique {crs}, le système de coordonnées de ce projet ; les coordonnées n\'ont donc pas été modifiées.';
$ec_lang['lpn_shp_import_converted']='Les coordonnées sont des latitudes et des longitudes. Elles ont été converties en {crs} par la transformation qu\'utilise la carte.';
$ec_lang['lpn_shp_import_prj_other']='Le .prj indique {theirs}. Ce projet n\'indique aucun système de coordonnées ; les coordonnées ont donc été lues comme étant {frame}, sans conversion.';
$ec_lang['lpn_shp_import_refuse_local']='{file} est en latitude et longitude, et ce projet n\'a aucun emplacement sur la Terre vers lequel les convertir. Géoréférencez-le d\'abord avec Carte, Carte du monde, Attacher, puis importez de nouveau.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} indique {theirs}, et ce projet est en {ours}. Rien n\'a été importé et rien n\'a été converti.';
$ec_lang['lpn_shp_import_refuse_range']='{file} n\'a pas de fichier .prj, et ses coordonnées ne sont pas des latitudes et des longitudes ; elles ne peuvent donc pas être placées dans ce projet.';
$ec_lang['lpn_shp_import_noshp']='{file} ne contient aucun fichier .shp. Sélectionnez soit le .zip d\'un shapefile, soit le .shp avec ses .shx, .dbf et .prj (maintenez Ctrl ou Maj pour en sélectionner plusieurs).';
$ec_lang['lpn_shp_import_manyshp']='{file} contient plus d\'un shapefile. Importez-les un à la fois.';
$ec_lang['lpn_shp_import_unreadable']='{file} n\'est pas un shapefile que cette page peut lire : {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Un shapefile se compose de plusieurs fichiers. Sélectionnez le .shp avec ses .shx, .dbf et .prj (maintenez Ctrl ou Maj pour en sélectionner plusieurs), ou sélectionnez le .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} n\'a pas de fichier .prj, et ses nombres ne sont pas des latitudes et des longitudes, mais ils correspondent à des mètres Web Mercator (EPSG:3857), le système qu\'utilisent QGIS et les cartes Web. Les importer en EPSG:3857 et les convertir pour ce projet ?';
$ec_lang['lpn_shp_import_webmerc_ok']='Importer en EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} indique {theirs}, et lues dans ce système, ses coordonnées tombent à {km} km de ce projet. Lues comme des mètres Web Mercator (EPSG:3857), le système qu\'utilisent QGIS et les cartes Web, elles tombent là où se trouve ce projet. Les importer en EPSG:3857 et les convertir pour ce projet ?';
$ec_lang['lpn_shp_import_reprojected']='Les coordonnées ont été converties de {theirs} en {ours}.';
$ec_lang['lpn_shp_import_unplaced']='{n} enregistrements ont des coordonnées que ce projet ne peut pas placer, par exemple une latitude au-delà de la limite de la carte. Numéros d\'enregistrement : {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Un enregistrement a des coordonnées que ce projet ne peut pas placer, par exemple une latitude au-delà de la limite de la carte. Numéro d\'enregistrement : {list}.';
$ec_lang['lpn_shapes_import_none']='Rien n\'a été importé depuis {file}.';
$ec_lang['lpn_shp_import_convert_hint']='Utilisez Convertir sous… pour copier le projet dans {theirs}, puis importez de nouveau.';
$ec_lang['lpn_shp_import_damaged']='{file} est endommagé ou tronqué ; rien n\'a donc été importé.';
$ec_lang['lpn_shp_import_deleted']='{n} enregistrements marqués comme supprimés dans le .dbf n\'ont pas été importés.';
$ec_lang['lpn_shp_import_deleted_one']='Un enregistrement marqué comme supprimé dans le .dbf n\'a pas été importé.';
$ec_lang['lpn_dxf_import_paperspace']='dans l\'espace papier';
$ec_lang['lpn_shapes_import_more']='et {n} autres';
$ec_lang['lpn_survey_read_error']='Ce fichier n\'a pas pu être lu depuis votre disque.';
$ec_lang['lpn_survey_cancelled']='Rien n\'a été créé et rien n\'a été modifié.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Ce fichier ne contient rien.';
$ec_lang['lpn_survey_err_unreadable']='Ce fichier n\'a pas pu être lu comme une liste de points relevés.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Plusieurs colonnes de ce fichier pourraient être le {axis} ({detail}), et cette page ne choisira pas parmi elles. Laissez une seule d\'entre elles nommée comme le {axis} et réessayez.';
$ec_lang['lpn_survey_err_no_points']='Aucune ligne de ce fichier n\'a pu être lue comme un point relevé. Lignes lues : {detail}';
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
$ec_lang['lpn_survey_format_label']='Format de fichier :';
$ec_lang['lpn_survey_format_internal']='spécifié en interne';
$ec_lang['lpn_survey_create']='Créer des nœuds';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='La première ligne a été ignorée : elle ne nomme aucune colonne connue de cette page.';
$ec_lang['lpn_survey_type_label']='Type de nœud :';
$ec_lang['lpn_survey_confirm_junction']='{n} jonction(s) trouvée(s). Continuer ?';
$ec_lang['lpn_survey_confirm_reservoir']='{n} réservoir(s) trouvé(s). Continuer ?';
$ec_lang['lpn_survey_confirm_tank']='{n} bâche(s) trouvée(s). Continuer ?';
$ec_lang['lpn_survey_report_junction']='{n} jonction(s) importée(s), {m} avec cote.';
$ec_lang['lpn_survey_report_reservoir']='{n} réservoir(s) importé(s), {m} avec cote.';
$ec_lang['lpn_survey_report_tank']='{n} bâche(s) importée(s), {m} avec cote.';
$ec_lang['lpn_survey_report_clean']='Chaque point du fichier a été importé sans modification.';
$ec_lang['lpn_survey_report_notes']='Erreurs et remarques d\'import :';
$ec_lang['lpn_survey_sev_error']='erreur';
$ec_lang['lpn_survey_sev_warning']='avertissement';
$ec_lang['lpn_survey_note_line']='Ligne {line} : {sev} : {code} : {text}';
$ec_lang['lpn_survey_note_row_short']='Trop peu de colonnes pour le format de fichier ci-dessus.';
$ec_lang['lpn_survey_note_coord_missing']='La cellule {axis} est vide.';
$ec_lang['lpn_survey_note_bad_coord']='Le {axis} ne se lit pas comme un nombre.';
$ec_lang['lpn_survey_note_coord_range']='Le {axis} est hors de la plage autorisée par ce projet.';
$ec_lang['lpn_survey_note_bad_elev']='Cote non numérique. Importé sans cote.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Plusieurs colonnes pourraient être la cote, aucune d\'elles n\'a donc été lue.';
$ec_lang['lpn_survey_note_blank_rows']='Lignes vides ignorées : {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Nom déjà utilisé plus tôt dans ce fichier, un nouveau nom a été attribué.';
$ec_lang['lpn_survey_note_id_taken']='Nom déjà présent dans le projet, un nouveau nom a été attribué.';
$ec_lang['lpn_survey_note_id_invalid']='Nom inutilisable ici, un nouveau nom a été attribué.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Lire la description comme des codes de terrain';
$ec_lang['lpn_survey_codes_tip']='Lit le premier mot de chaque description comme un code du tableau. Les points ayant le même code de ligne se joignent en une seule conduite dans l\'ordre du fichier ; WL1 et WL2 sont des lignes distinctes. +0 commence une ligne, -0 en termine une, et CLO en ferme une. JPN suivi d\'un nom de point se joint à ce point (Carlson), et Civil 3D l\'écrit CPN.';
$ec_lang['lpn_survey_codes_col_code']='Code';
$ec_lang['lpn_survey_codes_col_type']='Type d\'élément';
$ec_lang['lpn_survey_codes_add']='Ajouter un code';
$ec_lang['lpn_survey_codes_remove']='Retirer le code';
$ec_lang['lpn_survey_confirm_coded']='{j} jonction(s), {r} réservoir(s), {t} bâche(s) et {p} conduite(s) trouvés. Continuer ?';
$ec_lang['lpn_survey_report_coded']='{j} jonction(s), {r} réservoir(s), {t} bâche(s) et {p} conduite(s) importés, {m} des nœuds avec cote.';
$ec_lang['lpn_survey_note_code_unknown']='Code absent du tableau des codes, importé avec le type de nœud choisi ci-dessus.';
$ec_lang['lpn_survey_note_code_two_nodes']='Plus d\'un code de nœud ; le premier a été utilisé.';
$ec_lang['lpn_survey_note_code_unread']='Tous les mots ne sont pas des codes que cette page lit ; ils sont conservés dans la description.';
$ec_lang['lpn_survey_note_vertex_text']='Tous les mots ne sont pas des codes que cette page lit, et un sommet ne conserve aucune description.';
$ec_lang['lpn_survey_note_join_missing']='JPN ou CPN désigne un point absent de ce fichier ou de ce projet ; aucune conduite n\'est tracée pour lui.';
$ec_lang['lpn_survey_note_join_no_line']='JPN ou CPN sur un point sans code de ligne ; aucune conduite n\'est tracée pour lui.';
$ec_lang['lpn_survey_note_pipe_one_node']='Cette ligne revient au même nœud sans autre nœud entre les deux ; aucune conduite n\'est tracée pour elle.';
$ec_lang['lpn_survey_note_line_one_point']='Seul point de sa ligne ; aucune conduite n\'est tracée à partir de lui.';
$ec_lang['lpn_survey_note_vertices']='Points devenus des sommets de conduite : {detail}. Un sommet ne conserve ni nom, ni cote, ni description.';
$ec_lang['lpn_survey_note_no_desc']='Les codes de terrain sont activés, mais ce fichier n\'a pas de colonne de description ; aucun code n\'a donc été lu.';
$ec_lang['lpn_survey_note_ring_junction']='Ce point est devenu une jonction afin que la boucle puisse se fermer.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Ce point se trouve au même endroit que le nœud précédent ; la conduite entre les deux n\'a donc pas de longueur.';
$ec_lang['lpn_survey_note_node_on_pipe']='Ce point se trouve exactement sur une conduite à laquelle il n\'est pas relié. S\'ils sont connectés, ajoutez JPN pour l\'indiquer.';
$ec_lang['lpn_settings_demand_model']='Modèle de demande';
$ec_lang['lpn_settings_demand_model_tip']='Choisissez comment les jonctions reçoivent le débit. Le modèle piloté par la demande (DDA) livre chaque demande en totalité, quelle que soit la pression. Le modèle piloté par la pression (PDA) livre moins que la demande là où la pression est inférieure à la pression requise, et seul le solveur EPANET le calcule.';
$ec_lang['lpn_settings_demand_model_dda']='Piloté par la demande';
$ec_lang['lpn_settings_demand_model_pda']='Piloté par la pression';
$ec_lang['lpn_settings_min_pressure']='Pression minimale';
$ec_lang['lpn_settings_min_pressure_tip']='Saisissez la pression à laquelle, ou en dessous de laquelle, une jonction ne reçoit aucun débit. Utilisez l\'unité de pression de ce projet.';
$ec_lang['lpn_settings_req_pressure']='Pression requise';
$ec_lang['lpn_settings_req_pressure_tip']='Saisissez la pression à laquelle, ou au-dessus de laquelle, une jonction reçoit toute sa demande. Elle doit être supérieure à la pression minimale. Utilisez l\'unité de pression de ce projet. Laissez vide pour utiliser la valeur par défaut d\'EPANET, qui est en psi pour les unités de débit US et en mètres sinon.';
$ec_lang['lpn_settings_pressure_exponent']='Exposant de pression';
$ec_lang['lpn_settings_pressure_exponent_tip']='Saisissez l\'exposant de la courbe qui monte de l\'absence de débit à la pression minimale jusqu\'à la demande complète à la pression requise.';
$ec_lang['lpn_result_delivered_demand']='Demande livrée';
$ec_lang['lpn_result_delivered_demand_tip']='Le débit que cette jonction reçoit effectivement avec le modèle de demande piloté par la pression. Il est inférieur à la demande lorsque la pression est inférieure à la pression requise.';
$ec_lang['lpn_result_demand_deficit']='Déficit de demande';
$ec_lang['lpn_result_demand_deficit_tip']='La part de la demande de cette jonction qui n\'est pas livrée, parce que la pression est inférieure à la pression requise.';
$ec_lang['lpn_pda_deficit_note']='Jonctions recevant moins que leur demande : {n}.';
$ec_lang['lpn_diag_pda_pressures']='La pression requise doit être supérieure à la pression minimale. Modifiez l\'une des deux dans Paramètres.';
$ec_lang['lpn_inp_drop_pressure_unit']='Ce fichier indique une unité de pression autre que celle que cette page lit pour son unité de débit, soit le psi pour les unités US et le mètre sinon. Chaque pression du fichier est lue ainsi ; vérifiez donc les réglages des vannes, les arroseurs et les limites du modèle piloté par la pression qu\'il contient. La ligne est conservée et réécrite.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Capture d\'écran';
$ec_lang['lpn_screenshot_tip']='Prend une image de la zone de la carte que vous tracez, à une résolution supérieure à celle de l\'écran. Annotez-la, puis copiez-la dans un rapport avec le bouton Copier. Cliquez sans faire glisser pour prendre toute la carte.';
$ec_lang['lpn_screenshot_hint']='Faites glisser un rectangle sur la carte, ou cliquez pour toute la carte. Échap annule.';
$ec_lang['lpn_screenshot_copied']='Capture d\'écran copiée.';
$ec_lang['lpn_screenshot_saved']='Le presse-papiers n\'est pas disponible ici ; la capture d\'écran a donc été téléchargée sous forme de fichier PNG.';
$ec_lang['lpn_screenshot_no_basemap']='Le plan de rues ou l\'image satellite n\'a pas pu être inclus.';
$ec_lang['lpn_screenshot_failed']='La capture d\'écran n\'a pas pu être réalisée.';
$ec_lang['lpn_snip_hint_free']='Faites glisser autour de la zone à découper, ou cliquez pour toute la carte. Échap annule.';
$ec_lang['lpn_snip_tip_rect']='Découper un rectangle (S)';
$ec_lang['lpn_snip_tip_free']='Découper une forme à main levée (S)';
$ec_lang['lpn_snip_tip_mode']='Forme de découpe';
$ec_lang['lpn_snip_tip_map']='Capture d\'écran de toute la carte';
$ec_lang['lpn_snip_tip_pen']='Crayon';
$ec_lang['lpn_snip_tip_eraser']='Gomme : cliquez sur un trait pour le retirer (E)';
$ec_lang['lpn_snip_tip_undo']='Annuler (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Rétablir (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Copier (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='La taille de l\'image en multiple de la zone affichée à l\'écran. Une valeur plus grande donne une image plus nette et un fichier plus volumineux.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Ouvrir l\'application';
$ec_lang['lpn_guide_page_desc']='Manuel d\'utilisation de {name} : une page par chapitre, de la carte et des Propriétés aux scénarios, à l\'analyse du débit d\'incendie et à l\'analyse de criticité.';
$ec_lang['lpn_guide_page_what']='{name} est une application web gratuite de modélisation des réseaux de distribution d\'eau, un prolongement d\'EPANET.';
$ec_lang['lpn_guide_page_missing']='Ce chapitre n\'existe pas. Les chapitres sont listés ci-dessous.';
$ec_lang['lpn_guide_text_demands_box']='Liste les catégories de demande de la jonction sélectionnée, une ligne par catégorie, avec la demande de base et la courbe de modulation de chaque catégorie. Le bouton plus ajoute une catégorie. Avec plus d\'une catégorie, la Demande de base dans les Propriétés est leur total et est en lecture seule. Les Clients regroupés à la jonction sont listés avec leur demande. Dans un scénario, une modification est une valeur personnalisée et Base n\'est pas modifié.';
$ec_lang['lpn_guide_scn_move_term']='Déplacer ou fusionner entre scénarios';
$ec_lang['lpn_guide_scn_move_def']='<p>Pour déplacer ou fusionner des éléments d\'un scénario vers un autre, ouvrez leur Tableau, utilisez le menu contextuel (clic droit) pour <strong>Afficher les scénarios</strong>, puis réglez leur bascule <strong>Est actif</strong> et <strong>Effacer la valeur personnalisée</strong> comme vous le souhaitez dans chaque scénario.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Sous le tableau, <strong>Résultats par élément</strong> liste une ligne par élément du type choisi dans <strong>Type d\'élément</strong>, avec une colonne pour chaque résultat coché dans chaque scénario, par exemple la pression à chaque jonction dans Base, Jour max et Heure de pointe. Un scénario qui a une durée totale de simulation est pris au pas de temps affiché à l\'écran, ou à son dernier pas de temps si son calcul se termine plus tôt, et chaque titre indique l\'heure lue. Un scénario qui ne peut pas être résolu garde des colonnes vides et une note qui dit pourquoi, et un scénario qui n\'a pas convergé est marqué (non convergé) dans ses titres. Copier place le tableau dans le presse-papiers sous forme de texte séparé par des tabulations, prêt à coller dans un tableur. <strong>Télécharger le CSV</strong> enregistre le même tableau dans un fichier. Les deux portent les unités dans les titres et les nombres en entier, sans l\'arrondi affiché dans la boîte. Le signe d\'un débit indique seulement le sens que le solveur a supposé pour la conduite ; hors du solveur, il ne sert qu\'à montrer, dans ce tableau, si un débit a changé de sens d\'un scénario à l\'autre.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Lorsque le projet comporte une simulation en période étendue, choisissez <strong>Un incendie d\'une durée donnée</strong> sous <strong>Pas de rapport testé</strong>. Le <strong>Débit d\'incendie requis</strong> est alors prélevé à la seule jonction sélectionnée sur la carte, à partir de l\'heure indiquée dans <strong>Début de l\'incendie à</strong> et pendant la <strong>Durée de l\'incendie</strong>, tous deux des multiples entiers du pas de temps de la courbe de modulation. La simulation complète est exécutée sur une copie du réseau et comparée à la même simulation sans incendie. Le résumé indique si la jonction maintient la <strong>Pression résiduelle à maintenir</strong> pendant l\'incendie, la pression la plus basse sur l\'ensemble du réseau, si une bâche se vide et si le système se rétablit après l\'incendie. Un tableau donne le niveau le plus bas de chaque bâche, et un autre donne la pression à la jonction de l\'incendie à chaque pas de rapport.</p>';
$ec_lang['lpn_ex_valves_title']='Types de vannes, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Un réservoir en haut d\'une colline alimente un nœud de distribution par une PBV, avec une PRV, une PSV, une FCV, une TCV et une GPV qui en partent, chacune régulant dans le réseau résolu. Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_ex_extension_si_title']='Extension de Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Un modèle d\'extension de conduite principale avec des scénarios d\'étalonnage par essai. Le réseau existant est modélisé par un réservoir et une pompe, d\'après un essai de débit sur borne d\'incendie, à Johnson City, au Texas. Une nouvelle boucle de conduites principales de 300 mm et de 200 mm y est raccordée. Une jonction de borne d\'incendie fournit 95 L/s avec 14 m de pression résiduelle. Litres par seconde, avec mètres et millimètres.';
$ec_lang['lpn_ex_extension_title']='Extension de Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Un modèle d\'extension de conduite principale avec des scénarios d\'étalonnage par essai. Le réseau existant est modélisé par un réservoir et une pompe, d\'après un essai de débit sur borne d\'incendie, à Johnson City, au Texas. Une nouvelle boucle de conduites principales de 12 pouces et de 8 pouces y est raccordée. Une jonction de borne d\'incendie fournit 1 500 gpm avec 20 psi de pression résiduelle. Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_ex_well_si_title']='Puits et bâche de Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Un puits, une pompe, un clapet anti-retour, une boucle et une bâche surélevée, avec une simulation en période étendue de 24 heures et des scénarios Jour max et Heure de pointe, à Munday, au Texas. Une jonction de borne d\'incendie fournit 32 L/s avec 14 m de pression résiduelle. Litres par seconde, avec mètres et millimètres.';
$ec_lang['lpn_ex_well_title']='Puits et bâche de Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Un puits, une pompe, un clapet anti-retour, une boucle et une bâche surélevée, avec une simulation en période étendue de 24 heures et des scénarios Jour max et Heure de pointe, à Munday, au Texas. Une jonction de borne d\'incendie fournit 500 gpm avec 20 psi de pression résiduelle. Gallons par minute, avec pieds et pouces.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='Cliquez pour effacer cette valeur personnalisée.';
$ec_lang['lpn_ovm_dot_alt']='Cette valeur personnalisée est stockée dans l\'alternative « {alternative} ».';
$ec_lang['lpn_ovm_dot_alt_shared']='Cette valeur personnalisée est stockée dans l\'alternative « {alternative} », aussi utilisée par {list} ; l\'effacer ou la modifier les change donc aussi.';
$ec_lang['lpn_ovm_dot_set_from']='Héritée de {name}. Cliquez pour en faire une valeur personnalisée dans ce scénario, en conservant la valeur affichée.';
$ec_lang['lpn_morph_vertex']='Sommet';
$ec_lang['lpn_morph_vertex_base']='Une jonction ne peut être transformée en sommet que dans Base, car les coudes d\'une conduite sont les mêmes dans tous les scénarios.';
$ec_lang['lpn_morph_vertex_base_ask']='Une jonction ne peut être transformée en sommet que dans Base, car les coudes d\'une conduite sont les mêmes dans tous les scénarios. Passer à Base et la transformer ?';
$ec_lang['lpn_morph_vertex_switch']='Passer à Base et transformer';
$ec_lang['lpn_morph_vertex_type']='{id} n\'a pas été transformé en sommet : seule une jonction peut le devenir.';
$ec_lang['lpn_morph_vertex_links']='{id} n\'a pas été transformé en sommet : il relie {n} conduites, et un sommet appartient à exactement une conduite ; une jonction doit donc en relier exactement deux.';
$ec_lang['lpn_morph_vertex_kind']='{id} n\'a pas été transformé en sommet : une pompe ou une vanne y est raccordée, et un sommet n\'appartient qu\'à une conduite.';
$ec_lang['lpn_morph_vertex_loop']='{id} n\'a pas été transformé en sommet : ses deux conduites rejoignent la même autre jonction, et une conduite ne peut pas commencer et finir à la même jonction.';
$ec_lang['lpn_morph_vertex_demand']='{id} n\'a pas été transformé en sommet : il a une demande ou un coefficient d\'émetteur, et un sommet n\'en a pas. Mettez-les d\'abord à 0.';
$ec_lang['lpn_morph_vertex_customers']='{id} n\'a pas été transformé en sommet : des Clients y sont raccordés, et un sommet n\'en a pas.';
$ec_lang['lpn_morph_vertex_text']='{id} n\'a pas été transformé en sommet : un Texte lui est attaché.';
$ec_lang['lpn_morph_vertex_pipes']='{id} n\'a pas été transformé en sommet : ses deux conduites diffèrent par le diamètre ou la rugosité, et une conduite ne peut pas avoir les deux.';
$ec_lang['lpn_morph_vertex_own']='{id} n\'a pas été transformé en sommet : il a sa propre altitude, balise, description ou d\'autres données, et un sommet n\'en a pas. Effacez d\'abord ces données.';
$ec_lang['lpn_morph_vertex_clear_both']='Effacer l\'altitude {elev} et les demandes {demands} de {id} ?';
$ec_lang['lpn_morph_vertex_clear_elev']='Effacer l\'altitude {elev} de {id} ?';
$ec_lang['lpn_morph_vertex_clear_demand']='Effacer les demandes {demands} de {id} ?';
$ec_lang['lpn_morph_vertex_clear_quality']='Effacer la qualité initiale {quality} de {id} ?';
$ec_lang['lpn_morph_vertex_clear_also']='La qualité initiale {quality} est aussi effacée.';
$ec_lang['lpn_morph_vertex_done']='{n} transformés en sommets. À chacun, les deux conduites n\'en forment plus qu\'une, qui garde l\'ID et les valeurs de la première des deux.';
$ec_lang['lpn_calc_hint']='Lorsque « Recalculer automatiquement » est activé, cette commande n\'est pas nécessaire.';
$ec_lang['lpn_calc_hint_mute']='Ne plus afficher';
$ec_lang['lpn_replace_selected_only']='Seulement les éléments sélectionnés';
$ec_lang['lpn_dxf_note_headloss']='Formule de perte de charge : {formula} ({code}). ROUGHNESS est le coefficient de rugosité de cette formule.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Multiplicateur de demande : {n}.';
$ec_lang['lpn_dxf_sections_header']='Sections EPANET de ce réseau : courbes de modulation, contrôles, règles, temps, options et autres paramètres que les blocs ne peuvent pas contenir. EPANET++ relit ce texte lorsque le DXF est importé. Vous pouvez déplacer ce texte ou verrouiller son calque ; gardez-le sur le calque {layer}.';
$ec_lang['lpn_dxf_curve_points']='Points de la courbe de charge de pompe (débit, charge)';
$ec_lang['lpn_file_import_msx']='Fichier EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='Joint un fichier EPANET-MSX (.msx) à ce projet, ou affiche celui qui est déjà joint. Il est conservé avec le projet, réécrit sans modification, et exécuté par le moteur EPANET-MSX dans une simulation en période étendue.';
$ec_lang['lpn_file_export_item_msx']='Fichier EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='Télécharge le fichier EPANET-MSX joint, exactement tel qu\'il a été importé.';
$ec_lang['lpn_msx_report_heading']='{file} joint';
$ec_lang['lpn_msx_report_kept']='Ce fichier EPANET-MSX est conservé avec le projet et réécrit sans modification lorsque le fichier EPANET-MSX est exporté. La qualité de l\'eau est réglée sur Multi-espèces (EPANET-MSX) sous Paramètres, Calcul, Qualité de l\'eau ; une simulation en période étendue exécute donc chaque espèce du fichier.';
$ec_lang['lpn_msx_report_species']='Espèces du fichier : {list}.';
$ec_lang['lpn_msx_report_no_species']='Aucune espèce n\'est listée dans le fichier.';
$ec_lang['lpn_msx_too_big']='{file} est trop volumineux pour être conservé dans le stockage du navigateur ; il n\'a donc pas été joint.';
$ec_lang['lpn_msx_report_missing']='ID du fichier que ce réseau n\'a pas : {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} ne ressemble pas à un fichier EPANET-MSX : il n\'a pas de section [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Fichier EPANET-MSX joint : {file}';
$ec_lang['lpn_msx_removed']='{file} a été retiré de ce projet.';
$ec_lang['lpn_quality_msx']='Multi-espèces (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Espèce';
$ec_lang['lpn_quality_msx_species_tip']='L\'espèce EPANET-MSX que colorent la carte et qu\'affichent le volet Tableaux et le volet Graphique. Chaque espèce du fichier est calculée dans la même simulation ; changer ce choix ne demande donc pas de nouveau calcul. Les valeurs sont dans les unités que déclare le fichier EPANET-MSX : masse par litre pour une espèce dans la masse d\'eau, masse par unité de surface pour une espèce de paroi.';
$ec_lang['lpn_quality_msx_none']='Aucun fichier EPANET-MSX n\'est joint à ce projet. Joignez-en un avec Fichier, Importer, Réseau, Fichier EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='La valeur de cette espèce EPANET-MSX, calculée par le moteur EPANET-MSX, dans les unités que déclare le fichier EPANET-MSX. Pour une liaison, c\'est la moyenne le long de la liaison.';
$ec_lang['lpn_inpup_ask_title']='Importer {file}';
$ec_lang['lpn_inpup_lead']='Choisissez où importer ce fichier EPANET : dans un nouveau projet, ou dans ce projet.\n\nÀ l\'importation, les éléments sont appariés par ID. Les valeurs sont modifiées sur les éléments correspondants, les éléments présents seulement dans le fichier sont ajoutés, et les éléments présents seulement dans ce projet restent inchangés.';
$ec_lang['lpn_inpup_how']='Dans ce projet, les éléments sont appariés par ID. Les valeurs sont modifiées sur les éléments correspondants, les éléments présents seulement dans le fichier sont ajoutés, et les éléments présents seulement dans ce projet restent inchangés.';
$ec_lang['lpn_inpup_base_note']='Choisir Base n\'efface aucune valeur personnalisée de scénario.';
$ec_lang['lpn_inpup_btn_new']='Un nouveau projet';
$ec_lang['lpn_inpup_btn_project']='Ce projet, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, ouvert actuellement';
$ec_lang['lpn_inpup_btn_newscn']='Un nouveau scénario, enfant de {parent}';
$ec_lang['lpn_inpup_newscn_name']='Nom, si vous choisissez un nouveau scénario';
$ec_lang['lpn_inpup_new_scn']='Le scénario {scenario}, enfant de {parent}, a été créé et ouvert.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Un nouveau scénario';
$ec_lang['lpn_inpup_new_scn_basic']='Le scénario {scenario} a été créé et ouvert.';
$ec_lang['lpn_inpup_new_none']='Aucun scénario n\'a été créé.';
$ec_lang['lpn_survey_where_title']='Importer des points relevés';
$ec_lang['lpn_survey_where_lead']='Chaque point devient un nœud. Choisissez où placer les nœuds.';
$ec_lang['lpn_survey_where_note']='Dans un scénario, les nœuds sont inactifs dans Base et actifs seulement dans ce scénario. Choisir Base les ajoute à Base, de sorte que chaque scénario en hérite.';
$ec_lang['lpn_inpup_title']='Mettre à jour à partir d\'un fichier EPANET';
$ec_lang['lpn_gjup_lead']='Choisissez où importer ce fichier GeoJSON : dans un nouveau projet, ou dans ce projet.\n\nÀ l\'importation, les éléments sont appariés par ID. Les valeurs sont modifiées sur les éléments correspondants, les éléments présents seulement dans le fichier sont ajoutés, et les éléments présents seulement dans ce projet restent inchangés.';
$ec_lang['lpn_gjup_title']='Mettre à jour à partir d\'un fichier GeoJSON';
$ec_lang['lpn_gjup_h_notes']='Notes d\'importation';
$ec_lang['lpn_inpup_heading']='{file} importé dans {scenario} de {project}';
$ec_lang['lpn_inpup_counts']='Valeurs modifiées ({n}), sur des éléments ({m}). Éléments ajoutés ({a}). Éléments conservés que le fichier ne contient pas ({k}).';
$ec_lang['lpn_inpup_undo']='Annuler défait tout en une seule étape.';
$ec_lang['lpn_inpup_nothing']='Chaque valeur du fichier qui correspond à un élément d\'ici est déjà identique dans {scenario}.';
$ec_lang['lpn_inpup_status']='{file} importé dans {scenario} de {project}. Valeurs modifiées ({n}). Éléments ajoutés ({a}).';
$ec_lang['lpn_inpup_h_changed']='Valeurs modifiées';
$ec_lang['lpn_inpup_row']='{id}, {property} : de {old} à {new}';
$ec_lang['lpn_inpup_more']='{n} de plus';
$ec_lang['lpn_inpup_blank']='vide';
$ec_lang['lpn_inpup_h_added']='Éléments ajoutés';
$ec_lang['lpn_inpup_h_kept']='Conservés, absents du fichier';
$ec_lang['lpn_inpup_h_na']='Non appliqué';
$ec_lang['lpn_inpup_na_general']='Le fichier contient aussi {items}. Rien de cela n\'a été appliqué.';
$ec_lang['lpn_inpup_na_type']='Le fichier indique un type différent pour ces éléments ; aucune de leurs valeurs n\'a donc été modifiée : {ids}';
$ec_lang['lpn_inpup_na_owned']='Le type de conduite indique certaines valeurs de ces conduites ; ces valeurs n\'ont donc pas été modifiées : {ids}';
$ec_lang['lpn_inpup_na_roughness']='La rugosité n\'a pas été appliquée, car ce projet utilise la formule de Darcy-Weisbach et la rugosité n\'est pas comparée dans ce cas.';
$ec_lang['lpn_inpup_na_geo']='Les éléments présents seulement dans le fichier ({n}) n\'ont pas été ajoutés, car le fichier et ce projet utilisent des systèmes de coordonnées différents.';
$ec_lang['lpn_inpup_na_refs']='Ces éléments ajoutés renvoient à une courbe de modulation ou à une courbe que ce projet n\'a pas ; la référence a donc été omise : {ids}';
$ec_lang['lpn_inpup_na_msx']='Le fichier .msx choisi avec ce fichier n\'a pas été lu. Pour le joindre à ce projet, choisissez-le seul.';
$ec_lang['lpn_inpup_refused_heading']='Rien n\'a été modifié dans {project}.';
$ec_lang['lpn_inpup_refused_lead']='Les unités du fichier diffèrent de celles de ce projet, et cette page ne convertit pas les nombres d\'un fichier. Importez le fichier comme nouveau projet, ou ouvrez un projet qui utilise les mêmes unités.';
$ec_lang['lpn_inpup_unit_row']='{family} : le fichier utilise {file} et ce projet utilise {project}.';
$ec_lang['lpn_inpup_method_row']='Formule de perte de charge : le fichier utilise {file} et ce projet utilise {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='La formule de perte de charge du fichier diffère de celle de ce projet, et cette page ne convertit pas les valeurs de rugosité. Importez le fichier comme nouveau projet, ou ouvrez un projet qui utilise la même formule.';
$ec_lang['lpn_inpup_refused_lead_both']='Les unités et la formule de perte de charge du fichier diffèrent de celles de ce projet, et cette page ne convertit pas les nombres d\'un fichier. Importez le fichier comme nouveau projet, ou ouvrez un projet qui utilise les mêmes unités et la même formule.';
$ec_lang['lpn_inpup_failed']='La mise à jour s\'est arrêtée avant la fin ; rien n\'a donc été modifié dans {project}. Importez le fichier comme nouveau projet pour l\'ouvrir. Raison : {reason}';
$ec_lang['lpn_inpup_i_positions']='positions des éléments existants';
$ec_lang['lpn_inpup_i_connections']='connexions';
$ec_lang['lpn_inpup_i_descriptions']='descriptions';
$ec_lang['lpn_inpup_i_patterns']='courbes de modulation';
$ec_lang['lpn_inpup_i_curves']='courbes';
$ec_lang['lpn_inpup_i_controls']='contrôles';
$ec_lang['lpn_inpup_i_rules']='règles';
$ec_lang['lpn_inpup_i_options']='options';
$ec_lang['lpn_roughness_method_note']='⚠ Conduites dont la rugosité est hors de la plage normale pour {method} : {n}. Les valeurs sont inchangées et ont pu être saisies pour une autre méthode de frottement.';
$ec_lang['lpn_field_cv_tip']='Cette conduite ne laisse passer l\'eau que de son nœud de départ vers son nœud d\'arrivée, comme un clapet anti-retour. Si l\'écoulement devait s\'inverser, la conduite se ferme jusqu\'à pouvoir de nouveau s\'écouler vers l\'aval. EPANET appelle cet état CV.';
$ec_lang['lpn_theme_hc']='Contraste élevé';
$ec_lang['lpn_theme_amber']='Ambre';
$ec_lang['lpn_theme_green']='Vert';
$ec_lang['lpn_theme_platinum']='Platine';
$ec_lang['lpn_theme_rounded']='Arrondi';
$ec_lang['lpn_theme_desktop']='Bureau';
$ec_lang['lpn_theme_newspaper']='Journal';
$ec_lang['lpn_theme_arcade']='Arcade';
$ec_lang['lpn_theme_space']='Espace';
$ec_lang['lpn_theme_prairie']='Prairie';
$ec_lang['lpn_ovl_clear_same']='Effacer les valeurs personnalisées égales à la valeur héritée';
$ec_lang['lpn_ovl_clear_same_ask']='Effacer les valeurs personnalisées de {name} qui sont égales à la valeur héritée ({n} au total) ? Chaque valeur reste telle quelle et est de nouveau héritée. Annuler défait cette opération.';
$ec_lang['lpn_settings_held_item']='{setting} : {restores}';
$ec_lang['lpn_ovm_restores']='Effacer rétablit {value}, {source}.';
$ec_lang['lpn_settings_held_from']='la valeur dans {parent}';
$ec_lang['lpn_settings_held_default']='la valeur par défaut';
$ec_lang['lpn_settings_held_none']='aucun texte';
$ec_lang['lpn_dem_scenario']='Les altitudes écrites ici sont des valeurs personnalisées dans le scénario {scenario}.';
$ec_lang['lpn_dem_base']='Les altitudes écrites ici vont dans Base ; chaque scénario qui n\'a pas personnalisé une altitude en hérite.';
$ec_lang['lpn_settings_grp_size']='Taille';
$ec_lang['lpn_settings_grp_angle']='Angle';
$ec_lang['lpn_settings_grp_zoom']='Zoom';
$ec_lang['lpn_settings_grp_positions']='Positions';
$ec_lang['lpn_settings_grp_thematic']='Thématique';
$ec_lang['lpn_time_run_unbalanced']='Pas de temps non équilibrés ({n}).';
$ec_lang['lpn_time_run_warnings']='Avertissements ({n}).';
$ec_lang['lpn_time_run_see_report']='Voir {report}.';
$ec_lang['lpn_scncmp_progress']='Résolution du scénario {done} sur {total}…';
$ec_lang['lpn_scncmp_stopped']='Arrêt après {done} scénarios sur {total}. Les résultats ci-dessous sont ceux déjà terminés.';
$ec_lang['lpn_scnres_title']='Résultats par élément';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Cochez au moins un résultat à afficher.';
$ec_lang['lpn_scnres_empty']='Ce projet ne contient aucun de ces éléments.';
$ec_lang['lpn_scnres_time_note']='Un scénario qui a une durée totale de simulation est lu au pas de temps affiché à l\'écran, {time}, ou à son dernier pas de temps si son calcul se termine plus tôt. Chaque titre indique l\'heure lue.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(régime permanent)';
$ec_lang['lpn_scnres_not_converged']='(non convergé)';
$ec_lang['lpn_scnres_not_converged_note']='Une colonne marquée {mark} affiche les derniers résultats atteints par le solveur avant qu\'il s\'arrête sans avoir convergé.';
$ec_lang['lpn_scnres_failed']='{scenario} n\'a pas pu être résolu ; ses colonnes sont donc vides. {why}';
$ec_lang['lpn_scnres_flow_tip']='Le signe d\'un débit est le signe de sens interne du solveur. Il ne sert à rien en dehors du solveur, sauf à montrer ici si un débit a changé de sens d\'un scénario à l\'autre.';
$ec_lang['lpn_scnres_stale']='Recalculer est désactivé ; les résultats de la carte et du volet Tableaux proviennent donc d\'une résolution antérieure. Les colonnes de {scenario} ici sont résolues à partir des données d\'entrée actuelles et peuvent en différer.';
$ec_lang['lpn_report_copy_html']='Copier le HTML';
$ec_lang['lpn_demand_cats']='Catégories de demande';
$ec_lang['lpn_demand_total_tip']='Le total des demandes de base de toutes les catégories de demande de cette jonction. Pour modifier une catégorie, ouvrez la boîte Catégories de demande.';
$ec_lang['lpn_when']='Pas de rapport testé';
$ec_lang['lpn_when_now']='Le pas de rapport affiché à l\'écran';
$ec_lang['lpn_when_hour']='Un pas de rapport choisi';
$ec_lang['lpn_when_minp']='Le pas de rapport de pression la plus basse';
$ec_lang['lpn_when_all']='Chaque pas de rapport, pire cas';
$ec_lang['lpn_when_step']='Pas de rapport';
$ec_lang['lpn_when_run']='Toute la simulation';
$ec_lang['lpn_dur_option']='Un incendie d\'une durée donnée';
$ec_lang['lpn_dur_start']='Début de l\'incendie à';
$ec_lang['lpn_dur_junction']='Jonction de l\'incendie';
$ec_lang['lpn_dur_junction_none']='Aucune sélectionnée. Sélectionnez une jonction sur la carte.';
$ec_lang['lpn_dur_junction_many']='Plusieurs sont sélectionnées. Sélectionnez une seule jonction sur la carte.';
$ec_lang['lpn_dur_length']='Durée de l\'incendie';
$ec_lang['lpn_dur_length_tip']='Heures et minutes, par exemple 2:00. Le débit d\'incendie est le Débit d\'incendie requis, prélevé à la seule jonction sélectionnée sur la carte à partir de l\'heure de début et pendant cette durée. La simulation complète en période étendue est exécutée sur une copie du réseau et comparée à la même simulation sans incendie. Le début et la durée doivent être des multiples entiers du pas de temps de la courbe de modulation. Le système est considéré comme rétabli lorsque, au dernier pas de rapport, aucune jonction ne s\'écarte de plus d\'environ 0,14 psi (1 kPa) et aucune bâche de plus d\'environ 0,3 ft (0,1 m) de la simulation sans incendie.';
$ec_lang['lpn_dur_no_junction']='Sélectionnez une jonction pour l\'incendie.';
$ec_lang['lpn_dur_bad_time']='Le début et la durée doivent être des multiples entiers du pas de temps de la courbe de modulation, {step}, et l\'incendie doit commencer pendant la simulation.';
$ec_lang['lpn_dur_head']='Débit d\'incendie de {flow} à la jonction {id}, de {start} à {end}.';
$ec_lang['lpn_dur_holds']='✓ La jonction {id} maintient au moins {pressure} pendant l\'incendie, au-dessus de la pression résiduelle de {residual}, à {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Seulement {delivered} sur les {flow} du débit d\'incendie sont fournis à la jonction {id}, à {time} ; la pression résiduelle ne constitue donc pas un test de cet incendie.';
$ec_lang['lpn_dur_fails']='⚠ La jonction {id} tombe à {pressure} pendant l\'incendie, sous la pression résiduelle de {residual}, à {time}.';
$ec_lang['lpn_dur_lowest']='La pression la plus basse sur l\'ensemble du réseau est de {pressure}, à la jonction {id}, à {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Aucune bâche ne se vide.';
$ec_lang['lpn_dur_empties']='⚠ La bâche {id} se vide à {time}. Les pressions à partir de ce pas ne sont pas lues.';
$ec_lang['lpn_dur_recovers']='✓ Le système se rétablit après l\'incendie : à {time}, le dernier pas de rapport, aucune jonction ne s\'écarte de la simulation sans incendie de plus de {pressure} et aucune bâche de plus de {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ À {time}, le dernier pas de rapport, la bâche {id} n\'est pas revenue à son niveau sans incendie. L\'écart est de {level}, pour une tolérance de {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ À {time}, le dernier pas de rapport, la jonction {id} n\'est pas revenue à sa pression sans incendie. L\'écart est de {pressure}, pour une tolérance de {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='L\'incendie dure jusqu\'à la fin de la simulation ; le rétablissement après l\'incendie n\'est donc pas évalué.';
$ec_lang['lpn_dur_recovery_cut']='La simulation s\'est arrêtée avant sa fin ; le rétablissement après l\'incendie n\'est donc pas évalué.';
$ec_lang['lpn_dur_col_pressure']='Pression à la jonction de l\'incendie';
$ec_lang['lpn_dur_col_nofire']='Pression sans l\'incendie';
$ec_lang['lpn_dur_col_low']='Niveau le plus bas atteint';
$ec_lang['lpn_col_level']='Niveau';
$ec_lang['lpn_dur_col_margin']='Au-dessus de la profondeur d\'eau minimale';
$ec_lang['lpn_dur_col_drop']='Baisse depuis le début';
$ec_lang['lpn_dur_col_end']='Niveau à la fin';
$ec_lang['lpn_dur_col_end_nofire']='Niveau à la fin sans l\'incendie';
$ec_lang['lpn_crit_col_hours']='Heures sous le minimum';
$ec_lang['lpn_crit_col_stopped']='Simulation arrêtée à';
$ec_lang['lpn_crit_col_empty']='Vidange de la bâche';
$ec_lang['lpn_ds_run_note']='Jugé sur toute la simulation, à chaque pas de rapport.';
$ec_lang['lpn_ds_limit_at']='Pas de rapport limitant : {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ Avec un facteur d\'échelle de la demande de {m}, une bâche se vide à {time}.';
$ec_lang['lpn_ds_lowest_at_time']='Avec un facteur d\'échelle de la demande de {m}, la pression la plus basse est de {pressure}, à la jonction {id}, à {time}.';
$ec_lang['lpn_crit_run_note']='Chaque panne a été simulée sur toute la durée de la simulation ({n} pas de rapport).';
$ec_lang['lpn_ff_working_steps']='En cours : pas de rapport {step} sur {steps}, jonction {done} sur {total}.';
$ec_lang['lpn_ff_col_hour']='Pas du débit le plus faible';
$ec_lang['lpn_ds_col_hour']='Pas de la pression la plus basse';
$ec_lang['lpn_ff_no_steps']='Une bâche se vide à {time}, avant que le premier pas de rapport ait pu être testé ; aucun pas n\'a donc été testé.';
$ec_lang['lpn_ff_tank_empties']='Une bâche se vide à {time} ; les pas à partir de ce moment n\'ont pas été testés.';
$ec_lang['lpn_crit_col_lowest_tip']='Lue seulement avant qu\'une bâche se vide. Après ce pas, les jonctions privées de source indiquent des pressions sans signification ; la colonne Vidange de la bâche donne le pas.';
$ec_lang['lpn_crit_empty_note']='Les pressions les plus basses sont lues avant qu\'une bâche se vide. Les jonctions sous le minimum comprennent celles privées de source à partir de ce pas.';
$ec_lang['lpn_ff_at_step']='Testé au pas de rapport {time}.';
$ec_lang['lpn_ff_at_minp']='Testé à {time}, le pas de rapport de pression la plus basse parmi les jonctions testées.';
$ec_lang['lpn_ff_at_all']='Pire cas de {n} pas de rapport. Chaque ligne montre le pas du plus faible débit disponible pour cette jonction.';
$ec_lang['lpn_ff_col_more']='Combien d\'autres';
$ec_lang['lpn_crit_col_unserved_peak']='Plus grande demande non desservie';
$ec_lang['lpn_file_import_dxfnet']='Fichier DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='Crée un nouveau projet à partir d\'un fichier DXF exporté par cette page. Les blocs et polylignes sur les calques dont le nom commence par C-WATR-MODL- sont lus avec leurs attributs. Tout le reste du dessin est listé et non lu.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Ces calques ne commencent pas par {prefix} ; rien n\'y a donc été lu.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Ces calques commencent par {prefix} mais ne continuent pas par un code d\'élément que cette page écrit (NODE, LINK, RESV, TANK, PUMP, VALV ou CUST) et une alternative ; rien n\'y a donc été lu.';
$ec_lang['lpn_dxfnet_note_alternative']='Ces calques appartiennent à une alternative autre que {alt}, celle qui a été lue ; rien n\'y a donc été lu.';
$ec_lang['lpn_dxfnet_note_alt_read']='Le dessin n\'a pas d\'alternative BASE. L\'alternative {alt} a été lue.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Ces pompes indiquent un ID de courbe qu\'une autre pompe utilise avec des points différents. La première courbe a été conservée.';
$ec_lang['lpn_dxfnet_note_shapes']='Ces calques contiennent des Figures, que cette importation ne lit pas. Utilisez Importer, Figures, Fichier DXF pour elles.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Ces entités ne sont pas d\'un type que cette importation lit sur leur calque, et n\'ont pas été importées.';
$ec_lang['lpn_dxfnet_note_paper_space']='Les entités de l\'espace papier n\'ont pas été lues : {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Ces balises d\'attribut ne sont pas de celles que cette page écrit pour leur bloc, et leurs valeurs n\'ont pas été importées.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Ces blocs ne sont pas le bloc que cette page écrit pour leur calque, et n\'ont pas été importés.';
$ec_lang['lpn_dxfnet_note_bad_id']='Ces éléments ont un ID vide, de plus de 31 caractères, ou qui contient une espace, un point-virgule ou un guillemet, et n\'ont pas été importés.';
$ec_lang['lpn_dxfnet_note_dup_id']='Ces ID sont indiqués par plus d\'un élément du même type. Seul le premier a été importé.';
$ec_lang['lpn_dxfnet_note_no_position']='Ces blocs n\'ont pas de position utilisable et n\'ont pas été importés.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Ces polylignes n\'ont pas de bloc en leur milieu pour indiquer l\'ID et les propriétés de la liaison, et n\'ont pas été importées.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Ces blocs de liaison n\'ont pas de polyligne passant par leur milieu, et n\'ont pas été importés.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Ces branchements se terminent là où il n\'y a pas de bloc client, et n\'ont pas été importés.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Ces liaisons ont une extrémité où deux nœuds se trouvent au même point ; le nœud où la liaison se termine ne peut donc pas être déterminé, et elles n\'ont pas été importées.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Ces liaisons ont une extrémité où il n\'y a pas de nœud, et n\'ont pas été importées.';
$ec_lang['lpn_dxfnet_note_end_loop']='Ces liaisons commencent et finissent au même nœud, et n\'ont pas été importées.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Ces pompes n\'indiquent aucune courbe de charge ; Calculer ne donnera donc pas les résultats d\'origine tant que chacune n\'a pas reçu une courbe.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Le fichier lisez-moi indique un système de coordonnées que cette page ne connaît pas ; le dessin a donc été ouvert comme une grille, sans emplacement sur une carte.';
$ec_lang['lpn_dxfnet_note_method']='La formule de perte de charge n\'est pas dans le fichier ; Hazen-Williams a donc été supposée. Les valeurs de rugosité ont été lues comme le C de Hazen-Williams.';
$ec_lang['lpn_dxfnet_note_geo_export']='Ce dessin a été exporté d\'un projet en latitude et longitude. Il s\'ouvre en {crs}, en mètres, au même endroit sur la carte.';
$ec_lang['lpn_dxfnet_note_sections_read']='Les sections EPANET intégrées au dessin ont été lues : {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='Les sections EPANET intégrées au dessin n\'ont pas pu être lues comme un fichier EPANET ; aucune n\'a donc été importée.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} jonctions, réservoirs et bâches.';
$ec_lang['lpn_dxfnet_count_links']='{n} conduites, pompes et vannes.';
$ec_lang['lpn_dxfnet_count_customers']='{n} clients.';
$ec_lang['lpn_dxfnet_held_custom']='propriétés personnalisées';
$ec_lang['lpn_dxfnet_held_text']='Textes de la carte et positions d\'étiquettes placées à la main';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Le dessin indique ces unités, que cette page ne connaît pas. Les unités en usage ont été conservées pour elles.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Le dessin indique ses coordonnées en {coord} et ses longueurs en {length}. Les coordonnées ont été lues en {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Les branchements de ces clients ne commencent ni sur une conduite ni à un nœud. Les clients ont été placés sans raccordement.';
$ec_lang['lpn_dxfnet_note_not_held']='Un fichier DXF ne conserve pas ceci ; rien n\'a donc été importé :';
$ec_lang['lpn_dxfnet_none']='Rien n\'a été importé de {file}. Il n\'a aucun bloc, sur des calques commençant par {prefix}, que cette page puisse lire.';
$ec_lang['lpn_dxfnet_report_lead']='Ce qui n\'a pas été lu, et chaque modification faite à l\'importation, est listé ci-dessous avec le calque, le bloc ou l\'ID concerné :';
$ec_lang['lpn_shapes_every_scenario']='Les Figures apparaissent dans chaque scénario.';
$ec_lang['lpn_shapes_this_scenario']='Les Figures apparaissent dans {scenario} seulement.';
$ec_lang['lpn_library_import_every_scenario']='Chaque scénario peut les utiliser.';
$ec_lang['lpn_menu_back']='Retour';
$ec_lang['lpn_diag_valve_conflict']='Ces vannes de régulation sont raccordées entre elles d\'une façon qu\'EPANET n\'admet pas, comme deux vannes de réduction de pression en série. Insérez une courte conduite entre elles :';
$ec_lang['lpn_diag_gpv_curve_order']='Les courbes de perte de charge de ces vannes à usage général ne peuvent pas être lues : chaque débit doit être supérieur au précédent, et une courbe à un point exige un débit supérieur à zéro :';
$ec_lang['lpn_gpv_one_point_note']='⚠ Ces vannes à usage général ont une courbe de perte de charge à un seul point ; leur perte de charge a donc été prise proportionnelle au débit, passant par ce point : {ids}';
$ec_lang['lpn_gis_title']='Couches d\'arrière-plan d\'un serveur SIG';
$ec_lang['lpn_gis_unlocatable']='Les couches d\'arrière-plan exigent un projet placé sur la Terre.';
$ec_lang['lpn_gis_kind']='Type de serveur';
$ec_lang['lpn_gis_kind_xyz']='URL de tuiles';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Adresse du serveur';
$ec_lang['lpn_gis_wms_layers']='Noms des couches WMS (séparés par des virgules)';
$ec_lang['lpn_gis_add']='Ajouter la couche';
$ec_lang['lpn_gis_menu']='Ajouter une couche…';
$ec_lang['lpn_gis_draw']='Afficher';
$ec_lang['lpn_gis_opacity']='Opacité';
$ec_lang['lpn_gis_note']='Ajouter une couche envoie la zone affichée à l\'écran, et votre adresse IP, au serveur que vous indiquez. Ouvrir un projet qui contient une couche les envoie de nouveau.';
$ec_lang['lpn_gis_err_address']='L\'adresse du serveur doit commencer par https://.';
$ec_lang['lpn_gis_err_template']='Une URL de tuiles doit contenir {z}, {x} et {y}.';
$ec_lang['lpn_gis_err_layers']='Saisissez au moins un nom de couche WMS.';
$ec_lang['lpn_gis_err_mapserver']='Une adresse ArcGIS doit se terminer par /MapServer.';
$ec_lang['lpn_gis_unreachable']='inaccessible';
$ec_lang['lpn_gis_failed']='{host} n\'a pas renvoyé d\'image de carte. Sa couche n\'est pas dessinée.';
$ec_lang['lpn_screenshot_no_gis']='Une couche d\'arrière-plan d\'un serveur SIG n\'a pas pu être incluse.';
$ec_lang['lpn_export_holds_scenario']='Il ne contient que le scénario {scenario}.';
$ec_lang['lpn_export_holds_base']='Il ne contient que le scénario Base.';
$ec_lang['lpn_geojson_results_other']='Aucun résultat n\'est inclus, car les résultats à l\'écran appartiennent au scénario {scenario}.';
$ec_lang['lpn_survey_added_scenario']='Les nœuds ont été ajoutés à {scenario}. Dans Base, ils sont inactifs.';
$ec_lang['lpn_pane_pasted_scenario']='Ces valeurs sont des valeurs personnalisées dans le scénario {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Nouvelles valeurs personnalisées ({n}).';
$ec_lang['lpn_run_of_scenario']='Résultats du scénario {scenario}.';
$ec_lang['lpn_calib_scenario']='Comparé aux résultats du scénario {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Les alternatives stockées dans ce projet ne sont pas dans le fichier.';
$ec_lang['lpn_export_confirm_title']='Exporter {format}';
$ec_lang['lpn_noscn_lead']='Ce projet compte {n} scénarios, mais {format} n\'a ni scénarios ni alternatives.';
$ec_lang['lpn_noscn_fmt_inp']='un fichier EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='un fichier GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='un fichier DXF';
$ec_lang['lpn_export_goes_scenario']='Exportation du scénario « {scenario} » vers un nom de fichier unique.';
$ec_lang['lpn_export_goes_base']='Exportation du scénario Base.';
$ec_lang['lpn_export_receipt_heading']='{file} exporté de {scenario} de {project}.';
$ec_lang['lpn_export_receipt_note']='Il s\'agit d\'une exportation, non d\'un enregistrement : ce projet n\'est pas lié au fichier.';
$ec_lang['lpn_dxf_exported_geo_tail']='Ses coordonnées sont en {crs}, en mètres, et non en latitude et longitude.';
$ec_lang['lpn_field_auto_length']='Longueur auto';
$ec_lang['lpn_field_auto_length_tip']='Longueur auto : lorsque la case est cochée, la longueur est mesurée le long de la pente : le long de la ligne dessinée, avec la montée ou la descente entre les deux altitudes d\'extrémité, et elle suit le dessin lorsqu\'un nœud est déplacé ou qu\'une altitude d\'extrémité change. Décochez la case pour saisir une longueur de votre choix.';
$ec_lang['lpn_edit_pipetypes']='Modifier les types…';
$ec_lang['lpn_edit_fittings']='Modifier les raccords…';
$ec_lang['lpn_edit_curves']='Modifier les courbes…';
$ec_lang['lpn_field_tank_level_short']='Profondeur d\'eau initiale';
$ec_lang['lpn_field_tank_minlevel_short']='Profondeur d\'eau minimale';
$ec_lang['lpn_field_tank_maxlevel_short']='Profondeur d\'eau maximale';
$ec_lang['lpn_field_active_short']='Actif ?';
$ec_lang['lpn_field_cv_short']='Clapet anti-retour';
$ec_lang['lpn_field_km_short_tip']='Coefficient de perte de charge singulière (locale), k : la charge perdue dans les raccords et les coudes le long de la conduite, en multiple de la hauteur de vitesse.';
$ec_lang['lpn_field_km_fittings_tip']='Coefficient de perte de charge singulière (locale), k : la somme des coefficients de la liste de raccords choisie ci-dessus. Choisissez « Aucune liste de raccords choisie » pour saisir une valeur.';
$ec_lang['lpn_field_valve_km_short_tip']='Coefficient de perte de charge singulière (locale), k : la perte à travers le corps de la vanne lorsqu\'elle est entièrement ouverte, en multiple de la hauteur de vitesse, en plus de toute perte due au réglage de la vanne. Utilisez 0 pour l\'ignorer.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Coefficient de réaction dans la masse d\'eau : la vitesse de réaction dans la masse d\'eau de cette conduite (voir l\'aide d\'EPANET). Un nombre négatif fait décroître le produit chimique et un nombre positif l\'augmente. Vide signifie utiliser le coefficient défini pour tout le réseau sous Paramètres, Calcul, Qualité de l\'eau.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Coefficient de réaction à la paroi : la vitesse de réaction à la paroi de cette conduite (voir l\'aide d\'EPANET). Un nombre négatif fait décroître le produit chimique. Vide signifie utiliser le coefficient défini pour tout le réseau sous Paramètres, Calcul, Qualité de l\'eau.';
$ec_lang['lpn_reaction_tank_short_tip']='Coefficient de réaction : la vitesse de réaction dans l\'eau contenue dans cette bâche, en 1/jour. Un nombre négatif fait décroître le produit chimique et un nombre positif l\'augmente. Vide signifie utiliser le coefficient de réaction dans la masse d\'eau défini pour tout le réseau sous Paramètres, Calcul, Qualité de l\'eau.';
$ec_lang['lpn_field_tank_level_short_tip']='Profondeur d\'eau initiale : la profondeur d\'eau dans la bâche au début de la simulation, mesurée depuis le fond de la bâche.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Profondeur d\'eau minimale : la plus petite profondeur d\'eau admissible dans la bâche, mesurée depuis le fond de la bâche.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Profondeur d\'eau maximale : la plus grande profondeur d\'eau admissible dans la bâche, mesurée depuis le fond de la bâche.';
$ec_lang['u_millifeet']='millipieds';
$ec_lang['lpn_pane_paste_text_no_words']='Ligne {row} : un nouveau texte a besoin de son contenu.';
$ec_lang['lpn_field_tank_minvol']='Volume minimal';
$ec_lang['lpn_field_tank_minvol_tip']='Le volume d\'eau dans la bâche à sa profondeur minimale, dans l\'unité de volume, pour une bâche à fond incliné ou courbe ; 0 utilise le diamètre de la bâche et la profondeur minimale, et une courbe de volume l\'emporte sur cette valeur.';
$ec_lang['lpn_field_tank_overflow']='Peut déborder';
$ec_lang['lpn_field_tank_overflow_tip']='Choisissez Oui pour qu\'une bâche pleine déverse ce qu\'elle ne peut pas contenir, de sorte que la conduite qui y arrive reste ouverte. Choisissez Non pour fermer la conduite qui arrive à une bâche pleine. Seule une simulation en période étendue utilise ce réglage.';
$ec_lang['lpn_popup_boxtitle_of']='Propriétés : {asset}';
$ec_lang['lpn_ovm_push_ask']='Remonter cette valeur personnalisée vers {target} ?';
$ec_lang['lpn_ovm_push_others']=' Les {n} scénarios qui en héritent seront modifiés.';
$ec_lang['lpn_ovm_push_ask_cur']='Remonter cette valeur personnalisée ? Valeur actuelle dans {target} : {old}.';
$ec_lang['lpn_ovm_push_tip']='Remonter cette valeur personnalisée';
$ec_lang['lpn_export_table_scn_keeps']='Avec Tous choisi, le fichier contient une feuille pour chaque scénario. Les scénarios parents, les alternatives et l\'héritage ne figurent pas dans le fichier.';
$ec_lang['lpn_contour_follows']='Utilise les réglages « {link} » du projet.';
$ec_lang['lpn_contour_none_note']='Rien à tracer : « Colorer les nœuds selon » est réglé sur « Aucune couleur ».';
$ec_lang['lpn_file_export_item_wtg']='Fichier .wtg…';
$ec_lang['lpn_file_export_wtg_tip']='Télécharger ce réseau sous forme de projet .wtg : un fichier .wtg et sa base de données .wtg.sqlite, ensemble dans un seul fichier .zip.';
$ec_lang['lpn_wtg_export_lost_lead']='Cette exportation n\'écrit pas encore ce qui suit :';
$ec_lang['lpn_wtg_export_lost_quality']='Qualité de l\'eau : l\'analyse, les réactions, les sources et le mélange dans les bâches.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Une courbe de modulation du prix de l\'énergie que le projet ne définit pas.';
$ec_lang['lpn_wtg_export_lost_rules']='Des contrôles basés sur des règles, qui ne sont pas écrits (règles {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Des contrôles fondés sur la pression d\'une jonction ou sur une autre condition (liaisons {ids}). Chacun est écrit sous la forme des heures fixes auxquelles le calcul EPANET a ouvert ou fermé la liaison.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Modèle de mélange des bâches (bâches {ids}). Les bâches sont écrites comme entièrement mélangées.';
$ec_lang['lpn_wtg_export_lost_positions']='Les vraies positions sur la carte. Les éléments sont placés en pieds à une seule échelle ; le dessin garde donc sa forme, mais pas son emplacement.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Le multiplicateur de demande {value}, en tant que réglage. Chaque demande est écrite déjà multipliée par lui.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Le modèle de demande {value} (analyse pilotée par la pression). Il n\'est pas écrit ; un calcul utilise donc les demandes telles qu\'indiquées.';
$ec_lang['lpn_wtg_export_lost_texts']='Les textes de la carte.';
$ec_lang['lpn_wtg_export_lost_backdrop']='L\'image de fond.';
$ec_lang['lpn_wtg_export_t_layout']='Le modèle d\'exportation ne correspond pas à la structure des fichiers que cette exportation écrit.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='La vanne {id} n\'a aucune courbe de perte de charge dans ce projet.';
$ec_lang['lpn_wtg_export_t_vol_range']='La courbe de volume de la bâche {id} ne couvre pas la plage de profondeur d\'eau de la bâche.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Le réservoir {id} indique une courbe de modulation de la charge que ce projet ne définit pas.';
$ec_lang['lpn_wtg_export_t_vol_missing']='La bâche {id} indique une courbe de volume que ce projet ne définit pas.';
$ec_lang['lpn_wtg_export_t_asset_kind']='L\'élément {id} est d\'un type que cette exportation n\'écrit pas.';
$ec_lang['lpn_wtg_export_t_offline']='La première fois, l\'exportation a besoin d\'une connexion à ce site pour charger son modèle, le moteur de base de données et le moteur EPANET. Vérifiez la connexion et réessayez.';
$ec_lang['lpn_wtg_export_t_integrity']='Les fichiers ont échoué à un contrôle d\'intégrité après leur écriture ; ils n\'ont donc pas été proposés au téléchargement.';
$ec_lang['lpn_wtg_export_no_empty']='Ce projet n\'a aucun nœud ; il n\'y a donc rien à exporter.';
$ec_lang['lpn_wtg_export_no_units']='Ce réseau ne peut pas être écrit : son unité de débit est {unit}, et seul le gpm est écrit.';
$ec_lang['lpn_wtg_export_no_headloss']='Ce réseau ne peut pas être écrit : seule la formule de perte de charge de Hazen-Williams est écrite, et ce projet utilise {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Ce réseau ne peut pas être écrit : les pompes {ids} n\'ont pas de courbe de charge à trois points ou à un point. Une pompe à puissance constante, ou une courbe de charge avec un autre nombre de points, n\'est pas écrite.';
$ec_lang['lpn_wtg_export_refused']='Ce projet ne peut pas être écrit comme projet .wtg : {detail}';
$ec_lang['lpn_wtg_export_working']='Écriture du projet .wtg…';
$ec_lang['lpn_wtg_export_failed']='Le projet .wtg n\'a pas été écrit : {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} exporté, contenant {wtg} et {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Décompressez le fichier .zip dans un seul dossier, puis ouvrez le fichier .wtg.';
$ec_lang['lpn_wtg_export_left_out']='Non écrit : {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Ces ID de courbes de modulation sont définis à plusieurs endroits de ce fichier. EPANET ajoute les multiplicateurs suivants aux premiers, de sorte que chacune est une seule courbe de modulation, et cette page la lit de la même façon. Chaque entrée donne les lignes où commencent ses multiplicateurs.';
$ec_lang['lpn_inp_drop_dup_curve']='Ces ID de courbes sont définis à plusieurs endroits de ce fichier. EPANET ajoute les points suivants aux premiers, de sorte que chacune est une seule courbe, et cette page la lit de la même façon. Chaque entrée donne les lignes où commencent ses points.';
$ec_lang['lpn_inp_dup_pattern_entry']='Courbe de modulation {id} (lignes {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Courbe {id} (lignes {lines})';
$ec_lang['lpn_inp_dup_and']=' et ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Ces commentaires à la fin de lignes de contrôle n\'ont pas été importés, car ces contrôles n\'ont pas été importés. Tous les contrôles qui pouvaient l\'être l\'ont été.';
$ec_lang['lpn_inp_drop_quality_options']='Ce fichier indique des options de qualité de l\'eau EPANET : l\'option Quality, qui indique le type d\'analyse de la qualité de l\'eau, et deux réglages liés à un produit chimique, Diffusivity et Tolérance de qualité. Les trois sont conservés et utilisés. L\'âge de l\'eau, le traçage de la source et une analyse d\'un produit chimique sont chacun calculés ici, et les deux réglages liés au produit chimique servent lorsqu\'une analyse chimique est calculée. Tous sont réécrits si vous enregistrez un fichier EPANET.';
$ec_lang['lpn_inpalt_lead']='Ce fichier modifie des valeurs dans les catégories ci-dessous. Pour chaque catégorie, choisissez l\'alternative qui reçoit ses valeurs.';
$ec_lang['lpn_inpalt_base_note']='Chaque scénario hérite de l\'alternative Base ; la choisir modifie donc les valeurs de tous les scénarios.';
$ec_lang['lpn_inpalt_heading']='Alternative pour {category}';
$ec_lang['lpn_inpalt_own']='L\'alternative propre à {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, aussi utilisée par {scenarios}';
$ec_lang['lpn_inpalt_more']='et d\'autres ({n})';
$ec_lang['lpn_inpalt_new']='Une nouvelle alternative, enfant de {parent}';
$ec_lang['lpn_inpalt_name']='Nom de la nouvelle alternative';
$ec_lang['lpn_inpalt_base']='L\'alternative Base';
$ec_lang['lpn_inpalt_receipt']='Alternatives qui ont reçu les valeurs : {list}';
$ec_lang['lpn_inpalt_cancelled']='Rien n\'a été modifié.';
$ec_lang['lpn_settings_row_contour_show']='Afficher le tracé des courbes de niveau';
$ec_lang['lpn_settings_viscosity']='Viscosité';
$ec_lang['lpn_settings_viscosity_tip']='EPANET lit une valeur supérieure à 0,001 comme un rapport à la viscosité de l\'eau à 20 degrés Celsius, et une valeur inférieure ou égale à 0,001 comme la viscosité cinématique elle-même, en ft²/s pour les unités de débit US et en m²/s pour les unités de débit SI. Elle ne modifie le résultat qu\'avec la méthode de Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='Définit les couleurs des nœuds d\'après cette propriété. Le tracé des courbes de niveau utilise la même propriété.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Définit les couleurs des nœuds, du tracé des courbes de niveau et de sa légende.';
$ec_lang['lpn_time_epanet_fallback']='Le solveur EPANET n\'a pas pu être chargé ; le solveur intégré a donc calculé ce réseau.';
$ec_lang['lpn_time_epanet_fallback_why']='Le solveur intégré a calculé ce réseau, car le solveur EPANET n\'a pas pu être utilisé. {reason}';
$ec_lang['lpn_settings_solver']='Solveur';
$ec_lang['lpn_quality_diffusivity']='Diffusivité';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET lit une valeur supérieure à 0,0001 comme un rapport à la diffusivité du chlore dans l\'eau, et une valeur inférieure ou égale à 0,0001 comme la diffusivité elle-même, en ft²/s pour les unités de débit US et en m²/s pour les unités de débit SI. Laissé vide, le champ utilise la valeur par défaut d\'EPANET, 1,0.';
$ec_lang['lpn_library_import_comments']='Lignes de commentaire copiées avec les éléments importés : {n}';
$ec_lang['lpn_library_import_comments_left']='Lignes de commentaire laissées de côté, parce que l\'élément qui les suit a été ignoré ou que rien ne les suit : {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Des textes ({n}) de ce projet contiennent un point-virgule, et EPANET coupe un texte à son premier point-virgule. Chacun est écrit en entier dans le fichier, et EPANET ne lira que la partie avant le point-virgule.';
$ec_lang['lpn_library_comment_add']='Ajouter un commentaire';
$ec_lang['lpn_library_comment']='Commentaire';
$ec_lang['lpn_library_move_top']='Déplacer en haut';
$ec_lang['lpn_library_move_bottom']='Déplacer en bas';
$ec_lang['lpn_library_move_group']='Déplacer l\'élément sélectionné';
$ec_lang['lpn_library_move_tip']='Déplace l\'élément sélectionné. Cliquez sur un élément pour le sélectionner. L\'ordre est enregistré avec le projet.';
$ec_lang['lpn_library_move_tip_controls']='Lorsque deux contrôles modifient la même liaison en même temps, c\'est le contrôle le plus proche du bas de la liste qui est appliqué.';
$ec_lang['lpn_library_move_tip_rules']='Lorsque deux règles demandent des actions contradictoires sur la même liaison, la règle dont le numéro PRIORITY est le plus grand est appliquée ; à PRIORITY égal, c\'est la règle la plus proche du haut de la liste qui l\'est.';
$ec_lang['lpn_library_move_tip_none']='L\'ordre ne change pas un calcul.';
$ec_lang['lpn_guide_lib_order_none']='L\'ordre des listes de courbes de modulation, de courbes, de types de conduite et de raccords ne change jamais un calcul.';
$ec_lang['lpn_engine_native_used']='Calculé avec le solveur intégré.';
$ec_lang['lpn_engine_epanet_used']='Calculé avec le solveur EPANET.';
$ec_lang['lpn_diag_rules_refused']='EPANET n\'accepte pas ces règles. Une clause de chacune n\'est pas valide pour l\'élément auquel elle se rapporte, ou donne une valeur illisible. Corrigez-les ou supprimez-les :';
$ec_lang['lpn_diag_control_refused']='EPANET n\'accepte pas les contrôles de ces liaisons, car un contrôle ne peut pas agir sur un clapet antiretour, un réglage numérique ne peut pas commander une vanne à usage général, et le réglage d\'une conduite ou d\'une pompe ne peut pas être négatif. Corrigez ou supprimez les contrôles de :';
$ec_lang['lpn_diag_rule_step_refused']='Les règles exigent un pas de temps hydraulique d\'au moins 10 secondes. EPANET évalue les règles au dixième du pas de temps hydraulique, en secondes entières, et un résultat de 0 ne peut pas être calculé. Augmentez le pas de temps hydraulique ou supprimez les règles.';
$ec_lang['lpn_diag_speed_pattern_refused']='Ces pompes utilisent une courbe de modulation de la vitesse qui n\'existe pas ou qui contient une valeur négative. Une courbe de modulation de la vitesse doit exister et contenir des valeurs supérieures ou égales à 0 :';
$ec_lang['lpn_diag_tank_curve_refused']='Les courbes de volume de ces bâches ne peuvent pas être utilisées. Une courbe doit avoir au moins deux points, chaque niveau supérieur au précédent, et une plage qui va du niveau minimal au niveau maximal de la bâche :';
$ec_lang['lpn_diag_tank_levels_refused']='Le niveau initial de ces bâches n\'est pas compris entre le niveau minimal et le niveau maximal :';
$ec_lang['lpn_diag_quality_refused']='EPANET n\'accepte pas cette donnée de qualité de l\'eau : un type de source, une courbe de modulation de source ou un modèle de mélange qui n\'existe pas, un pas de temps de qualité de 0 seconde (un pas de temps hydraulique inférieur à 10 secondes sans pas de temps de qualité indiqué), ou un fichier EPANET-MSX illisible. Corrigez ceci :';
$ec_lang['lpn_diag_energy_refused']='EPANET n\'accepte pas cette donnée d\'énergie : un prix ou un coût de la demande de pointe négatif, un rendement inférieur ou égal à 0, une courbe de modulation du prix qui n\'existe pas, ou une courbe de rendement dont les débits ne croissent pas. Corrigez ceci :';
$ec_lang['lpn_diag_builtin_stopped']='Le solveur intégré s\'est arrêté ; le calcul n\'a donc aucun résultat. Pour calculer ce réseau avec le solveur EPANET, modifiez le réglage sous Paramètres, Calcul, Solveur.';
$ec_lang['lpn_diag_builtin_stopped_at']='Le solveur intégré s\'est arrêté à {time} ; le calcul n\'a donc aucun résultat. Pour calculer ce réseau avec le solveur EPANET, modifiez le réglage sous Paramètres, Calcul, Solveur.';
$ec_lang['lpn_diag_builtin_error']='Une erreur s\'est produite dans le solveur intégré : {message}';
$ec_lang['lpn_velocity_warn']='⚠ La vitesse dans la conduite {id} est de {velocity} à {time}, au-dessus de la limite.';
$ec_lang['lpn_velocity_warn_steady']='⚠ La vitesse dans la conduite {id} est de {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Autres conduites au-dessus de {limit} : {n}.';
$ec_lang['lpn_settings_velocity_limit']='Limite d\'alerte de vitesse';
$ec_lang['lpn_settings_velocity_limit_tip']='La vitesse au-dessus de laquelle un calcul signale la conduite où la vitesse est la plus élevée et le nombre d\'autres conduites qui la dépassent aussi. Laissé vide, le champ utilise la valeur par défaut. Zéro désactive l\'alerte.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET n\'accepte pas ces limites de la demande pilotée par la pression : la pression requise doit dépasser la pression minimale d\'au moins {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='Mgal';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['bpn_p_static']='Press. statique';
$ec_lang['bpn_p_static_tip']='Pression statique (conduites fermées) : la pression lorsque tous les soutirages sont fermés, la ligne piézométrique étant alors horizontale au niveau de la surface libre de la source. Mesurée à l\'extrémité aval de ce tronçon de conduite, dans l\'unité choisie pour Press. av., et comparée à la pression maximale admissible de la conduite.';
$ec_lang['bpn_pressure_static_high']='La pression statique dépasse la pression maximale admissible de la conduite. La pression dans une conduite est la plus élevée lorsque tous les soutirages sont fermés.';
$ec_lang['bpn_pressure_static_high_short']='Élevée, statique';
$ec_lang['lpn_tool_add_virtual']='Conduite virtuelle';
$ec_lang['lpn_tool_add_virtual_tip']='Relie deux nœuds par une conduite virtuelle, qui n\'a ni longueur, ni volume, ni vitesse, ni perte de charge. Sélectionnez un nœud de départ puis un nœud d\'arrivée.';
$ec_lang['lpn_tool_add_pumpplus']='Pompe+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Ajoute en un seul point une pompe, son nœud amont et son nœud aval. Indiquez un emplacement sur la carte, ou indiquez une conduite pour la scinder et placer la pompe à la coupure.';
$ec_lang['lpn_mode_add_pumpplus']='Mode : Ajouter une pompe+. Indiquez un emplacement sur la carte pour ajouter une pompe avec ses nœuds amont et aval, ou indiquez une conduite pour la scinder et placer la pompe à la coupure. Appuyez sur Échap ou passez en mode Sélectionner pour arrêter.';
$ec_lang['lpn_tool_add_valveplus']='Vanne+';
$ec_lang['lpn_tool_add_valveplus_tip']='Ajoute en un seul point une vanne, son nœud amont et son nœud aval. Indiquez un emplacement sur la carte, ou indiquez une conduite pour la scinder et placer la vanne à la coupure.';
$ec_lang['lpn_mode_add_valveplus']='Mode : Ajouter une vanne+. Indiquez un emplacement sur la carte pour ajouter une vanne avec ses nœuds amont et aval, ou indiquez une conduite pour la scinder et placer la vanne à la coupure. Appuyez sur Échap ou passez en mode Sélectionner pour arrêter.';
$ec_lang['lpn_tool_add_well']='Puits';
$ec_lang['lpn_tool_add_well_tip']='Ajoute un puits : son réservoir d\'eau souterraine, sa vanne de rabattement, son nœud de pompe, sa pompe et son nœud de refoulement, en un seul point. Indiquez un emplacement sur la carte, ou indiquez une conduite pour la scinder et placer le puits à la coupure. La Description et la Balise d\'un Puits sont celles de son nœud de refoulement, la jonction qui partage l\'ID du Puits.';
$ec_lang['lpn_mode_add_well']='Mode : Ajouter un puits. Indiquez un emplacement sur la carte pour ajouter un puits avec son réservoir d\'eau souterraine, sa vanne de rabattement, son nœud de pompe, sa pompe et son nœud de refoulement, ou indiquez une conduite pour la scinder et placer le puits à la coupure. Appuyez sur Échap ou passez en mode Sélectionner pour arrêter.';
$ec_lang['lpn_tool_add_welltank']='Puits avec bâche';
$ec_lang['lpn_tool_add_welltank_tip']='Ajoute un puits avec une bâche : un puits, un té et une bâche, chacun à un emplacement que vous indiquez, reliés par des conduites. La pompe du puits peut être commandée par le niveau de la bâche. Indiquez d\'abord le puits, sur la carte ou sur une conduite à scinder, puis le té, puis la bâche. La Description et la Balise d\'un Puits sont celles de son nœud de refoulement, la jonction qui partage l\'ID du Puits.';
$ec_lang['lpn_mode_add_welltank']='Mode : Ajouter un puits avec bâche. Indiquez un emplacement sur la carte pour le puits, ou indiquez une conduite pour la scinder et placer le puits à la coupure. Indiquez ensuite le té et la bâche. Appuyez sur Échap ou passez en mode Sélectionner pour arrêter.';
$ec_lang['lpn_tool_add_welltankp']='Puits avec réservoir sous pression';
$ec_lang['lpn_tool_add_welltankp_tip']='Ajoute un puits avec un réservoir sous pression : un puits, un té et un réservoir à vessie, chacun à un emplacement que vous indiquez, reliés par des conduites. Le réservoir repose sur le sol à la cote du puits. Indiquez les pressions de démarrage et d\'arrêt de la pompe, la pression à vide et le volume du réservoir. Le puits établit la courbe de volume du réservoir d\'après la loi de Boyle, et la commande de la pompe d\'après les pressions.';
$ec_lang['lpn_mode_add_welltankp']='Mode : Ajouter un puits avec réservoir sous pression. Indiquez un emplacement sur la carte pour le puits, ou indiquez une conduite pour la scinder et placer le puits à la coupure. Indiquez ensuite le té et le réservoir. Appuyez sur Échap ou passez en mode Sélectionner pour arrêter.';
$ec_lang['lpn_welltankp_tank_prompt']='Indiquez maintenant le réservoir sous pression : un emplacement sur la carte. Appuyez sur Échap pour s\'arrêter avec le puits et son té.';
$ec_lang['lpn_welltankp_tank_refused']='Un réservoir sous pression est créé neuf. Indiquez un emplacement sur la carte, et non une bâche existante.';
$ec_lang['lpn_welltank_tee_prompt']='Indiquez maintenant le té : une jonction, un point sur une conduite, ou l\'emplacement même du puits. Appuyez sur Échap pour s\'arrêter avec le puits seul.';
$ec_lang['lpn_welltank_tank_prompt']='Indiquez maintenant la bâche : une bâche ou un emplacement sur la carte. Appuyez sur Échap pour s\'arrêter avec le puits et son té.';
$ec_lang['lpn_welltank_tee_refused']='Le té doit être une jonction qui ne fait pas partie d\'un autre assemblage. Indiquez de nouveau le té.';
$ec_lang['lpn_welltank_tank_refused']='La bâche doit être une bâche qui ne fait pas partie d\'un autre assemblage. Indiquez de nouveau la bâche.';
$ec_lang['lpn_field_well_static']='Cote du niveau statique de l\'eau';
$ec_lang['lpn_field_well_static_tip']='Cote du niveau statique de l\'eau, la surface de la nappe lorsque la pompe est arrêtée. Le réservoir d\'eau souterraine et le nœud de pompe sont à cette cote.';
$ec_lang['lpn_well_identity_tip']='La Description et la Balise d\'un Puits sont celles de son nœud de refoulement, la jonction qui partage l\'ID du Puits.';
$ec_lang['lpn_well_drawdown_valve']='Vanne de rabattement';
$ec_lang['lpn_well_drawdown_curve']='Courbe de rabattement';
$ec_lang['lpn_well_drawdown_curve_tip']='La courbe de la boîte Bibliothèques qui donne le rabattement sous la cote du niveau statique de l\'eau pour chaque débit de pompage. C\'est une courbe de perte de charge et elle comprend le point 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='La courbe de la boîte Bibliothèques qui donne la charge ajoutée par la pompe pour chaque débit, à partir du niveau de pompage (la cote du niveau statique de l\'eau moins le rabattement). Plusieurs pompes peuvent utiliser la même courbe, et la modifier à cet endroit les modifie toutes.';
$ec_lang['lpn_assembly_explode_well_tip']='Sépare cet assemblage en son réservoir, sa vanne de rabattement, son nœud vanne/pompe, sa pompe et son nœud de refoulement, qui restent dans le réseau comme éléments ordinaires.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Sépare cet assemblage en son réservoir, sa vanne de rabattement, son nœud vanne/pompe, sa pompe, son nœud de té/raccordement, sa conduite virtuelle et sa bâche, qui restent dans le réseau comme éléments ordinaires.';
$ec_lang['lpn_tool_cycle_to']='Appuyez de nouveau pour passer à {forms}.';
$ec_lang['lpn_assembly_up_head']='Charge amont';
$ec_lang['lpn_assembly_down_head']='Charge aval';
$ec_lang['lpn_assembly_explode']='Décomposer';
$ec_lang['lpn_assembly_explode_tip']='Sépare cet assemblage en ses deux nœuds et sa pompe, qui restent dans le réseau comme éléments ordinaires.';
$ec_lang['lpn_assembly_explode_valve_tip']='Sépare cet assemblage en ses deux nœuds et sa vanne, qui restent dans le réseau comme éléments ordinaires.';
$ec_lang['lpn_mode_add_virtual']='Mode : Ajouter une conduite virtuelle. Sélectionnez un nœud de départ puis un nœud d\'arrivée pour les relier par une conduite sans longueur, volume, vitesse ni perte de charge. Indiquez des points dans l\'espace libre entre les deux pour courber la ligne, ou appuyez sur Échap pour recommencer. Passez en mode Sélectionner pour modifier ou déplacer des éléments, des étiquettes et des Textes.';
$ec_lang['lpn_field_virtual_tip']='Une conduite virtuelle a une longueur, un volume, un temps de parcours, une vitesse et une perte de charge nuls. Le diamètre, la rugosité, la perte de charge singulière et la longueur ci-dessous ne sont pas utilisés. Décochée, elle redevient une conduite ordinaire.';
$ec_lang['lpn_field_virtual_length0']='Conduite virtuelle (longueur = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Lignes mises à jour ({updated}). Lignes ajoutées au réseau ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Lignes mises à jour ({updated}). Lignes ajoutées au réseau ({created}). Cellules non modifiées ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Lignes dans ce collage ({n}). Lignes dont l\'ID figure déjà dans le tableau ({old}) : Coller remplacera les valeurs de ces lignes. Lignes ayant un nouvel ID ({new}) : Coller les ajoutera au bas du tableau. Cliquez sur Coller pour faire les deux. Cliquez sur Annuler pour ne rien modifier.';
$ec_lang['lpn_pane_paste_cols_past']='Colonnes au-delà de la fin du tableau ({n}) : non collées.';
$ec_lang['lpn_pane_paste_rows_past']='Lignes au-delà de la fin du tableau ({n}) : non collées.';
$ec_lang['lpn_field_dem_follow']='Suivre le MNT';
$ec_lang['lpn_field_dem_follow_tip']='Lorsque la case est cochée, la cote du terrain est mise à jour d\'après le MNT Mapbox quand le nœud est placé ou déplacé et à chaque ouverture du projet. Saisir une cote décoche Suivre le MNT.';
$ec_lang['lpn_field_tank_initvol']='Volume initial';
$ec_lang['lpn_popup_pressure_tank']='Réservoir sous pression {id}';
$ec_lang['lpn_guide_prop_virtual_term']='Conduites virtuelles';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Une conduite virtuelle a une longueur, un volume, un temps de parcours, une vitesse et une perte de charge nuls. Une conduite est virtuelle lorsque sa case <strong>Conduite virtuelle</strong> est cochée ou que sa <strong>Longueur</strong> est 0. Les <strong>Propriétés</strong> affichent alors <strong>Conduite virtuelle (longueur = 0)</strong>. Le solveur intégré la traite comme une connexion directe et indique sa vitesse comme 0. EPANET refuse une conduite de longueur 0 ; EPANET et un fichier .inp exporté reçoivent donc une conduite de remplacement de 0,01 m de long, deux fois plus large que la plus grande conduite ordinaire du projet (1000 mm s\'il n\'y en a aucune), avec une note ;VIRTUAL: qui la rouvre ici comme conduite virtuelle. EPANET seul lit cette conduite de remplacement comme une conduite courte et large.</p>';
$ec_lang['lpn_units_convert_q']='Convertir les valeurs saisies de {old} en {new} ?';
$ec_lang['lpn_units_keep']='Conserver';
$ec_lang['lpn_units_convert_note']='Convertir réécrit chaque nombre dans la nouvelle unité, arrondi au nombre de Décimales indiqué ; vide signifie aucun arrondi. Conserver laisse chaque nombre tel que saisi et le lit dans la nouvelle unité. Annuler rétablit une conversion.';
$ec_lang['lpn_units_convert_drawn']='Les longueurs de conduite, les diamètres de bâche et le coefficient de paroi restent tels que saisis, car le dessin est dans l\'unité de Longueur. Le bouton Conserver réinterprète ces nombres dans la nouvelle unité. Pour les convertir avec le dessin, choisissez Fichier, Convertir sous….';
$ec_lang['lpn_units_length_stayed']='L\'unité de Longueur est restée {unit}.';
$ec_lang['lpn_field_pump_power']='Puissance de la pompe';
$ec_lang['lpn_units_scn_settings']='Paramètres personnalisés dans les scénarios';
$ec_lang['lpn_units_zero_warn']='⚠ Des valeurs ({n}) seraient converties en 0.';
$ec_lang['lpn_morph_exploded']='Changer le type a séparé {ids} en éléments ordinaires, comme Décomposer. Annuler le rétablit.';
$ec_lang['lpn_assembly_exploded']='{id} a été séparé en éléments ordinaires. Annuler le rétablit.';
$ec_lang['lpn_assembly_deleted']='{id} supprimé avec {parts}. Annuler le rétablit.';
$ec_lang['lpn_edit_reverse']='Inverser le sens';
$ec_lang['lpn_reverse_off_tip']='Sélectionnez d\'abord une conduite, une pompe ou une vanne.';
$ec_lang['lpn_reverse_none']='Sélectionnez d\'abord au moins une conduite, une pompe ou une vanne.';
$ec_lang['lpn_reverse_done']='Liaisons inversées : {n}.';
$ec_lang['lpn_reverse_cv']='Clapets anti-retour laissant maintenant passer l\'écoulement dans l\'autre sens : {n}.';
$ec_lang['lpn_reverse_skipped']='Non inversées : {n} (éléments d\'une Pompe+, d\'une Vanne+ ou d\'un Puits).';
$ec_lang['lpn_pick_chooser_label']='Sélectionnez ici l\'un des éléments';
$ec_lang['lpn_paste_skip_pattern']='Non collé : {n} (la courbe de modulation ne figure pas dans ce projet).';
$ec_lang['lpn_pgraph_which']='Tracer quel sous-élément ?';
$ec_lang['lpn_wtg_export_lost_scenario']='Le scénario {ids} n\'est pas écrit : {value}';
$ec_lang['lpn_wtg_export_scn_root']='il constitue une Base distincte, et seuls les enfants de Base sont écrits.';
$ec_lang['lpn_wtg_export_scn_nested']='seuls les enfants de Base sont écrits.';
$ec_lang['lpn_wtg_export_scn_switching']='ses pompes et ses contrôles commutent à des moments différents de ceux de Base, et le fichier ne donne que le programme de commutation de Base.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Éléments ajoutés ou retirés';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Le nombre de demandes, ou une courbe de modulation de demande';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Cote d\'une pompe ou d\'une vanne';
$ec_lang['lpn_wtg_export_scn_what_file']='Paramètres du projet';
$ec_lang['lpn_wtg_export_scn_what_other']='Autres propriétés';
$ec_lang['lpn_wtg_export_scn_unreadable']='son réseau n\'a pas pu être lu.';
$ec_lang['lpn_wtg_export_scn_name']='son nom est déjà utilisé par un scénario ou une alternative du fichier.';
$ec_lang['lpn_wtg_export_scn_layout']='le fichier modèle n\'a pas de lignes à copier pour lui, il n\'y a donc nulle part où l\'écrire.';
$ec_lang['lpn_wtg_export_scn_unsupported']='il diffère de Base par des propriétés que cette exportation n\'écrit pas : {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Un scénario n\'est écrit que s\'il diffère de Base par le diamètre des conduites, la rugosité des conduites, la cote des jonctions ou la demande des jonctions.';
$ec_lang['lpn_wtg_export_scn_autolength']='il modifie la cote des jonctions, et les longueurs des conduites qui suivent le dessin ({value}) changent avec elle. Saisissez ces longueurs pour écrire ce scénario.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Longueur des conduites qui suivent le dessin';
$ec_lang['lpn_wtg_export_holds_children']='Il contient le scénario Base et, comme enfants de Base, des scénarios ({n}) : {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Le fichier regroupe ces pompes avec des nœuds inexistants ; le groupe n\'a donc pas été rétabli. Les autres nœuds et pompes ont été importés comme éléments ordinaires.';
$ec_lang['lpn_inp_drop_assembly_id']='Ces groupes ont le même ID qu\'un autre groupe ; ils n\'ont donc pas été rétablis. Leurs nœuds et liaisons ont été importés comme éléments ordinaires.';
$ec_lang['lpn_inp_drop_assembly_kind']='Ces groupes renvoient à un élément qui n\'est pas du type dont le groupe a besoin, par exemple une pompe qui n\'est pas une pompe ou une bâche qui n\'est pas une bâche ; ils n\'ont donc pas été rétablis. Leurs nœuds et liaisons sont conservés comme éléments ordinaires.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Ces lignes ;ASSEMBLY ne sont pas sous une forme que cette page écrit ; aucun groupe n\'en a donc été rétabli.';
$ec_lang['lpn_inp_drop_well_tank']='Ce sont des puits à un seul point avec une bâche, une forme que cette page ne dessine plus. Leur réservoir, leur vanne de rabattement, leur pompe, leur té, leur conduite virtuelle et leur bâche sont conservés comme éléments ordinaires, et les contrôles de leur pompe comme contrôles ordinaires.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='L\'option Pattern de ce fichier renvoie à une courbe de modulation que le fichier ne définit pas. EPANET n\'applique aucune courbe de modulation à une demande qui n\'en indique pas ; ces demandes sont donc constantes, et cette page fait de même.';
$ec_lang['lpn_settings_elev_source_follow']='MNT Mapbox, avec Suivre le MNT';
$ec_lang['lpn_follow_kept']='Le MNT Mapbox n\'a pas été lu pour ces nœuds, qui conservent leur cote : {ids}.';
$ec_lang['lpn_follow_unavailable']='Suivre le MNT exige un projet géographique et le MNT Mapbox, qui n\'est pas disponible ici.';
$ec_lang['lpn_follow_opened']='Cotes mises à jour d\'après le MNT Mapbox par Suivre le MNT : {n}.';
$ec_lang['lpn_pane_paste_units_asis']='En-têtes avec des unités différentes : {cols}. Les nombres ont été pris tels que saisis, dans les unités de ce projet.';
$ec_lang['lpn_pane_paste_refs_unknown']='Courbes de modulation absentes de ce projet : {ids}. Ces cellules n\'ont pas été modifiées.';
$ec_lang['lpn_settings_control_set']='Jeu de contrôles';
$ec_lang['lpn_settings_control_set_tip']='Les contrôles et règles que ce scénario exécute. Les jeux de contrôles se créent dans Bibliothèques, sous Contrôles.';
$ec_lang['lpn_ctlset_new']='Nouveau jeu';
$ec_lang['lpn_ctlset_new_tip']='Crée un jeu de contrôles vide.';
$ec_lang['lpn_ctlset_new_prompt']='Nom du nouveau jeu de contrôles.';
$ec_lang['lpn_ctlset_copy']='Copier le jeu';
$ec_lang['lpn_ctlset_copy_tip']='Crée une copie du jeu de contrôles affiché, pour le faire varier.';
$ec_lang['lpn_ctlset_copy_prompt']='Nom de la copie du jeu de contrôles {name}.';
$ec_lang['lpn_ctlset_rename']='Renommer le jeu';
$ec_lang['lpn_ctlset_rename_tip']='Change le nom du jeu de contrôles affiché. Les scénarios qui l\'utilisent suivent le nouveau nom.';
$ec_lang['lpn_ctlset_rename_prompt']='Nouveau nom du jeu de contrôles {name}.';
$ec_lang['lpn_ctlset_delete']='Supprimer le jeu';
$ec_lang['lpn_ctlset_delete_tip']='Supprime le jeu de contrôles affiché, avec ses contrôles et ses règles.';
$ec_lang['lpn_ctlset_delete_first_tip']='Le premier jeu de contrôles ne peut pas être supprimé. Son nom peut être modifié.';
$ec_lang['lpn_ctlset_delete_confirm']='Supprimer le jeu de contrôles {name} et les lignes de contrôles et de règles qu\'il contient ({n}) ?';
$ec_lang['lpn_ctlset_delete_users']='Ces scénarios l\'indiquent et utiliseront à la place le jeu dont ils héritent : {list}.';
$ec_lang['lpn_ctlset_name_empty']='Un jeu de contrôles a besoin d\'un nom.';
$ec_lang['lpn_ctlset_name_taken']='Un jeu de contrôles nommé {name} existe déjà.';
$ec_lang['lpn_ctlset_import']='Autres jeux de contrôles';
$ec_lang['lpn_ctlset_import_renamed']='Renommés, car ce projet a déjà un jeu de même nom : {names}.';
$ec_lang['lpn_ctlset_runs_note']='Le scénario ouvert utilise {name}, et non le jeu affiché.';
$ec_lang['lpn_ctlset_load_renamed']='Ces jeux de contrôles avaient le même nom qu\'un autre jeu ; ils ont donc été renommés : {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Aucun jeu de contrôles ne s\'appelle {name}. Le jeu exécuté est {used}.';
$ec_lang['lpn_ctlset_import_made']='Le premier jeu de contrôles du fichier s\'appelle {name}. Ce projet n\'a aucun jeu de ce nom ; il a donc été importé comme nouveau jeu.';
$ec_lang['lpn_field_pump_power_kw']='Puissance (kW)';
$ec_lang['lpn_field_pump_power_hp']='Puissance (hp)';
$ec_lang['lpn_field_pump_power_tip']='La puissance constante que la pompe fournit à l\'eau à tout débit (paramètre POWER d\'EPANET pour une pompe). Chevaux-vapeur avec les unités de débit US, kilowatts sinon. Une pompe indique une puissance ou une courbe de charge ; en saisir une efface l\'autre.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Ces pompes indiquent une puissance qui n\'est pas un nombre supérieur à zéro. EPANET refuse un tel fichier. Le texte a été conservé tel qu\'il était écrit, et les pompes sont refusées lors de la résolution du réseau tant qu\'une puissance ou une courbe de charge n\'est pas indiquée.';
$ec_lang['lpn_diag_pump_power_invalid']='La puissance de ces pompes n\'est pas un nombre supérieur à zéro. Indiquez une puissance supérieure à zéro ou choisissez une courbe de charge :';
$ec_lang['lpn_inp_drop_pump_power_curve']='Ces pompes indiquent à la fois une puissance et une courbe de charge. Comme dans EPANET, la dernière indiquée a été conservée et l\'autre a été omise.';
$ec_lang['lpn_crit_nosupply']='Laissé sans alimentation';
$ec_lang['lpn_diag_well_no_curve']='Ces puits ont besoin d\'une courbe de rabattement et d\'une courbe de charge de pompe. Choisissez les deux dans la boîte Propriétés de chaque puits :';
$ec_lang['lpn_diag_well_levels']='Ces puits ont besoin d\'un niveau de marche de la pompe inférieur à son niveau d\'arrêt, tous deux compris entre la profondeur minimale et la profondeur maximale de la bâche. Corrigez-les dans la boîte Propriétés de chaque puits :';
$ec_lang['lpn_field_well_pump_on']='Marche sous';
$ec_lang['lpn_field_well_pump_on_tip']='Profondeur de la bâche en dessous de laquelle la pompe démarre. Laissez les deux champs vides pour aucune commande automatique. Le puits écrit cette valeur et le niveau d\'arrêt de la pompe sous forme de deux contrôles sur la pompe, affichés dans la boîte Bibliothèques sous Contrôles.';
$ec_lang['lpn_field_well_pump_off']='Arrêt au-dessus de';
$ec_lang['lpn_field_well_pump_off_tip']='Profondeur de la bâche au-dessus de laquelle la pompe s\'arrête. Elle doit être supérieure au niveau de marche de la pompe, et les deux doivent se situer entre la profondeur minimale et la profondeur maximale de la bâche.';
$ec_lang['lpn_field_well_pt_on_tip']='Pression relative en dessous de laquelle la pompe démarre. Elle est enregistrée sous forme de charge de pression (le niveau de la bâche) dans un contrôle de pompe de la boîte Bibliothèques, sous Contrôles.';
$ec_lang['lpn_field_well_pt_off_tip']='Pression relative au-dessus de laquelle la pompe s\'arrête. Elle doit être supérieure à la pression de démarrage de la pompe.';
$ec_lang['lpn_field_well_pt_empty']='Pression à vide';
$ec_lang['lpn_field_well_pt_empty_tip']='Pression relative de la réserve d\'air lorsque le réservoir ne contient pas d\'eau, la pression de précharge. Laissez vide pour 2 psi sous la pression de démarrage de la pompe.';
$ec_lang['lpn_field_well_pt_volume']='Volume total du réservoir';
$ec_lang['lpn_field_well_pt_volume_tip']='Volume total du réservoir, eau et air ensemble. La taille initiale du réservoir est de 20 gallons (2,7 ft³) ou 76 litres (0,076 m³), une taille courante pour une seule habitation. Le puits écrit la courbe de volume du réservoir d\'après ce volume, les pressions et la loi de Boyle, la pression atmosphérique étant prise égale à 14,7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='Charge de pression de démarrage de la pompe';
$ec_lang['lpn_field_well_pt_off_head']='Charge de pression d\'arrêt de la pompe';
$ec_lang['lpn_field_well_pt_head_tip']='La pression de démarrage ou d\'arrêt de la pompe exprimée en hauteur d\'eau. C\'est le niveau de la bâche, qui déclenche les contrôles de la pompe.';
$ec_lang['lpn_tank_associated']='Associée au Puits {id}. Modifiez-y le volume et les propriétés de commande.';
$ec_lang['lpn_diag_demand_pattern_refused']='Ces jonctions renvoient à une courbe de modulation de demande qui n\'existe pas. Choisissez une courbe de modulation présente dans la Bibliothèque, ou effacez la courbe de modulation, dans la boîte Propriétés de chacune :';
$ec_lang['lpn_guide_lib_cset_term']='Jeux de contrôles';
$ec_lang['lpn_guide_lib_cset_def']='<p>Les contrôles et les règles d\'un projet sont conservés dans des jeux de contrôles. Chaque projet commence avec un jeu, le premier jeu. En haut de <strong>Contrôles</strong> et de <strong>Règles</strong>, la ligne <strong>Jeu de contrôles</strong> choisit le jeu affiché et modifié. Cliquez sur <strong>Nouveau jeu</strong> pour un jeu vide, ou sur <strong>Copier le jeu</strong> pour une copie du jeu affiché, ce qui permet de créer un autre régime d\'exploitation. <strong>Renommer le jeu</strong> et <strong>Supprimer le jeu</strong> agissent sur le jeu affiché. Le premier jeu peut être renommé mais non supprimé.</p><p>Un contrôle de marche et d\'arrêt de pompe qu\'un <strong>Puits</strong> écrit appartient au réseau ; il s\'applique donc dans tous les jeux et figure, en lecture seule, dans chacun. Le jeu qu\'un calcul utilise est le paramètre <strong>Jeu de contrôles</strong> dans <strong>Paramètres</strong>, <strong>Hydraulique</strong>. Un scénario peut indiquer le sien, comme tout paramètre, et le <strong>Gestionnaire des valeurs personnalisées</strong> le liste. Un scénario qui n\'en indique aucun utilise le jeu du scénario dont il hérite, et Base utilise le premier jeu sauf s\'il en indique un autre. Supprimer un jeu l\'efface de chaque scénario qui l\'indiquait. Un fichier .inp contient un seul jeu de contrôles ; l\'exportation écrit donc le jeu qu\'utilise le scénario ouvert, et l\'importation d\'un fichier .inp place ses contrôles dans le premier jeu.</p>';
