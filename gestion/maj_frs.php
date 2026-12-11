<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$cod=$_GET['cod'];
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
<title>mise à jour frs</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function JSAnnuler() { 
var cod=document.maj.codfrs.value;
window.location = 'maj_frs.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_frs.php';
}

</script>
</head>
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcodetat=$_POST['etat'];
	$frmcodtype=$_POST['type'];
	$frmadr=$_POST['adr'];
	$frmnom1=$_POST['nomfrs'];
	$frmnom= str_replace("'", " ",$frmnom1);

	$frmcpost=$_POST['cpost'];
	if($frmcpost==null) $frmcpost=0;
	//echo $frmcpost;
	$frmtel1=$_POST['tel'];
	$frmtel= str_replace("'", " ",$frmtel1);

	$frmfax1=$_POST['fax'];
	$frmfax= str_replace("'", " ",$frmfax1);

	$frmcont1=$_POST['cont'];
	$frmcont= str_replace("'", " ",$frmcont1);

	$frmger1=$_POST['ger'];
	$frmger= str_replace("'", " ",$frmger1);

	$frmnbtot=$_POST['nbtot'];
	$frmidfisc=$_POST['idfisc'];
	if(empty($_POST['idfisc'])) $frmidfisc=0;
	$frmclefisc=$_POST['clefisc'];	
	$frmicodtva=$_POST['codtva'];
	$frmcateg=$_POST['categ'];
	$frmnumetab=$_POST['numetab'];
	if(empty($_POST['numetab'])) $frmnumetab=0;
	$frmemail=$_POST['email'];
	$frmpays=$_POST['pays'];
	if (empty($frmcodetat)||empty($frmnom))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
		//la mise à jour de l'op&eacute;ration 
		
		//la mise à jour du fournisseur
		$requp="update frs set frsnom='".$frmnom."', frsadr='".$frmadr."',frscpost=".$frmcpost.", frstel='".$frmtel."', frsfax='".$frmfax."', frscont='".$frmcont."',frsger='".$frmger."', etatcod=".$frmcodetat.", tachacod=".$frmcodtype.", FRIDFISC=".$frmidfisc." , FRCLEFISC='".$frmclefisc."' , FRCODTVA='".$frmicodtva."' , FRSCATEG='".$frmcateg."' , FRNUMETAB=".$frmnumetab." , FRSEMAIL='".$frmemail."' , FRSPAYS='".$frmpays."' where frscod=".$cod;
		//echo $requp;
		$curup= odbc_exec($cnx,$requp );
		
		//la mise à jour des domaine du fournisseur
		//la suppression des domaines ancients:
		$reqdel1="delete from frsdom where frscod=".$cod;
		//echo $reqdel1;
		$curdel1= odbc_exec($cnx,$reqdel1);
		
		//$cpt=1;
		for($j=1;$j<=$frmnbtot;$j++)
		{ 
			$chekdom="checkbox".$j;
			isset($_POST[$chekdom]) ? $dom1 = $_POST[$chekdom] : $dom1 = '0';
			if($dom1 != '0')
			{
			$reqdom1="INSERT INTO frsdom values(".$cod." , ".$dom1.")";
			//echo $reqdom1;
			$curdom1= odbc_exec($cnx,$reqdom1);
			//$cpt+=1;
			}		
		}
		?>
		<script language="javascript">
		window.location = 'ges_frs.php';
		</script>
		<?php }

}

?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise à jour des fournisseurs </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="11%"><span class="Libelle">Code : </span></td>
    <td colspan="6">
    <input type="text" name="codfrs1" disabled="disabled" value="<?php echo $cod;?>" size="10"/></td>
	<input type="hidden" name="codfrs" value="<?php echo $cod;?>"/>
    <td width="18%"><span class="Libelle">Raison sociale  : </span></td>
    <td width="24%"><input type="text" name="nomfrs" value="<?php echo trim($nom);?>" size="30" maxlength="100"/></td>
    </tr>
    <tr>
      <td width="11%" rowspan="2"><span class="Libelle">Matricule fiscal  : </span></td>
      <td width="11%" align="center">Identifiant</td>
      <td width="4%" align="center">Cl&eacute;</td>
      <td width="8%" align="center">Code TVA </td>
      <td width="9%" align="center">Cat&eacute;gorie </td>
      <td colspan="2" align="center">Num &eacute;tablissement        </td>
      <td rowspan="2"><span class="Libelle">Type :</span></td>
      <td rowspan="2"><select name="type"/>
      
        <?php $reqtyp="select * from typachat where TACHACOD < 3 ";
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
	?></td>
      </tr>
    <tr>
      <td height="27" align="center"><input type="text" name="idfisc" value="<?php echo $idfics;?>" size="10" maxlength="7" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
      <td align="center"><input type="text" name="clefisc" value="<?php echo $clefisc;?>" size="2" maxlength="1"/></td>
      <td align="center"><input type="text" name="codtva" value="<?php echo $codtva;?>" size="2" maxlength="1"/></td>
      <td align="center"><input type="text" name="categ" value="<?php echo $categ;?>" size="2" maxlength="1"/></td>
      <td colspan="2" align="center"><input type="text" name="numetab" value="<?php echo $numetab;?>" size="4" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Adresse : </span></td>
      <td colspan="6"><input type="text" name="adr" value="<?php echo trim($adrs);?>" size="20"/></td>
      <td><span class="Libelle">Code postale: </span></td>
      <td><input type="text" name="cpost" value="<?php echo $cpost;?>" size="20" maxlength="4" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">T&eacute;l&eacute;phone : </span></td>
      <td colspan="6"><input type="text" name="tel" value="<?php echo trim($tel);?>" size="20" maxlength="50"/></td>
      <td><span class="Libelle">Fax :</span></td>
      <td><input type="text" name="fax" value="<?php echo trim($fax);?>" size="20" maxlength="50"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Contact</span></td>
      <td colspan="6"><input type="text" name="cont" value="<?php echo trim($cont);?>" size="20" maxlength="50"/></td>
      <td><span class="Libelle">G&eacute;rant :</span></td>
      <td><input type="text" name="ger" value="<?php echo trim($ger);?>" size="20" maxlength="50"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Etat :</span></td>
      <td colspan="6"><select name="etat"/>
      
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
      <td><span class="Libelle">Pays :</span></td>
      <td><input type="text" name="pays" value="<?php echo trim($pays);?>" size="20" maxlength="20"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Email :</span></td>
      <td colspan="6"><input type="text" name="email" value="<?php echo trim($email);?>" size="20" maxlength="50"/></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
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
  		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$coddom.'" id="'.$checkbox.'" /></td>';
		else
		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$coddom.'" id="'.$checkbox.'" checked="checked"/></td>';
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
            <td><input type="submit" name="envoyer" value="Envoyer"/></td>
            <td>&nbsp;</td>
            <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
            <td>&nbsp;</td>
            <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
          </tr>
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