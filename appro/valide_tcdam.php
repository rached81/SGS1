<?php
require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
 
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");

//$code=$_GET['code'];
//$exedp=$_GET['exedp'];

$chercher=0;
$coddp='';


//validation du tableau comparatif de la DP
if(isset($_POST['valider']))
{
	$login=$_SESSION['login'];
	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];
	$nba=$_POST['nbart'];
	$nbff=$_POST['nbof'];
	$obs=$_POST['obs'];

	$coddp_1=$_POST['codedp'];
	$exedp_1=$_POST['exedp_1'];

	// la mise à jour de la DP 
	$updp="Update dpdame set notetc='".$obs."' where dpcod =".$coddp_1." and dpexe=".$exedp_1;
	$curupdp= odbc_exec($cnx,$updp);
		
	//mise à jour offredetail rendre tous les offres à 0
	$requp1="select offcod, offexe from offdame where  dpcod =".$coddp_1." and dpexe=".$exedp_1;
     
        $curup1exec = odbc_exec($cnx,$requp1);
        
	while (odbc_fetch_row($curup1exec))
	{
            
		$offcod1= odbc_result($curup1exec,1);
		$offexe1= odbc_result($curup1exec,2);
               
		$reqdetoff="Update offdamd set offreten=0 where offcod =".$offcod1." and offexe=".$offexe1;
		$curdetoff= odbc_exec($cnx,$reqdetoff);
		//echo 'up'.$reqdetoff.'up';
	}
       
      
	//echo $nba.'aa'.$nbff;

	// le choix du fournisseur
	// ajouter une boucle pour les fournisseur
	//for ($art=1; $art<=$nba; $art++)
	//{
	for ($art=1; $art<=$nba; $art++)
	{
            
                    if(ADM){
                       echo " - -- ----------------------------------<strong>for</strong>-------------------------------<br>";
                    }
		$cpt=0;
		$artcod=$_POST['art'.$art];
		$offmin=$_POST['min'.$art];
                   if(ADM){
                       echo $artcod."<br>";
                       echo $offmin."<br>";
                   }
		for ($f=1; $f<=$nbff;$f++)
		{
                     if(ADM){
                        echo " -------------------------------------sub for-------------------------------<br>";
                     }
			$check="checkbox-".$f."-".$art;
			$checknum="num-".$f."-".$art;
			$numoff=$_POST[$checknum];
                        if(ADM){
                          echo $check."<br>";
                          echo $checknum."<br>";
                          echo $numoff."<br>";
                        } 
		   	//$check="radio".$art;
			isset($_POST[$check]) ? $frchoix = $_POST[$check] : $frchoix = '0';
			if($frchoix != '0')
			{
				$reqsel="select offcod, offexe from offdame where  dpcod =".$coddp." and dpexe=".$exedp." and frscod=".$frchoix;
                                 if(ADM){
                                             echo $reqsel."<br>";
                                 }
				$cursel= odbc_exec($cnx,$reqsel);
				$offcod1= odbc_result($cursel,1);
				$offexe1= odbc_result($cursel,2);
				//-----------------------------------------------------
				//                       v&eacute;rifier si le prix != 0 !!!!
				//------------------------------------------------------
				
				$reqex="select * from offdamd where offcod =".$offcod1." and offexe=".$offexe1." and  trim(artlib) like '".trim($artcod)."'";
                                 if(ADM){
                                     echo $reqex."<br>";
                                  }
				$curex= odbc_exec($cnx,$reqex);
				$offprx= odbc_result($curex,6);
				$offqte= odbc_result($curex,4);
                          
				if (($offprx > 0)&&($offqte > 0))		
				{
                                      
					$reqvalide="Update offdamd set offreten=1 , OFFNUM=".$numoff." where offcod =".$offcod1." and offexe=".$offexe1." and trim(artlib) like '".trim($artcod)."'";
					 //die($reqvalide);
                                           if(ADM){
                                             echo $reqvalide."<br>";
                                           }
                                        $curvalide= odbc_exec($cnx,$reqvalide);
					////////////////////////////
					/*if($offmin==$frchoix)
					{
						$reqvalide1="Update offe set OFFNUM=1 where offcod =".$offcod1." and offexe=".$offexe1;				
					}
					else
					$reqvalide1="Update offe set OFFNUM=2 where offcod =".$offcod1." and offexe=".$offexe1;			
					$curvalide1= odbc_exec($cnx,$reqvalide1);*/
					///////////////////////////////
				}
				///////////////////////
				/*$reqvalide2="Update offe set OFFNUM=3 where offcod <> ".$offcod1." and offexe <> ".$offexe1;			
				$curvalide2= odbc_exec($cnx,$reqvalide2);*/
				//echo $reqvalide.'//////';
			}
		}
             
	}
           if(ADM){die("ok 2");}
	$reqdpvalide="Update dpdame set tcvalide=1 where dpcod =".$coddp_1." and dpexe=".$exedp_1;
	$curdpvalide= odbc_exec($cnx,$reqdpvalide);
	?>
		<script language="JavaScript">
		window.location='valide_bcdam.php?code=<?php echo $coddp_1;?>&exedp=<?php echo $exedp_1;?>';
		</script>
	<?php
}
// fin validation TC

