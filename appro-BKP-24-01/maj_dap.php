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
$code=$_REQUEST['code'];
$exedap=$_REQUEST['exedap'];
$req="select * from dape where dapexe = ".$exedap." and dapcod=".$code;
$curdap= odbc_exec($cnx,$req);
//echo $req;
$row_Recordset1 = odbc_fetch_row($curdap);
if ( $row_Recordset1 != null ) 
{
	//les variables de session
	$coddap =odbc_result($curdap,1);
	$exedap =odbc_result($curdap,2);
	$tachcod =odbc_result($curdap,3);
	$etbcod =odbc_result($curdap,4);
	$joucod =odbc_result($curdap,5);
	$dapdate =odbc_result($curdap,8);
	$urgent =odbc_result($curdap,10);
	$codoper =odbc_result($curdap,6);
	$exeoper =odbc_result($curdap,7);
	$mag =odbc_result($curdap,11);
	$exo =odbc_result($curdap,12);
	$aa=substr($dapdate,0,4);
	$mm=substr($dapdate,4,2);
	$jj=substr($dapdate,6,2);
	//$dapexe =odbc_result($curcod,3);
	$selectopr="select count(*) from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
	//echo $selectopr;
	$curoper= odbc_exec($cnx,$selectopr);
	$row_Recordnbopr = odbc_fetch_row($curoper);
	$nbopr =odbc_result($curoper,1);
	if ($nbopr==0)
	$datem=$dateacc;
	else
	{
		$selectopr1="select * from operat where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		$curoper1= odbc_exec($cnx,$selectopr1);
		$row_Recordnbopr1 = odbc_fetch_row($curoper1);
		$date1 =odbc_result($curoper1,2);
		$datem=substr($date1,6,2).'/'.substr($date1,4,2).'/'.substr($date1,0,4);
	}
	//nb art
	$reqnb="select count(*) from dapd where dapexe = ".$exedap." and dapcod=".$code;
	$curnb= odbc_exec($cnx,$reqnb);
	$nb=odbc_result($curnb,1);

}
	//$cod=$cod+1;
	?>
<head>
<title>Ajout DApp detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() {
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.location = 'maj_dap.php?code='+cod+'&exedap='+exe;
}

function JSRetour() {
window.location='ges_dap.php';
}
function JSEditer() {
//alert (document.maj.code.value);
var cod=document.maj.code.value;
var exe=document.maj.exe.value; 
window.open('edite_dap.php?code='+cod+'&exedap='+exe,'Liste','toolbar=0,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=550,height=450,left=180,top=50');
//window.location = 'edite_ok_dap.php?code='+cod+'&exe='+exe;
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
  window.location='supp_dap_art.php?code='+code+'&exedap='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annul&eacute;e !');
 }
}

</script>
</head>
<body background="../images/sigle.gif">
<?php if(isset($_POST['ajouter']))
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
				$req3="insert into dapd values( ".$code." , ".$exedap." , ".$ajoucod." , ".$ajouseq." , ".$ajouprop." , ".$ajouprop." , ".$artud." , '".utf8_encode($ref)."' , 0 , ' ' , 1 )";
				//echo $req3;
                            
				$cur3= odbc_exec($cnx,$req3);
                                
				// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
				if($nbopr==0)
					$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'dapd' , '".$login."' , 'm' , ".$exeoper." )";
				else 
					$reqopr="update operat set  opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
					//echo $reqopr;
				$curoper= odbc_exec($cnx,$reqopr);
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
}
if(isset($_POST['valider']))
{
	
	 //initialiser le nombre des articles
	if($nb==0)
	{
	?>
		<script language="javascript">
		alert('ajouter un article au moins');
		window.location ='maj_dap.php?code='+<?php echo $code;?>+'&exedap='+<?php echo $exedap;?>
		</script>
		<?php 
	}
	else
	{
		for ($j=1 ; $j<=$nb ;$j++)
		{
			$codart=$_POST['codart'.$j];
			$qtcom1=$_POST['qtcom'.$j];
			if(empty($_POST['qtcom'.$j])) $qtcom1=0;
			$observ=$_POST['obser'.$j];
			$reqmodif="update dapd  set qtecom=".$qtcom1." , artnote='".$observ."' where dapexe = ".$exedap." and dapcod=".$code." and artcod =".$codart;
			$curmodif= odbc_exec($cnx,$reqmodif);
		}
		// la mise à jour de l'op&eacute;ration ou la ccr&eacute;ation d'une noiuvelle op&eacute;ration
		if($nbopr==0)
		$reqopr="insert into operat values(".$codoper." , '".$dateacc1."' , 'dapd' , '".$login."' , 'm' , ".$exeoper.")";
		else 
		$reqopr="update operat set  opedcr ='".$dateacc1."' , opeusr ='".$login."' where opecod =".$codoper." and opeexe=".$exeoper." and opetyp='m'";
		//echo $reqopr;
		//echo "iii";
		$curoper= odbc_exec($cnx,$reqopr);
		?>
			<script language="javascript">
			window.location='maj_dap.php?code='+<?php echo $code;?>+'&exedap='+<?php echo $exedap;?>;
			</script>
	<?php }
	}
