<?php
require("../verif1.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
?>
<head>
<title>Edition DP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.Style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}

.Style4 {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
.Style8 {
	font-size: 22px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
.Style5 {
	color: #000000;
	font-size: 16px;
}
-->
</style>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
 <?php $req="select * from dpe where dpexe = ".$exe." and dpcod=".$code;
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
$reqnbr='select count(*) from dpd where dpexe = '.$exe.' and dpcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
//$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=0;
$nb=odbc_result($curnbr,1);
$nbpage= 1;
$totpages = ($nb-($nb%11))/11 +1;
//echo $nbpage;
//echo 'nb'.$nb;
//echo 'totpages'.$totpages;
// parcours des fournisseurs
$reqnbrfrs='select count(*) from dpfrs where dpexe = '.$exe.' and dpcod='.$code;
$curnbrfrs= odbc_exec($cnx,$reqnbrfrs);	
$nbfrs=odbc_result($curnbrfrs,1);
//echo $nbfrs;
if($nbfrs >0)
{
	// l'edition des DP par fournisseur
	$reqfrs='select * from dpfrs where dpexe = '.$exe.' and dpcod='.$code.' order by frsnum';
	$curfrs= odbc_exec($cnx,$reqfrs);	
	while (odbc_fetch_row($curfrs))
	{
		$codfrs=odbc_result($curfrs,3);
		//echo $codfrs;
		$reqdetailfrs='select * from frs where frscod = '.$codfrs;
		$curdetailfrs= odbc_exec($cnx,$reqdetailfrs);
		$nomfrs=odbc_result($curdetailfrs,2);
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
	
?>
 <table width="100%">
 <tr><td>&nbsp;</td><td width="24%" rowspan="7"><samp class="Style4">
  <p>&nbsp;</p>
  </samp></td><td>&nbsp;</td><td>&nbsp;</td></tr>
  <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>

 <tr><td align="center" width="37%"><span class="Style5"><strong>Direction Des Achats &amp; March&eacute;s </strong></span></td>
  <td width="18%"><span class="Style5"> <strong>Fournisseur : </strong></span></td>
  <td width="21%"><strong><?php echo $nomfrs;?></strong></td>
 </tr>
  <tr>
    <td align="center"><span class="Style5"><strong>Division Des Achats </strong></span></td>
    <td><span class="Style5"><strong>Matricule Fiscal  : </strong></span></td>
    <td><span class="Style5"><strong><?php echo $mle;?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="Style5"><strong>Service Des Achats locaux </strong></span></td>
    <td><strong>Fax : </strong></td>
    <td><strong><?php echo $faxfrs;?></strong></td>
  </tr>
  <tr>
    <td align="center">TEL : 71789486-71348555 </td>
    <td rowspan="2">&nbsp;</td>
    <td rowspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td align="center">FAX : 71788488-71344543-71338100 </td>
  </tr>
</table>
<table align="center" width="100%" ><tr>
  <td width="8%" align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
  <td colspan="2" align="center"><samp class="Style8">Demande de Prix N&deg; </samp></td>
  <td width="7%" align="left"><samp class="Style8"><?php echo $code;?></samp></td>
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
    <td><strong><?php echo $exe;?></strong></td>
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
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="2%" rowspan="2"><span class="Style2"> N&deg;</span></td>
<td width="8%" rowspan="2" align="center"><span class="Style2">Code</span></td>
<td width="21%" rowspan="2" align="center"><span class="Style2">R&eacute;f&eacute;rence</span></td>
<td width="29%" rowspan="2"><span class="Style2">D&eacute;singation</span></td>
<td width="3%" rowspan="2"><span class="Style2">U.D</span></td>
<td width="5%" rowspan="2"><span class="Style2">Qt&eacute;</span></td>
<td colspan="2" align="center"><span class="Style2">Prix Unitaires</span></td>
<td width="9%" rowspan="2" align="center"><span class="Style2">Marque</span></td>
<td width="7%" rowspan="2" align="center"><span class="Style2">Delais de Livraison</span></td>
</tr>
<tr>
  <td width="8%" align="center"><span class="Style2">H.TVA</span></td>
  <td width="8%" align="center"><span class="Style2">TVA</span></td>
  </tr>
<?php $reqart='select * from dpd where dpexe = '.$exe.' and dpcod='.$code.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
while (odbc_fetch_row($curart))
{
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
		$artlib = odbc_result($curlib,24);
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
		$const[$ct][2] = odbc_result($curconst,3);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =odbc_result($curconst1,3);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	//echo 'cc'.$nbct;
	?>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $codart;?></td><td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td><td><?php echo $ud.'-'.$tail;?></td>
	<td><?php echo $qteart1;?></td><td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	</tr>
	<?php }

?>
</table>
<?php echo '<table><tr><td>&nbsp;</td></tr>';
if ($nb < 11) $rest=5 + ($nb %10);
else $rest=5 + ($nb -(($nb-($nb%10))/10));
//echo $rest.'rest';
for ($compt=1; $compt < $rest; $compt++)
{
//echo '<p>&nbsp;</p>'
echo '<tr><td>&nbsp;</td></tr>';
}
echo '</table>';
?>
<table align="center" width="100%" border="1" cellpadding="0" cellspacing="0"><tr><td width="50%">
<table width="100%">
  <tr>
    <td align="center">OBSERVATION</td>
    </tr>
  <tr>
    <td align="center">...................................................................</td>
    </tr>
  <tr>
    <td align="center">...................................................................</td>
    </tr>
  <tr>
    <td align="center">...................................................................</td>
    </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
</table>
</td>
<td width="50%">
<table width="100%">
  <tr>
    <td>Mode de paiement : ....................</td>
  </tr>
  <tr>
    <td>Mode de livraison : .....................</td>
  </tr>
  <tr>
    <td>Offre valable au : ........................</td>
  </tr>
  <tr>
    <td align="center">SIGNATURE ET CACHET </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</td>
</tr></table>
<table width="100%"><tr>
  <td colspan="2">Votre offre doit parvenir par fax ou sous pli f&eacute;rm&eacute; &agrave; la direction des Achats et March&eacute; S.T.T d&eacute;p&ocirc;t charguia au plus tard le : <strong><?php echo $dlimit;?></strong></td>
</tr>
<tr>
  <td colspan="2">Toute offre parvenie au-del&agrave; de cette date sera rejet&eacute;e. </td>
</tr>
<tr>
    <td colspan="2"><strong>N.B.</strong> : Indiquez S.V.P	 </td>
</tr>
<tr>
  <td width="11%">&nbsp;</td>
  <td width="89%">* La Marque. </td>
</tr>
<tr>
  <td width="11%">&nbsp;</td>
  <td width="89%">* Le Pays d'origine. </td>
</tr>
<tr>
  <td width="11%">&nbsp;</td>
  <td width="89%">* La dur&eacute;e de garantie et le service apr&egrave;s vente. </td>
</tr>
<tr><td>&nbsp;</td>
<td>* La Disponibilit&eacute; </td>
</tr>
<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
</table>
<?php }
}
?>


<script language="JavaScript" type="text/JavaScript">
<!--
window.print();
//window.location='ges_dap.php';
</script>

</html>