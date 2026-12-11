<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
$exeacc=date("Y");
//--- recherche du service utilisateur
$util=$_SESSION['login'];
?>
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Consultation Affectation</title>
		<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
		</style>
		<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
		<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
		<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">

$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
$(function()
{
   $(".chzn-select").chosen({no_results_text: "Service inexistant dans la base de donn&eacute;es"}); // jQuery version
});
$(document).ready(function(){$('.date-pick').mask('99/99/9999');});
</script>
	</head>
	<body id="dt_example">
	<div id="container">
			<div class="full_width big" align="center">
  Consultation des affectations pour le r&eacute;seau bus par jour de saisie</div>
		<h1>Critères de recherche</h1>
<form name="frm" id="frm" action="" method="post">
<table width="1024" align="center"><tr><td>
<fieldset style="width=100%">
<table width="100%" align="right">
				<tr>
					<td width="40%"><div align="right"><span class="Libelle">Date de saisie : </span></div></td>
					<td width="60%"><input type="text" class="date-pick" name="dt" value="<?php echo date("d/m/Y")?>" /></td>
                 </tr>
</table>
</fieldset>
		</td>
	</tr>
</table>
<table width="1024" align="center">
	<tr>
		<td>
			<fieldset>
			<table border="0" align="center">
              <tr>
                <td><input class="pastelButton3" type="submit" name="vent" value="Chercher" /></td>
                <td><input class="pastelButton3" type="reset" name="retour2" value="Annuler"/></td>
              </tr>
            </table>
			</fieldset>	
		</td>
	</tr>
</table>
<table width="80%" align="center">
	<tr>
		<td align="center"><img src="../images/bas.gif" width="1024" height="4"></td>
	</tr>
</table>
</form>
<div id="container">
		<h1>Résultat de la recherche</h1>
			<div id="demo">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example" width="1024">
	<thead>
		<tr>
			<th>Affectation</th>
            <th>Date de saisie</th>
		</tr>
	</thead>
	<tbody>
<?php
			if(isset($_POST['dt']))
			{
				$reqprc="SELECT * FROM AFFIND WHERE 1 = 1 ";
				if(!empty($_POST['dt']))
					$reqprc .= " AND DATECRT = ".substr($_POST["dt"],6,4).substr($_POST["dt"],3,2).substr($_POST["dt"],0,2); 				
				$stmt = $dbsgs->prepare($reqprc);
				$stmt->execute();
				$i=0;
				while($row_prc = $stmt->fetch())
				{
					if(fmod($i,2) == 0)
						$class = "radeA";
					else
						$class = "gradeB";
					echo '<tr class="'.$class.'">
							<td align = "right">'.$row_prc[0].'</td>
							<td align = "right">'.substr($row_prc[1],6,2).'/'.substr($row_prc[1],4,2).'/'.substr($row_prc[1],0,4).'</td>
						</tr>';
					$i++;
				}
			}
	?>
	</tbody>
	<tfoot>
		<tr>
			<th>Affectation</th>
            <th>Date de saisie</th>
		</tr>
	</tfoot>
</table>
			</div>	
		</div>
		</div>
		<div class="spacer">
			  <style type="text/css">
				@import "../css/shCore.css";
			  </style>
			  <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
	</div>	
	</body>