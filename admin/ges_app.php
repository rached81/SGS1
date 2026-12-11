<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette application ?');
 if(resultat==1)
 {
  window.location='supp_app.php?cod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Applications </p>
</div></td>
</tr>
<tr><td>&nbsp;</td>
</tr></table>
</font>
<table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>