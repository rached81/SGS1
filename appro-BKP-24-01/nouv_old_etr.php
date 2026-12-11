<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

//---------------
if(empty($_REQUEST["cannee"]))
	$cannee='';
else
	$cannee=$_REQUEST["cannee"];

if(empty($_REQUEST["ccodecont"]))
	$ccodecont='';
else
	$ccodecont=$_REQUEST["ccodecont"];

if(empty($_REQUEST["numol"]))
	$numol='';
else
	$numol=$_REQUEST["numol"];

if(empty($_REQUEST["annee"]))
	$annee='';
else
	$annee=$_REQUEST["annee"];

?>

<head>
<title>Ajout OL ETR detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_ol_etr.php';
}
function JSRetour() { 
//window.location='ges_bc_cont_loc.php';
window.location = 'nouv_ol_etr.php';
}
</script>

</head>

<?php if(isset($_POST['Valider']))
{
$olcod=$_POST['olcod'];
$olexe=$_POST['olexe'];
$contcod=$_POST['contcod'];
$contexe=$_POST['contexe'];

$nbart=$_POST['nbart'];

	if (empty($olcod)||empty($contcod))
	{
	?>
			<script language="JavaScript">
				alert("Veuillez v&eacute;rifier les donn&eacute;es ");
			</script>
	<?php 
	}
else
{	

for ($j=1;$j<=$nbart;$j++)
{
	$qtcom="qtcom".$j;
	$qtcomf=$_POST[$qtcom];
	
	if ($qtcomf > 0)
	{
	$ud="ud".$j;
	$udf=$_POST[$ud];

	$artcod="art".$j;
	$artcodf=$_POST[$artcod];

		//reference du constructeur
		$ref='';
		$reqref="select ref from refart where artcod =".$artcodf." and construct=1 and ETATCOD = 1";
		$curref= odbc_exec($cnx,$reqref );
		$row_Recordsetref = odbc_fetch_row($curref);
		if ( $row_Recordsetref != null ) 
		{
			$ref =substr(odbc_result($curref,1),0,39);
		}
	//cr&eacute;ation du detail de BC.marche Ordre de livraison
	$req="insert into OLETRD values (".$olcod." , ".$_SESSION['exe']." , ".$contcod." , ".$contexe." , ".$artcodf." , ".$j." , ".$qtcomf." , 0 , ".$udf." , '".$ref."' , 01 )";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	}
}

//	if(!$cur)
//	{
//	echo 'la requette a echou&eacute;e! <a href="nouv_dap.php" class="van">Essayez de nouveau</a>';
//	echo 'la requette a echou&eacute;e!';// <a href="nouv_dap.php" class="van">Essayez de nouveau</a>';
//	}
//	else
//	{
	?>
<!--	<script language="javascript">
//	window.location ='nouv_old_loc.php?code='+<?php // echo $cod;?>+'&exedap='+<?php // echo $exedap;?>;
		window.location ='ges_bc_cont_etr.php';
	</script>-->
	<?php 
//	}	
}			
}
?>

<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
<tr><td><div align="center" class="Titre_bleu"><p>Detail Cr&eacute;ation Ordre de livraison (Local)</p></div><br></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<?php 
	// requette imporattion des donn&eacute;e OLE //
	$reqole="select * from oletre where olcod=".$numol." and olexe=".$exeacc." and contcod=".$ccodecont." and contexe=".$cannee;
	$curole= odbc_exec($cnx,$reqole);
	
	$oldl  = odbc_result($curole,7);
	$magcod  = odbc_result($curole,8);

	$reqmag="select * from mag where magcod=".$magcod;
	$curmag= odbc_exec($cnx,$reqmag);

	$codmag =odbc_result($curmag,1);
	$libmag =substr(odbc_result($curmag,2),0,37);

	// info du contrats choisi // 
	$reqcont3="select * from CONTETRE where ETBONCOD = 01 and CONTEXE=".$cannee." and CONTCOD=".$ccodecont." order by CONTCOD";
	$curcont3= odbc_exec($cnx,$reqcont3);

	$libcont  = odbc_result($curcont3,3);
	$frscod   = odbc_result($curcont3,9);
	$datecontc =substr(odbc_result($curcont3,8),6,2).'/'.substr(odbc_result($curcont3,8),4,2).'/'.substr(odbc_result($curcont3,8),0,4);

	$reqfrs1="select frsnom from frs where frscod =".$frscod;
	$curfrs1= odbc_exec($cnx,$reqfrs1);
	$nomfr= odbc_result($curfrs1,1);

?>

