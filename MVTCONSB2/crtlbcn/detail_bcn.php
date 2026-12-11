<?php
include("fct_bcn_bus.php");
session_start();
$data_bcnd = $_SESSION['data_bcnd'];
$contenu_detail = "";
if ($_GET["type"]== "srv")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Code Article :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"artcod\" value=\"\" maxlength=\"8\" size=\"10\" required= \"true\" 
						onKeyPress=\"javascript:num_key();\" onBlur=\"javascript:validate(this.value,-1,bcnqdem.value,'srv')\" 
						disabled=\"disabled\"/>
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgart\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value, artcod.value, bcnqdem.value, -1, suticod.value,'srv')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,-1,this.value,'srv')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('srv')\"/>
				</td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"srv")."</div></td>
			</tr>
		</table>
	</fieldset>";
}
if ($_GET["type"]== "bus")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Code Article :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"artcod\" value=\"\" maxlength=\"8\" size=\"10\" required= \"true\" 
						onKeyPress=\"javascript:num_key();\" onBlur=\"javascript:validate(this.value,nbus.value,bcnqdem.value,'bus')\" 
						disabled=\"disabled\"/>
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgart\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value,0,'bus')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">N&deg; de bus :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbus\" value=\"\" maxlength=\"4\" size=\"10\" required= \"true\"
						onBlur=\"javascript:validate(artcod.value,this.value,bcnqdem.value,'bus')\" />
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgnbus\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('bus')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,nbus.value,this.value,'bus')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\"></td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"bus")."</div></td>
			</tr>
		</table>
	</fieldset>";
}

if ($_GET["type"]== "gaz")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">N&deg; de bus :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbus\" value=\"\" maxlength=\"4\" size=\"10\" required= \"true\" disabled=\"disabled\" 
						onBlur=\"javascript:validate(artcod.value,this.value,bcnqdem.value,'gaz')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgnbus\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value,0,'gaz')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,nbus.value,this.value,'gaz')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('gaz')\"/>
				</td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"gaz")."</div></td>
			</tr>
		</table>
	</fieldset>";
}

if ($_GET["type"]== "gazi")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">N&deg; de bus :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbus\" value=\"\" maxlength=\"4\" size=\"10\" required= \"true\" disabled=\"disabled\" 
						onBlur=\"javascript:validate(artcod.value,this.value,bcnqdem.value,'gazi')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgnbus\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value,0,'gazi')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,nbus.value,this.value,'gazi')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('gaz')\"/>
				</td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"gaz")."</div></td>
			</tr>
		</table>
	</fieldset>";
}

if ($_GET["type"]== "consgaz")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Afft&eacute;ctation : &nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<span class=\"Libelle\">
						<label><input type=\"radio\" name=\"aff\" value=\"1\" onClick=\"javascript:ajax_srv_dem(this.value);\">Parc</label>
					</span>
				</td>
				<td width=\"60%\" align=\"left\">
					<span class=\"Libelle\">
						<label><input type=\"radio\" name=\"aff\" value=\"2\" onClick=\"javascript:ajax_srv_dem(this.value);\">Service</label>
					</span>
				</td>
				<td width=\"10%\"></td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Service Demandeur : &nbsp;</span></div></td>
				<td width=\"70%\" align=\"left\" colspan=\"2\"><span class=\"Libelle\"><div id=\"selsrv\"></div></span></td>
				<td width=\"10%\" align=\"center\"></td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Code service ou N&deg; de v&eacute;hicule :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbus\" value=\"\" maxlength=\"4\" size=\"10\" required= \"true\" 
						onBlur=\"javascript:validate(artcod.value,this.value,bcnqdem.value,'gazi')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgnbus\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value,0,'gazi')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Pompe Index :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"pompe_idx\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,nbus.value,this.value,'gazi')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgindex\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('gaz')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\">
				</td>
				<td width=\"60%\"></td>
				<td width=\"10%\"></td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"gaz")."</div></td>
			</tr>
		</table>
	</fieldset>";
}

if ($_GET["type"]== "cpt")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Code Article :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"artcod\" value=\"\" maxlength=\"8\" size=\"10\" required= \"true\" 
						onKeyPress=\"javascript:num_key();\" onBlur=\"javascript:validate(this.value,nbus.value,bcnqdem.value,'cpt')\" 
						disabled=\"disabled\"/>
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgart\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value,0,'cpt')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">N&deg; de compte :&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbus\" value=\"\" maxlength=\"10\" size=\"10\" required= \"true\" style=\"text-transform:uppercase;\"
						onBlur=\"javascript:validate(artcod.value,this.value,bcnqdem.value,'cpt')\" />
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgnbus\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('cpt')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,nbus.value,this.value,'cpt')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\"></td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"cpt")."</div></td>
			</tr>
		</table>
	</fieldset>";
}

if ($_GET["type"]== "ess")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Num&eacute;ro BM:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"nbm\" value=\"\" maxlength=\"8\" size=\"10\" required= \"true\" 				
					onKeyPress=\"javascript:num_key();\" onBlur=\"javascript:v_ess(this.value,imm.value,bcnqdem.value);\" />
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgbm\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_bm(bcnseq.value,nbm.value,imm.value,bcnqdem.value);\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Immatriculation:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input class =\"imm\" type=\"text\" onFocus=\"$('.imm').mask('15-999999');\" name=\"imm\" value=\"\" maxlength=\"10\" size=\"10\" required= \"true\"
						onBlur=\"javascript:v_ess(nbm.value,this.value,bcnqdem.value);\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgimm\"></div></span></td>
				<td width=\"10%\" align=\"center\">&nbsp;</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:v_ess(nbm.value,imm.value,this.value);\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('srv')\"/>
				</td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"ess")."</div></td>
			</tr>
		</table>
	</fieldset>";
}

if ($_GET["type"]== "gazv")
{
	$contenu_detail = "
	<fieldset><legend><span class=\"legende_bleu\"><strong>D&eacute;tails</strong></span></legend>
		<table>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Immatriculation:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
				<input class =\"imm\" type=\"text\" onFocus=\"$('.imm').mask('15-999999');\" name=\"nbus\" value=\"\" maxlength=\"10\" size=\"10\" required= \"true\"
						onBlur=\"javascript:validate(artcod.value,this.value,bcnqdem.value,'gazv');\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgnbus\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input  class=\"pastelButton2\" type=\"button\" name=\"ajouter\" value=\"Valider\" disabled=\"disabled\"
						onClick=\"javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value,0,'gaz')\"/>
				</td>
			</tr>
			<tr>
				<td width=\"20%\" align=\"left\"><div align=\"right\"><span class=\"Libelle\">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
				<td width=\"10%\" align=\"left\">
					<input type=\"text\" name=\"bcnqdem\" value=\"\" maxlength=\"7\" size=\"10\" required= \"true\"  disabled=\"disabled\" 
						onKeyPress=\"javascript:num_key();\"onBlur=\"javascript:validate(artcod.value,nbus.value,this.value,'gaz')\">
				</td>
				<td width=\"60%\" align=\"left\"><span class=\"Libelle\"><div id=\"msgqte\"></div></span></td>
				<td width=\"10%\" align=\"center\">
					<input class=\"pastelButton2\" type=\"button\" name=\"annuler\" value=\"Annuler\" 
						onClick=\"javascript:cancel('gaz')\"/>
				</td>
			</tr>
			<tr>
				<td colspan=\"4\"><div id=\"tbldetail\">".aff_tbl_bcnd($data_bcnd,"gaz")."</div></td>
			</tr>
		</table>
	</fieldset>";
}
echo $contenu_detail;
?>