<?php
include("../connect.php");
require("../verif1.php");

$dateacc =date("d/m/Y");

$exedap=$_REQUEST['exedap'];
$code=$_REQUEST['code'];
?>
<head>
<title>Edite DApp</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<body background="../images/sigle.gif">

<?php 
	//-----identifier le profil de l'utlisateur-----
	$req_pro="select * from util where utilog='".$_SESSION['login']."'";
	$res_pro= odbc_exec($cnx,$req_pro);
	$prof=odbc_result($res_pro,9);

$req="select * from dape where dapexe = ".$exedap." and dapcod=".$code;
$curdap= odbc_exec($cnx,$req);
$row_Recordset1 = odbc_fetch_row($curdap);
	if ( $row_Recordset1 != null ) 
	{
		//les variables de session
		$coddap =odbc_result($curdap,1);
		$exedap =odbc_result($curdap,2);
		$tachcod =odbc_result($curdap,3);
		$etbcod =odbc_result($curdap,4);
		$joucod =odbc_result($curdap,5);
		$dapdate=substr(odbc_result($curdap,8),6,2).'/'.substr(odbc_result($curdap,8),4,2).'/'.substr(odbc_result($curdap,8),0,4);
		$urgent =odbc_result($curdap,10);
		$mag =odbc_result($curdap,11);
		$exo =odbc_result($curdap,12);
		
	}
	$reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	$reqnbr='select count(*) from dapd where dapexe = '.$exedap.' and dapcod='.$code;
	$curnbr= odbc_exec($cnx,$reqnbr );
	$row_Recordsetnbr = odbc_fetch_row($curnbr);
	$nb=odbc_result($curnbr,1);
	$nbpage=($nb-($nb%13))/13 + 1;
	
for($cpt=1;$cpt<=$nbpage;$cpt++)
{
$cptligne=0;
$debut=(($cpt-1)*13) + 1;
$fin=$cpt*13; 
?>
<table width="100%"><tr>
  <td align="left" width="23%"><span class="noir_14">Direction Gestion des Stocks</span></td>
  <td rowspan="2" align="center" width="47%"><samp class="Titre_bleu">
  <?php  if ($urgent==0) echo "<p>Demande d'Approvisionnement</p>"; 
  else echo "<p>Demande d'Approvisionnement Urgente</p>";?> </samp>  </td>
  <td width="10%"><span class="noir_14"> Edit&eacute;e le : </span></td>
  <td width="17%"><span class="noir_14"><?php echo $dateacc;?></span></td>
</tr>
  <tr>
    <td align="left"><span class="noir_14">Division GES</span></td>
    <td colspan="2"><span class="noir_14">Agent : <?php echo $_SESSION['login'];?></span></td>
  </tr>
  <tr>
    <td align="left"><span class="noir_14"><?php if ($prof == 16) { ?>Service Fourniture de bureau<?php }else {?>Service Gestion<?php }?></span></td>
    <td align="center" width="47%"><samp class="Titre_bleu"><?php echo $coddap.'/'.$exedap;?></samp></td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<br>
<table align="center" width="100%">	
  <tr>
    <td width="23%"><span class="noir_16"><strong> Exercice: </strong></span></td>
    <td width="25%"><?php echo $exedap;?>	</td>
    <td width="2%">&nbsp; </td>
	<td width="28%"><span class="noir_16"><strong>Page : </strong></span></td>
	<td width="22%"><?php echo $cpt.'/'.$nbpage;?></td>
	</tr>
	<tr>
	<td><span class="noir_16"><strong>Type DApp:</strong></span></td>
	<td><?php echo $nomtyp;	?>	</td>
	<td>&nbsp;</td>
	<td><span class="noir_16"><strong>Date de cr&eacute;ation DApp:</strong></span></td>
	<td><?php echo $dapdate; ?></td>
	</tr>
	<tr>
	  <td><strong>Magasin demandeur: </strong></td>
	  <td><?php echo $mag;?></td>
	  <td>&nbsp;</td>
	  <td><strong>Nature : </strong></td>
	  <td><?php if($exo==1) echo 'Exonor&eacute;e'; else echo 'Normale';?></td>
	  </tr>
	</table>
<br>
      <table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
        <tr align="center">
			<td width="03%"><span class="noir_16"><strong> N&deg;</strong></span></td>
			<td width="08%"><span class="noir_16"><strong> Code art</strong></span></td>
			<td width="12%"><span class="noir_16"><strong> R&eacute;f&eacute;rence</strong></span></td>
			<td width="20%"><span class="noir_16"><strong> D&eacute;signation</strong></span></td>
			<td width="03%"><span class="noir_16"><strong> U.D</strong></span></td>
			<td width="07%"><span class="noir_16"><strong> Qt&eacute; prop</strong></span></td>
			<td width="07%"><span class="noir_16"><strong> Qt&eacute; &agrave; comm</strong></span></td>
			<td width="10%"><span class="noir_16"><strong>Observations</strong></span></td>
		</tr>

        <?php $const=array();
$req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' and artseq<='.$fin.' and artseq >='.$debut.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qtecom= (int)(odbc_result($cur2,5));
	$seqart= odbc_result($cur2,4);
	$ref= odbc_result($cur2,8);
	$obs= odbc_result($cur2,10);
	$cptligne=$cptligne+1;
	if ($obs==' ') $obs='&nbsp;';
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart);
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib1 = odbc_result($curart,24);
		$artlib=trim($artlib1);
		$artss= (int)(odbc_result($curart,5));
		$artsa= (int)(odbc_result($curart,4));
	}
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = (int)(odbc_result($curstk,1));	
	//*************************************************
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	if (odbc_fetch_row($curud))     
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	}
		$ct=1;
	//liste de references de l article 
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = odbc_result($curconst,3);
		$const[$ct][3] = odbc_result($curconst,1);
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
		$const[$ct][3] = odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	$cptligne=$cptligne + $nbct - 1;
	//$name="codart".$seq;
	echo '<tr><td align="center" width="3%">'.$seqart.'</td>';
	echo '<td width="08%">'.$artcod.'</td>';
	echo '<td width="12%"><table>';
	
	for ($i=1;$i<=$nbct;$i++)
	{
		if(($mag==01)||($mag==02))
		echo '<tr><td>'.$const[$i][2].'</td></tr>';
		else
		{
			if($const[$i][3]==51)
			echo '<tr><td>'.$const[$i][2].'</td></tr>';
			else
			echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
		}
	}
	echo '</table></td>';
	echo '<td width="20%"><font size="-1">'.$artlib.'</font></td>';
	if($udart==01) echo '<td align="center" width="3%">'.$n1.'</td>';
	else echo '<td align="center" width="3%">'.$n1.'-'.$n2.'</td>';
	echo '<td width="07%" align="right">'.str_replace(".", ",",$qtecom).'</td>';
	echo '<td width="07%">&nbsp;</td>';
	/*echo '<td align="right">'.str_replace(".", ",",$qtestk).'</td>';
	echo '<td align="right">'.str_replace(".", ",",$artsa).'</td>';
	echo '<td align="right">'.str_replace(".", ",",$artss).'</td>';
	echo '<td align="right">0</td>';
	echo '<td align="right">0</td>';
	echo '<td align="right">0</td>';*/
	echo '<td width="10%"><font size="-1">'.$obs.'&nbsp;</font></td>';
