<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
//$exedp=$_SESSION["exe"];
// le type de la DP locale ou etrangé
//echo 'tester';

//verification des drois locale!!!
$req1="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =604";
//echo $req2;
$cur1= odbc_exec($cnx,$req1);
$nbglo=odbc_result($cur1,1);


//verification des drois locale!!!
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60401";
//echo $req2;
$cur2= odbc_exec($cnx,$req2);
$nbloc=odbc_result($cur2,1);

// Etranger 
//verification des drois locale!!!
$req3="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60402";
//echo $req2;
$cur3= odbc_exec($cnx,$req3);
$nbetr=odbc_result($cur3,1);
//echo 'loc'.$nbloc.'etr'.$nbetr;
if(($nbloc==1)&&($nbetr==1))
{

?>
<script language="JavaScript">
window.location ='ges_dp_glob.php';
</script>
<?php
}
else
if($nbloc==1)
{
?>
<script language="JavaScript">
window.location ='ges_dp_loc.php';
</script>
<?php
}
else
if($nbetr==1)
{
?>
<script language="JavaScript">
window.location ='ges_dp_etr.php';
</script>
<?php } ?>