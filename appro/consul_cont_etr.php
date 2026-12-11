<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$execont=$_REQUEST['execont'];
$code=$_REQUEST['code'];
$datecont=$_REQUEST['datecont'];

$req="select * from contETRe where contexe = ".$execont." and contcod=".$code." and CONTDATC='".$datecont."'";
$curcont= odbc_exec($cnx,$req);

$row_Recordset1 = odbc_fetch_row($curcont);
if ( $row_Recordset1 != null ) 
{
	$codcont =odbc_result($curcont,1);
	$execont =odbc_result($curcont,2);
	$libcont =odbc_result($curcont,3);
	$etbcod =odbc_result($curcont,4);
	$opecod =odbc_result($curcont,5);
	$opeexe =odbc_result($curcont,6);
	$datec =substr(odbc_result($curcont,8),6,2).'/'.substr(odbc_result($curcont,8),4,2).'/'.substr(odbc_result($curcont,8),0,4);
	$frscod =odbc_result($curcont,9);
	$nat =odbc_result($curcont,10);
	$duree =odbc_result($curcont,11);
	$datedebut =substr(odbc_result($curcont,12),6,2).'/'.substr(odbc_result($curcont,12),4,2).'/'.substr(odbc_result($curcont,12),0,4);
	$datefin =substr(odbc_result($curcont,13),6,2).'/'.substr(odbc_result($curcont,13),4,2).'/'.substr(odbc_result($curcont,13),0,4);
	$nbart=odbc_result($curcont,14);

	if($nat==01)
	$natlib='Cadre 20% Montant';
	else if($nat==02)
	$natlib='Cadre 20% Quantit&eacute;';
	else
	$natlib='Min - Max';

	$reqtt="select * from contval where contexe = ".$execont." and contcod=".$code." and CONTDATC='".$datecont."' order by CONTNUM ";
	$curtt= odbc_exec($cnx,$reqtt);
	$i=1;
	$val=array();
	while (odbc_fetch_row($curtt))
		{
			$val[1][$i] = odbc_result($curtt,5);
			$val[2][$i] = odbc_result($curtt,6);
			$i=$i+1;
		}
}
?>
<head>
<title>Consultation Contrat Local</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<?php 
$reqnbr='select count(distinct(artcod)) from contETRd where contexe = '.$execont.' and contcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation de Contr&acirc;t</div></td></tr>
</table>
<br/>
<table>
	<tr><td align="center"><a href="edite_cont_etr_cont.php?code=<?php echo $code;?>&execont=<?php echo $execont;?>&datecont=<?php echo $datecont;?>" target="_blank">Imprimer</a> <a href="edite_cont_etr.php?code=<?php echo $code;?>&execont=<?php echo $execont;?>&datecont=<?php echo $datecont;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td></tr>
</table>

<table width="80%" align="center">
<tr><td rowspan="4">
<fieldset><legend>Ent&ecirc;te : </legend>
<table width="98%" align="center">
  <tr>
    <td width="20%"><span class="Libelle"> Num Contr&acirc;t: </span></td>
    <td width="20%"><?php echo $code."/".$execont;?></td>
    <td width="5%">&nbsp;</td>
    <td width="25%"><span class="Libelle">Du :</span> </td>
    <td width="30%"><?php echo $datec;?></td>
  </tr>
  <tr>
    <td><span class="Libelle"> Date debut : </span> </td>
    <td><?php echo $datedebut;?></td>
    <td>&nbsp;</td>
    <td><span class="Libelle"> Date fin : </span> </td>
    <td><?php echo $datefin;?><tr>
    <td><span class="Libelle">Nature Contr&acirc;t:</span></td>
    <td><?php echo $nat." - ".$natlib;?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td><span class="Libelle">Dur&eacute;:</span></td>
    <td><?php echo $duree;?> Ann&eacute;es</td>
    <td>&nbsp;</td>
    <td><span class="Libelle">Nombre total des articles  :</span></td>
    <td><?php echo $nbart;?></td>
  </tr>
  <tr>
    <td><span class="Libelle">Libell&eacute; : </span></td>
    <td colspan="4"><?php echo $libcont;?></td>
  </tr>
  <tr>
    <td><span class="Libelle">Fournisseur:</span></td>
    <?php
		$reqfrs="select * from frs where FRScod=".$frscod;
		$curfrs= odbc_exec($cnx,$reqfrs);
		$codfrs =odbc_result($curfrs,1);
		$libfrs =substr(odbc_result($curfrs,2),0,40);
	?>
    <td colspan="4"><?php echo $codfrs." - ".$libfrs;?></td>
  </tr>
  <tr>
    <td colspan="5"><table width="100%" border="1" cellpadding="1">
      <tr>
        <td colspan="3" align="center"><span class="Libelle">Valeur total TTC:</span></td>
      </tr>
      <?php 
		for($cp=1;$cp<=$duree;$cp++)
	{
	?>
      <tr>
        <td align="center" width="40%"><span class="Libelle"><?php echo $cp;?>&egrave;re Ann&eacute;e </span></td>
        <td width="30%"><span class="Libelle">Min : </span><?php echo number_format($val[2][$cp],3,'.',' ');?></td>
        <td width="30%"><span class="Libelle">Max : </span><?php echo number_format($val[1][$cp],3,'.',' ');?></td>
      </tr>
      <?php 
	}
	?>
    </table></td>
  </tr>
