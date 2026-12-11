<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$dateacc =date("Ymd");

if(empty($_GET['groupe']))
$codgroup=10; // 1er groupe ferre
else
$codgroup=$_GET['groupe'];
$grp="select * from grp where grpcod =".$codgroup;
$curgrp=odbc_exec($cnx,$grp);
$nomgrp=odbc_result($curgrp,2);
$debut=$codgroup*1000000;
//$fin= 98002000;
$fin=($codgroup+1)*1000000;
?>
<head>
<title>Liste des articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Valorisation Liste des articles</p></div></td></tr>
</table>

<table align="center">
	<tr><td colspan="31" align="center"><span class="Libelle_violet">Groupe <?php echo $codgroup.' : '.$nomgrp;?> </span></td></tr>
	<tr>
		<td><a href="val_fin.php?groupe=01" title="Groupe 01"><img src="../images/01_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=02" title="Groupe 02"><img src="../images/02_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=03" title="Groupe 03"><img src="../images/03_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=04" title="Groupe 04"><img src="../images/04_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=06" title="Groupe 06"><img src="../images/06_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=07" title="Groupe 07"><img src="../images/07_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=10" title="Groupe 10"><img src="../images/10.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=11" title="Groupe 11"><img src="../images/11_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=12" title="Groupe 12"><img src="../images/12_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=17" title="Groupe 17"><img src="../images/17_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=24" title="Groupe 24"><img src="../images/24_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=27" title="Groupe 27"><img src="../images/27_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=55" title="Groupe 55"><img src="../images/55.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=65" title="Groupe 65"><img src="../images/65.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=67" title="Groupe 67"><img src="../images/67_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=68" title="Groupe 68"><img src="../images/68.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=77" title="Groupe 77"><img src="../images/77.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=80" title="Groupe 80"><img src="../images/80.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=81" title="Groupe 81"><img src="../images/81.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=82" title="Groupe 82"><img src="../images/82.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=83" title="Groupe 83"><img src="../images/83.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=84" title="Groupe 84"><img src="../images/84_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=88" title="Groupe 88"><img src="../images/88_1.png" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=90" title="Groupe 90"><img src="../images/90.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=91" title="Groupe 91"><img src="../images/91.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=92" title="Groupe 92"><img src="../images/92.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=93" title="Groupe 93"><img src="../images/93.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=94" title="Groupe 94"><img src="../images/94.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=95" title="Groupe 95"><img src="../images/95.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=96" title="Groupe 96"><img src="../images/96_b.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=97" title="Groupe 97"><img src="../images/97.jpg" height="20"/></a></td>
		<td><a href="val_fin.php?groupe=98" title="Groupe 98"><img src="../images/98.jpg" height="20"/></a></td>
	</tr>
<!--	<tr>
		<td colspan="20"><a href="edite_val_fin.php?grp=<?php echo $codgroup;?>" target="_blank">Imprimer</a><a href="edite_val_fin.php?grp=<?php echo $codgroup;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
		<td><a href="edite_2427.php">27</a></td>
		<td>&nbsp;</td>
		<td><a href="edite_17.php">17</a></td>
		<td>&nbsp;</td>
		<td><a href="edite_6164.php">FB</a></td>
	</tr>-->
</table>
	<br>
<table width="90%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="8%"><span class="Libelle">Code</span></td>
		<td width="32%"><span class="Libelle">Nom</span></td>
		<td width="10%"><span class="Libelle">QTE Stock (I) </span></td>
		<td width="10%"><span class="Libelle">QTE Stock (E) </span></td>
		<td width="10%"><span class="Libelle">QTE Stock (S) </span></td>
		<td width="10%"><span class="Libelle">QTE Stock (F) </span></td>
		<td width="10%"><span class="Libelle">Valeur PUMP</span></td>
		<!--<td width="10%"><span class="Libelle">Valeur PUMP fin ann&eacute;e</span></td>-->
	    <td width="20%"><span class="Libelle">Valeur Total (I) </span></td>
	    <td width="20%"><span class="Libelle">Valeur Total (E) </span></td>
	    <td width="20%"><span class="Libelle">Valeur Total (S) </span></td>
	    <td width="20%"><span class="Libelle">Valeur Total (F) </span></td>
	    <td width="20%"><span class="Libelle">******* </span></td>
	</tr>
