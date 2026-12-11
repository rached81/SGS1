<?php
include("../connect.php");
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
$dateacc=date('Ymd');
$aa=substr($dateacc,0,4);
$mm=substr($dateacc,4,2);
$jj=substr($dateacc,6,2);

//echo $dateacc;
//echo $jj.'/'.$mm.'/'.$aa.'///////';
$date1=date("Ymd",mktime(0,0,0,$mm,($jj-1),$aa));
//echo $dateacc;
$aa1=substr($date1,0,4);
$mm1=substr($date1,4,2);
$jj1=substr($date1,6,2);

$chercher=0;
$magjournal=0;
$datejournal=$date1;

//tester le magasin ???
$req03="select * from util where utilog='".$_SESSION['login']."'";
//echo $req2;
$cur03= odbc_exec($cnx,$req03);
$prof=odbc_result($cur03,9);
$svc=odbc_result($cur03,8);

//recherche des magasin :
$reqnbmag="select count(*) from svcmag where SUTICOD=".$svc;
$curnbmag=odbc_exec($cnx,$reqnbmag);
$nbmag=odbc_result($curnbmag,1);

$tabmag=array();
$reqmag="select * from svcmag where SUTICOD=".$svc." order by MAGCOD";
$curmag= odbc_exec($cnx,$reqmag);
$j=1;
while (odbc_fetch_row($curmag))     
{
	$tabmag[1][$j]=odbc_result($curmag,2);
	$tabmag[2][$j] =odbc_result($curmag,3);
	$j=$j+1;
}
///////////////////////////////////////

 if ($prof==3) 
 {
 $mag=' and magcod=4610 ';
 $mag1=4610;
 }
 else
  if ($prof==13) 
  {
  $mag=' and (magcod <= 02 ) ';
  $mag1= ' 1 , 2 ';
  }
  else
   if ($prof==16)
   {
    $mag=' and (magcod = 4671 ) ';
	$mag1=4671;
	}
   else
   {
    $mag=' ';
	$mag1=' ';
	}


$back_color3= "#E1E1E1" ;  
$back_color4= "#F2F2F2" ;                          
$bgcolor = $back_color4;

if(isset($_POST['chercher']))
{
$login=$_SESSION['login'];
$datejournal=substr($_POST['d'],6,4).substr($_POST['d'],3,2).substr($_POST['d'],0,2);
$datejj=$_POST['d'];
$magjournal=$_POST['mag'];
$chercher=1;
//echo 'test';

}
?>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-- -----  la feuille de style du menu ------ -->
<link href="../css/menu.css" rel="stylesheet" type="text/css">
<!-- ----- les fonctions script du menu ------ -->
<script language="javascript" src="../scripts/menu.js"></script>
<style type="text/css">
<!--
.Style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #990066;
	font-weight: bold;
}
.Style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #2F1C68;
	
}
.Style4 {
	font-size: 18px;
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #000066;
}
-->
</style>
<script language="Javascript">

function JSAnnuler() {
window.location = 'jour_mvt.php';
}

</script>
</head>
<body  bgcolor="#F4F7F7"  background="../images/sigle.gif">
<table align="center" width="100%"><tr><td> <div align="center" class="Style4">
<?php 	if ($nbmag >1 ) echo ' <p>Journal des Mouvement des magasins </p>';
		else echo ' <p>Journal des Mouvement du magasin : '.$tabmag[1][1].'</p>';
		?>
	
 
  </div></td>
</tr></table>
<form name="frm" action="" method="post">
<table align="center" width="70%" border="1" cellpadding="1"><tr><td>
<table align="center" width="100%">
<tr>
<td>Date du journal</td> <td>
<?php 
if($chercher==1)
{
?>
<input type="text" name="d" value="<?php echo $datejj;?>" maxlength="10" size="8"/>
<?php 
}
else
{
?>
<input type="text" name="d" value="<?php echo $jj1.'/'.$mm1.'/'.$aa1;?>" maxlength="10" size="8"/>

<?php 
}
?>
<a href="#" onClick=" window.open('../calandre/pop_bue.php?frm=frm&ch=d','calendrier','width=350,height=160,scrollbars=0').focus();"><img src="../images/petit_calendrier.gif" border="0"/></a>
</td><td width="10%">&nbsp;</td><td width="15%">Magasin</td>
<td width="30%">
<select name="mag"/>
<?php
for($i=1; $i<=$nbmag;$i++)
{
	if($tabmag[1][$i]==$magjournal)
	{
	?>
	<option value="<?php echo $tabmag[1][$i];?>" selected="selected"><?php echo $tabmag[1][$i];?></option>
	<?php
	}
	else
	{
	?>
	<option value="<?php echo $tabmag[1][$i];?>"><?php echo $tabmag[1][$i];?></option>
	<?php
	}
}
?>
</td>

