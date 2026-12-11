<?php
ini_set('memory_limit', '-1');
require("./menu.php");
require("./verif1.php");
require("./timer.php");
$data_stk = null;
$data_mvt = null;
function add_mvt(&$data_mvt,$mvts)
{
	$data = null;
	if ($data_mvt == null)
		$data = $mvts;
	else
		if($mvts == null)
			$data = $data_mvt;
		else
			$data = array_merge($data_mvt,$mvts);
	$data_mvt = $data;
}
//Récupération de l'environnement de l'utilisateur
function envusr($dbsgs, &$srv, &$prof, &$mag)
{
	$requtil="SELECT A.SUTICOD, A.PROFCOD, B.MAGCOD 
			  FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD 
			  WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
	$stmt = $dbsgs->prepare($requtil);
	$stmt->execute();
	if($row_util = $stmt->fetch()) 
	{
		$srv  = $row_util[0];
		$prof = $row_util[1];
		$mag  = $row_util[2];
	}
	else
	{
		$srv  = 0;
		$prof = 0;
		$mag  = 4610;
	}
	if(($prof >= 25) && ($prof <= 34))
	{
		switch($prof)
		{
			case 25 : 
				$mag = 4610;
				break;
			case 26 : 
				$mag = 1;
				break;
			case 27 : 
				$mag = 2;
				break;
			case 28: 
				$mag = 4620;
				break;
			case 29 : 
				$mag = 4630;
				break;
			case 30 : 
				$mag = 4640;
				break;
			case 31 : 
				$mag = 4650;
				break;
			case 32: 
				$mag = 4660;
				break;
			case 33 : 
				$mag = 4670;
				break;
			case 34 : 
				$mag = 4680;
		}
	}
}

//Etat Actuel du stock
function init_stk($dbsgs,$exe,$mag,$art)
{
	$stkreq = "SELECT STKINIT, STKENT , STKSORT , STKACT 
	           FROM STK WHERE STKEXE = ".$exe." AND ARTCOD = ".$art." AND MAGCOD = ".$mag;
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_stk["STKINIT"] = $row[0]; //STKINIT
		$data_stk["STKENT"]  =  $row[1];//BE et BTI
		$data_stk["STKSORT"] = $row[2];//BCN et BTI
		$data_stk["STKACT"]  = $row[3];//BCN et BTI
	}
	return $data_stk;
}

