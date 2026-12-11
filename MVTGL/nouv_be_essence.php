<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebc=date("Y");
$qtanom =0;
$qtecom =0;
$chercher=0;
$typebe="essence";
//Pr�paration env. utilisateur
$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
$svc=odbc_result($cur03,8);
$reqmag ="SELECT MAGCOD FROM SVCMAG WHERE MAGNUM = 1 and SUTICOD  = (SELECT SUTICOD FROM UTIL WHERE UTILOG ='".$_SESSION['login']."')";
$curmag= odbc_exec($cnx,$reqmag);
$nummag= odbc_result($curmag,1);

//Recherche des magasins
$reqnbmag="select count(*) from svcmag where SUTICOD=".$svc;
$curnbmag=odbc_exec($cnx,$reqnbmag);
$nbmag=odbc_result($curnbmag,1);
//Recherche Contrats
$reqcont="select a.contcod, a.contexe, b.olcod, b.olexe, a.CONTDURE             
			from conte as a                                   
			join                                                        
			   old as b                                       
			on a.contcod=b.contcod and a.contexe=b.contexe              
			join                                                        
			   ole as c                                       
			on b.olcod=c.olcod and b.olexe=c.olexe and                  
			   b.contcod=c.contcod and b.contexe=c.contexe              
			where b.artcod=24820094 and a.ETBONCOD =1 and b.ETBONCOD =1 order by a.CONTEXE DESC";  
$curcont= odbc_exec($cnx,$reqcont);
$codecont=odbc_result($curcont,1);
$execont=odbc_result($curcont,2);
$codeol=odbc_result($curcont,3);
$exeol=odbc_result($curcont,4);
$annee_c=odbc_result($curcont,5);
$tabmag=array();

$reqmag="select * from svcmag where SUTICOD=".$svc." order by magcod";
$curmag= odbc_exec($cnx,$reqmag);
$j=1;
while (odbc_fetch_row($curmag))     
{
	$tabmag[1][$j]=odbc_result($curmag,2);
	$tabmag[2][$j] =odbc_result($curmag,3);
	$j=$j+1;
}
///////////////////////////////////////

