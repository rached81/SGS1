<?php
include("../connect.php");
require("../verif1.php");

$dateacc =date("d/m/Y");

$exebc=$_REQUEST['exebc'];
$code=$_REQUEST['code'];
$ttc=$_REQUEST['ttc'];
?>
<head>
	<title>Edition BC Exonere</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<!-- -----  la feuille de style  ------ -->
	<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php $req="select * from bce where bcexe = ".$exebc." and bccod=".$code;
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

	$aa=substr($bcdate,0,4);
	$mm=substr($bcdate,4,2);
	$jj=substr($bcdate,6,2);
	// le delais de livraison
	$resdel="select min(bcdl) from bcd where bccod=".$codbc." and bcexe=".$exebc;
	$curdel=odbc_exec($cnx,$resdel);
	$dliv=odbc_result($curdel,1);
	// le detail du fournisseur
	$reqdetailfrs="select * from frs where frscod = ".$frscod;
	$curdetailfrs= odbc_exec($cnx,$reqdetailfrs);
	$nomfrs=odbc_result($curdetailfrs,2);
	//mode de livraison
	$reqmliv="select mlivlib from modliv where mlivcod=".$mlivcod;
	$curmliv= odbc_exec($cnx,$reqmliv);
	$nomliv=odbc_result($curmliv,1);
	//mode de paiement 
	$mpml2="select  mpailib from modpai where mpaicod=".$mpai;
	$curmpml2= odbc_exec($cnx,$mpml2);
	$mpailib=odbc_result($curmpml2,1);

	//nbpage
	$selnbart="select count(*) from bcd where bccod=".$codbc." and bcexe=".$exebc;
	$curnbart=odbc_exec($cnx,$selnbart);
	$nbart=odbc_result($curnbart,1);
	

	$nbpage=1;
	
	$totpages= ceil($nbart/14); 
	
	// Recherche du magasin demandeur :
	$reqmag="select dape.dapcod, dape.dapexe, dape.magcod from dape, dpdapp where dpdapp.dpcod =".$coddp." and dpdapp.dpexe=".$exedp." and dape.dapcod=dpdapp.dapcod and dape.dapexe=dpdapp.dapexe";
	$curmag=odbc_exec($cnx,$reqmag);
	$dapcod=odbc_result($curmag,1);
	$exedap=odbc_result($curmag,2);
	$magcod=odbc_result($curmag,3);
	
	if ($magcod==4610) $lieu="Magasin Central Dep&ocirc;t charguia I";
	else if($magcod==01) $lieu="Magasin Central TGM";
	else if($magcod==02) $lieu="Magasin Central Metro";
}

// detail du bon de commande
$art=array();
//---
	$totht5=0;
	$totfodek5=0;
	$totrem5=0;
	$tottva5=0;
	$totttc5=0;
//---
$tottva=0;
$totht=0;
$totttc=0;

$ccart=1;
$cptligne=0;

$tottva1=0;
$totht1=0;
$tht=0;

$reqart='select * from bcd where bcexe = '.$exebc.' and bccod='.$code.' order by bcseq';
$curart= odbc_exec($cnx,$reqart );
while (odbc_fetch_row($curart))
{
	$cptligne=$cptligne+1;
	$art[$ccart][1]=odbc_result($curart,3);
	$art[$ccart][2]=odbc_result($curart,6);
	$art[$ccart][3]=odbc_result($curart,4);
	$art[$ccart][4]=odbc_result($curart,5);
	$art[$ccart][5]=odbc_result($curart,7);
	$art[$ccart][6]=odbc_result($curart,8);
	$art[$ccart][7]=odbc_result($curart,9);
	$art[$ccart][8]=odbc_result($curart,10);
	$art[$ccart][14]=odbc_result($curart,12);
	$art[$ccart][9]=(int)($art[$ccart][4]);

$qte1=$art[$ccart][4];
$puht1=$art[$ccart][5];
$tva1=$art[$ccart][6];
$remise1=$art[$ccart][8];
$fodek1=$art[$ccart][14]; 

	$reqlib="select * from art where artcod =".$art[$ccart][1];
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$art[$ccart][10] = odbc_result($curlib,24);
	}
	$art[$ccart][15] =$art[$ccart][5];
	$requd="select * from udist where udcod =".$art[$ccart][2];
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$art[$ccart][11] = odbc_result($curud,2);
		$art[$ccart][12] = odbc_result($curud,4);
	}


	$tottva1=$tottva1+(($art[$ccart][15]*$art[$ccart][4]*$art[$ccart][6])/100);
	$totht1=$totht1+($art[$ccart][5]*$art[$ccart][4]);
	
	$ff1=(($totht1/100)*$art[$ccart][14]);
	$totttc1=$tottva1+$totht1+$ff1;
	$art[$ccart][13]=$nbct;
