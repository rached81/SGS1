<?php 
include("../connect.php");
function calcul_refart($dbsgs, $artcod)
{
	$reqnb="SELECT COUNT(*) FROM refart where artcod=".$artcod." and etatcod=1 and CONSTRUCT=1";
	$stmtnb = $dbsgs->prepare($reqnb);
	$rownb = $stmtnb->fetch();
	if ($rownb[0]== 1)
	{
		$reqnb="SELECT a.constcod, b.ref 
				FROM const a JOIN  refart b  ON a.constcod= b.constcod
				WHERE artcod=".$artcod." AND b.etatcod=1 AND consttyp='v'";
		$stmtnb = $dbsgs->prepare($reqnb);
		$rownb = $stmtnb->fetch();
		$codconst= $rownb[0];
		return substr($rownb[1],0,9);
	}
	$reqnb="SELECT COUNT(*) FROM refart where artcod=".$artcod." and etatcod=1 and CONSTRUCT=0";
	$stmtnb = $dbsgs->prepare($reqnb);
	$rownb = $stmtnb->fetch();
	if ($rownb[0]== 1)
	{
		$rownb="SELECT b.ref 
				FROM const a JOIN  refart b  ON a.constcod= b.constcod
				WHERE artcod=".$artcod." AND b.etatcod=1 and consttyp='p'";
		$stmtnb = $dbsgs->prepare($reqnb);
		$rownb = $stmtnb->fetch();
		return substr($rownb[0],0,9);
	}		
	return "";

}
function cal_nud($c_ud)
{
	$nud="P";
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
	return $nud;
}
function cal_p1_puht($l_puht,$puht)
{
	$p1_puht = $l_puht;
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
	return $p1_puht;
}
function cal_s1_puth($l_s_puht,$s_puht)
{
	$s1_puht = $l_s_puht;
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
	return $s1_puht;
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Transfert BUV_2011 (MARCHE)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php
$dbsgs= new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
$annee1=120000; // 17 pour les entrée etrangere BU 17+numbe
$req = "SELECT  A.BECOD, A.BEEXE, A.CONTCOD, A.CONTEXE, A.BEDATE,
	    A.BEFASS, A.BEFTR, A.BEFDOU, A.BELTA, A.BEFMARTIN, A.BEFMAGASI, A.BEFGARDIN, A.BEFAMBAL, A.BEFDIVER, A.BETOTFR,
		A.BETRANSIT, A.MAGCOD, A.DEVCOUR, B.FRSCOD, B.CONTDAT
 		FROM  BEMARCHEE A JOIN CONTE B 
		ON A.CONTCOD = B.CONTCOD AND A.CONTEXE = B.CONTEXE
		WHERE A.BEEXE = 2011 AND A.BECOD > 0 AND A.MAGCOD > 2 ORDER BY A.BECOD";
echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$becod          = odbc_result($curbee,1);
	$beexe          = odbc_result($curbee,2);
	$bccod			= odbc_result($curbee,3);
	$bccod1         = $annee1+$bccod;
	$bcexe			= odbc_result($curbee,4);
	$bedate1		= odbc_result($curbee,5);
	$jjbu			= substr($bedate1,6,2);
	$mmbu			= substr($bedate1,4,2);
	$aabu			= substr($bedate1,0,4);
	//Frais
	$fass			= odbc_result($curbee,6);
	$f_trans		= odbc_result($curbee,7);
	$f_dou			= odbc_result($curbee,8);
	$f_lta			= odbc_result($curbee,9);
	$f_mar			= odbc_result($curbee,10);
	$f_mag			= odbc_result($curbee,11);
	$f_gard			= odbc_result($curbee,12);
	$fambalage		= odbc_result($curbee,13);
	$fdivers_0		= odbc_result($curbee,14);
	$totfrais		= odbc_result($curbee,15);
	$f_stm			= $f_trans + $f_lta + $f_mar;
	//$fdivers		= $f_dou + $fdivers_0 + $f_gard + $f_mag + $fambalage;
	$fdivers = $totfrais;
	//N°dossier transit
	$d_transit		= odbc_result($curbee,16);
	$mag			= odbc_result($curbee,17);
	//Cour de devise
	$dev_cour		= odbc_result($curbee,18);
	
	//DONNEE Contrat (fournisseur)
	$frs_cod		= odbc_result($curbee,19);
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

	//DONNEE Contrat (Date du marché)
	$datebc			= substr(odbc_result($curbee,20),6,2).substr(odbc_result($curbee,20),4,2).substr(odbc_result($curbee,20),0,4);
	//---insertion ligne 0 ----------//	
	$reqin00 = "INSERT INTO BUV00 VALUES (".($annee1+$becod)." , 1 , 0 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 0 , 'V' , ".
				$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", 1, ".
				$bccod1."0 , '' , ".$datebc." , 0, ".$d_transit." , ".(1000000 + $c_code).
				" , '' , 0 , 1 , 0, 0,'',0,'')";
	
	$curinsert0= odbc_exec($cnx,$reqin00);
	
	//////////////////////////////////////////////
	//---insertion ligne 99 ----------//	
	$reqin99="INSERT INTO BUV99 VALUES (".($annee1+$becod)." , 1 , 99 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 99 , 'V' , ".
				$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", 0, '',
				0, 0, ".($fdivers * 1000).", 0, '')";
				//($fass * 1000).", ".($f_stm * 1000).",  ".(($fdivers + 0,3) * 1000).", ".(($fass + $f_stm + $fdivers ) * 1000 ).", '')";
	$curinsert99= odbc_exec($cnx,$reqin99);
	
	//*********************************************************************
	//                    Detail 
	//*********************************************************************	
	$reqdet = "SELECT BESEQ, ARTCOD, BEQTE, BEPUHTFAC, BETVAFAC, BEREMFAC
			   FROM BEMARCHED 
			   WHERE BEEXE = ".$beexe." AND BECOD = ".$becod;
 	echo $reqdet;
	$curbedet	= odbc_exec($cnx,$reqdet);
	$i=1;
	$sommeqte = 0;
	$s_puht = 0;
	$folio = 1;
	while ( odbc_fetch_row($curbedet)) 
	{
		$beseq	= odbc_result($curbedet,1);
		$artcod	= odbc_result($curbedet,2);
		$qte	= odbc_result($curbedet,3);
		$puht	= odbc_result($curbedet,4);
		$refar = calcul_refart($dbsgs, $artcod);
		if ($artcod < 10000000) 
			$artcod1 = '0'.$artcod; 
		else 
			$artcod1 = $artcod;
			
		$reqd1="SELECT UDCOD FROM ART WHERE ARTCOD = ".$artcod;
		$curd1= odbc_exec($cnx,$reqd1);
		$c_ud= odbc_result($curd1,1);
		$nud = cal_nud($c_ud);
		if ($qte>0)
		{
			$puht=$puht*1000;
			$puht = variant_fix($puht);
			$l_puht=strlen($puht);
			$p1_puht= cal_p1_puht($l_puht,$puht);
			$valeur = $puht * $qte;
			$valeur = variant_fix($valeur);
			if (strlen($valeur) < 10)
				$val = substr("000000000",0,(10 - strlen($valeur))).$valeur;
			else
				$val = substr($valeur,0,10);
		}
			$somme = $artcod + $puht;
		
		//---insertion ligne 1 (detail) ----------//	
		$reqindet="insert into BUV2011 values (".($annee1+$becod)." , ".$folio." , ".$i." , 'V' , ".$mag." , 7 , 'BU' , ".
		($annee1+$becod)." , ".$folio." , ".$i." , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".
		$refar."',  '' , '".$artcod1."' , ".$qte." , '".$nud."' , '".$p1_puht."', '000000', '".
		$val."' , '' , ".$somme." , '' , '')";
		echo '<br>'.$reqindet;
		$curinsertdet= odbc_exec($cnx,$reqindet);
		$sommeqte += $qte;
		$s_puht += $puht;
		if ($i == 13)
		{
			$l_s_puht=strlen($s_puht);
			$s1_puht = cal_s1_puth($l_s_puht,$s_puht);
			//---insertion ligne 21 ----------//	
			$reqin21="INSERT INTO BUV2011 VALUES (".($annee1+$becod)." , ".$folio." , 21 , 'V' , ".$mag." , 7 , 'BU' , ".
				($annee1+$becod)." , ".$folio." , 21 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".
				$mag.", '',  '' , '' , ".$sommeqte." , '' , '".$s1_puht."', '' , '0000000000' , '' , 0 , '' , '')";
			//echo '<br>'.$reqin21;
			$curinsert21= odbc_exec($cnx,$reqin21);
			$sommeqte = 0;
			$s_puht = 0;
			$folio ++;
			$i=1;
		}
		$i++;
		
	}
	
	$l_s_puht=strlen($s_puht);
	$s1_puht = cal_s1_puth($l_s_puht,$s_puht);
	//---insertion ligne 21 ----------//	
	$reqin21="INSERT INTO BUV2011 VALUES (".($annee1+$becod)." , ".$folio." , 21 , 'V' , ".$mag." , 7 , 'BU' , ".
				($annee1+$becod)." , ".$folio." , 21 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".
				$mag.", '',  '' , '' , ".$sommeqte." , '' , '".$s1_puht."', '' , '0000000000' , '' , 0 , '' , '')";
	//echo '<br>'.$reqin21;
	$curinsert21= odbc_exec($cnx,$reqin21);
}
?>
</body>
</html>