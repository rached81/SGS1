<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Liste des fournisseurs</title>
<link rel="stylesheet" type="text/css" href="STT.css" />
</head>

<body  bgcolor="#F4F7F7" >
<?php //$cnx = odbc_connect('ANAS_FACTURATION','ASA17281','SAFNOUNI');
include("connexion.php");
if(isset($_GET["cherche"]))
	{
	$where = " and RELNOM like '%".$_GET["cherche"]."%'";
	$affiche = $_GET["cherche"];
	}
else
	{
	$where = "";
	$affiche = "NOM/RAISON SOCIALE...";
	}	
$req = "SELECT RELNUM,RELNOM,RELMLEF,RELCLEF,RELCODTVA,RELCATF,RELNEF,RELVIL,RELRUE FROM RLTL WHERE RELNUMC LIKE '".$_GET["code"]."%'".$where;
//$cur = odbc_exec($cnx,$req);
$res = mysql_query($req);
?>
<center><a href="javascript:window.close();" class="nav2">[FERMER]</a><br /><br /></center>
<center>
<form name="recherche">
<table class="txtpage" border="0">
	<tr>
		<td width="20%">&nbsp;</td>
		<td><input type="text" name="rech" class="input_libelle" value="<?php echo $affiche; ?>" size="30" onclick="javascript:if(document.recherche.rech.value=='NOM/RAISON SOCIALE...') {document.recherche.rech.value='';}" onblur="javascript:if(document.recherche.rech.value=='') {document.recherche.rech.value='NOM/RAISON SOCIALE...';}" /></td>		
		<td><a href="javascript:Rechercher('<?php echo $_GET["code"]; ?>');"><img src="images/louppe.gif" border="0" width="15" /></a></td>
	</tr>	
</table>
</form>
</center>
<table width="100%" border="1" bordercolor="#D0D7E5" class="txinfo" cellpadding="0" cellspacing="0">
	<tr class="txtpage5" bgcolor="#CCCCCC">
		<td width="1%"><b>CODE</b></td>
		<td><b>NOM/RAISON SOCIALE</b></td>
		<td><b>COMPTE</b></td>
	</tr>
<?php $i=0;
$bg1 = "#F4F4F4";
$bg2 = "#FFFFFF";
$bg = $bg1; 
while (mysql_fetch_row($res))     //odbc_fetch_row($cur)
	{
	
	//$v1 =odbc_result($cur,1);
	//$v2 =odbc_result($cur,2);
	$v1 = mysql_result($res,$i,"RELNUM");
	$v2 = mysql_result($res,$i,"RELNOM");
	
	$v3 = mysql_result($res,$i,"RELMLEF");
	$v4 = mysql_result($res,$i,"RELCLEF");
	$v5 = mysql_result($res,$i,"RELCODTVA");
	$v6 = mysql_result($res,$i,"RELCATF");
	$v7 = mysql_result($res,$i,"RELNEF");
	
	$v8 = mysql_result($res,$i,"RELVIL");
	$v9 = mysql_result($res,$i,"RELRUE");
	
	$mlefisc = $v3.$v4.$v5.$v6.$v7;
	$adresse = $v9."-".$v8;
	?>
	<tr bgcolor="<?php echo $bg; ?>">
		<td><?php echo trim($v1); ?></td>
		<td><a href="javascript:Choisir('<?php echo $v1; ?>','<?php echo $v2; ?>','<?php echo $mlefisc; ?>','<?php echo $adresse; ?>');" class="navfour"><?php echo $v2; ?></a></td>
		<td>&nbsp;</td>
	</tr>
	<?php $i++;
	$bg==$bg1?$bg=$bg2:$bg=$bg1;
	}
?>
</table>

	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4">
			</td>
		</tr>
	</table>
	
</body>
<script language="javascript">
function Choisir(c,l,m,a)
	{
	window.opener.document.resdetailsform.relation.value = c;
	window.opener.document.resdetailsform.designation.value = l;
	window.opener.document.resdetailsform.mlefiscale.value = m;
	window.opener.document.resdetailsform.adresse.value = a;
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
