<?php //@session_start();
require("../verif1.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$code=$_GET['code'];
$exedp=$_GET['exedp'];
?>
<head>
<title>Edition DP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
 <p>
   <?php $req="select * from dpdame where dpexe = ".$exedp." and dpcod=".$code;
$curdp= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdp);
if ( $row_Recordset1 != null ) 
{
	$codedp =odbc_result($curdp,1);
	$exedp =odbc_result($curdp,2);
	$dpdate =odbc_result($curdp,3);
	$drep =odbc_result($curdp,12);
	$a=substr($dpdate,0,4);
	$m=substr($dpdate,4,2);
	$j=substr($dpdate,6,2);
	$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
}
?>

 <table width="90%">
   <tr>
     <td align="left" class="noir_14_b_1"><u>Soci&eacute;t&eacute; des Transports de Tunis (STT)</u></td>
   </tr>
   <tr>
     <td align="left" width="39%"><span class="noir_14_b_1"><u>D&eacute;partement des Approvisionnements</u></span></td>
   </tr>
   <tr>
     <td align="left" class="noir_14_b_1"><u>Direction des Achats et March&eacute;s</u></td>
   </tr>
   <tr>
     <td align="left" class="noir_14_b_1"><u>TEL :</u> 71 809 379 /  71 789 486 </td>
   </tr>
   <!--<tr>
     <td align="left" class="noir_14_b_1"><u>FAX :</u> 71 773 916</td>
   </tr>-->
 </table>
 
 <table align="center" width="100%">
	<tr>
	  <td align="center">&nbsp;<samp class="Bleu_22_b">Tableau comparatif des prix (T.C) Local pour DAM N&deg; <?php echo $code;?> / <?php echo $exedp;?></samp></td>
	</tr>
</table>
<!--fin ent&ecirc;te-->

<br>

<?php 
//-------  liste des fournisseurs ------
	$reqlstoff="select offdame.frscod , FRS.FRSNOM, offdame.OFFDREC from offdame , frs where offdame.frscod=FRS.FRSCOD and dpcod =".$codedp." and dpexe=".$exedp;
	$reslstoff= odbc_exec($cnx,$reqlstoff);
?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
	<tr><td>&nbsp;</td>
<td>
<!--debut liste fournisseur-->
<table width="70%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td colspan="3" class="TC_10"> &nbsp;Date limite : <?php echo $dlimit;?></td>
	</tr>
	<tr>
	  <td colspan="3" class="TC_10">&nbsp;Fournisseurs consultes</td>
	  </tr>
	<tr>
		<td width="20%" class="TC_10">&nbsp;Code</td>
		<td width="60%" class="TC_10">&nbsp;Nom</td>
	    <td width="20%" class="TC_10" align="center">&nbsp;Date de reception </td>
	</tr>
    <?php
	while ( odbc_fetch_row($reslstoff))
	{
?>
	<tr>
		<td width="110" class="TC_10">&nbsp;<?php echo odbc_result($reslstoff,1);?></td>
		<td class="TC_10">&nbsp;<?php echo odbc_result($reslstoff,2);?></td>
	    <td class="TC_10"><?php echo substr(odbc_result($reslstoff,3),6,2).'/'.substr(odbc_result($reslstoff,3),4,2).'/'.substr(odbc_result($reslstoff,3),0,4);?></td>
	</tr>
<?php } ?>	
</table>
<table width="100%" align="center">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
<td width="9%" align="center"><span class="Libelle">Code</span></td>
<td width="20%"><span class="Libelle">D&eacute;singation</span></td>
<td width="3%"><span class="Libelle">Q.C</span></td>
<td width="65%" align="center"><span class="Libelle">Prix fournisseur </span></td>
</tr>

