<?php
include("../connect.php");
require("../verif1.php");

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y");
$exedam=$_REQUEST['exedam'];
$code=$_REQUEST['code'];
?>
<head>
<title>Edite DAM</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body>
 <?php 

 function get_lib_ud($cnx,$cdud)
 {
 	$requd="select * from UDIST where udcod = ". $cdud;
	$curud= odbc_exec($cnx,$requd);
	if (odbc_fetch_row($curud) != null)     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,2);
		$n1 =odbc_result($curud,4);
		return $nomud.' - '.$n1;
	}
 }
 $req="select * from dame where damexe = ".$exedam." and damcod=".$code;
	$curdam= odbc_exec($cnx,$req);
	//echo $req;
	$row_Recordset1 = odbc_fetch_row($curdam);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$coddam =odbc_result($curdam,1);
		$exedam =odbc_result($curdam,2);
		$tachcod =odbc_result($curdam,3);
		$etbcod =odbc_result($curdam,4);	
		$damdate =odbc_result($curdam,7);
		$urgent =odbc_result($curdam,8);
		$codoper =odbc_result($curdam,5);
		$exeoper =odbc_result($curdam,6);
		$mag =odbc_result($curdam,10);
		$srv =odbc_result($curdam,9);
		$aa=substr($damdate,0,4);
		$mm=substr($damdate,4,2);
		$jj=substr($damdate,6,2);
		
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
	$reqnbr='select count(*) from damd where damexe = '.$exedam.' and damcod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	//$nbpage=($nb-($nb%10))/10 + 1;
	$nbpage= 1;
	//echo $nbpage;
//echo 'nb'.$nb;
	//$cod=$cod+1;
	?>

<table width="100%"><tr>
  <td align="center" width="3%">&nbsp;</td>
  <td width="23%" rowspan="2" align="center"><span class="noir_14"><strong>Soci&eacute;t&eacute; des Transports de Tunis S.T.T </strong></span></td>
  <td rowspan="2" align="center" width="47%"><samp class="Titre_bleu">
  <?php if ($urgent==0) echo "<p>Demande d'Achat de materiel</p>"; 
  else echo "<p>Demande d'Achat de materiel Urgente</p>";?> </samp>  </td>
  <td width="10%"><span class="noir_14"> Edit&eacute;e le : </span></td>
  <td width="17%"><span class="noir_14"><?php echo $datehh;?></span></td>
</tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td colspan="2"><span class="noir_14">Agent : <?php echo $_SESSION['login'];?></span></td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="center" width="47%"><samp class="Titre_bleu"><?php echo $coddam.'/'.$exedam;?></samp></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>

<br>
<table align="center" width="100%">
<tr><td colspan="4">
<table align="center" width="100%" ><tr><td>

<!--<fieldset>
<legend></legend>-->
<table width="100%">	
  <tr>
    <td width="20%"><span class="noir_16"><strong> Num DAM: </strong></span></td>
    <td width="40%"><?php echo $coddam;?>/<?php echo $exedam;?></td>
	<td width="20%"><span class="noir_16"><strong>Exercice : </strong></span></td>
	<td width="20%"><?php echo $exedam;?></td>
	</tr>
	
	<tr>
	<td><span class="noir_16"><strong>Type DAM:</strong></span></td>
	<td><?php echo $nomtyp;	?>	</td>
	<td><span class="noir_16"><strong>Date de cr&eacute;ation DAM:</strong></span></td>
	<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
	</tr>
	<tr>
<?php
$req_sutil="select * from SUTIL where suticod=".$srv; 
$res_sutil= odbc_exec($cnx,$req_sutil);
$lib_util= odbc_result($res_sutil,2);
?>
	  <td><strong>Service demandeur: </strong></td>
	  <td><?php echo $srv;?> - <?php echo $lib_util;?></td>
	  <td><strong>Magasin <!--recepteur-->: </strong></td>
	  <td><?php echo $mag;?></td>
	  </tr>
	<!--<tr><td><b>BCI N&deg; :</b> ............</td></tr>-->
	</table>

	<!--</fieldset>-->
	
</td></tr>
</table>



<table width="100%" align="center">
  <tr>
    <td><!--<fieldset>
      <legend></legend>-->
      <br>
      <table border="1" cellpadding="0" cellspacing="0" width="100%">
        <tr align="center">
          <td width="3%"><span class="noir_16"><strong> N&deg;</strong></span></td>
          <td width="30%"><span class="noir_16"><strong> D&eacute;signation </strong></span></td>
          <td width="20%"><span class="noir_16"><strong> R&eacute;f&eacute;rence</strong></span></td>
		  <td width="07%"><span class="noir_16"><strong> Qt&eacute; &agrave; commander</strong></span></td>
		  <td width="07%"><span class="noir_16"><strong> U.C </strong></span></td>
          <td width="20%"><span class="noir_16"><strong> Observation</strong></span></td>
        </tr>
        <?php 
$const=array();
$req2='select * from damd where damexe = '.$exedam.' and damcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artseq = odbc_result($cur2,4);
	//$udart = odbc_result($cur2,7);
	$qteliv = odbc_result($cur2,7);
	$qteliv1=(int) ($qteliv);
	$artlib = odbc_result($cur2,3);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,6);
	$note= odbc_result($cur2,8);
	$type= odbc_result($cur2,10);
	$ud= get_lib_ud($cnx,odbc_result($cur2,11));
	if($type==01) $type1='M&eacute;canique';
	else
	 $type1='Non M&eacute;canique';	
	//$name="codart".$seq;
	echo '<tr><td>'.$artseq.'</td>';
	echo '<td>'.$artlib.'</td>';
	echo '<td>&nbsp;'.$refart.'</td>';
	echo '<td  align="right">'.number_format($qtecom,0,',',' ').'</td>';
//	echo '<td  align="right">'.number_format($qtecom,3,',','.').'</td>';
	echo '<td width="07%">'.$ud.'</td>';
	echo '<td width="07%">&nbsp;'.$note.'</td>';
echo '</tr>';
}
?>
      </table>
    <!--</fieldset>--></td>
  </tr>
</table>

<table>
<tr><td>&nbsp;</td></tr>
<?php
$rest=17-$nb;
for ($compt=1; $compt < $rest; $compt++)
{
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>

<table width="100%">
<tr><td width="100%">
<!--<fieldset>
<legend>Signature : </legend>-->
NB : Pour toute information compl&eacute;mentaire s'adresser au service demandeur.
<br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="20%" rowspan="2"><table width="100%"><tr>
  <td><strong>Service Demandeur  </strong></td>
</tr><tr>
  <td>&nbsp;</td>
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
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></td>
  <td width="20%" rowspan="2" valign="top"><table width="100%">
    <tr>
      <td><strong>Directeur</strong></td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Visa G.E.S</strong></td>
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
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>
  </td>
  <td width="20%" rowspan="2"><table width="100%"><tr>
    <td><strong>Direction</strong></td>
  </tr><tr><td><strong>des Achats</strong> </td>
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
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
</tr>
</table>
<!--</fieldset>-->
</td></tr>
</table>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</body>
</html>