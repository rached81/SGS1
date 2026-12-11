<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exeacc=date("Y");
$exechoix=$_SESSION['exe'];
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$code=$_REQUEST['code'];
$exebc=$_REQUEST['exebc'];
$selbce="select * from bce where bccod=".$code." and bcexe=".$exebc;
$curselbce=odbc_exec($cnx,$selbce);
$bccod=odbc_result($curselbce,1);
$bcexe=odbc_result($curselbce,2);
$coddp =odbc_result($curselbce,3);
$exedp =odbc_result($curselbce,4);
$etat=odbc_result($curselbce,5);
$date=odbc_result($curselbce,6);
$frscod=odbc_result($curselbce,9);
$dliv=odbc_result($curselbce,11);
//$mpaicod=odbc_result($curselbce,12);
$mpai=odbc_result($curselbce,12);
$mliv=odbc_result($curselbce,10);
$date1=substr($date,6,2).'/'.substr($date,4,2).'/'.substr($date,0,4);
//echo 'bc'.$bccod;
	//detail fournisseur
$frs="select frsnom , frsadr, frscpost  from  frs  where frscod=".$frscod;
$curfs= odbc_exec($cnx,$frs);
$frsnom=odbc_result($curfs,1);
$frsadr=odbc_result($curfs,2);
$frscpost=odbc_result($curfs,3);
////////
$mpml1="select  mlivlib from modliv where mlivcod=".$mliv;
$curmpml1= odbc_exec($cnx,$mpml1);
$mlivlib=odbc_result($curmpml1,1);
//
$mpml2="select  mpailib from modpai where mpaicod=".$mpai;
$curmpml2= odbc_exec($cnx,$mpml2);
$mpailib=odbc_result($curmpml2,1);
////
$reqnb="select  count(*) from bcd where BCCOD=".$bccod." and BCEXE=".$bcexe;
$curnb= odbc_exec($cnx,$reqnb);
$nbart=odbc_result($curnb,1);
$nbpages=($nbart-($nbart%10))/10+1;

//detail du dp
$reqdp="select * from dpe where dpexe = ".$exedp." and dpcod=".$coddp;
$curdp= odbc_exec($cnx,$reqdp);
$tachcod =odbc_result($curdp,9);
$etbcod =odbc_result($curdp,4);
$joucod =odbc_result($curdp,5);
$jouexe =odbc_result($curdp,6);
$dpdate =odbc_result($curdp,3);
$aa=substr($dpdate,0,4);
$mm=substr($dpdate,4,2);
$jj=substr($dpdate,6,2);
$drep =odbc_result($curdp,12);
$dlimit=date("d/m/Y",mktime(0,0,0,$mm,($jj+$drep),$aa));

