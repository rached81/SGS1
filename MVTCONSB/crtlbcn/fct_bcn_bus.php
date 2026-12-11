<?php
require_once("fct_commun.php");
//Initialisation des donn�es BCN
function init_data_bcne(&$data_bcne, $mag, $srv)
{
	$data_bcne["BCNCOD"]   = 0; //BCNCOD
	$data_bcne["BCNEXE"]   = $_SESSION['exe']; //BCNEXE
	$data_bcne["MAGCOD"]   = $mag; //MAGCOD
	$data_bcne["BCNDATE"]  = date('Ymd');
	$data_bcne["ETBONCOD"] = 1; //ETBONCOD
	$data_bcne["JOUCOD"]   = 'CONS-'.$_SESSION['exe']; //JOUCOD
	$data_bcne["JOUEXE"]   = $_SESSION['exe']; //JOUEXE
	$data_bcne["SUTICOD"]  = 0; //SUTICOD
	$data_bcne["BCNDBLI"]  = ''; //BCNDBLI
	$data_bcne["BCNDVAL"]  = ''; //BCNDVAL
	$data_bcne["BM"]  = ''; //BM
	return 0;
}



// R�cup�ration des donn�es BCNE � partir du formulaire de saisie
function recuper_data_bcne(&$data_bcne)
{
	$data_bcne["BCNCOD"]  = $_POST['bcncod'];
	$data_bcne["BCNEXE"]  = $_SESSION['exe'];
	$data_bcne["JOUCOD"]  = $_POST['joucod'];
	$data_bcne["JOUEXE"]  = $_SESSION['exe'];
	$data_bcne["BCNDATE"] = substr($_POST['bcndate'],6,4).substr($_POST['bcndate'],3,2).substr($_POST['bcndate'],0,2);
	$data_bcne["MAGCOD"]  = $_POST['magcod'];
	$data_bcne["SUTICOD"] = $_POST['suticod'];
	$data_bcne["BM"]      = $_POST['bm'];
}

//R�cup�ration des donn�es BCN � partir de la BDD
function recuper_db_bcn(&$data_bcne, &$data_bcnd, $dbsgs, $bcncod, $bcnexe, &$tbl)
{
  
	$nb_art = 0;
	$req_bcne = "SELECT A.BCNCOD, A.BCNEXE, A.MAGCOD, A.BCNDATE, A.ETBONCOD, A.JOUCOD, A.JOUEXE, A.SUTICOD, A.BCNDBLI, A.BCNDVAL, B.BM
				 FROM BCNEB A LEFT JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE
				 WHERE A.BCNCOD = ".$bcncod." AND A.BCNEXE = ".$bcnexe;
        
          
	$stmt = $dbsgs->prepare($req_bcne);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_bcne["BCNCOD"]   = $row[0]; //BCNCOD
		$data_bcne["BCNEXE"]   = $row[1]; //BCNEXE
		$data_bcne["MAGCOD"]   = $row[2]; //MAGCOD
		$data_bcne["BCNDATE"]  = $row[3]; //BCNDATE
		$data_bcne["ETBONCOD"] = $row[4]; //ETBONCOD
		$data_bcne["JOUCOD"]   = $row[5]; //JOUCOD
		$data_bcne["JOUEXE"]   = $row[6]; //JOUEXE
		$data_bcne["SUTICOD"]  = $row[7]; //SUTICOD
		$data_bcne["BCNDBLI"]  = $row[8]; //BCNDBLI
		$data_bcne["BCNDVAL"]  = $row[9]; //BCNDVAL
		$data_bcne["BM"]       = $row[10]; //BM
		$nb_art = recuper_db_bcnd($data_bcnd, $dbsgs, $bcncod, $bcnexe,$row[7],$type);
		$tbl = aff_tbl_bcnd($data_bcnd,$type);
		$dateacc = substr($data_bcne["BCNDATE"],7,2).'/'.substr($data_bcne["BCNDATE"],5,2).'/'.substr($data_bcne["BCNDATE"],0,4);
	}
	else echo 'erreur de base de donn�es';
	return $nb_art;
}

