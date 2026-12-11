<?php //session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
//$exebc=date("Y");
$code=$_REQUEST['code'];
$exebe=$_REQUEST['exebe'];
$reqbee="select * from beetre where becod=".$code." and beexe=".$exebe;
$curbee= odbc_exec($cnx,$reqbee);
$becod=odbc_result($curbee,1);
$beexe=odbc_result($curbee,2);
$bccod=odbc_result($curbee,3);
$bcexe=odbc_result($curbee,4);

/*$beetat=odbc_result($curbee,5);
$bedate1=odbc_result($curbee,6);
$bedate=substr(odbc_result($curbee,6),6,2).'/'.substr(odbc_result($curbee,6),4,2).'/'.substr(odbc_result($curbee,6),0,4);
$bedaterec=substr(odbc_result($curbee,7),6,2).'/'.substr(odbc_result($curbee,7),4,2).'/'.substr(odbc_result($curbee,7),0,4);
$typachat=odbc_result($curbee,9);
$fass=odbc_result($curbee,10);
$ftr=odbc_result($curbee,11);
$fdou=odbc_result($curbee,12);
$flta=odbc_result($curbee,13);*/
$ftransit=odbc_result($curbee,14);
$fdivers=odbc_result($curbee,15);
$totfrais_a=odbc_result($curbee,16);
$numbl=odbc_result($curbee,17);
$datebl=substr(odbc_result($curbee,18),6,2).'/'.substr(odbc_result($curbee,18),4,2).'/'.substr(odbc_result($curbee,18),0,4);
$numfact=odbc_result($curbee,19);
$datefact=substr(odbc_result($curbee,20),6,2).'/'.substr(odbc_result($curbee,20),4,2).'/'.substr(odbc_result($curbee,20),0,4);
$datefact1=odbc_result($curbee,20);
$opecod=odbc_result($curbee,21);
$opeexe=odbc_result($curbee,22);
/*$mag=odbc_result($curbee,23);

$reqmag="select * from mag where magcod=".$mag;
$curmag= odbc_exec($cnx,$reqmag);
$maglib=substr(odbc_result($curmag,2),0,35);

$joucod=odbc_result($curbee,24);
$jouexe=odbc_result($curbee,25);
$totval=odbc_result($curbee,26);*/

// le bon de commande
$reqbc="select * from bcetre where bccod=".$bccod." and bcexe=".$bcexe;
$curbc=odbc_exec($cnx,$reqbc);
$frscod= odbc_result($curbc,9);
$devcod= odbc_result($curbc,13);
//$devexe= odbc_result($curbc,14);

$reqlstbc="select  distinct(bcetre.bccod) , bcetre.bcexe from beetre, bcetre where beetre.bccod=bcetre.bccod and beetre.bcexe=bcetre.bcexe and FRSCOD=".$frscod." and BENFACT='".$numfact."' and BEDATFACT='".$datefact1."'  order by bcetre.bccod ";
//echo $reqlstbc;
$curlstbc=odbc_exec($cnx,$reqlstbc);
$nbbc=1;
$tabbc=array();
while (odbc_fetch_row($curlstbc))
{
	$codebc1=odbc_result($curlstbc,1);
	$exebc1=odbc_result($curlstbc,2);
	$tabbc[$nbbc][1]=$codebc1;
	$tabbc[$nbbc][2]=$exebc1;
	//echo "<br>".' bc : '.$codebc1.'  : '.$exebc1;
	$nbbc=$nbbc+1;
}
////a corriger devexe plusiuer exercice/////////
$reqdev="select * from devise where DEVCOD=".$devcod." and devexe=".$_SESSION['exe'];
$curdev=odbc_exec($cnx,$reqdev);
$devlib= odbc_result($curdev,3);
$devcours= odbc_result($curdev,7);
$devdate= substr(odbc_result($curdev,4),6,2).'/'.substr(odbc_result($curdev,4),4,2).'/'.substr(odbc_result($curdev,4),0,4);

