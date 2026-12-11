<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
?>
<head>
<title>Gestion Article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer l article ?');
 if(resultat==1)
 {
  window.location='supp_art.php?codart='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des articles</p>
  </div></td>
</tr>
<tr><td>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
        <td>
        <form name="ajout" action="nouv_art.php" method="post">
        <input type="submit" name="ajout" value="Nouvel article"\>
        </form>
        </td>
        <td>
        <form name="ges_grp" action="ges_grp.php" method="post">
        <input type="submit" name="Famille" value="Gestion Famille"\>
        </form>
        </td>
	</tr>
	</table>
	</td>
</tr>
<tr><td>
	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
	<tr><td> 
			<form name="recherche" action="" method="post">	
			<table width="100%">
			<tr><td colspan="3" align="center"><span class="Style1">Recherche d'article </span></td>
			</tr>
			<tr>
			<td colspan="3">&nbsp;</td>
			</tr>
			<tr>			
			<td width="43%"><span class="Libelle">Nom article :</span> </td>
			<td colspan="2"><input type="text" name="nom"\></td>
			</tr>
			<tr>
			  <td><span class="Libelle">Code article :</span></td>
			  <td colspan="2"><input type="text" name="code" \></td>
			</tr>
			<tr>
			  <td><span class="Libelle">R&eacute;f&eacute;rence article :</span></td>
			  <td colspan="2"><input type="text" name="ref"\></td>
			  </tr>
			<tr>
			  <td>&nbsp;</td>
		<td><input type="submit" name="chercher" value="Chercher"\></td>
		<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			  </tr>
			</table>
			</form>
		</td>
	</tr>
	</table>
</td></tr>
</table>
</td></tr>
</table>
<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$nom=$_POST["nom"];
	$code=$_POST["code"];
	$ref=$_POST["ref"];
	if (empty($nom) && empty($code) && empty($ref))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez saisir le nom ou le code ou la r&eacute;f&eacute;rence de l'article cherch&eacute; ");
		</script>
		<?php }
	else
	{
		if(empty($nom)) 	
			$choix1="";
		else	
			$choix1=" and asflib LIKE '%".$nom."%' ";
		if(empty($code))	
			$choix2=""; 
		else 	
			$choix2=" and asfcod =".$code;
		if(empty($ref)) 
			$choix3="";
		else
			$choix3=" and asfref like '%".$ref."%' ";
	
		$req="select * from artsf where etatcod <> 3 ".$choix1.$choix2.$choix3;
	
		$cur = odbc_exec($cnx,$req);
		
		if( odbc_fetch_row($cur)!= null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='10%'><span class=\"Libelle\">Code</span></td>
			<td width='5%'><span class=\"Libelle\">nom</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='42%'><span class=\"Libelle\">R&eacute;f&eacute;rence</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod = odbc_result($cur,1);
			$v2 = odbc_result($cur,2);
			$dcr = odbc_result($cur,6);
			$v4 = odbc_result($cur,9);
			$a = substr($dcr,0,4);
			$m = substr($dcr,4,2);
			$j = substr($dcr,6,2);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$v2."</td><td>".$j."/".$m."/".$a."</td><td>".$v4."</td>";
			echo" <td align='center'><a href=\"consul_art.php?cod=".$cod."\"title=\"Consulter l'article\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td>"; 
			echo" <td align='center'><a href=\"maj_art.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td></tr>";
			while (odbc_fetch_row($cur))     
			{
				$i++;
				$cod =odbc_result($cur,1);
				$v2 =odbc_result($cur,2);
				$dcr =odbc_result($cur,6);
				$v4 =odbc_result($cur,9);
				$a=substr($dcr,0,4);
				$m=substr($dcr,4,2);
				$j=substr($dcr,6,2);
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			//echo $j."/".$m."/".$a;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$v2."</td><td>".$j."/".$m."/".$a."</td><td>".$v4."</td>";
				echo" <td align='center'><a href=\"consul_art.php?cod=".$cod."\"title=\"Consulter l'article\"><font size=\"2\">[Consulter]</font></a></td>";
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"maj_art.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a>";
				echo "</td></tr>";
					
			}
			echo"</table></td></tr></table>";
		}
		else
		echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Article inexistant ! </tr></table>";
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