<?php 
include("fct_bcn_bus.php");
require_once("../../pdo_connect.php");
session_start();
$data_bcnd = $_SESSION['data_bcnd'];
if ($_GET['add']== 1)
	recuper_data_bcnd($data_bcnd, $_GET['bcnseq'], $dbsgs);
if ($_GET['add']== 0)
{
	if (isset($_GET['seq']))  
		$data_bcnd[$_GET['seq'] ]= null;
	$data_bcnd = del_null($data_bcnd);
}
$_SESSION['data_bcnd'] = $data_bcnd;
if ($_GET['type'] != 'ess')
	echo aff_tbl_bcnd($data_bcnd,$_GET['type']);
?>