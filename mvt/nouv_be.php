<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebc=date("Y");
//$exedp= $_SESSION['exe'];
//echo $dateacc;

$req03="select * from util where utilog='".$_SESSION['login']."'";
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
$svc=odbc_result($cur03,8);

//recherche des magasin :
$reqnbmag="select count(*) from svcmag where SUTICOD=".$svc;
$curnbmag=odbc_exec($cnx,$reqnbmag);
$nbmag=odbc_result($curnbmag,1);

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

$chercher=0;
if(isset($_POST['valider']))
{
$login=$_SESSION['login'];
$codbc=$_POST['codebc'];
$numbe=$_POST['numbe'];
//echo 'num'.$numbe;
//$exebc=$_POST['exebc'];
$exebc_5=$_POST['exebc_5'];
$nbart=$_POST['nbart'];
//$fr=$_POST['frs'];
$numbl=$_POST['numbl'];
$numfact=$_POST['numfact'];
$mag=$_POST['mag'];
$drecep=$_POST['d'];
$datebl1=$_POST['datebl'];
$datebl=substr($datebl1,6,4).substr($datebl1,3,2).substr($datebl1,0,2);

$datefact1=$_POST['datefac'];
$datefact=substr($datefact1,6,4).substr($datefact1,3,2).substr($datefact1,0,2);

$joucod=$_POST['jou'];
//$qtfrs1=$_POST[$qtfrs];
$divers=0;
$transp=0;
$totfrais=0;
if(empty($_POST['numbl'])) $numbl='0';
if(empty($_POST['numfact'])) $numfact='0';
$nbfol=($nbart-($nbart%10))/10+1;
$drecep1=substr($drecep,6,4).substr($drecep,3,2).substr($drecep,0,2);
if (empty($drecep)||(empty($numbl)&&empty($numfact)))
{
?>
	<script language="JavaScript">
	alert("Veuillez v&eacute;rifier les donn&eacute;es ");
	</script>
<?php }
else
{
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;

	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop.", '".$dateacc1."','bee','".$login."', 'a',".$_SESSION['exe'].")";
	//echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation de l'entr&eacute;e
	$reqin="insert into bee values (".$numbe." , ".$_SESSION['exe']." , ".$codbc." , ".$exebc_5.", 1 , '".$dateacc1."' , '".$drecep1."' , '' , 1 , ".$transp.",  ".$divers." , ".$totfrais." , '".$numbl." ' ,'".$datebl." ' , '".$numfact." ' , '".$datefact." ' , ".$codop." , ".$_SESSION['exe']." , ".$mag." , '".$joucod."' , ".$_SESSION['exe'].",0)";
	echo $reqin;  //--
	$cur= odbc_exec($cnx,$reqin );
        //die(odbc_errormsg());
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_be.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
		//cr&eacute;ation du d&eacute;tail du bulletin 
		for ($k=1; $k<=$nbart; $k++)
		{
			$codart="art".$k;
			$qtrec="qtrec".$k;
			$qtanom="qtanom".$k;
			$qtsp="qtsp".$k;
			$typanom="typanom".$k;
			$puht11="puht".$k;
			$rec="rec".$k;
			$dem="dem".$k;
			$codart1=$_POST[$codart];
			$qtrec2=$_POST[$qtrec];
			if(empty($_POST[$qtrec])) $qtrec2=0;
			$typanom1=$_POST[$typanom];
			$qtanom2=$_POST[$qtanom];
			if(empty($_POST[$qtanom])) $qtanom2=0;
			$qtsp2=$_POST[$qtsp];
			if(empty($_POST[$qtsp])) $qtsp2=0;
			$rec1=$_POST[$rec] + $qtrec2;
			$dem1=$_POST[$dem];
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
			//////////////////////////		
			//$qtanom1=0;
			//$typanom1=' ';
			//echo 'etat'.$etat;
			/*
			//il faut verifier si la quantite deja re&ccedil;u + la quantit&eacute; conforme <= quantite demand&eacute; 
			if ($rec1 > $dem)
			{
			?>
				<script language="JavaScript">
				alert("Quantit&eacute; r&eacute;&ccedil;ue &eacute;rron&eacute;e ");
				</script>
			
			<?php
			} 
			else
			{
			*/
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
					$reqart="insert into bed values (".$numbe." , ".$_SESSION['exe']." , ".$k." , ".$codart1." , ".$qtrec2." , ".$qtsp2." ,".$qtanom2." , '".$typanom1."' , ".$nbst.", 0 , 0 , 0 , 0)";
				        $curart= odbc_exec($cnx,$reqart );
   
					//echo "<br>";
					//echo $reqart;	//--
					/////////////////////////////////////////////////////////
					///          mettre à jour l historique de l alerte 
					///        Modifier le 22 10 2010
					///////////////////////////////////////////////////////	
					$somme=$nbst+$qtrec2;
					$reqhist="select ARTSA from art where artcod=".$codart1;
					$curhist=odbc_exec($cnx,$reqhist);
					$artsa=odbc_result($curhist,1);
					if($somme > $artsa)
					{
						$reqhist1="update HISTALERT  set ETATCOD=3  where artcod=".$codart1;
						$curhist1=odbc_exec($cnx,$reqhist1);
					}
				
					//la mise à jour de l'etat du BC et de la DAPP detail pour chaque article solder ou non 
					$reqmodif1="update bcd  set ETATCOD=".$etat."  where bcexe = ".$exebc_5." and bccod=".$codbc." and artcod =".$codart1;
					$curmodif1= odbc_exec($cnx,$reqmodif1);
					
					// DP
					$reqdap1='select dpcod, dpexe from bce where bcexe = '.$exebc_5.' and bccod='.$codbc;
					$curdap1= odbc_exec($cnx,$reqdap1 );
					$dpcod= odbc_result($curdap1,1);
					$dpexe= odbc_result($curdap1,2);
					//echo "dp".$dpcod."exe".$dpexe;
					//DAPP
					$reqdap='select dapcod, dapexe from dpd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and  artcod='.$codart1;
					$curdap= odbc_exec($cnx,$reqdap );
					$dapcod= odbc_result($curdap,1);
					$dapexe= odbc_result($curdap,2);
					//////////
					$reqdap0='select QTELIV from dapd where dapexe = '.$dapexe.' and dapcod='.$dapcod.' and  artcod='.$codart1;
					$curdap0= odbc_exec($cnx,$reqdap0 );
					$qteliv= odbc_result($curdap0,1);
					$qteliv=$qteliv+$qtrec2;	
							
					// la mise à jour de DAPP detail
					$reqmodif="update dapd  set ETBONCOD=".$etat." , QTELIV=".$qteliv."  where dapexe = ".$dapexe." and dapcod=".$dapcod." and artcod =".$codart1;
					$curmodif= odbc_exec($cnx,$reqmodif);
					
					// la mise à jour de DAPP ent&ecirc;te
							
					$reqdape="select count(*) from dapd  where dapexe = ".$dapexe." and dapcod=".$dapcod;
					$curdape= odbc_exec($cnx,$reqdape);
					$nbdape=odbc_result($curdape,1);
					
					$reqdape1="select count(*) from dapd  where ETBONCOD = 4 and dapexe = ".$dapexe." and dapcod=".$dapcod;
					$curdape1= odbc_exec($cnx,$reqdape1);
					$nbdape1=odbc_result($curdape1,1);
					
					$reqdape2="select count(*) from dapd  where ETBONCOD = 3 and dapexe = ".$dapexe." and dapcod=".$dapcod;
					$curdape2= odbc_exec($cnx,$reqdape2);
					$nbdape2=odbc_result($curdape2,1);
					
					// mise à jour le 05 08 2010 
					//      mettre à jour les dapp	(modifier la requette)
					$reqmodif="update dape  set ETBONCOD=1  where dapexe = ".$dapexe." and dapcod=".$dapcod;
					if (($nbdape1==$nbdape)&&($nbdape1>0))
					$reqmodif="update dape  set ETBONCOD=4  where dapexe = ".$dapexe." and dapcod=".$dapcod;
					else if (($nbdape1<$nbdape)&&($nbdape1>0))
					$reqmodif="update dape  set ETBONCOD=3  where dapexe = ".$dapexe." and dapcod=".$dapcod;
					else if (($nbdape2>0))
					$reqmodif="update dape  set ETBONCOD=3  where dapexe = ".$dapexe." and dapcod=".$dapcod;
				
					/*if($nbdape2>0)
					$reqmodif="update dape  set ETBONCOD=3  where dapexe = ".$dapexe." and dapcod=".$dapcod;
					if($nbdape1==$nbdape)
					$reqmodif="update dape  set ETBONCOD=4  where dapexe = ".$dapexe." and dapcod=".$dapcod;*/
					
					$curmodif= odbc_exec($cnx,$reqmodif);
					
					// la mise à jour du delais de livraison 
					$reqdl='select DAPDAT from dape where dapexe = '.$dapexe.' and dapcod='.$dapcod;
					$curdl= odbc_exec($cnx,$reqdl);
					$mm1= substr(odbc_result($curdl,1),4,2);
					$jj1= substr(odbc_result($curdl,1),6,2);
					$aa1= substr(odbc_result($curdl,1),0,4);
					$date1=($aa1*365)+($mm1*30)+$jj1;
					$aa2=substr($dateacc1,0,4);
					$mm2=substr($dateacc1,4,2);
					$jj2=substr($dateacc1,6,2);
					$date2=($aa2*365)+($mm2*30)+$jj2;
					$nbjour=$date2-$date1;
					
					// Mise à jour du PUMP et PUinit de l'article
					// la mise à jour du pump sera dans la validation du BUE par la Comptabilit&eacute; tiers !!!
					// le calcul du PUMP
					$reqstk="select sum(STKACT) from stk where artcod=".$codart1." and STKEXE=".$_SESSION['exe'];
					$curstk= odbc_exec($cnx,$reqstk);
					$qtstk= odbc_result($curstk,1);
				
					$reqpu="select ARTPUMP, artdl from art where artcod=".$codart1;
					$curpu= odbc_exec($cnx,$reqpu);
					$puact= odbc_result($curpu,1);
					$dlact= odbc_result($curpu,2);
					$pump = (($puact * $qtstk) + ($puht12 * $qtrec2)) / ($qtstk + $qtrec2);
				
					// le nouveau delais de livraison ;
					$dlnouv=(int)(($nbjour+$dlact)/2);
					//$reqmodif2="update art   set ARTPU=".$puht12." , ARTDPU='".$dateacc1."' , ARTPUMP =".$pump." , ARTDPUMP='".$dateacc1."' , artdl=".$dlnouv." where artcod =".$codart1;
					
					$reqmodif2="update art   set ARTPU=".$puht12." , ARTDPU='".$dateacc1."'  , artdl=".$dlnouv." where artcod =".$codart1;
					//echo $reqmodif2;
					$curmodif2= odbc_exec($cnx,$reqmodif2);
					
					// mise à jour du stock
					if($qtrec2>0)
					{
						$reqstk1="select STKENT, STKACT from stk where artcod=".$codart1." and STKEXE=".$_SESSION['exe']." and MAGCOD=".$mag;
						$curstk1= odbc_exec($cnx,$reqstk1);
						$qtee= odbc_result($curstk1,1);
						$qteact= odbc_result($curstk1,2);
						$qtee1=	$qtee + $qtrec2;
						$qteact=$qteact + $qtrec2;
						$reqmodif3="update stk   set STKENT=".$qtee1." , STKACT=".$qteact." where artcod =".$codart1." and STKEXE=".$_SESSION['exe']." and MAGCOD=".$mag;
						$curmodif3= odbc_exec($cnx,$reqmodif3);
					}
				}
			
					// la mise à jour des fichers de l'AS400
				}
			//}
				
		}
                
		$reqverif="select count(*) from bee where becod=".$numbe." and beexe=".$_SESSION['exe'];
		$curverif= odbc_exec($cnx,$reqverif);
		$nbbee=odbc_result($curverif,1);

		$reqverif2="select count(*) from bed where becod=".$numbe." and beexe=".$_SESSION['exe'];
		$curverif2= odbc_exec($cnx,$reqverif2);
		$nbbed=odbc_result($curverif2,1);
               
		if(($nbbee>0)&&($nbbed==0))
		{
			$reqverif3="delete from bee where becod=".$numbe." and beexe=".$_SESSION['exe'];
			$curverif3= odbc_exec($cnx,$reqverif3);
		}
		
		//-------------------------------------//
		// 		 mettre a jour l entete du bc  //
		//-------------------------------------//
		$reqverif22="select count(*) from bcd where bccod=".$codbc." and bcexe=".$exebc_5;
		$curverif22= odbc_exec($cnx,$reqverif22);
		$nbbcd=odbc_result($curverif22,1);
		
		$reqverif24="select count(*) from bcd where bccod=".$codbc." and bcexe=".$exebc_5." and  ETATCOD=4";
		$curverif24= odbc_exec($cnx,$reqverif24);
		$nbbcd4=odbc_result($curverif24,1);
		
		$reqverif23="select count(*) from bcd where bccod=".$codbc." and bcexe=".$exebc_5." and  ETATCOD=3";
		$curverif23= odbc_exec($cnx,$reqverif23);
		$nbbcd3=odbc_result($curverif23,1);
		
		$reqmodif12="update bce set ETATCOD=1 where bcexe = ".$exebc_5." and bccod=".$codbc;

		if (($nbbcd4 == $nbbcd)&&($nbbcd4 > 0))
		$reqmodif12="update bce set ETATCOD=4 where bcexe = ".$exebc_5." and bccod=".$codbc;
		else if (($nbbcd4 < $nbbcd)&&($nbbcd3 > 0))
		$reqmodif12="update bce set ETATCOD=3 where bcexe = ".$exebc_5." and bccod=".$codbc;

		$curbcup= odbc_exec($cnx,$reqmodif12);
		//-------------------------------------//
		
		//************************************************************
		//   Mise à jour du fichier gskfic/mvtbu pour le traitement du stock AS400
		//************************************************************
		
		?>
		<script language="JavaScript">
			window.location='gen_be.php';
		</script>
