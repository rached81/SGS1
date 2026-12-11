<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$codedp='';
$choix1='';
$choix2='';
if(isset($_POST['chercher']))
{
	$codedp=$_REQUEST["codedp"];
	$exedp=$_REQUEST["exe"];
	$datedp=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	if(empty($codedp)) 	
			$choix1="";
		else $choix1=" and dpcod =".$codedp;
		if(empty($datedp)) 	
			$choix2="";
		else $choix2=" and dpdat ='".$datedp."'";
}
?>
<head>
<title>Gestion des Demande de Prix (DP) Etrang&eacute;es </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DP ?');
 if(resultat==1)
 {
  window.location='supp_dpdam_etr.php?code='+code+'&exedp='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() {
window.location = 'ges_dpdam_etr.php';
}
function JSRetour() { 
window.location='ges_dp_etr.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Demande de Prix (DP) Etrang&eacute;es </p>
  <p>pour DAM (Sans Fiche) </p>
  </div></td>
</tr>
<tr><td>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_dpdam_etr.php" method="post">
	 <?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
	?>
	<input type="submit" name="ajout" value="Nouvelle DP"\>
	<?php }
	else
	{
	?>
	<input type="submit" name="ajout" value="Nouvelle DP" disabled="disabled"\>
	<?php }
	?>
	</form>
	</td>
	
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de Demande de Prix(DP) pour DAM
     
</span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Code DP :</span> </td>
			<td colspan="3"><input type="text" name="codedp" value="<?php echo $codedp;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
			<tr>
			  <td colspan="2"><p class="Libelle">Date DP :</p>			    </td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
			  <input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice :</span> </td>
			  <td colspan="2"><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			  </tr>
			<tr>
			  <td width="22%">&nbsp;</td>
			  <td width="25%" align="center"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td width="36%" align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"\></td>
			  <td width="17%"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"\></td>
			</tr>
			</table>
</form>
</table>
</td></tr></table>
<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
		$req="select * from dpdametre  where dpexe =".$exedp.$choix1.$choix2.' order by dpcod';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='15%'><span class=\"Libelle\">Num DP</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice</span></td>
			<td width='15%'><span class=\"Libelle\">Type</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type='Locale';
			else
			$type='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offdametre where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$type."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dpdam_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nboff==0)
				{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"maj_dpdam_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
				}
				else
				echo "<td>Supprimer</td><td>Modifier</td>";
			}
			//exercice clotur&eacute;
			else
			{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'>Modifier</td>";
			}
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type='Locale';
			else
			$type='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offdameetr where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$type."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dpdam_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nboff==0)
				{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"maj_dpdam_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
				}
				else
				echo "<td>Supprimer</td><td>Modifier</td>";
			}
			//exercice clotur&eacute;
			else
			{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'>Modifier</td>";
			}
			echo "</tr>";	
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste des Demandes vide ! </tr></table>';
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>