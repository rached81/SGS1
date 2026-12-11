<?php
header('Content-Type: text/xml');  
session_start();
require_once("../../pdo_connect.php");
//total quantité essence des bm
function total_qte($data_bcn,$bm)
{
	$qte = 0;
	if (sizeof($data_bcn) > 0)
	{
		for($i=0; $i<sizeof($data_bcn); $i++)
			if($bm != $data_bcn[$i]["BM"])
				$qte += $data_bcn[$i]["BCNQDEM"];	
	}
	return $qte;
}

function is_double_bm($bm,$m)
{
	$data_bcn = $_SESSION['data_bcn'];

	$ligne = 0;
	if ($m == 0)
	{
		
		while (isset($data_bcn[$ligne]))
		{
			if ($bm  == $data_bcn[$ligne]["BM"])
			{
				print_r($data_bcn);
				echo "<Msg1>Numero BM deja saisie</Msg1>\n";
				echo "<couleur1>#FF0000</couleur1>";
				return 1;
			}
			$ligne ++;
		}
	}
	return 0;
}
//Validation d'un N° BM
function validate_bm($bm,$m,$dbsgs)
{
	$data_bcn = $_SESSION["data_bcn"];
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
	if(is_double_bm($bm,$m) > 0)
		return 1;
	$req = "SELECT * FROM NBM WHERE BM = $bm AND MAGCOD = ".$_SESSION["mag"]." AND BMEXE = ".$_SESSION["exe"]; 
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

//Validation de l'immatriculation de véhicule dans le cas de consommation essence
function validate_imm($imm,$dbqry)
{
	if(empty($imm)) 
	{
		echo "<Msg3>Numero de vehicule est obligatoire</Msg3>\n";
		echo "<couleur3>#FF0000</couleur3>";
		return 2;
	}
	
	if(strlen($imm)!= 9) 
	{
		echo "<Msg3>Numero de vehicule incomplet</Msg3>\n";
		echo "<couleur3>#FF0000</couleur3>";
		return 2;
	}
    
	$req = "SELECT PRCBUS, PRCSVCE, PRCTYPMOT
	        FROM PRCFIC.PRC0001 
			WHERE PRCNOUVIMT = ".substr($imm,3,8)." 
			AND PRCCODNIMT = 15 
			AND PRCETAT IN(1, 4, 8)";
        
       //die($req);
	$stmt = $dbqry->prepare($req);
	$stmt->execute();
      
	if($row = $stmt->fetch()) 
	{
            
           
			if (((($_GET["art"] == 24820086) || ($_GET["art"] == 24820094)) && ($row[2] != "E")) || 
			    (($_GET["art"] ==  24820078) && ($row[2] == "E")))
			{
				echo "<Msg3>Type de moteur incompatible</Msg3>\n";
				echo "<couleur3>#FF0000</couleur3>\n";
				return 2;
			}
			echo "<Msg3> Voiture numero ".$row[0]." du service: ".$row[1]."</Msg3>\n";
			echo "<couleur3>#009933</couleur3>";
			return 0;	
	}
	echo "<Msg3>Numéro de véhicule introuvable</Msg3>\n";
	echo "<couleur3>#FF0000</couleur3>\n";
	return 2;
}

//Validation de la quantité demandée
function validate_qte($qte,$bm,$dbsgs,$artcod)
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
	$req = "SELECT STKACT FROM STK  WHERE ARTCOD = $artcod AND MAGCOD = ".$_SESSION["mag"]." AND STKEXE = ".$_SESSION["exe"];
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_bcn = $_SESSION['data_bcn'];
		$tqte = total_qte($data_bcn,$bm);
		if (($qte + $tqte) > $row[0])
		{
			echo "<Msg3>La quantité disponible est insuffisante</Msg3>\n";
			echo "<couleur3>#FF0000</couleur3>\n";
			return 3;
		}
		echo "<Msg3>La quantité restante est  ".number_format(($row[0] - $qte - $tqte), 0, ",", " ")."</Msg3>\n";	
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
	case 0:
		echo "<err1>".validate_bm($_GET['bm'],$_GET["m"],$dbsgs)."</err1>\n";
		break;
	case 1:
		echo "<err3>".validate_imm($_GET["imm"],$dbqry)."</err3>\n";
		break;
	case 2:
		echo "<err3>".validate_qte($_GET["bcnqdem"],$_GET["bm"],$dbsgs,$_GET["art"])."</err3>\n";
		break;
	case 3:
		echo "<err3>".validate_qte($_GET["bcnqdem"],$_GET["bm"],$dbsgs,$_GET["art"])."</err3>\n";
		break;
}
echo "</message>";	
die();

?>