<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");

$tabexe=array(2000,2001,2002,2003,2004,2005,2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022,  2023, 2024, 2025, 2026);

$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =605022";
//echo $req2;
$cur12= odbc_exec($cnx,$req12);
$nbmaj2=odbc_result($cur12,1);

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =605012";
//echo $req2;
$cur11= odbc_exec($cnx,$req11);
$nbmaj1=odbc_result($cur11,1);

$req13="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =605013";
//echo $req2;
$cur13= odbc_exec($cnx,$req13);
$nbsupp=odbc_result($cur13,1);

$req14="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =605023";
//echo $req2;
$cur14= odbc_exec($cnx,$req14);
$nbsupp1=odbc_result($cur14,1);



?>
<head>
<title>Gestion des Offres des fournisseurs</title>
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
 resultat = confirm('Voulez-vous vraiment supprimer cette offre ?');
 if(resultat==1)
 {
  window.location='supp_off.php?code='+code+'&exeoff='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function Supprimer1(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette offre ?');
 if(resultat==1)
 {
  window.location='supp_off_etr.php?code='+code+'&exeoff='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function JSAnnuler() { 
window.location = 'ges_off.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Offres des fournisseurs</p>
  </div></td>
</tr>
<tr><td>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="ges_off_loc.php" method="post">
	  <input type="submit" name="ajout" value="Offres locaux"\>
	</form>
	</td>
	<td>
	<form name="ajout" action="ges_off_etr.php" method="post">
	  <input type="submit" name="ajout" value="Offres Etrangers"\>
	</form>
	</td>
	<td>
	<form name="offdam" action="ges_offdam.php" method="post">
		<input type="submit" name="ges" value="Offres pour DAM (Sans fiche)"/>
	</form></td>
	<td>
	<form name="offdam_etr" action="ges_offdam_etr.php" method="post">
		<input type="submit" name="ges" value="Offres pour DAM Etranger (Sans fiche)"/>
	</form></td>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche d'offres fournisseur </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Code offre :</span> </td>
			<td colspan="3"><input type="text" name="codeoff" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
			<tr>
			  <td colspan="2"><p class="Libelle">Date offre :</p>			    </td>
			  <td><input type="text" name="d" readonly="readonly" size="10"/>
			    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
			  <input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice offre:</span> </td>
			  <td colspan="2"><select name="exeoff">
             <?php $i=0; 
			 $lengthArray = count($tabexe);
			for($i=0; $i<=$lengthArray; $i++)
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
			  <td colspan="2"><span class="Libelle">Code DP :</span></td>
			  <td colspan="2"><input type="text" name="codedp" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice DP:</span> </td>
			  <td colspan="2">
			  <select name="exedp"><option> </option>
			<?php $i=0;
			for($i=0; $i<=$lengthArray; $i++)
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

<div onClick="Javascript:devise();">devisse</div>

<script language="javascript">
function devise() 
{
	window.open('liste_devise.php','Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=600,height=550,left=400,top=50');
}
</script>

<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$codeoff=$_POST["codeoff"];
	$exeoff=$_POST["exeoff"];
	$dateoff=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$codedp=$_POST["codedp"];
	$exedp=$_POST["exedp"];
	
	/*if ((empty($codedp)) && (empty($exedp)) && (empty($codeoff)) && (empty($dateoff)) && (empty($exeoff)))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez saisir le code ou la date ou l'exercice de l'offre cherch&eacute; ");
		</script>
		<?php }
	else
	{*/
		if(empty($codedp)) 	
			$choix1="";
		else $choix1=" and dpcod =".$codedp;
		/*if(empty($exedp)) 	
			$choix2="";
		else $choix2=" and dpexe =".$exedp;*/
		if(empty($codeoff)) 	
			$choix3="";
		else $choix3=" and offcod =".$codeoff;
		if(empty($dateoff)) 	
			$choix4="";
		else $choix4=" and offexe =".$dateoff;
		?>
		<br><table align="center" width="70%" border=0 ><tr><td><span class="Libelle">Offres Locales</span></td></tr></table>
		<?php 
		$req="select * from offe  where dpexe =".$exedp.$choix1.$choix3.$choix4.' order by offcod';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='08%'><span class=\"Libelle\">Code</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice</span></td>
			<td width='15%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='08%'><span class=\"Libelle\">Code DP</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice DP</span></td>
			<td width='50%'><span class=\"Libelle\">Fournisseur</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,5);
			$dateoff =odbc_result($cur,6);
			$aa=substr($dateoff,0,4);
			$mm=substr($dateoff,4,2);
			$jj=substr($dateoff,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			//si tc valid&eacute; => impossible de modifier ou de supprimer l'offre
			$reqdp="select * from  dpe where dpexe =".$exedp1."  and dpcod=".$coddp;
			$curdp= odbc_exec($cnx,$reqdp);
			$tcvalide =odbc_result($curdp,13);
			///////////////////
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_off.php?code=".$cod."&exeoff=".$exe1."\"title=\"Consulter l'offre\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsupp==01)
				{
					if ($tcvalide==0)
					echo' <td align="center"><a href="Javascript:Supprimer('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer			</a></td>';
					else
					echo" <td align='center'>Supprimer</td>";
				}
				else
				echo" <td align='center'>Supprimer</td>";
				if($nbmaj1==01)
				{
					if ($tcvalide==0)
					echo" <td align='center'><a href=\"maj_off.php?code=".$cod."&exeoff=".$exe1."\"title=\"Modifier l'offre\"><font size=\"2\">[Modifier]</font></a></td>";
					else
					echo" <td align='center'>Modifier</td>";
				}
				else
				echo" <td align='center'>Modifier</td>";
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
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,5);
			$dateoff =odbc_result($cur,6);
			$aa=substr($dateoff,0,4);
			$mm=substr($dateoff,4,2);
			$jj=substr($dateoff,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			//si tc valid&eacute; => impossible de modifier ou de supprimer l'offre
			$reqdp="select * from dpe  where dpexe =".$exedp1."  and dpcod=".$coddp;
			$curdp= odbc_exec($cnx,$reqdp);
			$tcvalide =odbc_result($curdp,13);
			///////////////////
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_off.php?code=".$cod."&exeoff=".$exe1."\"title=\"Consulter l'offre\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsupp==01)
				{
					if ($tcvalide==0)
					echo' <td align="center"><a href="Javascript:Supprimer('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer			</a></td>';
					else
					echo" <td align='center'>Supprimer</td>";
				}
				else
				echo" <td align='center'>Supprimer</td>";
				if($nbmaj1==01)
				{
					if ($tcvalide==0)
					echo" <td align='center'><a href=\"maj_off.php?code=".$cod."&exeoff=".$exe1."\"title=\"Modifier l'offre\"><font size=\"2\">[Modifier]</font></a></td>";
					else
					echo" <td align='center'>Modifier</td>";
				}
				else
				echo" <td align='center'>Modifier</td>";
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
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center"> liste des Offres vide! </tr></table>';
		
	//}
	?>
<br><table align="center" width="70%" border=0 ><tr><td><span class="Libelle">Offres &eacute;trangers</span></td></tr></table>
<?php
	
	$req="select * from offetre  where dpexe =".$exedp.$choix1.$choix3.$choix4.' order by offcod';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='08%'><span class=\"Libelle\">Code</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice</span></td>
			<td width='15%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='08%'><span class=\"Libelle\">Code DP</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice DP</span></td>
			<td width='50%'><span class=\"Libelle\">Fournisseur</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,5);
			$dateoff =odbc_result($cur,6);
			$aa=substr($dateoff,0,4);
			$mm=substr($dateoff,4,2);
			$jj=substr($dateoff,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			//si tc valid&eacute; => impossible de modifier ou de supprimer l'offre
			$reqdp="select * from  dpetre where dpexe =".$exedp1."  and dpcod=".$coddp;
			$curdp= odbc_exec($cnx,$reqdp);
			$tcvalide =odbc_result($curdp,13);
			///////////////////
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_off_etr.php?code=".$cod."&exeoff=".$exe1."\"title=\"Consulter l'offre\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsupp1==01)
				{
					if ($tcvalide==0)
					echo' <td align="center"><a href="Javascript:Supprimer1('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer			</a></td>';
					else
					echo" <td align='center'>Supprimer</td>";
				}
				else
				echo" <td align='center'>Supprimer</td>";

				if($nbmaj2==01)
				{
					if ($tcvalide==0)
					echo'<td align="center"><a href="maj_off_etr.php?code='.$cod.'&exeoff='.$exe1.'"title="Modifier loffre"><font size="2">[Modifier]</font></a></td>';
					else
					echo'<td align="center">Modifier</td>';
				}
				else
				echo"<td align='center'>Modifier</td>";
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
			$coddp =odbc_result($cur,3);
			$exedp1 =odbc_result($cur,4);
			$frs =odbc_result($cur,5);
			$dateoff =odbc_result($cur,6);
			$aa=substr($dateoff,0,4);
			$mm=substr($dateoff,4,2);
			$jj=substr($dateoff,6,2);
			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$frsnom =odbc_result($curfrs,2);
			//si tc valid&eacute; => impossible de modifier ou de supprimer l'offre
			$reqdp="select * from dpetre  where dpexe =".$exedp1."  and dpcod=".$coddp;
			$curdp= odbc_exec($cnx,$reqdp);
			$tcvalide =odbc_result($curdp,13);
			///////////////////
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$coddp."</td><td>".$exedp1."</td><td>".$frsnom."</td>";
			echo" <td align='center'><a href=\"consul_off_etr.php?code=".$cod."&exeoff=".$exe1."\"title=\"Consulter l'offre\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsupp1==01)
				{
					if ($tcvalide==0)
					echo' <td align="center"><a href="Javascript:Supprimer1('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer			</a></td>';
					else
					echo" <td align='center'>Supprimer</td>";
				}
				else
				echo" <td align='center'>Supprimer</td>";

				if($nbmaj2==01)
				{
					if ($tcvalide==0)
					echo'<td align="center"><a href="maj_off_etr.php?code='.$cod.'&exeoff='.$exe1.'"title="Modifier loffre"><font size="2">[Modifier]</font></a></td>';
					else
					echo'<td align="center">Modifier</td>';
				}
				else
				echo"<td align='center'>Modifier</td>";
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
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center"> liste des Offres vide! </tr></table>';
		
	//}
}
			
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>