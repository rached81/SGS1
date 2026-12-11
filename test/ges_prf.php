<?php //@session_start();
require("../verif1.php");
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
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer l article ?');
 if(resultat==1)
 {
  window.location='supp_prf.php?cod='+data;
 }
 else
 {
  alert('Suppression annulée !');
 }
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Gestion des profils </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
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
			<tr><td colspan="4" align="center"><span class="Style1">Recherche de profil </span></td>
			</tr>
			<tr>
			<td colspan="4" align="center">&nbsp;</td>
			</tr>
			<tr>
			<form name="recherche" action="" method="post">
			<td><span class="Style2">Nom :</span> </td>
			<td colspan="2"><input type="text" name="nomprf" value="<?php echo $nom1;?>"\>	</td>
			<td><input type="submit" name="chercher" value="Chercher"\></td>
			</form>
			</tr></table>
		</td>
	</tr>
	</table>
</td></tr>
</table>
</td></tr></table>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ; 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;  
                       
$bgcolor = $back_color4;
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
		//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
		$req="select * from profil where ETATCOD <> 3".$choix;
		//echo $req;
		$cur= odbc_exec($cnx,$req );
		//$row_Recordset1 = odbc_fetch_row($cur);
		if ( odbc_fetch_row($cur) != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\" ><tr> <td><table width=\"100%\">";
			echo"<tr><td width=\"20%\"><span class=\"Style2\">Code </span></td> <td><span class=\"Style2\">Nom</span></td> <td align=\"center\"><span class=\"Style2\">Date de création</span></td> </tr>";
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$dcr =odbc_result($cur,3);
			$a=substr($dcr,0,4);
			$m=substr($dcr,4,2);
			$j=substr($dcr,6,2);
			//echo $j."/".$m."/".$a;
			echo "<tr bgcolor=".$bgcolor."><td>".$cod."</td><td>".$nom."</td><td>".$j."/".$m."/".$a."</td>";
			echo" <td><a href=\"Javascript:Supprimer(".$cod.")\" title=\"Supprimer le profil\"><font size=\"2\">[Supprimer]</font></a></font></td>"; 
			echo" <td><a href=\"maj_prf.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></font>";
			echo "</td></tr>";
			while (odbc_fetch_row($cur))     
			{
				$i++;
				$cod =odbc_result($cur,1);
				$nom =odbc_result($cur,2);
				$dcr =odbc_result($cur,3);
				$a=substr($dcr,0,4);
				$m=substr($dcr,4,2);
				$j=substr($dcr,6,2);
			//echo $j."/".$m."/".$a;
				echo "<tr bgcolor=".$bgcolor."><td>".$cod."</td><td>".$nom."</td><td>".$j."/".$m."/".$a."</td>";
				echo" <td><a href=\"Javascript:Supprimer(".$cod.")\" title=\"Supprimer le profil\"><font size=\"2\">[Supprimer]</font></a></font></td>"; 
				echo" <td><a href=\"maj_prf.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></font>";
				echo "</td></tr>";
					
			}
			echo"</table></td></tr></table>";
		}
		else
		echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Profil inexistant ! </tr></table>";
		
	
}
			
?>
</font><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>