<?php
require("../verif1.php");
include("../connect.php");

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$exedp=$_REQUEST['exedp'];
$code=$_REQUEST['code'];
$frs=$_REQUEST['frs'];

// chercher si l'utilisateur est bus ou ferre 
$req03="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
$tel='';
$fax='';
$res='';

if ($prof==2) 
{
	$tel=' 71 904 927'; //71 789 486
	$fax=' 71 904 859'; // 71 788 488 -- 71 773 916
	$res=' BUS';
}
else
  if ($prof==12) 
  	{
  	$tel=' 71 904 927'; //71 348 555
	$fax=' 71 904 859'; //71 344 543
	$res=' FERRE';
	}
	else
	{
  	$tel=' 71 904 927'; //71 789 486 - 71 348 555
	$fax=' 71 904 859'; // 71 788 488 - 71 344 543 --71 773 916 - 71 344 543
	}
	
?>
<head>
<title>Edition DP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<body background="../images/sigle.gif">
 <?php $req="select * from dpdame where dpexe = ".$exedp." and dpcod=".$code;
$curdp= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdp);
if ( $row_Recordset1 != null ) 
{
	$coddp =odbc_result($curdp,1);
	$exedp =odbc_result($curdp,2);
	$dpdate =odbc_result($curdp,3);
	$drep =odbc_result($curdp,12);
	$aa=substr($dpdate,0,4);
	$mm=substr($dpdate,4,2);
	$jj=substr($dpdate,6,2);
	$dlimit=date("d/m/Y",mktime(0,0,0,$mm,($jj+$drep),$aa));
}
$reqnbr='select count(*) from dpdamd where dpexe = '.$exedp.' and dpcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
//$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=0;
$nb=odbc_result($curnbr,1);
$nbpage= 1;
$totpages = ($nb-($nb%9))/9 +1;
$cptligne=0;


$reqdetailfrs='select * from frs where frscod = '.$frs;
$curdetailfrs= odbc_exec($cnx,$reqdetailfrs);
$nomfrs=trim(odbc_result($curdetailfrs,2));
$adrfrs=odbc_result($curdetailfrs,3);
$cpostfrs=odbc_result($curdetailfrs,4);
$telfrs=odbc_result($curdetailfrs,5);
$faxfrs=odbc_result($curdetailfrs,6);
$mlfrs=odbc_result($curdetailfrs,13);
$clefrs=odbc_result($curdetailfrs,14);
$tvafrs=odbc_result($curdetailfrs,15);
$catfrs=odbc_result($curdetailfrs,16);
$etabfrs=odbc_result($curdetailfrs,17);
$mle=$mlfrs.' '.$clefrs.' '.$tvafrs.' '.$catfrs.' '.$etabfrs;
if(strlen($nomfrs)>20) 
{
//echo 'nom';
$cptligne=$cptligne+1;
}
if(strlen($nomfrs)>40) 
{
//echo 'nom';
$cptligne=$cptligne+1;
}

if(strlen($nomfrs)>60) 
{
//echo 'nom';
$cptligne=$cptligne+1;
}

$art=array();
//detatil de la demande de prix
$reqart='select * from dpdamd where dpexe = '.$exedp.' and dpcod='.$code.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$ccart=1;
while (odbc_fetch_row($curart))
{
	$cptligne=$cptligne+1;
	//$udart = '';
	/*$artseq = odbc_result($cur2,4);
	//$udart = odbc_result($cur2,7);
	$qteliv = odbc_result($cur2,7);
	$qteliv1=(int) ($qteliv);
	$artlib = odbc_result($cur2,3);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,6);
	$note= odbc_result($cur2,8);*/
	
	$art[$ccart][1]=odbc_result($curart,7);
	$art[$ccart][2]=odbc_result($curart,5);
	$art[$ccart][3]=odbc_result($curart,9);
	$qteart=odbc_result($curart,8);
	$art[$ccart][4]=odbc_result($curart,6);
	$art[$ccart][5]=(int)($qteart);
	$reqlib="select * from art where artcod =".$art[$ccart][1];
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	
	if(strlen($art[$ccart][1])>30) 
	{
	//echo 'nom';
	$cptligne=$cptligne+1;
	}
	
	// constructeur  /  fabriquant
	//Constructeur
	$ct=1;
	$ccart=$ccart+1;
	
}

