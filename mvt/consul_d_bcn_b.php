<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_REQUEST['code'];
$exe=$_REQUEST['exe'];

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);

$req="select * from bcneB where BCNCOD=".$cod." and BCNEXE=".$exe;
$curreq=odbc_exec($cnx,$req);
$mag=odbc_result($curreq,3);
$datecr=substr(odbc_result($curreq,4),6,2).'/'.substr(odbc_result($curreq,4),4,2).'/'.substr(odbc_result($curreq,4),0,4);
// nobre d'enregistrement dans le bcn
$reqnb="select count(*) from bcndB where BCNCOD=".$cod." and BCNEXE=".$exe;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);
?>
<head>
<title>Consultation Demande de consommation</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='ges_d_bcn_b.php';
}
</script>
</head>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation de Bon de Consommation Normale</div></td></tr>
</table>
<br>
<table width="90%" align="center">
<tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
	<table align="center" width="98%">	
	<tr>
		<td width="20%"><span class="Libelle">Num BCN: </span></td>
		<td width="20%"><?php echo $cod;?>/<?php echo $exe;?></td>
		<td width="20%">&nbsp;</td>
		<td width="20%"><span class="Libelle">Date :</span> </td>
		<td width="20%"><?php echo $datecr; ?></td>
	</tr>
	<tr>
		<td><span class="Libelle">Journal BCN:</span></td>
		<td>CONS-01-11</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">Service Demandeur :</span></td>
		<td><?php echo $srv;?></td>
		<td>&nbsp;</td>
		<td><span class="Libelle">Magasin expediteur :</span></td>
		<td><?php echo $mag;?></td>
	</tr>
	</table>
</fieldset>
</td></tr>
</table>
<br>
<?php
if($nb>0)
{
?>
<table align="center" width="100%">
	<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
	<td width="03%"><span class="Libelle">N&deg;</span></td> 
	<td width="08%"><span class="Libelle">Code</span></td>
	<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="35%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="5%"><span class="Libelle">U.D</span></td>
	<td width="08%"><span class="Libelle">Qt&eacute; Dem</span></td>
	<td width="08%"><span class="Libelle">Qt&eacute; Liv</span></td>
	<td width="15%"><span class="Libelle">Affectation Analytique</span></td>
</tr>
<?php
$const=array();
$reqdet="select * from bcndB where bcncod=".$cod." and bcnexe=".$exe." order by BCNSEQ";
$curdet= odbc_exec($cnx,$reqdet);
while(odbc_fetch_row($curdet)!=NULL)
{
	$artcod = odbc_result($curdet,3);
	$seqart = odbc_result($curdet,4);
	$udart = odbc_result($curdet,7);
	$qtedem = odbc_result($curdet,5);
	$qtedem1=$qtedem;
	$qteliv= odbc_result($curdet,6);
	$qteliv1= $qteliv;
	$refart= odbc_result($curdet,11);
	$affnum= odbc_result($curdet,8);
	$affcod= odbc_result($curdet,9);
		//$refart= odbc_result($cur2,8);
	$reqart='';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
	$row_Recordsetart = odbc_fetch_row($curart);
	$artlib = odbc_result($curart,24);
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//echo $const[1][1];
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =trim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
			
$requd="select * from UDIST where udcod=".$udart;
$curud= odbc_exec($cnx,$requd );
$n1 =odbc_result($curud,2);
$n2 =odbc_result($curud,4);
echo '<tr><td align="center">'.$seqart.'</td><td align="center">'.$artcod.'</td>';
echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';;
	}
	
	echo '</table></td><td>'.$artlib.'</td><td align="center">';
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
echo '</td><td align="right">'.$qtedem.'</td><td align="right">'.$qteliv.'</td><td align="center">'.$affnum.' '.$affcod.'</td></tr>';
}
?>
</table></fieldset></td></tr></table>
<?php
}
?>
	<table align="center">
	<tr>
	  <!--<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>-->
	  <td><input type="button" name="retour" value="Retour"onClick="history.back();"/></td>
	</tr>
	</table>
</form>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>