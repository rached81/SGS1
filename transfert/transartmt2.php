	<?php include("../connect.php");
	function Nval($val_entree) {
switch ($val_entree) 
	{ 
	case 0: 
	return(0);
	break; 
	case 1: 
	return(2);
	break; 
	case 2: 
	return(4);
	break;
	case 3: 
	return(6);
	break;
	case 4: 
	return(8);
	break;
	case 5: 
	return(1);
	break;
	case 6: 
	return(3);
	break;
	case 7: 
	return(5);
	break;
	case 8: 
	return(7);
	break;
	default: 
	return(9);
	break; 
	} 
}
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
	
	$numa=substr($codart, 4, 3);
	$codsgr=substr($codart, 2, 2);
	$codgr=substr($codart, 0, 2);
	$codsgr1=$codsgr+3;
	$codgr1=94;
	
	
	$gr2=0;
	$gr1=0;
	$sgr2=0;
	$sgr1=0;
	$gr2=$codgr1%10;
	$gr1=($codgr1-$gr2)/10;
	$sgr2=$codsgr1%10;
	$sgr1=($codsgr1-$sgr2)/10;
	$cent=0;
	$dix=0;
	$n12=0;
	if ($numa>=100)
		$cent=($numa-($numa%10)-(($numa-($numa%10))%100))/100;
	else $cent=0;
		//echo $numarticle[5]."a";
	$n11=($numa-($numa%10))/10;
		//echo $n11;
		
	if ($numa>=10)
		$dix=($numa-($cent*100)-($numa%10))/10;
	else $dix=0;
	$n12=$numa%10;
	
	$Vcal1 = Nval($gr1);
		//echo $Vcal1 . '<br>';
	$Vcal2 = Nval($sgr1);
		//echo $Vcal2 . '<br>';
	$Vcal3 = Nval($cent);
		//echo $Vcal3 . '<br>';
	$Vcal4 = Nval($n12);
		//echo $Vcal4 . '<br>';
	$som=($Vcal1)+$gr2+($Vcal2)+$sgr2+($Vcal3)+$dix+($Vcal4);
		//echo $som;
	if(($som%10)==0)
	$cle=0;
	else
	{
		$dixene=($som-($som%10))/10;
		$dixene++;
		$dixene1=$dixene*10;
		$cle=$dixene1-$som;
	}
	$code1=$gr1.$gr2.$sgr1.$sgr2.$cent.$dix.$n12.$cle;
	
	
	
	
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
	$req1="insert into art values (".$code1." , 1 , 1 , ".$artsa." , ".$artss." , ".$artud." , 01 , 01 , ".$codsgr1." , ".$codgr1." , 60 , 30 , ".$artpu." , '".$artdatpu."' , '".$artddm."' , ".$artpump." , '".$artdatpu."' , ".$numa." , '".$arttdm."' , 01 , ".$artcle." , 5 , 2008 , '".$artlib."' , '".$artdcr."' , 03 , ' ' , ".$artdom." , ".$artcmoy.", 1)";
	echo $req1;
	$curinsert= odbc_exec($cnx,$req1);
	$req22="insert into artmag values(".$code1." , 0002 , 01)";
	echo "<br>".$req22;
	$curinsert22= odbc_exec($cnx,$req22);
	$req21="insert into stk values (".$code1." , 0002 , 2010 , 00, '".$dateini."' , 00 , 00 , 00 , ".$artud.")";
	echo "<br>".$req21;
	$curinsert21= odbc_exec($cnx,$req21);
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
