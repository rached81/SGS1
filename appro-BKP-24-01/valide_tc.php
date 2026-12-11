<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$chercher=0;
$codedp='';

?>
<head>
<title>Valide TC</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>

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
if(isset($_POST['chercher']))
{
	$login=$_SESSION['login'];
	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];
	$type=$_POST['type'];
	if($type ==01) $dp='dpe';	
	else  $dp='dpetre';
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
		$reqexit="select count(*) from ".$dp." where dpcod =".$coddp." and dpexe=".$exedp;
		$curexit= odbc_exec($cnx,$reqexit);
		$nbexit= odbc_result($curexit,1);
		//echo 'r'.$reqexit;
		if($nbexit==0)
		{
		?>
		<script language="JavaScript">
			alert("DP inexistante !! ");
		</script>
	<?php
		}
		else
		{
			if($type ==01)
			{
			?>
				<script language="JavaScript">
				window.location='valide_tc_loc.php?code='+<?php echo $coddp;?>+'&exedp='+<?php echo $exedp;?>;
				</script>
			<?php 
			}
			else
			{
			?>
				<script language="JavaScript">
//				window.location='valide_tc_etr.php?code='+<?php echo $coddp;?>+'&exedp='+<?php echo $exedp;?>;
				window.location='ges_devise.php?code='+<?php echo $coddp;?>+'&exedp='+<?php echo $exedp;?>;
				</script>
			<?php 
			}
		}
	}
}
?>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Validation du tableau comparatif (TC)</div><br></td></tr>

<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DP : </legend>
<table width="100%">	
  <tr>
    <td width="20%"><span class="Libelle"> Code DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp" value="" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>	</td><td width="12%"><span class="Libelle">Exercice DP :</span> </td>
	
	<td width="13%"><select name="exedp">
      <option value="<?php echo $exeacc-2;?>"><?php echo $exeacc -2;?></option>
      <option value="<?php echo $exeacc-1;?>"><?php echo $exeacc -1;?></option>
      <option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option>
	  </select></td>
	<td width="10%"><span class="Libelle">type DP :</span></td>
	<td width="25%">
<?php
//--------------------
$reqprof ="select profcod from util where utilog='".$_SESSION['login']."'";
$resprof= odbc_exec($cnx,$reqprof);
$prof= odbc_result($resprof,1);
if (($prof== 7) || ($prof==21))
{
//--------------------
?>
	<select name="type">
      <!--<option value="01">Locale</option>-->
      <option value="02">Etranger</option>
    </select>
<?php } else { ?>
	<select name="type">
      <option value="01">Locale</option>
      <option value="02">Etranger</option>
    </select>
<?php } ?>
	</td>
  </tr>
	  <tr>
		<td>&nbsp;</td>
		<td align="center"><input type="submit" name="chercher" value="Chercher"/></td>
		<td align="center"><input type="button" name="annuler1" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
		<td align="center"><input type="button" name="retour2" value="Retour" onClick="Javascript:JSRetour();"/></td>
	    <td>&nbsp;</td>
	    <td>&nbsp;</td>
	  </tr>
	  </table>
	</fieldset>
  	</td></tr>	
</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>