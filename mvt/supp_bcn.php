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
$exebcn=$_GET['exebcn'];
$code=$_GET['code'];

//----
 $reqsup="delete from bcnd where bcnexe = ".$exebcn." and bcncod=".$code;
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req1="select * from bcne where bcnexe = ".$exebcn." and bcncod=".$code;
	//echo $req1;
	$curbti= odbc_exec($cnx,$req1);
	$row_Recordset1 = odbc_fetch_row($curbti);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curbti,6);
		$exeope =odbc_result($curbti,7);
	}
	$req="delete from bcne where bcnexe = ".$exebcn." and bcncod=".$code;
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	?>
	<script language="javascript">
	window.location = 'ges_bcn.php';
	</script>
</html>