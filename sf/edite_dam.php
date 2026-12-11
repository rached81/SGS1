<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$req="select * from dame where damcod =".$_GET["coddam"];
$curdam= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdam);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$coddam =odbc_result($curdam,1);
	$exedam =odbc_result($curdam,3);
	$damtyp =odbc_result($curdam,2);
	$etbcod =odbc_result($curdam,8);
	$joucod =odbc_result($curdam,9);
	$damdate =odbc_result($curdam,4);
	$urgent =odbc_result($curdam,6);
	$codoper =odbc_result($curdam,10);
	$mag =odbc_result($curdam,7);
	$aa=substr($damdate,0,4);
	$mm=substr($damdate,4,2);
	$jj=substr($damdate,6,2);
	//$dapexe =odbc_result($curcod,3);
	$selectopr="select count(*) from operation where opecod =".$codoper." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc;
	else
	{
		$selectopr1="select * from operation where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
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
<title>Consultation Demande d'Achat du mat&eacute;riel</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--


function JSRetour() {
window.location='ges_dam.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.png">

<form name="maj" action="" method="post">
<table width="100%"><tr><td align="center" width="28%"><span class="Style5"><strong>Direction Gestion des Stocks</strong></span></td>
  <td rowspan="3" align="center" width="46%"><samp class="Titre_bleu">
  <?php echo "<p>Demande d'Approvisionnement</p>"; ?>  </td>
  <td width="9%"><span class="Style5"> <strong>Edit&eacute; le : </strong></span></td>
  <td width="17%"><span class="Style5"><strong><?php echo $datehh;?></strong></span></td>
</tr>
  <tr>
    <td align="center"><span class="Style5"><strong>Division GES</strong></span></td>
    <td colspan="2"><span class="Style5"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  <tr>
    <td align="center"><span class="Style5"><strong>Service Gestion</strong></span></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php if ($urgent==0) echo "<p>Consultation de Demande d'Achat du Mat&eacute;riel</p>"; 
  else echo "<p>Consultation de Demande d'Achat du Mat&eacute;riel Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="21%"><span class="Libelle"> Num DAM: </span></td>
    <td width="25%">
 
	<input type="text" name="code1" value="<?php echo $coddam;?>" disabled="disabled" size="10"/>	</td><td width="6%">&nbsp; </td>
	<td width="26%"><span class="Libelle">Exercice : </span></td>
	<td width="22%"><input type="text" value="<?php echo $exedam?>" name="exe1" disabled="disabled" size="10"/></td>
	</tr>
	
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdam1" disabled="disabled"/>
	<?php $reqtyp="select damtyp from dame where damcod=".$_GET["code"];
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	$damtyp =odbc_result($curtyp);
	if ($damtyp == 0)
	echo "<option value=\"{$damtyp}\" selected=\"selected\">Locale</option>";
	else
	echo "<option value=\"{$damtyp}\" selected=\"selected\">Etrangere</option>";
				
	?>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de cr&eacute;ation:</span></td>
	<td><input type="text"  name="dateapp1" value="<?php echo $jj.'/'.$mm.'/'.$aa;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Journal DAM:</span></td>
	<td>
	<select name="jou1" disabled="disabled"/>
	
	<?php $req="select * from journal where jrcod=".$joucod;
	$cur1= odbc_exec($cnx,$req);
	while (odbc_fetch_row($cur1) != null)
	{
	 $codj= odbc_result($cur1,1);
	 $libj= odbc_result($cur1,2);
	 echo"<option value=\"{$codj}\">".$codj."- ".$libj." </option>";
	 }
	 	
    ?>
	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de mise &agrave; jour:</span></td>
	<td><input type="text"  name="dateapp12" value="<?php echo $datem;?>" disabled="disabled" size="10"/>
		</td>
	</tr>
	
	<tr>
	  <td rowspan="2"><span class="Libelle">Urgente :</span></td>
	  <td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?></td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><span class="Libelle">Magasin demandeur:</span></td>
	  <td rowspan="2"><select name="mag" disabled="disabled"/>
	    
      <?php $req="select * from magasin where magcod=".$mag;
		  $cur2= odbc_exec($cnx,$req);
		  while(odbc_fetch_row($cur2) != null)
		  {
		   $codmag= odbc_result($cur2,1);
		   $libmag= odbc_result($cur2,2);
		   echo"<option value=\"{$codmag}\">".$codmag."- ".$libmag." </option>";
		   }
		   ?>
      </td>
	</tr>
	<tr>
	  <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?></td>
	  </tr>
	</table>
	</fieldset>
	</td>
	
<tr><td align="center">
</td></tr></table>
</td>
</tr></table>
<table width="95%" align="center">
<?php $reqnbr="select count(*) from damd where damcod=".$_GET["code"];
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
$seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%" align="center">
<tr>
<td width="3%"><span class="Libelle"> N&deg;</span></td> 
<td width="11%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="29%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="7%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="19%" align="center"><span class="Libelle"> Observation</span></td>
</tr>
<?php $req2="select * from damd where damcod=".$_GET["code"]." order by damseq";
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,1);
	$udart = odbc_result($cur2,6);
	$qteprop = odbc_result($cur2,4);
	$qteprop1= (int) ($qteprop);
	$seqart = odbc_result($cur2,5);
	$obs= odbc_result($cur2,7);
	
	
	echo '<tr><td>'.$seqart.'</td><td width="10%">'.$artcod.'</td>';
	$reqart="select * from artsf where asfcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		
		$ref= odbc_result($curart,10);
	
	echo '<td>'.$ref.'</td>';
	}
	$reqart="select * from artsf where asfcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,3);
        echo '<td width="30%">'.$artlib.'</td>';	
	}
	
echo '</td><td align="left" width="10%">'.$qteprop1.'</td>';
echo '<td><input type="text"  width="50%" name="obs"></td>';
echo '</tr>';
$seq +=1;
}
?>

</table>
</fieldset></td></tr>
<?php }
?>
<tr></tr>
<tr>
<td align="center"><table><tr>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
</table>
<tr><td width="100%">
<fieldset>
<legend>Signature : </legend><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="20%" rowspan="2"><table width="100%"><tr>
  <td><strong>Chef du Service  </strong></td>
</tr><tr>
  <td><strong>Gestion </strong></td>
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
      <td><strong>Chef du Service </strong></td>
    </tr>
    <tr>
      <td><strong>M.C </strong></td>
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
      <td><strong>Chef de la Division </strong></td>
    </tr>
    <tr>
      <td><strong>GES </strong></td>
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
      <td><strong>Directeur </strong></td>
    </tr>
    <tr>
      <td><strong>Gestion des stocks </strong></td>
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
  </table>
  </td>
  <td width="20%" rowspan="2"><table width="100%"><tr><td><strong>Observation</strong></td></tr><tr><td>&nbsp;  </td></tr>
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
</tr>
</table>
</fieldset>
</td></tr>
</form>
	<table align="center">
		<tr>
		<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>