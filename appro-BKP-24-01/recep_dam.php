<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$code=$_REQUEST['code'];
$exedam=$_REQUEST['exedam'];
$req="select * from dame where damexe = ".$exedam." and damcod=".$code;
$curdam= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdam);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$coddam =odbc_result($curdam,1);
	$exedam =odbc_result($curdam,2);
	$tachcod =odbc_result($curdam,3);
	$etbcod =odbc_result($curdam,4);
	
	$damdate =odbc_result($curdam,7);
	$urgent =odbc_result($curdam,8);
	$codoper =odbc_result($curdam,5);
	$exeoper =odbc_result($curdam,6);
	$mag =odbc_result($curdam,10);
	$srv =odbc_result($curdam,9);
	$aa=substr($damdate,0,4);
	$mm=substr($damdate,4,2);
	$jj=substr($damdate,6,2);
	//$dapexe =odbc_result($curcod,3);
	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc1;
	else
	{
		$selectopr1="select * from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
	$reqnb="select count(*) from damd where damexe = ".$exedam." and damcod=".$code;
	$curnb= odbc_exec($cnx,$reqnb);
	$nbart=odbc_result($curnb,1);
}
	//$cod=$cod+1;
	?>
<head>
<title>Ajout DAM detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'maj_dam.php?code='+cod+'&exedam='+exe;
}

function JSRetour() {
window.location='ges_dam.php';
}
function JSEditer() {
//alert (document.maj.code.value);
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.open('edite_dam.php?code='+cod+'&exedam='+exe,'Liste','toolbar=0,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=550,height=450,left=180,top=50');
//window.location = 'edite_ok_dap.php?code='+cod+'&exe='+exe;
}


