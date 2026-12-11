<?php //@session_start();
require("../verif1.php");
require("menu.php");
require("../timer.php");
//-------------
$sgrp=$_GET['$sgrp'];
?>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<body  bgcolor="#ffffff">
<script lang="javascript">

function JSsougroupe() { 
var grp=document.ajout.grp.value;
//alert(grp);
window.location = 'art_liste.php?grp='+grp;
}

function JSchangesgrp() { 
var grp=document.ajout.grp.value;
var sgrp=document.ajout.sgrp.value;
//alert(sgrp);
window.location ='art_liste.php?grp='+grp+'&sgrp='+sgrp;
}
function Quitter()
	{
	window.close();
	}
function Transfert(art)
	{
	alert (art);
	code=document.ajout.article.value;
	opener.document.recherche.codart.value=code;
	//opener.document.message.nbr.value=cpt;
	window.close();
	}

</script>
<form name="ajout" action="art.php" method="post">
<table align="center" width="97%">
  <tr><td> <div align="center" class="Titre_bleu"> <p>Choix d'articles</p>
</div></td>
</tr>
<tr>
<table width="54%" align="center">
  <tr>
    <td width="27%"><span class="Style2">Groupe :</span> </td>
    <td width="73%"><select name="grp" onChange="javascript:JSsougroupe();"/>
    
        <option value=""/>  
        <?php $cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
		$req="select * from grp where ETACOD = 1";
		$cur= odbc_exec($cnx,$req );
		
		while (odbc_fetch_row($cur))     
		{
			$codg =odbc_result($cur,1);
			$nomg =odbc_result($cur,2);
			$dcrg =odbc_result($cur,3);
			if ($codg==$grp)
			echo "<option value=\"{$codg}\" selected=\"selected\">".$codg." - ".$nomg."</option>";
			else
			echo "<option value=\"{$codg}\">".$codg." - ".$nomg."</option>";			
		}
		?>
    </td>
  </tr>
	<tr>
    <td width="27%"><span class="Style2">Sous groupe :</span></td>
    <td width="73%"><select name="sgrp" onChange="javascript:JSchangesgrp();"/>
    
        <option value=""/>  
        <?php if($grp !=null)
		{
			
		$reqsgrp="select * from sgrp where grpcod =".$grp;
		$curs= odbc_exec($cnx,$reqsgrp );
		while (odbc_fetch_row($curs))     
			{
			$cods =odbc_result($curs,1);
			$noms =odbc_result($curs,2);
			$dcrs =odbc_result($curs,3);
			if($sgrp==$cods)
			echo "<option value=\"{$cods}\" selected=\"selected\">".$cods." - ".$noms."</option>";			
			else
			echo "<option value=\"{$cods}\">".$cods." - ".$noms."</option>";			
			}
			
		}
		echo "</td></tr></table>";
		
		if($sgrp !=null)
		{
		echo "<table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\">"; 	
		if ($grp < 10) $grp= "0".$grp;
		if ($sgrp < 10) $sgrp= "0".$sgrp;
		$reqart="select P1CODART , P1DESIGN from P1INDL where P1GROUPE ='".$grp."' and P1SGROUPE ='".$sgrp."'";
		$curart= odbc_exec($cnx,$reqart);
		//echo $reqart;
		echo "<tr><td>&nbsp;</td><td> Code </td><td> Désignation </td></tr>";
		while (odbc_fetch_row($curart))     
			{
			$codart =odbc_result($curart,1);
			$nomart =odbc_result($curart,2);
			//echo $cods."       -    ";
			echo "<tr><td><input type=\"radio\" name=\"article\" value=\"{$codart}\"/></td> <td> ".$codart." </td> <td>".$nomart."</td></tr>";
			}
			
			echo "<tr><td colspan=\"3\" align=\"center\" ><input type=\"button\" name=\"valider\" value=\"Valider\" onClick=\"Javascript:window.location='art.php?codart=$codart'\"\></td>";
			echo "</table> </form>";
		}
		
	?>
</tr></table>
