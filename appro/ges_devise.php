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

//validation de la gestion des devises
if(isset($_POST['valider']))
{
	$login=$_SESSION['login'];
	//$coddp=$_POST['codedp'];
	//$exedp=$_POST['exedp'];
//	$nba=$_POST['nbart'];
//	$nbff=$_POST['nbof'];
//	$obs=$_POST['obs'];
	$devcour=$_POST['devcour'];
	$devdat=$_POST['devdat'];

if (empty($devcour)||empty($devdat))
{
?>
	<script language="JavaScript">
		alert("Veuillez vérifier les données ");
	</script>
<?php
}
else
{
	$aadevdat=substr($devdat,6,4);
	$mmdevdat=substr($devdat,3,2);
	$jjdevdat=substr($devdat,0,2);
	$ccdevdat=$aadevdat.$mmdevdat.$jjdevdat;

//liste code devise
	$reqdd1="select devcod,offexe from offetre where dpcod =".$code." and dpexe=".$exedp;
	$resdd1= odbc_exec($cnx,$reqdd1);

while (odbc_fetch_row($resdd1))     
	{

	$rdevcod =odbc_result($resdd1,1);
	$rdevexe =odbc_result($resdd1,2);

	//------Mise Ã  jous des cours de la devise
//	$updp="Update devise, offetre set devcour=".$devcour." where offetre.devcod=devise.devcod and dpcod =".$code." and dpexe=".$exedp;
	// version 1 sans TND
//	$updp="Update devise set devcour=".$devcour.", devdat='".$ccdevdat."' where devcod=".$rdevcod." and devexe=".$rdevexe ;

	$updp="Update devise set devcour=".$devcour.", devdat='".$ccdevdat."' where devlib= 'EUR' and devcod=".$rdevcod." and devexe=".$rdevexe ;
//	echo $updp."<br>";
	$curupdp= odbc_exec($cnx,$updp);
	}
	// la mise Ã  jour de la DP 
//	$updp="Update dpetre set notetc='".$obs."' where dpcod =".$code." and dpexe=".$exedp;
//	$curupdp= odbc_exec($cnx,$updp);
		
	//mise Ã  jour offredetail rendre tous les offres Ã  0
//	$requp1="select offcod, offexe from offetre where  dpcod =".$code." and dpexe=".$exedp;
//	$curup1= odbc_exec($cnx,$requp1);
/*	while (odbc_fetch_row($curup1))
	{
		$offcod1= odbc_result($curup1,1);
		$offexe1= odbc_result($curup1,2);
		$reqdetoff="Update offetrd set offreten=0 where offcod =".$offcod1." and offexe=".$offexe1;
		$curdetoff= odbc_exec($cnx,$reqdetoff);
		//echo 'up'.$reqdetoff.'up';
	}
	//echo $nba.'aa'.$nbff;

	// le choix du fournisseur
	for ($art=1; $art<=$nba; $art++)
	{
		$cpt=0;
		$artcod=$_POST['art'.$art];
		$radio="radio".$art;
		isset($_POST[$radio]) ? $frchoix = $_POST[$radio] : $frchoix = '0';
		$reqsel="select offcod, offexe from offetre where  dpcod =".$code." and dpexe=".$exedp." and frscod=".$frchoix;
		$cursel= odbc_exec($cnx,$reqsel);
		$offcod1= odbc_result($cursel,1);
		$offexe1= odbc_result($cursel,2);
		$reqvalide="Update offetrd set offreten=1 where offcod =".$offcod1." and offexe=".$offexe1." and artcod=".$artcod;
		$curvalide= odbc_exec($cnx,$reqvalide);
		//echo $reqvalide.'//////';
	}
*/	
	?>
		<script language="JavaScript">
			window.location='valide_tc_etr.php?code=<?php  echo $code;?>&exedp=<?php  echo $exedp;?>';
		</script>
	<?php
}
}// fin isset valider
// fin validation TC
?>
<head>
<title>Gestion Devise</title>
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
		//nombre des offres  ré&ccedil;u pour cette DP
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
		echo $nbof;
		//teste de validation du T.C
		$reqdpv="select tcvalide from dpetre where dpcod =".$code." and dpexe=".$exedp;
		$curdpv= odbc_exec($cnx,$reqdpv);
		$valide= odbc_result($curdpv,1);
		//echo 'valide'.$valide;
		if($valide > 0)
		//tester si les bon de commandes son généré ou non !!
		///////////////////////////////////////
	//verif bc
	{
	  $reqnbce2="select count(*) from bcetre where dpcod=".$code." and dpexe = ".$exedp." and etatcod=2";
		$curnbce2= odbc_exec($cnx,$reqnbce2);
		//echo $reqnbce2;
		$nbce2=odbc_result($curnbce2,1);
		//echo 'nbce2'.$nbce2;
		if($nbce2>0)
		{
		?>
			<script language="javascript">
			alert('Le Tableau Comparatif de cette DP a été validé! les Bons de Commande de cette DP ne sont pas  générés !');
			window.location ='gener2_bc_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>';
			</script>
	<?php }
		else
		{
		?>
			<script language="JavaScript">
			alert("Le Tableau Comparatif de cette DP a été validé! ");
			window.location='consul_tc_etr.php';
			</script>
		<?php 
		}
		}
