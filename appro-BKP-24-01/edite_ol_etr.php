<?php
require("../verif1.php");
include("../connect.php");

$exeacc=date("Y");
$exechoix=$_SESSION['exe'];
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$codeol=$_REQUEST['codeol'];
$exeol=$_REQUEST['exeol'];
$codecont=$_REQUEST['codecont'];
$execont=$_REQUEST['execont'];

$req_conte="select * from CONTETRE where contcod=".$codecont." and contexe=".$execont;
$res_conte=odbc_exec($cnx,$req_conte);
$date_cont=odbc_result($res_conte,8);
	$a=substr($date_cont,0,4);
	$m=substr($date_cont,4,2);
	$j=substr($date_cont,6,2);
$date_cont_fr=$j."/".$m."/".$a;

$req_ole="select * from OLETRE where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
$res_ole=odbc_exec($cnx,$req_ole);

$olcod=odbc_result($res_ole,1);
$olexe=odbc_result($res_ole,2);
$contcod =odbc_result($res_ole,3);
$contexe =odbc_result($res_ole,4);
$etat=odbc_result($res_ole,5);

$dliv=odbc_result($res_ole,7);
$joucod =odbc_result($res_ole,12);

$date=odbc_result($res_ole,6);
$date1=substr($date,6,2).'/'.substr($date,4,2).'/'.substr($date,0,4);

$dliv=odbc_result($res_ole,7);

/*$req_cont="select artpu from contetrd where contcod=".$codecont." and contexe=".$execont;
$res_cont=odbc_exec($cnx,$req_cont);
$prix=odbc_result($res_cont,1);*/

$req_frs="select frscod from contetre where contcod=".$contcod." and contexe=".$contexe;
$res_frs= odbc_exec($cnx,$req_frs);
$frscod=odbc_result($res_frs,1);
	//detail fournisseur
	$frs="select * from  frs  where frscod=".$frscod;
	$curfs= odbc_exec($cnx,$frs);
	$frsnom=odbc_result($curfs,2);
	$frsadr=odbc_result($curfs,3);
	$frscpost=odbc_result($curfs,4);
	$frsfax=odbc_result($curfs,6);

$reqnb="select count(*) from OLETRD where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
$curnb= odbc_exec($cnx,$reqnb);
$nbart=odbc_result($curnb,1);
$nbpages=ceil($nbart/10);

//detail du ol
$reqdp="select * from OLETRD where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
$curdp= odbc_exec($cnx,$reqdp);
$tachcod =odbc_result($curdp,9);
$etbcod =odbc_result($curdp,4);
$jouexe =odbc_result($curdp,6);

$oldate =odbc_result($curdp,6);
$aa=substr($oldate,0,4);
$mm=substr($oldate,4,2);
$jj=substr($oldate,6,2);

?>
<head>
<title>Consultation BC</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='ges_bc_cont_etr.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table width="100%" align="center">
  <tr>
	<td align="center"><samp class="Bleu_22_b">ORDRE DE LIVRAISON N&deg; <?php echo $codeol;?>/<?php echo $exeol;?> SUR CONTRAT <?php echo $contcod;?>/<?php echo $contexe;?><?php
/*	if ($reseau==01)
	echo " RB ";
	else
	echo " RF ";
	 */?><!-- N&deg; --><?php // echo $codbc.'/'.$exebc;?></samp></td>
</tr>
<tr><td>&nbsp;</td></tr>
	<tr>
		<td align="center" class="noir_16_a">&nbsp;<u>Liste jointe</u></td>
	</tr>
</table>

	<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
	<!--<td width="3%"><span class="Libelle"> N&deg;</span></td>-->
	<!--<td width="8%"><span class="Libelle">Code</span></td>-->
	<td width="16%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="30%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="8%"><span class="Libelle">Quantit&eacute;</span></td>
	<td width="5%"><span class="Libelle">U.D</span></td>	
	<td width="8%"><span class="Libelle">Prix U TTC </span></td>
	<td width="15%"><span class="Libelle">Prix tot TTC </span></td>
	</tr>
	<?php //detail du bce
	$totht=0;
	$totttc=0;
	//$totht1=0;
