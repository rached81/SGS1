<?php
include("connect.php");
require("menu.php");
require("verif.php");
require("timer.php");
$exeacc=date("Y");
$dateacc=date("Ymd");
//echo 'droit'.$_SESSION['droit'];
//echo 'appli1'.$_SESSION['appli1'];
//echo 'appli2'.$_SESSION['appli2'];
//echo $_SESSION['cloture'].'clo';
?>
<head>
<title>Bienvenu sur SGS</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- -----  la feuille de style  ------ -->
<link href="css/mm_style.css" rel="stylesheet" type="text/css"></head>
</head>
<body background="images/sigle.gif">
<?php 
//$exeacc=$_SESSION['exe'];
//echo $_SESSION['nomutil'];
$tabexe=array(2008,2009,2010,2011,2012,2013,2014,2015);
if(isset($_POST['modif']))
{
	$_SESSION['exe']=$_POST['exer'];
	$req="select * from exercice where execod=".$_SESSION['exe'];
	$cur= odbc_exec($cnx,$req );
	$clo =odbc_result($cur,3);
	$_SESSION['cloture']=$clo;
	//echo $clo;
	?>
	<script language="Javascript">
		 //window.location='index1.php';
	</script>
	<?php }
//echo $_SESSION['exe'];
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
		for($i=0; $i<=8; $i++)
		{						
			if($_SESSION['exe'] == $tabexe[$i])
			{
				echo " <option value=\"{$tabexe[$i]}\" selected=\"selected\">$tabexe[$i]</option>";
			}
			else
			{
				if($exeacc >= $tabexe[$i] )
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
<br>
<table align="center"><tr><td align="center"><img src="images/bas.gif" width="800" height="4"></td></tr></table>
</body>
</html>