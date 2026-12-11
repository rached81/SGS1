<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

//$code=$_GET['code'];
$coddp=$_GET['code'];
$exedp=$_GET['exedp'];

$coddp_1=$coddp;
$exedp_1=$exedp;

$chercher=0;

//---- validation du tableau comparatif de la DP
if(isset($_POST['valider']))
{
	$login=$_SESSION['login'];
	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];
	$nba=$_POST['nbart'];
echo $nba;
	$nbff=$_POST['nbof'];
echo "<br>".$nbff;
	$obs=$_POST['obs'];

	$coddp_1=$_POST['codedp'];
	$exedp_1=$_POST['exedp_1'];
	
	$coddp_1=$_POST['codedp_1'];
	$coddp=$coddp_1;

	// mise à jour de la DP 
	$updp="Update dpdame set notetc='".$obs."' where dpcod =".$coddp_1." and dpexe=".$exedp_1;
	$curupdp= odbc_exec($cnx,$updp);
		
	// mise à jour offredetail rendre tous les offres à 0
	$requp1="select offcod, offexe from offdamETRE where dpcod =".$coddp_1." and dpexe=".$exedp_1;
	$curup1= odbc_exec($cnx,$requp1);
	while (odbc_fetch_row($curup1))
	{
		$offcod1= odbc_result($curup1,1);
		$offexe1= odbc_result($curup1,2);
		$reqdetoff="Update offdamETRD set offreten=0 , OFFNUM=0 where offcod =".$offcod1." and offexe=".$offexe1;
		$curdetoff= odbc_exec($cnx,$reqdetoff);
		echo "<br>".$reqdetoff;
	}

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
			echo "<br>".$numoff;

			isset($_POST[$check]) ? $frchoix = $_POST[$check] : $frchoix = '0';
			if($frchoix != '0')
			{
echo "ok";
				$reqsel="select offcod, offexe from offdamETRE where dpcod =".$coddp." and dpexe=".$exedp_1." and frscod=".$frchoix;
echo "<br>".$reqsel;
				$cursel= odbc_exec($cnx,$reqsel);
				$offcod1= odbc_result($cursel,1);
				$offexe1= odbc_result($cursel,2);
				//-----------------------------------------------------
				//                       vérifier si le prix != 0 !!!!
				//------------------------------------------------------
				$reqex="select * from offdamETRd where offcod =".$offcod1." and offexe=".$offexe1." and artlib like '".$artcod."'";
echo "<br>".$reqex;
				$curex= odbc_exec($cnx,$reqex);
				$offprx= odbc_result($curex,6);
echo "<br>".$offprx;
				$offqte= odbc_result($curex,4);
echo "<br>".$offqte;
				if (($offprx > 0)&&($offqte > 0))		
				{
					$reqvalide="Update offdamETRD set offreten=1 , OFFNUM=".$numoff." where offcod =".$offcod1." and offexe=".$offexe1." and artlib like '".$artcod."'";
					$curvalide= odbc_exec($cnx,$reqvalide);
					echo "<br>".$reqvalide;
				}
			}
		}
	}
	$reqdpvalide="Update dpdame set tcvalide=1 where dpcod =".$coddp_1." and dpexe=".$exedp_1;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
		<script language="JavaScript">
			window.location='valide_bcdam_etr.php?code=<?php echo $coddp_1;?>&exedp=<?php echo $exedp_1;?>';
		</script>
	<?php
}
// fin validation TC
if(isset($_POST['chercher']))
{
	$login=$_SESSION['login'];
	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];
	$exedp_1=$_POST['exedp'];
	//$type=$_POST['type'];
	
	$chercher=1;
	if (empty($coddp)||empty($exedp))
	{
	$chercher=0;
	?>
		<script language="JavaScript">
		alert("Veuillez vérifier les données ");
		</script>
	<?php
	}
	else
	{	
		$reqexit="select count(*) from dpdame where dpcod =".$coddp." and dpexe=".$exedp;
		$curexit= odbc_exec($cnx,$reqexit);
		$nbexit= odbc_result($curexit,1);
		if($nbexit==0)
		{
		?>
		<script language="JavaScript">
			alert("DP inexistante !! ");
		</script>
	<?php
		}
	}
}
?>

<head>
<title>Valide TC/DAM ETR</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'valide_tcdam_etr.php';
}
function JSRetour() { 
window.location='valide_tcdam_etr.php';
}
</script>
</head>

