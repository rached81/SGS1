<?php
require("../verif1.php");
require("../menu1.php");
include("../connect.php");

$dateacc =date("Ymd");
?>
<head>
<title>---</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>

<body>
<table width="90%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr align="center">
		<td width="10%"><span class="Libelle">Code </span></td>
		<td width="10%"><span class="Libelle"></span></td>
		<td width="10%"><span class="Libelle"></span></td>
	</tr>
<?php 
///----- Netoyage des Dapp vide a la fin de l'exercice pour annulation ou pour autre raison-----

$requette =" select * from DAPE where DAPEXE = 2012";
$res_requette= odbc_exec($cnx,$requette);

while (odbc_fetch_row($res_requette))     
{
	$code1 =odbc_result($res_requette,1);
	$code2 =odbc_result($res_requette,2);

$requette2 =" select COUNT(ARTCOD) from DAPD where DAPEXE = 2012 and DAPCOD=".$code1;
$res_requette2= odbc_exec($cnx,$requette2);
	$code3 =odbc_result($res_requette2,1);
	if ( $code3 == 0 )
	{
			echo '<tr>';
			echo '<td>'.$code1.'/'.$code2.'</td>';
			echo '<td>'.$code3.'</td>';
			echo '</tr>';
//$requette3 =" delete from DAPE where DAPEXE = 2012 and DAPCOD=".$code1;
//$res_requette3= odbc_exec($cnx,$requette3);
	}
}
?>  
</table>
</body>
</html>