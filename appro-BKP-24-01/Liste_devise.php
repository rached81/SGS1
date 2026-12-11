<?php require("../verif1.php");
include("../connect.php");
//$coddp=$_GET["codedp"];
//$exedp=$_GET["exedp"];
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

<body>

<?php 
$reqdev="select * from devise";
$resdev= odbc_exec($cnx,$reqdev);

/*	$devcode =odbc_result($resdev,1);
	$devlib =odbc_result($resdev,2);
	$devdat =odbc_result($resdev,3);
	$opecod =odbc_result($resdev,4);
	$opeexe =odbc_result($resdev,5);
	$devcour =odbc_result($resdev,6);
	$devexe =odbc_result($resdev,7);*/
	if ( odbc_fetch_row($resdev) != null ) 
{

?>

<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr>
	<td width="15%" align="center"><span class="Libelle">devcode</span></td>
	<td width="15%" align="center"><span class="Libelle">devlib</span></td>
	<td width="15%" align="center"><span class="Libelle">devdat</span></td>
	<td width="15%" align="center"><span class="Libelle">opecod</span></td>
	<td width="15%" align="center"><span class="Libelle">opeexe</span></td>
	<td width="15%" align="center"><span class="Libelle">devcour</span></td>
	<td width="15%" align="center"><span class="Libelle">devexe</span></td>
</tr>
<?php 
	$devcode =odbc_result($resdev,1);
	$devexe =odbc_result($resdev,2);
	$devlib =odbc_result($resdev,3);
	$devdat =odbc_result($resdev,4);
	$opecod =odbc_result($resdev,5);
	$opeexe =odbc_result($resdev,6);
	$devcour =odbc_result($resdev,7);
?>
<tr>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devcode ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devlib ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devdat ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $opecod ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $opeexe ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devcour ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devexe ;?></span></td>
</tr>
<?php
while (odbc_fetch_row($resdev))     
	{
	$devcode =odbc_result($resdev,1);
	$devexe =odbc_result($resdev,2);
	$devlib =odbc_result($resdev,3);
	$devdat =odbc_result($resdev,4);
	$opecod =odbc_result($resdev,5);
	$opeexe =odbc_result($resdev,6);
	$devcour =odbc_result($resdev,7);
?>
<tr>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devcode ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devlib ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devdat ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $opecod ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $opeexe ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devcour ;?></span></td>
	<td width="15%" align="center"><span class="Libelle"><?php echo $devexe ;?></span></td>
</tr>
<?php } ?>
</table>
<?php } 
			else
			echo" Liste VIDE !!!!!!!!!";
?>

</body>
</html>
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