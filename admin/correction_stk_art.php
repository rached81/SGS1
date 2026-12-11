<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;
//INITIALISATION DU TABLEAU DES STOCKS
function init_stk($dbsgs,&$data_stk,$exe,$mag,$art)
{
	$stkreq = "SELECT STKINIT FROM STK WHERE STKEXE = ".$exe." AND ARTCOD = ".$art." AND MAGCOD = ".$mag." ORDER BY ARTCOD";
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_stk["STKINIT"] = $row[0]; //STKINIT
		$data_stk["QTEENT"] = 0;//BE et BTI
		$data_stk["QTESORT"] = 0;//BCN et BTI
	}
	return 1;
}

//ENTREES BE
function Cal_BE($dbsgs,&$data_stk,$exe,$mag,$art,$tbl)
{
	$entreq = "SELECT SUM(B.BEQTE + B.BEQTSP) 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = ".$exe." AND B.ARTCOD = ".$art." AND A.MAGCOD = ".$mag;  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
			$data_stk["QTEENT"] += $row[0];
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$art,$nature)
{
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDEM = ".$mag;
		$champ = "QTEENT";
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.MAGDES = ".$mag;
		$champ = "QTESORT";
	}
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT SUM(B.BTIQREC)
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = ".$exe."  AND ".$condition_magasin." AND B.ARTCOD = ".$art." AND B.ETBONCOD = 14";   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$champ] += $row[0];
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$art,$nature)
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
				FROM ".$tble." A LEFT JOIN ".$tbld." B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = ".$exe." AND A.MAGCOD = ".$mag." AND B.ARTCOD = ".$art." AND B.ETBONCOD = 8";    		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk["QTESORT"] += $row[0];
}

//BR (Bon de retour)
function Cal_BR($dbsgs,&$data_stk,$exe,$mag,$art)
{
	$mvt = null;
	$brreq = "SELECT SUM(A.QTERET) 
			  FROM BRD A LEFT JOIN BCNEB B ON A.BRCOD = B.BCNCOD AND A.BREXE = B.BCNEXE
			  WHERE A.BREXE = $exe AND B.MAGCOD = $mag AND A.ARTCOD = $art";
	echo $brreq;
	$stmt = $dbsgs->prepare($brreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk["QTEENT"] += $row[0];
}
?>
<head>
<title>Correction du stock par magasin & article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
		</style>
</head>
<body>
<p>
<div align="center" class="Titre_bleu">Correction du stock par magasin & article</div></p>
<form name="frm" id="frm" action="" method="GET">
<table width="50%" align="center">
	<tr>
		<td width="20%"><div align="right"><span class="Libelle">Magasin</span></div></td>
        <td width="20%"><input type="text" name="mag" size="4" value=""/></td>
        <td width="20%"><div align="right"><span class="Libelle">Article</span></div></td>
        <td width="20%"><input type="text" name="art" size="8" value=""/></td>
        <td width="20%"><input type="submit" value="Lancer la Correction" /></td>
     </tr>
</table>
</form>
<?php
//Access à la page pour la 1ere fois
if(isset($_GET["mag"]))
{
	$mag = $_GET["mag"];
	$art = $_GET["art"];
	$exe = $_SESSION['exe'];

	//INITIALISATION DU TABLEAU DES STOCKS
	init_stk($dbsgs,&$data_stk,$exe,$mag,$art);
	
	//ENTREES BE
	//BE (LOCAL)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$art,"BE");
	//BEETR (ETRANGER)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$art,"BEETR");
	//BEMARCHE (MARCHE)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$art,"BEMARCHE");
	//BTI (ENTREES)
	Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$art,"E");
	
	//SORTIES 
	//BCN FERREE :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$art,"F");
	//BCN BUS :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$art,"B");
	//BCN HABILLEMENT :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$art,"H");
	//BTI (SORTIE) :
	Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$art,"S");
	//BR (Bon de Retour)
	Cal_BR($dbsgs,&$data_stk,$exe,$mag,$art);
	//CORRECTION STOCK
	try 
		{  
			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$dbsgs->beginTransaction();
			$qteact = $data_stk["STKINIT"] + $data_stk["QTEENT"] - $data_stk["QTESORT"];
			$correq = "UPDATE STK SET STKENT  = ".number_format($data_stk["QTEENT"], 3, ".", "").
								  " , STKSORT = ".number_format($data_stk["QTESORT"], 3, ".", "").
								  " , STKACT  = ".number_format($qteact, 3, ".", "").
					  " WHERE MAGCOD = ".$mag." AND ARTCOD = ".$art." AND STKEXE = ".$exe;
			$dbsgs->exec($correq);
			print_r($data_stk);
			echo "<br>";
			$dbsgs->commit();
			echo " Article Corrig&eacut; avec succ&egrave;s";
		}
	catch (Exception $e) 
		{
			$dbsgs->rollBack();
			print_r($data_stk);
			echo "<br>Erreur de Correction : " . $e->getMessage();
		}
}
?>
</body>