<?php
die();
require_once("dao.php");
class Brd
{
	private $brcod;
	private $brexe;
	private $brseq;
	private $artcod;
	private $qteret;
	
	//Constructeur
	public function __construct($brcod,$brexe,$brseq,$artcod,$qteret)
	{
		$this->brcod = $brcod;
		$this->brexe = $brexe;
		$this->brseq = $brseq;
		$this->artcod = $artcod;
		$this->qteret = $qteret;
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
class BrdDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM BRD";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$brds[$i] = new Brd($row[0],$row[1],$row[2],$row[3],$row[4]);
			$i++;
  		}
		return $brds;
	}
	
	public function findById($brcod,$brexe,$brseq)
	{
		$sql =  "SELECT * FROM BRD WHERE BRCOD = $brcod AND BREXE = $brexe AND BRSEQ = $brseq";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Brd($row[0],$row[1],$row[2],$row[3],$row[4]);
		}
		return new Brd(0,0,0,0,0);
	}
	
	public function findByCond($argskey,$argsval)
	{
		$sql =  "SELECT * FROM BRD WHERE 1 = 1 ";
		for($i=0;$i< count($argskey); $i++)
				$sql = $sql." AND ".$argskey[$i]." = ".$argsval[$i];
		$i=0;
		foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$brds[$i] = new Brd($row[0],$row[1],$row[2],$row[3],$row[4]);
			$i++;
  		}
		return $brds;
	}
	
	public function comptage($brcod,$brexe,$brseq)
	{
		$sql =  "SELECT COUNT(*) FROM BRD WHERE BRCOD = $brcod AND BREXE = $brexe AND BRSEQ = $brseq";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($brd)
	{
		$sql = "INSERT INTO BRD VALUES($brd->brcod, $brd->brexe, $brd->brseq, $brd->artcod, $brd->qteret)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($brd)
	{
		$sql = "UPDATE BRD SET BRDATE = $brd->artcod, QTERET = $brd->qteret 
				WHERE BRCOD = $brd->brcod AND BREXE = $bre->brexe AND BRSEQ = $brseq";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($brd)
	{
	 if($this->comptage($brd->brcod,$brd->brexe,$brd->brseq) == 0) $this->insert($brd);
     else $this->update($brd);
	}
	
	
}
?>