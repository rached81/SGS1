<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$date_exe=date("Y");
if(isset($_POST['modifier']))
{
$code_m=$_POST['code_m'];
$maj_qt=$_POST['maj_qt'];

//$reqmajinv="update INVENT set STKACT= ".$maj_qt." , STKSORT = 09 where ARTCOD =".$code_m;
$reqmajinv="update INVENT set STKCMP= ".$maj_qt." , ETATINV = 09 where ARTCOD =".$code_m;
$resmajinv= odbc_exec($cnx,$reqmajinv);
}
?>
<head>
<title>Liste des articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">MAJ Inventaire des articles</div></td></tr>
</table>
<br>

<table width="90%" align="center"><tr><td>
<fieldset>
<legend>Modifier</legend>
<table width="100%">	
<form name="frm" action="" method="post">
<?php 
if(isset($_POST['afficher']))
{
$code=$_POST['code'];

$reqex="select count(*) from INVENT where artcod = ".$code;
$resex= odbc_exec($cnx,$reqex);
$nbr =odbc_result($resex,1);
	if ($nbr>0)
	{
	$reqlistart="select * from INVENT where artcod = ".$code;
	$reslistart= odbc_exec($cnx,$reqlistart);
	
	//	$code =odbc_result($reslistart,1);
		$stk_act =odbc_result($reslistart,4);
		$date =odbc_result($reslistart,5);
		$a=substr($date,0,4);
		$m=substr($date,4,2);
		$j=substr($date,6,2);
		$daten= $j."/".$m."/".$a;
		$stk_inv =odbc_result($reslistart,6);
		$diff = $stk_act-$stk_inv;
	
		$reqnomart="select ARTLIB from ART where artcod=".$code;
		$resnomart= odbc_exec($cnx,$reqnomart);
		$nom =odbc_result($resnomart,1);
	
	?>
		<tr align="center">
			<td width="8%"><span class="Libelle">Code</span></td>
			<td width="32%"><span class="Libelle">Nom</span></td>
			<td width="10%"><span class="Libelle">Stock Actuel</span></td>
			<td width="10%"><span class="Libelle">Stock Inventaire</span></td>
			<td width="10%"><span class="Libelle">Date Inventaire</span></td>
			<td width="10%"><span class="Libelle">Diff Inventaire</span></td>
		</tr>
		<tr>
			<td align="center">&nbsp;<?php echo $code;?><input type="hidden" name="code_m" value="<?php echo $code;?>"></td>
			<td>&nbsp;<?php echo $nom;?></td>
			<td align="right">&nbsp;<?php echo $stk_act;?></td>
			<td align="right">&nbsp;<?php echo $stk_inv;?></td>
			<td align="center">&nbsp;<?php echo $daten;?></td>
			<td align="right">&nbsp;<?php echo $diff;?></td>
		</tr>
		<tr>
			<td align="right" colspan="4">&nbsp;<input type="text" name="maj_qt" value="" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
			<td align="center" colspan="2">&nbsp;<input type="submit" name="modifier" value="Modifier"></td>
		</tr>
	<?php 
	}
	else
	{
	?>
			<script language="javascript">
			alert ('Code Article non valide ou Article Non encore inventori&eacute;');
			</script>
	<tr>
		<td>&nbsp;</td>
		<td width="20%">Code Article :</td>
		<td width="20%"><input type="text" name="code" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
		<td width="20%"><input type="submit" name="afficher" value="Afficher"></td>
		<td>&nbsp;</td>
	</tr>
	<?php 
	}
}
else
	  {
?>
	<tr>
		<td>&nbsp;</td>
		<td width="20%">Code Article :</td>
		<td width="20%"><input type="text" name="code" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
		<td width="20%"><input type="submit" name="afficher" value="Afficher"></td>
		<td>&nbsp;</td>
	</tr>
<?php } ?>
</form>
</table>
</fieldset>
</td></tr>
</table>
	
<!--<table width="90%" border="1" align="center" cellpadding="1" cellspacing="1">-->
<?php 
//$reqlistart="select * from INVENT where artcod > ".$debut." and artcod < ".$fin;
//$reslistart= odbc_exec($cnx,$reqlistart);
/*
while (odbc_fetch_row($reslistart))     
{
	$code =odbc_result($reslistart,1);
	$stk_act =odbc_result($reslistart,4);
	$date =odbc_result($reslistart,5);
	$a=substr($date,0,4);
	$m=substr($date,4,2);
	$j=substr($date,6,2);
	$daten= $j."/".$m."/".$a;
	$stk_inv =odbc_result($reslistart,8);
	$diff = $stk_act-$stk_inv;

	$reqnomart="select ARTLIB from ART where artcod=".$code;
	$resnomart= odbc_exec($cnx,$reqnomart);
	$nom =odbc_result($resnomart,1);
	echo "<tr><td>&nbsp;".$code."</td><td>&nbsp;".$nom."</td><td align='right'>&nbsp;".$stk_act."</td><td align='right'>&nbsp;".$stk_inv."</td><td align='center'>&nbsp;".$daten."</td><td align='right'>&nbsp;".$diff."</td><td>&nbsp;</td></tr>";
}*/
?>  
<!--</table>-->
</body>
</html>