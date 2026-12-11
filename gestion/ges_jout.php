<?php require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exe=$_SESSION['exe'];
?>
<head>
<title>Gestion des journaux</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer l article ?');
 if(resultat==1)
 {
  window.location='supp_joue.php?cod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des journaux</p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="85%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_jou.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
	?>
	  <input type="submit" name="ajout" value="Nouveau journal"\>
	 <?php }
	 else
	 {
	 ?>
 	  <input type="submit" name="ajout" value="Nouveau journal" disabled="disabled"\>
	 <?php }
	 ?>
	  
	</form>	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td>
	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%">
	<tr><td align="center"> 	
			<table width="100%">
			<tr><td colspan="4" align="center"><span class="Titre_violet">Liste des journaux de transfert </span></td>
			</tr>
			<tr>
			<td colspan="4" align="center">
			<?php $back_color = "#B5CDE6" ;                         
			$back_color2= "#CCCCCC" ;                         
			$bgcolor = $back_color2;
			//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278')  jouexe=".$_SESSION['exe']." and;
			$req="select * from jour where  joutyp = 't'";
			//echo $req;
			$cur= odbc_exec($cnx,$req );
			if ( odbc_fetch_row($cur) != null ) 
		{
			echo"<p>&nbsp;</p><table width=\"100%\" ><tr> <td><table>";
			echo"<tr class=\"Style9\"> <td width=\"10%\"> <div align=\"center\" class=\"Libelle\"><div align=\"center\">Code </div></div></td> <td width=\"30%\"> <div align=\"center\" class=\"Libelle\"><div align=\"center\">Nom </div></div></td>	<td width=\"10%\"> <div align=\"center\" class=\"Libelle\"><div align=\"center\">Cloture</div></div></td><td width=\"12%\"  class=\"Libelle\"><div align=\"center\">Date cr&eacute;ation </div></td><td width=\"10%\"> <div align=\"center\" class=\"Libelle\"> <div align=\"center\">Exercice </div> </div></td> <td width=\"10%\"> <div align=\"center\" class=\"Libelle\"> <div align=\"center\">Debut </div> </div></td> <td width=\"10%\"> <div align=\"center\" class=\"Libelle\">  <div align=\"center\">Fin </div>  </div></td> <td>&nbsp;</td></tr>";
		
			$cod =trim(odbc_result($cur,1));
			$exejou =odbc_result($cur,4);
			//echo 'code'.$cod;
			$nom =odbc_result($cur,2);
			$clo =odbc_result($cur,5);
			if($clo==1)
			{
				$cloture1='Clotur&eacute;';
				$bgcolor = $back_color2;
			}
			else
			{
				$cloture1='Ouvert';
				$bgcolor = $back_color;
			}
			/*$typ =odbc_result($cur,8);
			if($typ == 'g')
			$type='Gestion';
			if($typ == 'e')
			$type='Entr&eacute;e';
			/*if($typ == 'c')
			$type='Consommation';
			if($typ == 't')*/
			$type='Transfert';
			$dcr =odbc_result($cur,3);
			$exercice =odbc_result($cur,4);
			$deb =odbc_result($cur,6);
			$fin =odbc_result($cur,7);
			$datecr= substr($dcr,6,2).'-'.substr($dcr,4,2).'-'.substr($dcr,0,4);
			$datedeb= substr($deb,6,2).'-'.substr($deb,4,2).'-'.substr($deb,0,4);
			$datefin= substr($fin,6,2).'-'.substr($fin,4,2).'-'.substr($fin,0,4);
			
			echo "<tr bgcolor='".$bgcolor."'><td>".$cod."</td><td>".$nom."</td><td>".$cloture1."</td><td>".$datecr."</td><td>".$exercice."</td><td>".$datedeb."	</td><td>".$datefin."</td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			echo"<td><a href=\"maj_jou.php?cod=".$cod."&exejou=".$exejou."\"><font size=\"2\">[Modifier]</font></a></td>";
			//exercice clotur&eacute;
			else
			echo"<td>Modifier</td>";
			echo "</tr>";
			
		while (odbc_fetch_row($cur))     
		{
			$cod =trim(odbc_result($cur,1));
			$exejou =odbc_result($cur,4);
			//echo 'code'.$cod;
			$nom =odbc_result($cur,2);
			$clo =odbc_result($cur,5);
			if($clo==1)
			{
				$cloture1='Clotur&eacute;';
				$bgcolor = $back_color2;
			}
			else
			{
				$cloture1='Ouvert';
				$bgcolor = $back_color;
			}
			/*$typ =odbc_result($cur,8);
			if($typ == 'g')
			$type='Gestion';
			if($typ == 'e')*/
			$type='Entr&eacute;e';
			/*if($typ == 'c')
			$type='Consommation';
			if($typ == 't')
			$type='Transfert';*/
			$dcr =odbc_result($cur,3);
			$exercice =odbc_result($cur,4);
			$deb =odbc_result($cur,6);
			$fin =odbc_result($cur,7);
			$datecr= substr($dcr,6,2).'-'.substr($dcr,4,2).'-'.substr($dcr,0,4);
			$datedeb= substr($deb,6,2).'-'.substr($deb,4,2).'-'.substr($deb,0,4);
			$datefin= substr($fin,6,2).'-'.substr($fin,4,2).'-'.substr($fin,0,4);
			//$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
			echo "<tr bgcolor='".$bgcolor."'><td>".$cod."</td><td>".$nom."</td><td>".$cloture1."</td><td>".$datecr."</td><td>".$exercice."</td><td>".$datedeb."	</td><td>".$datefin."</td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			echo"<td><a href=\"maj_jou.php?cod=".$cod."&exejou=".$exejou."\"><font size=\"2\">[Modifier]</font></a></td>";
			//exercice clotur&eacute;
			else
			echo"<td>Modifier</td>";
			echo "</tr>";
		}
				echo"</table></td></tr></table>";
			
		}
		else
		{
		echo"<table width=\"80%\"><tr><td align=\"center\">Liste vide ! </td></tr></table>";
		}
?>
			</td>
			</tr>
			<tr>
			
			</tr></table>
		</td>
	</tr>
	</table>
</td></tr>
</table>
</td></tr></table>

</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>