echo '</tr>';
}
?>
      </table>

<table>
<tr><td>&nbsp;</td></tr>
<?php $rest=14-$cptligne; //20 //18
//echo $rest;
for ($compt=1; $compt < $rest; $compt++)
{
echo '<tr><td>&nbsp;</td></tr>';
}
?>
</table>

<br>
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<?php if($urgent==0)
{
?>
<tr><td width="15%" rowspan="2">
	<table width="100%">
		<tr>
			<td><strong> Service</strong></td>
		</tr>
		<tr>
			<td><strong>Gestion des Stocks</strong></td>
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

	<td width="15%" rowspan="2" valign="top">
	<table width="100%">
		<tr>
			<td><strong>Division GES</strong></td>
		</tr>
	</table>
	</td>

	<td width="15%" rowspan="2" valign="top">
	<table width="100%">
		<tr>
			<td><strong>Directeur Gestion <br>des stocks</strong></td>
		</tr>
	</table>
	</td>


  <td width="15%" rowspan="2" valign="top"><table width="100%">
    <tr>
      <td><strong>Service des Achats</strong></td>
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
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>
  </td>
  
	<td width="15%" rowspan="2" valign="top">
	<table width="100%">
		<tr>
			<td><strong>Division des Achats </strong></td>
		</tr>
	</table>
	</td>
<td width="15%" rowspan="2" valign="top">
	<table width="100%">
		<tr>
			<td valign="top"><strong>Direction des Achats et March&eacute;s</strong></td>
		</tr>
</table>
</td>

</tr>
<?php }
else
{
?>
<tr><td width="50%" rowspan="2"><table width="100%"><tr>
  <td><strong>Service  </strong></td>
</tr><tr>
  <td><strong>&nbsp;Gestion des stocks</strong></td>
</tr>
  <tr><td>&nbsp;</td></tr>
  <tr><td>&nbsp;</td></tr>
  <tr><td>&nbsp;</td></tr>
  <tr><td>&nbsp;</td></tr>
</table></td>
    <td width="50%" rowspan="2"><table width="100%">
    <tr>
      <td><strong>Service </strong></td>
    </tr>
    <tr><td><strong>&nbsp;Achats</strong></td></tr>
    <tr><td>&nbsp;</td></tr>
    <tr><td>&nbsp;</td></tr>
    <tr><td>&nbsp;</td></tr>
    <tr><td><font size="-2">&nbsp;</font></td></tr>
  </table>
  </td>
 </tr>
<?php } ?>
</table>
<p>&nbsp;</p>
<?php } ?>
</body>
<script language="JavaScript" type="text/JavaScript">
	window.print();
</script>
</html>