<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$cod=$_GET['cod'];
$req="select * from domaine where domcod =".$cod; 
$cur= odbc_exec($cnx,$req );
while (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	//$type =odbc_result($cur,3);
	$etat =odbc_result($cur,4);
	//$opecod =odbc_result($cur,10);
	//$opeexe =odbc_result($cur,11);
}

?>
<head>
<title>mise à jour des domaines</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function JSAnnuler() { 
var cod=document.maj.codfrs.value;
window.location = 'maj_dom.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_dom.php';
}

</script>
</head>
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcodetat=$_POST['etat'];
	$frmnom1=$_POST['nomdom'];
	$frmnom= str_replace("'", " ",$frmnom1);
	
//	$frmnbtot=$_POST['nbtot'];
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
		$requp="update domaine set domlib='".$frmnom."', etatcod=".$frmcodetat." where domcod=".$cod;
		//echo $requp;
		$curup= odbc_exec($cnx,$requp );
		
		
		?>
		<script language="javascript">
		window.location = 'ges_dom.php';
		</script>
		<?php }

}

?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise à jour des domaines </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="14%"><span class="Libelle">Code : </span></td>
    <td width="32%">
    <input type="text" name="coddom1" disabled="disabled" value="<?php echo $cod;?>" size="10"/></td>
	<input type="hidden" name="coddom" value="<?php echo $cod;?>"/>
    <td width="21%"><span class="Libelle">Nom  : </span></td>
    <td width="33%"><input type="text" name="nomdom" value="<?php echo trim($nom);?>" size="40" maxlength="40"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Etat :</span></td>
      <td><select name="etat"/>
      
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
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
	</table>
</fieldset></td></tr>
	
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