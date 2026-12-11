<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
//----ajout provisoire net donn�e ------
//require("../ztraitement/net_ed_bti.php");
//--------------------------------------

//verification des droits
$req2="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =50101";
$cur2= odbc_exec($cnx,$req2);
$nbajout=odbc_result($cur2,1);

$req3="select count(*) from droit where profcod=(select profcod from util where utilog='".$_SESSION['login']."') and applicod =50103";
$cur3= odbc_exec($cnx,$req3);
$nbliv=odbc_result($cur3,1);

/*
$requtil="select * from util where UTILOG='".$_SESSION['login']."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,8);
$prof =odbc_result($curutil,9);

if (($prof==9)||($prof==14))
$mag1= ' ';
else
$mag1=' and magdem in (select magcod from svcmag where SUTICOD='.$srv.') ';

$reqm="select * from svcmag where SUTICOD=".$srv." and MAGNUM=1";
$curm=odbc_exec($cnx,$reqm);
$magexp1=odbc_result($curm,2);
*/
$reqprof="select profcod from util where utilog='".$_SESSION['login']."'";
$resprof= odbc_exec($cnx,$reqprof);
$profil =odbc_result($resprof,1);
//------------------------------------------------//
    switch ($profil)
	{
          case  1 : 
              $mag1 = ' ';//4610
            $magdem_util = 4610;
			$mag_d = 2;
        case  9 :
		case 14 :
            $mag1 = ' ';
			$mag_d = 2;
            break;

	 case 26:
		$mag1 = 'and ( magdem = 1 or magdes = 1 ) ';
		$magdem_util = 1;
		$mag_d = 1;
		break;

	 case 27:
		$mag1 = 'and ( magdem = 2 or magdes = 2 ) ';
		$magdem_util = 2;
		$mag_d = 2;
		break;
        case 25:
        case 77:
            $mag1 = ' ';//4610
            $magdem_util = 4610;
			$mag_d = 2;
            break;
        case 28:
        case 78:
            $mag1 = 'and ( magdem = 4620 or magdes = 4620 ) ';
            $magdem_util = 4620;
			$mag_d = 2;
            break;
        case 29:
        case 72:
        case 79:
            $mag1 = 'and ( magdem = 4630 or magdes = 4630 ) ';
            $magdem_util = 4630;
			$mag_d = 2;
            break;
        case 30:
		case 73:
		case 60:
            $mag1 = 'and ( magdem = 4640 or magdes = 4640 ) ';
            $magdem_util = 4640;
			$mag_d = 2;
            break;

        case 31:
        case 76:
		case 84:
            $mag1 = 'and ( magdem = 4650 or magdes = 4650 ) ';
            $magdem_util = 4650;
			$mag_d = 2;
            break;
        case 113:
            $mag1 = 'and ( magdem = 4650 or magdes = 4650 ) ';
            $magdem_util = 4650;
			$mag_d = 2;
            break;
        case 32:
        case 66:
        case 91:
            case 104:
           $mag1 = 'and ( magdem = 4660 or magdes = 4660 ) ';
            $magdem_util = 4660;
			$mag_d = 2;
            break;
        case 33:
        case 68 :
            $mag1 = 'and ( magdem = 4670 or magdes = 4670 ) ';
            $magdem_util = 4670;
			$mag_d = 2;
            break;
        case 34:
		case 80:
		case 81:
                    
            $mag1 = 'and ( magdem = 4680 or magdes = 4680 ) ';
            $magdem_util = 4680;
			$mag_d = 2;
            break;
		case 87:
            $mag1 = 'and ( magdem = 4625 or magdes = 4625 ) ';
            $magdem_util = 4625;
			$mag_d = 2;
            break;	
        default:
            $mag1 = 'and magdem = 4690';
    }
//------------------------------------------------//
    if (trim($_SESSION['login']) == 'hah19103'  ) :?>
        <script language="Javascript">
		window.location='../acceuil/index1.php';
		</script>
    <?php endif;?>
?>
<?php $util=$_SESSION['login']; if($util!="wag19090" && $util!="khf13746"  && $util!="nmohamed" && $util!="moj16004" && $util!="dbl12798" && $util != 'amongi'): ?>
<div style="text-align:center;font-size: 18px;color: #ff0033;font-weight: bold;margin-top: 150px;">
    Cette fonctionnalité est maintenant disponible sur la nouvelle version de SGS 2.0
