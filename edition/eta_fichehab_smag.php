<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$code='';

$smag=$_REQUEST['smag'];
//echo $smag;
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
		<td><div align="center" class="Titre_bleu">
		  <p> Fiche  des articles d'habillement Magasin <span class="Titre_violet"><?php echo $smag;?> </p>
		  <p>Exercice <span class="Titre_violet"><?php echo $_SESSION['exe'];?></span></p>
		</div></td>
	</tr>
	<tr align="center">
		<td>&nbsp;</td>
	</tr>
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
      <td colspan="3"><input type="text" name="code" value="<?php echo $code;?>"/>
	  <input type="hidden" name="smag" value="<?php echo $smag;?>"></td>
    </tr>
    <tr align="center">
      <td>&nbsp;</td>
      <td width="25%"><input type="submit" value="Chercher" name="chercher"/></td>
      <td width="25%"><!--<input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/>--></td>
      <td width="25%"><!--<input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/>--></td>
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
// requette de base				
//				$reqg="select sum(STKINIT), sum(STKENT) , sum(STKSORT) , sum(STKACT) from stk where artcod=".$code." and STKEXE=".$_SESSION['exe'];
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
		</tr>
	</table></td></tr><tr><td>';
			
				echo '<table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">';
				echo '<tr>
							<td align="center"><span class="Titre_violet"> Type </span></td>
							<td align="center"><span class="Titre_violet"> N&deg; BTI/BCN </span></td>
							<td align="center"><span class="Titre_violet"> Qte </span></td>
							<td align="center"><span class="Titre_violet"> Date </span></td>
							<td align="center"><span class="Titre_violet"> Stock </span></td>
					  </tr>';
				?>
<?php 
//----------------------------
// Recherche des consommations + Entr&eacute;e Locale + Etranger + March&eacute;e
//----------------------------
/*
		$req_bcn="select bcne.bcncod,bcne.bcnexe,bcnd.bcnqliv,bcne.bcndate date from bcnd,bcne 
		where bcnd.artcod = ".$code." and bcne.bcncod=bcnd.bcncod and bcne.bcnexe=bcnd.bcnexe and bcne.bcnexe=".$_SESSION['exe']." and bcnd.etboncod=8
		union all 
		select beetre.becod,beetre.beexe,beetrd.beqte,beetre.bedate date from beetre,beetrd
		where beetrd.artcod = ".$code." and beetre.becod=beetrd.becod and beetre.beexe=beetrd.beexe and beetre.beexe=".$_SESSION['exe']."
		union all 
		select bemarchee.becod,bemarchee.beexe,bemarched.beqte,bemarchee.bedate date from bemarchee,bemarched
		where bemarched.artcod = ".$code." and bemarchee.becod=bemarched.becod and bemarchee.beexe=bemarched.beexe and bemarchee.beexe=".$_SESSION['exe']."
		union all 
		select bee.becod,bee.beexe,bed.beqte,bee.bedate date from bee,bed
		where bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe and bee.beexe=".$_SESSION['exe']." order by date";
*/
//+++++++++++++++++++++++++
/*		$req_bcn="
		select bcnhabe.bcncod,bcnhabe.bcnexe,bcnhabd.bcnqliv,bcnhabe.bcndate date from bcndB,bcneB 
		where bcnhabd.artcod = ".$code." and bcnhabe.MAGCOD=".$smag." and bcnhabe.bcncod=bcnhabd.bcncod and bcnhabe.bcnexe=bcnhabd.bcnexe and bcnhabe.bcnexe=".$_SESSION['exe']." and bcnhabd.etboncod=8
		union all 
		select BTIEB.BTICOD,BTIEB.BTIEXE,BTIDB.BTIQLIV,BTIEB.BTIDATE date from BTIDB,BTIEB 
		where BTIDB.artcod = ".$code." and BTIEB.MAGDEM=".$smag." and BTIEB.BTICOD=BTIDB.BTICOD and BTIEB.BTIEXE=BTIDB.BTIEXE and BTIEB.BTIEXE=".$_SESSION['exe']." and BTIDB.etboncod=14 order by date";
*/
//+++++++++++++++++++++++++
		$req_bcn="
		select bemarchee.becod,bemarchee.beexe,bemarched.beqte,bemarchee.bedate date from bemarchee,bemarched
		where bemarched.artcod = ".$code." and bemarchee.becod=bemarched.becod and bemarchee.beexe=bemarched.beexe and bemarchee.beexe=".$_SESSION['exe']." and MAGCOD=".$smag."
		union all 
		select bcnhabe.bcncod,bcnhabe.bcnexe,bcnhabd.bcnqliv,bcnhabe.BCNDVAL date from bcnhabd,bcnhabe 
		where bcnhabd.artcod = ".$code." and bcnhabe.MAGCOD=".$smag." and bcnhabe.bcncod=bcnhabd.bcncod and bcnhabe.bcnexe=bcnhabd.bcnexe and bcnhabe.bcnexe=".$_SESSION['exe']." and bcnhabd.etboncod=8
		union all 
		select BTIE.BTICOD,BTIE.BTIEXE,BTID.BTIQLIV,BTIE.BTIDATE date from BTID,BTIE 
		where BTID.artcod = ".$code." and BTIE.MAGDEM=".$smag." and BTIE.BTICOD=BTID.BTICOD and BTIE.BTIEXE=BTID.BTIEXE and BTIE.BTIEXE=".$_SESSION['exe']." and BTID.etboncod=14
		union all 
		select BTIE.BTICOD,BTIE.BTIEXE,BTID.BTIQLIV,BTIE.BTIDATE date from BTID,BTIE 
		where BTID.artcod = ".$code." and BTIE.MAGDES=".$smag." and BTIE.BTICOD=BTID.BTICOD and BTIE.BTIEXE=BTID.BTIEXE and BTIE.BTIEXE=".$_SESSION['exe']." and BTID.etboncod=14
		order by date";

