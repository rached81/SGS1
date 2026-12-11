<?php @session_start();
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
//$datesys=date('d/m/Y');
$dateacc=date('d/m/Y');
$dateacc1 =date("Ymd");
$cod=$_REQUEST['cod'];
$reqart="select * from art where ARTCOD =".$cod;
$curart= odbc_exec($cnx,$reqart );
$codart= odbc_result($curart,1);
$artetat= odbc_result($curart,2);
$arttyp= odbc_result($curart,3);
$codgr= odbc_result($curart,10);
//parc ou non 
$reqparc="select * from grp where grpcod =".$codgr;
$curparc= odbc_exec($cnx,$reqparc );
$parc= odbc_result($curparc,7);
///
$codsgr= odbc_result($curart,9);
//$arttyp= odbc_result($curart,3);
$artdcr= odbc_result($curart,25);
$typorg= odbc_result($curart,26);
$artlib= trim (odbc_result($curart,24));
//$artetat= odbc_result($curart,2);
$artsa= odbc_result($curart,4);
$artss= odbc_result($curart,5);
$artdl= odbc_result($curart,11);
$artds= odbc_result($curart,12);
$artud= odbc_result($curart,6);
$artmges= odbc_result($curart,8);
$artttva= odbc_result($curart,20);
$artexo= odbc_result($curart,7);
$artnum= odbc_result($curart,18);
$artopecod= odbc_result($curart,22);
$artopeexe= odbc_result($curart,23);
//$artlstmag= odbc_result($curart,27);
$dimen= odbc_result($curart,27);
$artdom= odbc_result($curart,28);
$artcmoy= odbc_result($curart,29);
$artnbv= odbc_result($curart,30);
$artfodek= odbc_result($curart,31);
$selectopr="select count(*) from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
//echo $selectopr;
$curoper= odbc_exec($cnx,$selectopr);
$row_Recordnbopr = odbc_fetch_row($curoper);
$nbopr =odbc_result($curoper,1);
if ($nbopr==0)
$datem=$dateacc;
else
{
	$selectopr1="select * from operat where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
	//echo $reqopr;
	$curoper1= odbc_exec($cnx,$selectopr1);
	$row_Recordnbopr1 = odbc_fetch_row($curoper1);
	$date1 =odbc_result($curoper1,2);
	//date de dernière mise à jour
	$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
}
//recherche des references de l'article
$tabref=array();
$reqfrs="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
//echo $reqfrs;
$curfrs= odbc_exec($cnx,$reqfrs );
if(odbc_fetch_row($curfrs))     
{
	$tabrefv[1][1] =odbc_result($curfrs,1);
	$tabrefv[1][2] =odbc_result($curfrs,2);
	$tabrefv[1][3] =odbc_result($curfrs,3);
	$parc1=1;
	$i=2;
}
else
{
	$parc1=0;
	$i=1;
}
$reqfrs1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.etatcod=1";
$curfrs1= odbc_exec($cnx,$reqfrs1);

