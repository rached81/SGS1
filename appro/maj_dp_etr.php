<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
//$exedp= $_SESSION['exe'];
$exedp=$_REQUEST['exedp'];
$code=$_REQUEST['code'];
$reqdp="select * from dpetre where dpexe = ".$exedp." and dpcod=".$code;
$curdp= odbc_exec($cnx,$reqdp);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdp);
if ( $row_Recordset1 != null ) 
{
	
$coddp =odbc_result($curdp,1);
$exedp =odbc_result($curdp,2);
$tachcod =odbc_result($curdp,9);
$etbcod =odbc_result($curdp,4);
$joucod =odbc_result($curdp,5);
$jouexe =odbc_result($curdp,6);
$dpdate =odbc_result($curdp,3);
$drep =odbc_result($curdp,12);
$datelim =odbc_result($curdp,14);
$mliv =odbc_result($curdp,11);
$mpai =odbc_result($curdp,10);
$codoper =odbc_result($curdp,7);
$exeoper =odbc_result($curdp,8);
$aa=substr($dpdate,0,4);
$mm=substr($dpdate,4,2);
$jj=substr($dpdate,6,2);
//$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
$dlimit=substr($datelim,6,2).'/'.substr($datelim,4,2).'/'.substr($datelim,0,4);

//$listedapp =odbc_result($curdp,13);
//recherche des DAPP jointes
//$tabdapp=split(';',$listedapp);
$tabdapp=array();
$nbdapp=0;
$selectdapp="select * from dpdappetr where dpexe = ".$exedp." and dpcod=".$code." order by dapnum";
//echo $reqopr;
$curdapp= odbc_exec($cnx,$selectdapp);
$k=0;
while (odbc_fetch_row($curdapp))
{
$tabdapp[$k][1] = odbc_result($curdapp,3);
$tabdapp[$k][2] = odbc_result($curdapp,4);
$k =$k+1;
}
$nbdapp=$k;
//echo $k;
$tabdap1=array();
$tabart=array();
//echo $listedapp;
$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $reqopr;
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
}
?>
<head>
<title>M.A.J DP ETR</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(cod,exe) { 
//window.location = 'nouv_dp.php';
window.location ='maj_dp_etr.php?code='+cod+'&exedp='+exe;
//window.location ='maj_dp.php?coddp='+cod+'&exedp='+exe;
}

function JSActualiser(cod,exe) { 
window.location ='maj_dp_etr.php?code='+cod+'&exedp='+exe;
}

