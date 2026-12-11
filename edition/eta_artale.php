<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("Ymd");

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
//echo $prof;


if(empty($_GET['groupe']))
{
	if ($prof==16)
	{	$codgroup=60;	}
	else 
	{	$codgroup=01;	}
}
else
$codgroup=$_GET['groupe'];
$grp="select * from grp where grpcod =".$codgroup;
$curgrp=odbc_exec($cnx,$grp);
$nomgrp=odbc_result($curgrp,2);
$debut=$codgroup*1000000;
$fin=($codgroup+1)*1000000;
//echo 'deb'.$debut.'fin'.$fin;


?>
<head>
<title>Liste des articles en alerte</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_dp.php';
}
function JSRetour() {
window.location = 'eta_dp.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Liste des articles en alerte</p></div></td></tr>
</table>
<?php
	if ($prof==16)
{
//echo "test";
}
else
{
?>
<table align="center">
	<tr><td colspan="31" align="center"><span class="Libelle_violet">Groupe <?php echo $codgroup.' : '.$nomgrp;?> </span></td></tr>
	<tr>
		<td><a href="eta_artale.php?groupe=01" title="Groupe 01"><img src="../images/01_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=02" title="Groupe 02"><img src="../images/02_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=03" title="Groupe 03"><img src="../images/03_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=04" title="Groupe 04"><img src="../images/04_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=05" title="Groupe 05"><img src="../images/05_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=06" title="Groupe 06"><img src="../images/06_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=07" title="Groupe 07"><img src="../images/07_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=08" title="Groupe 08"><img src="../images/08_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=10" title="Groupe 10"><img src="../images/10.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=11" title="Groupe 11"><img src="../images/11_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=12" title="Groupe 12"><img src="../images/12_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=17" title="Groupe 17"><img src="../images/17_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=24" title="Groupe 24"><img src="../images/24_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=27" title="Groupe 27"><img src="../images/27_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=55" title="Groupe 55"><img src="../images/55.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=65" title="Groupe 65"><img src="../images/65.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=67" title="Groupe 67"><img src="../images/67_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=68" title="Groupe 68"><img src="../images/68.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=77" title="Groupe 77"><img src="../images/77.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=80" title="Groupe 80"><img src="../images/80.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=81" title="Groupe 81"><img src="../images/81.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=82" title="Groupe 82"><img src="../images/82.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=83" title="Groupe 83"><img src="../images/83.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=84" title="Groupe 84"><img src="../images/84_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=88" title="Groupe 88"><img src="../images/88_1.png" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=90" title="Groupe 90"><img src="../images/90.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=91" title="Groupe 91"><img src="../images/91.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=92" title="Groupe 92"><img src="../images/92.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=93" title="Groupe 93"><img src="../images/93.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=94" title="Groupe 94"><img src="../images/94.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=95" title="Groupe 95"><img src="../images/95.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=96" title="Groupe 96"><img src="../images/96_b.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=97" title="Groupe 97"><img src="../images/97.jpg" height="20"/></a></td>
		<td><a href="eta_artale.php?groupe=98" title="Groupe 98"><img src="../images/98.jpg" height="20"/></a></td>
	</tr>
</table>
<?php } ?>
	<br><br>

<table width="90%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="07%" rowspan="2"><span class="Libelle">Code</span></td>
		<td width="30%" rowspan="2"><span class="Libelle">Nom</span></td>
		<td width="07%" rowspan="2"><span class="Libelle">Stock d'alert</span></td>
		<td width="07%" rowspan="2"><span class="Libelle">Stock Actuel</span></td>
		<td width="10%" rowspan="2"><span class="Libelle">Date Alert </span></td>
		<td width="5%" rowspan="2"><span class="Libelle">Ges </span></td>
	    <td width="20%" colspan="3"><span class="Libelle">Demande d'Approvisionnement </span></td>
	</tr>
	<tr align="center">
		<td>Num</td>
		<td>Date</td>
		<td>Qte</td>
	</tr>
<?php 
$seq=1;
$tabdap=array();
$nbdap=0;
//$reqhist1="select max(ALESEQ) from HISTALERT where ALEEXE=".$_SESSION['exe'];
$reqhist1="select max(ALESEQ) from HISTALERT";// where ALEEXE=".$_SESSION['exe'];
$curhist1= odbc_exec($cnx,$reqhist1);
$seq=odbc_result($curhist1,1);

//$reqhist2="select * from HISTALERT where ALEEXE=".$_SESSION['exe']." and artcod < ".$fin." and artcod > ".$debut." and ETATCOD=1 order by artcod";
$reqhist2="select * from HISTALERT where artcod < ".$fin." and artcod > ".$debut." and ETATCOD=1 order by artcod";//ALEEXE=".$_SESSION['exe']." and 
$curhist2= odbc_exec($cnx,$reqhist2);
while (odbc_fetch_row($curhist2))     
{
	$code =odbc_result($curhist2,1);
	$datealert =odbc_result($curhist2,2);
	$nbdap=0;
	//echo 'art'.$code;
	$req="select sum(STKACT) from stk where artcod=".$code." and stkexe=".$_SESSION['exe'];
	//$req="select ARTCOD, ARTSA ,ARTLIB from art where etatcod=1 and grpcod=".$codgroup." order by ARTCOD";
	//echo $req;
	$cur= odbc_exec($cnx,$req);
	//$alert =odbc_result($cur,2);
	//$nom =odbc_result($cur,3);
	$stk =odbc_result($cur,1);
	
	$datehist='';
	$reqart="select * from art where artcod =".$code." and etatcod=1";
	$curart= odbc_exec($cnx,$reqart);
	$alert=(int)odbc_result($curart,4);
	$nom =odbc_result($curart,24);
	$ges =odbc_result($curart,8);
	
	// tester si l'article est en alert cette anne ou non !
	if($alert>=$stk)
	{
//		$reqhist1="select max(ALEDATE) from HISTALERT where artcod =".$code." and ALEEXE=".$_SESSION['exe']." and ETATCOD=1";
		$reqhist1="select max(ALEDATE) from HISTALERT where artcod =".$code." and ETATCOD=1";// and ALEEXE=".$_SESSION['exe']."
		$curhist1= odbc_exec($cnx,$reqhist1);
		$datehist=substr(odbc_result($curhist1,1),6,2).'/'.substr(odbc_result($curhist1,1),4,2).'/'.substr(odbc_result($curhist1,1),0,4);	

		$reqstk="select count(*) from dapd where artcod =".$code." and ETBONCOD in(1, 7) ";
		$curstk= odbc_exec($cnx,$reqstk);
		$nbdap=odbc_result($curstk,1);
		//echo $nbdap.'nb';
		if($nbdap>0)
		{
			$reqstk1="select dape.dapcod, dape.dapexe, dape.DAPDAT, dapd.QTECOM from dapd, dape where dape.dapcod=dapd.dapcod and dape.dapexe=dapd.dapexe and dapd.artcod =".$code." and dapd.ETBONCOD in (1, 7) ";
			//echo $reqstk1;
			$curstk1= odbc_exec($cnx,$reqstk1);
			$i=1;
			while(odbc_fetch_row($curstk1))
			{
			$tabdap[$i][1]=odbc_result($curstk1,1);
			$tabdap[$i][2]=odbc_result($curstk1,2);
			
			//$dapcod=odbc_result($curstk1,1);
			//$dapexe=odbc_result($curstk1,2);
			$dapdate=substr(odbc_result($curstk1,3),6,2).'/'.substr(odbc_result($curstk1,3),4,2).'/'.substr(odbc_result($curstk1,3),0,4);
			$tabdap[$i][3]=$dapdate;
			//$dapqte=odbc_result($curstk1,4);
			$tabdap[$i][4]=odbc_result($curstk1,4);
			$i=$i+1;
			}
		}
		//echo'dap'.$dapcod;
		$nblig=$nbdap+1;
		if($nbdap==0)
		{
		echo '<tr><td rowspan="'.$nblig.'">'.$code.'</td><td rowspan="'.$nblig.'">'.$nom.'</td><td align="right" rowspan="'.$nblig.'">'.$alert.'&nbsp;</td><td align="right" rowspan="'.$nblig.'">&nbsp;'.(int)$stk.'&nbsp;</td><td rowspan="'.$nblig.'">&nbsp;'.$datehist.'</td>
		<td rowspan="'.$nblig.'">';
		if ($ges==01)
			echo '<img src="../images/AU.gif" height="20" align="middle"/> AU ';
		else
			echo '<img src="../images/AS.gif" height="20" align="middle"/> AS';
		
		echo '</td><td colspan="3">&nbsp;</td></tr>';
		}
		else
		{
		echo '<tr>
		<td rowspan="'.$nblig.'">'.$code.'</td>
		<td rowspan="'.$nblig.'">'.$nom.'</td>
		<td align="right" rowspan="'.$nblig.'">'.$alert.'&nbsp;</td>
		<td align="right" rowspan="'.$nblig.'">&nbsp;'.(int)$stk.'&nbsp;</td>
		<td rowspan="'.$nblig.'">&nbsp;'.$datehist.'</td>
		<td rowspan="'.$nblig.'">';
		if ($ges==01)
			echo '<img src="../images/AU.gif" height="20" align="middle"/> AU ';
		else
			echo '<img src="../images/AS.gif" height="20" align="middle"/> AS ';
		echo '</td></tr>';
		for($ct=1;$ct<=$nbdap;$ct++)
			{
			echo'<tr><td>'.$tabdap[$ct][1].'/'.$tabdap[$ct][2].' </td><td> '.$tabdap[$ct][3].'</td><td align="right">'.(int)$tabdap[$ct][4].'&nbsp;</td></tr>';
			}
		}
//		echo'</td></tr>';
	}
	//else
		//echo '<tr><td>'.$code.'</td><td>'.$nom.'</td><td align="right">'.$alert.'&nbsp;</td><td align="right">&nbsp;'.(int)$stk.'&nbsp;</td><td>&nbsp;'.$datehist.'</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
}
?>  
</table>
</html>