while(odbc_fetch_row($curfrs1))     
{
	$tabref[$i][1] =odbc_result($curfrs1,1);
	$tabref[$i][2] =odbc_result($curfrs1,2);
	$tabref[$i][3] =odbc_result($curfrs1,3);
	$i++;
}
$nbref=$i-1;
//echo 'nbref'.$nbref;
?>
<head>
<title>Mise a jour article </title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
var cod=document.maj.codart.value;
window.location = 'maj_art.php?cod='+cod;
}
function JSRetour() { 
window.location = 'ges_art.php';
}
function Supprimerorg(art,org)
{
 resultat = confirm('Voulez-vous vraiment supprimer l organe ?');
 if(resultat==1)
 {
  window.location='supp_art_org.php?codart='+art+'&org='+org;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function Supprimerparc(art,parc)
{
 resultat = confirm('Voulez-vous vraiment supprimer ce parc ?');
 if(resultat==1)
 {
  window.location='supp_art_parc.php?codart='+art+'&parc='+parc;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
</script>
</head>
<body background="../images/sigle.gif">
<?php //$codart=$_GET['cod'];
if(isset($_POST['envoyer'] ))
{
$login=$_SESSION['login'];
$frmcodetat=$_POST['etat'];
$frmcodtype=$_POST['type'];
$frmlib1=$_POST['lib'];
$frmlib= str_replace("'", " ",$frmlib1);
//$frmdate=$_POST['date'];
$frmdate=$dateacc1;
//$frmsa=$_POST['sa'];
//$frmss=$_POST['ss'];
$sa=$_POST['sa'];
$ss=$_POST['ss'];

$frmcmoy=number_format($_POST['cmoy'],3,'.','');
if(empty($_POST['cmoy'])) $frmcmoy=0;
$frmdl=$_POST['dl'];
if(empty($_POST['dl'])) $frmdl=0;
$frmds=$_POST['ds'];
if(empty($_POST['ds'])) $frmds=0;
$frmnop=$_POST['nop'];
$frmopeexe=$_POST['opeexe'];
$frmud=$_POST['ud'];
$frmexo=$_POST['exo'];
$frmfodek=$_POST['fodek'];
$frmmges=$_POST['mges'];
if($parc==1)
{
$cons=$_POST['cons'];
$refv1=$_POST['refconst'];
$refv= str_replace("'", " ",$refv1);
}
$refp11=$_POST['reffab1'];
$refp1= str_replace("'", " ",$refp11);

$fab1=$_POST['fab1'];
$refp12=$_POST['reffab2'];
$refp2= str_replace("'", " ",$refp12);

$fab2=$_POST['fab2'];
$nbmag1=$_POST['nbmagtt'];
$frmtyporg=$_POST['org'];
$frmdimen1=$_POST['dimen'];
$frmdimen= str_replace("'", " ",$frmdimen1);

$frmdom=$_POST['dom'];
$frmnbv=$_POST['nbv'];
if(empty($_POST['nbv'])) $frmnbv=1;

//calcul ses Stock d'alerte et de s&eacute;curit&eacute;
/*$frmss=($frmds / 30) * $frmcmoy;
$frmsa=(($frmdl / 30) * $frmcmoy) + $frmss;
$ss=round($frmss,0);
$sa=round($frmsa,0);
*/
//echo $frmds.'ds'.$frmdl.'dl'.$frmss."ss".$ss;
//le DL et DS sont en jour et la consommation moyenne mensuelle est en mois
//echo $frmsa."sa".$frmss;
if (empty($login)||empty($frmcodetat)||empty($frmcodtype)||empty($frmlib)||empty($frmud)||empty($frmmges)||empty($frmnop))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{
	//la mise à jour de l'op&eacute;ration 
	if($nbopr==0)
	$reqopr="insert into operat values(".$artopecod.", '".$dateacc1."','art','".$login."', 'm',".$artopeexe.")";
	else 
	$reqopr="update operat set  opedcr ='".$dateacc1."', opeusr ='".$login."' where opecod =".$artopecod." and opeexe=".$artopeexe." and opetyp='m'";
	//echo $reqopr;
	$curop= odbc_exec($cnx,$reqopr);
	
	// la mise à jour de l'article
//	$req="update art set TARCOD = ".$frmcodtype.", ETATCOD=".$frmcodetat.",ARTSA=".$frmsa.",ARTSS=".$frmss.",UDCOD=".$frmud.",MGECOD=".$frmmges.",ARTDL=".$frmdl.",ARTDS=".$frmds." ,ARTLIB='".$frmlib."', typkit=".$frmtyporg.", dimen='".$frmdimen."', artdom=".$frmdom." where artcod =".$codart;

	$req="update art set TARCOD = ".$frmcodtype.", ETATCOD=".$frmcodetat.", ARTSA=".$sa.", ARTSS=".$ss.", UDCOD=".$frmud.", MGECOD=".$frmmges.", ARTDL=".$frmdl.", ARTDS=".$frmds." , ARTLIB='".$frmlib."', typkit=".$frmtyporg.", dimen='".$frmdimen."',  artdom=".$frmdom.", artcmoy=".$frmcmoy.", artnbv=".$frmnbv." , EXOCOD =".$frmexo." , FODEC=".$frmfodek."  where artcod =".$codart;

	//echo $req;
	$cur= odbc_exec($cnx,$req);
	if($parc==1)
	{
		// mise à jour de la reference constructeur de l'article
		
		$selref="select ref from refart where artcod=".$codart." and constcod=".$cons." and etatcod=1";
		//echo $selref;
		$curselref=odbc_exec($cnx,$selref);
		$ref= odbc_result($curselref,1);
		
		// si l'utilisateur a modifier le constructeur
		echo 'refconst'.$ref.'     ref nouv '.$refv;
	
		if($ref==NULL)
		{
		//echo 'null';
		
		
			//d&eacute;activer les autres references constructeurs
			$update1 = "update refart set etatcod=0 where artcod=".$codart." and CONSTRUCT=1";
			$curup1= odbc_exec($cnx,$update1);
		
			//ajouter la nouvelle ref&eacute;rence du nouveau constructeur
			$reqinsertref="insert into refart values (".$cons." , ".$codart.", '".$refv."' , '".$frmdate."',1,1)";
			//echo $reqinsertref;
			$curinsertref= odbc_exec($cnx,$reqinsertref);
		}
		
		else
		{
			//si l'utilisateur a  modifier la reference sans modifier le constructeur
			if($ref!=$refv)
			{
			echo 'reference modifi&eacute;e';
			//$update = "update refart set etatcod=0 where artcod=".$codart." and constcod=".$cons." and ref='".$ref."'";
			
			$update = "update refart set etatcod=0 where artcod=".$codart." and constcod=".$cons;
			
			$curup= odbc_exec($cnx,$update);
			$reqinsert="insert into refart values (".$cons." , ".$codart.", '".$refv."' , '".$frmdate."',1,1)";
			//echo $reqinsert;
			$curinsert= odbc_exec($cnx,$reqinsert);
			}
		}
	}
		
	if ($fab1!=null)
	{
		// mise à jour de la reference fabriquant1 de l'article
		$selref1="select ref from refart where artcod=".$codart." and constcod=".$fab1." and etatcod=1";
		$curselref1=odbc_exec($cnx,$selref1);
		$ref1= odbc_result($curselref1,1);
		// si l'utilisateur a modifier la fabriquant:
		if($ref1==NULL)
		{
			//d&eacute;activer les autres references fabriquant
			$update1 = "update refart set etatcod=0 where artcod=".$codart." and CONSTRUCT=0";
			$curup1= odbc_exec($cnx,$update1);
			//ajouter la nouvelle ref&eacute;rence du nouveau fabriquant
			$reqinsert1="insert into refart values (".$fab1." , ".$codart.", '".$refp1."' , '".$frmdate."',0,1)";	
			$curinsert1= odbc_exec($cnx,$reqinsert1);
	
		}
		else
		{
			//si l'utilisateur a  modifier la reference sans modifier fabriquant1
			if($ref1!=$refp1)
			{
			//echo 'oui';
			$update1 = "update refart set etatcod=0 where artcod=".$codart." and constcod=".$fab1;
			$curup1= odbc_exec($cnx,$update1);
			$reqinsert1="insert into refart values (".$fab1." , ".$codart.", '".$refp1."' , '".$frmdate."',0,1)";
			//echo $reqinsert1;
			$curinsert1= odbc_exec($cnx,$reqinsert1);
			}
		}
	}
	
	// mise à jour de la reference fabriquant2 de l'article
	if ($fab2!=null)
	{
		$selref2="select ref from refart where artcod=".$codart." and constcod=".$fab2." and etatcod=1";
		$curselref2=odbc_exec($cnx,$selref2);
		$ref2= odbc_result($curselref2,1);
		// si l'utilisateur a modifier la fabriquant2:
		if($ref2==NULL)
		{
			//d&eacute;activer les autres references fabriquant
			$update1 = "update refart set etatcod=0 where artcod=".$codart." and CONSTRUCT=0";
			$curup1= odbc_exec($cnx,$update1);
			//ajouter la nouvelle ref&eacute;rence du nouveau fabriquant
			$reqinsert1="insert into refart values (".$fab2." , ".$codart.", '".$refp2."' , '".$frmdate."',0,1)";	
			$curinsert1= odbc_exec($cnx,$reqinsert1);
	
		}
		else
		{
			//si l'utilisateur a  modifier la reference2 sans modifier le fabriquant2
			if($ref2!=$refp2)
			{
			//echo 'oui';
			//$update2 = "update refart set etatcod=0 where artcod=".$codart." and constcod=".$fab2." and ref='".$ref2."'";
			
			$update2 = "update refart set etatcod=0 where artcod=".$codart." and constcod=".$fab2;
			
			$curup2= odbc_exec($cnx,$update2);
			$reqinsert2="insert into refart values (".$fab2." , ".$codart.", '".$refp2."' , '".$frmdate."',0,1)";
			//echo $reqinsert2;
			$curinsert2= odbc_exec($cnx,$reqinsert2);
			}
		}
	}
		//mise à jour des magasins consommateurs de l'article
		//suppression des magasins dejas existante
		$reqdel1="delete  from artmag where artcod=".$codart;
		//echo $reqdel1;
		$curdel1= odbc_exec($cnx,$reqdel1);
		
		//inserrer las nouveaux magasins
		$cpt=1;
		for($j=1;$j<=$nbmag1;$j++)
		{ 
			$chekmag="checkbox".$j;
			isset($_POST[$chekmag]) ? $mag1 = $_POST[$chekmag] : $mag1 = '0';
			if($mag1 != '0')
			{
			$reqmag1="INSERT INTO artmag values(".$codart." , ".$mag1." , ".$cpt.")";
			//echo $reqdom1;
			$curmag1= odbc_exec($cnx,$reqmag1);
			$cpt+=1;
			}		
		}
		// la creation des stocks des magasins :
		$reqmag="select magcod from artmag where artcod=".$codart;
		$curmag= odbc_exec($cnx,$reqmag );
		while (odbc_fetch_row($curmag))     
		{
			$codm =odbc_result($curmag,1);
			$reqstk1="select count(*) from stk where artcod =".$codart." and magcod=".$codm." and STKEXE=".$_SESSION['exe'];
			$curstk1=odbc_exec($cnx,$reqstk1);
			$nbstk=odbc_result($curstk1,1);
			if($nbstk==0)
			{ 
				$reqstk="insert into stk values (".$codart." , ".$codm." , ".$_SESSION['exe']." , 0 , '".$dateacc1."' , 0 , 0 , 0 , ".$frmud.")";
				$curstk= odbc_exec($cnx,$reqstk );
                                
                                   $exepre = (int)$_SESSION['exe'] - 1;
                                
                                 $reqstkinit ="insert into init values (".$codart." , ".$codm." , $exepre , ".$_SESSION['exe']." , 0 , '".$dateacc1."')";
					$curstkinit = odbc_exec($cnx,$reqstkinit);
			}
		}
	if(!$cur)
		{
		echo 'la requette a echou&eacute;e! <a href="nouv_art.php" class="van">essayer de nouveau</a>';
		}
	else
		{
		?>
		<script language="javascript">
		window.location = 'ges_art.php';
		</script>
		<?php }	
}			
}
if(isset($_POST['ajouterorg']))
{
	$orgcod=$_POST['orgcod'];
	$nbk=$_POST['nbkit'];
	if (empty($orgcod))
	{
	?>
		<script language="JavaScript">
			alert("V&eacute;rifier code article à renvoyer !");
		</script>
	<?php }
	else
	{
		//v&eacute;rifier si l'organe existe d&eacute;jas !!!
		$reqorg1="select count(*) from orgkit where KITCOD=".$codart." and ORGCOD=".$orgcod;
		$curorg1=odbc_exec($cnx,$reqorg1);
		$nborg=odbc_result($curorg1,1);
		if($nborg > 0)
		{
		?>
				<script language="JavaScript">
					alert("Organe existe d&eacute;jas !");
				</script>
			<?php }
		else
		{
			$reqorg="select artcod from art where ARTCOD =".$orgcod;
			//echo $reqorg;
			$curorg= odbc_exec($cnx,$reqorg);
			if (odbc_fetch_row($curorg))
			{
			$codorg1= odbc_result($curorg,1);
			$reqorgin="insert into orgkit values(".$codart." , ".$orgcod." , ".$nbk.")";
			$curorgin= odbc_exec($cnx,$reqorgin);
			}
			else
			{
			?>
				<script language="JavaScript">
					alert("Code organe invalide");
				</script>
			<?php }
		}
	}
}
if(isset($_POST['ajouterparc']))
{
	$parcod=$_POST['parcod'];
	$nbp=$_POST['nbparc'];
	if (empty($parcod))
	{
	?>
		<script language="JavaScript">
			alert("V&eacute;rifier code parc à ajouter !");
		</script>
	<?php }
	else
	{
		//v&eacute;rifier que le parc utilisateur existe d&eacute;jas !!
		$reqparc1="select count(*) from artparc where ARTCOD=".$codart." and GRPCOD=".$parcod;
		$curparc1= odbc_exec($cnx,$reqparc1);
		$nbparc1=odbc_result($curparc1,1);
		if($nbparc1 > 0)
		{
		?>
				<script language="JavaScript">
					alert("Parc d&eacute;jas existant !");
				</script>
			<?php }
		else
		{
			$reqp="select * from grp where grpcod =".$parcod;
			$curp= odbc_exec($cnx,$reqp);
			if (odbc_fetch_row($curp))
			{
			$codp1= odbc_result($curp,1);
			$reqpin="insert into artparc values(".$codart." , ".$codp1." , ".$nbp.")";
			$curpin= odbc_exec($cnx,$reqpin);
			}
			else
			{
			?>
				<script language="JavaScript">
					alert("Code parc invalide");
				</script>
			<?php }
		}
	}
}
?>
<form name="maj" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Mise à jour d'article</p></div><br></td></tr>
<tr><td>
<table width="100%" align="center" >
<tr><td>
<fieldset>
<legend class="txtpage_rouge2">Identit&eacute; : </legend>
<table width="100%">
  <tr>
    <td><span class="Libelle">Groupe :</span> </td>
    <td>&nbsp;</td>
    <td><select name="grp" disabled="disabled"/>
    
        <option value=""/>  
        <?php $req="select * from grp where ETATCOD = 1";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
		$dcrg =odbc_result($cur,3);
		if ($codg==$codgr)
		{
		echo "<option value=\"{$codg}\" selected=\"selected\">".$codg." - ".$nomg."</option>";
		$grpparc =odbc_result($cur,7);
		//echo $grpparc;
		}
		else
		echo "<option value=\"{$codg}\">".$codg." - ".$nomg."</option>";			
	}
	?>    </td>
    <td><span class="Libelle">Sous groupe</span></td>
    <td>&nbsp;</td>
    <td width="20%"><select name="sgrp" disabled="disabled"/>
        <option value=""/>  
        <?php $reqsgrp="select * from sgrp where grpcod =".$codgr; //." and sgrcpd=".$codsgr;
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$cods =odbc_result($curs,1);
		$noms =odbc_result($curs,2);
		$dcrs =odbc_result($curs,3);
		if($cods==$codsgr)
		echo "<option value=\"{$cods}\" selected=\"selected\">".$cods." - ".$noms."</option>";			
		else
		echo "<option value=\"{$cods}\">".$cods." - ".$noms."</option>";			
	}
	echo "</td>";	
	?>
        <input type="hidden" name="nop" value="<?php echo $artopecod; ?>"/>
        <input type="hidden" name="opeexe" value="<?php echo $artopeexe; ?>"/>    </tr>
  <tr>
    <td width="24%"><span class="Libelle">Num :</span></td>
    <td width="1%">&nbsp;</td>
    <td width="28%"><input name="numart" type="text" disabled="disabled" value="<?php echo $artnum;?>"/>
    <td><span class="Libelle">Code :</span></td>
    <td>&nbsp;</td>
    <td><input name="codart" type="text" disabled="disabled" value="<?php echo $codart;?>"/>    </tr>
  <tr>
    <td><span class="Libelle">D&eacute;signation :</span><input type="hidden" name="date" value="<?php echo $dateacc;?>"/></td>
    <td><span class="rouge2">*</span></td>
    <td><input name="lib" type="text" value="<?php echo trim($artlib);?>"/ maxlength="80" size="50">
        </td>
    <td><span class="Libelle">Type :</span> </td>
    <td><span class="rouge2">*</span></td>
    <td><select name="type"/>
        <option value=""> </option>
        <?php $reqtyp="select * from TYPART ";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
		$codty =odbc_result($curtyp,1);
		$nomty =odbc_result($curtyp,2);
		if($codty ==$arttyp)
		echo "<option value=\"{$codty}\" selected=\"selected\">".$codty." - ".$nomty."</option>";	
		else
		echo "<option value=\"{$codty}\">".$codty." - ".$nomty."</option>";		
	}
	?>	</td></tr>
  <tr>
  	<td><span class="Libelle">Domaine :</span></td>
    <td>&nbsp;</td>
    <td><select name="dom"/>
	<?php $reqdom="select * from domaine where etatcod=1";
	$curdom= odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$coddom =odbc_result($curdom,1);
		$nomdom =odbc_result($curdom,2);
		if($coddom ==$artdom)
		echo "<option value=\"{$coddom}\" selected=\"selected\">".$coddom." - ".$nomdom."</option>";	
		else
		echo "<option value=\"{$coddom}\">".$coddom." - ".$nomdom."</option>";		
	}
	?>    </td>
    <td><span class="Libelle">Nbr/V&eacute;hicule:</span></td>
    <td>&nbsp;</td>
    <td><input name="nbv" type="text" value="<?php echo $artnbv;?>" maxlength="2" size="20" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td>
  </tr>
  <tr>
    <td><span class="Libelle">Organe/Kit/Pi&egrave;ce:</span></td>
    <td>&nbsp;</td>
    <td><select name="org"/>
      <option></option>
        <?php if ($typorg==1)
	  echo ' <option value="1" selected="selected" >Organe</option>';
	  else  echo ' <option value="1">Organe</option>';
	  if ($typorg==2)
	  echo ' <option value="2" selected="selected" >Kit</option>';
	  else  echo ' <option value="2">Kit</option>';
	  if ($typorg==3)
	  echo ' <option value="3" selected="selected" >Pièce</option>';
	  else  echo ' <option value="3">Pièce</option>';
	?>	</td>
    <td><span class="Libelle">Dimension :</span></td>
	<td>&nbsp;</td>
	<td><input name="dimen" type="text" value="<?php echo trim($dimen);?>"/ maxlength="14" size="20"></td></tr>
	<?php //si l'article est du parcs => il existe un constructeur sinon => pas de constructeur
	//echo 'p'.$parc;
	if($parc==1)
	{
	?>
    <tr>
      <td width="24%"><span class="Libelle">Constructeur v&eacute;hicule:</span></td>
      <td width="1%">&nbsp;</td>
      <td>
	  <select name="cons"/>
    <?php $reqfrs="select * from const where consttyp='v'";
	$curfrs= odbc_exec($cnx,$reqfrs );
	while (odbc_fetch_row($curfrs))     
	{
		$codfrs =odbc_result($curfrs,1);
		$nomfrs =odbc_result($curfrs,2);
		//echo $codfrs.'cccc'.$tabref[1][1];
		if($codfrs==$tabrefv[1][1])
		echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";			
		else
		echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
	}
	?>
	</select>	  </td>
      <td><span class="Libelle">R&eacute;f&eacute;rence constructeur :</span></td>
      <td><span class="rouge2">*</span></td>
      <td><input name="refconst" type="text" value="<?php echo trim($tabrefv[1][3]);?>"/ maxlength="40" size="25"></td>
    </tr>
  <?php //echo 'ref'.$nbref;
 	 if ($nbref ==1)
		{
			if($parc1==1)
			{
			// l'article est de type parc et possède une ref const
		?>
 	 <tr>
   	 	<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
    	<td><span class="rouge2">*</span></td>
    	<td><select name="fab1"/> <option> </option>
    <?php
		// $reqfrs="select * from const where consttyp='p'";
		$reqfrs="select * from const";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
		}
  	?>  		</td>
   		<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    	<td width="2%"><span class="rouge2">*</span></td>
    	<td><input name="reffab1" type="text" value=""/ maxlength="40" size="25"></td>
  	</tr>
  	<tr>
  		<td><span class="Libelle">Fabriquant pi&egrave;ces 2  :</span></td>
    	<td><span class="rouge2">*</span></td>
   		<td><select name="fab2"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
		}
  	?>  		</td>
    	<td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 2: </span></td>
    	<td><span class="rouge2">*</span></td>
    	<td><input name="reffab2" type="text" value=""/ maxlength="40" size="25"></td></tr>
	<?php }
		
		else
		{
		// l'article est de type parc et ne possède une ref const
?>
  	<tr>
    	<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
    	<td>&nbsp;</td>
    	<td><select name="fab1"/> <option> </option>
      <?php 
	  	// $reqfrs="select * from const where consttyp='p'";
		$reqfrs="select * from const ";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			if ($codfrs==$tabref[1][1])
			echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
			else
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
		}
  	?>  		</td>
    	<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    	<td width="2%"><span class="rouge2">*</span></td>
    	<td><input name="reffab1" type="text" value="<?php echo trim($tabref[1][3]);?>"/ maxlength="40" size="25"></td>
  	</tr>
  	<tr>
  		<td><span class="Libelle">Fabriquant pi&egrave;ces 2  :</span></td>
    	<td><span class="rouge2">*</span></td>
    	<td><select name="fab2"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
		}
  ?> 		</td>
    	<td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 2: </span></td>
    	<td><span class="rouge2">*</span></td>
    	<td><input name="reffab2" type="text" value=""/ maxlength="40" size="25"></td></tr>
  <?php }
	}
	if ($nbref == 2)
	{
		// l'article est de type parc et possède une ref const et une ref fabri
		if($parc1==1)
		{
	?>
  	<tr>
    	<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
    	<td>&nbsp;</td>
    	<td><select name="fab1"/> <option> </option>
      <?php 
	  	//$reqfrs="select * from const where consttyp='p'";
		$reqfrs="select * from const";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			if ($codfrs==$tabref[2][1])
			echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
			else
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
		}
  	?>  		</td>
    	<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
    	<td width="2%"><span class="rouge2">*</span></td>
    	<td><input name="reffab1" type="text" value="<?php echo trim($tabref[2][3]);?>"/ maxlength="40" size="25"></td>
  	</tr>
  	<tr>
  		<td><span class="Libelle">Fabriquant pi&egrave;ces 2  :</span></td>
    	<td><span class="rouge2">*</span></td>
    	<td><select name="fab2"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
		}
  ?> 		</td>
    	<td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 2: </span></td>
    	<td><span class="rouge2">*</span></td>
    	<td><input name="reffab2" type="text" value=""/ maxlength="40" size="25"></td></tr>
  <?php }
		else
		{
			//l'article est de type parc et possède 2 ref fabri sans reference constructeur
		?>
	  <tr>
		<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
		<td>&nbsp;</td>
		<td><select name="fab1"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			if ($codfrs==$tabref[1][1])
			echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
			else
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
		}
  	?>  		</td>
		<td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
		<td><span class="rouge2">*</span></td>
		<td><input name="reffab1" type="text" value="<?php echo trim($tabref[1][3]);?>"/ maxlength="40" size="25"></td>
	  </tr>
	  <tr>
		<td><span class="Libelle">Fabriquant pi&egrave;ces  2:</span></td>
		<td>&nbsp;</td>
		<td><select name="fab2"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			if ($codfrs==$tabref[2][1])
			echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
			else
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
		}
  	?>  		</td>
		<td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant  2: </span></td>
		<td><span class="rouge2">*</span></td>
		<td><input name="reffab2" type="text" value="<?php echo trim($tabref[2][3]);?>"/ maxlength="40" size="25"></td>
	  </tr>
	  <?php }
		}
		
		if ($nbref == 3)
		{
		//l'article est de type parc et possède 2 ref fabri
		?>
	  <tr>
		<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
		<td>&nbsp;</td>
		<td><select name="fab1"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			if ($codfrs==$tabref[2][1])
			echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
			else
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
		}
  	?>  		</td>
		<td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
		<td><span class="rouge2">*</span></td>
		<td><input name="reffab1" type="text" value="<?php echo trim($tabref[2][3]);?>"/ maxlength="40" size="25"></td>
	  </tr>
	  <tr>
		<td><span class="Libelle">Fabriquant pi&egrave;ces  2:</span></td>
		<td>&nbsp;</td>
		<td><select name="fab2"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =odbc_result($curfrs,2);
			if ($codfrs==$tabref[3][1])
			echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
			else
			echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
		}
  	?>  		</td>
		<td><span class="Libelle">R&eacute;f&eacute;rence Fabriquant  2: </span></td>
		<td><span class="rouge2">*</span></td>
		<td><input name="reffab22" type="text" value="<?php echo trim($tabref[3][3]);?>"/ maxlength="40" size="25"></td>
	  </tr>
	<?php }	
	}
	else
	{
	// article  non parc
	//echo 'non parc';
	//echo $nbref;
	if ($nbref ==0)
		{
			// l'article n' est pas de type parc et ne possède pas une ref fab
			?>
		 <tr>
			<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
			<td>&nbsp;</td>
			<td><select name="fab1"/> <option> </option>
		  <?php $reqfrs="select * from const where consttyp='p'";
			$curfrs= odbc_exec($cnx,$reqfrs );
			while (odbc_fetch_row($curfrs))     
			{
				$codfrs =odbc_result($curfrs,1);
				$nomfrs =odbc_result($curfrs,2);
				echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
			}
		?>			</td>
			<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
			<td width="2%"><span class="rouge2">*</span></td>
			<td><input name="reffab1" type="text" value=""/ maxlength="40" size="25"></td>
		</tr>
		<tr>
			<td><span class="Libelle">Fabriquant pi&egrave;ces 2  :</span></td>
			<td><span class="rouge2">*</span></td>
			<td><select name="fab2"/> <option> </option>
		  <?php $reqfrs="select * from const where consttyp='p'";
			$curfrs= odbc_exec($cnx,$reqfrs );
			while (odbc_fetch_row($curfrs))     
			{
				$codfrs =odbc_result($curfrs,1);
				$nomfrs =odbc_result($curfrs,2);
				echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
			}
			?>			</td>
			<td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 2: </span></td>
			<td><span class="rouge2">*</span></td>
			<td><input name="reffab2" type="text" value=""/ maxlength="40" size="25"></td></tr>
			<?php }
		 if ($nbref ==1)
		{
			// l'article n' est pas de type parc et possède une ref fab
			?>
		 <tr>
			<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
			<td>&nbsp;</td>
			<td><select name="fab1"/> <option> </option>
		  <?php
		   // $reqfrs="select * from const where consttyp='p'";
		    $reqfrs="select * from const";
			$curfrs= odbc_exec($cnx,$reqfrs );
			while (odbc_fetch_row($curfrs))     
			{
				$codfrs =odbc_result($curfrs,1);
				$nomfrs =odbc_result($curfrs,2);
				if ($codfrs==$tabref[1][1])
				echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
				else
				echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
			}
		?>			</td>
			<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
			<td width="2%"><span class="rouge2">*</span></td>
			<td><input name="reffab1" type="text" value="<?php echo trim($tabref[1][3]);?>"/ maxlength="40" size="25"></td>
		</tr>
		<tr>
			<td><span class="Libelle">Fabriquant pi&egrave;ces 2  :</span></td>
			<td><span class="rouge2">*</span></td>
			<td><select name="fab2"/> <option> </option>
		  <?php $reqfrs="select * from const where consttyp='p'";
			$curfrs= odbc_exec($cnx,$reqfrs );
			while (odbc_fetch_row($curfrs))     
			{
				$codfrs =odbc_result($curfrs,1);
				$nomfrs =odbc_result($curfrs,2);
				echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
			}
			?>			</td>
			<td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 2: </span></td>
			<td><span class="rouge2">*</span></td>
			<td><input name="reffab2" type="text" value=""/ maxlength="40" size="25"></td></tr>
			<?php }
			if ($nbref ==2)
			{
				// l'article n' est pas de type parc et possède une ref fab
				?>
			 <tr>
				<td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
				<td>&nbsp;</td>
				<td><select name="fab1"/> <option> </option>
			  <?php
			  	//$reqfrs="select * from const where consttyp='p'";
				$reqfrs="select * from const";
				$curfrs= odbc_exec($cnx,$reqfrs );
				while (odbc_fetch_row($curfrs))     
				{
					$codfrs =odbc_result($curfrs,1);
					$nomfrs =odbc_result($curfrs,2);
					if ($codfrs==$tabref[1][1])
					echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
					else
					echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
				}
			?>  				</td>
				<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 1: </span></td>
				<td width="2%"><span class="rouge2">*</span></td>
				<td><input name="reffab1" type="text" value="<?php echo trim($tabref[1][3]);?>"/ maxlength="40" size="25"></td>
			</tr>
			<tr>
				<td><span class="Libelle">Fabriquant pi&egrave;ces 2  :</span></td>
				<td>&nbsp;</td>
				<td><select name="fab2"/> <option> </option>
			  <?php $reqfrs="select * from const where consttyp='p'";
				$curfrs= odbc_exec($cnx,$reqfrs );
				while (odbc_fetch_row($curfrs))     
				{
					$codfrs =odbc_result($curfrs,1);
					$nomfrs =odbc_result($curfrs,2);
					if ($codfrs==$tabref[2][1])
					echo "<option value=\"{$codfrs}\" selected=\"selected\">".$codfrs." - ".$nomfrs."</option>";
					else
					echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";
				}
			?>				</td>
				<td width="25%"><span class="Libelle">R&eacute;f&eacute;rence Fabriquant 2: </span></td>
				<td width="2%"><span class="rouge2">*</span></td>
				<td><input name="reffab2" type="text" value="<?php echo trim($tabref[2][3]);?>"/ maxlength="40" size="25"></td>
			</tr>
			<?php }
	}
	?>
