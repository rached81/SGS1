<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exe1=$_SESSION['exe'];
$exe2=$_SESSION['exe']-1;
$exe3=$_SESSION['exe']-2;
$exedap=$_REQUEST['exedap'];
$code=$_REQUEST['code'];
$req="select * from dape where dapexe = ".$exedap." and dapcod=".$code;
$curdap= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdap);
if ( $row_Recordset1 != null ) 
{
	
$coddap =odbc_result($curdap,1);
$exedap =odbc_result($curdap,2);
$tachcod =odbc_result($curdap,3);
$etbcod =odbc_result($curdap,4);
$joucod =odbc_result($curdap,5);
$dapdate =odbc_result($curdap,8);
$urgent =odbc_result($curdap,10);
$mag =odbc_result($curdap,11);
$exo =odbc_result($curdap,12);
$a=substr($dapdate,0,4);
$m=substr($dapdate,4,2);
$j=substr($dapdate,6,2);
}
//$cod=$cod+1;

?>
<head>
<title>DApp detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
<script language="JavaScript" type="text/JavaScript">
<!--



function JSRetour() {
window.location='ges_dap.php';
}
function Supprimer(code,exe)
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DApp ?');
 if(resultat==1)
 {
  window.location='supp_dap.php?code='+code+'&exedap='+exe;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DApp ?');
 if(resultat==1)
 {
  window.location='supp_dap_art1.php?code='+code+'&exedap='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'nouv_dapd.php?code='+cod+'&exedap='+exe;
}

</script>
</head>
<body background="../images/sigle.gif">
<?php 
if(isset($_POST['ajouter']))
{
	$ajoucod=$_POST['ajoucod'];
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
	$reqselect='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' and artcod='.$ajoucod;
	$curselect= odbc_exec($cnx,$reqselect);
	$row_Recordselect = odbc_fetch_row($curselect);
	if ( $row_Recordselect != null ) 
	{	
		?>
			<script language="javascript">
			alert ('Article d&eacute;jà saisi');
			</script>
		<?php }
	else
	{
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
			$artexo= odbc_result($curajou,7);
			$vrai=0;
			// tester si l'article est exonor&eacute; lorsque la Dap est exonor&eacute;e!!!!
			if($exo==1)
			{
				if($artexo!=2)
				{
				$vrai=1;
				?>
				<script language="javascript">
				alert ('Article non exonor&eacute;');
				</script>
				<?php }
			}
			else
			{
				if($artexo==2)
				{
				$vrai=1;
				?>
				<script language="javascript">
				alert ('Article exonor&eacute;');
				</script>
				<?php }
			}		
			if($vrai==0)
			{
				if($ajouprop==0) $ajouprop=$qtecalc;
				$req3="insert into dapd values( ".$code." , ".$exedap." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , ".$ajouprop." , ".$artud." , '".$ref."' , 0 , ' ' , 1 )";
				//echo $req3;	
				$cur3= odbc_exec($cnx,$req3);
			}
		}
		else 
		{
		?>
			<script language="javascript">
			alert ('Code article invalide');
			</script>
		<?php 
		}
	}
   }
}
}// validation  !!
//**********************************************************************************
if(isset($_POST['valider']))
{

$nbart=$_POST['nbart'];
if($nbart==0)
{
?>
	<script language="javascript">
	alert('ajouter un article au moins');
	window.location ='nouv_dapd.php?code='+<?php echo $code;?>+'&exedap='+<?php echo $exedap;?>
	</script>
	<?php 
}
else
{
	for ($j=1 ; $j<=$nbart ;$j++)
	{
		$codart=$_POST['codart'.$j];
		$obs=$_POST['obs'.$j];
		$qtecom=$_POST['qtecom'.$j];
		if(empty($_POST['qtecom'.$j])) $qtecom=0;
		$nbct=$_POST['nbct'.$j];
		if($nbct<2)
		{
		$fabnv=$_POST['fabnv'.$j];
		$refnv=$_POST['refnv'.$j];
		$refnv2= str_replace("'", " ",$refnv);
		}
				
		
		// verifier si on a modifier la reference constructeur
		$ref1=$_POST['ref-'.$j.'-1'];
		$const1=$_POST['const-'.$j.'-1'];
		//echo 'cc'.$const1;
		$selref="select ref from refart where artcod=".$codart." and constcod=".$const1." and etatcod=1";
		//echo $selref;
		$curselref=odbc_exec($cnx,$selref);
		$ref= odbc_result($curselref,1);
		if($ref1!=$ref)
		{
		//d&eacute;activer les autres references constructeurs
		$update1 = "update refart set etatcod=0 where artcod=".$codart." and CONSTRUCT=1";
		//echo 'update1'.$update1;
		$curup1= odbc_exec($cnx,$update1);
		//ajouter la nouvelle ref&eacute;rence du nouveau constructeur
		$reqinsertref="insert into refart values (".$const1." , ".$codart.", '".$ref1."' , '".$dateacc1."',1,1)";
		//echo 'reqinsertref'.$reqinsertref;
		$curinsertref= odbc_exec($cnx,$reqinsertref);
		
		//*******************************************************************
		// mettre à jour la reference dans la DAPP
		//*******************************************************************
		$reqmodif21="update dapd  set ARTREF='".$ref1."' where dapexe = ".$exedap." and dapcod=".$code." and artcod =".$codart;
		//echo 'reqmodif2'.$reqmodif2;
		$curmodif21= odbc_exec($cnx,$reqmodif21);
		}
		
		//*******************************************************************
		//  mettre à jour le reste des references 
		//*******************************************************************
		for ($ct=2; $ct<=$nbct; $ct++)
		{
			
			$reff=$_POST['ref-'.$j.'-'.$ct];
			$constf=$_POST['const-'.$j.'-'.$ct];
			if((!empty($constf))&&(!empty($reff)))
			{
				$selref2="select ref from refart where artcod=".$codart." and constcod=".$constf." and etatcod=1";
				//echo $selref;
				$curselref2=odbc_exec($cnx,$selref2);
				$ref2= odbc_result($curselref2,1);
				if($ref2!=$reff)
				{
				//d&eacute;activer les autres references fabriquant
				$update12 = "update refart set etatcod=0 where artcod=".$codart." and constcod=".$constf;
				//echo 'update12'.$update12;
				$curup12= odbc_exec($cnx,$update12);
				
								
				//ajouter la nouvelle ref&eacute;rence du nouveau fabriquant
				$reqinsert12="insert into refart values (".$constf." , ".$codart.", '".$reff."' , '".$dateacc1."',0,1)";	
				//echo 'reqinsert12'.$reqinsert12;
				$curinsert12= odbc_exec($cnx,$reqinsert12);
				}
			}
		}
		//**********************************************************
		//              ajouter la nouvelle reference si il y a
		//**********************************************************
		if((!empty($fabnv))&&(!empty($refnv)))
		{
			$reqinsertnv="insert into refart values (".$fabnv." , ".$codart.", '".$refnv."' , '".$dateacc1."',0,1)";	
			//echo 'reqinsertnv'.$reqinsertnv;
			$curinsertnv= odbc_exec($cnx,$reqinsertnv);
		}
		//**********************************************************
		// mettre à jour l'observation et la qte
		//**********************************************************
		$reqmodif2="update dapd  set qtecom=".$qtecom." , artnote='".$obs."' where dapexe = ".$exedap." and dapcod=".$code." and artcod =".$codart;
		//echo 'reqmodif2'.$reqmodif2;
		$curmodif2= odbc_exec($cnx,$reqmodif2);
	}

	?>
	<script language="javascript">
	window.location ='ges_dap.php?';
	</script>
	<?php 
	}
}
//**********************************************************************************

