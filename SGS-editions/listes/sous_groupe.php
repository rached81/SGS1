
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Liste des sous groupes</title>
<link href="../css/style.css" rel="stylesheet" type="text/css">
</head>
<body bgcolor="#ffffff" topmargin="30"> 
<center>
<form name="frm" method="post" action="sous_groupe.php">

<?php
isset($_POST["rech_grpcod"])?$rech_grpcod=$_POST["rech_grpcod"]:$rech_grpcod="";
isset($_POST["rech_grplib"])?$rech_grplib=$_POST["rech_grplib"]:$rech_grplib="";
isset($_POST["frm"])?$frm=$_POST["frm"]:$frm=$_GET["frm"];
isset($_POST["ch"])?$ch=$_POST["ch"]:$ch=$_GET["ch"];
?>
<input type="hidden" name="frm" value="<?php echo $frm; ?>">
<input type="hidden" name="ch" value="<?php echo $ch; ?>">
<table width="90%" cellpadding="0" cellspacing="0" class="titre" border="0">	
	<tr>
		<td>Code&nbsp;groupe&nbsp;:&nbsp;</td>
		<td><input type="text" name="rech_grpcod" value="<?php echo $rech_grpcod; ?>"></td>
	</tr>	
	<tr>
		<td>Libelle&nbsp;groupe&nbsp;:&nbsp;</td>
		<td><input type="text" name="rech_grplib" value="<?php echo $rech_grplib; ?>"></td>
	</tr>
	<tr><td colspan="2" align="right"><input type="submit" value="Rechercher"></td></tr>
</table>
<br>
<?php 
if($rech_grpcod!="" or $rech_grplib!="")
	{
	require_once("../classes/SGRP.php");
	$grp = new SGRP();
	
	$tab = $grp->select($rech_grpcod,$rech_grplib);

	if($tab[0]>0)
		{
		?>
<table width="90%" cellpadding="0" cellspacing="0" class="titre" border="0">
	<tr>
		<td width="10">&nbsp;</td>
		<td width="100">Code</td>
		<td>Libelle</td>
	</tr>	
	<tr><td colspan="3"><img src="../images/ligne_20.gif" border="0" width="100%" height="1"></td></tr>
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
		<td><?php echo $tab[2][$i]; ?></td>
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