</table>
</fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend class="txtpage_rouge2">Gestion : </legend>
	<table width="100%">
  	<tr>
  	<td width="20%"><span class="Libelle">Etat :</span></td>
  	<td width="1%"><span class="rouge2">*</span></td>
  	<td  width="15%"colspan="2"><select name="etat"/>
	    <option value=""> </option>
    <?php $reqeta="select * from ETAT";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$codet =odbc_result($cureta,1);
		$nomet =odbc_result($cureta,2);
		if($artetat ==$codet)
		echo "<option value=\"{$codet}\" selected=\"selected\">".$codet." - ".$nomet."</option>";			
		else
		echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	}
	?></td>
  	<td width="20%"><span class="Libelle">Unit&eacute; de distribution :</span></td>
  	<td width="1%"><span class="rouge2">*</span></td>
  	<td colspan="2"><select name="ud"/>
	<option value=""></option>
    <?php $requd="select * from UDIST";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,7);
		if($codud ==$artud)
		echo "<option value=\"{$codud}\" selected=\"selected\">".$codud." - ".$nomud."</option>";			
		else
		echo "<option value=\"{$codud}\">".$codud." - ".$nomud."</option>";			
	}
	?>	</td>
  	</tr>
	<tr>
    <td><span class="Libelle">Stock alerte :</span> </td>
		<td><span class="rouge2">*</span></td>
		<td><input name="sa" type="text" value="<?php echo $artsa;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
      <td>&nbsp;</td>
  	  <td><span class="Libelle">Delais de livraison :</span> </td>
      <td>&nbsp;</td>
  	<td width="14%"><input name="dl" type="text" value="<?php echo $artdl;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/><span class="Libelle"> : Jours </span></td>
	</tr>
  	<tr>
    <td><span class="Libelle">Stock de securit&eacute; :</span></td>
		<td><span class="rouge2">*</span></td>
		<td><input name="ss" type="text" value="<?php echo $artss;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	<td>&nbsp;</td>
  	<td><span class="Libelle">Delais de securit&eacute; :</span> </td>
      <td>&nbsp;</td>
  	<td width="7%"><input name="ds" type="text" value="<?php echo $artds;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/><span class="Libelle">: Jours </span></td>
  	</tr>
  	<tr>
  	  <td><span class="Libelle">Consommation moyenne mensuelle:</span></td>
  	  <td>&nbsp;</td>
  	  <td colspan="2"><input name="cmoy" type="text" value="<?php echo  $artcmoy;?>" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	  <td><span class="Libelle">Mode de gestion :</span></td>
  	  <td>&nbsp;</td>
  	  <td colspan="2"><select name="mges"/>
	    
          <option value=""> </option>
          <?php $reqmges="select * from MODGES";
	$curmges= odbc_exec($cnx,$reqmges );
	while (odbc_fetch_row($curmges))     
	{
		$codmges =odbc_result($curmges,1);
		$nommges =odbc_result($curmges,2);
		if($codmges ==$artmges)
		echo "<option value=\"{$codmges}\" selected=\"selected\">".$codmges." - ".$nommges."</option>";			
		else
		echo "<option value=\"{$codmges}\">".$codmges." - ".$nommges."</option>";			
	}
	?>      </td>
  	</tr>
  	<tr>
  	  <td colspan="2"><span class="Libelle">Exon&eacute;r&eacute; T.V.A  :</span></td>
  	  <td colspan="2"><select name="exo">
	  <?php if($artexo==1)
	  {
	  ?> 
          <option value="01" selected="selected">Non</option>
          <option value="02">Oui</option>
	 <?php }
	  else
	  {	  
	 ?>
	 	 <option value="01" >Non</option>
         <option value="02" selected="selected">Oui</option>
	 <?php }
	 ?>
        </select>      </td>
  	  <td><span class="Libelle">Fodek :</span></td>
  	  <td>&nbsp;</td>
  	  <td colspan="2"><select name="fodek">
        <?php if($artfodek==1)
	  {
	  ?>
        <option value="01" selected="selected">Non</option>
		<option value="02" >Oui</option>
        <?php }
	  else
	  {	  
	 ?>
	 	<option value="01" >Non</option>
        <option value="02" selected="selected">Oui</option>
        <?php }
	 ?>
      </select></td>
  	</tr>
	</table>
	</fieldset></td></tr>
	<?php //si l'article est du parcs => il existe kit/organe sinon => pas de kit/ organe
