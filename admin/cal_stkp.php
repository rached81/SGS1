<?php
//calcul stock final physique � partir de l'inventaire et des mvts apr�s la date de l'inventaire
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;
function cal_stk_p($exe, $mag,$dbsgs)
{                       	
	$stkreq = "SELECT ARTART, ARTQTE, (ARTAAI * 10000 + ARTMMI * 100 + ARTJJI) 
	           FROM INVART$exe 
			   WHERE ARTMAG = $mag AND (ARTJJI + ARTMMI + ARTAAI) > 0";
	echo $stkreq;
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$dbsgs->exec("UPDATE STKP SET STKINIT = ".$row[1].", STKDINIT = '".$row[2]."'
					  WHERE ARTCOD = ".$row[0]. " AND STKEXE = $exe AND MAGCOD = $mag");
	}
	
	$stkreq = "SELECT ARTCOD, STKPHY, INVDATE 
	           FROM INVENT 
			   WHERE INVEXE = $exe AND MAGCOD = $mag";
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$dbsgs->exec("UPDATE STKP SET STKINIT = ".$row[1].", STKDINIT = '".$row[2]."'
			          WHERE ARTCOD = ".$row[0]. " AND STKEXE = $exe AND MAGCOD = $mag");
	}
}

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
	
	$stkreq = "SELECT ARTCOD, STKINIT, STKDINIT
		       FROM STKP
			   WHERE STKEXE = $exe AND MAGCOD = $mag AND STKDINIT > 0
			   ORDER BY ARTCOD";
	echo $stkreq;		   
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$data_stk[$i]["ARTCOD"] = $row[0]; //ARTCOD
		$data_stk[$i]["STKINIT"] = $row[1]; //STKINIT
		$data_stk[$i]["STKDINIT"] = $row[2] ; //DATE INVENTAIRE
		$data_stk[$i]["QTEENT"] = 0;//BE et BTI et BR
		$data_stk[$i]["QTESORT"] = 0;//BCN et BTI
		$i++;
	}
	return $i;
}


//ENTREES BE
function Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,$tbl)
{
	$entreq = "SELECT SUM(B.BEQTE + B.BEQTSP) 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEDATREC > '".$data_stk[$i]["STKDINIT"]."' 
			   AND A.BEEXE = $exe 
			   AND A.MAGCOD = $mag 
			   AND B.ARTCOD = ".$data_stk[$i]["ARTCOD"];  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i]["QTEENT"] = $data_stk[$i]["QTEENT"] + $row[0];
}

//BTI ($nature = "E" --> Entr�es ; "S" --> Sortie)
function Cal_BTI($i,$dbsgs,&$data_stk,$exe,$mag,$nature)
{
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDEM = $mag";
		$champ = "QTEENT";
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.MAGDES = $mag";
		$champ = "QTESORT";
	}
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT SUM(B.BTIQREC)
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIDATE > '".$data_stk[$i]["STKDINIT"]."' 
			   AND  A.BTIEXE = $exe  
			   AND $condition_magasin 
			   AND B.ETBONCOD = 14
			   AND B.ARTCOD = ".$data_stk[$i]["ARTCOD"];
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i][$champ] = $data_stk[$i][$champ] + $row[0];
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,$nature)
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
				WHERE A.BCNDATE > '".$data_stk[$i]["STKDINIT"]."' 
				AND A.BCNEXE = $exe 
				AND A.MAGCOD = $mag 
				AND B.ARTCOD = ".$data_stk[$i]["ARTCOD"]." 
				AND B.ETBONCOD = 8";   		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i]["QTESORT"] = $data_stk[$i]["QTESORT"] + $row[0];
}

//BR (Bon de retour)
function Cal_BR($i,$dbsgs,&$data_stk,$exe,$mag)
{
	$mvt = null;
	$brreq = "SELECT SUM(QTERET)
	          FROM BRD A LEFT JOIN BCNEB B ON BRCOD = BCNCOD AND BREXE = BCNEXE
	          WHERE B.BCNDATE > '".$data_stk[$i]["STKDINIT"]."' 
			  AND A.BREXE = $exe 
			  AND B.MAGCOD = $mag 
			  AND A.ARTCOD = ".$data_stk[$i]["ARTCOD"];    		
	$stmt = $dbsgs->prepare($brreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i]["QTEENT"] += $row[0];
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
<form name="frm" id="frm" action="" method="post">
<table width="80%" align="center">
	<tr>
		<td width="30%"><div align="right"><span class="Libelle">Magasin</span></div></td>
        <td width="30%"><input type="text" name="mag" size="4" value=""/></td>
        <td width="40%"><input type="submit" value="Lancer la mise &agrave; jour" /></td>
     </tr>
</table>
</form>
<?php
//Access � la page pour la 1ere fois
if(isset($_POST["mag"]))
{
	$mag = $_POST["mag"];
	$exe = $_SESSION["exe"];
	cal_stk_p($exe, $mag, $dbsgs);
	//INITIALISATION DU TABLEAU DES STOCKS
	$nb_art = init_stk($dbsgs,&$data_stk,$exe,$mag);
	for($i=0;$i<$nb_art;$i++)
	{
		//Cal_BR($i,$dbsgs,&$data_stk,$exe,$mag);
		//ENTREES BE
		//BE (LOCAL)
		Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,"BE");
		
		//BEETR (ETRANGER)
		Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,"BEETR");
		//BEMARCHE (MARCHE)
		Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,"BEMARCHE");
		//BTI (ENTREES)
		Cal_BTI($i,$dbsgs,&$data_stk,$exe,$mag,"E");
		
		//SORTIES 
		//BCN FERREE :
		Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,"F");
		//BCN BUS :
		Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,"B");
		//BCN HABILLEMENT :
		Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,"H");
		//BTI (SORTIE) :
		Cal_BTI($i,$dbsgs,&$data_stk,$exe,$mag,"S");
	}
	//CORRECTION STOCK
	try 
		{  
			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$dbsgs->beginTransaction();
			for($i=0; $i< $nb_art;$i++)
			{ 
				$qteact = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
				$correq = "UPDATE STKP SET 
				                STKENT  = ".number_format($data_stk[$i]["QTEENT"], 3, ".", "").", 
								STKSORT = ".number_format($data_stk[$i]["QTESORT"], 3, ".", "").", 
								STKACT  = ".number_format($qteact, 3, ".", "").
						  " WHERE MAGCOD = $mag AND ARTCOD = ".$data_stk[$i]["ARTCOD"]." 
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