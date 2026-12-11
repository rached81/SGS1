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

$req="select * from mtart1  where CODART  < 96059999 and CODART > 96020000 order by codart";
echo $req;
$dateini=date("Ymd");
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$artetat= 1;
	$arttyp= 1;
	$artsa= odbc_result($curart,10);
	$artss= odbc_result($curart,11);
	//unit&eacute; de distribution
	$artud1= odbc_result($curart,7);
	switch ($artud1) 
	{ 
		case "P": $artud=01; break; 
		case "J": $artud=02; break; 
		case "M": $artud=11; break; 
		case "K": $artud=10; break; 
		case "L": $artud=12; break; 
		case "1": $artud=15; break; 
		case "H": $artud=17; break; 
		case "R": $artud=18; break; 
	}
	//hexonoration tva
	$artex01= odbc_result($curart,35);
	if ($artex01=='H') $artexo=01;
	else $artexo=02;
	//Mode de gestion
	$artmges1 = odbc_result($curart,13);
	if ($artmges1=='AU') $artmges=01;
	else $artmges=02;
	//groupe et sous groupe
	$codsgr=substr($codart, 2, 2);
	$codgr=substr($codart, 0, 2);
	$artdl=60;
	$artds=30;
	
	$artpu=odbc_result($curart,19);
	/*$artdatpu1=odbc_result($curart,16);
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
	else*/
	$artdatpu='';
	
	/*if(odbc_result($curart,4) > 0)
	{
		if(odbc_result($curart,3)<10)
		$mmmvt='0'.odbc_result($curart,3);
		else
		$mmmvt=odbc_result($curart,3);
		$artddm= odbc_result($curart,4).$mmmvt.'01';
	}
	else*/
	$artddm=odbc_result($curart,23);
	
	$artpump=odbc_result($curart,20);
	$artdatpump=$artdatpu;
	
	$artnum=substr($codart, 4, 3);
	//type dernier mvt
	$arttdm=odbc_result($curart,25);
	
	$arttva=01;
	$artcle=substr($codart, 7, 1);
	$artopecod=05;
	$artopeexe=2008;
	$artlib1= odbc_result($curart,5);
	$artlib= str_replace("'", " ",$artlib1);
	/*if (odbc_result($curart,7)< 10000000)
	$artdcr1 = '0'.odbc_result($curart,7); 
	else*/
	$artdcr = odbc_result($curart,21); 
	//$artdcr= substr($artdcr1, 4, 4) . substr($artdcr1, 2, 2) . substr($artdcr1, 0, 2);
	$artkit=03;
	$artdim='';	
	/*switch ($codsgr) 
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
	}*/
	$artdom=01;
	$artcmoy=$artss/($artds/30);
	$artnbv=1; 
	$req1="insert into art values (".$codart." , 1 , 1 , ".$artsa." , ".$artss." , ".$artud." , 01 , 01 , ".$codsgr." , ".$codgr." , 60 , 30 , ".$artpu." , '".$artdatpu."' , '".$artddm."' , ".$artpump." , '".$artdatpu."' , ".$artnum." , '".$arttdm."' , 01 , ".$artcle." , 5 , 2008 , '".$artlib."' , '".$artdcr."' , 03 , ' ' , ".$artdom." , ".$artcmoy.", 1)";
	echo $req1;
	//$curinsert= odbc_exec($cnx,$req1);
	$req22="insert into artmag values(".$codart." , 0001 , 01)";
	echo "<br>".$req22;
	//$curinsert22= odbc_exec($cnx,$req22);
	$req21="insert into stk values (".$codart." , 0001 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo "<br>".$req21;
	//$curinsert21= odbc_exec($cnx,$req21);
	//echo '<tr><td>'.$codart.'</td><td>'.$artetat.'</td><td>'.$arttyp.'</td><td>'.$codgr.'</td><td>'.$codsgr.'</td><td>'.$artnum.'</td><td>'.$artlib.'</td><td>'.$artdcr.'</td><td>'.$arttdm.'</td><td>'.$artud.'</td><td>'.$artsa.'</td><td>'.$artss.'</td><td>'.$artdl.'jours</td><td>'.$artds.'jours</td></tr>';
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