//	$reqbcd="select * from bcd where bccod=".$bccod." and bcexe=".$bcexe." order by bcseq";
	$req_old="select * from OLETRD where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol." order by olseq";
	$curbcd= odbc_exec($cnx,$req_old);
	while (odbc_fetch_row($curbcd))
	{	
		$const=array();
		$artcod=odbc_result($curbcd,5);
		$seq=odbc_result($curbcd,6);
		$qte1= odbc_result($curbcd,7);
		$dl=odbc_result($curbcd,9);

$req_cont="select artpu from contetrd where contcod=".$codecont." and contexe=".$execont." and artcod=".$artcod;
$res_cont=odbc_exec($cnx,$req_cont);
$prix=odbc_result($res_cont,1);
		
		$reqlib="select * from art where artcod =".$artcod;
		$curlib= odbc_exec($cnx,$reqlib );
		$row_Recordsetlib = odbc_fetch_row($curlib);
		if ( $row_Recordsetlib != null ) 
		{
			$artlib = odbc_result($curlib,24);
			$ud = odbc_result($curlib,6);
		}
		$tht=($prix*$qte1); //prix total par article
		$totht+=$tht;

		$requd="select * from udist where udcod =".$ud;
		$curud= odbc_exec($cnx,$requd );
		$row_Recordsetud = odbc_fetch_row($curud);
		if ( $row_Recordsetud != null ) 
		{
			$udlib = odbc_result($curud,2);
			$udtail = odbc_result($curud,4);
		}
		// constructeur  /  fabriquant
		//Constructeur
		$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
		
		$curconst= odbc_exec($cnx,$reqconst );
		$row_Recordsetconst = odbc_fetch_row($curconst);
		$ct=0;
		if ( $row_Recordsetconst != null ) 
		{
			$const[1][1] = odbc_result($curconst,2);
			$const[1][2] = odbc_result($curconst,3);
			$const[1][3] = odbc_result($curconst,1);
			$ct=1;
		}
		if($ct==0) $ct=1;
		else $ct=2;
		
		//Fabriquant
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
		//
		$curconst1= odbc_exec($cnx,$reqconst1);
		while(odbc_fetch_row($curconst1))     
		{
			$const[$ct][1] =odbc_result($curconst1,2);
			$const[$ct][2] =odbc_result($curconst1,3);
			$const[$ct][3] =odbc_result($curconst1,1);
			$ct++;
			//echo $const[$ct][1];
		}
		$nbct=$ct-1;
		?>
	<tr>
	<!--<td align="center"><?php // echo $seq;?></td>-->
	<!--<td align="right"><?php // echo $artcod;?></td>-->
	<td><table>
      <?php for($c=1;$c<=$nbct;$c++)
	{
	if($const[$c][3]==51)
	echo"";
//	echo '<tr><td>'.$const[$c][1].' : '.$const[$c][2].'</td></tr>';
	else
	echo '<tr><td>'.$const[$c][2].'</td></tr>';
	}
	?>
    </table></td>
	<td><?php echo $artlib;?></td>
	<td align="center"><?php echo number_format($qte1,0,',','.');?></td>
	<td align="center"><?php if($ud==01) echo $udlib; else echo $udlib.'-'.$udtail; ?></td>
	<td align="right"><?php echo number_format($prix,3,',','.');?></td>
	<td align="right" width="15%"><?php echo number_format($tht,2,',','.') ;?></td>
	</tr>
	<?php //$seq+=1;
}
$tothtstr=(string)($totht);
//echo 'test'.$tothtstr;
$long=strlen($tothtstr);
//echo 'ln'.$long;
//$est=split('.',$tothtstr);strpos($totht,',');
$est=strpos($tothtstr,'.');
?>
	<tr>
	  <td colspan="4" rowspan="4" align="left">&nbsp;</td>
	  <td><strong>Totaux : </strong></td>
	  <td align="right"><?php echo number_format($totht,2,',','.');?></td>
	</tr>
	</table>
	<!--</fieldset>--></td></tr>
</table>
<div class="saut_a">&nbsp;</div>

<!--<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Consultation des Ordre de Livraison (OL)</p></div><br></td></tr>
</table>-->

<!--debut ent&ecirc;te 1-->
<table width="90%">
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_14_b"><!--<strong>R&eacute;publique Tunisienne</strong>--></td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_12_b"><!--<strong>Ministère du transport</strong>--></td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_12_b"><strong>Soci&eacute;t&eacute; des Transports de Tunis (S.T.T)</strong></td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left"class="noir_10_b"><strong>D&eacute;partement des Approvisionnements</strong></td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_10_b"><strong>Direction des Achats et March&eacute;s</strong></td>
	</tr>
	<tr>
		<td width="30" height="24">&nbsp;</td>
		<td align="left" class="noir_12_b"><strong>TEL : 71 904 927 </strong></td> <!--TEL : 71 809 379 /  71 789 486--> 
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_12_b"><strong>FAX : 71 904 859 </strong></td><!--FAX : 71 773 916-->
	</tr>
</table>
<!--fin ent&ecirc;te 1-->
</td>
</tr>
<tr><td>
	<!--<fieldset>
	<legend>OL N&deg;</legend>-->


<!--	<table width="50%">
		<tr>
			<td width="14%" ><span class="Libelle"> N&deg; OL</span></td>
			<td width="12%"><?php // echo $codeol;?></td>
			<td width="16%"><span class="Libelle">Exercice OL : </span></td>
			<td width="3%"><?php // echo $exeol;?></td>
			<td width="17%"><span class="Libelle">Fournisseur : </span></td>
			<td><span class="Libelle"><?php // echo $frsnom;?></span></td>
		</tr>
	<tr>
		<td width="14%" ><span class="Libelle"> N&deg; Cont</span></td>
		<td width="12%"><?php // echo $contcod;?></td>
		<td width="16%"><span class="Libelle">Exercice Cont : </span></td>
		<td width="3%"><?php // echo $contexe;?></td>
	  <td><span class="Libelle">Adresse : </span></td>
	  <td><?php // echo $frsadr;?><a href="edite_bc.php?code=<?php // echo $bccod;?>&exebc=<?php // echo $bcexe;?>" target="_blank"></a></td>
	  </tr>
	<tr>
	  <td><span class="Libelle">Nb page : </span></td>
	  <td><?php echo $nbpages;?></td>
	  <td><span class="Libelle">Date</span></td>
	  <td><?php echo $date1;?></td>
	  <td><span class="Libelle">Delais de Livraison  : </span></td>
	  <td><?php echo $dliv;?> Jours</td>
	  </tr>
	</table>-->	

