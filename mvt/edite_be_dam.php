<?php
include("../connect.php");
//require("../menu1.php");
require("../verif1.php");
//require("../timer.php");

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y");

?>
<head>
<title>Edite BE DAM</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
 <?php
 $exebe=$_REQUEST['exebe'];
 $code=$_REQUEST['code'];

$req="select * from BEDAME where beexe = ".$exebe." and becod=".$code;
$curbee= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curbee);
	
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);
	$bccod=odbc_result($curbee,3);
	$bcexe=odbc_result($curbee,4);
	$beetat=odbc_result($curbee,5);
	$bedate=substr(odbc_result($curbee,6),6,2).'/'.substr(odbc_result($curbee,6),4,2).'/'.substr(odbc_result($curbee,6),0,4);
	$bedaterec=substr(odbc_result($curbee,7),6,2).'/'.substr(odbc_result($curbee,7),4,2).'/'.substr(odbc_result($curbee,7),0,4);
	$typachat=odbc_result($curbee,9);
//	$fass=odbc_result($curbee,10);
	$ftr=odbc_result($curbee,10);
//	$fdou=odbc_result($curbee,12);
//	$flta=odbc_result($curbee,13);
//	$transit=odbc_result($curbee,14);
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
	
	$reqbc="select * from BCDAME where bccod =".$bccod." and bcexe=".$bcexe;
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
	
	$reqnbr='select count(*) from BEDAMD where beexe = '.$exebe.' and becod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	$nbpage=($nb-($nb%10))/10 + 1;
	//$nbpage= 1;
	//echo $nbpage;
//echo 'nb'.$nb;
	//$cod=$cod+1;
	
