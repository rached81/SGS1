<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_ent = null;
//Fournisseur
function Get_Frs($dbsgs,$exe,$tblc,$bccod,$bcexe)
{
	if ($tblc == "CONTE")
		$req = "SELECT FRSCOD FROM CONTE WHERE CONTCOD = $bccod AND CONTEXE = $bcexe";
	else
		$req = "SELECT FRSCOD FROM $tblc WHERE BCCOD = $bccod AND BCEXE = $bcexe";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
		return $row[0];
	return 0;

}

//ENTREES BE
function Cal_BE($dbsgs,&$data_ent,$exe,$mag,$tbl,$tblc)
{
	if ($tblc == "CONTE")
		$bc = "A.CONTCOD, A.CONTEXE";
	else
		$bc = "A.BCCOD, A.BCEXE";
	$entreq = "SELECT  B.BESEQ, A.BECOD, A.BENFACT, B.ARTCOD, B.BEPUHTFAC, A.BEDATREC,
	                 (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, $bc
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE
			   WHERE A.BEEXE = $exe"; 
			   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch())
	{
		    $data_ent[$i]["BESEQ"] = $row[0];
			$data_ent[$i]["BECOD"] = $row[1];
			$data_ent[$i]["BENFACT"] = $row[2];
			$data_ent[$i]["ARTCOD"] = $row[3];
			$data_ent[$i]["BEPUHTFAC"] = $row[4];
			$data_ent[$i]["BEDATREC"] = $row[5];
			$data_ent[$i]["FRS"] = Get_Frs($dbsgs,$exe,$tblc,$row[7],$row[8]);
			$data_ent[$i]["QTE"] = $row[7];
			$data_ent[$i]["VALEUR"] =( $row[7]*$row[4] );
			$i++;
			
	}
	//return $data_ent;
}
?>
<head>
<title>Fiche Entreé  des articles</title>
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
<p><div align="center" class="Titre_bleu">Etat des Entr&eacute;s  par article</div></p>
<form name="frm" id="frm" action="" method="GET">
<table width="80%" align="center">
                        <tr>
                            <td width="15%"><div align="right"><span class="Libelle">Groupe Article</span></div></td>
                            <td width="7%"><input type="text" name="grp" size="2" value="" maxlength="2"/></td>
                            <td width="15%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="7%"><input type="text" name="mag" size="8" value="" maxlength="8"/></td>
                            <td width="34%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>

<?php
if(isset($_GET["mag"]))
{
	$mag = $_GET["mag"];
	$exe = $_SESSION['exe'];
	
	//ENTREES BE
	//BE (LOCAL)
	Cal_BE($dbsgs,&$data_ent,$exe,$mag,"BE","BCE");
	//BEETR (ETRANGER)
	Cal_BE($dbsgs,&$data_ent,$exe,$mag,"BEETR","BCETRE");
	//BEMARCHE (MARCHE)
	Cal_BE($dbsgs,&$data_ent,$exe,$mag,"BEMARCHE","CONTE" );
	
}

?>      

<div id="container">
<h1> <?php echo $titre; ?></h1>
	<table cellpadding="0" cellspacing="0" border="1" width="80%" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
            <th>S&eacute;quence</th>
            <th>Code Article</th>
			<th>Code BE</th>
            <th>Date</th>
            <th>Quantit&eacute;</th>
            <th>Valeur</th>
            <th>PU</th>
            <th>Num&eacute;ro de facture</th>
            <th>Code fournisseur</th>
            
        </tr></thead>
		<tbody>
        
<?php
for($i=0; $i<sizeof($data_ent); $i++)
{
	$dt = $data_ent[$i]["BEDATREC"];
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB";
	echo '<tr class="'.$class.'">
	           <td align="left">'.$data_ent[$i]["ARTCOD"].'</td>
	           <td align="left">'.$data_ent[$i]["BECOD"].'</td>
			   <td align="left">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>			   
			   <td align="center">'.number_format($data_ent[$i]["QTE"], 3, ",", " ").' </td>
			   <td align="center">'.$data_ent[$i]["VALEUR"].'</td>
			   <td align="rigth">'.$data_ent[$i]["BEPUHTFAC"].'</td>
			   <td align="rigth">'.$data_ent[$i]["BENFACT"].'</td>
			   <td align="rigth">'.$data_ent[$i]["FRS"].'</td>
		  </tr>';		 
}										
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