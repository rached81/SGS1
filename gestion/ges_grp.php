<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$nomgrp='';
$codgrp='';
$choix1='';
$choix2='';

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
 if ($prof==16) 
 	$gr=' and ((grpcod <  65) and (grpcod >= 60)) ';
 else  if (($prof==3)||($prof==13))
	 $gr=' and ((grpcod >=  65) or (grpcod < 60)) ';
 else
  	$gr=' ';
//echo 'prof'.$prof;


if(isset($_POST['rechercher']))
{
$nomgrp=$_POST["nomgrp"];
$codgrp=$_POST["codgrp"];
	if (empty($nomgrp) && empty($codgrp))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez saisir le nom ou le code du groupe cherch&eacute; ");
		</script>
		<?php }
	else
	{
		if(empty($nomgrp)) 	
			$choix1="";
		else	
			$choix1=" and UPPER(grplib) LIKE '%".strtoupper($nomgrp)."%' ";
		if(empty($codgrp))	
		$choix2=""; 
	else 	
		$choix2=" and grpcod =".$codgrp;
	}
}
?>
<head>
<title>Gestion des groupes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer le groupe  ?');
 if(resultat==1)
 {
  window.location='supp_grp.php?cod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_grp.php';
}
function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="40%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des groupes </p>
  <p>&nbsp;</p>
</div></td>
</tr>
 <tr><td>
 	<table align="center">
	<tr>
        <td>
        <form name="ajout" action="nouv_grp.php" method="post">
		<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
		{
		?>
        <input type="submit" name="ajout" value="Nouveau Groupe"\>
		<?php }
		else
		{
		?>
        <input type="submit" name="ajout" value="Nouveau Groupe" disabled="disabled"\>
		<?php }
		?>
        </form></td>
        <td>
        <form name="ajout_s" action="ges_sgrp.php" method="post">
        <input type="submit" name="ges_sgrp" value="Gestion Sous Groupe"\>
        </form></td>
    </tr>
	</table></td></tr>
<tr><td>

<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td width="100%" align="center"><table>
<form name="recherche" action="" method="post">	
	<tr align="center"><td colspan="3" align="center"><span class="Titre_violet">Recherche des groupes</span></td></tr>
	<tr>
	<td colspan="3">&nbsp;</td></tr>
	<tr>			
	<td width="43%"><span class="Libelle">Code:</span> </td>
	<td colspan="2"><input type="text" name="codgrp" value="<?php echo $codgrp;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td></tr>
	<tr>
	<td><span class="Libelle">Nom :</span></td>
	<td colspan="2"><input type="text" name="nomgrp" value="<?php echo $nomgrp;?>"\></td></tr>
	<table align="center">
	<tr align="center">
	<td><input type="submit" name="rechercher" value="Rechercher"\></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
	<td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"\></td>
	</tr>
	</table>
	</form>
	</table>
	
</td>
</tr>
</table>

<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;

	$req="select * from grp where etatcod=1 ".$choix1.$choix2.$gr." order by grpcod";
		// echo $req;
		$cur= odbc_exec($cnx,$req );
		//$row_Recordset1 = odbc_fetch_row($cur);
		if ( odbc_fetch_row($cur) != null ) 
		{
		echo"<p>&nbsp;</p><table border=1 align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"60%\" ><tr><td><table border=0 align='center' width='100%'>";
		echo"<tr><td align=\"center\" width=\20%\"><span class=\"Libelle\">Code </span></td><td width=\"50%\" align=\"center\"><span class=\"Libelle\">Nom</span></td><td width=\"20%\">&nbsp;</td><td align='center'>&nbsp;</td></tr>";
		$cod =odbc_result($cur,1);
		$nom =odbc_result($cur,2);
		//$tel =odbc_result($cur,4);	
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr align='center' bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td align='left'>".$nom."</td>";
		echo" <td align='center'>Supprimer</td>"; 
		//exercice non clotur&eacute;
		if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
		echo" <td align='center'><a href=\"maj_grp.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
		//exercice clotur&eacute;
		else
		echo" <td align='center'>Modifier</td>";
		echo "</tr>";
		$i=0;
		while (odbc_fetch_row($cur))     
		{
			$i++;
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			//$tel =odbc_result($cur,4);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr align='center' bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td align='left'>".$nom."</td>";
			echo" <td align='center'>Supprimer</td>"; 
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			echo" <td align='center'><a href=\"maj_grp.php?cod=".$cod."\"><font size=\"2\">[Modifier]</font></a></td>";
			//exercice clotur&eacute;
			else
			echo" <td align='center'>Modifier</td>";
			echo "</tr>";
		}
		echo"</table></td></tr></table>";
		}
		else
		echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Groupe inexistant ! </tr></table>";
		
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>