if(isset($_POST['chercher']))
{
	$login=$_SESSION['login'];
	$coddp=$_POST['codedp'];
	$exedp=$_POST['exedp'];
	$exedp_1=$_POST['exedp'];
	//$type=$_POST['type'];
	
	$chercher=1;
	if (empty($coddp)||empty($exedp))
	{
	$chercher=0;
	?>
		<script language="JavaScript">
		alert("Veuillez v&eacute;rifier les donn&eacute;es ");
		</script>
	<?php
	}
	else
	{	
		$reqexit="select count(*) from dpdame where dpcod =".$coddp." and dpexe=".$exedp;
		$curexit= odbc_exec($cnx,$reqexit);
		$nbexit= odbc_result($curexit,1);
                
		//echo 'r'.$reqexit;
		if($nbexit==0)
		{
		?>
		<script language="JavaScript">
		alert("DP inexistante !! ");
		</script>
	<?php
		}
	}
}
			
		
?>
<head>
<title>Valide TC Local</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'valide_tcdam.php';
}

function JSRetour() { 
window.location='valide_tcdam.php';
}
</script>
</head>

<body background="../images/sigle.gif">

<form name="frm" action="" method="post">
<?php
//nombre des offres  r&eacute;&ccedil;u pour cette DP
		if($chercher==1)
		{
		$reqof="select count(*) from offdame where dpcod =".$coddp." and dpexe=".$exedp;
		$curof= odbc_exec($cnx,$reqof);
		$nbof= odbc_result($curof,1);
               
		if($nbof <= 0)
		{
			?>
				<script language="JavaScript">
				alert("Il n'ya pas d'offres pour de cette DP ! ");
				window.location='valide_tcdam.php';
				</script>
			<?php 
		}
		//teste de validation du T.C
		$reqdpv="select tcvalide from dpdame where dpcod =".$coddp." and dpexe=".$exedp;
		$curdpv= odbc_exec($cnx,$reqdpv);
		$valide= odbc_result($curdpv,1);
		//echo 'valide'.$valide;
		if($valide > 0)
		{
		
		//tester si les bon de commandes son g&eacute;n&eacute;r&eacute; ou non !!
		///////////////////////////////////////
	//verif bc
	
	  $reqnbce2="select count(*) from bcdame where dpcod=".$coddp." and dpexe = ".$exedp." and etatcod=2";
		$curnbce2= odbc_exec($cnx,$reqnbce2);
		//echo $reqnbce2;
		$nbce2=odbc_result($curnbce2,1);
		//echo 'nbce2'.$nbce2;
		if($nbce2>0)
		{
		?>
			<script language="javascript">
			alert('Le Tableau Comparatif de cette DP a &eacute;t&eacute; valid&eacute;! les Bons de Commande de cette DP ne sont pas  g&eacute;n&eacute;r&eacute;s !');
			window.location ='gener2_bcdam.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>';
			</script>
	<?php }
	else
		
		?>
			<script language="JavaScript">
			alert("Le Tableau Comparatif de cette DP a �t� valid�! ");
			window.location='consul_tcdam.php';
			</script>
		<?php 
		}
		}
		
?>
<table align="center" width="100%">
	<tr>
		<td><div align="center" class="Bleu_22_b">Validation du Tableau Comparatif pour DAM (TC) Local</div></td>
	</tr>