for($cpt=1;$cpt<=$nbpage;$cpt++)
{
$cptligne=0;
$debut=(($cpt-1)*10) + 1;
$fin=$cpt*10; 
	?>
	
<!-- Debut entet edition -->
<table width="95%"><tr>
  <td align="center" width="3%">&nbsp;</td>
  <td align="left" width="25%"><span class="noir_14">Direction Gestion des Stocks</span></td>
  <td rowspan="2" align="center" width="47%"><samp class="Titre_bleu">
  <p>Bulletin de R&eacute;c&eacute;ption DAM </p>
  </samp>  </td>
  <td width="8%"><span class="noir_14"> Edit&eacute;e le : </span></td>
  <td width="17%"><span class="noir_14"><?php echo $datehh;?></span></td>
</tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td align="left"><span class="noir_14">Division GES</span></td>
    <td colspan="2"><span class="noir_14">Agent : <?php echo $_SESSION['login'];?></span></td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
    <td align="left"><span class="noir_14">Service Gestion</span></td>
    <td align="center" width="47%"><samp class="Titre_bleu"><?php echo $becod.'/'.$beexe;?></samp></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<!-- Fin entet edition -->

<table align="center" width="100%">
<tr><td colspan="4"><p>&nbsp;</p>
<table align="center" width="95%" >
<tr><td></td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>

<table width="100%">	
	<tr>
		<td width="22%"><span class="noir_16"><strong>Page : </strong></span></td>
		<td width="11%"><?php echo $cpt.'/'.$nbpage;?></td>
		<td width="27%"><strong>Fournisseur : </strong></td>
		<td colspan="2"><?php echo $codfrs.'-'.$nomfrs;?></td>
		<!--<td width="10%">&nbsp;</td>-->
	</tr>
<tr>
	<td><span class="noir_16"><strong>N&deg; B C :</strong></span></td>
	<td><?php echo $bccod;	?>/<?php echo $bcexe;	?>	</td>
	<td><strong>Magasin de reception:</strong></td>
	<td width="12%"><?php echo $mag;?></td>
	<td width="18%">&nbsp;</td>
	<!--<td>&nbsp;</td>-->
</tr>
<tr>
	<td><strong>N&deg; B L </strong></td>
	<td><?php echo $numbl;	?></td>
	<td><strong>Date  B L </strong></td>
	<td><?php echo $datebl;	?></td>
	<!--<td><strong>Frais transport</strong></td>-->
	<!--<td><?php //echo $ftr;?></td>-->
</tr>
	<tr>
		<td><strong>N&deg; Facture </strong></td>
		<td><?php echo $numfact;	?></td>
		<td><strong>Date Facture </strong></td>
		<td><?php echo $datefact;	?></td>
		<!--<td><strong>D.Transit </strong></td>-->
		<!--<td><?php //echo $transit;	?></td>-->
	</tr>
	<tr>
		<td><strong>Date de cr&eacute;ation :</strong></td>
		<td><?php echo $bedate;?></td>
		<td><strong>Date de r&eacute;ception:</strong></td>
		<td><?php echo $bedaterec;?></td>
		<!--<td><strong>Tot Frais </strong></td>-->
		<!--<td><?php //echo $totfrais;	?></td>-->
	</tr>
</table>
	</td>
	<tr><td align="center">
	</td></tr></table>
</td></tr>
</table>

<table width="95%" align="center">
  <tr>
    <td>
      <br>
      <table border="1" cellpadding="0" cellspacing="0" width="100%">
        <tr>
        <td width="3%"><span class="noir_16"><strong> N&deg;</strong></span></td>
		<td width="3%" align="center"><span class="noir_16"><strong> N&deg; DAM</strong></span></td>
		<td width="3%" align="center"><span class="noir_16"><strong> Exe DAM</strong></span></td>
        <!--<td width="8%" align="center"><span class="noir_16"><strong> Code art</strong></span></td>-->
        <!--<td width="12%" align="center"><span class="noir_16"><strong> R&eacute;f&eacute;rence</strong></span></td>-->
		<td width="30%" align="center"><span class="noir_16"><strong> D&eacute;signation</strong></span></td>
        <td width="3%" align="center"><span class="noir_16"><strong> U.D</strong></span></td>
        <td width="7%" align="center"><strong>Qt&eacute; com</strong></td>
        <td width="7%" align="center"><strong>Qt&eacute; r&eacute;&ccedil;ue </strong></td>
		<td width="7%" align="center"><strong>Qt&eacute; Sp </strong></td>
		<td width="7%" align="center"><strong>Qt&eacute; anom </strong></td>
        <td width="7%" align="center"><strong>Type anom</strong></td>
		<td width="7%" align="center"><strong>PUHT </strong></td>
		<td width="7%" align="center"><strong>Fodec </strong></td>
		<td width="7%" align="center"><strong> TVA </strong></td>
		<td width="7%" align="center"><strong> Remise </strong></td>
	</tr>
        

        <?php $const=array();
//----------
//	$reqartbc='select * from BCDAMD where bcexe = '.$bcexe.' and bccod='.$bccod.' and artcod='.$codart;
//	$curartbc= odbc_exec($cnx,$reqartbc);
//	$qteart=odbc_result($curartbc,5);
//----------
//---//mdification pour afficjer sans deb ni fin----//
//$req2='select * from BEDAMD where beexe = '.$exebe.' and becod='.$code.' and BESEQ<='.$fin.' and BESEQ >='.$debut.' order by BESEQ';
//-------------------
$req2='select * from BEDAMD where beexe = '.$exebe.' and becod='.$code.' order by BESEQ';
//echo $req2;
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,4);
	$udart = odbc_result($cur2,7);
	
	$qteres= (int)(odbc_result($cur2,5));
	$qtesp= (int)(odbc_result($cur2,6));
	$qteanom= (int)(odbc_result($cur2,7));
	$typanom= odbc_result($cur2,8);
	$seqart= odbc_result($cur2,3);
	//$ref= odbc_result($cur2,8);
	//$obs= odbc_result($cur2,10);
	$cptligne=$cptligne+1;
	//recherche de la qte command&eacute;e 
	$prixtot=0;
	$reqartbc="select * from BCDAMD where bcexe = ".$bcexe." and bccod=".$bccod." and bcseq=".$seqart;
	$curartbc= odbc_exec($cnx,$reqartbc);
	
	$qteart=(int)(odbc_result($curartbc,5));
	$udart=odbc_result($curartbc,6);
	$puht=odbc_result($curartbc,7);
	$tva=odbc_result($curartbc,8);
	$remise=odbc_result($curartbc,10);
	$fodec=odbc_result($curartbc,12);
	$dl=odbc_result($curartbc,9);
	$prixtot=$puht*$qteres;
	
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
	
	// la selection des DAM par article :
	$reqdap1='select dpcod, dpexe from BCDAME where bcexe = '.$bcexe.' and bccod='.$bccod;
	$curdap1= odbc_exec($cnx,$reqdap1 );
	$dpcod= odbc_result($curdap1,1);
	$dpexe= odbc_result($curdap1,2);
	//echo "dp".$dpcod."exe".$dpexe;
	//DAPP
