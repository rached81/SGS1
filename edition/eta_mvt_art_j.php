<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;
$data_mvt = null;
$exe = $_SESSION["exe"];
function add_mvt($data_mvt,$mvts)
{
	for($i=0; $i<sizeof($data_mvt);$i++)
	{
		for($j=0; $j<sizeof($mvts);$j++)
		{
			if ($data_mvt[$i]["JOUR"] == $mvts[$j]["JOUR"])
			{
				$data_mvt[$i]["STKENT"] += $mvts[$j]["STKENT"];
				$data_mvt[$i]["STKSORT"] += $mvts[$j]["STKSORT"];
			}
		}
	}
	return $data_mvt;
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
function init_mvt($exe,$mois)
{
	$nbj = date('t',mktime(0, 0, 0, $mois, 1, $_SESSION["exe"])); 
	for($i=0;$i<$nbj;$i++)
	{
		if ($i<9)
			$data_stk[$i]["JOUR"]    = $exe.$mois."0".($i+1);
		else
			$data_stk[$i]["JOUR"]    = $exe.$mois.($i+1);
		$data_stk[$i]["STKENT"]  = 0;
		$data_stk[$i]["STKSORT"] = 0;
	}
	return $data_stk;
}

//ENTREES BE
function Cal_BE($dbsgs,$exe,$mag,$art,$tbl,$mois)
{
	$mvt = null;
	$i=0;
	$entreq = "SELECT SUM(B.BEQTE + B.BEQTSP - B.BEQTANOM) AS QTE, A.BEDATREC 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B 
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                     
			   WHERE A.BEEXE = $exe AND B.ARTCOD = $art AND A.MAGCOD = $mag 
			   AND SUBSTRING(A.BEDATREC, 5, 2) = '$mois'
			   GROUP BY A.BEDATREC";
	//echo $entreq;
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["JOUR"]    = $row[1];
		$mvt[$i]["STKENT"]  = $row[0];
		$mvt[$i]["STKSORT"] = 0;
		$i++;	
	}
	return $mvt;
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,$exe,$mag,$art,$nature,$mois)
{
	$mvt = null;
	$i=0;
	$condition_magasin = "";
	if ($nature == "E")
		$condition_magasin = "A.MAGDEM = ".$mag;
	if ($nature == "S")
		$condition_magasin = "A.MAGDES = ".$mag;
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT SUM(B.BTIQREC) AS QTE, A.BTIDATE
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = $exe  AND $condition_magasin AND B.ARTCOD = $art 
			   AND B.ETBONCOD = 14  AND SUBSTRING(A.BTIDATE, 5, 2) = '$mois' 
			   GROUP BY A.BTIDATE";
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["JOUR"]    = $row[1];
		$mvt[$i]["STKENT"]  = 0;
		$mvt[$i]["STKSORT"] = 0;
		if ($nature == "E")
			$mvt[$i]["STKENT"]  = $row[0];
		else
			$mvt[$i]["STKSORT"] = $row[0];
		$i++;	
	}
	return $mvt;
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,$exe,$mag,$art,$nature,$mois)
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
	$sortreq = "SELECT SUM(B.BCNQLIV) AS QTE, A.BCNDATE
				FROM $tble A LEFT JOIN $tbld B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = $exe AND A.MAGCOD = $mag AND B.ARTCOD = $art 
				AND B.ETBONCOD = 8 AND SUBSTRING(A.BCNDATE, 5, 2) = '$mois' 
			   	GROUP BY A.BCNDATE";
	//print $sortreq."<br>";
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["JOUR"]    = $row[1];
		$mvt[$i]["STKENT"]  = 0;
		$mvt[$i]["STKSORT"] = $row[0];
		$i++;	
	}
	return $mvt;
}
function tri_mvt(&$data_mvt)
{
	print_r ($data_mvt); 
	foreach ($data_mvt as $key => $row) 
		$mvt_date[$key] = $row["JOUR"];

	// Trie les données par volume décroissant, edition croissant
	// Ajoute $data en tant que dernier paramètre, pour trier par la clé commune
	array_multisort($mvt_date, SORT_ASC,&$data_mvt);
	//$data_mvt = trie_tableau($data_mvt, "DATE");
	
}
envusr($dbsgs, $srv, $prof, $mag);
?>
<head>
<title>Fiche Stock des articles globale / par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">
	<div id="container">
		<div class="full_width big" align="center">Consommations Mensuelles d'un article</div>
		<h1>Requ&ecirc;te des consommations </h1>
		<form name="frm" id="frm" action="" method="POST">
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="20%"><div align="right"><span class="Libelle">Mois</span></div></td>
                            <td width="10%"><input type="text" name="mois" size="2" value="" maxlength="2"/>/<?php print $exe; ?></td>
                            <td width="20%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="10%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="40%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                </table>
              </fieldset>
			</td></tr></table>
		</form>
        <table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
        