//ENTREES BE
function Cal_BE($dbsgs,$exe,$mag,$art,$tbl)
{
	$mvt = null;
	$i=0;
	$entreq = "SELECT A.BECOD, (B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, A.BEDATE 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEEXE = ".$exe." AND B.ARTCOD = ".$art." AND A.MAGCOD = ".$mag;  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		if ($tbl == "BE")       $mvt[$i]["TYPE"] = "E Loc";	
		if ($tbl == "BEETR")    $mvt[$i]["TYPE"] = "E Etr";	
		if ($tbl == "BEMARCHE") $mvt[$i]["TYPE"] = "E Mar";
		$mvt[$i]["NAT"]    = 1;
		$mvt[$i]["CODE"]   = $row[0]."/".$exe;
		$mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["QTE"]    = $row[1];
		$mvt[$i]["DATE"]   = $row[2];
		$mvt[$i]["STK"]    = 0;
		$i++;	
	}
	return $mvt;
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,$exe,$mag,$art,$nature)
{
	$mvt = null;
	$i=0;
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDEM = ".$mag;
		$type = "E Trs";
		$nat = 1;
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.MAGDES = ".$mag;
		$type = "S Trs";
		$nat = 2;
	}
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT A.BTICOD, B.BTIQREC, A.BTIDATE, A.MAGDEM 
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = ".$exe."  AND ".$condition_magasin." AND B.ARTCOD = ".$art." AND B.ETBONCOD = 14";   
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["TYPE"] = $type;	
		$mvt[$i]["NAT"] = $nat;
		$mvt[$i]["CODE"] = $row[0]."/".$exe;
		$mvt[$i]["QTE"] = $row[1];
		$mvt[$i]["DATE"] = $row[2];
		if($type == 2) $mvt[$i]["MAGDEM"] = $row[3];
		else $mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["STK"] = 0;
		$i++;	
	}
	return $mvt;
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,$exe,$mag,$art,$nature)
{
	$mvt = null;
	$i=0;
	$tble = "";
	$tbld = "";
	if ($nature == "F")
	{
		$tble = "BCNE";
		$tbld = "BCND";
	}
	if($nature == "B")
	{
		$tble = "BCNEB";
		$tbld = "BCNDB";
	}
	if($nature == "H")
	{
		$tble = "BCNHABE";
		$tbld = "BCNHABD";
	}
	if($tble == "")	return 0;
	$sortreq = "SELECT A.BCNCOD, B.BCNQLIV, A.BCNDVAL  
				FROM ".$tble." A LEFT JOIN ".$tbld." B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = ".$exe." AND A.MAGCOD = ".$mag." AND B.ARTCOD = ".$art." AND B.ETBONCOD = 8";    		
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["TYPE"] = "S Cons";	
		$mvt[$i]["NAT"] = "2";
		$mvt[$i]["CODE"] = $row[0]."/".$exe;
		$mvt[$i]["QTE"] = $row[1];
		$mvt[$i]["DATE"] = $row[2];
		$mvt[$i]["MAGDEM"] = "";
		$mvt[$i]["STK"] = 0;
		$i++;	
	}
	return $mvt;
}
function qte_after_mvt(&$data_mvt,$qte_init)
{
	foreach ($data_mvt as $key => $row) 
		$mvt_date[$key] = $row["DATE"];

	// Trie les données par volume décroissant, edition croissant
	// Ajoute $data en tant que dernier paramètre, pour trier par la clé commune
	array_multisort($mvt_date, SORT_ASC,&$data_mvt);
	//$data_mvt = trie_tableau($data_mvt, "DATE");
	if($data_mvt[0]["NAT"] == 1 )
		$data_mvt[0]["STK"] = $qte_init + $data_mvt[0]["QTE"];
	if($data_mvt[0]["NAT"] == 2 )
		$data_mvt[0]["STK"] = $qte_init - $data_mvt[0]["QTE"];  
	for($i=1; $i<sizeof($data_mvt); $i++)
	{
		if($data_mvt[$i]["NAT"] == 1 )
			$data_mvt[$i]["STK"] = $data_mvt[$i-1]["STK"] + $data_mvt[$i]["QTE"];
		if($data_mvt[$i]["NAT"] == 2 )
			$data_mvt[$i]["STK"] = $data_mvt[$i-1]["STK"] - $data_mvt[$i]["QTE"];
	}
	print_r ($data_mvt[$i]); 
}
envusr($dbsgs, $srv, $prof, $mag);
?>
<head>
<title>Fiche Stock des articles globale / par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "css/mm_style.css";
			@import "css/demo_page.css";
			@import "css/demo_table.css";
			@import "css/pastelbutton.css";
			@import "css/calendar.css";
			
</style>
<script type="text/javascript" src="JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
$(document).ready(function(){$('.dtinv').mask('99/99/9999');});
</script>
</head>
<body id="dt_example">
	<div id="container">
		<div class="full_width big" align="center">Fiche Article pour le magasin <?php echo $mag; ?></div>
		<h1>recherche d'article</h1>
		<form name="frm" id="frm" action="" method="POST">
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="20%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="20%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="20%"><div align="right"><span class="Libelle">Date inventaire</span></div></td>
                            <td width="20%"><input class="dtinv" type="text" name="dtinv" size="10" value="" maxlength="10"/></td>
                            <td width="20%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 </fieldset>
			</td></tr></table>
		</form>
        <table width="80%" align="center"><tr><td align="center"><img src="images/bas.gif" width="800" height="4"></td></tr></table>
        
