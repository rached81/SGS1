<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedap= $_SESSION['exe'];
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
		<script language="JavaScript">
		//alert("Veuillez v&eacute;rifier l'exercice !!");
		//window.location='../index1.php';
		</script>
<?php //}
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop = odbc_result($curopr,1);
	$codop=$codop+1;

	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'dape' , '".$login."' , 'a' , ".$exedap.")";
?>
<head>
<title>Ajout DApp</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_dap.php';
}
function JSRetour() { 
window.location='ges_dap.php';
}
</script>
</head>

<?php if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$typdap=$_POST['typdap'];
$jou=$_POST['jou'];
//$codop=$_POST['codop'];
$urg=$_POST['urg'];
$exo=$_POST['exo'];
$mag=$_POST['mag'];
if (empty($typdap)||empty($jou)||empty($mag))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop = odbc_result($curopr,1);
	$codop=$codop+1;
	//echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";

	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'dape' , '".$login."' , 'a' , ".$exedap.")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de D.Approvisionnement
	$req="insert into dape values (".$cod." , ".$exedap." , ".$typdap." , 01 , '".$jou."' , ".$codop." , ".$exedap." , '".$dateacc1."' , ".$exedap." , ".$urg." , ".$mag." , ".$exo.")";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_dap.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
		window.location ='nouv_dapd.php?code='+<?php echo $cod;?>+'&exedap='+<?php echo $exedap;?>;
	</script>
	<?php }	
	}			
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Cr&eacute;ation de Demande d'Approvisionnement</p></div><br></td></tr>

<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="20%"><span class="Libelle"> Num DApp: </span></td>
    <td width="33%">
<?php $req="select max(dapcod) from dape where dapexe = ".$exedap;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type DApp:</span></td>
	<td><select name="typdap"/>
	<option value=""> </option>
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
	<td rowspan="2"><span class="Libelle">Journal DApp:</span></td>
	<td rowspan="2"><select name="jou"/>
	<option value=""> </option>
	<?php $req="select * from jour where jouclo <> 1 and joutyp ='e' and jouexe=".$_SESSION['exe'];
	//echo $req;
	$curjou= odbc_exec($cnx,$req);
	if ( odbc_fetch_row($curjou) != null ) 
	{
		$codj =odbc_result($curjou,1);
		echo"<option value=\"{$codj}\">".$codj." </option>";
	}
	while (odbc_fetch_row($curjou))     
	{
		$codj =odbc_result($curjou,1);
		echo"<option value=\"{$codj}\">".$codj." </option>";
	}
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
	  <td rowspan="2"><span class="Libelle">Nature : </span></td>
	  <td><input type="radio" name="exo" value="1">
	    Exonor&eacute;e</td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><span class="Libelle">Magasin demandeur:</span></td>
	  <td rowspan="2"><select name="mag"/>
	    
          <option value=""> </option>
          <?php $reqmag="select * from mag where tmagcod=1 and etatcod =1 order by magcod";
	echo $reqmag;
	$curmag= odbc_exec($cnx,$reqmag);
	while (odbc_fetch_row($curmag))     
	{
		$codmag =odbc_result($curmag,1);
		$libmag =substr(odbc_result($curmag,2),0,37);
		echo"<option value=\"{$codmag}\">".$codmag." - ".$libmag." </option>";
	}
	?></td>
	</tr>
	<tr>
	  <td><input type="radio" name="exo" value="0" checked="checked">
	    Normale</td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	<table width="100%">
		<tr align="center">
			<td><input type="submit" name="entete" value="Valider"/></td>
			<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
			<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>