<?php
header("Content-type: text/html; charset=iso-8859-1");
require("../verif1.php");
include("../connect.php");
//require("../convertion.js");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
//$exebc=$_REQUEST['exebc'];
//$code=$_REQUEST['code'];
$exebc=$_GET['exebc'];
$code=$_GET['code'];
//$ttexw=$_GET['ttc'];//dective provisoire
$trans=$_GET['trans'];

$montant=$_GET['montant'];
$type=$_GET['type']; 
$expedition=$_GET['expedition'];
$reseau=$_GET['reseau'];
                
 
?>
<head>
<title>Edition BC Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>

<body background="../images/sigle.gif">
 <?php 
$req="select * from bcetre where bcexe = ".$exebc." and bccod=".$code;
$curbc= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curbc);
if ( $row_Recordset1 != null ) 
{
	$codbc =odbc_result($curbc,1);
	$exebc =odbc_result($curbc,2);
	$dpcod =odbc_result($curbc,3);
	$dpexe =odbc_result($curbc,4);
	$bcdate =odbc_result($curbc,6);
	$frscod =odbc_result($curbc,9);
	$mlivcod =odbc_result($curbc,10);
	$mpai =odbc_result($curbc,12);

	$aa=substr($bcdate,0,4);
	$mm=substr($bcdate,4,2);
	$jj=substr($bcdate,6,2);
	//$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));

	// le delais de livraison
	$resdel="select min(bcdl) from bcetrd where bccod=".$codbc." and bcexe=".$exebc;
	$curdel=odbc_exec($cnx,$resdel);
	$dliv=odbc_result($curdel,1);
	// le detail du fournisseur
	$reqdetailfrs="select * from frs where frscod = ".$frscod;
	$curdetailfrs= odbc_exec($cnx,$reqdetailfrs);
	$nomfrs=odbc_result($curdetailfrs,2);
	$adrfrs=odbc_result($curdetailfrs,3);
	$cpostfrs=odbc_result($curdetailfrs,4);
	$telfrs=odbc_result($curdetailfrs,5);
	$faxfrs=odbc_result($curdetailfrs,6);
	$nomcor=odbc_result($curdetailfrs,7);

	$pays=odbc_result($curdetailfrs,19);
	
	$mlfrs=odbc_result($curdetailfrs,13);
	$clefrs=odbc_result($curdetailfrs,14);
	$tvafrs=odbc_result($curdetailfrs,15);
	$catfrs=odbc_result($curdetailfrs,16);
	$etabfrs=odbc_result($curdetailfrs,17);
	$mle=$mlfrs.' '.$clefrs.' '.$tvafrs.' '.$catfrs.' '.$etabfrs;
	//mode de livraison
	$reqmliv="select mlivlib from modliv where mlivcod=".$mlivcod;
	$curmliv= odbc_exec($cnx,$reqmliv);
	$nomliv=odbc_result($curmliv,1);
	//mode de paiement 
	$mpml2="select  mpailib from modpai where mpaicod=".$mpai;
	$curmpml2= odbc_exec($cnx,$mpml2);
	$mpailib=odbc_result($curmpml2,1);
	//nbpage
	$selnbart="select count(*) from bcetrd where bccod=".$codbc." and bcexe=".$exebc;
	$curnbart=odbc_exec($cnx,$selnbart);
	$nbart=odbc_result($curnbart,1);


//	$nbpage=1;
//	$totpages=($nbart-($nbart%10))/10+1;
}
	$req_reffrs="select offref from offetre where dpcod=".$dpcod." and dpexe=".$dpexe." and frscod=".$frscod;
	$res_reffrs=odbc_exec($cnx,$req_reffrs);
	$res_reffrss=odbc_result($res_reffrs,1);
	//echo $res_reffrss;
