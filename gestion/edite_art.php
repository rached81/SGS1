<?php @session_start();
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
//$datesys=date('d/m/Y');
$dateacc=date('d/m/Y');
$dateacc1 =date("Ymd");
$datehh =date("d/m/Y H:i:s");
$cod=$_REQUEST['cod'];
$reqart="select * from art where ARTCOD =".$cod;
$curart= odbc_exec($cnx,$reqart );
$codart= odbc_result($curart,1);
$codgr= odbc_result($curart,10);
$codsgr= odbc_result($curart,9);
$arttyp= odbc_result($curart,3);
$artdcr= odbc_result($curart,25);
$typorg= odbc_result($curart,26);
$artlib= odbc_result($curart,24);
$artetat= odbc_result($curart,2);
$artsa= odbc_result($curart,4);
$artss= odbc_result($curart,5);
$artdl= odbc_result($curart,11);
$artds= odbc_result($curart,12);
$artud= odbc_result($curart,6);
$artmges= odbc_result($curart,8);
$artttva= odbc_result($curart,20);
$artexo= odbc_result($curart,7);
$artnum= odbc_result($curart,18);
$artopecod= odbc_result($curart,22);
$artopeexe= odbc_result($curart,23);

//$artlstmag= odbc_result($curart,27);
$dimen= odbc_result($curart,27);
$artdom= odbc_result($curart,28);
$artcmoy= odbc_result($curart,29);
$artnbv= odbc_result($curart,30);
$selectopr="select count(*) from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
	//echo $reqopr;
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	//date de dernière mise à jour
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
//recherche des references de l'article
$tabref=array();
$reqfrs="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
//echo $reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs );
if(odbc_fetch_row($curfrs))     
{
	$tabref[1][1] =odbc_result($curfrs,1);
	$tabref[1][2] =odbc_result($curfrs,2);
	$tabref[1][3] =odbc_result($curfrs,3);
}
$reqfrs1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
$curfrs1= odbc_exec($cnx,$reqfrs1);
$i=2;
while(odbc_fetch_row($curfrs1))     
{
	$tabref[$i][1] =odbc_result($curfrs1,1);
	$tabref[$i][2] =odbc_result($curfrs1,2);
	$tabref[$i][3] =odbc_result($curfrs1,3);
	$i++;
}
$nbref=$i-1;
$nbligne=0;
$nbpage=1;
$totpage=1;
//le nombre des organes / kit / pièces de l'article
$reqk="select count(*) from orgkit where kitcod =".$codart;
$curk= odbc_exec($cnx,$reqk );
$nbkit=odbc_result($curk,1);
//le nombre des autres parcs utilisateurs
$reqp="select count(*) from artparc where artcod =".$codart;
$curp= odbc_exec($cnx,$reqp );
$nbpa=odbc_result($curp,1);
$nbligne = $nbligne + $nbkit + $nbpa;
if ($nbkit > 1)
$nbligne = $nbligne + 2;
if ($nbpa > 1)
$nbligne = $nbligne + 2;

if ($nbligne > 5)
$totpage =$totpage +1;
//echo $totpage;

?>
<head>
<title>Edition d'article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--

function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table width="100%"><tr><td>&nbsp;</td></tr></table>
<table width="100%">
  <tr><td align="center" width="20%"><span class="noir_16"><strong>Direction Gestion des Stocks</strong></span></td>
  <td align="center" width="55%"><span class="noir_16"><strong>Fiche d'article : <?php echo $codart;?></strong></span></td>
  <td width="13%"><span class="noir_16"> <strong>Edit&eacute;e le : </strong></span></td>
  <td width="12%"><span class="noir_16"><strong><?php echo $datehh;?></strong></span></td>
</tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Division GES</strong></span></td>
    <td align="center" width="55%"><span class="noir_16"><strong><?php echo $artlib;?></strong></span></td>
    <td colspan="2"><span class="noir_16"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Service Gestion</strong></span></td>
    <td align="center" width="55%">&nbsp;</td>
    <td colspan="2"><strong>Page : <?php echo $nbpage.' / '.$totpage;?></strong></td>
  </tr>
