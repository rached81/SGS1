<?php
header('Content-Type: text/xml');  
session_start();
$grp_interdit_srv = array(2,17,96);
$grp_interdit_prc = array(17);
$grp_interdit_cpt = array(24,17,27,67,68);
$grp_interdit_srv_hab = array(2,96,24,27,67,68); 
//Validation d'un N° BM
function validate_bm($bm)
{
	$data_bcne = $_SESSION['data_bcne'];
	if(empty($bm)) 
	{
			echo "<Msg1>Numero BM est obligatoire</Msg1>\n";
			echo "<couleur1>#FF0000</couleur1>";
			return 1;
	}
	if($bm<= 0) 
	{
			echo "<Msg1>Numero BM doit etre > 0 </Msg1>\n";
			echo "<couleur1>#FF0000</couleur1>";
			return 1;
	}
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT * FROM NBM WHERE BM = ".$bm." AND MAGCOD = ".$data_bcne["MAGCOD"] ; 
	if ($data_bcne["BCNCOD"] > 0 )
		$req = $req. " AND BCNCOD <> ".$data_bcne["BCNCOD"];
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
	{
		$url = "<br><a href='./cons_bcn_bus.php?bcncod=".$row[2]."' target='_blank'>visualiser</a>";
		echo "<Msg1>Demande de BCN deja saisie".htmlentities($url)."</Msg1>\n";
		echo "<couleur1>#FF0000</couleur1>\n";
		return 1;
			
	}
	echo "<Msg1>0</Msg1>\n";
	echo "<couleur1>#FFFFFF</couleur1>\n";
	return 0;
}
//Ajout d'un nouveau article dans la liste des détails BCN
function add_art($artcod,$qte)
{
	echo "<err1>".validate_art($artcod)."</err1>\n";
	echo "<err2>".validate_qte($qte)."</err2>\n";
}

//Validation du groupe d'articles (les groupes qui sont interdit pour un type de BCN)
function valide_grp_art($lst_grp,$artcod)
{
	$array_art = str_split($artcod);
	if (sizeof($array_art) >= 8)
		$grp = $array_art[0].$array_art[1];
	else
		$grp = $array_art[0];
	for($i=0; $i< sizeof($lst_grp); $i++)
		if ($grp == $lst_grp[$i])
			return false;
	return true;	
		
}

//Validation double saisie d'article dans la même  BCN - cas du service
function is_double_art_srv($artcod,$m)
{
	
	//$str_artcod = substr($artcod,0, lenght($artcod) -1).'/'.substr($artcod, lenght($artcod), 1);
	//echo $str_artcod;
	$data_bcnd = $_SESSION['data_bcnd'];
	$ligne = 0;
	if ($m == 0)
	{
		while (isset($data_bcnd[$ligne]))
		{
			if ($artcod  == $data_bcnd[$ligne]["ARTCOD"])
			{
				echo "<Msg1>Article ".$artcod." deja saisie</Msg1>\n";
				echo "<couleur1>#FF0000</couleur1>";
				return 1;
			}
			$ligne ++;
		}
	}
	return 0;
}
//Validation double saisie d'article dans la même  BCN - cas du parc
function is_double_art_prc($artcod,$nbus,$m)
{
	if(!empty($nbus) && ($m==0))
	{
		$data_bcnd = $_SESSION['data_bcnd'];
		$ligne = 0;
		while (isset($data_bcnd[$ligne]))
		{
			$nbbus = substr($data_bcnd[$ligne]["AFF"],4,4);
			if (($artcod == $data_bcnd[$ligne]["ARTCOD"]) && ($nbbus == $nbus))
			{
				echo "<Msg1>Article ".$artcod." deja saisie</Msg1>\n";
				echo "<couleur1>#FF0000</couleur1>";
				return 1;
			}
			$ligne ++;
		}
	}
	return 0;
}

function is_double_art_cpt($artcod,$ncpt,$m)
{
	if(!empty($ncpt) && ($m==0))
	{
		$data_bcnd = $_SESSION['data_bcnd'];
		$ligne = 0;
		while (isset($data_bcnd[$ligne]))
		{
			$nbcpt = substr($data_bcnd[$ligne]["AFF"],0,3).substr($data_bcnd[$ligne]["AFF"],4);
			if (($artcod == $data_bcnd[$ligne]["ARTCOD"]) && (strcasecmp(trim($nbcpt),trim($ncpt)) == 0))
			{
				echo "<Msg1>Article ".$artcod." deja saisie</Msg1>\n";
				echo "<couleur1>#FF0000</couleur1>";
				return 1;
			}
			$ligne ++;
		}
	}
	return 0;
}

