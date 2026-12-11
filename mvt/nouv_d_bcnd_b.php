<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebcn=$_REQUEST['exebcn'];
$code=$_REQUEST['code'];

if(isset($_GET['art']))
$artc=$_REQUEST['art'];
else $artc=0;

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
//  ********************
$reqentete="select * from bcneB where bcncod=".$code. " and bcnexe =".$exebcn;
$curentete= odbc_exec($cnx,$reqentete);
$row_Recordset1 = odbc_fetch_row($curentete);
if ( $row_Recordset1 != null ) 
{
	$codbcn =odbc_result($curentete,1);
	$exebcn =odbc_result($curentete,2);
	$mag =odbc_result($curentete,3);
	$date4620 =substr(odbc_result($curentete,4), 6, 2).'/'.substr(odbc_result($curentete,4), 4, 2).'/'.substr(odbc_result($curentete,4), 0, 4);
	$etat =odbc_result($curentete,5);
	$jou =odbc_result($curentete,6);
}
// nombre d'article 
	$reqnbart="select count(*) from bcndB where bcncod=".$code. " and bcnexe =".$exebcn;
	$curnbart=odbc_exec($cnx,$reqnbart);
	$nbart=odbc_result($curnbart,1);
//***************************************************************
// tester si l'article est stockable ou non ::
if($artc >0)
{
$req1="select count(*) from art where artcod=".$artc;
$cur1=odbc_exec($cnx,$req1);
$nbar=odbc_result($cur1,1);
//echo 'nb'.$nbar;
if ($nbar==0)
	{
	?>
	<script language="JavaScript">
	alert(" Code article erron&eacute; ");
	window.location ='nouv_d_bcnd_b.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
	</script>
	<?php 
	}
}
//***************************************************************
//         recherche si il a valider un article ::
//***************************************************************
if(isset($_POST['ajouter']))
{
	$ajoucod=$_POST['cod'];
	$ajouseq=$_POST['ajouseq'];
	$ajouprop=$_POST['ajouprop'];
	$ajouaff=$_POST['ajouaff'];
	//echo 'ajj'.$ajoucod;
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
		$reqselect='select * from bcnd where bcnexe = '.$exebcn.' and bcncod='.$code.' and artcod='.$ajoucod;
		$curselect= odbc_exec($cnx,$reqselect);
		$row_Recordselect = odbc_fetch_row($curselect);
		///////////////////////////////////////
		//////            il est possible de trouver le m&ecirc;me article plusieur fois 
		/////                 mais à differente affectation 
		if ( $row_Recordselect != null ) 
		{	
			?>
				<script language="javascript">
				alert ('Article d&eacute;jà saisi');
				window.location ='nouv_d_bcnd_b.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
				</script>
			<?php }
		else
		{
		//tester si l article existe dans le magasin
		$reqmag2="select count(*) from artmag where artcod =".$ajoucod." and magcod=".$mag;
		$curmag2= odbc_exec($cnx,$reqmag2);
		$nbmag2 =odbc_result($curmag2,1);
				//reference du constructeur
				$ref='';
				$reqref="select ref from refart where artcod =".$ajoucod." and construct=1";
				$curref= odbc_exec($cnx,$reqref );
				$row_Recordsetref = odbc_fetch_row($curref);
				if ( $row_Recordsetref != null ) 
				{
					$ref =substr(odbc_result($curref,1),0,39);
				}
				$reqajoua="select * from art where artcod =".$ajoucod;
//echo $reqajoua;
				$curajou= odbc_exec($cnx,$reqajoua);
				$row_Recordsetajou = odbc_fetch_row($curajou);
				if ( $row_Recordsetajou != null ) 
				{	
					$artdl= odbc_result($curajou,11);
					$artds= odbc_result($curajou,12);
					$artss= odbc_result($curajou,5);
					$artud= odbc_result($curajou,6);
					$artcmoy= odbc_result($curajou,29);
					$encour=0;
					$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
					$qtecalc = round($qtecalc1,0);
					
					if($ajouprop==0) $ajouprop=$qtecalc;
//---affecation analytique -----------
					if ($ajouaff!="")
					{
					$affanal="   BUS";
					$ajouaff1="   ".$ajouaff;
					}
					else
					{
					$affanal="   SRV";
					$ajouaff1=$srv;
					}
//------------------------------------
//--D-verification du num du bus 
	$req_ts1="select * from PRCL where PRCETAT= 1 and PRCBUS='".$ajouaff."'";
echo $req_ts1;
	$res_ts1= odbc_exec($cnx,$req_ts1);
	if (odbc_fetch_row($res_ts1)== null )
{				?>
					<script language="javascript">
					alert ('PAS DE BUS AVEC CE NUMERO');
					</script>
				<?php 
}
	else
{
					$req3="insert into bcndB values( ".$code." , ".$exebcn." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , 0 , ".$artud." , '".$affanal."' , '".$ajouaff1."' , 1 , '".$ref."' )";
//					echo $req3;	
					$cur3= odbc_exec($cnx,$req3);
}
//--F-verification du num du bus 
				}
				else 
				{
				?>
					<script language="javascript">
					alert ('Code article invalide');
					window.location ='nouv_d_bcnd_b.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
					</script>
				<?php 
				}
	?>
	<script language="javascript">
		window.location ='nouv_d_bcnd_b.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
	</script>
	<?php 
}
}
}	
?>
<head>
<title>Ajout Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
var cod=document.ajout.code.value;
var exe=document.ajout.exeb.value; 
window.location = 'nouv_d_bcnd_b.php?code='+cod+'&exebcn='+exe;
}
function SupprimerArt(code,exe,art) { 
resultat = confirm('Voulez-vous vraiment supprimer cet article du BCN ?');
	if(resultat==1)
		{
		window.location = 'supp_bcn_art4620.php?code='+code+'&exebcn='+exe+'&artcod='+art;
		}
	else
		{
		alert('Suppression annul&eacute;e !');
		}
}
function JSArt() { 
var cod=document.ajout.code.value;
var exe=document.ajout.exe.value; 
var art=document.ajout.cod.value; 
window.location = 'nouv_d_bcnd_b.php?code='+cod+'&exebcn='+exe+'&art='+art;
}
function JSRetour() { 
window.location='nouv_d_bcn_b.php';
}
</script>
</head>

