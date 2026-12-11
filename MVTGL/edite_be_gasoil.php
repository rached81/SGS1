<?php
include("../connect.php");
//require("../menu1.php");
require("../verif1.php");
//require("../timer.php");
$requtil="SELECT B.MAGCOD FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD 
WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
$curmag= odbc_exec($cnx,$requtil);
$nummag= odbc_result($curmag,1);

$reqmag ="SELECT MAGLIB FROM MAG WHERE MAGCOD = ".$nummag;
$curmag= odbc_exec($cnx,$reqmag);
$libdist= odbc_result($curmag,1);

$dateacc =date("d/m/Y");
$datehh =date("d/m/Y");
$exe1=$_SESSION['exe'];

?>
<head>
<title>Edite BE gasoil</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>

<body background="../images/sigle.gif">
<?php
$exebe=$_REQUEST['exebe'];
$code=$_REQUEST['code'];
$req="select * from bemarchee where beexe = ".$exebe." and becod=".$code;
	$curbee= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curbee);
	
	$becod=odbc_result($curbee,1);
	$beexe=odbc_result($curbee,2);

$olcod=odbc_result($curbee,3);
$olexe=odbc_result($curbee,4);
$contcod=odbc_result($curbee,5);
$contexe=odbc_result($curbee,6);
$exenum=odbc_result($curbee,7);

	$beetat=odbc_result($curbee,8);
	$bedate1=odbc_result($curbee,6);
	$bedate=substr(odbc_result($curbee,9),6,2).'/'.substr(odbc_result($curbee,9),4,2).'/'.substr(odbc_result($curbee,9),0,4);
	$bedaterec=substr(odbc_result($curbee,10),6,2).'/'.substr(odbc_result($curbee,10),4,2).'/'.substr(odbc_result($curbee,10),0,4);
$typachat=odbc_result($curbee,11);
$fass=odbc_result($curbee,12);
$ftr=odbc_result($curbee,13);
$fdou=odbc_result($curbee,14);
$flta=odbc_result($curbee,15);
$transit=odbc_result($curbee,16);
$fdivers=odbc_result($curbee,17);
$totfrais=odbc_result($curbee,18);

$numbl=odbc_result($curbee,20);
$datebl=substr(odbc_result($curbee,21),6,2).'/'.substr(odbc_result($curbee,21),4,2).'/'.substr(odbc_result($curbee,21),0,4);
$numfact=odbc_result($curbee,22);
$datefact=substr(odbc_result($curbee,23),6,2).'/'.substr(odbc_result($curbee,23),4,2).'/'.substr(odbc_result($curbee,23),0,4);
$opecod=odbc_result($curbee,24);
$opeexe=odbc_result($curbee,25);
$mag=odbc_result($curbee,26);
$joucod=odbc_result($curbee,27);
$jouexe=odbc_result($curbee,28);
//------a voir ------
/*	$reqtyp="select * from TYPACHAT where tachacod =".$typachat;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}*/
//------a voir ----fin--
/*	$reqbc="select * from bcetre where bccod =".$olcod." and bcexe=".$olexe;
	$curbc= odbc_exec($cnx,$reqbc );
	$row_Recordset2 = odbc_fetch_row($curbc);
	if ( $row_Recordset2 != null ) 
	{
		$codfrs =odbc_result($curbc,9);
		//$nomtyp =odbc_result($curbc,2);
	}*/

//------chercher quel type de march�e Local ou etranger------
$req_le1='select * from contd where contcod='.$contcod.' and contexe='.$contexe;
$res_le1= odbc_exec($cnx,$req_le1);
if ( odbc_num_rows($res_le1))
	{
	$req_frs="select * from conte where contcod=".$contcod." and contexe=".$contexe;
	}
$req_le2='select * from contetrd where contcod='.$contcod.' and contexe='.$contexe;
$res_le2= odbc_exec($cnx,$req_le2);
if ( odbc_num_rows($res_le2))
{
	$req_frs="select * from contetre where contcod=".$contcod." and contexe=".$contexe;
}
//------fournisseur------
 $req_frs="select * from conte where contcod=".$contcod." and contexe=".$contexe;
