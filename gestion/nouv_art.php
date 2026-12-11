<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$dateacc=date("d/m/Y");
$dateacc1 =date("Ymd");
$mois=date("m");
$jours=date("d");
$annee=date("Y");
$annee1=date("y");

//tester si l utilsateur est resau bus ou ferr&eacute; ou fourniture
$req03="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);

 if ($prof==16) 
 $grp=60;
 else  
{
	if(empty($_REQUEST["grp"]))
		$grp='';
	else
		$grp=$_REQUEST["grp"];
}

	if(empty($_REQUEST["sgrp"]))
		$sgrp='';
	else
		$sgrp=$_REQUEST["sgrp"];

$grpparc=0;

if(empty($_REQUEST["numa"]))
	$numa='';
else
	$numa=$_REQUEST["numa"];

$code1='';
?>
<head>
<title>Ajout article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSsougroupe() { 
var grp=document.ajout.grp.value;
document.ajout.codart.value=grp;
window.location = 'nouv_art.php?grp='+grp;
}
function JSchangesgrp() { 
var grp=document.ajout.grp.value;
var sgrp=document.ajout.sgrp.value;
var sgrp1=0;
var grp1=0;
grp1=grp;
sgrp1=sgrp;
document.ajout.codart.value=grp+sgrp;
if (sgrp==0) sgrp1=100; 
window.location ='nouv_art.php?grp='+grp1+'&sgrp='+sgrp1;
}
function JSnum() { 
var grp=document.ajout.grp.value;
var sgrp=document.ajout.sgrp.value;
var numa=document.ajout.numa.value;
if(sgrp==0) sgrp=100;
document.ajout.numart1.value=numa;
window.location ='nouv_art.php?grp='+grp+'&sgrp='+sgrp+'&numa='+numa;
}
function JSVerif() { 
var grp=document.ajout.grp.value;
var sgrp=document.ajout.sgrp.value;
window.location ='nouv_art.php?grp='+grp+'&sgrp='+sgrp;
}
function JSAnnuler() { 
window.location = 'nouv_art.php';
}
function JSRetour() { 
window.location = 'ges_art.php';
}
</script>
</head>
<body background="../images/sigle.gif">
<?php function Nval($val_entree) {
switch ($val_entree) 
	{ 
	case 0: 
	return(0);
	break; 
	case 1: 
	return(2);
	break; 
	case 2: 
	return(4);
	break;
	case 3: 
	return(6);
	break;
	case 4: 
	return(8);
	break;
	case 5: 
	return(1);
	break;
	case 6: 
	return(3);
	break;
	case 7: 
	return(5);
	break;
	case 8: 
	return(7);
	break;
	default: 
	return(9);
	break; 
	} 
}
if(isset($_POST['envoyer'] ))
{
	$login=$_SESSION['login'];
	$frmcodar=$_POST['code1'];
	$frmcodgrp=$_POST['grp'];
	$frmcodsgrp=$_POST['sgrp'];
	$frmcodetat=$_POST['etat'];
	$frmcodtype=$_POST['type'];
	$frmnumar=$_POST['numart1'];
	
	$frmlib1=$_POST['lib'];
	$frmlib= str_replace("'", " ",$frmlib1);

	$frmdate=$_POST['date'];
	//isset($_POST['sa']) ? $frmsa = $_POST['sa'] : $frmsa = 'a';
	//echo $frmsa.'s';
	
	$frmcmoy=$_POST['cmoy'];
	if(empty($_POST['cmoy'])) $frmcmoy=0;
	$frmdl=$_POST['dl'];
	if(empty($_POST['dl'])) $frmdl=0;
	$frmds=$_POST['ds'];
	if(empty($_POST['ds'])) $frmds=0;
	$frmnop=$_POST['nop'];
	$frmud=$_POST['ud'];
	$frmmges=$_POST['mges'];
	if(!empty($_POST['refconstv']))
	$refv1=$_POST['refconstv'];
	else
	$refv1='';
	$refv= str_replace("'", " ",$refv1);
	
	if(!empty($_POST['constp1']))
	$constp1=$_POST['constp1'];
	else
	$constp1='';
	$refp11=$_POST['refconstp1'];
	$refp1= str_replace("'", " ",$refp11);

	$constp2=$_POST['constp2'];
	$refp12=$_POST['refconstp2'];
	$refp2= str_replace("'", " ",$refp12);

	$constv=$_POST['constv'];
	$nbmag1=$_POST['nbmag'];
	$frmtyporg=$_POST['org'];
	$frmdimen1=$_POST['dimen'];
	$frmdimen= str_replace("'", " ",$frmdimen1);
	$frmcle=$_POST['cle'];
	$frmdom=$_POST['dom'];
	$frmexo=$_POST['exo'];
	$frmfodek=$_POST['fodek'];
	$frmnbv=$_POST['nbv'];
	if(empty($_POST['nbv'])) $frmnbv=1;
	//echo $frmds.'//'.$frmud;
	
	$frmss=($frmds / 30) * $frmcmoy;
	$ds1=$frmds / 30;
	$dl1=$frmdl / 30;
	$frmsa=$frmss + (($frmdl / 30) * $frmcmoy);
	//arrondir les SA et SS à z&eacute;ro apr&eacute;s la virgule
	$ss=round($frmss,0);
	$sa=round($frmsa,0);
	//echo 'cod'.$frmcodar;
	//echo 'grp'.$frmcodgrp;
	//echo 'etat'.$frmcodetat;
	//echo 'type'.$frmcodtype;
	//echo 'lib'.$frmlib;
	//echo 'ud'.$frmud;
	//echo 'ges'.$frmmges;
	
	if (empty($frmcodar)||empty($frmcodgrp)||empty($frmcodetat)||empty($frmcodtype)||empty($frmlib)||empty($frmud)||empty($frmmges))
	{
	?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php }
	else
	{
	//tester les constructeurs et les references
		if ((empty($constp1)||empty($refp1))&&(empty($constp2)||empty($refp2))&&(empty($constv)||empty($refv)))//test/
	//	if ($constp1 == 1) //POUR ANNULER TEST CONTRUCTEUR
		{
		?>
			<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les r&eacute;f&eacute;rences !!!");
			</script>
		<?php }
		else
		{
		//$d1=0;
		$req="INSERT INTO ART VALUES (". $frmcodar." , ".$frmcodetat." , ".$frmcodtype." , ".$sa." , ".$ss." , ".$frmud.", ".$frmexo." , ".$frmmges." , ".$frmcodsgrp." , ".$frmcodgrp." , ".$frmdl." , ".$frmds.", 0, '".$dateacc1."' , '".$dateacc1."', 0, '".$dateacc1."', ".$frmnumar.", 'c', 1, ".$frmcle." , ".$frmnop." , ".$_SESSION['exe'].", '".$frmlib."' , '".$dateacc1."', ".$frmtyporg.", '".$frmdimen."', ".$frmdom." , ".$frmcmoy." , ".$frmnbv.", ".$frmfodek." )";
		echo $req;
		$cur= odbc_exec($cnx,$req );
		if(!$cur)
		{
			echo 'la requette a echou&eacute;e! <a href="nouv_art.php" class="van">essayer de nouveau</a>';
		}
		else
		{

		//creation de nouvelle operation
		$ope="insert into operat values (".$frmnop.", '".$dateacc1."', 'ART', '".$login."','a',".$_SESSION['exe'].")";
		//echo $ope;
		$curop= odbc_exec($cnx,$ope);

			//pour les articles non parcs
			if (empty($constv)||empty($refv))
			{
			//pas de reference du fabriquant de la pièce
				$constructeur=0;
			}
			else 
			{
				$reqref="INSERT INTO refart values(".$constv." , ".$frmcodar.", '".$refv."' , '".$dateacc1."',1,1)";
				$curref= odbc_exec($cnx,$reqref );
			}
			if (empty($constp1)||empty($refp1))
			{
				$fabriquant1=0;
			//pas de reference du fabriquant de la pièce
			}
			else 
			{
				$reqref1="INSERT INTO refart values(".$constp1." , ".$frmcodar.", '".$refp1."' , '".$dateacc1."',0,1)";
				$curref1= odbc_exec($cnx,$reqref1);
			}
			if (empty($constp2)||empty($refp2))
			{//pas de reference du fabriquant de la pièce
				$fabriquant2=0;
			}
			else 
			{	
				$reqref1="INSERT INTO refart values(".$constp2." , ".$frmcodar.", '".$refp2."' , '".$dateacc1."',0,1)";
				$curref1= odbc_exec($cnx,$reqref1);
			}
			// ---- insertion dans l'historique des alertes------
			$req_alert="INSERT INTO HISTALERT values(". $frmcodar.",'".$dateacc1."', 1 ,".$_SESSION['exe'].",".$frmnop.",".$_SESSION['exe'].", 1)";
			$res_alert= odbc_exec($cnx,$req_alert);
			// la cr&eacute;ation de la liste des magasins consommateurs
			$cpt=1;
			for($j=1;$j<=$nbmag1;$j++)
			{ 
				$chekmag="checkbox".$j;
				isset($_POST[$chekmag]) ? $mag1 = $_POST[$chekmag] : $mag1 = '0';
				if($mag1 != '0')
				{
				$reqmag1="INSERT INTO artmag values(".$frmcodar." , ".$mag1." , ".$cpt.")";
				//echo $reqmag1;
				$curmag1= odbc_exec($cnx,$reqmag1);
				$cpt+=1;
				}		
			}
			if($cpt > 1)
			{
				// la creation des stocks des magasins :
				$reqmag="select magcod from artmag where artcod=".$frmcodar;
				$curmag= odbc_exec($cnx,$reqmag );
				while (odbc_fetch_row($curmag))     
				{
					$codm =odbc_result($curmag,1);
					$reqstk="insert into stk values (".$frmcodar." , ".$codm." , ".$_SESSION['exe']." , 0 , '".$dateacc1."' , 0 , 0 , 0 , ".$frmud.")";
					$curstk= odbc_exec($cnx,$reqstk);
                                        
                                        $exepre = (int)$_SESSION['exe'] - 1;
                                        
                                        $reqstkinit ="insert into init values (".$frmcodar." , ".$codm." , $exepre , ".$_SESSION['exe']." , 0 , '".$dateacc1."')";
					$curstkinit = odbc_exec($cnx,$reqstkinit);
                                        
				}
			}
			/////////////////////////////////////////////////////////////
			//la mise à jour des fichiers P1ind , P2indc , P2ini
			////////////////////////////////////////////////////////////
			//v&eacute;rifier si l article existe dans qs36f ou non !!!!!!!!
/*			$reqv1="select count(*) from p1in".$_SESSION['exe']." where P1CODART=".$frmcodar;
			$curv1=odbc_exec($cnx1,$reqv1);
			$nbv1=odbc_result($curv1,1);
			
			// on l'ajoute dans les fichiers p1 , p2 
			if($nbv1==0)
			{
				// p1in2009
				$reqp1in="insert into p1in".$_SESSION['exe']." values (0 , ".$frmcodar." , '".$frmlib."' , ".$mois." , ".$annee." ,  '".$constv."' , '".substr($refv,1,10)."' , '".$constp1."' , '".substr($refp1,1,10)."' , '".$constp2."' , '".substr($refp2,1,10)."' , ' ' , ' ' ,  ' ' , ' ' , ".$dateacc1." , 0)";
				//echo $reqp1in;
				//$curp1ini= odbc_exec($cnx1,$reqp1in);
				
				//p2ini09*/
				
				/*
				//echo 'ud'.odbc_result($curud,2);
				$reqp2ini="insert into p2ini".$_SESSION['exe']." values (0 , ".$frmcodar." , ' ' , '".$nud."' , ".$frmsa." , ".$frmss." , ".$ds1." , ".$dl1." , '".$dateacc1."' , '".$dateacc1."' , 0 , 0 , '".$dateacc1."' ,  0 , '".$dateacc1."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0 , 1 , 0 , 0 , 0 , 0 , 2 , 0 , 0 , 0 , 0)";
				//echo $reqp2ini;
				//$curp2ini= odbc_exec($cnx2,$reqp2ini);
			}
			*/
			
			// version finale !!!! pour les fichier de qs36f
			//// le 07 09 2010
				$requd="select * from UDIST where udcod=".$frmud;
				$curud= odbc_exec($cnx,$requd);
				$nud=substr(odbc_result($curud,2),0,1);
				
			if (($frmcodgrp < 10)||($frmcodgrp==84)||($frmcodgrp==88)||($frmcodgrp==96)||($frmcodgrp==67)||($frmcodgrp==68)||($frmcodgrp==11)||($frmcodgrp==12))
			{
				/*
				$reqp1in="insert into p1in".$_SESSION['exe']." values (0 , ".$frmcodar." , '".substr($frmlib,0,20)."' , ".$mois." , ".$annee." ,  '".$constv."' , '".substr($refv,1,10)."' , '".$constp1."' , '".substr($refp1,1,10)."' , ' ' , ' ' , ' ' , ' ' ,  ' ' , ' ' , ".$dateacc1." , 0)";
					//echo '<br>'.$reqp1in;
					$curp1ini= odbc_exec($cnx1,$reqp1in);
					
				$reqp2inic="insert into p2indc".$annee1." values (0 , ".$frmcodar." , ' ' , '".$nud."' , ".$frmsa." , ".$frmss." , ".$ds1." , ".$dl1." , '".$dateacc1."' , '".$dateacc1."' , 0 , 0 , '".$dateacc1."' ,  0 , '".$dateacc1."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0 )";
				$curp2inic= odbc_exec($cnx1,$reqp2inic);
				
				
				$reqp2inip="insert into p2indp".$annee1." values (0 , ".$frmcodar." , ' ' , '".$nud."' , ".$frmsa." , ".$frmss." , ".$ds1." , ".$dl1." , '".$dateacc1."' , '".$dateacc1."' , 0 , 0 , '".$dateacc1."' ,  0 , '".$dateacc1."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0 )";
				//echo '<br>'.$reqp2inip;
				$curp2inip= odbc_exec($cnx1,$reqp2inip);
				
				$reqp2ini10="insert into p2ini".$annee1." values (0 , ".$frmcodar." , ' ' , '".$nud."' , ".$frmsa." , ".$frmss." , ".$ds1." , ".$dl1." , '".$dateacc1."' , '".$dateacc1."' , 0 , 0 , '".$dateacc1."' ,  0 , '".$dateacc1."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0 )";
				//echo '<br>'.$reqp2ini10;
				$curp2ini10= odbc_exec($cnx1,$reqp2ini10);
				*/
			// version finale pour les fichier de stkart de Samira !!!   ?????????????
				// le 07 09 2010
				/*if($frmcodgrp<10)
				$frmcodar1='0'.$frmcodar;
				else 
				$frmcodar1=$frmcodar;*/
				$reqp1in4="insert into art values (0 , ".$frmcodar." , '".substr($frmlib,0,20)."' , ".$mois." , ".$annee." ,  '".$constv."' , '".substr($refv,1,10)."' , '".$constp1."' , '".substr($refp1,1,10)."' , ' ' , ' ' , ' ' , ' ' ,  ' ' , ' ' , ".$dateacc1." , 0)";
					//echo '<br>'.$reqp1in4;
					$curp1ini4= odbc_exec($cnx4,$reqp1in4);
				
				
				$reqp2inic4="insert into stkart values (0 , ".$frmcodar." , ' ' , '".$nud."' , ".$frmsa." , ".$frmss." , ".$ds1." , ".$dl1." , '".$dateacc1."' , '".$dateacc1."' , 0 , 0 , '".$dateacc1."' ,  0 , '".$dateacc1."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0, 01 , 0 , 0 , 0 , 0  , 02 , 0 , 0 , 0 , 0 )";
				$curp2inic4= odbc_exec($cnx4,$reqp2inic4);
				
				$reqp2ini4="insert into STKINI".$_SESSION['exe']." values (0 , ".$frmcodar." , ' ' , '".$nud."' , ".$frmsa." , ".$frmss." , ".$ds1." , ".$dl1." , '".$dateacc1."' , '".$dateacc1."' , 0 , 0 , '".$dateacc1."' ,  0 , '".$dateacc1."' , 0 , 4610 , 0 , 0 , 0 , 0 , 4620 , 0 , 0 , 0 , 0 , 4630 , 0 , 0 , 0 , 0 , 4640 , 0 , 0 , 0 , 0 , 4650 , 0 , 0 , 0 , 0 , 4660 , 0 , 0 , 0 , 0 , 4670 , 0 , 0 , 0 , 0 , 4680 , 0 , 0 , 0 , 0, 01 , 0 , 0 , 0 , 0  , 02 , 0 , 0 , 0 , 0 )";
				$curp2ini4= odbc_exec($cnx4,$reqp2ini4);
			}
			?>
			<script language="javascript">
			window.location = 'ges_art.php';
			</script>
		<?php }
		}	
	}			
}
?>
<form name="ajout" action="" method="post">
<table align="center" width="85%">
  <tr><td><div align="center" class="Titre_bleu">Cr&eacute;ation d'article</div><br></td></tr>

