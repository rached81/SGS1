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
$exebti=$_GET['exebti'];
$code=$_GET['code'];
$art=$_GET['art'];
//----
 $reqsup="delete from btid where btiexe = ".$exebti." and bticod=".$code." and artcod =".$art;
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req="select * from btie where btiexe = ".$exebti." and bticod=".$code;
	$curbti= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curbti);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curbti,6);
		$exeope =odbc_result($curbti,7);
	}
	$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
	//echo $req;
	//$cur= odbc_exec($cnx,$req );
	?>
	<script language="javascript">
	window.location = 'nouv_btid.php?code='+<?php echo $code;?>+'&exebti='+<?php echo $exebti;?>;
	</script>
</html>