//R�cup�ration des donn�es d�tails BCN � partir de la BDD
function recuper_db_bcnd(&$data_bcnd, $dbsgs, &$bcncod, $bcnexe,&$srv,&$type)
{
	$req_bcnd = "SELECT * FROM BCNDB WHERE BCNCOD = ".$bcncod." AND BCNEXE = ".$bcnexe." ORDER BY BCNSEQ";
	$stmt = $dbsgs->prepare($req_bcnd);
	$stmt->execute();
	$i=0;
	while($rowd = $stmt->fetch()) 
	{
		$data_bcnd[$i]["ARTCOD"]   = $rowd[2]; //ARTCOD
		$data_bcnd[$i]["BCNSEQ"]   = $rowd[3]; //BCNSEQ
		$data_bcnd[$i]["BCNQDEM"]  = $rowd[4]; //BCNQDEM
		$data_bcnd[$i]["BCNQLIV"]  = $rowd[5]; //BCNQLIV
		$data_bcnd[$i]["ARTUD"]    = $rowd[6]; //ARTUD
		$data_bcnd[$i]["AFFANALB"] = $rowd[7]; //AFFANALB
		$data_bcnd[$i]["AFFCODB"]  = $rowd[8]; //AFFCODB
		$data_bcnd[$i]["ETBONCOD"] = $rowd[9]; //ETBONCOD
		$data_bcnd[$i]["ARTREF"]   = $rowd[10]; //ARTREF
		$requd = "SELECT  a.UDCOD, b.UDLIB, b.UDTAILLE, a.ARTLIB FROM ART a JOIN UDIST b  ON a.UDCOD = b.UDCOD WHERE a.ARTCOD = ".$rowd[2] ;
		$stmt1 = $dbsgs->prepare($requd);
		$stmt1->execute();
		if($row_ud = $stmt1->fetch())
		{
			$data_bcnd[$i]["ARTUD"] = $row_ud[0]; 
			$data_bcnd[$i]["LBARTUD"] = $row_ud[1]." - ". $row_ud[2]; 
			$data_bcnd[$i]["ARTLIB"] = $row_ud[3]; 
		}
		else
		{
			$data_bcnd[$i]["ARTUD"] = 0; 
			$data_bcnd[$i]["LBARTUD"] = "";
			$data_bcnd[$i]["ARTLIB"] = ""; 
		}
		
		$data_bcnd[$i]["AFF"] = substr($data_bcnd[$i]["AFFCODB"],0,3).'-'.substr($data_bcnd[$i]["AFFCODB"],3,7);
		if ($data_bcnd[$i]["AFFANALB"] == 'SVC')
			$type = 'srv';
		if ($data_bcnd[$i]["AFFANALB"] == 'BUS')
			$type = 'bus';
		if ($data_bcnd[$i]["AFFANALB"] == 'GAZ')
			$type = 'gaz';
		if ($data_bcnd[$i]["AFFANALB"] == 'CPT')
			$type = 'cpt';
		$i++;
		//print_r(array_values($data_bcnd));
		//echo"<br>";
	}
	return $i;
}

function convert_artcod($artcod)
{
	$str_artcod = "";
	for($i=0;$i< (8 - strlen($artcod));$i++)
		$str_artcod = $str_artcod ."0";
	$str_artcod = $str_artcod .$artcod;
	return substr($str_artcod,0,7)."/".substr($str_artcod,7,1);
}

function build_script_upd_art($data_bcnd,$type,$i)
{
	if($type == "srv")
		return '"javascript:upd_art('.$i.','.$data_bcnd[$i]["ARTCOD"].',-1,'.$data_bcnd[$i]["BCNQDEM"].')"';
	$affect = explode("-", $data_bcnd[$i]["AFF"]);
	if($type == "bus")
		return '"javascript:upd_art('.$i.','.$data_bcnd[$i]["ARTCOD"].','.$affect[1].','.$data_bcnd[$i]["BCNQDEM"].')"';
	if($type == "gaz")
		return '"javascript:upd_art_gaz('.$i.','.$affect[1].','.$data_bcnd[$i]["BCNQDEM"].')"';
	if($type == "gazi")
		return '"javascript:upd_art_gaz('.$i.','.$affect[1].','.$data_bcnd[$i]["BCNQDEM"].')"';
	if($type == "cpt")
		return '"javascript:upd_art('.$i.','.$data_bcnd[$i]["ARTCOD"].',\''.$affect[0].$affect[1].'\','.$data_bcnd[$i]["BCNQDEM"].')"';
}