<tr><td>
<table width="100%" align="center" >
<tr><td width="100%">
<fieldset><legend>Identit&eacute; : </legend>
<table width="100%">
   <tr>
    <td width="19%"><span class="Libelle">Groupe :</span></td>
    <td width="1%"><span class="rouge2">*</span></td>
    <td width="31%"><select name="grp" onChange="javascript:JSsougroupe();"/>
    <option value=""/>  
    <?php
	 //echo $datesys;
	 if($prof==16)
	 $req="select * from grp where ETATCOD = 1 and grpcod >=60 and grpcod < 65";
	 else
	$req="select * from grp where ETATCOD = 1 order by grpcod";
	$cur= odbc_exec($cnx,$req );
	while (odbc_fetch_row($cur))     
	{
		$codg =odbc_result($cur,1);
		$nomg =odbc_result($cur,2);
		$dcrg =odbc_result($cur,3);
		if ($codg==$grp)
		{
			$grpparc =odbc_result($cur,7);
                        
			echo "<option value=\"{$codg}\" selected=\"selected\">".$codg." - ".$nomg."</option>";
		}
		else
		echo "<option value=\"{$codg}\">".$codg." - ".$nomg."</option>";			
	}
	?>	</td>    
    <td width="22%"><span class="Libelle">Sous groupe :</span></td>
    <td width="2%"><span class="rouge2">*</span></td>
    <td width="25%"><select name="sgrp" onChange="javascript:JSchangesgrp();"/>
     <option value=""/>  
    <?php if($grp !=null)
	{
	//$numarticle[2]=$grp%10;
	//$numarticle[1]=($grp-$numarticle[2])/10;
	$reqsgrp="select * from sgrp where grpcod =".$grp." order by sgrcod";
	$curs= odbc_exec($cnx,$reqsgrp );
	while (odbc_fetch_row($curs))     
	{
		$cods =odbc_result($curs,1);
		$noms =odbc_result($curs,2);
		$dcrs =odbc_result($curs,3);
		if ($sgrp==100)
		{
			$sgrp1=0;
			if($sgrp1==$cods)
			echo "<option value=\"{$cods}\" selected=\"selected\">".$cods." - ".$noms."</option>";			
			else
			echo "<option value=\"{$cods}\">".$cods." - ".$noms."</option>";	
			//$sgrp=100;
		}
		else
		{
			if($sgrp==$cods)
			echo "<option value=\"{$cods}\" selected=\"selected\">".$cods." - ".$noms."</option>";			
			else
			echo "<option value=\"{$cods}\">".$cods." - ".$noms."</option>";			
		}
	}
	}
	echo "</td></tr>";	
	//echo $reqsgrp;
	?>
    <tr>
    <td width="19%"><span class="Libelle">Num :</span></td>
    <td width="1%">&nbsp;</td>
    <td width="31%"><input type="text" name="numa" maxlength="3" value="<?php echo $numa;?>" onChange="javascript:JSnum();" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/>
   <input type="hidden" name="numart1" value="<?php echo $numa;?>"/>	</td>
   <?php 
   //echo 'srp1111'.$sgrp;
   if($sgrp !=null)
{
	$cent=0;
	$dix=0;
	$n12=0;
	$gr2=0;
	$gr1=0;
	$sgr2=0;
	$sgr1=0;
	$gr2=$grp%10;
	$gr1=($grp-$gr2)/10;
	$sgr2=$sgrp%10;
	$sgr1=($sgrp-$sgr2)/10;
	//echo 'sgr2'.$sgr2;
//	echo 'sgr1'.$sgr1;
	if($sgrp==100) 
	{
		$sgr2=0;
		$sgr1=0;
	}
	  if($numa!=null)
   {
   		
  		if ($numa>=100)
		$cent=($numa-($numa%10)-(($numa-($numa%10))%100))/100;
		else $cent=0;
		//echo $numarticle[5]."a";
		$n11=($numa-($numa%10))/10;
		//echo $n11;
		
		if ($numa>=10)
		$dix=($numa-($cent*100)-($numa%10))/10;
		else $dix=0;
		$n12=$numa%10;
		//echo $cent."a";
		//echo $dix."a";
		//echo $n12."a";
		/*
		calcul de la lettre cl&eacute;
		*/
		$Vcal1 = Nval($gr1);
		//echo $Vcal1 . '<br>';
		$Vcal2 = Nval($sgr1);
		//echo $Vcal2 . '<br>';
		$Vcal3 = Nval($cent);
		//echo $Vcal3 . '<br>';
		$Vcal4 = Nval($n12);
		//echo $Vcal4 . '<br>';
		$som=($Vcal1)+$gr2+($Vcal2)+$sgr2+($Vcal3)+$dix+($Vcal4);
		//echo $som;
		if(($som%10)==0)
		$cle=0;
		else
		{
		$dixene=($som-($som%10))/10;
		$dixene++;
		$dixene1=$dixene*10;
		//echo $dixene;
		//$numarticle[8]=$cle;		
		$cle=$dixene1-$som;
		}
		/*
		tester si l'article existe ou non !!
		*/
		$code1=$gr1.$gr2.$sgr1.$sgr2.$cent.$dix.$n12.$cle;
		$nbar=0;
		$reqart="select count(*) from art where artcod =".$code1;
		//echo $reqart;
		$curart= odbc_exec($cnx,$reqart);
		$nbar=odbc_result($curart,1);
		//echo "nbar".$nbar."<br>";
		//echo "code1".$code1."<br>";
		if($nbar==1)
		{
		?>
		<script language="javascript">
		alert('Article existant !!');
		window.location = 'nouv_art.php';
		</script>
		<?php }
	}
	else
   $code1=$gr1.$gr2.$sgr1.$sgr2;
  }
   ?>
   <td width="22%"><span class="Libelle">Code :</span></td>
   <td width="2%">&nbsp;</td>
   <td width="25%"><input name="codart" type="text" disabled="disabled" value="<?php echo $code1;?>"/>
	<input type="hidden" name="code1" value="<?php echo $code1;?>"/>	
	<input type="hidden" name="cle" value="<?php echo $cle;?>"/>	</td>
    <tr>
    <td width="19%"><span class="Libelle">D&eacute;signation :</span> </td>
    <td width="1%"><span class="rouge2">*</span></td>
    <td width="31%"><input name="lib" type="text" value=""/ maxlength="80" size="40">
    <input type="hidden" name="date" value="<?php echo $dateacc;?>"/></td>
	<td width="22%"><span class="Libelle">Type :</span> </td>
	<td width="2%"><span class="rouge2">*</span></td>
	<td width="25%"><select name="type"/>
	<?php $reqtyp="select * from TYPART ";
	$curtyp= odbc_exec($cnx,$reqtyp );
	while (odbc_fetch_row($curtyp))     
	{
		$codty =odbc_result($curtyp,1);
		$nomty =htmlentities(odbc_result($curtyp,2));
		echo "<option value=\"{$codty}\">".$codty." - ".$nomty."</option>";			
	}
	?>	
	</select>	</td></tr>
	<tr>
	  <td><span class="Libelle">Domaine :</span></td>
	  <td><span class="rouge2">*</span></td>
	  <td><select name="dom"/>
	  <option value=""> </option>
	  <?php $reqdom="select * from domaine where etatcod=1";
	$curdom= odbc_exec($cnx,$reqdom );
	while (odbc_fetch_row($curdom))     
	{
		$coddom =odbc_result($curdom,1);
		$nomdom =odbc_result($curdom,2);
		echo "<option value=\"{$coddom}\">".$coddom." - ".$nomdom."</option>";		
	}
	?>	</td>
	  <td><span class="Libelle">Nbr/V&eacute;hicule:</span></td>
	  <td>&nbsp;</td>
	  <td><input name="nbv" type="text" value=""/ maxlength="2" size="20" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"></td></tr>
	<tr>
	  <td><span class="Libelle">Organe/Kit/Pi&egrave;ce:</span></td>
	  <td><span class="rouge2">*</span></td>
	  <td><select name="org"/><option value="3">Pi&egrave;ce</option>
	  <option value="2">Kit</option>
	 <option value="1">Organe</option></td>
	  <td><span class="Libelle">Dimension:</span></td>
	  <td>&nbsp;</td>
	  <td><input name="dimen" type="text" value=""/ maxlength="15" size="20"></td></tr>
