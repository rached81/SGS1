<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");

//verification des droits
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =40101";
$cur2= odbc_exec($cnx,$req2);
$nbajout=odbc_result($cur2,1);

$req21="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =40102";
$cur21= odbc_exec($cnx,$req21);
$nbliv=odbc_result($cur21,1);

$req3="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =40103";
$cur3= odbc_exec($cnx,$req3);
$ac_ann=odbc_result($cur3,1);

$requtil="select * from util where UTILOG='".$_SESSION['login']."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,8);
$prof =odbc_result($curutil,9);

if (($prof==9)||($prof==14))
$mag1= ' ';
else if ($prof==13)
	$mag1='and magcod < = 2';
else
$mag1=' and magcod in (select magcod from svcmag where SUTICOD='.$srv.') ';

$reqm="select * from svcmag where SUTICOD=".$srv." and MAGNUM=1";
$curm=odbc_exec($cnx,$reqm);
$magexp1=odbc_result($curm,2);

?><head>
<title>Gestion BCN</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="Javascript">
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce BCN ?');
 if(resultat==1)
 {
  window.location='supp_bcn.php?code='+code+'&exe='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
<tr><td><div align="center" class="Titre_bleu">Gestion BCN Ferr&eacute;e <br>Liste des BCN Non Valid&eacute;e</div></td></tr>
</table>
<br>
<?php 
$back_color3= "#EEE1E1" ;  
$back_color4= "#F8F8F8" ;                          
$bgcolor = $back_color4;

		$req="select * from bcne where etboncod != 8 and bcnexe =".$_SESSION['exe'].' order by bcncod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$cur1= odbc_exec($cnx,$req);

		$row_Recordset1 = odbc_fetch_row($cur1);

		if ( $row_Recordset1 != null ) 
		{
			echo"<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='10%'><span class=\"Libelle\">Num BCN</span></td>
			<td width='10%'><span class=\"Libelle\">Exercice</span></td>
			<td width='5%'><span class=\"Libelle\">Magasin</span></td>
			<td width='35%'><span class=\"Libelle\">Service</span></td>
			<td width='10%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='10%'><span class=\"Libelle\">Etat</span></td>
			<td width='10%'>&nbsp;</td><td width='10%'>&nbsp;</td>
			</tr>";
			while (odbc_fetch_row($cur))     
			{
			$cod1 =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$mag =odbc_result($cur,3);
			$srvdem =odbc_result($cur,8);
			$etat =odbc_result($cur,5);
			
			$reqetat="select * from etatbon where ETBONCOD=".$etat;
			$curetat=odbc_exec($cnx,$reqetat);
			$etatlib=htmlentities(odbc_result($curetat,2));
			
			$reqser="select * from sutil where suticod=".$srvdem;
			$curserv= odbc_exec ($cnx,$reqser);
			$noms =htmlentities(substr(odbc_result($curserv,2),0,45));

			$datebcn =odbc_result($cur,4);
			$aa=substr($datebcn,0,4);
			$mm=substr($datebcn,4,2);
			$jj=substr($datebcn,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\">
			<td>".$cod1."</td>
			<td>".$exe1."</td>
			<td align='center'>".$mag."</td>
			<td>".$srvdem." - ".$noms."</td>
			<td align='center'>".$jj.'/'.$mm.'/'.$aa."</td>
			<td>".$etatlib."</td>";

			echo' <td align="center"><a href="consul_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Consulter le BCN"><font size="2">[Consulter]</font></a></td>';
			if (($etat!= 6)&&($ac_ann==1))
			{
			echo' <td align="center"><a href="annul_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Consulter le BCN"><font size="2">[Annuler]</font></a></td>';
			}
			else
			echo '<td align="center">Annuler</td>';
			echo "</tr>";
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste BCN Vide ! </td></tr></table>';
?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
<td> 
</body>
</html>