//---
		$tht=($puht1*$qte1); //prix total HT par article
				
		
		if($fodek1==1) $totfodek2=($puht1*$qte1*1)/100;
		else
		$totfodek2=0;
		
		$totrem2=($tht + $totfodek2)*($remise1/100); // //prix total remise par article
		$tottva2=($tht-$totrem2 + $totfodek2)*($tva1/100); // //prix total remise par article
		$totttc2=($tht-$totrem2+$tottva2 + $totfodek2); // //prix total ttc par article

		$totht5+=$tht;
		$totfodek5+=$totfodek2;
		$totrem5+=$totrem2;
		$tottva5+=$tottva2;
		$totttc5+=$totttc2;

	$ccart++;
}


for($j=1;$j<=$totpages;$j++)
{	
?>
<br>
<table width="95%" align="center">
	<tr><td>&nbsp;</td></tr>
	<tr><td>&nbsp;</td></tr>
	<tr><td>&nbsp;</td></tr>
	<tr><td>&nbsp;</td></tr>
	<tr>
		<td align="left" width="40%" class="noir_14_b_1"><samp class="Bleu_22_b"><?php echo $codbc.'/'.$exebc;?></samp></td>
		<td><strong><?php echo $nomfrs;?></strong></td>
		<td align="right"><?php echo $j."/".$totpages ;?></td>
	</tr>
</table>

<table align="center" width="100%" >
  <tr><td><strong>Delais de livraison</strong>:  
	<?php if($dliv==0)
	echo 'Immediat';
	else
	echo $dliv.'&nbsp;Jours';
	?></td></tr>
  <tr><td><strong>Lieu de livraison</strong>:<?php echo $lieu;?></td></tr>
  <tr><td><strong>Mode de livraison</strong> : <?php echo $nomliv;?></td></tr>
</table>
<br><br>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<?php 
$tottva=0;
$totht=0;
$ff=0;
$rem=0;
$totttc=0;
$rem1=0;
$totff=0;

for($cart=((($j-1)*14)+1);$cart <=($j*14); $cart++)
{
	if($ccart>$cart)
	{
		if($art[$cart][3]!=NULL)
		{
		?>
	  <tr>
		<td align="center" width="5%"><font size="-1"><?php echo $art[$cart][3];?></font></td>
		<?php 
		$tht=($art[$cart][5]*$art[$cart][4]);
		$totht=$totht+$tht;
		if($art[$cart][14]==1)
		$ff=($art[$cart][5]*$art[$cart][4]/100);
		else
		$ff=0;
		
		$totff=$totff + $ff;
		$rem1=(($tht + $ff )* $art[$cart][8] /100);
		$rem=$rem+$rem1;
		$tva1=($tht-$rem1 + $ff )*($art[$cart][6]/100);
		$tottva=$tottva+$tva1;
		$totttc=$tottva+$totht + $totff - $rem;
		?>
		<td width="40%"><font size="-1"><?php echo $art[$cart][10];?></font></td>
		<td width="10%" align="right"><font size="-1"><?php echo $art[$cart][9];?></font></td>
		<td width="6%">&nbsp;</td>
		<td width="9%"><font size="-1"><?php if ($art[$cart][2]==01) echo $art[$cart][11];
					else echo $art[$cart][11].'-'.$art[$cart][12];?></font></td>
		<td align="right" width="15%"><font size="-1"><?php echo number_format($art[$cart][5],3,',','.');?></font></td>
		<td align="right" width="15%"><font size="-1"><?php echo number_format($tht,3,',','.');?></font></td>
	  </tr>
	  <?php }
	  }	
}
//$totlettre=NumberToLetter($totttc);
$totremise=0;
		$rest=10-$nbart;
		for($cc=1; $cc<=$rest; $cc++)
		{
			echo '<tr><td>ss&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		}

?>
<tr><td colspan="11">&nbsp;</td></tr>

<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>

<tr>
    <td colspan="3" rowspan="5">&nbsp;</td>
    <td colspan="3" align="left"><font size="-1">&nbsp;</font></td>
    <td align="right"><font size="-1">&nbsp;
	<?php if ($totpages == $j ) { echo number_format($totht5,3,',','.'); } ?></font></td>
</tr>
</table>
<br><br>
<table width="100%">
<tr><?php 
if ($totpages == $j )
	{
		echo '<td>Arrete le present bon de commande &agrave; la somme de : '.$ttc.'</td>'; 
	}
?>
</tr>
</table>
<div class="saut_a"></div>
<?php } ?>
</body>

<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>