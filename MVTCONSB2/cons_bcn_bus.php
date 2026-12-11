<?php
session_start();
include("./crtlbcn/fct_bcn_bus.php");
require_once("../pdo_connect.php");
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
	if (sizeof($data_bcnd) > 0)
	{
		$str_ent = '<table border="1" cellpadding="3" cellspacing="0" width="100%">
							<tr>
								<td width="10%"><span class="Libelle"><strong>'.htmlentities("Séquence").'</strong></span></td> 
								<td width="10%" align="center"><span class="Libelle"><strong>Code Article</strong></span></td>
								<td width="40%" align="center"><span class="Libelle"><strong>'.htmlentities("Libellé Article").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. demandée").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. Livrée").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>U.D</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
	
		for($i=0; $i<sizeof($data_bcnd); $i++)
		{
						
			$str_lig = $str_lig.
			'<tr>
				<td width="10%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.$data_bcnd[$i]["ARTCOD"].'</span></td> 
				<td width="40%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["ARTLIB"]).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQDEM"], 3, ",", " ").'</span></td>
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQLIV"], 3, ",", " ").'</span></td>
				<td width="10%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["LBARTUD"]).'</span></td>
				<td width="20%" align="left"><span class="Libelle">'.$data_bcnd[$i]["AFF"].'</span></td>
			</tr>';
			
				
		}
		$str_fin = '</table>';
	}
	return $str_ent."\n".$str_lig."\n".$str_fin;
}
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
$nb_art = recuper_db_bcn2($data_bcne, $data_bcnd, $dbsgs, $_GET['bcncod'], $bcnexe,$tbl);
$reqsrv="SELECT SUTICOD, SUTILIB FROM SVCBUS WHERE SUTICOD = ".$data_bcne["SUTICOD"];
$stmt = $dbsgs->prepare($reqsrv);
$stmt->execute();
if($row_srv = $stmt->fetch())
	$lbsrv = $row_srv[0].' - '.$row_srv[1];
else
	$lbsrv = "Ind&eacute;fini";
if($data_bcne["ETBONCOD"] == 1)
	$lbetat = "Demande en cours";
else
	$lbetat = "BCN Valid&eacute;";
?>
<head>
<title>Gestion Bcn Bus ==> affectation sur parc</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle" media="screen">
			@import "../css/mm_style.css";
</style>
</head>
<body>
<p align="center" class="Titre_bleu_imp">Demande de Bon de Consommation Normal</p>
<fieldset>
<table width="80%" align="center">
<tr>
    <td width="23%"><div align="left"><span class="Libelle">Num&eacute;ro de  B.C.N : <?php echo $data_bcne['BCNCOD']; ?></span></div></td>
    <td width="30%"></td><td width="2%">&nbsp; </td>
	<td width="30%"><div align="left"><span class="Libelle">Num&eacute;ro  de  B.M : <?php echo $data_bcne['BM']; ?></span></div></td>
	<td width="15%"></td>
 </tr>
 <tr>
    <td width="23%"><div align="left"><span class="Libelle"> Exercice : <?php echo $_SESSION['exe']; ?></span></div></td>
    <td width="30%"></td><td width="2%">&nbsp; </td>
	<td width="30%"><div align="left"><span class="Libelle">Magasin expediteur : <?php echo $data_bcne["MAGCOD"]; ?></span></div></td>
	<td width="15%"></td>
 </tr>
	<tr>
	<td><div align="left"><span class="Libelle">Journal de B.C.N : <?php echo $data_bcne["JOUCOD"]; ?></span></div></td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>
    	<div align="left">
        	<span class="Libelle">
    			Date de B.C.N : 
					<?php echo substr($data_bcne['BCNDATE'],6,2).'/'.
					substr($data_bcne['BCNDATE'],4,2).'/'.substr($data_bcne['BCNDATE'],0,4);?>
            </span>
         </div>
    </td>
	<td>&nbsp;</td>
</tr>
<tr>
	<td><div align="left"><span class="Libelle">Service Demandeur : <?php echo $lbsrv; ?></span></div></td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td><div align="left"><span class="Libelle">Statut du BCN : <?php echo $lbetat; ?></span></div></td>
	<td>&nbsp;</td>
</tr>
</table>
</fieldset>
<br><br>
<fieldset>
<table width="90%" align="center">
	<tr>
		<td>
			<table border="0" cellpadding="0" cellspacing="0" align="center" width="100%">
				<tr>
					<td><div id="tbldetail"><?php echo $tbl; ?></div></td>
				</tr>
			</table>
		 </td>
	</tr>				
</table>
</fieldset>
<table width="90%" align="center">
	<tr><td width="100%" align="center" height="50" valign="middle"><img src="../images/bas.gif" width="500" height="4"></td></tr>		
</table>
</body>