$res_frs=odbc_exec($cnx,$req_frs);
$frscod= odbc_result($res_frs,9);

	$reqfrs="select frsnom from frs where frscod =".$frscod;
	//echo $reqfrs;
	$curfrs= odbc_exec($cnx,$reqfrs);
	
	$row_Recordset2 = odbc_fetch_row($curfrs);
	if ( $row_Recordset2 != null ) 
	{
		$nomfrs =substr(trim(odbc_result($curfrs,1)),0,20);
	}
	
	$reqnbr='select count(*) from beetrd where beexe = '.$exebe.' and becod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	$nbpage=($nb-($nb%10))/10 + 1;
	//$nbpage= 1;
	//echo $nbpage;
//echo 'nb'.$nb;
	//$cod=$cod+1;
	
for($cpt=1;$cpt<=$nbpage;$cpt++)
{
$cptligne=0;
$debut=(($cpt-1)*10) + 1;
$fin=$cpt*10; 
	?>
<table width="95%">
  <!--DWLayoutTable-->
  <tr>
  <td width="23" height="24" align="center">&nbsp;</td>
  <td width="315" align="left" valign="top"><span>District <?php echo htmlentities($libdist)?></span></td>
  <td width="331" rowspan="2" align="center" valign="top"><samp class="Titre_bleu">
  <p>Bulletin de R&eacute;c&eacute;ption Gazoil</p>
  </samp>  </td>
  <td width="89"><span> Edit&eacute;e le : </span></td>
  <td width="154"><span><?php echo $datehh;?></span></td>
</tr>
  <tr>
    <td height="27" align="center">&nbsp;</td>
    <td align="left" valign="top"><span>Division Gestion et Administration du Personnel </span></td>
    <td colspan="2"><span>Agent : <?php echo $_SESSION['login'];?></span></td>
  </tr>
  <tr>
    <td height="24" align="center">&nbsp;</td>
    <td align="left" valign="top"><span>Service Gestion</span></td>
    <td align="center" valign="top"><samp class="Titre_bleu"><?php echo $becod.'/'.$beexe;?></samp></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<table align="center" width="100%">
<tr><td colspan="4"><p>&nbsp;</p>
<table align="center" width="95%" ><tr><td> </td>
</tr>
<tr><td>
<table width="100%" align="center"><tr><td>

<table width="100%">	
  <tr>
    <td width="22%"><span><strong>Page : </strong></span></td>
    <td width="11%"><?php echo $cpt.'/'.$nbpage;?></td>
    <td width="27%"><strong>Fournisseur : </strong></td>
    <td colspan="2"><?php echo $frscod.'-'.$nomfrs;?></td>
	<td width="10%">&nbsp;</td>
	</tr>
	
	<tr>
	<td><span><strong>N&deg; OL :</strong></span></td>
	<td><?php echo $olcod;	?>/<?php echo $olexe;	?></td>
	<td><span><strong>N&deg; Contrat :</strong></span></td>
	<td><?php echo $contcod;	?>/<?php echo $contexe;	?></td>
	<td><strong>Magasin de reception:</strong></td>
	<td width="12%"><?php echo $mag;?></td>
	</tr>
	<tr>
	  <td><strong>N&deg; B L </strong></td>
	  <td ><?php echo $numbl;	?></td>
	  <td ><strong>Date  B L </strong></td>
	  <td><?php echo $datebl;	?></td>
	  <td><strong>Frais transport</strong></td>
	  <td><?php echo $ftr;	?></td>
	  </tr>
	<tr>
	  <td ><strong>N&deg; Facture </strong></td>
	  <td><?php echo $numfact;	?></td>
	  <td ><strong>Date Facture </strong></td>
	  <td><?php echo $datefact;	?></td>
	  <td><strong>D.Transit </strong></td>
	  <td><?php echo $transit;	?></td>
	  </tr>
	<tr>
	  <td><strong>Date de cr&eacute;ation :</strong></td>
	  <td ><?php echo $bedate;?></td>
	  <td ><strong>Date de r&eacute;ception:</strong></td>
	  <td><?php echo $bedaterec;?></td>
	  <td><strong>Tot Frais </strong></td>
	  <td><?php echo $totfrais;	?></td>
	  </tr>
	</table>
	
	</td>
	<tr><td align="center">
	
	</td></tr></table>
</td></tr>
</table>

<table width="95%" align="center">
  <tr>
    <td>
      <br>
      <table border="1" cellpadding="0" cellspacing="0" width="100%">
        <tr align="center">
			<td width="3%"><span><strong> N&deg;</strong></span></td>
			<!--<td width="3%"><span><strong> N� DApp</strong></span></td>
			<td width="3%"><span><strong> Exe DApp</strong></span></td>-->
			<td width="8%"><span><strong> Code art</strong></span></td>
			<td width="12%"><span><strong> R&eacute;f&eacute;rence</strong></span></td>
			<td width="30%"><span><strong> D&eacute;signation</strong></span></td>
			<td width="3%"><span><strong> U.D</strong></span></td>
			<td width="7%"><strong>Qt&eacute; r&eacute;&ccedil;ue </strong></td>
			 <td width="7%"><strong>PUHT </strong></td> 
			<!--<td width="7%"><strong>Prix Totaux </strong></td>-->
		</tr>
        

        <?php $const=array();
//----------
//	$reqartbc='select * from bcetrd where bcexe = '.$olexe.' and bccod='.$olcod.' and artcod='.$codart;
//	$curartbc= odbc_exec($cnx,$reqartbc);
//	$qteart=odbc_result($curartbc,5);
//----------
//-------ancinne qui coupe selon le nombre de page-------------------------//
//$req2='select * from bemarched where beexe = '.$exebe.' and becod='.$code.' and BESEQ<='.$fin.' and BESEQ >='.$debut.' order by BESEQ';
$req2='select * from bemarched where beexe = '.$exebe.' and becod='.$code.' order by BESEQ';
//echo $req2;
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,4);
	$seqart= odbc_result($cur2,3);

