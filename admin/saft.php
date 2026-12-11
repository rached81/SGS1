<?php
//Calcul du SAFTaaaa
ini_set('memory_limit', '-1');
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
$tbsaft = null;
$tbbus = null;
$exe = 2013;
function info_prc($dbprc,$dbsgs,$exe)
{
	$req = "SELECT PRCETAT, PRCDETA, PRCDEP, PRCMODEL, PRCNAT , PRCDCIR, PRCKMP, PRCBUS FROM PRCtm";
	$stmt = $dbprc->prepare($req);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$andcr = 0;
		if (strlen($row[5]) == 7)
			$andcr = substr($row[5], 3, 4);
		if (strlen($row[5]) == 8)	
			$andcr = substr($row[5], 4, 4);	
		if ($row[0] == 2)
			$dtreform = $row[1];
		else
			$dtreform = 0;
		$agbs = $exe - $andcr;
		if($agbs <= 0)
		{
			$agbs = 0;
			$agbi = 0;
		}
		else 
			$agbi = $agbs - 1;			
		
		$upd = "UPDATE SAFT$exe SET DEP = '".$row[2]."', TYP = '".$row[3]."', AS = '". $row[4]."', 
		                            AGBI = ".$agbi.", AGBS = ".$agbs.", 
						            DATR = ". $dtreform.", DATC = ".$row[5].", KLM = ".$row[6]."
				WHERE VEH = '".$row[7]."'";
		$dbsgs->exec($upd);	
	}
}
$dbsgs->exec("DELETE FROM TMPCONS");
$dbsgs->exec("DELETE FROM SAFT$exe");
$req ="INSERT INTO TMPCONS (
	     SELECT B.AFFCODB, A.PUMP, SUM(A.MVTQTE)
		 FROM MVTART$exe A JOIN BCNDB B 
		 ON A.MVTCOD = B.BCNCOD AND A.MVTSEQ = B.BCNSEQ AND B.BCNEXE = $exe AND A.NATURE = 'CB'
		 WHERE AFFANALB NOT IN ('SVC', 'CPT') AND A.MVTQTE > 0
		 GROUP BY A.PUMP, B.AFFCODB)"; 
$dbsgs->exec($req);
$req ="INSERT INTO SAFT$exe(
		     SELECT SUBSTRING(AFFCODB, 1, 3), SUBSTRING(AFFCODB, 4, 4), '000',
			 '', '', '', 0, 0, (PUMP * MVTQTE), MVTQTE, 0, 0, 0 FROM TMPCONS)";
$dbsgs->exec($req);
info_prc($dbqry,$dbsgs,$exe);
$dbsgs->exec("UPDATE  SAFT$exe SET AFF = '' WHERE AFF = '***'");
?>