$reqnbart="select count(*) from beetrd where becod=".$code." and beexe=".$exebe;
$curnbart=odbc_exec($cnx,$reqnbart);
$nbart= odbc_result($curnbart,1);
?>
<head>
<title>Valorisation BE Importe</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='ges_val_etr.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce BU ?');
 if(resultat==1)
 {
 // window.location='supp_be.php?code='+code+'&exe='+exe;
 }
 else
 {
  alert('Suppression annulée !');
 }
}

function JSverifbe(cc) {
//alert ('be= '+cc) ;
//var n='nbart'+cc;
//alert (n) ;
var nn5='nbr_art'+cc;

var nb = document.getElementById(nn5).value;
//var nb =document.getElementById(n).value;
//alert (nb) ;

var val=0;
var vall='valtest'+cc;
var vall1='valtottest'+cc;

for(i=1; i<=nb; i++)
	{	
		var3='pufact'+cc+'/'+i;
		var4=document.getElementById(var3).value;

		var1='qtrec'+cc+'/'+i;
		var2=document.getElementById(var1).value;

		var5='qtanom'+cc+'/'+i;
		var6=document.getElementById(var5).value;
		tht= (Math.round((var4 * var2)*1000)/1000) + (Math.round((var4 * var6)*1000)/1000);
		val= Math.round(val*1000)/1000 + Math.round(tht*1000)/1000 ;
		//alert('prix'+val);	
	}
document.getElementById(vall).value=val;
document.getElementById(vall1).value=val;
}

function JSverif1() {
	var var1=0;
	var var2=0;
	var var3=0;
	var var4=0;
	var var5=0;
	var var6=0;
	var var7=0;
	var var8=0;
	var var9=0;
	
	var val=0;
//var11='tottest';
//var112='tottest1';

if(document.getElementById('douane').value=="") var1=0;
else var1=parseFloat(document.getElementById('douane').value) * 1 ;

if(document.getElementById('lta').value=="") var2=0;
else var2=parseFloat(document.getElementById('lta').value) * 1 ;

if(document.getElementById('trs').value=="") var3=0;
else var3=parseFloat(document.getElementById('trs').value) * 1 ;

if(document.getElementById('magasine').value=="") var4=0;
else var4=parseFloat(document.getElementById('magasine').value) * 1 ;

if(document.getElementById('ambalage').value=="") var5=0;
else var5=parseFloat(document.getElementById('ambalage').value) * 1 ;

if(document.getElementById('maritine').value=="") var6=0;
else var6=parseFloat(document.getElementById('maritine').value) * 1 ;

if( document.getElementById('gardinage').value=="") var7=0;
else var7=parseFloat(document.getElementById('gardinage').value) * 1 ;

if(document.getElementById('assure').value=="") var8=0;
else var8=parseFloat(document.getElementById('assure').value) * 1 ;

if(document.getElementById('divers').value=="") var9=0;
else var9=parseFloat(document.getElementById('divers').value) * 1;
	
val= (var1 * 1.0)*1 + (var2 * 1.0)*1 + (var3 * 1.0)*1 + (var4 * 1.0)*1 + (var5 * 1.0)*1 + (var6 * 1.0)*1 + (var7 * 1.0)*1 + (var8 * 1.0)*1  + (var9 * 1.0)*1;
val=(Math.round(val*1000)/1000);
//document.getElementById(var11).value=val;
//alert(val);

document.frm.tottest.value=val;
document.frm.tottest1.value=val;
}
</script>
</head>

