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
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
$tel='';
$fax='';
$res='';

if ($prof==7) 
{
	$tel=' 71 789 486';
	$fax=' 71 773 916'; // 71 788 488
	$res=' BUS';
}
else
  if ($prof==21) 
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
<title>Edition DP Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
 <?php $req="select * from dpetre where dpexe = ".$exedp." and dpcod=".$code;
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
$reqnbr='select count(*) from dpetrd where dpexe = '.$exedp.' and dpcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
//$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=0;
$nb=odbc_result($curnbr,1);
$nbpage= 1;
//$totpages = ($nb-($nb%9))/9 +1;
$totpages = ceil($nb/13);
//$cptligne=0;


$reqdetailfrs='select * from frs where frscod = '.$frs;
$curdetailfrs= odbc_exec($cnx,$reqdetailfrs);
$nomfrs=trim(odbc_result($curdetailfrs,2));
$adrfrs=trim(odbc_result($curdetailfrs,3));
$cpostfrs=odbc_result($curdetailfrs,4);
$telfrs=odbc_result($curdetailfrs,5);
$faxfrs=odbc_result($curdetailfrs,6);
$mlfrs=odbc_result($curdetailfrs,13);
$clefrs=odbc_result($curdetailfrs,14);
$tvafrs=odbc_result($curdetailfrs,15);
$catfrs=odbc_result($curdetailfrs,16);
$etabfrs=odbc_result($curdetailfrs,17);

$pays=odbc_result($curdetailfrs,19);

$mle=$mlfrs.' '.$clefrs.' '.$tvafrs.' '.$catfrs.' '.$etabfrs;

/*if(strlen($nomfrs)>20) 
{
//echo 'nom';
//$cptligne=$cptligne+1;
}*/

$art=array();
//detatil de la demande de prix
$reqart='select * from dpetrd where dpexe = '.$exedp.' and dpcod='.$code.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$ccart=1;
while (odbc_fetch_row($curart))
{
	//$cptligne=$cptligne+1;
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
	/*if(strlen($artlib1)>30) 
	{
	//echo 'nom';
	$cptligne=$cptligne+1;
	}*/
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
		$const[$ct][3] = odbc_result($curconst,1);
		
		$art[$ccart][9]=$const[$ct][1];
		$art[$ccart][10]=$const[$ct][2];
		$art[$ccart][12]=odbc_result($curconst,1);
		//$art[$ccart][12]=odbc_result($curconst,1);
		$ct=$ct+1;
		$ccc=1;
		$art[$ccart][13]=1;
		//$tail = odbc_result($curud,4);
		//if(strlen($const[1][2])>10) $cptligne=$cptligne+1;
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
		//if(strlen($const[$ct][2])>10) $cptligne=$cptligne+1;
		$ct++;
	}
	$nbct=$ct-1;
	$art[$ccart][11]=$nbct;
	$ccart++;
}
// -pages-1
?>
<br>
<!--debut ent&ecirc;te 1-->
<table width="90%">
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_12_b"><strong>Soci&eacute;t&eacute; des Transports de Tunis (S.T.T)</strong></td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left"class="noir_10_b"><strong>D&eacute;partement des Approvisionnements</strong></td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_10_b"><strong>Direction des Achats et March&eacute;s</strong></td>
	</tr>
	<tr>
		<td width="30" height="24">&nbsp;</td>
		<td align="left" class="noir_12_b"><strong>TEL : 71 904 927 </strong></td><!--71 809 379 /  71 789 486-->
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_12_b"><strong>FAX : 71 904 859</strong></td>
	</tr>
</table>
<!--fin ent&ecirc;te 1-->

