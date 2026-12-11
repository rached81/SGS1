<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?><head>
<title>Suivi demande Appro</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<!-- -----  la feuille de style du menu ------ -->

<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_dapp.php';
}
function JSdappsol() {
window.location = 'eta_dappsol.php';
}
function JSdappcours() {
window.location = 'eta_dappcours.php';
}
function JSdappinst() {
window.location = 'eta_dappinst.php';
}
function JSdappinst_l() {
window.location = 'eta_dappinst_l.php';
}
function JSdappinst_e() {
window.location = 'eta_dappinst_e.php';
}
function JSinfo() {
window.location = 'eta_info.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Suivi des Demande d'Approvisionnement (DApp)</p><br><br></div></td></tr>
</table>
<!--<tr><td>-->
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td><table align="center"  width="100%" height="40%">

<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
			<tr>
			  <td width="4%">&nbsp;</td>
			  <td width="30%" align="center"><input type="button" name="dappsol" value="DApp Sold&eacute;e" onClick="Javascript:JSdappsol();"\></td>
			  <td width="4%">&nbsp;</td>
			  <td width="41%" align="center"><input type="button" name="dAppcours" value="DApp non Sold&eacute;e" onClick="Javascript:JSdappcours();"\></td>
			  <td width="4%">&nbsp;</td>
			  <td width="41%" align="center"><input type="button" name="dAppinst" value="DApp en instance" onClick="Javascript:JSdappinst();"\></td>
			  <td width="4%">&nbsp;</td>
			</tr>
	<tr>
			  <td width="4%">&nbsp;</td>
		 	  <td></td>
			  <td width="4%">&nbsp;</td>
		      <td></td>
			  <td width="4%">&nbsp;</td>
			  <td width="41%" align="center"><input type="button" name="dAppinst" value="DApp en instance Local" onClick="Javascript:JSdappinst_l();"\></td>
			  <td width="4%">&nbsp;</td>
	</tr>
	<tr>
			  <td width="4%">&nbsp;</td>
		 	  <td></td>
			  <td width="4%">&nbsp;</td>
		      <td></td>
			  <td width="4%">&nbsp;</td>
			  <td width="41%" align="center"><input type="button" name="dAppinst" value="DApp en instance Etranger" onClick="Javascript:JSdappinst_e();"\></td>
			  <td width="4%">&nbsp;</td>
	</tr>
			</table>
</form>
</table>
</td>
<td><form name="etat" action="rapp_dapp.php" method="post">
<input type="submit" name="rappel" value="Rappels pour DApp"/>
</form>
</td>
</tr></table>
<br><br><br>
<?php
$reqnbtot="select count(*) from dape where DAPEXE= 2010";
$resnbtot= odbc_exec($cnx,$reqnbtot);
$nbtot =odbc_result($resnbtot,1);
$reqnbtot1="select count(*) from dape where DAPEXE= 2011";
$resnbtot1= odbc_exec($cnx,$reqnbtot1);
$nbtot1 =odbc_result($resnbtot1,1);

$reqnbinst="select count(*) from dape where ETBONCOD = 01 and DAPEXE= 2010";
$resnbinst= odbc_exec($cnx,$reqnbinst);
$nbinst =odbc_result($resnbinst,1);
//------local------
$reqnbinst_l="select count(*) from dape where ETBONCOD = 01 and DAPEXE= 2010 and TACHACOD = 1";
$resnbinst_l= odbc_exec($cnx,$reqnbinst_l);
$nbinst_l =odbc_result($resnbinst_l,1);
//------etr-----
$reqnbinst_e="select count(*) from dape where ETBONCOD = 01 and DAPEXE= 2010 and TACHACOD = 2";
$resnbinst_e= odbc_exec($cnx,$reqnbinst_e);
$nbinst_e =odbc_result($resnbinst_e,1);

$reqnbinst1="select count(*) from dape where ETBONCOD = 01 and DAPEXE= 2011";
$resnbinst1= odbc_exec($cnx,$reqnbinst1);
$nbinst1 =odbc_result($resnbinst1,1);
//------local------
$reqnbinst1_l="select count(*) from dape where ETBONCOD = 01 and DAPEXE= 2011 and TACHACOD = 1";
$resnbinst1_l= odbc_exec($cnx,$reqnbinst1_l);
$nbinst1_l =odbc_result($resnbinst1_l,1);
//------etr-----
$reqnbinst1_e="select count(*) from dape where ETBONCOD = 01 and DAPEXE= 2011 and TACHACOD = 2";
$resnbinst1_e= odbc_exec($cnx,$reqnbinst1_e);
$nbinst1_e =odbc_result($resnbinst1_e,1);

$reqnbann="select count(*) from dape where ETBONCOD = 06 and DAPEXE= 2010";
$resnbann= odbc_exec($cnx,$reqnbann);
$nbann =odbc_result($resnbann,1);
$reqnbann1="select count(*) from dape where ETBONCOD = 06 and DAPEXE= 2011";
$resnbann1= odbc_exec($cnx,$reqnbann1);
$nbann1 =odbc_result($resnbann1,1);

$reqnbclass="select count(*) from dape where ETBONCOD = 07 and DAPEXE= 2010";
$resnbclass= odbc_exec($cnx,$reqnbclass);
$nbclass =odbc_result($resnbclass,1);
$reqnbclass1="select count(*) from dape where ETBONCOD = 07 and DAPEXE= 2011";
$resnbclass1= odbc_exec($cnx,$reqnbclass1);
$nbclass1 =odbc_result($resnbclass1,1);

$reqnbnsol="select count(*) from dape where ETBONCOD not in (01,04,07) and DAPEXE= 2010";
$resnbnsol= odbc_exec($cnx,$reqnbnsol);
$nbnsol =odbc_result($resnbnsol,1);
$reqnbnsol1="select count(*) from dape where ETBONCOD not in (01,04,07) and DAPEXE= 2011";
$resnbnsol1= odbc_exec($cnx,$reqnbnsol1);
$nbnsol1 =odbc_result($resnbnsol1,1);

$reqnbsol="select count(*) from dape where ETBONCOD = 04 and DAPEXE= 2010";
$resnbsol= odbc_exec($cnx,$reqnbsol);
$nbsol =odbc_result($resnbsol,1);
$reqnbsol1="select count(*) from dape where ETBONCOD = 04 and DAPEXE= 2011";
$resnbsol1= odbc_exec($cnx,$reqnbsol1);
$nbsol1 =odbc_result($resnbsol1,1);
?>
<table align="center" width="60%" border="1">
	<tr align="center">
		<td>&nbsp;</td>
		<td colspan="2"> 2010 </td>
		<td colspan="2"> 2011 </td>
	</tr>
	<tr>
		<td>Nombre total des demandes d'approvisionnement</td>
		<td align="right" colspan="2"><?php echo $nbtot; ?></td>
		<td align="right" colspan="2"><?php echo $nbtot1; ?></td>
	</tr>
	<tr>
		<td>Nombre des demandes d'approvisionnement annul&eacute;e</td>
		<td align="right" colspan="2"><?php echo $nbann; ?></td>
		<td align="right" colspan="2"><?php echo $nbann1; ?></td>
	</tr>
	<tr>
		<td>Nombre des demandes d'approvisionnement en instance</td>
		<td align="right" colspan="2"><?php echo $nbinst; ?></td>
		<td align="right" colspan="2"><?php echo $nbinst1; ?></td>
	</tr>
	<tr>
		<td>Nombre des demandes d'approvisionnement class&eacute;es</td>
		<td align="right" colspan="2"><?php echo $nbclass; ?></td>
		<td align="right" colspan="2"><?php echo $nbclass1; ?></td>
	</tr>
	<tr>
		<td>Nombre des demandes d'approvisionnement non sold&eacute;es (encour)</td>
		<td align="right" colspan="2"><?php echo $nbnsol; ?></td>
		<td align="right" colspan="2"><?php echo $nbnsol1; ?></td>
	</tr>
	<tr>
		<td>Nombre des demandes d'approvisionnement sold&eacute;es</td>
		<td align="right" colspan="2"><?php echo $nbsol; ?></td>
		<td align="right" colspan="2"><?php echo $nbsol1; ?></td>
	</tr>
	<tr>
		<td colspan="5">&nbsp;</td>
	</tr>
	<tr align="center">
		<td>&nbsp;</td>
		<td width="70"> Local</td>
		<td width="70"> Etranger </td>
		<td width="70"> Local</td>
		<td width="70"> Etranger </td>
	</tr>
	<tr>
		<td>Nombre des demandes d'approvisionnement en instance</td>
		<td align="right"><?php echo $nbinst_l ;?></td>
		<td align="right"><?php echo $nbinst_e ;?></td>
		<td align="right"><?php echo $nbinst1_l ;?></td>
		<td align="right"><?php echo $nbinst1_e ;?></td>
	</tr>
</table>
</font>
</html>