// detail du bon de commande
$art=array();
$ccart=1;
$reqart='select * from bcetrd where bcexe = '.$exebc.' and bccod='.$code.' order by bcseq';
$curart= odbc_exec($cnx,$reqart );
while (odbc_fetch_row($curart))
{
//	$cptligne=$cptligne+1;
	$art[$ccart][1]=odbc_result($curart,3);
	$art[$ccart][2]=odbc_result($curart,6);
	$art[$ccart][3]=odbc_result($curart,4);
	$art[$ccart][4]=odbc_result($curart,5);
	$art[$ccart][5]=odbc_result($curart,7);
	$art[$ccart][6]=odbc_result($curart,8);
	$art[$ccart][7]=odbc_result($curart,9);
	$art[$ccart][8]=odbc_result($curart,10);
	$art[$ccart][9]=(int)($art[$ccart][4]);
	//$refart=odbc_result($curart,9);
	$reqlib="select * from art where artcod =".$art[$ccart][1];
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$art[$ccart][10] = odbc_result($curlib,24);
	}
	$requd="select * from udist where udcod =".$art[$ccart][2];
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$art[$ccart][11] = odbc_result($curud,2);
		$art[$ccart][12] = odbc_result($curud,4);
	}
	// constructeur  /  fabriquant
	//Constructeur
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$art[$ccart][1]." and refart.etatcod=1";
	
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	$ct=0;
	if ( $row_Recordsetconst != null ) 
	{
		$ct=1;
		$const1[$ccart][$ct][1] =odbc_result($curconst,2);
		$const1[$ccart][$ct][2] =odbc_result($curconst,3);		
	}
	if($ct==0) $ct=1;
	else $ct=2;
	
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$art[$ccart][1]." and refart.etatcod=1";
	$curconst1= odbc_exec($cnx,$reqconst1);
	while(odbc_fetch_row($curconst1))     
	{
		$const1[$ccart][$ct][1] =odbc_result($curconst1,2);
		$const1[$ccart][$ct][2] =odbc_result($curconst1,3);
		$ct++;
	}
	$nbct=$ct-1;

	$art[$ccart][13]=$nbct;
	$ccart++;
}
?>
<br>
<!--debut ent&ecirc;te 1-->
<table width="90%">
	
	<tr>
		<td width="30">&nbsp;</td>
		<td align="left" class="noir_12_b"><!--<strong>Minist?�re du transport</strong>--></td>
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

<table align="center" width="100%" cellpadding="0" cellspacing="0" border="0">
	<tr>
		<td align="center"><samp class="Bleu_22_b">LETTRE DE COMMANDE <?php
	if ($reseau==01)
	echo " RB ";
	else
	echo " RF ";
	 ?> N&deg; <?php echo $codbc.'/'.$exebc;?></samp></td>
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
	<td width="30">&nbsp;</td>
    <td>&nbsp;<strong><?php echo $nomfrs;?></strong></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
        <td>&nbsp;<span class="noir_16">Adresse : <?php echo utf8_encode($adrfrs);?> - <?php echo $pays;?></span></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td>&nbsp;Fax : <?php echo $faxfrs;?></td>
  </tr>
  
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>OBJET</u></strong> : Lettre de commande <?php echo $codbc.'/'.$exebc;?> pour la DP <?php echo $dpcod."/".$dpexe; ?></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;Nous avons l'honneur de vous passer commande ferme conform&eacute;ment à votre facture pro format n&deg; <?php echo $res_reffrss;?><!--du--> pour les articles de la liste ci-jointe.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>MONTANT DE LA COMMANDE</u></strong> : <?php echo number_format($montant,2,',','.'); ?><?php // echo number_format($ttexw,2,',','.'); ?> EUR (<?php 
    switch ($type)
	{
		case 01 :
            $t1 = 'EXW';
            break;
        case 02:
            $t1 = 'FOB';
            break;
        case 03:
            $t1 = 'CFR';
            break;
        case 04:
            $t1 = 'CPT';
            break;
        case 05:
            $t1 = 'FCA';
            break;
        default:
            $t1 = 'EXW';
    } echo $t1;
	?>)</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>REGLEMNENT</u></strong>: <?php echo $mpailib;?></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>EXPEDITION</u></strong>:<?php
    switch ($expedition)
	{
		case 01 :
            $t2 = 'Voie Maritime';
            break;
        case 02:
            $t2 = 'Par Avion';
            break;
        case 03:
            $t2 = 'Voie Postal';
            break;
        default:
            $t2 = 'Voie maritime';
    } echo $t2;
	 ?></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>DELAI DE LIVRAISON</u></strong> : <?php echo $dliv;?> (Jours)</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>TRANSPORTEUR</u></strong></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2">&nbsp;<?php echo $trans;?></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;<strong><u>TRES IMPORTANT</u></strong> :</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;- Attendons votre accus&eacute; de r&eacute;ception de la commande.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;- Les documents d'exp&eacute;dition doivent comporter :</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;1 . Les factures d&eacute;finitives au nom de la STT en sept exemplaires sign&eacute;es et portant votre cachet. Le montant FOB doit &ecirc;tre mentionn&eacute; à titre indicatif ainsi que l'origine exacte de la marchandise.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;2 . un bordereau de colisage pr&eacute;cisant le poids, le volume, le num&eacute;ro et le nombre des caisses.
