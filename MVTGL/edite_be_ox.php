<?php
include("../connect.php");
require("../verif1.php");

$requtil="SELECT B.MAGCOD FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD 
WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
$curmag= odbc_exec($cnx,$requtil);
$nummag= odbc_result($curmag,1);

$reqmag ="SELECT MAGLIB FROM MAG WHERE MAGCOD = ".$nummag;
$curmag= odbc_exec($cnx,$reqmag);
$libdist= odbc_result($curmag,1);


$dateacc =date("d/m/Y");
$datehh =date("d/m/Y");
?>
<head>
<title>Edite BUE</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body >
 <?php
 $exebe=$_REQUEST['exebe'];
 $code=$_REQUEST['code'];
  $req="select * from bee where beexe = ".$exebe." and becod=".$code;
	$curbee= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curbee);
	
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,3);
	$bcexe=odbc_result($curbee,4);
	$beetat=odbc_result($curbee,5);
	$bedate1=odbc_result($curbee,6);
	$bedate=substr(odbc_result($curbee,6),6,2).'/'.substr(odbc_result($curbee,6),4,2).'/'.substr(odbc_result($curbee,6),0,4);
	$bedaterec=substr(odbc_result($curbee,7),6,2).'/'.substr(odbc_result($curbee,7),4,2).'/'.substr(odbc_result($curbee,7),0,4);
	$typachat=odbc_result($curbee,9);
	$ftr=odbc_result($curbee,10);
	$fdivers=odbc_result($curbee,11);
	$totfrais=odbc_result($curbee,12);
	$numbl=odbc_result($curbee,13);
	$datebl=substr(odbc_result($curbee,14),6,2).'/'.substr(odbc_result($curbee,14),4,2).'/'.substr(odbc_result($curbee,14),0,4);
	$numfact=odbc_result($curbee,15);
	$datefact=substr(odbc_result($curbee,16),6,2).'/'.substr(odbc_result($curbee,16),4,2).'/'.substr(odbc_result($curbee,16),0,4);
	$opecod=odbc_result($curbee,17);
	$opeexe=odbc_result($curbee,18);
	$mag=odbc_result($curbee,19);
	$joucod=odbc_result($curbee,20);
	$jouexe=odbc_result($curbee,21);

	$reqtyp="select * from TYPACHAT where tachacod =".$typachat;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	
	$reqbc="select * from bce where bccod =".$bccod." and bcexe=".$bcexe;
	$curbc= odbc_exec($cnx,$reqbc );
	$row_Recordset2 = odbc_fetch_row($curbc);
	if ( $row_Recordset2 != null ) 
	{
		$codfrs =odbc_result($curbc,9);
	}
	
	$reqfrs="select frsnom from frs where frscod =".$codfrs;
	$curfrs= odbc_exec($cnx,$reqfrs );
	$row_Recordset2 = odbc_fetch_row($curfrs);
	if ( $row_Recordset2 != null ) 
	{
		$nomfrs =substr(trim(odbc_result($curfrs,1)),0,20);
	}
	
	$reqnbr='select count(*) from bed where beexe = '.$exebe.' and becod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	$nbpage=($nb-($nb%10))/10 + 1;
	//$nbpage= 1;
	
