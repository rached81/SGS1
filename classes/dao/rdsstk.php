<?php
require_once("dao.php");
class Rdsstk
{
	private $rdscod;
	private $rdsexe;
	private $magcod;
	private $artcod;
	private $qterds;
	private $bcndate;
	private $rdsetat;
	
	
	
	//Constructeur
	public function __construct( $rdscod, $rdsexe, $magcod, $artcod, $qterds, $bcndate, $rdsetat)
	
	{
		$this->rdscod = $rdscod;
		$this->rdsexe= $rdsexe;
		$this->magcod = $magcod;
		$this->artcod = $artcod;
		$this->qterds = $qterds;
		$this->bcndate = $bcndate;
		$this->rdsetat = $rdsetat;
		
	}
	public function __set($attr,$val)
	{
		$this->$attr = $val;
	}
	
	public function __get($attr)
	{
		return $this->$attr;
	}
}


class RdsstkDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM RDSSTK3";
		$i=0;
     foreach ($this->dbsgs->query($sql) as $row) 
	  {
       $rdsstks[$i] = new Rdsstk($row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6]);
		$i++;
  	  }
		return $rdsstks;
	}
	
	public function findById($rdscod,$exe)
	{
		$sql =  "SELECT * FROM RDSSTK3 WHERE RDSCOD = $rdscod AND RDSEXE = $exe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Rdsstk($row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6]);
		}
		return new Rdsstk(0,0,0,0,0,0,0);
	}
	
	public function comptage($rdscod)
	{
		$sql =  "SELECT COUNT(*) FROM RDSSTK3 WHERE RDSCOD = $rdscod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	
	public function insert($rdsstk)
	{
		$sql = "INSERT INTO RDSSTK3 VALUES($rdsstk->rdscod,
                                           $rdsstk->rdsexe,
                                           $rdsstk->magcod,									   
									       $rdsstk->artcod, 
									       $rdsstk->qterds,
									       $rdsstk->bcndate,
								           $rdsstk->rdsetat)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($rdsstk)
	{
		$sql = "UPDATE RDSSTK3 SET        RDSCOD = $rdsstk->rdscod,
                                          RDSEXE = $rdsstk->rdsexe,
                                          MAGCOD = $rdsstk->magcod,									   
									      ARTCOD = $rdsstk->artcod, 
									      QTERDS = $rdsstk->qterds,
									      BCNDATE = $rdsstk->bcndate,
								          RDSETAT = $rdsstk->rdsetat
										  
				WHERE RDSCOD = $rdsstk->rdscod";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($rdsstk)
	{
	 if($this->comptage($rdsstk->rdscod) == 0) $this->insert($rdsstk);
     else $this->update($rdsstk);
	}
	
	
}
?>