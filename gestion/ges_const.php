<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
?>
<head>
<title>Gestion des Constructeurs</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer le constructeur  ?');
 if(resultat==1)
 {
  window.location='supp_const.php?constcod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_const.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="40%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des constructeurs</div></td></tr>
</table>
<br>
<table align="center">
<tr><td>
<form name="ajout" action="nouv_const.php" method="post">
 <?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
{
?>
<input type="submit" name="ajout" value="Nouveau Constructeur"\>
<?php }
else
{
?>
<input type="submit" name="ajout" value="Nouveau Constructeur" disabled="disabled"\>
<?php }
?>
</form></td></tr>
</table>
<br>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="40%">
<tr><td width="100%" align="center"><table>
<form name="recherche" action="" method="post">	
<tr align="center"><td colspan="3" align="center"><span class="Titre_violet">Recherche des Constructeurs</span></td></tr>
<tr><td colspan="3">&nbsp;</td></tr>
<tr>			
<td width="43%"><span class="Libelle">Code:</span> </td>
<td colspan="2"><input type="text" name="codconst" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
<tr>
<td><span class="Libelle">Nom :</span></td>
<td colspan="2"><input type="text" name="nomconst" value=""\></td></tr>
<table align="center">
<tr align="center">
<td colspan="2"><input type="submit" name="rechercher" value="Rechercher"\></td>
<td colspan="2"><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
</tr>
</table>
</form>
</table>
</td>
</tr>
</table>
<br>
<?php
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
	if(isset($_POST['rechercher']))
	{
	$nomconst=$_POST["nomconst"];
	$codconst=$_POST["codconst"];
	//$coddom=$_POST["coddom"];
		if (empty($nomconst) && empty($codconst))
		{
		?>
		<script language="JavaScript">
			alert("Veuillez saisir le nom ou le code du constructeur  cherch&eacute; ");
		</script>
  <?php }
		else
		{
			if(empty($nomconst)) 	
				$choix1="";
			else	
				$choix1=" and UPPER(constnom) LIKE '%".strtoupper($nomconst)."%' ";
			if(empty($codconst))	
			$choix2=""; 
		else 	
			$choix2=" and constcod =".$codconst;
		$req="select * from const where etatcod=1 ".$choix1.$choix2;
			// echo $req;
			$cur= odbc_exec($cnx,$req );
			//$nb=odbc_num_rows($cur);
			//echo $nb;
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr> <td width=\"100%\"><table>";
			echo"<tr><td align=\"center\" width=\10%\"><span class=\"Libelle\">Code </span></td><td width=\"40%\" align=\"center\"><span class=\"Libelle\">Nom</span></td><td width=\"30%\" align=\"center\"><span class=\"Libelle\">Type</span></td>&nbsp;<td width=\"20%\"></td> </tr>";
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$typ =odbc_result($cur,8);
			if ($typ=='p') $nomtyp="Fabriquant Pièce";
			else $nomtyp="Constructeur v&eacute;hicule";
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$nomtyp."</td>";
			echo" <td>Supprimer</td>"; 
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
			echo" <td><a href=\"maj_const.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
			}
			//exercice clotur&eacute;
			else
			{
			echo" <td>Modifier</td>";
			}
			echo "</tr>";
			$i=0;
			while (odbc_fetch_row($cur))     
			{
				$i++;
				$cod =odbc_result($cur,1);
				$nom =odbc_result($cur,2);
				$typ =odbc_result($cur,8);
			if ($typ=='p') $nomtyp="Fabriquant Pièce";
			else $nomtyp="Constructeur v&eacute;hicule";
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$nomtyp."</td>";
				echo" <td>Supprimer</td>"; 
				if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
				{
				echo" <td><a href=\"maj_const.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
				}
				//exercice clotur&eacute;
				else
				{
				echo" <td>Modifier</td>";
				}
				echo "</tr>";
			}
			echo"</table></td></tr></table>";
			}
			else
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Constructeur inexistant !</td></tr></table>";
		}
	}
?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>