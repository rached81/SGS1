<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Ajout DP etr</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">

<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(cod,exe) { 
window.location = 'nouv_dpd_etr.php?code='+cod+'&exedp='+exe;
}
function JSActualiser(cod,exe) { 
window.location ='nouv_dpd_etr.php?code='+cod+'&exedp='+exe;
}
function JSRetour() { 
window.location='ges_dp_etr.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_etr.php?code='+code+'&exedp='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_art_etr.php?code='+code+'&exedp='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

function Supprimerfrs(code,exe,frs)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce fournisseur de la DP ?');
 if(resultat==1)
 {
  window.location='supp_dp_frs_etr2.php?code='+code+'&exedp='+exe+'&frs='+frs;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<?php $exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedp= $_REQUEST['exedp'];
$code=$_REQUEST['code'];
//r&eacute;cup&eacute;rer la discription de la DP
$reqdp="select * from dpetre where dpexe = ".$exedp." and dpcod=".$code;
$curdp= odbc_exec($cnx,$reqdp);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdp);
if ( $row_Recordset1 != null ) 
{
	
	$coddp =odbc_result($curdp,1);
	$exedp =odbc_result($curdp,2);
	$tachcod =odbc_result($curdp,9);
	$etbcod =odbc_result($curdp,4);
	$joucod =odbc_result($curdp,5);
	$dpdate =odbc_result($curdp,3);
	$drep =odbc_result($curdp,12);
	$datelim =odbc_result($curdp,14);
	$mliv =odbc_result($curdp,11);
	$mpai =odbc_result($curdp,10);
	$codoper =odbc_result($curdp,7);
	$exeoper =odbc_result($curdp,8);
	$tabdapp=array();
	$tabdap1=array();
	$tabart=array();
	$a=substr($dpdate,0,4);
	$m=substr($dpdate,4,2);
	$j=substr($dpdate,6,2);
	//$dlimit=date("d/m/Y",mktime(0,0,0,$m,($j+$drep),$a));
	$dlimit=substr($datelim,6,2).'/'.substr($datelim,4,2).'/'.substr($datelim,0,4);

	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	$selectdapp="select * from dpdappetr where dpexe = ".$exedp." and dpcod=".$code." order by dapnum";
	//echo $reqopr;
	$curdapp= odbc_exec($cnx,$selectdapp);
	$k=0;
	while (odbc_fetch_row($curdapp))
	{
	$tabdapp[$k][1] = odbc_result($curdapp,3);
	$tabdapp[$k][2] = odbc_result($curdapp,4);
	$k =$k+1;
	}
	$nbdap=$k;
}

if(isset($_POST['ajoutart']))
{
	$nb1=$_POST['nbajout'];
	//echo $nb1;
	for ($k=1; $k<=$nb1; $k++)
	{
		$chekart="checkbox".$k;
		isset($_POST[$chekart]) ? $artajou = $_POST[$chekart] : $artajou = '0';
		if($artajou != '0')
		{
			$artchoix=split('-',$artajou);
			// v&eacute;rifier si l'article existe d&eacute;jas dans la DP
			$artsel="select count(*) from dpetrd where dpexe = ".$exedp." and artcod =".$artchoix[0]." and dpcod=".$code;
			$curartsel= odbc_exec($cnx,$artsel);
			$nbsel =odbc_result($curartsel,1);
			if ($nbsel==0)
			{
			// insertion de larticle dans le detail de la DP
				$ajoutart="select * from dapd where dapexe = ".$artchoix[2]." and artcod =".$artchoix[0]." and dapcod=".$artchoix[1];
				$curajoutart= odbc_exec($cnx,$ajoutart);
				$row_Recordajoutart = odbc_fetch_row($curajoutart);
				if ( $row_Recordajoutart != null ) 
				{
					$qteart =odbc_result($curajoutart,5);
					$udart =odbc_result($curajoutart,7);
					$refart1 =odbc_result($curajoutart,8);
					//--amelioration
					$req_type_dap="select * from dape where dapexe = ".$artchoix[2]." and dapcod=".$artchoix[1];
					$res_type_dap= odbc_exec($cnx,$req_type_dap);
					$type_dap=odbc_result($res_type_dap,3);
					//--------------
					$insertart="insert into dpetrd values (".$code." , ".$exedp." , ".$artchoix[1]." , ".$artchoix[2]." , ".$artchoix[0]." , ".$udart.", 0,".$qteart.", '".$refart1."')";
					$curinsertart= odbc_exec($cnx,$insertart);
if ($type_dap==2)
{
					$reqmajdappd="update dapd set etboncod= 7 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2]." and artcod =".$artchoix[0];
					$curmajdappd= odbc_exec($cnx,$reqmajdappd);
}
else
{
					$reqmajdappd="update dapd set etboncod= 72 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2]." and artcod =".$artchoix[0];
					$curmajdappd= odbc_exec($cnx,$reqmajdappd);
}
					//*********************************************
					//Mettre a jour la DAppEntete
					//*********************************************
					$reqnbdap="select count(*) from dapd where dapcod=".$artchoix[1]." and dapexe=".$artchoix[2]." and etboncod=1";
					$curnbdap= odbc_exec($cnx,$reqnbdap);
					$nbinst=odbc_result($curnbdap,1);
					
					$reqnbdaptot="select count(*) from dapd where dapcod=".$artchoix[1]." and dapexe=".$artchoix[2];
					$curnbdaptot= odbc_exec($cnx,$reqnbdaptot);
					$nbdaptot=odbc_result($curnbdaptot,1);
					if($nbinst == 0)
						$reqmajdap="update dape set etboncod= 7 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
					else
						if($nbdaptot >= $nbinst)
						// la DAPP est en cours de classement dans les Demandes de Prix
						$reqmajdap="update dape set etboncod= 3 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
						else
						$reqmajdap="update dape set etboncod= 1 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
					
				}
			}
			else
			{
			// article existe d&eacute;jas  dans le detail de la DP
			?>
				<script language="javascript">
				alert ('Article d&eacute;jà choisi');
				</script>
			<?php }
			// modification de l'&eacute;tat de la DAPP:
			$artnbdp="select count(*) from dpetrd where dpexe = ".$exedp." and dpcod=".$code." and dapexe = ".$artchoix[2]." and dapcod=".$artchoix[1];
			$curnbdp= odbc_exec($cnx,$artnbdp);
			$nbdp1 =odbc_result($curnbdp,1);
			$artnbdapp="select count(*) from dapd where dapexe = ".$artchoix[2]." and dapcod=".$artchoix[1]." and etboncod = 1";
			$curnbdapp= odbc_exec($cnx,$artnbdapp);
			$nbdapp1 =odbc_result($curnbdapp,1);
			if($nbdapp1==0)
			{
				// mettre à jour le code etat de la dapp à 7
				$reqmajdapp="update dape set etboncod= 7 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
			}
			else
			{
				// mettre à jour le code etat de la dapp à 1
				$reqmajdapp="update dape set etboncod= 1 where dapcod =".$artchoix[1]." and dapexe=".$artchoix[2];
			}
			$curmajdapp= odbc_exec($cnx,$reqmajdapp);
		}
	}
	if($nbopr==0)
		$reqopr="insert into operat values(".$codoper.", '".$dateacc1."','dpe','".$login."', 'm',".$exeoper.")";
	else 
		$reqopr="update operat set opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$codoper." and opetyp='m' and opeexe=".$exeoper;
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	
	
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de Demande de Prix etrang&eacute;e </p>
  </div></td>
</tr>
<tr><td>
<table width="90%" align="center">
  <tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="100%">	
  <tr>
    <td width="16%"><span class="Libelle"> Num : </span></td>
    <td width="13%">
	<input type="text" name="code1" value="<?php echo $code;?>" disabled="disabled" size="10"/>	</td><td width="4%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $code;?>"/>
	<td width="19%"><span class="Libelle">Exercice :</span></td>
	<td width="15%"><input type="text" name="exe" size="10" value="<?php echo $exedp;?>" disabled="disabled"/></td>
	<td width="4%">&nbsp;</td>
    <td width="17%"><span class="Libelle">Date :</span></td>
    <td width="12%"><input type="text" name="datea" value="<?php echo $j.'/'.$m.'/'.$a; ?>" size="10" disabled="disabled"/></td>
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
	?>	</td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Journal :</span></td>
	<td><select name="jou1" disabled="disabled"/> <option value="<?php echo $joucod;?>" selected="selected"><?php echo $joucod;?></option></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">D&eacute;lais de r&eacute;ponse  :</span></td>
	<td><input type="text" name="drep" size="10" value="<?php echo $drep;?>"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Mode de livraison  :</span></td>
	<td><option value="" selected="selected"></option>	<select name="mliv" disabled="disabled"/>	
	  <?php $reqmliv="select * from modliv where mlivcod =".$mliv;
		//echo $req;
		$curmliv= odbc_exec($cnx,$reqmliv);
		$row_Recordset3 = odbc_fetch_row($curmliv);
		if ( $row_Recordset3 != null ) 
		{
			$codmliv =odbc_result($curmliv,1);
			$nommliv =odbc_result($curmliv,2);
		}
	echo "<option value=\"{$codmliv}\" selected=\"selected\">".$codmliv." - ".$nommliv."</option>";			
	?></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Mode de payement  :</span></td>
	<td><select name="mpai" disabled="disabled"/>	
	  <?php $reqmpai="select * from modpai where mpaicod =".$mpai;
		//echo $req;
		$curmpai= odbc_exec($cnx,$reqmpai);
		$row_Recordset4 = odbc_fetch_row($curmpai);
		if ( $row_Recordset4 != null ) 
		{
			$codmpai =odbc_result($curmpai,1);
			$nommpai =odbc_result($curmpai,2);
		}
	echo "<option value=\"{$codmpai}\" selected=\"selected\">".$codmpai." - ".$nommpai."</option>";			
	?></td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date limite </span></td>
	<td><input type="text" name="dlimit" size="10" value="<?php echo $dlimit;?>" disabled="disabled"/></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td>
	<fieldset>
<legend>Demande d'Approvisionnement : </legend>
 <table align="center" width="98%">
 <tr> 	
  	<td align="center"><span class="Libelle"> Num </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Type </span></td>
	<td align="center"><span class="Libelle">Magasin </span></td>
  </tr>
<?php 
$bgcolor="";
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$i=0;
for($i=0; $i<$nbdap ; $i++)
{

	$tabdap1[$i][1]=$tabdapp[$i][1];
	$tabdap1[$i][2]=$tabdapp[$i][2];	
	$reqdap="select * from dape where dapcod=".$tabdapp[$i][1]." and dapexe =".$tabdapp[$i][2];
	//echo $reqdap;
	$curdap= odbc_exec($cnx,$reqdap);
	$row_Recordsetdap = odbc_fetch_row($curdap);
	if ($row_Recordsetdap != null) 
	{
		$coddap =odbc_result($curdap,1);
		$exedap =odbc_result($curdap,2);
		$tachdap =odbc_result($curdap,3);
		$dapdate =odbc_result($curdap,8);
		//$urgent =odbc_result($curdap,10);
		$aa=substr($dapdate,0,4);
		$mm=substr($dapdate,4,2);
		$jj=substr($dapdate,6,2);
		$mag =odbc_result($curdap,11);
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
?>
  		<tr bgcolor="<?php echo $bgcolor;?>">
  		<td><?php echo $coddap;?></td>
		<td><?php echo $exedap?></td>
		<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
		<td>
		<input type="hidden" name="<?php echo $dapc[$i];?>" value="<?php echo $coddap;?>"/>
  		<input type="hidden" name="<?php echo $dape[$i];?>" value="<?php echo $exedap;?>"/>
<?php 
		$reqtypdap="select * from TYPACHAT where tachacod =".$tachdap;
		$curtypdap= odbc_exec($cnx,$reqtypdap );
		$row_Recordsetdap = odbc_fetch_row($curtypdap);
		if ( $row_Recordsetdap != null ) 
		{
			$codtypdap =odbc_result($curtypdap,1);
			$nomtypdap =odbc_result($curtypdap,2);
		}
		echo $nomtypdap;			
?>	
		</td><td><?php echo $mag;?></td>
		</tr>
<?php }
	//$i++;
}
$nb = $i;		
?>
</table>
</fieldset>
</td></tr>
<?php // comptage des articles dejas existants dans la DP
$reqnb="select count(*) from dpetrd where dpcod =".$coddp." and dpexe=".$exedp;
$curnb= odbc_exec($cnx,$reqnb );
$row_Recordsetnb = odbc_fetch_row($curnb);
$nbart =odbc_result($curnb,1);
echo '<input type="hidden" name="nbart" value="'.$nbart.'"/>';
$seq=1;
if ($nbart > 0)
{
	$back_color = "#B5CDE6" ;                         
	$back_color2= "#CCCCCC" ;                         
	$bgcolor = $back_color2;
	?>
	<tr><td>
	<fieldset>
	<legend>Articles command&eacute;s : </legend>
 	<table align="center" width="98%">
 	<tr align="center">
	<td width="2%">&nbsp;</td>
	<td width="2%"><span class="Libelle"> N&deg;</span></td>
	<td width="5%"><span class="Libelle"> Num DAPP </span></td>
	<td width="7%" align="center"><span class="Libelle"> Exercice DAPP</span></td>
 	<td width="10%"><span class="Libelle"> Code</span></td>
 	<td width="18%"><span class="Libelle"> R&eacute;f&eacute;rence</span></td>
 	<td width="32%"><span class="Libelle"> D&eacute;signation</span></td>
	 <td width="5%"><span class="Libelle"> UD </span></td>
	 <td width="9%" align="center"><span class="Libelle"> Qt&eacute; command&eacute;e</span></td>
	</tr>
 <?php $reqart="select * from dpetrd where dpcod =".$coddp." and dpexe=".$exedp;
	$curart= odbc_exec($cnx,$reqart );
	$const=array();
	while (odbc_fetch_row($curart))
	{
	$dapcod = odbc_result($curart,3);
	$dapexe = odbc_result($curart,4);
	$artcod = odbc_result($curart,5);
	$ud = odbc_result($curart,6);
	$qtecom = odbc_result($curart,8);
	$qtecom1 = (int)($qtecom);
	$update='update dpetrd set dpseq ='.$seq.' where dpexe = '.$exedp.' and dpcod='.$code.' and artcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	
	$reqlib="select * from art where artcod =".$artcod;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);
	if ( $row_Recordsetlib != null ) 
	{
		$artlib = odbc_result($curlib,24);
	}
	/*$reqref="select ref from refart where artcod =".$artcod." and construct =1";
	$curref= odbc_exec($cnx,$reqref );
	$row_Recordsetref = odbc_fetch_row($curref);
	if ( $row_Recordsetref != null ) 
	{
		$refart = odbc_result($curref,1);
	}
	*/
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
	//echo $nbct;
	$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
	echo '<tr bgcolor="'.$bgcolor.'" ><td><a href="Javascript:SupprimerArt('.$coddp.','.$exedp.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td>';
	echo '<td>'.$seq.'</td><td>'.$dapcod.'</td><td>'.$dapexe.'</td><td>';
	echo $artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	
	//echo '<td>'.$refart.'</td>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	echo '</table></td>';
	echo '<td>'.$artlib.'</td>';
	$requd="select * from udist where udcod =".$ud;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordsetud = odbc_fetch_row($curud);
	if ( $row_Recordsetud != null ) 
	{
		$udlib = odbc_result($curud,2);
		$udtail =odbc_result($curud,4);
	}
	if($ud==01) echo '<td>'.$udlib.'</td>';
	else echo '<td>'.$udlib.'-'.$udtail.'</td>';
	/*$reqqte="select qtecom from dapd where dapcod =".$dapcod." and dapexe=".$dapexe." and artcod=".$artcod;
	$curqte= odbc_exec($cnx,$reqqte );
	$row_Recordsetqte = odbc_fetch_row($curqte);
	if ( $row_Recordsetqte != null ) 
	{
		$artqte = odbc_result($curqte,1);
		$artqte1 = (int)($artqte);
	}*/
	echo '<td align="right">'.$qtecom1.'</td>';
	echo '</tr>';
	$seq +=1;
	}
 ?>
 </table></fieldset></td></tr>
 <?php }
 $nbajoutart=0;
 for($k=0;$k<$nb; $k++)
 {
 	$tabart[$k][1]=$tabdap1[$k][1];
	$tabart[$k][2]=$tabdap1[$k][2];
	$reqajou2="select count(*) from dapd where dapcod =".$tabdap1[$k][1]." and dapexe=".$tabdap1[$k][2]." and artcod NOT IN (select artcod from dpetrd where dpcod =".$code." and dpexe =".$exedp.") and etboncod = 1";
	//echo $reqajou2;
	$curajou2= odbc_exec($cnx,$reqajou2);
	$row_Recordsetajout2 = odbc_fetch_row($curajou2);
	$nbajouter =odbc_result($curajou2,1);
	$nbajoutart=$nbajoutart + $nbajouter;
	//echo 'bb'.$nbajouter.'aa'.$nbajoutart; 
}
if(	$nbajoutart!=0)
{
 ?>
 <tr><td>
 <fieldset>
<legend>Ajout d'article : </legend>
 <table align="center" width="98%">
 <tr><td width="1%"> <span class="Libelle"></span></td>
 <td width="5%" align="center"><span class="Libelle">DApp</span></td>
 <td width="8%" align="center"><span class="Libelle">Exercice</span></td>
 <td width="12%" align="center"><span class="Libelle">Code article</span></td>
 <td width="20%" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
 <td width="47%" align="center"><span class="Libelle">Nom article</span></td>
 <td width="7%" align="center"><span class="Libelle">Quantit&eacute;</span></td>
 </tr>
 <?php $nbajout=0;
 $numart=1;
 for($k=0;$k<$nb; $k++)
 {
 	$tabart[$k][1]=$tabdap1[$k][1];
	$tabart[$k][2]=$tabdap1[$k][2];
	$reqajou="select * from dapd where dapcod =".$tabdap1[$k][1]." and dapexe=".$tabdap1[$k][2]." and artcod NOT IN (select artcod from dpetrd where dpcod =".$code." and dpexe =".$exedp.") and etboncod = 1 ";
	//echo $reqajou;
	$curajou= odbc_exec($cnx,$reqajou );
	//$row_Recordsetajou = odbc_fetch_row($curajou);
	$const=array();
	
	while ( odbc_fetch_row($curajou)) 
	{
		$art = odbc_result($curajou,3);
		$qte = odbc_result($curajou,5);
		$qte1 = (int)($qte);
		$tabart[$k][3]=$art;
		$tabart[$k][4]=$qte;
		$reqlib1="select * from art where artcod =".$art;
		$curlib1= odbc_exec($cnx,$reqlib1 );
		$row_Recordsetlib1 = odbc_fetch_row($curlib1);
		if ( $row_Recordsetlib1 != null ) 
		{
			$artlib1 = odbc_result($curlib1,24);
		}
		/*$reqref1="select ref from refart where artcod =".$art." and construct =1";
		$curref1= odbc_exec($cnx,$reqref1 );
		$row_Recordsetref1 = odbc_fetch_row($curref1);
		if ( $row_Recordsetref1 != null ) 
		{
			$refart1 = odbc_result($curref1,1);
		}*/
		// les refernces de l'article
		$ct=1;
		$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$art." and refart.etatcod=1";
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
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$art." and refart.etatcod=1";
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
		$checkbox="checkbox".$numart;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$tabart[$k][3]=$art.'-'.$tabart[$k][1].'-'.$tabart[$k][2].'" id="'.$checkbox.'" ></td>';
  		echo '<td>'.$tabart[$k][1].'</td>';
		echo '<td>'.$tabart[$k][2].'</td>';
		echo '<td>'.$art.'</td>';
		echo '<td><table>';
		for ($i=1;$i<=$nbct;$i++)
		{
			echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
		}
		echo '</table></td>';
		echo '<td>'.$artlib1.'</td>';
		echo '<td align="right">'.$qte1.'</td></tr>';
		$numart+=1;
		//$nbajout+=1;
	}
	
 }
 
 ?>
 <input type="hidden" name="nbajout" value="<?php echo $numart;?>"/>
 <tr><td></td><td></td>
 <td><input type="submit" name="ajoutart" value="Ajouter"/></td>
 <td><input type="submit" name="annuler" value="Annuler ajout" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exedp;?>);"/></td><td></td><td></td><td></td>
 </tr>
 </table>
 </fieldset>
 </td></tr>
 <?php }
 // si on a dejas une liste des fournisseurs