function total_qte(&$data_bcnd)
{
	$qte = 0;
	if (sizeof($data_bcnd) > 0)
	{
		for($i=0; $i<sizeof($data_bcnd); $i++)
			$qte += $data_bcnd[$i]["BCNQDEM"];	
	}
	return $qte;
}
//Affichage du tableau des d�tails BCN
function aff_tbl_bcnd(&$data_bcnd,$type)
{
	$str_ent = "";
	$str_lig = "";
	$str_fin = "";
	$qte = total_qte($data_bcnd);
	if (sizeof($data_bcnd) > 0)
	{
		$str_ent = '<table border="1" cellpadding="3" cellspacing="0" width="100%">
							<tr>
								<td width="5%">&nbsp;</td>
								<td width="5%">&nbsp;</td>
								<td width="10%"><span class="Libelle"><strong>'.htmlentities("S�quence").'</strong></span></td> 
								<td width="10%" align="center"><span class="Libelle"><strong>Code Article</strong></span></td>
								<td width="30%" align="center"><span class="Libelle"><strong>'.htmlentities("Libell� Article").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>U.D</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Qt�. demand�e").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
							//if (($type == 'gaz') || ($type == 'gazi'))
							//{
								$str_ent = $str_ent.
								'<tr>
									<td width="5%">&nbsp;</td>
									<td width="5%">&nbsp;</td>
									<td width="10%" align="right">&nbsp;</td> 
									<td width="10%" align="right">&nbsp</td> 
									<td width="30%" align="right" colspan="2"><span class="Libelle"><strong><font color="#CC0000">Total des quantit&eacute;s</font></strong></span></td> 
									<td width="10%" align="right"><span class="Libelle"><span class="Libelle"><strong><font color="#CC0000">'.number_format($qte, 2, ",", " ").'</font></strong></span></td>
									<td width="20%" align="left">&nbsp</td>
								</tr>';
							//}
	
		for($i=0; $i<sizeof($data_bcnd); $i++)
		{
			$script = build_script_upd_art($data_bcnd,$type,$i);
			$str_lig = $str_lig.
			'<tr>
				<td width="5%"><img src="./images/modifier.gif" title="Modifier" onClick='.$script.'></td>
				<td width="5%"><img src="./images/supprimer.gif" title="Supprimer" onClick="javascript:ajax_del_art('.$i.',\''.$type.'\')"></td>
				<td width="10%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.convert_artcod($data_bcnd[$i]["ARTCOD"]).'</span></td> 
				<td width="30%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["ARTLIB"]).'</span></td> 
				<td width="10%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["LBARTUD"]).'</span></td>
				<td width="10%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQDEM"], 2, ",", " ").'</span></td>
				<td width="20%" align="left"><span class="Libelle">'.$data_bcnd[$i]["AFF"].'</span></td>
			</tr>';
			
				
		}
		$str_fin = '</table>';
	}
	return $str_ent."\n".$str_lig."\n".$str_fin;
}
// R�cup�ration des donn�es BCND � partir du formulaire de saisie
function recuper_data_bcnd(&$data_bcnd, $i, $dbsgs)
{
	
	if($_GET['bcnqdem'] <= 0)
		return $i;
	$req = "SELECT ARTLIB FROM ART  WHERE ARTCOD = ".$_GET['artcod'];
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
	{
		$data_bcnd[$i]["ARTLIB"]   = $row[0]; 
		$data_bcnd[$i]["ARTCOD"]   = $_GET['artcod'];
		$data_bcnd[$i]["BCNSEQ"]   = $_GET['bcnseq'];
		$data_bcnd[$i]["BCNQDEM"]  = $_GET['bcnqdem'];
		$data_bcnd[$i]["BCNQLIV"]  = 0;
	}
	else
		//$data_bcnd[$i]["ARTLIB"] = ""; 
		return $i;
	$requd = "SELECT  a.UDCOD, b.UDLIB, b.UDTAILLE FROM ART a JOIN UDIST b  ON a.UDCOD = b.UDCOD WHERE a.ARTCOD = ".$_GET['artcod'] ;
	$stmt = $dbsgs->prepare($requd);
	$stmt->execute();
	if($row_ud = $stmt->fetch())
	{
		$data_bcnd[$i]["ARTUD"] = $row_ud[0]; 
		$data_bcnd[$i]["LBARTUD"] = $row_ud[1]." - ". $row_ud[2]; 
	}
	else
	{
		$data_bcnd[$i]["ARTUD"] = 0; 
		$data_bcnd[$i]["LBARTUD"] = "";
		
	}
	if($_GET['type'] == 'srv')
		affect_srv($data_bcnd, $i, $dbsgs);
	else
		if(($_GET['type'] == 'bus') || ($_GET['type'] == 'gaz') || ($_GET['type'] == 'gazi') || ($_GET['type'] == 'ess'))
			affect_bus($data_bcnd, $i, $dbsgs);
		else
		{
			$aff = strtoupper($_GET['nbus']);
			$data_bcnd[$i]["AFF"] = substr($aff,0,3)."-".substr($aff,3,(strlen($aff) - 3)); 
		}
	
	$ref_req = "SELECT REF FROM REFART WHERE ARTCOD = ".$data_bcnd[$i]["ARTCOD"]."  AND CONSTRUCT = 1";
	$stmt = $dbsgs->prepare($ref_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_bcnd[$i]["ARTREF"] = substr($row[0],0,39);
	else
		$data_bcnd[$i]["ARTREF"] = "";
	$i++;
	return $i;
}

// Calcul d'affectation par service
function affect_srv(&$data_bcnd, $i, $dbsgs)
{
	$req = "SELECT  AFFCOD FROM ARTAFF  WHERE ARTCOD = ".$_GET['artcod']." AND AFFTYPE = 1";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_bcnd[$i]["AFF"] = substr($row[0],0,3)."-".$_GET['suticod']; 
	else
		$data_bcnd[$i]["AFF"] = "***"."-".$_GET['suticod']; 	
}

// Calcul d'affectation par BUS
function affect_bus(&$data_bcnd, $i, $dbsgs)
{
	$req = "SELECT AFFCOD FROM ARTAFF  WHERE ARTCOD = ".$_GET['artcod']." AND AFFTYPE = 2";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
	{
		if (isset($_GET['rajout']))
			if((substr($row[0],0,3) == "HLV") && ($_GET['rajout'] == "true"))
				$data_bcnd[$i]["AFF"] = "HLA-".strtoupper($_GET['nbus']);
			else
				$data_bcnd[$i]["AFF"] = substr($row[0],0,3)."-".strtoupper($_GET['nbus']);
		else
			$data_bcnd[$i]["AFF"] = substr($row[0],0,3)."-".strtoupper($_GET['nbus']);
	}
	else
		$data_bcnd[$i]["AFF"] = "***"."-".strtoupper($_GET['nbus']); 
	
}

//Insertion oun mose � jour dans les table BCNEB & BCNDB
function insert_db_bcn($data_bcne, $data_bcnd, $dbsgs,$tyaff)
{
	try 
		{  
  			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$dbsgs->beginTransaction();
                      
			if ($data_bcne["BCNCOD"] == 0 )
				new_bcn($data_bcne, $data_bcnd, $dbsgs,$tyaff);
			else
				upd_bcn($data_bcne, $data_bcnd, $dbsgs,$tyaff);
			$dbsgs->commit();
			return $data_bcne["BCNCOD"];
		}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur d'insertion: " . $e->getMessage();
		return 0;
	}
}

