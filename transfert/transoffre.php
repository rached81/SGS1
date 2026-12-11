<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php $cnx = odbc_connect('ODBCSGS','ABO17278','ABO17278');
	//$cnx = odbc_connect('sgsfic',"ASA17281","safnouni");

	$cnx1 = odbc_connect('ODBCqs36f','ABO17278','ABO17278');	
	//$cnx1 = odbc_connect('qs36f',"ASA17281","safnouni");
	
	
	$cnx2 = odbc_connect('ODBCSTKSS','ABO17278','ABO17278');
	
	$reqv1="select * from offe1 order by offcod";
	$curof=odbc_exec($cnx,$reqv1);
	while(odbc_fetch_row($curof)) 
	{
	$offcod= odbc_result($curof,1);
	$offexe= odbc_result($curof,2);
	$dpcod= odbc_result($curof,3);
	$dpexe= odbc_result($curof,4);
	$frscod= odbc_result($curof,5);
	$datoff= odbc_result($curof,6);
	$datrecoff= odbc_result($curof,19);
	$numoff= odbc_result($curof,9);
	$offnote= odbc_result($curof,10);
	$dvalidoff= odbc_result($curof,11);
	$mpaioff= odbc_result($curof,12);
	$mlivoff= odbc_result($curof,13);
	$codoper =odbc_result($curof,7);
	$exeoper =odbc_result($curof,8);
	$reffrs =odbc_result($curof,14);
	$totremise =odbc_result($curof,15);
	$dliv =odbc_result($curof,17);
	$aaoff=substr($datrecoff,0,4);
	$mmoff=substr($datrecoff,4,2);
	$jjoff=substr($datrecoff,6,2);
	$aaoffval=substr($dvalidoff,0,4);
	$mmoffval=substr($dvalidoff,4,2);
	$jjoffval=substr($dvalidoff,6,2);
	
	$req="insert into offe values (".$offcod." , ".$offexe." , ".$dpcod." , ".$dpexe." , ".$frscod.",'".$datoff."',".$codoper." , ".$exeoper." , ".$numoff.",'".$offnote."' , '".$dvalidoff."',".$mpaioff." , ".$mlivoff." , '".$reffrs."' , ".$totremise.", ".$dliv." , '".$datoff."')";
	$curref= odbc_exec($cnx,$req );
	echo $req;
}
	
?>
</body>
</html>
