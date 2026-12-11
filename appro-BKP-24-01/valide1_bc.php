<?php
require("../verif1.php");
include("../connect.php");

	$login=$_SESSION['login'];
	$cod1=$_POST['codedp'];
	$exe1=$_POST['exedp'];
	$recupbc="update bce set etatcod=1 where dpcod=".$cod1." and dpexe=".$exe1." and etatcod =2";
	$curupbc= odbc_exec($cnx,$recupbc);
	// mise à jour DP => tableau comparatif validé
	$reqdpvalide="Update dpe set tcvalide=1 where dpcod =".$cod1." and dpexe=".$exe1;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
	<script language="javascript">
	window.location ='valide_tc.php';
	</script>

