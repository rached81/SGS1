<?php
die();
session_start();
require_once("../classes/bre.php");
require_once("../classes/brd.php");
require_once("../classes/stk.php");
$data_bcnd = $_SESSION['data_bcnd'];
$data_bcne = $_SESSION['data_bcne'];
try {  
		$stkdao = new StkDao();
		$bredao = new BreDao();
		$brddao = new BrdDao();
		$brddao->dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$brddao->dbsgs->beginTransaction();
		$bre = new Bre($_POST["brcod"], $_SESSION["exe"], date("Ymd"));
		$bredao->insert($bre);
		for($i=0; $i <sizeof($data_bcnd); $i++){
			 if (!empty($_POST["qteret_".$i])){
				 $brddao->insert(new Brd($_POST["brcod"], $_SESSION["exe"],($i+1), $data_bcnd[$i]["ARTCOD"], $_POST["qteret_".$i]));
				 $stk = $stkdao->findById( $data_bcnd[$i]["ARTCOD"],$data_bcne["MAGCOD"],$_SESSION["exe"]);
				 $stk->stkact += $_POST["qteret_".$i];
				 $stk->stksort -= $_POST["qteret_".$i];
				 $stkdao->update($stk);										  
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