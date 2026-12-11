<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
//$exedp= $_SESSION['exe'];
//echo $dateacc;
$chercher=0;
$codedp='';
$frsc=0;
if(!empty($_REQUEST['frs']))
{
	$chercher=1;
	$codedp=$_REQUEST['code'];
	$exedp=$_REQUEST['exedp'];
	$frsc=$_REQUEST['frs'];
	
	//nombre des offres d&eacute;ja r&eacute;&ccedil;u pour cette DP
	$reqof="select count(*) from offe where dpcod =".$codedp." and dpexe=".$exedp;
	$curof= odbc_exec($cnx,$reqof);
	$nbof= odbc_result($curof,1);
	
	//nombre des fournisseurs choisis dans cette DP
	$req1="select count(*) from dpfrs where dpcod =".$codedp." and dpexe=".$exedp;
	$cur1= odbc_exec($cnx,$req1);
	$nb1= odbc_result($cur1,1);
}


if(isset($_POST['valider']))
{
$login=$_SESSION['login'];
$coddp=$_POST['codedp'];
$exedp=$_POST['exedp'];
$exedp_1=$_POST['exedp_1'];

$nba=$_POST['nbart'];
$fr=$_POST['frs'];
$reffrs=$_POST['reffrs'];
$numoff=$_POST['numoff'];
$mpai=$_POST['mpai'];
$mliv=$_POST['mliv'];
$dvalid=$_POST['d'];

$dliv=$_POST['dl'];
if(empty($_POST['dl'])) $dliv=0;

$note=$_POST['obs'];
$exeoff=$_SESSION['exe'];;
$offcod=$_POST['offcod'];
//$dateoff=$_POST['datoff'];
$daterec=substr($_POST['d2'],6,4).substr($_POST['d2'],3,2).substr($_POST['d2'],0,2);
$codop=$_POST['codop'];
$totrem=$_POST['totrem'];
//$qtfrs1=$_POST[$qtfrs];
if(empty($_POST['totrem'])) $totrem=0;
$dvalid1=substr($dvalid,6,4).substr($dvalid,3,2).substr($dvalid,0,2);
//$dateoff1=substr($dateoff,6,4).substr($dateoff,3,2).substr($dateoff,0,2);
//echo $nba." ee".$fr;
	if (empty($fr)||empty($mpai)||empty($mliv))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//echo $codop;
//echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop.", '".$dateacc1."','offe','".$login."', 'a',".$_SESSION['exe'].")";
	//echo $reqopr;//
	$curoper= odbc_exec($cnx,$reqopr);
	
	//cr&eacute;ation de l'offre
	$req="insert into offe values (".$offcod." , ".$_SESSION['exe']." , ".$coddp." , ".$exedp_1." , ".$fr.",'".$dateacc1."',".$codop." , ".$_SESSION['exe']." , ".$numoff.",'".$note."' , '".$dvalid1."',".$mpai." , ".$mliv." , '".$reffrs."' , ".$totrem.", ".$dliv." , '".$daterec."')";
	$cur= odbc_exec($cnx,$req );
//	echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_off.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
		//cr�ation du d�tail de l'offre
		for ($k=1; $k<=$nba; $k++)
		{
			$codart="art".$k;
			$qtfrs="qtfrs".$k;
			$puht="puht".$k;
			$tva="tva".$k;
			$remise="remise".$k;
			$marque="marque".$k;
			$fodec="fodec".$k;
			//$dl="dl".$k;

			$codart1=$_POST[$codart];
			$qtfrs1=$_POST[$qtfrs];
			if(empty($_POST[$qtfrs])) $qtfrs1=0;
			$fodec1=$_POST[$fodec];
			if($fodec1==01) 
				$fodec1=0;
			else
				$fodec1=1;
			$puht1=$_POST[$puht];
			if(empty($_POST[$puht])) $puht1=0;
			//$dl1=$_POST[$dl];
			//if(empty($_POST[$dl])) $dl1=0;
			$remise1=$_POST[$remise];
			if(empty($_POST[$remise])) $remise1=0;
			$marque1=$_POST[$marque];
			$tva1=$_POST[$tva];

			$req_ins_off="insert into offd values (".$offcod." , ".$_SESSION['exe']." , ".$k." , ".$qtfrs1." , ".$codart1." , ".$puht1." , ".$tva1." , 0 , '".$marque1."' , ".$dliv." , ".$remise1." , ".$fodec1." , 0 )"; //ajout du 0 à la fin ok
			$cur_ins_offd= odbc_exec($cnx,$req_ins_off );
		}
		?>
		<script language="JavaScript">
			window.location='ges_off.php';
		</script>
<?php }

	}
}
?>
<head>
<title>Ajout off Local</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_off.php';
}