function build_bcncod($dbsgs, $data_bcne, $gazoil)
{
	$clemag = substr($data_bcne["MAGCOD"],2,1);
	$mag1 = substr($data_bcne["MAGCOD"],0,3)."0";
	$mag2 =  substr($data_bcne["MAGCOD"],0,3)."9";
	if ($gazoil == 0)
	{
		$min = $clemag.'0000000';
		$max = $clemag.'8999999';
	}
	if ($gazoil == 1)
	{
		$min = $clemag.'9000000';
		$max = $clemag.'9999999';
	}
	
	$max_bcncod_req = "SELECT MAX(BCNCOD) FROM BCNEB 
					   WHERE BCNEXE = ".$data_bcne["BCNEXE"]." AND MAGCOD BETWEEN  $mag1 AND $mag2 AND BCNCOD BETWEEN $min AND $max";
        
	$stmt = $dbsgs->prepare($max_bcncod_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		if(($row[0] > 0) && ($row[0] < $max))
			return  ($row[0] + 1);
		if($row[0] == 0)
			return $min + 1;
	return 0;
}


function new_bcn(&$data_bcne, $data_bcnd, $dbsgs, $tyaff)
{
	insert_operation($dbsgs, $data_bcne, "a");
	$data_bcne["BCNCOD"] = build_bcncod($dbsgs, $data_bcne, 0);
       
	if($data_bcne["BCNCOD"] > 0) 
	{			
		$new_bcn_req = "INSERT INTO BCNEB VALUES (".$data_bcne["BCNCOD"].", ". $data_bcne["BCNEXE"].", ". $data_bcne["MAGCOD"].", '".$data_bcne["BCNDATE"]."', ".
											    $data_bcne["ETBONCOD"].", '".$data_bcne["JOUCOD"]."', ".$data_bcne["JOUEXE"].", ".$data_bcne["SUTICOD"].", '".
											    $data_bcne["BCNDBLI"]."', '". $data_bcne["BCNDVAL"]."',0)";
                
                echo $new_bcn_req ;
                 
		$dbsgs->exec($new_bcn_req);
		$new_nbm_req = "INSERT INTO NBM VALUES (".$data_bcne["BM"].", ". $data_bcne["MAGCOD"].", ".$data_bcne["BCNEXE"].", ". $data_bcne["BCNCOD"].")";
		echo $new_nbm_req;
                 
		$dbsgs->exec($new_nbm_req);
               
		for($i=0; $i< sizeof($data_bcnd);$i++)
		{
			$data_bcnd[$i]["AFF"] = substr($data_bcnd[$i]["AFF"],0,3). substr($data_bcnd[$i]["AFF"],4,7);
			$new_bcnd_req = "INSERT INTO BCNDB VALUES (".$data_bcne["BCNCOD"].", ". $data_bcne["BCNEXE"].", ". 
														 $data_bcnd[$i]["ARTCOD"].", ".($i+1).", ".$data_bcnd[$i]["BCNQDEM"].", 0, ".
														 $data_bcnd[$i]['ARTUD'].", '".$tyaff."', '".$data_bcnd[$i]['AFF']."', 1, '".
				 										 $data_bcnd[$i]['ARTREF']."',0,'')";
			 echo $new_bcnd_req ;
                        $dbsgs->exec($new_bcnd_req);					   			
		}
                
	}
}

function upd_bcn($data_bcne, $data_bcnd, $dbsgs, $tyaff)
{
	insert_operation($dbsgs, $data_bcne, "m");
	$upd_bcn_req = "UPDATE BCNEB SET  MAGCOD = ".$data_bcne["MAGCOD"].", BCNDATE = '".
												$data_bcne["BCNDATE"]."', JOUCOD = '".$data_bcne["JOUCOD"].
	                                           "', SUTICOD = '".$data_bcne["SUTICOD"].
					"' WHERE BCNCOD = ".$data_bcne["BCNCOD"]." AND BCNEXE = ".$data_bcne["BCNEXE"];							   
	$dbsgs->exec($upd_bcn_req);
	$upd_nbm_req = "UPDATE NBM SET MAGCOD = ".$data_bcne["MAGCOD"].", BM = '".$data_bcne["BM"]."' WHERE BCNCOD = ".$data_bcne["BCNCOD"]." AND BMEXE = ".$data_bcne["BCNEXE"] ;
	$dbsgs->exec($upd_nbm_req);
	$del_bcnd_req = "DELETE FROM BCNDB WHERE BCNCOD = ".$data_bcne["BCNCOD"]." AND BCNEXE = ".$data_bcne["BCNEXE"];
	$dbsgs->exec($del_bcnd_req);
	for($i=0; $i< sizeof($data_bcnd);$i++)
	{
	
		$data_bcnd[$i]['AFF'] = substr($data_bcnd[$i]['AFF'],0,3). substr($data_bcnd[$i]['AFF'],4,7);
		$new_bcnd_req = "INSERT INTO BCNDB VALUES (".$data_bcne["BCNCOD"].", ". $data_bcne["BCNEXE"].", ". 
													 $data_bcnd[$i]["ARTCOD"].", ".($i+1).", ".$data_bcnd[$i]["BCNQDEM"].", 0, ".
													 $data_bcnd[$i]['ARTUD'].", '".$tyaff."', '".$data_bcnd[$i]['AFF']."', 1, '".$data_bcnd[$i]['ARTREF']."',0)";
		$dbsgs->exec($new_bcnd_req);								   			
	}
}

//Suppression BCN
function del_db_bcn($dbsgs, $data_bcne)
{
	try 
		{  
  			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$dbsgs->beginTransaction();
			insert_operation($dbsgs, $data_bcne, "s");
			$del_bcn_req = 'DELETE FROM BCNEB WHERE BCNCOD = '.$data_bcne['BCNCOD'].' AND BCNEXE = '.$data_bcne['BCNEXE'];
			$dbsgs->exec($del_bcn_req);
			$del_nbm_req = 'DELETE FROM NBM WHERE BCNCOD = '.$data_bcne['BCNCOD'].' AND MAGCOD = '.$data_bcne['MAGCOD'].' AND BMEXE = '.$data_bcne['BCNEXE'];
			$dbsgs->exec($del_nbm_req);
			$del_bcnd_req = 'DELETE FROM BCNDB WHERE BCNCOD = '.$data_bcne['BCNCOD'].' AND BCNEXE = '.$data_bcne['BCNEXE'];
			$dbsgs->exec($del_bcnd_req);
			$dbsgs->commit();
		}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur de suppression: " . $e->getMessage();
	}
}

