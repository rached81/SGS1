<?php
require("../verif1.php");
include("../connect.php");

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$exedp=$_REQUEST['exedp'];
$code=$_REQUEST['code'];
$frs=$_REQUEST['frs'];
$j=1;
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
	$fax=' 71 788 488';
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
	$fax='71 788 488 - 71 344 543';
	}
	
?>
<head>
<title>Edition DP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
 <?php $req="select * from dpe where dpexe = ".$exedp." and dpcod=".$code;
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
$reqnbr='select count(*) from dpd where dpexe = '.$exedp.' and dpcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
//$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=0;
$nb=odbc_result($curnbr,1);
$nbpage= 1;
$totpages = ($nb-($nb%9))/9 +1;
//echo 'tt'.$totpages;
if ($nb==9) $totpages=1;
//echo 'tt1'.$totpages;
$cptligne1=0;
$cptligne=0;
$totpages=$totpages+1;
//echo 'nb'.$nb;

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


$art=array();
//detatil de la demande de prix
$reqart='select * from dpd where dpexe = '.$exedp.' and dpcod='.$code.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$ccart=1;
while (odbc_fetch_row($curart))
{
	$cptligne1=$cptligne1+1;
	$art[$ccart][1]=odbc_result($curart,5);
	$art[$ccart][2]=odbc_result($curart,6);
	$art[$ccart][3]=odbc_result($curart,7);
	$qteart=odbc_result($curart,8);
	$art[$ccart][4]=(int)($qteart);
	$art[$ccart][5]=odbc_result($curart,9);
	$reqlib="select * from art where artcod =".$art[$ccart][1];
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib1 = trim(odbc_result($curlib,24));
		$art[$ccart][6] = $artlib1;
	}
	if(strlen($artlib1)>30) 
	{
	//echo 'nom';
	$cptligne1=$cptligne1+1;
	}
	$requd="select * from udist where udcod =".$art[$ccart][2];
	$curud= odbc_exec($cnx,$requd);
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$art[$ccart][7] = odbc_result($curud,2);
		$art[$ccart][8] = odbc_result($curud,4);
	}
	// constructeur  /  fabriquant
	//Constructeur
	$ct=1;
	$ccc=0;
	$art[$ccart][13]=0;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$art[$ccart][1]." and refart.etatcod=1";
	
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$art[$ccart][9]=$const[$ct][1];
		$art[$ccart][10]=$const[$ct][2];
		$art[$ccart][12]=odbc_result($curconst,1);
		$ccc=1;
		$art[$ccart][13]=1;
		//$tail = odbc_result($curud,4);
		//if(strlen($art[$ccart][10])>10) $cptligne=$cptligne+1;
		$ct=$ct+1;
	}
	//echo 'frs'.$art[$ccart][9];
	//echo 'cc'.$ccart;
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$art[$ccart][1]." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const1[$ccart][$ct][1] =odbc_result($curconst1,2);
		$const1[$ccart][$ct][2] =odbc_result($curconst1,3);
		$const1[$ccart][$ct][3] =odbc_result($curconst1,1);
		//$art[$ccart][9+$ct]=$const[$ct][1];
		//$art[$ccart][10+$ct]=$const[$ct][2];
		
		//echo $const[$ct][1];
		//if(strlen($const1[$ccart][$ct][2])>10) $cptligne=$cptligne+1;
		$ct++;
	}
	$nbct=$ct-1;
	$art[$ccart][11]=$nbct;
	$ccart++;
}


?>
<div>&nbsp;</div><br>
 <table width="90%">
 <tr>
   <td align="left" class="noir_14_b_1"><u>Soci&eacute;t&eacute; des Transports de Tunis (STT)</u></td>
   </tr>
 <tr>
   <td align="left" width="39%"> <span class="noir_14_b_1"><u>D&eacute;partement des Approvisionnements</u></span></td>
   </tr>
  <tr>
    <td align="left" class="noir_14_b_1"><u>Direction des Achats et March&eacute;s</u></td>
   </tr>
  <tr>
    <td align="left" class="noir_14_b_1"><u>TEL :</u> 71 904 927 </td>
   </tr>
  <tr>
    <td align="left" class="noir_14_b_1"><u>FAX :</u> 71 904 859</td>
  </tr>
