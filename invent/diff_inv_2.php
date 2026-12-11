<?php
ini_set('memory_limit', '-1');
session_start();
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../pdo_connect.php");
$data_stk = null;
function index_data_stk($art,$nb_art,$data_stk)
{
	for($i=0; $i<= $nb_art;$i++)
		if ($art == $data_stk[$i]["ARTCOD"])
			return $i;
	return -1;	
}

//INITIALISATION DU TABLEAU DES STOCKS
function init_stk($dbsgs,&$data_stk,$exe,$mag)
{
	
	$stkreq = "SELECT A.ARTCOD, A.STKINIT, B.ARTJJI, B.ARTMMI, B.ARTAAI, ARTQTE
		       FROM STK A LEFT JOIN INVART$exe B ON A.MAGCOD = B.ARTMAG AND A.ARTCOD = B.ARTART
			   WHERE STKEXE = $exe AND MAGCOD = $mag  AND (B.ARTJJI + B.ARTMMI + B.ARTAAI) > 0 
			   ORDER BY ARTCOD";
	//echo $stkreq;		   
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		if ($row[0] < 10000000)
			$grp = substr($row[0],0,1);
		else
			$grp = substr($row[0],0,2);
		if (!empty($_POST["grp"]))
		{
			if ($grp < $_POST["grp"])
				continue;
			if ($grp > $_POST["grp"])
				break;
		}
		$data_stk[$i]["ARTCOD"] = $row[0]; //ARTCOD
		$data_stk[$i]["STKINIT"] = $row[1]; //STKINIT
		$data_stk[$i]["DATINV"] = $row[2] + $row[3]*100 + $row[4]*10000; //DATE INVENTAIRE
		$data_stk[$i]["QTEINV"] = $row[5]; //QUANTITE INVENTAIRE
		$data_stk[$i]["QTEENT"] = 0;//BE et BTI et BR
		$data_stk[$i]["QTESORT"] = 0;//BCN et BTI
		$data_stk[$i]["PUMP"] = 0;//PUMP
		$pumpreq = "SELECT ARTPUMP FROM ART$exe WHERE ARTCOD = ".$row[0];		   
		$stmt1 = $dbsgs->prepare($pumpreq);
		$stmt1->execute();
		if($row1 = $stmt1->fetch()) 
			$data_stk[$i]["PUMP"] = $row1[0];//PUMP
		$i++;
	}
	return $i;
}


//ENTREES BE
function Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,$tbl)
{
	$entreq = "SELECT SUM(B.BEQTE + B.BEQTSP) 
			   FROM ".$tbl."E A LEFT JOIN ".$tbl."D B                        
			   ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE                      
			   WHERE A.BEDATREC < '".$data_stk[$i]["DATINV"]."' 
			   AND A.BEEXE = $exe 
			   AND A.MAGCOD = $mag 
			   AND B.ARTCOD = ".$data_stk[$i]["ARTCOD"];  
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i]["QTEENT"] = $data_stk[$i]["QTEENT"] + $row[0]; 
	
}

//BTI ($nature = "E" --> Entrées ; "S" --> Sortie)
function Cal_BTI($i,$dbsgs,&$data_stk,$exe,$mag,$nature)
{
	$condition_magasin = "";
	if ($nature == "E")
	{
		$condition_magasin = "A.MAGDEM = $mag";
		$champ = "QTEENT";
	}
	if ($nature == "S")
	{
		$condition_magasin = "A.MAGDES = $mag";
		$champ = "QTESORT";
	}
	if ($condition_magasin == "") 
		return 0;	
	$entreq = "SELECT SUM(B.BTIQREC)
			   FROM BTIE A LEFT JOIN BTID B ON A.BTICOD = B.BTICOD AND A.BTIEXE = B.BTIEXE 
			   WHERE A.BTIDATE < '".$data_stk[$i]["DATINV"]."' 
			   AND  A.BTIEXE = $exe  
			   AND $condition_magasin 
			   AND B.ETBONCOD = 14
			   AND B.ARTCOD = ".$data_stk[$i]["ARTCOD"];
	$stmt = $dbsgs->prepare($entreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i][$champ] = $data_stk[$i][$champ] + $row[0];
		
}

//BCN ($nature = "B" --> BUS ; "F" --> FEREE ; "H" --> HABILLEMENT)
function Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,$nature)
{
	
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
	$sortreq = "SELECT SUM(B.BCNQLIV) 
				FROM ".$tble." A LEFT JOIN ".$tbld." B ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE
				WHERE A.BCNDATE < '".$data_stk[$i]["DATINV"]."' 
				AND A.BCNEXE = $exe 
				AND A.MAGCOD = $mag 
				AND B.ARTCOD = ".$data_stk[$i]["ARTCOD"]." 
				AND B.ETBONCOD = 8";  
	//echo $entreq."<br>";
	$stmt = $dbsgs->prepare($sortreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i]["QTESORT"] = $data_stk[$i]["QTESORT"] + $row[0];
}

