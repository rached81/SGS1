<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
//require("../timer.php");

$dateacc =date("Ymd");

if(empty($_GET['grp']))
$codgroup=55;
else
$codgroup=$_GET['grp'];



$grp="select * from grp where grpcod =".$codgroup;
$curgrp=odbc_exec($cnx,$grp);
$nomgrp=odbc_result($curgrp,2);

$debut=$codgroup*1000000;
$fin=($codgroup+1)*1000000;

?>
<head>
<title>Consommation</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consommation</div></td></tr>
</table>
<br>
<table align="center">
	<tr><td colspan="31" align="center"><span class="Libelle_violet">Groupe <?php echo $codgroup.' : '.$nomgrp;?> </span></td></tr>
<!--	<tr>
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
-->	<!--<tr>
		<td colspan="20"><a href="edite_val_fin.php?grp=<?php //echo $codgroup;?>" target="_blank">Imprimer</a> <a href="edite_val_fin.php?grp=<?php// echo //$codgroup;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	</tr>-->
</table>
	<br><br>
<table width="80%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="10%"><span class="Libelle">Code ART</span></td>
		<td width="30%"><span class="Libelle">Libelle</span></td>
		<td width="10%"><span class="Libelle">QTE</span></td>
		<td width="10%"><span class="Libelle">CODE BCN</span></td>
		<td width="10%"><span class="Libelle">DATE BCN</span></td>
		<td width="10%"><span class="Libelle">DATE VALIDATION BCN</span></td>
		<!--<td width="32%"><span class="Libelle">Nom</span></td>-->
		<!--<td width="10%"><span class="Libelle">***</span></td>-->
		<!--<td width="10%"><span class="Libelle">Valeur PUMP fin ann&eacute;e</span></td>-->
	    <!--<td width="20%"><span class="Libelle">*h*</span></td>-->
	</tr>
<?php 
//$reqlistart="select * from ART where artcod > ".$debut." and artcod < ".$fin." and etatcod=1";
//$reslistart= odbc_exec($cnx,$reqlistart);

//$req_gsk="select dapd.dapcod,dapd.dapexe from dape,dapd where dapd.dapcod >= 01000000 and dapd.dapcod < 02000000 and dapd.dapcod=dape.dapcod and dapd.dapexe=dape.dapexe and dape.etboncod = 03 ";
//$req_gsk="select bcnd.artcod,SUM(bcnd.bcnqliv),bcnd.bcncod
$req_gsk="select bcnd.artcod,bcnd.bcnqliv,bcnd.bcncod
from bcnd
where bcnd.artcod >=".$debut." and bcnd.artcod < ".$fin." and bcnd.ETBONCOD = 8 and bcnd.bcnexe=2012
order by bcnd.artcod";
//GROUP BY bcnd.artcod";
//order by bcnd.artcod";
//echo $req_gsk;
$reslistart= odbc_exec($cnx,$req_gsk);

$somme=0;
while (odbc_fetch_row($reslistart))     
{
	$code =odbc_result($reslistart,1);
	$stk =odbc_result($reslistart,2);
	$ch3 =odbc_result($reslistart,3);
//	$ch4 =odbc_result($reslistart,3);

//	$pump_1 =odbc_result($reslistart,3);

//	$nom =odbc_result($reslistart,24);
//	$req="select sum(STKACT)  from stk where artcod=".$code." and stkexe=".$_SESSION['exe'];
//	$cur= odbc_exec($cnx,$req);
//	$stk =odbc_result($cur,1);

//	$pump_1 =odbc_result($reslistart,16);
//	$tot_pump_1=$pump_1*(int)$stk;
//	$somme=$somme+$tot_pump_1;
$req_dd="select bcne.bcndate,bcne.bcndval from BCNE where bcne.bcncod 	=".$ch3." and bcne.bcnexe=2012";
//echo $req_dd;
$res_dd= odbc_exec($cnx,$req_dd);

	$ch4 =odbc_result($res_dd,1);
	$ch5 =odbc_result($res_dd,2);
	$date1=substr($ch4,6,2).'/'.substr($ch4,4,2).'/'.substr($ch4,0,4);
	$date2=substr($ch5,6,2).'/'.substr($ch5,4,2).'/'.substr($ch5,0,4);

$req_lib="select artlib from art where artcod=".$code;
$res_lib= odbc_exec($cnx,$req_lib);

	$ch2 =odbc_result($res_lib,1);

		echo '<tr>
					<td>'.$code.'</td>
					<td>'.$ch2.'</td>
					<td align="right">'.$stk.'</td>
					<td align="right">'.$ch3.'/2012</td>
					<td align="right">'.$date1.'</td>
					<td align="right">'.$date2.'</td>
				</tr>';
//					<td align="right">&nbsp;'.$pump_1.'</td>
//					<td align="right">'..'&nbsp;</td>
//					<td align="right">&nbsp;'.$tot_pump_1.'</td>
//					<td>'.$nom.'</td>
//					<td>&nbsp;</td>
}
?>  
<!--<tr>
  <td colspan="3">Montant Total Groupe<?php //echo $codgroup.' : '.$nomgrp;?></td>
  <td><?php //echo $somme;?></td>
</tr>-->
</table>
</html>