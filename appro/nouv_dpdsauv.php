<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$exedp= $_SESSION['exe'];
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
		<script language="JavaScript">
		//alert("Veuillez v&eacute;rifier l'exercice !!");
		//window.location='../index1.php';
		</script>
<?php //}
$reqdp="select * from dpe where dpexe = ".$exe." and dpcod=".$code;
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
$mliv =odbc_result($curdp,11);
$mpai =odbc_result($curdp,10);
$codoper =odbc_result($curdp,7);
$exeoper =odbc_result($curdp,8);
$listedapp =odbc_result($curdp,13);
$tabdapp=split(';',$listedapp);
$tabdap1=array();
$tabart=array();
//echo $listedapp;
$a=substr($dpdate,0,4);
$m=substr($dpdate,4,2);
$j=substr($dpdate,6,2);
$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
//echo $reqopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
}
?>
<head>
<title>Ajout DApp</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler(cod,exe) { 
window.location = 'nouv_dpd.php?code='+cod+'&exe='+exe;
}

function JSRetour() { 
window.location='ges_dp.php';
}
</script>
</head>

<?php //recuperer la liste des Dapp correspondantes.
$nbart1=$_POST['nbart'];
//echo 'nb'.$nbart;
if ($nbart1==null) $nbart1 = 1; 
for ($j=1 ; $j<=$nbart1 ;$j++)
{
	if(isset($_POST['supp_'.$j]))
	{
	$codart=$_POST['codart'.$j];
	//echo 'art'.$codart;
	$reqsup="delete from dpd where dpexe = ".$exe." and dpcod=".$code." and artcod =".$codart;
	//echo $req;
	?>
	<script language="javascript">
	resultat = confirm('Voulez-vous vraiment supprimer l article ?');
 	if(resultat==1)
 	{
	</script>
	<?php $cursup= odbc_exec($cnx,$reqsup);
	?>
	<script language="javascript">
  	}
 	else
 	{
  	alert('Suppression annul&eacute;e !');
 	}
	</script>
	<?php if($nbopr==0)
		$reqopr="insert into operat values(".$codoper.", '".$dateacc."','dpe','".$login."', 'm',".$exeoper.")";
	else 
		$reqopr="update operat set opetyp='m' , opedcr ='".$dateacc."', opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper;
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	}
}
if(isset($_POST['ajoutart']))
{
$choix=$_POST['art'];
$artchoix=split('-',$choix);
$ajoutart="select * from dapd where dapexe = ".$artchoix[2]." and artcod =".$artchoix[0]." and dapcod=".$artchoix[1];
$curajoutart= odbc_exec($cnx,$ajoutart);
//echo $ajoutart;
$row_Recordajoutart = odbc_fetch_row($curajoutart);
if ( $row_Recordajoutart != null ) 
	{
	$qteart =odbc_result($curajoutart,5);
	$udart =odbc_result($curajoutart,7);
	$refart1 =odbc_result($curajoutart,8);
	//echo $qteart.'-'.$udart.'-'.$refart1;
	$insertart="insert into dpd values (".$code." , ".$exe." , ".$artchoix[1]." , ".$artchoix[2]." , ".$artchoix[0]." , ".$udart.", 0,".$qteart.", '".$refart1."')";
	//echo $insertart;
	$curinsertart= odbc_exec($cnx,$insertart);
	if($nbopr==0)
		$reqopr="insert into operat values(".$codoper.", '".$dateacc."','dpe','".$login."', 'm',".$exeoper.")";
	else 
		$reqopr="update operat set opetyp='m' , opedcr ='".$dateacc."', opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper;
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	}
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de Demande de Prix</p>
  </div></td>
</tr>
<tr><td>
<table width="90%" align="center">
  <tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="100%">	
  <tr><td width="16%"><span class="Libelle"> Code : </span></td>
  <td width="13%">
	<input type="text" name="code1" value="<?php echo $code;?>" disabled="disabled" size="10"/>	</td><td width="4%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $code;?>"/>
	<td width="19%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $exe;?>" disabled="disabled"/></td>
	<td width="4%">&nbsp;</td>
    <td width="17%"><span class="Libelle">Date :</span></td>
    <td width="12%"><input type="text" name="datea" value="<?php echo $j.'/'.$m.'/'.$a; ?>" size="10" disabled="disabled"/></td>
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
	<td><span class="Libelle">D&eacute;lais de r&eacute;pense  :</span></td>
	<td><input type="text" name="drep" size="10" value="<?php echo $drep;?>" disabled="disabled"/></td>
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
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td>
	<fieldset>
<legend>Demande d'Approvisionnement : </legend>
 <table width="97%">
 <tr> 	
  	<td align="center"><span class="Libelle"> Code </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Type </span></td>
  </tr>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
$i=0;
//echo 'teste';
while($tabdapp[$i] !='')
{

	$dapp=split('-',$tabdapp[$i]);
	$tabdap1[$i][1]=$dapp[0];
	$tabdap1[$i][2]=$dapp[1];	
	$reqdap="select * from dape where dapcod=".$dapp[0]." and dapexe =".$dapp[1];
	//echo $reqdap;
	$curdap= odbc_exec($cnx,$reqdap);
	$row_Recordsetdap = odbc_fetch_row($curdap);
	if ($row_Recordsetdap != null) 
	{
	$coddap =odbc_result($curdap,1);
	$exedap =odbc_result($curdap,2);
	$tachdap =odbc_result($curdap,3);
	//$etbcod =odbc_result($curdap,4);
	//$joucod =odbc_result($curdap,5);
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
	<input type="hidden" name="<?php echo $dapc[$i];?>" value="<?php echo $coddap;?>"/>
  	<input type="hidden" name="<?php echo $dape[$i];?>" value="<?php echo $exedap;?>"/>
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
	?>	
	</td>
	</tr>
 	<?php }
	$i++;
	}
	$nb = $i;		
	?>
	</table>
	</fieldset>
	</td></tr>
	<?php $reqnb="select count(*) from dpd where dpcod =".$coddp." and dpexe=".$exedp;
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
	<fieldset>
<legend>Articles command&eacute;s : </legend>
 <table width="97%">
 <tr><td><span class="Libelle"> N&deg;</span></td>
 <td><span class="Libelle"> Code</span></td>
 <td><span class="Libelle"> D&eacute;signation</span></td>
 <td><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
 <td><span class="Libelle"> Unit&eacute;</span></td>
 <td><span class="Libelle"> Qt&eacute; demand&eacute;e</span></td>
 <td><span class="Libelle"> Qt&eacute; command&eacute;e</span></td>
 <td></td>
 </tr>
 <?php $reqart="select * from dpd where dpcod =".$coddp." and dpexe=".$exedp;
	$curart= odbc_exec($cnx,$reqart );
	//$row_Recordsetart = odbc_fetch_row($curart);
	while (odbc_fetch_row($curart))
	{
	$dapcod = odbc_result($curart,3);
	$dapexe = odbc_result($curart,4);
	$artcod = odbc_result($curart,5);
	$ud = odbc_result($curart,6);
	$qtecom = odbc_result($curart,8);
	$update='update dpd set dpseq ='.$seq.' where dpexe = '.$exe.' and dpcod='.$code.' and artcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	//$name="codart".$seq;
	//$nbart =odbc_result($curnb,1);
	$reqlib="select * from art where artcod =".$artcod;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = odbc_result($curlib,24);
	}
	$reqref="select ref from refart where artcod =".$artcod." and construct =1";
	$curref= odbc_exec($cnx,$reqref );
	$row_Recordsetref = odbc_fetch_row($curref);
	if ( $row_Recordsetlib != null ) 
	{
		$refart = odbc_result($curref,1);
	}
	
	$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
	echo '<tr bgcolor="'.$bgcolor.'" ><td>'.$seq.'</td><td>';
	echo $artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<td width="10%">'.$artlib.'</td>';
	echo '<td>'.$refart.'</td>';
	$requd="select * from udist where udcod =".$ud;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$artud = odbc_result($curud,7);
	}
	if($ud==01) echo '<td>'.$ud.'</td>';
	else echo '<td>'.$ud.'-'.$artud.'</td>';
	$reqqte="select qtecom from dapd where dapcod =".$dapcod." and dapexe=".$dapexe." and artcod=".$artcod;
	$curqte= odbc_exec($cnx,$reqqte );
	$row_Recordsetqte = odbc_fetch_row($curqte);
	if ( $row_Recordsetqte != null ) 
	{
		$artqte = odbc_result($curqte,1);
	}
	echo '<td>'.$artqte.'</td>';
	echo '<td>'.$qtecom.'</td>';
	echo '<td><input type="submit" name="supp_'.$seq.'" value="Supprimer Art"/></td>';
	echo '</tr>';
	$seq +=1;
	}
 ?>
 </table></fieldset></td></tr>
 <?php }
 ?>
 <tr><td>
 <fieldset>
