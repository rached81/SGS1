<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exedp= $_SESSION['exe'];
?>
<head>
<title>Ajout DP Etanger</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler(cod,exe) { 
window.location = 'nouv_dp_etr.php';
}
function JSRetour() { 
window.location='ges_dp_etr.php';
}
function Cocher(nbr,bol)
{			
	for(i=1;i<=nbr;i++)
	{	
	ch = 'checkbox' + i;
	document.getElementById(ch).checked=bol;		
	}
}
</script>
</head>

<?php if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
$typdp=$_POST['typdp'];
$jou=$_POST['jou'];
//$mliv=$_POST['mliv'];
//$mpai=$_POST['mpai'];
$codop=$_POST['codop'];
$drep=$_POST['drep'];
$nbdapp=$_POST['nbdapp'];
$aa=substr($dateacc,6,4);
$mm=substr($dateacc,3,2);
$jj=substr($dateacc,0,2);
//echo $dateacc;
//echo $jj.'/'.$mm.'/'.$aa.'///////';
$dlimit=date("Ymd",mktime(0,0,0,$mm,($jj+$drep),$aa));

//echo $dlimit;
//if (empty($typdp)||empty($jou)||empty($mliv)||empty($mpai)||empty($drep))
if (empty($typdp)||empty($jou)||empty($drep))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop.", '".$dateacc1."','dpe','".$login."', 'a',".$exedp.")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de Demande de prix
//	$req="insert into dpetre values (".$cod." , ".$exedp.",'".$dateacc1."',01,'".$jou."',".$exedp." , ".$codop." , ".$exedp." , ".$typdp." , ".$mpai." , ".$mliv." , ".$drep.",0,'".$dlimit."',' ')";
	$req="insert into dpetre values (".$cod." , ".$exedp.",'".$dateacc1."',01,'".$jou."',".$exedp." , ".$codop." , ".$exedp." , ".$typdp." , 0 , 0 , ".$drep.",0,'".$dlimit."',' ')";
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_dp.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	//recuperer les DAPP/ DAM correspondantes
	$listdap='';
	$cptdapp=1;
	for ($k=1; $k<=$nbdapp; $k++)
	{
		$chekdap="checkbox".$k;
		isset($_POST[$chekdap]) ? $dap = $_POST[$chekdap] : $dap = '0';
		if($dap != '0')
		{
			//if ($cptdapp == 1) $listdap=$dap;
			// insertion da la jointure entre la DP et les DAPP coch&eacute;es
			// $dap contient coddap-exedap
			$dapp=split('-',$dap);
			$coddap1=$dapp[0];
			$exedap1=$dapp[1];	
			$reqjoint="insert into dpdappetr values (".$cod." , ".$exedp." , ".$coddap1." , ".$exedap1." , ".$cptdapp.")";
			$curjoint= odbc_exec($cnx,$reqjoint );			
			//else $listdap=$listdap.';'.$dap;
			$cptdapp +=1;
		}
	}
	//echo $listdap;
	?>
	<script language="javascript">
	window.location ='nouv_dpd_etr.php?code='+<?php echo $cod;?>+'&exedp='+<?php echo $exedp;?>;
	</script>
	<?php }	
}			
}
?>
<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%">
<tr>
	<td><div align="center" class="Titre_bleu"><p>Cr&eacute;ation de Demande de Prix Etrang&eacute;</p></div><br></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="100%">	
  <tr>
    <td width="24%"><span class="Libelle"> Num : </span></td>
    <td width="20%">
<?php $req="select max(dpcod) from dpetre where dpexe = ".$exedp;
	//echo $req;
	$curcod= odbc_exec($cnx,$req);
	$row_Recordset1 = odbc_fetch_row($curcod);
	if ( $row_Recordset1 != null ) 
	{
	$cod =odbc_result($curcod,1);
	}
	$cod=$cod+1;
	?>
	<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>	</td><td width="9%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $cod;?>"/>
	<td width="24%"><span class="Libelle">Date :</span> </td>
	<td width="23%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Type :</span></td>
	<td><select name="typdp">
	<option value="02">Etrang&eacute;</option>	
	</select></td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	<td><span class="Libelle">Journal :</span></td>
	<td><select name="jou"/>
	<option value=""> </option>
	<?php $req="select * from jour where jouclo <> 1 and joutyp ='e' and jouexe=".$_SESSION['exe'];
	//echo $req;
	$curjou= odbc_exec($cnx,$req);
	if ( odbc_fetch_row($curjou) != null ) 
	{
		$codj =odbc_result($curjou,1);
		echo"<option value=\"{$codj}\">".$codj." </option>";
	}
	while (odbc_fetch_row($curjou))     
	{
		$codj =odbc_result($curjou,1);
		echo"<option value=\"{$codj}\">".$codj." </option>";
	}
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Delais de r&eacute;ponse  :</span></td>
	<td><input type="text" name="drep" size="10" maxlength="3" value="" nKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/> : Jours</td>
	</tr>
	
	<!--<tr>
	  <td><span class="Libelle">Mode de livraison  :</span></td>
	  <td>
	    <select name="mliv"/>
		<option value=""> </option>
		<?php /* $reqmliv="select * from modliv where mlivcod >= 10";
		//echo $req;
		$curmliv= odbc_exec($cnx,$reqmliv);
		while (odbc_fetch_row($curmliv))     
		{
			$codmliv =odbc_result($curmliv,1);
			$nommliv =odbc_result($curmliv,2);
			echo'<option value="'.$codmliv.'">'.$codmliv.' - '.$nommliv.' </option>';
		} */
	?>		</td>
	  <td>&nbsp;</td>
	  <td><span class="Libelle">Mode de payement  :</span></td>
	  <td><p>
	    <select name="mpai"/>
		<option value=""> </option>
		<?php /* $reqmpai="select * from modpai where mpaicod >= 10 order by mpaicod";
	//echo $req;
	$curmpai= odbc_exec($cnx,$reqmpai);
	while (odbc_fetch_row($curmpai))     
	{
		$codmpai =odbc_result($curmpai,1);
		$nommpai =odbc_result($curmpai,2);		
		echo'<option value="'.$codmpai.'">'.$codmpai.' - '.$nommpai.' </option>';
	} */
	?>
	    </td>
	  </tr>-->
	</table>
	</fieldset>
	</td></tr>
	<tr><td align="center">
	<table width="100%">
	<tr>
	<td colspan="6">
		<fieldset>