<?php 
$reqlistart="select * from ART where artcod > ".$debut." and artcod < ".$fin." and etatcod=1";
$reslistart= odbc_exec($cnx,$reqlistart);
$somme_i=0;
$somme_e=0;
$somme_s=0;
$somme=0;

while (odbc_fetch_row($reslistart))     
{
	$code =odbc_result($reslistart,1);
	$nom =odbc_result($reslistart,24);
//	$req="select sum(STKACT)  from stk where artcod=".$code." and stkexe=".$_SESSION['exe'];
	$req="select sum(STKINIT),sum(STKENT),sum(STKSORT),sum(STKACT)  from stk where artcod=".$code." and stkexe= 2011 ";
	$cur= odbc_exec($cnx,$req);

	$stk_i =odbc_result($cur,1);
	$stk_e =odbc_result($cur,2);
	$stk_s =odbc_result($cur,3);
	$stk =odbc_result($cur,4);

	$pump_1 =odbc_result($reslistart,16);
	$tot_pump_1_i=$pump_1*(int)$stk_i;
	$tot_pump_1_e=$pump_1*(int)$stk_e;
	$tot_pump_1_s=$pump_1*(int)$stk_s;
	$tot_pump_1=$pump_1*(int)$stk;

	$somme_i=$somme_i+$tot_pump_1_i;
	$somme_e=$somme_e+$tot_pump_1_e;
	$somme_s=$somme_s+$tot_pump_1_s;
	$somme=$somme+$tot_pump_1;

//$req_pup="select * from HISTPUMP where artcod=".$code." and datepump < 20120101 order by datepump DESC";
$req_pup="select * from HISTPUMP where artcod=".$code;
//echo $req_pup;
$res_pup = odbc_exec($cnx,$req_pup);
$nnb= odbc_num_rows($res_pup);
/*
 while($resultat = odbc_fetch_row($res_pup)) 
     { 
          echo '<p>Titre : '.$resultat[0].'. Texte : '.$resultat[1].'</p>'; 
     }  */
	 

//$row_Recordset1 = odbc_fetch_array($res_pup);

//	$ppu =odbc_result($row_Recordset1,2);
//	$ppu2 =odbc_result($row_Recordset1,3);

		echo '<tr>
					<td>'.$code.'</td>
					<td>'.$nom.'</td>
					<td align="right">'.(int)$stk_i.'&nbsp;</td>
					<td align="right">'.(int)$stk_e.'&nbsp;</td>
					<td align="right">'.(int)$stk_s.'&nbsp;</td>
					<td align="right">'.(int)$stk.'&nbsp;</td>
					<td align="right">&nbsp;'.$pump_1.'</td>
					<td align="right">&nbsp;'.$tot_pump_1_i.'</td>
					<td align="right">&nbsp;'.$tot_pump_1_e.'</td>
					<td align="right">&nbsp;'.$tot_pump_1_s.'</td>
					<td align="right">&nbsp;'.$tot_pump_1.'</td>
					<td align="right">&nbsp;'.$ppu2.'</td>
					<td align="right">&nbsp;'.$nnb.'</td>
				</tr>';
//					<td>&nbsp;</td>
// insertion pour le fichier VALFIN --action speciale---
//	$req_ins="insert into valfin values (".$code.", 0 , ".$stk.")";
//	$res_ins= odbc_exec($cnx,$req_ins);

}

?>  
<tr>
	<td colspan="7">&nbsp;</td>
	<td>&nbsp;<?php echo $somme_i;?></td>
	<td>&nbsp;<?php echo $somme_e;?></td>
	<td>&nbsp;<?php echo $somme_s;?></td>
	<td>&nbsp;<?php echo $somme;?></td>
</tr>
</table>
</html>