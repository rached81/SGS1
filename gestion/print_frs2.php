<?php //@session_start();
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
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

<body>
<table align="center" width="40%"><font size='-1'></font>
	<tr><td colspan="2"><div align="center" class="Titre_bleu"><p>Liste des fournisseurs </p></div></td></tr>
</table>

<?php 
	$back_color3= "#E1E1E1";  
	$back_color4= "#F2F2F2";                          
	$bgcolor = $back_color4;
		
//	$req="select * from frs where etatcod=1  order by FRSNOM";
	$req="select * from frs where etatcod=1 and TACHACOD=1  order by FRSCOD";

	$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
?>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="98%">
	<tr>
		<td width="100%"><table>
								<tr align="center">
									<td width="20"><span class="Libelle">Code</span></td>
									<td width="20%"><span class="Libelle">Raison sociale</span></td>
									<td><span class="Libelle">Type</span></td>
									<td><span class="Libelle">T&eacute;l&eacute;phone</span></td>
									<td><span class="Libelle">Fax</span></td>
									<td><span class="Libelle">Adresse</span></td>
								</tr>
<?php

//********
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

			echo "<tr bgcolor=\"".$bgcolor."\">
						<td><font size='-1'>".$cod."</font></td>
						<td><font size='-1'>".$nom."</font></td>
						<td><font size='-1'>".$type."</font></td>
						<td><font size='-1'>".$fax."</font></td>
						<td><font size='-1'>".$tel."</font></td>
						<td><font size='-1'>".$adr."</font></td>";
			echo "</tr>";


//********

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

				echo "<tr bgcolor=\"".$bgcolor."\">
							<td><font size='-1'>".$cod."</font></td>
							<td><font size='-1'>".$nom."</font></td>
							<td><font size='-1'>".$type."</font></td>
							<td><font size='-1'>".$fax."</font></td>
							<td><font size='-1'>".$tel."</font></td>
							<td><font size='-1'>".$adr."</font></td>";
				echo "</tr>";
			}

			echo"</table></td></tr></table>";
			}
			else
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Fournisseur inexistant ! </tr></table>";
			
?>
</font>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</body>
</html>