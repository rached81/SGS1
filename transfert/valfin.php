	<?php include("../connect.php");
	//$annee1=date("y");
	$annee1=10; // 11  (num du BE )
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php
$exe=date("Y");
//exempl local 148
//$req="select ARTCOD, ARTPUMP, ARTDPUMP  from art where GRPCOD in (10 , 55 , 65 , 77, 80, 81, 82, 83, 90, 91, 92 , 93, 94, 95, 97, 98) order by ARTCOD";
$req="select ARTCOD, ARTPUMP, ARTDPUMP  from art where GRPCOD in(90, 91, 92, 93, 94, 95, 97, 98)  order by ARTCOD";
//$req="select * from BEE where beexe=2010 and becod >= 580 and becod < 582 and magcod >2 order by becod";
echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$artcod=odbc_result($curbee,1);
	$pump=odbc_result($curbee,2);
	$datepump=odbc_result($curbee,3);
	//$bcexe=odbc_result($curbee,4);
	
	echo "<br> art ".$artcod." pump".$pump." date ".$datepump;
	//$req2="select  *  from HISTPUMP where ARTCOD=".$artcod." and OPEEXE = 2010 order by SEQPUMP DESC";
	if (($datepump > '20101231') and ($datepump <= '20111231'))
	{
	$req2="select  *  from HISTPUMP where ARTCOD=".$artcod." and DATEPUMP < '20101231' order by DATEPUMP DESC";
	echo $req2;
	$curhist= odbc_exec($cnx,$req2);
	
	$row_Record = odbc_fetch_row($curhist);
	if ( $row_Record != null ) 
	{
	//while ( odbc_fetch_row($curhist)) 
	//{
	$pumphist=odbc_result($curhist,3);
	$datephist=odbc_result($curhist,2);
	$exer=odbc_result($curhist,7);
	
	echo "<br> hist : ".$pumphist." date ".$datephist."exercice".$exer;
	//  insertion dans val fin 
	$reqinsert="update valfin set ARTPUMP=".$pumphist." where ARTCOD=".$artcod;
	echo "<br>".$reqinsert;
	
	}
	else
	{
	$reqinsert="update valfin set ARTPUMP=".$pump." where ARTCOD=".$artcod;
	echo "<br>".$reqinsert;
	}
	
	}
	else
	{
	$reqinsert="update valfin set ARTPUMP=".$pump." where ARTCOD=".$artcod;
	echo "<br>".$reqinsert;
	}
	
	$curinsert= odbc_exec($cnx,$reqinsert);

	
}
?>
</body>
</html>