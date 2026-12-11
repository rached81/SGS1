<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
$exeacc=date("Y");


$dateacc =date("d/m/Y");
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
if(($exeacc > $_SESSION['exe'])  ){
//if(($exeacc > $_SESSION['exe']) && $util!="aba14202"){
    die("<center><strong>les demandes de consommation sont cloturés pour l'exercice ".$_SESSION['exe']." </strong></center>");
}
?>
<head>
<title>Validation B.C .N BUS</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
</style>
<script language="JavaScript" type="text/JavaScript" src="js/fct_bcn_bus.js"></script>
<script language="JavaScript" type="text/JavaScript" src="js/ajax_fct_bcn_bus.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<?php
//Access � la page pour la 1ere fois
if (!(isset($_POST['qteliv_0'])))
{
	unset($_SESSION['data_bcne']);
	unset($_SESSION['data_bcnd']);
	$nb_art = recuper_db_bcn($data_bcne, $data_bcnd, $dbsgs, $_GET['bcncod'], $bcnexe,$tbl);
	$_SESSION['data_bcne'] = $data_bcne;
	$_SESSION['data_bcnd'] = $data_bcnd;
	$tbl = aff_liv_tbl_bcnd($data_bcnd);
	$dateacc = substr($data_bcne["BCNDATE"],6,2).'/'.substr($data_bcne["BCNDATE"],4,2).'/'.substr($data_bcne["BCNDATE"],0,4);
}
?>
<body>
<p><div align="center" class="Titre_bleu">Livraison B.C.N pour les services BUS</div></p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="bcncod" value="<?php echo $data_bcne["BCNCOD"];?>"/>
<table width="80%" align="center">
	<tr>
		<td>
		<fieldset style="width=100%"><legend><span class="legende_bleu"><strong>Ent&ecirc;te</strong></span></legend>
			<table width="100%" align="right">
            	<tr>
					<td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro B.C.N :</span></div></td>
					<td width="40%"><span class="fix_data"><?php echo $data_bcne["BCNCOD"];?></span></td>
					<td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro B.M :</span></div></td>
					<td width="20%"><span class="fix_data"><?php echo $data_bcne["BM"];?></span></td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="40%"><span class="fix_data"><?php echo $_SESSION['exe'];?></span></td>
                    <td width="20%">&nbsp;</td>
                    <td width="20%">&nbsp;</td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Journal B.C.N : </span></div></td>
					<td width="40%"><span class="fix_data"><?php echo $joucod;?></span></td>
					<td width="20%"><div align="right"><span class="Libelle">Date de B.C.N : </span></div></td>
					<td width="20%"><span class="fix_data"><?php echo $dateacc;?></span></td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Service Demandeur : </span></div></td>
					<td width="40%">
						<span class="fix_data">
							<?php 
								$reqsrv="SELECT SUTICOD, SUTILIB FROM SVCBUS WHERE SUTICOD = ".$data_bcne["SUTICOD"];
								$stmt = $dbsgs->prepare($reqsrv);
								$stmt->execute();
								if($row_srv = $stmt->fetch())
									echo $row_srv[0].' - '.$row_srv[1];
							?>
						</span>	
					</td>
					<td width="20%"><div align="right"><span class="Libelle">Magasin expediteur :</span></div></td>
					<td width="20%"><span class="fix_data"><?php echo $data_bcne["MAGCOD"];?></span></td>
				</tr>
			</table>
		</fieldset>
		</td>
	</tr>
</table>
<table width="80%" align="center">
	<tr>
		<td>
		 <fieldset><legend><span class="legende_bleu"><strong>D&eacute;tails</strong></span></legend>
			<table  width="100%" align="center">
				<tr>
					<td width="100%"><div id="tbldetail"><?php echo $tbl ?></div></td>
				</tr>
			</table>
		</fieldset>
		</td>
	</tr>
	<tr>
		<td align="center"><img src="../images/bas.gif" width="1024" height="4"></td>
	</tr>
	<tr>
		<td width="100%" align="center">
			<fieldset>
			<table  width="100%" border="0" align="center">
			<tr>
				<td align="left"><input class="pastelButton2" type="button" name="valider" value="Valider"  disabled onClick="Javascript:livrer('<?php echo $_GET['type'] ?>');"/></td>
				<td align="right"><input class="pastelButton2" type="button" name="retour" value="Retour"	onClick="Javascript:window.location = './liv_bcn_bus.php';"/></td>
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
</form>
</body>