//echo $req_bcn;
	$res_bcn=odbc_exec($cnx,$req_bcn);

$stk_mouv=$inig;
	while ( odbc_fetch_row($res_bcn) != null ) 
{//while 1D
		$bcncod=odbc_result($res_bcn,1);
		$bcnexe=odbc_result($res_bcn,2);
		$bcnqliv=odbc_result($res_bcn,3);
		$BCNDVAL=odbc_result($res_bcn,4);
		$aa=substr($BCNDVAL,0,4);
		$mm=substr($BCNDVAL,4,2);
		$jj=substr($BCNDVAL,6,2);
		$BCNDVAL_fr=$jj.'/'.$mm.'/'.$aa;	



//--------------------------------------------
//+++++++++++++++++++++++++
/*
$req_test_1="select BTIEB.BTICOD,BTIEB.BTIEXE,BTIDB.BTIQLIV,BTIEB.BTIDATE date from BTIDB,BTIEB 
		where BTIDB.artcod = ".$code." and BTIEB.MAGDEM=".$smag." and BTIEB.BTICOD=BTIDB.BTICOD and BTIEB.BTICOD=".$bcncod." and BTIEB.BTIEXE=BTIDB.BTIEXE and BTIEB.BTIEXE=".$_SESSION['exe']." and BTIDB.etboncod=14";
*/
//+++++++++++++++++++++++++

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


$req_test_3="select bcnhabe.bcnexe,bcnhabd.bcnqliv,bcnhabe.BCNDVAL
date from bcnhabd,bcnhabe
		where artcod = ".$code." and MAGCOD=".$smag." and bcnhabe.bcncod=bcnhabd.bcncod and BCNhabe.BCNCOD=".$bcncod." and bcnhabe.bcnexe=bcnhabd.bcnexe and bcnhabe.bcnexe=".$_SESSION['exe']." and bcnhabd.etboncod=8";
//echo $req_test_3;
	$res_test_3=odbc_exec($cnx,$req_test_3);

if ( odbc_fetch_row($res_test_3) != null )
	{
		$type="S Cons";
		$stk_mouv=$stk_mouv-$bcnqliv;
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
	

//--------------------------------------------




/*
//$req_test="select bee.becod,bee.beexe,bed.beqte,bee.bedate from bee,bed
//	 where bee.becod = ".$bcncod." and bee.beexe = ".$bcnexe." and bee.bedate=".$bcndate." and bed.artcod = ".$code." and bee.becod=bed.becod and bee.beexe=bed.beexe ";

$req_test_1="select BTIEB.BTICOD,BTIEB.BTIEXE,BTIDB.BTIQLIV,BTIEB.BTIDATE date from BTIDB,BTIEB 
		where BTIDB.artcod = ".$code." and BTIEB.MAGDEM=".$smag." and BTIEB.BTICOD=BTIDB.BTICOD and BTIEB.BTIEXE=BTIDB.BTIEXE and BTIEB.BTIEXE=".$_SESSION['exe']." and BTIDB.etboncod=14";
	$res_test_1=odbc_exec($cnx,$req_test_1);
//	echo odbc_fetch_row($res_test_1);

//if ( odbc_fetch_row($res_test_1) != null )
if ( odbc_fetch_row($res_test_1))
	{
	//	$type="E Trs";
		$stk_mouv=$stk_mouv+$bcnqliv;
	}


$req_test_2="select ,bcnhabe.bcnexe,bcnhabd.bcnqliv,bcnhabe.bcndate date from bcndB,bcneB 
		where bcnhabd.artcod = ".$code." and bcnhabe.MAGCOD=".$smag." and bcneB.bcncod=bcnhabd.bcncod and bcnhabe.bcnexe=bcnhabd.bcnexe and bcnhabe.bcnexe=".$_SESSION['exe']." and bcnhabd.etboncod=8";
	$res_test_2=odbc_exec($cnx,$req_test_2);
	echo odbc_fetch_row($res_test_2);

//if ( odbc_fetch_row($res_test_1) != null )
if ( odbc_fetch_row($res_test_2) != null )
	{
//		$type="S Cons";
		$stk_mouv=$stk_mouv-$bcnqliv;
	}
*/

/*else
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

*/
//------------affichage------
		echo '<tr>
				<td align="center">'.$type.'</td>
				<td align="right">'.$bcncod.'/'.$bcnexe.'</td>
				<td align="right">'.$bcnqliv.'</td>
				<td align="center">'.$BCNDVAL_fr.'</td>
				<td align="right">'.$stk_mouv.'</td>
			  </tr>';
	//	echo  $bcncod."/".$bcnexe."=>".$bcnqliv."du".$bcndate."<br>";
}//while F1
				echo '</table></td></tr></table>';
?>				
			<?php }	
		}
	}

//echo "<table align='center'><tr><td><a href=\"edit_eta_artstk.php?code=".$code."\" target=\"_blank\">Imprimer</a></td></tr></table>";
?>
</body>
</html>