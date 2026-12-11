<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

$exeacc=date("Y");
$exedp=$_SESSION["exe"];

// le type de la DP locale 
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =604012";
$cur12= odbc_exec($cnx,$req12);
$nbmaj1=odbc_result($cur12,1);

$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =604022";
$cur12= odbc_exec($cnx,$req12);
$nbmaj2=odbc_result($cur12,1);

$req13="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =604023";
$cur13= odbc_exec($cnx,$req13);
$nbsuup=odbc_result($cur13,1);

$req14="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =604013";
$cur14= odbc_exec($cnx,$req14);
$nbsuup1=odbc_result($cur14,1);

$codedp='';
$choix1="";
$choix2="";
$choix3="";

?>
<head>
<title>Gestion des Demande de Prix (DP)</title>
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
  window.location='supp_dp.php?code='+code+'&exedp='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function Supprimer1(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_etr.php?code='+code+'&exedp='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function JSAnnuler() {
window.location = 'ges_dp.php';
}

function JSEtranger(){
window.location = 'ges_dp.php?type=02';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
<tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Demande de Prix (DP)
</p>
  </div></td>
</tr>
</table>
<br>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr><td>
	<table align="center" width="100%">
	<tr align="center">
<?php if ($_SESSION["exe"] == $exeacc) { ?>
		<td><form name="dploc" action="ges_dp_loc.php" method="post">
			<input type="submit" name="ges" value="DP Locale"/>
		</form></td>
		<td><form name="dpdam" action="ges_dpdam.php" method="post">
		<input type="submit" name="ges" value="DP pour DAM (Sans fiche)" />
		</form></td>
		<td><form name="dpetr" action="ges_dp_etr.php" method="post">
		<input type="submit" name="ges" value="DP Etranger"/>
			</form></td>
<?php } else { ?>
		<td><form name="dpdam" action="ges_dpdam.php" method="post">
		<input type="submit" name="ges" value="DP pour DAM (Sans fiche)" />
		</form></td>
<?php } ?>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de Demande de Prix (DP)</span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Code DP :</span> </td>
			<td colspan="3"><input type="text" name="codedp" value="<?php echo $codedp;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
<tr>
	<td colspan="2"><span class="Libelle">Code DApp :</span> </td>
	<td colspan="3"><input type="text" name="codedapp" value="<?php // echo $codedapp;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
</tr>
			<tr>
			  <td colspan="2"><p class="Libelle">Date DP :</p></td>
			  <td colspan="2">
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			 </tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice :</span> </td>
			  <td colspan="2"><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			</tr>
			<tr>
			  <td width="25%">&nbsp;<a href="#Etranger"><img src="../images/icon_down.gif" border="0"></a>&nbsp;<img src='../images/dot_bleu.gif' border='0'/>&nbsp;<img src='../images/dot_vert.gif' border='0'/>&nbsp;<img src='../images/dot_jaune.gif' border='0'/>&nbsp;<a href="#Fin"><img src="../images/icon_down.gif" border="0"></a></td>
			  <td width="25%" align="center"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td width="25%" align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"\></td>
			  <td width="25%">&nbsp;</td>
			</tr>
			</table>
</form>
</table>
</td></tr></table>
<a name="Debut"></a>
<br>
<?php 
if(isset($_POST['chercher']))
{
	$codedapp=$_REQUEST["codedapp"];
	$choix3= $codedapp;

	$codedp=$_REQUEST["codedp"];
	$datedp=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	if(empty($codedp)) 	
		$choix1="";
	else $choix1=" and dpcod =".$codedp;
		if(empty($datedp)) 	
		$choix2="";
		else $choix2=" and dpdat ='".$datedp."'";
//}
?>
<table align="center" width="70%" border=0 ><tr><td><span class=\"Libelle\">Demande de Prix (DP) Locales</span></td></tr></table>

<?php 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
///--------
if ($choix3!="")
{
$req_listdapp="select * from dpdapp where dpexe =".$_SESSION['exe'].' and dapcod='.$codedapp." order by DAPCOD";
$res_listdapp= odbc_exec($cnx,$req_listdapp);

$row_listdapp = odbc_fetch_row($res_listdapp);
		if ( $row_listdapp != null ) 
		{
$req_listdapp1="select * from dpdapp where dpexe =".$_SESSION['exe'].' and dapcod='.$codedapp." order by DAPCOD";
$res_listdapp1= odbc_exec($cnx,$req_listdapp1);

echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"85%\" ><tr><td>";
echo "<table border=0><tr>";
echo "		<td width='8%'><span class=\"Libelle\">Num DP</span></td>
			<td width='8%'><span class=\"Libelle\">Exercice</span></td>
			<td width='40%'><span class=\"Libelle\">Liste DAPP</span></td>
			<td width='10%'><span class=\"Libelle\">Magasin</span></td>
			<td width='10%'><span class=\"Libelle\">Type</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='8%'><span class=\"Libelle\">Bon de Commande</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>";
echo "</tr>";

			while (odbc_fetch_row($res_listdapp1))
			{
				$coddp =odbc_result($res_listdapp1,1);
				$exedap =odbc_result($res_listdapp1,4);
	//			echo "----".$coddp;
$req="select * from dpe  where dpcod =".$coddp.' and dpexe='.$_SESSION["exe"].' order by dpcod';
$cur= odbc_exec($cnx,$req);
//echo $req; 
//- deb contenu
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type1='Locale';
			else
			$type1='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offe where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			
			// Verifier s il existe des bons de commande ou non 
			$reqbc="select count(*) from bce where dpexe =".$exe1.' and dpcod='.$cod." and ETATCOD <> 6";
			$curbc= odbc_exec($cnx,$reqbc);
			$nbbc=odbc_result($curbc,1);
			
			if ($nbbc==0) $nbbc1='BC inexistants';
			else $nbbc1='BC cr&eacute;es';
			
			//liste des dapp 
			$reqdap="select * from dpdapp where dpexe =".$exe1.' and dpcod='.$cod." order by DAPCOD";
			$curdap= odbc_exec($cnx,$reqdap);
			$lstdap="";
			while (odbc_fetch_row($curdap))
			{
				$coddap =odbc_result($curdap,3);
				$exedap =odbc_result($curdap,4);
				$lstdap=$lstdap.$coddap.'/'.$exedap.' ; ';
				
			}
			//
			$reqdap1="select * from dape where dapexe =".$exedap.' and dapcod='.$coddap;
			//echo $reqdap1;
			$curdap1= odbc_exec($cnx,$reqdap1);
			$magdap=odbc_result($curdap1,11);
			
			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$lstdap."</td><td>";
			if ($magdap==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($magdap==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			
			echo"&nbsp;".$magdap."</td><td>".$type1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td align='center'>".$nbbc1."</td>";
			echo" <td align='center'><a href=\"consul_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsuup1==1)
				echo' <td align="center"><a href="Javascript:Supprimer('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer</td>';
				else
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj1==01)
				{
					if($nboff==0)
					{
					
					echo" <td align='center'><a href=\"maj_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
					echo" <td align='center'><a href=\"elar_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Elargir la DP\"><font size=\"2\">[Elargir]</font></a></td>";
					}
					else
					echo "<td>Modifier</td><td>Elargir</td>";
				}
				else
				echo "<td>Modifier</td><td>Elargir</td>";
			}

			echo" <td align='center'><a href=\"val_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Valoriser la DP\"><font size=\"2\">[Valoriser]</font></a></td>";

//- fin contenu
			}
echo "</table></td></tr></table>";
		}
		else
		{
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Pas de resultat pour cette recherche ! </tr></table>';
		}
}
///--------
else
{
$req="select * from dpe  where dpexe =".$exedp.$choix1.$choix2.' order by dpcod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"85%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='8%'><span class=\"Libelle\">Num DP</span></td>
			<td width='8%'><span class=\"Libelle\">Exercice</span></td>
			<td width='40%'><span class=\"Libelle\">Liste DAPP</span></td>
			<td width='10%'><span class=\"Libelle\">Magasin</span></td>
			<td width='10%'><span class=\"Libelle\">Type</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='8%'><span class=\"Libelle\">Bon de Commande</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type1='Locale';
			else
			$type1='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offe where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			
			// Verifier s il existe des bons de commande ou non 
			$reqbc="select count(*) from bce where dpexe =".$exe1.' and dpcod='.$cod." and ETATCOD <> 6";
			$curbc= odbc_exec($cnx,$reqbc);
			$nbbc=odbc_result($curbc,1);
			
			if ($nbbc==0) $nbbc1='BC inexistants';
			else $nbbc1='BC cr&eacute;es';
			
			//liste des dapp 
			$reqdap="select * from dpdapp where dpexe =".$exe1.' and dpcod='.$cod." order by DAPCOD";
			$curdap= odbc_exec($cnx,$reqdap);
			$lstdap="";
			while (odbc_fetch_row($curdap))
			{
				$coddap =odbc_result($curdap,3);
				$exedap =odbc_result($curdap,4);
				$lstdap=$lstdap.$coddap.'/'.$exedap.' ; ';
				
			}
			//
			$reqdap1="select * from dape where dapexe =".$exedap.' and dapcod='.$coddap;
			//echo $reqdap1;
			$curdap1= odbc_exec($cnx,$reqdap1);
			$magdap=odbc_result($curdap1,11);
			
			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$lstdap."</td><td>";
			if ($magdap==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($magdap==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			
			echo"&nbsp;".$magdap."</td><td>".$type1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td align='center'>".$nbbc1."</td>";
			echo" <td align='center'><a href=\"consul_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsuup1==1)
				echo' <td align="center"><a href="Javascript:Supprimer('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer</td>';
				else
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj1==01)
				{
					if($nboff==0)
					{
					
					echo" <td align='center'><a href=\"maj_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
					echo" <td align='center'><a href=\"elar_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Elargir la DP\"><font size=\"2\">[Elargir]</font></a></td>";
					}
					else
					echo "<td>Modifier</td><td>Elargir</td>";
				}
				else
				echo "<td>Modifier</td><td>Elargir</td>";
			}
			//exercice clotur&eacute;
			else
			{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'>Modifier</td>";
				echo" <td align='center'>Elargir</td>";
			}
			echo" <td align='center'><a href=\"val_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Valoriser la DP\"><font size=\"2\">[Valoriser]</font></a></td>";
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type1='Locale';
			else
			$type1='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offe where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			// Verifier s il existe des bons de commande ou non 
			$reqbc="select count(*) from bce where dpexe =".$exe1.' and dpcod='.$cod." and ETATCOD <> 6";
			$curbc= odbc_exec($cnx,$reqbc);
			$nbbc=odbc_result($curbc,1);
			
			if ($nbbc==0) $nbbc1='BC inexistants';
			else $nbbc1='BC cr&eacute;es';
			
			//liste des dapp 
			$reqdap="select * from dpdapp where dpexe =".$exe1.' and dpcod='.$cod." order by DAPCOD";
			$curdap= odbc_exec($cnx,$reqdap);
			$lstdap="";
			while (odbc_fetch_row($curdap))
			{
				$coddap =odbc_result($curdap,3);
				$exedap =odbc_result($curdap,4);
				$lstdap=$lstdap.$coddap.'/'.$exedap.' ; ';
				
			}
			//
			
			$reqdap1="select * from dape where dapexe =".$exedap.' and dapcod='.$coddap;
			$curdap1= odbc_exec($cnx,$reqdap1);
			$magdap=odbc_result($curdap1,11);
			
			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$lstdap."</td><td>";
			if ($magdap==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($magdap==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			
			echo"&nbsp;".$magdap."</td><td>".$type1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td align='center'>".$nbbc1."</td>";
			echo" <td align='center'><a href=\"consul_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsuup1==1)
				echo' <td align="center"><a href="Javascript:Supprimer('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer</td>';
				else
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj1==01)
				{
					if($nboff==0)
					{
					
					echo" <td align='center'><a href=\"maj_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
					echo" <td align='center'><a href=\"elar_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Elargir la DP\"><font size=\"2\">[Elargir]</font></a></td>";
					}
					else
					echo "<td>Modifier</td><td>Elargir</td>";
				}
				else
				echo "<td>Modifier</td><td>Elargir</td>";
			}
			//exercice clotur&eacute;
			else
			{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'>Modifier</td>";
				echo" <td align='center'>Elargir</td>";
			}
			echo" <td align='center'><a href=\"val_dp.php?code=".$cod."&exedp=".$exe1."\"title=\"Valoriser la DP\"><font size=\"2\">[Valoriser]</font></a></td>";
			echo "</tr>";	
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste des Demandes vide ! </tr></table>';
} ?>
<a name="Etranger"></a>
<br>
<a href="#Debut"><img src="../images/icon_top.gif" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="#Fin"><img src="../images/icon_down.gif" border="0"></a>
<table align="center" width="70%" border=0 ><tr><td><span class=\"Libelle\">Demande de Prix (DP) Etranger</span></td></tr></table>
<?php
///--------
if ($choix3!="")
{
$req_listdapp="select * from dpdappETR where dpexe =".$_SESSION['exe'].' and dapcod='.$codedapp." order by DAPCOD";
$res_listdapp= odbc_exec($cnx,$req_listdapp);

$row_listdapp = odbc_fetch_row($res_listdapp);
		if ( $row_listdapp != null ) 
		{
$req_listdapp1="select * from dpdappETR where dpexe =".$_SESSION['exe'].' and dapcod='.$codedapp." order by DAPCOD";
$res_listdapp1= odbc_exec($cnx,$req_listdapp1);

echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"85%\" ><tr><td>";
echo "<table border=0><tr>";
echo "		<td width='8%'><span class=\"Libelle\">Num DP</span></td>
			<td width='8%'><span class=\"Libelle\">Exercice</span></td>
			<td width='40%'><span class=\"Libelle\">Liste DAPP</span></td>
			<td width='10%'><span class=\"Libelle\">Magasin</span></td>
			<td width='10%'><span class=\"Libelle\">Type</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='8%'><span class=\"Libelle\">Bon de Commande</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>";
echo "</tr>";

			while (odbc_fetch_row($res_listdapp1))
			{
				$coddp =odbc_result($res_listdapp1,1);
				$exedap =odbc_result($res_listdapp1,4);
	//			echo "----".$coddp;
$req="select * from dpETRe  where dpcod =".$coddp.' and dpexe='.$_SESSION["exe"].' order by dpcod';
$cur= odbc_exec($cnx,$req);
//echo $req; 
//- deb contenu
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type1='Locale';
			else
			$type1='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offETRe where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			// Verifier s il existe des bons de commande ou non 
			$reqbc="select count(*) from bcetre where dpexe =".$exe1.' and dpcod='.$cod." and ETATCOD <> 6";
			$curbc= odbc_exec($cnx,$reqbc);
			$nbbc=odbc_result($curbc,1);
			
			if ($nbbc==0) $nbbc1='BC inexistants';
			else $nbbc1='BC cr&eacute;es';
			
			//liste des dapp 
			$reqdap="select * from dpdappETR where dpexe =".$exe1.' and dpcod='.$cod." order by DAPCOD";
			$curdap= odbc_exec($cnx,$reqdap);
			$lstdap="";
			while (odbc_fetch_row($curdap))
			{
				$coddap =odbc_result($curdap,3);
				$exedap =odbc_result($curdap,4);
				$lstdap=$lstdap.$coddap.'/'.$exedap.' ; ';
				
			}
			//
			$reqdap1="select * from dape where dapexe =".$exedap.' and dapcod='.$coddap;
			//echo $reqdap1;
			$curdap1= odbc_exec($cnx,$reqdap1);
			$magdap=odbc_result($curdap1,11);
			
			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$lstdap."</td><td>";
			if ($magdap==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($magdap==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			
			echo"&nbsp;".$magdap."</td><td>".$type1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td align='center'>".$nbbc1."</td>";
			echo" <td align='center'><a href=\"consul_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsuup1==1)
				echo' <td align="center"><a href="Javascript:Supprimer1('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer</td>';
				else
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj1==01)
				{
					if($nboff==0)
					{
					
					echo" <td align='center'><a href=\"maj_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
					echo" <td align='center'><a href=\"elar_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Elargir la DP\"><font size=\"2\">[Elargir]</font></a></td>";
					}
					else
					echo "<td>Modifier</td><td>Elargir</td>";
				}
				else
				echo "<td>Modifier</td><td>Elargir</td>";
			}

			echo" <td align='center'><a href=\"val_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Valoriser la DP\"><font size=\"2\">[Valoriser]</font></a></td>";

//- fin contenu
			}
echo "</table></td></tr></table>";
		}
		else
		{
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Pas de resultat pour cette recherche ! </tr></table>';
		}
}
///----
else
{
$req="select * from dpetre  where dpexe =".$exedp.$choix1.$choix2.' order by dpcod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"85%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='8%'><span class=\"Libelle\">Num DP</span></td>
			<td width='8%'><span class=\"Libelle\">Exercice</span></td>
			<td width='40%'><span class=\"Libelle\">Liste DAPP</span></td>
			<td width='10%'><span class=\"Libelle\">Magasin</span></td>
			<td width='10%'><span class=\"Libelle\">Type</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='8%'><span class=\"Libelle\">Bon de Commande</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type1='Locale';
			else
			$type1='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offetre where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			// Verifier s il existe des bons de commande ou non 
			$reqbc="select count(*) from bcetre where dpexe =".$exe1.' and dpcod='.$cod." and ETATCOD <> 6";
			$curbc= odbc_exec($cnx,$reqbc);
			$nbbc=odbc_result($curbc,1);
			
			if ($nbbc==0) $nbbc1='BC inexistants';
			else $nbbc1='BC cr&eacute;es';
			
			//liste des dapp 
			$reqdap="select * from dpdappetr where dpexe =".$exe1.' and dpcod='.$cod." order by DAPCOD";
			$curdap= odbc_exec($cnx,$reqdap);
			$lstdap="";
			
			while (odbc_fetch_row($curdap))
			{
				$coddap =odbc_result($curdap,3);
				$exedap =odbc_result($curdap,4);
				$lstdap=$lstdap.$coddap.'/'.$exedap.' ; ';
				
				
			}
			//
			$reqdap1="select * from dape where dapexe =".$exedap.' and dapcod='.$coddap;
			//echo $reqdap1;
			$curdap1= odbc_exec($cnx,$reqdap1);
			$magdap=odbc_result($curdap1,11);		

			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$lstdap."</td><td>";
			if ($magdap==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($magdap==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			
			echo"&nbsp;".$magdap."</td><td>".$type1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td align='center'>".$nbbc1."</td>";
			echo" <td align='center'><a href=\"consul_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsuup==1)
				echo' <td align="center"><a href="Javascript:Supprimer1('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer</td>';
				else
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj2==01)
				{
					if($nboff==0)
					{
					 
					echo" <td align='center'><a href=\"maj_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
					echo" <td align='center'><a href=\"elar_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Elargir la DP\"><font size=\"2\">[Elargir]</font></a></td>";
					}
					else
					echo "<td>Modifier</td><td>Elargir</td>";
				}
				else
					echo "<td>Modifier</td><td>Elargir</td>";
			}
			//exercice clotur&eacute;
			else
			{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'>Modifier</td>";
				echo" <td align='center'>Elargir</td>";
			}
			echo" <td align='center'><a href=\"val_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Valoriser la DP\"><font size=\"2\">[Valoriser]</font></a></td>";
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,9);
			if($typ==1)
			$type1='Locale';
			else
			$type1='Etranger';
			//verification nb offres re&ccedil;ue
			$reqoff="select count(*) from offetre where dpexe =".$exe1.' and dpcod='.$cod;
			$curoff= odbc_exec($cnx,$reqoff);
			$nboff=odbc_result($curoff,1);
			
			// Verifier s il existe des bons de commande ou non 
			$reqbc="select count(*) from bcetre where dpexe =".$exe1.' and dpcod='.$cod." and ETATCOD <> 6";
			$curbc= odbc_exec($cnx,$reqbc);
			$nbbc=odbc_result($curbc,1);
			
			if ($nbbc==0) $nbbc1='BC inexistants';
			else $nbbc1='BC cr&eacute;es';
			
			//liste des dapp 
			$reqdap="select * from dpdappetr where dpexe =".$exe1.' and dpcod='.$cod." order by DAPCOD";
			$curdap= odbc_exec($cnx,$reqdap);
			$lstdap="";
			while (odbc_fetch_row($curdap))
			{
				$coddap =odbc_result($curdap,3);
				$exedap =odbc_result($curdap,4);
				$lstdap=$lstdap.$coddap.'/'.$exedap.' ; ';
				
			}
			//
			$reqdap1="select * from dape where dapexe =".$exedap.' and dapcod='.$coddap;
			//echo $reqdap1;
			$curdap1= odbc_exec($cnx,$reqdap1);
			$magdap=odbc_result($curdap1,11);		

			$datedp =odbc_result($cur,3);
			$aa=substr($datedp,0,4);
			$mm=substr($datedp,4,2);
			$jj=substr($datedp,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$lstdap."</td><td>";
			if ($magdap==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($magdap==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			
			echo"&nbsp;".$magdap."</td><td>".$type1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td align='center'>".$nbbc1."</td>";
			echo" <td align='center'><a href=\"consul_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			// exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbsuup==1)
				echo' <td align="center"><a href="Javascript:Supprimer1('.$cod.','.$exe1.')" title="Supprimer la DP">Supprimer</td>';
				else
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj2==01)
				{
					if($nboff==0)
					{
					
					echo" <td align='center'><a href=\"maj_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Modifier la DP\"><font size=\"2\">[Modifier]</font></a></td>";
					echo" <td align='center'><a href=\"elar_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Elargir la DP\"><font size=\"2\">[Elargir]</font></a></td>";
					}
					else
					echo "<td>Modifier</td><td>Elargir</td>";
				}
				else
					echo "<td>Modifier</td><td>Elargir</td>";
			}
			//exercice clotur&eacute;
			else
			{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'>Modifier</td>";
				echo" <td align='center'>Elargir</td>";
			}
			echo" <td align='center'><a href=\"val_dp_etr.php?code=".$cod."&exedp=".$exe1."\"title=\"Valoriser la DP\"><font size=\"2\">[Valoriser]</font></a></td>";
			echo "</tr>";	
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste des Demandes vide ! </tr></table>';
}
}//fin de isset chercher
?>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
<a name="Fin"></a> <a href="#Debut"><img src="../images/icon_top.gif" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="#Etranger"><img src="../images/icon_top.gif" border="0"></a> 
</body>
</html>