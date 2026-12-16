<?php
require("../verif1.php");
include("../connect.php");
$code=(int)$_REQUEST['code'];
$exedp=(int)$_REQUEST['exedp'];
$art=(int)$_REQUEST['art'];
$artlib = isset($_REQUEST['artlib']) ? rtrim($_REQUEST['artlib']) : '';
$artlib_sql = str_replace("'", "''", $artlib);

$where = "dpcod =".$code." and dpexe=".$exedp." and DPSEQ =".$art;
if ($artlib_sql !== '')
	$where .= " and rtrim(artlib) = '".$artlib_sql."'";

$reqart="select * from dpdamd where ".$where;
$curart= odbc_exec($cnx,$reqart );
if ($curart && odbc_fetch_row($curart))
{
	$dapcod = odbc_result($curart,3);
	$dapexe = odbc_result($curart,4);
	$artlib_db = str_replace("'", "''", rtrim(odbc_result($curart,5)));

	// remettre l'article de la DAM disponible (etat 1)
	$reqmajdappd="update damd set etboncod= 1 where damcod =".$dapcod." and damexe=".$dapexe." and rtrim(artlib) = '".$artlib_db."'";
	$curmajdappd= odbc_exec($cnx,$reqmajdappd);

	$reqmajdapp="update dame set etboncod= 1 where damcod =".$dapcod." and damexe=".$dapexe;
	$curmajdapp= odbc_exec($cnx,$reqmajdapp);

	$reqsup="delete from dpdamd where dpexe = ".$exedp." and dpcod=".$code." and DPSEQ=".$art." and rtrim(artlib) = '".$artlib_db."'";
	$curdetail= odbc_exec($cnx,$reqsup );
}
?>
<script language="javascript">
window.location = 'maj_dpdam.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
</script>
</html>
