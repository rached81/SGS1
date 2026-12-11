<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
?>
<head>
<title>Ajout Groupe</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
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
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<?php if(isset($_POST['envoyer']))
{
	$login=$_SESSION['login'];
	$frmcod=$_POST['codgrp'];
	$frmcodetat=$_POST['etat'];
	$frmnom1=$_POST['nomfrs'];
	$frmnom= str_replace("'", " ",$frmnom1);

	$frmtype=$_POST['type'];
	$frmopecod=$_POST['nop'];

	if (empty($frmcodetat)||empty($frmnom)||empty($frmcod))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	// verification 
	$reqsel="SELECT count(*) FROM grp WHERE grpcod=".$frmcod;
	$ressel=odbc_exec($cnx,$reqsel);
	$nbgrp=odbc_result($ressel,1);
	if ($nbgrp!=0)
	{
	?>
		<script language="JavaScript">
		alert("Code du Groupe existant");
		</script>
	<?php }
	else
	{
	//la cr&eacute;ation d'une op&eacute;ration de cr&eacute;ation
	$ope="insert into operat values(".$frmopecod.", '".$dateacc1."','grp','".$login."', 'a',".$_SESSION['exe'].")";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	//la cr&eacute;ation d'un groupe
	$reqins="insert into grp values(".$frmcod.",'".$frmnom."' , '".$dateacc1."',".$frmopecod." , ".$frmcodetat." , ".$_SESSION['exe']." , ".$frmtype.")";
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
  <p>Cr&eacute;ation Groupe</p>
  </div><p>&nbsp;</p></td>
</tr>
  <tr><td>
  <fieldset>
  <legend>Identit&eacute; : </legend>
  <table width="100%">
  <tr>
   <td width="14%"><span class="Libelle">Code : </span></td>
   <td width="32%"><input type="text" name="codgrp" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
   <td width="21%"><span class="Libelle">Nom : </span></td>
   <td width="33%"><input type="text" name="nomfrs" value="" size="30" maxlength="40"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Etat :</span></td>
    <td><select name="etat"/>
        <option value="01">01 - Actif </option>
		<option value="02">02 - En attente </option>
  	<?php $reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"nop\" value=\"{$codop }\"/>";
	?>
    </td>
    <td><span class="Libelle">Type : </span></td>
    <td><select name="type"/><option value="0"></option>
	<option value="1">Parcs</option>
	<option value="0">Nom parcs</option>
    </td>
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