<?php //@session_start();
require("../verif1.php");
include("../connect.php");

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
?>
<head>
<title>Edition DP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
 <?php $req="select * from dpe where dpexe = ".$exedp." and dpcod=".$code;
$curdp= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdp);
if ( $row_Recordset1 != null ) 
{
	$coddp =odbc_result($curdp,1);
	$exedp =odbc_result($curdp,2);
	$dpdate =odbc_result($curdp,3);
	$drep =odbc_result($curdp,12);
	$a=substr($dpdate,0,4);
	$m=substr($dpdate,4,2);
	$j=substr($dpdate,6,2);
	$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
}
$reqnbr='select count(*) from dpd where dpexe = '.$exedp.' and dpcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
//$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=0;
$nb=odbc_result($curnbr,1);
$nbpage= 1;
$totpages = ($nb-($nb%10))/10 +1;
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
if(strlen($nomfrs)>18) 
{
//echo 'nom';
$cptligne=$cptligne+1;
}

	
?>
 <table width="100%">
 <tr>
   <td align="left">&nbsp;</td>
   <td align="left">&nbsp;</td>
   <td width="14%" rowspan="6">&nbsp;</td>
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
    <td align="left"><span class="noir_14">Service Des Achats locaux </span></td>
    <td>Fax : </td>
    <td><?php echo $faxfrs;?></td>
  </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="left">TEL : 71789486-71348555</td>
    <td rowspan="2">&nbsp;</td>
    <td rowspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="left">FAX : 71788488-71344543-71338100 </td>
  </tr>
</table>
<table align="center" width="100%" ><tr>
  <td width="8%" align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
  <td colspan="2" align="center"><samp class="Bleu_22_b">Demande de Prix N&deg; </samp></td>
  <td width="7%" align="left"><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></td>
  <td width="29%" align="center">&nbsp;</td>
</tr>
  <tr>
    <td width="8%" align="center">&nbsp;</td>
    <td width="14%">&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
  </tr>
  <tr>
    <td><strong>Exercice  : </strong></td>
    <td><strong><?php echo $exedp;?></strong></td>
    <td width="9%"><strong>Date  : </strong></td>
    <td width="11%"><strong><?php echo $j.'/'.$m.'/'.$a;?></strong></td>
    <td width="22%">&nbsp;</td>
    <td><strong>Page  :</strong></td>
    <td><strong><?php echo $nbpage.'/'.$totpages;?></strong></td>
  </tr>
</table>
<table width="100%" align="center">
  <tr>
    <td>&nbsp;</td>
  </tr>
   <tr>
    <td>Nous vous prions de nous faire parvenir votre meilleure offre de prix et de d&eacute;lais pour les produits ou les services en indiquant le N&deg; de la demande de prix et en respectant la date limite de reponse indiqu&eacute;e ci-dessous. </td>
  </tr>
</table>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="2%" rowspan="2"><span class="Libelle"> N&deg;</span></td>
<td width="20%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
<td width="30%" rowspan="2" align="center"><span class="Libelle">D&eacute;signation</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
<td width="6%" rowspan="2" align="center"><span class="Libelle">Qt&eacute;</span></td>
<td colspan="2" align="center"><span class="Libelle">Prix Unitaires</span></td>
<td width="8%" rowspan="2" align="center"><span class="Libelle">Marque</span></td>
<td width="7%" rowspan="2" align="center"><span class="Libelle">Delais de Livraison</span></td>
</tr>
<tr>
  <td width="7%" align="center"><span class="Libelle">H.TVA</span></td>
  <td width="7%" align="center"><span class="Libelle">TVA</span></td>
  </tr>
<?php $reqart='select * from dpd where dpexe = '.$exe.' and dpcod='.$code.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$ccart=1;
while (odbc_fetch_row($curart))
{
	$cptligne=$cptligne+1;
	$codart=odbc_result($curart,5);
	$udart=odbc_result($curart,6);
	$seqart=odbc_result($curart,7);
	$qteart=odbc_result($curart,8);
	$qteart1=(int)($qteart);
	$refart=odbc_result($curart,9);
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib1 = trim(odbc_result($curlib,24));
		$artlib = substr($artlib1, 0, 30);
	}
	if(strlen($artlib1)>25) 
	{
	//echo 'nom';
	$cptligne=$cptligne+1;
	}
	$requd="select * from udist where udcod =".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$ud = odbc_result($curud,2);
		$tail = odbc_result($curud,4);
	}
	// constructeur  /  fabriquant
	//Constructeur
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
		//if(strlen($const[1][2])>10) $cptligne=$cptligne+1;
	}
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =odbc_result($curconst1,3);
		
		//echo $const[$ct][1];
		//if(strlen($const[$ct][2])>10) $cptligne=$cptligne+1;
		$ct++;
	}
	$nbct=$ct-1;
	//echo 'cc'.$nbct;
	?>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><table>
	<?php if($nbct >1)
	$cptligne=$cptligne+1;
	//$cptligne=$cptligne+$nbct-1;
	for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td><td><?php echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo $qteart1;?></td><td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	</tr>
	<?php }

?>
</table>
<?php //echo 'ligne'.$cptligne;
echo '<table><tr><td>&nbsp;</td></tr>';
if ($cptligne <= 12) $rest=4 + (12 - $cptligne);
//else $rest=1 + ($cptligne -(($cptligne-($cptligne%10))/10));
else $rest=4 + ($cptligne%12);
//echo 'rest'.$rest;
//$ccl=($cptligne%10);
//echo 'cc'.$ccl;
for ($compt=1; $compt < $rest; $compt++)
{
echo '<p>&nbsp;</p>';
//echo '<tr><td>&nbsp;</td></tr>';
}
//echo 'rest'.$rest;
echo '</table>';
?>
<table align="center" width="100%" border="1" cellpadding="0" cellspacing="0"><tr><td width="30%">
<table width="100%">
  <tr>
    <td align="center">OBSERVATION</td>
    </tr>
  <tr>
    <td align="center">..............................................</td>
    </tr>
  <tr>
    <td align="center">..............................................</td>
    </tr>
  <tr>
    <td align="center">..............................................</td>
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
  <td colspan="3">Votre offre doit parvenir par fax ou sous plis ferm&eacute; &agrave; la direction des Achats et March&eacute;s S.T.T d&eacute;p&ocirc;t charguia au plus tard le : <strong><?php echo $dlimit;?></strong></td>
</tr>
<tr>
  <td colspan="3">Toute offre parvenie au-del&agrave; de cette date sera rejet&eacute;e. </td>
</tr>
<tr>
    <td colspan="3"><strong>N.B.</strong> : Indiquez S.V.P	 </td>
</tr>
<tr>
  <td width="7%">&nbsp;</td>
  <td width="44%">* La Marque. </td>
  <td width="49%">* Le Pays d'origine. </td>
</tr>
<tr>
  <td width="7%">&nbsp;</td>
  <td width="44%">* La dur&eacute;e de garantie et le service apr&egrave;s vente. </td>
  <td width="49%">* La Disponibilit&eacute; </td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td colspan="2">&nbsp;</td>
</tr>
</table>
<?php //}
//}
?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
	//window.location='ges_dap.php';
</script>
</html>