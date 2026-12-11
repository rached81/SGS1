<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$code='';
$smag=4610;

$mag_dem="";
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
		<td><div align="center" class="Titre_bleu"><p>Fiche des articles  ( 4610 )</p></div></td>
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
    <tr align="center">
     <!-- <td>&nbsp;</td>-->
      <td width="25%" colspan="4"><input type="submit" value="Chercher" name="chercher"/></td>
      <!--<td width="25%"><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>-->
      <!--<td width="25%"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>-->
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
				
				$reqg="select STKINIT, STKENT , STKSORT , STKACT from stk where magcod=".$smag." and artcod=".$code." and STKEXE=".$_SESSION['exe'];
				$curg= odbc_exec($cnx,$reqg);
				$inig =odbc_result($curg,1);
				$entg =odbc_result($curg,2);
				$sortg =odbc_result($curg,3);
				$fing =odbc_result($curg,4);

				echo ' <table width="100%" align="center"><tr><td><table align="center" width="80%"><tr><td align="center" colspan="8"><span class="Libelle"> Fiche de article :  </span><span class="Titre_bleu">'.$code.' : "'.$nom.'"</samp></td></tr><tr><td colspan="8"> &nbsp;</td></tr>';
				echo '<tr>
					<td width="15%" ><span class="Libelle" >Stock Initial : </span></td>
					<td>'.$inig.'</td>
					<td width="15%"><span class="Libelle"> Entr&eacute;e en Stock: </span></td>
					<td>'.$entg.'</td><td width="15%"><span class="Libelle">Stock de Sortie : </span></td>
					<td>'.$sortg.'</td><td width="15%"><span class="Libelle">Stock Final : </span></td>
					<td>'.$fing.'</td>
						</tr></table></td></tr><tr><td>';
			
				echo '<table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">';
				echo '<tr>
							<td align="center"><span class="Titre_violet"> Code </span></td>
							<td align="center"><span class="Titre_violet"> Code BTI/BE </span></td>
							<td align="center"><span class="Titre_violet"> Mag Demandeur </span></td>
							<td align="center"><span class="Titre_violet"> Qte </span></td>
							<td align="center"><span class="Titre_violet"> Date </span></td>
							<td align="center"><span class="Titre_violet"> Stock </span></td>
					  </tr>';
				?>
				
<?php 
//	$req_bcn="select bcne.bcncod,bcne.bcnexe,bcnd.bcnqliv,bcne.bcndate from bcnd,bcne  where bcnd.artcod = ".$code." and bcne.bcncod=bcnd.bcncod and bcne.bcnexe=bcnd.bcnexe order by bcne.bcndate";
/*
	$req_bcn="select bee.becod,bee.beexe,bed.beqte,bee.bedate AS as_date,bee.magcod from bee,bed
	 where bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe
	 union all 
	 select btie.bticod,btie.btiexe,btid.btiqliv,btie.btidliv AS as_date,btie.magdem from btie,btid
	 where btid.artcod = ".$code." and btie.bticod=btid.bticod and btie.btiexe=btid.btiexe order by as_date";*/
//	 order by bcne.bcndate";
		$req_bcn="
		select bcneB.bcncod,bcneB.bcnexe,bcndB.bcnqliv,bcneB.bcndate date,BCNEB.MAGCOD dem1 from bcndB,bcneB 
		where bcndB.artcod = ".$code." and BCNEB.MAGCOD=".$smag." and bcneB.bcncod=bcndB.bcncod and bcneB.bcnexe=bcndB.bcnexe and bcneB.bcnexe=".$_SESSION['exe']." and bcndB.etboncod=8
		union all 
		select BTIE.BTICOD,BTIE.BTIEXE,BTID.BTIQLIV,BTIE.BTIDATE date ,BTIE.MAGDEM dem1 from BTID,BTIE 
		where BTID.artcod = ".$code." and BTIE.MAGDEM=".$smag." and BTIE.BTICOD=BTID.BTICOD and BTIE.BTIEXE=BTID.BTIEXE and BTIE.BTIEXE=".$_SESSION['exe']." and BTID.etboncod=14
		union all 
		select BTIE.BTICOD,BTIE.BTIEXE,BTID.BTIQLIV,BTIE.BTIDATE date,BTIE.MAGDEM dem1 from BTID,BTIE 
		where BTID.artcod = ".$code." and BTIE.MAGDES=".$smag." and BTIE.BTICOD=BTID.BTICOD and BTIE.BTIEXE=BTID.BTIEXE and BTIE.BTIEXE=".$_SESSION['exe']." and BTID.etboncod=14
		union all 
		select beetre.becod,beetre.beexe,beetrd.beqte,beetre.bedate date,BEETRE.MAGCOD dem1 from beetre,beetrd
		where beetrd.artcod = ".$code." and beetre.becod=beetrd.becod and beetre.beexe=beetrd.beexe and beetre.beexe=".$_SESSION['exe']." and MAGCOD=".$smag."
		union all 
		select bemarchee.becod,bemarchee.beexe,bemarched.beqte,bemarchee.bedate date,BEMARCHEE.MAGCOD dem1 from bemarchee,bemarched
		where bemarched.artcod = ".$code." and bemarchee.becod=bemarched.becod and bemarchee.beexe=bemarched.beexe and bemarchee.beexe=".$_SESSION['exe']." and MAGCOD=".$smag."
		union all 
		select bee.becod,bee.beexe,bed.beqte,bee.bedate date,BEE.MAGCOD dem1 from bee,bed
		where bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe and bee.beexe=".$_SESSION['exe']."
		order by date";

	$res_bcn=odbc_exec($cnx,$req_bcn);