?>
<form name="maj" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php  if ($urgent==0) echo "<p>Mise à jour de Demande d'Approvisionnement</p>"; 
  else echo "<p>Mise à jour de Demande d'Approvisionnement Urgente</p>";?> 
  </div> <p>&nbsp;</p></td>
</tr>
<tr><td>
<table width="70%" align="center"><tr><td rowspan="4">
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table width="97%">	
  <tr>
    <td width="21%"><span class="Libelle"> Num DApp: </span></td>
    <td width="25%">
 
	<input type="text" name="code1" value="<?php echo $coddap;?>" disabled="disabled" size="10"/>	</td><td width="6%">&nbsp; </td>
	<input type="hidden" name="code" value="<?php echo $coddap;?>"/>
  	<input type="hidden" name="exe" value="<?php echo $exedap;?>"/>
	<td width="26%"><span class="Libelle">Exercice : </span></td>
	<td width="22%"><input type="text" value="<?php echo $exedap?>" name="exe1" disabled="disabled" size="10"/>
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
	?>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de cr&eacute;ation:</span></td>
	<td><input type="text"  name="dateapp1" value="<?php echo $jj.'/'.$mm.'/'.$aa;?>" disabled="disabled" size="10"/></td>
	</tr>
	<tr>
	<td><span class="Libelle">Journal DApp:</span></td>
	<td>
	<select name="jou1" disabled="disabled"/>
	<option value="" selected="selected"><?php echo $joucod;?></option>	</td>
	<td>&nbsp;</td>
	<td><span class="Libelle">Date de mise &agrave; jour:</span></td>
	<td><input type="text"  name="dateapp12" value="<?php echo $datem;?>" disabled="disabled" size="10"/></td>
	</tr>
	
	<tr>
	  <td rowspan="2"><span class="Libelle">Magasin demandeur:</span></td>
	  <td rowspan="2"><select name="mag" disabled="disabled"/>
	    
          <option value="<?php echo $mag;?>"><?php echo $mag;?></option>
      </td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2"><span class="Libelle">Urgente :</span></td>
	  <td><?php if ($urgent==1) echo '<input type="radio" name="urg" value="1" checked="checked" disabled="disabled">Oui'; 
	  else echo '<input type="radio" name="urg" value="1" disabled="disabled">Oui';
	  ?></td>
	</tr>
	<tr>
	  <td><?php if ($urgent==0) echo '<input type="radio" name="urg" value="0" checked="checked" disabled="disabled">Non'; 
	  else echo '<input type="radio" name="urg" value="0" disabled="disabled">Non';
	  ?></td>
	</tr>
	<tr>
	  <td rowspan="2"><span class="Libelle">Nature : </span></td>
	  <td><?php if ($exo==1) echo '<input type="radio" name="exo" value="1" checked="checked" disabled="disabled">Exonor&eacute;e'; 
	  else echo '<input type="radio" name="exo" value="1" disabled="disabled">Exonor&eacute;e';
	  ?></td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2">&nbsp;</td>
	  <td rowspan="2">&nbsp;</td>
	</tr>
	<tr>
	  <td><?php if ($exo==0) echo '<input type="radio" name="exo" value="0" checked="checked" disabled="disabled">Normale'; 
	  else echo '<input type="radio" name="exo" value="0" disabled="disabled">Normale';
	  ?></td>
	  </tr>
	</table>
	</fieldset>
	</td>
	<td>&nbsp;</td>
	<tr>
	 <?php if($nb>0)
	{
	?>
	  <td><div align="center"><a href="edite_dap.php?code=<?php echo $code;?>&exedap=<?php echo $exedap;?>" target="_blank">Imprimer</a></div></td>
	  <?php }
	else
	{
	?>
	 <td><div align="center">Imprimer</div></td>
	 <?php 
	 }
	 ?>
	  <tr>
	   <?php if($nb>0)
	{
	?>
	    <td><div align="center"><a href="edite_dap.php?code=<?php echo $code;?>&exedap=<?php echo $exedap;?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></div></td>
	<?php }
	else
	{
	?>
	<td align="center"><img src="../images/imprimante.gif" height="15"/></td>
	<?php 
	}
	?>
	    <tr>
	      <td>&nbsp;</td>
	      <tr><td align="center">
	</td></tr></table>
