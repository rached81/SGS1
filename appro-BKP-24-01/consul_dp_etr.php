<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
//$exedp= $_SESSION['exe'];
$code=$_REQUEST['code'];
$exedp=$_REQUEST['exedp'];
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
$mliv =odbc_result($curdp,11);
$mpai =odbc_result($curdp,10);
$codoper =odbc_result($curdp,7);
$exeoper =odbc_result($curdp,8);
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
//echo $k."k";
$tabdap1=array();
$tabart=array();
//echo $listedapp;
$a=substr($dpdate,0,4);
$m=substr($dpdate,4,2);
$j=substr($dpdate,6,2);
$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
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
//liste des fournisseurs consult&eacute;

$reqnbfrs="select count(*) from dpfrsetr where dpcod =".$coddp." and dpexe = ".$exedp;
 $curnbfrs= odbc_exec($cnx,$reqnbfrs);
 $nbfrs= odbc_result($curnbfrs,1);
 
 
}
?>
<head>
<title>Consult DP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='ges_dp.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Consultation   de Demande de Prix Etranger </p>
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
	<td width="19%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $exedp;?>" disabled="disabled"/></td>
	<td width="4%">&nbsp;</td>
    <td width="17%"><span class="Libelle">Date de cr&eacute;ation :</span></td>
    <td width="12%">
	<input type="text" name="datea" value="<?php echo $j.'/'.$m.'/'.$a; ?>" size="10" disabled="disabled"/></td>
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
	<td>&nbsp;</td>
	<td><span class="Libelle">Journal :</span></td>
	<td><select name="jou1" disabled="disabled"/> <option value="<?php echo $joucod;?>" selected="selected"><?php echo $joucod;?></option></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">D&eacute;lais de r&eacute;ponse  :</span></td>
	<td><input type="text" name="drep" size="3" value="<?php echo $drep;?>" disabled="disabled"/>
	Jours</td>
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
	<tr><td>
	<fieldset>
<legend>Demande d'Approvisionnement : </legend>
 <table width="98%" align="center">
 <tr> 	
  	<td width="18%" align="center"><span class="Libelle"> Num </span></td>
  	<td width="22%" align="center"><span class="Libelle">Exercice </span></td>
  	<td width="17%" align="center"><span class="Libelle">Date </span></td>
  	<td width="20%" align="center"><span class="Libelle">Type </span></td>
	<td width="20%" align="center"><span class="Libelle">Magasin </span></td>
  </tr>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
