<?php
session_start();
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
require_once("./classes/bre.php");
require_once("./classes/brd.php");
$tbl = "";
$dbsgs = new PDO("odbc:ODBCSGS", "ABO17278", "ABO");
envusr($dbsgs,$srv,$prof,$mag);
ob_start();
$content = ob_get_clean();
function qte_ret($seq,$brds){
	foreach ($brds as $brd) 
		{
			if ($brd->brseq == $seq)
			return $brd->qteret;
  		}
		
	return 0;
	
}
//Récupération des données BCN à partir de la BDD (version pour impression)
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
	$bredao = new BreDao();
	$brddao = new BrdDao();
	if($row = $stmt->fetch()) 
	{
		$bre = $bredao->findById($row[0],$row[1]);
		$brds = $brddao->findByCond(array("BRCOD","BREXE"), array($row[0],$row[1]));
		$data_bcne["BCNCOD"]   = $row[0]; //BCNCOD
		$data_bcne["BCNEXE"]   = $row[1]; //BCNEXE
		$data_bcne["MAGCOD"]   = $row[2]; //MAGCOD
		$data_bcne["BCNDATE"]  = $bre->brdate; //BRDATE
		$data_bcne["ETBONCOD"] = $row[4]; //ETBONCOD
		$data_bcne["JOUCOD"]   = $row[5]; //JOUCOD
		$data_bcne["JOUEXE"]   = $row[6]; //JOUEXE
		$data_bcne["SUTICOD"]  = $row[7]; //SUTICOD
		$data_bcne["BCNDBLI"]  = $row[8]; //BCNDBLI
		$data_bcne["BCNDVAL"]  = $row[9]; //BCNDVAL
		$data_bcne["BM"]       = $row[10]; //BM
		recuper_db_bcnd($data_bcnd, $dbsgs, $data_bcne["BCNCOD"], $data_bcne["BCNEXE"],$row[7],$type);
		$tbl = aff_tbl_bcnd2($data_bcnd,$brds);
		return 1;
	}
	else return 0;
}

//Affichage du tableau des détails BCN
function aff_tbl_bcnd2($data_bcnd,$brds)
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
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. livrée").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. Retourné").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>U.D</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
	
		for($i=0; $i<sizeof($data_bcnd); $i++)
		{
						
			$data_bcnd[$i]["BCNQDEM"] = qte_ret($data_bcnd[$i]["BCNSEQ"],$brds);
			$str_lig = $str_lig.
			'<tr>
				<td width="10%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.$data_bcnd[$i]["ARTCOD"].'</span></td> 
				<td width="40%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["ARTLIB"]).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQLIV"], 2, ",", " ").'</span></td>
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQDEM"], 2, ",", " ").'</span></td>
				<td width="10%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["LBARTUD"]).'</span></td>
				<td width="10%" align="left"><span class="Libelle">'.$data_bcnd[$i]["AFF"].'</span></td>
			</tr>';
			$qtetotd  +=  $data_bcnd[$i]["BCNQLIV"];
			$qtetotl  +=  $data_bcnd[$i]["BCNQDEM"];
			
				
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
unset($_SESSION['data_bcne']);
unset($_SESSION['data_bcnd']);
if (recuper_db_bcn2($data_bcne, $data_bcnd, $dbsgs, $tbl) > 0)
{
	$_SESSION['data_bcne'] = $data_bcne;
	$_SESSION['data_bcnd'] = $data_bcnd;
	$reqsrv="SELECT SUTICOD, SUTILIB FROM SVCBUS WHERE SUTICOD = ".$data_bcne["SUTICOD"];
	$stmt = $dbsgs->prepare($reqsrv);
	$stmt->execute();
	if($row_srv = $stmt->fetch())
		$lbsrv = $row_srv[0].' - '.$row_srv[1];
	else
		$lbsrv = "Ind&eacute;fini";
	if ($data_bcne["MAGCOD"] != $mag)
		$content = '------ BCN Inexistant dans la base ------';
	else
	$content =  '<p>
<fieldset style="width=100%">
<table width="100%" align="center">
<tr>
    <td width="23%"><div align="left"><span class="Libelle">Num&eacute;ro de  B.R : '.$data_bcne['BCNCOD'].'</span></div></td>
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
	<td><div align="left"><span class="Libelle">Date de B.R: '.substr($data_bcne['BCNDATE'],6,2).'/'.substr($data_bcne['BCNDATE'],4,2).'/'.substr($data_bcne['BCNDATE'],0,4).'</span></div></td>
	<td></td>
	</tr>
	<tr>
	  <td><div align="left"><span class="Libelle">Service Demandeur : '.$lbsrv.'</span></div></td>
	<td></td>
	<td>&nbsp;</td>
	<td><div align="left"><span class="Libelle">Date de validation B.C.N : '.substr($data_bcne['BCNDVAL'],6,2).'/'.substr($data_bcne['BCNDVAL'],4,2).'/'.substr($data_bcne['BCNDVAL'],0,4).'</span></div></td>	 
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
</fieldset>';
}
else
	$content = '------ BR inexistant Inexistant dans la base ------';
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
</script>
</head>
<body>
<p><div align="center" class="Titre_bleu">Bon de retour</div></p>
<?php echo $content;?>
</body>
