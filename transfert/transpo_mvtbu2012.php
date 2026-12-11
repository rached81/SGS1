<?php 
//include("../connect.php");
//$annee1=date("y");
$tbl_mvtbu = "MVTBU_TRF2";
function calcul_refart($dbsgs, $rowd)
{
	$reqnb="SELECT COUNT(*) FROM refart where artcod=".$rowd[2]." and etatcod=1 and CONSTRUCT=1";
	$stmtnb = $dbsgs->prepare($reqnb);
	$rownb = $stmtnb->fetch();
	if ($rownb[0]== 1)
	{
		$reqnb="SELECT a.constcod, b.ref 
				FROM const a JOIN  refart b  ON a.constcod= b.constcod
				WHERE artcod=".$rowd[2]." AND b.etatcod=1 AND consttyp='v'";
		$stmtnb = $dbsgs->prepare($reqnb);
		$rownb = $stmtnb->fetch();
		$codconst= $rownb[0];
		return substr($rownb[1],0,9);
	}
	$reqnb="SELECT COUNT(*) FROM refart where artcod=".$rowd[2]." and etatcod=1 and CONSTRUCT=0";
	$stmtnb = $dbsgs->prepare($reqnb);
	$rownb = $stmtnb->fetch();
	if ($rownb[0]== 1)
	{
		$rownb="SELECT b.ref 
				FROM const a JOIN  refart b  ON a.constcod= b.constcod
				WHERE artcod=".$rowd[2]." AND b.etatcod=1 and consttyp='p'";
		$stmtnb = $dbsgs->prepare($reqnb);
		$rownb = $stmtnb->fetch();
		return substr($rownb[0],0,9);
	}		
	return "";

}
function calcul_numfac($n,&$n1,&$n2,&$n3)
{
	$n1='00';
	$n2='0';
	if ($n >= 1000000) 
	{
		$n1=substr($n,0,2);
		$n2=substr($n,2,1);
		$n3=substr($n,3,4);
	}
	else
	{
		if ($n >= 1000000) 
		{
			$n1='0'.substr($n,0,1);
			$n2=substr($n,1,1);
			$n3=substr($n,2,4);
		}
		else
		{
			if ($n >= 10000) 
			{
				$n2=substr($n,0,1);
				$n3=substr($n,1,4);
			}
			else
			{
				$in3 = 10000 + substr($n,0,4);
				$n3 = substr($in3,0,4);
			}
		}
	}	
}
//*********************************************************************
//                    Insertion des lignes MVTBU (0, i , 21) 
//*********************************************************************	
function insert_mvtbu($dbsgs, $row, $tbl_mvtbu, $depart, $tbldetail)
{
	$dbgsk= new PDO('odbc:ODBCGSK', 'ABO17278', 'ABO');
	//*********************************************************************
	//                 Insertion ligne 0 de MVTBU
	//*********************************************************************
	if ($tbldetail == "BEETRD") $etr = 7;
	else $etr = 0;
	$becod= $row[0] + $depart;
	$bccod=$row[2] + $depart;
	$jjbu=substr($row[4],6,2);
	$mmbu=substr($row[4],4,2);
	$aabu=substr($row[4],0,4);
	calcul_numfac($row[5],$numfact1,$numfact2,$numfact3);
	$qtach= substr($row[7],6,2).substr($row[7],4,2).substr($row[7],0,3).'.'.substr($row[7],3,1).$numfact1;
	$req="INSERT INTO ".$tbl_mvtbu." VALUES (".$becod." , 1 , 0 , 'E' , ".$row[6]." , 9 , 'BU' , ".$becod." , 1 , 0 , 'E' , ".
										  $jjbu." , ".$mmbu." , ".$aabu." , ".$row[6].", '01".$bccod.$etr."',  '' , '' , ".$qtach." , '".$numfact2."' , '".
										  $numfact3."000000', '000000' , '0000000000' , '000000000000000000' , 0 , '0' , '000000')";
    //*********************************************************************
	//                    Insertion Detail MVTBU 
	//*********************************************************************	
	$stmt = $dbgsk->prepare($req);
	$stmt->execute();
	$req = "SELECT BECOD, BEEXE, ARTCOD, BEQTE  FROM ".$tbldetail."  WHERE BECOD=".$row[0]." AND BEEXE=".$row[1];
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=1;
	$cum_qte=0;
	$folio = 1; 
	$becod= $row[0] + $depart;
	$jjbu=substr($row[4],6,2);
	$mmbu=substr($row[4],4,2);
	$aabu=substr($row[4],0,4);
	while ($rowd = $stmt->fetch()) 
	{
		if ($rowd[2] < 10000000) 
			$artcod='0'.$rowd[2]; 
		else 
			$artcod=$rowd[2];
		$requd="SELECT UDLIB FROM ART a JOIN udist b ON  a.udcod = b.udcod WHERE a.artcod=".$rowd[2];
		$stmtud = $dbsgs->prepare($requd);
		if ($rowud = $stmtud->fetch()) 
			$nud=substr($rowud[0],0,1);
		else $nud = 0;
		$refar = calcul_refart($dbsgs, $rowd);
		if ($rowd[3] > 0)
		{
			$reqd="INSERT INTO ".$tbl_mvtbu." VALUES (".$becod." , ".$folio." , ".$i." , 'E' , ".$row[6]." , 9 , 'BU' , ".$becod." , ".$folio." , 
												 ".$i." , 'E' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$row[6].", '".$refar."',
												 '' , '".$artcod."' , ".$rowd[3]." , '".$nud."' , '', '' , '' , '' , ".
											    ($rowd[2] + $rowd[3])." , '' , '')";
			$stmtd = $dbgsk->prepare($reqd);
			$stmtd->execute();
			if ($i == 13)
			{
				$reqd="INSERT INTO ".$tbl_mvtbu." VALUES (".$becod." , ".$folio." , 21 , 'E' , 
											".$row[6]." , 9 , 'BU' , ".$becod." , 1 , 21 , 'E' , ".$jjbu." , ".$mmbu." , ".
											$aabu." , ".$row[6].", '',  '' , '' , ".
											$cum_qte." , '' , '', '' , '' , '' , 0 , '' , '')";
				$i=1;
				$folio++;
				$cum_qte=0; 
			}
			else 
			{
			 	$i++;
				$cum_qte += $rowd[3];
			}
		}
	}
	//*********************************************************************
	//                    ligne 21 
	//*********************************************************************
	$reqd="INSERT INTO ".$tbl_mvtbu." VALUES (".$becod." , ".$folio." , 21 , 'E' , 
											".$row[6]." , 9 , 'BU' , ".$becod." , 1 , 21 , 'E' , ".$jjbu." , ".$mmbu." , ".
											$aabu." , ".$row[6].", '',  '' , '' , ".
											$cum_qte." , '' , '', '' , '' , '' , 0 , '' , '')";
	$stmtd = $dbgsk->prepare($reqd);
	$stmtd->execute();
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Transposition MVTBU  New SGS -> OLD SGS</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body  bgcolor="#F4F7F7" >
<?php
$dbsgs= new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
//$dbqs36f= new PDO('odbc:ODBCqs36f', 'ABO17278', 'ABO');
$dbgsk= new PDO('odbc:ODBCGSK', 'ABO17278', 'ABO');
$req = "DELETE FROM 	".$tbl_mvtbu;
//echo $req;
$stmt = $dbgsk->prepare($req);
$stmt->execute();
//BONS D'ENTRE LOCAL
$req="SELECT A.BECOD, A.BEEXE, A.BCCOD, A.BCEXE, A.BEDATE, A.BENFACT, A.MAGCOD, B.BCDATE 
      FROM BEE A LEFT JOIN BCE B ON A.BCCOD = B.BCCOD AND A.BCEXE = B.BCEXE  
	  WHERE BEEXE = 2012  AND  MAGCOD > 2 ORDER BY BECOD";
$stmt1 = $dbsgs->prepare($req);
$stmt1->execute();
echo "LOCAL : <br>";
while ($row = $stmt1->fetch()) 
{
	echo $row[0].'<br>';
	insert_mvtbu($dbsgs, $row, $tbl_mvtbu,0,"BED");
}
//BONS D'ENTRE ETRANGER
$req="SELECT A.BECOD, A.BEEXE, A.BCCOD, A.BCEXE, A.BEDATE, A.BENFACT, A.MAGCOD, B.BCDATE 
      FROM BEETRE A LEFT JOIN BCETRE B ON A.BCCOD = B.BCCOD AND A.BCEXE = B.BCEXE  
	  WHERE BEEXE=2012  AND  MAGCOD > 2 ORDER BY BECOD";
$stmt = $dbsgs->prepare($req);
$stmt->execute();
$depart='110000';
echo "ETRANGER : <br>";
while ($row = $stmt->fetch()) 
{
	echo $row[0].'<br>';
	insert_mvtbu($dbsgs, $row, $tbl_mvtbu, 110000, "BEETRD");
}
//BONS D'ENTRE MARCHE
$req="SELECT BECOD, BEEXE, 0, 0, BEDATE, BENFACT, MAGCOD, 0 
      FROM BEMARCHEE  
	  WHERE BEEXE=2012  AND  MAGCOD > 2 ORDER BY BECOD";
$stmt = $dbsgs->prepare($req);
$stmt->execute();
$depart='120000';
echo "MARCHEE : <br>";
while ($row = $stmt->fetch())
{
	echo $row[0].'<br>';
	insert_mvtbu($dbsgs, $row, $tbl_mvtbu, 120000, "BEMARCHED");
}

$req = 'INSERT INTO MVTBU 
					(SELECT a.* FROM '.$tbl_mvtbu.' a EXCEPTION JOIN MVTBU b  
															ON  a.clebord = b.clebord 
															AND a.clemag = b.clemag 
															AND a.cleseq = b.cleseq
															AND a.cletyp = b.cletyp 
															AND a.clefol = b.clefol )';
$stmt = $dbgsk->prepare($req);
$stmt->execute();        
?>
</body>
</html>