if(isset($_POST['btn']))
{   
	$reqbe1="select max(becod) from BEMARCHEE where beexe =".$_SESSION['exe'];
	$curbe1= odbc_exec($cnx,$reqbe1);
	$codbe= odbc_result($curbe1,1)+1;
	$numbe=$codbe;
	$nbart=$_POST['nbart'];
	$numbl=$_POST['numbl'];
	$datebl1=$_POST['datebl'];
	$datebl=substr($datebl1,6,4).substr($datebl1,3,2).substr($datebl1,0,2);
	$numfact=$_POST['numfact'];
	$datefact1=$_POST['datefac'];
	$datefact=substr($datefact1,6,4).substr($datefact1,3,2).substr($datefact1,0,2);
	$mag=$nummag;
	$drecep=$_POST['d'];
	$joucod='ACH_L_2012';
	$divers=0;
	$transp=0;
	$totfrais=0;
	if(empty($_POST['numbl'])) $numbl='0';
	if(empty($_POST['numfact'])) $numfact='0';
	$drecep1=substr($drecep,6,4).substr($drecep,3,2).substr($drecep,0,2);
	if (empty($drecep)||(empty($numbl)&&empty($numfact)))
		echo '<script language="JavaScript">alert("Veuillez verifier les donnees SVP");</script>';
	else
	{
		$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
		$curopr= odbc_exec($cnx,$reqopr );
		$codop =odbc_result($curopr,1);
		$codop=$codop+1;
		//cr&eacute;ation d'une operation
		$reqopr="insert into operat values(".$codop.", '".$dateacc1."','beme','".$login."', 'a',".$_SESSION['exe'].")";
		$curoper= odbc_exec($cnx,$reqopr);
		//cr&eacute;ation de l'entr&eacute;e
	 	 $reqbe1="select max(becod) from BEMARCHEE where beexe =".$_SESSION['exe'];
		 $curbe1= odbc_exec($cnx,$reqbe1);
		 $numbe= odbc_result($curbe1,1)+1;
		 $reqin="insert into bemarchee values (".$numbe." , ".$_SESSION['exe']." , ".$codeol." , ".$exeol." , ".
				 $codecont." , ".$execont.", ".$annee_c." , 1 , '".$dateacc1."' , '".$drecep1.
				 "' , 4 , 0 , 0 , 0 , 0 , 0 , 0 , 0 , 0 , '".$numbl." ' ,'".$datebl." ' , '".$numfact." ' , '".$datefact.
				 " ' , ".$codop." , ".$_SESSION['exe']." , ".$mag." , '".$joucod."' , ".$_SESSION['exe'].
				 ", '' , 0 , 0 , 0 , 0 , 0 , 0 , 0 , '' )";
		  $cur= odbc_exec($cnx,$reqin );
		  if(!$cur)
			echo 'la requette a echou&eacute;e! <a href="nouv_be_essence.php" class="van">Essayez de nouveau</a>';
		  else
		 {
			//cr�ation du d�tail du bulletin 
			for ($k=1; $k<=$nbart; $k++)
			{
				$codart="art".$k;
				$qtrec="qtrec".$k;
				//echo $qtrec;
				$qtanom="qtanom".$k;
				$qtsp="qtsp".$k;
				$typanom="typanom".$k;
				$puht11="puht".$k;
				$rec="rec".$k;
				$dem="dem".$k;
				$codart1=$_POST[$codart];
				$qtrec2=$_POST[$qtrec];
				if(empty($_POST[$qtrec])) $qtrec2=0;
				$typanom1='';
				$qtanom2=0;
				$qtsp2=0;
				$rec1=$_POST[$rec] + $qtrec2;
				$dem1=0;
				$puht12=$_POST[$puht11];
				$rec2=$_POST[$rec];
				/////////////////////////////
				$etat=01;
				if($rec1 >= $dem1)
				$etat=04;
				else if($rec1 ==0)
				$etat=01;
				else if($rec1 < $dem1)
				$etat=03;	
				// si la quantit&eacute; egale à 0 pas d'insertion ::
				if(($qtrec2!=0) || ($qtanom2!=0) || ($qtsp2!=0)) 
				{
					//verifier le stockage de article 
					$reqverifmag="select count(*) from artmag where artcod=".$codart1." and magcod=".$mag;
					$curverifmag=odbc_exec($cnx,$reqverifmag);
					$nbmag1=odbc_result($curverifmag,1);
					if($nbmag1>=1)
					{
						$reqst1="select sum(STKACT) from stk where artcod=".$codart1." and stkexe=".$_SESSION['exe'];
						$curst1=odbc_exec($cnx,$reqst1);
						$nbst=odbc_result($curst1,1);
						$reqart="insert into bemarched values (".$numbe." , ".$_SESSION['exe']." , ".$k." , ".
									$codart1." , ".$qtrec2." , ".$qtsp2." ,".$qtanom2." , '".$typanom1."' , ".$nbst.
									" , 0 , 0 , 0 , 0 )";
						$curart= odbc_exec($cnx,$reqart);
						$reqstk="select sum(STKACT) from stk where artcod=".$codart1." and STKEXE=".$_SESSION['exe'];
						$curstk= odbc_exec($cnx,$reqstk);
						$qtstk= odbc_result($curstk,1);
						$reqpu="select ARTPUMP, artdl from art where artcod=".$codart1;
						$curpu= odbc_exec($cnx,$reqpu);
						$puact= odbc_result($curpu,1);
						$dlact= odbc_result($curpu,2);
						$pump = (($puact * $qtstk) + ($puht12 * $qtrec2)) / ($qtstk + $qtrec2);
				
						// mise à jour du stock
						if($qtrec2>0)
						{
							$reqstk1="select STKENT, STKACT from stk where artcod=".
										$codart1." and STKEXE=".$_SESSION['exe']." and MAGCOD=".$mag;
							$curstk1= odbc_exec($cnx,$reqstk1);
							$qtee= odbc_result($curstk1,1);
							$qteact= odbc_result($curstk1,2);
							$qtee1=	$qtee + $qtrec2;
							$qteact=$qteact + $qtrec2;
							$reqmodif3="update stk set STKENT=".$qtee1." , STKACT=".$qteact.
										" where artcod =".$codart1." and STKEXE=".$_SESSION['exe']." and MAGCOD=".$mag;
							$curmodif3= odbc_exec($cnx,$reqmodif3);
						}
					}
				}
			}
			$reqverif="select count(*) from bemarchee where becod=".$numbe." and beexe=".$_SESSION['exe'];
			$curverif= odbc_exec($cnx,$reqverif);
			$nbbee=odbc_result($curverif,1);
			$reqverif2="select count(*) from bemarched where becod=".$numbe." and beexe=".$_SESSION['exe'];
			$curverif2= odbc_exec($cnx,$reqverif2);
			$nbbed=odbc_result($curverif2,1);
			if(($nbbee>0)&&($nbbed==0))
			{
				$reqverif3="delete from bemarchee where becod=".$numbe." and beexe=".$_SESSION['exe'];
				echo "<br>";
				//echo $reqverif3;
				$curverif3= odbc_exec($cnx,$reqverif3);
			}
		
			//////////////////////////////////////////
			// 		 mettre a jour l'entete du OL
			$reqverif22="select count(*) from old where olcod=".$codeol.
							" and olexe=".$exeol." and contcod=".$codecont." and contexe=".$execont;
			$curverif22= odbc_exec($cnx,$reqverif22);
			$nbbcd=odbc_result($curverif22,1);
		
			$reqverif24="select count(*) from old where olcod=".$codeol.
							" and olexe=".$exeol." and contcod=".$codecont." and contexe=".$execont." and  ETBONCOD=4";
			$curverif24= odbc_exec($cnx,$reqverif24);
			$nbbcd4=odbc_result($curverif24,1);
		
			$reqverif23="select count(*) from old where olcod=".$codeol.
							" and olexe=".$exeol." and contcod=".$codecont." and contexe=".$execont." and  ETBONCOD=3";
			$curverif23= odbc_exec($cnx,$reqverif23);
			$nbbcd3=odbc_result($curverif23,1);
		
			$reqmodif12="update ole set ETBONCOD=1 where olcod=".$codeol.
							" and olexe=".$exeol." and contcod=".$codecont." and contexe=".$execont;
			if (($nbbcd4==$nbbcd)&&($nbbcd4>0))
				$reqmodif12="update ole set ETBONCOD=4 where olcod=".$codeol.
								" and olexe=".$exeol." and contcod=".$codecont." and contexe=".$execont;
			else if (($nbbcd4<$nbbcd)&&($nbbcd3>0))
					$reqmodif12="update ole set ETBONCOD=3 where olcod=".$codeol.
									" and olexe=".$exeol." and contcod=".$codecont." and contexe=".$execont;
				echo '<script language="JavaScript">window.location="gen_be_essence.php";</script>';
		}
	}
}
?>
<head>
<title>Ajout be_essence</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript" src="js/fonction.js"></script>
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script language="Javascript">
function JSAnnuler() {
window.location = 'nouv_be_essence.php';
}
function JSRetour() {
window.location = 'gen_be_essence.php';
}
$(document).ready(function(){
      $('.dtrec').mask('99/99/9999');
	  $('.dtliv').mask('99/99/9999');
	  $('.dtfac').mask('99/99/9999');
});
</script>