?>
<head>
<title>Consultation BC</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function JSRetour() { 
window.location='ges_bc.php';
}
function Unite( nombre ){
	var unite;
	switch( nombre ){
		case 0: unite = "z&eacute;ro";		break;
		case 1: unite = "un";		break;
		case 2: unite = "deux";		break;
		case 3: unite = "trois"; 	break;
		case 4: unite = "quatre"; 	break;
		case 5: unite = "cinq"; 	break;
		case 6: unite = "six"; 		break;
		case 7: unite = "sept"; 	break;
		case 8: unite = "huit"; 	break;
		case 9: unite = "neuf"; 	break;
	}//fin switch
	return unite;
}//-----------------------------------------------------------------------
function Dizaine( nombre ){
	switch( nombre ){
		case 10: dizaine = "dix"; break;
		case 11: dizaine = "onze"; break;
		case 12: dizaine = "douze"; break;
		case 13: dizaine = "treize"; break;
		case 14: dizaine = "quatorze"; break;
		case 15: dizaine = "quinze"; break;
		case 16: dizaine = "seize"; break;
		case 17: dizaine = "dix-sept"; break;
		case 18: dizaine = "dix-huit"; break;
		case 19: dizaine = "dix-neuf"; break;
		case 20: dizaine = "vingt"; break;
		case 30: dizaine = "trente"; break;
		case 40: dizaine = "quarante"; break;
		case 50: dizaine = "cinquante"; break;
		case 60: dizaine = "soixante"; break;
		case 70: dizaine = "soixante-dix"; break;
		case 80: dizaine = "quatre-vingt"; break;
		case 90: dizaine = "quatre-vingt-dix"; break;
	}//fin switch
	return dizaine;
}//-----------------------------------------------------------------------
function NumberToLetter( nombre ){ 
	var i, j, n, quotient, reste, nb ;
	var ch
	var numberToLetter='';
	//__________________________________
	
	if(  nombre.toString().replace( / /gi, "" ).length > 15  )	return "d&eacute;passement de capacit&eacute;";
	if(  isNaN(nombre.toString().replace( / /gi, "" ))  )		return "Nombre non valide";
	nb = parseFloat(nombre.toString().replace( / /gi, "" ));
	if(  Math.ceil(nb) != nb  )	return  "Nombre avec virgule non g&eacute;r&eacute;.";
	
	n = nb.toString().length;
	switch( n ){
		 case 1: numberToLetter = Unite(nb); break;
		 case 2: if(  nb > 19  ){
					   quotient = Math.floor(nb / 10);
					   reste = nb % 10;
					   if(  nb < 71 || (nb > 79 && nb < 91)  ){
							 if(  reste == 0  ) numberToLetter = Dizaine(quotient * 10);
							 if(  reste == 1  ) numberToLetter = Dizaine(quotient * 10) + "-et-" + Unite(reste);
							 if(  reste > 1   ) numberToLetter = Dizaine(quotient * 10) + "-" + Unite(reste);
					   }else numberToLetter = Dizaine((quotient - 1) * 10) + "-" + Dizaine(10 + reste);
				 }else numberToLetter = Dizaine(nb);
				 break;
		 case 3: quotient = Math.floor(nb / 100);
				 reste = nb % 100;
				 if(  quotient == 1 && reste == 0   ) numberToLetter = "cent";
				 if(  quotient == 1 && reste != 0   ) numberToLetter = "cent" + " " + NumberToLetter(reste);
				 if(  quotient > 1 && reste == 0    ) numberToLetter = Unite(quotient) + " cents";
				 if(  quotient > 1 && reste != 0    ) numberToLetter = Unite(quotient) + " cent " + NumberToLetter(reste);
				 break;
		 case 4 :  quotient = Math.floor(nb / 1000);
					  reste = nb - quotient * 1000;
					  if(  quotient == 1 && reste == 0   ) numberToLetter = "mille";
					  if(  quotient == 1 && reste != 0   ) numberToLetter = "mille" + " " + NumberToLetter(reste);
					  if(  quotient > 1 && reste == 0    ) numberToLetter = NumberToLetter(quotient) + " mille";
					  if(  quotient > 1 && reste != 0    ) numberToLetter = NumberToLetter(quotient) + " mille " + NumberToLetter(reste);
					  break;
		 case 5 :  quotient = Math.floor(nb / 1000);
					  reste = nb - quotient * 1000;
					  if(  quotient == 1 && reste == 0   ) numberToLetter = "mille";
					  if(  quotient == 1 && reste != 0   ) numberToLetter = "mille" + " " + NumberToLetter(reste);
					  if(  quotient > 1 && reste == 0    ) numberToLetter = NumberToLetter(quotient) + " mille";
					  if(  quotient > 1 && reste != 0    ) numberToLetter = NumberToLetter(quotient) + " mille " + NumberToLetter(reste);
					  break;
		 case 6 :  quotient = Math.floor(nb / 1000);
					  reste = nb - quotient * 1000;
					  if(  quotient == 1 && reste == 0   ) numberToLetter = "mille";
					  if(  quotient == 1 && reste != 0   ) numberToLetter = "mille" + " " + NumberToLetter(reste);
					  if(  quotient > 1 && reste == 0    ) numberToLetter = NumberToLetter(quotient) + " mille";
					  if(  quotient > 1 && reste != 0    ) numberToLetter = NumberToLetter(quotient) + " mille " + NumberToLetter(reste);
					  break;
		 case 7: quotient = Math.floor(nb / 1000000);
					  reste = nb % 1000000;
					  if(  quotient == 1 && reste == 0  ) numberToLetter = "un million";
					  if(  quotient == 1 && reste != 0  ) numberToLetter = "un million" + " " + NumberToLetter(reste);
					  if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " millions";
					  if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " millions " + NumberToLetter(reste);
					  break;  
		 case 8: quotient = Math.floor(nb / 1000000);
					  reste = nb % 1000000;
					  if(  quotient == 1 && reste == 0  ) numberToLetter = "un million";
					  if(  quotient == 1 && reste != 0  ) numberToLetter = "un million" + " " + NumberToLetter(reste);
					  if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " millions";
					  if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " millions " + NumberToLetter(reste);
					  break;  
		 case 9: quotient = Math.floor(nb / 1000000);
					  reste = nb % 1000000;
					  if(  quotient == 1 && reste == 0  ) numberToLetter = "un million";
					  if(  quotient == 1 && reste != 0  ) numberToLetter = "un million" + " " + NumberToLetter(reste);
					  if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " millions";
					  if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " millions " + NumberToLetter(reste);
					  break;  
		 case 10: quotient = Math.floor(nb / 1000000000);
						reste = nb - quotient * 1000000000;
						if(  quotient == 1 && reste == 0  ) numberToLetter = "un milliard";
						if(  quotient == 1 && reste != 0  ) numberToLetter = "un milliard" + " " + NumberToLetter(reste);
						if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " milliards";
						if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " milliards " + NumberToLetter(reste);
					    break;	
		 case 11: quotient = Math.floor(nb / 1000000000);
						reste = nb - quotient * 1000000000;
						if(  quotient == 1 && reste == 0  ) numberToLetter = "un milliard";
						if(  quotient == 1 && reste != 0  ) numberToLetter = "un milliard" + " " + NumberToLetter(reste);
						if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " milliards";
						if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " milliards " + NumberToLetter(reste);
					    break;	
		 case 12: quotient = Math.floor(nb / 1000000000);
						reste = nb - quotient * 1000000000;
						if(  quotient == 1 && reste == 0  ) numberToLetter = "un milliard";
						if(  quotient == 1 && reste != 0  ) numberToLetter = "un milliard" + " " + NumberToLetter(reste);
						if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " milliards";
						if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " milliards " + NumberToLetter(reste);
					    break;	
		 case 13: quotient = Math.floor(nb / 1000000000000);
						reste = nb - quotient * 1000000000000;
						if(  quotient == 1 && reste == 0  ) numberToLetter = "un billion";
						if(  quotient == 1 && reste != 0  ) numberToLetter = "un billion" + " " + NumberToLetter(reste);
						if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " billions";
						if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " billions " + NumberToLetter(reste);
					    break; 	
		 case 14: quotient = Math.floor(nb / 1000000000000);
						reste = nb - quotient * 1000000000000;
						if(  quotient == 1 && reste == 0  ) numberToLetter = "un billion";
						if(  quotient == 1 && reste != 0  ) numberToLetter = "un billion" + " " + NumberToLetter(reste);
						if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " billions";
						if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " billions " + NumberToLetter(reste);
					    break; 	
		 case 15: quotient = Math.floor(nb / 1000000000000);
						reste = nb - quotient * 1000000000000;
						if(  quotient == 1 && reste == 0  ) numberToLetter = "un billion";
						if(  quotient == 1 && reste != 0  ) numberToLetter = "un billion" + " " + NumberToLetter(reste);
						if(  quotient > 1 && reste == 0   ) numberToLetter = NumberToLetter(quotient) + " billions";
						if(  quotient > 1 && reste != 0   ) numberToLetter = NumberToLetter(quotient) + " billions " + NumberToLetter(reste);
					    break; 	
	 }//fin switch
	 /*respect de l'accord de quatre-vingt*/
	 if(  numberToLetter.substr(numberToLetter.length-"quatre-vingt".length,"quatre-vingt".length) == "quatre-vingt"  ) numberToLetter = numberToLetter + "s";
	 
	 return numberToLetter;
}

