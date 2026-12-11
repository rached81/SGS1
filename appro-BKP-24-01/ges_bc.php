<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");

$tabexe=array(2000,2001,2002,2003,2004,2005,2006,2007,2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022);

//ordre de livraison locaux
$req1="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60701";
//echo $req2;
$cur1= odbc_exec($cnx,$req1);
$nbordre=odbc_result($cur1,1);

//ordre de livraison etranger
$req11="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60703";
//echo $req2;
$cur11= odbc_exec($cnx,$req11);
$nbordreetr=odbc_result($cur11,1); 


//verification des drois locale!!!
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =607";
//echo $req2;
$cur12= odbc_exec($cnx,$req12);
$nbglo=odbc_result($cur12,1);


//verification des drois locale!!!
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60702";
//echo $req2;
$cur2= odbc_exec($cnx,$req2);
$nbloc=odbc_result($cur2,1);

// Etranger 
//verification des drois locale!!!
$req3="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =60704";
//echo $req2;
$cur3= odbc_exec($cnx,$req3);
$nbetr=odbc_result($cur3,1);
//echo 'loc'.$nbloc.'etr'.$nbetr;
if(($nbloc==1)&&($nbetr==1))
{

?>
<script language="JavaScript">
window.location ='ges_bc_glob.php';
</script>
<?php
}
else
if($nbloc==1)
{
?>
<script language="JavaScript">
window.location ='ges_bc_loc.php';
</script>
<?php
}
else
if($nbetr==1)
{
?>
<script language="JavaScript">
window.location ='ges_bc_etr.php';
</script>
<?php } 
?>
