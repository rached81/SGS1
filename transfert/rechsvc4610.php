<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >
<table><tr>
<td>Code</td>
<td>Etat</td>
<td>Type</td>
<td>Groupe</td>
<td>Sous groupe</td>
<td>Num</td>
<td>Designation</td>
<td>Date cr</td>
<td>Date mvt</td>
<td>Ud</td>
<td>S Alert</td>
<td>S Securit&eacute;</td>
<td> DL </td>
<td> DS </td>

</tr>
<?php
$exe=date("Y");

$req="select * from  SUTIL  where SUTICOD < 3300000 and SUTICOD >= 3200000 order by SUTICOD";
echo $req;
$curart= odbc_exec($cnx,$req);
$ct=0;
while ( odbc_fetch_row($curart)) 
{
	$svccod= odbc_result($curart,1);
	//$artseq= odbc_result($curart,2);
	
	/*$req1="select count(*) from artmag where artcod= ".$codart." and magcod=4610";
	//echo $req1;
	$curinsert= odbc_exec($cnx,$req1);
	$nb=odbc_result($curinsert,1);
	if($nb==0)
	{*/
		//echo "<br>".$codart;
		$req2="insert into svcmag values (".$svccod." , 01 , 1)";
		echo $req2;
		$curinsert2= odbc_exec($cnx,$req2);
		$ct=$ct+1;
	//}
}
echo "nb total =".$ct;
	
?>
</table><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
