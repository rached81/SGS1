<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
?>
<head>
<title>Ajout Famille</title>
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
window.location = 'nouv_grp.php';
}
function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.gif">
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcod=$_POST['codfam'];
	$frmcodetat=$_POST['etat'];
	$frmnom=$_POST['nomfam'];
	if (empty($frmcodetat)||empty($frmcod)||empty($frmnom))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	// verification 
	$reqsel="select count(*) from famille where famcod =".$codfam;
	$ressel=odbc_exec($cnx,$reqsel);
	$nbgrp=odbc_result($ressel,1);
	if ($nbfam!=0)
	{
	?>
		<script language="JavaScript">
		alert("Code du Famille existante");
		</script>
	<?php }
	else
	{
	//la cr&eacute;ation d'une op&eacute;ration de cr&eacute;ation
	$ope="insert into operation values(".$frmopecod.",".$_SESSION['exe'].", '".$dateacc1."','".$login."', 'a','famille')";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	//la cr&eacute;ation d'un groupe
	$reqins="insert into famille values(".$frmcod.",'".$frmnom."', ".$frmcodetat.")";
	//echo $reqins;
	$curins= odbc_exec($cnx,$reqins);
	?>
	<script language="javascript">
	window.location = 'ges_grp.php';
	</script>
	<?php }
	}
}

?>
<form name="ajout" action="" method="post">
<table align="center" width="65%">
  <tr>
  	<td><div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation famille </p>
  </div><p>&nbsp;</p></td>
</tr>
  <tr><td>
  <fieldset>
  <legend>Identit&eacute; : </legend>
  <table width="100%">
  <tr>
   <td width="14%"><span class="Libelle">Code : </span></td>
   <td width="32%"><input type="text" name="codfam" value="" size="10" maxlength="8" /></td>
   <td width="21%"><span class="Libelle">Nom : </span></td>
   <td width="33%"><input type="text" name="nomfam" value="" size="20" maxlength="100"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Etat :</span></td>
    <td><select name="etat"/>
        <option > </option>
  	<?php $reqeta="select * from etat";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
	$codet =odbc_result($cureta,1);
	$nomet =odbc_result($cureta,2);
	echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	$reqopr="select max(opecod) from operation where opeexe=".$_SESSION['exe'];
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
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>