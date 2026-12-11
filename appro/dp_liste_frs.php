<?php require("../verif1.php");
include("../connect.php");

//$dateacc =date("d/m/Y");

?>
<head>
<title>Recherche fournisseurs</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body background="../images/sigle.gif">
<form name="recherche" action="" method="post">
<table align="center"> 
<tr><td colspan="5" align="center"><span class="Titre_violet">Recherche des fournisseurs </span></td>
	</tr>
<tr>
	<td colspan="2"><span class="Libelle">Nom fournisseur :</span> </td>
	<td colspan="2"><input type="text" name="nomfrs" value=""\></td>
</tr>
<tr>
	<td colspan="2"><span class="Libelle">Code fournisseur :</span> </td>
	<td colspan="2"><input type="text" name="codfrs" value=""\></td>
</tr>
<tr>
	<td colspan="2"><span class="Libelle">Domaine :</span> </td>
	<td colspan="2">
	<select name="domaine"/> <option></option>
	<?php $reqdom="select * from domaine where etatcod =1";
	//echo $reqdom;
	$curdom= odbc_exec($cnx,$reqdom );
	//$row_Recordset1 = odbc_fetch_row($curdom);
	while ( odbc_fetch_row($curdom)) 
	{
		$coddom=odbc_result($curdom,1);
		$nomdom=odbc_result($curdom,2);
		echo "<option value=\"{$coddom}\">".$coddom." - ".$nomdom."</option>";
	}
	?>	</td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><input type="submit" name="rechercher" value="Rechercher"/></td>
  <td>&nbsp;</td>
</tr>
</table>
</form>

<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
//echo 'teste';
if(isset($_POST['rechercher']))
{
//$listdap='';
$nomfrs=$_POST['nomfrs'];
$codfrs=$_POST['codfrs'];
$coddom=$_POST['domaine'];
echo $nomfrs;
if (empty($nomfrs) && empty($codfrs) && empty($coddom))
{
?>
	<script language="JavaScript">
	alert("Veuillez saisir le nom ou le code ou le domaine du fournisseur cherch&eacute; ");
	</script>
<?php }
else
{
	if(empty($nomfrs)) 	
		$choix1="";
	else	
		$choix1=" and frsnom LIKE '%".$nomfrs."%' ";
	if(empty($codfrs))	
		$choix2=""; 
	else 	
		$choix2=" and frscod =".$codfrs;
	if(empty($coddom)) 
		$choix3="";
	else
	$choix3=" and frscod in (select frscod from frsdom where domcod =".$coddom.")";
	//$cnx = odbc_connect('sgsfic','ABO17278','ABO17278');
	$req="select * from frs where etatcod=1 ".$choix1.$choix2.$choix3;
	 echo $req;
	$cur= odbc_exec($cnx,$req );
	$i=1;
	$checkbox="checkbox".$i;
	if ( odbc_fetch_row($cur) != null ) 
	{
	echo"<p>&nbsp;</p><table border=\"1\" align=\"center\" cellpadding=\"1\" cellspacing=\"0\" width=\"80%\" ><tr> <td><table>";
	echo"<tr><td width=\"20%\"><span class=\"Libelle\">Code </span></td> <td><span class=\"Libelle\">Nom</span></td> <td align=\"center\"><span class=\"Libelle\">T&eacute;l&eacute;phone</span></td> <td align=\"center\"  width=\"30%\"><span class=\"Libelle\">Fax</span></td> </tr>";
	$cod =odbc_result($cur,1);
	$nom =odbc_result($cur,2);
	$tel =odbc_result($cur,3);
	$fax =odbc_result($cur,4);
	echo '<tr bgcolor="'.$bgcolor.'"><td><input type=checkbox name="'.$checkbox.'" value="'.$cod.'" id="'.$checkbox.'" onChange="">';
	echo "</td><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$fax."</td></tr>";
	}
	while (odbc_fetch_row($cur))     
	{
		$i++;
		$checkbox="checkbox".$i;
		$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
		$cod =odbc_result($cur,1);
		$nom =odbc_result($cur,2);
		$tel =odbc_result($cur,3);
		$fax =odbc_result($cur,4);
		echo '<tr bgcolor="'.$bgcolor.'"><td><input type=checkbox name="'.$checkbox.'" value="'.$cod.'" id="'.$checkbox.'" onChange="">';
		echo "</td><td>".$cod."</td><td>".$nom."</td><td>".$tel."</td><td>".$fax."</td></tr>";
	}
	echo '</table></td></tr></table>';
	}
}
?><table align="center">
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table>
</body>
</html>
<script lang="javascript">
function Quitter()
	{
	window.close();
	}
function Transfert(nbr)
	{
	x="";
	y=new Array();
	z=new Array();
	cpt=0;
	//opener.ajout.listedapp.value = '';
	for(j=1;j<=nbr;j++)
		{	
		ch = 'checkbox' + j;
		code = 'dappc' + j;
		exe = 'dappe' + j;
		if(document.getElementById(ch).checked==true)		
			{
			cpt+=1;
			alert(document.getElementById(exe).value);
			if(cpt>1)
				{
				x+=";";				
				}
			x+=document.getElementById(ch).value;
			y[cpt]=document.getElementById(code).value;
			z[cpt]=document.getElementById(exe).value;
			//opener.ajout.coddapp1.value=document.getElementById(cod).value;
			//alert(y[cpt]);
			}
		}
	//alert(x);
	opener.ajout.coddapp1.value=x;
	//opener.ajout.dapp1.value=x;
	opener.ajout.nbr.value=cpt;
	//window.opener.location.reload();
	window.close();
	}
function Cocher(nbr,bol)
	{			
		for(i=1;i<=nbr;i++)
			{	
			ch = 'checkbox' + i;
			document.getElementById(ch).checked=bol;		
			}
			
	}
</script>