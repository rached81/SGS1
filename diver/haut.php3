<?php @session_start();
require("menu.html");
require("timer.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

</head>
<body   bgcolor="#ffffff">
<table width="99%" height="95"> 
<tr>
</tr>
<tr>
<td height="22" colspan="4">
<div align="left"><font color="#003399" size="2" face="Verdana, Arial, Helvetica, sans-serif">
  	<?php echo '&nbsp;Bienvenue : '.$_SESSION['prenom'].' '.$_SESSION['nom'];
	?>	
	</font></div>			
</td> </tr>
</table><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>