<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<?php
//nombre des offres  reçu pour cette DP
		if($chercher==1)
		{
		$reqof="select count(*) from offdamETRe where dpcod =".$coddp." and dpexe=".$exedp;
		$curof= odbc_exec($cnx,$reqof);
		$nbof= odbc_result($curof,1);
		if($nbof <= 0)
		{
			?>
				<script language="JavaScript">
				alert("Il n'ya pas d'offres pour de cette DP ! ");
				window.location='valide_tcdam.php';
				</script>
			<?php 
		}
		//teste de validation du T.C
		$reqdpv="select tcvalide from dpdame where dpcod =".$coddp." and dpexe=".$exedp;
		$curdpv= odbc_exec($cnx,$reqdpv);
		$valide= odbc_result($curdpv,1);
		//echo 'valide'.$valide;
		if($valide > 0)
		{
		
		//tester si les bon de commandes son généré ou non !!
		///////////////////////////////////////
	//verif bc
	
	  $reqnbce2="select count(*) from bcdamETRe where dpcod=".$coddp." and dpexe = ".$exedp." and etatcod=2";
		$curnbce2= odbc_exec($cnx,$reqnbce2);
		echo $reqnbce2;
		$nbce2=odbc_result($curnbce2,1);
		//echo 'nbce2'.$nbce2;
		if($nbce2>0)
		{
		?>
			<script language="javascript">
			alert('Le Tableau Comparatif de cette DP a été validé! les Bons de Commande de cette DP ne sont pas générés !');
			window.location ='gener2_bcdam.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>';
			</script>
	<?php }
	else
		?>
			<script language="JavaScript">
			alert("Le Tableau Comparatif de cette DP a été validé! ");
			window.location='consul_tcdam.php';
			</script>
		<?php 
		}
		}
		
?>
<table align="center" width="100%">
	<tr>
		<td><div align="center" class="Bleu_22_b">Validation du tableau comparatif pour DAM (TC) Etranger</div></td>
	</tr>
</table>
<!--<tr><td>-->
<table width="100%" align="center"><tr><tr><td width="100%">
<fieldset>
<legend>DP :</legend>
<table width="100%">	

	<?php //if($chercher==1)
//	{
	?>
<!--</table>
</fieldset></td></tr></tr></table>-->
<?php //}
//	else
//	{
	?>
	<tr>
		<td width="20%">&nbsp;</td>
		<td width="20%"><span class="Libelle"> Num DP: </span><?php echo $coddp;?>/<?php echo $exedp_1;?></td>
		<td width="20%"><input type="hidden" name="codedp_1" value="<?php echo $coddp_1;?>" size="10"/></td>
		<td width="20%"><input type="hidden" name="exedp_1" value="<?php echo $exedp_1;?>"></td>
	</tr>
  </table>

	</fieldset></td></tr></tr></table>
	<table width="100%">
	<tr><td width="100%">
	<fieldset><legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%"><span class="Libelle"> N&deg;</span></td>
	<td width="9%"><span class="Libelle">D&eacute;singation</span></td>
	<td width="16%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="3%"><span class="Libelle">Q.C</span></td>
	<td width="65%"><span class="Libelle">Prix fournisseur </span></td>
</tr>
<?php 

//---------------
		$reqof="select count(*) from offdamETRe where dpcod =".$coddp." and dpexe=".$exedp;
		$curof= odbc_exec($cnx,$reqof);
		$nbof= odbc_result($curof,1);
