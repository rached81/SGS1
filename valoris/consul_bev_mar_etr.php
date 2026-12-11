<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebc=date("Y");

$code=$_REQUEST['code'];
$exebe=$_REQUEST['exebe'];

$reqbee="select * from bemarchee where becod=".$code." and beexe=".$exebe;
$curbee= odbc_exec($cnx,$reqbee);

$becod=odbc_result($curbee,1);
$beexe=odbc_result($curbee,2);

$olcod=odbc_result($curbee,3);
$olexe=odbc_result($curbee,4);
$contcod=odbc_result($curbee,5);
$contexe=odbc_result($curbee,6);
$exenum=odbc_result($curbee,7);

$beetat=odbc_result($curbee,8);
$bedate1=odbc_result($curbee,9);
$bedate=substr(odbc_result($curbee,9),6,2).'/'.substr(odbc_result($curbee,9),4,2).'/'.substr(odbc_result($curbee,9),0,4);
$bedaterec=substr(odbc_result($curbee,10),6,2).'/'.substr(odbc_result($curbee,10),4,2).'/'.substr(odbc_result($curbee,10),0,4);


$typachat=odbc_result($curbee,11);
$fass=odbc_result($curbee,12);
$ftr=odbc_result($curbee,13);
$fdou=odbc_result($curbee,14);
$flta=odbc_result($curbee,15);
$transit=odbc_result($curbee,16);
$fdivers=odbc_result($curbee,17);
$totfrais=odbc_result($curbee,18);

$fmaritim=odbc_result($curbee,31);
$fmagasin=odbc_result($curbee,32);
$fgardien=odbc_result($curbee,33);
$fambal=odbc_result($curbee,34);

$numbl=odbc_result($curbee,20);
$datebl=substr(odbc_result($curbee,21),6,2).'/'.substr(odbc_result($curbee,21),4,2).'/'.substr(odbc_result($curbee,21),0,4);
$numfact=odbc_result($curbee,22);
$datefact=substr(odbc_result($curbee,23),6,2).'/'.substr(odbc_result($curbee,23),4,2).'/'.substr(odbc_result($curbee,23),0,4);
$opecod=odbc_result($curbee,24);
$opeexe=odbc_result($curbee,25);
$mag=odbc_result($curbee,26);
$joucod=odbc_result($curbee,27);
$jouexe=odbc_result($curbee,28);

$totval=odbc_result($curbee,30);

//------fournisseur------
$req_frs="select * from contETRe where contcod=".$contcod." and contexe=".$contexe;
$res_frs=odbc_exec($cnx,$req_frs);
$frscod= odbc_result($res_frs,9);
?>
<head>
<title>Consul bev</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='ges_val_mar_loc.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation d'une entr&eacute;e Locale Marche </div></td></tr>
</table>
<br>
<table width="90%" align="center"><tr><td width="100%">
<fieldset><legend>Ordre de livraison :</legend>
<table width="100%">	
	<tr>
		<td width="25%"><span class="Libelle"> Num OL :</span></td>
		<td width="25%"><?php echo $olcod;?></td>
		<td width="25%"><span class="Libelle"> Exercice OL :</span></td>
		<td width="25%"><?php echo $olexe;?></td>
	</tr>
	<tr>
		<td><span class="Libelle"> Num Contrat :</span></td>
		<td><?php echo $contcod;?></td>
		<td><span class="Libelle"> Exercice Contrat :</span></td>
		<td><?php echo $contexe;?></td>
	</tr>
</table></fieldset></td></tr></table>

<table width="90%" align="center"><tr><td width="100%">
<fieldset><legend>Bon d'entr&eacute;e :</legend>
<table width="100%">
	<tr>
		<td width="20%" align="left"><span class="Libelle"> Num&eacute;ro BE: </span></td>
		<td width="13%" align="left"><?php echo $becod;?></td>
		<td width="13%" align="left"><span class="Libelle"> Exercice:</span></td>
		<td width="18%" align="left"><?php echo $beexe;?></td>
		<td width="13%" align="left"><span class="Libelle">Date de r&eacute;ception  :</span></td>
		<td width="21%" align="left"><?php echo $bedaterec;?></td>
	</tr>
	<tr>
		<td align="left"><span class="Libelle">Date de cr&eacute;ation: </span></td>
		<td align="left"><?php echo $bedate;?></td>
		<td align="left"><span class="Libelle">Journal :</span></td>
		<td align="left"><?php echo $joucod;?></td>
		<td align="left"><span class="Libelle"> Fournisseur: </span></td>
		<td align="left"><?php 
	$reqfrs1="select frsnom from frs where frscod =".$frscod;
	$curfrs1= odbc_exec($cnx,$reqfrs1);
	$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
	echo $frscod.' - '.$nomfr ; ?></td>
	</tr>
	<tr>
		<td align="left"><span class="Libelle">Num&eacute;ro Bon de livraison:</span></td>
		<td align="left"><?php echo $numbl;?></td>
		<td align="left"><span class="Libelle">Date BL:</span></td>
		<td align="left"><?php echo $datebl;?></td>
		<td align="left"><span class="Libelle">Magasin: </span></td>
		<td align="left"><?php echo $mag;?></td>
	</tr>
	<tr>
		<td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
		<td align="left"><?php echo $numfact;?></td>
		<td align="left"><span class="Libelle">Date Facture:</span></td>
		<td align="left"><?php echo $datefact;?></td>
		<td align="left"><span class="Libelle">Frais totals: </span></td>
		<td align="left"><?php echo $totfrais;?></td>
	</tr>
