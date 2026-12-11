<?php
require_once("connection.php");
class STK
{
///////////////////////////////////////////////////////////////////////////////////////////////////////////
private $ARTCOD;
private $MAGCOD;
private $STKEXE;
private $STKINIT;
private $STKDINIT;
private $STKENT;
private $STKSORT;
private $STKACT;
private $ARTUD;
///////////////////////////////////////////////////////////////////////////////////////////////////////////
function __construct(){
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
public function get($var)
{
	return $this->$var;
}
public function set($var,$val)
{
	$this->$var=$val;
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
public function select_multi_critere($arg){
	$tab1 = array();
	$tab2 = array();
	
	$jonction = array();
	$table = array();
	$operande = array();
	$operateur1 = array();
	$operateur2 = array();
	
	$tab = array();
	$con=new connection();
	
	$sql = "SELECT * FROM STK";	
		
	for($i=1;$i<=count($arg);$i++){
		$jonction[$i] = $arg[$i][0];
		$table[$i] = $arg[$i][1];
		$operande[$i] = $arg[$i][2];
		$operateur1[$i] = $arg[$i][3];
		$operateur2[$i] = $arg[$i][4];
		//echo $jonction."-".$table."-".$operande."-".$operateur1."-".$operateur2."<br>";		
	}
	$tbl_exist = in_array("12",$table);
	echo $tbl_exist;
	/*$req=$con->executer_requete($sql);
	$i=0;
	while (odbc_fetch_row($req[1])){
		$tab1[$i] = odbc_result($req[1],"ARTCOD");	    
		$tab2[$i] = odbc_result($req[1],"ARTLIB");
	    $i++;		  
	}
	
	$tab[0]=$i;
	$tab[1]=$tab1;
	$tab[2]=$tab2;
	return $tab;*/
	}
/////////////////////////////////////////////////////////////////////////////////////////////////////////
public function select_distinct_exercices(){
	$tab1 = array();
	$tab = array();
	$con=new connection();
	
	$sql = "SELECT distinct(stkexe) as exe FROM STK order by stkexe desc";
	
	$req=$con->executer_requete($sql);
	$i=0;
	while (odbc_fetch_row($req[1])){
		$tab1[$i] = odbc_result($req[1],"exe");	 
	    $i++;		  
	}
	
	$tab[0]=$i;
	$tab[1]=$tab1;
	return $tab;
	}	
	
}
?>    


