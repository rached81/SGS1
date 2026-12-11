<?php 
//suppression des elements null dans un tableau 
function del_null($input)
{
	$output = null;
	$j = 0;
	for($i=0; $i< count($input); $i++)
	{
		if ($input[$i] != null )
		{
			$output[$j] = $input[$i];
			$output[$j][1] = $j+1;
			$j++;
		}
	}
	return $output;	
}
function del_dam($cnx,$damcode,$damexe)
{
	$req_del = "DELETE FROM dame WHERE damexe = ".$damexe." AND damcod=".$damcode;
	$res1 = odbc_exec($cnx,$req_del);
	if (!$res1) odbc_rollback($cnx);
	$req_del = "DELETE FROM damd WHERE damexe = ".$damexe." AND damcod=".$damcode;
	$res = odbc_exec($cnx,$req_del);
	if (!$res) odbc_rollback($cnx);
	if (($res1) && ($res)) odbc_commit($cnx);
}

/*//Récupération des données DAME à partir de la BDD
function recuper_db_dame(&$data_dame, $row_dame)
{
	$data_dame["DAMCOD"] = odbc_result($row_dame,1); //DAMCOD
	$data_dame["DAMEXE"] = odbc_result($row_dame,2); //DAMEXE
	$data_dame["TACHACOD"] = odbc_result($row_dame,3); //TACHACOD
	$data_dame["ETBONCOD"] = odbc_result($row_dame,4); //ETBONCOD
	$data_dame["OPECOD"] = odbc_result($row_dame,5); //OPECOD
	$data_dame["OPEEXE"] = odbc_result($row_dame,6); //OPEEXE
	$data_dame["DAMDAT"] = odbc_result($row_dame,7); //DAMDAT
	$data_dame["URGENT"] = odbc_result($row_dame,8); //URGENT
	$data_dame["SUTICOD"] = odbc_result($row_dame,9); //SUTICOD
	$data_dame["MAGCOD"] = odbc_result($row_dame,10); //MAGCOD
}*/

//Récupération des données DAMD à partir de la BDD
function recuper_db_damd(&$data_damd, $cnx, $exedam, $code)
{
	$req_damd = "SELECT ARTLIB,  ARTSEQ, QTECOM, ARTREF, ARTNOTE, TYPART, UDCOD 
	             FROM DAMD 
				 WHERE DAMEXE = ".$exedam.
				 " AND DAMCOD =".$code.
				 " ORDER BY ARTSEQ";
	$cur_damd = odbc_exec($cnx,$req_damd);
	$i=0;
	while (odbc_fetch_into($cur_damd, $data_damd[$i]) )
	{
		//print_r(array_values($data_damd[$i]));
		$i++;
	}
	$data_damd[$i] = null;
	$data_damd = del_null($data_damd);
	//print_r(array_values($data_damd));
	return $i;
}

//Initialisation des données de saisie DAME
function init_data_dame(&$data_dame)
{

	$data_dame[0] = 0;
	$data_dame[1] = $_SESSION['exe'];
	$data_dame[2] = 0;
	$data_dame[3] = 0;
	$data_dame[4] = $_SESSION['exe'];
	$data_dame[5] = date("Ymd");
	$data_dame[6] = 0;
	$data_dame[7] = 0;
	$data_dame[8] = 0;
	//DAMCOD, DAMEXE, TACHACOD, OPECOD , OPEEXE,  DAMDAT, URGENT, SUTICOD, MAGCOD 
	
	
}
// Récupération des données DAME à partir du formulaire de saisie
function recuper_data_dame(&$data_dame)
{
	$data_dame[0] = $_POST['code'];
	$data_dame[1] = $_POST['exedam'];
	$data_dame[2] = $_POST['type_dame'];
	$data_dame[5] = substr($_POST['dtcrt'],6,4).substr($_POST['dtcrt'],3,2).substr($_POST['dtcrt'],0,2);
	$data_dame[6] = $_POST['urg'];
	$data_dame[7] = $_POST['srv'];
	$data_dame[8] = $_POST['mag'];
//DAMCOD, DAMEXE, TACHACOD, OPECOD , OPEEXE,  DAMDAT, URGENT, SUTICOD, MAGCOD 
				
}
// Récupération des données DAMD à partir du formulaire de saisie
function  recuper_data_damd(&$data_damd, $i)
{
	$ligne = 0;
	while (isset($data_damd[$ligne]))
	{
		//if (!(isset($data_damd[$ligne][0])))
		//	return 0;
		if ($_POST['art'] ==  $data_damd[$ligne][0])
		{
			echo '<script language="JavaScript"> alert("Article '.$_POST['art'].' déja saisie") </script>';
			return 0;
		}
		$ligne ++;
	}
	$data_damd[$i][0] = $_POST['art'];
	$data_damd[$i][1] = $_POST['seq'];
	$data_damd[$i][2] = $_POST['qte'];
	$data_damd[$i][3] = $_POST['ref'];
	$data_damd[$i][4] = $_POST['obsrv'];
	$data_damd[$i][5] = $_POST['type'];
	$data_damd[$i][6] = $_POST['ud'];
	$i++;
	return $i;
}

