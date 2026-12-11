<?php require("../verif1.php");
include("../connect.php");
$coddp=$_GET["codedp"];
$exedp=$_GET["exedp"];
//echo $coddp."&eacute;&eacute;&eacute;".$exdp;
//echo "frs";
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;

?>
<head>
<title>Recherche fournisseurs</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function Supprimerfrs(code,exe,frs)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce fournisseur de la DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_frs_etr.php?code='+code+'&exedp='+exe+'&frs='+frs;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function annuler()
{
 window.close();
}
</script>
</head>
<?php if(isset($_POST['ajouter']))
{

$nbf=$_POST['nbfrs'];
$cdp=$_POST['codedp'];
$edp=$_POST['exedp'];
$nbfr2=$_POST['nbfr'];
$cpt=$nbfr2;
for ($k=1; $k<=$nbf; $k++)
{
	$chekfr="checkbox".$k;
	
	isset($_POST[$chekfr]) ? $frajou = $_POST[$chekfr] : $frajou = '0';
	if($frajou != '0')
	{
	$cpt=$cpt+1;
	//echo $cpt;
	$insertfrs="insert into dpfrsetr values (".$cdp." , ".$edp." , ".$frajou." , ".$cpt.")";
//	echo $insertfrs;
	$curinsertfrs= odbc_exec($cnx,$insertfrs);
	}
}
?>
	<script language="JavaScript">
	window.location='dp_rech_frs_etr.php?codedp='+<?php echo $coddp;?>+'&exedp='+<?php echo $exedp;?>;
	</script>
<?php }
?>
<body>
<?php //recherche de la liste des fournisseurs d&eacute;jas choisi
$reqfrs="select * from dpfrsetr where dpcod=".$coddp." and  dpexe=".$exedp;
//echo $reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs);
$nbfr=0;
if ( odbc_fetch_row($curfrs) != null ) 
{
	$cod1 =odbc_result($curfrs,3);
	$reqdet="select * from frs where frscod=".$cod1;
	//echo $reqfrs;
	$curdet= odbc_exec($cnx,$reqdet);
	$nom1 =odbc_result($curdet,2);
	$tel1 =odbc_result($curdet,5);
	$fax1 =odbc_result($curdet,6);
	$nbfr=$nbfr+1;
?>
<table width="90%" align="center">
<tr><td align="center"><span class="Titre_violet">Liste des fournisseurs choisis</span></td></tr>
<tr><td>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr>
<td width="2%">&nbsp;</td>
<td width="17%" align="center"><span class="Libelle">Code fournisseur</span></td>
<td width="47%" align="center"><span class="Libelle">Nom fournisseur</span></td>
<td width="19%" align="center"><span class="Libelle">T&eacute;l&eacute;phone</span></td>
<td width="15%" align="center"><span class="Libelle">Fax</span></td>
</tr>
<tr bgcolor="<?php echo $bgcolor;?>">
<td><a href="Javascript:Supprimerfrs(<?php echo $coddp;?>,<?php echo $exedp;?>,<?php echo $cod1;?>)"><img src="../images/x_1.gif" border="0"></a></td>
<td><?php echo $cod1;?></td><td><?php echo $nom1;?></td><td>&nbsp;<?php echo $tel1;?></td><td>&nbsp;<?php echo $fax1;?></td>
</tr>
<?php while (odbc_fetch_row($curfrs))     
	{
		$cod1 =odbc_result($curfrs,3);
		$reqdet="select * from frs where frscod=".$cod1;
	//echo $reqfrs;
		$curdet= odbc_exec($cnx,$reqdet);
		$nom1 =odbc_result($curdet,2);
		$tel1 =odbc_result($curdet,5);
		$fax1 =odbc_result($curdet,6);
		$nbfr=$nbfr+1;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
?>
	<tr bgcolor="<?php echo $bgcolor;?>">
	<td><a href="Javascript:Supprimerfrs(<?php echo $coddp;?>,<?php echo $exedp;?>,<?php echo $cod1;?>)"><img src="../images/x_1.gif" border="0"></a></td>
	<td><?php echo $cod1;?></td><td><?php echo $nom1;?></td><td>&nbsp;<?php echo $tel1;?></td><td>&nbsp;<?php echo $fax1;?></td>
	</tr>
	<?php }
	?>
</table></td></tr></table>
<?php }
?>
<form name="recherche" action="" method="post">
<input type="hidden" name="codedp" value="<?php echo $coddp;?>"/>
<input type="hidden" name="exedp" value="<?php echo $exedp;?>"/>
<input type="hidden" name="nbfr" value="<?php echo $nbfr;?>"/>
<table align="center" width="60%"> 
<tr>
  <td colspan="6" align="center"><span class="Titre_violet">Ajout des fournisseurs</span></td>
	</tr>
