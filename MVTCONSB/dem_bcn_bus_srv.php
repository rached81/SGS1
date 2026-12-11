<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
$exeacc=date("Y");

$dateacc ="";
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);

//if(($exeacc > $_SESSION['exe']) && $util!="aba14202"){
if(($exeacc > $_SESSION['exe'])  ){
    die("<center><strong>les demandes de consommation sont cloturés pour l'exercice ".$_SESSION['exe']." </strong></center>");
}


function req_sutil($srv,$mag)
{
    //
	$reqsrv = "SELECT SUTICOD, SUTILIB FROM SVCBUS WHERE"; 
	if(($srv > 999999) || ($srv == 8210) || ($srv == 8270))
		return $reqsrv." 1 = 1";
	else
		$srv1 = substr($srv,0,2);
        
        if ($srv1 == 85)
              return $reqsrv . " SUTICOD BETWEEN ".$srv1."00 and ".$srv1."99"." OR SUTICOD = 7640" ;
			 
	if (substr($srv,0,1) == 7)
		return $reqsrv . " SUTICOD BETWEEN 7000 AND 7999";
	if($mag == "4650")
		return $reqsrv . " (SUTICOD BETWEEN ".$srv1."00 and ".$srv1."99) OR (SUTICOD BETWEEN 2400 AND 2499)";
	if ($srv1!='46')
		return $reqsrv . " SUTICOD BETWEEN ".$srv1."00 and ".$srv1."99";
	if ($srv1 =='46')		
		return $reqsrv . " (SUTICOD BETWEEN 1000 AND 8999 ) OR (SUTICOD BETWEEN 9000 AND 9999) ";
}
?>
<?php $util=$_SESSION['login']; if($util!="wag19090" && $util!="aba14202" && $util!="lal14747"  && $util!="rvtbs" && $util!="khf13746"): ?>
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
<title>Gestion Bcn Bus ==> affectation Service</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
			@import "../css/chosen.css";
</style>
<script language="JavaScript" type="text/JavaScript" src="js/fct_bcn_bus.js"></script>
<script language="JavaScript" type="text/JavaScript" src="js/ajax_fct_bcn_bus.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="../JQuery/js/cal.js"></script>
<script type="text/javascript" src="../JQuery/js/date.js"></script>
<script type="text/javascript" src="../JQuery/js/chosen.js"></script>
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
$(function()
{
	var DateDebut = '01/01/'+document.frm.bcnexe.value;
	var DateFin = '31/12/'+document.frm.bcnexe.value;
	if ( (new Date()).getYear() == document.frm.bcnexe.value)
		DateFin = (new Date()).asString();
	$('.date-pick').datePicker(
	{
		startDate: DateDebut,
		endDate: DateFin
	}
	);
});
$(function()
{
   $(".chzn-select").chosen({no_results_text: "Service non autoris&eacute; ou introuvable"}); // jQuery version
});

$(document).ready(function(){
      $('.date-pick').mask('99/99/'+document.frm.bcnexe.value);
	  $('.imm').mask('15-999999');
      $('.time').mask('00:00:00');
      $('.date_time').mask('99/99/9999 00:00:00');
      $('.cep').mask('99999-999');
      $('.phone').mask('9999-9999');
      $('.phone_with_ddd').mask('(99) 9999-9999');
      $('.phone_us').mask('(999) 999-9999');
      $('.mixed').mask('AAA 000-S0S');
      $('.cpf').mask('999.999.999-99', {reverse: true});
      $('.money').mask('000.000.000.000.000,00', {reverse: true});
    });
</script>
</head>
<?php
//Access � la page pour la 1ere fois
if (!(isset($_POST['bcncod'])))
{
	unset($_SESSION['data_bcne']);
	unset($_SESSION['data_bcnd']);
	$nb_art = init_data_bcne($data_bcne, $mag, $srv);
	$data_bcnd = null;
	$bcndate = date("Ymd");
	//Modification BCN
	if (isset($_GET['bcncod']))
	{
		if ($_GET['bcncod'] > 0)
		{
			$nb_art = recuper_db_bcn($data_bcne, $data_bcnd, $dbsgs, $_GET['bcncod'], $bcnexe,$tbl);
			$dateacc = substr($data_bcne["BCNDATE"],6,2)."/".substr($data_bcne["BCNDATE"],4,2)."/".substr($data_bcne["BCNDATE"],0,4);
		}
	}
	$_SESSION['data_bcne'] = $data_bcne;
	$_SESSION['data_bcnd'] = $data_bcnd;
}
?>
<body>

