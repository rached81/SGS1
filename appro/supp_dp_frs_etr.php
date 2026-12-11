<?php require("../verif1.php");
include("../connect.php");

$exedp=$_REQUEST['exedp'];
$code=$_REQUEST['code'];
$frs=$_REQUEST['frs'];
$reqsup="delete from dpfrsetr where dpexe = ".$exedp." and dpcod=".$code." and frscod =".$frs;
//echo $reqsup;
$curdetail= odbc_exec($cnx,$reqsup );
//echo $codart;
?>
<script language="javascript">
window.location='dp_rech_frs_etr.php?codedp='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
//window.close();
</script>
</html>