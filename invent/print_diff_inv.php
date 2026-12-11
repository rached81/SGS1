<?php
ini_set('memory_limit', '-1');
session_start();
require("../verif1.php");
$data_stk = $_SESSION["data_stk"];
?>
<head>
<title>Différence d'inventaire</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
</script>
</head>
<body id="dt_example">
<div id="container">
	<h1>Liste des diff&eacute;rences d'inventaire pour le magasin  
<?php echo $_SESSION["magasin"];
if (isset($_SESSION["grp"]))
	echo " et le groupe d'article ".$_SESSION["$grp"]; 
?></h1>
	<table cellpadding="0" cellspacing="0" border="1" width="100%">
		<thead bgcolor="#CCCCCC"><tr>
			<th>Article</th>
            <th>Date d'inventaire</th>
			<th>Quantit&eacute; comptable</th>
			<th>Quantit&eacute; physique</th>
            <th>Ecart</th>
            <th>Ecart Valeur</th>
        </tr></thead>
		<tbody>
<?php
for($i=0,$j=0;$i<sizeof($data_stk);$i++)
{
	$dt = $data_stk[$i]["DATINV"];
	$qte_stk = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
	$ecart = $data_stk[$i]["QTEINV"] - $qte_stk;
	$val = $data_stk[$i]["PUMP"] * $ecart;
	if($ecart != 0)
	{
		if(fmod($j,2) == 0) 
			$class = "radeA";
		else
			$class = "gradeB";
		echo '<tr class="'.$class.'">
				  <td align = "right">'.$data_stk[$i]["ARTCOD"].'</td>
				  <td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
				  <td align = "right">'.number_format($qte_stk, 3, ",", " ").'</td>
				  <td align = "right">'.number_format($data_stk[$i]["QTEINV"], 3, ",", " ").'</td>
				  <td align = "right">'.number_format($ecart, 3, ",", " ").'</td>
				  <td align = "right">'.number_format($val, 5, ",", " ").'</td>
			  </tr>';	
		$j++;
	}
}	
?>
		</tbody>
		<tfoot><tr bgcolor="#CCCCCC">
          	<th>Article</th>
            <th>Date d'inventaire</th>
			<th>Quantit&eacute; comptable</th>
			<th>Quantit&eacute; physique</th>
            <th>Ecart</th>
            <th>Ecart Valeur</th>
        </tr></tfoot>
	</table>
</div>
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
</div>	
</body>