for($j=1;$j<=$totpages;$j++)
{	
?>
<div>&nbsp;</div>
 <table width="100%">
 <tr>
   <td align="left">&nbsp;</td>
   <td align="left">&nbsp;</td>
   <td width="14%" rowspan="7">&nbsp;</td>
   <td>&nbsp;</td>
   <td>&nbsp;</td>
 </tr>
 <tr>
   <td align="left">&nbsp;</td>
   <td align="left"><span class="noir_14"><strong>STT</strong></span></td>
   <td>&nbsp;</td>
   <td>&nbsp;</td>
 </tr>
 <tr>
   <td align="left" width="3%">&nbsp;</td>
   <td align="left" width="39%"><span class="noir_14">DCGF - DAP - DAM </span></td>
   <td width="16%"><span class="noir_14"> Fournisseur : </span></td>
  <td width="28%"><?php echo $nomfrs;?></td>
 </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="left"><span class="noir_14">Division Des Achats </span></td>
    <td><span class="noir_14">Matricule Fiscal  : </span></td>
    <td><?php echo $mle;?></td>
  </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="left"><span class="noir_14">Service Des Achats locaux / <?php echo $res;?></span></td>
    <td>Fax : </td>
    <td><?php echo $faxfrs;?></td>
  </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="left">TEL : <?php echo $tel;?></td>
    <td rowspan="2">&nbsp;</td>
    <td rowspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="left">FAX : <?php echo $fax;?></td>
  </tr>
</table>
<table align="center" width="100%" ><tr>
  <td width="8%" align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
  <td colspan="4" align="center"><samp class="Bleu_22_b">Demande de Prix Pour DAM N&deg;</samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></td>
  <td width="29%" align="center">&nbsp;</td>
</tr>
  <tr>
    <td width="8%" align="center">&nbsp;</td>
    <td width="14%">&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
  </tr>
  <tr>
    <td></td>
    <td><?php // echo $exedp;?></td>
    <td width="9%"><strong>Date  : </strong></td>
    <td width="11%"><strong><?php echo $jj.'/'.$mm.'/'.$aa;?></strong></td>
    <td width="22%">&nbsp;</td>
    <td width="7%"><strong>Page  :</strong></td>
    <td><strong><?php echo $j.'/'.$totpages;?></strong></td>
  </tr>
</table>
<table width="100%" align="center">
  <tr>
    <td>&nbsp;</td>
  </tr>
   <tr>
    <td>Nous vous demandons de faire parvenir votre meilleure offre de prix et de d&eacute;lais pour les articles suivant en indiquant le N&deg; de la demande de prix et en respectant la date limite de r&eacute;ponse indiqu&eacute;e ci-dessous. </td>
  </tr>
</table>
<br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr>
	<td width="3%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
	<td width="28%" rowspan="2" align="center"><span class="Libelle">D&eacute;signation</span></td>
	<td width="21%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	
	<td width="5%" rowspan="2" align="center"><span class="Libelle">Qt&eacute;</span></td>
	<td colspan="2" align="center"><span class="Libelle">Prix Unitaires</span></td>
	<td width="5%" rowspan="2" align="center"><span class="Libelle">Taux Remise</span></td>
	<td width="8%" rowspan="2" align="center"><span class="Libelle">Marque</span></td>
	<td width="8%" rowspan="2" align="center"><span class="Libelle">D&eacute;lais de Livraison</span></td>
</tr>
<tr>
  <td width="9%" align="center"><span class="Libelle">H.TVA</span></td>
  <td width="7%" align="center"><span class="Libelle">Taux TVA</span></td>
  </tr>
<?php // le detail 
//le compteur de debut =($j-1)*9
// le compteur de fin = $j*9
for($cart=((($j-1)*9)+1);$cart <=($j*9); $cart++)
{
	//echo 'cc'.$cart.'jj'.$j;
	if($ccart>$cart)
	{
		if($art[$cart][1]!= NULL)
		{
		?>
	
	<tr><td align="center"><?php echo $art[$cart][1];?></td>
	<?php 	echo '<td>'.$art[$cart][2].'</td>';
	
	?>
	
	<td><?php echo $art[$cart][3];?></td>
	<td align="right"><?php echo number_format($art[$cart][5],0,'','.');?></td><td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	
	</tr>
	<?php }	
}
}
?>
</table>

<?php //echo 'ligne'.$cptligne;
echo '<table><tr><td>&nbsp;</td></tr>';
//if ($cptligne <= 12) $rest=1 + (12 - $cptligne);
if($j<$totpages)
$rest=2;
//else $rest=1 + ($cptligne -(($cptligne-($cptligne%10))/10));
else $rest= 2 + (12-($cptligne%12));
//echo 'rest'.$rest;
$ccl=$cptligne%11;
//echo 'cc'.$ccl;
for ($compt=1; $compt < $rest; $compt++)
{
echo '<div>&nbsp;</div>';
//echo '<tr><td>&nbsp;</td></tr>';
}
//echo 'rest'.$rest;
echo '</table>';
?>
<table align="center" width="100%" border="1" cellpadding="0" cellspacing="0"><tr><td width="30%">
<table width="100%">
  <tr>
    <td align="center">SIGNATURES</td>
    </tr>
  <tr>
    <td align="center">&nbsp;</td>
    </tr>
  <tr>
    <td align="center">&nbsp;</td>
    </tr>
  <tr>
    <td align="center">&nbsp;</td>
    </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
</table>
</td>
<td width="68%">
<table width="100%">
  <tr>
    <td width="50%">Mode de paiement : ....................</td>
    <td width="50%">Mode de livraison : .....................</td>
  </tr>
  <tr>
    <td width="50%">Offre valable au : ........................</td>
    <td width="50%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="center">SIGNATURE ET CACHET </td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
</td>
</tr></table>
<table width="100%"><tr>
  <td width="100%">Votre offre doit parvenir par FAX  &agrave; la direction des Achats et March&eacute;s S.T.T  au plus tard  <u> <?php // echo $drep;?> 3 jours apr&eacute;s  la date de r&eacute;ception de cette demande</u>.</td>
</tr>
<tr>
  <td>Toute offre parvenue au-del&agrave; de ce d&eacute;lais  sera rejet&eacute;e. </td>
</tr>
<tr>
    <td><strong>N.B.</strong> : Indiquez S.V.P	 : <u>La Marque</u> , <u>D&eacute;lais de livraison</u> , <u>Le Pays d'origine</u> et <u>La Disponibilit&eacute;</u>.</td>
</tr>
</table>
<p>&nbsp;</p>
<?php }
//}
?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
	//window.location='ges_dap.php';
</script>
</html>