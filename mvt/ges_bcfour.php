<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

//verification des droits
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =40301";
//echo $req2;
$cur2= odbc_exec($cnx,$req2);
$nbajout=odbc_result($cur2,1);

$req3="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =40302";
//echo $req2;
$cur3= odbc_exec($cnx,$req3);
$nbmaj=odbc_result($cur3,1);

$req4="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =40303";
//echo $req2;
$cur4= odbc_exec($cnx,$req4);
$nbvalide=odbc_result($cur4,1);

//detecter le service utilisateur pour afficher seullement 
$req03="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);

$req04="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur04= odbc_exec($cnx,$req04);
$sutil=odbc_result($cur04,8);

 if ($prof==20) $sut1=' and SUTICOD = '.$sutil;
 else
 $sut1='  ';


?><head>
<title>Gestion BCF</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<!-- -----  la feuille de style du menu ------ -->

<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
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
function Calandrier()	
	{
	window.open('../Calandrier/calandrier.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=1,width=520,height=180,left=350,top=250');
	}
	function JSAnnuler() { 
window.location = 'ges_bcn.php';
}

</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Gestion des Bons de Consommation  (BCFourniture)</p><br></div></td></tr>
</table>
<!--<tr><td>-->
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr><td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_bcfour.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
		if($nbajout==01)
		{
		?>
		<input type="submit" name="ajout" value="Nouveau BCF"\>
		<?php 
		}
		else
		{
		?>
		<input type="submit" name="ajout" value="Nouveau BCF" disabled="disabled"\>
		<?php
		}
	}
	else
	{
	?>
	<input type="submit" name="ajout" value="Nouveau BCF" disabled="disabled"\>
	<?php }
	?>
	</form></td>
	<?php if($nbajout==1)
	{
	?><td>
	<form name="valide" action="valide_bcfour.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
		if($nbvalide==01)
		{
	?>
            <input type="submit" name="valider" value="Valider BCF"\>
	<?php 
		}
		else
		{
		?>
		  <input type="submit" name="valider" value="Valider BCF" disabled="disabled"\>
		<?php
		}
	}
	else
	{
	?>	
	 <input type="submit" name="valider" value="Valider BCF" disabled="disabled"\>
	 <?php }
	?>
        </form>
	</td>
	<?php }	?>
	</tr>
	</table>	
	</td></tr>
	<tr></tr></table>
<br>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="60%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de BCF</span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
	  <tr>
        <td><span class="Libelle">Num&eacute;ro  BCF :</span></td>
	    <td colspan="2"><input type="text" name="codebcf" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>
        </td>
	    </tr>
		<tr>
		<td width="39%"><span class="Libelle">Service Util:</span> </td>
			<td width="61%" colspan="2"><input type="text" name="sutil" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>			</td></tr>
			<tr>
			  <td><span class="Libelle">Date BCF :</span></td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			<input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td><span class="Libelle">Exercice :</span></td>
			  <td><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			  </tr>
<tr><td colspan="2"><table align="center" width="50%">
			<tr align="center">
			  <td><input type="submit" name="chercher" value="Chercher"\></td>
			  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			</tr>
</table></td></tr>
			</table>
</form>
</table>
</td></tr></table>
<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$codebcf=$_POST["codebcf"];
	$datebcf=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	//echo $datedap;
	$sutil=$_POST["sutil"];
	//echo $sutil;
	$exebcf=$_REQUEST["exe"];
	/*if ((empty($codedap)) && (empty($datedap)))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez saisir le code ou la date du bc fourniture  cherch&eacute;e ");
		</script>
		<?php }
	else
	{*/
		if(empty($codebcf)) 	
			$choix1="";
		else $choix1=" and bcfcod =".$codebcf;
		if(empty($datebcn)) 	
			$choix2="";
		else $choix2=" and bcfdate ='".$datebcf."'";
		if(empty($sutil)) 	
			$choix3="";
		else $choix3=" and SUTICOD  ='".$sutil."'";
		//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
		$req="select * from bcfe where bcfexe =".$exebcf.$choix1.$choix2.$choix3.' order by bcfcod';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"70%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='15%'><span class=\"Libelle\">Num BCF</span></td>
			<td width='15%'><span class=\"Libelle\">Exercice</span></td>
			<td width='15%'><span class=\"Libelle\">Code Service Demandeur</span></td>
			<td width='15%'><span class=\"Libelle\">Etat</span></td>
			<td width='20%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='9%'>&nbsp;</td><td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td></tr>";
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$srv =odbc_result($cur,9);
			$mag =odbc_result($cur,3);
			$etat =odbc_result($cur,6);
			$reqetat='select * from ETATBON where ETBONCOD='.$etat;
			//echo $reqetat;
			$curetat= odbc_exec($cnx,$reqetat);
			$nometat=odbc_result($curetat,2);
			$datebc =odbc_result($cur,4);
			 //echo $datebc;
			$aa=substr($datebc,0,4);
			//echo $aa;
			$mm=substr($datebc,4,2);
			//echo $mm;
			$jj=substr($datebc,6,2);
			//echo $jj;
			//$datebcf=substr($_POST["datebc"],0,4).substr($_POST["datebc"],4,2).substr($_POST["datebc"],6,2);
	        //echo $datebc;
			//echo ".$jj.'/'.$mm.'/'.$aa.";
			
			//**********************************************************
			//     il faut tester si le bcf est livr&eacute; ou non , 
			//       si oui sa validation est faite ou non ?
			//**********************************************************
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$srv."</td><td>".$nometat."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo' <td align="center"><a href="consul_bcfour.php?code='.$cod.'&exebcn='.$exe.'"title="Consulter le BCF"><font size="2">[Consulter]</font></a></td>';
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj==01)
				{
					if($etat==01)
				
					echo' <td align="center"><a href="maj_bcfour.php?code='.$cod.'&exebcn='.$exe.'"title="Modifier le BCF"><font size="2">[Modifier]</font></a></td>';
					else
					echo" <td align='center'>Modifier</td>";
				}
				else
				{
				echo" <td align='center'>Modifier</td>";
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
			
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$srv =odbc_result($cur,9);
			$mag =odbc_result($cur,3);
			$etat =odbc_result($cur,6);
			$reqetat='select * from ETATBON where ETBONCOD='.$etat;
			$curetat= odbc_exec($cnx,$reqetat);
			$nometat=odbc_result($curetat,2);
			$datebc =odbc_result($cur,4);
			$aa=substr($datebc,0,4);
			$mm=substr($datebc,4,2);
			$jj=substr($datebc,6,2);
			//**********************************************************
			//     il faut tester si le bcf est livr&eacute; ou non , 
			//       si oui sa validation est faite ou non ?
			//**********************************************************
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$srv."</td><td>".$nometat."</td><td>".$jj.'/'.$mm.'/'.$aa."</td>";
			echo' <td align="center"><a href="consul_bcfour.php?code='.$cod.'&exebcn='.$exe.'"title="Consulter le BCF"><font size="2">[Consulter]</font></a></td>';
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				echo" <td align='center'>Supprimer</td>"; 
				if($nbmaj==01)
				{
				
					if($etat==01)				
					echo' <td align="center"><a href="maj_bcfour.php?code='.$cod.'&exebcn='.$exe.'"title="Modifier le BCF"><font size="2">[Modifier]</font></a></td>';
					else
					echo" <td align='center'>Modifier</td>";
				}
				else
				{
				echo" <td align='center'>Modifier</td>";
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
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste BCN Vide ! </tr></table><br>';
		
	//}
}
?>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>