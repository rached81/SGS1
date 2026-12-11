<?php require("../verif1.php");
require("../menu1.php");
require("../timer.php");
include("../connect.php");
$exe1=$_SESSION['exe'];
$exeact=date("Y")-2;
?>
<head>
<title>Gestion des Exercices</title>
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body  background="../images/sigle.gif">
<table align="center" width="80%">
	<tr><td> <div align="center" class="Titre_bleu"><p>Gestion des exercices</p><br></div></td></tr>
</table>

<tr><td>
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr><td>
	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%">
	<tr><td align="center"> 	
			<table width="100%">
			<tr>
			  <td  align="center"><span class="Titre_violet">Liste des exercices </span></td>
			</tr>
			<tr>
			<td align="center">
			<?php 
			$back_color = "#B5CDE6" ;                         
			$back_color2= "#CCCCCC" ;                         
			$bgcolor = $back_color2;
			$back_color3= "#DE9FF9";
			$back_color4= "#D8CBFE";
			$req="select * from exercice order by execod ";
			//echo $req;
			$cur= odbc_exec($cnx,$req );
			if ( odbc_fetch_row($cur) != null ) 
			{
			echo"<table width=\"100%\">";
			echo"<tr class=\"Style9\"> <td width=\"20%\"> <div align=\"center\" class=\"Libelle\"><div align=\"center\">Exercice </div></div></td> <td width=\"30%\"> <div align=\"center\" class=\"Libelle\"><div align=\"center\">Cloture</div></div></td><td width=\"20%\"  class=\"Libelle\"><div align=\"center\">Date cr&eacute;ation </div></td><td>&nbsp;</td></tr>";
		
			$cod =trim(odbc_result($cur,1));
			$datecr =substr(odbc_result($cur,2),6,2).'-'.substr(odbc_result($cur,2),4,2).'-'.substr(odbc_result($cur,2),0,4);
			//echo 'code'.$cod;
			$clo =odbc_result($cur,3);
			//echo $clo.'<br>';
			if($cod<=$exeact)
			echo "<tr bgcolor='".$back_color2."'><td>".$cod."</td><td>Clotur&eacute;</td><td>".$datecr."</td><td>Transmettre</td></tr>";
			else
			{
				if($clo==1)
				{
					//exercice non clotur&eacute;
					if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
					echo "<tr bgcolor='".$back_color2."'><td>".$cod."</td><td>Clotur&eacute;</td><td>".$datecr."</td><td><a href=\"trans_exe.php?cod=".$cod."\"><font size=\"2\">[Transmettre]</font></a></td></tr>";
					//exercice clotur&eacute;
					else
					echo "<tr bgcolor='".$back_color2."'><td>".$cod."</td><td>Clotur&eacute;</td><td>".$datecr."</td><td>Transmettre</td></tr>";
				}
				else
				{
					if($clo==2)
					{
						//exercice non clotur&eacute;
						if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
						echo "<tr bgcolor='".$back_color."'><td>".$cod."</td><td>En transmission</td><td>".$datecr."</td><td><a href=\"ouv_exe.php?cod=".$cod."&mag=4610\"><font size=\"2\">[Ouvrir]</font></a> / <a href=\"clo_exe.php?cod=".$cod."\"><font size=\"2\">[Cloturer]</font></a></td></tr>";
						//exercice clotur&eacute;
						else
						echo "<tr bgcolor='".$back_color."'><td>".$cod."</td><td>En transmission</td><td>".$datecr."</td><td>Ouvrir/ Cloturer</td></tr>";
						
					}
					else
					{
						if($clo==3)
						{
							//exercice non clotur&eacute;
							if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
							echo "<tr bgcolor='".$back_color3."'><td>".$cod."</td><td>Ouvert</td><td>".$datecr."</td><td><a href=\"trans_exe.php?cod=".$cod."\"><font size=\"2\">[Transmettre]</font></a></td></tr>";
							//exercice clotur&eacute;
							else
							echo "<tr bgcolor='".$back_color3."'><td>".$cod."</td><td>Ouvert</td><td>".$datecr."</td><td>Transmettre</td></tr>";
						}
						else
						{
						//exercice non clotur&eacute;
						if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
						echo "<tr bgcolor='".$back_color4."'><td>".$cod."</td><td> -- </td><td>".$datecr."</td><td><a href=\"ouv_exe.php?cod=".$cod."&mag=4610\"><font size=\"2\">[Ouvrir]</font></a></td></tr>";
						//exercice clotur&eacute;
						else
						echo "<tr bgcolor='".$back_color4."'><td>".$cod."</td><td> -- </td><td>".$datecr."</td><td>Ouvrir</td></tr>";
						}
					}
				}
			}
									
		while (odbc_fetch_row($cur))     
		{
		$cod =trim(odbc_result($cur,1));
			$datecr =substr(odbc_result($cur,2),6,2).'-'.substr(odbc_result($cur,2),4,2).'-'.substr(odbc_result($cur,2),0,4);
			//echo 'code'.$cod;
			$clo =odbc_result($cur,3);
			//echo $clo.'<br>';
			if($cod<=$exeact)
			echo "<tr bgcolor='".$back_color2."'><td>".$cod."</td><td>Clotur&eacute;</td><td>".$datecr."</td><td>Transmettre</td></tr>";
			else
			{
				if($clo==1)
				{
					//exercice non clotur&eacute;
					if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
					echo "<tr bgcolor='".$back_color2."'><td>".$cod."</td><td>Clotur&eacute;</td><td>".$datecr."</td><td><a href=\"trans_exe.php?cod=".$cod."\"><font size=\"2\">[Transmettre]</font></a></td></tr>";
					//exercice clotur&eacute;
					else
					echo "<tr bgcolor='".$back_color2."'><td>".$cod."</td><td>Clotur&eacute;</td><td>".$datecr."</td><td>Transmettre</td></tr>";
				}
				else
				{
					if($clo==2)
					{
						//exercice non clotur&eacute;
						if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
						echo "<tr bgcolor='".$back_color."'><td>".$cod."</td><td>En transmission</td><td>".$datecr."</td><td><a href=\"ouv_exe.php?cod=".$cod."&mag=4610\"><font size=\"2\">[Ouvrir]</font></a> / <a href=\"clo_exe.php?cod=".$cod."\"><font size=\"2\">[Cloturer]</font></a></td></tr>";
						//exercice clotur&eacute;
						else
						echo "<tr bgcolor='".$back_color."'><td>".$cod."</td><td>En transmission</td><td>".$datecr."</td><td>Ouvrir/ Cloturer</td></tr>";
						
					}
					else
					{
						if($clo==3)
						{
							//exercice non clotur&eacute;
							if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
							echo "<tr bgcolor='".$back_color3."'><td>".$cod."</td><td>Ouvert</td><td>".$datecr."</td><td><a href=\"trans_exe.php?cod=".$cod."\"><font size=\"2\">[Transmettre]</font></a></td></tr>";
							//exercice clotur&eacute;
							else
							echo "<tr bgcolor='".$back_color3."'><td>".$cod."</td><td>Ouvert</td><td>".$datecr."</td><td>Transmettre</td></tr>";
						}
						else
						{
						//exercice non clotur&eacute;
						if(($_SESSION['cloture']==2)||($_SESSION['cloture']==3))
						echo "<tr bgcolor='".$back_color4."'><td>".$cod."</td><td> -- </td><td>".$datecr."</td><td><a href=\"ouv_exe.php?cod=".$cod."&mag=4610\"><font size=\"2\">[Ouvrir]</font></a></td></tr>";
						//exercice clotur&eacute;
						else
//-----
						echo "<tr bgcolor='".$back_color4."'><td>".$cod."</td><td> -- </td><td>".$datecr."</td><td><a href=\"ouv_exe.php?cod=".$cod."&mag=4610\"><font size=\"2\">[Ouvrir]</font></a></td></tr>";
						//echo "<tr bgcolor='".$back_color4."'><td>".$cod."</td><td> -- </td><td>".$datecr."</td><td>Ouvrir</td></tr>";
						}
					}
				}
			}	
		}
				echo"</table></td></tr>";
			
		}
		else
		{
		echo"<table width=\"80%\"><tr><td align=\"center\">Liste vide ! </td></tr></table>";
		}
?>
			</td>
			</tr>
			<tr>
			
			</tr></table>
		</td>
	</tr>
	</table>
</td></tr>
</table>
</td></tr></table>

</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>