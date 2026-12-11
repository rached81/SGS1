<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$code=$_REQUEST['code'];
$exeoff=$_REQUEST['exeoff'];
//-- OFFETRE --
$reqof=" Select * from offetre where offcod=".$code." and offexe=".$exeoff;
$curof= odbc_exec($cnx,$reqof);
$dpcod= odbc_result($curof,3);
$dpexe= odbc_result($curof,4);
$frscod= odbc_result($curof,5);
$datoff= odbc_result($curof,6);
$numoff= odbc_result($curof,9);
$offnote= odbc_result($curof,10);
$dvalidoff= odbc_result($curof,11);
$mpaioff= odbc_result($curof,12);
$mlivoff= odbc_result($curof,13);
$codoper =odbc_result($curof,7);
$exeoper =odbc_result($curof,8);
$reffrs =odbc_result($curof,14);
//$totrem =odbc_result($curof,15);
$devcod =odbc_result($curof,16);
$fob =odbc_result($curof,17);
$emb =odbc_result($curof,18);
$tep =odbc_result($curof,19);
$daterec =odbc_result($curof,20);
$offdfac =odbc_result($curof,21);

//echo "----".$daterec."----";
// --- Mise en forme des dates ----
$aaoff=substr($datoff,0,4);
$mmoff=substr($datoff,4,2);
$jjoff=substr($datoff,6,2);

$aaoffval=substr($dvalidoff,0,4);
$mmoffval=substr($dvalidoff,4,2);
$jjoffval=substr($dvalidoff,6,2);

$aadaterec=substr($daterec,0,4);
$mmdaterec=substr($daterec,4,2);
$jjdaterec=substr($daterec,6,2);

$aaoffdfac=substr($offdfac,0,4);
$mmoffdfac=substr($offdfac,4,2);
$jjoffdfac=substr($offdfac,6,2);

