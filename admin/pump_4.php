<?php
//calcul du PUMP de l'ann�e � cl�turer en fonction des mouvements E et S
ini_set('memory_limit', '-1');
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
$data_pump = null;
$exe = $_SESSION["exe"];
function ini_data_pump($data_pump,$dbsgs,$exe)
{
	$req="SELECT ARTCOD, MVTQTE, MVTPU FROM MVTART".$exe." WHERE NATURE = 'EI'";
	//echo $req;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$data_pump[$i]["ARTCOD"] = $row[0];
		$data_pump[$i]["QTE"] = $row[1];
		$data_pump[$i]["PUMP"] = $row[2];
		$i++;
	}
	return $data_pump;
}


//BTI ($nature = "E" --> Entr�es ; "S" --> Sortie)
function cal_pump($dbsgs,$data_pump,$exe)
{
	$dbsgs->exec("UPDATE MVTART".$exe." SET PUMP = MVTPU WHERE NATURE = 'EI'");
	for($i=0; $i<sizeof($data_pump); $i++)
		$data_pump[$i] = cal_pump_art($dbsgs,$data_pump[$i],$exe);
	return $data_pump;
}

function cal_pump_art($dbsgs,$data_pump_art,$exe)
{
	$req_pump = "SELECT NATURE, MVTQTE, MVTPU, MVTCOD FROM MVTART".$exe." 
	             WHERE ARTCOD = ".$data_pump_art["ARTCOD"]." 
				 AND NATURE <> 'EI'
				 ORDER BY MVTDAT";
	//echo $req_pump;
	$stmt = $dbsgs->prepare($req_pump);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if(substr($row[0],0,1) == "C")
			$data_pump_art["QTE"] -= $row[1];
		else
		{
			$n_pump = ($data_pump_art["QTE"] * $data_pump_art["PUMP"] + $row[1] * $row[2]) / 
			        ($row[1] + $data_pump_art["QTE"]);
			$data_pump_art["QTE"] += $row[1];
			$data_pump_art["PUMP"] = $n_pump;
		}
		$sql = "UPDATE MVTART".$exe." SET PUMP = ". $data_pump_art["PUMP"]." 
					  WHERE MVTCOD = $row[3] AND ARTCOD = ".$data_pump_art["ARTCOD"]."
					  AND NATURE = '$row[0]'";
		//echo $sql."<br>";
		$dbsgs->exec($sql);
	}
	return $data_pump_art;
}
$dbsgs->exec("DELETE FROM ART".$exe);
$dbsgs->exec("INSERT INTO ART".$exe." (SELECT * FROM ART)");
$data_pump = ini_data_pump($data_pump,$dbsgs,$exe);
$data_pump = cal_pump($dbsgs,$data_pump,$exe);
for($i=0; $i<sizeof($data_pump); $i++)
{
	$dbsgs->exec("INSERT INTO PUMP".$exe." VALUES (". $data_pump[$i]["ARTCOD"].", ".$data_pump[$i]["PUMP"].", ".$data_pump[$i]["QTE"].")");
	$dbsgs->exec("UPDATE ART".$exe." SET ARTPUMP = ".$data_pump[$i]["PUMP"]." WHERE ARTCOD =". $data_pump[$i]["ARTCOD"]);
}
echo '<a href="./pump_5.php">Pr&eacute;paration Agr&eacute;gat VALSTK -></a>';