<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$datesys=date('d/m/Y');
$dateacc=date('d/m/Y');
$dateacc1 =date("Ymd");
$reqart="select * from artsf where asfcod =".$_GET['cod'];
$curart= odbc_exec($cnx,$reqart );
$codart= odbc_result($curart,1);
$artlib= odbc_result($curart,2);
$artnum= odbc_result($curart,3);
$pu= odbc_result($curart,4);
$dpu= odbc_result($curart,5);
$artdcr= odbc_result($curart,6);
$pump= odbc_result($curart,7);
$dpump= odbc_result($curart,8);
$ref= odbc_result($curart,9);
$artetat= odbc_result($curart,10);
$artud= odbc_result($curart,11);
$artdom= odbc_result($curart,12);
$artopecod= odbc_result($curart,13);
$artopeexe= odbc_result($curart,14);
$codfam= odbc_result($curart,15);
$codsfam= odbc_result($curart,16);

$selectopr="select count(*) from operation where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operation where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
	//echo $reqopr;
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	//date de dernière mise à jour
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
?>
<head>
<title>Mise a jour article </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
var cod=document.maj.codart.value;
window.location = 'maj_art.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_art.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="image conception/fond.gif">
<?php //$codart=$_GET['cod'];
if(isset($_POST['envoyer']))
{
$login=$_SESSION['login'];
$frmcodetat=$_POST['etat'];
//$frmcodtype=$_POST['type'];
$frmlib=$_POST['lib'];
$frmdate=$_POST['date'];
$frmnop=$_POST['nop'];
$frmopeexe=$_POST['opeexe'];
$frmud=$_POST['ud'];
$nbmag1=$_POST['nbmagtt'];
$frmdom=$_POST['dom'];
$frmnbv=$_POST['nbv'];
if (empty($login)||empty($frmcodetat)||empty($frmlib)||empty($frmud))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{
	//la mise à jour de l'op&eacute;ration 
	if($nbopr==0)
	$reqopr="insert into operation values(".$artopecod.",".$artopeexe.",'".$dateacc1."','".$login."', 'm','artsf')";
	else 
	$reqopr="update operation set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
	//echo $reqopr;
	$curop= odbc_exec($cnx,$reqopr);
	
	//la mise à jour de l'article
	$req="update artsf set etatcod=".$frmcodetat.",udcod=".$frmud.",asflib='".$frmlib."',domcod=".$frmdom.",asfpu=".$pu.",asfpump=".$pump." where asfcod =".$codart.",asfref=".$ref.",famcod=".$fam.",sfamcod=".$sfam;

	//echo $req;
	$cur= odbc_exec($cnx,$req );
	
	}
	
	//mise à jour des magasins consommateurs de l'article
		//suppression des magasins dejas existante
		$reqdel1="delete from artmag where asfcod=".$codart;
		//echo $reqdel1;
		$curdel1= odbc_exec($cnx,$reqdel1);
		
		//inserrer las nouveaux magasins
		$cpt=1;
		for($j=1;$j<=$nbmag1;$j++)
		{ 
			$chekmag="checkbox".$j;
			isset($_POST[$chekmag]) ? $mag1 = $_POST[$chekmag] : $mag1 = '0';
			if($mag1 != '0')
			{
			$reqmag1="insert into artmag values(".$codart." , ".$mag1." , ".$cpt.")";
			//echo $reqdom1;
			$curmag1= odbc_exec($cnx,$reqmag1);
			$cpt+=1;
			}		
		}
	if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="maj_art.php" class="van">essayer de nouveau</a>';
		}
	else
		{
		?>
		<script language="javascript">
		window.location = 'ges_art.php';
		</script>
		<?php }	
}			

