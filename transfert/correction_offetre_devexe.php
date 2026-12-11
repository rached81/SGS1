<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php
$req="select * from offetre";
echo $req;
$curart= odbc_exec($cnx,$req);

while ( odbc_fetch_row($curart)) 
{
	$offcod= odbc_result($curart,1);
	$offexe= odbc_result($curart,2);

$req_up="update offetre set DEVEXE=".$offexe." where offexe = ".$offexe." and offcod=".$offcod;
$res_up= odbc_exec($cnx,$req_up);
}
	
?>
</body>
</html>