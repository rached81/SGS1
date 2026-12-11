<?php
ini_set('memory_limit', '-1');
//require("./menu.php");
//require("./verif.php");
//require("./timer.php");
function index_data_stk($art,$nb_art,$data_stk)
{
	//if (($mag == $data_stk[$i]["MAGCOD"]) && ($art == $data_stk[$i]["ARTCOD"]))
	for($i=0; $i<= $nb_art; $i++)
		if ($art == $data_stk[$i]["ARTCOD"])
			return $i;
	return -1;	
}
$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
$stkreq = "SELECT ARTCOD, STKINIT, STKENT, STKSORT, STKACT FROM STK 
           WHERE STKEXE = 2012 AND MAGCOD = ".$_GET["mag"]." AND ARTCOD BETWEEN 17000000 AND 17999999
		   ORDER BY ARTCOD" ;   
$stmt = $dbsgs->prepare($stkreq);
$stmt->execute();
$i=0;
//Info Stock
while($row = $stmt->fetch()) 
{
	$data_stk[$i]["MAGCOD"] = $_GET["mag"]; //MAGCOD
	$data_stk[$i]["ARTCOD"] = $row[0]; //ARTCOD
	$data_stk[$i]["STKINIT"] = $row[1]; //STKINIT
	$data_stk[$i]["STKENT"] = $row[2]; //STKENT
	$data_stk[$i]["STKSORT"] = $row[3]; //STKSORT
	$data_stk[$i]["STKACT"] = $row[4]; //STKACT
	$data_stk[$i]["QTEENT"] = 0;//BE et BTI
	$data_stk[$i]["QTESORT"] = 0;//BCN et BTI
	$i++;
}
$nb_art = $i - 1;

//ENTREES
//BEMARCHE (MARCHE)
$entreq = "SELECT B.ARTCOD, SUM(B.BEQTE + B.BEQTSP - B.BEQTANOM) 
		   FROM BEMARCHEE A LEFT JOIN BEMARCHED B                        
		   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
		   WHERE A.BEEXE = 2012 AND A.MAGCOD =".$_GET["mag"]." AND ARTCOD BETWEEN 17000000 AND 17999999           GROUP BY B.ARTCOD                                     
		   ORDER BY B.ARTCOD";
$stmt = $dbsgs->prepare($entreq);
$stmt->execute();
while($row = $stmt->fetch()) 
{
	$i= index_data_stk($row[0],$nb_art,$data_stk);
	if ($i>=0)
		$data_stk[$i]["QTEENT"] += $row[1];
}

//BTI (ENTREES) :
$entreq = "SELECT B.ARTCOD, SUM(B.BTIQREC)                       
		  FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
		  WHERE A.BTIEXE = 2012  AND B.ETBONCOD = 14 AND A.MAGDEM =".$_GET["mag"]." AND ARTCOD BETWEEN 17000000 AND 17999999
		  GROUP BY B.ARTCOD                                     
		  ORDER BY B.ARTCOD";
$stmt = $dbsgs->prepare($entreq);
$stmt->execute();
while($row = $stmt->fetch()) 
{
	$i= index_data_stk($row[0],$nb_art,$data_stk);
	if ($i>=0)
		$data_stk[$i]["QTEENT"] += $row[1];
}
//SORTIES
//BCN HABIEMENT:
$sortreq = "SELECT B.ARTCOD, SUM(B.BCNQLIV) 
            FROM BCNHABE A LEFT JOIN BCNHABD B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
			WHERE A.ETBONCOD = 8 AND A.BCNEXE = 2012 
			AND A.MAGCOD =".$_GET["mag"]." AND B.ARTCOD BETWEEN 17000000 AND 17999999
			GROUP BY B.ARTCOD                            
		    ORDER BY B.ARTCOD";
$stmt = $dbsgs->prepare($sortreq);
$stmt->execute();
while($row = $stmt->fetch()) 
{
	$i= index_data_stk($row[0],$nb_art,$data_stk);
	if ($i>=0)
		$data_stk[$i]["QTESORT"] += $row[1];
}

//BTI (SORTIE) :
$sortreq = "SELECT B.ARTCOD, SUM(B.BTIQREC)                      
            FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE
			WHERE A.BTIEXE = 2012 AND B.ETBONCOD = 14
			AND A.MAGDES =".$_GET["mag"]." AND B.ARTCOD BETWEEN 17000000 AND 17999999
			GROUP BY B.ARTCOD                                     
		    ORDER BY B.ARTCOD";  
			
$stmt = $dbsgs->prepare($sortreq);
$stmt->execute();
while($row = $stmt->fetch()) 
{
	$i= index_data_stk($row[0],$nb_art,$data_stk);
	if ($i>=0)
		$data_stk[$i]["QTESORT"] += $row[1];
}  

?>
<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Controle MVT STOCK </title>
		<style type="text/css" title="currentStyle">
			@import "./css/demo_page.css";
			@import "./css/demo_table.css";
		</style>
		<script type="text/javascript" language="javascript" src="./JQuery/js/jquery.dataTables.js"></script>
		<script type="text/javascript" charset="utf-8">
			$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
		</script>
        </head>
	<body id="dt_example">
	<div id="container">
			<div class="full_width big" align="center">Liste des anomalies stock par magasin et article </div>
			<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example">
	<thead>
		<tr>
			<th>Magasin</th>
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
			for($i=0; $i<= $nb_art;$i++)
			{
			 	$qtecal = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
				$variante = $data_stk[$i]["STKACT"] - $qtecal;
				if ($variante != 0)
				{
					if(fmod($lig,2) == 0)
						$class = "radeA";
					else
						$class = "gradeB";
					echo '<tr class="'.$class.'">
							<td align = "right">'.$data_stk[$i]["MAGCOD"].'</td>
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
			<th>Magasin</th>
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
			  <script type="text/javascript" language="javascript" src="./JQuery/js/shCore.js"></script>
	</div>	
		<table align="center" width="80%">
		<tr>
			<td><img src="./images/bas.gif" width="1024" height="4"></td>
		</tr>
		</table>
	</body>