$stk_mouv=$inig;
	while ( odbc_fetch_row($res_bcn) != null ) 
	{
		$bcncod=odbc_result($res_bcn,1);
		$bcnexe=odbc_result($res_bcn,2);
		$bcnqliv=odbc_result($res_bcn,3);
		$bcndate=odbc_result($res_bcn,4);
		
		$mag_dem=odbc_result($res_bcn,5);
		
		$aa=substr($bcndate,0,4);
		$mm=substr($bcndate,4,2);
		$jj=substr($bcndate,6,2);
		$bcndate_fr=$jj.'/'.$mm.'/'.$aa;	
	//	$magdem=odbc_result($res_bcn,5);
/*
$req_test="select bee.becod,bee.beexe,bed.beqte,bee.bedate from bee,bed
	 where bee.becod = ".$bcncod." and bee.beexe = ".$bcnexe." and bee.bedate=".$bcndate." and bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe ";
	$res_test=odbc_exec($cnx,$req_test);
if ( odbc_fetch_row($res_test) != null )
		$type="E";
else
		$type="T";

$stk_mouv=$stk_mouv-$bcnqliv;
*/

$req_test_1="select BTIE.BTICOD,BTIE.BTIEXE,BTID.BTIQLIV,BTIE.BTIDATE date from BTID,BTIE 
		where BTID.artcod = ".$code." and BTIE.MAGDEM=".$smag." and BTIE.BTICOD=BTID.BTICOD and BTIE.BTICOD=".$bcncod." and BTIE.BTIEXE=BTID.BTIEXE and BTIE.BTIEXE=".$_SESSION['exe']." and BTID.etboncod=14";
//echo $req_test_1;
	$res_test_1=odbc_exec($cnx,$req_test_1);

if ( odbc_fetch_row($res_test_1) != null )
	{
		$type="E Trs";
		$stk_mouv=$stk_mouv+$bcnqliv;
	}

$req_test_2="select BTIE.BTICOD,BTIE.BTIEXE,BTID.BTIQLIV,BTIE.BTIDATE date from BTID,BTIE 
		where BTID.artcod = ".$code." and BTIE.MAGDES=".$smag." and BTIE.BTICOD=BTID.BTICOD and BTIE.BTICOD=".$bcncod." and BTIE.BTIEXE=BTID.BTIEXE and BTIE.BTIEXE=".$_SESSION['exe']." and BTID.etboncod=14";
	$res_test_2=odbc_exec($cnx,$req_test_2);

if ( odbc_fetch_row($res_test_2) != null )
	{
		$type="S Trs";
		$stk_mouv=$stk_mouv-$bcnqliv;
	}

$req_test_3="select bcneB.bcncod,bcneB.bcnexe,bcndB.bcnqliv,bcneB.bcndate date from bcndB,bcneB 
		where bcndB.artcod = ".$code." and BCNEB.MAGCOD=".$smag." and bcneB.bcncod=bcndB.bcncod and BCNE.BCNCOD=".$bcncod." and bcneB.bcnexe=bcndB.bcnexe and bcneB.bcnexe=".$_SESSION['exe']." and bcndB.etboncod=8";
//echo $req_test_3;
	$res_test_3=odbc_exec($cnx,$req_test_3);

if ( odbc_fetch_row($res_test_3) != null )
	{
		$type="S Cons";
		$stk_mouv=$stk_mouv-$bcnqliv;
		$mag_dem="";
	}

$req_test_4="select beetre.becod,beetre.beexe,beetrd.beqte,beetre.bedate date from beetre,beetrd
		where beetrd.artcod = ".$code." and beetre.becod=beetrd.becod and beetre.beexe=beetrd.beexe and beetre.BECOD=".$bcncod." and beetre.beexe=".$_SESSION['exe'];
//echo $req_test_3;
	$res_test_4=odbc_exec($cnx,$req_test_4);

if ( odbc_fetch_row($res_test_4) != null )
	{
		$type="E Etr";
		$stk_mouv=$stk_mouv+$bcnqliv;
		$mag_dem="";
	}

$req_test_5="select bemarchee.becod,bemarchee.beexe,bemarched.beqte,bemarchee.bedate date from bemarchee,bemarched
		where bemarched.artcod = ".$code." and bemarchee.becod=bemarched.becod and bemarchee.beexe=bemarched.beexe and bemarchee.BECOD=".$bcncod." and bemarchee.beexe=".$_SESSION['exe'];
//echo $req_test_3;
	$res_test_5=odbc_exec($cnx,$req_test_5);

if ( odbc_fetch_row($res_test_5) != null )
	{
		$type="E Mar";
		$stk_mouv=$stk_mouv+$bcnqliv;
		$mag_dem="";
	}

$req_test_6="select bee.becod,bee.beexe,bed.beqte,bee.bedate date from bee,bed
		where bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe and bee.BECOD=".$bcncod." and bee.beexe=".$_SESSION['exe'];
//echo $req_test_3;
	$res_test_6=odbc_exec($cnx,$req_test_6);

if ( odbc_fetch_row($res_test_6) != null )
	{
		$type="E Loc";
		$stk_mouv=$stk_mouv+$bcnqliv;
	}

		echo '<tr align="center">
				<td>'.$type.'</td>
				<td align="right">'.$bcncod.'/'.$bcnexe.'</td>
				<td>'.$mag_dem.'</td>
				<td align="right">'.$bcnqliv.'</td>
				<td>'.$bcndate_fr.'</td>
				<td>'.$stk_mouv.'</td>
			  </tr>';
//				<td>'.$magdem.'</td>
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