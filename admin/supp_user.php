<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>
<body>
<?php 
$log=$_REQUEST['log'];
$reqma="select * from util where utilog='".$log."'";
$curma= odbc_exec($cnx,$reqma);
$maopecod= odbc_result($curma,6);
$maopeexe= odbc_result($curma,7);
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$login=$_SESSION['login'];

//$ope="insert into operat values(".$maopecod.", '".$dateacc1."','util','".$login."', 's',".$maopeexe.")";
//echo $ope;
//echo $req1;
//$cur0= odbc_exec($cnx,$ope );
//echo $codart;
$req="update util set ETATCOD = 3 where utilog='".$log."'";
//echo $req;
$cur= odbc_exec($cnx,$req );

//reste à mettre à jour l'op&eacute;ration !!!!!!!!

if(!$cur)
{
echo 'la requette a echou&eacute;e! <a href="ges_user.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_user.php';
</script>
<?php }	?>
<table align="center">
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>