<tr>
	<td colspan="2"><span class="Libelle">Nom fournisseur :</span> </td>
	<td colspan="3"><input type="text" name="nomfrs" value=""\></td>
</tr>
<tr>
	<td colspan="2"><span class="Libelle">Code fournisseur :</span> </td>
	<td colspan="3"><input type="text" name="codfrs" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
</tr>
<tr>
	<td colspan="2"><span class="Libelle">Domaine :</span> </td>
	<td colspan="3">
	<select name="domaine"/> <option></option>
	<?php $reqdom="select * from domaine where etatcod =1";
	//echo $reqdom;
	$curdom= odbc_exec($cnx,$reqdom );
	//$row_Recordset1 = odbc_fetch_row($curdom);
	while ( odbc_fetch_row($curdom)) 
	{
		$coddom=odbc_result($curdom,1);
		$nomdom=odbc_result($curdom,2);
		echo "<option value=\"{$coddom}\">".$coddom." - ".$nomdom."</option>";
	}
	?>	</td></tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
   <td width="20%"><input type="submit" name="rechercher" value="Rechercher"/></td>
  <td width="23%" align="center"><input type="button" name="valider" value="Valider" onClick="Javascript:ouvrir(<?php echo $coddp;?>,<?php echo $exedp;?>)"/></td>
  <td width="20%" align="center"><input type="submit" name="annuler" value="Annuler"/></td>
</tr>
</table>
<?php if(isset($_POST['annuler']))
{
?>
	<script language="JavaScript">
	window.close();
	</script>
<?php
 }
