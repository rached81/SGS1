<?php require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedam= $_SESSION['exe'];
//$rec_dame = array[];
//$rec_damd = array[][];
//$_SESSION['dame'] = 
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
		<script language="JavaScript">
		//alert("Veuillez vérifier l'exercice !!");
		//window.location='../index1.php';
		</script>
<?php //}
?>
<head>
<title>Ajout DAM</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Style4 {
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
window.location = 'crt_dam.php';
}

function JSRetour() { 
window.location='ges_dam.php';
}
</script>
</head>

<?php if(isset($_POST['valider']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$typdam=$_POST['typdam'];
//$jou=$_POST['jou'];
$codop=$_POST['codop'];
$urg=$_POST['urg'];
$mag=$_POST['mag'];
$srv=$_POST['srv'];
//$exejou=$_SESSION['exe'];
$exeope=$_SESSION['exe'];
if (empty($typdam)||empty($srv)||empty($mag))
{
?>
		<script language="JavaScript">
		alert("Veuillez vérifier les données ");
		</script>
<?php }
else
{	//création d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'dame' , '".$login."' , 'a' , ".$exedam.")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//création d'une entête de DAM
	$req="insert into dame values (".$cod.",".$exedam.",".$typdam.", 1 ,".$codop.",".$exeope.", '".$dateacc1."' , ".$urg.",".$srv.",".$mag.")" ;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echouée! <a href="nouv_dam.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location ='crt_damd.php?code='+<?php echo $cod;?>+'&exedam='+<?php echo $exedam;?>;
	</script>
	<?php }	
}			
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="ajout" action="./save_dam.php" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Création de Demande d'Achat du Matériel</p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset style="width=100%">
<legend class="txtpage_rouge">Entête : </legend>
<table width="97%">	
  <tr>
    <td width="25%"><span class="Style2"> Num DAM: </span></td>
    <td width="25%">
<?php $req="select max(damcod) from dame where damexe = ".$exedam;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="5%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="19%"><span class="Style2">Date :</span> </td>
	<td width="26%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td><span class="Style2">Type DAM:</span></td>
	<td ><select name="typdam" size="1">
	<option value="01">Local </option>
	<option value="02">Etranger</option></select>	</td>
	<td>&nbsp; </td>
	<td><span class="Style2">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	<td rowspan="2"><span class="Style2">Magasin de r&eacute;ception:</span></td>
	<td rowspan="2"><select name="mag"/>
	  
      <option value=""> </option>
      <?php $reqmag="select * from mag order by magcod";
	//echo $reqmag;
	$curmag= odbc_exec($cnx,$reqmag);
	while (odbc_fetch_row($curmag))     
	{
		$codmag =odbc_result($curmag,1);
		$libmag =substr(odbc_result($curmag,2),0,35);
		echo"<option value=\"{$codmag}\">".$codmag.'-'.$libmag." </option>";
	}
	?></td>
	<td rowspan="2">&nbsp;</td>
	
	<td rowspan="2"><span class="Style2">Urgente :</span></td>
	<td><input type="radio" name="urg" value="1">
	  Oui</td>
	</tr>
	<tr>
	  <td><input type="radio" name="urg" value="0" checked="checked">
	  Non</td>
	  </tr>
	<tr>
	  <td><span class="Style2">Service demandeur:</span></td>
	  <td><select name="srv"/>
	    
          <option value=""> </option>
          <?php $reqser="select * from sutil";
	  $curserv= odbc_exec ($cnx,$reqser);
	  while(odbc_fetch_row($curserv))
	  {
	   $cods =odbc_result($curserv,1);
	   $noms =substr(odbc_result($curserv,2),0,30);
	   echo"<option value=\"{$cods}\">".$cods.'-'.$noms." </option>";	
	   } ?>
      </td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<?php $reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
	?>
	<tr><td align="center">
	<table>
	<tr>
	<td><input type="submit" name="valider" value="Enregistrer"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr>
	<tr><td align="center">
	<legend class="txtpage_rouge"><span class="Style2">Detail : </span></legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="4%"><span class="Style2"> N°</span></td> 
<td width="30%" align="center"><span class="Style2"> Article</span></td>
<td width="15%" align="center"><span class="Style2"> R&eacute;f&eacute;rences / Caracteristiques </span></td>
<td width="15%" align="center"><span class="Style2">Type</span></td>
<td width="8%" align="center"><span class="Style2">Quantit&eacute;</span></td>
<td width="8%" align="center"><span class="Style2">U.D.</span></td>
<td width="20%" align="center"><span class="Style2">Observation</span></td>
</tr>
<?php 
for ($i= 1 ; $i <= 20 ; $i ++)
{
	 echo '<tr>';
	 echo '<td width="4%"  align="right" ><span class="Style2">'.$i.'</span></td>';
	 echo '<td width="30%" align="left"><span class="Style2"><input type="text" name="art'.$i.'" value="';
	 if(isset($_POST["valider"]))
	 	echo $_POST["art".$i];
		echo ' " maxlength="100" size="100" ></span></td>';
	 echo '<td width="15%" align="left"><span class="Style2"><input type="text" name="ref'.$i.'" value="" maxlength="60" size="60" ></span></td>';
 	echo '<td width="15%" align="center"><span class="Style2"><select name="type"'.$i.'><option value="01">G.E.S</option><option value="02">G.A.G</option></select></span></td>';
 	echo '<td width="8%" align="left"><span class="Style2">
	      <input type="text" name="qte"'.$i.' value="" maxlength="8" size="8" 
		  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 	57) || (event.keyCode == 47)) { event.returnValue = false;} ">
	      </span></td>';
	echo '<td width="8%" align="center"><span class="Style2"><select name="ud"'.$i.'>';
	$requd="select * from UDIST order by udcod";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,2);
		$n1 =odbc_result($curud,4);
		//$n2=odbc_result($curud,2);
		echo '<option value="'.$codud.'">'.$nomud.' - '.$n1.'</option>';			
	}
	echo'</select></span></td>';
 echo '<td width="20%" align="center"><span class="Style2"><input type="text" name="obsrv'.$i.'" value="" maxlength="100" size="100" ></span></td>';
  echo '</tr>';
  }
?>
</table>
</td></tr></table>
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>