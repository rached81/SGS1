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
?><head>
<form name="f1" action="" >
<input type="hidden" name="bti_cod" value="<?php echo $code;?>">
<input type="hidden" name="bti_exe" value="<?php echo $exebti;?>">
</form>

<title>BTI livrer</title>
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
window.location = 'liv_bti.php?code='+cod+'&exebti='+exe;
}
function JSverifqte(dem,qte,var1) {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
var qteliv=0;
qteliv= document.getElementById(var1).value;
if(qteliv>qte)
	{
	alert('Qte livr&eacute; incorrecte qte permise');
	document.getElementById(var1).value=0;
	}
else if(qteliv>dem)
	{
	alert('Qte livr&eacute; incorrecte qte demand&eacute;e');
	document.getElementById(var1).value=0;
	}
}
</script>
</head>
<body background="../images/sigle.gif">
<?php 
//********validation **************************************************************************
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
	
	$qteliv=$_POST['qteliv'.$j];
	if(empty($_POST['qteliv'.$j])) $qteliv=0;
		//  la mise � jour du BTID  : etat = livr�e; + Qliv + OBS
	$reqmodif2="update btid  set BTIQLIV=".$qteliv." , ETBONCOD = 13 , artnote='".$obs."' where btiexe = ".$exebti." and bticod=".$code." and artcod =".$codart;
	$curmodif2= odbc_exec($cnx,$reqmodif2);
}
		//  la mise � jour du BTIE  : etat = livr�e;
		$reqmodif="update btie  set ETBONCOD = 13 where btiexe = ".$exebti." and bticod=".$code;
		$curmodif= odbc_exec($cnx,$reqmodif);
	?>
	<script language="javascript">
//var cod=document.f1.bti_cod.value;
//var exe=document.f1.bti_exe.value; 
	//	window.location ='edite_bti.php?code='+cod+'&exebti='+exe;
	//	window.open ='edite_bti.php?code='.document.f1.bti_cod.value.'&exebti='.document.f1.bti_exe.value.' ';
		window.location ='ges_bti.php';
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
	<tr><td><div align="center" class="Titre_bleu">Livraison du Bon  de Transfert Inter Magasin (B.T.I)</div></td></tr>
</table>
<br>
<table width="80%" align="center">
  <tr>
    <td rowspan="4"><fieldset><legend>Ent&ecirc;te :</legend>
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
<!--<td align="center"><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank">Imprimer</a><br><br><a href="edite_bti.php?code=<?php echo $code;?>&exebti=<?php echo $exebti;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>-->
    <?php }
	?>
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
	<td width="3%"><span class="Libelle">Qt&eacute; Permise </span></td>
	<td width="3%"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
	<td width="5%"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>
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
	$seqart = odbc_result($cur2,3);
	$obs= odbc_result($cur2,11);
	//$refart= odbc_result($cur2,8);
	////////////////////////////////////
	$reqstk="select * from stk where artcod=".$artcod ." and magcod=".$magexp." and stkexe=".$_SESSION['exe'];
	$curstk= odbc_exec($cnx,$reqstk);
	$stkact= odbc_result($curstk,8);
		
	$reqbti1="select sum(btid.BTIQLIV) from btid, btie where btie.ETBONCOD=13 and btie.MAGDES=".$magexp." and btid.artcod =".$artcod." and btie.bticod=btid.bticod and btie.btiexe=btid.btiexe";
	$curbti1= odbc_exec($cnx,$reqbti1);
	$btiliv= odbc_result($curbti1,1);

	/*if ($btiliv!=NULL)
	$qtepermise=$stkact-$btiliv;
	else*/
	$qtepermise=$stkact;	
       /* 
       if($artcod=='12020053'){
            die($btiliv);
        } */
	
	////////////////////////////////////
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
	
	//$name="codart".$seq;
	//liste de references de l article 
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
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
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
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
	$var1='';
	$var2=0;
	$var3=0;
	$var1='qteliv'.$seq;
	$var2=$qtepermise;
	$var3=$qtedem1;
echo '</td><td align="center">'.(int) $qtepermise.'</td><td align="center">'.$qtedem1.'</td>';
?>
	<td><input type="text" name="<?php echo $var1; ?>" id="<?php echo $var1; ?>" value="" maxlength="10"  size="5" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" onChange="Javascript:JSverifqte(<?php echo $var3; ?>,<?php echo (int) $var2; ?>,'<?php echo $var1; ?>');"/></td>
	<td><input type="text" name="<?php echo "obs".$seq; ?>" value="<?php echo $obs; ?>" maxlength="40"/></td>
<?php
echo '</tr>';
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
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();" /></td>
</tr></table></td></tr>
</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>