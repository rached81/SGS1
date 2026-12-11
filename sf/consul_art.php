<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$cnx = odbc_connect('stock','root','');
$cod=$_GET['cod'];
$datesys=date('d/m/Y');
$dateacc=date('d/m/Y');
$dateacc1 =date("Ymd");
$reqart ="select * from artsf where asfcod =".$cod;
$curart =odbc_exec($cnx,$reqart );
while (odbc_fetch_row($curart))     
{
$asfcod =odbc_result($curart,1);
$asflib =odbc_result($curart,2);
$ref =odbc_result($curart,9);
$asfnum =odbc_result($curart,3);
$asfpu =odbc_result($curart,4);
$asfdpu =odbc_result($curart,5);
$a=substr($asfdpu,0,4);
$m=substr($asfdpu,4,2);
$j=substr($asfdpu,6,2);
$asfdcr =odbc_result($curart,6);
$aaa=substr($asfdcr,0,4);
$mmm=substr($asfdcr,4,2);
$jjj=substr($asfdcr,6,2);
$asfpump =odbc_result($curart,7);
$asfdpump =odbc_result($curart,8);
$aa=substr($asfdpump,0,4);
$mm=substr($asfdpump,4,2);
$jj=substr($asfdpump,6,2);
$etatcod =odbc_result($curart,10);
$ud=odbc_result($curart,11);
$dom=odbc_result($curart,12);
$sousfam =odbc_result($curart,16);
$artfam =odbc_result($curart,15);
$artopecod =odbc_result($curart,13);
$artopeexe =odbc_result($curart,14);
//$nbmag =odbc_result($curart,14);
}
$selectopr ="select count(*) from operation where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
$curoper =odbc_exec($cnx,$selectopr);
$row_Recordnbopr =odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr == 0)
$datem = $dateacc;
else
{
	$selectopr1="select * from operation where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
		$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);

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

function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../../../../Program Files/EasyPHP1-8/www/stock/image conception/fond.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
<p>Consultation d'article</p>
</div> <p></p></td>
</tr>
<tr><td>
<table width="90%" align="center" >
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
<table width="104%">
  <tr>
    <td height="29"><option value=""/>
        <span class="Libelle">Famille :</span></td>
    <td width="26%"><select name="famille" disabled="disabled" />
    
        <?php $req="select * from famille where etatcod = 1 and famcod=".$artfam;
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$famcod =odbc_result($cur,1);
		$famdes =odbc_result($cur,2);
		$etatcod =odbc_result($cur,3);
		if ($famcod==$famcod)
		{
		echo "<option value=\"{$famcod}\" selected=\"selected\">".$famcod." - ".$famdes."</option>";
		}
		else
		echo "<option value=\"{$famcod}\">".$famcod." - ".$famdes."</option>";			
	}
	?>
    </td>
    <td width="22%"><option value=""/>
        <span class="Libelle">SousFamille :</span></td>
    <td width="29%"><select name="sousfam" disabled="disabled" />
    
        <?php $reqsgrp="select * from sousfam where sfamcod =".$sousfam; 
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$sfamcod =odbc_result($curs,1);
		$sfamdes =odbc_result($curs,2);
		if($sfamcod==$sousfam)
		echo "<option value=\"{$sfamcod}\" selected=\"selected\">".$sfamcod." - ".$sfamdes."</option>";			
		else
		echo "<option value=\"{$sfamcod}\">".$sfamcod." - ".$sfamdes."</option>";			
	}
	echo "</td>";	
	?>
        <input type="hidden" name="nop"  disabled="disabled" value="<?php echo $artopecod; ?>"/>
        <input type="hidden" name="opeexe" disabled="disabled" value="<?php echo $artopeexe; ?>"/></td>
    <td width="4%"><option value=""/>
    </tr>
  <tr>
    <td width="19%"><span class="Libelle">Num : </span></td>
    <td width="26%"><span class="Libelle">
      <input name="numart" type="text" disabled="disabled" value="<?php echo $asfnum;?>"/>
      </span>
    <td><span class="Libelle">Code :</span></td>
    <td><input name="codart" type="text" disabled="disabled" value="<?php echo $asfcod;?>"/>
    </tr>
  <tr>
    <td><span class="Libelle">Libell&eacute; :</span></td>
    <td><option value="">
      <input name="lib" type="text" disabled="disabled" value="<?php echo $asflib;?>"/ maxlength="40" width="200" >
      <input type="hidden" name="date" value="<?php echo $dateacc1;?>"/>
    </option></td>
    <td><span class="Libelle"> Date cr&eacute;ation: </span></td>
    <td width="29%"><input name="dcr" type="text" disabled="disabled"  value="<?php echo $jjj.'/'.$mmm.'/'.$aaa; ?>"/>
    </tr>
  <tr>
    <td height="37"><span class="Libelle">Domaine :
      <option></option>
    </span></td>
    <td><span class="Libelle">
      <select name="dom" disabled="disabled" />
      
      </span> <span class="Libelle">
        <?php $reqdom="select * from domaine where etatcod =1 and domcod=".$dom;
	$curdom= odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$domcod =odbc_result($curdom,1);
		$domnom =odbc_result($curdom,2);
		if($domcod==$domaine)
		echo "<option value=\"{$domcod}\" selected=\"selected\">".$domcod." - ".$domnom."</option>";	
		else
		echo "<option value=\"{$coddom}\">".$domcod." - ".$domnom."</option>";		
	}
	?>
      </span></td>
    <td><span class="Libelle">R&eacute;f&eacute;rence : </span></td>
    <td><input name="text" type="text" disabled="disabled" value="<?php echo $ref; ?>"></td>
  </tr>