<legend>Ajout d'article : </legend>
 <table width="97%">
 <tr><td> <span class="Libelle"></span></td><td align="center"><span class="Libelle">DApp</span></td><td align="center"><span class="Libelle">Exercice</span></td><td align="center"><span class="Libelle">Code article</span></td><td align="center"><span class="Libelle">Nom article</span></td><td align="center"><span class="Libelle">Quantit&eacute;</span></td></tr>
 <?php for($k=0;$k<$nb; $k++)
 {
 	$tabart[$k][1]=$tabdap1[$k][1];
	$tabart[$k][2]=$tabdap1[$k][2];
	$reqajou="select * from dapd where dapcod =".$tabdap1[$k][1]." and dapexe=".$tabdap1[$k][2]." and artcod NOT IN (select artcod from dpd where dpcod =".$code." and dpexe =".$exe.")";
	//echo $reqajou;
	$curajou= odbc_exec($cnx,$reqajou );
	//$row_Recordsetajou = odbc_fetch_row($curajou);
	$numart=1;
	while ( odbc_fetch_row($curajou)) 
	{
		$art = odbc_result($curajou,3);
		$qte = odbc_result($curajou,5);
		//$art = odbc_result($reqajou,5);
		//echo $art.'-';
		$tabart[$k][3]=$art;
		$tabart[$k][4]=$qte;
		$reqlib1="select * from art where artcod =".$art;
		$curlib1= odbc_exec($cnx,$reqlib1 );
		$row_Recordsetlib1 = odbc_fetch_row($curlib1);
		if ( $row_Recordsetlib1 != null ) 
		{
			$artlib1 = odbc_result($curlib1,24);
		}
		$checkbox="checkbox".$numart;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$tabart[$k][3]=$art.'-'.$tabart[$k][1].'-'.$tabart[$k][2].'" id="'.$checkbox.'" ></td>';
  		echo '<td>'.$tabart[$k][1].'</td>';
		echo '<td>'.$tabart[$k][2].'</td>';
		echo '<td>'.$art.'</td>';
		echo '<td>'.$artlib1.'</td>';
		echo '<td>'.$qte.'</td></tr>';
		$numart+=1;
		//echo '<option value="'.$tabart[$k][3]=$art.'-'.$tabart[$k][1].'-'.$tabart[$k][2].'">DAPP : '.$tabart[$k][1].' - Exe'.$tabart[$k][2].' - Article :'.$tabart[$k][3]=$art.' - Qt&eacute; = '.$tabart[$k][4].' </option>';
	}
 }
 
 ?>
 <tr><td></td><td></td>
 <td><input type="submit" name="ajoutart" value="Ajouter"/></td>
 <td><input type="submit" name="annuler" value="Annuler ajout" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exe;?>);"/></td><td></td><td></td>
 </tr>
 </table>
 </fieldset>
 </td></tr>
	<tr><td align="center">
	<table>
	<tr>
	<td><input type="submit" name="entete" value="Valider"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exe;?>);"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
<script lang="javascript">
function ouvrir()
	{
	window.open('dp_liste_dap.php','Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=0,width=470,height=550,left=400,top=50');
	//alert('test');
	//window.location.reload();
	}
function Cocher(nbr,bol)
{			
	for(i=1;i<=nbr;i++)
		{	
		ch = 'checkbox' + i;
		document.getElementById(ch).checked=bol;
		}
		//window.location.reload();	
}
</script>