?>
<table align="center" width="100%">
	<tr><td><div align="center" class="Bleu_22_b"><p>Validation du tableau comparatif (TC) </p><p>Gestion Devise</p></div></td></tr>
</table>

<table align="center" width="100%"><tr><td>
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
</table>

<?php 
	//recherche des offres de la DP
//	$requp1="select offcod, offexe from offetre where  dpcod =".$code." and dpexe=".$exedp;
	$reqnum1="select COUNT(devcod) from offetre where  dpcod =".$code." and dpexe=".$exedp;
	$resnum1= odbc_exec($cnx,$reqnum1);
	$vvvv=odbc_result($resnum1,1);

	$reqlis1="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offetre, devise where offetre.devcod=devise.devcod and dpcod =".$code." and dpexe=".$exedp;
	$reslis1= odbc_exec($cnx,$reqlis1);

	$varlib1 =odbc_result($reslis1,1);
	$varlib2 =odbc_result($reslis1,3);
	$varlib3 =odbc_result($reslis1,4);
	$varlib5 =odbc_result($reslis1,5);
	$varlib6 =odbc_result($reslis1,6);

	$aadat=substr($varlib6,0,4);
	$mmdat=substr($varlib6,4,2);
	$jjdat=substr($varlib6,6,2);

	$cvarlib6 = $jjdat."/".$mmdat."/".$aadat;

//-------------------------------------
	$reqnum5="select count (distinct devlib) from devise where devcod in (select devcod from offetre where  dpcod =".$code." and dpexe=".$exedp.") and devexe in (select offexe from offetre where  dpcod =".$code." and dpexe=".$exedp.")";
	$resnum5= odbc_exec($cnx,$reqnum5);
	$ssss=odbc_result($resnum5,1);
	echo $ssss;

	$reqnum6="select distinct (devlib),devcour,devdat from devise where devcod in (select devcod from offetre where  dpcod =".$code." and dpexe=".$exedp.") and devexe in (select offexe from offetre where  dpcod =".$code." and dpexe=".$exedp.")";
	$resnum6= odbc_exec($cnx,$reqnum6);
	echo '<table align="center" width="50%" border="1">';
	while(odbc_fetch_row($resnum6))     
	{
	$sdev_lib=odbc_result($resnum6,1);
	$sdev_cour=odbc_result($resnum6,2);
	$sdev_dat=odbc_result($resnum6,3);
	?>
		<tr>
			<td><?php echo $sdev_lib; ?></td>
			<td><?php echo $sdev_cour; ?></td>
			<td><?php echo $sdev_dat; ?></td>
		</tr>
	<?php 	
	}
	echo '</table>';
//-------------------------------------
?>

<!--<table width="100%" border="1">
<tr>
	<td>&nbsp;OFF CODE</td>
	<td>&nbsp;DEVISE CODE</td>
	<td>&nbsp;DEVISE CODE</td>
	<td>Taux de conversion</td>
</tr>
<tr>
	<td>&nbsp;<?php // echo $varlib1 ;?></td>
	<td>&nbsp;<?php // echo $varlib2 ;?></td>
	<td>&nbsp;<?php // echo $varlib3 ;?></td>
	<td>&nbsp;<?php // echo $varlib5 ;?></td>
</tr>
<?php
/*
while (odbc_fetch_row($reslis1))     
	{
	$varlib1 =odbc_result($reslis1,1);
	$varlib2 =odbc_result($reslis1,3);
	$varlib3 =odbc_result($reslis1,4);
	$varlib5 =odbc_result($reslis1,5);
*/	
?>
<tr>
	<td>&nbsp;<?php // echo $varlib1 ;?></td>
	<td>&nbsp;<?php // echo $varlib2 ;?></td>
	<td>&nbsp;<?php // echo $varlib3 ;?></td>
	<td>&nbsp;<?php // echo $varlib5 ;?></td>
</tr>
<?php // } ?>
</table>-->



<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DEVISE : </legend>
<table width="100%" align="center">	
	<tr align="center">
		<td>&nbsp;DEVISE</td>
		<td>&nbsp;COUR</td>
		<td>&nbsp;DATE</td>
	</tr>
	<tr align="center">
		<td>&nbsp;<?php echo "EUR"; ?></td>
		<td><input type="text" name="devcour" value="<?php echo $varlib5; ?>" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
		<td><input type="text" name="devdat" value="<?php echo $cvarlib6;?>" readonly="readonly" size="10"> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=devdat','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	</tr>
</table>
</fieldset>
</td></tr></table>

<?php 
//-------Opeartion--------
$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
echo '<input type="hidden" name="codop" value="'.$codop.'"/>';
?>
	
	<table align="center" width="50%">
		<tr align="center">
			<td rowspan="2"><input type="submit" name="valider" value="Valider"/></td>
			<td rowspan="2"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"></td>
			<td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
	</table>

</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>