$reqfrs="select count(*) from dpfrsetr where dpcod=".$code." and  dpexe=".$exedp;
//echo 'req'.$reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs);
$nbfr=odbc_result($curfrs,1);
if($nbfr>0)
{
 ?>
 <tr><td>
 <fieldset>
<legend>Liste des fournisseurs : </legend>
 <table width="100%">
 <tr align="center">
	 <td width="2%">&nbsp;</td>
	 <td width="2%"><span class="Libelle"> N&deg;</span></td>
	 <td width="10%"><span class="Libelle"> Code Fournisseur </span></td>
	 <td width="50%"><span class="Libelle">Raison sociale </span></td>
	 <td width="10%"><span class="Libelle"> T&eacute;l&eacute;phone </span></td>
	 <td width="10%"><span class="Libelle"> Fax </span></td>
	 <td width="5%"><span class="Libelle"> Standad </span></td>
	 <td width="5%"><span class="Libelle"> Pli Ferm&eacute;e </span></td>
 </tr>
 <?php // liste des fournisseurs
 $reqfrs1="select * from dpfrsetr where dpcod=".$code." and  dpexe=".$exedp;
 //echo $reqfrs;
 $curfrs1= odbc_exec($cnx,$reqfrs1);
 $seqfrs=1;
 while (odbc_fetch_row($curfrs1))     
	{
		$cod1 =odbc_result($curfrs1,3);
		$reqdet="select * from frs where frscod=".$cod1;
	//echo $reqfrs;
		$curdet= odbc_exec($cnx,$reqdet);
		$nom1 =odbc_result($curdet,2);
		$tel1 =odbc_result($curdet,5);
		$fax =odbc_result($curdet,6);
		$nbfr=$nbfr+1;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		?>
		<tr bgcolor="<?php echo $bgcolor;?>">
	<td><a href="Javascript:Supprimerfrs(<?php echo $code;?>,<?php echo $exedp;?>,<?php echo $cod1;?>)"><img src="../images/x_1.gif" border="0"></a></td><td><?php echo $seqfrs;?></td>
	<td><?php echo $cod1;?></td><td><?php echo $nom1;?></td><td><?php echo $tel1;?></td><td><?php echo $fax;?></td>
	<?php echo '<td><a href="edite_dp_etr.php?code='.$code.'&exedp='.$exedp.'&frs='.$cod1.'" target="_blank">Imprimer</a></td>'; ?>
<!---->
	<?php echo '<td><a href="edite_dp_etr_pf.php?code='.$code.'&exedp='.$exedp.'&frs='.$cod1.'" target="_blank">Imprimer</a></td>'; ?>
	</tr>
	<?php $seqfrs+=1;
	}
 ?>
 </table>
 </fieldset>
 </td></tr>

<?php }
 ?> 

	<tr><td align="center">
	<table>
	<tr>
	<td><input type="button" name="supprimer" value="Supprimer DP" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
	
	<td><input type="button" name="frs" value="Liste Fournisseurs" onClick="Javascript:ouvrir(<?php echo $code;?>,<?php echo $exedp;?>)"/></td>
	<td><input type="button" name="actualiser" value="Actualiser" onClick="Javascript:JSActualiser(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler(<?php echo $code;?>,<?php echo $exedp;?>);"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>


</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table></body>
<script lang="javascript">
function ouvrir(codedp,exedp)
	{
	window.open('dp_rech_frs_etr.php?codedp='+codedp+'&exedp='+exedp,'Liste','toolbar=1,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=600,height=550,left=500,top=50');
	//alert('test');
	
	//window.location.reload();
//	window.location = 'nouv_dpd_etr.php?code='+cod+'&exedp='+exe;
	}
</script>