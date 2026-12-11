
<?php
require_once("dao.php");
class Mag
{
	private $magcod;
	private $maglib;
	private $magdcr;
	
	//Constructeur
	public function __construct($magcod,$maglib,$magdcr)
	{
		$this->magcod = $magcod;
		$this->maglib = $maglib;
		$this->magdcr = $magdcr;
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
class MagDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM MAG";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$mags[$i] = new Mag($row[0],$row[1],$row[2]);
			$i++;
  		}
		return $mags;
	}
	
	public function findById($magcod)
	{
		$sql =  "SELECT * FROM BRE WHERE MAGCOD = $magcod ";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Mag($row[0],$row[1],$row[2]);
		}
		return new Mag(0,"null","null");
	}
	
	public function comptage($magcod)
	{
		$sql =  "SELECT COUNT(*) FROM MAG WHERE MAGCOD = $magcod ";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($mag)
	{
		$sql = "INSERT INTO MAG VALUES($mag->magcod, $mag->maglib, $mag->magdcr)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($mag)
	{
		$sql = "UPDATE MAG SET MAGLIB = $mag->maglib , MAGDCR = $mag->magdcr WHERE MAGCOD = $mag->magcod ";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($mag)
	{
	 if($this->comptage($mag->magcod) == 0) $this->insert($mag);
     else $this->update($mag);
	}
	
	
}
?>