<?php
ini_set('memory_limit', '-1');
require_once("../AppData/Roaming/Macromedia/Dreamweaver 8/Configuration/ServerConnections/BENKHATER/menu1.php");
require_once("../AppData/Roaming/Macromedia/Dreamweaver 8/Configuration/ServerConnections/BENKHATER/verif1.php");
require_once("../AppData/Roaming/Macromedia/Dreamweaver 8/Configuration/ServerConnections/BENKHATER/timer.php");
$data_pump = null;
$exe = $_SESSION["exe"];
$exeprec = $exe - 1;
print $exeprec;
function cal_prec_val($dbsgs,$exe,$exeprec)
{
	$pump = "SELECT ARTCOD, ARTPUMP FROM ART$exeprec";
	$stmt = $dbsgs->prepare($pump);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$dbsgs->exec("UPDATE VALSTKT SET PRECPUMP = $row[1], PRECVALSTK = ($row[1] * STKINIT)
					  WHERE STKEXE = $exe AND ARTCOD = $row[0]");	
	}
}
 
function cal_dern_mvt($dbsgs,$exe,$exeprec)
{
	$p1insql = "SELECT ARTCOD, MOMVT, ANMVT, RESEAU FROM VALSTKT WHERE STKEXE = ".$exeprec;
	$stmt = $dbsgs->prepare($p1insql);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$dbsgs->exec("UPDATE VALSTKT SET MOMVT = $row[1], ANMVT = $row[2] 
					  WHERE STKEXE = $exe AND RESEAU = '.$row[3].'	
					  AND ARTCOD = $row[0] AND (MOMVT + ANMVT * 100) < ($row[1] + $row[2] * 100)");
        }
        $p1insql = "SELECT ARTCOD, MAX(MVTDAT) FROM MVTART$exe WHERE NATURE <> 'EI' GROUP BY ARTCOD";
	$stmt = $dbsgs->prepare($p1insql);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		if ($row[1] > $exe."1231")
		{
			$mo = 12;
			$an = $exe;
		}
		else
		{
			$mo = substr($row[1],4,2);
			$an = substr($row[1],0,4);
		}
		$dbsgs->exec("UPDATE VALSTKT SET MOMVT = $mo, ANMVT = $an
					  WHERE STKEXE = $exe AND ARTCOD = $row[0]");
	}

}

function cal_val_stk($dbsgs,$exe,$exeprec)
{
        $dbsgs->exec("DELETE FROM VALSTKT WHERE STKEXE = $exe");
	$artsql = "SELECT A.ARTCOD, B.UDLIB, B.UDTAILLE , A.ARTLIB, A.ARTPUMP, A.ARTDCR 
	           FROM ART".$exeprec." A LEFT JOIN UDIST B ON A.UDCOD = B.UDCOD"; 
			  // WHERE A.ARTCOD BETWEEN 24000000 AND 24999999";
	$stmt = $dbsgs->prepare($artsql);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$bus_i = 0;
		$bus_e = 0;
		$bus_s = 0;
		$bus_f = 0;
		$met_i = 0;
		$met_e = 0;
		$met_s = 0;
		$met_f = 0;
		$ud = trim($row[1])." ".$row[2];
		$stksql = "SELECT MAGCOD, SUM(STKINIT), SUM(STKSORT), SUM(STKACT)
		           FROM STK WHERE ARTCOD = $row[0] AND STKEXE = $exe AND MAGCOD NOT IN (4610, 4671)
				   GROUP BY MAGCOD ORDER BY MAGCOD";
		$stmt1 = $dbsgs->prepare($stksql);
		$stmt1->execute();
		while($row2 = $stmt1->fetch()) 
		{
			if ($row2[0] > 4610)
			{
				$bus_i += $row2[1];
				$bus_s += $row2[2];
				$bus_f += $row2[3];
			}	
			/*else if ($row2[0] > 4610)
			{
				//$bus_i += $row2[1];
				//$bus_e += $row2[2];
				  $bus_s += $row2[3];
				//$bus_f += $row2[4];
			}*/
			
			else
			{
				$met_i += $row2[1];
				$met_s += $row2[2];
				$met_f += $row2[3];
			}
		}
		
		$val_bus = $bus_f * $row[3];
		$val_met = $met_f * $row[3];
		$stksql1 = "SELECT STKent
		           FROM STK WHERE ARTCOD = $row[0] AND STKEXE = $exe AND MAGCOD =4610";
		$bus1 = $dbsgs->prepare($stksql1);
		$bus1->execute();
                while ($row3=$bus1->fetch()){
                    $bus_e= $row3[0];
                }
                        
                 // $bus_e= $row3[0];***********STKent
                //---------------metro initial
           /*$stksql2 = "SELECT STKent
		           FROM STK WHERE ARTCOD = $row[0] AND STKEXE = $exe AND MAGCOD =4671";
		$met1 = $dbsgs->prepare($stksql2);
		$met1->execute();
                
                 // $bus_e= $row3[0];***********STKent*/
                // $met_e= $row4[0];***********STKent*/
                //---------
		$bue_i = $row3[0];
				   
		if ($val_bus != 0)
		{
			$sql = "INSERT INTO VALSTKT VALUES ($exe, 'BUS', $row[0], $row[5], '".$ud."', '".$row[3]."', 
											   0, 0, 0, 0, ". 
											   number_format($bus_i, 3, ".", "").", ".
											   number_format($bus_e, 3, ".", "").", ".
											   number_format($bus_s, 3, ".", "").", ".
											   number_format($bus_f, 3, ".", "").", ".
											   number_format($row[4], 3, ".", "").", ".
											   number_format($val_bus, 3, ".", "").")";
			$dbsgs->exec($sql);
		}
		if ($val_met != 0)
		{
			$sql = "INSERT INTO VALSTKT VALUES ($exe, 'MET', $row[0], $row[5], '".$ud."', '".$row[3]."', 
											   0, 0, 0, 0, ". 
											   number_format($met_i, 3, ".", "").", ".
											   number_format($met_e, 3, ".", "").", ".
											   number_format($met_s, 3, ".", "").", ".
											   number_format($met_f, 3, ".", "").", ".
											   number_format($row[4], 3, ".", "").", ".
											   number_format($val_met, 3, ".", "").")";
			$dbsgs->exec($sql);
		}
	}	   
}
cal_val_stk($dbsgs,$exe,$exeprec);
cal_prec_val($dbsgs,$exe,$exeprec);
print "Fin Pr&eacute;paration Agr&eacute;gat VALSTKT ";
?>