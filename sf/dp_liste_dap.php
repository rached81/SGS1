<?php require("../verif1.php");
include("../connect.php");

//$dateacc =date("d/m/Y");

?>
<head>
<title>Liste DApp en cours</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">

<form name="list" action="" method="post">
<table align="center" width="100%"><tr><td> <div align="center" class="Titre_bleu">
  <?php echo "<p>Liste des demandes d'approvisionnement non encore sold&eacute;es</p>"; ?></div> 
</td>
</tr>
<tr><td>
<table width="97%">	
  <tr>
  	<td>&nbsp;</td>
  	<td align="center"><span class="Libelle"> Code </span></td>
  	<td align="center"><span class="Libelle">Exercice </span></td>
  	<td align="center"><span class="Libelle">Date </span></td>
  	<td align="center"><span class="Libelle">Type </span></td>
  </tr>
<?php $back_color = "#B5CDE6" ;                         
$back_color2= "#CCCCCC" ;                         
$bgcolor = $back_color2;
  
$req="select * from dape where etboncod < 4 order by dapexe, dapcod";
$curdap= odbc_exec($cnx,$req);
//echo $req;
//$row_Recordset1 = odbc_fetch_row($curdap);
$i=1;
while (odbc_fetch_row($curdap)) 
{
$coddap =odbc_result($curdap,1);
$exedap =odbc_result($curdap,2);
$tachcod =odbc_result($curdap,3);
$etbcod =odbc_result($curdap,4);
$joucod =odbc_result($curdap,5);
$dapdate =odbc_result($curdap,8);
$urgent =odbc_result($curdap,10);
$a=substr($dapdate,0,4);
$m=substr($dapdate,4,2);
$j=substr($dapdate,6,2);
$bgcolor==$back_color2 ? $bgcolor=$back_color : $bgcolor=$back_color2;
$checkbox="checkbox".$i;
$tab[$i]=$coddap.'-'.$exedap;
$cod[$i]="dappc".$i;
$exe[$i]="dappe".$i;
?>
  <tr bgcolor="<?php echo $bgcolor;?>">
  <td><input type=checkbox name="<?php echo $checkbox;?>" value="<?php echo $tab[$i];?>" id="<?php echo $checkbox;?>" onChange=""></td>
  	<td><?php echo $coddap;?></td>
	<td><?php echo $exedap?></td>
	<input type="hidden" name="<?php echo $cod[$i];?>" value="<?php echo $coddap;?>"/>
  	<input type="hidden" name="<?php echo $exe[$i];?>" value="<?php echo $exedap;?>"/>
	<td><?php echo $j.'/'.$m.'/'.$a;?></td>
	<td>
	<?php $reqtyp="select * from TYPACHAT where tachacod =".$tachcod;
	$curtyp= odbc_exec($cnx,$reqtyp );
	$row_Recordset2 = odbc_fetch_row($curtyp);
	if ( $row_Recordset2 != null ) 
	{
		$codtyp =odbc_result($curtyp,1);
		$nomtyp =odbc_result($curtyp,2);
	}
	echo $nomtyp;			
	?>	</td>
	</tr>
 
	<?php $i++;
	}
	$nb = $i-1;		
	?>
	
    <tr><td align="center">&nbsp;</td>
    <td align="right"><input type="button" name="valider" value="Valider" onClick="javascript:Transfert(<?php echo $nb;?>);" class="input"/></td>
    <td align="left"><input type="button" name="retour" value="Retour" onClick="javascript:Quitter();"/></td>
    <td align="left"> <input type="button" onClick="javascript:Cocher(<?php echo $nb;?>,false);" value="D&eacute;cocher Tout" class="input"> </td>
    <td align="left"><input type="button" onClick="javascript:Cocher(<?php echo $nb;?>,true);" class="input" value="Cocher Tout"></td>
  </tr>
	</table>
	</td></tr>
	</table>
	</form>
	<table align="center">
		<tr>
			<td align="center"><img src="../images/bas.gif" width="800" height="4"></td>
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