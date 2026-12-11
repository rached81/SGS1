<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_REQUEST['code'];
$exebcn=$_REQUEST['exebcn'];

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
$mag=4671;

$reqnb="select count(*) from bcfd where BCFCOD=".$cod." and BCFexe=".$exebcn;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);
$seq=$nb+1;

$reqbce="select * from bcfe where BCFCOD=".$cod." and BCFexe=".$exebcn;
$curbce=odbc_exec($cnx,$reqbce);
$datebc=odbc_result($curbce,4);
$service=odbc_result($curbce,9);
$codoper=odbc_result($curbce,10);
$exeoper=odbc_result($curbce,11);
$datefact=substr($datebc,6,2).'/'.substr($datebc,4,2).'/'.substr($datebc,0,4);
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
?>

<head>
<title>MAJ Bcn</title>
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
function JSAnnuler(code,exe) { 
window.location = 'maj_bcfour.php?code='+code+'&exebcn='+exe;
}

function JSRetour() { 
window.location='ges_bcfour.php';
}

function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de ce bon de consommation ?');
 if(resultat==1)
 {
  window.location='supp_bcfour_art1.php?code='+code+'&exebcn='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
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
		$reqselect='select count(*) from bcfd where BCFexe = '.$exebcn.' and BCFCOD='.$cod.' and artcod='.$ajoucod;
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
				$req3="insert into bcfd values( ".$cod." , ".$exebcn." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , 0 ,  ".$artud." , 1 )";
						//echo $req3;	
				$cur3= odbc_exec($cnx,$req3);
				?>
				<script language="javascript">
				window.location ='maj_bcfour.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
				</script>
				<?php
			}
		}
	}
}


if(isset($_POST['entete']))
{
	
	 //initialiser le nombre des articles
	if($nb==0)
	{
	?>
		<script language="javascript">
		alert('ajouter un article au moins');
		window.location ='maj_bcfour.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>
		</script>
		<?php 
	}
	else
	{
		for ($j=1 ; $j<=$nb ;$j++)
		{
			$codart=$_POST['codart'.$j];
			$qtdem1=$_POST['qtedem'.$j];
			if(empty($_POST['qtedem'.$j])) $qtdem1=0;
			
			$reqmodif="update bcfd  set BCFQDEM=".$qtdem1."  where BCFEXE = ".$exebcn." and BCFCOD=".$cod." and artcod =".$codart;
			//echo $reqmodif;
			$curmodif= odbc_exec($cnx,$reqmodif);
		}
		// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
		if($nbopr==0)
		$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'bcf' , '".$login."' , 'm' , ".$exeoper.")";
		else 
		$reqopr="update operat set  opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		//echo "iii";
		$curoper= odbc_exec($cnx,$reqopr);
		?>
			<script language="javascript">
			window.location='maj_bcfour.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
			</script>
	<?php }
	}	
	
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise &agrave; jour  de Bon de Consommation Fourniture de bureau (BCFour) </p>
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
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $datefact; ?>" size="10" /></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou"/>
	    
          <option value="fourni2010">fourni2010</option>
		  
        </td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv1" value="<?php echo $service;?>"  size="10"/></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp"/>
	  
        <option value="4671">4671 - Bab Saadoun </option>
        </td>
	</tr>
	</table>
	</fieldset>
	</td>
	<td>&nbsp;</td>
	
	 <?php if($nb>0)
	{
	?>
	  <td><div align="center"><a href="edite_bcfour.php?code=<?php echo $cod;?>&exebcn=<?php echo $exebcn;?>" target="_blank">Imprimer</a></div></td>
	  <?php }
	else
	{
	?>
	 <td><div align="center">Imprimer</div></td>
	 <?php 
	 }
	?>
	</tr>
	<?php
	if($nb>0)
	{
	//echo 'nb'.$nb;
	?>
	
	<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="2%">&nbsp;</td>
<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="45%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>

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
echo '<tr><td><a href="Javascript:SupprimerArt('.$cod.','.$exebcn.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$artseq.'</td><td>'.$artcod.'</td><td>'.$artlib.'</td><td>';
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
 echo ' <input type="hidden" name="codart'.$artseq.'" value="'.$artcod.'"/>';
echo '</td><td><input type="text" name="qtedem'.$artseq.'" align="right"  value="'.$qtedem.'" maxlength="8" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td><td>'.$qteliv.'</td></tr>';

}


?>
</table></fieldset></td></tr>
<?php
}
if($nb<=10)
{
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
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler(<?php echo $cod;?>,<?php echo $exebcn;?>);"/></td>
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

