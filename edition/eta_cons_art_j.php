<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;
$data_consom = null;
$exe = $_SESSION['exe'];
function add_mvt($data_consom,$mvts)
{
	return array_merge((array)$data_consom, (array)$mvts);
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

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($dbsgs,$exe,$mag,$art,$jour)
{
	$mvt = null;
	$i=0;
	$entreq = "SELECT SUM(B.BTIQREC) AS QTE, A.BTICOD
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIEXE = $exe  AND A.MAGDES = $mag AND B.ARTCOD = $art 
			   AND B.ETBONCOD = 14  AND A.BTIDATE =  '$jour' 
			   GROUP BY A.BTICOD ORDER BY A.BTICOD";
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["NAT"] = "Transfert";
		$mvt[$i]["ID"]  = $row[1];
		$mvt[$i]["QTE"] = $row[0];
		$mvt[$i]["BM"]  = "******";
		$i++;	
	}
	return $mvt;
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($dbsgs,$exe,$mag,$art,$nature,$jour)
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
	$sortreq = "SELECT SUM(B.BCNQLIV) AS QTE, A.BCNCOD  
				FROM $tble A LEFT JOIN $tbld B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNEXE = $exe AND A.MAGCOD = $mag AND B.ARTCOD = $art 
				AND B.ETBONCOD = 8 AND A.BCNDATE = '$jour' 
			   	GROUP BY A.BCNCOD ORDER BY A.BCNCOD";
	//print $sortreq."<br>";
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	while($row = $stmt->fetch())
	{
		$mvt[$i]["NAT"] = "Consomm.";
		$mvt[$i]["ID"]  = $row[1];
		$mvt[$i]["QTE"] = $row[0];
		if($nature == "B")
		{
			$bmreq = "SELECT BM FROM NBM WHERE BMEXE = $exe AND MAGCOD = $mag AND BCNCOD = ".$row[1];
			$stmt1 = $dbsgs->prepare($bmreq);
			$stmt1->execute();
			if($row1 = $stmt1->fetch())
				$mvt[$i]["BM"] =  $row1[0];	
			else
				$mvt[$i]["BM"]  = "******";
				
		}
		else
			$mvt[$i]["BM"]  = "******";
		$i++;	
	}
	return $mvt;
}
function tri_mvt(&$data_consom)
{
	print_r ($data_consom); 
	foreach ($data_consom as $key => $row) 
		$mvt_date[$key] = $row["JOUR"];

	// Trie les données par volume décroissant, edition croissant
	// Ajoute $data en tant que dernier paramètre, pour trier par la clé commune
	array_multisort($mvt_date, SORT_ASC,&$data_consom);
	//$data_consom = trie_tableau($data_consom, "DATE");
	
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
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
$(document).ready(function(){
      $('.date-pick').mask('99/99/'+document.frm.bcnexe.value);
    });
</script>
</head>
<body id="dt_example">
	<div id="container">
		<div class="full_width big" align="center">Consommation journali&egrave;re d'un article</div>
		<h1>Journ&eacute;e de travail</h1>
		<form name="frm" id="frm" action="" method="POST">
        <input name="bcnexe" type="hidden" value="<?php print $_SESSION["exe"]?>" >
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="20%"><div align="right"><span class="Libelle">Jour</span></div></td>
                            <td width="10%"><input class="date-pick" type="text" name="jour" size="10" value="" maxlength="2"/></td>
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
	$jour = $_POST["jour"];
	//$mag = $_POST["mag"];
	$sjour = substr($jour, 6, 4).substr($jour, 3, 2).substr($jour, 0, 2);
	
	//SORTIES 
	//BCN FERREE :
	$data_stk = add_mvt($data_stk,Cal_BCN($dbsgs,$exe,$mag,$art,"F", $sjour));
	//BCN BUS :
	$data_stk = add_mvt($data_stk,Cal_BCN($dbsgs,$exe,$mag,$art,"B", $sjour));
	//BCN HABILLEMENT :
	$data_stk = add_mvt($data_stk,Cal_BCN($dbsgs,$exe,$mag,$art,"H", $sjour));
	//BTI (SORTIE) :
	$data_stk = add_mvt($data_stk,Cal_BTI($dbsgs,$exe,$mag,$art, $sjour));
	//print_r ($data_stk); 
	//tri_mvt(&$data_stk);
	$artreq = "SELECT ARTLIB FROM ART WHERE ARTCOD = ".$art;
	$stmt = $dbsgs->prepare($artreq);
	$stmt->execute();
	if($row = $stmt->fetch())
		$titre = "Etat des consommations journali&egrave;res pour le magasin $mag<br> de l'article ".$art." || ".$row[0]." pour la journ&eacute;e $jour"; 
	
?>	
<div id="container">
	<h1> <?php echo $titre; ?></h1>
	<table cellpadding="0" cellspacing="0" border="1" width="50%" align="center" >
		<thead bgcolor="#CCCCCC"><tr>
			<th>Nature</th>
            <th>N&deg; BCN/BTI</th>
            <th>N&deg; BM</th>
			<th>Quantit&eacute;</th>
        </tr></thead>
		<tbody>
<?php 
$tots = 0;
for($i=0; $i<sizeof($data_stk); $i++)
{
	if (($i % 2) == 0)
		$bg = 'bgcolor="#B1CFFC"';
	else
		$bg = "";
	echo '<tr '.$bg.'>
			  <td align = "left">'.$data_stk[$i]["NAT"].'</td>
			  <td align = "right">'.$data_stk[$i]["ID"].'</td>
			  <td align = "right">'.$data_stk[$i]["BM"].'</td>
			  <td align = "right">'.number_format($data_stk[$i]["QTE"],3, ","," ").'</td>
		  </tr>';	
		  $tots += $data_stk[$i]["QTE"];
}
echo '<tr bgcolor="#CCCCCC">
			  <td align = "left" colspan="3" ><strong>Total</strong></td>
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