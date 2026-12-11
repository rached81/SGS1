<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$date_exe=date("Y");
?>
<script language="Javascript">

function JSModifier() {
window.location = 'maj_inv.php';
}
</script>
<?php 
if(empty($_GET['groupe']))
$codgroup=10;//01
else
$codgroup=$_GET['groupe'];
$grp="select * from grp where grpcod =".$codgroup;
$curgrp=odbc_exec($cnx,$grp);
$nomgrp=odbc_result($curgrp,2);
$debut=$codgroup*1000000;
$fin=($codgroup+1)*1000000;
//--------------------
if(isset($_POST['Valider']))
{
$code_inv=$_POST['code_inv'];
$qte_inv=$_POST['qte_inv'];
$stk_inv=$_POST['stk_inv'];
$date_inv =date("Ymd");
$mag_inv=$_POST['mag_inv'];
$artud=$_POST['artud'];

if (empty($qte_inv))
	{
// original //	
//	$req="insert into INVENT values (".$code_inv." , ".$mag_inv." , ".$date_exe." , ".$stk_inv." , '".$dateacc1."' , 01  , 00 , 00 , ".$artud." )";
	$req="insert into INVENT values (".$code_inv." , ".$mag_inv." , ".$date_exe." , ".$stk_inv." , '".$dateacc1."' , 00  , 01 , ".$artud." )";
//	echo $req;
	$cur= odbc_exec($cnx,$req );
?>
		<script language="JavaScript">
//		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	
	//enregistrement inventaire
//	$req="insert INVENT values (".$code_inv." , ".$mag_inv." , ".$date_exe." , 00 , '".$jou."' , ".$codop." , ".$exedap." , '".$dateacc1."' , ".$exedap." , ".$urg." , ".$mag." )";
//	$req="insert into INVENT values (".$code_inv." , ".$mag_inv." , ".$date_exe." , ".$stk_inv." , '".$dateacc1."' , 01  , 00 , ".$qte_inv." , ".$artud." )";
	$req="insert into INVENT values (".$code_inv." , ".$mag_inv." , ".$date_exe." , ".$stk_inv." , '".$dateacc1."' , ".$qte_inv." , 01 , ".$artud." )";
//	echo $req;
	$cur= odbc_exec($cnx,$req );
}
}
//--------------------
?>
<head>
<title>Liste des articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">
	  <p>Inventaire des articles</p>
	</div></td></tr>
</table>
<br>
<br>
<table align="center">

	<tr>
		<td rowspan="2"><input type="button" name="Modidier" value="Corriger Inventaire" onClick="Javascript:JSModifier();"></td>
		<td colspan="31" align="center"><span class="Libelle_violet">Groupe <?php echo $codgroup.' : '.$nomgrp;?> </span></td>
	</tr>
	<tr>
		<td><a href="art_inv.php?groupe=10" title="Groupe 10"><img src="../images/10.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=55" title="Groupe 55"><img src="../images/55.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=65" title="Groupe 65"><img src="../images/65.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=77" title="Groupe 77"><img src="../images/77.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=80" title="Groupe 80"><img src="../images/80.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=81" title="Groupe 81"><img src="../images/81.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=82" title="Groupe 82"><img src="../images/82.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=83" title="Groupe 83"><img src="../images/83.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=90" title="Groupe 90"><img src="../images/90.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=91" title="Groupe 91"><img src="../images/91.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=92" title="Groupe 92"><img src="../images/92.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=93" title="Groupe 93"><img src="../images/93.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=94" title="Groupe 94"><img src="../images/94.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=95" title="Groupe 95"><img src="../images/95.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=97" title="Groupe 97"><img src="../images/97.jpg" height="20"/></a></td>
		<td><a href="art_inv.php?groupe=98" title="Groupe 98"><img src="../images/98.jpg" height="20"/></a></td>
	</tr>
</table>
	<br>
	
	
<table width="90%" align="center"><tr><td width="100%">
<fieldset>
<legend>Inventaire : </legend>
<table width="100%" align="center">	
	<tr>
<?php

//$reqartinv="select * from ART,INVENT where ART.artcod > ".$debut." and ART.artcod < ".$fin." and ART.etatcod=1 and ART.artcod=INVENT.artcod and INVENT.stkent <> 01 ";
$reqartinv="select * from ART where ART.artcod > ".$debut." and ART.artcod < ".$fin." and ART.etatcod=1 ";
$resartinv= odbc_exec($cnx,$reqartinv);

while (odbc_fetch_row($resartinv))     
{
	$code_inv =odbc_result($resartinv,1);
	$artud=odbc_result($resartinv,6);

//-------inventorie oupas ---------
$repexinv="select count(*) from INVENT where artcod=".$code_inv." and etatinv in (01,09) ";
$resexinv= odbc_exec($cnx,$repexinv);
$test=odbc_result($resexinv,1);
//echo $test;

if ($test == 0)
{
	$req_stk="select sum(STKACT)  from stk where artcod=".$code_inv." and stkexe=".$date_exe;//$_SESSION['exe']
//	echo $req_stk;
	$res_stk= odbc_exec($cnx,$req_stk);
	$stk_inv =odbc_result($res_stk,1);//qte systeme

	$reqmag="select * from ARTMAG where artcod = ".$code_inv;
	$resmag= odbc_exec($cnx,$reqmag);
	$mag_inv=odbc_result($resmag,2);

?>
<form name="frm" method="post" action="">
		<td><span class="Style2"> Code Article: <?php echo $code_inv ;?></span><input type="hidden" name="code_inv" value="<?php echo $code_inv ;?>"><input type="hidden" name="artud" value="<?php echo $artud;?>"><input type="hidden" name="stk_inv" value="<?php echo $stk_inv ;?>"></td>
		<td><span class="Style2">Qte :</span> <input type="text" name="qte_inv" value="" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
		<td><span class="Style2">Mag :</span><?php echo $mag_inv ;?><input type="hidden" name="mag_inv" value="<?php echo $mag_inv ;?>"></td>
		<td><span class="Style2">Date Inventaire :</span><?php echo $dateacc;?></td>
		<td><input type="submit" name="Valider" value="Valider"></td>
</form>
<?php break; }  }  ?>
	</tr>
	  </table>
	</fieldset></td></tr></table>	
	</html>