<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$execont= $_SESSION['exe'];

if(empty($_REQUEST['code'])) $code="";
else $code=$_REQUEST['code'];

if(empty($_REQUEST['natcont'])) $natcont=01;
else $natcont=$_REQUEST['natcont'];

if(empty($_REQUEST['duree'])) $duree=0;
else $duree=$_REQUEST['duree'];

if(empty($_REQUEST['d'])) $d="";
else $d=$_REQUEST['d'];

if(empty($_REQUEST['d2'])) $d2=" ";
else $d2=$_REQUEST['d2'];

if(empty($_REQUEST['d3'])) $d3="";
else $d3=$_REQUEST['d3'];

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
<title>Ajout Contrat Import&eacute;</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript" src="../scripts/control.js"></script>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_cont_etr.php';
}

function JSDuree() { 
var code=document.frm.code.value;
var exe=document.frm.execont.value; 
var duree=document.frm.dure.value; 

var d=document.frm.d.value;
var d2=document.frm.d2.value;
var d3=document.frm.d3.value;
var natcont=document.frm.natcont.value;

window.location = 'nouv_cont_etr.php?duree='+duree+'&code='+code+'&d='+d+'&d2='+d2+'&d3='+d3+'&natcont='+natcont;
}

function JSRetour() { 
window.location='ges_cont.php';
}
</script>
</head>

