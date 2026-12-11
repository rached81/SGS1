<?php
//verfication de cl�ture d'exercice
function exe_closed($exe)
{
	
	$exeDao = new ExerciceDao();
	$objExe = $exeDao->findById($exe);
	if($objExe->execlo == 3)
		return false;
	return true;
}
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

//R�cup�ration de l'environnement de l'utilisateur
function envusr($dbsgs, &$srv, &$prof, &$mag)
        
{
    if($_SESSION['login']=="bmo19208tb"){
        $magnum = "1";
    }else{
         $magnum = "1";
        
    }
	$requtil="SELECT A.SUTICOD, A.PROFCOD, B.MAGCOD FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = $magnum";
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
			case 87 : 
				$mag = 4625;
                            case 81 : 
				$mag = 4680;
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
?>