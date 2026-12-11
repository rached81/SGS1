<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");

$tabexe=array(2000,2001,2002,2003,2004,2005,2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022, 2023,2024, 2025, 2026, 2027, 2028);
//************************************************************************************
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30201";
$cur12= odbc_exec($cnx,$req12);
$nbajout=odbc_result($cur12,1);

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30202";
$cur11= odbc_exec($cnx,$req11);
$nbmaj=odbc_result($cur11,1);
//*****************************************************************

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =905";
$cur11= odbc_exec($cnx,$req11);
$nbval=odbc_result($cur11,1);

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
?>
<head>
<title>Gestion Valorisation BE MAR</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="Javascript">
function JSAnnuler() {
window.location = 'ges_val_mar.php';
}
function JSval() {
window.location = 'eta_be_nonval_mar.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Valorisation  des Bon d'entr&eacute;es March&eacute;e (BE MAR)</div></td></tr>
</table>
<br>
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de Bon d'entr&eacute;e (BE MAR)</span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Num&eacute;ro BE :</span></td>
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
			for($i=0; $i<=22; $i++)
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
			for($i=0; $i<=22; $i++)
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
			  <td width="17%"><input type="button" name="bue" value="BUE NON VALORISE" onClick="Javascript:JSval();"\></td>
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
	else $choix2=" and bedate ='".$datebe."' ";
	if(empty($numbc)) 	
		$choix3="";
	else $choix3=" and bcexe=".$exebc." and bccod =".$numbc;

	$req="select BECOD,BEEXE,OLCOD,OLEXE,CONTCOD,CONTEXE,ETBONCOD,BEDATE,BENFACT,BEDATFACT,TACHACOD from BEMARCHEE";
	
//	$req="select BECOD, BEEXE, beetre.BCCOD, beetre.BCEXE, beetre.ETBONCOD , BEDATE , BEDATREC ,BEDATEVAL , BENFACT, BEDATFACT , bcetre.FRSCOD from beetre, bcetre  where beexe =".$exebe.$choix1.$choix2.$choix3.' and beetre.BCCOD=bcetre.bccod and beetre.BCEXE=bcetre.BCEXE order by becod';
	$cur= odbc_exec($cnx,$req);

	$req1="select BECOD,BEEXE,OLCOD,OLEXE,CONTCOD,CONTEXE,ETBONCOD,BEDATE,BENFACT,BEDATFACT,TACHACOD from BEMARCHEE";

//	$req1="select BECOD, BEEXE, beetre.BCCOD, beetre.BCEXE, beetre.ETBONCOD , BEDATE , BEDATREC ,BEDATEVAL , BENFACT, BEDATFACT , bcetre.FRSCOD from beetre, bcetre  where beexe =".$exebe.$choix1.$choix2.$choix3.' and beetre.BCCOD=bcetre.bccod and beetre.BCEXE=bcetre.BCEXE order by becod';
	$cur1= odbc_exec($cnx,$req1);

	$row_Recordset1 = odbc_fetch_row($cur1);
	if ( $row_Recordset1 != null ) 
	{
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='10%'><span class=\"Libelle\">Num&eacute;ro BE</span></td>
			<td width='10%'><span class=\"Libelle\">Num&eacute;ro OL</span></td>
			<td width='10%'><span class=\"Libelle\">Num&eacute;ro Contrat</span></td>
			<td width='25%'><span class=\"Libelle\">FRS</span></td>
			<td width='10%'><span class=\"Libelle\">N&deg; Facture</span></td>
			<td width='10%'><span class=\"Libelle\">Date Facture</span></td>
			<td width='10%'><span class=\"Libelle\">Date cr&eacute;ation BE</span></td>
			<td width='5%'>&nbsp;</td>
			<td width='5%'>&nbsp;</td>
			<td width='5%'>&nbsp;</td></tr>";
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$becod =odbc_result($cur,1);
			$beexe =odbc_result($cur,2);
			$olcod =odbc_result($cur,3);
			$olexe =odbc_result($cur,4);
			$contcod =odbc_result($cur,5);
			$contexe =odbc_result($cur,6);
			$etatcod =odbc_result($cur,7);
			$datebe =substr(odbc_result($cur,8),6,2).'/'.substr(odbc_result($cur,8),4,2).'/'.substr(odbc_result($cur,8),0,4);
			$numfact =odbc_result($cur,9);
			$datefact =substr(odbc_result($cur,10),6,2).'/'.substr(odbc_result($cur,10),4,2).'/'.substr(odbc_result($cur,10),0,4);
			$tachatcod =odbc_result($cur,11);

			if ($tachatcod == 4)
			{
			$req_cont_frs ="select FRSCOD from conte where contcod=".$contcod." and contexe=".$contexe ;
			$res_cont_frs= odbc_exec($cnx,$req_cont_frs);
			}
			else
			{
			$req_cont_frs ="select FRSCOD from contETRe where contcod=".$contcod." and contexe=".$contexe ;
			$res_cont_frs= odbc_exec($cnx,$req_cont_frs);
			}

			$frscod=odbc_result($res_cont_frs,1);
			$reqfrs="select * from frs where frscod=".$frscod;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$nomfrs= substr(odbc_result($curfrs,2),0,20);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\">
			<td align='right'>".$becod."/".$beexe."</td>
			<td align='right'>".$olcod."/".$olexe."</td>
			<td align='right'>".$contcod."/".$contexe."</td>
			<td>".$frscod.':'.$nomfrs."</td>
			<td>".$numfact."</td>
			<td>".$datefact."</td>
			<td>".$datebe."</td>";
			echo" <td align='center'><a href=\"consul_***.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la BE\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'> S </td>"; 
				if(($nbval==1)&&($etatcod==1)&&($tachatcod == 4))
					{
					echo" <td align='center'><a href=\"val_be_mar.php?code=".$becod."&exebe=".$beexe."\"title=\"Valoriser BE\"><font size=\"2\">[Valoriser Loc]</font></a></td>";
					}
				else
					{
					echo" <td align='center'>Valoriser</td>"; 
					}
				if(($nbval==1)&&($etatcod==1)&&($tachatcod == 5))
					{
					echo" <td align='center'><a href=\"val_be_mar_etr.php?code=".$becod."&exebe=".$beexe."\"title=\"Valoriser BE\"><font size=\"2\">[Valoriser Etr]</font></a></td>";
					}
				else
					{
					echo" <td align='center'>Valoriser</td>"; 
					}
			echo "</tr>";	
			}
			echo  "</table></td></tr></table>";
		}
		else
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Bon d entr&eacute;e inexistant ! </td></tr></table>';
} ?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>