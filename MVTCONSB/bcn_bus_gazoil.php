<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
require_once("../classes/dao/exercice.php");
$exeacc=date("Y");
//--- recherche du service utilisateur
$util=$_SESSION['login'];
 if($util!="wag19090" && $util!="lal14747" && $util!="mimsou" && $util!="moh11848"): ?>
<div style="text-align:center;font-size: 18px;color: #ff0033;font-weight: bold;margin-top: 150px;">
    Cette fonctionnalité est maintenant disponible sur la nouvelle version de SGS 2.0
</div>
<div style="text-align:center;font-size: 18px;color: #000;font-weight: bold;margin-top: 10px;">
    Lien vers la nouvelle version : <a target="_blank" href="http://10.0.2.1/INVENTAIRE">10.0.2.1/INVENTAIRE</a> <span  style="color: #ff0033;">(ouvrire avec firefox ou chrome)</span><br><br>
    <span  style="font-size: 14px;">
    Si vous avez un probléme n'hézitez pas a contacter le sevice developpement sur les numéros suivant : 29345911 - 95458541
    </span>
</div>
<?php die(); ?>
<?php endif; ?>
<?php
$srv =0;
envusr($dbsgs,$srv,$prof,$mag);

?>
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Gestion Demande BCN BUS</title>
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
			<div class="full_width big" align="center">Consommation Carburant & Lubrifiant (Réseau Bus) </div>
			
		<?php if(!exe_closed($_SESSION["exe"]))
		echo "<h1>Nouvelle Consommation</h1>
			<p align=\"center\">
			<input class=\"pastelButton\" type=\"button\" name=\"srv\" value=\"Nouvelle Consommation du d&eacute;p&ocirc;t\" 
			onClick=\"javascript:window.location ='./valider_bcn_bus_gazoil.php';\"\>
    		<input class=\"pastelButton\" type=\"button\" name=\"parc\" value=\"Nouvelle Consommation d'autres d&eacute;p&ocirc;ts\" 
			onClick=\"javascript:window.location ='./valider_bcn_bus_gazoil_i.php';\"\>
		 </p>"; ?>
		<h1>Liste des Consommations</h1>
			<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example">
	<thead>
		<tr>
			<th>N° BCN</th>
            <th>N° BM</th>
			<th>Magasin</th>
			<th>Date de cr&eacute;ation</th>
			<th>&nbsp;</th>
		</tr>
	</thead>
	<tbody>
	<?php
			$clemag = substr($mag,2,1);
			$min = $clemag.'9000000';
			$max = $clemag.'9999999';
			$reqbcn="SELECT A.BCNCOD, A.MAGCOD, A.BCNDATE, A.BCNEXE, B.BM 
			         FROM BCNEB A JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE
					 WHERE BCNEXE = ".$_SESSION['exe']." AND ETBONCOD = 8 AND A.MAGCOD =".$mag.
					" AND A.BCNCOD BETWEEN ".$min." AND ".$max;
			$stmt = $dbsgs->prepare($reqbcn);
			$stmt->execute();
			$i=0;
			while($row_bcn = $stmt->fetch())
			{
			 	$dt = $row_bcn[2];
				if(fmod($i,2) == 0)
					$class = "radeA";
				else
					$class = "gradeB";
				echo '
				<tr class="'.$class.'">
					<td align = "right">'.$row_bcn[0].'</td>
					<td align = "right">'.$row_bcn[4].'</td>
					<td align = "right">'.$row_bcn[1].'</td>
					<td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
					<td><img src="../images/printer.png" width="21" height="18" title="Imprimer" 
						onClick="javascript:window.open(\'print_bcn_bus_v.php?bcncod='.$row_bcn[0].'\');"></td>
				</tr>';
				$i++;
			}
	?>
	</tbody>
	<tfoot>
		<tr>
			<th>N° BCN</th>
            <th>N° BM</th>
			<th>Magasin</th>
			<th>Date de cr&eacute;ation</th>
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