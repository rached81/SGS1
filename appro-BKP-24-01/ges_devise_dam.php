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

	$devcour=$_POST['devcour'];
	$devdat=$_POST['devdat'];

if (empty($devcour)||empty($devdat))
{
?>
	<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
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
	$reqdd1="select devcod,offexe from offdametre where dpcod =".$code." and dpexe=".$exedp;
	$resdd1= odbc_exec($cnx,$reqdd1);

while (odbc_fetch_row($resdd1))     
	{

	$rdevcod =odbc_result($resdd1,1);
	$rdevexe =odbc_result($resdd1,2);

	//------Mise ра jous des cours de la devise
	$updp="Update devise set devcour=".$devcour.", devdat='".$ccdevdat."' where devlib= 'EUR' and devcod=".$rdevcod." and devexe=".$rdevexe ;
//	echo $updp."<br>";
	$curupdp= odbc_exec($cnx,$updp);
	}
	?>
		<script language="JavaScript">
			window.location='valide_tcdam_etr.php?code=<?php  echo $code;?>&exedp=<?php  echo $exedp;?>';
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
<table align="center" width="100%">
	<tr><td><div align="center" class="Bleu_22_b">Validation du tableau comparatif pour DAM (TC DAM)<br>Gestion Devise</div></td></tr>
</table>

<table align="center" width="100%"><tr><td>
<fieldset><legend>DP : </legend>
<table width="100%">	
  <tr align="center">
    <td width="20%"><span class="Libelle"> Code DP: <?php echo $code;?>/<?php echo $exedp;?></span></td>
    <td width="20%"><input type="hidden" name="codedp" value="<?php echo $code;?>" size="10"/><input type="hidden" name="exedp" value="<?php echo $code;?>" size="10"/></td>
  </tr>
</table>
</fieldset></td></tr> 	
</table>

<?php 
	//recherche des offres de la DP
	$reqnum1="select COUNT(devcod) from offDAMetre where  dpcod =".$code." and dpexe=".$exedp;
	$resnum1= odbc_exec($cnx,$reqnum1);
	$vvvv=odbc_result($resnum1,1);

	$reqlis1="select offcod, offexe, devise.devcod, devlib, devcour, devdat from offDAMetre, devise where offDAMetre.devcod=devise.devcod and dpcod =".$code." and dpexe=".$exedp;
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
	$reqnum5="select count (distinct devlib) from devise where devcod in (select devcod from offDAMetre where  dpcod =".$code." and dpexe=".$exedp.") and devexe in (select offexe from offDAMetre where  dpcod =".$code." and dpexe=".$exedp.")";
	$resnum5= odbc_exec($cnx,$reqnum5);
	$ssss=odbc_result($resnum5,1);
	echo $ssss;

	$reqnum6="select distinct (devlib),devcour,devdat from devise where devcod in (select devcod from offDAMetre where  dpcod =".$code." and dpexe=".$exedp.") and devexe in (select offexe from offDAMetre where  dpcod =".$code." and dpexe=".$exedp.")";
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
<table width="100%" align="center"><tr><td>
<fieldset><legend>DEVISE : </legend>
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