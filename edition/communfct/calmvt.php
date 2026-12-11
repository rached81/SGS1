<?php
function add_mvt(&$data_mvt,$mvts)
{
	$data = null;
	if ($data_mvt == null)
		$data = $mvts;
	else
		if($mvts == null)
			$data = $data_mvt;
		else
			$data = array_merge($data_mvt,$mvts);
	$data_mvt = $data;
}
//Récupération de l'environnement de l'utilisateur
function envusr($dbsgs, &$srv, &$prof, &$mag)
{
	$requtil="SELECT A.SUTICOD, A.PROFCOD, B.MAGCOD 
			  FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD 
			  WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
	$stmt = $dbsgs->prepare($requtil);
	$stmt->execute();
	if($row_util = $stmt->fetch()) 
	{
		$srv  = $row_util[0];
		$prof = $row_util[1];
		$mag  = $row_util[2];
	}
	else
	{
		$srv  = 0;
		$prof = 0;
		$mag  = 4610;
	}
	if(($prof >= 25) && ($prof <= 34))
	{
		switch($prof)
		{
			case 25 : 
				$mag = 4610;
				break;
			case 26 : 
				$mag = 1;
				break;
			case 27 : 
				$mag = 2;
				break;
			case 28: 
				$mag = 4620;
				break;
			case 29 : 
				$mag = 4630;
				break;
			case 30 : 
				$mag = 4640;
				break;
			case 31 : 
				$mag = 4650;
				break;
			case 32: 
				$mag = 4660;
				break;
			case 33 : 
				$mag = 4670;
				break;
			case 34 : 
				$mag = 4680;
		}
	}
}

//Etat Actuel du stock
function init_stk($dbsgs,$exe,$mag,$art)
{
	$stkreq = "SELECT STKINIT, STKENT , STKSORT , STKACT 
	           FROM STK WHERE STKEXE = ".$exe." AND ARTCOD = ".$art." AND MAGCOD = ".$mag;
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_stk["STKINIT"] = $row[0]; //STKINIT
		$data_stk["STKENT"]  = $row[1];//BE et BTI
		$data_stk["STKSORT"] = $row[2];//BCN et BTI
		$data_stk["STKACT"]  = $row[3];//BCN et BTI
	}
	return $data_stk;
}

//ENTREES BE
function Cal_BE($dbsgs,$exe,$mag,$art,$tbl)
{
	$mvt = null;
	$i=0;
	$entreq = "SELECT A.BECOD, (B.BEQTE + B.BEQTSP) AS QTE, A.BEDATREC 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = ".$exe." AND B.ARTCOD = ".$art." AND A.MAGCOD = ".$mag;  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if ($tbl == "BE")       $mvt[$i]["TYPE"] = "E Loc";	
		if ($tbl == "BEETR")    $mvt[$i]["TYPE"] = "E Etr";	
		if ($tbl == "BEMARCHE") $mvt[$i]["TYPE"] = "E Mar";
		$mvt[$i]["NAT"]    = 1;
		$mvt[$i]["CODE"]   = $row[0]."/".$exe;
		$mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["QTE"]    = $row[1];
		$mvt[$i]["DATE"]   = $row[2];
		$mvt[$i]["STK"]    = 0;
		$i++;	
	}
	return $mvt;
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,$exe,$mag,$art,$nature)
{
	$mvt = null;
	$i=0;
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDEM = ".$mag;
		$type = "E Trs";
		$nat = 1;
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.MAGDES = ".$mag;
		$type = "S Trs";
		$nat = 2;
	}
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT A.BTICOD, B.BTIQREC, A.BTIDATE, A.MAGDEM 
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = ".$exe."  AND ".$condition_magasin." AND B.ARTCOD = ".$art." AND B.ETBONCOD = 14";   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["TYPE"] = $type;	
		$mvt[$i]["NAT"] = $nat;
		$mvt[$i]["CODE"] = $row[0]."/".$exe;
		$mvt[$i]["QTE"] = $row[1];
		$mvt[$i]["DATE"] = $row[2];
		if($type == 2) $mvt[$i]["MAGDEM"] = $row[3];
		else $mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["STK"] = 0;
		$i++;	
	}
	return $mvt;
}

