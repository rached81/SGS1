<?php
$temps = microtime();
$temps = explode(' ', $temps);
$debut = $temps[1] + $temps[0];

include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$cherche=0;

//verification des drois!!!
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20101";
$cur2= odbc_exec($cnx,$req2);
$nbajout=odbc_result($cur2,1);

$req22="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20102";
$cur22= odbc_exec($cnx,$req22);
$nbmaj=odbc_result($cur22,1);

$req23="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20104";
$cur23= odbc_exec($cnx,$req23);
$nbcons=odbc_result($cur23,1);

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);

$prof=odbc_result($cur03,9);
 if ($prof==3) $mag1=' and artcod in(select artcod from artmag where MAGCOD = 4610) ';
 else
  	if ($prof==13) $mag1=' and artcod in(select artcod from artmag where MAGCOD <= 02) ';
  else
   	if ($prof==16) $mag1=' and artcod in(select artcod from artmag where MAGCOD = 4671) ';
  else
	if ($prof==20) $mag1=' and artcod in(select artcod from artmag where MAGCOD = 4671) ';
  else  
   $mag1=' ';

$nom='';
$code='';
$ref='';
if(isset($_POST['chercher']))
{
		$nom=$_POST["nom"];
		$code=$_POST["code"];
		$ref=$_POST["ref"];
		$cherche=1;
		if (empty($nom) && empty($code) && empty($ref))
		{
		$cherche=0;
		?>
			<script language="JavaScript">
				alert("Veuillez saisir le nom ou le code ou la r&eacute;f&eacute;rence de l'article cherch&eacute; ");
			</script>
			<?php }
		else
		{
			if(empty($nom)) 	
				$choix1="";
			else	
				$choix1=" and UPPER(artlib) LIKE '%".strtoupper($nom)."%' ";
			if(empty($code))	
				$choix2=""; 
			else 	
				$choix2=" and artcod =".$code;
			if(empty($ref)) 
				$choix3="";
			else
				$choix3=" and artcod in (select distinct(artcod) from refart where etatcod=1 and ref like'%".$ref."%')";
		}
}
?>
<head>
<title>Gestion Des Articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer l article ?');
 if(resultat==1)
 {
  window.location='supp_art.php?codart='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_art.php';
}
function JSRecherche() { 
window.location = 'cherche_av1.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des articles</div></td></tr>
</table>

<!-- les boutons -->
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr><td>
	<table align="center">
	<tr>
        <td>
        <form name="ajout" action="nouv_art.php" method="post">
		 <?php
		 if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
		{
			if($nbajout==1)
			{
		?>
        	<input type="submit" name="ajout" value="Nouvel article"\>
			 </form>
        </td>
        <td>
        <form name="ges_grp" action="ges_grp.php" method="post">
        <input type="submit" name="groupe" value="Gestion groupe"\>
        </form>
        </td>
		<?php }
			else
			{
			?>
			<input type="submit" name="ajout" value="Nouvel article" disabled="disabled"\>
			 </form>
        </td>
        <td>
        <form name="ges_grp" action="ges_grp.php" method="post">
        <input type="submit" name="groupe" value="Gestion groupe" disabled="disabled"\>
        </form>
        </td>
			<?php }
		}			
		else
		{
		?>
		<input type="submit" name="ajout" value="Nouvel article" disabled="disabled"\>
		 </form>
        </td>
        <td>
        <form name="ges_grp" action="ges_grp.php" method="post">
        <input type="submit" name="groupe" value="Gestion groupe" disabled="disabled"\>
        </form>
        </td>
		<?php }	?>
	</tr>
	</table>
	</td>
</tr>
<tr><td>
<!-- les boutons fin-->
<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td> 
		<form name="recherche" action="" method="post">	
		<table width="100%">
		<tr><td colspan="3" align="center"><span class="Titre_violet">Recherche d'article</span></td>
		</tr>
		<tr>
		<td colspan="3">&nbsp;</td>
		</tr>
		<tr>			
		<td width="43%"><span class="Libelle">Nom article :</span> </td>
		<td colspan="2"><input type="text" name="nom" value="<?php echo $nom;?>"\></td>
		</tr>
		<tr>
		  <td><span class="Libelle">Code article :</span></td>
		  <td colspan="2"><input type="text" name="code" value="<?php echo $code;?>" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
		  </tr>
		<tr>
		  <td><span class="Libelle">R&eacute;f&eacute;rence article :</span></td>
		  <td colspan="2"><input type="text" name="ref" value="<?php echo $ref;?>" maxlength="14"\></td>
		  </tr>
		<tr align="center">
			<td><input type="button" name="chercher_av" value="Rechercher Avanc&eacute;e" onClick="javascript:JSRecherche();"\></td>
			<td><input type="submit" name="chercher" value="Chercher"\></td>
			<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
		  </tr>
		</table>
		</form>
	</td>
</tr>
</table>
</td></tr>
</table>
</td></tr>
</table>
<?php 
	$back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	if($cherche>0)
	{
			$req="select * from art where ETATCOD <> 3 ".$choix1.$choix2.$choix3.$mag1." order by artcod";
			$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
				echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
				echo"<tr align='center'>
				<td width='10%'><span class=\"Libelle\">Code</span></td>
				<td width='5%'><span class=\"Libelle\">Cl&eacute;</span></td>
				<td width='18%'><span class=\"Libelle\">R&eacute;f&eacute;rence</span></td>
				<td width='45%'><span class=\"Libelle\">Nom</span></td>
				<td width='10%'><span class=\"Libelle\">Prix</span></td>
				<td width='10%'><span class=\"Libelle\">Date</span></td>
				<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
				<td width='9%'>&nbsp;</td></tr>";
				$cod =odbc_result($cur,1);
				$v2 =odbc_result($cur,21);
				//$dcr =odbc_result($cur,25);
				$v4 =odbc_result($cur,24);
				$artpuht= odbc_result($cur,13);
				$artdatepuht= odbc_result($cur,14);
				$a=substr($artdatepuht,0,4);
				$m=substr($artdatepuht,4,2);
				$j=substr($artdatepuht,6,2);
				$artdatepuht_fr=$j."/".$m."/".$a;
				// recherche de la reference 
				$reqnb="select count(*) from  refart where artcod=".$cod." and etatcod=1 and CONSTRUCT=1";
				$curnb=odbc_exec($cnx,$reqnb);
				$nbconst=odbc_result($curnb,1);
				//echo $nbconst;
				if ($nbconst==1)
				{
				$reqcherch="select const.constcod, const.constnom, refart.ref from const, refart where artcod=".$cod." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='v'";
				$curcher=odbc_exec($cnx,$reqcherch);
				$nomconst=odbc_result($curcher,2);
				$refconst=odbc_result($curcher,3);
				}
				else
				{
				$reqnb1="select count(*) from  refart where artcod=".$cod." and etatcod=1 and CONSTRUCT=0";
				$curnb1=odbc_exec($cnx,$reqnb1);
				$nbfabri=odbc_result($curnb1,1);
				//echo 'fab'.$nbfabri;
					if ($nbfabri==1)
					{
					$reqcherch1="select const.constcod, const.constnom, refart.ref from const, refart where artcod=".$cod." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='p'";
					$curcher1=odbc_exec($cnx,$reqcherch1);
					$nomfab=odbc_result($curcher1,2);
					$reffab=odbc_result($curcher1,3);
					}
				}
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$v2."</td><td>&nbsp;";
				if ($nbconst==1)
				echo $nomconst." : ".$refconst;
				else if ($nbfabri==1)
				echo $nomfab." : ".$reffab;
				echo "</td><td>".$v4."</td><td>".$artpuht.'</td><td>'.$artdatepuht_fr."</td>";
				if($nbcons==1)
				echo" <td align='center'><a href=\"consul_art.php?cod=".$cod."\"title=\"Consulter l'article\"><font size=\"2\">[Consulter]</font></a></td>";
				else
				echo" <td align='center'>Consulter</td>";
				echo" <td align='center'>Supprimer</td>"; 
				// exercice non clotur&eacute;
				if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
				{
					if($nbmaj==1)
					echo" <td align='center'><a href=\"maj_art.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
					else
					echo" <td align='center'>Modifier</td>";
				}
				//exercice clotur&eacute;
				else
				echo" <td align='center'>Modifier</td>";
				echo "</tr>";
				$i=1;
				while (odbc_fetch_row($cur))     
				{
					$i++;
					$cod =odbc_result($cur,1);
					$v2 =odbc_result($cur,21);
					//$dcr =odbc_result($cur,25);
					$v4 =odbc_result($cur,24);
					$artpuht= odbc_result($cur,13);
					$artdatepuht= odbc_result($cur,14);
					$a=substr($artdatepuht,0,4);
					$m=substr($artdatepuht,4,2);
					$j=substr($artdatepuht,6,2);
					
					$artdatepuht_fr=$j."/".$m."/".$a;
				// recherche de la reference 
				
				$reqnb="select count(*) from  refart where artcod=".$cod." and etatcod=1 and CONSTRUCT=1";
				$curnb=odbc_exec($cnx,$reqnb);
				$nbconst=odbc_result($curnb,1);
				if ($nbconst==1)
				{
				
				$reqcherch="select const.constcod, const.constnom, refart.ref from const, refart where artcod=".$cod." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='v'";
				$curcher=odbc_exec($cnx,$reqcherch);
				$nomconst=odbc_result($curcher,2);
				$refconst=odbc_result($curcher,3);
				
				}
				else
				{
				$reqnb1="select count(*) from  refart where artcod=".$cod." and etatcod=1 and CONSTRUCT=0";
				$curnb1=odbc_exec($cnx,$reqnb1);
				$nbfabri=odbc_result($curnb1,1);
				
					if ($nbfabri==1)
					{
					
					$reqcherch1="select const.constcod, const.constnom, refart.ref from const, refart where artcod=".$cod." and const.constcod= refart.constcod and refart.etatcod=1 and consttyp='p'";
					$curcher1=odbc_exec($cnx,$reqcherch1);
					$nomfab=odbc_result($curcher1,2);
					$reffab=odbc_result($curcher1,3);
					}
				}
				
					$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				//echo $j."/".$m."/".$a;
					echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$v2."</td><td>&nbsp;";
				if ($nbconst==1)
				echo $nomconst." : ".$refconst;
				else if ($nbfabri==1)
				echo $nomfab." : ".$reffab;
				
				echo "</td><td>".$v4."</td><td>".$artpuht.'</td><td>'.$artdatepuht_fr."</td>";
					if($nbcons==1)
					echo" <td align='center'><a href=\"consul_art.php?cod=".$cod."\"title=\"Consulter l'article\"><font size=\"2\">[Consulter]</font></a></td>";
					else
					echo" <td align='center'>Consulter</td>";
					echo" <td align='center'>Supprimer</td>"; 
					// exercice non clotur&eacute;
					if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
					{
						if($nbmaj==1)
						echo" <td align='center'><a href=\"maj_art.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
						else
						echo" <td align='center'>Modifier</td>";
					}
					//exercice clotur&eacute;
					else
					echo" <td align='center'>Modifier</td>";
					echo "</tr>";
				}
				echo"</table></td></tr></table>";
			}
			else
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Article inexistant ! </td></tr></table>";
		}
?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
<?php
$temps = microtime();
$temps = explode(' ', $temps);
$fin = $temps[1] + $temps[0];
echo 'Page ex&eacute;cut&eacute;e en '.round(($fin - $debut),3).' secondes.';
?>
</body>
</html>