<?php

ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../pdo_connect.php");

$data_stk = null;
$data_mvt = null;
function add_mvt(&$data_mvt,$mvts)
{
	$data = null;
	if ($data_mvt == null)
		$data = $mvts;
	else
		if($mvts == null)
			$data = $data_mvt;
		else
			$data = array_merge($data_mvt,$mvts);
	$data_mvt = $data;
}
//Récupération de l'environnement de l'utilisateur
function envusr($dbsgs, &$srv, &$prof, &$mag)
{
	$requtil="SELECT A.SUTICOD, A.PROFCOD, B.MAGCOD 
			  FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD 
			  WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
	$stmt = $dbsgs->prepare($requtil);
	$stmt->execute();
	if($row_util = $stmt->fetch()) 
	{
		$srv  = $row_util[0];
		$prof = $row_util[1];
		$mag  = $row_util[2];
	}
	else
	{
		$srv  = 0;
		$prof = 0;
		$mag  = 4610;
	}
	if(($prof >= 25) && ($prof <= 34))
	{
		switch($prof)
		{
			case 25 : 
				$mag = 4610;
				break;
			case 26 : 
				$mag = 1;
				break;
			case 27 : 
				$mag = 2;
				break;
			case 28: 
				$mag = 4620;
				break;
			case 29 : 
				$mag = 4630;
				break;
			case 30 : 
				$mag = 4640;
				break;
			case 31 : 
				$mag = 4650;
				break;
			case 32: 
				$mag = 4660;
				break;
			case 33 : 
				$mag = 4670;
				break;
			case 34 : 
				$mag = 4680;
		}
	}
}
//Etat Actuel du stock
function init_stk($dbsgs,$exe,$mag)
{

	$stkreq = "SELECT sum (stkact * ARTPUMP )
	           FROM STK t01, art t02 WHERE STKEXE = ".$exe." AND t01.ARTCOD = t02.ARTCOD AND MAGCOD = ".$mag;
			 
			//   ." AND substr(digits(t01.ARTCOD), 1, 2) not in ('17', '24')";
	   
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_stk["STKVAL"] = $row[0]; //stkval
		
	}
	return $data_stk;
	
}
envusr($dbsgs, $srv, $prof, $mag); 
$exe = $_SESSION['exe'];
$data_stk = init_stk($dbsgs,$exe,$mag);
//var_dump(init_stk($dbsgs,$exe,$mag));
?>
<head>
<title>Fiche Stock des articles globale / par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">

	<div id="container">
		<div class="full_width big" align="center">
		  <p><strong>Valeur Total Stock Comptable </strong>pour le magasin </p>
		  <?php echo $mag; ?></div>
		<table width="80%" align="center"><tr><td align="center">&nbsp;</td>
		</tr></table>
        
        <div id="container">
	<h1> <?php echo $titre; ?></h1>
    <table width="100%" align="center" border="1">
    	<tr bgcolor="#FBE88E"><strong>
            <td width="25%" >&nbsp;</td>
            </strong><td width="25%" ><div align="center"><span class="Libelle"><strong>Valeur Total Stock Comptable </strong></span></div></td>
            <strong><td width="25%" >&nbsp;</td>
    	</strong></tr>
        <tr>
            <td width="25%" >&nbsp;</td>
            <td width="25%" ><div align="right"><?php echo number_format($data_stk["STKVAL"], 3, ",", " ");?></div></td>
          	<td width="25%" >&nbsp;</td>
            <td width="25%" >&nbsp;</td>
        </tr>
    </table>
</div>	

<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>