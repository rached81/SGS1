<?php
//Suppression des elements null dans un tableau 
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

//Récupération de l'environnement de l'utilisateur
function envusr($dbsgs, &$srv, &$prof, &$mag)
{
	$requtil="SELECT A.SUTICOD, A.PROFCOD, B.MAGCOD FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
	$stmt = $dbsgs->prepare($requtil);
	$stmt->execute();
	if($row_util = $stmt->fetch()) 
	{
		$srv  = $row_util[0];
		$prof = $row_util[1];
		$mag  = $row_util[2];
	}
	else
	{
		$srv  = 0;
		$prof = 0;
		$mag  = 4610;
	}
	if(($prof >= 25) && ($prof <= 34))
	{
		switch($prof)
		{
			case 25 : 
				$mag = 4610;
				break;
			case 26 : 
				$mag = 1;
				break;
			case 27 : 
				$mag = 2;
				break;
			case 28: 
				$mag = 4620;
				break;
			case 29 : 
				$mag = 4630;
				break;
			case 30 : 
				$mag = 4640;
				break;
			case 31 : 
				$mag = 4650;
				break;
			case 32: 
				$mag = 4660;
				break;
			case 33 : 
				$mag = 4670;
				break;
			case 34 : 
				$mag = 4680;
		}
	}
}

// Récupération des données BCNE à partir du formulaire de saisie
function recuper_data_bcn(&$data_bcn,$i,$art,$dbqry)
{
	$data_bcn[$i]["BCNCOD"]  = 0;
	$data_bcn[$i]["BCNEXE"]  = $_SESSION["exe"];
	$data_bcn[$i]["JOUCOD"]  = "CONS-".$_SESSION["exe"];
	$data_bcn[$i]["JOUEXE"]  = $_SESSION["exe"];
	$data_bcn[$i]["BCNDATE"] = substr($_REQUEST["bcndate"],6,4).substr($_REQUEST["bcndate"],3,2).substr($_REQUEST["bcndate"],0,2);
	$data_bcn[$i]["MAGCOD"]  = $_REQUEST["magcod"];
	$data_bcn[$i]["SUTICOD"] = $_REQUEST["suticod"];
	$data_bcn[$i]["BM"]      = $_REQUEST["nbm"];
	$data_bcn[$i]["ARTCOD"]  = $art;
	$data_bcn[$i]["BCNSEQ"]  = $_REQUEST["bcnseq"];
	$data_bcn[$i]["BCNQDEM"] = $_REQUEST["bcnqdem"];
	$data_bcn[$i]["BCNQLIV"] = 0;
	$data_bcn[$i]["IMM"]     = $_REQUEST["imm"];
	/*$req = "SELECT  AFFCOD FROM ARTAFF  WHERE ARTCOD = ".$_GET['artcod']." AND AFFTYPE = 1";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$data_bcnd[$i]["AFF"] = substr($row[0],0,3)."-".$_GET['suticod']; 
	else
		$data_bcnd[$i]["AFF"] = "***"."-".$_GET['suticod']; 		
	$data_bcn[$i]["AFF"]     = $_REQUEST["aff"]."-".get_num_voi($_REQUEST["imm"],$data_bcn[$i]["SRVAFFECT"],$dbqry);*/
	$data_bcn[$i]["AFF"]     = "PPP-".get_num_voi($_REQUEST["imm"],$data_bcn[$i]["SRVAFFECT"],$dbqry);
	$i++;
	$_SESSION["data_bcn"] = $data_bcn;
	return $i;
}

function recuper_data_bcn_commun(&$aff,&$ref,&$ud,$dbsgs,$art)
{
	$req = "SELECT AFFCOD FROM ARTAFF  WHERE ARTCOD = $art AND AFFTYPE = 2";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch())
		$aff = substr($row[0],0,3);
	
	$requd = "SELECT UDCOD FROM ART WHERE ARTCOD = $art";
	$stmt = $dbsgs->prepare($requd);
	$stmt->execute();
	if($row = $stmt->fetch())
		$ud = $row[0];
	$ref_req = "SELECT REF FROM REFART WHERE ARTCOD = $art AND CONSTRUCT = 1";
	$stmt = $dbsgs->prepare($ref_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$ref = substr($row[0],0,39);
}

