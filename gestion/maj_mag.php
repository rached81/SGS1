<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_REQUEST['cod'];
$req="select * from mag where MAGCOD =".$cod; 
$cur= odbc_exec($cnx,$req );
if (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	$datcr =odbc_result($cur,3);
	$tmag =odbc_result($cur,6);
	$etat =odbc_result($cur,7);
	$opecod =odbc_result($cur,4);
	$opeexe =odbc_result($cur,5);
	$aa=substr($datcr,0,4);
	$mm=substr($datcr,4,2);
	$jj=substr($datcr,6,2);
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
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
}
?>

<head>
<title>Mise à jour des magasins</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function JSAnnuler() { 
var cod=document.maj.codem.value;
window.location = 'maj_mag.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_mag.php';
}

</script>
</head>
<?php //$codm=$_GET['cod'];
if(isset($_POST['envoyer']))
{
$login=$_SESSION['login'];
$frmcodetat=$_POST['etat'];
$frmnomag1=$_POST['nomag'];
$frmnomag= str_replace("'", " ",$frmnomag1);

$frmtyp=$_POST['type'];
if (empty($frmcodetat)||empty($frmnomag)||empty($frmtyp))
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
	$reqopr="insert into operat values(".$opecod.", '".$dateacc1."','Mag','".$login."', 'm',".$opeexe.")";
	else 
	$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $reqopr;
	$curop= odbc_exec($cnx,$reqopr);
	
	// la mise à jour du magasin
	$requp="update mag set maglib='".$frmnomag."', tmagcod=".$frmtyp.", etatcod=".$frmcodetat." where magcod=".$cod;
	$currequp= odbc_exec($cnx,$requp);
	?>
	<script language="javascript">
	window.location = 'ges_mag.php';
	</script>
	<?php }
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise à jour des magasins</p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="70%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>	</td></tr>
<tr><td>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td>
	<table width="100%">
    <tr>
    <td width="10%"><span class="Libelle">Code : </span></td>
    <td width="54%">
    <input type="text" name="codmag" disabled="disabled" value="<?php echo $cod;?>" size="8"/>
	<input type="hidden" name="codem" value="<?php echo $cod;?>"/>
	</td>
    <td width="18%"><span class="Libelle">Date CR : </span></td>
    <td width="18%"><input type="text" name="datcr" value="<?php echo $jj.'/'.$mm.'/'.$aa; ?>" size="15" disabled="disabled"/> </td>
    </tr>
    <tr>
    <td><span class="Libelle">Nom : </span></td>
    <td>
    <input type="text" name="nomag" value="<?php echo trim($nom);?>" size="40" maxlength="40"/></td>
	<td><span class="Libelle">Date MAJ : </span></td><td><input type="text" name="datcr2" value="<?php echo $datem; ?>" size="15" disabled="disabled"/></td>
    </tr>
    <tr>
    <td width="10%"><span class="Libelle">Etat :</span></td>
    <td width="54%">
    <select name="etat"/><option value=""> </option>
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
?>   	</td>
	<td><span class="Libelle">Type :</span></td><td><select name="type"/>
	  
	<?php $reqtma="select * from typmag";
	$curtma= odbc_exec($cnx,$reqtma );
	while (odbc_fetch_row($curtma))     
	{
		$codtma =odbc_result($curtma,1);
		$nomtma =odbc_result($curtma,2);
		if($codtma==$tmag)
		echo "<option value=\"{$codtma}\" selected=\"selected\">".$codtma." - ".$nomtma."</option>";			
		else 
		echo "<option value=\"{$codtma}\">".$codtma." - ".$nomtma."</option>";			
	}
?></td>
    </tr>
	</table></td>
	</tr>
	</table>
</td></tr>
<tr>
  <td><table align="center">
    <tr>
      <td><table align="center">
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