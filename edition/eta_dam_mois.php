<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exe = $_SESSION['exe'];
$data_art = null;
//Calcul Consommation
function Cal_Cons($dbsgs,&$data_art,$exe,$mois,$mag)
{				
	$req = "SELECT  A.damcod, B.ARTlib, B.qtecom 
			FROM dame A  LEFT JOIN damd B			    
			ON A.damcod = B.damcod AND A.damexe = B.damexe 
			WHERE A.damexe = $exe AND A.MAGCOD = $mag AND SUBSTR(A.damdat, 5, 2) = '$mois'";
						
		//echo $req;
	
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;  
	while($row = $stmt->fetch())
	{ 
	    $data_art[$i]["DAMCOD"]  = $row[0];
		$data_art[$i]["ARTLIB"]  = $row[1];
		$data_art[$i]["QTECOM"]  = $row[2];
		
    	$i++;		
	}
	
}

?>
<head>
<title>Fiche Entr&eacute;e  des articles</title>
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
<div align="center" class="Titre_bleu">Etat des Articles Demand&eacute;s par Mois (DAM)</div>
</p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                          <td width="11%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="11%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
                           
                            <td width="11%"><div align="right"><span class="Libelle">Mois</span></div></td>
                            <td width="11%"><input type="text" name="mois" size="2" value="" maxlength="2" 
                            required="true"/>/<?php print $exe; ?></td>

                          <td width="32%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                </table>
              </fieldset>
			</td></tr></table>
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>


<?php  
if(isset($_POST["mag"]))
{
	$mois = $_POST["mois"];
	$mag = $_POST["mag"];
	
	Cal_Cons($dbsgs,$data_art,$exe,$mois,$mag);
	
	$titre = "Articles Demand&eacute;s dans le magasin $mag au mois $mois/$exe<br>";

?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
<table width="720" height="24" border="1" align="center" cellpadding="0" cellspacing="0" >
		<thead bgcolor="#CCCCCC"><tr>
             <th width="81">N&deg;dam</th>
             <th width="522">D&eacute;signation</th>
             <th width="109">Quantit&eacute;</th>
                 
        </tr></thead>
		<tbody>
        
<?php 
for($i=0; $i<sizeof($data_art); $i++)
{
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB"; 
		 			
	echo '<tr class="'.$class.'">
	           <td align="right">'.$data_art[$i]["DAMCOD"].'</td>
	           <td align="left">'.$data_art[$i]["ARTLIB"].'</td>
			   <td align="right">'.number_format($data_art[$i]["QTECOM"], 3, ",", " ").' </td>
			   </tr>';
		  $tot += $data_art[$i]["VALEUR"];
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "right"><strong>'.number_format($tot,5, ","," ").'</strong></td>
		  </tr>';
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