<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$code=$_REQUEST['code'];
$exebcn=$_REQUEST['exebcn'];

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);

//$mag=4671;

// si bcf existant 
$reqnb="select count(*) from bcnd where BCnCOD=".$code." and BCnexe=".$exebcn;
$curnb=odbc_exec($cnx,$reqnb);
$nb=odbc_result($curnb,1);

/////
$req="select * from bcne where bCnCOD=".$code." and BCnexe=".$exebcn;
$curreq=odbc_exec($cnx,$req);
$mag=odbc_result($curreq,3);
$datecr=substr(odbc_result($curreq,4),6,2).'/'.substr(odbc_result($curreq,4),4,2).'/'.substr(odbc_result($curreq,4),0,4);


if(isset($_GET['art']))
$artc=$_REQUEST['art'];
else $artc=0;

//echo 'cc'.$artc;
// nombre d'article 
	$reqnbart="select count(*) from bcnd where bcncod=".$code. " and bcnexe =".$exebcn;
	$curnbart=odbc_exec($cnx,$reqnbart);
	$nbart=odbc_result($curnbart,1);
// tester si l'article est stockable ou non ::
if($artc >0)
{

$req1="select count(*) from art where artcod=".$artc;
$cur1=odbc_exec($cnx,$req1);
$nbar=odbc_result($cur1,1);
//echo 'nb'.$nbar;
if ($nbar==0)
	{
	
	?>
	<script language="JavaScript">
	alert(" Code article erron&eacute; ");
	window.location ='maj_bcn.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
	</script>
	<?php 
}
else
{

	 /// article stockable ou non 
	 	$req2="select count(*) from artmag where artcod=".$artc." and magcod=".$mag;
		$cur2=odbc_exec($cnx,$req2);
		$nb2=odbc_result($cur2,1);
	//echo 'nb'.$nb2;
		if($nb2==0)
		{
			
		?>
		<script language="JavaScript">
		alert("Article non  stockable dans le magasin ");
		window.location ='maj_bcn.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
		</script>
		<?php 
		}
		else
		{
		
		$req3="select STKACT from stk where artcod=".$artc." and magcod=".$mag." and stkexe=".$_SESSION['exe'];
		$cur3=odbc_exec($cnx,$req3);
		$stk3=odbc_result($cur3,1);
		//echo 'stk3'.$stk3;
		if($stk3==0)
		{
		
		?>
		<script language="JavaScript">
		alert("Article en rupture de stock dans le magasin ");
		window.location ='maj_bcn.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
		</script>
		<?php 
		}
		
		}
		
}

}

//***************************************************************
//         recherche si il a valider un article ::

for ($j=1;$j<=$nbart;$j++)
{
	$nombt='valider'.$j;
	//echo $nombt;
	if(isset($_POST[$nombt]))
	{
		//$ajoucod=$_POST['cod'];
		$ajoucod=$_POST['artcod'.$j];
		
		$ajouaffcod=$_POST['affcod'.$j];
		$ajouaffdest=$_POST['affdest'.$j];
		$ajouaffnum=$_POST['affnum'.$j];
		
		$ajoutaff=$ajouaffdest.$ajouaffnum;
		$ajouprop=$_POST['qtedem'.$j];
		
		/////////////////////////////////////////////
		////        il faut tester si l affectation est differente pour le m&ecirc;me article 
		////////////
		$reqtest="select count(*) from bcnd where artcod=".$ajoucod." and AFFANAL ='".$ajoutaff."' and AFFCOD ='".$ajouaffcod."' and BCNEXE=".$exebcn." and BCNCOD=".$code;
		//echo $reqtest;
		$curtest=odbc_exec($cnx,$reqtest);
		$nbtest=odbc_result($curtest,1);
		//	echo $nbtest;
		if($nbtest<2)
		{
		$reqvalide="update bcnd set BCNQDEM=".$ajouprop." , AFFCOD='".$ajouaffcod."' , AFFANAL='".$ajoutaff."' where BCNCOD=".$code." and BCNEXE=".$exebcn." and ARTCOD=".$ajoucod;
		//echo $reqvalide;	
		$curvalide= odbc_exec($cnx,$reqvalide);
		}
		else
		{
		?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
		<?php
		}

	}
	
}

//***************************************************************

