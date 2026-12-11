<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$tbcons = null;
$exe = $_SESSION["exe"];
function cal_cons($dbsgs,$dbqry,&$tbcons,$exe)
{
	$req ="SELECT  A.BCNDATE,  B.AFFCODB, SUM(B.BCNQLIV)  
		   FROM BCNEB A LEFT JOIN BCNDB B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
		   WHERE ARTCOD = 24820078 AND A.BCNEXE = $exe AND AFFANALB LIKE '%BUS%'
		   GROUP BY A.BCNDATE, B.AFFCODB";
			
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{	
		$tbcons[$i]["BCNDATE"]  = $row[0]; 
		$tbcons[$i]["NBUS"]  = substr($row[1], 3, 4);
		$tbcons[$i]["QTE"]  = $row[2];
		$tbcons[$i]["KM"]  = ($row[2] * 10000) / 
								get_moy($dbsgs, get_modele($dbqry, $tbcons[$i]["NBUS"]));
		$i++;
		
	}
	return $tbcons;
}

function get_modele($dbqry, $nbus)
{
	$req = "SELECT PRCMODEL FROM PRCTM WHERE PRCBUS = '$nbus'";
	$stmt = $dbqry->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		return $row[0];

}
function get_moy($dbsgs, $modele)
{
	$req = "SELECT BUMOY FROM BUSMODELE WHERE BUMODELE = '$modele'";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		return $row[0];
}



function insert_km($dbsgs,$tbcons,$exe)
{
	$dbsgs->exec("DELETE FROM KMJJMM WHERE AABM = $exe");
	for($i=0; $i< sizeof($tbcons);$i++)
	{
		$jj = substr($tbcons[$i]["BCNDATE"],6,2);
		$mm = substr($tbcons[$i]["BCNDATE"],4,2);
		$aa = substr($tbcons[$i]["BCNDATE"],0,4);
		
		$req = "INSERT INTO KMJJMM VALUES ('".$tbcons[$i]["NBUS"]."', ".
											  $jj .", ".
											  $mm .", ".
											  $aa .", ".
											  $tbcons[$i]["KM"].")";
		
		$dbsgs->exec($req);
	  
	}
}

cal_cons($dbsgs,$dbqry,&$tbcons,$exe);
insert_km($dbsgs,$tbcons,$exe);
?>
<head>
<title>Consommation Bus HGE</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">
			<div id="demo">
	<table cellpadding="0" cellspacing="0" border="1" width="100%" >
		<thead bgcolor="#CCCCCC"><tr>
			<th>Date</th>
            <th>N&deg;Bus</th>
			<th>Quantit&eacute; Consomm&eacute;e</th>
            <th>Kilom&eacute;trage</th>
        </tr></thead>
		<tbody>
<?php
for($i=0; $i<sizeof($tbcons); $i++)
{
	$dt = $tbcons[$i]["BCNDATE"];
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB";
	echo '<tr class="'.$class.'">
			  <td align = "center">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			  <td align = "right">'.$tbcons[$i]["NBUS"].'</td>
			  <td align = "right">'.number_format($tbcons[$i]["QTE"], 3, ",", " ").' hecto</td>
			   <td align = "right">'.number_format($tbcons[$i]["KM"], 3, ",", " ").' KM</td>
		  </tr>';		 
}	
?>
		</tbody>
		<tfoot><tr bgcolor="#CCCCCC">
			<th>Date</th>
            <th>N&deg;Bus</th>
			<th>Quantit&eacute; Consomm&eacute;e</th>
            <th>Kilom&eacute;trage</th>
        </tr></tfoot>
	</table>
</div>	
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>