<?php
 }
	}
}
?>
<head>
<title>Ajout be</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_be.php';
}
function JSRetour() { 
window.location='gen_be.php';
}
</script>
</head>

<body background="../images/sigle.gif">
<form name="frm" action="" method="post">
<?php 
if(isset($_POST['chercher']))
{
$login=$_SESSION['login'];
$codebc=$_POST['codebc'];
$exebc=$_POST['exebc'];
$exebc_5=$_POST['exebc'];
$chercher=1;

if (empty($codebc)||empty($exebc))
{
?>
	<script language="JavaScript">
	alert("Veuillez v&eacute;rifier les donn&eacute;es ");
	window.location='nouv_be.php';
	</script>
<?php }
else
{	
//echo 'recherche';
//echo $chercher;
$reqbc="select count(*) from bce where bccod =".$codebc." and bcexe=".$exebc;
$curbc= odbc_exec($cnx,$reqbc);
$nbbc= odbc_result($curbc,1);
if($nbbc<1)
{
?>
	<script language="JavaScript">
	alert(" Bon de Commande inexistant ! ");
	window.location='nouv_be.php';
	</script>
<?php }
else
{
	//////////////////////////
	//nombre des B E d&eacute;ja r&eacute;&ccedil;u pour ce BC
	$reqbe="select count(*) from bee where bccod =".$codebc." and bcexe=".$exebc;
	$curbe= odbc_exec($cnx,$reqbe);
	$nbbe= odbc_result($curbe,1);
	//echo $reqbe;
	// si BC est sold&eacute; => impossible de recevoir d'autre entr&eacute;es
	$reqbc="select etatcod  from bce where bccod =".$codebc." and bcexe=".$exebc;
	$curbc= odbc_exec($cnx,$reqbc);
	$etatbc= odbc_result($curbc,1);
	}	
	if($etatbc == 4)
	{
	?>
		<script language="JavaScript">
		alert("Ce Bon de Commande a &eacute;t&eacute; sold&eacute; impossible de cr&eacute;er une autre entr&eacute;e ! ");
		window.location='nouv_be.php';
		</script>
	<?php }
	else
	{
	//-------BC Annul&eacute;e-------//
			if($etatbc == 6)
			{
			?>
				<script language="JavaScript">
					alert("Ce Bon de Commande Non Valide / Annul&eacute;e ! ");
					window.location='nouv_be_etr.php';
				</script>
			<?php 
			}
		if($etatbc == 2)
		{
		?>
			<script language="JavaScript">
			alert("Ce Bon de Commande n'est pas valid&eacute; impossible de cr&eacute;er entr&eacute;e ! ");
			window.location='nouv_be.php';
			</script>
		<?php }
		else
		{
		$reqbc1="select *  from bce where bccod =".$codebc." and bcexe=".$exebc;
		$curbc1= odbc_exec($cnx,$reqbc1);
		$frscod= odbc_result($curbc1,9);
		//echo 'frs'.$frscod;
		$bcdliv= odbc_result($curbc1,11);
		$reqbe1="select max(becod) from bee where beexe =".$_SESSION['exe'];
		$curbe1= odbc_exec($cnx,$reqbe1);
		$codbe= odbc_result($curbe1,1)+1;
		$exebe=$_SESSION['exe'];
		}
	}		
	}
}
?>
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu"><p>Prise en charge d'une entr&eacute;e Locale</p></div><br></td></tr>
</table>

