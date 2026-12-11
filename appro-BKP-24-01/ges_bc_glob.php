<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");

$tabexe=array(2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022,2023,2024,2025);

//ordre de livraison locaux
$req1="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60701";
$cur1= odbc_exec($cnx,$req1);
$nbordre=odbc_result($cur1,1);

//ordre de livraison etranger
$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60703";
$cur11= odbc_exec($cnx,$req11);
$nbordreetr=odbc_result($cur11,1);

?>
<head>
<title>Gestion des Bon de Commandes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() { 
window.location = 'ges_bc.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Gestion des Bon de Commandes</p><br></div></td></tr>
</table>
<!--<tr><td>-->
<table align="center">
	<tr>
	<td>
	<form name="ajout" action="ges_bc_cont_loc.php" method="post">
	<?php if($nbordre==1)
	{
	?>
	<input type="submit" name="bcmarche" value="Ordre de Livraison / BC pour March&eacute; Locaux"\>
	<?php 
	}

	?>
	</form>
	</td>
	
	<td>
	<form name="ajout" action="ges_bc_cont_etr.php" method="post">
	<?php if($nbordreetr==1)
	{
	?>
	<input type="submit" name="bcmarche" value="Ordre de Livraison / BC pour March&eacute; Etranger"\>
	<?php 
	}

	?>
	</form>
	</td>
	</tr>
	</table>
</td>
</tr>
<tr><td>

<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
 <tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche des Bons de Commandes </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Code DP :</span> </td>
			<td colspan="3"><input type="text" name="codedp" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
		<tr>
		  <td colspan="2"><p class="Libelle">Date DP :</p></td>
		  <td><input type="text" name="d" readonly="readonly" size="10"/>
			    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			  
		</tr>
		<tr>
		  <td colspan="2"><span class="Libelle">Exercice DP:</span><input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/></td>
		  <td colspan="2"><select name="exedp">
             <?php $i=0;
			for($i=0; $i<=count($tabexe); $i++)//15
			{						
			if($_SESSION['exe'] == $tabexe[$i])
			{
				echo " <option value=\"{$tabexe[$i]}\" selected=\"selected\">$tabexe[$i]</option>";
			}
			else
			if($tabexe[$i] <= $exeacc)
				echo " <option value=\"{$tabexe[$i]}\">$tabexe[$i]</option>";			
			}
			?>
              </select></td>
			  </tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Code BC :</span></td>
			  <td colspan="2"><input type="text" name="codebc" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice BC:</span> </td>
			  <td colspan="2">
			  <select name="exebc"><option> </option>
			<?php $i=0;
			for($i=0; $i<=count($tabexe); $i++)//15
			{	
			if($_SESSION['exe'] == $tabexe[$i])
			{
				echo " <option value=\"{$tabexe[$i]}\" selected=\"selected\">$tabexe[$i]</option>";
			}
			else	
			if($tabexe[$i] <= $exeacc)				
			echo " <option value=\"{$tabexe[$i]}\">$tabexe[$i]</option>";			
			}
			?>
	</select>			  </td>
			</tr>
			<tr>
			  <td width="22%">&nbsp;</td>
			  <td width="25%" align="center"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td width="36%" align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"\></td>
			  <td width="17%">&nbsp;</td>
			</tr>
			</table>
</form>
</table>
</td></tr></table>

<?php
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$datedp=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);

	$codedp=$_POST["codedp"];
	$exedp=$_POST["exedp"];
	$codebc=$_POST["codebc"];
	$exebc=$_POST["exebc"];
	
		if(empty($codedp)) 	
			$choix1="";
		else $choix1=" and dpcod =".$codedp;
		/*if(empty($exedp)) 	
			$choix2="";
		else $choix2=" and dpexe =".$exedp;*/
		if(empty($codebc)) 	
			$choix3="";
		else $choix3=" and bccod =".$codebc;
		if(empty($exebc)) 	
			$choix4="";
		else $choix4=" and bcexe =".$exebc;

		$req="select * from bce  where dpexe =".$exedp.$choix1.$choix3.$choix4.' and etatcod <> 2 and etatcod <> 6 order by bccod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo "<p>Locaux</p>";
			echo "<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo "<tr align='center'>
			<td width='08%'><span class=\"Libelle\">Code BC</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice BC</span></td>
			<td width='15%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='08%'><span class=\"Libelle\">Code DP</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice DP</span></td>
			<td width='08%'><span class=\"Libelle\">Magasin</span></td>
			<td width='50%'><span class=\"Libelle\">Fournisseur</span></td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
				</tr>";
			$cod =odbc_result($cur,1);
			$exebc =odbc_result($cur,2);
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,9);
			$datebc =odbc_result($cur,6);
			$aa=substr($datebc,0,4);
			$mm=substr($datebc,4,2);
			$jj=substr($datebc,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			$reqmag="select dape.dapcod, dape.dapexe, dape.magcod from dape, dpdapp where dpdapp.dpcod =".$coddp." and dpdapp.dpexe=".$exedp1." and dape.dapcod=dpdapp.dapcod and dape.dapexe=dpdapp.dapexe";
			$curmag=odbc_exec($cnx,$reqmag);
			$dapcod=odbc_result($curmag,1);
			$exedap=odbc_result($curmag,2);
			$magcod=odbc_result($curmag,3);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exebc."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$magcod."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_bc.php?code=".$cod."&exebc=".$exebc."\"title=\"Consulter le BC\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exebc =odbc_result($cur,2);
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,9);
			$datebc =odbc_result($cur,6);
			$aa=substr($datebc,0,4);
			$mm=substr($datebc,4,2);
			$jj=substr($datebc,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			
			$reqmag="select dape.dapcod, dape.dapexe, dape.magcod from dape, dpdapp where dpdapp.dpcod =".$coddp." and dpdapp.dpexe=".$exedp1." and dape.dapcod=dpdapp.dapcod and dape.dapexe=dpdapp.dapexe";
			$curmag=odbc_exec($cnx,$reqmag);
			$dapcod=odbc_result($curmag,1);
			$exedap=odbc_result($curmag,2);
			$magcod=odbc_result($curmag,3);
			
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exebc."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$magcod."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_bc.php?code=".$cod."&exebc=".$exebc."\"title=\"Consulter le BC\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			echo "</tr>";	
			}
			echo "</table>";
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center"> Liste des Bons de Commande locaux vide ! </tr></table>';
		
		echo "</table>";
	//}
	//etranger
	
	$req="select * from bcetre  where dpexe =".$exedp.$choix1.$choix3.$choix4.' and etatcod <> 2 and etatcod <> 6 order by bccod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo "<p>Etranger</p>";
			echo "<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo "<tr align='center'>
			<td width='08%'><span class=\"Libelle\">Code BC</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice BC</span></td>
			<td width='15%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='08%'><span class=\"Libelle\">Code DP</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice DP</span></td>
			<td width='08%'><span class=\"Libelle\">Magasin</span></td>
			<td width='50%'><span class=\"Libelle\">Fournisseur</span></td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
				</tr>";
			$cod =odbc_result($cur,1);
			$exebc =odbc_result($cur,2);
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,9);
			$datebc =odbc_result($cur,6);
			$aa=substr($datebc,0,4);
			$mm=substr($datebc,4,2);
			$jj=substr($datebc,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			
			
			$reqmag="select dape.dapcod, dape.dapexe, dape.magcod from dape, dpdappetr where dpdappetr.dpcod =".$coddp." and dpdappetr.dpexe=".$exedp1." and dape.dapcod=dpdappetr.dapcod and dape.dapexe=dpdappetr.dapexe";
			$curmag=odbc_exec($cnx,$reqmag);
			$dapcod=odbc_result($curmag,1);
			$exedap=odbc_result($curmag,2);
			$magcod=odbc_result($curmag,3);
			
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exebc."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$magcod."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_bc_etr.php?code=".$cod."&exebc=".$exebc."\"title=\"Consulter le BC\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exebc =odbc_result($cur,2);
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,9);
			$datebc =odbc_result($cur,6);
			$aa=substr($datebc,0,4);
			$mm=substr($datebc,4,2);
			$jj=substr($datebc,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			
			
			$reqmag="select dape.dapcod, dape.dapexe, dape.magcod from dape, dpdappetr where dpdappetr.dpcod =".$coddp." and dpdappetr.dpexe=".$exedp1." and dape.dapcod=dpdappetr.dapcod and dape.dapexe=dpdappetr.dapexe";
			$curmag=odbc_exec($cnx,$reqmag);
			$dapcod=odbc_result($curmag,1);
			$exedap=odbc_result($curmag,2);
			$magcod=odbc_result($curmag,3);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exebc."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$magcod."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_bc_etr.php?code=".$cod."&exebc=".$exebc."\"title=\"Consulter le BC\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			echo "</tr>";	
			}
			echo "</table>";
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center"> Liste des Bons de Commande etrangers vide ! </tr></table>';
		
	//}
}
			echo "</table>";
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>