<?php
//Access à la page pour la 1ere fois
if(isset($_POST["art"]))
{
	$art = $_POST["art"];
	$mois = $_POST["mois"];
	//$mag = $_POST["mag"];
	if (strlen($mois) < 2)
		$mois =  "0".$mois;
	//INITIALISATION DU TABLEAU DES STOCKS
	$data_stk = init_mvt($exe,$mois);
	
	//ENTREES BE
	//BE (LOCAL)
	$data_stk = add_mvt($data_stk,Cal_BE($dbsgs,$exe,$mag,$art,"BE", $mois));
	//BEETR (ETRANGER)
	$data_stk = add_mvt($data_stk,Cal_BE($dbsgs,$exe,$mag,$art,"BEETR", $mois));
	//BEMARCHE (MARCHE)
	$data_stk = add_mvt($data_stk,Cal_BE($dbsgs,$exe,$mag,$art,"BEMARCHE", $mois));
	//BTI (ENTREES)
	$data_stk = add_mvt($data_stk,Cal_BTI($dbsgs,$exe,$mag,$art,"E", $mois));
	//SORTIES 
	//BCN FERREE :
	$data_stk = add_mvt($data_stk,Cal_BCN($dbsgs,$exe,$mag,$art,"F", $mois));
	//BCN BUS :
	$data_stk = add_mvt($data_stk,Cal_BCN($dbsgs,$exe,$mag,$art,"B", $mois));
	//BCN HABILLEMENT :
	$data_stk = add_mvt($data_stk,Cal_BCN($dbsgs,$exe,$mag,$art,"H", $mois));
	//BTI (SORTIE) :
	$data_stk = add_mvt($data_stk,Cal_BTI($dbsgs,$exe,$mag,$art,"S", $mois));
	//print_r ($data_stk); 
	//tri_mvt(&$data_stk);
	$artreq = "SELECT ARTLIB FROM ART WHERE ARTCOD = ".$art;
	$stmt = $dbsgs->prepare($artreq);
	$stmt->execute();
	if($row = $stmt->fetch())
		$titre = "Etat des mouvements mensuels par jour dans le magasin $mag<br> de l'article ".$art." || ".$row[0]." pour le mois $mois/".$_SESSION["exe"]; 
	
?>	
<div id="container">
	<h1> <?php echo $titre; ?></h1>
	<table cellpadding="0" cellspacing="0" border="1" width="50%" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
			<th>Journ&eacute;e</th>
            <th>Quantit&eacute; entr&eacute;e</th>
			<th>Quantit&eacute; sortie</th>
        </tr></thead>
		<tbody>
<?php 
$tote = 0;
$tots = 0;
for($i=0; $i<sizeof($data_stk); $i++)
{
	$dt = $data_stk[$i]["JOUR"];
	if (($i % 2) == 0)
		$bg = 'bgcolor="#B1CFFC"';
	else
		$bg = "";
	echo '<tr '.$bg.'>
			  <td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
			  <td align = "right">'.number_format($data_stk[$i]["STKENT"],3, ","," ").'</td>
			  <td align = "right">'.number_format($data_stk[$i]["STKSORT"],3, ","," ").'</td>
		  </tr>';	
		  $tote += $data_stk[$i]["STKENT"];
		  $tots += $data_stk[$i]["STKSORT"];
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "left"><strong>Total</strong></td>
			  <td align = "right"><strong>'.number_format($tote,3, ","," ").'</strong></td>
			  <td align = "right"><strong>'.number_format($tots,3, ","," ").'</strong></td>
		  </tr>';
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