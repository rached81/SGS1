<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Modifier mot de passe</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Changement de mot de passe</div></td></tr>
</table>
<br><br>
<?php if(isset($_POST['valider'] ))
{
	$login=$_SESSION['login'];
	$passwd=$_REQUEST["motdepasse"];
	$passwd1=$_REQUEST["motdepasse1"];
	$passwd2=$_REQUEST["motdepasse2"];
	if (empty($passwd)||empty($passwd1)||empty($passwd2))
	{
		?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier le mot de passe ");
		</script>
		<?php }
	else
	{
		if ($passwd1 != $passwd2)
		{
		?>
		<script language="JavaScript">
		alert("Mot de passe incorrecte");
		</script>
		<?php }
		else 
		{
		$req="select * from util where utilog = '".$login."' and utipwd = '".md5($passwd)."'";
		$cur= odbc_exec($cnx,$req );
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			$pwd =odbc_result($cur,2);
			$req1="update util set utipwd = '".md5($passwd1)."' where utilog = '".$login."'";
			$cur1= odbc_exec($cnx,$req1);
			if(!$cur)
			{
			echo 'la requette a echou&eacute;e! <a href="mot_passe.php" class="van">essayer de nouveau</a>';
			}
			else
			{
			?>
			<script language="Javascript">
				 window.location='../index.php';
			</script>
			<?php }
		}
		else 
		{
			?>
			<script language="JavaScript">
				alert("Mot de passe incorrecte");
			</script>
			<?php }
		}		
	}
}
?>
<form name="form1" method="post" action="">
<table align="center">		
	<tr>
		<td><span class="Libelle">Ancien mot de passe : </span></td>
		<td><input type="password" name="motdepasse"> </td>
	</tr>
	<tr>
		<td><span class="Libelle">Nouveau mot de passe : </span></td>
		<td><input type="password" name="motdepasse1"> </td>
	</tr>
	<tr>
		<td><span class="Libelle">Confirmer le mot de passe :</span></td>
		<td><input type="password" name="motdepasse2"> </td>
	</tr>
	<tr align="center">
	  <td><input type="submit" name="valider" value="Valider" class="input" /></td>
	  <td><input name="button" type="button" class="input" onClick="self.history.back();" value="Annuler"></td>
</table>
</form>
<br><br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>