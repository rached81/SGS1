<?php
session_start();
require_once("../classes/dao/exercice.php");
require_once("./crtlbcn/fct_bcn_bus.php");
if(exe_closed($_SESSION["exe"]) == true)
{
	header("Location: erreur_exe.php");
	exit();
}
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../classes/dao/bre.php");
function get_type_aff($dbsgs,$nbcn, $exe,&$pg)
{
	$req='SELECT DISTINCT AFFANALB FROM BCNDB WHERE BCNCOD = '.$nbcn.' AND BCNEXE = '.$exe;
	$stmt1 = $dbsgs->prepare($req);
	$stmt1->execute();
	if($row = $stmt1->fetch())
	{
		$pg = '';
		if (trim($row[0]) == "SVC") 
		{
			$pg = './dem_bcn_bus_srv.php?bcncod='.$nbcn;
			return "Service";
		}
		if (trim($row[0]) == "CPT")
		{
			$pg = './dem_bcn_bus_cpt.php?bcncod='.$nbcn;
			return "Compte"; 
		}
		$pg = './dem_bcn_bus_prc.php?bcncod='.$nbcn;
		return "Parc Bus/Voiture/Engein";
	}
	return "Ind�fini";
}
$exeacc=date("Y");
$dateacc = "";
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
?>
<?php $util=$_SESSION['login']; if($util!="wag19090"): ?>
<div style="text-align:center;font-size: 18px;color: #ff0033;font-weight: bold;margin-top: 150px;">
    Cette fonctionnalité est suspendu sur cette version
</div>
<div style="text-align:center;font-size: 18px;color: #000;font-weight: bold;margin-top: 10px;">
  
    <span  style="font-size: 14px;">
    Si vous avez un probléme n'hézitez pas a contacter le sevice developpement sur les numéros suivant : 29345911 - 95458541
    </span>
</div>
<?php die(); ?>
<?php endif; ?>
<head>
<title>Bon de retour</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
		</style>

<script type="text/javascript" language="javascript" src="../JQuery/js/jquery.dataTables.js"></script>
		<script type="text/javascript" charset="utf-8">
			$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
		</script>
		<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">
	<div id="container">
			<div class="full_width big" align="center">
				Bon de retour sur un B.C.N valid&eacute;s <br>
				(R&eacute;seau Bus) </div>
		<h1>Nouveau bon de retour</h1>
<form name="frm" id="frm" action="" method="POST">
<table width="100%" align="center">
	<tr>
		<td width="20%"><div align="right"><span class="Libelle">N&deg;B.C.N:</span></div></td>
        <td width="20%"><input type="text" name="bcncod" size="8" value=""/></td>
        <td width="20%"><div align="right"><span class="Libelle">N&deg;B.M:</span></div></td>
        <td width="20%"><input type="text" name="nbm" size="6" value=""/></td>
        <td width="20%">
        	<input  class="pastelButton3" type="button" name="valider" value="Valider" onClick='javascript:window.location ="./valider_br.php?bcncod="+document.frm.bcncod.value+"&nbm="+document.frm.nbm.value;'/>
		</td>
     </tr>
</table>
</form>
<h1>Liste des bon de retour</h1>
			<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example">
	<thead>
		<tr>
			<th>N&deg;BCN</th>
            <th>N&deg;BM</th>
			<th>Type d'affectation</th>
			<th>Magasin</th>
			<th>Date de validation</th>
            <th>Date de bon de retour</th>
			<th>&nbsp;</th>
		</tr>
	</thead>
	<tbody>
	<?php
			$reqbcn="SELECT A.BCNCOD, A.MAGCOD, A.BCNDVAL, A.BCNEXE, B.BM 
			         FROM BCNEB A JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE 
					 WHERE BCNEXE = ".$_SESSION['exe']." AND ETBONCOD = 8 AND A.MAGCOD =".$mag;
			$stmt = $dbsgs->prepare($reqbcn);
			$stmt->execute();
			$i=0;
			$bredao = new BreDao();
			while($row_bcn = $stmt->fetch())
			{
				$bre = $bredao->findById($row_bcn[0],$row_bcn[3]);
				if ($bre->brcod == 0)
					continue;
				$dtr = $bre->brdate;
				$dt = $row_bcn[2];
				if(fmod($i,2) == 0)
					$class = "radeA";
				else
					$class = "gradeB";
				$pg = '';
				echo '<tr class="'.$class.'">
					<td align = "right">'.$row_bcn[0].'</td>
					<td align = "right">'.$row_bcn[4].'</td>
					<td>'.get_type_aff($dbsgs,$row_bcn[0], $row_bcn[3],$pg).'</td>
					<td align = "right">'.$row_bcn[1].'</td>';
				echo '<td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
				<td align = "right">'.substr($dtr,6,2).'/'.substr($dtr,4,2).'/'.substr($dtr,0,4).'</td>
				<td><img src="../images/printer.png" width="21" height="18" title="Imprimer" onClick="javascript:window.open(\'consult_br.php?bcncod='.$row_bcn[0].'\');"></td>
				</tr>';
				$i++;
			}
	?>
	</tbody>
	<tfoot>
		<tr>
			<th>N&deg;BCN</th>
            <th>N&deg;BM</th>
			<th>Type d'affectation</th>
			<th>Magasin</th>
			<th>Date de validation</th>
            <th>Date de bon de retour</th>
			<th>&nbsp;</th>
		</tr>
	</tfoot>
</table>
			</div>	
		</div>
		</div>
		<div class="spacer">
			  <style type="text/css">
				@import "../css/shCore.css";
			  </style>
			  <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
	</div>	
		<table align="center" width="80%">
		<tr>
			<td><img src="../images/bas.gif" width="1024" height="4"></td>
		</tr>
		</table>
</body>