</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;3 . l'EUR1</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;4 . Certificat d'origine</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;5 . Certificat de conformit&eacute; d&eacute;livr&eacute; par un organisme dùment habilit&eacute;</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
	<td width="30">&nbsp;</td>
    <td class="noir_14_a">&nbsp;6 . Un connaissement original (Clean On Board) plus deux copies au nom de la STT ou tout autre document en tenant lieu.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;.	Les emballages doivent indiquer le nom et l'adresse de la STT ( <?php
	if ($reseau==01)
	echo " R&eacute;seau Bus ";
	else
	echo " R&eacute;seau Ferr&eacute;e ";
	 ?>)</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;.	Une copie des documents d'exp&eacute;dition doit nous parvenir à notre adresse email achat.etrangere@transtu.tn</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;.	Les articles doivent &ecirc;tre d'origine neuves et non &eacute;change standard.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_14_a">&nbsp;.	Attendons les coordonn&eacute;es d'exp&eacute;dition 48 heures avant l'envoi de la marchandise.</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2">&nbsp;</td> 
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;SALUTATIONS / S.T.T</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td colspan="2" class="noir_16_a">&nbsp;</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
<?php
//$mttnd=($ttexw*1.93);  
$mttnd=($montant*2.2); 
if ( $mttnd >=20000 )
{  ?>
    <td colspan="2" align="right" class="noir_16_a">&nbsp;LE PRESIDENT DIRECTEUR GENERAL</td>
<?php } elseif ( $mttnd >=15000 && $mttnd<20000 ) { ?>
    <td colspan="2" align="right" class="noir_16_a">&nbsp;LE CHEF DEPARTEMENT APPROVISIONNEMENT</td>
<?php } else { ?>
    <td colspan="2" align="right" class="noir_16_a">&nbsp;LE DIRECTEUR DES ACHATS ET MARCHES</td>
<?php } ?>
  </tr>
</table>
<!-- fin presentation frs-->

<div class="saut_a">&nbsp;</div>

<table width="100%" align="center">
  <tr>
	<td align="center"><samp class="Bleu_22_b">LETTRE DE COMMANDE <?php
	if ($reseau==01)
	echo " RB ";
	else
	echo " RF ";
	 ?> N&deg; <?php echo $codbc.'/'.$exebc;?></samp></td>
</tr>
<tr>
    <td align="center" class="noir_16_a">&nbsp;<u>Liste jointe</u></td>
  </tr>
</table>
<br> 
 
<!--article-->
<table width="90%" align="center" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="3%"><span class="Libelle"> N&deg;</span></td>
		<td width="21%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="35%"><span class="Libelle">D&eacute;singation</span></td>
		<td width="6%"><span class="Libelle">Q.C</span></td>
		<td width="4%"><span class="Libelle">U.D</span></td>
		<td width="12%" align="center"><span class="Libelle">Prix UHT </span></td>
		<!--<td width="10%" align="center"><span class="Libelle">Prix tot </span></td>-->
	</tr>
<?php
for($a=1;$a<=$nbart;$a++)
 { ?>	
	<tr>
		<td>&nbsp;<?php echo $a;?></td>
		<td><table width="100%">
		<?php for($c=1;$c<=$art[$a][13];$c++)
			{
			echo '<tr><td>'.$const1[$a][$c][1].' : '.$const1[$a][$c][2].'</td></tr>';
			}
		?>
    </table></td>
		<td>&nbsp;<?php echo $art[$a][10];?></td>
		<td align="right">&nbsp;<?php echo $art[$a][9];?></td>
		<td>&nbsp;<?php if ($art[$a][2]==01) echo $art[$a][11];
				else echo $art[$a][11].'-'.$art[$a][12];?></td>
		<td align="right">&nbsp;<?php echo number_format($art[$a][5],2,',','.');?></td>
		<!--<td align="right">&nbsp;</td>-->
	</tr>
<?php } ?>
</table>
<br>
<table align="center" cellpadding="0" cellspacing="0" border="0" width="100%">
	<tr>
		<td width="30">&nbsp;</td>
		<td>&nbsp;N.B.</td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td width="30">&nbsp;</td>
		<td>&nbsp;1 . Les articles doivent &ecirc;tre neufs, d'origine et non &eacute;change standard.</td>
	</tr>
	<tr>
		<td width="30">&nbsp;</td>
		<td width="30">&nbsp;</td>
		<td>&nbsp;2 . Veiller au respect du d&eacute;lai.</td>
	</tr>
</table>
	<!--<tr>
		<td colspan="5" align="right"><strong>TOTAL :</strong></td>
		<td align="right"><?php // echo number_format($prixtot,2,',','.'); ?></td>
	</tr>-->
</table>
<!--article-->

<!--<p>Tunis le : <?php //echo //$dateacc ;?> <?php // echo $mle;?>
  <strong>Mode de livraison</strong> :  <?php //echo //$nomliv;?>
  <?php //echo //$jj.'/'.$mm.'/'.$aa;?>
</p>-->

</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>