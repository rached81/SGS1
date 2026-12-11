<?php
session_start();
require("../menu1.php");
require("../verif1.php");
require("../timer.php");
?>
<head>
<title>Vireement Stock Article</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css" title="currentStyle">
			@import "../css/mm_style.css";
			@import "../css/pastelbutton.css";
			@import "../css/demo_page.css";
			@import "../css/demo_table.css";
</style>
<script type="text/javascript" src="../JQuery/js/pastelbutton.min.js"></script>
<script type="text/javascript" src="../JQuery/js/jquery.dataTables.js"></script>
<script type="text/javascript">
$(document).ready(function() {     $('#example').dataTable( {         "aaSorting": [[ 0, "desc" ,0]]     } ); } );
jQuery('.pastelButton').pastelButton();

//Validation des codes articles source et destination
function v_art(art,type,mag){
	//window.location ="./crtlinv/chk_art.php?artcod="+art+"&type="+type;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg1')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur1')[0].firstChild.nodeValue;
			var idmsg = "";
			if(type == "source")
				idmsg = "artsrc";
			else
				idmsg = "artdes";
			document.getElementById(idmsg).innerHTML = '<font color="'+element2+'">'+element1+'</font>';
		}
	}
	xmlhttp.open("GET","./crtlinv/chk_art.php?v=1&artcod="+art+"&type="+type+"&mag="+mag,false);
	xmlhttp.send();
}

//Virement du quantité actuel de l'article source vers l'article destination
function virer(arts,artd,mag){
	//window.location ="./crtlinv/chk_art.php?v=2&arts="+arts+"&artd="+artd;
	if (window.XMLHttpRequest)
  	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else
	{
		// code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function()
	{
	 	if (xmlhttp.readyState==4 && xmlhttp.status==200)
		{
			var response = xmlhttp.responseXML.documentElement;
    		var element1 = response.getElementsByTagName('Msg1')[0].firstChild.nodeValue;
    		var element2 = response.getElementsByTagName('couleur1')[0].firstChild.nodeValue;
			document.getElementById("msgerr").innerHTML = '<font color="'+element2+'">'+element1+'</font>';
		}
	}
	xmlhttp.open("GET","./crtlinv/chk_art.php?v=2&arts="+arts+"&artd="+artd+"&mag="+mag,false);
	xmlhttp.send();
}
</script>
</head>
<body id="dt_example">
	<div id="container">
		<div class="full_width big" align="center">Virement Stock Article pour le magasin <?php echo $mag; ?></div>
		<h1>Article</h1>
		<form name="frm" id="frm" action="" method="POST">
			<table width="80%" align="center"><tr><td>
                <fieldset style="width=100%">
                    <table width="100%" align="right">
                       <tr>
                            <td width="20%" align="right"><span class="Libelle">Magasin</span></td>
                            <td width="10%" align="left">
                            	<input type="text" name="mag" size="4" value="" maxlength="8"/>
                            </td>
                            <td width="70%"><div id="msgmag"></div></td>
                        </tr>
                        <tr>
                            <td width="20%" align="right"><span class="Libelle">Article Source</span></td>
                            <td width="10%" align="left">
                            	<input type="text" name="arts" size="8" value="" maxlength="8" onBlur="javascript:v_art(this.value,'source',mag.value);"/>
                            </td>
                            <td width="70%"><div id="artsrc"></div></td>
                        </tr>
                         <tr>
                            <td width="20%" align="right"><span class="Libelle">Article Destination</span></td>
                            <td width="10%" align="left">
                            	<input type="text" name="artd" size="8" value="" maxlength="8" onBlur="javascript:v_art(this.value,'destination',mag.value);"/>
                            </td>
                            <td width="70%"><div id="artdes"></div></td>
                        </tr>
                        <tr>
                            <td width="30%" colspan="2">
                            	<input class="pastelButton3" type="button" value="Virer" onClick="javascript:virer(arts.value,artd.value,mag.value);" />
                             </td>
                            <td width="70%"><div id="msgerr"></div></td>
                        </tr>
                     </table>
                 </fieldset>
			</td></tr></table>
		</form>
        <table width="80%" align="center"><tr><td align="center"><img src="../images/bas.gif" width="800" height="4"></td></tr></table>
<div class="spacer">
	<style type="text/css">
		@import "../css/shCore.css";
	</style>
	 <script type="text/javascript" language="javascript" src="../JQuery/js/shCore.js"></script>
</div>	
</body>