</table>
<table align="center" width="100%"><tr><td>&nbsp;</td></tr></table>
<tr><td>
<table width="100%" align="center" >
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
<table width="100%">
  <tr>
    <td><span class="noir_16_b">Groupe :</span> </td>
    <td><?php $req="select * from grp where ETATCOD = 1 and grpcod=".$codgr;
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
		$dcrg =odbc_result($cur,3);
		echo $codg." - ".$nomg;
		$grpparc =odbc_result($cur,7);
		//echo $grpparc;
	}
	?>    </td>
    <td width="35%"><span class="noir_16_b">Sous groupe</span></td>
    <td width="18%">
        <?php $reqsgrp="select * from sgrp where grpcod =".$codgr." and sgrcod=".$codsgr; //." and sgrcpd=".$codsgr;
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$cods =odbc_result($curs,1);
		$noms =odbc_result($curs,2);
		$dcrs =odbc_result($curs,3);
		echo $cods." - ".$noms;			
	}
	echo "</td>";	
	?>  
  </tr>
  <tr>
    <td width="22%"><span class="noir_16_b">Num :</span></td>
    <td width="25%"><?php echo $artnum;?></td>
    <td><span class="noir_16_b">Code :</span></td>
    <td><strong><?php echo $codart;?></strong></td>
  </tr>
  <tr>
    <td><span class="noir_16_b">D&eacute;signation :</span> </td>
    <td><?php echo $artlib;?></td>
    <td><span class="noir_16_b">Type :</span> </td>
    <td><?php $reqtyp="select * from TYPART where tarcod=".$arttyp;
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
		$codty =odbc_result($curtyp,1);
		$nomty =odbc_result($curtyp,2);
		echo $codty." - ".$nomty;	
	}
	?>	</td></tr>
  <tr>
  	<td><span class="noir_16_b">Domaine :</span></td>
    <td><?php $reqdom="select * from domaine where etatcod=1 and domcod=".$artdom;
	$curdom= odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$coddom =odbc_result($curdom,1);
		$nomdom =odbc_result($curdom,2);
		echo $coddom." - ".htmlentities($nomdom);	
	}
	?>    </td>
    <td><span class="noir_16_b">Nbr/V&eacute;hicule:</span></td>
    <td><?php echo $artnbv;?></td>
  </tr>
  <tr>
    <td><span class="noir_16_b">Organe/Kit/Pi&egrave;ce:</span></td>
    <td><?php if ($typorg==1)
	  echo ' Organe';
	  if ($typorg==2)
	  echo ' Kit';
	  if ($typorg==3)
	  echo 'Pièce';
	  ?>	</td>
    <td><span class="noir_16_b">Dimension :</span></td>
	<td><?php echo $dimen;?></td></tr>
	<?php //si l'article est du parcs => il existe un constructeur sinon => pas de constructeur
	if($grpparc==1)
	{
	?>
    <tr>
      <td width="22%"><span class="noir_16_b">Constructeur v&eacute;hicule:</span></td>
      <td><?php echo $tabref[1][1]." - ".$tabref[1][2];?></td>
      <td><span class="noir_16_b">R&eacute;f&eacute;rence constructeur :</span></td>
      <td><?php echo $tabref[1][3];?></td>
    </tr>
  <?php }
	//echo $nbref;
	if ($nbref > 1)
	{
	//echo 'oui';
		if ($nbref == 2)
		{
		?>
  <tr>
    <td><span class="noir_16_b">Fabriquant pi&egrave;ces 1  :</span></td>
    <td><?php echo $tabref[2][1]." - ".$tabref[2][2];?></td>
    <td><span class="noir_16_b">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    <td><?php echo $tabref[2][3];?></td>
  </tr>
  <?php }
		else
		{
		?>
  <tr>
    <td><span class="noir_16_b">Fabriquant pi&egrave;ces 1  :</span></td>
    <td><?php echo $tabref[2][1]." - ".$tabref[2][2];?></td>
    <td><span class="noir_16_b">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    <td><?php echo $tabref[2][3];?></td>
  </tr>
  <tr>
    <td><span class="noir_16_b">Fabriquant pi&egrave;ces  2:</span></td>
    <td><?php echo $tabref[3][1]." - ".$tabref[3][2];?></td>
    <td><span class="noir_16_b">R&eacute;f&eacute;rence Fabriquant  2: </span></td>
    <td><?php echo $tabref[3][3];?></td>
  </tr>
	<?php }
	}
	?>
