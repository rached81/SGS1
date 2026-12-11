<?php //@session_start();

require("../verif1.php");
//require("../menu1.php");
//require("../timer.php");
include("../connect.php");
$nom="";
$code1="";
$ref="";
$cherche=0;
$choix1="";
$choix2="";
$choix3="";
$magexp=$_REQUEST['mag'];
//echo 'ajout'.$nbajout;
if(isset($_POST['chercher']))
{
		$nom=$_POST["nom"];
		$code1=$_POST["code1"];
		$ref=$_POST["ref"];
		$cherche=1;
		if (empty($nom) && empty($code1) && empty($ref))
		{
		$cherche=0;
	
		?>
			<script language="JavaScript">
			alert("Veuillez saisir le nom ou le code ou la r&eacute;f&eacute;rence de l'article cherch&eacute; ");
			</script>
			<?php }
		else
		{
			$cherche=1;
			if(empty($nom)) 	
				$choix1="";
			else	
				$choix1=" and UPPER(artlib) LIKE '".strtoupper($nom)."%' ";
			if(empty($code1))	
				$choix2=""; 
			else 	
				$choix2=" and artcod =".$code1;
			if(empty($ref)) 
				$choix3="";
			else
				$choix3=" and artcod in (select distinct(artcod) from refart where etatcod=1 and ref like'%".$ref."%')";
			//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');*
		}
}

//********************************************************
//tester si il a choisi un article ou non