<?php if($grpparc==1)
  {
  ?>
  <tr>
  <td width="19%"><span class="Libelle">Constructeur v&eacute;hicule:</span></td>
  <td width="1%"><span class="rouge2">*</span></td>
  <td><select name="constv"/>
    <option> </option>
    <?php $reqfrs="select * from const where consttyp='v'";
	$curfrs= odbc_exec($cnx,$reqfrs );
	while (odbc_fetch_row($curfrs))     
	{
		$codfrs =odbc_result($curfrs,1);
		$nomfrs =odbc_result($curfrs,2);
		echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
	}
  ?></td>
  <td><span class="Libelle">R&eacute;f&eacute;rence constructeur :</span></td>
  <td>&nbsp;</td>
  <td><input name="refconstv" type="text" value=""/ maxlength="40" size="25"></td>
  </tr>
  <?php }
  ?>
  <tr>
    <td><span class="Libelle">Fabriquant pi&egrave;ces 1  :</span></td>
    <td><span class="rouge2">*</span></td>
    <td><select name="constp1"/> <option> </option>
      <?php 
	 // $reqfrs="select * from const where consttyp='p'"; //modification provisoire
      $reqfrs="select * from const";
	$curfrs= odbc_exec($cnx,$reqfrs );
	while (odbc_fetch_row($curfrs))     
	{
		$codfrs =odbc_result($curfrs,1);
		$nomfrs =odbc_result($curfrs,2);
		echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
	}
  ?></td>
    <td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 1: </span></td>
    <td><span class="rouge2">*</span></td>
    <td><input name="refconstp1" type="text" value=""/ maxlength="40" size="25"></td>
  </tr>
  <tr>
    <td><span class="Libelle">Fabriquant pi&egrave;ces  2:</span></td>
    <td><span class="rouge2"></span></td>
    <td><select name="constp2"/> <option> </option>
      <?php $reqfrs="select * from const where consttyp='p'";
	$curfrs= odbc_exec($cnx,$reqfrs );
	while (odbc_fetch_row($curfrs))     
	{
		$codfrs =odbc_result($curfrs,1);
		$nomfrs =odbc_result($curfrs,2);
		echo "<option value=\"{$codfrs}\">".$codfrs." - ".$nomfrs."</option>";			
	}
  ?>    </td>
    <td><span class="Libelle">R&eacute;f&eacute;rence fabriquant 2: </span></td>
    <td>&nbsp;</td>
    <td><input name="refconstp2" type="text" value=""/ maxlength="40" size="25"></td>
  </tr>
  </table>