function ouvrir(code,exe,ttc)
	{
	var text;
	ttc = Math.round(ttc*1000)/1000;
				tot2 = ttc.toString();
				pos = tot2.indexOf(".",0);

				if(pos==-1)
					{tot_virgule = 0;}
				else
					{
					tot_virgule = tot2.substr(pos+1,3);
					if(tot_virgule.length==2)
						{
						tot_virgule = tot_virgule+"0";
						}
					else if(tot_virgule.length==1)
						{
						tot_virgule = tot_virgule+"00";
						}	
					}
				
				if(tot_virgule==0)
					{text=NumberToLetter(parseInt(ttc))+" dinars ";}
				else
					{text= NumberToLetter(parseInt(ttc))+" dinars "+tot_virgule+" Millimes";}
	//text=NumberToLetter(ttc);
	//alert(ttc);
	//alert(text);
	
	window.open('edite_bc.php?code='+code+'&exebc='+exe+'&ttc='+text,'Liste','toolbar=1,location=1,directories=1,menuBar=1,scrollbars=1,resizable=1,width=500,height=500,left=50,top=50');
	//alert('test');
	//window.location.reload();
	}
	
	
	function ouvrir3(code,exe,ttc)
	{
	var text;
	ttc = Math.round(ttc*1000)/1000;
				tot2 = ttc.toString();
				pos = tot2.indexOf(".",0);

				if(pos==-1)
					{tot_virgule = 0;}
				else
					{
					tot_virgule = tot2.substr(pos+1,3);
					if(tot_virgule.length==2)
						{
						tot_virgule = tot_virgule+"0";
						}
					else if(tot_virgule.length==1)
						{
						tot_virgule = tot_virgule+"00";
						}	
					}
				
				if(tot_virgule==0)
					{text=NumberToLetter(parseInt(ttc))+" dinars ";}
				else
					{text= NumberToLetter(parseInt(ttc))+" dinars "+tot_virgule+" Millimes";}
	//text=NumberToLetter(ttc);
	//alert(ttc);
	//alert(text);
	
	window.open('edite_cheq.php?code='+code+'&exebc='+exe+'&ttc='+text,'Liste','toolbar=1,location=1,directories=1,menuBar=1,scrollbars=1,resizable=1,width=500,height=500,left=50,top=50');
	//alert('test');
	//window.location.reload();
	}
