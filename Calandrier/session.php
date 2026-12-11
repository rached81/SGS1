<?php @session_start(); ?>
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body  bgcolor="#EBF0EA">
<p>&nbsp;</p>
<form name="form1" method="post" action="">
  <p align="center"> Login : 
    <input type="text" name="pseudo">
  </p>
  <p align=center> 
    <input type="submit" name="Submit" value="Valider">
  </p>
</form>
<?php $pseudo=$_POST["pseudo"];
$_SESSION['pseudo'] = $pseudo;
echo "<a href=\"index.php\">lien vers Agenda</a>";
?> 


</html>
