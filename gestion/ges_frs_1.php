<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
//verification des drois!!!
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20301";
//echo $req2;
$cur2= odbc_exec($cnx,$req2);
$nbajout=odbc_result($cur2,1);
//echo 'ajout'.$nbajout;

$req22="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20302";
//echo $req2;
$cur22= odbc_exec($cnx,$req22);
$nbmaj=odbc_result($cur22,1);
//echo 'ajout'.$nbajout;

?>
<head>
<title>Gestion des fournissuers</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer le Fournisseur  ?');
 if(resultat==1)
 {
  window.location='supp_frs.php?frscod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_frs.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="40%"><tr><td colspan="2"> <div align="center" class="Titre_bleu">
  <p>Gestion des fournisseurs </p>
  <p>&nbsp;</p>
</div></td>
</tr>
 <tr><td>
 	<table align="center">
	<tr>
	<td>
	</td>
	</tr>
	</table></td></tr>
	<tr><td></td></tr>
   </table>
 <table align="center" width="50%">   
 <tr><td>
 	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
	<tr><td> 
<form name="recherche" action="" method="post">
</form></td></tr></table></td></tr></table>

<?php $back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	
		$req="select * from frs where etatcod=1  order by frscod";
			// echo $req;
			$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr> <td width=\"100%\"><table>";
			echo"<tr><td align=\"center\" width=\10%\"><span class=\"Libelle\">Code </span></td><td width=\"45%\" align=\"center\"><span class=\"Libelle\">Raison sociale</span></td><td width=\"15%\" align=\"center\"><span class=\"Libelle\">Telephone</span></td><td width=\"10%\" align=\"center\"><span class=\"Libelle\">Type</span></td><td colspan=\"3\" width=\"15%\"></td> </tr>";
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$tel =odbc_result($cur,5);
			$typ =odbc_result($cur,12);	
			if($typ==1)
			$type = 'Local';
			else
			$type = 'Etranger';			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$type."</td>";
			echo" <td><a href=\"consul_frs.php?cod=".$cod."\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td>Supprimer</td>"; 
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbmaj==1)
				echo" <td><a href=\"maj_frs.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
				else
				echo" <td>Modifier</td>";
			}
			//exerciceclotur&eacute;
			else			
			echo" <td>Modifier</td>";
			echo "</tr>";
			while (odbc_fetch_row($cur))     
			{
				$cod =odbc_result($cur,1);
				$nom =odbc_result($cur,2);
				$tel =odbc_result($cur,5);
				$typ =odbc_result($cur,12);	
				if($typ==1)
				$type = 'Local';
				else
				$type = 'Etranger';
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$type."</td>";
				echo" <td><a href=\"consul_frs.php?cod=".$cod."\"><font size=\"2\">[Consulter]</font></a></td>";
				echo" <td>Supprimer</td>"; 
				//exercice non clotur&eacute;
				if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
				{
				if($nbmaj==1)
				echo" <td><a href=\"maj_frs.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
				else
				echo" <td>Modifier</td>";
			}
				//exerciceclotur&eacute;
				else			
				echo" <td>Modifier</td>";
				echo "</tr>";
			}
			echo"</table></td></tr></table>";
			}
			else
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Fournisseur inexistant ! </tr></table>";
			
		

?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>