function ouvrir4(code,exe,ttc)
	{
	var text;
	ttc = Math.round(ttc*1000)/1000;
				tot2 = ttc.toString();
				pos = tot2.indexOf(".",0);

				if(pos==-1)
					{tot_virgule = 0;}
				else
					{
					tot_virgule = tot2.substr(pos+1,3);
					if(tot_virgule.length==2)
						{
						tot_virgule = tot_virgule+"0";
						}
					else if(tot_virgule.length==1)
						{
						tot_virgule = tot_virgule+"00";
						}	
					}
				
				if(tot_virgule==0)
					{text=NumberToLetter(parseInt(ttc))+" dinars ";}
				else
					{text= NumberToLetter(parseInt(ttc))+" dinars "+tot_virgule+" Millimes";}
	//text=NumberToLetter(ttc);
	//alert(ttc);
	//alert(text);
	
	window.open('edite_bc_ex.php?code='+code+'&exebc='+exe+'&ttc='+text,'Liste','toolbar=1,location=1,directories=1,menuBar=1,scrollbars=1,resizable=1,width=500,height=500,left=50,top=50');
	//alert('test');
	//window.location.reload();
	}
</script>
</head>


<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Consultation  des Bons de Commandes  (BC) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>DP : </legend>
<table width="100%">	
  <tr>
    <td width="11%"><span class="Libelle"> Code DP: </span></td>
    <td width="12%">
	<input type="text" name="codedp" value="<?php echo $coddp;?>" size="10" disabled="disabled"/>	</td><td width="8%"></td>
	<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
	<td width="10%"><select name="exedp" disabled="disabled">
	<option value="<?php echo $exedp;?>"><?php echo $exedp;?></option>
	</select>	</td>
	<td width="6%">&nbsp;</td>
    <td width="23%"><span class="Libelle">Date de cr&eacute;ation :</span></td>
    <td width="16%"><input type="text" name="datea" value="<?php echo $jj.'/'.$mm.'/'.$aa; ?>" size="10" disabled="disabled"/></td>
  </tr>
  <tr>
    <td><span class="Libelle">Type :</span></td>
    <td><select name="typdap" disabled="disabled"/>
    
        <?php $reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	echo "<option value=\"{$codtyp}\" selected=\"selected\">".$codtyp." - ".$nomtyp."</option>";			
	?>    </td>
    <td></td>
    <td colspan="2"><span class="Libelle">Journal :</span></td>
    <td><select name="jou1" disabled="disabled"/>
    
      <option value="<?php echo $joucod;?>" selected="selected"><?php echo $joucod;?></option></td>
    <td>&nbsp;</td>
    <td><span class="Libelle">D&eacute;lais de r&eacute;ponse  :</span></td>
    <td><input type="text" name="drep" size="3" value="<?php echo $drep;?>" disabled="disabled"/>
      Jours</td>
  </tr>
  
