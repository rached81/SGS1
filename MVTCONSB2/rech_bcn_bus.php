<?php
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
include("./crtlbcn/fct_bcn_bus.php");
$exeacc=date("Y");
//--- recherche du service utilisateur
$util=$_SESSION['login'];
$srv =0;
envusr($dbsgs,$srv,$prof,$mag);
$srv1 = substr($srv,0,2);
?>
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Gestion Demande BCN BUS</title>
		<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
			@import "../css/calendar.css";
			@import "../css/chosen.css";
		</style>
		<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
		<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
		<script type="text/javascript" src="../JQuery/js/cal.js"></script>
		<script type="text/javascript" src="../JQuery/js/date.js"></script>
        <script type="text/javascript" src="../JQuery/js/chosen.js"></script>
        <script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">
$(function()
{
   $(".chzn-select").chosen({no_results_text: "Service inexistant dans la base de donn&eacute;es"}); // jQuery version
});

$(function()
{
	var DateDebut = '01/01/'+document.frm.bcnexe.value;
	var DateFin = '31/12/'+document.frm.bcnexe.value;
	if ( (new Date()).getYear() == document.frm.bcnexe.value)
		DateFin = (new Date()).asString();
	$('.date-pick').datePicker(
		{
			startDate: DateDebut,
			endDate: DateFin
		}
	);	
});
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
jQuery('.pastelButton').pastelButton();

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
				Consultation des B.C.N cl&ocirc;tur&eacute;s du R&eacute;seau bus <br> pour le magasin <?php echo $mag; ?></div>
		<h1>Critères de recherche</h1>
		<form name="frm" id="frm" action="" method="get">
<input type="hidden" name="magcod" value="<?php echo $mag;?>"/>
<table width="1024" align="center"><tr><td>
<fieldset style="width=100%">
<table width="100%" align="right">
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Num&eacute;ro B.C.N : </span></div></td>
					<td width="20%"><input type="text" name="bcncod" value="" /></td>
					<td width="20%"><div align="right"><span class="Libelle">Exercice :</span></div></td>
					<td width="40%"><input type="text" name="bcnexe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
				</tr>
                <tr>
					<td width="20%"><div align="right"><span class="Libelle">Service Demandeur :</span></div></td>
					<td width="20%">
						<?php 
								echo '<select data-placeholder="Tous les services ..." name="suticod" class="chzn-select">
								<option value="0"></option>'; 
								$reqsrv="SELECT SUTICOD, SUTILIB FROM SVCBUS WHERE SUTICOD BETWEEN ".$srv1."00 and ".$srv1."99";
								$stmt = $dbsgs->prepare($reqsrv);
								$stmt->execute();
								while($row_srv = $stmt->fetch())
									echo'<option value="'.$row_srv[0].'">'.$row_srv[0].' - '.$row_srv[1].'</option>';
								echo '</select>';
						?>	
					</td>
					<td width="20%"><div align="right"><span class="Libelle">Magasin expediteur :</span></div></td>
					<td width="40%"><input name="magcod1" type="text" value="<?php echo $mag;?>" disabled="disabled"/></td>
				</tr>
				<tr>
					<td width="20%"><div align="right"><span class="Libelle">Période de création BCN du :</span></div></td>
					<td width="20%"><input type="text" class = "date-pick" name="bcndate1" size="10" value=""/></td>
					<td width="20%"><div align="right"><span class="Libelle">au :</span></div></td>
					<td width="40%"><input type="text" class = "date-pick" name="bcndate2" size="10" value=""/></td>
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
                <td><input  class="pastelButton3" type="submit" name="vent" value="Chercher" /></td>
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
			<th>N° BCN</th>
            <th>N° BM</th>
			<th>Date de cr&eacute;ation</th>
			<th>Service demandeur</th>
			<th>Date de validation</th>
			<th>Consulter</th>
		</tr>
	</thead>
	<tbody>
	<?php
			if(isset($_GET['magcod']))
			{
				$reqbcn="SELECT A.BCNCOD, A.BCNDATE, A.SUTICOD, A.BCNDVAL, B.BM 
			         FROM BCNEB A JOIN NBM B ON A.BCNCOD = B.BCNCOD AND A.MAGCOD = B.MAGCOD AND A.BCNEXE = B.BMEXE 
					 WHERE BCNEXE = ".$_SESSION['exe']." AND A.ETBONCOD = 8 AND A.MAGCOD =".$mag ;
					 
				if ($_GET['bcncod'] > 0 )
					$reqbcn = $reqbcn ."   AND A.BCNCOD = ". $_GET['bcncod'];
				if ($_GET['bcndate1'] > 0 )
				{
					$dtbcn1 = substr($_GET['bcndate1'], 6, 4).substr($_GET['bcndate1'], 3, 2).substr($_GET['bcndate1'], 0, 2);
					$dtbcn2 = substr($_GET['bcndate2'], 6, 4).substr($_GET['bcndate2'], 3, 2).substr($_GET['bcndate2'], 0, 2);
					$reqbcn = $reqbcn ."   AND BCNDATE  BETWEEN '".$dtbcn1."' AND '".$dtbcn2."'";
				}
			
				if ($_GET['suticod'] > 0 )
					$reqbcn = $reqbcn ."   AND SUTICOD = ". $_GET['suticod'];
				echo $reqbcn;
				$stmt = $dbsgs->prepare($reqbcn);
				$stmt->execute();
				$i=0;
				while($row_bcn = $stmt->fetch())
				{
					$dt = $row_bcn[1];
					$dtval = $row_bcn[3];
					if(fmod($i,2) == 0)
						$class = "radeA";
					else
						$class = "gradeB";
					$pg = '';
					echo '<tr class="'.$class.'">
						<td align = "right">'.$row_bcn[0].'</td>
						<td align = "right">'.$row_bcn[4].'</td>
						<td align = "right">'.substr($dt,6,2).'/'.substr($dt,4,2).'/'.substr($dt,0,4).'</td>
						<td align = "right">'.$row_bcn[2].'</td>';
					echo '<td align = "right">'.substr($dtval,6,2).'/'.substr($dtval,4,2).'/'.substr($dtval,0,4).'</td>
					<td><img src="../images/printer.png" width="21" height="18" title="Imprimer" onClick="javascript:window.open(\'print_bcn_bus_v.php?bcncod='.$row_bcn[0].'\');"></td>
					</tr>';
					$i++;
				}
			}
	?>
	</tbody>
	<tfoot>
		<tr>
			<th>N° BCN</th>
            <th>N° BM</th>
			<th>Date de cr&eacute;ation</th>
			<th>Service demandeur</th>
			<th>Date de validation</th>
			<th>Consulter</th>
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