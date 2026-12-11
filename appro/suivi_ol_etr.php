<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$exechoix=$_SESSION['exe'];
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

$codeol=$_REQUEST['codeol'];
$exeol=$_REQUEST['exeol'];
$codecont=$_REQUEST['codecont'];
$execont=$_REQUEST['execont'];

$req_ole="select * from OLETRE where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
$res_ole=odbc_exec($cnx,$req_ole);

$olcod=odbc_result($res_ole,1);
$olexe=odbc_result($res_ole,2);
$contcod =odbc_result($res_ole,3);
$contexe =odbc_result($res_ole,4);
$etat=odbc_result($res_ole,5);

$dliv=odbc_result($res_ole,7);
$joucod =odbc_result($res_ole,12);

$date=odbc_result($res_ole,6);
$date1=substr($date,6,2).'/'.substr($date,4,2).'/'.substr($date,0,4);

$dliv=odbc_result($res_ole,7);

//$req_cont="select artpu from contd where contcod=".$codecont." and contexe=".$execont;
//$res_cont=odbc_exec($cnx,$req_cont);
//$prix=odbc_result($res_cont,1);

$req_frs="select frscod from contETRe where contcod=".$contcod." and contexe=".$contexe;
$res_frs= odbc_exec($cnx,$req_frs);
$frscod=odbc_result($res_frs,1);
	//detail fournisseur
$frs="select frsnom , frsadr, frscpost  from  frs  where frscod=".$frscod;
$curfs= odbc_exec($cnx,$frs);
$frsnom=odbc_result($curfs,1);
$frsadr=odbc_result($curfs,2);
$frscpost=odbc_result($curfs,3);

$reqnb="select count(*) from OLETRD where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
$curnb= odbc_exec($cnx,$reqnb);
$nbart=odbc_result($curnb,1);
$nbpages=ceil($nbart/10);

//detail du ol
$reqdp="select * from OLETRD where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
$curdp= odbc_exec($cnx,$reqdp);
$tachcod =odbc_result($curdp,9);
$etbcod =odbc_result($curdp,4);
$jouexe =odbc_result($curdp,6);

$oldate =odbc_result($curdp,6);
$aa=substr($oldate,0,4);
$mm=substr($oldate,4,2);
$jj=substr($oldate,6,2);

