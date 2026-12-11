<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$req="select * from dame where damexe = ".$_GET["exe"]." and damcod=".$_GET["code"];
$curdam= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdam);
if ( $row_Recordset1 != null ) 
{
	
$coddam =odbc_result($curdam,1);
$exedam =odbc_result($curdam,3);
$damtyp =odbc_result($curdam,2);
$etbcod =odbc_result($curdam,8);
$joucod =odbc_result($curdam,9);
$damdate =odbc_result($curdam,4);
$urgent =odbc_result($curdam,6);
$mag =odbc_result($curdam,7);
$a=substr($damdate,0,4);
$m=substr($damdate,4,2);
$j=substr($damdate,6,2);
}
//$cod=$cod+1;

?>
<head>
<title>DAM detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--



function JSRetour() {
window.location='ges_dam.php';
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
  window.location='supp_dam_art1.php?code='+code+'&exe='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.gif">
<?php if(isset($_POST["ajouter"]))
{
$ajoucod=$_POST['ajoucod'];
$ajouseq=$_POST['ajouseq'];
//$ajouud=$_POST['udart'];
$codop=$_POST['codop'];
$code=$_POST['code'];
$exe=$_POST['exe'];
$ajouprop=$_POST['ajouprop'];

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
   $reqselect='select * from damd where damexe = '.$_GET["exe"].' and damcod='.$_GET["code"].' and asfcod='.$ajoucod;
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
		
		$reqref="select asfref from artsf where asfcod =".$ajoucod;
		$curref= odbc_exec($cnx,$reqref );
		$row_Recordsetref = odbc_fetch_row($curref);
		if ( $row_Recordsetref != null ) 
		{
			$ref =odbc_result($curref,10);
		}
		$reqajoua="select * from artsf where asfcod =".$ajoucod." and etatcod = 1";
		$curajou= odbc_exec($cnx,$reqajoua);
		$row_Recordsetajou = odbc_fetch_row($curajou);
		if ( $row_Recordsetajou != null ) 
		{	
			//cr&eacute;ation d'une operation
			$reqopr="insert into operation values(".$codop.",".$exedam.",'".$dateacc1."','".$login."','a','dame')";
			//echo $reqopr;
			$curoper= odbc_exec($cnx,$reqopr);
			$artud= odbc_result($curajou,13);
			$req3="insert into damd values( ".$ajoucod.",".$code." , ".$exe.",".$ajouprop." ,".$ajouseq.", ".$artud.",' ',1,".$codop.",".$exe.")";
			//echo $req3;	
			$cur3= odbc_exec($cnx,$req3);
			
		}
		else 
		{
		?>
		<script language="javascript">
			alert ('Code article invalide');
			</script>
			<?php }
	}
}}

$reqnbr='select count(*) from damd where damexe = '.$_GET["exe"].' and damcod='.$_GET["code"];
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php if ($urgent==0) echo "<p>Detail de Demande d'Achat de Mat&eacute;riel</p>"; 
  else echo "<p>Detail de Demande d'Achat de Mat&eacute;riel Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td rowspan="4">
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr><td width="29%"><span class="Libelle"> Num DAM : </span></td>
  <td width="23%">
 
	<input type="text" name="code1" value="<?php echo $coddam;?>" disabled="disabled" size="10"/>	</td><td width="4%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $coddam;?>"/>
  	<input type="hidden" name="exe" value="<?php echo $exedam;?>"/>
	<td width="16%"><span class="Libelle">Exercice : </span></td>
	<td width="28%"><input type="text" value="<?php echo $exedam?>" name="exe1" disabled="disabled" size="10"/>
	  <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
	</tr>
	
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdam" disabled="disabled"/>
	<?php $reqtyp="select damtyp from dame where damcod=".$_GET["code"];
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	$damtyp =odbc_result($curtyp);
	if ($dptyp == 0)
	echo "<option value=\"{$damtyp}\" selected=\"selected\">Locale</option>";
	else
	echo "<option value=\"{$damtyp}\" selected=\"selected\">Etrangere</option>";
				
	?>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date :</span></td>
	<td><input type="text" name="dateapp1" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td rowspan="2"><span class="Libelle">Journal DAM:</span></td>
	<td rowspan="2">
	<select name="jou1" disabled="disabled"/>
	<?php $req ="select jrlib from journal where jrcod=".$joucod;
	$exe= odbc_exec($cnx,$req);
	if ( odbc_fetch_row($exe) != null ) 
	{
		$joulib =odbc_result($curjou,2);
		echo"<option value=\"{$joucod}\">".$joucod."-".$joulib." </option>";
	}
	?>