if(isset($_POST['ajouter']))
{
	$ajoucod=$_POST['cod'];
	$ajouseq=$_POST['ajouseq'];
	$ajouprop=$_POST['ajouprop'];
	
	if(empty($_POST['ajouprop'])) $ajouprop=0;

	if (empty($ajoucod))
	{
?>
		<script language="JavaScript">
			alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
	else
	{
		//article d&eacute;jas saisie :
		$reqselect='select * from bcnd where bcnexe = '.$exebcn.' and bcncod='.$code.' and artcod='.	$ajoucod;
		$curselect= odbc_exec($cnx,$reqselect);
		$row_Recordselect = odbc_fetch_row($curselect);
		///////////////////////////////////////
		//////            il est possible de trouver le m&ecirc;me article plusieur fois 
		/////                 mais Ã  differente affectation 
		
		/*if ( $row_Recordselect != null ) 
		{	
			?>
				<script language="javascript">
				alert ('Article d&eacute;jÃ  saisi');
				</script>
			<?php }
		else
		{*/
		//tester si l article existe dans le magasin
		$reqmag2="select count(*) from artmag where artcod =".$ajoucod." and magcod=".$mag;
		$curmag2= odbc_exec($cnx,$reqmag2);
		$nbmag2 =odbc_result($curmag2,1);
		
		if($nbmag2==0)
		{
			?>
			<script language="javascript">
				alert ('Article inexistant dans le magasin<?php echo $mag;?>');
			</script>
			<?php 
		}
		else
		{
			/*---------------------------------------------------------------------------------------
			-----           Si l'article est en rupture de stock  on ne peut pas l'ajouter    -------
			*///-------------------------------------------------------------------------------------
			$reqstk="select STKACT from stk where artcod=".$ajoucod." and STKEXE=".$_SESSION['exe']." and MAGCOD=".$mag;
			$curstk= odbc_exec($cnx,$reqstk);
			$stkmag= odbc_result($curstk,1);
			if($stkmag==0)
			{
			?>
			<script language="javascript">
				alert ('Article en rupture de stock dans le magasin<?php echo $mag;?>');
			</script>
			<?php 
			}
			else
			{
				//reference du constructeur
				$ref='';
				$reqref="select ref from refart where artcod =".$ajoucod." and construct=1";
				$curref= odbc_exec($cnx,$reqref );
				$row_Recordsetref = odbc_fetch_row($curref);
				if ( $row_Recordsetref != null ) 
				{
					$ref =substr(odbc_result($curref,1),0,39);
				}
				$reqajoua="select * from art where artcod =".$ajoucod;
				$curajou= odbc_exec($cnx,$reqajoua);
				$row_Recordsetajou = odbc_fetch_row($curajou);
				if ( $row_Recordsetajou != null ) 
				{	
					
					$artdl= odbc_result($curajou,11);
					$artds= odbc_result($curajou,12);
					$artss= odbc_result($curajou,5);
					$artud= odbc_result($curajou,6);
					$artcmoy= odbc_result($curajou,29);
					$encour=0;
					$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
					$qtecalc = round($qtecalc1,0);
					
					if($ajouprop==0) $ajouprop=$qtecalc;
					$req3="insert into bcnd values( ".$code." , ".$exebcn." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , 0 , ".$artud." , '' , '' , 1 , '".$ref."' )";
					//echo $req3;	
					$cur3= odbc_exec($cnx,$req3);
					//}
				}
				else 
				{
				?>
					<script language="javascript">
					alert ('Code article invalide');
					</script>
				<?php 
				}
				?>
		<script language="javascript">
		window.location ='maj_bcn.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
		</script>
		<?php 
			}
		//}			
	}
}
}
	


?>
<head>
<title>MAJ Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
var cod=document.ajout.code.value;
var exe=document.ajout.exebcn.value; 
window.location = 'maj_bcn.php?code='+cod+'&exebcn='+exe;
}

function JSRetour() { 
window.location='ges_bcn.php';
}

function SupprimerArt(code,exe,art) { 
resultat = confirm('Voulez-vous vraiment supprimer cet article du BCN ?');
 if(resultat==1)
 {
	window.location = 'supp_bcn_art1.php?code='+code+'&exebcn='+exe+'&artcod='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }

}
function JSArt() { 
var cod=document.ajout.code.value;
var exe=document.ajout.exe.value; 
var art=document.ajout.cod.value; 
window.location = 'maj_bcn.php?code='+cod+'&exebcn='+exe+'&art='+art;
}

</script>
</head>

