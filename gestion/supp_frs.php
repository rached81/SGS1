<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
?>
<head>
<title>Supprimer</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php $reqfr="select * from frs where frscod=".$frscod;
$curfr= odbc_exec($cnx,$reqfr);
$fropecod= odbc_result($curfr,4);
$fropeexe= odbc_result($curfr,5);
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$login=$_SESSION['login'];

$ope="insert into operat values(".$fropecod.", '".$dateacc1."','FRS','".$login."', 's',".$fropeexe.")";
//echo $ope;
//echo $req1;
$cur0= odbc_exec($cnx,$ope );
//echo $codart;
//$req0="delete frsdom where frscod=".$frscod;
$req1="update frs set etatcod=3 where frscod=".$frscod;

//echo $req;
//$cur0= odbc_exec($cnx,$req0 );
$cur1= odbc_exec($cnx,$req1 );

if(!$cur0 ||!$cur1)
{
echo 'la requette a echou&eacute;e! <a href="ges_frs.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_frs.php';
</script>
<?php } ?>
</body>
</html>