//Validation d'un code article
function validate_art($artcod,$m,$nbus,$type,$lst_grp)
{
	if(empty($artcod)) 
	{
			echo "<Msg1>Le code article est obligatoire</Msg1>\n";
			echo "<couleur1>#FF0000</couleur1>";
			return 1;
	}
	
	if(!(valide_grp_art($lst_grp,$artcod))) 
	{
			echo "<Msg1>Article non autorisé</Msg1>\n";
			echo "<couleur1>#FF0000</couleur1>";
			return 1;
	}
	
	if ($type == "cpt")
		if(is_double_art_cpt($artcod,$nbus,$m) > 0)
			return 1;
	if ($type == "bus")
		if(is_double_art_prc($artcod,$nbus,$m) > 0)
			return 1;
	if ($type == "srv")
		if(is_double_art_srv($artcod,$m) > 0)
			return 1;
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT b.UDLIB, b.UDTAILLE, a.ARTLIB FROM ART a JOIN UDIST b  ON a.UDCOD = b.UDCOD WHERE a.ARTCOD = ".$artcod;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		echo "<Msg1>".$row[2]." ------> U.D : ".$row[0]."-".$row[1]."</Msg1>\n";
		echo "<couleur1>#009933</couleur1>\n";
		return 0;
			
	}
	echo "<Msg1>Article inexistant dans la base</Msg1>\n";
	echo "<couleur1>#FF0000</couleur1>\n";
	return 1;
}

//Validation d'appartenance du bus % au district
function validate_nbus_distr($dep)
{
	$data_bcne = $_SESSION['data_bcne'];
	if ($data_bcne["MAGCOD"] == 4660)
		return true;
	if (empty($dep)) return true;
	if ($dep == "") return true;
	if (($dep =="K") &&($data_bcne["MAGCOD"] == 4640))
		return true;
	if (($dep =="K") &&($data_bcne["MAGCOD"] == 4680))
		return true;
	if (($dep == "A") &&($data_bcne["MAGCOD"] == 4620))
		return true;
	if (($dep == "B") &&($data_bcne["MAGCOD"] == 4620))
		return true;
	if (($dep == "D") &&($data_bcne["MAGCOD"] == 4650))
		return true;
	if (($dep == "E") &&($data_bcne["MAGCOD"] == 4630))
		return true;
	if (($dep == "C") &&($data_bcne["MAGCOD"] == 4670))
		return true;
	if (($_GET["sutil"] == 7640)&&($data_bcne["MAGCOD"] == 4670))
		return true;
	if ($_GET["sutil"] == 2420)
		return true;
	return false;
}

//Validation de numéro de bus
function validate_nbus($nbus,$artcod)
{
	if(empty($nbus)) 
	{
		echo "<Msg2>Numero de vehicule est obligatoire</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	} 
	$dbsgs = new PDO('odbc:ODBCQRY', 'ABO17278', 'ABO');
	$req = "SELECT PRCDEP FROM PRCFIC.PRC  WHERE PRCBUS = '".$nbus."' AND PRCETAT IN(1, 4, 8)";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		if (validate_nbus_distr($row[0]))
		{
			echo "<Msg2>OK</Msg2>\n";
			echo "<couleur2>#FFFFFF</couleur2>";
			return 0;
		}
		echo "<Msg2>Numero de Bus non conforme avec le magasin</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>\n";
		return 2;
	}
	echo "<Msg2>Numero de Bus introuvable</Msg2>\n";
	echo "<couleur2>#FF0000</couleur2>\n";
	return 2;
}

//Validation double saisie de numéro de bus pour la consommation gazoil
function is_double_nbus_gaz($nbus,$m)
{
	if(!empty($nbus) && ($m==0))
	{
		$data_bcnd = $_SESSION['data_bcnd'];
		$ligne = 0;
		while (isset($data_bcnd[$ligne]))
		{
			$nbbus = substr($data_bcnd[$ligne]["AFF"],4,4);
			if ($nbbus == $nbus)
			{
				echo "<Msg2>Numéro de bus  ".$nbus." deja saisie</Msg2>\n";
				echo "<couleur2>#FF0000</couleur2>";
				return 1;
			}
			$ligne ++;
		}
	}
	return 0;
}

//Validation du code de service dans le cas de consommation essence
function validate_srv($srvhab)
{
	if(empty($srvhab)) 
	{
		echo "<Msg3>Code de service   est obligatoire</Msg3>\n";
		echo "<couleur3>#FF0000</couleur3>";
		return 3;
	}
	
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT SUTILIB FROM SVCBUS WHERE SUTICOD = ".$srvhab;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		echo "<Msg3>".$row[0]."</Msg3>\n";
		echo "<couleur3>#009933</couleur3>";
		return 0;
	}
	echo "<Msg3>Service inexistant</Msg3>\n";
	echo "<couleur3>#FF0000</couleur3>\n";
	return 3;
}

