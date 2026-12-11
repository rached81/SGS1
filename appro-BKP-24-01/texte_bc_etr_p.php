<?php
require("../verif1.php");
include("../connect.php");
//require("../convertion.js");
$dateacc =date("d/m/Y");
$datehh =date("d/m/Y H:i:s");
$exebc=$_REQUEST['exebc'];
$code=$_REQUEST['code'];

$ttc=$_GET['ttc'];//$ttexw
?>
<script language="javascript">
//function ouvrir1(code,exe,ttc,trans)
//	{
//	window.open('edite_bc_etr.php?code='+code+'&exebc='+exe+'&ttc='+ttc'&trans='+trans,'Liste','toolbar=1,location=1,directories=1,menuBar=1,scrollbars=1,resizable=1,width=700,height=600,left=50,top=50');
//	}
</script>
<head>
<title>Texte d'edition BC Etranger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>

<body background="../images/sigle.gif">

<table align="center">
	<tr>
		<td>Saisie Information de la commande</td>
	</tr>
</table>
<!-- debut -->
<form name="frm" action="edite_bc_etr_p.php" method="get">
<table align="center" width="90%" border="0" >
  <tr>
	<td width="30">&nbsp;<input type="hidden" name="exebc" value="<?php echo $exebc ;?>"><input type="hidden" name="code" value="<?php echo $code ;?>"><input type="hidden" name="ttc" value="<?php echo $ttc;?>"></td>
    <td class="noir_16_a" colspan="2">&nbsp;<strong><u>TRANSPORTEUR</u></strong></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_16_a" colspan="2">&nbsp;
      <textarea name="trans" cols="100" rows="4" wrap="virtual"></textarea></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_16_a" width="20%">&nbsp;<strong><u>MONTANT</u></strong></td>
	<td>&nbsp;<input type="text" name="montant" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_16_a" width="20%">&nbsp;<strong><u>Type</u></strong></td>
	<td>&nbsp;<select name="type">
		<option value="01" selected="selected">EXW</option>
		<option value="02">FOB</option>
		<option value="03">CFR</option>
		<option value="04">CPT</option>
		<option value="05">FCA</option>
			</select>
	</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_16_a">&nbsp;<strong><u>EXPEDITION</u></strong></td>
	<td>&nbsp;<select name="expedition">
		<option value="01" selected="selected">Voie maritime</option>
		<option value="02">Par Avion</option>
		<option value="03">Voie Postal</option>
			</select>
	</td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_16_a">&nbsp;<strong><u>R&eacute;seau</u></strong></td>
	<td>&nbsp;<select name="reseau">
		<option value="01" selected="selected">R&eacute;seau BUS</option>
		<option value="02">R&eacute;seau Ferr&eacute;e</option>
			</select>
	</td>
  </tr>

</table>
<!-- fin -->
	<table align="center">
		<tr>
			<td><input type="submit" name="Valider" value="Valider"></td><!--<input type="button" name="imp2" value="Valider" onClick="Javascript:ouvrir1(<?php //echo $code;?>,<?php //echo $exebc;?>,<?php //echo $ttc;?>,<?php //echo $code;?>);"/>-->
		</tr>
	</table>
</form>

</body>
</html>