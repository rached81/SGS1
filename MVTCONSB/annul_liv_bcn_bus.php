<?php
session_start();
require_once("../classes/dao/exercice.php");
require_once("./crtlbcn/fct_bcn_bus.php");
if(exe_closed($_SESSION["exe"]) == true)
{
	header("Location: erreur_exe.php");
	exit();
}
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc = "";
$bcnexe= $_SESSION['exe'];
$util=$_SESSION['login'];
$joucod = 'CONS-'.$_SESSION['exe'];
$tbl = "";
envusr($dbsgs,$srv,$prof,$mag);
?>
<?php $util=$_SESSION['login']; if($util!="wag19090"): ?>
<div style="text-align:center;font-size: 18px;color: #ff0033;font-weight: bold;margin-top: 150px;">
    Cette fonctionnalité est maintenant disponible sur la nouvelle version de SGS 2.0
</div>
<div style="text-align:center;font-size: 18px;color: #000;font-weight: bold;margin-top: 10px;">
    Lien vers la nouvelle version : <a target="_blank" href="http://10.0.2.1/INVENTAIRE">10.0.2.1/INVENTAIRE</a> <span  style="color: #ff0033;">(ouvrire avec firefox ou chrome)</span><br><br>
    <span  style="font-size: 14px;">
    Si vous avez un probléme n'hézitez pas a contacter le sevice developpement sur les numéros suivant : 29345911 - 95458541
    </span>
</div>
<?php die(); ?>
<?php endif; ?>
<head>
<title>Correction du stock par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
		</style>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" charset="utf-8">	jQuery('.pastelButton').pastelButton();</script>
<script type="text/javascript" charset="utf-8">
//Fonction ajax pour l'affichage de l'information BCN � annuler
function ajax_annul()
{
	//window.location ="./consult_bcn_bus.php?bcncod="+document.frm.bcncod.value+"&nbm="+document.frm.nbm.value;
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
	
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			document.getElementById("bcn_info").innerHTML = xmlhttp.responseText;
		}
	}
	xmlhttp.open("GET","./consult_bcn_bus.php?bcncod="+document.frm.bcncod.value+"&nbm="+document.frm.nbm.value,false);
	xmlhttp.send();
}

//Enregistrement dans la base de donn�es (Cr�ation ou Modification)
function annul()
{
	resultat = confirm('Voulez-vous bien annuler lalivraison de ce BCN ?');
	if(resultat == 1)
	{
		url = './crtlbcn/save_bcn.php?annul=1';
		document.frm.action = url; 
		document.frm.submit();
	}
	else
		alert('Op&eacute;ration annul�e !');
}
</script>
</head>
<body>
<p><div align="center" class="Titre_bleu">Annulation de la livraison des B.C.N valid&eacute;s</div></p>
<form name="frm" id="frm" action="" method="POST">
<table width="40%" align="center">
	<tr>
		<td width="20%"><div align="right"><span class="Libelle">N&deg;B.C.N:</span></div></td>
        <td width="20%"><input type="text" name="bcncod" size="8" value=""/></td>
        <td width="20%"><div align="right"><span class="Libelle">N&deg;B.M:</span></div></td>
        <td width="20%"><input type="text" name="nbm" size="6" value=""/></td>
        <td width="20%">
        	<input  class="pastelButton3" type="button" name="valider" value="Valider" onClick="javascript:ajax_annul();"/>
		</td>
     </tr>
</table>
<table align="center" width="80%">
<td><div id="bcn_info"></div></td>
</table>
</form>
</body>