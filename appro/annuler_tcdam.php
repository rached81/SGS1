<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$code=$_REQUEST['code'];
$exedp=$_REQUEST['exedp'];
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php //echo $codart;
	$req="select * from dpdame where dpexe = ".$exedp." and dpcod=".$code;
	$curdp= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curdp);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curdp,7);
		$exeope =odbc_result($curdp,8);
		$tcvalide =odbc_result($curdp,13);
		
		$reqmajdp="update dpdame set TCVALIDE = 0 where dpcod =".$code." and dpexe=".$exedp;
		//echo $reqmajdp;
		$curmajdp= odbc_exec($cnx,$reqmajdp);
		$reqbc="select * from bcdame where dpcod=".$code." and  dpexe=".$exedp;
		$curbc= odbc_exec($cnx,$reqbc);
		while (odbc_fetch_row($curbc))     
		{
			$codbc =odbc_result($curbc,1);
			$exebc =odbc_result($curbc,2);
			$reqmajbc="update bcdame set ETATCOD = 6 where BCCOD =".$codbc." and BCEXE=".$exebc;
			//echo $reqmajbc;
			$curmajbc= odbc_exec($cnx,$reqmajbc);
		}
		
	}
	
	?>
	<script language="javascript">
	window.location = 'valide_tcdam.php';
	</script>
	
</html>