</td>
</tr></table>
<table width="95%" align="center">
<?php $reqnbr='select count(*) from dapd where dapexe = '.$exedap.' and dapcod='.$code;
$curnbr= odbc_exec($cnx,$reqnbr );
$row_Recordsetnbr = odbc_fetch_row($curnbr);
$nb=odbc_result($curnbr,1);
//echo '<input type="hidden" name="nb" value="'.$nb.'"/>';
$seq=1;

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
<tr><td width="2%">&nbsp;</td>
<td width="3%"><span class="Libelle"> N&deg;</span></td> 
<td width="9%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="33%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="5%" align="center"><span class="Libelle">U.D</span></td>
<td width="7%" align="center"><span class="Libelle">Qt&eacute; calcul&eacute;e </span></td>
<td width="7%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; &agrave; commander</span></td>
<td width="10%" align="center"><span class="Libelle">Observations</span></td>
</tr>
<?php $req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' and artseq<='.$fin.' and artseq >='.$debut.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qteprop1=(int) ($qteprop);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,8);
	$obs= trim(odbc_result($cur2,10));
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artss= odbc_result($curart,5);
		$artsa= odbc_result($curart,4);
		$artdl= odbc_result($curart,11);
		$artds= odbc_result($curart,12);
		$artud= odbc_result($curart,6);
		$grp=odbc_result($curart,10);
		//tester si l'article est parcs ou non parcs
		$reqparc="select * from grp where grpcod =".$grp;
		$curparc= odbc_exec($cnx,$reqparc );
		$parc=odbc_result($curparc,7);
		//si parc = 0 => non parc
		//si parc=1 =>parc 
		$artcmoy= odbc_result($curart,29);
		$encour=0;
		$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
		$qtecalc = round($qtecalc1,0);
	}
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = odbc_result($curstk,1);	
	//*************************************************
	// 
	//*************************************************
	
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
	echo '<tr> <td><a href="Javascript:SupprimerArt('.$code.','.$exedap.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td width="5%">'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	echo '</table></td><td width="30%">'.$artlib.'</td>';
	echo '<td>';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if($udart==01) echo $n1;
	else echo $n1.'-'.$n2;
	}
