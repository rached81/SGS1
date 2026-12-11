<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  bgcolor="#ffffff">
<?php
$exe=date("Y");

$req="select CODART, REFART from mtart  where CODART  < 55999999 and CODART > 55000000  order by codart";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$refart1= odbc_result($curart,2);
	$refart2=substr($refart1,0,40);
	$refart= str_replace("'", " ",$refart2);
	$const= 65;
	$dateacc1 =date("Ymd");
	
	$req1="insert into refart values (".$const." , ".$codart." , '".$refart."' , '".$dateacc1."' , 1 , 1)";
	echo $req1;
	//$curinsert= odbc_exec($cnx,$req1);
	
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
