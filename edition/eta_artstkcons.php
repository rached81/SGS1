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

<body>
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Titre_bleu">Fiche du Stock des articles</div></td>
</tr>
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
if(isset($_POST['chercher']))
{
		$code=$_POST["code"];
/*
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
				$inig =odbc_result($curg,1);
				$entg =odbc_result($curg,2);
				$sortg =odbc_result($curg,3);
				$fing =odbc_result($curg,4);
				//echo $reqg.'ini'.$inig;
				echo ' <table width="100%" align="center"><tr><td><table align="center" width="80%"><tr><td align="center" colspan="8"><span class="Libelle"> Fiche de article :  </span><span class="Titre_bleu">'.$code.' : "'.$nom.'"</samp></td></tr><tr><td colspan="8"> &nbsp;</td></tr>';
				echo '<tr><td width="15%" ><span class="Libelle" >Stock Initial : </span></td><td>'.$inig.'</td><td width="15%"><span class="Libelle"> Entr&eacute;e en Stock: </span></td><td>'.$entg.'</td><td width="15%"><span class="Libelle">Stock de Sortie : </span></td><td>'.$sortg.'</td><td width="15%"><span class="Libelle">Stock Final : </span></td><td>'.$fing.'</td></tr></table></td></tr><tr><td></td></tr><tr><td>';
			
				echo '<table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">';
				echo '<tr> <td align="center"><span class="Titre_violet"> Code Magasin</span></td> <td align="center"><span class="Titre_violet"> Stock Initial </span></td> <td align="center"><span class="Titre_violet"> Entr&eacute;e en Stock  </span></td><td align="center"><span class="Titre_violet"> Stock de Sortie </span></td> <td align="center"><span class="Titre_violet"> Stock Final</span></td></tr>';
				
				$req1="select * from mag where ETATCOD = 1 order by magcod";
				$cur1= odbc_exec($cnx,$req1);
				while (odbc_fetch_row($cur1))     
				{
					$codmag =odbc_result($cur1,1);
					$nommag =odbc_result($cur1,2);
					$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
					$reqstk="select * from stk where artcod =".$code." and magcod =".$codmag." and STKEXE=".$_SESSION['exe'];
					$curstk= odbc_exec($cnx,$reqstk);
					if(odbc_fetch_row($curstk) != null )
					{
						$ini =odbc_result($curstk,4);
						$inidate =odbc_result($curstk,5);
						$ent =odbc_result($curstk,6);
						$sort =odbc_result($curstk,7);
						$fin =odbc_result($curstk,8);
					}
					else
					{
						$ini='--';
						$ent='--';
						$sort='--';
						$fin='--';
					}
					echo '<tr bgcolor="'.$bgcolor.'" align="right"><td>'.$codmag.'</td><td>'.$ini.' </td><td>'.$ent.' </td><td>'.$sort.' </td><td>'.$fin.' </td></tr>';	
												
				}
				echo '</table></td></tr></table>';
				?>
				<?php }	
		}
	}
}*/

	$req_c1="select sum(STKSORT) from stk where artcod=".$code." and magcod BETWEEN 4620 and 4690 and STKEXE=".$_SESSION['exe'];
	$res_c1= odbc_exec($cnx,$req_c1);
	$qt_c1 = odbc_result($res_c1,1);

	$an2 = $_SESSION['exe']-1 ;
	$req_c2="select sum(STKSORT) from stk where artcod=".$code." and magcod BETWEEN 4620 and 4690 and STKEXE=".$an2;
	$res_c2= odbc_exec($cnx,$req_c2);
	$qt_c2 = odbc_result($res_c2,1);


	$an3 = $_SESSION['exe']-2 ;
	$req_c3="select sum(STKSORT) from stk where artcod=".$code." and magcod BETWEEN 4620 and 4690 and STKEXE=".$an3;
	$res_c3= odbc_exec($cnx,$req_c3);
	$qt_c3 = odbc_result($res_c3,1);
//--------------Commande----------------------
	$req_co1="select COUNT(contcod) from contd where artcod=".$code." and contexe=".$_SESSION['exe'];
	$res_co1= odbc_exec($cnx,$req_co1);
	$nb_co1 = odbc_result($res_co1,1);

	$req_co2="select COUNT(contcod) from contetrd where artcod=".$code." and contexe=".$_SESSION['exe'];
	$res_co2= odbc_exec($cnx,$req_co2);
	$nb_co2 = odbc_result($res_co2,1);

	$req_co3="select COUNT(BCCOD) from BCD where artcod=".$code." and BCEXE=".$_SESSION['exe'];
	$res_co3= odbc_exec($cnx,$req_co3);
	$nb_co3 = odbc_result($res_co3,1);

	$req_co4="select COUNT(BCCOD) from BCETRD where artcod=".$code." and BCEXE=".$_SESSION['exe'];
	$res_co4= odbc_exec($cnx,$req_co4);
	$nb_co4 = odbc_result($res_co4,1);

//--------------------------------------------
}
?>
<br>
<table align="center" width="50%" border="1">
	<tr align="center">
		<td><?php echo $_SESSION['exe'];?></td>
		<td><?php echo $_SESSION['exe']-1;?></td>
		<td><?php echo $_SESSION['exe']-2;?></td>
	</tr>
	<tr align="center">
		<td><?php echo $qt_c1 ;?></td>
		<td><?php echo $qt_c2 ;?></td>
		<td><?php echo $qt_c3 ;?></td>
	</tr>
</table>
<!---------------------------------->
<table align="center" width="50%" border="1">
	<tr align="center">
		<td>Cont local</td>
		<td>Cont Etraner</td>
		<td>BC Local</td>
		<td>BC Etraner</td>
	</tr>
	<tr align="center">
		<td><?php echo $nb_co1 ;?></td>
		<td><?php echo $nb_co2 ;?></td>
		<td><?php echo $nb_co3 ;?></td>
		<td><?php echo $nb_co4 ;?></td>
	</tr>
</table>
<?php


?>
</body>
</html>