<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exe = $_SESSION['exe'];
$data_bus = null;
$datean =date("Y")

function Cal_Age($dbqry,&$data_bus,$exe)
{				
	$req = "SELECT PRCDEP, PRCBUS, substr(PRCDCREAT, 0, 4) FROM PRCTM " ;
			
	
	//if (!(empty($dep)))
		//$req .= " WHERE PRCDEP LIKE '%$dep%'";	
		
	

	echo $req;
	/*
	
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;  
	while($row = $stmt->fetch())
	{ 
	    $data_bus[$i]["PRCDEP"]  = $row[0];
	    $data_bus[$i]["PRCBUS"]  = $row[1];
		$data_bus[$i]["AGE"]  = $datean - $row[2];					
    	$i++;		
	}
*/	
}

?>
<head>
<title>Fiche Age Moyen du Parc</title>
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
<div align="center" class="Titre_bleu">Etat de l'age moyen du parc </div>
</p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center"><tr><td>
                
                        <tr>
                             <td width="32%"><div align="right"><span class="Libelle">Depot</span></div></td>
                            <td width="34%"><input type="text" name="dep" size="4" value="" maxlength="4"/></td>
                            <td width="34%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                </table>
              
			</td></tr></table>
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>


<?php  

if(isset($_POST["dep"]))
{
	
	$dep = $_POST["dep"];
	
    Cal_Age($dbqry,&$data_bus,$exe);


    $titre = "Etat de l'age moyen du parc <br>";
	
	if($dep > 0)
	
		$titre .= "pour le depot $dep";
	
}
?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
             <th>Depot</th>
             <th>N&deg;Bus</th>
             <th>Age</th>                 
        </tr></thead>
		<tbody>
       
        
<?php 
/*
for($i=0; $i<sizeof($data_bus); $i++)
{
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB"; 
		 			
	echo '<tr class="'.$class.'">
	           <td align="right">'.$data_bus[$i]["PRCDEP".'</td>
	           <td align="right">'.$data_bus[$i]["PRCBUS"].'</td>
			   <td align="left">'.$data_bus[$i]["AGE"].'</td>
			   
		  </tr>';
		  $tot += $data_bus[$i]["AGE"] / (i + 1);
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "left" colspan="5" ><strong>Moyen Age</strong></td>
			  <td align = "right"><strong>'.number_format($tot,2, ","," ").'</strong></td>
		  </tr>';
*/		  
 ?>       
</tbody>
</table>
</div>
<?php /*
} */
?>	

<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>