

<?php
require_once("dao.php");
class Art
{
	private $artcod;
	private $artsa;
	private $artss;
	private $artss;
	private $artdl;
	private $artds;
	private $artpu;
	private $artdpu;
	private $artddm;
	private $artpump;
	private $artdpump;
	private $artnum;
	private $arttdm;
	private $artcle;
	private $artlib;
	private $artdcr;
	private $artdom;
	private $artcmoy;
	private $artnbv;
	
	
	//Constructeur
	public function __construct($artcod, $artsa,$artss,$artdl,$artds,$artpu,$artdpu,$artddm,$artpump,$artdpump,$artnum,$arttdm,$artcle,                                $artlib,$artdcr,$artdom,artcmoy,artnbv)
	
	
	{
		$this->artcod = $artcod;
		$this->artsa = $artsa;
		$this->sartss = $artss;
		$this->artdl = $artdl;
		$this->sartds = $artds;
		$this->artpu = $artpu;
		$this->artdpu = $artdpu;
		$this->artddm = $artddm;
		$this->artpump = $artpump;
		$this->artdpump = $artdpump;
		$this->artnum = $artnum;
		$this->arttdm = $arttdm;
		$this->artcle = $artcle;
		$this->artlib = $artlib;
		$this->artdcr = $artdcr;
		$this->artdcr = $artdom;
		$this->artdcr = $artcmoy;
		$this->artdcr = $artnbv;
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
class ArtDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM ART";
		$i=0;
     foreach ($this->dbsgs->query($sql) as $row) 
	  {
       $arts[$i] = new Art($row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6],$row[7],$row[8],$row[9],$row[10],
						   $row[11],$row[12],$row[13],$row[14],$row[15],$row[16],$row[17],$row[18]);
		$i++;
  	  }
		return $arts;
	}
	
	public function findById($artcod)
	{
		$sql =  "SELECT * FROM ART WHERE ARTCOD = $artcod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Art($row[0],$row[1],$row[2],$row[3],$row[4],$row[5],$row[6],$row[7],$row[8],$row[9],$row[10],
						   $row[11],$row[12],$row[13],$row[14],$row[15],$row[16],$row[17],$row[18]);
		}
		return new Art(0,0,0,0,0,0,0,"null","null",0,"null",0,"null",0,"null",0,0,0);
	}
	
	public function comptage($artcod)
	{
		$sql =  "SELECT COUNT(*) FROM ART WHERE ARTCOD = $artcod";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	
	public function insert($art)
	{
		$sql = "INSERT INTO ART VALUES($art-> artcod, 
									   $art->artsa , 
									   $art->artss, 
									   $art->artdl , 
									   $art->artds,
									   $art->artpu,
									   $art->artdpu,
									   $art->artddm,
									   $art->artpump,
									   $art->artdpump, 
									   $art->artnum, 
									   $art->arttdm, 
									   $art->artcle, 
									   $art->artlib, 
									   $art->artdcr, 
									   $art->artdom, 
									   $art->artcmoy,            
									   $art->artnbv)";
		$this->dbsgs->exec($sql);
	}
	
	public function update($art)
	{
		$sql = "UPDATE ART SET $art->artsa,
							   $art->artss,
							   $art->artdl,
							   $art->artds,
							   $art->artpu,
							   $art->artdpu,
							   $art->artddm,
							   $art->artpump,
							   $art->artdpump,
							   $art->artnum,
							   $art->arttdm,
							   $art->artcle,
							   $art->artlib,
							   $art->artdcr,
							   $art->artdom,
							   $art->artcmoy,
							   $art->artnbv)
				WHERE ETATCOD = $art->artcod";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($art)
	{
	 if($this->comptage($art->artcod) == 0) $this->insert($art);
     else $this->update($art);
	}
	
	
}
?>