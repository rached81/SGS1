<?php //@session_start();
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
?>
<head>
<title>Cloture</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php 
$cod=$_REQUEST['cod'];
$req="update exercice set EXECLO = 1 where execod=".$cod;
//echo $req;
$cur= odbc_exec($cnx,$req );

//reste à mettre à jour l'op&eacute;ration !!!!!!!!

if(!$cur)
{
echo 'la requette a echou&eacute;e! <a href="ges_exe.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_exe.php';
</script>
<?php }	?>
</body>
</html>