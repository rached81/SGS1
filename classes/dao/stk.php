<?php
require_once("dao.php");
class Stk
{
	private $artcod;
	private $magcod;
	private $stkexe;
	private $stkinit;
	private $stkdinit;
	private $stkent;
	private $stksort;
	private $stkact;
	private $artud;
	
	//Constructeur
	public function __construct($artcod,$magcod,$stkexe,$stkinit,$stkdinit,$stkent,$stksort,$stkact,$artud)
	{
		$this->artcod = $artcod;
		$this->magcod = $magcod;
		$this->stkexe = $stkexe;
		$this->stkinit = $stkinit;
		$this->stkdinit = $stkdinit;
		$this->stkent = $stkent;
		$this->stksort = $stksort;
		$this->stkact = $stkact;
		$this->artud = $artud;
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
class StkDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM STK";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$brds[$i] = new Stk($row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6],$row[7],$row[8]);
			$i++;
  		}
		return $brds;
	}
	

	public function findById($artcod,$magcod,$stkexe)
	{
		$sql =  "SELECT * FROM STK WHERE ARTCOD = $artcod AND MAGCOD = $magcod AND STKEXE = $stkexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Stk($row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6],$row[7],$row[8]);
		}
		return new Stk(0,0,0,0,'',0,0,0,0);
	}
	
	public function comptage($artcod,$magcod,$stkexe)
	{
		$sql =  "SELECT COUNT(*) FROM STK WHERE ARTCOD = $artcod AND MAGCOD = $magcod AND STKEXE = $stkexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($stk)
	{
		$sql = "INSERT INTO STK VALUES($stk->artcod,
									   $stk->magcod,
									   $stk->stkexe,
									   $stk->stkinit,
									   '$stk->stkdinit',
									   $stk->stkent,
									   $stk->stksort,
									   $stk->stkact,
									   $stk->artud)";
		
		$this->dbsgs->exec($sql);
	}
	
	public function update($stk)
	{
             die();
		$sql = "UPDATE STK SET STKINIT  = $stk->stkinit, 
		                       STKDINIT = '$stk->stkdinit' , 
							   STKENT   = $stk->stkent, 
							   STKSORT  = $stk->stksort,
							   STKACT   = $stk->stkact,
							   ARTUD    = $stk->artud
			   WHERE ARTCOD = $stk->artcod AND MAGCOD = $stk->magcod AND STKEXE = $stk->stkexe";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($stk)
	{
	 if($this->comptage($stk->artcod,$stk->magcod,$stk->stkexe) == 0) $this->insert($stk);
     else $this->update($stk);
	}
	
	
}
?>