//Validation de l'immatriculation de véhicule dans le cas de consommation essence
function validate_immat_ess($imm)
{
	if(empty($imm)) 
	{
		echo "<Msg3>Numero de véhicule est obligatoire</Msg3>\n";
		echo "<couleur3>#FF0000</couleur3>";
		echo "<nbus3>0</nbus3>";
		return 2;
	}
	
	$dbsgs = new PDO('odbc:ODBCQRY', 'ABO17278', 'ABO');
	$req = "SELECT PRCSVCE, PRCCODNIMT, PRCNOUVIMT 
	        FROM PRCTM 
			WHERE PRCNOUVIMT = ".substr($imm,3,8)." 
			AND PRCCODNIMT = 15 
			AND PRCETAT IN(1, 4, 8)";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
			echo "<Msg3> Voiture du service: ".$row[0]."</Msg3>\n";
			echo "<couleur3>#009933</couleur3>";
			return 0;	
	/*	if (substr($row[0],0,2) != substr($srvhab,0,2))
		{
			echo "<Msg3>Véhicule non conforme avec le service</Msg3>\n";
			echo "<couleur3>#FF0000</couleur3>";
			echo "<nbus3>".$row[2]."</nbus3>";
			return 2;
		}
		
		if ($row[1] == 'E')
		{
			echo "<Msg3>".$row[2]."</Msg3>\n";
			echo "<couleur3>#009933</couleur3>";
			echo "<nbus3>".$row[2]."</nbus3>";
			return 0;
		}
		else
		{
			echo "<Msg3>Type de véhicule non conforme</Msg3>\n";
			echo "<couleur3>#FF0000</couleur3>\n";
			echo "<nbus3>".$row[2]."</nbus3>";
			return 2;
		}*/
	}
	echo "<Msg3>Numéro de véhicule introuvable</Msg3>\n";
	echo "<couleur3>#FF0000</couleur3>\n";
	return 2;
}


//Validation du numéro de bus dans le cas de consommation gazoil
function validate_nbus_gazoil($nbus,$nature)
{
	if(empty($nbus)) 
	{
		echo "<Msg2>Numero de véhicule est obligatoire</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	}
	
	if(is_double_nbus_gaz($nbus,$_GET['m']) > 0) return 2;
	$dbsgs = new PDO('odbc:ODBCQRY', 'ABO17278', 'ABO');
	$req = "SELECT PRCDEP FROM PRCTM WHERE PRCBUS = '".$nbus."' AND PRCETAT IN(1, 4, 8)";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		if (validate_nbus_distr($row[0]))
		{
			if($nature == "i")
			{
				echo "<Msg2>Véhicule appartenant au district</Msg2>\n";
				echo "<couleur2>#FF0000</couleur2>\n";
				return 2;
			
			}
			echo "<Msg2>OK</Msg2>\n";
			echo "<couleur2>#FFFFFF</couleur2>";
			return 0;
		}
		else
		{
			if($nature == "i")
			{
				echo "<Msg2>OK</Msg2>\n";
				echo "<couleur2>#FFFFFF</couleur2>";
				return 0;
			}
			echo "<Msg2>Véhicule non conforme avec le magasin</Msg2>\n";
			echo "<couleur2>#FF0000</couleur2>\n";
			return 2;
		}
	}
	echo "<Msg2>Numero de Bus introuvable</Msg2>\n";
	echo "<couleur2>#FF0000</couleur2>\n";
	return 2;
}

//Validation de numéro de compte
function validate_ncpt($ncpt,$artcod)
{
	if(empty($ncpt)) 
	{
		echo "<Msg2>Numero de compte est obligatoire</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	}
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT AFF FROM AFFIND  WHERE AFF = '".$ncpt."'";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		echo "<Msg2>OK</Msg2>\n";
		echo "<couleur2>#FFFFFF</couleur2>\n";
		return 0;
	}
	echo "<Msg2>Numero de compte introuvable</Msg2>\n";
	echo "<couleur2>#FF0000</couleur2>\n";
	return 2;
}

