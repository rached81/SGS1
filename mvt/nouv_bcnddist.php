<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebcn=$_REQUEST['exebcn'];
$code=$_REQUEST['code'];

if(isset($_GET['art']))
$artc=$_REQUEST['art'];
else $artc=0;

//echo 'cc'.$artc;

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);
//  ********************
$reqentete="select * from bcne where bcncod=".$code. " and bcnexe =".$exebcn;
$curentete= odbc_exec($cnx,$reqentete);
$row_Recordset1 = odbc_fetch_row($curentete);
if ( $row_Recordset1 != null ) 
{
	
$codbcn =odbc_result($curentete,1);
$exebcn =odbc_result($curentete,2);
$mag =odbc_result($curentete,3);
$date =substr(odbc_result($curentete,4), 6, 2).'/'.substr(odbc_result($curentete,4), 4, 2).'/'.substr(odbc_result($curentete,4), 0, 4);
$etat =odbc_result($curentete,5);
$jou =odbc_result($curentete,6);

}

// nombre d'article 
	$reqnbart="select count(*) from bcnd where bcncod=".$code. " and bcnexe =".$exebcn;
	$curnbart=odbc_exec($cnx,$reqnbart);
	$nbart=odbc_result($curnbart,1);
	
//***************************************************************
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
	window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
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
		window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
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
		window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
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
	if(isset($_POST[$nombt]))
	{
		//$ajoucod=$_POST['cod'];
		$ajoucod=$_POST['codart'.$j];
		
		$ajouaffcod=$_POST['affcod'.$j];
		$ajouaffdest=$_POST['affdest'.$j];
		$ajouaffnum=$_POST['affnum'.$j];
		
		$ajoutaff=$ajouaffdest.$ajouaffnum;
		$ajouprop=$_POST['qtedem'.$j];
		
		/////////////////////////////////////////////
		////        il faut tester si l affectation est differente pour le m&ecirc;me article 
		////////////
		$reqtest="select count(*) from bcnd where artcod=".$ajoucod." and AFFANAL='".$ajoutaff."' and AFFCOD='".$ajouaffcod."' and BCNEXE=".$exebcn." and BCNCOD=".$code;
		$curtest=odbc_exec($cnx,$reqtest);
		$nbtest=odbc_result($curtest,1);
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
	//echo 'ajj'.$ajoucod;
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
		$reqselect='select * from bcnd where bcnexe = '.$exebcn.' and bcncod='.$code.' and artcod='.$ajoucod;
		$curselect= odbc_exec($cnx,$reqselect);
		$row_Recordselect = odbc_fetch_row($curselect);
		
		///////////////////////////////////////
		//////            il est possible de trouver le m&ecirc;me article plusieur fois 
		/////                 mais à differente affectation 
		

		/*if ( $row_Recordselect != null ) 
		{	
			?>
				<script language="javascript">
				alert ('Article d&eacute;jà saisi');
				window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>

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
			window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>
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
			window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>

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
//echo $reqajoua;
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
				
					
				}
				else 
				{
				?>
					<script language="javascript">
					alert ('Code article invalide');
					window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>

					</script>
				<?php 
				}
					
			}
		}			
	//}
	?>
	<script language="javascript">
	window.location ='nouv_bcnd.php?code='+<?php echo $code;?>+'&exebcn='+<?php echo $exebcn;?>

	</script>
	<?php 
}
}
	


?>
<head>
<title>Ajout Bcn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Libelle {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Titre_bleu {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function JSAnnuler() { 
var cod=document.ajout.code.value;
var exe=document.ajout.exeb.value; 
window.location = 'nouv_bcnd.php?code='+cod+'&exebcn='+exe;

}

function JSSupp() { 
var cod=document.ajout.code.value;
var exe=document.ajout.exeb.value; 
resultat = confirm('Voulez-vous vraiment supprimer ce BCN ?');
 if(resultat==1)
 {
	window.location = 'supp_bcn.php?code='+cod+'&exebcn='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }

}

function SupprimerArt(code,exe,art) { 

resultat = confirm('Voulez-vous vraiment supprimer cet article du BCN ?');
 if(resultat==1)
 {
	window.location = 'supp_bcn_art.php?code='+code+'&exebcn='+exe+'&artcod='+art;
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
window.location = 'nouv_bcnd.php?code='+cod+'&exebcn='+exe+'&art='+art;
}


function JSRetour() { 
window.location='ges_bcn.php';
}
</script>
</head>

<?php if(isset($_POST['entete']))
{
$login=$_SESSION['login'];
$cod=$_POST['code'];
//$typdap=$_POST['typdap'];
$jou=$_POST['jou'];
$codop=$_POST['codop'];
//$urg=$_POST['urg'];
//$exo=$_POST['exo'];
$mag=$_POST['mag'];
if (empty($mag))
{
?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
<?php }
else
{	//cr&eacute;ation d'une operation
	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'bcne' , '".$login."' , 'a' , ".$exebcn.")";
	echo $reqopr;
	$curoper= odbc_exec($cnx,$reqopr);
	//cr&eacute;ation d'une ent&ecirc;te de BCN
	$req="insert into bcne values (".$cod." , ".$exebcn." , ".$mag." ,  '".$dateacc1."' , 1 , ".$jou." , ".$exebcn." , ".$srv.")";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	//echo $req;
	if(!$cur)
	{
	echo 'la requette a echou&eacute;e! <a href="nouv_bcn.php" class="van">Essayez de nouveau</a>';
	}
	else
	{
	?>
	<script language="javascript">
	window.location ='nouv_bcndd.php?code='+<?php echo $cod;?>+'&exebcn='+<?php echo $exebcn;?>;
	</script>
	<?php }	

}			
}
?>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="ajout" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Cr&eacute;ation de Bon de Consommation Normale (BCN) D&eacute;tail </p>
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
<?php 
	?>
	<input type="text" name="code1" value="<?php echo $codbcn;?>" disabled="disabled" size="10"/>	</td><td width="2%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $codbcn;?>"/>
	<input type="hidden" name="exeb" value="<?php echo $exebcn;?>"/>
	
	<td width="30%"><span class="Libelle">Date :</span> </td>
	<td width="15%"><input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
	</tr>
	<tr>
	  <td><span class="Libelle">Journal BCN:</span></td>
	  <td><select name="jou" disabled="disabled"/>
	    
          <option value="<?php echo $jou;?>"><?php echo $jou;?> </option>
          <?php 
	
	
?></td>
	<td>&nbsp; </td>
	<td><span class="Libelle">Exercice :</span></td>
	<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/> </td>
	</tr>
	<tr>
	  <td><span class="Libelle">Service Demandeur :</span></td>
	<td><input type="text" name="srv" value="<?php echo $srv;?>" disabled="disabled" size="10"/></td>
	<td>&nbsp;</td>
	
	<td><span class="Libelle">Magasin expediteur :</span></td>
	<td><select name="exp" disabled="disabled"/>
	  
        <option value="<?php echo $mag;?>"> <?php echo $mag;?> </option>
        <?php
	
	?>    </td>
	</tr>
	</table>
	</fieldset>
	</td>
	</tr>
	
	<tr>
	<?php 
	
	if($nbart>0)
	{
	?>
	<tr><td>
	<fieldset>
	<legend>Detail : </legend>
	<table border="1" cellpadding="0" cellspacing="0" width="100%">
	<tr>
	<td width="2%" rowspan="2">&nbsp;</td>
	<td width="3%" rowspan="2"><span class="Libelle"> N&deg;</span></td> 
	<td width="8%" rowspan="2" align="center"><span class="Libelle"> Code</span></td>
	<td width="18%" rowspan="2" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="25%" rowspan="2" align="center"><span class="Libelle"> D&eacute;signation</span></td>
	<td width="4%" rowspan="2" align="center"><span class="Libelle">U.D</span></td>
	<td width="5%" rowspan="2" align="center"><span class="Libelle">Qt&eacute; Dem </span></td>
	
	<td colspan="2" align="center"><span class="Libelle">Affectation Analytique </span></td>
	<td width="10%" rowspan="2" align="center"><span class="Libelle">Validation</span></td>
	</tr>
	<tr>
	  <td align="center" width="15%"><span class="Libelle">Aff Code </span></td>
	  <td align="center" width="10%"><span class="Libelle">Num Bus/Rame </span></td>
	  </tr>
	<input type="hidden" name="nbart" value="<?php echo $nbart;?>"/>
	<?php 
	$seq=1;
	$const=array();
	$reqdet="select * from bcnd where bcncod=".$code. " and bcnexe =".$exebcn." order by BCNSEQ";
	$curdet=odbc_exec($cnx,$reqdet);
	while (odbc_fetch_row($curdet))
	{
		$artcod = odbc_result($curdet,3);
		$udart = odbc_result($curdet,7);
		$qtedem = odbc_result($curdet,5);
		$qtedem1=(int) ($qtedem);
		$seqart = odbc_result($curdet,4);
		$refart= odbc_result($curdet,11);
		$affcod= trim(odbc_result($curdet,8));
		$affnum= trim(substr(odbc_result($curdet,9),1,4));
		$affdist= trim(substr(odbc_result($curdet,9),0,1));
		//$refart= odbc_result($cur2,8);
		$reqart='';
		$reqart="select * from art where artcod =".$artcod;
		$curart= odbc_exec($cnx,$reqart );
		//echo $reqart;
		$row_Recordsetart = odbc_fetch_row($curart);
		if ( $row_Recordsetart != null ) 
		{
			$artlib = odbc_result($curart,24);
			$artdl= odbc_result($curart,11);
			$artds= odbc_result($curart,12);
			$artss= odbc_result($curart,5);
			$artsa= odbc_result($curart,4);
			$artcmoy= odbc_result($curart,29);
		}
		$update="update bcnd set BCNSEQ =".$seq." where bcncod=".$code. " and bcnexe =".$exebcn." and artcod =".$artcod;
		$curupdate= odbc_exec($cnx,$update );
		//liste de references de l article 
	$ct=1;
	$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$artcod." and refart.etatcod=1";
	//echo $reqconst;
	$curconst= odbc_exec($cnx,$reqconst );
	$row_Recordsetconst = odbc_fetch_row($curconst);
	if ( $row_Recordsetconst != null ) 
	{
		$const[$ct][1] = odbc_result($curconst,2);
		$const[$ct][2] = trim(odbc_result($curconst,3));
		$const[$ct][3] =odbc_result($curconst,1);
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
		$const[$ct][2] =trim(odbc_result($curconst1,3));
		$const[$ct][3] =odbc_result($curconst1,1);
		$ct++;
		//echo $const[$ct][1];
	}
	$nbct=$ct-1;
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$exebcn.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';;
	}
	
	
	echo '</table></td><td width="30%">'.$artlib.'</td><td>';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if ($udart==01) echo $n1;
 	else echo $n1.'-'.$n2;
	}

echo '</td><td>'.$qtedem1.'</td>';
echo '<input type="hidden" name="qtedem'.$seq.'" value="'.$qtedem1.'"/>';
echo '<td  align="center"><input type="text" name="affcod'.$seq.'" value="'.$affcod.'" maxlength="7" size="7" />';
?> <a href="#" onClick="window.open('rech_aff_art.php?frm=ajout&ch=affcod<?php echo $seq;?>&art=<?php echo $artcod;?>&mag=<?php echo $mag;?>&srv=<?php echo $srv;?>','calendrier','width=700,height=350,scrollbars=1').focus();" ><img src="../images/louppe.gif" alt="Recherche" width="25" height="21"/></a>
<?php 
echo '</td>';
echo '<td><select name="affdest'.$seq.'">';
if($affdist=='A') 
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
  else if ($affdist=='B') 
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
  else if ($affdist=='C') 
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
  
  else if ($affdist=='D') 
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
  
  else if ($affdist=='E') 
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
  
  else if ($affdist=='F') 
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
  
  else if ($affdist=='M') 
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
   
  else if ($affdist=='T') 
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
  
  else if ($affdist=='V') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T" >T</option>
  <option value="V" selected="selected">V</option>
  <option value="S">S</option>';
  
   else if ($affdist=='S') 
echo ' <option value="A">A</option>
 <option value="B">B</option>
  <option value="C">C</option>
  <option value="D">D</option>
  <option value="E">E</option>
  <option value="F">F</option>
  <option value="M">M</option>
  <option value="T" >T</option>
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
echo '<input type="text" name="affnum'.$seq.'" value="'.$affnum.'" maxlength="4" size="5" /></td>';
echo '<td width="58"><input type="submit" name="valider'.$seq.'" value="Valider"/></td>';
echo '</tr>';
$seq +=1;
			
	}
	?>
</table>
	</fieldset></td></tr>	
	
	<?php 
	}
	if($nbart<10)
	{
	$seq=$nbart+1;
	?>
	<tr><td><fieldset>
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
	</td></tr>
	<?php 
	}
	?>
	
	
	
	<tr><td align="center">
	<table>
	<tr> 
	<td><input type="button" name="entete" value="Terminer" onClick="Javascript:JSRetour();"/></td>
	<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
	<td><input type="button" name="supprimer" value="Supprimer BCN" onClick="Javascript:JSSupp();"/></td>
	<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
	</tr>
	</table>
	</td></tr></table>
</td></tr></table>
</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
		</tr>
	</table>
</body>