//////////////////////////////////////////////
$reqdp="select * from dpetre where dpexe = ".$dpexe." and dpcod=".$dpcod;
$curdp= odbc_exec($cnx,$reqdp);
$tcvalide =odbc_result($curdp,13);
if($tcvalide!=0)
{
?>
	<script language="javascript">
	alert("Impossible de modifier cette offre : le TC est d&eacute;jas valid&eacute; ");
	window.location = 'ges_off_etr.php';
	</script>
<?php }
else
{
//////////////////////////////////////////////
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

if(isset($_POST['modifier']))
{
$login=$_SESSION['login'];
$nba=$_POST['nbart'];
$mpai=$_POST['mpai'];
$mliv=$_POST['mliv'];
$dvalid=$_POST['d'];

$daterec=$_POST['daterec'];

$note=$_POST['obs'];
$reffrs1=$_POST['reffrs'];
//$frmtotrem=$_POST['totrem'];
$devise=$_POST['devise'];
$fob=$_POST['fob'];
$emb=$_POST['emb'];
$tep=$_POST['tep'];

$datfpro=$_POST['datfpro'];

$datfpro1=substr($datfpro,6,4).substr($datfpro,3,2).substr($datfpro,0,2);

$dvalid1=substr($dvalid,6,4).substr($dvalid,3,2).substr($dvalid,0,2);
//echo $nba." ee".$fr;
$daterecval=substr($daterec,6,4).substr($daterec,3,2).substr($daterec,0,2);

//suuuuuuuuuuuuuppp$daterecval=$aadaterec.$mmdaterec.$jjdaterec;
//echo $daterecval;

	if (empty($mpai)||empty($mliv))
	{
	?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	//mise à jour op&eacute;ration
	if($nbopr==0)
	$reqopr="insert into operat values(".$codoper.", '".$dateacc1."','offe','".$login."', 'm',".$exeoper.")";
	else 
	$reqopr="update operat set opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$codoper." and opetyp='m' and opeexe=".$exeoper;
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	
//------------provisoire-------------------
/*	//---------DEVCOD------
	$reqmax="SELECT MAX(DEVCOD) FROM DEVISE where DEVEXE=".$_SESSION['exe'];
	$resmax= odbc_exec($cnx,$reqmax);

	$nbmax= odbc_result($resmax,1);
	$nbmax=$nbmax+1;

	//cr&eacute;ation de la devise
	$reqdev="INSERT INTO DEVISE VALUES (".$nbmax.", ".$_SESSION['exe']." , '".$devise."', '".$dateacc1."', ".$codoper." , ".$_SESSION['exe']." , 1 )";
	echo $reqdev;
	$resdev= odbc_exec($cnx,$reqdev);
*/
//------------fin provisoire-------------------


	//mise à jour  devise
	$reqdev="update DEVISE set devlib='".$devise."' where devexe=".$exeoff." and devcod=".$devcod;
	$resdev= odbc_exec($cnx,$reqdev );

	//mise à jour de l'offre
	$req="update offetre set offnote='".$note."' , offref='".$reffrs1."' , offdvalid='".$dvalid1."', mpaicod=".$mpai.", mlivcod=".$mliv." , OFFREM =0 , DEVCOD=".$devcod." , OFFDREC='".$daterecval."' , OFFFOB=".$fob." , OFFEMB=".$emb." , OFFTEP=".$tep." , OFFDFAC='".$datfpro1."' where offcod=".$code." and offexe=".$exeoff;
	$cur= odbc_exec($cnx,$req );
//	echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="maj_off_etr.php?code='.$code.'&exeoff='.$exeoff.'" class="van">Essayez de nouveau</a>';
	}
	else
	{
		//Mise à jour du d&eacute;tail de l'offre
		for ($k=1; $k<=$nba; $k++)
		{
			$codart="art".$k;
			$qtfrs="qtfrs".$k;
			$puht="puht".$k;
			$tva="tva".$k;
//			$taux="taux".$k;
//			$marque="marque".$k;
			$pays="pays".$k;
//			$remise="remise".$k;
			$dl="dl".$k;

			$codart1=$_POST[$codart];
			$qtfrs1=$_POST[$qtfrs];
			if(empty($_POST[$qtfrs])) $qtfrs1=0;
			$puht1=$_POST[$puht];
			if(empty($_POST[$puht])) $puht1=0;
			$dl1=$_POST[$dl];
			if(empty($_POST[$dl])) $dl1=0;
			
//			$remise1=$_POST[$remise];
//			if(empty($_POST[$remise])) $remise1=0;
			
//			$marque1=$_POST[$marque];
			$pays1=$_POST[$pays];
			$tva1=$_POST[$tva];
			if(empty($_POST[$tva])) $tva1=0; //add
//			$reqart="update offetrd set offqte=".$qtfrs1." , offpuht =".$puht1." , offrem=".$remise1." , offtva=".$tva1.", artmarq='".$marque1."', artdl=".$dl1." where offcod=".$code." and offexe=".$exeoff." and artcod=".$codart1;
			$reqart="update offetrd set offqte=".$qtfrs1." , offpuht =".$puht1." , offrem= 0 , offtva=".$tva1.", artmarq='', artdl=".$dl1.", OFFPAYS='".$pays1."' where offcod=".$code." and offexe=".$exeoff." and artcod=".$codart1;
		$curart= odbc_exec($cnx,$reqart );
		//echo $reqart;		
		}
		?>
		<script language="JavaScript">
			window.location='maj_off_etr.php?code='+<?php  echo $code;?>+'&exeoff='+<?php  echo $exeoff;?>;
		</script>
<?php }

	}
}
?>
<head>
<title>Mise à jour off</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(code,exe) { 
window.location = 'maj_off_etr.php?code='+code+'&exeoff='+exe;
}

function JSRetour() { 
window.location='ges_off_etr.php';
}
</script>
</head>

<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr>
		<td><div align="center" class="Titre_bleu"><p>Mise &agrave; jour  d'une offre fournisseur Etranger </p></div> <p>&nbsp;</p></td>
	</tr>
</table>

<table width="100%">
	<tr><td>
<table width="100%" align="left">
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
</table></fieldset>
	