<tr><td align="center" colspan="6">-------------------------------</td></tr>
<tr>
	<td><span class="Libelle">Frais L.T.A:</span></td>
	<td align="left"><?php echo $flta;?></td>
	<td><span class="Libelle">Frais Transports:</span></td>
	<td align="left"><?php echo $ftr;?></td>
	<td><span class="Libelle">Frais Magasinage:</span></td>
	<td align="left"><?php echo $fmagasin;?></td>
</tr>
<tr>
	<td><span class="Libelle">Frais Ambalage:</span></td>
	<td align="left"><?php echo $fambal;?></td>
	<td><span class="Libelle">Frais Maritine:</span></td>
	<td align="left"><?php echo $fmaritim;?></td>
	<td><span class="Libelle">Frais Gardinage:</span></td>
	<td align="left"><?php echo $fgardien;?></td>
</tr>
<tr>
	<td><span class="Libelle">Frais Assurance:</span></td>
	<td align="left"><?php echo $fass;?></td>
	<td><span class="Libelle">Frais Divers:</span></td>
	<td align="left"><?php echo $fdivers;?></td>
	<td><span class="Libelle">Frais Douanier:</span></td>
	<td align="left"><?php echo $fdou;?></td>
</tr>
<tr>

<!--	<tr>
		<td align="left"><span class="Libelle">Frais transport: </span></td>
		<td align="left"><?php //echo $ftr;?></td>
		<td align="left"><span class="Libelle">Frais Diver: </span></td>
		<td align="left"><?php //echo $fdivers;?></td>
	</tr>-->
</table>
</fieldset></td></tr></table>

<table align="center" width="95%"><tr><td width="100%">
<fieldset><legend>D&eacute;tail B.E: </legend>
<table align="center" width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="3%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
		<td width="6%" rowspan="2" align="center"><span class="Libelle">Code</span></td>
		<td width="12%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="20%" rowspan="2"><span class="Libelle">D&eacute;singation</span></td>
		<td width="5%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
		<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte comm </span></td>
		<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte re&ccedil;ue </span></td>
		<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte anomalie</span></td>
		<td width="5%" rowspan="2" align="center"><span class="Libelle">Type anomalie </span></td>
		<td colspan="2" align="center"><span class="Libelle">Prix Unitaires en Devise</span></td>
		<!--<td width="2%" rowspan="2" align="center"><span class="Libelle">Taux remise</span></td>-->
		<!--<td width="3%" rowspan="2" align="center"><span class="Libelle">Taux remise Fact </span></td>-->
	</tr>
	<tr>
		<td width="2%" align="center"><span class="Libelle">P.U.H.T</span></td>
		<td width="1%" align="center"><span class="Libelle">PUHT Fact </span></td>
		<!--<td width="1%" align="center"><span class="Libelle">Fodec</span></td>-->
		<!--<td width="1%" align="center"><span class="Libelle">Fodec Fact</span></td>-->
		<!--<td width="2%" align="center"><span class="Libelle">Taux TVA</span></td>-->
		<!--<td width="3%" align="center"><span class="Libelle">Taux TVA Fact </span></td>-->
	</tr>
<?php
$const=array();

