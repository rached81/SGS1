
<?php
require_once("dao.php");
class Etatbon
{
	private $etboncod;
	private $etbonlib;
	private $etbondcr;
	
	//Constructeur
	public function __construct($etboncod,$etbonlib,$etbondcr)
	{
		$this->etboncod = $etboncod;
		$this->etbonlib = $etbonlib;
		$this->etbondcr = $etbondcr;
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
class EtatbonDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM ETATBON";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$etatbons[$i] = new Etatbon($row[0],$row[1],$row[2]);
			$i++;
  		}
		return $etatbons;
	}
	
	public function findById($etboncod)
	{
		$sql =  "SELECT * FROM ETATBON WHERE ETBONCOD = $etboncod ";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Etatbon($row[0],$row[1],$row[2]);
		}
		return new Etatbon(0,"null","null");
	}
	
	public function comptage($etboncod)
	{
		$sql =  "SELECT COUNT(*) FROM ETATBON WHERE ETBONCOD = $etboncod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($etatbon)
	{
		$sql = "INSERT INTO ETATBON VALUES($etatbon->etboncod, $etatbon->etbonlib, $etatbon->etbondcr)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($etatbon)
	{
		$sql = "UPDATE ETATBON SET ETBONLIB = $etatbon->etbonlib, ETBONDCR = $etatbon->etbondcr WHERE ETBONCOD = $etatbon->etboncod ";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($etatbon)
	{
	 if($this->comptage($etatbon->etboncod) == 0) $this->insert($etatbon);
     else $this->update($etatbon);
	}
	
	
}
?>