/*if(isset($_POST['valider']))
{
?>
	<script language="JavaScript">
//	window.location = 'nouv_dpd_etr.php?code='+coddp+'&exedp='+exedp;
	//window.opener.document.location.reload(true);
	//window.close();
	</script>
<?php 
}*/
//echo 'teste';
if(isset($_POST['rechercher']))
{
//$listdap='';
$nomfrs=$_POST['nomfrs'];
$codfrs=$_POST['codfrs'];
$coddom=$_POST['domaine'];
$cdp=$_POST['codedp'];
$edp=$_POST['exedp'];
//echo $nomfrs;
if (empty($nomfrs) && empty($codfrs) && empty($coddom))
{
?>
	<script language="JavaScript">
	alert("Veuillez saisir le nom ou le code ou le domaine du fournisseur cherch&eacute; ");
	</script>
<?php }
else
{
	if(empty($nomfrs)) 	
		$choix1="";
	else	
		$choix1=" and UPPER(frsnom) LIKE '%".strtoupper($nomfrs)."%' ";
	if(empty($codfrs))	
		$choix2=""; 
	else 	
		$choix2=" and frscod =".$codfrs;
	if(empty($coddom)) 
		$choix3="";
	else
	$choix3=" and frscod in (select frscod from frsdom where domcod =".$coddom.")";
	//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
	$req="select * from frs where etatcod=1  and (TACHACOD=02 or TACHACOD=03)  and frscod NOT IN (select frscod from dpfrsetr where dpcod=".$coddp." and  dpexe=".$exedp.")".$choix1.$choix2.$choix3;
	 //echo $req;
	$cur= odbc_exec($cnx,$req );
	$i=1;
	$checkbox="checkbox".$i;
	if ( odbc_fetch_row($cur) != null ) 
	{
	echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"100%\" ><tr> <td width=\"100%\"><table>";
	echo"<tr align=\"center\"><td width=\"10%\"></td><td width=\"10%\"><span class=\"Libelle\">Code </span></td> <td width=\"50%\"><span class=\"Libelle\">Nom</span></td><td align=\"center\" width=\"15%\"><span class=\"Libelle\">T&eacute;l&eacute;phone</span></td> <td align=\"center\"  width=\"15%\"><span class=\"Libelle\">Fax</span></td> </tr>";
		$cod =odbc_result($cur,1);
		$nom =odbc_result($cur,2);
		$adr =odbc_result($cur,3);
		$tel =odbc_result($cur,5);
		$fax =odbc_result($cur,6);
		$reqchek="select count(*) from dpfrsetr  where dpcod=".$cdp." and dpexe=".$edp." and frscod=".$cod;
	 	//echo $reqchek;
		$curchek= odbc_exec($cnx,$reqchek);
		$nbcheq= odbc_result($curchek,1);
		//echo $nbcheq; 
		if ($nbcheq !=0)
		{
		?>
		<tr bgcolor="<?php echo $bgcolor;?>"><td align="center"><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $cod;?>" id="<?php echo  $checkbox;?>" onChange="" checked="checked">
		<?php }
		else
		{
		?>
		<tr bgcolor="<?php echo $bgcolor;?>"><td align="center"><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $cod;?>" id="<?php echo  $checkbox;?>" onChange="">
		<?php }
	echo "</td><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$fax."</td></tr>";
	while (odbc_fetch_row($cur))     
	{
		$i++;
		$checkbox="checkbox".$i;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$cod =odbc_result($cur,1);
		$nom =odbc_result($cur,2);
		$adr =odbc_result($cur,3);
		$tel =odbc_result($cur,5);
		$fax =odbc_result($cur,6);
		$reqchek="select count(*) from dpfrsetr  where dpcod=".$cdp." and dpexe=".$edp." and frscod=".$cod;
	 	//echo $reqchek;
		$curchek= odbc_exec($cnx,$reqchek);
		$nbcheq= odbc_result($curchek,1);
		//echo $nbcheq; 
		if ($nbcheq !=0)
		{
		?>
		<tr bgcolor="<?php echo $bgcolor;?>"><td align="center"><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $cod;?>" id="<?php echo  $checkbox;?>" onChange="" checked="checked">
		<?php }
		else
		{
		?>
		<tr bgcolor="<?php echo $bgcolor;?>"><td align="center"><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $cod;?>" id="<?php echo  $checkbox;?>" onChange="">
		<?php }
		echo "</td><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$fax."</td></tr>";
	}
	echo '<tr><td colspan="2" align="center"><input type="submit" name="ajouter" value="Ajouter"/></td>';
	echo '<td colspan="2" align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:window.close();"/></td> </tr></table></td></tr>';
	echo '</table>';
	?>
	<input type="hidden" name="nbfrs" value="<?php echo $i;?>"/>
	<?php }
	}
}
?>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="400" height="4"></td></tr>
</table>
</body>
</html>
<script lang="javascript">
function ouvrir(codedp,exedp)
	{
//	window.open('dp_rech_frs_etr.php?codedp='+codedp+'&exedp='+exedp,'Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=600,height=550,left=500,top=50');
//	alert('test');
	
	//window.location.reload();
	window.location = 'nouv_dpd_etr.php?code='+codedp+'&exedp='+exedp;
	}
</script>

<script lang="javascript">
function Quitter()
	{
	window.close();
	}

function Cocher(nbr,bol)
	{			
		for(i=1;i<=nbr;i++)
			{	
			ch = 'checkbox' + i;
			document.getElementById(ch).checked=bol;		
			}
	}
</script>