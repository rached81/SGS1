<?php
include("fct_bcn_carb_imm.php");
session_start();
$data_bcn = $_SESSION["data_bcn"];
$contenu_detail = "";
$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Num&eacute;ro BM:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbm\" value=\"\" maxlength=\"8\" size=\"10\" required= \"true\" 				
					onKeyPress=\"javascript:num_key();\" onBlur=\"javascript:v_ess(this.value,imm.value,bcnqdem.value,artcod.value);\" />
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgbm\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_bm(bcnseq.value,nbm.value,imm.value,bcnqdem.value,artcod.value);\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Immatriculation:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input class =\"imm\" type=\"text\" onFocus=\"$('.imm').mask('15-999999');\" name=\"imm\" value=\"\" maxlength=\"10\" size=\"10\" required= \"true\"
						onBlur=\"javascript:v_ess(nbm.value,this.value,bcnqdem.value,artcod.value);\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgimm\"></div></span></td>
				<td width=\"10%\" align=\"center\">&nbsp;</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:v_ess(nbm.value,imm.value,this.value,artcod.value);\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel()\"/>
				</td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcn($data_bcn)."</div></td>
			</tr>
		</table>
	</fieldset>";
echo $contenu_detail;
?>