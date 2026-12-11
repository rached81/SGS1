<?php 
include("../connect.php");
//$annee1=date("y");
$depart='110000';
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Transposition MVTBU  New SGS -> OLD SGS</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body  bgcolor="#F4F7F7" >
<?php
$dbgsk= new PDO('odbc:ODBCGSK', 'ABO17278', 'ABO');
$req = "DELETE FROM  MVTBU_TRF";
echo $req;
$stmt = $dbgsk->prepare($req);
$stmt->execute();

$req="SELECT * FROM beetre WHERE beexe=2011  AND  magcod > 2 ORDER BY becod";
$curbee= odbc_exec($cnx,$req);
while (odbc_fetch_row($curbee)) 
{
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,3);
	$bcexe=odbc_result($curbee,4);
	$bedate1=odbc_result($curbee,6);
	$jjbu=substr($bedate1,6,2);
	$mmbu=substr($bedate1,4,2);
	$aabu=substr($bedate1,0,4);
	$numfact=odbc_result($curbee,19);
	$numfact1='00';
	$numfact2='0';
	if ($numfact >= 1000000) 
	{
		$numfact1=substr($numfact,0,2);
		$numfact2=substr($numfact,2,1);
		$numfact3=substr($numfact,3,4);
	}
	else
	{
		if ($numfact >= 1000000) 
		{
			$numfact1='0'.substr($numfact,0,1);
			$numfact2=substr($numfact,1,1);
			$numfact3=substr($numfact,2,4);
		}
		else
		{
			if ($numfact >= 10000) 
			{
				$numfact2=substr($numfact,0,1);
				$numfact3=substr($numfact,1,4);
			}
			else
			{
				$inumfact3 = 10000 + substr($numfact,0,4);
				$numfact3 = substr($inumfact3,0,4);
			}
		}
	}
	$mag=odbc_result($curbee,23);
	//////////////////////////////////////////////
	$reqbc="SELECT * FROM bcetre WHERE bccod=".$bccod." AND bcexe =".$bcexe;
	$curbc= odbc_exec($cnx,$reqbc);
	//Construction Date BC sous AAAAMMJJ
	$datebc= substr(odbc_result($curbc,6),6,2).substr(odbc_result($curbc,6),4,2).substr(odbc_result($curbc,6),0,3).'.'.substr(odbc_result($curbc,6),3,1);
	$qtach=$datebc.$numfact1;
	//*********************************************************************
	//                    ligne 0 
	//*********************************************************************
	$bccod1=$bccod+$depart;
	$reqin="INSERT INTO mvtbu_trf VALUES (".($becod+$depart)." , 1 , 0 , 'E' , ".$mag." , 9 , 'BU' , ".($depart + $becod)." , 1 , 0 , 'E' , ".
										  $jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '01".$bccod1."7',  '' , '' , ".$qtach." , '".$numfact2."' , '".
										  $numfact3."000000', '000000' , '0000000000' , '000000000000000000' , 0 , '0' , '000000')";
	echo $reqin;
	$curinsert= odbc_exec($cnx4,$reqin);
	//*********************************************************************
	//                    Detail 
	//*********************************************************************	
	$reqdet="SELECT * FROM beetrd  WHERE beexe=".$beexe." AND becod=".$becod;
	echo $reqdet;
	$curbedet= odbc_exec($cnx,$reqdet);
	$i=1;
	$sommeqte=0;
	while ( odbc_fetch_row($curbedet)) 
	{
		$becod=odbc_result($curbedet,1);
		$beexe=odbc_result($curbedet,2);
		$artcod=odbc_result($curbedet,4);
		$qte=odbc_result($curbedet,5);
		if ($artcod<10000000) $artcod1='0'.$artcod; 
		else $artcod1=$artcod;
		
		$requd="SELECT UDLIB FROM art a JOIN udist b ON  a.udcod = b.udcod WHERE a.artcod=".$artcod;
		$curud= odbc_exec($cnx,$requd);
		$nud=substr(odbc_result($curud,1),0,1);
		$reqnb="SELECT COUNT(*) FROM refart where artcod=".$artcod." and etatcod=1 and CONSTRUCT=1";
		$curnb=odbc_exec($cnx,$reqnb);
		$nbconst=odbc_result($curnb,1);
		if ($nbconst==1)
		{
			$reqcherch="SELECT a.constcod, b.ref 
						FROM const a JOIN  refart b  ON a.constcod= b.constcod
						WHERE artcod=".$artcod." AND b.etatcod=1 AND consttyp='v'";
			$curcher=odbc_exec($cnx,$reqcherch);
			$codconst=odbc_result($curcher,1);
			$refconst=odbc_result($curcher,2);
				
		}
		else
		{
			$reqnb1="SELECT COUNT(*) FROM refart where artcod=".$artcod." and etatcod=1 and CONSTRUCT=0";
			$curnb1=odbc_exec($cnx,$reqnb1);
			$nbfabri=odbc_result($curnb1,1);
			if ($nbfabri==1)
			{
				$reqcherch1="SELECT a.constcod, b.ref 
						FROM const a JOIN  refart b  ON a.constcod= b.constcod
						WHERE artcod=".$artcod." AND b.etatcod=1 and consttyp='p'";
				$curcher1=odbc_exec($cnx,$reqcherch1);
				$codfab=odbc_result($curcher1,1);
				$reffab=odbc_result($curcher1,2);
			}
					
		}
				
		if ($nbconst==1)
			$refar=substr($refconst,0,9);
		else 
			if ($nbfabri==1) $refar=substr($reffab,0,9);
			else $refar='';
		$somme= $artcod+$qte;
		if ($qte>0)
		{
			$reqindet="INSERT INTO mvtbu_trf VALUES (".($becod+$depart)." , 1 , ".$i." , 'E' , 
													 ".$mag." , 9 , 'BU' , ".($becod+$depart)." , 1 , ".$i." , 'E' , ".$jjbu." , ".$mmbu." , ".
													 $aabu." , ".$mag.", '".$refar."',  '' , '".$artcod1."' , ".$qte." , '".$nud."' , '', '' , '' , '' , ".
													 $somme." , '' , '')";
			echo '<br>'.$reqindet;
			$curinsertdet= odbc_exec($cnx4,$reqindet);
			$i++;
			$sommeqte+=$qte;
		}
		
		
	}
	
	//*********************************************************************
	//                    ligne 21 
	//*********************************************************************
	
	$reqin21="INSERT INTO mvtbu_trf VALUES (".($becod+$depart)." , 1 , 21 , 'E' , 
											".$mag." , 9 , 'BU' , ".($becod+$depart)." , 1 , 21 , 'E' , ".$jjbu." , ".$mmbu." , ".
											$aabu." , ".$mag.", '',  '' , '' , ".
											$sommeqte." , '' , '', '' , '' , '' , 0 , '' , '')";
		echo '<br>'.$reqin21;
		$curinsert21= odbc_exec($cnx4,$reqin21);
}
?>
</body>
</html>
