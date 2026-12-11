<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y");

$exebti=$_REQUEST['exebti'];
$code=$_REQUEST['code'];
?>
<head>
<title>Edite BTI</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<body  background="../images/sigle.gif">

 <?php
$req="select * from btie where btiexe = ".$exebti." and bticod=".$code;
$curbti= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curbti);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$codbti =odbc_result($curbti,1);
	$exebti =odbc_result($curbti,2);
	$btidate =odbc_result($curbti,3);
	$srv =odbc_result($curbti,8);
	$magdem =odbc_result($curbti,6);
	$magexp =odbc_result($curbti,7);
	$aa=substr($btidate,0,4);
	$mm=substr($btidate,4,2);
	$jj=substr($btidate,6,2);
	$joucod =odbc_result($curbti,10);
}
	
	$reqnbr='select count(*) from btid where btiexe = '.$exebti.' and bticod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	$nbpage=($nb-($nb%13))/13 + 1;
	//$nbpage= 1;
	//echo $nbpage;
//echo 'nb'.$nb;
	//$cod=$cod+1;
	
for($cpt=1;$cpt<=$nbpage;$cpt++)
{
$cptligne=0;
$debut=(($cpt-1)*13) + 1;
$fin=$cpt*13; 
	?>
<table width="100%">
<tr>
  <td align="center" width="3%">&nbsp;</td>
  <td align="left" width="23%">Direction District </td>
  <td rowspan="2" align="center" width="47%"><samp class="Titre_bleu">Demande de Transfert Inter Magasin (B.T.I)</samp></td>
  <td width="10%"><span class="noir_14"> Edit&eacute;e le : </span></td>
  <td width="17%"><span class="noir_14"><?php echo $datehh;?></span></td>
</tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td align="left"><span class="noir_14">Division Gestion &amp; Administration du Personnel </span></td>
    <td colspan="2"><span class="noir_14">Agent : <?php echo $_SESSION['login'];?></span></td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td align="left"><span class="noir_14">Service Gestion</span></td>
    <td align="center" width="47%"><samp class="Titre_bleu"><?php echo $codbti.'/'.$exebti;?></samp></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<br>
<table align="center" width="100%">
<tr>
    <td width="23%"><span class="noir_16"><strong>Date de cr&eacute;ation BTI:</strong></span></td>
    <td width="25%"><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
    <td width="4%">&nbsp; </td>
	<td width="25%"><span class="noir_16"><strong>Page : </strong></span></td>
	<td width="23%"><?php echo $cpt.'/'.$nbpage;?></td>
</tr>
<tr>
	<td><strong>Magasin demandeur:</strong></td>
	<td><?php echo $magdem;?></td>
	<td>&nbsp;</td>
	<td><strong>Magasin expediteur:</strong></td>
	<td><?php echo $magexp;?></td>
</tr>
</table>
<br>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
	<tr align="center">
		<td width="03%"><span class="noir_16"><strong> N&deg;</strong></span></td>
		<td width="08%"><span class="noir_16"><strong> Code art</strong></span></td>
		<td width="30%"><span class="noir_16"><strong> D&eacute;signation</strong></span></td>
		<td width="03%"><span class="noir_16"><strong> U.D</strong></span></td>
		<td width="07%"><span class="noir_16"><strong> Qt&eacute; Dem </strong></span></td>
		<td width="07%"><span class="noir_16"><strong> Qt&eacute; Liv </strong></span></td>
		<td width="07%"><span class="noir_16"><strong> Qt&eacute; Re&ccedil;u </strong></span></td>
		<td width="20%"><span class="noir_16"><strong> Observations</strong></span></td>
	</tr>
<?php 
$const=array();
$req2='select * from btid where btiexe = '.$exebti.' and bticod='.$code.' and BTISEQ<='.$fin.' and BTISEQ >='.$debut.' order by BTISEQ';
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,4);
	$udart = odbc_result($cur2,9);
	$qtedem = odbc_result($cur2,5);
	$qtedem1=(int) ($qtedem);
	$qteliv = odbc_result($cur2,6);
	$qteliv1=(int) ($qteliv);
	if ($qteliv1== 0)  $qteliv1= "---";
	$qterec = odbc_result($cur2,7);
	$qterec1=(int) ($qterec);
	if ($qterec1== 0)  $qterec1= "---";
	$seqart = odbc_result($cur2,3);
	$obs= odbc_result($cur2,11);
	//$refart= odbc_result($cur2,8);
	$reqart='';
	$cptligne=$cptligne+1;
	if ($obs==' ') $obs='&nbsp;';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart);
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib1 = odbc_result($curart,24);
		$artlib=trim($artlib1);
		$artss= (int)(odbc_result($curart,5));
		$artsa= (int)(odbc_result($curart,4));
	}
	//*************************************************
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	if (odbc_fetch_row($curud))     
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	}
	echo '<tr>';
	echo '<td align="center" width="3%">'.$seqart.'</td>';
	echo '<td align="right" width="08%">'.$artcod.'</td>';
	echo '<td width="20%"><font size="-1">'.$artlib.'</font></td>';
	if($udart==01) echo '<td align="center" width="3%">'.$n1.'</td>';
	else echo '<td align="center" width="3%">'.$n1.'-'.$n2.'</td>';
	echo '<td width="07%" align="right">'.$qtedem1.'</td>';
	echo '<td width="07%" align="right">'.$qteliv1.'</td>';
	echo '<td width="07%" align="right">'.$qterec1.'</td>';
//	echo '<td width="07%" align="right">&nbsp;</td>';
	echo '<td width="10%"><font size="-1">'.$obs.'&nbsp;</font></td>';
	echo '</tr>';
}
?>
</table>

<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=14-$cptligne; //20 //18
//echo $rest;
	for ($compt=1; $compt < $rest; $compt++)
	{
	echo '<tr><td>&nbsp;</td></tr>';
	}
?>
</table>
<!--Siganture -->
<table width="100%">
<tr>
	<td width="50%">
		<table width="100%" border="1" cellpadding="0" cellspacing="0" >
		<tr>
			<td colspan="2" align="center"><strong>Magasin Demandeur </strong></td>
		</tr>
		<tr>
			<td width="25%" align="center"><strong>Agent Demande </strong></td>
			<td width="25%" align="center"><strong> Agent Reception </strong></td>
		</tr>
		<tr>
			<td align="center">
			<table width="100%">
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
			</td>
			<td align="center">
			<table width="100%">
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
			</td>
		</tr>
		</table>
	</td>
	<td width="50%">
		<table width="100%" border="1" cellpadding="0" cellspacing="0" >
		<tr>
			<td colspan="2" align="center"><strong>Magasin Expediteur </strong></td>
		</tr>
		<tr>
			<td width="25%" align="center"><strong>Agent </strong></td>
			<td width="25%" align="center"><strong> Chef Magasin </strong></td>
		</tr>
		<tr>
			<td align="center">
			<table width="100%">
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
			</td>
			<td align="center">
			<table width="100%">
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
			</td>
		</tr>
		</table>
	</td>
</tr>
</table>
<?php } ?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
//	window.location ='ges_bti.php';
</script>
</html>