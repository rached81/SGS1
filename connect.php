<?php
////////////$cnx = odbc_connect('dbsgs','AOUATEF','AOUATEF');
	$cnx = odbc_connect('ODBCSGS','ABO17278','ABO');
	//$cnx = odbc_connect('sgsfic',"ASA17281","safnouni");

	$cnx1 = odbc_connect('ODBCqs36f','ABO17278','ABO');	
	//$cnx1 = odbc_connect('qs36f',"ASA17281","safnouni");
	
	
	$cnx2 = odbc_connect('ODBCSTKSS','ABO17278','ABO');
	//$cnx2 = odbc_connect('stkfic20',"ASA17281","safnouni");
	//$cnx3 = odbc_connect('habfic20','benkater','zahra');
	//$cnx2 = odbc_connect('stkfic20',"ASA17281","safnouni");
	
	$cnx4 = odbc_connect('ODBCGSK','ABO17278','ABO');
	//$cnx2 = odbc_connect('stkfic20',"ASA17281","safnouni");
        
        if( $_SESSION["login"] == "mimsou"){
            define("ADM", true);
        }else{
              define("ADM", false);
        }
 ?>