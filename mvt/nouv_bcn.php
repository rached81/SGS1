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
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
		<script language="JavaScript">
		//alert("Veuillez v&eacute;rifier l'exercice !!");
		//window.location='../index1.php';
		</script>
<?php //}
?>
<head>
<title>Ajout Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../JQuery/css/redmond/jquery-ui-1.8.16.custom.css" type="text/css"/>
<script src="../JQuery/js/jquery-1.6.2.min.js" language="javascript" type="text/javascript"> </script>
<script src="../JQuery/js/jquery-ui-1.8.16.custom.min.js"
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
window.location = 'nouv_bcn.php';
}

function JSRetour() { 
window.location='ges_bcn.php';
}
</script>
</head>

<?php if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
//$typdap=$_POST['typdap'];
$jou=$_POST['jou'];
$codop=$_POST['codop'];
//$urg=$_POST['urg'];
//$exo=$_POST['exo'];
$mag=$_POST['exp'];
if (empty($mag))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'bcne' , '".$login."' , 'a' , ".$exebcn.")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de BCN
	$req="insert into bcne values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 1 , '".$jou."' , ".$exebcn." , ".$srv.",'','')";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_bcn.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location ='nouv_bcnd.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
	</script>
	<?php }	

}			
}
?>

<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de Bon de Consommation Normale (BCN) </p>
  </div><br></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="98%">	
  <tr>
    <td width="23%"><span class="Libelle"> Num BCN: </span></td>
    <td width="30%">
<?php $req="select max(bcncod) from bcne where bcnexe = ".$exebcn;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="30%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou"/>
	    
          <option value="CONS-01-10">CONS-01-10 </option>
          <?php 
	
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";

$req_sutil="select * from SUTIL where suticod=".$srv; 
$res_sutil= odbc_exec($cnx,$req_sutil);
$lib_util= odbc_result($res_sutil,2);

?></td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Date :</span></td>
	<td><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><?php echo $srv;?>-<?php echo $lib_util;?></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur : </span></td>
	 
	<td><select name="exp"/>
	 <?php 
     if($srv==3012110){
          echo '<option value="1">1</option>';
         echo '<option value="2">2</option>';
     }else{
	$reqmag="select * from svcmag where SUTICOD = ".$srv." order by magcod";
	//echo $reqmag;
	
	//$reqmag="select * from svcmag where sutil=".$srv;
	
	$curmag= odbc_exec($cnx,$reqmag );
	while (odbc_fetch_row($curmag))     
	{
	$codmag =odbc_result($curmag,2);
	//$nommag =odbc_result($curmag,2);
	echo "<option value=\"{$codmag}\">".$codmag."</option>";			
	}
     }
	?>    </td>
	</tr>
	</table>
	</fieldset>
	</td>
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
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>