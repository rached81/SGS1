<?php
session_start();
include("fct_bcn_bus.php");
$script = '<script type="text/javascript" charset="utf-8"> resultat = confirm("Voulez-vous bien imprimer cette demande de BCN ?");
				if(resultat == 1)';
function save_bcn_svc($script,$data_bcne,$data_bcnd,$dbsgs)
{
	//Creation ou Modification BCN
	if ($_GET['srv'] == 1 ) 
	{
             
		recuper_data_bcne($data_bcne);
		$bcncod = insert_db_bcn($data_bcne, $data_bcnd, $dbsgs,"SVC");
		echo $script.'  
					window.open("../print_bcn_bus.php?bcncod='.$bcncod.'");
					window.location = "../dem_bcn_bus_srv.php";
	
		</script>';
	}
	
	//Suppression BCN
	if ($_GET['srv'] == 2 )
	{
		recuper_data_bcne($data_bcne);
		del_db_bcn($dbsgs,$data_bcne);
		header('Location: ../dem_bcn_bus.php');
	}
	
	//Livraison BCN
	if ($_GET['srv'] == 3 )
	{
		liv_bcn($data_bcne, $data_bcnd, $dbsgs);
		echo $script.'window.open("../print_bcn_bus_v.php?bcncod='.$data_bcne["BCNCOD"].'");
					window.location = "../liv_bcn_bus.php";
	
		</script>';
	}
}

function save_bcn_prc($script,$data_bcne,$data_bcnd,$dbsgs)
{
	//Creation ou Modification BCN
	if ($_GET['bus'] == 1 )
	{
		recuper_data_bcne($data_bcne);
		$bcncod = insert_db_bcn($data_bcne, $data_bcnd, $dbsgs,"BUS");
		echo $script.'  
					window.open("../print_bcn_bus.php?bcncod='.$bcncod.'");
					window.location = "../dem_bcn_bus_prc.php";
	
		</script>';
	}
	
	//Suppression BCN
	if ($_GET['bus'] == 2 )
	{
		recuper_data_bcne($data_bcne);
		del_db_bcn($dbsgs,$data_bcne);
		header('Location: ../dem_bcn_bus.php');
	}
	
	//Livraison BCN
	if ($_GET['bus'] == 3 )
	{
		liv_bcn($data_bcne, $data_bcnd, $dbsgs);
		echo $script.'
					window.open("../print_bcn_bus_v.php?bcncod='.$data_bcne["BCNCOD"].'");
					window.location = "../liv_bcn_bus.php";
	
		</script>';
	}
	
}

function save_bcn_cpt($script,$data_bcne,$data_bcnd,$dbsgs)
{
	//Creation ou Modification BCN
	if ($_GET['cpt'] == 1 )
	{
		recuper_data_bcne($data_bcne);
		$bcncod = insert_db_bcn($data_bcne, $data_bcnd, $dbsgs,"CPT");
		echo $script.'  
					window.open("../print_bcn_bus.php?bcncod='.$bcncod.'");
					window.location = "../dem_bcn_bus_cpt.php";
	
		</script>';
	}
	
	//Suppression BCN
	if ($_GET['cpt'] == 2 )
	{
		recuper_data_bcne($data_bcne);
		del_db_bcn($dbsgs,$data_bcne);
		header('Location: ../dem_bcn_bus.php');
	}
	
	//Livraison BCN
	if ($_GET['cpt'] == 3 )
	{
		liv_bcn($data_bcne, $data_bcnd, $dbsgs);
		echo $script.'  
					window.open("../print_bcn_bus_v.php?bcncod='.$data_bcne["BCNCOD"].'");
					window.location = "../liv_bcn_bus.php";
	
		</script>';
	}
	
}

function save_bcn_gazoil($script,$data_bcne,$data_bcnd,$dbsgs)
{
	recuper_data_bcne($data_bcne);
	//Creation ou Modification BCN valider (cas Carburant &Lubrifiant)
	if ($_GET['gaz'] == 1 )
	{
		insert_db_bcn_gazoil($data_bcne, $data_bcnd, $dbsgs,"BUS");
		echo $script.'  
					window.open("../print_bcn_bus_v.php?bcncod='.$data_bcne["BCNCOD"].'");
					window.location = "../bcn_bus_gazoil.php";
	
		</script>';
	}
	//Cas de consommation essence
	if ($_GET['gaz'] == 2 )
	{
		insert_db_bcn_gazoil($data_bcne, $data_bcnd, $dbsgs,"BUS");
		echo $script.'  
					window.open("../print_bcn_bus_v.php?bcncod='.$data_bcne["BCNCOD"].'");
					window.location = "../valider_bcn_bus_essence.php";
	
		</script>';
	}
}

//annulation de consommation
function annul_bcn($data_bcne,$data_bcnd,$dbsgs)
{
	annul_liv_bcn($data_bcne, $data_bcnd, $dbsgs);
	header('Location: ../dem_bcn_bus.php');
}

$data_bcne = $_SESSION['data_bcne'];
$data_bcnd = $_SESSION['data_bcnd'];

//print_r($data_bcne);
$dbsgs = new PDO('odbc:ODBCSGS', 'ABO17278', 'ABO');
if (isset($_GET['srv']))
	save_bcn_svc($script,$data_bcne,$data_bcnd,$dbsgs);
if(isset($_GET['bus']))
	save_bcn_prc($script,$data_bcne,$data_bcnd,$dbsgs);
if(isset($_GET['cpt']))
	save_bcn_cpt($script,$data_bcne,$data_bcnd,$dbsgs);
if(isset($_GET['gaz']))
	save_bcn_gazoil($script,$data_bcne,$data_bcnd,$dbsgs);
if(isset($_GET['annul']))
	annul_bcn($data_bcne,$data_bcnd,$dbsgs);
exit();
?>