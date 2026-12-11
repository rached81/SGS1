<?php //@session_start();
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$datehh =date("d/m/Y H:i:s");
$cod=$_REQUEST['cod'];
$req="select * from frs where frscod =".$cod; 
$cur= odbc_exec($cnx,$req );
while (odbc_fetch_row($cur))     
{
	$nom =odbc_result($cur,2);
	$adrs =odbc_result($cur,3);
	$cpost =odbc_result($cur,4);
	$tel =odbc_result($cur,5);
	$fax =odbc_result($cur,6);
	$cont =odbc_result($cur,7);
	$ger =odbc_result($cur,8);
	$etat =odbc_result($cur,9);
	$opecod =odbc_result($cur,10);
	$opeexe =odbc_result($cur,11);
	$type =odbc_result($cur,12);
	$idfsnt =odbc_result($cur,13);
	$cle =odbc_result($cur,14);
	$tva =odbc_result($cur,15);
	$categ =odbc_result($cur,16);
	$numetab =odbc_result($cur,17);
	$email =odbc_result($cur,18);
	$pays =odbc_result($cur,19);
}

?>
<head>
<title>Edition fiche fournisseur</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
function JSRetour() { 
window.location = 'ges_frs.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<!--<form name="maj" action="" method="post">-->
<table width="98%">
 <tr>
   <td align="center" width="33%"><span class="Style5"><strong>Direction Des Achats &amp; March&eacute;s </strong></span></td>
  <td rowspan="3" align="center" width="38%"><span class="Style5"><strong>Fiche fournisseur</strong></span></td>
  <td width="15%"><span class="Style5"> <strong>Edit&eacute; le : </strong></span></td>
  <td width="14%"><span class="Style5"><strong><?php echo $datehh;?></strong></span></td>
 </tr>
 <tr>
   <td align="center"><span class="Style5"><strong>Division Des Achats </strong></span></td>
    <td colspan="2"><span class="Style5"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
 </tr>
 <tr>
   <td align="center"><span class="Style5"><strong>Service Des Achats locaux </strong></span></td>
    <td colspan="2">&nbsp;</td>
 </tr>
</table>

<p>&nbsp;</p>

<table align="center" width="90%">
<tr><td>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
<fieldset>
<legend>Identit&eacute; : </legend>
	<table width="100%">
    <tr>
    <td width="15%"><span class="noir_16_b">Code : </span></td>
    <td width="22%"><?php echo $cod;?></td>
	<!--<input type="hidden" name="codfrs" value="<?php echo $cod;?>"/>-->
    <td width="30%"><span class="noir_16_b">Raison sociale  : </span></td>
    <td width="33%"><?php echo $nom;?></td>
    </tr>
    <tr>
      <td width="15%"><span class="noir_16_b">Matricule fiscale </span></td>
    <td colspan="3"><table width="100%" border="1">
      <tr>
        <td width="27%"> Identifiant : <?php echo $idfsnt;?></td>
      <td width="10%"> Cl&eacute; : <?php echo $cle;?></td>
      <td width="11%">TVA : <?php echo $tva;?></td>
      <td width="19%">Cat&eacute;gorie : <?php echo $categ;?></td>
      <td width="33%">Num &eacute;tablissement : <?php echo $numetab;?></td>
      </tr></table></td>
	</tr>
    <tr>
      <td><span class="noir_16_b">Adresse : </span></td>
      <td><?php echo $adrs;?></td>
      <td><span class="noir_16_b">Code postale: </span></td>
      <td><?php echo $cpost;?></td>
    </tr>
    <tr>
      <td><span class="noir_16_b">T&eacute;l&eacute;phone : </span></td>
      <td><?php echo $tel;?></td>
    <td><span class="noir_16_b">Fax :</span></td>
	<td><?php echo $fax;?></td>
    </tr>
    <tr>
      <td><span class="noir_16_b">Contact</span></td>
      <td><?php echo $cont;?></td>
      <td><span class="noir_16_b">G&eacute;rant :</span></td>
      <td><?php echo $ger;?></td>
    </tr>
    <tr>
      <td><span class="noir_16_b">Etat :</span></td>
      <td>
          <?php $reqeta="select * from ETAT where etatcod=".$etat;
	$cureta= odbc_exec($cnx,$reqeta );
	$codet =odbc_result($cureta,1);
	$nomet =odbc_result($cureta,2);
	echo $codet." - ".$nomet;			
	
	?>      </td>
      <td><span class="noir_16_b">Type :</span></td>
      <td>
      
    <?php $reqtyp="select * from typachat where tachacod=".$type;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$codtyp =odbc_result($curtyp,1);
	$nomtyp =odbc_result($curtyp,2);
	echo $codtyp." - ".$nomtyp;			
	
	?>      </td></tr>
    <tr>
      <td><span class="noir_16_b">Email :</span></td>
      <td><?php echo $email;?></td>
      <td><span class="noir_16_b">Pays :</span></td>
      <td><?php echo $pays;?></td>
    </tr>
	</table>
</fieldset></td></tr>
<tr><td>&nbsp;</td></tr>
<?php 
	$reqdom12="select count(*) from frsdom where frsdom.frscod =".$cod; 
	$curdom12= odbc_exec($cnx,$reqdom12);
	$nbdom12 =odbc_result($curdom12,1);

?>
	<tr><td>
	<fieldset>
	<legend>Domaines : </legend>
	<table width="100%">
	<tr><!--<td></td>--><td><span class="noir_16_b">Code</span></td><td><span class="noir_16_b">Nom</span></td></tr>
	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                   
	$bgcolor = $back_color2;
	$dd=1;
	$reqdom1="select * from domaine where etatcod =1"; 
	$curdom1= odbc_exec($cnx,$reqdom1);
	while (odbc_fetch_row($curdom1))     
	{
		$coddom =odbc_result($curdom1,1);
		$nomdom =odbc_result($curdom1,2);
		$reqdom2="select count(*) from frsdom where domcod=".$coddom." and frsdom.frscod =".$cod; 
		$curdom2= odbc_exec($cnx,$reqdom2);
		$nbdom =odbc_result($curdom2,1);
		//$checkbox="checkbox".$dd;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		if ($nbdom!=0)
  		//echo '<td><input type=checkbox name="'.$checkbox.'" disabled="disabled" value="'.$coddom.'" id="'.$checkbox.'" /></td>';
		//else
		//echo '<td><input type=checkbox name="'.$checkbox.'" disabled="disabled" value="'.$coddom.'" id="'.$checkbox.'" checked="checked"/></td>';
		{
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td>'.$coddom.'</td>';
		echo '<td>'.$nomdom.'</td></tr>';
		//$dd+=1;
		}
	}
//	$nbtot=$dd-1;
	?>
	<!--<input type="hidden" name="nbtot" value="<?php echo $nbtot;?>"/>-->
	</table></fieldset>
	</td></tr>
	<tr> <td><!--<table align="center">
    <tr><td><table align="center">
          <tr>
           <td rowspan="2"><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
           <td><a href="#" target="_blank">Imprimer</a></td>
          </tr>
          <tr><td align="center"><a href="#" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td></tr>
      </table></td>
    </tr>
  </table>--></td>
</tr>
</table>
</td></tr></table>
<!--</form>--></body>
<script language="JavaScript" type="text/JavaScript">
window.print();
</script>
</html>