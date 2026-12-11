<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
/////////////////////////////
$exedp=$_GET['exedp'];
$code=$_GET['code'];
////////////////////////////////
$exeacc=date("Y");
$exechoix=$_SESSION['exe'];
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

///génération des bc
if(isset($_POST['generer']))
{
	$login=$_SESSION['login'];
	$cod1=$_POST['codedp'];
	$exe1=$_POST['exedp'];
	$recupbc="update bcdamETRe set etatcod=1 where dpcod=".$cod1." and dpexe=".$exe1." and etatcod =2";
	$curupbc= odbc_exec($cnx,$recupbc);
	// mise à  jour DP => tableau comparatif validé
	$reqdpvalide="Update dpdame set tcvalide=1 where dpcod =".$cod1." and dpexe=".$exe1;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
	<script language="javascript">
		window.location ='valide_tcdam_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>';
	</script>
	<?php 
}
///////////////////////////////////////
//verif bc
$reqnbce="select count(*) from bcdamETRe where dpcod=".$code." and dpexe = ".$exedp." and etatcod=1";
$curnbce= odbc_exec($cnx,$reqnbce);
$nbce=odbc_result($curnbce,1);
//echo 'nbce'.$nbce;
if($nbce>0)
{
?>
	<script language="javascript">
		alert('Les Bons de Commande de cette DP sont générés !');
		window.location ='gener_bcdam_etr.php';
	</script>
<?php
}
else
{
$reqnbce2="select count(*) from bcdamETRe where dpcod=".$code." and dpexe = ".$exedp." and etatcod=2";
$curnbce2= odbc_exec($cnx,$reqnbce2);
//echo $reqnbce2;
$nbce2=odbc_result($curnbce2,1);
//echo 'nbce2'.$nbce2;
if($nbce2>0)
{
?>
	<script language="javascript">
		//alert('Les Bons de Commande de cette DP sont générés !');
		window.location ='gener2_bcdam_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>';
	</script>
<?php 
}
else
{
////////////////////////////////////////////////////////
$off1=array();
$off=array();
$req="select * from dpdame where dpexe = ".$exedp." and dpcod=".$code;
$curdp= odbc_exec($cnx,$req);
//echo $req;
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
//numéro debut des bons de commandes à  valider
$reqbc="select max(bccod) from bcdamETRe where bcexe = ".$exeacc;
$curbc= odbc_exec($cnx,$reqbc);
$numbc=odbc_result($curbc,1);
//echo $numbc+1;

// nombre des bons de commandes à  valider par fournisseur!!
$reqnb='select distinct(offdamETRe.offcod) as cod , offdamETRe.offexe from offdamETRe , offdamETRd where offdamETRe.offexe = offdamETRd.offexe and offdamETRe.offcod = offdamETRd.offcod and offdamETRe.dpcod='.$code.' and offdamETRe.dpexe ='.$exedp.' and offdamETRd.offreten=1 and offdamETRd.OFFNUM > 0 order by cod ';
//echo 'req_nb:  '.$reqnb;
$curnb= odbc_exec($cnx,$reqnb);
$i=1;
$cc=1;
while (odbc_fetch_row($curnb))
{	
	$off[$cc][1]=odbc_result($curnb,1);
	$off[$cc][2]=odbc_result($curnb,2);
	$cc= $cc+1;
}
$nbbc=$cc-1;
//echo $nbbc;
// l'opération de la génération 
$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//
$reqopr="insert into operat values(".$codop.", '".$dateacc1."','bce','".$login."', 'a',".$exechoix.")";
//echo $reqopr;
//$curoper= odbc_exec($cnx,$reqopr);
//////////////////////////////////////////////////////
?>
<head>
<title>Generation BC DAM ETR</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='valide_tcdam_etr.php';
}
</script>
</head>

<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">G&eacute;n&eacute;ration des Bons de Commandes pour DAM ETR(BC)</div></td></tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset><legend>DP : </legend>
<table width="100%">	
  <tr>
  	<td width="20%"></td>
    <td width="20%"><span class="Libelle"> Code DP: <?php echo $codedp;?>/<?php echo $exedp;?> </span></td>
    <td width="20%">
	<input type="hidden" name="codedp" value="<?php echo $codedp;?>"/>
	<input type="hidden" name="exedp" value="<?php echo $exedp;?>"/>
	</td>
	<td width="20%"></td>
	<td width="20%"></td>
	</tr>
	</table></fieldset>
	</td></tr>
<?php
// création des bons de commandes correspondants!
//echo $nbbc;
for($j=1; $j<=$nbbc; $j++)
{
	$frs='select offdamETRe.frscod , frs.frsnom , frs.frsadr, frs.frscpost , modpai.mpailib , modliv.mlivlib , modliv.mlivcod , offdamETRe.MPAICOD , offdamETRe.DEVCOD from offdamETRe , frs , modliv , modpai where offdamETRe.mlivcod = modliv.mlivcod and offdamETRe.mpaicod=modpai.mpaicod and offdamETRe.frscod=frs.frscod and offcod='.$off[$j][1].' and offexe='.$off[$j][2];
	$curfs= odbc_exec($cnx,$frs);
	$frscod=odbc_result($curfs,1);
	$frsnom=odbc_result($curfs,2);
	$frsadr=odbc_result($curfs,3);
	$frscpost=odbc_result($curfs,4);
	$mpai=odbc_result($curfs,5);
	$mliv=odbc_result($curfs,6);
	$mlivcod=odbc_result($curfs,7);
	$mpaicod=odbc_result($curfs,8);
	$mdevcod=odbc_result($curfs,9);
	//detail de l'offre 
	$seq=1;
	$page=1;
	$codbc=$numbc+$j;
	//DL 
	$reqdl='select min(offdamETRd.artdl) from offdamETRe , offdamETRd where offdamETRe.offexe = offdamETRd.offexe and offdamETRe.offcod = offdamETRd.offcod and offdamETRd.offreten=1 and offdamETRe.frscod='.$frscod.' and offdamETRe.offcod='.$off[$j][1].' and offdamETRe.offexe='.$off[$j][2];
	$curdl= odbc_exec($cnx,$reqdl);
	$dliv=odbc_result($curdl,1);
	
	//création de l'entete du BC
	$bce="insert into bcdamETRe values (".$codbc." , ".$exeacc." , ".$codedp." , ".$exedp." , 2 , ".$dateacc1." , ".$codop." , ".$exechoix." , ".$frscod." , ".$mlivcod." , ".$dliv." , ".$mpaicod." , ".$mdevcod.")";
//	echo "<br>";
//	echo $bce;
	$curbce= odbc_exec($cnx,$bce);
	
//++++++++++++++++++++++++++++++++++++++++++++++++++++
//$reqoffd='select offdamETRd.artlib , offdamETRe.offdvalid , offdamETRd.offqte , offdamETRd.offpuht , offdamETRd.artmarq , offdamETRd.artdl, typtva.ttvataux , offdamETRd.offrem , offdamETRd.fodec from offdamETRe , offdamETRd, typtva where offdamETRe.offexe = offdamETRd.offexe and offdamETRe.offcod = offdamETRd.offcod and offdamETRd.offreten=1 and typtva.ttvacod=offdamETRd.offtva and offdamETRe.frscod='.$frscod.' and offdamETRe.offcod='.$off[$j][1].' and offdamETRe.offexe='.$off[$j][2].' order by offdamETRd.offseq';
$reqoffd='select offdamETRd.artlib , offdamETRe.offdvalid , offdamETRd.offqte , offdamETRd.offpuht , offdamETRd.artmarq , offdamETRd.artdl , offdamETRd.offrem , offdamETRd.fodec , offdamETRe.devcod from offdamETRe , offdamETRd 
where offdamETRe.offexe = offdamETRd.offexe 
and offdamETRe.offcod = offdamETRd.offcod 
and offdamETRd.offreten= 1 
and offdamETRe.frscod='.$frscod.' 
and offdamETRe.offcod='.$off[$j][1].' 
and offdamETRe.offexe='.$off[$j][2].' order by offdamETRd.offseq';
echo $reqoffd;
	$curoffd= odbc_exec($cnx,$reqoffd);
//echo odbc_num_rows($curoffd);
	while (odbc_fetch_row($curoffd))
	{	
		$const=array();
		$artlib=odbc_result($curoffd,1);
		$dvalid=odbc_result($curoffd,2);
		$qte=odbc_result($curoffd,3);
		$puht1=odbc_result($curoffd,4);
		$marque=odbc_result($curoffd,5);
		$dl=odbc_result($curoffd,6);
		$tva=odbc_result($curoffd,7);
		$remise=odbc_result($curoffd,8);
		$fodec=odbc_result($curoffd,9);
		$devcod=odbc_result($curoffd,9);
		echo "<br>----".$devcod."----";
		//echo '<br>qte'.$qte;
		
		$puht=$puht1+(($puht1/100)*$fodec);
		$tht=($puht*$qte)-(($puht*$qte*$remise)/100);
		$ttva=($tht*$tva)/100;
		// le calcul du reste des quantité
		$reqqte="select sum(bcdamETRd.BCQTE) from bcdamETRd, bcdamETRe where bcdamETRe.BCCOD=bcdamETRd.BCCOD and bcdamETRe.BCexe=bcdamETRd.bcexe and bcdamETRe.DPCOD=".$codedp." and bcdamETRe.DPEXE=".$exedp." and artlib like '".$artlib."' and bcdamETRe.ETATCOD < 3";
		//echo $reqqte;
		$curqte= odbc_exec($cnx,$reqqte );
		$sumqte = odbc_result($curqte,1);
		
		$reqqte1="select * from dpdamd where dpcod=".$codedp." and dpexe=".$exedp." and artlib like '".$artlib."'";
		$curqte1= odbc_exec($cnx,$reqqte1);
		$qte1 = odbc_result($curqte1,8);
		$ud=odbc_result($curqte1,6);
		$nouvqte=$qte;
//+++++++
//$ud	=1;	
echo "<br>".$ud;
//++++
$nouvqte=5;
//++++
		if ($nouvqte > 0)
		{
//			$bcd="insert into bcdamETRd values (".$codbc." , ".$exeacc." , '".$artlib."' , ".$seq." , ".$nouvqte.", ".$ud." , ".$puht1." , ".$tva." , ".$dl." , ".$remise." , 01 , ".$fodec." , ".$exeacc." , ".$exeacc.")";
//			$bcd="insert into bcdamETRd values (".$codbc." , ".$exeacc." , '".$artlib."' , ".$seq." , ".$nouvqte.", ".$ud." , ".$puht1." , ".$tva." , ".$dl." , ".$remise." , 01 , 0 , ".$exeacc." , ".$exeacc.")";
			$bcd="insert into bcdamETRd values (".$codbc." , ".$exeacc." , '".$artlib."' , ".$seq." , ".$nouvqte.", ".$ud." , ".$puht1." , ".$tva." , ".$dl." , ".$remise." , 01 , 0 , ' ' , ".$devcod.")";
		echo "<br>";
		echo $bcd;
			$curbcd= odbc_exec($cnx,$bcd);
		}
		$seq+=1;
	}
//++++++++++++++++++++++++++++++++++++++++++++++++++++
		$reqverif="select count(*) from bcdamETRd where bccod=".$codbc." and bcexe=".$exeacc;
		$curverif= odbc_exec($cnx,$reqverif);
		$nbdet=odbc_result($curverif,1);
		//echo 'nbbb'.$nbdet;
		if ($nbdet==0)
		{
			$requp="delete from bcdamETRe where bccod=".$codbc." and bcexe=".$exeacc;
			$curup=odbc_exec($cnx,$requp);
		}
//	echo 'nbbb'.$nbdet;
//+++++
$nbdet=2;
//+++++				
	if($nbdet > 0)	
	{
//-----affichage du BC DAM
	?>
	<tr><td>
	<fieldset><legend>Bon de commande N&deg; <?php echo $numbc+$j;?></legend>
	<table width="100%">
	<tr>
		<td width="14%" ><span class="Libelle"> N&deg;</span></td>
		<td width="15%"><?php echo $numbc+$j;?></td>
		<td width="15%"><span class="Libelle">Exercice</span></td>
		<td width="4%"><?php echo $exeacc;?></td>
		<td width="12%">&nbsp;</td>
		<td width="15%"><span class="Libelle">Fournisseur : </span></td>
		<td width="25%"><span class="Libelle"><?php echo $frsnom;?></span></td>
	</tr>
	<tr>
		<td><span class="Libelle">Date</span></td>
		<td><?php echo $dateacc;?></td>
		<td><span class="Libelle">Page : </span></td>
		<td><?php echo $page;?></td>
		<td></td>
		<td><span class="Libelle">Adresse : </span></td>
		<td><?php echo $frsadr;?></td>
	</tr>
	<tr>
		<td><span class="Libelle">Mode de livraison </span></td>
		<td><?php echo $mliv;?></td>
		<td><span class="Libelle">Delais de Livraison  : </span></td>
		<td><?php echo $dliv;?></td>
		<td>Jours</td>
		<td><span class="Libelle">Mode de paiement   : </span></td>
		<td><?php echo $mpai;?></td>
	</tr>
	</table>	

	<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="3%"><span class="Libelle"> N&deg;</span></td>
		<td width="40%"><span class="Libelle">D&eacute;singation</span></td>
		<td width="20%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="12%"><span class="Libelle">Quantit&eacute;</span></td>
		<td width="3%"><span class="Libelle">U.D</span></td>
		<td width="6%"><span class="Libelle">D.L</span></td>
		<td width="11%"><span class="Libelle">Prix UHT </span></td>
		<td width="15%"><span class="Libelle">Prix tot </span></td>
	</tr>
	<?php 
$reqoffd="select * from bcdamETRd where bccod=".$codbc." and bcexe=".$exeacc." order by BCSEQ";
//echo $reqoffd;
$curoffd= odbc_exec($cnx,$reqoffd);
$totht=0;
$tottc=0;
while (odbc_fetch_row($curoffd))
{	
	$const=array();
	$artlib=odbc_result($curoffd,3);
	$artseq=odbc_result($curoffd,4);
	
	$ud=odbc_result($curoffd,6);
	$qte=odbc_result($curoffd,5);
	$puht1=odbc_result($curoffd,7);
	$marque=odbc_result($curoffd,5);
	$dl=odbc_result($curoffd,9);

	$tva=odbc_result($curoffd,8);
	$remise=odbc_result($curoffd,10);
	$fodec=odbc_result($curoffd,12);
	
	$puht=$puht1+(($puht1/100)*$fodec);
	$tht=($puht*$qte)-(($puht*$qte*$remise)/100);
	$ttva=($tht*$tva)/100;

	$tht=($puht*$qte);
	$tottc=$tottc+$tht;
	
	$reqqte1="select * from dpdamd where dpcod=".$codedp." and dpexe=".$exedp." and artlib like '".$artlib."'";
	$curqte1= odbc_exec($cnx,$reqqte1);
	$refart = odbc_result($curqte1,9);
	$ud = odbc_result($curqte1,6);

	?>
	<tr><td align="center"><?php echo $artseq;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $refart;?></td>
	<td align="right"><?php echo number_format($qte,0,'',',');?></td>
	<td align="center"><?php  echo $ud;?></td>
	<td><?php echo $dl .' Jours';?></td>
	<td align="right"><?php echo number_format($puht1,2,',','.');?></td>
	<td align="right"><?php echo number_format($tottc,2,',','.');?></td>
	</tr>
	<?php //$seq+=1;
}
?>
<tr><td colspan="4">&nbsp;</td>
<td colspan="3" align="right"><strong>Total hors taxes</strong></td><td align="right"><strong><?php echo number_format($tottc,2,',','.');?></strong> </td>
	  </tr>
	</table>
	<table><tr><td>&nbsp;</td></tr></table>
	</fieldset></td></tr>
<?php }
}
?>
	<tr><td align="center"><table>
		<tr>
			<td width="6"><input type="submit" name="generer" value="G&eacute;n&eacute;rer"/></td>
			<td width="54"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
	</table></td></tr>

</table>
</td></tr></table>

</form>
	<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
<?php }
}
?>