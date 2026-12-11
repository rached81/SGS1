<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(sgrp,grp)
{
 resultat = confirm('Voulez-vous vraiment supprimer la sous famille  ?');
 if(resultat==1)
 {
  window.location='supp_sgrp.php?sgrpcod='+sgrp+'&grpcod='+grp;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_sgrp.php';
}
function JSRetour() { 
window.location = 'ges_grp.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../../../../Program Files/EasyPHP1-8/www/stock/image conception/fond.gif">
<table align="center" width="40%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des sous familles</p>
  </div></td>
</tr>
 <tr><td>
 	<table align="center">
	<tr>
        <td><form name="ajout" action="nouv_sgrp.php" method="post">
        <input type="submit" name="ajout" value="Nouveau Sous Famille"\>
        </form></td>
    </tr>
	</table></td></tr>
<tr><td>

<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td width="100%" align="center"><table>
<form name="recherche" action="" method="post">	
	<tr align="center"><td colspan="3" align="center"><span class="Style1">Recherche des sous famille</span></td></tr>
	<tr>
	<td colspan="3">&nbsp;</td></tr>
	<tr>			
	<td width="43%"><span class="Libelle">Code:</span> </td>
	<td colspan="2"><input type="text" name="sgrpcod" value=""\></td></tr>
	<tr>
	<td><span class="Libelle">Nom :</span></td>
	<td colspan="2"><input type="text" name="sgrpnom" value=""\></td></tr>
	<table align="center">
	<tr align="center">
	<td><input type="submit" name="rechercher" value="Rechercher"\></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
	<td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"\></td>
	</tr>
	</table>
	</form>
	</table>
</td>
</tr>
</table>

<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['rechercher']))
{
$nomsgrp=$_POST["sgrpnom"];
$codsgrp=$_POST["sgrpcod"];
	if (empty($nomsgrp) && empty($codsgrp))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez saisir le nom ou le code du sous famille cherch&eacute;e ");
		</script>
		<?php }
	else
	{
		if(empty($nomsgrp)) 	
			$choix1="";
		else	
			$choix1=" and sfamdes LIKE '%".$nomsgrp."%' ";
		if(empty($codsgrp))	
		$choix2=""; 
	else 	
		$choix2=" and sfamcod =".$codsgrp;
	$req="select * from sousfam where etatcod=1 ".$choix1.$choix2." order by famcod";
		// echo $req;
		$cur= odbc_exec($cnx,$req );
		//$row_Recordset1 = odbc_fetch_row($cur);
		if ( odbc_fetch_row($cur) != null ) 
		{
		echo"<p>&nbsp;</p><table border=1 align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\"><tr><td><table border=0 width='100%'>";
		echo"<tr align=\"center\"><td class=\"Libelle\">Code famille</td><td width=\20%\"><span class=\"Libelle\">Code Sous famille</span></td><td width=\"50%\"><span class=\"Libelle\">Nom Sous Famille</span></td><td>&nbsp;</td><td>&nbsp;</td></tr>";
		$cod =odbc_result($cur,1);
		$nom =odbc_result($cur,2);
		$grp =odbc_result($cur,4);
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$grp."</td><td>".$cod."</td><td>".$nom."</td>";
		echo" <td align='center'>Supprimer</td>"; 
		echo "<td align='center'><a href=\"maj_sgrp.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a>";
		echo "</td></tr>";
		while (odbc_fetch_row($cur))     
		{
			$i++;
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$grp =odbc_result($cur,4);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$grp."</td><td>".$cod."</td><td>".$nom."</td>";
			echo "<td align='center'><a href=\"Javascript:Supprimer(".$cod." , ".$grp.")\" title=\"Supprimer le groupe\"><font size=\"2\">[Supprimer]</font></a></td>"; 
			echo "<td align='center'><a href=\"maj_sgrp.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td></tr>";
		}
		echo"</table></td></tr></table>";
		}
		else
		echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Sous Famille inexistante ! </tr></table>";
	}
}
			
?>
</font>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>