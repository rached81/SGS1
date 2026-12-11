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
///g&eacute;n&eacute;ration des bc
if(isset($_POST['generer']))
{
	$login=$_SESSION['login'];
	$cod1=$_POST['codedp'];
	$exe1=$_POST['exedp'];
	$recupbc="update bcetre set etatcod=1 where dpcod=".$cod1." and dpexe=".$exe1." and etatcod =2";
	$curupbc= odbc_exec($cnx,$recupbc);
	// mise à jour DP => tableau comparatif valid&eacute;
	$reqdpvalide="Update dpetre set tcvalide=1 where dpcod =".$cod1." and dpexe=".$exe1;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
	
	<script language="javascript">
		window.location ='valide_tc.php';
	</script>
	<?php }

///////////////////////////////////////
//verif bc

$reqnbce="select count(*) from bcetre where dpcod=".$code." and dpexe = ".$exedp." and etatcod=1";
//echo'bc'.$reqnbce;
$curnbce= odbc_exec($cnx,$reqnbce);

$nbce=odbc_result($curnbce,1);
//echo 'nbce'.$nbce;
if($nbce>0)
{
?>
	<script language="javascript">
	alert('Les Bons de Commande de cette DP sont g&eacute;n&eacute;r&eacute;s !');
	window.location ='gener_bc_etr.php';
	</script>
<?php }
else
{
$reqnbce2="select count(*) from bcetre where dpcod=".$code." and dpexe = ".$exedp." and etatcod=2";
$curnbce2= odbc_exec($cnx,$reqnbce2);
//echo $reqnbce2;
$nbce2=odbc_result($curnbce2,1);
//echo 'nbce2'.$nbce2;
if($nbce2>0)
{
	?>
		<script language="javascript">
		//alert('Les Bons de Commande de cette DP sont g&eacute;n&eacute;r&eacute;s !');
		window.location ='gener2_bc_etr.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>';
		</script>
<?php }
else
{
////////////////////////////////////////////////////////

$off1=array();
$req="select * from dpetre where dpexe = ".$exedp." and dpcod=".$code;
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
//num&eacute;ro debut des bons de commandes à valider
$reqbc="select max(bccod) from bcetre where bcexe = ".$exeacc;
$curbc= odbc_exec($cnx,$reqbc);
$numbc=odbc_result($curbc,1);
// nombre des bons de commandes à valider par fournisseur!!
$reqnb='select   offetre.offcod , offetre.offexe from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetre.dpcod='.$code.' and offetre.dpexe ='.$exedp.' and offetrd.offreten=1  order by offetre.frscod';
//echo $reqnb;
$curnb= odbc_exec($cnx,$reqnb);
$i=1;
$cc=1;
while (odbc_fetch_row($curnb))
{	
	$off1[$i][1]=odbc_result($curnb,1);
	$off1[$i][2]=odbc_result($curnb,2);
	if($i==1)
	{
		$off[$cc][1]=$off1[$i][1];
		$off[$cc][2]=$off1[$i][2];
		$cc=$cc+1;
	}
	else
	{
		if($off1[$i-1][1]!=$off1[$i][1])
		{
			$off[$cc][1]=$off1[$i][1];
			$off[$cc][2]=$off1[$i][2];
			$cc+=1;
				
			//echo 'code1'.$off[$cc][1].'code2'.$off[$i-1][1].'d';
			
		}
	}
	$i= $i+1;
	
}
$nbbc=$cc-1;
//echo $nbbc;

// l'op&eacute;ration de la g&eacute;n&eacute;ration 
$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//
$reqopr="insert into operat values(".$codop.", '".$dateacc1."','bce','".$login."', 'a',".$exechoix.")";
//echo $reqopr;
$curoper= odbc_exec($cnx,$reqopr);

//////////////////////////////////////////////////////

?>
<head>
<title>Generation BC</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='valide_tc.php';
}
</script>
</head>

<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Bleu_22_b"><p>G&eacute;n&eacute;ration des Bons de Commandes  (BC)</p></div></td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DP : </legend>
<table width="100%">	
  <tr>
    <td width="22%"><span class="Libelle"> Code DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp1" value="<?php echo $codedp;?>" size="10" disabled="disabled"/>
	<input type="hidden" name="codedp" value="<?php echo $codedp;?>"/>
	<input type="hidden" name="exedp" value="<?php echo $exedp;?>"/>
	</td>
	<td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	<td width="26%"><select name="exedp" disabled="disabled">
	<option value="<?php echo $exedp;?>" selected="selected"><?php echo $exedp;?></option></select>	</td>
	</tr>
	</table></fieldset>
	</td></tr>
<?php // cr&eacute;ation des bons de commandes correspondants!
//echo $nbbc;
for($j=1; $j<=$nbbc; $j++)
{
	$frs='select offetre.frscod , frs.frsnom , frs.frsadr, frs.frscpost , modpai.mpailib , modliv.mlivlib , modliv.mlivcod , offetre.MPAICOD from offetre , frs , modliv , modpai where offetre.mlivcod = modliv.mlivcod and offetre.mpaicod=modpai.mpaicod and offetre.frscod=frs.frscod and offcod='.$off[$j][1].' and offexe='.$off[$j][2];
	$curfs= odbc_exec($cnx,$frs);
	$frscod=odbc_result($curfs,1);
	$frsnom=odbc_result($curfs,2);
	$frsadr=odbc_result($curfs,3);
	$frscpost=odbc_result($curfs,4);
	$mpai=odbc_result($curfs,5);
	$mliv=odbc_result($curfs,6);
	$mlivcod=odbc_result($curfs,7);
	$mpaicod=odbc_result($curfs,8);
	//detail de l'offre 
	$seq=1;
	$page=1;
	$codbc=$numbc+$j;
	//DL 
	$reqdl='select min(offetrd.artdl) from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.offreten=1 and offetre.frscod='.$frscod.' and offetre.offcod='.$off[$j][1].' and offetre.offexe='.$off[$j][2];
	$curdl= odbc_exec($cnx,$reqdl);
	$dliv=odbc_result($curdl,1);

//--------------- a amemiorer plus tard--------
$reqoffd0='select offetrd.artcod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl, offetrd.offtva , offetrd.offrem , OFFETRD.OFFPAYS , OFFETRE.DEVCOD from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.offreten=1 and  offetre.frscod='.$frscod.' and offetre.offcod='.$off[$j][1].' and offetre.offexe='.$off[$j][2].' order by offetrd.offseq';
	$curoffd0= odbc_exec($cnx,$reqoffd0);

		$devcod=odbc_result($curoffd0,10);
//--------------- *********************--------
	
	//cr&eacute;ation de l'entete du BC
	$bce="insert into bcetre values (".$codbc." , ".$exeacc." , ".$codedp." , ".$exedp." , 2 , ".$dateacc1." , ".$codop." , ".$exechoix." , ".$frscod." , ".$mlivcod." , ".$dliv." , ".$mpaicod.", ".$devcod.")";
	//echo $bce;
//**vvv
	$curbce= odbc_exec($cnx,$bce);
	
	?>
	<tr><td>
	<fieldset>
	<legend>Bon de commande N&deg; <?php echo $numbc+$j;?></legend>
	<table width="100%">
	<tr><td width="14%" ><span class="Libelle"> N&deg;</span></td>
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
	<tr><td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
	<td width="9%" align="center"><span class="Libelle">Code</span></td>
	<td width="20%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="40%"><span class="Libelle">D&eacute;singation</span></td>
	<td width="12%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
	<td width="3%"><span class="Libelle">U.D</span></td>
	<td width="6%" align="center"><span class="Libelle">D.L</span></td>
	<td width="11%" align="center"><span class="Libelle">Prix UHT </span></td>
	<td width="5%" align="center"><span class="Libelle">T.V.A </span></td>
	<td width="6%" align="center"><span class="Libelle">Taux Remise </span></td>
	<td width="10%" align="center"><span class="Libelle">Prix tot </span></td>
	</tr>
	<?php $reqoffd='select offetrd.artcod , offetre.offdvalid , offetrd.offqte , offetrd.offpuht , offetrd.artmarq , offetrd.artdl, offetrd.offtva , offetrd.offrem , OFFETRD.OFFPAYS , OFFETRE.DEVCOD from offetre , offetrd where offetre.offexe = offetrd.offexe and offetre.offcod = offetrd.offcod and offetrd.offreten=1 and  offetre.frscod='.$frscod.' and offetre.offcod='.$off[$j][1].' and offetre.offexe='.$off[$j][2].' order by offetrd.offseq';
	//echo $reqoffd;
	$curoffd= odbc_exec($cnx,$reqoffd);
	$totht=0;
	while (odbc_fetch_row($curoffd))
	{	
		$const=array();
		$artcod=odbc_result($curoffd,1);
		//echo $artcod;
		$dvalid=odbc_result($curoffd,2);
		$qte=odbc_result($curoffd,3);
		$puht=odbc_result($curoffd,4);
		$marque=odbc_result($curoffd,5);
		$dl=odbc_result($curoffd,6);
		$tva=odbc_result($curoffd,7);

		$pays=odbc_result($curoffd,9);
		$devcod=odbc_result($curoffd,10);
		
		//$reqlibtva="select * from TYPTVA  where artcod =".$artcod;
		//$curlib= odbc_exec($cnx,$reqlib );
		
		$remise=odbc_result($curoffd,8);
		$reqlib="select * from art where artcod =".$artcod;
		$curlib= odbc_exec($cnx,$reqlib );
		$row_Recordsetlib = odbc_fetch_row($curlib);
		if ( $row_Recordsetlib != null ) 
		{
			$artlib = odbc_result($curlib,24);
			$ud = odbc_result($curlib,6);
		}
		$requd="select * from udist where udcod =".$ud;
		$curud= odbc_exec($cnx,$requd );
		$row_Recordsetud = odbc_fetch_row($curud);
		if ( $row_Recordsetud != null ) 
		{
			$udlib = odbc_result($curud,2);
			$udtail = odbc_result($curud,4);
		}
		// constructeur  /  fabriquant
		//Constructeur
		$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
		
		$curconst= odbc_exec($cnx,$reqconst );
		$row_Recordsetconst = odbc_fetch_row($curconst);
		$ct=0;
		if ( $row_Recordsetconst != null ) 
		{
			$const[1][1] = odbc_result($curconst,2);
			$const[1][2] = odbc_result($curconst,3);
			$ct=1;
		}
		if($ct==0) $ct=1;
		else $ct=2;
		
		//Fabriquant
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
		//
		$curconst1= odbc_exec($cnx,$reqconst1);
		while(odbc_fetch_row($curconst1))     
		{
			$const[$ct][1] =odbc_result($curconst1,2);
			$const[$ct][2] =odbc_result($curconst1,3);
			$ct++;
			//echo $const[$ct][1];
		}
		$nbct=$ct-1;
	//echo 'cc'.$nbct;
		// la cr&eacute;ation du detail du BC
		$bcd="insert into bcetrd values (".$codbc." , ".$exeacc." , ".$artcod." , ".$seq." , ".$qte.", ".$ud." , ".$puht." , ".$tva." , ".$dl." , ".$remise." , 01 , '".$pays."' , ".$devcod." )";
		//echo $bcd;
//**vvv
	$curbcd= odbc_exec($cnx,$bcd);
		
	
?>
	
	<tr><td align="center"><?php echo $seq;?></td>
	<td><?php echo $artcod;?></td>
	<td><table>
      <?php for($c=1;$c<=$nbct;$c++)
	{
	echo '<tr><td>'.$const[$c][1].' : '.$const[$c][2].'</td></tr>';
	}
	?>
    </table>	</td>
	<td><?php echo $artlib;?></td>
	<td align="right"><?php echo $qte;?></td>
	<td align="center"><?php if ($ud==01) echo $udlib;
							else echo $udlib.'-'.$udtail;?></td>
	<td><?php echo $dl .'Jours';?></td>
	<td align="right"><?php echo $puht;?></td>
	<td><?php echo $tva.'%';?></td>
	<td><?php echo $remise.'%';?></td>
	<td align="right"><?php echo $puht*$qte ;?></td>
	</tr>
	<?php $seq+=1;
	$totht=$totht+($puht*$qte);
}
?>
<tr><td colspan="3"><strong>Remise : 0%</strong></td><td width="10%"><strong>Totaux</strong></td>
	  <td width="11%">&nbsp;</td>
	  <td align="right">&nbsp;</td><td><strong>H.T</strong></td>
	  <td><strong><?php echo $totht;?></strong></td>
	  <td align="right">&nbsp;</td><td><strong>T.T.C</strong></td><td>&nbsp;</td>
	  </tr>
	</table>
	<table><tr><td>&nbsp;</td></tr></table>
	</fieldset></td></tr>
<?php } ?>
	
	<tr><td align="center"><table><tr><td width="6"><input type="submit" name="generer" value="G&eacute;n&eacute;rer"/></td><td width="54"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td></tr>
	</table></td></tr>

</table>
</td></tr></table>

</form>
<table align="center">
<tr>
	<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table>
</body>
<?php }
}
?>