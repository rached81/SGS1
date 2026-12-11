<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
$exeacc=date("Y");
$dateacc = "";
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
$srv1 = substr($srv,0,2);
?>
<head>
<title>Gestion Bcn Bus ==> Maj des affectation</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
</style>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
function ajax_valider(aff)
{
	//window.location = "./crtlbcn/v_aff.php?aff="+aff;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange = function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var err = response.getElementsByTagName('err')[0].firstChild.nodeValue;
			if (err > 0)
			{
				document.frm.valider.disabled = true;
				document.frm.supprimer.disabled = true;
				if (err == 1)
				{
					alert("Affectation existe deja");
					document.frm.supprimer.disabled = false;
				}
				if (err == 2)
				{
					alert("Affectation obligatoire");
					document.frm.aff.focus();
				}
			}
			else
			{
				document.frm.valider.disabled = false;
				document.frm.supprimer.disabled = true;
			}
				
		}
	}
	xmlhttp.open("GET","./crtlbcn/v_aff.php?aff="+aff,false);
	xmlhttp.setRequestHeader('Content-Type',  "text/xml");
	xmlhttp.send();
}
</script>
</head>
<?php
//Access à la page pour enregistrement
if (isset($_POST['valider']))
{
	$new_aff = "INSERT INTO AFFIND VALUES ('".strtoupper($_POST["aff"])."',".date("Ymd").")";
	try
	{
		$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$dbsgs->beginTransaction();
		$dbsgs->exec($new_aff);
		$dbsgs->commit();
	}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur d'insertion: " . $e->getMessage();
	}
}
if (isset($_POST['supprimer']))
{
	$del_aff = "DELETE FROM AFFIND WHERE AFF = '".strtoupper($_POST["aff"])."'";
	try
	{
		$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$dbsgs->beginTransaction();
		$dbsgs->exec($del_aff);
		$dbsgs->commit();
	}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur de suppression " . $e->getMessage();
	}
}
?>
<body>
<p>
<div align="center" class="Titre_bleu">Mise &agrave; jour des affectations pour le r&eacute;seau bus</div>
</p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="errcode"/>
<input type="hidden" name="ent" value="0"/>
<input type="hidden" name="bcncod" value="<?php echo $data_bcne["BCNCOD"];?>"/>
<input type="hidden" name="magcod" value="<?php echo $data_bcne["MAGCOD"];?>"/>
<input type="hidden" name="nbart" value=""/>
<input type="hidden" name="mbcnseq" value="*"/>
<input type="hidden" name="bcnseq" value="<?php echo sizeof($data_bcnd) ?>"/> 
<table width="80%" align="center">
	<tr>
		<td>
		  <fieldset style="width=70%">
			<table width="100%" align="right">
				<tr>
					<td width="40%"><div align="right"><span class="Libelle">Aff&eacute;ctation : </span></div></td>
					<td width="40%"><input type="text" style="text-transform:uppercase" name="aff" value="" size="10" onBlur="javascript:ajax_valider(this.value);"/></td>
				</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
<table width="80%" align="center">
	<tr>
		<td align="center"><div id="detail"></div></td>
	</tr>
	<tr>
		<td align="center"><img src="../images/bas.gif" width="1024" height="4"></td>
	</tr>
	<tr>
		<td width="50%" align="center">
			<fieldset>
			<table border="0" align="center">
			<tr>
				<td>
				  <input class="pastelButton3" type="submit" name="valider" value="Enregistrer Aff&eacute;ctation" disabled/>
				</td>
				<td><input class="pastelButton3" type="button" name="retour" value="Retour" onClick="Javascript:window.location = './dem_bcn_bus.php';"/></td>
				<td><input class="pastelButton3" type="submit" name="supprimer" value="Supprimer Aff&eacute;ctation" disabled/>
				</td>
                
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
</form>
</body>