
<?php
require_once("dao.php");
class Udist
{
	private $udcod;
	private $udlib;
	private $uddcr;
	private $udtaille;
	
	//Constructeur
	public function __construct($udcod,$udlib,$uddcr,$udtaille)
	{
		$this->udcod = $udcod;
		$this->udlib = $udlib;
		$this->uddcr = $uddcr;
		$this->udtaille = $udtaille;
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
class UdistDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM UDIST";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$udists[$i] = new Udist($row[0],$row[1],$row[2],,$row[3]);
			$i++;
  		}
		return $udists;
	}
	
	public function findById($udcod)
	{
		$sql =  "SELECT * FROM UDIST WHERE UDCOD = $udcod ";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Udist($row[0],$row[1],$row[2],,$row[3]);
		}
		return new Udist(0,"null","null","null");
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
	
	public function insert($udist)
	{
		$sql = "INSERT INTO UDIST VALUES($udist->udcod, $udist->udlib, $udist->uddcr, $udist->udtaille)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($udist)
	{
		$sql = "UPDATE UDIST SET UDLIB = $udist->udlib, UDDCR = $udist->uddcr, UDTAILLE = $udist->udtaille WHERE UDCOD = $udist->udcod ";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($udist)
	{
	 if($this->comptage($udist->udcod) == 0) $this->insert($udist);
     else $this->update($udist);
	}
	
	
}
?>