</tr>
<tr>
<td colspan="2" align="right"><input type="submit" name="chercher" value="Chercher"/></td>
<td>&nbsp;</td>
<td colspan="2"><input type="button" name="annuler" value="Annuler" onClick="Javascript:JSAnnuler();"/></td>
</tr>
</table>
</td></tr></table>
</form>
<?php 
//echo 'phase1';
if($chercher==1)
{
		//liste des entr&eacute;es
		//echo 'phase2';
		echo '<p><strong>Journal des Mouvement du magasin : '.$magjournal.' Du  : '.$datejj.'</strong></p>';
		$req1="select count(*) from BEE where BEEXE =".$_SESSION['exe']." and BEDATE='".$datejournal."' and MAGCOD=".$magjournal;
		//echo $req1;
		$curnb1=odbc_exec($cnx,$req1);
		$nbentr=odbc_result($curnb1,1);
		if($nbentr>0)
		{
			
		?>
		<p>&nbsp;</p>
		<table border="1" align="center" width="80%">
		<tr><td colspan="7" align="center">Liste des Entr&eacute;es locales </td>
		  </tr>
		<tr>
		  <td width="10%" rowspan="2" align="center">Num</td>
		  <td width="5%" rowspan="2" align="center">Exercice</td>
		<td width="10%" rowspan="2" align="center">Etat</td>
		<td width="15%" rowspan="2" align="center">Date</td>
		<td width="70%" colspan="3" align="center">Detail</td>
		</tr>
		<tr>
		  <td align="center" width="20%">Code article </td>
		  <td align="center" width="50%">Libell&eacute;</td>
		  <td align="center" width="30%">Quantit&eacute;</td>
		</tr>
		
		<?php 
		
		$req2="select * from BEE where BEEXE =".$_SESSION['exe']." and BEDATE='".$datejournal."' and MAGCOD=".$magjournal." order by BECOD";
		
		
		//echo $req2;
		$cur1= odbc_exec($cnx,$req2);
		while (odbc_fetch_row($cur1))     
		{
			$cod =odbc_result($cur1,1);
			$exe =odbc_result($cur1,2);
			$etat =odbc_result($cur1,5);
			$reqetat='select * from ETATBON where ETBONCOD='.$etat;
					//echo $reqetat;
			$curetat= odbc_exec($cnx,$reqetat);
			$nometat=odbc_result($curetat,2);
			$datebee =odbc_result($cur1,6);
			$aa=substr($datebee,0,4);
			$mm=substr($datebee,4,2);
			$jj=substr($datebee,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$nometat."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td colspan=\"3\"><table width=\"100%\" align=\"center\">";
			$reqdet1="select * from bed where BEEXE=".$exe." and becod=".$cod;
			$curdet1= odbc_exec($cnx,$reqdet1);
			while (odbc_fetch_row($curdet1))     
			{
			$artcod =odbc_result($curdet1,4);
			$qte =(int) odbc_result($curdet1,5);
			
			$reqlib="select * from art where artcod =".$artcod;
			$curlib= odbc_exec($cnx,$reqlib );
			$row_Recordsetlib = odbc_fetch_row($curlib);
			if ( $row_Recordsetlib != null ) 
			{
				$artlib = substr(odbc_result($curlib,24),0,30);
						
			}
			echo "<tr><td width=\"30%\" align=\"center\">".$artcod."</td><td width=\"50%\" align=\"left\">".$artlib."</td><td width=\"20%\" align=\"center\">".$qte."</td></tr>";
			}
			echo "</table></td></tr>";
			
		}
		?>
		</table>
		<?php
		} 
		
		//liste des entr&eacute;es etranger 
		$req11="select count(*) from BEETRE where BEEXE =".$_SESSION['exe']." and BEDATE='".$datejournal."' and MAGCOD=".$magjournal;
		$curnb11=odbc_exec($cnx,$req11);
		$nbentretr=odbc_result($curnb11,1);
		if($nbentretr>0)
		{
			
		?>
		<p>&nbsp;</p>
		<table border="1" align="center" width="80%">
		<tr><td colspan="7" align="center">Liste des Entr&eacute;es etrang&eacute;es </td>
		  </tr>
		<tr>
		  <td width="10%" rowspan="2" align="center">Num</td>
		  <td width="5%" rowspan="2" align="center">Exercice</td>
		<td width="10%" rowspan="2" align="center">Etat</td>
		<td width="15%" rowspan="2" align="center">Date</td>
		<td width="70%" colspan="3" align="center">Detail</td>
		</tr>
		<tr>
		  <td align="center" width="20%">Code article </td>
		  <td align="center" width="50%">Libell&eacute;</td>
		  <td align="center" width="30%">Quantit&eacute;</td>
		</tr>
		<?php 
		
		$req22="select * from BEETRE where BEEXE =".$_SESSION['exe']." and BEDATE='".$datejournal."' and MAGCOD=".$magjournal." order by BECOD";
		
		
		//echo $req2;
		$cur12= odbc_exec($cnx,$req22);
		while (odbc_fetch_row($cur12))     
		{
			$cod =odbc_result($cur12,1);
			$exe =odbc_result($cur12,2);
			
			$etat =odbc_result($cur12,5);
			$reqetat='select * from ETATBON where ETBONCOD='.$etat;
					//echo $reqetat;
			$curetat= odbc_exec($cnx,$reqetat);
			$nometat=odbc_result($curetat,2);
			$datebee =odbc_result($cur12,6);
			$aa=substr($datebee,0,4);
			$mm=substr($datebee,4,2);
			$jj=substr($datebee,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$nometat."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td colspan=\"3\"><table width=\"100%\" align=\"center\">";
			$reqdet1="select * from beetrd where BEEXE=".$exe." and becod=".$cod;
			$curdet1= odbc_exec($cnx,$reqdet1);
			while (odbc_fetch_row($curdet1))     
			{
			$artcod =odbc_result($curdet1,4);
			$qte =(int) odbc_result($curdet1,5);
			$reqlib="select * from art where artcod =".$artcod;
			$curlib= odbc_exec($cnx,$reqlib );
			$row_Recordsetlib = odbc_fetch_row($curlib);
			if ( $row_Recordsetlib != null ) 
			{
				$artlib = substr(odbc_result($curlib,24),0,30);
						
			}
			echo "<tr><td width=\"30%\" align=\"center\">".$artcod."</td><td width=\"50%\" align=\"left\">".$artlib."</td><td width=\"20%\" align=\"center\">".$qte."</td></tr>";
			}
			echo "</table></td></tr>";
			
		}
		?>
		</table>
		<?php
		} 
		//liste des sorties
		$req3="select count(*) from Bcne where BCNexe =".$_SESSION['exe']." and BCNDVAL='".$datejournal."' and MAGCOD=".$magjournal;
		//echo $req3;
		$curnb3=odbc_exec($cnx,$req3);
		$nbsort=odbc_result($curnb3,1);
		if($nbsort>0)
		{
			
		?>
		<p>&nbsp;</p>
		<table border="1" align="center" width="80%">
		<tr><td colspan="7" align="center">Liste des Consommations normales </td>
		  </tr>
		<tr>
		  <td width="10%" rowspan="2" align="center">Num</td>
		  <td width="5%" rowspan="2" align="center">Exercice</td>
		<td width="10%" rowspan="2" align="center">Etat</td>
		<td width="15%" rowspan="2" align="center">Date</td>
		<td width="70%" colspan="3" align="center">Detail</td>
		</tr>
		<tr>
		  <td align="center" width="20%">Code article </td>
		  <td align="center" width="50%">Libell&eacute;</td>
		  <td align="center" width="30%">Quantit&eacute;</td>
		</tr>
		
		<?php 
		
		$req32="select * from  Bcne where BCNexe =".$_SESSION['exe']." and BCNDVAL='".$datejournal."' and MAGCOD=".$magjournal." order by BCNCOD";
		
		
		//echo $req32;
		$cur32= odbc_exec($cnx,$req32);
		while (odbc_fetch_row($cur32))     
		{
			$cod =odbc_result($cur32,1);
			$exe =odbc_result($cur32,2);
			$etat =odbc_result($cur32,5);
			$reqetat='select * from ETATBON where ETBONCOD='.$etat;
					//echo $reqetat;
			$curetat= odbc_exec($cnx,$reqetat);
			$nometat=odbc_result($curetat,2);
			$datebee =odbc_result($cur32,4);
			$aa=substr($datebee,0,4);
			$mm=substr($datebee,4,2);
			$jj=substr($datebee,6,2);
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$exe."</td><td>".$nometat."</td><td>".$jj.'/'.$mm.'/'.$aa."</td><td colspan=\"3\"><table width=\"100%\" align=\"center\">";
			$reqdet1="select * from bcnd where BcnEXE=".$exe." and bcncod=".$cod;
			$curdet1= odbc_exec($cnx,$reqdet1);
			while (odbc_fetch_row($curdet1))     
			{
			$artcod =odbc_result($curdet1,3);
			$qte =(int) odbc_result($curdet1,6);
			$reqlib="select * from art where artcod =".$artcod;
			$curlib= odbc_exec($cnx,$reqlib );
			$row_Recordsetlib = odbc_fetch_row($curlib);
			if ( $row_Recordsetlib != null ) 
			{
				$artlib = substr(odbc_result($curlib,24),0,30);
						
			}
			echo "<tr><td width=\"30%\" align=\"center\">".$artcod."</td><td width=\"50%\" align=\"left\">".$artlib."</td><td width=\"20%\" align=\"center\">".$qte."</td></tr>";
			}
			echo "</table></td></tr>";
			
		}
		?>
		</table>
		<?php
		} 
		
		//liste des Articles en alert
		$req4="select count(*) from HISTALERT where ALEEXE =".$_SESSION['exe']." and ALEDATE='".$datejournal."' and ARTCOD in(select artcod from artmag where MAGCOD=".$magjournal.") and ETATCOD=1";
		//echo $req4;
		$curnb4=odbc_exec($cnx,$req4);
		$nbalert=odbc_result($curnb4,1);
		if($nbalert>0)
		{
			
		?>
		<p>&nbsp;</p>
		<table border="1" align="center" width="80%">
		<tr><td colspan="5" align="center" bgcolor="#FF0000"><strong>Liste des articles en alert </strong></td>
		  </tr>
		<tr>
		<td width="20%" align="center">Code</td>
		<td width="50%" align="center">Designation</td>
		<td width="10%" align="center">Sequence</td>
		<td width="10%" align="center">Stock actuel </td>
		<td width="10%" align="center">Stock alert </td>
		</tr>
		
		
		<?php 
		
		$req42="select * from  HISTALERT where ALEEXE =".$_SESSION['exe']." and ALEDATE='".$datejournal."' and  ARTCOD in(select artcod from artmag where MAGCOD=".$magjournal.") and ETATCOD=1 order by ARTCOD";
		
		
		//echo $req42;
		$cur42= odbc_exec($cnx,$req42);
		while (odbc_fetch_row($cur42))     
		{
			$cod =odbc_result($cur42,1);
			$exe =odbc_result($cur42,4);
			$seq =odbc_result($cur42,3);	
			
			$datehist =odbc_result($cur42,2);
			$aa=substr($datehist,0,4);
			$mm=substr($datehist,4,2);
			$jj=substr($datehist,6,2);
			$reqart="select * from art where artcod=".$cod;
			$curart= odbc_exec($cnx,$reqart);
			$artlib=odbc_result($curart,24);
			$artsa= (int) odbc_result($curart,4);
			
			$reqstk="select sum(STKACT) from stk where artcod=".$cod ." and stkexe=".$_SESSION['exe'];
			$curstk= odbc_exec($cnx,$reqstk);
			$artstk=(int) odbc_result($curstk,1);
			
			$bgcolor==$back_color4 ? $bgcolor=$back_color3 : $bgcolor=$back_color4;
			echo "<tr bgcolor=\"".$bgcolor."\"><td>".$cod."</td><td>".$artlib."</td><td>".$seq."</td><td>".$artstk."</td><td>".$artsa."</td></tr>";
			
		}
		?>
		</table>
		<?php
		} 
	
}
?>
<tr><td></font><table align="center">
<tr>
<td>&nbsp;</td></tr>
<tr>
<td align="center">
<img src="../images/bas.gif" width="800" height="4"></td>
</tr>
</table></body>
</html>