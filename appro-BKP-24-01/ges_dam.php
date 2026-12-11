<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

// --- Identification de l'utilisateur -----
$req_u="select * from util where utilog='".$_SESSION['login']."'";
$res_u= odbc_exec($cnx,$req_u);
$su=odbc_result($res_u,'SUTICOD');
//echo $su;
$prof=odbc_result($res_u,'PROFCOD');

//droit d'ajout de dapp
$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60201";
$cur11= odbc_exec($cnx,$req11);
$nbajou1=odbc_result($cur11,1);

//droit de mettre �jour ou non
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60202";
$cur12= odbc_exec($cnx,$req12);
$nbmaj1=odbc_result($cur12,1);

?>
<head>
<title>Gestion des Demande d'Achat de Mat&eacute;riel (DAM)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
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
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des Demande d'Achat de Mat&eacute;riel (DAM)</div></td></tr>
</table>
<br>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_dam.php" method="post">
<?php
$exeacc=date("Y");
if ( $exeacc == $_SESSION['exe'])
{
	if ($nbajou1==1)
	{
?>
	<input type="submit" name="ajout" value="Nouvelle DAM"\>
<?php
	}
}

?>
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
		<td width="40%"><span class="Libelle">Code DAM :</span> </td>
			<td width="60%" colspan="2"><input type="text" name="code" size="10" maxlength="8" value="" \>				</td></tr>
			<tr>
			  <td><span class="Libelle">Date DAM :</span></td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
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
<?php 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor=0;
if(isset($_POST["chercher"]))
{
	$code=$_POST["code"];
	$datedam= substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$exe1=$_REQUEST["exe"];
			if(empty($code)) 	
			$choix1="";
		else $choix1=" and damcod =".$code;
			if(empty($datedam)) 	
			$choix2="";
		else $choix2=" and damdat ='".$datedam."'";
		$nbdp=0;

//if ($prof==14 )
if (($prof==14)||($prof==4)||($prof==23)||($prof==47)||($prof==13) || ($prof==103))
{
		$req="select * from dame where damexe =".$exe1.$choix1.$choix2;
		$cur = odbc_exec($cnx,$req);

		$req1="select * from dame where damexe =".$exe1.$choix1.$choix2;
		$cur1 = odbc_exec($cnx,$req1);
}
else
{
$c_su=" and SUTICOD =".$su;
$c_ss=" and SUTISCOD =".$su;

		$req="select * from dame where damexe =".$exe1.$choix1.$choix2.$c_su."
		union all
		select * from dame where damexe =".$exe1.$choix1.$choix2.$c_ss." order by DAMDAT";

		$cur = odbc_exec($cnx,$req);

		$req1="select * from dame where damexe =".$exe1.$choix1.$choix2.$c_su."
		union all
		select * from dame where damexe =".$exe1.$choix1.$choix2.$c_ss." order by DAMDAT";
		$cur1 = odbc_exec($cnx,$req1);
}
		$row_Recordset1 = odbc_fetch_row($cur1);
		if ( $row_Recordset1 != null ) 
		{
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td width=\"100%\"><table border=0 width=\"100%\">";
			echo"<tr align='center'>
			<td width='10%'><span class=\"Libelle\">Code</span></td>
			<td width='10%'><span class=\"Libelle\">Type </span></td>
			<td width='40%'><span class=\"Libelle\">Service demandeur</span></td>
			<td width='10%'><span class=\"Libelle\">Date de cr&eacute;ation</span></td>
			<td width='10%'>&nbsp;</td>
			<td width='10%'>&nbsp;</td>
			<td width='10%'>&nbsp;</td></tr>";
			while (odbc_fetch_row($cur))     
			{
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,3);
			$datedam =odbc_result($cur,7);
			$srv =odbc_result($cur,9);

$reqser="select * from sutil where suticod=".$srv;
$curserv= odbc_exec ($cnx,$reqser);
$noms =substr(odbc_result($curserv,2),0,45);

	  		$aa=substr($datedam,0,4);
			$mm=substr($datedam,4,2);
			$jj=substr($datedam,6,2);

			if($typ==1)
			$type='Locale';
			else
			$type='Etranger';
			
			$reqdp="select count(*) from dpdam where damexe =".$exe1.' and damcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);
			
//--Amelioration---vide
			$reqart="select count(*) from damd where damexe =".$exe1.' and damcod='.$cod;
			$curart= odbc_exec($cnx,$reqart);
			$nbart=odbc_result($curart,1);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\">
					<td align='right'>".$cod."/".$exe1."</td>
					<td>".$type."</td>
					<td>".$srv." - ".htmlentities($noms)."</td>
					<td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dam.php?code=".$cod."&exedam=".$exe1."\"title=\"Consulter la DAM\"><font size=\"2\">[Consulter]</font></a></td>";

			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3) || $_SESSION['login'] == "msf16724")
			{ 
				if($nbdp==0   )//$nbmaj1
				{ 
//					if ($nbmaj1==1) {
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"maj_dam.php?code=".$cod."&exedam=".$exe1."\"title=\"Modifier la DAM\"><font size=\"2\">[Modifier]</font></a>";
				echo "</td>";
//						}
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
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">DAM inexistante ! </tr></table>';
}
?>
<div align="center" class="rouge">La recherche a &eacute;t&eacute; modifier pour pouvoir consulter vos ancienne DAM contacter l'ADMINISTEUR ou le Sce D&eacute;veloppement </div>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>