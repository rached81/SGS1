<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedam= $_SESSION['exe'];

// --- Identification de l'utilisateur -----
$req_u="select * from util where utilog='".$_SESSION['login']."'";
$res_u= odbc_exec($cnx,$req_u);
$su=odbc_result($res_u,'SUTICOD');
?>
<head>
<title>Ajout DAM</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>

<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_dam.php';
}
function JSRetour() { 
window.location='ges_dam.php';
}
</script>
</head>

<?php if(isset($_POST['valider']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$typdam=$_POST['typdam'];
$mag=$_POST['mag'];
$srv=$_POST['srv'];
//$jou=$_POST['jou'];
//$exejou=$_SESSION['exe'];
$exeope=$_SESSION['exe'];
if (empty($typdam)||empty($srv)||empty($mag))
{
?>
		<script language="JavaScript">
			alert("Veuillez verifier les donnees ");
		</script>
<?php }
else
{	
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
//création d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'dame' , '".$login."' , 'a' , ".$exedam.")";
	$curoper= odbc_exec($cnx,$reqopr);

	//création d'une entête de DAM
	// modifaction toutes les DAM ne sont pas urgente // 1 seul type
	$req="insert into dame values (".$cod.",".$exedam.",".$typdam.", 1 ,".$codop.",".$exeope.", '".$dateacc1."' , 0 ,".$srv.",".$mag." ,".$su.")" ;
//	$req="insert into dame values (".$cod.",".$exedam.",".$typdam.", 1 ,".$codop.",".$exeope.", '".$dateacc1."' , ".$urg.",".$srv.",".$mag.")" ;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_dam.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
		window.location ='nouv_damd.php?code='+<?php echo $cod;?>+'&exedam='+<?php echo $exedam;?>;
	</script>
	<?php }	

}			
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Cr&eacute;ation de Demande d'Achat du Mat&eacute;riel</div></td></tr>
</table>
<br>
<table width="70%" align="center"><tr><td>
<fieldset><legend>Ent&ecirc;te : </legend>
<table align="center" width="98%">	
  <tr>
    <td width="25%"><span class="Libelle"> Num DAM: </span></td>
    <td width="25%">
<?php $req="select max(damcod) from dame where damexe = ".$exedam;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="5%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="20%"><span class="Libelle">Date :</span> </td>
	<td width="25%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdam" size="1">
	<option value="01">Local </option>
	<option value="02">Etranger</option></select></td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	<td><span class="Libelle">Magasin de r&eacute;ception:</span></td>
	<td><select name="mag"/>
	  
      <option value=""> </option>
      <?php $reqmag="select * from mag order by magcod";
	//echo $reqmag;
	$curmag= odbc_exec($cnx,$reqmag);
	while (odbc_fetch_row($curmag))     
	{
		$codmag =odbc_result($curmag,1);
		$libmag =htmlentities(substr(odbc_result($curmag,2),0,40));
		echo"<option value=\"{$codmag}\">".$codmag.'-'.$libmag." </option>";
	}
	?></td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service demandeur:</span></td>
	  <td><select name="srv"/>
	    
          <option value=""> </option>
          <?php $reqser="select * from sutil";
	  $curserv= odbc_exec ($cnx,$reqser);
	  while(odbc_fetch_row($curserv))
	  {
	   $cods =odbc_result($curserv,1);
	   $noms =htmlentities(substr(odbc_result($curserv,2),0,40));
	   echo"<option value=\"{$cods}\">".$cods.'-'.$noms." </option>";	
	   } ?>
      </td>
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
		<td><input type="submit" name="valider" value="Valider"/></td>
		<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
		<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
		</table>
	</td></tr></table>
</td></tr></table>
</form>

<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>