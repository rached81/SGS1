<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exeBC= $_SESSION['exe'];

$codes=$_REQUEST['codes'];
?>

<head>
<title>Ajout OL loc</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_ol_loc.php';
}

function JSRetour() { 
window.location='ges_bc_cont_loc.php';
}
function JSContart() { 
//var code=document.frm.codecont.value;
var codes=document.ajout.codecont.value;
//var exe=document.ajout.exs.value; 
//var duree=document.frm.dure.value; 
//var d=document.frm.d.value;

//window.location = 'nouv_ol_loc.php?duree='+duree+'&code='+code+'&d='+d+'&d2='+d2+'&d3='+d3+'&natcont='+natcont;
//window.location = 'nouv_ol_loc.php?code='+code+'&exe='+exe;
window.location = 'nouv_ol_loc.php?codes='+codes;
}
</script>
</head>

<?php if(isset($_POST['Valider']))
{
$code_ol=$_POST['code1'];
$date_ol=$_POST['datea'];
$exe=$_POST['exe'];
$codecont=$_POST['codecont'];
$datecont=$_POST['d'];
$annee=$_POST['annee'];
$frs=$_POST['frs'];//code
$oldl=$_POST['oldl'];

//$jou=$_POST['jou'];
//$mag=$_POST['mag'];

if (empty($datecont)||empty($frs))
{
?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'bcme' , '".$login."' , 'a' , ".$exedap.")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de BC.marche Ordre de livraison
//	$req="insert into BCMARCHEE values (".$code_ol." , ".$exedap." , ".$typdap." , 01 , '".$jou."' , ".$codop." , ".$exedap." , '".$dateacc1."' , ".$exedap." , ".$urg." , ".$mag." , ".$exo.")";
	$req="insert into OLE values (".$olcod." , ".$_SESSION['exe']." , ".$contcod." , ".$contexe." , 01 , '".$oldcr."' , ".$OLDL." , ".$MAGCOD." , '".$codop."' , ".$_SESSION['exe']." , ".$JOUCOD." , ".$JOUEXE.")";
	//echo $req;
//	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_dap.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
//	window.location ='nouv_old_loc.php?code='+<?php echo $cod;?>+'&exedap='+<?php echo $exedap;?>;
	</script>
	<?php }	

}			
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation Ordre de livraison (Local)</p>
  </div><p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="100%">	
	<tr>
		<td><span class="Libelle">N&deg; Contrat:</span></td>
		<td><select name="codecont" onChange="Javascript:JSContart();"><?php // echo $codecont;?>,<?php //echo $execont;?>
	      <option> </option>
	        <?php // liste des contrats encour 
	$reqcont="select * from CONTE where ETBONCOD = 01 order by CONTCOD";
	$curcont= odbc_exec($cnx,$reqcont);


	while (odbc_fetch_row($curcont))
	{
		$codecont = odbc_result($curcont,1);
		$execont  = odbc_result($curcont,2);
		$libcont  = odbc_result($curcont,3);
		$datecont  = odbc_result($curcont,7);
//echo '<input type="hidden" name="ccs" value="'.$codecont.'">'
//echo '<input type="hidden" name="exs" value="'.$execont.'">'

if ($codes==0)
		echo '<option value="'.$codecont.'">'.$codecont.' / '.$execont.'</option>';
else
{
			echo '<option value="'.$codes.'" selected="selected">'.$codes.' / '.$execont.'</option>';
}		
//		echo '<option value="'.$codecont.$execont.'">'.$codecont.' / '.$execont.'</option>';
		//echo '<input type="hidden" name="exs" value="'.$execont.'">';

/*		if($frsc==0)
		echo '<option value="'.$codecont.'">'.$codecont.' / '.$execont.'</option>';
		else
		{
			if($frcod==$frsc)
			echo '<option value="'.$codecont.'" selected="selected">'.$codecont.' / '.$execont.'</option>';
			else
			echo '<option value="'.$codecont.'">'.$codecont.' / '.$execont.'</option>';
		}
*/		
	}
	?>
          </select></td>
	</tr>
  <tr>
    <td width="20%"><span class="Libelle"> Num O L: </span></td>
    <td width="25%">
<?php $req="select max(BCCOD) from BCMARCHEE where BCEXE = ".$exeBC;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/></td>
	<td width="10%">&nbsp;<input type="hidden" name="code" value="<?php echo $cod;?>"/></td>
	<td width="20%"><span class="Libelle">Date :</span> </td>
	<td width="25%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td>&nbsp;</td>
	    <td></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>
	
	<tr>
		<td></td>
		<td><input type="text" name="codecont1" ></td>
		<td>&nbsp;</td>
		<td><span class="Libelle">Date Contrat:</span></td>
		<td><input type="text" name="d" readonly="readonly" size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=ajout&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	</tr>
	<tr>
		<td><span class="Libelle">Fournisseur :</span></td>
		<td><input type="text" name="frs"></td>
		<td>&nbsp;</td>
		<td><span class="Libelle">Ann&eacute;e :</span></td>
		<td><input type="text" name="annee"></td>
	</tr>
	<tr>
		<td><span class="Libelle">D&eacute;lai de livraison :</span></td>
		<td><input type="text" name="oldl" maxlength="3" size="6" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
		<td>&nbsp;</td>
		<td><span class="Libelle">Journal !!!:</span></td>
		<td><select name="jou"/>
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
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
	</tr>
	<tr>
		<td><span class="Libelle">Magasin demandeur:</span></td>
		<td><select name="mag"/>
	    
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

	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	<table>
	<tr>
	<td><input type="submit" name="Valider" value="Valider"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>