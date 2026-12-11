<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_GET['cod'];
$grp=$_REQUEST['grp'];
$req="select * from sgrp where sgrcod =".$cod." and grpcod=".$grp; 
$cur= odbc_exec($cnx,$req );
while (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	$etat =odbc_result($cur,4);
	$opecod =odbc_result($cur,5);
	$opeexe =odbc_result($cur,6);
	$selectopr="select count(*) from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc;
	else
	{
		$selectopr1="select * from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
		//echo $reqopr;
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		//date de dernière mise à jour
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
	}
?>
<head>
<title>mise à jour sous groupe</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function JSAnnuler() { 
var cod=document.maj.codsgrp.value;
window.location = 'maj_sgrp.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_sgrp.php';
}
</script>
</head>
<?php if(isset($_POST['envoyer']))
{
	$login=$_SESSION['login'];
	$frmcodetat=$_POST['etat'];
	$frmnom1=$_POST['nomsgrp'];
	$frmnom= str_replace("'", " ",$frmnom1);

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
	if($nbopr==0)
	$reqopr="insert into operat values(".$opecod.", '".$dateacc1."','SGRP','".$login."', 'm',".$opeexe.")";
	else 
	$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $reqopr;
	$curop= odbc_exec($cnx,$reqopr);
		
		//la mise à jour du sous groupe
		$requp="update sgrp set sgrlib='".$frmnom."', etatcod=".$frmcodetat." where sgrcod=".$cod." and grpcod=".$grp;
		//echo $requp;
		$curup= odbc_exec($cnx,$requp );
	?>
		<script language="javascript">
		window.location = 'ges_sgrp.php';
		</script>
		<?php }

}

?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Titre_bleu">
  <p>Mise à jour des sous groupes</p></div>
  <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="23%"><span class="Libelle">Code groupe: </span></td>
    <td width="31%">
	<?php 
	$reqgrp="select * from grp where grpcod=".$grp;
	$curgrp=odbc_exec($cnx,$reqgrp);
	?>
    <input type="text" name="grp1" disabled="disabled" value="<?php echo $grp;?>" size="10"/></td>
	<td><span class="Libelle">Code sous groupe: </span></td>
	<td><input type="text" name="sgrp1" disabled="disabled" value="<?php echo $cod;?>" size="10"/></td>
	<input type="hidden" name="codsgrp" value="<?php echo $cod;?>"/>
    </tr>
    <tr>
      <td><span class="Libelle">Nom : </span></td>
      <td><input type="text" name="nomsgrp" value="<?php echo trim($nom);?>" size="30" maxlength="100"/></td>
      <td><span class="Libelle">Etat :</span></td>
      <td><select name="etat"/>
      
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