<!--debut ent&ecirc;te 2-->
<table align="center" width="100%">
	<tr>
		<td width="40%"><table width="100%">
				<tr><td width="30">&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				<tr>
				  <td width="30">&nbsp;</td>
				  <td>&nbsp;</td>
		  </tr>
				<tr><td width="30">&nbsp;</td></tr>
				<tr><td width="30">&nbsp;</td><td>&nbsp;</td></tr>
				<tr><td width="30">&nbsp;</td><td>&nbsp;</td></tr>
		</table></td>
		<td>&nbsp;</td>
		<td width="50%"><table width="100%">
				<tr><td width="23%"><span class="noir_14"><strong> Fournisseur : </strong></span></td>
				<td width="77%"><strong><?php echo $nomfrs;?></strong></td>
				</tr>
				<tr><td><span class="noir_14"><strong> Adresse : </strong></span></td><td><?php echo $adrfrs;?> - <?php echo $pays;?></td></tr>
				<tr><td><strong>Fax :</strong></td><td><strong><?php echo $faxfrs;?></strong></td></tr>
		</table></td>
	</tr>
</table>
<!--fin ent&ecirc;te 2-->

<br>
<table align="center" width="100%" >
<tr>
<td align="center"><samp class="Bleu_22_b">Lettre de consultation R<?php if ($prof==7) echo "B"; else echo "F"; ?>/I N&deg; </samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></td>
</tr>
</table>
<br>
<br>
<table width="100%" align="center">
   <tr>
    <td>
	<span class="noir_16_b"><u>Page : </u><?php echo "1/"?><?php echo $totpages+1 ;?></span><br>
	<p><strong>&nbsp; &nbsp; <u>Objet</u> :<font class="noir_18_a"> Lettre de consultation </font></strong></p>
	<!--<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Monsieur,</strong></p>-->
	
	<p class="noir_18_a">&nbsp;&nbsp; &nbsp; &nbsp; Nous vous demandons de  faire parvenir &agrave; la STT votre meilleure offre de prix,de d&eacute;lais de livraison, de mode de paiement, de garantie et de validit&eacute; de votre offre etc... pour la fourniture des articles ci-apr&egrave;s indiqu&eacute;s : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>&nbsp;</strong></p>
	
	</td>
  </tr>
</table>
<!--debut ent&ecirc;te-->
<!--fin ent&ecirc;te--><br> &nbsp; 
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td width="4%"><span class="Libelle"> N&deg;</span></td>
		<td width="30%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="50%" align="center"><span class="Libelle">D&eacute;signation</span></td>
		<td width="7%" align="center"><span class="Libelle">U.D</span></td>
		<td width="8%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
	</tr>
	

<?php // le detail 
//
//le compteur de debut =($j-1)*9
// le compteur de fin = $j*9

for($cart=1;$cart <=$nb; $cart++)
{
//	echo 'cc'.$cart.'jj'.$j;
	if($ccart>$cart)
	{
		if($art[$cart][3]!= NULL)
		{
		//$cptligne=$cptligne+1;
		?>
	
	<tr>
	<td align="center"><?php echo $art[$cart][3];?></td>
	<td><table>
	<?php //if($art[$cart][11] >1)
	//$cptligne=$cptligne+1;
	//echo 'frs'.$art[$cart][9];
	//echo 'cc'.$art[$cart][13];
	//il faut tester si l'article a une reference constructeur ou non 
	if ($art[$cart][13]==1)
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
	//$cptligne=$cptligne+$nbct-1;
	//echo 'nbfr'.$art[$cart][11];
	for($i=1;$i<=$art[$cart][11];$i++)
	{
		if($const1[$cart][$i][3]==51)
		echo '<tr><td>'.$const1[$cart][$i][2].'</td></tr>';
		else
		echo '<tr><td>'.$const1[$cart][$i][1].' : '.$const1[$cart][$i][2].'</td></tr>';
		//$cptligne=$cptligne+1; //---+

	}
	}
	?>
	</table>	</td>
	<td><?php echo $art[$cart][6];?></td>	
	<td><?php if ($art[$cart][2]==1) echo $art[$cart][7]; 
			  else echo $art[$cart][7].'-'.$art[$cart][8]; ?></td>
	<td align="right"><?php echo number_format($art[$cart][4],0,'','.');?></td>
	</tr>
	<?php }	
	}
}
?>
</table>

