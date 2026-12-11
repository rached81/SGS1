<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exeBC= $_SESSION['exe'];

//---------------
if(empty($_REQUEST["cannee"]))
	$cannee='';
else
	$cannee=$_REQUEST["cannee"];

if(empty($_REQUEST["ccodecont"]))
	$ccodecont='';
else
	$ccodecont=$_REQUEST["ccodecont"];

?>

<head>
<title>Ajout OL ETR</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_ol_etr.php';
}
function JSRetour() { 
window.location='ges_bc_cont_etr.php';
}

function JSCannee() { 
var cannee=document.ajout.cannee.value;

window.location = 'nouv_ol_etr.php?cannee='+cannee;
}

function JSContart() { 
var cannee=document.ajout.cannee.value;
var codecont=document.ajout.ccodecont.value;

window.location = 'nouv_ol_etr.php?cannee='+cannee+'&ccodecont='+codecont;
}
</script>
</head>

<?php if(isset($_POST['Valider']))
{
$codop=$_POST['codop'];
$codeol=$_POST['codeol'];

$contcod=$_POST['ccodecont'];
$contexe=$_POST['cannee'];

$annee=$_POST['annee'];

$OLDL=$_POST['oldl'];
$JOU=$_POST['jou'];
$MAG=$_POST['mag'];


if (empty($JOU)||empty($MAG)||empty($annee))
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
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";

	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'ole' , '".$login."' , 'a' , ".$_SESSION['exe'].")";
	$curoper= odbc_exec($cnx,$reqopr);

	//cr&eacute;ation d'une ent&ecirc;te de L'Ordre de livraison

	$req="insert into OLETRE values (".$codeol." , ".$_SESSION['exe']." , ".$contcod." , ".$contexe." , 01 , '".$dateacc1."' , ".$OLDL." , ".$MAG." , '".$annee."' , ".$codop.", ".$_SESSION['exe']." , '".$JOU."' , ".$_SESSION['exe'].")";
//	echo $req;
	$cur= odbc_exec($cnx,$req );

	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_dap.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location ='nouv_old_etr.php?cannee='+<?php echo $contexe ;?>+'&ccodecont='+<?php echo $contcod ;?>+'&numol='+<?php echo $codeol ;?>+'&annee='+<?php echo $annee ;?>;
	</script>
	<?php }	

}			
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation Ordre de livraison (Etranger)</p>
  </div><p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Choix du contrat : </legend>
<table width="100%">	
	<tr>
		<td><span class="Libelle">Ann&eacute;e Contrat:</span></td>
		<td><select name="cannee" onChange="Javascript:JSCannee();">
	      <option> </option>
	        <?php // liste des contrats encour (annee)
	$reqcont1="select DISTINCT(contexe) from CONTETRE where ETBONCOD = 01 order by contexe";
	$curcont1= odbc_exec($cnx,$reqcont1);

	while (odbc_fetch_row($curcont1))
	{
		$execont = odbc_result($curcont1,1);
		if ($cannee==$execont)
		{
			echo '<option value="'.$execont.'" selected="selected">'.$execont.'</option>';
		}
		else
		echo '<option value="'.$execont.'">'.$execont.'</option>';			
	}
		  ?>
		  </select>
		</td>
		<td></td>
		<td><span class="Libelle">N&deg; Contrat:</span></td>
		<td><select name="ccodecont" onChange="Javascript:JSContart();">
	      <option> </option>
	        <?php // liste des contrats encour 
	$reqcont2="select DISTINCT(contcod),contexe from CONTETRE where ETBONCOD = 01 and CONTEXE=".$cannee." order by CONTCOD";
	$curcont2= odbc_exec($cnx,$reqcont2);


	while (odbc_fetch_row($curcont2))
	{
		$execont  = odbc_result($curcont2,2);
		$codecont = odbc_result($curcont2,1);
		if ($ccodecont==$codecont)
				echo '<option value="'.$codecont.'" selected="selected">'.$codecont.' / '.$execont.'</option>';
		else
		{
				echo '<option value="'.$codecont.'">'.$codecont.' / '.$execont.'</option>';
		}		
	}
	?>
          </select></td>
	</tr>
  <tr>
    <td width="20%"></td>
    <td width="25%">
</td>
	<td width="10%">&nbsp;<input type="hidden" name="code" value="<?php echo $cod;?>"/></td>
	<td width="20%">&nbsp;</td>
	<td width="25%"></td>
	</tr>
	        <?php // info du contrats choisi // 
if ($ccodecont!='')
{
	$reqcont3="select * from CONTETRE where ETBONCOD = 01 and CONTEXE=".$cannee." and CONTCOD=".$ccodecont." order by CONTCOD";
	$curcont3= odbc_exec($cnx,$reqcont3);

	$libcont  = odbc_result($curcont3,3);
	$frscod   = odbc_result($curcont3,9);
	$datecontc =substr(odbc_result($curcont3,8),6,2).'/'.substr(odbc_result($curcont3,8),4,2).'/'.substr(odbc_result($curcont3,8),0,4);

	$reqfrs1="select frsnom from frs where frscod =".$frscod;
	$curfrs1= odbc_exec($cnx,$reqfrs1);
	$nomfr= odbc_result($curfrs1,1);
//	$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
			?>
	<tr>
		<td colspan="5" align="center">***********</td>
	</tr>

	<tr>
		<td><span class="Libelle">Fournisseur :</span></td>
		<td><?php echo $nomfr ;?></td>
		<td></td>
		<td><span class="Libelle">Date :</span></td>
		<td><?php echo $datecontc; ?></td>
	</tr>
	<tr>
		<td><span class="Libelle">Description :</span></td>
		<td colspan="4"><?php echo $libcont ;?></td>
	</tr>
	<tr>
		<td colspan="5" align="center">***********</td>
	</tr>
	<tr>
	<td><span class="Libelle"> Num O L: </span></td>
	<td><?php $req="select max(OLCOD) from OLETRE where contcod = ".$ccodecont." and contexe = ".$cannee;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod_ol =odbc_result($curcod,1);
	}
	$cod_ol=$cod_ol+1;
	?>
	<input type="text" name="codeol1" value="<?php echo $cod_ol;?>" disabled="disabled" size="10"/>
	<input type="hidden" name="codeol" value="<?php echo $cod_ol;?>"/></td>
	<td><?php // echo $dateacc1;?></td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>

	<tr>
		<td><span class="Libelle">Ann&eacute;e :</span></td>
		<td><select name="annee">
	      <option> </option>
	        <?php // liste des annee du contrats encour
	$reqcont4="select contnum from CONTVAL where ETBONCOD = 01 and CONTCOD=".$ccodecont." and CONTEXE=".$cannee." order by contnum";
	$curcont4= odbc_exec($cnx,$reqcont4);

	while (odbc_fetch_row($curcont4))
	{
		$contnum = odbc_result($curcont4,1);
		echo '<option value="'.$contnum.'">'.$contnum.'</option>';
	} 
	
	?>
		</select></td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">D&eacute;lai de livraison :</span></td>
		<td><input type="text" name="oldl" maxlength="3" size="6" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
		<td>&nbsp;</td>
		<td><span class="Libelle">Journal :</span></td>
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
<?php } ?>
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