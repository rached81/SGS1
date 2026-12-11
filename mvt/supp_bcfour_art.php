<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$code=$_REQUEST['code'];
$exebcn=$_REQUEST['exebcn'];
$art=$_REQUEST['art'];
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php

 //selection des articles details de la bcn 
	// s il existe des demandes de prix sur la DAP => impossible de supprimer la DAP
	
	$reqsup="delete from bcfd where BCFEXE = ".$exebcn." and BCFCOD =".$code." and artcod =".$art;
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req="select * from bcfe where BCFEXE = ".$exebcn." and BCFCOD=".$code;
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
	window.location = 'nouv_bcfour.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>;
	</script>
	<?php 
	?>
</html>