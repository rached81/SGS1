	<?php include("../connect.php");
	//$annee1=date("y");
	$depart='120000';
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
$reqdel="delete from mvtbu_ma"; 
$curinsert= odbc_exec($cnx4,$reqdel);
//la dernière fois du transfert est 74 !!!!


$req="select * from BEMARCHEE where beexe=2011  and magcod >2 order by becod";
echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,5);
	$bcexe=odbc_result($curbee,6);
	
	//////////////////////////////////////////////
	/*$reqbc="select * from BCMARCHEE where bccod=".$bccod." and bcexe =".$bcexe;
	$curbc= odbc_exec($cnx,$reqbc);
	$datebc= substr(odbc_result($curbc,6),6,2).substr(odbc_result($curbc,6),4,2).substr(odbc_result($curbc,6),0,3).'.'.substr(odbc_result($curbc,6),3,1);*/
	

	//$beetat=odbc_result($curbee,5);
	$bedate1=odbc_result($curbee,9);
	$jjbu=substr($bedate1,6,2);
	$mmbu=substr($bedate1,4,2);
	$aabu=substr($bedate1,0,4);
	$bedaterec=odbc_result($curbee,10);
	$bedateval=odbc_result($curbee,11);
	$typachat=odbc_result($curbee,12);
	//$ftr=odbc_result($curbee,10);
	//$fdivers=odbc_result($curbee,11);
	//$totfrais=odbc_result($curbee,12);
	$numbl=odbc_result($curbee,20);
	$numfact=odbc_result($curbee,21);
	if ($numfact<10) 
	{
	$numfact1='00';
	$numfact2='0';
	$numfact3='000'.substr($numfact,0,1);
	}
	
	else if ($numfact<100) 
	{
	$numfact1='00';
	$numfact2='0';
	$numfact3='00'.substr($numfact,0,2);
	}
	
	else if ($numfact<1000) 
	{
	$numfact1='00';
	$numfact2='0';
	$numfact3='0'.substr($numfact,0,3);
	}
	
	else if ($numfact<10000) 
	{
	$numfact1='00';
	$numfact2='0';
	$numfact3=substr($numfact,0,4);
	}
	
	else if ($numfact<100000) 
	{
	$numfact1='00';
	$numfact2=substr($numfact,0,1);
	$numfact3=substr($numfact,1,4);
	}
	
	else if ($numfact<1000000) 
	{
	$numfact1='0'.substr($numfact,0,1);
	$numfact2=substr($numfact,1,1);
	$numfact3=substr($numfact,2,4);
	}
	
	else 
	{
	$numfact1=substr($numfact,0,2);
	$numfact2=substr($numfact,2,1);
	$numfact3=substr($numfact,3,4);
	}
	
	$qtach= 0;//$datebc.$numfact1;
	//$datebl=odbc_result($curbee,18);
	//$numfact=odbc_result($curbee,15);
	//$datefact=odbc_result($curbee,20);
	/*$opecod=odbc_result($curbee,21);
	$opeexe=odbc_result($curbee,22);*/
	$mag=odbc_result($curbee,26);
	$joucod= 0;//odbc_result($curbee,24);
	$jouexe= 0;//odbc_result($curbee,25);
	$valtot= 0;//odbc_result($curbee,26);
	
	//*********************************************************************
	//                    ligne 0 
	//*********************************************************************
	$bccod1=$bccod+$depart;
	/*if($bccod<10) $bccod1='000'.$annee1.$bccod;
	else if($bccod<100) $bccod1='00'.$annee1.$bccod;
	else if($bccod<1000) $bccod1='0'.$annee1.$bccod;*/
	
	
	$reqin="insert into mvtbu_ma values (".($becod+$depart)." , 1 , 0 , 'E' , ".$mag." , 9 , 'BU' , ".($depart + $becod)." , 1 , 0 , 'E' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '01".$bccod1."7',  '' , '' , ".$qtach." , '".$numfact2."' , '".$numfact3."000000', '000000' , '0000000000' , '000000000000000000' , 0 , '0' , '000000')";
		echo $reqin;
		$curinsert= odbc_exec($cnx4,$reqin);
	
	
	//*********************************************************************
	//                    Detail 
	//*********************************************************************	
	$reqdet="select * from BEMARCHED  where beexe=".$beexe." and becod=".$becod;
	echo $reqdet;
	$curbedet= odbc_exec($cnx,$reqdet);
	$i=1;
	$sommeqte=0;
	$folio=1;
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
		//$tva=odbc_result($curbedet,11);
		//$fodec=odbc_result($curbedet,12);
		//$remise=odbc_result($curbedet,13);
		
		
		if ($artcod<10000000) $artcod1='0'.$artcod; 
		else $artcod1=$artcod;
		
		$reqd1="select * from art where artcod=".$artcod;
		$curd1= odbc_exec($cnx,$reqd1);
		$artud= odbc_result($curd1,6);
		
		$requd="select * from UDIST where udcod=".$artud;
		$curud= odbc_exec($cnx,$requd);
		$nud=substr(odbc_result($curud,2),0,1);
				
		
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
				
				$somme= 0;//$artcod+$qte;
				if ($qte>0)
				{
					$sommeqte= $sommeqte+$qte;
					$reqindet="insert into mvtbu_ma values (".($becod+$depart)." , ".$folio." , ".$i." , 'E' , ".$mag." , 9 , 'BU' , ".($becod+$depart)." , ".$folio." , ".$i." , 'E' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '".$refar."',  '' , '".$artcod1."' , ".$qte." , '".$nud."' , '', '' , '' , '' , ".$somme." , '' , '')";
				echo '<br>'.$reqindet;
				$curinsertdet= odbc_exec($cnx4,$reqindet);
					if ($i == 13) 
					{
						$reqin21="insert into mvtbu_ma values (".($becod+$depart)." , ".$folio." , 21 , 'E' , ".$mag." , 9 , 'BU' , ".($becod+$depart)." , ".$folio." , 21 , 'E' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '',  '' , '' , ".$sommeqte." , '' , '', '' , '' , '' , 0 , '' , '')";
		echo '<br>'.$reqin21;
		$curinsert21= odbc_exec($cnx4,$reqin21);
						$i=1;
						$folio++;
						$sommeqte = 0;
					}
					else 	$i=$i+1;
				}
		
		
	}
	
	//*********************************************************************
	//                    ligne 21 
	//*********************************************************************
	
	$reqin21="insert into mvtbu_ma values (".($becod+$depart)." , ".$folio." , 21 , 'E' , ".$mag." , 9 , 'BU' , ".($becod+$depart)." , ".$folio." , 21 , 'E' , ".$jjbu." , ".$mmbu." , ".$aabu." , ".$mag.", '',  '' , '' , ".$sommeqte." , '' , '', '' , '' , '' , 0 , '' , '')";
		echo '<br>'.$reqin21;
		$curinsert21= odbc_exec($cnx4,$reqin21);
	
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
