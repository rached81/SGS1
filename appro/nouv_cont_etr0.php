<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$execont= $_SESSION['exe'];
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
		<script language="JavaScript">
		//alert("Veuillez v&eacute;rifier l'exercice !!");
		//window.location='../index1.php';
		</script>
<?php //}
?>
<head>
<title>Ajout DApp</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'nouv_cont.php';
}

function JSRetour() { 
window.location='ges_cont.php';
}
</script>
</head>

<?php if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$typcont=$_POST['typcont'];
$codop=$_POST['codop'];
$nat=$_POST['natcont'];
$frs=$_POST['frs'];
$mag=$_POST['mag'];
if (empty($nat)||empty($typcont)||empty($mag)||empty($frs)||empty($cod))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'conte' , '".$login."' , 'a' , ".$execont.")";
	echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de D.Approvisionnement
	$req="insert into conte values (".$cod." , ".$execont." , ".$typcont." , 01 , ".$codop." , ".$execont." , '".$dateacc1."' , ".$frs." , ".$mag." , ".$nat.")";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_cont.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location ='nouv_contd.php?code='+<?php echo $cod;?>+'&execont='+<?php echo $execont;?>;
	</script>
	<?php }	

}			
}
?>
<body  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de March&eacute; / Contr&acirc;t Etranger </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="27%"><span class="Libelle"> Num Contr&acirc;t: </span></td>
    <td width="26%">
	<input type="text" name="code" value="" size="10" maxlength="20"/>	</td><td width="2%">&nbsp; </td>
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type Contr&acirc;t:</span></td>
	<td><select name="typcont"/>
	
	<?php $reqtyp="select * from TYPACHAT";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
	$codtyp =odbc_result($curtyp,1);
	$nomtyp =odbc_result($curtyp,2);
	echo "<option value=\"{$codtyp}\">".$codtyp." - ".$nomtyp."</option>";			
	}
	?>	</td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	
	<tr>
	  <td><span class="Libelle">Nature Contr&acirc;t:</span></td>
	  <td>	<select name="natcont"/>	    
          	        
			<option value="01">Cadre</option>
			<option value="02">Normale</option>
			<option value="03">Autre</option>	
      </td>
	  <td>&nbsp;</td>
	  <td><span class="Libelle">Magasin demandeur:</span></td>
	  <td><select name="mag"/>
	 <?php $reqmag="select * from mag where tmagcod=1 and etatcod =1 order by magcod";
	echo $reqmag;
	$curmag= odbc_exec($cnx,$reqmag);
	while (odbc_fetch_row($curmag))     
	{
		$codmag =odbc_result($curmag,1);
		$libmag =odbc_result($curmag,2);
		echo"<option value=\"{$codmag}\">".$codmag." </option>";
	}
	?></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Fournisseur:</span></td>
	  <td><select name="frs"/>
	   <?php $reqfrs="select * from frs where etatcod =1 order by frscod";
	echo $reqfrs;
	$curfrs= odbc_exec($cnx,$reqfrs);
	while (odbc_fetch_row($curfrs))     
	{
		$codfrs =odbc_result($curfrs,1);
		$libfrs =substr(odbc_result($curfrs,2),0,25);
		echo"<option value=\"{$codfrs}\">".$codfrs."_".$libfrs." </option>";
	}
	
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
	?></td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	<table>
	<tr>
	<td><input type="submit" name="entete" value="Valider"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4">
			</td>
		</tr>
	</table>
</body>

