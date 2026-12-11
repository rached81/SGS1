<?php
session_start();
require_once("fct_bcn_carb_imm.php");
require_once("../../pdo_connect.php");
//Insertion dans les tables BCNEB & BCNDB Consommation Essence
function insert_db_bcn_crab_imm(&$data_bcn, $dbsgs)
{
	try 
		{  
  			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$dbsgs->beginTransaction();
			if (verif_stk($data_bcn, $dbsgs) == 0)
			{
				$dbsgs->rollBack();	
				echo "STOCK INDISPONIBLE AU NIVEAU DE L'ARTICLE ";
			}
			new_bcn_carb_imm($data_bcn, $dbsgs);
			$dbsgs->commit();
			return 1;
		}
	catch (Exception $e) 
	{
           
  		$dbsgs->rollBack();
  		echo "Erreur d'insertion: " . $e->getMessage();
                 die("error");
		return 0;
	}
}

function new_bcn_carb_imm(&$data_bcn, $dbsgs)
{
	insert_operation($dbsgs, "a");
	$clemag = substr($data_bcn[0]["MAGCOD"],2,1);
	$max = build_bcncod($dbsgs, $clemag);
	for($i=0;$i<sizeof($data_bcn);$i++)
	{
		$data_bcn[$i]["BCNCOD"] = $max+$i;
		if ($data_bcn[$i]["BCNCOD"] > 0)
		{
			$new_bcn_req = "INSERT INTO BCNEB VALUES (".$data_bcn[$i]["BCNCOD"].", ". 
														$data_bcn[$i]["BCNEXE"].", ". 
														$data_bcn[$i]["MAGCOD"].", '".
														$data_bcn[$i]["BCNDATE"]."', 8, '".
														$data_bcn[$i]["JOUCOD"]."', ".
														$data_bcn[$i]["JOUEXE"].", ".
														$data_bcn[$i]["SUTICOD"].", '0', '". 
														$data_bcn[$i]["BCNDATE"]."' , 0)";
			echo $new_bcn_req."<br>";
			$dbsgs->exec($new_bcn_req);
			$new_nbm_req = "INSERT INTO NBM VALUES (".
													$data_bcn[$i]["BM"].
													", ". $data_bcn[$i]["MAGCOD"].
													", ". $data_bcn[$i]["BCNEXE"].
													", ".$data_bcn[$i]["BCNCOD"].
												   ")";
			echo $new_nbm_req."<br>";
			$dbsgs->exec($new_nbm_req);
			$data_bcn[$i]["AFF"] = substr($data_bcn[$i]["AFF"],0,3). substr($data_bcn[$i]["AFF"],4,7);
			$new_bcnd_req = "INSERT INTO BCNDB VALUES (".$data_bcn[$i]["BCNCOD"].", ". 
														 $data_bcn[$i]["BCNEXE"].", ".$data_bcn[0]["ARTCOD"].", 1, ". 
														 number_format($data_bcn[$i]["BCNQDEM"], 3, ".", "").", ". 
														 number_format($data_bcn[$i]["BCNQDEM"], 3, ".", "").", ".
														 $_REQUEST["ud"].", 'ESS', '".
														 $data_bcn[$i]["AFF"]."', 8, '".
											  $_REQUEST["ref"]."',0 ,'')";
			echo $new_bcnd_req."<br>";

			$dbsgs->exec($new_bcnd_req);
			$maj_stk_req = "UPDATE STK SET STKACT = STKACT - ". number_format($data_bcn[$i]["BCNQDEM"], 3, ".", "").", 
										   STKSORT  = STKSORT + ". number_format($data_bcn[$i]["BCNQDEM"], 3, ".", "").
							" WHERE ARTCOD = ".$data_bcn[0]["ARTCOD"]." AND MAGCOD = ".$data_bcn[$i]["MAGCOD"].
							" AND STKEXE = ".$data_bcn[$i]["BCNEXE"];
			echo $maj_stk_req."<br>";
			$dbsgs->exec($maj_stk_req);
		}
	}
}
function insert_operation($dbsgs, $opr)
{
	$opr_req = "INSERT INTO OPERAT 
				VALUES (
						(SELECT (MAX(OPECOD) + 1) FROM OPERAT WHERE OPEEXE = ".$_SESSION["exe"]."),
						"."'".date("Ymd")."',
						'BCNE', '".
						$_SESSION["login"]."',
						'".$opr."' ,
						".$_SESSION["exe"].
						")";
	$dbsgs->exec($opr_req);
}
function verif_stk($data_bcn, $dbsgs)
{
	$verif_stk_req = "SELECT STKACT FROM STK 
	                  WHERE ARTCOD = ".$data_bcn[0]["ARTCOD"]." AND MAGCOD = ".$data_bcn[0]["MAGCOD"]." AND STKEXE = ".$_SESSION["exe"]; 
	//echo $verif_stk_req ;
	$stmt = $dbsgs->prepare($verif_stk_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		if (total_qte($data_bcn) > $row[0])
			return 0;
		else
			return 1;
	return 0;
}
function build_bcncod($dbsgs, $clemag)
{
	$min = $clemag.'9000000';
	$max = $clemag.'9999999';
	$max_bcncod_req = "SELECT MAX(BCNCOD) FROM BCNEB 
					   WHERE BCNEXE = ".$_SESSION["exe"]." AND MAGCOD = 46".$clemag."0 AND BCNCOD BETWEEN ".$min." AND ".$max;
	//echo $max_bcncod_req."<br>";
	$stmt = $dbsgs->prepare($max_bcncod_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		if(($row[0] > 0) && ($row[0] < $max))
			return  ($row[0] + 1);
		if($row[0] == 0)
			return $min + 1;
	return 0;
}

$data_bcn = $_SESSION["data_bcn"];
//print_r($data_bcne);
insert_db_bcn_crab_imm($data_bcn, $dbsgs);
header("Location: ../valider_bcn_carb_imm.php");
exit();
?>