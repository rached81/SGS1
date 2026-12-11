<?php
	session_start();
	require_once("../../pdo_connect.php");
	$srv = $_SESSION['srv']; 
	echo '<select name="suticod"><option value="0" selected="selected"> **** Choisir votre section ou service demandeur ****</option>';
	if ($_GET["aff"] == 1)
		$reqsrv = "SELECT SUTICOD, SUTILIB FROM SUTIL WHERE SUTILIB LIKE '%Station de service%' OR SUTICOD = 2222120";
	else
		$reqsrv = "SELECT SUTICOD, SUTILIB FROM SUTIL WHERE SUTICOD BETWEEN ".$srv." and ".($srv + 9);
	$stmt = $dbsgs->prepare($reqsrv);
	$stmt->execute();
	while($row_srv = $stmt->fetch())
		echo'<option value="'.$row_srv[0].'">'.$row_srv[0].' - '.$row_srv[1].'</option>';
	echo '</select>';
?>