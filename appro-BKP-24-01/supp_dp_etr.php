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
	$req="select * from dpetre where dpexe = ".$exedp." and dpcod=".$code;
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
	$reqdapp1="select dape.dapcod, dape.dapexe from dape, dpdappetr where dpdappetr.dapcod=dape.dapcod and dape.dapexe=dpdappetr.dapexe and dpdappetr.dpexe=".$exedp." and dpdappetr.dpcod =".$code;
	$curdapp1= odbc_exec($cnx,$reqdapp1);
	while (odbc_fetch_row($curdapp1))     
	{
	$coddap =odbc_result($curdapp1,1);
	$exedap =odbc_result($curdapp1,2);
	$reqmajdapp="update dape set etboncod= 1 where dapcod =".$coddap." and dapexe=".$exedap;
	//echo $reqmajdapp;
	$curmajdapp= odbc_exec($cnx,$reqmajdapp);
	$reqmajdappd="update dapd set etboncod= 1 where dapcod =".$coddap." and dapexe=".$exedap;
	//echo $reqmajdapp;
	$curmajdappd= odbc_exec($cnx,$reqmajdappd);	
	}
	$reqdapp="delete from dpdappetr where dpexe = ".$exedp." and dpcod=".$code;
	$curdapp= odbc_exec($cnx,$reqdapp );
	
	$reqfrs="delete from dpfrsetr where dpexe = ".$exedp." and dpcod=".$code;
	$curfrs= odbc_exec($cnx,$reqfrs );
		
	$reqdetail="delete from dpetrd where dpexe = ".$exedp." and dpcod=".$code;
	$curdetail= odbc_exec($cnx,$reqdetail );
	
	$req="delete from dpetre where dpexe = ".$exedp." and dpcod=".$code;
	$cur= odbc_exec($cnx,$req );
	
	//$req="delete from operat where opeexe = ".$exeope." and opecod=".$codope;
	//$cur= odbc_exec($cnx,$req );
	
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="ges_dp_etr.php" class="van">essayer de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location = 'ges_dp.php';
	</script>
	<?php }
}	
else
{
	?>
	<script language="javascript">
	alert("Impossible de supprimer cette DP le : TC est d&eacute;jas valid&eacute; ");
	window.location = 'ges_dp.php';
	</script>
	<?php }


?>

</html>