$reqnbr='select count(*) from dapd where dapexe = '.$exedap.' and dapcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
?>
<form name="maj" action="" method="post">
<input type="hidden" name="nbart" value="<?php echo $nb;?>"/>
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php  if ($urgent==0) echo "<p>Detail de Demande d'Approvisionnement</p>"; 
  else echo "<p>Detail de Demande d'Approvisionnement Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td><table width="80%" align="center">
  <tr>
    <td rowspan="4"><fieldset>
      <legend>Ent&ecirc;te : </legend>
      <table width="100%">
        <tr>
          <td width="24%"><span class="Libelle"> Num DApp : </span></td>
          <td width="27%"><input type="text" name="code1" value="<?php echo $coddap;?>" disabled="disabled" size="10"/>          </td>
          <td width="4%">&nbsp;</td>
          <input type="hidden" name="code" value="<?php echo $coddap;?>"/>
          <input type="hidden" name="exe" value="<?php echo $exedap;?>"/>
          <td width="26%"><span class="Libelle">Exercice : </span></td>
          <td width="19%"><input type="text" value="<?php echo $exedap?>" name="exe1" disabled="disabled" size="10"/>
              <input type="hidden" name="dateapp" value="<?php echo $dateacc;?>"/></td>
        </tr>
        <tr>
          <td><span class="Libelle">Type DApp:</span></td>
          <td><select name="typdap1" disabled="disabled"/>
          
              <?php 
	$reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	echo "<option value=\"{$codtyp}\" selected=\"selected\">".$codtyp." - ".$nomtyp."</option>";			
	?>          </td>
          <td>&nbsp;</td>
          <td><span class="Libelle">Date :</span></td>
          <td><input type="text" name="dateapp1" value="<?php echo $dateacc;?>" disabled="disabled" size="10"/></td>
        </tr>
        <tr>
          <td rowspan="2"><span class="Libelle">Journal DApp:</span></td>
          <td rowspan="2"><select name="jou1" disabled="disabled"/>
          
              <option value="" selected="selected"><?php echo $joucod;?></option>
              <?php $reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//echo $codop;
	echo "<input type=\"hidden\" name=\"codop\" value=\"{$codop }\"/>";