echo '</td><td align="right" >'.$qtecalc.'</td>';
echo '</td><td align="right" >'.$qteprop1.'</td>';
echo '</td><td align="right" ><input type="text" align="right" name="qtcom'.$seq.'" value="'.$qtecom1.'" maxlength="15" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>';
/*echo '<td>'.$qtestk.'</td>';
echo '<td>'.$artsa.'</td>';
echo '<td>'.$artss.'</td>';
echo '<td>0</td>';
echo '<td>0</td>';
echo '<td>0</td>';*/
echo '<td><input type="text" name="obser'.$seq.'" value="'.$obs.'" size="20" maxlength="40"/></td>';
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
<table border="1" cellpadding="0" cellspacing="0" width="100%">
<tr><td width="2%">&nbsp;</td>
<td width="3%"><span class="Libelle"> N&deg;</span></td> 
<td width="9%" align="center"><span class="Libelle"> Code</span></td>
<td width="20%" align="center"><span class="Libelle"> R&eacute;f&eacute;rence</span></td><td width="33%" align="center"><span class="Libelle"> D&eacute;signation</span></td>
<td width="5%" align="center"><span class="Libelle">U.D</span></td>
<td width="7%" align="center"><span class="Libelle">Qt&eacute; calcul&eacute;e </span></td>
<td width="7%" align="center"><span class="Libelle">Qt&eacute; propos&eacute;e</span></td>
<td width="8%" align="center"><span class="Libelle">Qt&eacute; &agrave; commander</span></td>
<td width="10%" align="center"><span class="Libelle">Observations</span></td>
</tr>
<?php $req2='select * from dapd where dapexe = '.$exedap.' and dapcod='.$code.' order by artseq';
$cur2= odbc_exec($cnx,$req2);
$const=array();
while (odbc_fetch_row($cur2))
{
	//$udart = '';
	$artcod = odbc_result($cur2,3);
	$udart = odbc_result($cur2,7);
	$qteprop = odbc_result($cur2,6);
	$qteprop1=(int) ($qteprop);
	$seqart = odbc_result($cur2,4);
	$qtecom= odbc_result($cur2,5);
	$qtecom1=(int) ($qtecom);
	$refart= odbc_result($cur2,8);
	$obs= odbc_result($cur2,10);
	$reqart="select * from art where artcod =".$artcod;
	$curart= odbc_exec($cnx,$reqart );
	$row_Recordsetart = odbc_fetch_row($curart);
	if ( $row_Recordsetart != null ) 
	{
		$artlib = odbc_result($curart,24);
		$artss= odbc_result($curart,5);
		$artsa= odbc_result($curart,4);
		$artdl= odbc_result($curart,11);
		$artds= odbc_result($curart,12);
		$artud= odbc_result($curart,6);
		$artcmoy= odbc_result($curart,29);
		$encour=0;
		$qtecalc1=(($artdl+$artds)/30)*$artcmoy-$encour;
		$qtecalc = round($qtecalc1,0);
	}
	//************************************************
	// Qt&eacute; stok&eacute; actuellement 
	//************************************************
	$reqstk="select sum(STKACT) from stk where artcod =".$artcod;
	$curstk= odbc_exec($cnx,$reqstk );	
	$qtestk = odbc_result($curstk,1);	
	//*************************************************
	// 
	//*************************************************
	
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
	echo '<tr> <td><a href="Javascript:SupprimerArt('.$code.','.$exedap.','.$artcod.')"><img src="../images/x_1.gif" border="0"></a></td><td width="5%">'.$seq.'</td><td width="10%">'.$artcod.'</td>';
	echo '<input type="hidden" name="codart'.$seq.'" value="'.$artcod.'"/>';
	echo '<td><table>';
	for ($i=1;$i<=$nbct;$i++)
	{
		echo '<tr><td>'.$const[$i][1].' : '.$const[$i][2].'</td></tr>';
	}
	echo '</table></td><td width="30%">'.$artlib.'</td>';
	echo '<td>';
	$requd="select * from UDIST where udcod=".$udart;
	$curud= odbc_exec($cnx,$requd );
	$row_Recordud = odbc_fetch_row($curud);
	if ( $row_Recordud != null ) 
	{
	$codud =odbc_result($curud,1);
	$nomud =odbc_result($curud,7);
	$n1 =odbc_result($curud,2);
	$n2 =odbc_result($curud,4);
	if($udart==01) echo $n1;
	else echo $n1.'-'.$n2;
	}
echo '</td><td align="right" >'.$qtecalc.'</td>';
echo '</td><td align="right" >'.$qteprop1.'</td>';
echo '</td><td align="right" ><input type="text" align="right" name="qtcom'.$seq.'" value="'.$qtecom1.'" maxlength="15" size="10" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"/></td>';
/*echo '<td>'.$qtestk.'</td>';
echo '<td>'.$artsa.'</td>';
echo '<td>'.$artss.'</td>';
echo '<td>0</td>';
echo '<td>0</td>';
echo '<td>0</td>';*/
echo '<td><input type="text" name="obser'.$seq.'" value="'.$obs.'" size="20"/></td>';
echo '</tr>';
$seq +=1;
}
?>
</table>
<?php }
}
?>
<tr></tr>
<?php if ($seq <13)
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
?>
<tr>
<td align="center"><table align="center"><tr>
<td><input type="submit" name="valider" value="Valider"/></td>
<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
<td><input type="button" name="supprimer" value="Supprimer DAPP" onClick="Javascript:Supprimer(<?php echo $code;?>,<?php echo $exedap;?>);" disabled="disabled"/></td>
</tr></table></td></tr>
</table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>