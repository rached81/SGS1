<?php
require_once("connection.php");
class ART
{
///////////////////////////////////////////////////////////////////////////////////////////////////////////
private $ARTCOD;
private $ETATCOD;
private $TARCOD;
private $ARTSA;
private $ARTSS;
private $UDCOD;
private $EXOCOD;
private $MGECOD;
private $SGRCOD;
private $GRPCOD;
private $ARTDL;
private $ARTDS;
private $ARTPU;
private $ARTDPU;
private $ARTDDM;
private $ARTPUMP;
private $ARTDPUMP;
private $ARTNUM;
private $ARTTDM;
private $TTVACOD;
private $ARTCLE;
private $OPECOD;
private $OPEEXE;
private $ARTLIB;
private $ARTDCR;
private $TYPKIT;
private $DIMEN;
private $ARTDOM;
private $ARTCMOY;
private $ARTNBV;
private $FODEC;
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
	
	$sql = "SELECT * FROM ART where 1=1";	
	if($arg1!="")	$sql .= " AND ARTCOD like '%$arg1%'";
	if($arg2!="")	$sql .= " AND UPPER(ARTLIB) like '%". strtoupper($arg2) ."%'";
	
	$req=$con->executer_requete($sql);
	$i=0;
	while (odbc_fetch_row($req[1])){
		$tab1[$i] = odbc_result($req[1],"ARTCOD");	    
		$tab2[$i] = odbc_result($req[1],"ARTLIB");
	    $i++;		  
	}
	
	$tab[0]=$i;
	$tab[1]=$tab1;
	$tab[2]=$tab2;
	return $tab;
	}

}
?>    


