<?php
$temps = microtime();
$temps = explode(' ', $temps);
$debut = $temps[1] + $temps[0];

include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$cherche=0;

//verification des drois!!!
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20101";
$cur2= odbc_exec($cnx,$req2);
$nbajout=odbc_result($cur2,1);

$req22="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20102";
$cur22= odbc_exec($cnx,$req22);
$nbmaj=odbc_result($cur22,1);

$req23="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =20104";
$cur23= odbc_exec($cnx,$req23);
$nbcons=odbc_result($cur23,1);


//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);

$prof=odbc_result($cur03,9);
 if ($prof==3) $mag1=' and artcod in(select artcod from artmag where MAGCOD = 4610) ';
 else
  	if ($prof==13) $mag1=' and artcod in(select artcod from artmag where MAGCOD <= 02) ';
  else
   	if ($prof==16) $mag1=' and artcod in(select artcod from artmag where MAGCOD = 4671) ';
  else
	if ($prof==20) $mag1=' and artcod in(select artcod from artmag where MAGCOD = 4671) ';
  else  
$mag1=' ';

if(isset($_POST['chercher']))
{
	$constv=$_POST["constv"];
	$cherche=1;
}
?>
<head>
<title>Gestion Article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des articles</div></td></tr>
</table>
<br>
<form name="recherche" action="" method="post">	
<table align="center" cellpadding="1" cellspacing="0" width="40%" border="1">
	<tr><td align="center"><span class="Titre_violet">Recherche d'article</span></td></tr>
	<tr><td> 
		<table width="100%">
			<tr><td colspan="3">&nbsp;</td></tr>
			<tr>
				<td><span class="Libelle">Groupe R&eacute;f&eacute;rence article :</span></td>
				<td colspan="2"><select name="constv"/>
			<option></option>
			<?php 
//			$reqfrs="select * from const where consttyp='v'";
			$reqfrs="select * from const";
			$curfrs= odbc_exec($cnx,$reqfrs );
			while (odbc_fetch_row($curfrs))     
			{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
			}
			?></td>
			</tr>
			<tr align="center">
				<td>&nbsp;</td>
				<td><input type="submit" name="chercher" value="Chercher"\></td>
				<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			</tr>
		</table>
	</td>
	</tr>
</table>
</form>
<?php 
	$back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	if($cherche>0)
	{
			$req="select * from art where ETATCOD <> 3 and artcod in ( select artcod from refart where etatcod=1 and constcod=".$constv.") order by artcod";
			$cur= odbc_exec($cnx,$req );

$nbr_res= odbc_num_rows($cur);
echo " Nombre des enregistrements trouve : " .$nbr_res;
if (odbc_num_rows($cur)>0)
{
				echo"<table align=\"center\" cellpadding=\"0\" cellspacing=\"1\" width=\"90%\" border=\"1\">";
				echo '<tr><td>';// colspan="7"
				echo '<table border=0>';
				echo"<tr align='center'>
				<td width='10%'><span class=\"Libelle\">Code</span></td>
				<td width='18%'><span class=\"Libelle\">R&eacute;f&eacute;rence</span></td>
				<td width='45%'><span class=\"Libelle\">Nom</span></td>
				<td width='10%'><span class=\"Libelle\">Prix</span></td>
				<td width='10%'><span class=\"Libelle\">Date</span></td>
				<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
				</tr>";
				while (odbc_fetch_row($cur))     
				{
				$cod =odbc_result($cur,1);
				$v2 =odbc_result($cur,21);
				$v4 =odbc_result($cur,24);
				$artpuht= odbc_result($cur,13);
				$artdatepuht= odbc_result($cur,14);
				$a=substr($artdatepuht,0,4);
				$m=substr($artdatepuht,4,2);
				$j=substr($artdatepuht,6,2);
				$artdatepuht_fr=$j."/".$m."/".$a;

	//----liste de references de l article 
	$const=array();
	$ct=1;
	//Constructeur
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$cod." and refart.etatcod=1";
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = ltrim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
		$ct=$ct+1;
	}
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$cod." and refart.etatcod=1";
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =ltrim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
	}
	$nbct=$ct-1;
	//----liste fin--

				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo "<tr bgcolor=\"".$bgcolor."\">";
				echo "<td align=\"right\">".$cod."</td>";
				echo '<td><table>';
				for ($i=1;$i<=$nbct;$i++)
				{
					if($const[$i][1]!=NULL)
					echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
				}
				echo '</table></td>';
				echo "<td>".$v4."</td><td align=\"right\">".$artpuht.'</td><td>'.$artdatepuht_fr."</td>";
				if($nbcons==1)
				echo" <td align='center'><a href=\"consul_art.php?cod=".$cod."\"title=\"Consulter l'article\">[Consulter]</a></td>";
				else
				echo" <td align='center'>Consulter</td>";
				// exercice non clotur&eacute;
				if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
				{
					if($nbmaj==1)
					echo" <td align='center'><a href=\"maj_art.php?cod=".$cod."\">[Modifier]</a></td>";
					else
					echo" <td align='center'>Modifier</td>";
				}
				//exercice clotur&eacute;
				else
				echo" <td align='center'>Modifier</td>";
				echo "</tr>";
}
				echo"</table></td></tr></table>";
}
else
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">PAS d'Article pour cette recherche ! </tr></table>";

		}
?>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
<?php
$temps = microtime();
$temps = explode(' ', $temps);
$fin = $temps[1] + $temps[0];
echo 'Page ex&eacute;cut&eacute;e en '.round(($fin - $debut),6).' secondes.';
?>
</body>
</html>