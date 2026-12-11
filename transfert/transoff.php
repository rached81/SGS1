<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >

<?php
$exe=date("Y");

$reqof=" Select * from offe1 ";
$curof= odbc_exec($cnx,$reqof);
while (odbc_fetch_row($curof))
{
	$code= odbc_result($curof,1);
	$exeoff= odbc_result($curof,2);
	$dpcod= odbc_result($curof,3);
	$dpexe= odbc_result($curof,4);
	$frscod= odbc_result($curof,5);
	$datoff= odbc_result($curof,6);
	$numoff= odbc_result($curof,9);
	$offnote= odbc_result($curof,10);
	$dvalidoff= odbc_result($curof,11);
	$mpaioff= odbc_result($curof,12);
	$mlivoff= odbc_result($curof,13);
	$codoper =odbc_result($curof,7);
	$exeoper =odbc_result($curof,8);
	$reffrs =odbc_result($curof,14);
	$totremise =odbc_result($curof,15);
	$datecr =odbc_result($curof,14);
	
	$aaoff=substr($datoff,0,4);
	$mmoff=substr($datoff,4,2);
	$jjoff=substr($datoff,6,2);
	$aaoffval=substr($dvalidoff,0,4);
	$mmoffval=substr($dvalidoff,4,2);
	$jjoffval=substr($dvalidoff,6,2);
	// l'insertion de l entete
	
	//
	$req="insert into offe values (".$code." , ".$exeoff." , ".$dpcod." , ".$dpexe." , ".$frscod.",'".$datoff."',".$codoper." , ".$exeoper." , ".$numoff.",'".$offnote."' , '".$dvalidoff."',".$mpaioff." , ".$mlivoff." , '".$reffrs."' , ".$totremise.", '".$datecr."' , 0)";
	$cur= odbc_exec($cnx,$req );
	
	///////////////////////////////////
	
	$reqart='select * from offd where offexe = '.$exeoff.' and offcod='.$code.' order by offseq';
	$curart= odbc_exec($cnx,$reqart );
	$nart=0;
	$totht=0;
	$tottc=0;
	while (odbc_fetch_row($curart))
	{
		$codart=odbc_result($curart,5);
		//$udart=odbc_result($curart,6);
		$seqart=odbc_result($curart,3);
		$qteart=odbc_result($curart,4);
		$puhtart=odbc_result($curart,6);
		$tvaart=odbc_result($curart,7);
		$marqart=odbc_result($curart,9);
		$dlart=odbc_result($curart,10);
		$remise=odbc_result($curart,11);
		//echo 'tva'.$tvaart;
		//$refart=odbc_result($curart,9);
		$nart=$nart+1; 
		$reqlib="select * from art where artcod =".$codart;
		$curlib= odbc_exec($cnx,$reqlib);
		$row_Recordsetlib = odbc_fetch_row($curlib);
		if ( $row_Recordsetlib != null ) 
		{
			$artlib = odbc_result($curlib,24);
		}
		$reqcom='select QTECOM from dpd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and artcod ='.$codart;
		$curcom= odbc_exec($cnx,$reqcom);
		$qtecom= (int) odbc_result($curcom,1);
	}

}

?>
</body>
</html>
