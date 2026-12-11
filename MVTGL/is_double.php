<?php
include("../connect.php");
header('Content-Type: text/xml');     
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>"."\n" ."<message>"."\n";
if (isset($_GET["bl"]))
{
	
	$reqbl="SELECT COUNT(*) FROM BEMARCHEE A LEFT JOIN BEMARCHED B ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE 
	        WHERE MAGCOD NOT IN (4625,4620) AND BENBL = '".$_GET["numbl"]."' AND B.ARTCOD IN (24820078, 24820094) AND BEEXE = ".$_SESSION['exe'];;
	$curbl= odbc_exec($cnx,$reqbl);
	$qte=odbc_result($curbl,1);
			//echo "<Msg>".$reqbl."</Msg>\n";
	if ($qte > 0)
		echo "<Msg>Numero de BL existe deja</Msg>\n";
	else
		echo "<Msg>0</Msg>\n";
}	

if (isset($_GET["fact"]))
{
	
	$reqbl="SELECT COUNT(*) FROM BEMARCHEE A LEFT JOIN BEMARCHED B ON A.BECOD = B.BECOD AND A.BEEXE = B.BEEXE 
	        WHERE MAGCOD NOT IN (4625,4620) AND BENFACT = '".$_GET["nfact"]."' AND B.ARTCOD IN (24820078, 24820094) AND BEEXE = ".$_SESSION['exe'];;
	$curbl= odbc_exec($cnx,$reqbl);
	$qte=odbc_result($curbl,1);
	if ($qte > 0)
			echo "<Msg>Numero de Facture existe deja</Msg>\n";
	else
		echo "<Msg>0</Msg>\n";
}	
echo "</message>";
die();
?>			