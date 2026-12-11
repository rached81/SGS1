	<?php include("../connect.php");
	//$annee1=date("y");
	$annee1=0; // 11  (num du BE )
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php
$exe=date("Y");
//exempl de 1 à 569 avec ==>10
//$req="select * from BEE where beexe=2010 and becod = 19 and magcod >2 order by becod";
$req="select * from BEE where beexe=2011 and becod >= 1 and magcod >2 order by becod";
echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,3);
	$bcexe=odbc_result($curbee,4);
	
	//////////////////////////////////////////////
	$reqbc="select * from bce where bccod=".$bccod." and bcexe =".$bcexe;
	$curbc= odbc_exec($cnx,$reqbc);
	$frs_cod=odbc_result($curbc,9);
	$datebc= substr(odbc_result($curbc,6),6,2).substr(odbc_result($curbc,6),4,2).substr(odbc_result($curbc,6),0,4);
	

	$beetat=odbc_result($curbee,5);
	$bedate1=odbc_result($curbee,6);
	$jjbu=substr($bedate1,6,2);
	$mmbu=substr($bedate1,4,2);
	$aabu=substr($bedate1,0,4);
	$bedaterec=odbc_result($curbee,7);
	$bedateval=odbc_result($curbee,8);
	$typachat=odbc_result($curbee,9);
	$ftr=odbc_result($curbee,10);
	$fdivers=odbc_result($curbee,11);
	$totfrais=odbc_result($curbee,12);
	$numbl=odbc_result($curbee,13);

	if ($numbl<10) 
	{
	$numbl1='00';
	$numbl2='0';
	$numbl3='000'.substr($numbl,0,1);
	}
	
	else if ($numbl<100) 
	{
	$numbl1='00';
	$numbl2='0';
	$numbl3='00'.substr($numbl,0,2);
	}
	
	else if ($numbl<1000) 
	{
	$numbl1='00';
	$numbl2='0';
	$numbl3='0'.substr($numbl,0,3);
	}
	
	else if ($numbl<10000) 
	{
	$numbl1='00';
	$numbl2='0';
	$numbl3=substr($numbl,0,4);
	}
	
	else if ($numbl<100000) 
	{
	$numbl1='00';
	$numbl2=substr($numbl,0,1);
	$numbl3=substr($numbl,1,4);
	}
	
	else if ($numbl<1000000) 
	{
	$numbl1='0'.substr($numbl,0,1);
	$numbl2=substr($numbl,1,1);
	$numbl3=substr($numbl,2,4);
	}
	
	else 
	{
	$numbl1=substr($numbl,0,2);
	$numbl2=substr($numbl,2,1);
	$numbl3=substr($numbl,3,4);
	}
	
	$qtach=$datebc.$numbl1;
	$datebl=odbc_result($curbee,14);
	$numfact=odbc_result($curbee,15);
	$datefact=odbc_result($curbee,16);
	$opecod=odbc_result($curbee,17);
	$opeexe=odbc_result($curbee,18);
	$mag=odbc_result($curbee,19);
	$joucod=odbc_result($curbee,20);
	$jouexe=odbc_result($curbee,21);
	$valtot=odbc_result($curbee,22);
	