<?php
 if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
//$typdap=$_POST['typdap'];
$jou=$_POST['jou'];
$codop=$_POST['codop'];
$mag=$_POST['mag'];
	?>
	<script language="javascript">
	window.location ='ges_bcn4620.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
	</script>
	<?php 
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Cr&eacute;ation de Bon de Consommation Normale (BCN) D&eacute;tail / BUS</div></td></tr>
</table>
<br>
<table width="90%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
	<table width="98%" align="center">	
		<tr>
			<td width="20%"><span class="Libelle"> Num BCN: </span><input type="hidden" name="code" value="<?php echo $codbcn;?>"/>
			<input type="hidden" name="exeb" value="<?php echo $exebcn;?>"/></td>
			<td width="20%">
			<input type="text" name="code1" value="<?php echo $codbcn;?>" disabled="disabled" size="10"/></td>
			<td width="20%">&nbsp;</td>
			<td width="20%"><span class="Libelle">Date :</span></td>
			<td width="20%"><input type="text" name="datea" value="<?php echo $date4620; ?>" size="10" disabled="disabled"/></td>
		</tr>
		<tr>
			<td><span class="Libelle">Journal BCN:</span></td>
			<td><select name="jou" disabled="disabled"/>
			<option value="<?php echo $jou;?>"><?php echo $jou;?></option>
			</td>
			<td>&nbsp;</td>
			<td><span class="Libelle">Exercice :</span></td>
			<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
		</tr>
		<tr>
			<td><span class="Libelle">Service Demandeur :</span></td>
			<td><input type="text" name="srv" value="<?php echo $srv;?>" disabled="disabled" size="10"/></td>
			<td>&nbsp;</td>
			<td><span class="Libelle">Magasin expediteur :</span></td>
			<td><select name="exp" disabled="disabled"/>
			<option value="<?php echo $mag;?>"> <?php echo $mag;?></option>
			</td>
		</tr>
	</table>
</fieldset>
	</td></tr></table>