</fieldset></td></tr>
  <tr><td>
  <fieldset>
<legend>Gestion : </legend>
<table width="100%"><tr>
    <td width="197"><span class="Libelle">Etat :</span></td>
    <td width="6"><span class="rouge2">*</span></td>
    <td colspan="2"><select name="etat"/>
		<option value="01">01 - Actif </option>
        <option value=""> </option>
		<option value="02">02 - En attente </option>
    <?php /* $reqeta="select * from ETAT";
	$cureta= odbc_exec($cnx,$reqeta );
	while (odbc_fetch_row($cureta))     
	{
		$codet =odbc_result($cureta,1);
		$nomet =odbc_result($cureta,2);
		echo "<option value=\"{$codet}\">".$codet." - ".$nomet."</option>";			
	} */
	?>	</td>
	
    <td width="168"><span class="Libelle">Unit&eacute; de distribution :</span></td>
    <td width="10"><span class="rouge2">*</span></td>
    <td colspan="2"><select name="ud"/>
      <?php $requd="select * from UDIST order by udcod";
	$curud= odbc_exec($cnx,$requd );
	while (odbc_fetch_row($curud))     
	{
		$codud =odbc_result($curud,1);
		$nomud =odbc_result($curud,2);
		$n1 =odbc_result($curud,4);
		//$n2=odbc_result($curud,2);
		echo "<option value=\"{$codud}\">".$nomud." - ".$n1."</option>";			
	}
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"nop\" value=\"{$codop }\"/>";
	?>  	</td>
  	</tr>
  	<tr>
  	  <td colspan="2"><span class="Libelle">Delais de securit&eacute; :</span> </td>
  	  <td width="76"><input name="ds" type="text" value=""  maxlength="3" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	  <td width="108"><span class="Libelle"> : Jours</span></td>
  	  <td><span class="Libelle">Delais de livraison :</span> </td>
  	  <td>&nbsp;</td>
  	  <td width="88"><input name="dl" type="text" value="" maxlength="3" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
  	  <td width="107"><span class="Libelle">: Jours</span></td>
  	</tr>
  <tr>
    <td colspan="2"><span class="Libelle">Consommation moyenne mensuelle :</span></td>
    <td colspan="2"><input name="cmoy" type="text" value="" maxlength="10" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
    <td><span class="Libelle">Mode de gestion :</span></td>
    <td>&nbsp;</td>
    <td colspan="2"><select name="mges"/>
      <option value="01">Automatiquement</option>
      <option value="02">Sur demande de l'utilisateur</option></td>
  </tr>
  <tr>
    <td colspan="2"><span class="Libelle">Exon&eacute;r&eacute; T.V.A  :</span></td>
    <td colspan="2"><select name="exo">
	<option value="01">Non</option>
	<option value="02">Oui</option>
	</select>
    </td>
    <td><span class="Libelle">Fodek :</span></td>
    <td>&nbsp;</td>
    <td colspan="2"><select name="fodek">
      <option value="01">Non</option>
      <option value="02">Oui</option>
    </select></td>
  </tr>
