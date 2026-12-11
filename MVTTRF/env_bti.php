<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

?>
<head>
<title>Envoie du BTI</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php
//----
$exebti=$_GET['exe'];
$code=$_GET['code'];
//$art=$_GET['art'];
//----

// Supp Detail
		$reqmodifd="update btid  set ETBONCOD = 1 where btiexe = ".$exebti." and bticod=".$code;
		$curmodifd= odbc_exec($cnx,$reqmodifd);
// Supp entete
		$reqmodife="update btie  set ETBONCOD = 1 where btiexe = ".$exebti." and bticod=".$code;
		$curmodife= odbc_exec($cnx,$reqmodife);
	?>
	<script language="javascript">
		window.location = 'ges_bti.php';
	</script>
</html>