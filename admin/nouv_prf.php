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
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_prf.php';
}
function JSRetour() { 
window.location='ges_prf.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<p>&nbsp;</p>
<?php if(isset($_POST['valider'] ))
{
	$login=$_SESSION['login'];
	$cod=$_POST['code'];
	$nom1=$_POST['nom'];
	$nom= str_replace("'", " ",$nom1);
	$etat=$_POST['etat'];
	$opecod=$_POST['codop'];
	if (empty($etat)||empty($nom))
	{
		?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
		<?php }
	else
	{
		$reqopr="insert into operat values ( ".$opecod." , '".$dateacc1."' , 'prf' , '".$login."' , 'a' , ".$exe." )";
		//echo $reqopr;
		$curoper= odbc_exec($cnx,$reqopr);
		$req="insert into profil values (".$cod." , '".$nom."' , '".$dateacc1."' , ".$opecod." , ".$exe." , ".$etat." )";
		//echo $req;
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_prf.php" class="van">Essayez de nouveau</a>';
		}
		else
		{
			?>
			<script language="javascript">
			window.location ='maj_prf.php?cod='+<?php echo $cod;?>;
			</script>
			<?php }
///////////////////////////////
		$nb1=$_POST['nbapp'];
		//echo $nb1;
		for ($k=1; $k<=$nb1; $k++)
		{
			$chekapp="checkbox".$k;
			isset($_POST[$chekapp]) ? $appajou = $_POST[$chekapp] : $appajou = '0';
			if($appajou != '0')
			{
			$inserdroit="insert into droit values (".$cod." , ".$appajou." , '".$dateacc1."' , ".$opecod." , ".$exe." )";
			echo $inserdroit;
			$curinsertdroit= odbc_exec($cnx,$inserdroit);
			}
		}
///////////////////////////		
		
		
		
		
		
			
	}
}
?>

<form name="form1" method="post" action="">
	<table align="center" width="60%">
		<tr><td colspan="4"><div align="center" class="Titre_bleu"><p>Cr&eacute;ation d' un profil </p></div></td>
<tr><td colspan="4">
<fieldset>
<legend>Profil : </legend>
	<table align="center" width="100%">		
		<tr>
		<?php $reqprf="select max(profCOD) from profil";
		$curprf= odbc_exec($cnx,$reqprf );
		$codprf =odbc_result($curprf,1);
		$codprf=$codprf+1;
		
		?>		
			<td width="83"><span class="Libelle">Code : </span></td>
			<td colspan="2"><input type="text" name="code1" value="<?php echo $codprf;?>" size="12" disabled="disabled"> <input type="hidden" name="code" value="<?php echo $codprf;?>"/></td><td width="25"></td>
			<td width="132"><span class="Libelle">Nom : </span></td>
			<td width="146"><input type="text" name="nom" maxlength="40" size="25"> </td>
		</tr>
		<tr>
			<td><span class="Libelle">Etat :</span></td>
			<td colspan="2">
			<select name="etat"/><option></option>
			<?php $reqetat="select * from etat";
			$curetat= odbc_exec($cnx,$reqetat );
			while (odbc_fetch_row($curetat))     
			{
			$codetat =odbc_result($curetat,1);
			$nometat =odbc_result($curetat,2);
			echo '<option value="'.$codetat.'">'.$codetat.' - '.$nometat.'</option>';
			}	
			?>			</td><td></td>
			<td><span class="Libelle">Date de cr&eacute;ation  :</span></td>
			<td colspan="2">
			  <input type="text" name="dcr" value="<?php echo $dateacc;?>" disabled="disabled">
		</td>
		</tr>
		<td></td>
        </table>
</fieldset>
  </td></tr>
  <tr><td colspan="4">
<fieldset>
<legend>Droits : </legend>
<table width="100%">
<?php 
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ; 
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
$reqapp="select count(*) from applicat where APPLIPAR <>0";
$curapp= odbc_exec($cnx,$reqapp);
$nbapp =odbc_result($curapp,1);

