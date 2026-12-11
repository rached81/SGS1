<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_GET['cod'];
$req="select * from grp where grpcod =".$cod; 
$cur= odbc_exec($cnx,$req );
while (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	$etat =odbc_result($cur,5);
	$type =odbc_result($cur,7);
	$opecod =odbc_result($cur,4);
	$opeexe =odbc_result($cur,6);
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
		//date de dernière mise à jour
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
	}
?>
<head>
<title>mise à jour groupe</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="Javascript">
function JSAnnuler() { 
var cod=document.maj.codgrp.value;
window.location = 'maj_grp.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_grp.php';
}
</script>
</head>
<?php if(isset($_POST['envoyer']))
{
	$login=$_SESSION['login'];
	$frmcodetat=$_POST['etat'];
	$frmnom1=$_POST['nomgrp'];
	$frmnom= str_replace("'", " ",$frmnom1);

	$frmtype=$_POST['type'];
	if (empty($frmcodetat)||empty($frmnom))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
		//la mise à jour de l'op&eacute;ration 
	if($nbopr==0)
	$reqopr="insert into operat values(".$opecod.", '".$dateacc1."','GRP','".$login."', 'm',".$opeexe.")";
	else 
	$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$opecod." and opeexe=".$opeexe." and opetyp='m'";
	//echo $reqopr;
	$curop= odbc_exec($cnx,$reqopr);
		
		//la mise à jour du groupe
		$requp="update grp set grplib='".$frmnom."', etatcod=".$frmcodetat.", parcs=".$frmtype." where grpcod=".$cod;
		//echo $requp;
		$curup= odbc_exec($cnx,$requp );
	?>
		<script language="javascript">
		window.location = 'ges_grp.php';
		</script>
		<?php }
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<form name="maj" action="" method="post">
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Titre_bleu">
  <p>Mise à jour des groupes</p></div>
  <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="15%"><span class="Libelle">Code : </span></td>
    <td width="31%">
    <input type="text" name="codgrp1" disabled="disabled" value="<?php echo $cod;?>" size="10"/></td>
	<input type="hidden" name="codgrp" value="<?php echo $cod;?>"/>
    <td width="21%"><span class="Libelle">Nom : </span></td>
    <td width="33%"><input type="text" name="nomgrp" value="<?php echo trim($nom);?>" size="30" maxlength="40"/></td>
    </tr>
    <tr>
      <td><span class="Libelle">Etat :</span></td>
      <td><select name="etat"/>
       <?php $reqeta="select * from ETAT";
		$cureta= odbc_exec($cnx,$reqeta );
		while (odbc_fetch_row($cureta))     
		{
		$codet =odbc_result($cureta,1);
		$nomet =odbc_result($cureta,2);
		if($codet==$etat)
		echo "<option value=\"{$codet}\" selected=\"selected\">".$codet." - ".$nomet."</option>";			
		else 
		echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
		}
		?>      
		</td>
      <td><span class="Libelle">Type : </span></td>
      <td><select name="type"/>
	  <?php 
	  if($type==1)
	  {
	  	echo '<option value="1" selected="selected">Parcs</option>';	
		echo '<option value="0">Non Parcs</option>';	
	  }
	  else
	  {
	  	echo '<option value="1">Parcs</option>';	
		echo '<option value="0" selected="selected">Non Parcs</option>';	
	  }	  
	  ?>
      </td>
    </tr>
	</table>
</fieldset></td></tr>
<tr><td><fieldset>
<legend>Sous groupes : </legend>
	<table width="100%">
	<tr><td width="20%"><span class="Libelle">Code</span></td><td width="80%"><span class="Libelle">D&eacute;signation</span></td>
	</tr>
	<?php $back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	// liste des sous groupes 
		$reqsous="select * from sgrp where etatcod=1 and grpcod=".$cod." order by sgrcod";
		$cursous= odbc_exec($cnx,$reqsous );
		while (odbc_fetch_row($cursous))     
		{
		$cods =odbc_result($cursous,1);
		$noms =odbc_result($cursous,2);
		$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
		echo '<tr bgcolor="'.$bgcolor.'"><td>'.$cods.'</td><td>'.$noms.'</td></tr>';
		}
	?>
	
	</table>
	</fieldset>
</td>
</tr>
	<tr> <td><table align="center">
    <tr><td><table align="center">
          <tr>
            <td><input type="submit" name="envoyer" value="Envoyer"/></td>
            <td>&nbsp;</td>
            <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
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