<?php require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

?>
<head>
<title>Gestion des Demande d'Achat de Mat&eacute;riel (DAM)</title>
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
 resultat = confirm('Voulez-vous vraiment supprimer cette DAM ?');
 if(resultat==1)
 {
  window.location='supp_dam.php?code='+code+'&exedam='+exe;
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
window.location = 'ges_dam.php';
}

</script>
</head>
<body  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Demande d'Achat de Mat&eacute;riel (DAM)</p>
  </div></td>
</tr>
<tr><td>
<table width="36%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<input type="button" name="ajout" value="Nouvelle DAM" onClick="javascript:window.location = './ges_dam_v2.php?itr=0&code=0&exedam=<?php echo $_SESSION['exe'] ?>'">
	</form>
	</td>
	<td>
	<form name="recep" action="recep_dam.php" method="post">
	<input type="submit" name="recep" value="Reception DAM" disabled="disabled"\>
	</form>
	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de DAM </span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td width="39%"><span class="Libelle">Code DAM :</span> </td>
			<td width="61%" colspan="2"><input type="text" name="code" size="10" maxlength="8" value="" \>		
				</td></tr>
			<tr>
			
			  <td><span class="Libelle">Date DAM :</span></td>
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
		<p>
  <?php 

$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor=0;
if(isset($_POST["chercher"]))
{
	
//echo 'test';
	$code=$_POST["code"];
	$datedam= substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$exe1=$_REQUEST["exe"];
	/*if ((empty($code)) && (empty($datedam)))
	{
	?>
	//alert("Veuillez saisir le code ou la date de la DAM cherch&eacute;e ");
		</script>
	    <?php }
	else
	{*/
			if(empty($code)) 	
			$choix1="";
		else $choix1=" and damcod =".$code;
			if(empty($datedam)) 	
			$choix2="";
		else $choix2=" and damdat ='".$datedam."'";
		$nbdp=0;
		$req="select * from dame where damexe =".$exe1.$choix1.$choix2;
		//echo $req;
		$cur = odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td width=\"100%\"><table border=0 width=\"100%\">";
			echo"<tr align='center'>
			<td width='15%'><span class=\"Libelle\">Code</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice</span></td>
			<td width='20%'><span class=\"Libelle\">Service demandeur</span></td>
			<td width='20%'><span class=\"Libelle\">Date de cr&eacute;ation</span></td>
			<td width='10%'>&nbsp;</td><td width='10%'>&nbsp;</td>
			<td width='10%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$datedam =odbc_result($cur,7);
			$srv =odbc_result($cur,9);
			$aa=substr($datedam,0,4);
			$mm=substr($datedam,4,2);
			$jj=substr($datedam,6,2);
			
			$reqdp="select count(*) from dpdam where damexe =".$exe1.' and damcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$srv."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dam.php?code=".$cod."&exedam=".$exe1."\"title=\"Consulter la DAM\"><font size=\"2\">[Consulter]</font></a></td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbdp==0)
				{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"ges_dam_v2.php?itr=0&code=".$cod."&exedam=".$exe1."\"title=\"Modifier la DAM\"><font size=\"2\">[Modifier]</font></a>";
				echo "</td>";
				}
				else
				{
				echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
				}
			}
			//exercice clotur&eacute;
			else
			{
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}
			echo "</tr>";
			while (odbc_fetch_row($cur))     
			{
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$datedam =odbc_result($cur,7);
			$srv =odbc_result($cur,9);
			$aa=substr($datedam,0,4);
			$mm=substr($datedam,4,2);
			$jj=substr($datedam,6,2);
			
			$reqdp="select count(*) from dpdapp where dapexe =".$exe1.' and dapcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$srv."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dam.php?code=".$cod."&exedam=".$exe1."\"title=\"Consulter la DAM\"><font size=\"2\">[Consulter]</font></a></td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbdp==0)
				{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"ges_dam_v2.php?itr=0&code=".$cod."&exedam=".$exe1."\"title=\"Modifier la DAM\"><font size=\"2\">[Modifier]</font></a>";
				echo "</td>";
				}
				else
				{
				echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
				}
			}
			//exercice clotur&eacute;
			else
			{
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}
			echo "</tr>";
			}
			echo'</table></td></tr></table>';
		}
		
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">DAM inexistante ! </tr></table>';
		
	//}
}
			
?>
  </font></p>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>