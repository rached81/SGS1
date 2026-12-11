<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_GET['cod'];
$req="select * from const where constcod =".$cod; 
$cur= odbc_exec($cnx,$req );
while (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	$adrs =odbc_result($cur,3);
	//$cpost =odbc_result($cur,4);
	$tel =odbc_result($cur,4);
	$fax =odbc_result($cur,5);
	$typ =odbc_result($cur,8);
	$etat =odbc_result($cur,9);
	$opecod =odbc_result($cur,6);
	$opeexe =odbc_result($cur,7);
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
<title>mise à jour des constructeurs</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function JSAnnuler() { 
var cod=document.maj.codfrs.value;
window.location = 'maj_const.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_const.php';
}
</script>
</head>
<?php if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcodetat=$_POST['etat'];
	$frmadr=$_POST['adr'];
	$frmnom1=$_POST['nomfrs'];
	$frmnom= str_replace("'", " ",$frmnom1);
	$frmtel1=$_POST['tel'];
	$frmtel= str_replace("'", " ",$frmtel1);
	$frmfax1=$_POST['fax'];
	$frmfax= str_replace("'", " ",$frmfax1);
	$frmtyp=$_POST['type'];
	//$frmger=$_POST['ger'];
	if (empty($frmcodetat)||empty($frmnom)||empty($frmtyp))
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
	$reqopr="insert into operat values(".$opecod.", '".$dateacc1."','Const','".$login."', 'm',".$opeexe.")";
	else 
	$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $reqopr;
	$curop= odbc_exec($cnx,$reqopr);
		
		//la mise à jour du constructeur
		$requp="update const set constnom='".$frmnom."', constadr='".$frmadr."', consttel='".$frmtel."', constfax='".$frmfax."', etatcod=".$frmcodetat.", consttyp='".$frmtyp."' where constcod=".$cod;
		//echo $requp;
		$curup= odbc_exec($cnx,$requp );
		
		
			
	?>
		<script language="javascript">
		window.location = 'ges_const.php';
		</script>
		<?php }

}

?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Titre_bleu">
  <p>Mise à jour des constructeurs</p></div>
  <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="15%"><span class="Libelle">Code : </span></td>
    <td width="31%">
    <input type="text" name="codfrs1" disabled="disabled" value="<?php echo $cod;?>" size="10"/></td>
	<input type="hidden" name="codfrs" value="<?php echo $cod;?>"/>
    <td width="21%"><span class="Libelle">Nom : </span></td>
    <td width="33%"><input type="text" name="nomfrs" value="<?php echo trim($nom);?>" size="20" maxlength="100"/></td>
    </tr>
    <tr>
      <td width="15%"><span class="Libelle">Adresse : </span></td>
    <td><input type="text" name="adr" value="<?php echo trim($adrs);?>" size="20"/></td>
	<td><span class="Libelle">T&eacute;l&eacute;phone : </span></td>
	<td><input type="text" name="tel" value="<?php echo trim($tel);?>" size="20" maxlength="50"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Fax :</span></td>
      <td><input type="text" name="fax" value="<?php echo trim($fax);?>" size="20" maxlength="50"/></td>
    <td><span class="Libelle">Type:</span></td>
	<td><select name="type"/><option value=""></option>
	<?php if ($typ=='v')
	{
	echo '<option value="v" selected="selected" >Constructeur V&eacute;hicule</option>';
	echo '<option value="p">Fabriquant pièce</option>';
	}
	else
	{
	echo '<option value="v">Constructeur V&eacute;hicule</option>';
	echo '<option value="p" selected="selected" >Fabriquant pièce</option>';
	}
	?>
	</td>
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
		?>      
		</td>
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