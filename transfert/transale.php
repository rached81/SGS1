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

<td>S Alert</td>
<td>S Securit&eacute;</td>

</tr>
<?php
$exe=date("Y");

$req="select * from stkart where CODART>96000000 and CODART < 97000000 order by CODART ";
echo $req;
$curart= odbc_exec($cnx4,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,2);
	
	$artsa= odbc_result($curart,5);
	$artss= odbc_result($curart,6);
	
	
	
	$req1="update art set ARTSA=".$artsa." , ARTSS=".$artss."  where artcod=".$codart;
	echo $req1;
	//$curinsert= odbc_exec($cnx,$req1);
	echo '<tr><td>'.$codart.'</td><td>'.$artsa.'</td><td>'.$artss.'</td></tr>';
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
