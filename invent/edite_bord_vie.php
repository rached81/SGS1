<?php
include("../connect.php");
//require("../menu1.php");
require("../verif1.php");
//require("../timer.php");

$dateacc =date("Ymd");

if(empty($_GET['grp']))
$codgroup=01;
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
	<tr><td><div align="center" class="Titre_bleu">Liste des articles</div></td></tr>
</table>
<br>
<table align="center">
	<tr><td align="center"><span class="Libelle_violet">Groupe <?php echo $codgroup.' : '.$nomgrp;?> </span></td></tr>
</table>
	<br>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="5%"><span class="Libelle">N&deg;</span></td>
		<td width="8%"><span class="Libelle">Code</span></td>
		<td width="32%"><span class="Libelle">Nom</span></td>
		<!--<td width="10%"><span class="Libelle">Stock Actuel</span></td>-->
		<td width="10%"><span class="Libelle">Stock Inventaire</span></td>
		<td width="10%"><span class="Libelle">Date Inventaire</span></td>
	    <td width="20%"><span class="Libelle">Observation </span></td>
	</tr>
<?php 
$reqlistart="select * from ART where artcod > ".$debut." and artcod < ".$fin." and etatcod=1";
$reslistart= odbc_exec($cnx,$reqlistart);
$cpt=1;
while (odbc_fetch_row($reslistart))     
{
	$code =odbc_result($reslistart,1);
	$nom =odbc_result($reslistart,24);
	$req="select sum(STKACT)  from stk where artcod=".$code." and stkexe=".$_SESSION['exe'];
	$cur= odbc_exec($cnx,$req);
	$stk =odbc_result($cur,1);
	
		echo '<tr>
					<td>'.$cpt.'</td>
					<td>'.$code.'</td>
					<td><font size="-1">'.$nom.'</font></td>
					
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				</tr>';// <td align="right">'.(int)$stk.'&nbsp;</td>
$cpt=$cpt+1;
}
?>  
</table>
</html>