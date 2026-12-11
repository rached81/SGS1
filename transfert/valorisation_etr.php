<?php include("../connect.php");
$annee1=110000; // 17 pour les entrée etrangere BU 17+numbe
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Transfert BUV_2010T (etranger)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php
$exe=date("Y");
//$req="select * from BEETRE where beexe=2010 and becod >= 58 and becod < 63 and magcod >2 order by becod";

$req="select * from BEETRE where beexe=2011 and becod > 0  and magcod >2 order by becod";
//echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,3);
	$bcexe=odbc_result($curbee,4);
	//////////////////////////////////////////////
echo "--->".$becod."/".$beexe;
	$reqbc="select * from bcetre where bccod=".$bccod." and bcexe =".$bcexe;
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

	$fass=odbc_result($curbee,10);
	$f_trans=odbc_result($curbee,11);
	$f_dou=odbc_result($curbee,12);
	$f_lta=odbc_result($curbee,13);
	$d_transit=odbc_result($curbee,14);
	$fdivers_0=odbc_result($curbee,15);
	$totfrais=odbc_result($curbee,16);
	
	$f_mar=odbc_result($curbee,27);
	$f_mag=odbc_result($curbee,28);
	$f_gard=odbc_result($curbee,29);
	$fambalage=odbc_result($curbee,30);

	$fdivers = $f_dou + $fdivers_0 + $f_gard + $f_mag + $fambalage;
	$f_stm= $f_trans + $f_lta+ $f_mar;

	
	$fambalage_1=$fambalage*1000;
	$l_fambalage_1=strlen($fambalage_1);
switch ($l_fambalage_1)
{
	case 9:$p1_fambalage_1="0".$fambalage_1;
		break;
	case 8:$p1_fambalage_1="00".$fambalage_1;
		break;
	case 7:$p1_fambalage_1="000".$fambalage_1;
		break;
	case 6:$p1_fambalage_1="0000".$fambalage_1;
		break;
	case 5:$p1_fambalage_1="00000".$fambalage_1;
		break;
	case 4:$p1_fambalage_1="000000".$fambalage_1;
		break;
	case 3:$p1_fambalage_1="0000000".$fambalage_1;
		break;
	case 2:$p1_fambalage_1="00000000".$fambalage_1;
		break;
	case 1:$p1_fambalage_1="000000000".$fambalage_1;
		break;
	case 0:$p1_fambalage_1="0000000000";
		break;
}
$cc_refart=$p1_fambalage_1;

	$f_stm_1=$f_stm*1000;
	$l_f_stm_1=strlen($f_stm_1);
switch ($l_f_stm_1)
{
	case 9:$p1_f_stm_1="0".$f_stm_1;
		break;
	case 8:$p1_f_stm_1="00".$f_stm_1;
		break;
	case 7:$p1_f_stm_1="000".$f_stm_1;
		break;
	case 6:$p1_f_stm_1="0000".$f_stm_1;
		break;
	case 5:$p1_f_stm_1="00000".$f_stm_1;
		break;
	case 4:$p1_f_stm_1="000000".$f_stm_1;
		break;
	case 3:$p1_f_stm_1="0000000".$f_stm_1;
		break;
	case 2:$p1_f_stm_1="00000000".$f_stm_1;
		break;
	case 1:$p1_f_stm_1="000000000".$f_stm_1;
		break;
	case 0:$p1_f_stm_1="0000000000";
		break;
}

	$fdivers_1=$fdivers*1000;
	$l_fdivers_1=strlen($fdivers_1);
switch ($l_fdivers_1)
{
	case 9:$p1_fdivers_1="0".$fdivers_1;
		break;
	case 8:$p1_fdivers_1="00".$fdivers_1;
		break;
	case 7:$p1_fdivers_1="000".$fdivers_1;
		break;
	case 6:$p1_fdivers_1="0000".$fdivers_1;
		break;
	case 5:$p1_fdivers_1="00000".$fdivers_1;
		break;
	case 4:$p1_fdivers_1="000000".$fdivers_1;
		break;
	case 3:$p1_fdivers_1="0000000".$fdivers_1;
		break;
	case 2:$p1_fdivers_1="00000000".$fdivers_1;
		break;
	case 1:$p1_fdivers_1="000000000".$fdivers_1;
		break;
	case 0:$p1_fdivers_1="0000000000";
		break;
}

	$totfrais_1=$totfrais*1000;
	$l_totfrais_1=strlen($totfrais_1);
