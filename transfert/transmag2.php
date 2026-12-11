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

$req="select artcod from art  where grpcod =94 order by artcod";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$req1="insert into artmag values (".$codart." , 0002 , 01)";
	echo $req1;
	$curinsert1= odbc_exec($cnx,$req1);
	/*$req2="insert into artmag values (".$codart." , 4620 , 02)";
	echo $req2;
	$curinsert2= odbc_exec($cnx,$req2);
	$req3="insert into artmag values (".$codart." , 4630 , 03)";
	echo $req3;
	//$curinsert3= odbc_exec($cnx,$req3);
	$req4="insert into artmag values (".$codart." , 4640 , 04)";
	echo $req4;
	$curinsert4= odbc_exec($cnx,$req4);
	$req5="insert into artmag values (".$codart." , 4650 , 05)";
	echo $req5;
	//$curinsert5= odbc_exec($cnx,$req5);
	$req6="insert into artmag values (".$codart." , 4660 , 06)";
	echo $req6;
	//$curinsert6= odbc_exec($cnx,$req6);
	$req7="insert into artmag values (".$codart." , 4670 , 07)";
	echo $req7;
	$curinsert7= odbc_exec($cnx,$req7);
	$req8="insert into artmag values (".$codart." , 4680 , 08)";
	echo $req8;
	//$curinsert8= odbc_exec($cnx,$req8);*/
	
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
