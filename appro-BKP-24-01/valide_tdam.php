<?php
require("../verif1.php");
include("../connect.php");

//identification du profil Local / Etranger / autre
	$req_prof="select * from util where utilog='".$_SESSION['login']."'";
	$res_prof= odbc_exec($cnx,$req_prof);
	$prof=odbc_result($res_prof,9);
		$type_r='Loc';
//	echo $prof;
	if ($prof==7) $type_r='etr';
	else
		if ($prof==21)$type_r='etr';
		else
			if ($prof==43) $type_r='etr';
			else
				if ($prof==14) $type_r='etr';
				else
	$type_r='loc';
		
	if ($type_r=="loc") {
?>
		<script language="JavaScript">
		window.location='valide_tcdam.php';
		</script>
<?php
	} else {
?>
		<script language="JavaScript">
		window.location='ges_d_dam.php';
//		window.location='ges_devise_dam.php';
//		window.location='valide_tcdam_etr.php';
		</script>
<?php } ?>