<?php
require("../verif1.php");
require("../menu1.php");
include("../connect.php");

$dateacc =date("Ymd");
 die();
?>


<head>
<title>MAJ STOCK</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>

<body>
<form name="recherche" action="" method="post">
<table width="50%" border="1" align="center" cellpadding="1" cellspacing="1">
	<tr>
		<td colspan="4" align="center"><span class="Titre_violet">Recherche d'article </span></td>
	</tr>
	<tr>
		<td align="center" width="25%"><span class="Libelle">Code article :</span></td>
		<td><input type="text" name="code" value="<?php echo $code;?>"/></td>
		<td align="center" width="25%"><span class="Libelle">Mag :</span></td>
		<td><input type="text" name="mag" value=""/></td>
		<td align="center" width="25%"><span class="Libelle">Exe :</span></td>
		<td><input type="text" name="exe" value=""/></td>
	</tr>
	<tr align="center">
		<td>&nbsp;</td>
		<td width="25%"><input type="submit" value="Chercher" name="chercher"/></td>
		<td width="25%"><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
		<td width="25%"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
	</tr>
</table>
</form>
<?php
if(isset($_POST['valider']))
{
	$code_m=$_POST["code_m"];
	$mag_m=$_POST["mag_m"];
	$exe_m=$_POST["exe_m"];
	$s_i=$_POST["s_i"];
	$s_e=$_POST["s_e"];
	$s_s=$_POST["s_s"];
	$s_f=$_POST["s_f"];
$rep_up="update stk set stkinit=" .$s_i." , stkent = ".$s_e." , stksort =".$s_s." , stkact =".$s_f." where magcod=".$mag_m." and stkexe=".$exe_m." and artcod=".$code_m;
echo $rep_up;
			$res_up= odbc_exec($cnx,$rep_up);

echo "<br>"."mise a jour ok";
}


if(isset($_POST['chercher']))
{
	$code=$_POST["code"];
	$mag=$_POST["mag"];
	$exe=$_POST["exe"];
	if (empty($code))
	{
	?>
	<script language="JavaScript">
	alert("Veuillez saisir le code de l'article recherchée");
	</script>
	<?php 
	}
	else
	{
		$req1="select count(*) from stk where magcod=".$mag." and stkexe=".$exe." and artcod=".$code;
		$cur1= odbc_exec($cnx,$req1);
		$nb =odbc_result($cur1,1);
		if($nb==0)
		{
		?>
		<script language="JavaScript">
		alert("Veuillez verifier le code de l'article recherchée ");
		</script>
		<?php
		}
		else
		{
			$req="select * from stk where magcod=".$mag." and stkexe=".$exe." and artcod=".$code;
			$cur= odbc_exec($cnx,$req);
			$cod_m =odbc_result($cur,1);
			$mag_m =odbc_result($cur,2);
			$exe_m =odbc_result($cur,3);
			$stk_i =odbc_result($cur,4);
			$stk_e =odbc_result($cur,6);
			$stk_s =odbc_result($cur,7);
			$stk_f =odbc_result($cur,8);
?>
<form name="frm2" action="" method="post">
<table align="center" width="80%" border="1">
	<tr>
		<td>num</td>
		<td>mag</td>
		<td>exe</td>
		<td>Debut</td>
		<td>ent</td>
		<td>sort</td>
		<td>fin</td>
	</tr>
	<tr>
		<td><?php echo $cod_m; ?></td>
		<td><?php echo $mag_m; ?></td>
		<td><?php echo $exe_m; ?></td>
		<td><?php echo $stk_i; ?></td>
		<td><?php echo $stk_e; ?></td>
		<td><?php echo $stk_s; ?></td>
		<td><?php echo $stk_f; ?></td>
	</tr>
	<tr>
		<td><input type="text" name="code_m" value="<?php echo $cod_m; ?>"></td>
		<td><input type="text" name="mag_m" value="<?php echo $mag_m; ?>"></td>
		<td><input type="text" name="exe_m" value="<?php echo $exe_m; ?>"></td>
		<td><input type="text" name="s_i" value="<?php echo $stk_i; ?>"></td>
		<td><input type="text" name="s_e" value="<?php echo $stk_e; ?>"></td>
		<td><input type="text" name="s_s" value="<?php echo $stk_s; ?>"></td>
		<td><input type="text" name="s_f" value="<?php echo $stk_f; ?>"></td>
	</tr>
	<tr>
		<td><input type="submit" value="valider" name="valider"/></td>
	</tr>
</table>
</form>
<?php
		}
	}
}
?>
</body>
</html>