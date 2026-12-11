<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$codedap=NULL;
$tabexe=array(2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022, 2023, 2024, 2025);

?>
<head>
<title>Gestion des Ordres de Livraison (OL) ou B.C pour March&eacute;s Local</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function JSAnnuler() { 
window.location = 'ges_bc_cont.php';
}
</script>
</head>
<body background="../images/sigle.gif">

<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des Ordres de Livraison (OL) ou B.C pour March&eacute;s Etranger</div></td></tr>
</table>
<br>
<table align="center">
	<tr>
		<td>
		<?php if ($_SESSION["exe"]==$exeacc) { ?>
		<form name="ajout" action="nouv_ol_etr.php" method="post">
			<input type="submit" name="bcmarche" value="Nouveau Ordre de Livraison / BC"\>
		</form>
		<?php } ?>
		</td>
	</tr>
</table>

<table border="1" align="center" cellpadding="1" cellspacing="0" width="40%"><!-- debut c2-->
<tr>
	<td colspan="4" align="center"><span class="Titre_violet">Recherche des Ordres ou des B.C </span></td>
</tr>
<tr>
	<td>

<form name="frm" action="" method="post">	
	<table width="100%"><!-- debut c1-->
		<!--<tr>
		<td colspan="2"><span class="Libelle">Code DAPP :</span></td>
			<td colspan="3"><input type="text" name="codedap" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>-->
			<!--<tr>
			  <td colspan="2"><p class="Libelle">Date DAPP :</p></td>
			  <td colspan="2"><input type="text" name="d" readonly="readonly" size="10"/>
			    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			  <input type="hidden" name="exe" value="<?php //echo $_SESSION['exe']?>"/>
			</tr>-->
			<!--<tr>
			  <td colspan="2"><span class="Libelle">Exercice DAPP:</span> </td>
			  <td colspan="2"><select name="exedap">
             <?php 
			 /*
			 $i=0;
			for($i=0; $i<=21; $i++)
			{						
			if($_SESSION['exe'] == $tabexe[$i])
			{
				echo " <option value=\"{$tabexe[$i]}\" selected=\"selected\">$tabexe[$i]</option>";
			}
			else
			if($tabexe[$i] <= $exeacc)
				echo " <option value=\"{$tabexe[$i]}\">$tabexe[$i]</option>";			
			}*/
			?>
              </select></td>
			  </tr>-->
			<tr>
			  <td colspan="2"><span class="Libelle">Code OL/BC :</span></td>
			  <td colspan="2"><input type="text" name="codebc" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			</tr>
			<tr>
			  <td colspan="2"><span class="Libelle">Exercice OL/BC:</span> </td>
			  <td colspan="2">
			  <select name="exebc"><option> </option>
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
			  <td width="25%">&nbsp;</td>
			  <td width="25%" align="center"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td width="25%" align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"\></td>
			  <td width="25%">&nbsp;</td>
			</tr>
			</table><!-- fin c1-->
</form>
</td></tr></table><!-- fin c2-->

<?php 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
//	$codedap=$_POST["codedap"];
//	$exedap=$_POST["exedap"];
//	$datedap=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);

	$codebc=$_POST["codebc"];
	$exebc=$_POST["exebc"];
	
	//	if(empty($_POST["codedap"])) 	
			$choix1="";
	//	else $choix1=" and dapcod =".$codedap;

		/*if(empty($exedp)) 	
			$choix2="";
		else $choix2=" and dpexe =".$exedp;*/
		if(empty($_POST["codebc"])) 	
			$choix3="";
		else $choix3=" and olcod =".$codebc;
	//	if(empty($_POST["exebc"])) 	
			$choix4="";
	//	else $choix4=" and olexe =".$exebc;

		$req="select * from OLETRE where olexe =".$exebc.$choix1.$choix3.$choix4." and etboncod = 1 order by olcod";
		$cur= odbc_exec($cnx,$req);

		$req_c="select * from OLETRE where olexe =".$exebc.$choix1.$choix3.$choix4." and etboncod = 1 order by olcod";
		$cur_c= odbc_exec($cnx,$req_c);

		$row_Recordset1 = odbc_fetch_row($cur_c);
		if ( $row_Recordset1 != null ) 
		{
			echo"<br>";
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td>";
			echo"<table border=0><tr align='center'>
			<td width='08%'><span class=\"Libelle\">N&deg; OL/BC</span></td>
			<td width='15%'><span class=\"Libelle\">Code Contrat</span></td>
			<td width='08%'><span class=\"Libelle\">Exercice Contrat</span></td>
			<td width='08%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
/*			$olcod =odbc_result($cur,1);
			$olexe =odbc_result($cur,2);
			$contcod =odbc_result($cur,3);
			$contexe =odbc_result($cur,4);

			$dateol =odbc_result($cur,6);
			$aa=substr($dateol,0,4);
			$mm=substr($dateol,4,2);
			$jj=substr($dateol,6,2);
			$dateol_fr=$jj.'/'.$mm.'/'.$aa;*/
//			$frs =odbc_result($cur,9);

//			$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
	//		$curfrs= odbc_exec($cnx,$reqfrs);
	//		$frsnom =odbc_result($curfrs,2);
			
/*			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;

			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$olcod."/".$olexe."</td><td>".$contcod."</td><td>".$contexe."</td><td>".$dateol_fr."</td>";
			echo '<td align="center"><a href="consul_ol_etr.php?codeol='.$olcod.'&exeol='.$olexe.'&codecont='.$contcod.'&execont='.$contexe.'"><font size="2">[Consulter]</font></a></td>';
			echo '<td align="center"><a href="suivi_ol_etr.php?codeol='.$olcod.'&exeol='.$olexe.'&codecont='.$contcod.'&execont='.$contexe.'"><font size="2">[Suivi]</font></a></td>';
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			echo "</tr>";	*/
			while (odbc_fetch_row($cur))
			{
			$olcod =odbc_result($cur,1);
			$olexe =odbc_result($cur,2);
			$contcod =odbc_result($cur,3);
			$contexe =odbc_result($cur,4);

			$dateol =odbc_result($cur,6);
			$aa=substr($dateol,0,4);
			$mm=substr($dateol,4,2);
			$jj=substr($dateol,6,2);
			$dateol_fr=$jj.'/'.$mm.'/'.$aa;

	//		$reqfrs="select * from frs  where frscod =".$frs;
			//echo $req;
	//		$curfrs= odbc_exec($cnx,$reqfrs);
	//		$frsnom =odbc_result($curfrs,2);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$olcod."/".$olexe."</td><td>".$contcod."</td><td>".$contexe."</td><td>".$dateol_fr."</td>";
			echo '<td align="center"><a href="consul_ol_etr.php?codeol='.$olcod.'&exeol='.$olexe.'&codecont='.$contcod.'&execont='.$contexe.'"><font size="2">[Consulter]</font></a></td>';
			echo '<td align="center"><a href="suivi_ol_etr.php?codeol='.$olcod.'&exeol='.$olexe.'&codecont='.$contcod.'&execont='.$contexe.'"><font size="2">[Suivi]</font></a></td>';
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			echo "</tr>";	
			}
			echo "</table>";	
			echo "</tr>";	
			echo "</table>";	
		}
		else
			echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center"> Liste des Ordres de Livraison vide ! </td></tr></table>';

}

?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>