</table>
</fieldset></td></tr></table>
</td></tr>
<tr><td>
	<fieldset>
	<legend>Bon de commande N&deg; <?php echo $bccod;?></legend>
	<table width="100%">
	<tr><td width="14%" ><span class="Libelle"> N&deg;</span></td>
	<td width="12%"><?php echo $bccod;?></td>
	<td width="16%"><span class="Libelle">Exercice : </span></td>
	<td width="3%"><?php echo $bcexe;?></td>
	<td width="9%">&nbsp;</td>
	<td width="17%"><span class="Libelle">Fournisseur : </span></td>
	<td><span class="Libelle"><?php echo $frsnom;?></span></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Date</span></td>
	  <td><?php echo $date1;?></td>
	  <td><span class="Libelle">Nb page : </span></td>
	  <td><?php echo $nbpages;?></td>
	  <td></td>
	  <td><span class="Libelle">Adresse : </span></td>
	  <td><?php echo $frsadr;?><a href="edite_bc.php?code=<?php echo $bccod;?>&exebc=<?php echo $bcexe;?>" target="_blank"></a></td>
	  </tr>
	<tr>
	  <td><span class="Libelle">Mode de livraison </span></td>
	  <td><?php echo $mlivlib;?></td>
	  <td><span class="Libelle">Delais de Livraison  : </span></td>
	  <td><?php echo $dliv;?></td>
	  <td>Jours</td>
	  <td><span class="Libelle">Mode de paiement   : </span></td>
	  <td><?php echo $mpailib;?></td>
	  </tr>
	</table>	
	<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr><td width="3%" align="center"><span class="Libelle"> N&deg;</span></td>
	<td width="8%" align="center"><span class="Libelle">Code</span></td>
	<td width="16%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td colspan="2" width="30%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="8%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
	<td width="5%"><span class="Libelle">U.D</span></td>	
	<td width="8%" align="center"><span class="Libelle">Prix UHT </span></td>
	<td width="5%" align="center"><span class="Libelle">Fodec</span></td>
	<td width="5%" align="center"><span class="Libelle">T.V.A </span></td>
	<td width="6%" align="center"><span class="Libelle">Taux Remise </span></td>
	<td width="15%" align="center"><span class="Libelle">Prix tot HT </span></td>
	</tr>
	<?php //detail du bce
	$totht=0;
	$totfodek=0; //---
	$totrem=0; //---
	$tottva=0;
	$totttc=0;
	//$totht1=0;
	$reqbcd="select * from bcd where bccod=".$bccod." and bcexe=".$bcexe." order by bcseq";
	$curbcd= odbc_exec($cnx,$reqbcd);
	while (odbc_fetch_row($curbcd))
	{	
		$const=array();
		$artcod=odbc_result($curbcd,3);
		$seq=odbc_result($curbcd,4);
		$qte1= odbc_result($curbcd,5);
		//$qte=(int) ($qte1);
		$puht1=odbc_result($curbcd,7);
		//$marque=odbc_result($curoffd,5);
		$tva=odbc_result($curbcd,8);
		$dl=odbc_result($curbcd,9);
		$remise=odbc_result($curbcd,10);
		$fodec=odbc_result($curbcd,12);
		
		//if($fodec==1) $puht1=$puht1-($puht1*1/100);
		
		
		$reqlib="select * from art where artcod =".$artcod;
		$curlib= odbc_exec($cnx,$reqlib );
		$row_Recordsetlib = odbc_fetch_row($curlib);
		if ( $row_Recordsetlib != null ) 
		{
			$artlib = odbc_result($curlib,24);
			$ud = odbc_result($curlib,6);
			/*$fodek1 = odbc_result($curlib,31);
			if ($fodek1==01)
				$fodek=0;
			else
				$fodek=1;*/
		}

		$tht=($puht1*$qte1); //prix total HT par article
		if($fodec==1) $totfodek1=(($puht1*$qte1)*1)/100;
		else
		$totfodek1=0;
		
		//$totfodek1=(($puht1*$qte1)*$fodec)/100; // //prix total fodec par article

		//$totrem1=($tht+$totfodek1)*($remise/100); // //prix total remise par article
		$totrem1=($tht + $totfodek1)*($remise/100); // //prix total remise par article

		//$tottva1=($tht+$totfodek1-$totrem1)*($tva/100); // //prix total remise par article
		$tottva1=($tht + $totfodek1 - $totrem1)*($tva/100); // //prix total remise par article

		//$totttc1=($tht+$totfodek1-$totrem1+$tottva1); // //prix total ttc par article
		$totttc1=($tht + $totfodek1 - $totrem1 + $tottva1); // //prix total ttc par article

		$totht+=$tht;
		$totfodek+=$totfodek1;
		$totrem+=$totrem1;
		$tottva+=$tottva1;
		$totttc+=$totttc1;

//		$puht=$puht1+(($puht1/100)*$fodek);

//		$thtff=($puht*$qte1);
//		$puht=($puht1+(($puht1/100)*$fodek))*((100-$remise)/100); ////------
		
//		ttrem=
//		$ttva=($thtff*$tva)/100;
		
		$requd="select * from udist where udcod =".$ud;
		$curud= odbc_exec($cnx,$requd );
		$row_Recordsetud = odbc_fetch_row($curud);
		if ( $row_Recordsetud != null ) 
		{
			$udlib = odbc_result($curud,2);
			$udtail = odbc_result($curud,4);
		}
		// constructeur  /  fabriquant
		//Constructeur
		$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
		
		$curconst= odbc_exec($cnx,$reqconst );
		$row_Recordsetconst = odbc_fetch_row($curconst);
		$ct=0;
		if ( $row_Recordsetconst != null ) 
		{
			$const[1][1] = odbc_result($curconst,2);
			$const[1][2] = odbc_result($curconst,3);
			$const[1][3] = odbc_result($curconst,1);
			$ct=1;
		}
		if($ct==0) $ct=1;
		else $ct=2;
		
		//Fabriquant
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
		//
		$curconst1= odbc_exec($cnx,$reqconst1);
		while(odbc_fetch_row($curconst1))     
		{
			$const[$ct][1] =odbc_result($curconst1,2);
			$const[$ct][2] =odbc_result($curconst1,3);
			$const[$ct][3] =odbc_result($curconst1,1);
			$ct++;
			//echo $const[$ct][1];
		}
		$nbct=$ct-1;
	//echo 'cc'.$nbct;
		?>
	
	<tr><td align="center"><?php echo $seq;?></td>
	<td><?php echo $artcod;?></td>
	<td><table>
      <?php for($c=1;$c<=$nbct;$c++)
	{
	if($const[$c][3]==51)
	echo '<tr><td>'.$const[$c][1].' : '.$const[$c][2].'</td></tr>';
	else
	echo '<tr><td>'.$const[$c][2].'</td></tr>';
	}
	?>
    </table></td>
	<td colspan="2"><?php echo $artlib;?></td>
	<td align="right"><?php echo number_format($qte1,0,',','.');?></td>
	<td align="center"><?php if($ud==01) echo $udlib;
								else echo $udlib.'-'.$udtail; ?></td>
	
	<td align="right"><?php echo number_format($puht1,3,',','.');?></td>
	<td><?php echo $fodec.'%';?></td>
	<td><?php echo $tva.'%';?></td>
	<td><?php echo $remise.'%';?></td>
	<td align="right" width="15%"><?php echo number_format($tht,3,',','.') ;?></td>
	</tr>
	<?php //$seq+=1;
//	$tottva=$tottva+$ttva;
//	$totht=$totht+$tht;
	
//	$ff=(($totht/100)*$fodek);
	
//	$totttc=$tottva+$totht+$ff;
	//echo $totttc;
	//$totht1=$totht1+$totht;
}
$tothtstr=(string)($totht);
//echo 'test'.$tothtstr;
$long=strlen($tothtstr);
//echo 'ln'.$long;
//$est=split('.',$tothtstr);strpos($totht,',');
$est=strpos($tothtstr,'.');
if(!is_integer($est))
{
//echo 'false';
}
else
//echo 'test'.$est;
/*$cpt1=1;
echo '11'.$est[$cpt1];
while($est[$cpt1]!=NULL)
{
echo $est[$cpt1];
$cpt1+=1;
}
echo 'cpt'.$cpt1;*/