<!--<tr><td>-->
<table width="90%" align="center"><tr><td width="100%">
<fieldset>
<legend>Bon de commande  :</legend>
<table width="100%">	
  <tr>
    <td width="22%"><span class="Libelle"> Num BC:  </span></td>
    <td width="20%">
	<?php 
	if($chercher==0)
		{
		?>
	<input type="text" name="codebc" value="" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>	
	<?php 
	}
	else
	{
	?>
	<input type="text" name="codebc1" value="<?php echo $codebc;?>" size="10" disabled="disabled"/>
	<input type="hidden" name="codebc" value="<?php echo $codebc;?>" size="10"/>
	<?php 
	}
	?>
	</td><td width="5%"></td>
	<td colspan="2"><span class="Libelle">Exercice BC :</span></td>
	<td width="26%">
	<select name="exebc">
	<?php if($_SESSION['exe'] < $exeacc)
	{
		if($chercher==0)
		{
		// on n'a pas encors lancer la recherche
		?>
		
		<option value="<?php echo $_SESSION['exe'];?>" selected="selected"><?php echo $_SESSION['exe'] ;?></option>
		<option value="<?php echo $_SESSION['exe']+1;?>"><?php echo $_SESSION['exe']+1;?></option></select>	
		<?php }
		else
		{
		?>
            <option value="<?php echo $exebc-7;?>"><?php echo $exebc-7;?></option>
            <option value="<?php echo $exebc-6;?>"><?php echo $exebc-6;?></option>
              <option value="<?php echo $exebc-5;?>"><?php echo $exebc-5;?></option>
                <option value="<?php echo $exebc-4;?>"><?php echo $exebc-4;?></option>
		<option value="<?php echo $exebc-3;?>"><?php echo $exebc-3;?></option>	
		<option value="<?php echo $exebc-2;?>"><?php echo $exebc-2;?></option>	
		<option value="<?php echo $exebc-1;?>"><?php echo $exebc-1;?></option>	
		<option value="<?php echo $exebc;?>" selected="selected"><?php echo $exebc ;?></option>

		<?php }
	}
	else
	{
	if($chercher==0)
		{
		?>
                 <option value="<?php echo $exebc-7;?>"><?php echo $exebc-7;?></option>
            <option value="<?php echo $exebc-6;?>"><?php echo $exebc-6;?></option>
                    <option value="<?php echo $exebc-5;?>"><?php echo $exebc-5;?></option>
                 <option value="<?php echo $exebc-4;?>"><?php echo $exebc-4;?></option>
		<option value="<?php echo $exeacc-3;?>"><?php echo $exeacc -3;?></option>
		<option value="<?php echo $exeacc-2;?>"><?php echo $exeacc -2;?></option>
		<option value="<?php echo $exeacc-1;?>"><?php echo $exeacc -1;?></option>
		<option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option></select>		
		<?php }
		else
		{
		?>
 <option value="<?php echo $exebc-7;?>"><?php echo $exebc-7;?></option>
            <option value="<?php echo $exebc-6;?>"><?php echo $exebc-6;?></option>
    <option value="<?php echo $exebc-5;?>"><?php echo $exebc-5;?></option>
 <option value="<?php echo $exebc-4;?>"><?php echo $exebc-4;?></option>
		<option value="<?php echo $exebc-3;?>"><?php echo $exebc-3;?></option>	
		<option value="<?php echo $exebc-2;?>"><?php echo $exebc-2;?></option>	
		<option value="<?php echo $exebc-1;?>"><?php echo $exebc-1;?></option>	
		<option value="<?php echo $exebc;?>" selected="selected"><?php echo $exebc ;?></option>

		<?php }
	}
	?>
	</select>
	</td>
	</tr>
	<?php if($chercher==0)
	{
	?>
	  <tr><td colspan="6">
	  	<table align="center" width="60%">
			<tr align="center">
				<td><input type="submit" name="chercher" value="Chercher"/></td>
				<td><input type="button" name="annuler1" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
				<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
			</tr>
		</table>
	  </td></tr>
	  </table>
	</fieldset></td></tr></table></td></tr>
  	<?php }
	else
	{
	?>
	</table></fieldset></td></tr></table>
	</td></tr>
<?php
if ($chercher!=0)
 { ?>
	<tr><td align="center" width="100%">
<table align="center" width="90%"><tr><td>
<fieldset>
<legend>Bon de commande  :</legend>
	<table align="center" width="100%">
		<tr align="center">
			<td width="25%"><span class="Libelle"> Num BC: </span></td>
			<td width="25%"><input type="text" name="codebc1" value="<?php echo $codebc;?>" size="10" disabled="disabled"/>
			<input type="hidden" name="codebc" value="<?php echo $codebc;?>" size="10"/></td>
			<td width="25%"><span class="Libelle">Exercice BC :</span></td>
			<td width="25%"><input type="text" name="exebc_5" value="<?php echo $exebc_5;?>" size="10" disabled="disabled"/>
			<input type="hidden" name="exebc_5" value="<?php echo $exebc_5;?>" size="10"/></td>
		</tr>
	</table>
</fieldset>
</td></tr></table>
	</td></tr>
<?php } ?>
	<tr><td width="100%" align="center">
	<table width="90%" align="center"><tr><td width="100%">
	<fieldset>
	<legend>Bon d'entr&eacute;e  N&deg;: <?php // echo $nbbe+1;?></legend>
	<table width="100%"><tr>
	  <td width="20%" align="left"><span class="Libelle"> Num&eacute;ro BE: </span></td>
	  <td width="13%" align="left">
	  <input type="text" name="numbe1" value="<?php echo $codbe;?>" size="10" disabled="disabled"/>
	 
	  <input type="hidden" name="numbe" value="<?php echo $codbe;?>"/></td>
	<td width="2%">&nbsp;</td>
	<td width="13%" align="left"><span class="Libelle"> Exercice:</span></td>
	<td width="18%" align="left"><input type="text" name="exebe" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"  size="10"/></td>
	<td width="13%" align="left"><span class="Libelle">Date de r&eacute;ception  :</span></td>
	<td width="21%" align="left"><input type="text" name="d" readonly="readonly" size="9"/>
      <a href="#" onClick=" window.open('../calandre/pop_bue.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a> </td>
	</tr>
	  <tr>
	    <td align="left"><span class="Libelle">Date de cr&eacute;ation: </span></td>
	    <td align="left"><input type="text" name="datbe" value="<?php echo $dateacc;?>"  size="10" disabled="disabled"/></td>
        <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Journal :</span></td>
	    <td align="left"><select name="jou"/>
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
	    <td align="left"><input type="text" name="numbl" value="" maxlength="10" size="10"/></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Date Bon de Livraison:</span></td>
	    <td align="left"><input type="text" name="datebl" value="" maxlength="10" size="10" />
	      <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=datebl','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
	    <td align="left"><span class="Libelle">Magasin: </span></td>
	    <td align="left"><select name="mag">
		<?php
		for($i=1; $i<=$nbmag;$i++)
		{	
		?>
		<option value="<?php echo $tabmag[1][$i];?>"><?php echo $tabmag[1][$i];?></option>
		<?php
		}
		?>
          </select>        </td>
	    </tr>
	  <tr>
	    <td align="left"><span class="Libelle">Num&eacute;ro Facture:</span></td>
	    <td align="left"><input type="text" name="numfact" value="" maxlength="10" size="10" /></td>
	    <td>&nbsp;</td>
	    <td align="left"><span class="Libelle">Date Facture:</span></td>
	    <td align="left"><input type="text" name="datefac" value="" maxlength="10" size="10"/>
	      <a href="#" onClick=" window.open('../calandre/pop.php?frm=frm&ch=datefac','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" alt=" " border="0"/></a></td>
	    <td align="left">&nbsp;</td>
	    <td align="left">&nbsp;</td>
	    </tr>
	</table>
	</fieldset></td></tr></table></td></td>
	<tr><td width="100%">
	<table width="100%" align="center"><tr><td width="100%">
	<fieldset>
	<legend>D&eacute;tail B.E: </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr><td width="3%" rowspan="2" align="center"><span class="Libelle"> N&deg;</span></td>
<td width="3%" rowspan="2" align="center"><span class="Libelle"> N&deg; DApp</span></td>
<td width="3%" rowspan="2" align="center"><span class="Libelle"> Exercice DApp</span></td>
<td width="6%" rowspan="2" align="center"><span class="Libelle">Code</span></td>
<td width="14%" rowspan="2" align="center"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
<td width="25%" rowspan="2"><span class="Libelle">D&eacute;singation</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte comm </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte d&eacute;jas r&eacute;&ccedil;ue </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte r&eacute;&ccedil;ue </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte Sur plus </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Qte anomalie </span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Type anomalie </span></td>
<td colspan="3" align="center"><span class="Libelle">Prix Unitaires</span></td>
<td width="5%" rowspan="2" align="center"><span class="Libelle">Taux remise</span></td>
</tr>
<tr>
 <td width="5%" align="center"><span class="Libelle">P.U.H.T</span></td>
 <td width="2%" align="center"><span class="Libelle">Fodec</span></td>
 <td width="3%" align="center"><span class="Libelle">Taux TVA</span></td>
</tr>
<?php $const=array();
$reqart='select * from bcd where bcexe = '.$exebc.' and bccod='.$codebc.' order by bcseq';
$curart= odbc_exec($cnx,$reqart );
$nart=0;
$valide=0;
while (odbc_fetch_row($curart))
{
	$etat=odbc_result($curart,11);
	$codart=odbc_result($curart,3);
	$udart=odbc_result($curart,6);
	$seqart=odbc_result($curart,4);
	$qteart=odbc_result($curart,5);
	$puht=odbc_result($curart,7);
	$tva=odbc_result($curart,8);
	$remise=odbc_result($curart,10);
	$fodec=odbc_result($curart,12);
	$dl=odbc_result($curart,9);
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
	// la quantit&eacute; d&eacute;jas recue !!
	$reqbe="select becod, beexe from bee where bcexe = ".$exebc." and bccod=".$codebc;
	$curbe=odbc_exec($cnx,$reqbe);
	//echo $reqbe;
	$qterec=0;
	$qteanom=0;
	while (odbc_fetch_row($curbe))
	{
		$becod=odbc_result($curbe,1);
		$beexe=odbc_result($curbe,2);
		$reqrec='select sum(BEQTE) from bed where beexe = '.$beexe.' and becod='.$becod.' and artcod='.$codart;
		//echo '         '.$reqrec;
		$currec= odbc_exec($cnx,$reqrec );
		$qterec= $qterec + odbc_result($currec,1);
		//echo 'qte   '.$qterec;
		// il faut compter encore les quantit&eacute; anomalie
		$reqanom='select sum(BEQTANOM) from bed where beexe = '.$beexe.' and becod='.$becod.' and artcod='.$codart;
		$curanom= odbc_exec($cnx,$reqanom);
		$qteanom= $qteanom + odbc_result($curanom,1);
		//echo 'anomalie'.$reqanom.' qte '.$qteanom; 
		
	}
	$qteartrec = $qterec + $qteanom;
	// si toutes les quantit&eacute;s demand&eacute;es dans le Bon de commande sont r&eacute;&ccedil;ue
	/// on ne peut pas recevoir encor d'autre entr&eacute;es
	// 
	if($qteartrec < $qteart)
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
	//echo 'cc'.$nbct;
	
	// la selection des DAPP par article :
	$reqdap1='select dpcod, dpexe from bce where bcexe = '.$exebc.' and bccod='.$codebc;
	$curdap1= odbc_exec($cnx,$reqdap1 );
	$dpcod= odbc_result($curdap1,1);
	$dpexe= odbc_result($curdap1,2);
	//echo "dp".$dpcod."exe".$dpexe;
	//DAPP
	$reqdap='select dapcod, dapexe from dpd where dpexe = '.$dpexe.' and dpcod='.$dpcod.' and  artcod='.$codart;
	$curdap= odbc_exec($cnx,$reqdap );
	$dapcod= odbc_result($curdap,1);
	$dapexe= odbc_result($curdap,2);
			
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $codart;?>"/>
	<input type="hidden" name="nbart" value="<?php echo $nart;?>"/>
	<tr><td align="center"><?php echo $seqart;?></td><td><?php echo $dapcod;?></td><td><?php echo $dapexe;?></td>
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
	<td align="right"><?php echo (int) $qteartrec;?></td>
	<input type="hidden" name="rec<?php echo $nart;?>" value="<?php echo $qteartrec;?>"/>
	<input type="hidden" name="dem<?php echo $nart;?>" value="<?php echo $qteart;?>"/>
	<input type="hidden" name="puht<?php echo $nart;?>" value="<?php echo $puht;?>"/>
	<?php if($etat < 4)
	{
	?>
	<td><input type="text" name="qtrec<?php echo $nart;?>" value="" size="5" align="right" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="text" name="qtsp<?php echo $nart;?>" value="" size="5" align="right" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td><input type="text" name="qtanom<?php echo $nart;?>" size="5" align="right" value="" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td align="right"><select name="typanom<?php echo $nart;?>">
	<option value=""></option>
	<option value="A">Avari</option>
	<option value="M">Manquant</option>
	<option value="N">Non conforme</option>
	</select>	</td>
	
	<?php }
	else
	{
	?>
	<td><input type="text" name="qtrec<?php echo $nart;?>" value="0" size="5" align="right" disabled="disabled"/></td>
	<td><input type="text" name="qtsp<?php echo $nart;?>" value="0" size="5" align="right" disabled="disabled"/></td>
	<td><input type="text" name="qtanom<?php echo $nart;?>" value="0" size="5" align="right"  disabled="disabled"/></td>
	<td align="right"><select name="typanom<?php echo $nart;?>" disabled="disabled">
	<option value=""></option>
	<option value="A">Avari</option>
	<option value="M">Manquant</option>
	<option value="N">Non conforme</option>
	</select>	</td>
	<?php 
	}
	?>
	<td align="right"><?php echo $puht;?></td>
	<td align="right"><?php echo $fodec;?> %</td>
	<td align="right"><?php echo $tva;?> %</td>
	<td align="right">&nbsp;<?php echo $remise?> %</td>
	</tr>
	<?php }

/*$reqcode="select max(becod) from bee where offexe=".$_SESSION['exe'];
$curcode= odbc_exec($cnx,$reqcode);
//$becod =odbc_result($curcode,1);
$offcod=$offcod+1;
echo "<input type=\"hidden\" name=\"offcod\" value=\"{$offcod }\"/>";*/
?>
	</table>
	</fieldset></td></tr>
	
	</table></td></td>
	<tr><td align="center">
		<table align="center" width="60%">
			<tr align="center">
				<td><input type="submit" name="valider" value="Valider"/></td>
				<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"></td>
				<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
			</tr>
		</table></td></tr>
<?php } ?>
</table>
</td></tr></table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>