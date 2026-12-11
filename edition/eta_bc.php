<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Suivi Bon de Commande</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_bc.php';
}
function JSbcsol() {
window.location = 'eta_bcsol.php';
}
function JSbccours() {
window.location = 'eta_bccours.php';
}
function JSbcinst() {
window.location = 'eta_bcinst.php';
}
function JSbcsoletr() {
window.location = 'eta_bcsol_etr.php';
}
function JSbccoursetr() {
window.location = 'eta_bccours_etr.php';
}
function JSbcinstetr() {
window.location = 'eta_bcinst_etr.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Suivi des Bon de Commandes (BC)</p><br></div></td></tr>
</table>
<form name="frm" action="" method="post">	
<table align="center" width="90%" border="0" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="20%"><input type="button" name="bcsol" value="BC Sold&eacute;" onClick="Javascript:JSbcsol();"\></td>
	<td width="20%"><input type="button" name="bccours" value="BC non Sold&eacute;" onClick="Javascript:JSbccours();"\></td>
	<td width="20%"><input type="button" name="bcinst" value="BC en instance" onClick="Javascript:JSbcinst();"\></td>
	<td width="20%"><input type="button" name="bcsoletr" value="BC Etranger Sold&eacute;" onClick="Javascript:JSbcsoletr();"\></td>
	<td width="20%"><input type="button" name="bccoursetr" value="BC Etranger non Sold&eacute;" onClick="Javascript:JSbccoursetr();"\></td>
	<td width="20%"><input type="button" name="bcinstetr" value="BC Etranger en instance" onClick="Javascript:JSbcinstetr();"\></td>
</tr>
</table>
</form>
</html>