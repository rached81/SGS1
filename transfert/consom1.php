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

$req="select * from COMSOM09  where gr=67 order by CODART";
//echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,2);
	$coms= odbc_result($curart,4);
	$comoy= odbc_result($curart,5);
	
	$req11="update art set ARTCMOY =".$comoy." where artcod =".$codart;
	//echo $req11;
	$curinsert= odbc_exec($cnx,$req11);
	
}

$req2="select * from sass  where gr=67 order by CODART";
//echo $req2;
$curart2= odbc_exec($cnx,$req2);
while ( odbc_fetch_row($curart2)) 
{
	$codart1= odbc_result($curart2,2);
	$sa= odbc_result($curart2,4);
	$ss= odbc_result($curart2,5);
	
	$req13="update art set ARTSA =".$sa." , ARTSS=".$ss." where artcod =".$codart1;
	echo $req13;
	$curinsert2= odbc_exec($cnx,$req13);
	
}	
?><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