?></td>
          <td rowspan="2">&nbsp;</td>
          <td rowspan="2"><span class="Libelle">Urgente :</span></td>
          <td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?>          </td>
        </tr>
        <tr>
          <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?>          </td>
        </tr>
        <tr>
          <td rowspan="2"><span class="Libelle">Nature :</span></td>
          <td><?php if ($exo==1) echo '<input type="radio" name="exo" value="1" checked="checked" disabled="disabled">Exonor&eacute;e'; 
	  else echo '<input type="radio" name="exo" value="1" disabled="disabled">Exonor&eacute;e';
	  ?></td>
          <td rowspan="2">&nbsp;</td>
          <td rowspan="2"><span class="Libelle">Magasin demandeur:</span></td>
          <td rowspan="2"><select name="mag" disabled="disabled"/>
          
              <option value="<?php echo $mag;?>"><?php echo $mag;?></option>          </td>
        </tr>
        <tr>
          <td><?php if ($exo==0) echo '<input type="radio" name="exo" value="0" checked="checked" disabled="disabled">Normale'; 
	  else echo '<input type="radio" name="exo" value="0" disabled="disabled">Normale';
	  ?></td>
        </tr>
      </table>
    </fieldset></td>
    <td>&nbsp;</td>
  <tr>
    <?php if($nb>0)
	{
	?>
    <td align="center"><a href="edite_dap.php?code=<?php echo $code;?>&exedap=<?php echo $exedap;?>" target="_blank">Imprimer</a></td>
    <?php }
	else
	{
	?>
    <td align="center">Imprimer</td>
    <?php }
	?>
  <tr>
    <?php if($nb>0)
	{
	?>
    <td align="center"><a href="edite_dap.php?code=<?php echo $code;?>&exedap=<?php echo $exedap;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></td>
    <?php }
	else
	{
	?>
    <td align="center"><img src="../images/imprimante.gif" height="15"/></td>
    <?php }
	?>
  <tr>
    <td>&nbsp;</td>
  <tr>
    <td align="center"></td>
  </tr>
