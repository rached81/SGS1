<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$nomprf='';
$choix='';
if(isset($_POST['chercher']))
{
	$nomprf=$_REQUEST["nomprf"];
	if (empty($nomprf))
	{
		$choix=" ";
	}
	else
	{
		$choix=" and proflib LIKE '%".$nomprf."%'"; 
	}
}
?>
<head>
<title>Gestion des profils</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer le profil ?');
 if(resultat==1)
 {
  window.location='supp_prf.php?cod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des profils</div></td></tr>
<br>
<tr><td>
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr><td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_prf.php" method="post">
		<input type="submit" name="ajout" value="Nouveau profil"\>
	</form>
	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td>
	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
	<tr><td align="center"> 	
			<table width="100%">
			<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche de profil</span></td>
			</tr>
			<tr>
			<td colspan="4" align="center">&nbsp;</td>
			</tr>
			<tr align="center">
			<form name="recherche" action="" method="post">
			<td><span class="Libelle">Nom :</span> </td>
			<td colspan="2"><input type="text" name="nomprf" value="<?php echo $nomprf;?>"\></td>
			<td><input type="submit" name="chercher" value="Chercher"\></td>
			</form>
			</tr></table>
		</td>
	</tr>
	</table>
</td></tr>
</table>
</td></tr></table>
<?php
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ; 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;  
                       
$bgcolor = $back_color4;
$req="select * from profil where ETATCOD <> 3".$choix;
$cur= odbc_exec($cnx,$req );

$req1="select * from profil where ETATCOD <> 3".$choix;
$cur1= odbc_exec($cnx,$req1 );

if ( odbc_fetch_row($cur1) != null ) 
{
	echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\" ><tr> <td><table width=\"100%\">";
	echo"<tr><td width=\"20%\"><span class=\"Libelle\">Code </span></td> <td><span class=\"Libelle\">Nom</span></td> <td align=\"center\"><span class=\"Libelle\">Date de cr&eacute;ation</span></td> </tr>";
	while (odbc_fetch_row($cur))     
	{
		$cod =odbc_result($cur,1);
		$nom =odbc_result($cur,2);
		$dcr =odbc_result($cur,3);
		$aa=substr($dcr,0,4);
		$mm=substr($dcr,4,2);
		$jj=substr($dcr,6,2);
	//echo $j."/".$m."/".$a;
		echo "<tr bgcolor=".$bgcolor."><td>".$cod."</td><td>".$nom."</td><td>".$jj."/".$mm."/".$aa."</td>";
		echo" <td>Supprimer</td>"; 
		echo" <td><a href=\"maj_prf.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a>";
		echo "</td></tr>";
	}
	echo"</table></td></tr></table>";
}
else
echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Profil inexistant ! </td></tr></table>";
?>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>