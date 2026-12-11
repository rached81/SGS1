<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$exe1=$_SESSION['exe'];
$exe2=$_SESSION['exe']-1;
$exe3=$_SESSION['exe']-2;
$exebti=$_REQUEST['exebti'];
$code=$_REQUEST['code'];
$req="select * from btie where btiexe = ".$exebti." and bticod=".$code;
$curbti= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curbti);
if ( $row_Recordset1 != null ) 
{
	
$codbti =odbc_result($curbti,1);
$exebti =odbc_result($curbti,2);
//$tachcod =odbc_result($curbti,3);
//$etbcod =odbc_result($curbti,4);
$joucod =odbc_result($curbti,10);
$btidate =odbc_result($curbti,3);
$srv =odbc_result($curbti,8);
$magdem =odbc_result($curbti,6);
$magexp =odbc_result($curbti,7);
$a=substr($btidate,0,4);
$m=substr($btidate,4,2);
$j=substr($btidate,6,2);
}

?>
<head>
<title>BTI detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() {
window.location='ges_bti.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce BTI ?');
 if(resultat==1)
 {
  window.location='supp_bti.php?code='+code+'&exebti='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article du BTI ?');
 if(resultat==1)
 {
  window.location='supp_bti_art1.php?code='+code+'&exebti='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'nouv_btid.php?code='+cod+'&exebti='+exe;
}
</script>
</head>
<body background="../images/sigle.gif">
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
	$reqselect='select * from btid where btiexe = '.$exebti.' and bticod='.$code.' and artcod='.$ajoucod;
	$curselect= odbc_exec($cnx,$reqselect);
	$row_Recordselect = odbc_fetch_row($curselect);
	if ( $row_Recordselect != null ) 
	{	
		?>
			<script language="javascript">
				alert ('Article d&eacute;jà saisi');
			</script>
		<?php }
	else
	{
	//tester si l article existe dans le magasin
	$reqmag2="select count(*) from artmag where artcod =".$ajoucod." and magcod=".$magexp;
	$curmag2= odbc_exec($cnx,$reqmag2);
	$nbmag2 =odbc_result($curmag2,1);
	
	if($nbmag2==0)
	{
		?>
		<script language="javascript">
			alert ('Article inexistant dans le magasin<?php echo $magexp;?>');
		</script>
		<?php 
	}
	else
	{
		/*---------------------------------------------------------------------------------------
		-----           Si l'article est en rupture de stock  on ne peut pas l'ajouter    -------
		*///-------------------------------------------------------------------------------------
		
/*		$reqstk="select STKACT from stk where artcod=".$ajoucod." and STKEXE=".$_SESSION['exe']." and MAGCOD=".$magexp;
		$curstk= odbc_exec($cnx,$reqstk);
		$stkmag= odbc_result($curstk,1);
		if($stkmag==0)
		{*/
		?>
		
		<script language="javascript">
	//		alert ('Article en rupture de stock dans le magasin<?php echo $magexp;?>');
		</script>
		
		<?php 
/*		}
		else
		{*/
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
				$req3="insert into btid values( ".$code." , ".$exebti." , ".$ajouseq." , ".$ajoucod." , ".$ajouprop." , 0 ,0 , 1 , ".$artud." , '".$ref."' , '' )";
				//echo $req3;	
				$cur3= odbc_exec($cnx,$req3);
				//}
			}
			else 
			{
			?>
				<script language="javascript">
					alert ('Code article invalide');
				</script>
			<?php 
			}
//		}
	}
   }
}
}// validation  !!
//**********************************************************************************
if(isset($_POST['valider']))
{

$nbart=$_POST['nbart'];
if($nbart==0)
{
?>
	<script language="javascript">
	alert('ajouter un article au moins');
	window.location ='nouv_btid.php?code='+<?php echo $code;?>+'&exebti='+<?php echo $exebti;?>
	</script>
	<?php 
}
else
{
	for ($j=1 ; $j<=$nbart ;$j++)
	{
		$codart=$_POST['codart'.$j];
		$obs=$_POST['obs'.$j];
		$qtecom=$_POST['qtecom'.$j];
		if(empty($_POST['qtecom'.$j])) $qtecom=0;
				
		
		
		$reqmodif2="update btid  set BTIQDEM=".$qtecom.", BTIQLIV=".$qtecom.", BTIQREC=".$qtecom." , artnote='".$obs."' where btiexe = ".$exebti." and bticod=".$code." and artcod =".$codart;
		//echo 'reqmodif2'.$reqmodif2;
		$curmodif2= odbc_exec($cnx,$reqmodif2);
	}

	?>
	<script language="javascript">
		window.location ='ges_bti.php?';
	</script>
	<?php 
	}
}
//**********************************************************************************

$reqnbr='select count(*) from btid where btiexe = '.$exebti.' and bticod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>

<form name="maj" action="" method="post">

<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Detail de Demande de Transfert Inter Magasin (B.T.I)</p></div><br></td></tr>
</table>
<!--<tr><td>-->