$reqart='select * from bemarched where beexe = '.$beexe.' and becod='.$becod.' order by beseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
$prixtot1=0;
while (odbc_fetch_row($curart))
{
	$seqart=odbc_result($curart,3);
	$codart=odbc_result($curart,4);
	$qterec1=odbc_result($curart,5);
	$qtesp=odbc_result($curart,6);
	$qteanom1=odbc_result($curart,7);
	$typanom=odbc_result($curart,8);
	$puhtfact=odbc_result($curart,10);
	$tvafact=odbc_result($curart,11);
	$fodecfact=odbc_result($curart,12);
	$remisefact=odbc_result($curart,13);
	// les info du OL ::
	$reqartbc='select * from olETRd where contcod='.$contcod.' and contexe='.$contexe.' and olcod='.$olcod.' and olexe='.$olexe.' and artcod='.$codart;
	$curartbc= odbc_exec($cnx,$reqartbc);

	$udart=odbc_result($curartbc,9);
	$qteart=odbc_result($curartbc,7);
//--------------------------------------
//	$tva=odbc_result($curartbc,8);
//	$remise=odbc_result($curartbc,10);
//	$fodec=odbc_result($curartbc,12);
//	$dl=odbc_result($curartbc,9);
//	$prixtot=($puht*(1+($fodec/100)))*$qterec1;
//--------------------------------------
	$reqartbc1='select * from contETRd where contcod='.$contcod.' and contexe='.$contexe.' and exenum='.$exenum.' and artcod='.$codart;
	$curartbc1= odbc_exec($cnx,$reqartbc1);
	$udart=odbc_result($curartbc1,12);
	$puht=odbc_result($curartbc1,9);

	$nart=$nart+1; 
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = substr(trim(odbc_result($curlib,24)),0,25);
	}
	$requd="select * from udist where udcod =".$udart;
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
	//le cumul des qte deja  reçu
	// la quantite dejas recu !!
	$reqbe="select becod, beexe from bemarchee where bcexe = ".$bcexe." and bccod=".$bccod." and BEDATE <'".$bedate1."'";
	$curbe=odbc_exec($cnx,$reqbe);
	$qterec=0;
	$qteanom=0;
	while (odbc_fetch_row($curbe))
	{
		$becod=odbc_result($curbe,1);
		$beexe=odbc_result($curbe,2);
		$reqrec='select sum(BEQTE) from bed where beexe = '.$beexe.' and becod='.$becod.' and artcod='.$codart;
		//echo '         '.$reqrec;
		$currec= odbc_exec($cnx,$reqrec );
		$qterec= $qterec + odbc_result($currec,1);
		//echo 'qte   '.$qterec;
		// il faut compter encore les quantit&eacute; anomalie
		$reqanom='select sum(BEQTANOM) from bed where beexe = '.$beexe.' and becod='.$becod.' and artcod='.$codart;
		$curanom= odbc_exec($cnx,$reqanom);
		$qteanom= $qteanom + odbc_result($curanom,1);
		//echo 'anomalie'.$reqanom.' qte '.$qteanom; 
	}
	$qteartrec = $qterec + $qteanom;
	//echo 'cc'.$nbct;
	
	// la selection des DAPP par article :
	$reqdap1='select dpcod, dpexe from bce where bcexe = '.$bcexe.' and bccod='.$bccod;
	$curdap1= odbc_exec($cnx,$reqdap1 );
	$dpcod= odbc_result($curdap1,1);
	$dpexe= odbc_result($curdap1,2);
	//echo "dp".$dpcod."exe".$dpexe;
	//DAPP
	$reqdap='select dapcod, dapexe from dpd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and  artcod='.$codart;
	$curdap= odbc_exec($cnx,$reqdap );
	$dapcod= odbc_result($curdap,1);
	$dapexe= odbc_result($curdap,2);
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/>
	<input type="hidden" name="nbart" value="<?php echo $nart;?>"/>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $codart;?></td><td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td><td align="center"><?php echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo (int) $qteart;?></td>
	<td align="right"><?php echo number_format($qterec1,0,',','');?><input type="hidden" name="qtrec_a_<?php echo $nart;?>" value="<?php echo $qterec1;?>" /></td>
	<td align="right"><?php echo $qteanom1;?><input type="hidden" name="qtanom_a_<?php echo $nart;?>" value="<?php echo $qteanom1;?>" /></td>
	<td align="center"><select name="typanom_a" disabled="disabled">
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
	<td align="right"><?php echo $puhtfact;?></td>
	<!--<td align="right"><?php //echo $fodec;?></td>-->
	<!--<td align="right"><?php //echo $fodecfact;?>%</td>-->
	<!--<td align="right"><?php //echo $tva;?>%</td>-->
	<!--<td align="right"><?php //echo $tvafact;?>%</td>-->
	<!--<td align="right"><?php //echo $remise;?>%</td>-->
	<!--<td align="right"><?php //echo $remisefact;?>%</td>-->
	</tr>
	<?php 
}
?>
	<tr>
	  <td colspan="4"><strong>Valeure totale du Bon d'entr&eacute;e : </strong></td>
	  <td colspan="7" align="right"><strong><?php echo number_format($totval,3,',','.');?> DT</strong></td>
	</tr>
	</table>
	</fieldset></td></tr>
	</table>
	<table align="center">
		<tr><td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td></tr>
	</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>