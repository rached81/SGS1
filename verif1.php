<?php @session_start();
 if($_SESSION['login'] == null)
 {
 	?>
		<script language="JavaScript">
		alert("Veuillez connecter à la page d'acceuil");
		</script>
		<script language="Javascript">
		window.location='../index.php';
		</script>
	<?php }
 ?>