</table>
</fieldset></td></tr><tr><td>&nbsp;</td></tr>
	<tr><td>
	<fieldset>
	<legend>Gestion : </legend>
	<table width="100%">
  	<tr>
  	<td width="31%"><span class="noir_16_b">Etat :</span></td>
  	<td width="20%"><?php $reqeta="select * from ETAT where etatcod=".$artetat;
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$codet =odbc_result($cureta,1);
		$nomet =odbc_result($cureta,2);
		echo $codet." - ".$nomet;			
	}
	?>	</td>
  	<td width="28%"><span class="noir_16_b">Unit&eacute; de distribution :</span></td>
  	<td colspan="2">
    <?php $requd="select * from UDIST where udcod=".$artud;
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,7);
		echo $codud." - ".htmlentities($nomud);			
	}
	?>	</td>
  	</tr>
  	<tr>
    <td><span class="noir_16_b">Stock alerte :</span> </td>
  	<td><?php echo $artsa;?></td>
  	<td><span class="noir_16_b">Delais de livraison :</span> </td>
  	<td width="7%"><?php echo $artdl;?></td>
	<td width="14%"><span class="noir_16_b"> : Jours </span></td>
  	</tr>
  	<tr>
    <td><span class="noir_16_b">Stock de securit&eacute; :</span> </td>
  	<td><?php echo $artss;?></td>
  	<td><span class="noir_16_b">Delais de securit&eacute; :</span> </td>
  	<td><?php echo $artds;?></td>
	<td><span class="noir_16_b">: Jours </span></td>
  	</tr>
  	<tr>
  	<td><span class="noir_16_b">Consommation moyenne mensuelle:</span></td>
  	<td><?php echo $artcmoy;?></td>
  	<td><span class="noir_16_b">Mode de gestion :</span></td>
  	<td colspan="2"><?php $reqmges="select * from MODGES where mgecod=".$artmges;
	$curmges= odbc_exec($cnx,$reqmges );
	while (odbc_fetch_row($curmges))     
	{
		$codmges =odbc_result($curmges,1);
		$nommges =odbc_result($curmges,2);
		echo $codmges." - ".$nommges;			
	}
	?>	</td>
  	</tr>
  	<tr>
  	  <td><span class="noir_16_b">Exonor&eacute; T.V.A : </span></td>
  	  <td><?php if($artexo==1)
	 	echo 'Non';
		else echo 'Oui';?></td>
  	  <td>&nbsp;</td>
  	  <td colspan="2">&nbsp;</td>
	  </tr>
	</table>
	</fieldset></td></tr><tr><td>&nbsp;</td></tr>
	
	<?php //si l'article est du parcs => il existe kit/organe sinon => pas de kit/ organe
