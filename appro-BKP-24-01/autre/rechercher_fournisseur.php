<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Liste des fournisseurs</title>
<link rel="stylesheet" type="text/css" href="STT.css" />
</head>

<body  bgcolor="#F4F7F7" >
<?php $coddp=$_GET["codedp"];
$exdp=$_GET["exedp"];
echo $coddp."ééé".$exdp;
include("../connect.php");
?>
<center><a href="javascript:window.close();" class="nav2">[FERMER]</a><br /><br /></center>
<form name="recherche" action="" method="post">
<input type="hidden" name="codedp" value=""/>
<input type="hidden" name="exedp" value=""/>
<table align="center"> 
<tr><td colspan="5" align="center"><span class="Style1">Recherche des fournisseurs </span></td>
			</tr>
<tr>
	<td colspan="2"><span class="Libelle">Nom fournisseur :</span> </td>
	<td colspan="2"><input type="text" name="nomfrs" value="<?php echo $nomfrs;?>"\></td>
</tr>
<tr>
	<td colspan="2"><span class="Libelle">Code fournisseur :</span> </td>
	<td colspan="2"><input type="text" name="codfrs" value="<?php echo $codfrs;?>"\></td>
</tr>
<tr>
	<td colspan="2"><span class="Libelle">Domaine :</span> </td>
	<td colspan="2">
	<select name="domaine"/> <option></option>
	<?php $reqdom="select * from domaine where etatcod =1";
	echo $reqdom;
	$curdom= odbc_exec($cnx,$reqdom );
	//$row_Recordset1 = odbc_fetch_row($curdom);
	while ( odbc_fetch_row($curdom)) 
	{
		$coddom=odbc_result($curdom,1);
		$nomdom=odbc_result($curdom,2);
		echo "<option value=\"{$coddom}\">".$coddom." - ".$nomdom."</option>";
	}
	?>	
	</td> </tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><input type="submit" name="rechercher" value="Rechercher" onClick="Javascript:recherche()"/></td>
  <td>&nbsp;</td>
</tr>
</table>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
echo 'teste';
if(isset($_POST['rechercher']))
{
//$listdap='';
$nomfrs=$_POST['nomfrs'];
$codfrs=$_POST['codfrs'];
$coddom=$_POST['domaine'];
echo $nomfrs;
if (empty($nomfrs) && empty($codfrs) && empty($coddom))
{
?>
	<script language="JavaScript">
	alert("Veuillez saisir le nom ou le code ou le domaine du fournisseur cherché ");
	</script>
<?php }
else
{
	if(empty($nomfrs)) 	
		$choix1="";
	else	
		$choix1=" and frsnom LIKE '%".$nomfrs."%' ";
	if(empty($codfrs))	
		$choix2=""; 
	else 	
		$choix2=" and frscod =".$codfrs;
	if(empty($coddom)) 
		$choix3="";
	else
	$choix3=" and frscod in (select frscod from frsdom where domcod =".$coddom.")";
	//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
	$req="select * from frs where etatcod=1 ".$choix1.$choix2.$choix3;
	 echo $req;
	$cur= odbc_exec($cnx,$req );
	$i=1;
	$checkbox="checkbox".$i;
	if ( odbc_fetch_row($cur) != null ) 
	{
	echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr> <td><table>";
	echo"<tr><td></td><td width=\"20%\"><span class=\"Libelle\">Code </span></td> <td><span class=\"Libelle\">Nom</span></td> <td><span class=\"Libelle\">Adresse</span></td> <td align=\"center\"><span class=\"Libelle\">Téléphone</span></td> <td align=\"center\"  width=\"30%\"><span class=\"Libelle\">Fax</span></td> </tr>";
		//$v1 = mysql_result($res,$i,"RFAREL");
		//$req_nom = "select * from rltl where RELNUM=".$v1; 
		//$res_nom = mysql_query($req_nom);
		$v1 =odbc_result($cur,1);
		$res_nom =odbc_result($cur,2);
		$adr =odbc_result($cur,3);
		$tel =odbc_result($cur,5);
		$fax =odbc_result($cur,6);
			?>
	<tr bgcolor="<?php echo $bg; ?>">
		<td align="center"><a href="javascript:Choisir('<?php echo $v1; ?>');" class="navfour"><?php echo trim($v1); ?></a></td>
		<td><a href="javascript:Choisir('<?php echo $v1; ?>');" class="navfour"><?php echo $res_nom; ?></a></td>
	</tr>
	<?php $i++;
	$bg==$bg1?$bg=$bg2:$bg=$bg1;
	//echo '<tr bgcolor="'.$bgcolor.'"><td><input type=checkbox name="'.$checkbox.'" value="'.$cod.'" id="'.$checkbox.'" onChange="">';
	//echo "</td><td>".$cod."</td><td>".$nom."</td><td>".$adr."</td><td>".$tel."</td><td>".$fax."</td></tr>";
	}
	while (odbc_fetch_row($cur))     
	{
		//$i++;
		$checkbox="checkbox".$i;
		//$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$v1 =odbc_result($cur,1);
		$res_nom =odbc_result($cur,2);
		//$cod =odbc_result($cur,1);
		//$nom =odbc_result($cur,2);
		$adr =odbc_result($cur,3);
		$tel =odbc_result($cur,5);
		$fax =odbc_result($cur,6);
		?>
	<tr bgcolor="<?php echo $bg; ?>">
		<td align="center"><a href="javascript:Choisir('<?php echo $v1; ?>');" class="navfour"><?php echo trim($v1); ?></a></td>
		<td><a href="javascript:Choisir('<?php echo $v1; ?>');" class="navfour"><?php echo $res_nom; ?></a></td>
	</tr>
	<?php $i++;
	$bg==$bg1?$bg=$bg2:$bg=$bg1;
		//echo '<tr bgcolor="'.$bgcolor.'"><td><input type=checkbox name="'.$checkbox.'" value="'.$cod.'" id="'.$checkbox.'" onChange="">';
		//echo "</td><td>".$cod."</td><td>".$nom."</td><td>".$adr."</td><td>".$tel."</td><td>".$fax."</td></tr>";
	}
	echo '</table></td></tr>';
	echo '<tr><td><input type="button" name="valider" value="Valider"  onClick="javascript:recherche();"/></td></tr></table>';
	}
}
?>

</form>

<table width="100%" border="1" bordercolor="#D0D7E5" class="txinfo" cellpadding="0" cellspacing="0">
	<tr class="txtpage5" bgcolor="#CCCCCC">	
		<td><b>RELATION</b></td>	
		<td><b>NOM/RAISON SOCIALE</b></td>		
	</tr>

</table><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
<script language="javascript">
function Choisir(data)
	{ 
	window.opener.selectionner.rech_four.value = data;
	window.opener.selectionner.submit();
	window.close();	
	}
function Rechercher(data)
	{
	if(document.recherche.rech.value=="NOM/RAISON SOCIALE...")
		{
		alert("Veuillez saisir le nom ou la raison sociale");
		}
	else
		{
		window.location = "selection_fournisseur.php?code="+data+"&cherche="+document.recherche.rech.value;
		}		
	}	
</script>
</html>
