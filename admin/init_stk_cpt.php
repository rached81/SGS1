<?php
 die();
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../pdo_connect.php");
$exe = $_SESSION['exe'];

if ($exe > 2012)
{
	$exe_preced = $exe - 1;
	$qry = "SELECT ARTCOD, MAGCOD, STKACT FROM STK 
	        WHERE STKEXE = $exe_preced 
			AND MAGCOD IN (1, 2, 4610, 4620, 4630, 4640, 4650, 4660, 4670, 4680)";

			//AND MAGCOD IN (1, 2, 4610, 4620, 4630, 4640, 4650, 4660, 4670, 4680)";
	$stmt = $dbsgs->prepare($qry);
	$stmt->execute();
	while($row = $stmt->fetch()) 
		$dbsgs->exec("UPDATE STK SET STKINIT = $row[2] WHERE ARTCOD = $row[0] AND MAGCOD = $row[1] AND STKEXE = $exe"); 
}
?>
</body>