<table width="100%" align="center">
  <tr>
	<td align="center"><samp class="Bleu_22_b">ORDRE DE LIVRAISON N&deg; <?php echo $codeol;?>/<?php echo $exeol;?> SUR CONTRAT <?php echo $contcod;?>/<?php echo $contexe;?></samp></td>
</tr>
</table>

<!-- debut presentation frs-->
<table align="center" width="100%" border="0" >
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td>&nbsp;<strong><?php echo $frsnom;?></strong></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td>&nbsp;<span class="noir_16">Adresse : <?php echo $frsadr;?> - <?php // echo $pays;?></span></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td>&nbsp;Fax : <?php echo $frsfax;?></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>OBJET</u></strong> : Ordre de livraison N&deg; <?php echo $codeol;?>/<?php echo $exeol;?> SUR CONTRAT <?php echo $contcod;?>/<?php echo $contexe;?> du <?php echo $date_cont_fr;?></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;Nous avons l'honneur de vous donner ordre de livraison ferme 
      <!--du--> pour les articles de la liste ci-jointe au titre de notre contrat cit&eacute;.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>MONTANT DE LA FOURNITURE</u></strong> : <?php echo number_format($totht,2,',',' ');?> EUR (FOB)</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>DELAI DE LIVRAISON</u></strong> : Au plus trad <?php echo $dliv;?> Jours calendaire à partir de la date de notification du fax.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>TRES IMPORTANT</u></strong> :</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;- Attendons votre accus&eacute; de r&eacute;ception du pr&eacute;sent ordre de livraison.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;- Faire accompagner les documents d'expedition de l'<b>EUR 1</b> original. A d&eacute;faut indiquer sur la facture d'expedition la declaration d'origine selon le nouveau protocole entre la communot&eacute; eurp&eacute;enne et la Tunisie avec les r&eacute;f&eacute;rence des autorisations douaniières.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Etablir les factures en huit exemplaire sign&eacute;s et portant votre cachet.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Indiquer le montant <b>FOB</b> à titre indicatif et l'origine exacte de la marchandise.
</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Les emballages doivent indiquer le nom et l'adresse de la <b>S.T.T.</b></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Etablir un bordereu de colisage pr&eacute;cisant le poids, le volume, le num&eacute;ro et le nombre de caisses.</td>
  </tr>
<?php /*
	if ($reseau==01)
	echo " R&eacute;seau Bus ";
	else
	echo " R&eacute;seau Ferr&eacute;e ";
	*/ ?>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Nous adresser une copie des documents d'expedition à notre Fax : <b>00 216 71 904 859</b>.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Etablir facture et documents d'expedition au nom de la <b>S.T.T.</b></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Produire un vertificat d'origine et un certificat de conformit&eacute;.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Ces pièces doivent &ecirc;tre d'origine, neuve et non &eacute;changes standard.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Envoi de ces document par pli cartable avec la marchandise.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Attendons coordonn&eacute;es pr&eacute;cises de l'exp&eacute;dition de la marchandise.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;- Nous attirons votre attention sur le fait qu'il ya lieu de nous communiquer la date exacte d'embarquement de la marchandise sur le navire transporteur et ce au plus tard 24 heures après l'embarquement effectif de la dite marchandise.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;<b> Nous vous prions de pr&eacute;voir une exp&eacute;dition im&eacute;diate, globale et unique par l'intermediaire d'un transporteur disposant d'un magasin cale sous douane à RADES PORT à fin qu'il se charge du d&eacute;potoire de la marchandise concern&eacute;e.</b></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<b>SALUTATIONS / S.T.T</b></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
<?php
//$mttnd=($ttexw*1.93);
//$mttnd=($montant*1.93);
$mttnd=($totht*1.93);
if ( $mttnd >=20000 )
{  ?>
    <td colspan="2" align="right" class="noir_16_a">&nbsp;<b>LE PRESIDENT DIRECTEUR GENERAL</b></td>
<?php } elseif ( $mttnd >=15000 && $mttnd<20000 ) { ?>
    <td colspan="2" align="right" class="noir_16_a">&nbsp;LE CHEF DEPARTEMENT APPROVISIONNEMENT</td>
<?php } else { ?>
    <td colspan="2" align="right" class="noir_16_a">&nbsp;LE DIRECTEUR DES ACHATS ET MARCHES</td>
<?php } ?>
  </tr>
</table>
<!-- fin presentation frs-->

</form>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</body>