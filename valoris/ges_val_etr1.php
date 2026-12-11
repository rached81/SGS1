<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");

$tabexe=array(2000,2001,2002,2003,2004,2005,2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017);
//************************************************************************************
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30201";
$cur12= odbc_exec($cnx,$req12);
$nbajout=odbc_result($cur12,1);

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =30202";
$cur11= odbc_exec($cnx,$req11);
$nbmaj=odbc_result($cur11,1);

$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =905";
$cur11= odbc_exec($cnx,$req11);
$nbval=odbc_result($cur11,1);
?>
<head>
<title>Valorisation BE Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<link href="../css/demo_table.css" rel="stylesheet" type="text/css">
<!--<link href="../css/demo_page.css" rel="stylesheet" type="text/css">-->
	<!--<style type="text/css" title="currentStyle">
		@import "../css/demo_page.css";
		@import "../css/demo_table.css";
	</style>-->


<script type="text/javascript" language="javascript" src="../scripts/jquery.js"></script>
<script type="text/javascript" language="javascript" src="../scripts/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8">
	$(document).ready(function() {
		$('#example').dataTable();
	} );
</script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'gen_be_etr.php';
}
function JSval() {
window.location = 'eta_be_nonval_etr.php';
}
</script>
</head>
<body id="dt_example" background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Valorisation des Bon d'entr&eacute;es Etrang&egrave;res (BE)</div></td></tr>
</table>
<br>
<?php
	$req="select BECOD, BEEXE, beetre.BCCOD, beetre.BCEXE, beetre.ETBONCOD , BEDATE , BEDATREC ,BEDATEVAL , BENFACT, BEDATFACT , bcetre.FRSCOD from beetre, bcetre  where beexe =".$_SESSION['exe']." and beetre.BCCOD=bcetre.bccod and beetre.BCEXE=bcetre.BCEXE order by becod";
	$cur= odbc_exec($cnx,$req);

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
	$req="select BECOD, BEEXE, beetre.BCCOD, beetre.BCEXE, beetre.ETBONCOD , BEDATE , BEDATREC ,BEDATEVAL , BENFACT, BEDATFACT , bcetre.FRSCOD from beetre, bcetre  where beexe =".$exebe.$choix1.$choix2.$choix3.' and beetre.BCCOD=bcetre.bccod and beetre.BCEXE=bcetre.BCEXE order by becod';
	$cur= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($cur);




	if ( $row_Recordset1 != null ) 
	{
			while (odbc_fetch_row($cur))
			{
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
			$numfact =odbc_result($cur,9);
			$datefact =substr(odbc_result($cur,10),6,2).'/'.substr(odbc_result($cur,10),4,2).'/'.substr(odbc_result($cur,10),0,4);
			$frscod=odbc_result($cur,11);
			
			$reqfrs="select * from frs where frscod=".$frscod;
			$curfrs= odbc_exec($cnx,$reqfrs);
			$nomfrs= substr(odbc_result($curfrs,2),0,20);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$codbc1."</td><td>".$exebc1."</td><td>".$frscod.':'.$nomfrs."</td><td>".$numfact."</td><td>".$datefact."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a></td>";
			echo" <td align='center'>Supprimer</td>"; 
				if(($nbval==1)&&($etatcod==1))
			echo" <td align='center'><a href=\"val_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Valoriser BE\"><font size=\"2\">[Valoriser]</font></a></td>";
			else
			echo" <td align='center'>Valoriser</td>"; 
			echo "</tr>";	
			}
			echo  "</table></td></tr></table>";
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Bon d entr&eacute;e inexistant ! </tr></table>';
} 

	$req="select BECOD, BEEXE, beetre.BCCOD, beetre.BCEXE, beetre.ETBONCOD , BEDATE , BEDATREC ,BEDATEVAL , BENFACT, BEDATFACT , bcetre.FRSCOD from beetre, bcetre  where beexe =".$_SESSION['exe']." and beetre.BCCOD=bcetre.bccod and beetre.BCEXE=bcetre.BCEXE order by becod";
	$cur= odbc_exec($cnx,$req);

?>

		<div id="container">
			<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example" width="80">
	<thead>
		<tr>
			<th>Num&eacute;ro BE</th>
			<th>Num&eacute;ro BC</th>
			<th>N&deg; Facture</th>
			<th>Date Facture</th>
			<th>Date cr&eacute;ation BE</th>
			<th>Date cr&eacute;ation BE</th>
		</tr>
	</thead>
	<tbody>
<?php while ($tab = odbc_fetch_array($cur)) {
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
			$numfact =odbc_result($cur,9);
			$datefact =substr(odbc_result($cur,10),6,2).'/'.substr(odbc_result($cur,10),4,2).'/'.substr(odbc_result($cur,10),0,4);


 ?>
		<tr class="even gradeC">
			<td><?php echo $tab['BECOD']  . "/" .  $tab['BEEXE']; ?></td>
			<td><?php echo $tab['BCCOD']  . "/" .  $tab['BCEXE']; ?></td>
			<td><?php echo $tab['BEDATE']; ?></td>
			<td class="center"><?php echo "<a href=\"consul_be_etr.php?code=".$cod."&exebe=".$exe."\"title=\"Consulter la DP\"><font size=\"2\">[Consulter]</font></a>"; ?></td>
			<td class="center"><?php echo $datefact; ?></td>
			<td class="center"><?php echo $datefact; ?></td>
		</tr>
  
<?php } ?>
	</tbody>
	<tfoot>
		<tr>
			<th>Num&eacute;ro BE</th>
			<th>Num&eacute;ro BC</th>
			<th>N&deg; Facture</th>
			<th>Date Facture</th>
			<th>Date cr&eacute;ation BE</th>
			<th>Date cr&eacute;ation BE</th>
		</tr>
	</tfoot>
</table>
			</div>
		</div>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>