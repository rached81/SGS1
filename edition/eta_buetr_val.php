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
<title>Liste  des entr&eacute;es locales valoris&eacute;es</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_be_etr.php';
}
function JSRetour() {
window.location = 'eta_be_etr.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Liste  des Entr&eacute;es Etrang&egrave;res Valoris&eacute;es </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<?php 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;
$back_color1 = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;  
$bgcolor0= "#CCCCCC" ;                         
                          
$bgcolor = $back_color4;
//$dateacc =date("Ymd");
$dateacc1 =date("Ymd");
$reqnb="select count(*) from beetre where ETBONCOD =11 and beEXE=".$_SESSION['exe'];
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
	<tr><td colspan="4" align="center"><span class="Libelle_violet">Nombre total des pages =<?php echo $totpage;?></span></td>
	  <td align="center"><a href="edite_buetr_val.php" title="Imprimer l'&eacute;tat" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	</tr>
	<tr><td width="15%"><span class="Libelle">Page num&eacute;ro: <?php echo $numpage;?></span></td>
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
	<td width="6%"><a href="eta_buetr_val.php?page=1" title="Première page"><img src="../images/fleche_gauche2.gif" height="15"/></a></td>
	<td width="8%"><a href="eta_buetr_val.php?page=<?php echo $numpage-1;?>" title="Page pr&eacute;cedente"><img src="../images/fleche_gauche.gif" height="15"/></a></td>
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
	<td width="7%"><a href="eta_buetr_val.php?page=<?php echo $numpage+1;?>" title="Page suivante"><img src="../images/fleche_droite.gif" height="15"/></a></td>
	<td width="33%"><a href="eta_buetr_val.php?page=<?php echo $totpage;?> " title="Dernière page"><img src="../images/fleche_droite2.gif" height="15"/></a></td>
	<?php }
	?>
	 </tr>
	</table>
	<?php //echo $totpage.'///';
	$req="select * from beetre  where ETBONCOD =11 and beEXE=".$_SESSION['exe']." order by becod";
	//echo $req;
	$cur= odbc_exec($cnx,$req);
	?>
	<table border="1" align="center" cellpadding="1" cellspacing="0" width="95%" ><tr><td width="100%" ><table border=0>
	
	<tr align='center'>
	<td width='5%'><span class=\"Libelle\">Num</span></td>
	<td width='5%'><span class=\"Libelle\">Exercice</span></td>
	<td width='5%'><span class=\"Libelle\">B.C</span></td>
	<td width='5%'><span class=\"Libelle\">Date cr&eacute;at</span></td>
	<td width='5%'><span class=\"Libelle\">Date Valori</span></td>
	<td width='5%'><span class=\"Libelle\">Magasin</span></td>
	<td colspan="8" width='70%'><table width="100%"><tr><td width="10%"><span class=\"Libelle\">Code art</span></td><td width="45%"><span class=\"Libelle\">D&eacute;signation</span></td><td width="7%"><span class=\"Libelle\">Qte</span></td><td width="7%"><span class=\"Libelle\">QteSP</span></td><td width="7%"><span class=\"Libelle\">Qte Ano</span></td><td width="7%"><span class=\"Libelle\">PUHT</span></td><td width="7%"><span class=\"Libelle\">Rem</span></td><td width="7%"><span class=\"Libelle\">TVA</span></td></tr></table></td>
	</tr>
	
	<?php 
	//$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	$i=1;	
	while (odbc_fetch_row($cur))
	{
		$tabdp[$i][1] =odbc_result($cur,1);
		$tabdp[$i][2] =odbc_result($cur,2);
		
		$tabdp[$i][3] =odbc_result($cur,3);
		$tabdp[$i][4]=odbc_result($cur,4);
		$tabdp[$i][5]=substr(odbc_result($cur,7),6,2).'/'.substr(odbc_result($cur,7),4,2).'/'.substr(odbc_result($cur,7),0,4);
		$tabdp[$i][6]=substr(odbc_result($cur,8),6,2).'/'.substr(odbc_result($cur,8),4,2).'/'.substr(odbc_result($cur,8),0,4);
		$tabdp[$i][7]=odbc_result($cur,19);
		
			
		$i+=1;
	}
	
	for ($j=(($numpage-1)*10)+1; $j<(($numpage)*10);$j++)
	{	
		//echo "j".$j;
		if($j<=$nbtot)
		{
		if ($tabdp[$j][1]!=NULL)
		{
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$tabdp[$j][1]."</td><td>".$tabdp[$j][2]."</td><td>".$tabdp[$j][3].'/'.$tabdp[$j][4]."</td><td>".$tabdp[$j][5]."</td><td>".$tabdp[$j][6]."</td><td>".$tabdp[$j][7]."</td><td colspan=\"8\"><table width='100%'>";
		
		//recherche des articles
		$reqart="select * from beetrd where becod =".$tabdp[$j][1]." and beexe=".$tabdp[$j][2]." order by beSEQ";
		//echo $reqart;
		$curart= odbc_exec($cnx,$reqart);
		while (odbc_fetch_row($curart))
		{
			$artcod =odbc_result($curart,4);	
			$qte =odbc_result($curart,5);
			$qtesp =odbc_result($curart,6);
			$qteanom =odbc_result($curart,7);	
			$pufact =odbc_result($curart,10);
			$rem =odbc_result($curart,13);
			$tva =odbc_result($curart,11);	
			
			$reqlib="select * from art where artcod =".$artcod;
			$curlib= odbc_exec($cnx,$reqlib );
			$row_Recordsetart1 = odbc_fetch_row($curlib);
			if ( $row_Recordsetart1 != null ) 
			{
				$artlib = odbc_result($curlib,24);
			}
				$bgcolor0==$back_color2 ? $bgcolor0=$back_color1 : $bgcolor0=$back_color2;

			echo "<tr bgcolor=\"".$bgcolor0."\"><td width='10%'>".$artcod."</td><td width='45%'>".$artlib."</td><td width='7%'>".$qte."</td><td width='7%'>".number_format($qtesp,0,',','.')."</td><td width='7%'>".number_format($qteanom,0,',','.')."</td> <td width='7%'>".number_format($pufact,3,',','.')."</td><td width='7%'>".number_format($rem,0,',','.')."</td><td width='7%'>".number_format($tva,0,',','.')."</td></tr>";
		}
		echo "</table></td></tr>";	
		}
		}
	}

	echo '<tr><td></td><td width="17%" colspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td></td><td></td></tr></table>';
}
else
echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste vide ! <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td></tr></table>';
?>
</td></tr></table>
    </font>
</html>