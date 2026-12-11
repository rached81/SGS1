<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  >
<?php
$exe=date("Y");

$req="select *  from rlt  where RELNUM >= 811979 order by RELNUM";
echo $req;
$curfrs= odbc_exec($cnx,$req);
$cpt=2410;
while ( odbc_fetch_row($curfrs)) 
{
	$num= odbc_result($curfrs,1);
	echo $num;
	$nom1= odbc_result($curfrs,2);
	$nom=str_replace("'", " ",$nom1);
	$adr1= odbc_result($curfrs,4).substr(odbc_result($curfrs,5),0,40).odbc_result($curfrs,6);
	$adr=str_replace("'", " ",$adr1);
	$cpost1= odbc_result($curfrs,7);
	$mle=odbc_result($curfrs,8);
	$cle= odbc_result($curfrs,9);
	$codtva= odbc_result($curfrs,10);
	$categ= odbc_result($curfrs,11);
	$numetab1= odbc_result($curfrs,12);
	$tel= odbc_result($curfrs,14);
	$fax= odbc_result($curfrs,15);
	$dateacc1 =date("Ymd");
	if(($cpost1 < "0" )|| ($cpost1 > "9999" ))
	 $cpost=0;
	 else
	 $cpost=$cpost1;
	if(($numetab1 < "0" )|| ($numetab1 > "9999" ))
	$numetab=0;
	else
	$numetab=$numetab1;
	$req1="insert into frs values (".$cpt." , '".$nom."' , '".$adr."' , ".$cpost." ,'". $tel ."','".$fax."' , ' ' , ' ' , 1 , 05 , 2008 , 01 , ".$mle." , '".$cle."' , '".$codtva."' , '".$categ."' , ".$numetab." )";
	echo $req1;
	$curinsert= odbc_exec($cnx,$req1);
	$cpt=$cpt+1;
	
}
	
?><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
