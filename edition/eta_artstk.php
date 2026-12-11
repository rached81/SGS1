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
	<td><div align="center" class="Titre_bleu">
	  <p>Fiche du Stock des articles globale et par magasin </p>
	</div></td>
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
				<table width="90%" align="center"><tr><td align="center"><span class="Libelle">Liste des Demandes d'Approvisionnements</span></td></tr>
			<tr><td  width="100%">
			<table width="100%" border="1" align="center" cellpadding="0" cellspacing="0">
			  <tr align="center">
			<td>Num DApp</td>
			<td>Exe DApp</td>
			<td>Qte Dem</td>
			<td>Qte Liv</td>
			<td>Date</td>
			<td>Urgence</td>
			<td>Type</td>
			<td>Etat</td>
			<td>B.C</td>
			<td>Date BC </td>
			<td width="200">Frs</td>
			<td width="30">Qte Com </td>
			
			</tr>
				<?php 
			// recherche des DApp de l'article et leur etat!!
				$reqdapp="select dape.dapcod, dape.dapexe, dape.DAPDAT, dape.URGENT, dapd.ETBONCOD, dape.TACHACOD, dapd.ARTCOD, dapd.QTECOM, dapd.QTELIV from dape, dapd where dape.dapcod=dapd.dapcod and dape.dapexe=dapd.dapexe and dapd.artcod=".$code." order by dape.dapexe, dape.dapcod";
				//echo $reqdapp;
				$curdapp=odbc_exec($cnx,$reqdapp);
				if ( odbc_fetch_row($curdapp) != null ) 
				{
					$bccod=0;
					$bcexe=0;
					$frscod=0;
					$nomfrs='';
					$dappcod=odbc_result($curdapp,1);
					$dappexe=odbc_result($curdapp,2);
					$dappdate=substr(odbc_result($curdapp,3),6,2).'/'.substr(odbc_result($curdapp,3),4,2).'/'.substr(odbc_result($curdapp,3),0,4);
					$dappurg=odbc_result($curdapp,4);
					$dappetat=odbc_result($curdapp,5);
					$dapptyp=odbc_result($curdapp,6);
					$dappart=odbc_result($curdapp,7);
					$dappqte=odbc_result($curdapp,8);
					$dappqteliv=odbc_result($curdapp,9);
					
					if($dappurg==0)
					$urg='Normale';
					else
					$urg='Urgente';
					if($dapptyp==1)
					$typ='Locale';
					else
					$typ='Etranger';
					$reqetat="select ETBONLIB from ETATBON where ETBONCOD=".$dappetat;
					$curetat= odbc_exec($cnx,$reqetat);
					$etatlib= odbc_result($curetat,1);
					//  recherche des BC si il existe !!*
					
					echo '<tr><td>'.$dappcod.'</td><td>'.$dappexe.'</td><td align="right">'.number_format($dappqte,0,',','.').'</td><td align="right">'.number_format($dappqteliv,0,',','.').'</td><td>'.$dappdate.'</td><td>'.$urg.'</td><td>'.$typ.'</td><td>'.$etatlib.'</td><td colspan="4"><table width="100%">';					
					
					if($dapptyp==1)
					$reqdp="select * from dpd where dapcod=".$dappcod." and dapexe=".$dappexe." and artcod=".$code;
					else if($dapptyp==2)
					$reqdp="select * from dpetrd where dapcod=".$dappcod." and dapexe=".$dappexe." and artcod=".$code;
					$curdp=odbc_exec($cnx,$reqdp);
					if ( odbc_fetch_row($curdp) != null ) 
					{
						$dpcod=odbc_result($curdp,1);
						$dpexe=odbc_result($curdp,2);
						if($dapptyp==1)
						$reqbc="select bce.BCCOD, bce.BCEXE,   bce.FRSCOD, bce.ETATCOD, bcd.BCQTE , bce.BCDATE from bce, bcd where bce.BCCOD= bcd.BCCOD and bce.BCexe= bcd.BCexe and  bce.dpcod=".$dpcod." and bce.dpexe=".$dpexe." and bcd.artcod=".$code." and bce.ETATCOD in ( 1,3,4)";
						else if($dapptyp==2)
						$reqbc="select bcetre.BCCOD, bcetre.BCEXE, bcetre.FRSCOD, bcetre.ETATCOD , bcetrd.BCQTE ,  bcetre.BCDATE  from bcetre, bcetrd where bcetre.BCCOD= bcetrd.BCCOD and bcetre.BCexe= bcetrd.BCexe and  bcetre.dpcod=".$dpcod." and bcetre.dpexe=".$dpexe." and bcetrd.artcod=".$code." and bcetre.ETATCOD in ( 1,3,4)";
						//echo $reqbc;
						$curbc=odbc_exec($cnx,$reqbc);
						while (odbc_fetch_row($curbc))
						{
							$bccod=odbc_result($curbc,1);
							$bcexe=odbc_result($curbc,2);
							$frscod=odbc_result($curbc,3);
							$bcetat=odbc_result($curbc,4);
							$bcqte=odbc_result($curbc,5);
							$bcdate=substr(odbc_result($curbc,6),6,2).'/'.substr(odbc_result($curbc,6),4,2).'/'.substr(odbc_result($curbc,6),0,4);
							$reqfrs="select * from frs where FRSCOD=".$frscod;
							$curfrs=odbc_exec($cnx,$reqfrs);
							$nomfrs=substr(odbc_result($curfrs,2),0,20);
							$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
							echo '<tr bgcolor="'.$bgcolor.'"><td align="right">'.$bccod.'/'.$bcexe.'</td><td align="right" width="70">'.$bcdate.'</td><td>'.$frscod.' : '.$nomfrs.'</td>
							<td align="right" width="27">'.number_format($bcqte,0,',','.').'</td>
							</tr>';
						
						}
						echo '</table></td></tr>';
						
					}
					else
				echo '</table></td></tr>';
					
			?>
			
			
			<?php while (odbc_fetch_row($curdapp))     
			{
				$bccod=0;
				$bcexe=0;
				$frscod=0;
				$nomfrs='';
				$dappcod=odbc_result($curdapp,1);
				$dappexe=odbc_result($curdapp,2);
				$dappdate=substr(odbc_result($curdapp,3),6,2).'/'.substr(odbc_result($curdapp,3),4,2).'/'.substr(odbc_result($curdapp,3),0,4);
				$dappurg=odbc_result($curdapp,4);
				$dappetat=odbc_result($curdapp,5);
				$dapptyp=odbc_result($curdapp,6);
				$dappart=odbc_result($curdapp,7);
				$dappqte=odbc_result($curdapp,8);
				$dappqteliv=odbc_result($curdapp,9);
				if($dappurg==0)
				$urg='Normale';
				else
				$urg='Urgente';
				if($dapptyp==1)
				$typ='Locale';
				else
				$typ='Etranger';
				$reqetat="select ETBONLIB from ETATBON where ETBONCOD=".$dappetat;
				$curetat= odbc_exec($cnx,$reqetat);
				$etatlib= odbc_result($curetat,1);
				echo '<tr><td>'.$dappcod.'</td><td>'.$dappexe.'</td><td align="right">'.number_format($dappqte,0,',','.').'</td><td align="right">'.number_format($dappqteliv,0,',','.').'</td><td>'.$dappdate.'</td><td>'.$urg.'</td><td>'.$typ.'</td><td>'.$etatlib.'</td><td colspan="4"><table width="100%">';					
					
				//  recherche des BC si il existe !!*
					if($dapptyp==1)
					$reqdp="select * from dpd where dapcod=".$dappcod." and dapexe=".$dappexe." and artcod=".$code;
					else if($dapptyp==2)
					$reqdp="select * from dpetrd where dapcod=".$dappcod." and dapexe=".$dappexe." and artcod=".$code;
					$curdp=odbc_exec($cnx,$reqdp);
					if ( odbc_fetch_row($curdp) != null ) 
					{
						$dpcod=odbc_result($curdp,1);
						$dpexe=odbc_result($curdp,2);
						if($dapptyp==1)
						$reqbc="select bce.BCCOD, bce.BCEXE,   bce.FRSCOD, bce.ETATCOD, bcd.BCQTE, bce.BCDATE  from bce, bcd where bce.BCCOD= bcd.BCCOD and bce.BCexe= bcd.BCexe and  bce.dpcod=".$dpcod." and bce.dpexe=".$dpexe." and bcd.artcod=".$code." and bce.ETATCOD in ( 1,3,4)";
						else if($dapptyp==2)
						$reqbc="select bcetre.BCCOD, bcetre.BCEXE, bcetre.FRSCOD, bcetre.ETATCOD ,bcetrd.BCQTE , bcetre.BCDATE  from bcetre, bcetrd where bcetre.BCCOD= bcetrd.BCCOD and bcetre.BCexe= bcetrd.BCexe and  bcetre.dpcod=".$dpcod." and bcetre.dpexe=".$dpexe." and bcetrd.artcod=".$code." and bcetre.ETATCOD in ( 1,3,4)";
						//echo $reqbc;
						$curbc=odbc_exec($cnx,$reqbc);
						while (odbc_fetch_row($curbc))
						{
							$bccod=odbc_result($curbc,1);
							$bcexe=odbc_result($curbc,2);
							$frscod=odbc_result($curbc,3);
							$bcetat=odbc_result($curbc,4);
							$bcqte=odbc_result($curbc,5);
							$bcdate=substr(odbc_result($curbc,6),6,2).'/'.substr(odbc_result($curbc,6),4,2).'/'.substr(odbc_result($curbc,6),0,4);
							$reqfrs="select * from frs where FRSCOD=".$frscod;
							$curfrs=odbc_exec($cnx,$reqfrs);
							$nomfrs=substr(odbc_result($curfrs,2),0,20);
							echo '<tr bgcolor="'.$bgcolor.'"><td align="right">'.$bccod.'/'.$bcexe.'</td><td align="right" width="70">'.$bcdate.'</td><td>'.$frscod.' : '.$nomfrs.'</td><td align="right" width="28">'.number_format($bcqte,0,',','.').'</td></tr>';
						
						}
						echo '</table></td></tr>';
						}
						else
							echo '</table></td></tr>';
			 }	?>
			</table>
			<?php }	
		}
	}
echo "<table align='center'><tr><td><a href=\"edit_eta_artstk.php?code=".$code."\" target=\"_blank\">Imprimer</a></td></tr></table>";
}
?>
</body>
</html>