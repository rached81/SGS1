<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");

//droit de mettre à jour ou non
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60102";
$cur12= odbc_exec($cnx,$req12);
$nbmaj1=odbc_result($cur12,1);

//droit d'ajout de dapp
$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60101";
$cur11= odbc_exec($cnx,$req11);
$nbajou1=odbc_result($cur11,1);

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);

$prof=odbc_result($cur03,9);
 if ($prof==3) $mag1=' and magcod=4610 ';
 else
  if ($prof==13) $mag1=' and (magcod <= 02 ) ';
  else
   if ($prof==16) $mag1=' and (magcod = 4671 ) ';
   else
    if ($prof==2) $mag1=' and (magcod = 4610 ) and TACHACOD <> 2 ';
	else
    if ($prof==12) $mag1=' and (magcod <= 2 ) and TACHACOD <> 2 ';
	else
    if ($prof==7) $mag1=' and (magcod = 4610 ) and TACHACOD >= 2 ';
	else
    if ($prof==21) $mag1=' and (magcod <= 2 ) and TACHACOD >= 02 ';
	else
    $mag1=' ';

$codedap='';
$exedap=$_SESSION['exe'];
$choix1='';
$choix2='';

//echo 'cloture'.$_SESSION['cloture'];

?>
<head>
<title>Gestion des demandes d'approvisionnement (Dapp)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DApp ?');
 if(resultat==1)
 {
  window.location='supp_dap.php?code='+code+'&exedap='+exe;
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
window.location = 'ges_dap.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Titre_bleu">
	<p>Gestion des Demande d'Approvisionnement (DApp)</p>
	</div></td>
</tr>
</table>
<br>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr><td>
	<table height="50" align="center">
	<tr>
		<td>
		<form name="ajout" action="nouv_dap.php" method="post">
		<?php 	
		if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
		{
			if($nbajou1==1)
			{
					if ($_SESSION["exe"]==$exeacc) 
					{
					?>
					 <input type="submit" name="ajout" value="Nouvelle DApp"\>
					 <?php 
					}
			 else
			 {
			 ?>
			 <input type="submit" name="ajout" value="Nouvelle DApp" disabled="disabled"\>
			 <?php
			 }
		//---------------------------------------------

			}
			else
			{
			?>
			<input type="submit" name="ajout" value="Nouvelle DApp" disabled="disabled"\>
			<?php
			}
		}
		else
		{
		?>
		<input type="submit" name="ajout" value="Nouvelle DApp" disabled="disabled"\>
		<?php }	?>
		</form>
		</td>
	</tr>
	</table>
	</td>
</tr>

<tr><td><a name="Debut"></a>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche de DApp </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
			<td width="25%">&nbsp;<a href="#Fin"><img src="../images/icon_down.gif" border="0"></a></td>
			<td width="25%"><span class="Libelle">Num DApp :</span> </td>
			<td width="35%"><input type="text" name="codedap" value="<?php echo $codedap;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			<td width="15%">&nbsp;</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td><span class="Libelle">Date DApp :</span></td>
			<td><input type="text" name="d" readonly="readonly" size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			<td>&nbsp;</td>
			<input type="hidden" name="exedap" value="<?php echo $_SESSION['exe']?>"/>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td><span class="Libelle">Exercice :</span></td>
			<td><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			<td>&nbsp;</td>
		</tr>
		<tr align="center">
			<td>&nbsp;<img src='../images/dot_bleu.gif' border='0'/>&nbsp;<img src='../images/dot_vert.gif' border='0'/>&nbsp;<img src='../images/dot_jaune.gif' border='0'/>&nbsp;<img src='../images/dot_rouge.gif' border='0'/>&nbsp;</td>
			<td><input type="submit" name="chercher" value="Chercher"\></td>
			<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			<td>&nbsp;</td>
		</tr>
	</table>
	</form>
</table>
</td></tr></table>
<?php
if(isset($_POST['chercher']))
{
	$codedap=$_POST["codedap"];
	$datedap=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
//	$exedap=$_REQUEST["exe"];
		if(empty($codedap)) 	
			$choix1="";
		else $choix1=" and dapcod =".$codedap;
		if(empty($datedap)) 	
			$choix2="";
		else $choix2=" and dapdat ='".$datedap."'";
//}

$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;

		$req="select * from dape where dapexe =".$exedap.$choix1.$choix2.$mag1.' and ETBONCOD <> 99 order by dapcod DESC';
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
					<td width='15%'><span class=\"Libelle\">Num DApp</span></td>
					<td width='15%'><span class=\"Libelle\">Exercice</span></td>
					<td width='15%'><span class=\"Libelle\">Magasin</span></td>
					<td width='15%'><span class=\"Libelle\">Type</span></td>
					<td width='17%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
					<td width='10%'>&nbsp;</td>
					<td width='10%'>&nbsp;</td>
					<td width='10%'>&nbsp;</td>
				</tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,3);
			if($typ==1)
			$type='Locale';
			else if($typ==2)
			$type='Etranger';
			else if($typ==3)
			$type='Parallele';
			$mag =odbc_result($cur,11);
			$reqdp="select count(*) from dpdapp where dapexe =".$exe1.' and dapcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);
//--rectification---D
			$reqdpetr="select count(*) from dpdappetr where dapexe =".$exe1.' and dapcod='.$cod;
			$curdpetr= odbc_exec($cnx,$reqdpetr);
			$nbdpetr=odbc_result($curdpetr,1);
//--rectification---F
			$reqart="select count(*) from dapd where dapexe =".$exe1.' and dapcod='.$cod;
			$curart= odbc_exec($cnx,$reqart);
			$nbart=odbc_result($curart,1);

			$datedap =odbc_result($cur,8);
			$aa=substr($datedap,0,4);
			$mm=substr($datedap,4,2);
			$jj=substr($datedap,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>&nbsp;".$cod."</td><td align=\"center\">".$exe1."</td><td>";
			if ($mag==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($mag==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else if ($mag==4610)
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			else
			echo"<img src='../images/dot_rouge.gif' border='0'/>";
			
			echo"&nbsp;".$mag."</td><td>".$type."</td><td align=\"center\">".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Consulter la DApp\"><font size=\"2\">[Consulter]</font></a></td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbmaj1==1)
				{
					if($nbdp==0 and $nbdpetr==0) //rectication etranger//
					{
					echo" <td align='center'>Supprimer</td>"; 
					echo" <td align='center'><a href=\"maj_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Modifier la DApp\"><font size=\"2\">[Modifier]</font></a>";
					echo "</td>";
					}
					else
					{
					echo"<td align='center'>Supprimer</td><td align='center'>Modifier</td>";
					}
				}
				else
				echo"<td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}
			//exercice clotur&eacute;
			else
			{
			echo"<td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}

			if ($nbart==0) { ?>
			<td><img src="../images/info.png" border="0" alt="D App VIDE"></td><?php }
			else { ?>
			<td>&nbsp;</td>
			<?php }

			echo "</tr>";
// de 2 à n ligne ------
			while (odbc_fetch_row($cur))     
			{
			//$i++;
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,3);
			
			if($typ==1)
			$type='Locale';
			else if($typ==2)
			$type='Etranger';
			else if($typ==3)
			$type='Parallèle';
			$mag =odbc_result($cur,11);
			$reqdp="select count(*) from dpdapp where dapexe =".$exe1.' and dapcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);

//--rectification---D
			$reqdpetr="select count(*) from dpdappetr where dapexe =".$exe1.' and dapcod='.$cod;
			$curdpetr= odbc_exec($cnx,$reqdpetr);
			$nbdpetr=odbc_result($curdpetr,1);
//--rectification---F
			
			$reqart="select count(*) from dapd where dapexe =".$exe1.' and dapcod='.$cod;
			$curart= odbc_exec($cnx,$reqart);
			$nbart=odbc_result($curart,1);

			$datedap =odbc_result($cur,8);
			$aa=substr($datedap,0,4);
			$mm=substr($datedap,4,2);
			$jj=substr($datedap,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>&nbsp;".$cod."</td><td align=\"center\">".$exe1."</td><td>";
			if ($mag==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($mag==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else if ($mag==4610)
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			else
			echo"<img src='../images/dot_rouge.gif' border='0'/>";
			
			echo"&nbsp;".$mag."</td><td>".$type."</td><td align=\"center\">".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Consulter la DApp\"><font size=\"2\">[Consulter]</font></a></td>";
			
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbmaj1==1)
				{
					if($nbdp==0 and $nbdpetr==0) //rectication etranger//
					{
					echo" <td align='center'>Supprimer</td>"; 
					echo" <td align='center'><a href=\"maj_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Modifier la DApp\"><font size=\"2\">[Modifier]</font></a>";
					echo "</td>";
					}
					else
					{
					echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
					}
				}
				else
				echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}
			//exercice clotur&eacute;
			else
			{
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}

			if ($nbart==0) { ?>
			<td><img src="../images/info.png" border="0" alt="D App VIDE"></td><?php }
			else { ?>
			<td>&nbsp;</td>
			<?php }

			echo "</tr>";
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste de DApp vide ! </td></tr></table>';
}
?>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
<a name="Fin"></a><a href="#Debut"><img src="../images/icon_top.gif" border="0"></a>
</body>
</html>