<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$chercher=0;
//verifier le droit de la modification du TC :
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =606023";
$cur12= odbc_exec($cnx,$req12);
$nbmaj1=odbc_result($cur12,1);
?>
<head>
<title>Consult TC Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='valide_tc.php';
}
function JSconulbc() { 
window.location='gener_bc_etr.php';
}
function JSModiftc(code,exe) { 
window.location='maj_tc_etr.php?code='+code+'&exedp='+exe;
}
function JSannuler(code,exe) { 
window.location='annuler_tc_etr.php?code='+code+'&exedp='+exe;
}
</script>
</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<?php if(isset($_POST['chercher']))
{
$login=$_SESSION['login'];
$coddp=$_POST['codedp'];
$exedp=$_POST['exedp'];

$chercher=1;

	if (empty($coddp)||empty($exedp))
	{
	?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{	
	$reqexit="select count(*) from dpetre where dpcod =".$coddp." and dpexe=".$exedp;
	$curexit= odbc_exec($cnx,$reqexit);
	$nbexit= odbc_result($curexit,1);
	if($nbexit<1)
	{
	$chercher=0
	?>
		<script language="JavaScript">
			alert("DP inexistante !! ");
		</script>
	<?php }
	else
	{
	//nombre des offres  r&eacute;&ccedil;u pour cette DP
	$reqof="select count(*) from offetre where dpcod =".$coddp." and dpexe=".$exedp;
	$curof= odbc_exec($cnx,$reqof);
	$nbof= odbc_result($curof,1);
//--------
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$som1[$kk]=0;
	}
//--------	

	if($nbof <= 0)
	{
	?>
		<script language="JavaScript">
		alert("Il n'ya pas d'offres pour  cette DP ! ");
		window.location='valide_tc.php';
		</script>
	<?php }
	}
}			
}
?>
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Consultation du tableau comparatif (TC) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DP : </legend>
<table width="100%">	
  <tr>
  <?php if($chercher==0)
	{
	?>
    <td width="22%"><span class="Libelle"> Code DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp" value="" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	
	<td width="26%"><select name="exedp">
	<option value="<?php echo $exeacc-2;?>"><?php echo $exeacc -2;?></option>
	<option value="<?php echo $exeacc-1;?>"><?php echo $exeacc -1;?></option>
	<option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option></select>	</td>
	</tr>
	
	  <tr>
		<td>&nbsp;</td>
		<td align="right"><input type="submit" name="chercher" value="Chercher"/></td>
		<td>&nbsp;</td>
		<td width="10%"><input type="button" name="annuler1" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
		<td width="17%"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		<td>&nbsp;</td>
	  </tr>
	  </table>
	</fieldset>
  	<?php }
	else
	{
	?>
	<td width="22%"><span class="Libelle"> Code DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp" value="<?php echo $coddp;?>" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	<?php
		echo '<td width="26%"><select name="exedp">';
	$ex=$exeacc-1;
		if($exedp==$exeacc)
		{
		
		echo '<option value="'.$ex.'">'.$ex.'</option>';
		echo '<option value="'.$exeacc.'" selected="selected">'.$exeacc.'</option></select>	</td>';
		}
		else
		{
		echo '<option value="'.$ex.'" selected="selected">'.$ex.'</option>';
		echo '<option value="'.$exeacc.'">'.$exeacc.'</option></select>	</td></tr>';
		}
	?>

	</tr>
	</table></fieldset>
	</td></tr>



<tr><td>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
	<tr><td>
<!--debut devise-->
<?php

//-------  liste des fournisseurs ------
	$reqlstoff="select offetre.frscod , FRS.FRSNOM , OFFETRE.offdrec from offetre , frs where offetre.frscod=FRS.FRSCOD and dpcod =".$coddp." and dpexe=".$exedp;
	$reslstoff= odbc_exec($cnx,$reqlstoff);



	$reqlis1="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offetre, devise where offetre.devcod=devise.devcod and dpcod =".$coddp." and dpexe=".$exedp;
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
		<td colspan="3" class="TC_10">&nbsp;Fournisseurs consultes</td>
		<!--<td class="TC_10">&nbsp;Date limite :<br>&nbsp;<?php //echo $dlimit;?></td>-->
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
</td></tr>
<br>



	
	<tr><td>
	<fieldset>
	<legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
<!--<td width="9%" align="center"><span class="Libelle">Code</span></td>-->
<td width="16%"><span class="Libelle">D&eacute;singation</span></td>
<td width="3%"><span class="Libelle">Q.C</span></td>
<td width="65%" align="center"><span class="Libelle">Prix fournisseur </span></td>
</tr>

<?php //teste de validation du T.C
$reqdpv="select tcvalide from dpetre where dpcod =".$coddp." and dpexe=".$exedp;
$curdpv= odbc_exec($cnx,$reqdpv);
//echo $reqdpv;
$valide= odbc_result($curdpv,1);

$offdetail=array();
$reqart='select * from dpetrd where dpexe = '.$exedp.' and dpcod='.$coddp.' order by dpseq';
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
	<tr><td align="center"><?php echo $seqart;?></td>
	<!--<td><?php // echo $codart;?></td>-->
	<td><?php echo $artlib;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
//	$reqoffd='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offreten  from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$coddp.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';

	$reqoffd='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offreten , offetrd.offpays , offetrd.offtva , offetre.mlivcod , offetre.mpaicod , offetre.offdvalid ,offetre.devcod ,offetre.devexe  from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$coddp.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';

	//echo $reqoffd.'req';
	$curoffd= odbc_exec($cnx,$reqoffd);
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][9]=odbc_result($curoffd,9);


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
		//echo $offdetail[$i][9].'offf';
		
		$i +=1;
	}
	// la ligne code fournisseur
	echo '<tr><td width="100" colspan="2"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="15%">&nbsp;'.$offdetail[$ff][3].'</td><td width="4%">';
		if($offdetail[$ff][9]==1)
		{
		echo '* <input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" id="checkbox'.$nart.'-'.$ff.'" checked="checked" disabled="disabled"></td>';
		}
		else
		echo '<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" disabled="disabled" id="checkbox'.$nart.'-'.$ff.'"></td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">P.U EXW </span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][6].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">QTE</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][5].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">PT Devise</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2" align="right">&nbsp;'.number_format($offdetail[$kk][5]*$offdetail[$kk][6],3,'.',' ').'</td>';
	$som1[$kk]=$som1[$kk]+($offdetail[$kk][5]*$offdetail[$kk][6]);
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">PT TND</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	//recuperation du cour de la devise
	$req2dev="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offetre, devise where offetre.devcod=devise.devcod and offcod =".$offdetail[$kk][2]." and offexe=".$offdetail[$kk][1]." and devise.devexe=".$offdetail[$kk][17];
	$res2dev= odbc_exec($cnx,$req2dev);

	$var_cour_fin =odbc_result($res2dev,5);
	echo '<td colspan="2" align="right">&nbsp;'.number_format($offdetail[$kk][5]*$offdetail[$kk][6]*$var_cour_fin,3,'.',' ').'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Pays Origine</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][11].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">&nbsp;</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][12].'</td>';
	echo '<td colspan="2">&nbsp;</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">D&eacute;lai de Livraison</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][8].' Jours </td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Livraison</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$reqmliv="select * from modliv where MLIVCOD =".$offdetail[$kk][13];
	$curmliv= odbc_exec($cnx,$reqmliv);
	$nommliv =odbc_result($curmliv,2);
	echo '<td colspan="2" class="TC_10">&nbsp;'.$nommliv.'</td>';
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][13].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Paiement</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$reqmpai="select * from modpai where MPAICOD =".$offdetail[$kk][14];
	$curmpai= odbc_exec($cnx,$reqmpai);
	$nommpai =odbc_result($curmpai,2);	
	echo '<td colspan="2" class="TC_10">&nbsp;'.$nommpai.'</td>';
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][14].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">D validit&eacute;</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.substr($offdetail[$kk][15],6,2).'/'.substr($offdetail[$kk][15],4,2).'/'.substr($offdetail[$kk][15],0,4).'</td>';
	}

	echo'</tr>';
	
	echo '</table>';