function insert_operation($dbsgs, $data_bcne, $opr)
{
	$opr_req="INSERT INTO OPERAT VALUES ((SELECT (MAX(OPECOD) + 1) FROM OPERAT WHERE OPEEXE = ".$data_bcne["BCNEXE"]."), "."'".date("Ymd")."', 'BCNE', '".
										 $_SESSION["login"]."', '".$opr."' , ".
										 $data_bcne["BCNEXE"].")";
	
	$dbsgs->exec($opr_req);
}

//Affichage du tableau des d�tails BCN pour la livraison
function aff_liv_tbl_bcnd($data_bcnd)
{
	$str_ent = "";
	$str_lig = "";
	$str_fin = "";
	if (sizeof($data_bcnd) > 0)
	{
		$str_ent = '<table border="1" cellpadding="3" cellspacing="0" width="100%">
							<tr>
								<td width="5%"><span class="Libelle"><strong>'.htmlentities("S�quence").'</strong></span></td> 
								<td width="5%" align="center"><span class="Libelle"><strong>Code Article</strong></span></td>
								<td width="30%" align="center"><span class="Libelle"><strong>'.htmlentities("Libell� Article").'</strong></span></td>
								<td width="15%" align="center"><span class="Libelle"><strong>U.D</strong></span></td>
								<td width="5%" align="center"><span class="Libelle"><strong>'.htmlentities("Qt�. demand�e").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>'.htmlentities("Qt�. livr�e").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
	
		for($i=0; $i<sizeof($data_bcnd); $i++)
		{
			$str_lig = $str_lig.
			'<tr>
				<td width="5%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="5%" align="right"><span class="Libelle">'.$data_bcnd[$i]["ARTCOD"].'</span></td> 
				<td width="30%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["ARTLIB"]).'</span></td> 
				<td width="15%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["LBARTUD"]).'</span></td>
				<td width="5%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQDEM"], 2, ".", " ").'
					</span></td>
				<td width="20%" align="right"><input type="text" id ="qteliv_'.$i.'"name ="qteliv_'.$i.'" value ="" maxlength="8" size="10" 
					onBlur="javascript:ajax_valide_qte_liv('.$data_bcnd[$i]["ARTCOD"].','.$data_bcnd[$i]["BCNQDEM"].',this.value,'.$i.');"
					/><span class="Libelle"><div id="msgqte'.$i.'"></div></span>
				</td>
				
				<td width="20%" align="left"><span class="Libelle">'.$data_bcnd[$i]["AFF"].'</span></td>
			</tr>';
		}
		$str_fin = '</table>';
	}
	return $str_ent."\n".$str_lig."\n".$str_fin;
}

