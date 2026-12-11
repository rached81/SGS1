<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Document sans titre</title>
<link rel="shortcut icon" href="icon/logo.ico" />
</head>

<body>
<?php //	Formatage des montants 123 456 789.012
function Montant($m)
	{
	if(strpos($m,"."))
		{
		$nbr_apres = strlen(substr($m,strpos($m,".")+1,strlen($m)-strpos($m,"."))); //	Nbr de chiffres apres la virgule 
		$avant = substr($m,0,strpos($m,"."));
		$m1 = "";		
		while(strlen($avant)>0)
			{	
			if(strlen($avant)>=3)
				{
				$trio = substr($avant,strlen($avant)-3,3);
				$m1 = $trio." ".$m1;
				$avant = substr($avant,0,strlen($avant)-3);
				}
			else
				{
				$m1 = $avant." ".$m1;
				$avant = "";
				}			 					
			}				

		if($nbr_apres==1)
			{echo $m1.".".substr($m,strpos($m,".")+1,strlen($m)-strpos($m,"."))."00";}
		elseif($nbr_apres==2)	
			{echo $m1.".".substr($m,strpos($m,".")+1,strlen($m)-strpos($m,"."))."0";}
		else	
			{echo $m1.".".substr($m,strpos($m,".")+1,strlen($m)-strpos($m,"."));}
		}
	else
		{
		$m1 = "";		
		while(strlen($m)>0)
			{
			if(strlen($m)>=3)
				{
				$trio = substr($m,strlen($m)-3,3);
				$m1 = $trio." ".$m1;
				$m = substr($m,0,strlen($m)-3);
				}
			else
				{
				$m1 = $m." ".$m1;
				$m = "";
				}										
			}
		echo $m1.".000";
		}	
	}

function Montant2($data)
	{
	while(strpos($data," "))
		{
		$data = substr($data,0,strpos($data," ")).substr($data,strpos($data," ")+1,strlen($data)-strpos($data," ")+1);	
		}	
	//$data = str_replace(",",".",$data);	
	return $data;	
	}

//	Graphique : histogramme
function Histogramme($valeur,$i,$imgvote,$service)
	{		
	// 	Les positions
	$y1 = 20;
	$x2 = 20 + 20 * $i;
	$y2 = 20 + doubleval($valeur)*10; 
	$x1 = 20 + 20 * $i;
	
	$blanc = ImageColorAllocate($imgvote, 255, 255, 255);
	$noir = ImageColorAllocate($imgvote, 0, 0, 0);

	// 	La couleur				
	$coul = ImageColorAllocate($imgvote, 80 , 100, 130);

	// 	L'intitule
	ImageString($imgvote, 2, "Calibri", $y2 - 5, $service, $noir);

	//  Le trait epaisseur de 5
	for ($j = 0 ; $j < 5 ; $j++)
		ImageLine($imgvote, $x1, $y1 + $j, $x2, $y2 + $j, $coul);

	// 	Le resultat chiffre et pourcentage			
	$chaineResultat = doubleval($valeur);
	ImageString($imgvote, 1, $x2 + 5, $y2, $chaineResultat, $noir);	
	
	return $imgvote;
	}	
	