<table width="100%">	
	<tr>
		<td width="20%"><span class="Libelle">Contrat N&deg;:</span></td>
		<td width="30%"><?php echo $ccodecont."/".$cannee ;?><input type="hidden" name="contcod" value="<?php echo $ccodecont ;?>"><input type="hidden" name="contexe" value="<?php echo $cannee ;?>"></td>
		<td width="5%">&nbsp;</td>
		<td width="20%"><span class="Libelle">Date contrat :</span></td>
		<td width="25%"><?php echo $datecontc; ?></td>
	</tr>
	<tr>
		<td colspan="5" align="center">&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">Fournisseur :</span></td>
		<td><?php echo $nomfr ;?></td>
		<td></td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">Description :</span></td>
		<td colspan="4"><?php echo $libcont ;?></td>
	</tr>
	<tr>
		<td><span class="Libelle">Ann&eacute;e du march&eacute;e :</span></td>
		<td><?php echo $annee ;?></td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td colspan="5" align="center">&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">N&deg; Ordre de Liv:</span></td>
		<td><input type="text" name="code1" value="<?php echo $numol;?>" disabled="disabled" size="10"/><input type="hidden" name="olcod" value="<?php echo $numol ;?>"><input type="hidden" name="olexe" value="<?php echo $exeacc ;?>"></td>
		<td>&nbsp;</td>
		<td><span class="Libelle">Exercice :</span></td>
		<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">D&eacute;lai de livraison :</span></td>
		<td><?php echo $oldl; ?> jours</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><span class="Libelle">Magasin demandeur:</span></td>
		<td><?php echo $codmag." - ".$libmag; ?></td>
	</tr>
	</table>
	</fieldset>
	</td>
	</table>
</td></tr></table>

<!--partie detail-->

	<fieldset>
	<legend>D&eacute;tail : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%"><span class="Libelle"> N&deg;</span></td>
	<td width="6%"><span class="Libelle">Code</span></td>
	<td width="14%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="25%"><span class="Libelle">D&eacute;singation</span></td>
	<td width="5%"><span class="Libelle">U.D</span></td>
	<td width="5%"><span class="Libelle">Qte max </span></td>
	<td width="5%"><span class="Libelle">Qte min </span></td>
	<td width="5%"><span class="Libelle">Qte comm </span></td>
	<td width="5%"><span class="Libelle">P.U</span></td>
	<td width="2%"><span class="Libelle">P.U TTC</span></td>
	<td width="3%"><span class="Libelle">P.T TTC</span></td>
</tr>
<?php $const=array();

$reqart='select * from CONTETRD where contcod = '.$ccodecont.' and contexe = '.$cannee.' and exenum='.$annee.' order by artseq';
$curart= odbc_exec($cnx,$reqart );

//------------/
//$reqart0='select count(*) from CONTETRD where contcod = '.$ccodecont.' and contexe = '.$cannee.' and exenum='.$annee;
//$curart0= odbc_exec($cnx,$reqart0 );
//$nbart=odbc_result($curart0,1);
//echo $nbart;
//------------/

$nart=0;
$valide=0;

while (odbc_fetch_row($curart))
{
	$seqart=odbc_result($curart,6);
	$codart=odbc_result($curart,5);
	$udart=odbc_result($curart,12);
	$qtmax=odbc_result($curart,7);
	$qtmin=odbc_result($curart,8);

	$etat=odbc_result($curart,16);

	$puht=odbc_result($curart,9);
	$puttc=odbc_result($curart,10);
	$ptttc=odbc_result($curart,11);

		//$refart=odbc_result($curart,9);
	$nart=$nart+1; 
	//$fodek=0;
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = substr(trim(odbc_result($curlib,24)),0,25);
		/*$fodek1 = odbc_result($curlib,31);
			if ($fodek1==01)
				$fodek=0;
			else
				$fodek=1;*/
	}
	// la quantit&eacute; d&eacute;jas recue !!
//	$reqbe="select becod, beexe from bee where bcexe = ".$exebc." and bccod=".$codebc;
//	$curbe=odbc_exec($cnx,$reqbe);
	//echo $reqbe;
	$qterec=0;
	$qteanom=0;
/*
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
*/	
	$qteartrec = $qterec + $qteanom;
// si toutes les quantit&eacute;s demand&eacute;es dans le Bon de commande sont r&eacute;&ccedil;ue
/// on ne peut pas recevoir encor d'autre entr&eacute;es
// 
//	if($qteartrec < $qteart)
//	$valide=1;
	///////////////////////////////////////////
	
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
	
	<tr>
	<td align="center"><?php echo $seqart;?><input type="hidden" name="nbart" value="<?php echo $nart;?>"/></td>
	<td><?php echo $codart;?><input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/></td>
	<td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td>
	<td align="center"><?php echo $ud.'-'.$tail;?><input type="hidden" name="ud<?php echo $nart;?>" value="<?php echo $udart ;?>"></td>
	<td align="right"><?php echo (int) $qtmax;?></td>
	<td align="right"><?php echo (int) $qtmin;?></td>

	<input type="hidden" name="puht<?php echo $nart;?>" value="<?php echo $puht;?>"/>

	<?php if($etat < 4)
	{
	?>
	<td align="center"><input type="text" name="qtcom<?php echo $nart;?>" value="" size="5" align="right" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<?php }	?>
	<td align="right"><?php echo $puht;?></td>
	<td align="right"><?php echo $puttc;?></td>
	<td align="right"><?php echo $ptttc;?></td>

	</tr>
	<?php }


/*$reqcode="select max(becod) from bee where offexe=".$_SESSION['exe'];
$curcode= odbc_exec($cnx,$reqcode);
//$becod =odbc_result($curcode,1);
$offcod=$offcod+1;
//echo $codop;
echo "<input type=\"hidden\" name=\"offcod\" value=\"{$offcod }\"/>";*/
?>
	</table>
	</fieldset>
	<table align="center" width="60%">
	<tr align="center">
	<td><input type="submit" name="Valider" value="Valider"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>