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
$art=$_GET['artcod'];
//----
 $reqsup="delete from bcnd where bcnexe = ".$exebcn." and bcncod=".$code." and artcod =".$art;
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req="select * from bcne where bcnexe = ".$exebcn." and bcncod=".$code;
	$curbcn= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curbcn);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curbcn,6);
		$exeope =odbc_result($curbcn,7);
	}
	$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
	//echo $req;
	//$cur= odbc_exec($cnx,$req );
	?>
	<script language="javascript">
	window.location = 'nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>;
	</script>
</html>