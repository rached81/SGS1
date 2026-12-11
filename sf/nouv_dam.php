<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedam= $_SESSION['exe'];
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
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'nouv_dam.php';
}

function JSRetour() { 
window.location='ges_dam.php';
}
</script>
</head>

<?php if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$typdam=$_POST['typdam'];
$jou=$_POST['jou'];
$codop=$_POST['codop'];
$urg=$_POST['urg'];
$mag=$_POST['mag'];
$srv=$_POST['serdem'];
$exejou=$_SESSION['exe'];
$exeope=$_SESSION['exe'];
if (empty($typdam)||empty($jou))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operation values(".$codop.",".$exedam.",'".$dateacc1."','".$login."','a','dame')";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de DAM
	$req="insert into dame values (".$cod.",".$typdam.",".$exedam.",'".$dateacc1."',".$srv.",".$urg.",".$mag.", 1 ,".$jou.",".$exejou.",".$codop.",".$exeope.")" ;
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
	window.location ='nouv_damd.php?code='+<?php echo $cod;?>+'&exe='+<?php echo $exedam;?>;
	</script>
	<?php }	

}			
}
?>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.png">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de Demande d'Achat du Mat&eacute;riel</p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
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
	<td width="19%"><span class="Libelle">Date :</span> </td>
	<td width="26%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdam" size="1">
	<option value="01">Local </option>
	<option value="02">Etranger</option></select>
	</td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	<td rowspan="2"><span class="Libelle">Journal DAM</span></td>
	<td rowspan="2"><select name="jou"/>
	<option value=""> </option>
	<?php $req="select * from journal";
	//echo $req;
	$curjou= odbc_exec($cnx,$req);
	if ( odbc_fetch_row($curjou) != null ) 
	{
		$codj =odbc_result($curjou,1);
		$codlib =odbc_result($curjou,2);
		echo"<option value=\"{$codj}\">".$codj."-".$codlib." </option>";
	}
	while (odbc_fetch_row($curjou))     
	{
		$cod =odbc_result($curjou,1);
		echo"<option value=\"{$codj}\">".$codj." </option>";
	}
	$reqopr="select max(opecod) from operation where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
	<td rowspan="2">&nbsp;</td>
	
	<td rowspan="2"><span class="Libelle">Urgente :</span></td>
	<td><input type="radio" name="urg" value="1">
	  Oui</td>
	</tr>
	<tr>
	  <td><input type="radio" name="urg" value="0" checked="checked">
	  Non</td>
	  </tr>
	<tr>
	  <td><span class="Libelle">Magasin de r&eacute;ception:</span></td>
	  <td><select name="mag"/>
	<option value=""> </option>
	<?php $reqmag="select magcod,maglib from magasin order by magcod";
	//echo $reqmag;
	$curmag= odbc_exec($cnx,$reqmag);
	while (odbc_fetch_row($curmag))     
	{
		$codmag =odbc_result($curmag,1);
		$libmag =odbc_result($curmag,2);
		echo"<option value=\"{$codmag}\">".$codmag.'-'.$libmag." </option>";
	}
	?></td>
	  <td>&nbsp;</td>
	  <td><span class="Libelle">Service demandeur:</span></td>
	  <td><select name="serdem"/>
	  <option value=""> </option>
	  <?php $reqser="select * from srv";
	  $curserv= odbc_exec ($cnx,$reqser);
	  while(odbc_fetch_row($curserv))
	  {
	   $cods =odbc_result($curserv,1);
	   $noms =odbc_result($curserv,2);
	   echo"<option value=\"{$cods}\">".$cods.'-'.$noms." </option>";	
	   } ?>
	  </td>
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
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>

