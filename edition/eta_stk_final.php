<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;

//Stock Comptable
function STK_Comp($dbsgs,&$data_stk,$exe)
{
	
	$stkreq = "SELECT SUBSTR(DIGITS(ARTCOD), 1, 2), ARTCOD, STKACT       
			   FROM   STK			  
			   WHERE STKEXE = $exe";
			   
	if($_POST["mag"] > 0)
		$stkreq .= " AND MAGCOD = '".$_POST["mag"]."'";			   		   
	if($_POST["art"] > 0) 
		$stkreq .=" AND ARTCOD = ".$_POST["art"]; 
    if($_POST["grp"] > 0) 
		$stkreq .= " AND SUBSTR(DIGITS(ARTCOD), 1, 2) = '".$_POST["grp"]."'";			
				 
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	
	$i=0;  
	while($row = $stmt->fetch())
	{
		    $data_stk[$i]["GRPART"] = $row[0];
			$data_stk[$i]["ARTCOD"] = $row[1];			
			$data_stk[$i]["ARTLIB"] = Get_Lib($dbsgs,$row[1]);			
			$data_stk[$i]["STKACT"] = $row[2];			
			$i++;
			
	}
	
}

//libelé article
function Get_Lib($dbsgs,$art)
{
	$reqart = "SELECT ARTLIB FROM ART WHERE ARTCOD = $art ";
	$stmt = $dbsgs->prepare($reqart);
	$stmt->execute();
	if($row = $stmt->fetch())
	    return $row[0];
	return "indéfini";
}

?>
<head>
<title>Fiche Stock final des articles</title>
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
<p><div align="center" class="Titre_bleu">Etat de Stock Final par Groupe</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center">
                        <tr> <td width="15%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="7%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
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
if(isset($_POST["grp"]))
{
	$grp = $_POST["grp"];
	$exe = $_SESSION['exe'];
	$art = $_POST["art"];
	$mag = $_POST["mag"];
	
	
	
	STK_Comp($dbsgs,&$data_stk,$exe);
	
    $titre = "Etat de Stock Final <br>";
	if($art> 0)
		$titre .= "pour l'artile $art";
	if($grp > 0)
		$titre .= " pour Groupe $grp";
    if($mag> 0)
		$titre .= " pour le magasin $mag";		
			
	
?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
	<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
            <th>Groupe</th>
            <th>Article</th>
            <th>D&eacute;signation</th>
            <th>Stock Final</th>           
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
	           <td align="left">'.$data_stk[$i]["GRPART"].'</td>
	           <td align="right">'.$data_stk[$i]["ARTCOD"].'</td>
			   <td align="left">'.$data_stk[$i]["ARTLIB"].'</td>
			   <td align="right">'.number_format($data_stk[$i]["STKACT"] , 3, ",", " ").' </td>
			   
		  </tr>';
		  
}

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