</head>
<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<?php

//----------
	$req_recup_an="select EXENUM from OLE where CONTCOD =".$codecont." and CONTEXE=".$execont." and OLCOD=".$codeol." 
	and OLEXE=".$exeol;
	$res_recup_an= odbc_exec($cnx,$req_recup_an);
	$annee_c= odbc_result($res_recup_an,1);
	//nombre des B E d&eacute;ja r&eacute;&ccedil;u pour ce BC
	$reqbe="select count(*) from BEMARCHEE where OLCOD =".$codeol." and OLEXE=".$exeol." and EXENUM=".$annee_c;
	$curbe= odbc_exec($cnx,$reqbe);
	$nbbe= odbc_result($curbe,1);

	// si BC est sold&eacute; => impossible de recevoir d'autre entr&eacute;es (OL)
	$reqbc="select etboncod from OLE where OLCOD =".$codeol." and OLEXE=".$exeol." and EXENUM=".$annee_c;
	$curbc= odbc_exec($cnx,$reqbc);
	$etatbc= odbc_result($curbc,1);
	
	if($etatbc == 4)
	{
	?>
		<script language="JavaScript">
			alert("Ce Bon de Commande a &eacute;t&eacute; sold&eacute; impossible de cr&eacute;er une autre entr&eacute;e ! ");
			window.location='nouv_be_essence.php';
		</script>
	<?php }
	else
	{
		if($etatbc == 2)
		{
		?>
			<script language="JavaScript">
				alert("Ce Bon de Commande n'est pas valid&eacute; impossible de cr&eacute;er entr&eacute;e ! ");
				window.location='nouv_be_essence.php';
			</script>
		<?php }
		else
		{
		$reqbc1="select * from CONTE where CONTCOD =".$codecont." and CONTEXE=".$execont;
		$curbc1= odbc_exec($cnx,$reqbc1);
		$frscod= odbc_result($curbc1,9);
		//$bcdliv= odbc_result($curbc1,11);

		//$reqbe1="select max(becod) from BEMARCHEE where beexe =".$_SESSION['exe'];
		//$curbe1= odbc_exec($cnx,$reqbe1);
		//$codbe= odbc_result($curbe1,1)+1;
		$codbe=0;
		$exebe=$_SESSION['exe'];
		
		}
	}		
	
