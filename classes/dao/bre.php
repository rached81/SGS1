<?php
require_once("dao.php");
class Bre
{
	private $brcod;
	private $brexe;
	private $brdate;
	
	//Constructeur
	public function __construct($brcod,$brexe,$brdate)
	{
		$this->brcod = $brcod;
		$this->brexe = $brexe;
		$this->brdate = $brdate;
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
class BreDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM BRE";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$bres[$i] = new Bre($row[0],$row[1],$row[2]);
			$i++;
  		}
		return $bres;
	}
	
	public function findById($brcod,$brexe)
	{
		$sql =  "SELECT * FROM BRE WHERE BRCOD = $brcod AND BREXE = $brexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Bre($row[0],$row[1],$row[2]);
		}
		return new Bre(0,0,0);
	}
	
	public function comptage($brcod, $brexe)
	{
		$sql =  "SELECT COUNT(*) FROM BRE WHERE BRCOD = $brcod AND BREXE = $brexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($bre)
	{
		$sql = "INSERT INTO BRE VALUES($bre->brcod, $bre->brexe, $bre->brdate)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($bre)
	{
		$sql = "UPDATE BRE SET BRDATE = $bre->brdate WHERE BRCOD = $bre->brcod AND BREXE = $bre->brexe";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($bre)
	{
	 if($this->comptage($bre->brcod,$bre->brexe) == 0) $this->insert($bre);
     else $this->update($bre);
	}
	
	
}
?>