$reqparent="select * from applicat where APPLIPAR = 0";
$curparent= odbc_exec($cnx,$reqparent );
$i=1;
while (odbc_fetch_row($curparent))     
{
	//les application parentes
	$codappli =odbc_result($curparent,1);
	$libappli =odbc_result($curparent,2);
	$espace='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
	echo '<tr bgcolor="'.$bgcolor.'" ><td width="8%">'.$codappli.'</td><td colspan="4">'.$libappli.'</td></tr>';
	$reqparent1="select * from applicat where APPLIPAR = ".$codappli;
	$curparent1= odbc_exec($cnx,$reqparent1 );
	while (odbc_fetch_row($curparent1))     
	{
		//les modules de l'application
		$codappli1 =odbc_result($curparent1,1);
		$libappli1 =odbc_result($curparent1,2);
		$checkbox="checkbox".$i;
		//$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'" ><td width="8%">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$codappli1.'" id="'.$checkbox.'" >';
		echo '</td><td width="8%">'.$codappli1.'</td><td colspan="3">'.$libappli1.'</td></tr>';
		$i++;
		$reqparent2="select * from applicat where APPLIPAR = ".$codappli1;
		$curparent2= odbc_exec($cnx,$reqparent2 );
		while (odbc_fetch_row($curparent2))     
		{
		$checkbox="checkbox".$i;
		$codappli2 =odbc_result($curparent2,1);
		$libappli2 =odbc_result($curparent2,2);
		$checkbox="checkbox".$i;
		echo '<tr bgcolor="'.$bgcolor.'" ><td width="8%"></td><td>';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$codappli2.'" id="'.$checkbox.'" >';
		echo '</td><td width="8%">'.$codappli2.'</td><td colspan="2">'.$libappli2.'</td></tr>';
		$i++;
		$reqparent12="select * from applicat where APPLIPAR = ".$codappli2;
		$curparent12= odbc_exec($cnx,$reqparent12 );
		
		$bgcolor==$back_color4;
		while (odbc_fetch_row($curparent12))     
		{
			//les sous modules du module
			echo '<tr bgcolor="'.$bgcolor.'" ><td width="08%"></td><td width="08%"></td><td>';
			$checkbox="checkbox".$i;
			$codappli12 =odbc_result($curparent12,1);
			$libappli12 =odbc_result($curparent12,2);
			//$reqapp12="select count(*) from droit where profcod = ".$cod." and applicod = ".$codappli12;
			//echo $reqapp2;
			//$curapp12= odbc_exec($cnx,$reqapp12);
			//$dr2 =odbc_result($curapp12,1);
			//
			$dr2 =0;
			if($dr2==1)
			echo '<input type=checkbox name="'.$checkbox.'" value="'.$codappli12.'"  checked="checked">';
			else
			echo '<input type=checkbox name="'.$checkbox.'" value="'.$codappli12.'" >';
			//
			echo '</td><td width="8%">'.$codappli12.'</td><td>'.$libappli12.'</td></tr>';
			$i++;
			
		}
		}
	}
}
?>
<input type="hidden" name="nbapp" value="<?php echo $nbapp;?>"/>
</table>
</fieldset></td></tr>
<tr>
		  <td width="11%">&nbsp;</td>
		  <td width="24%"><input type="submit" name="valider" value="Valider" class="input" /></td>
  	      <td width="34%"><input name="button2" type="button" class="input" onClick="Javascript:JSAnnuler();" value="Annuler">
          <input name="button" type="button" class="input" onClick="Javascript:JSRetour();" value="Retour"></td>
  	      <td width="31%">&nbsp;</td>
<tr>
      <td colspan="4"></td>
      <tr>
  </table>
<?php $reqopr="select max(OPECOD) from OPERAT where opeexe =".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//echo $codop;
echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>