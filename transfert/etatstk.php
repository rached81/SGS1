	<?php include("../connect.php");
	//$annee1=date("y");
	//$annee1=17;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >
<table width="90%" border="1" cellpadding="1" cellspacing="1"><tr>
<td  rowspan="2" align="center">Code</td>
<td rowspan="2" align="center">R&eacute;ference</td>
<td  rowspan="2" align="center">Designation</td>
<td  rowspan="2" align="center">S Alert</td>
<td colspan="8" align="center">Stock</td>
</tr>
  <tr>
    <td align="center">4610</td>
    <td align="center">4620</td>
    <td  align="center">4630</td>
    <td  align="center">4640</td>
    <td align="center">4650</td>
    <td align="center">4660</td>
    <td  align="center">4670</td>
    <td align="center">4680</td>
  </tr>
<?php
$exe=date("Y");

//la dernière fois du transfert est 231 !!!!


$req="select * from art  where grpcod in(1, 2, 3, 4, 5, 6, 7 ,8) and etatcod = 1 order by artcod";
echo $req;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$artcod=odbc_result($curart,1);
	$artlib=substr(odbc_result($curart,24),0,30);
	$artsa=odbc_result($curart,4);
	
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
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
	?>
	<tr><td><?php echo $artcod;?></td>
	<td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $artsa;?></td>
	<td colspan="8"><table><tr>
	<?php 
	$stk=0;
	$reeqstk="select * from stk where artcod=".$artcod." and stkexe=2010 order by magcod";
	$curstk= odbc_exec($cnx,$reeqstk);
	while(odbc_fetch_row($curstk))     
	{
		$magcod =odbc_result($curstk,2);
		$stkact =odbc_result($curstk,8);
		$stk=$stk+$stkact;
		echo "<td>".$stkact."</td>";
		
	}
	echo "</tr></table></td></tr>";
	//////////////////////////////////////////////
	
	
}
	
?>
</table>
<table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
