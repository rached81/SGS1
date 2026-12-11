<?php //@session_start();
//require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$cod=$_GET['cod'];
$datesys=date('d/m/Y');
$dateacc=date('d/m/Y');
$dateacc1 =date("Ymd");
$datehh =date("d/m/Y H:i:s");
$reqart="select * from artsf where asfcod =".$cod;
$curart= odbc_exec($cnx,$reqart );
$artcod= odbc_result($curart,1);
$codgr= odbc_result($curart,15);
$codsgr= odbc_result($curart,16);
//$arttyp= odbc_result($curart,3);
$artdcr= odbc_result($curart,6);
$artlib= odbc_result($curart,2);
$ref =odbc_result($curart,9);
$artetat= odbc_result($curart,10);
$artud= odbc_result($curart,11);
$artnum= odbc_result($curart,3);
$artopecod= odbc_result($curart,13);
$artopeexe= odbc_result($curart,14);
$artdom= odbc_result($curart,12);
$pu= odbc_result($curart,4);
$dpu= odbc_result($curart,5);
$pump= odbc_result($curart,7);
$dpump =odbc_result($curart,8);

$selectopr="select count(*) from operation where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);

$datem=$dateacc;

{
	$selectopr1="select * from operation where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m' ";
	
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,3);
	//date de dernière mise à jour
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}



?>
<head>
<title>Fiche article </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.Style5 {
	color: #000000;
	font-size: 16px;
}
.Style7 {
	color: #000000;
	font-size: 16px;
	font-weight: bold;
}
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--

function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/fond.png">
<table width="100%"></table>
<table width="100%">
  <tr><td width="20%" height="45" align="center"><span class="Style5"><strong>Direction Gestion des Stocks</strong></span></td>
  <td align="center" width="58%"><span class="Style5"><strong>Fiche d'article : <?php echo $artcod;?></strong></span></td>
  <td width="10%"><span class="Style5"> <strong>Edit&eacute; le : </strong></span></td>
  <td width="12%"><span class="Style5"><strong><?php echo $datehh;?></strong></span></td>
</tr>
  <tr>
    <td align="center"><span class="Style5"><strong></strong></span></td>
    <td align="center" width="58%"><span class="Style5"><strong>Libell&eacute; :<?php echo $artlib;?></strong></span></td>
   
	<td colspan="2"><span class="Style5"><strong>Agent : <?php echo $_SESSION['login'];?></strong></span></td>
  </tr>
  
</table>
<table align="center" width="100%"><tr></tr></table>

