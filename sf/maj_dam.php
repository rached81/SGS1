<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$req="select * from dame where damcod=".$_GET["code"];
$curdam= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdam);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$coddam =odbc_result($curdam,1);
	$exedam =odbc_result($curdam,3);
	$damtyp =odbc_result($curdam,2);
	$etbcom =odbc_result($curdam,8);
	$joucom =odbc_result($curdam,9);
	$damdate =odbc_result($curdam,4);
	$urgent =odbc_result($curdam,6);
	$codoper =odbc_result($curdam,10);
	$mag =odbc_result($curdam,7);
	$aa=substr($damdate,0,4);
	$mm=substr($damdate,4,2);
	$jj=substr($damdate,6,2);
	$selectopr="select count(*) from operation where opecod =".$codoper." and opetyp='m'";
	
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc1;
	else
	{
		$selectopr1="select * from operation where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
}
	//$cod=$cod+1;
	?>
<head>
<title>Ajout DAM detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSArt(code,exe,nbart) { 
alert(code);
//nbr=nbr-1;
window.location ='nouv_damd.php?code='+code+'&exe='+exe+'&nbart='+nbart;
}

function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'maj_dam.php?code='+cod+'&exe='+exe;
}

function JSRetour() {
window.location='ges_dam.php';
}
function JSEditer() {
//alert (document.maj.code.value);
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.open('edite_dam.php?code='+cod+'&exe='+exe,'Liste','toolbar=0,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=550,height=450,left=180,top=50');
//window.location = 'edite_ok_dap.php?code='+cod+'&exe='+exe;
}