<?php
if(isset($_POST['valider']))
{
	$login=$_SESSION['login'];

	$transit=$_POST['transit'];

	$devcod=$_POST['devise'];
	$unite=$_POST['unite'];
	if(empty($_POST['unite'])) $unite=1;
	
	$datecours=substr($_POST["coursd"],6,4).substr($_POST["coursd"],3,2).substr($_POST["coursd"],0,2);
	$cours=$_POST['cours'];
	if(empty($_POST['cours'])) $cours=1;
	
	$valtot2=$_POST['totvalbu'];
	if(empty($_POST['totvalbu'])) $valtot2=0;
//	echo "<br> valeur total des bu= ".$valtot2;

	$vtotfr1=$_POST['tottest1'];
	//if(empty($_POST['valtottest'])) $valtottest=0;
	$vtotfr1=$vtotfr1 * 1.0;

	$totfrais=$_POST['totfrais'];
	if(empty($_POST['totfrais'])) $totfrais=0;
	
	$totfrais=$totfrais * 1.0;
	
//	if($totfrais != $vtotfr1) ///allulation controlr à couse erreur dans le script il calcule faux tout seul 4 cilffre apres la virgul
$ok=100;
	if ($ok == 99)
	{
//echo $totfrais; echo "-"; echo $vtotfr1; //------en cas d'erreur //
	?>
   <script language="Javascript">
	   alert('Veuillez vérifier l erreur dans les frais')
		//window.location = 'ges_val.php';
   </script>
	<?php
	}
	else
	{
	$nbbue=$_POST['nbbue'];
//--------------Operation debut-----------------//
$selectopr="select count(*) from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
//--------------Operation fin-----------------//
	if($nbopr==0)
	$reqopr="insert into operat values(".$opecod." , '".$dateacc1."' , 'bee' , '".$login."' , 'm' ,".$opeexe.")";
	else 
	$reqopr="update operat set opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$opecod." and opetyp='m' and opeexe=".$opeexe;
	//echo $reqopr;
	//echo "<br>";
	//-------------------temps---
	$curoper= odbc_exec($cnx,$reqopr);
	
	for($nb=1; $nb<=$nbbue; $nb++)
	{
//		echo "<br> nb des BE = ".$nb."<br>";
		$bu='valbue'.$nb;
		$butt='valtottest'.$nb;
		$cod1='numbe'.$nb;
		$exebu1='exebe'.$nb;
		$art='nbart'.$nb;

		$total_be_s='valtot'.$nb;
		$total_be_s1=$_POST[$total_be_s];
		
		$cod2=$_POST[$cod1];
		$exe2=$_POST[$exebu1];
		$art2=$_POST[$art];

		$valbuee=$_POST[$bu];
//		echo "valbuee= ".$valbuee."<br>";

		$valbuett=$_POST[$butt];
		$coef=$valbuee/$valtot2;
//		echo "coef= ".$coef."<br>";
		$valfr=$totfrais * $coef;
		
		$valt=$valfr + ($valbuee * $cours);
//		echo "valt valeur total du BU= ".$valt."<br>";

		$valtottest1=$valbuett/1;
		$valbuee=$valbuee * 1.0;
//		echo "total du BE = ".$valtot2."<br>";

//		echo "compare tot prix par BE ".$valbuee." // ".$valtottest1;	
//		echo "<br> valeur saisie total BE= ".$total_be_s1;
		// la mise à jour du bee :
	//*********************
	// tester si la valeur totale est correcte ou non !!!
	
		  if(($valbuee>$valtottest1)||($valbuee<$valtottest1))
			 {
			?>
				<script language="JavaScript">
					alert("Veuillez vérifier la valeur total des BUE ");
				</script>
			<?php 
			 }
			 else
			 {
			$BEFASS=$_POST['assure'] * $coef;
	if(empty($_POST['assure'])) $BEFASS=0;
			$BEFTR=$_POST['trs'] * $coef;
	if(empty($_POST['trs'])) $BEFTR=0;
			$BEFDOU=$_POST['douane'] * $coef;
	if(empty($_POST['douane'])) $BEFDOU=0;
			$BELTA=$_POST['lta'] * $coef;
	if(empty($_POST['lta'])) $BELTA=0;
			$BEFDIVER=$_POST['divers'] * $coef;
	if(empty($_POST['divers'])) $BEFDIVER=0;
			$BEFMARTIN=$_POST['maritine'] * $coef;
	if(empty($_POST['maritine'])) $BEFMARTIN=0;
			$BEFMAGASI=$_POST['magasine'] * $coef;
	if(empty($_POST['magasine'])) $BEFMAGASI=0;
			$BEFGARDIN=$_POST['gardinage'] * $coef;
	if(empty($_POST['gardinage'])) $BEFGARDIN=0;
			$BEFAMBAL=$_POST['ambalage'] * $coef;
	if(empty($_POST['ambalage'])) $BEFAMBAL=0;
			
			$requpbee="update beetre set ETBONCOD=11 , BENFACT='".$numfact."' , BEDATFACT='".$datefact1."' , BEDATEVAL='".$dateacc1."', BETOTFR=".$valfr." , BEVALTOT=".$valt.", DEVCOD=".$devcod.", DEVCOUR=".$cours.", DEVDAT='".$datecours."', BEFASS=".$BEFASS.", BEFTR=".$BEFTR.", BEFDOU=".$BEFDOU.", BELTA=".$BELTA.", BEFDIVER=".$BEFDIVER.", BEFMARTIN=".$BEFMARTIN.", BEFMAGASI=".$BEFMAGASI.", BEFGARDIN=".$BEFGARDIN.", BEFAMBAL=".$BEFAMBAL.", BETRANSIT=".$transit." where becod=".$cod2." and beexe=".$exe2;
		//	echo "<br>";
		//	echo $requpbee;
	//-------------------temps---
			$curupbee=odbc_exec($cnx,$requpbee);

			// le detail ::
			if(!$curupbee) //--------Important
			//if (1 == 2)
			{
			echo 'la requette a echouée! <a href="val_be_etr.php" class="van">Essayez de nouveau</a>';
			}
			else
			{
				//création du détail du bulletin 
				// nb art 
				
				for ($k=1; $k<=$art2; $k++)
				{
					$codart="art".$nb."/".$k;
					$qtrec="qtrec".$nb."/".$k;
					$qtsp="qtsp".$nb."/".$k;
					$qtanom="qtanom".$nb."/".$k;
					$typanom="typanom".$nb."/".$k;
					$puht="pufact".$nb."/".$k;
					
					//$dem="dem".$k;
					$codart1=$_POST[$codart];
					$qtrec2=$_POST[$qtrec];
					if(empty($_POST[$qtrec])) $qtrec2=0;
					$qtsp2=$_POST[$qtsp];
					if(empty($_POST[$qtsp])) $qtsp2=0;
					$qtanom2=$_POST[$qtanom];
					if(empty($_POST[$qtanom])) $qtanom2=0;
					$typanom1=$_POST[$typanom];
					if(empty($_POST[$typanom])) $typanom1='';
					$puht2=$_POST[$puht];
					if(empty($_POST[$puht])) $puht2=0;
					
					$puhtdinars=$puht2 * $cours;
					
					//la mise à jour du beetrd detail BEPUHTFAC en TND
				//	echo "<br>"."Mise à jour du BEetrd => PUHT(dinar)<br>";
					$requpbed="update beetrd set BEPUHTFAC=".$puhtdinars."  where becod=".$cod2." and beexe=".$exe2." and artcod=".$codart1;
					//	echo "<br>";
					//	echo $requpbed;
	//-------------------temps---
						$curupbed=odbc_exec($cnx,$requpbed);
			
					///////////////////////////////////////////////////////
					///           la mise à jour du pump de l'article 
					///////////////////////////////////////////////////////
					$reqstk="select BEQTESTK from beetrd where becod=".$cod2." and beexe=".$exe2." and artcod=".$codart1;
					$curstk= odbc_exec($cnx,$reqstk);
					$qtestk= odbc_result($curstk,1);
					$reqpu="select ARTPUMP, ARTDPUMP from art where artcod=".$codart1;
					$curpu= odbc_exec($cnx,$reqpu);
					$pumpact= odbc_result($curpu,1);
					$datepump= odbc_result($curpu,2);
					$pump = (($pumpact * $qtestk) + ($puhtdinars * $qtrec2)) / ($qtestk + $qtrec2);
										
					$reqmodif2="update art set ARTPU=".$puhtdinars." , ARTDPU='".$dateacc1."' , ARTPUMP=".$pump." , ARTDPUMP='".$dateacc1."'  where artcod =".$codart1;
				//	echo "<br>";
				//	echo $reqmodif2;
	//-------------------temps---
					$curmodif2= odbc_exec($cnx,$reqmodif2);	
					
					$reqseq="select max(SEQPUMP) from HISTPUMP where artcod=".$codart1;
					$curseq= odbc_exec($cnx,$reqseq);	
					$seqpu=odbc_result($curseq,1) + 1;
					
					$reqhist="insert into HISTPUMP values(".$codart1." , '".$datepump."' , ".$pumpact." , ".$qtestk." , ".$seqpu." , ".$opecod." , ".$opeexe.")";
				//	echo "<br>";
				//	echo $reqhist;
	//-------------------temps---
					$curhist= odbc_exec($cnx,$reqhist);	
				}
			}
		}
	}
	
	}
?>
   <script language="Javascript">
		window.location = 'ges_val_etr.php';
   </script>
<?php
}
?>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Valorisation  d'une entr&eacute;e Etrangère</p></div><br></td></tr>
</table>
<table width="90%" align="center"><tr><td width="100%">
<fieldset style="width=100%">
<legend>Facture : </legend>
<table width="100%">
<tr>
<td width="15%"><span class="Libelle"> Num&eacute;ro Facture : </span></td>
<td width="15%"><?php echo $numfact;?><!--<input type="text" name="numbea" value="<?php // echo $numfact;?>" size="10" disabled="disabled"/>--></td>
<td width="15%"><span class="Libelle">Date Facture:</span></td>
<td width="15%"><?php echo $datefact;?><!--<input type="text" name="d" readonly="readonly" size="10" value="<?php // echo $datefact;?>" disabled="disabled"/>--></td>
<td width="15%"><span class="Libelle">Fournisseur: </span><input type="hidden" name="frscod" value="<?php echo frscod;?>"/></td>
<td width="25%" align="left"><?php
			$reqfrs1="select frsnom from frs where frscod =".$frscod;
			$curfrs1= odbc_exec($cnx,$reqfrs1);
			$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
			 echo $frscod.' - '.$nomfr ;?>

