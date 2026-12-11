<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Style4 {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
-->
</style>
<script language="Javascript">

function JSAnnuler() {
window.location = 'eta_dp.php';
}
function JSdprapel() {
window.location = 'eta_dprap.php';
}
function JSdpdepace() {
window.location = 'eta_dpdep.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Suivi des Demande de Prix (DP)</p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	</td>
</tr>
<tr><td><table align="center"  width="100%" height="40%">

<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
			<tr>
			  <td width="4%">&nbsp;</td>
			  <td width="30%" align="center"><input type="button" name="dprappel" value="DP pou Rappel" onClick="Javascript:JSdprapel();"\></td>
			  <td width="4%">&nbsp;</td>
			  <td width="41%" align="center"><input type="button" name="dpdepace" value="DP date limite d&eacute;pac&eacute;e" onClick="Javascript:JSdpdepace();"\></td>
			  <td width="4%">&nbsp;</td>
			  
			</tr>
			</table>
</form>
</table>
</td></tr></table>

</font>

</html>