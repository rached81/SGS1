<?php
session_start();
require_once("../pdo_connect.php");
//Suppression BCN
function insert_operation($dbsgs, $opr)
{
	$opr_req="INSERT INTO OPERAT VALUES ((SELECT (MAX(OPECOD) + 1) FROM OPERAT WHERE OPEEXE = ".$_SESSION['exe']."), "."'".date("Ymd")."', 'BCNE', '".
										 $_SESSION["login"]."', '".$opr."' , ".
										 $_SESSION['exe'].")";
	
	$dbsgs->exec($opr_req);
}
function del_bcn($dbsgs, $bcncod, $mag)
{
	
	try 
		{  
  			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$dbsgs->beginTransaction();
			insert_operation($dbsgs, "s");
			$del_bcn_req = "DELETE  FROM BCNEB WHERE BCNCOD = $bcncod AND BCNEXE = ".$_SESSION['exe'];
			$dbsgs->exec($del_bcn_req);
			$del_bm_req = "DELETE FROM NBM WHERE BCNCOD = $bcncod AND MAGCOD = $mag AND BMEXE = ".$_SESSION['exe'];
			$dbsgs->exec($del_bm_req);
			$del_bcnd_req = "DELETE FROM BCNDB WHERE BCNCOD = $bcncod AND BCNEXE = ".$_SESSION['exe'];
			$dbsgs->exec($del_bcnd_req);
			$dbsgs->commit();
		}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur de suppression: " . $e->getMessage();
	}
}
del_bcn($dbsgs,$_GET["bcncod"],$_GET["mag"]);
header('Location: ./dem_bcn_bus.php');
?>