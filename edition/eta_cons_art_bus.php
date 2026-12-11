<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exe = $_SESSION['exe'];
$data_art = null;
//Calcul Consommation
function Cal_Cons($dbsgs,&$data_art,$exe,$mois,$mag,$bus)
{				
	$req = "SELECT  SUBSTR(B.AFFCODB, 4, 4), B.ARTCOD, B.BCNCOD, A.BCNDATE, B.BCNQLIV 
			FROM BCNEB A  LEFT JOIN BCNDB B			    
			ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE 
			WHERE A.BCNEXE = $exe AND A.MAGCOD = $mag AND SUBSTR(A.BCNDATE, 5, 2) = '$mois' 
			AND SUBSTR(B.AFFCODB, 4, 4) ='$bus'" ;
			
	//if ($_POST["bus"] > 0) 
		//$req  = $req ." AND SUBSTR(B.AFFCODB, 4, 4) = " .$_POST["bus"];
	// $req  = $req ." ORDER BY B.AFFCODB";	

	//echo $req;
	
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;  
	while($row = $stmt->fetch())
	{ 
	    $data_art[$i]["NBUS"]  = $row[0];
		$data_art[$i]["ARTCOD"]  = $row[1];
		$data_art[$i]["BCNCOD"]  = $row[2];
		$data_art[$i]["BCNDATE"]  = $row[3];
		$data_art[$i]["QTE"]     = $row[4];
		$data_art[$i]["ARTPUMP"] = Get_PUMP($i,$dbsgs,$row[1],$exe,$data_art[$i]["ARTLIB"]);
	    $data_art[$i]["VALEUR"]  = $data_art[$i]["QTE"] * $data_art[$i]["ARTPUMP"];			
    	$i++;		
	}
	
}

function Get_PUMP($i,$dbsgs,$art,$exe,&$lib)
{
	$tbl = "ART";
	if($exe < 2013)
		$tbl = $tbl.$exe;
		
	if($exe < 2012)
		$tbl = "ART2012";
	$req = "SELECT ARTLIB, ARTPUMP FROM $tbl WHERE ARTCOD = $art";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute(); 
	if($row = $stmt->fetch())
	{
		$lib = $row[0];
		return $row[1];
	}
	$lib = "INDEFINI";
	return 0;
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
<div align="center" class="Titre_bleu">Etat des Articles Consomm&eacute;s par Num&eacute;ro de Bus </div>
</p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                             <td width="10%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="10%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
                           
                            <td width="10%"><div align="right"><span class="Libelle">Mois</span></div></td>
                            <td width="10%"><input type="text" name="mois" size="2" value="" maxlength="2" 
                            required="true"/>/<?php print $exe; ?></td>
                            <td width="10%"><div align="right"><span class="Libelle">Num&eacute;ro Bus</span></div></td>
                            <td width="10%"><input type="text" name="bus" size="4" value="" maxlength="4"/></td>
                            <td width="30%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                </table>
              </fieldset>
			</td></tr></table>
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>


<?php  
if(isset($_POST["mag"]))
{
	$bus = $_POST["bus"];
	$mois = $_POST["mois"];
	$mag = $_POST["mag"];
	$bus = $_POST["bus"];
	
	Cal_Cons($dbsgs,$data_art,$exe,$mois,$mag,$bus);
	
	$titre = "Etat des Articles Consomm&eacute;s dans le magasin $mag au mois $mois/$exe<br>";
	if($bus > 0)
		$titre .= "pour le Bus $bus"; 

?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
             <th>N&deg;Bus</th>
             <th>Code Article</th>
             <th>Designation</th>
             <th>Code BCN</th>
             <th>Date BCN</th>
             <th>Quantit&eacute;</th>
             <th>PUMP<?php echo $exe;?></th>
             <th>Valeur</th>
                 
        </tr></thead>
		<tbody>
        
<?php 
for($i=0; $i<sizeof($data_art); $i++)
{
	$dt = $data_art[$i]["BCNDATE"];
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB"; 
		 			
	echo '<tr class="'.$class.'">
	           <td align="right">'.$data_art[$i]["NBUS"].'</td>
	           <td align="right">'.$data_art[$i]["ARTCOD"].'</td>
			   <td align="left">'.$data_art[$i]["ARTLIB"].'</td>
			   <td align="right">'.$data_art[$i]["BCNCOD"].'</td>
			   <td align="right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			   <td align="right">'.number_format($data_art[$i]["QTE"], 3, ",", " ").' </td>
			   <td align="right">'.number_format($data_art[$i]["ARTPUMP"], 3, ",", " ").'</td>
			   <td align="right">'.number_format($data_art[$i]["VALEUR"], 3, ",", " ").'</td>
		  </tr>';
		  $tot += $data_art[$i]["VALEUR"];
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "left" colspan="7" ><strong>Total</strong></td>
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