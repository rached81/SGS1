<?php //@session_start();
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_REQUEST['cod'];
$exejou=$_REQUEST['exejou'];
$req="select * from jour where joucod ='".$cod."' and jouexe=".$exejou; 
//echo $req;
$cur= odbc_exec($cnx,$req );
if (odbc_fetch_row($cur))     
{
	$codjou =trim(odbc_result($cur,1));
	$exejou =odbc_result($cur,4);
	//echo 'code'.$cod;
	$nom =odbc_result($cur,2);
	$clo =odbc_result($cur,5);
	$typ =odbc_result($cur,8);
	if($typ == 'g')
	$type='Gestion';
	if($typ == 'e')
	$type='Entr&eacute;e';
	if($typ == 'c')
	$type='Consommation';
	if($typ == 't')
	$type='Transfert';
	$dcr =odbc_result($cur,3);
	//$exercice =odbc_result($cur,4);
	$deb =odbc_result($cur,6);
	$fin =odbc_result($cur,7);
	$datecr= substr($dcr,6,2).'-'.substr($dcr,4,2).'-'.substr($dcr,0,4);
	$datedeb= substr($deb,6,2).'-'.substr($deb,4,2).'-'.substr($deb,0,4);
	$datefin= substr($fin,6,2).'-'.substr($fin,4,2).'-'.substr($fin,0,4);
			
	$opecod =odbc_result($cur,9);
	$opeexe =odbc_result($cur,10);
	
	$selectopr="select count(*) from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc;
	else
	{
		$selectopr1="select * from operat where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
		//echo $reqopr;
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
}
?>

<head>
<title>Mise a jour journal mvt</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function JSAnnuler(cod,exe) { 
window.location = "maj_jou.php?cod="+cod+"&exejou="+exe;
}
function JSRetour() { 
window.location = '../index1.php';
}

</script>
</head>
<?php //$codm=$_GET['cod'];
if(isset($_POST['envoyer'] ))
{
$login=$_SESSION['login'];
$frmcode=$_POST['codjou'];
$frmexe=$_POST['exejou'];
$frmnom1=$_POST['nom'];
$frmnom= str_replace("'", " ",$frmnom1);

//$frmtyp=$_POST['type'];
//$frmdatemaj=$_POST['datemaj'];
$frmclo=$_POST['clo'];
$frmdeb1=$_POST['d'];
$frmfin1=$_POST['d2'];
$frmdeb=substr($frmdeb1,6,4).substr($frmdeb1,3,2).substr($frmdeb1,0,2);
$frmfin=substr($frmfin1,6,4).substr($frmfin1,3,2).substr($frmfin1,0,2);
//la mise à jour de l'op&eacute;ration 
if($nbopr==0)
$reqopr="insert into operat values(".$opecod.", '".$dateacc1."','Jou','".$login."', 'm',".$opeexe.")";
else 
$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
//echo $reqopr;
$curop= odbc_exec($cnx,$reqopr);

// la mise à jour du journal
$requp="update jour set JOULIB='".$frmnom."', JOUCLO=".$frmclo.", JOUDEB='".$frmdeb."' , JOUFIN ='".$frmfin."' where joucod='".$cod."' and jouexe=".$exejou;
//echo $requp;
$currequp= odbc_exec($cnx,$requp);
?>
	<script language="javascript">
	window.location = 'ges_joue.php';
	</script>
<?php }
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise à jour des journaux </p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> <td>	</td></tr>
<tr><td>
<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
<tr><td>
	<table width="100%">
    <tr>
    <td width="14%"><span class="Libelle">Code : </span></td>
    <td width="43%">
    <input type="text" name="cod" disabled="disabled" value="<?php echo $cod;?>" size="8"/>
	<input type="hidden" name="codjou" value="<?php echo $cod;?>"/>	</td>
    <td width="20%"><span class="Libelle">Exercice : </span></td>
    <td width="23%"><input type="text" name="exe" value="<?php echo $exejou; ?>" size="15" disabled="disabled"/></td>
	<input type="hidden" name="exejou" value="<?php echo $exejou;?>"/>
    </tr>
    <tr>
    <td><span class="Libelle">Nom : </span></td>
    <td>
    <input type="text" name="nom" value="<?php echo trim($nom);?>" size="30" maxlength="40"/></td>
	<td><span class="Libelle">Date cr&eacute;ation : </span></td>
	<td><input type="text" name="datcr" value="<?php echo $datecr; ?>" size="15" disabled="disabled"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Type :</span></td>
      <td><select name="type" disabled="disabled"/>
      
      <?php echo "<option value=\"{$typ}\" selected=\"selected\">".$type."</option>";			
			
	?>
            </select>
            <input type="hidden" name="typ" value="<?php echo $typ;?>"/></td><td><span class="Libelle">Date mise &agrave; jour: </span></td>
	<td><input type="text" name="datmaj" value="<?php echo $datem; ?>" size="15" disabled="disabled"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Clotur&eacute; :</span></td>
      <td><select name="clo"/>
      
          <?php if($clo!=1)
		  	{
				echo "<option value=\"0\" selected=\"selected\">Ouvert</option>";
				echo "<option value=\"1\">Clotur&eacute;</option>";	
			}	
			else
			{
				
				echo "<option value=\"1\" selected=\"selected\">Clotur&eacute;</option>";
				echo "<option value=\"0\">Ouvert</option>";
			}	
			
	?>
          </select>       </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><span class="Libelle">Date d&eacute;but: </span></td>
      <td><input type="text" name="d" value="<?php echo $datedeb; ?>" size="15"/>
	  <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>
	  </td>
      <td><span class="Libelle">Date fin: </span></td>
      <td><input type="text" name="d2" value="<?php echo $datefin; ?>" size="15"/>
	  <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d2','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>
	  </td>
    </tr>
	</table></td>
	</tr>
	</table>
</td></tr>
<tr>
  <td><table align="center">
    <tr>
      <td><table align="center">
          <tr>
            <td><input type="submit" name="envoyer" value="Envoyer"/></td>
            <td>&nbsp;</td>
            <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler('<?php echo $cod;?>',<?php echo $exejou;?>);"/></td>
            <td>&nbsp;</td>
            <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
          </tr>
      </table></td>
    </tr>
  </table></td>
</tr>
</table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>