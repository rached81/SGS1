<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_pri = null;
$data_ent = null;
$data_entm = null;
$data_ente = null;

//ENTREES BE
function Cal_BELoc($cd_art,$lb_art,$dbsgs,&$data_ent,$exe)
{
		
	$entreq = "SELECT A.BEDATREC, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, 
	                  A.BCCOD, A.BCEXE, B.BEPUHTFAC
			   FROM BEE A LEFT JOIN BED B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = $exe 
			   AND B.ARTCOD = $cd_art";
	//echo $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch())
	{
		$data_ent[$i]["ARTCOD"]       = $cd_art;
		$data_ent[$i]["ARTLIB"]       = $lb_art;
		$data_ent[$i]["FRS"]          = Get_Frs($dbsgs,$exe,$row[2],$row[3],"BCE");
		$data_ent[$i]["DATEACHA"]     = $row[0];
		$data_ent[$i]["QTE"]          = $row[1];
		$data_ent[$i]["BCCOD"]        = $row[2];
		$data_ent[$i]["BEPUHTFAC"]    = $row[4];
		$data_ent[$i]["DEVCOD"]       = "";
		$data_ent[$i]["DEVCOUR"]      = 0;
	   $i++;
	}
	
}


function Cal_BEMar($cd_art,$lb_art,$dbsgs,&$data_entm,$exe)
{
	
	$entreq = "SELECT A.BEDATREC, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, A.CONTCOD, 
	                  A.CONTEXE, B.BEPUHTFAC
			   FROM BEMARCHEE A LEFT JOIN BEMARCHED B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = $exe 
			   AND B.ARTCOD = $cd_art";
	//echo $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$data_entm[$i]["ARTCOD"]       = $cd_art;
		$data_entm[$i]["ARTLIB"]       = $lb_art;
		$data_entm[$i]["FRS"]          = Get_Frs($dbsgs,$exe,$row[2],$row[3],"CONTE");
		$data_entm[$i]["DATEACHA"]     = $row[0];
		$data_entm[$i]["QTE"]          = $row[1];
		$data_entm[$i]["BCCOD"]        = $row[2];
		$data_entm[$i]["BEPUHTFAC"]    = $row[4];
		$data_entm[$i]["DEVCOD"]       = "";
		$data_entm[$i]["DEVCOUR"]      = 0;
	   $i++;
	}
}


function Cal_BEEtr($cd_art,$lb_art,$dbsgs,&$data_ente,$exe)
{
	$entreq = "SELECT A.BEDATREC, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, A.BCCOD, A.BCEXE,
	                  B.BEPUHTFAC, A.DEVCOD, A.DEVCOUR
			   FROM BEETRE A LEFT JOIN BEETRD B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = $exe 
			   AND B.ARTCOD = $cd_art";
	//echo $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch())
	{
		$data_ente[$i]["ARTCOD"]       = $cd_art;
		$data_ente[$i]["ARTLIB"]       = $lb_art;
		$data_ente[$i]["FRS"]          = Get_Frs($dbsgs,$exe,$row[2],$row[3],"BCETRE");
		$data_ente[$i]["DATEACHA"]     = $row[0];
		$data_ente[$i]["QTE"]          = $row[1];
		$data_ente[$i]["BCCOD"]        = $row[2];
		$data_ente[$i]["BEPUHTFAC"]    = $row[4];
		$data_ente[$i]["DEVCOD"]       = get_devise($dbsgs,$exe,$row[5]);
		$data_ente[$i]["DEVCOUR"]      = $row[6];
	   $i++;
	}
	
}
//Fournisseur
function Get_Frs($dbsgs,$exe,$bccod,$bcexe,$tbl)
{
	if ($tbl == "CONTE")
		$req = "SELECT B.FRSCOD, B.FRSNOM FROM CONTE A LEFT JOIN FRS B ON A.FRSCOD = B.FRSCOD
		         WHERE A.CONTCOD = $bccod AND A.CONTEXE = $bcexe";
				
	else
		$req = "SELECT B.FRSCOD, B.FRSNOM FROM BCE A LEFT JOIN FRS B ON A.FRSCOD = B.FRSCOD 
		         WHERE A.BCCOD = $bccod AND A.BCEXE = $bcexe";
	//echo $req;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
		return $row[0]." ".$row[1];
	else
		return null;
}

//Cour devise
function get_devise($dbsgs,$exe,$dev)
{
	$reqdev = "SELECT DEVLIB FROM DEVISE WHERE  DEVCOD = $dev AND DEVEXE = $exe";
	$stmt = $dbsgs->prepare($reqdev);
	$stmt->execute();
	if($row = $stmt->fetch())
	   return $row[0];
    else
	   return "";
}

?>
<head>
<title>Historique des Prix</title>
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
<p><div align="center" class="Titre_bleu">Etat Historique des Prix</div></p>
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
	$data_pri = null;
	$reqart = "SELECT ARTCOD, ARTLIB FROM ART WHERE 1=1";
	if ($_POST["art"] > 0) 
		$reqart  = $reqart ." AND ARTCOD = ".$_POST["art"]; 
	else
		if ($_POST["grp"] > 0) 
			$reqart  = $reqart ." AND SUBSTR(DIGITS(ARTCOD), 1, 2) = ".$_POST["grp"]; 
	$reqart  = $reqart ." ORDER BY ARTCOD";
	//echo $reqart;
	$stmt = $dbsgs->prepare($reqart);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		//BE (LOCAL)
		Cal_BELoc($row[0],$row[1],$dbsgs,&$data_ent,$exe);
		//BEMARCHE (MARCHE)
		Cal_BEMar($row[0],$row[1],$dbsgs,&$data_entm,$exe);
		//BEETR (ETRANGER)
		Cal_BEEtr($row[0],$row[1],$dbsgs,&$data_ente,$exe);
		//print_r($data_entm);
		$data_pri = array_merge((array)$data_pri,(array)$data_ent, (array)$data_entm, (array)$data_ente);
		sort($data_pri);
      //  var_dump($data_pri);
	}
	//$data_pri = array_merge($data_ent, $data_entm, $data_ente);
	$titre = "Etat Historique des Prix <br>";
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
            <th>Libell&eacute; Article</th>         
            <th>Fournisseur</th>
            <th>Date d'Achat</th>
            <th>Quantit&eacute;</th>
            <th>Code B.C</th>
            <th>P.U</th>
            <th>Code Devise</th>
            <th>Cour Devise</th>
                        
        </tr></thead>
		<tbody>
   
    
<?php

for($i=0; $i<sizeof($data_pri); $i++)
{
	$dt = $data_pri[$i]["DATEACHA"];
	if(fmod($i,2) == 0)
		$class = "radeA";
	else
		$class = "gradeB";
	echo '<tr class="'.$class.'">
	           <td align="right">'.$data_pri[$i]["ARTCOD"].'</td>
	           <td align="left">'.$data_pri[$i]["ARTLIB"].'</td>
			   <td align="right">'.$data_pri[$i]["FRS"].'</td>
			   <td align="right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			   <td align="right">'.$data_pri[$i]["QTE"].'</td>
				<td align="right">'.$data_pri[$i]["BCCOD"].'</td>
			   <td align="right">'.$data_pri[$i]["BEPUHTFAC"].'</td>
			   <td align="right">'.$data_pri[$i]["DEVCOD"].'</td>
			   <td align="right">'.$data_pri[$i]["DEVCOUR"].'</td>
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