function JSRetour() { 
window.location='ges_dp.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_etr.php?code='+code+'&exedp='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function Supprimerfrs(code,exe,frs)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce fournisseur de la DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_frs_etr1.php?code='+code+'&exedp='+exe+'&frs='+frs;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_art_etr.php?code='+code+'&exedp='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function Cocher(nbr,bol)
{			
	for(i=1;i<=nbr;i++)
	{	
	ch = 'checkbox' + i;
	document.getElementById(ch).checked=bol;		
	}
}
</script>
</head>

<?php if(isset($_POST['ajoutart']))
{
//$listdap='';
$nb1=$_POST['nbajout'];
//echo $nb1;
$ajou=0;	//variable pour tester si on a modifier la DP ou non
	for ($k=1; $k<=$nb1; $k++)
	{
	$chekart="checkbox".$k;
	isset($_POST[$chekart]) ? $artajou = $_POST[$chekart] : $artajou = '0';
	if($artajou != '0')
	{
		$ajou=1;
		$artchoix=split('-',$artajou);
		$artsel="select count(*) from dpetrd where dpexe = ".$exedp." and artcod =".$artchoix[0]." and dpcod=".$code;
		$curartsel= odbc_exec($cnx,$artsel);
		$nbsel =odbc_result($curartsel,1);
		if ($nbsel==0)
		{
			//echo '1111';
			// insertion de larticle dans le detail de la DP
			$ajoutart="select * from dapd where dapexe = ".$artchoix[2]." and artcod =".$artchoix[0]." and dapcod=".$artchoix[1];
			$curajoutart= odbc_exec($cnx,$ajoutart);
			$row_Recordajoutart = odbc_fetch_row($curajoutart);
			if ( $row_Recordajoutart != null ) 
			{
				$qteart =odbc_result($curajoutart,5);
				$udart =odbc_result($curajoutart,7);
				$refart1 =odbc_result($curajoutart,8);
				//echo $qteart.'-'.$udart.'-'.$refart1;
				$insertart="insert into dpetrd values (".$code." , ".$exedp." , ".$artchoix[1]." , ".$artchoix[2]." , ".$artchoix[0]." , ".$udart." , 0 , ".$qteart." , '".$refart1."')";
				//echo $insertart;
				$curinsertart= odbc_exec($cnx,$insertart);
				$reqmajdappd="update dapd set etboncod= 7 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2]." and artcod =".$artchoix[0];
					$curmajdappd= odbc_exec($cnx,$reqmajdappd);
			}
		}
		else
		{
		// article existe d&eacute;jas  dans le detail de la DP
		?>
			<script language="javascript">
			alert ('Article d&eacute;jà choisi');
			</script>
		<?php }
		// modification de l'&eacute;tat de la DAPP:
		$artnbdp="select count(*) from dapd where dapexe = ".$artchoix[2]." and dapcod=".$artchoix[1];
		$curnbdp= odbc_exec($cnx,$artnbdp);
		$nbdp1 =odbc_result($curnbdp,1);
		$artnbdapp="select count(*) from dapd where dapexe = ".$artchoix[2]." and dapcod=".$artchoix[1]." and etboncod = 7";
		$curnbdapp= odbc_exec($cnx,$artnbdapp);
		$nbdapp1 =odbc_result($curnbdapp,1);
		if($nbdapp1 == $artnbdp)
		{
			// mettre à jour le code etat de la dapp à 7
			$reqmajdapp="update dape set etboncod= 7 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
		}
		else
		{
			// mettre à jour le code etat de la dapp à 1
			$reqmajdapp="update dape set etboncod= 1 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
		}
		$curmajdapp= odbc_exec($cnx,$reqmajdapp);
	}
	}
// la mise à jour de l'op&eacute;ration 
	if($ajou==1)
	{
	if($nbopr==0)
	$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'dpe' , '".$login."' , 'm' ,".$exeoper.")";
	else 
	$reqopr="update operat set opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opetyp='m' and opeexe=".$exeoper;
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	}
?>
	<script language="JavaScript">
	window.location ='maj_dp_etr.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
	</script>
<?php }
/////////////////////
if(isset($_POST['valider']))
{
	$nbart1=$_POST['nbart'];
	$frmdrep=$_POST['drep'];
	
	$frmdlimit=date("Ymd",mktime(0,0,0,$mm,($jj+$frmdrep),$aa));
	if ($nbart1==null) $nbart1 = 1; 
	/*for ($j=1 ; $j<=$nbart1 ;$j++)
	{
		$codart=$_POST['codart'.$j];
		$qte=$_POST['qte_'.$j];
		//echo 'art'.$codart;
		$reqmodif="update dpd  set qtecom=".$qte." where dpexe = ".$exe." and dpcod=".$code." and artcod =".$codart;
		//echo $reqmodif;
		$curmodif= odbc_exec($cnx,$reqmodif);
	
	}*/
	$reqmodif="update dpetre  set DPDREP=".$frmdrep." ,  DPDLIMIT ='".$frmdlimit."' where dpexe = ".$exedp." and dpcod=".$code;
	//echo $reqmodif;
	$curmodif= odbc_exec($cnx,$reqmodif);
	if ($nbart1 > 1)
	{ 
		// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
		if($nbopr==0)
		$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'dpe' , '".$login."' , 'm' , ".$exedp.")";
		else 
		$reqopr="update operat set opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		$curoper= odbc_exec($cnx,$reqopr);
	}
