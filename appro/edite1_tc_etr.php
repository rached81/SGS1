<?php //@session_start();
require("../verif1.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$code=$_GET['code'];
$exedp=$_GET['exedp'];
?>
<head>
<title>Edition TC Etranger (proposition)</title>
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
	$codedp =odbc_result($curdp,1);
	$exedp =odbc_result($curdp,2);
	$dpdate =odbc_result($curdp,3);
	$drep =odbc_result($curdp,12);
	$a=substr($dpdate,0,4);
	$m=substr($dpdate,4,2);
	$j=substr($dpdate,6,2);
	$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
}
?>

<!--debut ent&ecirc;te-->
<table align="center" width="100%">
	<tr>
		<td width="30%"><table width="100%">
				<tr><td width="30">&nbsp;</td><td><span class="noir_14">DAP - DAM</span></td></tr>
				<tr><td width="30">&nbsp;</td><td><span class="noir_14">Division Des Achats</span></td></tr>
				<tr><td width="30">&nbsp;</td><td><span class="noir_14">Service Des Achats Import&eacute;s</span></td></tr>
		</table></td>
		<td align="center">&nbsp;<samp class="Bleu_22_b">Tableau comparatif des prix (T.C)</samp></td>
		<td width="30%"><table width="100%">
				<tr><td><span class="noir_14"> DP Num : </span></td><td><?php echo $code;?>/<?php echo $exedp;?></td></tr>
				<tr><td>&nbsp;<!--<span class="noir_14"> Exercice DP : </span>--></td><td>&nbsp;</td></tr>
				<tr><td>&nbsp;<!--<span class="noir_14"> Date limite : </span>--></td><td>&nbsp;</td></tr>
		</table></td>
	</tr>
</table>
<!--fin ent&ecirc;te-->

<br>

<?php 
//-------  liste des fournisseurs ------
//	$reqlstoff='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offrem , offetrd.offpays , offetrd.offtva , offetre.mlivcod , offetre.mpaicod , offetre.offdvalid  from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$code.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';
	$reqlstoff="select offetre.frscod , FRS.FRSNOM , OFFETRE.offdrec from offetre , frs where offetre.frscod=FRS.FRSCOD and dpcod =".$codedp." and dpexe=".$exedp;
	$reslstoff= odbc_exec($cnx,$reqlstoff);
?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
	<tr><td>
<!--debut devise-->
<?php
	$reqlis1="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offetre, devise where offetre.devcod=devise.devcod and offetre.devexe=devise.devexe and dpcod =".$code." and dpexe=".$exedp;
	$reslis1= odbc_exec($cnx,$reqlis1);

	$varlib4 =odbc_result($reslis1,5);
	$varlib5 =odbc_result($reslis1,6);
	$aadat=substr($varlib5,0,4);
	$mmdat=substr($varlib5,4,2);
	$jjdat=substr($varlib5,6,2);

	$cvarlib5 = $jjdat."/".$mmdat."/".$aadat;

?>
<table width="60%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td class="TC_10">Cour du : <?php echo $cvarlib5; ?></td>
	</tr>
	<tr>
		<td class="TC_10">1 Euro = <?php echo $varlib4; ?></td>
	</tr>
</table>
<!--fin devise-->
</td>
<td>
<!--debut liste fournisseur-->
<table width="50%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td colspan="2" class="TC_10">&nbsp;Fournisseurs consultes</td>
		<td class="TC_10">&nbsp;Date limite :<br>&nbsp;<?php echo $dlimit;?></td>
	</tr>
	<tr>
		<td width="100" class="TC_10">&nbsp;Code</td>
		<td class="TC_10">&nbsp;Nom</td>
		<td width="100" class="TC_10">&nbsp;Date r&eacute;ception</td>
	</tr>
<?php
	while ( odbc_fetch_row($reslstoff))
	{
$daterec=odbc_result($reslstoff,3);
$aadaterec=substr($daterec,0,4);
$mmdaterec=substr($daterec,4,2);
$jjdaterec=substr($daterec,6,2);
$daterec_aff=$jjdaterec."/".$mmdaterec."/".$aadaterec;
?>
	<tr>
		<td width="90" class="TC_10">&nbsp;<?php echo odbc_result($reslstoff,1);?></td>
		<td class="TC_10">&nbsp;<?php echo odbc_result($reslstoff,2);?></td>
		<td class="TC_10">&nbsp;<?php echo $daterec_aff;?></td>
	</tr>
<?php } ?>	
</table>
<!--fin liste fournisseur-->
</td></tr>
</table>
<br>

