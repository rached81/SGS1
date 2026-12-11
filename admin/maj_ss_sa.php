<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_cons = null;
//INITIALISATION DU TABLEAU DES STOCKS
function init_cons($dbsgs,&$data_cons)
{
	
	$artreq = "SELECT ARTCOD, ARTCMOY, ARTSS, ARTDS, ARTSA, ARTDL FROM ART WHERE 1 = 1";
	if ($_POST["art"] > 0)
		$artreq.= " AND ARTCOD = ".$_POST["art"];
	if ($_POST["grp"] > 0)
		$artreq.= " AND DIGITS(ARTCOD) LIKE '".$_POST["grp"]."%'";
	//echo $artreq;		   
	$stmt = $dbsgs->prepare($artreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$data_cons[$i]["ARTCOD"]  = $row[0]; //ARTCOD
		$data_cons[$i]["ARTCMOY"] = $row[1]; //ARTCMOY consom. moyenne
		$data_cons[$i]["ARTSS"]   = $row[2] ; //ARTSS Stock sécurité
		$data_cons[$i]["ARTDS"]   = $row[3] ; //ARTDS delai de sécurité
		$data_cons[$i]["ARTSA"]   = $row[4] ; //ARTSA stock alert
		$data_cons[$i]["ARTDL"]   = $row[5] ; //ARTDL delai de livraison 
		$i++;
	}
	return $i;
}
function cal_periode($nbmois, &$dsup, &$dinf)
{                       	
	$dsup = date("Ymd");
	$dinf = date_create($dsup);
	date_sub($dinf, date_interval_create_from_date_string("$nbmois months"));
    $dinf = date_format($dinf, 'Ymd');
	echo $dsup."<br>".$dinf;
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($i,$dbsgs,&$data_cons,$dsup,$dinf,$nature)
{
	
	$tble = "";
	$tbld = "";
	if ($nature == "F")
	{
		$tble = "BCNE";
		$tbld = "BCND";
	}
	if($nature == "B")
	{
		$tble = "BCNEB";
		$tbld = "BCNDB";
	}
	if($nature == "H")
	{
		$tble = "BCNHABE";
		$tbld = "BCNHABD";
	}
	if($tble == "")	return 0;
	$sortreq = "SELECT SUM(B.BCNQLIV) 
				FROM $tble A LEFT JOIN $tbld B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNDATE BETWEEN  '$dinf' AND '$dsup' 
				AND B.ARTCOD = ".$data_cons[$i]["ARTCOD"]." 
				AND B.ETBONCOD = 8";   		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_cons[$i]["ARTCMOY"] += $row[0];
}
?>
<head>
<title>MAJ SS et SA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">@import "../css/mm_style.css";</style>
</head>
<body>
<p>
<div align="center" class="Titre_bleu">Mise &agrave; jour du stock d'alerte et de s&eacute;curit&eacute;</div></p>
<form name="frm" id="frm" action="" method="post">
<table width="80%" align="center">
	<tr>
		<td width="50%"><div align="right"><span class="Libelle">Groupe d'articles</span></div></td>
        <td width="50%"><input type="text" name="grp" size="2" value=""/></td>
    </tr>
    <tr>
        <td width="50%"><div align="right"><span class="Libelle">Articles</span></div></td>
        <td width="50%"><input type="text" name="art" size="8" value=""/></td>
     </tr>
     <tr>
		<td width="50%"><div align="right"><span class="Libelle">P&eacute;riode de calcul de la moyenne</span></div></td>
        <td width="50%"><div align="left"><span class="Libelle"><input type="text" name="nbmois" size="2" value=""/>(en nombre de mois)</span></div></td>
     </tr>
     <tr>
		<td align="center" width="100%" colspan="2"><input type="submit" value="Lancer la mise &agrave; jour" /></td>
     </tr>
</table>
</form>
<?php
//Access à la page pour la 1ere fois
if(isset($_POST["nbmois"]))
{
	$exe = $_SESSION["exe"];
	$nbmois = $_POST["nbmois"];
	//INITIALISATION DU TABLEAU DES MOY CONSOOMATIONS PAR ARTICLE
	$nb_art = init_cons($dbsgs,&$data_cons);
	cal_periode($nbmois, &$dsup, &$dinf);
	for($i=0;$i<$nb_art;$i++)
	{
		//BCN FERREE :
		Cal_BCN($i,$dbsgs,&$data_cons,$dsup,$dinf,"F");
		//BCN BUS :
		Cal_BCN($i,$dbsgs,&$data_cons,$dsup,$dinf,"B");
		//BCN HABILLEMENT :
		Cal_BCN($i,$dbsgs,&$data_cons,$dsup,$dinf,"H");
		$data_cons[$i]["ARTCMOY"] =  $data_cons[$i]["ARTCMOY"] / $nbmois;
		$ss = $data_cons[$i]["ARTCMOY"] * $data_cons[$i]["ARTDS"] / 30 ;
		$sa = $ss + ($data_cons[$i]["ARTDL"] *  $data_cons[$i]["ARTCMOY"]);
		$correq = "UPDATE ART SET ARTSS = ".number_format($ss, 3, ".", "").",
		                          ARTSA = ".number_format($sa, 3, ".", "").		                
				  " WHERE ARTCOD  = ".$data_cons[$i]["ARTCOD"];
		//$dbsgs->exec($correq);
		echo ($i+1)."- ";
		print_r($data_cons[$i]);
		echo "<br>$correq<br>";
	}	
}
?>
</body>