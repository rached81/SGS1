<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$exeacc=date("Y");
$dateacc =date("d/m/Y");
$dateacc1 =date("Ymd");
$exebti= $_SESSION['exe'];

$util=$_SESSION['login'];
$requtil="select SUTICOD from util where UTILOG='".$util."'";
$curutil= odbc_exec($cnx,$requtil);
$srv =odbc_result($curutil,1);

$reqprof="select profcod from util where utilog='".$_SESSION['login']."'";
$resprof= odbc_exec($cnx,$reqprof);
$profil =odbc_result($resprof,1);
?>

<head>
<title>Ajout BTI</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style  ------ -->
<link href="../css/mm_style.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
function JSAnnuler() { 
window.location = 'nouv_bti_es.php';
}
function JSRetour() { 
window.location='ges_bti.php';
}
</script>
</head>
<?php
if(isset($_POST['valider']))
{
	$codebti=$_POST['code'];
	$joubti=$_POST['jou'];
	$mag1=$_POST['magdem'];
	$mag2=$_POST['magexp'];
	$d_t=$_POST['d_t'];
	$d_t_as=substr($d_t,6,4).substr($d_t,3,2).substr($d_t,0,2);

	//ne num&eacute;rosuivant de l'opration
	$reqopr="select max(OPECOD) from OPERAT where opeexe=".$_SESSION['exe'];
	$curopr= odbc_exec($cnx,$reqopr );
	$codop =odbc_result($curopr,1);
	$codop=$codop+1;
	//cr&eacute;ation d'une operation
//	$reqopr="insert into operat values(".$codop." , '".$dateacc1."' , 'btie' , '".$login."' , 'a' , ".$_SESSION['exe'].")";
//	$reqopr="insert into operat values(5 , '20080101' , 'btie' , '".$login."' , 'a' , 2008)";
//	$curoper= odbc_exec($cnx,$reqopr);
	
	//cr&eacute;ation d'une ent&ecirc;te de D.BTI
//$req1="insert into btie values (".$codebti." , ".$_SESSION['exe']." , '".$dateacc1."' , '' , '' , ".$mag1.", ".$mag2.", ".$srv." , 1 , '".$joubti."' , ".$_SESSION['exe']." , ".$codop." , ".$_SESSION['exe'].")";
	$req1="insert into btie values (".$codebti." , ".$_SESSION['exe']." , '".$dateacc1."' , '".$d_t_as."' , '".$d_t_as."' , ".$mag1.", ".$mag2.", ".$srv." , 14 , '".$joubti."' , ".$_SESSION['exe']." , 5 , 2008)";
//echo $req1;
	$cur1= odbc_exec($cnx,$req1 );
	?>
		<script language="JavaScript">
			window.location ='nouv_bti_ds.php?code='+<?php echo $codebti;?>+'&exebti='+<?php echo $_SESSION['exe'];?>;
		</script>
<?php } ?>


<body background="../images/sigle.gif">
<form name="ajout" action="" method="post">
<table align="center" width="100%">
	<tr><td><div align="center" class="Titre_bleu">
	<p>Cr&eacute;ation de Bon de Transfert inter magasin (BTI)</p></div></td></tr>
</table>
<br>
<table width="80%" align="center"><tr><td>
<fieldset>
<legend>Ent&ecirc;te : </legend>
<table align="center" width="98%">	
	<tr>
		<td width="25%"><span class="Libelle"> Num BTI: </span></td>
		<td width="20%">
<?php 
		$req="select max(bticod) from btie where btiexe = ".$exebti;
		$curcod= odbc_exec($cnx,$req);
		$row_Recordset1 = odbc_fetch_row($curcod);
		if ( $row_Recordset1 != null ) 
		{
		$cod =odbc_result($curcod,1);
		}
		$cod=$cod+1;
?>
<input type="text" name="code1" value="<?php echo $cod;?>" disabled="disabled" size="10"/>
<input type="hidden" name="code" value="<?php echo $cod;?>"/></td>
		<td width="25%"><span class="Libelle">Date :</span> <input type="text" name="datea" value="<?php echo $dateacc; ?>" size="10" disabled="disabled"/></td>
		<td width="30%">Date transfert <input type="text" name="d_t" readonly="readonly" size="9"/>
      <a href="#" onClick=" window.open('../calandre/pop.php?frm=ajout&ch=d_t','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a></td>
	</tr>
	<tr>
		<td><span class="Libelle">Journal BTI:</span></td>
		<td><select name="jou">
				<option value="TRNS-2011">TRNS-2011</option>
			</select></td>
		<td><span class="Libelle">Exercice :</span></td>
		<td><input type="text" name="exe" size="10" value="<?php echo $_SESSION['exe'];?>" disabled="disabled"/></td>
	</tr>

	<tr>
		<td><span class="Libelle">Magasin Demandeur :</span></td>
		<td>
	<?php 
	$reqmag1="select * from svcmag where SUTICOD = ".$srv."  and MAGNUM = 1";
	//$reqmag="select * from svcmag where sutil=".$srv;
	$curmag1= odbc_exec($cnx,$reqmag1);
//	$magdem =odbc_result($curmag1,2);

//------------------------------------------------//
//		modification selection du MAG par le choix du profil				  //
/*    switch ($profil)
	{
        case 25:
            $magdem = 4610;
            break;
        case 28:
            $magdem = 4620;
            break;
        case 29:
            $magdem = 4630;
            break;
        case 30:
            $magdem = 4640;
            break;
        case 31:
            $magdem = 4650;
            break;
        case 32:
            $magdem = 4660;
            break;
        case 33:
            $magdem = 4670;
            break;
        case 34:
            $magdem = 4680;
            break;
        default:
            $magdem = "";
    }
//------------------------------------------------//
	
	echo "<input type=\"hidden\" name=\"magdem\" value=\"{$magdem }\"/>";*/
	?>
<!--<input type="text" name="magdem" value="<?php // echo $magdem;?>" size="10"/>-->

<select name="magdem">
	<option value="4620">4620</option>
	<option value="4630">4630</option>
	<option value="4640">4640</option>
	<option value="4650">4650</option>
	<option value="4660">4660</option>
	<option value="4670">4670</option>
	<option value="4680">4680</option>
	<option value="4690">4690</option>
</select>
</td>

		<td><span class="Libelle">Magasin expediteur :</span></td>
		<td><select name="magexp"/>
				<option value="4610">4610</option>
	  <?php 
//------------- uniquement le mag 4610 pour l'instanst
	/*	$reqmag="select * from svcmag where SUTICOD = ".$srv."  and MAGNUM > 1 order by magcod";
		//$reqmag="select * from svcmag where sutil=".$srv;
		$curmag= odbc_exec($cnx,$reqmag );
		while (odbc_fetch_row($curmag))     
		{
		$codmag =odbc_result($curmag,2);
		//$nommag =odbc_result($curmag,2);
		echo "<option value=\"{$codmag}\">".$codmag."</option>";			
		}*/
	  ?>
		</td>
	</tr>
</table>
</fieldset>
</td></tr>

<tr><td align="center">
	<table width="60%">
		<tr align="center">
			<td><input type="submit" name="valider" value="Valider"/></td>
			<td><input type="button" name="retour" value="Retour" onClick="Javascript:JSRetour();"/></td>
			<td><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
		</tr>
	</table>
</td></tr></table>
</form>
<table align="center">
	<tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr>
</table>
</body>