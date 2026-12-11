<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require("./crtlbcn/fct_bcn_ess.php");
$exeacc=date("Y");

if($exeacc > $_SESSION['exe']){
    die("<center><strong>les demandes de consommation sont cloturés pour l'exercice ".$_SESSION['exe']." </strong></center>");
}
$dateacc = "";
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
$aff = "***";
$ud = 0;
$ref = 0;
envusr($dbsgs,$srv,$prof,$mag);
recuper_data_bcn_commun($aff,$ref,$ud,$dbsgs,24820078);
unset($_SESSION["mag"]);
unset($_SESSION["data_bcn"]);
$_SESSION["mag"] = $mag;
$data_bcn = $_SESSION["data_bcn"];

?>
<head>
<title>Gestion Bcn Bus ==> affectation sur parc diasel</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
</style>
<script type="text/JavaScript" src="./js/fct_bcn_dia.js"></script>
<script type="text/JavaScript" src="./js/ajax_fct_bcn_dia.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
	$(document).ready(function(){$('.date-pick').mask('99/99/'+document.frm.bcnexe.value);});
</script>
</head>
<body>
<p>
<div align="center" class="Titre_bleu">Consommation Diesel pour les voitures l&eacute;g&eacute;es 24820078</div></p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="magcod" value="<?php echo $mag;?>"/>
<input type="hidden" name="suticod" value="<?php echo $srv;?>"/>
<input type="hidden" name="mbcnseq" value="*"/>
<input type="hidden" name="artcod" value="24820078"/>
<input type="hidden" name="aff" value="<?php echo $aff;?>"/>
<input type="hidden" name="ref" value="<?php echo $ref;?>"/>
<input type="hidden" name="ud" value="<?php echo $ud;?>"/>
<input type="hidden" name="bcnseq" value="1"/> 
<table width="80%" align="center">
	<tr>
		<td>
		  <fieldset style="width=70%"><legend><span class="legende_bleu"><strong>Ent&ecirc;te</strong></span></legend>
			<table width="100%" align="right">
				<tr>
                	<td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="20%">
                    	<input type="text" name="bcnexe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/>
                    </td>
					<td width="20%"><div align="right"><span class="Libelle">Magasin expediteur :</span></div></td>
					<td width="10%"><input name="magcod1" type="text" size="4" value="<?php echo $mag;?>" disabled="disabled"/></td>
                    <td width="30%">&nbsp;</td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Journal BCN:</span></div></td>
					<td width="20%"><input type="text" name="joucod1" value="<?php echo $joucod; ?>" disabled="disabled"/></td>
					<td width="20%"><div align="right"><span class="Libelle">Date de B.C.N :</span></div></td>
					<td width="10%"><input type="text" class = "date-pick" name="bcndate" size="10" value=""
										onBlur="javascript:validate_ent_dia(this.value);"/>	
					</td>
                    <td width="30%" align="left"><span class="Libelle"><div id="msgdate"></div></span></td>
				</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
<table width="80%" align="center">
	<tr>
		<td>
			<fieldset>
			<table border="0" align="center">
              <tr>
                <td><input  class="pastelButton3" type="button" name="vent" value="Valider ent&ecirc;te"  disabled="disabled" 
						onClick="javascript:valid_entete_dia(bcndate.value)"/></td>
				<td><input class="pastelButton3" type="button" name="retour2" value="Retour" 
						onClick="Javascript:window.location = './bcn_bus_gazoil.php';"/>
				</td>
                <td>
					<input class="pastelButton3" type="button" name="valider" value="Enregistrer"  disabled 
                      onClick="Javascript:save();"/>
				</td>
              </tr>
            </table></fieldset>	
		</td>
	</tr>
</table>
<table width="80%" align="center">
	<tr>
		<td align="center"><div id="detail"></div></td>
	</tr>
	<tr>
		<td align="center"><img src="../images/bas.gif" width="1024" height="4"></td>
	</tr>
</table>
</form>
</body>