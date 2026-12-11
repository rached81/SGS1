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
<title>Supp</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php 
$code=$_GET['code'];
$execont=$_GET['execont'];
$datecont=$_GET['datecont'];
$art=$_GET['art'];
$nbrannee=$_GET['nbrannee'];

for($cpt=1; $cpt<=$nbrannee; $cpt++)
{
//echo $code."-".$execont."-".$datecont."-".$art."-".$cpt."<br>";

	$reqsup="delete from CONTetrD where contcod = ".$code." and contexe=".$execont." and contdatc=".$datecont." and exenum=".$cpt." and artcod =".$art;
//	echo $reqsup;
	$cursup= odbc_exec($cnx,$reqsup );

}
?>
</body>
	<script language="javascript">
		window.location = 'nouv_contd_etr.php?code='+<?php echo $code ;?>+'&execont='+<?php echo $execont ;?>+'&datecont='+<?php echo $datecont; ?>;
	</script>
</html>