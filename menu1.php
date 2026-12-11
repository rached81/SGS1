<?php
session_start();

require_once("../fct_menu.php");

require_once("../pdo_connect.php");

require_once("../verif1.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Menu</title>
	<!-- ----- les fonctions script du menu ------ -->
<script type="text/javascript" src="../JQuery/js/jquery.js"></script>
<script type="text/javascript" src="../JQuery/js/menu1.js"></script>
<script type="text/javascript">
	ddsmoothmenu.init({
		mainmenuid: "smoothmenu1", //menu DIV id
		orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
		classname: 'ddsmoothmenu', //class added to menu's outer DIV
		//customtheme: ["#1c5a80", "#18374a"],
		contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
	})
</script>
	<!-- -----  la feuille de style du menu ------ -->
<link rel="stylesheet" href="../css/menu.css" type="text/css" media="screen" />
</head>
<body>
<?php
menu($dbsgs,$path = "../",$_SESSION['login']);
?>
</html>