<br>
	<?php 
	if($nbart>0)
	{
	?>
<table width="100%">
	<tr><td>
	<fieldset>
	<legend>Detail : </legend>
	<table border="1" cellpadding="0" cellspacing="0" width="100%">
	<tr align="center">
		<td width="02%" rowspan="2">&nbsp;</td>
		<td width="03%" rowspan="2"><span class="Libelle"> N&deg;</span></td> 
		<td width="08%" rowspan="2"><span class="Libelle"> Code</span></td>
		<td width="18%" rowspan="2"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
		<td width="25%" rowspan="2"><span class="Libelle"> D&eacute;signation</span></td>
		<td width="04%" rowspan="2"><span class="Libelle">U.D</span></td>
		<td width="05%" rowspan="2"><span class="Libelle">Qt&eacute; Dem </span></td>
		<td align="center"><span class="Libelle">Affectation Analytique </span></td>
	</tr>
	<tr>
		<td align="center" width="15%"><span class="Libelle">Aff Code </span></td>
	</tr>
	<input type="hidden" name="nbart" value="<?php echo $nbart;?>"/>
	<?php 
	$seq=1;
	$const=array();
	$reqdet="select * from bcndB where bcncod=".$code. " and bcnexe =".$exebcn." order by BCNSEQ";
	$curdet=odbc_exec($cnx,$reqdet);
	while (odbc_fetch_row($curdet))
	{
		$artcod = odbc_result($curdet,3);
		$udart = odbc_result($curdet,7);
		$qtedem = odbc_result($curdet,5);
		$qtedem1= ($qtedem);
		$seqart = odbc_result($curdet,4);
		$refart= odbc_result($curdet,11);
		$aff_a= trim(odbc_result($curdet,8));
		$aff_c= trim(odbc_result($curdet,9));
		//$refart= odbc_result($cur2,8);
		$reqart='';
		$reqart="select * from art where artcod =".$artcod;
		$curart= odbc_exec($cnx,$reqart );
		//echo $reqart;
		$row_Recordsetart = odbc_fetch_row($curart);
		if ( $row_Recordsetart != null ) 
		{
			$artlib = odbc_result($curart,24);
			$artdl= odbc_result($curart,11);
			$artds= odbc_result($curart,12);
			$artss= odbc_result($curart,5);
			$artsa= odbc_result($curart,4);
			$artcmoy= odbc_result($curart,29);
		}
//		$update="update bcndB set BCNSEQ =".$seq." where bcncod=".$code. " and bcnexe =".$exebcn." and artcod =".$artcod;
//		$curupdate= odbc_exec($cnx,$update );
		//liste de references de l article 
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//echo $const[1][1];
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =trim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$exebcn.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';;
	}
	echo '</table></td><td width="30%">'.$artlib.'</td><td>';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if ($udart==01) echo $n1;
 	else echo $n1.'-'.$n2;
	}
echo '</td><td>'.$qtedem1.'</td>';
echo '<input type="hidden" name="qtedem'.$seq.'" value="'.$qtedem1.'"/>';
echo '<td  align="center">'.$aff_a.' '.$aff_c.'</td>';
//echo '<input type="text" name="affcod'.$seq.'" value="'.$affcod.'" maxlength="4" size="4" />';
echo '</tr>';
$seq +=1;
	}
	?>
</table>
	</fieldset></td></tr></table><br>	
	<?php 
	}
	if($nbart<10)
	{
	$seq=$nbart+1;
	?>
	<tr><td><fieldset>
	<legend>Ajout ART : </legend>
	<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
	<tr>
	<td width="17"><?php echo $seq; ?></td>
	<td width="15%"><span class="Libelle"> Article : </span></td>
	<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
	<?php 
	if ($artc>0)
	{
	?>
	<td width="65"><input type="text" name="cod" value="<?php echo $artc;?>" maxlength="8" size="10" onChange="Javascript:JSArt();" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<?php 
	}
	else
	{
	?>
	<td width="20%"><input type="text" name="cod" value="" maxlength="8" size="10" onChange="Javascript:JSArt();" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<?php
	}
	?>
	<td width="15%"><span class="Libelle"> Qt&eacute; Dem: </span></td>
	<td width="20%"><input type="text" name="ajouprop" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td width="20%"> <span class="Libelle">Affectation:</span></td>
	<td width="20%"><input type="text" name="ajouaff" value="" maxlength="4" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td width="5%"><input type="submit" name="ajouter" value="Ajouter"/></td>
	<td width="10%"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<?php 
	}
	?>
	<tr><td align="center">
	<table width="100%">
	<tr align="center"> 
	<td><input type="button" name="entete" value="Terminer" onClick="Javascript:JSRetour();"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<br><table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>