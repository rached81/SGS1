<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exe1=$_SESSION['exe'];
$exe2=$_SESSION['exe']-1;
$exe3=$_SESSION['exe']-2;
$exebcn=$_REQUEST['exebcn'];
$code=$_REQUEST['code'];
$login=$_SESSION['login'];
$req="select * from bcne where bcnexe = ".$exebcn." and bcncod=".$code;
$curbcn= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curbcn);
if ( $row_Recordset1 != null ) 
{
	
$codbcn =odbc_result($curbcn,1);
$exebcn =odbc_result($curbcn,2);
//$tachcod =odbc_result($curbcn,3);
//$etbcod =odbc_result($curbcn,4);
$joucod =odbc_result($curbcn,6);
$bcndate =odbc_result($curbcn,4);
$srv =odbc_result($curbcn,8);
//echo 'srv'.$srv;
$magexp =odbc_result($curbcn,3);
$a=substr($bcndate,0,4);
$m=substr($bcndate,4,2);
$j=substr($bcndate,6,2);

}

?>
<head>
<title>Validation BCN</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSRetour() {
window.location='ges_bcn.php';
}
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'valide_bcn.php?code='+cod+'&exebcn='+exe;
}
function JSverifqte(liv,var1) {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
var qteliv=0;
qteliv= document.getElementById(var1).value;
if(qteliv>liv)
	{
	alert('Qte livr&eacute; incorrecte ');
	document.getElementById(var1).value=0;
	}
}
</script>
</head>
<body background="../images/sigle.gif">
<?php 

// validation  !!
//**********************************************************************************
if(isset($_POST['valider']))
{

$nbart=$_POST['nbart'];
for ($j=1 ; $j<=$nbart ;$j++)
{
		$codart=$_POST['codart'.$j];
		//$obs=$_POST['obs'.$j];
		//$qtecom=$_POST['qtecom'.$j];	
		//if(empty($_POST['qtecom'.$j])) $qtecom=0;
		
		$qteliv=$_POST['qteliv'.$j];
		if(empty($_POST['qteliv'.$j])) $qteliv=0;
		
		$reqmodif2="update bcnd  set bcnQLIV=".$qteliv." , ETBONCOD = 8  where bcnexe = ".$exebcn." and bcncod=".$code." and artcod =".$codart;
		$curmodif2= odbc_exec($cnx,$reqmodif2);
		
		// la mise à jour du stock du magasin :
		$reqstkart="select * from stk where artcod=".$codart ." and magcod=".$magexp." and stkexe=".$_SESSION['exe'];
		$curstkart= odbc_exec($cnx,$reqstkart);
		$stkcons=odbc_result($curstkart,7);
		$stkact=odbc_result($curstkart,8);
		$stkcons=$stkcons+$qteliv;
		$stkact=$stkact-$qteliv;
		$reqmodif="update stk  set STKSORT = ".$stkcons.", STKACT=".$stkact." where artcod=".$codart ." and magcod=".$magexp." and stkexe=".$_SESSION['exe'];
		//echo 'reqmodif'.$reqmodif;
		$curmodif= odbc_exec($cnx,$reqmodif);
		
		// la mise à jour du fichier historique alerte 
		$reqst="select sum(STKACT) from stk where artcod=".$codart ." and stkexe=".$_SESSION['exe'];
		$curst= odbc_exec($cnx,$reqst);
		$stkact=odbc_result($curst,1);
		
		
		$reqalert="select * from art where artcod=".$codart;
		$curalert= odbc_exec($cnx,$reqalert);
		$artsa= odbc_result($curalert,4);
		
		if($stkact<=$artsa)
		{
		//ajouter l'article dans le historique des alertes 
		// tester si l'article existe avec cette date 
		$nbhist=0;
		$reqnbhist="select count(*) from  HISTALERT where artcod=".$codart." and ETATCOD=1";
		$curnbhist= odbc_exec($cnx,$reqnbhist);
		$nbhist=odbc_result($curnbhist,1);
		if($nbhist==0)
		{		
			$reqhist="select max(ALESEQ) from HISTALERT where artcod=".$codart." and ALEEXE=".$_SESSION['exe'];
			$curhist= odbc_exec($cnx,$reqhist);
			$seqhist=odbc_result($curhist,1);
			$seqhist=$seqhist+1;
		
			// recherche de l operation de mise à jour 
			$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
			$curopr= odbc_exec($cnx,$reqopr );
			$codop =odbc_result($curopr,1);
			$codop=$codop+1;
		
			//insertion de l operation 
			$reqopr="insert into operat values(".$codop.", '".$dateacc1."','his','".$login."', 'a',".$_SESSION['exe'].")";
			//echo $reqopr;
			$curoper= odbc_exec($cnx,$reqopr);
				
			//insertion dans l historique des alerts
			$reqinhist="insert into HISTALERT values (".$codart." , '".$dateacc1."', ".$seqhist.", ".$_SESSION['exe'].", ".$codop." , ".$_SESSION['exe']." , 1)";
			$curinhist= odbc_exec($cnx,$reqinhist);
			}
		}

		
	}
		//  la mise à jour du bcne  : etat = livr&eacute;
		
		$reqmodif1="update bcne  set ETBONCOD = 8, BCNDVAL='".$dateacc1."' where bcnexe = ".$exebcn." and bcncod=".$code;
		$curmodif= odbc_exec($cnx,$reqmodif1);
		
		
	?>
	<script language="javascript">
		window.location ='ges_bcn.php?';
	</script>
	<?php 
}
//**********************************************************************************

