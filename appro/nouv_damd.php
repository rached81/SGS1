<?php


 
require("../verif1.php");
 
require("../menu1.php");

require("../timer.php");

include("../connect.php");
 


$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedam=$_REQUEST['exedam'];
$code=$_REQUEST['code'];

$req="select * from dame where damexe = ".$exedam." and damcod=".$code;
$curdam= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdam);
if ( $row_Recordset1 != null ) 
{
$coddam =odbc_result($curdam,1);
$exedam =odbc_result($curdam,2);
$tachcod =odbc_result($curdam,3);
$etbcod =odbc_result($curdam,4);
//$joucod =odbc_result($curdam,5);
$damdate =odbc_result($curdam,7);

$urgent =odbc_result($curdam,8);
$srvutil =odbc_result($curdam,9);
$mag =odbc_result($curdam,10);
//$exo =odbc_result($curdam,12);
$a=substr($damdate,0,4);
$m=substr($damdate,4,2);
$j=substr($damdate,6,2);
}
 
?>
<head>
<title>DAM detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>

<script language="JavaScript" type="text/JavaScript" src="../scripts/control.js"></script>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exedam.value; 
window.location = 'nouv_damd.php?code='+cod+'&exedam='+exe;
}

function JSRetour() {
window.location='ges_dam.php';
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
  alert('Suppression annulée !');
 }
}
function SupprimerArt(code,exe,art,act)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DAM ?');
 if(resultat==1)
 {
  window.location='supp_dam_art.php?code='+code+'&exedam='+exe+'&art='+art+'&act=1';
 }
 else
 {
  alert('Suppression annulee !');
 }
}
</script>
</head>
<body background="../images/sigle.gif">
<?php if(isset($_POST['ajouter']))
{
   
//$ajouart=htmlentities($_POST['ajouart']);
$ajouart=$_POST['ajouart'];
$ajouseq=$_POST['ajouseq'];
$ref=$_POST['ref'];
$qte=$_POST['qte'];
$typ=$_POST['type'];
$ud=$_POST['ud'];
$s_note=$_POST['s_note'];
if(empty($_POST['qte'])) $qte=1;

if (empty($ajouart))
{
?>
		<script language="JavaScript">
			alert("Veuillez verifier les donnees ");
		</script>
<?php }
else
{ 
	//article déjas saisie :
   $reqselect="select * from damd where damexe = ".$exedam." and damcod=".$code." and artlib like '%".$ajouart."%'";
   $curselect= odbc_exec($cnx,$reqselect);
   $row_Recordselect = odbc_fetch_row($curselect);
	if ( $row_Recordselect != null ) 
	{	
		?>
			<script language="javascript">
				alert ('Article deja  saisi');
			</script>
		<?php }
	else
	{
            
///+++++++++++++++
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
        $ajouart = trim($ajouart);
///+++++++++++++++
     
		$req3="insert into damd values( ".$code." , ".$exedam." , '".$ajouart."' , ".$ajouseq." , ".$qte." , '".$ref."',0, '".$s_note."' , 1,".$typ.", ".$ud.")";
	 	
                
		$cur3= odbc_exec($cnx,$req3);
               
	}
}
}

$reqnbr='select count(*) from damd where damexe = '.$exedam.' and damcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php  if ($urgent==0) echo "<p>Detail de Demande d'Achat de Materiel</p>"; 
  else echo "<p>Detail de Demande d'Achat de Materiel Urgente</p>";?> 
  </div></td>
