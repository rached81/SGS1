<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

//Fournisseur
function Get_Frs($dbsgs,$exe,$tblc,$bccod,$bcexe)
{
	if ($tblc == "CONTE")
		$req = "SELECT FRSCOD FROM CONTE WHERE CONTCOD = $bccod AND CONTEXE = $bcexe";
	else
		$req = "SELECT FRSCOD FROM BCE WHERE BCCOD = $bccod AND BCEXE = $bcexe";
	//echo $req;
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
		return $row[0];
	return 0;

}

//Unité distribution
function Get_UD($dbsgs,$art)
{
	$requd = "SELECT B.UDLIB, B.UDTAILLE FROM ART A LEFT JOIN UDIST B ON A.UDCOD = B.UDCOD
	          WHERE A.ARTCOD = $art";
			 // echo $requd;
	$stmt = $dbsgs->prepare($requd);
	$stmt->execute();
	if($row = $stmt->fetch())
		return $row[0]." ".$row[1];
	return "indéfini";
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


//ENTREES 
function Cal_BE($dbsgs,$data_ent,$exe,$tbl,$tblc)
{
	if ($tblc == "CONTE")
		$bc = "A.CONTCOD, A.CONTEXE";
	else 
		$bc = "A.BCCOD, A.BCEXE";
		
	$data_ent = null;
	$entreq = "SELECT  B.BESEQ, A.BECOD, A.BENFACT, B.ARTCOD,  B.BEPUHTFAC, A.BEDATREC,
	                 (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, $bc 
			   FROM  ".$tbl."E A LEFT JOIN ".$tbl."D B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE
			   WHERE A.BEEXE = $exe";
			  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch())
	{
		    $data_ent[$i]["BECOD"]     = $row[0];
			$data_ent[$i]["BESEQ"]     = $row[1];
			$data_ent[$i]["BENFACT"]   = $row[2];
			$data_ent[$i]["ARTCOD"]    = $row[3];
			$data_ent[$i]["UD"]        = Get_UD($dbsgs,$row[3]);
			$data_ent[$i]["BEPUHTFAC"] = $row[4];
			$data_ent[$i]["BEDATREC"]  = $row[5];
			$data_ent[$i]["FRS"]       = Get_Frs($dbsgs,$exe,$tblc,$row[7],$row[8],
															$_POST["codfrs"], $_POST["nfrs"]);
			 if($tbl == 'BEETR')
				$data_ent[$i]["DEVCOUR"] = Get_Devise($dbsgs,$row[0]);
			else
				$data_ent[$i]["DEVCOUR"] = 0;
			//if($data_ent[$i]["FRS"] != null)
			//{
				$data_ent[$i]["QTE"]       = $row[6];
				$data_ent[$i]["VALEUR"]    = $row[6] * $row[4];
				$i++;
			//}
			//else
				//$data_ent[$i]= null;
	}
	if($data_ent[0] != null)
	{
		// Obtient une liste de colonnes
		//foreach ($data_ent as $key => $row)
			//$frs[$key]  = $row["FRS"];
		// Trie les données par volume décroissant, edition croissant
		// Ajoute $data en tant que dernier paramètre, pour trier par la clé commune
		//array_multisort($frs, SORT_DESC, $data_ent);
		echo '<div id="container">
			<table cellpadding="0" cellspacing="0" border="1" align="center" >
			<thead bgcolor="#CCCCCC"><tr>				
				<th>Num&eacute;ro B.E</th>
				<th>Article</th>
				<th>Fournisseur</th>
				<th>Date</th>
				<th>U.D</th>
				<th>Quantit&eacute;</th>
				<th>Valeur</th>
				<th>P.U</th>
				<th>N&deg;Facture</th>
				<th>Devise</th>
			</tr></thead>
			<tbody>';
		$tots = 0;   
		for($i=0; $i<sizeof($data_ent); $i++)
		{
			$dt = $data_ent[$i]["BEDATREC"];
			if(fmod($i,2) == 0)
				$class = "radeA";
			else
				$class = "gradeB";
			echo '<tr class="'.$class.'">
					  
					   <td align="right">'.$data_ent[$i]["BECOD"].'</td>
					   <td align="right">'.$data_ent[$i]["ARTCOD"].'</td> 
					   <td align="left">'.$data_ent[$i]["FRS"].'</td>					   
					   <td align="right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
					   <td align="right">'.$data_ent[$i]["UD"].'</td>
					   <td align="right">'.number_format($data_ent[$i]["QTE"], 3, ",", " ").' </td>
					   <td align="right">'.$data_ent[$i]["VALEUR"].'</td>
					   <td align="right">'.$data_ent[$i]["BEPUHTFAC"].'</td>
					   <td align="right">'.$data_ent[$i]["BENFACT"].'</td>
					   <td align="right">'.$data_ent[$i]["DEVISE"].'</td>
				  </tr>';
				  $tots += $data_ent[$i]["VALEUR"];
		}
		echo '<tr bgcolor="#CCCCCC">
					  <td align = "left" colspan="6" ><strong>Total</strong></td>
					  <td align = "right"><strong>'.number_format($tots,6, ","," ").'</strong></td>
				  </tr>
		</tbody>
		</table>
		</div>';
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
<p><div align="center" class="Titre_bleu">Etat des Entr&eacute;es  par  Bon d'ent&eacute;e</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="80%" align="center">
                        <tr>
                        <td align="center">
	                          <select name="type">
                                 <option value="Tous" selected>Tous les entr&eacute;s</option>
		                         <option value="local">Entr&eacute;s Local</option>
		                          <option value="etrange">Entr&eacute;s Etrang&eacute;</option>
		                           <option value="marche">Entr&eacute;s March&eacute;</option>
	                            </select>
	
                        </td>

                            <td align="center"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
<?php
if(isset($_POST["type"]))
{
	$exe = $_SESSION['exe'];
	$type = $_POST["type"];
    $titre = "Etat des entr&eacute;es par code B.E";
	
	if($type == "Tous")
	{
	echo '<div id="container">
			<h1><div align="center" class="Titre_bleu">'.$titre.'</div></h1>
			<h1><div align="left" class="Titre_tab1">1- Entr&eacute;es des achats Locaux</div></h1>';
	//BE (LOCAL)
	Cal_BE($dbsgs,&$data_ent,$exe,"BE","BCE");
	//BEMARCHE (MARCHE)
echo '<h1><div align="left" class="Titre_tab1">2- Entr&eacute;es des achats par contrat (march&eacute;e)</div></h1>';
	Cal_BE($dbsgs,&$data_ent,$exe,"BEMARCHE","CONTE" );
	//BEETR (ETRANGER)
	echo '<h1><div align="left" class="Titre_tab1">3- Entr&eacute;es des achats Etrang&eacute;s</div></h1>';
	Cal_BE($dbsgs,&$data_ent,$exe,"BEETR","BCETRE");
	echo '</div>';
	}
	if ($type == "local")
	{
		echo '<div id="container">
			<h1><div align="center" class="Titre_bleu">'.$titre.'</div></h1>
			<h1><div align="left" class="Titre_tab1">1- Entr&eacute;es des achats Locaux</div></h1>';
	
	Cal_BE($dbsgs,&$data_ent,$exe,"BE","BCE");
	}
	if ($type == "etrange")
	{
	
	echo '<h1><div align="left" class="Titre_tab1">3- Entr&eacute;es des achats Etrang&eacute;s</div></h1>';
	Cal_BE($dbsgs,&$data_ent,$exe,"BEETR","BCETRE");
	}
	if ($type == "marche")
	{
		echo '<h1><div align="left" class="Titre_tab1">2- Entr&eacute;es des achats par contrat (march&eacute;e)</div>              </h1>';
	Cal_BE($dbsgs,&$data_ent,$exe,"BEMARCHE","CONTE" );
	
	 
	}
	
	
	
}


?>    
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>
	
	
	
	
	
	
	
	
	
	
	
	