<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="3%"><span class="Libelle"> N&deg;</span></td>
		<!--<td width="9%"><span class="Libelle"> Code</span></td>-->
		<td width="16%"><span class="Libelle"> D&eacute;singation</span></td>
		<td width="3%"><span class="Libelle"> Q.C</span></td>
		<td width="65%"><span class="Libelle"> Prix fournisseur </span></td>
	</tr>

<?php //nombre des offres  r&eacute;&ccedil;u pour cette DP
$reqof="select count(*) from offetre where dpcod =".$codedp." and dpexe=".$exedp;
$curof= odbc_exec($cnx,$reqof);
$nbof= odbc_result($curof,1);
///
//--------
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$som1[$kk]=0;
	}
//--------	
$offdetail=array();
$reqart='select * from dpetrd where dpexe = '.$exedp.' and dpcod='.$codedp.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,5);
	$seqart=odbc_result($curart,7);
	$qteart=(int) (odbc_result($curart,8));
	$nart=$nart+1; 
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = odbc_result($curlib,24);
	}
	?>
	<tr>
		<td align="center"><?php echo $seqart;?></td>
		<!--<td><?php // echo $codart;?></td>-->
		<td class="TC_10"><?php echo $artlib;?></td>
		<td align="center"><?php echo $qteart;?></td>
		<td>
	<?php // selection du minimum des prix
	$reqmin="select offetrd.offpuht from offetre, offetrd where offetre.dpcod=".$codedp." and offetre.dpexe=".$exedp." and offetrd.artcod=".$codart." and offetre.offcod=offetrd.offcod and offetre.offexe=offetrd.offexe order by offetrd.offpuht";
	//echo $reqmin;
	$curmin= odbc_exec($cnx,$reqmin );
//	$min=(int) (odbc_result($curmin,1));
	$min=odbc_result($curmin,1);
	
	echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
//	$reqoffd='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offreten  from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$codedp.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';

	$reqoffd='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offrem , offetrd.offpays , offetrd.offtva , offetre.mlivcod , offetre.mpaicod , offetre.offdvalid ,offetre.devcod ,offetre.devexe from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$code.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';

	//echo $reqoffd.'req';
	$curoffd= odbc_exec($cnx,$reqoffd);
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][1]=odbc_result($curoffd,1); // offexe exercice
		$offdetail[$i][2]=odbc_result($curoffd,2); // offcod code
		$offdetail[$i][3]=odbc_result($curoffd,3); // frscod code fournisseur
		$offdetail[$i][4]=odbc_result($curoffd,4); // offdvalid date validite
		$offdetail[$i][5]=(int) (odbc_result($curoffd,5)); // * offqte quantite
		$offdetail[$i][6]=odbc_result($curoffd,6); // * offpuht prix h tva
		$offdetail[$i][7]=odbc_result($curoffd,7); // * artmarq // non obligatoire
		$offdetail[$i][8]=odbc_result($curoffd,8); // * artdl delais livraison 
		$offdetail[$i][10]=odbc_result($curoffd,9); // * offrem 

		$offdetail[$i][11]=odbc_result($curoffd,10); // * offpays pays origine
		$offdetail[$i][12]=odbc_result($curoffd,11); // * offtva taux taxe

		$offdetail[$i][13]=odbc_result($curoffd,12); // * mlivcod mode livraison
		$offdetail[$i][14]=odbc_result($curoffd,13); // * mpaicod mode paiement
		$offdetail[$i][15]=odbc_result($curoffd,14); // * offdvalid

		$offdetail[$i][16]=odbc_result($curoffd,15); // * offe devcod
		$offdetail[$i][17]=odbc_result($curoffd,16); // * offe devexe

		//echo $offdetail[$i][6].'///'.$min;
		if($min==$offdetail[$i][6]) $offdetail[$i][9]=1;
		else $offdetail[$i][9]=0;
		//echo '---------'.$offdetail[$i][9];
		
		$i +=1;
	}
	// la ligne code fournisseur
	echo '<tr><td width="8%"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="17%">&nbsp;'.$offdetail[$ff][3].'</td><td width="2%">';
		if($offdetail[$ff][9]==1)
		{
		echo '<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" id="checkbox'.$nart.'-'.$ff.'" checked="checked"></td>';
		}
		else
		echo '<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" disabled="disabled" id="checkbox'.$nart.'-'.$ff.'"></td>';
	}

	echo '<tr><td><span class="Libelle">P.U EXW </span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2" align="right">&nbsp;'.$offdetail[$kk][6].'</td>';
	}
	echo'</tr><tr><td><span class="Libelle">QTE</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][5].'</td>';
	}

	echo'</tr><tr><td><span class="Libelle">PT Devise</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2" align="right">&nbsp;'.number_format($offdetail[$kk][5]*$offdetail[$kk][6],3,'.',' ').'</td>';
	$som1[$kk]=$som1[$kk]+($offdetail[$kk][5]*$offdetail[$kk][6]);
	}

	echo'</tr><tr><td><span class="Libelle">PT TND</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	//recuperation du cour de la devise
	$req2dev="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offetre, devise where offetre.devcod=devise.devcod and offcod =".$offdetail[$kk][2]." and offexe=".$offdetail[$kk][1]." and devise.devexe=".$offdetail[$kk][17];
	$res2dev= odbc_exec($cnx,$req2dev);

	$var_cour_fin =odbc_result($res2dev,5);

	echo '<td colspan="2" align="right">&nbsp;'.number_format($offdetail[$kk][5]*$offdetail[$kk][6]*$var_cour_fin,3,'.',' ').'</td>';
	}

