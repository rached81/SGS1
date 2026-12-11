	<?php include("../connect.php");die();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >
<table border="1" cellpadding="1" cellspacing="1" align="center" width="80%">
  <tr>

<td>code</td>
<td>mag</td>
<td>qte</td>
<td>date mvt</td>

</tr>
<?php
//$exe=date("Y");
$dateacc=date("Ymd");
$req="select * from artmag where magcod=01 and artcod > 77000000 and artcod < 77100000 order by artcod";
//echo $req;
$curgr= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curgr)) 
{
	$artcod=odbc_result($curgr,1);
	$magcod=odbc_result($curgr,2);
	$reqart="select * from art where artcod=".$artcod;
	$curart=odbc_exec($cnx,$reqart);
	$ud=odbc_result($curart,6);
	
	$req1="select * from MTart1 where codart = ".$artcod." and codmag = ".$magcod;
	//echo $req1;
	$curreq1= odbc_exec($cnx,$req1);
	if(odbc_fetch_row($curreq1) != null)
	{
		//$num=odbc_result($curreq1,1);
		$datemvt=odbc_result($curreq1,23);
		//$mag=odbc_result($curreq1,7);
		//$qtebcn=odbc_result($curreq1,10);
		//$natmvt=odbc_result($curreq1,13);
		$qtestk=odbc_result($curreq1,18);
		//$qterest=$qtestk-$qtebcn;
		echo '<tr><td>'.$artcod.'</td><td>'.$magcod.'</td><td>'.$qtestk.'</td><td>'.$datemvt.'</td></tr>';
		$reqint="insert into stkinit values (".$artcod." , ".$magcod." , 2010 , ".$qtestk." , '".$dateacc."' , ".$ud.")";
		echo $reqint;
	}
	else
	{
	echo '<tr><td>'.$artcod.'</td><td>pas de stock</td><td></td><td></td><td></td><td></td><td></td></tr>';
	}
	
}
	
?>
</table>

</body>
</html>