<body background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Mise a  jour de Bon de Consommation Normale (BCN) </p>
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="90%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="23%"><span class="Libelle"> Num BCN: </span></td>
    <td width="30%">

	<input type="text" name="code1" value="<?php echo $code;?>" disabled="disabled" size="10"/>
	<input type="hidden" name="code" value="<?php echo $code;?>"/></td><td width="2%">&nbsp; </td>
	
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $datecr; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou" disabled="disabled"/>
	    
           <option value="CONS-01-13">CONS-01-13 </option>
		  
        </td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/>
	<input type="hidden" name="exebcn" value="<?php echo $_SESSION['exe'];?>"/> </td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv1" value="<?php echo $srv;?>" disabled="disabled" size="10"/></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp" disabled="disabled"/>
	  
        <option value="<?php echo $mag;?>"><?php echo $mag;?></option>
        </td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<?php
	if($nb>0)
	{
	?>
	
	<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="4%">&nbsp; </td> 
<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="15%" align="center"><span class="Libelle"> R&eacute;ference</span></td>
<td width="30%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; Dem </span></td>
<td width="13%" align="center"><span class="Libelle">Affectation Analytique</span></td>
<td width="13%" align="center"><span class="Libelle">N&deg; BUS/RAME</span></td>
<td width="13%" align="center"><span class="Libelle">Validation</span></td>
</tr>
<?php
$const=array();
$reqdet="select * from bcnd where bcncod=".$code." and bcnexe=".$exebcn." order by BCnSEQ";
$curdet= odbc_exec($cnx,$reqdet);
while(odbc_fetch_row($curdet)!=NULL)
{
$artcod =odbc_result($curdet,3);
$qtedem =odbc_result($curdet,5);
$artseq =odbc_result($curdet,4);
$udart =odbc_result($curdet,7);
$qteliv =odbc_result($curdet,6);
$affcod=odbc_result($curdet,8);
$district=substr(odbc_result($curdet,9),0,1);
$num=substr(odbc_result($curdet,9),1,4);
$reqart="select * from art where artcod =".$artcod;
$curart= odbc_exec($cnx,$reqart );
	//echo $reqart;
$artlib = odbc_result($curart,24);
$requd="select * from UDIST where udcod=".$udart;
$curud= odbc_exec($cnx,$requd );
$n1 =odbc_result($curud,2);
$n2 =odbc_result($curud,4);

// constructeur  /  fabriquant
	//Constructeur
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	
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
	
?>
<tr><td><a href="Javascript:SupprimerArt(<?php echo $code;?>,<?php echo $exebcn;?>,<?php echo $artcod;?>)"><img src="../images/x_1.gif" border="0"></a></td><td><input type="hidden" name="artcod<?php echo $artseq;?>" value="<?php echo $artcod;?>"/><?php echo $artseq;?></td><td><?php echo $artcod;?></td>

	<td><table>
	<?php for($i=1;$i<=$nbct;$i++)
	{
	echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	?>
	</table>
	</td>
	<td><?php echo $artlib;?></td><td>
<?php 
if ($udart==01) echo $n1;
 else echo $n1.'-'.$n2;
?>
</td>
  <td><input type="text" name="qtedem<?php echo $artseq;?>" value="<?php echo $qtedem;?>" size="5" maxlength="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" /></td>
<td><input type="text" name="affcod<?php echo $artseq;?>" value="<?php echo $affcod;?>" size="6" maxlength="7" onChange="Javascript:JSArt();" />
  <a href="#" onClick="window.open('rech_aff_art.php?frm=ajout&ch=affcod<?php echo $artseq;?>&art=<?php echo $artcod;?>&mag=<?php echo $mag;?>&srv=<?php echo $srv;?>','calendrier','width=700,height=350,scrollbars=1').focus();" ><img src="../images/louppe.gif" alt="Recherche" width="24" height="16"/></a></td>

<?php 
echo '<td><select name="affdest'.$artseq.'">';
 if($district=='A') 
echo ' <option value="A" selected="selected">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  else if ($district=='B') 
echo ' <option value="A">A</option>
 <option value="B" selected="selected">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  else if ($district=='C') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C" selected="selected">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  
  else if ($district=='D') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D" selected="selected">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  
  else if ($district=='E') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E" selected="selected">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  
  else if ($district=='F') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F" selected="selected">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  
  else if ($district=='M') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M" selected="selected">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
   
  else if ($district=='T') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T" selected="selected">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  
  else if ($district=='V') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V"  selected="selected">V</option>
  <option value="S">S</option>';
  
  else if ($district=='S') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S"  selected="selected">S</option>';
  
   else 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T">T</option>
  <option value="V">V</option>
  <option value="S">S</option>';
  
 echo '</select>';
 echo '<input type="text" name="affnum'.$artseq.'" value="'.$num.'" size="5" maxlength="4" /></td> <td width="58"><input type="submit" name="valider'.$artseq.'" value="Valider"/></td>';
echo ' </tr>';
}
?>
</table>
</fieldset></td></tr>
<?php
}
if($nb<10)
{
$seq=$nb+1;
?>

	<tr>
	<td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="15%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<?php 
	if ($artc>0)
	{
	?>
	<td width="65"><input type="text" name="cod" value="<?php echo $artc;?>" maxlength="8" size="10" onChange="Javascript:JSArt();" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<?php 
	}
	else
	{
	?>
	<td width="65"><input type="text" name="cod" value="" maxlength="8" size="10" onChange="Javascript:JSArt();" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<?php
	}
	?>
	
<td width="5%"><a href="#" onClick="window.open('rech_art_bcn.php?frm=ajout&ch=cod&mag=<?php echo $mag;?>','calendrier','width=700,height=350,scrollbars=1').focus();" ><img src="../images/louppe.gif" alt="Recherche" width="25" height="21"/></a></td>
	<td width="15%"><span class="Libelle"> Qt&eacute; Dem: </span></td>
	<td width="32"><input type="text" name="ajouprop" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
	<td width="58"><input type="submit" name="ajouter" value="Ajouter"/></td>
	<td width="94"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
	</tr>
</table>
</fieldset>
</td>
</tr>
<?php 
}
?>
	<tr><td align="center">
	<table>
	<tr>
	  <td><input type="submit" name="valider" value="Valider" /></td>
	  <td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	  <td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>

