<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exe1=$_SESSION['exe'];
$exe2=$_SESSION['exe']-1;
$exe3=$_SESSION['exe']-2;
$execont=$_REQUEST['execont'];
$code=$_REQUEST['code'];
$datecont=$_REQUEST['datecont'];
$req="select * from conte where contexe = ".$execont." and contcod=".$code." and CONTDATC='".$datecont."'";
$curcont= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curcont);
if ( $row_Recordset1 != null ) 
{
	
$codcont =odbc_result($curcont,1);
$execont =odbc_result($curcont,2);
$libcont =odbc_result($curcont,3);
$datec =substr(odbc_result($curcont,8),6,2).'/'.substr(odbc_result($curcont,8),4,2).'/'.substr(odbc_result($curcont,8),0,4);
$etbcod =odbc_result($curcont,4);
$opecod =odbc_result($curcont,5);
$opeexe =odbc_result($curcont,6);
$frscod =odbc_result($curcont,9);
$nat =odbc_result($curcont,10);
$duree =odbc_result($curcont,11);
$datedebut =substr(odbc_result($curcont,12),6,2).'/'.substr(odbc_result($curcont,12),4,2).'/'.substr(odbc_result($curcont,12),0,4);
$datefin =substr(odbc_result($curcont,13),6,2).'/'.substr(odbc_result($curcont,13),4,2).'/'.substr(odbc_result($curcont,13),0,4);
$nbart=odbc_result($curcont,14);
if($nat==01)
$natlib='Cadre 20% Montant';
else if($nat==02)
$natlib='Cadre 20% Quantit&eacute;';
else
$natlib='Min - Max';
$reqtt="select * from contval where contexe = ".$execont." and contcod=".$code." and CONTDATC='".$datecont."' order by CONTNUM ";
$curtt= odbc_exec($cnx,$reqtt);
$i=1;
$val=array();
while (odbc_fetch_row($curtt))
{
	$val[1][$i] = odbc_result($curtt,5);
	$val[2][$i] = odbc_result($curtt,6);
	$i=$i+1;
}

}
//$cod=$cod+1;

?>
<head>
<title>MAJ cont </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
<!--



function JSRetour() {
window.location='ges_cont.php';
}

function SupprimerArt(code,exe,datec,art,nbrannee)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la cont ?');
 if(resultat==1)
 {
  window.location='supp_cont_art1.php?code='+code+'&execont='+exe+'&datecont='+datec+'&art='+art+'&nbrannee='+nbrannee;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
var datec=document.maj.datecont.value; 
window.location = 'maj_cont.php?code='+cod+'&execont='+exe+'&datecont='+datec;
}

</script>
</head>
<body  background="../images/sigle.gif">
<?php 
if(isset($_POST['ajouter']))
{
	$ajoucod=$_POST['ajoucod'];
	$ajouseq=$_POST['ajouseq'];
	$duree=$_POST['duree'];

	if (empty($ajoucod))
	{
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php
	}
	else
	{
	//article d&eacute;jas saisie :
   $reqselect="select * from contd where contexe = ".$execont." and contcod=".$code." and CONTDATC='".$datecont."' and artcod=".$ajoucod;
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
		$reqexi="select count(*) from art where artcod=".$ajoucod." and etatcod = 1";
		$curexi= odbc_exec($cnx,$reqexi);
		$nbexi=odbc_result($curexi,1);
		if($nbexi==0)
		{
		?>
		<script language="javascript">
		alert ('Code article invalide');
		</script>
		<?php
		}
		else
		{
			//reference du constructeur
			$reqref="select ref from refart where artcod =".$ajoucod." and construct=1";
			$curref= odbc_exec($cnx,$reqref );
			$row_Recordsetref = odbc_fetch_row($curref);
			if ( $row_Recordsetref != null ) 
			{
				$ref =odbc_result($curref,1);
			}
			$reqajoua="select * from art where artcod =".$ajoucod." and etatcod = 1";
			$curajou= odbc_exec($cnx,$reqajoua);
			$row_Recordsetajou = odbc_fetch_row($curajou);
			if ( $row_Recordsetajou != null ) 
			{	
				$artdl= odbc_result($curajou,11);
				$artds= odbc_result($curajou,12);
				$artss= odbc_result($curajou,5);
				$artud= odbc_result($curajou,6);
				
			}
			
			// boucler sur la duree des annes
			for($j=1;$j<=$duree; $j++)	
			{
				// recuperation qte, puht, puttc, ptttc !!!
//--
if($nat==03)
{	$ajoumin1=$_POST['ajouqtemin1'];}
else
{	$ajoumin1=$_POST['ajouqtemax1'];}

				$ajoumax1=$_POST['ajouqtemax1'];
				$ajoupuht1=$_POST['ajoupuht1'];
				$ajouputtc1=$_POST['ajouputtc1'];
				$ajouptttc1=$_POST['ajouptttc1'];

//------
				$req3="insert into contd values( ".$code." , ".$execont." ,".$datecont.",".$j.",".$ajoucod." , ".$ajouseq." , ".$ajoumax1." , ".$ajoumin1." , ".$ajoupuht1." , ".$ajouputtc1." , ".$ajouptttc1." , ".$artud.",'".$ref."',0,' ', 1)";
//				echo $req3;	
				$cur3= odbc_exec($cnx,$req3);
}
			
			}
		}
	}
}

