<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
//$exedp= $_SESSION['exe'];
//echo $dateacc1;

$chercher=0;
$codedp='';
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
$dvalid=$_POST['dvalid']; // date offre valable au
$note=$_POST['obs'];
$exeoff=$_SESSION['exe'];;
$offcod=$_POST['offcod'];
$dateoff=$_POST['datoff']; // date creation
$daterec=$_POST['daterec']; // date reception
$datefac=$_POST['datefpro']; // date facture proformat

$codop=$_POST['codop'];
//$totrem=$_POST['totrem'];
$devise=$_POST['devise'];
//$qtfrs1=$_POST[$qtfrs];
$fob=$_POST['fob'];
$emb=$_POST['emb'];
$tep=$_POST['tep'];

$dateoff1=substr($dateoff,6,4).substr($dateoff,3,2).substr($dateoff,0,2);
$dvalid1=substr($dvalid,6,4).substr($dvalid,3,2).substr($dvalid,0,2);
$drec1=substr($daterec,6,4).substr($daterec,3,2).substr($daterec,0,2);
$dfac1=substr($datefac,6,4).substr($datefac,3,2).substr($datefac,0,2);

//echo $nba." ee".$fr;
	if (empty($fr)||empty($mpai)||empty($mliv)||empty($daterec))
		  {
	?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop.", '".$dateacc1."','offe','".$login."', 'a',".$_SESSION['exe'].")";
	$curoper= odbc_exec($cnx,$reqopr);

	//---------DEVCOD------
	$reqmax="SELECT MAX(DEVCOD) FROM DEVISE where DEVEXE=".$_SESSION['exe'];
	$resmax= odbc_exec($cnx,$reqmax);

	$nbmax= odbc_result($resmax,1);
	$nbmax=$nbmax+1;

	//cr&eacute;ation de la devise
	$reqdev="INSERT INTO DEVISE VALUES (".$nbmax.", ".$_SESSION['exe']." , '".$devise."', '".$dateacc1."', ".$codop.", ".$_SESSION['exe'].", 1 )";
	$resdev= odbc_exec($cnx,$reqdev);

	//cr&eacute;ation de l'offre
	$req="insert into offetre values (".$offcod." , ".$_SESSION['exe']." , ".$coddp." , ".$exedp_1." , ".$fr.",'".$dateoff1."',".$codop." , ".$_SESSION['exe']." , ".$numoff.",'".$note."' , '".$dvalid1."',".$mpai." , ".$mliv." , '".$reffrs."' , 0 , '".$nbmax."', ".$fob." , ".$emb." , ".$tep." ,'".$drec1."' , '".$dfac1."' , ".$_SESSION['exe']." )";
//	echo $req;

	$cur= odbc_exec($cnx,$req );
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_off_etr.php" class="van">Essayez de nouveau</a>';
	}
	else
	{

		//cr&eacute;ation du d&eacute;tail de l'offre
		for ($k=1; $k<=$nba; $k++)
		{
			$codart="art".$k;
			$qtfrs="qtfrs".$k;
			$puht="puht".$k;
			$tva="tva".$k;
			$remise="remise".$k;
			$marque="marque".$k;
			$dl="dl".$k;
			$pays="pays".$k;
			
			$codart1=$_POST[$codart];

			$qtfrs1=$_POST[$qtfrs];
			if(empty($_POST[$qtfrs])) $qtfrs1=0;

			$puht1=$_POST[$puht];
			if(empty($_POST[$puht])) $puht1=0;

			$dl1=$_POST[$dl];
			if(empty($_POST[$dl])) $dl1=0;

//			$remise1=$_POST[$remise];
//			if(empty($_POST[$remise])) $remise1=0;
			$pays1=$_POST[$pays];
//			$marque1=$_POST[$marque];
//			$tva1=$_POST[$tva];
			if(empty($_POST[$tva])) $tva1=0;
			$reqart="insert into offetrd values (".$offcod." , ".$_SESSION['exe']." , ".$k." , ".$qtfrs1." , ".$codart1." , ".$puht1." , ".$tva1.", 0 , '' , ".$dl1." , 0 , '".$pays1."')";
		//echo $reqart;		
		$curart= odbc_exec($cnx,$reqart );
		}
		?>
		<script language="JavaScript">
			window.location='ges_off_etr.php';
		</script>
<?php }

	}
}
?>
<head>
<title>Ajout off Fournisseur Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_off_etr.php';
}
function JSRetour() { 
window.location='ges_off_etr.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<?php if(isset($_POST['chercher']))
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
	$reqexit="select count(*) from dpetre where dpcod =".$codedp." and dpexe=".$exedp;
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
	$reqof="select count(*) from offetre where dpcod =".$codedp." and dpexe=".$exedp;
	$curof= odbc_exec($cnx,$reqof);
	$nbof= odbc_result($curof,1);
	
	//nombre des fournisseurs choisis dans cette DP
	$req1="select count(*) from dpfrsetr where dpcod =".$codedp." and dpexe=".$exedp;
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
	$reqdpv="select tcvalide  from dpetre where dpcod =".$codedp." and dpexe=".$exedp;
	$curdpv= odbc_exec($cnx,$reqdpv);
	$tcv= odbc_result($curdpv,1);
	
	if($tcv == 1)
	{
	?>
		<script language="JavaScript">
		alert("Le tableau comparatif de cette DP a &eacute;t&eacute; valid&eacute; ! ");
		window.location='nouv_off_etr.php';
		</script>
	<?php }	
	}	
}	
}
?>
<table align="center" width="100%">
	<tr>
		<td><div align="center" class="Titre_bleu"><p>Prise en charge d'une offre fournisseur Etranger</p></div></td>
	</tr>
	<tr><td>