<!--<select name="frs" disabled="disabled">
      <?php /* $reqfrs1="select frsnom from frs where frscod =".$frscod;
			//echo $reqfrs1;
			$curfrs1= odbc_exec($cnx,$reqfrs1);
			$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
			echo '<option value="'.$frscod.'" select="selected">'.$frscod.' - '.$nomfr.'</option>';
	*/	?>
    </select>--></td>
</tr>
<tr>
	<td><span class="Libelle">Devise:</span></td>
	<td><input type="text" name="devise1" value="<?php echo $devcod.':'.$devlib;?>"  size="10" disabled="disabled"/>
	<input type="hidden" name="devise" value="<?php echo $devcod;?>"/></td>
	<td><span class="Libelle">Cours :</span></td>
	<td><input type="text" name="cours" id="cours" value="<?php echo $devcours;?>" size="5" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Date cours:</span></td>
	<td><input type="text" name="coursd"  id="coursd" value="<?php echo $devdate;?>" size="8" maxlength="8" readonly="readonly" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=coursd','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	
</tr>
<tr>
	<td><span class="Libelle">Unit&eacute; :</span></td>
	<td><input type="text" name="unite" value="1" size="5" maxlength="2" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Dossier Transit :</span></td>
	<td><input type="text" name="transit" value="<?php echo $ftransit;?>" size="10" maxlength="10"  onChange="Javascript:JSverif1();" id="transit"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" /></td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
