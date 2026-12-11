<?php
require("../verif1.php");
include("../connect.php");
//require("../convertion.js");

$dateacc =date("d/m/Y");
$exebc=$_REQUEST['exebc'];
$code=$_REQUEST['code'];
$ttc=$_REQUEST['ttc'];

// chercher si l'utilisateur est bus ou ferre 
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
$tel='';
$fax='';
$res='';

if ($prof==2) 
{
	$tel=' 71 789 486';
	$fax=' 71 773 916'; // 71 788 488
	$res=' BUS';
}
else
  if ($prof==12) 
  	{
  	$tel=' 71 348 555';
	$fax=' 71 344 543';
	$res=' FERRE';
	}
	else
	{
  	$tel='71 789 486 - 71 348 555';
	$fax='71 773 916 - 71 344 543'; // 71 788 488 - 71 344 543
	}
?>
<head>
<title>Edition BC DAM</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body>
 <?php $req="select * from bcdame where bcexe = ".$exebc." and bccod=".$code;
$curbc= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curbc);
if ( $row_Recordset1 != null ) 
{
	$codbc =odbc_result($curbc,1);
	$exebc =odbc_result($curbc,2);
	
	$coddp =odbc_result($curbc,3);
	$exedp =odbc_result($curbc,4);

	$bcdate =odbc_result($curbc,6);
	$frscod =odbc_result($curbc,9);
	$mlivcod =odbc_result($curbc,10);
	$mpai =odbc_result($curbc,12);
	//$drep =odbc_result($curbc,12);
	//echo $bcdate;
	$aa=substr($bcdate,0,4);
	$mm=substr($bcdate,4,2);
	$jj=substr($bcdate,6,2);
	//$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
	// le delais de livraison
//	$resdel="select min(bcdl) from bcdamd where bccod=".$codbc." and bcexe=".$exebc;
	$resdel="select bcdl from bcdame where bccod=".$codbc." and bcexe=".$exebc;
	$curdel=odbc_exec($cnx,$resdel);
	$dliv=odbc_result($curdel,1);
	// le detail du fournisseur
	$reqdetailfrs="select * from frs where frscod = ".$frscod;
	$curdetailfrs= odbc_exec($cnx,$reqdetailfrs);
	$nomfrs=odbc_result($curdetailfrs,2);
	$adrfrs=substr(odbc_result($curdetailfrs,3),0,30);
	$cpostfrs=odbc_result($curdetailfrs,4);
	$telfrs=odbc_result($curdetailfrs,5);
	$faxfrs=odbc_result($curdetailfrs,6);
	$mlfrs=odbc_result($curdetailfrs,13);
	$clefrs=odbc_result($curdetailfrs,14);
	$tvafrs=odbc_result($curdetailfrs,15);
	$catfrs=odbc_result($curdetailfrs,16);
	$etabfrs=odbc_result($curdetailfrs,17);
	$mle=$mlfrs.' '.$clefrs.' '.$tvafrs.' '.$catfrs.' '.$etabfrs;
	//mode de livraison
	$reqmliv="select mlivlib from modliv where mlivcod=".$mlivcod;
	$curmliv= odbc_exec($cnx,$reqmliv);
	$nomliv=odbc_result($curmliv,1);
	//mode de paiement 
	$mpml2="select  mpailib from modpai where mpaicod=".$mpai;
	$curmpml2= odbc_exec($cnx,$mpml2);
	$mpailib=odbc_result($curmpml2,1);
	//nbpage
	$selnbart="select count(*) from bcdamd where bccod=".$codbc." and bcexe=".$exebc;
	$curnbart=odbc_exec($cnx,$selnbart);
	$nbart=odbc_result($curnbart,1);
	$nbpage=1;

	$totpages=ceil($nbart/8);

	// Recherche du magasin demandeur :
	$reqmag="select dame.damcod, dame.damexe, dame.magcod from dame, dpdam where dpdam.dpcod =".$coddp." and dpdam.dpexe=".$exedp." and dame.damcod=dpdam.damcod and dame.damexe=dpdam.damexe";
	$curmag=odbc_exec($cnx,$reqmag);
	$dapcod=odbc_result($curmag,1);
	$exedap=odbc_result($curmag,2);
	$magcod=odbc_result($curmag,3);
	
	if ($magcod==4610) $lieu="Magasin Central Depôt charguia I";
//	if ($magcod==4610) $lieu="Service general Bab Saadoun";
	else if($magcod==01) $lieu="Magasin Central TGM";
	else if($magcod==02) $lieu="Magasin Central Metro";
	else $lieu="Magasin Central Depôt charguia I";
//	else $lieu="Service general Bab Saadoun";


//	$lieu="Avenue Jean-Jaures";

}
// detail du bon de commande
$art=array();
//---
	$totht5=0;
	$totfodek5=0; //---
	$totrem5=0; //---
	$tottva5=0;
	$totttc5=0;
