<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
?>
<head>
<title>Supprimer</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php 
$cod=$_REQUEST['cod'];
$reqma="select * from mag where magcod=".$cod;
$curma= odbc_exec($cnx,$reqma);
$maopecod= odbc_result($curma,4);
$maopeexe= odbc_result($curma,5);
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$login=$_SESSION['login'];

$ope="insert into operat values(".$maopecod.", '".$dateacc1."','MAG','".$login."', 's',".$maopeexe.")";
//echo $ope;
//echo $req1;
$cur0= odbc_exec($cnx,$ope );
//echo $codart;
$req="update mag set ETATCOD = 3 where magcod=".$cod;
//echo $req;
$cur= odbc_exec($cnx,$req );

//reste à mettre à jour l'op&eacute;ration !!!!!!!!

if(!$cur)
{
echo 'la requette a echou&eacute;e! <a href="nouv_mag.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_mag.php';
</script>
<?php }	?>
</body>
</html>