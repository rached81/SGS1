<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$cnx = odbc_connect('stock','root','');
$dateacc=date("d/m/Y");
$bedcr =date("Ymd");
?>
<head>
<title>nouveau be_sf</title>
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
window.location = 'nouv_be_sf.php';
}
function JSRetour() { 
window.location = 'ges_be_sf.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/fond.png">
<?php if(isset($_POST['envoyer'] ))
{
$login=$_SESSION['login'];
$frmbecod=$_POST['becod'];
$frmbeexe=$_POST['beexe'];
$frmjrtyp=$_POST['jrtyp'];
$frmetat=$_POST['etat'];

if (empty($frmjrcod)||empty($frmjrlib)||empty($frmjrtyp))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{
	//creation de nouvelle operation
	$ope="insert into operation values ( '".$dateacc1."', 'bee','BEE', '".$frmbecod."','a',".$_SESSION['exe'].")";
	$curop= odbc_exec($cnx,$ope);
	
	$req="insert into journal values (". $frmjrcod.",'".$frmjrlib."' , '".$dateacc1."', '.$frmjrtyp.',".$frmetat.", ".$_SESSION['exe']."  )";
	$cur = odbc_exec($cnx,$req );
	if($cur!=null)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_be_sf.php" class="van">essayer de nouveau</a>';
		}
	else
		{
		?>
		<script language="javascript">
		window.location = 'ges_be_sf.php';
		</script>
		<?php }	

}			
}

?>

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>NOUVEAU BON D'ENTREE SANS FICHE  </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="80%" border="1" align="center" cellpadding="0" cellspacing="0" >
<tr><td><table width="100%">
  <tr>
    <td><p class="Libelle">Code:</p>
      </td>
    <td width="20%"><input name="becod" type="text"  /></td>
	<input type="hidden" value="<?php echo '.$becod.'?> />
    <td width="10%">&nbsp;</td>
    <td width="9%"><span class="Libelle">Type:</span></td>
    <td width="42%"><select name="jrtyp"/>
    
      <option> </option>
      <?php $reqtyp="select * from journal ";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
	$jrtyp =odbc_result($curtyp,5);
		
		echo '<option value="'.$jrtyp.'">'.$jrtyp. '</option>';			
			
	}
	?></td>
  </tr><tr>
    <td width="19%"><span class="Libelle">exercice:</span></td>
    <td><input name="beexe" type="text" maxlength="50" size="20"/></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date:</span></td>
	<td><input name="bedcr" type="text"/></td>
	

    <tr>
      <td><span class="Libelle">Etat:</span></td>
      <td><select name="etat"/>
        <option value=""> </option>
     <?php $reqeta="select * from etat ";
		$cureta= odbc_exec($cnx,$reqeta );
		while (odbc_fetch_row($cureta))     
		{
		$etacod =odbc_result($cureta,1);
		$etalib =odbc_result($cureta,2);
		echo "<option value=\"{$etacod}\">".$etacod." - ".$etalib."</option>";			
		}
		?>
      </td>
    <td>    
    <td>    
    <td>    
    </tr>
</table></td>
</tr>
</table>
<p>&nbsp;</p>
<table align="center">
  <tr><td><table align="center">
<tr>
  <td><input type="submit" name="envoyer" value="Envoyer" onClick="javascript:JSVerif();"/></td> <td>&nbsp;</td>
  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td> <td>&nbsp;</td>
   <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
</tr>
</table></td></tr></table>
</td></tr></table>
</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>