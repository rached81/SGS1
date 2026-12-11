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
<title>Ajout constructeur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--

function JSAnnuler() { 
window.location = 'nouv_const.php';
}
function JSRetour() { 
window.location = 'ges_const.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$codcons=$_POST['codcons'];
	$frmcodetat=$_POST['etat'];
	$frmadr=$_POST['adr'];
	$frmnom1=$_POST['nomfrs'];
	$frmnom= str_replace("'", " ",$frmnom1);

	$frmtel1=$_POST['tel'];
	$frmtel= str_replace("'", " ",$frmtel1);

	$frmfax1=$_POST['fax'];
	$frmfax= str_replace("'", " ",$frmfax1);

	$frmtyp=$_POST['type'];
	$opecod=$_POST['nop'];
	if (empty($frmcodetat)||empty($frmnom)||empty($frmtyp))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	//la cr&eacute;ation d'une op&eacute;ration de cr&eacute;ation
	$ope="insert into operat values(".$opecod.", '".$dateacc1."','Const','".$login."', 'a',".$_SESSION['exe'].")";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	//la cr&eacute;ation d'un Constructeur
	$reqins="insert into const values(".$codcons.", '".$frmnom."' , '".$frmadr."' , '".$frmtel."' , '".$frmfax."', ".$opecod." , ".$_SESSION['exe'].", '".$frmtyp."', ".$frmcodetat.")";
	//echo $reqins;
	$curins= odbc_exec($cnx,$reqins);
	?>
	<script language="javascript">
	window.location = 'ges_const.php';
	</script>
	<?php }

}

?>
<form name="ajout" action="" method="post">
<table align="center" width="65%">
  <tr>
  	<td><div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation constructeur</p>
  </div><p>&nbsp;</p></td>
</tr>
  <tr><td>
  <fieldset>
  <legend>Identit&eacute; : </legend>
  <table width="100%">
  <tr>
  <?php $reqcons1="select max(constcod) from const";
	//echo $reqfrs1;
	$curcons1= odbc_exec($cnx,$reqcons1);
	if (odbc_fetch_row($curcons1) != null )     
	{
	$codcons =odbc_result($curcons1,1)+1;
	}
  ?>
   <td width="14%"><span class="Libelle">Code : </span></td>
   <td width="32%"><input type="text" name="cod" value="<?php echo $codcons;?>" disabled="disabled" size="10" maxlength="8"/></td>
   <input type="hidden" name="codcons" value="<?php echo $codcons;?>"/>
   <td width="21%"><span class="Libelle">Nom : </span></td>
   <td width="33%"><input type="text" name="nomfrs" value="" size="20" maxlength="100"/></td>
  </tr>
  <tr>
    <td width="14%"><span class="Libelle">Adresse : </span></td>
    <td><input type="text" name="adr" value="" size="20"/></td>
    <td><span class="Libelle">T&eacute;l&eacute;phone : </span></td>
    <td><input type="text" name="tel" value="" size="20" maxlength="50"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Fax :</span></td>
    <td><input type="text" name="fax" value="" size="20" maxlength="50"/></td>
    <td><span class="Libelle">Type :</span></td>
    <td><select name="type"/><option value=""></option>
	<option value="v">Constructeur V&eacute;hicule</option>
	<option value="p">Fabriquant pièce</option>
	</td>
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
	?>
    </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
 </tr>
 </table></fieldset></td>
 </tr>
  <tr><td><table align="center">
   <tr>
   <td><input type="submit" name="envoyer" value="Envoyer"/></td>
   <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
   <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
   </tr>      
  </table></td>
  </tr>
</table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>