$c_code="0000";
switch ($frs_cod)
{
	case 101:$c_code="1757";
		break;
	case 1069:$c_code="1225";
		break;
	case 1083:$c_code="1242";
		break;
	case 1112:$c_code="1461";
		break;
	case 1123:$c_code="3556";
		break;
	case 1161:$c_code="1536";
		break;
	case 1162:$c_code="1726";
		break;
	case 1387:$c_code="1286";
		break;
	case 1430:$c_code="1891";
		break;
	case 1433:$c_code="1874";
		break;
	case 1447:$c_code="1733";
		break;
	case 1459:$c_code="3948";
		break;
	case 1909:$c_code="1018";
		break;
	case 1910:$c_code="1019";
		break;
	case 1936:$c_code="1100";
		break;
	case 1952:$c_code="1137";
		break;
	case 1969:$c_code="1170";
		break;
	case 1993:$c_code="1225";
		break;
	case 2006:$c_code="1244";
		break;
	case 2007:$c_code="1245";
		break;
	case 2088:$c_code="1421";
		break;
	case 2127:$c_code="1526";
		break;
	case 2144:$c_code="1545";
		break;
	case 2159:$c_code="1563";
		break;
	case 2172:$c_code="1611";
		break;
	case 2214:$c_code="1685";
		break;
	case 2222:$c_code="1700";
		break;
	case 2235:$c_code="1715";
		break;
	case 2243:$c_code="1724";
		break;
	case 2249:$c_code="1734";
		break;
	case 226:$c_code="1575";
		break;
	case 227:$c_code="1257";
		break;
	case 2340:$c_code="1838";
		break;
	case 2344:$c_code="1842";
		break;
	case 2347:$c_code="1845";
		break;
	case 2364:$c_code="1885";
		break;
	case 2376:$c_code="1907";
		break;
	case 2399:$c_code="1937";
		break;
	case 2401:$c_code="1939";
		break;
	case 2402:$c_code="1940";
		break;
	case 245:$c_code="1226";
		break;
	case 2467:$c_code="3082";
		break;
	case 246:$c_code="1571";
		break;
	case 2855:$c_code="3739";
		break;
	case 295:$c_code="1324";
		break;
	case 3191:$c_code="1763";
		break;
	case 3438:$c_code="1282";
		break;
	case 3482:$c_code="1235";
		break;
	case 3620:$c_code="1886";
		break;
	case 3622:$c_code="1567";
		break;
	case 3628:$c_code="1785";
		break;
	case 3636:$c_code="1286";
		break;
	case 3639:$c_code="1856";
		break;
	case 3646:$c_code="1704";
		break;
	case 3649:$c_code="1685";
		break;
	case 3654:$c_code="3556";
		break;
	case 3655:$c_code="3070";
		break;
	case 3657:$c_code="1871";
		break;
	case 3660:$c_code="1841";
		break;
	case 3666:$c_code="1794";
		break;
	case 3671:$c_code="1528";
		break;
	case 3673:$c_code="1861";
		break;
	case 3678:$c_code="1810";
		break;
	case 3682:$c_code="1690";
		break;
	case 3684:$c_code="1461";
		break;
	case 3694:$c_code="1007";
		break;
	case 3699:$c_code="1882";
		break;
	case 3700:$c_code="1687";
		break;
	case 3704:$c_code="1151";
		break;
	case 3721:$c_code="1100";
		break;
	case 3727:$c_code="1237";
		break;
	case 3730:$c_code="3130";
		break;
	case 3736:$c_code="1817";
		break;
	case 3765:$c_code="1682";
		break;
	case 3777:$c_code="1761";
		break;
	case 45:$c_code="1553";
		break;
	case 748:$c_code="1422";
		break;
	default:
		$c_code= $frs_cod;
}

	//KKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKK*
	//                    ligne 0 
	//KKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKK*
	$bccod1=$annee1.$bccod;
	if($bccod<10) $bccod1='000'.$annee1.$bccod;
	else if($bccod<100) $bccod1='00'.$annee1.$bccod;
	else if($bccod<1000) $bccod1='0'.$annee1.$bccod;
	
//$reqin="insert into BUV2011 values (".($annee1+$becod)." , 1 , 0 , 'E' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 0 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '01".$bccod1."0',  '' , '' , ".$qtach." , '".$numbl2."' , '".$numbl3."000000', '000000' , '0000000000' , '000000000000000000' , 0 , '0' , '000000')";
$trem="1".$c_code."0";

//---insertion ligne 0 ----------//	
$reqin="insert into BUV00 values (".($becod)." , 1 , 0 , 'V' , ".$mag." , 7, 'BU' , ".($becod)." , 1 , 0 , 'V' , ".
$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", 1 , ".
$bccod."0 , '' , ".$datebc." , 0, 0 , ".(1000000+$c_code).
" , 0 ,  0 , 1 , 0, 0,'', 0, '')";

