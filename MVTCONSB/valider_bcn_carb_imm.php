<?php
session_start();
require_once("../classes/dao/exercice.php");
require_once("./crtlbcn/fct_bcn_carb_imm.php");
if(exe_closed($_SESSION["exe"]) == true)
{
	header("Location: erreur_exe.php");
	exit();
}
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");

$bcnexe= $_SESSION['exe'];
$exeacc=date("Y");
$util=$_SESSION['login'];
 if(($exeacc > $_SESSION['exe'])){
//if($exeacc > $_SESSION['exe'] ){
    die("<center><strong>les demandes de consommation sont cloturés pour l'exercice ".$_SESSION['exe']." </strong></center>");
} 
$dateacc = "";
	$util=$_SESSION['login'];
	$joucod = 'CONS-'.$_SESSION['exe'];
	$tbl = "";
	$aff = "***";
	$ud = 0;
	$ref = 0;
	envusr($dbsgs,$srv,$prof,$mag);
	recuper_data_bcn_commun($aff,$ref,$ud,$dbsgs,24820094);
	unset($_SESSION["mag"]);
	unset($_SESSION["data_bcn"]);
	$_SESSION["mag"] = $mag;
	$data_bcn = $_SESSION["data_bcn"];
?>

//<?php  if($util!="wag19090" && $util!="aba14202" && $util!="mimsou" && $util!="lal14747" && $util!="moh11848"): ?>
<div style="text-align:center;font-size: 18px;color: #ff0033;font-weight: bold;margin-top: 150px;">
    Cette fonctionnalité est maintenant disponible sur la nouvelle version de SGS 2.0
</div>
<div style="text-align:center;font-size: 18px;color: #000;font-weight: bold;margin-top: 10px;">
    Lien vers la nouvelle version : <a target="_blank" href="http://10.0.2.1/INVENTAIRE">10.0.2.1/INVENTAIRE</a> <span  style="color: #ff0033;">(ouvrire avec firefox ou chrome)</span><br><br>
    <span  style="font-size: 14px;">
    Si vous avez un probléme n'hézitez pas a contacter le sevice developpement sur les numéros suivant : 29345911 - 95458541
    </span>
</div>
<?php die(); ?>
<?php endif; ?> 
<head>
<title>Gestion Bcn Bus ==> affectation sur parc carburant (immatriculation)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
			@import "../css/chosen.css";
</style>
<script type="text/JavaScript" src="./js/fct_commun.js"></script>
<script type="text/JavaScript" src="./js/fct_bcn_carb_imm.js"></script>
<script type="text/JavaScript" src="./js/ajax_fct_bcn_carb_imm.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript" src="../JQuery/js/chosen.js"></script>
<script type="text/javascript" src="../JQuery/js/cal.js"></script>
<script type="text/javascript" src="../JQuery/js/date.js"></script>

<script type="text/javascript">
   
	$(function()
	{
  	 $(".chzn-select").chosen({no_results_text: "Article non conforme; ou introuvable"}); // jQuery version
	});
	 jQuery('.pastelButton').pastelButton();
	$(document).ready(function(){$('.date-pick').mask('99/99/'+document.frm.bcnexe.value);});
	
</script>

</head>
<body>
<p>
<div align="center" class="Titre_bleu">Consommation Essence/Gasoil/lubrifiant<br> pour voitures l&eacute;gers</div></p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="magcod" value="<?php echo $mag;?>"/>
<input type="hidden" name="suticod" value="<?php echo $srv;?>"/>
<input type="hidden" name="mbcnseq" value="*"/>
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
										onBlur="javascript:validate_ent();"/>	
					</td>
                    <td width="30%" align="left"><span class="Libelle"><div id="msgdate"></div></span></td>
	    		</tr>
                <tr>
					<td width="20%"><div align="right"><span class="Libelle">Code Article :</span></div></td>
                    <td width="80%" colspan="4">
                    	<?php 
							echo '<select data-placeholder="Choisir votre article de consommation..." 
							name="artcod" class="chzn-select" onChange="javascript:validate_ent();">
							<option value="0"></option>'; 
							$reqart = 
							"SELECT a.ARTCOD, a.ARTLIB, b.UDLIB, b.UDTAILLE 
							FROM ART a JOIN UDIST b  ON a.UDCOD = b.UDCOD WHERE a.ARTCOD BETWEEN 24000000 AND 24999999";
							$stmt1 = $dbsgs->prepare($reqart);
							$stmt1->execute();
							while($row_art = $stmt1->fetch())
							{
			 					echo'<option value="'.$row_art[0].'"';
								echo '>'.$row_art[0].' - '.$row_art[1].'------> UD : '.$row_art[2].'-'.$row_art[3].'</option>';
							}
							echo '</select>';
						?>
                        <span class="Libelle"><div id="msgart"></div></span>
                       </td>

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
						onClick="javascript:valid_entete()"/></td>
				<td><input class="pastelButton3" type="button" name="retour2" value="Retour" 
						onClick="Javascript:window.location = './valider_bcn_carb_imm.php';"/>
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