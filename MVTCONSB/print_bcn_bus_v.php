<?php
session_start();
require_once('./crtlbcn/html2pdf.class.php');
include("./crtlbcn/fct_bcn_bus.php");
require_once("../pdo_connect.php");
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
ob_start();
$content = ob_get_clean();
//Récupération des données BCN à partir de la BDD (version pour impression)
function recuper_db_bcn2(&$data_bcne, &$data_bcnd, $dbsgs, $bcncod, $bcnexe, &$tbl)
{

	$req_bcne = "SELECT A.BCNCOD, A.BCNEXE, A.MAGCOD, A.BCNDATE, A.ETBONCOD, A.JOUCOD, A.JOUEXE, A.SUTICOD, A.BCNDBLI, A.BCNDVAL, B.BM
				 FROM BCNEB A LEFT JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE 
				 WHERE A.BCNCOD = ".$bcncod." AND A.BCNEXE = ".$bcnexe;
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
		recuper_db_bcnd($data_bcnd, $dbsgs, $bcncod, $bcnexe,$row[7],$type);
		$tbl = aff_tbl_bcnd2($data_bcnd);
	}
	else echo 'erreur de base de données';
}

//Affichage du tableau des détails BCN
function aff_tbl_bcnd2($data_bcnd)
{
	$str_ent = "";
	$str_lig = "";
	$str_fin = "";
	$qtetotd = 0;
	$qtetotl = 0;
	if (sizeof($data_bcnd) > 0)
	{
		$str_ent = '<table border="1" cellpadding="3" cellspacing="0" width="100%">
							<tr>
								<td width="10%"><span class="Libelle"><strong>'.htmlentities("Séquence").'</strong></span></td> 
								<td width="10%" align="center"><span class="Libelle"><strong>Code Article</strong></span></td>
								<td width="40%" align="center"><span class="Libelle"><strong>'.htmlentities("Libellé Article").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. demandée").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. livrée").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>U.D</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
	
		for($i=0; $i<sizeof($data_bcnd); $i++)
		{
						
			$str_lig = $str_lig.
			'<tr>
				<td width="10%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.$data_bcnd[$i]["ARTCOD"].'</span></td> 
				<td width="40%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["ARTLIB"]).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQDEM"], 2, ",", " ").'</span></td>
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQLIV"], 2, ",", " ").'</span></td>
				<td width="10%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["LBARTUD"]).'</span></td>
				<td width="10%" align="left"><span class="Libelle">'.$data_bcnd[$i]["AFF"].'</span></td>
			</tr>';
			$qtetotd  +=  $data_bcnd[$i]["BCNQDEM"];
			$qtetotl  +=  $data_bcnd[$i]["BCNQLIV"];
			
				
		}
		$str_fin = 
			'<tr>
				<td width="10%" align="right">&nbsp;</td> 
				<td width="10%" align="right">&nbsp;</span></td> 
				<td width="40%" align="left">
					<span class="Libelle"><strong><font color="#CC0000">Total des quantit&eacute;s</font></strong></span>
				</td>
				<td width="10%" align="right">
					<span class="Libelle"><strong><font color="#CC0000">'.number_format($qtetotd, 2, ",", " ").'</font></strong></span>
				</td>
				<td width="10%" align="right">
					<span class="Libelle"><strong><font color="#CC0000">'.number_format($qtetotl, 2, ",", " ").'</font></strong></span>
				</td>
				<td width="10%" align="left"><span class="Libelle">&nbsp;</span></td>
				<td width="10%" align="left"><span class="Libelle">&nbsp;</span></td>
			</tr>
		 </table>';
	}
	return $str_ent."\n".$str_lig."\n".$str_fin;
}
$nb_art = recuper_db_bcn2($data_bcne, $data_bcnd, $dbsgs, $_GET['bcncod'], $bcnexe,$tbl);
$reqsrv="SELECT SUTICOD, SUTILIB FROM SVCBUS WHERE SUTICOD = ".$data_bcne["SUTICOD"];
$stmt = $dbsgs->prepare($reqsrv);
$stmt->execute();
if($row_srv = $stmt->fetch())
	$lbsrv = $row_srv[0].' - '.$row_srv[1];
