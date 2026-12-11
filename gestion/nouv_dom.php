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
<title>Ajout article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'nouv_dom.php';
}
function JSRetour() { 
window.location = 'ges_dom.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcode=$_POST['coddom'];
	$frmcodetat=$_POST['etat'];
	$frmnom1=$_POST['nomdom'];
	$frmnom= str_replace("'", " ",$frmnom1);

	//$frmnbtot=$_POST['nbtot'];
	$frmopecod=$_POST['nop'];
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
	$ope="insert into operat values (".$frmopecod.", '".$dateacc1."', 'DOMAINE', '".$login."','a',".$_SESSION['exe'].")";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	//la cr&eacute;ation d'un fournisseur
	$reqins="insert into domaine values(".$frmcode.", '".$frmnom."' , '".$dateacc1."',".$frmcodetat.")";
	//echo $reqins;
	$curins= odbc_exec($cnx,$reqins);
	//la cr&eacute;ation des sous groupes du domaine
	//$cpt=1;
	
	?>
	<script language="javascript">
	window.location = 'ges_dom.php';
	</script>
	<?php }
}

?>
<form name="ajout" action="" method="post">
<table align="center" width="65%">
  <tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation domaine </p>
  </div> <p>&nbsp;</p></td>
</tr>
  <tr><td>
  <fieldset>
  <legend>Identit&eacute; : </legend>
  <table width="100%">
  <tr>
  <?php $reqdom1="select max(domcod) from domaine";
	//echo $reqfrs1;
	$curdom1= odbc_exec($cnx,$reqdom1);
	if (odbc_fetch_row($curdom1) != null )     
	{
	$coddom =odbc_result($curdom1,1)+1;
	}
  ?>
   <td width="14%"><span class="Libelle">Code : </span></td>
   <td width="32%"><input type="text" name="coddom1" value="<?php echo $coddom;?>" disabled="disabled" size="10" maxlength="8"/></td>
   <input type="hidden" name="coddom" value="<?php echo $coddom;?>"/>
   <td width="21%"><span class="Libelle">Nom  : </span></td>
   <td width="33%"><input type="text" name="nomdom" value="" size="40" maxlength="40"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Etat :</span></td>
    <td><select name="etat"/>
        <option value=""> </option>
		<option value="01">01 - Actif </option>
		<option value="02">02 - En attente </option>
  	<?php
	/*
	$reqeta="select * from ETAT";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
	$codet =odbc_result($cureta,1);
	$nomet =odbc_result($cureta,2);
	echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	*/
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"nop\" value=\"{$codop }\"/>";
	?>    </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
 </tr>
 </table>
  </fieldset></td>
 </tr>
 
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