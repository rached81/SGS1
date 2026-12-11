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

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
// si bcf existant 
$reqnb="select count(*) from bcnd where BCnCOD=".$cod." and BCnexe=".$exebcn;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);


/////
$req="select * from bcne where bCnCOD=".$cod." and BCnexe=".$exebcn;
$curreq=odbc_exec($cnx,$req);
$mag=odbc_result($curreq,3);
$datecr=substr(odbc_result($curreq,4),6,2).'/'.substr(odbc_result($curreq,4),4,2).'/'.substr(odbc_result($curreq,4),0,4);

?>
<head>
<title>consult Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
window.location = 'consul_bcn.php';
}

function JSRetour() { 
window.location='ges_bcn.php';
}
</script>
</head>

<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Consultation de Bon de Consommation Normale (BCN) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="90%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="23%"><span class="Libelle"> Num BCN: </span></td>
    <td width="30%">

	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $datecr; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou" disabled="disabled"/>
	    
           <option value="CONS-01-10">CONS-01-10 </option>
		  
        </td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv1" value="<?php echo $srv;?>" disabled="disabled" size="10"/></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp" disabled="disabled"/>
	  
        <option value="<?php echo $mag;?>"><?php echo $mag;?></option>
        </td>
	</tr>
	</table>
	</fieldset>
	</td><td><table>
	<tr>
	<?php if($nb>0)
	{
	?>
    <td align="center"><a href="edite_bcn.php?code=<?php echo $cod;?>&exebcn=<?php echo $exebcn;?>" target="_blank">Imprimer</a></td>
    <?php }
	else
	{
	?>
    <td align="center">Imprimer</td>
    <?php }
	?>
  <tr>
    <?php if($nb>0)
	{
	?>
    <td align="center"><a href="edite_bcn.php?code=<?php echo $cod;?>&exebcn=<?php echo $exebcn;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
    <?php }
	else
	{
	?>
    <td align="center"><img src="../images/imprimante.gif" height="15"/></td>
    <?php }
	?>
	</tr></tr></table></td></tr>
	
	
	<?php
	if($nb>0)
	{
	//
	?>
	
	<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>

<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="25%" align="center"><span class="Libelle"> R&eacute;ference</span></td>
<td width="35%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Dem </span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; Liv </span></td>
<td width="12%" align="center"><span class="Libelle">Affectation Analytique </span></td>

</tr>
<?php
$const=array();
$reqdet="select * from bcnd where bcncod=".$cod." and bcnexe=".$exebcn." order by BCnSEQ";
$curdet= odbc_exec($cnx,$reqdet);
while(odbc_fetch_row($curdet)!=NULL)
{
	$artcod = odbc_result($curdet,3);
	$udart = odbc_result($curdet,7);
	$qtedem = odbc_result($curdet,5);
	$qtedem1=$qtedem;
	
	$qteliv= odbc_result($curdet,6);
	$qteliv1= $qteliv;
	
	$seqart = odbc_result($curdet,4);
	$refart= odbc_result($curdet,11);
	$affcod= odbc_result($curdet,8);
	$affnum= odbc_result($curdet,9);
		//$refart= odbc_result($cur2,8);
	$reqart='';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
	$row_Recordsetart = odbc_fetch_row($curart);
	$artlib = odbc_result($curart,24);
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//echo $const[1][1];
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =trim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
			
$requd="select * from UDIST where udcod=".$udart;
$curud= odbc_exec($cnx,$requd );
$n1 =odbc_result($curud,2);
$n2 =odbc_result($curud,4);
echo '<tr><td>'.$seqart.'</td><td>'.$artcod.'</td>';
echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';;
	}
	
	
	echo '</table></td><td>'.$artlib.'</td><td>';
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
echo '</td><td>'.$qtedem.'</td><td>&nbsp;'.$qteliv.'</td><td>'.$affcod.' '.$affnum.'</td></tr>';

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
</form>
	<table align="center">
		<tr>
		<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>

