<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =100601";
//echo $req2;
$cur12= odbc_exec($cnx,$req12);
$nbbuloc=odbc_result($cur12,1);
//droit 

$req13="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =100602";
//echo $req2;
$cur13= odbc_exec($cnx,$req13);
$nbbuetr=odbc_result($cur13,1);
//droit 

$req14="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =100603";
//echo $req2;
$cur14= odbc_exec($cnx,$req14);
$nbbucont=odbc_result($cur14,1);
//droit 

$req15="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =100604";
//echo $req2;
$cur15= odbc_exec($cnx,$req15);
$nbbusf=odbc_result($cur15,1);
//droit 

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
window.location = 'eta_bue.php';
}

function JSBUE() {
window.location = 'eta_be_loc.php';
}

function JSBUEETR() {
window.location = 'eta_be_etr.php';
}

function JSdBUECONT() {
window.location = 'eta_be_cont.php';
}

function JSdBUESF() {
window.location = 'eta_be_sf.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Etat  de Valorisation des Entr&eacute;es en Stock (BUE) </p>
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
			  <?php 
			  if($nbbuloc==1)
			  {
			  ?>
			  <td width="30%" align="center"><input type="button" name="bue" value="BUE locaux" onClick="Javascript:JSBUE();"\></td>
			  <?php
			  }
			  ?>
			  <td width="4%">&nbsp;</td>
			   <?php 
			  if($nbbuetr==1)
			  {
			  ?>
			  <td width="41%" align="center"><input type="button" name="bueetr" value="BUE etrangers" onClick="Javascript:JSBUEETR();"\></td>
			  <?php
			  }
			  ?>
			  <td width="4%">&nbsp;</td>
			   <?php 
			  if($nbbucont==1)
			  {
			  ?>
			  <td width="41%" align="center"><input type="button" name="buecont" value="BUE Contr&acirc;t" onClick="Javascript:JSBUECONT();"\></td>
			  <?php
			  }
			  ?>
			  <td width="4%">&nbsp;</td>
			   <?php 
			  if($nbbusf==1)
			  {
			  ?>
			  	<td><input type="button" name="buesf" value="BUE Sans Fiches" onClick="Javascript:JSBUESF();"/>
			<?php
			}
			?>
				</td>
			  
			</tr>
			</table>
</form>
</table>
</td>
</tr></table>

</font>

</html>