function get_num_voi($imm,&$srv,$dbqry)
{
	$srv = "0000";
	$req = "SELECT PRCBUS, PRCSVCE 
	        FROM PRCTM 
			WHERE PRCNOUVIMT = ".substr($imm,3,8)." 
			AND PRCCODNIMT = 15 
			AND PRCETAT IN(1, 4, 8)";
	$stmt = $dbqry->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$srv = $row[1];
		return $row[0];
	}
	return "***";
}

//total quantité essence des bm
function total_qte($data_bcn)
{
	$qte = 0;
	if (sizeof($data_bcn) > 0)
	{
		for($i=0; $i<sizeof($data_bcn); $i++)
			$qte += $data_bcn[$i]["BCNQDEM"];	
	}
	return $qte;
}

//Affichage de la liste des BM Essence
function aff_tbl_bcn($data_bcn)
{
	$str_ent = "";
	$str_lig = "";
	$str_fin = "";
	$qte = total_qte($data_bcn);
	if (sizeof($data_bcn) > 0)
	{
		$str_ent = '<table border="1" cellpadding="3" cellspacing="0" width="100%">
							<tr>
								<td width="5%">&nbsp;</td>
								<td width="5%">&nbsp;</td>
								<td width="10%"><span class="Libelle"><strong>'.htmlentities("Séquence").'</strong></span></td> 
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("N°BM").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>'.htmlentities("immatriculation").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>'.htmlentities("Qté. demandée").'</strong></span></td>
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("Service d'affectation").'</strong></span></td>
								
								<td width="20%" align="center"><span class="Libelle"><strong>Affectation</strong></span></td>
							</tr>';
								$str_ent = $str_ent.
								'<tr>
									<td width="5%">&nbsp;</td>
									<td width="5%">&nbsp;</td>
									<td width="10%" align="right">&nbsp;</td> 
									<td width="10%" align="right">&nbsp</td> 
									<td width="40%" align="right" colspan="2">
										<span class="Libelle"><strong><font color="#CC0000">
											Total des quantit&eacute;s</font></strong>
										</span>
									</td> 
									<td width="10%" align="right"><span class="Libelle"><span class="Libelle"><strong><font color="#CC0000">'.number_format($qte, 2, ",", " ").'</font></strong></span></td>
									<td width="20%" align="left">&nbsp</td>
								</tr>';
	
		for($i=0; $i<sizeof($data_bcn); $i++)
		{
			$script = '"javascript:upd_bm('.($i+1).','.$data_bcn[$i]['BM'].', \''.$data_bcn[$i]['IMM'].'\', '.$data_bcn[$i]['BCNQDEM'].');"';
			$str_lig = $str_lig.
			'<tr>
				<td width="5%"><img src="./images/modifier.gif" title="Modifier" onClick='.$script.'></td>
				<td width="5%"><img src="./images/supprimer.gif" title="Supprimer" 
					onClick="javascript:ajax_del_art('.$i.')"></td>
				<td width="10%" align="right"><span class="Libelle">'.($i+1).'</span></td> 
				<td width="10%" align="right"><span class="Libelle">'.$data_bcn[$i]["BM"].'</span></td> 
				<td width="20%" align="right"><span class="Libelle">'.$data_bcn[$i]["IMM"].'</span></td> 
				<td width="20%" align="right"><span class="Libelle">'.number_format($data_bcn[$i]["BCNQDEM"], 2, ",", " ").'</span></td>
				<td width="10%" align="left"><span class="Libelle">'.$data_bcn[$i]["SRVAFFECT"].'</span></td> 
				<td width="20%" align="left"><span class="Libelle">'.$data_bcn[$i]["AFF"].'</span></td>
			</tr>';
			
				
		}
		$str_fin = '</table>';
	}
	return $str_ent."\n".$str_lig."\n".$str_fin;
}
?>