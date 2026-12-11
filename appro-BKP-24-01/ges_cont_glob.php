<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$choix1='';
$choix2='';
$codecont='';
if(isset($_POST['chercher']))
{
	$codecont=$_POST["codecont"];
	$datecont=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$execont=$_POST["execont"];
	
		if(empty($codecont)) 	
			$choix1="";
		else $choix1=" and contcod =".$codecont;
		if(empty($datecont)) 	
			$choix2="";
		else $choix2=" and contdat ='".$datecont."'";
}
?>
<head>
<title>Gestion des March&eacute;s / Contr&acirc;ts </title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DApp ?');
 if(resultat==1)
 {
  window.location='supp_dap.php?code='+code+'&exedap='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function Calandrier()	
	{
	window.open('../Calandrier/calandrier.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=1,width=520,height=180,left=350,top=250');
	}
function JSAnnuler() { 
window.location = 'ges_cont.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Gestion des March&eacute;s / Contr&acirc;ts</p></div></td></tr>

<tr><td>
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="ges_cont_loc.php" method="post">	
	<input type="submit" name="local" value="March&eacute;/Contr&acirc;t Locaux"\>	
	</form>
	</td>
	<td>
	<form name="ajout" action="ges_cont_etr.php" method="post">	
	<input type="submit" name="etranger" value="March&eacute;/Contr&acirc;t Etranger"\>	
	</form>
	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de March&eacute; </span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td width="40%"><span class="Libelle">Code March&eacute; :</span> </td>
			<td width="60%" colspan="2"><input type="text" name="codecont" value="<?php echo $codecont;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
			<tr>
			  <td><span class="Libelle">Date March&eacute; :</span></td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>
			</td>
			</tr>
			<tr>
			  <td><span class="Libelle">Exercice :</span></td>
			  <td><select name="execont">
			  <?php 
			  $debut=$_SESSION['exe']-4;
			  $fin=$_SESSION['exe'];
			  for($i=$debut;$i<$fin;$i++)
			  {
			  	if($_SESSION['exe']==$i)
			  	{
			  ?>
			  <option value="<?php echo $i;?>" selected="selected"><?php echo $i;?></option>
			  <?php 
			  	}
				else
				{
				?>
				 <option value="<?php echo $i;?>" ><?php echo $i;?></option>
				<?php
				}
			  }
			  ?>
			  <option value="<?php echo $_SESSION['exe'];?>"><?php echo $_SESSION['exe'];?></option>
			  </select>
			 </td>
			  </tr>
			<tr>
			  <td>&nbsp;</td>
			  <td><input type="submit" name="chercher" value="Chercher"\>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			  </tr>
			</table>
</form>
</table>
</td></tr></table>
<?php
$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
//-----recheche des contrats Local -----
	$req="select * from conte where contexe =".$execont.$choix1.$choix2.' order by contcod';
	$cur= odbc_exec($cnx,$req);

	$req1="select * from conte where contexe =".$execont.$choix1.$choix2.' order by contcod';
	$cur1= odbc_exec($cnx,$req1);

	$row_Recordset1 = odbc_fetch_row($cur1);

		echo "<div>Locaux</div>";
	if ( $row_Recordset1 != null ) 
	{
		echo "<br>";
		echo "<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
		echo "<tr align='center'>
		<td width='7%'><span class=\"Libelle\">Num Contr&acirc;t</span></td>
		<td width='7%'><span class=\"Libelle\">Exercice</span></td>
		<td width='10%'><span class=\"Libelle\">Date</span></td>
		<td width='25%'><span class=\"Libelle\">Fournisseur</span></td>			
		<td width='20%'><span class=\"Libelle\">Nature</span></td>
		<td width='10%'><span class=\"Libelle\">Duree</span></td>
		<td width='9%'>&nbsp;</td>
		<td width='9%'>&nbsp;</td>
		<td width='9%'>&nbsp;</td></tr>";
		while (odbc_fetch_row($cur))     
		{
		//$i++;
		$cod =odbc_result($cur,1);
		$exe1 =odbc_result($cur,2);
		$frs =odbc_result($cur,9);
		$reqfrs="select * from frs where frscod=".$frs;
		$curfrs=odbc_exec($cnx,$reqfrs);
		$frslib=substr(odbc_result($curfrs,2),0,25);
		$nat1 =odbc_result($cur,10);
		if($nat1==01)
		$nat='Cadre 20% Montant';
		else if($nat1==02)
		$nat='Cadre 20% Quantit&eacute;';
		else 
		$nat='Min - Max';
		$duree =odbc_result($cur,11);
		$datecont =odbc_result($cur,8);
		$aa=substr($datecont,0,4);
		$mm=substr($datecont,4,2);
		$jj=substr($datecont,6,2);
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$jj."/".$mm."/".$aa."</td><td>".$frs." - ".$frslib."</td><td>".$nat."</td><td>".$duree." Ann&eacute;es</td>";
		echo" <td align='center'><a href=\"consul_cont.php?code=".$cod."&execont=".$exe1."&datecont=".$datecont."\"title=\"Consulter le Contr&acirc;t\"><font size=\"2\">[Consulter]</font></a></td>";
		echo"<td align='center'><a href=\"suivi_cont.php?code=".$cod."&execont=".$exe1."&datecont=".$datecont."\"title=\"Consulter le Contr&acirc;t\">[Suivi]</a></td>";
		//exercice non clotur&eacute;
		if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
		{
			echo" <td align='center'>Supprimer</td>"; 
			echo" <td align='center'><a href=\"maj_cont.php?code=".$cod."&execont=".$exe1."&datecont=".$datecont."\"title=\"Modifier le Contr&acirc;t\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td>";
		}
		//exercice clotur&eacute;
		else
		{
		echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
		}
		echo "</tr>";
		}
		echo'</table></td></tr></table>';
		}
	else
		{
	echo "<br>";
	echo'<table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste de March&eacute; vide ! </tr></table>';
		}

//-----recheche des contrats Etranger -----
	$req="select * from contetre where contexe =".$execont.$choix1.$choix2.' order by contcod';
	$cur= odbc_exec($cnx,$req);

	$req3="select * from contetre where contexe =".$execont.$choix1.$choix2.' order by contcod';
	$cur3= odbc_exec($cnx,$req3);

	$row_Recordset2 = odbc_fetch_row($cur3);

		echo "<div>Etranger</div>";
	if ( $row_Recordset2 != null ) 
	{
		echo "<br>";
		echo "<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
		echo "<tr align='center'>
		<td width='7%'><span class=\"Libelle\">Num Contr&acirc;t</span></td>
		<td width='7%'><span class=\"Libelle\">Exercice</span></td>
		<td width='10%'><span class=\"Libelle\">Date</span></td>
		<td width='25%'><span class=\"Libelle\">Fournisseur</span></td>			
		<td width='20%'><span class=\"Libelle\">Nature</span></td>
		<td width='10%'><span class=\"Libelle\">Duree</span></td>
		<td width='9%'>&nbsp;</td>
		<td width='9%'>&nbsp;</td>
		<td width='9%'>&nbsp;</td></tr>";
		while (odbc_fetch_row($cur))     
		{
		//$i++;
		$cod =odbc_result($cur,1);
		$exe1 =odbc_result($cur,2);
		$frs =odbc_result($cur,9);
		$reqfrs="select * from frs where frscod=".$frs;
		$curfrs=odbc_exec($cnx,$reqfrs);
		$frslib=substr(odbc_result($curfrs,2),0,25);
		$nat1 =odbc_result($cur,10);
		if($nat1==01)
		$nat='Cadre 20% Montant';
		else if($nat1==02)
		$nat='Cadre 20% Quantit&eacute;';
		else 
		$nat='Min - Max';
		$duree =odbc_result($cur,11);
		$datecont =odbc_result($cur,8);
		$aa=substr($datecont,0,4);
		$mm=substr($datecont,4,2);
		$jj=substr($datecont,6,2);
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$jj."/".$mm."/".$aa."</td><td>".$frs." - ".$frslib."</td><td>".$nat."</td><td>".$duree." Ann&eacute;es</td>";
		echo" <td align='center'><a href=\"consul_cont_etr.php?code=".$cod."&execont=".$exe1."&datecont=".$datecont."\"title=\"Consulter le Contr&acirc;t\"><font size=\"2\">[Consulter]</font></a></td>";
		echo"<td align='center'><a href=\"suivi_cont_etr.php?code=".$cod."&execont=".$exe1."&datecont=".$datecont."\"title=\"Consulter le Contr&acirc;t\">[Suivi]</a></td>";
		//exercice non clotur&eacute;
		if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
		{
			echo" <td align='center'>Supprimer</td>"; 
			echo" <td align='center'><a href=\"maj_cont_etr.php?code=".$cod."&execont=".$exe1."&datecont=".$datecont."\"title=\"Modifier le Contr&acirc;t\"><font size=\"2\">[Modifier]</font></a>";
			echo "</td>";
		}
		//exercice clotur&eacute;
		else
		{
		echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
		}
		echo "</tr>";
		}
		echo'</table></td></tr></table>';
		}
	else
		{
	echo "<br>";
	echo'<table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste de March&eacute; vide ! </tr></table>';
		}
//---fin recherche ----
}			
?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>