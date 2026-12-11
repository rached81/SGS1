<?php
session_start();
require_once("./classes/bre.php");
include("./crtlbcn/fct_bcn_bus.php");
$bredao = new BreDao();
$nb_art = recuper_db_bcn2(&$data_bcne, &$data_bcnd, $bredao->dbsgs, &$tbl);
if ($nb_art > 0)
{
	$_SESSION['data_bcne'] = $data_bcne;
	$_SESSION['data_bcnd'] = $data_bcnd;
	$bredao = new BreDao();
	$bre = $bredao->findById($data_bcne["BCNCOD"],$_SESSION["exe"]);
	if ($bre->brcod > 0)
		header("Location: ./consult_br.php?bcncod=".$bre->brcod);
}
?>
<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");


function recuper_db_bcn2(&$data_bcne, &$data_bcnd, $dbsgs, &$tbl)
{

	$req_bcne = "SELECT A.BCNCOD, A.BCNEXE, A.MAGCOD, A.BCNDATE, A.ETBONCOD, A.JOUCOD, A.JOUEXE, A.SUTICOD, A.BCNDBLI, A.BCNDVAL, B.BM
				 FROM BCNEB A LEFT JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE 
				 WHERE A.BCNEXE = ".$_SESSION['exe']." AND ETBONCOD = 8";
	if (!empty($_GET['bcncod']))
				 $req_bcne = $req_bcne." AND A.BCNCOD = ".$_GET['bcncod'];
	if (!empty($_GET['nbm']))
				 $req_bcne = $req_bcne." AND B.BM = ".$_GET['nbm'];
	$stmt = $dbsgs->prepare($req_bcne);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_bcne["BCNCOD"]   = $row[0]; //BCNCOD
		$data_bcne["BCNEXE"]   = $row[1]; //BCNEXE
		$data_bcne["MAGCOD"]   = $row[2]; //MAGCOD
		$data_bcne["BCNDATE"]  = $row[3]; //BCNDATE
		$data_bcne["ETBONCOD"] = $row[4]; //ETBONCOD
		$data_bcne["JOUCOD"]   = $row[5]; //JOUCOD
		$data_bcne["JOUEXE"]   = $row[6]; //JOUEXE
		$data_bcne["SUTICOD"]  = $row[7]; //SUTICOD
		$data_bcne["BCNDBLI"]  = $row[8]; //BCNDBLI
		$data_bcne["BCNDVAL"]  = $row[9]; //BCNDVAL
		$data_bcne["BM"]       = $row[10]; //BM
		recuper_db_bcnd($data_bcnd, $dbsgs, $data_bcne["BCNCOD"], $data_bcne["BCNEXE"],$row[7],$type);
		return 1;
	}
	else return 0;
}
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
?>
<head>
<title>BON de RETOUR</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
</style>
<script language="JavaScript" type="text/JavaScript" src="./js/fct_bcn_bus.js"></script>
<script language="JavaScript" type="text/JavaScript" src="./js/ajax_fct_bcn_bus.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
	function save_br(){
		resultat = confirm('Voulez-vous bien valider ce Bon de retour?');
		if(resultat == 1)
		{
			document.frm.action = './crtlbcn/save_br.php';
			document.frm.submit();
		}
		else
			alert('Validation annulée !');
	}
</script>
</head>
<?php
//Access à la page pour la 1ere fois
if (!(isset($_POST['qteret'])))
{
	unset($_SESSION['data_bcne']);
	unset($_SESSION['data_bcnd']);
	$nb_art = recuper_db_bcn2(&$data_bcne, &$data_bcnd, $dbsgs, &$tbl);
	$_SESSION['data_bcne'] = $data_bcne;
	$_SESSION['data_bcnd'] = $data_bcnd;
	$tbl = aff_liv_tbl_brd($data_bcnd);
	$dateacc = date("d/m/Y");
}
?>
<body>
<p><div align="center" class="Titre_bleu">Bon de retour</div></p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="brcod" value="<?php echo $data_bcne["BCNCOD"];?>"/>
<table width="80%" align="center">
	<tr>
		<td>
		<fieldset style="width=100%"><legend><span class="legende_bleu"><strong>Ent&ecirc;te</strong></span></legend>
			<table width="100%" align="right">
            	<tr>
                <td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro B.R :</span></div></td>
					<td width="20%"><span class="fix_data"><?php echo $data_bcne["BCNCOD"];?></span></td>
					<td width="20%"><div align="right"><span class="Libelle">Numero B.C.N :</span></div></td>
					<td width="40%"><span class="fix_data"><?php echo $data_bcne["BCNCOD"];?></span></td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="40%"><span class="fix_data"><?php echo $_SESSION['exe'];?></span></td>
                    <td width="20%">&nbsp;</td>
                    <td width="20%">&nbsp;</td>
				</tr>
				<tr>
					<td width="20%"><div align="right">
					  <blockquote>
					    <p><span class="Libelle">Journal B.R : </span></p>
				      </blockquote>
					</div></td>
				  <td width="40%"><span class="fix_data"><?php echo $joucod;?></span></td>
					<td width="20%"><div align="right"><span class="Libelle">Date de B.R : </span></div></td>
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
		<td height="56">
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
		<td align="center"><img src="images/bas.gif" width="1024" height="4"></td>
	</tr>
	<tr>
		<td width="100%" height="77" align="center">
			<fieldset>
			<table  width="100%" border="0" align="center">
			<tr>
				<td align="left"><input class="pastelButton2" type="button" name="valider" value="Valider"  disabled onClick="javascript:save_br();"/></td>
				<td align="right"><input class="pastelButton2" type="button" name="retour" value="Retour"	onClick="Javascript:window.location = './bon_retour.php';"/></td>
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
</form>
</body>