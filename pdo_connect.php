<?php
$dbsgs = new PDO("odbc:ODBCSGS", "ABO17278", "ABO");
$dbqry = new PDO('odbc:ODBCQRY', 'ABO17278', 'ABO');
//$dbprc = new PDO('odbc:ODBCPRCFIC', 'ABO17278', 'ABO');

ini_set('session.gc_maxlifetime', 3600);
session_set_cookie_params(3600);

 ?>