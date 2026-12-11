<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
?>

<head>
<title>Mise a jour journal mvt</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function JSAnnuler(cod,exe) { 
window.location = "nouv_jou.php";
}
function JSRetour() { 
window.location = '../index1.php';
}
</script>
</head>
<?php //$codm=$_GET['cod'];
if(isset($_POST['envoyer'] ))
{
$login=$_SESSION['login'];
$frmcode1=$_POST['cod'];
$frmcode= str_replace("'", " ",$frmcode1);
//$frmexe=$_POST['exejou'];
$frmnom1=$_POST['nom'];
$frmnom= str_replace("'", " ",$frmnom1);
$frmtyp=$_POST['type'];
$frmnop=$_POST['nop'];
//$frmdatemaj=$_POST['datemaj'];
$frmclo=$_POST['clo'];
$frmdeb1=$_POST['d'];
$frmfin1=$_POST['d2'];
$frmdeb=substr($frmdeb1,6,4).substr($frmdeb1,3,2).substr($frmdeb1,0,2);
$frmfin=substr($frmfin1,6,4).substr($frmfin1,3,2).substr($frmfin1,0,2);
	if(empty($frmcode)||empty($frmnom))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	//la cr&eacute;ation d'une op&eacute;ration de cr&eacute;ation
	$ope="insert into operat values (".$frmnop.", '".$dateacc1."', 'jour', '".$login."','a',".$_SESSION['exe'].")";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	// la creation  du journal
	$reqin="insert into jour values ('".$frmcode."', '".$frmnom."' , '".$dateacc1."', ".$_SESSION['exe'].", ".$frmclo." , '".$frmdeb."' , '".$frmfin."', '".$frmtyp."' , ".$frmnop." , ".$_SESSION['exe'].")";
	
	//echo $reqin;
	$curreqin= odbc_exec($cnx,$reqin);
	?>
		<script language="javascript">
		window.location = 'ges_joue.php';
		</script>
	<?php }
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de journal de mouvement </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>	</td></tr>
<tr><td>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td>
	<table width="100%">
    <tr>
    <td width="14%"><span class="Libelle">Code : </span></td>
    <td width="43%">
    <input type="text" name="cod" value="" size="8" maxlength="10"/>
	</td>
    <td width="20%"><span class="Libelle">Exercice : </span></td>
    <td width="23%"><input type="text" name="exe" value="<?php echo $_SESSION['exe']; ?>" size="15" disabled="disabled"/></td>
	</tr>
    <tr>
    <td><span class="Libelle">Nom : </span></td>
    <td>
    <input type="text" name="nom" value="" size="30" maxlength="40"/></td>
	<td><span class="Libelle">Date cr&eacute;ation : </span></td>
	<td><input type="text" name="datcr" value="<?php echo $dateacc; ?>" size="15" disabled="disabled"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Type :</span></td>
      <td><select name="type"/>
      <option value="e" >Entr&eacute;e</option>
	  <option value="c" >Consommation</option>
	  <option value="t" >Transfert</option>				
	 </select></td>
      <td><span class="Libelle">Clotur&eacute; :</span></td>
      <td><select name="clo"/>
      	<option value="0">Ouvert</option>
		<option value="1">Clotur&eacute;</option>	
        </select>      </td>
    </tr>
    <tr>
      <td><span class="Libelle">Date d&eacute;but: </span></td>
      <td><input type="text" name="d" value="" size="15"/>
	  <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>	  </td>
      <td><span class="Libelle">Date fin: </span></td>
      <td><input type="text" name="d2" value="" size="15"/>
	  <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d2','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>	  </td>
    </tr>
	</table></td>
	</tr>
	</table>
</td></tr>
<tr>
<?php //code op&eacute;ration 
$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo '<input type="hidden" name="nop" value="'.$codop.'"/>';
?>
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