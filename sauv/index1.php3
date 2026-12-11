<?php @session_start();
require("menu_horizonal.php");
//recuperation du nom et prenom du l'utilisateur
$logname=$_SESSION['logname'];
$sql3 = 'SELECT nom_uti,prenom_uti FROM utilisateur_stt where login_uti="'.$logname.'"';
$res3 = mysql_query($sql3) or die();
list($nom_uti,$prenom_uti) = mysql_fetch_row($res3);
echo '<br><br><div align="center"><font color="#006699" size="5" face="Times New Roman, Times, serif">Bienvenue : '.$prenom_uti.' '.$nom_uti.'</font><font color="#006699" size="2" face="Times New Roman, Times, serif"></font></div>';
echo '<div align="center"><font color="#006699" size="2" face="Times New Roman, Times, serif"><a href="mot_passe.php">Changer le mot de passe</a> | <a href="contacter_admin.php">Contacter l\'administrateur</a> | [ <a href="index.php" target="_top">Se déconnecter </a> ]</font></div>';
//affichage du lien gestion des utilisateurs pour l'administrateur
if ($_SESSION['myprofil'] == 'Administrateur') 
	{
	?>
	<div align="center"><font color="#006699" size="2" face="Times New Roman, Times, serif"><a href="administration.php"><font size="2">Outils d'administration</font></a></FONT></div>
	<?php }
//affichage de la date
$mois=array("" , "Janvier" , "F&eacute;vrier" , "Mars" , "Avril" , "Mai" , "Juin" , "Juillet" , "Ao&ucirc;t" , "Septembre" , "Octobre" , "Novembre" , "D&eacute;cembre");
$nb_jours=array("",31,28,31,30,31,30,31,31,30,31,30,31);
$jours["Mon"]="Lundi";$jours["Tue"]="Mardi";$jours["Wed"]="Mercredi";$jours["Thu"]="Jeudi";$jours["Fri"]="Vendredi";$jours["Sat"]="Samedi";$jours["Sun"]="Dimanche";

if($c_jour>$nb_jours["$c_mois"])
{$c_jour=$nb_jours["$c_mois"];}
if($c_jour<1 AND isset($c_jour))
{$c_jour=1;}

$c_jour=doubleval($c_jour);
$c_mois=doubleval($c_mois);
$c_annee=doubleval($c_annee);

if(!$c_jour)
{$c_jour=date("d");}
if(!$c_mois)
{$c_mois=date("m");}
if(!$c_annee)
{$c_annee=date("Y");}
$c_jour=round($c_jour);$c_mois=round($c_mois);$c_jour=round($c_jour);

if($c_jour>$nb_jours[$c_mois])
{$c_jour=$c_jour-$nb_jours[$c_mois];$c_mois++;}
if($c_mois>12)
{$c_mois=1;$c_annee++;}

if(($c_annee-2000)%4==0)
{$nb_jours[2]++;}

$temp=mktime(1,1,1,$c_mois,$c_jour,$c_annee);

print("<font color=\"#006699\" size=\"2\" face=\"Times New Roman, Times, serif\"><center><td colspan=\"8\"><b>Date : ".$jours[date("D",$temp)]." $c_jour $mois[$c_mois] $c_annee</b> </font><br>");



echo '<br>';
//******  Comptage du nbr de messages non lus
$sql = 'SELECT * from message_stt where login_dest="'.$logname.'" and lu="0"';
$res = mysql_query($sql) or die();
echo '<font color="#CC6600" size="2" face="Times New Roman, Times, serif">Vous avez <font color="#003366">'.mysql_num_rows($res).'</font> messages non lus dans votre boîte de récéption</font>'; 

//*********************************************************************************************************
//									Menu Notes de service
//*********************************************************************************************************
echo '<div id="Layer1" style="position:absolute; left:75px; top:190px; width:245px; height:212px; z-index:1">';
$rqt = MYSQL_QUERY("SELECT id FROM notes_service");
$tot = MYSQL_NUM_ROWS($rqt);

$req = MYSQL_QUERY("SELECT * FROM notes_service ORDER BY id DESC");
$res = MYSQL_NUM_ROWS($req);
?>
<body   bgcolor="#FFFFFF" link="#003366" vlink="#006699" alink="#006699">
<div align="center">

<table border="0" cellpadding="1" cellspacing="0" BGcolor="#000000">
<tr><td>
<table border="0" cellpadding="0" cellspacing="3" BGcolor="#FFFFFF">
<tr><td>
<table border="0" cellpadding="0" cellspacing="0" BGcolor="<?php echo $bgcolor_corp; ?>">

<tr><td BGcolor="<?php echo $bgcolor_haut; ?>" align="center">
<a name="TOP"><font style="<?php echo $TitreNews; ?>">&nbsp;&nbsp;&nbsp;&nbsp;Notes de Service&nbsp;&nbsp;&nbsp;&nbsp;</font></a>
</td></tr>

