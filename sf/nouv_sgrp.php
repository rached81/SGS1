<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
?>
<head>
<title>Ajout Sous Famille</title>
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
window.location = 'nouv_sgrp.php';
}
function JSRetour() { 
window.location = 'ges_grp.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../../../../Program Files/EasyPHP1-8/www/stock/image conception/fond.gif">
<?php if(isset($_POST['envoyer']))
{
	$login=$_SESSION['login'];
	$frmgrp=$_POST['codgrp'];
	$frmcod=$_POST['codsgrp'];
	$frmcodetat=$_POST['etat'];
	$frmnom=$_POST['nomfrs'];
	$frmopecod=$_POST['nop'];

	if (empty($frmcodetat)||empty($frmnom)||empty($frmcod)||empty($frmgrp))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	// verification 
	$reqsel="SELECT count(*) FROM sousfam WHERE sfamcod=".$frmcod." and famcod=".$frmgrp;
	$ressel=odbc_exec($cnx,$reqsel);
	$nbgrp=odbc_result($ressel,1);
	if ($nbgrp!=0)
	{
	?>
		<script language="JavaScript">
		alert("Code du Sous famille existant");
		</script>
	<?php }
	else
	{
	//la cr&eacute;ation d'un sous groupe
	$reqins="insert into sousfam values(".$frmcod.",'".$frmnom."', ".$frmcodetat." , ".$frmgrp.")";
	//echo $reqins;
	$curins= odbc_exec($cnx,$reqins);
	?>
	<script language="javascript">
	window.location = 'ges_sgrp.php';
	</script>
	<?php }
	}
}

?>
<form name="ajout" action="" method="post">
<table align="center" width="65%">
  <tr>
  	<td><div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation Sous Famille</p>
  </div><p>&nbsp;</p></td>
</tr>
  <tr><td>
  <fieldset>
  <legend>Identit&eacute; : </legend>
  <table width="100%">
  <tr>
   <td width="25%"><span class="Libelle">Code Famille: </span></td>
   <td width="25%">
    <select name="codgrp">
     <option value=""></option>  
    <?php //	$numarticle=array();
	$req="select * from famille where etatcod = 1";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
		if ($codg==$grp)
		{
			
			echo "<option value=\"{$codg}\" selected=\"selected\">".$codg." - ".$nomg."</option>";
		}
		else
		echo "<option value=\"{$codg}\">".$codg." - ".$nomg."</option>";			
	}
	?>
   </select>       
   </td>
   <td width="25%"><span class="Libelle">Code Sous Famille:</span></td>
   <td width="25%"><input type="text" name="codsgrp" value="" size="10" maxlength="8" /></td>
  </tr>
  <tr>
    <td><span class="Libelle">Nom : </span></td>
    <td><input type="text" name="nomfrs" value="" size="20" maxlength="100"/></td>
    <td><span class="Libelle">Etat :</span></td>
    <td><select name="etat"/>
        <option value=""></option>
  	<?php $reqeta="select * from etat";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
	$codet =odbc_result($cureta,1);
	$nomet =odbc_result($cureta,2);
	echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	?>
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
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>