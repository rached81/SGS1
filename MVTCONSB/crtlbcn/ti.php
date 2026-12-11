<?php if(isset($_GET['name'])) 
	{
	header('Content-Type: text/xml');     
	echo '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";     
	echo "<user>\n";
    echo "<name>".$_GET['name']."</name>\n<email>".$_GET['email']."</email>\n<random>120</random>\n</user>";
	die();
	}?>