<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

/*$code=$_REQUEST['code'];
$execont=$_REQUEST['execont'];
$datecont=$_REQUEST['datecont'];
$art=$_REQUEST['art'];
$nbrannee=$_REQUEST['nbrannee'];*/
?>
<html>
<head>
<title>Supp contrat</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php 
$code=$_GET['code'];
$execont=$_GET['execont'];
$datecont=$_GET['datecont'];
//$art=$_GET['art'];
//$nbrannee=$_GET['nbrannee'];

//for($cpt=1; $cpt<=$nbrannee; $cpt++)
//{
//echo $code."-".$execont."-".$datecont."-".$art."-".$cpt."<br>";
//	$reqsup="delete from CONTE where contcod = ".$code." and contexe=".$execont." and contdatc=".$datecont." and exenum=".$cpt;

	$reqsup="delete from CONTetrE where contcod = ".$code." and contexe=".$execont." and contdatc=".$datecont;
	$cursup= odbc_exec($cnx,$reqsup);
	$reqsup2="delete from CONTVAL where contcod = ".$code." and contexe=".$execont." and contdatc=".$datecont;
	$cursup2= odbc_exec($cnx,$reqsup2);
	$reqsup3="delete from CONTetrD where contcod = ".$code." and contexe=".$execont." and contdatc=".$datecont;
	$cursup3= odbc_exec($cnx,$reqsup3);
//}
?>
</body>
	<script language="javascript">
		window.location = 'nouv_cont_etr.php?code='+<?php echo $code ;?>+'&execont='+<?php echo $execont ;?>+'&datecont='+<?php echo $datecont; ?>;
	</script>
</html>