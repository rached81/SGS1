<?php
//MVT ART (EL, EE, EM, CF, CB, CH)
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
$exe = $_SESSION["exe"];
//$exe = 2012;
//ENTREES BE Local
function Cal_BE($dbsgs,$exe)
{
	$entreq = "SELECT BECOD, ARTCOD, NAT, BEDATE, PUTVA, QTE, PTTC, BETOTFR, BEVALTOT, BESEQ            
			   FROM ENTREE";
	print $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if ($row[7] + $row[8] > 0)
			$pf = $row[7] / ($row[7] + $row[8]) ;
		else
			$pf = 1;
		$vp = $pf * $row[6];
		if ($row[5] > 0)
		{
			$puf = $vp/$row[5];
			$npu = $puf +($row[6]/$row[5]);
		}
		else
		{
			$puf = 0;
			$npu = 0;
		}
		//echo "$npu<br>";
		$sql = "INSERT INTO MVTART".$exe." VALUES ($row[0], $row[9], '".$row[2]."', $row[1],						                  				                   $row[3], $row[5], $npu, 0)";
		echo $sql."<br>";
		$dbsgs->exec($sql);
	}
}
//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,$exe,$nature)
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
	$sortreq = "INSERT INTO MVTART".$exe." (SELECT A.BCNCOD, B.BCNSEQ, 'C".$nature."', B.ARTCOD, 
											       A.BCNDVAL, B.BCNQLIV, 0, 0 
				                            FROM $tble A LEFT JOIN $tbld B 
											ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
											WHERE A.BCNEXE = $exe AND B.ETBONCOD = 8)";
	print $sortreq."<br>";
	$dbsgs->exec($sortreq);
}
$dbsgs->exec("DELETE FROM MVTART".$exe);
//ENTREES BE
//BE (LOCAL)
Cal_BE($dbsgs,$exe);
//SORTIES 
//BCN FERREE :
Cal_BCN($dbsgs,$exe,"F");
//BCN BUS :
Cal_BCN($dbsgs,$exe,"B");
//BCN HABILLEMENT :
Cal_BCN($dbsgs,$exe,"H");
?>
<a href="./pump_3.php">Etape 3/4 -></a>