?>
	<script language="JavaScript">
	window.location ='ges_dp.php';
	</script>
<?php }
if(isset($_POST['valider1']))
{
$nbdapp1=$_POST['nbdapp'];
//recuperer les DAPP/ DAM correspondantes
	$listdap='';
	$cptdapp=1;
	for ($k=1; $k<=$nbdapp1; $k++)
	{
		$chekdap="checkbox".$k;
		isset($_POST[$chekdap]) ? $dap = $_POST[$chekdap] : $dap = '0';
		if($dap != '0')
		{
			//if ($cptdapp == 1) $listdap=$dap;
			// insertion da la jointure entre la DP et les DAPP coch&eacute;es
			// $dap contient coddap-exedap
			$dapp=split('-',$dap);
			$coddap1=$dapp[0];
			$exedap1=$dapp[1];	
			$reqjoint="insert into dpdappetr values (".$code." , ".$exedp." , ".$coddap1." , ".$exedap1." , ".$cptdapp." )";
			$curjoint= odbc_exec($cnx,$reqjoint );			
			//else $listdap=$listdap.';'.$dap;
			$cptdapp +=1;
		}
	}
?>
	<script language="JavaScript">
	window.location ='maj_dp_etr.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>;
	</script>
<?php }
if(isset($_POST['imp']))
{
$reqfrs1="select frscod from dpfrsetr where dpcod =".$code." and dpexe=".$exedp." order by frsnum";
//echo $reqfrs1;
$curfrs1= odbc_exec($cnx,$reqfrs1);
while (odbc_fetch_row($curfrs1))
{
	$frcod = odbc_result($curfrs1,1);
	//echo 'fr'.$frcod;
?>
	<script language="JavaScript">
	alert('<?php echo $code;?>');
	alert('<?php echo $exedp;?>');
	alert('<?php echo $frcod;?>');
	window.open('edite_dp_etr.php?code='+<?php echo $code;?>+'&exedp='+<?php echo $exedp;?>+'&frs='+<?php echo $frcod;?>,'Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=600,height=550,left=400,top=50');
	</script>
	
<?php }
}
	//echo $listdap;
///////////////////


?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise &agrave; jour  de Demande de Prix etranger </p>
  </div></td>