<?php if(isset($_POST['valider']))
{
$login=$_SESSION['login'];
$codcont=$_POST['code'];
$natcont=$_POST['natcont'];
$codop=$_POST['codop'];

$datecont=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
$datedebut=substr($_POST["d2"],6,4).substr($_POST["d2"],3,2).substr($_POST["d2"],0,2);
$datefin=substr($_POST["d3"],6,4).substr($_POST["d3"],3,2).substr($_POST["d3"],0,2);
if(empty($_POST['d']))$datecont=$dateacc1;
if(empty($_POST['d2']))$datedebut=$dateacc1;
if(empty($_POST['d3']))$datefin=$dateacc1;

$frs=$_POST['frs'];
$lib=$_POST['libelle'];
$nbart=$_POST['nbart'];
if(empty($_POST['nbart']))$nbart=1;
$frmduree=$_POST['dure'];
if (empty($natcont)||empty($frs)||empty($codcont)||empty($nbart))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'conte' , '".$login."' , 'a' , ".$execont.")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	// verifier si le contr&acirc;t existe ou non !!!
	$reqv="select count(*) from contetre where CONTCOD=".$codcont." and CONTEXE=".$_SESSION['exe']." and CONTDATC='".$datecont."'";
	$curv=odbc_exec($cnx,$reqv);
	$nbcon=odbc_result($curv,1);
	if($nbcon==0)
	{
		//cr&eacute;ation d'une ent&ecirc;te de Du Contrat
		$req="insert into contetre values (".$codcont." , ".$_SESSION['exe']." , '".$lib."' , 01 , ".$codop." , ".$_SESSION['exe']." , '".$dateacc1."' , '".$datecont."', ".$frs." , ".$natcont." , ".$frmduree.", '".$datedebut."', '".$datefin."', ".$nbart.")";
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_cont_etr.php" class="van">Essayez de nouveau</a>';
		}
		else
		{
			for($cp=1;$cp<=$frmduree;$cp++)
			{
				$ttcmax=$_POST['max'.$cp];
			if(empty($_POST['max'.$cp]))$ttcmax=0;
			
			$ttcmin=$_POST['min'.$cp];
			if(empty($_POST['min'.$cp]))$ttcmin=0;
			$reqttc="insert into CONTVAL values(".$codcont.", ".$_SESSION['exe'].", '".$datecont."', ".$cp.", ".$ttcmax.", ".$ttcmin.", 01 )";
			$curttc= odbc_exec($cnx,$reqttc );
		}
	?>
	<script language="javascript">
		window.location ='nouv_contd_etr.php?code='+<?php echo $codcont;?>+'&execont='+<?php echo $execont;?>+'&datecont='+<?php echo $datecont;?>;
	</script>
	<?php 
		}
	}
	else
	{
	?>
	<script language="javascript">
	alert('donn&eacute;es &eacute;rron&eacute;es');
	window.location ='nouv_cont_etr.php';
	</script>
	<?php
	} 
	}			
}
?>
<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">
	  <p>Cr&eacute;ation de March&eacute; / Contr&acirc;t Etranger </p></div><br></td></tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="99%" align="center">	
  <tr>
    <td width="20%"><span class="Libelle"> Num Contr&acirc;t: </span></td>
    <td width="20%">
	<input type="text" name="code" value="<?php echo $code; ?>" size="10" maxlength="6" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>	
	</td><td width="1%">&nbsp; </td>
	<td width="16%"><span class="Libelle">Du :</span> </td>
	 <td width="43%">
			<input type="text" name="d" readonly="readonly" size="10" value="<?php echo $d; ?>"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
	</tr>
	<tr>
	  <td><span class="Libelle"> Date debut : </span>	</td>
	  <td><input type="text" name="d2" readonly="readonly" size="10" value="<?php echo $d2; ?>"/>
	    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d2','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
		<td width="1%">&nbsp; </td>
		<td><span class="Libelle"> Date fin : </span>	</td>
	  <td><input type="text" name="d3" readonly="readonly" size="10" value="<?php echo $d3; ?>"/>
	    <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d3','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	<tr>
	<td><span class="Libelle">Nature Contr&acirc;t:</span></td>
	<td>
	<?php if($natcont==01) { ?>
	<select name="natcont">
			  <option value="01" selected="selected">01 - Cadre 20% Montant</option>
			  <option value="02">02 - Cadre 20% Quantit&eacute;</option>
			  <option value="03">03 - Min - Max</option>
		</select>
	<?php } elseif($natcont==02) {	?>
	<select name="natcont">
			  <option value="01">01 - Cadre 20% Montant</option>
			  <option value="02" selected="selected">02 - Cadre 20% Quantit&eacute;</option>
			  <option value="03">03 - Min - Max</option>
		</select>
	<?php } else {	?>
	<select name="natcont">
			  <option value="01">01 - Cadre 20% Montant</option>
			  <option value="02">02 - Cadre 20% Quantit&eacute;</option>
			  <option value="03" selected="selected">03 - Min - Max</option>
		</select>
	<?php } ?>
		</td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> 
	<input type="hidden" name="execont" value="<?php echo $_SESSION['exe'];?>"/>
	</td>
	</tr>
	<tr>
	  <td><span class="Libelle">Dur&eacute;:</span></td>
	  <td>
	  <?php 
	  if($duree==0)
	  {
	  ?>
	<select name="dure" onChange="Javascript:JSDuree();">
		<option value="1">1 Ann&eacute;e</option>
		<option value="2">2 Ans</option>
		<option value="3">3 Ans</option>
	</select> 
	<?php 
	}
	else
	{
	?>
	<select name="dure" onChange="Javascript:JSDuree();"/>
	   <?php 
	   if($duree==1)
	   {
	   ?> 
        <option value="1" selected="selected">1 Ann&eacute;e</option>
        <option value="2">2 Ans</option>
        <option value="3">3 Ans</option>   
	<?php 
		}
		else if($duree==2)
		{
		?>
		<option value="1" >1 Ann&eacute;e</option>
        <option value="2" selected="selected">2 Ans</option>
        <option value="3">3 Ans</option>   
		<?php
		}
		else if($duree==3)
		{
		?>
		<option value="1" >1 Ann&eacute;e</option>
        <option value="2" >2 Ans</option>
        <option value="3" selected="selected">3 Ans</option>   
		<?php
		}
	}
	?>	
		</td>
	  <td>&nbsp;</td>
	  <td><span class="Libelle">Nombre total des articles  :</span></td>
	  <td><input type="text" name="nbart" size="6" value="" maxlength="4" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
      </td>
	</tr>
	<tr>
      <td><span class="Libelle">Libell&eacute; : </span></td>
	  <td colspan="4" ><input type="text" name="libelle" value="" size="80" maxlength="100" onBlur="Javascript:JSTest_text(this)"/></td>
	  </tr>
	  <tr><td colspan="5"><div id="msg_error" align="center"></div></td></tr>
	<tr>
      <td><span class="Libelle">Fournisseur:</span></td>
	  <td colspan="4"><select name="frs"/>
          <?php $reqfrs="select * from frs where etatcod =1 order by FRScod";
	echo $reqfrs;
	$curfrs= odbc_exec($cnx,$reqfrs);
	while (odbc_fetch_row($curfrs))     
	{
		$codfrs =odbc_result($curfrs,1);
		$libfrs =substr(odbc_result($curfrs,2),0,45);
		echo"<option value=\"{$codfrs}\">".$codfrs." - ".$libfrs." </option>";
	}
	
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
	?></td>
	  </tr>
	  
	  <tr>
	  <td colspan="5"><table width="100%" border="1" cellpadding="1">
	  <tr><td colspan="5" align="center"><span class="Libelle">Valeur total TTC:</span></td>
	  </tr>
	<?php 
	if($duree>0)
	{
		for($cp=1;$cp<=$duree;$cp++)
		{
	?>
	<tr>	 
	  <td colspan="3" width="25%"><span class="Libelle"><?php echo $cp;?>&egrave;re Ann&eacute;e </span></td>
	  <td width="25%"><span class="Libelle">Min : 
	    <input type="text" name="min<?php echo $cp;?>" value="" size="6" maxlength="20" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	  </span></td>
	  <td width="25%"><span class="Libelle">Max : 
	    <input type="text" name="max<?php echo $cp;?>" value="" size="6" maxlength="20" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	  </span></td>
	</tr>
	<?php 
	}
	}
	else
	{
	?>
	<tr>	 
	  <td colspan="3" width="25%"><span class="Libelle">1&egrave;re Ann&eacute;e </span></td>
	  <td width="25%"><span class="Libelle">Min : 
	    <input type="text" name="min1" value="" size="6" maxlength="20" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	  </span></td>
	  <td width="25%"><span class="Libelle">Max : 
	    <input type="text" name="max1" value="" size="6" maxlength="20" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	  </span></td>
	</tr>
	<?php 
	}
	?>
	  </table></td></tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	<table>
	<tr>
	<td><input type="submit" name="valider" value="Valider"/></td>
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