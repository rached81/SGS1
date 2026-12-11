<?php
require_once("fct_commun.php");
// R�cup�ration des donn�es BCNE � partir du formulaire de saisie
function recuper_data_bcn(&$data_bcn,$i,$art,$dbqry,$dbsgs)
{
	recuper_data_bcn_commun(&$aff,&$ref,&$ud,$dbsgs,$art);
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
	$data_bcn[$i]["AFF"]     = $aff."-".get_num_voi($_REQUEST["imm"],$data_bcn[$i]["SRVAFFECT"],$dbqry);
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
	else
		$aff = "***";
	$requd = "SELECT UDCOD FROM ART WHERE ARTCOD = $art";
	$stmt = $dbsgs->prepare($requd);
	$stmt->execute();
	if($row = $stmt->fetch())
		$ud = $row[0];
	else
		$ud = 0;
	$ref_req = "SELECT REF FROM REFART WHERE ARTCOD = $art AND CONSTRUCT = 1";
	$stmt = $dbsgs->prepare($ref_req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$ref = substr($row[0],0,39);
	else
		$ref = "";
}

function get_num_voi($imm,&$srv,$dbqry)
{
	$srv = "0000";
	$req = "SELECT PRCBUS, PRCSVCE 
	        FROM PRCFIC.PRC 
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

//total quantit� essence des bm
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
								<td width="10%"><span class="Libelle"><strong>'.htmlentities("S�quence").'</strong></span></td> 
								<td width="10%" align="center"><span class="Libelle"><strong>'.htmlentities("N�BM").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>'.htmlentities("immatriculation").'</strong></span></td>
								<td width="20%" align="center"><span class="Libelle"><strong>'.htmlentities("Qt�. demand�e").'</strong></span></td>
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