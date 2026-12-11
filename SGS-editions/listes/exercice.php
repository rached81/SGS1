
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Liste des exercices</title>
<link href="../css/style.css" rel="stylesheet" type="text/css">
</head>
<body bgcolor="#ffffff" topmargin="30"> 
<center>
<form name="frm" method="post" action="groupe.php">
<?php
isset($_POST["frm"])?$frm=$_POST["frm"]:$frm=$_GET["frm"];
isset($_POST["ch"])?$ch=$_POST["ch"]:$ch=$_GET["ch"];
?>
<input type="hidden" name="frm" value="<?php echo $frm; ?>">
<input type="hidden" name="ch" value="<?php echo $ch; ?>">
<?php 
	require_once("../classes/STK.php");
	$STK = new STK();
	
	$tab = $STK->select_distinct_exercices();

	if($tab[0]>0)
		{
		?>
<table width="90%" cellpadding="0" cellspacing="0" class="titre" border="0">
	<tr>
		<td width="10">&nbsp;</td>
		<td>Exercice</td>
	</tr>	
	<tr><td colspan="2"><img src="../images/ligne_20.gif" border="0" width="100%" height="1"></td></tr>
		<?php
		$bg1 = "#f7f7f7";
		$bg2 = "#ffffff";
		$bg = $bg1;
		for($i=0;$i<$tab[0];$i++)
			{
			$bg==$bg2?$bg=$bg1:$bg=$bg2;
			?>
	<tr valign="top" bgcolor="<?php echo $bg; ?>">
		<td><input type="checkbox" name="<?php echo "checkbox".$i; ?>" value="<?php echo $tab[1][$i]; ?>" style="border:none"></td>
		<td><?php echo $tab[1][$i]; ?></td>
	</tr>	
	<tr><td colspan="3"><img src="../images/ligne_20.gif" border="0" width="100%" height="1"></td></tr>	
			<?php
			}
		?>
	<tr>
		<td colspan="3" align="left"><input type="button" value="Valider" onClick="javascript:Transfert('<?php echo $frm; ?>','<?php echo $ch; ?>');"></td>
	</tr>	
</table>
<input type="hidden" name="nbr" value="<?php echo $i; ?>">
		<?php
		}
	
?>
</form>
<script language="javascript">
function Transfert(frm,ch)
	{ 
	nbr = parseInt(document.frm.elements["nbr"].value);
	l = "";		
	v = "";
	for(i=0;i<nbr;i++)
		{ 
		if(document.frm.elements["checkbox"+i].checked)
			{	
			v = document.frm.elements["checkbox"+i].value+";";	
			l=l+v; 
			}
		}		
	window.opener.document.forms[frm].elements[ch].value = l;
	window.close();
	}
</script>
</center>		
</body>
</html>