//Validation ligne détail
function chk_ligne_damd(&$err)
{
	if (empty($_POST['art']) )
	{
		$err ="La désignation de l'article est oblogatoire";
		return false;	
	} 
	if (empty($_POST['qte'])) 
	{
		$err ="La quantité à commander doit être > 0";
		return false;	
	} 
	return true;
}

//Création d'un nouveau DAM
function new_dam($cnx, &$data_dame, &$data_damd,$today400,$exedam,$nb_art)
{
	odbc_commit($cnx);
	$req_opr ="SELECT MAX(OPECOD) FROM OPERAT WHERE opeexe=".$_SESSION['exe'];
	$cur_opr = odbc_exec($cnx,$req_opr );
	$data_dame[3] = odbc_result($cur_opr,1); //OPECOD
	$data_dame[3]++; //OPECOD
	$data_dame[4] = $_SESSION['exe']; //OPEEXE
	$req_opr="INSERT INTO operat VALUES (".$data_dame[3]." , '".$today400."' , 'dame' , '".$_SESSION['login']."' , 'a' , ".$data_dame[4].")";
	//echo $req_opr;
	$new_opr = odbc_exec($cnx,$req_opr);
	if (!$new_opr) odbc_rollback($cnx);
	//création d'une entête de DAM
	$req_damcod = "SELECT MAX(damcod) FROM dame where damexe = ".$exedam;
	$cur_damcod = odbc_exec($cnx,$req_damcod);
	$data_dame[0] = odbc_result($cur_damcod,1); //DAMCOD
	$data_dame[0]++;
	$req_crt="INSERT INTO dame VALUES (".$data_dame[0].",".$data_dame[1].",".
									     $data_dame[2].", 1 ,".$data_dame[3].",".
										 $_SESSION['exe'].", '".$today400."' , ".
										 $data_dame[6].",".$data_dame[7].",".
										 $data_dame[8].
										  ")" ;
	$new_dame= odbc_exec($cnx,$req_crt);
	if (!$new_dame) odbc_rollback($cnx);
	for ($i=0 ; $i< $nb_art ;$i++)
	{
		$req_crt="INSERT INTO damd VALUES( ".$data_dame[0]." , ".$exedam." , '".
		                           			 $data_damd[$i][0]."' , ".$data_damd[$i][1]." , ".
											 $data_damd[$i][2]." , '".$data_damd[$i][3]."', 0, '".
											 $data_damd[$i][4]."', 1,".$data_damd[$i][5].", ".
											 $data_damd[$i][6].
										" )";
		$new_damd= odbc_exec($cnx,$req_crt );
		if (!$new_damd) 
		{
			odbc_rollback($cnx);
			break;
		}
		$nb_opr = 1;
	}
	if (($new_dame) && ($new_damd) && ($new_opr)) odbc_commit($cnx);	
}
//Mise à jour DAM existant
function maj_dam($cnx, $data_dame, $data_damd, $nb_opr,$today400,$exedam,$nb_art)
{
	odbc_commit($cnx);
	// Création d'une nouvelle opération
	if($nb_opr == 0)
		$req_opr="INSERT INTO operat VALUES (".$data_dame[3]." , '".$today400."' , 'damd' , '".$_SESSION['login']."' , 'm' , ".$data_dame[4].")";
	// MAJ. opération 
	else 
		$req_opr="UPDATE operat SET  opedcr ='".$today400."' , opeusr ='".$_SESSION['login']."' 
		          WHERE opecod =".$data_dame[3]." AND opeexe=".$data_dame[4]." AND opetyp='m'";
	$maj_opr= odbc_exec($cnx,$req_opr);
	if (!$maj_opr) odbc_rollback($cnx);
	$data_dame[0] = $_POST['code'];	
	//modif dame
	$req_modif = "UPDATE dame SET TACHACOD = ".$data_dame[2].
	      					   ", SUTICOD =  ".$data_dame[7].
						 	   ", MAGCOD =   ". $data_dame[8].
							   ", URGENT =   ".$data_dame[6].
				" WHERE damexe = ".$exedam." AND damcod=".$data_dame[0];
	$maj_dame = odbc_exec($cnx,$req_modif);
	if (!$maj_dame) odbc_rollback($cnx);
	//modif damd
	$req_modif = "DELETE FROM damd WHERE damexe = ".$exedam." AND damcod=".$data_dame[0];
	$del_damd = odbc_exec($cnx,$req_modif);
	if (!$del_damd) odbc_rollback($cnx);
	for ($i=0 ; $i< $nb_art ;$i++)
	{
		$req_crt="INSERT INTO damd VALUES( ".$data_dame[0]." , ".$exedam." , '".
		                           			 $data_damd[$i][0]."' , ".$data_damd[$i][1]." , ".
											 $data_damd[$i][2]." , '".$data_damd[$i][3]."', 0, '".
											 $data_damd[$i][4]."', 1,".$data_damd[$i][5].", ".
											 $data_damd[$i][6].
										" )";
		$new_damd= odbc_exec($cnx,$req_crt );
		if (!$new_damd) 
		{
			odbc_rollback($cnx);
			break;
		}
	}
	if (($maj_dame) && ($del_damd) &&($new_damd) && ($maj_opr)) odbc_commit($cnx);	
}

