<?php
require_once("dao.php");
class Exercice
{
	private $execod; //EXECOD
	private $exedcr; //EXEDCR
	private $execlo; //EXECLO
	private $opecod; //OPECOD
	private $opeexe; //OPEEXE
	
	//Constructeur
	public function __construct($execod,$exedcr,$execlo,$opecod,$opeexe)
	{
		$this->execod = $execod;
		$this->exedcr = $exedcr;
		$this->execlo = $execlo;
		$this->opecod = $opecod;
		$this->opeexe = $opeexe;
	}
	public function __set($attr,$val)
	{
		$this->$attr =  $val;
	}
	
	public function __get($attr)
	{
		return $this->$attr;
	}
}
class ExerciceDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM EXERCICE";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$exercices[$i] = new Exercice($row[0],$row[1],$row[2],$row[3],$row[4]);
			$i++;
  		}
		return $exercices;
	}
	
	public function findById($execod)
	{
		$sql =  "SELECT * FROM EXERCICE WHERE EXECOD = $execod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
        	return new Exercice($row[0],$row[1],$row[2],$row[3],$row[4]);
		return new Exercice(0,"",0,0,0);
	}
	
	public function findByCond($argskey,$argsval)
	{
		$sql =  "SELECT * FROM EXERCICE WHERE 1 = 1 ";
		for($i=0;$i< count($argskey); $i++)
				$sql = $sql." AND ".$argskey[$i]." = ".$argsval[$i];
		$i=0;
		foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$exercices[$i] = new Exercice($row[0],$row[1],$row[2],$row[3],$row[4]);
			$i++;
  		}
		return $exercices;
	}
	
	public function comptage($execod)
	{
		$sql =  "SELECT COUNT(*) FROM EXERCICE WHERE EXECOD = $execod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($exercice)
	{
		$sql = "INSERT INTO EXERCICE VALUES($exercice->execod, $exercice->exedcr, 
											$exercice->execlo, $exercice->opecod, 
											$exercice->opeexe)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($exercice)
	{
		$sql = "UPDATE EXERCICE SET EXEDCR = $exercice->exedcr, EXECLO = $exercice->execlo
				WHERE EXECOD = $exercice->execod";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($exercice)
	{
	 if($this->comptage($exercice->execod) == 0) $this->insert($exercice);
     else $this->update($exercice);
	}
}
?>