<table width="90%" align="center"><tr><td width="100%">
<fieldset>
<legend>DP : </legend>
<table width="100%">	
	<tr>
		<td width="5%">&nbsp;</td>
		<td width="20%"><span class="Libelle"> Num DP: </span></td>
		<td width="20%"><input type="text" name="codedp" value="<?php echo $codedp;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
		<td width="5%">&nbsp;</td>
		<td width="20%"><span class="Libelle">Exercice DP :</span></td>
		<td width="20%">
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
			  <table align="center" width="50%">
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
	$reqdp="select * from dpetre where dpcod =".$codedp." and dpexe=".$exedp;
	$curdp= odbc_exec($cnx,$reqdp);
	$mpai= odbc_result($curdp,10);
	$mliv= odbc_result($curdp,11);
	?>
	</table></fieldset></td></tr>
</table>
	</td></tr>
	
	<tr><td width="100%" align="center">
<table width="100%" align="center"><tr><td width="100%">
<fieldset>
<legend>Offre :</legend>
	<table width="100%">
		<tr align="left">
			<td width="15%"><span class="Libelle"> Num&eacute;ro offre: </span></td>
			<td width="15%">
			<input type="text" name="numoff1" value="<?php echo $nbof+1;?>" size="10" disabled="disabled"/>
			<input type="hidden" name="numoff" value="<?php echo $nbof+1;?>"/></td>
			<td width="15%"><span class="Libelle"> Exercice </span></td>
			<td width="23%"><input type="text" name="exeoff" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"  size="10"/></td>
			<td width="16%"></td>
			<td width="16%"><input type="hidden" name="datoff" value="<?php echo $dateacc;?>"  size="10" readonly="readonly"/></td>
		</tr>
		<tr align="left">
			<td><span class="Libelle"> Fournisseur: </span></td>
			<td><select name="frs">
	      <option> </option>
            <?php // le fournisseur peut d&eacute;poser plus qu'un offre 
	//$reqfrs="select * from dpfrs where dpcod =".$codedp." and dpexe=".$exedp." and frscod not in (select frscod from offe where dpcod = ".$coddp." and dpexe =".$exedp.")order by frsnum";
	$reqfrs="select * from dpfrsetr where dpcod =".$codedp." and dpexe=".$exedp." order by frsnum";
	//echo $reqfrs;
	$curfrs= odbc_exec($cnx,$reqfrs);
	while (odbc_fetch_row($curfrs))
	{
		$frcod = odbc_result($curfrs,3);
		$frnum = odbc_result($curfrs,4);
		$reqfrs1="select frsnom from frs where frscod =".$frcod;
		$curfrs1= odbc_exec($cnx,$reqfrs1);
		$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
		echo '<option value="'.$frcod.'">'.$frcod.' - '.$nomfr.'</option>';
	}
	?>
          </select></td>
	    <td><span class="Libelle">R&eacute;f&eacute;rence Frs</span></td>
	    <td><input type="text" name="reffrs" value="" maxlength="20" size="15"/></td>
	    <td></td>
	    <td></td>
	  </tr>
	  <tr align="left">
        <td><span class="Libelle">Date de r&eacute;ception</span></td>
	    <td align="left"><input type="text" name="daterec" value=""  size="10" readonly="readonly"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=daterec','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	    <td align="left"><span class="Libelle">Date Facture :</span></td>
	    <td align="left"><input type="text" name="datefpro" value=""  size="10" readonly="readonly"/> <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=datefpro','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	    <td align="left"><span class="Libelle">Offre valable au :</span></td>
	    <td align="left"><input type="text" name="dvalid" readonly="readonly" size="10"/> 
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=dvalid','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	  </tr>

		<tr align="left">
			<td><span class="Libelle">Devise :</span></td>
			<td><select name="devise" size="1">
				  <option value="EUR">01 - EUR</option>
				  <option value="TND">02 - TND</option>
				</select>
		    </td>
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
//		if($mpai==$codmpai)
//		echo'<option value="'.$codmpai.'" selected="selected">'.$codmpai.'-'.$nommpai.' </option>';
//		else
		echo'<option value="'.$codmpai.'">'.$codmpai.'-'.$nommpai.' </option>';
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
//			if($mliv==$codmliv)
//			echo'<option value="'.$codmliv.'"  selected="selected">'.$codmliv.'-'.$nommliv.' </option>';
//			else
			echo'<option value="'.$codmliv.'">'.$codmliv.'-'.$nommliv.' </option>';
		}
	?></td>
		</tr>
		<tr align="left">
			<td><span class="Libelle">Observation:</span></td>
			<td><input type="text" name="obs" value=""/></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr align="left">
			<td><span class="Libelle">FOB</span></td>
			<td><input type="text" name="fob" value="0" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
			<td><span class="Libelle">EMB</span></td>
			<td><input type="text" name="emb" value="0" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
			<td><span class="Libelle">TEP</span></td>
			<td><input type="text" name="tep" value="0" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
		</tr>
	</table>
