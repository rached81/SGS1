<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");

$tabexe=array(2000,2001,2002,2003,2004,2005,2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019);
//************************************************************************************
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30201";
//echo $req2;
$cur12= odbc_exec($cnx,$req12);
$nbajout=odbc_result($cur12,1);
$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30202";
//echo $req2;
$cur11= odbc_exec($cnx,$req11);
$nbmaj=odbc_result($cur11,1);

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
 if ($prof==3) $mag1=' and MAGCOD=4610 ';
 else
  	if ($prof==13) $mag1=' and  MAGCOD <= 02 ';
  else
   	if ($prof==16) $mag1=' and  MAGCOD=4671 ';
  else
    
   $mag1=' ';
//echo 'prof'.$prof;
?>
<?php $util=$_SESSION['login']; if($util!="wag19090" && $util!="issam"  && $util!="mimsou"): ?>
<div style="text-align:center;font-size: 18px;color: #ff0033;font-weight: bold;margin-top: 150px;">
    Cette fonctionnalité est maintenant disponible sur la nouvelle version de SGS 2.0
</div>
<div style="text-align:center;font-size: 18px;color: #000;font-weight: bold;margin-top: 10px;">
    Lien vers la nouvelle version : <a target="_blank" href="http://10.0.2.1/INVENTAIRE">10.0.2.1/INVENTAIRE</a> <span  style="color: #ff0033;">(ouvrire avec firefox ou chrome)</span><br><br>
    <span  style="font-size: 14px;">
    Si vous avez un probléme n'hézitez pas a contacter le sevice developpement sur les numéros suivant : 29345911 - 95458541
    </span>
</div>
<?php die(); ?>
<?php endif; ?>
<head>
<title>Generation BE</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<style type="text/css">
<!--
.Titre_violet {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Libelle {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
}
.Titre_bleu {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
-->
</style>
<script language="Javascript">
function JSAnnuler() {
window.location = 'gen_be_etr.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Bon d'entr&eacute;es Etrang&egrave;res (BE)</p>
</div></td>
</tr>
<tr><td>
<br>
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr><td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_be_etr.php" method="post">
<?php
	if($nbajout==1)
	{
			if ($_SESSION["exe"]==$exeacc) 
			{
	?>
	<input type="submit" name="ajout" value="Prise en charge d'entr&eacute;e"\>
	<?php
			}
	}

	?>
	</form>
	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche de Bon d'entr&eacute;e(BE) </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Num&eacute;ro BE :</span> </td>
			<td colspan="3"><input type="text" name="numbe" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
			<tr>
			  <td colspan="2"><p class="Libelle">Date BE :</p></td>
			  <td width="36%">
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			  <input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice BE:</span></td>
			  <td colspan="2"><select name="exebe">
             <?php $i=0;
			for($i=0; $i<=19; $i++) 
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
			  <td colspan="2"><span class="Libelle">Num&eacute;ro Lettre de Commande:</span></td>
			  <td colspan="2"><input type="text" name="numbc" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			  </tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice Lettre de Commande:</span></td>
			  <td colspan="2"><select name="exebc">
                <?php $i=0;
			for($i=0; $i<=19; $i++)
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
			  <td width="22%">&nbsp;</td>
			  <td width="25%" align="center"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"\></td>
			  <td width="17%">&nbsp;</td>
			  </tr>
			</table>
</form>
</table>
</td></tr></table>
<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$numbe=$_REQUEST["numbe"];
	$exebe=$_REQUEST["exebe"];
	$datebe=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$numbc=$_REQUEST["numbc"];
	$exebc=$_REQUEST["exebc"];
	if(empty($numbe)) 	
		$choix1="";
	else $choix1=" and becod =".$numbe;
	if(empty($datebe)) 	
		$choix2="";
	else $choix2=" and bedat ='".$datebe."' ";
	if(empty($numbc)) 	
		$choix3="";
	else $choix3=" and bcexe=".$exebc." and bccod =".$numbc;
	//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
	$req="select * from beetre  where beexe =".$exebe.$choix1.$choix2.$choix3.$mag1.' order by becod DESC';
	//echo $req;
	$cur= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($cur);
	if ( $row_Recordset1 != null ) 
	{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='15%'><span class=\"Libelle\">Num&eacute;ro BE</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice BE</span></td>
			<td width='15%'><span class=\"Libelle\">Num&eacute;ro BC</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice BC</span></td>
			<td width='15%'><span class=\"Libelle\">Magasin</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation BE</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$codbc1 =odbc_result($cur,3);
			$exebc1 =odbc_result($cur,4);
			$mag1 =odbc_result($cur,23);
					
			$datebe1 =odbc_result($cur,6);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codbc1."</td><td>".$exebc1."</td><td>".$mag1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td>";
			if($nbmaj==1) 
			echo" <td align='center'><a href=\"maj_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Modifier le BE\"><font size=\"2\">[Modifier]</font></a></td>";
			else
			echo" <td align='center'>Modifier</td>";
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$codbc1 =odbc_result($cur,3);
			$exebc1 =odbc_result($cur,4);
			$mag1 =odbc_result($cur,23);
					
			$datebe1 =odbc_result($cur,6);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codbc1."</td><td>".$exebc1."</td><td>".$mag1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td>"; 
			if($nbmaj==1) 
			echo" <td align='center'><a href=\"maj_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Modifier le BE\"><font size=\"2\">[Modifier]</font></a></td>";
			else
			echo" <td align='center'>Modifier</td>";
			echo "</tr>";	
			}
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Bon d entr&eacute;e inexistant ! </tr></table>';
	//}
}
?>
<!---->
</table>
</table>
<!---->
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>