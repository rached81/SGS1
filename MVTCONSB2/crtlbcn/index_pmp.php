<?php
$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
$reqpompe="SELECT IDXPOMPE FROM POMPE WHERE MAGCOD = ".$_GET["magcod"]." AND NPOMPE = ".$_GET["npompe"];
$stmt = $dbsgs->prepare($reqpompe);
$stmt->execute();
if($row_pmp = $stmt->fetch()) echo $row_pmp[0];
else echo "0";
?>