<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$codedap='';
$exedap=$_SESSION['exe'];
$choix1='';
$choix2='';
//echo 'cloture'.$_SESSION['cloture'];
if(isset($_POST['chercher']))
{
	$codedap=$_POST["codedap"];
	$datedap=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	//echo $datedap;
//	$exedap=$_REQUEST["exe"];
		if(empty($codedap)) 	
			$choix1="";
		else $choix1=" and dapcod =".$codedap;
		if(empty($datedap)) 	
			$choix2="";
		else $choix2=" and dapdat ='".$datedap."'";
}
?>
<head>
<title>Gestion des demandes d'approvisionnement (Dapp)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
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
window.location = 'ges_dap.php';
}

</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Gestion des Demande d'Approvisionnement (DApp)</p>
  </div></td>
</tr>
<tr><td>
<table width="36%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_dap.php" method="post">
	<?php 	
	if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
	?>
	<input type="submit" name="ajout" value="Nouvelle DApp"\>
	<?php }
	else
	{
	?>
	<input type="submit" name="ajout" value="Nouvelle DApp" disabled="disabled"\>
	<?php }
	?>
	</form>
	</td>
	</tr>
	</table>
	</td>
</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td colspan="4" align="center"><span class="Titre_violet">Recherche de DApp </span></td></tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
		<tr>
		<td width="39%"><span class="Libelle">Code DApp :</span> </td>
			<td width="61%" colspan="2"><input type="text" name="codedap" value="<?php echo $codedap;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
			<tr>
			  <td><span class="Libelle">Date DApp :</span></td>
			<td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>
			</td>
			<input type="hidden" name="exedap" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td><span class="Libelle">Exercice :</span></td>
			  <td><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			  </tr>
			<tr>
			  <td align="right"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			  </tr>
			</table>
</form>
</table>
</td></tr></table>
<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
		$req="select * from dape where dapexe =".$exedap.$choix1.$choix2.' order by dapcod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='15%'><span class=\"Libelle\">Num DApp</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice</span></td>
			<td width='15%'><span class=\"Libelle\">Magasin</span></td>
			<td width='15%'><span class=\"Libelle\">Type</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,3);
			if($typ==1)
			$type='Locale';
			else if($typ==2)
			$type='Etranger';
			else if($typ==3)
			$type='March&eacute;';
			$mag =odbc_result($cur,11);
			$reqdp="select count(*) from dpdapp where dapexe =".$exe1.' and dapcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);
			
			$datedap =odbc_result($cur,8);
			$aa=substr($datedap,0,4);
			$mm=substr($datedap,4,2);
			$jj=substr($datedap,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$mag."</td><td>".$type."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Consulter la DApp\"><font size=\"2\">[Consulter]</font></a></td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbdp==0)
				{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"maj_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Modifier la DApp\"><font size=\"2\">[Modifier]</font></a>";
				echo "</td>";
				}
				else
				{
				echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
				}
			}
			//exercice clotur&eacute;
			else
			{
			echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
			}
			echo "</tr>";
			while (odbc_fetch_row($cur))     
			{
			//$i++;
			$cod =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			$typ =odbc_result($cur,3);
			if($typ==1)
			$type='Locale';
			else if($typ==2)
			$type='Etranger';
			else if($typ==3)
			$type='March&eacute;';
			$mag =odbc_result($cur,11);
			$reqdp="select count(*) from dpdapp where dapexe =".$exe1.' and dapcod='.$cod;
			$curdp= odbc_exec($cnx,$reqdp);
			$nbdp=odbc_result($curdp,1);
			
			$datedap =odbc_result($cur,8);
			$aa=substr($datedap,0,4);
			$mm=substr($datedap,4,2);
			$jj=substr($datedap,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe1."</td><td>".$mag."</td><td>".$type."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo" <td align='center'><a href=\"consul_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Consulter la DApp\"><font size=\"2\">[Consulter]</font></a></td>";
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				if($nbdp==0)
				{
				echo" <td align='center'>Supprimer</td>"; 
				echo" <td align='center'><a href=\"maj_dap.php?code=".$cod."&exedap=".$exe1."\"title=\"Modifier la DApp\"><font size=\"2\">[Modifier]</font></a>";
				echo "</td>";
				}
				else
				{
				echo" <td align='center'>Supprimer</td><td align='center'>Modifier</td>";
				}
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
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste de DApp vide ! </tr></table>';
	
			
?>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>