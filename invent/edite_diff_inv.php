<?php 
include("../connect.php");
//require("../menu1.php");
require("../verif1.php");
//require("../timer.php");

$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$date_exe=date("Y");

if(empty($_GET['grp']))
$codgroup=10;//01
else
$codgroup=$_GET['grp'];
$grp="select * from grp where grpcod =".$codgroup;
$curgrp=odbc_exec($cnx,$grp);
$nomgrp=odbc_result($curgrp,2);
$debut=$codgroup*1000000;
$fin=($codgroup+1)*1000000;
?>
<head>
<title>Liste des articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Diff&eacute;rence d'inventaire des articles</div></td></tr>
</table>
<br>
<table align="center">
	<tr><td colspan="31" align="center"><span class="Libelle_violet">Groupe <?php echo $codgroup.' : '.$nomgrp;?> </span></td></tr>
<!--	<tr>
		<td><a href="diff_inv.php?groupe=10" title="Groupe 10"><img src="../images/10.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=55" title="Groupe 55"><img src="../images/55.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=65" title="Groupe 65"><img src="../images/65.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=77" title="Groupe 77"><img src="../images/77.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=80" title="Groupe 80"><img src="../images/80.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=81" title="Groupe 81"><img src="../images/81.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=82" title="Groupe 82"><img src="../images/82.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=83" title="Groupe 83"><img src="../images/83.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=90" title="Groupe 90"><img src="../images/90.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=91" title="Groupe 91"><img src="../images/91.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=92" title="Groupe 92"><img src="../images/92.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=93" title="Groupe 93"><img src="../images/93.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=94" title="Groupe 94"><img src="../images/94.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=95" title="Groupe 95"><img src="../images/95.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=97" title="Groupe 97"><img src="../images/97.jpg" height="20"/></a></td>
		<td><a href="diff_inv.php?groupe=98" title="Groupe 98"><img src="../images/98.jpg" height="20"/></a></td>
	</tr>
--></table>
	<br><br>
	
<table width="90%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="5%"><span class="Libelle">N&deg;</span></td>
		<td width="8%"><span class="Libelle">Code</span></td>
		<td width="32%"><span class="Libelle">Nom</span></td>
		<td width="10%"><span class="Libelle">Stock Actuel</span></td>
		<td width="10%"><span class="Libelle">Stock Inventaire</span></td>
		<td width="10%"><span class="Libelle">Date Inventaire</span></td>
		<td width="10%"><span class="Libelle">Diff Inventaire</span></td>
	    <td width="20%"><span class="Libelle">Observation </span></td>
	</tr>
<?php 
$reqlistart="select * from INVENT where artcod > ".$debut." and artcod < ".$fin;
$reslistart= odbc_exec($cnx,$reqlistart);
$cpt=1;
while (odbc_fetch_row($reslistart))     
{
	$code =odbc_result($reslistart,1);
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
	echo "<tr>
		<td>".$cpt."</td>
		<td>&nbsp;".$code."</td><td>&nbsp;".$nom."</td><td align='right'>&nbsp;".$stk_act."</td><td align='right'>&nbsp;".$stk_inv."</td><td align='center'>&nbsp;".$daten."</td><td align='right'>&nbsp;".$diff."</td><td>&nbsp;</td></tr>";
$cpt=$cpt+1;
}
?>  
</table>
</body>
</html>