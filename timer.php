<?php session_start; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Document sans titre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
//-->

var date = new Date;
var delta = Math.round((<?php echo (time() * 1000);?> - date.getTime()) / 1000);
function Timer() {
	var days = new Array ("Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi");
	var months = new Array ("Janvier","F&eacute;vrier","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","D&eacute;cembre");

	date = new Date;
	date.setTime(date.getTime() + delta*1000);
	var hour = date.getHours();
	var min = date.getMinutes();
	var sec = date.getSeconds();
	var day = days[date.getDay()];
	var day_number = date.getDate();
	var month = months[date.getMonth()];
	var annee= date.getYear();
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
<body  bgcolor="#F4F7F7" >
<table width="100%"> 
<tr>
<td align="left"><font color="#006699" size=\"1\" face=\"Times New Roman, Times, serif\"><b>Ann&eacute;e d'exercice : <?php echo $_SESSION["exe"]; ?></b</font></td>
<td align="right"><font color="#006699" size=\"2\" face=\"Times New Roman, Times, serif\">
   <b>
<span id="datetime"></span></b>  </font></td>
 
</tr>
</table>

</html>