<table width="80%" align="center">
  <tr>
    <td rowspan="4"><fieldset>
      <legend>Ent&ecirc;te : </legend>
      <table align="center" width="98%">
        <tr>
          <td width="25%"><span class="Libelle"> Num BTI : </span></td>
          <td width="25%"><input type="text" name="code1" value="<?php echo $codbti;?>" disabled="disabled" size="10"/>
		  <input type="hidden" name="code" value="<?php echo $codbti;?>"/></td>
          
          <input type="hidden" name="exe" value="<?php echo $exebti;?>"/>
          <td width="25%"><span class="Libelle">Exercice : </span></td>
          <td width="25%"><input type="text" value="<?php echo $exebti?>" name="exe1" disabled="disabled" size="10"/>
              <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
        </tr>
        <tr>
          <td><span class="Libelle">Journal BTI:</span></td>
          <td><select name="jou1" disabled="disabled"/>
          
            <option value="" selected="selected"><?php echo $joucod;?></option>
            </td>
          <td><span class="Libelle">Date :</span></td>
          <td><input type="text" name="dateapp1" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
        </tr>
        <tr>
          <td><span class="Libelle">Magasin demandeur:</span></td>
          <td><select name="magdem" disabled="disabled"/>
          
            <option value="<?php echo $magdem;?>"><?php echo $magdem;?></option></td>
          <td><span class="Libelle">Magasin expediteur:</span></td>
          <td><select name="magexp" disabled="disabled"/>
          
              <option value="<?php echo $magexp;?>"><?php echo $magexp;?></option></td>
        </tr>
        
        <tr>
          <td><span class="Libelle">Service  demandeur:</span></td>
          <td><select name="select" disabled="disabled"/>
          
            <option value="<?php echo $srv;?>"><?php echo $srv;?></option></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
      </table>
    </fieldset></td>
    <td>&nbsp;<input type="hidden" name="nbart" value="<?php echo $nb;?>"/></td>
  <tr>
    <?php if($nb>0)
	{
	?>
    <td align="center"><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank">Imprimer</a></td>
    <?php }
	else
	{
	?>
    <td align="center">Imprimer</td>
    <?php }
	?>
  <tr>
    <?php if($nb>0)
	{
	?>
    <td align="center"><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
    <?php }
	else
	{
	?>
    <td align="center"><img src="../images/imprimante.gif" height="15"/></td>
    <?php }
	?>
  </tr>
</table>
</td>
</tr></table>

<table width="100%" align="center">
<?php $seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail :</legend>
<table cellpadding="0" cellspacing="0" width="100%" border="1">
	<tr align="center">
		<td width="2%">&nbsp;</td>
		<td width="4%"><span class="Libelle">N&deg;</span></td> 
		<td width="10%"><span class="Libelle">Code</span></td>
		<td width="20%"><span class="Libelle">R&eacute;f&eacute;rence</span></td><td width="34%" align="center"><span class="Libelle">D&eacute;signation</span></td>
		<td width="3%"><span class="Libelle">U.D</span></td>
		<td width="3%"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
		<td width="10%"><span class="Libelle">Observation</span></td>
	</tr>
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$req2='select * from btid where btiexe = '.$exebti.' and bticod='.$code.' order by BTISEQ';
$cur2= odbc_exec($cnx,$req2);
//echo $req2;
$const=array();
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,4);
	$udart = odbc_result($cur2,9);
	$qtedem = odbc_result($cur2,5);
	$qtedem1=(int) ($qtedem);
	$seqart = odbc_result($cur2,3);
	$obs= odbc_result($cur2,11);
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
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = odbc_result($curstk,1);	
	//*************************************************
	//calcule de qte calcul&eacute;e par le système : q = ((DL+DS)/30)*Consom - Qte en cours
	//consom = (SS/DS)*30
	// la consommation est en mois mais le delais est en jours !!!!!
	/////$consom=($artss/$artds)*30;
	//echo $consom;
	$encour=0;
	$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
	$qtecalc = round($qtecalc1,0);
	$update='update btid set BTISEQ ='.$seq.' where btiexe = '.$exebti.' and bticod='.$code.' and artcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	//$name="codart".$seq;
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
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$exebti.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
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
echo '<input type="hidden" name="qtecom'.$seq.'" value="'.$qtedem1.'"/>';
echo '<td><input type="text" name="obs'.$seq.'" value="'.$obs.'" maxlength="40"/></td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php } ?>

<?php 
if ($seq <13)
{
?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="60%">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="15%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="65"><input type="text" name="ajoucod" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="5%">&nbsp;</td>
<td width="15%"><span class="Libelle"> Qt&eacute; prop: </span></td>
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
<table align="center" width="60%">
<tr align="center">
	<td><input type="submit" name="valider" value="Valider" /></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	<td><input type="button" name="supprimer" value="Supprimer BTI" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exebti;?>);"/></td>
</tr>
</table>
</td></tr>
</table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>