//	Histogramme superpos&eacute;
function Histogramme2($valeur1,$valeur2,$valeur3,$i,$imgvote,$service)
	{		
	// 	Le position
	$x1  = 180;
	$y1  = 10 + 20 * $i;
	$y12 = 17 + 20* $i;	
	$y13 = 23 + 20* $i;	
	$y14 = 30 + 20* $i;	
	$x2  = 180 + doubleval($valeur1)*5; 
	$x22 = 180 + doubleval($valeur3)*5; 
	$x23 = 180 + doubleval($valeur2)*5;
	$x24 = 0;
	$y2  = 10 + 20 * $i;	
	$y22 = 17 + 20 * $i;
	$y23 = 23 + 20 * $i;
	$y24 = 30 + 20 * $i;
	
	$blanc = ImageColorAllocate($imgvote, 255, 255, 255);
	$noir = ImageColorAllocate($imgvote, 0, 0, 0);

	// 	La couleur				
	$coul = ImageColorAllocate($imgvote, 0 , 75, 148);
	$coul2 = ImageColorAllocate($imgvote, 146 , 170, 204);
	$coul3 = ImageColorAllocate($imgvote, 217 , 228, 240);

	// 	L'intitule
	ImageString($imgvote, 2, "Calibri", $y2+($i*15), $service, $noir);

	//  Le trait epaisseur de 5
	for ($j = 0 ; $j < 7 ; $j++)
		ImageLine($imgvote, $x1, $y1 + $j +($i*15), $x2, $y2 + $j +($i*15), $coul);
	for ($j = 0 ; $j < 7 ; $j++)
		ImageLine($imgvote, $x1, $y12 + $j +($i*15), $x22, $y22 + $j +($i*15), $coul2);
	for ($j = 0 ; $j < 7 ; $j++)
		ImageLine($imgvote, $x1, $y13 + $j +($i*15), $x23, $y23 + $j +($i*15), $coul3);	
	//for ($j = 0 ; $j < 10 ; $j++)
		//ImageLine($imgvote, $x1, $y14 + $j, $x24, $y24 + $j, $noir);		

	// 	Le resultat chiffre et pourcentage			
	$chaineResultat = doubleval($valeur1);
	$chaineResultat2 = doubleval($valeur2);
	$chaineResultat3 = doubleval($valeur3);
	
	ImageString($imgvote, 1, 130, $y2-2+($i*15) , " MAX", $noir);	
	ImageString($imgvote, 1, 130, $y2+6+($i*15) , " MOYENNE", $noir);
	ImageString($imgvote, 1, 130, $y2+14+($i*15) , " MIN", $noir);
	
	ImageString($imgvote, 1, $x2 + 5, $y2-2+($i*15) , $chaineResultat." jours", $noir);	
	ImageString($imgvote, 1, $x22 + 5, $y2+6+($i*15) , $chaineResultat3." jours", $noir);
	ImageString($imgvote, 1, $x23 + 5, $y2+14+($i*15) , $chaineResultat2." jours", $noir);
		
	
	return $imgvote;
	}	
function Formatage($date) // aaaammjj
	{
	$a = substr($date,0,4);
	$m = substr($date,4,2);
	$j = substr($date,6,2);
	echo $j.'-'.$m.'-'.$a;	
	}	
function Formatage_str($date) // aaaammjj
	{
	$a = substr($date,0,4);
	$m = substr($date,4,2);
	$j = substr($date,6,2);
	$date = $j.'-'.$m.'-'.$a;	
	return $date;
	}		
function Deformatage($date) // jj/mm/aaaa
	{
	$a = substr($date,6,4);
	$m = substr($date,3,2);
	$j = substr($date,0,2);
	return $a.$m.$j;	
	}				

function Numero_facture($num) //	0000000001 --> 1
	{
	while(substr($num,0,1)=="0")
		{
		$num = substr($num,1,strlen($num)-1);
		}
	echo $num;	
	}			
function Numero_facture2($num)	//	1	-->	 000000001
	{
	$nbr = 10-strlen($num);
	for($i=1;$i<=$nbr;$i++)
		{
		$num = "0".$num;	
		}
	return $num;
	}
function Numero_facture8($num)	//	1	-->	 00000001
	{
	$nbr = 8-strlen($num);
	for($i=1;$i<=$nbr;$i++)
		{
		$num = "0".$num;	
		}
	return $num;
	}	
function Numero_facture3($num) //	0000000001 --> 1
	{
	while(substr($num,0,1)=="0")
		{
		$num = substr($num,1,strlen($num)-1);
		}
	return $num;	
	}	
?>
</body>
</html>
