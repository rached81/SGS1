<?php
include("../connect.php");
//require("../menu1.php");
require("../verif1.php");
//require("../timer.php");


$code=$_REQUEST['code'];
$exebe=$_REQUEST['exebe'];



			$requpbee="update BEMARCHEE set ETBONCOD=1 where becod=".$code." and beexe=".$exebe;
	//		echo $requpbee;
			$curupbee=odbc_exec($cnx,$requpbee);



?>
<script language="JavaScript" type="text/JavaScript">
	window.location = 'ges_val_mar_loc.php';
</script>

