<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");
$exe= $_SESSION['exe'];
$dateacc1 =date("Ymd");
$log=$_REQUEST['log'];
?>
<head>
<title>MAJ d'un utilisateur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(data) { 
window.location = 'maj_user.php?log='+data;
}
function JSRetour() { 
window.location='ges_user.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<?php $requsr="select * from util where utilog = '".$log."'";
$curusr= odbc_exec($cnx,$requsr);
$row_Recordset1 = odbc_fetch_row($curusr);
if ( $row_Recordset1 != null ) 
{
$pwd =odbc_result($curusr,2);
$n1 =odbc_result($curusr,3);
$p1 =odbc_result($curusr,4);
$dcr1 =odbc_result($curusr,5);
$a=substr($dcr1,0,4);
$m=substr($dcr1,4,2);
$j=substr($dcr1,6,2);
//$dmaj1 =odbc_result($curusr,5);
$opcod =odbc_result($curusr,6);
$opexe =odbc_result($curusr,7);
$srv1 =odbc_result($curusr,8);
//echo 'svc'.$srv1;
$prf1 =odbc_result($curusr,9);
$reqop="select * from operat where opecod = ".$opcod." and opeexe = ".$opexe." and opetyp = 'm' ";
$curop= odbc_exec($cnx,$reqop);
$row_Recordset2 = odbc_fetch_row($curop);
	if ( $row_Recordset2 != null ) 
	{
	$dmaj2 =odbc_result($curop,2);
	$a2=substr($dmaj2,0,4);
	$m2=substr($dmaj2,4,2);
	$j2=substr($dmaj2,6,2);
	$dmaj1=$j2.'/'.$m2.'/'.$a2;
	// c'est pas la première mise à jour
	$maj=1;
	}
	else
	{
	$dmaj1=$dateacc;
	$maj=0;
	}
}
?>
<?php if(isset($_POST['valider'] ))
{
	//$login1=$_POST['login'];
	$login=$_SESSION['login'];
	//$passwd=$_POST['motdepasse'];
	$nom1=$_POST['nom'];
	$nom= str_replace("'", " ",$nom1);

	$prenom1=$_POST['prenom'];
	$prenom= str_replace("'", " ",$prenom1);

	$src=$_POST['srv'];
	$prf=$_POST['prf'];
	//$opecod=$_POST['codop'];
	if (empty($nom)||empty($prenom)||empty($src)||empty($prf))
	{
		?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
		<?php }
	else
	{
		if ($maj==0)
		$reqopr="insert into operat values(".$opcod." , '".$dateacc1."' , 'util' , '".$login."' , 'm' , ".$opexe." )";
		else
		$reqopr="update operat set opedcr = '".$dateacc1."' , opeusr = '".$login."' where opecod = ".$opcod." and opeexe = ".$exe." and opetyp= 'm' ";
		//echo $reqopr;
		$curoper= odbc_exec($cnx,$reqopr);
		$req="update util set utinom = '".$nom."' , utipnom = '".$prenom."' , suticod = ".$src." , profcod = ".$prf." where utilog = '".$log."'";
		//echo $req;
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_user.php" class="van">Essayez de nouveau</a>';
		}
		else
		{
			?>
			<script language="javascript">
			window.location ='ges_user.php';
			</script>
			<?php }	
	}
}
?>

<form name="form1" method="post" action="">
<table align="center" width="70%">
	<tr><td><div align="center" class="Titre_bleu"><p>Mise &agrave; jour d'utilisateur</p></div></td></tr>

<tr><td width="80%">
<fieldset>
<legend>Utilisateur : </legend>
	<table align="center" width="98%">		
		<tr>
			<td width="83"><span class="Libelle">Nom : </span></td>
			<td colspan="2"><input type="text" name="nom" value="<?php echo $n1;?>" maxlength="40"> </td><td width="25"></td>
			<td width="132"><span class="Libelle">Pr&eacute;nom : </span></td>
			<td width="146"><input type="text" name="prenom" value="<?php echo $p1;?>" maxlength="40"> </td>
		</tr>
		<tr>
			<td><span class="Libelle">Login : </span></td>
			<td colspan="2"><input type="text" name="login1" disabled="disabled" value="<?php echo $log;?>"> </td><td></td>
			<input type="hidden" name="login" value="<?php echo $log;?>"/>
			<td><span class="Libelle">Mot de passe : </span></td>
			<td><input type="password" name="motdepasse" disabled="disabled" value="<?php echo $pwd;?>"> </td>
		</tr>
		<tr>
			<td><span class="Libelle">Date de cr&eacute;ation : </span></td>
			<td colspan="2"><input type="text" name="dcr" disabled="disabled" value="<?php echo $j.'/'.$m.'/'.$a;?>"> </td><td></td>
			<td><span class="Libelle">Date mise à jour : </span></td>
			<td><input type="text" name="dmaj" value="<?php echo $dmaj1;?>"> </td>
		</tr>
		<tr>
			<td><span class="Libelle">Service :</span></td>
			<td colspan="2">
			<select name="srv"/><option></option>
			<?php $reqsrv="select * from sutilp";
			$cursrv= odbc_exec($cnx,$reqsrv );
			while (odbc_fetch_row($cursrv))     
			{
			$codsrv =odbc_result($cursrv,1);
			$nomsrv =odbc_result($cursrv,2);
			if($codsrv==$srv1)
			echo '<option value="'.$codsrv.'"  selected="selected">'.$codsrv.' - '.$nomsrv.'</option>';
			else
			echo '<option value="'.$codsrv.'">'.$codsrv.' - '.$nomsrv.'</option>';
			}	
			?>
			
			</td><td></td>
			<td><span class="Libelle">Profil :</span></td>
			<td colspan="2">
			<select name="prf"/><option></option>
			<?php $reqprf="select * from profil";
			$curprf= odbc_exec($cnx,$reqprf );
			while (odbc_fetch_row($curprf))     
			{
			$codprf =odbc_result($curprf,1);
			$nomprf =odbc_result($curprf,2);
			if($codprf==$prf1)
			echo '<option value="'.$codprf.'"  selected="selected">'.$codprf.' - '.$nomprf.'</option>';
			else
			echo '<option value="'.$codprf.'">'.$codprf.' - '.$nomprf.'</option>';
			}	
			?>
			
			</td>
		</tr>
		<tr>
		  <td></td><td width="81" align="center">&nbsp;</td>
		  <td width="60"  align="center"><input type="submit" name="valider" value="Valider" class="input" /></td>
		  <td>&nbsp;</td>
		  <td><input name="button" type="button" class="input" onClick="Javascript:JSAnnuler('<?php echo $log;?>');" value="Annuler"></td><td><input name="button" type="button" class="input" onClick="Javascript:JSRetour();" value="Retour"></td>
  	    <tr>
  	      <td></td>
        </table>
</fieldset>
  </td></tr></table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>