?>
<table align="center" width="100%">
<tr><td><div align="center" class="Titre_bleu">
	  <p>&nbsp;</p>
	  <p>Prise en charge d'une entr&eacute;e essence <br>
	     Magasin <?php echo $nummag?></p>
	  <p>&nbsp;</p>
</div></td></tr>
</table>

<table width="90%" align="center"><tr><td width="100%">
	<fieldset>
	<legend>Ordre de Livraison :</legend>
	<table width="100%"><tr>
	<tr>
		<td width="20%"><span class="Libelle"> Num Contr&acirc;t: </span></td>
		<td width="13%" align="left"><?php echo $codecont ;?></td>
		<td width="20%" align="left"><span class="Libelle">Exercice Contr&acirc;t :</span></td>
		<td width="20%" align="left"><?php echo $execont ;?></td>
		<td width="20%">&nbsp;</td>
	</tr>	
	<tr>
		<td><span class="Libelle"> Num Ordre de livraison: </span></td>
		<td><?php echo $codeol ;?></td>
		<td><span class="Libelle">Exercice Ordre de livraison:</span></td>
		<td><?php echo $exeol ;?></td>
		<td><span class="Libelle">ann&eacute;e</span> <?php echo $annee_c ;?></td>
	</tr>

    </table>  </table>

<?php 
$chercher=1;
	if($chercher==1)
	{
?>
	<table width="90%" align="center"><tr><td width="100%">
	<fieldset>
	<legend>Bon d'entr&eacute;e  N&deg;: <?php // echo $nbbe+1;?></legend>
	<table width="100%"><tr>
	  <td width="20%" align="left"><span class="Libelle"> Num&eacute;ro BE: </span></td>
	  <td width="13%" align="left"><?php echo $codbe;?>
	  <!--<input type="text" name="numbe1" value="<?php // echo $codbe;?>" size="10" disabled="disabled"/>-->
	  <input type="hidden" name="numbe" value="<?php echo $codbe;?>"/></td>
	<td width="2%">&nbsp;</td>
	<td width="13%" align="left"><span class="Libelle"> Exercice:</span></td>
	<td width="18%" align="left"><?php echo $_SESSION['exe'];?><!--<input type="text" name="exebe" value="<?php // echo $_SESSION['exe'];?>" disabled="disabled"  size="10"/>--></td>
	<td width="13%" align="left"><span class="Libelle">Date de r&eacute;ception  :</span></td>
	<td width="21%" align="left">
    	<input class="dtrec" type="text" name="d" size="9" value ="" onBlur="jsValider();"/>
      <a href="#" onClick="window.open('../calandre/pop_bue.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	</tr>
	  <tr>
	    <td align="left"><span class="Libelle">Date de cr&eacute;ation: </span></td>
	    <td align="left"><input type="text" name="datbe" value="<?php echo $dateacc;?>"  size="10" disabled="disabled"/></td>
        <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Journal :</span></td>
	    <td align="left"><select name="jou" disabled="disabled"/>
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
		$cod =odbc_result($curjou,1);
		echo"<option value=\"{$cod}\">".$cod." </option>";
	}
