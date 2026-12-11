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
window.location='valide_tc.php';
}
function JSconulbc() { 
window.location='gener_bc.php';
}
function JSModiftc(code,exe) { 
window.location='maj_tc.php?code='+code+'&exedp='+exe;
}

function JSannuler(code,exe) { 
window.location='annuler_tc.php?code='+code+'&exedp='+exe;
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
	$reqexit="select count(*) from dpe where dpcod =".$coddp." and dpexe=".$exedp;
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
	$reqof="select count(*) from offe where dpcod =".$coddp." and dpexe=".$exedp;
	$curof= odbc_exec($cnx,$reqof);
	$nbof= odbc_result($curof,1);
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
<table align="center" width="100%">
	<tr>
		<td><div align="center" class="Titre_bleu"><p>Consultation du tableau comparatif (TC)</p></div><p>&nbsp;</p></td>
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
	<option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option>
	</select></td>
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
	<fieldset>
	<legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%"><span class="Libelle"> N&deg;</span></td>
	<td width="9%"><span class="Libelle">Code</span></td>
	<td width="16%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="3%"><span class="Libelle">Q.C</span></td>
	<td width="65%"><span class="Libelle">Prix fournisseur </span></td>
</tr>

<?php //teste de validation du T.C
$reqdpv="select tcvalide from dpe where dpcod =".$coddp." and dpexe=".$exedp;
$curdpv= odbc_exec($cnx,$reqdpv);
//echo $reqdpv;
$valide= odbc_result($curdpv,1);

$offdetail=array();
$reqart='select * from dpd where dpexe = '.$exedp.' and dpcod='.$coddp.' order by dpseq';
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
	<td><?php echo $codart;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
	$reqoffd='select offe.offexe , offe.offcod , offe.frscod , offe.offdvalid , offd.offqte , offd.offpuht , offd.artmarq , offd.artdl , offd.offreten  from offe , offd where offe.offexe = offd.offexe and offe.offcod = offd.offcod and offd.artcod='.$codart.' and offe.dpcod='.$coddp.' and offe.dpexe = '.$exedp.' order by offe.frscod';
	//echo $reqoffd.'req';
	$curoffd= odbc_exec($cnx,$reqoffd);
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][1]=odbc_result($curoffd,1);
		$offdetail[$i][2]=odbc_result($curoffd,2);
		$offdetail[$i][3]=odbc_result($curoffd,3);
		$offdetail[$i][4]=odbc_result($curoffd,4);
		$offdetail[$i][5]=(int) (odbc_result($curoffd,5));
//		$offdetail[$i][6]=(int) (odbc_result($curoffd,6));
		$offdetail[$i][6]=odbc_result($curoffd,6);
		$offdetail[$i][7]=odbc_result($curoffd,7);
		$offdetail[$i][8]=odbc_result($curoffd,8);
		$offdetail[$i][9]=odbc_result($curoffd,9);
		//echo $offdetail[$i][9].'offf';
		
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
	<table width="80%"><tr><td><input type="text" name="obs" value="" size="70"/></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td align="center"><table><tr>
	<?php 
	//tester si les bon de commandes sont sold&eacute; ou en cours !!!!!
	$reqetat="select count(*) from bce where dpcod=".$coddp." and dpexe=".$exedp." and ETATCOD in (3,4)";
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
	<td width="6" rowspan="2"><input type="button" name="majtc" value="Modifier T.C" onClick="Javascript:JSModiftc(<?php echo $coddp;?>,<?php echo $exedp;?>);" disabled="disabled"/></td>
	
	<td width="26" rowspan="2"><input type="button" name="consulbc" value="Consulter les BC" onClick="Javascript:JSconulbc();"/></td>
	  <td width="26" rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	  <td width="41"><a href="edite_tc.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a></td></tr>
	  <tr>
	    <td align="center"><a href="edite_tc.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	    </tr>
	</table></td></tr>
<?php }
?>
</table>
</td></tr></table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>