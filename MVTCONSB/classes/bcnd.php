
<?php
require_once("dao.php");
class Bcndb
{
	private $bcncod;
	private $bcnexe;
	private $bcnseq;
	private $bcnqdem;
	private $bcnqliv;
	//Constructeur
	public function __construct($bcncod, $bcnexe, $bcnseq,$bcnqdem,$bcnqliv)
	{
		$this->bcncod = $bcncod;
		$this->bcnexe = $bcnexe;
		$this->bcnseq = $bcnseq;
		$this->bcnqdem = $bcnqdem;
		$this->bcnqliv = $bcnqliv;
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
class BcndbDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM BCNDB";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$bcndbs[$i] = new Bcndb($row[0],$row[1],$row[2],$row[3],$row[4]);
			$i++;
  		}
		return $bcndbs;
	}
	
	public function findById($bcncod,$bcnexe)
	{
		$sql =  "SELECT * FROM BCNDB WHERE BCNCOD = $bcncod AND BCNEXE = $bcnexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Bcndb($row[0],$row[1],$row[2],$row[3],$row[4]);
		}
		return new Bcndb(0,0,0,0,0);
	}
	
	public function comptage($bcncod, $bcnexe)
	{
		$sql =  "SELECT COUNT(*) FROM BCNDB WHERE BCNCOD = $bcncod AND BCNEXE = $bcnexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($bcndb)
	{
		$sql = "INSERT INTO BCNDB VALUES($bcndb->bcncod, $bcndb->bcnexe, $bcndb->bcnseq, $bcndb->bcnqdem, $bcndb->bcnqliv )";
		$this->dbsgs->exec($sql);
	}
	
	public function update($bcndb)
	{
		$sql = "UPDATE BCNDB SET   BCNQDEM = $bcndb->bcnbli, BCNDVAL = $bcndb->bcnval WHERE BCNCOD = $bcndb->bcncod AND BRCNEXE = $bcndb->bcnexe , BCNDATE = $bcndb->bcndate";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($bcndb)
	{
	 if($this->comptage($bcndb->bcncod, $bcndb->bcnexe) == 0) $this->insert($bcndb);
     else $this->update($bcndb);
	}
	
	
}
?>

