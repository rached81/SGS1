<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$choix=0;
if(!empty($_GET['mag']))
	$mag=$_GET['mag'];
else
	$mag='';
?>
<head>
<title>Détail des bons de cosommation négatif </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>

<script language="Javascript">

function JSAnnuler() 
{
window.location = 'eta_bcndb_neg.php';
}
function JSRetour()
{ window.location = 'eta_bcndb_neg.php'; }

function JSImprimer()
{	

	window.print();  
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="ajout" action="" method="post">

<table align="center" width="100%"><tr><td colspan="5"> <div align="center" class="Titre_bleu">
  <p>D&eacute;tail des bons de cosommation n&eacute;gatif </p>
  <p>&nbsp;</p>
</div></td></tr>
<tr><td colspan="5" align="center">
<table width="38%" border="1" align="center" cellpadding="1" cellspacing="0" >
   <tr><td>
   <table width="100%">
      <td width="19%"><span class="Libelle">Magasin :</span> </td>
        <td width="30%"><select name="mag"/>
        
        <option value=" "/>
     <?php //echo $datesys;
	
	$numarticle=array();   //tableau du code article
	$req="select magcod, maglib from mag where ETATCOD = 1 order by magcod";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
		echo "<option value=\"{$codg}\" selected=\"selected\">".$codg." - ".$nomg."</option>";
	}		
	?>      </tr>	
</table></td></tr>
</table>
<tr>
		<td width="20%">&nbsp;</td>
		<td><input type="submit" name="consult" value="Consulter"/></td>
		<td><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"/></td>
		<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		<td width="20%">&nbsp;</td>
</tr></table>
</font>
</form>

<?php 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['consult']))
{
	$mag=$_POST["mag"];
	
	if (empty($mag))
	{
		?>
		<script language="JavaScript">
		alert("Veuillez choisir le magasin des BCN negatifs à consulter ");
		</script>
		<?php 
	}
	else
	{
		$reqnb="select count(*) from bcneb  where ETBONCOD = 3 and magcod =".$mag;
		//$reqnb="select count(*) from bcneb  where ETBONCOD = 3 " ;
		$curnb= odbc_exec($cnx,$reqnb);
		$nbbcn= odbc_result($curnb,1);
   //echo $reqnb;
   //echo '<br>';
		echo 'Nombre des BCN NEGATIFS ='.$nbbcn;
	//echo $nbbcn;
	if($nbbcn>0)
	{
		echo'<table border="1" align="center" cellpadding="1" cellspacing="0" width="90%" ><tr><td width="100%"><table border=0 		  width="100%">';
		echo'<tr align="center">
		<td width="9%"><span class="Libelle">Code BCN</span></td>
		<td width="8%"><span class="Libelle">Exercice</span></td>
		<td width="30%"><span class="Libelle">Article</span></td>
		<td width="10%"><span class="Libelle">Qte livree</span></td></tr>';
		
		$reqbcn = "SELECT A.BCNCOD, A.BCNEXE, B.ARTCOD, B.BCNQLIV FROM BCNEB A LEFT JOIN BCNDB B 
						ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE 
		           		WHERE A.ETBONCOD = 3 and A.MAGCOD =".$mag." ORDER BY ARTCOD";   
		$curbcn= odbc_exec($cnx,$reqbcn);
		$i=1;
		while (odbc_fetch_row($curbcn))     
		{
			echo'<tr align="center">
			<td width="9%">'.odbc_result($curbcn,1).'</td>
			<td width="8%">'.odbc_result($curbcn,2).'</td>
			<td width="30%">'.odbc_result($curbcn,3).'</td>
			<td width="10%">'.odbc_result($curbcn,4).'</td></tr>';
		}
		echo '<tr><td>&nbsp;</td><td>&nbsp;</td><td align="center"><table><tr>';
		echo '<td rowspan="2"><input type="button" name="annuler1" value="Annuler"  onClick="Javascript:JSAnnuler();"/></td>';
		echo '<td rowspan="2"><input type="button" name="Imprimer" value="Imprimer"  onClick="Javascript:JSImprimer();"/></td>';
		
		//echo '<td align="center"><a href="edit_bcndb_neg.php?mag='.$mag.'" target="_blank">Imprimer</a></td></tr><tr>';
		//echo '<td align="center"><a href="edit_bcndb_neg.php?mag='.$mag.'"" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td></tr></table>			 		</td><td>&nbsp;</td></tr></table></td></tr></table>';
	}
	else
	{
	?>
	<table align="center"><tr><td align="center"><span class="Libelle"> Liste vide !</span></td></tr></table>;
	<?php }
	}
  }
?>
</form>
</body
></html>