<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc =date("d/m/Y");
$exedap=$_REQUEST['exedap'];
$code=$_REQUEST['code'];

$req="select * from dape where dapexe = ".$exedap." and dapcod =".$code;
$curdap= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdap);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$coddap =odbc_result($curdap,1);
	$exedap =odbc_result($curdap,2);
	$tachcod =odbc_result($curdap,3);
	$etbcod =odbc_result($curdap,4);
	$joucod =odbc_result($curdap,5);
	$dapdate =odbc_result($curdap,8);
	$urgent =odbc_result($curdap,10);
	$codoper =odbc_result($curdap,6);
	$exeoper =odbc_result($curdap,7);
	$mag =odbc_result($curdap,11);
	$exo =odbc_result($curdap,12);
	$aa=substr($dapdate,0,4);
	$mm=substr($dapdate,4,2);
	$jj=substr($dapdate,6,2);

	//$dapexe =odbc_result($curcod,3);
	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc;
	else
	{
		$selectopr1="select * from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
}
	?>
<head>
<title>Consultation Demande d'Approvisionnement</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() {
window.location='ges_dap.php';
}
</script>
</head>
<body  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php if ($urgent==0) echo "<p>Consultation de Demande d'Approvisionnement</p>"; 
  else echo "<p>Consultation de Demande d'Approvisionnement Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="30%"><span class="Libelle"> Num DApp: </span></td>
    <td width="18%">
	<input type="text" name="code1" value="<?php echo $coddap;?>" disabled="disabled" size="10"/>	</td><td width="5%">&nbsp; </td>
	<td width="28%"><span class="Libelle">Exercice : </span></td>
	<td width="19%"><input type="text" value="<?php echo $exedap?>" name="exe1" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type DApp:</span></td>
	<td><select name="typdap1" disabled="disabled"/>
	<?php $reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	echo "<option value=\"{$codtyp}\" selected=\"selected\">".$codtyp." - ".$nomtyp."</option>";			
	?>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de cr&eacute;ation:</span></td>
	<td><input type="text"  name="dateapp1" value="<?php echo $jj.'/'.$mm.'/'.$aa;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Journal DApp:</span></td>
	<td>
	<select name="jou1" disabled="disabled"/>
	<option value="" selected="selected"><?php echo $joucod;?></option>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de mise &agrave; jour:</span></td>
	<td><input type="text"  name="dateapp12" value="<?php echo $datem;?>" disabled="disabled" size="10"/></td>
	</tr>
	
	<tr>
	  <td rowspan="2"><span class="Libelle">Magasin demandeur:</span></td>
	  <td rowspan="2"><select name="mag" disabled="disabled"/>
          <option value="<?php echo $mag;?>"><?php echo $mag;?></option>
      </td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><span class="Libelle">Urgente :</span></td>
	  <td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?></td>
	</tr>
	<tr>
	  <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?></td>
	</tr>
	<tr>
	  <td rowspan="2"><span class="Libelle">Nature : </span></td>
	  <td><?php if ($exo==1) echo '<input type="radio" name="exo" value="1" checked="checked" disabled="disabled">Exonor&eacute;e'; 
	  else echo '<input type="radio" name="exo" value="1" disabled="disabled">Exonor&eacute;e';
	  ?></td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2">&nbsp;</td>
	</tr>
	<tr>
	  <td><?php if ($exo==0) echo '<input type="radio" name="exo" value="0" checked="checked" disabled="disabled">Normale'; 
	  else echo '<input type="radio" name="exo" value="0" disabled="disabled">Normale';
	  ?></td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="100%" align="center">
