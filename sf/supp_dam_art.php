<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php $selectdp="select count(*) from dpdam where damcod =".$_GET["code"]." and damexe=".$_GET["exe"];
	//echo $selectopr;
	$curdp= odbc_exec($cnx,$selectdp);
	$row_Recorddp = odbc_fetch_row($curdp);
	$nbdp =odbc_result($curdp,1);
	if($nbdp !=0)
	{
	?>
	<script language="javascript">
	alert('Suppression impossible !');
	window.location = 'maj_dam.php?code='+<?php echo $code;?>+'&exe='+<?php echo $exe;?>;
	</script>
	<?php }
	else
	{
	$reqsup="delete from damd where damexe = ".$_SESSION["exe"]." and damcod=".$_GET["code"]." and asfcod =".$_GET["exe"];
	$curdetail= odbc_exec($cnx,$reqsup );
	$req="select * from dame where damexe = ".$_SESSION["exe"]." and damcod=".$_GET["code"];
	$curdap= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curdap);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curdap,6);
		$exeope =odbc_result($curdap,7);
	}
	$req="delete from operation where opeexe = ".$exeope." and opecod=".$codope;
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	?>
	<script language="javascript">
	window.location = 'ges_dam.php';
	</script>
	<?php }
	?>
</html>