//BR (Bon de retour)
function Cal_BR($i,$dbsgs,&$data_stk,$exe,$mag)
{
	$mvt = null;
	$brreq = "SELECT SUM(QTERET)
	          FROM BRD A LEFT JOIN BCNEB B ON BRCOD = BCNCOD AND BREXE = BCNEXE
	          WHERE B.BCNDATE < '".$data_stk[$i]["DATINV"]."' 
			  AND A.BREXE = $exe 
			  AND B.MAGCOD = $mag 
			  AND A.ARTCOD = ".$data_stk[$i]["ARTCOD"];    		
	$stmt = $dbsgs->prepare($brreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_stk[$i]["QTEENT"] += $row[0];
		
}
?>
<head>
<title>diff inv par mag et grp</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">
<p><div class="full_width big" align="center">Calcul de la diff&eacute;rence d'inventaire II</div></p>
		<h1>Magasin</h1>
		<form name="frm" id="frm" action="" method="POST">
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="20%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="20%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
                            <td width="20%"><div align="right"><span class="Libelle">Groupe</span></div></td>
                            <td width="20%"><input type="text" name="grp" size="2" value="" maxlength="4"/></td>
                            <td width="20%"><input class="pastelButton3" type="submit" value="Lancer le calcul" /></td>
                        </tr>
                     </table>
                 </fieldset>
			</td></tr></table>
		</form>
        <table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
</div>	
<?php
//Access à la page pour la 1ere fois
if(isset($_POST["mag"]))
{

	$mag = $_POST["mag"];
	$exe = $_SESSION['exe'];
	unset($_SESSION["data_stk"]);
	unset($_SESSION["magasin"]);
	unset($_SESSION["grp"]);
	//INITIALISATION DU TABLEAU DES STOCKS
	$nb_art = init_stk($dbsgs,&$data_stk,$exe,$mag);
	for($i=0;$i<$nb_art;$i++)
	{
	
	
		//Bon de retour
		Cal_BR($i,$dbsgs,&$data_stk,$exe,$mag);
		
		//ENTREES BE
		//BE (LOCAL)
		Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,"BE");
		//BEETR (ETRANGER)
		Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,"BEETR");
		//BEMARCHE (MARCHE)
		Cal_BE($i,$dbsgs,&$data_stk,$exe,$mag,"BEMARCHE");
		//BTI (ENTREES)
		Cal_BTI($i,$dbsgs,&$data_stk,$exe,$mag,"E");
		
		//SORTIES 
		//BCN FERREE :
		if (($mag == 1) || ($mag == 2))
			Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,"F");
		else
			//BCN BUS :
			Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,"B");
		//BCN HABILLEMENT :
		if (substr($data_stk[$i]["ARTCOD"],0,2) == "17")
			Cal_BCN($i,$dbsgs,&$data_stk,$exe,$mag,"H");
		//BTI (SORTIE) :
		Cal_BTI($i,$dbsgs,&$data_stk,$exe,$mag,"S");
		
		$qte_stk = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
		$ecart = $data_stk[$i]["QTEINV"] - $qte_stk;
		if($ecart != 0)
		{
			print_r($data_stk[$i]);
			echo "<br>";
		}
		//$_SESSION["data_stk"] = $data_stk;
		$_SESSION["magasin"] = $mag;
	    if (!empty($_POST["grp"]))
			$_SESSION["grp"] = $_POST["grp"];
			}
	
	
?>

<div id="container">
	<h1>Liste des diff&eacute;rences pour le magasin <?php echo $mag;
   if (!empty($_POST["grp"]))
		echo "et le groupe ".$_POST["grp"];?>
    </h1>
	<table cellpadding="0" cellspacing="0" border="1" width="100%">
		<thead bgcolor="#CCCCCC"><tr>
			<th>Article</th>
            <th>Date d'inventaire</th>
			<th>Quantit&eacute; comptable</th>
			<th>Quantit&eacute; physique</th>
            <th>Ecart Qte</th>
            <th>Ecart Valeur</th>
        </tr></thead>
		<tbody>
<?php
for($i=0,$j=0;$i<$nb_art;$i++)
{
	$dt = $data_stk[$i]["DATINV"];
	$qte_stk = $data_stk[$i]["STKINIT"] + $data_stk[$i]["QTEENT"] - $data_stk[$i]["QTESORT"];
	
	//if($data_stk[$i]["ARTCOD"]=="3140027") die($data_stk[$i]["STKINIT"] ." ".$data_stk[$i]["QTEENT"]." ".$data_stk[$i]["QTESORT"]);
	
	$ecart = $data_stk[$i]["QTEINV"] - $qte_stk;
	
	$val = $data_stk[$i]["PUMP"] * $ecart;
	if($ecart != 0)
	{
		if(fmod($j,2) == 0) 
			$class = "radeA";
		else
			$class = "gradeB";
		echo '<tr class="'.$class.'">
				  <td align = "right">'.$data_stk[$i]["ARTCOD"].'</td>
				  <td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
				  <td align = "right">'.number_format($qte_stk, 3, ",", " ").'</td>
				  <td align = "right">'.number_format($data_stk[$i]["QTEINV"], 3, ",", " ").'</td>
				  <td align = "right">'.number_format($ecart, 3, ",", " ").'</td>
				  <td align = "right">'.number_format($val, 5, ",", " ").'</td>
			  </tr>';	
		$j++;
	}
}	
?>
		</tbody>
		<tfoot><tr bgcolor="#CCCCCC">
          	<th>Article</th>
            <th>Date d'inventaire</th>
			<th>Quantit&eacute; comptable</th>
			<th>Quantit&eacute; physique</th>
            <th>Ecart</th>
            <th>Ecart Valeur</th>
        </tr></tfoot>
	</table>
</div>
<p align="center" class="Titre_bleu_imp"><a href="./print_diff_inv.php" target="_blank">imprimer</a></p>	
<?php }?>
</body>