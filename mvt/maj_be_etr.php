<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
//$exebc=date("Y");
$code=$_REQUEST['code'];
$exebe=$_REQUEST['exebe'];
$reqbee="select * from beetre where becod=".$code." and beexe=".$exebe;
$curbee= odbc_exec($cnx,$reqbee);
$becod=odbc_result($curbee,1);
$beexe=odbc_result($curbee,2);
$bccod=odbc_result($curbee,3);
$bcexe=odbc_result($curbee,4);
$beetat=odbc_result($curbee,5);
$bedate1=odbc_result($curbee,6);
$bedate=substr(odbc_result($curbee,6),6,2).'/'.substr(odbc_result($curbee,6),4,2).'/'.substr(odbc_result($curbee,6),0,4);
$bedaterec=substr(odbc_result($curbee,7),6,2).'/'.substr(odbc_result($curbee,7),4,2).'/'.substr(odbc_result($curbee,7),0,4);
$typachat=odbc_result($curbee,9);
$fass=odbc_result($curbee,10);
$ftr=odbc_result($curbee,11);
$fdou=odbc_result($curbee,12);
$flta=odbc_result($curbee,13);
$transit=odbc_result($curbee,14);
$fdivers=odbc_result($curbee,15);
$totfrais=odbc_result($curbee,16);
//$nbfol=odbc_result($curbee,16);
$numbl=odbc_result($curbee,17);
$datebl=substr(odbc_result($curbee,18),6,2).'/'.substr(odbc_result($curbee,18),4,2).'/'.substr(odbc_result($curbee,18),0,4);
$numfact=odbc_result($curbee,19);
$datefact=substr(odbc_result($curbee,20),6,2).'/'.substr(odbc_result($curbee,20),4,2).'/'.substr(odbc_result($curbee,20),0,4);
$opecod=odbc_result($curbee,21);
$opeexe=odbc_result($curbee,22);
$mag=odbc_result($curbee,23);
$joucod=odbc_result($curbee,24);
$jouexe=odbc_result($curbee,25);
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
// le bon de commande
$reqbc="select * from bcetre where bccod=".$bccod." and bcexe=".$bcexe;
$curbc=odbc_exec($cnx,$reqbc);
$frscod= odbc_result($curbc,9);


?>
<head>
<title>M.A.J BE</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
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
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler(cod,exe) { 
//window.location = 'gen_be.php';
window.location ='maj_be_etr.php?code='+cod+'&exe='+exe;
}