// validation  !!
//**********************************************************************************
if(isset($_POST['valider']))
{

}
//**********************************************************************************

$reqnbr='select count(distinct(artcod)) from contd where contexe = '.$execont.' and contcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise &agrave; jour  de Contr&acirc;t</p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="80%" align="center"><tr><td rowspan="4">
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="99%" align="center">
  <tr>
    <td width="20%"><span class="Libelle"> Num Contr&acirc;t: </span></td>
    <td width="20%"><input type="text" name="code" value="<?php echo $code;?>"  size="10" disabled="disabled"/>
    </td>
    <td width="4%">&nbsp;</td>
    <td width="14%"><span class="Libelle">Du :</span> </td>
    <td width="42%"><input type="text" name="d" size="10" value="<?php echo $datec;?>" disabled="disabled"/>
      </td>
  </tr>
  <tr>
    <td><span class="Libelle"> Date debut : </span> </td>
    <td><input type="text" name="d2"  value="<?php echo $datedebut;?>" size="10" disabled="disabled"/>
      </td>
    <td width="4%">&nbsp;</td>
    <td><span class="Libelle"> Date fin : </span> </td>
    <td><input type="text" name="d3"  value="<?php echo $datefin;?>" size="10" disabled="disabled"/>
      <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d3','calendrier','width=350,height=160,scrollbars=0').focus();"></a></td>
  <tr>
    <td><span class="Libelle">Nature Contr&acirc;t:</span></td>
    <td><select name="natcont" disabled="disabled"/>
    <option value="<?php echo $nat;?>" selected="selected"><?php echo $nat." - ".$natlib;?></option>
    </td>
    <td>&nbsp;</td>
    <td><span class="Libelle">Exercice :</span></td>
    <td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/>
        <input type="hidden" name="execont" value="<?php echo $execont;?>"/>
    </td>
  </tr>
  <tr>
    <td><span class="Libelle">Dur&eacute;:</span></td>
    <td>
        <select name="dure" disabled="disabled"/>
    <option value="<?php echo $duree;?>" selected="selected"><?php echo $duree;?> Ann&eacute;es</option>
               
    </td>
    <td>&nbsp;<input type="hidden" name="duree" value="<?php echo $duree;?>"></td>
    <td><span class="Libelle">Nombre total des articles  :</span></td>
    <td><input type="text" name="nbart" size="6" value="<?php echo $nbart;?>" disabled="disabled"/>
    </td>
  </tr>
  <tr>
    <td><span class="Libelle">Libell&eacute; : </span></td>
    <td colspan="4" ><input type="text" name="libelle" value="<?php echo $libcont;?>" size="60"  disabled="disabled"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Fournisseur:</span></td>
    <td colspan="4"><select name="frs" disabled="disabled"/>
    
    <?php $reqfrs="select * from frs where FRScod=".$frscod;
	$curfrs= odbc_exec($cnx,$reqfrs);
	$codfrs =odbc_result($curfrs,1);
	$libfrs =substr(odbc_result($curfrs,2),0,25);
	echo"<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$libfrs." </option>";
	?></td>
  </tr>
  <tr>
    <td colspan="5"><table width="100%" border="1" cellpadding="1">
      <tr>
        <td colspan="5" align="center"><span class="Libelle">Valeur total TTC:</span></td>
      </tr>
      <?php 
		for($cp=1;$cp<=$duree;$cp++)
	{
	?>
      <tr>
        <td colspan="3" width="25%"><span class="Libelle"><?php echo $cp;?>&egrave;re Ann&eacute;e </span></td>
        <td width="25%"><span class="Libelle">Min : <?php echo number_format($val[2][$cp],3,'.',' ');?></span></td>
        <td width="25%"><span class="Libelle">Max :	<?php echo number_format($val[1][$cp],3,'.',' ');?></span></td>
      </tr>
      <?php 
	}
	?>
    </table></td>
  </tr>