function liv_bcn($data_bcne, $data_bcnd, $dbsgs)
{
	try 
	{  
  		$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 		$dbsgs->beginTransaction();
		$upd_bcn_req = "UPDATE BCNEB SET ETBONCOD = 8, BCNDVAL = '".date("Ymd")."' 
		                WHERE BCNCOD = ".$data_bcne["BCNCOD"]." AND BCNEXE = ".$data_bcne["BCNEXE"];
		$dbsgs->exec($upd_bcn_req);
		insert_operation($dbsgs, $data_bcne, "m");
		$i=0;
		while (isset($_POST['qteliv_'.$i]))
		{
			$data_bcnd[$i]["BCNQLIV"] = $_POST['qteliv_'.$i];
			if ($data_bcnd[$i]["BCNQLIV"] > 0)
			{
				if (verif_stk($data_bcne, $data_bcnd, $dbsgs, $i) == 0)
				{
					$dbsgs->rollBack();	
					echo "STOCK INDISPONIBLE AU NIVEAU DE L'ARTICLE ".$data_bcnd[$i]["ARTCOD"];
					break;
				}
				$upd_bcnd_req = "UPDATE BCNDB SET ETBONCOD = 8, BCNQLIV = ".number_format($data_bcnd[$i]["BCNQLIV"], 3, ".", "").
							   " WHERE BCNCOD = ".$data_bcne["BCNCOD"].
							   " AND BCNEXE = ".$data_bcne["BCNEXE"].
							   " AND ARTCOD = ".$data_bcnd[$i]["ARTCOD"].
							   " AND BCNSEQ = ".($i+1);
				
				echo $upd_bcnd_req;
				$dbsgs->exec($upd_bcnd_req);
				$maj_stk_req = "UPDATE STK SET STKACT = STKACT - ".number_format($data_bcnd[$i]["BCNQLIV"], 3, ".", "").", 
				 						       STKSORT  = STKSORT + ". number_format($data_bcnd[$i]["BCNQLIV"], 3, ".", "").
							   "  WHERE ARTCOD = ".$data_bcnd[$i]["ARTCOD"].
							   " AND MAGCOD = ".$data_bcne["MAGCOD"].
							   " AND STKEXE = ".$data_bcne["BCNEXE"];
				$dbsgs->exec($maj_stk_req);
			}
			else
			{
				$dbsgs->rollBack();	
				echo "Quantit&eacute;e livr&eacute;e = 0 -->".$data_bcnd[$i]["ARTCOD"];
				break;
			}
			$i++;
		}
		$dbsgs->commit();
	}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur de requete de livraison : " . $e->getMessage();
	}
}