</tr>
</table>
<br>
<table width="80%" align="center"><tr><td>
<fieldset><legend>Ent&ecirc;te : </legend>
<table width="100%">	
  <tr>
    <td width="24%"><span class="Libelle"> Num DAM : </span></td>
    <td width="27%">
	<input type="text" name="code1" value="<?php echo $coddam;?>" disabled="disabled" size="10"/>	</td><td width="4%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $coddam;?>"/>
  	<input type="hidden" name="exedam" value="<?php echo $exedam;?>"/>
	<td width="26%"><span class="Libelle">Exercice : </span></td>
	<td width="19%"><input type="text" value="<?php echo $exedam?>" name="exe1" disabled="disabled" size="10"/>
	  <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type DAM:</span></td>
	<td><select name="typdap1" disabled="disabled"/>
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
	<td><span class="Libelle">Date :</span></td>
	<td><input type="text" name="dateapp1" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Magasin r&eacute;ception:</span></td>
	<td>
	<select name="mag" disabled="disabled"/>
	<option value="" selected="selected"><?php echo $mag;?></option>
	</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service demandeur:</span></td>
	  <td><select name="srvutil" disabled="disabled"/>
          <option value="<?php echo $srvutil;?>"><?php echo $srvutil;?></option>
      </td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
	</tr>
	</table>
	</fieldset>
	</td>
	<tr>
	    <tr>
	      </table>
</td>
</tr></table>
<table width="100%" align="center">
<div id="msg_error" align="center"></div>
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;
if ($nb > 0)
{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
<td width="2%">&nbsp;</td>
<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="30%" align="center"><span class="Libelle"> Article</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rences / caracteristiques </span></td>
<td width="15%" align="center"><span class="Libelle">Type</span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; command&eacute;e </span></td>
<td width="20%" align="center"><span class="Libelle"> Observation</span></td>
</tr>
<?php $req2='select * from damd where damexe = '.$exedam.' and damcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	$artlib = odbc_result($cur2,3);
	//$udart = odbc_result($cur2,7);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,6);
	$note= odbc_result($cur2,8);
	$type= odbc_result($cur2,10);
	if($type==01) $type1='G.E.S';
	else
	 $type1='G.A.G';
	 
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$exedam.','.$seqart.',1)"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td>'.$artlib.'</td><td>&nbsp;'.$refart.'</td><td>'.$type1.'</td>';
	echo '<input type="hidden" name="artlib'.$seq.'" value="'.$artlib.'"/>';
	echo '<td align="right">'.$qtecom1.'</td>';	
echo '<td width="8%">&nbsp;'.$note.'</td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php }
?>
<tr></tr>
<?php if ($seq <33)//13
{
?>
<tr><td><fieldset><legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
<tr align="center">
<td width="3%" rowspan="2"><?php echo $seq; ?><input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/></td>
	<td><span class="Libelle"> Article: </span></td>
	<td><span class="Libelle">R&eacute;f&eacute;rence: </span></td>
	<td><span class="Libelle">Type:</span></td>
	<td><span class="Libelle">Qt&eacute; dem:</span></td>
	<td><span class="Libelle">U.D</span></td>
	<td width="3%"><span class="Libelle">OBS</span></td>
<td rowspan="2"><input type="submit" name="ajouter" value="Ajouter"/></td>
<td rowspan="2"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
<tr align="center">
<td><input type="text" name="ajouart" value="" maxlength="80" size="60" onBlur="Javascript:JSTest_text(this)"></td>
<td><input type="text" name="ref" value="" maxlength="60" size="20"  onBlur="Javascript:JSTest_text(this)"></td>
<td><select name="type">
  <option value="01">G.E.S</option>
  <option value="02">G.A.G</option>
  </select></td>
<td>
  <input type="text" name="qte" value="" maxlength="8" size="7" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td>
 <select name="ud"/>
      <?php $requd="select * from UDIST order by udcod";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,2);
		$n1 =odbc_result($curud,4);
		//$n2=odbc_result($curud,2);
		echo "<option value=\"{$codud}\">".$nomud." - ".$n1."</option>";			
	}?></td>
<td><input type="text" name="s_note" value="" maxlength="40" size="20"  onBlur="Javascript:JSTest_text(this)"></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php 
}
?>
<tr>
<td align="center"><table><tr>
<td><input type="button" name="annuler" value="Valider" onClick="Javascript:JSRetour();"/></td>
<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="supprimer" value="Supprimer DAM" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exedam;?>);"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
</tr></table></td></tr>
<tr>
  <td align="center">&nbsp;</td>
</tr>
</table>
</form>
	<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>