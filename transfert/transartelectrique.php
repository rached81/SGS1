<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >
<table><tr>
<td>Code</td>
<td>Etat</td>
<td>Type</td>
<td>Groupe</td>
<td>Sous groupe</td>
<td>Num</td>
<td>Designation</td>
<td>Date cr</td>
<td>Date mvt</td>
<td>Ud</td>
<td>S Alert</td>
<td>S Securit&eacute;</td>
<td> DL </td>
<td> DS </td>

</tr>
<?php
$exe=date("Y");

$req="select ARTCOD from art where grpcod = 88 and sgrcod in (61 , 62 , 71 , 72)";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart = odbc_result($curart,1);
		
	$req1="update art set  ARTDOM = 2 where artcod =".$codart;
	echo $req1;
	$curinsert= odbc_exec($cnx,$req1);
	//echo '<tr><td>'.$codart.'</td><td>'.$artetat.'</td><td>'.$arttyp.'</td><td>'.$codgr.'</td><td>'.$codsgr.'</td><td>'.$artnum.'</td><td>'.$artlib.'</td><td>'.$artdcr.'</td><td>'.$artddm.'</td><td>'.$artud.'</td><td>'.$artsa.'</td><td>'.$artss.'</td><td>'.$artdl.'jours</td><td>'.$artds.'jours</td></tr>';
}
	
?>
</table><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
