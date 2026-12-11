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
<td>categorie</td>
<td>reference</td>
<td>U.D</td>
<td>S.A</td>
<td>S.S</td>
<td>Qte exist</td>
</tr>
<?php
//$exe=date("Y");
$dateacc=date("Ymd");
$req="select * from artmag where magcod=01 and artcod >77509999 and artcod <= 77999999 order by artcod";
echo $req;
$curgr= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curgr)) 
{
	$artcod=odbc_result($curgr,1);
	$magcod=odbc_result($curgr,2);
	$reqart="select * from art where artcod=".$artcod;
	$curart=odbc_exec($cnx,$reqart);
	$ud=odbc_result($curart,6);
	
	$req1="select * from mtart1 where codart = ".$artcod." and codmag = ".$magcod;
	echo $req1;
	$curreq1= odbc_exec($cnx,$req1);
	if(odbc_fetch_row($curreq1) != null)
	{
		$cate=odbc_result($curreq1,3);
		$refart=odbc_result($curreq1,6);
		$unite=odbc_result($curreq1,7);
		$sa=odbc_result($curreq1,10);
		$ss=odbc_result($curreq1,11);
		$qtestk=odbc_result($curreq1,18);
		
		
		echo '<tr><td>'.$artcod.'</td><td>'.$magcod.'</td><td>'.$cate.'</td><td>'.$refart.'</td><td>'.$unite.'</td><td>'.$sa.'</td><td>'.$ss.'</td><td>'.$qtestk.'</td></tr>';
		$reqint="insert into stkinit values (".$artcod." , ".$magcod." , 2010 , ".$qtestk." , '".$dateacc."' , ".$ud.")";
		echo $reqint;
		$curint= odbc_exec($cnx,$reqint);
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