//	$udart = odbc_result($cur2,7);
	
	
	 $qteres= (int)(odbc_result($cur2,5));
	 //echo ' $qteres' .$qteres;
	//$qtesp= (int)(odbc_result($cur2,6));
//	$qteanom= (int)(odbc_result($cur2,7));
	//$typanom= odbc_result($cur2,8);
	//$ref= odbc_result($cur2,8);
	//$obs= odbc_result($cur2,10);
	$cptligne=$cptligne+1;
	//recherche de la qte command�e 
	$prixtot=0;
//--------a prendre du contart------
	$reqartbc='select * from contd where contcod='.$contcod.' and contexe='.$contexe.' and 
	exenum='.$exenum.' and artcod='.$artcod;
	$curartbc= odbc_exec($cnx,$reqartbc);
	
//	$qteart=(int)(odbc_result($curartbc,5));
	$udart=odbc_result($curartbc,12);
	$puht=odbc_result($curartbc,9);

//echo $puht;
//	$tva=odbc_result($curartbc,8);
//	$remise=odbc_result($curartbc,10);
//	$dl=odbc_result($curartbc,9);


//------chercher quel type de march�e Local ou etranger------
$req_le1='select * from contd where contcod='.$contcod.' and contexe='.$contexe;
$res_le1= odbc_exec($cnx,$req_le1);
if ( odbc_num_rows($res_le1))
	{
	$req_qte='select olqte from old where contcod='.$contcod.' and contexe='.$contexe.' and olcod='.$olcod.' and olexe='.$olexe.' and artcod='.$artcod;
	}
$req_le2='select * from contetrd where contcod='.$contcod.' and contexe='.$contexe;
$res_le2= odbc_exec($cnx,$req_le2);
if ( odbc_num_rows($res_le2))
{
	$req_qte='select olqte from oletrd where contcod='.$contcod.' and contexe='.$contexe.' and olcod='.$olcod.' and olexe='.$olexe.' and artcod='.$artcod;
}

