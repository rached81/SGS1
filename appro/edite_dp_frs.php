<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$exedp=$_REQUEST['exedp'];
$code=$_REQUEST['code'];
?>
<head>
<title>Ajout DApp detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
 <?php $req="select * from dape where dapexe = ".$exedp." and dapcod=".$code;
	$curdap= odbc_exec($cnx,$req);
	//echo $req;
	$row_Recordset1 = odbc_fetch_row($curdap);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$coddap =odbc_result($curdap,1);
		$exedap =odbc_result($curdap,2);
		$tachcod =odbc_result($curdap,3);
		$etbcod =odbc_result($curdap,4);
		$joucod =odbc_result($curdap,5);
		$dapdate =odbc_result($curdap,8);
		$urgent =odbc_result($curdap,10);
		$a=substr($dapdate,0,4);
		$m=substr($dapdate,4,2);
		$j=substr($dapdate,6,2);
		
		//$dapexe =odbc_result($curcod,3);
	}
	$reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	$reqnbr='select count(*) from dapd where dapexe = '.$exedp.' and dapcod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	//$nbpage=($nb-($nb%10))/10 + 1;
	$nbpage= 1;
	//echo $nbpage;
//echo 'nb'.$nb;
	//$cod=$cod+1;
	?>
<p>&nbsp;</p>
<table width="100%"><tr><td align="center" width="28%"><span class="noir_16"><strong>Direction Gestion des Stocks</strong></span></td>
  <td rowspan="3" align="center" width="46%"><samp class="Titre_bleu">
  <?php  if ($urgent==0) echo "<p>Demande d'Approvisionnement</p>"; 
  else echo "<p>Demande d'Approvisionnement Urgente</p>";?> </samp>  </td>
  <td width="9%"><span class="noir_16"> <strong>Edit&eacute; le : </strong></span></td>
  <td width="17%"><span class="noir_16"><strong><?php echo $datehh;?></strong></span></td>
</tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Division GES</strong></span></td>
    <td colspan="2"><span class="noir_16"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Service Gestion</strong></span></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<table align="center" width="100%">
<tr><td colspan="4"><p>&nbsp;</p>
<table align="center" width="100%" ><tr><td> </td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend></legend>
<table width="97%">	
  <tr>
    <td width="19%"><span class="noir_16"><strong> Num DApp: </strong></span></td>
    <td width="27%"><?php echo $coddap;?>	</td>
    <td width="6%">&nbsp; </td>
	<td width="26%"><span class="noir_16"><strong>Exercice : </strong></span></td>
	<td width="22%"><?php echo $exedap?></td>
	</tr>
	
	<tr>
	<td><span class="noir_16"><strong>Type DApp:</strong></span></td>
	<td><?php echo $nomtyp;	?>	</td>
	<td>&nbsp;</td>
	<td><span class="noir_16"><strong>Date de cr&eacute;ation DApp:</strong></span></td>
	<td><?php echo $j.'/'.$m.'/'.$a;?></td>
	</tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	
	</td></tr></table>
</td></tr>
<tr><td>&nbsp; </td></tr>
</table>

<table width="100%" align="center">
  <tr>
    <td><fieldset>
      <legend></legend>
      <br>
      <table border="1" cellpadding="0" cellspacing="0" width="100%">
        <tr>
          <td><span class="noir_16"><strong> N&deg;</strong></span></td>
          <td align="center"><span class="noir_16"><strong> Code art</strong></span></td>
          <td align="center"><span class="noir_16"><strong> R&eacute;f&eacute;rence</strong></span></td>
          <td align="center"><span class="noir_16"><strong> U.D</strong></span></td>
          <td align="center"><span class="noir_16"><strong> Qt&eacute; propos&eacute;e</strong></span></td>
          <td align="center"><span class="noir_16"><strong> Qt&eacute; à commander</strong></span></td>
          <td align="center"><span class="noir_16"><strong> D&eacute;signation</strong></span></td>
		  <td align="center"><span class="noir_16"><strong> Observation</strong></span></td>
          <td></td>
        </tr>
        <?php //$inf=($j -1)*10;
//$sup=($j)*10 +1;
//$seq=1;
//$req2='select * from dapd where dapexe = '.$exe.' and dapcod='.$code.' and artseq >'.$inf.' and artseq <'.$sup.' order by artseq';
$req2='select * from dapd where dapexe = '.$exedp.' and dapcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	//$qtecom= odbc_result($cur2,5);
	$seqart= odbc_result($cur2,4);
	$ref= odbc_result($cur2,8);
	$obs= odbc_result($cur2,10);
	if ($obs==' ') $obs='&nbsp;';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart);
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
	}
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	if (odbc_fetch_row($curud))     
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	}
	//$name="codart".$seq;
	echo '<tr><td width="5%">'.$seqart.'</td>';
	echo '<td width="11%">'.$artcod.'</td>';
	echo '<td width="12%">'.$ref.'</td>';
	if($udart==01) echo '<td width="5%">'.$n1.'</td>';
	else echo '<td width="5%">'.$n1.'-'.$n2.'</td>';
	echo '<td width="11%" align="right">'.$qteprop.'</td>';
	echo '<td width="11%">&nbsp;</td>';
	echo '<td width="20%">'.$artlib.'</td>';
	echo '<td width="30%">'.$obs.'</td>';
echo '</tr>';
}
?>
      </table>
    </fieldset></td>
  </tr>
</table>
<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=13-$nb + 2;
for ($compt=1; $compt < $rest; $compt++)
{
//echo '<p>&nbsp;</p>'
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>
<table width="100%">
<tr><td width="100%">
<fieldset>
<legend>Signature : </legend><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="20%" rowspan="2"><table width="100%"><tr>
  <td><strong>Chef du Service  </strong></td>
</tr><tr>
  <td><strong>Gestion </strong></td>
</tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Chef du Service </strong></td>
    </tr>
    <tr>
      <td><strong>M.C </strong></td>
    </tr>
    
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Chef de la Division </strong></td>
    </tr>
    <tr>
      <td><strong>GES </strong></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Directeur </strong></td>
    </tr>
    <tr>
      <td><strong>Gestion des stocks </strong></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>
  </td>
  <td width="20%" rowspan="2"><table width="100%"><tr><td><strong>Observation</strong></td></tr><tr><td>&nbsp;  </td></tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
</tr>
</table>
</fieldset>
</td></tr>
</table>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
	//window.location='ges_dap.php';
</script>
</html>