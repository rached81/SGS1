<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$exechoix=$_SESSION['exe'];
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedp=$_GET['exedp'];
$code=$_GET['code'];

//verifier le droit de la modification du TC :
$req12="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =606013";
//echo $req2;
$cur12= odbc_exec($cnx,$req12);
$nbmaj1=odbc_result($cur12,1);


//////////////////////////////////
if(isset($_POST['generer']))
{
	$login=$_SESSION['login'];
	$cod1=$_POST['codedp'];
	$exe1=$_POST['exedp'];
	$recupbc="update bce set etatcod=1 where dpcod=".$cod1." and dpexe=".$exe1." and etatcod =2";
	$curupbc= odbc_exec($cnx,$recupbc);
	// mise à jour DP => tableau comparatif valid&eacute;
	$reqdpvalide="Update dpe set tcvalide=1 where dpcod =".$cod1." and dpexe=".$exe1;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
	<script language="javascript">
	window.location ='valide_tc.php';
	</script>
	<?php 
	}
////////////////////////////////////////////

$req="select * from dpe where dpexe = ".$exedp." and dpcod=".$code;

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
<head>
<title>Generation BC</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='valide_tc.php';
}


function JSannuler(code,exe) 
{ 
window.location='annuler_tc.php?code='+code+'&exedp='+exe;
}

</script>
</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>G&eacute;n&eacute;ration  des Bons de Commandes  (BC) </p>
  </div> <p>&nbsp;</p></td>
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
	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	<td width="26%"><select name="exedp1" disabled="disabled">
	<option value="<?php echo $exedp;?>" selected="selected"><?php echo $exedp;?></option></select>	</td>
	</tr>
