<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$data_stk = null;
$data_mvt = null;
function add_mvt(&$data_mvt,$mvts)
{
	$data = null;
	if ($data_mvt == null)
		$data = $mvts;
	else
		if($mvts == null)
			$data = $data_mvt;
		else
			$data = array_merge($data_mvt,$mvts);
	$data_mvt = $data;
}
//Récupération de l'environnement de l'utilisateur
function envusr($dbsgs, &$srv, &$prof, &$mag)
{
	$requtil="SELECT A.SUTICOD, A.PROFCOD, B.MAGCOD 
			  FROM UTIL A JOIN SVCMAG B ON A.SUTICOD = B.SUTICOD 
			  WHERE UTILOG ='".$_SESSION['login']."' AND B.MAGNUM = 1";
	$stmt = $dbsgs->prepare($requtil);
	$stmt->execute();
	if($row_util = $stmt->fetch()) 
	{
		$srv  = $row_util[0];
		$prof = $row_util[1];
		$mag  = $row_util[2];
	}
	else
	{
		$srv  = 0;
		$prof = 0;
		$mag  = 4610;
	}
	if(($prof >= 25) && ($prof <= 34))
	{
		switch($prof)
		{
			case 25 : 
				$mag = 4610;
				break;
			case 26 : 
				$mag = 1;
				break;
			case 27 : 
				$mag = 2;
				break;
			case 28: 
				$mag = 4620;
				break;
			case 29 : 
				$mag = 4630;
				break;
			case 30 : 
				$mag = 4640;
				break;
			case 31 : 
				$mag = 4650;
				break;
			case 32: 
				$mag = 4660;
				break;
			case 33 : 
				$mag = 4670;
				break;
			case 34 : 
				$mag = 4680;
		}
	}
}

//Etat Actuel du stock
function init_stk($dbsgs,$exe,$mag,$art)
{
	$stkreq = "SELECT STKINIT, STKENT , STKSORT , STKACT 
	           FROM STK WHERE STKEXE = ".$exe." AND ARTCOD = ".$art." AND MAGCOD = ".$mag;
	$stmt = $dbsgs->prepare($stkreq);
	$stmt->execute();
	if($row = $stmt->fetch()) 
	{
		$data_stk["STKINIT"] = $row[0]; //STKINIT
		$data_stk["STKENT"]  =  $row[1];//BE et BTI
		$data_stk["STKSORT"] = $row[2];//BCN et BTI
		$data_stk["STKACT"]  = $row[3];//BCN et BTI
	}
	return $data_stk;
}
envusr($dbsgs, $srv, $prof, $mag);
?>
<head>
<title>Fiche Stock des articles globale / par magasin</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>
<body id="dt_example">
	<div id="container">
		<div class="full_width big" align="center">Etat Stock Article</div>
		<h1>Recherche d'article</h1>
		<form name="frm" id="frm" action="" method="POST">
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="20%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="10%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
                            <td width="20%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="10%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="40%"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                     </table>
                 </fieldset>
			</td></tr></table>
		</form>
        <table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
        
<?php
//Access à la page pour la 1ere fois
if(isset($_POST["art"]))
{
	$art = $_POST["art"];
	$exe = $_SESSION['exe'];
	$mag = $_POST["mag"];

	//INITIALISATION DU TABLEAU DES STOCKS
	$data_stk = init_stk($dbsgs,$exe,$mag,$art);
	$artreq = "SELECT ARTLIB FROM ART WHERE ARTCOD = ".$art;
	$stmt = $dbsgs->prepare($artreq);
	$stmt->execute();
	if($row = $stmt->fetch())
		$titre = "Etat stock de l'article ".$art." || ".$row[0]." dans le magasin $mag"; 
	
?>	
<div id="container">
	<h1> <?php echo $titre; ?></h1>
    <table width="100%" align="center" border="1">
    	<tr bgcolor="#FBE88E"><strong>
            <td width="25%" ><div align="center"><span class="Libelle">Stock Initial</span></div></td>
            <td width="25%" ><div align="center"><span class="Libelle">Entr&eacute;e en Stock</span></div></td>
            <td width="25%" ><div align="center"><span class="Libelle">Stock de Sortie</span></div></td>
            <td width="25%" ><div align="center"><span class="Libelle">Stock actuel</span></div></td>										
        </strong></tr>
        <tr>
            <td width="25%" ><div align="right"><?php echo number_format($data_stk["STKINIT"], 3, ",", " ");?></div></td>
            <td width="25%" ><div align="right"><?php echo number_format($data_stk["STKENT"], 3, ",", " ");?></div></td>
            <td width="25%" ><div align="right"><?php echo number_format($data_stk["STKSORT"], 3, ",", " ");?></div></td>
            <td width="25%" ><div align="right"><?php echo number_format($data_stk["STKACT"], 3, ",", " ");?></div></td>													
        </tr>
    </table>
</div>	
<?php } ?>
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>