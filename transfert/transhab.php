<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >

<?php
$exe=date("Y");

$req="select * from parthabp order by pacodart";
echo $req;
$curart= odbc_exec($cnx3,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart = odbc_result($curart,1);
	$designe = odbc_result($curart,2);
	$periodic = odbc_result($curart,3);
	$saison = odbc_result($curart,4);
	echo $codart.'   '.$designe.'      '.$periodic.'   '.$saison.'<br>';
	$req1="insert into partsttp value()";
}
	
?>
</body>
</html>