function JSRetour() { 
window.location='gen_be_etr.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce BU ?');
 if(resultat==1)
 {
 // window.location='supp_be.php?code='+code+'&exe='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

</script>
</head>

<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="110%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise à jour d'une entr&eacute;e Etrang&eacute;e </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="90%" align="left"><tr><td width="100%">
<fieldset>
<legend>Bon de commande  : </legend>
<table width="100%">	
  <tr>
    <td width="22%"><span class="Libelle"> Num BC: </span></td>
    <td width="20%">
	<input type="text" name="codebc" value="<?php echo $bccod;?>" size="10" disabled="disabled"/>	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice BC :</span> </td>
	<td width="26%">
	<select name="exebc" disabled="disabled">
	<option value="<?php echo $bcexe;?>" selected="selected"><?php echo $bcexe;?></option>
	</select>	</td>
	</tr>
	</table></fieldset></td></tr></table>
	</td></tr>
	<tr><td width="100%" align="center">
	<table width="90%" align="left"><tr><td width="100%">
	<fieldset>
	<legend>Bon d'entr&eacute;e  : </legend>
	<table width="100%"><tr>
	  <td width="20%" align="left"><span class="Libelle"> Num&eacute;ro BE: </span></td>
	  <td width="13%" align="left">
	  <input type="text" name="numbe1" value="<?php echo $becod;?>" size="10" disabled="disabled"/>
	 <td width="2%">&nbsp;</td>
	<td width="13%" align="left"><span class="Libelle"> Exercice:</span></td>
	<td width="18%" align="left"><input type="text" name="beexe" value="<?php echo $beexe;?>" disabled="disabled"  size="10"/></td>
	<td width="13%" align="left"><span class="Libelle">Date de r&eacute;ception  :</span></td>
	<td width="21%" align="left"><input type="text" name="d" disabled="disabled" value="<?php echo $bedaterec;?>" size="9"/>
      <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"></a> </td>
	</tr>
	  <tr>
	    <td align="left"><span class="Libelle">Date de cr&eacute;ation: </span></td>
	    <td align="left"><input type="text" name="datbe" value="<?php echo $bedate;?>"  size="10" disabled="disabled"/></td>
        <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Journal :</span></td>
	    <td align="left"><select name="jou" disabled="disabled"/>
	   
		<option value="<?php echo $codj;?>" selected="selected"><?php echo $joucod;?> </option>
		</select>		</td>
	    <td align="left"><span class="Libelle"> Fournisseur: </span></td>
		<td align="left"><select name="frs" disabled="disabled">
            <?php $reqfrs1="select frsnom from frs where frscod =".$frscod;
			//echo $reqfrs1;
			$curfrs1= odbc_exec($cnx,$reqfrs1);
			$nomfr= substr(trim(odbc_result($curfrs1,1)),0,20);
			echo '<option value="'.$frscod.'" select="selected">'.$frscod.' - '.$nomfr.'</option>';
		?>
        </select></td>
		<input type="hidden" name="frscod" value="<?php echo frscod;?>"/>
	    </tr>
	  <tr>
	    <td align="left"><span class="Libelle">Num&eacute;ro Bon de livraison:</span></td>
	    <td align="left"><input type="text" name="numbl" value="<?php echo $numbl;?>" disabled="disabled" size="10"/></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Date Bon de livraison:</span></td>
	    <td align="left"><input type="text" name="numbl" value="<?php echo $datebl;?>" disabled="disabled" size="10"/></td>
	    <td align="left"><span class="Libelle">Magasin: </span></td>
	    <td align="left"><select name="mag" disabled="disabled">
            <option value="<?php echo $mag;?>" selected="selected"><?php echo $mag;?></option>
		    </select>        </td>
	    </tr>
	  <tr>
	    <td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
	    <td align="left"><input type="text" name="numfact" value="<?php echo $numfact;?>" disabled="disabled" size="10" /></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Date  Facture:</span></td>
	    <td align="left"><input type="text" name="numfact" value="<?php echo $datefact;?>" disabled="disabled" size="10" /></td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    </tr>
	</table>
	</fieldset></td></tr></table></td></td>
	<tr><td width="100%">
	<table width="95%"><tr><td width="100%">
	<fieldset style="width=110%">
	<legend>D&eacute;tail B.E: </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="3%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
<td width="6%" rowspan="2" align="center"><span class="Libelle">Code</span></td>
<td width="14%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
<td width="25%" rowspan="2"><span class="Libelle">D&eacute;singation</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte comm </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte d&eacute;jà r&eacute;&ccedil;ue</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte r&eacute;&ccedil;ue </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Nelle Qte r&eacute;&ccedil;ue </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte anomalie </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Type anomalie </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Nelle Qte anomalie</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Nouveau Type anomalie </span></td>
<td colspan="2" align="center"><span class="Libelle">Prix Unitaires</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Taux remise</span></td>
</tr>
<tr>
 <td width="5%" align="center"><span class="Libelle">P.U.H.T</span></td>
 <td width="5%" align="center"><span class="Libelle">Taux TVA</span></td>
</tr>
<?php /////////////////////////////////////////////////////////////
///    Detail du BE : liste des articles re&ccedil;us !!! //////////
$const=array();
$reqart='select * from beetrd where beexe = '.$beexe.' and becod='.$becod.' order by beseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,4);
	$seqart=odbc_result($curart,3);
	$qterec1=odbc_result($curart,5);
	$qteanom1=odbc_result($curart,6);
	$typanom=odbc_result($curart,7);
	//echo "qte".$qterec;
	// les info du BC ::
	$reqartbc='select * from bcetrd where bcexe = '.$bcexe.' and bccod='.$bccod.' and artcod='.$codart;
	$curartbc= odbc_exec($cnx,$reqartbc);
	$udart=odbc_result($curartbc,6);
	$puht=odbc_result($curartbc,7);
	$tva=odbc_result($curartbc,8);
	$remise=odbc_result($curartbc,10);
	$dl=odbc_result($curartbc,9);
	$qteart=odbc_result($curartbc,5);
//
	$nart=$nart+1; 
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = substr(trim(odbc_result($curlib,24)),0,25);
	}
	$requd="select * from udist where udcod =".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$ud = odbc_result($curud,2);
		$tail = odbc_result($curud,4);
	}
	// constructeur  /  fabriquant
	//Constructeur
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
		$ct=$ct+1;
		//$tail = odbc_result($curud,4);
	}
	//Fabriquant
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
	//
	$curconst1= odbc_exec($cnx,$reqconst1);
	
	while(odbc_fetch_row($curconst1))     
	{
		$const[$ct][1] =odbc_result($curconst1,2);
		$const[$ct][2] =odbc_result($curconst1,3);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	//le cumul des qte d&eacute;jà r&eacute;&ccedil;ue
	// la quantit&eacute; d&eacute;jas recue !!
	$reqbe="select becod, beexe from beetre where bcexe = ".$bcexe." and bccod=".$bccod." and BEDATE <'".$bedate1."'";
	$curbe=odbc_exec($cnx,$reqbe);
	//echo $reqbe;
	$qterec=0;
	$qteanom=0;
	while (odbc_fetch_row($curbe))
	{
		$becod=odbc_result($curbe,1);
		$beexe=odbc_result($curbe,2);
		$reqrec='select sum(BEQTE) from beetrd where beexe = '.$beexe.' and becod='.$becod.' and artcod='.$codart;
		//echo '         '.$reqrec;
		$currec= odbc_exec($cnx,$reqrec );
		$qterec= $qterec + odbc_result($currec,1);
		//echo 'qte   '.$qterec;
		// il faut compter encore les quantit&eacute; anomalie
		$reqanom='select sum(BEQTANOM) from beetrd where beexe = '.$beexe.' and becod='.$becod.' and artcod='.$codart;
		$curanom= odbc_exec($cnx,$reqanom);
		$qteanom= $qteanom + odbc_result($curanom,1);
		//echo 'anomalie'.$reqanom.' qte '.$qteanom; 
		
	}
	$qteartrec = $qterec + $qteanom;
	//echo 'cc'.$nbct;
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/>
	<input type="hidden" name="nbart" value="<?php echo $nart;?>"/>
	<tr><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $codart;?></td><td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td><td><?php echo $ud.'-'.$tail;?></td>
	<td align="right"><?php echo (int) $qteart;?></td>
	<td align="right"><?php echo $qteartrec;?></td>
	<td><input type="text" name="qtrec_a_<?php echo $nart;?>" value="<?php echo $qterec1;?>" size="5" align="right" disabled="disabled"/></td>
	<td><input type="text" name="qtrec<?php echo $nart;?>" value="<?php echo $qterec1;?>" size="5" align="right"/></td>
	<td><input type="text" name="qtanom_a_<?php echo $nart;?>" value="<?php echo $qteanom1;?>" size="5" align="right" disabled="disabled" /></td>
	<td><select name="typanom_a" disabled="disabled">
      <?php switch ($typanom) 
	{ 
	case '': 
	echo '<option value=""></option>';
	break; 
	case 'A': 
	echo '<option value="A">Avari</option>';
	break; 
	case 'M': 
	echo '<option value="M">Manquant</option>';
	break; 
	case 'N': 
	echo '<option value="N">Non conforme</option>';
	break; 
	case 'S': 
	echo '<option value="S">Sur plus</option>';
	break; 
	}
	?>
    </select></td>
	<td align="right"><input type="text" name="qtanom<?php echo $nart;?>" value="<?php echo $qteanom1;?>" size="5" align="right"/></td>
	<td align="right"><select name="typanom<?php echo $nart;?>">
	<option value=""></option>
	<option value="A">Avari</option>
	<option value="M">Manquant</option>
	<option value="N">Non conforme</option>
	<option value="S">Sur plus</option>
	</select>	</td>
	<td align="right"><?php echo $puht;?></td>
	<td align="right"><?php echo $tva;?> %</td>
	<td align="right"><?php echo $remise?> %</td>
	</tr>
	<?php }


?>
	</table>
	</fieldset></td></tr>
	</table></td></td>
	<tr><td align="center"><table><tr>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	  <td rowspan="2" align="center"><input type="submit" name="valider" value="Valider"/></td>
	  <td><div align="center"><a href="edite_be.php?code=<?php echo $code;?>&exebe=<?php echo $beexe;?>" target="_blank">Imprimer</a></div></td>
	</tr>
	      <tr>
	        <td><div align="center"><a href="edite_be_etr.php?code=<?php echo $code;?>&exebe=<?php echo $beexe;?>" target="_blank"><img src="../images/imprimante.gif" alt="Imprim&eacute;" height="15"/></a></div></td>
          </tr>
	</table></td></tr>
	<tr>
	  <td align="center">&nbsp;</td>
    </tr>
</table>
</td></tr></table>

</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>