</table>
</fieldset>
	</td>
	<td>&nbsp;</td>
	<tr>
	<?php if($nb>0)
	{
	?>
	  <td align="center"><a href="edite_cont.php?code=<?php echo $code;?>&execont=<?php echo $execont;?>&datecont=<?php echo $datecont;?>" target="_blank">Imprimer</a></td>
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
	   <td align="center"><a href="edite_cont.php?code=<?php echo $code;?>&execont=<?php echo $execont;?>&datecont=<?php echo $datecont;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
	<?php }
	else
	{
	?> 
	 <td align="center"><img src="../images/imprimante.gif" height="15"/></td>
	<?php }
	?> 
	   
	    <tr>
	      <td>&nbsp;</td>
	      <tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="100%" align="center">
<?php $seq=1;
$nbpage= 1;
$totpages = ($nb-($nb%13))/13 +1;
$tabart=array();
if ($nb > 0)
{
	$cpart=1;
	$req1="select distinct(artcod),artseq from contd where contexe = ".$execont." and contcod=".$code." and CONTDATC ='".$datecont."' order by artseq ";
	$cur1=odbc_exec($cnx,$req1);
	while (odbc_fetch_row($cur1))
	{
	$tabart[$cpart] = odbc_result($cur1,1);
	$cpart=$cpart+1;
	}
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>

<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="2%" rowspan="2">&nbsp;</td>
<td width="4%" rowspan="2"><span class="Libelle"> N&deg;</span></td> 
<td width="8%" rowspan="2" align="center"><span class="Libelle"> Code</span></td>
<td width="18%" rowspan="2" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="34%" rowspan="2" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
<?php 
for($i=1;$i<=$duree;$i++)
{
	if($nat==3)
	{
	?>
	<td colspan="5" align="center"><span class="Libelle"> <?php echo $i;?> ere Ann&eacute;e</span></td>
	<?php 
	}
	else
	{
	?>
	<td colspan="4" align="center"><span class="Libelle"> <?php echo $i;?> ere Ann&eacute;e</span></td>
	<?php 
	}
}
?>
</tr>
<tr><?php 
for($i=1;$i<=$duree;$i++)
{
?>

<?php 
	if($nat==3)
	{
?>
  <td width="4%" align="center"><span class="Libelle">Qt&eacute; Min</span></td>
  <td width="4%" align="center"><span class="Libelle">Qt&eacute; Max</span></td>
  <?php 
  	}
	else
	{  
	  ?>
	  <td width="4%" align="center"><span class="Libelle">Qt&eacute;</span></td>
	  <?php 
	 }
 ?>
  <td width="7%" align="center"><span class="Libelle">P.U.H.T</span></td>
  <td width="7%" align="center"><span class="Libelle">P.U TTC</span></td>
  <td width="7%" align="center"><span class="Libelle">P.Total TTC</span></td>

<?php 
}
?></tr>
<?php 
 echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;
for($cpt=1; $cpt<=$nb; $cpt++)
{

	$reqart="select * from art where artcod =".$tabart[$cpt];
	$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artdl= odbc_result($curart,11);
		$artds= odbc_result($curart,12);
		$artss= odbc_result($curart,5);
		$artsa= odbc_result($curart,4);
		$artud= odbc_result($curart,6);
		
	}
	
	$update="update contd set artseq =".$seq." where contexe = ".$execont." and contcod=".$code." and CONTDATC ='".$datecont."' and artcod =".$tabart[$cpt];
	$curupdate= odbc_exec($cnx,$update );
	//liste de references de l article 
	$const=array();
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$tabart[$cpt]." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = ltrim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//echo $const[1][1];
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$tabart[$cpt]." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =ltrim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$execont.','.$datecont.','.$tabart[$cpt].','.$duree.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$tabart[$cpt].'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$tabart[$cpt].'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>';
//		echo '<input type="text" name="ref-'.$seq.'-'.$i.'" value="'.$const[$i][2].'" maxlength="40" size="10"/>';
		echo  $const[$i][2];
		echo '<input type="hidden" name="const-'.$seq.'-'.$i.'" value="'.$const[$i][3].'" />';
		echo '</td></tr>';
	}
	
	echo '</table></td><td>'.$artlib.'</td>';//<td>'.$artud.'</td>
	