</tr>
<tr>
	<td><span class="Libelle">Frais L.T.A:</span></td>
	<td><input type="text" name="lta" value="" size="10" maxlength="10"  onChange="Javascript:JSverif1();" id="lta"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Frais Transports:</span></td>
	<td><input type="text" name="trs" value="" size="10" maxlength="10"  onChange="Javascript:JSverif1();" id="trs"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Frais Magasinage:</span></td>
	<td><input type="text" name="magasine" value="" size="10" maxlength="10" onChange="Javascript:JSverif1();" id="magasine"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
</tr>
<tr>
	<td><span class="Libelle">Frais Ambalage:</span></td>
	<td><input type="text" name="ambalage" value="" size="10" maxlength="10" onChange="Javascript:JSverif1();" id="ambalage"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Frais Maritine:</span></td>
	<td><input type="text" name="maritine" value="" size="10" maxlength="10" onChange="Javascript:JSverif1();" id="maritine" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Frais Gardinage:</span></td>
	<td><input type="text" name="gardinage" value="" size="10" maxlength="10" onChange="Javascript:JSverif1();" id="gardinage"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
</tr>
<tr>
	<td><span class="Libelle">Frais Assurance:</span></td>
	<td><input type="text" name="assure" onChange="Javascript:JSverif1();" id="assure" value="" size="10" maxlength="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Frais Divers:</span></td>
	<td><input type="text" name="divers" value="" size="10" maxlength="10" onChange="Javascript:JSverif1();" id="divers"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><span class="Libelle">Frais Douanier:</span></td>
	<td><input type="text" name="douane" value="" size="10" maxlength="10"  onChange="Javascript:JSverif1();" id="douane"  onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/ /></td>