</table>
</fieldset></td>
</tr></table>

<table width="100%" align="center">
<?php
$tabart=array();
if ($nb > 0)
{
	$cpart=1;
	$req1="select distinct(artcod),artseq from contETRd where contexe = ".$execont." and contcod=".$code." and CONTDATC ='".$datecont."' order by artseq ";
	$cur1=odbc_exec($cnx,$req1);
	while (odbc_fetch_row($cur1))
	{
	$tabart[$cpart] = odbc_result($cur1,1);
	$cpart=$cpart+1;
	}
?>
<tr><td>
<fieldset><legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
	<td width="4%" rowspan="2"><span class="Libelle"> N&deg;</span></td> 
	<td width="8%" rowspan="2" align="center"><span class="Libelle"> Code</span></td>
	<td width="18%" rowspan="2" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
	<td width="34%" rowspan="2" align="center"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="3%" rowspan="2" align="center"><span class="Libelle"> U.D</span></td>
<?php 
for($i=1;$i<=$duree;$i++)
{
	if($nat==3)
	{
	?>
	<td colspan="5" align="center"><span class="Libelle"><?php echo $i;?> ere Ann&eacute;e</span></td>
	<?php 
	}
	else
	{
	?>
	<td colspan="4" align="center"><span class="Libelle"><?php echo $i;?> ere Ann&eacute;e</span></td>
	<?php 
	}
}
?>
</tr>
<tr><?php 
for($i=1;$i<=$duree;$i++)
{
?>

<?php 
	if($nat==3)
	{
?>
  <td width="4%" align="center"><span class="Libelle">Qt&eacute; Min</span></td>
  <td width="4%" align="center"><span class="Libelle">Qt&eacute; Max</span></td>
  <?php 
  	}
	else
	{  
	  ?>
	  <td width="4%" align="center"><span class="Libelle">Qt&eacute;</span></td>
	  <?php 
	 }
 ?>
  <td width="7%" align="center"><span class="Libelle">P.U.H.T</span></td>
  <td width="7%" align="center"><span class="Libelle">P.U TTC</span></td>
  <td width="7%" align="center"><span class="Libelle">P.Total TTC</span></td>

<?php 
}
?></tr>
<?php 
 echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;
for($cpt=1; $cpt<=$nb; $cpt++)
{

	$reqart="select * from art where artcod =".$tabart[$cpt];
	$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artdl= odbc_result($curart,11);
		$artds= odbc_result($curart,12);
		$artss= odbc_result($curart,5);
		$artsa= odbc_result($curart,4);
		$artud= odbc_result($curart,6);
	}
//-------a verifier ----------	
	$update="update contd set artseq =".$seq." where contexe = ".$execont." and contcod=".$code." and CONTDATC ='".$datecont."' and artcod =".$tabart[$cpt];
//	$curupdate= odbc_exec($cnx,$update );

	//liste de references de l article 
	$const=array();
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$tabart[$cpt]." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = ltrim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//echo $const[1][1];
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$tabart[$cpt]." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =ltrim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	
	echo '<tr><td align="center">'.$seq.'</td><td width="10%">'.$tabart[$cpt].'</td>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>';
		echo $const[$i][2];
		echo '</td></tr>';
	}
	
	echo '</table></td><td>'.$artlib.'</td>';
	
//-------	
	$requd="select * from UDIST where udcod=".$artud;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,7);
		$n1 =odbc_result($curud,2);
		$n2 =odbc_result($curud,4);
		if ($artud==01) echo '<td align="center">'.$n1.'</td>';
		else echo '<td align="center">'.$n1.'-'.$n2.'</td>';
	}
//----------
	
$req2="select * from contETRd where contexe = ".$execont." and contcod=".$code." and CONTDATC ='".$datecont."' and artcod=".$tabart[$cpt]." order by EXENUM";
$cur2= odbc_exec($cnx,$req2);
//echo $req2;

while (odbc_fetch_row($cur2))
{
	$exenum = odbc_result($cur2,4);
	$udart = odbc_result($cur2,12);
	$qtemax = odbc_result($cur2,7);
	$qtemax1=(int) ($qtemax);
	$qtemin = odbc_result($cur2,8);
	$qtemin1=(int) ($qtemin);
	
	$seqart = odbc_result($cur2,6);
	
	$puht= odbc_result($cur2,9);
	$puttc= odbc_result($cur2,10);
	$ptttc= odbc_result($cur2,11);	

	$refart=odbc_result($cur2,13);
	
	if ($nat==3)
	{
	echo '<td align="right">'.$qtemin1.'</td>';
	echo '<td align="right">'.$qtemax1.'</td>';
	}
	else
	{
	echo '<td align="right">'.$qtemax1.'</td>';
	}
	
	echo '<td align="right">'.number_format($puht,3,'.',' ').'</td>';
	echo '<td align="right">'.number_format($puttc,3,'.',' ').'</td>';
	echo '<td align="right">'.number_format($ptttc,3,'.',' ').'</td>';
}
	echo '</tr>';
	$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php
}
?>
<tr><td align="center">
<table align="center">
	<tr><td><input type="button" name="retour" value="Retour" onClick="Javascript:window.location = 'ges_cont.php';"/></td></tr>
</table>
</td></tr>
</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>