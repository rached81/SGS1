<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$code=$_REQUEST['code'];
$exeoff=$_REQUEST['exeoff'];
$reqof=" Select * from offe where offcod=".$code." and offexe=".$exeoff;
$curof= odbc_exec($cnx,$reqof);
$dpcod= odbc_result($curof,3);
$dpexe= odbc_result($curof,4);
$frscod= odbc_result($curof,5);
$datoff= odbc_result($curof,6);
$datrecoff= odbc_result($curof,17);
$numoff= odbc_result($curof,9);
$offnote= odbc_result($curof,10);
$dvalidoff= odbc_result($curof,11);
$mpaioff= odbc_result($curof,12);
$mlivoff= odbc_result($curof,13);
$codoper =odbc_result($curof,7);
$exeoper =odbc_result($curof,8);
$reffrs =odbc_result($curof,14);
$totremise =odbc_result($curof,15);
$dliv =odbc_result($curof,16);
$aaoff=substr($datrecoff,0,4);
$mmoff=substr($datrecoff,4,2);
$jjoff=substr($datrecoff,6,2);
$aaoffval=substr($dvalidoff,0,4);
$mmoffval=substr($dvalidoff,4,2);
$jjoffval=substr($dvalidoff,6,2);

//$exedp= $_SESSION['exe'];
//echo 'dd'.$dvalidoff;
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
<title>Mise à jour off</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(code,exe) { 
window.location = 'maj_off.php?code='+code+'&exeoff='+exe;
}
function JSRetour() { 
window.location='ges_off.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="110%"><tr><td width="95%"> <div align="center" class="Titre_bleu">
  <p>Consultation  d'une offre fournisseur </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="95%" align="left">
<tr><td>
<fieldset>
<legend>DP : </legend>
<table width="100%">	
  <tr>
    <td width="22%"><span class="Libelle"> Num DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp" value="<?php echo $dpcod;?>" size="10" disabled="disabled"/>	</td><td width="5%"></td>
	<td width="27%"><span class="Libelle">Exercice DP :</span> </td>
	<td width="26%"><select name="exedp" disabled="disabled">
	<option value="<?php echo $dpexe;?>" selected="selected"><?php echo $dpexe;?></option></select>
	</td>
	</tr>
	</table></fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend>Offre : </legend>
	<table width="100%"><tr>
	  <td width="15%"><span class="Libelle"> Num&eacute;ro offre: </span></td>
	  <td width="16%">
	  <input type="text" name="numoff1" value="<?php echo $numoff;?>" size="10" disabled="disabled"/>		</td>
	<td width="3%">&nbsp;</td>
	<td width="17%"><span class="Libelle"> Exercice </span></td>
	<td width="17%"><input type="text" name="exeoff" value="<?php echo $exeoff;?>" disabled="disabled"  size="10"/></td>
	<td width="16%"><span class="Libelle">Offre valable au :</span></td>
	<td width="16%"><input type="text" name="d" readonly="readonly" size="10" value="<?php echo $jjoffval.'/'.$mmoffval.'/'.$aaoffval;?>" disabled="disabled"/></td>
	</tr>
	  <tr>
        <td><span class="Libelle"> Fournisseur: </span></td>
	    <td>
	    <?php $reqfrs="select * from frs where frscod =".$frscod;
	$curfrs1= odbc_exec($cnx,$reqfrs);
	$nomfr= odbc_result($curfrs1,2);?>
	<input type="text" name="nonfrs" value="<?php echo $nomfr;?>" disabled="disabled" size="30"/>
	
         </td>
	    <td>&nbsp;</td>
	    <td><span class="Libelle"> R&eacute;f&eacute;rence fournisseur </span></td>
	    <td><input type="text" name="reffrs" value="<?php echo $reffrs;?>"  size="10" disabled="disabled"/></td>
	    <td><span class="Libelle"> Date de reception</span></td>
	    <td><input type="text" name="datoff" value="<?php echo $jjoff.'/'.$mmoff.'/'.$aaoff;?>"  size="10" disabled="disabled"/></td>
	  </tr>
	  <tr>
	    <td><span class="Libelle">Date de mise &agrave; jour: </span></td>
	    <td><input type="text" name="datemaj" value="<?php echo $datem;?>" size="10" disabled="disabled"/></td>
        <td>&nbsp;</td>
	    <td><span class="Libelle">Mode de paiement:</span></td>
	    <td>
		<?php $reqmpai="select * from modpai where MPAICOD=".$mpaioff;
	//echo $req;
	$curmpai= odbc_exec($cnx,$reqmpai);
	while (odbc_fetch_row($curmpai))     
	{
		$codmpai =odbc_result($curmpai,1);
		$nommpai =odbc_result($curmpai,2);	
			
		echo'<input type="text" name="mpai" value="'.$codmpai.'-'.$nommpai.'"/>';
	}
	?>        </td>
	    <td><span class="Libelle">Mode de livraison :</span></td>
	    <td><select name="mliv" disabled="disabled"/>
	      
            <option value=""> </option>
            <?php $reqmliv="select * from modliv";
		//echo $req;
		$curmliv= odbc_exec($cnx,$reqmliv);
		while (odbc_fetch_row($curmliv))     
		{
			$codmliv =odbc_result($curmliv,1);
			$nommliv =odbc_result($curmliv,2);
			if($mlivoff != $codmliv)
			echo'<option value="'.$codmliv.'">'.$codmliv.'-'.$nommliv.' </option>';
			else
			echo'<option value="'.$codmliv.'" selected="selected">'.$codmliv.'-'.$nommliv.' </option>';
		}
	?>        </td>
	  </tr>
	  <tr>
	    <td><span class="Libelle">Observation:</span></td>
	    <td><input type="text" name="obs" value="<?php echo $offnote;?>" disabled="disabled"/></td>
	    <td>&nbsp;</td>
	    <td><span class="Libelle">Delais  de livraison :</span></td>
	    <td><input type="text" name="dl" value="<?php echo $dliv;?>" size="10" disabled="disabled"/> 
	     <span class="Libelle"> Jours </span></td>
	    <td>&nbsp;</td>
	    <td>&nbsp;</td>
	    </tr>
	</table>
	</fieldset></td></tr></table></td></tr>
	<tr><td>
	<table width="100%"><tr><td>
	<fieldset>
	<legend>D&eacute;tail : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="2%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Code</span></td>
<td width="14%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
<td rowspan="2" width="20%" ><span class="Libelle">D&eacute;singation</span></td>

<td width="8%" rowspan="2" align="center"><span class="Libelle">Quantit&eacute; command </span></td>
<td width="8%" rowspan="2" align="center"><span class="Libelle">Quantit&eacute; fourniss </span></td>
<td colspan="3" align="center"><span class="Libelle">Prix Unitaires</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Taux remise</span></td>
<td width="7%" rowspan="2" align="center"><span class="Libelle">Marque</span></td>
</tr>
<tr>
 <td width="8%" align="center"><span class="Libelle">H.TVA</span></td>
 <td width="4%" align="center"><span class="Libelle">Fodec</span></td>
 <td width="4%" align="center"><span class="Libelle">Taux TVA</span></td>
</tr>
<?php $const=array();
$reqart='select * from offd where offexe = '.$exeoff.' and offcod='.$code.' order by offseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
$totht=0;
$tottc=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,5);
	//$udart=odbc_result($curart,6);
	$seqart=odbc_result($curart,3);
	$qteart=odbc_result($curart,4);
	$puhtart=odbc_result($curart,6);
	$tvaart=odbc_result($curart,7);
	$marqart=odbc_result($curart,9);
	$dlart=odbc_result($curart,10);
	$remise=odbc_result($curart,11);
	$fodec=odbc_result($curart,12);
	//echo 'tva'.$tvaart;
	//$refart=odbc_result($curart,9);
	$nart=$nart+1; 
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib);
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = odbc_result($curlib,24);
	}
	$reqcom='select QTECOM from dpd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and artcod ='.$codart;
	$curcom= odbc_exec($cnx,$reqcom);
	$qtecom= (int) odbc_result($curcom,1);

	//$requd="select * from udist where udcod =".$udart;
	//$curud= odbc_exec($cnx,$requd );
	//$row_Recordsetud = odbc_fetch_row($curud);
	//if ( $row_Recordsetud != null ) 
	//{
		//$ud = odbc_result($curud,2);
		//$tail = odbc_result($curud,4);
	//}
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
	<td><?php echo $artlib;?></td>
	<td align="right"><?php echo $qtecom;?></td>
	<td><input type="text" name="qtfrs<?php echo $nart;?>" value="<?php echo $qteart;?>" size="8" disabled="disabled"/></td>
	<td><input type="text" name="puht<?php echo $nart;?>" value="<?php echo number_format($puhtart,3,',','.');?>" size="7" disabled="disabled"/></td>
	<td>
	<?php 
	if($fodec==0)
	{
	?>
	<input type="radio" name="fodec<?php echo $nart;?>" disabled="disabled" value="01" checked="checked">0
	<input type="radio" name="fodec<?php echo $nart;?>" disabled="disabled" value="02">1
	<?php 
	}
	else
	{
	?>
	<input type="radio" name="fodec<?php echo $nart;?>" disabled="disabled" value="01" >0
	<input type="radio" name="fodec<?php echo $nart;?>" disabled="disabled" value="02" checked="checked">1
	<?php 
	}
	?>
	</td>
	<td><select name="tva<?php echo $nart;?>" disabled="disabled">
      <?php $reqtva="select * from typtva where TTVACOD=".$tvaart;
	//echo $req;
	$curtva= odbc_exec($cnx,$reqtva);
	$codtva =odbc_result($curtva,1);
	$nomtva =odbc_result($curtva,4);
	echo'<option value="'.$codtva.'">'.$nomtva.'% </option>';
	?>
    </select></td>
	<td><input type="text" name="remise" value="<?php echo $remise;?>" disabled="disabled" size="2"/>%</td>
	<td><input type="text" name="marque<?php echo $nart;?>" value="<?php echo $marqart;?>" size="10" disabled="disabled"/></td>
	</tr>
	<?php $totht= $totht + ($puhtart * $qteart*(1-($remise/100)));
	$tottc=$tottc+(($puhtart *(1+($nomtva/100)))*$qteart);
}
$totht=$totht*(1-$totremise/100);
?>
<tr><td colspan="3"><strong>Remise : <?php echo $totremise; ?> %</strong></td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td colspan="5"><strong>&nbsp;Total hors taxes = <?php echo number_format($totht,3,',','.');?></strong></td>

<?php //echo number_format($tottc,3,',','.');?>&nbsp;</tr>
	</table>
	</fieldset></td></tr></table></td></tr>
	<tr><td align="left">
    <table width="95%" align="center">
    	<tr>
            <td align="center"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
        </tr>
    </table></td></tr>
</table>
</td></tr></table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>