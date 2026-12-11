<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

//validation de la gestion des devises
if(isset($_POST['valider']))
{
	$login=$_SESSION['login'];

	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];

	if (empty($coddp))
	{
	?>
		<script language="JavaScript">
			alert("Veuillez vérifier les données : Num DP vide ");
		</script>
	<?php
	}
	else
	{
		//verifier existance de la DP/DAM
	$req_dp="select count(*) from DPDAME where dpcod =".$coddp." and dpexe=".$exedp;
	$res_dp= odbc_exec($cnx,$req_dp);
	$nb_dp= odbc_result($res_dp,1);
		if ($nb_dp==0)
		{
		?>
			<script language="JavaScript">
				alert("Veuillez vérifier les données : PAS de PD avec ce numéro ");
			</script>
		<?php
		}
		else
		{
			//verifier existance d'offre pour cette DP
		$req_off="select count(*) from OFFDAMETRE where dpcod =".$coddp." and dpexe=".$exedp;
		$res_off= odbc_exec($cnx,$req_off);
		$nb_off= odbc_result($res_off,1);
echo $nb_off;
			if ($nb_off==0)
			{
			?>
				<script language="JavaScript">
				alert("Veuillez vérifier les données : PAS d'offre pour cette DP ");
				</script>
			<?php
			}
			else
			{
				//verifier TC de la DP vilide ou pas
			$req_tc="select TCVALIDE from DPDAME where dpcod =".$coddp." and dpexe=".$exedp;
			$res_tc= odbc_exec($cnx,$req_tc);
			$nb_tc= odbc_result($res_tc,1);
				if ($nb_tc==1)
				{
				// rechercher si BC et génére // etat = 1 ( afaire si obligatoire)
				?>
					<script language="JavaScript">
						alert("Tableau comparatif valide pour cette DP ");
					//	window.location='valide_bcdam_etr.php?code=<?php //echo $coddp;?>&exedp=<?php //echo $exedp;?>';
						window.location='consul_tcdam_etr.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>';
					</script>
				<?php
				}
				else
				{
				?>
					<script language="JavaScript">
						window.location='ges_devise_dam.php?code=<?php echo $coddp;?>&exedp=<?php  echo $exedp;?>';
					</script>
				<?php
				}
			}
		}	
	}
}// fin isset valider
?>
<head>
<title>Gestion Devise</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'valide_tc.php';
}
function JSRetour() { 
window.location='valide_tc.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Bleu_22_b">Validation du tableau comparatif pour DAM (TC DAM)<br>Gestion Devise</div></td></tr>
</table>
<br>
<table align="center" width="100%"><tr><td>
<fieldset><legend>DP : </legend>
<table width="100%">	
  <tr>
    <td width="20%">&nbsp;</td>
    <td width="20%"><span class="Libelle"> Code DP: </span></td>
    <td width="20%"><input type="text" name="codedp" value="<?php echo $code;?>" size="10"/></td>
	<td width="20%"><span class="Libelle">Exercice DP :</span></td>
	<td width="20%"><select name="exedp">
      <option value="<?php echo $exeacc-2;?>"><?php echo $exeacc -2;?></option>
      <option value="<?php echo $exeacc-1;?>"><?php echo $exeacc -1;?></option>
      <option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option>
	  </select></td>
  </tr>
</table>
</fieldset></td></tr> 	
</table>
<table align="center" width="50%">
	<tr align="center">
		<td rowspan="2"><input type="submit" name="valider" value="Valider"/></td>
		<td rowspan="2"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"></td>
		<td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>