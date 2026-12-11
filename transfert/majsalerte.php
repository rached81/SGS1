<?php include("../connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>

<body  bgcolor="#F4F7F7"  bgcolor="#ffffff">
<form name="frm" action="" method="post">
<table align="center" border="1">
<tr>
<td>Code article </td>
<td> <input type="text" name="art" maxlength="8" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
</tr>
<tr>
<td>Stock Alert </td>
<td> <input type="text" name="sa" maxlength="6" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
</tr>
<tr>
<td>Type </td>
<td> <select name="typ">
<option value="01">Locale</option>
<option value="02">Etranger</option>
</select>
</td>
</tr>
<tr><td><input type="submit" name="valider" value="Valider"/></td>
<td><input type="button" name="annuler" value="Annuler"/></td>
</tr>
</table>
</form>
<?php
if(isset($_POST['valider']))
{
	$artcod=$_POST['art'];
	$stkal=$_POST['sa'];
	$type=$_POST['typ'];
	
	//echo '<br>type'.$type;
	$exe=date("Y");
	$reqv1="select count(*) from art where artcod=".$artcod;
	$curv1= odbc_exec($cnx,$reqv1);
	$nb=odbc_result($curv1,1);
	$ss=0;
	$comy=0;
	if($nb>0)
	{
		if ($type==01)
		{
		$dl=4;
		$ds=1;
		}
		else if($type==02)
		{
		$dl=9;
		$ds=3;
		}
		$comy=(int) ($stkal/($dl+$ds));
		$ss= $comy*$ds;
		$dl1=$dl*30;
		$ds1=$ds*30;
		//echo '<br>dl'.$dl;
		$reqmaj="update art set ARTSA=".$stkal." , ARTSS=".$ss." , ARTDL=".$dl1." , ARTDS=".$ds1." , ARTCMOY=".$comy." where artcod=".$artcod;
		//echo $reqmaj;
		$curmaj= odbc_exec($cnx,$reqmaj);
		
				
		/*//$req2="insert into artmag values (".$codart." , 4620 , 02)";
		//echo $req2;
		//$curinsert2= odbc_exec($cnx,$req2);
		$req3="insert into artmag values (".$codart." , 4630 , 03)";
		echo $req3;
		//$curinsert3= odbc_exec($cnx,$req3);
		$req4="insert into artmag values (".$codart." , 4640 , 04)";
		//echo $req4;
		//$curinsert4= odbc_exec($cnx,$req4);
		$req5="insert into artmag values (".$codart." , 4650 , 05)";
		echo $req5;
		$curinsert5= odbc_exec($cnx,$req5);
		$req6="insert into artmag values (".$codart." , 4660 , 06)";
		echo $req6;
		$curinsert6= odbc_exec($cnx,$req6);
		$req7="insert into artmag values (".$codart." , 4670 , 07)";
		//echo $req7;
		//$curinsert7= odbc_exec($cnx,$req7);
		$req8="insert into artmag values (".$codart." , 4680 , 08)";
		echo $req8;
		$curinsert8= odbc_exec($cnx,$req8);*/
		
	}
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
