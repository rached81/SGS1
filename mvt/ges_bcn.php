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
function Calandrier()	
	{
	window.open('../Calandrier/calandrier.php','Liste','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=1,resizable=1,width=520,height=180,left=350,top=250');
	}

function JSAnnuler() { 
window.location = 'ges_bcn.php';
}
function JSBcn() { 
window.location = 'bcn_non_val.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">
	<p>Gestion des Bons de Consommation normale (BCN)</p>
	</div></td></tr>
</table>
<br>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_bcn.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
			if ($_SESSION["exe"]==$exeacc) 
			{
	?>
	<input type="submit" name="ajout" value="Nouveau BCN"\>
	<?php 
			}
	}

	?>
	</form></td>
	</tr>
	</table>	
	</td></tr>
	<tr>
	  <td>&nbsp;</td>
	</tr>
<tr><td><table border="1" align="center" cellpadding="1" cellspacing="0" width="80%" height="40%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de BCN </span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
	  <tr>
        <td><span class="Libelle">N&deg; BCN :</span></td>
	    <td colspan="2"><input type="text" name="codebcn" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>
        </td>
	    </tr>
		<tr>
		<td width="39%"><span class="Libelle">Service Util:</span> </td>
			<td width="61%" colspan="2"><input type="text" name="sutil" value="<?php echo $srv;?>" size="10" maxlength="8" disabled="disabled"\></td></tr>
			<tr>
			  <td><span class="Libelle">Date BCN :</span></td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>			</td>
			<input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td><span class="Libelle">Exercice :</span></td>
			  <td><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/></td>
			  </tr>
			<tr>
			  <td align="right"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\>
			  	  <input type="button" name="BCN non Valid&eacute;e" value="BCN non Valid&eacute;e" onClick="javascript:JSBcn();"\></td>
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
	$codebcn=$_POST["codebcn"];
	$datebcn=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	//echo $datedap;
	$exebcn=$_REQUEST["exe"];
	/*if ((empty($codedap)) && (empty($datedap)))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez saisir le code ou la date de la DApp cherch&eacute;e ");
		</script>
		<?php }
	else
	{*/
		if(empty($codebcn)) 	
			$choix1="";
		else $choix1=" and bcncod =".$codebcn;
		if(empty($datebcn)) 	
			$choix2="";
		else $choix2=" and bcndat ='".$datebcn."'";
		/*if ($prof==28)
		$req="select * from bcne where bcnexe =".$exebcn.$choix1.$choix2.' and MAGCOD=4620 order by bcncod DESC';
		else*/
		$req="select * from bcne where bcnexe =".$exebcn.$choix1.$choix2.' order by bcncod DESC';
		//echo $req;
		$cur= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table border=0>";
			echo"<tr align='center'>
			<td width='10%'><span class=\"Libelle\">Num BCN</span></td>
			<td width='10%'><span class=\"Libelle\">Exercice</span></td>
			<td width='5%'><span class=\"Libelle\">Magasin</span></td>
			<td width='10%'><span class=\"Libelle\">Service</span></td>
			<td width='10%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='10%'><span class=\"Libelle\">Etat</span></td>
			<td width='10%'>&nbsp;</td><td width='10%'>&nbsp;</td>
			<td width='12%'>&nbsp;</td><td width='25%'>&nbsp;</td></tr>";
			$cod1 =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			
			$etat =odbc_result($cur,5);
			
			$reqetat="select * from etatbon where ETBONCOD=".$etat;
			$curetat=odbc_exec($cnx,$reqetat);
			$etatlib=odbc_result($curetat,2);
			
			
			$mag =odbc_result($cur,3);
			$srvdem =odbc_result($cur,8);
			
			$datebcn =odbc_result($cur,4);
			$aa=substr($datebcn,0,4);
			$mm=substr($datebcn,4,2);
			$jj=substr($datebcn,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod1."</td><td>".$exe1."</td><td>".$mag."</td><td>".$srvdem."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".htmlentities($etatlib)."</td>";
			echo' <td align="center"><a href="consul_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Consulter le BCN"><font size="2">[Consulter]</font></a></td>';
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				
				//echo" <td align='center'><a href=\"Javascript:Supprimer(".$cod.")\" title=\"Supprimer le BCN\"><font size=\"2\">[Supprimer]</font></a></td>"; 
				
				if(($etat==1)&&($srv==$srvdem))
				echo' <td align="center"><a href="maj_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Modifier le BCN"><font size="2">[Modifier]</font></a>';
				else
				echo '<td align="center">Modifier</td>';
							
				//if(($etat==1)&&($mag==$magexp1))	
				if((($etat==1)||($etat==9))&&($nbliv==1))				
					echo' <td align="center"><a href="liv_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Livraison du BCN"><font size="2">[Livraison]</font></a></td>';
				else
					echo '<td align="center">Livraison</td>';
				
				//if(($etat==9)&&($mag==$magexp1))	
				if(($etat==9)&&($nbliv==1))
				//if(($etat==13))
				echo' <td align="center"><a href="edite_bli.php?code='.$cod1.'&exebcn='.$exe1.'" target="_blank"> Editer BLI</a></td> ';
				else 
				echo' <td align="center">Editer BLI</td> ';
				
				//if(($etat==9)&&($mag==$magexp1))
				if(($etat==9)&&($nbajout==1))
				echo '<td align="center"><a href="valide_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Validation du BCN"><font size="2">[Validation]</font></a></td>';
				else
				echo ' <td align="center">Validation</td>';
				
			}
			//exercice clotur&eacute;
			else
			{
			echo"<td align='center'>Modifier</td>";
			}
			echo "</tr>";
			while (odbc_fetch_row($cur))     
			{
			//$i++;
			$cod1 =odbc_result($cur,1);
			$exe1 =odbc_result($cur,2);
			
			$mag =odbc_result($cur,3);
			$srvdem =odbc_result($cur,8);
			
			$etat =odbc_result($cur,5);
			
			$reqetat="select * from etatbon where ETBONCOD=".$etat;
			$curetat=odbc_exec($cnx,$reqetat);
			$etatlib=odbc_result($curetat,2);
			
			$datebcn =odbc_result($cur,4);
			$aa=substr($datebcn,0,4);
			$mm=substr($datebcn,4,2);
			$jj=substr($datebcn,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod1."</td><td>".$exe1."</td><td>".$mag."</td><td>".$srvdem."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td>".htmlentities($etatlib)."</td>";
			echo' <td align="center"><a href="consul_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Consulter le BCN"><font size="2">[Consulter]</font></a></td>';
			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				
				//echo' <td align="center"><a href="Javascript:Supprimer('.$cod.')" title="Supprimer le BCN"><font size="2">[Supprimer]</font></a></td>'; 
				
				if(($etat==1)&&($srv==$srvdem))
				echo" <td align='center'><a href=\"maj_bcn.php?code=".$cod1.'&exebcn='.$exe1.'"title="Modifier le BCN"><font size="2">[Modifier]</font></a>';
				else
				echo  '<td align="center">Modifier</td>';
				
				//if(($etat==1)&&($mag==$magdest))				
				if((($etat==1)||($etat==9))&&($nbliv==1))			
					echo' <td align="center"><a href="liv_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Livraison du BCN"><font size="2">[Livraison]</font></a></td>';
				else
					echo '<td align="center">Livraison</td>';
				//if(($etat==9)&&($mag==$magexp1))	
				if(($etat==9)&&($nbliv==1))	
				echo' <td align="center"> <a href="edite_bli.php?code='.$cod1.'&exebcn='.$exe1.'" target="_blank"> Editer BLI </a></td>';
				else
				echo' <td align="center">Editer BLI</td>';	
				//if(($etat==9)&&($mag==$magexp1))	
				if(($etat==9)&&($nbajout==1))
				echo' <td align="center"><a href="valide_bcn.php?code='.$cod1.'&exebcn='.$exe1.'"title="Validation du BCN"><font size="2">[Validation]</font></a></td>';
				else
				echo ' <td align="center">Validation</td>';
				
			}
			//exercice clotur&eacute;
			else
			{
			echo" <td align='center'>Modifier</td>";
			}
			echo "</tr>";
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste BCN Vide ! </tr></table>';
}
?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>