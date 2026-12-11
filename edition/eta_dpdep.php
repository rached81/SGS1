<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$numpage=$_GET['page'];
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Style4 {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
.Style3 {
	font-size: 12px;
	font-family: Arial, Helvetica, sans-serif;
	color: #CC00CC;
}

-->
</style>
<script language="Javascript">

function JSAnnuler() {
window.location = 'eta_dp.php';
}
function JSRetour() {
window.location = 'eta_dp.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Liste  des Demande de Prix date limite d&eacute;pac&eacute;e</p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td><?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
//$dateacc =date("Ymd");
$dateacc1 =date("Ymd");
$reqnb="select count(*) from dpe where dpdlimit <'".$dateacc1."' and TCVALIDE=0";
//echo $reqnb;
$curnb= odbc_exec($cnx,$reqnb);
$nbtot =odbc_result($curnb,1);
if ($nbtot>0)
{
	$tabdp=array();
	if($numpage==NULL)
	$numpage=1;
	$totpage=($nbtot-($nbtot%10))/10 +1;
	//$page=1;
	?>
	<table width="51%" align="center">
	<tr><td colspan="4" align="center"><span class="Style3">Nombre total des pages =<?php echo $totpage;?></span></td>
	  <td align="center"><a href="edite_dpdep.php" title="Imprimer l'&eacute;tat" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	</tr>
	<tr><td width="15%"><span class="Style2">Page num&eacute;ro: <?php echo $numpage;?></span></td>
	<?php 
	if($numpage==1)
	{
	?>
	  <td width="8%"><img src="../images/fleche_gauche2_g.gif" height="15"/></td>
	  <td width="8%"><img src="../images/fleche_gauche_g.gif" height="15"/></td>
	<?php }
	else
	{
	?>
	<td width="6%"><a href="eta_dpdep.php?page=1" title="Première page"><img src="../images/fleche_gauche2.gif" height="15"/></a></td>
	<td width="8%"><a href="eta_dpdep.php?page=<?php echo $numpage-1;?>" title="Page pr&eacute;cedente"><img src="../images/fleche_gauche.gif" height="15"/></a></td>
	<?php }
	?>
	<?php 
	if($numpage==$totpage)
	{
	?>
	  <td width="6%"><img src="../images/fleche_droite2_g.gif" height="15"/></td>
	  <td width="9%"><img src="../images/fleche_droite_g.gif" height="15"/></td>
	<?php }
	else
	{
	?>
	<td width="7%"><a href="eta_dpdep.php?page=<?php echo $numpage+1;?>" title="Page suivante"><img src="../images/fleche_droite.gif" height="15"/></a></td>
	<td width="33%"><a href="eta_dpdep.php?page=<?php echo $totpage;?> " title="Dernière page"><img src="../images/fleche_droite2.gif" height="15"/></a></td>
	<?php }
	?>
	 </tr>
	</table>
	<?php //echo $totpage.'///';
	$req="select * from dpe  where dpdlimit <'".$dateacc1."' and TCVALIDE=0 order by dpcod";
	//echo $req;
	$cur= odbc_exec($cnx,$req);
	echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
	echo"<tr align='center'>
	<td width='15%'><span class=\"Style2\">Num</span></td>
	<td width='10%'><span class=\"Style2\">Exercice</span></td>
	<td width='15%'><span class=\"Style2\">Date cr&eacute;ation</span></td>
	<td width='20%'><span class=\"Style2\">Delais de r&eacute;ponse</span></td>
	<td width='15%'><span class=\"Style2\">Nb FRS contact&eacute;</span></td>
	<td width='15%'><span class=\"Style2\">Nb offre r&eacute;&ccedil;us</span></td></tr>";
	$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	$i=1;	
	while (odbc_fetch_row($cur))
	{
		$tabdp[$i][1] =odbc_result($cur,1);
		$tabdp[$i][2] =odbc_result($cur,2);
		$tabdp[$i][3] =odbc_result($cur,3);
		$tabdp[$i][4]=odbc_result($cur,12);
		$aa=substr($tabdp[$i][3],0,4);
		$mm=substr($tabdp[$i][3],4,2);
		$jj=substr($tabdp[$i][3],6,2);
		$tabdp[$i][5]=$jj.'/'.$mm.'/'.$aa;
		
		//comptage des fournisseurs contact&eacute;s
		$reqfrs="select count(*) from dpfrs  where dpcod =".$tabdp[$i][1]." and dpexe=".$tabdp[$i][2];
		//echo $req;
		$curfrs= odbc_exec($cnx,$reqfrs);
		$tabdp[$i][6]=odbc_result($curfrs,1);
		//comptage des offres re&ccedil;us
		$reqoff="select count(*) from offe  where dpcod =".$tabdp[$i][1]." and dpexe=".$tabdp[$i][2];
		//echo $req;
		$curoff= odbc_exec($cnx,$reqoff);
		$tabdp[$i][7]=odbc_result($curoff,1);
		//////
		$i+=1;
	}
	
	for ($j=($numpage-1)*10; $j<(($numpage)*10);$j++)
	{
		if ($tabdp[$j][1]!=NULL)
		{
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$tabdp[$j][1]."</td><td>".$tabdp[$j][2]."</td><td>".$tabdp[$j][5]."</td><td>".$tabdp[$j][4]." Jours</td>";
		echo" <td align='center'>".$tabdp[$j][6]."</td>";
		echo" <td align='center'>".$tabdp[$j][7]."</td></tr>";		
		}
	}
	
	echo '<tr><td></td><td></td><td width="17%"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td></td><td></td></tr></table>';
}
else
echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste vide ! <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td></tr></table>';

?>
</td></tr></table>
    </font>

</html>