//-------	
	$requd="select * from UDIST where udcod=".$artud;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,7);
		$n1 =odbc_result($curud,2);
		$n2 =odbc_result($curud,4);
		if ($artud==01) echo '<td>'.$n1.'</td>';
		else echo '<td>'.$n1.'-'.$n2.'</td>';
	}
//----------
	
$req2="select * from contd where contexe = ".$execont." and contcod=".$code." and CONTDATC ='".$datecont."' and artcod=".$tabart[$cpt]." order by EXENUM";
$cur2= odbc_exec($cnx,$req2);
//echo $req2;

while (odbc_fetch_row($cur2))
{
	$exenum = odbc_result($cur2,4);
	$udart = odbc_result($cur2,12);
	$qtemax = odbc_result($cur2,7);
	$qtemax1=(int) ($qtemax);
	$qtemin = odbc_result($cur2,8);
	$qtemin1=(int) ($qtemin);
	
	$seqart = odbc_result($cur2,6);
	
	$puht= odbc_result($cur2,9);
	$puttc= odbc_result($cur2,10);
	$ptttc= odbc_result($cur2,11);	
	//$refart= odbc_result($cur2,8);
	$refart=odbc_result($cur2,13);
	
	
	//$name="codart".$seq;
	
//-----------	
/*	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,7);
		$n1 =odbc_result($curud,2);
		$n2 =odbc_result($curud,4);
		if ($udart==01) echo '<td>'.$n1.'</td>';
		else echo '<td>'.$n1.'-'.$n2.'</td>';
	}*/
//------------
	if ($nat==3)
	{
	echo '<td align="right">'.$qtemin1.'</td>';
	echo '<td align="right">'.$qtemax1.'</td>';
	}
	else
	{
	echo '<td align="right">'.$qtemax1.'</td>';
	}
	
	echo '<td align="right">'.number_format($puht,3,'.',' ').'</td>';
	echo '<td align="right">'.number_format($puttc,3,'.',' ').'</td>';
	echo '<td align="right">'.number_format($ptttc,3,'.',' ').'</td>';
}

	echo '</tr>';
	$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php
}

if ($nb<$nbart) 
{

?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="5%" rowspan="2"><?php echo $seq; ?></td>
<td width="20%" align="center"><span class="Libelle"> Article </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<?php
for($num=1;$num<=$duree;$num++)
{
	if($nat==03)
	{
	?>
	<td width="12%" align="center"><span class="Libelle">Qt&eacute; Min(<?php echo $num;?>)</span></td>
	<td width="12%" align="center"><span class="Libelle">Qt&eacute; Max(<?php echo $num;?>)</span></td>
	<?php 
	}
	else
	{
	?>
	<td width="12%" align="center"><span class="Libelle">Qt&eacute;(<?php echo $num;?>)</span></td>
	<?php
	}
	?>
	<td width="15%" align="center"><span class="Libelle">PU.HT(<?php echo $num;?>)</span></td>
	<td width="15%" align="center"><span class="Libelle">PU.TTC(<?php echo $num;?>)</span></td>
	<td width="15%" align="center"><span class="Libelle">PT.TTC(<?php echo $num;?>)</span></td>
<?php
}
?>	

	<td width="10%" rowspan="2" align="center"><input type="submit" name="ajouter" value="Ajouter"/></td>
	<td width="12%" rowspan="2" align="center"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
	</tr>
<tr>
  <td align="center"><input type="text" name="ajoucod" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  <?php
 for($num=1;$num<=$duree;$num++)
{
 
  if($nat==03)
	{
  ?>
  <td align="center"><input type="text" name="ajouqtemin<?php echo $num;?>" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  <td align="center"><input type="text" name="ajouqtemax<?php echo $num;?>" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  <?php
  }
  else
  {
  ?>
  <td  align="center"><input type="text" name="ajouqtemax<?php echo $num;?>" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  <?php
  }
  ?>
  <td  align="center"><input type="text" name="ajoupuht<?php echo $num;?>" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  <td  align="center"><input type="text" name="ajouputtc<?php echo $num;?>" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  <td  align="center"><input type="text" name="ajouptttc<?php echo $num;?>" value="" maxlength="10" size="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
 <?php
 }
 ?>
</tr>
</table>
</fieldset>
</td></tr>
<?php 
}
?>
<tr>
<td align="center"><table><tr>
<td><input type="submit" name="valider" value="Valider" /></td>

<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
<td><input type="button" name="supprimer" value="Supprimer cont" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $execont;?>,<?php echo $datecont;?>);" disabled="disabled"/></td>
</tr></table></td></tr>
</table>
</form>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>