//	echo '</tr><tr><td colspan="2"><span class="Libelle">Remise</span></td>';
//	for($kk=1; $kk<=$nbof; $kk++)
//	{
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][10].' %</td>';
//	}

//	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Marq</span></td>';
//	for($kk=1; $kk<=$nbof; $kk++)
//	{
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][7].'</td>';
//	}

	echo'</tr><tr><td><span class="Libelle">Pays Origine</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][11].'</td>';
	}

	echo'</tr><tr><td><span class="Libelle">&nbsp;</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][12].'</td>';
	echo '<td colspan="2">&nbsp;</td>';
	}

	echo'</tr><tr><td><span class="Libelle">D&eacute;lai de Livraison</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][8].' Jours </td>';
	}

	echo'</tr><tr><td><span class="Libelle">Livraison</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$reqmliv="select * from modliv where MLIVCOD =".$offdetail[$kk][13];
	$curmliv= odbc_exec($cnx,$reqmliv);
	$nommliv =odbc_result($curmliv,2);
	echo '<td colspan="2" class="TC_10">&nbsp;'.$nommliv.'</td>';
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][13].'</td>';
	}

	echo'</tr><tr><td><span class="Libelle">Paiement</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$reqmpai="select * from modpai where MPAICOD =".$offdetail[$kk][14];
	$curmpai= odbc_exec($cnx,$reqmpai);
	$nommpai =odbc_result($curmpai,2);	
	echo '<td colspan="2" class="TC_10">&nbsp;'.$nommpai.'</td>';
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][14].'</td>';
	}

	echo'</tr><tr><td><span class="Libelle">D validit&eacute;</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.substr($offdetail[$kk][15],6,2).'/'.substr($offdetail[$kk][15],4,2).'/'.substr($offdetail[$kk][15],0,4).'</td>';
	}

	echo'</tr>';
	echo '</table>';
?>	</td>
	</tr>
<?php } ?>

<tr><td colspan="4">&nbsp;</td></tr>
<tr>
	<td>&nbsp;</td>
	<td>&nbsp;Mt Total en Devise</td>
	<td>&nbsp;</td>
	<td><table align="center" width="100%" border="1" cellpadding="0" cellspacing="0">
	<?php 
	echo '<tr><td width="8%">&nbsp;</td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td align="right" width="19%">&nbsp;'.number_format($som1[$kk],3,'.',' ').'</td>';
	}
	echo'</tr>';
	?>
</table></td>
</tr>

<tr>
	<td>&nbsp;</td>
	<td>&nbsp;Mt Total en Dinar</td>
	<td>&nbsp;</td>
	<td><table align="center" width="100%" border="1" cellpadding="0" cellspacing="0">
	<?php 
	echo '<tr><td width="8%">&nbsp;</td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td align="right" width="19%">&nbsp;'.number_format($som1[$kk]*$varlib4,3,'.',' ').'</td>';
	}
	echo'</tr>';
	?>
</table></td>
</tr>
</table>

<table width="100%">
<tr><td>&nbsp;</td></tr>
<tr><td width="100%">
<!--<fieldset>
<legend>Signature : </legend>-->
<br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="20%"><table width="100%">
  <tr>
    <td><strong>Observations :</strong></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></td>
</tr>
</table>
<!--</fieldset>-->
</td></tr>
</table>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>