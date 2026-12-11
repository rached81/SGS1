<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
?>
<head>
<title>Ajout fournisseur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--

function JSAnnuler() { 
window.location = 'nouv_frs.php';
}
function JSRetour() { 
window.location = 'ges_frs.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcodefrs=$_POST['codfrs'];
	$frmcodetat=$_POST['etat'];
	$frmadr=$_POST['adr'];
	$frmnom1=$_POST['nomfrs'];
	$frmnom= str_replace("'", " ",$frmnom1);
	$frmcpost=$_POST['cpost'];
	if(empty($_POST['cpost'])) $frmcpost=0;
	$frmtel1=$_POST['tel'];
	$frmtel= str_replace("'", " ",$frmtel1);

	$frmfax1=$_POST['fax'];
	$frmfax= str_replace("'", " ",$frmfax1);

	$frmcont1=$_POST['cont'];
	$frmcont= str_replace("'", " ",$frmcont1);

	$frmger1=$_POST['ger'];
	$frmger= str_replace("'", " ",$frmger1);

	$frmnbtot=$_POST['nbtot'];
	$frmopecod=$_POST['nop'];
	$frmtype=$_POST['type'];
	$frmidfisc=$_POST['idfisc'];
	if(empty($_POST['idfisc'])) $frmidfisc=0;
	$frmclefisc=$_POST['clefisc'];	
	$frmicodtva=$_POST['codtva'];
	$frmcateg=$_POST['categ'];
	$frmnumetab=$_POST['numetab'];
	if(empty($_POST['numetab'])) $frmnumetab=0;
	$frmpays=$_POST['pays'];
	$frmemail=$_POST['email'];
	if (empty($frmcodetat)||empty($frmnom))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	//la cr&eacute;ation d'une op&eacute;ration de cr&eacute;ation
	$ope="insert into operat values (".$frmopecod.", '".$dateacc1."', 'FRS', '".$login."','a',".$_SESSION['exe'].")";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	//la cr&eacute;ation d'un fournisseur
	$reqins="insert into frs values(".$frmcodefrs.", '".$frmnom."' , '".$frmadr."',".$frmcpost.", '".$frmtel."' , '".$frmfax."' , '".$frmcont."' , '".$frmger."', ".$frmcodetat." , ".$frmopecod." , ".$_SESSION['exe']." , ".$frmtype." , ".$frmidfisc." , '".$frmclefisc."' , '".$frmicodtva."' , '".$frmcateg."', ".$frmnumetab." , '".$frmemail."', '".$frmpays."' )";
	//echo $reqins;
        
	$curins= odbc_exec($cnx,$reqins);
        
	//la cr&eacute;ation des domaine du fournisseur
	//$cpt=1;
	for($j=1;$j<=$frmnbtot;$j++)
	{ 
		$chekdom="checkbox".$j;
		isset($_POST[$chekdom]) ? $dom1 = $_POST[$chekdom] : $dom1 = '0';
		if($dom1 != '0')
		{
		$reqdom1="INSERT INTO frsdom values(".$frmcodefrs." , ".$dom1.")";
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
<form name="ajout" action="" method="post">
<table align="center" width="80%">
  <tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation fournisseur</p>
  </div> <p>&nbsp;</p></td>
</tr>
  <tr><td>
  <fieldset>
  <legend>Identit&eacute; : </legend>
  <table width="100%">
  <tr>
  <?php $reqfrs1="select max(frscod) from frs";
	//echo $reqfrs1;
	$curfrs1= odbc_exec($cnx,$reqfrs1);
	if (odbc_fetch_row($curfrs1) != null )     
	{
	$codfrs =odbc_result($curfrs1,1)+1;
	}
  ?>
   <td width="10%"><span class="Libelle">Code : </span></td>
   <td width="1%"><span class="rouge">*</span></td>
   <td colspan="6"><input type="text" name="codfrs1" value="<?php echo $codfrs;?>" disabled="disabled" size="10" maxlength="8"/></td>
   <input type="hidden" name="codfrs" value="<?php echo $codfrs;?>"/>
   <td width="6%"><span class="Libelle">Raison sociale  : </span></td>
   <td width="1%"><span class="rouge">*</span></td>
   <td width="24%"><input type="text" name="nomfrs" value="" size="30" maxlength="100"/></td>
  </tr>
  <tr>
    <td rowspan="2"><span class="Libelle">Matricule fiscal  : </span></td>
    <td rowspan="2">&nbsp;</td>
    <td width="9%" align="center">Identifiant  </td>
    <td width="3%" align="center">Cl&eacute;</td>
    <td width="6%" align="center">Code TVA </td>
    <td width="9%" align="center">Cat&eacute;gorie </td>
    <td width="12%" align="center">Num &eacute;tablissement </td>
    <td width="13%" rowspan="2">&nbsp;</td>
    <td rowspan="2"><span class="Libelle">Type :</span></td>
    <td rowspan="2"><span class="rouge">*</span></td>
    <td rowspan="2"><select name="type"/>
    <option> </option>
        <?php $reqtyp="select * from typachat where TACHACOD < 3 ";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
	$codtyp =odbc_result($curtyp,1);
	$nomtyp =odbc_result($curtyp,2);
	echo "<option value=\"{$codtyp}\">".$codtyp." - ".$nomtyp."</option>";			
	}
	?></td>
  </tr>
  <tr>
    <td height="27" align="center"><input type="text" name="idfisc" value="" size="10" maxlength="7" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    <td width="3%" align="center"><input type="text" name="clefisc" value="" size="2" maxlength="1"/></td>
    <td width="6%" align="center"><input type="text" name="codtva" value="" size="2" maxlength="1"/></td>
    <td width="9%" align="center"><input type="text" name="categ" value="" size="2" maxlength="1"/></td>
    <td width="12%" align="center"><input type="text" name="numetab" value="" size="4" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    </tr>
  
  <tr>
    <td><span class="Libelle">Adresse : </span></td>
    <td>&nbsp;</td>
    <td colspan="6"><input type="text" name="adr" value="" size="20"/></td>
    <td><span class="Libelle">Code postale: </span></td>
    <td>&nbsp;</td>
    <td><input type="text" name="cpost" value="" size="20" maxlength="4" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">T&eacute;l&eacute;phone : </span></td>
    <td>&nbsp;</td>
    <td colspan="6"><input type="text" name="tel" value="" size="20" maxlength="50"/></td>
    <td><span class="Libelle">Fax :</span></td>
    <td>&nbsp;</td>
    <td><input type="text" name="fax" value="" size="20" maxlength="50"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Contact</span></td>
    <td>&nbsp;</td>
    <td colspan="6"><input type="text" name="cont" value="" size="20" maxlength="50"/></td>
    <td><span class="Libelle">G&eacute;rant :</span></td>
    <td>&nbsp;</td>
    <td><input type="text" name="ger" value="" size="20" maxlength="50"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Etat :</span></td>
    <td><span class="rouge">*</span></td>
    <td colspan="6"><select name="etat"/>
        <option value=""> </option>
		<option value="01">01 - Actif </option>
		<option value="02">02 - En attente </option>
  	</td>
	
	<?php /*
	$reqeta="select * from ETAT";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
	$codet =odbc_result($cureta,1);
	$nomet =odbc_result($cureta,2);
	echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	 */ ?>   
    <td><span class="Libelle">Pays :</span></td>
    <td>&nbsp;</td>
    <td><input type="text" name="pays" value="" size="20" maxlength="50"/></td>
 </tr>
  <tr>
    <td><span class="Libelle">Email :</span></td>
    <td>&nbsp;</td>
    <td colspan="6"><input type="text" name="email" value="" size="30" maxlength="100"/></td>
    <td colspan="2">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
 </table>
  </fieldset></td>
 </tr>
 <tr><td>
 <fieldset>
 <legend>Domaines : </legend>
 <table width="100%">
  <tr><td></td>
  <td><span class="Libelle">Code</span></td>
  <td><span class="Libelle">Nom</span></td>
  </tr>
  <?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                   
	$bgcolor = $back_color2;
	$dd=1;
	$reqdom1="select * from domaine where etatcod =1"; 
	$curdom1= odbc_exec($cnx,$reqdom1);
	while (odbc_fetch_row($curdom1))     
	{
		$coddom =odbc_result($curdom1,1);
		$nomdom =odbc_result($curdom1,2);
		//$reqdom2="select count(*) from frsdom where domcod=".$coddom." and frsdom.frscod =".$cod; 
		//$curdom2= odbc_exec($cnx,$reqdom2);
		//$nbdom =odbc_result($curdom2,1);
		$checkbox="checkbox".$dd;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		//if ($nbdom==0)
  		//echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$coddom.'" id="'.$checkbox.'" /></td>';
		//else
		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$coddom.'" id="'.$checkbox.'"/></td>';
		echo '<td>'.$coddom.'</td>';
		echo '<td>'.$nomdom.'</td></tr>';
		$dd+=1;	
	}
	$nbtot=$dd-1;
	?>
   <input type="hidden" name="nbtot" value="<?php echo $nbtot;?>"/>
    <?php $reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"nop\" value=\"{$codop }\"/>";
	?>
   </table>
   </fieldset></td>
  </tr>
 <tr><td><span class="rouge">* </span><span class="rouge">Champs obligatoires</span></td></tr> 
  <tr>
  <td><table align="center">
   <tr>
   <td><input type="submit" name="envoyer" value="Envoyer"/></td>
   <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
   <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
   </tr>      
  </table></td>
  </tr>
<tr><td>
<p>&nbsp;</p>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>