<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedp=$_GET['exedp'];
$code=$_GET['code'];
//nb offre
$reqof="select count(*) from offetre where dpcod =".$code." and dpexe=".$exedp;
$curof= odbc_exec($cnx,$reqof);
$nbof= odbc_result($curof,1);

//validation du tableau comparatif de la DP
if(isset($_POST['valider'] ))
{
	$login=$_SESSION['login'];
	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];
	$nba=$_POST['nbart'];
	$nbff=$_POST['nbof'];
	
	//mise à jour offredetail rendre tous les offres à 0
	$requp1="select offcod, offexe from offetre where  dpcod =".$coddp." and dpexe=".$exedp;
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
	// la suppression des Bons de Commandes dejas cr&eacute;&eacute;
	$resdel="update bcetre set etatcod = 6 where dpcod = ".$coddp." and dpexe = ".$exedp;
	$curdel= odbc_exec($cnx,$resdel);
	//echo $resdel;
	// le choix du fournisseur
	for ($art=1; $art<=$nba; $art++)
	{
		$cpt=0;
		$artcod=$_POST['art'.$art];
		$radio="radio".$art;
		isset($_POST[$radio]) ? $frchoix = $_POST[$radio] : $frchoix = '0';
		$reqsel="select offcod, offexe from offetre where  dpcod =".$coddp." and dpexe=".$exedp." and frscod=".$frchoix;
		$cursel= odbc_exec($cnx,$reqsel);
		$offcod1= odbc_result($cursel,1);
		$offexe1= odbc_result($cursel,2);
		$reqvalide="Update offetrd set offreten=1 where offcod =".$offcod1." and offexe=".$offexe1." and artcod=".$artcod;
		$curvalide= odbc_exec($cnx,$reqvalide);
		//echo $reqvalide.'//////';
	}
	
	?>
		<script language="JavaScript">
		window.location='valide_bc_etr.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>';
		</script>
	<?php }
// fin validation TC
?>
<head>
<title>Maj TC</title>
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
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise à jour du tableau comparatif (TC) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DP : </legend>
<table width="100%">	
  <tr>
    <td width="22%"><span class="Libelle"> Code DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp1" value="<?php echo $code;?>" size="10" disabled="disabled"/>
	<input type="hidden" name="codedp" value="<?php echo $code;?>"/>
	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	<td width="26%"><select name="exedp1" disabled="disabled">
	<option value="<?php echo $exedp;?>" selected="selected"><?php echo $exedp;?></option></select>	
	<input type="hidden" name="exedp" value="<?php echo $exedp;?>"/>
	</td>
	</tr>
	</table></fieldset>
	</td></tr>
	
	<tr><td>
	<fieldset>
	<legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
<td width="9%" align="center"><span class="Libelle">Code</span></td>
<td width="16%"><span class="Libelle">D&eacute;singation</span></td>
<td width="3%"><span class="Libelle">Q.C</span></td>
<td width="65%" align="center"><span class="Libelle">Prix fournisseur </span></td>
</tr>

<?php $offdetail=array();
$reqart='select * from dpetrd where dpexe = '.$exedp.' and dpcod='.$code.' order by dpseq';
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
	<?php // liste des prix des fournisseur
	// selection du minimum des prix
	$reqmin="select offetrd.offpuht from offetre, offetrd where offetre.dpcod=".$code." and offetre.dpexe=".$exedp." and offetrd.artcod=".$codart." and offetre.offcod=offetrd.offcod and offetre.offexe=offetrd.offexe order by offetrd.offpuht";
	//echo $reqmin;
	$curmin= odbc_exec($cnx,$reqmin );
	$min=odbc_result($curmin,1);
	echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
	$reqoffd='select offetre.offexe , offetre.offcod , offetre.frscod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl , offetrd.offreten  from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.artcod='.$codart.' and offetre.dpcod='.$code.' and offetre.dpexe = '.$exedp.' order by offetre.frscod';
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
		$offdetail[$i][6]=(int) (odbc_result($curoffd,6));
		$offdetail[$i][7]=odbc_result($curoffd,7);
		$offdetail[$i][8]=odbc_result($curoffd,8);
		$offdetail[$i][9]=odbc_result($curoffd,9);
		//echo $offdetail[$i][9].'offf';
		
		$i +=1;
	}
	// la ligne code fournisseur
	echo '<tr><td width="8%" colspan="2">&nbsp;</td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="25%"> FRS : '.$offdetail[$ff][3].'</td><td>';
		echo '<input type="hidden" name="offexe'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][1].'"/>';
		echo '<input type="hidden" name="offcod'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][2].'"/>';
		if($offdetail[$ff][9]==1)
		{
		echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'" checked="checked"> </td>';
		}
		else
		echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'"> </td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">P.U</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][6].'</td>';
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
	<tr><td align="center"><table><tr><td rowspan="2" align="center"><input type="submit" name="valider" value="Valider"/></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td rowspan="2">&nbsp;</td><td><a href="edite1_tc_etr.php?code=<?php echo $cod;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a></td></tr>
	  <tr>
	    <td align="center"><a href="edite1_tc_etr.php?code=<?php echo $cod;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	    </tr>
	</table></td></tr>
<?php ?>
</table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>