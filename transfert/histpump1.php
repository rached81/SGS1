<?php include("../connect.php");

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Transfert BUV_2010T (etranger)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php
$exe=date("Y");
//$req="select * from BEETRE where beexe=2010 and becod >= 58 and becod < 63 and magcod >2 order by becod";

$req="select * from HISTPUMP1 ";
//echo $req;
$curbee= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curbee)) 
{
	$art=odbc_result($curbee,1);
	$dateart=odbc_result($curbee,2);
	$prix=odbc_result($curbee,3);
	$qte=odbc_result($curbee,4);
	$seq=odbc_result($curbee,5);
	$ope=odbc_result($curbee,6);
	$opeexe=odbc_result($curbee,7);
	
	
	
$reqin21="insert into HISTPUMP values (".$art." , '".$dateart."' , ".$prix." , ".$qte." , ".$seq." , ".$ope." , ".$opeexe." )";
echo '<br>'.$reqin21;
$curinsert21= odbc_exec($cnx,$reqin21);
}
?>
</body>
</html>