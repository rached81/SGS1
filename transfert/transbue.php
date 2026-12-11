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

$req="select * from bee1  where beexe=2010 order by becod";
echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,3);
	$bcexe=odbc_result($curbee,4);
	$beetat=odbc_result($curbee,5);
	$bedate1=odbc_result($curbee,6);
	$bedaterec=odbc_result($curbee,7);
	$typachat=odbc_result($curbee,8);
	$fass=odbc_result($curbee,9);
	$ftr=odbc_result($curbee,10);
	$fdou=odbc_result($curbee,11);
	$flta=odbc_result($curbee,12);
	$transit=odbc_result($curbee,13);
	$fdivers=odbc_result($curbee,14);
	$totfrais=odbc_result($curbee,15);
	$nbfol=odbc_result($curbee,16);
	$numbl=odbc_result($curbee,17);
	$numfact=odbc_result($curbee,18);
	$opecod=odbc_result($curbee,19);
	$opeexe=odbc_result($curbee,20);
	$mag=odbc_result($curbee,21);
	$joucod=odbc_result($curbee,22);
	$jouexe=odbc_result($curbee,23);
	$reqin="insert into bee values (".$becod." , ".$beexe." , ".$bccod." , ".$bcexe.", 1 , '".$bedate1."' , '".$bedaterec."' , '' , 1 , ".$ftr.", ".$fdivers.", ".$totfrais." , '".$numbl."', '' , '".$numfact."' , '' , ".$opecod." , ".$opeexe."  , ".$mag."  , '".$joucod."' , ".$jouexe." )";
	echo $reqin;
	$curinsert= odbc_exec($cnx,$reqin);
	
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
