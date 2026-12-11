<?php include("../connect.php");
$mois=date("m");
$jours=date("d");
$annee=date("Y");
$annee1=date("y");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >
<table><tr>
<td>Code</td>
<td>Type</td>
<td>Designation</td>
<td>Date cr</td>
</tr>
<?php
$exe=date("Y");

$req="select * from art where  ETATCOD=1 and grpcod =96 order by artcod ";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	
	$artud= odbc_result($curart,6);
	
	$requd="select * from UDIST where udcod=".$artud;
	$curud= odbc_exec($cnx,$requd);
	$nud=substr(odbc_result($curud,2),0,1);
				//echo 'ud'.odbc_result($curud,2);
	$reqp2inic="update p2indc10 set UDIST='".$nud."'  where CODART=".$codart;
				echo '<br>'.$reqp2inic;
				$curp2inic= odbc_exec($cnx1,$reqp2inic); 
				
				$reqp2inip="update p2indp10 set UDIST='".$nud."'  where CODART=".$codart;
				echo '<br>'.$reqp2inip;
				$curp2inip= odbc_exec($cnx1,$reqp2inip);
				  
				$reqp2ini10="update p2ini10 set UDIST='".$nud."'  where CODART=".$codart;
				echo '<br>'.$reqp2ini10;
				$curp2ini10= odbc_exec($cnx1,$reqp2ini10);
				
				
			
			$reqp2inic4="update stkart set UDIST='".$nud."'  where CODART=".$codart;
			
				echo '<br>'.$reqp2inic4;
			$curp2inic4= odbc_exec($cnx4,$reqp2inic4);
			
			$reqp2ini4="update STKINI".$annee." set UDIST='".$nud."'  where CODART=".$codart;
			
				echo '<br>'.$reqp2ini4;
			$curp2ini4= odbc_exec($cnx4,$reqp2ini4);
			
				
			//}
			
			
}
	
?>
</table><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
