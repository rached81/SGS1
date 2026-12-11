<?php @session_start();
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc=date('d/m/Y');
$dateacc1 =date("Ymd");
$cod=$_REQUEST['cod'];
$reqart="select * from art where ARTCOD =".$cod;
$curart= odbc_exec($cnx,$reqart );
$codart= odbc_result($curart,1);
$codgr= odbc_result($curart,10);
$codsgr= odbc_result($curart,9);
$arttyp= odbc_result($curart,3);
$artdcr= odbc_result($curart,25);
$typorg= odbc_result($curart,26);
$artlib= odbc_result($curart,24);
$artetat= odbc_result($curart,2);
$artsa= (int)odbc_result($curart,4);
$artss= (int)odbc_result($curart,5);
$artdl= odbc_result($curart,11);
$artds= odbc_result($curart,12);
$artud= odbc_result($curart,6);
$artmges= odbc_result($curart,8);
$artttva= odbc_result($curart,20);
$artexo= odbc_result($curart,7);
$artnum= odbc_result($curart,18);
$artopecod= odbc_result($curart,22);
$artopeexe= odbc_result($curart,23);
$artpuht= odbc_result($curart,13);
$artdatepuht= odbc_result($curart,14);
//$artlstmag= odbc_result($curart,27);
$dimen= odbc_result($curart,27);
$artdom= odbc_result($curart,28);
$artcmoy= (int)odbc_result($curart,29);
$artnbv= odbc_result($curart,30);
$artfodek= odbc_result($curart,31);
$selectopr="select count(*) from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
	//echo $reqopr;
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	//date de dernière mise à jour
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
//recherche des references de l'article
$tabref=array();
$reqfrs="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
//echo $reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs );
if(odbc_fetch_row($curfrs))     
{
	$tabref[1][1] =odbc_result($curfrs,1);
	$tabref[1][2] =odbc_result($curfrs,2);
	$tabref[1][3] =odbc_result($curfrs,3);
}
$reqfrs1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
$curfrs1= odbc_exec($cnx,$reqfrs1);
$i=2;
while(odbc_fetch_row($curfrs1))     
{
	$tabref[$i][1] =odbc_result($curfrs1,1);
	$tabref[$i][2] =odbc_result($curfrs1,2);
	$tabref[$i][3] =odbc_result($curfrs1,3);
	$i++;
}
$nbref=$i-1;
?>
<head>
<title>Mise a jour article </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation d'article</div></td></tr>
</table>
<!--<tr><td>-->
<table width="90%" align="center" >
<tr><td>
<fieldset><legend>Identit&eacute; :</legend>
<table width="100%">
  <tr>
    <td width="15%"><span class="Libelle">Groupe :</span></td>
<?php
$req="select * from grp where ETATCOD = 1 and GRPCOD=".$codgr;
$cur= odbc_exec($cnx,$req );
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
?>
    <td><?php echo $codg." - ".$nomg; ?></td>
    <td width="15%"><span class="Libelle">Sous groupe</span></td>
<?php 
$reqsgrp="select * from sgrp where grpcod =".$codgr." and SGRCOD=".$codsgr;
	$curs= odbc_exec($cnx,$reqsgrp );
		$cods =odbc_result($curs,1);
		$noms =odbc_result($curs,2);
?>
    <td width="30%"><?php echo $cods." - ".$noms; ?></td>
        
        <input type="hidden" name="nop" value="<?php echo $artopecod; ?>"/>
        <input type="hidden" name="opeexe" value="<?php echo $artopeexe; ?>"/></tr>
  <tr>
    <td><span class="Libelle">Num :</span></td>
    <td width="30%"><?php echo $artnum;?>
    <td><span class="Libelle">Code :</span></td>
    <td><?php echo $codart;?></tr>
  <tr>
    <td><span class="Libelle">D&eacute;signation :</span><input type="hidden" name="date" value="<?php echo $dateacc;?>"/></td>
    <td><?php echo trim($artlib);?></td>
    <td><span class="Libelle">Type :</span></td>