<?php
//Access à la page pour la 1ere fois
if(isset($_POST["art"]))
{
	$art   = $_POST["art"];
	$exe   = $_SESSION["exe"];
	$dtinv = substr($_POST['dtinv'],6,4).substr($_POST['dtinv'],3,2).substr($_POST['dtinv'],0,2);

	//INITIALISATION DU TABLEAU DES STOCKS
	$data_stk = init_stk($dbsgs,$exe,$mag,$art);
	
	//ENTREES BE
	//BE (LOCAL)
	add_mvt(&$data_mvt,Cal_BE($dbsgs,$exe,$mag,$art,"BE"));
	//BEETR (ETRANGER)
	add_mvt(&$data_mvt,Cal_BE($dbsgs,$exe,$mag,$art,"BEETR"));
	//BEMARCHE (MARCHE)
	add_mvt(&$data_mvt,Cal_BE($dbsgs,$exe,$mag,$art,"BEMARCHE"));
	//BTI (ENTREES)
	add_mvt(&$data_mvt,Cal_BTI($dbsgs,$exe,$mag,$art,"E"));
	//SORTIES 
	//BCN FERREE :
	add_mvt(&$data_mvt,Cal_BCN($dbsgs,$exe,$mag,$art,"F"));
	//BCN BUS :
	add_mvt(&$data_mvt,Cal_BCN($dbsgs,$exe,$mag,$art,"B"));
	//BCN HABILLEMENT :
	add_mvt(&$data_mvt,Cal_BCN($dbsgs,$exe,$mag,$art,"H"));
	//BTI (SORTIE) :
	add_mvt(&$data_mvt,Cal_BTI($dbsgs,$exe,$mag,$art,"S"));
	qte_after_mvt(&$data_mvt,$data_stk["STKINIT"]);
	$artreq = "SELECT ARTLIB FROM ART WHERE ARTCOD = ".$art;
	$stmt = $dbsgs->prepare($artreq);
	$stmt->execute();
	if($row = $stmt->fetch())
		$titre = "Fiche de article ".$art." || ".$row[0]; 
?>	
<div id="container">
	<h1> <?php echo $titre; ?></h1>
    <table width="100%" align="center">
    	<tr>
            <td width="15%" ><div align="right"><span class="Libelle">Stock Initial: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKINIT"], 3, ",", " ");?></div></td>
            <td width="15%" ><div align="right"><span class="Libelle">Entr&eacute;e en Stock: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKENT"], 3, ",", " ");?></div></td>
            <td width="15%" ><div align="right"><span class="Libelle">Stock de Sortie: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKSORT"], 3, ",", " ");?></div></td>
            <td width="15%" ><div align="right"><span class="Libelle">Stock actuel: </span></div></td>
            <td width="10%" ><div align="left"><?php echo number_format($data_stk["STKACT"], 3, ",", " ");?></div></td>														
        </tr>
    </table>
	<table cellpadding="0" cellspacing="0" border="1" width="100%" >
		<thead bgcolor="#CCCCCC"><tr>
			<th>Nature</th>
            <th>Code BTI/BE</th>
			<th>Quantit&eacute;</th>
			<th>Date du mouvement</th>
			<th>Quantit&eacute; en Stock</th>
        </tr></thead>
		<tbody>
<?php
for($i=0; $i<sizeof($data_mvt); $i++)
{
	$dt = $data_mvt[$i]["DATE"];
	if($dt > $dtinv)
		break;
	if($data_mvt[$i]["NAT"] == 1)
		$class = "Entree";
	else
		$class = "Sortie";
	echo '<tr class="'.$class.'">
			  <td align = "left">'.$data_mvt[$i]["TYPE"].'</td>
			  <td align = "right">'.$data_mvt[$i]["CODE"].'</td>
			  <td align = "right">'.number_format($data_mvt[$i]["QTE"], 3, ",", " ").'</td>
			  <td align = "center">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			  <td align = "right">'.number_format($data_mvt[$i]["STK"], 3, ",", " ").'</td>
		  </tr>';		 
}	
?>
		</tbody>
		<tfoot><tr bgcolor="#CCCCCC">
			<th>Nature</th>
            <th>Code BTI/BE</th>
			<th>Quantit&eacute;</th>
			<th>Date du mouvement</th>
			<th>Quantit&eacute; en Stock</th>
        </tr></tfoot>
	</table>
</div>	
<?php } ?>
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="JQuery/js/shCore.js"></script>
</div>	
</body>