//---------------
$offdetail=array();
$reqart='select * from  dpdamd where dpexe = '.$exedp.' and dpcod='.$coddp.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
//echo $reqart;//-----------
$nart=0;
while (odbc_fetch_row($curart))
{
	$artlib=odbc_result($curart,5);
	$seqart=odbc_result($curart,7);
	$qteart=(int) (odbc_result($curart,8));
	$refart=odbc_result($curart,9);
	$nart=$nart+1; 
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $artlib;?>"/>
	<input type="hidden" name="nbof" value="<?php echo $nbof;?>"/>
	<tr valign="middle"><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $refart;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php // liste des prix des fournisseur
	// selection du minimum des prix
	$min=0;
//	$reqmin="select offdamETRD.offpuht from offdamETRE , offdamETRD where offdamETRE.dpcod=".$coddp." and offdamETRE.dpexe=".$exedp." and offdamETRD.ARTLIB like '".$artlib."' and offdamETRE.offcod=offdamETRD.offcod and offdamETRE.offexe=offdamETRD.offexe and offdamETRD.offpuht >0 order by offdamETRD.offpuht";
	$reqmin="select offdamETRD.offpuht from offdamETRE , offdamETRD where offdamETRE.dpcod=".$coddp." and offdamETRE.dpexe=".$exedp." and offdamETRE.offcod=offdamETRD.offcod and offdamETRE.offexe=offdamETRD.offexe and offdamETRD.offpuht >0 order by offdamETRD.offpuht";
//	echo $reqmin;//---
	$curmin= odbc_exec($cnx,$reqmin );
	$min=odbc_result($curmin,1);

	echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
//	$reqoffd="select offdamETRE.offexe , offdamETRE.offcod , offdamETRE.frscod , offdamETRE.offdvalid , offdamETRD.offqte , offdamETRD.offpuht , offdamETRD.artmarq , offdamETRD.artdl , offdamETRD.offrem , offdamETRD.fodec  from offdamETRE , offdamETRD where offdamETRE.offexe = offdamETRD.offexe and offdamETRE.offcod = offdamETRD.offcod and offdamETRD.ARTLIB like '".$artlib."' and offdamETRE.dpcod=".$coddp." and offdamETRE.dpexe = ".$exedp." order by offdamETRE.frscod";
	$reqoffd="select offdamETRE.offexe , offdamETRE.offcod , offdamETRE.frscod , offdamETRE.offdvalid , offdamETRD.offqte , offdamETRD.offpuht , offdamETRD.artmarq , offdamETRD.artdl , offdamETRD.offrem , offdamETRD.fodec  from offdamETRE , offdamETRD where offdamETRE.offexe = offdamETRD.offexe and offdamETRE.offcod = offdamETRD.offcod and offdamETRE.dpcod=".$coddp." and offdamETRE.dpexe = ".$exedp." order by offdamETRE.frscod";
//	echo $reqoffd;//---
	$curoffd= odbc_exec($cnx,$reqoffd);
//echo $sssj=odbc_num_rows($curoffd) ;
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][1]=odbc_result($curoffd,1);
		$offdetail[$i][2]=odbc_result($curoffd,2);
		$offdetail[$i][3]=odbc_result($curoffd,3);
		$offdetail[$i][4]=odbc_result($curoffd,4);
		//qte disponible
		$offdetail[$i][5]=(int) (odbc_result($curoffd,5));
		//-------------------
		$offdetail[$i][6]=odbc_result($curoffd,6);
		$offdetail[$i][7]=odbc_result($curoffd,7);
		$offdetail[$i][8]=odbc_result($curoffd,8);
		$offdetail[$i][10]=odbc_result($curoffd,9);
		$offdetail[$i][11]=odbc_result($curoffd,10);
		//echo $offdetail[$i][6].'///'.$min;
		if($min==$offdetail[$i][6]) $offdetail[$i][9]=1;
		else $offdetail[$i][9]=0;
		if($min==NULL)
		$offdetail[$i][9]=0;
		//////////////////////////
		if ($offdetail[$i][6]==0) $offdetail[$i][9]=0;
		//echo '---------'.$offdetail[$i][9];
		$offdetail[$i][12]=$offdetail[$i][6]*(1+($offdetail[$i][11]*0.01)-($offdetail[$i][10]*0.01));
		$i +=1;
	}
	// ----affichage----- contunu du tableaux 
		// la ligne code fournisseur
	//echo 'nb'.$nbof;
	echo '<tr><td width="100" colspan="2"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="17%">'.$offdetail[$ff][3].'</td><td width="2%">';
		echo '<input type="hidden" name="offexe'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][1].'"/>';
		echo '<input type="hidden" name="offcod'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][2].'"/>';
		$checkbox="checkbox-".$ff."-".$nart;
		$checknum="num-".$ff."-".$nart;
		
		if($offdetail[$ff][9]==1)
		{
		//echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'" checked="checked"> </td>';
		echo '<input type=text name="'.$checknum.'" value="1" size="1" maxlength="1" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$offdetail[$ff][3].'" id="'.$checkbox.'" checked="checked"> </td>';
		echo '<input type="hidden" name="min'.$nart.'" value="'.$offdetail[$ff][3].'"/>';
		}
		else
		{
		//echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'"> </td>';
		echo '<input type=text name="'.$checknum.'" value="0" size="1" maxlength="1" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$offdetail[$ff][3].'" id="'.$checkbox.'" > </td>';
		}
	}

	echo '<tr><td colspan="2"><span class="Libelle">P.U </span></td>';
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
	echo '<td colspan="2" align="right">&nbsp;'.number_format($offdetail[$kk][5]*$offdetail[$kk][6],2,'.',' ').'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">PT TND</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	//recuperation du cour de la devise
	$req2dev="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offDAMetre, devise where offDAMetre.devcod=devise.devcod and offcod =".$offdetail[$kk][2]." and offexe=".$offdetail[$kk][1]." and devise.devexe=".$offdetail[$kk][1];
	$res2dev= odbc_exec($cnx,$req2dev);

	$var_cour_fin =odbc_result($res2dev,5);

	echo '<td colspan="2" align="right">&nbsp;'.number_format($offdetail[$kk][5]*$offdetail[$kk][6]*$var_cour_fin,3,'.',' ').'</td>';
	}

	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">&nbsp;</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;</td>';
//	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][12].'</td>';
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
	echo '<td colspan="2">&nbsp;'.substr($offdetail[$kk][4],6,2).'/'.substr($offdetail[$kk][4],4,2).'/'.substr($offdetail[$kk][4],0,4).'</td>';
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
	<tr><td align="center"><table><tr><td rowspan="2" align="center"><input type="submit" name="valider" value="Valider"/></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td rowspan="2">&nbsp;</td><td><a href="edite1_tcdam.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a></td></tr>
	  <tr>
	    <td align="center"><a href="edite1_tcdam.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15" border="0"/></a></td>
	    </tr>
	</table></td></tr>
</table>
</td></tr></table>
<?php 
//}
?>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>