</div>
<div style="text-align:center;font-size: 18px;color: #000;font-weight: bold;margin-top: 10px;">
    Lien vers la nouvelle version : <a target="_blank" href="http://10.0.2.1/INVENTAIRE">10.0.2.1/INVENTAIRE</a> <span  style="color: #ff0033;">(ouvrire avec firefox ou chrome)</span><br><br>
    <span  style="font-size: 14px;">
    Si vous avez un probléme n'hézitez pas a contacter le sevice developpement sur les numéros suivant : 29345911 - 95458541
    </span>
</div>
<?php die(); ?>
<?php endif; ?>
<head>
<title>Gestion bon de transfert inter magasin </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce BTI ?');
 if(resultat==1)
 {
  window.location='supp_bti.php?code='+code+'&exe='+exe;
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
window.location = 'ges_bti.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Gestion des Bons de Transfert inter magasins (BTI)</div></td></tr>
</table>
<br>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>
	<table align="center">
	<tr>
	<td>
	<form name="ajout" action="nouv_bti_es.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
if ($mag_d==1)
{
           
		if($nbajout==1)
		{
			if ($_SESSION["exe"]==$exeacc) 
			{
		?>
		<!--<input type="submit" name="ajout" value="Nouveau BTI 4610"\>-->
		<?php 
			}
		}
}
	}
	?>
	</form></td>
<!-------------------------------------->
<?php ((string)$_SESSION['cloture']); ?>
	<td>
            
	<form name="ajout" action="nouv_bti.php" method="post">
	<?php if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
	{
if ($mag_d==2)
{
          
		if($nbajout==1)
		{
			if ($_SESSION["exe"]==$exeacc) 
			{
		?>
		<input type="submit" name="ajout" value="Nouveau BTI" \>
		<?php 
			}   
			if ($_SESSION["exe"]==2012) 
			{
		?>
		<input type="submit" name="ajout" value="Nouveau BTI -" \>
		<?php 
			}
		}
}
	}
	?>
	</form></td>
<!-------------------------------------->
	</tr>
	</table>	
	</td></tr>
<tr><td>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="50%">
<tr>
  <td colspan="4" align="center"><span class="Titre_violet">Recherche de BTI</span></td>
</tr>
<tr><td>
	<form name="frm" action="" method="post">	
	<table width="100%">
	  <tr>
        <td><span class="Libelle">Code BTI :</span></td>
	    <td colspan="2"><input type="text" name="codebti" value="" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\>        </td>
	    </tr>
			<tr>
			  <td><span class="Libelle">Date BTI :</span></td>
			  <td>
			<input type="text" name="d" readonly="readonly" size="10"/>
			<a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
			<input type="hidden" name="exe" value="<?php echo $_SESSION['exe']?>"/>
			</tr>
			<tr>
			  <td><span class="Libelle">Exercice :</span></td>
			  <td><input  type="text" name="exe1" value="<?php echo $_SESSION['exe']?>" size="10" disabled="disabled"/>
			  Cr&eacute;e
			    <input type="radio" name="r1" value="1">
			  Livr&eacute;e
			  <input type="radio" name="r1" value="13">
			  Re&ccedil;u
			  <input type="radio" name="r1" value="14">
			  
			  </td>
			  </tr>
			<tr>
			  <td align="center"><input type="submit" name="chercher" value="Chercher"\></td>
			  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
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
	$codebti=$_POST["codebti"];
	$datebti=substr($_POST["d"],6,4).substr($_POST["d"],3,2).substr($_POST["d"],0,2);
	$exebti=$_REQUEST["exe"];

$r1=$_POST["r1"];
//echo $r1;
//------------------------------------------------//
    switch ($r1)
	{
        case 1 :
			$t_etat = " and ETBONCOD in (0 ,01) ";
            break;
        case 13 :
			$t_etat = " and ETBONCOD in (13) ";
            break;
        case 14:
			$t_etat = " and ETBONCOD in (14) ";
            break;
        case 28:
			$t_etat = " and ETBONCOD not in (06) ";
            break;
        default:
			$t_etat = " and ETBONCOD not in (06) ";
    }
//echo $t_etat;

//------------------------------------------------//

		if(empty($codebti)) 	
			$choix1=" ";
		else $choix1=" and bticod =".$codebti;
		if(empty($datebti)) 	
			$choix2=" ";
		else $choix2=" and btidat ='".$datebti."'";

//$req="select * from btie where btiexe =".$exebti.$choix1.$choix2.$mag1.' and ETBONCOD not in (06,14) order by bticod DESC';

