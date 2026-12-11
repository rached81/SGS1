<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  bgcolor="#ffffff">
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
<td>S Securité</td>
<td> DL </td>
<td> DS </td>

</tr>
<?php
//$exe=date("Y");

/*
$req5="insert into sgrp values (00  , 'Composant électronique' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req5);
$req6="insert into sgrp values (01  , 'Télécommande stationnaire' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req6);



$req7="insert into sgrp values (02  , 'Oblitérateur stationnaire' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req7);

$req8="insert into sgrp values (03  , 'Alimentation électrique' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req8);

$req9="insert into sgrp values (04  , 'Composant électrique' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req9);

$req10="insert into sgrp values (05 , 'Composant électrique' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req10);
*/
$req11="insert into sgrp values (07  , 'Pièce mécanique' , '20081223' , 1 , 5 , 2008 , 98)";
$curart= odbc_exec($cnx,$req11);


$req12="delete from sgrp where sgrcod = 06 and grpcod = 98";
$curart= odbc_exec($cnx,$req12);

/*$req12="update sgrp set SGRLIB = 'Signalisation & sous station' where grpcod = 82";
$curart= odbc_exec($cnx,$req12);*/



/*
$req13="insert into sgrp values (08  , 'Tube inox' , '20081223' , 1 , 5 , 2008 , 95)";
$curart= odbc_exec($cnx,$req13);;

$req14="insert into sgrp values (09  , 'Pressostat' , '20081223' , 1 , 5 , 2008 , 95)";
$curart= odbc_exec($cnx,$req14);
$req15="insert into sgrp values (10  , 'Valve' , '20081223' , 1 , 5 , 2008 , 95)";
$curart= odbc_exec($cnx,$req15);

$req16="insert into sgrp values (11  , 'Pneumatique' , '20081223' , 1 , 5 , 2008 , 95)";
$curart= odbc_exec($cnx,$req16);

$req17="insert into sgrp values (12  , 'Pneumatique' , '20081223' , 1 , 5 , 2008 , 95)";
$curart= odbc_exec($cnx,$req17);

$req18="insert into sgrp values (13  , 'Carrosserie' , '20081223' , 1 , 5 , 2008 , 95)";
$curart= odbc_exec($cnx,$req18);
/*
$req19="insert into sgrp values (14  , 'Contacteur' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req19);

$req20="insert into sgrp values (16  , 'Contacteur' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req20);
$req21="insert into sgrp values (17  , 'Diode' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req21);

$req22="insert into sgrp values (18  , 'Diode' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req22);
$req23="insert into sgrp values (19  , 'Contact de mise à terre' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req23);
$req24="insert into sgrp values (20  , 'Résistance de chantage' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req24);

$req27="insert into sgrp values (21  , 'Résistance de freinage' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req27);

$req28="insert into sgrp values (30  , 'Convertisseur de signaux' , '20081223' , 1 , 5 , 2008 , 93)";
$curart= odbc_exec($cnx,$req28);
/*
$req29="insert into sgrp values (61  , 'Transistor' , '20081223' , 1 , 5 , 2008 , 92)";
$curart= odbc_exec($cnx,$req29);
/*
$req30="insert into sgrp values (25  , 'Horloge et Compteur' , '20081223' , 1 , 5 , 2008 , 92)";
$curart= odbc_exec($cnx,$req30);

$req31="insert into sgrp values (26  , 'Générateur d'impulsion' , '20081223' , 1 , 5 , 2008 , 92)";
$curart= odbc_exec($cnx,$req31);
$req32="insert into sgrp values (27  , 'Etage entrée analogique' , '20081223' , 1 , 5 , 2008 , 92)";
$curart= odbc_exec($cnx,$req32);*/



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
