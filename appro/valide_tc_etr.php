<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$code=$_GET['code'];
$exedp=$_GET['exedp'];

//validation du tableau comparatif de la DP
if(isset($_POST['valider']))
{
	$login=$_SESSION['login'];
	//$coddp=$_POST['codedp'];
	//$exedp=$_POST['exedp'];
	$nba=$_POST['nbart'];
	$nbff=$_POST['nbof'];
	$obs=$_POST['obs'];
	// la mise à jour de la DP 
	$updp="Update dpetre set notetc='".$obs."' where dpcod =".$code." and dpexe=".$exedp;
	$curupdp= odbc_exec($cnx,$updp);
		
	//mise à jour offredetail rendre tous les offres à 0
	$requp1="select offcod, offexe from offetre where  dpcod =".$code." and dpexe=".$exedp;
	$curup1= odbc_exec($cnx,$requp1);
	while (odbc_fetch_row($curup1))
	{
		$offcod1= odbc_result($curup1,1);
		$offexe1= odbc_result($curup1,2);
		$reqdetoff="Update offetrd set offreten=0 where offcod =".$offcod1." and offexe=".$offexe1;
		$curdetoff= odbc_exec($cnx,$reqdetoff);
		//echo 'up'.$reqdetoff.'up';
	}
	//echo $nba.'aa'.$nbff;

	// le choix du fournisseur
	// ajouter une boucle pour les fournisseur
	for ($art=1; $art<=$nba; $art++)
	{
		$cpt=0;
		$artcod=$_POST['art'.$art];
		$offmin=$_POST['min'.$art];
		for ($f=1; $f<=$nbff;$f++)
		{

			$check="checkbox-".$f."-".$art;
			$checknum="num-".$f."-".$art;
			$numoff=$_POST[$checknum];
//		$radio="radio".$art;//$check="radio".$art;
//		isset($_POST[$radio]) ? $frchoix = $_POST[$radio] : $frchoix = '0';
			isset($_POST[$check]) ? $frchoix = $_POST[$check] : $frchoix = '0';
			if($frchoix != '0')
			{
				$reqsel="select offcod, offexe from offetre where  dpcod =".$code." and dpexe=".$exedp." and frscod=".$frchoix;
				$cursel= odbc_exec($cnx,$reqsel);
				$offcod1= odbc_result($cursel,1);
				$offexe1= odbc_result($cursel,2);
				//-----------------------------------------------------
				//                       v&eacute;rifier si le prix != 0 !!!!
				//------------------------------------------------------

				$reqex="select * from offetrd where offcod =".$offcod1." and offexe=".$offexe1." and artcod=".$artcod;
				$curex= odbc_exec($cnx,$reqex);
				$offprx= odbc_result($curex,6);// verifier le champs 6
				$offqte= odbc_result($curex,4);// verifier le champs 4
				if (($offprx > 0)&&($offqte > 0))		
				{
					$reqvalide="Update offetrd set offreten=1 where offcod =".$offcod1." and offexe=".$offexe1." and artcod=".$artcod;
//					$reqvalide="Update offetrd set offreten=1 ,OFFNUM=".$numoff." where offcod =".$offcod1." and offexe=".$offexe1." and artcod=".$artcod;
					$curvalide= odbc_exec($cnx,$reqvalide);
				}
			}
		}
	}
	$reqdpvalide="Update dpetre set tcvalide=1 where dpcod =".$code." and dpexe=".$exedp;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
		<script language="JavaScript">
			window.location='valide_bc_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>';
		</script>
	<?php
}
// fin validation TC
?>
<head>
<title>Valide TC Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
	window.location = 'valide_tc.php';
}
function JSRetour() { 
	window.location='valide_tc.php';
}
</script>
</head>

<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<?php
		// ------ nombre des offres  r&eacute;&ccedil;u pour cette DP
		$reqof="select count(*) from offetre where dpcod =".$code." and dpexe=".$exedp;
		$curof= odbc_exec($cnx,$reqof);
		$nbof= odbc_result($curof,1);
		if($nbof <= 0)
		{
			?>
				<script language="JavaScript">
					alert("Il n'ya pas d'offres pour de cette DP ! ");
					window.location='valide_tc.php';
				</script>
			<?php 
		}
		// ------ teste de validation du T.C
		$reqdpv="select tcvalide from dpetre where dpcod =".$code." and dpexe=".$exedp;
		$curdpv= odbc_exec($cnx,$reqdpv);
		$valide= odbc_result($curdpv,1);
		//echo 'valide'.$valide;
		if($valide > 0)
		{
		//tester si les bon de commandes son g&eacute;n&eacute;r&eacute; ou non !!
		///////////////////////////////////////
	//verif bc
	
	  $reqnbce2="select count(*) from bcetre where dpcod=".$code." and dpexe = ".$exedp." and etatcod=2";
		$curnbce2= odbc_exec($cnx,$reqnbce2);
		//echo $reqnbce2;
		$nbce2=odbc_result($curnbce2,1);
		//echo 'nbce2'.$nbce2;
		if($nbce2>0)
		{
		?>
			<script language="javascript">
			alert('Le Tableau Comparatif de cette DP a &eacute;t&eacute; valid&eacute;! les Bons de Commande de cette DP ne sont pas  g&eacute;n&eacute;r&eacute;s !');
			window.location ='gener2_bc_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>';
			</script>
	<?php }
	else
		{
		?>
			<script language="JavaScript">
			alert("Le Tableau Comparatif de cette DP a &eacute;t&eacute; valid&eacute;! ");
			window.location='consul_tc_etr.php';
			</script>
		<?php 
		}
		}
	
