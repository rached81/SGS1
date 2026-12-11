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


$requtil="select * from util where UTILOG='".$_SESSION['login']."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,8);
$prof =odbc_result($curutil,9);


if ($srv==3112210)
$mag=4620;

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
<head>
<title>Ajout Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'ges_d_bcn_b.php';
}
function JSRetour() { 
window.location='ges_d_bcn_b.php';
}
</script>
</head>

<?php 
if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$jou=$_POST['jou'];
$codop=$_POST['codop'];
$datebcn=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
$srv=$_POST['srv'];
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
		//$curoper= odbc_exec($cnx,$reqopr);
	
		//cr&eacute;ation d'une ent&ecirc;te de BCN  etat =1 pour les service demandeur
//		$req="insert into bcneB values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 1 , '".$jou."' , ".$exebcn." , ".$srv.",'".$datebcn."','".$datebcn."')";
		$req="insert into bcneB values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 1 , '".$jou."' , ".$exebcn." , ".$srv.",'','')";
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_d_bcn_b.php" class="van">Essayez de nouveau</a>';
		}
		else
		{
		?>
		<script language="javascript">
			window.location ='nouv_d_bcnd_b.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
		</script>
		<?php
		}
	}
}
if(isset($_POST['entete2']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$jou=$_POST['jou'];
$codop=$_POST['codop'];
$datebcn=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
$srv=$_POST['srv'];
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
		//$curoper= odbc_exec($cnx,$reqopr);
	
		//cr&eacute;ation d'une ent&ecirc;te de BCN  etat =1 pour les service demandeur
//		$req="insert into bcneB values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 1 , '".$jou."' , ".$exebcn." , ".$srv.",'".$datebcn."','".$datebcn."')";
		$req="insert into bcneB values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 1 , '".$jou."' , ".$exebcn." , ".$srv.",'','')";
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_d_bcn_b.php" class="van">Essayez de nouveau</a>';
		}
		else
		{
		?>
		<script language="javascript">
			window.location ='nouv_d_bcnd_o.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
		</script>
		<?php
		}
	}
}
?>
<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Cr&eacute;ation de Bon de Consommation Normale (BCN) / BUS</div></td></tr>
</table>
<br>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="98%">	
  <tr>
    <td width="23%"><span class="Libelle"> Num BCN: </span></td>
    <td width="30%">
<?php $req="select max(bcncod) from bcneb where bcnexe = ".$exebcn;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/></td><td width="2%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="30%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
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
	<td><span class="Libelle">Date :</span></td>
	<td><input type="text" name="d" readonly="readonly" size="10" value="<?php echo $dateacc; ?>"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv" value="<?php echo $srv;?>" readonly="readonly" />
	      
	    <?php /* $reqsrv="select * from sutil where SUTICOD <= ".$max." and SUTICOD >=".$min;
			$cursrv= odbc_exec($cnx,$reqsrv );
			while (odbc_fetch_row($cursrv))     
			{
			$codsrv =odbc_result($cursrv,1);
			$nomsrv =odbc_result($cursrv,2);
			echo '<option value="'.$codsrv.'">'.$codsrv.' - '.$nomsrv.'</option>';
			}	*/
			?>
	 
	  </td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>	 
	<td><input name="mag" type="text" value="<?php echo $mag;?>" disabled="disabled" size="10"/></td>
	</tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	<table width="100%">
	<tr align="center">
	<td><input type="submit" name="entete" value="Consommation Sur BUS"/></td>
	<td><input type="submit" name="entete2" value="Consommation Sur Organe"/></td>
	<!--<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>-->
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<br><table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>