<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");

$exeacc=date("Y");
$dateacc=date("Ymd");
//echo 'droit'.$_SESSION['droit'];
//echo 'appli1'.$_SESSION['appli1'];
//echo 'appli2'.$_SESSION['appli2'];
//echo $_SESSION['cloture'].'clo';
//$exeacc=$_SESSION['exe'];
//echo $_SESSION['nomutil'];
?>
<head>
<title>Bienvenu sur SGS</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css"></head>
</head>
<body background="images/sigle.gif">
<?php 
$tabexe=array(2008,2009,2010,2011,2012,2013,2014,2015,2016,2017,2018,2019,2020,2021,2022,2023); 

if(isset($_POST['modif']))
{
	$_SESSION['exe']=$_POST['exer'];
	$req="select * from exercice where execod=".$_SESSION['exe'];
	$cur= odbc_exec($cnx,$req );
	$clo =odbc_result($cur,3);
	$_SESSION['cloture']=$clo;
	?>
	<script language="Javascript">
		 //window.location='index1.php';
	</script>
	<?php }
?>
<table width="100%" align="center">
<tr align="center">
<td width="50%"><div align="center"><span class="Titre_violet">Bienvenue</span></div></td> 
<td width="50%"><div align="center"><span class="Titre_violet"><?php echo $_SESSION['nomutil'].'    '.$_SESSION['prenomutil']; ?></span></div></td>
</tr>
</table>
<br><br><br><br>
<table width="50%" align="center">
  <tr align="center">
    <form name="exe" action="" method="post">
	  <td width="35%"> Exercice courant : <span class="Titre_violet"><?php echo $_SESSION['exe'] ;?></span></td>
      <td width="20%"><span class="Libelle"> Exercice : </span></td>
      <td width="20%"><select name="exer"> 
        
		<?php $i=0;
		for($i=0; $i<= count($tabexe); $i++)
		{						
			if($_SESSION['exe'] == $tabexe[$i])
			{
				echo " <option value=\"{$tabexe[$i]}\" selected=\"selected\">$tabexe[$i]</option>";
			}
			else
			{
				if($exeacc >= $tabexe[$i] || $exeacc <= $tabexe[$i])
				echo " <option value=\"{$tabexe[$i]}\">$tabexe[$i]</option>";	
			}
		}
		?>
	</select>
      </td>
	  <td width="25%"><input type="submit" name="modif" value="Modifier"/></td>
    </form>
  </tr>
</table>




</table>
<?php
///////////////////////////////////////////////////////////////
/// centralisation des stocks des articles
///////////////////////////////////////////////////////////////
$verif="select * from HISTMAJART where MAJDATE < '".$dateacc."'";
$curver=odbc_exec($cnx,$verif );
while ( odbc_fetch_row($curver)) 
{
	/*$codgrp= odbc_result($curver,1);
	echo 'test';
	if ($codgrp==1)
	{
	?>
	<script language="Javascript">
	alert("Voulez vous centraliser les stock ?");
	window.location='majstk.php?cod=01';
	</script>
	<?php }*/
}
/*$nbmaj=odbc_result($curver,1);
echo $nbmaj.'nb';
if($nbmaj > 0 )
{
?>
	<script language="Javascript">
	alert("Voulez vous centraliser les stock ?");
	 window.location='majstk.php';
	</script>
<?php }*/
	?>
<br>
<table align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>

</body>
</html>