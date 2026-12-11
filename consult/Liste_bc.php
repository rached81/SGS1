<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

$dateacc =date("Ymd");

if(empty($_GET['grp']))
$codgroup=01;
else
$codgroup=$_GET['grp'];


/*
$grp="select * from grp where grpcod =".$codgroup;
$curgrp=odbc_exec($cnx,$grp);
$nomgrp=odbc_result($curgrp,2);
$debut=$codgroup*1000000;
$fin=($codgroup+1)*1000000;*/
?>
<head>
<title>Liste</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Titre</div></td></tr>
</table>
<br>
<table align="center">
	<!--<tr><td colspan="31" align="center"><span class="Libelle_violet">Groupe <?php // echo $codgroup.' : '.$nomgrp;?> </span></td></tr>-->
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
<table width="90%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="10%"><span class="Libelle">xxxx</span></td>
		<!--<td width="32%"><span class="Libelle">Nom</span></td>-->
		<td width="10%"><span class="Libelle">xxxx</span></td>
	</tr>
<?php 
//$reqlistart="select * from ART where artcod > ".$debut." and artcod < ".$fin." and etatcod=1";
//$reslistart= odbc_exec($cnx,$reqlistart);

//$req_gsk="select dapd.dapcod,dapd.dapexe from dape,dapd where dapd.dapcod >= 01000000 and dapd.dapcod < 02000000 and dapd.dapcod=dape.dapcod and dapd.dapexe=dape.dapexe and dape.etboncod = 03 ";
//$req_gsk="select dapd.dapcod,dapd.dapexe,dapd.artcod from dapd,dape where dapd.artcod >= 84000000 and dapd.artcod < 85000000 and dapd.dapcod=dape.dapcod and dapd.dapexe=dape.dapexe and dape.etboncod in (01, 03, 07) order by dapd.dapexe ";

//$req_liste="select * from PRCL where bcexe= 2011 and etatcod = 06 order by bccod";
//$req_liste="select * from PRCL where PRCDEP = 'A'";
//$req_liste="select * from PRCL where PRCBUS >'0000' and PRCBUS < '9999'";
$req_liste="select * from PRCL where PRCETAT =1 and PRCBUS >'0000' and PRCBUS < '9999'";
$res_liste= odbc_exec($cnx,$req_liste);

$req_liste2="select count(*) from PRCL where PRCETAT =1 and PRCBUS >'0000' and PRCBUS < '9999' and PRCDEP='K' ";
$res_liste2= odbc_exec($cnx,$req_liste2);
$nb1 =odbc_result($res_liste2,1);

echo "Nombre = ".$nb1;
//$req_liste2="select * from bcetre where bcexe= 2011 and etatcod = 01 order by bccod";
//$res_liste2= odbc_exec($cnx,$req_liste2);

//		echo 'LOCAL';
while (odbc_fetch_row($res_liste))     
{
	$ch1 =odbc_result($res_liste,1);
	$ch6  =odbc_result($res_liste,6);
	$ch24  =odbc_result($res_liste,24);
	$ch25  =odbc_result($res_liste,25);
		echo '<tr>';
//		echo '<td>'.$code.'/'.$exe.'</td>';
		echo '<td>'.$ch1.'</td>';
//		echo '<td>'.$ch2.'</td>';
//		echo '<td>'.$ch3.'</td>';
//		echo '<td>'.$ch4.'</td>';
		echo '<td>'.$ch6.'</td>';
		echo '<td>'.$ch24.'</td>';
		echo '<td>'.$ch25.'</td>';
		echo '</tr>';
}
?>  
<!--<tr>
  <td colspan="3">Montant Total Groupe<?php //echo $codgroup.' : '.$nomgrp;?></td>
  <td><?php //echo $somme;?></td>
</tr>-->
</table>
</html>