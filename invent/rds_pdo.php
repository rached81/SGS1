<?php
session_start();
require_once("../classes/dao/rdsstk.php");
$data_rds = $_SESSION['data_rds'];

try {  
		$rdsstkdao = new RdsstkDao();
		
		$rdsstkdao->dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$rdsstkdao->dbsgs->beginTransaction();
		
		for($i=0; $i <sizeof($data_rds); $i++){
			 if (!empty($_POST["qte_".$i])){
				 $rdsstkDao->insert(new Rdsstk($_POST[$i]["rdscod"], $_SESSION["exe"], $data_rds[$i]["ARTCOD"],
								$_POST["qte".$i]));
				 
				 $rdsstkdao->update($rdsstk);										  
			}
		}
		header("Location: ../consult_br.php?bcncod=".$bre->brcod);
}catch (Exception $e) 
	{
  		$brddao->dbsgs->rollBack();
  		echo "Erreur d'insertion: " . $e->getMessage();
		return 0;
	}
exit();
?>