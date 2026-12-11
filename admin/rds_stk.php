<?php
 die();
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../pdo_connect.php");
$data_stk = null;
//CALCUL DU NOUVEAU STOCK INITIAL (STK JOINTUTRE AVEC RDSSTK)										
function new_stk_init($dbsgs,&$data_stk,$exe,$mag)
{
	$stkreq = "SELECT A.ARTCOD, A.STKINIT, B.QTERDS  
	           FROM STK A JOIN RDSSTK B 
			        ON A.MAGCOD = B.MAGCOD AND A.STKEXE = B.RDSEXE AND  A.ARTCOD = B.ARTCOD
			   WHERE STKEXE = $exe AND A.MAGCOD = $mag AND RDSETAT = 1";
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	$i=0;
	while($row = $stmt->fetch()) 
	{
		$qte = $row[2];
		//if ($qte < 0) $qte = 0;
		$data_stk[$i]["ARTCOD"] = $row[0]; //ARTCOD
		$data_stk[$i]["QTE"] = $qte ; //nouveau STKINIT
		$i++;
	}
	print_r($data_stk);
	echo "<br>";
	return $i - 1;
}
?>
<head>
<title>Redressement du stock par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
		</style>
</head>
<body>
<p>
<div align="center" class="Titre_bleu">Redressement du stock par magsin</div></p>
<form name="frm" id="frm" action="" method="GET">
<table width="80%" align="center">
	<tr>
		<td width="30%"><div align="right"><span class="Libelle">Magasin</span></div></td>
        <td width="30%"><input type="text" name="mag" size="4" value=""/></td>
        <td width="40%"><input type="submit" value="Lancer le redressement" /></td>
     </tr>
</table>
</form>
<?php
//Access � la page pour la 1ere fois
if(isset($_GET["mag"]))
{
	$mag = $_GET["mag"];
	$exe = $_SESSION['exe'];

	//CALCUL DU NOUVEAU STOCK INITIAL (STK JOINTUTRE AVEC RDSSTK)										
	new_stk_init($dbsgs,$data_stk,$exe,$mag);
	//MISE A JOUR DU STOCK INITIAL 
	try  
		{  
			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$dbsgs->beginTransaction();
			for($i=0; $i<sizeof($data_stk);$i++)
			{
				$stkreq = "UPDATE STK SET STKINIT = STKINIT + ".$data_stk[$i]["QTE"]." 
				           WHERE STKEXE = $exe AND MAGCOD = $mag AND ARTCOD = ".$data_stk[$i]["ARTCOD"];
				$dbsgs->exec($stkreq);
				$rdsreq = "UPDATE RDSSTK SET RDSETAT = 8 
				           WHERE RDSEXE = $exe AND MAGCOD = $mag AND ARTCOD = ".$data_stk[$i]["ARTCOD"];
	            $dbsgs->exec($rdsreq);
				echo ($i+1)."- ";
				print_r($data_stk[$i]);
				echo "<br>";
			}
			$dbsgs->commit();
			echo sizeof($data_stk)." Article sont Redressees avec succ&egrave;s";
		}
	catch (Exception $e) 
		{
			$dbsgs->rollBack();
			echo($i.":".$correq);
			print_r($data_stk[$i]);
			echo "Erreur de Correction : " . $e->getMessage();
		}
}
?>
</body>