<?php $reqnbr='select count(*) from dapd where dapexe = '.$exedap.' and dapcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
$seq=1;
if($tachcod ==03)
{
	// le cas d'une dapp pour march&eacute;
	// pagination de la DApp
	$nbpage= 1;
	$totpages = ($nb-($nb%13))/13 +1;
	if ($nb > 0)
	{
?>
<tr><td>
<fieldset><legend>Detail : </legend>
<?php 
for($cpt=1; $cpt<=$totpages; $cpt++)
{
$debut=(($cpt-1)*13) + 1;
$fin=$cpt*13; 
?>
<p><span class="Libelle"> Page : <?php echo $cpt;?></span></p>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td width="3%" align="center" ><span class="Libelle"> N&deg;</span></td> 
	<td width="11%" align="center"><span class="Libelle"> Code</span></td>
	<td width="18%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="29%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="5%" align="center"><span class="Libelle">U.D</span></td>
	<td width="6%" align="center"><span class="Libelle">Qt&eacute; prop</span></td>
	<td width="6%" align="center"><span class="Libelle">Qt&eacute; &agrave; comm</span></td>
	<td width="10%" align="center"><span class="Libelle">Observations</span></td>
	<td width="5%" align="center"><span class="Libelle"> Der. P.Uni</span></td>
	<td width="5%"  align="center"><span class="Libelle"> Date P. Uni</span></td>
</tr>

<?php $req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' and artseq<='.$fin.' and artseq >='.$debut.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qteprop1= (int) ($qteprop);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1= (int) ($qtecom);
	//$refart= odbc_result($cur2,8);
	$obs= odbc_result($cur2,10);
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artss= str_replace(".", ",",odbc_result($curart,5));
		$artsa= str_replace(".", ",",odbc_result($curart,4));
		$artpu = str_replace(".", ",",odbc_result($curart,13));
		$artdatepu = substr(odbc_result($curart,14),6,2).'/'.substr(odbc_result($curart,14),4,2).'/'.substr(odbc_result($curart,14),0,4);
	}
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = str_replace(".", ",",odbc_result($curstk,1));	
	//*************************************************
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
	echo '<tr> <td width="5%" align="center">'.$seq.'</td><td width="10%" align="center">'.$artcod.'</td>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	echo '</table></td><td width="30%">'.$artlib.'</td>';
	echo '<td>';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if($udart==01) echo $n1;
	else echo $n1.'-'.$n2;
	}	
echo '</td><td align="right" width="6%">'.str_replace(".", ",",$qteprop1).'</td>';
echo '<td align="right" width="6%">'.str_replace(".", ",",$qtecom1).'</td>';
//echo '<td>'.$qtestk.'</td>';
//echo '<td>'.$artsa.'</td>';
//echo '<td>'.$artss.'</td>';
//echo '<td>0</td>';
//echo '<td>0</td>';
//echo '<td>0</td>';
echo '<td width="18%">'.$obs.'&nbsp;</td>';
echo'<td align="right">'.$artpu.'</td><td>'.$artdatepu.'</td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
<?php
}
?>
</fieldset></td></tr>
<?php }
}
else
{
	if ($nb > 0)
	{
?>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
	<td width="3%" align="center" ><span class="Libelle"> N&deg;</span></td> 
	<td width="11%" align="center"><span class="Libelle"> Code</span></td>
	<td width="18%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="29%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="5%" align="center"><span class="Libelle">U.D</span></td>
	<td width="6%" align="center"><span class="Libelle">Qt&eacute; prop</span></td>
	<td width="6%" align="center"><span class="Libelle">Qt&eacute; &agrave; comm</span></td>
	<td width="10%" align="center"><span class="Libelle">Observations</span></td>
	<td width="5%" align="center"><span class="Libelle"> Der. P.Uni</span></td>
	<td width="5%" align="center"><span class="Libelle"> Date P. Uni</span></td>
</tr>

<?php $req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.'  order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qteprop1= (int) ($qteprop);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1= (int) ($qtecom);
	//$refart= odbc_result($cur2,8);
	$obs= odbc_result($cur2,10);
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artss= str_replace(".", ",",odbc_result($curart,5));
		$artsa= str_replace(".", ",",odbc_result($curart,4));
		$artpu = str_replace(".", ",",odbc_result($curart,13));
		$artdatepu = substr(odbc_result($curart,14),6,2).'/'.substr(odbc_result($curart,14),4,2).'/'.substr(odbc_result($curart,14),0,4);
	}
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = str_replace(".", ",",odbc_result($curstk,1));	
	//*************************************************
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
	echo '<tr> <td width="5%" align="center">'.$seq.'</td><td width="10%" align="center">'.$artcod.'</td>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	echo '</table></td><td width="30%">'.$artlib.'</td>';
	echo '<td>';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if($udart==01) echo $n1;
	else echo $n1.'-'.$n2;
	}	
echo '</td><td align="right" width="6%">'.str_replace(".", ",",$qteprop1).'</td>';
echo '<td align="right" width="6%">'.str_replace(".", ",",$qtecom1).'</td>';
//echo '<td>'.$qtestk.'</td>';
//echo '<td>'.$artsa.'</td>';
//echo '<td>'.$artss.'</td>';
//echo '<td>0</td>';
//echo '<td>0</td>';
//echo '<td>0</td>';
echo '<td width="18%">'.$obs.'&nbsp;</td>';
echo'<td align="right">'.$artpu.'</td><td>'.$artdatepu.'</td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
<?php }
}
?>
<tr></tr>
<tr>
<td align="center"><table align="center"><tr>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
</table>
</form>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>