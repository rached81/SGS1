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
		<title>Gestion Demande BCN BUS</title>
		<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
			@import "../css/chosen.css";
		</style>
		<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
		<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
        <script type="text/javascript" src="../JQuery/js/chosen.js"></script>
		<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">

$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
$(function()
{
   $(".chzn-select").chosen({no_results_text: "Service inexistant dans la base de donn&eacute;es"}); // jQuery version
});
$(document).ready(function(){
      $('.date-pick').mask('99/99/9999');
	  $('.imm').mask('15-999999');
      $('.time').mask('00:00:00');
      $('.date_time').mask('99/99/9999 00:00:00');
      $('.cep').mask('99999-999');
      $('.phone').mask('9999-9999');
      $('.phone_with_ddd').mask('(99) 9999-9999');
      $('.phone_us').mask('(999) 999-9999');
      $('.mixed').mask('AAA 000-S0S');
      $('.cpf').mask('999.999.999-99', {reverse: true});
      $('.money').mask('000.000.000.000.000,00', {reverse: true});
    });
</script>
	</head>
	<body id="dt_example">
	<div id="container">
			<div class="full_width big" align="center">
  Consultation du parc pour les véhicule du R&eacute;seau bus </div>
		<h1>Critères de recherche</h1>
<form name="frm" id="frm" action="" method="post">
<table width="1024" align="center"><tr><td>
<fieldset style="width=100%">
<table width="100%" align="right">
				<tr>
					<td width="40%"><div align="right"><span class="Libelle">Num&eacute;ro interne du véhicule: </span></div></td>
					<td width="60%"><input type="text"  style="text-transform:uppercase" name="prcbus" value="" /></td>
                 </tr>
					<td width="40%"><div align="right"><span class="Libelle"> Immatriculation: </span></div></td>
					<td width="60%"><input class="imm" type="text" name="imat" size="10" value=""/></td>
				</tr>
                <tr>
					<td width="40%"><div align="right"><span class="Libelle">Service d'affectation :</span></div></td>
					<td width="60%">
						<?php 
								echo '<select data-placeholder="Tous les services ..." name="suticod" class="chzn-select">
								<option value="0"></option>'; 
								$reqsrv="SELECT SUTICOD, SUTILIB FROM SVCBUS";
								$stmt = $dbsgs->prepare($reqsrv);
								$stmt->execute();
								while($row_srv = $stmt->fetch())
									echo'<option value="'.$row_srv[0].'">'.$row_srv[0].' - '.$row_srv[1].'</option>';
								echo '</select>';
						?>	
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
			<th>Num&eacute;ro du véhicule</th>
            <th>Service d'affectation</th>
			<th>Immatriculation</th>
		</tr>
	</thead>
	<tbody>
<?php
			if(isset($_POST['suticod']))
			{
				$reqprc="SELECT PRCBUS, PRCSVCE, PRCCODNIMT, PRCNOUVIMT FROM PRCTM  WHERE PRCETAT in (1, 4, 8)";
				if(!empty($_POST['prcbus']))
					$reqprc = $reqprc." AND PRCBUS = '".strtoupper($_POST['prcbus'])."'"; 
				if($_POST['suticod'] > 0 )
					$reqprc = $reqprc." AND PRCSVCE = ".$_POST['suticod']; 
				if($_POST['imat'] > 0 )
					$reqprc = $reqprc." AND PRCNOUVIMT = ".substr($_POST['imat'],3,8); 	
				$stmt = $dbqry->prepare($reqprc);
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
							<td align = "right">'.$row_prc[1].'</td>
							<td align = "right">'.$row_prc[2].'-'.$row_prc[3].'</td>
						</tr>';
					$i++;
				}
			}
	?>
	</tbody>
	<tfoot>
		<tr>
			<th>Num&eacute;ro du véhicule</th>
            <th>Service d'affectation</th>
			<th>Immatriculation</th>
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