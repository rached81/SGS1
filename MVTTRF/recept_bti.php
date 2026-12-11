<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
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
	$srv =odbc_result($curbti,8);
	$magdem =odbc_result($curbti,6);
	$magexp =odbc_result($curbti,7);
	$a=substr($btidate,0,4);
	$m=substr($btidate,4,2);
	$j=substr($btidate,6,2);
}
?>
<head>
<title>BTI re�ue</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() {
window.location='ges_bti.php';
}
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'recept_bti.php?code='+cod+'&exebti='+exe;
}
function JSverifqte(liv,dem,rec) {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
var qterec=0;
qterec= document.getElementById(rec).value;
if(qterec>liv)
	{
	alert('Qte r&eacute;&ccedil;ue incorrecte (qte livr&eacute;e) ');
	document.getElementById(rec).value=liv;
	}
/*else if(qteliv>dem)
	{
	alert('Qte livr&eacute; incorrecte qte demand&eacute;e');
	document.getElementById(var1).value=0;
	}*/
}
</script>
</head>
<body background="../images/sigle.gif">
<?php 
//********validation**************************************************************************
if(isset($_POST['valider']))
{

$nbart=$_POST['nbart'];
for ($j=1 ; $j<=$nbart ;$j++)
{
		$codart=$_POST['codart'.$j];
		$obs=$_POST['obs'.$j];
		$obs="";
		//$qtecom=$_POST['qtecom'.$j];	
		//if(empty($_POST['qtecom'.$j])) $qtecom=0;
		
		$qterecep=$_POST['qterecep'.$j];
		if(empty($_POST['qterecep'.$j])) $qterecep=0;

		$reqmodif2="update btid  set BTIQREC=".$qterecep." , ETBONCOD = 14 , artnote='".$obs."' where btiexe = ".$exebti." and bticod=".$code." and artcod =".$codart;
		$curmodif2= odbc_exec($cnx,$reqmodif2);
		
		//           la mise à jour du stock des deux magasins 
		$reqstk1="select * from stk where artcod=".$codart." and magcod=".$magdem." and stkexe=".$_SESSION['exe'];
		echo $reqstk1;
		$curstk1=odbc_exec($cnx,$reqstk1);
		$stkent1=odbc_result($curstk1,6);
		$stkfin1=odbc_result($curstk1,8);
		//echo '<br> mag1 ent'.$stkent1.' fin '.$stkfin1;
		$reqstk2="select * from stk where artcod=".$codart." and magcod=".$magexp." and stkexe=".$_SESSION['exe'];
		echo $reqstk2;
		$curstk2=odbc_exec($cnx,$reqstk2);
		$stksort2=odbc_result($curstk2,7);
		$stkfin2=odbc_result($curstk2,8);
		//echo '<br> mag2 srt'.$stksort2.' fin '.$stkfin2;
		
		$stkent=$stkent1+$qterecep;
		$stkfin=$stkfin1+$qterecep;
		$stksort=$stksort2+$qterecep;
		$stkfinf=$stkfin2-$qterecep;
		
		$reqmodif3="update stk  set STKENT=".$stkent." , STKACT  = ".$stkfin." where stkexe = ".$_SESSION['exe']." and magcod=".$magdem." and artcod =".$codart;
		$curmodif3= odbc_exec($cnx,$reqmodif3);
		
		$reqmodif4="update stk  set STKSORT=".$stksort." , STKACT  = ".$stkfinf." where stkexe = ".$_SESSION['exe']." and magcod=".$magexp." and artcod =".$codart;
		$curmodif4= odbc_exec($cnx,$reqmodif4);
	}
		//  la mise à jour du BTIE  : etat = livr&eacute;
		$reqmodif="update btie  set ETBONCOD = 14 where btiexe = ".$exebti." and bticod=".$code;
		$curmodif= odbc_exec($cnx,$reqmodif);
	?>
	<script language="javascript">
		window.location ='ges_bti.php?';
	</script>
	<?php 
}
//**********************************************************************************
$reqnbr='select count(*) from btid where btiexe = '.$exebti.' and bticod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<input type="hidden" name="nbart" value="<?php echo $nb;?>"/>
<table align="center" width="100%">
	<tr><td> <div align="center" class="Titre_bleu">Reception  du Bon  de Transfert Inter Magasin (B.T.I)</div></td></tr>
</table>
<br>
<table width="80%" align="center">
  <tr><td rowspan="4">
  <fieldset><legend>Ent&ecirc;te : </legend>
      <table width="100%">
        <tr>
          <td width="24%"><span class="Libelle"> Num BTI : </span></td>
          <td width="27%"><input type="text" name="code1" value="<?php echo $codbti;?>" disabled="disabled" size="10"/></td>
          <td width="4%">&nbsp;</td>
          <input type="hidden" name="code" value="<?php echo $codbti;?>"/>
          <input type="hidden" name="exe" value="<?php echo $exebti;?>"/>
          <td width="26%"><span class="Libelle">Exercice : </span></td>
          <td width="19%"><input type="text" value="<?php echo $exebti?>" name="exe1" disabled="disabled" size="10"/>
              <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
        </tr>
        <tr>
          <td><span class="Libelle">Journal BTI:</span></td>
          <td><select name="jou1" disabled="disabled"/>
            <option value="" selected="selected"><?php echo $joucod;?></option>
            </td>
          <td>&nbsp;</td>
          <td><span class="Libelle">Date :</span></td>
          <td><input type="text" name="dateapp1" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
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
    <?php if($nb>0)
	{
	?>
<td align="center"><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank">Imprimer</a><br><br><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
    <?php }	?>
</table>

<table width="100%" align="center">
<?php $seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
	<td width="4%"><span class="Libelle"> N&deg;</span></td> 
	<td width="10%"><span class="Libelle"> Code</span></td>
	<td width="20%"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
	<td width="25%"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="3%"><span class="Libelle">U.D</span></td>
	<td width="3%"><span class="Libelle">Qt&eacute; Dem</span></td>
	<td width="5%"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>
	<td width="5%"><span class="Libelle">Qt&eacute; Re&ccedil;ue   </span></td>
	<td width="10%"><span class="Libelle">Observations</span></td>
</tr>
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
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
	
	$seqart = odbc_result($cur2,3);
	$obs= odbc_result($cur2,11);
	//$refart= odbc_result($cur2,8);
	$reqart='';
	$reqart="select * from art where artcod =".$artcod;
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
	echo '<tr><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';;
	}
	
	
	echo '</table></td><td width="30%">'.$artlib.'</td><td>';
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

echo '</td><td>'.$qtedem1.'</td>';
echo '<td>'.$qteliv1.'</td>';
$var1='qterecep'.$seq;
?>
<td><input type="text" name="qterecep<?php echo $seq;?>"  id="<?php echo $var1; ?>" value="<?php echo $qteliv1;?>" maxlength="10"  size="5" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" onChange="Javascript:JSverifqte(<?php echo $qteliv1; ?>,<?php echo (int) $qtedem1; ?>,'<?php echo $var1; ?>');"/></td>

<td><input type="text" name="obs<?php echo $seq;?>" value="<?php echo $obs;?>" maxlength="40"/></td>
</tr>
<?php 
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php 
}
?>
<tr></tr>
<tr>
<td align="center"><table><tr>
<td><input type="submit" name="valider" value="Valider" /></td>
<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>