<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
</head>
<?php $reqsup="delete from damd where damexe = ".$_GET["exe"]." and damcod=".$_GET["code"];
	//echo $reqsup;
	$curdetail= odbc_exec($cnx,$reqsup );

//echo $codart;
	$req="select * from dame where damexe = ".$_GET["exe"]." and damcod=".$_GET["code"];
	$curdam= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curdam);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$codope =odbc_result($curdam,10);
	}
?>
	<script language="javascript">
	window.location = 'ges_dam.php?code='+<?php echo $code;?>+'&exe='+<?php echo $exe;?>;
	</script>
	
	<script language="javascript">
	window.location = 'nouv_damd.php?code='+<?php echo $code;?>+'&exe='+<?php echo $exe;?>;
	</script>
</html>