<?php
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
//$exe = $_SESSION["exe"];
$exe = 2012;
//ENTREES BE Local
function Cal_BEE($dbsgs,$exe)
{
	$entreq = "SELECT A.BECOD, B.ARTCOD, A.BEDATE, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, BETOTFR,               BEVALTOT, BEPUHTFAC, BEREMFAC, BETVAFAC
			   FROM BEE A LEFT JOIN BED B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                     
			   WHERE A.BEEXE = $exe";
	print $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if ($row[5] > 0)
			$pf = $row[4] / $row[5];
		else
			$pf = 0;
		$valht = $row[3] * ($row[6] - ($row[6] * $row[7] / 100));
		$valttc = $valht + ($valht * $row[8]/100);
		$vp = $pf * $valttc;
		if ($row[3] > 0)
		{
			$puf = $vp/$row[3];
			$npu = $puf +($valttc/$row[3]);
		}
		else
		{
			$puf = 0;
			$npu = 0;
		}
		//echo "$npu<br>";
		$sql = "INSERT INTO ENTRE2012 VALUES ($row[0], $row[1], $row[2], $row[3], $row[4] $npu, 0)";
		$dbsgs->exec($sql);
	}
}
//ENTREES BE Etranger
function Cal_BEETR($dbsgs,$exe)
{
	$entreq = "SELECT A.BECOD, B.ARTCOD, A.BEDATE, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, BETOTFR,               BEVALTOT, BEPUHTFAC
			   FROM BEETRE A LEFT JOIN BEETRD B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                     
			   WHERE A.BEEXE = $exe";
	print $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if ($row[5] > 0)
			$pf = $row[4] / $row[5];
		else
			$pf = 0;
		$valttc = $row[3] * $row[6];
		$vp = $pf * $valttc;
		if ($row[3] > 0)
		{
			$puf = $vp/$row[3];
			$npu = $puf +($valttc/$row[3]);
		}
		else
		{
			$puf = 0;
			$npu = 0;
		}
		//echo "$npu<br>";
		$sql = "INSERT INTO ENTRE2012 VALUES ($row[0], $row[1], $row[2], $row[3], $row[4] $npu, 0)";
		$dbsgs->exec($sql);
	}
}

//ENTREES BE MARCHEE
function Cal_BEMARCHE($dbsgs,$exe)
{
	$entreq = "SELECT A.BECOD, B.ARTCOD, A.BEDATE, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, BETOTFR,               BEVALTOT, BEPUHTFAC, BEREMFAC, BETVAFAC
			   FROM BEMARCHEE A LEFT JOIN BEMARCHED B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                     
			   WHERE A.BEEXE = $exe";
	print $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if ($row[5] > 0)
			$pf = $row[4] / $row[5];
		else
			$pf = 0;
		$valht = $row[3] * ($row[6] - ($row[6] * $row[7] / 100));
		$valttc = $valht + ($valht * $row[8]/100);
		$vp = $pf * $valttc;
		if ($row[3] > 0)
		{
			$puf = $vp/$row[3];
			$npu = $puf +($valttc/$row[3]);
		}
		else
		{
			$puf = 0;
			$npu = 0;
		}
		//echo "$npu<br>";
		$sql = "INSERT INTO ENTRE2012 VALUES ($row[0], $row[1], $row[2], $row[3], $row[4] $npu, 0)";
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
	$sortreq = "SELECT A.BCNCOD, B.ARTCOD,  A.BCNDVAL , B.BCNQLIV 
				FROM $tble A LEFT JOIN $tbld B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = $exe";
	//print $sortreq."<br>";
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$sql = "INSERT INTO MVTART VALUES ($row[0], $row[1], 'C".$nature."', $row[2], $row[3], 0, 0)";
		$dbsgs->exec($sql);
	}
	return $mvt;
}
$sql = "DELETE FROM MVTART";
$dbsgs->exec($sql);
//ENTREES BE
//BE (LOCAL)
Cal_BEE($dbsgs,$exe);
//BEETR (ETRANGER)
Cal_BEETR($dbsgs,$exe);
//BEMARCHE (MARCHE)
Cal_BEMARCHE($dbsgs,$exe);
//SORTIES 
//BCN FERREE :
//Cal_BCN($dbsgs,$exe,"F");
//BCN BUS :
//Cal_BCN($dbsgs,$exe,"B");
//BCN HABILLEMENT :
//Cal_BCN($dbsgs,$exe,"H");
?>	