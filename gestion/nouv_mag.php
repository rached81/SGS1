<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
?>
<head>
<title>Ajout article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'nouv_mag.php';
}
function JSRetour() { 
window.location = 'ges_mag.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<?php if(isset($_POST['envoyer']))
{
$login=$_SESSION['login'];
$frmcodmag=$_POST['codmag'];
$frmcodlib1=$_POST['libmag'];
$frmcodlib= str_replace("'", " ",$frmcodlib1);

$frmcodtyp=$_POST['typmag'];
$frmetat=$_POST['etat'];
//echo $frmnumar;
$frmnop=$_POST['nop'];

if (empty($frmcodmag)||empty($frmcodlib)||empty($frmcodtyp))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{
	//creation de nouvelle operation
	$ope="insert into operat values (".$frmnop.", '".$dateacc1."', 'MAG', '".$login."','a',".$_SESSION['exe'].")";
	//echo $ope;
	$curop= odbc_exec($cnx,$ope);
	$d1=0;
	$req="INSERT INTO MAG VALUES (". $frmcodmag.",'".$frmcodlib."' , '".$dateacc1."',".$frmnop." , ".$_SESSION['exe']." , ".$frmcodtyp." , ".$frmetat.")";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_mag.php" class="van">essayer de nouveau</a>';
		}
	else
		{
		?>
		<script language="javascript">
		window.location = 'ges_mag.php';
		</script>
		<?php }	

}			
}

?>

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation d'un magasin </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="80%" border="1" align="center" cellpadding="0" cellspacing="0" >
<tr><td><table width="100%">
  <tr>
    <td><span class="Libelle">Code :</span></td>
    <td width="20%"><input name="codmag" type="text" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    <td width="10%">&nbsp;</td>
    <td width="9%"><span class="Libelle">Type :</span></td>
    <td width="42%"><select name="typmag"/>
    
      <option value=""> </option>
      <?php 
	$reqtyp="select * from TYPMAG ";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
		$codty =odbc_result($curtyp,1);
		$nomty =odbc_result($curtyp,2);
		echo '<option value="'.$codty.'">'.$codty.' - '.$nomty.'</option>';			
			
	}
	?></td>
  </tr><tr>
    <td width="19%"><span class="Libelle">Nom magasin:</span></td>
    <td><input name="libmag" type="text"value="" maxlength="40" size="40"/></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date :</span></td>
	<td><input name="date1" type="text" value="<?php echo $dateacc;?>" disabled="disabled"/></td>
	<?php $reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"nop\" value=\"{$codop }\"/>";
	?>

    <tr>
      <td><span class="Libelle">Etat :</span></td>
      <td><select name="etat"/>
        <option value=""> </option>
		<option value="01">01 - Actif </option>
		<option value="02">02 - En attente </option>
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
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>