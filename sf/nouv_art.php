<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
?>
<head>
<title>Ajout article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Libelle {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Titre_bleu {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
.Style5 {
	font-size: 16px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #FF0000;
}
.Style6 {
	font-size: 12px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #FF0000;
}
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function JSsougroupe() { 
var famille=document.ajout.famille.value;
//alert(grp);
window.location = 'nouv_art.php?famille='+famille;
}

function JSchangesgrp() { 
var famille=document.ajout.famille.value;
var sousfam=document.ajout.sousfam.value;
//alert(sgrp);
window.location ='nouv_art.php?grp='+famille+'&sgrp='+sousfam;
}
function JSVerif() { 
var famille=document.ajout.famille.value;
var sousfam=document.ajout.sousfam.value;
//alert(sgrp);
window.location ='nouv_art.php?grp='+famille+'&sgrp='+sousfam;
}
function JSAnnuler() { 
window.location = 'nouv_art.php';
}
function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../image conception/fond.gif">
<?php function Nval($val_entree) {
switch ($val_entree) 
	{ 
	case 0: 
	return(0);
	break; 
	case 1: 
	return(2);
	break; 
	case 2: 
	return(4);
	break;
	case 3: 
	return(6);
	break;
	case 4: 
	return(8);
	break;
	case 5: 
	return(1);
	break;
	case 6: 
	return(3);
	break;
	case 7: 
	return(5);
	break;
	case 8: 
	return(7);
	break;
	default: 
	return(9);
	break; 
	} 
}



if(isset($_POST['envoyer'] ))
{
	$login =$_SESSION['login'];
	$frmcodar =$_POST['code1'];
	$frmfamcod =$_POST['famille'];
	$frmsfamcod =$_POST['sousfam'];
	$frmcodetat=$_POST['etat'];
	$frmcle=$_POST['cle'];
	$frmlib=$_POST['lib'];
	$frmnop=$_POST['nop'];
	$frmnumar=$_POST['num'];
	$frmud=$_POST['ud'];
	$nbmag1=$_POST['nbmag'];
	$frmdom=$_POST['dom'];
	$pu=$_POST['pu'];
	$pump=$_POST['pump'];
	$ref=$_POST['ref'];
	
	if (empty($frmcodar)||empty($frmfamcod)||empty($frmsfamcod)||empty($frmcodetat)||empty($frmcodtype)||empty($frmlib)||empty($frmud)||empty($frmmges))
	{
	?>
			<script language="JavaScript">
		alert("l'op&eacute;ration de l'ajout est effectu&eacute; ");
		</script>
	<?php }
	else
	{
		//creation de nouvelle operation
		$ope="insert into operation values (".$frmnop.",".$_SESSION['exe'].", '".$dateacc1."', '".$login."','a','artsf')";
		//echo $ope;
		$curop= odbc_exec($cnx,$ope);
		//$d1=0;
		$req=" insert into artsf values(". $frmcodar.",'".$frmlib."' ,".$frmnumar.",".$pu." , '".$dateacc1."', '".$dateacc1."',".$pump." , '".$dateacc1."','".$ref."',".$frmcodetat.", ".$frmud." ,".$frmdom.", ".$frmnop." , ".$_SESSION['exe'].", ".$frmfamcod.", ".$frmcodsgrp.")";
		echo $req;
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
			echo 'la requette a echou&eacute;e! <a href="nouv_art.php" class="van">essayer de nouveau</a>';
		}
		else
		
			// la cr&eacute;ation de la liste des magasins consommateurs
			
			{ 
				$chekmag="checkbox".$j;
				isset($_POST[$chekmag]) ? $mag1 = $_POST[$chekmag] : $mag1 = '0';
				if($mag1 != '0')
				{
				$reqmag1="insert into artmag values(".$frmcodar." , ".$mag1." , ".$cpt.")";
				//echo $reqmag1;
				$curmag1= odbc_exec($cnx,$reqmag1);
				$cpt+=1;
				}		
			}
		
			?>
			<script language="javascript">
			window.location = 'ges_art.php';
			</script>
		<?php }}	

?>
<form name="ajout" action="" method="post">
<table align="center" width="85%">
  <tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation d'article</p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="100%" align="center" >
<tr><td width="100%">
<fieldset>
<legend>Identit&eacute; : </legend>
<table width="100%">
   <tr>
    <td width="19%"><span class="Libelle">Famille :</span> </td>
    <td width="1%">&nbsp;</td>
    <td width="31%"><select name="famille" onChange="javascript:JSsousfam();"/>
     <option />
     <?php $numarticle=array();  
	$req="select * from famille where etatcod = 1";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$famcod =odbc_result($cur,1);
		$famdes =odbc_result($cur,2);
		
		if ($famcod == $famcod)
		{
			echo "<option value=\"{$famcod}\" selected=\"selected\">".$famcod." - ".$famdes."</option>";
		}
		else
		echo "<option value=\"{$famcod}\">".$famcod." - ".$famdes."</option>";			
	}
	?></td>    
    <td width="22%"><span class="Libelle">Sous Famille:</span></td>
    <td width="2%">&nbsp;</td>
    <td width="25%"><select name="sousfam" onChange="javascript:JSchangesousfam();"/>
    
    <option value=""/>
      <?php $reqsgrp="select * from sousfam "; 
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$sfamcod =odbc_result($curs,1);
		$sfamdes =odbc_result($curs,2);
		if($sfamcod==$sfamcod)
		echo "<option value=\"{$sfamcod}\" selected=\"selected\">".$sfamcod." - ".$sfamdes."</option>";			
		else
		echo "<option value=\"{$sfamcod}\">".$sfamcod." - ".$sfamdes."</option>";			
	}
	echo "</td>";	
	$req="select max(asfnum) from artsf";
	$exe= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($exe);
	if ( $row_Recordset1 != null ) 
	{
	$num =odbc_result($exe,1);
	}
	$num=$num+1;

	?>
	</td></tr>	

       </span>
    <tr>
    <td width="19%"><span class="Libelle">Num :</span></td>
    <td width="1%">&nbsp;</td>
    <td width="31%"><input name="num" type="text" disabled="disabled" value="<?php echo $num; ?>"/>
   <input type="hidden" name="cle" value="<?php echo $numarticle[8];?>"/>
   <input type="hidden" name="num" value="<?php echo $num;?>"/>	</td>
   <td width="22%"><span class="Libelle">Code :</span></td>
   <td width="2%">&nbsp;</td>
   <td width="25%"><input name="codart" type="text" disabled="disabled" value="<?php echo '10010003'; ?>"/>
	<input type="hidden" name="code1" value="<?php echo $code1;?>"/>	</td>
    <tr><td><span class="Libelle"> Libell&eacute; : </span></td>
	<td>&nbsp;</td>
	<td><input type="text" name="lib" size="10"></td></tr>
	<tr>
    <td width="25%"><span class="Libelle">Domaine :</span></td>
    <td width="1%"><span class="Style5"></span></td>
    <td width="31%"><select name="dom"/>
      <?php $reqdom ="select * from domaine where etatcod=1";
	$curdom = odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$domcod =odbc_result($curdom,1);
		$domnom =odbc_result($curdom,2);
		echo "<option value=\"{$domcod}\">".$domcod." - ".$domnom."</option>";		
	}
	?></td>
    <td width="22%"><span class="Libelle">Type :</span> </td>
	<td width="2%">&nbsp;</td>
	<td width="25%"><select name="type"/>
	<option value=""> </option>
	<?php $reqtyp="select * from typtva order by typtva";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
		$ttvacod =odbc_result($curtyp,1);
		$ttvalib =odbc_result($curtyp,2);
		echo "<option value=\"{$codty}\">".$ttvacod." - ".$ttvalib."</option>";			
	}
	
	?>	
	</select>	</td></tr>
	<tr>
	  <td><span class="Libelle">R&eacute;f&eacute;rence : </span></td>
	  <td>&nbsp;</td>
	  <td><option value="">
	    <input type="text" name="ref" size="10">