</table>
<!--<tr><td>-->
<table width="100%" align="center"><tr><tr><td width="100%">
<fieldset>
<legend>DP :</legend>
<table width="100%">	
	<?php if($chercher==0)
	{
	?>
	<tr>
		<td width="22%"><span class="Libelle"> Num DP: </span></td>
		<td width="20%">
	<input type="text" name="codedp" value="<?php echo $coddp;?>" size="10" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}" />	</td><td width="5%"></td>
		<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
		<td width="26%">
	<input type="hidden" name="exedp_1" value="<?php echo $exedp_1;?>">
	<select name="exedp">
	<option value="<?php echo $exeacc-1;?>"><?php echo $exeacc -1;?></option>
	<option value="<?php echo $exeacc;?>" selected="selected"><?php echo $exeacc;?></option>
	</select></td>
	</tr>
	<tr><td colspan="6"><br>
			<table align="center" width="60%">
				<tr align="center">
					<td><input type="submit" name="chercher" value="Chercher"/></td>
					<td><input type="button" name="annuler1" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
					<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
				</tr>
			</table>
	</td></tr>
	  </table>
	</fieldset></td></tr></tr></table>
		<?php }
	else
	{
	?>
	<tr>
		<td width="22%"><span class="Libelle"> Num DP: </span></td>
		<td width="20%"><input type="hidden" name="codedp_1" value="<?php echo $coddp_1;?>" size="10"/>
						<input type="text" name="codedp" value="<?php echo $coddp;?>" size="10"/></td>
		<td width="5%"></td>
		<td colspan="2"><span class="Libelle">Exercice DP :</span> </td>
		<td width="26%"><input type="hidden" name="exedp_1" value="<?php echo $exedp_1;?>">
						<input type="text" name="exedp" value="<?php echo $exedp_1;?>" size="10"></td>
	</tr>
  </table>

	</fieldset></td></tr></tr></table>
	<table width="100%">
	<tr><td width="100%">
	<fieldset>
	<legend>Tableau des prix : </legend>
	
<table width="100%" border="1" cellpadding="0" cellspacing="0">
<tr align="center">
	<td width="3%"><span class="Libelle"> N&deg;</span></td>
	<td width="9%"><span class="Libelle">Code</span></td>
	<td width="16%"><span class="Libelle">D&eacute;singation</span></td>
	<td width="3%"><span class="Libelle">Q.C</span></td>
	<td width="65%"><span class="Libelle">Prix fournisseur </span></td>
</tr>

<?php 

$offdetail=array();
$reqart='select * from  dpdamd where dpexe = '.$exedp.' and dpcod='.$coddp.' order by dpseq';

$curart= odbc_exec($cnx,$reqart );
$nart=0;
while (odbc_fetch_row($curart))
{
	$artlib=odbc_result($curart,5);
	$seqart=odbc_result($curart,7);
	$qteart=(int) (odbc_result($curart,8));
	$nart=$nart+1; 
	$refart=odbc_result($curart,9);
	?>
	<input type="hidden" name="art<?php echo $nart;?>" value="<?php echo $artlib;?>"/>
	<input type="hidden" name="nbof" value="<?php echo $nbof;?>"/>
	<tr valign="middle"><td align="center"><?php echo $seqart;?></td>
	<td><?php echo $artlib;?></td>
	<td><?php echo $refart;?></td>
	<td><?php echo $qteart;?></td>
	<td>
	<?php // liste des prix des fournisseur
	// selection du minimum des prix
	$min=0;
        
	$reqmin="select offdamd.offpuht from offdame, offdamd where offdame.dpcod=".$coddp." and offdame.dpexe=".$exedp." and offdamd.ARTLIB like '".$artlib."' and offdame.offcod=offdamd.offcod and offdame.offexe=offdamd.offexe and offdamd.offpuht >0 order by offdamd.offpuht";
	
	$curmin= odbc_exec($cnx,$reqmin );
	$min=odbc_result($curmin,1);
	echo '<table border="1" cellpadding="0" cellspacing="0" width="100%">';
	//detail de l' offre du fournisseur
	$reqoffd="select offdame.offexe , offdame.offcod , offdame.frscod , offdame.offdvalid , offdamd.offqte , offdamd.offpuht , offdamd.artmarq , offdamd.artdl , offdamd.offrem , offdamd.fodec  from offdame , offdamd where offdame.offexe = offdamd.offexe and offdame.offcod = offdamd.offcod and offdamd.ARTLIB like '".$artlib."' and offdame.dpcod=".$coddp." and offdame.dpexe = ".$exedp." order by offdame.frscod";
	//echo $reqoffd;
	$curoffd= odbc_exec($cnx,$reqoffd);
	$i=1;
	while (odbc_fetch_row($curoffd))
	{
		$offdetail[$i][1]=odbc_result($curoffd,1);
		$offdetail[$i][2]=odbc_result($curoffd,2);
		$offdetail[$i][3]=odbc_result($curoffd,3);
		$offdetail[$i][4]=odbc_result($curoffd,4);
		//qte disponible
		$offdetail[$i][5]=(int) (odbc_result($curoffd,5));
		//-------------------
		$offdetail[$i][6]=odbc_result($curoffd,6);
		$offdetail[$i][7]=odbc_result($curoffd,7);
		$offdetail[$i][8]=odbc_result($curoffd,8);
		$offdetail[$i][10]=odbc_result($curoffd,9);
		$offdetail[$i][11]=odbc_result($curoffd,10);

		//echo $offdetail[$i][6].'///'.$min;
		if($min==$offdetail[$i][6]) $offdetail[$i][9]=1;
		else $offdetail[$i][9]=0;
		if($min==NULL)
		$offdetail[$i][9]=0;
		//////////////////////////
		if ($offdetail[$i][6]==0) $offdetail[$i][9]=0;
		//echo '---------'.$offdetail[$i][9];
		$offdetail[$i][12]=$offdetail[$i][6]*(1+($offdetail[$i][11]*0.01)-($offdetail[$i][10]*0.01));
		$i +=1;
	}
	// la ligne code fournisseur
	//echo 'nb'.$nbof;
	echo '<tr><td width="100" colspan="2"><span class="Libelle">Fournisseur</span></td>';
	for($ff=1; $ff<=$nbof; $ff++)
	{
		echo '<td width="17%">'.$offdetail[$ff][3].'</td><td width="2%">';
		echo '<input type="hidden" name="offexe'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][1].'"/>';
		echo '<input type="hidden" name="offcod'.$nart.'-'.$ff.'" value="'.$offdetail[$ff][2].'"/>';
		$checkbox="checkbox-".$ff."-".$nart;
		$checknum="num-".$ff."-".$nart;
		
		if($offdetail[$ff][9]==1)
		{
		//echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'" checked="checked"> </td>';
		echo '<input type=text name="'.$checknum.'" value="1" size="1" maxlength="1" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$offdetail[$ff][3].'" id="'.$checkbox.'" checked="checked"> </td>';
		echo '<input type="hidden" name="min'.$nart.'" value="'.$offdetail[$ff][3].'"/>';
		}
		else
		{
		//echo '<input type=radio name="radio'.$nart.'" value="'.$offdetail[$ff][3].'" id="radio'.$nart.'"> </td>';
		echo '<input type=text name="'.$checknum.'" value="0" size="1" maxlength="1" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}">';
		echo '<input type=checkbox name="'.$checkbox.'" value="'.$offdetail[$ff][3].'" id="'.$checkbox.'" > </td>';
		}
		}


	echo '<tr><td colspan="2"><span class="Libelle">PUHT</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][6].'</td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">PUTTC</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.number_format($offdetail[$kk][12],3,',','.').'</td>';
	}
	echo '<tr><td colspan="2"><span class="Libelle">Fodec</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][11].'</td>';
	}
	echo '</tr><tr><td colspan="2"><span class="Libelle">Remise</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][10].' %</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Marq</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][7].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">Disp</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][5].'</td>';
	}
	echo'</tr><tr><td width="8%" colspan="2"><span class="Libelle">D.L</span></td>';
	for($kk=1; $kk<=$nbof; $kk++)
	{
	echo '<td colspan="2">&nbsp;'.$offdetail[$kk][8].'</td>';
	}
	echo'</tr>';
	
	echo '</table>';
