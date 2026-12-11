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
	//echo $req;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
		return $row[0];
	return 0;

}

//Unit� distribution
function Get_UD($dbsgs,$art)
{
	$requd = "SELECT B.UDLIB, B.UDTAILLE, B.UDCOD FROM ART A LEFT JOIN UDIST B ON A.UDCOD = B.UDCOD
	          WHERE A.ARTCOD = $art";
	$stmt = $dbsgs->prepare($requd);
	$stmt->execute();
	if($row = $stmt->fetch())
		return $row[0]." ".$row[1]." ".$row[2];
	return "ind�fini";
}

//Cour devise
function Get_Devise($dbsgs,$dev)
{
	$reqdev = "SELECT DEVCOUR FROM BEETRE WHERE BECOD = $dev ";
	$stmt = $dbsgs->prepare($reqdev);
	$stmt->execute();
	if($row = $stmt->fetch())
	    return $row[0];
	return 0;
}



//ENTREES BE
function Cal_BE($dbsgs,&$data_ent,$exe,$tbl,$tblc)
{
	if ($tblc == "CONTE")
		$bc = "A.CONTCOD, A.CONTEXE";
	else 
		$bc = "A.BCCOD, A.BCEXE";
		
	$entreq = "SELECT  B.BESEQ, A.BECOD, A.BENFACT, B.ARTCOD,  B.BEPUHTFAC, A.BEDATREC,
	                 (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, $bc 
			   FROM   ".$tbl."E A LEFT JOIN ".$tbl."D B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE
			   WHERE A.BEEXE = $exe";
	if ($_POST["art"] > 0) 
		$entreq  = $entreq ." AND B.ARTCOD = ".$_POST["art"]; 
	else
		if ($_POST["grp"] > 0) 
			$entreq  = $entreq ." AND SUBSTR(DIGITS(B.ARTCOD), 1, 2) = ".$_POST["grp"]; 
	$entreq .= " ORDER BY B.ARTCOD";
	//echo $entreq;
			  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch())
	{
		    $data_ent[$i]["BESEQ"]     = $row[0];
			$data_ent[$i]["BECOD"]     = $row[1];
			$data_ent[$i]["BENFACT"]   = $row[2];
			$data_ent[$i]["ARTCOD"]    = $row[3];
			$data_ent[$i]["UD"]        = Get_UD($dbsgs,$row[3]);
			$data_ent[$i]["BEPUHTFAC"] = $row[4];
			$data_ent[$i]["BEDATREC"]  = $row[5];
			$data_ent[$i]["FRS"]       = Get_Frs($dbsgs,$exe,$tblc,$row[7],$row[8]);
			$data_ent[$i]["QTE"]       = $row[6];
			$data_ent[$i]["VALEUR"]    = $row[6] * $row[4];
	        if($tbl == 'BEETR')
				$data_ent[$i]["DEVCOUR"] = Get_Devise($dbsgs,$row[1]);
			else
				$data_ent[$i]["DEVCOUR"] = 0;
			$i++;
			
	}
	
}
?>
<head>
<title>Fiche Entre�  des articles</title>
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
<p><div align="center" class="Titre_bleu">Etat des Entr&eacute;es par article</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center">
                        <tr>
                            <td width="15%"><div align="right"><span class="Libelle">Groupe Article</span></div></td>
                            <td width="7%"><input type="text" name="grp" size="2" value="" maxlength="2"/></td>
                            <td width="15%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="7%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="34%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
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
	
	//ENTREES BE
	//BE (LOCAL)
	Cal_BE($dbsgs,&$data_ent,$exe,"BE","BCE");
	//BEETR (ETRANGER)
	Cal_BE($dbsgs,&$data_ent,$exe,"BEETR","BCETRE");
	//BEMARCHE (MARCHE)
	Cal_BE($dbsgs,&$data_ent,$exe,"BEMARCHE","CONTE" );
	
	$titre = "Etat des entr&eacute;es par article <br>";
	if($art> 0)
		$titre .= "pour l'artile $art";
	if($grp > 0)
		$titre .= "pour le groupe $grp"; 
?>

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
	<table cellpadding="0" cellspacing="0" border="1" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
        	<th>Article</th>
      		<th>Num&eacute;ro B.E</th>
            <th>Date Entr&eacute;e</th>
            <th>U.D</th>
            <th>Quantit&eacute;</th>
            <th>Valeur</th>
            <th>P.U</th>
            <th>N&deg; Facture</th>
            <th>Fournisseur</th>
            <th>Devise</th>
            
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
	           <td align="right">'.$data_ent[$i]["ARTCOD"].'</td>
	           <td align="right">'.$data_ent[$i]["BECOD"].'</td>
			   <td align="right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			   <td align="right">'.$data_ent[$i]["UD"].'</td>
			   <td align="right">'.number_format($data_ent[$i]["QTE"], 3, ",", " ").' </td>
			   <td align="right">'.$data_ent[$i]["VALEUR"].'</td>
			   <td align="right">'.$data_ent[$i]["BEPUHTFAC"].'</td>
			   <td align="right">'.$data_ent[$i]["BENFACT"].'</td>
			   <td align="right">'.$data_ent[$i]["FRS"].'</td>
			   <td align="right">'.$data_ent[$i]["DEVISE"].'</td>
		  </tr>';
		  $tot += $data_ent[$i]["VALEUR"];
		  
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "left" colspan="5" ><strong>Total</strong></td>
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