for($cpt=1;$cpt<=$nbpage;$cpt++)
{
$cptligne=0;
$debut=(($cpt-1)*10) + 1;
$fin=$cpt*10; 
	?>
<!--Entête page-->
<table width="100%">
<tr>
	<td align="center" width="3%">&nbsp;</td>
	<td align="left" width="23%"><span class="noir_14">District <?php echo $libdist?></span></td>
	<td rowspan="2" align="center" width="48%"><samp class="Titre_bleu">Bulletin de R&eacute;c&eacute;ption <?php echo $nomtyp;?></samp></td>
	<td width="10%"><span class="noir_14"> Edit&eacute;e le : </span></td>
	<td width="17%"><span class="noir_14"><?php echo $datehh;?></span></td>
</tr>
<tr>
	<td align="center">&nbsp;</td>
	<td align="left">Division Gestion et Administration du Personnel </td>
	<td colspan="2"><span class="noir_14">Agent : <?php echo $_SESSION['login'];?></span></td>
</tr>
<tr>
	<td align="center">&nbsp;</td>
	<td align="left"><span class="noir_14">Service Gestion</span></td>
	<td align="center"><samp class="Titre_bleu"><?php echo $becod.'/'.$beexe;?></samp></td>
	<td colspan="2">&nbsp;</td>
</tr>
</table>
<!-- fin -->
<br>
<!--debut BUE entête-->
<table width="100%">	
<tr>
	<td width="20%"><span class="noir_16"><strong>Page : </strong></span></td>
	<td width="15%"><?php echo $cpt.'/'.$nbpage;?> </td>
	<td width="20%"><strong>Fournisseur : </strong></td>
	<td colspan="3"><?php echo $codfrs.'-'.$nomfrs;?></td>
</tr>
<tr>
	<td><span class="noir_16"><strong>Num B.C :</strong></span></td>
	<td><?php echo $bccod;	?>	</td>
	<td><strong>Exercice  B.C :</strong></td>
	<td width="10%"><?php echo $bcexe;	?></td>
	<td width="15%"><strong>Magasin :</strong></td>
	<td width="20%"><?php echo $mag;?></td>
</tr>
<tr>
	<td><strong>Num B L </strong></td>
	<td><?php echo $numbl;	?></td>
	<td><strong>Date B L </strong></td>
	<td><?php echo $datebl;	?></td>
	<td><strong>Num Facture </strong></td>
	<td><?php echo $numfact;?></td>
</tr>
<tr>
	<td><strong>Date de cr&eacute;ation:</strong></td>
	<td><?php echo $bedate;?></td>
	<td><strong>Date de r&eacute;ception:</strong></td>
	<td><?php echo $bedaterec;?></td>
	<td><strong>Date Facture </strong></td>
	<td><?php echo $datefact;	?></td>
</tr>
</table>
<!--fin BUE entete-->
<br>
<!--debut BUE detail-->
<table border="1" cellpadding="0" cellspacing="0" width="100%">
	<tr align="center">
		<td width="2%" rowspan="2"><span class="noir_14"><strong> N&deg;</strong></span></td>
		<td width="3%" rowspan="2"><span class="noir_14"><strong> N&deg; DApp</strong></span></td>
		<td width="3%" rowspan="2"><span class="noir_14"><strong> Exe DApp</strong></span></td>
		<td width="7%" rowspan="2"><span class="noir_14"><strong> Code art</strong></span></td>
		<td width="15%" rowspan="2"><span class="noir_14"><strong> R&eacute;f&eacute;rence</strong></span></td>
		<td width="21%" rowspan="2"><span class="noir_14"><strong> D&eacute;signation</strong></span></td>
		<td width="3%" rowspan="2"><span class="noir_14"><strong> U.D</strong></span></td>
		<td width="4%" rowspan="2"><span class="noir_14"><strong>Qt&eacute; com</strong></span></td>
		<td width="4%" rowspan="2"><span class="noir_14"><strong>Qt&eacute; r&eacute;&ccedil;ue </strong></span></td>
		<td width="4%" rowspan="2"><span class="noir_14"><strong>Qt&eacute; anml </strong></span></td>
		<td width="6%" rowspan="2"><span class="noir_14"><strong>Type anml </strong></span></td>
		<td width="10%" colspan="3"><strong>Prix Unitaires </strong></td>
		<td width="5%" rowspan="2"><span class="noir_14"><strong>Taux Remise </strong></span></td>
		<!--<td width="5%" rowspan="2"><strong>Prix Totaux </strong></td>-->
	</tr>
	<tr>
		<td align="center"><span class="noir_14"><strong>P.U.H.T</strong></span></td>
		<td align="center"><span class="noir_14"><strong>Fodec</strong></span></td>
		<td align="center"><span class="noir_14"><strong>Taux TVA</strong></span></td>
	</tr>
        <?php $const=array();
//$req2='select * from bed where beexe = '.$exebe.' and becod='.$code.' and BESEQ<='.$fin.' and BESEQ >='.$debut.' order by BESEQ';
$req2='select * from bed where beexe = '.$exebe.' and becod='.$code;
//echo $req2;

$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,4);
	$udart = odbc_result($cur2,7);
	
	$qteres= odbc_result($cur2,5);
	$qtesp= odbc_result($cur2,6);
	$qteanom= odbc_result($cur2,7);
	$typanom= odbc_result($cur2,8);
	$seqart= odbc_result($cur2,3);
	//$ref= odbc_result($cur2,8);
	//$obs= odbc_result($cur2,10);
	$cptligne=$cptligne+1;
	
	//recherche de la qte command&eacute;e 
	$prixtot=0;
	$reqartbc='select * from bcd where bcexe = '.$bcexe.' and bccod='.$bccod.' and artcod='.$artcod;
	$curartbc= odbc_exec($cnx,$reqartbc);
	
	$qteart=odbc_result($curartbc,5);
	$udart=odbc_result($curartbc,6);
	$puht=odbc_result($curartbc,7);
	$tva=odbc_result($curartbc,8);
	$remise=odbc_result($curartbc,10);
	$fodec=odbc_result($curartbc,12);
	$dl=odbc_result($curartbc,9);
	$prixtot=($puht*(1+($fodec/100)))*$qteres;
	
	//if ($obs==' ') $obs='&nbsp;';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart);
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib1 = odbc_result($curart,24);
		$artlib=substr($artlib1,0,25);	
		$udart = odbc_result($curart,6);	
	}
	
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	if (odbc_fetch_row($curud))     
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	}
	//liste de references de l article 
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//echo $const[1][1];
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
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
	// la selection des DAPP par article :
	$reqdap1='select dpcod, dpexe from bce where bcexe = '.$bcexe.' and bccod='.$bccod;
	$curdap1= odbc_exec($cnx,$reqdap1 );
	$dpcod= odbc_result($curdap1,1);
	$dpexe= odbc_result($curdap1,2);
	//echo "dp".$dpcod."exe".$dpexe;
	//DAPP
	$reqdap='select dapcod, dapexe from dpd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and  artcod='.$artcod;
	$curdap= odbc_exec($cnx,$reqdap );
	$dapcod= odbc_result($curdap,1);
	$dapexe= odbc_result($curdap,2);
	
	$cptligne=$cptligne + $nbct - 1;
	//$name="codart".$seq;
	echo '<tr><td>'.$seqart.'</td><td>'.$dapcod.'</td><td>'.$dapexe.'</td>';
	echo '<td>'.$artcod.'</td>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td><font size="-1">'.$const[$i][1].' : '.$const[$i][2].'</font></td></tr>'; //-- reduire taille
	}
	echo '</table></td>';
	echo '<td><font size="-1">'.$artlib.'</font></td>';
	if($udart==01) echo '<td>'.$n1.'</td>';
	else echo '<td>'.$n1.'-'.$n2.'</td>';
	echo '<td align="right">'.number_format($qteart,0,',','.').'</td>';
	echo '<td align="right">'.number_format($qteres,0,',','.').'</td>';
	echo '<td align="right">'.number_format($qteanom,0,',','.').'</td>';
	echo '<td align="right">&nbsp;'.$typanom.'</td>';
	?>
	<td align="right"><?php echo number_format($puht,3,',','.');?></td>
	<td align="right"><?php echo $fodec;?> %</td>
	<td align="right"><?php echo $tva;?> %</td>
	<td align="right"><?php echo $remise;?> %</td>
	<!--<td align="right"><?php // echo number_format($prixtot,3,',','.');?></td>-->

	<?php 
	//echo '<td width="20%">'.$obs.'&nbsp;</td>';
echo '</tr>';
}
?>
      </table>

<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=20-$cptligne;
for ($compt=1; $compt < $rest; $compt++)
{
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>

<!--signature-->
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<td width="20%">
			<table width="100%">
			<tr><td><strong>Agent</strong> : </td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td><strong>Re&ccedil;ue le : </strong></td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
		</td>
		<td width="20%">
			<table width="100%">
			<tr><td><strong>Magasin </strong></td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
		</td>
		<td width="20%">
			<table width="100%">
			<tr><td><strong>Service </strong></td></tr>
			<tr><td><strong>Gestion des stocks</strong></td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
		</td>
		<td width="20%">
			<table width="100%">
			<tr><td><strong>Service </strong></td></tr>
			<tr><td><strong>Comptabilit&eacute; tiers </strong></td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
		</td>
		<td width="20%">
			<table width="100%">
			<tr><td><strong>Observations</strong></td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>&nbsp;</td></tr>
			</table>
		</td>
	</tr>
</table>
<!--fin signature-->
<?php } ?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>