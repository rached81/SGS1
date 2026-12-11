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
	
	$reqv1="select * from refart2";
	$cur=odbc_exec($cnx,$reqv1);
	while(odbc_fetch_row($cur)) 
	{
	$const=odbc_result($cur,1);
	$art=odbc_result($cur,2);
	$ref=odbc_result($cur,3);
	$dat=odbc_result($cur,4);
	$tcon=odbc_result($cur,5);
	$etat=odbc_result($cur,6);
	$reqref="INSERT INTO refart values(".$const." , ".$art.", '".$ref."' , '".$dat."', ".$tcon." , ".$etat.")";
	$curref= odbc_exec($cnx,$reqref );
	echo $reqref;
	}
	
?>
</body>
</html>
