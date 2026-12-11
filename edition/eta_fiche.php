<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$code='';
?>
<head>
<title>Fiche Stock des articles globale / par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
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
		<td><div align="center" class="Titre_bleu">Fiche des articles</div></td>
	</tr>
	<tr align="center">
		<td><span class="Titre_violet"><?php echo $_SESSION['exe'];?></span></td>
	</tr>
	<tr><td>* Entr&eacute;e Local , Entr&eacute;e Etranger , Entr&eacute;e March&eacute;e , Consommation , Sans transfert</td></tr>
</table>
<br>
<table align="center" width="100%">
<tr>
  <td width="100%">
  <form name="recherche" action="" method="post">
  <table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">
    <tr>
      <td colspan="4" align="center"><span class="Titre_violet">Recherche d'article </span></td>
    </tr>
    <tr>
      <td align="center" width="25%"><span class="Libelle">Code article :</span></td>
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
			$req1="select count(*) from art where artcod=".$code;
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
				$inig = 1* odbc_result($curg,1);
				$entg = 1* odbc_result($curg,2);
				$sortg = 1* odbc_result($curg,3);
				$fing = 1* odbc_result($curg,4);

	echo ' <table width="100%" align="center"><tr><td><table align="center" width="80%"><tr><td align="center" colspan="8"><span class="Libelle"> Fiche de article :  </span><span class="Titre_bleu">'.$code.' : "'.$nom.'"</samp></td></tr><tr><td colspan="8"> &nbsp;</td></tr>';
		echo '<tr>
		<td width="15%" ><span class="Libelle" >Stock Initial : </span></td>
		<td>'.$inig.'</td>
		<td width="15%"><span class="Libelle"> Entr&eacute;e en Stock: </span></td>
		<td>'.$entg.'</td><td width="15%"><span class="Libelle">Stock de Sortie : </span></td>
		<td>'.$sortg.'</td><td width="15%"><span class="Libelle">Stock Final : </span></td>
		<td>'.$fing.'</td>
		</tr>
	</table></td></tr><tr><td>';
			
				echo '<table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">';
				echo '<tr>
							<td align="center"><span class="Titre_violet"> Code </span></td>
							<td align="center"><span class="Titre_violet"> N&deg; BE/BCN </span></td>
							<td align="center"><span class="Titre_violet"> Qte </span></td>
							<td align="center"><span class="Titre_violet"> Date </span></td>
							<td align="center"><span class="Titre_violet"> Stock </span></td>
							<td align="center"><span class="Titre_violet"> S</span></td>
					  </tr>';
				?>
<?php 
//----------------------------
// Recherche des concommations + Entr&eacute;e Locale + Etranger + March&eacute;e
//----------------------------
		$req_bcn="
		select beetre.becod,beetre.beexe,beetrd.beqte,beetre.bedate date from beetre,beetrd
		where beetrd.artcod = ".$code." and beetre.becod=beetrd.becod and beetre.beexe=beetrd.beexe and beetre.beexe=".$_SESSION['exe']."
		union all 
		select bemarchee.becod,bemarchee.beexe,bemarched.beqte,bemarchee.bedate date from bemarchee,bemarched
		where bemarched.artcod = ".$code." and bemarchee.becod=bemarched.becod and bemarchee.beexe=bemarched.beexe and bemarchee.beexe=".$_SESSION['exe']."
		union all 
		select bee.becod,bee.beexe,bed.beqte,bee.bedate date from bee,bed
		where bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe and bee.beexe=".$_SESSION['exe']."
		union all 
		select bcne.bcncod,bcne.bcnexe,bcnd.bcnqliv,bcne.bcndate date from bcnd,bcne 
		where bcnd.artcod = ".$code." and bcne.bcncod=bcnd.bcncod and bcne.bcnexe=bcnd.bcnexe and bcne.bcnexe=".$_SESSION['exe']." and bcnd.etboncod=8
		order by date";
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
		$bcndate_fr=$jj.'/'.$mm.'/'.$aa;	

$req_test="select bee.becod,bee.beexe,bed.beqte,bee.bedate from bee,bed
	 where bee.becod = ".$bcncod." and bee.beexe = ".$bcnexe." and bee.bedate=".$bcndate." and bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe ";
	$res_test=odbc_exec($cnx,$req_test);
if ( odbc_fetch_row($res_test) != null )
	{
		$type="E Loc";
		$stk_mouv=$stk_mouv+$bcnqliv;
	}
else
	{
$req_test2="select beetre.becod,beetre.beexe,beetrd.beqte,beetre.bedate from beetre,beetrd
	 where beetre.becod = ".$bcncod." and beetre.beexe = ".$bcnexe." and beetre.bedate=".$bcndate." and beetrd.artcod = ".$code." and beetre.becod=beetrd.becod and beetre.beexe=beetrd.beexe ";
	$res_test2=odbc_exec($cnx,$req_test2);
	if ( odbc_fetch_row($res_test2) != null )
		{
		$type="E Etr";
		$stk_mouv=$stk_mouv+$bcnqliv;
		}
	else
		{
$req_test3="select bemarchee.becod,bemarchee.beexe,bemarched.beqte,bemarchee.bedate from bemarchee,bemarched
	 where bemarchee.becod = ".$bcncod." and bemarchee.beexe = ".$bcnexe." and bemarchee.bedate=".$bcndate." and bemarched.artcod = ".$code." and bemarchee.becod=bemarched.becod and bemarchee.beexe=bemarched.beexe ";
	$res_test3=odbc_exec($cnx,$req_test3);
		if ( odbc_fetch_row($res_test3) != null )
			{
				$type="E Mar";
				$stk_mouv=$stk_mouv+$bcnqliv;
			}
		else
			{
				$type="C";
				$stk_mouv=$stk_mouv-$bcnqliv;
			}
		}
	}
		echo '<tr>
				<td align="center">'.$type.'</td>
				<td align="right">'.$bcncod.'/'.$bcnexe.'</td>
				<td align="right">'. 1* $bcnqliv.'</td>
				<td align="center">'.$bcndate_fr.'</td>
				<td align="right">'.$stk_mouv.'</td>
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

echo "<table align='center'><tr><td><a href=\"edit_eta_artstk.php?code=".$code."\" target=\"_blank\">Imprimer</a></td></tr></table>";
?>
</body>
</html>