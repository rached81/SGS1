<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$exedam=$_REQUEST['exedam'];
$code=$_REQUEST['code'];
$req="select * from dame where damexe = ".$exedam." and damcod =".$code;
$curdam= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdam);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$coddam =odbc_result($curdam,1);
	$exedam =odbc_result($curdam,2);
	$tachcod =odbc_result($curdam,3);
	$etbcod =odbc_result($curdam,4);
	
	$damdate =odbc_result($curdam,7);
	$urgent =odbc_result($curdam,8);
	$codoper =odbc_result($curdam,5);
	$exeoper =odbc_result($curdam,6);
	$mag =odbc_result($curdam,10);
	$srv =odbc_result($curdam,9);
	$aa=substr($damdate,0,4);
	$mm=substr($damdate,4,2);
	$jj=substr($damdate,6,2);
//-----------------------
$req_srv="select * from sutil where suticod=".$srv;
$res_srv= odbc_exec($cnx,$req_srv);
$Lib_srv =odbc_result($res_srv,2);
	//$dapexe =odbc_result($curcod,3);

	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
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
	//$cod=$cod+1;
	?>
<head>
<title>Consultation Demande d'Achat de matériel </title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() {
window.location='ges_dam.php';
}
</script>
</head>
<body   background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php if ($urgent==0) echo "<p>Consultation de Demande d'Achat de matériel</p>"; 
  else echo "<p>Consultation de Demande d'Achat de matériel Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Entête : </legend>
<table align="center" width="98%">	
  <tr>
    <td width="20%"><span class="Libelle"> Num DAM: </span></td>
    <td width="30%"><?php echo $coddam;?>/<?php echo $exedam?></td>
	<td width="25%"></td>
	<td width="25%"></td>
	</tr>
	
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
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
	<td><span class="Libelle">Date de cr&eacute;ation:</span></td>
	<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
	</tr>
	<tr>
	<td><span class="Libelle">Magasin :</span></td>
	<td><select name="mag" disabled="disabled"/>
	  
      <option value="<?php echo $mag;?>"><?php echo $mag;?></option></td>
	<td><span class="Libelle">Date de mise &agrave; jour:</span></td>
	<td><input type="text"  name="dateapp12" value="<?php echo $datem;?>" disabled="disabled" size="10"/></td>
	</tr>
	
	<tr>
	  <td><span class="Libelle">Service demandeur : </span></td>
	  <td><?php echo $srv; ?> - <?php echo htmlentities($Lib_srv);?></td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	</tr>
	</table>
	</fieldset>
	</td>
	
	<tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="95%" align="center">
<?php $reqnbr='select count(*) from damd where damexe = '.$exedam.' and damcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
<td width="5%"><span class="Libelle"> N°</span></td> 
<td width="40%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="25%" align="center"><span class="Libelle"> R&eacute;f&eacute;rences/Caracteristiques </span></td>
<td width="10%" align="center"><span class="Libelle"> Qt&eacute; &agrave; commander</span></td>
<td width="20%" align="center"><span class="Libelle">Observations </span></td>
</tr>
<?php $req2='select * from damd where damexe = '.$exedam.' and damcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artseq = odbc_result($cur2,4);
	//$udart = odbc_result($cur2,7);
	$qteliv = odbc_result($cur2,7);
	$qteliv1=(int) ($qteliv);
	$artlib = odbc_result($cur2,3);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,6);
	$note= odbc_result($cur2,8);
	echo '<tr> <td align="center" width="5%">'.$seq.'</td>';
	echo '<td>&nbsp;'.$artlib.'</td><td>&nbsp;'.$refart.'</td>';
	echo '<td align="right">'.$qtecom1.'</td>';
	echo '<td>&nbsp;'.$note.'</td></tr>';
$seq +=1;
}
?>

</table>
</fieldset></td></tr>
<?php }
?>
<tr>
<td align="center"><table><tr>
	  <td><div align="center"><a href="edite_dam.php?code=<?php echo $code;?>&exedam=<?php echo $exedam;?>" target="_blank">Imprimer</a></div></td>
<td>&nbsp;</td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
</table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>