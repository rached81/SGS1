<?php
session_start();
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
require_once("../classes/dao/menu.php");
function save()
{
	try 
	{
		$menu_dao = new MenuDao();
		$menu_dao->dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$menu_dao->dbsgs->beginTransaction();
		if ($_REQUEST["idmenu"] <= 0)
		{
			$idmenu = $menu_dao->generateId($_REQUEST["mdl"],$_REQUEST["smdl"]);
			echo $_REQUEST["mdl"] ."--".$_REQUEST["smdl"]."--".$idmenu;
			if ($idmenu > 0)
			{
				$menu = new Menu($idmenu,$_REQUEST["lbmenu"],$_REQUEST["mdl"],$_REQUEST["smdl"],
								 $_REQUEST["prog"],$_REQUEST["obsrv"]);
				$menu_dao->insert($menu);
				$menu_dao->dbsgs->commit();
			}
			else
			{
				$menu_dao->dbsgs->rollBack();
				print "Pb de donnees pas de creation";
			}
		}
		else
		{
			$menu = new Menu($idmenu,$_REQUEST["lbmenu"],$_REQUEST["mdl"],$_REQUEST["smdl"],
							 $_REQUEST["prog"],$_REQUEST["obsrv"]);
			$menu_dao->update($menu);
			$menu_dao->dbsgs->commit();
		}
	}
	catch (Exception $e) 
	{
  		$menu_dao->dbsgs->rollBack();
  		echo "Erreur d'insertion: " . $e->getMessage();
	}
}
?>
<head>
<title>Gestion Menu SGS</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
			@import "../css/chosen.css";
		</style>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="../JQuery/js/chosen.js"></script>
<script type="text/javascript">
    jQuery('.pastelButton').pastelButton();
	$(function()
	{
	   $(".chzn-select").chosen({no_results_text: "Service non autoris&eacute; ou introuvable"}); // jQuery version
	});
</script>
</head>
<?php
//Access à la page pour la 1ere fois
if (!(isset($_REQUEST["idmenu"])))
{
	unset($_SESSION["menu"]);
	$menu = new Menu(0,"",0,0,"","");
}
else
{
	$menu_dao = new MenuDao();
	if ($_REQUEST["idmenu"] > 0	)
		$menu = $menu_dao->findById($_REQUEST["idmenu"]);
	else
		$menu = new Menu(0,"",0,0,"","");
	if($_REQUEST["save"])
		save();
	if($_REQUEST["del"])
	{
		$menu_dao->delete("MENU",array("IDMENU"),array($_REQUEST["idmenu"]));
		$menu_dao->delete("MENU",array("MODULE"),array($_REQUEST["idmenu"]));
		$menu_dao->delete("MENU",array("SMODULE"),array($_REQUEST["idmenu"]));
	}
}
?>
<body>
<p>
<div align="center" class="Titre_bleu">Gestion de menu SGS</div>
</p>
<form name="frm" id="frm" action="" method="post">
<input type="hidden" name="idmenu" value="<?php echo $menu->idmenu;?>"/>
<table width="80%" align="center">
	<tr>
		<td>
        	<fieldset>
			<table width="100%" align="right">
				<tr>
					<td width="50%"><div align="right"><span class="Libelle">Identifiant Menu :</span></div></td>
					<td width="50%"><input type="text" name="idmenu1" value="<?php echo $menu->idmenu;?>" disabled="disabled"/></td>
                </tr>
                <tr>
					<td width="50%"><div align="right"><span class="Libelle">Libelle Menu :</span></div></td>
					<td width="50%"><input type="text" name="lbmenu" size="20" value="<?php echo $menu->lbmenu;?>" maxlength="20" /></td>
				</tr>
				<tr>
                	<td width="50%"><div align="right"><span class="Libelle">Niveau : </span></div></td>
					<td width="50%">
                    	<select data-placeholder="Choisir le niveau du menu ..." name="niv" class="chzn-select">
							<option value="0"></option>
                            <option value="1" <?php if($menu->module == 0) echo"selected"; ?>>Module</option>
                            <option value="2" <?php if(($menu->module > 0) && ($menu->smodule == 0))
							                  echo"selected"; ?>>Sous Module</option>
                            <option value="3" <?php if($menu->smodule > 0) echo"selected"; ?>>Item</option>
                         </select>
                     </td>
                </tr>
				<tr>
					<td width="50%"><div align="right"><span class="Libelle">Module : </span></div></td>
					<td width="50%">
                    	<?php 
								echo '<select data-placeholder="Choisir le module du menu..." name="mdl" class="chzn-select" 
							onChange="javascript:validate_ent(bm.value,bcndate.value,this.value)">
							<option value="0"></option>'; 
								$reqmdl="SELECT IDMENU, LBMENU FROM MENU WHERE IDMENU BETWEEN 1 AND 99";
								$stmt = $dbsgs->prepare($reqmdl);
								$stmt->execute();
								while($row_mdl = $stmt->fetch())
								{
									echo"<option value='$row_mdl[0]'";
											if ($menu->module ==  $row_mdl[0] ) echo " selected='selected'";
									echo ">$row_mdl[0] - $row_mdl[1]</option>";
								}
								echo "</select>";
						?>
                    </td>
				</tr>
                <tr>
					<td width="50%"><div align="right"><span class="Libelle">Sous module : </span></div></td>
					<td width="50%">
                    	<?php 
								echo '<select data-placeholder="Choisir le module du menu..." name="smdl" class="chzn-select" 
							onChange="javascript:validate_ent(bm.value,bcndate.value,this.value)">
							<option value="0"></option>'; 
								$reqmdl="SELECT IDMENU, LBMENU FROM MENU WHERE IDMENU BETWEEN 101 AND 9999";
								$stmt = $dbsgs->prepare($reqmdl);
								$stmt->execute();
								while($row_smdl = $stmt->fetch())
								{
									echo"<option value=\"$row_smdl[0]\"";
											if ($menu->smodule ==  $row_smdl[0] ) echo " selected=\"selected\"";
									echo ">$row_smdl[0] - $row_smdl[1]</option>";
								}
								echo "</select>";
						?>
                    </td>
				</tr>
                <tr>
					<td width="50%"><div align="right"><span class="Libelle">Programme :</span></div></td>
					<td width="50%"><input type="text"  name="prog" value="<?php echo $menu->prog;?>" size="80" maxlength="255"/></td>
                </tr>
                <tr>
					<td width="50%"><div align="right"><span class="Libelle">Observation :</span></div></td>
					<td width="50%"><textarea name="obsrv" rows="3" cols="80"><?php echo $menu->obsrv;?></textarea></td>
				</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
<table width="80%" align="center">
	<tr>
		<td align="center"><div id="detail"></div></td>
	</tr>
	<tr>
		<td align="center"><img src="../images/bas.gif" width="1024" height="4"></td>
	</tr>
	<tr>
		<td width="50%" align="center">
			<fieldset>
			<table border="0" align="center">
			<tr>
				<td><input class="pastelButton3" type="submit" name="save" value="Enregistrer"/></td>
				<td><input class="pastelButton3" type="submit" name="del" value="Supprimer Menu"/></td>
			</tr>
			</table>
			</fieldset>
		</td>
	</tr>
</table>
</form>
</body>