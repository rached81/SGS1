<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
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
		</style>
<script language="JavaScript" type="text/JavaScript" src="js/fct_bcn_parc.js"></script>
<script type="text/javascript" src="../js/pastelbutton.min.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<?php
//Access à la page pour la 1ere fois
if (!(isset($_POST['bcncod'])))
{
	unset($_SESSION['data_bcne']);
	unset($_SESSION['data_bcnd']);
	$nb_art = init_data_bcne($data_bcne, $mag, $srv);
	$data_bcnd = null;
	$bcndate = date("Ymd");
	//Modification BCN
	if (isset($_GET['bcncod']))
		if ($_GET['bcncod'] > 0)
			$nb_art = recuper_db_bcn($data_bcne, $data_bcnd, $dbsgs, $_GET['bcncod'], $bcnexe,$tbl);
	$_SESSION['data_bcne'] = $data_bcne;
	$_SESSION['data_bcnd'] = $data_bcnd;
}
?>
<body>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion Demande B.C.N pour le parc</div></td></tr>
</table>
<br>
<table width="70%" align="center"><tr><td>
<fieldset style="width=100%">
<legend><span class="legende_bleu"><strong>Ent&ecirc;te</strong></span></legend>
<table width="98%">	
  <tr>
    <td width="23%"><div align="right"><span class="Libelle"> Num BCN : '.$data_bcne['BCNCOD'].'</span></div></td>
    <td width="30%"></td><td width="2%">&nbsp; </td>
	<td width="30%"><div align="right"><span class="Libelle">Exercice : '.$_SESSION['exe'].'</span></div></td>
	<td width="15%"></td>
	</tr>
	<tr>
	  <td><div align="right"><span class="Libelle">Journal BCN: CONS-2011 </span></div></td>
	  <td></td>
	<td>&nbsp; </td>
	<td><div align="right"><span class="Libelle">Date :'.$dateacc.'</span></div></td>
	<td></td>
	</tr>
	<tr>
	  <td><div align="right"><span class="Libelle">Service Demandeur :</span></div></td>
	<td>
	    <?php 
			echo '<select name="suticod">';
			$reqsrv="SELECT SUTICOD, SUTILIB FROM SUTIL WHERE SUTICOD BETWEEN ".$srv." and ".($srv + 9);
			$stmt = $dbsgs->prepare($reqsrv);
			$stmt->execute();
			while($row_srv = $stmt->fetch())
			{
			 	echo'<option value="'.$row_srv[0].'"';
						if ($data_bcne["SUTICOD"] ==  $row_srv[0] ) echo ' selected="selected"';
				echo '>'.$row_srv[0].' - '.$row_srv[1].'</option>';
			}
			echo '</select>';
		?>	  </td>
	<td>&nbsp;</td>
	
	<td><div align="right"><span class="Libelle">Magasin expediteur :</span></div></td>	 
	<td ><input name="magcod" type="text" value="<?php echo $data_bcne["MAGCOD"];?>"  readonly="true" size="10"/></td>
	</tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	</td></tr></table>
</td></tr></table>
<table width="75%" align="center">
	<tr>
		<td>
		<fieldset style="width=100%">
			<legend><span class="legende_bleu"><strong>D&eacute;tails</strong></span></legend>
			<table border="0" cellpadding="0" cellspacing="0" width="100%">
				<tr>
					<td width="100%">
						<table border="0" cellpadding="0" cellspacing="0"  align="center" width="100%">
						 <tr>
							<input type="hidden" name="mbcnseq" value="*"/><input type="hidden" name="bcnseq" value="<?php echo sizeof($data_bcnd) ?>"/> 
							<td width="20%" align="left"><div align="right"><span class="Libelle">Code Article :&nbsp;</span></div></td>
							<td width="10%" align="left">
								<input type="text" name="artcod" value="" maxlength="8" size="10" required= "true" 
								onKeyPress="javascript:num_key();" onBlur="javascript:validate(this.value,nbus.value,bcnqdem.value)"/>							</td>
							<td width="60%" align="left"><span class="Libelle"><div id="msgart"></div></span></td> 
							<td width="10%" align="center">
								<input  class="pastelButton2" type="button" name="ajouter" value="Valider" disabled="disabled"
								onClick="javascript:add_art(bcnseq.value,artcod.value, bcnqdem.value, nbus.value)"/>							</td>
						  </tr>
						  <tr>
							<td width="20%" align="left"><div align="right"><span class="Libelle">N&deg; de bus :&nbsp;</span></div></td>
							<td width="10%" align="left">
								<input type="text" name="nbus" value="" maxlength="4" size="10" required= "true" 
								onBlur="javascript:validate(artcod.value,this.value,bcnqdem.value)">							</td>
							<td width="60%"><span class="Libelle"><div id="msgnbus"></div></span></td>
							<td width="10%" align="center"><input class="pastelButton2" type="button" name="annuler" value="Annuler" onClick="javascript:cancel()"/></td>
						</tr>
						 <tr>
							<td width="20%" align="left"><div align="right"><span class="Libelle">Quantit&eacute;  demand&eacute;e:&nbsp;</span></div></td>
							<td width="10%" align="left">
								<input type="text" name="bcnqdem" value="" maxlength="7" size="10" required= "true" 
								onKeyPress="javascript:num_key();"onBlur="javascript:validate(artcod.value,nbus.value,this.value)">							</td>
							<td width="60%"><span class="Libelle"><div id="msgqte"></div></span></td>
							<td width="10%" align="center"></td>
						</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td width="100%">
						<table height="49" align="center">
					  <tr><td width="900" align="center"><img src="../images/bas.gif" width="1024" height="4"></td>
					  </tr></table>
					</td>
				</tr>
				<tr>
					<td width="100%"><div id="tbldetail"><?php echo $tbl ?></div></td>
				</tr>				

<tr>
	<td width="100%">
	<table>
		<tr>
			<td><input class="pastelButton3" type="button" name="valider" value="Enregistrer" onClick="Javascript:save();" <?php if(sizeof($data_bcnd) == 0) echo ' disabled="disabled"'; ?>/></td>
			<td><input class="pastelButton3" type="button" name="retour" value="Retour" onClick="Javascript:window.location = './dem_bcn_bus.php';"/></td>
			<td><input class="pastelButton3" type="button" name="suppr_bcn" value="Supprimer BCN" 
					<?php 
						if(isset($_POST['bcncod']))
							if ($_POST['bcncod'] == 0)
								echo ' disabled="disabled"'; 
						if (!(isset($_POST['bcncod'])) && ($data_bcne["BCNCOD"] == 0))
							echo ' disabled="disabled"'; 
					?> 
				 onClick="Javascript:supprimer();"/></td>
		</tr>
	</table>
</table>
</fieldset>
</table>
</form>
</body>