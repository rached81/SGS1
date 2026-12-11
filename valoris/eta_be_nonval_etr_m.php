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
<html>
<head>
<title>Liste Des Entr&eacute;es Non Valoris&eacute;es</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function JSAnnuler() {
window.location = 'ges_val_mar_etr.php';
}
function JSRetour() {
window.location = 'ges_val_mar_etr.php';
}
</script>
</head>
<?php
	$req_nbr="select * from bemarchee where ETBONCOD =01 and beEXE=".$_SESSION['exe']." and TACHACOD=5 order by becod";
	$res_nbr= odbc_exec($cnx,$req_nbr);
	$nbrs=odbc_num_rows($res_nbr);
	
	$req="select * from bemarchee where ETBONCOD =01 and beEXE=".$_SESSION['exe']." and TACHACOD=5 order by becod";
	$cur= odbc_exec($cnx,$req);
?>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Liste Des Entr&eacute;es Marche Etranger Non Valoris&eacute;es</div></td></tr>
</table>
<br>
<input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/>
<br>
<table align="center" width="90%" border="1">
	<tr align="center">
		<td width="10%">N&deg; BE</td>
		<td width="10%">Date BE</td>
		<td width="10%">Magasin</td>
		<td>Frs</td>
	</tr>
<?php
	echo "Nombre de BE Non Valorise = ". $nbrs;
//	$row_Recordset1 = odbc_fetch_row($cur);
//	if ( $row_Recordset1 != null ) 
	while (odbc_fetch_row($cur))
	{
		$cod =odbc_result($cur,1);
		$exe =odbc_result($cur,2);

		$contcod =odbc_result($cur,5);
		$contexe =odbc_result($cur,6);

	$req_bc="select * from contetre where contcod=".$contcod." and contexe=".$contexe;
	$res_bc= odbc_exec($cnx,$req_bc);
	$frscod =odbc_result($res_bc,9);

	$reqfrs="select * from frs where frscod=".$frscod;
	$curfrs= odbc_exec($cnx,$reqfrs);
	$nomfrs= substr(odbc_result($curfrs,2),0,40);

		$etatcod=odbc_result($cur,5);
		$bedate =substr(odbc_result($cur,9),6,2).'/'.substr(odbc_result($cur,9),4,2).'/'.substr(odbc_result($cur,9),0,4);
		$magcod=odbc_result($cur,26);

	echo '<tr>';
	echo '<td align="right">'.$cod.'/'.$exe.'</td>';
	echo '<td align="center">'.$bedate.'</td>';
	echo '<td>'.$magcod.'</td>';
	echo '<td>'.$nomfrs.'</td>';
	echo '</tr>';
?>
<?php } ?>
</table>
</body>
</html>