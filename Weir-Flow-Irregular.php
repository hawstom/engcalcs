<?php 
require_once ('lib/base.inc.php');
$html_title = $ec_lang['wi_main_title'];
$html_desc = $ec_lang['wi_main_desc'];
echoHeader("EngCalcs", $html_title, "");

?>
<h2><?php echo $ec_lang['wi_main_desc'] ?></h2>
<?php
echoCalculatorForm(
    //Inputs
    Array(
        Array('name' => 'hw', 'type' => 'number', 'default' => '1', 'units' => NULL, 'label' => $ec_lang['or_hwe']),
        Array('name' => 'cw', 'type' => 'number', 'default' => Array('us' => '3', 'si' => '1.66'), 'units' => NULL, 'label' => '<a target="_blank" rel="noopener" href="'.ecRefUrl('weir_coefficient').'">'.$ec_lang['ws_weirCoefficient'].'</a>'),
    ),
    //Results
    NULL,
    $flagFormAppend = true,
    $flagHideUnits = true   
);
function echoCalculatorFormAppend() {
        global $ec_units, $ec_lang;
        $indent_string = "\t\t\t\t\t";
?>
    <table id="CalcsTable" style='float: left;'>
        <thead>
            <tr>
                <th colspan="5"><?=$ec_lang['wi_weirPoints']?>
                    <a href="javascript:EngCalcs.addSingleCalcRow()">+</a>/<a href="javascript:EngCalcs.deleteSingleCalcRow()">-</a> <?=$ec_lang['points_data_note']?>
               </th>
            </tr>
            <tr>
                <th><?=$ec_lang['mi_station']?></th>
                <th><?=$ec_lang['mi_elevation']?></th>
                <th width="100pt"><?=$ec_lang['wi_pondingHeight']?></th>
                <th width="100pt"><?=$ec_lang['wi_incrementalFlow']?></th>
                <th width="100pt"><?=$ec_lang['wi_cumulativeFlow']?></th>
            </tr>
        </thead>
        <tbody id="CalcsBody">
        </tbody>
    </table>
	<div class='d-print-none' style='float:left;'>
		<p>
			<?=$ec_lang['points_data_points_heading']?>
			<br />
			<button type="button" id="points_data_copy"><?=$ec_lang['points_data_copy']?></button>
			<button type="button" id="points_data_paste"><?=$ec_lang['points_data_paste']?></button>
		</p>
		<textarea id='points_data' cols='20' data-msg-line="<?=htmlspecialchars($ec_lang['points_data_msg_line'])?>" data-msg-none="<?=htmlspecialchars($ec_lang['points_data_msg_none'])?>"></textarea>
	</div>
	<div style='clear: both;'></div>
<?php
}
?>
<?php echoFeedback(); ?>

<div id="sketch" style="margin-top:1em; max-width:540px;"></div>

<h2><?=$ec_lang['ws_notes_heading']?></h2>
<dl>
<dt><?=$ec_lang['ws_notes_we_term']?></dt><dd><?=$ec_lang['wi_notes_we_def']?></dd>
<dt><?=$ec_lang['ws_notes_cw_term']?></dt><dd><?=$ec_lang['ws_notes_cw_def']?></dd>
</dl>
<script src="/engcalcs/js/weir-flow-irregular.js?v=<?=filemtime(__DIR__.'/js/weir-flow-irregular.js')?>"></script>
<script>
<?php echoCookieScript(); ?>
</script>
<?php
echoFooter("EngCalcs");
// Omit last closing tag is good practice