if($grpparc==1)
{
	$nbparc1=1;
	$nbkit1=1;
	//$nbkit=0;
	$back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                   
	$bgcolor = $back_color2;
	$reqk="select count(*) from orgkit where kitcod =".$codart;
	$curk= odbc_exec($cnx,$reqk );
	$nbkit=odbc_result($curk,1);
	if ($nbkit!=0)
	{
	?>
	<tr><td>
	<fieldset>
	<legend class="txtpage_rouge2">Renvoi Organe / Kit / Pièce</legend>
	<table width="100%" align="left">
	<tr><td width="5%"></td>
	<td width="10%" align="center"><span class="Libelle">Num</span></td>
	<td width="15%" align="center"><span class="Libelle">Code</span></td>
	<td width="70%" align="center"><div align="left"><span class="Libelle">D&eacute;signation</span></div></td>
	</tr>
	<?php //$tabkit=split(';',$artkit);
	$reqk1="select orgkit.orgcod, orgkit.kitnum, art.artlib from orgkit, art where kitcod =".$codart." and art.artcod=orgkit.orgcod order by orgkit.kitnum";
	//echo $reqk1;
	$curk1= odbc_exec($cnx,$reqk1);
	while (odbc_fetch_row($curk1))     
	{
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$codorg1 =odbc_result($curk1,1);
		$norg1 =odbc_result($curk1,2);
		$liborg1 =odbc_result($curk1,3);
		echo '<tr bgcolor="'.$bgcolor.'"><td align="center"><a href="Javascript:Supprimerorg('.$codart.','.$codorg1.')"><img src="../images/x_1.gif" border="0"></a></td>';
		echo '<td>'.$norg1.'</td><td>'.$codorg1.'</td><td>'.$liborg1.'</td></tr>';
	}
	?>
  	</table></fieldset></td></tr>
	<?php }
	if ($nbkit < 10)
	{//nb max de kit ou organe ou pièces de l'article est 10
	$nbkit1=$nbkit+1;
	?>
	<tr><td>
	<fieldset>
	<legend class="txtpage_rouge2">Renvoi Organe / Kit / Pièce </legend>
	<table width="100%">
	 <tr><td>
	<table align="center" border="1" cellpadding="0" cellspacing="0">
	<tr>
		<input type="hidden" name="nbkit" value="<?php echo $nbkit1;?>"/>
	<td><span class="Libelle"> Code : </span></td>
	<td><input type="text" name="orgcod" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
		<td><input type="submit" name="ajouterorg" value="Ajouter"/></td>
		<td><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
	</tr>
	</table></td></tr>
	</table></fieldset></td></tr>
	<?php }
	$reqp="select count(*) from artparc where artcod =".$codart;
	$curp= odbc_exec($cnx,$reqp );
	$nbpa=odbc_result($curp,1);
	if ($nbpa>0)
	{
	?>
	<tr><td>
	<fieldset>
	<legend class="txtpage_rouge2">Autres parcs  </legend>
	<table width="100%" align="left">
	<tr><td width="5%"></td>
	<td width="10%" align="center"><span class="Libelle">Num parc</span></td>
	<td width="15%" align="center"><span class="Libelle">Code parc</span></td>
	<td width="70%" align="center"><div align="left"><span class="Libelle">D&eacute;signation parc</span></div></td>
	</tr>
	<?php $reqp1="select artparc.grpcod, artparc.numparc, grp.grplib from grp, artparc where grp.ETATCOD = 1 and artparc.grpcod=grp.grpcod and artparc.artcod=".$codart;
	$curp1= odbc_exec($cnx,$reqp1);
	while (odbc_fetch_row($curp1))     
	{
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$codparc1 =odbc_result($curp1,1);
		$nparc1 =odbc_result($curp1,2);
		$libparc1 =odbc_result($curp1,3);
		echo '<tr bgcolor="'.$bgcolor.'"><td align="center"><a href="Javascript:Supprimerparc('.$codart.','.$codparc1.')"><img src="../images/x_1.gif" border="0"></a></td>';
		echo '<td>'.$nparc1.'</td><td>'.$codparc1.'</td><td>'.$libparc1.'</td></tr>';
	}
	
	?>
	</table></fieldset></td></tr>
	<?php }
	$nbparc1=$nbpa+1;
	?>
	<tr><td>
	<fieldset>
	<legend class="txtpage_rouge2">Ajout Parc utilisateur </legend>
	<table width="100%">
	 <tr><td>
	<table align="center" border="1" cellpadding="0" cellspacing="0">
	<tr>
	<td><span class="Libelle"> Parcs : </span></td>
	<input type="hidden" name="nbparc" value="<?php echo $nbparc1;?>"/>
	<td><input type="text" name="parcod" value="" maxlength="2" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="submit" name="ajouterparc" value="Ajouter"/></td>
	<td><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
	</tr>
	</table></td></tr>
	</table></fieldset></td></tr>
<?php }
?>
	<tr><td>
	<fieldset>
	<legend class="txtpage_rouge2">Magasins de stockage: </legend>
	<table width="100%">
  	<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	$reqm="select * from mag where ETATCOD = 1";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =odbc_result($curm,2);
		$reqmag2="select count(*) from artmag where artcod =".$codart." and magcod=".$codma;
		$curmag2= odbc_exec($cnx,$reqmag2);
		$nbmag2 =odbc_result($curmag2,1);
		$checkbox="checkbox".$m;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
		if($nbmag2==0)
  		echo '<td align="center"><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'"/></td>';
		else
		echo '<td align="center"><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'" checked="checked"/></td>';
		echo '<td>'.$codma.'</td>';
		echo '<td>'.$nomma.'</td></tr>';
		$m+=1;				
	}
	$nbmag=$m-1;
?>
<input type="hidden" name="nbmagtt" value="<?php echo $nbmag;?>"/>
	</table></fieldset></td></tr>
	 <tr><td><span class="rouge2">* </span><span class="rouge2">Champs obligatoires</span></td></tr> 

	<tr><td>
<table align="center">
<tr><td>
<table align="center">
<tr>
  <td><input type="submit" name="envoyer" value="Envoyer"/></td><td>&nbsp;</td>
  <td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td><td>&nbsp;</td>
  <td><input type="button" name="retour" value="Retour" onClick="javascript:JSRetour();"/></td>
</tr>
</table></td></tr></table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>