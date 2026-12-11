<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Menu</title>
	<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
	<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
</head>

<body  bgcolor="#F4F7F7" >
<div id="conteneurmenu">
	<!-- ----------------------------------------- -->
	<p id="menu1" class="menu" 
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu1');">
	<a href="#" onFocus="MontrerMenu('ssmenu1');">Gestion</a></p>
	<ul id="ssmenu1" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="ges_art.php" target="_parent">Articles</a></li>
	<li><a href="ges_mag.php">Magasins</a></li>
	<li><a href="ges_frs.php">Fournisseur</a></li>
	<li><a href="jou_ent.php">Journal entrée</a></li>
	<li><a href="jou_con.php">Journal consommat</a></li>
	<li><a href="jou_trs.php">Journal transfert</a></li>

	</ul>
	<!-- ----------------------------------------- -->
	<p id="menu2" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu2');">
	<a href="#" onFocus="MontrerMenu('ssmenu2');">Entrée</a></p>
	<ul id="ssmenu2" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../mvt/gen_be.php">Génération bon entré</a></li>
	<li><a href="../mvt/be_etr.php">Entrée etrangère</a></li>
	<li><a href="../mvt/be_sf.php">entrée sans fiche</a></li>
	</ul>
	<!-- ----------------------------------------- -->
	<p id="menu3" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu3');">
	<a href="#" onFocus="MontrerMenu('ssmenu3');">Consommations</a></p>
	<ul id="ssmenu3" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../mvt/con_nor.php">Normale</a></li>
	<li><a href="../mvt/con_gaz.php">Gazoil</a></li>
	<li><a href="../mvt/con_lub.php">Lubrifiiant</a></li>
	</ul>
	<!-- ----------------------------------------- -->
	<p id="menu4" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu4');">
	<a href="#" onFocus="MontrerMenu('ssmenu4');">Transfert</a></p>
	<ul id="ssmenu4" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../mvt/tra_int.php">Transfert interne</a></li>
	<li><a href="../mvt/tra_bil.php">Transfert billet</a></li>
	</ul>
	<!-- ----------------------------------------- -->
	<p id="menu5" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu5');">
	<a href="../index.php?erreur=delog" onFocus="MontrerMenu('ssmenu5');">Approvision</a></p>
	<ul id="ssmenu5" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../appro/dap.php">Demande approvis</a></li>
	<li><a href="../appro/dm.php">Demande matériel</a></li>
	<li><a href="../appro/dp.php">Demande de prix</a></li>
	<li><a href="../appro/off.php">Offres FRS</a></li>
	<li><a href="../appro/tc.php">Tableau comparatif</a></li>
	<li><a href="../appro/bc.php">Bon de commande</a></li>
	</ul>
<!-- ----------------------------------------- -->
	<p id="menu6" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu6');">
	<a href="index.php?erreur=delog" onFocus="MontrerMenu('ssmenu6');">consultation</a></p>
	<ul id="ssmenu6" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../consult/art.php">Article</a></li>
	</ul>

<!-- ----------------------------------------- -->
	<p id="menu7" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu7');">
	<a href="../index.php?erreur=delog" onFocus="MontrerMenu('ssmenu7');">Inventaire</a></p>
	<ul id="ssmenu7" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../invent/bord_vie.php">Bordereau vierge</a></li>
	<li><a href="../invent/art_inv.php">Article inventéré</a></li>
	<li><a href="../invent/diff_inv.php">Difference invent</a></li>
	</ul>
<!-- ----------------------------------------- -->
	<p id="menu8" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu8');">
	<a href="../index.php?erreur=delog" onFocus="MontrerMenu('ssmenu8');">Valorisation</a></p>
	<ul id="ssmenu8" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="../valoris/aff.php">Affectation analyt</a></li>
	<li><a href="../invent/val_ser.php">Valorisat/service</a></li>
	<li><a href="../invent/val_com.php">Valorisat/compte</a></li>
	</ul>
	<!-- ----------------------------------------- -->
	<p id="menu9" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu9');">
	<a href="index.php?erreur=delog" onFocus="MontrerMenu('ssmenu9');">Editions</a></p>
	<ul id="ssmenu9" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="edition/jour_mvt.php">Journal MVT</a></li>
	<li><a href="edition/art_alert.php">Article en alerte</a></li>
	<li><a href="edition/eta_bc.php">Etat Bon Commande</a></li>
	</ul>
	<!-- ----------------------------------------- -->
	<p id="menu10" class="menu"
		onmouseout="CacherDelai();"
		onmouseover="MontrerMenu('ssmenu10');">
	<a href="index.php?erreur=delog" onFocus="MontrerMenu('ssmenu10');">Admin</a></p>
	<ul id="ssmenu10" class="ssmenu"
		onmouseover="AnnulerCacher();"
		onmouseout="CacherDelai();"
		onfocus="AnnulerCacher();"
		onblur="CacherDelai();">
	<li><a href="admin/adm_user.php">Utilisateur</a></li>
	<li><a href="admin/adm_pro.php">Profile</a></li>
	<li><a href="admin/adm_app.php">Application</a></li>
	</ul>
<!-- ----------------------------------------- -->
</div>
<script language="Javascript" type="text/javascript">
	var nbmenu=10;
	Chargement();
</script>	
<table width="100%">
<tr> <td width="1%">&nbsp;</td>
<td width="40"><a href="../index1.php"><img src="../images/home.gif"/></a></td>
<td>&nbsp;</td>
<td width="20%" align="right"><div align="right"><a href="../deconnecter.php" target="_top">Se déconnecter </a></div></td>
</tr>

</table>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>