<legend>Demandes d'Approvisionnement  non encore class&eacute;e: </legend>
 <table align="center" width="98%">
  <tr>
  	<td>&nbsp;</td>
  	<td align="center"><span class="Libelle"> Num </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Type </span></td>
	<td align="center"><span class="Libelle">Magasin </span></td>
  </tr>
<?php 
$back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;

//$reqdap="select * from dape where etboncod in (1, 3) and TACHACOD=02 order by dapexe, dapcod";
$reqdap="select * from dape where etboncod in (1, 3, 71) and TACHACOD in (02,03) order by dapexe, dapcod";
$curdap= odbc_exec($cnx,$reqdap);
//echo $reqdap;
//$row_Recordset1 = odbc_fetch_row($curdap);
$i=1;
$nbart=0;
while (odbc_fetch_row($curdap)) 
{
$coddap =odbc_result($curdap,1);
$exedap =odbc_result($curdap,2);
$tachdap =odbc_result($curdap,3);
$dapdate =odbc_result($curdap,8);
//------------------------
$aa=substr($dapdate,0,4);
$mm=substr($dapdate,4,2);
$jj=substr($dapdate,6,2);
$nbart=0;
$mag =odbc_result($curdap,11);
$checkbox="checkbox".$i;
$tab[$i]=$coddap.'-'.$exedap;
$reqnbart="select count(*) from dapd where etboncod =1  and dapexe=".$exedap." and dapcod =".$coddap;
//--------
$curnbart= odbc_exec($cnx,$reqnbart);
$row_Recordnbart = odbc_fetch_row($curnbart);
$nbart =odbc_result($curnbart,1);
//tester si la dapp contient des articles ou non
if($nbart > 0)
{
$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
?>
  <tr bgcolor="<?php echo $bgcolor;?>">
  <td><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $tab[$i];?>" id="<?php echo $checkbox;?>" ></td>
  	<td><?php echo $coddap;?></td>
	<td><?php echo $exedap?></td>
	<td><?php echo $jj.'/'.$mm.'/'.$aa;?></td>
	<td>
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
	?>	</td><td><?php
			if ($mag==1)
			echo"<img src='../images/dot_bleu.gif' border='0'/>";
			else if ($mag==2)
			echo"<img src='../images/dot_vert.gif' border='0'/>";
			else if ($mag==4610)
			echo"<img src='../images/dot_jaune.gif' border='0'/>";
			else
			echo"<img src='../images/dot_rouge.gif' border='0'/>"; echo "&nbsp;" .$mag; ?></td>
	</tr>
 
	<?php $i++;
	}
	}
	$nb = $i-1;		
	?>
	
    <tr><td align="center">&nbsp;</td>
      <td align="right">&nbsp;</td>
      <td align="left"><input name="button" type="button" class="input" onClick="javascript:Cocher(<?php echo $nb;?>,false);" value="D&eacute;cocher Tout" disabled="disabled"></td>
      <td align="left"><input name="button2" type="button" class="input" onClick="javascript:Cocher(<?php echo $nb;?>,true);" value="Cocher Tout" disabled="disabled"></td>
	  <input type="hidden" name="nbdapp" value="<?php echo $nb;?>"/>
	  <input type="hidden" name="liste" value=""/>
    <td align="left">&nbsp;</td>
	<td align="left">&nbsp;</td>
  </tr>
	</table>
    </fieldset></td>
	</tr>
	<tr align="center">
	<td width="20%">&nbsp;</td>
	<td width="20%"><input type="submit" name="entete" value="Valider"/></td>
	<td width="20%"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td width="20%"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	<td width="20%">&nbsp;</td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
<script language="JavaScript" type="text/JavaScript">
function Transfert(nbr)
{
	x="";
	cpt=0;
	alert(test);
	for(j=1;j<=nbr;j++)
	{	
		ch = 'checkbox' + j;
		if(document.getElementById(ch).checked==true)		
		{
			cpt+=1;
			if(cpt>1)
			{
			x+=";";				
			}
			x+=document.getElementById(ch).value;
		}
	}
document.getElementById(liste).value=x;
}
</script>