switch ($l_totfrais_1)
{
	case 9:$p1_totfrais_1="0".$totfrais_1;
		break;
	case 8:$p1_totfrais_1="00".$totfrais_1;
		break;
	case 7:$p1_totfrais_1="000".$totfrais_1;
		break;
	case 6:$p1_totfrais_1="0000".$totfrais_1;
		break;
	case 5:$p1_totfrais_1="00000".$totfrais_1;
		break;
	case 4:$p1_totfrais_1="000000".$totfrais_1;
		break;
	case 3:$p1_totfrais_1="0000000".$totfrais_1;
		break;
	case 2:$p1_totfrais_1="00000000".$totfrais_1;
		break;
	case 1:$p1_totfrais_1="000000000".$totfrais_1;
		break;
	case 0:$p1_totfrais_1="0000000000";
		break;
}

$s_chaine=$p1_f_stm_1.$p1_fdivers_1.$p1_totfrais_1;
//echo $s_chaine;
$cc_ud=substr($s_chaine,0,1);
$cc_pudev=substr($s_chaine,1,10);
$cc_trem=substr($s_chaine,11,6);
$cc_vallocdin=substr($s_chaine,17,10);
$cc_designat=substr($s_chaine,27,3);

//	$ftr=odbc_result($curbee,10);
//	$fdivers=odbc_result($curbee,11);
//	$totfrais=odbc_result($curbee,12);
	
	if (odbc_result($curbee,17) != null )
		$numbl=odbc_result($curbee,17);
	else
		$numbl=0;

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
	$datebl=odbc_result($curbee,18);
	$numfact=odbc_result($curbee,19);
	$datefact=odbc_result($curbee,20);
	$opecod=odbc_result($curbee,21);
	$opeexe=odbc_result($curbee,22);
	$mag=odbc_result($curbee,23);
	$joucod=odbc_result($curbee,24);
	$jouexe=odbc_result($curbee,25);
	$valtot=odbc_result($curbee,26);
	$dev_cod=odbc_result($curbee,31);
	$dev_cour=odbc_result($curbee,32);
	
//*********************************************************************
//                    ligne 0 
//*********************************************************************
	$bccod1=$annee1+$bccod;
	/*if($bccod<10) $bccod1='000'.$annee1+$bccod;
	else if($bccod<100) $bccod1='00'.$annee1.$bccod;
	else if($bccod<1000) $bccod1='0'.$annee1.$bccod;*/
	
//$reqin="insert into BUV_2010T values (".($annee1+$becod)." , 1 , 0 , 'E' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 0 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '01".$bccod1."0',  '' , '' , ".$qtach." , '".$numbl2."' , '".$numbl3."000000', '000000' , '0000000000' , '000000000000000000' , 0 , '0' , '000000')";

//$vallocdin="UR"."00000000";
$c_code="0000";

switch ($frs_cod)
{
	case 916:$c_code="1036";
		break;
	case 942:$c_code="1580";
		break;
	case 943:$c_code="1265";
		break;
	case 951:$c_code="1330";
		break;
	case 961:$c_code="1527";
		break;
	case 969:$c_code="1624";
		break;
	case 977:$c_code="1673";
		break;
	case 979:$c_code="1687";
		break;
	case 989:$c_code="1841";
		break;
	case 3071:$c_code="1011";
		break;
	case 3072:$c_code="1293";
		break;
	case 3617:$c_code="1462";
		break;
	case 3635:$c_code="1668";
		break;
	case 3705:$c_code="1299";
		break;
	default:
		$c_code= $frs_cod;
}

$pudev="0000000022";
$trem="1".$c_code."E";
$dev_cour1=$dev_cour * 1000000;
$dev_cour2=substr($dev_cour1,0,5);
$vallocdin="UR"."000".$dev_cour2;
$designat="00001";