</tr>
<tr><td>
<table width="90%" align="center">
  <tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="100%">	
  <tr>
    <td width="16%"><span class="Libelle"> Num : </span></td>
    <td width="13%">
	<input type="text" name="code1" value="<?php echo $code;?>" disabled="disabled" size="10"/>	</td><td width="4%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $code;?>"/>
	<td width="19%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $exedp;?>" disabled="disabled"/></td>
	<td width="4%">&nbsp;</td>
    <td width="17%"><span class="Libelle">Date de cr&eacute;ation :</span></td>
    <td width="12%">
	<input type="text" name="datea" value="<?php echo $jj.'/'.$mm.'/'.$aa; ?>" size="10" disabled="disabled"/></td>
  </tr>
	<tr>
	<td><span class="Libelle">Type :</span></td>
	<td><select name="typdap" disabled="disabled"/>
	<?php $reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	echo "<option value=\"{$codtyp}\" selected=\"selected\">".$codtyp." - ".$nomtyp."</option>";			
	?>	</td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Journal :</span></td>
	<td><select name="jou1" disabled="disabled"/> <option value="<?php echo $joucod;?>" selected="selected"><?php echo $joucod;?></option></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">D&eacute;lais de r&eacute;ponse  :</span></td>
	<td><input type="text" name="drep" size="3" value="<?php echo $drep;?>" />Jours</td>
	</tr>
	<tr>
	<td><!--<span class="Libelle">Mode de livraison  :</span>--></td>
	<td><option value="" selected="selected"></option>	<select name="mliv" disabled="disabled"/>	
	  <?php $reqmliv="select * from modliv where mlivcod =".$mliv;
		//echo $req;
		$curmliv= odbc_exec($cnx,$reqmliv);
		$row_Recordset3 = odbc_fetch_row($curmliv);
		if ( $row_Recordset3 != null ) 
		{
			$codmliv =odbc_result($curmliv,1);
			$nommliv =odbc_result($curmliv,2);
		}
	echo "<option value=\"{$codmliv}\" selected=\"selected\">".$codmliv." - ".$nommliv."</option>";			
	?></td>
	<td>&nbsp;</td>
	
	<td><!--<span class="Libelle">Mode de payement  :</span>--></td>
	<td><select name="mpai" disabled="disabled"/>	
	  <?php $reqmpai="select * from modpai where mpaicod =".$mpai;
		//echo $req;
		$curmpai= odbc_exec($cnx,$reqmpai);
		$row_Recordset4 = odbc_fetch_row($curmpai);
		if ( $row_Recordset4 != null ) 
		{
			$codmpai =odbc_result($curmpai,1);
			$nommpai =odbc_result($curmpai,2);
		}
	echo "<option value=\"{$codmpai}\" selected=\"selected\">".$codmpai." - ".$nommpai."</option>";			
	?></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date limite:</span></td>
	
	<td><input type="text" name="dlimit" value="<?php echo $dlimit; ?>" size="10" disabled="disabled"/></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<?php //echo $nbdapp;
