<?php
require("../verif1.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$dateacc1 =date("Ymd");
$reqnb="select count(*) from dpe where dpdlimit <'".$dateacc1."' and TCVALIDE=0";
//echo $reqnb;
$curnb= odbc_exec($cnx,$reqnb);
$nbtot =odbc_result($curnb,1);
$numpage=1;
$totpage=($nbtot-($nbtot%20))/20 +1;
// la liste des dp
$req="select * from dpe  where dpdlimit <'".$dateacc1."' and TCVALIDE=0 order by dpcod";
//echo $req;
$cur= odbc_exec($cnx,$req);
$tabdp=array();
$i=1;	
while (odbc_fetch_row($cur))
{
	$tabdp[$i][1] =odbc_result($cur,1);
	$tabdp[$i][2] =odbc_result($cur,2);
	$tabdp[$i][3] =odbc_result($cur,3);
	$tabdp[$i][4]=odbc_result($cur,12);
	$tabdp[$i][5]=odbc_result($cur,14);
	$aa=substr($tabdp[$i][3],0,4);
	$mm=substr($tabdp[$i][3],4,2);
	$jj=substr($tabdp[$i][3],6,2);
	$tabdp[$i][6]=$jj.'/'.$mm.'/'.$aa;
	$aal=substr($tabdp[$i][5],0,4);
	$mml=substr($tabdp[$i][5],4,2);
	$jjl=substr($tabdp[$i][5],6,2);
	$tabdp[$i][7]=$jjl.'/'.$mml.'/'.$aal;
	//comptage des fournisseurs contact&eacute;s
	$reqfrs="select count(*) from dpfrs  where dpcod =".$tabdp[$i][1]." and dpexe=".$tabdp[$i][2];
	//echo $req;
	$curfrs= odbc_exec($cnx,$reqfrs);
	$tabdp[$i][8]=odbc_result($curfrs,1);
	//comptage des offres re&ccedil;us
	$reqoff="select count(*) from offe  where dpcod =".$tabdp[$i][1]." and dpexe=".$tabdp[$i][2];
	//echo $req;
	$curoff= odbc_exec($cnx,$reqoff);
	$tabdp[$i][9]=odbc_result($curoff,1);
	//////
	$i+=1;
}
//$nbtot=$i-1;
/*for ($j=1; $j<=$nbtot;$j++)
{
	if ($tabdp[$j][1]!=NULL)
	{
	$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	echo "<tr bgcolor=\"".$bgcolor."\"><td>".$tabdp[$j][1]."</td><td>".$tabdp[$j][2]."</td><td>".$tabdp[$j][6]."</td><td>".$tabdp[$j][4]." Jours</td><td>".$tabdp[$j][7]."</td>";
	echo" <td align='center'>".$tabdp[$j][8]."</td>";
	echo" <td align='center'>".$tabdp[$j][9]."</td></tr>";		
	}
}*/
	
for($j=1; $j<=$totpage; $j++)
{
?>
<head>
<title>Edition DP date limite d&eacute;pac&eacute;e</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.Style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}

.Style4 {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
.Style8 {
	font-size: 22px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
.Style5 {
	color: #000000;
	font-size: 16px;
}
-->
</style>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<table width="90%" align="center">
  <tr>
    <td>&nbsp;</td>
    <td width="49%" rowspan="4" align="center"><span class="Style4">
  <p>Liste  des Demande de Prix date limite d&eacute;pac&eacute;e</p>
    </span></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td align="center" width="29%"><span class="Style5"><strong>Direction des Achats &amp; March&eacute;s </strong></span></td>
    <td width="10%"><strong>Edit&eacute; le  : </strong></td>
    <td width="12%"><strong><?php echo $dateacc;?></strong></td>
  </tr>
  <tr>
    <td align="center"><span class="Style5"><strong>Division des Achats </strong></span></td>
    <td><strong>Agent  : </strong></td>
    <td><span class="Style5"><strong><?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="Style5"><strong>Service des Achats locaux </strong></span></td>
    <td><strong>Page : </strong></td>
    <td><strong><?php echo $j.'/'.$totpage;?></strong></td>
  </tr>
</table>
<table align="center" width="100%">
<tr><td>&nbsp;</td></tr>
<tr><td>
<table align="center" width="80%" ><tr><td><table cellpadding="1" cellspacing="0" border="1">
	<tr align="center">
	<td width="15%"><span class="Style2">Num</span></td>
	<td width="10%"><span class="Style2">Exercice</span></td>
	<td width="15%"><span class="Style2">Date cr&eacute;ation</span></td>
	<td width="20%"><span class="Style2">Delais de r&eacute;ponse</span></td>
	<td width="15%"><span class="Style2">Date limite</span></td>
	<td width="15%"><span class="Style2">Nb FRS contact&eacute;</span></td>
	<td width="15%"><span class="Style2">Nb offre r&eacute;&ccedil;us</span></td></tr>
	<?php $bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	for($cc=(($j-1)*20); $cc<=($j*20); $cc++)
	{
	//echo 'cc'.$cc;
		if ($tabdp[$cc][1]!=NULL)
		{
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$tabdp[$cc][1]."</td><td>".$tabdp[$cc][2]."</td><td>".$tabdp[$cc][6]."</td><td>".$tabdp[$cc][4]." Jours</td><td>".$tabdp[$cc][7]."</td>";
		echo" <td align='center'>".$tabdp[$cc][8]."</td>";
		echo" <td align='center'>".$tabdp[$cc][9]."</td></tr>";		
		}
	}
	?>
	</table>
	<?php }
?>
</td></tr></table></td></tr></table>

<script language="JavaScript" type="text/JavaScript">
<!--
window.print();
//window.location='ges_dap.php';
</script>

</html>