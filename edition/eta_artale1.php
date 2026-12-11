<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$dateacc =date("dmY");
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
</head>
<body  bgcolor="#F4F7F7" >
<?php if(empty($grp)) 	
{
?>
		<script language="JavaScript">
		alert("Veuillez choisir le groupe des artciles à consulter ");
		window.close();
		</script>
<?php }
else
{	
	echo 'test';
	$model='model/detail_art.rtf';
	$file='model/detail_art_'.$dateacc.'.rtf';
	if (!copy($model, $file)) 
	{    
	print("La copie du fichier $model n'a pas r&eacute;ussi...<BR>\n");  
	}
	$const=array();
	$listart=array();
	if(empty($sgrp)) 	
	$choix1="";
	else $choix1=" and sgrcod =".$sgrp;
	$reqart="select * from art  where etatcod <> 3 and grpcod =".$grp.$choix1." order by artcod";
	//echo $reqart;
	$curart= odbc_exec($cnx,$reqart);
	$i=1;
	while (odbc_fetch_row($curart))     
	{
		$codar =odbc_result($curart,1);
		$etatcod =odbc_result($curart,2);
		$artlib =odbc_result($curart,24);
		$artdcr =odbc_result($curart,25);
		$typart =odbc_result($curart,26);
		$reqetat="select etatlib from etat where etatcod=".$etatcod;
		$curetat= odbc_exec($cnx,$reqetat);
		$etatlib =odbc_result($curetat,1);
		switch ($typart)
		{
			case 1: $typelib="Organe";
			case 2: $typelib="Kit";
			case 3: $typelib="Pièce";
		}
		$ct=1;
		$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codar." and refart.etatcod=1";
		//echo $reqconst;
		$curconst= odbc_exec($cnx,$reqconst );
		$row_Recordsetconst = odbc_fetch_row($curconst);
		if ( $row_Recordsetconst != null ) 
		{
			$const[$ct][1] = odbc_result($curconst,2);
			$const[$ct][2] = odbc_result($curconst,3);
			$ct=$ct+1;
			//$tail = odbc_result($curud,4);
		}
		//echo $const[1][1];
		//Fabriquant
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codar." and refart.etatcod=1";
		//
		$curconst1= odbc_exec($cnx,$reqconst1);
		
		while(odbc_fetch_row($curconst1))     
		{
			$const[$ct][1] =odbc_result($curconst1,2);
			$const[$ct][2] =odbc_result($curconst1,3);
			$ct++;
			//echo $const[$ct][1];
		}
		$nbct=$ct-1;
	}
	
}
?>
</html>