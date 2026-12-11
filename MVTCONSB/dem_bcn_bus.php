<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
require_once("../classes/dao/exercice.php");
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
		return "Parc Bus/Voiture légère/Engein"; 
	}
	return "Indéfini";
}
$exeacc=date("Y");


//--- recherche du service utilisateur
$util=$_SESSION['login'];
$srv =0;
envusr($dbsgs,$srv,$prof,$mag);
//if(($exeacc > $_SESSION['exe']) && $util!="aba14202"){
if(($exeacc > $_SESSION['exe'])  ){
    die("<center><strong>les demandes de consommation sont cloturés pour l'exercice ".$_SESSION['exe']." </strong></center>");
}

echo($mag);
?>
<?php $util=$_SESSION['login']; if($util!="wag19090" && $util!="aba14202" && $util!="lal14747"  && $util!="rvtbs" && $util!="khf13746"): ?>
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

//Suppression de BCN de la base de données 
function delbcn(nbcn,mag)
{
	resultat = confirm('Voulez-vous vraiment supprimer cette Demande de BCN ?');
	if(resultat == 1)
		window.location = './del_bcn_bus.php?bcncod='+nbcn+"&mag="+mag;
	else
		alert('Suppression annulée !');
}
</script>
	</head>
	<body id="dt_example">
	<div id="container">
			<div class="full_width big" align="center">
				Demande des Bons de Consommation Normal <br>(Réseau Bus) </div>
			
		<h1>Liste des B.C.N clôturés</h1>
			<p align="center">
			<input class="pastelButton" type="button" name="srv" value="B.C.N cl&ocirc;tur&eacute;s" 
			onClick="javascript:window.location ='./rech_bcn_bus.php';"\></p>
		 <h1>Nouvelle demande B.C.N</h1>
			<p align="center">
            <?php  if(!exe_closed($_SESSION["exe"]))
				{
			echo "<input class=\"pastelButton\" type=\"button\" name=\"srv\" value=\"Demande B.C.N affect&eacute; au service\" 
			onClick=\"javascript:window.location ='./dem_bcn_bus_srv.php';\"\>
    		<input class=\"pastelButton\" type=\"button\" name=\"parc\" value=\"Demande B.C.N affect&eacute; au parc\" 
			onClick=\"javascript:window.location ='./dem_bcn_bus_prc.php';\"\>";
			 if ($mag == 4660)
			echo	"<input class=\"pastelButton\" type=\"button\" name=\"compte\" value=\"Demande B.C.N affect&eacute; sur compte\" 
			onClick=\"javascript:window.location ='./dem_bcn_bus_cpt.php';\"\>";
				}?>
		 </p>
		<h1>Liste des demandes B.C.N en cours</h1>
			<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example">
	<thead>
		<tr>
			<th>N° BCN</th>
            <th>N° BM</th>
			<th>Type d'affectation</th>
			<th>Magasin</th>
			<th>Date de cr&eacute;ation</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
		</tr>
	</thead>
	<tbody>
	<?php
			$reqbcn="SELECT A.BCNCOD, A.MAGCOD, A.BCNDATE, A.BCNEXE, B.BM 
			         FROM BCNEB A JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE 
					 WHERE BCNEXE = ".$_SESSION['exe']." AND ETBONCOD = 1 AND A.MAGCOD =".$mag ;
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
				$pg = '';
				echo '<tr class="'.$class.'">
					<td align = "right">'.$row_bcn[0].'</td>
					<td align = "right">'.$row_bcn[4].'</td>
					<td>'.get_type_aff($dbsgs,$row_bcn[0], $row_bcn[3],$pg).'</td>
					<td align = "right">'.$row_bcn[1].'</td>';
				echo '<td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
				<td><img src="./images/modifier.gif" title="Modifier" onClick="javascript:window.location = \''.$pg.'\';"></td>
				<td><img src="./images/supprimer.gif" title="Supprimer" onClick="javascript:delbcn('.$row_bcn[0].','.$mag.');"></td>
				<td><img src="../images/printer.png" width="21" height="18" title="Imprimer" onClick="javascript:window.open(\'print_bcn_bus.php?bcncod='.$row_bcn[0].'\');"></td>
				</tr>';
			}
	?>
	</tbody>
	<tfoot>
		<tr>
			<th>N° BCN</th>
            <th>N° BM</th>
			<th>Type d'affectation</th>
			<th>Magasin</th>
			<th>Date de cr&eacute;ation</th>
			<th>&nbsp;</th>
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