<?php
$reqtyp="select * from TYPART where TARCOD=".$arttyp;
$curtyp= odbc_exec($cnx,$reqtyp );
		$codty =odbc_result($curtyp,1);
		$nomty =odbc_result($curtyp,2);
?>
    <td><?php echo $codty." - ".$nomty; ?></td>
</tr>
<tr>
  	<td><span class="Libelle">Domaine :</span></td>
<?php
$reqdom="select * from domaine where etatcod=1 and DOMCOD=".$artdom;
	$curdom= odbc_exec($cnx,$reqdom );
		$coddom =odbc_result($curdom,1);
		$nomdom =htmlentities(odbc_result($curdom,2));
?>
    <td><?php echo $coddom." - ".$nomdom;?></td>
    <td><span class="Libelle">Nbr/V&eacute;hicule:</span></td>
    <td><?php echo $artnbv;?></td>
  </tr>
  <tr>
    <td><span class="Libelle">Organe/Kit/Pi&egrave;ce:</span></td>
    <td><select name="org" disabled="disabled"/>
      <option></option>
        <?php if ($typorg==1)
	  echo ' <option value="1" selected="selected" >Organe</option>';
	  else  echo ' <option value="1">Organe</option>';
	  if ($typorg==2)
	  echo ' <option value="2" selected="selected" >Kit</option>';
	  else  echo ' <option value="2">Kit</option>';
	  if ($typorg==3)
	  echo ' <option value="3" selected="selected" >Pi&egrave;ce</option>';
	  else  echo ' <option value="3">Pi&egrave;ce</option>';
	?>	</td>
    <td><span class="Libelle">Dimension :</span></td>
	<td><?php echo trim($dimen);?></td></tr>
	<?php //si l'article est du parcs => il existe un constructeur sinon => pas de constructeur
	if($grpparc==1)
	{
	?>
    <tr>
      <td><span class="Libelle">Constructeur v&eacute;hicule:</span></td>
      <td><input type="text" name="c" value="<?php echo $tabref[1][1]." - ".$tabref[1][2];?>" disabled="disabled"/>
        <input type="hidden" name="cons" value="<?php echo $tabref[1][1];?>"/>      </td>
      <td><span class="Libelle">R&eacute;f&eacute;rence constructeur :</span></td>
      <td><input name="refconst" type="text" value="<?php echo trim($tabref[1][3]);?>"/ maxlength="14" size="20" disabled="disabled"></td>
    </tr>
  <?php }
	//echo $nbref;
	if ($nbref > 1)
	{
	//echo 'oui';
		if ($nbref == 2)
		{
		?>
  <tr>
    <td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
    <td><?php echo $tabref[2][1]." - ".$tabref[2][2];?>
        <input type="hidden" name="fab1" value="<?php echo $tabref[2][1];?>"/>    </td>
    <td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    <td><?php echo trim($tabref[2][3]);?></td>
  </tr>
  <?php }
		else
		{
		?>
  <tr>
    <td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
    <td><?php echo $tabref[2][1]." - ".$tabref[2][2];?>
        <input type="hidden" name="fab1" value="<?php echo $tabref[2][1];?>"/>    </td>
    <td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    <td><?php echo trim($tabref[2][3]);?></td>
  </tr>
  <tr>
    <td><span class="Libelle">Fabriquant pi&egrave;ces  2:</span></td>
    <td><?php echo $tabref[3][1]." - ".$tabref[3][2];?>
        <input type="hidden" name="fab2" value="<?php echo $tabref[3][1];?>"/>    </td>
    <td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant  2: </span></td>
    <td><?php echo trim($tabref[3][3]);?></td>
  </tr>
	<?php }
	}
	?>