else
	$lbsrv = "Indéfini";
$content =  '
<head>
<title>Gestion Bcn Bus ==> affectation sur parc</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle" media="screen">
			@import "../css/mm_style.css";
		</style>
</head>
<body>
<table align="center" width="100%">
	<tr>
		<td width="100%" align="ledft"><img src="../images/sigle_stt.gif" width="750" height="145"></td>
	</tr>
</table>
<p align="left" class="Libelle">BCN V</p>
<p align="right" class="Libelle">Editer le '.Date('d/m/Y H:m:s').'</p>
<p align="center" class="Titre_bleu_imp">Bon de Consommation Normal Valid&eacute;</p>

<p>
<fieldset style="width=100%">
<table width="70%" align="center">
<tr>
    <td width="23%"><div align="left"><span class="Libelle">Num&eacute;ro de  B.C.N : '.$data_bcne['BCNCOD'].'</span></div></td>
    <td width="30%"></td><td width="2%">&nbsp; </td>
	<td width="30%"><div align="left"><span class="Libelle">Num&eacute;ro  de  B.M : '.$data_bcne['BM'].'</span></div></td>
	<td width="15%"></td>
 </tr>
  <tr>
    <td width="23%"><div align="left"><span class="Libelle"> Exercice : '.$_SESSION['exe'].'</span></div></td>
    <td width="30%"></td><td width="2%">&nbsp; </td>
	<td width="30%"><div align="left"><span class="Libelle">Magasin expediteur : '.$data_bcne["MAGCOD"].'</span></div></td>
	<td width="15%"></td>
 </tr>
	<tr>
	  <td><div align="left"><span class="Libelle">Journal de B.C.N : '.$data_bcne["JOUCOD"].'</span></div></td>
	  <td></td>
	<td>&nbsp; </td>
	<td><div align="left"><span class="Libelle">Date de B.C.N : '.substr($data_bcne['BCNDATE'],6,2).'/'.substr($data_bcne['BCNDATE'],4,2).'/'.substr($data_bcne['BCNDATE'],0,4).'</span></div></td>
	<td></td>
	</tr>
	<tr>
	  <td><div align="left"><span class="Libelle">Service Demandeur : '.$lbsrv.'</span></div></td>
	<td></td>
	<td>&nbsp;</td>
	<td><div align="left"><span class="Libelle">Date de validation : '.substr($data_bcne['BCNDVAL'],6,2).'/'.substr($data_bcne['BCNDVAL'],4,2).'/'.substr($data_bcne['BCNDVAL'],0,4).'</span></div></td>	 
	<td ></td>
	</tr>
</table>
</fieldset>
<br><br>
<fieldset style="width=80%">
<table width="90%" align="center">
	<tr>
		<td>
			<table border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td width="100%"><div id="tbldetail">'.$tbl.'</div></td>
				</tr>
				<tr>
					<td width="100%" align="center" height="50" valign="middle"><img src="../images/bas.gif" width="500" height="4">
					</td>
				</tr>
			</table>
		 </td>
	</tr>				
</table>
</fieldset>
</p>
<table border="0" cellpadding="0" cellspacing="0" width = "40%" align="right">
	<tr>
		<td width="100%"><span class="Libelle">Signature du r&eacute;sponsable</span></td>
	</tr>
</table>
</body>';
/*
// convert in PDF
try
{
 	$html2pdf = new HTML2PDF('P', 'A4', 'fr');
	//$html2pdf->setModeDebug();
  	$html2pdf->setDefaultFont('Arial');
  	$html2pdf->writeHTML($content, isset($_GET['vuehtml']));
   	$html2pdf->Output("bcn_".$_GET["bcncod"].".pdf");
}
catch(HTML2PDF_exception $e) 
{
	echo $e;
    exit;
}*/
echo $content;
?>