//$strtotht=substr($date,6,2)
?>
	<tr>
	  <td colspan="7" rowspan="4" align="left"><strong>Totaux : </strong></td><td align="right">&nbsp;</td><td>&nbsp;</td><td><strong>H.T</strong></td>
	  <td>&nbsp;</td>
	  <td align="right" width="15%"><strong><?php echo number_format($totht,3,',','.');?></strong></td>
	</tr>
	<tr>
	  <td align="right">&nbsp;</td>
	  <td>&nbsp;</td>
	   <td><strong>Fodec</strong></td>
	   <td>&nbsp;</td>
	   <?php 
	   $ff=(($totht/100)*$fodec);
	  
	   ?>
	  <td align="right"><strong><?php echo number_format($totfodek,3,',','.');?></strong></td>
	  </tr>
	<tr>
	  <td align="right">&nbsp;</td>
	  <td>&nbsp;</td>
	  <td><strong>Remise</strong></td>
	  <td>&nbsp;</td>
	  <td align="right"><strong><?php echo number_format($totrem,3,',','.');?></strong></td>
	  </tr>
	<tr>
	  <td align="right">&nbsp;</td>
	  <td>&nbsp;</td>
	  <td><strong>T.V.A</strong></td>
	  <td>&nbsp;</td>
	  <td align="right"><strong><?php echo number_format($tottva,3,',','.');?></strong></td>
	  </tr>
	<tr>
	  <td colspan="7" align="left">&nbsp;</td>
	  <td align="right">&nbsp;</td>
	  <td>&nbsp;</td>
	  <td><strong>T.T.C</strong></td>
	  <td>&nbsp;</td>
	  <td align="right"><strong><?php echo number_format($totttc,3,',','.');?></strong></td>
	</tr>
	</table>
	<table align="center"><tr><td><input type="button" name="imp2" value="Imprimer" onClick="Javascript:ouvrir(<?php echo $bccod;?>,<?php echo $bcexe;?>,<?php echo $totttc;?>);"/></td>
	<?php if($mpai==1)
	{
	?>
	<td><input type="button" name="imp2" value="Demande de Cheque" onClick="Javascript:ouvrir3(<?php echo $bccod;?>,<?php echo $bcexe;?>,<?php echo $totttc;?>);"/></td>
	<?php }	?>
	<td><input type="button" name="imp3" value="Imprimer EX" onClick="Javascript:ouvrir4(<?php echo $bccod;?>,<?php echo $bcexe;?>,<?php echo $totht;?>);"/></td></tr></table>
	</fieldset></td></tr>
	<tr><td></td></tr>

	
	<tr><td align="center"><table><tr><td width="6"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	        </tr>
	  
	</table></td></tr>


</table>
</td></tr></table>

</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>