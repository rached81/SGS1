<?php //session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebcn= $_SESSION['exe'];
$util=$_SESSION['login'];


$requtil="select * from util where UTILOG='".$_SESSION['login']."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,8);
$prof =odbc_result($curutil,9);


if ($prof==28) 
	{	$mag = 4620;
		$min=3112210;
		$max=3112214;
	}
else if ($prof==29) 
	{	$mag = 4630;
		$min=3122210;
		$max=3122214;
	}
else if ($prof==30) 
	{	$mag = 4640;
		$min=3111210;
		$max=3111214;
	}
else if ($prof==31) 
	{	$mag = 4650;
		$min=3121210;
		$max=3121214;
	}
else if ($prof==32)
	{	$mag = 4660;
		$min=3112210;
		$max=3112214;
	}
else if ($prof==33) 
	{	$mag = 4670;
		$min=3113210;
		$max=3113214;
	}
else if ($prof==34)
	{	$mag = 4680;
		$min=3112210;
		$max=3112214;
	}


	

/*$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);*/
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
window.location = 'nouv_bcn4620.php';
}

function JSRetour() { 
window.location='ges_bcn4620.php';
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
$datebcn=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
$srv=$_POST['srv'];
//$mag=4620;
if (empty($mag))
{
?>
		<script language="JavaScript">
		alert("Veuillez vérifier les données ");
		</script>
<?php }
else
{	//création d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'bcne' , '".$login."' , 'a' , ".$exebcn.")";
	echo $reqopr;
	//$curoper= odbc_exec($cnx,$reqopr);
	//création d'une entête de BCN
	$req="insert into bcne values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 8 , '".$jou."' , ".$exebcn." , ".$srv.",'".$datebcn."','".$datebcn."')";
	echo $req;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echouée! <a href="nouv_bcn4620.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location ='nouv_bcnd4620.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
	</script>
	<?php 
	}	

}			
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
  <p>Création de Bon de Consommation Normale (BCN) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset style="width=100%">
<legend class="txtpage_rouge">Entête : </legend>
<table width="97%">	
  <tr>
    <td width="23%"><span class="Style2"> Num BCN: </span></td>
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
	<td width="30%"><span class="Style2">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Style2">Journal BCN:</span></td>
	  <td><select name="jou"/>
	    
          <option value="CONS-2011">CONS-2011 </option>
          <?php 
	
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
	<td>&nbsp; </td>
	<td><span class="Style2">Date :</span></td>
	<td><input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>
	</td>
	</tr>
	<tr>
	  <td><span class="Style2">Service Demandeur :</span></td>
	<td>
	  <p>
	    <select name="srv"/>
	      
	    <?php $reqsrv="select * from sutil where SUTICOD <= ".$max." and SUTICOD >=".$min;
			$cursrv= odbc_exec($cnx,$reqsrv );
			while (odbc_fetch_row($cursrv))     
			{
			$codsrv =odbc_result($cursrv,1);
			$nomsrv =odbc_result($cursrv,2);
			echo '<option value="'.$codsrv.'">'.$codsrv.' - '.$nomsrv.'</option>';
			}	
			?>
	 
	  </td>
	<td>&nbsp;</td>
	
	<td><span class="Style2">Magasin expediteur :</span></td>	 
	<td ><input name="mag" type="text" value="<?php echo $mag;?>" disabled="disabled" size="10"/></td>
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
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>

