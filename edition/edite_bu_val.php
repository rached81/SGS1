<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
?>

<head>
<title>Liste  des entr&eacute;es locales valoris&eacute;es</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_be_loc.php';
}
function JSRetour() {
window.location = 'eta_be_loc.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="right"><tr>
  <td>edit&eacute; le: &nbsp;&nbsp;&nbsp;<?php echo $datehh =date("d/m/Y"); ?></td>
</tr></table>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Liste  des Entr&eacute;es Valoris&eacute;es </p></div></td></tr>
<tr><td>
<?php 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;
$back_color1 = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;  
$bgcolor0= "#CCCCCC" ;                         
                          
$bgcolor = $back_color4;
//$dateacc =date("Ymd");
$dateacc1 =date("Ymd");
$reqnb="select count(*) from bee where ETBONCOD =11 and beEXE=".$_SESSION['exe'];
//echo $reqnb;
$curnb= odbc_exec($cnx,$reqnb);
$nbtot =odbc_result($curnb,1);
if ($nbtot>0)
{
	$tabdp=array();
	
	//$page=1;
	?>
<?php //echo $totpage.'///';
	$req="select * from bee  where ETBONCOD =11 and beEXE=".$_SESSION['exe']." order by becod";
	//echo $req;
	$cur= odbc_exec($cnx,$req);
	?>
<table border="1" align="center" cellpadding="0" cellspacing="0" width="95%" >
<tr>
<td width="100%" >
<table width="100%" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr align='center'>
    <td width='5%'><span class=\"Libelle\">Num</span></td>
    
    <td width='5%'><span class=\"Libelle\">B.C</span></td>
    <td width='5%'><span class=\"Libelle\">Date cr&eacute;at</span></td>
    <td width='5%'><span class=\"Libelle\">Date Valoris</span></td>
    <td width='5%'><span class=\"Libelle\">Magasin</span></td>
    <td colspan="8"><table width="100%">
      <tr>
        <td width="10%" align="center"><span class=\"Libelle\">Code art</span></td>
        <td width="50%" align="center"><span class=\"Libelle\">D&eacute;signation</span></td>
        <td width="7%" align="center"><span class=\"Libelle\">Qte</span></td>
        <td width="7%" align="center"><span class=\"Libelle\">QteSP</span></td>
        <td width="7%" align="center"><span class=\"Libelle\">Qte Ano</span></td>
        <td width="7%" align="center"><span class=\"Libelle\">PUHT</span></td>
        <td width="7%" align="center"><span class=\"Libelle\">Rem</span></td>
        <td width="7%" align="center"><span class=\"Libelle\">TVA</span></td>
      </tr>
    </table></td>
  </tr>
  <?php 
	//$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	$i=1;	
	while (odbc_fetch_row($cur))
	{
		$tabdp[$i][1] =odbc_result($cur,1);
		$tabdp[$i][2] =odbc_result($cur,2);
		
		$tabdp[$i][3] =odbc_result($cur,3);
		$tabdp[$i][4]=odbc_result($cur,4);
		$tabdp[$i][5]=substr(odbc_result($cur,7),6,2).'/'.substr(odbc_result($cur,7),4,2).'/'.substr(odbc_result($cur,7),0,4);
		$tabdp[$i][6]=substr(odbc_result($cur,8),6,2).'/'.substr(odbc_result($cur,8),4,2).'/'.substr(odbc_result($cur,8),0,4);
		$tabdp[$i][7]=odbc_result($cur,19);
		
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$tabdp[$i][1]."/".$tabdp[$i][2]."</td><td>".$tabdp[$i][3].'/'.$tabdp[$i][4]."</td><td>".$tabdp[$i][5]."</td><td>".$tabdp[$i][6]."</td><td>".$tabdp[$i][7]."</td><td colspan=\"8\"><table width='100%'  cellpadding='0' cellspacing='0' border='1'>";
		
		//recherche des articles
		$reqart="select * from bed where becod =".$tabdp[$i][1]." and beexe=".$tabdp[$i][2]." order by beSEQ";
		//echo $reqart;
		$curart= odbc_exec($cnx,$reqart);
		while (odbc_fetch_row($curart))
		{
			$artcod =odbc_result($curart,4);	
			$qte =odbc_result($curart,5);
			$qtesp =odbc_result($curart,6);
			$qteanom =odbc_result($curart,7);	
			$pufact =odbc_result($curart,10);
			$rem =odbc_result($curart,13);
			$tva =odbc_result($curart,11);	
			
			$reqlib="select * from art where artcod =".$artcod;
			$curlib= odbc_exec($cnx,$reqlib );
			$row_Recordsetart1 = odbc_fetch_row($curlib);
			if ( $row_Recordsetart1 != null ) 
			{
				$artlib = odbc_result($curlib,24);
			}
				$bgcolor0==$back_color2 ? $bgcolor0=$back_color1 : $bgcolor0=$back_color2;

			echo "<tr bgcolor=\"".$bgcolor0."\"><td width='10%'>".$artcod."</td><td width='50%'>".$artlib."</td><td width='7%'>".number_format($qte,0,',','.')."</td><td width='7%'>".number_format($qtesp,0,',','.')."</td><td width='7%'>".number_format($qteanom,0,',','.')."</td> <td width='7%'>".number_format($pufact,3,',','.')."</td><td width='7%'>".number_format($rem,0,',','.')."</td><td width='7%'>".number_format($tva,0,',','.')."</td></tr>";
		}
		echo "</table></td></tr>";	
		}
		

	echo '</table>';
}
else
echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste vide ! </td></tr></table>';
?>
</table>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>

    </font>
</html>