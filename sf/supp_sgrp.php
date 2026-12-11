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
<?php $reqsg="select * from sgrp where sgrcod=".$sgrpcod." and grpcod=".$grpcod;
$cursg= odbc_exec($cnx,$reqsg );
$sgopecod= odbc_result($cursg,5);
$sgopeexe= odbc_result($cursg,6);
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$login=$_SESSION['login'];

$ope="insert into operat values(".$sgopecod.", '".$dateacc1."','sgrp' ,'sgrp','".$login."', 's',".$sgopeexe.")";
//echo $ope;
echo $req1;
$cur0= odbc_exec($cnx,$ope );
//echo $codart;
$req1="update sgrp set etatcod=3 where sgrcod=".$sgrpcod." and grpcod=".$grpcod;

echo $req1;
$cur1= odbc_exec($cnx,$req1 );

if(!$cur1)
{
echo 'la requette a echou&eacute;e! <a href="ges_sgrp.php" class="van">essayer de nouveau</a>';
}
else
{
?>
<script language="javascript">
window.location = 'ges_sgrp.php';
</script>
<?php }	
?>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>