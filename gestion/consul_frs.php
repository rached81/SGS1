<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$cod=$_REQUEST['cod'];
$req="select * from frs where frscod =".$cod; 
$cur= odbc_exec($cnx,$req );
while (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	$adrs =odbc_result($cur,3);
	$cpost =odbc_result($cur,4);
	$tel =odbc_result($cur,5);
	$fax =odbc_result($cur,6);
	$cont =odbc_result($cur,7);
	$ger =odbc_result($cur,8);
	$etat =odbc_result($cur,9);
	$opecod =odbc_result($cur,10);
	$opeexe =odbc_result($cur,11);
	$type =odbc_result($cur,12);
	$idfics =odbc_result($cur,13);
	$clefisc =odbc_result($cur,14);
	$codtva =odbc_result($cur,15);
	$categ =odbc_result($cur,16);
	$numetab =odbc_result($cur,17);
	$email =odbc_result($cur,18);
	$pays =odbc_result($cur,19);
}

?>
<head>
<title>Consultation fournisseur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function JSRetour() { 
window.location = 'ges_frs.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Consultation des fournisseurs </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="70%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="14%"><span class="Libelle">Code : </span></td>
    <td width="32%">
    <input type="text" name="codfrs1" disabled="disabled" value="<?php echo $cod;?>" size="10"/></td>
	<input type="hidden" name="codfrs" value="<?php echo $cod;?>"/>
    <td width="21%"><span class="Libelle">Raison sociale  : </span></td>
    <td width="33%"><input type="text" name="nomfrs" value="<?php echo $nom;?>" size="20" maxlength="100" disabled="disabled"/></td>
    </tr>
    <tr>
      <td width="14%"><span class="Libelle">Id fisc: </span></td>
     <td colspan="3"><table width="100%" border="1">
      <tr>
        <td width="27%"><strong> Identifiant : </strong><?php echo $idfics;?></td>
      <td width="10%"> <strong>Cl&eacute; : </strong><?php echo $clefisc;?></td>
      <td width="11%"><strong>TVA : </strong><?php echo $codtva;?></td>
      <td width="19%"><strong>Cat&eacute;gorie : </strong><?php echo $categ;?></td>
      <td width="33%"><strong>Num &eacute;tablissement : </strong><?php echo $numetab;?></td>
      </tr></table></td>    </tr>
    <tr>
      <td><span class="Libelle">Adresse : </span></td>
      <td><input type="text" name="adr" value="<?php echo $adrs;?>" size="20" disabled="disabled"/></td>
      <td><span class="Libelle">Code postale:</span></td>
      <td><input type="text" name="cpost" disabled="disabled" value="<?php echo $cpost;?>" size="20" maxlength="4" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">T&eacute;l&eacute;phone : </span></td>
      <td><input type="text" name="tel" value="<?php echo $tel;?>" size="20" maxlength="50" disabled="disabled"/></td>
    <td><span class="Libelle">Fax :</span></td>
	<td><input type="text" name="fax" value="<?php echo $fax;?>" size="20" maxlength="50" disabled="disabled"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Contact</span></td>
      <td><input type="text" name="cont" value="<?php echo $cont;?>" size="20" maxlength="50" disabled="disabled"/></td>
      <td><span class="Libelle">G&eacute;rant :</span></td>
      <td><input type="text" name="ger" value="<?php echo $ger;?>" size="20" maxlength="50" disabled="disabled"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Etat :</span></td>
      <td><select name="etat" disabled="disabled"/>
      
          <option value=""> </option>
          <?php $reqeta="select * from ETAT";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
	$codet =odbc_result($cureta,1);
	$nomet =odbc_result($cureta,2);
	if($codet==$etat)
	echo "<option value=\"{$codet}\" selected=\"selected\">".$codet." - ".$nomet."</option>";			
	else 
	echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	?>      </td>
      <td><span class="Libelle">Type :</span></td>
      <td><select name="type" disabled="disabled"/>
      
    <?php $reqtyp="select * from typachat where tachacod=".$type;
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
	$codtyp =odbc_result($curtyp,1);
	$nomtyp =odbc_result($curtyp,2);
	if($codtyp==$type)
	echo "<option value=\"{$codtyp}\" selected=\"selected\">".$codtyp." - ".$nomtyp."</option>";			
	else 
	echo "<option value=\"{$codtyp}\">".$codtyp." - ".$nomtyp."</option>";			
	}
	?>      </td>
    </tr>
    <tr>
      <td><span class="Libelle">Email :</span></td>
      <td><input type="text" name="email" value="<?php echo $email;?>" size="20" disabled="disabled"/></td>
      <td><span class="Libelle">Pays :</span></td>
      <td><input type="text" name="pays" value="<?php echo $pays;?>" size="20" disabled="disabled"/></td>
    </tr>
	</table>
</fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend>Domaines : </legend>
	<table width="100%">
	<tr><td></td><td><span class="Libelle">Code</span></td><td><span class="Libelle">Nom</span></td></tr>
	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                   
	$bgcolor = $back_color2;
	$dd=1;
	$reqdom1="select * from domaine where etatcod =1 order by domcod"; 
	$curdom1= odbc_exec($cnx,$reqdom1);
	while (odbc_fetch_row($curdom1))     
	{
		$coddom =odbc_result($curdom1,1);
		$nomdom =odbc_result($curdom1,2);
		$reqdom2="select count(*) from frsdom where domcod=".$coddom." and frsdom.frscod =".$cod; 
		$curdom2= odbc_exec($cnx,$reqdom2);
		$nbdom =odbc_result($curdom2,1);
		$checkbox="checkbox".$dd;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		if ($nbdom==0)
  		echo '<td><input type=checkbox name="'.$checkbox.'" disabled="disabled" value="'.$coddom.'" id="'.$checkbox.'" /></td>';
		else
		echo '<td><input type=checkbox name="'.$checkbox.'" disabled="disabled" value="'.$coddom.'" id="'.$checkbox.'" checked="checked"/></td>';
		echo '<td>'.$coddom.'</td>';
		echo '<td>'.$nomdom.'</td></tr>';
		$dd+=1;	
	}
	$nbtot=$dd-1;
	?>
	<input type="hidden" name="nbtot" value="<?php echo $nbtot;?>"/>
	</table></fieldset>
	</td></tr>
	<tr> <td><table align="center">
    <tr><td><table align="center">
          <tr>
           <td rowspan="2"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
           <td align="center"><a href="edite_frs.php?cod=<?php echo $cod;?>" target="_blank">Imprimer</a></td>
          </tr>
          <tr><td align="center"><a href="edite_frs.php?cod=<?php echo $cod;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td></tr>
      </table></td>
    </tr>
  </table></td>
</tr>
</table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>