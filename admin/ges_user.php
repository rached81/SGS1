<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$log='';
?><head>
<title>Gestion Utilisateur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->

<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet utilisateur ?');
 if(resultat==1)
 {
  window.location='supp_user.php?log='+data;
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
	<tr><td><div align="center" class="Titre_bleu"><p>Gestion des utilisateurs</p></div></td></tr>
</table>
<br>
<table width="50%" align="center" cellpadding="0" cellspacing="0" border="0">
	<tr align="center">
		<td>
			<form name="ajout" action="nouv_user.php" method="post">
				<input type="submit" name="ajout" value="Nouveau utilisateur"\>
			</form>
		</td>
	</tr>
	<tr><td>
		<table align="center" cellpadding="1" cellspacing="0" width="100%" height="40%" border="1">
		<tr><td align="center"> 	
				<table width="100%">
				<tr>
					<td colspan="4" align="center"><span class="Titre_violet">Recherche d' utilisateur</span></td>
				</tr>
				<tr align="center">
					<form name="recherche" action="" method="post">
					<td><span class="Libelle">Login :</span></td>
					<td><input type="text" name="log" value="<?php echo $log;?>"\></td>
					<td><input type="submit" name="chercher" value="Chercher"\></td>
					</form>
				</tr>
				</table>
		</td></tr>
		</table>
	</td></tr>
</table>
<?php 
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;  
$back_color3= "#E1E1E1" ;                        
$bgcolor = $back_color2;

if(isset($_POST['chercher']))
{
	$log=$_REQUEST["log"];
	if (empty($log))
	{
		$choix="";			
	}
	else
	{
		$choix=" and utilog LIKE '%".$log."%'";	
	}
		$req="select * from util where UTINOM <>'' and ETATCOD = 1  ".$choix." order by utilog";
		$cur= odbc_exec($cnx,$req );
		//$row_Recordset1 = odbc_fetch_row($cur);
		if ( odbc_fetch_row($cur) != null ) 
		{
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr><td width=\"100%\"><table width=\"100%\">";
			echo"<tr><td><span class=\"Libelle\">Login </span></td> <td><span class=\"Libelle\">Nom</span></td> <td><span class=\"Libelle\">Pr&eacute;nom</span></td> <td align=\"center\"><span class=\"Libelle\">Date de cr&eacute;ation</span></td><td align=\"center\"><span class=\"Libelle\" width=\"30%\">Service</span></td> <td><span class=\"Libelle\">Profil</span></td></tr>";
			$log =odbc_result($cur,1);
			$pwd =odbc_result($cur,2);
			$nom =odbc_result($cur,3);
			$prenom =odbc_result($cur,4);
			$dcr =odbc_result($cur,5);
			$srv =odbc_result($cur,8);
			$prf =odbc_result($cur,9);
			$a=substr($dcr,0,4);
			$m=substr($dcr,4,2);
			$j=substr($dcr,6,2);
			// les services
			$req1="select * from sutil where suticod = ".$srv;
			$cur1= odbc_exec($cnx,$req1 );
			if ( odbc_fetch_row($cur1) != null )
			{
				$srvnom =odbc_result($cur1,2);
			}
			// les profils
			$req2="select * from profil where profcod = ".$prf;
			$cur2= odbc_exec($cnx,$req2 );
			if ( odbc_fetch_row($cur2) != null )
			{
				$prfnom =odbc_result($cur2,2);
			}
			echo "<tr bgcolor=".$bgcolor."><td>".$log."</td><td>".$nom."</td><td>".$prenom."</td><td>".$j."/".$m."/".$a."</td><td>".$srvnom."</td><td>".$prfnom."</td>";
			echo" <td><a href=\"Javascript:Supprimer('".$log."')\" title=\"Supprimer l'utilisateur\"><font size=\"2\">[Supprimer]</font></a></td>"; 
			echo" <td><a href=\"maj_user.php?log=".$log."\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td></tr>";
			
			while (odbc_fetch_row($cur))     
			{
			$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
			$log =odbc_result($cur,1);
			$pwd =odbc_result($cur,2);
			$nom =odbc_result($cur,3);
			$prenom =odbc_result($cur,4);
			$dcr =odbc_result($cur,5);
			$srv1 =odbc_result($cur,8);
			$prf =odbc_result($cur,9);
			$a=substr($dcr,0,4);
			$m=substr($dcr,4,2);
			$j=substr($dcr,6,2);
			// les services
			$srvnom1='';
			$req11="select * from sutil where suticod = ".$srv1;
			$cur11= odbc_exec($cnx,$req11 );
			if ( odbc_fetch_row($cur11) != null )
			{
				$srvnom1 =odbc_result($cur11,2);
			}
			// les profils
			$req2="select * from profil where profcod = ".$prf;
			$cur2= odbc_exec($cnx,$req2 );
			if ( odbc_fetch_row($cur2) != null )
			{
				$prfnom =odbc_result($cur2,2);
			}
			echo "<tr  bgcolor=".$bgcolor."><td>".$log."</td><td>".$nom."</td><td>".$prenom."</td><td>".$j."/".$m."/".$a."</td><td>".$srvnom1."</td><td>".$prfnom."</td>";
			echo" <td><a href=\"Javascript:Supprimer('".$log."')\" title=\"Supprimer l'utilisateur\"><font size=\"2\">[Supprimer]</font></a></td>"; 
			echo" <td><a href=\"maj_user.php?log=".$log."\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td></tr>";
			}
			echo"</table></td></tr></table>";
		}
		else
		echo'<br><table align="center" width="50%" cellpadding="1" cellspacing="0" border="1"><tr><td>utilisateur inexistant ! </td></tr></table>';
}
?>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>