?></td>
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
	    <td align="left"><input type="text" name="numbl" value="0" maxlength="10" size="10" onBlur="javascript:jsValider();" /></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Date Bon de Livraison:</span></td>
	    <td align="left"><input class = "dtliv" type="text" name="datebl" value="" maxlength="10" size="10" />
	      <a href="#" onClick=" window.open('../calandre/pop_bue.php?frm=frm&ch=datebl','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	  </tr>
	  <tr>
	    <td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
	    <td align="left"><input type="text" name="numfact" value="0" maxlength="10" size="10" onBlur="javascript:jsValider();"/></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Date Facture:</span></td>
	    <td align="left"><input class="dtfac" type="text" name="datefac" value="" maxlength="10" size="10" />
	      <a href="#" onClick=" window.open('../calandre/pop_bue.php?frm=frm&ch=datefac','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    </tr>
	</table>
	</fieldset></td></tr></table>

	<table align="center" width="95%"><tr><td width="100%">
	<fieldset>
	<legend>D&eacute;tail B.E: </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
	<tr align="center">
		<td width="5%" ><span class="Libelle"> N&deg;</span></td>
		<td width="5%" ><span class="Libelle">Code</span></td>
		<td width="20%" ><span class="Libelle">R&eacute;f&eacute;rence</span></td>
		<td width="30%" ><span class="Libelle">D&eacute;singation</span></td>
		<td width="5%" ><span class="Libelle">U.D</span></td>
		<td width="10%" ><span class="Libelle">Qte comm </span></td>
		<td width="10%" ><span class="Libelle">Qte d&eacute;ja r&eacute;&ccedil;ue </span></td>
		<td width="10%" ><span class="Libelle">Qte r&eacute;&ccedil;ue </span></td>
		<td width="5%" align="center"><span class="Libelle">P.U.H.T</span></td>
</tr>
<?php $const=array();
//$reqart="select * from OLD where CONTCOD =".$codecont." and CONTEXE=".$execont." and OLCOD=".$codeol." and OLEXE=".$exeol. " and artcod=24820094 order by olseq";

$reqart="select b.* FROM 
			ole as a                               
			join 
			old as b 
		on a.OLCOD=b.OLCOD and a.OLEXE=b.OLEXE 
    	where a.CONTCOD =".$codecont." and a.CONTEXE=".$execont." and a.OLCOD=".$codeol." and b.artcod = 24820094 AND 
			  a.OLEXE=".$exeol.' order by b.olseq'; 

$curart= odbc_exec($cnx,$reqart );

//$row_Recordsetlib = odbc_fetch_row($curart);

	//if ( $row_Recordsetlib == null ) 
	//{
		//echo "<Msg1>Ordre livraison inexistant dans le magasin:  ".$nummag."</Msg1>\n";
			//	echo "<couleur1>#FF0000</couleur1>";
				//return 1;
	//}

