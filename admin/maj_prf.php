<?php
session_start();
require_once("../pdo_connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
function a_le_droit($dbsgs,$cod,$idmenu)
{
	$req_menu = "SELECT * FROM DROIT1 WHERE PROFCOD = $cod AND APPLICOD =  $idmenu";
	$stmt = $dbsgs->prepare($req_menu);
	$stmt->execute();
	if($row = $stmt->fetch())
		return "checked";
	return "";
}
$dateacc  = date("d/m/Y");
$dateacc1 = date("Ymd");
$cod      = $_REQUEST['cod'];
function insert_droit($dbsgs,$cod,$dateacc1,$opcod,$exe)
{
	$module  = $_SESSION["module"];
	$smodule = $_SESSION["smodule"];
	$menu    = $_SESSION["menu"];
	//modules
	foreach($module as $mdl)
	{
		$id_mdl = $mdl["ID"];
		if(isset($_POST[$id_mdl]))
		{
			$new_droit ="INSERT INTO DROIT1 VALUES($cod, $id_mdl, '$dateacc1', $opcod, $exe)";
			//echo $new_droit."_1<br>";
			$dbsgs->exec($new_droit);
		}	
	}
	//sous modules
	foreach($smodule as $smdl)
	{
		$id_mdl = $smdl["ID"];
		if(isset($_POST[$id_mdl]))
		{
			$new_droit ="INSERT INTO DROIT1 VALUES($cod, $id_mdl, '$dateacc1', $opcod, $exe)";
			//echo $new_droit."_2<br>";
			$dbsgs->exec($new_droit);
		}	
	}
	//items
	foreach($menu as $smdl)
	{
		$id_mdl = $smdl["ID"];
		if(isset($_POST[$id_mdl]))
		{
			$new_droit ="INSERT INTO DROIT1 VALUES($cod, $id_mdl, '$dateacc1', $opcod, $exe)";
			//echo $new_droit."_3<br>";
			$dbsgs->exec($new_droit);
		}	
	}
}
?>
<head>
<title>Gestion profile</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function toutCocher(b) {
	var inputs = document.getElementsByTagName('input');
  	for(var i=0,l=inputs.length;i<l;i++) {
		var input = inputs[i];
		if(input.type=='checkbox') {
		  input.checked = b;
		}
	}
}
function moduleCocher(idm,b) {
	var inputs = document.getElementById("form1");
  	for(var i=0,l=inputs.length;i<l;i++) {
		var input = inputs[i];
		var id = input.id;
		var ids = '';
		if (id != ''){
			if(idm < 10)
				ids = id.substr(0,1);
			else
				ids = id.substr(0,2);
				
			if(input.type=='checkbox' && ids == idm) {
			  input.checked = b;
			}
		}
  }	
}

function smoduleCocher(idsm,b,idm) {
	var inputs = document.getElementById("form1");
  	for(var i=0,l=inputs.length;i<l;i++) {
		var input = inputs[i];
		var id = input.id;
		var ids = '';
		if (id != ''){
			if(idsm < 1000)
				ids = id.substr(0,3);
			else
				ids = id.substr(0,4);
			if(input.type=='checkbox' && input.id == idm && b == true) {
			  input.checked = true;
			}
			if(input.type=='checkbox' && ids == idsm) {
			  input.checked = b;
			}
		}
  }	
}

function itemCocher(b,idsm,idm) {
	var inputs = document.getElementById("form1");
  	for(var i=0,l=inputs.length;i<l;i++) {
		var input = inputs[i];
		if(input.type=='checkbox' && input.id == idsm && b == true) {
			  input.checked = true;
		}
		if(input.type=='checkbox' && input.id == idm && b == true) {
			  input.checked = true;
		}
   }	
}
function JSAnnuler(code) { 
window.location = 'maj_prf.php?cod='+code;
}
function JSRetour() { 
window.location='ges_prf.php';
}
</script>
</head>
<body>
<?php 
	$req_pfr = "SELECT PROFLIB, PROFDCR, OPECOD, OPEEXE, ETATCOD FROM PROFIL WHERE PROFCOD = $cod";
	$stmt = $dbsgs->prepare($req_pfr);
	$stmt->execute();
	if($row = $stmt->fetch())
	{
		$nom   = $row[0];
		$dcr1  = $row[1];
		$opcod = $row[2];
		$opexe = $row[3];
		$etat1 = $row[4];
		$aa=substr($dcr1,0,4);
		$mm=substr($dcr1,4,2);
		$jj=substr($dcr1,6,2);
		$req_ope = "SELECT OPEDCR FROM OPERAT WHERE OPETYP = 'm' AND OPECOD = $opcod AND  OPEEXE = $opexe";
		$stmt1 = $dbsgs->prepare($req_ope);
		$stmt1->execute();
		if($row1 = $stmt1->fetch())
		{
			$dmaj2 = $row1[0];
			$a2=substr($dmaj2,0,4);
			$m2=substr($dmaj2,4,2);
			$j2=substr($dmaj2,6,2);
			$dmaj1= $j2.'/'.$m2.'/'.$a2;
			$maj=1;
		}
		else
		{
			$dmaj1=$dateacc;
			$maj=0;
		}
	}
?>
<br>
<div align="center" class="Titre_bleu"><p>Mise &agrave; jour  Profil Utilisateur</p></div>
<form id="form1" name="form1" method="post" action="">
<table align="center" width="60%">
	<tr>
    	<td><fieldset><legend>Profil :</legend>
        		<table align="center">
                	<tr>
                    	<td width="25%" align="right"><span class="Libelle">Code : </span></td>
                        <td width="25%" align="left">
                        		<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled">
                                <input type="hidden" name="code" value="<?php echo $cod;?>"/>
                        </td>
                        <td width="25%" align="right"><span class="Libelle">Nom : </span></td>
                        <td width="25%" align="left"><input type="text" name="nom" size="20" value="<?php echo $nom;?>" maxlength="40"/></td>
                	</tr>
                    <tr>
                    	<td width="25%" align="right"><span class="Libelle">Etat : </span></td>
                        <td width="25%" align="left">
                        		<select name="etat"><option></option>
                                <?php 
										$req_etat = "SELECT ETATCOD, ETATLIB FROM ETAT";
										$stmt = $dbsgs->prepare($req_etat);
										$stmt->execute();
										while($row = $stmt->fetch())
										{
											$sel = "";
											if($row[0] == $etat1)
												$sel = "selected=\'selected\'";
											print "<option value=\"$row[0]\" $sel>$row[0] - $row[1]</option>";
										}	
								?>	
                                </select>
                        </td>
                        <td width="25%" align="right"><span class="Libelle">Date de cr&eacute;ation : </span></td>
                        <td width="25%" align="left"><input type="text" name="dcr" value="<?php echo "$jj/$mm/$aa";?>" disabled="disabled" size="20"/></td>
                	</tr>
                    <tr>
                    	<td width="25%" align="right"><span class="Libelle">Date de mise &agrave; jour : </span></td>
                        <td width="25%" align="left"><input type="text" name="dmaj" value="<?php echo $dmaj1;?>" disabled="disabled"/></td>
                        <td width="25%" align="right">&nbsp;</td>
                        <td width="25%" align="left">&nbsp;</td>
                	</tr>
         		</table>
         	</fieldset>
         </td>
     </tr>

     <tr>
     	 <td><fieldset><legend></legend>
        		<table align="center" width="70%">
                	<tr align="center">
                          <td width="40%"><input type="submit" name="valider" value="Valider" class="input" /></td>
                          <td width="30%"><input name="button2" type="button" class="input" onClick="Javascript:JSAnnuler(<?php echo $cod;?>);" value="Annuler"/>
                          <td width="30%"><input name="button" type="button" class="input" onClick="Javascript:JSRetour();" value="Retour"/></td>
                    </tr>
     			</table>
             </fieldset>
         </td>
     </tr> 
     <tr>
     	<td><a href="#" onClick="javascript:toutCocher(true)">Tout cocher</a> / <a href="#" onClick="javascript:toutCocher(false)">Tout d&eacute;cocher</a></td>
     </tr>
     <tr>
     	 <td><fieldset><legend>Droits :</legend>
        		<table align="center" width="70%">
               	 <?php 
						$req_menu = "SELECT IDMENU, LBMENU, MODULE, SMODULE FROM MENU";
						$stmt = $dbsgs->prepare($req_menu);
						$stmt->execute();
						$i=0;
						$j=0;
						$k=0;
						while($row = $stmt->fetch())
						{
							//Chargement des modules
							if($row[2] == 0)
							{
								$module[$i]["ID"] = $row[0];
								$module[$i]["LB"] = $row[1];
								$i++;
								continue;
							}
							//Chargement des sous modules
							if($row[3] == 0)
							{
								$smodule[$j]["MD"] = $row[2];
								$smodule[$j]["ID"] = $row[0];
								$smodule[$j]["LB"] = $row[1];
								$j++;
								continue;
							}
							//Chargement des items
							$menu[$k]["MD"] = $row[2];
							$menu[$k]["SM"] = $row[3];
							$menu[$k]["ID"] = $row[0];
							$menu[$k]["LB"] = $row[1]; 
							$k++;
						}
						$_SESSION["module"]  = $module;
						$_SESSION["smodule"] = $smodule;
						$_SESSION["menu"]    = $menu;
						for($m=0; $m < sizeof($module);$m++)    
						{
							//les modules	
							
							print "<tr bgcolor='B5CDE6'>
									   <td width='10%'><input type='checkbox' id='".$module[$m]["ID"]."' name='".$module[$m]["ID"]."' ".a_le_droit($dbsgs,$cod,$module[$m]["ID"])." onClick='javascript:moduleCocher(this.id,this.checked);'/></td>
									   <td width='10%'>".$module[$m]["ID"]."</td>
									   <td colspan='5'>".$module[$m]["LB"]."</td>
								   </tr>";
							//les sous modules		   
							for($sm=0; $sm < sizeof($smodule);$sm++)
							{
									if($smodule[$sm]['MD'] == $module[$m]["ID"])
									{
										print "<tr bgcolor='CCCCCC'>
												   <td width='10%'>&nbsp;</td>
												   <td width='10%'>&nbsp;</td>	
												   <td width='10%'><input type='checkbox' id='".$smodule[$sm]["ID"]."' name='".$smodule[$sm]["ID"]."' ".a_le_droit($dbsgs,$cod,$smodule[$sm]["ID"])." onClick='javascript:smoduleCocher(this.id,this.checked,".$smodule[$sm]["MD"].");'/></td>
												   <td width='10%'>".$smodule[$sm]["ID"]."</td>
												   <td colspan='3'>".$smodule[$sm]["LB"]."</td>
											   </tr>";
										//les items	
										for($mn=0; $mn < sizeof($menu);$mn++)
										{
											if(($menu[$mn]["SM"] == $smodule[$sm]["ID"]) && ($menu[$mn]["MD"] == $module[$m]["ID"]))
												print "<tr bgcolor='E1E1E1'>
													   <td width='10%'>&nbsp;</td>
													   <td width='10%'>&nbsp;</td>
													   <td width='10%'>&nbsp;</td>	
													   <td width='10%'>&nbsp;</td>	
													   <td width='10%'><input type='checkbox' id='".$menu[$mn]["ID"]."' name='".$menu[$mn]["ID"]."' ".a_le_droit($dbsgs,$cod,$menu[$mn]["ID"])." onClick='javascript:itemCocher(this.checked,".$menu[$mn]["SM"].",".$menu[$mn]["MD"].");'/></td>
													   <td width='10%'>".$menu[$mn]["ID"]."</td>
													   <td width='40%'>".$menu[$mn]["LB"]."</td>
												   </tr>";	
										}
									}
								
							}
						}
					?>
               </table>
        	</fieldset>
         </td>
     </tr>
	 <tr>
     	<td><a href="#" onClick="javascript:toutCocher(true)">Tout cocher</a> / <a href="#" onClick="javascript:toutCocher(false)">Tout d&eacute;cocher</a></td>
     </tr>
     <tr>
     	 <td><fieldset><legend></legend>
        		<table align="center" width="70%">
                	<tr align="center">
                          <td width="40%"><input type="submit" name="valider" value="Valider" class="input" /></td>
                          <td width="30%"><input name="button2" type="button" class="input" onClick="Javascript:JSAnnuler(<?php echo $cod;?>);" value="Annuler"/>
                          <td width="30%"><input name="button" type="button" class="input" onClick="Javascript:JSRetour();" value="Retour"/></td>
                    </tr>
     			</table>
             </fieldset>
         </td>
     </tr> 
</table>
</form>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
<?php
	if(isset($_POST['valider'] ))
	{
		$login  = $_SESSION['login'];
		$cod1   = $_POST['code'];
		$nom1   = $_POST['nom'];
		$nom    = str_replace("'", " ",$nom1);
		$etat   = $_POST['etat'];
		if (empty($etat)||empty($nom))
			print "<script language=\"JavaScript\">alert(\"Veuillez v&eacute;rifier les donn&eacute;es \");</script>";
		else
		{
			try 
			{  
				$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
				$dbsgs->beginTransaction();
				$req_del = "DELETE FROM DROIT1 WHERE PROFCOD = $cod1";
				$dbsgs->exec($req_del);
				$req_upd = "UPDATE PROFIL SET PROFLIB = '$nom', ETATCOD = $etat WHERE PROFCOD = $cod1";
				$dbsgs->exec($req_upd);
				$req_upd = "UPDATE OPERAT SET OPEDCR = '$dateacc1', OPEUSR = '$login' 
				            WHERE OPETYP = 'm' AND OPECOD = $opcod AND  OPEEXE = $opexe";
				$dbsgs->exec($req_upd);
				insert_droit($dbsgs,$cod1,$dateacc1,$opcod,$_SESSION["exe"]);
				$dbsgs->commit();
			}
			catch (Exception $e) 
			{
				$dbsgs->rollBack();
				print "Erreur de mise à jour: " . $e->getMessage();
			}
			
		}
		
	}
?>
</body>