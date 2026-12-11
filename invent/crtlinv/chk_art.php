<?php
session_start();
require_once("../../pdo_connect.php");
//Validation d'un code article

function validate_art($artcod,$type,$mag,$dbsgs)
{
	if(empty($artcod)) 
	{
			print "<Msg1>Le code article $type est obligatoire</Msg1>\n";
			print "<couleur1>#FF0000</couleur1>";
			return 1;
	}
	$req = "SELECT b.UDLIB, b.UDTAILLE, a.ARTLIB 
	        FROM ART a JOIN UDIST b ON a.UDCOD = b.UDCOD 
			WHERE a.ARTCOD = $artcod";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$exe = $_SESSION["exe"];
		$req1 = "SELECT STKACT FROM STK 
		         WHERE ARTCOD = $artcod  AND MAGCOD = $mag AND STKEXE =  $exe";
		$stmt1 = $dbsgs->prepare($req1);
		$stmt1->execute();
		if($row1 = $stmt1->fetch()) 
		{
			print "<Msg1>$row[2] ---> stock actuel : $row1[0] $row[0]-$row[1]</Msg1>\n";
			print "<couleur1>#009933</couleur1>\n";
			return 0;
		}
		print "<Msg1>Article inexistant dans le fichier stock</Msg1>\n";
		print "<couleur1>#FF0000</couleur1>\n";
		return 1;
			
	}
	print "<Msg1>Article inexistant dans la base</Msg1>\n";
	print "<couleur1>#FF0000</couleur1>\n";
	return 1;
}

//fonction de virement
function virer($arts,$artd,$mag,$dbsgs)
{
	$req = "SELECT ARTCOD, UDCOD, ARTPUMP
	        FROM ART
			WHERE ARTCOD IN ($arts, $artd)";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetchAll()) 
	{
		if($row[0][1] != $row[1][1]	)
		{
			print "<Msg1>U.D est different</Msg1>\n";
			print "<couleur1>#FF0000</couleur1>\n";
			return 1;
		}
		
		/*if($row[0][2] != $row[1][2]	)
		{
			print "<Msg1>PUMP est different</Msg1>\n";
			print "<couleur1>#FF0000</couleur1>\n";
			return 1;
		}*/
		$exe = $_SESSION["exe"];
		$req1 = "SELECT STKACT FROM STK 
		         WHERE ARTCOD = $arts AND MAGCOD = $mag AND STKEXE =  $exe";
		$stmt1 = $dbsgs->prepare($req1);
		$stmt1->execute();
		if($row1 = $stmt1->fetch()) 
		{
			if($row1[0] <= 0)
			{
				print "<Msg1>Stock de l'article source est 0 </Msg1>\n";
				print "<couleur1>#FF0000</couleur1>\n";
				return 1;
			}
			if(maj_db($dbsgs,$mag,$arts,$artd,$row1[0]) == 0)
			{
				print "<Msg1>Article destination inexistant dans le fichier stock</Msg1>\n";
				print "<couleur1>#FF0000</couleur1>\n";
				return 1;
			}
			print "<Msg1>Virement passer avec succee</Msg1>\n";
			print "<couleur1>#009933</couleur1>\n";
			return 0;
		}
		print "<Msg1>Article source inexistant dans le fichier stock</Msg1>\n";
		print "<couleur1>#FF0000</couleur1>\n";
		return 1;
	}
	print "<Msg1>Articles inexistant dans la base</Msg1>\n";
	print "<couleur1>#FF0000</couleur1>\n";
	return 1;
	
}

//Mise à jour dans la base de données
function maj_db($dbsgs,$mag,$arts,$artd,$qte)
{
    die();
	try 
		{  
  			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$dbsgs->beginTransaction();
			$req = "UPDATE STK SET STKACT  = (STKACT + $qte), STKINIT = (STKINIT + $qte)
		            WHERE ARTCOD = $artd AND MAGCOD = $mag AND STKEXE =  $exe";
			echo $req;
			if($dbsgs->exec($req)<=0)
			{
				$dbsgs->rollBack();
				return 0;
			}
			$req = "UPDATE STK SET STKACT  = 0 , STKINIT = (STKINIT - $qte)
		            WHERE ARTCOD = $arts AND MAGCOD = $mag AND STKEXE =  $exe";
			echo $req;
			if($dbsgs->exec($req)<=0)
			{
				$dbsgs->rollBack();
				return 0;
			}	
			$dbsgs->commit();
			return 1;
		}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		print "<Msg1>Erreur de mise à jour: " . $e->getMessage()."</Msg1>";
		return 0;
	}
}

header('Content-Type: text/xml');     
print"<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>\n<message>\n";
switch($_GET["v"])
{
	case 1:
		validate_art($_GET["artcod"], $_GET["type"], $_GET["mag"],$dbsgs);
		break;
	case 2:
		virer($_GET["arts"],$_GET["artd"], $_GET["mag"],$dbsgs);
		break;
}
print "</message>";	
die();
?>