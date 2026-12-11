<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
/////////////////////////////
$exedp=$_GET['exedp'];
$coddp=$_GET['code'];
////////////////////////////////

//verifier le droit de la modification du TC :
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =606013";
//echo $req2;
$cur12= odbc_exec($cnx,$req12);
$nbmaj1=odbc_result($cur12,1);

?>
<head>
<title>Consult TC LOCAL</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='valide_tcdam.php';
}
function JSconulbc() { 
window.location='gener_bcdam.php';
}
function JSannuler(code,exe) { 
window.location='annuler_tcdam_etr.php?code='+code+'&exedp='+exe;
}

</script>
</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">

<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation du tableau comparatif pour DAM (TC)</div></td></tr>
</table>
<br>
<table width="100%" align="center"><tr><td>
<fieldset><legend>DP : </legend>
<table width="100%">	
  <tr>

    <td width="20%">&nbsp;</td>
	<td width="20%"><span class="Libelle"> Code DP: <?php echo $coddp;?>/<?php echo $exedp;?></span></td>
    <td width="20%">&nbsp;</td>
	</tr>
	</table></fieldset>
	</td></tr>
	
	<tr><td>
	<fieldset><legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%"><span class="Libelle">N&deg;</span></td>
	<td width="9%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="16%"><span class="Libelle">R&eacute;f</span></td>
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
$reqart='select * from dpdamd where dpexe = '.$exedp.' and dpcod='.$coddp.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$artlib=odbc_result($curart,5);
	$seqart=odbc_result($curart,7);
	$refart=odbc_result($curart,9);
	$qteart=(int) (odbc_result($curart,8));
	$nart=$nart+1; 
	?>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $refart;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
	$reqoffd="select offdamETRE.offexe , offdamETRE.offcod , offdamETRE.frscod , offdamETRE.offdvalid , offdamETRD.offqte , offdamETRD.offpuht , offdamETRD.artmarq , offdamETRD.artdl , offdamETRD.offreten , offdamETRD.fodec  from offdamETRE , offdamETRD where offdamETRE.offexe = offdamETRD.offexe and offdamETRE.offcod = offdamETRD.offcod and offdamETRE.dpcod=".$coddp." and offdamETRE.dpexe = ".$exedp." order by offdamETRE.frscod";
//	$reqoffd="select offdamETRE.offexe , offdamETRE.offcod , offdamETRE.frscod , offdamETRE.offdvalid , offdamETRD.offqte , offdamETRD.offpuht , offdamETRD.artmarq , offdamETRD.artdl , offdamETRD.offreten , offdamETRD.fodec  from offdamETRE , offdamETRD where offdamETRE.offexe = offdamETRD.offexe and offdamETRE.offcod = offdamETRD.offcod and offdamd.artlib like '".$artlib."' and offdamETRE.dpcod=".$coddp." and offdamETRE.dpexe = ".$exedp." order by offdamETRE.frscod";

//	$reqoffd="select offdame.offexe , offdame.offcod , offdame.frscod , offdame.offdvalid , offdamd.offqte , offdamd.offpuht , offdamd.artmarq , offdamd.artdl , offdamd.offreten  from offdame , offdamd where offdame.offexe = offdamd.offexe and offdame.offcod = offdamd.offcod and offdamd.artlib like '".$artlib."' and offdame.dpcod=".$coddp." and offdame.dpexe = ".$exedp." order by offdame.frscod";
	echo $reqoffd;
	$curoffd= odbc_exec($cnx,$reqoffd);
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][1]=odbc_result($curoffd,1);
		$offdetail[$i][2]=odbc_result($curoffd,2);
		$offdetail[$i][3]=odbc_result($curoffd,3);
		$offdetail[$i][4]=odbc_result($curoffd,4);
		$offdetail[$i][5]=(int) (odbc_result($curoffd,5));
		$offdetail[$i][6]=odbc_result($curoffd,6);
		$offdetail[$i][7]=odbc_result($curoffd,7);
		$offdetail[$i][8]=odbc_result($curoffd,8);
		$offdetail[$i][9]=odbc_result($curoffd,9);
		$i +=1;
	}
	// la ligne code fournisseur
	echo '<tr><td width="100" colspan="2"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="14%">&nbsp;'.$offdetail[$ff][3].'</td><td width="4%">';
		if($offdetail[$ff][9]==1)
		{
		echo '*<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" id="checkbox'.$nart.'-'.$ff.'" checked="checked" disabled="disabled"> </td>';
		}
		else
		echo '<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" disabled="disabled" id="checkbox'.$nart.'-'.$ff.'"> </td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">P.U</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2" align="right">&nbsp;'.$offdetail[$kk][6].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Marq</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][7].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Disp</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][5].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">D.L</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][8].'</td>';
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
	<fieldset>
	<legend>Observations : </legend>
	<table width="80%"><tr>
	  <td>&nbsp;</td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td align="center"><table><tr>
	<?php 
	//tester si les bon de commandes sont sold&eacute; ou en cours !!!!!
	$reqetat="select count(*) from bcdame where dpcod=".$coddp." and dpexe=".$exedp." and ETATCOD in (3,4)";
	//echo $reqetat;
	$curetat= odbc_exec($cnx,$reqetat);
	$nbetat=odbc_result($curetat,1);
	
	if(($nbmaj1==1)&($nbetat==0))
	{
	?>
	<td width="6" rowspan="2"><input type="button" name="annuler" value="Annuler T.C" onClick="Javascript:JSannuler(<?php echo $coddp;?>,<?php echo $exedp;?>);"/></td>
	<?php 
	}
	else
	{
	?>
	<td width="6" rowspan="2"><input type="button" name="annuler" value="Annuler T.C" onClick="Javascript:JSannuler(<?php echo $coddp;?>,<?php echo $exedp;?>);" disabled="disabled"/></td>
	<?php 
	}
	?>

	<td width="26" rowspan="2"><input type="button" name="consulbc" value="Consulter les BC" onClick="Javascript:JSconulbc();"/></td>
	  <td width="26" rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	  <td width="41"><a href="edite_tcdam.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a></td></tr>
	  <tr>
	    <td align="center"><a href="edite_tcdam.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	    </tr>
	</table></td></tr>
</table>
</td></tr></table>




</form>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>