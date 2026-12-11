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
<?php //echo $codart;
$req0="delete from  frsdom where domcod=".$domcod;
$req1="update domaine set etatcod =3 where domcod=".$domcod;

//echo $req;
$cur0= odbc_exec($cnx,$req0 );
$cur1= odbc_exec($cnx,$req1 );

if(!$cur0 ||!$cur1)
{
echo 'la requette a echou&eacute;e! <a href="ges_dom.php">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_dom.php';
</script>
<?php }	?>
</body>
</html>