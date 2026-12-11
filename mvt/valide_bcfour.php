<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
$mag=4671;

$chercher=0;
if(isset($_POST['chercher']))
{
	$cod=$_POST['code1'];
	$exebcn=$_POST['exebcn'];
	$resbc="select count(*) from bcfe where bcfcod=".$cod." and bcfexe=".$exebcn;
	$curbc= odbc_exec($cnx,$resbc);
	$nbbc = odbc_result($curbc,1);
	if($nbbc==0)
	{
		$chercher=0;
		?>
		<script language="javascript">
			alert ('BCFourniture inexistant');
		</script>
		<?php
	}
	else
	{
		$chercher=1;
		$resbc1="select * from bcfe where bcfcod=".$cod." and bcfexe=".$exebcn;
		$curbc1= odbc_exec($cnx,$resbc1);
		$srvdem=odbc_result($curbc1,9);
		$datebc=odbc_result($curbc1,4);
		$etatbc=odbc_result($curbc1,6);

		if($etatbc == 9)
		{
			$chercher=0;
			?>
			<script language="javascript">
				alert ('BCFourniture dejas livr&eacute;');
			</script>
			<?php
		}
		else
		{
			$chercher=1;
			$resbc2="select count(*) from bcfd where bcfcod=".$cod." and bcfexe=".$exebcn;
			$curbc2= odbc_exec($cnx,$resbc2);
			$nbar=odbc_result($curbc2,1);
			//echo $nbar;
		}
	}
}
?>
<head>
<title>Validation Bon Consommation Fourniture</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'valide_bcfour.php';
}
function JSRetour() { 
window.location='ges_bcfour.php';
}
</script>
</head>
<?php
if(isset($_POST['entete']))
{
	//initialiser le nombre des articles
	//mise à jour de l'entete
	$cod=$_POST['code1'];
	$exebcn=$_POST['exebcn'];
	$nba=$_POST['nbar'];
	$reqbce1="select * from bcfe where BCFCOD=".$cod." and BCFexe=".$exebcn;
	$curbce1=odbc_exec($cnx,$reqbce1);
	$codoper=odbc_result($curbce1,10);
	$exeoper=odbc_result($curbce1,11);
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc;
	else
	{
		$selectopr1="select * from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}

		for ($j=1 ; $j<=$nba ;$j++)
		{
			$codart=$_POST['codart'.$j];
			$qteliv1=$_POST['qteliv'.$j];
			if(empty($_POST['qteliv'.$j])) $qteliv1=0;
	//mise à BCFD			
			$reqmodif="update bcfd set BCFQLIV=".$qteliv1.", ETBONCOD=09 where BCFEXE = ".$exebcn." and BCFCOD=".$cod." and artcod =".$codart;
			$curmodif= odbc_exec($cnx,$reqmodif);
	// la mise à jour du stock du magasin :
		$reqstkart="select * from stk where artcod=".$codart ." and magcod=".$mag." and stkexe=".$_SESSION['exe'];
		$curstkart= odbc_exec($cnx,$reqstkart);
		$stkcons=odbc_result($curstkart,7);
		$stkact=odbc_result($curstkart,8);
		$stkcons=$stkcons+$qteliv1;
		$stkact=$stkact-$qteliv1;
			$req_stk="update stk  set STKSORT = ".$stkcons.", STKACT=".$stkact." where artcod=".$codart ." and magcod=".$mag." and stkexe=".$_SESSION['exe'];
			$res_stk= odbc_exec($cnx,$req_stk);
		}
		$reqint="update bcfe set ETBONCOD=09 where BCFCOD=".$cod." and  BCFEXE=".$exebcn;
		$curint=odbc_exec($cnx,$reqint);
		// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
		if($nbopr==0)
		$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'bcf' , '".$login."' , 'm' , ".$exeoper.")";
		else 
		$reqopr="update operat set  opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		$curoper= odbc_exec($cnx,$reqopr);
		?>
			<script language="javascript">
			//window.location='ges_bcfour.php';
			</script>
	<?php
	}	
	
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Livraison  de Bon de Consommation Fourniture de bureau (BCFour)</p></div><br></td></tr>
</table>

<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table align="center" width="98%">	
 <?php
	if($chercher==1)
	{
	?>
<tr>
	<td width="25%"><span class="Libelle"> Num BCF: </span></td>
	<td width="25%"><input type="text" name="code" value="<?php echo $cod;?>" maxlength="8" size="10" disabled="disabled"/><input type="hidden" name="code1" value="<?php echo $cod;?>"/></td>
	<td width="25%"><span class="Libelle">Exercice :</span></td>
	<td width="25%"><input type="text" name="exebcn1" size="10" value="<?php echo $exebcn;?>" disabled="disabled" /><input type="hidden" name="exebcn" value="<?php echo $exebcn;?>"/></td>
</tr>
	<?php
	}
	else
	{
	?>
<tr>
	<td width="25%"><span class="Libelle"> Num BCF:</span></td>
	<td width="25%"><input type="text" name="code1" value=""  maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" /></td>
	<td width="25%"><span class="Libelle">Exercice :</span></td>
	<td width="25%"><input type="text" name="exebcn" size="10" value="" maxlength="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" /></td>
</tr>
<tr><td align="center" width="100%" colspan="4">
<table align="center" width="50%">
	<tr align="center">
		<td><input type="submit" name="chercher" value="Chercher"/></td>
		<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
		<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
</table>
</td></tr>
	<?php } ?>
</table>
</fieldset>
</td></tr>
</table>
	<?php
if($chercher==1)
{
?>
<table width="70%" align="center">
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
	<td width="4%"><span class="Libelle"> N&deg;</span></td> 
	<td width="10%" align="center"><span class="Libelle"> Code</span></td>
	<td width="45%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="3%" align="center"><span class="Libelle">U.D</span></td>
	<td width="3%" align="center"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
	<td width="8%" align="center"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>
<input type="hidden" name="nbar" value="<?php echo $nbar;?>"/>
</tr>
<?php
$reqdet="select * from bcfd where bcfcod=".$cod." and bcfexe=".$exebcn." order by BCFSEQ";
$curdet= odbc_exec($cnx,$reqdet);
while(odbc_fetch_row($curdet)!=NULL)
{
$artcod =odbc_result($curdet,3);
$qtedem =(int)odbc_result($curdet,5);
$artseq =odbc_result($curdet,4);
$udart =odbc_result($curdet,7);
$qteliv =(int)odbc_result($curdet,6);
$reqart="select * from art where artcod =".$artcod;
$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
$row_Recordsetart = odbc_fetch_row($curart);
$artlib = odbc_result($curart,24);

$requd="select * from UDIST where udcod=".$udart;
$curud= odbc_exec($cnx,$requd );
$n1 =odbc_result($curud,2);
$n2 =odbc_result($curud,4);
echo '<tr><td align="center">'.$artseq.'</td><td align="center">'.$artcod.'</td><td>'.$artlib.'</td><td align="center">';
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
 echo ' <input type="hidden" name="codart'.$artseq.'" value="'.$artcod.'"/>';
echo '</td><td align="right">'.$qtedem.'</td><td align="right"><input align="right" type="text" name="qteliv'.$artseq.'" value="0" maxlength="8" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td></tr>';
}
?>
</table></fieldset></td></tr>
<tr><td align="center">
	<table width="100%">
		<tr align="center">
			<td><input type="submit" name="entete" value="Valider"/></td>
			<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
	</table>
	</td></tr>
<?php } ?>
</table>
</td></tr></table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>