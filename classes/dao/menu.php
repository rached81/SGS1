<?php
require_once("dao.php");
class Menu
{
	private $idmenu;
	private $lbmenu;
	private $module;
	private $smodule;
	private $prog;
	private $obsrv;

	
	//Constructeur
	public function __construct($idmenu,$lbmenu,$module,$smodule,$prog,$obsrv)
	{
		$this->idmenu = $idmenu;
		$this->lbmenu = $lbmenu;
		$this->module = $module;
		$this->smodule = $smodule;
		$this->prog = $prog;
		$this->obsrv = $obsrv;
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
class MenuDao extends Dao
{
	
	public function findAll()
	{
		$sql =  "SELECT * FROM MENU";
		$i=0;
    	foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$menus[$i] = new Menu($row[0],$row[1],$row[2],$row[3],$row[4],$row[5]);
			$i++;
  		}
		return $menus;
	}
	
	public function findById($idmenu)
	{
		$sql =  "SELECT * FROM MENU WHERE IDMENU = $idmenu";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return new Menu($row[0],$row[1],$row[2],$row[3],$row[4],$row[5]);
		}
		return new Menu(0,"",0,0,"","");
	}

	
	public function findByCond($argskey,$argsval)
	{
		$sql =  "SELECT * FROM MENU WHERE 1 = 1 ";
		for($i=0;$i< count($argskey); $i++)
				$sql = $sql." AND ".$argskey[$i]." = ".$argsval[$i];
		$i=0;
		foreach ($this->dbsgs->query($sql) as $row) 
		{
        	$menus[$i] = new Menu($row[0],$row[1],$row[2],$row[3],$row[4],$row[5]);
			$i++;
  		}
		return $menus;
	}
	
		
	public function findByModule($module)
	{
		findByCond(array("MODULE"),array($module));
	}
	
	public function findBySModule($smodule)
	{
		findByCond(array("SMODULE"),array($smodule));
	}
	
	public function comptage($idmenu)
	{
		$sql =  "SELECT COUNT(*) FROM MENU WHERE IDMENU = $idmenu";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}
	
	/*public function comptage($mdl, $smdl)
	{
		
		$sql =  "SELECT COUNT(*) FROM MENU WHERE MODULE = $mdl";
		if ($smdl > 0)
			$sql .= " AND SMODULE = $smdl";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
		{
        	return $row[0];
		}
		return 0;
	}*/
	
	
	public function insert($menu)
	{
		$sql = "INSERT INTO MENU VALUES($menu->idmenu, '$menu->lbmenu', $menu->module, $menu->smodule,
                                        '$menu->prog','$menu->obsrv')";
		$this->dbsgs->exec($sql);
	}
	
	public function update($menu)
	{
		$sql = "UPDATE MENU SET LBMENU = '$menu->lbmenu', MODULE = $menu->module, 
		                        SMODULE = $menu->smodule, PROG = '$menu->prog',
								OBSRV = '$menu->obsrv'
				WHERE IDMENU = $menu->idmenu";
		$this->dbsgs->exec($sql);
	}
	
	
	public function saveOrUpdate($menu)
	{
	 if($this->comptage($menu->idmenu) == 0) $this->insert($menu);
     else $this->update($menu);
	}
	
	public function generateId($mdl,$smdl)
	{
		if($mdl == 0)
			$id = 0;
		else
			if($smdl == 0)
				$id = $mdl * 100; 
			else
				$id = $smdl * 100; 
		$sql =  "SELECT MAX(IDMENU) FROM MENU WHERE MODULE = $mdl AND SMODULE = $smdl";
		$stmt = $this->dbsgs->prepare($sql);
		$stmt->execute();
		if($row = $stmt->fetch())
			$idr = $row[0];
		else
			$idr = 0;
		if($idr > 0)
			return $idr + 1;
		return $id + 1; 
			
	}
	
	
}
?>