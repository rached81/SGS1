<?php
ini_set('memory_limit', '-1');
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exe = $_SESSION['exe'];
$cons_d = null;
$cons_a = null;
$totcol = null;
//Calcul Consommation
function Cal_Cons($dbsgs,$dbqry,&$cons_d,&$cons_a,$exe,$mois,$mag,$art)
{				
	$req = "SELECT A.BCNDATE, SUBSTR(B.AFFCODB, 4, 4), SUM(B.BCNQLIV)  
			FROM BCNEB A  LEFT JOIN BCNDB B			    
			ON A.BCNCOD = B.BCNCOD AND A.BCNEXE = B.BCNEXE 
			WHERE A.BCNEXE = $exe AND A.MAGCOD = $mag AND B.ARTCOD = $art AND SUBSTR(A.BCNDATE, 5, 2) = '$mois' AND B.AFFANALB NOT IN ('SVC', 'CPT')
			GROUP BY A.BCNDATE, SUBSTR(B.AFFCODB, 4, 4) ORDER BY SUBSTR(B.AFFCODB, 4, 4), A.BCNDATE";
	$stmt = $dbsgs->prepare($req);
	$stmt->execute();
	$i=-1;
	$busc = "";
	while($row = $stmt->fetch())
	{ 
		if($busc != $row[1])
		{
			$busc = $row[1];
			$i++;
			$j=0;
		}
		$jour =  substr($row[0], 6, 2);
		if (is_depot($dbqry,$nbus,$mag) == true)
		{
			//Consommation du depot
			$cons_d[$i][$j]["JOUR"] = $jour;
			$cons_d[$i][$j]["BUS"]  = $row[1];	
			$cons_d[$i][$j]["QTE"]  = $row[2];
			$cons_a[$i][$j]["JOUR"] = 0;
			$cons_a[$i][$j]["BUS"]  = "";	
			$cons_a[$i][$j]["QTE"]  = 0;
		}
		else
		{
			//Consommation autre depot
			$cons_a[$i][$j]["JOUR"] = $jour;
			$cons_a[$i][$j]["BUS"]  = $row[1];	
			$cons_a[$i][$j]["QTE"]  = $row[2];
			$cons_d[$i][$j]["JOUR"] = 0;
			$cons_d[$i][$j]["BUS"]  = "";	
			$cons_d[$i][$j]["QTE"]  = 0;
		}
		//if ($cons_d[$i][0]["JOUR"] == 1 ) echo $cons_d[$i][0]["QTE"]."<br>";
		$j++;
	}
	
}
//Appartenance du bus % au district
function is_depot($dbqry,$nbus,$mag)
{
	$req = "SELECT PRCDEP FROM PRCTM  WHERE PRCBUS = '$nbus' AND PRCETAT IN(1, 4, 8)";
	$stmt = $dbqry->prepare($req);
	$stmt->execute();
	if($row = $stmt->fetch()) 
		$dep = $row[0];
	else
		$dep = "";
	if($mag == 4660) return true;
	if(empty($dep)) return true;
	if($dep == "") return true;
	if(($dep == "A")&&($mag == 4620))	return true;
	if(($dep == "B")&&($mag == 4620))	return true;
	if(($dep == "B")&&($mag == 4625))	return true;
	if(($dep == "C")&&($mag == 4670))	return true;
	if(($dep == "D")&&($mag == 4650))	return true;
	if(($dep == "E")&&($mag == 4630))	return true;
	if(($dep == "K")&&($mag == 4640))	return true;
	if(($dep == "K")&&($mag == 4680))	return true;
	return false;
}
function get_index_j($tbl,$jour)
{
	for($i=0; $i<sizeof($tbl);$i++)
		if ($tbl[$i]["JOUR"] == $jour)
			return $i;
	return -1;
}

