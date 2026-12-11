<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebc=date("Y");

$exebe=$_REQUEST['exebe'];
$code=$_REQUEST['code'];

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

$numbl=odbc_result($curbee,20);
$datebl=substr(odbc_result($curbee,21),6,2).'/'.substr(odbc_result($curbee,21),4,2).'/'.substr(odbc_result($curbee,21),0,4);
$numfact=odbc_result($curbee,22);
$datefact=substr(odbc_result($curbee,23),6,2).'/'.substr(odbc_result($curbee,23),4,2).'/'.substr(odbc_result($curbee,23),0,4);
$opecod=odbc_result($curbee,24);
$opeexe=odbc_result($curbee,25);
$mag=odbc_result($curbee,26);
$joucod=odbc_result($curbee,27);
$jouexe=odbc_result($curbee,28);

$selectopr="select count(*) from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $reqopr;
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
// le bon de commande
//$reqbc="select * from bcetre where olcod=".$olcod." and olexe=".$olexe;
//$curbc=odbc_exec($cnx,$reqbc);
//$frscod= odbc_result($curbc,9);

//------fournisseur------
$req_frs="select * from conte where contcod=".$contcod." and contexe=".$contexe;
$res_frs=odbc_exec($cnx,$req_frs);
$frscod= odbc_result($res_frs,9);
?>
<head>
<title>Consul BE march&eacute;e</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_be.php';
}
function JSRetour() { 
window.location='gen_be_marche.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation d'une entr&eacute;e March&eacute; / Contrat</div></td></tr>
</table>
<br>
<table width="80%" align="center"><tr><td>
<fieldset>
<legend>Ordre de livraison  :</legend>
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
</table>
</fieldset>
</td></tr></table>

<!--	</td></tr>
	<tr><td width="100%" align="center">-->
<table width="90%" align="center"><tr><td>
<fieldset>
<legend>Bon d'entr&eacute;e  :</legend>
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
<td align="left"><select name="jou" disabled="disabled"/>
<option value="<?php echo $codj;?>" selected="selected"><?php echo $joucod;?> </option>
</select></td>
<td align="left"><span class="Libelle"> Fournisseur: </span></td>
<td align="left"><select name="frs" disabled="disabled">
	<?php $reqfrs1="select frsnom from frs where frscod =".$frscod;
	//echo $reqfrs1;
	$curfrs1= odbc_exec($cnx,$reqfrs1);
	$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
	echo '<option value="'.$frscod.'" select="selected">'.$frscod.' - '.$nomfr.'</option>';
?>
</select></td>
<input type="hidden" name="frscod" value="<?php echo frscod;?>"/>
</tr>
<tr>
<td align="left"><span class="Libelle">Num&eacute;ro Bon de livraison:</span></td>
<td align="left"><input type="text" name="numbl" value="<?php echo $numbl;?>" disabled="disabled" size="10"/></td>
<td align="left"><span class="Libelle">Date Bon de livraison:</span></td>
<td align="left"><input type="text" name="numbl" value="<?php echo $datebl;?>" disabled="disabled" size="10"/></td>
<td align="left"><span class="Libelle">Magasin: </span></td>
<td align="left"><select name="mag" disabled="disabled">
	<option value="<?php echo $mag;?>" selected="selected"><?php echo $mag;?></option>
	</select>        </td>
</tr>
<tr>
<td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
<td align="left"><input type="text" name="numfact" value="<?php echo $numfact;?>" disabled="disabled" size="10" /></td>
<td align="left"><span class="Libelle">Date  Facture:</span></td>
<td align="left"><input type="text" name="numfact" value="<?php echo $datefact;?>" disabled="disabled" size="10" /></td>
<td align="left"><span class="Libelle">Dos.Transit:</span></td>
<td align="left"><input name="totfrais" type="text" value="<?php echo $transit;?>" size="8" disabled="disabled"/></td>
</tr>
<tr>
<td align="left"><!--<span class="Libelle">Transport:</span>--></td>
<td align="left"><!--<input name="transp" type="text" value="<?php //echo $ftr;?>" size="8" disabled="disabled"/>--></td>
<td align="left"><!--<span class="Libelle">Frait divers:</span>--></td>
<td align="left"><!--<input name="divers" type="text" value="<?php //echo $fdivers;?>" size="8" disabled="disabled"/>--></td>
<td align="left"><!--<span class="Libelle">Total frais :</span>--></td>
<td align="left"><!--<input name="totfrais" type="text" value="<?php //echo $totfrais;?>" size="8" disabled="disabled"/>--></td>
</tr>
</table>
</fieldset></td></tr></table>

<!--</td></td>
	<tr><td width="100%">-->

<table align="center" width="95%"><tr><td width="100%">
<fieldset>
<legend>D&eacute;tail B.E: </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%" rowspan="2"><span class="Libelle"> N&deg;</span></td>
	<!--<td width="3%" rowspan="2"><span class="Libelle"> N&deg; DApp</span></td>-->
	<!--<td width="3%" rowspan="2"><span class="Libelle"> Exe DApp</span></td>-->
	<td width="6%" rowspan="2"><span class="Libelle">Code</span></td>
	<td width="14%" rowspan="2"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="25%" rowspan="2"><span class="Libelle">D&eacute;singation</span></td>
	<td width="5%" rowspan="2"><span class="Libelle">U.D</span></td>
	<td width="5%" rowspan="2"><span class="Libelle">Qte comm </span></td>
	<td width="5%" rowspan="2"><span class="Libelle">Qte r&eacute;&ccedil;ue </span></td>
	<td width="5%" rowspan="2"><span class="Libelle">Qte anomalie </span></td>
	<td width="5%" rowspan="2"><span class="Libelle">Type anomalie </span></td>
	<td  width="5%"  align="center"><span class="Libelle">Prix Unitaires</span></td>
        <td width="5%"  align="center"><span class="Libelle">Prix Totale</span></td>
</tr>
<tr>
 <td width="5%" align="center"><span class="Libelle">P.U.H.T</span></td>
 <!--<td width="5%" align="center"><span class="Libelle">Taux TVA</span></td>-->
</tr>
<?php $const=array();
$reqart='select * from bemarched where beexe = '.$beexe.' and becod='.$becod.' order by beseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
$tot2 = 0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,4);
	$seqart=odbc_result($curart,3);
	$qterec=odbc_result($curart,5);
	$qteanom=(int) (odbc_result($curart,7));
	$typanom=odbc_result($curart,8);
	//$puht=odbc_result($curart,7);
	//$tva=odbc_result($curart,8);
	//$remise=odbc_result($curart,10);
	//$dl=odbc_result($curart,9);
	//$refart=odbc_result($curart,9);
	// les info du BC ::

