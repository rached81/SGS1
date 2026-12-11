<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_dap = null;

function Aff_Dap($dbsgs,&$data_dap,$exe)
{		
	$req = "SELECT A.DAPCOD, B.ARTCOD        
			   FROM   DAPE A LEFT JOIN DAPD B 
			   ON A.DAPCOD = B.DAPCOD AND A.DAPEXE = B.DAPEXE 
			   WHERE A.DAPEXE = $exe";
			   
	if ($_POST["art"] > 0) 
		$req  = $req ." AND B.ARTCOD = ".$_POST["art"]; 
	
	//$req .= " ORDER BY B.ARTCOD";
			  
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch())
	{
		    $data_dap[$i]["DAPCOD"]     = $row[0];
			$data_dap[$i]["ARTCOD"]     = $row[1];
			$data_dap[$i]["ARTLIB"]     = Get_Lib($dbsgs, $row[1]);
			$i++;
			
	}
	
}

//libelé article
function Get_Lib($dbsgs, $art)
{
	$reqart = "SELECT ARTLIB FROM ART WHERE ARTCOD = $art ";
	//echo $reqart;
	$stmt = $dbsgs->prepare($reqart);
	$stmt->execute();
	if($row = $stmt->fetch())
	    return $row[0];
	return "indéfini";
}



?>
<head>
<title>Fiche Etat demande de prix</title>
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
<p><div align="center" class="Titre_bleu">Etat Demande d'Approvisionnement</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center">
                        <tr>
                            
                            <td width="30%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="33%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="37%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>

<?php
if(isset($_POST["art"]))
{
	
	$art = $_POST["art"];
	$exe = $_SESSION['exe'];
	
	Aff_Dap($dbsgs,&$data_dap,$exe);
	
	$titre = "Etat de demande de prix de l'ann&eacute;e $exe <br>";
	if($art> 0)
		$titre .= "pour l'article $art";
	
?>

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
	<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
        	
      		<th>Num&eacute;ro DAP</th>
             <th>Article</th>
            <th>D&eacute;signation</th>
            
        </tr></thead>
		<tbody>
        
<?php
for($i=0; $i<sizeof($data_dap); $i++)
{
	
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB";
	echo '<tr class="'.$class.'">
	          
	           <td align="right">'.$data_dap[$i]["DAPCOD"].'</td>
			   <td align="right">'.$data_dap[$i]["ARTCOD"].'</td>
			   <td align="right">'.$data_dap[$i]["ARTLIB"].'</td>
			   
		  </tr>';
		  
		  
}
 ?>       
</tbody>
</table>
</div>	
<?php
}
?> 
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>