?>	</td>
	</tr>
<?php }

$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
$curopr= odbc_exec($cnx,$reqopr );
$codop =odbc_result($curopr,1);
$codop=$codop+1;
//echo $codop;
echo '<input type="hidden" name="codop" value="'.$codop.'"/>';
echo '<input type="hidden" name="nbart" value="'.$nart.'"/>'
?>
	</table>
	</fieldset></td></tr>
	<tr><td>
	<fieldset>
	<legend>Observations : </legend>
	<table width="80%"><tr><td><input type="text" name="obs" value="" size="70"/></td>
	</tr>
	</table>
	</fieldset>
	</td></tr>
	<tr><td align="center"><table><tr><td rowspan="2" align="center"><input type="submit" name="valider" value="Valider"/></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="annuler" value="Annuler"  onClick="Javascript:JSAnnuler();"></td><td rowspan="2">&nbsp;</td><td rowspan="2"><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td><td rowspan="2">&nbsp;</td><td><a href="edite1_tcdam.php?code=<?php echo $coddp;?>&exedp=<?php echo $exedp;?>" target="_blank">Imprimer</a></td></tr>
	  <tr>
	    <td align="center"><a href="edite1_tcdam.php?code=<?php echo $code;?>&exedp=<?php echo $exedp;?>" target="_blank"><img src="../images/imprimante.gif" height="15" border="0"/></a></td>
	    </tr>
	</table></td></tr>
</table>
</td></tr></table>
<?php 
}
?>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
</body>