require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");

$today =date("d/m/Y");
$today400 =date("Ymd");
$code=   $_REQUEST['code'];
$exedam=  $_REQUEST['exedam'];
$nb_art = 0;
$data_damd = null;

//Gestion DAM 1er itération
if ($_GET['itr'] == 0)
{
	unset($_SESSION['data_dame']);
	unset($_SESSION['data_damd']);
	// Cas de mode modification
	if ($code > 0)
	{
		$req_dame = "SELECT DAMCOD, DAMEXE, TACHACOD, OPECOD , OPEEXE,  DAMDAT, URGENT, SUTICOD, MAGCOD 
					 FROM dame WHERE DAMEXE = ".$exedam." AND DAMCOD = ".$code;
		$cur_dame = odbc_exec($cnx,$req_dame);
		odbc_fetch_into($cur_dame, $data_dame);
		if ($data_dame) 
		{
			$_SESSION['data_dame'] = $data_dame;
			$req_opr="SELECT substring(OPEDCR, 1, 4), substring(OPEDCR, 5, 2), substring(OPEDCR, 7, 2)  
			          FROM operat WHERE opecod =".$data_dame[3]." AND opeexe=".$data_dame[4]." AND opetyp='m'";
			$cur_opr= odbc_exec($cnx,$req_opr);
			$row_opr = odbc_fetch_into($cur_opr,$date1); 
			if($date1)
			{
				$datem = $date1[2].'/'.$date1[1].'/'.$date1[0];
				$nb_opr = 1;
			}
			else
			{
				 $datem = $today400;
				 $nb_opr = 0;
			}
			$nb_art = recuper_db_damd($data_damd, $cnx, $exedam, $code);
			$_SESSION['data_damd'] = $data_damd;
		}
	}
	//Nouvelle DAM
	else
	{
		init_data_dame($data_dame);
		$_SESSION['data_dame'] = $data_dame;
		$_SESSION['data_damd'] = $data_damd;
		$nb_art = 0;
	}
}
else 
{	
	//Gestion DAM  itération > 1
	$data_dame = $_SESSION['data_dame'];
	$data_damd = $_SESSION['data_damd'];
	$nb_art = sizeof($data_damd);
}
?>
<head>
<title>Gestion de demande de matérielle</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function valid_art()
{
	if ((document.maj.code.value.length) <= 0 ) alert("La désignation de l'article est oblogatoire");
	document.maj.code.focus();
}
function valid_qte()
{
	if (!(document.maj.qte.value)) alert("La quantité à commander doit être > 0");
	document.maj.qte.focus();
}

function JSAnnuler() 
{
	var cod=document.maj.cod.value;
	var exe=document.maj.exedam.value; 
	window.location = './ges_dam_v2.php?itr=0&code='+cod+'&exedam='+exe;
}