if($nbdapp > 0)
{
	?>
	<tr><td><fieldset>
<legend>Demande d'Approvisionnement : </legend>
 <table width="100%">
 <tr> 	
  	<td align="center"><span class="Libelle">Num </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Type </span></td>
  </tr>
<?php 
//$i=0;
//echo 'teste';
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
$i=0;
for($i=0; $i<$nbdapp; $i++)
{

	//$dapp=split('-',$tabdapp[$i]);
	$tabdap1[$i][1]=$tabdapp[$i][1];
	$tabdap1[$i][2]=$tabdapp[$i][2];	
	$reqdap="select * from dape where dapcod=".$tabdapp[$i][1]." and dapexe =".$tabdapp[$i][2];
	//echo $reqdap;
	$curdap= odbc_exec($cnx,$reqdap);
	$row_Recordsetdap = odbc_fetch_row($curdap);

	if ($row_Recordsetdap != null) //
	{
		$coddap =odbc_result($curdap,1);
		$exedap =odbc_result($curdap,2);
		$tachdap =odbc_result($curdap,3);
		$dapdate =odbc_result($curdap,8);
		//$urgent =odbc_result($curdap,10);
		$aa=substr($dapdate,0,4);
		$mm=substr($dapdate,4,2);
		$jj=substr($dapdate,6,2);
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		?>
	 	<tr bgcolor="<?php echo $bgcolor;?>">
		<td><?php echo $coddap;?></td>
		<td><?php echo $exedap?></td>
		<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
		<td><input type="hidden" name="<?php echo $dapc[$i];?>" value="<?php echo $coddap;?>"/>
			<input type="hidden" name="<?php echo $dape[$i];?>" value="<?php echo $exedap;?>"/>
		<?php 
		$reqtypdap="select * from TYPACHAT where tachacod =".$tachdap;
		$curtypdap= odbc_exec($cnx,$reqtypdap );
		$row_Recordsetdap = odbc_fetch_row($curtypdap);
		if ( $row_Recordsetdap != null ) 
		{
			$codtypdap =odbc_result($curtypdap,1);
			$nomtypdap =odbc_result($curtypdap,2);
		}
		echo $nomtypdap;			
		?></td></tr>
		<?php }
	//$i++;
}
$nb = $i;		
?></table>
</fieldset></td></tr>

<?php }
////// si on n' a pas choisi les dapp  
else
{

?>
<tr>
<td colspan="6">
<fieldset>
<legend>Demandes d'Approvisionnement / Demandes d'Achat de Mat&eacute;riel non encore place&eacute;: </legend>
 <table width="100%">	
  <tr>
  	<td>&nbsp;</td>
  	<td align="center"><span class="Libelle"> Num </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Type </span></td>
  </tr>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
  
$reqdap="select * from dape where etboncod not in (4 , 6 , 7) and dapcod not in (select dapcod from dpdappetr where dpexe = ".$exedp." and dpcod=".$code.") order by dapexe, dapcod";
$curdap= odbc_exec($cnx,$reqdap);
//echo $reqdap;
//$row_Recordset1 = odbc_fetch_row($curdap);
$i=1;
while (odbc_fetch_row($curdap)) 
{
$coddap =odbc_result($curdap,1);
$exedap =odbc_result($curdap,2);
$tachdap =odbc_result($curdap,3);
$dapdate =odbc_result($curdap,8);
$aa=substr($dapdate,0,4);
$mm=substr($dapdate,4,2);
$jj=substr($dapdate,6,2);
$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
$checkbox="checkbox".$i;
$tab[$i]=$coddap.'-'.$exedap;
$reqnbart="select count(*) from dapd where dapexe=".$exedap." and dapcod =".$coddap;
$curnbart= odbc_exec($cnx,$reqnbart);
$row_Recordnbart = odbc_fetch_row($curnbart);
$nbart =odbc_result($curnbart,1);
//tester si la dapp contient des articles ou non
if($nbart > 0)
{
?>
  <tr bgcolor="<?php echo $bgcolor;?>">
  <td><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $tab[$i];?>" id="<?php echo $checkbox;?>" ></td>
  	<td><?php echo $coddap;?></td>
	<td><?php echo $exedap?></td>
	<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
	<td>
	<?php 
	$reqtypdap="select * from TYPACHAT where tachacod =".$tachdap;
	$curtypdap= odbc_exec($cnx,$reqtypdap );
	$row_Recordsetdap = odbc_fetch_row($curtypdap);
	if ( $row_Recordsetdap != null ) 
	{
		$codtypdap =odbc_result($curtypdap,1);
		$nomtypdap =odbc_result($curtypdap,2);
	}
	echo $nomtypdap;			
	?>	</td>
	</tr>
 
	<?php $i++;
	}
	}
	$nb = $i-1;		
	?>
	
    <tr><td align="center">&nbsp;</td>
      <td align="right">&nbsp;</td>
      <td align="left"><input name="button" type="button" class="input" onClick="javascript:Cocher(<?php echo $nb;?>,false);" value="D&eacute;cocher Tout"></td>
      <td align="left"><input name="button2" type="button" class="input" onClick="javascript:Cocher(<?php echo $nb;?>,true);" value="Cocher Tout"></td>
	  <input type="hidden" name="nbdapp" value="<?php echo $nb;?>"/>
	  <input type="hidden" name="liste" value=""/>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
	<td width="16%">&nbsp;</td>
	
	<td width="15%"><input type="submit" name="valider1" value="Valider"/></td>
	<td width="13%"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td width="30%">&nbsp;</td><td width="30%">&nbsp;</td>
		</tr>
	</table>
    </fieldset>	</td>
	</tr>
	<?php }

	$reqnb="select count(*) from dpetrd where dpcod =".$coddp." and dpexe=".$exedp;
	$curnb= odbc_exec($cnx,$reqnb );
	$row_Recordsetnb = odbc_fetch_row($curnb);
	$nbart =odbc_result($curnb,1);
	echo '<input type="hidden" name="nbart" value="'.$nbart.'"/>';
	$seq=1;
	if ($nbart > 0)
	{
	?>
	<tr><td>
	<fieldset>
<legend>Articles command&eacute;s : </legend>
 <table width="100%">
 <tr><td width="2%">&nbsp;</td>
 <td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
 <td width="5%" align="center"><span class="Libelle"> Num DAPP </span></td>
 <td width="7%" align="center"><span class="Libelle"> Exercice DAPP</span></td>
 <td width="09%" align="center"><span class="Libelle"> Code article</span></td>
 <td width="18%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
 <td width="32%" align="center"><span class="Libelle">D&eacute;signation</span></td>
 <td width="5%" align="center"><span class="Libelle"> UD </span></td>
 <td width="9%" align="center"><span class="Libelle"> Qt&eacute;  &agrave; command&eacute;e</span></td>
 </tr>
 <?php $reqart="select * from dpetrd where dpcod =".$coddp." and dpexe=".$exedp;
	$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
	$const=array();
	//$row_Recordsetart = odbc_fetch_row($curart);
	while (odbc_fetch_row($curart))
	{
	$dapcod = odbc_result($curart,3);
	$dapexe = odbc_result($curart,4);
	$artcod = odbc_result($curart,5);
	$ud = odbc_result($curart,6);
	$qtecom = odbc_result($curart,8);
	$qtecom1=(int)($qtecom);
	
	$update='update dpetrd set dpseq ='.$seq.' where dpexe = '.$exedp.' and dpcod='.$code.' and artcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	
	$reqlib="select * from art where artcod =".$artcod;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = odbc_result($curlib,24);
	}
	/*$reqref="select ref from refart where artcod =".$artcod." and construct =1";
	$curref= odbc_exec($cnx,$reqref );
	$row_Recordsetref = odbc_fetch_row($curref);
	if ( $row_Recordsetlib != null ) 
	{
		$refart = odbc_result($curref,1);
	}*/
	// recherche des references de l'article
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
		$ct=$ct+1;
	}
	//echo $const[1][1];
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
	//echo $nbct;
	$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
	echo '<tr bgcolor="'.$bgcolor.'" >';
	echo '<td><a href="Javascript:SupprimerArt('.$coddp.','.$exedp.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td>'.$dapcod.'</td><td>'.$dapexe.'</td><td>';
	echo $artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	echo '</table></td>';
	echo '<td width="10%">'.$artlib.'</td>';
	$requd="select * from udist where udcod =".$ud;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$udlib = odbc_result($curud,2);
		$udtail = odbc_result($curud,4);
	}
	if($ud==01) echo '<td>'.$udlib.'</td>';
	else echo '<td>'.$udlib.'-'.$udtail.'</td>';
	/*$reqqte="select qtecom from dapd where dapcod =".$dapcod." and dapexe=".$dapexe." and artcod=".$artcod;
	$curqte= odbc_exec($cnx,$reqqte );
	$row_Recordsetqte = odbc_fetch_row($curqte);
	if ( $row_Recordsetqte != null ) 
	{
		$artqte = odbc_result($curqte,1);
		$artqte1=(int)($artqte);
	}*/
	echo '<td align="right">'.$qtecom1.'</td>';
	echo '</tr>';
	$seq +=1;
	}
 ?>
 </table></fieldset></td></tr>
 <?php }
