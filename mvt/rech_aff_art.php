<?php
require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");

$nom="";
$code1="";
$ref="";
$cherche=0;

$artcod=$_REQUEST['art'];
$magcod=$_REQUEST['mag'];
$srvcod=$_REQUEST['srv'];
$aff=$_REQUEST['ch'];
$min='9999999';
$max='9999999';

$reqar="select * from art where artcod=".$artcod;
$curar=odbc_exec($cnx,$reqar);
$codgrp=odbc_result($curar,10);
if($codgrp==55)
	{
	$min='30A0000';
	$max='30D9999';
	}
else if(($codgrp==65)||($codgrp==77)||($codgrp==80)||($codgrp==81)||($codgrp==82)||($codgrp==83))
	{
	$min='10A0000';
	$max='10D9999';
	}
else if(($codgrp<=98)&&($codgrp>=90)&&($codgrp<>96))
	{
	$min='20A0000';
	$max='20D9999';
	}
///////////////////////////////////////

if(($codgrp==10)&&($srvcod >= 3212100)&&($srvcod < 3212200))
	{
	$min='10A0000';
	$max='10D9999';
	}

if(($codgrp==10)&&($srvcod >= 3212200)&&($srvcod < 3212300))
	{
	$min='10A0000';
	$max='30D9999';
	}
	
if(($codgrp==10)&&($srvcod >= 3212300)&&($srvcod < 3212400))
	{
	$min='20A0000';
	$max='30D9999';
	}
	
if(($codgrp==10)&&($srvcod >= 3212400)&&($srvcod <= 3212430))
	{
	$min='10A0000';
	$max='30D9999';
	}

//////////////////////////////////////////

if(($srvcod >= 3221000)&&($srvcod <= 3221220))
	{
	$min=4000000;
	$max=4999999;
	}

////////////////////////////////////////////

////// il reste Ã  tester l'affectation de la direction voie et batiment 





//********************************************************
if(isset($_POST['valider']))
{
	//echo $_POST["cheqart"];
	isset($_POST["cheqart"]) ? $codaff = $_POST["cheqart"] : $codaff = '0';
	if($codaff != '0')
	{
	////remplir la zonne cod et fermer la pop.
	echo 'ccc'.$codaff;
	?>
	<script language="JavaScript">
		window.opener.document.ajout.<?php echo $aff;?>.value ='<?php echo $codaff;?>';
	</script>
	<?php
	}
	?>
	<script language="JavaScript">
		window.close();
	</script>
	<?php 
}
?>
<head>
<title>Choix Affectation Ferrée</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="Javascript">
	function JSAnnuler()
	{
	 window.close();
	}
</script>
</head>
<body background="../images/sigle.gif">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">Recherche d' affectation analytique</div></td></tr>
</table>
<form name="ajo" action="" method="post">
<?php
	$back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	$req="select * from affanal where AFFCOD >='".$min."' and  AFFCOD <='".$max."' order by AFFCOD";
	//echo $req;
	$cur= odbc_exec($cnx,$req );
	//$row_Recordset1 = odbc_fetch_row($cur);
	if ( odbc_fetch_row($cur) != null ) 
	{
		echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"90%\" ><tr><td><table border=0>";
				echo"<tr align='center'>
				<td width='10%'>&nbsp;</td><td width='20%'><span class=\"Libelle\">Code</span></td>
				<td width='70%'><span class=\"Libelle\">Nom</span></td>";
				$cod =odbc_result($cur,1);
				$lib =odbc_result($cur,2);
				
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				echo '<tr bgcolor="'.$bgcolor.'"><td><input type=radio name="cheqart" value="'.$cod.'" id="checkbox"></td><td>'.$cod.'</td><td>'.$lib.'</td></tr>';
				
				while (odbc_fetch_row($cur))     
				{
					
					$cod =odbc_result($cur,1);
					$lib =odbc_result($cur,2);
					
					$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				//echo $j."/".$m."/".$a;
					echo '<tr bgcolor="'.$bgcolor.'"><td><input type=radio name="cheqart" value="'.$cod.'" id="checkbox"></td><td>'.$cod.'</td><td>'.$lib.'</td></tr>';
				}
					
				echo"</table></td></tr>";
				?>
				<tr><td><input type="submit" name="valider" value="Valider"/>&nbsp; &nbsp; &nbsp;
				  <input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
				  
				</tr></table>
				<?php 
			}
			else
			echo"<br><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Affectation inexistante ! </tr></table>";
	
?>
</form>
<br>
</body>
</html>