</tr>
<tr>
	<td colspan="2"><strong>Totale Frais en TND:</strong></td>
	<td colspan="2"><input type="text" name="tottest" value="" size="10" maxlength="10" disabled="disabled" />
	<input type="hidden" name="tottest1" value=""/></td>
	<td colspan="2" align="left"><input type="text" name="totfrais" id="totfrais" value="" size="10" maxlength="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
</tr>
</table>
</fieldset></td></tr></table>
<?php 
//////           liste des bon de commande : 
$nbbc=$nbbc-1;
$cc=1;
$valbu=0;
$totvalbu=0;
for($j=1; $j<=$nbbc; $j++)
{
	$reqbc1="select * from bcetre where bcetre.bccod=".$tabbc[$j][1]." and bcetre.bcexe=".$tabbc[$j][2];
	//echo $reqbc1;
	$curbc1=odbc_exec($cnx,$reqbc1);
	$bccod1=odbc_result($curbc1,1);
	//echo "<br> bc ".$bccod1;
?>	
<table width="100%" align="center"><tr><td width="100%">
<fieldset style="width=100%">
<legend>Lettre de commande :</legend>
<table width="100%">	
	<tr>
		<td width="25%"></td>
		<td width="25%"><span class="Libelle"> Num LC: </span> <?php echo $tabbc[$j][1];?><!--<input type="text" name="codebc" value="<?php // echo $tabbc[$j][1];?>" size="10" disabled="disabled"/>--></td>
		<td width="25%"><span class="Libelle">Exercice LC :</span> <?php echo $tabbc[$j][2];?></td>
		<td width="25%">
		<!--<select name="exebc" disabled="disabled">
		<option value="<?php // echo $tabbc[$j][2];?>" selected="selected"><?php // echo $tabbc[$j][2];?></option>
		</select>--></td>
	</tr>
</table>
</fieldset></td></tr></table>
	<?php
	$reqlst="select * from beetre where bccod=".$tabbc[$j][1]." and bcexe=".$tabbc[$j][2]." and  BENFACT ='".$numfact."' and BEDATFACT='".$datefact1."' order by becod";
	$curlst= odbc_exec($cnx,$reqlst );
	while (odbc_fetch_row($curlst))
	{
		$beecode=odbc_result($curlst,1);
		$beeexe=odbc_result($curlst,2);
		$beeetat=odbc_result($curlst,5);
		$beedate1=odbc_result($curlst,6);
		$beedate=substr(odbc_result($curlst,6),6,2).'/'.substr(odbc_result($curlst,6),4,2).'/'.substr(odbc_result($curlst,6),0,4);
		$beedaterec=substr(odbc_result($curlst,7),6,2).'/'.substr(odbc_result($curlst,7),4,2).'/'.substr(odbc_result($curlst,7),0,4);
		$numfacte=odbc_result($curlst,19);
		$datefacte=substr(odbc_result($curlst,20),6,2).'/'.substr(odbc_result($curlst,20),4,2).'/'.substr(odbc_result($curlst,20),0,4);
		$mage=odbc_result($curlst,23);
		
		$reqmag1="select * from mag where magcod=".$mage;
		$curmag1= odbc_exec($cnx,$reqmag1);
		$maglib1=substr(odbc_result($curmag1,2),0,35);
	?>
<table width="100%" align="center"><tr><td width="100%">
<fieldset style="width=100%">
<legend>Entête B.E   : </legend>
<table width="100%">
	<tr>
		<td width="15%"><span class="Libelle"> Num&eacute;ro B.U.E : </span><input type="hidden" name="numbe<?php echo $cc;?>" value="<?php echo $beecode;?>"/>
		<input type="hidden" name="exebe<?php echo $cc;?>" value="<?php echo $beeexe;?>"/></td>
		<td width="15%"><?php echo $beecode.'/'.$beeexe;?></td>
		<!--<input type="text" name="numbe" value="<?php // echo $beecode.'/'.$beeexe;?>" size="10" disabled="disabled"/>-->
		<td width="15%"><span class="Libelle">Date B.U.E:</span></td>
		<td width="15%"><?php echo $beedaterec;?><!--<input type="text" name="datebu" value="<?php echo $beedaterec;?>" size="10" disabled="disabled"/>-->
		<!--<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"></a>--> </td>
		<td width="15%"><span class="Libelle">Magasin:</span></td>
		<td width="25%"><?php echo $mage.' : '.$maglib1;?><!--<select name="select" disabled="disabled">
		<option value="<?php  //echo $mage;?>" selected="selected"><?php // echo $mage.' : '.$maglib1;?></option>
		</select>--></td>
	</tr>	 
</table>
</fieldset></td></tr></table>
<table width="100%"><tr><td width="100%">
<fieldset style="width=100%">
<legend>Detail B.E: </legend>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="3%" rowspan="2"><span class="Libelle"> N°</span></td>
		<td width="6%" rowspan="2"><span class="Libelle">Code</span></td>
		<td width="12%" rowspan="2"><span class="Libelle">Référence</span></td>
		<td width="20%" rowspan="2"><span class="Libelle">Désingation</span></td>
		<td width="5%" rowspan="2"><span class="Libelle">U.D</span></td>
		<td width="5%" rowspan="2"><span class="Libelle">Qte comm </span></td>
		<td width="5%" rowspan="2"><span class="Libelle">Qte r&eacute;&ccedil;ue </span></td>
		<td width="3%" rowspan="2"><span class="Libelle">Qte Sp</span></td>
		<td width="3%" rowspan="2"><span class="Libelle">Qte anom</span></td>
		<td width="3%" rowspan="2"><span class="Libelle">Type anom </span></td>
		<td colspan="2"><span class="Libelle">Prix Unitaires en Devise </span></td>
	</tr>
	<tr align="center">
		<td width="3%"><span class="Libelle">PUHT</span></td>
		<td width="3%"><span class="Libelle">PUHT Fact </span></td>
	</tr>
<?php /////////////////////////////////////////////////////////////
///    Detail du BE : liste des articles reçus !!! //////////
$const=array();
$reqart='select * from beetrd where beexe = '.$beeexe.' and becod='.$beecode.' order by beseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
$valbu=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,4);
	$seqart=odbc_result($curart,3);
	$qtrec=odbc_result($curart,5);
	$qtsp=odbc_result($curart,6);
	$qtanom=odbc_result($curart,7);
	$typanom=odbc_result($curart,8);
	$qtestk=odbc_result($curart,9);
	//echo "qte".$qterec;
	// les info du BC ::
	
	$reqartbc='select * from bcetrd where bcexe = '.$tabbc[$j][2].' and bccod='.$tabbc[$j][1].' and artcod='.$codart;
	$curartbc= odbc_exec($cnx,$reqartbc);
	$udart=odbc_result($curartbc,6);
	$puht=odbc_result($curartbc,7);

	$tht=$puht*($qtrec + $qtanom);
	
	$valbu=$valbu + $tht ;
	//$valbu=$valbu+(($qtrec+$qtanom)*$puht)
	$dl=odbc_result($curartbc,9);
	$qteart=odbc_result($curartbc,5);
//
	$nart=$nart+1; 
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = substr(trim(odbc_result($curlib,24)),0,25);
	}
	$requd="select * from udist where udcod =".$udart;
	//echo $requd;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$ud = odbc_result($curud,2);
		$tail = odbc_result($curud,4);
	}
	// constructeur  /  fabriquant
	//Constructeur
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =odbc_result($curconst1,3);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	//echo 'nb'.$nart;
	?>
	<input type="hidden" name="art<?php echo $cc.'/'.$nart;?>" value="<?php echo $codart;?>"/>
	

	<tr><td align="center"><?php echo $seqart;?></td>
	<td align="center"><?php echo $codart;?></td><td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td><font size="-1">'.$const[$i][1].' : '.$const[$i][2].'</font></td></tr>';
	}
	?>
	</table>
	</td>
	<td><font size="-1"><?php echo $artlib;?></font></td><td align="center"><?php echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo (int) $qteart;?></td>
	<td align="right"><?php echo number_format($qtrec,0,',','');?><input type="hidden" name="qtrec<?php echo $cc.'/'.$nart;?>" id="qtrec<?php echo $cc.'/'.$nart; ?>" value="<?php echo $qtrec;?>" /></td>
	<td align="right"><?php echo number_format($qtsp,0,',','');?><input type="hidden" name="qtsp<?php echo $cc.'/'.$nart;?>"  id="qtsp<?php echo $cc.'/'.$nart; ?>" value="<?php echo $qtsp;?>" /></td>
	<td align="right"><?php echo $qtanom;?><input type="hidden" name="qtanom<?php echo $cc.'/'.$nart;?>" id="qtanom<?php echo $cc.'/'.$nart; ?>" value="<?php echo $qtanom;?>" /></td>
	<input type="hidden" name="typanom<?php echo $cc.'/'.$nart;?>" value="<?php echo $typanom;?>"/>
	<td><select name="typanom_a" disabled="disabled">
      <?php switch ($typanom) 
	{ 
	case '': 
	echo '<option value=""></option>';
	break; 
	case 'A': 
	echo '<option value="A">Avari</option>';
	break; 
	case 'M': 
	echo '<option value="M">Manquant</option>';
	break; 
	case 'N': 
	echo '<option value="N">Non conforme</option>';
	break; 
	case 'S': 
	echo '<option value="S">Sur plus</option>';
	break; 
	}
	?>
    </select></td>
	<td align="right"><?php echo number_format($puht,3,',','.');?></td>
	<td align="right"><input type="text" name="pufact<?php echo $cc.'/'.$nart;?>" id="pufact<?php echo $cc.'/'.$nart;?>" value="<?php echo $puht;?>" size="7" maxlength="12" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" onChange="Javascript:JSverifbe(<?php echo $cc;?>);" /></td>	
	</tr>
	<?php 	
	}
	//echo '<br>val 1 '.$valbu;
