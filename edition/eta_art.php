<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Suivi des Articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSetat() {
window.location = 'artstk.php';
}
function JSdetail() {
window.location = 'eta_artdet.php';
}
function JSstock() {
window.location = 'eta_artstk.php';
}
function JSalert() {
window.location = 'eta_artale.php';
}
function JSfiche() {
window.location = 'eta_fiche.php';
}
function JSfiche4610() {
window.location = 'eta_fiche_4610.php';
}
function JSneg() {
window.location = 'eta_bcndb_neg.php';
}
function JSfiche_art_cons() {
window.location = 'edit_art_cons.php';
}
function JS_eta_bti() {
window.location = 'eta_bti.php';
}
function JSart_cons() {
window.location = 'eta_artstkcons.php';
}
function JS_list_cons() {
window.location = 'eta_artcons.php';
}

</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Suivi des Articles</p><br><br></div></td></tr>
</table>

<form name="frm" action="" method="post">	
<table align="center" width="60%" height="40%" cellpadding="0" cellspacing="0" border="0">
	<tr align="center">
		<td width="25%"><input type="button" name="detailart" value="D&eacute;tail articles" onClick="Javascript:JSdetail();"\></td>
		<td width="25%"><input type="button" name="stkart" value="Stock d'articles" onClick="Javascript:JSstock();"\></td>
		<td width="25%"><input type="button" name="artalert" value="Articles en alerte" onClick="Javascript:JSalert();"\></td>
		<td width="25%"><input type="button" name="etatart" value="Etat des Articles" onClick="Javascript:JSetat();" disabled="disabled"\></td>
	</tr>
	<tr align="center">
		<td width="25%">&nbsp;</td>
		<td width="25%">&nbsp;</td>
		<td width="25%">&nbsp;</td>
		<td width="25%">&nbsp;</td>
	</tr>
	<tr align="center">
		<td width="25%"><input type="button" name="fiche_art" value="Solde Negatif" onClick="Javascript:JSneg();"\></td>
		<td width="25%"><input type="button" name="fiche_art" value="Fiche d'articles" onClick="Javascript:JSfiche();"\></td>
		
		<td width="25%"><input type="button" name="fiche_cons" value="Fiche Consommation d'articles 96/23 " onClick="Javascript:JSfiche_art_cons();"\></td>
	</tr>
	<tr align="center">
		<td width="25%">&nbsp;</td>
		<td width="25%">&nbsp;</td>
		<td width="25%">&nbsp;</td>
		<td width="25%">&nbsp;</td>
	</tr>
	<tr align="center">
		<td width="25%"><input type="button" name="fiche_art" value="Consommation Article" onClick="Javascript:JSart_cons();"\></td>
		<td width="25%"><input type="button" name="fiche_art" value="Consommation Grp Article" onClick="Javascript:JS_list_cons();"\></td>
		<td width="25%">&nbsp;</td>
		<td width="25%"><input type="button" name="eta_bti" value="Situation BTI" onClick="Javascript:JS_eta_bti();"\></td>
	</tr>
</table>
</form>
</body>
</html>