</table>
  </fieldset></td></tr>
   <tr><td width="100%">
  
  <fieldset>
<legend>Magasins de stockage : </legend>
<table width="70%" align="center">
<?php $back_color= "#E1E1E1" ;  
	$back_color2= "#F2F2F2" ;                          
	$bgcolor = $back_color2;
	if ($prof==16)
	$reqm="select * from mag where ETATCOD = 1 and magcod=4671";
	else
	$reqm="select * from mag where ETATCOD = 1 order by magcod";
	$curm= odbc_exec($cnx,$reqm );
	$m=1;
	while (odbc_fetch_row($curm))     
	{
		$codma =odbc_result($curm,1);
		$nomma =htmlentities(odbc_result($curm,2));
		$checkbox="checkbox".$m;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		echo '<tr bgcolor="'.$bgcolor.'">';
  		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'" /></td>';
//  		echo '<td><input type=checkbox name="'.$checkbox.'" value="'.$codma.'" id="'.$checkbox.'" checked="checked"/></td>';
		echo '<td>'.$codma.'</td>';
		echo '<td>'.$nomma.'</td></tr>';
		$m+=1;				
	}
	$nbmag=$m-1;
?>
<input type="hidden" name="nbmag" value="<?php echo $nbmag;?>"/>
 </table></fieldset></td></tr>
 <tr><td><span class="rouge">* Champs obligatoires</span></td></tr> 
</table>
<table align="center">
  <tr><td><table align="center">
<tr>
	<td><input type="submit" name="envoyer" value="Envoyer" onClick="javascript:JSVerif();"/></td> <td>&nbsp;</td>
	<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td> <td>&nbsp;</td>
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