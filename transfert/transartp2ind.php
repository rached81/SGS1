<?php include("../connect.php");
$mois=date("m");
$jours=date("d");
$annee=date("Y");
$annee1=date("y");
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
<td>Type</td>
<td>Designation</td>
<td>Date cr</td>
</tr>
<?php
$exe=date("Y");

$req="select * from art where  ETATCOD=1 and grpcod < 10 order by artcod ";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	$codgr= odbc_result($curart,10);
	$codsgr= odbc_result($curart,9);
	$arttyp= odbc_result($curart,3);
	$artdcr= odbc_result($curart,25);
	$typorg= odbc_result($curart,26);
	$artlib= substr(odbc_result($curart,24),0,28);
	$artetat= odbc_result($curart,2);
	$artsa= odbc_result($curart,4);
	$artss= odbc_result($curart,5);
	$artdl= odbc_result($curart,11);
	if ($artdl>99) $artdl=99;
	$artds= odbc_result($curart,12);
	$artud= odbc_result($curart,6);
	$artmges= odbc_result($curart,8);
	$artttva= odbc_result($curart,20);
	$artexo= odbc_result($curart,7);
	$artnum= odbc_result($curart,18);
	$artopecod= odbc_result($curart,22);
	$artopeexe= odbc_result($curart,23);
	//$artlstmag= odbc_result($curart,27);
	$dimen= odbc_result($curart,27);
	$artdom= odbc_result($curart,28);
	$artcmoy= odbc_result($curart,29);
	$artnbv= odbc_result($curart,30);
	$artfodek= odbc_result($curart,31);
	$reffab='';
	$codconst=0;
	$refconst='';
	$codfab=0;
	$reqnb="select count(*) from  refart where artcod=".$codart." and etatcod=1 and CONSTRUCT=1";
				$curnb=odbc_exec($cnx,$reqnb);
				$nbconst=odbc_result($curnb,1);
				if ($nbconst==1)
				{
				
				$reqcherch="select const.constcod, refart.ref from const, refart where artcod=".$codart." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='v'";
				$curcher=odbc_exec($cnx,$reqcherch);
				$codconst=odbc_result($curcher,1);
				$refconst=odbc_result($curcher,2);
				
				}
				else
				{
				$reqnb1="select count(*) from  refart where artcod=".$codart." and etatcod=1 and CONSTRUCT=0";
				$curnb1=odbc_exec($cnx,$reqnb1);
				$nbfabri=odbc_result($curnb1,1);
				
					if ($nbfabri==1)
					{
					
					$reqcherch1="select const.constcod,  refart.ref from const, refart where artcod=".$codart." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='p'";
					$curcher1=odbc_exec($cnx,$reqcherch1);
					$codfab=odbc_result($curcher1,1);
					$reffab=odbc_result($curcher1,2);
					}
					
				}
				
	
	//$req1="insert into art values (".$codart." , 1 , 1 , ".$artsa." , ".$artss." , ".$artud." , 01 , 01 , ".$codsgr." , ".$codgr." , 60 , 30 , ".$artpu." , '".$artdatpu."' , '".$artddm."' , ".$artpump." , '".$artdatpu."' , ".$artnum." , 'c' , 01 , ".$artcle." , 5 , 2008 , '".$artlib."' , '".$artdcr."' , 03 , ' ' , ".$artdom.", ".$artcmoy.", 1)";
	//echo $req1;
	//$curinsert= odbc_exec($cnx,$req1);
	echo '<tr><td>'.$codart.'</td><td>'.$arttyp.'</td><td>'.$artlib.'</td><td>'.$artdcr.'</td></tr>';
	/////////////////////////////////////////////////////////////
			//la mise à jour des fichiers P1ind , P2indc , P2ini
			////////////////////////////////////////////////////////////
			//v&eacute;rifier si l article existe dans qs36f ou non !!!!!!!!
			$reqv1="select count(*) from p1in2010 where P1CODART=".$codart;
			$curv1=odbc_exec($cnx1,$reqv1);
			$nbv1=odbc_result($curv1,1);
			
			// on l'ajoute dans les fichiers p1 , p2 
			/*if($nbv1==0)
			{
				// p1in2009*/
				$reqp1in="insert into p1in2010 values (0 , ".$codart." , '".$artlib."' , ".$mois." , ".$annee." ,  '".$codconst."' , '".substr($refconst,1,10)."' , '".$codfab."' , '".substr($reffab,1,10)."' , ' ' , ' ' , ' ' , ' ' ,  ' ' , ' ' , ".$artdcr." , 0)";
				echo '<br>'.$reqp1in;
				$curp1ini= odbc_exec($cnx1,$reqp1in);
				
				//p2ini09
				$requd="select * from UDIST where udcod=".$artud;
				$curud= odbc_exec($cnx,$requd);
				$nud=substr(odbc_result($curud,2),0,1);
				//echo 'ud'.odbc_result($curud,2);
				
				$reqp2inic="insert into p2indc10 values (0 , ".$codart." , ' ' , '".$nud."' , ".$artsa." , ".$artss." , ".$artds." , ".$artdl." , '".$artdcr."' , '".$artdcr."' , 0 , 0 , '".$artdcr."' ,  0 , '".$artdcr."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0 )";
				echo '<br>'.$reqp2inic;
				$curp2inic= odbc_exec($cnx1,$reqp2inic);
				
				$reqp2inip="insert into p2indp10 values (0 , ".$codart." , ' ' , '".$nud."' , ".$artsa." , ".$artss." , ".$artds." , ".$artdl." , '".$artdcr."' , '".$artdcr."' , 0 , 0 , '".$artdcr."' ,  0 , '".$artdcr."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 ,0)";
				echo '<br>'.$reqp2inip;
				$curp2inip= odbc_exec($cnx1,$reqp2inip);
				
				$reqp2ini10="insert into p2ini10 values (0 , ".$codart." , ' ' , '".$nud."' , ".$artsa." , ".$artss." , ".$artds." , ".$artdl." , '".$artdcr."' , '".$artdcr."' , 0 , 0 , '".$artdcr."' ,  0 , '".$artdcr."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0 )";
				echo '<br>'.$reqp2ini10;
				$curp2ini10= odbc_exec($cnx1,$reqp2ini10);
				if($codgr<10)
				$codart1='0'.$codart;
				else $codart1=$codart;
				
				/*
				$reqp1in4="insert into art values (0 , ".$codart." , '".substr($artlib,0,20)."' , ".$mois." , ".$annee." ,  '".$codconst."' , '".substr($refconst,1,10)."' , '".$codfab."' , '".substr($reffab,1,10)."' , ' ' , ' ' , ' ' , ' ' ,  ' ' , ' ' , ".$artdcr." , 0)";
				echo '<br>'.$reqp1in4;
				$curp1ini4= odbc_exec($cnx4,$reqp1in4);
				
			
			$reqp2inic4="insert into stkart values (0 , ".$codart." , ' ' , '".$nud."' , ".$artsa." , ".$artss." , ".$artds." , ".$artdl." , '".$artdcr."' , '".$artdcr."' , 0 , 0 , '".$artdcr."' ,  0 , '".$artdcr."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0, 01 , 0 , 0 , 0 , 0  , 02 , 0 , 0 , 0 , 0 )";
			
				echo '<br>'.$reqp2inic4;
			$curp2inic4= odbc_exec($cnx4,$reqp2inic4);
			
			$reqp2ini4="insert into STKINI".$annee." values (0 , ".$codart." , ' ' , '".$nud."' , ".$artsa." , ".$artss." , ".$artds." , ".$artdl." , '".$artdcr."' , '".$artdcr."' , 0 , 0 , '".$artdcr."' ,  0 , '".$artdcr."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0, 01 , 0 , 0 , 0 , 0  , 02 , 0 , 0 , 0 , 0 )";
			
				echo '<br>'.$reqp2ini4;
			$curp2ini4= odbc_exec($cnx4,$reqp2ini4);
			
			*/	
			//}
			
			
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
