<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$code='';
?>
<head>
<title>Fiche Stock Mag 4671</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'eta_artstk.php';
}
function JSRetour() {
window.location = 'eta_art.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr>
		<td><div align="center" class="Titre_bleu"><p>Fiche des articles ( MAG 4671 )</p></div></td>
	</tr>
</table>
<table align="center" width="100%">
<tr>
  <td width="100%">
  <form name="recherche" action="" method="post">
  <table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">
    <tr>
      <td colspan="4" align="center"><span class="Titre_violet">Recherche d'article </span></td>
    </tr>
    <tr>
      <td width="25%"><span class="Libelle">Code article :</span></td>
      <td colspan="3"><input type="text" name="code" value="<?php echo $code;?>"/></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td width="25%"><input type="submit" value="Chercher" name="chercher"/></td>
      <td width="25%"><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
      <td width="25%"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
    </tr>
  </table>
  </form>
  </td>
 </tr>
 </table> 

<?php 
$bg1="#EEFFCC";
$bg2="#DDFFBB";
$bg3="#CCFFAA";
$back_color3= "#B5CDE6" ;  
$back_color4= "#CCCCCC" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
		$code=$_POST["code"];
		if (empty($code))
				{
		?>
			<script language="JavaScript">
			alert("Veuillez saisir le code de l'article cherch&eacute; ");
			</script>
			<?php }
		else
		{
			$req1="select count(*) from art where artcod=".$code." and artcod >= 60000000 and artcod < 61000000 ";
			$cur1= odbc_exec($cnx,$req1);
			$nb =odbc_result($cur1,1);
			if($nb==0)
			{
			?>
			<script language="JavaScript">
				alert("Veuillez verifier le code de l'article cherch&eacute; ");
			</script>
			<?php
			}
			else
			{
				$req="select * from art where artcod=".$code;
				$cur= odbc_exec($cnx,$req);
				$nom =odbc_result($cur,24);
				
				$reqg="select sum(STKINIT), sum(STKENT) , sum(STKSORT) , sum(STKACT) from stk where artcod=".$code." and STKEXE=".$_SESSION['exe'];
				$curg= odbc_exec($cnx,$reqg);
				$inig =odbc_result($curg,1);
				$entg =odbc_result($curg,2);
				$sortg =odbc_result($curg,3);
				$fing =odbc_result($curg,4);
				$inigg = substr($inig,0,strlen($inig)-4);
				

				echo ' <table width="100%" align="center"><tr><td><table align="center" width="80%"><tr><td align="center" colspan="8"><span class="Libelle"> Fiche de article :  </span><span class="Titre_bleu">'.$code.' : "'.$nom.'"</samp></td></tr><tr><td colspan="8"> &nbsp;</td></tr>';
				echo '<tr>
					<td width="15%" ><span class="Libelle" >Stock Initial : </span></td>
					<td>'.$inigg.'</td>
					<td width="15%"><span class="Libelle"> Entr&eacute;e en Stock: </span></td>
					<td>'.substr($entg,0,strlen($entg)-4).'</td><td width="15%"><span class="Libelle">Stock de Sortie : </span></td>
					<td>'.substr($sortg,0,strlen($sortg)-4).'</td><td width="15%"><span class="Libelle">Stock Final : </span></td>
					<td>'.substr($fing,0,strlen($fing)-4).'</td>
						</tr></table></td></tr><tr><td>';
			
				echo '<table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">';
				echo '<tr>
							<td align="center"><span class="Titre_violet"> Type </span></td>
							<td align="center"><span class="Titre_violet"> Code BCF / BE </span></td>
							<td align="center"><span class="Titre_violet"> Qte Livr&eacute;</span></td>
							<td align="center"><span class="Titre_violet"> Date Liv</span></td>
							<td align="center"><span class="Titre_violet"> Qte dem </span></td>
							<td align="center"><span class="Titre_violet"> S</span></td>
							<td align="center"><span class="Titre_violet"> *** </span></td>
					  </tr>';
				?>
				
<?php 
/*	$req_bcn="select bee.becod,bee.beexe,bed.beqte,bee.bedate AS as_date from bee,bed
	 where bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe
	 union all 
	 select bcfe.bcfcod,bcfe.bcfexe,bcfd.bcfqliv,bcfe.bcfdval AS as_date from bcfe,bcfd
	 where bcfd.artcod = ".$code." and bcfe.bcfcod=bcfd.bcfcod and bcfe.bcfexe=bcfd.bcfexe order by as_date";*/
	$req_bcn="select bcfe.bcfcod,bcfe.bcfexe,bcfd.bcfqliv,bcfe.bcfdval AS as_date,bcfd.bcfqdem from bcfe,bcfd
	 where bcfd.artcod = ".$code." and bcfe.bcfcod=bcfd.bcfcod and bcfe.bcfexe=bcfd.bcfexe order by as_date";

	$res_bcn=odbc_exec($cnx,$req_bcn);
$stk_mouv=$inig;
	while ( odbc_fetch_row($res_bcn) != null ) 
	{
		$bcncod=odbc_result($res_bcn,1);
		$bcnexe=odbc_result($res_bcn,2);
		$bcnqliv=odbc_result($res_bcn,3);
		$bcndate=odbc_result($res_bcn,4);
		$aa=substr($bcndate,0,4);
		$mm=substr($bcndate,4,2);
		$jj=substr($bcndate,6,2);
		//echo $aa;
		//echo $mm;
		$bcndate_fr=$jj.'/'.$mm.'/'.$aa;
        //$bcndate_fr=substr($bcndate,6,2).'/'.substr($bcndate,4,2).'/'.substr($bcndate,0,4);			
		$bcfqdem=odbc_result($res_bcn,5);		
//		$magdem=odbc_result($res_bcn,5);
/*
$req_test="select bee.becod,bee.beexe,bed.beqte,bee.bedate from bee,bed
	 where bee.becod = ".$bcncod." and bee.beexe = ".$bcnexe." and bee.bedate=".$bcndate." and bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe ";
	$res_test=odbc_exec($cnx,$req_test);
if ( odbc_fetch_row($res_test) != null )
		$type="E";
else*/
		$type="C";

		$stk_mouv=$stk_mouv-$bcnqliv;
		echo '<tr align="center">
				<td>'.$type.'</td>
				<td align="right">'.$bcncod.'/'.$bcnexe.'</td>
				<td align="right">'.substr($bcnqliv,0,strlen($bcnqliv)-4).'</td>
				<td>'.$bcndate_fr.'</td>
				<td>'.substr($bcfqdem,0,strlen($bcfqdem)-4).'</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			  </tr>';
			//	<td>'.$stk_mouv.'</td>
	//	echo  $bcncod."/".$bcnexe."=>".$bcnqliv."du".$bcndate."<br>";
	}
				echo '</table></td></tr></table>';
?>				
			<?php }	
		}
	}
//echo "<table align='center'><tr><td><a href=\"edit_eta_artstk.php?code=".$code."\" target=\"_blank\">Imprimer</a></td></tr></table>";
?>
</body>
</html>