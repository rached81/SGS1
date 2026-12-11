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
//echo $codgrp."code";
$req="select *  from artmag where magcod < 3 and artcod <99000000 and artcod >90000000";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$magcod= odbc_result($curart,2);
	$req2="select * from art where artcod=".$codart;
	$curart111= odbc_exec($cnx,$req2);
	$artud= odbc_result($curart111,6);
	$artexe=2010;
	$ini =00;
	$ent =00;
	$sort =00;
	$fin =00;
	$dateini=date("Ymd");
	
	$req="insert into stk values (".$codart." , ".$magcod." , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req;
	$curinsert= odbc_exec($cnx,$req);
	/*$req1="insert into stk values (".$codart." , 4620 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req1;
	$curinsert1= odbc_exec($cnx,$req1);
	$req2="insert into stk values (".$codart." , 4630 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req2;
	$curinsert2= odbc_exec($cnx,$req2);
	$req3="insert into stk values (".$codart." , 4640 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req3;
	$curinsert3= odbc_exec($cnx,$req3);
	$req4="insert into stk values (".$codart." , 4650 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req4;
	$curinsert4= odbc_exec($cnx,$req4);
	$req5="insert into stk values (".$codart." , 4660 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req5;
	$curinsert5= odbc_exec($cnx,$req5);
	$req6="insert into stk values (".$codart." , 4670 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req6;
	$curinsert36= odbc_exec($cnx,$req6);
	$req7="insert into stk values (".$codart." , 4680 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo $req7;
	$curinsert3= odbc_exec($cnx,$req7);*/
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
