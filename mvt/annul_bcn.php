<?php
require("../verif1.php");
include("../connect.php");
?>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php
//----
$exebcn=$_GET['exebcn'];
$code=$_GET['code'];
//----

	$req_annd="update bcnd  set ETBONCOD = 6  where bcnexe = ".$exebcn." and bcncod=".$code;
	$res_annd= odbc_exec($cnx,$req_annd );

	$req_anne="update bcne  set ETBONCOD = 6  where bcnexe = ".$exebcn." and bcncod=".$code;
	$res_anne= odbc_exec($cnx,$req_anne );
	?>
	<script language="javascript">
		window.location = 'bcn_non_val.php';
	</script>
</html>