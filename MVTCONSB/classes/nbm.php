
<?php
require_once("dao.php");
class Nbm
{
	private $bm;
	private $bmexe;
	
	//Constructeur
	public function __construct($bm,$bmexe)
	{
		$this->bm = $bm;
		$this->bmexe = $bmexe;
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
class NbmDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM NBM";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$bres[$i] = new Bre($row[0],$row[1]);
			$i++;
  		}
		return $bres;
	}
	
	public function findById($bm,$bmexe)
	{
		$sql =  "SELECT * FROM BRE WHERE BM = $bm  AND BREXE = $brexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Nbm($row[0],$row[1]);
		}
		return new Nbm(0,0);
	}
	
	public function comptage($bm, $bmexe)
	{
		$sql =  "SELECT COUNT(*) FROM NBM WHERE Bm = $bm AND BMEXE = $bmexe";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	public function insert($nbm)
	{
		$sql = "INSERT INTO NBM VALUES($nbm->bm, $nbm->bmexe)";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($nbm)
	{
	 if($this->comptage($nbm->bm,$nbm->bmexe) == 0) $this->insert($nbm);
     else $this->update($nbm);
	}
	
	
}
?>