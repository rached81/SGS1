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
		<td>Saisie Information Transporteur</td>
	</tr>
</table>
<!-- debut -->
<form name="frm" action="edite_bc_etr_a.php" method="get">
<table align="center" width="90%" border="0" >
  <tr>
	<td width="30">&nbsp;<input type="hidden" name="exebc" value="<?php echo $exebc ;?>"><input type="hidden" name="code" value="<?php echo $code ;?>"><input type="hidden" name="ttc" value="<?php echo $ttc;?>"></td>
    <td class="noir_16_a">&nbsp;<strong><u>TRANSPORTEUR</u></strong></td>
  </tr>
  <tr>
	<td width="30">&nbsp;</td>
    <td class="noir_16_a">&nbsp;
      <textarea name="trans" cols="100" rows="4" wrap="virtual"></textarea></td>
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