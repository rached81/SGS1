<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body  bgcolor="#F4F7F7" >
<?php //la mise à jour de l'op&eacute;ration
$reqart="select * from art where ARTCOD =".$codart;
$curart= odbc_exec($cnx,$reqart );
$artopecod= odbc_result($curart,22);
$artopeexe= odbc_result($curart,23);

//la selection de l'operation le mise à jour
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$login=$_SESSION['login'];

$ope="insert into operat values(".$artopecod.", '".$dateacc1."','art' ,'ART','".$login."', 's',".$artopeexe.")";
//echo $ope;
echo $req1;
$cur0= odbc_exec($cnx,$ope );

//echo $codart;
$req="update art set ETATCOD = 3 where artcod=".$codart;
//echo $req;
$cur= odbc_exec($cnx,$req );
if(!$cur)
{
echo 'la requette a echou&eacute;e! <a href="ges_art.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_art.php';
</script>
<?php }	
?><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>