<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;

//Stock Comptable
function Cal_Cons($dbsgs,&$data_art,$exe)
{
	
	$req = "SELECT   B.ARTCOD, B.BCNQLIV, A.ARTPUMP       
			   FROM   BCNDB B  LEFT JOIN ART A
			   ON B.ARTCOD = A.ARTCOD 
			   WHERE B.BEEXE = $exe";			  
			  
	if ($_POST["art"] > 0) 
		$req  = $req ." AND B.ARTCOD = ".$_POST["art"]; 
	if ($_POST["grp"] > 0) 
		$req  = $req ." AND SUBSTR(DIGITS(B.ARTCOD), 1, 2) = ".$_POST["grp"];
	
			
	echo $req;		  
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=0;  
	while($row = $stmt->fetch())
	{
		    $data_art[$i]["ARTCOD"] = $row[0];
			$data_art[$i]["BCNQLIV"] = $row[1];
			$data_art[$i]["PUMP"] = $row[2];			
			$data_art[$i]["VALEUR"]    = $row[1] * $row[2];			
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
<p><div align="center" class="Titre_bleu">Etat des Article Consommer</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="100%" align="center">
                        <tr> 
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
	
	
	
	
	Cal_Cons($dbsgs,&$data_art,$exe);
	
	
  
}

?>      

<div id="container">
<h1> <?php echo $titre; ?></h1>
	<table cellpadding="0" cellspacing="0" border="1" width="100%" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
         
             <th>Code Article</th>
             <th>Quantit&eacute;</th>
             <th>PUMP</th>
             <th>Valeur</th>
                 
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
	           <td align="left">'.$data_art[$i]["ARTCOD"].'</td>
			   <td align="center">'.number_format($data_art[$i]["BCNQLIV"], 3, ",", " ").' </td>
			    <td align="rigth">'.$data_stk[$i]["ARTPUMP"].'</td>
			   <td align="center">'.$data_art[$i]["VALEUR"].'</td>
		  </tr>';
		  $tot += $data_art[$i]["VALEUR"];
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