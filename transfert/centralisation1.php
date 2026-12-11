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

	$req="insert into HISTMAJART values (65 , '20090414' , 1 , 20 , 2009)";
	echo $req;
	$curinsert= odbc_exec($cnx,$req);
	
	$req1="insert into HISTMAJART values (67 , '20090414' , 1 , 20 , 2009)";
	echo $req1;
	$curinsert1= odbc_exec($cnx,$req1);
	
	$req2="insert into HISTMAJART values (68 , '20090414' , 1 , 20 , 2009)";
	echo $req2;
	$curinsert2= odbc_exec($cnx,$req2);
	
	$req3="insert into HISTMAJART values (77 , '20090414' , 1 , 20 , 2009)";
	echo $req3;
	$curinsert3= odbc_exec($cnx,$req3);
	
	$req4="insert into HISTMAJART values (80 , '20090414' , 1 , 20 , 2009)";
	echo $req4;
	$curinsert4= odbc_exec($cnx,$req4);
	
	$req5="insert into HISTMAJART values (81 , '20090414' , 1 , 20 , 2009)";
	echo $req5;
	$curinsert5= odbc_exec($cnx,$req5);
	
	$req6="insert into HISTMAJART values (82 , '20090414' , 1 , 20 , 2009)";
	echo $req6;
	$curinsert36= odbc_exec($cnx,$req6);
	
	$req7="insert into HISTMAJART values (83 , '20090414' , 1 , 20 , 2009)";
	echo $req7;
	$curinsert3= odbc_exec($cnx,$req7);
	
	$req8="insert into HISTMAJART values (90 , '20090414' , 1 , 20 , 2009)";
	echo $req8;
	$curinsert8= odbc_exec($cnx,$req8);
	
	$req9="insert into HISTMAJART values (91 , '20090414' , 1 , 20 , 2009)";
	echo $req9;
	$curinsert9= odbc_exec($cnx,$req9);
	
	$req10="insert into HISTMAJART values (92 , '20090414' , 1 , 20 , 2009)";
	echo $req10;
	$curinsert10= odbc_exec($cnx,$req10);
	
	$req11="insert into HISTMAJART values (93 , '20090414' , 1 , 20 , 2009)";
	echo $req11;
	$curinsert11= odbc_exec($cnx,$req11);
	
	$req12="insert into HISTMAJART values (94 , '20090414' , 1 , 20 , 2009)";
	echo $req12;
	$curinsert12= odbc_exec($cnx,$req12);
	
	$req13="insert into HISTMAJART values (95 , '20090414' , 1 , 20 , 2009)";
	echo $req13;
	$curinsert13= odbc_exec($cnx,$req13);
	
	$req14="insert into HISTMAJART values (97 , '20090414' , 1 , 20 , 2009)";
	echo $req14;
	$curinsert14= odbc_exec($cnx,$req14);
	
	$req15="insert into HISTMAJART values (98 , '20090414' , 1 , 20 , 2009)";
	echo $req15;
	$curinsert15= odbc_exec($cnx,$req15);
	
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
