
<?php
require_once("dao.php");
class Bcneb
{
	private $bcncod;
	private $bcnexe;
	private $bcndate;
	private $bcndbli;
	private $bcndval;
	//Constructeur
	public function __construct($bcncod, $bcnexe, $bcndate,$bcndbli,$bcndval)
	{
		$this->bcncod = $bcncod;
		$this->bcnexe = $bcnexe;
		$this->bcndate = $bcndate;
		$this->bcndbli = $bcndbli;
		$this->bcndval = $bcndval;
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
class BcnebDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM BCNEB";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$bcnebs[$i] = new Bcneb($row[0],$row[1],$row[2],$row[3],$row[4]);
			$i++;
  		}
		return $bcnebs;
	}
	
	public function findById($bcncod,$bcnexe)
	{
		$sql =  "SELECT * FROM BCNDEB WHERE BCNCOD = $bcncod AND BCNEXE = $bcnexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Bcneb($row[0],$row[1],$row[2],$row[3],$row[4]);
		}
		return new Bcneb(0,0,0,"null",0);
	}
	
	public function comptage($bcncod, $bcnexe)
	{
		$sql =  "SELECT COUNT(*) FROM BCNEB WHERE BCNCOD = $bcncod AND BCNEXE = $bcnexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($bcneb)
	{
		$sql = "INSERT INTO BCNEB VALUES($bcneb->bcncod, $bcneb->bcnexe, $bcneb->bcndate, $bcneb->bcndbli, $bcneb->bcndval )";
		$this->dbsgs->exec($sql);
	}
	
	public function update($bcneb)
	{
		$sql = "UPDATE BCNEB SET BCNDATE = $bcneb->bcndate , BCNDBLI = $bcneb->bcnbli, BCNDVAL = $bcneb->bcnval WHERE BCNCOD = $bcneb->bcncod AND BRCNEXE = $bcneb->bcnexe";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($bcneb)
	{
	 if($this->comptage($bcneb->bcncod, $bcneb->bcnexe) == 0) $this->insert($bcneb);
     else $this->update($bcneb);
	}
	
	
}
?>

