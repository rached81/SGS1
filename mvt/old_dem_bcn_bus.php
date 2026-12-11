<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
//--- recherche du service utilisateur
$util=$_SESSION['login'];
$srv =0;
$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
$requtil="SELECT SUTICOD FROM UTIL WHERE UTILOG ='".$_SESSION['login']."'";
$stmt = $dbsgs->prepare($requtil);
$stmt->execute();
if($row_util = $stmt->fetch()) 
	$srv = $row_util[0];
?>
<head>
<title>Gestion Demande de consommation</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="Javascript">
function JSAnnuler() {
window.location = 'gen_be.php';
}
</script>
</head>
<body>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"> Demande de Bon de Consommation <br>
	  (R&eacute;seau Bus) </div></td></tr>
</table>
<br>
<table align="center">
<tr><td>
	<form name="ajout" action="nouv_d_bcn_b.php" method="post">
	<input type="button" name="srv" value="Nouveau demande BCN affect&eacute; au service" onClick="javascript:window.location ='./dem_bcn_bus_srv.php';"\>
    <br>
    <input type="button" name="parc" value="Nouveau demande BCN affect&eacute; au parc" onClick="javascript:window.location ='./dem_bcn_bus_prc.php';"\>
    <br>
	<input type="button" name="compte" value="Nouveau demande BCN affect&eacute; au compte" onClick="javascript:window.location ='./dem_bcn_bus_cpt.php';"\>
	</form></td></tr>
</table>
<br>
<!-- D Tab recherche-->
<table border="1" align="center" cellpadding="1" cellspacing="0" width="21%">
<tr><td align="center"><span class="Titre_violet">Recherche </span></td>
</tr>
<tr><td><form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		  <td align="right"><span class="Libelle">Num :</span></td>
		  <td><input type="text" name="numbe" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
		  </tr>
		<tr>
			<td align="right"><span class="Libelle">Date :</span><input type="hidden" name="exebe" value="<?php echo $_SESSION['exe']?>"/></td>
			<td><input type="text" name="d" readonly="readonly" size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
		</tr>
<!-- D Ligne des bouton-->
		<tr>
			<td colspan="2">
				<table width="100%">
					<tr align="center">
							<td><input type="submit" name="chercher" value="Chercher"\></td>
							<td><input type="reset" name="annuler" value="Annuler"\></td>
					</tr>
				</table>			</td>
		</tr>
<!-- F Ligne des bouton-->
	</table>
</form></td></tr>
</table>
<!-- F Tab recherche-->
<br>
<?php
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$numbe=$_REQUEST["numbe"];
	$exebe=$_REQUEST["exebe"];
	$datebe=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);

	if(empty($numbe)) 	
		$choix1="";
	else $choix1=" and bcncod =".$numbe;
	if(empty($datebe)) 	
		$choix2="";
	else $choix2=" and bcndate ='".$datebe."' ";

// La requette de recherche
	$req_nb='select Count(bcncod) from BCNEB where bcnexe ='.$exebe.$choix1.$choix2.' and SUTICOD='.$srv;
	$res_nb= odbc_exec($cnx,$req_nb);
	$nb_lig =odbc_result($res_nb,1);

	$req='select * from BCNEB where bcnexe ='.$exebe.$choix1.$choix2.' and SUTICOD='.$srv.' order by bcncod DESC';
	$cur= odbc_exec($cnx,$req);

	if ($nb_lig >0 )
	{ ?>
			<table align="center" border="1" width="70%"><tr><td>
			<table border=0>
				<tr align="center">
				<td width="20%"><span class="Libelle">Numéro BCN</span></td>
				<td width="20%"><span class="Libelle">Date création</span></td>
				<td width="20%"><span class="Libelle">Date livraison</span></td>
				<td width="10">Magasin</td>
				<td width="10">&nbsp;</td>
				</tr>
		<?php
		while (odbc_fetch_array($cur))
		{
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$mag_d =odbc_result($cur,3);
			$exebc1 =odbc_result($cur,4);
			$etat =odbc_result($cur,5);
			$mag1 ="0000";//odbc_result($cur,19);
			$datebe1 =odbc_result($cur,4);
			$aa=substr($datebe1,0,4);
			$mm=substr($datebe1,4,2);
			$jj=substr($datebe1,6,2);
			$d_val =odbc_result($cur,9);
			$aa_v=substr($d_val,0,4);
			$mm_v=substr($d_val,4,2);
			$jj_v=substr($d_val,6,2);

			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."/".$exe."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".$jj_v.'/'.$mm_v.'/'.$aa_v."</td><td>".$mag_d."</td><td>".$mag1."</td><td></td>";
			echo" <td align='center'><a href=\"consul_d_bcn_b.php?code=".$cod."&exe=".$exe."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
//			if($etat==1)
//			echo" <td align='center'><a href=\"***.php?code=".$cod."&exebe=".$exe."\"title=\"Mise à jour de la DP\"><font size=\"2\">[Modifier]</font></a></td>";
//			else
			echo" <td align='center'>Modifier</td>"; 
//			echo" <td align='center'>Supprimer</td>"; 
			echo "</tr>";	
		}
		echo  "</table></td></tr></table>";
		}
		else
		echo'<table border="1" align="center" width="50%"><tr><td align="center">Pas de resultat pour cette recherche !!! </td></tr></table>';
} ?>
<br><table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>