function JSRetour() 
{
	window.location='./index_dam.php';
}
function JSEditer() {
//alert (document.maj.code.value);
var cod=document.maj.cod.value;
var exe=document.maj.exedam.value; 
window.open('edite_dam.php?code='+cod+'&exedam='+exe,'Liste','toolbar=0,location=0,directories=0,menuBar=1,scrollbars=1,resizable=1,width=550,height=450,left=180,top=50');
//window.location = 'edite_ok_dap.php?code='+cod+'&exe='+exe;
}

function JSSupprimer()
{
 resultat = confirm('Voulez-vous vraiment supprimer cette DAM ?');
 if(resultat==1)
 {
	//document.forms.maj.action="./ges_dam_v2.php?itr=1&del=0";
	document.forms.maj.submit();
 }
 else
  alert('Suppression annulée !');
}

function SupprimerArt(code,exe,art)
{
 resultat = confirm('Voulez-vous vraiment supprimer cet article de la DAM?');
 if(resultat==1)
 {
  window.location='supp_dam_art.php?code='+code+'&exedam='+exe+'&art='+art;
 }
 else
 {
  alert('Suppression annulée !');
 }
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<?php
//Cas d'ajout d'un détail
if(isset($_POST['ajouter']))
{
	recuper_data_dame($data_dame);
	$err = "";
	if(chk_ligne_damd($err) == true)
	 	recuper_data_damd($data_damd, $nb_art);
	else
		 echo '<script language="JavaScript"> alert("'.$err.'"); </script>';
	$_SESSION['data_damd'] = $data_damd;
	$_SESSION['data_dame'] = $data_dame;
	$data_dame = $_SESSION['data_dame'];
	$data_damd = $_SESSION['data_damd'];
	$nb_art = sizeof($data_damd);
}


if(isset($_POST['sup_ligne']))
{
	for($i=0;$i<$nb_art;$i++)
		if (isset($_POST['sel_'.$i])) $data_damd[$i]= null;
	$data_damd = del_null($data_damd);
	$nb_art = count($data_damd);
	//print_r(array_values($data_damd));
	$_SESSION['data_damd'] = $data_damd;
	$_SESSION['data_dame'] = $data_dame;
}
//Cas de validation des modifications
if((isset($_POST['valider'])))
{
	if ($_POST['code'] == 0) //nouveau DAM
	{
		new_dam($cnx, $data_dame, $data_damd,$today400,$exedam,$nb_art);
		$nb_opr = 1;
	}
	else //Modification DAM existant
	{
		$data_dame[0] = $_POST['code'];
		$nb_opr = 0;
		maj_dam($cnx, $data_dame, $data_damd, $nb_opr,$today400,$exedam,$nb_art);
	}
}
if(isset($_POST['supprimer']))
{
	del_dam($cnx,$data_dame[0],$data_dame[1]);
	echo '<script language="JavaScript">window.location = "./ges_dam_v2.php?itr=0&code=0&exedam='.$exedam.'"; </script>'; 
}

?>
<form name="maj" action="./ges_dam_v2.php?itr=1"  method="post">
<table align="center" width="100%">
  <tr>
    <td><div align="center" class="Titre_bleu">
      <p>Gestion du demande d'achat de matériels <?php if ($data_dame[6]== 1) echo " (urgent)"; ?> </p>
    </div>
        <p>&nbsp;</p></td>
  </tr>
  <tr>
    <td><table width="70%" align="center">
      <tr>
        <td rowspan="4"><span class="Libelle"><legend class="txtpage_rouge">Entête : </legend></span>
              <table width="97%">
                <tr>
                  <td width="25%"><span class="Libelle"> Num DAM: </span></td>
                  <td width="21%">
				  	<input type="text" name="cod" value="<?php echo $data_dame[0];?>" size="10" disabled="disabled" />
				  	<input type="hidden" name="code" value="<?php echo $data_dame[0];?>"/>
				  </td>
                  <td width="6%">&nbsp;</td>
                  <td width="26%"><span class="Libelle">Exercice : </span></td>
                  <td width="22%"><input type="text" name="exedam" value="<?php echo $data_dame[1];?>"  size="4"/></td>
                </tr>
                <tr>
                  <td><span class="Libelle">Type DAM:</span></td>
                  <td>
				  	<?php 
						echo '<select name="type_dame">';
						$req_type ="SELECT  * FROM TYPACHAT";
						$cur_type = odbc_exec($cnx,$req_type );
						while (odbc_fetch_row($cur_type))
						{
							$codtyp = odbc_result($cur_type,1);
							$nomtyp = odbc_result($cur_type,2);
							echo '<option value="'.$codtyp.'"';
							if  ($data_dame[2] == $codtyp)
								echo ' selected="selected"';
							echo '>'.$codtyp.' - '.$nomtyp.'</option>';
						}
						echo '</select>'; 
					?>
                  </td>
                  <td>&nbsp;</td>
                  <td><span class="Libelle">Date de cr&eacute;ation:</span></td>
                  <td>
				  <input type="text" name="date_crt" value="<?php echo substr($data_dame[5],6,2)."/".substr($data_dame[5],4,2)."/".substr($data_dame[5],0,4);?>" disabled="disabled" size="10"/>
				  <input type="hidden" name="dtcrt" value="<?php echo substr($data_dame[5],6,2)."/".substr($data_dame[5],4,2)."/".substr($data_dame[5],0,4);?>"/>
				  </td>
                </tr>
                <tr>
                  <td><span class="Libelle">Service demandeur:</span></td>
                  <td>
				  	<?php
						echo '<select name="srv"/>';
						$req_ser="SELECT *  FROM sutil";
						$cur_srv= odbc_exec ($cnx,$req_ser);
						while(odbc_fetch_row($cur_srv))
						{
							$cods =odbc_result($cur_srv,1);
							$noms =substr(odbc_result($cur_srv,2),0,30);
						echo'<option value="'.$cods.'"';
						if ($data_dame[7] ==  $cods ) echo ' selected="selected"';
						echo ">".$cods.'-'.$noms." </option>";	
					   }
		   			?>
                  </td>
                  <td>&nbsp;</td>
                  <td><span class="Libelle">Date de mise &agrave; jour:</span></td>
                  <td><input type="text"  name="dtmaj" value="<?php echo $today;?>" size="10"  disabled="disabled"/></td>
                </tr>
                <tr>
                  <td rowspan="2"><span class="Libelle">Magasin recepteur:</span></td>
                  <td rowspan="2">
				  	<?php 
				  		echo '<select name="mag"/>';     
						$req_mag="SELECT *  FROM mag ORDER BY magcod";
						$cur_mag= odbc_exec($cnx,$req_mag);
						while (odbc_fetch_row($cur_mag))     
						{
							$codmag =odbc_result($cur_mag,1);
							$libmag =substr(odbc_result($cur_mag,2),0,35);
							echo'<option value="'.$codmag.'"';
							if ($data_dame[8] ==  $codmag ) echo ' selected="selected"';
							echo ">".$codmag.'-'.$libmag." </option>";	
						}
					?>
                  </td>
                  <td rowspan="2">&nbsp;</td>
                  <td rowspan="2"><span class="Libelle">Urgente :</span></td>
				  <td><span class="Libelle"><input type="radio" name="urg" value="1" 
											  <?php
											  if ($data_dame[6] == 1) echo 'checked="checked"';
											  ?>
				 							 >Oui</span></td></tr>
				  <tr><td><span class="Libelle"><input type="radio" name="urg" value="0" 
				   								<?php
											 		 if ($data_dame[6] == 0) echo 'checked="checked"';
											  	?>
												> Non</span></td></tr>
            </table></td>
        <td>&nbsp;</td>
      <tr>
        <td><div align="center"><a href="./edite_dam.php?code=<?php echo $data_dame[0];?>&exedam=<?php echo $data_dame[1];?>" target="_blank" >Imprimer</a></div></td>
      <tr>
        <td><div align="center"><a href="./edite_dam.php?code=<?php echo $data_dame[0];?>&exedam=<?php echo $data_dame[1];?>" target="_blank"><img src="../images/imprimante.gif" height="15"/></a></div></td>
      <tr>
        <td>&nbsp;</td>
      <tr>
        <td align="center"></td>
      </tr>
    </table></td>
  </tr>
</table>
  <table width="95%" align="center">
	<tr>
		<td>
			<legend class="txtpage_rouge">Detail : </legend>
			<table border="1" cellpadding="0" cellspacing="0" width="100%">
				<tr>
					<td width="5%">&nbsp;</td>
					<td width="5%">
						<input type="text" name="sequence" value="<?php echo ($nb_art + 1);?>" disabled="disabled">
						<input type="hidden" name="seq" value="<?php echo ($nb_art + 1);?>">
					</td> 
					<td width="30%" align="center"><input type="text" name="art" value="" maxlength="200" onBlur="Javascript:valid_art();"></td>
					<td width="15%" align="center"><input type="text" name="ref" value="" maxlength="60"></td>
					<td width="5%" align="center">
						<select name="type"><option value="01">G.E.S</option>
											<option value="02">G.A.G</option>
 						</select>
					</td>
					<td width="10%" align="center">
						<input type="text" name="qte" value="" maxlength="8" size="7" defaultvalue = "0"
						onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} "  onBlur="Javascript:valid_qte();">
					</td>
					<td width="5%" align="center">
						<select name="ud"/>
     						 <?php 
							 	$requd="select * from UDIST order by udcod";
								$curud= odbc_exec($cnx,$requd );
								while (odbc_fetch_row($curud))     
								{
									$codud =odbc_result($curud,1);
									$nomud =odbc_result($curud,2);
									$n1 =odbc_result($curud,4);
									//$n2=odbc_result($curud,2);
									echo "<option value=\"{$codud}\">".$nomud." - ".$n1."</option>";			
								}
							?>
					</td>
					<td width="20%" align="center"><input type="text" name="obsrv" value="" maxlength="35" size="35"/></td>
					<td width="5%"><input type="submit" name="ajouter" value="+"></td>
				</tr>
				<tr>
					<td width="5%">&nbsp;</td>
					<td width="5%"><span class="Libelle"> N°</span></td> 
					<td width="30%" align="center"><span class="Libelle">D&eacute;signation</span></td>
					<td width="15%" align="center"><span class="Libelle">R&eacute;f&eacute;rences/Caracteristiques </span></td>
					<td width="10%" align="center"><span class="Libelle">Type</span></td>
					<td width="10%" align="center"><span class="Libelle">Qt&eacute; &agrave; commander</span></td>
					<td width="5%" align="center"><span class="Libelle">U.D</span></td>
					<td width="20%" align="center"><span class="Libelle">Observations</span></td>
					<td width="5%">&nbsp;</td>
					
				</tr>
				