?>
<table align="center" width="100%">
	<tr><td><div align="center" class="Bleu_22_b"><p>Validation du tableau comparatif (TC) </p></div></td></tr>
	<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DP : </legend>
	<table width="100%">	
	  <tr>
		<td width="20%"><span class="Libelle"> Code DP: </span></td>
		<td width="20%"><input type="text" name="codedp" value="<?php echo $code;?>" size="10" disabled="disabled"/></td>
		<td width="12%"><span class="Libelle">Exercice DP :</span></td>
		<td width="13%"><select name="exedp">
		  <option value="<?php echo $exedp;?>" selected="selected"><?php echo $exedp;?></option>
		  </select></td>
		<td width="10%"><span class="Libelle">type DP :</span></td>
		<td width="25%"><select name="type">
		 <option value="02">Etranger</option>
		</select></td>
	  </tr>
	</table>
</fieldset></td></tr> 	
<tr><td width="30%">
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
<table width="20%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td class="TC_10">Cour du : <?php echo $cvarlib5; ?></td>
	</tr>
	<tr>
		<td class="TC_10">1 Euro = <?php echo $varlib4; ?></td>
	</tr>
</table>
<!--fin devise-->
</td></tr>
	
	<tr><td>
	<fieldset>
	<legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width=" 3%"><span class="Libelle">N&deg;</span></td>
		<td width=" 9%"><span class="Libelle">Code</span></td>
		<td width="16%"><span class="Libelle">D&eacute;singation</span></td>
		<td width=" 3%"><span class="Libelle">Q.C</span></td>
		<td width="65%"><span class="Libelle">Prix fournisseur</span></td>
	</tr>

<?php 

$offdetail=array();
$reqart='select * from  dpetrd where dpexe = '.$exedp.' and dpcod='.$code.' order by dpseq';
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
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/>
	<input type="hidden" name="nbof" value="<?php echo $nbof;?>"/>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $codart;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php // ------ liste des prix des fournisseur
	// selection du minimum des prix
//--	$reqmin="select offetrd.offpuht from offetre, offetrd where offetre.dpcod=".$code." and offetre.dpexe=".$exedp." and offetrd.artcod=".$codart." and offetre.offcod=offetrd.offcod and offetre.offexe=offetrd.offexe order by offetrd.offpuht";
	$min=0; //----
	$reqmin="select offetrd.offpuht from offetre, offetrd where offetre.dpcod=".$code." and offetre.dpexe=".$exedp." and offetrd.artcod=".$codart." and offetre.offcod=offetrd.offcod and offetre.offexe=offetrd.offexe and offetrd.offpuht>0 order by offetrd.offpuht";
	//echo $reqmin;
	$curmin= odbc_exec($cnx,$reqmin );
	$min=odbc_result($curmin,1);

	echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
	$reqoffd='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offrem , offetrd.offpays , offetrd.offtva , offetre.mlivcod , offetre.mpaicod , offetre.offdvalid ,offetre.devcod ,offetre.devexe from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$code.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';
	//echo $reqoffd;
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
		if($min==NULL) //---
		$offdetail[$i][9]=0; //---
		if ($offdetail[$i][6]==0) $offdetail[$i][9]=0; //----
		//echo '---------'.$offdetail[$i][9];
		$i +=1;
	}
	// ----affichage----- la ligne code fournisseur
		echo '<tr><td width="100" colspan="2"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="17%">&nbsp;'.$offdetail[$ff][3].'</td><td width="2%">';
		echo '<input type="hidden" name="offexe'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][1].'"/>';
		echo '<input type="hidden" name="offcod'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][2].'"/>';
		$checkbox="checkbox-".$ff."-".$nart;
		$checknum="num-".$ff."-".$nart;

		if($offdetail[$ff][9]==1)
		{
		//echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'" checked="checked"></td>';
		echo '<input type=text name="'.$checknum.'" value="1" size="1" maxlength="1" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$offdetail[$ff][3].'" id="'.$checkbox.'" checked="checked"> </td>';
		echo '<input type="hidden" name="min'.$nart.'" value="'.$offdetail[$ff][3].'"/>';
		}
		else
		{
		//echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'"></td>';
		echo '<input type=text name="'.$checknum.'" value="0" size="1" maxlength="1" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$offdetail[$ff][3].'" id="'.$checkbox.'" > </td>';
		}
	}

	echo '<tr><td colspan="2"><span class="Libelle">P.U HT</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2" align="right">&nbsp;'.$offdetail[$kk][6].'</td>';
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

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Pays Origine</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][11].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">&nbsp;</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][12].'</td>';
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
	echo '<td colspan="2">&nbsp;'.$nommliv.'</td>';
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][13].'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Paiement</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	$reqmpai="select * from modpai where MPAICOD =".$offdetail[$kk][14];
	$curmpai= odbc_exec($cnx,$reqmpai);
	$nommpai =odbc_result($curmpai,2);	
	echo '<td colspan="2">&nbsp;'.$nommpai.'</td>';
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
$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//echo $codop;
echo '<input type="hidden" name="codop" value="'.$codop.'"/>';
echo '<input type="hidden" name="nbart" value="'.$nart.'"/>'
?>
	</table>
	</fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend>Observations : </legend>
	<table width="80%"><tr><td><input type="text" name="obs" value="" size="70"/></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td align="center"><table><tr><td rowspan="2" align="center"><input type="submit" name="valider" value="Valider"/></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td rowspan="2">&nbsp;</td><td><a href="edite1_tc_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a></td></tr>
	  <tr>
	    <td align="center"><a href="edite1_tc_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15" border="0"/></a></td>
	    </tr>
	</table></td></tr>
<?php ?>
</table>
</td></tr></table>

</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>