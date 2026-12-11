<?php
class Dao
{
	protected static $dbsgs;
	
	//Constructeur
	public function __construct()
	{
		try {
				$this->dbsgs = new PDO("odbc:ODBCSGS", "ABO17278", "ABO");
		} catch (PDOException $e) {
				echo 'Connexion échouée : ' .$e->getMessage();
		}
		 
	}
	
	public function delete($tbl,$argskey,$argsval)
	{
		try {  
  			$this->dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 			$this->dbsgs->beginTransaction();
			$sql = "DELETE FROM ".$tbl." WHERE 1=1 ";
			for($i=0;$i< count($argskey); $i++)
				$sql = $sql." AND ".$argskey[$i]."=".$argsval[$i];
			$this->dbsgs->exec($sql);
			$this->dbsgs->commit();
		}catch (Exception $e) {
  			$this->dbsgs->rollBack();
  			echo "Pb de suppression ".$tbl." : " . $e->getMessage();
		}
	}
	
	public function __set($attr,$val)
	{
		$this->$attr =  $val;
	}
	
	public function __get($attr)
	{
		return $this->$attr;
	}
	
	/*abstract public function findAll();
    abstract public function findById();
	abstract public function comptage($id);
	abstract public function insert($row);
	abstract public function update($row);
	abstract public function saveOrUpdate($row);*/
}
?>