$i=0;
//echo 'nb'.$k;
//echo 'teste';
for($i=0; $i<$nbdapp; $i++)
{

	//$dapp=split('-',$tabdapp[$i]);
	$tabdap1[$i][1]=$tabdapp[$i][1];
	$tabdap1[$i][2]=$tabdapp[$i][2];	
	$reqdap="select * from dape where dapcod=".$tabdapp[$i][1]." and dapexe =".$tabdapp[$i][2];
	//echo $reqdap;
	$curdap= odbc_exec($cnx,$reqdap);
	$row_Recordsetdap = odbc_fetch_row($curdap);
	if ($row_Recordsetdap != null) 
	{
	$coddap =odbc_result($curdap,1);
	$exedap =odbc_result($curdap,2);
	$tachdap =odbc_result($curdap,3);
	$dapdate =odbc_result($curdap,8);
	//$urgent =odbc_result($curdap,10);
	$aa=substr($dapdate,0,4);
	$mm=substr($dapdate,4,2);
	$jj=substr($dapdate,6,2);
	$mag =odbc_result($curdap,11);
	$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
?>
  <tr bgcolor="<?php echo $bgcolor;?>">
  	<td><?php echo $coddap;?></td>
	<td><?php echo $exedap?></td>
	<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
	<td>
	<?php $reqtypdap="select * from TYPACHAT where tachacod =".$tachdap;
	$curtypdap= odbc_exec($cnx,$reqtypdap );
	$row_Recordsetdap = odbc_fetch_row($curtypdap);
	if ( $row_Recordsetdap != null ) 
	{
		$codtypdap =odbc_result($curtypdap,1);
		$nomtypdap =odbc_result($curtypdap,2);
	}
	echo $nomtypdap;			
	?>	
	</td><td><?php echo $mag;?></td>
	</tr>
 	<?php }
	//$i++;
	}
	$nb = $i;		
	?>
	</table>
	</fieldset>
	</td></tr>
	<?php }
	$reqnb="select count(*) from dpetrd where dpcod =".$coddp." and dpexe=".$exedp;
	$curnb= odbc_exec($cnx,$reqnb );
	$row_Recordsetnb = odbc_fetch_row($curnb);
	$nbart =odbc_result($curnb,1);
	$totpage= $nbart - ($nbart%10) + 1;

	$seq=1;
	if ($nbart > 0)
	{
	?>
	<tr><td>
	<fieldset>
<legend>Articles command&eacute;s : </legend>
<table width="98%" align="center">
	<tr>
		<td width="03%" align="center"><span class="Libelle"> N&deg;</span></td>
		<td width="05%" align="center"><span class="Libelle"> Num DAPP </span></td>
		<td width="07%" align="center"><span class="Libelle"> Exercice DAPP</span></td>
		<td width="08%" align="center"><span class="Libelle"> Code</span></td>
		<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
		<td width="34%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
		<td width="05%" align="center"><span class="Libelle"> UD </span></td>
		<td width="10%" align="center"><span class="Libelle"> Qt&eacute; comm</span></td>
	</tr>
 <?php $reqart="select * from dpetrd where dpcod =".$coddp." and dpexe=".$exedp;
	$curart= odbc_exec($cnx,$reqart );
	$const=array();
	while (odbc_fetch_row($curart))
	{
	$dapcod = odbc_result($curart,3);
	$dapexe = odbc_result($curart,4);
	$artcod = odbc_result($curart,5);
	$ud = odbc_result($curart,6);
	$qtecom = odbc_result($curart,8);
	$qtecom1=(int)($qtecom);
	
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
	}
	*/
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
		//$tail = odbc_result($curud,4);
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
	echo '<tr bgcolor="'.$bgcolor.'" ><td>'.$seq.'</td><td>'.$dapcod.'</td><td>'.$dapexe.'</td><td>';
	echo $artcod.'</td>';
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
	
	if ($ud==01) echo '<td>'.$udlib.'</td>';
	else echo '<td>'.$udlib.'-'.$udtail.'</td>';
	/*$reqqte="select qtecom from dapd where dapcod =".$dapcod." and dapexe=".$dapexe." and artcod=".$artcod;
	$curqte= odbc_exec($cnx,$reqqte );
	$row_Recordsetqte = odbc_fetch_row($curqte);
	if ( $row_Recordsetqte != null ) 
	{
		$artqte = odbc_result($curqte,1);
	}
	$artqte1=(int) ($artqte);
	echo '<td align="right">'.$artqte1.'</td>';*/
	echo '<td><input type="text" name="qte_'.$seq.'" size="8" value="'.$qtecom1.'" disabled="disabled"/></td>';
	echo '</tr>';
	$seq +=1;
	}
 ?>
 </table></fieldset></td></tr>
 <?php }
 
 if($nbfrs > 0)
 {
 ?>
 <tr><td>
<fieldset>
<legend>Fournisseurs consult&eacute;s : </legend>
 <table width="98%" align="center">
 <tr>
 <td width="02%" align="center"><span class="Libelle"> N&deg;</span></td>
 <td align="center"><span class="Libelle"> Code </span></td>
 <td align="center"><span class="Libelle"> Raison sociale </span></td>
 <td width="16%" align="center"><span class="Libelle">T&eacute;l&eacute;phone</span></td>
 <td width="16%" align="center"><span class="Libelle">Fax</span></td>
 <td align="center"><span class="Libelle"> Standad </span></td>
 <td align="center"><span class="Libelle"> Pli Ferm&eacute;e </span></td>
 </tr>
 <?php $reqfrs="select * from dpfrsetr where dpcod =".$coddp." and dpexe=".$exedp." order by frsnum";
$curfrs= odbc_exec($cnx,$reqfrs);
while (odbc_fetch_row($curfrs))
{
	$frcod = odbc_result($curfrs,3);
	$frnum = odbc_result($curfrs,4);
	$reqfrs1="select * from frs where frscod =".$frcod;
	$curfrs1= odbc_exec($cnx,$reqfrs1);

	$nomfr= odbc_result($curfrs1,2);
	$tel1 = odbc_result($curfrs1,5);
	$fax1 = odbc_result($curfrs1,6);
	// si offre re&ccedil;ue => impossible de imprimer de nouveau
	$reqnboff="select count(*) from offetre where dpcod =".$coddp." and dpexe = ".$exedp." and frscod=".$frcod;
	$curnboff= odbc_exec($cnx,$reqnboff);
	$nboff= odbc_result($curnboff,1);
 
$back_color = "#B5CDE6" ;                         
$back_color2 = "#CCCCCC" ;                         
//$bgcolor= "#CCCCCC" ;  

	$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;

	echo '<tr bgcolor="'.$bgcolor.'" ><td>'.$frnum.'</td><td>';
	echo $frcod.'</td><td>';
	echo $nomfr.'</td>';
	echo '<td>'.$tel1.'</td><td>'.$fax1.'</td>';
	if($nboff==0)
{
	echo '<td width="10%" align="center"><a href="edite_dp_etr.php?code='.$coddp.'&exedp='.$exedp.'&frs='.$frcod.'" target="_blank">Imprimer</a></td>';
	echo '<td width="10%" align="center"><a href="edite_dp_etr_pf.php?code='.$code.'&exedp='.$exedp.'&frs='.$frcod.'" target="_blank">Imprimer</a></td>';
}
	else
{	
	echo '<td width="10%" align="center">Imprimer</td>';
	echo '<td width="10%" align="center">Imprimer</td>';
}
	echo '</tr>';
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
	<td width="54"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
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