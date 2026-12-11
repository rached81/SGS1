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
<?php $reqcc="select * from const where constcod=".$constcod;
$curcc= odbc_exec($cnx,$reqcc);
$ccopecod= odbc_result($curcc,6);
$ccopeexe= odbc_result($curcc,7);
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$login=$_SESSION['login'];

$ope="insert into operat values(".$ccopecod.", '".$dateacc1."','CONST','".$login."', 's',".$ccopeexe.")";
//echo $ope;
//echo $req1;
$cur0= odbc_exec($cnx,$ope );
$req1="update const set etatcod=3 where constcod=".$constcod;

$cur1= odbc_exec($cnx,$req1 );

if(!$cur1)
{
echo 'la requette a echou&eacute;e! <a href="ges_const.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_const.php';
</script>
<?php } ?>
</body>
</html>