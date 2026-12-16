<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
?>
<head>
<title>MAJ DP/DAM</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script type="text/javascript" src="ajax/ajax_dam.js"></script>
<!--<script type="text/javascript" src="ajax_dam.js"></script>-->
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(cod,exe) { 
window.location = 'nouv_dpdamd.php?code='+cod+'&exedp='+exe;
}
function JSRetour() { 
window.location='ges_dpdam.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DP ?');
 if(resultat==1)
 {
  window.location='supp_dpdam.php?code='+code+'&exedp='+exe;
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
  window.location='supp_dpdam_frs1.php?code='+code+'&exedp='+exe+'&frs='+frs;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function SupprimerArt(code,exe,art,artlib)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DP ?');
 if(resultat==1)
 {
  var url='supp_dp_art_dam.php?code='+code+'&exedp='+exe+'&art='+art;
  if(artlib!=undefined && artlib!='')
   url += '&artlib='+artlib;
  window.location=url;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<?php
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$code=$_REQUEST['code'];
$exedp= $_REQUEST['exedp'];
//r�cup�rer la discription de la DP
$reqdp="select * from dpdame where dpexe = ".$exedp." and dpcod=".$code;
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
	$dpdate =odbc_result($curdp,3);
	$drep =odbc_result($curdp,12);
	$datelim =odbc_result($curdp,14);
	$mliv =odbc_result($curdp,11);
	$mpai =odbc_result($curdp,10);
	$codoper =odbc_result($curdp,7);
	$exeoper =odbc_result($curdp,8);
	$tabdapp=array();
	$tabdap1=array();
	$tabart=array();
	$a=substr($dpdate,0,4);
	$m=substr($dpdate,4,2);
	$j=substr($dpdate,6,2);
	//$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
	$dlimit=substr($datelim,6,2).'/'.substr($datelim,4,2).'/'.substr($datelim,0,4);
//-----------------
	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
//-----------------

	$selectdapp="select * from dpdam where dpexe = ".$exedp." and dpcod=".$code." order by damnum";
	//echo $reqopr;
	$curdapp= odbc_exec($cnx,$selectdapp);
	$k=0;
	while (odbc_fetch_row($curdapp))
	{
		$tabdapp[$k][1] = odbc_result($curdapp,3);
		$tabdapp[$k][2] = odbc_result($curdapp,4);
		$k =$k+1;
	}
	$nbdap =$k;
}
//$nbart1=$_POST['nbart'];
//echo 'nb'.$nbart;
//if ($nbart1==null) 
$nbart1 = 1; 

if(isset($_POST['ajoutart']))
{
	$nb1=$_POST['nbajout'];
	echo $nb1;
	for ($k=1; $k<=$nb1; $k++)
	{
		$chekart="checkbox".$k;
		isset($_POST[$chekart]) ? $artajou = $_POST[$chekart] : $artajou = '0';
		if($artajou != '0')
		{
			$artchoix=split('-',$artajou);
			// v&eacute;rifier si l'article existe d&eacute;jas dans la DP
			$artsel="select count(*) from dpdamd where dpexe = ".$exedp." and artlib like '".$artchoix[0]."' and dpcod=".$code;
			$curartsel= odbc_exec($cnx,$artsel);
			$nbsel =odbc_result($curartsel,1);
			if ($nbsel==0)
			{
			//echo '1111';
			// insertion de larticle dans le detail de la DP
			$artnb="select max(dpseq) from dpdamd where dpexe = ".$exedp." and dpcod=".$code;
			$curartnb= odbc_exec($cnx,$artnb);
			odbc_fetch_row($curartnb);
			$nbsel1 = (int)odbc_result($curartnb,1) + 1;
			 
				$ajoutart="select * from damd where damexe = ".$artchoix[2]." and artlib like '".$artchoix[0]."' and damcod=".$artchoix[1];
				$curajoutart= odbc_exec($cnx,$ajoutart);
				$row_Recordajoutart = odbc_fetch_row($curajoutart);
				if ( $row_Recordajoutart != null ) 
				{
					$qteart =odbc_result($curajoutart,5);
					//$udart =odbc_result($curajoutart,7);
					$refart1 =odbc_result($curajoutart,6);
					//echo $qteart.'-'.$udart.'-'.$refart1;
					$insertart="insert into dpdamd values (".$code." , ".$exedp." , ".$artchoix[1]." , ".$artchoix[2]." , '".$artchoix[0]."' , 1 , ".$nbsel1." ,".$qteart.", '".$refart1."')";
					echo $insertart;
					$curinsertart= odbc_exec($cnx,$insertart);
					$reqmajdappd="update damd set etboncod= 7 where damcod =".$artchoix[1]." and damexe=".$artchoix[2]." and artlib like '".$artchoix[0]."'";
					echo $reqmajdappd;
					$curmajdappd= odbc_exec($cnx,$reqmajdappd);
					//*********************************************
					//Mettre a jour la DAppEntete
					//*********************************************
					$reqnbdap="select count(*) from damd where damcod=".$artchoix[1]." and damexe=".$artchoix[2]." and etboncod=1";
					$curnbdap= odbc_exec($cnx,$reqnbdap);
					$nbinst=odbc_result($curnbdap,1);
					
					$reqnbdaptot="select count(*) from damd where damcod=".$artchoix[1]." and damexe=".$artchoix[2];
					$curnbdaptot= odbc_exec($cnx,$reqnbdaptot);
					$nbdaptot=odbc_result($curnbdaptot,1);
					if($nbinst == 0)
						$reqmajdap="update dame set etboncod= 7 where damcod =".$artchoix[1]." and damexe=".$artchoix[2];
					else
						if($nbdaptot >= $nbinst)
						// la DAPP est en cours de classement dans les Demandes de Prix
						$reqmajdap="update dame set etboncod= 3 where damcod =".$artchoix[1]." and damexe=".$artchoix[2];
						else
						$reqmajdap="update dame set etboncod= 1 where damcod =".$artchoix[1]." and damexe=".$artchoix[2];
					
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
			$artnbdp="select count(*) from dpdamd where dpexe = ".$exedp." and dpcod=".$code." and damexe = ".$artchoix[2]." and damcod=".$artchoix[1];
			$curnbdp= odbc_exec($cnx,$artnbdp);
			$nbdp1 =odbc_result($curnbdp,1);
			$artnbdapp="select count(*) from damd where damexe = ".$artchoix[2]." and damcod=".$artchoix[1]." and etboncod = 1";
			$curnbdapp= odbc_exec($cnx,$artnbdapp);
			$nbdapp1 =odbc_result($curnbdapp,1);
			if($nbdapp1 ==0)
			{
				// mettre à jour le code etat de la dapp à 7
				$reqmajdapp="update dame set etboncod= 7 where damcod =".$artchoix[1]." and damexe=".$artchoix[2];
			}
			else
			{ 
				// mettre à jour le code etat de la dapp à 1
				$reqmajdapp="update dame set etboncod= 1 where damcod =".$artchoix[1]." and damexe=".$artchoix[2];
			}
			$curmajdapp= odbc_exec($cnx,$reqmajdapp);
		}
	}
	if($nbopr==0)
		$reqopr="insert into operat values(".$codoper.", '".$dateacc1."','dpdame','".$login."', 'm',".$exeoper.")";
	else 
		$reqopr="update operat set opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$codoper." and opetyp='m' and opeexe=".$exeoper;
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	
	
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div id="titre" align="center" class="Titre_bleu">Mise &agrave; jour de Demande de Prix pour DAM </div></td>
</tr>
<tr><td>
<table width="90%" align="center">
  <tr><td>
<fieldset><legend>Ent&ecirc;te : </legend>
<table align="center" width="100%">	
  <tr>
    <td width="16%"><span class="Libelle"> Num : </span></td>
    <td width="13%">
	<input type="text" name="code1" value="<?php echo $code;?>" disabled="disabled" size="10"/>	</td><td width="4%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $code;?>"/>
	<td width="17%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $exedp;?>" disabled="disabled"/></td>
    <td width="17%"><span class="Libelle">Date :</span></td>
    <td width="12%"><input type="text" name="datea" value="<?php echo $j.'/'.$m.'/'.$a; ?>" size="10" disabled="disabled"/></td>
	<td width="4%">&nbsp;</td>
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
	<td><input type="hidden" name="typdap1" value="<?php echo$codtyp; ?>"/></td>
	<td><span class="Libelle">Journal :</span></td>
	<td><select name="jou1" disabled="disabled"/> <option value="<?php echo $joucod;?>" selected="selected"><?php echo $joucod;?></option></td>
	<td><span class="Libelle">D&eacute;lais de r&eacute;ponse  :</span></td>
	<td><div align="center" id="myDiv"><input type="text" name="drep" size="10" value="<?php echo $drep;?>"/></div></td>
	<td align="center"><input type="button" name="maj_dl" value="Modifier" onClick="majtext(code.value,exe.value,drep.value)" /></td>
	<!--<td align="center"><input type="button" name="maj_dl" value="Modifier" onClick="majtext()" /></td>-->
	</tr>
	<tr>
	<td><span class="Libelle">Mode de livraison  :</span></td>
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
	
	<td><span class="Libelle">Mode de payement  :</span></td>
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
	<td><span class="Libelle">Date limite </span></td>
	<td><input type="text" name="dlimit" size="10" value="<?php echo $dlimit;?>" disabled="disabled"/></td>
	<td>&nbsp;</td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td>
	<fieldset><legend>Demande d'Achat de materiel : </legend>
 <table align="center" width="98%">
 <tr> 	
  	<td align="center"><span class="Libelle"> Num </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Service </span></td>
	<td align="center"><span class="Libelle">Magasin </span></td>
  </tr>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;
$bgcolor=  "#CCCCCC" ;                       
$i=0;
for($i=0; $i<$nbdap ; $i++)
{
	$tabdap1[$i][1]=$tabdapp[$i][1];
	$tabdap1[$i][2]=$tabdapp[$i][2];	
	$reqdap="select * from dame where damcod=".$tabdapp[$i][1]." and damexe =".$tabdapp[$i][2];
	//echo $reqdap;
	$curdam= odbc_exec($cnx,$reqdap);
	$row_Recordsetdap = odbc_fetch_row($curdam);
	if ($row_Recordsetdap != null) 
	{
		$coddam =odbc_result($curdam,1);
		$exedam =odbc_result($curdam,2);
		$srv =odbc_result($curdam,9);
		$damdate =odbc_result($curdam,7);
		//$urgent =odbc_result($curdam,10);
		$aa=substr($damdate,0,4);
		$mm=substr($damdate,4,2);
		$jj=substr($damdate,6,2);
		$mag =odbc_result($curdam,10);
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
?>
  		<tr bgcolor="<?php echo $bgcolor;?>">
  		<td><?php echo $coddam;?></td>
		<td><?php echo $exedam?></td>
		<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
		<td>
		<input type="hidden" name="<?php echo $dapc[$i];?>" value="<?php echo $coddam;?>"/>
  		<input type="hidden" name="<?php echo $dape[$i];?>" value="<?php echo $exedam;?>"/>
		<?php echo $srv;?>	
		</td><td><?php echo $mag;?></td>
		</tr>
<?php }
//	$i++;
}
$nb = $i;		
?>
</table>
</fieldset>
</td></tr>
<?php // comptage des articles dejas existants dans la DP
$reqnb="select count(*) from dpdamd where dpcod =".$coddp." and dpexe=".$exedp;
$curnb= odbc_exec($cnx,$reqnb );
$row_Recordsetnb = odbc_fetch_row($curnb);
$nbart =odbc_result($curnb,1);
echo '<input type="hidden" name="nbart" value="'.$nbart.'"/>';
$seq=1;
if ($nbart > 0)
{
	$back_color = "#B5CDE6" ;                         
	$back_color2= "#CCCCCC" ;                         
	$bgcolor = $back_color2;
	?>
	<tr><td>
	<fieldset><legend>Articles command&eacute;s : </legend>
 	<table align="center" width="98%">
 	<tr>
	<td width="2%">&nbsp;</td>
	<td width="2%" align="center"><span class="Libelle"> N&deg;</span></td>
	<td width="5%" align="center"><span class="Libelle"> Num DAM </span></td>
	<td width="7%" align="center"><span class="Libelle"> Exercice DAM</span></td>
 	<td width="35%" align="center"><span class="Libelle">D&eacute;signation</span></td>
 	<td width="20%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="9%" align="center"><span class="Libelle"> Qt&eacute; dem </span></td>
	</tr>
 <?php $reqart="select * from dpdamd where dpcod =".$coddp." and dpexe=".$exedp." order by DPSEQ";
	$curart= odbc_exec($cnx,$reqart );
	$const=array();
	while (odbc_fetch_row($curart))
	{
	$damcod = odbc_result($curart,3);
	$damexe = odbc_result($curart,4);
	$artlib = odbc_result($curart,5);
	$dpseq = (int)odbc_result($curart,7);
	$artref = odbc_result($curart,9);
	$qtecom = odbc_result($curart,8);
	$qtecom1 = (int)($qtecom);
	$artlib_url = rawurlencode(rtrim($artlib));

	$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
	echo '<tr bgcolor="'.$bgcolor.'" ><td><a href="Javascript:SupprimerArt('.$coddp.','.$exedp.','.$dpseq.',\''.$artlib_url.'\')"><img src="../images/x_1.gif" border="0"></a></td>';
	echo '<td>'.$seq.'</td><td>'.$damcod.'</td><td>'.$damexe.'</td><td>';
	echo $artlib.'</td><td>'.$artref.'</td>';
	//echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	
	//echo '<td>'.$refart.'</td>';
	
	
		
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
	$reqajou2="select count(*) from damd where damcod =".$tabdap1[$k][1]." and damexe=".$tabdap1[$k][2]." and artlib NOT IN (select artlib from dpdamd where dpcod =".$code." and dpexe =".$exedp.") and etboncod = 1";
	//echo $reqajou2;
	$curajou2= odbc_exec($cnx,$reqajou2);
	$row_Recordsetajout2 = odbc_fetch_row($curajou2);
	$nbajouter =odbc_result($curajou2,1);
	$nbajoutart=$nbajoutart + $nbajouter;
	//echo 'bb'.$nbajouter.'aa'.$nbajoutart; 
}
if(	$nbajoutart!=0)
{
 ?>
 <tr><td>
 <fieldset><legend>Ajout d'article : </legend>
 <table align="center" width="98%">
 <tr><td width="1%"> <span class="Libelle"></span></td>
 <td width="5%" align="center"><span class="Libelle">Num DAM</span></td>
 <td width="5%" align="center"><span class="Libelle">Exercice DAM </span></td>
 <td width="40%" align="center"><span class="Libelle">Nom Article</span></td>
 <td width="20%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
 <td width="7%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
 </tr>
 <?php $nbajout=0;
 $numart=1;
 for($k=0;$k<$nb; $k++)
 {
 	$tabart[$k][1]=$tabdap1[$k][1];
	$tabart[$k][2]=$tabdap1[$k][2];
	$reqajou="select * from damd where damcod =".$tabdap1[$k][1]." and damexe=".$tabdap1[$k][2]." and artlib NOT IN (select artlib from dpdamd where dpcod =".$code." and dpexe =".$exedp.") and etboncod = 1 ";
	//echo $reqajou;
	$curajou= odbc_exec($cnx,$reqajou );
	//$row_Recordsetajou = odbc_fetch_row($curajou);
	$const=array();
	
	while ( odbc_fetch_row($curajou)) 
	{
		$art = odbc_result($curajou,3);
		$qte = odbc_result($curajou,5);
		$artref1 = odbc_result($curajou,6);
		$qte1 = (int)($qte);
		$tabart[$k][3]=$art;
		$tabart[$k][4]=$qte;
		
		
		$checkbox="checkbox".$numart;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$art.'-'.$tabart[$k][1].'-'.$tabart[$k][2].'" id="'.$checkbox.'" ></td>';
  		echo '<td>'.$tabart[$k][1].'</td>';
		echo '<td>'.$tabart[$k][2].'</td>';
		echo '<td>'.$art.'</td>';
		
		echo '<td>'.$artref1.'</td>';
		echo '<td align="right">'.$qte1.'</td></tr>';
		$numart+=1;
		//$nbajout+=1;
	}
 }
 
 ?>
 <input type="hidden" name="nbajout" value="<?php echo $numart;?>"/>
 <tr><td></td><td></td>
 <td><input type="submit" name="ajoutart" value="Ajouter"/></td>
 <td><input type="submit" name="annuler" value="Annuler ajout" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exedp;?>);"/></td><td></td><td></td>
 </tr>
 </table>
 </fieldset>
 </td></tr>
 <?php }
  // si on a dejas une liste des fournisseurs
$reqfrs="select count(*) from dpfrsdam where dpcod=".$code." and  dpexe=".$exedp;
//echo 'req'.$reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs);
$nbfr=odbc_result($curfrs,1);
if($nbfr>0)
{
 ?>
 <tr><td>
 <fieldset><legend>Liste des fournisseurs : </legend>
 <table align="center" width="100%">
 <tr><td width="2%">&nbsp;</td>
 <td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
 <td width="15%" align="center"><span class="Libelle"> Code Fournisseur </span></td>
 <td width="30%" align="center"><span class="Libelle">Raison sociale </span></td>
 <td width="20%" align="center"><span class="Libelle"> Telephone </span></td>
 <td width="20%" align="center"><span class="Libelle"> Fax </span></td>
 <td width="20%" align="center">&nbsp;</td>
 </tr>
 <?php // liste des fournisseurs
 $reqfrs1="select * from dpfrsdam where dpcod=".$code." and  dpexe=".$exedp;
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
		$fax =odbc_result($curdet,6);
		$nbfr=$nbfr+1;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		?>
		<tr bgcolor="<?php echo $bgcolor;?>">
	<td><a href="Javascript:Supprimerfrs(<?php echo $code;?>,<?php echo $exedp;?>,<?php echo $cod1;?>)"><img src="../images/x_1.gif" border="0"></a></td><td><?php echo $seqfrs;?></td>
	<td><?php echo $cod1;?></td><td><?php echo $nom1;?></td><td><?php echo $tel1;?></td><td><?php echo $fax;?></td>
	<?php echo '<td><a href="edite_dpdam.php?code='.$code.'&exedp='.$exedp.'&frs='.$cod1.'" target="_blank">Imprimer</a></td>'; ?>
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
	<td><input type="button" name="supprimer" value="Supprimer DP" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
	
	<td><input type="button" name="frs" value="Liste Fournisseurs" onClick="Javascript:ouvrir(<?php echo $code;?>,<?php echo $exedp;?>)"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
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
	 var filemane;
	 if (document.ajout.typdap1.value == "2")
	 	filename = "dp_rech_frs_dam.php";
	else
		filename = "dp_rech_frs_dam.php";
	window.open(filename+'?codedp='+codedp+'&exedp='+exedp,'Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=600,height=550,left=500,top=50');
	//alert('test');
	//window.location.reload();
	}
</script>
