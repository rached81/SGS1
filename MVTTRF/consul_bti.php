<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");

$exebti=$_REQUEST['exebti'];
$code=$_REQUEST['code'];

$req="select * from btie where btiexe = ".$exebti." and bticod=".$code;
$curbti= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curbti);
if ( $row_Recordset1 != null ) 
{
	$codbti =odbc_result($curbti,1);
	$exebti =odbc_result($curbti,2);
	$joucod =odbc_result($curbti,10);
	$btidate =odbc_result($curbti,3);
	$btidrec =odbc_result($curbti,5);
	$srv =odbc_result($curbti,8);
	$magdem =odbc_result($curbti,6);
	$magexp =odbc_result($curbti,7);
	$a=substr($btidate,0,4);
	$m=substr($btidate,4,2);
	$j=substr($btidate,6,2);
	$d_bti=substr($btidate,6,2)."/".substr($btidate,4,2)."/".substr($btidate,0,4);
	$dr_bti=substr($btidrec,6,2)."/".substr($btidrec,4,2)."/".substr($btidrec,0,4);

}
?>
<head>
<title>BTI detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() {
window.location='ges_bti.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<?php 

$reqnbr='select count(*) from btid where btiexe = '.$exebti.' and bticod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<input type="hidden" name="nbart" value="<?php echo $nb;?>"/>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation de Demande de Transfert Inter Magasin (B.T.I)</div></td></tr>
</table>
<br>
<table width="80%" align="center">
<tr><td rowspan="4">
<fieldset><legend>Ent&ecirc;te :</legend>
	<table width="100%">
		<tr>
			<td width="24%"><span class="Libelle"> Num BTI : </span></td>
			<td width="27%"><input type="text" name="code1" value="<?php echo $codbti;?>" disabled="disabled" size="10"/>/<input type="text" value="<?php echo $exebti?>" name="exe1" disabled="disabled" size="10"/></td>
			<td width="4%">&nbsp;</td>
			<td width="26%"><span class="Libelle">Date cr&eacute;ation :</span></td>
			<td width="19%"><?php  echo $d_bti;?></td>
		</tr>
		<tr>
			<td><span class="Libelle">Journal BTI:</span></td>
			<td><select name="jou1" disabled="disabled"/>
			<option value="" selected="selected"><?php echo $joucod;?></option></td>
			<td>&nbsp;</td>
			<td><span class="Libelle">Date r&eacute;ception :</span></td>
			<td><?php  echo $dr_bti;?><!--<input type="text" name="dateapp1" value="<?php // echo $dateacc;?>" disabled="disabled" size="10"/>--></td>
		</tr>
		<tr>
			<td><span class="Libelle">Magasin demandeur:</span></td>
			<td><select name="magdem" disabled="disabled"/>
			<option value="<?php echo $magdem;?>"><?php echo $magdem;?></option></td>
			<td>&nbsp;</td>
			<td><span class="Libelle">Magasin expediteur:</span></td>
			<td><select name="magexp" disabled="disabled"/>
			<option value="<?php echo $magexp;?>"><?php echo $magexp;?></option></td>
		</tr>
		<tr>
			<td><span class="Libelle">Service  demandeur:</span></td>
			<td><select name="select" disabled="disabled"/>
			<option value="<?php echo $srv;?>"><?php echo $srv;?></option></td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
	</table>
</fieldset></td>

<?php 
$req_et='select * from btie where btiexe = '.$exebti.' and bticod='.$code;
$res_et= odbc_exec($cnx,$req_et );
$etat =odbc_result($res_et,9);

if ($etat==0) {

}
else
{
if($nb>0)	{ ?>
<td align="center"><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank">Imprimer</a><br><br><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
<?php }	
}
?>
</tr>
</table>
<table width="100%" align="center">
<?php $seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset><legend>Detail :</legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
	<td width="4%"><span class="Libelle"> N&deg;</span></td> 
	<td width="10%"><span class="Libelle"> Code</span></td>
	<td width="20%"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
	<td width="34%"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="3%"><span class="Libelle">U.D</span></td>
	<td width="3%"><span class="Libelle">Qt&eacute; Dem</span></td>
	<td width="3%"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>
	<td width="3%"><span class="Libelle">Qt&eacute; R&eacute;&ccedil;ue </span></td>
	<td width="10%"><span class="Libelle">Observations</span></td>
</tr>
<?php
$req2='select * from btid where btiexe = '.$exebti.' and bticod='.$code.' order by BTISEQ';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,4);
	$udart = odbc_result($cur2,9);
	$qtedem = odbc_result($cur2,5);
	$qtedem1=(int) ($qtedem);
	
	$qteliv = odbc_result($cur2,6);
	$qteliv1=(int) ($qteliv);
	if ($qteliv1== 0)  $qteliv1= "---";
	$qterec = odbc_result($cur2,7);
	$qterec1=(int) ($qterec);
	if ($qterec1== 0)  $qterec1= "---";
	
	$seqart = odbc_result($cur2,3);
	$obs= odbc_result($cur2,11);
	//$refart= odbc_result($cur2,8);
	$reqart='';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );

	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artdl= odbc_result($curart,11);
		$artds= odbc_result($curart,12);
		$artss= odbc_result($curart,5);
		$artsa= odbc_result($curart,4);
		$artcmoy= odbc_result($curart,29);
	}
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = odbc_result($curstk,1);	
	//*************************************************
	//calcule de qte calcul&eacute;e par le système : q = ((DL+DS)/30)*Consom - Qte en cours
	//consom = (SS/DS)*30
	// la consommation est en mois mais le delais est en jours !!!!!
	/////$consom=($artss/$artds)*30;
	//echo $consom;
	$encour=0;
	$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
	$qtecalc = round($qtecalc1,0);
	
	//$name="codart".$seq;
	//liste de references de l article 
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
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
		$const[$ct][2] =trim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	echo '<tr><td align="center">'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';;
	}
	echo '</table></td><td width="30%">'.$artlib.'</td><td align="center">';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if ($udart==01) echo $n1;
 	else echo $n1.'-'.$n2;
	}
echo '</td><td align="right">'.$qtedem1.'</td>';
echo '<td align="right">'.$qteliv1.'</td>';
echo '<td align="right">'.$qterec1.'</td>';
echo '<td>'.$obs.'</td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php 
}
?>
<tr>
<td align="center"><table><tr>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
</table>
</form>
<br><table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>