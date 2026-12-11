<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$data_frs = null;

//Fournisseur
function Get_Frs($dbsgs,&$data_frs,$exe,$nfrs)
{
	
	$req = "SELECT  FRSCOD, FRSNOM, FRSADR, FRSCPOST, FRSTEL, FRSFAX, FRSEMAIL, FRSPAYS, TACHACOD, FRIDFISC,               FRCLEFISC, FRCODTVA, FRSCATEG, FRNUMETAB       
			   FROM  FRS
			   WHERE OPEEXE  = $exe";
			   
			   
		   
	if ($_POST["cdfrs"] > 0) 
		$req  = $req ." AND FRSCOD = ".$_POST["cdfrs"]; 
	if (!(empty($nfrs)))
		$req .= " AND FRSNOM LIKE '%$nfrs%'";
	
			
		  
	$stmt = $dbsgs->prepare($req);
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
			$data_frs[$i]["FRSEMAIL"] = $row[6];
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
<title>Fiche Fournisseur</title>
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
<p><div align="center" class="Titre_bleu">Etat de Fournisseur</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center">
                        <tr> 
                            <td width="15%"><div align="right"><span class="Libelle">Code Fournisseur</span></div></td>
                            <td width="7%"><input type="text" name="cdfrs" size="8" value="" maxlength="8"/></td>
                            <td width="15%"><div align="right"><span class="Libelle">Nom de Founisseur</span></div></td>
                            <td width="10%"><input type="text" name="nfrs" size="100" value="" maxlength="100"/></td>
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
	$nfrs = $_POST["nfrs"];	
	
	
 Get_Frs($dbsgs,&$data_frs,$exe,$nfrs);
	
   $titre = "Etat des  fournisseur <br>";
	if($cdfrs>0)
		$titre .= "<br> dont le code est $codfrs";
	if($nfrs>0)
		$titre .= "<br> dont le nom est $nfrs";
  


?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
	<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
            <th>Code Fournisseur</th>
            <th>Nom Fournisseur</th>
            <th>Adresse de Fournisseur</th>
			<th>Code Postal de Fournisseur</th>
            <th>T&eacute;l&eacute;phone Fournisseur</th>
            <th>FAX Fournisseur</th>
            <th>Mail Fournisseur</th>
            <th>Pays Fournisseur</th>
            <th>Type Achat</th>
            <th>ID Fiscal</th>
            <th>Cl&eacute; Fiscal</th>
            <th>Code TVA</th>
            <th>Cat&eacute;gorie</th>
            <th>Num&eacute;ro Etablissement</th>
        </tr></thead>
		<tbody>
        
<?php 
for($i=0; $i<sizeof($data_frs); $i++)
{
	
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB";
		 
	
	echo '<tr class="'.$class.'">
	           <td align="right">'.$data_frs[$i]["FRSCOD"].'</td>
	           <td align="left">'.$data_frs[$i]["FRSNOM"].'</td>
			   <td align="left">'.$data_frs[$i]["FRSADR"].'</td>
	           <td align="right">'.$data_frs[$i]["FRSCPOST"].'</td>
			   <td align="right">'.$data_frs[$i]["FRSTEL"].'</td>
			   <td align="right">'.$data_frs[$i]["FRSFAX"].' </td>
			   <td align="center">'.$data_frs[$i]["FRSEMAIL"].' </td>
			   <td align="center">'.$data_frs[$i]["FRSPAYS"].' </td>
			   <td align="right">'.$data_frs[$i]["TACHACOD"].' </td>
			   <td align="right">'.$data_frs[$i]["FRIDFISC"].'</td>
			   <td align="right">'.$data_frs[$i]["FRCLEFISC"].'</td>
			   <td align="right">'.$data_frs[$i]["FRCODTVA"].'</td>
			   <td align="right">'.$data_frs[$i]["FRSCATEG"].'</td>
			   <td align="right">'.$data_frs[$i]["FRNUMETAB"].'</td>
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