/*CLEBORD:                                
CLEFOL:
CLESEQ:                                 
CLETYP:
CLEMAG:                      
CETAT: 
CODEBU:                                 
BORDBU:
FOLBU:                                  
SEQBU: 
TYPBU:                                  

JJBU:  
MMBU:                                   
AABU:  
MAGBU:                                  
NBRFOL:

NUMBC:                                 
FILLER1
DATEBC:                                 
NUMBLIV
TTRANS:                                 
CODEFOU

CODDEV:                                 
COURDEV
UNITDEV:                                
DATFAC:
NUMFAC:                                 
FILLER2
ETAVAL:                                 
FILLER3*/


echo '<br>'.$reqin;
$curinsert= odbc_exec($cnx,$reqin);
/*
//---insertion ligne 99 ----------//	
$reqin99="insert into BUV2011 values (".($annee1+$becod)." , 1 , 99 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 99 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '0000000000',  '' , '' , 0 , '0' , '0000000000', '000000' , '0000000000' , '000' , 0 , '' , '')";
echo '<br>'.$reqin99;


$fdivers = $f_dou + $fdivers_0 + $f_gard + $f_mag + $fambalage;
$f_stm= $f_trans + $f_lta+ $f_mar;
//---insertion ligne 99 ----------//	
/*$reqin99="insert into BUV2011 values (".($annee1+$becod)." , 1 , 99 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 99 , 'V' , ".
$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".
$cc_refart."',  '' , '' , ".$fass." , '".$cc_ud."' , '".$cc_pudev."', '".$cc_trem."' , '".$cc_vallocdin."' , '".$cc_designat."' , 0 , '' , '')";*/

$reqin99="insert into BUV99 values (".($becod)." , 1 , 99 , 'V' , ".$mag." , 7 , 'BU' , ".($becod)." , 1 , 99 , 'V' , ".
$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", 0, '',  0, ".
($ftr * 1000).",  ".($fdivers * 1000).", ".(($ftr + $fdivers) * 1000 ).", '')";
$curinsert99= odbc_exec($cnx,$reqin99);

	//KKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKK*
	//                    Detail 
	//KKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKK*	
	$reqdet="select * from bed where beexe=".$beexe." and becod=".$becod;
//	echo $reqdet;
	$curbedet= odbc_exec($cnx,$reqdet);
	$i=1;
	$sommeqte=0;
	$s_puht=0;