<?php 
for($i=0; $i<$nb_art; $i++)
{
	echo '<tr>';
	echo '<td width="5%"><input type="checkbox" name="sel_'.$i.'" value=""></td>';
	echo '<td width="5%"><span class="Libelle">'.$data_damd[$i][1].'</span></td>'; 
	echo '<td width="30%" align="left"><span class="Libelle">'.$data_damd[$i][0].'</span></td>';
	echo '<td width="15%" align="left"><span class="Libelle">'.$data_damd[$i][3].'</span></td>';
	echo '<td width="10%" align="left"><span class="Libelle">';
	if ($data_damd[$i][5] == '01' ) echo 'G.E.S';
	else echo 'G.A.G';
	echo'</span></td>';
	echo'<td width="10%" align="right"><span class="Libelle">'.$data_damd[$i][2].'</span></td>';
	$requd="SELECT  * FROM UDIST  WHERE udcod = ".$data_damd[$i][6];
	$curud= odbc_exec($cnx,$requd);
	odbc_fetch_into($curud, $udistr);
	echo'<td width="5%" align="left"><span class="Libelle">'.$udistr[1].' - '.$udistr[3].'</span></td>';
	echo'<td width="20%" align="left"><span class="Libelle">'.$data_damd[$i][4].'</span></td>';
	echo '<td width="5%">&nbsp;</td>';
	echo'</tr>';
}
?>
</table></td></tr>
<tr>
<td>
<table><tr>
<td><input type="submit" name="valider" value="Valider" onClick="Javascript:JSValider();"<?php if($nb_art == 0) echo ' disabled="disabled"'; ?>></td>
<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"></td>
<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"></td>
<td><input type="submit" name="sup_ligne" value="Supprimer Détail(s)" <?php if($nb_art == 0) echo ' disabled="disabled"'; ?>/>
<td><input type="button" name="supprimer" value="Supprimer DAM" 
<?php 
	if(isset($_POST['code']))
		if ($_POST['code'] == 0)
 			echo ' disabled="disabled"'; 
	if (!(isset($_POST['code'])) && ($code == 0))
		echo ' disabled="disabled"'; 
?>
" onClick="Javascript:JSSupprimer();"/></td>
</tr></table></td></tr>
</table>
</form>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>