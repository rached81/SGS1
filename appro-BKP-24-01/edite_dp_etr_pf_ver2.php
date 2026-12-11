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
$totpages = ($nb-($nb%9))/9 +1;
//$cptligne=0;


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
<br><br><br><br>
<!--debut ent&ecirc;te-->
<table align="center" width="100%">
	<tr>
		<td width="40%"><table width="100%">
				<tr><td width="30">&nbsp;</td>
				  <td><strong>S.T.T</strong></td>
				</tr>
				<tr>
				  <td width="30">&nbsp;</td>
				  <td><span class="noir_14">DAP - DAM</span></td>
		  </tr>
				<tr><td width="30">&nbsp;</td><td><span class="noir_14">Division Des Achats</span></td></tr>
				<tr><td width="30">&nbsp;</td><td><span class="noir_14">Service Des Achats Import&eacute;s</span></td></tr>
				<tr><td width="30">&nbsp;</td><td><span class="noir_14">FAX : 00 216 71 773 916 </span></td></tr>
		</table></td>
		<td>&nbsp;</td>
		<td width="40%"><table width="100%">
				<tr><td width="23%"><span class="noir_14"> Fournisseur : </span></td>
				<td width="77%"><?php echo $nomfrs;?></td>
				</tr>
				<tr><td>&nbsp;</td><td></td></tr>
				<tr><td>Fax :</td><td><?php echo $faxfrs;?></td></tr>
		</table></td>
	</tr>
</table>
<!--fin ent&ecirc;te-->

<br><br>
<table align="center" width="100%" >
<tr>
<td align="center"><samp class="Bleu_22_b">Lettre de consultation  N&deg; </samp><samp class="Bleu_22_b"><?php echo $code.'/'.$exedp;?></samp></td>
</tr>
</table>
<br>
<br>
<table width="100%" align="center">
   <tr>
    <td>
	<p><strong>&nbsp; &nbsp; Objet : Demande de Facture Proforma </strong></p>
	<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Monsieur,</strong></p>
	
	<p>&nbsp;&nbsp; &nbsp; &nbsp; Nous vous demandons de  faire parvenir &agrave; la S.T.T votre meilleure offre de prix,de delais de livraison, de garantie et de validit&eacute; de votre offre ect. pour la fourniture des articles ci-apr&egrave;s indiqu&eacute;s. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>&nbsp;</strong></p>
	
	
	</td>
  </tr>
</table>
<!--debut ent&ecirc;te-->
<!--fin ent&ecirc;te--><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td width="4%"><span class="Libelle"> N&deg;</span></td>
		<td width="20%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="40%" align="center"><span class="Libelle">D&eacute;signation</span></td>
		<td width="10%" align="center"><span class="Libelle">Pays d'origine </span></td>
		<td width="10%" align="center"><span class="Libelle">Provenance</span></td>
		<td width="7%" align="center"><span class="Libelle">U.D</span></td>
		<td width="8%" align="center"><span class="Libelle">Qt&eacute;</span></td>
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
	<td>&nbsp;</td>
	<td>&nbsp;</td>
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
<div class="saut_a">&nbsp;</div>
<table width="100%"><tr>
  <td width="100%">
  <p>&nbsp;</p>
  <p>&nbsp;</p>
    <p>&nbsp; &nbsp; &nbsp; &nbsp; Votre offre devra etre &eacute;tablie sous forme de Facture Proforma libell&eacute; au nom de la S.T.T et doit mentionner le prix d&eacute;part usine, emball&eacute; FOB indicatif de pays d'orgine et la provenance.</p>
    <p>&nbsp; &nbsp; &nbsp; &nbsp; Votre offre doit &ecirc;tre consign&eacute;e dans une enveloppe anonyme qui ne porte que la mention : &quot;<strong>Ne pas ouvrir Lettre de Consultation N&deg; : <?php echo $code.'/'.$exedp;?> </strong>&quot;.</p>
    <p>&nbsp; &nbsp; &nbsp; &nbsp; L'offre doit parvenir par voie postale ou par poste rappide au bureau d'ordre central de la S.T.T 6-8 AV. Farhat Hached 1001 Tunis Tunisie au plus tard le  <b><?php echo $dlimit;?></b>. Le cachet du bureau d'ordre central faisant foi.</p>
    <p>&nbsp; &nbsp; &nbsp; &nbsp; Sera rejet&eacute;e toute offre parvenue apr&egrave;s la date limitte de r&eacute;c&eacute;ption  des offres. </p>
    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dans cette attente, veuillez agr&eacute;er, Messieurs, nos salutations distingu&eacute;es.</p>
    <br>
	<div align="right"><strong>Fait à Tunis le : <?php echo $dateacc;?> &nbsp; &nbsp; &nbsp; &nbsp; </strong></div>
    <div align="right"><strong>LE DIRECTEUR DES ACHATS ET MARCHES&nbsp; &nbsp; &nbsp; &nbsp; </strong></div>    </td>
</tr>
</table>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>