function verif_stk($data_bcne, $data_bcnd, $dbsgs, $i)
{
	$verif_stk_req = "SELECT STKACT FROM STK WHERE ARTCOD = ".$data_bcnd[$i]["ARTCOD"].
											  " AND MAGCOD = ".$data_bcne["MAGCOD"].
											  " AND STKEXE = ".$data_bcne["BCNEXE"]; 
	echo $verif_stk_req ;
	$stmt = $dbsgs->prepare($verif_stk_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		if ($data_bcnd[$i]["BCNQLIV"] > $row[0])
			return 0;
		else
			return 1;
	return 0;
}

//Insertion oun mose � jour dans les table BCNEB & BCNDB
function insert_db_bcn_gazoil(&$data_bcne, $data_bcnd, $dbsgs,$tyaff)
{
	try 
		{  
  			$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$dbsgs->beginTransaction();
			if ($data_bcne["BCNCOD"] == 0 )
				new_bcn_gazoil($data_bcne, $data_bcnd, $dbsgs,$tyaff);
			$dbsgs->commit();
			return $data_bcne["BCNCOD"];
		}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur d'insertion: " . $e->getMessage();
		return 0;
	}
}

function new_bcn_gazoil(&$data_bcne, $data_bcnd, $dbsgs, $tyaff)
{    
	$data_bcne["ETBONCOD"] = 8;
	insert_operation($dbsgs, $data_bcne, "a");
	$data_bcne["BCNCOD"] = build_bcncod($dbsgs, $data_bcne, 1);
	if ($data_bcne["BCNCOD"] > 0)
	{
	
		$new_bcn_req = "INSERT INTO BCNEB VALUES (".$data_bcne["BCNCOD"].", ". 
													$data_bcne["BCNEXE"].", ". 
													$data_bcne["MAGCOD"].", '".
													$data_bcne["BCNDATE"]."', ".
													$data_bcne["ETBONCOD"].", '".
													$data_bcne["JOUCOD"]."', ".
													$data_bcne["JOUEXE"].", ".
													$data_bcne["SUTICOD"].", '".
													$data_bcne["BCNDBLI"]."', '". 
													$data_bcne["BCNDATE"]."')";
		$dbsgs->exec($new_bcn_req);
		echo $new_bcn_req."<br>";
		$new_nbm_req = "INSERT INTO NBM VALUES (".$data_bcne["BM"].", ". $data_bcne["MAGCOD"].", ".$data_bcne["BCNEXE"].", ". $data_bcne["BCNCOD"].")";
		echo $new_nbm_req."<br>";
		$dbsgs->exec($new_nbm_req);
		for($i=0; $i< sizeof($data_bcnd);$i++)
		{
			if (verif_stk($data_bcne, $data_bcnd, $dbsgs, $i) == 0)
			{
				$dbsgs->rollBack();	
				echo "STOCK INDISPONIBLE AU NIVEAU DE L'ARTICLE ".$data_bcnd[$i]["ARTCOD"];
			}
			$data_bcnd[$i]["AFF"] = substr($data_bcnd[$i]["AFF"],0,3). substr($data_bcnd[$i]["AFF"],4,7);
			$new_bcnd_req = "INSERT INTO BCNDB VALUES (".$data_bcne["BCNCOD"].", ". 
														 $data_bcne["BCNEXE"].", ". 
														 $data_bcnd[$i]["ARTCOD"].", ".
														 ($i+1).", ".
														 number_format($data_bcnd[$i]["BCNQDEM"], 3, ".", "").", ". 
														  number_format($data_bcnd[$i]["BCNQDEM"], 3, ".", "").", ".
														 $data_bcnd[$i]['ARTUD'].", '".
														 $tyaff."', '".
														 $data_bcnd[$i]['AFF']."', 8, '".
														 $data_bcnd[$i]['ARTREF']."',0)";
			echo $new_bcnd_req."<br>";
			$dbsgs->exec($new_bcnd_req);
			$maj_stk_req = "UPDATE STK SET STKACT = STKACT - ". number_format($data_bcnd[$i]["BCNQDEM"], 3, ".", "").", 
										   STKSORT  = STKSORT + ". number_format($data_bcnd[$i]["BCNQDEM"], 3, ".", "").
							" WHERE ARTCOD = ".$data_bcnd[$i]["ARTCOD"].
							" AND MAGCOD = ".$data_bcne["MAGCOD"].
							" AND STKEXE = ".$data_bcne["BCNEXE"];
					
			echo $maj_stk_req."<br>";
			$dbsgs->exec($maj_stk_req);	
		}							   			

	}
}

