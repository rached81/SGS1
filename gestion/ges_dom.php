<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$choix1='';
$choix2='';
$domnom='';
$domcod='';
if(isset($_POST['rechercher']))
	{
	$domnom=$_POST["domnom"];
	$domcod=$_POST["domcod"];
	
		if (empty($domnom) && empty($domcod))
		{
		?>
			<script language="JavaScript">
			alert("Veuillez saisir le nom ou le code du domaine cherch&eacute; ");
			</script>
			<?php }
		else
		{
			if(empty($domnom)) 	
				$choix1="";
			else	
				$choix1=" and domlib LIKE '%".$domnom."%' ";
			if(empty($domcod))	
			$choix2=""; 
		else 	
			$choix2=" and domcod =".$domcod;
		}
}
?>
<head>
<title>Gestion Domaines</title>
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
 resultat = confirm('Voulez-vous vraiment supprimer le Domaines ?');
 if(resultat==1)
 {
  window.location='supp_dom.php?domcod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_dom.php';
}
function JSRetour() { 
window.location = 'ges_frs.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="40%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des domaines</p>
  <p>&nbsp;</p>
</div></td>
</tr>
 <tr><td>
 	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_dom.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
	?>
	<input type="submit" name="ajout" value="Nouveau domaine"\>
	<?php }
	else
	{
	?>
	<input type="submit" name="ajout" value="Nouveau domaine" disabled="disabled"\>
	<?php }
	?>
	</form>	</td>
	</tr>
	</table>
	</td></tr></table>
   
  
<table border="1" align="center" cellpadding="1" cellspacing="0" width="50%" height="50%">
<tr><td width="100%">
<form name="recherche" action="" method="post">	
<table align="center">
	<tr align="center"><td colspan="3" align="center"><span class="Titre_violet">Recherche des domaines</span></td></tr>
	<tr>
	<td colspan="3">&nbsp;</td></tr>
	<tr>			
	<td width="43%"><span class="Libelle">Code:</span> </td>
	<td colspan="2"><input type="text" name="domcod" value="<?php echo $domcod;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
	<tr>
	<td><span class="Libelle">Nom :</span></td>
	<td colspan="2"><input type="text" name="domnom" value="<?php echo $domnom;?>"\></td></tr>
	
	<tr align="center">
	<td><input type="submit" name="rechercher" value="Rechercher"\></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
	 <td> <input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"\></td>
	
	</tr>
	</table>
	</form>
</td>
</tr>
</table>

<?php $back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	
		$req="select * from domaine where etatcod=1 ".$choix1.$choix2;
			// echo $req;
			$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
			echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="70%"><tr> <td width="100%"><table width="100%">';
			echo"<tr><td align=\"center\" width=\20%\"><span class=\"Libelle\">Code </span></td><td width=\"50%\" align=\"center\"><span class=\"Libelle\">Nom</span></td><td width=\"30%\"></td> </tr>";
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td>";
			echo" <td>Supprimer</td>"; 
			
			///exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			echo" <td><a href=\"maj_dom.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
			
			//exercice clotur&eacute;
			else
			echo" <td>[Modifier</td>";
			echo "</tr>";
			while (odbc_fetch_row($cur))     
			{
				
				$cod =odbc_result($cur,1);
				$nom =odbc_result($cur,2);
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td>";
				echo" <td>Supprimer</td>"; 
				///exercice non clotur&eacute;
				if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
				echo" <td><a href=\"maj_dom.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
				
				//exercice clotur&eacute;
				else
				echo" <td>[Modifier</td>";
				echo "</td></tr>";
			}
			echo"</table></td></tr></table>";
			}
			else
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\"><tr><td align=\"center\">Domaine inexistant ! </tr></table>";
			
	?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>