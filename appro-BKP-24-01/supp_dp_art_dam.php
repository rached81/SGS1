<?php
require("../verif1.php");
include("../connect.php");
$code=$_REQUEST['code'];
$exedp=$_REQUEST['exedp'];
$art=$_REQUEST['art'];

$reqart="select * from dpdamd where dpcod =".$code." and dpexe=".$exedp." and DPSEQ =".$art;
$curart= odbc_exec($cnx,$reqart );
$dapcod = odbc_result($curart,3);
$dapexe = odbc_result($curart,4);
$artlib = odbc_result($curart,5);   

// mise a jour etat article et dapp
$reqmajdappd="update damd set etboncod= 1 where damcod =".$dapcod." and damexe=".$dapexe." and artlib like '%".$artlib."%'";
echo $reqmajdappd;
echo "<br>";
$curmajdappd= odbc_exec($cnx,$reqmajdappd);

$reqmajdapp="update dame set etboncod= 1 where damcod =".$dapcod." and damexe=".$dapexe;
echo $reqmajdapp;
echo "<br>";
$curmajdapp= odbc_exec($cnx,$reqmajdapp);					
///

$reqsup="delete from dpdamd where dpexe = ".$exedp." and dpcod=".$code." and DPSEQ=".$art;
echo $reqsup;
echo "<br>";
$curdetail= odbc_exec($cnx,$reqsup );
//echo $codart;
?>
<script language="javascript">
window.location = 'maj_dpdam.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
</script>
</html>