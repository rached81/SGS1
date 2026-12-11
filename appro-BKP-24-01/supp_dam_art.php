<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

$exedam=$_REQUEST['exedam'];
$code=$_REQUEST['code'];
$art=$_REQUEST['art'];
$act=$_REQUEST['act'];

echo $act;
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php 
$exedam=$_REQUEST['exedam'];
$code=$_REQUEST['code'];
$art=$_REQUEST['art'];
$reqsup="delete from damd where damexe = ".$exedam." and damcod=".$code." and artseq =".$art;
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req="select * from dame where damexe = ".$exedam." and damcod=".$code;
	$curdam= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curdam);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curdam,6);
		$exeope =odbc_result($curdam,7);
	}
	//$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
	//echo $req;
	//$cur= odbc_exec($cnx,$req );
if ($act == 2 )
{
	?>
	<script language="javascript">
	window.location = 'maj_dam.php?code='+<?php echo $code;?>+'&exedam='+<?php echo $exedam;?>;
	</script>
	<?php
}
else
{
	?>
	<script language="javascript">
	window.location = 'nouv_damd.php?code='+<?php echo $code;?>+'&exedam='+<?php echo $exedam;?>;
	</script>
	<?php
}
?>
</html>