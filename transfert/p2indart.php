<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7">
<table><tr>
<td>Code</td>
<td>Etat</td>
<td>Type</td>
<td>Groupe</td>
<td>Sous groupe</td>
<td>Num</td>
<td>Designation</td>
<td>Date cr</td>
<td>Date mvt</td>
<td>Ud</td>
<td>S Alert</td>
<td>S Securit&eacute;</td>
<td> DL </td>
<td> DS </td>

</tr>
<?php
$exe=date("Y");
$cle=array();
//$req="select * from P1IN2010  where P1CODART > 50000000 and P1CODART < 99000000";
$req="select * from art  where artcod   > 24000000 and artcod  < 25000000 ";
echo $req;
$i=1;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$codart= odbc_result($curart,1);
	//$libart= odbc_result($curart,3);
	
	//$cle[$i][1]=$codart;
	//$cle[$i][2]=$artcle;
	if($codart<10000000)
	$codart1='0'.$codart;
	else
	$codart1=$codart;
	$req1="select  count(*) from art  where P1CODART ='".$codart1."'";
	//echo $req1;
	$curinsert= odbc_exec($cnx4,$req1);
	$nbart=odbc_result($curinsert,1);
	if($nbart==0)
	echo '<br>article inexistant!'.$codart;
	
}
//for ($comp=1; $comp<=$i; $comp++)
//{
	
	//
//}
	//$req1="insert into art values (".$codart." , 1 , 1 , ".$artsa." , ".$artss." , ".$artud." , 01 , 01 , ".$codsgr." , ".$codgr." , 60 , 30 , ".$artpu." , '".$artdatpu."' , '".$artddm."' , ".$artpump." , '".$artdatpu."' , ".$artnum." , 'c' , 01 , ".$artcle." , 5 , 2008 , '".$artlib."' , '".$artdcr."' , 03 , ' ' , ".$artdom.", ".$artcmoy.", 1)";
	
	
	//echo '<tr><td>'.$codart.'</td><td>'.$artetat.'</td><td>'.$arttyp.'</td><td>'.$codgr.'</td><td>'.$codsgr.'</td><td>'.$artnum.'</td><td>'.$artlib.'</td><td>'.$artdcr.'</td><td>'.$artddm.'</td><td>'.$artud.'</td><td>'.$artsa.'</td><td>'.$artss.'</td><td>'.$artdl.'jours</td><td>'.$artds.'jours</td></tr>';
	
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