function JSRetour() { 
window.location='ges_off.php';
}

function JSVerifoff(code,exe) { 
var frs=document.frm.frs.value;
window.location='nouv_off.php?code='+code+'&exedp='+exe+'&frs='+frs;
}

</script>
</head>


<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<?php
if(isset($_POST['chercher']))
{
$login=$_SESSION['login'];
$codedp=$_POST['codedp'];
$exedp=$_POST['exedp'];
$exedp_1=$_POST['exedp'];
$chercher=1;

if (empty($codedp)||empty($exedp))
{
$chercher=0;
?>
	<script language="JavaScript">
	alert("Veuillez v&eacute;rifier les donn&eacute;es ");
	</script>
<?php }
else
{	
	//echo 'recherche';
	//echo $chercher;
	/*
			tester si le numero de la DP saisi existe bou non 
	*/
   // die($exedp);
	$reqexit="select count(*) from dpe where dpcod =".$codedp." and dpexe=".$exedp;
	$curexit= odbc_exec($cnx,$reqexit);
	//echo $reqexit;
	$nbexit= odbc_result($curexit,1);
	if($nbexit<1)
	{
	$chercher=0
	?>
		<script language="JavaScript">
		alert("DP inexistante !! ");
		</script>
	<?php }
	else
	{
	//nombre des offres d&eacute;ja r&eacute;&ccedil;u pour cette DP
	$reqof="select count(*) from offe where dpcod =".$codedp." and dpexe=".$exedp;
	$curof= odbc_exec($cnx,$reqof);
	$nbof= odbc_result($curof,1);
	
	//nombre des fournisseurs choisis dans cette DP
	$req1="select count(*) from dpfrs where dpcod =".$codedp." and dpexe=".$exedp;
	$cur1= odbc_exec($cnx,$req1);
	$nb1= odbc_result($cur1,1);
	// il faut que le nombre des offres re&ccedil;ues soit inf&eacute;rier à celui des fournisseurs contact&eacute;!!!!!!!
	//non !! il se peut que le fournisseur depose plus q'un offre
	/*if($nbof >= $nb1)
	{
	?>
		<script language="JavaScript">
		alert("Tout les offres de cette DP sont re&ccedil;u ! ");
		window.location='nouv_off.php';
		</script>
	<?php }*/
	// si tc valid&eacute; => impossible de cr&eacute;er autre offres
	$reqdpv="select tcvalide  from dpe where dpcod =".$codedp." and dpexe=".$exedp;
	$curdpv= odbc_exec($cnx,$reqdpv);
	$tcv= odbc_result($curdpv,1);
	
	if($tcv == 1)
	{
	?>
		<script language="JavaScript">
		alert("Le tableau comparatif de cette DP a &eacute;t&eacute; valid&eacute; ! ");
		window.location='nouv_off.php';
		</script>
	<?php }	
	}	
}	
}
?>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Prise en charge d'une offre fournisseur </p></div><br></td></tr>
</table>
<!--<tr><td>-->

