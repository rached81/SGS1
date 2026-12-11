<?php
ini_set('memory_limit', '-1');
require("../menu.php");
require("../verif.php");
require("../timer.php");
require_once("../pdo_connect.php");
$data_stk = null;
function index_data_stk($art,$nb_art,$data_stk)
{
	for($i=0; $i<= $nb_art;$i++)
		if ($art == $data_stk[$i]["ARTCOD"])
			return $i;
	return -1;	
}

//INITIALISATION DU TABLEAU DES STOCKS
function init_stk($dbsgs,&$data_stk,$exe,$mag)
{
	$stkreq = "SELECT ARTCOD, STKINIT, STKACT FROM STK WHERE STKEXE = ".$exe." AND MAGCOD = ".$mag." ORDER BY ARTCOD";
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$data_stk[$i]["ARTCOD"] = $row[0]; //ARTCOD
		$data_stk[$i]["STKINIT"] = $row[1]; //STKINIT
		$data_stk[$i]["QTEENT"] = 0;//BE et BTI
		$data_stk[$i]["QTESORT"] = 0;//BCN et BTI
		$data_stk[$i]["STKACT"] = $row[2]; //STKACT
		$i++;
	}
	return $i - 1;
}

//ENTREES BE
function Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,$tbl)
{
	$entreq = "SELECT B.ARTCOD, SUM(B.BEQTE + B.BEQTSP - B.BEQTANOM) 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = ".$exe." AND A.MAGCOD = ".$mag."
			   GROUP BY B.ARTCOD
			   ORDER BY B.ARTCOD";  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)
			$data_stk[$i]["QTEENT"] = $data_stk[$i]["QTEENT"] + $row[1];
	}
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$nb_art,$nature)
{
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDEM = ".$mag;
		$champ = "QTEENT";
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.MAGDES = ".$mag;
		$champ = "QTESORT";
	}
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT B.ARTCOD, SUM(B.BTIQREC)
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = ".$exe."  AND ".$condition_magasin." AND B.ETBONCOD = 14
			   GROUP BY B.ARTCOD
			   ORDER BY B.ARTCOD";   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)
			$data_stk[$i][$champ] = $data_stk[$i][$champ] + $row[1];
	}
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,$nature)
{
	
	$tble = "";
	$tbld = "";
	if ($nature == "F")
	{
		$tble = "BCNE";
		$tbld = "BCND";
	}
	if($nature == "B")
	{
		$tble = "BCNEB";
		$tbld = "BCNDB";
	}
	if($nature == "H")
	{
		$tble = "BCNHABE";
		$tbld = "BCNHABD";
	}
	if($tble == "")	return 0;
	$sortreq = "SELECT B.ARTCOD, SUM(B.BCNQLIV) 
				FROM ".$tble." A LEFT JOIN ".$tbld." B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = ".$exe." AND A.MAGCOD = ".$mag." AND  B.ETBONCOD = 8
				GROUP BY B.ARTCOD
			   	ORDER BY B.ARTCOD";    		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch()) 
	{
		$i= index_data_stk($row[0],$nb_art,$data_stk);
		if ($i>=0)
			$data_stk[$i]["QTESORT"] = $data_stk[$i]["QTESORT"] + $row[1];
		$i++;
	}
}
?>
<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Controle MVT STOCK </title>
		<style type="text/css" title="currentStyle">
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
		</style>
		<script type="text/javascript" language="javascript" src="./JQuery/js/jquery.dataTables.js"></script>
		<script type="text/javascript" charset="utf-8">
			$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
		</script>
        </head>
	<body id="dt_example">
    <form name="frm" id="frm" action="" method="GET">
<table width="80%" align="center">
	<tr>
		<td width="30%"><div align="right"><span class="Libelle">Magasin</span></div></td>
        <td width="30%"><input type="text" name="mag" size="4" value=""/></td>
        <td width="40%"><input type="submit" value="Lancer le contr&ocirc;le" /></td>
     </tr>
</table>
</form>
	