<!--  -->
<?php //echo 'ligne'.$cptligne;
echo '<table><tr><td>&nbsp;</td></tr>';
//if ($cptligne <= 12) $rest=4 + (12 - $cptligne);
//if($j<$totpages)
$rest=2;
//else $rest=1 + ($cptligne -(($cptligne-($cptligne%10))/10));
//else $rest= 1 + (12-($cptligne%12)); // 12
//echo 'rest'.$rest;
//$ccl=$cptligne%11;
//echo 'cc'.$ccl;
/*for ($compt=1; $compt < $rest; $compt++)
{
echo '<div>&nbsp;</div>';
//echo '<tr><td>&nbsp;</td></tr>';
}*/
//echo 'rest'.$rest;
echo '</table>';
//echo $cptligne;
//echo "<br>";
//echo $rest; 
?>
 &nbsp; <br> &nbsp;  
<!--<div align="right" class="noir_18_a"><strong>LE DIRECTEUR DES ACHATS ET MARCHES&nbsp; &nbsp; &nbsp; &nbsp; </strong></div>-->
<div class="saut_a">&nbsp;</div>

<table align="center" width="100%" >
<tr>
<td align="center"><samp class="Bleu_22_b">Lettre de consultation R<?php if ($prof==7) echo "B"; else echo "F"; ?>/I N&deg; </samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></td>
</tr>
</table>

<table width="100%"><tr>
  <td width="100%">
<span class="noir_16_b"><u>Page :</u> <?php echo "2/"?><?php echo $totpages+1 ;?></span>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
    <p class="noir_18_a">&nbsp; &nbsp; &nbsp; &nbsp; Votre offre devra &ecirc;tre &eacute;tablie sous forme de Facture Proforma libell&eacute; au nom de la STT et doit mentionner le prix d&eacute;part usine, emball&eacute; FOB indicatif, le pays d'orgine et la provenance.</p>
    <p class="noir_18_a">&nbsp; &nbsp; &nbsp; &nbsp; Elle doit &ecirc;tre consign&eacute;e dans une enveloppe anonyme qui ne porte que la mention : &quot;<strong>Ne pas ouvrir Lettre de Consultation R<?php if ($prof==7) echo "B"; else echo "F"; ?>/I N&deg; : <?php echo $code.'/'.$exedp;?> </strong>&quot;.</p>
    <p class="noir_18_a">&nbsp; &nbsp; &nbsp; &nbsp; L'offre <strong>doit</strong> parvenir par <strong>voie postale</strong> ou par <strong> rapid </strong><strong>poste</strong> au bureau d'ordre central de la STT &agrave; l'avenue du japon Montplaisir Tunis Tunisie au plus tard le  <b><?php echo $dlimit;?></b>. <br>
      ( Le cachet du bureau d'ordre central faisant foi ).</p>
    <p class="noir_18_a">&nbsp; &nbsp; &nbsp; &nbsp;  Toute <strong>offre</strong> parvenue <strong>apr&egrave;s la date limite</strong> de r&eacute;c&eacute;ption  des offres sera <strong>rejet&eacute;e</strong>. </p>
    <!--<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dans cette attente, veuillez agr&eacute;er, Messieurs, nos salutations distingu&eacute;es.</p>-->
    <br>
    <br>
	<p class="noir_18_a"><strong>&nbsp; &nbsp; &nbsp; &nbsp; SALUTATIONS /S.T.T</strong></p>
    <br>
    <br>
    <br>
		<p class="noir_18_a"><strong>N.B :</strong></p>
	<p class="noir_18_a">1. Les articles doivent &ecirc;tre neufs, d'origine et non &eacute;change standard.<br>2. L'offre la moins disante par article sera retenue.<br>3. le mode de paiement anticip&eacute; n'est pas accept&eacute;.</p>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
	<div align="right" class="noir_18_a"><strong>Fait à Tunis le : .................. <?php // echo $dateacc;?>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </strong><br></div>
    <div align="right" class="noir_18_a"><strong>LE DIRECTEUR DES ACHATS ET MARCHES&nbsp; &nbsp; &nbsp; &nbsp; </strong></div></td>
</tr>
</table>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>