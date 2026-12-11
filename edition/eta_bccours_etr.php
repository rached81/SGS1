<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

if (empty($_GET['page']))
{ $numpage=1; }
else
{ $numpage=$_GET['page']; }
?>
<head>
<title>Liste  des Bons de Commande en cours</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_bc.php';
}
function JSRetour() {
window.location = 'eta_bc.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="get">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Liste  des Bons de Commande etrang&eacute;s en cours</p><br></div></td></tr>
	<tr><td><input type="button" name="retour" value="Suivi BC" onClick="Javascript:JSRetour();"/></td></tr>
	<tr><td>
<?php
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;
$back_color1= "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;  
$bgcolor0= "#CCCCCC" ;                         
                          
$bgcolor = $back_color4;
//$dateacc =date("Ymd");
$dateacc1 =date("Ymd");
$reqnb="select count(*) from bcetre where ETATCOD =03 and bcEXE=".$_SESSION['exe'];
//echo $reqnb;
$curnb= odbc_exec($cnx,$reqnb);
$nbtot =odbc_result($curnb,1);
if ($nbtot>0)
{
	$tabdp=array();
	if($numpage==NULL)
	$numpage=1;
	$totpage=ceil($nbtot/10);
	//$page=1;
	?>
	<table width="90%" align="center">
		<tr>
			<td colspan="4" align="left"><span class="Libelle_violet">Nombre total des pages = <?php echo $totpage;?></span></td>
			<!--<td align="center"><a href="edite_dappcours_etr.php" title="Imprimer l'&eacute;tat" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>-->
			<td colspan="6" align="right"><span class="Libelle_violet">Nombre total des Commandes = <?php echo $nbtot;?></span></td>
		</tr>
	<tr>
		<td width="20%"><span class="Libelle">Page num&eacute;ro: <?php echo $numpage;?></span></td>
		<td width="20%"><input type="text" name="page" value="<?php echo $numpage;?>" size="5" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"><input type="submit" value="GO"></td>
	<?php 
	if($numpage==1)
	{
	?>
	  <td width="15%"><img src="../images/fleche_gauche2_g.gif" height="15"/></td>
	  <td width="15%"><img src="../images/fleche_gauche_g.gif" height="15"/></td>
	<?php }
	else
	{
	?>
	<td width="15%"><a href="eta_bccours_etr.php?page=1" title="Première page"><img src="../images/fleche_gauche2.gif" height="15"/></a>&nbsp;<a href="eta_bccours_etr.php?page=1" title="Première page">D&eacute;but</a></td>
	<td width="15%"><a href="eta_bccours_etr.php?page=<?php echo $numpage-1;?>" title="Page pr&eacute;cedente"><img src="../images/fleche_gauche.gif" height="15"/></a>&nbsp;<a href="eta_bccours_etr.php?page=<?php echo $numpage-1;?>" title="Page pr&eacute;cedente">Pr&eacute;c&eacute;dent</a></td>
	<?php }
	?>
	<?php 
	if($numpage==$totpage)
	{
	?>
	  <td width="15%"><img src="../images/fleche_droite2_g.gif" height="15"/></td>
	  <td width="15%"><img src="../images/fleche_droite_g.gif" height="15"/></td>
	<?php }
	else
	{
	?>
	<td width="15%" valign="middle"><a href="eta_bccours_etr.php?page=<?php echo $numpage+1;?>" title="Page suivante">Suivant</a>&nbsp;<a href="eta_bccours_etr.php?page=<?php echo $numpage+1;?>" title="Page suivante"><img src="../images/fleche_droite.gif" height="15"/></a></td>
	<td width="15%"><a href="eta_bccours_etr.php?page=<?php echo $totpage;?> " title="Dernière page">fin</a>&nbsp;<a href="eta_bccours_etr.php?page=<?php echo $totpage;?> " title="Dernière page"><img src="../images/fleche_droite2.gif" height="15"/></a></td>
	<?php }
	?>
	 </tr>
	</table>
	<?php //echo $totpage.'///';
	$req="select * from bcetre  where ETATCOD =03 and bcEXE=".$_SESSION['exe']." order by bccod";
	//echo $req;
	$cur= odbc_exec($cnx,$req);
	echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr><td width=\"100%\" ><table border=0>";
	echo'<tr align="center">
	<td width="3%"><span class="Libelle">Num</span></td>
	<td width="3%"><span class="Libelle">Exercice</span></td>
	<td width="3%"><span class="Libelle">DP</span></td>
	<td width="30%"><span class="Libelle">Fournisseur</span></td>	
	<td width="5%"><span class="Libelle">Date cr&eacute;ation</span></td>
	<td width="5%"><span class="Libelle"> DL </span></td>
	<td width="10%"><span class="Libelle">Code art</span></td>
	<td width="10%"><span class="Libelle">Reference</span></td>
	<td width="40%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="7%"><span class="Libelle">Qte Comm</span></td></tr>';
	//$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	$i=1;	
	while (odbc_fetch_row($cur))
	{
		$tabdp[$i][1] =odbc_result($cur,1);
		$tabdp[$i][2] =odbc_result($cur,2);
		$tabdp[$i][3] =odbc_result($cur,3);
		$tabdp[$i][4] =odbc_result($cur,4);
		$tabdp[$i][5] =odbc_result($cur,6);
		$tabdp[$i][6] =odbc_result($cur,9);
		$tabdp[$i][8] =odbc_result($cur,11);

		//$tabdp[$i][6] =odbc_result($cur,6);
		$aa=substr($tabdp[$i][5],0,4);
		$mm=substr($tabdp[$i][5],4,2);
		$jj=substr($tabdp[$i][5],6,2);
		$tabdp[$i][7]=$jj.'/'.$mm.'/'.$aa;	
		$reqfrs="select * from frs where frscod =".$tabdp[$i][6];
		$curfrs= odbc_exec($cnx,$reqfrs );
		$frslib[$i]= substr(odbc_result($curfrs,2),0,30);
		/*if($typ==01)	
		$tabdp[$i][6] ='Locale';
		else
		 if ($typ==02)
		 $tabdp[$i][6] ='Etranger';	
		 else
		 $tabdp[$i][6] ='March&eacute;';*/	
		$i+=1;
	}
	$nbbc=$i-1;
	for ($j=(($numpage-1)*10)+1; $j<=(($numpage)*10);$j++)
	{	
		//echo "j".$j;
		if($j<=$nbtot)
		{
		if ($tabdp[$j][1]!=NULL)
		{
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$tabdp[$j][1]."</td><td>".$tabdp[$j][2]."</td><td>".$tabdp[$j][3]."/".$tabdp[$j][4]."</td><td>".$tabdp[$j][6].':'.$frslib[$j]."</td><td>".$tabdp[$j][7]." J</td><td align='right'>".$tabdp[$j][8]."</td><td colspan=\"4\" width=\"67%\"  ><table width='100%'>";
		
		//recherche des articles
		$reqart="select * from bcetrd where bccod =".$tabdp[$j][1]." and bcexe=".$tabdp[$j][2]." order by bcSEQ";
		//echo $reqart;
		$curart= odbc_exec($cnx,$reqart);
		while (odbc_fetch_row($curart))
		{
			$artcod =odbc_result($curart,3);	
			$qtecom =odbc_result($curart,5);	
			$artref =odbc_result($curart,8);	
			$reqlib="select * from art where artcod =".$artcod;
			$curlib= odbc_exec($cnx,$reqlib );
			$row_Recordsetart1 = odbc_fetch_row($curlib);
			if ( $row_Recordsetart1 != null ) 
			{
				$artlib = odbc_result($curlib,24);
			}
			$reqref="select * from dpetrd where artcod =".$artcod."  and dpcod=".$tabdp[$j][3]." and dpexe=".$tabdp[$j][4];
			$curref= odbc_exec($cnx,$reqref );
			$artref = odbc_result($curref,9);
				$bgcolor0==$back_color2 ? $bgcolor0=$back_color1 : $bgcolor0=$back_color2;

			echo "<tr bgcolor=\"".$bgcolor0."\"><td width='15%'>".$artcod."</td><td width='25%'>".$artref."</td><td width='50%'>".$artlib."</td>
			<td width='20%' align='right'>".number_format($qtecom,0,'','.')."</td></tr>";
		}
		echo "</table></td></tr>";	
		}
		}
	}

	echo '</table>';
}
else
echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste vide ! </tr></table>';
?>
</td></tr></table>
</form>
</html>