//Validation de la quantité demandée
function validate_qte($qte,$artcod,$type)
{
	if(empty($qte)) 
	{
		echo "<Msg3>La quantité demandée est obligatoire</Msg3>\n";
		echo "<couleur3>#FF0000</couleur3>";
		return 3;
	}
	if ($qte <= 0)
	{
		echo "<Msg3>La quantité demandée doit ëtre > 0</Msg3>\n";
		echo "<couleur3>#FF0000</couleur3>";
		return 3;
	}

	$data_bcne = $_SESSION['data_bcne'];
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT STKACT FROM STK  WHERE ARTCOD = ".$artcod." AND MAGCOD = ".$data_bcne["MAGCOD"]." AND STKEXE = ".$data_bcne["BCNEXE"];
	echo $req;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		if ($qte > $row[0])
		{
			echo "<Msg3>La quantité disponible est insuffisante</Msg3>\n";
			echo "<couleur3>#FF0000</couleur3>\n";
			return 3;
		}
		if($type != "srv")
		{
			$req_qte_max = "SELECT QTEPROP FROM ARTQTEP WHERE ARTCOD = ".$artcod;
			$stmt1 = $dbsgs->prepare($req_qte_max);
			$stmt1->execute();
			if($row_qte_max = $stmt1->fetch()) 
			{
				if ($qte > $row_qte_max[0])
				{
					echo "<Msg3>Quantité est supérieur à la quantité maximale disponible</Msg3>\n";
					echo "<couleur3>#FF0000</couleur3>\n";
					return 3;
				}
			}
		}
		echo "<Msg3>La quantité restante est  ".number_format(($row[0] - $qte), 0, ",", " ")."</Msg3>\n";	
		echo "<couleur3>#009933</couleur3>";
		return 0;
	}
	echo "<Msg3>Stock indisponible</Msg3>\n";
	echo "<couleur3>#FF0000</couleur3>\n";
	return 3;
}

//Validation de la quantité livrée
function validate_qte_liv($artcod,$qte,$qteliv)
{
	if(empty($qteliv)) 
	{
		echo "<Msg2>La quantite livrée est obligatoire</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	}
	
	if($qteliv <= 0) 
	{
		echo "<Msg2>La quantite livrée doit etre > 0</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	}
	if ($qte < $qteliv)
	{
		echo "<Msg2>La qte doit etre inférieure ou égale à la qte demandée".$qte.":::".$qteliv."</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	}
	$data_bcne = $_SESSION['data_bcne'];
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT STKACT FROM STK  WHERE ARTCOD = ".$artcod." AND MAGCOD = ".$data_bcne["MAGCOD"]." AND STKEXE = ".$data_bcne["BCNEXE"];
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		if ($qteliv > $row[0])
		{
			echo "<Msg2>La quantité disponible est insuffisante</Msg2>\n";
			echo "<couleur2>#FF0000</couleur2>\n";
			return 3;
		}
		echo "<Msg2>La quantité restante est  ".number_format(($row[0] - $qteliv), 0, ".", " ")."</Msg2>\n";	
		echo "<couleur2>#009933</couleur2>";
		return 0;
	}
	echo "<Msg2>Stock indisponible</Msg2>\n";
	echo "<couleur2>#FF0000</couleur2>\n";
	return 3;
}

   
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>"."\n" ."<message>"."\n";
$lst_grp = array(0);
if($_GET["type"] == "srv")
	$lst_grp = 	$grp_interdit_srv;
if($_GET["type"] == "bus")
	$lst_grp = 	$grp_interdit_prc;
if($_GET["type"] == "cpt")
	$lst_grp = 	$grp_interdit_cpt;
if($_GET["type"] == "srvhab")
	$lst_grp = 	$grp_interdit_srv_hab;	

switch($_GET["v"])
{
	case 0:
		echo "<err1>".validate_bm($_GET['bm'])."</err1>\n";
		break;
	case 1:
		echo "<err1>".validate_art($_GET['artcod'],$_GET['m'], $_GET["nbus"],$_GET["type"],$lst_grp)."</err1>\n";
		break;
	case 2:
		echo "<err2>".validate_nbus($_GET["nbus"],$_GET["artcod"])."</err2>\n";
		break;
	case 3:
		echo "<err3>".validate_qte($_GET["bcnqdem"],$_GET["artcod"],$_GET["type"])."</err3>\n";
		break;
	case 4:
		echo "<err2>".validate_qte_liv($_GET["artcod"],$_GET["bcnqdem"],$_GET["bcnqliv"])."</err2>\n";;
		break;
	case 5:
		echo "<err2>".validate_nbus_gazoil($_GET["nbus"],$_GET["nature"])."</err2>\n";
		break;
	case 6:
		echo "<err2>".validate_ncpt($_GET["ncpt"],$_GET["artcod"])."</err2>\n";
		break;
	case 7:
		echo "<err3>".validate_srv($_GET["srv"])."</err3>\n";
		break;
	case 8:
		echo "<err3>".validate_immat_ess($_GET["imm"])."</err3>\n";
		break;
}
echo "</message>";	
die();

?>