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
<td>S Securité</td>
<td> DL </td>
<td> DS </td>

</tr>
<?php
$exe=date("Y");
$cle=array();
$req="select * from dape order by dapcod";
echo $req;
$i=1;
$curart= odbc_exec($cnx,$req);
while ( odbc_fetch_row($curart)) 
{
	$coddap= odbc_result($curart,1);
	$exedap=odbc_result($curart,2);

	$req1="select count(*)  from dapd where  dapexe = ".$exedap." and dapcod=".$coddap;
	//echo $req1;
	$cur1= odbc_exec($cnx,$req1);
	$nbbc=odbc_result($cur1,1);
	///////////////
	$reqverif24="select count(*) from dapd where dapcod=".$coddap." and dapexe=".$exedap." and  ETBONCOD=4";
	////echo $reqverif24;
	$cur4= odbc_exec($cnx,$reqverif24);
	$nbbc4=odbc_result($cur4,1);
	//////////////
	$reqverif23="select count(*) from dapd where dapcod=".$coddap." and dapexe=".$exedap." and  ETBONCOD=3";
	//echo $reqverif23;
	$cur3= odbc_exec($cnx,$reqverif23);
	$nbbc3=odbc_result($cur3,1);
	$reqmodif12="update dape  set ETBONCOD=1 where dapexe = ".$exedap." and dapcod=".$coddap;
	echo '<br> etat 1 :'.$nbbc.'etat 4 : '.$nbbc4.'etat 3 : '.$nbbc3;
	if (($nbbc4==$nbbc)&&($nbbc4>0))
	$reqmodif12="update dape  set ETBONCOD=4 where dapexe = ".$exedap." and dapcod=".$coddap;
	else if (($nbbc4<$nbbc)&&($nbbc4>0))
	$reqmodif12="update dape  set ETBONCOD=3 where dapexe = ".$exedap." and dapcod=".$coddap;
	else if(($nbbc3>0))
	$reqmodif12="update dape  set ETBONCOD=3 where dapexe = ".$exedap." and dapcod=".$coddap;
	echo  $reqmodif12;
	$cur4= odbc_exec($cnx,$reqmodif12);
	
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
