<?php //session_start();

require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

$exeacc=date("Y");

$tabexe=array(2000,2001,2002,2003,2004,2005,2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022,2023,2024,2025, 2026, 2027, 2028);
//*****************************************************************

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =904";
$cur11= odbc_exec($cnx,$req11);
$nbval=odbc_result($cur11,1);

//tester si l utilsateur est resau bus ou ferr� ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);

//echo 'prof'.$prof;
?><head>
	<title>Valorisation BE SF</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<!-- -----  la feuille de style  ------ -->
	<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
	<!-- -----  la feuille de style du menu ------ -->
	

<link href="../css/menu.css" rel="stylesheet" type="text/css">
	<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">

function JSAnnuler() {
window.location = 'ges_val_sf.php';
}

function JSval() {
window.location = 'eta_be_nonval_sf.php';
}

</script>
</head>
<body bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Valorisation  des Bon d'entr&eacute;es sans fiche (BE SF)</div></td></tr>

<tr><td>
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Style1">Recherche de Bon d'entr&eacute;e (BE) </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td colspan="2"><span class="Libelle">Num&eacute;ro BE : </span> </td>
			<td colspan="3"><input type="text" name="numbe" value="" size="10" maxlength="8" DonKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
			<tr>
			  <td colspan="2"><p class="Libelle">Date BE :</p>			    </td>
			  <td width="36%">
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
			  <input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice BE:</span> </td>
			  <td colspan="2"><select name="exebe">
             <?php $i=0; 
			for($i=0; $i<=count($tabexe); $i++)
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
			  <td colspan="2"><span class="Libelle">Num&eacute;ro Bon de Commande :</span></td>
			  <td colspan="2"><input type="text" name="numbc" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			  </tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice Bon de Commande:</span></td>
			  <td colspan="2"><select name="exebc">
                <?php $i=0;
			for($i=0; $i<=count($tabexe); $i++)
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
			  <td><input type="button" name="bue" value="BUE NON VALORISE" onClick="Javascript:JSval();"\></td>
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
	else $choix2=" and bedate ='".$datebe."' ";
	if(empty($numbc)) 	
		$choix3="";
	else $choix3=" and bcexe=".$exebc." and bccod =".$numbc;

	$req="select bedame.becod,bedame.beexe,bedame.bccod,bedame.bcexe,bedame.etboncod,bedame.bedate,bedame.benbl,bedame.bedatbl,bcdame.frscod from bedame,bcdame  where beexe =".$exebe.$choix1.$choix2.$choix3.' and bedame.BCCOD=bcdame.bccod and bedame.BCEXE=bcdame.BCEXE order by becod';
	//echo $req;
	$cur= odbc_exec($cnx,$req);
       
	$row_Recordset1 = odbc_fetch_row($cur);
      
	if ( $row_Recordset1 != null ) 
	{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='9%'><span class=\"Libelle\">Num&eacute;ro BE</span></td>
			<td width='9%'><span class=\"Libelle\">Exercice BE</span></td>
			<td width='9%'><span class=\"Libelle\">Num&eacute;ro BC</span></td>
			<td width='9%'><span class=\"Libelle\">Exercice BC</span></td>
			<td width='13%'><span class=\"Libelle\">Date cr&eacute;ation BE</span></td>
			<td width='40%'><span class=\"Libelle\">Fournisseur</span></td>
			<td width='15%'><span class=\"Libelle\">Num&eacute;ro BL</span></td>
			<td width='15%'><span class=\"Libelle\">Date BL</span></td>
			<td width='8%'>&nbsp;</td>
			<td width='8%'>&nbsp;</td>
			<td width='8%'>&nbsp;</td>
			</tr>";
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$codbc1 =odbc_result($cur,3);
			$exebc1 =odbc_result($cur,4);
			$etatcod=odbc_result($cur,5);
			//echo 'val'.$nbval;		
			$datebe1 =odbc_result($cur,6);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$numbl =odbc_result($cur,7);
			$datebl =substr(odbc_result($cur,8),6,2).'/'.substr(odbc_result($cur,8),4,2).'/'.substr(odbc_result($cur,8),0,4);
			$frscod=odbc_result($cur,9);

			$reqfrs="select * from frs where frscod=".$frscod;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$nomfrs= substr(odbc_result($curfrs,2),0,20);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codbc1."</td><td>".$exebc1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$frscod."-".$nomfrs."</td><td>".$numbl."</td><td>".$datebl."</td>";
			echo" <td align='center'><a href=\"consul_be_sf.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter le BE \"><font size=\"2\">[Consulter]</font></a></font></td>";
			
			echo" <td align='center'>  ---  </td>"; 
			if(($nbval==1)&&($etatcod==1))
			echo" <td align='center'><a href=\"val_be_sf.php?code=".$cod."&exebe=".$exe."\"title=\"Valoriser BE\"><font size=\"2\">[Valoriser]</font></a></font></td>";
			else
			echo" <td align='center'>Valoriser</td>"; 
			echo "</tr>";	
			while (odbc_fetch_row($cur))
			{
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$codbc1 =odbc_result($cur,3);
			$exebc1 =odbc_result($cur,4);
			$etatcod=odbc_result($cur,5);
					
			$datebe1 =odbc_result($cur,6);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$numbl =odbc_result($cur,7);
			$datebl =substr(odbc_result($cur,8),6,2).'/'.substr(odbc_result($cur,8),4,2).'/'.substr(odbc_result($cur,8),0,4);

			$frscod=odbc_result($cur,9);

			$reqfrs="select * from frs where frscod=".$frscod;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$nomfrs= substr(odbc_result($curfrs,2),0,30);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codbc1."</td><td>".$exebc1."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$frscod."-".$nomfrs."</td><td>".$numbl."</td><td>".$datebl."</td>";
			echo" <td align='center'><a href=\"consul_be_sf.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></font></td>";
			echo" <td align='center'>  ---  </td>"; 
				if(($nbval==1)&&($etatcod==1))
			echo" <td align='center'><a href=\"val_be_sf.php?code=".$cod."&exebe=".$exe."\"title=\"Valoriser BE\"><font size=\"2\">[Valoriser]</font></a></font></td>";
			else
			echo" <td align='center'>Valoriser</td>"; 
			echo "</tr>";	
			}
			echo  "</table></td></tr></table>";
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Bon d entr�e inexistant ! </tr></table>';
		
	//}
} ?>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>