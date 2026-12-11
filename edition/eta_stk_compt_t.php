<?php

ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;

//Stock Comptable à l'instant t
function STK_Comp($dbsgs,&$data_stk,$exe)
{
	
	$stkreq = "SELECT  RESEAU, ARTCOD, ARTDCR, UDLIB, ARTLIB, STKINIT, STKENT, STKSORT, STKACT, ARTPUMP, VALEURSTK       
			   FROM   VALSTKT			  
			   WHERE STKEXE = $exe";
	if($_POST["art"] > 0) 
		$stkreq .=" AND ARTCOD = ".$_POST["art"]; 
    if($_POST["grp"] > 0) 
		$stkreq .= " AND SUBSTR(DIGITS(ARTCOD), 1, 2) = '".$_POST["grp"]."'";
	if($_POST["sgrp"] > 0) 
		$stkreq .= " AND SUBSTR(DIGITS(ARTCOD), 3, 2) = '".$_POST["sgrp"]."'";			 
	if($_POST["type"] == 1)
		$stkreq .= " AND RESEAU =  'BUS' ";		
			
	if($_POST["type"] == 2) 
		$stkreq .= " AND RESEAU = 'MET'";
	//echo $stkreq;		 
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	
	$i=0;  
	while($row = $stmt->fetch())
	{
		    $data_stk[$i]["RESEAU"] = $row[0];
			$data_stk[$i]["ARTCOD"] = $row[1];
			$data_stk[$i]["ARTDCR"] = $row[2];
			$data_stk[$i]["UDLIB"]  = $row[3];
			$data_stk[$i]["ARTLIB"] = $row[4];
			$data_stk[$i]["STKINIT"] = $row[5];
			$data_stk[$i]["STKENT"] = $row[6];
			$data_stk[$i]["VALSTKENT"] = $row[6] * $row[9];
			$data_stk[$i]["STKSORT"] = $row[7];
			$data_stk[$i]["VALSTKSORT"] = $row[7] * $row[9];
			$data_stk[$i]["STKACT"] = $row[8];
			$data_stk[$i]["ARTPUMP"] = $row[9];
			$data_stk[$i]["VALEURSTK"] = $row[10];
			$i++;
			
	}
	
}
?>
<head>
<title>Fiche Entre&eacute;  des articles</title>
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

<body>
<p>
<div align="center" class="Titre_bleu">Etat de Stock Comptable au dernier PUMP </div>
</p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center">
                        <tr> <td align="center">
                             <select name="type" id="type">
                                 <option value="0">Tout le Reseau</option>
		                         <option value="1">BUS</option>
		                          <option value="2">METRO</option>
                              </select>
                              </td>
                         <td width="15%"><div align="right"><span class="Libelle">Groupe Article</span></div></td>
                         <td width="7%"><input type="text" name="grp" size="2" value="" maxlength="2"/></td>
                         <td width="15%"><div align="right"><span class="Libelle">Sous Groupe Article</span></div></td>
                         <td width="7%"><input type="text" name="sgrp" size="2" value="" maxlength="2"/></td>
                         <td width="15%"><div align="right"><span class="Libelle">Article</span></div></td>
                         <td width="10%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                         <td width="20%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>

<?php  
if(isset($_POST["sgrp"]))
{
	$grp = $_POST["grp"];
	$exe = $_SESSION['exe'];
	$art = $_POST["art"];
	$type = $_POST["type"];
	$sgrp = $_POST["sgrp"];
	
	
	STK_Comp($dbsgs,&$data_stk,$exe);
	
    $titre = "Etat de Stock Comptable <br>";
	if($art> 0)
		$titre .= "pour l'artile $art";
	if($grp > 0)
		$titre .= "pour le groupe $grp";  
    if($sgrp > 0)
		$titre .= "pour le sous  groupe $sgrp";
    if($type == 1)

		$titre .= "pour le reseau BUS";		
			
	if($type == 2) 
		$titre .= "pour le reseau METRO";

?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
	<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
            <th>Reseau</th>
            <th>Article</th>
            <th>Date de Cr&eacute;ation</th>
			<th>U.D</th>
            <th>D&eacute;signation</th>
            <th>Stock Initial</th>
            <th>Stock Entr&eacute;e</th>
            <th>Valeur Stock Entr&eacute;e </th>
            <th>Stock Sortie</th>
            <th>Valeur Stock Sortie</th>
            <th>Stock Actuel</th>
            <th>PUMP <?php echo $exe-1;?></th>
            <th>Valeur</th>
            
        </tr></thead>
		<tbody>
        
<?php 
for($i=0; $i<sizeof($data_stk); $i++)
{
	$dt = $data_stk[$i]["ARTDCR"];
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB";
		 
			
	echo '<tr class="'.$class.'">
	           <td align="left">'.$data_stk[$i]["RESEAU"].'</td>
	           <td align="right">'.$data_stk[$i]["ARTCOD"].'</td>
			   <td align="right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
	           <td align="left">'.$data_stk[$i]["UDLIB"].'</td>
			   <td align="left">'.$data_stk[$i]["ARTLIB"].'</td>
			   <td align="right">'.number_format($data_stk[$i]["STKINIT"] , 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_stk[$i]["STKENT"] , 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_stk[$i]["VALSTKENT"] , 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_stk[$i]["STKSORT"] , 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_stk[$i]["VALSTKSORT"] , 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_stk[$i]["STKACT"] , 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_stk[$i]["ARTPUMP"] , 3, ",", " ").'</td>
			   <td align="right">'.number_format($data_stk[$i]["VALEURSTK"] , 3, ",", " ").'</td>
		  </tr>';
		  $tot1 += $data_stk[$i]["VALSTKENT"];
		  $tot2 += $data_stk[$i]["VALSTKSORT"];
		  $tot += $data_stk[$i]["VALEURSTK"];
		
}
echo '<tr bgcolor="#CCCCCC">
<td align = "left" colspan="7" ><strong>Total</strong></td>
			  <td align = "right"><strong>'.number_format($tot1,3, ","," ").'</strong></td>
			  <td align = "left" colspan="1" ><strong>Total</strong></td>
			  <td align = "right"><strong>'.number_format($tot2,3, ","," ").'</strong></td>
			  <td align = "left" colspan="2" ><strong>Total</strong></td>
			  <td align = "right"><strong>'.number_format($tot,3, ","," ").'</strong></td>
			  
			  
				  </tr>';
 ?>       
</tbody>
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