</td></tr></table></td></tr>
	<tr><td><table width="100%" align="left">
	<tr><td>
	<fieldset>
	<legend>Offre : </legend>
	<table width="100%">
	<tr>
	<td width="15%"><span class="Libelle"> Num&eacute;ro offre: </span></td>
	<td width="15%"><input type="text" name="numoff1" value="<?php echo $numoff;?>" size="10" disabled="disabled"/></td>
	<td width="15%"><span class="Libelle"> Exercice </span></td>
	<td width="24%"><input type="text" name="exeoff" value="<?php echo $exeoff;?>" size="10" disabled="disabled"/></td>
	<td width="16%"><span class="Libelle">Date de cr&eacute;ation :</span></td>
	<td width="15%"><input type="text" name="datoff" value="<?php echo $jjoff.'/'.$mmoff.'/'.$aaoff;?>"  size="10" disabled="disabled"/></td>
	</tr>
	  <tr>
        <td><span class="Libelle"> Fournisseur: </span></td>
	    <td><select name="frs" disabled="disabled">
	    <?php $reqfrs="select * from frs where frscod =".$frscod;
	$curfrs1= odbc_exec($cnx,$reqfrs);
	$nomfr= odbc_result($curfrs1,2);
	echo '<option value="'.$frcod.'">'.$nomfr.'</option>';
	?>
          </select></td>
	    <td><span class="Libelle">R&eacute;f&eacute;rence Frs</span></td>
	    <td><input type="text" name="reffrs" value="<?php echo $reffrs;?>"  size="10" maxlength="10"/></td>
	    <td><span class="Libelle">Date de mise &agrave; jour: </span></td>
	    <td><input type="text" name="datemaj" value="<?php echo $datem;?>" size="10" disabled="disabled"/></td>
	  </tr>
	  <tr>
	    <td><span class="Libelle"> Date de r&eacute;ception</span></td>
	    <td><input type="text" name="daterec" value="<?php echo $jjdaterec.'/'.$mmdaterec.'/'.$aadaterec;?>"  size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=daterec','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	    <td><span class="Libelle">Date Facture</span></td>
	    <td><input type="text" name="datfpro" value="<?php echo $jjoffdfac.'/'.$mmoffdfac.'/'.$aaoffdfac;?>"  size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=datfpro','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	    <td><span class="Libelle">Offre valable au :</span></td>
	    <td><input type="text" name="d" readonly="readonly" size="10" value="<?php echo $jjoffval.'/'.$mmoffval.'/'.$aaoffval;?>"/>
      <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	  </tr>
		<tr>
			<td>&nbsp;<span class="Libelle">Devise :</span></td>
			<td><select name="devise" size="1">
				  <option value="EUR">01 - EUR</option>
			</select></td>
			<td><span class="Libelle">Mode de paiement:</span></td>
			<td><select name="mpai"/>
            <option value=""> </option>
            <?php $reqmpai="select * from modpai where MPAICOD >= 10 order by MPAICOD";
	//echo $req;
	$curmpai= odbc_exec($cnx,$reqmpai);
	while (odbc_fetch_row($curmpai))     
	{
		$codmpai =odbc_result($curmpai,1);
		$nommpai =odbc_result($curmpai,2);	
		if($mpaioff != $codmpai)	
		echo'<option value="'.$codmpai.'">'.$codmpai.'-'.$nommpai.' </option>';
		else
		echo'<option value="'.$codmpai.'" selected="selected">'.$codmpai.'-'.$nommpai.' </option>';
	}
	?></td>
			<td><span class="Libelle">Mode de livraison :</span></td>
			<td><select name="mliv"/>
            <option value=""> </option>
            <?php $reqmliv="select * from modliv where MLIVCOD >= 10 order by MLIVCOD";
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
	    <td><input type="text" name="obs" value="<?php echo trim($offnote);?>"/></td>
	    <td></td>
	    <td></td>
	    <td>&nbsp;</td>
	    <td>&nbsp;</td>
	  </tr>
		<tr>
			<td><span class="Libelle">FOB</span></td>
			<td><input type="text" name="fob" value="<?php echo $fob;?>" size="10"></td>
			<td><span class="Libelle">EMB</span></td>
			<td><input type="text" name="emb" value="<?php echo $emb;?>" size="10"></td>
			<td><span class="Libelle">TEP</span></td>
			<td><input type="text" name="tep" value="<?php echo $tep;?>" size="10"></td>
		</tr>
	</table>
	</fieldset></td></tr></table></td></tr>


	<tr><td width="100%"><table width="100%">
	<tr><td>
