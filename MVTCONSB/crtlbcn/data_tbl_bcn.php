<?php 
require_once("./fct_bcn_carb_imm.php");
require_once("../../pdo_connect.php");
session_start();
$data_bcn = $_SESSION["data_bcn"];
if ($_GET['add']== 1)
	recuper_data_bcn($data_bcn,($_GET['bcnseq'] - 1),$_GET["art"],$dbqry,$dbsgs);
if ($_GET['add']== 0)
{
	if (isset($_GET['seq']))  
		$data_bcn[$_GET['seq'] ]= null;
	$data_bcn = del_null($data_bcn);
}
$_SESSION['data_bcn'] = $data_bcn;
echo aff_tbl_bcn($data_bcn);
?>