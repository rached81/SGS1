<?php
require_once("connection.php");
class SGRP
{
///////////////////////////////////////////////////////////////////////////////////////////////////////////
private $SGRCOD;
private $SGRLIB;
private $SGRDCR;
private $ETATCOD;
private $OPECOD;
private $OPEEXE;
private $GRPCOD;
///////////////////////////////////////////////////////////////////////////////////////////////////////////
function __construct(){
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
public function get($attribut)
{
	return $this->$attribut;
}
public function set($attribut,$valeur)
{
	$this->$attribut=$valeur;
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////
public function select($arg1,$arg2){
	$tab1 = array();
	$tab2 = array();
	$tab = array();
	$con=new connection();
	
	$sql = "SELECT * FROM SGRP where 1=1";	
	if($arg1!="")	$sql .= " AND SGRCOD like '%$arg1%'";
	if($arg2!="")	$sql .= " AND UPPER(SGRLIB) like '%". strtoupper($arg2) ."%'";
	
	$req=$con->executer_requete($sql);
	$i=0;
	while (odbc_fetch_row($req[1])){
		$tab1[$i] = odbc_result($req[1],"SGRCOD");	    
		$tab2[$i] = odbc_result($req[1],"SGRLIB");
	    $i++;		  
	}
	
	$tab[0]=$i;
	$tab[1]=$tab1;
	$tab[2]=$tab2;
	return $tab;
	}
}
?>    