<fieldset>
<legend>D&eacute;tail : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="3%"><span class="Libelle"> N&deg;</span></td>
		<td width="6%"><span class="Libelle">Code</span></td>
		<td width="19%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="29%"><span class="Libelle">D&eacute;singation</span></td>
		<td width="5%"><span class="Libelle">U.D</span></td>
		<td width="5%"><span class="Libelle">Quantit&eacute; command </span></td>
		<td width="2%"><span class="Libelle">Quantit&eacute; four </span></td>
		<td width="9%"><span class="Libelle">P U HTVA</span></td>
		<td width="5%"><span class="Libelle">Taux taxe</span></td>
		<td width="10%" ><span class="Libelle">Pays Origine</span></td>
		<td width="7%"><span class="Libelle">D&eacute;lais de Livraison</span></td>
	</tr>
<?php $const=array();
$reqart='select * from offetrd where offexe = '.$exeoff.' and offcod='.$code.' order by offseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,5);
//	$udart=odbc_result($curart,6);
	$seqart=odbc_result($curart,3);
	$qteart= (int) odbc_result($curart,4);
	$puhtart=odbc_result($curart,6);
//	$tvaart=odbc_result($curart,7);
	$tva=odbc_result($curart,7);
//	$marqart=odbc_result($curart,9);
	$paysart=odbc_result($curart,9);
	$dlart=odbc_result($curart,10);
//	$remise=odbc_result($curart,11);
	$pays=odbc_result($curart,12);

	$nart=$nart+1; 
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib);
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = odbc_result($curlib,24);
		$udart=odbc_result($curlib,6);

	}
	$reqcom='select QTECOM from dpetrd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and artcod ='.$codart;
	$curcom= odbc_exec($cnx,$reqcom);
	$qtecom= (int) odbc_result($curcom,1);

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

	$requd="select * from udist where udcod =".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$ud = odbc_result($curud,2);
		$tail = odbc_result($curud,4);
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
	<tr>
	<td align="center"><?php echo $seqart;?></td>
	<td><?php echo $codart;?></td>
	<td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td>
	<td><?php if($udart==01) echo $ud;
											else echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo $qtecom;?></td>
	<td><input type="text" name="qtfrs<?php echo $nart;?>" value="<?php echo $qteart;?>"  maxlength="9" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="text" name="puht<?php echo $nart;?>" value="<?php echo $puhtart;?>" maxlength="15" size="7" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<!--<td><select name="tva<?php //echo $nart;?>">
	<?php /*
	$reqtva="select * from typtva order by TTVATAUX";
	//echo $reqtva;
	$curtva= odbc_exec($cnx,$reqtva);
	while (odbc_fetch_row($curtva))     
	{
		$codtva =odbc_result($curtva,1);
		$nomtva =odbc_result($curtva,4);
		if ($codtva==$tvaart)		
		echo'<option value="'.$codtva.'" selected="selected">'.$nomtva.'% </option>';
		else
		echo'<option value="'.$codtva.'">'.$nomtva.'% </option>';
	}*/
	?>
	
	</select>	</td>-->
	<td><input type="text" name="tva<?php echo $nart;?>" value="<?php echo $tva;?>" size="5" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
	<td><input type="text" name="pays<?php echo $nart;?>" maxlength="3" value="<?php echo $pays;?>" size="10"/></td>
	<td><input type="text" name="dl<?php echo $nart;?>" value="<?php echo $dlart;?>" size="2" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
	J</td>
	</tr>
	
	<?php }
?>
	<tr>
		<td colspan="11">&nbsp;</td>
<?php //echo $totrem;?>
	</tr>
	</table>
	</fieldset></td></tr></table></td></tr>
	<tr><td>
	<table width="95%">
	<tr><td width="45%" align="right"><input type="submit" name="modifier" value="Modifier"/></td>
	<td width="5%">&nbsp;</td>
 <td width="7%"><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exe;?>);"></td>
 <td width="3%">&nbsp;</td>
 <td width="35%" align="left"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
 	</table>
 </td></tr>
</table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
<?php } ?>