<p><div align="center" class="Titre_bleu">Gestion Demande B.C.N pour les  services BUS</div></p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="ent" value="0"/>
<input type="hidden" name="bcncod" value="<?php echo $data_bcne["BCNCOD"];?>"/>
<input type="hidden" name="magcod" value="<?php echo $data_bcne["MAGCOD"];?>"/>
<input type="hidden" name="nbart" value=""/>
<input type="hidden" name="mbcnseq" value="*"/>
<input type="hidden" name="bcnseq" value="<?php echo sizeof($data_bcnd) ?>"/> 
<table width="80%" align="center"><tr><td>
<fieldset style="width=100%">
<legend><span class="legende_bleu"><strong>Ent&ecirc;te</strong></span></legend>
<table width="100%" align="right">
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro B.C.N : </span></div></td>
					<td width="20%"><input type="text" name="code1" value="<?php echo $data_bcne["BCNCOD"];?>" disabled="disabled"/></td>
					<td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro B.M :</span></div></td>
					<td width="40%">
                    	<input type="text" name="bm" size="10" value="<?php echo $data_bcne["BM"];?>" 
                        maxlength="6" onBlur="javascript:validate_ent(this.value,bcndate.value,suticod.value)"/>
                        <span class="Libelle"><div id="msgbm"></div></span>
                    </td>
				</tr>
				<tr>
                	<td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="20%">
                    	<input type="text" name="bcnexe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/>
                     </td>
					<td width="20%">&nbsp;</td>
					<td width="40%">&nbsp;</td>
					
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Journal B.C.N:</span></div></td>
					<td width="20%"><select name="joucod" disabled="disabled">
										<option value="<?php echo $joucod; ?>"><?php echo $joucod; ?></option>
									</select>
					</td>
					<td width="20%"><div align="right"><span class="Libelle">Date de B.C.N :</span></div></td>
					<td width="40%"><input type="text" class = "date-pick" name="bcndate" size="10" value="<?php echo $dateacc; ?>"
										onBlur="javascript:validate_ent(bm.value,this.value,suticod.value)"/>
									<span class="Libelle"><div id="msgdate"></div></span>
					</td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Service Demandeur :</span></div></td>
					<td width="20%">
						<?php 
                                                //die($srv." : ".$mag);
								echo '<select data-placeholder="Choisir votre section ou service de consommation..." name="suticod" class="chzn-select" onChange="javascript:validate_ent(bm.value,bcndate.value,this.value)">
										<option value="0"></option>';
                                                                
								$reqsrv = req_sutil($srv,$mag);
								$stmt = $dbsgs->prepare($reqsrv);
								$stmt->execute();
								while($row_srv = $stmt->fetch())
								{
									echo'<option value="'.$row_srv[0].'"';
											if ($data_bcne["SUTICOD"] ==  $row_srv[0] ) echo ' selected="selected"';
									echo '>'.$row_srv[0].' - '.$row_srv[1].'</option>';
								}
								echo '</select>';
						?>
						<span class="Libelle"><div id="msgsrv"></div></span>	
					</td>
					<td width="20%"><div align="right"><span class="Libelle">Magasin expediteur :</span></div></td>
					<td width="40%"><input name="magcod1" type="text" value="<?php echo $data_bcne["MAGCOD"];?>" disabled="disabled"/></td>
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
					onClick="javascript:valid_entete(bm.value,bcndate.value,suticod.value,'srv')"/>
				</td>
                <td><input class="pastelButton3" type="button" name="retour2" value="Retour" onClick="Javascript:window.location = './dem_bcn_bus.php';"/></td>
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
	<tr>
		<td width="50%" align="center">
			<fieldset>
			<table border="0" align="center">
			<tr>
				<td>
					<input class="pastelButton3" type="button" name="valider" value="Enregistrer" 
					onClick="Javascript:save('srv');" <?php if(sizeof($data_bcnd) == 0) echo ' disabled="disabled"'; ?>/>
				</td>
				<td>
					<input class="pastelButton3" type="button" name="retent" value="Retour vers ent&egrave;te" disabled="disabled"  
					onClick="javascript:retour_entete('srv')"/>
				</td>
				<td><input class="pastelButton3" type="button" name="suppr_bcn" value="Supprimer BCN" 
					<?php 
						if(isset($_POST['bcncod']))
							if ($_POST['bcncod'] == 0)
								echo ' disabled="disabled"'; 
						if (!(isset($_POST['bcncod'])) && ($data_bcne["BCNCOD"] == 0))
							echo ' disabled="disabled"'; 
					?> 
				 	onClick="Javascript:supprimer('srv');"/>
				</td>
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
</form>
</body>