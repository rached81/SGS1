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
<body background="../images/sigle.gif">
<table align="center" width="40%"><tr><td colspan="2"> <div align="center" class="Titre_bleu">
  <p>Gestion des fournisseurs </p>
  <p>&nbsp;</p>
</div></td>
</tr>
 <tr><td>
 	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_frs.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
			if($nbajout==1)
			{
			?>
			<input type="submit" name="ajout" value="Nouveau Fournisseur"\>
			<?php }
			else
			{
			?>
				<input type="submit" name="ajout" value="Nouveau Fournisseur" disabled="disabled"\>
			<?php }
	}
	else
	{
	?>
	<input type="submit" name="ajout" value="Nouveau Fournisseur" disabled="disabled"\>
	<?php }
	?>
	</form>	</td>
	</tr>
	</table></td></tr>
	<tr><td><table align="center">
     <tr>
       <td>
	   <form name="domaine" action="ges_dom.php" method="post">
       <input type="submit" name="dom" value="Gestion domaine"\>
	   </form>
	   </td>
	   <td>
	   <form name="frs" action="ges_frs1.php" method="post">
       <input type="submit" name="frs" value="Liste des fournisseurs"\>
	   </form>
	   </td>
     </tr></table></td></tr>
   </table>
 <table align="center" width="50%">   
 <tr><td>
 	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
	<tr><td> 
<form name="recherche" action="" method="post">	
<table align="center" >
	<tr align="center"><td colspan="3" align="center"><span class="Titre_violet">Recherche des fournisseurs</span></td></tr>
	<tr>
	<td colspan="3">&nbsp;</td></tr>
	<tr>			
	<td width="43%"><span class="Libelle">Code:</span> </td>
	<td colspan="2"><input type="text" name="codfrs" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
	<tr>
	<td><span class="Libelle">Nom :</span></td>
	<td colspan="2"><input type="text" name="nomfrs" value=""\></td></tr>
	<tr>
	<td><span class="Libelle">Domaine :</span> </td>
	<td><select name="coddom"/> <option ></option>
	<?php $reqdom="select * from domaine where etatcod =1 order by domcod";
	//echo $reqdom;
	$curdom= odbc_exec($cnx,$reqdom );
	//$row_Recordset1 = odbc_fetch_row($curdom);
	while ( odbc_fetch_row($curdom)) 
	{
		$coddom1=odbc_result($curdom,1);
		$nomdom1=odbc_result($curdom,2);
		if($coddom1==$coddom)
		echo "<option value=\"{$coddom1}\" selected=\"selected\">".$coddom1." - ".$nomdom1."</option>";
		else
		echo "<option value=\"{$coddom1}\">".$coddom1." - ".$nomdom1."</option>";
	}
	?>	</td></tr>
	<table align="center">
	<tr align="center">
	<td colspan="2"><input type="submit" name="rechercher" value="Rechercher"\></td>
	<td colspan="2"><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
	</tr>
	</table>
	</table>
	</form></td></tr></table></td></tr></table>

<?php $back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	if(isset($_POST['rechercher']))
	{
	$nomfrs=$_POST["nomfrs"];
	$codfrs=$_POST["codfrs"];
	$coddom=$_POST["coddom"];
		if (empty($nomfrs) && empty($codfrs) && empty($coddom))
		{
		?>
			<script language="JavaScript">
			alert("Veuillez saisir le nom ou le code ou le domaine du fournisseur cherch&eacute; ");
			</script>
			<?php }
		else
		{
			if(empty($nomfrs)) 	
				$choix1="";
			else	
				$choix1=" and UPPER(frsnom) LIKE '%".strtoupper($nomfrs)."%' ";
			if(empty($codfrs))	
			$choix2=""; 
		else 	
			$choix2=" and frscod =".$codfrs;
		if(empty($coddom)) 
			$choix3="";
		else
		$choix3=" and frscod in (select frscod from frsdom where domcod =".$coddom.")";
		$req="select * from frs where etatcod=1 ".$choix1.$choix2.$choix3." order by frscod";
			// echo $req;
			$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr> <td width=\"100%\"><table>";
			echo"<tr>
			<td align=\"center\" width=\10%\"><span class=\"Libelle\">Code </span></td>
			<td width=\"45%\" align=\"center\"><span class=\"Libelle\">Raison sociale</span></td>
			<td width=\"15%\" align=\"center\"><span class=\"Libelle\">T&eacute;l&eacute;phone</span></td>
			<td width=\"15%\" align=\"center\"><span class=\"Libelle\">Fax</span></td>
			<td width=\"10%\" align=\"center\"><span class=\"Libelle\">Type</span></td>
			<td colspan=\"3\" width=\"15%\"></td>
				</tr>";
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$tel =odbc_result($cur,5);
			$fax =odbc_result($cur,6);
			$typ =odbc_result($cur,12);	
			if($typ==1)
			$type = 'Local';
			else
			$type = 'Etranger';			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$fax."</td><td>".$type."</td>";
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
				$fax =odbc_result($cur,6);
				$typ =odbc_result($cur,12);	
				if($typ==1)
				$type = 'Local';
				else
				$type = 'Etranger';
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$fax."</td><td>".$type."</td>";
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
		}
	}
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>