</table>
<br> &nbsp; 
<table align="center" width="90%" ><tr>
  <td colspan="2" align="center"><u><samp class="Bleu_22_b">LETTRE DE CONSULTATION R<?php if ($prof==2) echo "B"; else echo "F"; ?>/L N&deg;</samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></u></td>
  </tr>

  <tr>
    <td colspan="3" align="center">&nbsp;<br> &nbsp; <br> &nbsp; <br></td>
  </tr>
 
  <tr>
    <td width="19%" align="left" class="noir_14_b_1"><u>Fournisseur : </u></td>
    <td  align="left" class="noir_14_b_1"><?php echo $nomfrs;?></td>
  </tr>
  <tr>
    <td align="left" class="noir_14_b_1"><u>Matricule Fiscal  : </u></td>
    <td  align="left" class="noir_14_b_1"><?php echo $mle;?></td>
  </tr>
  <tr>
    <td align="left" class="noir_14_b_1"><u>Fax : </u></td>
    <td align="left" class="noir_14_b_1"><?php echo $faxfrs;?></td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td align="center"> <br> &nbsp; <br> &nbsp; <br></td>
  </tr>
</table>
<table width="90%" align="center">
  <tr>
    <td><span class="noir_16_b"><u>Page : </u><?php echo "1/".$totpages;?></span><br>
      <u ><span class="noir_16_b">Objet : </span></u> &nbsp;<span class="noir_18_a">Demande d' offre de prix et conditions commerciales</span> <br> 
        &nbsp;<br> 
        &nbsp;<br>  
        &nbsp;<br>
      </p></td>
    <?php //echo $j.'/'.$totpages;?>
  </tr>
   <tr>
    <td><blockquote class="noir_18_a">Messieurs, </blockquote></td>
  </tr>
   <tr>
     <td><div align="justify" >&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
       <span class="noir_18_a"> nous vous demandons de faire parvenir &agrave; la STT votre meilleure offre de prix, mode et d&eacute;lai de livraison, d&eacute;lai de garantie, ect..., pour la fourniture  des articles objet du bordereau des prix / d&eacute;tail estimatif ci-joint. </span><br>
     &nbsp; </div></td>
  </tr>
   <tr>
     <td><div align="justify">&nbsp; &nbsp; &nbsp; &nbsp; <span class="noir_18_a">&nbsp;Votre offre &eacute;tablie au nom de la STT, doit parvenir sous pli ferm&eacute; anonyme par porteur, par voie postale ou par rapide poste à la Direction des Achats et March&eacute;s sis à l'avenue du japon Montplaisir Tunis, tous les jours ouvrable de 8h à 14h, portant la mention " à ne pas ouvrir offre de prix <strong> R<?php if ($prof==2) echo "B"; else echo "F"; ?>/L N&deg; <?php echo $code.'/'.$exedp;?></strong> et ce au plus tard <br>
           le <strong><?php echo $dlimit;?></strong> (le cachet du bureau d'ordre central fait foi) ".</span><br> 
     &nbsp;</div></td>
   </tr>
   <tr>
     <td>&nbsp;
       <div align="justify"><span class="noir_18_a"> &nbsp; &nbsp; &nbsp; &nbsp;Toute offre de prix parvenue après la date limite cit&eacute;e ci-dessus  sera rejet&eacute;e.</span><br> 
     &nbsp;</div></td>
   </tr>
   <tr>
     <td>&nbsp;<br> &nbsp;<br> &nbsp;<br> &nbsp;</td>
   </tr>   
   <tr>
     <td align="center"><strong class="noir_16_b_1">LE DIRECTEUR DES ACHATS ET MARCHES</strong></td>
   </tr>
   <!--<tr>
     <td align="center"><strong><span class="noir_16_b_1">H.MESSAOUDI</span></strong></td>
   </tr>-->
</table>
<br>
<div class="saut_a">&nbsp;</div>
<div align="center"  class="Bleu_22_b">LETTRE DE CONSULTATION R<?php if ($prof==2) echo "B"; else echo "F"; ?>/L N&deg;</samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></u></div>

<?php 
for($j=2;$j<=$totpages; $j++)
{
?>
<br> 
&nbsp;
<span class="noir_16_b"><u>Page :</u> <?php echo $j."/".$totpages;?></span>&nbsp; &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp; &nbsp;   &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;   &nbsp;   &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;   <span  class="noir_20">BORDEREAU DES PRIX / DETAIL ESTIMATIF</span><br> &nbsp; 
<table width="90%" border="1" cellpadding="0" cellspacing="0">
<tr>
	<td width="5%" rowspan="2" align="center" class="Libelle"> N&deg; D'ordre </td>
	<td width="20%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span>s</td>
	<td width="33%" rowspan="2" align="center" class="Libelle">D&eacute;signation</td>
	<td width="6%" rowspan="2" align="center" class="Libelle">Marque</td>
	<td width="6%" rowspan="2" align="center" class="Libelle">Pays d'origine </td>
	<td width="3%" rowspan="2" align="center" class="Libelle">U.D</td>
	<td width="4%" rowspan="2" align="center" class="Libelle">Qt&eacute; dem</td>
	<td width="5%" rowspan="2" align="center" class="Libelle">Qt&eacute; disp</td>
	<td colspan="2" align="center" class="Libelle">Prix Unitaires</td>
	<td width="3%" rowspan="2" align="center" class="Libelle">Taux Remise</td>
	<td width="7%" rowspan="2" align="center" class="Libelle">Prix unitaire TTC</td>
</tr>
<tr>
  <td width="7%" align="center" class="Libelle">H.TVA</td>
  <td width="3%" align="center" class="Libelle">Taux TVA</td>
  </tr>
<?php // le detail 
//le compteur de debut =($j-1)*9
// le compteur de fin = $j*9
//for($cart=1; $cart <=$nb; $cart++)
$nn=$j-1;
for($cart=((($nn-1)*9)+1);$cart <=($nn*9); $cart++)

{
	//echo 'cc'.$cart.'jj'.$j;
	if($ccart>$cart)
	{
		if($art[$cart][3]!= NULL)
		{
			$cptligne=$cptligne+1;
			if(strlen($art[$cart][6])>30) 
			{
			//echo 'nom';
			$cptligne=$cptligne+1;
			}
			
		?>
	
	<tr><td align="center"><?php echo $art[$cart][3];?></td>
	<td><table>
	<?php if($art[$cart][11] >1)
	$cptligne=$cptligne+1;
	//echo 'frs'.$art[$cart][9];
	if ($art[$cart][13]==1)
	{	
		if(strlen($art[$cart][10])>10) $cptligne=$cptligne+1;
		if(($art[$cart][12]==51)||($art[$cart][12]==55)||($art[$cart][12]==31)||($art[$cart][12]==33)||($art[$cart][12]==32)||($art[$cart][12]==30))
		echo '<tr><td><font size="-1">'.$art[$cart][10].'</font></td></tr>';
		else
		echo '<tr><td><font size="-1">'.$art[$cart][9].' : '.$art[$cart][10].'</font></td></tr>';
	
		//$cptligne=$cptligne+$nbct-1;
		//echo 'nbfr'.$art[$cart][11];
		for($i=2;$i<=$art[$cart][11];$i++)
		{
		if(($const1[$cart][$i][3]==51)||($const1[$cart][$i][3]==55)||($const1[$cart][$i][3]==31)||($const1[$cart][$i][3]==33)||($const1[$cart][$i][3]==32)||($const1[$cart][$i][3]==30))
		echo '<tr><td><font size="-1">'.$const1[$cart][$i][2].'</font></td></tr>';
		else
		echo '<tr><td><font size="-1">'.$const1[$cart][$i][1].' : '.$const1[$cart][$i][2].'</font></td></tr>';
		}
	}
	else
	{
		for($i=1;$i<=$art[$cart][11];$i++)
		{
		if(($const1[$cart][$i][3]==51)||($const1[$cart][$i][3]==55)||($const1[$cart][$i][3]==31)||($const1[$cart][$i][3]==33)||($const1[$cart][$i][3]==32)||($const1[$cart][$i][3]==30))
		echo '<tr><td><font size="-1">'.$const1[$cart][$i][2].'</font></td></tr>';
		else
		echo '<tr><td><font size="-1">'.$const1[$cart][$i][1].' : '.$const1[$cart][$i][2].'</font></td></tr>';
		}
	}	
	?>
	
	</table>	</td>
	<td><font size="-1"><?php echo $art[$cart][6];?></font></td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td><?php if ($art[$cart][2]==1) echo $art[$cart][7]; 
													else echo $art[$cart][7].'-'.$art[$cart][8]; ?></td>
	<td align="right"><?php echo number_format($art[$cart][4],0,'','.');?></td><td>&nbsp;</td>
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

<p>
  <?php //echo 'ligne'.$cptligne;
echo '<table><tr><td>&nbsp;</td></tr>';
//if ($cptligne <= 12) $rest=1 + (12 - $cptligne);
/*if($j<$totpages)
$rest=2+(12-$cptligne);
//else $rest=1 + ($cptligne -(($cptligne-($cptligne%10))/10));
else $rest= 2 + (12-($cptligne));
//echo 'rest'.$rest;
$ccl=$cptligne%11;*/
//echo 'cc'.$ccl;
//for ($compt=1; $compt < $rest; $compt++)
//{
//echo '<div>&nbsp;</div>';
//echo '<tr><td>&nbsp;</td></tr>';
//}
//echo 'rest'.$rest;
echo '</table>';
if($j<$totpages) //---remarque la mise en page n'est pas encore au point !!!!
{
?>

<div class="saut_a">&nbsp;</div>
<?php
}
}
?>
  <span>&nbsp; &nbsp; &nbsp; &nbsp;</span><br>
  <span class="noir_16_b">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</span> <span class="noir_16_b_1"><u>Autres conditions commerciales</u> :</span>


<table align="center" width="85%" border="0" cellpadding="0" cellspacing="0"><tr><td width="68%"><table width="100%">
  <tr>
    <td colspan="4"><ul>
      <li class="noir_18_a">D&eacute;lais  de livraison : ......................</li>
      <li class="noir_18_a">Mode de livraison :  &nbsp;  &nbsp; Par nos soins  &nbsp;  &nbsp; Par vos soins &nbsp;  &nbsp; (Choisir l'une des deux)</li>
      <li class="noir_18_a">D&eacute;lai de garantie  : ........................</li>
      <li class="noir_18_a">Offre valable au : ..........................</li>
      <li class="noir_18_a">Le d&eacute;lai de paiement est fixe &agrave; 45 Jours date de r&eacute;ception de la facture par le  bureau d'ordre central de la STT. </li>
    </ul></td>
  </tr>
  <tr>
  <td>&nbsp; &nbsp;</td>
  </tr>
  <tr>
   <td align="right"><strong class="noir_16_b_1">Fait à Tunis le : ........................ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;<br> &nbsp;</strong></td>
  </tr>
  <tr>
     <td align="right"><strong class="noir_16_b_1"> &nbsp;   &nbsp;  &nbsp; &nbsp; &nbsp;  LA DIRECTION DES ACHATS ET MARCHES &nbsp; &nbsp; &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   </strong></td>
  </tr>
</table></td>
</tr></table>

</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
	//window.location='ges_dap.php';
</script>
</html>