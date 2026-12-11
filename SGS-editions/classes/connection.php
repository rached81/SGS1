<?php
class connection 
{

function connection(){

}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
function executer_requete($sql){
	$resultat = array();
	$erreur = "ko";
		
	$cnx1 = odbc_connect('ODBCSGS','ABO17278','ABO');
	$res = odbc_exec($cnx1,$sql);
	
	$erreur = odbc_error();
	if(strlen($erreur)==0) $erreur = "ok";
	$resultat[0]=$erreur;
	$resultat[1]=$res;
	return $resultat;
	}
}
?>