<tr><td>
<table width="90%" align="center" >
<tr><td><fieldset>
<legend></legend>
</fieldset></td></tr><tr><td>&nbsp;</td></tr>
	<tr><td>
	<fieldset>
	<legend>Gestion : </legend>
	<table width="100%">
  	<tr>
  	<td width="24%"><p class="Style7"><span class="Libelle"><strong>Famille</strong> :</span>
  	  <select name="famille" disabled="disabled" />      
  	  <?php $req="select * from famille where etatcod = 1" ;
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
	$famcod =odbc_result($cur,1);
	$famdes=odbc_result($cur,2);
	$etatcod =odbc_result($cur,3);
		if ($famcod==$codgr)
		{
		echo "<option value=\"{$famcod}\" selected=\"selected\">".$famcod." - ".$famdes." </option>";
		
		}
		else
		echo "<option value=\"{$famcod}\">".$famcod." - ".$famdes."</option>";			
	}
	
	?>
  	</p>
  	  <p class="Style7">Etat :
  	    <?php $reqeta="select * from etat where etatcod=".$artetat;
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$etatcod =odbc_result($cureta,1);
		$etatlib =odbc_result($cureta,2);
		echo $etatcod." - ".$etatlib;			
	}
	?>
  	  </p></td>
  	<td width="22%"><p><strong>SousFamille</strong>:
  	  <select name="sousfam" disabled="disabled" />	          
  	  <?php $reqsgrp="select * from sousfam where etatcod=1"; 
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$cods =odbc_result($curs,1);
		$noms =odbc_result($curs,2);
		$dcrs =odbc_result($curs,3);
		echo "<option value=\"{$cods}\" selected=\"selected\">".$cods." - ".$noms." </option>";
				
	}
	echo "</td>";	
	?>
  	</p>
  	  <p>&nbsp;</p></td>
  	  <td width="33%"><p class="Libelle"><strong>Unit&eacute de distribution<strong><strong>
  	    <select name="ud" disabled="disabled"/>	      </strong></strong></strong>
  	      <?php $requd="select * from ud  ";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,3);
		echo "<option value=\"{$codud}\" selected=\"selected\">".$codud." - ".$nomud." </option>";
					
	}
	?>
  	  </p>
  	    <p class="Libelle">&nbsp;</p></td>
          <td colspan="2"><p class="Style7">Code :<strong><?php echo $artcod;?></strong> </p>
            <p class="Style7">&nbsp;</p></td>
  	<td width="1%" colspan="2"><p class="Style7">&nbsp;</p>
  	  <p class="Style7"></p></td>
  	</tr>
  	<tr>
   
  	<td>&nbsp;</td>
  	<td width="22%">&nbsp;</td>
	<td width="33%">&nbsp;</td>
  	</tr>
	</table>
	<table width="100%">
      
      <tr>
        <td width="24%"><span class="Style7">Num :</span></td>
        <td width="27%"><input type="text" value="<?php echo $artnum;?>"</td>
        <td><strong> R&eacute;f&eacute;rence : </strong></td>
        <td width="30%"><input type="text" value="<?php echo $ref; ?>"</td>
      </tr>
	  <tr><td><strong>Prix Unitaire : </strong></td>
	  <td width="30%"><input type="text" value="<?php echo $pu; ?>"></td>
	  <td><strong> Prix Unitaire Moyen Pond&eacute;r&eacute; : </strong></td>
	  <td width="30%"><input type="text" value="<?php echo $pump; ?>"></td></tr>
      <tr>
    <td height="37"><span class="Libelle"><strong>Domaine :</strong>
       <select name="dom" disabled="disabled"/>
       <?php $reqdom="select * from domaine where etatcod =1";
	$curdom= odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$domcod =odbc_result($curdom,1);
		$domnom =odbc_result($curdom,2);
		if($domcod==$domaine)
		echo "<option value=\"{$domcod}\" selected=\"selected\">".$domcod." - ".$domnom."</option>";	
		else
		echo "<option value=\"{$coddom}\">".$domcod." - ".$domnom."</option>";		
	}
	?>
        </table>
	</fieldset>
<?php //tester si il existe dans un magasin
	$reqmag11="select count(*) from artmag where  asfcod =".$artcod;
	$curmag11= odbc_exec($cnx,$reqmag11);
	$nbmag11 =odbc_result($curmag11,1);
	if($nbmag11!=0)
	{
?>
	<tr><td>
	<fieldset>
	<legend>Magasins de stockage : </legend>
	<table width="100%">
  	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from magasin where etatcod = 1 ";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =odbc_result($curm,2);
		$magtyp =odbc_result($curm,3);
		$etatcod =odbc_result($curm,4);
		$reqmag2="select count(*) from artmag where artcod =".$artcod." and magcod=".$codma ;
		$curmag2= odbc_exec($cnx,$reqm);
		
		
		{
		echo '<tr bgcolor="'.$bgcolor.'"><td>'.$codma.'</td><td>'.$nomma.'</td><td>'.$magtyp.'</td><td>'.$etatcod.' </td></tr>';
		}
	}
	?>
	
	<?php {
		echo '<tr><td>&nbsp;</td></tr>';
		}
	}
	?>
	<tr><td width="100%">
<fieldset>
<legend>Signature : </legend><br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="33%"><table width="100%"><tr>
  <td><strong>Chef du Service  </strong></td>
</tr><tr>
  <td><strong>Gestion </strong></td>
</tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></td>
  <td width="34%">&nbsp;</td>
  <td width="33%">&nbsp;</td>
</tr>
</table>
</fieldset>
</td></tr>
	</table>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>
<script language="JavaScript" type="text/JavaScript">
<!--

</script>

</html>