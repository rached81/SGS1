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
$reqart='select * from dpd where dpexe = '.$exedp.' and dpcod='.$code.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$ccart=1;
while (odbc_fetch_row($curart))
{
	$cptligne=$cptligne+1;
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
	$cptligne=$cptligne+1;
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
		//$tail = odbc_result($curud,4);
		if(strlen($art[$ccart][10])>10) $cptligne=$cptligne+1;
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
		if(strlen($const1[$ccart][$ct][2])>10) $cptligne=$cptligne+1;
		$ct++;
	}
	$nbct=$ct-1;
	$art[$ccart][11]=$nbct;
	$ccart++;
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
   <td align="left" width="39%"><span class="noir_14"> DAP - DAM </span></td>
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
    <td align="left"><span class="noir_14">Service Des Achats locaux ( R. <?php echo $res;?> )</span></td>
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
  <td colspan="4" align="center"><samp class="Bleu_22_b">Lettre de consultation N&deg;</samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></td>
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
    <td>Nous vous demandons de nous faire parvenir votre meilleure offre de prix et de d&eacute;lais pour les articles suivant en indiquant le N&deg; de la Lettre de consultation et en respectant la date limite de r&eacute;ponse indiqu&eacute;e ci-dessous.</td>
  </tr>
</table>
<br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr>
	<td width="2%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
	<td width="20%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="30%" rowspan="2" align="center"><span class="Libelle">D&eacute;signation</span></td>
	<td width="5%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
	<td width="4%" rowspan="2" align="center"><span class="Libelle">Qt&eacute;</span></td>
	<td colspan="2" align="center"><span class="Libelle">Prix Unitaires</span></td>
	<td width="4%" rowspan="2" align="center"><span class="Libelle">Taux Remise</span></td>
	<td width="7%" rowspan="2" align="center"><span class="Libelle">Marque</span></td>
	<td width="7%" rowspan="2" align="center"><span class="Libelle">D&eacute;lais de Livraison</span></td>
</tr>
<tr>
  <td width="8%" align="center"><span class="Libelle">H.TVA</span></td>
  <td width="6%" align="center"><span class="Libelle">Taux TVA</span></td>
  </tr>
<?php // le detail 
//le compteur de debut =($j-1)*9
// le compteur de fin = $j*9
for($cart=((($j-1)*9)+1);$cart <=($j*9); $cart++)
{
	//echo 'cc'.$cart.'jj'.$j;
	if($ccart>$cart)
	{
		if($art[$cart][3]!= NULL)
		{
		?>
	
	<tr><td align="center"><?php echo $art[$cart][3];?></td>
	<td><table>
	<?php if($art[$cart][11] >1)
	$cptligne=$cptligne+1;
	//echo 'frs'.$art[$cart][9];
	if ($ccc==1)
	{
		if($art[$cart][12]==51)
		echo '<tr><td>'.$art[$cart][10].'</td></tr>';
		else
		echo '<tr><td>'.$art[$cart][9].' : '.$art[$cart][10].'</td></tr>';
	
		//$cptligne=$cptligne+$nbct-1;
		//echo 'nbfr'.$art[$cart][11];
		for($i=2;$i<=$art[$cart][11];$i++)
		{
		if($const1[$cart][$i][3]==51)
		echo '<tr><td>'.$const1[$cart][$i][2].'</td></tr>';
		else
		echo '<tr><td>'.$const1[$cart][$i][1].' : '.$const1[$cart][$i][2].'</td></tr>';
		}
	}
	else
	{
		for($i=1;$i<=$art[$cart][11];$i++)
		{
		if($const1[$cart][$i][3]==51)
		echo '<tr><td>'.$const1[$cart][$i][2].'</td></tr>';
		else
		echo '<tr><td>'.$const1[$cart][$i][1].' : '.$const1[$cart][$i][2].'</td></tr>';
		}
	}	
	?>
	</table>
	</td>
	<td><?php echo $art[$cart][6];?></td><td><?php if ($art[$cart][2]==1) echo $art[$cart][7]; 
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
<table width="100%">
<tr>
	<td><u>IMPORTANT</u><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>L'enveloppe ext&eacute;rieure doit &ecirc;tre anonyme portant obligatoirement la mention: (Ne pas ouvrir Dossier N&deg; <?php echo $code.'/'.$exedp;?>).</b> <br>Votre offre doit nous parvenir obligatoirement par voie postale sous pli ferm&eacute; à l'adresse de la STT, 6-8 Avenue Farhet Hached 1001 Tunis - TUNISE et ce au plus tard le : <strong><?php echo $dlimit;?></strong>; le cachet de la STT (Bureau d'ordre central) faisant foi.</td>
</tr>
<tr>
  <td>Toute offre parvenue au-del&agrave; de cette date  sera rejet&eacute;e. </td>
</tr>
<tr>
    <td><strong>N.B.</strong> : Indiquez S.V.P	 : <u>La Marque</u> , <u>Le Pays d'origine</u> et <u>La Disponibilit&eacute;</u>.</td>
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