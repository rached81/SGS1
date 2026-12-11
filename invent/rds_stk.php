<?php
session_start();
ini_set('memory_limit', '-1');
require_once("../menu1.php");
require_once("../verif1.php");
require_once("../timer.php");
require_once("../pdo_connect.php");
require_once("../classes/dao/rdsstk.php");
$today = date("d/m/Y");
$data_rds = $_SESSION['data_rds'];
if (isset($_POST['valider']))
{
	try {  
			$rdsstkdao = new RdsstkDao();
			$rdsstkdao->dbsgs->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$rdsstkdao->dbsgs->beginTransaction();
			$rdsstkDao->insert(new Rdsstk($_POST["rdscod"], $_SESSION["exe"],$_POST["mag"], 
										$_POST["art"], $_POST["qte"], "20130101", "1"));
			
			$rdsstkdao->saveOrUpdate($rdsstk);										  
			
	}catch (Exception $e) 
		{
			$brddao->dbsgs->rollBack();
			echo "Erreur d'insertion: " . $e->getMessage();
			return 0;
		}
	exit();
}

?>
<head>
<title>Redressement des articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
		</style>
</head>
<body>
<p>
<div align="center" class="Titre_bleu">Redressement Stock Initial d'un Article</div>
</p>
<form name="frm" id="frm" action="" method="POST">
  <table width="100%" align="center">
                <tr>
                    <td width="34%"><div align="right"><span class="Libelle">Num&eacute;ro RDS :</span></div></td>
                   
					<?php 
				            $req = "SELECT (MAX(RDSCOD) + 1) AS NUM FROM RDSSTK3 WHERE RDSEXE = ".$exe;
							$dbsgs->exec($req);
							$code = odbc_result($dbsgs,"NUM");
							echo $code;
					?>
                    <td width="14%"><input type="hidden" name="code" value="<?php echo $code; ?>"></td>
                    
                    <td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="32%"><span class="fix_data"><?php echo $_SESSION['exe']; ?></span></td>					
				</tr>
				
				
                <tr>
					<td width="34%"><div align="right"><span class="Libelle">Code Article :</span></div></td>
					<td width="14%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                    <td width="20%"><div align="right"><span class="Libelle">Quanti&eacute; :</span></div></td>
                    <td width="32%"><input type="text" name="qte" size="12" value="" maxlength="12"/></td>
				</tr>
                
			    <tr>	
					<td width="34%"><div align="right"><span class="Libelle">Date:</span></div></td>
				  <td width="14%"><?php  echo $today; ?></td>
                    <td width="20%"><div align="right"><span class="Libelle">Magasin :</span></div></td>
					<td width="32%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
				</tr>
           </table>
           
		  <table align="center">
			    <tr>
				   <td><input type="submit" name="valider" value="Valider" />
                   </td>				
		        </tr>
                
         </table>
</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
</tr></table>

</body>