</table>
</fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend>Gestion : </legend>
	<table width="100%">
  	<tr>
  	<td width="22%"><span class="Libelle">Etat :</span></td>
  	<td width="22%"><select name="etat" disabled="disabled"/>
	    <option value=""> </option>
    <?php $reqeta="select * from ETAT";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$codet =odbc_result($cureta,1);
		$nomet =odbc_result($cureta,2);
		if($artetat ==$codet)
		echo "<option value=\"{$codet}\" selected=\"selected\">".$codet." - ".$nomet."</option>";			
		else
		echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	?>	</td>
  	<td width="25%"><span class="Libelle">Unit&eacute; de distribution :</span></td>
  	<td colspan="2"><select name="ud" disabled="disabled"/>
	<option value=""></option>
    <?php $requd="select * from UDIST";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =htmlentities(odbc_result($curud,7));
		if($codud ==$artud)
		echo "<option value=\"{$codud}\" selected=\"selected\">".$codud." - ".$nomud."</option>";			
		else
		echo "<option value=\"{$codud}\">".$codud." - ".$nomud."</option>";			
	}
	?>	</td>
  	</tr>
  	<tr>
    <td><span class="Libelle">Stock alerte :</span></td>
  	<td><input name="sa" type="text" value="<?php echo $artsa;?>" disabled="disabled" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	<td><span class="Libelle">Delais de livraison :</span> </td>
  	<td width="17%"><input name="dl" type="text" value="<?php echo $artdl;?>" disabled="disabled" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td width="14%"><span class="Libelle"> : Jours </span></td>
  	</tr>
  	<tr>
    <td><span class="Libelle">Stock de securit&eacute; :</span></td>
  	<td><input name="ss" type="text" value="<?php echo $artss;?>" disabled="disabled" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	<td><span class="Libelle">Delais de securit&eacute; :</span> </td>
  	<td><input name="ds" type="text" value="<?php echo $artds;?>" disabled="disabled" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">: Jours </span></td>
  	</tr>
  	<tr>
  	<td><span class="Libelle">Consommation moyenne mensuelle:</span></td>
  	<td><input name="cmoy" type="text" value="<?php echo $artcmoy;?>" disabled="disabled" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	<td><span class="Libelle">Mode de gestion :</span></td>
  	<td colspan="2"><select name="mges" disabled="disabled"/>
	<option value=""> </option>
    <?php $reqmges="select * from MODGES";
	$curmges= odbc_exec($cnx,$reqmges );
	while (odbc_fetch_row($curmges))     
	{
		$codmges =odbc_result($curmges,1);
		$nommges =odbc_result($curmges,2);
		if($codmges ==$artmges)
		echo "<option value=\"{$codmges}\" selected=\"selected\">".$codmges." - ".$nommges."</option>";			
		else
		echo "<option value=\"{$codmges}\">".$codmges." - ".$nommges."</option>";			
	}
	?>	</td>
  	</tr>
  	<tr>
  	  <td><span class="Libelle">Exon&eacute;r&eacute; T.V.A  :</span></td>
  	  <td><select name="exo" disabled="disabled">
        <?php if($artexo==1)
	  {
	  ?>
        <option value="01" selected="selected">Non</option>
       <?php }
	  else
	  {	  
	 ?>
        <option value="02" selected="selected">Oui</option>
      <?php }
	 ?>
      </select></td>
  	  <td><span class="Libelle">Fodek :</span></td>
  	  <td colspan="2"><select name="select" disabled="disabled">
        <?php if($artfodek==1)
	  {
	  ?>
        <option value="01" selected="selected">Non</option>
        <?php }
	  else
	  {	  
	 ?>
        <option value="02" selected="selected">Oui</option>
        <?php }
	 ?>
      </select></td>
	  </tr>
  	
	</table>
	</fieldset></td></tr>
	<?php //si l'article est du parcs => il existe kit/organe sinon => pas de kit/ organe