//---
	$totht3=0;
	$totfodek3=0; //---
	$totrem3=0; //---
	$tottva3=0;
	$totttc3=0;
//---
$tottva=0;
$totht=0;
$totttc=0;

$ccart=1;
$cptligne=0;

$tottva1=0;
$totht1=0;
$tht=0;
$reqart='select * from bcdamd where bcexe = '.$exebc.' and bccod='.$code.' order by bcseq';
$curart= odbc_exec($cnx,$reqart );
while (odbc_fetch_row($curart))
{
	$cptligne=$cptligne+1;
	$art[$ccart][1]=odbc_result($curart,4);
	$art[$ccart][2]=odbc_result($curart,3);
	//$art[$ccart][3]=odbc_result($curart,5);
	$art[$ccart][4]=odbc_result($curart,5);
	$art[$ccart][5]=odbc_result($curart,6);
	$art[$ccart][6]=odbc_result($curart,7);
	$art[$ccart][7]=odbc_result($curart,8);
	$art[$ccart][8]=odbc_result($curart,10);
	$art[$ccart][14]=odbc_result($curart,12);
	
	$reqqte1="select * from dpdamd where dpcod=".$coddp." and dpexe=".$exedp." and artlib like '".$art[$ccart][2]."'";
	$curqte1= odbc_exec($cnx,$reqqte1);
	$art[$ccart][3] = odbc_result($curqte1,9);
	//$ud = odbc_result($curqte1,6);
	
	$fodec=odbc_result($curart,12);
	$art[$ccart][9]=(int)($art[$ccart][4]);

$qte1=$art[$ccart][4];
$puht1=$art[$ccart][6];
$tva1=$art[$ccart][7];
$remise1=$art[$ccart][8];
$fodek1=$art[$ccart][14]; //---
	//$refart=odbc_result($curart,9);
	//$art[$ccart][14]=0;
	
	//echo 'cc'.$nbct;
	$tottva1=$tottva1+(($puht1*$qte1*$tva1)/100);
	$totht1=$totht1+($qte1*$puht1);
	
	$ff1=(($totht1/100)*$art[$ccart][14]);
	$totttc1=$tottva1+$totht1+$ff1;
//---
		$tht=($puht1*$qte1); //prix total HT par article
		
		//$totfodek2=(($puht1*$qte1)*$fodek1)/100; // //prix total fodek par article
		
		//modifier le 30/09/2010
		//le fodeck est calculer 2 fois 
		
		if($fodek1==1) $totfodek2=($puht1*$qte1*1)/100;
		else
		$totfodek2=0;
		
		//$totrem2=($tht+$totfodek2)*($remise1/100); // //prix total remise par article
		//$tottva2=($tht+$totfodek2-$totrem2)*($tva1/100); // //prix total remise par article
		//$totttc2=($tht+$totfodek2-$totrem2+$tottva2); // //prix total ttc par article

		$totrem2=($tht + $totfodek2)*($remise1/100); // //prix total remise par article
		$tottva2=($tht-$totrem2 + $totfodek2)*($tva1/100); // //prix total remise par article
		$totttc2=($tht-$totrem2+$tottva2 + $totfodek2); // //prix total ttc par article

		$totht5+=$tht;
		$totfodek5+=$totfodek2;
		$totrem5+=$totrem2;
		$tottva5+=$tottva2;
		$totttc5+=$totttc2;
//---
	//echo 'ttc'.$totttc;
	//art[$ccart][14]=$totht;
	//art[$ccart][15]=$totttc;
	$ccart++;
}
// ----- edition des pages du bon de commande -----
for($j=1;$j<=$totpages;$j++)
{	
?>
<p>&nbsp;</p>
<table width="95%" align="center">
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr><td colspan="2" align="left"><span class="noir_14_b_1"><u>D&eacute;partement des Approvisionnements</u></span></td></tr>
	<tr><td colspan="2" align="left" class="noir_14_b_1"><u>Direction des Achats et March&eacute;s</u></td></tr>
	<tr><td width="36%" align="left" class="noir_14_b_1"><u>TEL :</u> 71 904 927 </td>    
	<td width="64%" rowspan="2" align="left" class="noir_14_b_1"><samp class="Bleu_22_b">Bon de Commande (ANC) N&deg; <?php echo $codbc.'/'.$exebc;?></samp></td>
	</tr>
	<tr><td align="left" class="noir_14_b_1"><u>FAX :</u> 71 904 859</td></tr>
</table>

<table width="100%" align="center">
<tr><td colspan="2" align="center">&nbsp;</td></tr>
<tr><td colspan="2" align="center">&nbsp;</td></tr>   
<tr>
	<td width="23%" align="left" class="noir_14_b_1"><u>Fournisseur : </u></td>
	<td width="77%"  align="left" class="noir_14_b_1"><strong><?php echo $nomfrs;?></strong></td>
</tr>
<tr>
	<td align="left" class="noir_14_b_1"><u>Matricule Fiscal  : </u></td>
	<td align="left" class="noir_14_b_1"><span class="noir_16"><?php echo $mle;?></span></td>
</tr>
<tr>
	<td align="left" class="noir_14_b_1"><u>Adresse  : </u></td>
	<td align="left" class="noir_14_b_1"><span class="noir_16"><?php echo $adrfrs;?></span></td>
</tr>
<tr>
	<td align="left" class="noir_14_b_1"><u>Fax : </u></td>
	<td align="left" class="noir_14_b_1"><?php echo $faxfrs;?></td>
</tr>
</table>

<table align="center" width="100%" >
  <tr>
    <td colspan="2" align="center">&nbsp;</td>
    <td width="37%" align="center">&nbsp;</td>
    <td width="20%" align="center">&nbsp;</td>
  </tr>
  <tr>
    <td width="15%"><strong>Page</strong> : <?php echo $j.'/'.$totpages;?></td>
    <td width="28%"><strong>Date</strong> : <?php echo $dateacc;?><?php // echo $jj.'/'.$mm.'/'.$aa;?></td><!-- modification des date -->
    <td colspan="2"><strong>Delais de livraison</strong>:  
	<?php if($dliv==0)
	echo 'Immediat';
	else
	echo $dliv.'&nbsp;Jours';
	?></td>
  </tr>
  <tr>
    <td colspan="2"><strong>Demande de prix N&deg; </strong>:<?php echo $coddp.'/'.$exedp?></td>
    <td colspan="2"><strong>Lieu de livraison</strong> : <?php echo htmlentities($lieu);?></td>
  </tr>
  <tr>
    <td colspan="2"><strong>Mode de livraison</strong> : <?php echo $nomliv;?></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>

<table width="100%" align="center">
  <tr><td>&nbsp;</td></tr>
</table>

<table width="100%" border="1" cellpadding="0" cellspacing="0">
  <tr align="center">
    <td width="4%"><span class="Libelle">N&deg;</span></td>
    <td width="51%"><span class="Libelle">D&eacute;signation</span></td>
    <!--<td  width="32%"><span class="Libelle">R&eacute;f&eacute;rence</span> </td>-->
    <td width="4%"><span class="Libelle">Q.C</span></td>
    <td width="3%"><span class="Libelle">U.D</span></td>
    <td width="8%"><span class="Libelle">Prix UHT </span></td>
	<td width="3%"><span class="Libelle">Fodec </span></td>
    <td width="3%"><span class="Libelle">TVA </span></td>	
	<td width="5%"><span class="Libelle">Taux Remise </span></td>
    <td width="10%"><span class="Libelle">Prix tot </span></td>
  </tr>
  <?php // le detail 
//le compteur de debut =($j-1)*10
// le compteur de fin = $j*10
$tottva=0;
$totht=0;
$ff=0;
$rem=0;
$totttc=0;
$rem1=0;
$totff=0;

for($cart=((($j-1)*8)+1);$cart <=($j*8); $cart++)
{
	//echo 'cc'.$cart.'jj'.$j;
	if($ccart>$cart)
	{
		if($art[$cart][3]!=NULL)
		{
		?>
	  <tr>
		<td align="center"><font size="-1"><?php echo $art[$cart][1];?></font></td>
		<?php 
	//	$tht=($puht1*$qte1); //prix total HT par article
		$tht=($art[$cart][6]*$art[$cart][4]);
		 //prix total HT par article
		
		$totht=$totht+$tht;
		//((($puht1-($puht1*1/100))*$qte1)*1)/100;
		if($art[$cart][14]==1)
		$ff=($art[$cart][6]*$art[$cart][4]/100);
		else
		$ff=0;
		
		$totff=$totff + $ff;
		$rem1=(($tht + $ff )* $art[$cart][8] /100);
		$rem=$rem+$rem1;
		
		$tva1=($tht-$rem1 + $ff )*($art[$cart][4]/100);
		
		$tottva=$tottva+$tva1;
		
		$totttc=$tottva+$totht + $totff - $rem;
		//$tt=($art[$cart][15]*$art[$cart][4]*$art[$cart][6])/100+($art[$cart][15]*$art[$cart][4]);
		$tt=$totttc;
		?>
		<td colspan="1"><font size="-1"><?php echo $art[$cart][2];?></font></td>
		<!--<td width="4%" ><font size="-1"><?php // echo $art[$cart][3];?></font></td>-->
		<td width="4%" ><font size="-1"><?php echo number_format($art[$cart][4],0,',','.');?></font></td>
		<td width="4%" ><font size="-1"><?php echo $art[$cart][5];?></font></td>
		<td align="right"><font size="-1"><?php echo number_format($art[$cart][6],3,',','.');?></font></td>
		<td align="right"><font size="-1"><?php echo $art[$cart][14];?>%</font></td>
		<td align="right"><font size="-1"><?php echo $art[$cart][7];?>%</font></td>
		<td align="right"><font size="-1"><?php echo $art[$cart][8];?>%</font></td>
		<td align="right"><font size="-1"><?php echo number_format($tht,3,',','.');?></font></td>
	  </tr>
	  <?php }
	  }	
}
//$totlettre=NumberToLetter($totttc);
$totremise=0;
	if($totpages>1)
	{
		if ($j<$totpages)
		{
		$rest=0;
		}
		else
		$rest=8-($nbart-(($j-1)*8));
		//echo 'nbart'.$nbart.'  // rest='.$rest;
		/*for($cc=1; $cc<=$rest; $cc++)
		{
		echo '<tr><td>&nbsp;</td><td>&nbsp;</td><td colspan="2">&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		}*/
	}
	else
	{
		$rest=8-$nbart;
		/*for($cc=1; $cc<=$rest; $cc++)
		{
			echo '<tr><td>&nbsp;</td><td>&nbsp;</td><td colspan="2">&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		}*/
	}
if( $j< $totpages)
	{
?>
  <tr>
    <td colspan="4" rowspan="5">&nbsp;<!--<font size="-1"><strong>S/Total </strong></font>--></td>
    <td colspan="3" align="right">&nbsp;</td>
    <td align="left"><font size="-1"><strong>H.T &nbsp;: </strong></font></td>
    <td align="right"><font size="-1">&nbsp;<?php //echo number_format($totht,3,',','.');?></font></td>
  </tr>
  <tr>
    <td colspan="3" align="right">&nbsp;</td>
    <td  align="left"><font size="-1"><strong>Fodec &nbsp;: </strong></font></td>
    <td align="right"><font size="-1">&nbsp; <?php  //echo number_format($totff,3,',','.');?></font></td>
  </tr>
  <tr>
    <td colspan="3" align="right">&nbsp;</td>
    <td align="left"><font size="-1"><strong>Remise : </strong></font></td>
	<td align="right"><font size="-1">&nbsp;</font></td>
    <?php // if ($rem>0)
//  echo '<td align="right">&nbsp;</td>';//'<td align="right"><font size="-1">&nbsp;'.$rem.'</font></td>'
//  else
//  echo '<td align="right">&nbsp;</td>';
  ?>
  </tr>
  <tr>
    <td colspan="3" align="right">&nbsp;</td>
    <td align="left"><font size="-1"><strong>T.V.A &nbsp;:</strong></font></td>
    <td align="right"><font size="-1">&nbsp;<?php  //echo number_format($tottva,3,',','.');?></font></td>
  </tr>
  <tr>
    <td colspan="3" align="right">&nbsp;</td>
    <td  align="left"><font size="-1"><strong>T.T.C &nbsp;: </strong></font></td>
    <td align="right"><font size="-1">&nbsp;<?php //echo number_format($totttc,3,',','.');?></font></td>
  </tr>
<?php
}
else
{
?>
<tr><td colspan="11">&nbsp;</td></tr>
<tr>
    <td colspan="4" rowspan="5"> <font size="-1"><strong>TOTAL :  </strong></font></td>
	<td colspan="3" align="right">&nbsp;</td>
    <td  align="left"><font size="-1"><strong>H.T &nbsp;:</strong></font></td>
    <td align="right"><font size="-1"><?php  echo number_format($totht5,3,',','.');?></font></td>
</tr>
<tr>
  <td colspan="3" align="right">&nbsp;</td>
  <td  align="left"><font size="-1"><strong>Fodec &nbsp;: </strong></font></td>
  <td align="right"><font size="-1"><?php echo number_format($totfodek5,3,',','.');?></font></td>
</tr>
<tr>
  <td colspan="3" align="right">&nbsp;</td>
  <td  align="left"><font size="-1"><strong>Remise :</strong></font></td>
  <td align="right"><font size="-1"><?php echo number_format($totrem5,3,',','.');?></font></td>
  <?php /* if ($totremise>0)
  echo '<td align="right">&nbsp;'.$totrem5.'</td>';
  else
  echo '<td align="right">&nbsp;</td>';
 */ ?>
</tr>
<tr>
  <td colspan="3" align="right">&nbsp;</td>
  <td align="left"><font size="-1"><strong>T.V.A &nbsp;:</strong></font></td>
  <td colspan="2"align="right"><font size="-1"><?php echo number_format($tottva5,3,',','.');?></font></td>
</tr>
<tr>
  <td colspan="3" align="right">&nbsp;</td>
  <td align="left"><font size="-1"><strong>T.T.C &nbsp;: </strong></font></td>
  <td colspan="2"align="right"><font size="-1"><?php echo number_format($totttc5,3,',','.');?></font></td>
</tr>
<?php
}
/* if($j==$totpages)
{
	if($totpages>1)
	{
?>
<tr><td colspan="10">&nbsp;</td></tr>
<tr>
    <td> <strong>TOTAL :  </strong></td><td> <strong>Remise :<?php echo $totremise;?>%</strong></td>
    <td>&nbsp;</td>
    <td width="11%" align="center"><strong>Totaux </strong></td>
    <td width="4%" align="center">&nbsp;</td>
    <td align="right">&nbsp;</td>
    <td align="right"><strong>H.T &nbsp;: </strong><?php echo number_format($totht1,3,',','.');?></td>
    <td align="right">&nbsp;</td>
	<td>&nbsp;</td>
    <td align="right"><strong>T.T.C &nbsp;: </strong><?php echo number_format($totttc1,3,',','.');?></td>
  </tr>
<?php }
}*/
?>
</table>
<br>
<table width="100%">
<tr>
<?php if($j==$totpages)
{
 echo '<td>Arrete le present bon de commande &agrave; la somme de : '.$ttc.'</td>';
}
else
{
 echo '<td>&nbsp;</td>';
}
?>
</tr>
<tr><td width="100%">

  <table border="1" cellpadding="0" cellspacing="0" width="100%"><tr><td width="50%">
<table align="center">
<tr>
<td width="449"><p><strong>1)</strong> La TRANSTU peut refuser toute marchandise livr&eacute;e apr&egrave;s le delais de livraison.</p>  </td>
</tr>
<tr>
  <td><strong>2) </strong> La facture doit parvenir en triple exemplaires.</td>
</tr>
<tr>
  <td><strong>3) </strong> La soci&eacute;t&eacute; refusera le paiement de toute facture non accompagn&eacute;e de l'original du bon de commande. </td>
</tr>
<tr>
  <td><strong>4) </strong>Les reglements se font par virement bancaire, ou par cheque &agrave; 45 jours aprÃ¨s reception de la facture.</td>
</tr>
</table>
</td>
<td width="50%">
<table width="100%"><tr>
<td align="center">Tunis le : <?php // echo $dateacc;?> </td>
</tr>
<tr><td align="center"><!--Le President Directeur G&eacute;n&eacute;ral-->&nbsp;</td>
</tr>
<tr>
  <td>&nbsp;</td>
</tr>
<tr>
  <td>&nbsp;</td>
</tr>
<tr>
  <td>&nbsp;</td>
</tr>
<tr>
  <td>&nbsp;</td>
</tr>
</table></td>
</tr></table>
</td></tr>
</table>
<div class="saut_a"></div>
<?php } ?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>