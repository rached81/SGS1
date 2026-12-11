<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("./communfct/calmvt.php");
$data_stk = null;
$data_mvt = null;
envusr($dbsgs, $srv, $prof, $mag);
?>
<head>
<title>Fiche Stock des articles globale / par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">
	<div id="container">
		<div class="full_width big" align="center">Fiche Article</div>
		<h1>recherche d'article</h1>
		<form name="frm" id="frm" action="" method="POST">
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="20%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="10%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
                            <td width="20%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="10%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="40%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 </fieldset>
			</td></tr></table>
		</form>
        <table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
        
<?php
//Access � la page pour la 1ere fois
if(isset($_POST["art"]))
{
	$art = $_POST["art"];
	$exe = $_SESSION['exe'];
	$mag = $_POST["mag"];

	//INITIALISATION DU TABLEAU DES STOCKS
	$data_stk = init_stk($dbsgs,$exe,$mag,$art);
	
	//ENTREES BE
	//BE (LOCAL)
	add_mvt(&$data_mvt,Cal_BE($dbsgs,$exe,$mag,$art,"BE"));
	//BEETR (ETRANGER)
	add_mvt(&$data_mvt,Cal_BE($dbsgs,$exe,$mag,$art,"BEETR"));
	//BEMARCHE (MARCHE)
	add_mvt(&$data_mvt,Cal_BE($dbsgs,$exe,$mag,$art,"BEMARCHE"));
	//BTI (ENTREES)
	add_mvt(&$data_mvt,Cal_BTI($dbsgs,$exe,$mag,$art,"E"));
        //BTR (ENTREES)
	add_mvt(&$data_mvt,Cal_BTR($dbsgs,$exe,$mag,$art,"E"));
	//SORTIES 
	//BCN FERREE :
	add_mvt(&$data_mvt,Cal_BCN($dbsgs,$exe,$mag,$art,"F"));
	//BCN BUS :
	add_mvt(&$data_mvt,Cal_BCN($dbsgs,$exe,$mag,$art,"B"));
	//BCN HABILLEMENT :
	add_mvt(&$data_mvt,Cal_BCN($dbsgs,$exe,$mag,$art,"H"));
	//BTI (SORTIE) :
	add_mvt(&$data_mvt,Cal_BTI($dbsgs,$exe,$mag,$art,"S"));
	//BR (Bon de Retour) (SORTIE)
        add_mvt(&$data_mvt,Cal_BTR($dbsgs,$exe,$mag,$art,"S"));
	//add_mvt(&$data_mvt,Cal_BR($dbsgs,$exe,$mag,$art));
	//print_r($dtat_mvt);
	
	qte_after_mvt(&$data_mvt,$data_stk["STKINIT"]);
	$artreq = "SELECT ARTLIB FROM ART WHERE ARTCOD = ".$art;
	$stmt = $dbsgs->prepare($artreq);
	$stmt->execute();
	if($row = $stmt->fetch())
		$titre = "Fiche article ".$art." || ".$row[0]." dans le magasin $mag"; 
	
?>	
<div id="container">
	<h1> <?php echo $titre; ?></h1>
    <table width="100%" align="center">
    	<tr>
            <td width="15%" ><div align="right"><span class="Libelle">Stock Initial: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKINIT"], 3, ",", " ");?></div></td>
            <td width="15%" ><div align="right"><span class="Libelle">Entr&eacute;e en Stock: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKENT"], 3, ",", " ");?></div></td>
            <td width="15%" ><div align="right"><span class="Libelle">Stock de Sortie: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKSORT"], 3, ",", " ");?></div></td>
            <td width="15%" ><div align="right"><span class="Libelle">Stock actuel: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKACT"], 3, ",", " ");?></div></td>														
        </tr>
    </table>
	<table cellpadding="0" cellspacing="0" border="1" width="100%" >
		<thead bgcolor="#CCCCCC"><tr>
			<th>Nature</th>
            <th>Code BTI/BE</th>
			<th>Quantit&eacute;</th>
			<th>Date du mouvement</th>
			<th>Quantit&eacute; en Stock</th>
        </tr></thead>
		<tbody>
<?php
for($i=0; $i<sizeof($data_mvt); $i++)
{
	$dt = $data_mvt[$i]["DATE"];
	if($data_mvt[$i]["NAT"] == 1)
		$class = "Entree";
	elseif($data_mvt[$i]["NAT"] == 2)
			$class = "Sortie";
		else $class = "Retour";
			
	echo '<tr class="'.$class.'">
			  <td align = "left">'.$data_mvt[$i]["TYPE"].'</td>
			  <td align = "right">'.$data_mvt[$i]["CODE"].'</td>
			  <td align = "right">'.number_format($data_mvt[$i]["QTE"], 3, ",", " ").'</td>
			  <td align = "center">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			  <td align = "right">'.number_format($data_mvt[$i]["STK"], 3, ",", " ").'</td>
		  </tr>';		 
}	
?>
		</tbody>
		<tfoot><tr bgcolor="#CCCCCC">
			<th>Nature</th>
            <th>Code BTI/BE</th>
			<th>Quantit&eacute;</th>
			<th>Date du mouvement</th>
			<th>Quantit&eacute; en Stock</th>
        </tr></tfoot>
	</table>
</div>	
<?php } ?>
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>