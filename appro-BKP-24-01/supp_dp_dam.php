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
	}
if($tcvalide!=1)
{	
	$reqdapp1="select dame.damcod, dame.damexe from dame, dpdam where dpdam.damcod=dame.damcod and dame.damexe=dpdam.damexe and dpdam.dpexe=".$exedp." and dpdam.dpcod =".$code;
	$curdapp1= odbc_exec($cnx,$reqdapp1);
	while (odbc_fetch_row($curdapp1))     
	{
	$coddap =odbc_result($curdapp1,1);
	$exedap =odbc_result($curdapp1,2);
	$reqmajdapp="update dame set etboncod= 1 where damcod =".$coddap." and damexe=".$exedap;
	//echo $reqmajdapp;
	$curmajdapp= odbc_exec($cnx,$reqmajdapp);
	$reqmajdappd="update damd set etboncod= 1 where damcod =".$coddap." and damexe=".$exedap;
	//echo $reqmajdapp;
	$curmajdappd= odbc_exec($cnx,$reqmajdappd);	
	}
	$reqdapp="delete from dpdam where dpexe = ".$exedp." and dpcod=".$code;
	$curdapp= odbc_exec($cnx,$reqdapp );
	
	$reqfrs="delete from dpfrsdam where dpexe = ".$exedp." and dpcod=".$code;
	$curfrs= odbc_exec($cnx,$reqfrs );
		
	$reqdetail="delete from dpdamd where dpexe = ".$exedp." and dpcod=".$code;
	$curdetail= odbc_exec($cnx,$reqdetail );
	
	$req="delete from dpdame where dpexe = ".$exedp." and dpcod=".$code;
	$cur= odbc_exec($cnx,$req );
	
	//$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
	//$cur= odbc_exec($cnx,$req );
	
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="ges_dpdam.php" class="van">essayer de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location = 'ges_dpdam.php';
	</script>
	<?php }
}	
else
{
	?>
	<script language="javascript">
	alert("Impossible de supprimer cette DP le : TC est d&eacute;jas valid&eacute; ");
	window.location = 'ges_dpdam.php';
	</script>
	<?php }


?>

</html>