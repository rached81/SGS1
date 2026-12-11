<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php
//----
$exebti=$_GET['exe'];
$code=$_GET['code'];
//$art=$_GET['art'];
//----

// Supp Detail
	$req_sup_d="delete from btid where btiexe = ".$exebti." and bticod=".$code;
	$res_sup_d= odbc_exec($cnx,$req_sup_d );
// Supp entete
	$req_sup_e="delete from btie where btiexe = ".$exebti." and bticod=".$code;
	$res_sup_e= odbc_exec($cnx,$req_sup_e );
	?>
	<script language="javascript">
	//	window.location = 'ges_bti.php';
	</script>
</html>