?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
<p>Mise à jour d'article</p>
</div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="90%" align="center" >
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
<table width="100%">
  <tr>
    <td><span class="Libelle">Famille :</span> </td>
    <td>&nbsp;</td>
    <td><select name="fam" disabled="disabled"/>
    
        <option value=""/>  
        <?php $req="select * from famille where etatcod = 1";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codf =odbc_result($cur,1);
		$nomf =odbc_result($cur,2);
		if ($codf==$codf)
		{
		echo "<option value=\"{$codf}\" selected=\"selected\">".$codf." - ".$nomf."</option>";
		}
		else
		echo "<option value=\"{$codf}\">".$codf." - ".$nomf."</option>";			
	}
	?>    </td>
    <td><span class="Libelle">Sous Famille</span></td>
    <td>&nbsp;</td>
    <td width="24%"><select name="sfam" disabled="disabled"/>
        <option value=""/>  
        <?php $reqsgrp="select * from sousfam where famcod =".$codf; //." and sgrcpd=".$codsgr;
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$codsf =odbc_result($curs,1);
		$nomsf =odbc_result($curs,2);
		if($codsf==$codsf)
		echo "<option value=\"{$codsf}\" selected=\"selected\">".$codsf." - ".$nomsf."</option>";			
		else
		echo "<option value=\"{$codsf}\">".$codsf." - ".$nomsf."</option>";			
	}
	echo "</td>";	
	?>
        <input type="hidden" name="nop" value="<?php echo $artopecod; ?>"/>
        <input type="hidden" name="opeexe" value="<?php echo $artopeexe; ?>"/>    </tr>
  <tr>
    <td width="24%"><span class="Libelle">Num :</span></td>
    <td width="1%">&nbsp;</td>
    <td width="27%"><input name="numart" type="text" disabled="disabled" value="<?php echo $artnum;?>"/>
    <td><span class="Libelle">Code :</span></td>
    <td>&nbsp;</td>
    <td><input name="codart" type="text" disabled="disabled" value="<?php echo $codart;?>"/>    </tr>
  <tr>
    <td><span class="Libelle">D&eacute;signation :</span> </td>
    <td><span class="Style5">*</span></td>
    <td><input name="lib" type="text" value="<?php echo $artlib;?>"/ maxlength="40" width="200">
        <input type="hidden" name="date" value="<?php echo $dateacc;?>"/></td>
     <tr>
  	<td><span class="Libelle">Domaine :</span></td>
    <td>&nbsp;</td>
    <td><select name="dom"/>
	<?php $reqdom="select * from domaine where etatcod=1";
	$curdom= odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$coddom =odbc_result($curdom,1);
		$nomdom =odbc_result($curdom,2);
		if($coddom ==$artdom)
		echo "<option value=\"{$coddom}\" selected=\"selected\">".$coddom." - ".$nomdom."</option>";	
		else
		echo "<option value=\"{$coddom}\">".$coddom." - ".$nomdom."</option>";		
	}
	?>    </td></tr>
    </table>
</fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend>Gestion : </legend>
	<table width="100%">
  	<tr>
  	<td width="20%"><span class="Libelle">Etat :</span></td>
  	<td width="1%"><span class="Style5">*</span></td>
  	<td colspan="2"><select name="etat"/>
	    <option value=""> </option>
    <?php $reqeta="select * from etat";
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
  	<td width="20%"><span class="Libelle">Unit&eacute; de distribution :</span></td>
  	<td width="1%"><span class="Style5">*</span></td>
  	<td colspan="2"><select name="ud"/>
	<option value=""></option>
    <?php $requd="select * from ud";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,2);
		if($codud ==$artud)
		echo "<option value=\"{$codud}\" selected=\"selected\">".$codud." - ".$nomud."</option>";			
		else
		echo "<option value=\"{$codud}\">".$codud." - ".$nomud."</option>";			
	}
	?>	</td>
  	</tr>
	<tr><td width="30"><span class="Libelle">Prix unitaire : </span></td>
	<td><input name="pu" type="text" value="<?php echo $pu;?>"/ maxlength="40" width="200">
        <input type="hidden" name="pu" value="<?php echo $pu?>"/></td></tr>
 
	</table>
	</fieldset></td></tr>
	
	<tr><td>
	<fieldset>
	<legend>Magasins de stockage: </legend>
	<table width="100%">
  	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from magasin where etatcod = 1";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =odbc_result($curm,2);
		$reqmag2="select count(*) from artmag where asfcod =".$codart." and magcod=".$codma;
		$curmag2= odbc_exec($cnx,$reqmag2);
		$nbmag2 =odbc_result($curmag2,1);
		$checkbox="checkbox".$m;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		if($nbmag2==0)
  		echo '<td align="center"><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'"/></td>';
		else
		echo '<td align="center"><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'" checked="checked"/></td>';
		echo '<td>'.$codma.'</td>';
		echo '<td>'.$nomma.'</td></tr>';
		$m+=1;				
	}
	$nbmag=$m-1;
?>
<input type="hidden" name="nbmagtt" value="<?php echo $nbmag;?>"/>
	</table></fieldset></td></tr>
	 <tr><td><span class="Style5">* </span><span class="Style5">Champs obligatoires</span></td></tr> 

	<tr><td>
<table align="center">
<tr><td>
<table align="center">
<tr>
  <td><input type="submit" name="envoyer" value="Envoyer"/></td><td>&nbsp;</td>
  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td><td>&nbsp;</td>
  <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
</tr>
</table></td></tr></table>
</td></tr></table>
</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>