//$req="select * from btie where btiexe =".$exebti.$choix1.$choix2.$mag1.' and ETBONCOD not in (06) order by bticod DESC';

$req="select * from btie where btiexe =".$exebti.$choix1.$choix2.$t_etat.$mag1.'  order by bticod DESC';
//echo $req; 
$cur= odbc_exec($cnx,$req);

//$req1="select * from btie where btiexe =".$exebti.$choix1.$choix2.$mag1.' and ETBONCOD not in (06,14) order by bticod DESC';
//$req1="select * from btie where btiexe =".$exebti.$choix1.$choix2.$mag1.' and ETBONCOD not in (06) order by bticod DESC';
$cur1= odbc_exec($cnx,$req);

		$row_Recordset1 = odbc_fetch_row($cur1);
		if ( $row_Recordset1 != null ) 
		{
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr><td><table width=\"100%\" border=0>";
			echo"<tr align='center'>
			<td width='9%'><span class=\"Libelle\">Num BTI</span></td>
			<td width='9%'><span class=\"Libelle\">Exercice</span></td>
			<td width='12%'><span class=\"Libelle\">Magasin DEM</span></td>
			<td width='12%'><span class=\"Libelle\">Magasin EXP</span></td>
			<td width='10%'><span class=\"Libelle\">Date cr&eacute;ation</span></td>
			<td width='10%'><span class=\"Libelle\">Etat</span></td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
			<td width='9%'>&nbsp;</td>
			</tr>";
			while (odbc_fetch_row($cur))     
			{
			$cod =odbc_result($cur,1);
			$exe =odbc_result($cur,2);
			$etat =odbc_result($cur,9);
			$reqetat="select * from etatbon where ETBONCOD=".$etat;
			$curetat=odbc_exec($cnx,$reqetat);
			$etatlib=odbc_result($curetat,2);
			$magdem =odbc_result($cur,6);
			$magdest =odbc_result($cur,7);
			$srvdem =odbc_result($cur,8);
			$datebti =odbc_result($cur,3);
			$aa=substr($datebti,0,4);
			$mm=substr($datebti,4,2);
			$jj=substr($datebti,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td align='center'>".$magdem."</td><td align='center'>".$magdest."</td><td align='center'>".$jj.'/'.$mm.'/'.$aa."</td><td>".htmlentities($etatlib)."</td>";


			echo' <td align="center"><a href="consul_bti.php?code='.$cod.'&exebti='.$exe.'"title="Consulter le BCN"><font size="2">[Consulter]</font></a></td>';

				if (($etat==0) && ($magdem_util==$magdem))
			echo '<td align="center"><a href="env_bti.php?code='.$cod.'&exe='.$exe.'"title="Envoyer le BTI"> Envoyer </a></td>';
				else
			echo '<td align="center">Envoyer</td>';


			//exercice non clotur&eacute;
			if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
			{
				//echo" <td> Supprimer</td>"; 
				if($etat==1)//&&($srv==$srvdem))
				echo '';
				//	echo' <td align="center"><a href="maj_bti.php?code='.$cod.'&exebti='.$exe.'"title="Modifier le BTI"><font size="2">[Modifier]</font></a></td>';
				else
				echo '';
				//if(($etat==1)&&($magdest==$magexp1))				
				if(($etat==1)&&($magdem_util==$magdest)	)			
					echo' <td align="center"><a href="liv_bti.php?code='.$cod.'&exebti='.$exe.'"title="Livraison du BTI"><font size="2">[Livraison]</font></a></td>';
				else
					echo '<td align="center">Livraison</td>';
				//if(($etat==13)&&($srv==$srvdem))
				if (($etat==13) && ($magdem_util==$magdem))
				echo' <td align="center"><a href="recept_bti.php?code='.$cod.'&exebti='.$exe.'"title="Reception du BTI"><font size="2">[Reception]</font></a></td>';
				else
				echo '<td align="center">R&eacute;ception</td>';
			}
			//exercice clotur&eacute;
			else
			{
				echo '<td align="center">Livraison</td><td align="center">R&eacute;ception</td>';
			}
//-----------------------------------			
				
			echo '<td align="center">/Supprimer/</td>';

//-----------------------------------			
			echo "</tr>";
			}
			echo'</table></td></tr></table>';
		}
		else
		echo'<br><table border="1" align="center" cellpadding="1" cellspacing="0" width="50%"><tr><td align="center">Liste BTI Vide ! </td></tr></table>';
}// fin isset chercher
?><br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>