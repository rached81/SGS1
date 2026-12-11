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

$req="select P1IN2008.P1CODART , P1IN2008.P1DESIGN , P1IN2008.P1MMMVT , P1IN2008.P1AAMVT , P1IN2008.P1CODFR1 , P1IN2008.P1REFFR1 , P1IN2008.P1DATCR , P2INDC08.UDIST, P2INDC08.STKALERT, P2INDC08.STKSEC, P2INDC08.DELSEC , P2INDC08.DELLIV, P2INDC08.DATALERT , P2INDC08.PRIXU , P2INDC08.PUMPACT  , P2INDC08.DATPUMPA   from P1IN2008  ,P2INDC08  where P1IN2008.P1CODART = P2INDC08.CODART and P1CODART < 84400000 and P1CODART > 84300000";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$artetat= 1;
	$arttyp= 1;
	$artsa= odbc_result($curart,9);
	$artss= odbc_result($curart,10);
	$artud1= odbc_result($curart,8);
	switch ($artud1) 
	{ 
		case "P": $artud=01; break; 
		case "J": $artud=02; break; 
		case "M": $artud=11; break; 
		case "K": $artud=10; break; 
		case "L": $artud=12; break; 
		case "1": $artud=15; break; 
		case "H": $artud=17; break; 
	}
	$artexo=01;
	$artmges = 01;
	$codsgr=substr($codart, 1, 2);
	$codgr='0'.substr($codart, 0, 1);
	$artdl=60;
	$artds=30;
	$artpu=odbc_result($curart,14);
	$artdatpu1=odbc_result($curart,16);
	if($artdatpu1 > 0)
	{
		$jjpu=substr($artdatpu1, 0, 2);
		$jj1pu=substr($artdatpu1, 0, 1);
		$mmpu=substr($artdatpu1, 2, 2);
		$aapu=substr($artdatpu1, 4, 4);
		if($jj1p != null)
		$jjpu='0'.$jjpu;
		$artdatpu=$aapu.$mmpu.$jjpu;
	}
	else
	$artdatpu='';
	
	if(odbc_result($curart,4) > 0)
	{
		if(odbc_result($curart,3)<10)
		$mmmvt='0'.odbc_result($curart,3);
		else
		$mmmvt=odbc_result($curart,3);
		$artddm= odbc_result($curart,4).$mmmvt.'01';
	}
	else
	$artddm='';
	
	$artpump=odbc_result($curart,15);
	$artdatpump=$artdatpu;
	$artnum=substr($codart, 3, 3);
	$arttdm='c';
	$arttva=01;
	$artcle=substr($codart, 6, 1);
	$artopecod=05;
	$artopeexe=2008;
	$artlib= odbc_result($curart,2);
	if (odbc_result($curart,7)< 10000000)
	$artdcr1 = '0'.odbc_result($curart,7); 
	else
	$artdcr1 = odbc_result($curart,7); 
	$artdcr= substr($artdcr1, 4, 4) . substr($artdcr1, 2, 2) . substr($artdcr1, 0, 2);
	$artkit=03;
	$artdim='';	
	switch ($codsgr) 
	{ 
		case 11: $artdom=01; break; 
		case 12: $artdom=01; break; 
		case 13: $artdom=01; break;
		case 14: $artdom=01; break; 
		case 15: $artdom=01; break; 
		case 31: $artdom=01; break; 
		case 41: $artdom=01; break;
		case 51: $artdom=01; break;
		case 52: $artdom=01; break;
		case 61: $artdom=01; break;
		case 62: $artdom=02; break;
		case 71: $artdom=02; break;
		case 72: $artdom=02; break;
		case 81: $artdom=01; break;
		case 91: $artdom=04; break;
		case 93: $artdom=04; break;
	}
	$artcmoy=$artss/($artds/30);
	$artnbv=1; 
	$req1="insert into art values (".$codart." , 1 , 1 , ".$artsa." , ".$artss." , ".$artud." , 01 , 01 , ".$codsgr." , ".$codgr." , 60 , 30 , ".$artpu." , '".$artdatpu."' , '".$artddm."' , ".$artpump." , '".$artdatpu."' , ".$artnum." , 'c' , 01 , ".$artcle." , 5 , 2008 , '".$artlib."' , '".$artdcr."' , 03 , ' ' , ".$artdom.", ".$artcmoy.", 1)";
	echo $req1;
	$curinsert= odbc_exec($cnx,$req1);
	echo '<tr><td>'.$codart.'</td><td>'.$artetat.'</td><td>'.$arttyp.'</td><td>'.$codgr.'</td><td>'.$codsgr.'</td><td>'.$artnum.'</td><td>'.$artlib.'</td><td>'.$artdcr.'</td><td>'.$artddm.'</td><td>'.$artud.'</td><td>'.$artsa.'</td><td>'.$artss.'</td><td>'.$artdl.'jours</td><td>'.$artds.'jours</td></tr>';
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