?>	</td>
	</tr>
<?php }
?>
	</table>
	</fieldset></td></tr>
	<tr><td>
<?php
$reqobs="select NOTETC from dpetre where dpcod =".$coddp." and dpexe=".$exedp;
$resobs= odbc_exec($cnx,$reqobs);
//echo $reqdpv;
$observation= odbc_result($resobs,1);
?>
	<fieldset>
	<legend>Observations : </legend>
	<table width="80%"><tr><td><?php echo $observation ;?><!--<input type="text" name="obs" value="" size="70"/>--></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td align="center">
<table>
<tr align="center">

	<?php 
	//tester si les bon de commandes sont sold&eacute; ou en cours !!!!!
	$reqetat="select count(*) from bcetre where dpcod=".$coddp." and dpexe=".$exedp." and ETATCOD in (3,4)";
	//echo $reqetat;
	$curetat= odbc_exec($cnx,$reqetat);
	$nbetat=odbc_result($curetat,1);

	//echo "--".$nbmaj1."etat".$nbetat;
	
	if(($nbmaj1==1)&&($nbetat==0))
	{
	?>
	<td><input type="button" name="annuler" value="Annuler T.C" onClick="Javascript:JSannuler(<?php echo $coddp;?>,<?php echo $exedp;?>);"/></td>
	<?php 
	}
	else
	{
	?>
	<td><input type="button" name="annuler" value="Annuler T.C" disabled="disabled"/></td>
	<?php 
	}
	?>

	<?php if($valide<2)	{ ?>
	<td width="100"><input type="button" name="majtc" value="Modifier T.C" disabled="disabled" onClick="Javascript:JSModiftc(<?php echo $coddp;?>,<?php echo $exedp;?>);" /></td>
		<?php } ?>
	<td width="100"><input type="button" name="consulbc" value="Consulter les BC" onClick="Javascript:JSconulbc();"/></td>
	<td width="100"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	<td width="100"> <a href="edite_tc_etr.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a>&nbsp;&nbsp;&nbsp;<a href="edite_tc_etr.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15" border="0"/></a></td>
</tr>
</table></td></tr>
<?php } ?>
</table>
</td></tr></table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>