if($grpparc==1)
{
	$nbparc1=1;
	$nbkit1=1;
	$back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                   
	$bgcolor = $back_color2;
	if ($nbkit!=0)
	{
	//$nbligne=$nbligne + $nbkit;
	?>
	<tr><td>
	<fieldset>
	<legend>Organe / Kit / Pièce</legend>
	<table width="100%" align="left">
	<tr>
	<td width="14%" align="center"><span class="noir_16_b">Num</span></td>
	<td width="14%" align="center"><span class="noir_16_b">Code</span></td>
	<td width="72%" align="center"><div align="left"><span class="noir_16_b">D&eacute;signation</span></div></td>
	</tr>
	<?php //$tabkit=split(';',$artkit);
	$reqk1="select orgkit.orgcod, orgkit.kitnum, art.artlib from orgkit, art where kitcod =".$codart." and art.artcod=orgkit.orgcod order by orgkit.kitnum";
	//echo $reqk1;
	$curk1= odbc_exec($cnx,$reqk1);
	while (odbc_fetch_row($curk1))     
	{
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$codorg1 =odbc_result($curk1,1);
		$norg1 =odbc_result($curk1,2);
		$liborg1 =odbc_result($curk1,3);
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td>'.$norg1.'</td><td>'.$codorg1.'</td><td>'.$liborg1.'</td></tr>';
	}
	?>
  	</table></fieldset></td></tr>
	<tr><td>&nbsp;</td></tr>
	<?php }
	// liste des autres parcs utilisateurs
	if($nbkit >=2)
	{
	if ($nbkit > 10)
	{
		$nbpage =$nbpage + 1;
		$rest = $nbligne - $nbkit + 10;
		//echo $nbligne.'lin'.$rest.'res'.$nbkit;
		for($cc=1; $cc<$rest ;$cc ++)
		{
		echo '<tr><td>&nbsp;</td></tr>';
		}
	?>
<tr><td>	
 <table width="100%">
 <tr><td align="center" width="28%"><span class="noir_16"><strong>Direction Gestion des Stocks</strong></span></td>
 <td align="center" width="44%"><span class="noir_16"><strong>Fiche d'article : <?php echo $codart;?></strong></span></td>
  <td width="10%"><span class="noir_16"> <strong>Edit&eacute; le : </strong></span></td>
  <td width="18%"><span class="noir_16"><strong><?php echo $datehh;?></strong></span></td>
</tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Division GES</strong></span></td>
    <td align="center" width="44%"><strong><?php echo $artlib;?></strong></td>
    <td colspan="2"><span class="noir_16"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Service Gestion</strong></span></td>
    <td align="center" width="44%">&nbsp;</td>
    <td colspan="2"><strong>Page : <?php echo $nbpage.' / '.$totpage;?></strong></td>
  </tr>
</table>
</td></tr>
<?php }
	}
	if ($nbpa>0)
	{
	//$nbligne=$nbligne + $nbpa;
	//echo $nbligne;
	?>
	<tr><td>
	<fieldset>
	<legend>Autres parcs </legend>
	<table width="100%" align="left">
	<tr>
	<td width="14%" align="center"><span class="noir_16_b">Num parc</span></td>
	<td width="14%" align="center"><span class="noir_16_b">Code parc</span></td>
	<td width="72%" align="center"><div align="left"><span class="noir_16_b">D&eacute;signation parc</span></div></td>
	</tr>
	<?php $reqp1="select artparc.grpcod, artparc.numparc, grp.grplib from grp, artparc where grp.ETATCOD = 1 and artparc.grpcod=grp.grpcod and artparc.artcod=".$codart;
	$curp1= odbc_exec($cnx,$reqp1);
	while (odbc_fetch_row($curp1))     
	{
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$codparc1 =odbc_result($curp1,1);
		$nparc1 =odbc_result($curp1,2);
		$libparc1 =odbc_result($curp1,3);
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td>'.$nparc1.'</td><td>'.$codparc1.'</td><td>'.$libparc1.'</td></tr>';
	}
	$nbparc1=$nbpa+1;
	?>
	</table></fieldset></td></tr><tr><td>&nbsp;</td></tr>
	<?php }
	if($nbpa >=2)
	{
	
	if ($nbligne >= 6)
	{
		if($totpage > $nbpage )
		$nbpage =$nbpage + 1;
		$rest = 27 - $nbligne;
		//echo $nbligne.'lin'.$rest.'res'.$nbpa;
		for($cc=1; $cc<$rest ;$cc ++)
		{
		echo '<tr><td>&nbsp;</td></tr>';
		}
	?>
<tr><td>	
 <table width="100%">
 <tr><td align="center" width="28%"><span class="noir_16"><strong>Direction Gestion des Stocks</strong></span></td>
 <td align="center" width="44%"><span class="noir_16"><strong>Fiche d'article : <?php echo $codart;?></strong></span></td>
  <td width="10%"><span class="noir_16"> <strong>Edit&eacute; le : </strong></span></td>
  <td width="18%"><span class="noir_16"><strong><?php echo $datehh;?></strong></span></td>
</tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Division GES</strong></span></td>
    <td align="center" width="44%"><span class="noir_16"><strong><?php echo $artlib;?></strong></span></td>
    <td colspan="2"><span class="noir_16"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="noir_16"><strong>Service Gestion</strong></span></td>
    <td align="center" width="58%">&nbsp;</td>
    <td colspan="2"><strong>Page : <?php echo $nbpage.' / '.$totpage;?></strong></td>
  </tr>
</table>
</td></tr>
<tr><td>&nbsp;</td></tr>
<?php }
	}
}
//tester si il existe dans un magasin
	$reqmag11="select count(*) from artmag where artcod =".$codart;
	$curmag11= odbc_exec($cnx,$reqmag11);
	$nbmag11 =odbc_result($curmag11,1);
	if($nbmag11!=0)
	{
?>
	<tr><td>
	<fieldset>
	<legend>Magasins de stockage : </legend>
	<table width="100%">
  	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from mag where ETATCOD = 1 ";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =odbc_result($curm,2);
		$reqmag2="select count(*) from artmag where artcod =".$codart." and magcod=".$codma;
		$curmag2= odbc_exec($cnx,$reqmag2);
		$nbmag2 =odbc_result($curmag2,1);
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		if($nbmag2!=0)
		{
		echo '<tr bgcolor="'.$bgcolor.'"><td>'.$codma.'</td><td>'.$nomma.'</td></tr>';
		}
	}
	?>
	</table></fieldset></td></tr>
	<?php }
	if($totpage >1)
	{
	$rest = 23 - $nbligne;
	for($cc=1; $cc<$rest ;$cc ++)
		{
		echo '<tr><td>&nbsp;</td></tr>';
		}
	}
	?>
	<tr><td>&nbsp;</td></tr>
	<tr><td width="100%">
<fieldset>
<legend>Signature : </legend><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="33%">
<table width="100%">
<tr><td><strong>G.E.S  </strong></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>
</td>
  <td width="34%">
<table width="100%">
<tr><td><strong>Chef du Service  </strong></td></tr>
<tr><td><strong>Gestion </strong></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>
 </td>
  <td width="33%"><table width="100%">
<tr><td><strong>Service Magasin </strong></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>
</td>
</tr>
</table>
</fieldset>
</td></tr>
	</table></body>
<script language="JavaScript" type="text/JavaScript">
<!--
window.print();
</script>

</html>