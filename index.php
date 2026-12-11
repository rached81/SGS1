<?php
session_unset ();
@session_start();
include("connect.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Syst&egrave;me de gestion des Stocks : SGS </title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<script language="JavaScript" type="text/JavaScript">
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

var date = new Date;
var delta = Math.round((<?php echo (time() * 1000);?> - date.getTime()) / 1000);
function Timer() {
	var days = new Array ("Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi");
	var months = new Array ("Janvier","Février","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","Décembre");

	date = new Date;
	date.setTime(date.getTime() + delta*1000);
	var hour = date.getHours();
	var min = date.getMinutes();
	var sec = date.getSeconds();
	var day = days[date.getDay()];
	var day_number = date.getDate();
	var month = months[date.getMonth()];
	var annee= date.getFullYear();
	if (sec < 10) sec = "0" + sec;
	if (min < 10) min = "0" + min;
	if (hour < 10) hour = "0" + hour;

	var datetime = day + " " + day_number + " " + month + " "+ annee +"   " + hour + ":" + min + ":" + sec;

	if (document.getElementById) {
		document.getElementById("datetime").innerHTML = datetime;
	}
}

go_visibility = new Array;
function goblink() {
	if(document.getElementById && document.all)
	{
		blink_tab = document.getElementsByTagName('blink');
		for(a=0;a<blink_tab.length;a++) {
			if(go_visibility[a] != "visible")
			go_visibility[a] = "visible";
			else
			go_visibility[a] = "hidden";
			blink_tab[a].style.visibility=go_visibility[a];
		}
	}
}
function Biper() {
	Timer();
	goblink();	
	setTimeout("Biper()", 1000);	
}

window.onload = Biper;
</script>
</head>
<body>

<table align="center" width="100%"> 
<tr align="center">
	<td width="20%"><img src="images/logo_stt.gif" width="112" height="112"></td>
	<td width="60%" align="center"><font color="#AABBFF" size="7" face="Georgia, Times New Roman, Times, serif">Système de gestion du stock </font></td>
	<td width="20%"><font color="#006699" size=\"2\" face=\"Times New Roman, Times, serif\">
	  <center>  <b>
	  <span id="datetime"></span></b> </center> </font></td>
</tr>
</table>
<?php
$exe=date("Y");
if(isset($_POST['envoyer'] ))
{
	$login=$_REQUEST["login"];
	$passwd=$_REQUEST["passwd"];
	if (empty($login)||empty($passwd))
	{
		?>
		<script language="JavaScript">
		alert("Veuillez vérifier le login et le mot de passe ");
		</script>
		<?php }
	else
	{
		//echo md5($passwd);
		$req="select utinom, utipnom, profcod from util where utilog = '".$login."' and utipwd = '".md5($passwd)."' and etatcod=1";
		$cur= odbc_exec($cnx,$req );
		$row_Recordset1 = odbc_fetch_row($cur);
		if ( $row_Recordset1 != null ) 
		{
			//les variables de session
			$nomu =odbc_result($cur,1);
     		        $prenomu =odbc_result($cur,2);
			$prof =odbc_result($cur,3);
			$_SESSION['login'] = $login;
			$_SESSION['passwd'] = $passwd;
			$_SESSION['nomutil'] = $nomu;
			$_SESSION['profil'] = $prof;
			$_SESSION['prenomutil'] = $prenomu;
			$_SESSION['exe'] = $exe;
			$reqexe="select * from exercice where execod=".$_SESSION['exe'];
			$curexe= odbc_exec($cnx,$reqexe );
			$clo =odbc_result($curexe,3);
			$_SESSION['cloture']=$clo;
			//echo $_SESSION['cloture'].'clo';
			//echo $_SESSION['login'];
			/*********************************************************************/
			// la variable session des droit de l'utilisateur
			$nbmenu=0;
			$tabdroit=array();
			$tabappli=array();
			$req1="select profcod from util where utilog='".$login."'";
			$cur1= odbc_exec($cnx,$req1);
			$prf =odbc_result($cur1,1);
			$nbmenu=0;
			$reqparent="select APPLICOD from applicat where applipar=0 order by applicod ";
			$curparent= odbc_exec($cnx,$reqparent );
			$i=1;
			$j=1;
			while (odbc_fetch_row($curparent))     
			{	
				$codappli =odbc_result($curparent,1);
				//$libappli =odbc_result($curparent,2);
				$req2="select count(*) from droit where profcod=".$prf." and applicod in (select applicod from applicat where applipar =".$codappli." )";
				$cur2= odbc_exec($cnx,$req2);
				$tabappli[$i][1] =odbc_result($cur2,1);
				//$reqnbm="select count(*) from applicat where applipar=".$codappli;
				//$curnbm= odbc_exec($cnx,$reqnbm);
				//$tabappli[$i][2] =odbc_result($curnbm,1);
				$reqmodule="select APPLICOD from applicat where applipar=".$codappli." order by applicod";
				$curmodule= odbc_exec($cnx,$reqmodule );
				$k=1;
				while (odbc_fetch_row($curmodule))     
				{	
					//$tabdroit[$j]='';
					$codmodule =odbc_result($curmodule,1);
					$reqdd="select count(*) from droit where profcod=".$prf." and applicod =".$codmodule;
					$curdd= odbc_exec($cnx,$reqdd);
					$tabdroit[$j] =odbc_result($curdd,1);
					//echo $j.'/'.$tabdroit[$j].'app'.$codmodule.'/prf/'.$prf.'//';
					$j+=1;
					$k+=1;
					//echo $i.'app';
				}
				$tabappli[$i][2] =$k-1;
				$i+=1;			
			}
			$dd=$tabdroit[1];
			$app1=$tabappli[1][1];
			$app2=$tabappli[1][2];
			//echo 'j'.$j;
			for($cc=1; $cc<$j; $cc++)
			{
				$dd=$dd.';'.$tabdroit[$cc];				
			}
			for($cc=1; $cc<$i; $cc++)
			{
				$app1=$app1.';'.$tabappli[$cc][1];
			}
			for($cc=1; $cc<$i; $cc++)
			{
				$app2=$app2.';'.$tabappli[$cc][2];
			}
			$_SESSION['droit']=$dd;
			$_SESSION['appli1']=$app1;
			$_SESSION['appli2']=$app2;
			/*********************************************************************************/
			?>
			 <script language="Javascript">
			 window.location='acceuil/index1.php';
			 </script>
			<?php }
		else
		{
			?>
			<script language="JavaScript">
			alert("Utilisateur inconnu");
			</script>
			<?php }
	}

}
?>
<br><br><br><br><br><br>
<table width="60%" align="center" border="0" cellspacing="0">
	<tr>
		<td background="images/BG_01HG.gif" width="3"></td>
		<td background="images/BG_01HC.gif" height="35"></td>
		<td background="images/BG_01HD.gif" width="3"></td>
	</tr>
		<td background="images/BG_01MG.gif" style="background-repeat:repeat-y"></td>
		<td>
<!--     le contenu de la page    -->
<table align="center" width="100%">
<tr>
<td align="center">
<form method="post" action="" name="frm1">
  <table border="0" align="center" cellpadding="0" cellspacing="0" width="100%" bgcolor="#FFFFFF">
    <tr> 
      <td colspan="4">&nbsp;</td>
    </tr>
    <tr>
    	<td width="20%"></td> 
      <td width="25%"><div align="right"><strong><font color="#006699" size="2" face="Verdana, Arial, Helvetica, sans-serif">Login : </font><font color="#006699" size="2" face="Verdana, Arial, Helvetica, sans-serif"></font></strong></div></td>
	  <td width="10%">&nbsp;</td>
      <td width="25%" align="center"><strong><font color="#0000FF" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
        <input type="text" name="login" size="23">
        </font></strong></td>
        <td width="20%"></td>
    </tr>
    <tr> 
    	<td></td>
		<td><div align="right"><strong><font color="#006699" size="2" face="Verdana, Arial, Helvetica, sans-serif">Mot de passe :</font></strong></div></td>
	  <td>&nbsp;</td>
      <td align="center"><strong><font color="#0000FF" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
        <input type="password" name="passwd" size="25">
        </font></strong></td>
        <td></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
    </tr>
    <tr>
    	<td></td> 
      <td>
	  <div align="center"><font color="#0000FF" size="1" face="Verdana, Arial, Helvetica, sans-serif"><input type="submit" name="envoyer" value="Envoyer">    
          </font></div></td>
	  <td>&nbsp;</td>
      <td align="center"><input type="button" name="annuler" value="Annuler" onClick="Javascript:window.location='deconnecter.php'"></td>
      <td>&nbsp;</td>
    </tr>	
  </table>
</form>
</td>
</tr>
</table>
<!--     le contenu de la page    -->		
		</td>
		<td background="images/BG_01MD.gif" style="background-repeat:repeat-y"></td>
	</tr>
	<tr>
	<td background="images/BG_01BG.gif"></td>
	<td background="images/BG_01BC.gif" height="35"></td>
	<td background="images/BG_01BD.gif"></td>
	</tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table align="center"><tr><td align="center"><img src="images/bas.gif" width="800" height="4"></td></tr></table>
</html>
