<?php
session_start();
function add_art($artcod,$qte)
{
	echo "<err1>".validate_art($artcod)."</err1>\n";
	echo "<err2>".validate_qte($qte)."</err2>\n";
}

function validate_art($artcod)
{
	if(empty($artcod)) 
	{
			echo "<Msg1>Le code article est obligatoire</Msg1>\n";
			echo "<couleur1>#FF0000</couleur1>";
			return 1;
	}
	$data_bcnd = $_SESSION['data_bcnd'];
	$ligne = 0;
	while (isset($data_bcnd[$ligne]))
	{
		if ($artcod == $data_bcnd[$ligne]["ARTCOD"])
		{
			echo "<Msg1>Article ".$artcod." deja saisie</Msg1>\n";
			echo "<couleur1>#FF0000</couleur1>";
			return 1;
		}
		$ligne ++;
	}
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req = "SELECT  ARTLIB FROM ART  WHERE ARTCOD = ".$artcod;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		echo "<Msg1>".$row[0]."</Msg1>\n";
		echo "<couleur1>#009933</couleur1>\n";
		return 0;
			
	}
	echo "<Msg1>Article inexistant dans la base</Msg1>\n";
	echo "<couleur1>#FF0000</couleur1>\n";
	return 1;
}
function validate_qte($qte)
{
	if(empty($qte)) 
	{
		echo "<Msg2>La quantite demandee est obligatoire</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 1;
	}
	if ($qte <= 0)
	{
		echo "<Msg2>La quantite; demandee doit etre > 0</Msg2>\n";
		echo "<couleur2>#FF0000</couleur2>";
		return 1;
	}
	echo "<Msg2>OK</Msg2>\n";
	echo "<couleur2>#FFFFFF</couleur2>";
	return 1;
			
}
header('Content-Type: text/xml');     
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>"."\n" ."<message>"."\n";
switch($_GET["v"])
{
	case 1:
		echo "<err1>".validate_art($_GET['artcod'])."</err1>\n";
		break;
	case 2:
		echo "<err2>".validate_qte($_GET["bcnqdem"])."</err2>\n";
		break;
	case 3:
		echo "<err>".add_art($_GET["artcod"],$_GET["bcnqdem"])."</err>\n";;
		break;
}
echo "</message>";	
die();
?>
