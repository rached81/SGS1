<?php
header('Content-Type: text/xml');  
session_start();
//Validation d'appartenance du bus % au district
function validate_nbus_distr($distr)
{
	$data_bcne = $_SESSION['data_bcne'];
	if (($distr ==1) &&($data_bcne["MAGCOD"] == 4640))
		return true;
	if (($distr ==1) &&($data_bcne["MAGCOD"] == 4680))
		return true;
	if (($distr ==2) &&($data_bcne["MAGCOD"] == 4620))
		return true;
	if (($distr ==3) &&($data_bcne["MAGCOD"] == 4650))
		return true;
	if (($distr ==4) &&($data_bcne["MAGCOD"] == 4630))
		return true;
	if (($distr ==4) &&($data_bcne["MAGCOD"] == 4670))
		return true;
	return false;
}

//Validation double saisie de numéro de bus pour la consommation gazoil
function is_double_nbus($nbus)
{
	if(!empty($nbus))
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

//Validation du numéro de bus dans le cas de consommation gazoil
function validate_nbus($nbus,$aff,$srv)
{
	if($aff == 2)
	{
		echo "<Msg2>OK</Msg2>\n";
		echo "<couleur2>#FFFFFF</couleur2>";
		return 0;
	}
	if(empty($nbus)) 
	{
		echo "<Msg2>Numero de véhicule est obligatoire</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 2;
	}
	
	if(is_double_nbus($nbus) > 0) return 2;
	$dbsgs = new PDO('odbc:ODBCQRY', 'ABO17278', 'ABO');
	$req = "SELECT PRCDIST FROM QRYP.PRCTM  WHERE PRCBUS = '".$nbus."' AND PRCETAT = 1";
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
		echo "<Msg2>Véhicule non conforme avec le magasin</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>\n";
		return 2;
	}
	echo "<Msg2>Numero de Bus introuvable</Msg2>\n";
	echo "<couleur2>#FF0000</couleur2>\n";
	return 2;
}

//Ajout d'un nouveau article dans la liste des détails BCN
function add_art($artcod,$qte)
{
	echo "<err1>".validate_art($artcod)."</err1>\n";
	echo "<err2>".validate_qte($qte)."</err2>\n";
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
	$req = "SELECT STKACT FROM STKDEV  WHERE ARTCOD = ".$artcod." AND MAGCOD = ".$data_bcne["MAGCOD"]." AND STKEXE = ".$data_bcne["BCNEXE"];
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		if ($qte > $row[0])
		{
			echo "<Msg3>La quantité disponible est  insuffisante</Msg3>\n";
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
					echo "<Msg3>Qunatité est supérieur à la qaunatité maximale proposée</Msg3>\n";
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

   
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>"."\n" ."<message>"."\n";
switch($_GET["v"])
{
	case 1:
		echo "<err1>".validate_nbus($_GET['nbus'], $_GET["aff"],$_GET["srv"])."</err1>\n";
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
}
echo "</message>";	
die();

?>