</option></td>
	<td><span class="Libelle">Date de cr&eacute;ation :</span> </td>
	<td>&nbsp;</td>
    <td width="168"><input type="text" name="dcr" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"></td>
	</tr>
	<tr>	</tr>
<?php {
  ?>
  <?php }
  ?>
  </table>
</fieldset></td></tr>
  <tr><td height="110">
  <fieldset>
<legend>Gestion : </legend>
<table width="100%">
    <tr>
      <td width="204"><span class="Libelle">Etat :</span></td>
     
      <td colspan="2"><select name="etat"/>
      
          <option value=""> </option>
          <?php $reqeta="select * from etat";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$etatcod =odbc_result($cureta,1);
		$etatlib =odbc_result($cureta,2);
		echo "<option value=\"{$etatcod}\">".$etatcod." - ".$etatlib."</option>";			
	}
	?>      </td>
      <td width="192"><span class="Libelle">Unit&eacute; de distribution :</span></td>
    
      <td><select name="ud"/>
      
      <option></option>
          <?php $requd="select * from ud ";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$udcod=odbc_result($curud,1);
		$uddes=odbc_result($curud,2);
		$udlib =odbc_result($curud,4);
		$uddim =odbc_result($curud,5);
		
		echo "<option value=\"{$udcod}\">".$udcod." - ".$uddes."</option>";			
	}
	$reqopr="select max(opecod) from operation where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"nop\" value=\"{$codop }\"/>";
	?>      </td>
    
    </tr>
	<tr><td><span class="Libelle">Prix unitaire :</span> </td>
    <td width="163"><input name="pu" type="text" value="" maxlength="3" size="10" /></td>
	<td width="1">&nbsp;</td>

	<tr><td><span class="Libelle">Prix unitaire à moyen pond&eacute;r&eacute;:</span> </td>
    <td width="163"><input name="pump" type="text" value="" maxlength="3" size="10" /></td>
	<td>&nbsp;</td>

  </table>
  </fieldset></td></tr>
   <tr><td width="100%">
  
  <fieldset>
<legend>Magasins de stockage : </legend>
<table width="70%" align="center">
<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from magasin where etatcod = 1";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$magcod =odbc_result($curm,1);
		$maglib =odbc_result($curm,2);
		$checkbox="checkbox".$m;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
  		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$magcod.'" id="'.$checkbox.'" checked="checked"/></td>';
		echo '<td>'.$magcod.'</td>';
		echo '<td>'.$maglib.'</td></tr>';
		$m+=1;				
	}
	$nbmag=$m-1;
?>
<input type="hidden" name="nbmag" value="<?php echo $nbmag;?>"/>
 </table></fieldset></td></tr> 
</table>

<table align="center">
  <tr><td><table align="center">
<tr>
  <td><input type="submit" name="envoyer" value="Envoyer" onClick="javascript:JSVerif();"/></td> <td>&nbsp;</td>
  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td> <td>&nbsp;</td>
   <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
</tr>
</table></td></tr></table>
</td></tr></table>
	</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
</html>