</table>
<tr><td>
	<fieldset>
	<legend>Gestion : </legend>
	<table width="100%">
  	<tr>
  	<td width="20%"><span class="Libelle">Etat :</span></td>
  	<td width="27%"><select name="etat" disabled="disabled"/>
	    <option value=""> </option>
    <?php $reqeta="select * from etat where etatcod=".$etatcod;
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$etatcod =odbc_result($cureta,1);
		$etatlib =odbc_result($cureta,2);
		if($artetat ==$codet)
		echo "<option value=\"{$codet}\" selected=\"selected\">".$etatcod." - ".$etatlib."</option>";			
		else
		echo "<option value=\"{$codet}\">".$etatcod." - ".$etatlib."</option>";			
	}
	?>	</td>
  	<td width="23%"><span class="Libelle">Unit&eacute; de distribution :</span></td>
  	<td width="30%"><select name="ud" disabled="disabled"/>
	<option value=""></option>
    <?php $requd="select * from ud where udcod= 1";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,2);
		echo "<option value=\"{$codud}\" selected=\"selected\">".$codud." - ".$nomud."</option>";			
	}
	?>	</td>
  	</tr>
	  <tr><td><span class="Libelle"> Prix unitaire :</span></td>
	  <td width="27%"><input name="pu" type="text"  value="<?php echo $asfpu;?>" disabled="disabled"/></td>
	  <td><span class="Libelle"> Date du PU: </span></td>
	  <td width="30%"><input name="dpu" type="text" disabled="disabled"  value="<?php echo $j.'/'.$m.'/'.$a; ?>"/>
	  <input type="hidden" value="<?php echo $dpu;?>"></td></tr>
	  <tr><td><span class="Libelle"> PUMP :</span></td>
	  <td width="27%"><input name="pu" type="text"  value="<?php echo $asfpump;?>" disabled="disabled"/></td>
	  <td><span class="Libelle"> Date du PUMP: </span></td>
	  <td width="30%"><input name="dpu" type="text"  value="<?php echo $jj.'/'.$mm.'/'.$aa; ?>" disabled="disabled"/>
	  <input type="hidden" value="<?php echo $dpump;?>"></td></tr>
	</table>
	</fieldset></td></tr>
<table width="100%" height="45" align="left" >
  <tr>
    <td><fieldset>
      <legend>Magasins de stockage : </legend>
      <table width="100%">
        <?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from magasin where etatcod=1";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =odbc_result($curm,2);
		$reqmag2="select count(*) from artmag where asfcod =".$asfcod." and magcod=".$codma;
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
		echo '<td>'.$nomma.'</td></tr>';
		$m+=1;				
	}
	$nbmag=$m-1;
?>
        <input type="hidden" name="nbmagtt" value="<?php echo $nbmag;?>"/>
      </table>
    </fieldset></td>
  </tr>
</table>
<p><BR></p>
<table align="center">
  <tr>
    <td><table width="139" align="center">
      <tr>
        <td rowspan="2"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
        <td><div align="center"><a href="edite_art.php?cod=<?php echo $asfcod;?>" target="_blank">Imprimer</a></div></td>
      </tr>
      <tr>
        <td><div align="center"><a href="edite_art.php?cod=<?php echo $asfcod;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></div></td>
      </tr>
    </table></td>
  </tr>
</table>
<p>&nbsp;</p>
</form>
<p>&nbsp;</p>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>