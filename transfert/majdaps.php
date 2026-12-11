<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7" >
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
echo $codgrp."code";
$req1="delete from dapd";
$cur1= odbc_exec($cnx,$req1);

$req="select *from dapd1";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$dapcod= odbc_result($curart,1);
	$dapexe= odbc_result($curart,2);
	$artcod= odbc_result($curart,3);
	$artseq= odbc_result($curart,4);
	$qtecom= odbc_result($curart,5);
	$qteprop= odbc_result($curart,6);
	$artud= odbc_result($curart,7);
	$artref= odbc_result($curart,8);
	$qteliv= odbc_result($curart,9);
	$artnot= odbc_result($curart,10);
	$etabon= odbc_result($curart,11);
	
	$reqd="insert into dapd values (".$dapcod." , ".$dapexe." , ".$artcod." , ".$artseq." , ".$qtecom." , ".$qteprop." , ".$artud." , '".$artref."' , ".$qteliv." , '".$artnot."' , ".$etabon.")";
	echo $reqd;
	$curinsert= odbc_exec($cnx,$reqd);	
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
