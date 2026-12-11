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
window.location = 'eta_be_etr.php';
}

function JSRetour() {
window.location = 'eta_bue.php';
}
function JSval() {
window.location = 'eta_buetr_val.php';
}

function JSnonval() {
window.location = 'eta_buetr_nonval.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Etat  de Valorisation des Entr&eacute;es Etrangers en Stock (BUE) </p>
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
			 
			  <td width="30%" align="center"><input type="button" name="bue" value="BUE Valoris&eacute;es" onClick="Javascript:JSval();"\></td>
			  
			  <td width="4%">&nbsp;</td>
			 
			  <td width="41%" align="center"><input type="button" name="bueetr" value="BUE Non valoris&eacute;es" onClick="Javascript:JSnonval();"\></td>
			  
			  <td width="4%">&nbsp;</td>
			  
			 
			  
			</tr>
			</table>
</form>
</table>
</td>
</tr></table>

</font>

</html>