?>
<head>
<title>Consultation OL</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSRetour() { 
window.location='ges_bc_cont_loc.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Consultation &amp; suivi des Ordre de Livraison (OL)</div></td></tr>
</table>
<br>
<table width="100%" align="center"><tr><td>
<fieldset>
<legend>OL :</legend>
<table align="center" width="98%">	
  <tr>
    <td width="11%"><span class="Libelle"> Code OL: </span></td>
    <td width="12%">
	<input type="text" name="codedp" value="<?php echo $codeol;?>" size="10" disabled="disabled"/></td><td width="8%"></td>
	<td colspan="2"><span class="Libelle">Exercice OL :</span> </td>
	<td width="10%"><select name="exedp" disabled="disabled">
	<option value="<?php echo $exeol;?>"><?php echo $exeol;?></option>
	</select>	</td>
	<td width="6%">&nbsp;</td>
    <td width="23%"><span class="Libelle">Date de cr&eacute;ation :</span></td>
    <td width="16%"><input type="text" name="datea" value="<?php echo $date1;?><?php //echo $jj.'/'.$mm.'/'.$aa; ?>" size="10" disabled="disabled"/></td>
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
    
      <option value="<?php  echo $joucod;?>" selected="selected"><?php echo $joucod;?></option></td>
    <td>&nbsp;</td>
  </tr>
  
</table>
</fieldset></td></tr></table>
</td></tr>
<tr><td>
	<fieldset>
	<legend>OL N&deg; <?php echo $codeol;?></legend>
	<table width="100%">
		<tr>
			<td width="14%" ><span class="Libelle"> N&deg; OL</span></td>
			<td width="12%"><?php echo $codeol;?></td>
			<td width="16%"><span class="Libelle">Exercice OL : </span></td>
			<td width="3%"><?php echo $exeol;?></td>
			<td width="9%">&nbsp;</td>
			<td width="17%"><span class="Libelle">Fournisseur : </span></td>
			<td><span class="Libelle"><?php echo $frsnom;?></span></td>
		</tr>
	<tr>
		<td width="14%" ><span class="Libelle"> N&deg; Cont</span></td>
		<td width="12%"><?php echo $contcod;?></td>
		<td width="16%"><span class="Libelle">Exercice Cont : </span></td>
		<td width="3%"><?php echo $contexe;?></td>
	  <td></td>
	  <td><span class="Libelle">Adresse : </span></td>
	  <td><?php echo $frsadr;?><a href="edite_bc.php?code=<?php echo $bccod;?>&exebc=<?php echo $bcexe;?>" target="_blank"></a></td>
	  </tr>
	<tr>
	  <td><span class="Libelle">Nb page : </span></td>
	  <td><?php echo $nbpages;?></td>
	  <td><span class="Libelle">Date</span></td>
	  <td><?php echo $date1;?></td>
	  <td>&nbsp;</td>
	  <td><span class="Libelle">Delais de Livraison  : </span></td>
	  <td><?php echo $dliv;?> Jours</td>
	  </tr>
	</table>	
	<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
	<td width="3%"><span class="Libelle"> N&deg;</span></td>
	<td width="8%"><span class="Libelle">Code</span></td>
	<td width="16%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
	<td width="30%"><span class="Libelle">D&eacute;signation</span></td>
	<td width="8%"><span class="Libelle">Quantit&eacute; Com</span></td>
	<td width="8%"><span class="Libelle">Quantit&eacute; Rec</span></td>
	<td width="5%"><span class="Libelle">U.D</span></td>	
	<td width="8%"><span class="Libelle">Prix U TTC </span></td>
	<td width="15%"><span class="Libelle">Prix tot TTC </span></td>
	</tr>
	<?php //detail du bce
	$totht=0;
	$totttc=0;
	//$totht1=0;
//	$reqbcd="select * from bcd where bccod=".$bccod." and bcexe=".$bcexe." order by bcseq";
	$req_old="select * from OLETRD where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol." order by olseq";
	$curbcd= odbc_exec($cnx,$req_old);
	while (odbc_fetch_row($curbcd))
	{	
		$const=array();
		$artcod=odbc_result($curbcd,5);
		$seq=odbc_result($curbcd,6);
		$qte1= odbc_result($curbcd,7);
		$dl=odbc_result($curbcd,9);
//	$req_qte2="select SOMME(beqte) from BEMERCHEE,BEMERCHED where contcod=".$codecont." and contexe=".$execont." and olcod=".$codeol." and olexe=".$exeol;
	$req_qte2="select SUM(BEMARCHED.beqte) from BEMARCHEE,BEMARCHED where BEMARCHED.artcod=".$artcod." and BEMARCHEE.contcod=".$codecont." and BEMARCHEE.contexe=".$execont." and BEMARCHEE.olcod=".$codeol." and BEMARCHEE.olexe=".$exeol." and BEMARCHEE.becod=BEMARCHED.becod and BEMARCHEE.beexe=BEMARCHED.beexe";
	$res_qte2= odbc_exec($cnx,$req_qte2);
		$qte2= odbc_result($res_qte2,1);
//----------------
// prix de l'article dans le contrat (ameliorer il manque l'anne du contrat
		$req_prix="select * from CONTD where artcod=".$artcod." and contcod=".$codecont." and contexe=".$execont;
		$res_prix= odbc_exec($cnx,$req_prix );
		$prix=odbc_result($res_prix,10);
//----------------
		
		$reqlib="select * from art where artcod =".$artcod;
		$curlib= odbc_exec($cnx,$reqlib );
		$row_Recordsetlib = odbc_fetch_row($curlib);
		if ( $row_Recordsetlib != null ) 
		{
			$artlib = odbc_result($curlib,24);
			$ud = odbc_result($curlib,6);
		}
		$tht=($prix*$qte1); //prix total par article
		$totht+=$tht;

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
		?>
	<tr>
	<td align="center"><?php echo $seq;?></td>
	<td align="right"><?php echo $artcod;?></td>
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
	<td><?php echo $artlib;?></td>
	<td align="right"><?php echo number_format($qte1,0,',','.');?>&nbsp;</td>
	<td align="right"><?php echo number_format($qte2,0,',','.');?>&nbsp;</td>
	<td align="center"><?php if($ud==01) echo $udlib; else echo $udlib.'-'.$udtail; ?></td>
	<td align="right"><?php echo number_format($prix,3,',','.');?></td>
	<td align="right" width="15%"><?php echo number_format($tht,3,',','.') ;?></td>
	</tr>
	<?php //$seq+=1;
}
$tothtstr=(string)($totht);
//echo 'test'.$tothtstr;
$long=strlen($tothtstr);
//echo 'ln'.$long;
//$est=split('.',$tothtstr);strpos($totht,',');
$est=strpos($tothtstr,'.');
?>
	<tr>
	  <td colspan="7" rowspan="4" align="left">&nbsp;</td>
	  <td><strong>Totaux : </strong></td>
	  <td align="right"><?php echo number_format($totht,3,',','.');?></td>
	</tr>
	</table>
	</fieldset></td></tr>
	<tr><td>
		<table align="center"><tr><td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td></tr></table>
	</td></tr>
</table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>