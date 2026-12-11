<?php //@session_start();
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y");
$exebcn=$_REQUEST['exebcn'];
$code=$_REQUEST['code'];
?>
<head>
<title>Edite bcf</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
 <?php $req="select * from bcfe where bcfexe = ".$exebcn." and bcfcod=".$code;
	$curbcf= odbc_exec($cnx,$req);
	//echo $req;
	$row_Recordset1 = odbc_fetch_row($curbcf);
	if ( $row_Recordset1 != null ) 
	{
		$bcfdate =odbc_result($curbcf,4);
		$etat =odbc_result($curbcf,6);
		$srv =odbc_result($curbcf,9);
		$reqsrv="select * from SUTIL where SUTICOD=".$srv;
		$cursrv= odbc_exec($cnx,$reqsrv);
		$srvnom=trim(odbc_result($cursrv,2));
		$aa=substr($bcfdate,0,4);
		$mm=substr($bcfdate,4,2);
		$jj=substr($bcfdate,6,2);		
	}
	
	?>

<table width="100%"><tr>
  <td width="3%" rowspan="3" align="center">&nbsp;</td>
  <td width="23%" rowspan="2" align="center"><span class="noir_14"><strong>Soci&eacute;t&eacute; des Transports de Tunis S.T.T </strong></span></td>
  <td rowspan="2" align="center" width="47%"><samp class="Titre_bleu">
  Bon de consommation <br>de fourniture de bureau </samp>  </td>
  <td width="10%"><span class="noir_14"> Edit&eacute;e le : </span></td>
  <td width="17%"><span class="noir_14"><?php echo $datehh;?></span></td>
</tr>
  <tr>
    <td colspan="2"><span class="noir_14">Agent : <?php echo $_SESSION['login'];?></span></td>
  </tr>
  <tr>
    <td align="left">&nbsp;</td>
    <td align="center" width="47%"><samp class="Titre_bleu"><?php echo $code.'/'.$exebcn;?></samp></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<table align="center" width="100%">
<tr><td colspan="4"><p>&nbsp;</p>
<table align="center" width="100%" ><tr><td> </td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<!--<fieldset>
<legend></legend>-->
<table width="100%">	
  <tr>
    <td width="20%"><span class="noir_16"><strong> Num BCF: </strong></span></td>
    <td width="41%"><?php echo $code;?>	 </td>
    <td width="25%"><span class="noir_16"><strong>Exercice : </strong></span></td>
	<td width="14%"><?php echo $exebcn;?></td>
	</tr>
	
	<tr>
	<td><strong>Magasin exp&eacute;diteur </strong></td>
	<td>4671</td>
	<td><span class="noir_16"><strong>Date de cr&eacute;ation BCF:</strong></span></td>
	<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
	</tr>
	<tr>
	  <td><strong>Service  demandeur: </strong></td>
	  <td colspan="3" >&nbsp;<?php echo $srv.' : '.$srvnom;?></td>
	  </tr>
	</table>
	<!--</fieldset>-->
	</td>
	<tr><td align="center">
	
	</td></tr></table>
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
		  <td  width="8%"><span class="noir_16"><strong> Code </strong></span></td>
          <td  width="70%"><span class="noir_16"><strong> D&eacute;signation </strong></span></td>
          <td  width="4%"><span class="noir_16"><strong> U.D</strong></span></td>
          <td  width="6%"><span class="noir_16"><strong>Qt&eacute; Dem</strong></span></td>
		  <td  width="6%"><span class="noir_16"><strong>Qt&eacute; Liv</strong></span></td>
         
        </tr>
        <?php $const=array();
$req2='select * from bcfd where bcfexe = '.$exebcn.' and bcfcod='.$code.' order by BCFSEQ';
$curdet= odbc_exec($cnx,$req2);
$nb=1;
while (odbc_fetch_row($curdet))
{
	$artcod =odbc_result($curdet,3);
	$qtedem =(int)odbc_result($curdet,5);
	$artseq =odbc_result($curdet,4);
	$udart =odbc_result($curdet,7);
	$qteliv =(int)odbc_result($curdet,6);
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
		//echo $reqart;
	$row_Recordsetart = odbc_fetch_row($curart);
	$artlib = odbc_result($curart,24);
	
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	$nb=$nb+1;
	
	echo '<tr><td align="center">'.$artseq.'</td><td>'.$artcod.'</td><td>'.$artlib.'</td><td>';
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
 echo ' <input type="hidden" name="codart'.$artseq.'" value="'.$artcod.'"/>';
echo '</td><td align="right">'.$qtedem.'</td><td align="right">'.$qteliv.'</td></tr>';

}
?>
      </table>
    <!--</fieldset>--></td>
  </tr>
</table>
<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=17-$nb;
for ($compt=1; $compt < $rest; $compt++)
{
//echo '<p>&nbsp;</p>'
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>
<table width="100%">
<tr><td width="100%">
<!--<fieldset>
<legend>Signature : </legend>--><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="20%" rowspan="2"><table width="100%"><tr>
  <td><strong> Service Demandeur  </strong></td>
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
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Directeur </strong></td>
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
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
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
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Magasinier</strong></td>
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
    <td><strong>Observations</strong></td>
  </tr><tr><td>&nbsp;  </td></tr>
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
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
	//window.location='ges_dap.php';
</script>
</html>