</fieldset></td></tr>
</table>
	</td></tr>

	<tr><td width="100%">
	<table width="100%"><tr><td width="100%">
<fieldset>
<legend>D&eacute;tail :</legend>
	<table width="100%" border="1" cellpadding="0" cellspacing="0">
		<tr align="center">
			<td width="3%"><span class="Libelle"> N&deg;</span></td>
			<td width="6%"><span class="Libelle">Code</span></td>
			<td width="19%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
			<td width="29%"><span class="Libelle">D&eacute;singation</span></td>
			<td width="5%"><span class="Libelle">U.D</span></td>
			<td width="5%"><span class="Libelle">QTE comm </span></td>
			<td width="2%"><span class="Libelle">QTE Frs</span></td>
			<td width="9%"><span class="Libelle">P U H.TVA</span></td>
			<!--<td width="5%"><span class="Libelle">Taux Taxe</span></td>-->
			<td width="10%"><span class="Libelle">Pays Origine</span></td>
			<td width="7%"><span class="Libelle">D&eacute;lais de Livraison</span></td>
		</tr>
<?php $const=array();
$reqart='select * from dpetrd where dpexe = '.$exedp.' and dpcod='.$codedp.' order by dpseq';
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
	<td><?php echo $artlib;?></td><td align="center"><?php if($udart==01) echo $ud;
											else echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo (int) $qteart;?></td>
	<td><input type="text" name="qtfrs<?php echo $nart;?>" value="<?php echo (int) $qteart;?>" size="8" align="right" dir="rtl" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="text" name="puht<?php echo $nart;?>" value="" size="7" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<!--<td>--><!--<input type="text" name="tva<?php // echo $nart;?>" value="" size="5" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>-->
 	<!--<select name="tva<?php // echo $nart;?>">-->
	<?php /* $reqtva="select * from typtva order by TTVATAUX";
	//echo $req;
	$curtva= odbc_exec($cnx,$reqtva);
	while (odbc_fetch_row($curtva))     
	{
		$codtva =odbc_result($curtva,1);
		$nomtva =odbc_result($curtva,4);		
		echo'<option value="'.$codtva.'">'.$nomtva.'% </option>';
	} */
	?>
	<!--</select>	--><!--</td>-->
	<td><input type="text" name="pays<?php echo $nart;?>" value="" size="10" maxlength="3"/></td>

	<td><input type="text" name="dl<?php echo $nart;?>" value="" size="2" maxlength="3" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/> J</td>
	</tr>
	<?php }

$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//echo $codop;
echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";

$reqcode="select max(offcod) from offetre where offexe=".$_SESSION['exe'];
$curcode= odbc_exec($cnx,$reqcode);
$offcod =odbc_result($curcode,1);
$offcod=$offcod+1;
//echo $codop;
echo "<input type=\"hidden\" name=\"offcod\" value=\"{$offcod }\"/>";
?>
<tr><td colspan="12">&nbsp;</td></tr>
	</table>
</fieldset></td></tr>
	</table>
		</td></tr>
	<tr><td align="center">
	<table width="60%">
		<tr align="center">
			<td><input type="submit" name="valider" value="Valider"/></td>
			<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"></td>
			<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
		</tr>
	</table></td></tr>
<?php } ?>
</table>
</td></tr></table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>