<?php $i=0;
$l=1;
WHILE (($i<$res) and ($l<=4))
{
	$id    = mysql_result($req,$i,"id");
	$titre = mysql_result($req,$i,"titre");
	$date  = substr(mysql_result($req,$i,"date"),0,5);
	$concerne   = mysql_result($req,$i,"concerne");
	$langue=mysql_result($req,$i,"langue");
	
	if(strlen($titre)>=10)
		{ 
		$titre = substr($titre,0,10)."..."; 
		}
	
	if(strpos($concerne,$_SESSION['fonction']) OR strpos($concerne,$_SESSION['logname']))
		{
		$l+=1;//on affiche au max 4 notes de service
		?>
		<tr><td>
		<font style="<?php echo $Headline; ?>"><?php echo $date; ?>
		&nbsp;<img src="images/fle_ble.gif" border="0">
		<?php if($langue=='fr')
			{
			?>
			<a href="notes_service_consulter.php3?id=<?php echo $id; ?>"><?php echo $titre; ?></a>
			<?php }
		else
			{
			?>
			<a href="notes_servise_consulter_ar.php?id=<?php echo $id; ?>""><?php echo $titre; ?></a>
			<?php }
		?>		
		</font>
		</td></tr>
		<?php }
	$i++;
}
?>
</table>
</td></tr>
</table>
</td></tr>
</table></div>
<?php echo '</div>';
//*******************************************************************************************************
//									Amicale des cadres
//*******************************************************************************************************
echo '<div id="Layer2" style="position:absolute; left:275px; top:190px; width:232px; height:221px; z-index:2">';
$rqt = MYSQL_QUERY("SELECT id FROM amicale");
$tot = MYSQL_NUM_ROWS($rqt);

$req = MYSQL_QUERY("SELECT * FROM amicale ORDER BY id DESC LIMIT 0, $limit");
$res = MYSQL_NUM_ROWS($req);
?>
<body  bgcolor="#FFFFFF" link="#003366" vlink="#006699" alink="#006699">
<div align="center">

<table border="0" cellpadding="1" cellspacing="0" BGcolor="#000000">
<tr><td>
<table border="0" cellpadding="0" cellspacing="3" BGcolor="#FFFFFF">
<tr><td>
<table border="0" cellpadding="0" cellspacing="0" BGcolor="<?php echo $bgcolor_corp; ?>">

<tr><td BGcolor="<?php echo $bgcolor_haut; ?>" align="center">
<a name="TOP"><font style="<?php echo $TitreNews; ?>">&nbsp;&nbsp;&nbsp;&nbsp;Amicales des cadres&nbsp;&nbsp;&nbsp;&nbsp;</font></a>
</td></tr>

<?php $i=0;
WHILE($i!=$res)
{
$id    = mysql_result($req,$i,"id");
$titre = mysql_result($req,$i,"titre");
$date  = substr(mysql_result($req,$i,"date"),0,5);

if(strlen($titre)>=10)
	{ 
	$titre = substr($titre,0,10)."..."; 
	}

?>
<tr><td>
<font style="<?php echo $Headline; ?>"><?php echo $date; ?>
&nbsp;<img src="images/fle_ble.gif" border="0"><a href="amicale_consulter.php?id=<?php echo $id; ?>"><?php echo $titre; ?></a></font>
</td></tr>
<?php $i++;
}
?>
</table>
</td></tr>
</table>
</td></tr>
</table></div>
<?php echo '</div>';
//*********************************************************************************************/
//										Menu News
//*********************************************************************************************/
echo '<div id="Layer3" style="position:absolute; left:475px; top:190px; width:225px; height:221px; z-index:3">';
$rqt = MYSQL_QUERY("SELECT id FROM mynewsinfos ");
$tot = MYSQL_NUM_ROWS($rqt);

$req = MYSQL_QUERY("SELECT * FROM mynewsinfos  ORDER BY id DESC LIMIT 0, $limit");
$res = MYSQL_NUM_ROWS($req);
?>
<div align="center">

<table border="0" cellpadding="1" cellspacing="0" BGcolor="#000000">
<tr><td>
<table border="0" cellpadding="0" cellspacing="3" BGcolor="#FFFFFF">
<tr><td>
<table border="0" cellpadding="0" cellspacing="0" BGcolor="<?php echo $bgcolor_corp; ?>">

<tr><td BGcolor="<?php echo $bgcolor_haut; ?>" align="center">
<a name="TOP"><font style="<?php echo $TitreNews; ?>">&nbsp;Bulletin d'information&nbsp;</font></a>
</td></tr>

<?php $i=0;
WHILE($i!=$res)
{
$id    = mysql_result($req,$i,"id");
$titre = mysql_result($req,$i,"titre");
$date  = substr(mysql_result($req,$i,"date"),0,5);

if(strlen($titre)>=10)
	{
	$titre = substr($titre,0,10)."..."; 
	}

?>
<tr><td>
<font style="<?php echo $Headline; ?>"><?php echo $date; ?>
&nbsp;<img src="images/fle_ble.gif" border="0"><a href="modifier.php3?id=<?php echo $id; ?>"><?php echo $titre; ?></a></font>
</td></tr>
<?php $i++;
}
?>
</td>
</tr></table>
</table>
</td></tr>
</table>
</td></tr>
</table></div>

<!-- Affichage des rendez vous de l'agenda  -->
<?php echo '</div><br><br><br><br><br><br>';
$today='20'.date("y-m-d");
$sql = 'SELECT tache,periode,repeat FROM vince_calendrier where util="'.$logname.'" and date="'.$today.'"';
$res = mysql_query($sql) or die();
$nb = mysql_num_rows($res);
// Exploitation du resultat

if($nb>0) 
	{
	echo '<br><br><br><font face="arial" size="2" color="#CC6600">Les tâches planifiées pour aujourd\'hui :(Veuillez consulter l\'agenda)</font>';
	echo '<div alilgn="center"><table>';
	while(list($tache,$periode,$repeat) = mysql_fetch_row($res)) 
		{
		echo '<tr>';
		echo '<td><font face="arial" size="2" color="#006699">'.$periode.'</font></td>';
		echo '<td><font face="arial" size="2" color="#003366">'.$tache.'</font></td></tr>';
		$i++;
		}
	}
else
	{
	echo '<br><br><br><font face="arial" size="2" color="#CC6600">Aucune tache planifiée pour cette journée</font>';
	}	
echo '</table></div>';

echo '<p><img src="Images/transtu2.GIF" width="549" height="12"></p>';
?>