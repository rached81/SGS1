
<?php
require_once("dao.php");
class Sutil
{
	private $suticod;
	private $sutilib;
	private $sutidcr;
	
	//Constructeur
	public function __construct($suticod,$sutilib,$sutidcr)
	{
		$this->suticod = $suticod;
		$this->sutilib = $sutilib;
		$this->sutidcr = $sutidcr;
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
class SutilDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM SUTIL";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$sutils[$i] = new Sutil($row[0],$row[1],$row[2]);
			$i++;
  		}
		return $sutils;
	}
	
	public function findById($suticod)
	{
		$sql =  "SELECT * FROM SUTIL WHERE SUTICOD = $suticod ";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Sutil($row[0],$row[1],$row[2]);
		}
		return new Sutil(0,"null","null");
	}
	
	public function comptage($etboncod)
	{
		$sql =  "SELECT COUNT(*) FROM SUTIL WHERE SUTICOD = $suticod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($sutil)
	{
		$sql = "INSERT INTO SUTIL VALUES($sutil->suticod, $sutil->sutilib, $sutil->sutidcr)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($sutil)
	{
		$sql = "UPDATE SUTIL SET SUTILIB = $sutil->sutilib, SUTIDCR = $sutil->sutidcr WHERE SUTICOD = $sutil->suticod ";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($sutil)
	{
	 if($this->comptage($sutil->suticod) == 0) $this->insert($sutil);
     else $this->update($sutil);
	}
	
	
}
?>