//--------a prendre du contart------
$req_le1='select * from contd where contcod='.$contcod.' and contexe='.$contexe;
$res_le1= odbc_exec($cnx,$req_le1);
if ( odbc_num_rows($res_le1))
	{
	$reqartbc='select * from contd where contcod='.$contcod.' and contexe='.$contexe.' and exenum='.$exenum.' and artcod='.$codart;
	}
$req_le2='select * from contetrd where contcod='.$contcod.' and contexe='.$contexe;
$res_le2= odbc_exec($cnx,$req_le2);
if ( odbc_num_rows($res_le2))
{
	$reqartbc='select * from contetrd where contcod='.$contcod.' and contexe='.$contexe.' and exenum='.$exenum.' and artcod='.$codart;
}
//	$reqartbc='select * from contd where contcod='.$contcod.' and contexe='.$contexe.' and exenum='.$exenum.' and artcod='.$codart;
	$curartbc= odbc_exec($cnx,$reqartbc);
	$udart=odbc_result($curartbc,12);
	$puht=odbc_result($curartbc,9);
//	$tva=odbc_result($curartbc,8);
//	$remise=odbc_result($curartbc,10);
	$dl=odbc_result($curartbc,9);
	
	$req_qte='select olqte from old where contcod='.$contcod.' and contexe='.$contexe.' and olcod='.$olcod.' and olexe='.$olexe.' and artcod='.$codart;
	$res_qte= odbc_exec($cnx,$req_qte);
	$qteart=odbc_result($res_qte,1);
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
	//echo 'cc'.$nbct;
	
	// la selection des DAPP par article :
//	$reqdap1='select dpcod, dpexe from bcetre where olexe = '.$olexe.' and olcod='.$olcod;
//	$curdap1= odbc_exec($cnx,$reqdap1 );
//	$dpcod= odbc_result($curdap1,1);
//	$dpexe= odbc_result($curdap1,2);
	//echo "dp".$dpcod."exe".$dpexe;
	//DAPP
//	$reqdap='select dapcod, dapexe from dpetrd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and  artcod='.$codart;
//	$curdap= odbc_exec($cnx,$reqdap );
//	$dapcod= odbc_result($curdap,1);
//	$dapexe= odbc_result($curdap,2);
	$tot1 = $puht * $qterec;
        $tot2 = $tot2 + $tot1;
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/>
	<input type="hidden" name="nbart" value="<?php echo $nart;?>"/>
	<tr><td align="center"><?php echo $seqart;?></td><!--<td><?php //echo $dapcod;?></td><td><?php //echo $dapexe;?></td>-->
	<td align="center"><?php echo $codart;?></td><td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td><td align="center"><?php echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo number_format($qteart,0,',','.');?></td>
	<td><input type="text" name="qtrec<?php echo $nart;?>" value="<?php echo number_format($qterec,0,',','.');?>" size="5" align="right" disabled="disabled"/></td>
	<td><input type="text" name="qtanom<?php echo $nart;?>2" value="<?php echo number_format($qteanom,0,',','.');?>" size="5" align="right" disabled="disabled"/></td>
	<td align="right">&nbsp;<?php if($typanom==NULL)
	{
	echo' ';
	}
	if($typanom=='A')
	{
	echo'Avari';
	}
	if($typanom=='M')
	{
	echo'Manquant';
	}
	if($typanom=='N')
	{
	echo'Non conforme';
	}
	?>
	</select>	</td>
	<td align="right"><?php echo number_format($puht,3,',','.');?></td>
        <td align="right"><?php echo number_format($tot1,3,',','.');?></td>
	<!--<td align="right"><?php //echo $tva;?> %</td>-->
	</tr>
	<?php }
?>
        <tr>
	  <td colspan="5"><strong>Valeur totale du Bon d'entr&eacute;e : </strong></td>
	  <td colspan="13" align="right"><strong><?php echo number_format($tot2,3,',','.');?> DT</strong></td></tr>

	</table>
	</fieldset></td></tr></table>
<!--	</td></td>-->
	<!--<tr><td align="center">-->
<table align="center">
	<tr>
	<td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td><div align="center"><a href="edite_be_marche.php?code=<?php echo $becod;?>&exebe=<?php echo $beexe;?>" target="_blank">Imprimer</a></div></td></tr>
	<tr>
	<td><div align="center"><a href="edite_be_marche.php?code=<?php echo $becod;?>&exebe=<?php echo $beexe;?>" target="_blank"><img src="../images/imprimante.gif" alt="Imprim&eacute;" height="15"/></a></div></td>
	</tr>
</table><!--</td></tr>

</table>
</td></tr></table>-->

</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>