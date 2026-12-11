<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");

$tabexe=array(2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017);
//************************************************************************

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30402";
$cur11= odbc_exec($cnx,$req11);
$nbmaj=odbc_result($cur11,1);
$reqmag ="SELECT MAGCOD FROM SVCMAG WHERE magnum = 1 and SUTICOD  = (SELECT SUTICOD FROM UTIL WHERE UTILOG ='".$_SESSION['login']."')";
$curmag= odbc_exec($cnx,$reqmag);
$nummag= odbc_result($curmag,1);



//  ******
?>
<?php $util=$_SESSION['login']; if($util!="wag19090"): ?>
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
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title>Gestion BE Lubrifiant</title>
		<style type="text/css" title="currentStyle">
			@import "../css/pastelbutton.css";
		</style>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script language="Javascript">
function JSAnnuler() {
	window.location = 'gen_be_lub.php';
}
$(document).ready(function(){
      $('.dtbe').mask('99/99/9999');
	  $('.dtcont').mask('99/99/9999');
  
});
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">
	  <p>&nbsp;</p>
	  <p>Gestion des Bon d'entrées Lubrifiant <br>
	     Magasin <?php echo $nummag?></p></div></td></tr></table>
<table align="center">	  
	  <td width="20%" align="left"></td>
	  <td width="13%" align="left">
	 </td></tr>
	  <p>&nbsp;</p>
	
