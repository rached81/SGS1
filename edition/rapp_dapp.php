<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
//$choix=0;
if (empty($_GET['page']))
{ $numpage=1; }
else
{ $numpage=$_GET['page']; }
?>
<head>
<title>Rappels des Demandes d'Approvisionnement</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'rapp_dapp.php';
}
function JSRetour() {
window.location = 'eta_dapp.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td colspan="5"> <div align="center" class="Titre_bleu">
  <p>Rappels des Demandes d'Approvisionnement </p>
  <p>&nbsp;</p>
</div></td></tr>
<tr><td colspan="5" align="center">
<table width="70%" border="1" align="center" cellpadding="1" cellspacing="0" >
   <tr><td>
   <table width="100%">
    <td width="19%"><span class="Libelle">Groupe :</span> </td>
    <td width="30%"><select name="grp" />
     <option value=""/>  
    <?php //echo $datesys;
	$numarticle=array();   //tableau du code article
	$req="select * from grp where ETATCOD = 1 order by grpcod";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
		$dcrg =odbc_result($cur,3);
/*		if ($codg==$grp)
		{
			$grpparc =odbc_result($cur,7);
			echo "<option value=\"{$codg}\" selected=\"selected\">".$codg." - ".$nomg."</option>";
		}
		else*/
		echo "<option value=\"{$codg}\">".$codg." - ".$nomg."</option>";			
	}
	?>	</td>    
    </table></td></tr>
</table>
<tr><td width="39%" align="right">&nbsp;</td>
  <td width="8%"><input type="submit" name="chercher" value="Chercher"/></td>
  <td width="7%"><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"/></td>
  <td width="42%"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
  <td width="4%">&nbsp;</td>
</tr></table>
</font>
</form>
<?php $back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;
$back_color1 = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ; 
$bgcolor = $back_color4;
if(isset($_POST['chercher']))
{
	$grp=$_POST["grp"];
	
	$const=array();
	if (empty($grp))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez choisir le groupe des artciles à chercher ");
		</script>
		<?php }
	else
	{
	echo'<table border="1" align="center" cellpadding="1" cellspacing="0" width="90%" ><tr><td width="100%"><table border=0 width="100%">';
		echo'<tr align="center">
		<td width="9%" align="center"><span class="Libelle">Code</span></td>
		<td width="10%" align="center"><span class="Libelle">Date de cr&eacute;ation</span></td>
		<td width="15%" align="center"><span class="Libelle">Etat</span></td>		
		<td width="7%" align="center"><span class="Libelle">Type</span></td>
		<td width="8%" align="center"><span class="Libelle">Urgente</span></td>
		<td width="8%" align="center"><span class="Libelle">Code art</span></td>
		<td width="30%" align="center"><span class="Libelle">Libelle</span></td>
		<td width="8%" align="center"><span class="Libelle">Qte Dem</span></td>
		<td width="8%" align="center"><span class="Libelle">Qte LIV</span></td>
		</tr>';
	$debut=$grp*1000000;
	$fin=($grp+1)*1000000;
	$dateacc1 =date("Ymd");
	$reqnb="select count(*), dapcod from dapd where (ETBONCOD =01 or ETBONCOD =03 ) and DAPEXE=".$_SESSION['exe']." and ARTCOD >".	$debut." and ARTCOD <".$fin." group by dapcod";
	//echo $reqnb;
	$curnb= odbc_exec($cnx,$reqnb);
	while (odbc_fetch_row($curnb))
	{
		$nbtot =odbc_result($curnb,1);
		$dapcod =odbc_result($curnb,2);
		$tabdp=array();
		
		///**********************************************************************
		//   Detail de la Dapp entete 
		//***********************************************************************
		$reqdape="select * from dape  where dapcod =".$dapcod." and DAPEXE=".$_SESSION['exe'];
		$curdape= odbc_exec($cnx,$reqdape);
		$dapdat =odbc_result($curdape,8);
		$dapetat =odbc_result($curdape,4);
		$type =odbc_result($curdape,3);
		$urg =odbc_result($curdape,10);
		$reqetat="select ETBONLIB from ETATBON where ETBONCOD=".$dapetat;
		$curetat= odbc_exec($cnx,$reqetat);
		$etatlib =odbc_result($curetat,1);
		if($type==1) $typelib='Locale';
		else  $typelib='Etranger';
		
		if($urg==1) $urglib='Urgente';
		else $urglib='Normale';
		
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		//***********************************************************************
		echo '<tr bgcolor="'.$bgcolor.'"><td>'.$dapcod.'/'.$_SESSION['exe'].'</td><td>'.$dapdat.'</td><td>'.$etatlib.'</td><td>'.$typelib.'</td><td>'.$urglib.'</td><td colspan="4" width="50%"><table width="100%">';
		$reqdet="select * from dapd where dapcod=".$dapcod." and dapexe=".$_SESSION['exe']." and ETBONCOD<4";
		$curdet= odbc_exec($cnx,$reqdet);
		while (odbc_fetch_row($curdet))
		{
			$artcod =odbc_result($curdet,3);
			$artqte =(int) odbc_result($curdet,5);
			$artqteliv =(int) odbc_result($curdet,9);
			$reslib="select * from art where artcod=".$artcod;
			$curlib=odbc_exec($cnx,$reslib);
			$artlib=substr(trim(odbc_result($curlib,24)),1,20);
			echo '<tr><td width="20%">'.$artcod.'</td><td width="60%">'.$artlib.'</td><td width="10%">'.$artqte.'</td><td width="10%">'.$artqteliv.'</td></tr>';
		}
		echo '</table></td></tr>';
		}
		echo '</table></td></tr>';
 	}
	}
		
?>
</body>
</html>