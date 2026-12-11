<?php 
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");
$exe= $_SESSION['exe'];
$dateacc1 =date("Ymd");
?>
<head>
<title>Cr&eacute;ation d'utilisateur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_user.php';
}
function JSRetour() { 
window.location='ges_user.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<?php if(isset($_POST['valider'] ))
{
	$login=$_SESSION['login'];

	$nom=$_POST['nom'];
	$prenom=$_POST['prenom'];
	$login1=$_POST['log'];
	$passwd=$_POST['motdepasse'];
	$src=$_POST['srv'];
	$prf=$_POST['prf'];
	if (empty($login1)||empty($passwd)||empty($nom)||empty($prenom))
	{
		?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
		<?php }
	else
	{
		$nbuser="select count(*) from util where utilog = '".$login1."'";
		$curnbuser= odbc_exec($cnx,$nbuser);
		$nbuser =odbc_result($curnbuser,1);
		if($nbuser > 0)
		{
		?>
			<script language="javascript">
				alert('Login existant');
				window.location ="nouv_user.php";
			</script>
		<?php }
		else
		{
			$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
			$curopr= odbc_exec($cnx,$reqopr );
			$opecod =odbc_result($curopr,1);
			$opecod=$opecod+1;

			$reqopr="insert into operat values(".$opecod." , '".$dateacc1."' , 'util' , '".$login."' , 'a' , ".$exe." )";
			$curoper= odbc_exec($cnx,$reqopr);
			$req="insert into util values('".$login1."' , '".md5($passwd)."' , '".$nom."' , '".$prenom."' , '".$dateacc1."' , ".$opecod." , ".$exe." , ".$src." , ".$prf.", 1)";
			
			echo $req;
			
			$cur= odbc_exec($cnx,$req );
			if(!$cur)
			{
			echo 'la requette a echou&eacute;e! <a href="nouv_user.php" class="van">Essayez de nouveau</a>';
			}
			else
			{
				?>
				<script language="javascript">
					window.location ="ges_user.php";
				</script>
				<?php }	
		}
	}
}
?>

<form name="form1" method="post" action="">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Cr&eacute;ation d'utilisateur</p></div></td></tr>
</table>

<table align="center" width="80%">
<tr><td width="80%">
<fieldset>
<legend>Utilisateur : </legend>
	<table align="center" width="98%">		
		<tr>
			<td width="15%"><span class="Libelle">Nom : </span></td>
			<td width="30%"><input type="text" name="nom" maxlength="40"></td>
			<td width="10%"></td>
			<td width="15%"><span class="Libelle">Pr&eacute;nom : </span></td>
			<td width="30%"><input type="text" name="prenom" maxlength="40"></td>
		</tr>
		<tr>
			<td><span class="Libelle">Login : </span></td>
			<td><input type="text" name="log" maxlength="20"></td>
			<td></td>
			<td><span class="Libelle">Mot de passe : </span></td>
			<td><input type="password" name="motdepasse" maxlength="20"></td>
		</tr>
		<tr>
			<td><span class="Libelle">Service :</span></td>
			<td>
			<select name="srv"/><option></option>
			<?php $reqsrv="select * from sutilp";
			$cursrv= odbc_exec($cnx,$reqsrv );
			while (odbc_fetch_row($cursrv))     
			{
			$codsrv =odbc_result($cursrv,1);
			$nomsrv =odbc_result($cursrv,2);
			echo '<option value="'.$codsrv.'">'.$codsrv.' - '.$nomsrv.'</option>';
			}	
			?>
			</td>
			<td></td>
			<td><span class="Libelle">Profil :</span></td>
			<td>
			<select name="prf"/><option></option>
			<?php $reqprf="select * from profil";
			$curprf= odbc_exec($cnx,$reqprf );
			while (odbc_fetch_row($curprf))     
			{
			$codprf =odbc_result($curprf,1);
			$nomprf =odbc_result($curprf,2);
			echo '<option value="'.$codprf.'">'.$codprf.' - '.$nomprf.'</option>';
			}	
			?>
			</td>
		</tr>
		<tr><td colspan="5">
		<table align="center" width="60%">
			<tr align="center">
			  <td><input type="submit" name="valider" value="Valider"/></td>
			  <td><input name="button" type="button" class="input" onClick="Javascript:JSAnnuler();" value="Annuler"></td>
			  <td><input name="button" type="button" class="input" onClick="Javascript:JSRetour();" value="Retour"></td>
			</tr>
		</table>
		</td></tr>
	</table>
</fieldset>
  </td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>