function Aff_tbl($cons_d, $nbj)
{
	for($i=0; $i<sizeof($cons_d); $i++)
	{	
		$totcol[$i] = 0;
		if(fmod($i,2) == 0)
			$class = "radeA";
		else
			$class = "gradeB"; 
		if ($cons_d[$i][0]["BUS"] != "")
		{
			print '<tr class="'.$class.'"><td align="right">'.$cons_d[$i][0]["BUS"].'</td>';
				 $totlig = 0;
				 for($j=1; $j<= $nbj;$j++)
				 {
					$jour = get_index_j($cons_d[$i],$j);
					if ($jour >= 0)
					{
						$qte = $cons_d[$i][$jour]["QTE"];
						$totcol[$j-1] += $qte;
					}
					else
						$qte = 0;
					$totlig += $qte;
					
					print "<td align='right'>".number_format($qte,3, ","," ")."</td>";
				 }
				
				 print "<td align='right'>".number_format($totlig,3, ","," ")."</td>";
				 $totcol[$nbj] += $totlig;
			print "</tr>";
		}
	}
	print "</tbody><tfoot bgcolor='#000064'><tr style='color:#FFF'><strong><td align='right'>Total</td></strong>";
	for($i=0; $i<=$nbj; $i++)
		print "<td align='right'>".number_format($totcol[$i],3, ","," ")."</td>";
	print "</tr></tfoot>";
}
?>
<head>
<title>Fiche Entre&eacute;  des articles</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
			@import "../css/pastelbutton.css";
</style>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="../JQuery/js/jquery.maskedinput.js"></script>
<script type="text/javascript">
$(document).ready(function(){
      $('.date-pick').mask('99/'+document.frm.bcnexe.value);
    });
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
    jQuery('.pastelButton').pastelButton();
</script>
</head>

<body>
<p>
<div align="center" class="Titre_bleu">Consommation Journali&egrave;re du parc par mois et article</div></p>
<form name="frm" id="frm" action="" method="POST">
<input type="hidden" name="bcnexe" size="4" value="<?php print $exe; ?>" maxlength="4"/>
<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                        <tr>
                            <td width="25%"><div align="right"><span class="Libelle">Magasin</span></div></td>
                            <td width="25%"><input type="text" name="mag" size="4" value="" maxlength="4"/></td>
                            <td width="25%"><div align="right"><span class="Libelle">Mois</span></div></td>
                            <td width="25%"><input type="text" class = "date-pick"  name="mois" value="" size= "7" required="true"/></td>
                        </tr>
                         <tr>
                            <td width="25%"><div align="right"><span class="Libelle">Article</span></div></td>
                            <td width="25%"><input type="text" name="art" size="8" value="" maxlength="8"/></td>
                            <td width="25%"><div align="right"><span class="Libelle">Parc</span></div></td>
                           <td width="25%"><select name="parc"><option value="1">V&eacute;hicule du d&eacute;p&ocirc;t</option>
                                                                <option value="2">V&eacute;hicule d'autre d&eacute;p&ocirc;t</option>
                                            </select>
                        </tr>
                        <tr>
                            <td colspan="4" align="center"><input class="pastelButton3" type="submit" value="Afficher" /></td>
                        </tr>
                </table>
              </fieldset>
			</td></tr></table>
		</form>
<table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>


<?php  
if(isset($_POST["art"]))
{
	$art = $_POST["art"];
	$mois1 = $_POST["mois"];
	$mag = $_POST["mag"];
	if ($_POST["parc"] == 1)
		$parc = "du d&eacute;p&ocirc;t";
	else
		$parc = "d'autre d&eacute;p&ocirc;t";
	$mois = substr($mois1, 0, 2);
	Cal_Cons($dbsgs,$dbqry,&$cons_d,&$cons_a,$exe,$mois,$mag,$art);	
	$titre = "Etat mensuel des Consommations Journali&eacute;re pour les V&eacute;hicules $parc<br>de l'article $art dans le magasin $mag au mois $mois1<br>";
	$nbj = date( "j", mktime(0, 0, 0, $mois + 1, 1, $annee) - 1 );

?>      

<div id="container">
<h1><div align="center" class="Libelle"><strong><?php echo $titre; ?></strong></div></h1>
<div id="demo">
<table cellpadding="0" cellspacing="0" border="1" align="center" class="display" id="example">
		<thead bgcolor="#CCCCCC"><tr>
             
             <th> N&deg; Bus</th> 
             <?php for($i= 1; $i<= $nbj ; $i++)          
             		print "<th>$i</th>";
			?>
             <th>Total</th>                 
        </tr></thead>
		<tbody>
        
<?php
if ($_POST["parc"] == 1)
	Aff_tbl($cons_d,$nbj);
else
	Aff_tbl($cons_a,$nbj);
 ?>       
</table>
</div>
</div>
<?php
}
?>	

<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	  <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>