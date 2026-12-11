<?php
include("../connect.php");
require("../verif1.php");
require("../menu1.php");
//require("../timer.php");

$dateacc =date("d/m/Y");

if(!empty($_GET['sgrp']))
$sgrp=$_GET['sgrp'];
else
$sgrp='81';

if(!empty($_GET['grp']))
$grp=$_GET['grp'];
else
$grp='6';

?>
<head>
<title>Edition Liste article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
</head>
<body>
<table width="100%" align="center">
	<tr>
		<td align="center" width="29%"><span class="noir_16"><strong>Direction Gestion des Stocks </strong></span></td>
		<td width="49%" rowspan="4" align="center"><span class="Titre_bleu">
		<?php if(empty($sgrp))
		{
		?>
		<div>Etat des articles du groupe : <?php echo $grp;?></div>
		<?php }
		else
		{
		?>
		<p>Etat des articles du sous groupe : <?php echo $sgrp;?> du groupe : <?php echo $grp;?> </p>
		<?php }
		?>
		</span></td>
		<td width="10%"><strong>Edit&eacute; le  : </strong></td>
		<td width="12%"><strong><?php echo $dateacc;?></strong></td>
	</tr>
	<tr>
		<td align="center"><span class="noir_16"><strong>Division GES </strong></span></td>
		<td><strong>Agent  : </strong></td>
		<td><span class="noir_16"><strong><?php echo $_SESSION['login'];?></strong></span></td>
	</tr>
	<tr>
		<td align="center"><span class="noir_16"><strong>Service Gestion </strong></span></td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
</table>
<br>
<?php $const=array();
if (empty($grp))
{
?>
<script language="JavaScript">
alert("Veuillez choisir le groupe des artciles a consulter ");
window.close();
</script>
<?php }
else
{
	if(empty($sgrp)) 	
		$choix1="";
	else $choix1=" and sgrcod =".$sgrp;
	$reqnb="select count(*) from art  where etatcod <> 3 and grpcod =".$grp.$choix1;
	//echo $reqart;
	$curnb= odbc_exec($cnx,$reqnb);
	$nbart= odbc_result($curnb,1);
	if($nbart >0)
	{

?>		
	<table width="100%" align="center" ><tr><td width="100%"><table cellpadding="1" cellspacing="0" border="1" width="100%">
		<tr align="center">
			<td width="10%"><span class="Libelle">Code</span></td>
			<td width="40%"><span class="Libelle">Libelle</span></td>
			<td width="20%"><span class="Libelle">R&eacute;f&eacute;rence</span></td>
			<td width="10%"><span class="Libelle">U.D</span></td>
			<td width="10%"><span class="Libelle">Qt&eacute; Ent&eacute;e</span></td>
			<td width="10%"><span class="Libelle">Qt&eacute; Consomm&eacute;e</span></td>
		</tr>
		<!--</table></td></tr></table>-->
<?php
		$reqart="select * from art  where etatcod <> 3 and grpcod =".$grp.$choix1." order by artcod";
		//echo $reqart;
		$curart= odbc_exec($cnx,$reqart);
		$i=1;
		while (odbc_fetch_row($curart))     
		{
			$codar =odbc_result($curart,1);
			$etatcod =odbc_result($curart,2);
			$artlib =odbc_result($curart,24);
			$artdcr =substr(odbc_result($curart,25),6,2).'/'.substr(odbc_result($curart,25),4,2).'/'.substr(odbc_result($curart,25),0,4);
			$typart =odbc_result($curart,26);
			$nbv =odbc_result($curart,30);
			$sa =(int) (odbc_result($curart,4));
			$ss =(int) (odbc_result($curart,5));
			$dl =odbc_result($curart,11);
			$ds =odbc_result($curart,12);
			$ud =odbc_result($curart,6);
			$domaine =odbc_result($curart,28);

			//-------
			$req_qt1="select STKENT from STK where artcod=".$codar." and magcod = 4610 and stkexe =". $_SESSION['exe'];
			//echo $req_qt1;
			$res_qt1= odbc_exec($cnx,$req_qt1);
			$qt_ent =odbc_result($res_qt1,1);

			$req_qt2="select SUM(STKSORT) from STK where artcod=".$codar." and magcod BETWEEN 4620 and 4690 and stkexe =". $_SESSION['exe'];
			//echo $req_qt1;
			$res_qt2= odbc_exec($cnx,$req_qt2);
			$qt_cons =odbc_result($res_qt2,1);

			//domaine de l'article 
			$reqdom="select * from domaine where domcod =".$domaine;
			//echo $reqdom;
			$curdom= odbc_exec($cnx,$reqdom);
			$domlib =odbc_result($curdom,2);
			$domlib1=substr($domlib,0,15);

			// libelle de l'etat
			$reqetat="select etatlib from etat where etatcod=".$etatcod;
			$curetat= odbc_exec($cnx,$reqetat);
			$etatlib =odbc_result($curetat,1);
			// libelle du type 
			switch ($typart)
			{
				case 1: $typelib="Organe";
						break;
				case 2: $typelib="Kit";
						break;
				case 3: $typelib="Pièce";
						break;
			}
			$requd="select * from udist where udcod =".$ud;
			$curud= odbc_exec($cnx,$requd );
			$row_Recordsetud = odbc_fetch_row($curud);
			if ( $row_Recordsetud != null ) 
			{
				$udlib = odbc_result($curud,2);
				$udtail = odbc_result($curud,4);
			}
			$ct=1;
			$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$codar." and refart.etatcod=1";
		//echo $reqconst;
		$curconst= odbc_exec($cnx,$reqconst );
		$row_Recordsetconst = odbc_fetch_row($curconst);
		if ( $row_Recordsetconst != null ) 
		{
			$const[$ct][1] = odbc_result($curconst,2);
			$const[$ct][2] = odbc_result($curconst,3);
			$ct=$ct+1;
			//$tail = odbc_result($curud,4);
		}
		//echo $const[1][1];
		//Fabriquant
		$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$codar." and refart.etatcod=1";
		//
		$curconst1= odbc_exec($cnx,$reqconst1);
		
		while(odbc_fetch_row($curconst1))     
		{
			$const[$ct][1] =odbc_result($curconst1,2);
			$const[$ct][2] =odbc_result($curconst1,3);
			$ct++;
			//echo $const[$ct][1];
		}
		$nbct=$ct-1;
			$i +=1;
			echo '<tr><td>'.$codar.'</td>';
			echo '<td><font size="-2">'.$artlib.'</font></td>';
			echo '<td><table>';
			for ($i=1;$i<=$nbct;$i++)
			{
				if($const[$i][1]!=NULL)
				echo '<tr><td><font size="-2">'.$const[$i][1].' : '.$const[$i][2].'</font></td></tr>';
			}
			echo '</table></td>';

			if($ud==01)					
			echo '<td align="center">'.$udlib.'</td>';
			else
			echo '<td>'.$udlib.'-'.$udtail.'</td>';
			echo '<td>'.$qt_ent.'</td>';
			echo '<td>'.$qt_cons.'</td>';
			echo'</tr>';
		}
		echo '</table>';
		}
	
	else
	{
	?>
	<table align="center"><tr><td align="center"><span class="Libelle"> Liste vide !</span></td></tr></table>
	<?php }
	}
?>
<script language="JavaScript" type="text/JavaScript">
	//window.print();
</script>
</html>