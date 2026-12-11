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
$exedap=$_GET['exedap'];
$code=$_GET['code'];
$art=$_GET['art'];
//----
 $reqsup="delete from dapd where dapexe = ".$exedap." and dapcod=".$code." and artcod =".$art;
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req="select * from dape where dapexe = ".$exedap." and dapcod=".$code;
	$curdap= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curdap);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curdap,6);
		$exeope =odbc_result($curdap,7);
	}
	$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
	//echo $req;
	//$cur= odbc_exec($cnx,$req );
	?>
	<script language="javascript">
	window.location = 'nouv_dapd.php?code='+<?php echo $code;?>+'&exedap='+<?php echo $exedap;?>;
	</script>
</html>