while ( odbc_fetch_row($curbedet)) 
{
		$becod=odbc_result($curbedet,1);
		$beexe=odbc_result($curbedet,2);
		$beseq=odbc_result($curbedet,3);
		$artcod=odbc_result($curbedet,4);
		$qte=odbc_result($curbedet,5);
		$qtesp=odbc_result($curbedet,6);
		$qteanom=odbc_result($curbedet,7);
		$typanom=odbc_result($curbedet,8);
		$qtestq=odbc_result($curbedet,9);
		$puht_d=odbc_result($curbedet,10);
		$tva=odbc_result($curbedet,11);
		$fodec=odbc_result($curbedet,12);
		$remise=odbc_result($curbedet,13);
		
		if ($artcod<10000000) $artcod1='0'.$artcod; 
		else $artcod1=$artcod;
		
		$reqd1="select * from art where artcod=".$artcod;
		$curd1= odbc_exec($cnx,$reqd1);
		$artud= odbc_result($curd1,6);
		
		$requd="select * from UDIST where udcod=".$artud;
		$curud= odbc_exec($cnx,$requd);
		$c_ud= odbc_result($curud,1);
switch ($c_ud)
{
	case 1:$nud="P";
		break;
	case 2:$nud="J";
		break;
	case 3:$nud="J";
		break;
	case 4:$nud="J";
		break;
	case 5:$nud="J";
		break;
	case 6:$nud="J";
		break;
	case 7:$nud="J";
		break;
	case 8:$nud="J";
		break;
	case 9:$nud="J";
		break;
	case 10:$nud="K";
		break;
	case 11:$nud="M";
		break;
	case 12:$nud="L";
		break;
	case 17:$nud="H";
		break;
	case 19:$nud="J";
		break;
	default:$nud="P";
}
//		$nud=substr(odbc_result($curud,2),0,1);
				
		$reqnb="select count(*) from  refart where artcod=".$artcod." and etatcod=1 and CONSTRUCT=1";
				$curnb=odbc_exec($cnx,$reqnb);
				$nbconst=odbc_result($curnb,1);
				if ($nbconst==1)
				{
				$reqcherch="select const.constcod, refart.ref from const, refart where artcod=".$artcod." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='v'";
				$curcher=odbc_exec($cnx,$reqcherch);
				$codconst=odbc_result($curcher,1);
				$refconst=odbc_result($curcher,2);
				
				}
				else
				{
				$reqnb1="select count(*) from  refart where artcod=".$artcod." and etatcod=1 and CONSTRUCT=0";
				$curnb1=odbc_exec($cnx,$reqnb1);
				$nbfabri=odbc_result($curnb1,1);
				
					if ($nbfabri==1)
					{
					
					$reqcherch1="select const.constcod,  refart.ref from const, refart where artcod=".$artcod." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='p'";
					$curcher1=odbc_exec($cnx,$reqcherch1);
					$codfab=odbc_result($curcher1,1);
					$reffab=odbc_result($curcher1,2);
					}
					
				}
				
				if ($nbconst==1)
				$refar=substr($refconst,0,9);
				else if ($nbfabri==1)
					$refar=substr($reffab,0,9);
				else $refar='';
				
				$somme= $artcod+$qte;
				if ($qte>0)
				{
				$puht=$puht_d*$qte;
				$puht=$puht*1000;
				$l_puht=strlen($puht);
switch ($l_puht)
{
	case 9:$p1_puht="0".$puht;
		break;
	case 8:$p1_puht="00".$puht;
		break;
	case 7:$p1_puht="000".$puht;
		break;
	case 6:$p1_puht="0000".$puht;
		break;
	case 5:$p1_puht="00000".$puht;
		break;
	case 4:$p1_puht="000000".$puht;
		break;
	case 3:$p1_puht="0000000".$puht;
		break;
	case 2:$p1_puht="00000000".$puht;
		break;
	case 1:$p1_puht="000000000".$puht;
		break;
	case 0:$p1_puht="0000000000";
		break;
}
//---insertion ligne 1 (detail) ----------//	
//$reqindet="insert into BUV2011 values (".($annee1+$becod)." , 1 , ".$i." , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , ".$i." , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".$refar."',  '' , '".$artcod1."' , ".$qte." , '".$nud."' , '' , '' , '".$p1_puht."' , '' , ".$somme." , '' , '')";
$reqindet="insert into BUV2011 values (".($annee1+$becod)." , 1 , ".$i." , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , ".$i." , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".$refar."',  '' , '".$artcod1."' , ".$qte." , '".$nud."' , '' , '' , '".$p1_puht."' , '' , 0 , '' , '')";
echo '<br>'.$reqindet;
$curinsertdet= odbc_exec($cnx,$reqindet);
				$i=$i+1;
				}
		$s_puht=$s_puht+$puht;
//------------------
		$l_s_puht=strlen($s_puht);
switch ($l_s_puht)
{
	case 9:$s1_puht="0".$s_puht;
		break;
	case 8:$s1_puht="00".$s_puht;
		break;
	case 7:$s1_puht="000".$s_puht;
		break;
	case 6:$s1_puht="0000".$s_puht;
		break;
	case 5:$s1_puht="00000".$s_puht;
		break;
	case 4:$s1_puht="000000".$s_puht;
		break;
	case 3:$s1_puht="0000000".$s_puht;
		break;
	case 2:$s1_puht="00000000".$s_puht;
		break;
	case 1:$s1_puht="000000000".$s_puht;
		break;
	case 0:$s1_puht="0000000000";
		break;
}
//------------------

		$sommeqte=$sommeqte+$qte;
}
//---insertion ligne 21 ----------//	
$reqin21="insert into BUV2011 values (".($annee1+$becod)." , 1 , 21 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 21 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '',  '' , '' , ".$sommeqte." , '' , '0000000000' , '000000' , '".$s1_puht."' , '' , 0 , '' , '')";
echo '<br>'.$reqin21;
$curinsert21= odbc_exec($cnx,$reqin21);
}
?>
</body>
</html>