$reqnbr='select count(*) from bcnd where bcnexe = '.$exebcn.' and bcncod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<input type="hidden" name="nbart" value="<?php echo $nb;?>"/>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Validation de la livraison du Bon  de Consommation Normale (B.C.N)</p></div><br></td></tr>
</table>
<!--<tr><td>-->
<table width="80%" align="center">
    <tr>
      <td rowspan="4"><fieldset>
        <legend>Ent&ecirc;te : </legend>
        <table width="100%">
          <tr>
            <td width="24%"><span class="Libelle"> Num bcn : </span></td>
            <td width="27%"><input type="text" name="code1" value="<?php echo $codbcn;?>" disabled="disabled" size="10"/>            </td>
            <td width="4%">&nbsp;</td>
            <input type="hidden" name="code" value="<?php echo $codbcn;?>"/>
            <input type="hidden" name="exe" value="<?php echo $exebcn;?>"/>
            <td width="26%"><span class="Libelle">Exercice : </span></td>
            <td width="19%"><input type="text" value="<?php echo $exebcn?>" name="exe1" disabled="disabled" size="10"/>
                <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
          </tr>
          <tr>
            <td><span class="Libelle">Journal bcn:</span></td>
            <td><select name="jou1" disabled="disabled"/>
            
                <option value="" selected="selected"><?php echo $joucod;?></option>            </td>
            <td>&nbsp;</td>
            <td><span class="Libelle">Date :</span></td>
            <td><input type="text" name="dateapp1" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
          </tr>
          <tr>
            <td><span class="Libelle">Service  demandeur:</span></td>
            <td><option value="<?php echo $magdem;?>">
              <select name="select" disabled="disabled"/>
              
                <option><?php echo $srv;?></option></td>
            <td>&nbsp;</td>
            <td><span class="Libelle">Magasin expediteur:</span></td>
            <td><select name="magexp" disabled="disabled"/>
            
                <option value="<?php echo $magexp;?>"><?php echo $magexp;?></option></td>
          </tr>
        </table>
      </fieldset></td>
     
  
   
  </table></td>
</tr></table>
<table width="100%" align="center">
<?php $seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>

<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="25%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Stock&eacute;e </span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Permise </span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
<td width="5%" align="center"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>
<td width="5%" align="center"><span class="Libelle">Qt&eacute; Liv Magasin </span></td>
<td width="10%" align="center"><span class="Libelle">Affectation</span></td>
</tr>
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$req2='select * from bcnd where bcnexe = '.$exebcn.' and bcncod='.$code.' order by bcnSEQ';
$cur2= odbc_exec($cnx,$req2);
//echo $req2;
$const=array();
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qtedem = odbc_result($cur2,5);
	$qtedem1= ($qtedem);
	$qteliv = odbc_result($cur2,6);
	$qteliv1= ($qteliv);
	
	$seqart = odbc_result($cur2,4);
	$ref= odbc_result($cur2,11);
	$affcod= odbc_result($cur2,8);
	$affnum= odbc_result($cur2,9);
	//$refart= odbc_result($cur2,8);
	////////////////////////////////////
	
	$reqstk="select * from stk where artcod=".$artcod ." and magcod=".$magexp." and stkexe=".$_SESSION['exe'];
		//echo $reqstk;
	$curstk= odbc_exec($cnx,$reqstk);
	$stkact= odbc_result($curstk,8);
		//echo 'stk'.$stkact;
		
	$reqbcn1="select sum(bcnd.bcnQLIV) from bcnd, bcne where bcne.ETBONCOD=13 and bcne.MAGcod=".$magexp." and bcnd.artcod =".$artcod." and bcne.bcncod=bcnd.bcncod and bcne.bcnexe=bcnd.bcnexe";
		//echo '<br>'.$reqbcn1;
	$curbcn1= odbc_exec($cnx,$reqbcn1);
	$bcnliv= odbc_result($curbcn1,1);
		//echo 'bli'.$bcnliv;
	if ($bcnliv!=NULL)
	$qtepermise=$stkact-$bcnliv;
	else
	$qtepermise=$stkact;	
	
	////////////////////////////////////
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
	$var1='';
	$var3=0;
	$var1='qteliv'.$seq;
	$var3=$qteliv1;
echo '</td><td>'.(int) $stkact.'</td><td>'.(int) $qtepermise.'</td><td>'.$qtedem1.'</td>';
?>
	<td><?php echo $qteliv1;?></td>
	<td><input type="text" name="<?php echo $var1; ?>" id="<?php echo $var1; ?>" value="<?php echo $qteliv1;?>" maxlength="10"  size="5" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" onChange="Javascript:JSverifqte(<?php echo $var3; ?>,<?php echo $var1; ?>');"/></td>
	<td><?php echo $affcod.'   '.$affnum;?></td>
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
<td align="center">
<table width="60%">
	<tr align="center">
		<td><input type="submit" name="valider" value="Valider" /></td>
		<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
		<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();" /></td>
	</tr>
</table></td></tr>
</table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>