</table>
</td>
</tr></table>
<table width="100%" align="center">
<?php $seq=1;
if($tachcod ==03)
{
	// le cas d'une dapp pour march&eacute;
	// pagination de la DApp
	$nbpage= 1;
	$totpages = ($nb-($nb%13))/13 +1;
	if ($nb > 0)
	{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<?php 
for($cpt=1; $cpt<=$totpages; $cpt++)
{
$debut=(($cpt-1)*13) + 1;
$fin=$cpt*13; 
?>
<p><span class="Libelle"> Page : <?php echo $cpt;?></span></p>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="2%">&nbsp;</td>
<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="34%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; calcul&eacute;e </span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="10%" align="center"><span class="Libelle">Observations</span></td>
</tr>
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' and artseq<='.$fin.' and artseq >='.$debut.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
//echo $req2;
$const=array();
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qteprop1=(int) ($qteprop);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$obs= trim(odbc_result($cur2,10));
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
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = odbc_result($curstk,1);	
	//*************************************************
	//calcule de qte calcul&eacute;e par le système : q = ((DL+DS)/30)*Consom - Qte en cours
	//consom = (SS/DS)*30
	// la consommation est en mois mais le delais est en jours !!!!!
	/////$consom=($artss/$artds)*30;
	//echo $consom;
	$encour=0;
	$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
	$qtecalc = round($qtecalc1,0);
	$update='update dapd set artseq ='.$seq.' where dapexe = '.$exedap.' and dapcod='.$code.' and artcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	//$name="codart".$seq;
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
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$exedap.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>';
		echo '<input type="text" name="ref-'.$seq.'-'.$i.'" value="'.$const[$i][2].'" maxlength="40" size="10"/>';
		echo '<input type="hidden" name="const-'.$seq.'-'.$i.'" value="'.$const[$i][3].'" />';
		echo '</td></tr>';
	}
	// donner la possibiliter d'ajouter une reference à l article 
	if($nbct<2)
	{
		echo '<tr><td><select name="fabnv'.$seq.'"/> <option value=""> </option>';	
		$reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =substr(odbc_result($curfrs,2),0,20);
			echo "<option value=\"{$codfrs}\">".$nomfrs."</option>";			
		}	
		echo '</td><td><input type="text" name="refnv'.$seq.'" value="" maxlength="40" size="10"/></td></tr>';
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

echo '</td><td>'.$qtecalc.'</td>';
echo '</td><td>'.$qteprop1.'</td>';
echo '<input type="hidden" name="qtecom'.$seq.'" value="'.$qtecom1.'"/>';
echo '<input type="hidden" name="qtecal'.$seq.'" value="'.$qtecalc.'"/>';
/*echo '<td>'.$qtestk.'</td>';
echo '<td>'.$artsa.'</td>';
echo '<td>'.$artss.'</td>';
echo '<td>0</td>';
echo '<td>0</td>';
echo '<td>0</td>';*/
echo '<td><input type="text" name="obs'.$seq.'" value="'.$obs.'" maxlength="40"/></td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
<?php
}
?>
</fieldset></td></tr>

<?php }
}
else
{
	if ($nb > 0)
	{
?>
<tr><td>
<fieldset>
<legend>Detail : </legend>
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr>
<td width="2%">&nbsp;</td>
<td width="4%"><span class="Libelle"> N&deg;</span></td> 
<td width="10%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="34%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="3%" align="center"><span class="Libelle">U.D</span></td>
<td width="3%" align="center"><span class="Libelle">Qt&eacute; calcul&eacute;e </span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="10%" align="center"><span class="Libelle">Observations</span></td>
</tr>
<?php echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
//echo $req2;
$const=array();
while (odbc_fetch_row($cur2))
{
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qteprop1=(int) ($qteprop);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$obs= odbc_result($cur2,10);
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
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = odbc_result($curstk,1);	
	//*************************************************
	//calcule de qte calcul&eacute;e par le système : q = ((DL+DS)/30)*Consom - Qte en cours
	//consom = (SS/DS)*30
	// la consommation est en mois mais le delais est en jours !!!!!
	/////$consom=($artss/$artds)*30;
	//echo $consom;
	$encour=0;
	$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
	$qtecalc = round($qtecalc1,0);
	$update='update dapd set artseq ='.$seq.' where dapexe = '.$exedap.' and dapcod='.$code.' and artcod ='.$artcod;
	$curupdate= odbc_exec($cnx,$update );
	//$name="codart".$seq;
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
	echo '<tr><td><a href="Javascript:SupprimerArt('.$code.','.$exedap.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td>'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<input type="hidden" name="nbct'.$seq.'" value="'.$nbct.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].':</td><td>';
		echo '<input type="text" name="ref-'.$seq.'-'.$i.'" value="'.$const[$i][2].'" maxlength="40" size="10"/>';
		echo '<input type="hidden" name="const-'.$seq.'-'.$i.'" value="'.$const[$i][3].'" />';
		echo '</td></tr>';
	}
	// donner la possibiliter d'ajouter une reference à l article 
	if($nbct<2)
	{
		echo '<tr><td><select name="fabnv'.$seq.'"/><option value=""></option>';	
		$reqfrs="select * from const where consttyp='p'";
		$curfrs= odbc_exec($cnx,$reqfrs );
		while (odbc_fetch_row($curfrs))     
		{
			$codfrs =odbc_result($curfrs,1);
			$nomfrs =substr(odbc_result($curfrs,2),0,20);
			echo "<option value=\"{$codfrs}\">".$nomfrs."</option>";			
		}	
		echo '</td><td><input type="text" name="refnv'.$seq.'" value="" maxlength="40" size="10"/></td></tr>';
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

echo '</td><td>'.$qtecalc.'</td>';
echo '</td><td>'.$qteprop1.'</td>';
echo '<input type="hidden" name="qtecom'.$seq.'" value="'.$qtecom1.'"/>';
echo '<input type="hidden" name="qtecal'.$seq.'" value="'.$qtecalc.'"/>';
/*echo '<td>'.$qtestk.'</td>';
echo '<td>'.$artsa.'</td>';
echo '<td>'.$artss.'</td>';
echo '<td>0</td>';
echo '<td>0</td>';
echo '<td>0</td>';*/
echo '<td><input type="text" name="obs'.$seq.'" value="'.$obs.'" maxlength="40"/></td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
</fieldset></td></tr>
<?php }
}
?>
<tr></tr>
<?php if ($tachcod==03) 
{
//*******************************************************
//***** la demande d'approvisionnement est de type marche
// ************=> on va obtenir un contrat
//     le nombre des articles demand&eacute;s est &eacute;lev&eacute;!!!!!!
//*******************************************************
?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="60%">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="15%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="65"><input type="text" name="ajoucod" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="5%">&nbsp;</td>
<td width="15%"><span class="Libelle"> Qt&eacute; prop: </span></td>
<td width="32"><input type="text" name="ajouprop" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="58"><input type="submit" name="ajouter" value="Ajouter"/></td>
<td width="94"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php 
}
else
{
	if ($seq <13)
	{
?>
<tr><td><fieldset>
<legend>Ajout ART : </legend>
<table align="center" border="1" cellpadding="0" cellspacing="0" width="60%">
<tr>
<td width="17"><?php echo $seq; ?></td>
<td width="15%"><span class="Libelle"> Article : </span></td>
<input type="hidden" name="ajouseq" value="<?php echo $seq;?>"/>
<td width="65"><input type="text" name="ajoucod" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="5%">&nbsp;</td>
<td width="15%"><span class="Libelle"> Qt&eacute; prop: </span></td>
<td width="32"><input type="text" name="ajouprop" value="" maxlength="8" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>
<td width="58"><input type="submit" name="ajouter" value="Ajouter"/></td>
<td width="94"><input type="button" name="annulajou" value="Annuler Ajout" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</fieldset>
</td></tr>
<?php
	}
}
?>
<tr>
<td align="center"><table><tr>
<td><input type="submit" name="valider" value="Valider" /></td>

<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
<td><input type="button" name="supprimer" value="Supprimer DAPP" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exedap;?>);"/></td>
</tr></table></td></tr>
</table>
</form><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>