<?php
include("../connect.php");
header('Content-Type: text/xml');     
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>"."\n" ."<message>"."\n";
if ($_GET["qtrec"] <= 0)
	echo "<Msg>SOMME QUANTITE RECUE DOIT ETRE > 0</Msg>\n";
else
{		
	$codart= $_GET["codart"];
	$codmag= $_GET["nummag"];
	$reqmax="SELECT QTEMAXE FROM ARTQTEENT WHERE artcod=".$codart." AND magcod=".$codmag;
	$curmax= odbc_exec($cnx,$reqmax);
	$qtemax=odbc_result($curmax,1);
	if ($qtemax < $_GET["qtrec"])
			echo "<Msg>VERIFIER QUANTITE RECUE SVP</Msg>\n";
	else
	{
		$somqterecu =  $_GET["qteartrec"] + $_GET["qtrec"] + $_GET["qtanom"];	
		if ($somqterecu > $_GET["qtecom"])
			echo "<Msg>SOMME QUANTITE RECUE > QUANTITE COMMANDEE</Msg>\n";
		else
			echo "<Msg>0</Msg>\n";
	} 
}		
echo "</message>";
die();
?>			