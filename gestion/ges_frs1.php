<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

?>
<head>
<title>Gestion des fournissuers</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function Supprimer(data)
{
 resultat = confirm('Voulez-vous vraiment supprimer le Fournisseur  ?');
 if(resultat==1)
 {
  window.location='supp_frs.php?frscod='+data;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() { 
window.location = 'ges_frs.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="40%"><tr><td colspan="2"> <div align="center" class="Titre_bleu">
  <p>Gestion des fournisseurs </p>
  <p>&nbsp;</p>
</div></td>
</tr></table>
<a href="print_frs2.php" target="_blank">Imprimer Frournisseur Local</a>
<br>
<a href="print_frs1.php" target="_blank">Imprimer Frournisseur Etranger</a>
<br>
<?php $back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	
		$reqnbr="select count(*) from frs where etatcod=1";
		$curnbr= odbc_exec($cnx,$reqnbr );
			$nnnbr =odbc_result($curnbr,1);
echo $nnnbr."<br>";


		$req="select * from frs where etatcod=1  order by FRSNOM";
			// echo $req;
		$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr> <td width=\"100%\"><table>";
			echo"<tr>
			<td align=\"center\" width=\"3%\"><span class=\"Libelle\">Code </span></td>
			<td width=\"40%\" align=\"center\"><span class=\"Libelle\">Raison sociale</span></td>
			<td width=\"5%\" align=\"center\"><span class=\"Libelle\">Type</span></td>
			<td width=\"5%\" align=\"center\"><span class=\"Libelle\">Telephone</span></td><td width=\"5%\" align=\"center\"><span class=\"Libelle\">Fax</span></td><td width=\"30%\" align=\"center\"><span class=\"Libelle\">Adresse</span></td> </tr>";
			$cod =odbc_result($cur,1);
			$nom =odbc_result($cur,2);
			$tel =odbc_result($cur,5);
			$fax =odbc_result($cur,6);
			$adr =odbc_result($cur,3);
			$typ =odbc_result($cur,12);	
			if($typ==1)
			$type = 'Local';
			else
			$type = 'Etranger';			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$type."</td><td>".$fax."</td><td>".$tel."</td><td>".$adr."</td>";
			
			echo "</tr>";
			while (odbc_fetch_row($cur))     
			{
				$cod =odbc_result($cur,1);
				$nom =odbc_result($cur,2);
				$tel =odbc_result($cur,5);
				$typ =odbc_result($cur,12);	
				$fax =odbc_result($cur,6);
				$adr =odbc_result($cur,3);
				if($typ==1)
				$type = 'Local';
				else
				$type = 'Etranger';
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$nom."</td><td>".$type."</td><td>".$fax."</td><td>".$tel."</td><td>".$adr."</td>";
			
			echo "</tr>";
			}
			echo"</table></td></tr></table>";
			}
			else
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Fournisseur inexistant ! </tr></table>";
			
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>