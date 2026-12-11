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
$dateacc1 =date("Ymd");
$req1="select * from afanal1 order by CODE";
$cur1= odbc_exec($cnx,$req1);
while (odbc_fetch_row($cur1))     
{
$code= substr(odbc_result($cur1,1),0 , 5).'0'.substr(odbc_result($cur1,1),6 , 1);
$nom= substr(odbc_result($cur1,2), 0 , 100);
$req2="insert into affanal values('".$code."' , '".$nom."', '".$dateacc1."' , 1 , 5 , 2008)";
echo $req2;
$cur2=odbc_exec($cnx,$req2);
}
	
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