</table></fieldset>
</td></tr><tr><td>
<?php // liste des  bce de la DP
$selbce="select * from bce where dpcod=".$codedp." and dpexe=".$exedp." and etatcod =2 order by bccod";
$curselbce=odbc_exec($cnx,$selbce);
//$j=1;
while (odbc_fetch_row($curselbce))
{	
	$bccod=odbc_result($curselbce,1);
	$bcexe=odbc_result($curselbce,2);
	//echo 'exe'.$bcexe;
	$etat=odbc_result($curselbce,5);
	$date=odbc_result($curselbce,6);
	$frscod=odbc_result($curselbce,9);
	$dliv=odbc_result($curselbce,11);
	$mpai=odbc_result($curselbce,12);
	$mliv=odbc_result($curselbce,10);
	$date1=substr($date,6,2).'/'.substr($date,4,2).'/'.substr($date,0,4);
	//detail fournisseur
	$frs="select frsnom , frsadr, frscpost  from  frs  where frscod=".$frscod;
	$curfs= odbc_exec($cnx,$frs);
	$frsnom=odbc_result($curfs,1);
	$frsadr=odbc_result($curfs,2);
	$frscpost=odbc_result($curfs,3);
	//mliv et mpai de l'offre
	////////
	$mpml1="select  mlivlib from modliv where mlivcod=".$mliv;
	$curmpml1= odbc_exec($cnx,$mpml1);
	$mlivlib=odbc_result($curmpml1,1);
	//
	$mpml2="select  mpailib from modpai where mpaicod=".$mpai;
	$curmpml2= odbc_exec($cnx,$mpml2);
	$mpailib=odbc_result($curmpml2,1);
	
	$page=1;
	//detail du bc
	
	?>
	<tr><td>
	<fieldset>
	<legend>Bon de commande N&deg; <?php echo $bccod;?></legend>
	<table width="100%">
	<tr><td width="14%" ><span class="Libelle"> N&deg;</span></td>
	<td width="15%"><?php echo $bccod;?></td>
	<td width="15%"><span class="Libelle">Exercice : </span></td>
	<td width="3%"><?php echo $bcexe;?></td>
	<td width="14%">&nbsp;</td>
	<td width="17%"><span class="Libelle">Fournisseur : </span></td>
	<td width="22%"><span class="Libelle"><?php echo $frsnom;?></span></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Date</span></td>
	  <td><?php echo $date1;?></td>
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
	  <td><?php echo $mpailib;?></td>
	</tr>
	</table>	
	<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr><td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
	<td width="9%" align="center"><span class="Libelle">Code</span></td>
	<td width="20%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="36%"><span class="Libelle">D&eacute;singation</span></td>
	<td width="11%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
	<td width="5%"><span class="Libelle">U.D</span></td>
	<td width="6%" align="center"><span class="Libelle">D.L</span></td>
	<td width="11%" align="center"><span class="Libelle">Prix UHT </span></td>
	<td width="5%" align="center"><span class="Libelle">T.V.A </span></td>
	<td width="6%" align="center"><span class="Libelle">Taux Remise </span></td>
	<td width="15%" align="center"><span class="Libelle">Prix tot </span></td>
	</tr>
	<?php //detail du bce
	$totht=0;
	$tottc=0;
	$reqbcd="select * from bcd where bccod=".$bccod." and bcexe=".$bcexe." order by bcseq";
	$curbcd= odbc_exec($cnx,$reqbcd);
	while (odbc_fetch_row($curbcd))
	{	
		$const=array();
		$artcod=odbc_result($curbcd,3);
		$seq=odbc_result($curbcd,4);
		$qte=odbc_result($curbcd,5);
		$puht=odbc_result($curbcd,7);
		//$marque=odbc_result($curoffd,5);
		$tva=(int)(odbc_result($curbcd,8));
		$dl=odbc_result($curbcd,9);
		$remise=odbc_result($curbcd,10);
		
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
		?>
	
	<tr><td align="center"><?php echo $seq;?></td>
	<td><?php echo $artcod;?></td>
	<td><table>
      <?php for($c=1;$c<=$nbct;$c++)
	{
	echo '<tr><td>'.$const[$c][1].' : '.$const[$c][2].'</td></tr>';
	}
	?>
    </table></td>
	<td><?php echo $artlib;?></td>
	<td align="right"><?php echo number_format($qte,0,',','.');?></td>
	<td align="center"><?php if($ud==01) echo $udlib;
								else echo $udlib.'-'.$udtail;?></td>
	<td><?php echo $dl .'Jours';?></td>
	<td align="right"><?php echo number_format($puht,3,',','.');?></td>
	<td><?php echo $tva.'%';?></td>
	<td><?php echo $remise.'%'; ?></td>
	<td align="right"><?php echo $puht*$qte ;?></td>
	</tr>
	<?php //$seq+=1;
	//$totht=$totht+($puht*$qte);
	$totht= $totht + ($puht * $qte*(1-($remise/100)));
	$tottc=$tottc+(($puht *(1+($tva/100)))*$qte);
}
?>
<tr><td colspan="3"><strong>Remise : 0%</strong></td><td width="36%"><strong>Totaux</strong></td>
	  <td colspan="4"><strong>Total hors taxes = <?php echo $totht;?></strong></td>
	  <td align="right">&nbsp;</td><td><strong>T.T.C</strong></td><td>&nbsp;</td>
	  </tr>
	</table>
	<table><tr><td>&nbsp;</td></tr></table>
	</fieldset></td></tr>
<?php }
?>
	
	<tr><td align="center"><table><tr><td width="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	 <td><input type="submit" name="generer" value="G&eacute;n&eacute;rer"/></td>
		<?php 
	if($nbmaj1==1)
	{
	?>
	<td><input type="button" name="annuler" value="Annuler T.C" onClick="Javascript:JSannuler(<?php echo $coddp;?>,<?php echo $exedp;?>);"/></td>
	<?php 
	}
	else
	{
	?>
	<td><input type="button" name="annuler" value="Annuler T.C" onClick="Javascript:JSannuler(<?php echo $coddp;?>,<?php echo $exedp;?>);" disabled="disabled"/></td>
	<?php 
	}
	?>
 	</tr>	  
	</table></td></tr>

</table>
</td></tr></table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>