?>
	<input type="hidden" name="valbue<?php echo $cc;?>" value="<?php echo $valbu;?>"/>
	<input type="hidden" name="nbart<?php echo $cc;?>" value="<?php echo $nart;?>"/>
		<tr>
			<td colspan="7"><span class="Libelle"><strong>Valeure totale Bulletin de reception en Devise:</strong></span>
			<input type="hidden" name="nbr_art<?php echo $cc;?>" id="nbr_art<?php echo $cc;?>" value="<?php echo $nart ;?>"></td>
			<td colspan="3" align="center"><input type="text" name="valtest<?php echo $cc;?>" id="valtest<?php echo $cc;?>" disabled="disabled" value="<?php echo $valbu;?>" size="10"/>&nbsp;<input type="hidden" name="valtottest<?php echo $cc;?>" id="valtottest<?php echo $cc;?>" value="<?php echo $valbu;?>"/></td>
			<td colspan="2" align="center"><input type="text" name="valtot<?php echo $cc;?>" value="" maxlength="12" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
		</tr>
	</table>
	</fieldset></td></tr>
	</table>
	<?php
	$cc=$cc+1;
	$totvalbu=$totvalbu+$valbu;
	}
	?>
	<table align="center"><tr><td align="center"><img src="../images/bas1.gif" width="800" height="4"></td></tr></table>
	<?php
	
		}
		$nbbue=$cc-1;
		//echo $totvalbu;
	?>
	<input type="hidden" name="totvalbu" value="<?php echo $totvalbu;?>"/>
	<input type="hidden" name="nbbue" value="<?php echo $nbbue;?>"/>
<table align="center" width="50%">
	<tr align="center">
		<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		<td><input type="submit" name="valider" value="Valider" /></td>
	</tr>
</table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>