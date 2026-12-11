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
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce bon ?');
 if(resultat==1)
 {
  window.location='supp_bon_cons.php?code='+code+'&exe='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function Calandrier()	
	{
	window.open('../Calandrier/calandrier.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=1,width=520,height=180,left=350,top=250');
	}
	function JSAnnuler() { 
window.location = 'ges_bon_cons.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.png">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion de bon de consommation normale</p>
  </div></td>
</tr>
<tr>
  <td><BR><table width="36%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_bon_cons.php" method="post">
	<input type="submit" name="ajout" value="Nouvelle bon_cons"\>
	</form>
	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Style1">Recherche de bon_cons</span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td width="39%"><span class="Libelle">boncod :</span> </td>
			<td width="61%" colspan="2"><input type="text" name="d2"  size="10"/>
			  <input type="hidden" value="<?php echo $_SESSION['becod']?>" name="becod" size="10" maxlength="8"  disabled="disabled"\></td>
		</tr>
			<tr>
			
			  <td><span class="Libelle">Date bon_cons:</span></td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
			<input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td><span class="Libelle">Exercice :</span></td>
			  <td><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			  </tr>
			<tr>
			  <td align="right"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			  </tr>
			</table>
</form>
</table>
</td></tr></table>
<script language="JavaScript">
		<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST["chercher"]))
{
	$becod=$_POST["becod"];
	$bedcr= substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$beexe=$_REQUEST["exe"];
	if ((empty($becode)) || (empty($bedcr)))
	{
	?>alert("Veuillez saisir le code ou la date de be_sf cherch&eacute;e ");
		</script>
	    <?php }
	else
	{
			if(empty($becod)) 	
			$choix1="";
		else $choix1=" and becod =".$becod;
			if(empty($bedcr)) 	
			$choix2="";
		else $choix2=" and bedcr ='".$bedcr."'";
		
		$req="select * from bee where beexe =".$beexe.$choix1.$choix2;
		$cur = odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='15%'><span class=\"Libelle\">Code</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,4);
			$bedcr =odbc_result($cur,3);
			$aa=substr($datedam,0,4);
			$mm=substr($datedam,4,2);
			$jj=substr($datedam,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_be_sf.php?code=".$cod."\"title=\"Consulter le be_sf\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'><a href=\"Javascript:Supprimer(".$cod.",exe=".$exe.")\" title=\"Supprimer le be_sf\"><font size=\"2\">[Supprimer]</font></a></td>"; 
			echo" <td align='center'><a href=\"maj_be_sf.php?code=".$cod."\"title=\"Modifier le be_sf\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td></tr>";
			while (odbc_fetch_row($cur))     
			{
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,3);
			$bedcr =odbc_result($cur,3);
			$aa=substr($datedam,0,4);
			$mm=substr($datedam,4,2);
			$jj=substr($datedam,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_be_sf.php?code=".$cod."\"title=\"Consulter be_sf\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'><a href=\"Javascript:Supprimer(".$cod.")\" title=\"Supprimer le be_sf\"><font size=\"2\">[Supprimer]</font></a></td>"; 
			echo" <td align='center'><a href=\"maj_be_sf.php?code=".$cod."\"title=\"Modifierle be_sf\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td></tr>";
			}
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">bon inexistant ! </tr></table>';
		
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