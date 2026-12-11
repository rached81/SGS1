<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$cod=$_REQUEST['code'];
$exebcn=$_REQUEST['exebcn'];

//$datebc=$_REQUEST['datebc'];

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
$mag=4671;
// si bcf existant 
$reqnb="select count(*) from bcfd where BCFCOD=".$cod." and BCFexe=".$exebcn;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);
//date bcf
$reqdat="select * from bcfe where BCFCOD=".$cod." and BCFexe=".$exebcn;
$curdat=odbc_exec($cnx,$reqdat);
$service=odbc_result($curdat,9);
//echo $curdat;
$datebc=odbc_result($curdat,4);
//echo $datebc;
//$aa=substr($datebc,0,4);
//$mm=substr($datebc,4,2);
//$jj=substr($datebc,6,2);
//$datebcn= $jj./.$mm./.$aa.;
//echo $datebcn;
$datefact=substr($datebc,6,2).'/'.substr($datebc,4,2).'/'.substr($datebc,0,4);
//echo $datefact;
?>
<head>
<title>Ajout Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'consul_bcfour.php';
}

function JSRetour() { 
window.location='ges_bcfour.php';
}
</script>
</head>

<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Consultation de Bon de Consommation Fourniture de bureau (BCFour) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="23%"><span class="Libelle"> Num BCN: </span></td>
    <td width="30%">

	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $datefact; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou" disabled="disabled"/>
	    
          <option value="fourni2010">fourni2010</option>
		  
        </td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv1" value="<?php echo $service;?>" disabled="disabled" size="10"/></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp" disabled="disabled"/>
	  
        <option value="4671">4671 - Bab Saadoun </option>
        </td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<?php
	if($nb>0)
	{
	?>
	
	<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>

<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="45%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Demand&eacute;e </span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; Livr&eacute;e </span></td>

</tr>
<?php
$reqdet="select * from bcfd where bcfcod=".$cod." and bcfexe=".$exebcn." order by BCFSEQ";
$curdet= odbc_exec($cnx,$reqdet);
while(odbc_fetch_row($curdet)!=NULL)
{
$artcod =odbc_result($curdet,3);
$qtedem =(int)odbc_result($curdet,5);
$artseq =odbc_result($curdet,4);
$udart =odbc_result($curdet,7);
$qteliv =(int)odbc_result($curdet,6);
$reqart="select * from art where artcod =".$artcod;
$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
$artlib = odbc_result($curart,24);
$requd="select * from UDIST where udcod=".$udart;
$curud= odbc_exec($cnx,$requd );
$n1 =odbc_result($curud,2);
$n2 =odbc_result($curud,4);
echo '<tr><td>'.$artseq.'</td><td>'.$artcod.'</td><td>'.$artlib.'</td><td>';
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
echo '</td><td>'.$qtedem.'</td><td>'.$qteliv.'</td></tr>';

}
?>
</table></fieldset></td></tr>
<?php
}
?>
	
	<tr><td align="center">
	<table>
	<tr>
	  <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>