//	$req_qte='select olqte from old where contcod='.$contcod.' and contexe='.$contexe.' and olcod='.$olcod.' and olexe='.$olexe.' and //artcod='.$artcod;
	//$res_qte= odbc_exec($cnx,$req_qte);
	//$qteart=(int) odbc_result($res_qte,1);
	$prixtot=$puht*$qteres;
	
	//if ($obs==' ') $obs='&nbsp;';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart);
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib1 = odbc_result($curart,24);
		$artlib=substr($artlib1,0,25);	
		$udart = odbc_result($curart,6);	
	}
	
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	if (odbc_fetch_row($curud))     
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	}
	//liste de references de l article 
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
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
		$const[$ct][2] =odbc_result($curconst1,3);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
/*	
	// la selection des DAPP par article :
	$reqdap1='select dpcod, dpexe from bcetre where bcexe = '.$olexe.' and bccod='.$olcod;
	$curdap1= odbc_exec($cnx,$reqdap1 );
	$dpcod= odbc_result($curdap1,1);
	$dpexe= odbc_result($curdap1,2);
	//echo "dp".$dpcod."exe".$dpexe;
	//DAPP
	$reqdap='select dapcod, dapexe from dpetrd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and  artcod='.$artcod;
	$curdap= odbc_exec($cnx,$reqdap );
	$dapcod= odbc_result($curdap,1);
	$dapexe= odbc_result($curdap,2);
*/	
	$cptligne=$cptligne + $nbct - 1;
	//$name="codart".$seq;
	echo '<tr><td width="3%">'.$seqart.'</td>';
	//<td>'.$dapcod.'</td><td>'.$dapexe.'</td>';
	echo '<td width="11%" align="right">'.$artcod.'</td>';
	echo '<td width="25%"><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td><font size="-1">'.$const[$i][1].' : '.$const[$i][2].'</font></td></tr>';
	}
	echo '</table></td>';
	echo '<td width="27%"><font size="-1">'.$artlib.'</font></td>';
	if($udart==01) echo '<td width="5%" align="center">'.$n1.'</td>';
	else echo '<td width="5%" align="center">'.$n1.'-'.$n2.'</td>';
	//echo '<td width="07%" align="right">'.$qteart.'</td>';
	  echo '<td align="right">'.$qteres.'</td>';
	//echo '<td align="right">'.$qtesp.'</td>';
	//echo '<td align="right">'.$qteanom.'</td>';
	//echo '<td align="right">&nbsp;'.$typanom.'</td>';
	?>
	 <td align="right"><?php echo number_format($puht,3,',','.');?></td> 
	<!--<td align="right"><?php // echo number_format($prixtot,3,',','.');?></td>-->

	<?php 
	//echo '<td width="20%">'.$obs.'&nbsp;</td>';
echo '</tr>';
}
?>
      </table>
   </td>
  </tr>
</table>
<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=18-$cptligne;
//echo $rest;
for ($compt=1; $compt < $rest; $compt++)
{
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>
<table width="95%" align="center">
<tr><td width="100%">
<br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">

<tr><td width="20%" rowspan="2"><table width="100%">
  <tr>
  <td><strong>Agent</strong> : </td>
</tr><tr>
  <td>&nbsp;</td>
</tr>
  <tr>
    <td><strong>Re&ccedil;ue le : </strong></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
</table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Magasin </strong></td>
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
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td width="32%" ><strong>Service </strong></td>
    </tr>
    <tr>
      <td><strong>Gestion du district</strong></td>
    </tr>
    <tr><td>&nbsp;</td>
    </tr>
	<tr><td>&nbsp;</td>
	</tr>
  </table></td>
 
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Service </strong></td>
    </tr>
    <tr>
      <td><strong>Comptabilit&eacute; tiers </strong></td>
    </tr>
    
    <tr>
      <td width="32%">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table></td>
  <td width="20%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Observations</strong></td>
    </tr>
    //<tr>
     // <td>&nbsp;</td>
    //</tr>
    <tr><td>&nbsp;</td></tr>
    <tr><td>&nbsp;</td></tr>
  </table>  </td>
 </tr>
</table>

</td></tr>
</table>
<p>&nbsp;</p>
<?php } ?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
 //	window.location ='./gen_be_gasoil.php';
</script>
</html>