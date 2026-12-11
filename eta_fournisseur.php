<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_frs = null;

//Fournisseur
function Get_Frs($dbsgs,&$data_frs,$exe)
{
	
	$frsreq = "SELECT  FRSCOD, FRSNOM, FRSADR, FRSCPOST, FRSTEL, FRSFAX, FRSMAIL, FRSPAYS, TACHACOD, FRIDFISC, FRCLEFISC,               FRCODTVA, FRSCATEG, FRNUMETAB       
			   FROM   FRS";
			   
	if ($_POST["cdfrs"] > 0) 
		$frstreq  = $frsreq ." AND FRSCOD = ".$_POST["cdfrs"]; 
	if ($_POST["nomfrs"] != ' ' ) 
		$frsreq  = $frsreq ." AND FRSNOM = ".$_POST["nomfrs"];
	
			
		  
	$stmt = $dbsgs->prepare($frsreq);
	$stmt->execute();
	$i=0;  
	while($row = $stmt->fetch())
	{
		    $data_frs[$i]["FRSCOD"] = $row[0];
			$data_frs[$i]["FRSNOM"] = $row[1];
			$data_frs[$i]["FRSADR"] = $row[2];
			$data_frs[$i]["FRSCPOST"]  = $row[3];
			$data_frs[$i]["FRSTEL"] = $row[4];
			$data_frs[$i]["FRSFAX"] = $row[5];
			$data_frs[$i]["FRSMAIL"] = $row[6];
			$data_frs[$i]["FRSPAYS"] = $row[7];
			$data_frs[$i]["TACHACOD"] = $row[8];
			$data_frs[$i]["FRIDFISC"] = $row[9];
			$data_frs[$i]["FRCLEFISC"] = $row[10];
			$data_frs[$i]["FRCODTVA"] = $row[11];
			$data_frs[$i]["FRSCATEG"] = $row[12];
			$data_frs[$i]["FRNUMETAB"] = $row[13];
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
<p><div align="center" class="Titre_bleu">Etat de Stock Comptable</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="100%" align="center">
                        <tr> <td align="center">
                             <select name="type">
                                 <option value="Tous" selected>Tous les Reseau</option>
		                         <option value="bus">BUS</option>
		                          <option value="met">METRO</option>
                              </select>
                              </td>
                            <td width="15%"><div align="right"><span class="Libelle">Groupe Article</span></div></td>
                            <td width="7%"><input type="text" name="grp" size="2" value="" maxlength="2"/></td>
                            <td width="15%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="10%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="20%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>

<?php  
if(isset($_POST["cdfrs"]))
{
	$cdfrs = $_POST["cdfrs"];
	$exe = $_SESSION['exe'];
	$nomfrs = $_POST["nomfrs"];
	
	
	
	
	STK_Comp($dbsgs,&$data_stk,$exe);
	
	
  
}

?>      

<div id="container">
<h1> <?php echo $titre; ?></h1>
	<table cellpadding="0" cellspacing="0" border="1" width="100%" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
            <th>Reseau</th>
            <th>Code Article</th>
            <th>Date de Cr&eacute;ation</th>
			<th>Unit&eacute; de Distribution</th>
            <th>D&eacute;signation</th>
            <th>Stock Initial</th>
            <th>Stock Entr&eacute;</th>
            <th>Stock Sortie</th>
            <th>Stock Actuel</th>
            <th>Prix Unitaire Moyen Pond&eacute;r&eacute;</th>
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
	           <td align="left">'.$data_stk[$i]["ARTCOD"].'</td>
			   <td align="left">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
	           <td align="left">'.$data_stk[$i]["UDLIB"].'</td>
			   <td align="left">'.$data_stk[$i]["ARTLIB"].'</td>
			   <td align="center">'.number_format($data_stk[$i]["STKINIT"] , 3, ",", " ").' </td>
			   <td align="center">'.number_format($data_stk[$i]["STKENT"] , 3, ",", " ").' </td>
			   <td align="center">'.number_format($data_stk[$i]["STKSORT"] , 3, ",", " ").' </td>
			   <td align="center">'.number_format($data_stk[$i]["STKACT"] , 3, ",", " ").' </td>
			   <td align="rigth">'.$data_stk[$i]["ARTPUMP"].'</td>
			   <td align="rigth">'.$data_stk[$i]["VALEURSTK"].'</td>
		  </tr>';
		  $tot += $data_stk[$i]["VALEURSTK"];
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "left" colspan="10" ><strong>Total</strong></td>
			  <td align = "right"><strong>'.number_format($tot,3, ","," ").'</strong></td>
		  </tr>';
?>       
</tbody>
</table>
</div>	
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>