function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DAM ?');
 if(resultat==1)
 {
  window.location='supp_dam.php?code='+code+'&exedam='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DAM?');
 if(resultat==1)
 {
  window.location='supp_dam_art.php?code='+code+'&exedam='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

</script>
</head>
<body background="../images/sigle.gif">
<?php if(isset($_POST['ajouter']))
{
	$ajouart=$_POST['ajouart'];
	$ajouseq=$_POST['ajouseq'];
	$ref=$_POST['ref'];
	$qte=$_POST['qte'];
	$typ=$_POST['type'];
	if(empty($_POST['qte'])) $qte=0;
	if (empty($ajouart))
	{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
	else
	{
	$reqselect="select * from damd where damexe = ".$exedam." and damcod=".$code." and artlib like '".$ajouart."'";
   	$curselect= odbc_exec($cnx,$reqselect);
   	$row_Recordselect = odbc_fetch_row($curselect);
	if ( $row_Recordselect != null ) 
	{	
		?>
			<script language="javascript">
			alert ('Article d&eacute;jà saisi');
			</script>
		<?php }
	else
	{
		$req3="insert into damd values( ".$code." , ".$exedam." , '".$ajouart."' , ".$ajouseq." , ".$qte." , '".$ref."',0,' ' , 1,".$typ.")";
		//echo $req3;	
		$cur3= odbc_exec($cnx,$req3);
		// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
		if($nbopr==0)
			$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'dapd' , '".$login."' , 'm' , ".$exeoper." )";
		else 
			$reqopr="update operat set  opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
			//echo $reqopr;
		$curoper= odbc_exec($cnx,$reqopr);
		?>
		<script language="javascript">
		window.location='maj_dam.php?code='+<?php echo $code;?>+'&exedam='+<?php echo $exedam;?>;
		</script>
	<?php
	}
	}
		
   }

if(isset($_POST['valider']))
{
	for ($j=1 ; $j<=$nbart ;$j++)
	{
		$codart=$_POST['codart'.$j];
		$qtcom1=$_POST['qtcom'.$j];
		if(empty($_POST['qtcom'.$j])) $qtcom1=0;
		$observ=$_POST['obser'.$j];
		$refer=$_POST['ref'.$j];
		$reqmodif="update damd  set qtecom=".$qtcom1." , artref = '".$refer."' , ARTNOTE='".$observ."' where damexe = ".$exedam." and damcod=".$code." and artseq =".$j;
		$curmodif= odbc_exec($cnx,$reqmodif);
	}
	// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
	if($nbopr==0)
	$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'damd' , '".$login."' , 'm' , ".$exeoper.")";
	else 
	$reqopr="update operat set  opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $reqopr;
	//echo "iii";
	$curoper= odbc_exec($cnx,$reqopr);
	?>
			<script language="javascript">
			//window.location='maj_dam.php?code='+<?php // echo $code;?>+'&exedam='+<?php // echo $exedam;?>;
			</script>
	<?php }
?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php  if ($urgent==0) echo "<p>Mise à jour de Demande d'Achat de mat&eacute;riel</p>"; 
  else echo "<p>Mise à jour de Demande d'Achat de mat&eacute;riel Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td rowspan="4">
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="25%"><span class="Libelle"> Num DAM: </span></td>
    <td width="21%">
 
	<input type="text" name="code1" value="<?php echo $coddam;?>" disabled="disabled" size="10"/>	</td><td width="6%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $coddam;?>"/>
  	<input type="hidden" name="exe" value="<?php echo $exedam;?>"/>
	<td width="26%"><span class="Libelle">Exercice : </span></td>
	<td width="22%"><input type="text" value="<?php echo $exedam?>" name="exe1" disabled="disabled" size="10"/>
	  <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
	</tr>
	
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdam1" disabled="disabled"/>
	<?php 
	$reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	echo "<option value=\"{$codtyp}\" selected=\"selected\">".$codtyp." - ".$nomtyp."</option>";			
	?>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de cr&eacute;ation:</span></td>
	<td><input type="text"  name="dateam1" value="<?php echo $jj.'/'.$mm.'/'.$aa;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Service demandeurr:</span></td>
	<td><select name="srv" disabled="disabled"/>
	<option value="<?php echo $srv;?>" selected="selected"><?php echo $srv;?></option></select>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de mise &agrave; jour:</span></td>
	<td><input type="text"  name="dateam12" value="<?php echo $datem;?>" disabled="disabled" size="10"/></td>
	</tr>
	
	<tr>
	  <td rowspan="2"><span class="Libelle">Magasin recepteur:</span></td>
	  <td rowspan="2"><select name="mag" disabled="disabled"/>
	    
          <option value="<?php echo $mag;?>"><?php echo $mag;?></option>      </td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><span class="Libelle">Urgente :</span></td>
	  <td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?></td>
	</tr>
	<tr>
	  <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?></td>
	</tr>
	</table>
	</fieldset>
	</td>
	<td>&nbsp;</td>
	<tr>
	  <td><div align="center"><a href="edite_dam.php?code=<?php echo $code;?>&exedam=<?php echo $exedam;?>" target="_blank">Imprimer</a></div></td>
	  <tr>
	    <td><div align="center"><a href="edite_dam.php?code=<?php echo $code;?>&exedam=<?php echo $exedam;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></div></td>
	    <tr>
	      <td>&nbsp;</td>
	      <tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="95%" align="center">
<?php 
$seq=1;
if ($nbart > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr><td width="5%">&nbsp;</td>
<td width="5%"><span class="Libelle"> N&deg;</span></td> 
<td width="30%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rences/Caracteristiques </span></td>
<td width="15%" align="center"><span class="Libelle">Type</span></td>
<td width="10%" align="center"><span class="Libelle"> Qt&eacute; &agrave; commander</span></td>
<td width="20%" align="center"><span class="Libelle">Observations </span></td>
</tr>
<?php $req2='select * from damd where damexe = '.$exedam.' and damcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artseq = odbc_result($cur2,4);
	//$udart = odbc_result($cur2,7);
	$qteliv = odbc_result($cur2,7);
	$qteliv1=(int) ($qteliv);
	$artlib = odbc_result($cur2,3);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,6);
	$note= trim(odbc_result($cur2,8));
	
	$type= odbc_result($cur2,10);
	if($type==01) $type1='M&eacute;canique';
	else
	 $type1='Non M&eacute;canique';
	$reqmodif1="update damd  set  artseq =".$seq." where damexe = ".$exedam." and damcod=".$code." and artlib='".$artlib."'";
	$curmodif1= odbc_exec($cnx,$reqmodif1);
	echo '<tr> <td><a href="Javascript:SupprimerArt('.$code.','.$exedam.','.$artseq.')"><img src="../images/x_1.gif" border="0"></a></td><td width="5%">'.$seq.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$seq.'"/>';
	echo '<td>&nbsp;'.$artlib.'</td><td> <input type="text" name="ref'.$seq.'" value="'.$refart.'" maxlength="35" size="15"/></td><td>'.$type1.'</td>';
	echo '<td align="right"><input type="text" align="right" name="qtcom'.$seq.'" value="'.$qtecom1.'" maxlength="15" size="15" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>';
	echo '<td> <input type="text" name="obser'.$seq.'" value="'.$note.'" maxlength="35" size="15"/></td></tr>';
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php }
?>
<tr></tr>
<?php if ($seq <10)
{
?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
 <tr>
<td width="3%"><?php echo $seq; ?></td>
<td width="7%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="17%"><input type="text" name="ajouart" value="" maxlength="100" size="25" ></td>
<td width="1%">&nbsp;</td>
<td width="8%"><span class="Libelle">R&eacute;f&eacute;rence: </span></td>
<td width="14%"><input type="text" name="ref" value="" maxlength="60" size="18" ></td>
<td width="1%">&nbsp;</td>
<td width="7%"><span class="Libelle">Type:</span></td>
<td width="7%"><select name="type">
  <option value="02">Non M&eacute;canique</option>
  <option value="01">M&eacute;canique</option>
  </select></td>
<td width="7%"><span class="Libelle">Qt&eacute; dem:</span></td>
<td width="7%">
  <input type="text" name="qte" value="" maxlength="8" size="7" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
</td>
<td width="7%"><input type="submit" name="ajouter" value="Ajouter"/>  </td>
<td width="10%"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php 
}
?>
<tr>
<td align="center"><table><tr>
<td><input type="submit" name="valider" value="Valider"/></td>
<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
<td><input type="button" name="supprimer" value="Supprimer DAM" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exe;?>);"/></td>
</tr></table></td></tr>
</table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>