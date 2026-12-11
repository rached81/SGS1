

<?php
require_once("dao.php");
class Etat
{
	private $etatcod;
	private $etatlib;
	private $etatdcr;
	
	//Constructeur
	public function __construct($etatcod,$etatlib,$etatdcr)
	{
		$this->etatcod = $etatcod;
		$this->etatlib = $etatlib;
		$this->etatdcr = $etatdcr;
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
class EtatDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM ETAT";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$etats[$i] = new Etat($row[0],$row[1],$row[2]);
			$i++;
  		}
		return $etats;
	}
	
	public function findById($etatcod)
	{
		$sql =  "SELECT * FROM ETAT WHERE ETCOD = $etatcod ";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Etat($row[0],$row[1],$row[2]);
		}
		return new Etat(0,"null","null");
	}
	
	public function comptage($etatcod)
	{
		$sql =  "SELECT COUNT(*) FROM ETAT WHERE ETATCOD = $etatcod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($etat)
	{
		$sql = "INSERT INTO ETAT VALUES($etat->etatcod, $etat->etatlib, $etat->etatdcr)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($etat)
	{
		$sql = "UPDATE ETAT SET ETATLIB = $etat->etatlib, ETATDCR = $etat->etatdcr WHERE ETATCOD = $etat->etatcod ";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($etat)
	{
	 if($this->comptage($etat->etatcod) == 0) $this->insert($etat);
     else $this->update($etat);
	}
	
	
}
?>