if($grpparc==1)
{
	$nbparc1=1;
	$nbkit1=1;
	//$nbkit=0;
	$back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                   
	$bgcolor = $back_color2;
	$reqk="select count(*) from orgkit where kitcod =".$codart;
	$curk= odbc_exec($cnx,$reqk );
	$nbkit=odbc_result($curk,1);
	if ($nbkit!=0)
	{
	?>
	<tr><td>
	<fieldset>
	<legend>Renvoi Organe / Kit / Pièce</legend>
	<table width="100%" align="left">
	<tr>
	<td width="14%" align="center"><span class="Libelle">Num</span></td>
	<td width="17%" align="center"><span class="Libelle">Code</span></td>
	<td width="69%" align="center"><div align="left"><span class="Libelle">D&eacute;signation</span></div></td>
	</tr>
	<?php //$tabkit=split(';',$artkit);
	$reqk1="select orgkit.orgcod, orgkit.kitnum, art.artlib from orgkit, art where kitcod =".$codart." and art.artcod=orgkit.orgcod order by orgkit.kitnum";
	//echo $reqk1;
	$curk1= odbc_exec($cnx,$reqk1);
	while (odbc_fetch_row($curk1))     
	{
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$codorg1 =odbc_result($curk1,1);
		$norg1 =odbc_result($curk1,2);
		$liborg1 =odbc_result($curk1,3);
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td>'.$norg1.'</td><td>'.$codorg1.'</td><td>'.$liborg1.'</td></tr>';
	}
	?>
  	</table></fieldset></td></tr>
	<?php }
	if ($nbkit < 10)
	{//nb max de kit ou organe ou pièces de l'article est 10
	$nbkit1=$nbkit+1;
	?>
	
	<?php }
	$reqp="select count(*) from artparc where artcod =".$codart;
	$curp= odbc_exec($cnx,$reqp );
	$nbpa=odbc_result($curp,1);
	if ($nbpa>0)
	{
	?>
	<tr><td>
	<fieldset>
	<legend>Autres parcs </legend>
	<table width="100%" align="left">
	<tr>
	<td width="14%" align="center"><span class="Libelle">Num parc</span></td>
	<td width="17%" align="center"><span class="Libelle">Code parc</span></td>
	<td width="69%" align="center"><div align="left"><span class="Libelle">D&eacute;signation parc</span></div></td>
	</tr>
	<?php $reqp1="select artparc.grpcod, artparc.numparc, grp.grplib from grp, artparc where grp.ETATCOD = 1 and artparc.grpcod=grp.grpcod and artparc.artcod=".$codart;
	$curp1= odbc_exec($cnx,$reqp1);
	while (odbc_fetch_row($curp1))     
	{
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$codparc1 =odbc_result($curp1,1);
		$nparc1 =odbc_result($curp1,2);
		$libparc1 =odbc_result($curp1,3);
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td>'.$nparc1.'</td><td>'.$codparc1.'</td><td>'.$libparc1.'</td></tr>';
	}
	
	?>
	</table></fieldset></td></tr>
	<?php }
	$nbparc1=$nbpa+1;
	?>
	
<?php }
?>
	<tr><td>
	<fieldset>
	<legend>Magasins de stockage : </legend>
	<table width="100%">
  	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from mag where ETATCOD = 1";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =odbc_result($curm,2);
		$reqmag2="select count(*) from artmag where artcod =".$codart." and magcod=".$codma;
		$curmag2= odbc_exec($cnx,$reqmag2);
		$nbmag2 =odbc_result($curmag2,1);
		$checkbox="checkbox".$m;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		if($nbmag2==0)
  		echo '<td align="center"><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'" disabled="disabled"/></td>';
		else
		echo '<td align="center"><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'" disabled="disabled" checked="checked"/></td>';
		echo '<td>'.$codma.'</td>';
		echo '<td>'.htmlentities($nomma).'</td></tr>';
		$m+=1;				
	}
	$nbmag=$m-1;
?>
<input type="hidden" name="nbmagtt" value="<?php echo $nbmag;?>"/>
	</table></fieldset></td></tr>
	<tr><td>
<table align="center">
<tr><td>
<table align="center">
<tr>
  <td rowspan="2"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
  <td><div align="center"><a href="edite_art.php?cod=<?php echo $codart;?>" target="_blank">Imprimer</a></div></td>
</tr>
<tr>
  <td><div align="center"><a href="edite_art.php?cod=<?php echo $codart;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></div></td>
</tr>
</table></td></tr></table>
</td></tr></table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>