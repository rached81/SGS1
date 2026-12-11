<?php
header('Content-Type: text/xml');     
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>"."\n" ."<message>"."\n";
if (empty($_GET["aff"]))
	echo "<err>2</err>\n";	
else
{
	$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
	$req_aff = "SELECT COUNT(*) FROM AFFIND WHERE AFF = '".strtoupper($_GET["aff"])."'";
	$stmt = $dbsgs->prepare($req_aff);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	echo "<err>$row[0]</err>\n";
}
echo "</message>";	
die();
?>