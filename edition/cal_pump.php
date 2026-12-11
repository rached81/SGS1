<?php
ini_set('memory_limit', '-1');
require_once("../pdo_connect.php");
$data_pump = null;
//$exe = $_GET['exe'];
function ini_data_pump($data_pump,$dbsgs)
{
	$req="SELECT ARTCOD, MVTQTE, MVTPU FROM MVTART WHERE NATURE = 'EI'";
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


//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function cal_pump($dbsgs,$data_pump)
{
	for($i=0; $i<sizeof($data_pump); $i++)
		$data_pump[$i] = cal_pump_art($dbsgs,$data_pump[$i]);
	return $data_pump;
}

function cal_pump_art($dbsgs,$data_pump_art)
{
	$req_pump = "SELECT NATURE, MVTQTE, MVTPU FROM MVTART 
	             WHERE ARTCOD = ".$data_pump_art["ARTCOD"]." 
				 AND NATURE <> 'EI'
				 ORDER BY MVTDAT";                                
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
	}
	return $data_pump_art;
}
$dbsgs->exec("DELETE FROM PUMP2012");
$data_pump = ini_data_pump($data_pump,$dbsgs);
$data_pump = cal_pump($dbsgs,$data_pump);
for($i=0; $i<sizeof($data_pump); $i++)
	$dbsgs->exec("INSERT INTO PUMP2012 VALUES (". $data_pump[$i]["ARTCOD"].", ".
												  $data_pump[$i]["PUMP"].", ".
												  $data_pump[$i]["QTE"].")");