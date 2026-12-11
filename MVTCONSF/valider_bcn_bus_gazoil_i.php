<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
$exeacc=date("Y");

if($exeacc > $_SESSION['exe']){
    die("<center><strong>les demandes de consommation sont cloturés pour l'exercice ".$_SESSION['exe']." </strong></center>");
}
$dateacc = "";
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
envusr($dbsgs,$srv,$prof,$mag);
?>
<head>
<title>Gestion Bcn Bus ==> affectation sur parc</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
		</style>
<script language="JavaScript" type="text/JavaScript" src="js/fct_bcn_bus.js"></script>
<script language="JavaScript" type="text/JavaScript" src="js/ajax_fct_bcn_bus.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="../JQuery/js/cal.js"></script>
<script type="text/javascript" src="../JQuery/js/date.js"></script>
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
</script>
</head>
<?php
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
else
{
	$data_bcne = $_SESSION['data_bcne'];
	$data_bcnd = $_SESSION['data_bcnd'];
	$tbl = aff_tbl_bcnd($data_bcnd,"bus");
}
?>
<body>
<body>
<p><div align="center" class="Titre_bleu">Consommation Carburant &amp; Lubrifiant<br>pour les v&eacute;hicules d'autres d&eacute;p&ocirc;ts</div></p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="ent" value="0"/>
<input type="hidden" name="bcncod" value="<?php echo $data_bcne["BCNCOD"];?>"/>
<input type="hidden" name="magcod" value="<?php echo $data_bcne["MAGCOD"];?>"/>
<input type="hidden" name="nbart" value=""/>
<input type="hidden" name="joucod" value="<?php echo $joucod; ?>"/>
<input type="hidden" name="mbcnseq" value="*"/>
<input type="hidden" name="bcnseq" value="<?php echo sizeof($data_bcnd) ?>"/> 
<table width="80%" align="center">
	<tr>
		<td>
			<fieldset style="width=70%"><legend><span class="legende_bleu"><strong>Ent&ecirc;te</strong></span></legend>
			<table width="100%" align="right">
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro BCN : </span></div></td>
					<td width="20%"><input type="text" name="code1" value="<?php echo $data_bcne["BCNCOD"];?>" disabled="disabled" size="10"/></td>
					<td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="40%"><input type="text" name="bcnexe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Journal BCN:</span></div></td>
					<td width="20%"><select name="joucod1" disabled="disabled">
										<option value="<?php echo $joucod; ?>"><?php echo $joucod; ?></option>
									</select>
					</td>
					<td width="20%"><div align="right"><span class="Libelle">Date de B.C.N :</span></div></td>
					<td width="40%"><input type="text" class = "date-pick" name="bcndate" size="10" value="<?php echo $dateacc; ?>"
										onBlur="javascript:validate_ent_gazoil(this.value,suticod.value,artcod.value)"/>
									<span class="Libelle"><div id="msgdate"></div></span>
					</td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Service Demandeur :</span></div></td>
					<td width="20%">
						<?php 
								echo '<select name="suticod" onChange="javascript:validate_ent_gazoil(bcndate.value,this.value,artcod.value)">
										<option value="0" selected="selected"> **** Choisir votre section ou service de consommation ****</option>';
								$reqsrv="SELECT SUTICOD, SUTILIB FROM SUTIL 
								         WHERE SUTILIB LIKE '%Station de service%'
										 AND SUTICOD <> ".($srv + 5);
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
				<tr>
	  				<td><div align="right"><span class="Libelle">Code Article :</span></div></td>
					<td>
	    				<?php 
							echo '<select name="artcod" onChange="javascript:validate_ent_gazoil(bcndate.value,suticod.value,this.value)">';
							echo '<option value="0" selected="selected"> **** Choisir votre article ****</option>';
							$reqart = 
							"SELECT a.ARTCOD, a.ARTLIB, b.UDLIB, b.UDTAILLE 
							FROM ART a JOIN UDIST b  ON a.UDCOD = b.UDCOD WHERE a.ARTCOD BETWEEN 24000000 AND 24999999";
							$stmt1 = $dbsgs->prepare($reqart);
							$stmt1->execute();
							while($row_art = $stmt1->fetch())
							{
			 					echo'<option value="'.$row_art[0].'"';
								//if ($art ==  $row_art[0] ) echo ' selected="selected"';
								echo '>'.$row_art[0].' - '.$row_art[1].'------> UD : '.$row_art[2].'-'.$row_art[3].'</option>';
							}
							echo '</select>';
						?>	
						<span class="Libelle"><div id="msgart"></div></span>	  
					</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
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
					onClick="javascript:valid_entete_gazoil(bcndate.value,suticod.value,artcod.value,'gazi')"/>
				</td>
				<td><input class="pastelButton3" type="button" name="retour2" value="Retour" 
						onClick="Javascript:window.location = './bcn_bus_gazoil.php';"/>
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
	<tr>
		<td width="50%" align="center">
			<fieldset>
			<table border="0" align="center">
			<tr>
				<td>
					<input class="pastelButton3" type="button" name="valider" value="Enregistrer" 
					onClick="Javascript:save('gaz');" <?php if(sizeof($data_bcnd) == 0) echo ' disabled="disabled"'; ?>/>
				</td>
				<td><input class="pastelButton3" type="button" name="retour" value="Retour" 
						onClick="Javascript:window.location = './bcn_bus_gazoil.php';"/>
				</td>
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
</form>
</body>