if(isset($_POST['valider']))
{
	//echo 'ccc';
	isset($_POST["cheqart"]) ? $codeart = $_POST["cheqart"] : $codeart = '0';
	if($codeart != '0')
	{
	////remplir la zonne cod et fermer la pop.
	?>
	<script language="JavaScript">
	//alert('code<?php //echo $codeart;?>');
	 window.opener.document.ajout.cod.value = <?php echo $codeart;?>;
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
<title>Choix Article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<script language="Javascript">

function JSAnnuler()
{
 window.close();
}
</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <p>Recherche d' articles</p>
  <p>&nbsp;</p>
</div></td>
</tr>
<tr><td>
<table width="60%" border="0" align="center" cellpadding="0" cellspacing="0">
  
<tr><td>
	<table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" height="40%">
	<tr><td> 
			<form name="ajout" action="" method="post">	
			<table width="100%">
			<tr><td colspan="3" align="center"><span class="Titre_violet">Recherche d'article </span></td>
			</tr>
			<tr>
			<td colspan="3">&nbsp;</td>
			</tr>
			<tr>			
			<td width="43%"><span class="Libelle">Nom article :</span> </td>
			<td colspan="2"><input type="text" name="nom" value="<?php echo $nom;?>" size="20" maxlength="40"\></td>
			</tr>
			<tr>
			  <td><span class="Libelle">Code article :</span></td>
			  <td colspan="2"><input type="text" name="code1" size="20" value="<?php echo $code1;?>" maxlength="8" onKeyPress="if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)) { event.returnValue = false;} if((event.keyCode < 46) || (event.keyCode > 57) || (event.keyCode == 47)){ return false;}"\></td>
			</tr>
			<tr>
			  <td><span class="Libelle">R&eacute;f&eacute;rence article :</span></td>
			  <td colspan="2"><input type="text" name="ref" size="20" value="<?php echo $ref;?>" maxlength="14"\></td>
			  </tr>
			<tr>
			  <td>&nbsp;</td>
		<td><input type="submit" name="chercher" value="Chercher"\></td>
		<td><input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"\></td>
			  </tr>
			</table>
		
	</table>
</td></tr>
</table>
</td></tr>
</table>
<?php $back_color3= "#E1E1E1" ;  
	$back_color4= "#F2F2F2" ;                          
	$bgcolor = $back_color4;
	if($cherche>0)
	{
			$req="select * from art where ETATCOD <> 3 ".$choix1.$choix2.$choix3." and artcod in (select artcod from artmag where magcod=".$magexp.") order by artcod";
			// echo $req;
			$cur= odbc_exec($cnx,$req );
			//$row_Recordset1 = odbc_fetch_row($cur);
			if ( odbc_fetch_row($cur) != null ) 
			{
				$stkact =0;
				echo'<p>&nbsp;</p><table border="1" align="center" cellpadding="1" cellspacing="0" width="100%" ><tr><td width="100%"><table border="0" width="100%">';
				echo"<tr align='center'>
				<td width='5%'>&nbsp;</td><td width='10%'><span class=\"Libelle\">Code</span></td>
				<td width='5%'><span class=\"Libelle\">Cl&eacute;</span></td>
				<td width='45%'><span class=\"Libelle\">Nom</span></td>
				<td width='20%'>R&eacute;f&eacute;rence</td><td width='10%'><span class=\"Libelle\">Stock</span></td></tr>";
				$cod =odbc_result($cur,1);
				$v2 =odbc_result($cur,21);
				//$dcr =odbc_result($cur,25);
				$v4 =odbc_result($cur,24);
				$ct=1;
				$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$cod." and refart.etatcod=1";
				//echo $reqconst;
				$curconst= odbc_exec($cnx,$reqconst );
				$row_Recordsetconst = odbc_fetch_row($curconst);
				if ( $row_Recordsetconst != null ) 
				{
					$const[$ct][1] = odbc_result($curconst,2);
					$const[$ct][2] = trim(odbc_result($curconst,3));
					$const[$ct][3] =odbc_result($curconst,1);
					$ct=$ct+1;
					//$tail = odbc_result($curud,4);
				}
				//echo $const[1][1];
				//Fabriquant
				$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$cod." and refart.etatcod=1";
				//
				$curconst1= odbc_exec($cnx,$reqconst1);
				
				while(odbc_fetch_row($curconst1))     
				{
					$const[$ct][1] =odbc_result($curconst1,2);
					$const[$ct][2] =trim(odbc_result($curconst1,3));
					$const[$ct][3] =odbc_result($curconst1,1);
					$ct++;
					//echo $const[$ct][1];
				}
				$nbct=$ct-1;
				
				//$a=substr($dcr,0,4);
				//$m=substr($dcr,4,2);
				//$j=substr($dcr,6,2);
				//echo $j."/".$m."/".$a;
				//***************************************************
				// calcul du stock de larticle dans le magasin en question !!
				$reqstk="select STKACT from stk where artcod =".$cod." and stkexe=".$_SESSION['exe']." and magcod=".$magexp;
				$curstk=odbc_exec($cnx,$reqstk);
				$stkact=odbc_result($curstk,1);
				//***************************************************
				$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				if($stkact > 0)
				{
					echo '<tr bgcolor="'.$bgcolor.'"><td><input type=radio name="cheqart" value="'.$cod.'" id="checkbox"></td><td>'.$cod.'</td><td>'.$v2.'</td><td>'.$v4.'</td><td><table>';
					for ($i=1;$i<=$nbct;$i++)
					{
						echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';
					}
					echo '</table></td><td  align="right">'.(int) $stkact.'</td></tr>';
				}
				else
				{
					echo '<tr bgcolor="#B5CDE6"><td><input type=radio name="cheqart" value="'.$cod.'" id="checkbox" disabled="disabled" ></td><td>'.$cod.'</td><td>'.$v2.'</td><td>'.$v4.'</td><td><table>';
					for ($i=1;$i<=$nbct;$i++)
					{
						echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';
					}
					echo '</table></td><td align="center">en rupture</td></tr>';

				}
				
				while (odbc_fetch_row($cur))     
				{
					
					$cod =odbc_result($cur,1);
					$v2 =odbc_result($cur,21);
					//$dcr =odbc_result($cur,25);
					$v4 =odbc_result($cur,24);
					$ct=1;
				$reqconst="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='v' and const.constcod= refart.constcod and refart.artcod=".$cod." and refart.etatcod=1";
				//echo $reqconst;
				$curconst= odbc_exec($cnx,$reqconst );
				$row_Recordsetconst = odbc_fetch_row($curconst);
				if ( $row_Recordsetconst != null ) 
				{
					$const[$ct][1] = odbc_result($curconst,2);
					$const[$ct][2] = trim(odbc_result($curconst,3));
					$const[$ct][3] =odbc_result($curconst,1);
					$ct=$ct+1;
					//$tail = odbc_result($curud,4);
				}
				//echo $const[1][1];
				//Fabriquant
				$reqconst1="select const.constcod, const.constnom, refart.ref from const, refart where consttyp='p' and const.constcod= refart.constcod and refart.artcod=".$cod." and refart.etatcod=1";
				//
				$curconst1= odbc_exec($cnx,$reqconst1);
				
				while(odbc_fetch_row($curconst1))     
				{
					$const[$ct][1] =odbc_result($curconst1,2);
					$const[$ct][2] =trim(odbc_result($curconst1,3));
					$const[$ct][3] =odbc_result($curconst1,1);
					$ct++;
					//echo $const[$ct][1];
				}
				$nbct=$ct-1;
				
					//$a=substr($dcr,0,4);
					//$m=substr($dcr,4,2);
					//$j=substr($dcr,6,2);
				//***************************************************	
					// calcul du stock de larticle dans le magasin en question !!
				$reqstk="select STKACT from stk where artcod =".$cod." and stkexe=".$_SESSION['exe']." and magcod=".$magexp;
				$curstk=odbc_exec($cnx,$reqstk);
				$stkact=odbc_result($curstk,1);
				//***************************************************
					$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
				//echo $j."/".$m."/".$a;
				if($stkact > 0)
				{
					echo '<tr bgcolor="'.$bgcolor.'"><td><input type=radio name="cheqart" value="'.$cod.'" id="checkbox"></td><td>'.$cod.'</td><td>'.$v2.'</td><td>'.$v4.'</td><td><table>';
					for ($i=1;$i<=$nbct;$i++)
					{
						echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';
					}
					echo '</table></td><td  align="right">'.(int) $stkact.'</td></tr>';
				}
				else
				{
					echo '<tr bgcolor="#B5CDE6"><td><input type=radio name="cheqart" value="'.$cod.'" id="checkbox" disabled="disabled" ></td><td>'.$cod.'</td><td>'.$v2.'</td><td>'.$v4.'</td><td><table>';
					for ($i=1;$i<=$nbct;$i++)
					{
						echo '<tr><td>'.$const[$i][1].':</td><td>'.$const[$i][2].'</td></tr>';
					}
					echo '</table></td><td align="center">en rupture</td></tr>';

					}
				}
					
				echo"</table></td></tr>";
				?>
				<tr><td><input type="submit" name="valider" value="Valider"/>&nbsp; &nbsp; &nbsp; 
				<input type="button" name="annuler" value="Annuler" onClick="javascript:JSAnnuler();"/></td>
				</tr></table>
				<?php 
			}
			else
			echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"50%\"><tr><td align=\"center\">Article inexistant ! </tr></table>";
		}
	
?>
</form>
</font>
<br>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>
</html>