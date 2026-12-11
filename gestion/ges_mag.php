<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Gestion des magasins</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer le magasin ?');
 if(resultat==1)
 {
  window.location='supp_mag.php?cod='+data;
 }
 else
 {
  alert('Suppression annulée !');
 }
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="80%"><tr><td><div align="center" class="Titre_bleu">Gestion des magasins</div></td></tr></table>
<br><br>
<table align="center">
<tr><td>
	<form name="ajout" action="nouv_mag.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
	?>
	  <input type="submit" name="ajout" value="Nouveau magasin"\>
	 <?php }
	 else
	 {
	 ?>
	  <input type="submit" name="ajout" value="Nouveau magasin" disabled="disabled"\>
	 <?php }
	 ?>
	</form>
</td></tr>
</table>

<table align="center" width="90%">
<tr><td width="90%">
<fieldset><legend>Magasin :</legend>
<?php
$req="select * from mag where etatcod <>3";
$cur= odbc_exec($cnx,$req );
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
echo'<table align="center" width="100%">';
echo"<tr><td width=\"7%\" align=\"center\"><span class=\"Titre_tab\">Code </span></td><td align=\"center\" width=\"38%\"><span class=\"Titre_tab\"> Nom magasin</span></td><td align=\"center\"  width=\"20%\"><span class=\"Titre_tab\">Type </span></td><td align=\"center\" width=\"15%\"><span class=\"Titre_tab\"> Action </span></td></tr>";
while (odbc_fetch_row($cur))     
{
	$codmag =odbc_result($cur,1);
	$v2 =htmlentities(odbc_result($cur,2));
	$v6 =odbc_result($cur,6);

	$reqtyp="select tmaglib from Typmag where tmagcod =".$v6;
	$curtyp= odbc_exec($cnx,$reqtyp );
	if ( odbc_fetch_row($curtyp) != null ) 
	$nomtyp =odbc_result($curtyp,1);

	$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	echo "<tr bgcolor=\"".$bgcolor."\"><td>".$codmag."</td><td>".$v2."</td><td>".$nomtyp."</td>";
	//exercice non cloturé
	if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	echo" <td><a href=\"maj_mag.php?cod=".$codmag."\"><font size=\"2\">[Modifier]</font></a></td>";
	//exercice cloturé
	else
	echo" <td>Modifier</td>";
	echo "</tr>";
	}
	echo"</table>";
?>	
</fieldset>
</td></tr></table>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>