function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DAM ?');
 if(resultat==1)
 {
  window.location='supp_dam.php?code='+code+'&exe='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DAM ?');
 if(resultat==1)
 {
  window.location='supp_dam_art.php?code='+code+'&exe='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.png">
<?php if(isset($_POST["ajouter"]))
{
	$ajoucod=$_POST["artcod"];
	$ajouseq=$_POST["seq"];
	if (empty($ajoucod))
	{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
	else
	{
	//article d&eacute;jas saisie :
	$reqselect="select * from damd where damexe =".$_SESSION["exe"]." and damcod=".$_GET["code"]." and asfcod=".$_GET["ajoucod"];
	$curselect= odbc_exec($cnx,$reqselect);
	$row_Recordselect = odbc_fetch_row($curselect);
	if ( $row_Recordselect != null ) 
	{	
		?>
			<script language="javascript">
			alert ('Article d&eacute;jà saisi');
			</script>
		<?php }
	else
	{
		//reference du constructeur
		$reqref="select asfref from artsf where asfcod =".$_GET["ajoucod"];
		$curref= odbc_exec($cnx,$reqref );
		$row_Recordsetref = odbc_fetch_row($curref);
		if ( $row_Recordsetref != null ) 
		{
			$ref =odbc_result($curref,10);
		}
		$reqajoua="select * from artsf where asfcod =".$ajoucod;
		$curajou= odbc_exec($cnx,$reqajoua);
		$row_Recordsetajou = odbc_fetch_row($curajou);
		if ( $row_Recordsetajou != null ) 
		{	
			$artdl= odbc_result($curajou,2);
			$req3="insert into damd values(".$ajoucod.", ".$code." , ".$exe." , ".$qteprop." , ".$ajouseq." , ".$artud.", ".$qteliv." ,' ', 1 )";
			//echo $req3;	
			$cur3= odbc_exec($cnx,$req3);
			// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
			if($nbopr==0)
				$reqopr="insert into operation values(".$codop.",".$exedp.", '".$dateacc1."','".$login."','m', 'damd')" ;
			else 
				$reqopr="update operation set  opedat ='".$dateacc1."' , opeuser ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
				//echo $reqopr;
			$curoper= odbc_exec($cnx,$reqopr);
		}
		else 
		{
		?>
			<script language="javascript">
			alert ('Code article invalide');
			</script>
		<?php }
   }
}
}
$nbart=0;
if ($nbart==null) $nbart = 1; //initialiser le nombre des articles
if(isset($_POST["valider"]))
{
	for ($j=1 ; $j<=$nbart ;$j++)
	{
		$codart=$_POST['codart'.$j];
		$qtcom1=$_POST['qtcom'.$j];
		$observ=$_POST['obser'.$j];
		$reqmodif="update damd  set damqte=".$_GET["qtcom1"]." , damnote='".$_GET["observ"]."' where damexe = ".$_GET["exe"]." and damcod=".$_GET["code"]." and asfcod =".$_GET["codart"];
		$curmodif= odbc_exec($cnx,$reqmodif);
	}
	// la mise à jour de l'op&eacute;ration ou la cr&eacute;ation d'une nouvelle op&eacute;ration
	if($nbopr==0)
	$reqopr="insert into operation values(".$codop.",".$exedp.", '".$dateacc1."','".$login."','m', 'dpd')" ;
	else 
	$reqopr="update operation set  opedat ='".$dateacc1."' , opeuser ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	?>
			<script language="javascript">
			window.location='ges_dam.php';
			</script>
	<?php }
?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php if ($urgent==0) echo "<p>Mise à jour de Demande d'Ajout de Mat&eacute;riel</p>"; 
  else echo "<p>Mise à jour de Demande d'Ajout du Mat&eacute;riel Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td rowspan="4">
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="21%"><span class="Libelle"> Num DAM: </span></td>
    <td width="25%">
 
	<input type="text" name="code1" value="<?php echo $coddam;?>" disabled="disabled" size="10"/>	</td><td width="6%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $coddam;?>"/>
  	<input type="hidden" name="exe" value="<?php echo $exedam;?>"/>
	<td width="26%"><span class="Libelle">Exercice : </span></td>
	<td width="22%"><input type="text" value="<?php echo $exedam?>" name="exe1" disabled="disabled" size="10"/>
	  <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
	</tr>
	
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdam1" disabled="disabled"/>
	<?php $reqtyp="select damtyp from dame where damcod=".$_GET["code"];
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	$damtyp =odbc_result($curtyp);
	if ($damtyp == 0)
	echo "<option value=\"{$damtyp}\" selected=\"selected\">Locale</option>";
	else
	echo "<option value=\"{$damtyp}\" selected=\"selected\">Etrangere</option>";
				
	?>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de cr&eacute;ation:</span></td>
	<td><input type="text"  name="dateapp1" value="<?php echo $jj.'/'.$mm.'/'.$aa;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Journal DAM:</span></td>
	<td>
	<select name="jou1" disabled="disabled"/>
	<option value="" selected="selected"></option>
	<?php $reqjou="select jrcod from dame where damcod=".$_GET["code"];
	$exereq= odbc_exec($cnx,$reqjou);
	while(odbc_fetch_row($exereq))
	{
	  $n1= odbc_result($exereq,1);
	  echo"<option value=\"{$n1}\">".$n1." </option>";
	 }

	 ?>
	  	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de mise &agrave; jour:</span></td>
	<td><input type="text"  name="dateapp12" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
	</tr>
	
	<tr>
	  <td rowspan="2"><span class="Libelle">Urgente :</span></td>
	  <td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?></td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><span class="Libelle">Magasin demandeur:</span></td>
	  <td rowspan="2"><select name="mag" disabled="disabled"/>
     <option value="<?php echo $mag;?>"><?php echo $mag;?></option>
	</td>
	</tr>
	<tr>
	  <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?></td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<td>&nbsp;</td>
	<tr>
	  <td>&nbsp;</td>
	<tr>
	    <td>&nbsp;</td>
	<tr>
	      <td>&nbsp;</td>
	      <tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="95%" align="center">
<?php $reqnbr="select count(*) from damd where damcod=".$_GET["code"];
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr><td width="2%">&nbsp;</td>
<td width="3%"><span class="Libelle"> N&deg;</span></td> 
<td width="9%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="33%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="7%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="15%" align="center"><span class="Libelle"> Observation</span></td>
</tr>
<?php $req2="select * from damd where damcod=".$_GET["code"]." order by damseq";
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,1);
	$udart = odbc_result($cur2,6);
	$qteprop = odbc_result($cur2,4);
	$qteprop1=(int) ($qteprop);
	$seqart = odbc_result($cur2,5);
	//$obs= odbc_result($cur2,8);
	$reqart="select * from artsf where asfcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,3);
		$artref = odbc_result($curart,10);
	}
	$update="update damd set damseq =".$seq." where damcod=".$_GET["code"]." and asfcod =".$artcod;
	$curupdate= odbc_exec($cnx,$update );
	//$name="codart".$seq;
	
	echo '<tr><td><a href="Javascript:SupprimerArt('.$_GET["code"].','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	$reqart="select * from artsf where asfcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		
		$ref= odbc_result($curart,10);
	
	echo '<td>'.$ref;
	}
	echo '</td><td width="30%">'.$artlib.'</td>';

	$requd="select * from ud";
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,2);
	
	}
echo '<td width="30%">'.$codud. ' - '.$nomud.'</td>';
echo '<td align="right" width="10%">'.$qteprop1.'</td>';

echo '<td align="right" width="10%"><input type="text" name="obser'.$seq.'" size="20"/></td>';
echo '</tr>';
$seq +=1;
}
?>

</table>
</fieldset></td></tr>
<?php }
?>
<tr></tr>
<?php if ($seq <20)
{
?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0">
<tr>
<td><?php echo $seq; ?></td>
<td><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td><input type="text" name="ajoucod" value="" maxlength="8" size="10" /></td>


<td></td>
<input type="hidden" name="ajouprop" value="" maxlength="15" size="20"/>
<td><input type="submit" name="ajouter" value="Ajouter"/></td><td><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php }
?>
<tr>
<td align="center"><table><tr>
<td><input type="submit" name="valider" value="Valider"/></td>
<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
<td><input type="button" name="supprimer" value="Supprimer DAM" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exe;?>);"/></td>
</tr></table></td></tr>
</table>
<div align="center">
  <p><a href="edite_dam.php?code=<?php echo $coddam;?>&exe=<?php echo $exe;?>" target="_blank">Imprimer</a></p>
  <div align="center"><a href="edite_dam.php?code=<?php echo $coddam;?>&exe=<?php echo $exe;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></div>
  <p>&nbsp;</p>
</div>
<p align="center">&nbsp;</p>
</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>