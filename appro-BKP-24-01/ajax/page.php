<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Document sans titre</title>
</head>

<body>
<?php 
//include("../connect.php");
	$cnx = odbc_connect('ODBCSGS','ABO17278','ABO');

$ch=$_REQUEST['ch'];
$code=$_REQUEST['code'];
$exe=$_REQUEST['exe'];

//$req2='update DPDAME set DPDREP="'.$ch.'" where DPCOD='.$code.' and DPEXE='.$exe;
$req2='update DPDAME set DPDREP='.$ch.' where DPCOD='.$code.' and DPEXE='.$exe;
$res2= odbc_exec($cnx,$req2);

//$res2 = mysql_query($req2) or die('Erreur SQL !<br>'.$req2.'<br>'.mysql_error()); 

$req1='select * from DPDAME where DPCOD='.$code.' and DPEXE='.$exe;
// on envoie la requête 
$res1= odbc_exec($cnx,$req1);
//$res1 = mysql_query($req1) or die('Erreur SQL !<br>'.$req1.'<br>'.mysql_error()); 
$drep= odbc_result($res1,12);

?>
<input type="text" name="drep" size="10" value="<?php echo $drep;?>"/></body>
</html>