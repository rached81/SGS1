<?php
//MVT ART (EI)
//valeur du stock final de l'ann�e pr�c�dente suppos� comme entr�e initial EI  
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
$exe = $_SESSION["exe"];
//$exe = 2013;
$exepres = $exe-1;
$dbsgs->exec("DELETE FROM MVTART".$exe." WHERE NATURE = 'EI'");
$dbsgs->exec("DELETE FROM PUMP".$exepres);
$dbsgs->exec("INSERT INTO PUMP".$exepres." SELECT ARTCOD, ARTPUMP, 0 FROM ART".$exepres);

$sql =  "SELECT ARTCOD, SUM(STKINIT) FROM STK WHERE STKEXE = $exe GROUP BY ARTCOD ";
print $sql;
$stmt = $dbsgs->prepare($sql);
$stmt->execute();
while($row = $stmt->fetch())
{
	$sqli = "UPDATE PUMP".$exepres." SET STKACT = $row[1] WHERE ARTCOD = $row[0]";
	$dbsgs->exec($sqli);
}

$sql = "SELECT ARTCOD, STKACT, ARTPUMP, ARTPUMP FROM PUMP".$exepres;
print "<br>".$sql;
$stmt = $dbsgs->prepare($sql);
$stmt->execute();
$i=1;
while($row = $stmt->fetch())
{
	$sqli = "INSERT INTO MVTART".$exe." VALUES($i, 1, 'EI', $row[0], ".$exepres."1231, $row[1],
											   $row[2], $row[3])";
	$i++;
	$dbsgs->exec($sqli);
}
/*$dbsgs->exec("
			  SELECT 1, 1, 'EI', ARTCOD, 20111231, STKACT, ARTPUMP, ARTPUMP FROM PUMP2011");*/
?>	
<a href="./pump_4.php">Etape 4/4 -></a>