<table width="90%" align="center"><tr><td width="100%">
<fieldset>
<legend>DP :</legend>
<table width="100%">	
  <tr>
    <td width="22%"><span class="Libelle"> Num DP: </span></td>
    <td width="20%">
	<input type="text" name="codedp" value="<?php echo $codedp;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	<td width="26%">
	<input type="hidden" name="exedp_1" value="<?php echo $exedp_1;?>">
	<select name="exedp">
            <option value="<?php echo $exeacc-2;?>"><?php echo $exeacc -2;?></option>
		<option value="<?php echo $exeacc-1;?>"><?php echo $exeacc -1;?></option>
		<option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option>
	</select></td>
	</tr>
	<?php if($chercher==0)
	{
	?>
	  <tr><td colspan="6"><br>
	  			<table align="center" width="60%">
					<tr align="center">
						<td><input type="submit" name="chercher" value="Chercher"/></td>
						<td><input type="button" name="annuler1" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
						<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
					</tr>
				</table>
	  </td></tr>
	  </table>
	</fieldset></td></tr></table></td></tr>
  	<?php }
	else
	{
	$reqdp="select * from dpe where dpcod =".$codedp." and dpexe=".$exedp;
	$curdp= odbc_exec($cnx,$reqdp);
	$mpai= odbc_result($curdp,10);
	$mliv= odbc_result($curdp,11);
	?>
	</table></fieldset></td></tr></table>
	</td></tr>
	<tr><td width="100%" align="center">
	<table width="90%" align="center"><tr><td width="100%">
	<fieldset>
	<legend>Offre : </legend>
	<table width="100%"><tr>
	  <td width="15%" align="left"><span class="Libelle"> Num&eacute;ro offre: </span></td>
	  <td width="16%" align="left">
	  <input type="text" name="numoff1" value="<?php echo $nbof+1;?>" size="10" disabled="disabled"/>
	  <input type="hidden" name="numoff" value="<?php echo $nbof+1;?>"/></td>
	<td width="3%">&nbsp;</td>
	<td width="17%" align="left"><span class="Libelle"> Exercice </span></td>
	<td width="17%" align="left"><input type="text" name="exeoff" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"  size="10"/></td>
	<td width="16%" align="left"><span class="Libelle">Offre valable au :</span></td>
	<td width="16%" align="left"><input type="text" name="d" readonly="readonly" size="10"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a> </td>
	</tr>
	  <tr>
        <td align="left"><span class="Libelle"> Fournisseur: </span></td>
	    <td align="left"><select name="frs" ><!--onChange="Javascript:JSVerifoff(<?php // echo $codedp;?>,<?php // echo $exedp;?>);"-->
	      <option> </option>
            <?php // le fournisseur peut d&eacute;poser plus qu'un offre 
	//$reqfrs="select * from dpfrs where dpcod =".$codedp." and dpexe=".$exedp." and frscod not in (select frscod from offe where dpcod = ".$coddp." and dpexe =".$exedp.")order by frsnum";
	$reqfrs="select * from dpfrs where dpcod =".$codedp." and dpexe=".$exedp." order by frsnum";
	//echo $reqfrs;
	$curfrs= odbc_exec($cnx,$reqfrs);
	while (odbc_fetch_row($curfrs))
	{
		$frcod = odbc_result($curfrs,3);
		$frnum = odbc_result($curfrs,4);
		$reqfrs1="select frsnom from frs where frscod =".$frcod;
		$curfrs1= odbc_exec($cnx,$reqfrs1);
		$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
		if($frsc==0)
		echo '<option value="'.$frcod.'">'.$frcod.' - '.$nomfr.'</option>';
		else
		{
			if($frcod==$frsc)
			echo '<option value="'.$frcod.'" selected="selected">'.$frcod.' - '.$nomfr.'</option>';
			else
			echo '<option value="'.$frcod.'">'.$frcod.' - '.$nomfr.'</option>';
		}
	}
	?>
          </select>        </td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">R&eacute;f&eacute;rence Frs Offre </span></td>
	    <td align="left"><input type="text" name="reffrs" value="" maxlength="20" size="15"/></td>
	    <td align="left"><span class="Libelle">Date de reception</span></td>
	    <td align="left"><input type="text" name="d2" value="<?php echo $dateacc;?>"  size="10"/>
	      <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d2','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt="r" border="0"/></a> </td>
	  </tr>
	  <tr>
        <td align="left"><span class="Libelle">Observation:</span></td>
	    <td align="left"><input type="text" name="obs" value=""/></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Mode de paiement:</span></td>
	    <td align="left"><select name="mpai"/>
	      
          <option value=""> </option>
          <?php $reqmpai="select * from modpai where MPAICOD<10 order by MPAICOD";
	//echo $req;
	$curmpai= odbc_exec($cnx,$reqmpai);
	while (odbc_fetch_row($curmpai))     
	{
		$codmpai =odbc_result($curmpai,1);
		$nommpai =odbc_result($curmpai,2);	
		if($mpai==$codmpai)
		echo'<option value="'.$codmpai.'" selected="selected">'.$codmpai.'-'.$nommpai.' </option>';
		else
		echo'<option value="'.$codmpai.'">'.$codmpai.'-'.$nommpai.' </option>';
	}
	?></td>
	    <td align="left"><span class="Libelle">Mode de livraison :</span></td>
	    <td align="left"><select name="mliv"/>
	      
          <option value=""> </option>
          <?php $reqmliv="select * from modliv where MLIVCOD <10 order by MLIVCOD";
		//echo $req;
		$curmliv= odbc_exec($cnx,$reqmliv);
		while (odbc_fetch_row($curmliv))     
		{
			$codmliv =odbc_result($curmliv,1);
			$nommliv =odbc_result($curmliv,2);
			if($mliv==$codmliv)
			echo'<option value="'.$codmliv.'"  selected="selected">'.$codmliv.'-'.$nommliv.' </option>';
			else
			echo'<option value="'.$codmliv.'">'.$codmliv.'-'.$nommliv.' </option>';
		}
	?></td>
	  </tr>
	  <tr>
	    <td align="left"><span class="Libelle">Delais de livraison:</span></td>
	    <td align="left"><input type="text" name="dl" value=""  size="10" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/> 
	     <span class="Libelle"> Jours</span> </td>
	    <td>&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    </tr>
	</table>
	</fieldset></td></tr></table></td></td>
	<?php
	if(!empty($_REQUEST['frs']))
	{
	$frs=$_REQUEST['frs'];
	$reqverif="select count(*) from offe where dpcod =".$codedp." and dpexe =".$exedp." and frscod=".$frs;
	$curverif=odbc_exec($cnx,$reqverif);
	$nboffvrif=odbc_result($curverif,1);
	if($nboffvrif>0)
	{
	?>
	<tr><td class="rouge">il existe d&eacute;jas un offre pour ce fournisseur </td></tr>
	
	<?php
	}	
	}
	?>
	<tr><td width="100%">
	<table width="100%" align="center"><tr><td width="100%">
	<fieldset><legend>D&eacute;tail : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%" rowspan="2"><span class="Libelle"> N&deg;</span></td>
	<td width="6%" rowspan="2"><span class="Libelle">Code</span></td>
	<td width="16%" rowspan="2"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="25%" rowspan="2"><span class="Libelle">D&eacute;singation</span></td>
	<td width="5%" rowspan="2"><span class="Libelle">U.D</span></td>
	<td width="7%" rowspan="2"><span class="Libelle">Quantit&eacute; comm </span></td>
	<td width="6%" rowspan="2"><span class="Libelle">Quantit&eacute; disp</span></td>
	<td colspan="3"><span class="Libelle">Prix Unitaires</span></td>
	<td width="5%" rowspan="2"><span class="Libelle">Taux remise</span></td>
	<td width="8%" rowspan="2"><span class="Libelle">Marque</span></td>
</tr>
<tr align="center">
	<td width="5%"><span class="Libelle">H.TVA</span></td>
	<td width="2%"><span class="Libelle">Fodec</span></td>
	<td width="3%"><span class="Libelle">Taux TVA</span></td>
</tr>
<?php $const=array();
$reqart='select * from dpd where dpexe = '.$exedp.' and dpcod='.$codedp.' order by dpseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,5);
	$udart=odbc_result($curart,6);
	$seqart=odbc_result($curart,7);
	$qteart=odbc_result($curart,8);
	$refart=odbc_result($curart,9);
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
	<td><?php echo $artlib;?></td><td><?php if($udart==01) echo $ud;
											else echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo (int) $qteart;?></td>
	<td><input type="text" name="qtfrs<?php echo $nart;?>" value="<?php echo (int) $qteart;?>" size="8" align="right" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="text" name="puht<?php echo $nart;?>" value="" size="6" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="radio" name="fodec<?php echo $nart;?>" value="01" checked="checked">0 <input type="radio" name="fodec<?php echo $nart;?>" value="02">1 </td>
	<td><select name="tva<?php echo $nart;?>">
      <?php $reqtva="select * from typtva order by TTVATAUX";
	//echo $req;
	$curtva= odbc_exec($cnx,$reqtva);
	while (odbc_fetch_row($curtva))     
	{
		$codtva =odbc_result($curtva,1);
		$nomtva =odbc_result($curtva,4);		
		echo'<option value="'.$codtva.'">'.$nomtva.'% </option>';
	}
	?>
    </select></td>
	<td><input type="text" name="remise<?php echo $nart;?>" value="" size="2" maxlength="2" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>%</td>
	<td><input type="text" name="marque<?php echo $nart;?>" value="" size="10"/></td>
	</tr>
	
	<?php }


$reqcode="select max(offcod) from offe where offexe=".$_SESSION['exe'];
$curcode= odbc_exec($cnx,$reqcode);
$offcod =odbc_result($curcode,1);
$offcod=$offcod+1;
//echo $codop;
echo "<input type=\"hidden\" name=\"offcod\" value=\"{$offcod }\"/>";
?>
<tr><td colspan="3"><strong>Remise : <input type="text" name="totrem" value="" size="5" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>%</strong></td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td align="right">&nbsp;</td>
<td colspan="2">&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>
	</table>
	</fieldset></td></tr>
	
	</table></td></td>
	<tr><td align="center"><table align="center"><tr><td align="center"><input type="submit" name="valider" value="Valider"/></td><td>&nbsp;</td><td><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"></td><td>&nbsp;</td><td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td>&nbsp;</td></tr></table></td></tr>
<?php 
}
?>

</table>
</td></tr></table>

</form>
<br><table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>