<?php //nombre des offres  r&eacute;&ccedil;u pour cette DP
$reqof="select count(*) from offdame where dpcod =".$codedp." and dpexe=".$exedp;
$curof= odbc_exec($cnx,$reqof);
$nbof= odbc_result($curof,1);
///
$offdetail=array();
$reqart='select * from dpdamd where dpexe = '.$exedp.' and dpcod='.$codedp.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$artlib=odbc_result($curart,5);
	$artref=odbc_result($curart,9);
	$seqart=odbc_result($curart,7);
	$qteart=(int) (odbc_result($curart,8));
	$nart=$nart+1; 
	
	?>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $artref;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php // selection du minimum des prix
	$min=0;
	$reqmin="select offdamd.offpuht from offdame, offdamd where offdame.dpcod=".$code." and offdame.dpexe=".$exedp." and offdamd.artlib like '".$artlib."' and offdame.offcod=offdamd.offcod and offdame.offexe=offdamd.offexe and offdamd.offpuht >0 order by offdamd.offpuht";
	//echo $reqmin;
	$curmin= odbc_exec($cnx,$reqmin );
	$min=odbc_result($curmin,1);
	echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
	$reqoffd="select offdame. offexe , offdame. offcod , offdame. frscod , offdame. offdvalid , offdamd.offqte , offdamd.offpuht , offdamd.artmarq , offdamd.artdl , offdamd.offrem , offdamd.fodec from offe , offdamd where offdame. offexe = offdamd.offexe and offdame. offcod = offdamd.offcod and offdamd.artlib like '".$artlib."'  and offdame. dpcod=".$code." and offdame. dpexe = ".$exedp." order by offdame. frscod";
	
	//$reqoffd="select offdame.offexe , offdame.offcod , offdame.frscod , offdame.offdvalid , offdamd.offqte , offdamd.offpuht , offdamd.artmarq , offdamd.artdl , offdamd.offreten ,offdamd.fodec , offdamd.offrem   from offdame , offdamd where offdame.offexe = offdamd.offexe and offdame.offcod = offdamd.offcod and offdamd.artlib like '".$artlib."' and offdame.dpcod=".$codedp." and offdame.dpexe = ".$exedp." order by offdame.frscod";
	//echo $reqoffd.'req';
	//echo $reqoffd;
	$curoffd= odbc_exec($cnx,$reqoffd);
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][1]=odbc_result($curoffd,1);
		$offdetail[$i][2]=odbc_result($curoffd,2);
		$offdetail[$i][3]=odbc_result($curoffd,3);
		$offdetail[$i][4]=odbc_result($curoffd,4);
		$offdetail[$i][5]=(int) (odbc_result($curoffd,5));
		$offdetail[$i][6]=odbc_result($curoffd,6);
		$offdetail[$i][7]=odbc_result($curoffd,7);
		$offdetail[$i][8]=odbc_result($curoffd,8);
		$offdetail[$i][10]=odbc_result($curoffd,9);
		$offdetail[$i][11]=odbc_result($curoffd,10);
		//echo $offdetail[$i][6].'///'.$min;
		if($min==$offdetail[$i][6]) $offdetail[$i][9]=1;
		else $offdetail[$i][9]=0;

		if($min==NULL)
		$offdetail[$i][9]=0;
		//echo '---------'.$offdetail[$i][9];
		$i +=1;
	}
	// la ligne code fournisseur
	echo '<tr><td width="100" colspan="2"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="16%">'.$offdetail[$ff][3].'</td><td width="3%">';
		if($offdetail[$ff][9]==1)
		{
		echo '*<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" id="checkbox'.$nart.'-'.$ff.'" checked="checked" disabled="disabled"></td>';
		}
		else
		echo '<input type=checkbox name="checkbox'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][3].'" disabled="disabled" id="checkbox'.$nart.'-'.$ff.'"> </td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">P.U</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][6].'</td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">Fodec</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][11].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Marq</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][7].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Disp</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][5].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">D.L</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][8].'</td>';
	}
	echo'</tr>';
	
	echo '</table>';
?>	</td>
	</tr>
<?php }
?>
</table>
<table width="100%">
<tr><td>&nbsp;</td></tr>
<tr><td width="100%">
<fieldset>
<legend>Signature : </legend><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="20%"><table width="100%">
  <tr>
    <td><strong>Responsable habilit&eacute; </strong></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  
  
</table></td>
  <td width="20%"><table width="100%">
    <tr>
      <td><strong>Responsable habilit&eacute; </strong></td>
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