<?php
//Access à la page pour la 1ere fois
if(isset($_GET["mag"]))
{
	$mag = $_GET["mag"];
	$exe = $_SESSION['exe'];

	//INITIALISATION DU TABLEAU DES STOCKS
	$nb_art = init_stk($dbsgs,&$data_stk,$exe,$mag);
	
	//ENTREES BE
	//BE (LOCAL)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,"BE");
	//BEETR (ETRANGER)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,"BEETR");
	//BEMARCHE (MARCHE)
	Cal_BE($dbsgs,&$data_stk,$exe,$mag,$nb_art,"BEMARCHE");
	//BTI (ENTREES)
	Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$nb_art,"E");
	
	//SORTIES 
	//BCN FERREE :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,"F");
	//BCN BUS :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,"B");
	//BCN HABILLEMENT :
	Cal_BCN($dbsgs,&$data_stk,$exe,$mag,$nb_art,"H");
	//BTI (SORTIE) :
	Cal_BTI($dbsgs,&$data_stk,$exe,$mag,$nb_art,"S");
?>
<div id="container">
	<div class="full_width big" align="center">Liste des anomalies stock par magasin et article<br>magasin :<?php echo $mag;?> </div>
<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example">
	<thead>
		<tr>
            <th>Code Article</th>
            <th>Quantit&eacute; intitaile</th>
            <th>Quantit&eacute; entr&eacute;e</th>
			<th>Quantit&eacute; sortie</th>
            <th>Quantit&eacute; restante</th>
			<th>Quantit&eacute; entr&eacute;e (BE/BTI)</th>
			<th>Quantit&eacute; sortie (BCN/BTI)</th>
			<th>Quantit&eacute; restante (Calcul&eacute;e)</th>
			<th>Variation</th>
		</tr>
	</thead>
	<tbody>
	<?php
			$lig = 0;
			for($i=0; $i< $nb_art;$i++)
			{
			 	$qtecal = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
				$variante = $data_stk[$i]["STKACT"] - $qtecal;
				if (number_format(variante, 3, ",", " ") != 0)
				{
					if(fmod($lig,2) == 0)
						$class = "radeA";
					else
						$class = "gradeB";
					echo '<tr class="'.$class.'">
							<td align = "right">'.$data_stk[$i]["ARTCOD"].'</td>
							<td align = "right">'.number_format($data_stk[$i]["STKINIT"], 3, ",", " ").'</td>
							<td align = "right">'.number_format($data_stk[$i]["STKENT"], 3, ",", " ").'</td>
							<td align = "right">'.number_format($data_stk[$i]["STKSORT"], 3, ",", " ").'</td>
							<td align = "right">'.number_format($data_stk[$i]["STKACT"], 3, ",", " ").'</td>
							<td align = "right">'.number_format($data_stk[$i]["QTEENT"], 3, ",", " ").'</td>
							<td align = "right">'.number_format($data_stk[$i]["QTESORT"], 3, ",", " ").'</td>
							<td align = "right">'.number_format($qtecal, 3, ",", " ").'</td>
							<td align = "right">'.number_format($variante, 3, ",", " ").'</td>
						 </tr>';
				}
			}
	?>
	</tbody>
	<tfoot>
		<tr>
            <th>Code Article</th>
            <th>Quantit&eacute; intitaile</th>
            <th>Quantit&eacute; entr&eacute;e</th>
			<th>Quantit&eacute; sortie</th>
            <th>Quantit&eacute; restante</th>
			<th>Quantit&eacute; entr&eacute;e (BE/BTI)</th>
			<th>Quantit&eacute; sortie (BCN/BTI)</th>
			<th>Quantit&eacute; restante (Calcul&eacute;e)</th>
			<th>Variation</th>
		</tr>
	</tfoot>
</table>
			</div>	
		</div>
		</div>
		<div class="spacer">
			  <style type="text/css">
				@import "./css/shCore.css";
			  </style>
			  <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
	</div>	
		<table align="center" width="80%">
		<tr>
			<td><img src="../images/bas.gif" width="1024" height="4"></td>
		</tr>
		</table>

</body>
<?php }?>