function annul_liv_bcn($data_bcne, $data_bcnd, $dbsgs)
{
	try 
	{  
  		$dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 		$dbsgs->beginTransaction();
		$upd_bcn_req = "UPDATE BCNEB SET ETBONCOD = 1, BCNDVAL = '0' 
		                WHERE BCNCOD = ".$data_bcne["BCNCOD"]." AND BCNEXE = ".$data_bcne["BCNEXE"];
		$dbsgs->exec($upd_bcn_req);
		insert_operation($dbsgs, $data_bcne, "m");
		$i=0;
		for( $i=0; $i < sizeof($data_bcnd); $i++)
		{
			   $upd_bcnd_req = "UPDATE BCNDB SET ETBONCOD = 1, BCNQLIV = 0 WHERE BCNCOD = ".$data_bcne["BCNCOD"].
							   " AND BCNEXE = ".$data_bcne["BCNEXE"].
							   " AND ARTCOD = ".$data_bcnd[$i]["ARTCOD"].
							   " AND BCNSEQ = ".($i+1);
				
				$dbsgs->exec($upd_bcnd_req);
				$maj_stk_req = "UPDATE STK SET STKACT = STKACT + ".number_format($data_bcnd[$i]["BCNQLIV"], 3, ".", "").", 
				 						       STKSORT  = STKSORT - ". number_format($data_bcnd[$i]["BCNQLIV"], 3, ".", "").
							   "  WHERE ARTCOD = ".$data_bcnd[$i]["ARTCOD"].
							   " AND MAGCOD = ".$data_bcne["MAGCOD"].
							   " AND STKEXE = ".$data_bcne["BCNEXE"];
				$dbsgs->exec($maj_stk_req);
		}
		$dbsgs->commit();
	}
	catch (Exception $e) 
	{
  		$dbsgs->rollBack();
  		echo "Erreur de requete d'annulation de livraison : " . $e->getMessage();
	}
}
//Affichage du tableau des d�tails Bon de retour
function aff_liv_tbl_brd($data_bcnd)
{
	$str_ent = "";
	$str_lig = "";
	$str_fin = "";
	if (sizeof($data_bcnd) > 0)
	{
		$str_ent = '<table border="1" cellpadding="3" cellspacing="0" width="100%">
							<tr>
								<td width="5%"><span class="Libelle"><strong>'.htmlentities("S�quence").'</strong></span></td> 
								<td width="5%" align="center"><span class="Libelle"><strong>Code Article</strong></span></td>
								<td width="30%" align="center"><span class="Libelle"><strong>'.htmlentities("Libell� Article").'</strong></span></td>
								<td width="15%" align="center"><span class="Libelle"><strong>U.D</strong></span></td>
								<td width="5%" align="center"><span class="Libelle"><strong>'.htmlentities("Qt�. livr�e").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>'.htmlentities("Qt�. retourn�e").'</strong></span></td>
						        <td width="20%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
	
		for($i=0; $i<sizeof($data_bcnd); $i++)
		{
			$str_lig = $str_lig.
			'<tr>
				<td width="5%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="5%" align="right"><span class="Libelle">'.$data_bcnd[$i]["ARTCOD"].'</span></td> 
				<td width="30%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["ARTLIB"]).'</span></td> 
				<td width="15%" align="left"><span class="Libelle">'.htmlentities($data_bcnd[$i]["LBARTUD"]).'</span></td>
				<td width="5%" align="right"><span class="Libelle">'.number_format($data_bcnd[$i]["BCNQLIV"], 2, ".", " ").'
					</span></td>
				<td width="20%" align="right"><input type="text" id ="qteret_'.$i.'"name ="qteret_'.$i.'" value ="" maxlength="8" size="10" 
					onBlur="javascript:valide_qte_ret('.$data_bcnd[$i]["ARTCOD"].','.$data_bcnd[$i]["BCNQLIV"].',this.value,'.$i.');"
					/><span class="Libelle"><div id="msgqte_'.$i.'"></div></span>
				</td>
				
				<td width="20%" align="left"><span class="Libelle">'.$data_bcnd[$i]["AFF"].'</span></td>
			</tr>';
		}
		$str_fin = '</table>';
	}
	return $str_ent."\n".$str_lig."\n".$str_fin;
}
?>