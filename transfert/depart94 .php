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
<td>S Securit�</td>
<td> DL </td>
<td> DS </td>

</tr>
<?php
$exe=date("Y");

$req="select *  from mtart1  where CODART  < 96059999 and CODART > 96020000 order by codart";
echo $req;
$dateini=date("Ymd");
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$magcod= 02;
	$cate=odbc_result($curart,3);
	$refart=odbc_result($curart,6);
	$unite=odbc_result($curart,7);
	$sa=odbc_result($curart,10);
	$ss=odbc_result($curart,11);
	$qtestk=odbc_result($curart,18);
	//unit� de distribution
	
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
	
	
	
	$dateacc1 =date("Ymd");
	
	$requd="select * from art where artcod=".$code1;
	$curud=odbc_exec($cnx,$requd);
	$ud=odbc_result($curud,6);
	
	die();
	$reqint="insert into stkinit values (".$code1." , 02 , 2010 , ".$qtestk." , '".$dateacc1."' , ".$ud.")";
	echo $reqint;
	$curint= odbc_exec($cnx,$reqint);
	
	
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
