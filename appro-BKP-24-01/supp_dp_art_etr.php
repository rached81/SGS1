<?php require("../verif1.php");
include("../connect.php");
$code=$_REQUEST['code'];
$exedp=$_REQUEST['exedp'];
$art=$_REQUEST['art'];

$reqart="select * from dpetrd where dpcod =".$code." and dpexe=".$exedp." and artcod =".$art;
$curart= odbc_exec($cnx,$reqart );
$dapcod = odbc_result($curart,3);
$dapexe = odbc_result($curart,4);

// mise a jour etat article et dapp
$reqmajdappd="update dapd set etboncod= 1 where dapcod =".$dapcod." and dapexe=".$dapexe." and artcod =".$art;
$curmajdappd= odbc_exec($cnx,$reqmajdappd);

$reqmajdapp="update dape set etboncod= 1 where dapcod =".$dapcod." and dapexe=".$dapexe;
$curmajdapp= odbc_exec($cnx,$reqmajdapp);					
///

$reqsup="delete from dpetrd where dpexe = ".$exedp." and dpcod=".$code." and artcod =".$art;
//echo $reqsup;
$curdetail= odbc_exec($cnx,$reqsup );
//echo $codart;
?>
<script language="javascript">
window.location = 'maj_dp_etr.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
</script>
</html>