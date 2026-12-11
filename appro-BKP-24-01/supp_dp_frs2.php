<?php
require("../verif1.php");
include("../connect.php");

$exedp=$_REQUEST['exedp'];
$code=$_REQUEST['code'];
$frs=$_REQUEST['frs'];
	$reqsup="delete from dpfrs where dpexe = ".$exedp." and dpcod=".$code." and frscod =".$frs;
	$curdetail= odbc_exec($cnx,$reqsup );
?>
<script language="javascript">
	window.location='nouv_dpd.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
</script>
</html>