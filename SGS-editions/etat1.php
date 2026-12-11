<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Document sans titre</title>
</head>

<body>
Formulaire de recherche:
<form name="frm">
<?php
isset($_POST["nbrArticles"])?$nbrArticles=$_POST["nbrArticles"]:$nbrArticles=1;
?>
<input type="hidden" name="nbrArticles" value="<?php echo $nbrArticles; ?>" />
<table border="0">
	<tr><td colspan="6" align="left">Article</td></tr>
	<tr>
		<td>
			<select name="ArtOperande1">
				<option value="=">Egale à</option>
				<option value="<>">Différent de</option>
				<option value="=">Supérieur à</option>
				<option value="=">Inférieur à</option>
				<option value="=">Compris entre</option>
				<option value="=">Non compris</option>
				<option value="=">Dans la liste suivante</option>				
			</select>
		</td>
		<td><input type="text" name="CodeArt1" /></td>
		<td><input type="button" value="liste" /></td>
		<td><input type="text" name="CodeArt2" /></td>
		<td>
			<select name="Opr1" onchange="javascript:Ajouter_critere();">
				<option value="">Nouveau critère</option>
				<option value="AND">ET</option>
				<option value="OR">OU</option>			
			</select>
		</td>
	</tr>	
</table>
</form>
</body>
</html>