$nart=0;
$valide=0;
while (odbc_fetch_row($curart))
{
	$codart=odbc_result($curart,5);
	$seqart=odbc_result($curart,6);
	$qtecom=odbc_result($curart,7);
	$udart=odbc_result($curart,9);
	$etat=odbc_result($curart,11);
	$codart=24820094;
	//$udart=17;

$req_pu="select artpu from contd where CONTCOD =".$codecont." and CONTEXE=".$execont." and exenum=".$annee_c." and artcod=" .$codart;
$res_pu= odbc_exec($cnx,$req_pu );

	$puht=odbc_result($res_pu,1);
	
//	$tva=odbc_result($curart,8);
//	$remise=odbc_result($curart,10);
//	$fodec=odbc_result($curart,12);
//	$dl=odbc_result($curart,9);
		//$refart=odbc_result($curart,9);
	$nart=$nart+1; 
	//$fodek=0;
	$reqlib="select * from art where artcod =".$codart;
	$curlib= odbc_exec($cnx,$reqlib );
	$row_Recordsetlib = odbc_fetch_row($curlib);

	if ( $row_Recordsetlib != null ) 
	{
		$artlib = substr(trim(odbc_result($curlib,24)),0,25);
		/*$fodek1 = odbc_result($curlib,31);
			if ($fodek1==01)
				$fodek=0;
			else
				$fodek=1;*/
	}
//------------------------------------//
	// la quantit&eacute; d&eacute;jas recue !!
	 //$reqbe="select becod, beexe from bemarchee where olexe = ".$exeol." and OLCOD=".$codeol." and CONTCOD=".$codecont. "and CONTEXE =" .$execont;
	 
	 
	 $reqbe="select sum(BEQTE) FROM 
			bemarchee as a                               
			join 
			bemarched as b 
		on a.becod=b.becod and a.beexe=b.beexe 
    	where a.CONTCOD =".$codecont." and a.CONTEXE=".$execont." and a.OLCOD=".$codeol." and b.artcod = 24820094 and a.MAGCOD = ".$nummag. " AND 
			  a.OLEXE=".$exeol; 

	// echo $reqbe;
	 $curbe=odbc_exec($cnx,$reqbe);
	 
	  $cursum=odbc_exec($cnx,$reqbe);
	  $sumqte=odbc_result($curbe,1);
	//echo $reqbe;
$qterec=$sumqte;
	$qteanom=0;
	 $reqanom="select sum(BEQTANOM) FROM 
			bemarchee as a                               
			join 
			bemarched as b 
		on a.becod=b.becod and a.beexe=b.beexe 
    	where a.CONTCOD =".$codecont." and a.CONTEXE=".$execont." and a.OLCOD=".$codeol." and b.artcod = 24820094 and a.MAGCOD = ".$nummag. " AND 
			  a.OLEXE=".$exeol; 
		
		$curanom= odbc_exec($cnx,$reqanom);
		$qteanom= $qteanom + odbc_result($curanom,1);
		
	//}
	$qteartrec = $qterec + $qteanom;
	
//------------------------------------//
	// si toutes les quantit&eacute;s demand&eacute;es dans le Bon de commande sont r&eacute;&ccedil;ue
	/// on ne peut pas recevoir encor d'autre entr&eacute;es

	//if($qteartrec < $qteart) //------------
	$valide=1;
	///////////////////////////////////////////
	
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
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.ETATCOD=1";
	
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
	$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codart." and refart.ETATCOD=1";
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
	//echo 'cc'.$nbct;

//------------------------------------//
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/>
	<input type="hidden" name="nbart" value="<?php echo $nart;?>"/>
	<input type="hidden" name="rec<?php echo $nart;?>" value="<?php echo $qteartrec;?>"/>
	<input type="hidden" name="puht<?php echo $nart;?>" value="<?php echo $puht;?>"/>
	<tr><td width="5%" align="center"><?php echo $seqart;?></td>
	<td width="5%" ><?php echo $codart;?></td><td width="20%"> <table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td width="30%" ><?php echo $artlib;?></td>
	<td width="5%" align="center"><?php echo $ud.'-'.$tail;?></td>
	<td width="10%" align="right"><?php echo (int) $qtecom;?></td>
	<td width="10%" align="right"><?php echo (int) $qteartrec;?></td>
	
	<?php if($etat < 4)
	{
	?>
	<td width="10%"><input type="text" name="qtrec<?php echo $nart;?>" value="" size="5" align="right" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;};" onBlur="javascript:ajax_verifier_qte(<?php echo $qteartrec. ", this.value,". $qtanom.", ". $qtecom.", ". $codecont.", ".$execont.",".$codeol.",".$exeol.",".$nummag ?>);"/></td>
	<?php }
	else
	{
	?>
	<td width="5%"><input type="text" name="<?php echo $nart;?>" value="0" size="5" align="right" disabled="disabled"/></td>
	
	<?php 
	}
	?>
	<td width="2%" align="right"><?php echo $puht;?></td>
<!--	<td align="right"><?php // echo $fodec;?> %</td>
	<td align="right"><?php // echo $tva;?> %</td>-->
	</tr>
	<?php }

/*$reqcode="select max(becod) from bee where offexe=".$_SESSION['exe'];
$curcode= odbc_exec($cnx,$reqcode);
//$becod =odbc_result($curcode,1);
$offcod=$offcod+1;
echo "<input type=\"hidden\" name=\"offcod\" value=\"{$offcod }\"/>";*/
?>
	</table>
	</fieldset></td></tr></table>

<table align="center" width="50%">
	<tr align="center">
		<td><input type="submit" name="btn" value="Valider" disabled="disabled"/></td>
		<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"></td>
		<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
</table>
<?php } ?>
<input type="hidden" name="nbligne" value="<?php echo $nart;?>"/>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>