/*$req_bc1="select * from bcetrd where bcexe=".$b1exe." and bccod=".$b1cod." and artcod=".$artcod;
	$res_bc1= odbc_exec($cnx,$req_bc1); 
	$puht=odbc_result($res_bc1,7);
	if (odbc_result($res_bc1,13) > 0)
	{
		$devise = odbc_result($res_bc1,13);
		$req_devise = "SELECT DEVCOUR, FROM  DEVISE WHERE DEVCOD = ".$devise and ;
		$res_devise= odbc_exec($cnx,$req_devise);
		$00_devcour  = odbc_result($res_devise,1);
    }*/
//---insertion ligne 0 ----------//	
$reqin="insert into BUV00 values (".($annee1+$becod)." , 1 , 0 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 0 , 'V' , ".
$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", 1, ".
$bccod1."7 , '' , ".$datebc." , 0, ".$d_transit." , ".(2000000+$c_code).
" , 'EUR' ,  ".number_format($dev_cour,4)." , 1 , 0, 0,'',0,'')";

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
$fdivers = $f_dou + $fdivers_0 + $f_gard + $f_mag + $fambalage;
$f_stm= $f_trans + $f_lta+ $f_mar;
//---insertion ligne 99 ----------//	
/*$reqin99="insert into BUV2011 values (".($annee1+$becod)." , 1 , 99 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 99 , 'V' , ".
$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".
$cc_refart."',  '' , '' , ".$fass." , '".$cc_ud."' , '".$cc_pudev."', '".$cc_trem."' , '".$cc_vallocdin."' , '".$cc_designat."' , 0 , '' , '')";*/

$reqin99="insert into BUV99 values (".($annee1+$becod)." , 1 , 99 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 99 , 'V' , ".
$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", 0, '',".
($fass * 1000).", ".($f_stm * 1000).",  ".($fdivers * 1000).", ".(($fass + $f_stm + $fdivers) * 1000 ).", '')";
echo '<br>'.$reqin99;
$curinsert99= odbc_exec($cnx,$reqin99);

	//*********************************************************************
	//                    Detail 
	//*********************************************************************	
	$reqdet="select * from beetrd where beexe=".$beexe." and becod=".$becod;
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
	//$puht=odbc_result($curbedet,10);
	//----------pour recuperer le prix en devise -------
	$req_be="select beetre.bccod,beetre.bcexe from beetrd,beetre where beetrd.artcod=".$artcod." and beetrd.beexe=beetre.beexe and beetrd.becod=beetre.becod and beetrd.beexe=".$beexe." and beetrd.becod=".$becod;
	$res_be= odbc_exec($cnx,$req_be);

		$b1cod=odbc_result($res_be,1);
		$b1exe=odbc_result($res_be,2);

	$req_bc1="select * from bcetrd where bcexe=".$b1exe." and bccod=".$b1cod." and artcod=".$artcod;
	$res_bc1= odbc_exec($cnx,$req_bc1); 
	$puht=odbc_result($res_bc1,7);
	//---fin-------pour recuperer le prix en devise -------
		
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
				
				//$somme= $artcod+$qte;
				$somme= $artcod+$puht;
				
				if ($qte>0)
				{
				$puht=$puht*1000;
				$puht = variant_fix($puht);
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

$valeur = (number_format($dev_cour,4) * $puht) * $qte;
$valeur = variant_fix($valeur);
if (strlen($valeur) < 10)
	$val = substr("000000000",0,(10 - strlen($valeur))).$valeur;
else
	$val = substr($valeur,0,10);

//---insertion ligne 1 (detail) ----------//	
$reqindet="insert into BUV2011 values (".($annee1+$becod)." , 1 , ".$i." , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , ".$i." , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".$refar."',  '' , '".$artcod1."' , ".$qte." , '".$nud."' , '".$p1_puht."', '000000', '".$val."' , '' , ".$somme." , '' , '')";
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
$reqin21="insert into BUV2011 values (".($annee1+$becod)." , 1 , 21 , 'V' , ".$mag." , 7 , 'BU' , ".($annee1+$becod)." , 1 , 21 , 'V' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '',  '' , '' , ".$sommeqte." , '' , '".$s1_puht."', '' , '0000000000' , '' , 0 , '' , '')";
echo '<br>'.$reqin21;
$curinsert21= odbc_exec($cnx,$reqin21);
}
?>
</body>
</html>