$nbajoutart=0;
 for($k=0;$k<$nb; $k++)
 {
 	$tabart[$k][1]=$tabdap1[$k][1];
	$tabart[$k][2]=$tabdap1[$k][2];
	$reqajou2="select count(*) from dapd where dapcod =".$tabdap1[$k][1]." and dapexe=".$tabdap1[$k][2]." and artcod NOT IN (select artcod from dpetrd where dpcod =".$code." and dpexe =".$exedp.") and etboncod = 1";
	//echo $reqajou2;
	$curajou2= odbc_exec($cnx,$reqajou2 );
	$row_Recordsetajout2 = odbc_fetch_row($curajou2);
	$nbajouter =odbc_result($curajou2,1);
	$nbajoutart=$nbajoutart + $nbajouter;
	//echo $nbajoutart; 
}
if(	$nbajoutart!=0)
{
 ?>
 <tr><td>
 <fieldset>
<legend>Ajout d'article : </legend>
 <table width="100%">
 <tr><td width="1%"> <span class="Libelle"></span></td>
 <td width="5%" align="center"><span class="Libelle">Num DApp</span></td>
 <td width="8%" align="center"><span class="Libelle">Exercice DApp</span></td>
 <td width="10%" align="center"><span class="Libelle">Code article</span></td>
 <td width="22%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
 <td width="47%" align="center"><span class="Libelle">Nom article</span></td>
 <td width="7%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
 </tr>
 <?php $nbajout=0;
$const=array();
$numart=1;
 for($k=0;$k<$nb; $k++)
 {
 	$tabart[$k][1]=$tabdap1[$k][1];
	$tabart[$k][2]=$tabdap1[$k][2];
	$reqajou="select * from dapd where dapcod =".$tabdap1[$k][1]." and dapexe=".$tabdap1[$k][2]." and artcod NOT IN (select artcod from dpetrd where dpcod =".$code." and dpexe =".$exedp.") and etboncod = 1 ";
	//echo $reqajou;
	$curajou= odbc_exec($cnx,$reqajou );
	//$row_Recordsetajou = odbc_fetch_row($curajou);
	
	while ( odbc_fetch_row($curajou)) 
	{
		$art = odbc_result($curajou,3);
		$qte = odbc_result($curajou,5);
		$qte1=(int)($qte);
		$tabart[$k][3]=$art;
		$tabart[$k][4]=$qte;
		$reqlib1="select * from art where artcod =".$art;
		$curlib1= odbc_exec($cnx,$reqlib1 );
		$row_Recordsetlib1 = odbc_fetch_row($curlib1);
		if ( $row_Recordsetlib1 != null ) 
		{
			$artlib1 = odbc_result($curlib1,24);
		}
		/*$reqref1="select ref from refart where artcod =".$art." and construct =1";
		$curref1= odbc_exec($cnx,$reqref1 );
		$row_Recordsetref1 = odbc_fetch_row($curref1);
		if ( $row_Recordsetref1 != null ) 
		{
			$refart1 = odbc_result($curref1,1);
		}*/
		// recherche des references de l'article
		$ct=1;
		$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$art." and refart.etatcod=1";
		//echo $reqconst;
		$curconst= odbc_exec($cnx,$reqconst );
		$row_Recordsetconst = odbc_fetch_row($curconst);
		if ( $row_Recordsetconst != null ) 
		{
			$const[$ct][1] = odbc_result($curconst,2);
			$const[$ct][2] = odbc_result($curconst,3);
			$ct=$ct+1;
		}
		//echo $const[1][1];
		//Fabriquant
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$art." and refart.etatcod=1";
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
		//echo $nbct;
		$checkbox="checkbox".$numart;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$tabart[$k][3]=$art.'-'.$tabart[$k][1].'-'.$tabart[$k][2].'" id="'.$checkbox.'" ></td>';
  		echo '<td>'.$tabart[$k][1].'</td>';
		echo '<td>'.$tabart[$k][2].'</td>';
		echo '<td>'.$art.'</td>';
		echo '<td><table>';
		for ($i=1;$i<=$nbct;$i++)
		{
			echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
		}
		echo '</table></td>';
		echo '<td>'.$artlib1.'</td>';
		echo '<td align="right">'.$qte1.'</td></tr>';
		$numart+=1;
		//$nbajout+=1;
	}
	//$nbajout=$nbajout+($numart-1);
 }
 
 ?>
 <input type="hidden" name="nbajout" value="<?php echo $numart;?>"/>
 <tr><td></td><td></td>
 <td><input type="submit" name="ajoutart" value="Ajouter"/></td>
 <td><input type="submit" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exedp;?>);"/></td><td></td><td></td><td></td>
 </tr>
 </table>
 </fieldset>
 </td></tr>
