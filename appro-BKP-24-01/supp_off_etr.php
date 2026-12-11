<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$exeoff=$_REQUEST['exeoff'];
$code=$_REQUEST['code'];
?>
<head>
<title>Supprimer offre Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php //echo $codart;
	$req="select * from offetre where offexe = ".$exeoff." and offcod=".$code;
	$curoff= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curoff);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$coddp =odbc_result($curoff,3);
		$exedp =odbc_result($curoff,4);
		$devcod =odbc_result($curoff,16);
		$reqdp="select * from dpetre where dpexe = ".$exedp." and dpcod=".$coddp;
		$curdp= odbc_exec($cnx,$reqdp);
		$tcvalide =odbc_result($curdp,13);
	}
if($tcvalide==0)
{
	$reqoffd="delete from offetrd where offexe = ".$exeoff." and offcod=".$code;
	$curoffd= odbc_exec($cnx,$reqoffd );
	
	$reqoffe="delete from offetre where offexe = ".$exeoff." and offcod=".$code;
	$curoffe= odbc_exec($cnx,$reqoffe );
	
	$reqsdev="delete from devise where devexe = ".$exeoff." and devcod=".$devcod;
	$cursdev= odbc_exec($cnx,$reqsdev );
	?>
	<script language="javascript">
	window.location = 'ges_off.php';
	</script>
<?php }
else
{
?>
	<script language="javascript">
	alert("Impossible de supprimer cette offre : le TC est d&eacute;jas valid&eacute; ");
	window.location = 'ges_off.php';
	</script>
<?php } ?>	
</html>