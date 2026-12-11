<?php

//CALCUL DES ENTREES LOCAL, ETRANGER ET MARCHEE
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
$exe = $_SESSION["exe"];

//$exe = 2012;
//ENTREES BE Local
function Cal_EL($dbsgs,$exe)
{
	$entreq = "SELECT A.BECOD, A.BEEXE, A.BEDATREC, B.ARTCOD, (B.BEQTE + B.BEQTSP) AS QTE,
	                  A.BETOTFR, B.BEPUHTFAC, B.BEREMFAC, B.FACFODEC, B.BESEQ
			   FROM BED B LEFT JOIN BEE A ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE 
			   WHERE A.BEEXE = $exe AND  B.BEPUHTFAC > 0";
	$i=0;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		//Prix unitaire avec remise
		$pu_rem = $row[6] * (1 - $row[7] / 100);
		//Prix unitaire avec remise & fodec
		$pu_fodec = $pu_rem * (1 - $row[8] / 100);
		//Total de la ligne BED
		$pt = $pu_fodec * $row[4];
		$req = "INSERT INTO ENTREE VALUES ('EL', $row[0], $row[1], $row[9], 
											$row[2], $row[3], $pu_fodec,  
											$row[4], $pt, $row[5], 0)";
	    $dbsgs->exec($req);
		$i++;
	}
	echo "NOMBRE BE LOCAL : $i <br>";
}
//ENTREES BE Etranger
function Cal_EE($dbsgs,$exe)
{
   
	$entreq = "SELECT A.BECOD, A.BEEXE, A.BEDATREC, B.ARTCOD, (B.BEQTE + B.BEQTSP) AS QTE,
	                  A.BETOTFR, B.BEPUHTFAC, B.BESEQ
			   FROM BEETRD B LEFT JOIN BEETRE A ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE 
			   WHERE A.BEEXE = $exe AND  B.BEPUHTFAC > 0 ";
	$i=0;
       
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		//Total de la ligne BEETRD
		$pt = $row[6] * $row[4];
		$req = "INSERT INTO ENTREE VALUES ('EE', $row[0], $row[1], $row[7], 
											$row[2], $row[3], $row[6], 
											$row[4], $pt, $row[5], 0)";
	    $dbsgs->exec($req);
		$i++;
	}
	echo "NOMBRE BE ETRANGER : $i <br>";
}

//ENTREES BE MARCHEE
function Cal_EM($dbsgs,$exe)
{
	$entreq = "SELECT A.BECOD, A.BEEXE, A.BEDATREC, B.ARTCOD, (B.BEQTE + B.BEQTSP) AS QTE,
	                  A.BETOTFR, B.BEPUHTFAC, B.BEREMFAC, B.FACFODEC, B.BESEQ
			   FROM BEMARCHED B LEFT JOIN BEMARCHEE A ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE 
			   WHERE A.BEEXE = ".$exe." AND  B.BEPUHTFAC > 0";
    
	$i=0;
	$stmt = $dbsgs->prepare($entreq);
        
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		//Prix unitaire avec remise
		$pu_rem = $row[6] * (1 - $row[7] / 100);
		//Prix unitaire avec remise & fodec
		$pu_fodec = $pu_rem * (1 - $row[8] / 100);
		//Total de la ligne BED
		$pt = $pu_fodec * $row[4];
		$req = "INSERT INTO ENTREE VALUES ('EM', $row[0], $row[1], $row[9], 
											$row[2], $row[3], $pu_fodec,  
											$row[4], $pt, $row[5], 0)";
		$dbsgs->exec($req);
		$i++;
	}
	echo "NOMBRE BE MARCHEE : $i <br>";
}

//calul des totaux des BE 
function Cal_TOTBE($dbsgs,$exe)
{
	$entreq = "SELECT NAT, BECOD, BEEXE, SUM(PTTC) FROM ENTREE 
	           GROUP BY NAT, BECOD, BEEXE";
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$req = "UPDATE ENTREE SET BEVALTOT = $row[3]
		        WHERE NAT = '".$row[0]."' AND BECOD = $row[1] AND BEEXE = $row[2]";
	    $dbsgs->exec($req);
	}

}
//$dbsgs->exec("DELETE FROM PUMP".$exe);
//$dbsgs->exec("DELETE FROM ART".$exe);
//$dbsgs->exec("DELETE FROM MVTART".$exe);
$dbsgs->exec("DELETE FROM ENTREE");
//BE (LOCAL)
Cal_EL($dbsgs,$exe);
//BEETR (ETRANGER)
Cal_EE($dbsgs,$exe);
//BEMARCHE (MARCHE)
Cal_EM($dbsgs,$exe);
//CALCUL TOTAL BE 
Cal_TOTBE($dbsgs,$exe);
?>
<a href="./pump_2.php">Etape 2/4 -></a>