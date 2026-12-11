<?php //@session_start();
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
?>
<head>
<title>Supprimer</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?php //la mise à jour de l'op&eacute;ration
$codart=$_REQUEST['codart'];
$parc=$_REQUEST['parc'];
$reqart="select * from art where ARTCOD =".$codart;
$curart= odbc_exec($cnx,$reqart );
$artopecod= odbc_result($curart,22);
$artopeexe= odbc_result($curart,23);

//la selection de l'operation le mise à jour
$selectopr="select count(*) from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);

//la cr&eacute;ation de l op&eacute;ration de type m
if ($nbopr==0)
	$reqopr="insert into operat values(".$artopecod.", '".$dateacc1."','art','".$login."', 'm',".$artopeexe.")";
//la mise à jour de l op&eacute;ration de type m
else 
	$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $ope;
$curop= odbc_exec($cnx,$reqopr);

//echo $codart;
$req="delete from artparc where artcod=".$codart." and grpcod=".$parc;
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
window.location = 'maj_art.php?cod='+<?php echo $codart;?>;
</script>
<?php }	?>
</body>
</html>