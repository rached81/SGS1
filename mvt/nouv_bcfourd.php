<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebcn= $_SESSION['exe'];
$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
$mag=4671;
$code=$_REQUEST['code'];
$exebcf=$_REQUEST['exebcf'];
$reqbc="select * from bcfe where BCFCOD=".$code." and BCFexe=".$exebcf;
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
<?php //}
?>
<head>
<title>Ajout Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Libelle {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Titre_bleu {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'nouv_bcfour.php';
}

function JSRetour() { 
window.location='ges_bcfour.php';
}
</script>
</head>
<?php 
if(isset($_POST['ajouter']))
{
	$ajoucod=$_POST['ajoucod'];
	$ajouseq=$_POST['ajouseq'];
	$ajouprop=$_POST['ajouprop'];
	if(empty($_POST['ajouprop'])) $ajouprop=0;

	if (empty($ajoucod))
	{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
	else
	{
		//article d&eacute;jas saisie :
		$reqselect='select count(*) from bcfd where BCFexe = '.$exebcf.' and BCFCOD='.$code.' and artcod='.$ajoucod;
		$curselect= odbc_exec($cnx,$reqselect);
		$nbar = odbc_result($curselect,1);
		if ( $nbar >0 ) 
		{	
			?>
				<script language="javascript">
				alert ('Article d&eacute;jà saisi');
				</script>
			<?php 
		}
		else
		{
			//tester si l article existe dans le magasin
			$reqmag2="select count(*) from artmag where artcod =".$ajoucod." and magcod=".$mag;
			$curmag2= odbc_exec($cnx,$reqmag2);
			$nbmag2 =odbc_result($curmag2,1);
			
			if($nbmag2==0)
			{
				?>
				<script language="javascript">
				alert ('Article inexistant dans le magasin   <?php echo $mag;?>');
				</script>
				<?php 
			}
			else
			{
				
				$reqajoua="select * from art where artcod =".$ajoucod;
				$curajou= odbc_exec($cnx,$reqajoua);
				$row_Recordsetajou = odbc_fetch_row($curajou);
				$artud= odbc_result($curajou,6);
				$req3="insert into bcfd values( ".$code." , ".$exebcf." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , 0 ,  ".$artud." , 1 )";
						//echo $req3;	
				$cur3= odbc_exec($cnx,$req3);
			}
		}
	}
}

if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$codop=$_POST['codop'];

		
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de Bon de Consommation Fourniture Detail (BCFour) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="23%"><span class="Libelle"> Num BCN: </span></td>
    <td width="30%">
<?php
	?>
	<input type="text" name="code1" value="<?php echo $code;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou" disabled="disabled"/>
	    
          <option value="fourni2010">fourni2010</option>
		  
         <?php 
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv1" value="<?php echo $srv;?>" disabled="disabled" size="10"/></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp" disabled="disabled"/>
	  
        <option value="4671">4671 - Bab Saadoun </option>
        </td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
<?php
$reqnb="select count(*) from bcfd where BCFCOD=".$code." and BCFexe=".$exebcf;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);
if($nb<=10)
{
$seq=$nb+1;
?>
	
	<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="15%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="65"><input type="text" name="ajoucod" value="" maxlength="8" size="10"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="5%">&nbsp;</td>
<td width="15%"><span class="Libelle"> Qt&eacute; Dem: </span></td>
<td width="32"><input type="text" name="ajouprop" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="58"><input type="submit" name="ajouter" value="Ajouter"/></td>
<td width="94"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php
}
?>
	
	<tr><td align="center">
	<table>
	<tr>
	<td><input type="submit" name="entete" value="Valider"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>