//+++++++++++++++++++++++++++++++
//	$reqdap="select * from DPDAMD where dpexe = ".$dpexe." and dpcod=".$dpcod." and artlib='".$codart."'";
//+++++++++++++++++++++++++++++++

	$reqdap="select * from DPDAMD where dpexe = ".$dpexe." and dpcod=".$dpcod." and artlib='".$artcod."'";
	$curdap= odbc_exec($cnx,$reqdap );
	$dapcod= odbc_result($curdap,3);
	$dapexe= odbc_result($curdap,4);
	
	$cptligne=$cptligne + $nbct - 1;

	//$name="codart".$seq;
	echo '<tr><td width="3%">'.$seqart.'</td><td> '.$dapcod.' </td><td> '.$dapexe.' </td>';//<td>'.$dapcod.'</td><td>'.$dapexe.'</td>'
	echo '<td width="11%">'.$artcod.'</td>';
/*	echo '<td width="25%"><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td><font size="-1">'.$const[$i][1].' : '.$const[$i][2].'</font></td></tr>';
	}
	echo '</table></td>';*/
//	echo '<td width="27%"><font size="-1">'.$artlib.'</font></td>';
	if($udart==01) echo '<td width="5%">'.$n1.'</td>';
	else echo '<td width="5%">'.$n1.'-'.$n2.'</td>';
	
	?>
	<td width="07%" align="right"><?php echo $qteart ;?></td>
	<td align="right"><?php echo $qteres ;?></td>
	<td align="right"><?php echo $qtesp ;?></td>
	<td align="right"><?php echo $qteanom ;?></td>
	<td align="right"><?php echo '&nbsp;'.$typanom; ?></td>
	<td align="right"><?php echo number_format($puht,3,',','.');?></td>
	
	<td align="right"><?php echo $fodec ;?> %</td>
	<td align="right"><?php echo $tva ;?> %</td>
	<td align="right"><?php echo $remise ;?> %</td>
	
	<?php // echo number_format($prixtot,3,',','.');?>

	<?php 
	//echo '<td width="20%">'.$obs.'&nbsp;</td>';
echo '</tr>';
}
?>
      </table>
   </td>
  </tr>
</table>
<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=20-$cptligne;
//echo $rest;
for ($compt=1; $compt < $rest; $compt++)
{
//echo '<p>&nbsp;</p>'
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>
<br>
<!-- Debut pied de page edition -->
<table width="95%" align="center">
<tr><td width="100%">
<table width="100%" border="1" cellpadding="0" cellspacing="0">

<tr><td width="20%" rowspan="2"><table width="100%">
  <tr>
  <td><strong>Agent</strong> : </td>
</tr><tr>
  <td>&nbsp;</td>
</tr>
  <tr>
    <td><strong>Re&ccedil;ue le : </strong></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
</table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Service Demandeur </strong></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td width="32%" ><strong>Service </strong></td>
    </tr>
    <tr>
      <td><strong>Gestion des stocks</strong></td>
    </tr>
    <tr><td>&nbsp;</td>
    </tr>
	<tr><td>&nbsp;</td>
	</tr>
  </table></td>
 
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Service </strong></td>
    </tr>
    <tr>
      <td><strong>Comptabilit&eacute; tiers </strong></td>
    </tr>
    
    <tr>
      <td width="32%">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Observations</strong></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr><td>&nbsp;</td></tr>
  </table>  </td>
 </tr>
</table>
</td></tr>
</table>
<!-- Fin pied de page edition -->
<?php } ?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>