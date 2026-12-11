<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;
function index_data_stk($art,$nb_art,$data_stk)
{
	for($i=0; $i<= $nb_art;$i++)
		if ($art == $data_stk[$i]["ARTCOD"])
			return $i;
	return -1;	
}

//INITIALISATION DU TABLEAU DES STOCKS
function init_stk($dbsgs,&$data_stk,$exe,$mag)
{
	$stkreq = "SELECT ARTCOD, STKINIT FROM STK WHERE STKEXE = $exe AND MAGCOD = $mag ORDER BY ARTCOD";
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$data_stk[$i]["ARTCOD"] = $row[0]; //ARTCOD
		$data_stk[$i]["STKINIT"] = $row[1]; //STKINIT
		$data_stk[$i]["QTEENT"] = 0;//BE et BTI
		$data_stk[$i]["QTESORT"] = 0;//BCN et BTI
		$i++;
	}
	return $i - 1;
}

//ENTREES BE
function Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,$tbl)
{
	//SELECT B.ARTCOD, SUM(B.BEQTE + B.BEQTSP - B.BEQTANOM) ancienne version
	$entreq = "SELECT B.ARTCOD, SUM(B.BEQTE + B.BEQTSP) 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = $exe AND A.MAGCOD = $mag
			   GROUP BY B.ARTCOD
			   ORDER BY B.ARTCOD";  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)
			$data_stk[$i]["QTEENT"] = $data_stk[$i]["QTEENT"] + $row[1];
	}
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$nb_art,$nature)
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
	$entreq = "SELECT B.ARTCOD, SUM(B.BTIQREC)
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = $exe AND $condition_magasin AND B.ETBONCOD = 14
			   GROUP BY B.ARTCOD
			   ORDER BY B.ARTCOD";   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)
			$data_stk[$i][$champ] = $data_stk[$i][$champ] + $row[1];
	}
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,$nature)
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
	$sortreq = "SELECT B.ARTCOD, SUM(B.BCNQLIV) 
				FROM ".$tble." A LEFT JOIN ".$tbld." B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = $exe AND A.MAGCOD = $mag AND  B.ETBONCOD = 8
				GROUP BY B.ARTCOD
			   	ORDER BY B.ARTCOD";    		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)
			$data_stk[$i]["QTESORT"] = $data_stk[$i]["QTESORT"] + $row[1];
		$i++;
	}
}

//BR (Bon de retour)
function Cal_BR($dbsgs,&$data_stk,$exe,$mag,$nb_art)
{
	$mvt = null;
	$brreq = "SELECT A.ARTCOD, SUM(A.QTERET) 
			  FROM BRD A LEFT JOIN BCNEB B ON A.BRCOD = B.BCNCOD AND A.BREXE = B.BCNEXE
			  WHERE A.BREXE = $exe AND B.MAGCOD = $mag
			  GROUP BY A.ARTCOD
			  ORDER BY A.ARTCOD";
	echo $brreq;
	$stmt = $dbsgs->prepare($brreq);
	$stmt->execute();
	$i = 0;
	while($row = $stmt->fetch())
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)	$data_stk[$i]["QTEENT"] = $data_stk[$i]["QTEENT"] + $row[1];
		$i++;	
	}
}
?>
<head>
<title>Correction du stock par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
		</style>
</head>
<body>
<p>
<div align="center" class="Titre_bleu">Correction du stock par magsin</div></p>
<form name="frm" id="frm" action="" method="GET">
<table width="80%" align="center">
	<tr>
		<td width="30%"><div align="right"><span class="Libelle">Magasin</span></div></td>
        <td width="30%"><input type="text" name="mag" size="4" value=""/></td>
        <td width="40%"><input type="submit" value="Lancer la mise &agrave; jour" /></td>
     </tr>
</table>
</form>
<?php
//Access à la page pour la 1ere fois
if(isset($_GET["mag"]))
{
	$mag = $_GET["mag"];
	$exe = $_SESSION['exe'];

	//INITIALISATION DU TABLEAU DES STOCKS
	$nb_art = init_stk($dbsgs,&$data_stk,$exe,$mag);
	
	//ENTREES BE
	//BE (LOCAL)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,"BE");
	//BEETR (ETRANGER)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,"BEETR");
	//BEMARCHE (MARCHE)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,"BEMARCHE");
	//BTI (ENTREES)
	Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$nb_art,"E");
	
	//SORTIES 
	//BCN FERREE :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,"F");
	//BCN BUS :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,"B");
	//BCN HABILLEMENT :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,"H");
	//BTI (SORTIE) :
	Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$nb_art,"S");
	//Bon de retour
	Cal_BR($dbsgs,&$data_stk,$exe,$mag,$nb_art);
	//CORRECTION STOCK
	try 
		{  
			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$dbsgs->beginTransaction();
			for($i=0; $i< $nb_art;$i++)
			{
				$qteact = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
				$correq = "UPDATE STK SET STKENT  = ".number_format($data_stk[$i]["QTEENT"], 3, ".", "").
									  " , STKSORT = ".number_format($data_stk[$i]["QTESORT"], 3, ".", "").
									  " , STKACT  = ".number_format($qteact, 3, ".", "").
						  " WHERE MAGCOD = $mag 
						    AND ARTCOD = ".$data_stk[$i]["ARTCOD"]." 
							AND STKEXE = $exe";
				$dbsgs->exec($correq);
				echo ($i+1)."- ";
				print_r($data_stk[$i]);
				echo "<br>";
			}
			$dbsgs->commit();
			echo $nb_art." Article sont Corrig&eacut;s avec succ&egrave;s";
		}
	catch (Exception $e) 
		{
			$dbsgs->rollBack();
			echo($i.":".$correq);
			print_r($data_stk[$i]);
			echo "Erreur de Correction : " . $e->getMessage();
		}
}
?>
</body>