<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php //echo $codart;
	$exedam=$_REQUEST['exedam'];
	$code=$_REQUEST['code'];
$req="select * from dame where damexe = ".$exedam." and damcod=".$code;
	$curdam= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curdam);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curdam,6);
		$exeope =odbc_result($curdam,7);
	}
$reqdetail="delete from damd where damexe = ".$exedam." and damcod=".$code;
//echo $req;
$curdetail= odbc_exec($cnx,$reqdetail );

$req_e="delete from dame where damexe = ".$exedam." and damcod=".$code;
//echo $req;
$cur= odbc_exec($cnx,$req_e );

$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
//echo $req;
//$cur= odbc_exec($cnx,$req );

?>
<script language="javascript">
	window.location = 'ges_dam.php';
</script>
<?php
/*if(!$cur)
{
echo 'la requette a echou&eacute;e! <a href="gest_dam.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_dam.php';
</script>
<?php }	
*/
?>
</html>