<?php $reqopr="select max(opecod) from operation where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
	<td rowspan="2">&nbsp;</td>
	<td rowspan="2"><span class="Libelle">Urgente :</span></td>
	<td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?> </td>
	</tr>
	<tr>
	  <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?>	 </td>
	  </tr>
	<tr>
	  <td><span class="Libelle">Magasin demandeur:</span></td>
	  <td><select name="mag" disabled="disabled"/>
	    <option value="<?php echo $mag;?>"><?php echo $mag;?></option>
		</td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<td>&nbsp;</td>
	<tr>
	<?php if($nb>0)
	{
	?>
	  <td align="center"><a href="edite_dam.php?code=<?php echo $code;?>&exe=<?php echo $exe;?>" target="_blank">Imprimer</a></td>
	<?php }
	else
	{
	?> 
	<td align="center">Imprimer</td>
	<?php }
	?> 
	  <tr>
	 <?php if($nb>0)
	{
	?>
	   <td align="center"><a href="edite_dap.php?code=<?php echo $code;?>&exe=<?php echo $exe;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	<?php }
	else
	{
	?> 
	 <td align="center"><img src="../images/imprimante.gif" height="15"/></td>
	<?php }
	?> 
	   
	    <tr>
	      <td>&nbsp;</td>
	      <tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="85%" align="center">
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="2%">&nbsp;</td>
<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="19%" align="center"><span class="Libelle"> Observation</span></td>

</tr>
<?php $req2='select * from damd where damexe = '.$_GET["exe"].' and damcod='.$_POST["code"].' order by damseq';
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,1);
	$udart = odbc_result($cur2,6);
	$qteprop = odbc_result($cur2,4);
	$qteprop1=(int) ($qteprop);
	$seqart = odbc_result($cur2,5);
	$reqart="select * from artsf where asfcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artref = odbc_result($curart,10);
	}
	$update='update damd set damseq ='.$seq.' where damexe = '.$_GET["exe"].' and damcod='.$_GET["code"].' and asfcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	//$name="codart".$seq;
	
	}
	$requd="select * from ud where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,2);
	$n1 =odbc_result($curud,3);
	$n2 =odbc_result($curud,4);
	echo $n1.'-'.$n2;
	}
echo '<tr><td><a href="Javascript:SupprimerArt('.$_GET["code"].','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td>';
echo '<td width="15%">'.$seqart.'</td>';
echo '<td width="15%">'.$artcod.'</td>';
echo '<td width="15%">'.$artref.'</td>';
echo '<td width="15%"> 1 - Kilo</td>';
echo '</td><td width="15%">'.$qteprop.'</td>';
echo '<input type="hidden" name="qtecom'.$seq.'" value="'.$qteprop.'"/>';
echo '<td><input type="text"  width="50%" name="obs"></td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<tr></tr>
<?php if ($seq <20)
{
?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="56"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="65"><input type="text" name="ajoucod" value="" maxlength="8" size="10"/></td>
<td width="32">&nbsp;</td>
<td width="64"><span class="Libelle"> Quantit&eacute; : </span></td>
<td width="60"><input type="text" name="ajouprop" value="" maxlength="8" size="10"/></td>
<td width="58"><input type="submit" name="ajouter" value="Ajouter"/></td>
<td width="94"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php }
?>
<tr>
<td align="center"><table><tr>
<td><input type="button" name="supprimer" value="Supprimer DAM" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exe;?>);"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
</table>
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