function Cal_BTR($dbsgs,$exe,$mag,$art,$nature)
{
	$mvt = null;
	$i=0;
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDES = ".$mag;
		$type = "E Btr";
		$nat = 1;
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.BTRMAG = ".$mag;
		$type = "S Btr";
		$nat = 2;
	} 
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT A.BTRCOD, B.QTERREC, A.BTRDATE, A.BTRMAG 
			   FROM BTRE A LEFT JOIN BTRD B ON A.BTRCOD = B.BTRCOD AND A.BTREXE = B.BTREXE 
			   WHERE A.BTREXE = ".$exe."  AND ".$condition_magasin." AND B.ARTCOD = ".$art." AND A.ETATCOD = 15";   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["TYPE"] = $type;	
		$mvt[$i]["NAT"] = $nat;
		$mvt[$i]["CODE"] = $row[0]."/".$exe;
		$mvt[$i]["QTE"] = $row[1];
		$mvt[$i]["DATE"] = $row[2];
		if($type == 2) $mvt[$i]["BTRMAG"] = $row[3];
		else $mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["STK"] = 0;
		$i++;	
	}
	return $mvt;
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,$exe,$mag,$art,$nature)
{
	$mvt = null;
	$i=0;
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
	$sortreq = "SELECT A.BCNCOD, B.BCNQLIV, A.BCNDATE  
				FROM ".$tble." A LEFT JOIN ".$tbld." B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = ".$exe." AND A.MAGCOD = ".$mag." AND B.ARTCOD = ".$art." AND B.ETBONCOD = 8";    		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["TYPE"] = "S Cons";	
		$mvt[$i]["NAT"] = "2";
		$mvt[$i]["CODE"] = $row[0]."/".$exe;
		$mvt[$i]["QTE"] = $row[1];
		$mvt[$i]["DATE"] = $row[2];
		$mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["STK"] = 0;
		$i++;	
	}
	return $mvt;
}

function Bcn_BR($dbsgs,$exe,$mag,$bcncod)
{
	$bcnreq = "SELECT * FROM BCNEB 
	           WHERE BCNCOD = $bcncod AND BCNEXE = $exe AND MAGCOD = $mag AND ETBONCOD = 8";
	$stmt = $dbsgs->prepare($bcnreq);
	$stmt->execute();
	if ($row = $stmt->fetch())
		return true;
	else
		return false;
}

//BR (Bon de retour)
function Cal_BR($dbsgs,$exe,$mag,$art)
{
	$mvt = null;
	$brreq = "SELECT A.BRCOD, B.QTERET, A.BRDATE 
				FROM BRE A LEFT JOIN BRD B ON A.BRCOD = B.BRCOD AND A.BREXE = B.BREXE
				WHERE A.BREXE = $exe  AND B.ARTCOD = $art";    		
	$stmt = $dbsgs->prepare($brreq);
	$stmt->execute();
	$i = 0;
	while($row = $stmt->fetch())
	{
		if(Bcn_BR($dbsgs,$exe,$mag,$row[0]))
		{
			$mvt[$i]["TYPE"] = "Retour";	
			$mvt[$i]["NAT"] = "3";
			$mvt[$i]["CODE"] = $row[0]."/".$exe;
			$mvt[$i]["QTE"] = $row[1];
			$mvt[$i]["DATE"] = $row[2];
			$mvt[$i]["MAGDEM"] = "";
			$mvt[$i]["STK"] = 0;
			$i++;	
		}
	}
	return $mvt;
}
function qte_after_mvt(&$data_mvt,$qte_init)
{
	foreach ($data_mvt as $key => $row) 
		$mvt_date[$key] = $row["DATE"];

	// Trie les données par volume décroissant, edition croissant
	// Ajoute $data en tant que dernier paramètre, pour trier par la clé commune
	array_multisort($mvt_date, SORT_ASC,&$data_mvt);
	//$data_mvt = trie_tableau($data_mvt, "DATE");
	if($data_mvt[0]["NAT"] == 1 )
		$data_mvt[0]["STK"] = $qte_init + $data_mvt[0]["QTE"];
	if($data_mvt[0]["NAT"] == 2 )
		$data_mvt[0]["STK"] = $qte_init - $data_mvt[0]["QTE"];  
	if($data_mvt[0]["NAT"] == 3 )
		$data_mvt[0]["STK"] = $qte_init + $data_mvt[0]["QTE"];
	for($i=1; $i<sizeof($data_mvt); $i++)
	{
		if($data_mvt[$i]["NAT"] == 1 )
			$data_mvt[$i]["STK"] = $data_mvt[$i-1]["STK"] + $data_mvt[$i]["QTE"];
		if($data_mvt[$i]["NAT"] == 2 )
			$data_mvt[$i]["STK"] = $data_mvt[$i-1]["STK"] - $data_mvt[$i]["QTE"];
		if($data_mvt[$i]["NAT"] == 3 )
			$data_mvt[$i]["STK"] = $data_mvt[$i-1]["STK"] + $data_mvt[$i]["QTE"];
	}
	print_r ($data_mvt[$i]); 
}
?>