</table>
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
	<td align="center">
		<p>
		  <?php
		  //    recherche existence du OL encours ********
			if ($_SESSION['exe'] <= 2015)
			{
				echo "EXERCICE CLOTURE";
			}
			else
			{
				$reqcont="select count(*) from contd where substr(digits(artcod), 1, 4) in ('2484', '2485') and ETBONCOD =1";                      
				$curcont= odbc_exec($cnx,$reqcont);
				if (odbc_result($curcont,1) <= 0)
				{
					echo "CONTRAT OU ORDRE DE LIVRAISON INEXISTANT";
				}
				else
				{
					echo
		  				"<input class=\"pastelButton\" type=\"button\" name=\"srv\" value=\"Prise en charge d'entrée lubrifiant\" 
							onClick=\"javascript:window.location ='nouv_be_lub.php';\"\>";
				}
			}
			?>
			
			 </p>
	<p>&nbsp;		          </p></td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche de Bon d'entrée (BE) </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
			<td width="50%"><span class="Libelle">Num&eacute;ro BE :</span> </td>
			<td width="50%"><input type="text" name="numbe" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
			<tr>
			  <td><span class="Libelle">Exercice BE:</span></td>
			  <td><select name="exebe">
             <?php $i=0;
			for($i=0; $i<=10; $i++)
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
			  <td><p class="Libelle">Date BE :</p></td>
			  <td>
			<input type="text" name="d"  class="dtbe" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			  <input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td><span class="Libelle">Num&eacute;ro Contr&acirc;t :</span></td>
			  <td><input type="text" name="numcont" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			  </tr>
			<tr>
			  <td><span class="Libelle">Exercice Contr&acirc;t:</span></td>
			  <td><select name="execont">
                <?php $i=0;
			for($i=0; $i<=10; $i++)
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
			  <td><p class="Libelle">Date Contr&acirc;t :</p></td>
			  <td>
			<input type="text" name="dc" class="dtcont" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=dc','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			  <input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr><td colspan="2">
			<table align="center" width="100%">
				<tr align="center">
					<td><input type="submit" name="chercher" value="Chercher"\></td>
					<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"\></td>
				</tr>
			</table></td></tr>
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
	$numbe=$_REQUEST["numbe"];
	$exebe=$_REQUEST["exebe"];
	$datebe=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$numcont=$_REQUEST["numcont"];
	$execont=$_REQUEST["execont"];
	$datecont=substr($_POST["dc"],6,4).substr($_POST["dc"],3,2).substr($_POST["dc"],0,2);

	if(empty($numbe))
		$choix1="";
	else 
		$choix1=" and a.becod =".$numbe;
	if(empty($datebe)) 	
		$choix2="";
	else 
		$choix2=" and bedat ='".$datebe."' ";
	if(empty($numcont)) 	
		$choix3="";
	else 
		$choix3=" and contexe=".$execont." and contcod =".$numcont;

	//$req="select * from BEMARCHEE where beexe =".$exebe.$choix1.$choix2.$choix3.' order by becod';
	$req="select  distinct a.* FROM 
			BEMARCHEE as a                               
			join 
			BEMARCHED as b 
		on a.becod=b.becod and a.beexe=b.beexe 
    	where substr(digits(artcod), 1, 4) in ('2484', '2485') and a.MAGCOD = ".$nummag. " AND 
			  a.beexe =".$exebe.$choix1.$choix2.$choix3.' order by a.becod'; 
	$cur= odbc_exec($cnx,$req);

	$row_Recordset1 = odbc_fetch_row($cur);
	if ( $row_Recordset1 != null ) 
	{
			echo '<br/>';
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='20'><span class=\"Libelle\">N° BE</span></td>
			<td width='5'><span class=\"Libelle\">Exe BE</span></td>
			<td width='20'><span class=\"Libelle\">N° contrât</span></td>
			<td width='5'><span class=\"Libelle\">Exe contrât</span></td>
			<td width='20'><span class=\"Libelle\">N° OL</span></td>
			<td width='5'><span class=\"Libelle\">Exe OL</span></td>
			<td width='30px'><span class=\"Libelle\">Date création BE</span></td>
			<td width='5%'>&nbsp;</td>
			<td width='5%'>&nbsp;</td>
			<td width='5%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$codol =odbc_result($cur,3);
			$exeol =odbc_result($cur,4);
			$codcont =odbc_result($cur,5);
			$execont =odbc_result($cur,6);
					
			$datebe1 =odbc_result($cur,6);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$datebe_m =odbc_result($cur,9);
			$aa_m=substr($datebe_m,0,4);
			$mm_m=substr($datebe_m,4,2);
			$jj_m=substr($datebe_m,6,2);

			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codcont."</td><td>".$execont."</td><td>".$codol."</td><td>".$exeol."</td><td>".$jj_m.'/'.$mm_m.'/'.$aa_m."</td>";
			echo" <td align='center'><a href=\"consul_be_lub.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la BE\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td>"; 
			if($nbmaj==1)
			echo" <td align='center'><a href=\"maj_be_marche.php?code=".$cod."&exe=".$exe."\"title=\"Mise à jour de la BE\"><font size=\"2\">[Modifier]</font></a></td>";
			else
			echo "<td align='center'>Modifier</td>"; 
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$codol =odbc_result($cur,3);
			$exeol =odbc_result($cur,4);
			$codcont =odbc_result($cur,5);
			$execont =odbc_result($cur,6);
					
			$datebe1 =odbc_result($cur,6);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$datebe_m =odbc_result($cur,9);
			$aa_m=substr($datebe_m,0,4);
			$mm_m=substr($datebe_m,4,2);
			$jj_m=substr($datebe_m,6,2);

			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codcont."</td><td>".$execont."</td><td>".$codol."</td><td>".$exeol."</td><td>".$jj_m.'/'.$mm_m.'/'.$aa_m."</td>";
			echo" <td align='center'><a href=\"consul_be_lub.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la BE\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td>"; 
			echo" <td align='center'><a href=\"maj_be_marche.php?code=".$cod."&exe=".$exe."\"title=\"Mise à jour de la BE\"><font size=\"2\">[Modifier]</font></a></td>";
			echo "</tr>";	
			}
		echo '</table>';
		echo '</table>';
		}
		else
		echo'<br/><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Bon d entrée inexistant ! </td></tr></table>';
}
?>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>