<?php }

 // si on a dejas une liste des fournisseurs
$reqfrs="select count(*) from dpfrsetr where dpcod=".$code." and  dpexe=".$exedp;
//echo 'req'.$reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs);
$nbfr=odbc_result($curfrs,1);
if($nbfr>0)
{
 ?>
 <tr><td>
 <fieldset>
<legend>Liste des fournisseurs : </legend>
 <table width="100%">
 <tr><td width="2%">&nbsp;</td>
 <td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
 <td width="18%" align="center"><span class="Libelle">Code Fournisseur </span></td>
 <td width="50%" align="center"><span class="Libelle">Raison sociale </span></td>
 <td width="10%" align="center"><span class="Libelle">T&eacute;l&eacute;phone</span></td>
 <td width="10%" align="center"><span class="Libelle">Fax</span></td>
 <td width="5%" align="center"><span class="Libelle">Standard</span></td>
 <td width="5%" align="center"><span class="Libelle">Pli Ferm&eacute;e</span></td>
 </tr>
 <?php // liste des fournisseurs
 $reqfrs1="select * from dpfrsetr where dpcod=".$code." and  dpexe=".$exedp;
 //echo $reqfrs;
 $curfrs1= odbc_exec($cnx,$reqfrs1);
 $seqfrs=1;
 while (odbc_fetch_row($curfrs1))     
	{
		$cod1 =odbc_result($curfrs1,3);
		$reqdet="select * from frs where frscod=".$cod1;
	//echo $reqfrs;
		$curdet= odbc_exec($cnx,$reqdet);
		$nom1 =odbc_result($curdet,2);
		$tel1 =odbc_result($curdet,5);
		$fax1 =odbc_result($curdet,6);
		$nbfr=$nbfr+1;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		?>
		<tr bgcolor="<?php echo $bgcolor;?>">
	<td><a href="Javascript:Supprimerfrs(<?php echo $code;?>,<?php echo $exedp;?>,<?php echo $cod1;?>)"><img src="../images/x_1.gif" border="0"></a></td><td><?php echo $seqfrs;?></td>
	<td><?php echo $cod1;?></td><td><?php echo $nom1;?></td><td><?php echo $tel1;?></td><td><?php echo $fax1;?></td>
	<?php echo '<td><a href="edite_dp_etr.php?code='.$code.'&exedp='.$exedp.'&frs='.$cod1.'" target="_blank">Imprimer</a></td>'; ?>
<!---->
	<?php echo '<td><a href="edite_dp_etr_pf.php?code='.$code.'&exedp='.$exedp.'&frs='.$cod1.'" target="_blank">Imprimer</a></td>'; ?>
		</tr>
	<?php $seqfrs+=1;
	}
 ?>
 </table>
 </fieldset>
 </td></tr>

<?php }
 ?> 
	<tr><td align="center">
	<table>
		<tr>
			<td><input type="button" name="supprimer" value="Supprimer DP" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exedp;?>);" disabled="disabled"/></td>
			<td><input type="submit" name="valider" value="Valider"/></td>
			<td><input type="button" name="frs" value="Liste Fournisseurs" onClick="Javascript:ouvrir(<?php echo $code;?>,<?php echo $exedp;?>)"/></td>
			<td><input type="button" name="actualiser" value="Actualiser" onClick="Javascript:JSActualiser(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
			<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
			<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
	</table>
	</td></tr>
 
</table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
<script lang="javascript">
function ouvrir(codedp,exedp)
	{
	window.open('dp_rech_frs_etr.php?codedp='+codedp+'&exedp='+exedp,'Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=600,height=550,left=400,top=50');
	//alert('test');
	//window.location.reload();
	}
</script>
