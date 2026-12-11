<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebcn= $_SESSION['exe'];

if((empty($_REQUEST['code']))||(empty($_REQUEST['exebcn'])))
{
	$cod=0;
	$exebcn= $_SESSION['exe'];
	$verif=0;
}
else
{
	$cod=$_REQUEST['code'];
	$exebcn=$_REQUEST['exebcn'];
	$verif=1;
}
$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
$mag=4671;
// si bcf existant 
if($verif==1)
{
$reqnb="select count(*) from bcfd where BCFCOD=".$cod." and BCFexe=".$exebcn;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);
}
else
$nb=0;

$seq=$nb+1;
//echo $dateacc;
//if ($_SESSION['exe'] != $exeacc)
//{
?>
<head>
<title>Ajout BC Fourniture</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_bcfour.php';
}
function JSRetour() { 
window.location='ges_bcfour.php';
}
function JSValider() { 
window.location='ges_bcfour.php';
}
function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de ce bon de consommation ?');
 if(resultat==1)
 {
  window.location='supp_bcfour_art.php?code='+code+'&exebcn='+exe+'&art='+art;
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
	$jou=$_POST['jou'];
	$ajoucod=$_POST['ajoucod'];
	$ajouseq=$_POST['ajouseq'];
	$ajouprop=$_POST['ajouprop'];


//------
$datea=$_POST['datea'];
//echo $datea;
$datefact=substr($datea,6,4).substr($datea,3,2).substr($datea,0,2);
//echo $datefact;

	$srv=$_POST['srv'];
//------	
	if(empty($_POST['ajouprop'])) $ajouprop=0;
	if ($nb==0)
	{
	$cod=$_POST['code'];

	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'bcfe' , '".$login."' , 'a' , ".$_SESSION['exe'].")";
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te 
//	$req1="insert into bcfe values (".$cod." , ".$_SESSION['exe']." , ".$mag.", '".$dateacc1."' , '' , 1 , '".$jou."' , ".$_SESSION['exe']." , ".$srv.", ".$codop." , ".$_SESSION['exe'].")";
	$req1="insert into bcfe values (".$cod." , ".$_SESSION['exe']." , ".$mag.", '".$datefact."' , '' , 1 , '".$jou."' , ".$_SESSION['exe']." , ".$srv.", ".$codop." , ".$_SESSION['exe'].")";
	//echo $req1;
	$cur1= odbc_exec($cnx,$req1 );
	}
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
		$reqselect='select count(*) from bcfd where BCFexe = '.$_SESSION['exe'].' and BCFCOD='.$cod.' and artcod='.$ajoucod;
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
					alert ('Article inexistant dans le magasin <?php echo $mag;?>');
				</script>
				<?php 
			}
			else
			{
				//echo 'seq'.$ajoutseq;
				$reqajoua="select * from art where artcod =".$ajoucod;
				$curajou= odbc_exec($cnx,$reqajoua);
				$row_Recordsetajou = odbc_fetch_row($curajou);
				$artud= odbc_result($curajou,6);
				$req3="insert into bcfd values( ".$cod." , ".$_SESSION['exe']." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , 0 ,  ".$artud." , 1 )";
						//echo $req3;	
				$cur3= odbc_exec($cnx,$req3);
				?>
				<script language="javascript">
					window.location ='nouv_bcfour.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $_SESSION['exe'];?>;
				</script>
				<?php
			}
		}
	}
}

?>
<body  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Cr&eacute;ation de Bon de Consommation Fourniture de bureau (BCFour)</p></div><br></td></tr>
</table>
<!--<tr><td>-->
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table align="center" width="98%">	
	<tr>
		<td width="25%"><span class="Libelle"> Num BCN: </span></td>
		<td width="25%">
<?php 
	if ($verif==0)
	{
		$req="select max(bcfcod) from bcfe where bcfexe = ".$exebcn;
		$curcod= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($curcod);
		if ( $row_Recordset1 != null ) 
		{
			$cod =odbc_result($curcod,1);
		}
		$cod=$cod+1;
	}
?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/></td>
		<td width="25%"><span class="Libelle">Date :</span></td>
		<td width="25%"><input type="text" name="datea" value="" size="10"/>
	      <a href="#" onClick=" window.open('../calandre/pop.php?frm=ajout&ch=datea','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
	</tr>
	<tr>
		<td><span class="Libelle">Journal BCN:</span></td>
		<td><select name="jou">
			  <option value="fourni2011">fourni2011</option>
		  </select></td>
		<td><span class="Libelle">Exercice :</span></td>
		<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
		<td><span class="Libelle">Service Demandeur :</span></td>
	<!--<td><input type="text" name="srv1" value="<?php // echo $srv;?>" disabled="disabled" size="10"/></td>-->
		<td><select name="srv"/>
			<?php $reqsrv="select * from sutil";
			$cursrv= odbc_exec($cnx,$reqsrv );
			while (odbc_fetch_row($cursrv))     
			{
			$codsrv =odbc_result($cursrv,1);
			$nomsrv =odbc_result($cursrv,2);
			echo '<option value="'.$codsrv.'">'.$codsrv.' - '.$nomsrv.'</option>';
			}	
			?>
		</td>
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp">
        <option value="4671">4671 - Bab Saadoun</option>
		</select>
        </td>
	</tr>
	</table>
	</fieldset>
	</td>
	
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
	?>
	
	<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
	<tr align="center">
		<td width="2%">&nbsp;</td>
		<td width="4%"><span class="Libelle"> N&deg;</span></td> 
		<td width="10%"><span class="Libelle"> Code</span></td>
		<td width="45%"><span class="Libelle"> D&eacute;signation</span></td>
		<td width="3%"><span class="Libelle">U.D</span></td>
		<td width="3%"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
		<td width="8%"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>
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
echo '</td><td>'.$qtedem.'</td><td>'.$qteliv.'</td></tr>';
}

?>
</table></fieldset></td></tr>
<?php
}
?>
	<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="15%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="65"><input type="text" name="ajoucod" value="" maxlength="8" size="10"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="5%"><a href="#" onClick="window.open('rech_art_bcf.php?frm=ajout&ch=cod','calendrier','width=700,height=350,scrollbars=1').focus();" ><img src="../images/louppe.gif" alt="Recherche" width="25" height="21"/></a></td>
<td width="15%"><span class="Libelle"> Qt&eacute; Dem: </span></td>
<td width="32"><input type="text" name="ajouprop" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="58"><input type="submit" name="ajouter" value="Ajouter"/></td>
<td width="94"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
	<tr><td align="center">
	<table width="50%">
	<tr align="center">
<?php if($nb>0) {?>
	   <td><input type="button" name="valider" value="valider" onClick="Javascript:JSValider();"/></td>
<?php } ?>
	   <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>